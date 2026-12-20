<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
header('Referrer-Policy: no-referrer');

require_once dirname(__DIR__) . '/includes/booking_return.php';
require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/includes/child_access.php';
require_once dirname(__DIR__) . '/includes/family_portal.php';
require_once dirname(__DIR__) . '/includes/training_month.php';
require_once dirname(__DIR__) . '/includes/training_month_view.php';

$isChild = isset($_SESSION['sportovec_pristup_id']);
if (!$isChild && !isset($_SESSION['verejny_uzivatel_id'])) {
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    $return = bookingReturnDestination('mesicni_plan.php' . ($query === '' ? '' : '?' . $query), 'mesicni_plan.php');
    header('Location: prihlaseni.php?redirect=' . rawurlencode($return), true, 303);
    exit;
}
if (!isset($pdo) || !$pdo instanceof PDO) {
    http_response_code(503);
    exit('Plán se nepodařilo načíst.');
}

function trainingMonthError(int $status, string $message, string $back): never
{
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="cs"><meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Měsíční plán</title><main><p role="alert">' . publicShellH($message) . '</p>'
        . '<a href="mesicni_plan.php">Můj plán</a> · <a href="' . publicShellH($back) . '">Zpět na přehled</a></main></html>';
    exit;
}

$back = $isChild ? 'muj_sport.php' : 'sportovni_prehled.php';
try {
    foreach (['profil', 'mesic', 'soupiska', 'pohled', 'tisk'] as $key) {
        if (isset($_GET[$key]) && !is_string($_GET[$key])) {
            throw new DomainException('Neplatný výběr.');
        }
    }
    if ($isChild) {
        $identity = childAccessIdentity($pdo, (int)$_SESSION['sportovec_pristup_id']);
        $people = $identity === null ? [] : [$identity];
    } else {
        $people = familyPortalAuthorizedPeople($pdo, (int)$_SESSION['verejny_uzivatel_id']);
    }
    $person = trainingMonthPerson($people, $_GET['profil'] ?? '');
    $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Prague'));
    $month = trainingMonthDate($_GET['mesic'] ?? '', $now);
    $scope = $_GET['soupiska'] ?? 'moje';
    $view = in_array($_GET['pohled'] ?? '', ['a', 'b'], true) ? $_GET['pohled'] : 'auto';
    $print = in_array($_GET['tisk'] ?? '', ['a', 'b'], true) ? $_GET['tisk'] : '';
    $plan = trainingMonthRead($pdo, $person, $month, $now, $scope);
} catch (DomainException $error) {
    trainingMonthError(403, 'Profil nebo soupiska nejsou pro tento měsíc dostupné.', $back);
} catch (Throwable $error) {
    error_log('Měsíční plán: ' . $error->getMessage());
    trainingMonthError(503, 'Měsíční plán se nepodařilo načíst. Zkuste to prosím znovu.', $back);
}
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Měsíční plán tréninků — KOVO Praha</title>
<?php appUiAssets(); ?>
<link rel="stylesheet" href="../assets/training-month.css?v=1">
<script nonce="<?= publicShellH(app_csp_nonce()) ?>" src="../assets/training-month.js?v=1" defer></script>
</head>
<body class="tm-page">
<?php publicShellNav('training'); ?>
<main class="tm">
<?php
$ym = $month->format('Y-m');
$label = mb_convert_case(uiFormatMonthName($month), MB_CASE_TITLE, 'UTF-8');
$params = ['profil' => $person, 'mesic' => $ym, 'soupiska' => $scope, 'pohled' => $view];
$url = static fn (array $changes): string => '?' . publicShellH(http_build_query($changes + $params));
$rsvp = $back . '?mesic=' . $ym . '#training-rsvp-';
?>
<div class="tm-screen tm-bar">
    <h1>Měsíční plán</h1>
    <nav aria-label="Měsíc">
        <?php if ($ym > '2000-01'): ?>
        <a aria-label="Předchozí měsíc" href="<?= $url(['mesic' => $month->modify('-1 month')->format('Y-m')]) ?>">‹</a>
        <?php endif; ?>
        <strong><?= publicShellH($label) ?></strong>
        <?php if ($month < trainingMonthDate('', $now)->modify('+12 months')): ?>
        <a aria-label="Další měsíc" href="<?= $url(['mesic' => $month->modify('+1 month')->format('Y-m')]) ?>">›</a>
        <?php endif; ?>
        <a href="<?= $url(['mesic' => $now->format('Y-m')]) ?>">Dnes</a>
    </nav>
    <details class="tm-print-menu">
        <summary><i class="bi bi-printer"></i> Tisk A4</summary>
        <div>
            <a href="<?= $url(['tisk' => 'a']) ?>">A · Podle aktivit</a>
            <a href="<?= $url(['tisk' => 'b']) ?>">B · Podle dnů</a>
        </div>
    </details>
</div>
<div class="tm-screen tm-controls">
    <?php if (count($people) > 1): ?>
    <form method="get">
        <input type="hidden" name="pohled" value="<?= $view ?>">
        <input type="hidden" name="mesic" value="<?= $ym ?>">
        <select name="profil" aria-label="Sportovec">
            <?php foreach ($people as $p): ?>
            <option value="<?= (int)$p['sportovec_id'] ?>" <?= (int)$p['sportovec_id'] === $person ? 'selected' : '' ?>>
                <?= publicShellH($p['jmeno'] . ' ' . $p['prijmeni']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Vybrat</button>
    </form>
    <?php endif; ?>
    <nav aria-label="Rozsah tréninků">
        <?php foreach (['moje','tym'] as $key): if (isset($plan['options'][$key])): ?>
        <a href="<?= $url(['soupiska' => $key]) ?>" <?= $scope === $key ? 'aria-current="page"' : '' ?>>
            <?= publicShellH($plan['options'][$key]) ?>
        </a>
        <?php endif; endforeach; ?>
    </nav>
    <?php if (count(array_filter(array_keys($plan['options']), 'is_int'))): ?>
    <form method="get">
        <input type="hidden" name="profil" value="<?= $person ?>">
        <input type="hidden" name="mesic" value="<?= $ym ?>">
        <input type="hidden" name="pohled" value="<?= $view ?>">
        <select name="soupiska" aria-label="Soupiska">
            <option value="moje">Vybrat soupisku</option>
            <?php foreach ($plan['options'] as $id => $name): if (is_int($id)): ?>
            <option value="<?= $id ?>" <?= $scope === (string)$id ? 'selected' : '' ?>><?= publicShellH($name) ?></option>
            <?php endif; endforeach; ?>
        </select>
        <button type="submit">Vybrat</button>
    </form>
    <?php endif; ?>
    <nav aria-label="Zobrazení" class="tm-switch tm-view-<?= $view ?>">
        <a href="<?= $url(['pohled' => 'a']) ?>">A · Podle aktivit</a>
        <a href="<?= $url(['pohled' => 'b']) ?>">B · Podle dnů</a>
    </nav>
</div>
<div class="tm-screen tm-info">
    <span>Počet tréninků · <?= $plan['count'] ?></span>
    <a href="<?= $back ?>?mesic=<?= $ym ?>#potvrzeni-treninku">Přehled a potvrzení účasti</a>
</div>
<div class="tm-print tm-heading">
    <b>KOVO PRAHA</b> <strong><?= publicShellH($label) ?></strong>
    <?= publicShellH($plan['options'][$scope]) ?>
    <small>Stav k <?= $now->format('j. n. Y H:i') ?></small>
</div>
<div class="tm-plan tm-view-<?= $view ?>" data-print="<?= $print ?>">
    <?php if (!$plan['count']): ?>
        <p class="tm-empty">Pro tento výběr nejsou v měsíci žádné vypsané tréninky.</p>
    <?php else: ?>
        <?php trainingMonthMatrix($plan, $now, $rsvp, $isChild ? '' : '-' . $person); ?>
        <?php trainingMonthAgenda($plan, $now, $rsvp, $isChild ? '' : '-' . $person); ?>
        <?php trainingMonthPaper($plan['days']); ?>
    <?php endif; ?>
</div>
    <dialog class="tm-detail tm-screen" aria-labelledby="tm-detail-title">
        <form method="dialog"><button aria-label="Zavřít">×</button></form>
        <div></div>
    </dialog>
</main>
<?php publicShellFooter(); ?>
</body>
</html>
