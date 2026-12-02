<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli' && realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/accounting_ledger.php';

/**
 * Read-only refund coverage for order ids already authorized by the caller.
 * The issued document is the order authority; legacy movements count only without a document.
 *
 * @param array<int,string> $orderCurrencies Order id => currency
 * @return array<int,array{total:int,last_date:?string}>
 */
function accountingLedgerOrderRefundCoverageBatch(PDO $pdo, array $orderCurrencies): array
{
    if ($orderCurrencies === []) {
        return [];
    }

    $coverage = [];
    foreach ($orderCurrencies as $orderId => $currency) {
        $coverage[(int) $orderId] = ['total' => 0, 'last_date' => null];
    }
    if (!accountingLedgerTable($pdo, 'accounting_refund_payments') || !accountingLedgerTable($pdo, 'accounting_documents')) {
        return $coverage;
    }

    $effectiveOrderId = "CASE WHEN doc.status='issued' AND doc.source_type='order' THEN doc.source_id ELSE m.case_id END";
    foreach (array_chunk($orderCurrencies, 200, true) as $orderChunk) {
        $pairs = [];
        $parameters = [];
        foreach ($orderChunk as $orderId => $currency) {
            // Match both currency columns against this order's currency using the database's own collation.
            $pairs[] = "($effectiveOrderId=? AND d.currency=? AND m.currency=?)";
            array_push($parameters, (int) $orderId, $currency, $currency);
        }
        $sql = "SELECT $effectiveOrderId AS order_id,"
            . 'SUM(p.amount_minor) AS total,MAX(p.effective_on) AS last_date '
            . 'FROM accounting_refund_payments p '
            . 'JOIN accounting_refund_decisions d ON d.id=p.decision_id '
            . 'JOIN accounting_movements m ON m.id=d.original_movement_id '
            . 'LEFT JOIN accounting_documents doc ON doc.id=d.original_document_id '
            . "WHERE ((doc.status='issued' AND doc.source_type='order') "
            . "OR (d.original_document_id IS NULL AND m.case_type='shop_order')) "
            . 'AND (' . implode(' OR ', $pairs) . ") GROUP BY $effectiveOrderId";
        $query = $pdo->prepare($sql);
        foreach ($parameters as $index => $parameter) {
            $query->bindValue($index + 1, $parameter, is_int($parameter) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $query->execute();
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $orderId = (int) $row['order_id'];
            $coverage[$orderId] = ['total' => (int) $row['total'], 'last_date' => $row['last_date']];
        }
    }
    return $coverage;
}
