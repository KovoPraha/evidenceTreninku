<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;
use Tests\Support\QueryProfilePdo;

require_once dirname(__DIR__, 2) . '/includes/shop_payment_presentation.php';

final class ShopRefundReadBatchTest extends TestCase
{
    private function database(bool $caseInsensitiveCurrency = false): QueryProfilePdo
    {
        $pdo = new QueryProfilePdo('sqlite::memory:');
        $currencyColumn = $caseInsensitiveCurrency ? 'TEXT COLLATE NOCASE' : 'TEXT';
        $pdo->exec('CREATE TABLE accounting_refund_payments (decision_id INTEGER, amount_minor INTEGER, effective_on TEXT); '
            . 'CREATE TABLE accounting_refund_decisions (id INTEGER PRIMARY KEY, original_movement_id INTEGER, '
            . "original_document_id INTEGER, currency $currencyColumn); "
            . "CREATE TABLE accounting_movements (id INTEGER PRIMARY KEY, currency $currencyColumn, case_type TEXT, case_id INTEGER); "
            . 'CREATE TABLE accounting_documents (id INTEGER PRIMARY KEY, status TEXT, source_type TEXT, source_id INTEGER)');
        return $pdo;
    }

    /** @return array<string,mixed> */
    private function order(int $id, string $status = 'paid', string $currency = 'CZK', ?string $refundSentAt = null): array
    {
        return [
            'id' => $id,
            'payment_record_status' => $status,
            'total_minor' => 10000,
            'currency' => $currency,
            'refund_sent_at' => $refundSentAt,
        ];
    }

    public function testBatchMatchesSingleOrderForDocumentLegacyCurrencyAndUnassignedCases(): void
    {
        $pdo = $this->database();
        $pdo->exec("INSERT INTO accounting_movements VALUES
            (1,'CZK','shop_order',99),(2,'CZK','shop_order',2),(3,'CZK','shop_order',3),
            (4,'CZK','shop_order',4),(5,'CZK','shop_order',5),(6,'EUR','shop_order',6),
            (7,'EUR','shop_order',7),(8,'CZK','other',8),(9,'CZK','shop_order',9),
            (10,'EUR','shop_order',10),(13,'CZK','shop_order',13);
            INSERT INTO accounting_documents VALUES
            (1,'issued','order',1),(4,'draft','order',4),(5,'issued','member_charge',5),
            (6,'issued','order',6),(7,'issued','order',7),(10,'issued','order',10);
            INSERT INTO accounting_refund_decisions VALUES
            (1,1,1,'CZK'),(2,2,NULL,'CZK'),(3,3,NULL,'CZK'),(4,4,4,'CZK'),
            (5,5,5,'CZK'),(6,6,6,'EUR'),(7,7,7,'CZK'),(8,8,NULL,'CZK'),
            (9,9,NULL,'CZK'),(10,10,10,'EUR'),(13,13,999,'CZK'),(14,1,1,'CZK');
            INSERT INTO accounting_refund_payments VALUES
            (1,4000,'2026-01-10'),(1,2000,'2026-01-11'),(14,4000,'2026-01-12'),(2,2000,'2026-01-11'),
            (3,5000,'2026-01-13'),(4,10000,'2026-01-13'),(5,10000,'2026-01-13'),
            (6,10000,'2026-01-13'),(7,10000,'2026-01-13'),(8,10000,'2026-01-13'),
            (9,10000,'2026-01-13'),(10,10000,'2026-01-14'),(13,10000,'2026-01-13')");
        $orders = [
            $this->order(1), $this->order(2), $this->order(3, 'refund_required'),
            $this->order(4), $this->order(5), $this->order(6), $this->order(7),
            $this->order(8), $this->order(9, 'pending', 'CZK', '2026-01-09'),
            $this->order(10, 'paid', 'EUR'), $this->order(11, 'refunded', 'CZK', '2026-01-08'),
            $this->order(12, 'paid', 'CZK', '2026-01-07'), $this->order(13),
        ];
        $single = array_map(static fn (array $order): array => \shopOrderPaymentPresentation($pdo, $order), $orders);
        self::assertSame($single, \shopOrderPaymentPresentations($pdo, $orders));
        self::assertSame(['status' => 'refunded', 'refunded_minor' => 10000, 'refunded_on' => '2026-01-12'], $single[0]);
        self::assertSame('partially_refunded', $single[1]['status']);
        self::assertSame('partially_refunded', $single[2]['status']);
        self::assertSame(5000, $single[2]['refunded_minor']);
        self::assertSame('paid', $single[3]['status']);
        self::assertSame('paid', $single[4]['status']);
        self::assertSame('paid', $single[5]['status']);
        self::assertSame('paid', $single[6]['status']);
        self::assertSame('paid', $single[7]['status']);
        self::assertSame('pending', $single[8]['status']);
        self::assertSame('refunded', $single[9]['status']);
        self::assertSame('refunded', $single[10]['status']);
        self::assertSame('2026-01-07', $single[11]['refunded_on']);
        self::assertSame('paid', $single[12]['status']);
    }

    public function testBatchUsesConstantCoverageQueriesForUpToTwoHundredAuthorizedOrders(): void
    {
        foreach ([1, 50, 100, 200] as $count) {
            $pdo = $this->database();
            $orders = [];
            for ($id = 1; $id <= $count; $id++) {
                $orders[] = $this->order($id);
            }
            $pdo->profiling = true;
            $views = \shopOrderPaymentPresentations($pdo, $orders);
            self::assertCount($count, $views);
            self::assertCount(3, $pdo->profile, "Expected two schema probes and one aggregate for $count orders");
            self::assertStringContainsString('SUM(p.amount_minor)', $pdo->profile[2]['sql']);
            $pdo->profile = [];
            self::assertSame([], \shopOrderPaymentPresentations($pdo, []));
            self::assertSame([], $pdo->profile);
            self::assertSame('pending', \shopOrderPaymentPresentations($pdo, [$this->order(999, 'pending')])[0]['status']);
            self::assertSame([], $pdo->profile);
        }
    }

    public function testBatchFollowsDatabaseCurrencyCollationLikeSingleOrderHelper(): void
    {
        foreach ([false, true] as $caseInsensitive) {
            $pdo = $this->database($caseInsensitive);
            $pdo->exec("INSERT INTO accounting_movements VALUES(1,'czk','shop_order',1);
                INSERT INTO accounting_refund_decisions VALUES(1,1,NULL,'czk');
                INSERT INTO accounting_refund_payments VALUES(1,5000,'2026-01-12')");
            $order = $this->order(1, 'paid', 'CZK');
            $single = \shopOrderPaymentPresentation($pdo, $order);
            $batch = \shopOrderPaymentPresentations($pdo, [$order])[0];
            self::assertSame($single, $batch);
            self::assertSame($caseInsensitive ? 'partially_refunded' : 'paid', $batch['status']);
        }
    }

    public function testBatchPreservesMissingTableFallbackAndDoesNotReadForeignOrder(): void
    {
        $pdo = new QueryProfilePdo('sqlite::memory:');
        $pdo->profiling = true;
        $orders = [$this->order(1, 'paid', 'CZK', '2026-01-09')];
        self::assertSame(
            [\shopOrderPaymentPresentationWithCoverage($orders[0], ['total' => 0, 'last_date' => null])],
            \shopOrderPaymentPresentations($pdo, $orders)
        );
        // The profiler records successful executes; the missing-table probe fails before recording.
        self::assertSame([], $pdo->profile);

        $pdo->exec('CREATE TABLE accounting_refund_payments (decision_id INTEGER, amount_minor INTEGER, effective_on TEXT)');
        $pdo->profile = [];
        self::assertSame('paid', \shopOrderPaymentPresentations($pdo, $orders)[0]['status']);
        self::assertCount(1, $pdo->profile);

        $pdo = $this->database();
        $pdo->exec("INSERT INTO accounting_movements VALUES(99,'CZK','shop_order',99);
            INSERT INTO accounting_refund_decisions VALUES(99,99,NULL,'CZK');
            INSERT INTO accounting_refund_payments VALUES(99,10000,'2026-01-12')");
        $pdo->profiling = true;
        self::assertSame('paid', \shopOrderPaymentPresentations($pdo, [$this->order(1)])[0]['status']);
        self::assertCount(3, $pdo->profile);
        self::assertSame(0, \accountingLedgerOrderRefundCoverageBatch($pdo, [1 => 'CZK'])[1]['total']);
    }
}
