<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
// Isolated fixture, no real data or transport.
require_once dirname(__DIR__, 2).'/includes/announcement_board.php';
require_once dirname(__DIR__, 2).'/includes/roster_message.php';
require_once dirname(__DIR__, 2).'/includes/roster_message_recipient.php';
putenv('APP_BASE_URL=https://example.test/kis');
putenv('KIS_ANNOUNCEMENT_BOARD_ENABLED=1');
if (($argv[1] ?? '') === '--publish-race-child') {
    $db = (string)($argv[2] ?? '');
    $port = (string)($argv[3] ?? '');
    $id = (int)($argv[4] ?? 0);
    if (!preg_match('/^evidence_announcement_fixture_[a-f0-9]{12}$/D', $db) || !ctype_digit($port) || $id < 1) {
        throw new RuntimeException('Invalid fixture.');
    }
    $conn = new PDO('mysql:host=127.0.0.1;port='.$port.';dbname='.$db.';charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]);
    echo announcementBoardPublish($conn, $id) ? 'published' : 'already';
    exit;
}
$mysql = in_array('--mariadb', $argv ?? [], true);
if ($mysql) {
    $port = getenv('EVIDENCE_MARIADB_SMOKE_PORT');
    if (!$port || !ctype_digit($port)) {
        throw new RuntimeException('Explicit isolated MariaDB port is required.');
    }
    $server = new PDO('mysql:host=127.0.0.1;port='.$port.';charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $database = 'evidence_announcement_fixture_'.bin2hex(random_bytes(6));
    $server->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    register_shutdown_function(static function () use ($server, $database) {
        $server->exec("DROP DATABASE `$database`");
    });
    $pdo = new PDO('mysql:host=127.0.0.1;port='.$port.';dbname='.$database.';charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]);
} else {
    $fixturePath = ($argv[1] ?? '') === '--http-fixture' ? (string)($argv[2] ?? '') : '';
    if ($fixturePath !== '' && (file_exists($fixturePath) || !str_ends_with($fixturePath, '.sqlite'))) {
        throw new RuntimeException('New fixture file required.');
    }
    $pdo = new PDO('sqlite:'.($fixturePath ?: ':memory:'), null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('PRAGMA foreign_keys=ON');
}
$fixture = <<<'SQL'
CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT,aktivni INT);
CREATE TABLE staff_superadmins(trainer_id INTEGER PRIMARY KEY);
CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT);
CREATE TABLE opravneni(klic TEXT,min_role TEXT);
CREATE TABLE coach_scope_grants(trainer_id INT,scope_kind TEXT,scope_id INT,revoked_at TEXT,valid_from TEXT,valid_to TEXT);
CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT);
CREATE TABLE club_teams(id INTEGER PRIMARY KEY,name TEXT,status TEXT);
CREATE TABLE club_team_edges(parent_team_id INT,child_team_id INT,valid_from TEXT,valid_to TEXT);
CREATE TABLE club_roster_members(team_id INT,sportovec_id INT,status TEXT,valid_from TEXT,valid_to TEXT);
CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,email TEXT,jmeno TEXT,prijmeni TEXT,aktivni INT,email_overeno INT);
CREATE TABLE account_person_roles(account_id INT,sportovec_id INT,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT);
CREATE TABLE child_access_accounts(id INTEGER PRIMARY KEY,sportovec_id INT,active INT);
CREATE TABLE oznameni_targets(oznameni_id INT,target_type TEXT,target_id INT);
CREATE TABLE sportovec_podskupina(sportovec_id INT,podskupina_id INT);
CREATE TABLE podskupiny(id INT,skupina_id INT);
CREATE TABLE oznameni(id INTEGER PRIMARY KEY AUTOINCREMENT,nazev TEXT,obsah_html TEXT,datum TEXT,vlozil_trener_id INT,
created_at TEXT DEFAULT CURRENT_TIMESTAMP,updated_at TEXT DEFAULT CURRENT_TIMESTAMP);
INSERT INTO treneri VALUES(1,'Vedení',1),(2,'Trenér',1),(3,'Registrář',1);
INSERT INTO staff_user_positions VALUES(1,'sports_lead'),(2,'coach'),(3,'registrar');
INSERT INTO opravneni VALUES('oznameni','trener');
INSERT INTO coach_scope_grants VALUES(2,'team',10,NULL,'2020-01-01',NULL);
INSERT INTO sportovci VALUES(100,'Dítě','Jedna'),(101,'Dítě','Dva'),(102,'Jiné','Dítě'),(103,'Starý','Člen');
INSERT INTO club_teams VALUES(10,'Soupiska A','active'),(11,'Soupiska B','active'),(12,'Skupina','active'),(13,'Neaktivní','archived');
INSERT INTO club_team_edges VALUES(12,10,'2020-01-01',NULL),(12,11,'2020-01-01',NULL);
INSERT INTO club_roster_members VALUES(10,100,'active','2020-01-01',NULL),
(11,101,'active','2020-01-01',NULL),
(11,102,'active','2020-01-01',NULL),
(11,100,'active','2020-01-01',NULL),
(10,103,'removed','2010-01-01','2020-01-01');
INSERT INTO verejni_uzivatele VALUES(20,'parent@example.test','Rodič','A',1,1),
(21,'parent2@example.test','Rodič','B',1,1),
(22,'old@example.test','Starý','Rodič',1,1),
(23,'unverified@example.test','Neověřen','Účet',1,0),
(24,'parent@example.test','Sdílená','Adresa',1,1),
(25,'inactive@example.test','Neaktivní','Účet',0,1);
INSERT INTO account_person_roles VALUES(20,100,'guardian','approved','2020-01-01',NULL),
(20,101,'guardian','approved','2020-01-01',NULL),
(21,102,'guardian','approved','2020-01-01',NULL),
(22,103,'guardian','approved','2020-01-01',NULL),
(23,100,'guardian','approved','2020-01-01',NULL),
(24,100,'guardian','approved','2020-01-01',NULL),
(25,100,'guardian','approved','2020-01-01',NULL);
INSERT INTO child_access_accounts VALUES(1,100,1),(2,101,0);
SQL;
if ($mysql) {
    $fixture = str_replace(
        ['club_teams(id INTEGER PRIMARY KEY','id INTEGER PRIMARY KEY AUTOINCREMENT','created_at TEXT DEFAULT CURRENT_TIMESTAMP','updated_at TEXT DEFAULT CURRENT_TIMESTAMP'],
        ['club_teams(id BIGINT UNSIGNED PRIMARY KEY','id INT AUTO_INCREMENT PRIMARY KEY','created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'],
        $fixture
    );
}
foreach (explode(";", $fixture) as $statement) {
    if (trim($statement) !== '') {
        $pdo->exec($statement);
    }
}
$m = require dirname(__DIR__, 2).'/migrations/20260922130000_roster_messages.php';
$m['up']($pdo);
$resetMigration = require dirname(__DIR__, 2).'/migrations/20261122120000_password_reset_request_audit.php';
$resetMigration['up']($pdo);
$mailMigration = require dirname(__DIR__, 2).'/migrations/20261124120000_mail_admin_unified.php';
$mailMigration['up']($pdo);
$m = require dirname(__DIR__, 2).'/migrations/20261215140000_kis_announcement_board.php';
$m['up']($pdo);
$m['up']($pdo);
if (!empty($fixturePath)) {
    foreach (['treneri','verejni_uzivatele','child_access_accounts'] as $table) {
        $pdo->exec("ALTER TABLE $table ADD COLUMN session_version INT NOT NULL DEFAULT 1");
    }
    $pdo->exec("ALTER TABLE treneri ADD COLUMN role TEXT DEFAULT 'hlavni'; ALTER TABLE staff_user_positions ADD COLUMN " .
        "is_default INT DEFAULT 1; CREATE TABLE staff_positions(code TEXT PRIMARY KEY); CREATE TABLE " .
        "nastaveni(klic TEXT PRIMARY KEY,hodnota TEXT); ALTER TABLE sportovci ADD COLUMN narozeni TEXT; ALTER " .
        "TABLE sportovci ADD COLUMN stav_clenstvi TEXT");
    $id = announcementBoardCreate($pdo, 1, 'sports_lead', ['title' => 'Syntetické oznámení','html' => '<p>Text oznámení <strong>pro test</strong></p>',
        'mode' => 'selected','teams' => [10],'publish_at' => announcementBoardNow(),'request_key' => str_repeat(
            'f',
            64
        ),'draft' => true]);
    echo $id;
    exit;
}
$checks = 0;
function check(bool $ok, string $label): void
{
    global $checks;
    if (!$ok) {
        throw new RuntimeException('FAIL '.$label);
    }$checks++;
    echo "PASS $label\n";
}
function reject(callable $fn, string $label): void
{
    try {
        $fn();
    } catch (AnnouncementBoardException) {
        check(true, $label);
        return;
    }check(false, $label);
}
check($m['verify']($pdo), 'migration idempotent');
$now = announcementBoardNow();
$date = announcementBoardLocalDate($now);
$input = ['title' => 'Důležitá zpráva','html' => '<p onclick="alert(1)">Ahoj <b>klube</b><a href="javascript:alert(1)">špatně</a></p><script>evil()</script>',
    'mode' => 'selected','teams' => [10,11],'publish_at' => $now,'expires_at' => null,'send_email' => true,
    'request_key' => str_repeat('a', 64),'draft' => true];
$id = announcementBoardCreate($pdo, 1, 'sports_lead', $input);
check($id === announcementBoardCreate($pdo, 1, 'sports_lead', $input), 'request key idempotent');
check(!announcementBoardInbox($pdo, 'public', 20) && !announcementBoardPublish($pdo, $id), 'draft invisible');
reject(fn () => announcementBoardExpandedTeams($pdo, [10,11], 'selected', $date, 2, 'coach'), 'coach cannot target foreign team');
reject(fn () => announcementBoardExpandedTeams($pdo, [], 'all', $date, 3, 'registrar'), 'registrar cannot target entire club');
check(announcementBoardExpandedTeams($pdo, [10], 'selected', $date, 2, 'coach') === [10], 'coach owned scope');
check(announcementBoardExpandedTeams($pdo, [12], 'selected', $date, 1, 'sports_lead') === [10,11,12], 'group descendants');
$all = announcementBoardExpandedTeams($pdo, [], 'all', $date, 1, 'sports_lead');
check($all === [10,11,12], 'all active teams');
announcementBoardChange($pdo, $id, 1, 'sports_lead', 'schedule');
check(announcementBoardPublish($pdo, $id), 'publish');
check(!announcementBoardPublish($pdo, $id), 'no second publish');
check((int)$pdo->query('SELECT COUNT(*) FROM announcement_board_recipients')->fetchColumn() === 4, 'deduplicate parent across children and rosters; child account included');
check((int)$pdo->query('SELECT COUNT(*) FROM roster_message_recipients')->fetchColumn() === 2, 'deduplicate normalized email; one batch');
check((int)$pdo->query('SELECT COUNT(*) FROM roster_messages')->fetchColumn() === 1, 'one existing queue batch');
$stats = announcementBoardStats($pdo, $id, 1, 'sports_lead');
check(($stats['dispositions']['queued'] ?? 0) === 2 && ($stats['dispositions']['duplicate_address'] ?? 0)
    === 1 && ($stats['dispositions']['no_address'] ?? 0) === 1, 'explicit queue eligibility breakdown');
reject(fn () => announcementBoardReviseDraft($pdo, $id, 1, 'sports_lead', ['revision' => 1]), 'published cannot be revised as draft');
check(count(announcementBoardAdminPage($pdo, 'active', 1, 'sports_lead', 1, 1)['items']) === 1, 'authorized admin page');
check(count(announcementBoardInbox($pdo, 'public', 20)) === 1, 'parent inbox');
check(count(announcementBoardInbox($pdo, 'child', 1)) === 1, 'athlete inbox without email');
check(!announcementBoardInbox($pdo, 'public', 22) && !announcementBoardInbox($pdo, 'public', 23) && !announcementBoardInbox($pdo, 'public', 25), 'out of scope, unverified, inactive');
check(!announcementBoardInbox($pdo, 'public', 20, 5, false, null, 102), 'widget profile limitation');
check(count(announcementBoardInbox($pdo, 'public', 20, 5, false, null, 101)) === 1, 'second child widget');
require_once dirname(__DIR__, 2).'/includes/kis_widget_read.php';
$widget = kisWidgetDashboard($pdo, ['identity_type' => 'public','identity_id' => 20,'person_id' => 100,'profile' => 'Dítě'], 'messages', 3, 3);
check(count($widget['messages']) === 1 && $widget['messages'][0]['unread'] === true && str_contains($widget['messages'][0]['url'], 'booking/oznameni.php?id='), 'shared iOS/Android dashboard payload');
$foreign = kisWidgetDashboard($pdo, ['identity_type' => 'public','identity_id' => 20,'person_id' => 102,'profile' => 'Jiné'], 'messages', 3, 3);
check(!$foreign['messages'], 'foreign paired profile has no modern announcement');
check(announcementBoardInbox($pdo, 'public', 20)[0]['first_read_at'] === null, 'inbox preview does not mark read');
check(announcementBoardMarkRead($pdo, 'public', 20, $id), 'read detail');
$read = announcementBoardInbox($pdo, 'public', 20)[0]['first_read_at'];
check(announcementBoardMarkRead($pdo, 'public', 20, $id) && announcementBoardInbox($pdo, 'public', 20)[0]['first_read_at'] === $read, 'read idempotent');
check(announcementBoardInbox($pdo, 'child', 1)[0]['first_read_at'] === null, 'child read independent');
check(!announcementBoardMarkRead($pdo, 'public', 22, $id), 'forged detail denied');
check(
    !str_contains(announcementBoardGet($pdo, $id)['obsah_html'], 'onclick') && !str_contains(announcementBoardGet(
        $pdo,
        $id
    )['obsah_html'], 'javascript') && !str_contains(announcementBoardGet($pdo, $id)['obsah_html'], 'evil()'),
    'HTML sanitized'
);
$sent = [];
check(rosterMessageProcessOne($pdo, static function ($email, $subject, $body) use (&$sent) {
    $sent[] = $email;
    return str_contains($body, 'https://example.test/kis/booking/oznameni.php?id=');
}) === true, 'existing worker fake transport');
check(count($sent) === 1, 'one transport attempt');
$pdo->exec("UPDATE account_person_roles SET status='revoked' WHERE account_id=21");
check(rosterMessageProcessOne($pdo, static function () {
    throw new RuntimeException('must not send');
}) === false, 'revoked recipient held before mail');
check((int)$pdo->query("SELECT COUNT(*) FROM roster_message_recipients WHERE status='sent'")->fetchColumn() === 1, 'transport states');
$pdo->exec("UPDATE club_roster_members SET status='removed',valid_to='2020-01-01' WHERE sportovec_id=100");
check(count(announcementBoardInbox($pdo, 'public', 20)) === 1, 'original history after roster departure');
$pdo->exec("UPDATE account_person_roles SET status='revoked' WHERE account_id=20");
check(!announcementBoardInbox($pdo, 'public', 20), 'revocation removes access');
check(announcementBoardAuditAccess($pdo) === 2 && announcementBoardAuditAccess($pdo) === 0, 'revocation audit once per transition');
$pdo->exec("UPDATE account_person_roles SET status='approved' WHERE account_id=20");
check(announcementBoardAuditAccess($pdo) === 1, 'restored relation audit');
$pdo->exec("UPDATE account_person_roles SET status='revoked' WHERE account_id=20");
check(announcementBoardAuditAccess($pdo) === 1, 'subsequent revocation');
announcementBoardChange($pdo, $id, 1, 'sports_lead', 'archive');
check(!announcementBoardInbox($pdo, 'child', 1) && count(announcementBoardInbox($pdo, 'child', 1, 20, true)) === 1, 'archive visibility');
$input['request_key'] = str_repeat('b', 64);
$input['send_email'] = false;
$input['publish_at'] = '2099-01-01 01:00:00';
$input['draft'] = false;
$future = announcementBoardCreate($pdo, 1, 'sports_lead', $input);
check(!announcementBoardPublish($pdo, $future), 'future scheduling');
check(!announcementBoardInbox($pdo, 'public', 24, 1, false, $future), 'future detail inaccessible');
$revisionInput = $input;
$revisionInput['revision'] = (int)announcementBoardGet($pdo, $future)['revision'];
$revisionInput['teams'] = [11];
$revisionInput['send_email'] = true;
announcementBoardReviseDraft($pdo, $future, 1, 'sports_lead', $revisionInput);
check(announcementBoardGet($pdo, $future)['state'] === 'draft' && announcementBoardTargets($pdo, $future)
    === [11] && (int)announcementBoardGet($pdo, $future)['send_email'] === 1, 'scheduled revision requires renewed confirmation');
reject(fn () => announcementBoardReviseDraft($pdo, $future, 1, 'sports_lead', $revisionInput), 'stale draft revision rejected');
check(!announcementBoardPublish($pdo, $future), 'revised draft does not publish');
reject(fn () => announcementBoardChange($pdo, $future, 1, 'sports_lead', 'schedule', null, null, $revisionInput['revision']), 'stale confirmation denied');
announcementBoardChange($pdo, $future, 1, 'sports_lead', 'schedule');
check(!announcementBoardPublish($pdo, $future), 'reconfirmed future publication still scheduled');
$input['request_key'] = str_repeat('c', 64);
$input['publish_at'] = $now;
$input['teams'] = [11];
$noMail = announcementBoardCreate($pdo, 1, 'sports_lead', $input);
check(announcementBoardPublish($pdo, $noMail), 'publish no mail');
check((int)$pdo->query('SELECT COUNT(*) FROM roster_messages')->fetchColumn() === 1, 'email opt-out creates no queue');
$input['request_key'] = str_repeat('d', 64);
$input['teams'] = [10];
$lost = announcementBoardCreate($pdo, 2, 'coach', $input);
$pdo->exec("UPDATE coach_scope_grants SET revoked_at='2025-01-01'");
check(!announcementBoardPublish($pdo, $lost) && announcementBoardGet($pdo, $lost)['state'] === 'blocked', 'scheduled publication revalidates grant');
check(announcementBoardParseLocal('2026-12-15T12:00') === '2026-12-15 11:00:00', 'Prague UTC conversion');
reject(fn () => announcementBoardParseLocal('2026-10-25T02:30'), 'ambiguous DST rejected');
if ($mysql) {
    $input['request_key'] = str_repeat('e', 64);
    $input['teams'] = [11];
    $input['send_email'] = true;
    $pdo->exec("UPDATE account_person_roles SET status='approved' WHERE account_id=21");
    $race = announcementBoardCreate($pdo, 1, 'sports_lead', $input);
    $pdo->beginTransaction();
    announcementBoardGet($pdo, $race, true);
    $processes = [];
    try {
        for ($i = 0;$i < 2;$i++) {
            $process = proc_open([PHP_BINARY,__FILE__,'--publish-race-child',$database,$port,(string)$race], [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']], $pipes);
            if (!is_resource($process)) {
                throw new RuntimeException('Cannot start publication race process.');
            }
            fclose($pipes[0]);
            $processes[] = [$process,$pipes];
        }
        usleep(250000);
        $pdo->commit();
        $outcomes = [];
        foreach ($processes as [$proc,$pipes]) {
            $outcomes[] = trim(stream_get_contents($pipes[1]));
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            if (proc_close($proc) !== 0) {
                throw new RuntimeException($error);
            }
        }
        sort($outcomes);
        check($outcomes === ['already','published'], 'concurrent MariaDB publish exactly one winner');
        check((int)announcementBoardQuery(
            $pdo,
            'SELECT COUNT(*) FROM announcement_board_dispatch WHERE announcement_id=?',
            [$race]
        )->fetchColumn() === 1, 'concurrent MariaDB publish single queue batch');
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}
putenv('KIS_ANNOUNCEMENT_BOARD_ENABLED=0');
check(!announcementBoardInbox($pdo, 'child', 1, 20, true), 'disabled board hides modern inbox');
check(!announcementBoardPublish($pdo, $future), 'disabled board does not publish');
echo "PASS $checks isolated checks\n";
