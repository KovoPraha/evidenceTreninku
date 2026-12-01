<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/club_program_external_payment.php';

/** @var PDO $pdo Connection initialized by includes/init.php. */

header('Cache-Control: no-store, private');
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
staffRequireActivePosition('finance_manager');

function externalPaymentH(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$offerId = (int) ($_GET['offer_id'] ?? $_POST['offer_id'] ?? 0);
$sportovecId = (int) ($_GET['sportovec_id'] ?? $_POST['sportovec_id'] ?? 0);
$search = trim((string) ($_GET['q'] ?? ''));
$error = null;
$message = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        $error = 'Formulář vypršel. Obnovte stránku.';
    } elseif (($_POST['confirmed'] ?? '') !== '1') {
        http_response_code(422);
        $error = 'Potvrďte kontrolu externí platby a zvolené účasti.';
    } else {
        try {
            $saved = clubExternalPaymentSave(
                $pdo,
                (int) $_SESSION['trener_id'],
                $offerId,
                $sportovecId,
                (string) ($_POST['action'] ?? ''),
                (string) ($_POST['valid_from'] ?? ''),
                (string) ($_POST['valid_to'] ?? ''),
                (string) ($_POST['reference'] ?? ''),
                (string) ($_POST['note'] ?? '')
            );
            header('Location: club_program_external_payments_admin.php?offer_id=' . $offerId
                . '&sportovec_id=' . $sportovecId . '&saved=' . $saved['status'], true, 303);
            exit;
        } catch (InvalidArgumentException | DomainException $exception) {
            http_response_code(422);
            $error = $exception->getMessage();
        } catch (Throwable $exception) {
            error_log('External program payment: ' . $exception->getMessage());
            http_response_code(500);
            $error = 'Změnu externí platby se nepodařilo bezpečně uložit.';
        }
    }
}
if (isset($_GET['saved'])) {
    $message = $_GET['saved'] === 'confirmed' ? 'Externí platba byla potvrzena.' : 'Externí potvrzení bylo zrušeno.';
}
$offers = $pdo->query("SELECT id,name,starts_on,ends_on FROM club_program_offers WHERE status='active' ORDER BY starts_on DESC,name LIMIT 250")
    ->fetchAll(PDO::FETCH_ASSOC);
$people = [];
if ($search !== '' && mb_strlen($search) <= 100) {
    $query = $pdo->prepare('SELECT id,jmeno,prijmeni FROM sportovci WHERE jmeno LIKE ? OR prijmeni LIKE ? ORDER BY prijmeni,jmeno LIMIT 50');
    $query->execute(['%' . $search . '%', '%' . $search . '%']);
    $people = $query->fetchAll(PDO::FETCH_ASSOC);
}
$offer = null;
$person = null;
$enrollment = null;
$events = [];
if ($offerId > 0 && $sportovecId > 0) {
    $query = $pdo->prepare('SELECT id,name,starts_on,ends_on,status FROM club_program_offers WHERE id=?');
    $query->execute([$offerId]);
    $offer = $query->fetch(PDO::FETCH_ASSOC);
    $query = $pdo->prepare('SELECT id,jmeno,prijmeni FROM sportovci WHERE id=?');
    $query->execute([$sportovecId]);
    $person = $query->fetch(PDO::FETCH_ASSOC);
    $query = $pdo->prepare("SELECT e.*,oi.line_amount_minor FROM club_program_enrollments e "
        . "LEFT JOIN shop_order_items oi ON oi.id=e.source_order_item_id WHERE e.offer_id=? AND e.sportovec_id=? "
        . "AND e.status='active' ORDER BY e.id DESC LIMIT 1");
    $query->execute([$offerId, $sportovecId]);
    $enrollment = $query->fetch(PDO::FETCH_ASSOC);
    if ($enrollment) {
        $query = $pdo->prepare('SELECT action,actor_id,created_at,payload_json FROM club_program_enrollment_events '
            . "WHERE enrollment_id=? AND action IN ('external_activate','external_payment_confirm','external_payment_revoke') ORDER BY id DESC LIMIT 20");
        $query->execute([(int) $enrollment['id']]);
        $events = $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?><!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Externí platby kroužků</title><?php appUiAssets(); ?></head><body><?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4"><h1>Externí platby kroužků</h1>
<p>Vyberte sportovce a konkrétní období. Potvrzení mimo KIS nemění e-shop ani samo nevytvoří náhradní kredit.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= externalPaymentH($error) ?></div><?php endif; ?>
<?php if ($message): ?><div class="alert alert-success"><?= externalPaymentH($message) ?></div><?php endif; ?>
<form method="get" class="row g-2 mb-3"><div class="col-md-5"><label class="form-label">Jméno sportovce
<input class="form-control" name="q" value="<?= externalPaymentH($search) ?>"></label></div>
<div class="col-md-5"><label class="form-label">Nabídka kroužku<select class="form-select" name="offer_id">
<option value="">Vyberte období</option><?php foreach ($offers as $item): ?><option value="<?= (int) $item['id'] ?>"
<?= $offerId === (int) $item['id'] ? 'selected' : '' ?>><?= externalPaymentH($item['name'] . ' · ' . $item['starts_on'] . '–' . $item['ends_on']) ?></option><?php endforeach; ?>
</select></label></div><div class="col-md-2 align-self-end"><button class="btn btn-outline-primary">Vyhledat</button></div></form>
<?php if ($people): ?><ul><?php foreach ($people as $item): ?><li><a href="?offer_id=<?= $offerId ?>&amp;sportovec_id=<?= (int) $item['id'] ?>">
<?= externalPaymentH($item['prijmeni'] . ' ' . $item['jmeno'] . ' #' . $item['id']) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
<?php if ($offer && $person): ?>
<section class="card card-body"><h2 class="h5"><?= externalPaymentH($person['prijmeni'] . ' ' . $person['jmeno'] . ' · ' . $offer['name']) ?></h2>
<p>Účast: <?= $enrollment ? externalPaymentH('aktivní #' . $enrollment['id'] . ' (' . $enrollment['valid_from'] . '–' . $enrollment['valid_to'] . ')') : 'dosud nezaložená' ?>.<br>
Platba KIS: <?= $enrollment && (int) $enrollment['line_amount_minor'] > 0 ? 'placená položka objednávky' : 'bez placené položky' ?>.<br>
Externí potvrzení: <?= $enrollment ? externalPaymentH($enrollment['external_payment_status']) : 'není' ?>
<?php if ($enrollment && $enrollment['external_payment_confirmed_at']): ?> · <?= externalPaymentH($enrollment['external_payment_confirmed_at']) ?>,
správce #<?= (int) $enrollment['external_payment_confirmed_by_trainer_id'] ?>,
reference <?= externalPaymentH($enrollment['external_payment_reference'] ?: '—') ?>,
poznámka <?= externalPaymentH($enrollment['external_payment_note'] ?: '—') ?><?php endif; ?>.</p>
<?php if ($offer['status'] === 'active'): ?><form method="post" class="row g-2"><?= csrf_field() ?>
<input type="hidden" name="offer_id" value="<?= $offerId ?>"><input type="hidden" name="sportovec_id" value="<?= $sportovecId ?>">
<?php if (!$enrollment): ?><p>Nová externí účast vyžaduje již aktivní soupisu pokrývající celé uvedené období.</p>
<div class="col-md-6"><label class="form-label">Platnost od<input class="form-control" type="date" name="valid_from" value="<?= externalPaymentH($offer['starts_on']) ?>" required></label></div>
<div class="col-md-6"><label class="form-label">Platnost do<input class="form-control" type="date" name="valid_to" value="<?= externalPaymentH($offer['ends_on']) ?>" required></label></div>
<?php endif; ?>
<div class="col-md-6"><label class="form-label">VS, číslo dokladu nebo jiná reference (volitelné)
<input class="form-control" name="reference" maxlength="120" value="<?= externalPaymentH($enrollment['external_payment_reference'] ?? '') ?>"></label></div>
<div class="col-md-6"><label class="form-label">Poznámka / důvod opravy
<input class="form-control" name="note" maxlength="1000" value=""></label></div>
<div class="col-12"><label><input type="checkbox" name="confirmed" value="1" required> Ověřil(a) jsem konkrétní platbu a účast.</label></div>
<div class="col-12"><button class="btn btn-primary" name="action" value="confirm">Potvrdit externí platbu</button>
<?php if ($enrollment && $enrollment['external_payment_status'] === 'confirmed'): ?>
<button class="btn btn-outline-danger" name="action" value="revoke">Zrušit potvrzení (s důvodem)</button><?php endif; ?></div></form><?php endif; ?>
</section>
<?php if ($events): ?><section class="mt-4"><h2 class="h5">Audit změn</h2><table class="table table-sm"><thead><tr><th>Čas</th><th>Správce</th><th>Akce</th><th>Podklad</th></tr></thead><tbody>
<?php foreach ($events as $event): $payload = json_decode((string) $event['payload_json'], true) ?: []; ?>
<tr><td><?= externalPaymentH($event['created_at']) ?></td><td>#<?= (int) $event['actor_id'] ?></td>
<td><?= externalPaymentH($event['action']) ?></td><td><?= externalPaymentH(implode(' · ', array_filter([
    $payload['reference'] ?? '', $payload['note'] ?? '',
]))) ?></td></tr>
<?php endforeach; ?></tbody></table></section><?php endif; ?>
<?php endif; ?></main></body></html>
