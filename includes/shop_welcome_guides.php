<?php

declare(strict_types=1);

require_once __DIR__ . '/app_url.php';
require_once __DIR__ . '/shop_purchase_mode.php';

function shopGuidesReady(PDO $pdo): bool
{
    return shopPurchaseModeTableExists($pdo, 'shop_product_guides');
}

/** One row per purchased product and published guide, including later editorial updates. */
function shopGuidesRead(PDO $pdo, string $productsSql, array $params): array
{
    if (!shopGuidesReady($pdo)) {
        return [];
    }
    $query = $pdo->prepare("SELECT p.id AS product_id,p.name,g.id,g.title,g.body
        FROM shop_products p JOIN shop_product_guides link ON link.product_id=p.id
        JOIN shop_welcome_guides g ON g.id=link.guide_id
        WHERE g.published=1 AND p.id IN ($productsSql) ORDER BY p.name,p.id,g.title,g.id");
    $query->execute($params);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function shopGuidesOrderProductsSql(): string
{
    return "SELECT i.product_id FROM shop_orders o JOIN shop_order_items i ON i.order_id=o.id
        WHERE o.payment_status='paid' AND o.status IN ('processing','ready','completed')";
}

/** Caller has resolved this exact order through account ownership, guest token, or payment processing. */
function shopGuidesForOrder(PDO $pdo, int $orderId): array
{
    return shopGuidesRead($pdo, shopGuidesOrderProductsSql() . ' AND o.id=?', [$orderId]);
}

function shopGuidesMemberProductsSql(): string
{
    return "SELECT v.product_id FROM monthly_memberships m JOIN monthly_membership_tariffs t ON t.id=m.tariff_id
        JOIN shop_variants v ON v.id=t.variant_id JOIN monthly_membership_periods mp ON mp.membership_id=m.id
        JOIN club_member_charges c ON c.id=mp.charge_id WHERE c.status='paid'";
}

function shopGuidesFirstPaidMembership(PDO $pdo, int $chargeId): bool
{
    $products = shopGuidesMemberProductsSql() . " AND c.id=? AND NOT EXISTS (
        SELECT 1 FROM monthly_membership_periods prev JOIN club_member_charges paid ON paid.id=prev.charge_id
        WHERE prev.membership_id=m.id AND prev.charge_id<>c.id AND paid.status='paid')";
    return shopGuidesRead($pdo, $products, [$chargeId]) !== [];
}

function shopGuidesForAccount(PDO $pdo, int $accountId): array
{
    $people = "SELECT r.sportovec_id FROM account_person_roles r JOIN verejni_uzivatele a ON a.id=r.account_id
        WHERE a.id=? AND a.aktivni=1 AND a.email_overeno=1 AND r.status='approved' AND r.relation_role IN ('guardian','self')
        AND r.valid_from<=CURRENT_TIMESTAMP AND (r.valid_to IS NULL OR r.valid_to>CURRENT_TIMESTAMP)";
    $sql = shopGuidesOrderProductsSql() . " AND (o.account_id=? OR i.beneficiary_sportovec_id IN ($people))
        UNION " . shopGuidesMemberProductsSql() . " AND m.sportovec_id IN ($people)";
    return shopGuidesRead($pdo, $sql, [$accountId, $accountId, $accountId]);
}

/** The sports account's person is resolved by childAccessOverview on every request. */
function shopGuidesForAthlete(PDO $pdo, int $personId): array
{
    $sql = shopGuidesOrderProductsSql() . ' AND i.beneficiary_sportovec_id=? UNION '
        . shopGuidesMemberProductsSql() . ' AND m.sportovec_id=?';
    return shopGuidesRead($pdo, $sql, [$personId, $personId]);
}

function shopGuidesEmailBody(array $guides, bool $guest = false): string
{
    if (!$guides) {
        return '';
    }
    $text = "Pokyny k vašemu nákupu";
    $productsByGuide = [];
    foreach ($guides as $guide) {
        $productsByGuide[$guide['id']][] = $guide['name'];
    }
    foreach (array_column($guides, null, 'id') as $guide) {
        $section = "\n\n" . $guide['title'] . ' · ' . implode(', ', $productsByGuide[$guide['id']]) . "\n" . $guide['body'];
        if (mb_strlen($text . $section) > 8000) {
            break;
        }
        $text .= $section;
    }
    return $text . ($guest ? "\n\nVšechny aktuální pokyny najdete v detailu objednávky přes odkaz z původního e-mailu."
        : "\n\nK pokynům se vrátíte přes Můj účet → První návštěva.\n"
            . appUrl('booking/prihlaseni.php?redirect=' . rawurlencode('moje_programy.php#prvni-navsteva')));
}

function shopGuidesRender(array $guides): void
{
    if (!$guides) {
        return;
    }
    $escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <section class="card card-body mb-3">
        <h2 class="h5">Pokyny k vašim nákupům</h2>
        <?php foreach ($guides as $guide): ?>
            <article class="border-top py-2">
                <h3 class="h6 mb-1"><?= $escape($guide['title']) ?></h3>
                <p class="small text-muted mb-1"><?= $escape($guide['name']) ?></p>
                <div class="text-break"><?= nl2br($escape($guide['body'])) ?></div>
            </article>
        <?php endforeach; ?>
    </section>
    <?php
}
