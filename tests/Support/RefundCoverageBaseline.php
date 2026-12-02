<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/QueryProfilePdo.php';
require_once dirname(__DIR__, 2) . '/includes/shop_payment_presentation.php';

use Tests\Support\QueryProfilePdo;

/** @param list<float> $values */
function refundCoverageBaselinePercentile(array $values, float $percentile): float
{
    sort($values, SORT_NUMERIC);
    return $values[(int)floor((count($values) - 1) * $percentile)];
}

foreach ([1, 50, 100] as $orderCount) {
    $pdo = new QueryProfilePdo('sqlite::memory:');
    $pdo->exec('CREATE TABLE accounting_refund_payments (decision_id INTEGER, amount_minor INTEGER, effective_on TEXT); '
        . 'CREATE TABLE accounting_refund_decisions (id INTEGER PRIMARY KEY, original_movement_id INTEGER, '
        . 'original_document_id INTEGER, currency TEXT); '
        . 'CREATE TABLE accounting_movements (id INTEGER PRIMARY KEY, currency TEXT, case_type TEXT, case_id INTEGER); '
        . 'CREATE TABLE accounting_documents (id INTEGER PRIMARY KEY, status TEXT, source_type TEXT, source_id INTEGER)');
    $orders = [];
    for ($orderId = 1; $orderId <= $orderCount; $orderId++) {
        $pdo->exec("INSERT INTO accounting_movements VALUES($orderId,'CZK','shop_order',$orderId)");
        $pdo->exec("INSERT INTO accounting_documents VALUES($orderId,'issued','order',$orderId)");
        if ($orderId % 5 !== 0) {
            $amount = $orderId % 5 === 1 ? 4000 : 10000;
            $pdo->exec("INSERT INTO accounting_refund_decisions VALUES($orderId,$orderId,$orderId,'CZK')");
            $pdo->exec("INSERT INTO accounting_refund_payments VALUES($orderId,$amount,'2026-01-12')");
        }
        $orders[] = [
            'id' => $orderId,
            'payment_record_status' => 'paid',
            'total_minor' => 10000,
            'currency' => 'CZK',
            'refund_sent_at' => null,
        ];
    }
    $renderViews = static function () use ($pdo, $orders): array {
        $views = [];
        foreach ($orders as $order) {
            $views[] = shopOrderPaymentPresentation($pdo, $order);
        }
        return $views;
    };

    $pdo->profiling = true;
    $views = $renderViews();
    $profile = $pdo->profile;
    $pdo->profiling = false;

    $tableProbes = 0;
    $coverageAggregates = 0;
    foreach ($profile as $entry) {
        if (str_starts_with($entry['sql'], 'SELECT 1 FROM accounting_')) {
            $tableProbes++;
        }
        if (str_contains($entry['sql'], 'COALESCE(SUM(p.amount_minor)')) {
            $coverageAggregates++;
        }
    }
    $timesMs = [];
    for ($iteration = 0; $iteration < 30; $iteration++) {
        $start = hrtime(true);
        $renderViews();
        $timesMs[] = (hrtime(true) - $start) / 1e6;
    }
    echo json_encode([
        'orders' => $orderCount,
        'sql_total' => count($profile),
        'table_probe' => $tableProbes,
        'coverage_aggregate' => $coverageAggregates,
        'median_ms' => round(refundCoverageBaselinePercentile($timesMs, 0.5), 3),
        'p95_ms' => round(refundCoverageBaselinePercentile($timesMs, 0.95), 3),
        'statuses' => array_count_values(array_column($views, 'status')),
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), PHP_EOL;
}
