<?php
require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../csrf_helper.php';
require_once __DIR__ . '/../includes/auth_rate_limit.php';
require_once __DIR__ . '/../includes/unified_account.php';
require_once __DIR__ . '/../includes/child_access.php';
header('Referrer-Policy: no-referrer');
require_once __DIR__ . '/../includes/public_login_destination.php';

if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$manualPassword = ($_GET['docasne'] ?? '') === '1';
$requestedReturn = $_POST['redirect'] ?? $_GET['redirect'] ?? null;

$athleteOnly = ($legacyAthleteLogin ?? false) || ($_POST['athlete'] ?? $_GET['sportovec'] ?? '') === '1';
$athleteDestination = bookingAthleteDestination($requestedReturn);
$widgetReturn = parse_url($athleteDestination, PHP_URL_PATH) === 'widgety.php';
if (isset($_SESSION['sportovec_pristup_id']) && ($athleteOnly || $widgetReturn)) {
    header('Location: ' . $athleteDestination, true, 303);
    exit;
}
if (!$athleteOnly && isset($_SESSION['verejny_uzivatel_id'])) {
    header('Location: ' . publicLoginDestination($requestedReturn, isset($_SESSION['trener_id'])));
    exit;
}

$errors = isset($_GET['session']) && $_GET['session'] === 'expired'
    ? ['Přihlášení již není platné. Přihlaste se znovu.']
    : [];
$registrationReturn = $athleteOnly ? $athleteDestination : publicLoginDestination($requestedReturn, false);
$modeQuery = $athleteOnly ? 'sportovec=1&' : '';
$input = $_POST['email'] ?? $_POST['login'] ?? '';
$identifier = is_string($input) ? strtolower(trim($input)) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Neplatný token.';
    } else {
        $heslo = is_string($_POST['heslo'] ?? null) ? $_POST['heslo'] : '';
        try {
            $clientIp = auth_rate_limit_request_ip();
            $rateScope = 'public_login';
            $tryPublic = !$athleteOnly && filter_var($identifier, FILTER_VALIDATE_EMAIL);
            $rateAllowed = !$tryPublic || auth_rate_limit_reserve_attempt($pdo, $rateScope, $identifier, $clientIp);
            $identity = null;
            $newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
            $confirmation = is_string($_POST['new_password_confirm'] ?? null) ? $_POST['new_password_confirm'] : '';
            if ($manualPassword) {
                require_once __DIR__ . '/../includes/manual_account_access.php';
            }
            if ($rateAllowed && $tryPublic) {
                if (!$manualPassword || manualAccountAccessReplace($pdo, 'public', $identifier, $heslo, $newPassword, $confirmation)) {
                    $identity = unifiedAccountAuthenticate($pdo, $identifier, $manualPassword ? $newPassword : $heslo);
                }
            }

            if ($rateAllowed && $identity === null) {
                $scope = 'athlete_login';
                $login = childAccessLoginKey($pdo, $identifier);
                $rateAllowed = auth_rate_limit_reserve_attempt($pdo, $scope, $login ?? $identifier, $clientIp);
                if ($rateAllowed && $login !== null
                    && (!$manualPassword || manualAccountAccessReplace($pdo, 'child', $login, $heslo, $newPassword, $confirmation))) {
                    $account = childAccessAuthenticate($pdo, $login, $manualPassword ? $newPassword : $heslo);
                    if ($account !== null) {
                        childAccessRecordLogin($pdo, (int)$account['id']);
                        auth_rate_limit_record_success($pdo, $scope, $login, $clientIp);
                        if ($tryPublic) {
                            auth_rate_limit_record_success($pdo, $rateScope, $identifier, $clientIp);
                        }
                        auth_session_clear_identity('trainer');
                        auth_session_clear_identity('public');
                        auth_session_clear_identity('child');
                        app_session_mark_identity_changed();
                        app_session_mark_authenticated();
                        auth_session_bind_child((int)$account['id'], (int)$account['session_version']);
                        $_SESSION['sportovec_pristup_jmeno'] = $account['jmeno'] . ' ' . $account['prijmeni'];
                        header('Location: ' . $athleteDestination, true, 303);
                        exit;
                    }
                }
            }
            if (!$rateAllowed || $identity === null) {
                $errors[] = $rateAllowed
                    ? ($manualPassword ? 'Nesprávné údaje nebo neplatné dočasné heslo.'
                        : 'Nesprávný e-mail, přihlašovací jméno nebo heslo. Pokud adresu sdílíte, použijte přihlašovací jméno z karty KIS.')
                    : 'Příliš mnoho pokusů o přihlášení. Zkuste to prosím znovu za několik minut.';
            } elseif (!$identity['public']['email_overeno']) {
                auth_rate_limit_record_success($pdo, $rateScope, $identifier, $clientIp);
                $errors[] = 'Email není ověřen. Zkontrolujte svou schránku.';
            } else {
                auth_rate_limit_record_success($pdo, $rateScope, $identifier, $clientIp);
                app_session_mark_authenticated();
                unset(
                    $_SESSION['sportovec_pristup_id'],
                    $_SESSION['sportovec_pristup_jmeno'],
                    $_SESSION['sportovec_pristup_session_version'],
                    $_SESSION['sportovec_pristup_last_verified']
                );
                auth_session_bind_public_user(
                    (int)$identity['public']['id'],
                    (int)$identity['public']['session_version']
                );
                $_SESSION['verejny_uzivatel_jmeno'] = trim(
                    (string)$identity['public']['jmeno'] . ' ' . (string)$identity['public']['prijmeni']
                );
                if ($identity['trainer'] !== null) {
                    auth_session_bind_trainer(
                        (int)$identity['trainer']['id'],
                        (int)$identity['trainer']['session_version']
                    );
                    $_SESSION['trener_jmeno'] = (string)$identity['trainer']['jmeno'];
                    $_SESSION['login_time'] = time();
                    auth_session_refresh_trainer_authorization($pdo, (int)$identity['trainer']['id']);
                }
                // Jen interní relativní cíl; fragment zachová návrat ke konkrétní akci.
                header('Location: ' . publicLoginDestination($requestedReturn, $identity['trainer'] !== null));
                exit;
            }
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        } catch (Throwable $exception) {
            error_log('Public login authentication error: ' . get_class($exception));
            $errors[] = 'Přihlášení momentálně není dostupné. Zkuste to znovu.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Přihlášení do KIS — Kovopraha</title>
    <?php appUiAssets(); ?>
</head>
<body class="bg-light">
<?php publicShellNav(); ?>

<div class="container mt-5" style="max-width:420px">
    <div class="card shadow">
        <div class="card-body p-4">
            <?php if ($manualPassword): ?>
                <h1 class="h4 mb-2 text-center">Změna dočasného hesla</h1>
                <p class="text-center text-muted small mb-4">Zadejte heslo od správce a zvolte si vlastní heslo pro přihlášení do KIS.</p>
            <?php else: ?>
                <h1 class="h4 mb-2 text-center"><i class="bi bi-box-arrow-in-right me-2"></i>Přihlášení</h1>
                <p class="text-center text-muted small mb-4"><?= $widgetReturn
                    ? 'Po přihlášení se vrátíte k propojení widgetu.'
                    : 'Použijte e-mail nebo přihlašovací jméno sportovce z karty KIS.' ?></p>
            <?php endif; ?>

            <?php if (isset($_SESSION['sportovec_pristup_id'])): ?>
                <div class="alert alert-info small" role="status">
                    Nyní jste přihlášený jako sportovec. Přihlášením rodičovského účtu se sportovní režim bezpečně ukončí.
                </div>
            <?php endif; ?>

            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger"><?= h($e) ?></div>
            <?php endforeach; ?>

            <form method="post" action="prihlaseni.php<?= $manualPassword ? '?docasne=1' : '' ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="redirect" value="<?=h(bookingReturnDestination($requestedReturn))?>">
                <div class="mb-3">
                    <label class="form-label" for="login-email">E-mail nebo přihlašovací jméno</label>
                    <input type="text" autocapitalize="none" spellcheck="false" name="email" id="login-email" class="form-control"
                           value="<?= h($identifier) ?>" autocomplete="username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="login-password"><?= $manualPassword ? 'Dočasné heslo' : 'Heslo' ?></label>
                    <input type="password" name="heslo" id="login-password" class="form-control" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="athlete-only" name="athlete" value="1" <?= $athleteOnly ? 'checked' : '' ?>>
                    <label class="form-check-label" for="athlete-only">Přihlásit pouze samostatný účet sportovce</label>
                </div>
                <?php if ($manualPassword) {
                    require __DIR__ . '/../includes/manual_account_password_fields.php';
                } ?>
                <button type="submit" class="btn btn-primary w-100"><?= $manualPassword ? 'Uložit heslo a přihlásit se' : 'Přihlásit se' ?></button>
            </form>
            <p class="text-center small mt-3">
                <?php if ($manualPassword): ?>
                    <a href="prihlaseni.php?<?= h($modeQuery) ?>redirect=<?=rawurlencode($registrationReturn)?>">Zpět na přihlášení</a>
                <?php else: ?>
                    <a href="prihlaseni.php?docasne=1&amp;<?= h($modeQuery) ?>redirect=<?=rawurlencode($registrationReturn)?>">Mám dočasné heslo od správce</a>
                <?php endif; ?>
            </p>
            <?php if (!$manualPassword): ?>
                <p class="text-center text-muted small mt-3">
                    Nemáte účet? <a href="registrace.php?redirect=<?=rawurlencode(bookingReturnDestination($requestedReturn))?>">Zaregistrujte se</a>
                </p>
                <p class="text-center small"><a href="zapomenute_heslo.php">Zapomenuté heslo</a></p>
                <p class="text-center small"><a href="znovu_overit_email.php?redirect=<?=rawurlencode($registrationReturn)?>">Ověřovací e-mail nedorazil?</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php publicShellFooter(); ?>
</body>
</html>
