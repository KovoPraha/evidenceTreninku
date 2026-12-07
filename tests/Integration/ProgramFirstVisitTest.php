<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/program_first_visit_admin.php';
require_once dirname(__DIR__, 2) . '/includes/program_first_visit_view.php';

final class ProgramFirstVisitTest extends TestCase
{
    private PDO $db;

    protected function setUp(): void
    {
        $this->db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->db->exec(<<<'SQL'
            CREATE TABLE club_program_offers(id INTEGER PRIMARY KEY,program_id,team_id,starts_on,ends_on,name,status);
            CREATE TABLE club_program_enrollments(id INTEGER PRIMARY KEY,offer_id INTEGER,sportovec_id INTEGER,valid_from,valid_to,activated_at,
                source_order_item_id,external_payment_status,status);
            CREATE TABLE club_programs(id INTEGER PRIMARY KEY,name);
            CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno,prijmeni);
            CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni);
            CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code);
            CREATE TABLE staff_superadmins(trainer_id INTEGER);
            CREATE TABLE account_person_roles(account_id INTEGER,sportovec_id,relation_role,status,valid_from,valid_to);
            CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni,email_overeno);
            CREATE TABLE club_program_physical_teams(program_id INTEGER,team_id INTEGER);
            CREATE TABLE club_roster_members(sportovec_id INTEGER,team_id INTEGER,valid_from,valid_to,status);
            CREATE TABLE training_roster_links(plan_id INTEGER,team_id INTEGER);
            CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,datum,cas_od,cas_do,nazev,stav,sportoviste_id INTEGER);
            CREATE TABLE sportovist(id INTEGER PRIMARY KEY,nazev);
            INSERT INTO club_programs VALUES(1,'Kurz');
            INSERT INTO sportovci VALUES(1,'Eva','Test'),(2,'Jan','Test');
            INSERT INTO treneri VALUES(3,1),(4,1);
            INSERT INTO staff_user_positions VALUES(3,'registrar');
            INSERT INTO verejni_uzivatele VALUES(7,1,1),(8,1,1);
            INSERT INTO account_person_roles VALUES(7,1,'guardian','approved','2000',NULL),(7,2,'guardian','approved','2000',NULL);
            INSERT INTO club_program_offers VALUES(10,1,100,'2090-01-01','2090-06-30','Jaro','open');
            INSERT INTO club_program_enrollments VALUES(20,10,1,'2090-03-01','2090-06-30','2090-03-08 10:00:00',5,NULL,'active'),
                (21,10,2,'2090-04-01','2090-05-01','2090-03-09 08:00:00',NULL,'confirmed','active');
            INSERT INTO club_program_physical_teams VALUES(1,101);
            INSERT INTO club_roster_members VALUES(1,101,'2090-01-01',NULL,'active'),(2,101,'2090-04-08','2090-04-16','active');
            INSERT INTO sportovist VALUES(4,'Dráha');
            INSERT INTO planovane_treninky VALUES(1,'2090-03-08','09:00:00','10:00','Před přijetím','planovany',4),
                (2,'2090-03-09','09:00:00','10:00','Zrušený','zruseny',4),(3,'2090-03-15','11:30:00','12:30','První','planovany',4),
                (4,'2090-04-02','08:00:00','09:00','Před členstvím','planovany',4),(5,'2090-04-09','10:00:00','11:00','Přesun','planovany',4),
                (6,'2090-04-23','10:00:00','11:00','Po členství','planovany',4);
            INSERT INTO training_roster_links VALUES(1,101),(2,101),(3,101),(4,101),(5,101),(6,101);
            SQL);
        $migration = require dirname(__DIR__, 2) . '/migrations/20261205090000_program_first_visit.php';
        $migration['up']($this->db);
        $migration['up']($this->db);
        self::assertTrue($migration['verify']($this->db));
    }

    private function rows(): array
    {
        return array_column(firstVisitFamilyRows($this->db, 7), null, 'id');
    }

    public function testFamilyScheduleAndMembershipDates(): void
    {
        $rows = $this->rows();
        self::assertCount(2, $rows);
        $first = firstVisitSelectedPlan($rows[20], firstVisitCandidates($this->db, $rows[20]));
        self::assertSame('15. 3. 2090 · 11:30–12:30 · První · Dráha', firstVisitPlanLabel($first));
        self::assertSame([5], array_keys(firstVisitCandidates($this->db, $rows[21])));
        self::assertSame([], firstVisitFamilyRows($this->db, 8));
        $this->db->exec("UPDATE account_person_roles SET status='revoked' WHERE sportovec_id=1");
        self::assertSame([21], array_keys($this->rows()));
        $this->db->exec("UPDATE club_program_enrollments SET external_payment_status='revoked' WHERE id=21");
        self::assertSame([], $this->rows());
    }

    public function testSharedRosterManualChoiceAndWithdrawal(): void
    {
        $this->db->exec("INSERT INTO club_program_offers(id,program_id,team_id,starts_on,ends_on,name,status)
            VALUES(11,2,101,'2090-03-01','2090-06-30','Jiná nabídka','open')");
        $row = $this->rows()[20];
        self::assertNull(firstVisitSelectedPlan($row, firstVisitCandidates($this->db, $row)));
        $input = ['action' => 'plan','offer_id' => 10,'enrollment_id' => 20,'plan_id' => 5,'revision' => 0];
        firstVisitSave($this->db, 3, $input);
        $row = $this->rows()[20];
        self::assertEquals(5, firstVisitSelectedPlan($row, firstVisitCandidates($this->db, $row))['id']);
        $this->db->exec("UPDATE planovane_treninky SET stav='zruseny' WHERE id=5");
        self::assertNull(firstVisitSelectedPlan($row, firstVisitCandidates($this->db, $row)));
        $this->expectException(DomainException::class);
        firstVisitSave($this->db, 3, array_replace($input, ['revision' => 1]));
    }

    public function testInstructionsAreSharedEscapedAndProtectedAgainstStaleEdits(): void
    {
        $input = ['action' => 'instructions','offer_id' => 10,'revision' => 0,'visit_meeting' => 'Brána <A>',
            'visit_equipment' => 'Helma','visit_contact' => 'Sekretariát'];
        firstVisitSave($this->db, 3, $input);
        ob_start();
        firstVisitFamilySection($this->db, 7);
        $html = (string) ob_get_clean();
        self::assertStringContainsString('Brána &lt;A&gt;', $html);
        self::assertStringContainsString('Helma', $html);
        self::assertStringContainsString('Sekretariát', $html);
        $this->expectException(DomainException::class);
        firstVisitSave($this->db, 3, array_replace($input, ['visit_meeting' => 'Starý formulář']));
    }

    public function testFamilyCanReopenTheGuideAfterTheLessonAndAfterThePeriod(): void
    {
        $this->db->exec("UPDATE club_program_offers SET starts_on='2000-01-01',visit_meeting='Brána testu';
            UPDATE club_program_enrollments SET valid_from='2000-01-01',activated_at='2000-01-01' WHERE id=20;
            UPDATE club_roster_members SET valid_from='2000-01-01' WHERE sportovec_id=1;
            UPDATE planovane_treninky SET datum='2000-01-02',stav='evidovany' WHERE id=3");

        ob_start();
        firstVisitFamilySection($this->db, 7);
        $afterLesson = (string) ob_get_clean();
        self::assertStringContainsString('2. 1. 2000', $afterLesson);
        self::assertStringContainsString('Brána testu', $afterLesson);

        $this->db->exec("UPDATE club_program_offers SET ends_on='2001-01-01'");
        ob_start();
        firstVisitFamilySection($this->db, 7);
        $afterPeriod = (string) ob_get_clean();
        self::assertStringContainsString('id="prvni-navsteva"', $afterPeriod);
        self::assertStringContainsString('Můj účet → První návštěva', $afterPeriod);
        self::assertStringNotContainsString('Eva Test', $afterPeriod);
        self::assertStringNotContainsString('Brána testu', $afterPeriod);
    }

    public function testOutOfScopePlanIsRejected(): void
    {
        $this->expectException(DomainException::class);
        firstVisitSave($this->db, 3, ['action' => 'plan','offer_id' => 10,'enrollment_id' => 21,'plan_id' => 3,'revision' => 0]);
    }

    public function testOpenTasksDisappearOnlyAfterInstructionsAndPlanAreReady(): void
    {
        self::assertCount(2, firstVisitRegistrarPage($this->db, 10, 0, true)['rows']);
        firstVisitSave($this->db, 3, ['action' => 'instructions','offer_id' => 10,'revision' => 0,'visit_meeting' => 'Vchod',
            'visit_equipment' => 'Láhev','visit_contact' => 'Recepce']);
        self::assertSame([], firstVisitRegistrarPage($this->db, 10, 0, true)['rows']);
        $this->db->exec("UPDATE planovane_treninky SET stav='zruseny' WHERE id=5");
        self::assertSame([21], array_column(firstVisitRegistrarPage($this->db, 10, 0, true)['rows'], 'id'));
        $this->db->exec("UPDATE club_program_enrollments SET status='cancelled' WHERE id=21");
        self::assertSame([], firstVisitRegistrarPage($this->db, 10, 0, true)['rows']);
    }

    public function testSimultaneousLessonsAndMovedLesson(): void
    {
        $this->db->exec("INSERT INTO planovane_treninky VALUES(7,'2090-03-15','11:30:00','13:30','Druhý plán','planovany',4);
            INSERT INTO training_roster_links VALUES(7,101)");
        $row = $this->rows()[20];
        self::assertNull(firstVisitSelectedPlan($row, firstVisitCandidates($this->db, $row)));
        firstVisitSave($this->db, 3, ['action' => 'plan','offer_id' => 10,'enrollment_id' => 20,'plan_id' => 7,'revision' => 0]);
        $this->db->exec("UPDATE planovane_treninky SET datum='2090-03-16',cas_od='12:30:00' WHERE id=7");
        $row = $this->rows()[20];
        self::assertEquals('16. 3. 2090 · 12:30–13:30 · Druhý plán · Dráha', firstVisitPlanLabel(firstVisitSelectedPlan($row, firstVisitCandidates($this->db, $row))));
        $this->db->exec("UPDATE verejni_uzivatele SET email_overeno=0 WHERE id=7");
        self::assertSame([], $this->rows());
    }

    public function testNonRegistrarCannotAssignLesson(): void
    {
        $this->expectException(DomainException::class);
        firstVisitSave($this->db, 4, ['action' => 'plan','offer_id' => 10,'enrollment_id' => 21,'plan_id' => 5,'revision' => 0]);
    }
}
