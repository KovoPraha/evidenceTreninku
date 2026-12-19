<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/training_bot.php';

final class TrainingBotTest extends TestCase
{
    private function database(): PDO
    {
        $p = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $p->exec('PRAGMA foreign_keys=ON');
        $p->exec('CREATE TABLE treneri(id INTEGER PRIMARY KEY,jmeno TEXT)');
        $p->exec("INSERT INTO treneri VALUES(7,'Bot service')");
        $p->exec('CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,uciid TEXT,stav_clenstvi TEXT)');
        $p->exec('CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,datum TEXT)');
        $p->exec('CREATE TABLE treninky(id INTEGER PRIMARY KEY,datum TEXT,delka REAL,kategorie TEXT,napln TEXT,poznamka TEXT,obrazky TEXT)');
        $p->exec('CREATE TABLE trenink_sportovec(trenink_id INTEGER,sportovec_id INTEGER)');
        $p->exec('CREATE TABLE trenink_trener(trenink_id INTEGER,trener_id INTEGER)');
        foreach (['20260804090000_kis_teams_rosters', '20260804130000_training_roster_bridge', '20261201170000_training_bot_submissions'] as $name) {
            $migration = require dirname(__DIR__, 2) . '/migrations/' . $name . '.php';
            $migration['up']($p);
            $migration['up']($p);
            self::assertTrue($migration['verify']($p));
        }
        $p->exec("INSERT INTO club_seasons(id,code,name,starts_on,ends_on,status,created_by_trainer_id)
            VALUES(1,'2026','Synthetic','2026-01-01','2026-12-31','active',7)");
        $p->exec("INSERT INTO club_teams(id,season_id,code,name,discipline,age_label,status,created_by_trainer_id)
            VALUES(1,1,'TEAM','Synthetic','draha','open','active',7)");
        return $p;
    }


    public function testRealHttpEndpointScopesAndImmediateWrite(): void
    {
        $p = $this->database();
        $dir = sys_get_temp_dir() . '/training-bot-http-' . bin2hex(random_bytes(6));
        mkdir($dir, 0700);
        $p->exec('VACUUM INTO ' . $p->quote($dir . '/data.sqlite'));
        copy(dirname(__DIR__, 2) . '/training_bot_api.php', $dir . '/training_bot_api.php');
        // Load the actual service without requiring symlink privileges on Windows.
        mkdir($dir . '/includes', 0700);
        $service = dirname(__DIR__, 2) . '/includes/training_bot_planned.php';
        file_put_contents($dir . '/includes/training_bot_planned.php', '<?php require_once ' . var_export($service, true) . ';');
        file_put_contents(
            $dir . '/db.php',
            '<?php $pdo = new PDO("sqlite:" . __DIR__ . "/data.sqlite", null, null, '
            . '[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); $pdo->exec("PRAGMA foreign_keys=ON");'
        );
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $write = str_repeat('w', 40);
        $read = str_repeat('r', 40);
        $nullDevice = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $process = proc_open(
            [PHP_BINARY, '-S', $address, '-t', $dir],
            [0 => ['file', $nullDevice, 'r'], 1 => ['file', $nullDevice, 'w'], 2 => ['file', $nullDevice, 'w']],
            $pipes,
            $dir,
            [
                ...array_intersect_key(getenv(), array_flip(['SystemRoot', 'SYSTEMROOT', 'WINDIR', 'TEMP', 'TMP'])),
                'TRAINING_BOT_API_ENABLED' => '1', 'TRAINING_BOT_ACTOR_ID' => '7', 'TRAINING_BOT_LEGACY_ENABLED' => '1',
                'TRAINING_BOT_WRITE_TOKEN_SHA256' => hash('sha256', $write),
                'TRAINING_BOT_READ_TOKEN_SHA256' => hash('sha256', $read),
            ]
        );
        self::assertIsResource($process);
        $request = static function (string $action, string $token, ?array $payload = null) use ($address): array {
            $context = stream_context_create(['http' => [
                'method' => $payload === null ? 'GET' : 'POST',
                'header' => "Authorization: Bearer " . $token . "\r\nContent-Type: application/json\r\n",
                'content' => $payload === null ? '' : json_encode($payload, JSON_THROW_ON_ERROR),
                'ignore_errors' => true, 'timeout' => 3,
            ]]);
            $body = file_get_contents('http://' . $address . '/training_bot_api.php?action=' . $action, false, $context);
            preg_match('/HTTP\/\S+ (\d+)/', $http_response_header[0] ?? '', $match);
            return [(int) ($match[1] ?? 0), json_decode((string) $body, true, 16, JSON_THROW_ON_ERROR)];
        };
        try {
            for ($attempt = 0; $attempt < 50; $attempt++) {
                $ready = @stream_socket_client('tcp://' . $address, $errno, $errstr, 0.1);
                if (is_resource($ready)) {
                    fclose($ready);
                    break;
                }
                usleep(20000);
            }
            self::assertSame(401, $request('submit', '', $this->payload())[0]);
            self::assertSame(401, $request('submit', $read, $this->payload())[0]);
            self::assertSame(401, $request('read', $write)[0]);
            self::assertSame(200, $request('teams&from=2026-12-01', $write)[0]);
            $saved = $request('submit', $write, $this->payload());
            self::assertSame(200, $saved[0]);
            self::assertSame('recorded', $saved[1]['status']);
            self::assertTrue($request('submit', $write, $this->payload())[1]['duplicate']);
            $rows = $request('read&from=2026-12-01&to=2026-12-01', $read);
            self::assertSame(200, $rows[0]);
            self::assertCount(1, $rows[1]['trainings']);
            self::assertSame('telegram_bot', $rows[1]['trainings'][0]['source']);
            self::assertSame('TEAM', $rows[1]['trainings'][0]['teams'][0]['code']);
            self::assertSame(405, $request('submit', $write)[0]);
        } finally {
            proc_terminate($process);
            proc_close($process);
            unlink($dir . '/includes/training_bot_planned.php');
            rmdir($dir . '/includes');
            foreach (glob($dir . '/*') as $file) {
                unlink($file);
            }
            rmdir($dir);
        }
    }

    private function payload(): array
    {
        return ['schema_version' => 'training-submission-v1', 'submission_id' => '12345678-1234-4123-8123-123456789012',
            'training' => ['date' => '2026-12-01', 'duration_minutes' => 90, 'category' => 'draha',
                'team_id' => 1, 'content' => 'Syntetický trénink', 'declared_trainer' => 'Test', 'note' => '']];
    }

    public function testImmediateWriteAndReplayWithoutAttendanceOrTrainerImpersonation(): void
    {
        $p = $this->database();
        $first = \trainingBotSubmit($p, $this->payload(), 7);
        $again = \trainingBotSubmit($p, $this->payload(), 7);
        self::assertSame('recorded', $first['status']);
        self::assertFalse($first['duplicate']);
        self::assertTrue($again['duplicate']);
        self::assertSame($first['training_id'], $again['training_id']);
        self::assertSame(1, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
        self::assertSame(1.5, (float) $p->query('SELECT delka FROM treninky')->fetchColumn());
        self::assertStringContainsString('Přes bota', $p->query('SELECT poznamka FROM treninky')->fetchColumn());
        self::assertSame(1, (int) $p->query('SELECT COUNT(*) FROM training_roster_links')->fetchColumn());
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM trenink_sportovec')->fetchColumn());
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM trenink_trener')->fetchColumn());
    }

    public function testSameIdDifferentPayloadConflictsAndDoesNotMutate(): void
    {
        $p = $this->database();
        $data = $this->payload();
        \trainingBotSubmit($p, $data, 7);
        $data['training']['content'] = 'Změna';
        try {
            \trainingBotSubmit($p, $data, 7);
            self::fail('Conflict accepted.');
        } catch (\DomainException $error) {
            self::assertSame(409, $error->getCode());
        }
        self::assertSame('Syntetický trénink', $p->query('SELECT napln FROM treninky')->fetchColumn());
    }

    public function testFailedRosterWriteRollsBackTrainingAndReceipt(): void
    {
        $p = $this->database();
        $p->exec("CREATE TRIGGER reject_link BEFORE INSERT ON training_roster_links BEGIN SELECT RAISE(ABORT,'synthetic failure'); END");
        try {
            \trainingBotSubmit($p, $this->payload(), 7);
            self::fail('Injected failure ignored.');
        } catch (\Throwable $error) {
            self::assertInstanceOf(\TrainingRosterBridgeException::class, $error);
        }
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM training_bot_submissions')->fetchColumn());
        self::assertFalse($p->inTransaction());
    }

    public function testReadReflectsEditsAndDeletedTrainingCannotBeResurrectedByRetry(): void
    {
        $p = $this->database();
        \trainingBotSubmit($p, $this->payload(), 7);
        $p->exec("UPDATE treninky SET napln='Opraveno'");
        $result = \trainingBotRead($p, '2026-12-01', '2026-12-01');
        self::assertSame('Opraveno', $result['trainings'][0]['content']);
        self::assertSame('telegram_bot', $result['trainings'][0]['source']);
        $p->exec('DELETE FROM treninky');
        self::assertSame([], \trainingBotRead($p, '2026-12-01', '2026-12-01')['trainings']);
        $again = \trainingBotSubmit($p, $this->payload(), 7);
        self::assertTrue($again['deleted']);
        self::assertNull($again['training_id']);
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
    }

    public function testUnavailableTeamAndOutOfSeasonAreRejected(): void
    {
        $p = $this->database();
        self::assertCount(1, \trainingBotTeams($p, '2026-12-01'));
        self::assertSame([], \trainingBotTeams($p, '2027-01-01'));
        $p->exec("UPDATE club_teams SET status='inactive'");
        $this->expectException(\InvalidArgumentException::class);
        \trainingBotSubmit($p, $this->payload(), 7);
    }

    public function testPayloadRejectsInventedIdentityAndInvalidDate(): void
    {
        foreach (['actor_id', 'participant_ids', 'status'] as $key) {
            $data = $this->payload();
            $data['training'][$key] = 7;
            try {
                \trainingBotValidate($data);
                self::fail('Forbidden field accepted.');
            } catch (\InvalidArgumentException) {
                self::assertTrue(true);
            }
        }
        $data = $this->payload();
        $data['training']['date'] = '2026-02-30';
        $this->expectException(\InvalidArgumentException::class);
        \trainingBotValidate($data);
    }

    public function testCredentialsAreScopedDisabledByDefaultAndMustBeDistinct(): void
    {
        $write = str_repeat('w', 40);
        $read = str_repeat('r', 40);
        try {
            putenv('TRAINING_BOT_API_ENABLED=0');
            putenv('TRAINING_BOT_WRITE_TOKEN_SHA256=' . hash('sha256', $write));
            putenv('TRAINING_BOT_READ_TOKEN_SHA256=' . hash('sha256', $read));
            self::assertFalse(\trainingBotAuthorized('submit', 'Bearer ' . $write));
            putenv('TRAINING_BOT_API_ENABLED=1');
            self::assertTrue(\trainingBotAuthorized('submit', 'Bearer ' . $write));
            self::assertTrue(\trainingBotAuthorized('teams', 'Bearer ' . $write));
            self::assertTrue(\trainingBotAuthorized('read', 'Bearer ' . $read));
            self::assertFalse(\trainingBotAuthorized('read', 'Bearer ' . $write));
            self::assertFalse(\trainingBotAuthorized('submit', 'Bearer ' . $read));
            self::assertFalse(\trainingBotAuthorized('submit', ''));
            putenv('TRAINING_BOT_READ_TOKEN_SHA256=' . hash('sha256', $write));
            self::assertFalse(\trainingBotAuthorized('submit', 'Bearer ' . $write));
        } finally {
            foreach (['TRAINING_BOT_API_ENABLED', 'TRAINING_BOT_WRITE_TOKEN_SHA256', 'TRAINING_BOT_READ_TOKEN_SHA256'] as $key) {
                putenv($key);
            }
        }
    }

    public function testReadPaginationIsBoundedAndDeterministic(): void
    {
        $p = $this->database();
        $insert = $p->prepare('INSERT INTO treninky(datum,napln) VALUES(?,?)');
        for ($i = 0; $i < 102; $i++) {
            $insert->execute(['2026-12-01', 'Synthetic']);
        }
        $first = \trainingBotRead($p, '2026-12-01', '2026-12-01');
        self::assertCount(100, $first['trainings']);
        self::assertSame(100, $first['next_after_id']);
        $second = \trainingBotRead($p, '2026-12-01', '2026-12-01', 100);
        self::assertCount(2, $second['trainings']);
        self::assertNull($second['next_after_id']);
    }
}
