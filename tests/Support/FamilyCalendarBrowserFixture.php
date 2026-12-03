<?php

declare(strict_types=1);
require __DIR__.'/FamilyBrowserSandbox.php';
require_once $root.'/includes/club_makeup.php';
require_once $root.'/includes/family_calendar_feed.php';
$action = $argv[1] ?? '';
if (in_array($action, ['--revoke','--join-target'], true)) {
    $run = (string)($argv[2] ?? '');
    if (!preg_match('/^UAT[0-9a-f]{10}$/D', $run)) {
        throw new RuntimeException('An owned fixture identifier is required.');
    }
    if ($action === '--join-target') {
        $join = $pdo->prepare("INSERT INTO club_roster_members(team_id,sportovec_id,status,source,valid_from,created_by_trainer_id) "
            . "SELECT t.id,s.id,'active','manual',CURRENT_DATE,p.trener_id FROM club_makeup_reservations r "
            . "JOIN sportovci s ON s.id=r.sportovec_id JOIN planovane_treninky p ON p.id=r.target_plan_id "
            . "JOIN training_roster_links l ON l.plan_id=p.id JOIN club_teams t ON t.id=l.team_id "
            . "WHERE r.status='booked' AND s.jmeno='Guest' AND s.prijmeni=? AND p.nazev=? AND t.code=?");
        $join->execute([$run, $run.' Cil', $run.'target']);
        if ($join->rowCount() !== 1) {
            throw new RuntimeException('Expected one booked fixture guest to join the target team.');
        }
        exit;
    }
    $revoke = $pdo->prepare("UPDATE account_person_roles r JOIN sportovci s ON s.id=r.sportovec_id "
        . "JOIN verejni_uzivatele u ON u.id=r.account_id SET r.status='revoked' "
        . "WHERE s.jmeno='Guest' AND s.prijmeni=? AND u.email=? AND r.status='approved' AND r.decision_note='LOCALHOST NEPLATIT'");
    $revoke->execute([$run, $run.'-family@example.invalid']);
    if ($revoke->rowCount() !== 1) {
        throw new RuntimeException('Expected to revoke exactly one synthetic relation.');
    }
    exit;
}
if (($argv[1] ?? '') !== '--seed' || (function_exists('stream_isatty') && stream_isatty(STDOUT))) {
    throw new RuntimeException('The browser launcher must consume the fixture through a private pipe.');
}

$run = 'UAT'.bin2hex(random_bytes(5));
$start = date('Y-m-d', strtotime('-1 month'));
$end = date('Y-m-d', strtotime('+1 month'));
$past = date('Y-m-d', strtotime('-2 days'));
$future = date('Y-m-d', strtotime('+3 days'));
$venueName = $run.' Hala';
$targetName = $run.' Cil';
$venue = familyBrowserInsert($pdo, 'sportovist', ['kod' => $run, 'nazev' => $venueName]);
$actor = familyBrowserInsert($pdo, 'treneri', ['jmeno' => $run, 'email' => $run.'-staff@example.invalid',
    'heslo' => password_hash(bin2hex(random_bytes(20)), PASSWORD_DEFAULT), 'role' => 'admin', 'aktivni' => 1, 'session_version' => 1]);
$season = familyBrowserInsert($pdo, 'club_seasons', ['code' => $run, 'name' => $run, 'starts_on' => $start, 'ends_on' => $end,
    'status' => 'active', 'created_by_trainer_id' => $actor]);

$teams = $offers = $plans = [];
foreach (['source','target'] as $kind) {
    $label = $run.' '.$kind;
    $teams[$kind] = familyBrowserInsert($pdo, 'club_teams', ['season_id' => $season, 'code' => $run.$kind, 'name' => $label,
        'discipline' => 'cyklistika', 'age_label' => 'TEST', 'status' => 'active', 'created_by_trainer_id' => $actor]);
    $program = familyBrowserInsert($pdo, 'club_programs', ['code' => $run.$kind, 'name' => $label, 'created_by_trainer_id' => $actor]);
    $product = familyBrowserInsert($pdo, 'shop_products', ['external_product_key' => $run.$kind, 'name' => $label,
        'offer_type' => 'program', 'catalog_status' => 'active']);
    $variant = familyBrowserInsert($pdo, 'shop_variants', ['product_id' => $product, 'sku' => $run.$kind, 'attributes_json' => '{}',
        'price_mode' => 'fixed', 'amount_minor' => 10000, 'currency' => 'CZK', 'unit_code' => 'person', 'catalog_status' => 'active']);
    $offers[$kind] = familyBrowserInsert($pdo, 'club_program_offers', ['program_id' => $program, 'season_id' => $season,
        'team_id' => $teams[$kind], 'product_id' => $product, 'variant_id' => $variant, 'code' => $run.$kind, 'name' => $label,
        'starts_on' => $start, 'ends_on' => $end, 'status' => 'active', 'birth_year_from' => 2016, 'birth_year_to' => 2018,
        'created_by_trainer_id' => $actor]);
    $date = $kind === 'source' ? $past : $future;
    $plans[$kind] = familyBrowserInsert($pdo, 'planovane_treninky', ['trener_id' => $actor, 'datum' => $date,
        'cas_od' => '15:00', 'cas_do' => '16:00', 'nazev' => $kind === 'source' ? $label : $targetName, 'stav' => 'planovany',
        'sportoviste_id' => $venue]);
    familyBrowserInsert($pdo, 'training_roster_links', ['plan_id' => $plans[$kind], 'team_id' => $teams[$kind],
        'target_date' => $date, 'team_code_snapshot' => $run.$kind, 'team_name_snapshot' => $label, 'created_by_trainer_id' => $actor]);
    clubMakeupPolicySave($pdo, $actor, $offers[$kind], true, 12, false);
    clubMakeupOfferPeriodSave($pdo, $actor, $offers[$kind], 'single', null);
}
clubMakeupRouteSave($pdo, $actor, $offers['source'], $offers['target'], true);
clubMakeupSlotSave($pdo, $actor, $plans['target'], $offers['target'], 1, 2016, 2018);

$accounts = familyBrowserAccounts($pdo, $run, ['family','second','foreign']);
$people = [];
foreach (['Guest','Sibling','Other'] as $label) {
    $person = familyBrowserInsert($pdo, 'sportovci', ['jmeno' => $label, 'prijmeni' => $run,
        'narozeni' => '2017-01-02', 'stav_clenstvi' => 'aktivni', 'hash' => bin2hex(random_bytes(32)), 'uci' => 0, 'email' => '']);
    $group = $label === 'Other' ? 'foreign' : 'family';
    familyBrowserInsert($pdo, 'account_person_roles', ['account_id' => $accounts[$group]['account'], 'sportovec_id' => $person,
        'relation_role' => 'guardian', 'status' => 'approved', 'valid_from' => $start, 'created_by_trainer_id' => $actor,
        'approved_by_trainer_id' => $actor, 'decision_note' => 'LOCALHOST NEPLATIT']);
    familyBrowserInsert($pdo, 'club_roster_members', ['team_id' => $teams[$label === 'Sibling' ? 'target' : 'source'],
        'sportovec_id' => $person, 'status' => 'active', 'source' => 'manual', 'valid_from' => $start, 'created_by_trainer_id' => $actor]);
    $people[$label] = $person;
}
familyBrowserInsert($pdo, 'account_person_roles', ['account_id' => $accounts['second']['account'], 'sportovec_id' => $people['Guest'],
    'relation_role' => 'guardian', 'status' => 'approved', 'valid_from' => $start, 'created_by_trainer_id' => $actor,
    'approved_by_trainer_id' => $actor, 'decision_note' => 'LOCALHOST NEPLATIT']);
foreach ($accounts as $group => $accountData) {
    $accounts[$group]['token'] = familyCalendarFeedIssue($pdo, $accountData['account'])['token'];
}
// The subject is the reservation and its calendar projections. A qualified existing credit is the input.
$enrollment = familyBrowserInsert($pdo, 'club_program_enrollments', ['offer_id' => $offers['source'],
    'sportovec_id' => $people['Guest'], 'status' => 'active', 'active_token' => 'active', 'valid_from' => $start, 'valid_to' => $end,
    'activated_at' => $start.' 12:00:00', 'external_payment_status' => 'confirmed']);
$credit = familyBrowserInsert($pdo, 'club_makeup_credits', ['source_plan_id' => $plans['source'], 'sportovec_id' => $people['Guest'],
    'source_enrollment_id' => $enrollment, 'source_offer_id' => $offers['source'], 'status' => 'available', 'expires_on' => $end,
    'excused_at' => $past.' 07:00:00']);

// The launcher consumes this pipe in memory. Never print the fixture to a console or a report.
$utc = new DateTimeZone('UTC');
$startUtc = (new DateTimeImmutable($future.' 15:00:00'))->setTimezone($utc)->format('Ymd\THis\Z');
$endUtc = (new DateTimeImmutable($future.' 16:00:00'))->setTimezone($utc)->format('Ymd\THis\Z');
echo json_encode(compact('accounts', 'people', 'credit', 'run', 'future', 'targetName', 'venueName') +
    ['plan' => $plans['target'], 'startUtc' => $startUtc, 'endUtc' => $endUtc], JSON_THROW_ON_ERROR);
