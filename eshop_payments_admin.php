<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/shop_checkout.php';

require_once __DIR__ . '/includes/lesson_payments.php';

staffRequireActivePosition('finance_manager');
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}

function paymentAdminH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function paymentAdminMoney(int $minor, string $currency): string
{
    return number_format($minor / 100, 2, ',', ' ') . ' ' . paymentAdminH($currency);
}

$query = trim((string)($_GET['q'] ?? ''));
$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku.';
    } else {
        try {
            $result = [];
            $action = (string)($_POST['action'] ?? '');
            $actor = (int)$_SESSION['trener_id'];
            $reason = (string)($_POST['reason'] ?? '');
            $confirmed = ($_POST['confirm_action'] ?? '') === '1';
            if ($action === 'confirm_payment') {
                $method = (string)($_POST['payment_method'] ?? 'bank_transfer');
                $result = shopOrderAdminConfirmManualPayment($pdo, (int)($_POST['payment_id'] ?? 0), $actor, $method, $reason, $confirmed);
                $message = $result['changed'] ? ($method === 'cash' ? 'Způsob úhrady byl změněn na hotovost, platba přijata a objednávka předána k přípravě.' :
'Platba byla potvrzena a objednávka byla předána k přípravě.') : 'Platba už byla potvrzena.';
            } elseif ($action === 'confirm_refund') {
                $result = shopOrderAdminConfirmRefund($pdo, (int)($_POST['order_id'] ?? 0), $actor, (string)($_POST['refund_reference'] ?? ''), $reason, $confirmed);
                $message = $result['changed'] ? 'Odeslaná vratka byla auditovaně potvrzena.' : 'Vratka už byla potvrzena.';
            } elseif ($action === 'confirm_lesson_payment') {
                $changed = lessonPaymentConfirm(
                    $pdo,
                    (int)($_POST['reservation_id'] ?? 0),
                    $actor,
                    (int)($_POST['amount_minor'] ?? 0),
                    $reason,
                    $confirmed
                );
                $message = $changed ? 'Úhrada lekce je zaevidovaná.' : 'Úhrada již byla zaevidovaná.';
            } elseif ($action === 'confirm_velodrome_payment') {
                $result = publicVelodromeManualConfirm($pdo, (int)($_POST['reservation_id'] ?? 0), $actor, $reason, $confirmed);
                $message = $result['changed'] ? 'Platba rezervace velodromu byla potvrzena.' : 'Platba rezervace už byla potvrzena.';
            } else {
                throw new InvalidArgumentException('Neznámá finanční akce.');
            }
            $_SESSION['flash_payment_admin'] = $message;
            $fragment = match ($action) {
                'confirm_lesson_payment' => '#lekce',
                'confirm_velodrome_payment' => '#velodrome-'.(int)$_POST['reservation_id'],
                default => '#order-'.(int)$result['order_id'],
            };
            header('Location: eshop_payments_admin.php' . '?'.http_build_query(['q' => $query,'strana' => max(1, (int)($_GET['strana'] ?? 1))]) . $fragment, true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log('eshop_payments_admin.php: ' . $exception->getMessage());
            $errors[] = 'Databázová operace selhala bez částečného zápisu.';
        } catch (InvalidArgumentException|ShopCheckoutException|PublicVelodromeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$success = (string)($_SESSION['flash_payment_admin'] ?? '');
unset($_SESSION['flash_payment_admin']);
$queue = shopOrderQueue($pdo, $query, 'finance', (int)($_GET['strana'] ?? 1));
$orders = $queue['rows'];
$velodromePayments = publicVelodromeAdminReservations($pdo, true, $query);
$lessonPayments = lessonPaymentQueue($pdo, $query);
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Platby a vratky</title><link
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
 integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"><link
 href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"
 integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous"></head>
<body class="bg-light"><?php include __DIR__ . '/hlavicka.php'; ?>
<main class="container-fluid py-4" style="max-width:1350px">
<details class="card card-body mb-2" <?= isset($_GET['mereni']) ? 'open' : '' ?>><summary>Nákupy za 30 dní</summary>
<?php if (isset($_GET['mereni'])) {
    require_once __DIR__.'/includes/journey_counts.php';
    try {
        journeyFinanceOverview($pdo);
    } catch (Throwable) {
        echo 'Souhrn není dostupný.';
    }
} else { ?>
<a href="?mereni=1">Načíst anonymní souhrn</a>
<?php } ?></details>
<div class="d-flex justify-content-between align-items-start gap-2 mb-3"><div><h1 class="h4 mb-1"><i class="bi bi-cash-coin me-2 text-success"></i>Platby a vratky</h1><?php
?><p class="text-muted mb-0">Přijaté převody, hotovost a vratky čekající na potvrzení.</p></div><details class="text-end">
<summary class="btn btn-outline-secondary btn-sm">Pokročilé</summary>
<div class="card card-body position-absolute end-0 mt-2 shadow-sm" style="z-index:10"><a
 class="btn btn-sm btn-link text-start" href="eshop_fio_admin.php">Automatické párování Fio</a><a class="btn btn-sm btn-link text-start"
 href="eshop_bank_admin.php">Nastavení bankovního účtu</a></div></details></div>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= paymentAdminH($error) ?></div><?php endforeach; ?>
<?php if ($success !== ''): ?><div class="alert alert-success"><?= paymentAdminH($success) ?></div><?php endif; ?>
<form method="get" class="card card-body border-0 shadow-sm mb-3"><label class="form-label fw-semibold">Najít platbu</label><div class="input-group"><input
 class="form-control" name="q" value="<?= paymentAdminH($query) ?>" maxlength="100" placeholder="Objednávka, zákazník, e-mail nebo variabilní symbol"><button
 class="btn btn-primary">Hledat</button></div></form>
<p class="small">Hledání podle objednávky, jména, e-mailu nebo VS. U rezervací hledejte jméno nebo e-mail, u lekcí také číslo rezervace.
<a href="#lekce">Individuální lekce (<?= count($lessonPayments) ?>)</a></p>
<?=shopQueuePager($queue, $query, 'finance')?>
<div class="card border-0 shadow-sm"><div class="table-responsive journey-orders"><table class="table align-middle mb-0"><thead><tr><th>Objednávka</th><?php
?><th>Zákazník</th><th>Částka / VS</th><th>Finanční úkol</th></tr></thead><tbody>
<?php foreach ($orders as $order): ?><tr id="order-<?= (int)$order['id'] ?>"><td><code><?= paymentAdminH($order['public_code']) ?></code><div
 class="small text-muted"><?= paymentAdminH($order['created_at']) ?></div></td><td><?= paymentAdminH($order['customer_name_snapshot']) ?><div
 class="small"><?= paymentAdminH($order['customer_email_snapshot']) ?></div></td><td><?= paymentAdminMoney((int)$order['total_minor'], (string)$order['currency']) ?><?php
    ?><div><code>VS <?= paymentAdminH($order['variable_symbol']) ?></code></div></td><td style="min-width:360px">
<?php if ($order['status'] === 'placed' && $order['payment_record_status'] === 'pending'): ?>
<form method="post" class="border rounded p-2">
<?= csrf_field() ?><input type="hidden" name="action" value="confirm_payment"><input type="hidden" name="payment_id" value="<?= (int)$order['payment_id'] ?>">
<label class="small fw-semibold" for="payment-method-<?= (int)$order['id'] ?>">Skutečný způsob úhrady</label>
<select class="form-select form-select-sm my-1" name="payment_method" id="payment-method-<?= (int)$order['id'] ?>" required><option
 value="bank_transfer">Bankovním převodem</option><option value="cash"<?= (int)($_POST['payment_id'] ?? 0) === (int)$order['payment_id'] && ($_POST['payment_method'] ??
    '') === 'cash' ? ' selected' : '' ?>>Hotově – změnit z převodu a přijmout platbu</option></select>
<div class="small text-muted mb-2">Zákazník místo převodu zaplatil hotově? Vyberte hotovost. Změna způsobu a příjem celé částky se uloží společně.</div>
<label class="small" for="payment-reason-<?= (int)$order['id'] ?>">Ověření platby / převzetí hotovosti</label><input id="payment-reason-<?= (int)$order['id'] ?>"
 class="form-control form-control-sm my-1" name="reason" maxlength="1000" required placeholder="Např. hotovost převzata osobně, doklad P123">
<label class="small d-block"><input type="checkbox" name="confirm_action" value="1" required> Potvrzuji přijetí celé částky <?=
    paymentAdminMoney((int)$order['total_minor'], (string)$order['currency']) ?> zvoleným způsobem</label><button class="btn btn-sm btn-success mt-2">Zaevidovat přijatou platbu</button>
</form><?php endif; ?>
<?php if ($order['payment_record_status'] === 'refund_required'): ?><form method="post" class="border border-warning rounded p-2"><?= csrf_field() ?><input
 type="hidden" name="action" value="confirm_refund"><input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>"><label
 class="small fw-semibold">Potvrdit odeslanou vratku</label><input class="form-control form-control-sm my-1" name="refund_reference" maxlength="255" required
 placeholder="Reference transakce nebo pokladního dokladu"><input class="form-control form-control-sm my-1" name="reason" maxlength="1000" required
 placeholder="Jak byla vratka ověřena"><label class="small d-block"><input type="checkbox" name="confirm_action"
 value="1" required> Peníze byly skutečně odeslány</label><button class="btn btn-sm btn-warning mt-1">Potvrdit vratku</button></form><?php endif; ?>
</td></tr><?php endforeach; ?>
<?php if ($orders === []): ?><tr><td colspan="4" class="text-center text-muted py-5">V tomto výběru nejsou objednávky k úhradě ani vratky.</td></tr><?php endif; ?>
</tbody></table></div></div>
<section id="lekce" class="card card-body mb-3 text-break">
    <h2 class="h5">Individuální lekce bez objednávky (<?= count($lessonPayments) ?>)</h2>
    <?php if (!$lessonPayments): ?><p>Žádné nevyřízené lekce pro tento výběr.</p><?php else: ?>
    <p>Potvrďte jen doloženou platbu za konkrétní lekci. Zápis neodesílá peníze ani nevytváří objednávku.</p>
    <?php foreach ($lessonPayments as $row): $amount = publicVelodromeCzkToMinor((string)$row['cena_kc']); ?>
    <details class="border-top py-2">
        <summary>#<?= (int)$row['id'] ?> · <?= paymentAdminH($row['nazev'] . ' · ' . $row['datum'] . ' ' .
            $row['slot_cas_od'] . ' · ' . $row['jmeno'] . ' ' . $row['prijmeni']) ?> · <?= paymentAdminMoney($amount, 'CZK') ?></summary>
        <form method="post" class="mt-2">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="confirm_lesson_payment">
            <input type="hidden" name="reservation_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="amount_minor" value="<?= $amount ?>">
            <p><?= paymentAdminH($row['email']) ?></p>
            <label class="d-block">Způsob úhrady a reference dokladu
                <input class="form-control" required name="reason" maxlength="800"></label>
            <label class="d-block my-2"><input type="checkbox" name="confirm_action" value="1" required>
                Ověřil/a jsem příjem celé částky za tuto lekci.</label>
            <button type="submit" class="btn btn-success">Zaevidovat úhradu lekce</button>
        </form>
    </details>
    <?php endforeach; ?>
<?php endif; ?>
</section>
<div class="card border-0 shadow-sm mt-4"><div class="card-header bg-white fw-semibold">Placené rezervace velodromu mimo objednávku</div><div class="table-responsive"><?php
?><table class="table align-middle mb-0"><thead><tr><th>Rezervace</th><th>Účastník</th><th>Částka</th><th>Finanční úkol</th></tr></thead><tbody>
<?php foreach ($velodromePayments as $r):?><tr id="velodrome-<?=(int)$r['id']?>"><td><?=paymentAdminH($r['datum'].' '.substr((string)$r['cas_od'], 0,
    5))?></td><td><?=paymentAdminH($r['prijmeni'].' '.$r['jmeno'])?><div class="small text-muted"><?=paymentAdminH($r['email'])?></div></td><?php
    ?><td><?=number_format((float)$r['cena_kc'], 2, ',', ' ')?> Kč</td><td><form method="post" class="border rounded p-2"><?=csrf_field()?><input type="hidden" name="action"
 value="confirm_velodrome_payment"><input type="hidden" name="reservation_id" value="<?=(int)$r['id']?>"><input class="form-control form-control-sm mb-1" name="reason"
 maxlength="1000" required placeholder="Jak byla platba ověřena a její reference"><label class="small d-block"><input type="checkbox" name="confirm_action"
 value="1" required> Ověřil/a jsem platbu v bance</label><button class="btn btn-success btn-sm mt-1">Potvrdit platbu</button></form></td></tr><?php endforeach;?><?php
if ($velodromePayments === []):?><tr><td colspan="4" class="text-center text-muted py-4">Žádná samostatná platba velodromu nečeká.</td></tr><?php endif;?></tbody></table></div></div>
</main></body></html>
