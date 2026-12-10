<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/staff_account_lifecycle.php';

staffRequireActivePosition('system_admin');
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
$actorId = (int)$_SESSION['trener_id'];
$actorIsSuperadmin = staffIsSuperadmin();
$roleLabels = staffAccountRoles();
$positionLabels = array_column(staffPositionDefinitions(), 'label', 'code');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $id = 0;
    try {
        if (!is_string($_POST['csrf_token'] ?? null) || !csrf_verify($_POST['csrf_token'])) {
            throw new InvalidArgumentException('Neplatný CSRF token.');
        }
        $action = $_POST['akce'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            $revision = filter_var($_POST['revision'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $retain = $_POST['retain_positions'] ?? [];
            $role = $_POST['role'] ?? '';
            if ($id === false || !is_array($retain) || !is_string($role)
                || !is_string($_POST['jmeno'] ?? null) || !is_string($_POST['email'] ?? null)
                || !is_string($_POST['heslo'] ?? null) || !is_string($_POST['reason'] ?? null)) {
                throw new InvalidArgumentException('Zkontrolujte údaje pracovního účtu.');
            }
            $id = staffAccountSave(
                $pdo,
                $id,
                $actorId,
                $_POST['jmeno'],
                $_POST['email'],
                $_POST['heslo'],
                $role,
                $retain,
                $revision === false ? null : $revision,
                $_POST['reason'],
                ($_POST['confirmed'] ?? null) === '1'
            );
            $_SESSION['flash_success'] = 'Změna pracovního účtu byla uložena.';
        } elseif ($action === 'set_active') {
            $id = filter_var($_POST['trainer_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false || !in_array($_POST['active'] ?? null, ['0', '1'], true)
                || !is_string($_POST['reason'] ?? null)) {
                throw new InvalidArgumentException('Vyberte platný účet a stav.');
            }
            $result = staffAccountSetActive(
                $pdo,
                $id,
                $actorId,
                $_POST['active'] === '1',
                $_POST['reason'],
                ($_POST['confirmed'] ?? null) === '1'
            );
            $_SESSION['flash_success'] = $result['changed']
                ? ($result['active'] ? 'Pracovní účet byl aktivován.' : 'Pracovní účet byl deaktivován.')
                : 'Stav účtu se nezměnil.';
        } else {
            throw new InvalidArgumentException('Neznámá změna pracovního účtu.');
        }
    } catch (DomainException $exception) {
        http_response_code(403);
        header('Cache-Control: no-store, private');
        exit($exception->getMessage());
    } catch (InvalidArgumentException | StaffAccountLifecycleException $exception) {
        $_SESSION['flash_error'] = $exception->getMessage();
    } catch (Throwable $exception) {
        error_log('Staff account write failed: ' . $exception::class . ' (' . $exception->getCode() . ')');
        $_SESSION['flash_error'] = 'Změnu pracovního účtu se nepodařilo uložit.';
    }
    header('Location: sprava_treneru.php' . ($id > 0 ? '?id=' . $id . '#trener-form' : ''), true, 303);
    exit;
}

$trainers = $pdo->query(
    'SELECT t.id,t.jmeno,t.email,t.role,t.aktivni,t.session_version,s.trainer_id AS superadmin,'
    . ' (SELECT COUNT(*) FROM trenink_trener tt WHERE tt.trener_id=t.id) AS pocet_treninku '
    . 'FROM treneri t LEFT JOIN staff_superadmins s ON s.trainer_id=t.id '
    . 'ORDER BY (s.trainer_id IS NOT NULL) DESC,t.role DESC,t.jmeno'
)->fetchAll(PDO::FETCH_ASSOC);
$positionsByAccount = [];
foreach ($pdo->query('SELECT trainer_id,position_code FROM staff_user_positions ORDER BY position_code') as $row) {
    $positionsByAccount[(int)$row['trainer_id']][] = $row['position_code'];
}
$selected = null;
$selectedId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
foreach ($trainers as &$trainer) {
    $trainer['positions'] = $positionsByAccount[(int)$trainer['id']] ?? [];
    $trainer['level'] = $trainer['superadmin'] !== null ? 'superadmin' : $trainer['role'];
    $trainer['editable'] = $actorIsSuperadmin || !staffAccessIsPrivileged(
        $trainer['role'],
        $trainer['superadmin'] !== null,
        $trainer['positions']
    );
    if ((int)$trainer['id'] === $selectedId && $trainer['editable']) {
        $selected = $trainer;
    }
}
unset($trainer);
$esc = static fn (mixed $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Správa pracovních účtů | KIS</title>
  <?php appUiAssets(); ?>
  <style nonce="<?= $esc(app_csp_nonce()) ?>">
    @media (max-width: 767.98px) {
      .staff-accounts-table thead { display:none; }
      .staff-accounts-table, .staff-accounts-table tbody, .staff-accounts-table tr, .staff-accounts-table td { display:block; width:100%; }
      .staff-accounts-table tr { margin:.75rem; width:calc(100% - 1.5rem); border:1px solid var(--bs-border-color); border-radius:.75rem; padding:.65rem; }
      .staff-accounts-table td { border:0; padding:.35rem .25rem; overflow-wrap:anywhere; }
      .staff-accounts-table td::before { content:attr(data-label); display:block; color:var(--bs-secondary-color); font-size:.75rem; font-weight:700; }
    }
  </style>
</head>
<body>
<?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4">
  <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Správa pracovních účtů</h1>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-primary" href="sprava_pracovnich_pozic.php">Lidé a přístupy</a>
      <a class="btn btn-primary" href="sprava_treneru.php#trener-form">Přidat účet</a>
    </div>
  </div>

  <?php foreach (['success' => 'success', 'error' => 'danger'] as $flash => $style): ?>
    <?php if (!empty($_SESSION['flash_' . $flash])): ?>
      <div class="alert alert-<?= $style ?>" role="status"><?= $esc($_SESSION['flash_' . $flash]) ?></div>
      <?php unset($_SESSION['flash_' . $flash]); ?>
    <?php endif; ?>
  <?php endforeach; ?>

  <section class="card shadow-sm mb-4">
    <h2 class="h5 card-header">Pracovní účty</h2>
    <div class="table-responsive">
      <table class="table table-hover mb-0 staff-accounts-table">
        <thead><tr><th>Jméno</th><th>E-mail</th><th>Role</th><th>Stav</th><th>Tréninky</th><th>Akce</th></tr></thead>
        <tbody>
        <?php foreach ($trainers as $trainer): $id = (int)$trainer['id']; ?>
          <tr>
            <td data-label="Jméno"><strong><?= $esc($trainer['jmeno']) ?></strong><?= $id === $actorId ? ' · Vy' : '' ?></td>
            <td data-label="E-mail"><?= $esc($trainer['email']) ?></td>
            <td data-label="Role">
              <span class="badge <?= $trainer['level'] === 'superadmin' ? 'text-bg-warning' : 'text-bg-secondary' ?>">
                <?= $esc($roleLabels[$trainer['level']] ?? $trainer['level']) ?>
              </span>
            </td>
            <td data-label="Stav"><?= $trainer['aktivni'] ? 'Aktivní' : 'Deaktivovaný' ?></td>
            <td data-label="Tréninky"><?= (int)$trainer['pocet_treninku'] ?></td>
            <td data-label="Akce">
              <?php if ($trainer['editable']): ?>
                <div class="d-flex flex-wrap gap-2">
                  <a class="btn btn-sm btn-outline-primary" href="?id=<?= $id ?>#trener-form"
                     aria-label="Upravit účet <?= $esc($trainer['jmeno']) ?>">Upravit</a>
                  <?php if ($id !== $actorId): ?>
                    <form method="post" class="d-flex flex-wrap align-items-center gap-2">
                      <?= csrf_field() ?>
                      <input type="hidden" name="akce" value="set_active">
                      <input type="hidden" name="trainer_id" value="<?= $id ?>">
                      <input type="hidden" name="active" value="<?= $trainer['aktivni'] ? '0' : '1' ?>">
                      <input class="form-control form-control-sm w-auto" name="reason" minlength="5" maxlength="1000" required
                             placeholder="Důvod změny" aria-label="Důvod změny účtu <?= $esc($trainer['jmeno']) ?>">
                      <label class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="confirmed" value="1" required>
                        <span class="small">Potvrdit změnu</span>
                      </label>
                      <button class="btn btn-sm btn-outline-secondary"><?= $trainer['aktivni'] ? 'Deaktivovat' : 'Aktivovat' ?></button>
                    </form>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="card shadow-sm" id="trener-form">
    <h2 class="h5 card-header"><?= $selected ? 'Upravit pracovní účet' : 'Přidat pracovní účet' ?></h2>
    <?php if ($selectedId !== false && $selected === null): ?>
      <p class="card-body mb-0">Vybraný účet není k dispozici k úpravě.</p>
    <?php else: ?>
      <form method="post" action="sprava_treneru.php" class="card-body row g-3">
        <?= csrf_field() ?>
        <input type="hidden" name="akce" value="save">
        <input type="hidden" name="id" value="<?= (int)($selected['id'] ?? 0) ?>">
        <input type="hidden" name="revision" value="<?= (int)($selected['session_version'] ?? 0) ?>">

        <div class="col-md-4">
          <label for="trener-jmeno" class="form-label">Jméno</label>
          <input type="text" name="jmeno" id="trener-jmeno" class="form-control" maxlength="100"
                 value="<?= $esc($selected['jmeno'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
          <label for="trener-email" class="form-label">E-mail</label>
          <input type="email" name="email" id="trener-email" class="form-control"
                 value="<?= $esc($selected['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
          <label for="trener-heslo" class="form-label">Heslo</label>
          <input type="password" name="heslo" id="trener-heslo" class="form-control" autocomplete="new-password"
                 minlength="12" maxlength="200" <?= $selected ? '' : 'required' ?> aria-describedby="heslo-hint">
          <div class="form-text" id="heslo-hint">
            <?= $selected ? 'Prázdné pole ponechá dosavadní heslo.' : 'Povinné pro nový účet.' ?>
            Zadejte alespoň 12 znaků a nejvýše 72 bajtů.
          </div>
        </div>
        <div class="col-md-4">
          <label for="trener-role" class="form-label">Role</label>
          <?php if ($actorIsSuperadmin): ?>
            <select name="role" id="trener-role" class="form-select">
              <?php foreach ($roleLabels as $code => $label): ?>
                <option value="<?= $esc($code) ?>" <?= ($selected['level'] ?? 'trener') === $code ? 'selected' : '' ?>><?= $esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <input id="trener-role" class="form-control" value="<?= $esc($roleLabels[$selected['level'] ?? 'trener']) ?>" readonly>
          <?php endif; ?>
        </div>
        <div class="col-md-8">
          <label for="account-reason" class="form-label">Důvod změny</label>
          <input type="text" name="reason" id="account-reason" class="form-control" minlength="5" maxlength="1000" required>
        </div>
        <?php if ($actorIsSuperadmin): ?>
          <div class="col-12">
            <details <?= $selected ? 'open' : '' ?>>
              <summary>Pracovní pozice při založení účtu nebo změně role</summary>
              <ul class="mb-2 mt-2">
                <?php foreach ($roleLabels as $code => $label): ?>
                  <li><strong><?= $esc($label) ?></strong> · <?= $code === 'superadmin'
                    ? 'Všechny pozice. Dosavadní jednotlivá přiřazení zůstávají.'
                    : $esc(implode(', ', array_intersect_key($positionLabels, array_flip(staffAccountRolePositions($code))))) ?></li>
                <?php endforeach; ?>
              </ul>
              <?php if (!empty($selected['positions'])): ?>
                <fieldset>
                  <legend class="fs-6">Které stávající pozice ponechat navíc při změně na Trenéra, Správce nebo Administrátora</legend>
                  <?php foreach ($selected['positions'] as $code): ?>
                    <label class="form-check">
                      <input class="form-check-input" type="checkbox" name="retain_positions[]" value="<?= $esc($code) ?>">
                      <span class="form-check-label"><?= $esc($positionLabels[$code] ?? $code) ?></span>
                    </label>
                  <?php endforeach; ?>
                </fieldset>
              <?php endif; ?>
            </details>
          </div>
        <?php endif; ?>
        <div class="col-12">
          <label class="form-check">
            <input class="form-check-input" type="checkbox" name="confirmed" value="1" required>
            <span class="form-check-label">Potvrzuji uložení pracovního účtu a zvolené změny přístupu</span>
          </label>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-success">Uložit</button>
          <?php if ($selected): ?><a href="sprava_treneru.php" class="btn btn-outline-secondary">Zavřít úpravu</a><?php endif; ?>
        </div>
      </form>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
