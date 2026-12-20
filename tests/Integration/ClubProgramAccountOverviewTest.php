<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2).'/includes/club_program.php';
require_once dirname(__DIR__, 2).'/includes/club_program_external_payment.php';

final class ClubProgramAccountOverviewTest extends TestCase
{
    public function testPaidQuickRegistrationIsVisibleBeforeIdentityAndThenBecomesRosterEntry(): void
    {
        $pdo = $this->database();
        $rows = \clubProgramPendingOrderItems($pdo, 10);
        self::assertCount(1, $rows);
        self::assertSame('LOCALHOST dítě', $rows[0]['jmeno']);
        self::assertSame('identity_pending', \clubProgramAccountItemState($rows[0])['code']);
        self::assertFalse(\clubProgramAccountItemState($rows[0])['can_activate']);
        $pdo->exec("UPDATE verejni_uzivatele SET email_overeno=0 WHERE id=10");
        self::assertSame('email_pending', \clubProgramAccountItemState(\clubProgramPendingOrderItems($pdo, 10)[0])['code']);
        $pdo->exec("UPDATE verejni_uzivatele SET email_overeno=1 WHERE id=10");
        $pdo->exec("UPDATE account_person_claim_requests SET status='approved' WHERE id=50");
        $pdo->exec("UPDATE shop_order_items SET beneficiary_sportovec_id=100 WHERE id=1");
        $pdo->exec("INSERT INTO account_person_roles VALUES(10,100,'guardian','approved','2020-01-01',NULL)");
        self::assertTrue(\clubProgramAccountItemState(\clubProgramPendingOrderItems($pdo, 10)[0])['can_activate']);
        $pdo->exec("INSERT INTO club_program_enrollments VALUES(1,1,100,10,1,'active','2026-09-01','2027-01-31')");
        $pdo->exec("INSERT INTO club_roster_members VALUES(1,100,'active','shop','2026-09-01',NULL)");
        $row = \clubProgramPendingOrderItems($pdo, 10)[0];
        self::assertSame('active', \clubProgramAccountItemState($row)['code']);
        self::assertFalse(\clubProgramAccountItemState($row)['can_activate']);
        $history = \clubProgramEnrollmentsForAccount($pdo, 10);
        self::assertCount(1, $history);
        self::assertSame('LOCALHOST soupiska', $history[0]['team_name']);
        self::assertSame('2026-09-01', $history[0]['roster_valid_from']);
        self::assertNull($history[0]['roster_valid_to']);
        self::assertSame('Aktivní účast', \clubProgramAccountEnrollmentLabel($history[0], '2026-10-20'));
        $pdo->exec("UPDATE club_program_enrollments SET status='cancelled'");
        $pdo->exec("UPDATE club_roster_members SET status='removed',valid_to='2026-10-20'");
        self::assertSame('enrollment_cancelled', \clubProgramAccountItemState(\clubProgramPendingOrderItems($pdo, 10)[0])['code']);
        self::assertSame('Účast ukončena', \clubProgramAccountEnrollmentLabel(\clubProgramEnrollmentsForAccount($pdo, 10)[0]));
    }

    public function testOrdersAndPendingIdentityNamesNeverCrossAccountBoundary(): void
    {
        $pdo = $this->database();
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 11));
        $pdo->exec("UPDATE shop_order_items SET athlete_registration_request_id=51");
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 10));
        $pdo->exec("UPDATE shop_order_items SET athlete_registration_request_id=50,beneficiary_sportovec_id=101");
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 10), 'Own claimed name does not authorize access to a matched foreign athlete.');
        $pdo->exec("INSERT INTO account_person_roles VALUES(10,101,'guardian','revoked','2020-01-01',NULL)");
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 10));
        $pdo->exec("UPDATE account_person_roles SET status='approved',valid_to='2020-01-02'");
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 10));
        $pdo->exec("INSERT INTO club_program_enrollments VALUES(1,1,101,11,1,'active','2026-09-01','2027-01-31')");
        self::assertSame([], \clubProgramEnrollmentsForAccount($pdo, 10));
    }

    public function testCancelledQuickRegistrationRemainsVisibleWithHonestRefundState(): void
    {
        $pdo = $this->database();
        $pdo->exec("UPDATE account_person_claim_requests SET status='rejected' WHERE id=50");
        $pdo->exec("UPDATE shop_orders SET status='cancelled',payment_status='refund_required'");
        $rows = \clubProgramPendingOrderItems($pdo, 10);
        self::assertCount(1, $rows);
        self::assertSame('refund_required', \clubProgramAccountItemState($rows[0])['code']);
        self::assertFalse(\clubProgramAccountItemState($rows[0])['can_activate']);
        $pdo->exec("UPDATE shop_orders SET payment_status='refunded'");
        self::assertSame('refunded', \clubProgramAccountItemState(\clubProgramPendingOrderItems($pdo, 10)[0])['code']);
    }

    public function testOrderUsesItsOwnRosterPeriodInsteadOfUnrelatedMembershipHistory(): void
    {
        $pdo = $this->database();
        $pdo->exec('ALTER TABLE club_roster_members ADD COLUMN source_ref TEXT');
        $pdo->exec("UPDATE shop_order_items SET beneficiary_sportovec_id=100");
        $pdo->exec("INSERT INTO account_person_roles VALUES(10,100,'guardian','approved','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO club_program_enrollments VALUES(1,1,100,10,1,'active','2026-09-01','2027-01-31')");
        $pdo->exec("INSERT INTO club_roster_members VALUES
            (1,100,'removed','manual','2025-01-01','2025-12-31',NULL),
            (1,100,'active','shop','2026-09-01','2027-01-31','club_program_enrollment:1'),
            (1,100,'removed','shop','2026-01-01','2026-06-30','club_program_enrollment:2')");

        $rows = \clubProgramPendingOrderItems($pdo, 10);
        self::assertCount(1, $rows, 'One order item must not be multiplied by historical roster periods.');
        self::assertSame('active', \clubProgramAccountItemState($rows[0])['code']);
        self::assertCount(1, \clubProgramEnrollmentsForAccount($pdo, 10));

        $pdo->exec("UPDATE club_roster_members SET status='removed' WHERE source_ref='club_program_enrollment:1'");
        $pdo->exec("UPDATE club_roster_members SET status='active' WHERE source_ref='club_program_enrollment:2'");
        $rows = \clubProgramPendingOrderItems($pdo, 10);
        self::assertCount(1, $rows);
        self::assertSame('roster_review', \clubProgramAccountItemState($rows[0])['code'], 'An unrelated active interval cannot hide the ended interval of this enrollment.');
    }

    public function testInactiveOrUnverifiedViewerCannotReadMatchedPeopleThroughOldSession(): void
    {
        $pdo = $this->database();
        $pdo->exec("UPDATE shop_order_items SET beneficiary_sportovec_id=100");
        $pdo->exec("INSERT INTO account_person_roles VALUES(10,100,'guardian','approved','2020-01-01',NULL),(11,100,'guardian','approved','2020-01-01',NULL)");
        $pdo->exec("INSERT INTO club_program_enrollments VALUES(1,1,100,10,1,'active','2026-09-01','2027-01-31')");
        self::assertCount(1, \clubProgramPendingOrderItems($pdo, 10));
        self::assertCount(1, \clubProgramEnrollmentsForAccount($pdo, 10));
        self::assertCount(1, \clubProgramEnrollmentsForAccount($pdo, 11), 'A second approved guardian sees their child even when another account paid.');
        foreach (['aktivni', 'email_overeno'] as $column) {
            $pdo->exec("UPDATE verejni_uzivatele SET $column=0 WHERE id=10");
            self::assertSame([], \clubProgramPendingOrderItems($pdo, 10));
            self::assertSame([], \clubProgramEnrollmentsForAccount($pdo, 10));
            self::assertCount(1, \clubProgramEnrollmentsForAccount($pdo, 11), 'Payer deactivation must not hide a child from another valid guardian.');
            $pdo->exec("UPDATE verejni_uzivatele SET $column=1 WHERE id=10");
        }
    }

    public function testGuardiansSeeTheirChildrensEnrollmentsAndOnlyTheirOwnOrderCode(): void
    {
        $pdo = $this->externalDatabase();
        $rows = \clubProgramEnrollmentsForAccount($pdo, 10);
        self::assertEqualsCanonicalizing([1, 2], array_column($rows, 'id'));
        $children = array_column($rows, null, 'sportovec_id');
        self::assertSame('LOCALHOST-NEPLATIT', $children[100]['public_code']);
        self::assertNull($children[102]['public_code']);
        self::assertSame('confirmed', $children[102]['external_payment_status']);
        foreach (['account_id', 'external_payment_confirmed_by_trainer_id', 'external_payment_reference', 'external_payment_note'] as $private) {
            self::assertArrayNotHasKey($private, $children[102]);
        }
        self::assertStringNotContainsString('SOUKROMY-DOKLAD', json_encode($rows, JSON_THROW_ON_ERROR));
        self::assertSame([2], array_column(\clubProgramEnrollmentsForAccount($pdo, 11), 'id'));
        self::assertSame([], \clubProgramEnrollmentsForAccount($pdo, 12));
        $pdo->exec("INSERT INTO account_person_roles VALUES(11,100,'guardian','approved','2020-01-01',NULL)");
        $guardianRows = \clubProgramEnrollmentsForAccount($pdo, 11);
        self::assertEqualsCanonicalizing([1, 2], array_column($guardianRows, 'id'));
        self::assertNull(array_column($guardianRows, null, 'id')[1]['public_code']);
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 11));
        $pdo->exec("UPDATE account_person_roles SET status='revoked' WHERE account_id=10 AND sportovec_id=100");
        self::assertSame([2], array_column(\clubProgramEnrollmentsForAccount($pdo, 10), 'id'));
        $pdo->exec("UPDATE account_person_roles SET valid_to='2020-01-02' WHERE account_id=10 AND sportovec_id=102");
        self::assertSame([], \clubProgramEnrollmentsForAccount($pdo, 10));
        self::assertCount(2, \clubProgramEnrollmentsForAccount($pdo, 11));
        $pdo->exec('UPDATE verejni_uzivatele SET email_overeno=0 WHERE id=11');
        self::assertSame([], \clubProgramEnrollmentsForAccount($pdo, 11));
    }

    public function testOrderlessCoverageUsesOnlyPhysicalTeamsAndTheEnrollmentPeriod(): void
    {
        $pdo = $this->externalDatabase();
        $external = static function () use ($pdo): array {
            $rows = \clubProgramEnrollmentsForAccount($pdo, 11);
            self::assertCount(1, $rows);
            return $rows[0];
        };
        $row = $external();
        self::assertTrue($row['is_external']);
        self::assertSame('full', $row['roster_coverage']);
        self::assertSame(['Dráha'], array_column($row['roster_periods'], 'team_name'));
        self::assertSame('Aktivní účast', \clubProgramAccountEnrollmentLabel($row, '2026-10-20'));

        $pdo->exec("UPDATE club_roster_members SET valid_to='2026-10-10' WHERE id=2");
        $pdo->exec("INSERT INTO club_roster_members VALUES
            (3,102,'active','manual','2026-10-15','2027-01-31',NULL,3),
            (1,102,'active','manual','2020-01-01',NULL,NULL,4),
            (2,102,'active','manual','2027-02-01',NULL,NULL,5)");
        $row = $external();
        self::assertSame('review', $row['roster_coverage'], 'Two intervals with a gap cannot cover the full enrollment.');
        $periods = array_column($row['roster_periods'], null, 'team_name');
        self::assertEqualsCanonicalizing(['Dráha','Hala'], array_keys($periods));
        self::assertSame('2026-10-10', $periods['Dráha']['valid_to']);
        self::assertSame('2026-10-15', $periods['Hala']['valid_from']);
        $pdo->exec("UPDATE club_roster_members SET team_id=2,valid_from='2026-10-11' WHERE id=3");
        $row = $external();
        self::assertSame('full', $row['roster_coverage'], 'Consecutive intervals prove continuous coverage in the same team.');
        self::assertSame(['Dráha'], array_column($row['roster_periods'], 'team_name'));
        $pdo->exec("UPDATE club_roster_members SET valid_to=NULL WHERE id=2");
        $pdo->exec("UPDATE club_roster_members SET team_id=3,valid_from='2026-09-01' WHERE id=3");
        self::assertSame('review', $external()['roster_coverage'], 'Two concurrent physical teams require review.');
        $pdo->exec('DELETE FROM club_roster_members WHERE id IN (2,3)');
        $row = $external();
        self::assertSame('review', $row['roster_coverage']);
        self::assertSame([], $row['roster_periods'], 'Later membership and the nonphysical sales group do not prove this period.');
    }

    public function testPaymentRevocationAndPaperAdmissionPreserveTheirOwnMeaning(): void
    {
        $pdo = $this->externalDatabase();
        $row = \clubProgramEnrollmentsForAccount($pdo, 11)[0];
        self::assertStringContainsString('potvrdil klub', \clubProgramAccountExternalPaymentLabel($row));
        \clubExternalPaymentSave($pdo, 7, 1, 102, 'revoke', '', '', '', 'Oprava pouze pro hospodáře');
        $row = \clubProgramEnrollmentsForAccount($pdo, 11)[0];
        self::assertSame('active', $row['status']);
        self::assertSame('revoked', $row['external_payment_status']);
        self::assertStringContainsString('neplatí', \clubProgramAccountExternalPaymentLabel($row));
        $pdo->exec("UPDATE club_program_enrollments SET external_payment_status='unconfirmed' WHERE id=2");
        $row = \clubProgramEnrollmentsForAccount($pdo, 11)[0];
        self::assertTrue($row['is_external']);
        self::assertSame('unconfirmed', $row['external_payment_status']);
        self::assertSame('Aktivní účast', \clubProgramAccountEnrollmentLabel($row, '2026-10-20'));

        $pdo->exec(<<<'SQL'
            INSERT INTO club_program_offers(id,program_id,product_id,variant_id,team_id,name,code,status,starts_on,ends_on)
                VALUES(2,1,1,2,1,'Další období','DALSI','active','2027-02-01','2027-06-30');
            INSERT INTO shop_orders VALUES(2,NULL,'PAPER-PRIVATE-CODE','paid','processing','2027-01-10');
            INSERT INTO shop_order_items VALUES(2,2,1,2,102,NULL,1,'Papírové přijetí',10000,'CZK');
            INSERT INTO club_program_enrollments(id,offer_id,sportovec_id,account_id,source_order_item_id,status,
                valid_from,valid_to,external_payment_status)
                VALUES(3,2,102,NULL,2,'active','2027-02-01','2027-06-30','revoked');
            INSERT INTO club_roster_members VALUES(1,102,'active','shop','2027-02-01','2027-06-30','club_program_enrollment:3',3);
            SQL);
        $rows = \clubProgramEnrollmentsForAccount($pdo, 11);
        self::assertEqualsCanonicalizing([2,3], array_column($rows, 'id'));
        $paper = array_column($rows, null, 'id')[3];
        self::assertFalse($paper['is_external'], 'An order item from a paper admission can have no payer account.');
        self::assertNull($paper['public_code']);
        self::assertNull($paper['external_payment_status']);
        self::assertEmpty(\clubProgramAccountExternalPaymentLabel($paper));
        self::assertSame('Aktivováno pro budoucí období', \clubProgramAccountEnrollmentLabel($paper, '2027-01-31'));
        self::assertSame('Období skončilo', \clubProgramAccountEnrollmentLabel($paper, '2027-07-01'));
        self::assertSame([], \clubProgramPendingOrderItems($pdo, 11));
    }

    public function testNewOrderForAnOrderlessActiveEnrollmentRequiresClubReview(): void
    {
        $pdo = $this->externalDatabase();
        $pdo->exec("INSERT INTO shop_orders VALUES(2,10,'LOCALHOST-DUPLICATE','paid','processing','2026-10-25')");
        $pdo->exec("INSERT INTO shop_order_items VALUES(2,2,1,1,102,NULL,1,'PROGRAM',10000,'CZK')");
        $items = array_column(\clubProgramPendingOrderItems($pdo, 10), null, 'order_item_id');
        self::assertSame(1, (int)$items[2]['duplicate_enrollment']);
        self::assertSame('duplicate_enrollment', \clubProgramAccountItemState($items[2])['code']);
        self::assertFalse(\clubProgramAccountItemState($items[2])['can_activate']);
        self::assertSame(0, (int)$items[1]['duplicate_enrollment'], 'The linked order is not a duplicate of itself.');
        self::assertCount(2, \clubProgramEnrollmentsForAccount($pdo, 10));
        $pdo->exec("UPDATE club_program_enrollments SET status='cancelled' WHERE id=2");
        $items = array_column(\clubProgramPendingOrderItems($pdo, 10), null, 'order_item_id');
        self::assertSame(0, (int)$items[2]['duplicate_enrollment']);
    }

    public function testActivationActionIsSuppressedForEveryKnownBlockingState(): void
    {
        $ready = [
            'payment_status' => 'paid', 'order_status' => 'processing', 'request_status' => 'approved',
            'enrollment_id' => null, 'account_active' => 1, 'email_overeno' => 1, 'beneficiary_sportovec_id' => 100,
            'line_amount_minor' => 10000, 'quantity' => 1, 'offer_status' => 'active', 'terms_valid' => true,
        ];
        self::assertTrue(\clubProgramAccountItemState($ready)['can_activate']);
        foreach ([
            ['payment_status' => 'pending','order_status' => 'placed'],
            ['payment_status' => 'refund_required'], ['payment_status' => 'refunded'],
            ['order_status' => 'cancelled'], ['payment_status' => 'cancelled'],
            ['request_status' => 'rejected'], ['request_status' => 'cancelled'],
            ['account_active' => 0], ['email_overeno' => 0], ['beneficiary_sportovec_id' => null],
            ['offer_status' => 'closed'], ['quantity' => 2], ['line_amount_minor' => -1],
            ['terms_valid' => false], ['duplicate_enrollment' => 1],
            ['roster_status' => 'removed','roster_source' => 'manual'],
            ['order_status' => 'placed'],
            ['enrollment_id' => 1,'enrollment_status' => 'cancelled'],
            ['enrollment_id' => 1,'enrollment_status' => 'active','roster_status' => 'removed'],
            ['enrollment_id' => 1,'enrollment_status' => 'active','roster_status' => 'active'],
        ] as $overrides) {
            self::assertFalse(\clubProgramAccountItemState(array_replace($ready, $overrides))['can_activate'], json_encode($overrides));
        }
        self::assertTrue(\clubProgramAccountItemState(array_replace($ready, ['line_amount_minor' => 0,'payment_status' => 'pending','order_status' => 'placed']))['can_activate']);
        self::assertSame('payment_pending', \clubProgramAccountItemState(array_replace($ready, ['payment_status' => 'pending']))['code']);
        self::assertSame('Období skončilo', \clubProgramAccountEnrollmentLabel([
            'status' => 'active', 'valid_from' => '2025-01-01', 'valid_to' => '2025-02-01', 'roster_status' => 'active',
        ], '2026-10-20'));
        self::assertSame('Aktivováno pro budoucí období', \clubProgramAccountEnrollmentLabel([
            'status' => 'active', 'valid_from' => '2027-01-01', 'valid_to' => '2027-02-01', 'roster_status' => 'active',
        ], '2026-10-20'));
    }

    public function testOrderedScheduleIsVisibleWhilePaymentWaitsWithoutGrantingEnrollment(): void
    {
        $pdo = $this->database();
        $pdo->exec('CREATE TABLE club_program_schedule_slots('
            . 'id INTEGER PRIMARY KEY,program_id INTEGER,weekday INTEGER,starts_at TEXT,ends_at TEXT,'
            . 'location_name TEXT,sort_order INTEGER,valid_from TEXT,valid_to TEXT)');
        $pdo->exec("INSERT INTO club_program_schedule_slots VALUES(1,1,2,'16:00','17:00','LOCALHOST hala',1,'2026-09-01','2027-01-31')");
        $pdo->exec("UPDATE shop_orders SET status='placed',payment_status='pending' WHERE id=1");
        $item = \clubProgramPendingOrderItems($pdo, 10)[0];
        self::assertSame('payment_pending', \clubProgramAccountItemState($item)['code']);
        self::assertCount(1, \clubProgramOrderedSchedule($pdo, $item));
        self::assertSame(0, (int)$pdo->query('SELECT COUNT(*) FROM club_program_enrollments')->fetchColumn());
        $item['order_status'] = 'cancelled';
        self::assertSame([], \clubProgramOrderedSchedule($pdo, $item));
    }

    private function externalDatabase(): PDO
    {
        $pdo = $this->database();
        $pdo->exec(<<<'SQL'
            ALTER TABLE club_roster_members ADD COLUMN source_ref TEXT;
            ALTER TABLE club_roster_members ADD COLUMN id INTEGER;
            ALTER TABLE club_program_offers ADD COLUMN capacity INTEGER;
            ALTER TABLE club_program_enrollments ADD COLUMN active_token TEXT;
            ALTER TABLE club_program_enrollments ADD COLUMN activated_at TEXT;
            ALTER TABLE club_program_enrollments ADD COLUMN external_payment_status TEXT NOT NULL DEFAULT 'unconfirmed';
            ALTER TABLE club_program_enrollments ADD COLUMN external_payment_confirmed_at TEXT;
            ALTER TABLE club_program_enrollments ADD COLUMN external_payment_confirmed_by_trainer_id INTEGER;
            ALTER TABLE club_program_enrollments ADD COLUMN external_payment_reference TEXT;
            ALTER TABLE club_program_enrollments ADD COLUMN external_payment_note TEXT;
            CREATE TABLE club_program_physical_teams(program_id INTEGER,team_id INTEGER);
            CREATE TABLE club_program_enrollment_events(id INTEGER PRIMARY KEY,offer_id INTEGER,enrollment_id INTEGER,
                actor_type TEXT,actor_id INTEGER,action TEXT,payload_json TEXT);
            CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INTEGER);
            CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code TEXT);
            INSERT INTO treneri VALUES(7,1);
            INSERT INTO staff_user_positions VALUES(7,'finance_manager');
            INSERT INTO club_teams VALUES(2,'Dráha'),(3,'Hala');
            INSERT INTO club_program_physical_teams VALUES(1,2),(1,3);
            INSERT INTO sportovci VALUES(102,'Druhé dítě','LOCALHOST');
            INSERT INTO verejni_uzivatele VALUES(12,1,1);
            INSERT INTO account_person_roles VALUES(10,100,'guardian','approved','2020-01-01',NULL),
                (10,102,'guardian','approved','2020-01-01',NULL),(11,102,'guardian','approved','2020-01-01',NULL),
                (12,102,'guardian','pending','2020-01-01',NULL);
            UPDATE shop_order_items SET beneficiary_sportovec_id=100 WHERE id=1;
            INSERT INTO club_program_enrollments(id,offer_id,sportovec_id,account_id,source_order_item_id,status,valid_from,valid_to)
                VALUES(1,1,100,10,1,'active','2026-09-01','2027-01-31');
            INSERT INTO club_roster_members VALUES(1,100,'active','shop','2026-09-01','2027-01-31','club_program_enrollment:1',1),
                (2,102,'active','manual','2026-09-01',NULL,NULL,2);
            SQL);
        $created = \clubExternalPaymentSave($pdo, 7, 1, 102, 'confirm', '2026-09-01', '2027-01-31', 'SOUKROMY-DOKLAD', 'Interní ověření');
        self::assertTrue($created['created']);
        return $pdo;
    }

    private function database(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        foreach ([
            'verejni_uzivatele(id INTEGER PRIMARY KEY,aktivni INTEGER,email_overeno INTEGER)',
            'shop_orders(id INTEGER PRIMARY KEY,account_id INTEGER,public_code TEXT,payment_status TEXT,status TEXT,created_at TEXT)',
            'shop_order_items(id INTEGER PRIMARY KEY,order_id INTEGER,product_id INTEGER,variant_id INTEGER,'
                . 'beneficiary_sportovec_id INTEGER,athlete_registration_request_id INTEGER,quantity INTEGER,'
                . 'product_name_snapshot TEXT,line_amount_minor INTEGER,currency TEXT)',
            'club_programs(id INTEGER PRIMARY KEY,name TEXT)',
            'club_program_offers(id INTEGER PRIMARY KEY,program_id INTEGER,product_id INTEGER,variant_id INTEGER,team_id INTEGER,name TEXT,code TEXT,status TEXT,starts_on TEXT,ends_on TEXT)',
            'club_teams(id INTEGER PRIMARY KEY,name TEXT)',
            'sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT)',
            'account_person_roles(account_id INTEGER,sportovec_id INTEGER,relation_role TEXT,status TEXT,valid_from TEXT,valid_to TEXT)',
            'account_person_claim_requests(id INTEGER PRIMARY KEY,account_id INTEGER,status TEXT,claimed_jmeno TEXT,claimed_prijmeni TEXT)',
            'club_program_enrollments(id INTEGER PRIMARY KEY,offer_id INTEGER,sportovec_id INTEGER,account_id INTEGER,source_order_item_id INTEGER,status TEXT,valid_from TEXT,valid_to TEXT)',
            'club_roster_members(team_id INTEGER,sportovec_id INTEGER,status TEXT,source TEXT,valid_from TEXT,valid_to TEXT)',
        ] as $table) {
            $pdo->exec('CREATE TABLE '.$table);
        }
        $pdo->exec("INSERT INTO verejni_uzivatele VALUES(10,1,1),(11,1,1)");
        $pdo->exec("INSERT INTO shop_orders VALUES(1,10,'LOCALHOST-NEPLATIT','paid','processing','2026-10-20')");
        $pdo->exec("INSERT INTO shop_order_items VALUES(1,1,1,1,NULL,50,1,'LOCALHOST kroužek',10000,'CZK')");
        $pdo->exec("INSERT INTO club_programs VALUES(1,'LOCALHOST program')");
        $pdo->exec("INSERT INTO club_program_offers VALUES(1,1,1,1,1,'Období','LOCALHOST','active','2026-09-01','2027-01-31')");
        $pdo->exec("INSERT INTO club_teams VALUES(1,'LOCALHOST soupiska')");
        $pdo->exec("INSERT INTO sportovci VALUES(100,'LOCALHOST dítě','NEPLATIT'),(101,'Cizí dítě','Soukromé')");
        $pdo->exec("INSERT INTO account_person_claim_requests VALUES(50,10,'pending','LOCALHOST dítě','NEPLATIT'),(51,11,'pending','Cizí žádost','Soukromé')");
        return $pdo;
    }
}
