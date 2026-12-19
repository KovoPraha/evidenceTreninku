<?php

declare(strict_types=1);

require_once __DIR__.'/stats.php';

function kbHidden(string $key, mixed $value): string
{
    return '<input type="hidden" name="'.kbH($key).'" value="'.kbH($value).'">';
}

function kbOptionList(array $options, mixed $current): void
{
    foreach ($options as $key => $label) {
        echo '<option value="'.kbH($key).'"'.((string)$key === (string)$current ? ' selected' : '').'>'.kbH($label).'</option>';
    }
}

function kbChecks(string $name, array $options, array $selected, bool $single = false): void
{
    foreach ($options as $key => $label) {
        echo '<label class="kb-chip"><input type="'.($single ? 'radio' : 'checkbox').'" name="'.$name.'[]" value="'.$key.'"'.
            (in_array($key, $selected, true) ? ' checked' : '').'> '.kbH($label).'</label> ';
    }
}

function kbBadge(int $type): string
{
    return '<span class="kb-kind kb-kind-'.$type.'">'.KB_TYPES[$type].'</span>';
}

function kbMeta(array $item): string
{
    $parts = [];
    foreach (['sports' => KB_SPORTS,'ages' => KB_AGES,'groups' => KB_GROUPS] as $key => $options) {
        if ($item[$key]) {
            $parts[] = implode(', ', array_intersect_key($options, array_flip($item[$key])));
        }
    }
    if ($item['form']) {
        $parts[] = KB_FORMS[$item['form']];
    }
    return kbH(implode(' · ', $parts));
}

function kbOutline(array $v, bool $active = false): void
{
    echo '<ol class="kb-toc">';
    foreach ($v['outline'] as $i => [$level,$label]) {
        echo '<li class="kb-'.$level.'">'.($active ? '<a href="#kap-'.($i + 1).'">' : '').kbH($label).($active ? '</a>' : '').'</li>';
    }
    echo '</ol>';
}

function kbVersionFields(array $v, string $action): string
{
    return csrf_field().kbHidden('version', $v['id']).kbHidden('revision', $v['revision']).kbHidden('article_revision', $v['article_revision']).kbHidden('action', $action);
}

function kbCopyForm(array $v, string $label): void
{
    echo '<form method="post">'.kbVersionFields($v, 'copy').'<button class="btn btn-outline-primary">'.kbH($label).'</button></form>';
}

function kbIndex(array $catalog, array $actor, array $filters): void
{
    if ($catalog === []) {
        echo '<section class="kb-box"><h2>Zatím tu nejsou žádné vydané články</h2>'
            . '<p>Po vydání se články objeví v tomto katalogu. Rozepsané texty najdete v záložce '
            . '<a href="?tab=drafts">'.($actor['chief'] ? 'Koncepty' : 'Moje koncepty').'</a>.</p>'
            . '<a href="?edit=new">Začít psát článek</a></section>';
        return;
    }
    $tags = [];
    foreach ($catalog as $v) {
        foreach ($v['tags'] ?? [] as $tag) {
            $tags[$tag] = $tag;
        }
    }
    natcasesort($tags);
    $matches = array_filter($catalog, static fn ($v) => kbMatches($v, $filters) && (empty($filters['mine']) || ($v['author'] ?? null) === (int)$actor['id']));
    $page = max(1, min((int)ceil(count($matches) / 12), (int)($filters['page'] ?? 1)));
    $narrow = !empty($filters['sports']) || !empty($filters['ages']) || !empty($filters['tag']) || !empty($filters['form']) || !empty($filters['full']) || !empty($filters['mine']);
    ?>
    <form class="kb-box kb-search" method="get">
        <div class="kb-row"><input type="search" name="q" value="<?= kbH($filters['q'] ?? '') ?>" placeholder="Hledat cvičení, téma nebo kapitolu" aria-label="Hledat v knihovně">
        <select name="type" aria-label="Označení"><option value="">Obě označení</option><?php kbOptionList(KB_TYPES, $filters['type'] ?? ''); ?></select>
        <button class="btn btn-primary">Hledat</button></div>
        <details <?= $narrow ? 'open' : '' ?>><summary>Disciplína, věk a další filtry</summary>
            <fieldset><legend>Disciplíny</legend><?php kbChecks('sports', array_slice(KB_SPORTS, 1), (array)($filters['sports'] ?? [])); ?></fieldset>
            <fieldset><legend>Věkové kategorie</legend><?php kbChecks('ages', array_slice(KB_AGES, 1), (array)($filters['ages'] ?? [])); ?></fieldset>
            <div class="kb-row"><select name="form" aria-label="Forma"><option value="">Všechny formy</option><?php kbOptionList(KB_FORMS, $filters['form'] ?? ''); ?></select>
            <select name="tag" aria-label="Štítky"><option value="">Všechny štítky</option><?php kbOptionList($tags, $filters['tag'] ?? ''); ?></select>
            <label><input type="checkbox" name="full" value="1" <?= !empty($filters['full']) ? 'checked' : '' ?>> Jen plné texty</label>
            <label><input type="checkbox" name="mine" value="1" <?= !empty($filters['mine']) ? 'checked' : '' ?>> Moje články</label>
            <button class="btn btn-outline-primary">Použít filtry</button></div>
        </details>
    </form>
    <div class="kb-row kb-between"><h2><?= $narrow ? 'Dostupné v plném znění' : 'Vydané články' ?> · <?= count($matches) ?></h2><a href="?">Celý katalog</a></div>
    <?php if (!$matches): ?><p class="kb-box">Zatím tu nejsou žádné odpovídající články. Zkuste jiný filtr nebo začněte vlastní koncept.</p><?php endif; ?>
    <div class="kb-grid">
    <?php foreach (array_slice($matches, ($page - 1) * 12, 12, true) as $id => $item): ?>
        <article class="kb-box"><?= kbBadge($item['method']) ?>
        <h3><a href="?article=<?= $id ?>"><?= kbH($item['title']) ?></a></h3>
        <?php if (!empty($item['locked'])): ?>
            <strong>🔒 Pouze osnova</strong><?php kbOutline($item); ?>
        <?php else: ?>
            <p class="kb-muted"><?= kbMeta($item) ?></p><p><?= kbH($item['intro']) ?></p>
            <small><?= kbH($item['jmeno']) ?> · <?= date('j. n. Y', $item['modified']) ?></small>
            <details><summary>Osnova</summary><?php kbOutline($item); ?></details>
        <?php endif; ?></article>
    <?php endforeach; ?></div>
    <nav class="kb-row"><?php for ($i = 1;$i <= ceil(count($matches) / 12);$i++): ?>
        <a class="btn <?= $page === $i ? 'btn-primary' : 'btn-outline-secondary' ?>" href="?<?= kbH(http_build_query(['page' => $i] + $filters)) ?>"><?= $i ?></a>
    <?php endfor; ?></nav>
    <?php
}

function kbRead(PDO $db, array $actor, array $item, array $catalog, bool $preview): void
{
    $locked = !empty($item['locked']);
    $draft = !$locked && !$item['published'];
    $owner = $draft && $item['owner'] === (int)$actor['id'];
    $type = (int)$item['method'];
    if ($owner) {
        $type = (int)$actor['chief'];
    }
    $current = $catalog[$item['article']] ?? null;
    ?>
    <article class="kb-box kb-reading">
    <?php if ($draft): ?>
        <p class="kb-muted">Soukromý koncept · <?= kbH($item['editor']) ?> <?= $owner ? '· po vydání '.KB_TYPES[$type] : '' ?></p>
    <?php else: ?><?= kbBadge($type) ?><?php endif; ?>
    <h1><?= kbH($item['title'] ?: 'Bez názvu') ?></h1>
    <?php if ($locked): kbOutline($item); ?><p class="kb-notice"><?= KB_LOCKED ?></p></article><?php return; endif; ?>
    <p><?= kbH($item['jmeno']) ?> · <?= date('j. n. Y H:i', $item['modified']) ?> · v<?= $item['id'] ?></p>
    <p class="kb-muted"><?= kbMeta($item) ?></p>
    <?php foreach ($item['tags'] as $tag): ?><a href="?tag=<?= rawurlencode($tag) ?>">#<?= kbH($tag) ?></a> <?php endforeach; ?>
    <p class="lead"><?= kbH($item['intro']) ?></p>
    <?php if ($draft): ?>
        <details class="kb-notice"><summary>Co uvidí trenéři bez přístupu</summary>
        <?= $owner ? kbBadge($type) : '' ?><h3><?= kbH($item['title']) ?></h3><?php kbOutline($item); ?><?= KB_LOCKED ?></details>
    <?php endif; ?>
    <?php kbOutline($item, true); ?>
    <div class="kb-text"><?= $item['body'] ?></div>
    <?php if ($item['files']): ?><h2>Soubory</h2>
    <?php foreach ($item['files'] as $key => $file): ?>
        <p><a href="<?= kbH(kbFileUrl($item['id'], $key)) ?>"><?= kbH($file['title']) ?></a> · <?= kbH(strtoupper($file['ext'])) ?> · <?= ceil($file['size'] / 1024) ?> KiB</p>
    <?php endforeach; endif; ?>
    <?php foreach (['Doporučuje autor' => $item['related'],'Podobné články' => kbSimilar($item, $catalog)] as $heading => $links):
        $links = array_intersect($links, array_keys($catalog));
        if (!$links) {
            continue;
        } ?>
        <h2><?= $heading ?></h2>
        <?php foreach ($links as $id): $link = $catalog[$id]; ?>
            <p><?= kbBadge($link['method']) ?> <a href="?article=<?= $id ?>"><?= !empty($link['locked']) ? '🔒 ' : '' ?><?= kbH($link['title']) ?></a></p>
        <?php endforeach; endforeach; ?>
    <?php if ($owner): ?>
        <hr><a class="btn btn-outline-primary" href="?edit=<?= $item['id'] ?>">Zpět k úpravám</a>
        <?php try {
            kbCheck($item['base_revision'] === $item['article_revision'], KB_STALE);
            kbValidate($item, $actor, $catalog);
            ?>
            <form method="post" class="kb-notice"><?= kbVersionFields($item, 'publish').kbHidden('label', $type) ?>
            <p><strong><?= KB_TYPES[$type] ?></strong> · <?= $item['groups'] === ['all'] ? 'Celý článek včetně příloh uvidí všichni trenéři.' :
                'Celý článek uvidí '.kbH(implode(', ', array_intersect_key(KB_GROUPS, array_flip($item['groups'])))).'. Ostatní uvidí označení, název a osnovu.' ?></p>
            <?php if (!empty($current['method']) && !$type): ?><p>Nová verze ztratí označení Klubová metodika.</p><?php endif; ?>
            <label><input required name="confirmed" value="1" type="checkbox"> Potvrzuji publikum, obsah a právo použít přílohy.</label>
            <button class="btn btn-primary">Vydat článek</button></form>
        <?php } catch (DomainException $e) {
            echo '<p class="kb-notice">'.kbH($e->getMessage()).'</p>';
        } ?>
        <details><summary>Zahodit koncept</summary><form method="post"><?= kbVersionFields($item, 'discard') ?>
        <label><input type="checkbox" name="confirmed" required> Trvale odstranit tuto rozpracovanou verzi</label> <button class="btn btn-danger">Zahodit</button></form></details>
    <?php elseif (!$draft && kbCanManage($item, $actor)): ?>
        <hr><?php kbCopyForm($item, $preview ? 'Obnovit jako nový koncept' : 'Upravit v novém konceptu'); ?>
        <?php if (!$preview && $actor['chief']):
            foreach (['promote' => 'Povýšit na klubovou metodiku','archive' => 'Stáhnout do archivu'] as $action => $title):
                if ($action === 'promote' && $type) {
                    continue;
                } ?>
            <details><summary><?= $title ?></summary><form method="post"><?= kbVersionFields($item, $action) ?>
            <label><input type="checkbox" name="confirmed" value="1" required> Potvrzuji změnu vydání</label>
            <button class="btn btn-outline-primary"><?= $title ?></button></form></details>
        <?php endforeach; endif; ?>
        <details><summary>Historie vydání</summary>
        <?php foreach (kbHistory($db, $actor, $item) as $old): ?>
            <p><?= kbBadge($old['method']) ?> <a href="?version=<?= $old['id'] ?>">v<?= $old['id'] ?> · <?= kbH($old['title']) ?></a>
            · <?= kbH($old['editor']) ?> · <?= date('j. n. Y H:i', $old['modified']) ?></p>
        <?php endforeach; ?></details>
    <?php endif; ?>
    <?php if (!$preview && kbFlag('KIS_LIBRARY_STATS') && (int)$actor['id'] !== $item['author']): ?>
        <form id="kb-measure" hidden data-clock="<?= (int)kbFlag('KIS_LIBRARY_TIME') ?>"><?= kbVersionFields($item, 'visit') ?></form>
    <?php endif; ?></article>
    <?php
}
