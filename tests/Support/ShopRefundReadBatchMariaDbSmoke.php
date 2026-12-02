<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (getenv('EVIDENCE_SHOP_REFUND_SYNTHETIC') !== '1') {
    throw new RuntimeException('An explicit synthetic MariaDB test flag is required.');
}

require_once __DIR__ . '/QueryProfilePdo.php';
require_once dirname(__DIR__, 2) . '/includes/shop_payment_presentation.php';

use Tests\Support\QueryProfilePdo;

$host = getenv('EVIDENCE_MARIADB_SMOKE_HOST') ?: '127.0.0.1';
$port = getenv('EVIDENCE_MARIADB_SMOKE_PORT') ?: '3306';
if (!in_array($host, ['127.0.0.1', 'localhost'], true)
    || preg_match('/\A[1-9][0-9]{0,4}\z/', $port) !== 1
    || (int)$port > 65535) {
    throw new RuntimeException('Only a local synthetic MariaDB service is allowed.');
}

$database = 'evidence_shop_refund_synthetic_' . bin2hex(random_bytes(5));
$server = new PDO('mysql:host=' . $host . ';port=' . $port . ';charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$server->exec('CREATE DATABASE `' . $database . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

try {
    $pdo = new QueryProfilePdo('mysql:host=' . $host . ';port=' . $port . ';dbname=' . $database . ';charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $pdo->exec('CREATE TABLE accounting_refund_payments (decision_id INT, amount_minor INT, effective_on DATE) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE accounting_refund_decisions (id INT PRIMARY KEY, original_movement_id INT, '
        . 'original_document_id INT NULL, currency VARCHAR(3)) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE accounting_movements (id INT PRIMARY KEY, currency VARCHAR(3), '
        . 'case_type VARCHAR(30), case_id INT) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE accounting_documents (id INT PRIMARY KEY, status VARCHAR(30), '
        . 'source_type VARCHAR(30), source_id INT) ENGINE=InnoDB');

    $pdo->exec("INSERT INTO accounting_movements VALUES (1,'CZK','shop_order',99),"
        . "(2,'CZK','shop_order',2),(3,'EUR','shop_order',3),(4,'CZK','shop_order',4),"
        . "(5,'czk','shop_order',5)");
    $pdo->exec("INSERT INTO accounting_documents VALUES (1,'issued','order',1),(3,'issued','order',3)");
    $pdo->exec("INSERT INTO accounting_refund_decisions VALUES (1,1,1,'CZK'),(2,2,NULL,'CZK'),"
        . "(3,3,3,'EUR'),(4,4,NULL,'EUR'),(5,5,NULL,'czk')");
    $pdo->exec("INSERT INTO accounting_refund_payments VALUES (1,4000,'2026-01-10'),"
        . "(1,6000,'2026-01-12'),(2,3000,'2026-01-11'),(3,10000,'2026-01-13'),"
        . "(4,10000,'2026-01-14'),(5,5000,'2026-01-15')");

    $orders = [
        ['id' => 1, 'payment_record_status' => 'paid', 'total_minor' => 10000, 'currency' => 'CZK', 'refund_sent_at' => null],
        ['id' => 2, 'payment_record_status' => 'refund_required', 'total_minor' => 10000, 'currency' => 'CZK', 'refund_sent_at' => null],
        ['id' => 3, 'payment_record_status' => 'paid', 'total_minor' => 10000, 'currency' => 'EUR', 'refund_sent_at' => null],
        ['id' => 4, 'payment_record_status' => 'pending', 'total_minor' => 10000, 'currency' => 'CZK', 'refund_sent_at' => null],
        ['id' => 5, 'payment_record_status' => 'paid', 'total_minor' => 10000, 'currency' => 'CZK', 'refund_sent_at' => null],
    ];
    $single = array_map(static fn (array $order): array => shopOrderPaymentPresentation($pdo, $order), $orders);
    $pdo->profile = [];
    $pdo->profiling = true;
    $batch = shopOrderPaymentPresentations($pdo, $orders);
    $profile = $pdo->profile;
    $pdo->profiling = false;
    if ($batch !== $single || count($profile) !== 3
        || $batch[0]['status'] !== 'refunded' || $batch[0]['refunded_on'] !== '2026-01-12'
        || $batch[1]['status'] !== 'partially_refunded' || $batch[1]['refunded_minor'] !== 3000
        || $batch[2]['status'] !== 'refunded' || $batch[3]['status'] !== 'pending'
        || $batch[4]['status'] !== 'partially_refunded' || $batch[4]['refunded_minor'] !== 5000) {
        throw new RuntimeException('MariaDB refund read parity or query budget failed.');
    }
    echo json_encode(['ok' => true, 'orders' => count($orders), 'coverage_sql' => count($profile),
        'statuses' => array_column($batch, 'status')], JSON_THROW_ON_ERROR), PHP_EOL;
} finally {
    $server->exec('DROP DATABASE `' . $database . '`');
}
