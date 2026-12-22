<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;
use TrainingRsvpException;

require_once dirname(__DIR__, 2) . '/includes/training_rsvp.php';
require_once dirname(__DIR__, 2) . '/includes/kis_widget_read.php';

final class TrainingRsvpTest extends TestCase
{
    private string|false $widgetPreviousBaseUrl;

    protected function setUp(): void
    {
        $this->widgetPreviousBaseUrl = getenv('APP_BASE_URL');
    }

    protected function tearDown(): void
    {
        putenv($this->widgetPreviousBaseUrl === false
            ? 'APP_BASE_URL'
            : 'APP_BASE_URL=' . $this->widgetPreviousBaseUrl);
    }

    public function testReleaseProbeChecksBothProfilesWithoutAnyWrites(): void
    {
        require_once dirname(__DIR__, 2) . '/.github/scripts/training-month-release.php';
        require_once dirname(__DIR__, 2) . '/includes/family_calendar_feed.php';
        $pdo = $this->database();
        $pdo->exec('PRAGMA query_only=ON');
        $now = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Prague'));
        self::assertSame(
            ['boundary_cases' => 3, 'family_links' => 1, 'athlete_forms' => 1],
            \monthReleaseRsvpProbe($pdo, $now, 100, 500)
        );
        self::assertSame(
            ['boundary_cases' => 3, 'family_links' => null, 'athlete_forms' => null],
            \monthReleaseRsvpProbe($pdo, $now, 0, 0)
        );
    }

    public function testPragueStartClosesBothReadingAndWritingAtTheFirstSecond(): void
    {
        $plan = ['datum' => '2026-12-22', 'cas_od' => '16:00:00'];
        $start = new \DateTimeImmutable('2026-12-22 15:00:00 UTC');
        self::assertTrue(\trainingRsvpBeforeStart($plan, $start->modify('-1 second')));
        self::assertFalse(\trainingRsvpBeforeStart($plan, $start));
        self::assertFalse(\trainingRsvpBeforeStart($plan, $start->modify('+1 second')));
        $untimed = ['datum' => '2026-07-01', 'cas_od' => null];
        self::assertTrue(\trainingRsvpBeforeStart($untimed, new \DateTimeImmutable('2026-07-01 21:59:58 UTC')));
        self::assertFalse(\trainingRsvpBeforeStart($untimed, new \DateTimeImmutable('2026-07-01 21:59:59 UTC')));
    }

    public function testAgendaKeepsOnlyAvailableFormsEvenWhenViewingALaterMonth(): void
    {
        $pdo = $this->database();
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Europe/Prague'));
        $day = $today->format('Y-m-d');
        $future = (string)$pdo->query('SELECT datum FROM planovane_treninky WHERE id=100')->fetchColumn();
        $pdo->prepare("UPDATE planovane_treninky SET datum=?, cas_od='00:00:00' WHERE id=101")->execute([$day]);
        $agenda = [
            ['uid' => 'family-training-101-person-10', 'start' => $day . ' 00:00:00'],
            ['uid' => 'family-training-100-person-10', 'start' => $future . ' 16:00:00'],
            ['uid' => 'family-training-100-person-11', 'start' => $future . ' 16:00:00'],
            ['uid' => 'family-event-100', 'start' => $future],
        ];
        $expected = ['family-training-100-person-10' => '?mesic=' . substr($future, 0, 7) . '&dite=10#training-rsvp-100-10'];
        $rows = \trainingRsvpUpcomingForAccount($pdo, 100, $day, $future);
        self::assertSame($expected, \trainingRsvpAgendaLinks($pdo, 100, $agenda, $rows, $day));
        self::assertSame($expected, \trainingRsvpAgendaLinks($pdo, 100, $agenda, [], $today->modify('+2 months')->format('Y-m-d')));
        self::assertSame([], \trainingRsvpAgendaLinks($pdo, 100, $agenda, [], $day));
        self::assertSame([], \trainingRsvpUpcomingForChild($pdo, 500, $day, $day));
        foreach (['account' => 100, 'athlete' => 500] as $actor => $id) {
            try {
                \trainingRsvpSave($pdo, 101, 10, 'going', $actor, $id);
                self::fail('Started training accepted an answer.');
            } catch (TrainingRsvpException $error) {
                self::assertStringContainsString('trénink začal', $error->getMessage());
            }
        }
        self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvps')->fetchColumn());
    }

    public function testNextTrainingActionsKeepProfileMonthNoteAndRevision(): void
    {
        require_once dirname(__DIR__, 2) . '/csrf_helper.php';
        $previous = $_SESSION ?? [];
        $row = [
            'datum' => '2027-01-03', 'cas_od' => '13:00', 'cas_do' => '14:00', 'plan_id' => 80, 'sportovec_id' => 7,
            'jmeno' => 'Eva', 'prijmeni' => 'A', 'nazev' => 'Sprint', 'venue' => 'Dráha', 'member_note' => 'A & B',
        ];
        ob_start();
        try {
            \trainingWebNext([$row], true, 7, false, false);
            $html = (string)ob_get_contents();
        } finally {
            ob_end_clean();
            $_SESSION = $previous;
        }
        self::assertStringContainsString('action="?mesic=2027-01&amp;dite=7#potvrzeni-treninku"', $html);
        self::assertStringContainsString('name="profile_id" value="7"', $html);
        self::assertStringContainsString('name="revision" value="' . \trainingWebRevision($row) . '"', $html);
        self::assertStringContainsString('name="csrf_token"', $html);
        self::assertStringContainsString('A &amp; B</textarea>', $html);
        self::assertStringContainsString('name="response" value="going"', $html);
        self::assertStringContainsString('name="response" value="not_going"', $html);
        self::assertStringNotContainsString('value="maybe"', $html);
        self::assertStringNotContainsString('oznameni.php', $html);
    }

    public function testOlderAthleteWindowCannotOverwriteParent(): void
    {
        $pdo = $this->database();
        $guard = \trainingWebGuard(\trainingWebRevision([]));
        \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Rodič', $guard);
        $before = $pdo->query('SELECT * FROM training_rsvps')->fetchAll(PDO::FETCH_ASSOC);
        try {
            \trainingRsvpSave($pdo, 100, 10, 'not_going', 'athlete', 500, '', $guard);
            self::fail('Starší formulář nesmí přepsat rodiče.');
        } catch (\TrainingRsvpException $exception) {
            self::assertStringContainsString('Mezitím', $exception->getMessage());
        }
        self::assertSame($before, $pdo->query('SELECT * FROM training_rsvps')->fetchAll(PDO::FETCH_ASSOC));
    }

    public function testRevokedGuardianCannotReadOrChangeExistingExcuseButChildAccessRemainsIndependent(): void
    {
        $pdo = $this->database();
        \trainingRsvpSave($pdo, 100, 10, 'not_going', 'account', 100, 'Původní omluva.');
        $before = $pdo->query('SELECT * FROM training_rsvps')->fetchAll(PDO::FETCH_ASSOC);
        $pdo->exec("UPDATE account_person_roles SET status='revoked',valid_to=CURRENT_TIMESTAMP WHERE id=1");
        self::assertSame([], \trainingRsvpUpcomingForAccount($pdo, 100, date('Y-m-d'), date('Y-m-d', strtotime('+30 days'))));
        try {
            \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Nesmí projít.');
            self::fail('Revoked guardian can still modify attendance response.');
        } catch (TrainingRsvpException) {
            self::assertSame($before, $pdo->query('SELECT * FROM training_rsvps')->fetchAll(PDO::FETCH_ASSOC));
        }
        self::assertCount(1, \trainingRsvpUpcomingForChild($pdo, 500, date('Y-m-d'), date('Y-m-d', strtotime('+30 days'))));
        self::assertTrue(\trainingRsvpSave($pdo, 100, 10, 'going', 'athlete', 500)['changed']);
    }

    public function testGuardianAndAthleteCanAnswerOnlyForTheirUpcomingRosterTraining(): void
    {
        $pdo = $this->database();
        $rows = \trainingRsvpUpcomingForAccount($pdo, 100, date('Y-m-d'), date('Y-m-d', strtotime('+30 days')));
        self::assertCount(1, $rows);
        self::assertSame(10, (int)$rows[0]['sportovec_id']);

        $first = \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Přijdu o 5 minut později.');
        self::assertTrue($first['changed']);
        self::assertSame('going', $first['response']);
        self::assertSame('Přijdu o 5 minut později.', $pdo->query('SELECT member_note FROM training_rsvps')->fetchColumn());
        $same = \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Přijdu o 5 minut později.');
        self::assertFalse($same['changed']);
        self::assertSame(1, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());
        $noteChange = \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Přijdu včas.');
        self::assertTrue($noteChange['changed']);
        self::assertSame(2, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());
        $again = \trainingRsvpSave($pdo, 100, 10, 'not_going', 'account', 100);
        self::assertTrue($again['changed']);
        self::assertSame(3, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());

        $athlete = \trainingRsvpSave($pdo, 100, 10, 'going', 'athlete', 500);
        self::assertTrue($athlete['changed']);
        self::assertSame(4, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());
        self::assertSame('athlete', $pdo->query('SELECT actor_type FROM training_rsvp_events ORDER BY id DESC LIMIT 1')->fetchColumn());
    }

    public function testUnrelatedAccountAndPastTrainingAreRejected(): void
    {
        $pdo = $this->database();
        try {
            \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 101);
            self::fail('Unrelated account was allowed to answer.');
        } catch (TrainingRsvpException $exception) {
            self::assertStringContainsString('oprávnění', $exception->getMessage());
        }

        try {
            \trainingRsvpSave($pdo, 101, 10, 'going', 'account', 100);
            self::fail('Past training was allowed to accept an answer.');
        } catch (TrainingRsvpException $exception) {
            self::assertStringContainsString('není dostupný', $exception->getMessage());
        }
        self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvps')->fetchColumn());
    }

    public function testTrainerOverviewCollapsesOverlappingTeamLinksAndCountsResponses(): void
    {
        $pdo = $this->database();
        $pdo->exec("INSERT INTO club_roster_members VALUES(3,3,10,'active','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO training_roster_links(id,plan_id,team_id,team_name_snapshot) VALUES(2,100,3,'Tým B')");
        $pdo->exec('INSERT INTO training_roster_expected(id,link_id,sportovec_id) VALUES(2,2,10)');
        self::assertCount(1, \trainingRsvpUpcomingForAccount($pdo, 100, date('Y-m-d'), date('Y-m-d', strtotime('+30 days'))));
        \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Přijdu později.');

        $overview = \trainingRsvpPlanOverview($pdo, 100);
        self::assertCount(1, $overview);
        self::assertSame(10, (int)$overview[0]['sportovec_id']);
        self::assertSame('Přijdu později.', $overview[0]['member_note']);
        $summary = \trainingRsvpPlanSummaries($pdo, [100, 100]);
        self::assertSame(['expected' => 1, 'going' => 1, 'not_going' => 0, 'pending' => 0], $summary[100]);
    }

    public function testGroupTargetIncludesChildRostersAndDeduplicatesAthlete(): void
    {
        $pdo = $this->database();
        $pdo->exec('CREATE TABLE club_team_edges(parent_team_id INTEGER,child_team_id INTEGER,valid_from TEXT,valid_to TEXT)');
        $pdo->exec("INSERT INTO club_team_edges VALUES(9,1,'2020-01-01',NULL),(9,3,'2020-01-01',NULL)");
        $pdo->exec("INSERT INTO club_roster_members VALUES(3,3,10,'active','2020-01-01',NULL)");
        $pdo->exec("UPDATE training_roster_links SET team_id=9,team_name_snapshot='Závodní tým' WHERE id=1");

        $rows = \trainingRsvpUpcomingForAccount($pdo, 100, date('Y-m-d'), date('Y-m-d', strtotime('+30 days')));
        self::assertCount(1, $rows);
        self::assertSame(10, (int)$rows[0]['sportovec_id']);
        \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100);
        self::assertCount(1, \trainingRsvpPlanOverview($pdo, 100));
        self::assertSame(1, \trainingRsvpPlanSummaries($pdo, [100])[100]['expected']);
    }

    public function testMigrationIsIdempotent(): void
    {
        $pdo = $this->database(false);
        $migration = require dirname(__DIR__, 2) . '/migrations/20261007120000_training_rsvps.php';
        $migration['up']($pdo);
        $migration['up']($pdo);
        self::assertTrue($migration['verify']($pdo));
        $notes = require dirname(__DIR__, 2) . '/migrations/20261014100000_training_rsvp_notes.php';
        $notes['up']($pdo);
        $notes['up']($pdo);
        self::assertTrue($notes['verify']($pdo));
    }

    public function testInvalidNoteCannotCreateAResponse(): void
    {
        $pdo = $this->database();
        $this->expectException(\InvalidArgumentException::class);
        \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, str_repeat('ž', 501));
    }

    public function testCalendarMonthIsBoundedAndUsesPragueDates(): void
    {
        $current = new \DateTimeImmutable('first day of this month', new \DateTimeZone('Europe/Prague'));
        self::assertSame($current->format('Y-m'), \trainingRsvpCalendarMonth('2000-01')->format('Y-m'));
        self::assertSame($current->modify('+12 months')->format('Y-m'), \trainingRsvpCalendarMonth('9999-12')->format('Y-m'));
        self::assertSame($current->format('Y-m'), \trainingRsvpCalendarMonth('invalid')->format('Y-m'));
        $range = \trainingRsvpCalendarRange($current);
        self::assertSame($current->modify('last day of this month')->format('Y-m-d'), $range['to']);
    }

    public function testWidgetPairingProjectsOnlyTheChosenProfileAndRevokesOnSecurityReset(): void
    {
        $pdo = $this->widgetDatabase();
        $now = time();
        $pair = \kisWidgetStartPairing($pdo, 'ios', $now);
        self::assertStringNotContainsString($pair['credential'], $pair['approval_url']);
        self::assertNotSame($pair['credential'], $pdo->query('SELECT credential_hash FROM kis_widget_devices')->fetchColumn());
        self::assertNull(\kisWidgetDevice($pdo, $pair['credential'], $now, true)['approved_at']);
        $wrongCode = $pair['code'] === '000000' ? '111111' : '000000';
        self::assertFalse(\kisWidgetApprove($pdo, $pair['id'], $wrongCode, 'public', 100, 1, 10, true, $now));
        self::assertFalse(\kisWidgetApprove($pdo, $pair['id'], $pair['code'], 'public', 100, 1, 11, true, $now));
        self::assertTrue(\kisWidgetApprove($pdo, $pair['id'], $pair['code'], 'public', 100, 1, 10, true, $now));
        self::assertFalse(\kisWidgetApprove($pdo, $pair['id'], $pair['code'], 'public', 101, 1, 11, true, $now));

        $device = \kisWidgetDevice($pdo, $pair['credential'], $now);
        $dashboard = \kisWidgetDashboard($pdo, $device, 'overview', 5, 3);
        self::assertSame('Anna Členka', $dashboard['profile']);
        self::assertSame(['Budoucí trénink', 'Veřejný závod'], array_column($dashboard['events'], 'title'));
        self::assertSame(['Zpráva Anně', 'Skupina'], array_column($dashboard['messages'], 'title'));
        self::assertStringContainsString('sportovni_prehled.php?mesic=', $dashboard['events'][0]['url']);
        self::assertStringNotContainsString('interní', json_encode($dashboard, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));

        \kisWidgetRevoke($pdo, $pair['id'], 'public', 101, $now);
        self::assertCount(1, \kisWidgetDevicesForOwner($pdo, 'public', 100, $now));
        $pdo->exec('UPDATE verejni_uzivatele SET session_version=2 WHERE id=100');
        $this->expectException(\KisWidgetAccessException::class);
        \kisWidgetDevice($pdo, $pair['credential'], $now);
    }

    public function testWidgetCodeInSignedInBrowserMustBeUniquePendingAndUnexpired(): void
    {
        $pdo = $this->widgetDatabase();
        $now = time();
        $first = \kisWidgetStartPairing($pdo, 'android', $now);
        $pdo->exec("UPDATE kis_widget_devices SET verification_code='001234'");
        self::assertSame($first['id'], \kisWidgetPairByCode($pdo, '001234', $now));
        self::assertNull(\kisWidgetPairByCode($pdo, '1234', $now));
        self::assertNull(\kisWidgetPairByCode($pdo, '001234', $now + 600));
        \kisWidgetStartPairing($pdo, 'ios', $now);
        $pdo->exec("UPDATE kis_widget_devices SET verification_code='001234'");
        self::assertNull(\kisWidgetPairByCode($pdo, '001234', $now));
        self::assertTrue(\kisWidgetApprove($pdo, $first['id'], '001234', 'child', 500, 1, 10, false, $now));
        self::assertNull(\kisWidgetPairByCode($pdo, '001234', $now));
        self::assertFalse(\kisWidgetApprove($pdo, $first['id'], '001234', 'child', 500, 1, 10, true, $now));
    }

    public function testWidgetWritesAreIdempotentPreserveNotesAndRejectAnOlderOppositeAnswer(): void
    {
        $pdo = $this->widgetDatabase();
        $previousFlag = getenv('KIS_WIDGET_RSVP_ENABLED');
        putenv('KIS_WIDGET_RSVP_ENABLED=1');
        try {
            $pair = \kisWidgetStartPairing($pdo, 'android', time());
            self::assertTrue(\kisWidgetApprove($pdo, $pair['id'], $pair['code'], 'child', 500, 1, 10, true, time()));
            $device = \kisWidgetDevice($pdo, $pair['credential'], time());
            \trainingRsvpSave($pdo, 100, 10, 'going', 'account', 100, 'Přijdu později.');
            $prague = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Prague'));
            $event = \kisWidgetCalendar($pdo, $device, $prague, 1)[0];
            self::assertSame(['going', 'not_going', 'maybe'], $event['actions']);
            self::assertSame('maybe', \kisWidgetRespond($pdo, $pair['credential'], $device, 100, 'maybe', $event['revision'])['response']);
            self::assertFalse(\kisWidgetRespond($pdo, $pair['credential'], $device, 100, 'maybe', $event['revision'])['changed']);
            self::assertSame('Přijdu později.', $pdo->query('SELECT member_note FROM training_rsvps')->fetchColumn());
            self::assertSame(['expected' => 1, 'going' => 0, 'not_going' => 0, 'pending' => 0, 'maybe' => 1], \trainingRsvpPlanSummaries($pdo, [100])[100]);
            self::assertSame(2, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());

            try {
                \kisWidgetRespond($pdo, $pair['credential'], $device, 100, 'going', $event['revision']);
                self::fail('Older widget state overwrote a newer answer.');
            } catch (\KisWidgetConflictException) {
                self::assertSame('maybe', $pdo->query('SELECT response FROM training_rsvps')->fetchColumn());
            }

            // Revocation between dashboard and write is enforced inside the domain transaction.
            \kisWidgetRevoke($pdo, $pair['id'], 'child', 500, time());
            $this->expectException(\KisWidgetAccessException::class);
            \kisWidgetRespond($pdo, $pair['credential'], $device, 100, 'maybe', $event['revision']);
        } finally {
            putenv($previousFlag === false ? 'KIS_WIDGET_RSVP_ENABLED' : 'KIS_WIDGET_RSVP_ENABLED=' . $previousFlag);
        }
    }

    public function testMaybeDoesNotWithdrawAnExcuseWithMakeupEligibility(): void
    {
        $pdo = $this->database();
        $pdo->exec('ALTER TABLE training_rsvps ADD COLUMN makeup_excused_at TEXT');
        \trainingRsvpSave($pdo, 100, 10, 'not_going', 'account', 100, 'Omluva.');
        $pdo->exec("UPDATE training_rsvps SET makeup_excused_at=CURRENT_TIMESTAMP");
        try {
            \trainingRsvpSave($pdo, 100, 10, 'maybe', 'account', 100);
            self::fail('An existing excuse with a replacement was withdrawn.');
        } catch (TrainingRsvpException $exception) {
            self::assertStringContainsString('náhradu', $exception->getMessage());
        }
        self::assertSame('not_going', $pdo->query('SELECT response FROM training_rsvps')->fetchColumn());
        self::assertSame(1, (int)$pdo->query('SELECT COUNT(*) FROM training_rsvp_events')->fetchColumn());
    }

    private function widgetDatabase(): PDO
    {
        putenv('APP_BASE_URL=https://kis.example.test');
        $pdo = $this->database();
        $pdo->exec('ALTER TABLE verejni_uzivatele ADD COLUMN session_version INTEGER NOT NULL DEFAULT 1');
        $pdo->exec('ALTER TABLE planovane_treninky ADD COLUMN sportoviste_id INTEGER');
        $pdo->exec('CREATE TABLE sportovist(id INTEGER PRIMARY KEY,nazev TEXT)');
        $pdo->exec('CREATE TABLE oznameni(id INTEGER PRIMARY KEY,nazev TEXT,datum TEXT,obsah_html TEXT)');
        $pdo->exec('CREATE TABLE oznameni_targets(oznameni_id INTEGER,target_type TEXT,target_id INTEGER)');
        $pdo->exec('CREATE TABLE sportovec_podskupina(sportovec_id INTEGER,podskupina_id INTEGER)');
        $pdo->exec('CREATE TABLE podskupiny(id INTEGER PRIMARY KEY,skupina_id INTEGER)');
        $pdo->exec("INSERT INTO oznameni VALUES(1,'Zpráva Anně','2026-01-03','<b>Vzkaz</b>'),(2,'Cizí zpráva','2026-01-02','interní'),(3,'Skupina','2026-01-01','Skupinový obsah')");
        $pdo->exec("INSERT INTO oznameni_targets VALUES(1,'sportovec',10),(2,'sportovec',11),(3,'skupina',66)");
        $pdo->exec('INSERT INTO podskupiny VALUES(67,66)');
        $pdo->exec('INSERT INTO sportovec_podskupina VALUES(10,67)');
        $pdo->exec('CREATE TABLE club_events(id INTEGER PRIMARY KEY,name TEXT,visibility TEXT,activity_kind TEXT,status TEXT,planning_status TEXT)');
        $pdo->exec('CREATE TABLE club_event_sessions(id INTEGER PRIMARY KEY,event_id INTEGER,starts_at TEXT,location TEXT,status TEXT)');
        $pdo->exec('CREATE TABLE club_event_registrations(id INTEGER PRIMARY KEY,event_id INTEGER,sportovec_id INTEGER,status TEXT)');
        $pdo->exec("INSERT INTO club_events VALUES(1,'Veřejný závod','public','race','open','confirmed'),(2,'Interní závod','staff','race','open','confirmed')");
        $day = (new \DateTimeImmutable('+10 days', new \DateTimeZone('Europe/Prague')))->format('Y-m-d') . ' 10:00:00';
        $schedule = $pdo->prepare("INSERT INTO club_event_sessions VALUES(?,?,?,'Místo','scheduled')");
        $schedule->execute([1, 1, $day]);
        $schedule->execute([2, 2, $day]);
        $migration = require dirname(__DIR__, 2) . '/migrations/20261212120000_kis_widget_devices.php';
        $migration['up']($pdo);
        $migration['up']($pdo);
        self::assertTrue($migration['verify']($pdo));
        return $pdo;
    }

    private function database(bool $applyMigration = true): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,stav_clenstvi TEXT)');
        $pdo->exec('CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni INTEGER,email_overeno INTEGER)');
        $pdo->exec('CREATE TABLE account_person_roles(id INTEGER PRIMARY KEY,account_id INTEGER,sportovec_id INTEGER,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT)');
        $pdo->exec('CREATE TABLE child_access_accounts(id INTEGER PRIMARY KEY,sportovec_id INTEGER,login_name TEXT,session_version INTEGER,active INTEGER)');
        $pdo->exec('CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,nazev TEXT,datum TEXT,cas_od TEXT,cas_do TEXT,popis TEXT,stav TEXT)');
        $pdo->exec('CREATE TABLE club_roster_members(id INTEGER PRIMARY KEY,team_id INTEGER,sportovec_id INTEGER,status TEXT,valid_from TEXT,valid_to TEXT)');
        $pdo->exec('CREATE TABLE training_roster_links(id INTEGER PRIMARY KEY,plan_id INTEGER,team_id INTEGER,team_name_snapshot TEXT)');
        $pdo->exec('CREATE TABLE training_roster_expected(id INTEGER PRIMARY KEY,link_id INTEGER,sportovec_id INTEGER)');
        $pdo->exec("INSERT INTO sportovci VALUES(10,'Anna','Členka','2012-01-01','aktivni'),(11,'Cizí','Člen','2011-01-01','aktivni')");
        $pdo->exec('INSERT INTO verejni_uzivatele VALUES(100,1,1),(101,1,1)');
        $pdo->exec("INSERT INTO account_person_roles VALUES(1,100,10,'guardian','approved','2020-01-01',NULL),(2,101,11,'guardian','approved','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO child_access_accounts VALUES(500,10,'anna',1,1),(501,11,'cizi',1,1)");
        $future = date('Y-m-d', strtotime('+5 days'));
        $past = date('Y-m-d', strtotime('-1 day'));
        $insertPlan = $pdo->prepare("INSERT INTO planovane_treninky VALUES(?,?,?,?,?,?, 'planovany')");
        $insertPlan->execute([100, 'Budoucí trénink', $future, '16:00:00', '17:00:00', 'Test']);
        $insertPlan->execute([101, 'Starý trénink', $past, '16:00:00', '17:00:00', 'Test']);
        $pdo->exec("INSERT INTO club_roster_members VALUES(1,1,10,'active','2020-01-01',NULL),(2,2,11,'active','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO training_roster_links VALUES(1,100,1,'Tým A'),(3,101,1,'Tým A')");
        $pdo->exec('INSERT INTO training_roster_expected VALUES(1,1,10),(3,3,10)');
        if ($applyMigration) {
            $migration = require dirname(__DIR__, 2) . '/migrations/20261007120000_training_rsvps.php';
            $migration['up']($pdo);
            self::assertTrue($migration['verify']($pdo));
            $notes = require dirname(__DIR__, 2) . '/migrations/20261014100000_training_rsvp_notes.php';
            $notes['up']($pdo);
            self::assertTrue($notes['verify']($pdo));
        }
        return $pdo;
    }
}
