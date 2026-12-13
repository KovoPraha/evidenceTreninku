<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/manual_account_access.php';

staffRequireActivePosition('system_admin');

if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');

function manualAccessAdminH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$kind = ($_GET['kind'] ?? '') === 'child' ? 'child' : 'public';
$accountId = max(0, (int)($_GET['account_id'] ?? 0));
$error = '';
$notice = (string)($_SESSION['manual_access_notice'] ?? '');
unset($_SESSION['manual_access_notice']);
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!is_string($_POST['csrf_token'] ?? null) || !csrf_verify($_POST['csrf_token'])) {
        http_response_code(403);
        $error = 'Formulář vypršel. Obnovte stránku a zkuste to znovu.';
    } else {
        try {
            if ($accountId < 1 || (int)($_POST['manual_id'] ?? 0) !== $accountId || ($_POST['action'] ?? '') !== 'manual_access') {
                throw new InvalidArgumentException('Znovu vyberte účet, u kterého chcete nastavit přístup.');
            }
            manualAccountAccessIssue(
                $pdo,
                $kind,
                $accountId,
                (string)($_POST['identifier'] ?? ''),
                (int)($_POST['version'] ?? 0),
                is_string($_POST['password'] ?? null) ? $_POST['password'] : '',
                is_string($_POST['reason'] ?? null) ? $_POST['reason'] : '',
                ($_POST['manual_confirmed'] ?? '') === '1'
            );
            $_SESSION['manual_access_notice'] = 'Účet byl aktivován a dočasné heslo nastaveno. Předejte jej ověřenému držiteli.';
            header('Location: kis_manual_access_admin.php?kind=' . $kind . '&account_id=' . $accountId, true, 303);
            exit;
        } catch (ManualAccountAccessException | InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        } catch (Throwable $exception) {
            error_log('KIS manual access admin: ' . get_class($exception));
            $error = 'Ruční přístup se nepodařilo bezpečně uložit. Obnovte přehled a zkuste to znovu.';
        }
    }
}

$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
$results = [];
$manualAccessTarget = null;
$isAthlete = $kind === 'child';
$loginPage = $isAthlete ? 'booking/prihlaseni.php?sportovec=1' : 'booking/prihlaseni.php';
if ($isAthlete) {
    $select = 'SELECT a.id,a.login_key AS identifier,a.login_name AS display_login,a.active,a.session_version,'
        . 'p.jmeno,p.prijmeni,NULL AS trener_id,NULL AS email_overeno '
        . 'FROM child_access_accounts a JOIN sportovci p ON p.id=a.sportovec_id ';
    $searchLogin = 'a.login_key';
} else {
    $select = 'SELECT a.id,a.email AS identifier,a.email AS display_login,a.aktivni AS active,a.session_version,'
        . 'a.jmeno,a.prijmeni,a.trener_id,a.email_overeno FROM verejni_uzivatele a ';
    $searchLogin = 'a.email';
}
if ($accountId > 0) {
    $query = $pdo->prepare($select . 'WHERE a.id=?');
    $query->execute([$accountId]);
    $manualAccessTarget = $query->fetch(PDO::FETCH_ASSOC) ?: null;
} elseif (mb_strlen($search) >= 2 || ctype_digit($search)) {
    $personAlias = $isAthlete ? 'p' : 'a';
    $first = "CONVERT({$personAlias}.jmeno USING utf8mb4) COLLATE utf8mb4_unicode_ci";
    $last = "CONVERT({$personAlias}.prijmeni USING utf8mb4) COLLATE utf8mb4_unicode_ci";
    $login = "CONVERT({$searchLogin} USING utf8mb4) COLLATE utf8mb4_unicode_ci";
    $query = $pdo->prepare($select
        . "WHERE CONCAT_WS(' ', {$first}, {$last}) LIKE ? OR CONCAT_WS(' ', {$last}, {$first}) LIKE ? "
        . "OR {$login} LIKE ? OR a.id=? ORDER BY prijmeni,jmeno,a.id LIMIT 21");
    $pattern = '%' . $search . '%';
    $query->execute([$pattern, $pattern, $pattern, ctype_digit($search) ? (int)$search : 0]);
    $results = $query->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ruční přístup do KIS</title>
    <?php appUiAssets(); ?>
</head>
<body class="bg-light">
<?php include __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4" style="max-width:760px">
    <h1 class="h4">Ruční přístup do KIS</h1>
    <p>Ověřte totožnost držitele účtu. Dočasné heslo předejte při osobním kontaktu nebo po ověření volajícího.</p>
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= manualAccessAdminH($error) ?></div><?php endif; ?>
    <?php if ($notice !== ''): ?><div class="alert alert-success" role="status"><?= manualAccessAdminH($notice) ?></div><?php endif; ?>

    <section class="card card-body mb-3">
        <h2 class="h5">Vyhledat účet</h2>
        <form method="get" action="kis_manual_access_admin.php">
            <label for="account-kind" class="form-label">Typ účtu</label>
            <select id="account-kind" name="kind" class="form-select mb-2">
                <option value="public" <?= $isAthlete ? '' : 'selected' ?>>Veřejný účet (rodič nebo člen)</option>
                <option value="child" <?= $isAthlete ? 'selected' : '' ?>>Samostatný účet sportovce</option>
            </select>
            <label for="account-search" class="form-label">Jméno, e-mail, přihlašovací jméno nebo ID účtu</label>
            <div class="input-group">
                <input id="account-search" class="form-control" type="search" name="q" maxlength="100"
                       value="<?= manualAccessAdminH($search) ?>" required>
                <button type="submit" class="btn btn-outline-primary">Vyhledat</button>
            </div>
        </form>
        <?php if ($search !== '' && $results === [] && $accountId === 0): ?>
            <p class="mb-0 mt-2"><?= mb_strlen($search) < 2 && !ctype_digit($search)
                ? 'Zadejte alespoň dva znaky nebo ID účtu.' : 'Žádný odpovídající účet.' ?></p>
        <?php endif; ?>
        <?php if ($results !== []): ?>
            <ul class="mb-0 mt-2">
            <?php foreach (array_slice($results, 0, 20) as $result): ?>
                <li><a href="?kind=<?= $kind ?>&amp;account_id=<?= (int)$result['id'] ?>"><?= manualAccessAdminH(
                    trim($result['jmeno'] . ' ' . $result['prijmeni']) . ' · ' . $result['display_login']
                ) ?></a> · #<?= (int)$result['id'] ?></li>
            <?php endforeach; ?>
            </ul>
            <?php if (count($results) > 20): ?><p class="mt-2 mb-0">Pro další výsledky zpřesněte hledání.</p><?php endif; ?>
        <?php endif; ?>
    </section>

    <?php if ($manualAccessTarget !== null): ?>
        <section class="card card-body mb-3">
            <h2 class="h5"><?= $isAthlete ? 'Samostatný účet sportovce' : 'Veřejný účet' ?></h2>
            <p class="mb-1"><strong><?= manualAccessAdminH(trim($manualAccessTarget['jmeno'] . ' ' . $manualAccessTarget['prijmeni'])) ?></strong>
                · <?= manualAccessAdminH($manualAccessTarget['display_login']) ?> · #<?= (int)$manualAccessTarget['id'] ?></p>
            <p class="mb-2"><?= (int)$manualAccessTarget['active'] === 1 ? 'Aktivní účet' : 'Neaktivní účet' ?>
                <?php if (!$isAthlete): ?>
                    · <?= (int)$manualAccessTarget['email_overeno'] === 1 ? 'Ověřený e-mail' : 'E-mail čeká na ověření' ?>
                <?php endif; ?>
            </p>
            <?php if ($manualAccessTarget['trener_id'] !== null): ?>
                <p class="mb-0">Heslo k propojenému účtu změňte v <a href="sprava_treneru.php">pracovních účtech</a>.</p>
            <?php else: ?>
                <form method="post" class="vstack gap-2 mt-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="manual_access">
                    <input type="hidden" name="manual_id" value="<?= $accountId ?>">
                    <input type="hidden" name="identifier" value="<?= manualAccessAdminH($manualAccessTarget['identifier']) ?>">
                    <input type="hidden" name="version" value="<?= (int)$manualAccessTarget['session_version'] ?>">
                    <div>
                        <label for="manual-password" class="form-label">Dočasné heslo na <?= MANUAL_ACCOUNT_ACCESS_TTL_HOURS ?> hodin</label>
                        <input id="manual-password" class="form-control" type="password" name="password"
                               autocomplete="new-password" minlength="12" maxlength="72" required>
                    </div>
                    <div>
                        <label for="manual-reason" class="form-label">Důvod a způsob ověření</label>
                        <input id="manual-reason" class="form-control" name="reason" minlength="10" maxlength="1000" required>
                    </div>
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="manual_confirmed" value="1" required>
                        <span class="form-check-label"><?= $isAthlete
                            ? 'Ověřil(a) jsem sportovce nebo jeho zákonného zástupce.'
                            : 'Ověřil(a) jsem držitele účtu a jeho e-mail mimo zaslaný odkaz.' ?></span>
                    </label>
                    <div><button class="btn btn-outline-primary" type="submit">Aktivovat a nastavit dočasné heslo</button></div>
                </form>
            <?php endif; ?>
        </section>
        <p><a href="<?= $loginPage ?>?docasne=1">Odkaz pro uživatele s dočasným heslem</a></p>
    <?php elseif ($accountId > 0): ?>
        <p>Účet nebyl nalezen.</p>
    <?php endif; ?>
</main>
</body>
</html>
