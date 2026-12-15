<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
require_once dirname(__DIR__).'/db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
require_once dirname(__DIR__).'/csrf_helper.php';
require_once dirname(__DIR__).'/includes/announcement_board_ui.php';
require_once dirname(__DIR__).'/includes/announcement_board_attachments.php';
require_once dirname(__DIR__).'/includes/kis_widget_devices.php';
require_once dirname(__DIR__).'/includes/kis_member_announcements.php';
header('Referrer-Policy: no-referrer');

[$type,$identity] = announcementBoardSessionIdentity();
$id = max(0, (int)($_GET['id'] ?? 0));
if (!$identity) {
    $return = 'oznameni.php'.($id ? '?id='.$id : '');
    header('Location: prihlaseni.php?redirect='.rawurlencode($return), true, 303);
    exit;
}
if (!announcementBoardEnabled($pdo)) {
    http_response_code(503);
    exit('Nástěnka není dostupná.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit;
    }
    if (!announcementBoardMarkRead($pdo, $type, $identity, (int)($_POST['id'] ?? 0))) {
        http_response_code(404);
        exit;
    }
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        http_response_code(204);
        exit;
    }
    header('Location: oznameni.php?id='.(int)($_POST['id'] ?? 0), true, 303);
    exit;
}
$archive = ($_GET['archiv'] ?? '') === '1';
$page = max(1, min(1000, (int)($_GET['strana'] ?? 1)));
$rows = announcementBoardInbox($pdo, $type, $identity, $id ? 1 : 21, $archive, $id ?: null, null, ($page - 1) * 20);
$more = count($rows) > 20;
$rows = array_slice($rows, 0, 20);
if ($id && !$rows) {
    http_response_code(404);
}
$legacy = [];
if (!$id && $archive && $page === 1) {
    foreach (kisWidgetProfiles($pdo, $type, $identity) as $person => $name) {
        foreach (kisMemberAnnouncements($pdo, (int)$person) as $old) {
            $legacy[(int)$old['id']] = ['row' => $old,'person' => $person];
        }
    }
}
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Oznámení KIS</title><?php appUiAssets(); ?></head><body>
<?php publicShellNav(); ?>
<main class="container py-4" style="max-width:900px">
<h1>Oznámení</h1>
<nav
 class="d-flex flex-wrap gap-2 mb-3">
<a
 class="btn btn-outline-primary"
 href="oznameni.php">Aktuální</a>
<a
 class="btn btn-outline-secondary"
 href="oznameni.php?archiv=1">Archiv</a>
<a
 class="btn btn-outline-secondary"
 href="<?= $type === 'child' ? 'muj_sport.php' : 'sportovni_prehled.php' ?>">Zpět na přehled</a>
</nav>
<?php if (!$rows): ?><p><?= $id ? 'Oznámení není dostupné.' : 'Zatím zde nejsou žádná oznámení.' ?></p><?php endif; ?>
<?php foreach ($rows as $row): ?>
<article class="card mb-3"><div class="card-body">
<h2 class="h5"><?= $id ? announcementBoardH($row['nazev']) : '<a href="oznameni.php?id='.(int)$row['id'].'">'.announcementBoardH($row['nazev']).'</a>' ?>
<?php if ($row['first_read_at'] === null): ?><span class="badge text-bg-primary ms-1">Nepřečtené</span><?php endif; ?></h2>
<p class="text-body-secondary small"><?= announcementBoardH(announcementBoardFormatDate($row['published_at'])) ?> · <?= announcementBoardH($row['author_name']) ?></p>
<?php if ($id): ?>
<div class="text-break"><?= announcementBoardSanitize($row['obsah_html']) ?></div>
<?php foreach (announcementBoardAttachments($pdo, $id) as $attachment): ?>
<a class="d-block mt-2 text-break" href="oznameni_soubor.php?id=<?= (int)$attachment['id'] ?>"><?= announcementBoardH($attachment['file_name']) ?></a>
<?php endforeach; ?>
<?php if ($row['first_read_at'] === null): ?>
<form id="announcement-read" method="post" action="oznameni.php?id=<?= $id ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?=
     $id ?>">
<button class="btn btn-sm btn-outline-primary mt-3" type="submit">Označit jako přečtené</button>
</form>
<?php endif; ?>
<?php else: ?><p class="text-break"><?= announcementBoardH(mb_strimwidth(announcementBoardPlain($row['obsah_html']), 0, 240, '…', 'UTF-8')) ?></p><?php endif; ?>
</div></article>
<?php endforeach; ?>
<?php if (!$id): ?>
<nav class="d-flex gap-2"><?php if ($page > 1):?><a href="?archiv=<?= (int)$archive ?>&amp;strana=<?= $page
    - 1 ?>">Předchozí</a><?php endif;?><?php if ($more):?><a href="?archiv=<?= (int)$archive ?>&amp;strana=<?=
     $page + 1 ?>">Další</a><?php endif;?></nav>
<?php endif;?>
<?php if ($legacy): ?><h2 class="h5 mt-4">Starší oznámení</h2><?php foreach ($legacy as $item): ?><article class="card card-body mb-2">
<h3 class="h6"><?= announcementBoardH($item['row']['nazev']) ?></h3>
<div class="small"><?= announcementBoardH($item['row']['datum']) ?></div>
<p><?= nl2br(announcementBoardH(kisMemberAnnouncementText($item['row']['obsah_html']))) ?></p>
</article><?php endforeach; endif;?>
</main>
<script nonce="<?= announcementBoardH(app_csp_nonce()) ?>">
(() => {
 const form=document.getElementById('announcement-read'); if(!form) return;
 let sent=false;
 const mark=async()=>{if(sent || document.visibilityState!=='visible')return;sent=true;try{
 const response=await fetch(form.action,{method:'POST',body:new FormData(form),credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});
 if(response.ok){form.remove();document.querySelector('.badge.text-bg-primary')?.remove();} else sent=false;
 }catch(e){sent=false;}};
 form.addEventListener('submit',e=>{e.preventDefault();mark();});
 document.addEventListener('visibilitychange',mark);mark();
})();
</script></body></html>
