<?php

declare(strict_types=1);

namespace Tests\Unit;

use DomainException;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

require_once dirname(__DIR__, 2) . '/includes/library/media.php';
require_once dirname(__DIR__, 2) . '/.github/scripts/library-pilot.php';

final class LibraryPilotTest extends TestCase
{
    public function testOnlyLibraryChangesAndStatisticsStayOff(): void
    {
        $base = "<?php\ndeclare(strict_types=1);\ndefine('KIS_ANNOUNCEMENT_BOARD_ENABLED', true);\n";
        $on = libraryPilotConfig($base, true);
        self::assertStringContainsString("define('KIS_LIBRARY', true);", $on);
        self::assertStringContainsString("define('KIS_ANNOUNCEMENT_BOARD_ENABLED', true);", $on);
        self::assertSame($on, libraryPilotConfig($on, true));
        $off = libraryPilotConfig($on, false);
        self::assertStringContainsString("define('KIS_LIBRARY', false);", $off);
        foreach (['KIS_LIBRARY_STATS','KIS_LIBRARY_TIME'] as $name) {
            self::assertStringContainsString("define('$name', false);", $on);
            self::assertStringContainsString("define('$name', false);", $off);
        }
        self::assertSame($on, libraryPilotConfig($off, true));
        self::assertSame($on, libraryPilotConfig(str_replace("define('KIS_LIBRARY', true);", "define('KIS_LIBRARY', getenv('KIS_LIBRARY') === '1');", $on), true));
        $this->expectException(RuntimeException::class);
        libraryPilotConfig($off . "define('KIS_LIBRARY', true);\n", true);
    }

    public function testSeriesStagesPreservePilotAndAllowRollback(): void
    {
        $base = libraryPilotConfig("<?php\ndeclare(strict_types=1);\n", true);
        $base = libraryPasteConfig($base, 7);
        $source = $base;
        foreach (['off','web','read','write','read','web','off'] as $stage) {
            $flags = librarySeriesFlags('series-'.$stage);
            $source = libraryPilotFlags($source, $flags);
            self::assertSame($source, libraryPilotFlags($source, $flags));
            self::assertStringEndsWith(substr($base, strpos($base, "define('KIS_LIBRARY_IMPORT_OWNER'")), $source);
            self::assertSame($stage !== 'off', $flags['KIS_LIBRARY_SERIES']);
            self::assertSame(in_array($stage, ['read','write'], true), $flags['KIS_SERIES_READ']);
            self::assertSame($stage === 'write', $flags['KIS_SERIES_WRITE']);
        }
        $this->expectException(RuntimeException::class);
        libraryPilotFlags($source."define('KIS_SERIES_WRITE', true);\n", $flags);
    }

    private function fixture(): PDO
    {
        $db = new PDO('sqlite::memory:');
        $db->exec("CREATE TABLE treneri(id INTEGER PRIMARY KEY, jmeno TEXT, session_version INT DEFAULT 1, aktivni INT DEFAULT 1, email TEXT);
            INSERT INTO treneri(id,jmeno,email) VALUES(1,'pilot-a','a@example.test'),(2,'pilot-b','b@example.test'),(3,'pilot-c','c@example.test');
            CREATE TABLE staff_positions(code TEXT,active INT);
            INSERT INTO staff_positions VALUES('coach',1),('system_admin',1);
            CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT);
            INSERT INTO staff_user_positions VALUES(1,'coach'),(2,'coach'),(3,'system_admin')");
        $migration = require dirname(__DIR__, 2) . '/migrations/20261218210000_coach_library.php';
        $migration['up']($db);
        return $db;
    }

    public function testPrivatePasteNeedsExistingAppointmentAndDoesNotGrantIt(): void
    {
        $db = $this->fixture();
        $db->exec("INSERT INTO kb_access VALUES(1,1,'[]',1)");
        self::assertSame(1, libraryPasteOwner($db, 'pilot-a'));
        foreach (['pilot-b', 'pilot-c', 'pilot', ''] as $login) {
            try {
                libraryPasteOwner($db, $login);
                self::fail('Unexpected owner');
            } catch (DomainException) {
                self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM kb_access')->fetchColumn());
            }
        }
        self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_audit')->fetchColumn());
        $original = libraryPilotConfig("<?php\ndeclare(strict_types=1);\n", true);
        $on = libraryPasteConfig($original, 1);
        self::assertSame($on, libraryPasteConfig($on, 1));
        self::assertSame($original, str_replace("define('KIS_LIBRARY_IMPORT_OWNER', '1');\n", '', $on));
        self::assertSame($on, libraryPasteConfig(libraryPasteConfig($on, 0), 1));
        $this->expectException(DomainException::class);
        libraryPasteConfig($on, 2);
    }

    public function testOnlyOneGrantAndNoStatisticsOrMembershipChanges(): void
    {
        $db = $this->fixture();
        $db->exec("INSERT INTO kb_access VALUES(1,0,'[\"club\"]',1)");
        self::assertTrue(staffAccessTransaction($db, fn () => libraryPilotChief($db, 'pilot-a', true)));
        self::assertFalse(staffAccessTransaction($db, fn () => libraryPilotChief($db, 'pilot-a', true)));
        self::assertFalse(libraryPilotChief($db, 'a@example.test', false));
        self::assertSame(['all','club'], kbCoaches($db, 1)[1]['groups']);
        self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM kb_audit')->fetchColumn());
        self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_visits')->fetchColumn());
        $this->expectException(DomainException::class);
        staffAccessTransaction($db, fn () => libraryPilotChief($db, 'pilot-b', true));
    }

    public function testNoGuessingOrImplicitGrants(): void
    {
        $db = $this->fixture();
        foreach (['pilot a','pilot-c','','unknown'] as $name) {
            try {
                staffAccessTransaction($db, fn () => libraryPilotChief($db, $name, true));
                self::fail('Unexpected grant');
            } catch (DomainException) {
                self::assertFalse($db->inTransaction());
            }
        }
        $db->exec("UPDATE treneri SET email='pilot-a' WHERE id=2");
        try {
            staffAccessTransaction($db, fn () => libraryPilotChief($db, 'pilot-a', true));
            self::fail('Ambiguous grant');
        } catch (DomainException) {
            self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_access')->fetchColumn());
        }
        $db->exec("UPDATE treneri SET aktivni=0 WHERE id=1");
        $this->expectException(DomainException::class);
        staffAccessTransaction($db, fn () => libraryPilotChief($db, 'a@example.test', true));
    }
}
