<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/program_first_visit_admin.php';
require_once __DIR__ . '/includes/program_first_visit_view.php';

if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php');
    exit;
}
staffRequireActivePosition('registrar');
if (!isset($pdo)) {
    throw new LogicException('Databáze není dostupná.');
}
header('Cache-Control: no-store, private');
$offerId = max(0, (int) ($_GET['offer_id'] ?? 0));
$before = max(0, (int) ($_GET['before'] ?? 0));
$tasksOnly = isset($_GET['tasks']);
$personId = max(0, (int) ($_GET['person_id'] ?? 0));
$filters = ['offer_id' => $offerId, 'person_id' => $personId] + ($tasksOnly ? ['tasks' => 1] : []);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        $error = 'Formulář vypršel. Obnovte stránku.';
    } else {
        try {
            firstVisitSave($pdo, (int) $_SESSION['trener_id'], $_POST);
            header('Location: ?' . http_build_query($filters + ['before' => $before, 'saved' => 1]), true, 303);
            exit;
        } catch (DomainException | InvalidArgumentException $exception) {
            http_response_code(422);
            $error = $exception->getMessage();
        }
    }
}
$offers = $pdo->query('SELECT o.id,o.name,o.starts_on,o.ends_on,o.visit_meeting,o.visit_equipment,o.visit_contact,o.visit_revision,cp.name AS program_name
    FROM club_program_offers o JOIN club_programs cp ON cp.id=o.program_id WHERE o.ends_on>=CURRENT_DATE
    ORDER BY cp.name,o.starts_on,o.name,o.id')->fetchAll(PDO::FETCH_ASSOC);
$offer = array_column($offers, null, 'id')[$offerId] ?? null;
$list = firstVisitRegistrarPage($pdo, $offerId, $before, $tasksOnly, $personId);
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>První návštěvy</title><?php appUiAssets(); ?></head><body>
<?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4">
<h1>První návštěvy</h1>
<?php if ($error !== ''): ?><p class="alert alert-danger"><?= firstVisitH($error) ?></p><?php endif; ?>
<?php if (isset($_GET['saved']) && !$error): ?><p class="alert alert-success">Změna je uložená.</p><?php endif; ?>
<?php if ($personId): ?>
<p>Výběr pro člena č. <?= $personId ?> · <a href="sportovec_karta.php?sportovec_id=<?= $personId ?>">Zpět na kartu</a>
 · <a href="program_first_visit_admin.php">Všichni členové</a></p>
<?php endif; ?>
<form method="get" class="mb-3"><input type="hidden" name="person_id" value="<?= $personId ?>"><label for="offer">Nabídka kroužku</label>
<select id="offer" class="form-select" name="offer_id"><option value="">Všechny aktivní účasti</option>
<?php foreach ($offers as $item): ?>
    <option value="<?= (int) $item['id'] ?>" <?= (int) $item['id'] === $offerId ? 'selected' : '' ?>>
        <?= firstVisitH($item['program_name'] . ' / ' . $item['name'] . ' · ' . $item['starts_on'] . ' – ' . $item['ends_on']) ?></option>
<?php endforeach; ?>
</select><label class="d-block mt-2"><input type="checkbox" name="tasks" value="1" <?= $tasksOnly ? 'checked' : '' ?>> Jen návštěvy k dořešení</label>
<button class="btn btn-outline-primary mt-2">Otevřít</button></form>
<?php if ($offer): ?>
<section class="card card-body mb-4"><h2 class="h5">Pokyny pro rodiny této nabídky</h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="instructions">
<input type="hidden" name="offer_id" value="<?= $offerId ?>"><input type="hidden" name="revision" value="<?= (int) $offer['visit_revision'] ?>">
<label class="d-block mb-2">Přesné místo srazu<input class="form-control" name="visit_meeting" maxlength="240" value="<?= firstVisitH($offer['visit_meeting']) ?>"></label>
<label class="d-block mb-2">Co s sebou<textarea class="form-control" name="visit_equipment" maxlength="500"><?= firstVisitH($offer['visit_equipment']) ?></textarea></label>
<label class="d-block mb-2">Klubový kontakt pro rodiny<input class="form-control" name="visit_contact" maxlength="240" value="<?= firstVisitH($offer['visit_contact']) ?>"></label>
<button class="btn btn-primary">Uložit pokyny pro rodiny</button></form></section>
<?php endif; ?>
<h2 class="h5">První termíny přijatých členů</h2>
<?php if (!$list['rows']): ?><p><?= $tasksOnly ? 'V tomto výběru máte všechny první návštěvy vyřízené.' : 'V tomto výběru nejsou aktivní účasti.' ?></p><?php endif; ?>
<?php foreach ($list['rows'] as $row):
    $plans = $row['plans'];
    $plan = $row['plan'];
    ?>
    <article class="card card-body mb-3" id="ucast-<?= (int) $row['id'] ?>">
    <h3 class="h6"><?= firstVisitH($row['prijmeni'] . ' ' . $row['jmeno'] . ' · ' . $row['program_name'] . ' / ' . $row['offer_name']) ?></h3>
    <?php if (!$plan): ?>
        <p class="alert alert-warning">Úkol registráře: ověřte skupinu a určete první lekci tohoto člena.</p>
    <?php endif; ?>
    <?php firstVisitDetails($row, $plan); ?>
    <?php if ($row['missing']): ?><p>Doplňte chybějící pokyny pro rodiny v nabídce.</p><?php endif; ?>
    <a href="?offer_id=<?= (int) $row['offer_id'] ?>&amp;person_id=<?= $personId ?>">Upravit pokyny této nabídky</a>
    <?php if (!$plans): ?>
        <p>Ověřte zařazení do fyzické skupiny a požádejte plánovače o vypsání lekce pro příslušnou soupisku.</p>
    <?php else: ?>
        <form method="post" class="mt-2"><?= csrf_field() ?><input type="hidden" name="action" value="plan">
        <input type="hidden" name="offer_id" value="<?= (int) $row['offer_id'] ?>"><input type="hidden" name="enrollment_id" value="<?= (int) $row['id'] ?>">
        <input type="hidden" name="revision" value="<?= (int) $row['visit_revision'] ?>">
        <label class="d-block">První lekce pro tohoto člena
        <select class="form-select" name="plan_id">
        <?php if ($row['visit_plan_id'] && !$plan): ?><option selected disabled value="">Původní termín pozbyl platnosti. Vyberte nový.</option><?php endif; ?>
        <option value="0">Podle jednoznačného rozvrhu</option>
        <?php foreach ($plans as $id => $option): ?>
            <option value="<?= $id ?>" <?= $id === (int) $row['visit_plan_id'] ? 'selected' : '' ?>><?= firstVisitH(firstVisitPlanLabel($option)) ?></option>
        <?php endforeach; ?>
        </select></label><button class="btn btn-outline-primary mt-2">Uložit výběr lekce</button></form>
    <?php endif; ?>
    </article>
<?php endforeach; ?>
<nav aria-label="Stránky účastí">
<?php if ($before): ?><a href="?<?= firstVisitH(http_build_query($filters)) ?>">Zpět na začátek seznamu</a><?php endif; ?>
<?php if ($list['next']): ?><a href="?<?= firstVisitH(http_build_query($filters + ['before' => $list['next']])) ?>">Další účasti</a><?php endif; ?>
</nav></main></body></html>
