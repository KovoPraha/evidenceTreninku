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
require_once __DIR__ . '/includes/staff_account_form.php';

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

if (!isset($_GET['id']) && empty($_SESSION['flash_error']) && empty($_SESSION['flash_success'])) {
    header('Location: sprava_pracovnich_pozic.php#trener-form');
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
</head>
<body>
<?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4">
  <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Správa pracovních účtů</h1>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-primary" href="sprava_pracovnich_pozic.php">Lidé a přístupy</a>
      <a class="btn btn-primary" href="sprava_pracovnich_pozic.php#trener-form">Přidat účet</a>
    </div>
  </div>

  <?php foreach (['success' => 'success', 'error' => 'danger'] as $flash => $style): ?>
    <?php if (!empty($_SESSION['flash_' . $flash])): ?>
      <div class="alert alert-<?= $style ?>" role="status"><?= $esc($_SESSION['flash_' . $flash]) ?></div>
      <?php unset($_SESSION['flash_' . $flash]); ?>
    <?php endif; ?>
  <?php endforeach; ?>

  <p>Svěřence a soupisky trenérovi přiděluje vedoucí sportu. Změna role může odebrat pracovní pozice a ukončit přihlášení.</p>
  <?php staffRenderAccountForm($selected, $selectedId); ?>
</main>
</body>
</html>
