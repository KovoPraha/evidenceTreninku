<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/training_bot_planned.php';

final class TrainingBotPlannedTest extends TestCase
{
    private string $revision;

    private function database(): PDO
    {
        $p = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $p->exec('PRAGMA foreign_keys=ON');
        $p->exec('CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INTEGER)');
        $p->exec('INSERT INTO treneri VALUES(7,1),(8,1)');
        $p->exec('CREATE TABLE staff_user_positions(trainer_id INTEGER,position_code TEXT)');
        $p->exec("INSERT INTO staff_user_positions VALUES(7,'coach'),(8,'coach')");
        $p->exec('CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT,narozeni TEXT,uciid TEXT,stav_clenstvi TEXT)');
        $p->exec("INSERT INTO sportovci VALUES(1,'Adam','Test',NULL,NULL,'aktivni'),(2,'Eva','Test',NULL,NULL,'aktivni')");
        $p->exec('CREATE TABLE planovane_treninky(id INTEGER PRIMARY KEY,trener_id INTEGER,datum TEXT,cas_od TEXT,kategorie TEXT,stav TEXT,trenink_id INTEGER,nazev TEXT)');
        $p->exec("INSERT INTO planovane_treninky VALUES(10,7,'2026-12-01','10:00','draha','planovany',NULL,'Synthetic'),(20,8,'2026-12-01','12:00','draha','planovany',NULL,'Synthetic')");
        $p->exec('CREATE TABLE treninky(id INTEGER PRIMARY KEY,datum TEXT,delka REAL,kategorie TEXT,napln TEXT,poznamka TEXT,obrazky TEXT)');
        $p->exec('CREATE TABLE trenink_sportovec(trenink_id INTEGER,sportovec_id INTEGER)');
        $p->exec('CREATE TABLE trenink_trener(trenink_id INTEGER,trener_id INTEGER)');
        foreach (['20260804090000_kis_teams_rosters', '20260804130000_training_roster_bridge', '20261201170000_training_bot_submissions'] as $name) {
            $m = require dirname(__DIR__, 2) . '/migrations/' . $name . '.php';
            $m['up']($p);
        }
        $p->exec("INSERT INTO club_seasons(id,code,name,starts_on,ends_on,status,created_by_trainer_id) VALUES(1,'2026','Synthetic','2026-01-01','2026-12-31','active',7)");
        $p->exec("INSERT INTO club_teams(id,season_id,code,name,discipline,age_label,status,created_by_trainer_id) VALUES(1,1,'TEAM','Synthetic','draha','open','active',7)");
        \trainingRosterBridgeReplacePlanTeams($p, 10, [1], 7);
        $link = (int) $p->query('SELECT id FROM training_roster_links WHERE plan_id=10')->fetchColumn();
        $p->exec("INSERT INTO training_roster_expected(link_id,sportovec_id,member_valid_from_snapshot) VALUES($link,1,'2026-01-01'),($link,2,'2026-01-01')");
        putenv('TRAINING_BOT_TRAINER_BINDINGS_JSON={"22":7,"33":8}');
        $this->revision = \trainingBotPlan($p, '22', 10)['revision'];
        return $p;
    }

    protected function tearDown(): void
    {
        putenv('TRAINING_BOT_TRAINER_BINDINGS_JSON');
    }

    private function payload(): array
    {
        return ['schema_version' => 'planned-training-v2', 'submission_id' => '12345678-1234-4123-8123-123456789012',
            'telegram_user_id' => '22', 'plan_id' => 10, 'plan_revision' => $this->revision,
            'training' => ['duration_minutes' => 90, 'participant_ids' => [1], 'content' => 'Technika']];
    }

    public function testOwnedPlansAndActualAttendanceImmediateCommit(): void
    {
        $p = $this->database();
        self::assertSame([10], array_column(\trainingBotPlans($p, '22', '2026-12-01', '2026-12-01'), 'id'));
        self::assertCount(2, \trainingBotPlan($p, '22', 10)['participants']);
        $saved = \trainingBotPlannedSubmit($p, $this->payload());
        self::assertSame('recorded', $saved['status']);
        self::assertSame(1.5, (float) $p->query('SELECT delka FROM treninky')->fetchColumn());
        self::assertSame([1], array_map('intval', $p->query('SELECT sportovec_id FROM trenink_sportovec')->fetchAll(PDO::FETCH_COLUMN)));
        self::assertSame(7, (int) $p->query('SELECT trener_id FROM trenink_trener')->fetchColumn());
        self::assertSame('evidovany', $p->query('SELECT stav FROM planovane_treninky WHERE id=10')->fetchColumn());
        self::assertSame([['id' => 1, 'label' => 'Test Adam']], \trainingBotRead($p, '2026-12-01', '2026-12-01')['trainings'][0]['participants']);
        self::assertSame('telegram_bot', \trainingBotRead($p, '2026-12-01', '2026-12-01')['trainings'][0]['source']);
        self::assertSame([], \trainingBotPlans($p, '22', '2026-12-01', '2026-12-01'));
        self::assertTrue(\trainingBotPlannedSubmit($p, $this->payload())['duplicate']);
        self::assertSame(1, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
    }

    public function testForeignPlanUnknownAccountAndRevokedRoleDenied(): void
    {
        $p = $this->database();
        foreach (['99', '33'] as $user) {
            $data = $this->payload();
            $data['telegram_user_id'] = $user;
            try {
                \trainingBotPlannedSubmit($p, $data);
                self::fail('Foreign identity accepted');
            } catch (\DomainException $e) {
                self::assertSame(403, $e->getCode());
            }
        }
        $p->exec('DELETE FROM staff_user_positions WHERE trainer_id=7');
        $this->expectException(\DomainException::class);
        \trainingBotPlans($p, '22', '2026-12-01', '2026-12-01');
    }

    public function testDifferentIdCannotRecordSamePlanTwice(): void
    {
        $p = $this->database();
        $data = $this->payload();
        \trainingBotPlannedSubmit($p, $data);
        $data['submission_id'] = '22345678-1234-4123-8123-123456789012';
        $this->expectException(\DomainException::class);
        $this->expectExceptionCode(409);
        \trainingBotPlannedSubmit($p, $data);
    }

    public function testInvalidAttendanceCannotPartiallySave(): void
    {
        $p = $this->database();
        $data = $this->payload();
        $data['training']['participant_ids'] = [999];
        try {
            \trainingBotPlannedSubmit($p, $data);
            self::fail('Unknown participant accepted');
        } catch (\InvalidArgumentException) {
            self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
        }
        $p->exec("CREATE TRIGGER reject_attendance BEFORE INSERT ON trenink_sportovec BEGIN SELECT RAISE(ABORT,'synthetic failure'); END");
        try {
            \trainingBotPlannedSubmit($p, $this->payload());
            self::fail('Injected failure ignored');
        } catch (\PDOException) {
            self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
            self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM training_bot_submissions')->fetchColumn());
            self::assertSame('planovany', $p->query('SELECT stav FROM planovane_treninky WHERE id=10')->fetchColumn());
        }
    }

    public function testCanonicalAttendanceHashAndDeletedTombstone(): void
    {
        $p = $this->database();
        $data = $this->payload();
        $data['training']['participant_ids'] = [2, 1, 2];
        \trainingBotPlannedSubmit($p, $data);
        $data['training']['participant_ids'] = [1, 2];
        self::assertTrue(\trainingBotPlannedSubmit($p, $data)['duplicate']);
        $p->exec('DELETE FROM treninky');
        self::assertTrue(\trainingBotPlannedSubmit($p, $data)['deleted']);
        self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
    }
    public function testHttpPlannedWriteScopesAndLegacyDisabled(): void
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
                'TRAINING_BOT_API_ENABLED' => '1', 'TRAINING_BOT_TRAINER_BINDINGS_JSON' => '{"22":7,"33":8}',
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
            self::assertSame(403, $request('teams&from=2026-12-01', $write)[0]);
            self::assertSame(403, $request('plans&telegram_user_id=99&from=2026-12-01', $write)[0]);
            self::assertSame(401, $request('plans&telegram_user_id=22&from=2026-12-01', $read)[0]);
            $plans = $request('plans&telegram_user_id=22&from=2026-12-01', $write);
            self::assertSame([10], array_column($plans[1]['plans'], 'id'));
            self::assertSame(403, $request('plan&telegram_user_id=22&plan_id=20', $write)[0]);
            self::assertCount(2, $request('plan&telegram_user_id=22&plan_id=10', $write)[1]['participants']);
            $legacy = $this->payload();
            $legacy['schema_version'] = 'training-submission-v1';
            self::assertSame(422, $request('submit', $write, $legacy)[0]);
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

    public function testConcurrentPlanChangeRejectsStaleVoiceDraft(): void
    {
        $p = $this->database();
        $p->exec("UPDATE planovane_treninky SET datum='2026-12-02' WHERE id=10");
        try {
            \trainingBotPlannedSubmit($p, $this->payload());
            self::fail('Stale plan accepted');
        } catch (\DomainException $e) {
            self::assertSame(409, $e->getCode());
            self::assertSame(0, (int) $p->query('SELECT COUNT(*) FROM treninky')->fetchColumn());
        }
    }

}
