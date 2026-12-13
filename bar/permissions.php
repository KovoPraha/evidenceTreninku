<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bar/bootstrap.php';
$pdo = barBootstrap();
require_once dirname(__DIR__) . '/csrf_helper.php';
require_once dirname(__DIR__) . '/includes/bar/web.php';
barRequireWebActor($pdo, 'manage_permissions');
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        if (!is_string($_POST['csrf_token'] ?? null) || !csrf_verify($_POST['csrf_token'])) {
            throw new InvalidArgumentException('Formulář vypršel. Obnovte stránku.');
        }
        $id = filter_var($_POST['trainer_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $action = $_POST['action'] ?? null;
        if ($id === false || !in_array($action, ['grant', 'revoke'], true)
            || !is_string($_POST['reason'] ?? null) || ($_POST['confirmed'] ?? null) !== '1') {
            throw new InvalidArgumentException('Vyberte účet, operaci a důvod.');
        }
        barSetConsumptionPermission($pdo, $id, $action === 'grant', $_POST['reason']);
        header('Location: ' . appUiUrl('bar/permissions.php'), true, 303);
        exit;
    } catch (DomainException | InvalidArgumentException $exception) {
        http_response_code(400);
        $error = $exception->getMessage();
    }
}
$accounts = $pdo->query('SELECT t.id,t.jmeno,t.aktivni,p.trainer_id AS consumption_allowed FROM treneri t '
    . "LEFT JOIN kis_bar_permissions p ON p.trainer_id=t.id AND p.permission_code='own_consumption' ORDER BY t.jmeno,t.id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Vlastní spotřeba baru | KIS</title>
    <?php appUiAssets(); ?>
</head>
<body>
<?php require dirname(__DIR__) . '/hlavicka.php'; ?>
<main class="container py-4">
    <h1>Oprávnění vlastní spotřeby baru</h1>
    <p>Povoluje odběr bez tržby. Samotná administrace baru toto právo nedává. K odběru musí mít účet také aktivní barovou pozici.</p>
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= barH($error) ?></div><?php endif; ?>
    <a class="btn btn-primary mb-3" href="../sprava_pracovnich_pozic.php">Vybrat pracovníka a změnit povolení</a>
    <h2 class="h4">Přidělená oprávnění</h2>
    <ul>
    <?php foreach ($accounts as $account): ?>
        <?php if ($account['consumption_allowed'] !== null): ?>
            <li><a href="../sprava_pracovnich_pozic.php?trainer_id=<?= (int)$account['id'] ?>#uprava-pristupu">
            <?= barH($account['jmeno']) ?> · #<?= (int)$account['id'] ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
    </ul>
</main>
</body>
</html>
