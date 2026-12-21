<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/registrar_journey.php';

final class RegistrarJourneyTest extends TestCase
{
    public function testPaidSiblingIsNotMistakenForActiveEnrollment(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE shop_order_items (id INTEGER, order_id INTEGER, club_program_offer_id INTEGER, beneficiary_sportovec_id INTEGER)');
        $pdo->exec('CREATE TABLE shop_orders (id INTEGER, status TEXT, payment_status TEXT, public_code TEXT)');
        $pdo->exec('CREATE TABLE club_program_offers (id INTEGER, name TEXT, program_id INTEGER, starts_on TEXT, ends_on TEXT)');
        $pdo->exec('CREATE TABLE club_programs (id INTEGER, name TEXT)');
        $pdo->exec('CREATE TABLE club_program_enrollments (source_order_item_id INTEGER, sportovec_id INTEGER, status TEXT)');
        $pdo->exec("INSERT INTO club_programs VALUES (1,'MTB')");
        $pdo->exec("INSERT INTO club_program_offers VALUES (1,'Jaro',1,'2026-01-01','2099-12-31')");
        $pdo->exec("INSERT INTO shop_orders VALUES (1,'completed','paid','A'),(2,'cancelled','paid','B')");
        $pdo->exec('INSERT INTO shop_order_items VALUES (1,1,1,8),(2,1,1,9),(3,2,1,9)');
        $pdo->exec("INSERT INTO club_program_enrollments VALUES (1,8,'active')");
        self::assertSame(['active'], array_column(\registrarProgramOrders($pdo, 8), 'enrollment_status'));
        $sibling = \registrarProgramOrders($pdo, 9);
        self::assertCount(1, $sibling);
        self::assertSame('paid', $sibling[0]['payment_status']);
        self::assertNull($sibling[0]['enrollment_status']);
        self::assertSame([], \registrarProgramOrders($pdo, 10));
    }
}
