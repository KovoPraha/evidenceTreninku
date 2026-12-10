<?php

declare(strict_types=1);

namespace Tests\Integration;

use DomainException;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/staff_account_lifecycle.php';
require_once dirname(__DIR__, 2) . '/includes/auth_session.php';

final class StaffSystemAdminTest extends TestCase
{
    private PDO $db;

    protected function setUp(): void
    {
        $this->db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->db->exec('PRAGMA foreign_keys=ON');
        $this->db->exec("CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT,email TEXT,heslo TEXT,
            role TEXT,aktivni INT DEFAULT 1,session_version INT DEFAULT 1)");
        $this->db->exec("CREATE TABLE opravneni(klic TEXT,min_role TEXT)");
        $hash = \trainer_password_hash('LOCALHOST staff test password');
        $insert = $this->db->prepare('INSERT INTO treneri (jmeno,email,heslo,role) VALUES(?,?,?,?)');
        foreach (['admin', 'trener', 'admin', 'trener'] as $index => $role) {
            $id = $index + 1;
            $insert->execute(['Test ' . $id, "staff$id@example.invalid", $hash, $role]);
        }
        foreach (['20260821150000_staff_workspaces.php', '20260822180000_staff_account_events.php'] as $file) {
            $migration = require dirname(__DIR__, 2) . '/migrations/' . $file;
            $migration['up']($this->db);
        }
        // Keep account 1's existing explicit grant. Accounts 3 and 4 represent current ordinary and delegated admins.
        $this->db->exec("DELETE FROM staff_superadmins WHERE trainer_id=3");
        $this->db->exec("DELETE FROM staff_user_positions WHERE trainer_id=3 AND position_code<>'coach'");
        $this->db->exec("UPDATE staff_user_positions SET is_default=1 WHERE trainer_id=3 AND position_code='coach'");
        $this->db->exec("INSERT INTO staff_user_positions (trainer_id,position_code,is_default) VALUES(4,'system_admin',1)");
        $this->login(1);
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    public function testCreateSuperadminAndSignInWithAllWorkspaces(): void
    {
        $id = $this->save(0, 'superadmin');
        $account = \staffAccessAccount($this->db, $id);
        self::assertSame('admin', $account['role']);
        self::assertSame(1, (int)$account['session_version']);
        self::assertTrue(\staffAccessSnapshot($this->db, $id)['superadmin']);
        $this->login($id);
        self::assertEqualsCanonicalizing(\staffPositionCodes(), \staffAvailablePositions());
        self::assertTrue(\staffAccessActor($this->db, $id, true));
        $event = $this->db->query("SELECT * FROM staff_position_assignment_events WHERE trainer_id=$id")->fetch(PDO::FETCH_ASSOC);
        self::assertSame(1, (int)$event['actor_trainer_id']);
        self::assertSame('superadmin_granted', $event['action']);
        self::assertNotEmpty($event['created_at']);
        self::assertFalse(json_decode($event['before_json'], true)['superadmin']);
        self::assertTrue(json_decode($event['after_json'], true)['superadmin']);
    }

    public function testPromotionAndDemotionRevokeSessionsAndKeepOnlyConfirmedDelegations(): void
    {
        $this->db->exec("INSERT INTO staff_user_positions(trainer_id,position_code,is_default) VALUES(2,'registrar',0),(2,'finance_manager',0)");
        $this->save(2, 'superadmin');
        self::assertTrue(\staffAccessSnapshot($this->db, 2)['superadmin']);
        $_SESSION = ['trener_id' => 2, 'trener_session_version' => 1];
        self::assertFalse(\auth_session_validate($this->db));
        $this->login(2);
        self::assertTrue(\staffCanUsePosition('system_admin'));
        $this->login(1);
        $this->save(2, 'admin', ['finance_manager']);
        self::assertFalse(\staffAccessSnapshot($this->db, 2)['superadmin']);
        self::assertSame(3, (int)\staffAccessAccount($this->db, 2)['session_version']);
        self::assertEqualsCanonicalizing(
            [...\staffAccountRolePositions('admin'), 'finance_manager'],
            array_column(\staffAccessSnapshot($this->db, 2)['positions'], 'position_code')
        );
        $this->save(2, 'trener');
        self::assertSame(['coach'], array_column(\staffAccessSnapshot($this->db, 2)['positions'], 'position_code'));
        self::assertSame('trener', \staffAccessAccount($this->db, 2)['role']);
    }

    public function testOrdinaryAndDelegatedAdministratorsCannotMutateSystemAccess(): void
    {
        $this->login(3, 'coach');
        self::assertFalse(\staffCanUsePosition('system_admin'));
        $this->assertDenied(fn () => $this->save(0, 'superadmin'));

        $this->login(4);
        self::assertFalse(\staffAccessActor($this->db, 4));
        $ordinary = $this->save(0, 'trener');
        self::assertFalse(\staffAccessSnapshot($this->db, $ordinary)['superadmin']);
        $this->assertDenied(fn () => $this->save(2, 'admin'));
        $this->assertDenied(fn () => $this->save(1, 'superadmin', [], 'Unrelated new credential 46'));
        $this->assertDenied(fn () => \staffAccountSetActive($this->db, 1, 4, false, 'LOCALHOST test', true));
        $this->assertDenied(fn () => \staffAccessChangePositions($this->db, 2, 4, ['system_admin'], 'system_admin', 'LOCALHOST test', true));
    }

    public function testInactiveGrantDoesNotAllowLastActiveGrantToBeRemoved(): void
    {
        $id = $this->save(0, 'superadmin');
        \staffAccountSetActive($this->db, $id, 1, false, 'LOCALHOST test deactivate', true);
        $this->assertDenied(fn () => $this->save(1, 'admin'));
        self::assertTrue(\staffAccessSnapshot($this->db, 1)['superadmin']);
    }

    public function testStaleActorCannotWriteAfterRevocation(): void
    {
        $id = $this->save(0, 'superadmin');
        $this->login($id);
        $stale = $_SESSION;
        $this->login(1);
        $this->save($id, 'admin');
        $_SESSION = $stale;
        $this->assertDenied(fn () => $this->save(2, 'superadmin'));
    }

    public function testAuditFailureRollsBackRoleAndRevocation(): void
    {
        $this->db->exec("CREATE TRIGGER reject_staff_audit BEFORE INSERT ON staff_account_events
            BEGIN SELECT RAISE(ABORT, 'audit unavailable'); END");
        try {
            $this->save(2, 'superadmin');
            self::fail('Audit failure must roll back the role change.');
        } catch (PDOException) {
            self::assertSame('trener', \staffAccessAccount($this->db, 2)['role']);
            self::assertSame(1, (int)\staffAccessAccount($this->db, 2)['session_version']);
            self::assertFalse(\staffAccessSnapshot($this->db, 2)['superadmin']);
            self::assertSame(0, (int)$this->db->query('SELECT COUNT(*) FROM staff_position_assignment_events')->fetchColumn());
        }
    }

    public function testOrdinaryEditKeepsExistingAssignmentsAndGrantAttribution(): void
    {
        $this->db->exec("INSERT INTO staff_user_positions(trainer_id,position_code,is_default) VALUES(2,'finance_manager',0)");
        $before = \staffAccessSnapshot($this->db, 2);
        $this->save(2, 'trener');
        self::assertSame($before, \staffAccessSnapshot($this->db, 2));

        $id = $this->save(0, 'superadmin');
        $this->save($id, 'superadmin');
        self::assertSame(1, (int)$this->db->query("SELECT COUNT(*) FROM staff_position_assignment_events WHERE trainer_id=$id")->fetchColumn());
        self::assertSame(1, (int)$this->db->query("SELECT granted_by_trainer_id FROM staff_superadmins WHERE trainer_id=$id")->fetchColumn());
    }

    private function assertDenied(callable $change): void
    {
        try {
            $change();
            self::fail('The service should deny this authorization change.');
        } catch (DomainException) {
            self::assertFalse($this->db->inTransaction());
        }
    }

    private function login(int $id, string $position = 'system_admin'): void
    {
        $_SESSION = ['trener_id' => $id,
            'trener_session_version' => (int)\staffAccessAccount($this->db, $id)['session_version'],
            'staff_active_position' => $position];
        \auth_session_refresh_trainer_authorization($this->db, $id);
    }

    private function save(int $id, string $role, array $retain = [], string $password = ''): int
    {
        $account = $id > 0 ? \staffAccessAccount($this->db, $id) : null;
        return \staffAccountSave(
            $this->db,
            $id,
            (int)$_SESSION['trener_id'],
            $account['jmeno'] ?? 'New account',
            $account['email'] ?? 'new@example.invalid',
            $account === null ? 'LOCALHOST new staff password' : $password,
            $role,
            $retain,
            $account === null ? null : (int)$account['session_version'],
            'LOCALHOST test role',
            true
        );
    }
}
