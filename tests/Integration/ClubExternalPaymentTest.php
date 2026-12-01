<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/club_program_external_payment.php';

final class ClubExternalPaymentTest extends TestCase
{
    public function testMigrationPreservesExistingEnrollmentAndAllowsOrderlessOne(): void
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('CREATE TABLE club_program_enrollments(id INTEGER PRIMARY KEY AUTOINCREMENT,source_order_item_id INTEGER NOT NULL UNIQUE)');
        $pdo->exec('CREATE INDEX enrollment_source_idx ON club_program_enrollments(source_order_item_id)');
        $pdo->exec('CREATE TABLE dependent(enrollment_id INTEGER REFERENCES club_program_enrollments(id))');
        $pdo->exec('INSERT INTO club_program_enrollments(source_order_item_id) VALUES(31)');
        $pdo->exec('INSERT INTO dependent VALUES(1)');
        $migration = require dirname(__DIR__, 2) . '/migrations/20261201120000_makeup_external_payment.php';
        $migration['up']($pdo);
        $migration['up']($pdo);
        self::assertTrue($migration['verify']($pdo));
        $pdo->exec('INSERT INTO club_program_enrollments(source_order_item_id) VALUES(NULL)');
        self::assertSame(31, (int) $pdo->query('SELECT source_order_item_id FROM club_program_enrollments WHERE id=1')->fetchColumn());
        self::assertSame(1, (int) $pdo->query('SELECT enrollment_id FROM dependent')->fetchColumn());
        self::assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM pragma_foreign_key_check')->fetchColumn());
    }

    public function testFinanceManagerConfirmsCorrectsAndRevokesWithAudit(): void
    {
        $pdo = $this->fixture();
        $confirmed = \clubExternalPaymentSave($pdo, 7, 11, 42, 'confirm', '', '', 'VS 123', 'Převod mimo KIS');
        self::assertSame(['id' => 3, 'created' => false, 'status' => 'confirmed'], $confirmed);
        self::assertSame('confirmed', $pdo->query('SELECT external_payment_status FROM club_program_enrollments')->fetchColumn());
        self::assertSame(7, (int) $pdo->query('SELECT external_payment_confirmed_by_trainer_id FROM club_program_enrollments')->fetchColumn());
        \clubExternalPaymentSave($pdo, 7, 11, 42, 'confirm', '', '', 'Doklad 77', 'Oprava reference');
        self::assertSame('Doklad 77', $pdo->query('SELECT external_payment_reference FROM club_program_enrollments')->fetchColumn());
        \clubExternalPaymentSave($pdo, 7, 11, 42, 'revoke', '', '', '', 'Platba byla vrácena');
        self::assertSame('revoked', $pdo->query('SELECT external_payment_status FROM club_program_enrollments')->fetchColumn());
        self::assertSame(3, (int) $pdo->query('SELECT COUNT(*) FROM club_program_enrollment_events')->fetchColumn());
        self::assertSame('external_payment_revoke', $pdo->query('SELECT action FROM club_program_enrollment_events ORDER BY id DESC LIMIT 1')->fetchColumn());
    }

    public function testParentOrAthleteCannotConfirmPayment(): void
    {
        $pdo = $this->fixture();
        try {
            \clubExternalPaymentSave($pdo, 42, 11, 42, 'confirm', '', '', 'VS 123', '');
            self::fail('Unprivileged actor was accepted.');
        } catch (\ClubExternalPaymentException) {
            self::assertSame('unconfirmed', $pdo->query('SELECT external_payment_status FROM club_program_enrollments')->fetchColumn());
            self::assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM club_program_enrollment_events')->fetchColumn());
        }
    }

    public function testOrderlessEnrollmentNeedsExistingActiveRosterAndDoesNotDuplicate(): void
    {
        $pdo = $this->fixture();
        $pdo->exec('ALTER TABLE club_program_offers ADD COLUMN team_id INTEGER');
        $pdo->exec('ALTER TABLE club_program_offers ADD COLUMN starts_on TEXT');
        $pdo->exec('ALTER TABLE club_program_offers ADD COLUMN ends_on TEXT');
        $pdo->exec('ALTER TABLE club_program_offers ADD COLUMN capacity INTEGER');
        $pdo->exec("INSERT INTO club_program_offers(id,status,team_id,starts_on,ends_on) VALUES(12,'active',5,'2026-09-01','2027-06-30')");
        $pdo->exec('INSERT INTO sportovci VALUES(43)');
        foreach (['account_id INTEGER', 'source_order_item_id INTEGER', 'active_token TEXT', 'valid_from TEXT',
            'valid_to TEXT', 'activated_at TEXT'] as $column) {
            $pdo->exec('ALTER TABLE club_program_enrollments ADD COLUMN ' . $column);
        }
        $pdo->exec('CREATE TABLE club_roster_members(id INTEGER PRIMARY KEY,team_id INTEGER,sportovec_id INTEGER,status TEXT,valid_from TEXT,valid_to TEXT)');
        try {
            \clubExternalPaymentSave($pdo, 7, 12, 43, 'confirm', '2026-09-01', '2027-06-30', 'Doklad 12', '');
            self::fail('Orderless enrollment without roster was accepted.');
        } catch (\ClubExternalPaymentException) {
            self::assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM club_program_enrollment_events')->fetchColumn());
        }
        $pdo->exec("INSERT INTO club_roster_members VALUES(1,5,43,'active','2026-09-01',NULL)");
        $result = \clubExternalPaymentSave($pdo, 7, 12, 43, 'confirm', '2026-09-01', '2027-06-30', 'Doklad 12', '');
        self::assertTrue($result['created']);
        self::assertNull($pdo->query('SELECT source_order_item_id FROM club_program_enrollments WHERE offer_id=12')->fetchColumn());
        self::assertSame(2, (int) $pdo->query('SELECT COUNT(*) FROM club_program_enrollment_events')->fetchColumn());
        $again = \clubExternalPaymentSave($pdo, 7, 12, 43, 'confirm', '', '', 'Doklad 12', 'Ověřeno');
        self::assertFalse($again['created']);
        self::assertSame(1, (int) $pdo->query('SELECT COUNT(*) FROM club_program_enrollments WHERE offer_id=12')->fetchColumn());
    }

    private function fixture(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INTEGER)');
        $pdo->exec('CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code TEXT)');
        $pdo->exec('CREATE TABLE staff_superadmins(trainer_id INTEGER)');
        $pdo->exec("INSERT INTO treneri VALUES(7,1)");
        $pdo->exec("INSERT INTO staff_user_positions VALUES(7,'finance_manager')");
        $pdo->exec('CREATE TABLE club_program_offers(id INTEGER PRIMARY KEY,status TEXT)');
        $pdo->exec("INSERT INTO club_program_offers VALUES(11,'active')");
        $pdo->exec('CREATE TABLE sportovci(id INTEGER PRIMARY KEY)');
        $pdo->exec('INSERT INTO sportovci VALUES(42)');
        $pdo->exec("CREATE TABLE club_program_enrollments(id INTEGER PRIMARY KEY,offer_id INTEGER,sportovec_id INTEGER,status TEXT,"
            . "external_payment_status TEXT NOT NULL DEFAULT 'unconfirmed',external_payment_confirmed_at TEXT,"
            . 'external_payment_confirmed_by_trainer_id INTEGER,external_payment_reference TEXT,external_payment_note TEXT)');
        $pdo->exec("INSERT INTO club_program_enrollments(id,offer_id,sportovec_id,status) VALUES(3,11,42,'active')");
        $pdo->exec('CREATE TABLE club_program_enrollment_events(id INTEGER PRIMARY KEY AUTOINCREMENT,offer_id INTEGER,enrollment_id INTEGER,'
            . 'actor_type TEXT,actor_id INTEGER,action TEXT,payload_json TEXT,created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
        return $pdo;
    }
}
