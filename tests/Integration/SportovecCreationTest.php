<?php

declare(strict_types=1);

namespace Tests\Integration;

use DomainException;
use InvalidArgumentException;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/sportovec_creation.php';

final class SportovecCreationTest extends TestCase
{
    private PDO $pdo;
    private array $priorSession;
    private array $keys;

    protected function setUp(): void
    {
        $this->priorSession = $_SESSION ?? [];
        $_SESSION = ['trener_id' => 7, 'staff_active_position' => 'registrar'];
        $this->keys = ['active_version' => 'test', 'keys' => ['test' => str_repeat('k', 32)], 'index_key' => str_repeat('i', 32)];
        $this->pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->pdo->exec(
            "CREATE TABLE treneri(id INTEGER PRIMARY KEY, role TEXT, aktivni INTEGER);
             INSERT INTO treneri VALUES (7,'admin',1);
             CREATE TABLE opravneni(klic TEXT,min_role TEXT);
             INSERT INTO opravneni VALUES ('sprava_sportovcu','admin');
             CREATE TABLE staff_positions(code TEXT);
             CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code TEXT,is_default INTEGER);
             INSERT INTO staff_user_positions VALUES (7,'registrar',1);
             CREATE TABLE staff_superadmins(trainer_id INTEGER);
             CREATE TABLE sportovci(id INTEGER PRIMARY KEY, jmeno TEXT, prijmeni TEXT, narozeni TEXT, email TEXT,
               hash TEXT UNIQUE, uci INTEGER, stav_clenstvi TEXT, stav_manualni INTEGER, kis_external_id TEXT,
               rc TEXT, adresa_ulice TEXT, adresa_cp TEXT, adresa_co TEXT, adresa_obec TEXT, adresa_psc TEXT);
             CREATE TABLE osoba_citlive_udaje(id INTEGER PRIMARY KEY, record_token TEXT, request_id INTEGER, sportovec_id INTEGER,
               rc_ciphertext BLOB, rc_nonce BLOB, rc_key_version TEXT, rc_blind_index BLOB UNIQUE, contract_version TEXT, status TEXT);
             CREATE TABLE ucto_audit_log(uzivatel_id INTEGER,akce TEXT,tabulka TEXT,zaznam_id INTEGER,detail TEXT,ip_adresa TEXT,user_agent TEXT)"
        );
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->priorSession;
    }

    public function testPasteAndConfirmStoresOneWaitingPersonWithEncryptedNumber(): void
    {
        $row = "Škola\tZkušební\t03.02.2014\t" . $this->birthNumber('140203', true)
            . "\tTestovací 123/4, Město 2\tfamily@example.invalid\\";
        $data = sportovecCreationValidate(sportovecCreationParseRow($row));
        self::assertSame('2014-02-03', $data['narozeni']);
        $code = $this->review($data);
        self::assertSame(0, $this->countPeople());

        $id = $this->confirm($data, $code);
        $person = $this->pdo->query('SELECT * FROM sportovci')->fetch(PDO::FETCH_ASSOC);
        self::assertSame($id, $person['id']);
        self::assertSame('cekajici', $person['stav_clenstvi']);
        self::assertSame(1, $person['stav_manualni']);
        self::assertSame('family@example.invalid', $person['email']);
        self::assertSame('Testovací', $person['adresa_ulice']);
        self::assertSame('123', $person['adresa_cp']);
        self::assertSame('4', $person['adresa_co']);
        self::assertSame('Město 2', $person['adresa_obec']);
        self::assertNull($person['adresa_psc']);
        self::assertNull($person['rc']);
        $protected = $this->pdo->query('SELECT * FROM osoba_citlive_udaje')->fetch(PDO::FETCH_ASSOC);
        self::assertSame($id, $protected['sportovec_id']);
        self::assertSame('approved', $protected['status']);
        self::assertSame($data['birth_number'], personSensitiveDecryptForAdmin($protected, $this->keys));
        $audit = $this->pdo->query('SELECT detail FROM ucto_audit_log')->fetchColumn();
        self::assertStringNotContainsString($data['birth_number'], $audit);
        self::assertStringNotContainsString($data['email'], $audit);

        try {
            $this->confirm($data, $code);
            self::fail('Repeated confirmation must be rejected.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('rodné číslo už je v evidenci', $exception->getMessage());
        }
        self::assertSame(1, $this->countPeople());
    }

    public function testManualEntryAllowsSharedEmailAndRejectsChangedReview(): void
    {
        $first = sportovecCreationValidate(['jmeno' => 'Test', 'prijmeni' => 'Sourozenci', 'narozeni' => '2013-04-04', 'email' => 'family@example.invalid']);
        $second = sportovecCreationValidate(array_replace($first, ['jmeno' => 'Jiný', 'narozeni' => '05.02.2014']));
        $this->confirm($first, $this->review($first));
        $code = $this->review($second);
        $second['adresa_obec'] = 'Vzorové město';
        try {
            $this->confirm($second, $code);
            self::fail('Changed form must require a new review.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('změnily', $exception->getMessage());
        }
        self::assertSame(1, $this->countPeople());
        $this->confirm($second, $this->review($second));
        self::assertSame(2, $this->countPeople());
    }

    public function testMissingOrRevokedPositionPreventsCreation(): void
    {
        $data = sportovecCreationValidate(['jmeno' => 'Test', 'prijmeni' => 'Oprávnění', 'narozeni' => '2014-02-03']);
        $code = $this->review($data);
        $this->pdo->exec("UPDATE staff_user_positions SET position_code='coach'");
        try {
            $this->confirm($data, $code);
            self::fail('Revoked permission must prevent the save.');
        } catch (DomainException) {
            self::assertSame(0, $this->countPeople());
        }
    }

    public function testExistingPlaintextNumberBlocksCreationWithoutRevealingIt(): void
    {
        $digits = $this->birthNumber('140203');
        $this->pdo->prepare("INSERT INTO sportovci(jmeno,prijmeni,narozeni,rc) VALUES ('Test','Starý','2014-02-03',?)")
            ->execute([substr($digits, 0, 6) . '/' . substr($digits, 6)]);
        $data = sportovecCreationValidate(['jmeno' => 'Test', 'prijmeni' => 'Nový', 'narozeni' => '2014-02-03', 'birth_number' => $digits]);
        try {
            $this->review($data);
            self::fail('Legacy duplicate must prevent the save.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringNotContainsString($digits, $exception->getMessage());
            self::assertStringContainsString('už je v evidenci', $exception->getMessage());
        }
    }

    public function testNumberAndProfileRollBackWhenAuditFails(): void
    {
        $data = sportovecCreationValidate([
            'jmeno' => 'Test', 'prijmeni' => 'Transakce', 'narozeni' => '2014-02-03', 'birth_number' => $this->birthNumber('140203'),
        ]);
        $code = $this->review($data);
        $this->pdo->exec('DROP TABLE ucto_audit_log');
        try {
            $this->confirm($data, $code);
            self::fail('Missing audit destination must prevent the save.');
        } catch (PDOException) {
            self::assertSame(0, $this->countPeople());
            self::assertSame(0, (int)$this->pdo->query('SELECT COUNT(*) FROM osoba_citlive_udaje')->fetchColumn());
        }
    }

    public function testPasteRejectsMultipleRowsAndValidatesDateAgainstNumber(): void
    {
        $row = "A\tB\t03.02.2014\t" . $this->birthNumber('140204') . "\tVzorová 7, 100 00 Město\tfamily@example.invalid  \\*\\*";
        try {
            sportovecCreationParseRow("$row\n$row");
            self::fail('Only one person may be pasted at a time.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('jeden řádek', $exception->getMessage());
        }
        $parts = sportovecCreationParseRow($row);
        self::assertSame('100 00', $parts['adresa_psc']);
        self::assertSame('7', $parts['adresa_cp']);
        self::assertSame('', $parts['adresa_co']);
        self::assertSame('family@example.invalid', $parts['email']);
        $this->expectException(InvalidArgumentException::class);
        sportovecCreationValidate($parts);
    }

    private function review(array $data): string
    {
        return sportovecCreationReviewCode($data, sportovecCreationCheck($this->pdo, $data, $this->keys), 'review-key');
    }

    private function confirm(array $data, string $code): int
    {
        return sportovecCreationConfirm($this->pdo, $data, $code, 'review-key', '', 7, $this->keys);
    }

    private function countPeople(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM sportovci')->fetchColumn();
    }

    private function birthNumber(string $prefix, bool $slash = false): string
    {
        $base = (int)($prefix . '0000');
        $digits = (string)($base + (11 - $base % 11) % 11);
        return $slash ? substr($digits, 0, 6) . '/' . substr($digits, 6) : $digits;
    }
}
