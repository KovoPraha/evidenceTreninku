<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/sportovec_status_lib.php';
require_once __DIR__ . '/includes/person_state.php';
require_once __DIR__ . '/includes/sportovec_history_lib.php';
require_once __DIR__ . '/includes/club_finance.php';
require_once __DIR__ . '/includes/sportovec_editor.php';
require_once __DIR__ . '/includes/athlete_training_timeline.php';

if (!isset($_SESSION['trener_id']) || !canAccess('sprava_sportovcu')) {
    header('Location: login.php');
    exit;
}

function h($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function d(?string $date): string
{
    if (!$date || $date === '0000-00-00') {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date('d.m.Y', $ts) : h($date);
}
function money($v): string
{
    return number_format((float)$v, 2, ',', ' ') . ' Kč';
}

header('Cache-Control: no-store, private');
$activeTab = in_array($_GET['tab'] ?? '', ['prehled','prihlaseni','kis','sport','poznamky','historie'], true) ? $_GET['tab'] : 'prehled';

$sportovecId = (int)($_GET['sportovec_id'] ?? $_GET['id'] ?? 0);
if ($sportovecId <= 0) {
    header('Location: sprava_sportovcu.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Neplatný CSRF token.';
        header('Location: sportovec_karta.php?sportovec_id=' . $sportovecId);
        exit;
    }

    $action = $_POST['action'] ?? $_POST['akce'] ?? '';
    if ($action === 'add_roster') {
        try {
            sportovecEditorAddRoster($pdo, $sportovecId, (int)($_POST['team_id'] ?? 0), (int)$_SESSION['trener_id'], (string)($_POST['valid_from'] ?? ''), (string)($_POST['reason'] ?? ''));
            $_SESSION['flash_success'] = 'Zařazení sportovce do soupisky je uložené.';
        } catch (Throwable $exception) {
            $_SESSION['flash_error'] = $exception instanceof InvalidArgumentException || $exception instanceof KisRosterException
                ? $exception->getMessage() : 'Zařazení do soupisky se nepodařilo uložit.';
        }
        header('Location: sportovec_karta.php?sportovec_id=' . $sportovecId . '&tab=kis#rosters-title');
        exit;
    }
    if (in_array($action, ['set_status','clear_manual_status'], true)) {
        try {
            sportovecMembershipDecide(
                $pdo,
                $sportovecId,
                $action === 'clear_manual_status' ? 'review' : (string)($_POST['stav_clenstvi'] ?? ''),
                (string)($_POST['stav_duvod'] ?? ''),
                (int)$_SESSION['trener_id'],
                (string)($_POST['membership_revision'] ?? '')
            );
            $_SESSION['flash_success'] = $action === 'clear_manual_status' ? 'Stav byl předán k ověření; ostatní vazby zůstaly zachovány.' : 'Rozhodnutí o členství bylo uloženo.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = $e instanceof PDOException ? 'Změna se nezdařila; nebyl uložen částečný výsledek.' : $e->getMessage();
        }
        header('Location: sportovec_karta.php?sportovec_id=' . $sportovecId);
        exit;
    }

    if ($action === 'add_note') {
        $text = trim((string)($_POST['note'] ?? ''));
        try {
            sportovecInternalNoteAdd($pdo, $sportovecId, (int)$_SESSION['trener_id'], $text);
            $_SESSION['flash_success'] = 'Poznámka byla přidána.';
        } catch (Throwable $exception) {
            $_SESSION['flash_error'] = $exception instanceof InvalidArgumentException
                ? $exception->getMessage() : 'Poznámku se nepodařilo bezpečně uložit. Nebyl uložen částečný výsledek.';
            if (!$exception instanceof InvalidArgumentException) {
                error_log('sportovec_karta note: ' . get_class($exception));
            }
        }
        header('Location: sportovec_karta.php?sportovec_id=' . $sportovecId . '&tab=poznamky#poznamky');
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT s.*,
           (SELECT GROUP_CONCAT(DISTINCT sk.nazev ORDER BY sk.nazev SEPARATOR ', ')
            FROM sportovec_skupina ss JOIN skupiny sk ON sk.id = ss.skupina_id
            WHERE ss.sportovec_id = s.id) AS skupiny,
           (SELECT GROUP_CONCAT(DISTINCT ps.nazev ORDER BY ps.nazev SEPARATOR ', ')
            FROM sportovec_podskupina sp JOIN podskupiny ps ON ps.id = sp.podskupina_id
            WHERE sp.sportovec_id = s.id) AS podskupiny,
           (SELECT COUNT(*) FROM trenink_sportovec ts WHERE ts.sportovec_id = s.id) AS pocet_treninku,
           (SELECT MAX(t.datum) FROM treninky t JOIN trenink_sportovec ts ON ts.trenink_id = t.id WHERE ts.sportovec_id = s.id) AS posledni_trenink
    FROM sportovci s
    WHERE s.id = ?
");
$stmt->execute([$sportovecId]);
$sportovec = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$sportovec) {
    header('Location: sprava_sportovcu.php');
    exit;
}
$status = sportovecStatusCompute($sportovec);
$athleteAccess = null;
try {
    $access = ($pdo ?? throw new LogicException('Databáze není dostupná.'))->prepare('SELECT a.login_name,a.active,t.state AS email_state FROM child_access_accounts a '
        . 'LEFT JOIN athlete_email_trust t ON t.access_account_id=a.id WHERE a.sportovec_id=?');
    $access->execute([$sportovecId]);
    $athleteAccess = $access->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (Throwable $exception) {
    error_log('sportovec_karta athlete access: ' . get_class($exception));
}
$editId = $sportovecId;
$editorActionUrl = 'sportovec_karta.php?sportovec_id=' . $sportovecId . '&tab=kis#rosters-title';
$editContext = ['rosters' => sportovecEditorRosters($pdo, $sportovecId), 'payments' => sportovecEditorPayments($pdo, $sportovecId)];
$financeBalance = null;
$paymentStatus = null;
if (staffActivePositionIs('registrar') || staffActivePositionIs('finance_manager')) {
    try {
        $financeBalance = clubFinanceBalanceForAthlete($pdo, $sportovecId);
        $paymentStatus = clubFinancePaymentStatus($pdo ?? throw new LogicException('Databáze není dostupná.'), $sportovecId, $financeBalance);
    } catch (Throwable $exception) {
        error_log('sportovec_karta finance balance: '.$exception->getMessage());
    }
}

$recentTreninky = $pdo->prepare("
    SELECT t.id, t.datum, t.napln, t.kategorie, t.delka
    FROM treninky t
    JOIN trenink_sportovec ts ON ts.trenink_id = t.id
    WHERE ts.sportovec_id = ?
    ORDER BY t.datum DESC, t.id DESC
    LIMIT 8
");
$recentTreninky->execute([$sportovecId]);
$treninky = $recentTreninky->fetchAll(PDO::FETCH_ASSOC);
$trainingYear = (int)($_GET['rok'] ?? date('Y'));
$trainingYear = max(2000, min((int)date('Y') + 2, $trainingYear));
$rosterTrainings = [];
$rosterTrainingError = false;
try {
    $rosterTrainings = athleteTrainingTimeline($pdo, $sportovecId, $trainingYear);
} catch (Throwable $exception) {
    error_log('sportovec_karta roster training timeline: ' . $exception->getMessage());
    $rosterTrainingError = true;
}

$zavodyStmt = $pdo->prepare("
    SELECT z.id, z.datum, z.kategorie, z.popis, zs.poradi, zs.cas
    FROM zavod_sportovec zs
    JOIN zavody z ON z.id = zs.zavod_id
    WHERE zs.sportovec_id = ?
    ORDER BY z.datum DESC, z.id DESC
    LIMIT 8
");
$zavodyStmt->execute([$sportovecId]);
$zavody = $zavodyStmt->fetchAll(PDO::FETCH_ASSOC);

$testyStmt = $pdo->prepare("SELECT * FROM zatezove_testy WHERE sportovec_id = ? ORDER BY datum DESC, id DESC LIMIT 5");
$testyStmt->execute([$sportovecId]);
$testy = $testyStmt->fetchAll(PDO::FETCH_ASSOC);

$obdobiStmt = $pdo->prepare("SELECT * FROM sportovec_obdobi WHERE sportovec_id = ? ORDER BY datum_od DESC LIMIT 6");
$obdobiStmt->execute([$sportovecId]);
$obdobi = $obdobiStmt->fetchAll(PDO::FETCH_ASSOC);

$notesStmt = $pdo->prepare("
    SELECT p.*, t.jmeno AS trener_jmeno
    FROM sportovec_interni_poznamka p
    LEFT JOIN treneri t ON t.id = p.trener_id
    WHERE p.sportovec_id = ?
    ORDER BY p.datum DESC, p.id DESC
    LIMIT 8
");
$notesStmt->execute([$sportovecId]);
$notes = $notesStmt->fetchAll(PDO::FETCH_ASSOC);
$history = sportovecHistoryFetch($pdo, $sportovecId, 80);
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin karta člena - <?= h($sportovec['prijmeni'] . ' ' . $sportovec['jmeno']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD"
          crossorigin="anonymous">
    <style nonce="<?=htmlspecialchars(app_csp_nonce(), ENT_QUOTES, 'UTF-8')?>">
        .metric .val { font-size:1.45rem; font-weight:700; }
        .timeline { border-left:3px solid #dee2e6; margin-left:.6rem; padding-left:1rem; }
        .timeline-item { position:relative; margin-bottom:1rem; }
        .timeline-item:before { content:""; position:absolute; left:-1.45rem; top:.2rem; width:.7rem; height:.7rem; border-radius:50%; background:#0d6efd; }
    </style>
    <noscript><style nonce="<?=h(app_csp_nonce())?>">.tab-content>.tab-pane{display:block!important;opacity:1!important}</style></noscript>
</head>
<body>
<?php include __DIR__ . '/hlavicka.php'; ?>
<div class="container py-4" style="max-width:1280px;">

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= h($_SESSION['flash_success']);
        unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger"><?= h($_SESSION['flash_error']);
        unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>

    <div class="card hero-card mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between gap-3 align-items-center">
            <div>
                <div class="text-uppercase small opacity-75 mb-1">Administrační karta člena</div>
                <h1 class="h3 mb-1"><?= h($sportovec['prijmeni'] . ' ' . $sportovec['jmeno']) ?></h1>
                <div class="opacity-75">
                    narození <?= d($sportovec['narozeni'] ?? null) ?> · <?= h($sportovec['category'] ?? 'bez kategorie') ?>
                    <?= $sportovec['uciid'] ? ' · UCI ' . h($sportovec['uciid']) : '' ?>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <span class="badge <?= h($status['class']) ?> fs-6"><?= h($status['label']) ?><?= $status['manual'] ? ' ručně' : '' ?></span>
                <a href="sprava_sportovcu.php?edit_id=<?= (int)$sportovecId ?>#edit-card" class="btn btn-outline-light btn-sm">Upravit osobní údaje</a>
                <a href="sprava_sportovcu.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Zpět na seznam</a>
                <a href="sportovec_detail.php?id=<?= (int)$sportovecId ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-eye"></i> Starý detail</a>
                <?php if (!empty($sportovec['id'])): ?>
                    <a href="sportovec_treninky.php?id=<?= (int)$sportovec['id'] ?>
                    " class="btn btn-outline-light btn-sm" target="_blank">
                    <i class="bi bi-box-arrow-up-right">
                    </i> Náhled karty sportovce</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-3"  role="tablist">
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'prehled' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#prehled" type="button">Údaje člena</button></li>
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'prihlaseni' ? 'active' : '' ?>"
            data-bs-toggle="tab" data-bs-target="#prihlaseni" type="button">Přihlášení a e-maily</button></li>
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'kis' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#kis" type="button">KIS a platby</button></li>
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'sport' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#sport" type="button">Sport</button></li>
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'poznamky' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#poznamky" type="button">Poznámky</button></li>
        <li class="nav-item"><button class="nav-link <?= $activeTab === 'historie' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#historie" type="button">Historie</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade <?= $activeTab === 'prehled' ? 'show active' : '' ?>" id="prehled">
<?= personStateSummaryHtml(personStateSummary($pdo, $sportovecId)) ?>
    <?php if (staffActivePositionIs('registrar')) {
        require_once __DIR__ . '/includes/registrar_journey.php';
        registrarJourneyPanel($pdo ?? throw new LogicException('Chybí databáze.'), $sportovecId);
    } ?>
    <?php if ($financeBalance !== null):?>

    <div class="alert <?=$paymentStatus['code'] === 'overdue' ? 'alert-warning' : 'alert-light'?>
     border">
    <strong>Finanční stav:</strong> <span class="badge <?=h($paymentStatus['class'])?>
    ">
    <?=h($paymentStatus['label'])?>

    </span> · <?=h(number_format($financeBalance['open_minor'] / 100, 2, ',', ' '))?>
     Kč k úhradě · po toleranci splatnosti <?=h(number_format($financeBalance['overdue_minor'] / 100, 2, ',', ' '))?>
     Kč<?php if ($financeBalance['credit_minor'] > 0):?>
     · přeplatek <?=h(number_format($financeBalance['credit_minor'] / 100, 2, ',', ' '))?>
     Kč<?php endif;?>

    <div class="small mt-1">Členské předpisy, účasti a platné objednávky e-shopu. Vypočteno <?=h($financeBalance['as_of'])?>
    . <?php if (staffActivePositionIs('finance_manager')):?>

    <a href="club_finance_receipt_admin.php?sportovec_id=<?=$sportovecId?>
    ">Ověřená platba a rozpis</a>
    <?php endif;?>

    </div>
    </div>
    <?php endif;?>
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="metric"><div class="val"><?= (int)$sportovec['pocet_treninku'] ?></div><div class="text-muted small">Tréninků</div></div></div>
        <div class="col-6 col-lg-3"><div class="metric"><div class="val"><?= d($sportovec['posledni_trenink'] ?? null) ?></div><div class="text-muted small">Poslední trénink</div></div></div>
        <div class="col-6 col-lg-3">
        <div class="metric">
        <div class="val">
        <?= (float)($sportovec['kis_neuhrazeno'] ?? 0) > 0 ? money($sportovec['kis_neuhrazeno']) : '0 Kč' ?>

        </div>
        <div class="text-muted small">KIS neuhrazeno</div>
        </div>
        </div>
        <div class="col-6 col-lg-3"><div class="metric"><div class="val"><?= d($sportovec['kis_posledni_sync'] ?? null) ?></div><div class="text-muted small">Poslední KIS sync</div></div></div>
    </div>


            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card section-card">
                        <div class="card-header bg-white fw-semibold">Kontaktní a členské údaje</div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= $sportovec['email'] ? h($sportovec['email']) : '<span class="text-muted">—</span>' ?></dd>
                                <dt class="col-sm-3">Telefon</dt><dd class="col-sm-9"><?= $sportovec['telefon'] ? h($sportovec['telefon']) : '<span class="text-muted">—</span>' ?></dd>
                                <dt class="col-sm-3">Oddíl</dt><dd class="col-sm-9"><?= $sportovec['oddil'] ? h($sportovec['oddil']) : '<span class="text-muted">—</span>' ?></dd>
                                <dt class="col-sm-3">Skupiny</dt><dd class="col-sm-9"><?= $sportovec['skupiny'] ? h($sportovec['skupiny']) : '<span class="text-muted">bez skupiny</span>' ?></dd>
                                <dt class="col-sm-3">Podskupiny</dt><dd class="col-sm-9"><?= $sportovec['podskupiny'] ? h($sportovec['podskupiny']) : '<span class="text-muted">—</span>' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card section-card">
                        <div class="card-header bg-white fw-semibold">Stav člena</div>
                        <div class="card-body">
                            <p class="mb-2"><?= sportovecStatusBadge($sportovec) ?></p>
                            <p class="text-muted small"><?= h($status['reason']) ?></p>
                            <form method="post" class="row g-2">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="set_status">
                                <input type="hidden" name="membership_revision" value="<?= h(sportovecMembershipRevision($sportovec)) ?>">
                                <div class="col-5">
                                    <select name="stav_clenstvi" class="form-select form-select-sm">
                                        <?php foreach (['aktivni' => 'Aktivní','cekajici' => 'Čekající','neaktivni' => 'Neaktivní','archiv' => 'Archiv'] as $k => $v): ?>
                                            <option value="<?= h($k) ?>" <?= ($sportovec['stav_clenstvi'] ?? '') === $k ? 'selected' : '' ?>><?= h($v) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-5">
                                    <input name="stav_duvod" required minlength="10" maxlength="1000"
                                           class="form-control form-control-sm" placeholder="Důvod"
                                           value="<?= h($sportovec['stav_duvod'] ?? '') ?>">
                                </div>
                                <div class="col-2"><button class="btn btn-sm btn-success w-100" title="Uložit"><i class="bi bi-check-lg"></i></button></div>
                            </form>
                            <?php if (!empty($sportovec['stav_manualni'])): ?>
                                <form method="post" class="mt-2">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="clear_manual_status">
                                    <input type="hidden" name="membership_revision" value="<?= h(sportovecMembershipRevision($sportovec)) ?>">
                                    <input name="stav_duvod" class="form-control form-control-sm mb-2" required minlength="10" maxlength="1000" placeholder="Proč je nutné znovu ověřit členství">
                                    <button class="btn btn-sm btn-outline-secondary">Předat členství k ověření</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade <?= $activeTab === 'prihlaseni' ? 'show active' : '' ?>" id="prihlaseni">
            <?php require_once __DIR__ . '/includes/workspace_mail.php'; ?>
            <?php workspacePersonMailPanel($pdo ?? throw new LogicException('Chybí databáze.'), $sportovecId); ?>
                            <?php if ($athleteAccess): ?>

                            <p class="small mb-2">Přihlášení sportovce: <code>
                            <?= h($athleteAccess['login_name']) ?>

                            </code> · <?= $athleteAccess['active'] ? 'aktivní' : 'čeká na první heslo nebo je vypnuté' ?>

                            <?php if ($athleteAccess['email_state'] === 'trusted'): ?>
                             · současná adresa uznaná vlastníkem<?php endif; ?>
                            . <a href="booking/zapomenute_heslo.php">Otevřít formulář pro nové heslo</a>
                            </p>
                            <?php endif; ?>
        </div>
        <div class="tab-pane fade <?= $activeTab === 'kis' ? 'show active' : '' ?>" id="kis">
            <div class="card section-card">
                <div class="card-header bg-white fw-semibold">KIS stav a soupisky</div>
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap mb-3">
                        <span class="badge <?= !empty($sportovec['kis_aktivni']) ? 'bg-success' : 'bg-secondary' ?>">KIS <?= !empty($sportovec['kis_aktivni']) ? 'aktivní' : 'neaktivní' ?></span>
                        <span class="badge <?= !empty($sportovec['kis_platebne_aktivni']) ? 'bg-success' : 'bg-warning text-dark' ?>
                        ">Platby <?= !empty($sportovec['kis_platebne_aktivni']) ? 'aktivní' : 'bez potvrzení' ?>

                        </span>
                        <?php if ((float)($sportovec['kis_neuhrazeno'] ?? 0) > 0): ?><span class="badge bg-danger"><?= money($sportovec['kis_neuhrazeno']) ?></span><?php endif; ?>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Soupisky</dt><dd class="col-sm-9"><?= $sportovec['kis_soupisky'] ? h($sportovec['kis_soupisky']) : '<span class="text-muted">—</span>' ?></dd>
                        <dt class="col-sm-3">Poslední úhrada</dt><dd class="col-sm-9"><?= d($sportovec['kis_posledni_uhrada'] ?? null) ?></dd>
                        <dt class="col-sm-3">Naposledy v importu</dt><dd class="col-sm-9"><?= d($sportovec['kis_last_seen_at'] ?? null) ?></dd>
                    </dl>
                </div>
            </div>
            <div class="card section-card mt-3"><div class="card-body">
                <?php require __DIR__ . '/includes/sportovec_editor_rosters_view.php'; ?>
                <?php require __DIR__ . '/includes/sportovec_editor_payments_view.php'; ?>
            </div></div>
        </div>

        <div class="tab-pane fade <?= $activeTab === 'sport' ? 'show active' : '' ?>" id="sport">
            <section class="card section-card mb-3">
                <div class="card-header bg-white d-flex justify-content-between flex-wrap gap-2">
                <strong>Tréninky ze všech soupisek · <?= $trainingYear ?>

                </strong>
                <span>
                <a href="?sportovec_id=<?= $sportovecId ?>
                &amp;tab=sport&amp;rok=<?= $trainingYear - 1 ?>
                #sport">
                <?= $trainingYear - 1 ?>

                </a> · <a href="?sportovec_id=<?= $sportovecId ?>
                &amp;tab=sport&amp;rok=<?= $trainingYear + 1 ?>
                #sport">
                <?= $trainingYear + 1 ?>

                </a>
                </span>
                </div>
                <div class="card-body"><p class="text-muted small">Plánované i evidované tréninky podle členství v den tréninku. Účast je uvedena samostatně.</p>
                <?php if ($rosterTrainingError): ?><p>Tréninky se nyní nepodařilo načíst.</p><?php elseif (!$rosterTrainings): ?><p>V tomto roce nejsou evidované tréninky.</p><?php else: ?>
                    <?php foreach ($rosterTrainings as $training): ?>

                    <details class="border rounded p-2 mb-2">
                    <summary>
                    <strong>
                    <?= d($training['datum']) ?>

                    </strong> · <?= h($training['title']) ?>
                     · <?= !empty($training['attended']) ? 'účast zaznamenána' : h($training['response'] ?? 'účast nepotvrzena') ?>

                    </summary>
                    <div class="mt-2 small">
                    <strong>Skupina / soupiska:</strong> <?= h($training['targets'] ? implode(', ', $training['targets']) : 'Historický trénink bez vazby na soupisku') ?>

                    <?php if ($training['description'] !== ''): ?>

                    <p class="mt-2 mb-0">
                    <?= nl2br(h($training['description'])) ?>

                    </p>
                    <?php endif; ?>

                    </div>
                    </details>
                    <?php endforeach; ?>
                <?php endif; ?></div>
            </section>
            <div class="row g-3">
                <div class="col-lg-6">
                <div class="card section-card">
                <div class="card-header bg-white fw-semibold">Poslední tréninky</div>
                <div class="card-body p-0">
                <table class="table table-sm mb-0">
                <?php foreach ($treninky as $t): ?>

                <tr>
                <td>
                <?= d($t['datum']) ?>

                </td>
                <td>
                <?= h($t['kategorie'] ?: '—') ?>

                </td>
                <td>
                <?= h(mb_strimwidth((string)$t['napln'], 0, 70, '…', 'UTF-8')) ?>

                </td>
                </tr>
                <?php endforeach;
if (!$treninky): ?><tr><td class="text-muted p-3">Žádné tréninky.</td></tr><?php endif; ?></table></div></div></div>
                <div class="col-lg-6">
                <div class="card section-card">
                <div class="card-header bg-white fw-semibold">Závody</div>
                <div class="card-body p-0">
                <table class="table table-sm mb-0">
                <?php foreach ($zavody as $z): ?>

                <tr>
                <td>
                <?= d($z['datum']) ?>

                </td>
                <td>
                <?= h($z['kategorie']) ?>

                </td>
                <td>
                <a href="zavod_detail.php?id=<?= (int)$z['id'] ?>
                ">
                <?= h(mb_strimwidth((string)$z['popis'], 0, 60, '…', 'UTF-8')) ?>

                </a>
                </td>
                <td>
                <?= h($z['cas'] ?? '') ?>

                </td>
                </tr>
                <?php endforeach;
if (!$zavody): ?><tr><td class="text-muted p-3">Žádné závody.</td></tr><?php endif; ?></table></div></div></div>
                <div class="col-lg-6">
                <div class="card section-card">
                <div class="card-header bg-white fw-semibold">Kreditní období</div>
                <div class="card-body p-0">
                <table class="table table-sm mb-0">
                <?php foreach ($obdobi as $o): ?>

                <tr>
                <td>
                <?= d($o['datum_od']) ?>
                 - <?= d($o['datum_do'] ?? null) ?>

                </td>
                <td>
                <?= money($o['sazba_kc']) ?>

                </td>
                <td>
                <?php if (
                    (!empty($o['vyplaceno']) || !in_array($o['datum_do'], [null, '', '0000-00-00'], true))
                    && (!isset($o['pocet_treninku'], $o['castka_celkem'])
                        || in_array($o['datum_do'], [null, '', '0000-00-00'], true))
                ): ?>

                <span class="badge bg-danger">Nevyřešeno: období #<?= (int)$o['id'] ?>

                </span>
                <small class="d-block">Předat hospodáři; chybí uzavřený souhrn.</small>
                <?php elseif (!empty($o['vyplaceno'])): ?>

                <span class="badge bg-success">vyplaceno</span>
                <?php elseif (!in_array($o['datum_do'], [null, '', '0000-00-00'], true)): ?>

                <span class="badge bg-secondary">uzavřeno</span>
                <?php else: ?>

                <span class="badge bg-warning text-dark">otevřeno</span>
                <?php endif; ?>

                </td>
                </tr>
                <?php endforeach;
if (!$obdobi): ?><tr><td class="text-muted p-3">Žádná období.</td></tr><?php endif; ?></table></div></div></div>
                <div class="col-lg-6">
                <div class="card section-card">
                <div class="card-header bg-white fw-semibold">Zátěžové testy</div>
                <div class="card-body p-0">
                <table class="table table-sm mb-0">
                <?php foreach ($testy as $t): ?>

                <tr>
                <td>
                <?= d($t['datum']) ?>

                </td>
                <td>
                <?= $t['vaha_kg'] ? h($t['vaha_kg']) . ' kg' : '—' ?>

                </td>
                <td>
                <?= $t['vyska_cm'] ? h($t['vyska_cm']) . ' cm' : '—' ?>

                </td>
                </tr>
                <?php endforeach;
if (!$testy): ?><tr><td class="text-muted p-3">Žádné testy.</td></tr><?php endif; ?></table></div></div></div>
            </div>
        </div>

        <div class="tab-pane fade <?= $activeTab === 'poznamky' ? 'show active' : '' ?>" id="poznamky">
            <div class="card section-card mb-3">
                <div class="card-header bg-white fw-semibold">Přidat interní poznámku</div>
                <div class="card-body">
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add_note">
                        <textarea name="note" class="form-control mb-2" rows="3" required></textarea>
                        <button class="btn btn-success btn-sm">Uložit poznámku</button>
                    </form>
                </div>
            </div>
            <div class="card section-card">
            <div class="card-header bg-white fw-semibold">Poznámky</div>
            <div class="card-body">
            <?php foreach ($notes as $n): ?>

            <div class="border-bottom pb-2 mb-2">
            <div class="small text-muted">
            <?= d($n['datum']) ?>
             · <?= h($n['trener_jmeno'] ?? '') ?>

            </div>
            <?= nl2br(h($n['text'])) ?>

            </div>
            <?php endforeach;
if (!$notes): ?><div class="text-muted">Žádné interní poznámky.</div><?php endif; ?></div></div>
        </div>

        <div class="tab-pane fade <?= $activeTab === 'historie' ? 'show active' : '' ?>" id="historie">
            <div class="card section-card">
                <div class="card-header bg-white fw-semibold">Historie změn</div>
                <div class="card-body">
                    <div class="timeline">
                        <?php foreach ($history as $ev): ?>
                            <div class="timeline-item">
                                <div class="fw-semibold"><?= h($ev['title']) ?></div>
                                <div class="small text-muted"><?= d($ev['created_at']) ?> · <?= h($ev['source']) ?><?= $ev['trener_jmeno'] ? ' · ' . h($ev['trener_jmeno']) : '' ?></div>
                                <?php if ($ev['detail']): ?><div class="small"><?= nl2br(h($ev['detail'])) ?></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!$history): ?><div class="text-muted">Historie zatím neobsahuje žádné události.</div><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
