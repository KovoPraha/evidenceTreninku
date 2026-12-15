<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/migration_runner.php';

if (PHP_SAPI !== 'cli' || !ctype_digit((string) getenv('EVIDENCE_MARIADB_SMOKE_PORT'))) {
    throw new RuntimeException('Explicit isolated MariaDB port required.');
}

function boardCheck(bool $ok, string $reason): void
{
    if (!$ok) {
        throw new RuntimeException($reason);
    }
}

final class BoardInterruptedConnection extends PDO
{
    public bool $interrupt = false;

    public function exec(string $statement): int|false
    {
        if ($this->interrupt && str_contains($statement, 'CREATE TABLE IF NOT EXISTS announcement_board_dispatch ')) {
            $this->interrupt = false;
            throw new RuntimeException('Simulated interruption after three tables');
        }
        return parent::exec($statement);
    }
}

$dsn = 'mysql:host=127.0.0.1;port=' . getenv('EVIDENCE_MARIADB_SMOKE_PORT') . ';charset=utf8mb4';
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false];
$server = new PDO($dsn, 'root', '', $options);
$board = '20261215140000_kis_announcement_board';
$subjects = '20261215180000_club_subject_memberships';
$catalog = EvidenceMigrationCatalog::load(dirname(__DIR__, 2) . '/migrations');
$prepare = '20261215135959_announcement_unsigned_keys';
$subset = array_intersect_key($catalog, array_flip([$prepare, $board, $subjects]));
$ledgerQuery = 'SELECT id, checksum, execution_ms, applied_at FROM evidence_schema_migrations ORDER BY id';

foreach (['fresh', 'historical', 'interrupted', 'incompatible'] as $case) {
    $db = 'evidence_board_regression_' . bin2hex(random_bytes(6));
    $server->exec("CREATE DATABASE `$db` CHARACTER SET utf8mb4");
    try {
        $pdo = new BoardInterruptedConnection($dsn . ';dbname=' . $db, 'root', '', $options);
        $pdo->exec('CREATE TABLE nastaveni (klic VARCHAR(30) PRIMARY KEY, hodnota VARCHAR(30)) ENGINE=InnoDB');
        $pdo->exec("INSERT INTO nastaveni VALUES ('schema_version','2.20.2')");
        $pdo->exec('CREATE TABLE sportovci (id INT PRIMARY KEY) ENGINE=InnoDB');
        $pdo->exec('CREATE TABLE club_teams (id BIGINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB');
        $pdo->exec('CREATE TABLE roster_messages (id BIGINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB');
        $sign = $case === 'fresh' ? '' : 'UNSIGNED';
        $pdo->exec("CREATE TABLE oznameni (id INT $sign AUTO_INCREMENT PRIMARY KEY) ENGINE=InnoDB");
        $pdo->exec("CREATE TABLE oznameni_targets (oznameni_id INT $sign NOT NULL,
            target_type ENUM('skupina','podskupina','sportovec') NOT NULL, target_id INT $sign NOT NULL,
            PRIMARY KEY(oznameni_id,target_type,target_id), FOREIGN KEY(oznameni_id) REFERENCES oznameni(id) ON DELETE CASCADE) ENGINE=InnoDB");
        $pdo->exec('INSERT INTO oznameni VALUES (42)');
        $pdo->exec("INSERT INTO oznameni_targets VALUES (42,'sportovec',21)");
        $subjectRunner = new EvidenceMigrationRunner($pdo, [$subjects => $catalog[$subjects]]);
        boardCheck($subjectRunner->apply()['current'], 'Subject release');
        $before = $pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC);
        $runner = new EvidenceMigrationRunner($pdo, $subset);
        if ($case === 'incompatible') {
            $pdo->exec('CREATE TABLE announcement_board (announcement_id INT PRIMARY KEY) ENGINE=InnoDB');
            $pdo->exec('INSERT INTO announcement_board VALUES (42)');
            try {
                $runner->apply();
                throw new LogicException('Incompatible partial DDL accepted');
            } catch (RuntimeException $error) {
                boardCheck($error->getMessage() === 'Incompatible partial announcement board schema', 'Unexpected failure');
            }
            boardCheck((int) $pdo->query('SELECT announcement_id FROM announcement_board')->fetchColumn() === 42, 'Partial data preserved');
            boardCheck($pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC) === $before, 'Rejected DDL not recorded');
            echo "PASS incompatible partial schema rejected\n";
            continue;
        }
        if ($case === 'historical') {
            try {
                (new EvidenceMigrationRunner($pdo, [$board => $catalog[$board], $subjects => $catalog[$subjects]]))->apply();
                throw new LogicException('Original signed FK unexpectedly accepted');
            } catch (PDOException $error) {
                boardCheck(($error->errorInfo[1] ?? null) === 1005 && str_contains($error->getMessage(), '150'), 'Reproduce FK errno 150');
            }
            boardCheck($pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC) === $before, 'Failed migration not recorded');
        }
        if ($case === 'interrupted') {
            $pdo->interrupt = true;
            try {
                $runner->apply();
                throw new LogicException('Expected an interruption');
            } catch (RuntimeException $error) {
                boardCheck($error->getMessage() === 'Simulated interruption after three tables', 'Wrong interruption');
            }
            boardCheck((int) $pdo->query("SELECT COUNT(*) FROM information_schema.TABLES
                WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME LIKE 'announcement_board%'")->fetchColumn() === 3, 'Partial tables');
            boardCheck(!$runner->check()['current'], 'Partial DDL cannot be current');
            boardCheck($pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC) === $before, 'Premature ledger write');
        }
        boardCheck($runner->apply()['current'] && $runner->check()['pending'] === [], 'Install or resume');
        $after = $pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC);
        boardCheck(count($after) === 4 && [$after[0], $after[3]] === $before, 'Baseline and subjects unchanged');
        boardCheck($after[2]['id'] === $board && hash_equals($catalog[$board]['checksum'], $after[2]['checksum']), 'Board checksum');
        boardCheck($after[1]['checksum'] === $catalog[$prepare]['checksum'], 'Preparation checksum');
        ($subset[$prepare]['up'])($pdo);
        boardCheck(($subset[$prepare]['verify'])($pdo), 'Preparation postcondition');
        ($subset[$board]['up'])($pdo);
        boardCheck((int) $pdo->query('SELECT target_id FROM oznameni_targets WHERE oznameni_id=42')->fetchColumn() === 21, 'Existing target preserved');
        boardCheck(($subset[$board]['verify'])($pdo) && ($subset[$subjects]['verify'])($pdo), 'Both postconditions');
        boardCheck($runner->apply()['current'] && $pdo->query($ledgerQuery)->fetchAll(PDO::FETCH_ASSOC) === $after, 'Replay');
        $bad = $subset;
        $bad[$board]['checksum'] = str_repeat('0', 64);
        try {
            (new EvidenceMigrationRunner($pdo, $bad))->apply();
            throw new LogicException('Unexpected checksum accepted');
        } catch (EvidenceMigrationException $error) {
            boardCheck($error->reason === 'applied_checksum_mismatch', 'Checksum guard');
        }
        $fk = $pdo->query("SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME LIKE 'announcement_board%' AND DELETE_RULE='RESTRICT'");
        boardCheck((int) $fk->fetchColumn() === 10, 'All foreign keys');
        try {
            $pdo->exec("INSERT INTO announcement_board_targets VALUES (777,888)");
            throw new LogicException('Orphan accepted');
        } catch (PDOException $error) {
            boardCheck(($error->errorInfo[1] ?? null) === 1452, 'Orphan rejection');
        }
        $pdo->exec("INSERT INTO announcement_board (announcement_id,actor_position,state,target_mode,publish_at,request_key,author_name)
            VALUES (42,'coach','draft','all',NOW(),'sample','fixture')");
        try {
            $pdo->exec('DELETE FROM oznameni WHERE id=42');
            throw new LogicException('Parent deletion accepted');
        } catch (PDOException $error) {
            boardCheck(($error->errorInfo[1] ?? null) === 1451, 'Parent deletion restricted');
        }
        echo "PASS $case\n";
    } finally {
        $server->exec("DROP DATABASE `$db`");
    }
}
