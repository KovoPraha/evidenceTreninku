<?php
/** @var array{id:mixed,identifier:mixed,session_version:mixed} $manualAccessTarget */
$manualAccessId = (int)$manualAccessTarget['id'];
?>
<form method="post" class="vstack gap-2 mt-2">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="manual_access">
    <input type="hidden" name="manual_id" value="<?= $manualAccessId ?>">
    <input type="hidden" name="identifier" value="<?= htmlspecialchars((string)$manualAccessTarget['identifier'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <input type="hidden" name="version" value="<?= (int)$manualAccessTarget['session_version'] ?>">
    <div>
        <label for="manual-password-<?= $manualAccessId ?>" class="form-label">Dočasné heslo na 24 hodin</label>
        <input id="manual-password-<?= $manualAccessId ?>" class="form-control" type="password" name="password"
               autocomplete="new-password" minlength="12" maxlength="72" required>
    </div>
    <div>
        <label for="manual-reason-<?= $manualAccessId ?>" class="form-label">Důvod a způsob ověření</label>
        <input id="manual-reason-<?= $manualAccessId ?>" class="form-control" name="reason"
               minlength="10" maxlength="1000" required>
    </div>
    <label class="form-check">
        <input class="form-check-input" type="checkbox" name="manual_confirmed" value="1" required>
        <span class="form-check-label"><?= $manualAccessConfirmation ?></span>
    </label>
    <div><button class="btn btn-outline-primary" type="submit">Aktivovat a nastavit dočasné heslo</button></div>
</form>
