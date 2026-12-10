<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/staff_account_lifecycle.php';

function systemAdminRaceConnection(string $database = ''): PDO
{
    $port = (int)(getenv('EVIDENCE_MARIADB_SMOKE_PORT') ?: 3306);
    return new PDO('mysql:host=127.0.0.1;port=' . $port . ';dbname=' . $database . ';charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

if (($argv[1] ?? '') === 'worker') {
    $database = $argv[2] ?? '';
    $id = (int)($argv[3] ?? 0);
    if (!preg_match('/\Akis_staff_race_[a-f0-9]{12}\z/', $database) || !in_array($id, [1, 2], true)) {
        exit(2);
    }
    $pdo = systemAdminRaceConnection($database);
    $_SESSION = ['trener_id' => $id, 'trener_session_version' => 1,
        'staff_active_position' => 'system_admin', 'staff_is_superadmin' => true];
    echo 'ready', PHP_EOL;
    fflush(STDOUT);
    try {
        staffAccountSave($pdo, $id, $id, 'LOCALHOST ' . $id, "worker$id@example.invalid", '', 'admin', [], 1, 'LOCALHOST parallel revocation', true);
        echo 'changed', PHP_EOL;
    } catch (DomainException $exception) {
        if (!str_contains($exception->getMessage(), 'poslednímu aktivnímu')) {
            throw $exception;
        }
        echo 'blocked', PHP_EOL;
    }
    exit;
}

$database = 'kis_staff_race_' . bin2hex(random_bytes(6));
$server = systemAdminRaceConnection();
$server->exec('CREATE DATABASE ' . $database);
$processes = [];
try {
    $pdo = systemAdminRaceConnection($database);
    $pdo->exec("CREATE TABLE treneri(id INT AUTO_INCREMENT PRIMARY KEY,jmeno VARCHAR(100),email VARCHAR(200),heslo VARCHAR(255),
        role ENUM('trener','hlavni','admin'),aktivni TINYINT DEFAULT 1,session_version INT DEFAULT 1) ENGINE=InnoDB");
    $insert = $pdo->prepare("INSERT INTO treneri(jmeno,email,heslo,role) VALUES(?,?,?,'admin')");
    $hash = trainer_password_hash('LOCALHOST system administrator fixture');
    foreach ([1, 2] as $id) {
        $insert->execute(['LOCALHOST ' . $id, "worker$id@example.invalid", $hash]);
    }
    foreach (['20260821150000_staff_workspaces.php', '20260822180000_staff_account_events.php'] as $file) {
        $migration = require dirname(__DIR__, 2) . '/migrations/' . $file;
        $migration['up']($pdo);
    }

    $pdo->beginTransaction();
    staffAccessLock($pdo);
    foreach ([1, 2] as $id) {
        $process = proc_open([PHP_BINARY, __FILE__, 'worker', $database, (string)$id], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (!is_resource($process)) {
            throw new RuntimeException('Cannot start a MariaDB race worker.');
        }
        $processes[] = [$process, $pipes];
    }
    foreach ($processes as [, $pipes]) {
        if (trim((string)fgets($pipes[1])) !== 'ready') {
            throw new RuntimeException('MariaDB race worker did not reach the shared lock.');
        }
    }
    $pdo->commit();

    $results = [];
    foreach ($processes as [$process, $pipes]) {
        $results[] = trim(stream_get_contents($pipes[1]));
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        if (proc_close($process) !== 0 || $error !== '') {
            throw new RuntimeException('MariaDB race worker failed: ' . $error);
        }
    }
    sort($results);
    $active = (int)$pdo->query('SELECT COUNT(*) FROM staff_superadmins s JOIN treneri t ON t.id=s.trainer_id WHERE t.aktivni=1')->fetchColumn();
    $audits = (int)$pdo->query("SELECT COUNT(*) FROM staff_position_assignment_events WHERE action='superadmin_revoked'")->fetchColumn();
    if ($results !== ['blocked', 'changed'] || $active !== 1 || $audits !== 1) {
        throw new RuntimeException('Concurrent changes must leave one active superadmin and one revocation event.');
    }
    echo 'PASS: one concurrent revocation committed, one blocked; one active grant and one audit event (MariaDB ',
    $pdo->query('SELECT VERSION()')->fetchColumn(), ')', PHP_EOL;
} finally {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($processes as [$process, $pipes]) {
        if (is_resource($process)) {
            proc_terminate($process);
            foreach ($pipes as $pipe) {
                if (is_resource($pipe)) {
                    fclose($pipe);
                }
            }
            proc_close($process);
        }
    }
    unset($pdo);
    $server->exec('DROP DATABASE ' . $database);
}
