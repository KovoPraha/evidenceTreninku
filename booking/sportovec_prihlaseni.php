<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/csrf_helper.php';
require_once dirname(__DIR__) . '/includes/auth_rate_limit.php';
require_once dirname(__DIR__) . '/includes/child_access.php';

if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}

function childLoginH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

require_once dirname(__DIR__) . '/includes/booking_return.php';
$destination = bookingAthleteDestination($_POST['redirect'] ?? $_GET['redirect'] ?? null);

if (isset($_SESSION['sportovec_pristup_id'])) {
    header('Location: ' . $destination);
    exit;
}

$manualPassword = ($_GET['docasne'] ?? '') === '1';
$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Neplatný bezpečnostní token.';
    } else {
        $login = is_string($_POST['login'] ?? null) ? trim($_POST['login']) : '';
        $password = is_string($_POST['heslo'] ?? null) ? $_POST['heslo'] : '';
        try {
            $scope = 'athlete_login';
            $ipAddress = auth_rate_limit_request_ip();
            $allowed = auth_rate_limit_reserve_attempt($pdo, $scope, $login, $ipAddress);
            $account = null;
            if ($allowed && $manualPassword) {
                require_once dirname(__DIR__) . '/includes/manual_account_access.php';
                $newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
                $confirmation = is_string($_POST['new_password_confirm'] ?? null) ? $_POST['new_password_confirm'] : '';
                if (manualAccountAccessReplace($pdo, 'child', $login, $password, $newPassword, $confirmation)) {
                    $account = childAccessAuthenticate($pdo, $login, $newPassword);
                }
            } elseif ($allowed) {
                $account = childAccessAuthenticate($pdo, $login, $password);
            }
            if ($account === null) {
                $errors[] = $manualPassword
                    ? 'Přihlašovací jméno nebo dočasné heslo je nesprávné či neplatné.'
                    : 'Nesprávné přihlašovací jméno nebo heslo.';
            } else {
                auth_rate_limit_record_success($pdo, $scope, $login, $ipAddress);
                childAccessRecordLogin($pdo, (int)$account['id']);

                // Athlete mode is deliberately exclusive. It must never inherit
                // parent, sibling or trainer privileges from an existing browser session.
                auth_session_clear_identity('trainer');
                auth_session_clear_identity('public');
                auth_session_clear_identity('child');
                app_session_mark_identity_changed();
                app_session_mark_authenticated();
                auth_session_bind_child((int)$account['id'], (int)$account['session_version']);
                $_SESSION['sportovec_pristup_jmeno'] = $account['jmeno'] . ' ' . $account['prijmeni'];
                header('Location: ' . $destination, true, 303);
                exit;
            }
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        } catch (Throwable $exception) {
            error_log('Athlete login failed: ' . get_class($exception));
            $errors[] = 'Přihlášení nyní není dostupné. Zkuste to znovu.';
        }
    }
}
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Přihlášení sportovce — Kovopraha</title>
    <?php appUiAssets(); ?>
</head>
<body class="bg-light">
<?php publicShellNav(); ?>
<main class="container py-5" style="max-width:440px">
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <h1 class="h4 text-center mb-2"><?= $manualPassword ? 'Změna dočasného hesla' : 'Přihlášení sportovce' ?></h1>
        <p class="text-muted text-center small"><?= $manualPassword
            ? 'Zadejte heslo od správce a zvolte si vlastní heslo pro přihlášení do KIS.'
            : 'Zobrazíte vlastní tréninky, soupisky, události a platby.' ?></p>
        <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= childLoginH($error) ?></div><?php endforeach; ?>
        <form method="post">
            <input type="hidden" name="redirect" value="<?= childLoginH($destination) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label for="athlete-login" class="form-label">Přihlašovací jméno</label><input id="athlete-login" class="form-control" name="login" value="<?=
            childLoginH(is_string($_POST['login'] ?? null) ? $_POST['login'] : '') ?>" autocomplete="username" required autofocus></div>
            <div class="mb-3"><label for="athlete-password" class="form-label"><?= $manualPassword ? 'Dočasné heslo' : 'Heslo' ?></label><?php
?><input id="athlete-password" class="form-control" type="password" name="heslo" autocomplete="current-password" required></div>
            <?php if ($manualPassword) {
                require dirname(__DIR__) . '/includes/manual_account_password_fields.php';
            } ?>
            <button class="btn btn-primary w-100"><?= $manualPassword ? 'Uložit heslo a přihlásit se' : 'Přihlásit se' ?></button>
        </form>
        <?php if ($manualPassword): ?>
            <p class="text-center small mt-3 mb-0"><a href="sportovec_prihlaseni.php">Zpět na přihlášení</a></p>
        <?php else: ?>
            <p class="text-center small mt-3"><a href="sportovec_prihlaseni.php?docasne=1">Mám dočasné heslo od správce</a></p>
            <p class="text-center small mb-0"><a href="zapomenute_heslo.php">Zapomenuté heslo</a></p>
        <?php endif; ?>
    </div></div>
</main>
<?php publicShellFooter(); ?>
</body>
</html>
