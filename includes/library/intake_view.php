<?php

declare(strict_types=1);

require_once __DIR__.'/intake.php';

function kbPasteForm(string $source, ?array $preview, string $error): void
{
    ?>
    <div class="kb-layout">
    <section class="kb-box">
    <?php if ($preview): ?>
        <div class="kb-eyebrow">Náhled před uložením</div>
        <h2><?= kbH($preview['title']) ?></h2>
        <p><?= kbH($preview['intro']) ?></p>
        <p class="kb-muted"><?= kbH(kbMeta($preview)) ?></p>
        <div class="kb-row"><?php foreach ($preview['tags'] as $tag): ?>
            <span class="kb-kind"><?= kbH($tag) ?></span>
        <?php endforeach; ?></div>
        <?php if (!$preview['outline']): ?>
            <p class="kb-notice">Chybí nadpis kapitoly. Před vydáním ho doplňte v editoru.</p>
        <?php else: ?>
            <details><summary>Osnova (<?= count($preview['outline']) ?>)</summary><?php kbOutline($preview); ?></details>
        <?php endif; ?>
        <?php if ($missing = kbMissingPictures($preview['body'])): ?>
            <p class="kb-notice">K doplnění v editoru zbývá <?= count($missing) ?> obrázků. Po uložení vyberte původní DOCX nebo jednotlivé soubory.</p>
        <?php endif; ?>
        <div class="kb-text"><?= $preview['body'] ?></div>
        <hr>
        <p>Vznikne soukromý koncept bez publika. Otevře se v editoru.</p>
        <form method="post" action="?tab=import" class="kb-row">
            <?= csrf_field().kbHidden('action', 'import_save').kbHidden('block', $source) ?>
            <button type="submit" class="btn btn-primary">Uložit koncept</button>
            <button type="submit" class="btn btn-outline-primary" name="back" value="1">Opravit text</button>
        </form>
    <?php else: ?>
        <div class="kb-eyebrow">Nový soukromý koncept</div>
        <h2>Vložit text</h2>
        <p>Zkopírujte celý blok od <strong>KIS 1</strong> po konec článku. Po vložení zkontrolujete náhled.</p>
        <?php if ($error !== ''): ?><p class="alert alert-danger" role="alert"><?= kbH($error) ?></p><?php endif; ?>
        <form method="post" action="?tab=import">
            <?= csrf_field().kbHidden('action', 'import_preview') ?>
            <label class="kb-label">Připravený text
            <textarea name="block" rows="10" required spellcheck="false" autocomplete="off"
                placeholder="KIS 1&#10;Název: …&#10;---&#10;## První kapitola"><?= kbH($source) ?></textarea></label>
            <div class="kb-row"><button type="submit" class="btn btn-primary">Zobrazit náhled</button>
            <a href="?">Zrušit</a></div>
        </form>
    <?php endif; ?>
    </section>
    <aside class="kb-box">
        <h2>Příprava textu</h2>
        <p class="kb-muted">Pokyn použijte pro převod hotového článku do formátu KIS 1.</p>
        <button type="button" class="btn btn-outline-primary" id="kb-copy">Kopírovat pokyn</button>
        <span role="status" id="kb-copy-status"></span>
        <details><summary>Pokyn a vzor KIS 1</summary>
        <textarea id="kb-prompt" rows="10" class="form-control" readonly aria-label="Pokyn a vzor KIS 1"><?= kbH(kbInputPrompt()) ?></textarea>
        </details>
        <hr>
        <p>Po uložení můžete v editoru změnit zařazení, přidat soubory a zvolit publikum.</p>
        <a href="?tab=drafts">Otevřít koncepty</a>
    </aside>
    <script nonce="<?= kbH(app_csp_nonce()) ?>">
    (() => {
        const input = document.getElementById('kb-prompt');
        const status = document.getElementById('kb-copy-status');
        document.getElementById('kb-copy').addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(input.value);
                status.textContent = 'Pokyn zkopírován.';
            } catch {
                input.closest('details').open = true;
                input.select();
                status.textContent = 'Zkopírujte označený text ručně.';
            }
        });
    })();
    </script>
    </div>
    <?php
}
