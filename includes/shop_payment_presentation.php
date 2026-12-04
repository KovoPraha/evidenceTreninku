<?php

declare(strict_types=1);
require_once __DIR__.'/accounting_ledger.php';
require_once __DIR__ . '/accounting_refund_read_batch.php';

/** Read-only customer view. Caller must first authorize access to the order. */
function shopOrderPaymentPresentation(PDO $pdo, array $order): array
{
    $status = (string)$order['payment_record_status'];
    $coverage = in_array($status, ['paid', 'refund_required'], true)
        ? accountingLedgerOrderRefundCoverage($pdo, (int)$order['id'], (string)$order['currency'])
        : ['total' => 0, 'last_date' => null];
    return shopOrderPaymentPresentationWithCoverage($order, $coverage);
}

/**
 * Read-only views for an already authorized list, aligned with its input order.
 *
 * @param list<array<string,mixed>> $orders
 * @return list<array{status:string,refunded_minor:int,refunded_on:mixed}>
 */
function shopOrderPaymentPresentations(PDO $pdo, array $orders): array
{
    $orderCurrencies = [];
    foreach ($orders as $order) {
        if (in_array((string)$order['payment_record_status'], ['paid', 'refund_required'], true)) {
            $orderCurrencies[(int)$order['id']] = (string)$order['currency'];
        }
    }
    $coverageByOrder = accountingLedgerOrderRefundCoverageBatch($pdo, $orderCurrencies);
    $views = [];
    foreach ($orders as $order) {
        $views[] = shopOrderPaymentPresentationWithCoverage(
            $order,
            $coverageByOrder[(int)$order['id']] ?? ['total' => 0, 'last_date' => null]
        );
    }
    return $views;
}

/**
 * @param array<string,mixed> $order
 * @param array{total:int,last_date:?string} $coverage
 * @return array{status:string,refunded_minor:int,refunded_on:mixed}
 */
function shopOrderPaymentPresentationWithCoverage(array $order, array $coverage): array
{
    $status = (string)$order['payment_record_status'];
    $result = ['status' => $status, 'refunded_minor' => 0, 'refunded_on' => $order['refund_sent_at'] ?? null];
    if (!in_array($status, ['paid', 'refund_required'], true)) {
        return $result;
    }
    if ($coverage['total'] <= 0) {
        return $result;
    }
    $result['status'] = $coverage['total'] >= (int)$order['total_minor'] ? 'refunded' : 'partially_refunded';
    $result['refunded_minor'] = $coverage['total'];
    $result['refunded_on'] = $coverage['last_date'];
    return $result;
}
