<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/roster_whatsapp_admin.php';

final class RosterWhatsappTest extends TestCase
{
    private PDO $db;
    private array $previousSession;

    protected function setUp(): void
    {
        $this->previousSession = $_SESSION ?? [];
        $_SESSION = ['trener_id' => 1, 'staff_positions' => ['registrar'], 'staff_active_position' => 'registrar'];
        $this->db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->db->exec("PRAGMA foreign_keys=ON;
            CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INT);
            CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT);
            CREATE TABLE staff_superadmins(trainer_id INT);
            CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni INT,email_overeno INT);
            CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,stav_clenstvi TEXT);
            CREATE TABLE account_person_roles(account_id INT,sportovec_id INT,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT);
            CREATE TABLE child_access_accounts(id INTEGER PRIMARY KEY,sportovec_id INT,active INT,login_name TEXT,session_version INT);
            CREATE TABLE club_teams(id INTEGER PRIMARY KEY,name TEXT,status TEXT);
            CREATE TABLE club_team_edges(parent_team_id INT,child_team_id INT,valid_from TEXT,valid_to TEXT);
            CREATE TABLE club_roster_members(team_id INT,sportovec_id INT,status TEXT,valid_from TEXT,valid_to TEXT);
            CREATE TABLE club_events(id INTEGER PRIMARY KEY,status TEXT,planning_status TEXT);
            CREATE TABLE club_event_registrations(id INTEGER PRIMARY KEY,event_id INT,sportovec_id INT,status TEXT);
            CREATE TABLE club_event_planned_participants(registration_id INT,event_id INT,sportovec_id INT,status TEXT);
            INSERT INTO treneri VALUES (1,1);
            INSERT INTO staff_user_positions VALUES (1,'registrar');
            INSERT INTO verejni_uzivatele VALUES (1,1,1),(2,1,1);
            INSERT INTO sportovci VALUES (10,'A','TEST','2000-01-01','aktivni'),(20,'B','TEST','2010-01-01','aktivni'),(21,'C','TEST','2011-01-01','aktivni');
            INSERT INTO account_person_roles VALUES (1,10,'self','approved','2020-01-01',NULL),(1,20,'guardian','approved','2020-01-01',NULL),(1,21,'guardian','approved','2020-01-01',NULL);
            INSERT INTO child_access_accounts VALUES (9,20,1,'test',1);
            INSERT INTO club_teams VALUES (1,'A','active'),(2,'B','active'),(3,'C','active');
            INSERT INTO club_team_edges VALUES (2,3,'2020-01-01',NULL);
            INSERT INTO club_roster_members VALUES (1,10,'active','2020-01-01',NULL),(3,20,'active','2020-01-01',NULL),(3,21,'active','2020-01-01',NULL);
            INSERT INTO club_events VALUES (1,'open','confirmed');");
        $migration = require dirname(__DIR__, 2) . '/migrations/20261203120000_roster_whatsapp_groups.php';
        $migration['up']($this->db);
        $migration['up']($this->db);
        self::assertTrue($migration['verify']($this->db));
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->previousSession;
    }

    private function form(string $code, array $extra = []): array
    {
        return $extra + ['name' => $code, 'purpose' => 'Srazy', 'contact' => 'Trenér TEST', 'kind' => 'team', 'status' => 'published',
            'athletes' => '1', 'guardians' => '0', 'team_ids' => [1], 'invite_url' => 'https://chat.whatsapp.com/TESTfixture' . $code];
    }

    private function cards(?int $id = null, string $context = 'family', int $account = 1, string $date = '2026-12-03'): array
    {
        return \rosterWhatsappCards($this->db, \rosterWhatsappPeople($this->db, $context, $account), $date, $id);
    }

    public function testVisibilityUsesRolesOfTheSamePersonAndFreshAuthority(): void
    {
        $sport = \rosterWhatsappSave($this->db, $this->form('A'));
        $family = \rosterWhatsappSave($this->db, $this->form('B', ['team_ids' => [2,3], 'guardians' => '1', 'athletes' => '0']));
        $child = \rosterWhatsappSave($this->db, $this->form('C', ['team_ids' => [2]]));
        $wrong = \rosterWhatsappSave($this->db, $this->form('D', ['athletes' => '0', 'guardians' => '1']));
        self::assertSame([$sport, $family], array_keys($this->cards()));
        self::assertSame([20,21], array_keys($this->cards()[$family]['people']));
        self::assertArrayNotHasKey('invite_url', $this->cards()[$sport]);
        self::assertSame([], $this->cards($wrong));
        self::assertSame([], $this->cards($family, 'family', 2));
        self::assertSame([$child], array_keys($this->cards(null, 'athlete', 9)));
        $this->db->exec("UPDATE account_person_roles SET status='revoked' WHERE relation_role='guardian'; UPDATE child_access_accounts SET active=0");
        self::assertSame([], $this->cards($family));
        self::assertSame([], $this->cards($child, 'athlete', 9));
    }

    public function testEventRestrictionAndPreviewReach(): void
    {
        $this->db->exec("INSERT INTO club_event_registrations VALUES (1,1,20,'confirmed'),(2,1,21,'payment_pending')");
        $form = $this->form('Camp', ['event_id' => 1, 'team_ids' => [2], 'guardians' => '1']);
        $id = \rosterWhatsappSave($this->db, $form);
        $preview = \rosterWhatsappPreview($this->db, ...\rosterWhatsappForm($form));
        self::assertSame(1, $preview['athletes']);
        self::assertSame(1, $preview['guardians']);
        self::assertSame([20], array_keys($this->cards($id)[$id]['people']));
        $this->db->exec("INSERT INTO club_event_planned_participants VALUES (1,1,20,'cancelled'),(NULL,1,21,'confirmed')");
        self::assertSame([21], array_keys($this->cards($id)[$id]['people']));
        $this->db->exec("UPDATE club_events SET status='closed', planning_status='cancelled'");
        self::assertSame([], $this->cards($id));
        $this->db->exec("UPDATE club_events SET status='archived', planning_status='confirmed'");
        self::assertSame([], $this->cards($id));
    }

    public function testConfirmedEntryShowsTheRightLinkWithoutRosterMembership(): void
    {
        $this->db->exec("DELETE FROM club_roster_members WHERE sportovec_id=20;
            INSERT INTO club_events VALUES (2,'open','confirmed');
            INSERT INTO club_event_registrations VALUES (1,1,20,'waitlisted'),(2,2,21,'confirmed')");
        $form = $this->form('CampOne', ['event_only' => '1', 'team_ids' => [], 'event_id' => 1, 'guardians' => '1']);
        $group = \rosterWhatsappSave($this->db, $form);
        $other = \rosterWhatsappSave($this->db, $this->form('CampTwo', ['event_only' => '1', 'event_id' => 2, 'team_ids' => [], 'guardians' => '1']));
        self::assertSame([], $this->cards($group));
        $this->db->exec("UPDATE club_event_registrations SET status='confirmed' WHERE id=1");
        $preview = \rosterWhatsappPreview($this->db, ...\rosterWhatsappForm($form));
        self::assertSame(1, $preview['guardians']);
        self::assertSame(1, $preview['athletes']);
        $events = \rosterWhatsappByEvent($this->cards());
        $links = \rosterWhatsappEventLinks($events, 1, 'family', 20);
        self::assertStringContainsString('whatsapp_pozvanka.php?context=family&amp;id=' . $group . '"', $links);
        foreach (['family', 'athlete'] as $context) {
            $html = \rosterWhatsappEventLinks($events, 1, $context, 20);
            $path = 'whatsapp_pozvanka.php?context=' . $context . '&amp;id=' . $group;
            self::assertStringContainsString('href="' . $path . '"', $html);
            self::assertStringContainsString('<summary>Zobrazit QR kód</summary>', $html);
            self::assertStringContainsString('src="' . $path . '&amp;qr=1"', $html);
        }
        self::assertStringNotContainsString('CampTwo', $links);
        self::assertStringNotContainsString('chat.whatsapp.com', $links);
        self::assertSame('', \rosterWhatsappEventLinks($events, 1, 'family', 21));
        self::assertSame('', \rosterWhatsappEventLinks($events, 99, 'family'));
        self::assertSame([$group], array_keys($this->cards(null, 'athlete', 9)));
        self::assertSame([$other], array_column($events[2], 'id'));
        $this->db->exec("UPDATE club_event_registrations SET status='cancelled' WHERE id=1");
        self::assertSame([], $this->cards($group, 'athlete', 9));
        self::assertSame('', \rosterWhatsappEventLinks(\rosterWhatsappByEvent($this->cards()), 1, 'family'));
    }

    public function testMissingTargetsCannotPublishAnEventToEveryoneByAccident(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        \rosterWhatsappSave($this->db, $this->form('Empty', ['team_ids' => [], 'event_id' => 1]));
    }

    public function testRotationArchiveDateBoundariesAndAtomicEdits(): void
    {
        $form = $this->form('Old', ['starts_on' => '2026-12-03', 'ends_on' => '2026-12-04']);
        $id = \rosterWhatsappSave($this->db, $form);
        self::assertSame([], $this->cards($id, date: '2026-12-02'));
        self::assertSame([], $this->cards($id, date: '2026-12-05'));
        $this->db->exec("UPDATE club_roster_members SET status='removed',valid_to='2026-12-03' WHERE sportovec_id=10");
        self::assertSame([], $this->cards($id, date: '2026-12-04'));
        $update = array_replace($form, ['id' => $id, 'version' => 1, 'invite_url' => 'https://chat.whatsapp.com/TESTfixtureNew?mode=share']);
        \rosterWhatsappSave($this->db, $update);
        self::assertSame('https://chat.whatsapp.com/TESTfixtureNew', $this->cards($id)[$id]['invite_url']);
        try {
            \rosterWhatsappSave($this->db, $update);
            self::fail('Outdated edit accepted');
        } catch (\InvalidArgumentException $expected) {
            self::assertSame(2, (int)$this->db->query('SELECT COUNT(*) FROM roster_whatsapp_audit')->fetchColumn());
        }
        \rosterWhatsappSave($this->db, array_replace($update, ['version' => 2, 'status' => 'archived']));
        self::assertSame([], $this->cards($id));
        $this->db->exec('DELETE FROM staff_user_positions');
        $this->expectException(\DomainException::class);
        \rosterWhatsappSave($this->db, $form);
    }

    public function testRejectsForeignInviteHost(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        \rosterWhatsappInvite('https://example.invalid/TESTfixture');
    }
}
