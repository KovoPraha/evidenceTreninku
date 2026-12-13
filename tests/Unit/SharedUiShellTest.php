<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/AnonymousRouteInventory.php';

final class SharedUiShellTest extends TestCase
{
    /** @return list<\SplFileInfo> */
    private static function trackedPhpFiles(string $root): array
    {
        return array_map(
            static fn (string $path): \SplFileInfo => new \SplFileInfo($root . '/' . $path),
            \anonymousTrackedPhpFiles($root)
        );
    }

    public function testSharedHeaderActionsUseCanonicalPathsOnNestedStaffForms(): void
    {
        $header = (string)file_get_contents(dirname(__DIR__, 2).'/hlavicka.php');
        foreach (['logout.php','prepnout_pracovni_pozici.php','booking/eshop.php','ajax_global_search.php',

    'sw.js','push_subscribe.php'] as $route) {
            self::assertStringContainsString("appUiUrl('".$route."')", $header);
        }
        self::assertStringNotContainsString('action="logout.php"', $header);
        self::assertStringNotContainsString('action="prepnout_pracovni_pozici.php"', $header);
        self::assertStringNotContainsString("'/evidence/sw.js'", $header);
        self::assertStringNotContainsString("\$_gsAppBase . '/ajax_global_search.php'", $header);
    }

    public function testEveryFirstPartyHtmlPhpPageUsesSharedUiFoundation(): void
    {
        $root = dirname(__DIR__, 2);
        $iterator = self::trackedPhpFiles($root);
        $missing = [];

        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $path = $file->getPathname();
            $relative = str_replace('\\', '/', substr($path, strlen($root) + 1));
            if (preg_match('#^(vendor|tests|migrations|scripts)/#', $relative) === 1) {
                continue;
            }
            // PDF inputs and fullscreen TV playback have their own isolated layouts.
            // Their guarded administration pages still use appUiAssets.
            if (in_array(
                $relative,
                ['includes/accounting_documents.php','includes/shop_stock_documents.php','includes/bar/menu_view.php',
                    'includes/bar/views/screen.php','includes/bar/views/photos.php','tv.php'],
                true
            )) {
                continue;
            }
            $source = (string)file_get_contents($path);
            if (stripos($source, '<head') === false) {
                continue;
            }
            if (!str_contains($source, 'hlavicka.php') && !str_contains($source, 'appUiAssets(')) {
                $missing[] = $relative;
            }
        }

        self::assertSame([], $missing, 'HTML pages without the shared UI foundation: ' . implode(
            ', ',
            $missing
        ));
    }

    public function testEveryHlavickaIncludingPageHasBootstrapCssFromPageOrSharedHeader(): void
    {
        $root = dirname(__DIR__, 2);
        $iterator = self::trackedPhpFiles($root);
        $missing = [];

        $header = (string)file_get_contents($root . '/hlavicka.php');
        self::assertStringContainsString('appUiAssets();', $header);
        $sharedAssets = (string)file_get_contents($root . '/includes/ui_shell.php');
        self::assertStringContainsString("appUiUrl('assets/vendor/bootstrap/bootstrap.min.css')", $sharedAssets);

        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $path = $file->getPathname();
            $relative = str_replace('\\', '/', substr($path, strlen($root) + 1));
            if (preg_match('#^(vendor|tests|migrations|scripts)/#', $relative) === 1) {
                continue;
            }
            $source = (string)file_get_contents($path);
            if (!$this->includesSharedHeader($source)) {
                continue;
            }
            // These measured pages rely on the existing header's canonical assets.
            // Keep the inventory guard for every other legacy page until migrated.
            $verifiedSharedOnly = in_array($relative, [
                'admin_dashboard.php',
                'club_programs_admin.php',
                'club_calendar.php',
                'eshop_catalog_admin.php',
                'eshop_categories_admin.php',
                'eshop_attributes_admin.php',
                'duplikovat_trenink.php',
                'edit_trenink.php',
                'formular.php',
                'moje_treninky.php',
                'planovac.php',
                'sprava_treninku.php',
            ], true);
            if (!str_contains($source, 'bootstrap.min.css') && !str_contains($source, 'appUiAssets();') && !$verifiedSharedOnly) {
                $missing[] = $relative;
            }
        }

        self::assertSame([], $missing, 'Pages without verified Bootstrap CSS coverage: ' .

     implode(', ', $missing));
    }

    private function includesSharedHeader(string $source): bool
    {
        $including = false;
        foreach (token_get_all($source) as $token) {
            if ($token === ';') {
                $including = false;
            }
            if (!is_array($token)) {
                continue;
            }
            if (in_array($token[0], [T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE], true)) {
                $including = true;
            }
            if ($including && $token[0] === T_CONSTANT_ENCAPSED_STRING && str_contains($token[1], 'hlavicka.php')) {
                return true;
            }
        }
        return false;
    }

    public function testHeaderDetectionDistinguishesIncludesFromReleaseManifestAndComments(): void
    {
        self::assertTrue($this->includesSharedHeader("<?php require_once __DIR__ . '/hlavicka.php';"));
        self::assertTrue($this->includesSharedHeader("<?php include('hlavicka.php');"));
        self::assertFalse($this->includesSharedHeader('<?php $manifest = \'{"hlavicka.php":"sha256"}\'; require "config.php";'));
        self::assertFalse($this->includesSharedHeader('<?php // include "hlavicka.php";'));
    }

    public function testBootstrapJavascriptIsEmittedOnceBySharedAssets(): void
    {
        $root = dirname(__DIR__, 2);
        $helper = (string)file_get_contents($root . '/includes/ui_shell.php');
        self::assertStringContainsString(
            "appUiUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js')",
            $helper
        );
        self::assertStringNotContainsString('cdn.jsdelivr.net/npm/bootstrap@', $helper);

        $manualCopies = [];
        $iterator = self::trackedPhpFiles($root);
        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            if (preg_match('#^(vendor|tests|migrations|scripts|docs|var|\.agents)/#', $relative) === 1
                || in_array($relative, ['includes/ui_shell.php', 'includes/ui_asset_versions.php', 'tools/build-ui-asset-versions.php'], true)
            ) {
                continue;
            }
            if (str_contains((string)file_get_contents($file->getPathname()), 'bootstrap.bundle.min.js')) {
                $manualCopies[] = $relative;
            }
        }

        self::assertSame([], $manualCopies, 'Pages loading Bootstrap JS manually: ' . implode(', ', $manualCopies));
    }

    public function testSharedAssetsHaveCompleteLocalOfflineDependencies(): void
    {
        $root = dirname(__DIR__, 2);
        $helper = (string)file_get_contents($root . '/includes/ui_shell.php');
        $files = [
            'assets/vendor/bootstrap/bootstrap.min.css',
            'assets/vendor/bootstrap/bootstrap.bundle.min.js',
            'assets/vendor/bootstrap/LICENSE',
            'assets/vendor/bootstrap-icons/font/bootstrap-icons.css',
            'assets/vendor/bootstrap-icons/font/fonts/bootstrap-icons.woff',
            'assets/vendor/bootstrap-icons/font/fonts/bootstrap-icons.woff2',
            'assets/vendor/bootstrap-icons/LICENSE',
        ];
        foreach ($files as $relative) {
            self::assertFileExists($root . '/' . $relative);
            self::assertGreaterThan(0, filesize($root . '/' . $relative));
        }
        self::assertStringContainsString("appUiUrl('assets/vendor/bootstrap/bootstrap.min.css')", $helper);
        self::assertStringContainsString(
            "appUiUrl('assets/vendor/bootstrap-icons/font/bootstrap-icons.css')",
            $helper
        );
    }

    public function testNavbarBreakpointsStayAlignedWithXxlExpansion(): void
    {
        $header = (string)file_get_contents(dirname(__DIR__, 2) . '/hlavicka.php');

        foreach ([
            '@media (max-width: 1399.98px)',
            'mb-2 mb-xxl-0',
            'mx-xxl-3 my-2 my-xxl-0',
            'align-items-xxl-center',
            '.navbar .nav-link { border-bottom: 2px solid transparent; }',
        ] as $expected) {
            self::assertStringContainsString($expected, $header);
        }
        self::assertStringNotContainsString('@media (max-width: 991.98px)', $header);
    }

    public function testReportedStandalonePagesHaveSharedNavigationAndFooter(): void
    {
        $root = dirname(__DIR__, 2);
        foreach ([
            'booking/verejny_profil.php',
            'booking/moje_objednavky.php',
            'booking/objednavka.php',
            'booking/potvrdit.php',
            'booking/overeni.php',
            'booking/nove_heslo.php',
            'booking/zapomenute_heslo.php',
        ] as $relative) {
            $source = (string)file_get_contents($root . '/' . $relative);
            self::assertStringContainsString('publicShellNav();', $source, $relative);
            self::assertStringContainsString('publicShellFooter();', $source, $relative);
        }

        self::assertStringContainsString(
            "include __DIR__ . '/hlavicka.php';",
            (string)file_get_contents($root . '/program_skupiny.php')
        );
    }

    public function testPublicAccountMenuWorksWithoutBootstrapJavascript(): void
    {
        $helper = (string)file_get_contents(dirname(__DIR__, 2) . '/includes/ui_shell.php');
        self::assertStringContainsString('<details class="dropdown app-account-menu">', $helper);
        self::assertStringContainsString(
            '<summary class="btn btn-outline-secondary btn-sm dropdown-toggle">',
            $helper
        );
        self::assertStringContainsString('dropdown-menu dropdown-menu-end', $helper);
        self::assertStringNotContainsString('<details class="acct-menu', $helper);
    }

    public function testPublicAndStaffHeadersUseLocalClubLogo(): void
    {
        $root = dirname(__DIR__, 2);
        self::assertFileExists($root . '/assets/kovo-praha-logo.png');
        foreach (['includes/ui_shell.php', 'hlavicka.php'] as $relative) {
            $source = (string)file_get_contents($root . '/' . $relative);
            self::assertStringContainsString("appUiUrl('assets/kovo-praha-logo.png')", $source, $relative);
            self::assertStringContainsString('app-brand-logo', $source, $relative);
        }
    }

    public function testPublicPortalEntrypointsUseOneNavigation(): void
    {
        $root = dirname(__DIR__, 2);
        $expected = [
            'booking/eshop.php' => "publicShellNav('shop')",
            'booking/produkt.php' => "publicShellNav('shop')",
            'booking/treninky.php' => "publicShellNav('training')",
            'booking/krouzky.php' => "publicShellNav('calendar')",
            'booking/velodrom.php' => "publicShellNav('velodrome')",
            'booking/kalendar.php' => "publicShellNav('lessons')",
            'booking/prihlaseni.php' => 'publicShellNav()',
            'booking/registrace.php' => 'publicShellNav()',
        ];

        foreach ($expected as $relative => $needle) {
            self::assertStringContainsString(
                $needle,
                (string)file_get_contents($root . '/' . $relative),
                $relative
            );
        }
        self::assertStringContainsString("publicShellNav('home')", (string)file_get_contents($root . '/index.php'));
        self::assertStringContainsString("require_once __DIR__ . '/config.php';", (string)file_get_contents($root .

     '/index.php'));
        self::assertStringContainsString('navbar-expand-xxl', (string)file_get_contents($root . '/includes/ui_shell.php'));
    }

    /**
     * Snapshot of every unique .php target linked from hlavicka.php or index.php
     * before the 2026-08-08 Klub/Administrace restructuring (66+71 unique hrefs,
     * 83 in their union, verified via comm/sort -u over raw grep output — see
     * docs/navrh-informacni-architektury.md), plus auditlog/seznam.php, which the
     * restructuring was required to add since it had zero inbound links anywhere.
     * Regression guard: none of these 84 pages may lose its last entry point when
     * the navbar or dashboard changes again.
     */
    private const REQUIRED_NAVIGATION_TARGETS = [
        'admin_dashboard.php', 'auditlog/seznam.php', 'booking/eshop.php',
        'booking/kalendar.php', 'booking/krouzky.php', 'booking/moje_objednavky.php',
        'booking/moje_osoby.php', 'booking/muj_sport.php', 'booking/prihlaseni.php',
        'booking/registrace.php', // Athlete sign-in now uses the shared prihlaseni.php entry.
        'booking/sportovni_prehled.php', 'booking/treninky.php', 'booking/velodrom.php',
        'club_programs_admin.php', 'cviky.php', 'duplikovat_trenink.php',
        'edit_trenink.php', 'eshop_admin.php', 'eshop_catalog_publication_admin.php',
        'eshop_events_admin.php', 'eshop_identity_admin.php',
        'eshop_member_prices_admin.php', 'eshop_notifications_admin.php',
        'eshop_order_expiry_admin.php', 'eshop_orders_admin.php', 'export_draha.php',
        'export_seznam.php', 'export_uci.php', 'family_weekly_summaries_admin.php',
        'formular.php', 'formular_zavod.php', 'google_sheets_linky.php',
        'hromadne_odmeny.php', 'hromadne_podskupiny.php', 'index.php',
        'individualni_lekce_form.php', 'individualni_lekce_sprava.php',
        'kalendar_sportovist.php', 'kis_child_access_admin.php',
        'kis_sync_center.php',
        'login.php', 'member_charge_reminders_admin.php', 'moje_skupiny.php',
        'moje_treninky.php', 'nastaveni_opravneni.php', 'nastaveni_zadavani.php',
        'nova_cinnost.php', 'odeslat_emaily.php', 'oznameni.php',
        'person_audit_admin.php', 'planovac.php', 'prehled_kreditu.php',
        'prehled_popisu.php', 'prehled_sportovcu.php', 'prehled_trenera.php',
        'prehled_treninku_skupiny_kalendar.php', 'prehled_vsech_vykazu.php',
        'prehled_zavodu.php', 'provozni_prehled_admin.php', 'rezervovat_sportoviste.php',
        'sports_data_quality_admin.php', 'sports_import_review_admin.php',
        'sprava_podskupin.php', 'sprava_segmentu.php', 'sprava_skupin.php',
        'sprava_sportovcu.php', 'sprava_sportovec_obdobi.php', 'sprava_sportovist.php',
        'sprava_treneru.php', 'sprava_vsech_treninku.php', 'sprava_zavodu.php',
        'sync_evidence.php', 'testovaci_scenare.php', 'uctenky/seznam.php',
        'udalosti/seznam.php', 'verejny_prehled.php', 'verejny_velodrom_admin.php',
        'vozidla/seznam.php', 'vypis_vykazu.php', 'zatezovy_test_form.php',
    ];

    /** @return string[] */
    private static function extractPhpHrefTargets(string $source): array
    {
        preg_match_all('/href="([a-zA-Z0-9_.\/]+\.php)(?:\?[^"]*)?"/', $source, $matches);
        return array_values(array_unique($matches[1]));
    }

    public function testNavigationCoversEveryPreviouslyLinkedPage(): void
    {
        $root = dirname(__DIR__, 2);
        $linked = array_merge(
            self::extractPhpHrefTargets((string)file_get_contents($root . '/hlavicka.php')),
            self::extractPhpHrefTargets((string)file_get_contents($root . '/index.php'))
        );

        $missing = array_values(array_diff(self::REQUIRED_NAVIGATION_TARGETS, $linked));

        self::assertSame(
            [],
            $missing,
            'Pages that lost every hlavicka.php/index.php entry point: ' . implode(', ', $missing)
        );
    }

    public function testNavigationHasNoLinksToMissingFiles(): void
    {
        $root = dirname(__DIR__, 2);
        $linked = array_merge(
            self::extractPhpHrefTargets((string)file_get_contents($root . '/hlavicka.php')),
            self::extractPhpHrefTargets((string)file_get_contents($root . '/index.php'))
        );

        $missing = [];
        foreach ($linked as $target) {
            if (!is_file($root . '/' . $target)) {
                $missing[] = $target;
            }
        }

        self::assertSame([], $missing, 'Navigation hrefs pointing at files that do not exist: ' . implode(
            ', ',
            $missing
        ));
    }

    public function testSharedInteractionsAreSafeAndReusable(): void
    {
        $root = dirname(__DIR__, 2);
        $helper = (string)file_get_contents($root . '/includes/ui_shell.php');
        $javascript = (string)file_get_contents($root . '/assets/app-ui.js');
        $header = (string)file_get_contents($root . '/hlavicka.php');

        self::assertStringContainsString('assets/app-ui.css', $helper);
        self::assertStringContainsString('assets/app-ui.js', $helper);
        self::assertStringContainsString('text.textContent = String(message)', $javascript);
        self::assertStringContainsString("form.setAttribute('aria-busy', 'true')", $javascript);
        self::assertStringContainsString("form.dataset.appSubmitting = '1'", $javascript);
        self::assertStringNotContainsString('insertAdjacentHTML', $header);
    }

    public function testThemeDefaultsToLightUntilTheUserExplicitlyChoosesDarkMode(): void
    {
        $root = dirname(__DIR__, 2);
        $header = (string)file_get_contents($root . '/hlavicka.php');
        $css = (string)file_get_contents($root . '/assets/app-ui.css');
        $iterator = self::trackedPhpFiles($root);
        $automaticThemePages = [];

        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            if (preg_match('#^(vendor|tests|migrations|scripts|var|\.agents)/#', $relative) === 1) {
                continue;
            }
            $source = (string)file_get_contents($file->getPathname());
            if (str_contains($source, 'prefers-color-scheme')) {
                $automaticThemePages[] = $relative;
            }
        }

        self::assertSame([], $automaticThemePages, 'Pages enabling a theme from OS preference: ' . implode(
            ', ',
            $automaticThemePages
        ));
        self::assertStringContainsString("localStorage.getItem('bs-theme') || 'light'", $header);
        self::assertStringContainsString('[data-bs-theme="dark"] body.bg-light', $css);
        self::assertStringContainsString('background-color: var(--app-page-bg) !important;', $css);
        self::assertStringContainsString('[data-bs-theme="dark"] .bg-white', $css);
        self::assertStringContainsString('background-color: var(--bs-secondary-bg) !important;', $css);
    }
}
