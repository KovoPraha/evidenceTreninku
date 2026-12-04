<?php

declare(strict_types=1);

namespace Tests\Unit;

use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

require_once dirname(__DIR__, 2) . '/.github/scripts/training-bot-config.php';

final class TrainingBotProductionConfigTest extends TestCase
{
    private function database(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT,aktivni INT);
            CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT);
            INSERT INTO treneri VALUES(1,"synthetic-coach",1),(2,"inactive",0),(3,"admin-only",1);
            INSERT INTO staff_user_positions VALUES(1,"coach"),(2,"coach"),(3,"admin")');
        return $pdo;
    }

    public function testOnlyExactActiveExistingCoachCanBeBound(): void
    {
        $pdo = $this->database();
        self::assertSame(1, trainingBotConfigTrainer($pdo, 'synthetic-coach'));
        foreach (['missing', 'inactive', 'admin-only', 'Synthetic-Coach'] as $login) {
            try {
                trainingBotConfigTrainer($pdo, $login);
                self::fail('Unexpected grant');
            } catch (RuntimeException) {
                self::assertSame(3, (int)$pdo->query('SELECT COUNT(*) FROM treneri')->fetchColumn());
            }
        }
        $pdo->exec('INSERT INTO treneri VALUES(4,"synthetic-coach",1)');
        $this->expectException(RuntimeException::class);
        trainingBotConfigTrainer($pdo, 'synthetic-coach');
    }

    public function testEnableRequiresIndependentHashesAndTelegramIdentity(): void
    {
        $input = ['action' => 'enable', 'login' => 'synthetic-coach',
            'write_sha256' => str_repeat('a', 64), 'read_sha256' => str_repeat('b', 64), 'telegram_id' => '22'];
        self::assertSame($input, trainingBotConfigInput($input));
        foreach ([['read_sha256' => str_repeat('a', 64)], ['telegram_id' => '0'],
            ['telegram_id' => 22], ['write_sha256' => 'token'], ['login' => '../x'], ['action' => 'other']] as $patch) {
            $failed = false;
            try {
                trainingBotConfigInput(array_replace($input, $patch));
            } catch (RuntimeException) {
                $failed = true;
            }
            self::assertTrue($failed);
        }
    }

    public function testManagedBlockIsIdempotentPreservesOtherSettingsAndCanDisable(): void
    {
        $before = "<?php\n\ndeclare(strict_types=1);\ndefine('OTHER_FLAG', true);\n";
        $values = ['TRAINING_BOT_API_ENABLED' => '1', 'TRAINING_BOT_TRAINER_BINDINGS_JSON' => '{"22":1}'];
        $merged = trainingBotMergeConfig($before, $values);
        self::assertSame($merged, trainingBotMergeConfig($merged, $values));
        self::assertStringContainsString("define('OTHER_FLAG', true);", $merged);
        $disabled = trainingBotMergeConfig($merged, ['TRAINING_BOT_API_ENABLED' => '0']);
        self::assertStringNotContainsString('TRAINING_BOT_TRAINER_BINDINGS_JSON', $disabled);
        self::assertStringContainsString("define('TRAINING_BOT_API_ENABLED', '0');", $disabled);
        $this->expectException(RuntimeException::class);
        trainingBotMergeConfig($before . "define('TRAINING_BOT_API_ENABLED', '1');", $values);
    }

    public function testConfigWriteBacksUpOriginalAndKeepsPrivateModes(): void
    {
        $dir = sys_get_temp_dir() . '/training-bot-config-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0700);
        $config = $dir . '/config.php';
        $before = "<?php\ndefine('SYNTHETIC', true);\n";
        file_put_contents($config, $before);
        $new = trainingBotMergeConfig($before, ['TRAINING_BOT_API_ENABLED' => '0']);
        try {
            self::assertTrue(trainingBotWriteConfig($config, $new, $dir . '/backup'));
            self::assertSame($new, file_get_contents($config));
            self::assertSame(0600, fileperms($config) & 0777);
            $backups = glob($dir . '/backup/*');
            self::assertCount(1, $backups);
            self::assertSame($before, file_get_contents($backups[0]));
            self::assertSame(0600, fileperms($backups[0]) & 0777);
            self::assertFalse(trainingBotWriteConfig($config, $new, $dir . '/backup'));
        } finally {
            foreach (glob($dir . '/backup/*') as $file) {
                unlink($file);
            }
            rmdir($dir . '/backup');
            unlink($config);
            rmdir($dir);
        }
    }
}
