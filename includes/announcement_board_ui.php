<?php
declare(strict_types=1);
require_once __DIR__.'/announcement_board.php';

function announcementBoardSessionIdentity(): array
{
    return isset($_SESSION['sportovec_pristup_id'])
        ? ['child',(int)$_SESSION['sportovec_pristup_id']]
        : ['public',(int)($_SESSION['verejny_uzivatel_id'] ?? 0)];
}

/** The canonical hierarchy provides labels; only IDs authorized for this board are selectable. */
function announcementBoardRosterPicker(PDO $pdo, string $date, int $actor, string $position, array $selected = []): string
{
    $rows = kisRosterSelectableTeams($pdo, $date);
    $allowed = [];
    foreach ($rows as $r) {
        $id = (int)$r['id'];
        if (isset($allowed[$id])) {
            continue;
        }
        try {
            announcementBoardExpandedTeams($pdo, [$id], 'selected', $date, $actor, $position);
            $allowed[$id] = true;
        } catch (AnnouncementBoardException) {
        }
    }
    $groups = [];
    foreach ($rows as $row) {
        $id = (int)$row['id'];
        if (!isset($allowed[$id])) {
            continue;
        }
        $label = (string)$row['name'];
        $group = !empty($row['is_group']) ? $label : (string)($row['group_name'] ?? '');
        $groups[$group ?: 'Soupisky bez skupiny'][$id] = (!empty($row['is_group']) ? 'Celá skupina – ' : '').$label;
    }
    $selected = array_map('intval', $selected);
    $html = '<div class="border rounded p-2" style="max-height:320px;overflow:auto">';
    foreach ($groups as $group => $teams) {
        $html .= '<fieldset class="border rounded p-2 mb-2"><legend class="float-none w-auto fs-6 px-1">'.announcementBoardH($group).'</legend>';
        foreach ($teams as $id => $name) {
            $html .= '<label class="form-check"><input class="form-check-input" type="checkbox" name="teams[]" value="'
                .$id.'"'.(in_array($id, $selected, true) ? ' checked' : '').'> '.announcementBoardH($name)
                .'</label>';
        }
        $html .= '</fieldset>';
    }
    return $html.($groups ? '' : '<p class="small text-secondary mb-0">Žádné dostupné soupisky.</p>').'</div>';
}

function announcementBoardFormatDate(?string $utc): string
{
    if (!$utc) {
        return '';
    }
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Prague'))->format('j. n. Y H:i');
}

/** Dashboard stays lightweight; widgets and the archive use the same recipient query. */
function announcementBoardDashboard(PDO $pdo, string $type, int $identity): void
{
    if (!announcementBoardEnabled($pdo)) {
        return;
    }
    $rows = announcementBoardInbox($pdo, $type, $identity, 3);
    ?>
    <section class="card mb-4" aria-labelledby="announcement-board-heading">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2">
          <h2 class="h5" id="announcement-board-heading">Oznámení</h2>
          <a href="oznameni.php" class="btn btn-sm btn-outline-primary">Všechna oznámení a archiv</a>
        </div>
        <?php if (!$rows): ?><p class="text-body-secondary mb-0">Žádná aktuální oznámení.</p><?php endif; ?>
        <?php foreach ($rows as $row): ?>
        <article class="border-top py-2">
          <a class="<?= $row['first_read_at'] === null ? 'fw-bold' : '' ?>" href="oznameni.php?id=<?= (int)$row['id'] ?>"><?= announcementBoardH($row['nazev']) ?></a>
          <?php if ($row['first_read_at'] === null): ?><span class="badge text-bg-primary ms-1">Nepřečtené</span><?php endif; ?>
          <div class="small text-body-secondary"><?= announcementBoardH(announcementBoardFormatDate($row['published_at'])) ?> · <?= announcementBoardH($row['author_name']) ?></div>
          <div><?= announcementBoardH(mb_strimwidth(announcementBoardPlain($row['obsah_html']), 0, 160, '…', 'UTF-8')) ?></div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}
