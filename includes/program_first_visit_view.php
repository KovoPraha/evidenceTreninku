<?php

declare(strict_types=1);

require_once __DIR__ . '/shop_welcome_guides.php';

function firstVisitH(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function firstVisitDetails(array $row, ?array $plan): void
{
    ?>
    <p class="mb-1"><strong><?= $plan ? firstVisitH(firstVisitPlanLabel($plan)) : 'Klub upřesní první termín.' ?></strong></p>
    <?php if (!$plan): ?>
        <p class="small">Registrář ověří zařazení a doplní termín sem. Přihlášku znovu nepodávejte.</p>
    <?php endif; ?>
    <dl class="mb-1">
    <?php foreach (['visit_meeting' => 'Místo srazu', 'visit_equipment' => 'Co s sebou', 'visit_contact' => 'Kontakt na skupinu'] as $key => $label): ?>
        <dt><?= firstVisitH($label) ?></dt><dd class="text-break"><?= firstVisitH(trim((string) $row[$key]) ?: 'Klub doplní.') ?></dd>
    <?php endforeach; ?>
    </dl>
    <?php
}

function firstVisitFamilySection(PDO $pdo, int $accountId): void
{
    $guides = shopGuidesForAccount($pdo, $accountId);
    $rows = firstVisitFamilyRows($pdo, $accountId);
    $candidates = firstVisitCandidateMap($pdo, $rows);
    ?>
    <section class="card mb-4" id="prvni-navsteva"><div class="card-body">
        <h2 class="h5">První návštěva</h2>
        <p>Vítejte v KOVO Praha! Tady najdete pokyny ke svým nákupům a prvnímu tréninku.
            K pokynům se můžete vrátit i po něm přes <strong>Můj účet → První návštěva</strong>.</p>
        <?php shopGuidesRender($guides); ?>
        <details<?= $rows || !$guides ? ' open' : '' ?>><summary class="fw-semibold">Jak se připravit na první trénink</summary>
        <ol class="mt-2">
            <li><strong>Před odchodem</strong> si u svého kroužku zkontrolujte den, čas a místo srazu.
                Podle seznamu „Co s sebou“ si připravte výbavu. Každá skupina může potřebovat něco jiného.</li>
            <li><strong>Na místě</strong> vyhledejte na domluveném srazu trenéra a řekněte mu, že přicházíte poprvé.
                Ukáže vám, kde se skupina připravuje a jak bude trénink probíhat.</li>
            <li><strong>Když se potřebujete na něco zeptat</strong> nebo místo srazu nemůžete najít,
                použijte kontakt u svého kroužku. Další tréninky najdete ve <a href="sportovni_prehled.php">sportovním přehledu</a>.</li>
        </ol></details>
        <?php if (!$rows && !$guides): ?>
            <p class="mb-0">Pro tento účet teď nejsou k dispozici pokyny ke konkrétnímu kroužku.
                Pokud jste právě podali přihlášku, její stav najdete níže v části Přihlášky a objednaná období.</p>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <article class="border-top py-2">
                <h3 class="h6"><?= firstVisitH($row['jmeno'] . ' ' . $row['prijmeni'] . ' · ' . $row['program_name'] . ' / ' . $row['offer_name']) ?></h3>
                <?php firstVisitDetails($row, firstVisitSelectedPlan($row, $candidates[$row['id']] ?? [])); ?>
            </article>
        <?php endforeach; ?>
    </div></section>
    <?php
}
