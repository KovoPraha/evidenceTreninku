<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/workspace_navigation.php';

final class StaffWorkspaceRegistryTest extends TestCase
{
    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    public function testReturnsAreLocalAndIndependentAcrossTabs(): void
    {
        $server = $_SERVER;
        try {
            $_SESSION = ['trener_id' => 3, 'staff_positions' => ['bar_admin', 'sports_lead', 'registrar']];
            $_SERVER['REQUEST_METHOD'] = 'GET';
            $_SERVER['QUERY_STRING'] = 'q=%C4%8D+1&ids[]=1&ids[]=3';
            $bar = staffRememberContinuation('bar/index.php');
            $_SERVER['QUERY_STRING'] = 'tab=detail&id=8';
            $list = staffRememberContinuation('list.php');
            self::assertSame(['bar_admin'], staffContinuationPositions('bar/index.php'));
            self::assertSame('list.php?tab=detail&id=8', staffConsumeContinuation($list, 'sports_lead'));
            self::assertSame('bar/index.php?q=%C4%8D+1&ids[]=1&ids[]=3', staffConsumeContinuation($bar, 'bar_admin'));
            self::assertSame([], $_SESSION['staff_returns']);
            $_SERVER['QUERY_STRING'] = "q=abc\r\n";
            self::assertNull(staffRememberContinuation('list.php'));
            $_SERVER['QUERY_STRING'] = '';
            $_SERVER['REQUEST_METHOD'] = 'POST';
            self::assertNull(staffRememberContinuation('list.php'));
        } finally {
            $_SERVER = $server;
        }
    }

    public function testInvalidContinuationsCannotSwitchOrRedirect(): void
    {
        $_SESSION = ['trener_id' => 3, 'staff_positions' => ['sports_lead', 'registrar'], 'staff_active_position' => 'registrar'];
        $entry = ['trainer' => 3, 'expires' => time() + 60, 'route' => 'list.php', 'query' => ''];
        foreach ([['trainer' => 2], ['expires' => 1], ['route' => '//example.org'], ['route' => 'login.php'],
            ['route' => 'bar/index.php'], ['route' => 'coach_library.php']] as $override) {
            $_SESSION['staff_returns']['test'] = $override + $entry;
            try {
                staffConsumeContinuation('test', 'sports_lead');
                self::fail('Unexpected continuation');
            } catch (\InvalidArgumentException) {
                self::assertSame('registrar', staffActivePosition());
                self::assertSame([], $_SESSION['staff_returns']);
            }
        }
        $_SESSION['staff_returns']['test'] = $entry;
        $_SESSION['staff_positions'] = ['registrar'];
        $this->expectException(\InvalidArgumentException::class);
        staffConsumeContinuation('test', 'sports_lead');
    }

    public function testAreaMenusKeepRegisteredTasksAndRespectDelegation(): void
    {
        $_SESSION = ['trener_id' => 7, 'staff_is_superadmin' => true];
        $total = 0;
        foreach (\staffPositionCodes() as $code) {
            $areas = \workspaceMenu($code, false);
            $total += count($areas);
            self::assertLessThanOrEqual(6, count($areas));
            $routes = array_column(array_merge(...array_values($areas)), 'route');
            self::assertSame(array_values(array_unique($routes)), $routes);
            foreach ($routes as $route) {
                self::assertContains($code, \staffRouteAllowedPositions($route), $route);
            }
            foreach (\staffPositionMenuGroups($code, false) as $group) {
                foreach ($group['items'] as $item) {
                    $route = match ($item['route']) {
                        'kis_roster_settings_admin.php' => 'kis_roster_hierarchy_admin.php',
                        'auth_mail_admin.php' => 'mail_admin.php',
                        'odeslat_emaily.php' => 'coach_scope_admin.php',
                        default => $item['route'],
                    };
                    self::assertContains($route, $routes, $code . '/' . $route);
                }
            }
        }
        self::assertSame(39, $total);
        $_SESSION['staff_is_superadmin'] = false;
        $limited = array_column(array_merge(...array_values(\workspaceMenu('system_admin', false))), 'route');
        self::assertNotContains('bar/permissions.php', $limited);
        self::assertNotContains('nastaveni_opravneni.php', $limited);
    }

    public function testNonOverlappingPositionsOwnEveryMenuDestination(): void
    {
        $definitions = \staffPositionDefinitions();
        self::assertCount(11, $definitions);
        self::assertSame([
            'coach','sports_lead','registrar','program_coordinator',
            'catalog_manager','order_operator','finance_manager','tv_operator','bar_operator','bar_admin','system_admin',
        ], \staffPositionCodes());
        $seen = [];
        foreach ($definitions as $code => $definition) {
            self::assertNotSame([], $definition['groups'], $code);
            foreach ($definition['groups'] as $group) {
                self::assertNotSame([], $group['items'], $code . ':' . $group['label']);
                foreach ($group['items'] as $item) {
                    $route = $item['route'];
                    self::assertArrayNotHasKey($route, $seen, 'Menu destination is duplicated: ' . $route);
                    $seen[$route] = $code;
                    self::assertSame($code, \staffRouteOwner($route));
                }
            }
        }
    }

    public function testEveryProtectedRouteHasExactlyOneKnownOwner(): void
    {
        $valid = array_fill_keys(\staffPositionCodes(), true);
        foreach (\staffRouteOwners() as $route => $owner) {
            self::assertMatchesRegularExpression('/^[a-z0-9_\/-]+[.]php$/', $route);
            self::assertArrayHasKey($owner, $valid, $route);
            self::assertFileExists(dirname(__DIR__, 2) . '/' . $route, $route);
            self::assertNotContains($route, \staffSharedRoutes(), $route);
        }
    }

    public function testSupportRouteDelegationIsExplicitAndDoesNotMergeMenus(): void
    {
        $definitions = \staffPositionDefinitions();
        foreach (\staffRouteDelegates() as $route => $delegates) {
            self::assertNotNull(\staffRouteOwner($route), $route);
            self::assertFileExists(dirname(__DIR__, 2) . '/' . $route, $route);
            self::assertNotSame([], $delegates, $route);
            self::assertNotContains(\staffRouteOwner($route), $delegates, $route);
            foreach ($delegates as $delegate) {
                self::assertArrayHasKey($delegate, $definitions, $route);
            }
        }
        self::assertSame(['coach', 'sports_lead'], \staffRouteAllowedPositions('edit_trenink.php'));
        self::assertSame(['coach', 'sports_lead'], \staffRouteAllowedPositions('nacti_podskupiny.php'));
        self::assertSame(['sports_lead', 'coach'], \staffRouteAllowedPositions('update_trenink.php'));
        self::assertSame(['coach', 'program_coordinator'], \staffRouteAllowedPositions('kalendar_sportovist.php'));
        self::assertSame(['coach', 'program_coordinator'], \staffRouteAllowedPositions('ajax_denny_rozvrh.php'));
        self::assertSame(['coach', 'sports_lead', 'program_coordinator'], \staffRouteAllowedPositions('ajax_dostupnost_sportovist.php'));
    }

    public function testEnvironmentSpecificItemsAreHiddenFromProductionMenus(): void
    {
        $registrarProduction = \staffPositionMenuGroups('registrar', false);
        $systemProduction = \staffPositionMenuGroups('system_admin', false);
        $registrarLocal = \staffPositionMenuGroups('registrar', true);
        $systemLocal = \staffPositionMenuGroups('system_admin', true);
        $routes = static function (array $groups): array {
            $result = [];
            foreach ($groups as $group) {
                foreach ($group['items'] as $item) {
                    $result[] = $item['route'];
                }
            }
            return $result;
        };
        self::assertNotContains('kis_rollover_a06_admin.php', $routes($registrarProduction));
        self::assertNotContains('testovaci_scenare.php', $routes($systemProduction));
        self::assertNotContains('kis_rollover_a06_admin.php', $routes($registrarLocal));
        self::assertContains('testovaci_scenare.php', $routes($systemLocal));
    }

    public function testDailyLessonJourneyIsAvailableOnlyToCoachingPositions(): void
    {
        foreach (['training_rsvps_admin.php','formular.php','ulozit_trenink.php'] as $route) {
            self::assertSame(['coach','sports_lead'], \staffRouteAllowedPositions($route), $route);
        }
    }

    public function testPublicGroupProgramIsSharedAndMoneyRatesBelongToFinance(): void
    {
        self::assertContains('program_skupiny.php', \staffSharedRoutes());
        self::assertNull(\staffRouteOwner('program_skupiny.php'));
        self::assertSame('finance_manager', \staffRouteOwner('hromadne_odmeny.php'));
    }

    public function testAthleteLookupIsAvailableToItsFinancialConsumer(): void
    {
        self::assertContains('finance_manager', \staffRouteAllowedPositions('ajax_sportovci.php'));
        self::assertSame('coach', \staffRouteOwner('ajax_sportovci.php'));
        self::assertSame('coach', \staffRouteOwner('ajax_roster_target_selector.php'));
        self::assertSame(
            ['coach', 'sports_lead', 'program_coordinator', 'finance_manager'],
            \staffRouteAllowedPositions('ajax_roster_target_selector.php')
        );
    }

    public function testStaffEntryPointInventoryHasNoOrphanRoute(): void
    {
        require_once dirname(__DIR__) . '/Support/AnonymousRouteInventory.php';
        $root = dirname(__DIR__, 2);
        $routes = \anonymousEntryPoints($root);
        foreach (array_keys(\staffRouteOwners()) as $route) {
            self::assertContains($route, $routes, 'Owned route missing from anonymous sweep: ' . $route);
            self::assertArrayNotHasKey($route, \anonymousPublicRoutes(), 'Staff route cannot bypass the sweep.');
        }
        foreach (\anonymousPublicRoutes() as $route => $reason) {
            self::assertContains($route, $routes);
            self::assertNotSame('', trim($reason));
        }
        // Every other route is exercised over HTTP by AnonymousSweep.php in CI.
        // No heuristic based on trainer/role/actor strings can skip a new page.
    }

    public function testStaffHeaderAndLandingPageAreGeneratedFromActivePositionOnly(): void
    {
        $root = dirname(__DIR__, 2);
        $header = (string)file_get_contents($root . '/hlavicka.php');
        $landing = (string)file_get_contents($root . '/pracovni_pozice.php');
        self::assertStringContainsString('staffPositionPrimaryMenuGroups(', $header);
        self::assertStringContainsString('foreach ($staff_menu_groups', $header);
        self::assertStringContainsString('staffAvailablePositions()', $header);
        self::assertStringContainsString('staffIsSuperadmin()', $header);
        self::assertStringContainsString('workspaceMenu($activeCode, $isLocal)', $landing);
        self::assertStringContainsString('staffActivePosition()', $landing);
        self::assertStringNotContainsString('Další agendy a nástroje', $landing);
        self::assertStringContainsString('foreach ($activeGroups', $landing);
        self::assertStringContainsString("if (\$activeCode === 'coach')", $landing);
        self::assertStringContainsString("staffRouteAllowedPositions('club_calendar.php')", $landing);
        self::assertStringContainsString("appUiUrl((string)\$staff_item['route'])", $header);
        self::assertStringContainsString("appUiUrl((string)\$item['route'])", $landing);
        self::assertStringContainsString("\$position['label']", $landing);
        self::assertStringNotContainsString("\$position['short_label']", $landing);
        self::assertStringNotContainsString('roleAtLeast(', $landing);
    }

    public function testDailyNavigationIsSmallAndAdvancedRoutesRemainReachable(): void
    {
        foreach (\staffPositionCodes() as $position) {
            $primary = [];
            foreach (\staffPositionPrimaryMenuGroups($position, false) as $group) {
                foreach ($group['items'] as $item) {
                    $primary[] = $item['route'];
                }
            }
            $advanced = [];
            foreach (\staffPositionAdvancedMenuGroups($position, false) as $group) {
                foreach ($group['items'] as $item) {
                    $advanced[] = $item['route'];
                }
            }
            $all = [];
            foreach (\staffPositionMenuGroups($position, false) as $group) {
                foreach ($group['items'] as $item) {
                    $all[] = $item['route'];
                }
            }
            self::assertSame($position === 'registrar', in_array('roster_whatsapp_admin.php', $primary, true), $position);
            self::assertLessThanOrEqual($position === 'registrar' ? 5 : 3, count($primary), $position);
            self::assertSame([], array_intersect($primary, $advanced), $position);
            self::assertEqualsCanonicalizing($all, array_merge($primary, $advanced), $position);
        }
        $catalogPrimary = array_merge(...array_map(static fn (array $group): array => array_column(
            $group['items'],
            'route'
        ), \staffPositionPrimaryMenuGroups('catalog_manager', false)));
        self::assertContains('eshop_produkt_admin.php', $catalogPrimary);
        self::assertNotContains('eshop_admin.php', $catalogPrimary);
    }

    public function testDelegatedWorkflowsAreReachableWithoutChangingOwnershipOrPermissions(): void
    {
        $routes = static fn (string $position): array => array_merge(...array_map(
            static fn (array $group): array => array_column($group['items'], 'route'),
            \staffPositionMenuGroups($position, false)
        ));
        self::assertContains('club_rewards_admin.php', $routes('coach'));
        foreach (['club_rewards_admin.php','training_closure_admin.php','sports_activity_admin.php','planovac.php'] as $route) {
            self::assertContains($route, $routes('sports_lead'));
        }
        self::assertContains('shop_returns_admin.php', $routes('catalog_manager'));
        self::assertContains('eshop_inventory_admin.php', $routes('finance_manager'));
        self::assertSame('finance_manager', \staffRouteOwner('club_rewards_admin.php'));
        self::assertNotContains('accounting_ledger_admin.php', $routes('coach'));
        foreach (\staffPositionCodes() as $position) {
            $visible = $routes($position);
            self::assertSame(array_values(array_unique($visible)), $visible);
            foreach ($visible as $route) {
                self::assertContains($position, \staffRouteAllowedPositions($route));
            }
        }
    }

    public function testActivePositionControlsLegacyCompatibilityWithoutMergingMenus(): void
    {
        $_SESSION = ['trener_id' => 7,'role' => 'admin','staff_positions' => ['coach','finance_manager'],

    'staff_active_position' => 'coach','staff_is_superadmin' => false];
        self::assertSame('coach', \staffActivePosition());
        self::assertSame('trener', \staffEffectiveLegacyRole('admin'));
        self::assertSame(['coach','finance_manager'], \staffAvailablePositions());
        $_SESSION['staff_active_position'] = 'finance_manager';
        self::assertSame('admin', \staffEffectiveLegacyRole('trener'));
        self::assertSame('finance_manager', \staffRouteOwner('eshop_payments_admin.php'));
        self::assertSame('order_operator', \staffRouteOwner('eshop_orders_admin.php'));
        self::assertSame('order_operator', \staffRouteOwner('shop_product_interests_admin.php'));
    }

    public function testSuperadminMayActivateAllPositionsButOnlyOneAtATime(): void
    {
        $_SESSION = ['trener_id' => 7,'role' => 'admin','staff_positions' => ['system_admin'],'staff_active_position'
    => 'system_admin','staff_is_superadmin' => true];
        self::assertSame(\staffPositionCodes(), \staffAvailablePositions());
        self::assertSame('system_admin', \staffActivePosition());
        $_SESSION['staff_active_position'] = 'catalog_manager';
        self::assertSame('catalog_manager', \staffActivePosition());
        self::assertFalse(\staffActivePositionIs('system_admin'));
    }

    public function testMoneyActionsAreSeparatedFromOrderOperations(): void
    {
        $root = dirname(__DIR__, 2);
        $orders = (string)file_get_contents($root . '/eshop_orders_admin.php');
        $payments = (string)file_get_contents($root . '/eshop_payments_admin.php');
        self::assertStringNotContainsString("action==='confirm_payment'", $orders);
        self::assertStringNotContainsString("action==='confirm_refund'", $orders);
        self::assertStringContainsString("\$action === 'confirm_payment'", $payments);
        self::assertStringContainsString("\$action === 'confirm_refund'", $payments);
        self::assertStringContainsString("staffRequireActivePosition('finance_manager')", $payments);
        self::assertStringContainsString("action === 'confirm_velodrome_payment'", $payments);
        $lessons = (string)file_get_contents($root . '/individualni_lekce_sprava.php');
        $velodrome = (string)file_get_contents($root . '/verejny_velodrom_admin.php');
        self::assertStringNotContainsString("\$action === 'zaplatit'", $lessons);
        self::assertStringNotContainsString("manual_confirm", $velodrome);
        $switch = (string)file_get_contents($root . '/prepnout_pracovni_pozici.php');
        self::assertStringContainsString("staffRouteOwner(\$next) === \$targetPosition", $switch);
    }
}
