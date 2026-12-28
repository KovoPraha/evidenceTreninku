<?php

declare(strict_types=1);

if (isset($_GET['intake'])) {
    if (is_file(__DIR__.'/config.php')) {
        require_once __DIR__.'/config.php';
    }
    require_once __DIR__.'/includes/library/intake_bridge.php';
    kbBridgeHttp();
}

require_once __DIR__.'/includes/init.php';
require_once __DIR__.'/csrf_helper.php';
require_once __DIR__.'/includes/library/editor.php';
require_once __DIR__.'/includes/library/admin.php';
require_once __DIR__.'/includes/library/intake_view.php';
require_once __DIR__.'/includes/library/series_view.php';

header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
if (!kbEnabled()) {
    http_response_code(404);
    exit;
}
if (!isset($pdo) || !$pdo instanceof PDO) {
    http_response_code(503);
    exit;
}
$libraryPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$libraryJson = $libraryPost && ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json';
$kbBuffer = ob_get_level();
try {
    $kbUser = kbActor($pdo);
    $importPage = ($_GET['tab'] ?? '') === 'import';
    $source = $importError = '';
    $preview = null;
    $studio = ($_GET['tab'] ?? '') === 'series';
    if ($studio) {
        kbCheck(ksAllowed($kbUser));
        if ($libraryPost) {
            kbCheck(csrf_verify((string)($_POST['csrf_token'] ?? '')), 'Formulář vypršel. Obnovte stránku.');
            ksSubmit($pdo, $_POST, $_FILES, $libraryJson);
        }
        if (isset($_GET['file'])) {
            kbSendFile(ksVersion($pdo, (int)$kbUser['id'], (int)($_GET['asset'] ?? 0)), (string)$_GET['file']);
        }
    } elseif ($importPage) {
        kbCheck(kbIntakeOwner($kbUser));
        if ($libraryPost) {
            kbCheck(csrf_verify((string)($_POST['csrf_token'] ?? '')), 'Formulář vypršel. Obnovte stránku.');
            kbCheck(!$_FILES && !array_diff(array_keys($_POST), ['csrf_token','action','block','back']) && is_string($_POST['block'] ?? null));
            $source = str_replace(["\r\n","\r"], "\n", $_POST['block']);
            try {
                if (($_POST['action'] ?? '') === 'import_preview') {
                    $preview = kbInputPayload($source);
                } elseif (($_POST['action'] ?? '') === 'import_save') {
                    if (!isset($_POST['back'])) {
                        $id = kbImportDraft($pdo, $source, hash('sha256', trim($source)));
                        $_SESSION['kb_message'] = 'Koncept je uložený. Před vydáním zkontrolujte obsah a zvolte publikum.';
                        header('Location: coach_library.php?edit='.$id, true, 303);
                        exit;
                    }
                } else {
                    kbCheck(false);
                }
            } catch (DomainException $e) {
                $importError = $e->getMessage();
                http_response_code(422);
            }
        }
    } elseif ($libraryPost) {
        kbCheck(csrf_verify((string)($_POST['csrf_token'] ?? '')), 'Formulář vypršel nebo jsou přílohy příliš velké. Zkontrolujte velikost a přihlášení.');
        $action = $_POST['action'] ?? '';
        if ($action === 'visit') {
            kbVisit($pdo, (int)($_POST['version'] ?? 0), (int)($_POST['seconds'] ?? 0));
            http_response_code(204);
            exit;
        }
        if ($action === 'order') {
            $group = (string)($_POST['group'] ?? '');
            $mode = (string)($_POST['mode'] ?? '');
            kbSaveGroupOrder($pdo, $group, (string)($_POST['snapshot'] ?? ''), $mode, (string)($_POST['sequence'] ?? ''));
            $dest = 'tab=index#kb-group-'.$group;
            $_SESSION['kb_message'] = $mode === 'latest' ? 'Články jsou opět od nejnovějšího vydání.' : 'Pořadí článků bylo uloženo.';
        } elseif ($action === 'groups') {
            kbAssign($pdo, (int)($_POST['trainer'] ?? 0), (int)($_POST['revision'] ?? -1), null, (array)($_POST['groups'] ?? []));
            $dest = 'tab=coaches';
            $_SESSION['kb_message'] = 'Skupiny byly aktualizovány.';
        } else {
            $dest = kbWrite($pdo, $_POST, $_FILES['uploads'] ?? [], $_FILES['pictures'] ?? []);
            $_SESSION['kb_message'] = match ($action) {
                'publish' => 'Článek byl vydán.',
                'promote' => 'Vydání získalo označení Klubová metodika.',
                'archive' => 'Článek je v archivu.',
                'discard' => 'Koncept byl zahozen.',
                default => 'Koncept je uložený.',
            };
        }
        if ($libraryJson) {
            header('Content-Type: application/json');
            echo kbJson(['url' => 'coach_library.php?'.$dest]);
        } else {
            header('Location: coach_library.php?'.$dest, true, 303);
        }
        exit;
    }
    if (isset($_GET['file'])) {
        kbSendFile(kbAccessibleVersion($pdo, $kbUser, (int)($_GET['version'] ?? 0)), (string)$_GET['file']);
    }
    $kbTab = $_GET['tab'] ?? 'index';
    $kbTabs = ['index' => 'Katalog','drafts' => $kbUser['chief'] ? 'Koncepty' : 'Moje koncepty'];
    if ($kbUser['chief']) {
        $kbTabs += ['coaches' => 'Správa trenérů','archive' => 'Archiv','stats' => 'Statistiky'];
    }
    if (kbIntakeOwner($kbUser)) {
        $kbTabs['import'] = 'Vložit text';
    }
    if (ksAllowed($kbUser)) {
        $kbTabs['series'] = 'Soukromá příprava';
    }
    kbCheck(isset($kbTabs[$kbTab]));
    $kbCatalog = $importPage ? [] : kbCatalog($pdo, $kbUser);
    ob_start();
    if ($studio) {
        ksPage($pdo, $kbUser, $kbCatalog, $_GET);
    } elseif ($importPage) {
        kbPasteForm($source, $preview, $importError);
    } elseif (isset($_GET['edit'])) {
        $kbDraft = $_GET['edit'] === 'new' ? null : kbAccessibleVersion($pdo, $kbUser, (int)$_GET['edit']);
        kbCheck(!$kbDraft || (!$kbDraft['published'] && $kbDraft['owner'] === (int)$kbUser['id']));
        kbEditor($kbUser, $kbDraft, $kbCatalog);
    } elseif (isset($_GET['article']) || isset($_GET['version'])) {
        $kbPreview = isset($_GET['version']);
        $kbItem = $kbPreview ? kbAccessibleVersion($pdo, $kbUser, (int)$_GET['version']) : ($kbCatalog[(int)$_GET['article']] ?? null);
        kbCheck((bool)$kbItem);
        kbRead($pdo, $kbUser, $kbItem, $kbCatalog, $kbPreview);
    } elseif ($kbTab === 'coaches') {
        kbRoster($pdo, $kbUser, $_GET);
    } elseif ($kbTab === 'stats') {
        kbStatistics($pdo, $_GET);
    } elseif ($kbTab === 'drafts' || $kbTab === 'archive') {
        $kbRows = $kbTab === 'drafts' ? kbDrafts($pdo, $kbUser) : kbCatalog($pdo, $kbUser, true);
        echo '<h2>'.$kbTabs[$kbTab].' · '.count($kbRows).'</h2>';
        foreach ($kbRows as $row) {
            echo '<article class="kb-box">'.($row['published'] ? kbBadge($row['method']) : 'Soukromý koncept');
            echo '<h3><a href="?version='.$row['id'].'">'.kbH($row['title'] ?: 'Bez názvu').'</a></h3>';
            echo kbH($row['editor']).' · '.date('j. n. Y H:i', $row['modified']);
            if (!$row['published'] && $row['owner'] === (int)$kbUser['id']) {
                echo ' · <a href="?edit='.$row['id'].'">Pokračovat v psaní</a>';
            }
            echo '</article>';
        }
    } else {
        $orders = kbGroupOrders($pdo);
        if (isset($_GET['order'])) {
            kbOrderEditor($kbCatalog, $kbUser, $orders, (string)$_GET['order']);
        } else {
            kbIndex($kbCatalog, $kbUser, $_GET, $orders);
        }
    }
    $kbHtml = ob_get_clean();
} catch (Throwable $e) {
    while (ob_get_level() > $kbBuffer) {
        ob_end_clean();
    }
    $expected = $e instanceof DomainException || $e instanceof SecureUploadException;
    if (!$expected) {
        error_log('KIS library error '.get_class($e).' in '.basename($e->getFile()).':'.$e->getLine());
    }
    $message = $expected ? $e->getMessage() : 'Knihovna není dostupná. Zkuste to znovu za chvíli.';
    http_response_code($expected ? 403 : 500);
    if ($libraryJson) {
        header('Content-Type: application/json');
        echo kbJson(['error' => $message]);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<p>'.kbH($message).'</p><a href="coach_library.php">Trenérská knihovna</a>';
    }
    exit;
}
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Trenérská knihovna · KIS</title>
<link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/coach-library.css?v=20261220-3">
<script defer nonce="<?= kbH(app_csp_nonce()) ?>" src="assets/coach-library.js?v=20261228-1"></script>
<?php if ($studio): ?>
<link rel="stylesheet" href="assets/coach-series.css?v=1">
<script defer nonce="<?= kbH(app_csp_nonce()) ?>" src="assets/coach-series.js?v=1"></script>
<?php endif; ?>
</head>
<body class="bg-light">
<?php require __DIR__.'/hlavicka.php'; ?>
<main id="kb">
<header class="kb-row kb-between"><div><div class="kb-eyebrow">KIS · <?= $kbUser['chief'] ? 'Šéfredaktor' : 'Trenér' ?></div>
<h1><a href="coach_library.php">Trenérská knihovna</a></h1></div>
<?php if (!$studio): ?><a class="btn btn-primary" href="?edit=new">+ Napsat článek</a><?php endif; ?></header>
<nav class="kb-row kb-tabs"><?php foreach ($kbTabs as $key => $label): ?>
<a href="?tab=<?= $key ?>" <?= $key === $kbTab ? 'aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach; ?></nav>
<?php if (kbFlag('KIS_LIBRARY_STATS')): ?>
<p class="kb-muted">Šéfredaktor vidí, kdo otevřel plné znění cizího článku<?= kbFlag('KIS_LIBRARY_TIME') ? ' a odhad aktivního času' : '' ?>. Údaje uchováváme až 90 dní.</p>
<?php endif; ?>
<?php if (!empty($_SESSION['kb_message'])): ?><p class="kb-notice" role="status"><?= kbH($_SESSION['kb_message']) ?></p><?php unset($_SESSION['kb_message']); endif; ?>
<?= $kbHtml ?>
</main>
</body></html>
