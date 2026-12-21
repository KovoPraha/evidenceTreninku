<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/shop_checkout.php';
require_once dirname(__DIR__, 2) . '/includes/lesson_payments.php';

final class CustomerJourneyTest extends TestCase
{
    public function testFullPaymentQueueBeforePagination(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec('CREATE TABLE shop_orders(id INTEGER PRIMARY KEY, created_at TEXT, status TEXT,
            public_code TEXT, customer_name_snapshot TEXT, customer_email_snapshot TEXT);
            CREATE TABLE payments(id INTEGER PRIMARY KEY, payable_type TEXT, payable_id INTEGER, status TEXT,
            method TEXT, variable_symbol TEXT, due_at TEXT, paid_at TEXT, refund_sent_at TEXT,
            refund_reference TEXT, refund_confirmed_by_trainer_id INTEGER, refund_confirmation_note TEXT);
            CREATE TABLE shop_order_events(id INTEGER PRIMARY KEY, order_id INTEGER, action TEXT, actor_id INTEGER,
            note TEXT, created_at TEXT);
            CREATE TABLE shop_coupon_redemptions(order_id INTEGER, code_snapshot TEXT)');
        $order = $db->prepare("INSERT INTO shop_orders VALUES (?, '2026-01-01', ?, ?, 'Test', 'ux@example.test')");
        $payment = $db->prepare("INSERT INTO payments(payable_type,payable_id,status,variable_symbol)
            VALUES ('shop_order',?,?,?)");
        for ($i = 1; $i <= 2000; ++$i) {
            $order->execute([$i, $i === 1 ? 'cancelled' : 'placed', 'TEST-' . $i]);
            $payment->execute([$i, $i === 1 ? 'refund_required' : ($i === 2 ? 'pending' : 'paid'), 10000 + $i]);
            if (in_array($i, [199, 200, 201, 2000], true)) {
                $page = shopOrderQueue($db, '', 'finance', 1);
                self::assertSame([1, 2], array_column($page['rows'], 'id'));
                self::assertSame(2, $page['total']);
                self::assertSame($i, shopOrderQueue($db, '', 'all', 1)['total']);
            }
        }
        self::assertSame([2], array_column(shopOrderQueue($db, '10002', 'finance', 1)['rows'], 'id'));
        $db->exec("UPDATE payments SET status='pending' WHERE payable_id>2");
        $page = shopOrderQueue($db, '', 'finance', 41, 50);
        self::assertSame(40, $page['page']);
        self::assertSame(range(1951, 2000), array_column($page['rows'], 'id'));
    }

    public function testLessonPaymentsRequireEvidenceAndAnActiveAssignment(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec("CREATE TABLE treneri(id INTEGER, aktivni INTEGER);
            CREATE TABLE staff_user_positions(trainer_id INTEGER, position_code TEXT);
            CREATE TABLE staff_superadmins(trainer_id INTEGER);
            CREATE TABLE verejni_uzivatele(id INTEGER, email TEXT, jmeno TEXT, prijmeni TEXT);
            CREATE TABLE sportovci(id INTEGER, jmeno TEXT, prijmeni TEXT);
            CREATE TABLE individualni_lekce(id INTEGER, booking_context TEXT, stav TEXT, cena_kc TEXT, datum TEXT, nazev TEXT);
            CREATE TABLE verejne_rezervace(id INTEGER, lekce_id INTEGER, uzivatel_id INTEGER, sportovec_id INTEGER,
                stav TEXT, zaplaceno INTEGER, slot_cas_od TEXT);
            CREATE TABLE public_velodrome_order_items(reservation_id INTEGER);
            CREATE TABLE public_velodrome_reservation_events(reservation_id INTEGER, actor_type TEXT, actor_id INTEGER,
                action TEXT, from_status TEXT, to_status TEXT, note TEXT);
            INSERT INTO treneri VALUES (7,1);
            INSERT INTO staff_user_positions VALUES (7,'finance_manager');
            INSERT INTO verejni_uzivatele VALUES (1,'test@example.test','Jan','Test');
            INSERT INTO individualni_lekce VALUES (1,'individual_lesson','aktivni','250.00','2027-01-03','Trénink');
            INSERT INTO verejne_rezervace VALUES (1,1,1,NULL,'potvrzena',0,'13:00'),
                (2,1,1,NULL,'cekaci_listina',0,'13:00'),(3,1,1,NULL,'potvrzena',0,'14:00');
            INSERT INTO public_velodrome_order_items VALUES (3)");
        $previous = $_SESSION ?? [];
        $_SESSION = ['trener_id' => 7, 'staff_positions' => ['finance_manager'], 'staff_active_position' => 'finance_manager'];
        try {
            self::assertSame([1], array_column(lessonPaymentQueue($db, 'test@'), 'id'));
            self::assertSame([1], array_column(lessonPaymentQueue($db, '#1'), 'id'));
            self::assertSame([], lessonPaymentQueue($db, '#1x'));
            try {
                lessonPaymentConfirm($db, 1, 7, 25000, '   ', true);
                self::fail('Prázdný doklad nesmí potvrdit úhradu.');
            } catch (\InvalidArgumentException $expected) {
                self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM public_velodrome_reservation_events')->fetchColumn());
            }
            foreach ([[2, 25000, true], [3, 25000, true], [1, 20000, true], [1, 25000, false]] as [$id, $amount, $ok]) {
                try {
                    lessonPaymentConfirm($db, $id, 7, $amount, 'Test', $ok);
                    self::fail('Nepřípustné potvrzení');
                } catch (\InvalidArgumentException $expected) {
                    self::assertSame(0, (int)$db->query('SELECT SUM(zaplaceno) FROM verejne_rezervace')->fetchColumn());
                }
            }
            self::assertTrue(lessonPaymentConfirm($db, 1, 7, 25000, 'Doložená hotovost', true));
            self::assertFalse(lessonPaymentConfirm($db, 1, 7, 25000, 'Opakování', true));
            self::assertSame([], lessonPaymentQueue($db, ''));
            self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM public_velodrome_reservation_events')->fetchColumn());
            $db->exec('DELETE FROM staff_user_positions');
            $this->expectException(\InvalidArgumentException::class);
            lessonPaymentConfirm($db, 1, 7, 25000, 'Po odebrání', true);
        } finally {
            $_SESSION = $previous;
        }
    }
}
