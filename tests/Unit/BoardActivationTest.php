<?php

declare(strict_types=1);

namespace Tests\Unit;

use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

require_once dirname(__DIR__, 2) . '/.github/scripts/board-flag.php';

final class BoardActivationTest extends TestCase
{
    public function testOnlyBoardChangesAndRepeatedSwitchIsStable(): void
    {
        $base = "<?php\ndeclare(strict_types=1);\ndefine('KIS_WIDGET_ENABLED', true);\n";
        $flag = 'KIS_ANNOUNCEMENT_BOARD_ENABLED';
        $fallback = "defined('$flag') || define('$flag', getenv('$flag') === '1');";
        foreach ([$base, $base . $fallback . "\n", $base . "define('$flag', false);\n"] as $old) {
            $on = boardFlagConfig($old, true);
            self::assertStringContainsString("define('$flag', true);", $on);
            self::assertStringContainsString("define('KIS_WIDGET_ENABLED', true);", $on);
            self::assertSame($on, boardFlagConfig($on, true));
            self::assertSame($on, boardFlagConfig(boardFlagConfig($on, false), true));
        }
    }

    public function testAmbiguousFlagStopsBeforeWrite(): void
    {
        $this->expectException(RuntimeException::class);
        boardFlagConfig("<?php\ndefine('KIS_ANNOUNCEMENT_BOARD_ENABLED', false);\ndefine('KIS_ANNOUNCEMENT_BOARD_ENABLED', true);\n", true);
    }

    public function testPrivateBackupAndConcurrentChange(): void
    {
        $dir = sys_get_temp_dir() . '/board-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0700);
        $config = $dir . '/config.php';
        try {
            $source = "<?php\ndeclare(strict_types=1);\n";
            file_put_contents($config, $source);
            $new = boardFlagConfig($source, true);
            boardFlagPersist($config, $source, $new, $dir);
            self::assertSame($new, file_get_contents($config));
            $backups = glob($dir . '/config-board-*.php');
            self::assertCount(1, $backups);
            self::assertSame($source, file_get_contents($backups[0]));
            try {
                boardFlagPersist($config, $source, $source, $dir);
                self::fail('Concurrent change overwritten');
            } catch (RuntimeException) {
                self::assertSame($new, file_get_contents($config));
                self::assertSame([], glob($dir . '/*.next'));
            }
        } finally {
            foreach (glob($dir . '/*') as $path) {
                unlink($path);
            }
            rmdir($dir);
        }
    }

    public function testPendingPublicationAndDeliveryStopActivation(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE announcement_board (state TEXT);
            CREATE TABLE announcement_board_dispatch (message_id INTEGER);
            CREATE TABLE roster_message_recipients (message_id INTEGER, status TEXT)');
        foreach (['targets', 'recipients', 'recipient_people', 'audit', 'attachments'] as $suffix) {
            $pdo->exec("CREATE TABLE announcement_board_$suffix (id INTEGER)");
        }
        boardFlagPreflight($pdo);
        foreach (["INSERT INTO announcement_board VALUES ('scheduled')",
            "INSERT INTO announcement_board_dispatch VALUES (7); INSERT INTO roster_message_recipients VALUES (7,'pending')"] as $sql) {
            $pdo->beginTransaction();
            $pdo->exec($sql);
            try {
                boardFlagPreflight($pdo);
                self::fail('Pending work accepted');
            } catch (RuntimeException $error) {
                self::assertSame('Pending publication or dispatch', $error->getMessage());
            } finally {
                $pdo->rollBack();
            }
        }
    }
}
