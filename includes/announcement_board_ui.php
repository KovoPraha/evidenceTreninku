<?php
declare(strict_types=1);
require_once __DIR__.'/announcement_board.php';

function announcementBoardSessionIdentity(): array
{
    return isset($_SESSION['sportovec_pristup_id'])
        ? ['child',(int)$_SESSION['sportovec_pristup_id']]
        : ['public',(int)($_SESSION['verejny_uzivatel_id']??0)];
}

function announcementBoardFormatDate(?string $utc): string
{
    if (!$utc) return '';
    return (new DateTimeImmutable($utc,new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Prague'))->format('j. n. Y H:i');
}

/** Dashboard stays lightweight; widgets and the archive use the same recipient query. */
function announcementBoardDashboard(PDO $pdo,string $type,int $identity): void
{
    if (!announcementBoardEnabled($pdo)) return;
    $rows=announcementBoardInbox($pdo,$type,$identity,3);
    ?>
    <section class="card mb-4" aria-labelledby="announcement-board-heading">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2">
          <h2 class="h5" id="announcement-board-heading">Oznámení</h2>
          <a href="oznameni.php" class="btn btn-sm btn-outline-primary">Všechna oznámení a archiv</a>
        </div>
        <?php if (!$rows): ?><p class="text-body-secondary mb-0">Žádná aktuální oznámení.</p><?php endif; ?>
        <?php foreach($rows as $row): ?>
        <article class="border-top py-2">
          <a class="<?= $row['first_read_at']===null?'fw-bold':'' ?>" href="oznameni.php?id=<?= (int)$row['id'] ?>"><?= announcementBoardH($row['nazev']) ?></a>
          <?php if($row['first_read_at']===null): ?><span class="badge text-bg-primary ms-1">Nepřečtené</span><?php endif; ?>
          <div class="small text-body-secondary"><?= announcementBoardH(announcementBoardFormatDate($row['published_at'])) ?> · <?= announcementBoardH($row['author_name']) ?></div>
          <div><?= announcementBoardH(mb_strimwidth(announcementBoardPlain($row['obsah_html']),0,160,'…','UTF-8')) ?></div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}
