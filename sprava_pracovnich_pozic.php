<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/staff_workspaces.php';
require_once __DIR__ . '/includes/staff_account_lifecycle.php';
require_once __DIR__ . '/includes/staff_access_overview.php';
require_once __DIR__ . '/includes/bar/access.php';

staffRequireActivePosition('system_admin');

if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}

function staffAdminH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$definitions = staffPositionDefinitions();
$canManageAccess = staffIsSuperadmin();
$actorId = (int)$_SESSION['trener_id'];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku.';
    } else {
        try {
            $action = (string)($_POST['action'] ?? '');
            $targetId = filter_var($_POST['trainer_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $reason = trim((string)($_POST['reason'] ?? ''));
            if ($targetId === false) {
                throw new InvalidArgumentException('Vyberte platný pracovní účet.');
            }
            $target = $pdo->prepare('SELECT id,jmeno,aktivni FROM treneri WHERE id=? LIMIT 1');
            $target->execute([(int)$targetId]);
            $targetRow = $target->fetch(PDO::FETCH_ASSOC);
            if (!$targetRow) {
                throw new InvalidArgumentException('Pracovní účet nebyl nalezen.');
            }
            if (mb_strlen($reason, 'UTF-8') < 5) {
                throw new InvalidArgumentException('Uveďte stručný důvod změny (alespoň 5 znaků).');
            }

            if ($action === 'library_chief') {
                kbCheck(($_POST['confirmed'] ?? '') === '1' && in_array($_POST['chief'] ?? '', ['1','0'], true), 'Potvrďte změnu pověření.');
                kbAssign($pdo, (int)$targetId, (int)($_POST['revision'] ?? -1), $_POST['chief'] === '1', [], $reason);
                $_SESSION['flash_success'] = 'Pověření šéfredaktora bylo změněno.';
                header('Location: sprava_pracovnich_pozic.php?trainer_id='.(int)$targetId, true, 303);
                exit;
            }
            if ($action === 'rename_trainer') {
                if (!is_string($_POST['jmeno'] ?? null)) {
                    throw new InvalidArgumentException('Zadejte jméno trenéra.');
                }
                $result = staffAccountRename($pdo, (int)$targetId, $actorId, $_POST['jmeno'], $reason);
                if ((int)$targetId === $actorId) {
                    $_SESSION['trener_jmeno'] = $result['name'];
                }
                $_SESSION['flash_success'] = $result['changed'] ? 'Jméno trenéra bylo změněno.' : 'Jméno trenéra se nezměnilo.';
                header('Location: sprava_pracovnich_pozic.php?trainer_id=' . (int)$targetId, true, 303);
                exit;
            }

            if ($action === 'set_consumption') {
                if (!in_array($_POST['enabled'] ?? null, ['0', '1'], true) || ($_POST['confirmed'] ?? null) !== '1') {
                    throw new InvalidArgumentException('Vyberte platný stav oprávnění.');
                }
                barSetConsumptionPermission($pdo, (int)$targetId, $_POST['enabled'] === '1', $reason);
                $_SESSION['flash_success'] = $_POST['enabled'] === '1'
                    ? 'Vlastní spotřeba baru byla povolena.' : 'Oprávnění vlastní spotřeby baru bylo odebráno.';
                header('Location: sprava_pracovnich_pozic.php?trainer_id=' . (int)$targetId . '#uprava-pristupu', true, 303);
                exit;
            }

            if ($action === 'save_positions' || $action === 'remove_position') {
                $positions = $_POST['positions'] ?? [];
                $default = $_POST['default_position'] ?? '';
                $remove = $action === 'remove_position' ? ($_POST['position_code'] ?? '') : null;
                if (!is_array($positions) || !is_string($default) || ($remove !== null && !is_string($remove))) {
                    throw new InvalidArgumentException('Vyberte platné pracovní pozice.');
                }
                $changed = staffAccessChangePositions(
                    $pdo,
                    (int)$targetId,
                    $actorId,
                    $positions,
                    $default,
                    $reason,
                    ($_POST['confirmed'] ?? null) === '1',
                    $remove
                );
                $_SESSION['flash_success'] = $changed ? 'Pracovní pozice byly auditovaně uloženy.' : 'Pracovní pozice se nezměnily.';
                header('Location: sprava_pracovnich_pozic.php?trainer_id=' . (int)$targetId, true, 303);
                exit;
            }

            if ($action === 'set_active') {
                $active = ($_POST['active'] ?? '') === '1';
                $result = staffAccountSetActive($pdo, (int)$targetId, $actorId, $active, $reason, ($_POST['confirmed'] ?? '') === '1');
                $_SESSION['flash_success'] = $result['changed']
                    ? ($active ? 'Pracovní účet byl znovu aktivován.' : 'Pracovní účet byl deaktivován. Pozice, historie a audit zůstaly zachované.')
                    : 'Stav pracovního účtu se nezměnil.';
                header('Location: sprava_pracovnich_pozic.php?trainer_id=' . (int)$targetId, true, 303);
                exit;
            }

            throw new InvalidArgumentException('Neznámá změna pracovních pozic.');
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $known = $exception instanceof InvalidArgumentException || $exception instanceof StaffAccountLifecycleException
                || $exception instanceof DomainException;
            $errors[] = $known ? $exception->getMessage() : 'Změnu se nepodařilo bezpečně uložit.';
            if ($exception instanceof DomainException) {
                http_response_code(403);
            }
            if (!$known) {
                error_log('Staff position management failed: ' . $exception->getMessage());
            }
        }
    }
}

$trainers = staffAccessOverview($pdo);
$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$roleFilter = is_string($_GET['access'] ?? null) ? $_GET['access'] : '';
$statusFilter = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
$accessGroups = staffAccessOverviewGroups();
$visibleTrainers = staffAccessOverviewFilter($trainers, $search, $roleFilter, $statusFilter);
$selectedId = max(0, (int)($_GET['trainer_id'] ?? 0));
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postedId = filter_var($_POST['trainer_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($postedId !== false) {
        $selectedId = (int)$postedId;
    }
}
$selected = null;
foreach ($trainers as $trainer) {
    if ((int)$trainer['id'] === $selectedId) {
        $selected = $trainer;
    }
}
$snapshot = $selected ? staffAccessSnapshot($pdo, $selectedId) : ['positions' => [], 'superadmin' => false];
$canManageTarget = $selected && ($canManageAccess || !staffAccessIsPrivileged(
    $selected['role'],
    $snapshot['superadmin'],
    array_column($snapshot['positions'], 'position_code')
));
$assigned = array_column($snapshot['positions'], 'position_code');
$default = '';
foreach ($snapshot['positions'] as $row) {
    if ((int)$row['is_default'] === 1) {
        $default = (string)$row['position_code'];
    }
}
$renameAttempt = ($_POST['action'] ?? '') === 'rename_trainer';
$renameName = $renameAttempt && is_string($_POST['jmeno'] ?? null) ? $_POST['jmeno'] : ($selected['jmeno'] ?? '');
$renameReason = $renameAttempt && is_string($_POST['reason'] ?? null) ? $_POST['reason'] : '';
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>
Lidé a přístupy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD"
crossorigin="anonymous">
</head>

<body class="bg-light">
<?php include __DIR__ . '/hlavicka.php'; ?>
<main class="container-fluid py-4" style="max-width:1400px">

<div class="mb-4">
<h1 class="h3 mb-1">
Pracovníci a oprávnění</h1>
<p class="text-muted mb-0">
Všechny pracovní účty a jejich role pro trenérské funkce, e-shop, bar a další agendy. U člověka zvolte Upravit přístupy.</p>
</div>

<?php foreach ($errors as $error): ?><div class="alert alert-danger">
<?= staffAdminH($error) ?></div>
<?php endforeach; ?>
<?php if (!empty($_SESSION['flash_success'])): ?><div class="alert alert-success">
<?= staffAdminH($_SESSION['flash_success']) ?></div>
<?php unset($_SESSION['flash_success']); endif; ?>
<?php require __DIR__ . '/includes/staff_access_overview_view.php'; ?>
<div class="row g-4">
<section class="col-12" id="uprava-pristupu" aria-label="Úprava přístupů vybraného člověka">
<?php if ($selected): ?>
<div class="card border-0 shadow-sm mb-4">
<div class="card-header bg-white d-flex justify-content-between align-items-start gap-2">
<div>
<strong>
<?= staffAdminH($selected['jmeno']) ?></strong>
<div class="small text-muted">
<?= staffAdminH($selected['email']) ?> · #<?= $selectedId ?></div>
</div>
<span class="badge <?= (int)$selected['aktivni'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>">
<?= (int)$selected['aktivni'] === 1 ? 'Aktivní účet' : 'Deaktivovaný účet' ?></span>
</div>
<div class="card-body">

<h2 class="h5">Přístupy: <?= staffAdminH($selected['jmeno']) ?></h2>
<p class="text-muted">Přidělené pracovní pozice jsou dostupné v přepínači pracovního kontextu.</p>
<?php if ($snapshot['superadmin']): ?>
<div class="alert alert-warning">Tento účet má roli Správce systému a může přepnout do všech pozic. Jednotlivá přiřazení se uplatní po změně na nižší roli.</div>
<?php endif; ?>

<h2 class="h5">
Pracovní pozice</h2>

<?php if (!$canManageAccess): ?>
<ul>
<?php foreach ($snapshot['positions'] as $assignment): ?>
<li><?= staffAdminH($definitions[$assignment['position_code']]['label'] ?? $assignment['position_code']) ?></li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<form method="post" class="row g-3">
<?= csrf_field() ?><input type="hidden" name="action" value="save_positions">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">

<?php foreach ($definitions as $code => $position): ?><div class="col-md-6">
<label class="d-flex gap-2 border rounded p-3 h-100">
<input class="form-check-input position-check flex-shrink-0" type="checkbox" name="positions[]" value="<?= staffAdminH($code) ?>"
<?= in_array($code, $assigned, true) ? 'checked' : '' ?>>
<span class="form-check-label ms-1">
<strong>
<?= staffAdminH($position['label']) ?></strong>
<span class="d-block small text-muted">
<?= staffAdminH($position['description']) ?></span>
</span>
</label>
</div>
<?php endforeach; ?>
<div class="col-md-6">
<label class="form-label" for="default-position">
Výchozí pozice po přihlášení</label>
<select class="form-select" id="default-position" name="default_position" required>
<?php foreach ($definitions as $code => $position): ?><option value="<?= staffAdminH($code) ?>" <?= $default === $code ? 'selected' : '' ?>>
<?= staffAdminH($position['label']) ?></option>
<?php endforeach; ?></select>
</div>

<div class="col-md-6">
<label class="form-label">
Důvod změny</label>
<input class="form-control" name="reason" minlength="5" maxlength="1000" required>
</div>

<div class="col-12">
<label class="form-check mb-2"><input class="form-check-input" name="confirmed" value="1" type="checkbox" required>
<span class="form-check-label">Potvrzuji změnu přístupů</span></label>
<button class="btn btn-success">
Uložit pracovní pozice</button>
</div>
</form>

<hr class="my-4">
<h2 class="h5">
Odebrat konkrétní pracovní pozici</h2>
<p class="small text-muted">
Pozici lze odebrat samostatně. Poslední pozice se nemaže; místo toho deaktivujte celý účet, aby zůstala zachována historie.</p>

<div class="list-group mb-4">
<?php foreach ($snapshot['positions'] as $positionRow): $positionCode = (string)$positionRow['position_code']; ?><div
class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
<div>
<strong>
<?= staffAdminH($definitions[$positionCode]['label'] ?? $positionCode) ?></strong>
<?= (int)$positionRow['is_default'] === 1 ? ' <span class="badge text-bg-primary">výchozí</span>' : '' ?></div>
<form method="post" class="d-flex flex-wrap gap-2 align-items-center" data-app-csp-handler="<?=htmlspecialchars(app_csp_nonce(), ENT_QUOTES, 'UTF-8')?>"
onsubmit="return confirm('Opravdu odebrat tuto pracovní pozici?');">
<?= csrf_field() ?><input type="hidden" name="action" value="remove_position">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">
<input type="hidden" name="position_code" value="<?= staffAdminH($positionCode) ?>">
<input class="form-control form-control-sm" name="reason" minlength="5" maxlength="1000" required placeholder="Důvod odebrání">
<label class="form-check"><input class="form-check-input" name="confirmed" value="1" type="checkbox" required>
<span class="form-check-label">Potvrdit odebrání</span></label>
<button class="btn btn-sm btn-outline-danger" <?= count($snapshot['positions']) <= 1 ? 'disabled title="Poslední pozici nelze odebrat; deaktivujte účet."' : '' ?>>
<i class="bi bi-person-dash me-1">
</i>
Odebrat pozici</button>
</form>
</div>
<?php endforeach; ?></div>
<?php endif; ?>

<?php if ($canManageTarget): ?>
<div class="border rounded p-3 <?= (int)$selected['aktivni'] === 1 ? 'border-danger-subtle bg-danger-subtle' : 'border-success-subtle bg-success-subtle' ?>">
<h2 class="h5">
<?= (int)$selected['aktivni'] === 1 ? 'Ukončit přístup do systému' : 'Obnovit přístup do systému' ?></h2>
<p class="small mb-3">
<?= (int)$selected['aktivni'] === 1
    ? 'Deaktivace člověka ihned odhlásí a zabrání dalšímu přihlášení. Účet, pozice i historické záznamy se nemažou.'
    : 'Aktivace znovu povolí přihlášení se zachovanými pracovními pozicemi.' ?></p>
<?php if (kbEnabled() && $canManageAccess && $selectedId !== $actorId && (int)$selected['aktivni'] === 1
    && in_array('coach', array_column($snapshot['positions'], 'position_code'), true)):
    $grant = kbStaffGrant($pdo, $selectedId); ?>
<details class="card p-3 mb-3"><summary>Trenérská knihovna · <?= empty($grant['chief']) ? 'Trenér' : 'Šéfredaktor' ?></summary>
<form method="post" class="mt-3"><?= csrf_field() ?>
<input type="hidden" name="action" value="library_chief">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">
<input type="hidden" name="revision" value="<?= (int)($grant['revision'] ?? 0) ?>">
<input type="hidden" name="chief" value="<?= empty($grant['chief']) ? 1 : 0 ?>">
<p>Šéfredaktor může číst i cizí koncepty, spravovat skupiny, vydávat metodiku a vidět statistiky.</p>
<label>Důvod pověření nebo odebrání <input class="form-control" name="reason" minlength="5" required></label>
<label><input required type="checkbox" name="confirmed" value="1"> Potvrzuji rozhodnutí vlastníka</label>
<button class="btn btn-outline-primary"><?= empty($grant['chief']) ? 'Jmenovat šéfredaktorem' : 'Odebrat pověření' ?></button></form></details>
<?php endif; ?>
<?php if ($selectedId === $actorId && (int)$selected['aktivni'] === 1): ?><div class="alert alert-secondary mb-0">
Vlastní pracovní účet zde nelze deaktivovat.</div>
<?php else: ?><form method="post" class="row g-2 align-items-end">
<?= csrf_field() ?><input type="hidden" name="action" value="set_active">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">
<input type="hidden" name="active" value="<?= (int)$selected['aktivni'] === 1 ? '0' : '1' ?>">
<div class="col-md-7">
<label class="form-label">
Důvod změny</label>
<input class="form-control" name="reason" minlength="5" maxlength="1000" required>
</div>
<div class="col-md-5">
<label class="form-check mb-2">
<input class="form-check-input" type="checkbox" name="confirmed" value="1" required>
 Potvrzuji změnu přístupu</label>
<button class="btn <?= (int)$selected['aktivni'] === 1 ? 'btn-danger' : 'btn-success' ?> w-100">
<?= (int)$selected['aktivni'] === 1 ? 'Deaktivovat pracovní účet' : 'Aktivovat pracovní účet' ?></button>
</div>
</form>
<?php endif; ?></div>

</div>
</div>

<?php endif; ?>
<?php if ($canManageAccess): ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
<h2 class="h5">Vlastní spotřeba baru</h2>
<p class="small text-muted">Povoluje odběr bez tržby. Člověk musí mít také barovou roli a aktivní účet.
Samotný superadmin ani administrátor baru toto zvláštní povolení nenahrazuje.</p>
<p>Aktuálně: <strong><?= $selected['own_consumption'] ? 'povolena' : 'nepovolena' ?></strong></p>
<form method="post" class="row g-2 align-items-end">
<?= csrf_field() ?><input type="hidden" name="action" value="set_consumption">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">
<input type="hidden" name="enabled" value="<?= $selected['own_consumption'] ? '0' : '1' ?>">
<div class="col-md-8"><label class="form-label" for="consumption-reason">Důvod změny vlastní spotřeby</label>
<input class="form-control" id="consumption-reason" name="reason" minlength="5" maxlength="1000" required></div>
<div class="col-md-4">
<label class="form-check"><input class="form-check-input" name="confirmed" value="1" type="checkbox" required>
<span class="form-check-label">Potvrdit změnu přístupu</span></label>
<button class="btn <?= $selected['own_consumption'] ? 'btn-outline-danger' : 'btn-outline-primary' ?>"
<?= (int)$selected['aktivni'] !== 1 && !$selected['own_consumption'] ? 'disabled' : '' ?>>
<?= $selected['own_consumption'] ? 'Odebrat vlastní spotřebu' : 'Povolit vlastní spotřebu' ?></button></div>
</form></div></div>
<?php endif; ?>

<?php if ($canManageTarget): ?>
<details class="card border-0 shadow-sm mb-4" <?= $renameAttempt ? 'open' : '' ?>>
<summary class="card-header bg-white">Změnit jméno pracovního účtu</summary>
<div class="card-body"><form method="post" class="row g-3">
<?= csrf_field() ?><input type="hidden" name="action" value="rename_trainer">
<input type="hidden" name="trainer_id" value="<?= $selectedId ?>">
<div class="col-md-6"><label class="form-label" for="trainer-name">Jméno a příjmení</label>
<input class="form-control" id="trainer-name" name="jmeno" value="<?= staffAdminH($renameName) ?>" maxlength="100" autocomplete="off" required></div>
<div class="col-md-6"><label class="form-label" for="rename-reason">Důvod změny jména</label>
<input class="form-control" id="rename-reason" name="reason" value="<?= staffAdminH($renameReason) ?>" minlength="5" maxlength="1000" required></div>
<div class="col-12"><button class="btn btn-success" type="submit">Uložit jméno</button></div>
</form></div></details>

<?php endif; ?>
<?php if ($canManageAccess): ?>
<div class="card border-0 shadow-sm">
<div class="card-body">
<h2 class="h5">Úroveň pracovního účtu</h2>
<p>Aktuální úroveň: <strong><?= staffAdminH(staffAccountRoles()[$snapshot['superadmin'] ? 'superadmin' : $selected['role']]) ?></strong></p>
<a class="btn btn-outline-primary" href="sprava_treneru.php?id=<?= $selectedId ?>#trener-form">Změnit roli pracovního účtu</a>
</div></div>
<?php endif; ?>

<?php endif; ?></section>
</div>
<?php
require_once __DIR__ . '/includes/staff_account_form.php';
staffRenderAccountForm();
?>
</main>
</body>
</html>
