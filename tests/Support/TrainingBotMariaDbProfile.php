<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require_once dirname(__DIR__, 2) . '/includes/training_bot_planned.php';

// Only a disposable, explicitly named synthetic database. Never production config.php.
$host = getenv('TRAINING_BOT_SMOKE_HOST');
if (!is_string($host) || $host === '') {
    throw new RuntimeException('TRAINING_BOT_SMOKE_HOST is required.');
}
$pdo = new PDO(
    'mysql:host=' . $host . ';dbname=club_bot_synthetic;charset=utf8mb4',
    (string) getenv('TRAINING_BOT_SMOKE_USER'),
    (string) getenv('TRAINING_BOT_SMOKE_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
putenv('TRAINING_BOT_TRAINER_BINDINGS_JSON={"22":7}');
$data = ['schema_version' => 'planned-training-v2', 'submission_id' => '12345678-1234-4123-8123-123456789012',
    'telegram_user_id' => '22', 'plan_id' => 10,
    'training' => ['duration_minutes' => 90, 'participant_ids' => [1], 'content' => 'Synthetic']];
if (($argv[1] ?? '') === 'submit') {
    $data['plan_revision'] = (string) getenv('TRAINING_BOT_SMOKE_REVISION');
    echo json_encode(trainingBotPlannedSubmit($pdo, $data), JSON_THROW_ON_ERROR);
    exit;
}
if ($pdo->query('SHOW TABLES')->fetchColumn() !== false) {
    throw new RuntimeException('Smoke requires a fresh empty synthetic database.');
}
$check = static function (bool $result, string $message): void {
    if (!$result) {
        throw new RuntimeException($message);
    }
};
$pdo->exec('CREATE TABLE treneri(id INT PRIMARY KEY,jmeno VARCHAR(100),aktivni INT NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$pdo->exec("INSERT INTO treneri VALUES(7,'Synthetic trainer',1)");
$pdo->exec("CREATE TABLE staff_user_positions(trainer_id INT,position_code VARCHAR(30)) ENGINE=InnoDB");
$pdo->exec("INSERT INTO staff_user_positions VALUES(7,'coach')");
$pdo->exec('CREATE TABLE sportovci(id INT PRIMARY KEY,jmeno VARCHAR(100),prijmeni VARCHAR(100)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$pdo->exec('CREATE TABLE planovane_treninky(id INT PRIMARY KEY,datum DATE,trener_id INT,cas_od TIME,
    kategorie VARCHAR(20),stav VARCHAR(20),trenink_id INT,nazev VARCHAR(100)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$pdo->exec('CREATE TABLE treninky(id INT AUTO_INCREMENT PRIMARY KEY,datum DATE,delka DOUBLE,kategorie VARCHAR(20),
    napln TEXT,poznamka TEXT,obrazky TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
foreach (['20260804090000_kis_teams_rosters', '20260804130000_training_roster_bridge', '20261201170000_training_bot_submissions'] as $name) {
    $migration = require dirname(__DIR__, 2) . '/migrations/' . $name . '.php';
    $migration['up']($pdo);
    $migration['up']($pdo);
    $check($migration['verify']($pdo), 'Migration verification failed.');
}
$pdo->exec("INSERT INTO club_seasons(id,code,name,starts_on,ends_on,status,created_by_trainer_id)
    VALUES(1,'2026','Synthetic','2026-01-01','2026-12-31','active',7)");
$pdo->exec("INSERT INTO club_teams(id,season_id,code,name,discipline,age_label,status,created_by_trainer_id)
    VALUES(1,1,'TEAM','Synthetic','draha','open','active',7)");

$pdo->exec('CREATE TABLE trenink_trener(trenink_id INT,trener_id INT) ENGINE=InnoDB');
$pdo->exec('CREATE TABLE trenink_sportovec(trenink_id INT,sportovec_id INT) ENGINE=InnoDB');
$pdo->exec("INSERT INTO sportovci VALUES(1,'Adam','Test')");
$pdo->exec("INSERT INTO planovane_treninky VALUES(10,'2026-12-01',7,'10:00','draha','planovany',NULL,'Synthetic')");
trainingRosterBridgeReplacePlanTeams($pdo, 10, [1], 7);
$link = (int) $pdo->query('SELECT id FROM training_roster_links WHERE plan_id=10')->fetchColumn();
$pdo->exec("INSERT INTO training_roster_expected(link_id,sportovec_id,member_valid_from_snapshot) VALUES($link,1,'2026-01-01')");

$data['plan_revision'] = trainingBotPlan($pdo, '22', 10)['revision'];
putenv('TRAINING_BOT_SMOKE_REVISION=' . $data['plan_revision']);

// Two separate PHP processes exercise InnoDB serialization, not just sequential replay.
$children = [];
for ($i = 0; $i < 2; $i++) {
    $pipes = [];
    $process = proc_open([PHP_BINARY, __FILE__, 'submit'], [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => STDERR], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException('Cannot start concurrent client.');
    }
    $children[] = [$process, $pipes[1]];
}
$ids = [];
foreach ($children as [$process, $pipe]) {
    $result = json_decode(stream_get_contents($pipe), true, 16, JSON_THROW_ON_ERROR);
    fclose($pipe);
    $check(proc_close($process) === 0, 'Concurrent submit failed.');
    $ids[] = $result['training_id'];
}
$check(count(array_unique($ids)) === 1, 'Concurrent requests produced different IDs.');
$check((int) $pdo->query('SELECT COUNT(*) FROM treninky')->fetchColumn() === 1, 'Duplicate training.');
$check((int) $pdo->query('SELECT sportovec_id FROM trenink_sportovec')->fetchColumn() === 1, 'Attendance missing');
$check((int) $pdo->query('SELECT trener_id FROM trenink_trener')->fetchColumn() === 7, 'Trainer missing');
$check($pdo->query('SELECT stav FROM planovane_treninky WHERE id=10')->fetchColumn() === 'evidovany', 'Plan not recorded');
$check((float) $pdo->query('SELECT delka FROM treninky')->fetchColumn() === 1.5, 'Duration conversion.');
$check(trainingBotRead($pdo, '2026-12-01', '2026-12-01')['trainings'][0]['source'] === 'telegram_bot', 'Missing provenance.');
$pdo->exec("UPDATE treninky SET napln='Edited',poznamka='Edited note'");
$check(trainingBotRead($pdo, '2026-12-01', '2026-12-01')['trainings'][0]['content'] === 'Edited', 'Read is stale.');
$check(isset(trainingBotSources($pdo, [['id' => $ids[0]]])[$ids[0]]), 'Provenance lost after edit.');
$pdo->exec('DELETE FROM treninky');
$check(trainingBotPlannedSubmit($pdo, $data)['deleted'] === true, 'Deleted training resurrected.');
$check((int) $pdo->query('SELECT COUNT(*) FROM treninky')->fetchColumn() === 0, 'Unexpected row after delete.');
echo "PASS: MariaDB migrations, concurrent idempotence, roster, duration, current read, provenance, deletion tombstone.\n";
