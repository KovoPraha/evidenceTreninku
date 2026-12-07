<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Tests\Support\MonthlyMembershipFixture as Fixture;

require_once dirname(__DIR__) . '/Support/MonthlyMembershipFixture.php';
require_once dirname(__DIR__, 2) . '/includes/shop_welcome_guides_admin.php';

final class ShopWelcomeGuideTest extends TestCase
{
    private PDO $db;
    private array $previousSession;

    protected function setUp(): void
    {
        $this->previousSession = $_SESSION ?? [];
        $this->db = Fixture::database();
        $migration = require dirname(__DIR__, 2) . '/migrations/20261207180000_shop_welcome_guides.php';
        $migration['up']($this->db);
        $migration['up']($this->db);
        self::assertTrue($migration['verify']($this->db));
        $this->db->exec("INSERT INTO staff_user_positions VALUES(7,'catalog_manager');
            CREATE TABLE shop_order_items(order_id INTEGER,product_id INTEGER,beneficiary_sportovec_id INTEGER)");
    }

    protected function tearDown(): void
    {
        $_SESSION = $this->previousSession;
    }

    private function assignedGuide(): int
    {
        $id = shopGuideSave($this->db, 7, ['action' => 'save', 'title' => 'Před návštěvou', 'body' => 'Vchod <A>']);
        shopGuideSave($this->db, 7, ['action' => 'attach', 'guide_id' => $id, 'revision' => 1, 'product_id' => 1]);
        return $id;
    }

    private function publish(int $id): void
    {
        shopGuideSave($this->db, 7, ['action' => 'save', 'guide_id' => $id, 'revision' => 2, 'published' => '1', 'title' => 'Před návštěvou', 'body' => 'Vchod <A>']);
    }

    public function testPublishedOrderInstructionsFollowTheBuyerAndBeneficiary(): void
    {
        $id = $this->assignedGuide();
        $this->db->exec("INSERT INTO shop_orders(id,account_id,status,payment_status) VALUES(10,30,'processing','pending');
            INSERT INTO shop_order_items VALUES(10,1,1)");
        $this->publish($id);
        self::assertSame([], shopGuidesForAccount($this->db, 30));
        $this->db->exec("UPDATE shop_orders SET payment_status='paid'");
        self::assertCount(1, shopGuidesForAccount($this->db, 30));
        self::assertCount(1, shopGuidesForAccount($this->db, 20));
        self::assertSame([], shopGuidesForAccount($this->db, 88));
        self::assertCount(1, shopGuidesForAthlete($this->db, 1));
        self::assertSame([], shopGuidesForAthlete($this->db, 2));
        $guides = shopGuidesForOrder($this->db, 10);
        self::assertStringContainsString('Vchod <A>', shopGuidesEmailBody($guides));
        self::assertStringContainsString('detailu objednávky', shopGuidesEmailBody($guides, true));
        ob_start();
        shopGuidesRender($guides);
        self::assertStringContainsString('Vchod &lt;A&gt;', (string) ob_get_clean());
        $this->db->exec("UPDATE account_person_roles SET status='revoked' WHERE sportovec_id=1");
        self::assertSame([], shopGuidesForAccount($this->db, 20));
        shopGuideSave($this->db, 7, ['action' => 'detach', 'guide_id' => $id, 'revision' => 3, 'product_id' => 1]);
        self::assertSame([], shopGuidesForAccount($this->db, 30));
    }

    public function testWelcomeIsQueuedOnFirstFullyPaidMembershipPeriodOnly(): void
    {
        $id = $this->assignedGuide();
        $membership = Fixture::subscribe($this->db, Fixture::tariff($this->db));
        $this->publish($id);
        $iban = 'CZ6508000000192000145399';
        monthlyMembershipImportMovement($this->db, Fixture::movement($this->db, 'PART', '500'), $iban);
        self::assertSame([], shopGuidesForAccount($this->db, 20));
        self::assertSame(0, (int) $this->db->query("SELECT COUNT(*) FROM monthly_membership_messages WHERE kind='welcome'")->fetchColumn());
        monthlyMembershipImportMovement($this->db, Fixture::movement($this->db, 'REST', '1900'), $iban);
        monthlyMembershipTransaction($this->db, fn () => monthlyMembershipGenerateLocked($this->db, $membership, '2026-10-01'));
        self::assertCount(1, shopGuidesForAccount($this->db, 20));
        self::assertSame([], shopGuidesForAccount($this->db, 30));
        $messages = $this->db->query("SELECT id FROM monthly_membership_messages WHERE kind='welcome'")->fetchAll(PDO::FETCH_COLUMN);
        self::assertCount(1, $messages);
        $message = monthlyMembershipMessage($this->db, (int) $messages[0]);
        self::assertStringContainsString('Vchod <A>', $message['body']);
        shopGuideSave($this->db, 7, ['action' => 'save', 'guide_id' => $id, 'revision' => 3, 'title' => 'Koncept', 'body' => 'Soukromý']);
        self::assertNull(monthlyMembershipMessage($this->db, (int) $messages[0]));
        self::assertSame([], shopGuidesForAccount($this->db, 20));
    }

    public function testStaleEditorAndRevokedCatalogGrantCannotPublish(): void
    {
        $id = $this->assignedGuide();
        try {
            shopGuideSave($this->db, 7, ['action' => 'save', 'guide_id' => $id, 'revision' => 1, 'title' => 'Stará změna', 'body' => 'X']);
            self::fail('Stale edit accepted');
        } catch (DomainException $error) {
            self::assertStringContainsString('změnily', $error->getMessage());
        }
        $this->db->exec("DELETE FROM staff_user_positions WHERE position_code='catalog_manager'");
        $this->expectException(ShopInventoryException::class);
        $this->publish($id);
    }
}
