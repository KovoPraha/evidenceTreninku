<?php

declare(strict_types=1);

require __DIR__.'/FamilyBrowserSandbox.php';
require_once $root.'/includes/club_program_external_payment.php';

function familyProgramFixtureRows(PDO $pdo, string $sql, array $params): array
{
    $query = $pdo->prepare($sql);
    $query->execute($params);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

$action = $argv[1] ?? '';
if ($action === '--snapshot' || $action === '--revoke') {
    $run = (string)($argv[2] ?? '');
    if (!preg_match('/^PROG[0-9a-f]{12}$/D', $run)) {
        throw new RuntimeException('An owned fixture identifier is required.');
    }
    $context = familyProgramFixtureRows(
        $pdo,
        "SELECT o.id AS offer, o.created_by_trainer_id AS actor, e.sportovec_id AS person FROM club_program_offers o "
        . "JOIN club_program_enrollments e ON e.offer_id=o.id AND e.source_order_item_id IS NULL "
        . "JOIN sportovci s ON s.id=e.sportovec_id AND s.prijmeni=? AND s.jmeno='Dan' "
        . "JOIN treneri t ON t.id=o.created_by_trainer_id AND t.jmeno=? WHERE o.code=?",
        [$run, $run, $run]
    );
    if (count($context) !== 1) {
        throw new RuntimeException('The expected synthetic external enrollment is missing.');
    }
    $row = $context[0];
    $offer = (int)$row['offer'];
    if ($action === '--revoke') {
        clubExternalPaymentSave($pdo, (int)$row['actor'], $offer, (int)$row['person'], 'revoke', '', '', '', 'LOCALHOST UAT');
        exit;
    }
    $tables = [
        'orders' => 'SELECT o.* FROM shop_orders o JOIN shop_order_items i ON i.order_id=o.id WHERE i.club_program_offer_id=? ORDER BY o.id',
        'items' => 'SELECT * FROM shop_order_items WHERE club_program_offer_id=? ORDER BY id',
        'payments' => "SELECT p.* FROM payments p JOIN shop_order_items i ON i.order_id=p.payable_id "
            . "WHERE p.payable_type='shop_order' AND i.club_program_offer_id=? ORDER BY p.id",
        'enrollments' => 'SELECT * FROM club_program_enrollments WHERE offer_id=? ORDER BY id',
        'events' => 'SELECT * FROM club_program_enrollment_events WHERE offer_id=? ORDER BY id',
        'rosters' => 'SELECT r.* FROM club_roster_members r JOIN club_program_enrollments e ON e.sportovec_id=r.sportovec_id '
            . 'WHERE e.offer_id=? ORDER BY r.id',
    ];
    $snapshot = [];
    foreach ($tables as $table => $sql) {
        $snapshot[$table] = familyProgramFixtureRows($pdo, $sql, [$offer]);
    }
    echo hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR));
    exit;
}
if ($action !== '--seed' || (function_exists('stream_isatty') && stream_isatty(STDOUT))) {
    throw new RuntimeException('Use the launcher to consume the fixture through a private pipe.');
}

$run = 'PROG'.bin2hex(random_bytes(6));
$from = date('Y-m-d', strtotime('-6 days'));
$to = date('Y-m-d', strtotime('+39 days'));
$actor = familyBrowserInsert($pdo, 'treneri', ['jmeno' => $run, 'email' => $run.'-staff@example.invalid',
    'heslo' => password_hash(bin2hex(random_bytes(20)), PASSWORD_DEFAULT), 'role' => 'admin', 'aktivni' => 1, 'session_version' => 1]);
familyBrowserInsert($pdo, 'staff_user_positions', ['trainer_id' => $actor, 'position_code' => 'finance_manager','is_default' => 1]);
$season = familyBrowserInsert($pdo, 'club_seasons', ['code' => $run, 'name' => $run, 'starts_on' => $from, 'ends_on' => $to,
    'status' => 'active', 'created_by_trainer_id' => $actor]);
$teams = [];
foreach (['Nábor', 'Skupina na dráze'] as $index => $name) {
    $teams[] = familyBrowserInsert($pdo, 'club_teams', ['season_id' => $season, 'code' => $run.$index, 'name' => $name,
        'discipline' => 'cyklistika', 'age_label' => 'TEST', 'status' => 'active', 'created_by_trainer_id' => $actor]);
}
$program = familyBrowserInsert($pdo, 'club_programs', ['code' => $run, 'name' => 'Zkušební cyklistika', 'created_by_trainer_id' => $actor]);
foreach ($teams as $team) {
    familyBrowserInsert($pdo, 'club_program_physical_teams', ['program_id' => $program, 'team_id' => $team]);
}
$product = familyBrowserInsert($pdo, 'shop_products', ['external_product_key' => $run, 'name' => $run, 'offer_type' => 'program',
    'catalog_status' => 'active']);
$variant = familyBrowserInsert($pdo, 'shop_variants', ['product_id' => $product, 'sku' => $run, 'attributes_json' => '{}',
    'price_mode' => 'fixed', 'amount_minor' => 10000, 'currency' => 'CZK', 'unit_code' => 'person', 'catalog_status' => 'active']);
$offer = familyBrowserInsert($pdo, 'club_program_offers', ['program_id' => $program, 'season_id' => $season, 'team_id' => $teams[0],
    'product_id' => $product, 'variant_id' => $variant, 'code' => $run, 'name' => 'Zimní kroužek', 'starts_on' => $from,
    'ends_on' => $to, 'status' => 'active', 'created_by_trainer_id' => $actor]);

$accounts = familyBrowserAccounts($pdo, $run, ['owner','delegate','externalOnly','foreign']);
$owner = $accounts['owner']['account'];
$codes = [];
foreach (['Vanda','Dan'] as $name) {
    $external = $name === 'Dan';
    $person = familyBrowserInsert($pdo, 'sportovci', ['jmeno' => $name, 'prijmeni' => $run, 'narozeni' => '2017-01-02',
        'stav_clenstvi' => 'aktivni', 'hash' => bin2hex(random_bytes(32)), 'uci' => 0, 'email' => '']);
    $guardians = $external ? ['owner','delegate','externalOnly'] : ['owner','delegate'];
    foreach ($guardians as $role) {
        familyBrowserInsert($pdo, 'account_person_roles', ['account_id' => $accounts[$role]['account'], 'sportovec_id' => $person,
            'relation_role' => 'guardian', 'status' => 'approved', 'valid_from' => $from, 'created_by_trainer_id' => $actor,
            'approved_by_trainer_id' => $actor, 'decision_note' => 'LOCALHOST NEPLATIT']);
    }
    // The second order deliberately overlaps the family's independently documented external enrollment.
    $cart = familyBrowserInsert($pdo, 'shop_carts', ['cart_key' => bin2hex(random_bytes(16)), 'account_id' => $owner, 'status' => 'converted']);
    $codes[$name] = strtoupper(bin2hex(random_bytes(6)));
    $order = familyBrowserInsert($pdo, 'shop_orders', ['public_code' => $codes[$name], 'account_id' => $owner, 'source_cart_id' => $cart,
        'idempotency_key_hash' => bin2hex(random_bytes(32)), 'status' => 'processing', 'payment_status' => 'paid', 'fulfillment_method' => 'pickup',
        'customer_name_snapshot' => 'LOCALHOST', 'customer_email_snapshot' => 'test@example.invalid',
        'subtotal_minor' => 10000, 'total_minor' => 10000, 'currency' => 'CZK', 'placed_at' => $from.' 12:00:00']);
    $item = familyBrowserInsert($pdo, 'shop_order_items', ['order_id' => $order, 'product_id' => $product, 'variant_id' => $variant,
        'club_program_offer_id' => $offer, 'beneficiary_sportovec_id' => $person, 'product_name_snapshot' => 'Zimní kroužek',
        'sku_snapshot' => $run, 'attributes_json_snapshot' => '{}', 'quantity' => 1, 'unit_amount_minor' => 10000,
        'line_amount_minor' => 10000, 'currency' => 'CZK']);
    if ($external) {
        familyBrowserInsert($pdo, 'club_roster_members', ['team_id' => $teams[1], 'sportovec_id' => $person, 'status' => 'active',
            'source' => 'manual', 'valid_from' => $from, 'created_by_trainer_id' => $actor]);
        $privateRef = 'private-ref-'.bin2hex(random_bytes(6));
        $privateNote = 'private-note-'.bin2hex(random_bytes(6));
        clubExternalPaymentSave($pdo, $actor, $offer, $person, 'confirm', $from, $to, $privateRef, $privateNote);
    } else {
        $enrollment = familyBrowserInsert($pdo, 'club_program_enrollments', ['offer_id' => $offer, 'sportovec_id' => $person,
            'account_id' => $owner, 'source_order_item_id' => $item, 'status' => 'active', 'active_token' => 'active',
            'valid_from' => $from, 'valid_to' => $to, 'activated_at' => $from.' 12:00:00']);
        familyBrowserInsert($pdo, 'club_roster_members', ['team_id' => $teams[0], 'sportovec_id' => $person, 'status' => 'active',
            'source' => 'shop', 'source_ref' => 'club_program_enrollment:'.$enrollment,
            'valid_from' => $from, 'valid_to' => $to, 'created_by_trainer_id' => $actor]);
    }
}
echo json_encode(compact('run', 'codes', 'accounts', 'from', 'to', 'privateRef', 'privateNote'), JSON_THROW_ON_ERROR);
