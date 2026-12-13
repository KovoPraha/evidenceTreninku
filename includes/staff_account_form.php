<?php

declare(strict_types=1);

function staffRenderAccountForm(?array $selected = null, int|false $selectedId = false): void
{
    $actorIsSuperadmin = staffIsSuperadmin();
    $roleLabels = staffAccountRoles();
    $positionLabels = array_map(static fn (array $definition): string => $definition['label'], staffPositionDefinitions());
    $esc = static fn (mixed $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
  <section class="card shadow-sm" id="trener-form">
    <h2 class="h5 card-header"><?= $selected ? 'Upravit pracovní účet' : 'Přidat pracovní účet' ?></h2>
    <?php if ($selectedId !== false && $selected === null): ?>
      <p class="card-body mb-0">Vybraný účet není k dispozici k úpravě.</p>
    <?php else: ?>
      <form data-labels="<?= $esc(json_encode($positionLabels, JSON_THROW_ON_ERROR)) ?>"
            data-current="<?= $esc(implode(',', ($selected['level'] ?? '') === 'superadmin' ? staffPositionCodes() : ($selected['positions'] ?? []))) ?>"
            method="post" action="sprava_treneru.php"  class="card-body row g-3">
        <?= csrf_field() ?>
        <input type="hidden" name="akce" value="save">
        <input type="hidden" name="id" value="<?= (int)($selected['id'] ?? 0) ?>">
        <input type="hidden" name="revision" value="<?= (int)($selected['session_version'] ?? 0) ?>">

        <div class="col-md-4">
          <label for="trener-jmeno" class="form-label">Jméno</label>
          <input type="text" name="jmeno" id="trener-jmeno" class="form-control" maxlength="100"
                 value="<?= $esc($selected['jmeno'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
          <label for="trener-email" class="form-label">E-mail</label>
          <input type="email" name="email" id="trener-email" class="form-control"
                 value="<?= $esc($selected['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-4">
          <label for="trener-heslo" class="form-label">Heslo</label>
          <input type="password" name="heslo" id="trener-heslo" class="form-control" autocomplete="new-password"
                 minlength="12" maxlength="200" <?= $selected ? '' : 'required' ?> aria-describedby="heslo-hint">
          <div class="form-text" id="heslo-hint">
            <?= $selected ? 'Prázdné pole ponechá dosavadní heslo.' : 'Povinné pro nový účet.' ?>
            Zadejte alespoň 12 znaků a nejvýše 72 bajtů.
          </div>
        </div>
        <div class="col-md-4">
          <label for="trener-role" class="form-label">Role</label>
          <?php if ($actorIsSuperadmin): ?>
            <select name="role" id="trener-role" class="form-select">
              <?php foreach ($roleLabels as $code => $label): ?>
                <option data-grants="<?= $esc(implode(',', $code === 'superadmin' ? staffPositionCodes() : staffAccountRolePositions($code))) ?>"
                        value="<?= $esc($code) ?>"  <?= ($selected['level'] ?? 'trener') === $code ? 'selected' : '' ?>><?= $esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <input type="hidden" name="role" value="<?= $esc($selected['level'] ?? 'trener') ?>">
            <input id="trener-role" class="form-control" value="<?= $esc($roleLabels[$selected['level'] ?? 'trener']) ?>" readonly>
          <?php endif; ?>
        </div>
        <div class="col-md-8">
          <label for="account-reason" class="form-label">Důvod změny</label>
          <input type="text" name="reason" id="account-reason" class="form-control" minlength="5" maxlength="1000" required>
        </div>
        <?php if ($actorIsSuperadmin): ?>
          <div class="col-12">
            <details <?= $selected ? 'open' : '' ?>>
              <summary>Pracovní pozice při založení účtu nebo změně role</summary>
              <ul class="mb-2 mt-2">
                <?php foreach ($roleLabels as $code => $label): ?>
                  <li><strong><?= $esc($label) ?></strong> · <?= $code === 'superadmin'
                    ? 'Všechny pozice. Dosavadní jednotlivá přiřazení zůstávají.'
                    : $esc(implode(', ', array_intersect_key($positionLabels, array_flip(staffAccountRolePositions($code))))) ?></li>
                <?php endforeach; ?>
              </ul>
              <?php if (!empty($selected['positions'])): ?>
                <fieldset>
                  <legend class="fs-6">Které stávající pozice ponechat navíc při změně na Trenéra, Správce nebo Administrátora</legend>
                  <?php foreach ($selected['positions'] as $code): ?>
                    <label class="form-check">
                      <input class="form-check-input" type="checkbox" name="retain_positions[]" value="<?= $esc($code) ?>">
                      <span class="form-check-label"><?= $esc($positionLabels[$code] ?? $code) ?></span>
                    </label>
                  <?php endforeach; ?>
                </fieldset>
              <?php endif; ?>
            </details>
          </div>
        <?php endif; ?>
        <div class="col-12">
          <label class="form-check">
            <input class="form-check-input" type="checkbox" name="confirmed" value="1" required>
            <span class="form-check-label">Potvrzuji uložení pracovního účtu a zvolené změny přístupu</span>
          </label>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn btn-success">
            <?= $selected ? 'Uložit údaje účtu a změnu role' : 'Vytvořit pracovní účet' ?>
          </button>
          <?php if ($selected): ?><a href="sprava_pracovnich_pozic.php?trainer_id=<?= (int)$selected['id'] ?>#uprava-pristupu" class="btn btn-outline-secondary">Zavřít úpravu</a><?php endif; ?>
        </div>
      </form>
    <?php endif; ?>
  </section>
<?php
}
