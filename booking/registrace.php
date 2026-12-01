<?php
require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../csrf_helper.php';
require_once __DIR__ . '/../includes/one_time_token.php';
require_once __DIR__ . '/../includes/public_profile.php';
require_once __DIR__ . '/../includes/app_url.php';
require_once __DIR__ . '/../includes/password_security.php';
require_once __DIR__ . '/../includes/auth_rate_limit.php';
require_once __DIR__ . '/../includes/auth_mail_outbox.php';
require_once __DIR__ . '/../includes/mail_request_audit.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Database bootstrap unavailable.');
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function registrationSafeRedirect(mixed $value): string
{
    return bookingReturnDestination($value, 'sportovni_prehled.php');
}

$purpose = (string)($_POST['ucel'] ?? $_GET['purpose'] ?? 'rodina');
if (!in_array($purpose, ['nakup', 'sport', 'rodina'], true)) {
    $purpose = 'rodina';
}
$explicitReturn = bookingReturnDestination($_POST['redirect'] ?? $_GET['redirect'] ?? '');
$redirect = bookingRegistrationDestination($explicitReturn, $purpose);
if (isset($_SESSION['verejny_uzivatel_id'])) {
    header('Location: ' . $redirect);
    exit;
}

$errors  = [];
$success = false;
$existingAccount = false;
$requestId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = bin2hex(random_bytes(16));
    $auditReady = false;
    $auditFinished = false;
    $auditOutcome = 'rejected';
    $auditReason = 'invalid_input';
    try {
        mailRequestAuditStart($pdo, $requestId, 'registration', is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
        $auditReady = true;
    } catch (Throwable $exception) {
        error_log('Registration audit start failed: request_id=' . $requestId . ' class=' . get_class($exception));
        $errors[] = 'Registrace momentálně není dostupná. Zkuste to později.';
    }
    if ($auditReady && !csrf_verify($_POST['csrf_token'] ?? '')) {
        $auditReason = 'csrf_invalid';
        $errors[] = 'Neplatný CSRF token.';
    } elseif ($auditReady) {
        $jmeno    = trim($_POST['jmeno']    ?? '');
        $prijmeni = trim($_POST['prijmeni'] ?? '');
        $email    = strtolower(trim($_POST['email']  ?? ''));
        $telefon  = trim($_POST['telefon']  ?? '');
        $purpose  = (string)($_POST['ucel'] ?? 'rodina');
        $narozeni = trim($_POST['narozeni'] ?? '');
        $heslo    = $_POST['heslo']         ?? '';
        $heslo2   = $_POST['heslo2']        ?? '';

        try {
            if (!auth_rate_limit_reserve_attempt(
                $pdo,
                'public_registration',
                $email,
                auth_rate_limit_request_ip()
            )) {
                $auditReason = 'rate_limited';
                $errors[] = 'Příliš mnoho pokusů. Zkuste registraci později.';
            }
        } catch (Throwable $exception) {
            $auditOutcome = 'failed';
            $auditReason = 'rate_limit_error';
            error_log('booking/registrace.php rate limit: request_id=' . $requestId . ' class=' . get_class($exception));
            $errors[] = 'Registrace momentálně není dostupná. Zkuste to později.';
        }

        if (!$jmeno) {
            $errors[] = 'Zadejte jméno.';
        }
        if (!$prijmeni) {
            $errors[] = 'Zadejte příjmení.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Neplatná emailová adresa.';
        }
        if (!in_array($purpose, ['nakup', 'sport', 'rodina'], true)) {
            $errors[] = 'Vyberte, k čemu budete účet používat.';
        }
        if ($purpose === 'sport') {
            $birth = DateTimeImmutable::createFromFormat('!Y-m-d', $narozeni);
            if (!$birth || $birth->format('Y-m-d') !== $narozeni
                || $birth > new DateTimeImmutable('today') || $birth < new DateTimeImmutable('1900-01-01')) {
                $errors[] = 'Pro sportovní účet zadejte platné datum narození.';
            }
        }
        try {
            passwordPolicyValidate($heslo);
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        }
        if ($heslo !== $heslo2) {
            $errors[] = 'Hesla se neshodují.';
        }

        if (empty($errors)) {
            // Kontrola duplicity
            try {
                $st = $pdo->prepare(
                    "SELECT id FROM verejni_uzivatele WHERE LOWER(email)=? "
                    . "UNION SELECT id FROM treneri WHERE LOWER(email)=? LIMIT 1"
                );
                $st->execute([$email, $email]);
                $existingAccount = $st->fetchColumn() !== false;
            } catch (Throwable $exception) {
                $auditOutcome = 'failed';
                $auditReason = 'lookup_error';
                error_log('Registration lookup failed: request_id=' . $requestId . ' class=' . get_class($exception));
                $errors[] = 'Registrace momentálně není dostupná. Zkuste to později.';
            }
        }

        if (empty($errors) && $existingAccount) {
            // Stejná odpověď jako u nové registrace brání zjišťování existence účtu.
            $auditReason = 'account_exists';
            $success = true;
        }

        if (empty($errors) && !$existingAccount) {
            try {
                $verification = one_time_token_issue(ONE_TIME_TOKEN_EMAIL_VERIFICATION, 3 * 86400);
                $pdo->beginTransaction();
                $pdo->prepare("
                    INSERT INTO verejni_uzivatele
                        (jmeno, prijmeni, email, heslo_hash, telefon, verifikacni_token,
                         verifikacni_token_expires_at)
                    VALUES (?,?,?,?,?,?,?)
                ")->execute([
                    $jmeno,
                    $prijmeni,
                    $email,
                    password_hash($heslo, PASSWORD_DEFAULT),
                    $telefon ?: null,
                    $verification['hash'],
                    $verification['expires_at'],
                ]);
                $accountId = (int)$pdo->lastInsertId();
                if ($purpose === 'sport') {
                    publicProfileSave(
                        $pdo,
                        $accountId,
                        $jmeno,
                        $prijmeni,
                        $narozeni,
                        $telefon
                    );
                }
                $link = appUrl('booking/overeni.php') . '#token=' . rawurlencode($verification['token'])
                    . '&redirect=' . rawurlencode($redirect);
                $outboxId = authMailEnqueue(
                    $pdo,
                    'verify',
                    'public',
                    $accountId,
                    $verification['hash'],
                    $email,
                    'Ověření registrace — Kovopraha',
                    "Dobrý den {$jmeno},\n\nPro dokončení registrace otevřete odkaz:\n{$link}\n\nOdkaz je platný 3 dny."
                );
                mailRequestAuditFinish($pdo, $requestId, 'queued', 'queued', $outboxId);
                $pdo->commit();
                $auditFinished = true;
                $success = true;
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $auditOutcome = 'failed';
                $auditReason = 'enqueue_error';
                error_log('booking/registrace.php public profile: request_id=' . $requestId . ' class=' . get_class($exception));
                $errors[] = 'Účet se nepodařilo vytvořit bez částečného zápisu.';
            }

        }
    }
    if ($auditReady && !$auditFinished) {
        try {
            mailRequestAuditFinish($pdo, $requestId, $auditOutcome, $auditReason);
        } catch (Throwable $exception) {
            error_log('Registration audit finish failed: request_id=' . $requestId . ' class=' . get_class($exception));
            $errors[] = 'Výsledek registrace se nepodařilo zaevidovat.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrace — Rezervace Kovopraha</title>
    <?php appUiAssets(); ?>
</head>
<body class="bg-light">
<?php publicShellNav(); ?>

<div class="container mt-5" style="max-width:500px">
    <div class="card shadow">
        <div class="card-body p-4">
            <h1 class="h4 mb-4 text-center"><i class="bi bi-person-plus me-2"></i>Registrace</h1>

            <?php if ($requestId !== null): ?>
                <div class="alert alert-secondary small">Reference požadavku: <code><?=h($requestId)?></code>. Pokud e-mail nepřijde, sdělte ji správci klubu.</div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success text-center">
                    <i class="bi bi-envelope-check fs-2 d-block mb-2"></i>
                    Pokud lze účet s touto adresou vytvořit, zařadili jsme další postup k odeslání.
                    <div class="small mt-2"><a href="znovu_overit_email.php?redirect=<?=rawurlencode($redirect)?>">Ověřovací odkaz nedorazil?</a></div>
                </div>
            <?php else: ?>

                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?= $e ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect" value="<?=h($explicitReturn)?>">
                    <fieldset class="mb-3">
                        <legend class="form-label mb-2">K čemu budete účet používat?</legend>
                        <div class="form-check border rounded p-3 ps-5 mb-2">
                            <input class="form-check-input" type="radio" name="ucel" id="registration-purpose-family" value="rodina" <?= $purpose === 'rodina' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="registration-purpose-family"><strong>Jsem rodič / zákonný zástupce</strong><br><?php
                ?><span class="text-muted small">Po ověření e-mailu připojíte dítě nebo požádáte o registraci nového sportovce. Údaje níže patří vám.</span></label>
                        </div>
                        <div class="form-check border rounded p-3 ps-5 mb-2">
                            <input class="form-check-input" type="radio" name="ucel" id="registration-purpose-shop" value="nakup" <?= $purpose === 'nakup' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="registration-purpose-shop"><strong>Jen nákup a rezervace</strong><br><?php
                ?><span class="text-muted small">Oblečení, veřejné akce a další nabídky. Datum narození není potřeba.</span></label>
                        </div>
                        <div class="form-check border rounded p-3 ps-5">
                            <input class="form-check-input" type="radio" name="ucel" id="registration-purpose-sport" value="sport" <?= $purpose === 'sport' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="registration-purpose-sport"><strong>Jsem také účastník nebo sportovec</strong><br><?php
                ?><span class="text-muted small">Vytvoří se mi osobní sportovní profil. Dítě lze přidat samostatně po přihlášení.</span></label>
                        </div>
                    </fieldset>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label" for="registration-first-name">Jméno</label>
                            <input type="text" name="jmeno" id="registration-first-name" class="form-control"
                                   value="<?= h($_POST['jmeno'] ?? '') ?>" autocomplete="given-name" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label" for="registration-last-name">Příjmení</label>
                            <input type="text" name="prijmeni" id="registration-last-name" class="form-control"
                                   value="<?= h($_POST['prijmeni'] ?? '') ?>" autocomplete="family-name" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="registration-email">Email</label>
                        <input type="email" name="email" id="registration-email" class="form-control"
                               value="<?= h($_POST['email'] ?? '') ?>" autocomplete="username" required>
                    </div>
                    <div class="mb-3" id="registration-birth-field" <?=$purpose === 'sport' ? '' : 'hidden'?> >
                        <label class="form-label" for="registration-birth-date"><?php
                ?>Datum narození <span id="registration-birth-required" class="text-muted small">(povinné pro sportovní profil)</span></label>
                        <input type="date" name="narozeni" id="registration-birth-date" class="form-control"
                               value="<?= h($_POST['narozeni'] ?? '') ?>" autocomplete="bday" <?=$purpose === 'sport' ? 'required' : 'disabled'?> >
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="registration-phone">Telefon (nepovinný)</label>
                        <input type="tel" name="telefon" id="registration-phone" class="form-control"
                               value="<?= h($_POST['telefon'] ?? '') ?>" autocomplete="tel">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="registration-password">Heslo <small class="text-muted">(12–200 znaků)</small></label>
                        <div class="input-group">
                            <input type="password" name="heslo" id="registration-password" class="form-control" required minlength="12"<?php
                ?> maxlength="200" autocomplete="new-password" aria-describedby="registration-password-help">
                            <button class="btn btn-outline-secondary" type="button" data-password-toggle="registration-password"<?php
                ?> aria-controls="registration-password" aria-pressed="false">Zobrazit</button>
                        </div>
                        <div id="registration-password-help" class="form-text"><?php
                ?>Nejlépe si zvolte krátkou větu nebo několik slov, která si snadno zapamatujete. Mezery jsou povolené.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="registration-password-confirmation">Heslo znovu</label>
                        <div class="input-group">
                            <input type="password" name="heslo2" id="registration-password-confirmation" class="form-control" required minlength="12"<?php
                ?> maxlength="200" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" data-password-toggle="registration-password-confirmation"<?php
                ?> aria-controls="registration-password-confirmation" aria-pressed="false">Zobrazit</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Zaregistrovat se</button>
                </form>
                <p class="text-center text-muted small mt-3">
                    Již máte účet? <a href="prihlaseni.php?redirect=<?=rawurlencode($redirect)?>">Přihlaste se</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script nonce="<?=htmlspecialchars(app_csp_nonce(), ENT_QUOTES, 'UTF-8')?>">
(() => {
    const birth = document.getElementById('registration-birth-date');
    const birthField = document.getElementById('registration-birth-field');
    const hint = document.getElementById('registration-birth-required');
    const sync = () => {
        const sport = document.getElementById('registration-purpose-sport').checked;
        birthField.hidden = !sport;
        birth.disabled = !sport;
        birth.required = sport;
        hint.textContent = sport ? '(povinné pro sportovní profil)' : '';
    };
    document.querySelectorAll('input[name="ucel"]').forEach(input => input.addEventListener('change', sync));
    document.querySelectorAll('[data-password-toggle]').forEach(button => button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Skrýt' : 'Zobrazit';
        button.setAttribute('aria-pressed', show ? 'true' : 'false');
    }));
    sync();
})();
</script>
<?php publicShellFooter(); ?>
</body>
</html>
