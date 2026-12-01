<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/club_makeup.php';

function externalPaymentSmokePdo(string $database = ''): PDO
{
    $host = getenv('EVIDENCE_MARIADB_SMOKE_HOST') ?: '127.0.0.1';
    $port = getenv('EVIDENCE_MARIADB_SMOKE_PORT') ?: '3306';
    if (preg_match('/\A[1-9][0-9]{0,4}\z/', $port) !== 1 || (int) $port > 65535) {
        throw new RuntimeException('Invalid MariaDB smoke port.');
    }
    return new PDO('mysql:host=' . $host . ';port=' . $port . ';'
        . ($database !== '' ? 'dbname=' . $database . ';' : '') . 'charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
}

const EXTERNAL_PAYMENT_SMOKE_DB = 'evidence_makeup_external_payment_smoke_test';

if (($argv[1] ?? '') === '--worker') {
    $mode = (string) ($argv[2] ?? '');
    if (!in_array($mode, ['excuse', 'reservation'], true)) {
        throw new InvalidArgumentException('Invalid payment race mode.');
    }
    $worker = externalPaymentSmokePdo(EXTERNAL_PAYMENT_SMOKE_DB);
    $worker->exec("INSERT INTO smoke_worker_ready(mode) VALUES ('" . $mode . "')");
    $worker->beginTransaction();
    try {
        if ($mode === 'excuse') {
            $result = clubMakeupExcuseEntitlement($worker, 10, 42, new DateTimeImmutable('2027-01-30 09:00:00')) !== null;
        } else {
            $result = clubMakeupCreditUsableOn($worker, [
                'status' => 'available', 'expires_on' => '2027-06-30',
                'source_enrollment_id' => 100, 'carry_offer_id' => 2, 'sportovec_id' => 42,
            ], '2027-02-01');
        }
        $worker->commit();
        echo json_encode(['result' => $result], JSON_THROW_ON_ERROR) . PHP_EOL;
    } catch (Throwable $exception) {
        if ($worker->inTransaction()) {
            $worker->rollBack();
        }
        throw $exception;
    }
    exit(0);
}

$server = externalPaymentSmokePdo();
$server->exec('DROP DATABASE IF EXISTS ' . EXTERNAL_PAYMENT_SMOKE_DB);
$server->exec('CREATE DATABASE ' . EXTERNAL_PAYMENT_SMOKE_DB . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
try {
    $pdo = externalPaymentSmokePdo(EXTERNAL_PAYMENT_SMOKE_DB);
    foreach ([
        'CREATE TABLE planovane_treninky (id INT PRIMARY KEY,datum DATE,cas_od TIME,stav VARCHAR(30)) ENGINE=InnoDB',
        'CREATE TABLE training_roster_links (plan_id INT,team_id INT) ENGINE=InnoDB',
        'CREATE TABLE club_program_offers (id INT PRIMARY KEY,program_id INT,team_id INT,starts_on DATE,ends_on DATE) ENGINE=InnoDB',
        'CREATE TABLE club_program_enrollments (id INT PRIMARY KEY,offer_id INT,sportovec_id INT,status VARCHAR(30),'
            . 'valid_from DATE,valid_to DATE,source_order_item_id INT NULL,external_payment_status VARCHAR(30)) ENGINE=InnoDB',
        'CREATE TABLE shop_order_items (id INT PRIMARY KEY,line_amount_minor INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_policies (id INT PRIMARY KEY,enabled TINYINT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_offer_policies (offer_id INT,policy_id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_excuse_rules (plan_id INT,policy_id INT,excuse_hours INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_offer_routes (id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_offer_periods (id INT,offer_id INT,period_kind VARCHAR(30)) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_slots (id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_credits (id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_reservations (id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_events (id INT) ENGINE=InnoDB',
        'CREATE TABLE club_makeup_config_events (id INT) ENGINE=InnoDB',
        'CREATE TABLE smoke_worker_ready (mode VARCHAR(30) PRIMARY KEY) ENGINE=InnoDB',
    ] as $statement) {
        $pdo->exec($statement);
    }
    $pdo->exec("INSERT INTO planovane_treninky VALUES (10,'2027-02-01','10:00:00','planovany')");
    $pdo->exec('INSERT INTO training_roster_links VALUES (10,5)');
    $pdo->exec("INSERT INTO club_program_offers VALUES (1,9,5,'2026-09-01','2026-12-31'),"
        . "(2,9,5,'2027-01-01','2027-06-30')");
    $pdo->exec("INSERT INTO club_program_enrollments VALUES (100,1,42,'active','2026-09-01','2026-12-31',NULL,'confirmed'),"
        . "(101,2,42,'active','2027-01-01','2027-06-30',NULL,'unconfirmed')");
    $pdo->exec('INSERT INTO club_makeup_policies VALUES (1,1)');
    $pdo->exec('INSERT INTO club_makeup_offer_policies VALUES (2,1)');
    $pdo->exec('INSERT INTO club_makeup_excuse_rules VALUES (10,1,24)');
    $pdo->exec('SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED');

    foreach (['excuse' => ['confirmed', true], 'reservation' => ['revoked', false]] as $mode => [$status, $expected]) {
        $pdo->beginTransaction();
        $pdo->exec("UPDATE club_program_enrollments SET external_payment_status='" . $status . "' WHERE id=101");
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --worker ' . escapeshellarg($mode);
        $pipes = [];
        $process = proc_open($command, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes);
        if (!is_resource($process)) {
            throw new RuntimeException('Cannot start payment race worker.');
        }
        fclose($pipes[0]);
        $ready = $pdo->prepare('SELECT 1 FROM smoke_worker_ready WHERE mode=?');
        $deadline = microtime(true) + 5.0;
        do {
            $ready->execute([$mode]);
            if ($ready->fetchColumn()) {
                break;
            }
            usleep(20000);
        } while (microtime(true) < $deadline);
        if (microtime(true) >= $deadline) {
            throw new RuntimeException('Payment race worker did not become ready.');
        }
        usleep(350000);
        if (!proc_get_status($process)['running']) {
            throw new RuntimeException('Payment-dependent read did not wait for locked enrollment: ' . $mode);
        }
        $pdo->commit();
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        if (proc_close($process) !== 0) {
            throw new RuntimeException('Payment race worker failed: ' . $error . ' ' . $output);
        }
        $actual = json_decode((string) $output, true, 512, JSON_THROW_ON_ERROR);
        if ($actual['result'] !== $expected) {
            throw new RuntimeException('Payment race returned wrong entitlement: ' . $mode);
        }
    }
    echo "PASS external payment versus excuse and carried reservation on MariaDB\n";
} finally {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $server->exec('DROP DATABASE IF EXISTS ' . EXTERNAL_PAYMENT_SMOKE_DB);
}
