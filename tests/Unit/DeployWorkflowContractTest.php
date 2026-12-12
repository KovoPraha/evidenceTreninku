<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class DeployWorkflowContractTest extends TestCase
{
    public function testBackupMigrationAndReleaseActivationHaveSafeOrder(): void
    {
        $workflow = $this->source('.github/workflows/deploy-production.yml');

        $backup = strpos($workflow, '- name: Vytvořit a ověřit produkční zálohu');
        $prepare = strpos($workflow, '- name: Připravit kompletní release mimo webroot');
        $migrate = strpos($workflow, '- name: Aplikovat migrace z připraveného release');
        $activate = strpos($workflow, '- name: Aktivovat ověřený release');
        $cleanup = strpos($workflow, '- name: Odstranit jen vyjmenované osiřelé soubory');
        $smoke = strpos($workflow, '- name: HTTP smoke test bez tajného tokenu');
        $vsBefore = strpos($workflow, '- name: Zachytit otisky dosavadních variabilních symbolů');
        $vsAfter = strpos($workflow, '- name: Ověřit zachování dosavadních variabilních symbolů');

        foreach ([$backup, $prepare, $migrate, $activate, $cleanup, $smoke] as $position) {
            self::assertNotFalse($position);
        }
        self::assertLessThan($prepare, $backup);
        self::assertLessThan($migrate, $prepare);
        self::assertLessThan($activate, $migrate);
        self::assertLessThan($cleanup, $activate);
        self::assertLessThan($smoke, $cleanup);
        self::assertNotFalse($vsBefore);
        self::assertNotFalse($vsAfter);
        self::assertLessThan($vsBefore, $prepare);
        self::assertLessThan($migrate, $vsBefore);
        self::assertLessThan($vsAfter, $migrate);
        self::assertLessThan($activate, $vsAfter);
        $medicalBefore = strpos($workflow, '- name: Přečíst indexy zdravotního čtení před migrací');
        $medicalAfter = strpos($workflow, '- name: Ověřit index zdravotního čtení před aktivací');
        self::assertNotFalse($medicalBefore);
        self::assertNotFalse($medicalAfter);
        self::assertLessThan($backup, $medicalBefore);
        self::assertLessThan($medicalAfter, $migrate);
        self::assertLessThan($activate, $medicalAfter);

        self::assertStringContainsString('.ok == true and .unchanged == true', $workflow);

        // Hostingový omezený shell zakazuje `php -r`; validace configu proto
        // běží v nahraném bin/deploy-preflight.php a workflow žádné `php -r`
        // na serveru nespouští.
        $preflight = $this->source('bin/deploy-preflight.php');
        self::assertStringNotContainsString('php -r', $workflow);
        self::assertStringContainsString('AUTH_RATE_LIMIT_PEPPER', $preflight);
        self::assertStringContainsString('strlen($pepper) < 32', $preflight);
        self::assertStringContainsString('DEPLOY_PROBE', $preflight);
        self::assertStringContainsString('JE_LOKALNE', $preflight);
        self::assertStringContainsString("PHP_SAPI !== 'cli'", $preflight);
        self::assertStringContainsString('APP_BASE_URL', $preflight);
        self::assertStringContainsString("'warnings' => \$warnings", $preflight);
        self::assertStringContainsString('shopBankSettingsEffective', $preflight);
        self::assertStringContainsString('Bankovní účet e-shopu není kompletně a platně nastavený', $preflight);
        self::assertStringContainsString("!== 'https'", $preflight);
        self::assertStringContainsString("!== strtolower(\$appHost)", $preflight);
        self::assertStringContainsString("jq -r '.warnings[]?'", $workflow);
        self::assertStringContainsString('::warning title=Produkční konfigurace::', $workflow);

        // Omezený shell hostingu blokuje argumenty skriptů i externí proměnné
        // prostředí; hodnoty proto nastavují vygenerované putenv() bootstrapy
        // a na serveru se spouští výhradně holé `php soubor.php`.
        self::assertStringContainsString("putenv('DEPLOY_PROBE=1');", $workflow);
        self::assertStringContainsString("php '\$DEPLOY_BASE/run-preflight.php'", $workflow);
        self::assertStringContainsString("putenv('MIGRATE_ACTION=\$AKCE');", $workflow);
        self::assertStringContainsString('php run-migrate-apply.php', $workflow);
        self::assertStringContainsString('php run-migrate-check.php', $workflow);
        self::assertStringContainsString("rm -f '\$RELEASE_DIR/run-migrate-apply.php'", $workflow);
        self::assertStringContainsString(
            "putenv('BACKUP_TARGET_DIR=' . dirname(__DIR__) . '/.kis-backups');",
            $workflow
        );
        self::assertStringContainsString("php '\$DEPLOY_BASE/run-backup.php'", $workflow);

        // Hosting může blokovat IP rozsahy GitHub runnerů; smoke test má proto
        // SSH fallback přes nahraný bin/deploy-smoke.php se stejným putenv
        // bootstrapem. Skutečná HTTP chyba z přímého testu fallback nespouští.
        $smokeScript = $this->source('bin/deploy-smoke.php');
        self::assertStringContainsString("PHP_SAPI !== 'cli'", $smokeScript);
        self::assertStringContainsString('DEPLOY_PROBE', $smokeScript);
        self::assertStringContainsString('SMOKE_URL', $smokeScript);
        self::assertStringContainsString("putenv('SMOKE_URL=\$WEB_URL/index.php');", $workflow);
        self::assertStringContainsString("php '\$DEPLOY_BASE/run-smoke.php'", $workflow);
        self::assertStringContainsString('--retry-all-errors', $workflow);
        self::assertStringNotContainsString('php bin/migrate.php --', $workflow);
        self::assertStringContainsString('MIGRATE_ACTION', $this->source('bin/migrate.php'));
        self::assertStringContainsString('BACKUP_TARGET_DIR', $this->source('bin/db-backup.php'));

        // Cíl kis.kovopraha.cz je parametrizovaný přes GitHub Variables
        // a fail-closed kontrolu jejich přítomnosti.
        self::assertStringContainsString('APP_HOST: ${{ vars.KIS_APP_HOST }}', $workflow);
        self::assertStringContainsString('WEB_URL: ${{ vars.KIS_WEB_URL }}', $workflow);
        self::assertStringContainsString('REMOTE_DIR: ${{ vars.KIS_REMOTE_DIR }}', $workflow);
        self::assertStringContainsString('- name: Ověřit konfigurační Variables', $workflow);
        self::assertStringContainsString('environment: production', $workflow);
        self::assertStringContainsString('group: produkce-kis', $workflow);

        // Chroot server nemá funkční $HOME; deploy stav žije relativně v data/.
        self::assertStringContainsString('RELEASE_DIR: data/.kis-deploy/releases/', $workflow);
        self::assertStringContainsString('BACKUP_DIR: data/.kis-backups', $workflow);
        self::assertStringContainsString("cd '\$RELEASE_DIR'", $workflow);
        self::assertStringContainsString("'\$RELEASE_DIR/' '\$REMOTE_DIR/'", $workflow);
        self::assertStringContainsString("test -s '\$REMOTE_DIR/kis_rollover_a06_admin.php'", $workflow);
        self::assertStringContainsString('composer install --no-dev', $workflow);
        self::assertLessThan(
            strpos($workflow, '- name: Připravit kompletní release mimo webroot'),
            strpos($workflow, 'composer install --no-dev')
        );
        self::assertStringContainsString('/vendor/', $this->source('.gitignore'));
        self::assertStringNotContainsString('$HOME/$RELEASE_DIR', $workflow);
        self::assertStringNotContainsString('.evidence-deploy', $workflow);
        self::assertStringNotContainsString('.evidence-backups', $workflow);

        self::assertStringContainsString("--exclude='config.php'", $workflow);
        self::assertStringContainsString('Odstranit kopii produkční konfigurace z release', $workflow);
        self::assertStringNotContainsString('./ "$SSH_USER@$SSH_HOST:$REMOTE_DIR/"', $workflow);
        self::assertStringContainsString('DEPLOY_CLEANUP_CONFIRM=ODSTRANIT-OSIŘELÉ-SOUBORY', $workflow);
        self::assertStringContainsString('MIGRATE_PRIVATE_APPLY=1', $workflow);
        self::assertStringContainsString("putenv('APP_HOST=\$APP_HOST');", $workflow);
        self::assertStringContainsString("grep -Eq '^APPLY summary:", $workflow);
        self::assertStringNotContainsString('rsync -a --delete', $workflow);
    }

    public function testDeployCleanupIsExactManifestOnlyAndCannotEscapeAppRoot(): void
    {
        $cleanup = $this->source('bin/deploy-cleanup.php');
        $manifest = $this->source('bin/deploy-delete-manifest.txt');

        self::assertStringContainsString("PHP_SAPI !== 'cli'", $cleanup);
        self::assertStringContainsString("DEPLOY_CLEANUP_CONFIRM", $cleanup);
        self::assertStringContainsString("preg_match('~(?:^|/)\\.\\.(?:/|$)~'", $cleanup);
        self::assertStringContainsString("pathinfo(\$normalized, PATHINFO_EXTENSION)", $cleanup);
        self::assertStringContainsString('unlink($safeTarget)', $cleanup);
        self::assertStringNotContainsString('glob(', $cleanup);
        self::assertStringNotContainsString('RecursiveDirectoryIterator', $cleanup);
        self::assertStringContainsString('admin_panel.php', $manifest);
        self::assertStringContainsString('test.php', $manifest);
        self::assertStringNotContainsString('*', $manifest);
    }

    public function testThirdPartyActionsAndWorkflowInputsAreNotMutableShellCode(): void
    {
        $pin = 'shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240';
        foreach (['tests.yml', 'deploy-production.yml'] as $name) {
            $workflow = $this->source('.github/workflows/' . $name);
            self::assertStringContainsString($pin, $workflow);
            self::assertStringNotContainsString('shivammathur/setup-php@v2', $workflow);
        }
        $drill = $this->source('.github/workflows/production-drills.yml');
        self::assertStringContainsString('POTVRZENI: ${{ inputs.potvrzeni }}', $drill);
        self::assertStringContainsString('OPERACE: ${{ inputs.operace }}', $drill);
        self::assertStringNotContainsString('test \'${{ inputs.potvrzeni }}\'', $drill);
        self::assertStringNotContainsString('if [ \'${{ inputs.operace }}\'', $drill);
    }

    public function testBackupOwnershipIncludesCurrentMigrationTables(): void
    {
        $backup = $this->source('bin/db-backup.php');

        self::assertStringContainsString("'auth_login_limits'", $backup);
        self::assertStringContainsString(
            "EVIDENCE_OWNERSHIP_CONTRACT_VERSION = '2026-12-04.1'",
            $backup
        );
        foreach (['source_candidate_id', 'source_run_id', 'origin', 'created_by_trainer_id'] as $column) {
            self::assertStringContainsString("'{$column}'", $backup);
        }
        foreach (['position_code', 'is_default', 'assigned_by_trainer_id'] as $column) {
            self::assertStringContainsString("'{$column}'", $backup);
        }
        foreach ([
            'shop_orders',
            'shop_catalog_admin_events',
            'shop_attribute_definitions',
            'shop_attribute_choices',
            'shop_attribute_definition_events',
            'shop_category_meta',
            'shop_category_meta_events',
            'club_events',
            'club_event_links',
            'club_event_people',
            'club_event_planned_participants',
            'club_event_vehicle_reservations',
            'account_person_roles',
            'fio_account_movements',
            'club_roster_members',
            'club_team_series',
            'club_program_physical_teams',
            'training_roster_links',
            'training_rsvps',
            'training_rsvp_events',
            'club_program_enrollments',
            'club_program_events',
            'club_program_presentations',
            'club_program_schedule_slots',
            'club_program_images',
            'club_event_roster_targets',
            'club_roster_rollover_runs',
            'public_self_profiles',
            'public_velodrome_reservation_events',
            'child_access_accounts',
            'child_access_events',
            'public_velodrome_cart_items',
            'public_velodrome_order_items',
            'club_event_cart_items',
            'club_event_order_items',
            'kis_import_source_artifacts',
            'password_reset_tokens',
            'public_account_activation_events',
            'club_member_charges',
            'club_member_charge_events',
            'kis_import_payment_rows',
            'kis_import_sandbox_promotions',
            'kis_import_sandbox_items',
            'kis_import_sandbox_events',
            'kis_import_charge_promotions',
            'kis_import_charge_promotion_items',
            'kis_import_charge_promotion_events',
            'shop_member_category_rules',
            'shop_member_product_prices',
            'shop_member_price_events',
            'family_calendar_feeds',
            'family_calendar_feed_events',
            'family_weekly_summary_preferences',
            'family_weekly_summaries',
            'family_weekly_summary_events',
            'member_charge_reminder_preferences',
            'member_charge_reminders',
            'member_charge_reminder_events',
            'stripe_webhook_events',
            'sumup_webhook_events',
            'athlete_registration_request_details',
            'athlete_registration_consent_snapshots',
            'athlete_private_files',
            'osoba_citlive_udaje',
            'osoba_citlive_pristupy',
        ] as $table) {
            self::assertStringContainsString("'{$table}'", $backup);
        }
        foreach ([
            'club_makeup_auto_settings',
            'club_makeup_offer_auto',
            'club_makeup_route_exceptions',
            'club_makeup_plan_exclusions',
            'club_makeup_config_events',
            'club_makeup_credits',
            'club_makeup_events',
            'club_makeup_excuse_rules',
            'club_makeup_offer_periods',
            'club_makeup_policies',
            'club_makeup_reservations',
            'club_makeup_slots',
        ] as $table) {
            self::assertStringContainsString("'{$table}'", $backup);
        }
    }

    public function testSystemAccessInventoryUsesTheProductionHostBeforeAndAfterActivation(): void
    {
        $workflow = $this->source('.github/workflows/deploy-production.yml');
        $inventory = $this->source('bin/verify-staff-system-access.php');
        $before = strpos($workflow, '- name: Ověřit existující přístup Správce systému před aktivací');
        $activation = strpos($workflow, '- name: Aktivovat ověřený release');
        $after = strpos($workflow, '- name: Ověřit přístupy Správce systému po aktivaci');
        self::assertIsInt($before);
        self::assertIsInt($activation);
        self::assertIsInt($after);
        self::assertLessThan($activation, $before);
        self::assertGreaterThan($activation, $after);
        self::assertStringContainsString("putenv('APP_HOST=\$APP_HOST');", substr($workflow, $before, $activation - $before));
        self::assertStringContainsString("putenv('APP_HOST=\$APP_HOST');", substr($workflow, $after, 900));
        self::assertStringContainsString("getenv('APP_HOST')", $inventory);
        self::assertStringContainsString("\$_SERVER['HTTP_HOST'] = \$appHost;", $inventory);
        self::assertStringContainsString('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY', $inventory);
    }

    public function testPreflightDoesNotRequireFilesFromTheIncomingReleaseDirectly(): void
    {
        $preflight = $this->source('bin/deploy-preflight.php');
        preg_match_all('/^\s*(?:require|include)(?:_once)?\s+[^;]+;/m', $preflight, $matches);
        $loadStatements = array_map('trim', $matches[0]);

        self::assertSame(
            [
                "require \$appRoot . '/config.php';",
                'require_once $path;',
            ],
            $loadStatements,
            'Preflight běží proti předchozímu release. Aplikační soubory proto smí načítat jen přes kontrolu existence.'
        );

        $guard = strpos($preflight, 'if (!is_file($path))');
        $guardedLoad = strpos($preflight, 'require_once $path;');
        self::assertNotFalse($guard);
        self::assertNotFalse($guardedLoad);
        self::assertLessThan($guardedLoad, $guard);
        self::assertStringContainsString('$loadOptionalAppFile($shopCheckoutFile)', $preflight);
        self::assertStringContainsString('$loadOptionalAppFile($shopBankSettingsFile)', $preflight);
        self::assertStringContainsString('shopBankSettingsFromConfig()', $preflight);
    }

    public function testEveryPermanentMigrationTableBelongsToBackupOwnership(): void
    {
        $backup = $this->source('bin/db-backup.php');
        preg_match_all("/^\\s*'([a-z0-9_]+)',\\s*$/m", $backup, $ownedMatches);
        $owned = array_fill_keys($ownedMatches[1], true);
        $missing = [];
        foreach (glob(dirname(__DIR__, 2) . '/migrations/*.php') ?: [] as $migration) {
            $source = file_get_contents($migration);
            self::assertIsString($source);
            // Do not backtrack to interpreting IF as a table when the actual
            // name is interpolated; dynamic tables have an explicit contract test.
            preg_match_all(
                '/CREATE TABLE(?> IF NOT EXISTS)?\\s+`?(?!IF\\b)([A-Za-z0-9_]+)/i',
                $source,
                $createdMatches
            );
            foreach ($createdMatches[1] as $table) {
                if (str_ends_with($table, '_next')) {
                    continue;
                }
                if (!isset($owned[$table])) {
                    $missing[$table] = basename($migration);
                }
            }
        }
        self::assertSame([], $missing, 'Migrační tabulky chybí v EVIDENCE_TABLES: ' . json_encode($missing));
    }

    public function testContinuousIntegrationRunsDedicatedMariaDbSmokes(): void
    {
        $workflow = $this->source('.github/workflows/tests.yml');

        self::assertStringContainsString('mariadb-smoke:', $workflow);
        self::assertStringContainsString("mariadb-version: ['10.3', '11.4']", $workflow);
        self::assertStringContainsString('image: mariadb:${{ matrix.mariadb-version }}', $workflow);
        self::assertStringContainsString('MARIADB_ALLOW_EMPTY_ROOT_PASSWORD', $workflow);
        self::assertStringContainsString('extensions: mbstring, pdo_mysql', $workflow);
        self::assertStringContainsString('php tests/Support/ChildAccessMariaDbSmoke.php', $workflow);
        self::assertStringContainsString('php tests/Support/KisHobbyTransitionMariaDbSmoke.php', $workflow);
        self::assertStringContainsString('php tests/Support/DatabaseBackupMariaDbSmoke.php', $workflow);
        self::assertStringContainsString('php tests/Support/ShopManualCatalogOriginMariaDbSmoke.php', $workflow);
        self::assertStringContainsString('php tests/Support/StaffWorkspaceMariaDbSmoke.php', $workflow);
    }

    public function testCheckoutActionUsesPinnedNode24ReleaseInEveryWorkflow(): void
    {
        $pin = 'actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1';
        foreach (['tests.yml', 'deploy-production.yml', 'production-drills.yml'] as $name) {
            $workflow = $this->source('.github/workflows/' . $name);
            self::assertStringContainsString($pin, $workflow);
            self::assertStringNotContainsString('actions/checkout@v', $workflow);
            self::assertStringNotContainsString(
                'actions/checkout@34e114876b0b11c390a56381ad16ebd13914f8d5',
                $workflow
            );
        }
    }

    public function testProductionDrillRestoresEphemerallyAndCleanupIsNarrowlyScoped(): void
    {
        $workflow = $this->source('.github/workflows/production-drills.yml');
        $cleanup = $this->source('bin/production-test-cleanup.php');

        self::assertStringContainsString('obnovit-zalohu-izolovane', $workflow);
        self::assertStringContainsString('obnovit-tri-zalohy-izolovane', $workflow);
        self::assertStringContainsString('overit-databazove-invarianty', $workflow);
        self::assertStringContainsString('overit-uat-pripravenost', $workflow);
        self::assertStringContainsString('deaktivovat-testovaci-ucty', $workflow);
        self::assertStringContainsString('vytvorit-kis-test-admina', $workflow);
        self::assertStringContainsString("inputs.potvrzeni", $workflow);
        self::assertStringContainsString("= 'PROVEST'", $workflow);
        self::assertStringContainsString('sha256sum -c', $workflow);
        self::assertStringContainsString('mariadb:11.4', $workflow);
        self::assertStringContainsString("-Nse 'SELECT 1'", $workflow);
        self::assertStringContainsString('test "$READY" = \'1\'', $workflow);
        self::assertStringContainsString('CREATE DATABASE kis_restore', $workflow);
        self::assertStringContainsString("jq -r '.tables | to_entries[]", $workflow);
        self::assertStringContainsString("then COUNT=3", $workflow);
        self::assertStringContainsString('test "${#BACKUPS[@]}" = "$COUNT"', $workflow);
        self::assertStringContainsString('CONTAINER="kis-restore-$GITHUB_RUN_ID-$VERIFIED"', $workflow);
        self::assertStringContainsString('source .github/scripts/production-ssh-retry.sh', $workflow);
        self::assertStringContainsString('BACKUP_OUTPUT=$(production_retry_capture', $workflow);
        self::assertGreaterThanOrEqual(12, substr_count($workflow, 'production_retry '));
        $retryScript = $this->source('.github/scripts/production-ssh-retry.sh');
        self::assertStringContainsString('production_ssh_init()', $retryScript);
        self::assertStringContainsString('production_retry()', $retryScript);
        self::assertStringContainsString('production_retry_capture()', $retryScript);
        self::assertStringContainsString('ConnectionAttempts=3', $retryScript);
        $tvArtifactStart = strpos($workflow, '      - name: Uchovat pouze bezpecne vysledky TV UAT');
        $tvArtifactEnd = strpos($workflow, '      - name: Uklid docasnych dat drillu', $tvArtifactStart);
        self::assertNotFalse($tvArtifactStart);
        self::assertNotFalse($tvArtifactEnd);
        $tvArtifact = substr($workflow, $tvArtifactStart, $tvArtifactEnd - $tvArtifactStart);
        self::assertStringContainsString("if: always() && inputs.operace == 'overit-tv-programy'", $tvArtifact);
        self::assertStringContainsString('output/playwright/tv-production-', $tvArtifact);
        self::assertStringNotContainsString('credentials.json', $tvArtifact);
        self::assertStringNotContainsString('browser-auth.json', $tvArtifact);
        $accessArtifactStart = strpos($workflow, '      - name: Uchovat bezpecny vysledek kontroly pristupu');
        $accessArtifactEnd = strpos($workflow, '      - name: Vytvorit vyhrazeny sifrovany TV pristup', $accessArtifactStart);
        self::assertNotFalse($accessArtifactStart);
        self::assertNotFalse($accessArtifactEnd);
        $accessArtifact = substr($workflow, $accessArtifactStart, $accessArtifactEnd - $accessArtifactStart);
        self::assertStringContainsString("if: always() && inputs.operace == 'overit-pracovni-pristupy'", $accessArtifact);
        self::assertStringContainsString('path: output/staff-access-production/result.json', $accessArtifact);
        self::assertStringNotContainsString('credentials', $accessArtifact);
        self::assertStringNotContainsString('cookies', $accessArtifact);
        self::assertStringNotContainsString('state.json', $accessArtifact);
        self::assertStringNotContainsString('upload-artifact', str_replace([$tvArtifact, $accessArtifact], '', $workflow));
        self::assertStringNotContainsString('rsync', $workflow);

        self::assertStringContainsString("PHP_SAPI !== 'cli'", $cleanup);
        self::assertStringContainsString("KIS_TEST_CLEANUP_CONFIRM", $cleanup);
        self::assertStringContainsString('secrets.KIS_TEST_ADMIN_PASSWORD', $workflow);
        self::assertStringContainsString('provision-production-test-admin.php', $workflow);
        self::assertStringContainsString('.positions == 9 and .superadmin == true', $workflow);
        self::assertStringNotContainsString('email REGEXP', $cleanup);
        self::assertStringContainsString("'tester.karel@velocota.com', 'tester.petra@velocota.com'", $cleanup);
        self::assertStringContainsString("'tester.spravce@velocota.com'", $cleanup);
        self::assertStringContainsString("a.login_key IN ('tester.ema','tester.adam')", $cleanup);
        self::assertStringContainsString('admin_deactivated', $cleanup);
        self::assertStringContainsString('SET aktivni=0,session_version=session_version+1', $cleanup);
        self::assertStringNotContainsString('DELETE FROM verejni_uzivatele', $cleanup);
    }

    public function testProductionInvariantDrillIsGuardedAndSelectOnly(): void
    {
        $workflow = $this->source('.github/workflows/production-drills.yml');
        $invariants = $this->source('bin/production-invariants.php');

        self::assertStringContainsString("KIS_INVARIANT_CONFIRM=OVERIT", $workflow);
        self::assertStringContainsString("php '\$DEPLOY_BASE/run-production-invariants.php'", $workflow);
        self::assertStringContainsString("PHP_SAPI !== 'cli'", $invariants);
        self::assertStringContainsString("\$confirm !== 'OVERIT'", $invariants);
        self::assertStringContainsString('information_schema.TABLES', $invariants);
        self::assertStringContainsString('invalid_shop_order_totals', $invariants);
        self::assertStringContainsString('orphan_training_assignments_people', $invariants);
        self::assertStringNotContainsString('UPDATE ', $invariants);
        self::assertStringNotContainsString('DELETE ', $invariants);
        self::assertStringNotContainsString('INSERT ', $invariants);
        self::assertStringNotContainsString('FOR UPDATE', $invariants);
    }

    public function testAccountingAuditUsesReadOnlyTransactionWithoutApplicationBootstrap(): void
    {
        $source = $this->source('bin/production-accounting-audit.php');
        $workflow = $this->source('.github/workflows/production-drills.yml');
        self::assertStringContainsString('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY', $source);
        self::assertStringContainsString('KIS_ACCOUNTING_AUDIT_CONFIRM=OVERIT-UCETNI-VAZBY', $workflow);
        self::assertStringContainsString('ZipArchive::RDONLY', $source);
        self::assertStringContainsString("PHP_SAPI !== 'cli'", $source);
        foreach (['INSERT ','UPDATE ','DELETE ','CREATE TABLE','db.php','accountingExportCreate(','accountingDocumentDownload('] as $forbidden) {
            self::assertStringNotContainsString($forbidden, $source);
        }
        self::assertStringContainsString("always() && inputs.operace == 'overit-ucetni-vazby'", $workflow);
    }

    public function testDeployPublishesPrivateReleaseEvidenceAndUatDrillIsReadOnly(): void
    {
        $deploy = $this->source('.github/workflows/deploy-production.yml');
        $workflow = $this->source('.github/workflows/production-drills.yml');
        $readiness = $this->source('bin/production-uat-readiness.php');

        self::assertStringContainsString('uat_schvaleno:', $deploy);
        self::assertStringContainsString('var/deployment.json', $deploy);
        self::assertStringContainsString(
            "'{sha:\$sha,run_id:\$run_id,deployed_at:\$deployed_at,uat_approved:\$uat_approved}'",
            $deploy
        );
        self::assertStringContainsString('KIS_UAT_READINESS_CONFIRM=OVERIT', $workflow);
        self::assertStringContainsString("PHP_SAPI !== 'cli'", $readiness);
        self::assertStringNotContainsString('UPDATE ', $readiness);
        self::assertStringNotContainsString('DELETE ', $readiness);
        self::assertStringNotContainsString('INSERT ', $readiness);
    }

    public function testPrivateHttpProbeFallbackKeepsForbiddenStatusRequirement(): void
    {
        $workflow = $this->source('.github/workflows/deploy-production.yml');
        $start = strpos($workflow, '- name: Ověřit zákaz HTTP přístupu ke klíči archivu');
        $end = strpos($workflow, '- name: HTTP smoke test bez tajného tokenu', $start);
        $probe = substr($workflow, $start, $end - $start);
        self::assertStringContainsString('if [ "$KOD" = \'0\' ] || [ "$KOD" = \'000\' ]; then', $probe);
        self::assertStringContainsString(".ok == true and (.http == 403 or .http == 404)", $probe);
        self::assertStringContainsString('if [ "$KOD" != \'403\' ] && [ "$KOD" != \'404\' ]; then', $probe);
        self::assertStringContainsString("SMOKE_URL=\$WEB_URL/var/private/kis-person-import.php", $probe);
        self::assertStringContainsString('production_retry_capture', $probe);
        self::assertStringContainsString("'\$DEPLOY_BASE/run-private-http-probe.php'", $workflow);
        self::assertStringNotContainsString('|| true', $probe);
    }

    public function testPrivateStorageProvisionFollowsBackupAndPrecedesReleaseConfigCopy(): void
    {
        $workflow = $this->source('.github/workflows/deploy-production.yml');
        $backup = strpos($workflow, '- name: Vytvořit a ověřit produkční zálohu');
        $provision = strpos($workflow, '- name: Připravit soukromé úložiště dokumentů');
        $release = strpos($workflow, '- name: Připravit kompletní release mimo webroot');
        self::assertNotFalse($backup);
        self::assertNotFalse($provision);
        self::assertNotFalse($release);
        self::assertLessThan($provision, $backup);
        self::assertLessThan($release, $provision);
        self::assertStringContainsString('KIS_PRIVATE_STORAGE_CONFIRM=PRIPRAVIT-PRIVATNI-ULOZISTE', $workflow);
        self::assertStringContainsString('exit(provisionProductionPrivateStorageMain());', $workflow);
        self::assertStringContainsString('.private_config_backup_verified == true', $workflow);
        self::assertStringContainsString(
            '.database_accessed == false and .attachments_moved == false',
            $workflow
        );
        $cleanup = substr($workflow, strpos($workflow, '- name: Odstranit kopii produkční konfigurace z release'));
        self::assertStringContainsString('if: always()', $cleanup);
        self::assertStringContainsString('provision-production-private-storage.php', $cleanup);
        self::assertStringContainsString('run-private-storage.php', $cleanup);
    }

    private function source(string $relativePath): string
    {
        $source = file_get_contents(dirname(__DIR__, 2) . '/' . $relativePath);
        self::assertIsString($source);
        return $source;
    }
}
