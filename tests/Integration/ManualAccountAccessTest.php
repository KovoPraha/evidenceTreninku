<?php

declare(strict_types=1);

namespace Tests\Integration;

use ManualAccountAccessException;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/manual_account_access.php';
require_once dirname(__DIR__, 2) . '/includes/unified_account.php';

final class ManualAccountAccessTest extends TestCase
{
    private const TEMPORARY = 'Temporary fixture password 037!';
    private const PERMANENT = 'Private fixture password 163!';
    private const REASON = 'Držitel ověřen při osobním kontaktu.';

    private PDO $pdo;
    private array $originalSession;

    protected function setUp(): void
    {
        $this->originalSession = $_SESSION ?? [];
        $_SESSION = [
            'trener_id' => 7,
            'trener_session_version' => 2,
            'staff_positions' => ['registrar', 'system_admin'],
            'staff_active_position' => 'system_admin',
        ];
        $this->pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->pdo->exec(<<<'SQL'
            CREATE TABLE treneri(id INTEGER PRIMARY KEY, jmeno TEXT, email TEXT, heslo TEXT, role TEXT, aktivni INT, session_version INT);
            INSERT INTO treneri VALUES (7,'Správce','staff@example.test','old','admin',1,2);
            CREATE TABLE staff_user_positions(trainer_id INT, position_code TEXT);
            INSERT INTO staff_user_positions VALUES (7,'registrar'),(7,'system_admin');
            CREATE TABLE staff_superadmins(trainer_id INT);
            CREATE TABLE verejni_uzivatele(id INTEGER PRIMARY KEY, email TEXT, heslo_hash TEXT, aktivni INT, email_overeno INT,
                session_version INT, trener_id INT, verifikacni_token TEXT, verifikacni_token_expires_at TEXT);
            INSERT INTO verejni_uzivatele VALUES (1,'parent@example.test','old',0,0,3,NULL,'old-verify','2099-12-01');
            CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,kis_external_id TEXT,email TEXT);
            INSERT INTO sportovci VALUES (9,'Fiktivní','Sportovec','test-09',NULL);
            CREATE TABLE kis_person_profiles(sportovec_id INT);
            CREATE TABLE kis_person_contacts(account_id INT, account_state TEXT);
            CREATE TABLE account_person_roles(
                account_id INT,sportovec_id INT,status TEXT,relation_role TEXT,source TEXT,valid_from TEXT,valid_to TEXT
            );
            CREATE TABLE child_access_accounts(id INTEGER PRIMARY KEY, sportovec_id INT, login_name TEXT, login_key TEXT, password_hash TEXT,
                active INT, session_version INT, password_changed_at TEXT, updated_at TEXT);
            INSERT INTO child_access_accounts VALUES (1,9,'Athlete.test','athlete.test','old',0,3,NULL,NULL);
            CREATE TABLE password_reset_tokens(
                id INTEGER PRIMARY KEY,target_type TEXT,target_id INT,delivery_account_id INT,token_hash TEXT,expires_at TEXT,
                consumed_at TEXT,delivery_email TEXT
            );
            INSERT INTO password_reset_tokens(target_type,target_id) VALUES ('public',1),('activation',1),('child',1),('public',2);
            CREATE TABLE public_account_activation_events(account_id INT, actor_trainer_id INT, action TEXT, reason TEXT);
            CREATE TABLE child_access_events(access_account_id INT, actor_type TEXT, actor_id INT, action TEXT, note TEXT);
            SQL);
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->originalSession;
    }

    public function testPublicActivationRequiresReplacementAndPreservesOrdinaryRecovery(): void
    {
        $startedAt = time();
        $this->issue('public', 'parent@example.test');
        $finishedAt = time();
        $account = $this->pdo->query('SELECT * FROM verejni_uzivatele')->fetch(PDO::FETCH_ASSOC);
        self::assertSame(1, $account['aktivni']);
        self::assertSame(1, $account['email_overeno']);
        self::assertSame(4, $account['session_version']);
        self::assertNull($account['verifikacni_token']);
        self::assertNull($account['verifikacni_token_expires_at']);
        self::assertStringNotContainsString(self::TEMPORARY, $account['heslo_hash']);
        [, $expiresAt] = explode(':', $account['heslo_hash'], 3);
        self::assertGreaterThanOrEqual($startedAt + 72 * 3600, (int)$expiresAt);
        self::assertLessThanOrEqual($finishedAt + 72 * 3600, (int)$expiresAt);
        self::assertNull(\unifiedAccountAuthenticate($this->pdo, 'parent@example.test', self::TEMPORARY));
        self::assertSame(['public','activation'], $this->consumedLinkTypes());
        self::assertFalse($this->replace('public', 'other@example.test'));
        self::assertFalse($this->replace('public', 'parent@example.test', 'wrong password'));
        self::assertTrue($this->replace('public', 'PARENT@example.test'));
        self::assertFalse($this->replace('public', 'parent@example.test'));
        $identity = \unifiedAccountAuthenticate($this->pdo, 'parent@example.test', self::PERMANENT);
        self::assertSame(5, $identity['public']['session_version']);
        self::assertNull($identity['trainer']);

        $recoveryToken = '';
        $result = \passwordResetRequest($this->pdo, 'parent@example.test', static function ($address, $token) use (&$recoveryToken): bool {
            self::assertSame('parent@example.test', $address);
            $recoveryToken = $token;
            return true;
        });
        self::assertTrue($result['issued']);
        self::assertSame('public', \passwordResetConsume($this->pdo, $recoveryToken, 'Recovered fixture password!')['target_type']);
        self::assertNotNull(\unifiedAccountAuthenticate($this->pdo, 'parent@example.test', 'Recovered fixture password!'));
        self::assertSame(
            ['manual_access_issued','manual_password_replaced','password_reset'],
            $this->pdo->query('SELECT action FROM public_account_activation_events ORDER BY rowid')->fetchAll(PDO::FETCH_COLUMN)
        );
        self::assertSame(7, $this->pdo->query('SELECT actor_trainer_id FROM public_account_activation_events ORDER BY rowid')->fetchColumn());
    }

    public function testAthleteActivationOnlyTouchesTheSportsAccountWithTheSameId(): void
    {
        $this->issue('child', 'athlete.test');
        self::assertSame(['child'], $this->consumedLinkTypes());
        self::assertFalse($this->replace('public', 'parent@example.test'));
        self::assertNull(\childAccessAuthenticate($this->pdo, 'Athlete.test', self::TEMPORARY));
        self::assertTrue($this->replace('child', 'Athlete.test'));
        self::assertFalse($this->replace('child', 'Athlete.test'));
        $account = \childAccessAuthenticate($this->pdo, 'Athlete.test', self::PERMANENT);
        self::assertSame(9, $account['sportovec_id']);
        self::assertSame(5, $account['session_version']);
        self::assertSame(0, $this->pdo->query('SELECT aktivni FROM verejni_uzivatele')->fetchColumn());
        self::assertSame(['trainer','athlete'], $this->pdo->query('SELECT actor_type FROM child_access_events ORDER BY rowid')->fetchAll(PDO::FETCH_COLUMN));
    }

    public function testExpiredPasswordCanBeReissuedAndCannotOpenASession(): void
    {
        $this->issue('child', 'athlete.test');
        $this->pdo->prepare('UPDATE child_access_accounts SET password_hash=?')
            ->execute(['kis-manual:' . (time() - 1) . ':' . password_hash(self::TEMPORARY, PASSWORD_DEFAULT)]);
        self::assertFalse($this->replace('child', 'athlete.test'));
        self::assertNull(\childAccessAuthenticate($this->pdo, 'athlete.test', self::TEMPORARY));
        \manualAccountAccessIssue($this->pdo, 'child', 1, 'athlete.test', 4, 'Replacement temporary password!', self::REASON, true);
        self::assertFalse($this->replace('child', 'athlete.test'));
        self::assertTrue($this->replace('child', 'athlete.test', 'Replacement temporary password!'));
    }

    public function testStaleGrantAndStaleOrWrongTargetAreRejected(): void
    {
        $this->pdo->exec("DELETE FROM staff_user_positions WHERE position_code='system_admin'");
        $this->assertIssueRejected('parent@example.test', 3, 'Oprávnění správce');
        $this->pdo->exec('INSERT INTO staff_superadmins VALUES (7)');
        $this->assertIssueRejected('parent@example.test', 2, 'Účet se změnil');
        $this->assertIssueRejected('other@example.test', 3, 'Účet se změnil');
        self::assertSame([], $this->consumedLinkTypes());
        $this->issue('public', 'parent@example.test');
        self::assertSame(1, $this->pdo->query('SELECT aktivni FROM verejni_uzivatele')->fetchColumn());
    }

    public function testPendingImportAndStaffCollisionCannotBeBypassed(): void
    {
        $this->pdo->exec("INSERT INTO kis_person_contacts VALUES (1,'disabled_reset_required')");
        $this->pdo->exec("INSERT INTO account_person_roles VALUES (1,9,'pending','guardian','import','2000-01-01',NULL)");
        $this->assertIssueRejected('parent@example.test', 3, 'importovaných vazeb');
        $this->pdo->exec("UPDATE account_person_roles SET status='approved'");
        $this->pdo->exec("INSERT INTO treneri VALUES (8,'Historický','PARENT@example.test','old','trener',0,1)");
        $this->assertIssueRejected('parent@example.test', 3, 'pracovním účtem');
        $this->pdo->exec('DELETE FROM treneri WHERE id=8');
        $this->issue('public', 'parent@example.test');
        $this->pdo->exec("UPDATE account_person_roles SET status='revoked'");
        self::assertFalse($this->replace('public', 'parent@example.test'));
    }

    public function testAuditFailureRollsBackActivationAndLinkRevocation(): void
    {
        $this->pdo->exec('DROP TABLE public_account_activation_events');
        try {
            $this->issue('public', 'parent@example.test');
            self::fail('Aktivace bez auditu byla uložena.');
        } catch (PDOException) {
            self::assertSame(0, $this->pdo->query('SELECT aktivni FROM verejni_uzivatele')->fetchColumn());
            self::assertSame('old', $this->pdo->query('SELECT heslo_hash FROM verejni_uzivatele')->fetchColumn());
            self::assertSame([], $this->consumedLinkTypes());
        }
    }

    private function issue(string $kind, string $identifier): void
    {
        \manualAccountAccessIssue($this->pdo, $kind, 1, $identifier, 3, self::TEMPORARY, self::REASON, true);
    }

    private function replace(string $kind, string $identifier, string $temporary = self::TEMPORARY): bool
    {
        return \manualAccountAccessReplace($this->pdo, $kind, $identifier, $temporary, self::PERMANENT, self::PERMANENT);
    }

    private function consumedLinkTypes(): array
    {
        return $this->pdo->query('SELECT target_type FROM password_reset_tokens WHERE consumed_at IS NOT NULL ORDER BY id')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    private function assertIssueRejected(string $identifier, int $version, string $message): void
    {
        try {
            \manualAccountAccessIssue($this->pdo, 'public', 1, $identifier, $version, self::TEMPORARY, self::REASON, true);
            self::fail('Ruční přístup pro neplatný požadavek byl nastaven.');
        } catch (ManualAccountAccessException $exception) {
            self::assertStringContainsString($message, $exception->getMessage());
        }
    }
}
