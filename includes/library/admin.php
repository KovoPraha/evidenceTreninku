<?php

declare(strict_types=1);

require_once __DIR__.'/views.php';

function kbRoster(PDO $db, array $actor, array $filters): void
{
    kbCheck((bool)$actor['chief']);
    ?>
    <h2>Správa trenérů</h2>
    <p>Obecné mají všichni trenéři. Skupiny se navzájem nezahrnují. Změny platí od dalšího požadavku.</p>
    <form method="get" class="kb-row"><?= kbHidden('tab', 'coaches') ?>
        <input type="search" name="q" value="<?= kbH($filters['q'] ?? '') ?>" aria-label="Jméno" placeholder="Jméno trenéra">
        <label><input type="checkbox" name="general" value="1" <?= !empty($filters['general']) ? 'checked' : '' ?>> Jen Obecné</label>
        <button class="btn btn-outline-primary">Filtrovat</button>
    </form>
    <?php foreach (kbCoaches($db) as $person):
        if ((!empty($filters['general']) && (count($person['groups']) > 1 || $person['chief'])) || !str_contains(kbFold($person['jmeno']), kbFold($filters['q'] ?? ''))) {
            continue;
        } ?>
        <form method="post" class="kb-box">
            <?= csrf_field().kbHidden('action', 'groups').kbHidden('trainer', $person['id']).kbHidden('revision', $person['revision']) ?>
            <h3><?= kbH($person['jmeno']) ?> · #<?= (int)$person['id'] ?> <?= $person['chief'] ? '· Šéfredaktor' : '' ?></h3>
            <div class="kb-row"><span>Obecné</span><?php kbChecks('groups', array_slice(KB_GROUPS, 1), $person['groups']); ?>
            <button class="btn btn-outline-primary">Uložit skupiny</button></div>
        </form>
    <?php endforeach;
}

function kbSummary(array $row): string
{
    return 'Otevření '.(int)$row['opens'].' · naposledy '.($row['last'] ? date('j. n. Y H:i', $row['last']) : '—')
        .' · čas '.($row['seconds'] === null ? 'neměřeno' : (int)floor($row['seconds'] / 60).' min '.($row['seconds'] % 60).' s');
}

function kbStatistics(PDO $db, array $filters): void
{
    echo '<h2>Statistiky využití</h2>';
    if (!kbFlag('KIS_LIBRARY_STATS')) {
        echo '<p class="kb-notice">Evidence otevření i měření času jsou vypnuté. Otevření se nezaznamenávají.</p>';
        return;
    }
    $report = kbReport($db, $filters);
    $mode = ($filters['by'] ?? '') === 'people' ? 'people' : 'articles';
    $today = kbDay(time());
    ?>
    <p>Otevření nepotvrzuje přečtení. Čas je orientační. Chybějící data mohou znamenat vypnuté měření nebo blokovaný JavaScript.</p>
    <form class="kb-box" method="get"><?= kbHidden('tab', 'stats') ?>
        <div class="kb-row">
        <?php foreach ([7,30] as $days): ?>
            <a href="?tab=stats&amp;from=<?= kbDay(time() - ($days - 1) * 86400) ?>&amp;to=<?= $today ?>">Posledních <?= $days ?> dní</a>
        <?php endforeach; ?>
        <label>Od <input type="date" name="from" min="<?= kbDay(time() - 89 * 86400) ?>" max="<?= $today ?>" value="<?= kbH($report['from']) ?>"></label>
        <label>Do <input type="date" name="to" max="<?= $today ?>" value="<?= kbH($report['to']) ?>"></label></div>
        <div class="kb-row">
        <select name="by" aria-label="Seskupit"><?php kbOptionList(['articles' => 'Podle článků','people' => 'Podle trenérů'], $mode); ?></select>
        <select name="reader" aria-label="Trenér"><option value="">Všichni trenéři</option>
        <?php kbOptionList(array_column(kbCoaches($db), 'jmeno', 'id'), $filters['reader'] ?? ''); ?></select>
        <select name="articleFilter" aria-label="Článek"><option value="">Všechny články</option>
        <?php kbOptionList(array_column($report['catalog'], 'title', 'article'), $filters['articleFilter'] ?? ''); ?></select>
        <select name="type" aria-label="Označení"><option value="">Obě označení</option><?php kbOptionList(KB_TYPES, $filters['type'] ?? ''); ?></select>
        <select name="sports" aria-label="Disciplína"><option value="">Všechny disciplíny</option>
        <?php kbOptionList(array_slice(KB_SPORTS, 1), $filters['sports'] ?? ''); ?></select>
        <button class="btn btn-primary">Zobrazit</button></div>
    </form>
    <div class="kb-row kb-notice">
    <strong>Různých trenérů <?= count($report['readers']) ?></strong>
    <strong>Různých článků <?= count($report['titles']) ?></strong>
    <strong>Otevření celkem <?= $report['opens'] ?></strong></div>
    <?php foreach ($report[$mode] as $row): ?>
        <details class="kb-box"><summary><?= kbH($row['title']) ?> · <?= $mode === 'people' ? 'Článků' : 'Trenérů' ?> <?= count($row['different']) ?>
            · <?= kbSummary($row) ?></summary>
            <?php foreach ($row['rows'] as $line): ?><p><?= kbH($line['title']) ?> · <?= kbSummary($line) ?></p><?php endforeach; ?>
        </details>
    <?php endforeach;
}
