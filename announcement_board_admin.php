<?php
declare(strict_types=1);
require_once __DIR__.'/includes/init.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
require_once __DIR__.'/csrf_helper.php';
require_once __DIR__.'/includes/announcement_board_ui.php';
require_once __DIR__.'/includes/announcement_board_attachments.php';
header('Cache-Control: private, no-store');
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php');
    exit;
}
try {
    [$actor,$position] = announcementBoardSessionActor($pdo);
} catch (AnnouncementBoardException $e) {
    http_response_code(403);
    exit('Nástěnka není dostupná v této pracovní pozici.');
}
$errors = [];
$id = max(0, (int)($_GET['id'] ?? 0));
$now = announcementBoardNow();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
            throw new AnnouncementBoardException('Platnost formuláře vypršela.');
        }
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'create') {
            $publish = trim((string)($_POST['publish_at'] ?? ''));
            $end = trim((string)($_POST['expires_at'] ?? ''));
            $id = announcementBoardCreate($pdo, $actor, $position, [
                'title' => $_POST['title'] ?? '', 'html' => $_POST['html'] ?? '',
                'mode' => $_POST['mode'] ?? 'selected', 'teams' => $_POST['teams'] ?? [],
                'publish_at' => $publish === '' ? $now : announcementBoardParseLocal($publish),
                'expires_at' => $end === '' ? null : announcementBoardParseLocal($end),
                'send_email' => ($_POST['send_email'] ?? '') === '1',
                'request_key' => $_POST['request_key'] ?? '', 'draft' => true
            ]);
        } elseif ($action === 'revise') {
            $publish = trim((string)($_POST['publish_at'] ?? ''));
            $end = trim((string)($_POST['expires_at'] ?? ''));
            announcementBoardReviseDraft($pdo, $id, $actor, $position, [
                'revision' => $_POST['revision'] ?? 0,'title' => $_POST['title'] ?? '', 'html' => $_POST['html'] ?? '',
                'mode' => $_POST['mode'] ?? 'selected','teams' => $_POST['teams'] ?? [],
                'publish_at' => $publish === '' ? $now : announcementBoardParseLocal($publish),
                'expires_at' => $end === '' ? null : announcementBoardParseLocal($end),'send_email' => ($_POST['send_email'] ?? '') === '1'
            ]);
        } elseif ($action === 'detach') {
            announcementBoardDetach($pdo, $id, $actor, $position, (int)($_POST['attachment_id'] ?? 0));
        } elseif ($action === 'attach') {
            announcementBoardAttach($pdo, $id, $actor, $position, $_FILES['attachment'] ?? []);
        } elseif ($action === 'schedule') {
            if (($_POST['confirmed'] ?? '') !== '1') {
                throw new AnnouncementBoardException('Potvrďte zveřejnění a případnou e-mailovou rozesílku.');
            }
            announcementBoardChange($pdo, $id, $actor, $position, 'schedule', null, null, (int)($_POST['revision'] ?? 0));
            announcementBoardPublish($pdo, $id);
        } elseif (in_array($action, ['archive','edit'], true)) {
            announcementBoardChange($pdo, $id, $actor, $position, $action, $_POST['title'] ?? null, $_POST['html'] ?? null);
        } else {
            throw new AnnouncementBoardException('Neplatná akce.');
        }
        header('Location: announcement_board_admin.php?id='.$id, true, 303);
        exit;
    } catch (AnnouncementBoardException|InvalidArgumentException $e) {
        $errors[] = $e->getMessage();
    } catch (Throwable $e) {
        error_log('announcement board: '.$e->getMessage());
        $errors[] = 'Operaci se nepodařilo bezpečně dokončit.';
    }
}
$selected = $id ? announcementBoardGet($pdo, $id) : null;
if ($id) {
    try {
        if (!$selected) {
            throw new AnnouncementBoardException('Oznámení nebylo nalezeno.');
        }announcementBoardAssertManage($pdo, $selected, $actor, $position);
    } catch (AnnouncementBoardException) {
        http_response_code(404);
        exit('Oznámení není dostupné.');
    }
}
$date = announcementBoardLocalDate($now);
$state = (string)($_GET['stav'] ?? 'active');
$states = ['active','draft','scheduled','archive'];
if (!in_array($state, $states, true)) {
    $state = 'active';
}
$page = max(1, min(10000, (int)($_GET['strana'] ?? 1)));
$result = announcementBoardAdminPage($pdo, $state, $actor, $position, $page);
$items = $result['items'];
$more = $result['more'];
$preview = null;
$stats = null;
if ($selected) {
    $id = (int)$selected['id'];
    $stats = announcementBoardStats($pdo, $id, $actor, $position);
    if (in_array($selected['state'], ['draft','scheduled'], true)) {
        try {
            $scope = announcementBoardExpandedTeams($pdo, announcementBoardTargets($pdo, $id), $selected['target_mode'], announcementBoardLocalDate($selected['publish_at']), $actor, $position);
            $preview = announcementBoardAudience($pdo, $scope, announcementBoardLocalDate($selected['publish_at']), date('Y-m-d H:i:s'));
        } catch (AnnouncementBoardException $e) {
            $errors[] = $e->getMessage();
        }
    }
}
$labels = ['draft' => 'Koncept','scheduled' => 'Naplánováno','published' => 'Zveřejněno','archived' => 'Archivováno','blocked' => 'Zablokováno','cancelled' => 'Zrušeno'];
?>
<!doctype html>
<html
 lang="cs">
<head>
<meta
 charset="utf-8">
<meta
 name="viewport"
 content="width=device-width, initial-scale=1">
<title>Nástěnka KIS</title><?php appUiAssets();?></head>
<body class="bg-light">
<?php include __DIR__.'/hlavicka.php';?>
<main class="container py-4">
<div
 class="d-flex flex-wrap justify-content-between align-items-center gap-2">
<h1>Nástěnka a oznámení</h1>
<a
 href="announcement_board_admin.php?novy=1#novy"
 class="btn btn-primary">Nové oznámení</a>
</div>
<?php foreach ($errors as $error):?><div class="alert alert-danger"><?= announcementBoardH($error) ?></div><?php endforeach;?>
<nav class="d-flex flex-wrap gap-2 my-3">
<?php if ($position === 'registrar'): ?>
<a class="btn btn-sm btn-outline-secondary" href="roster_messages_admin.php?legacy=1">Historie starších e-mailů</a><?php
endif; ?><?php if ($position === 'sports_lead'): ?><a class="btn btn-sm btn-outline-secondary" href="oznameni.php?legacy=1">Původní oznámení</a><?php
endif; ?><?php foreach (['active' => 'Aktivní','draft' => 'Koncepty','scheduled' => 'Naplánovaná','archive'
=> 'Archiv'] as $key => $label):?><a class="btn btn-sm <?= $state === $key ? 'btn-primary' : 'btn-outline-secondary'
    ?>" href="?stav=<?= $key ?>"><?= $label ?></a><?php endforeach;?></nav>
<?php if ($selected):?>
<section class="card card-body mb-4"><h2 class="h4"><?= announcementBoardH($selected['nazev']) ?></h2>
<p><?= announcementBoardH($labels[$selected['state']] ?? $selected['state']) ?> · <?= announcementBoardH(announcementBoardFormatDate($selected['publish_at']))
    ?> · <?= announcementBoardH($selected['author_name']) ?> · <?= $selected['send_email'] ? 'S e-mailem'
    : 'Pouze KIS' ?></p>
<div class="text-break"><?= announcementBoardSanitize($selected['obsah_html']) ?></div>
<?php foreach (announcementBoardAttachments($pdo, $id) as $a):?><div class="d-flex flex-wrap gap-2 align-items-center mb-1">
<span class="small text-break">Příloha: <?= announcementBoardH($a['file_name']) ?></span><?php if ($selected['state']
    === 'draft'):?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="detach">
<input type="hidden" name="attachment_id" value="<?= (int)$a['id'] ?>">
<button class="btn btn-sm btn-outline-danger">Odebrat</button>
</form><?php endif;?></div><?php endforeach;?>
<?php if ($preview !== null):$addresses = [];
    $covered = [];
    foreach ($preview['recipients'] as $r) {
        if ($r['type'] === 'public' && filter_var($r['email'], FILTER_VALIDATE_EMAIL)) {
            $addresses[strtolower($r['email'])] = true;
        }foreach ($r['people'] as $person) {
            $covered[$person] = true;
        }
    }?>
<div class="alert alert-info mt-3">
<strong>Náhled příjemců:</strong> <?= count($preview['people']) ?> sportovců, <?= count($preview['recipients'])
    ?> účtů, <?= count($addresses) ?> unikátních e-mailových adres, <?= count(array_diff(
        $preview['people'],
        array_keys($covered)
    )) ?> osob bez dostupného účtu. Skutečný seznam se vypočítá znovu při zveřejnění.</div>
<?php endif;?>
<?php if ($selected['state'] === 'draft'):?>
<form method="post" enctype="multipart/form-data" class="row g-2 align-items-end mt-2"><?= csrf_field() ?><input
 type="hidden"
 name="action"
 value="attach">
<div
 class="col-md-8">
<label
 for="attachment"
 class="form-label">Přidat přílohu (PDF, JPG, PNG, WebP; do 10 MB)</label>
<input
 id="attachment"
 class="form-control"
 type="file"
 name="attachment"
 accept="application/pdf,image/jpeg,image/png,image/webp" required>
</div>
<div
 class="col-md-4">
<button
 class="btn btn-outline-primary">Přiložit</button>
</div>
</form>
<form method="post" class="border rounded p-3 mt-3"><?= csrf_field() ?><input type="hidden" name="action" value="schedule">
<input type="hidden" name="revision" value="<?= (int)$selected['revision'] ?>">
<label
 class="form-check">
<input
 class="form-check-input"
 type="checkbox"
 name="confirmed"
 value="1" required> Potvrzuji zveřejnění pro vybrané příjemce<?= $selected['send_email'] ? ' včetně e-mailu'
    : '' ?>.</label>
<button class="btn btn-primary mt-2">Zveřejnit / naplánovat</button>
</form>
<?php endif;?>
<?php if (in_array($selected['state'], ['draft','scheduled','blocked'], true)):
    $selectedTeams = announcementBoardTargets($pdo, $id);
    $localInput = static fn (?string $utc): string => $utc ? (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Prague'))->format('Y-m-d\TH:i') : '';
    ?>
<details class="mt-3"><summary>Upravit koncept, příjemce a termín</summary>
<form method="post" class="row g-3 mt-1"><?= csrf_field() ?><input type="hidden" name="action" value="revise"><input type="hidden" name="revision" value="<?= (int)$selected['revision'] ?>">
<div class="col-12"><label class="form-label d-block">Nadpis<input class="form-control" name="title" value="<?= announcementBoardH($selected['nazev']) ?>" required maxlength="255"></label></div>
<div
 class="col-12">
<label
 class="form-label d-block">Text<textarea
 class="form-control announcement-editor"
 name="html"
 rows="6" required><?= announcementBoardH($selected['obsah_html']) ?></textarea>
</label>
</div>
<fieldset class="col-12"><legend class="h6">Příjemci</legend>
<?php if (in_array($position, ['system_admin','sports_lead'], true)):?><label class="form-check">
<input class="form-check-input" type="radio" name="mode" value="all" <?= $selected['target_mode'] === 'all'
    ? 'checked' : '' ?>> Všechny aktivní soupisky klubu</label><?php endif;?>
<label class="form-check"><input class="form-check-input" type="radio" name="mode" value="selected" <?= $selected['target_mode'] === 'selected' ? 'checked' : '' ?>> Vybrané soupisky / skupiny</label>
<?= announcementBoardRosterPicker($pdo, $date, $actor, $position, $selectedTeams) ?></fieldset>
<div
 class="col-md-6">
<label
 class="form-label d-block">Zveřejnit<input
 class="form-control"
 type="datetime-local"
 name="publish_at"
 value="<?= announcementBoardH($localInput($selected['publish_at'])) ?>">
</label>
</div>
<div
 class="col-md-6">
<label
 class="form-label d-block">Konec zobrazení<input
 class="form-control"
 type="datetime-local"
 name="expires_at"
 value="<?= announcementBoardH($localInput($selected['expires_at'])) ?>">
</label>
</div>
<div
 class="col-12">
<label
 class="form-check">
<input
 class="form-check-input"
 type="checkbox"
 name="send_email"
 value="1" <?= $selected['send_email'] ? 'checked' : '' ?>> Současně odeslat e-mail příjemcům</label>
</div>
<div class="col-12"><button class="btn btn-outline-primary">Uložit koncept k novému potvrzení</button></div></form></details>
<?php endif;?>
<?php if (in_array($selected['state'], ['published','archived'], true)):?>
<details class="mt-3">
<summary>Upravit text (bez nové rozesílky)</summary>
<form method="post" class="mt-2"><?= csrf_field() ?><input
 type="hidden"
 name="action"
 value="edit">
<label
 class="form-label">Nadpis<input
 class="form-control"
 name="title"
 value="<?= announcementBoardH($selected['nazev']) ?>" required
 maxlength="255">
</label>
<label
 class="form-label d-block">Text<textarea
 class="form-control announcement-editor"
 name="html"
 rows="6"><?= announcementBoardH($selected['obsah_html']) ?></textarea>
</label>
<button class="btn btn-outline-primary">Uložit opravu</button>
</form>
</details>
<?php endif;?>
<?php if (in_array($selected['state'], ['draft','scheduled','blocked','published'], true)):?><form method="post" class="mt-3"><?=
     csrf_field() ?><input type="hidden" name="action" value="archive">
<button class="btn btn-outline-secondary"><?= $selected['state'] === 'published' ? 'Archivovat' : 'Zrušit'
    ?></button>
</form><?php endif;?>
<?php if ($stats):$total = count($stats['recipients']);
    $read = count(array_filter($stats['recipients'], static fn ($r) => $r['first_read_at'] !== null));
    $revoked = count(array_filter($stats['recipients'], static fn ($r) => (int)$r['allowed'] === 0));?>
<hr>
<h3 class="h5">Přečtení a pošta</h3>
<div class="row g-2">
<div class="col-md-6">Celkem: <?= $total ?> · Přečetlo: <?= $read ?> · Nepřečetlo: <?= $total - $read ?> · Již bez přístupu: <?=
     $revoked ?></div>
<div class="col-md-6">Zařazeno: <?= array_sum($stats['mail']) ?> · Čeká: <?= (int)($stats['mail']['pending']
    ?? 0) ?> · Přijato transportem: <?= (int)($stats['mail']['sent'] ?? 0) ?> · Zpracovává se: <?= (int)($stats['mail']['processing']
    ?? 0) ?> · Chyby/zadrženo: <?= (int)($stats['mail']['failed'] ?? 0) ?>. Přijetí transportem není doručení do schránky.</div>
</div>
<div class="small mt-2">Nezařazeno: bez adresy <?= (int)($stats['dispositions']['no_address'] ?? 0) ?> · neplatná adresa <?=
     (int)($stats['dispositions']['invalid_address'] ?? 0) ?> · sdílená adresa <?= (int)($stats['dispositions']['duplicate_address']
    ?? 0) ?> · pošta nevyžádána <?= (int)($stats['dispositions']['not_requested'] ?? 0) ?>.</div>
<details class="mt-2"><summary>Nepřečtení příjemci</summary><ul><?php foreach ($stats['recipients'] as $r):if ($r['first_read_at'] !== null) {
    continue;
}?><li><?= announcementBoardH($r['recipient_name']) ?><?= (int)$r['allowed'] === 0 ? ' (přístup odebrán)' : '' ?></li><?php endforeach;?></ul></details>
<?php endif;?>
</section>
<?php endif;?>
<?php if (isset($_GET['novy']) || (!$selected && !$items)):?>
<section class="card card-body mb-4" id="novy"><h2 class="h4">Nové oznámení</h2>
<form method="post" class="row g-3" action="announcement_board_admin.php?novy=1"><?= csrf_field() ?><input type="hidden" name="action" value="create">
<input type="hidden" name="request_key" value="<?= bin2hex(random_bytes(32)) ?>">
<div
 class="col-12">
<label
 class="form-label"
 for="title">Nadpis</label>
<input
 id="title"
 class="form-control"
 name="title"
 maxlength="255" required
 value="<?= announcementBoardH($_POST['title'] ?? '') ?>">
</div>
<div
 class="col-12">
<label
 class="form-label"
 for="html">Text zprávy</label>
<textarea
 id="html"
 class="form-control announcement-editor"
 rows="8"
 name="html" required><?= announcementBoardH($_POST['html'] ?? '') ?></textarea>
</div>
<fieldset class="col-12"><legend class="h6">Příjemci</legend>
<?php if (in_array($position, ['system_admin','sports_lead'], true)):?><label
 class="form-check">
<input
 class="form-check-input"
 type="radio"
 name="mode"
 value="all"> Všechny aktivní soupisky klubu</label><?php endif;?>
<label class="form-check"><input class="form-check-input" type="radio" name="mode" value="selected" checked> Vybrané soupisky / skupiny</label>
<?= announcementBoardRosterPicker($pdo, $date, $actor, $position, (array)($_POST['teams'] ?? [])) ?></fieldset>
<div class="col-md-6"><label class="form-label">Zveřejnit (prázdné = ihned po potvrzení)<input class="form-control" type="datetime-local" name="publish_at"></label></div>
<div class="col-md-6"><label class="form-label">Konec zobrazení<input class="form-control" type="datetime-local" name="expires_at"></label></div>
<div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="send_email" value="1"> Současně odeslat e-mail příjemcům</label></div>
<div class="col-12"><button class="btn btn-primary">Uložit koncept a zobrazit náhled</button><p class="small text-secondary mt-2">Přílohy přidáte do konceptu před zveřejněním.</p></div>
</form></section><?php endif;?>
<section class="card card-body">
<h2 class="h5">Přehled</h2><?php if (!$items):?><p>Žádné položky.</p><?php endif;?><?php foreach ($items as $item):?><div class="border-top py-2 d-flex flex-wrap justify-content-between gap-2">
<a href="?id=<?= (int)$item['id'] ?>"><?= announcementBoardH($item['nazev']) ?></a>
<span class="small text-secondary"><?= announcementBoardH($labels[$item['state']] ?? $item['state']) ?> · <?=
     announcementBoardH(announcementBoardFormatDate($item['publish_at'])) ?></span>
</div><?php endforeach;?><nav class="d-flex gap-3 mt-3" aria-label="Stránky oznámení"><?php if ($page > 1):?><a href="?stav=<?=
     $state ?>&amp;strana=<?= $page - 1 ?>">Předchozí</a><?php endif;?><?php if ($more):?><a href="?stav=<?=
     $state ?>&amp;strana=<?= $page + 1 ?>">Další</a><?php endif;?></nav>
</section>
</main>
<script nonce="<?= announcementBoardH(app_csp_nonce()) ?>"
 src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"
 integrity="sha384-1Miaw0hyo/w0cd9ZHUnc7Z8ACgtO+lphAEziGNW4z2C1h3nJfMVVEWA5MI031P+X"
 crossorigin="anonymous">
</script>
<script nonce="<?= announcementBoardH(app_csp_nonce()) ?>">
if(window.tinymce)tinymce.init({selector:'.announcement-editor',menubar:false,branding:false,
    plugins:'link lists',toolbar:'bold italic | bullist numlist | link | removeformat'});
</script>
</body></html>
