<?php

declare(strict_types=1);

require_once __DIR__.'/views.php';

function kbEditor(array $actor, ?array $v, array $catalog, array $series = []): void
{
    $v ??= kbPayload([], [], 0) + ['revision' => 1,'id' => 0,'article' => 0];
    $groups = $actor['chief'] ? KB_GROUPS : array_intersect_key(KB_GROUPS, array_flip($actor['groups']));
    $others = $tags = [];
    foreach ($catalog as $id => $item) {
        if ($id !== $v['article']) {
            $others[$id] = (!empty($item['locked']) ? '🔒 ' : '').KB_TYPES[$item['method']].' · '.$item['title'];
        }
        foreach ($item['tags'] ?? [] as $tag) {
            $tags[$tag] = $tag;
        }
    }
    ?>
    <form method="post" id="kb-editor" <?= $series ? 'action="coach_library.php?tab=series"' : '' ?> enctype="multipart/form-data">
    <?= $series ? ksFields($series, 'save', $v['chapter']) : csrf_field().kbHidden('action', 'save').kbHidden('version', $v['id']).kbHidden('revision', $v['revision']) ?>
    <input type="hidden" name="body" id="kb-body">
    <div class="kb-row kb-between kb-box kb-sticky">
        <div><strong><?= $series ? 'Soukromý pracovní text' : 'Koncept' ?></strong><?= $series ? '' : ' · vidíte vy a šéfredaktor' ?>
        <div role="status" id="kb-status"><?= $v['id'] ? 'Uloženo '.date('j. n. H:i', $v['modified']) : 'Nový článek' ?></div></div>
        <div class="kb-row"><button type="submit" class="btn btn-outline-primary" disabled><?= $series ? 'Uložit rozpracované' : 'Uložit koncept' ?></button>
        <button type="submit" class="btn btn-primary" name="preview" value="1" disabled><?= $series ? 'Soukromý náhled' : 'Náhled a vydání' ?></button></div>
    </div>
    <noscript>Editor vyžaduje zapnutý JavaScript.</noscript>
    <div class="kb-layout"><section class="kb-box">
    <label class="kb-label">Název<input name="title" value="<?= kbH($v['title']) ?>" maxlength="180" placeholder="Například Semafor na kolech"></label>
    <label class="kb-label">Krátký úvod<textarea name="intro" rows="2" maxlength="700"><?= kbH($v['intro']) ?></textarea></label>
    <div class="kb-row kb-between"><h2>Text článku</h2>
    <select id="kb-template" aria-label="Vložit osnovu"><option value="">Přidat šablonu</option><option value="game">Hra pro děti</option>
    <option value="lesson">Tréninková jednotka</option><option value="drill">Cvičení</option></select></div>
    <section class="kb-notice" id="kb-pictures">
        <strong>Obrázky do textu</strong>
        <p id="kb-picture-info" aria-live="polite"></p>
        <label class="kb-label">Vybrat obrázky nebo dokument Word
            <input id="kb-picture-input" type="file" multiple accept=".docx,.png,.jpg,.jpeg,.webp">
        </label>
        <p class="kb-muted">Z DOCX se při uložení převezmou jen vložené obrázky podle pořadí v dokumentu. Soubor Word se k článku nepřiloží.
        Na jednotlivá místa použijte samostatné odstavce [OBRÁZEK 1], [OBRÁZEK 2] a další. Nejvýše 12 příloh, 10 MiB na soubor, celkem 30 MiB.</p>
        <div id="kb-picture-list"></div>
        <button id="kb-picture-clear" type="button" class="btn btn-outline-primary" hidden>Zrušit výběr obrázků</button>
    </section>
    <div id="kb-toolbar" role="toolbar" aria-label="Formátovat text">
    <?php foreach (['p' => 'Odstavec','h2' => 'Kapitola H2','h3' => 'Podnadpis H3','bold' => 'Tučně','italic' => 'Kurzíva',
        'insertUnorderedList' => '• Seznam','insertOrderedList' => '1. Seznam','link' => 'Odkaz','unlink' => 'Zrušit odkaz',
        'removeFormat' => 'Bez formátu','undo' => 'Zpět','redo' => 'Znovu'] as $key => $name): ?>
        <button type="button" data-command="<?= $key ?>"><?= $name ?></button>
    <?php endforeach; ?>
    </div>
    <div class="kb-text" id="kb-text" role="textbox" aria-multiline="true" aria-label="Text článku" contenteditable="true"><?= $v['body'] ?: '<p><br></p>' ?></div>
    <p class="kb-muted">Pro osnovu označte název kapitoly a zvolte H2 nebo H3. <?= $series ? 'Osnova je soukromá.' : 'Nadpisy uvidí i trenéři bez přístupu.' ?></p>
    <h2>Odkazy na články</h2>
    <div class="kb-row"><input type="search" id="kb-find" placeholder="Najít podle názvu" aria-label="Najít článek">
    <select id="kb-target" aria-label="Vydaný článek"><option value="">Vyberte článek</option><?php kbOptionList($others, ''); ?></select></div>
    <div class="kb-row"><button class="btn btn-outline-primary" type="button" id="kb-link">Vložit do textu</button>
    <button class="btn btn-outline-primary" type="button" id="kb-add">Přidat do doporučení</button></div>
    <ol id="kb-related"><?php foreach ($v['related'] as $target): ?>
        <li><?= kbHidden('related[]', $target).kbH($others[$target] ?? 'Nedostupný článek') ?></li>
    <?php endforeach; ?></ol>
    <h2>Obrázky a přílohy</h2>
    <p>JPG, PNG, WebP, PDF, DOC, DOCX, XLS a XLSX bez maker. Nejvýše 12 souborů po 10 MiB a 30 MiB dohromady.</p>
    <input type="file" name="uploads[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx" aria-label="Nahrát soubory">
    <p class="kb-muted">Zde přiložíte samotné soubory. Pro obrázky na místo značek použijte výběr nad textem článku.</p>
    <?php $order = 0;
    foreach ($v['files'] as $key => $file): $fileUrl = kbH(kbFileUrl($v['id'], $key)); ?>
        <div class="kb-file kb-box">
        <a href="<?= $fileUrl ?>" target="_blank" rel="noopener"><?= kbH($file['title']) ?> · <?= kbH($file['ext']) ?></a>
        <label class="kb-label">Název / popisek<input maxlength="160" name="titleFile[<?= $key ?>]" value="<?= kbH($file['title']) ?>"></label>
        <?php if ($file['ext'] === 'jpg'): ?>
        <img src="<?= $fileUrl ?>" alt="<?= kbH($file['alt']) ?>">
        <label class="kb-label">Alternativní text<input maxlength="160" name="altFile[<?= $key ?>]" value="<?= kbH($file['alt']) ?>"></label>
        <button type="button" class="btn btn-outline-primary" data-photo="<?= $key ?>">Vložit obrázek</button>
        <?php endif; ?>
        <label>Pořadí <input type="number" min="1" max="99" name="order[<?= $key ?>]" value="<?= ++$order ?>"></label>
        <label><input type="checkbox" name="remove[<?= $key ?>]"> Odebrat i z textu</label>
        </div>
    <?php endforeach; ?>
    </section>
    <aside><div class="kb-box"><?= $series ? 'Zamýšlené zařazení' : kbBadge((int)$actor['chief']) ?>
    <fieldset><legend><?= $series ? 'Budoucí publikum' : 'Kdo může číst celý článek' ?></legend><?php kbChecks('groups', $groups, $v['groups'], !$actor['chief']); ?></fieldset>
    <?php if (array_diff($v['groups'], array_keys($groups))): ?><p class="kb-notice">Původní skupina už není dostupná. Zkontrolujte publikum.</p><?php endif; ?>
    <?php if (!$series): ?><p class="kb-muted">O rozšíření přístupu požádejte šéfredaktora.</p><?php endif; ?>
    <fieldset><legend>Disciplíny</legend><?php kbChecks('sports', KB_SPORTS, $v['sports']); ?></fieldset>
    <fieldset><legend>Věkové kategorie</legend><?php kbChecks('ages', KB_AGES, $v['ages']); ?></fieldset>
    <label class="kb-label">Forma<select name="form"><option value="">Neurčeno</option><?php kbOptionList(KB_FORMS, $v['form']); ?></select></label>
    <label class="kb-label">Štítky<input id="kb-tag" list="kb-tags" placeholder="Štítek potvrďte Enterem"></label>
    <datalist id="kb-tags"><?php kbOptionList($tags, ''); ?></datalist>
    <input type="hidden" id="kb-tags-value" name="tags" value="<?= kbH(implode(', ', $v['tags'])) ?>">
    <div id="kb-pills" class="kb-row"></div>
    <button type="button" class="btn btn-sm btn-outline-secondary" id="kb-suggest">Navrhnout štítky</button>
    </div><div class="kb-box"><h2>Osnova</h2><ol id="kb-outline"></ol></div></aside></div>
    </form>
    <?php
}
