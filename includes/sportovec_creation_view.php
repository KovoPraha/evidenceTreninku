<?php

declare(strict_types=1);

function sportovecCreationRender(
    int $createdPersonId,
    array $createInput,
    string $createError,
    string $createNotice,
    ?array $createPreview,
    string $createReviewCode
): void {
    $hasExactMatch = ($createPreview['level'] ?? null) === PERSON_MATCH_EXACT;
    ?>
<section class="card section-card mb-4" id="create-card" aria-labelledby="create-person-title">
    <h2 class="card-header bg-success text-white fs-6 mb-0" id="create-person-title">
        <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i>Přidat osobu
    </h2>
    <div class="card-body">
        <?php if ($createdPersonId > 0): ?>
            <div class="alert alert-success" role="status">
                Osoba byla založena ve stavu „čekající“.
                <a class="alert-link" href="sprava_sportovcu.php?edit_id=<?= $createdPersonId ?>#edit-card">Otevřít údaje osoby</a>
            </div>
        <?php endif; ?>
        <?php if ($createError !== ''): ?><div class="alert alert-warning" role="alert"><?= h($createError) ?></div><?php endif; ?>
        <?php if ($createNotice !== ''): ?><div class="alert alert-info" role="status"><?= h($createNotice) ?></div><?php endif; ?>

        <details class="border rounded p-3 mb-3">
            <summary class="fw-semibold">Vložit řádek z tabulky</summary>
            <form method="post" action="sprava_sportovcu.php#create-card" class="mt-3" autocomplete="off">
                <?= csrf_field() ?>
                <label for="create-person-row" class="form-label">Jeden řádek, šest sloupců oddělených tabulátory</label>
                <textarea id="create-person-row" class="form-control" rows="2" name="person_row" maxlength="4096"
                          spellcheck="false" aria-describedby="create-person-row-order" required></textarea>
                <p id="create-person-row-order" class="form-text mb-2">Jméno → příjmení → datum narození → rodné číslo → adresa → kontaktní e-mail</p>
                <button class="btn btn-outline-success btn-sm" name="akce" value="create_fill">Předvyplnit formulář</button>
            </form>
        </details>

        <?php if ($createPreview !== null && $createPreview['candidates'] !== []): ?>
            <div class="alert <?= $hasExactMatch ? 'alert-danger' : 'alert-warning' ?>">
                <p class="fw-semibold mb-2"><?= $hasExactMatch ? 'Nalezena přesná shoda' : 'Nalezeny podobné osoby' ?></p>
                <ul class="list-group mb-2">
                    <?php foreach ($createPreview['candidates'] as $candidate): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span>
                                <strong><?= h($candidate['jmeno'] . ' ' . $candidate['prijmeni']) ?></strong>
                                · nar. <?= h($candidate['narozeni'] ?? 'neuvedeno') ?>
                            </span>
                            <a class="btn btn-sm btn-outline-primary" href="sportovec_karta.php?sportovec_id=<?= (int)$candidate['id'] ?>">
                                Otevřít kartu osoby
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($hasExactMatch): ?>
                    <p class="small mb-0">Pokud jde o stejnou osobu, použijte její kartu. Založení jiné osoby vyžaduje důvod výjimky.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="sprava_sportovcu.php#create-card" class="row g-3" autocomplete="off" novalidate>
            <?= csrf_field() ?>
            <?php if ($createPreview !== null): ?>
                <input type="hidden" name="create_review_code" value="<?= h($createReviewCode) ?>">
            <?php endif; ?>
            <?php foreach (sportovecCreationFields() as $field => [$label, $limit]): ?>
                <?php
                $required = in_array($field, ['jmeno', 'prijmeni', 'narozeni'], true);
                $width = match ($field) {
                    'email', 'adresa_ulice', 'adresa_obec' => 'col-sm-6',
                    default => 'col-sm-6 col-lg-3',
                };
                $value = $createInput[$field] ?? '';
                ?>
                <div class="<?= $width ?>">
                    <label class="form-label" for="create-<?= $field ?>"><?= h($label) ?><?= $required ? ' *' : '' ?></label>
                    <input class="form-control" id="create-<?= $field ?>" name="<?= $field ?>" maxlength="<?= $limit ?>"
                           type="<?= $field === 'email' ? 'email' : 'text' ?>" value="<?= h(is_string($value) ? mb_substr($value, 0, $limit) : '') ?>"
                           <?= $required ? 'required' : '' ?> <?= $field === 'narozeni' ? 'placeholder="DD.MM.RRRR"' : '' ?>>
                </div>
            <?php endforeach; ?>
            <?php if ($hasExactMatch): ?>
                <div class="col-12">
                    <label class="form-label" for="create-override-reason">Důvod výjimky (alespoň 10 znaků)</label>
                    <textarea class="form-control" id="create-override-reason" name="override_reason" maxlength="1000" rows="2"></textarea>
                </div>
            <?php endif; ?>
            <div class="col-12 d-flex flex-wrap gap-2">
                <?php if ($createPreview !== null): ?>
                    <button class="btn <?= $hasExactMatch ? 'btn-danger' : 'btn-success' ?>" name="akce" value="create_confirm">
                        <?= $hasExactMatch ? 'Přesto založit jinou osobu' : 'Potvrdit založení osoby' ?>
                    </button>
                <?php endif; ?>
                <button class="btn <?= $createPreview === null ? 'btn-success' : 'btn-outline-secondary' ?>" name="akce" value="create">
                    <?= $createPreview === null ? 'Zkontrolovat údaje a shody' : 'Zkontrolovat údaje znovu' ?>
                </button>
            </div>
        </form>
    </div>
</section>
<?php
}
