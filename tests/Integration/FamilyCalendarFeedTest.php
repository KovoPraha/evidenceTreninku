<?php

declare(strict_types=1);

namespace Tests\Integration;

use DateTimeImmutable;
use DateTimeZone;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/family_calendar_feed.php';
require_once dirname(__DIR__, 2) . '/includes/family_weekly_summary.php';
require_once dirname(__DIR__, 2) . '/includes/club_makeup.php';

final class FamilyCalendarFeedTest extends TestCase
{
    public function testTokenIsStoredOnlyAsHashAndCanBeRotatedAndRevoked(): void
    {
        $pdo = $this->database();
        $first = \familyCalendarFeedIssue($pdo, 1);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $first['token']);
        self::assertSame(1, \familyCalendarFeedResolveAccount($pdo, $first['token']));

        $stored = $pdo->query('SELECT token_hash,token_hint FROM family_calendar_feeds')->fetch(PDO::FETCH_ASSOC);
        self::assertSame(hash('sha256', $first['token']), $stored['token_hash']);
        self::assertNotSame($first['token'], $stored['token_hash']);
        self::assertSame(substr($first['token'], -8), $stored['token_hint']);

        $second = \familyCalendarFeedIssue($pdo, 1);
        self::assertNull(\familyCalendarFeedResolveAccount($pdo, $first['token']));
        self::assertSame(1, \familyCalendarFeedResolveAccount($pdo, $second['token']));
        self::assertTrue(\familyCalendarFeedRevoke($pdo, 1)['changed']);
        self::assertNull(\familyCalendarFeedResolveAccount($pdo, $second['token']));
        self::assertFalse(\familyCalendarFeedRevoke($pdo, 1)['changed']);
        self::assertSame(['create', 'rotate', 'revoke'], $pdo->query('SELECT action FROM family_calendar_feed_events ORDER BY id')->fetchAll(PDO::FETCH_COLUMN));
    }

    public function testFeedContainsOnlyCurrentlyAuthorizedFamilyData(): void
    {
        $pdo = $this->database();
        $items = \familyCalendarItems($pdo, 1, '2026-10-01', '2026-10-31');
        self::assertSame(
            ['family-training-1-person-10', 'family-event-1-session-1', 'family-reservation-1', 'family-charge-1'],
            array_column($items, 'uid')
        );
        $serialized = json_encode($items, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        self::assertStringContainsString('Anna První', $serialized);
        self::assertStringNotContainsString('Cizí Osoba', $serialized);

        $calendar = \publicCalendarRender(
            $items,
            new DateTimeImmutable('2026-08-05 10:00:00', new DateTimeZone('UTC')),
            'Kovopraha – rodinný kalendář'
        );
        self::assertStringContainsString("X-WR-CALNAME:Kovopraha – rodinný kalendář\r\n", $calendar);
        self::assertStringContainsString("UID:family-training-1-person-10@data.kovopraha.cz\r\n", $calendar);
    }

    public function testRelationRevocationImmediatelyRemovesPersonWithoutRotatingToken(): void
    {
        $pdo = $this->database();
        $issued = \familyCalendarFeedIssue($pdo, 1);
        $pdo->exec("UPDATE account_person_roles SET status='revoked',valid_to='2026-08-05 00:00:00' WHERE account_id=1");

        self::assertSame(1, \familyCalendarFeedResolveAccount($pdo, $issued['token']));
        self::assertSame([], \familyCalendarItems($pdo, 1, '2026-10-01', '2026-10-31'));
    }

    public function testFamilyAgendaReusesAuthorizedCalendarItemsAndAddsCzechDisplayLabels(): void
    {
        $pdo = $this->database();
        $items = \familyCalendarAgenda($pdo, 1, '2026-10-01', 7);

        self::assertSame(
            ['family-training-1-person-10', 'family-event-1-session-1', 'family-reservation-1', 'family-charge-1'],
            array_column($items, 'uid')
        );
        self::assertSame('01. 10. 2026', $items[0]['date_label']);
        self::assertSame('16:00–17:30', $items[0]['time_label']);
        self::assertSame('celý den', $items[3]['time_label']);
        self::assertStringNotContainsString('Cizí Osoba', json_encode($items, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    public function testBookedGuestAndSiblingKeepOneTrainingEachAcrossCalendarOutputs(): void
    {
        $day = ((int)date('Y') + 1) . '-07-08';
        $pdo = $this->makeupDatabase($day);
        $guestUid = 'family-training-2-person-10';
        $siblingUid = 'family-training-2-person-12';
        $read = static fn (): array => \familyCalendarAgenda($pdo, 1, $day, 1);
        self::assertSame([], $read(), 'Available credits and an open target do not reserve a place.');

        $guestBooking = \clubMakeupReserve($pdo, 10, 1, 2, 'account', 1);
        $siblingBooking = \clubMakeupReserve($pdo, 12, 2, 2, 'account', 1);
        $pdo->exec("INSERT INTO club_roster_members VALUES(3,200,12,'active','2020-01-01',NULL)");
        $agenda = $read();
        self::assertEqualsCanonicalizing([$guestUid, $siblingUid], array_column($agenda, 'uid'));
        $calendar = \publicCalendarRender(\familyCalendarItems($pdo, 1, $day, $day));
        $week = \familyWeeklySummaryPreview($pdo, 1, $day);
        self::assertSame(2, $week['counts']['training']);
        self::assertSame(2, $week['counts']['total']);
        self::assertSame(2, substr_count($calendar, 'BEGIN:VEVENT'));
        self::assertSame([], \publicCalendarItems($pdo, $day, $day), 'A private makeup booking cannot publish the target.');
        $utcDay = str_replace('-', '', $day);
        self::assertSame(2, substr_count($calendar, "DTSTART:{$utcDay}T160000Z\r\n"));
        self::assertSame(2, substr_count($calendar, "DTEND:{$utcDay}T170000Z\r\n"));
        self::assertSame(2, substr_count($calendar, "LOCATION:Hala\\, západ\r\n"));
        foreach (array_column($agenda, null, 'uid') as $uid => $row) {
            self::assertStringContainsString($uid === $guestUid ? 'Anna První' : 'Eva Druhá', $row['summary']);
            self::assertStringContainsString('Náhrada', $row['summary']);
            self::assertSame('Rodinný trénink', $row['category']);
            self::assertSame('18:00–19:00', $row['time_label']);
            self::assertSame('Hala, západ', $row['location']);
            self::assertStringContainsString($row['summary'], $week['body']);
            self::assertStringContainsString("UID:{$uid}@data.kovopraha.cz\r\n", $calendar);
            self::assertStringContainsString('SUMMARY:' . \publicCalendarEscape($row['summary']), str_replace("\r\n ", '', $calendar));
        }

        \clubMakeupCancelReservation($pdo, 10, $guestBooking, 'account', 1);
        self::assertSame([$siblingUid], array_column($read(), 'uid'));
        self::assertStringContainsString('Náhrada', $read()[0]['summary']);
        \clubMakeupCancelReservation($pdo, 12, $siblingBooking, 'account', 1);
        self::assertSame([$siblingUid], array_column($read(), 'uid'));
        self::assertStringNotContainsString('Náhrada', $read()[0]['summary']);

        \clubMakeupReserve($pdo, 10, 1, 2, 'account', 1);
        self::assertEqualsCanonicalizing([$guestUid, $siblingUid], array_column($read(), 'uid'));
        $issued = \familyCalendarFeedIssue($pdo, 1);
        $pdo->exec("UPDATE account_person_roles SET status='revoked' WHERE account_id=1 AND sportovec_id=10");
        self::assertSame(1, \familyCalendarFeedResolveAccount($pdo, $issued['token']));
        $afterRevocation = $read();
        self::assertSame([$siblingUid], array_column($afterRevocation, 'uid'));
        self::assertStringNotContainsString($guestUid, \publicCalendarRender($afterRevocation));
        self::assertStringNotContainsString('Anna První', \familyWeeklySummaryPreview($pdo, 1, $day)['body']);
        self::assertSame([$guestUid], array_column(\familyCalendarItems($pdo, 3, $day, $day), 'uid'));
        self::assertSame(['family-training-2-person-11'], array_column(\familyCalendarItems($pdo, 2, $day, $day), 'uid'));
    }

    public static function missingTrainingVenueSchemas(): array
    {
        return [
            'no venue column on plan' => ['ALTER TABLE planovane_treninky DROP COLUMN sportoviste_id'],
            'no venue table' => ['DROP TABLE sportovist'],
        ];
    }

    #[DataProvider('missingTrainingVenueSchemas')]
    public function testBookedGuestAndRegularSiblingKeepTrainingWhenVenueLookupIsMissing(string $removeVenue): void
    {
        $day = ((int)date('Y') + 1) . '-07-08';
        $pdo = $this->makeupDatabase($day);
        \clubMakeupReserve($pdo, 10, 1, 2, 'account', 1);
        $pdo->exec("INSERT INTO club_roster_members VALUES(3,200,12,'active','2020-01-01',NULL)");
        $pdo->exec($removeVenue);
        $pdo->exec('ALTER TABLE planovane_treninky DROP COLUMN skupina_id');
        $pdo->exec('ALTER TABLE planovane_treninky DROP COLUMN kategorie');
        $pdo->exec('DROP TABLE skupiny');

        $agenda = \familyCalendarAgenda($pdo, 1, $day, 1);
        self::assertEqualsCanonicalizing(['family-training-2-person-10', 'family-training-2-person-12'], array_column($agenda, 'uid'));
        $rows = array_column($agenda, null, 'uid');
        self::assertStringContainsString('Náhrada', $rows['family-training-2-person-10']['summary']);
        self::assertStringNotContainsString('Náhrada', $rows['family-training-2-person-12']['summary']);
        foreach ($agenda as $item) {
            self::assertSame('18:00–19:00', $item['time_label']);
            self::assertSame('', $item['location']);
        }
        self::assertStringNotContainsString('LOCATION:', \publicCalendarRender($agenda));
    }

    public function testGuestTrainingTracksTargetTimeAndIgnoresUnbookedOrCancelledTargets(): void
    {
        $year = (int)date('Y') + 1;
        $day = $year . '-01-08';
        $pdo = $this->makeupDatabase($day);
        $booking = \clubMakeupReserve($pdo, 10, 1, 2, 'account', 1);
        $read = static fn (): array => \familyCalendarAgenda($pdo, 1, $day, 1);
        self::assertCount(1, $read());
        $pdo->exec('UPDATE planovane_treninky SET cas_do=NULL WHERE id=2');
        $calendar = \publicCalendarRender($read());
        self::assertStringContainsString("DTSTART:{$year}0108T170000Z\r\n", $calendar);
        self::assertStringContainsString("DTEND:{$year}0108T180000Z\r\n", $calendar);
        $pdo->exec('UPDATE planovane_treninky SET cas_od=NULL,sportoviste_id=NULL WHERE id=2');
        $unscheduledTime = $read();
        self::assertSame('', $unscheduledTime[0]['location']);
        self::assertStringContainsString('čas zatím neurčen', mb_strtolower($unscheduledTime[0]['time_label']));
        $calendar = \publicCalendarRender($unscheduledTime);
        self::assertStringContainsString("DTSTART;VALUE=DATE:{$year}0108\r\n", $calendar);
        self::assertStringNotContainsString('LOCATION:', $calendar);
        self::assertSame([], \familyCalendarItems($pdo, 1, $year . '-01-07', $year . '-01-07'));
        self::assertSame([], \familyCalendarItems($pdo, 1, $year . '-01-09', $year . '-01-09'));

        $pdo->exec("UPDATE planovane_treninky SET stav='zruseny' WHERE id=2");
        $pdo->prepare("INSERT INTO planovane_treninky(id,datum,cas_od,cas_do,nazev,kategorie,sportoviste_id,skupina_id,stav)
            VALUES(3,?,'18:00','19:00','Nový termín','dráha',1,1,'planovany')")->execute([$day]);
        $pdo->exec("INSERT INTO training_roster_links VALUES(3,3,200,'U17')");
        self::assertSame([], $read(), 'A replacement plan alone does not transfer a guest booking.');
        $pdo->exec("UPDATE planovane_treninky SET stav='planovany' WHERE id=2");
        $update = $pdo->prepare('UPDATE club_makeup_reservations SET status=?,active_token=NULL WHERE id=?');
        foreach (['attended', 'no_show', 'cancelled'] as $status) {
            $update->execute([$status, $booking]);
            self::assertSame([], $read(), $status);
        }
    }

    public function testFamilyAgendaRejectsInvalidAccountDateAndRange(): void
    {
        $pdo = $this->database();
        foreach ([[0, '2026-10-01', 30], [1, 'bad-date', 30], [1, '2026-10-01', 0], [1, '2026-10-01', 91]] as [$accountId, $from, $days]) {
            try {
                \familyCalendarAgenda($pdo, $accountId, $from, $days);
                self::fail('Invalid agenda input must fail.');
            } catch (\InvalidArgumentException) {
                self::assertTrue(true);
            }
        }
    }

    public function testWeeklySummaryPreviewUsesAuthorizedAgendaAndPlainText(): void
    {
        $pdo = $this->database();
        $preview = \familyWeeklySummaryPreview($pdo, 1, '2026-10-01');

        self::assertSame('2026-10-01', $preview['from']);
        self::assertSame('2026-10-07', $preview['to']);
        self::assertSame('01. 10.–07. 10. 2026', $preview['period_label']);
        self::assertSame(['training' => 1, 'event' => 1, 'reservation' => 1, 'charge' => 1, 'other' => 0, 'total' => 4], $preview['counts']);
        self::assertStringContainsString('Rodinný program 01. 10.–07. 10. 2026', $preview['subject']);
        self::assertStringContainsString('Dráhový trénink – Anna První', $preview['body']);
        self::assertStringContainsString('Splatnost: Příspěvek – Anna První', $preview['body']);
        self::assertStringNotContainsString('Cizí Osoba', $preview['body']);
        self::assertStringNotContainsString('<', $preview['body']);
    }

    public function testWeeklySummaryPreviewHasTruthfulEmptyStateAndRejectsInvalidInput(): void
    {
        $pdo = $this->database();
        $pdo->exec("UPDATE account_person_roles SET status='revoked',valid_to='2026-08-05 00:00:00' WHERE account_id=1");
        $preview = \familyWeeklySummaryPreview($pdo, 1, '2026-10-01');
        self::assertSame(0, $preview['counts']['total']);
        self::assertStringContainsString('nemáte evidovanou žádnou položku', $preview['body']);

        $this->expectException(\InvalidArgumentException::class);
        \familyWeeklySummaryPreview($pdo, 0, '2026-10-01');
    }

    public function testWeeklySummaryNavigationAcceptsOnlyBoundedStrictDates(): void
    {
        $today = new DateTimeImmutable('2026-08-05 13:00:00', new DateTimeZone('Europe/Prague'));
        self::assertSame('2026-08-05', \familyWeeklySummaryStartDate('', $today)->format('Y-m-d'));
        self::assertSame('2026-08-12', \familyWeeklySummaryStartDate('2026-08-12', $today)->format('Y-m-d'));
        foreach (['bad-date', '2026-05-06', '2027-08-11'] as $invalid) {
            try {
                \familyWeeklySummaryStartDate($invalid, $today);
                self::fail('Invalid week must fail.');
            } catch (\InvalidArgumentException) {
                self::assertTrue(true);
            }
        }
    }

    public function testUnverifiedAccountAndMalformedTokenCannotResolve(): void
    {
        $pdo = $this->database();
        $issued = \familyCalendarFeedIssue($pdo, 1);
        self::assertNull(\familyCalendarFeedResolveAccount($pdo, 'short'));
        $pdo->exec('UPDATE verejni_uzivatele SET email_overeno=0 WHERE id=1');
        self::assertNull(\familyCalendarFeedResolveAccount($pdo, $issued['token']));
    }

    private function makeupDatabase(string $day): PDO
    {
        $pdo = $this->database();
        $pdo->exec(<<<'SQL'
            ALTER TABLE planovane_treninky ADD COLUMN je_verejny INTEGER NOT NULL DEFAULT 0;
            ALTER TABLE club_events ADD COLUMN audience_label TEXT;
            ALTER TABLE club_events ADD COLUMN event_type TEXT;
            ALTER TABLE club_events ADD COLUMN status TEXT;
            CREATE TABLE treneri(id INTEGER PRIMARY KEY);
            CREATE TABLE club_programs(id INTEGER PRIMARY KEY);
            CREATE TABLE club_seasons(id INTEGER PRIMARY KEY);
            CREATE TABLE club_teams(id INTEGER PRIMARY KEY);
            CREATE TABLE club_program_offers(id INTEGER PRIMARY KEY,program_id INTEGER,team_id INTEGER,
                season_id INTEGER,starts_on TEXT,ends_on TEXT);
            CREATE TABLE club_program_enrollments(id INTEGER PRIMARY KEY,offer_id INTEGER,sportovec_id INTEGER,
                status TEXT,valid_from TEXT,valid_to TEXT);
            CREATE TABLE training_rsvps(id INTEGER PRIMARY KEY);
            SQL);
        foreach (['20261014110000_club_makeup_lessons', '20261102171000_offer_makeup_scopes', '20261112140000_club_makeup_automatic'] as $name) {
            $migration = require dirname(__DIR__, 2) . '/migrations/' . $name . '.php';
            $migration['up']($pdo);
        }
        $pdo->prepare("UPDATE planovane_treninky SET datum=?,nazev='Společný trénink',sportoviste_id=2 WHERE id=2")
            ->execute([$day]);
        $pdo->exec(<<<'SQL'
            INSERT INTO sportovist VALUES(2,'hala','Hala, západ',0,1);
            INSERT INTO sportovci VALUES(12,'Eva','Druhá','2013-01-01','aktivni');
            INSERT INTO club_roster_members VALUES(4,100,12,'active','2020-01-01',NULL);
            INSERT INTO verejni_uzivatele VALUES(3,1,1);
            INSERT INTO account_person_roles VALUES(3,1,12,'guardian','approved','2020-01-01',NULL),
                (4,3,10,'guardian','approved','2020-01-01',NULL);
            INSERT INTO treneri VALUES(1);
            INSERT INTO club_programs VALUES(1),(2);
            INSERT INTO club_teams VALUES(100),(200);
            INSERT INTO club_program_offers VALUES(1,1,100,NULL,'2020-01-01','2099-12-31'),(2,2,200,NULL,'2020-01-01','2099-12-31');
            INSERT INTO club_program_enrollments VALUES(1,1,10,'active','2020-01-01','2099-12-31'),
                (2,1,12,'active','2020-01-01','2099-12-31');
            INSERT INTO club_makeup_policies(program_id,team_id,enabled,updated_by_trainer_id) VALUES(2,200,1,1);
            INSERT INTO club_makeup_offer_policies VALUES(2,1);
            INSERT INTO club_makeup_offer_routes VALUES(1,2);
            INSERT INTO club_makeup_slots(plan_id,offer_id,capacity,birth_year_from,birth_year_to,updated_by_trainer_id)
                VALUES(2,2,2,2010,2015,1);
            INSERT INTO club_makeup_credits(source_plan_id,sportovec_id,source_enrollment_id,source_offer_id,expires_on,excused_at)
                VALUES(1,10,1,1,'2099-12-31','2026-09-01'),(1,12,2,1,'2099-12-31','2026-09-01');
            SQL);
        return $pdo;
    }

    private function database(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni INTEGER,email_overeno INTEGER)');
        $pdo->exec('CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,stav_clenstvi TEXT)');
        $pdo->exec('CREATE TABLE account_person_roles(id INTEGER PRIMARY KEY,account_id INTEGER,sportovec_id INTEGER,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT)');
        $migration = require dirname(__DIR__, 2) . '/migrations/20260805010000_family_calendar_feeds.php';
        $migration['up']($pdo);
        self::assertTrue($migration['verify']($pdo));
        $migration['up']($pdo);

        $pdo->exec('CREATE TABLE sportovist(id INTEGER PRIMARY KEY,kod TEXT,nazev TEXT,je_verejne INTEGER,aktivni INTEGER)');
        $pdo->exec('CREATE TABLE skupiny(id INTEGER PRIMARY KEY,nazev TEXT)');
        $pdo->exec('CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,datum TEXT,cas_od TEXT,cas_do TEXT,nazev TEXT,kategorie TEXT,sportoviste_id INTEGER,skupina_id INTEGER,stav TEXT)');
        $pdo->exec('CREATE TABLE training_roster_links(id INTEGER PRIMARY KEY,plan_id INTEGER,team_id INTEGER,team_name_snapshot TEXT)');
        $pdo->exec('CREATE TABLE club_roster_members(id INTEGER PRIMARY KEY,team_id INTEGER,sportovec_id INTEGER,status TEXT,valid_from TEXT,valid_to TEXT)');
        $pdo->exec('CREATE TABLE club_events(id INTEGER PRIMARY KEY,name TEXT)');
        $pdo->exec('CREATE TABLE club_event_sessions(id INTEGER PRIMARY KEY,event_id INTEGER,starts_at TEXT,ends_at TEXT,location TEXT,status TEXT)');
        $pdo->exec('CREATE TABLE club_event_registrations(id INTEGER PRIMARY KEY,event_id INTEGER,sportovec_id INTEGER,account_id INTEGER,status TEXT)');
        $pdo->exec('CREATE TABLE individualni_lekce(id INTEGER PRIMARY KEY,sportoviste_id INTEGER,datum TEXT,cas_od TEXT,cas_do TEXT,nazev TEXT,stav TEXT)');
        $pdo->exec('CREATE TABLE verejne_rezervace(id INTEGER PRIMARY KEY,lekce_id INTEGER,uzivatel_id INTEGER,sportovec_id INTEGER,stav TEXT)');
        $pdo->exec('CREATE TABLE club_member_charges(id INTEGER PRIMARY KEY,sportovec_id INTEGER,due_on TEXT,title_snapshot TEXT,amount_minor INTEGER,currency TEXT,status TEXT)');

        $pdo->exec('INSERT INTO verejni_uzivatele VALUES(1,1,1),(2,1,1)');
        $pdo->exec("INSERT INTO sportovci VALUES(10,'Anna','První','2012-01-01','aktivni'),(11,'Cizí','Osoba','2011-01-01','aktivni')");
        $pdo->exec("INSERT INTO account_person_roles VALUES(1,1,10,'guardian','approved','2020-01-01',NULL),(2,2,11,'guardian','approved','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO sportovist VALUES(1,'velodrom','Velodrom',1,1)");
        $pdo->exec("INSERT INTO skupiny VALUES(1,'U15')");
        $pdo->exec("INSERT INTO planovane_treninky VALUES
            (1,'2026-10-01','16:00','17:30','Dráhový trénink','dráha',1,1,'planovany'),
            (2,'2026-10-01','18:00','19:00','Cizí trénink','dráha',1,1,'planovany')");
        $pdo->exec("INSERT INTO training_roster_links VALUES(1,1,100,'U15'),(2,2,200,'U17')");
        $pdo->exec("INSERT INTO club_roster_members VALUES(1,100,10,'active','2026-01-01',NULL),(2,200,11,'active','2026-01-01',NULL)");
        $pdo->exec("INSERT INTO club_events VALUES(1,'Soustředění'),(2,'Cizí závod')");
        $pdo->exec("INSERT INTO club_event_sessions VALUES(1,1,'2026-10-02 09:00:00','2026-10-02 12:00:00','Praha','scheduled'),(2,2,'2026-10-02 13:00:00','2026-10-02 15:00:00','Brno','scheduled')");
        $pdo->exec("INSERT INTO club_event_registrations VALUES(1,1,10,2,'confirmed'),(2,2,11,2,'confirmed')");
        $pdo->exec("INSERT INTO individualni_lekce VALUES(1,1,'2026-10-03','10:00','11:00','Rezervace velodromu','aktivni'),(2,1,'2026-10-03','12:00','13:00','Cizí rezervace','aktivni')");
        $pdo->exec("INSERT INTO verejne_rezervace VALUES(1,1,2,10,'potvrzena'),(2,2,2,11,'potvrzena')");
        $pdo->exec("INSERT INTO club_member_charges VALUES(1,10,'2026-10-04','Příspěvek',50000,'CZK','pending'),(2,11,'2026-10-04','Cizí příspěvek',60000,'CZK','pending')");
        return $pdo;
    }
}
