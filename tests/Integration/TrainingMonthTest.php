<?php

declare(strict_types=1);

namespace Tests\Integration;

use DateTimeImmutable;
use DomainException;
use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/training_month_view.php';
require_once dirname(__DIR__, 2) . '/includes/booking_return.php';
require_once dirname(__DIR__, 2) . '/includes/family_portal.php';
require_once dirname(__DIR__, 2) . '/includes/child_access.php';

final class TrainingMonthTest extends TestCase
{
    private PDO $db;
    private DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->now = new DateTimeImmutable('2027-01-05 15:00:00 Europe/Prague');
        $this->db = new PDO('sqlite::memory:');
        $this->db->exec(<<<'SQL'
CREATE TABLE club_teams(id INTEGER PRIMARY KEY, name TEXT, team_kind TEXT, activity_kind TEXT, status TEXT);
INSERT INTO club_teams VALUES
(1,'Silnice','roster','competitive','active'),(2,'Dráha','roster','competitive','active'),
(3,'Lamy','roster','circle','active'),(4,'MTB','roster','unclassified','active'),
(5,'Bývalá','roster','competitive','inactive'),(6,'Svišti','roster','circle','active'),
(10,'Skupina','group','competitive','active');
CREATE TABLE club_roster_members(sportovec_id INTEGER, team_id INTEGER,status TEXT,valid_from TEXT,valid_to TEXT);
INSERT INTO club_roster_members VALUES
(11,1,'active','2027-01-03',NULL),(12,3,'active','2026-01-01',NULL),
(12,1,'cancelled','2026-01-01',NULL),(13,4,'active','2026-01-01',NULL),
(14,3,'active','2026-01-01',NULL),(14,1,'removed','2027-01-01','2027-01-06'),
(15,1,'removed','2026-01-01','2027-01-04'),(16,1,'removed','2027-01-01',NULL);
CREATE TABLE club_team_edges(parent_team_id INTEGER,child_team_id INTEGER,valid_from TEXT,valid_to TEXT);
INSERT INTO club_team_edges VALUES (10,1,'2027-01-01',NULL),(10,2,'2027-01-01',NULL),(10,3,'2027-01-01','2027-01-07');
CREATE TABLE sportovist(id INTEGER PRIMARY KEY,nazev TEXT);
INSERT INTO sportovist VALUES(1,'<Hala>');
CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT);
INSERT INTO treneri VALUES (1,'Jan'),(2,'Eva');
CREATE TABLE training_plan_coaches(plan_id INTEGER,trainer_id INTEGER);
INSERT INTO training_plan_coaches VALUES (4,2);
CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,datum TEXT,cas_od TEXT,cas_do TEXT,nazev TEXT,
 kategorie TEXT,stav TEXT,trener_id INTEGER,sportoviste_id INTEGER);
INSERT INTO planovane_treninky VALUES
(1,'2027-01-02','08:00',NULL,'Před vstupem','draha','planovany',1,1),
(2,'2027-01-03','09:00',NULL,'Už začal','silnice','planovany',1,1),
(3,'2027-01-05','15:00','16:00','Společný','mtb','evidovany',1,1),
(4,'2027-01-06','16:00','17:00','Cizí <dráha>','draha','planovany',1,1),
(5,'2027-01-06','17:00',NULL,'Kroužek','cviceni','planovany',1,1),
(6,'2027-01-07','17:00',NULL,'Dva cíle','mtb','planovany',1,1),
(7,'2027-01-08',NULL,NULL,'Zrušený',NULL,'zruseny',1,1),
(8,'2027-01-09','09:00',NULL,'Druhý kroužek','silnice','planovany',1,1),
(9,'2027-01-09','10:00',NULL,'Nezařazeno','silnice','planovany',1,1),
(10,'2027-01-10','10:00',NULL,'Skupina později','mtb','planovany',1,1);
CREATE TABLE training_roster_links(plan_id INTEGER,team_id INTEGER);
INSERT INTO training_roster_links VALUES (1,2),(2,1),(3,10),(4,2),(5,3),(6,2),(6,1),(7,1),(8,6),(9,4),(10,10);
CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,stav_clenstvi TEXT);
INSERT INTO sportovci VALUES (11,'Test A','KIS',NULL,'aktivni'),(12,'Test B','KIS',NULL,'aktivni');
CREATE TABLE child_access_accounts(id INTEGER PRIMARY KEY,sportovec_id INTEGER,active INTEGER,login_name TEXT,session_version INTEGER);
INSERT INTO child_access_accounts VALUES(51,11,1,'test',1);
CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni INTEGER,email_overeno INTEGER,session_version INTEGER);
INSERT INTO verejni_uzivatele VALUES (50,1,1,1);
CREATE TABLE account_person_roles(account_id INTEGER,sportovec_id INTEGER,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT);
INSERT INTO account_person_roles VALUES (50,11,'guardian','approved','2020-01-01',NULL),(50,12,'guardian','approved','2020-01-01',NULL);
SQL);
    }

    public function testReleaseProbeUsesBothAuthorizedProfilesWithoutChangingMembership(): void
    {
        require_once dirname(__DIR__, 2) . '/.github/scripts/training-month-release.php';
        $report = \monthReleaseProbe($this->db, $this->now);
        self::assertSame(2, $report['competitive']);
        self::assertTrue($report['competitive_check']['child']);
        self::assertSame(1, $report['competitive_check']['shared']);
        self::assertTrue($report['circle_check']['family']);
        self::assertSame(3, $report['circle_check']['denied']);
        self::assertSame(0, $report['circle_check']['shared']);
    }

    public function testClassificationIsAtomicScopedAuditedAndIdempotent(): void
    {
        require_once dirname(__DIR__, 2) . '/.github/scripts/training-month-release.php';
        $this->db->exec(<<<'SQL'
ALTER TABLE club_teams ADD COLUMN code TEXT;
ALTER TABLE club_teams ADD COLUMN standing_code TEXT;
ALTER TABLE treneri ADD COLUMN aktivni INTEGER;
INSERT INTO treneri VALUES (9,'Převod evidence členů',0);
CREATE TABLE member_evidence_cutover_runs (actor_trainer_id INTEGER, created_at TEXT);
INSERT INTO member_evidence_cutover_runs VALUES (9,'2026-11-02');
CREATE TABLE club_roster_structure_events (
    subject_type TEXT,subject_id INTEGER,actor_trainer_id INTEGER,action TEXT,reason TEXT,before_json TEXT,after_json TEXT
);
INSERT INTO club_teams VALUES
(21,'MTB','roster','unclassified','active','CLEN-ZAVODNI-MTB','CLEN-ZAVODNI-MTB'),
(22,'Silnice','roster','unclassified','active','CLEN-ZAVODNI-SILNICE','CLEN-ZAVODNI-SILNICE'),
(23,'Dráha','roster','circle','active','CLEN-ZAVODNI-DRAHA','CLEN-ZAVODNI-DRAHA');
SQL);
        try {
            \monthReleaseClassify($this->db, '42');
            self::fail('A conflicting classification must abort the whole operation.');
        } catch (\RuntimeException $error) {
            self::assertSame('Unexpected roster or missing technical audit identity.', $error->getMessage());
        }
        self::assertSame(0, (int)$this->db->query('SELECT COUNT(*) FROM club_roster_structure_events')->fetchColumn());
        $this->db->exec("UPDATE club_teams SET activity_kind='unclassified' WHERE id=23");
        self::assertSame(3, \monthReleaseClassify($this->db, '43'));
        self::assertSame(0, \monthReleaseClassify($this->db, '44'));
        self::assertSame(3, (int)$this->db->query("SELECT COUNT(*) FROM club_roster_structure_events WHERE action='set_activity_kind'")->fetchColumn());
        self::assertSame('unclassified', $this->db->query('SELECT activity_kind FROM club_teams WHERE id=4')->fetchColumn());
    }


    private function read(int $person, string $scope = 'moje'): array
    {
        return \trainingMonthRead($this->db, $person, \trainingMonthDate('2027-01', $this->now), $this->now, $scope);
    }

    public function testRacingReadScopeDoesNotExpandOwnResponses(): void
    {
        $mine = $this->read(11);
        self::assertSame(5, $mine['count']);
        self::assertSame(['moje','tym',2,1], array_keys($mine['options']));
        self::assertFalse($mine['days']['2027-01-03']['events'][2]['upcoming']);
        self::assertTrue($mine['days']['2027-01-08']['events'][7]['cancelled']);
        $all = $this->read(11, 'tym');
        self::assertSame(6, $all['count']);
        self::assertSame([], $all['days']['2027-01-02']['events']);
        self::assertSame([4], array_keys($all['days']['2027-01-06']['events']));
        self::assertFalse($all['days']['2027-01-06']['events'][4]['own']);
        $track = $this->read(11, '2');
        self::assertSame(4, $track['count']);
        self::assertTrue($track['days']['2027-01-07']['events'][6]['own']);
        ob_start();
        \trainingMonthMatrix($track, $this->now, 'muj_sport.php#training-rsvp-', '');
        \trainingMonthAgenda($track, $this->now, 'muj_sport.php#training-rsvp-', '');
        \trainingMonthPaper($track['days']);
        $html = (string)ob_get_clean();
        self::assertStringContainsString('Cizí &lt;dráha&gt;', $html);
        self::assertStringContainsString('&lt;Hala&gt;', $html);
        self::assertStringContainsString('Eva', $html);
        self::assertStringContainsString('Pouze náhled', $html);
        self::assertStringNotContainsString('training-rsvp-4', $html);
        self::assertStringContainsString('training-rsvp-6', $html);
        self::assertStringNotContainsString('Kroužek', $html);
    }

    public function testCircleReceivesOnlyDirectAndApplicableGroupEvents(): void
    {
        $circle = $this->read(12);
        self::assertSame(['moje',3], array_keys($circle['options']));
        self::assertSame(2, $circle['count']);
        self::assertSame([3], array_keys($circle['days']['2027-01-05']['events']));
        self::assertSame([], $circle['days']['2027-01-10']['events']);
        foreach ([[12,'tym'],[12,'1'],[12,'6'],[11,'3'],[11,'5'],[13,'tym'],[15,'tym'],[16,'tym'],[11,'999']] as [$id,$scope]) {
            try {
                $this->read($id, $scope);
                self::fail('Unexpected scope ' . $scope);
            } catch (DomainException $e) {
                self::assertStringContainsString('soupiska', $e->getMessage());
            }
        }
    }

    public function testMixedMembershipBoundedByLastDayAndCurrentAccess(): void
    {
        $all = $this->read(14, 'tym');
        self::assertSame([4], array_keys($all['days']['2027-01-06']['events']));
        self::assertSame([], $all['days']['2027-01-07']['events']);
        self::assertSame([5], array_keys($this->read(14)['days']['2027-01-06']['events']));
        self::assertSame(1, $this->read(15)['count']);
        $this->now = $this->now->modify('+2 days');
        self::assertArrayNotHasKey('tym', $this->read(14)['options']);
    }

    public function testProfileChoiceUsesOnlyApprovedPeopleAndIsRevalidated(): void
    {
        $family = \familyPortalAuthorizedPeople($this->db, 50);
        self::assertSame(12, \trainingMonthPerson($family, '12'));
        $child = \childAccessIdentity($this->db, 51);
        self::assertSame(11, \trainingMonthPerson([$child], ''));
        $this->db->exec("UPDATE account_person_roles SET status='revoked' WHERE sportovec_id=12");
        foreach ([[$child], \familyPortalAuthorizedPeople($this->db, 50)] as $allowed) {
            try {
                \trainingMonthPerson($allowed, '12');
                self::fail('Foreign profile');
            } catch (DomainException $e) {
                self::assertNotEmpty($e->getMessage());
            }
        }
    }

    public function testBusyMonthKeepsEveryNameAndMultipleEventsInOneCell(): void
    {
        for ($i = 20; $i <= 31; ++$i) {
            $this->db->exec("INSERT INTO planovane_treninky VALUES ($i,'2027-01-31','10:00',NULL,'Válce $i','cviceni','planovany',1,1)");
            $this->db->exec("INSERT INTO training_roster_links VALUES ($i,1)");
        }
        $plan = $this->read(11);
        self::assertCount(12, $plan['days']['2027-01-31']['events']);
        self::assertSame('Cvičení', $plan['columns']['cviceni'][0]);
        ob_start();
        \trainingMonthMatrix($plan, $this->now, 'muj_sport.php#training-rsvp-', '');
        $matrix = (string)ob_get_clean();
        foreach (range(20, 31) as $i) {
            self::assertStringContainsString(">Válce $i<", $matrix);
        }
        self::assertStringContainsString('Zrušeno', $matrix);
    }

    public function testMonthBoundsAndReturnLinks(): void
    {
        self::assertSame('2026-12-01', \trainingMonthDate('2026-12', $this->now)->format('Y-m-d'));
        self::assertSame('2027-01-01', \trainingMonthDate('2027-13', $this->now)->format('Y-m-d'));
        $url = 'mesicni_plan.php?mesic=2027-01&soupiska=tym&pohled=b';
        self::assertSame($url, \bookingAthleteDestination($url));
        self::assertSame('muj_sport.php', \bookingAthleteDestination('https://example.org/' . $url));
    }
}
