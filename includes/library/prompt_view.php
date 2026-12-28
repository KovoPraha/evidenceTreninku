<?php

declare(strict_types=1);

function kbPromptControl(string $prompt, string $label): void
{
    ?>
    <div class="kb-row">
        <button type="button" class="btn btn-outline-primary" id="kb-copy">Kopírovat pokyn</button>
        <span role="status" id="kb-copy-status"></span>
    </div>
    <details><summary><?= kbH($label) ?></summary>
    <textarea id="kb-prompt" rows="10" class="form-control" readonly aria-label="<?= kbH($label) ?>"><?= kbH($prompt) ?></textarea>
    </details>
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
                input.focus();
                input.select();
                input.setSelectionRange(0, input.value.length);
                status.textContent = 'Zkopírujte označený text ručně.';
            }
        });
    })();
    </script>
    <?php
}
