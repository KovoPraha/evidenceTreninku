<?php

declare(strict_types=1);

namespace Tests\Integration;

use EvidenceMigrationCatalog;
use EvidenceMigrationRunner;
use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/migration_runner.php';

final class AuthSecurityMigrationTest extends TestCase
{
    public function testActualMigrationUpgradesIsolatedBaselineDatabaseAndIsIdempotent(): void
    {
        $pdo = $this->baselineDatabase();
        $catalog = EvidenceMigrationCatalog::load(dirname(__DIR__, 2) . '/migrations');
        $runner = new EvidenceMigrationRunner($pdo, $catalog);

        $first = $runner->apply();
        $second = $runner->apply();

        self::assertTrue($first['current']);
        self::assertTrue($second['current']);
        self::assertSame(
            [
                '20260802120000_auth_revocation_rate_limit',
                '20260802133000_one_time_tokens',
                '20260802170000_shop_catalog_staging',
                '20260802190000_shop_catalog_review',
                '20260802210000_shop_canonical_catalog',
                '20260802230000_account_person_roles',
                '20260802233000_account_person_claim_requests',
                '20260803090000_shop_product_publication',
                '20260803110000_club_events',
                '20260803130000_club_event_registrations',
                '20260803150000_club_event_terms',
                '20260803170000_club_event_waitlist',
                '20260803190000_club_event_notifications',
                '20260803210000_club_event_notification_admin',
                '20260803230000_shop_checkout',
                '20260804010000_shop_order_fulfillment',
                '20260804030000_shop_order_refunds',
                '20260804050000_shop_coupons',
                '20260804070000_fio_readonly_import',
                '20260804090000_kis_teams_rosters',
                '20260804110000_kis_roster_policies',
                '20260804120000_shop_item_beneficiaries',
                '20260804130000_training_roster_bridge',
                '20260804140000_club_programs',
                '20260804150000_club_event_roster_targets',
                '20260804160000_club_program_lifecycle',
                '20260804170000_kis_roster_rollover_execution',
                '20260804180000_public_velodrome',
                '20260804190000_child_access_accounts',
                '20260804200000_public_velodrome_shop',
                '20260804210000_shop_order_expiration',
                '20260804230000_club_event_shop',
                '20260804233000_kis_import_source_artifacts',
                '20260804234000_shop_coupon_applicability',
                '20260804234500_kis_import_preview_integrity',
                '20260804234700_kis_import_sandbox_promotion',
                '20260804234800_kis_import_field_contract',
                '20260804234900_kis_import_parity_report',
                '20260804234950_member_charge_target',
                '20260804234975_kis_member_charge_promotion',
                '20260804235000_club_program_repeat_enrollment',
                '20260804235500_public_profile_token_rotation',
                '20260804235900_password_reset_tokens',
                '20260805000000_unified_accounts_public_schedule',
                '20260805010000_family_calendar_feeds',
                '20260805010000_shop_member_pricing',
                '20260805020000_member_charge_reminders',
                '20260805030000_member_charge_reminder_admin',
                '20260805040000_family_weekly_summaries',
                '20260805050000_sports_measurement_contract',
                '20260809090000_stripe_checkout',
                '20260810003000_legacy_training_support_tables',
                '20260816143000_athlete_registration_foundation',
                '20260816170000_shop_payment_received_notification',
                '20260816180000_registration_terms_scope',
                '20260816200000_shop_manual_catalog_origin',
                '20260817090000_club_program_events',
                '20260817110000_shop_catalog_admin',
                '20260817130000_club_program_offer_age',
                '20260817150000_club_program_terms',
                '20260819120000_shop_bank_settings',
                '20260820220000_shop_category_meta',
                '20260821090000_shop_attribute_definitions',
                '20260821120000_shop_catalog_management',
                '20260821150000_staff_workspaces',
                '20260822120000_shop_coupon_archiving',
                '20260822150000_venue_operation_events',
                '20260822170000_club_roster_structure_events',
                '20260822180000_staff_account_events',
                '20260824120000_club_calendar_planning',
                '20260908120000_sumup_checkout',
                '20260909120000_payment_method_policy',
                '20260909170000_fio_bank_reconciliation',
                '20260921120000_individual_lesson_context',
                '20260922120000_member_fee_plans',
                '20260922130000_roster_messages',
                '20260922140000_low_friction_storefront',
                '20260922150000_quick_program_checkout',
                '20260922190000_member_fee_standing_orders',
                '20260923200000_club_program_storefront',
                '20261007120000_training_rsvps',
                '20261007130000_club_event_admin_action_width',
                '20261008100000_runtime_schema_writes',
                '20261008101000_public_profile_access_tokens',
                '20261014100000_training_rsvp_notes',
                '20261014110000_club_makeup_lessons',
                '20261015120000_shop_order_customer_statuses',
                '20261015130000_club_financial_balance',
                '20261016100000_training_rsvp_makeup_reason',
                '20261016120000_athlete_registration_sample_notices',
                '20261019100000_auth_mail_outbox',
                '20261019110000_shop_ppl_box',
                '20261019130000_shop_packeta_zbox',
                '20261020120000_parent_journey_notifications',
                '20261020130000_athlete_registration_confirmed_facts_draft',
                '20261020140000_club_program_physical_teams',
                '20261020160000_athlete_registration_final_notices',
                '20261020170000_fio_sync_state',
                '20261020180000_kis_full_person_import',
                '20261020210000_kis_legacy_roster_links',
                '20261020220000_kis_current_roster_links',
                '20261020230000_athlete_editor_relations',
                '20261021090000_roster_hierarchy_temporal',
                '20261021100000_club_program_recurring_offers',
                '20261021120000_member_payer_variable_symbols',
                '20261021130000_member_payer_receipts',
                '20261021150000_athlete_registration_text_drafts',
                '20261021170000_registration_text_titles',
                '20261021170000_shop_system_email_templates',
                '20261021190000_custom_club_registration_consents',
                '20261021200000_shop_packeta_manual_products',
                '20261021210000_shop_number_series',
                '20261022210000_person_identity_reviews',
                '20261022211000_paper_registrations',
                '20261022212000_operational_delivery',
                '20261022213000_operational_cases',
                '20261022214000_coach_scope',
                '20261022220000_accounting_ledger',
                '20261022221000_accounting_documents',
                '20261022222000_accounting_adjustments',
                '20261022223000_accounting_exports',
                '20261022230000_shop_inventory',
                '20261022231000_shop_fulfillment',
                '20261022232000_shop_returns',
                '20261022233000_shop_stock_documents',
                '20261023010000_member_admissions',
                '20261023010100_offline_program_admissions',
                '20261023020000_training_closure',
                '20261023030000_sports_activity',
                '20261023040000_medical_clearance',
                '20261023050000_club_expenses',
                '20261023060000_club_rewards',
                '20261023070000_financial_decisions',
                '20261023080000_club_migration',
                '20261023090000_club_cutover',
                '20261023100000_club_payment_returns',
                '20261023210000_family_course_cart',
                '20261024200000_payment_variable_symbol_index_repair',
                '20261025230000_race_result_revisions',
                '20261025231000_kis_review_handoff',
                '20261030170000_kis_preview_match_index',
                '20261031090000_trainer_password_reset',
                '20261102170000_roster_activity_kind',
                '20261102170500_dated_program_offers',
                '20261102171000_offer_makeup_scopes',
                '20261102172000_member_roster_operations',
                '20261102173000_member_roster_age_rules',
                '20261102174000_member_evidence_cutover_runs',
                '20261104180000_tv_programs',
                '20261105150000_bar_foundation',
                '20261105150000_monthly_memberships',
                '20261105160000_bar_transfer',
                '20261105170000_bar_stock',
                '20261105180000_bar_catalog_management',
                '20261105190000_bar_checkout', '20261105200000_bar_documents',
                '20261105200000_membership_catalog', '20261105210000_bar_recovery',
                '20261106090000_staff_notifications',
                '20261107180000_shop_document_automation',
                '20261108070000_medical_read_covering_index',
                '20261112140000_club_makeup_automatic',
                '20261112150000_imported_account_activation',
                '20261122120000_password_reset_request_audit',
                '20261124120000_mail_admin_unified',
                '20261124160000_existing_email_trust',
                '20261124161000_monthly_overdue_alerts',
                '20261124162000_athlete_self_access',
                '20261201120000_makeup_external_payment',
                '20261201170000_training_bot_submissions',
                '20261203120000_roster_whatsapp_groups',
                '20261203120000_tv_broadcast',
                '20261203123000_tv_screen_name',
                '20261205090000_program_first_visit',
                '20261207180000_shop_welcome_guides',
                '20261208110000_training_plan_coaches',
                '20261212120000_kis_widget_devices',
                '20261215135959_announcement_unsigned_keys',
                '20261215140000_kis_announcement_board',
                '20261215180000_club_subject_memberships',
                '20261218210000_coach_library',
                '20261220163000_coach_library_order',
                '20261228123000_coach_library_series',
            ],
            array_keys($catalog)
        );
        self::assertSame(1, $this->sessionVersion($pdo, 'treneri', 1));
        self::assertSame(1, $this->sessionVersion($pdo, 'verejni_uzivatele', 1));
        self::assertTrue($this->tableExists($pdo, 'auth_login_limits'));
        self::assertTrue($this->tableExists($pdo, 'shop_catalog_import_runs'));
        self::assertTrue($this->tableExists($pdo, 'child_access_accounts'));
        self::assertTrue($this->tableExists($pdo, 'child_access_events'));
        self::assertTrue($this->tableExists($pdo, 'training_rsvps'));
        self::assertTrue($this->tableExists($pdo, 'training_rsvp_events'));
        self::assertTrue($this->tableExists($pdo, 'training_plan_coaches'));
        foreach (['kb_access', 'kb_articles', 'kb_versions', 'kb_audit', 'kb_visits', 'kb_group_order', 'kb_series', 'kb_series_revisions', 'kb_series_requests'] as $table) {
            self::assertTrue($this->tableExists($pdo, $table), $table);
        }
        self::assertTrue($this->indexExists($pdo, 'idx_training_plan_coaches_trainer'));
        self::assertTrue($this->tableExists($pdo, 'email_log'));
        self::assertTrue($this->tableExists($pdo, 'public_profile_access_tokens'));
        self::assertTrue($this->tableExists($pdo, 'cviky'));
        self::assertTrue($this->tableExists($pdo, 'gs_kategorie'));
        self::assertTrue($this->tableExists($pdo, 'gs_linky'));
        self::assertTrue($this->tableExists($pdo, 'gs_link_targets'));
        self::assertTrue($this->tableExists($pdo, 'athlete_registration_request_details'));
        self::assertTrue($this->tableExists($pdo, 'athlete_registration_consent_snapshots'));
        self::assertTrue($this->tableExists($pdo, 'athlete_private_files'));
        self::assertTrue($this->tableExists($pdo, 'osoba_citlive_udaje'));
        self::assertTrue($this->tableExists($pdo, 'osoba_citlive_pristupy'));
        self::assertTrue($this->columnExists($pdo, 'account_person_claim_requests', 'request_kind'));
        self::assertTrue($this->columnExists($pdo, 'account_person_claim_requests', 'contract_version'));
        self::assertTrue($this->columnExists($pdo, 'club_event_notifications', 'order_id'));
        self::assertTrue($this->columnExists($pdo, 'club_event_notifications', 'dedupe_key'));
        self::assertTrue($this->indexExists($pdo, 'uq_parent_journey_notification'));
        self::assertTrue($this->columnExists($pdo, 'club_event_term_versions', 'scope_type'));
        self::assertTrue($this->columnExists($pdo, 'club_event_term_versions', 'scope_key'));
        self::assertTrue($this->columnExists($pdo, 'club_event_term_versions', 'consent_purpose'));
        self::assertTrue($this->columnExists($pdo, 'shop_products', 'sort_order'));
        self::assertTrue($this->columnExists($pdo, 'individualni_lekce', 'booking_context'));
        self::assertTrue($this->columnExists($pdo, 'shop_orders', 'checkout_mode'));
        self::assertTrue($this->columnExists($pdo, 'shop_orders', 'guest_access_token_hash'));
        self::assertTrue($this->tableExists($pdo, 'shop_product_interests'));
        self::assertTrue($this->tableExists($pdo, 'shop_product_interest_events'));
        self::assertSame(
            11,
            (int)$pdo->query("SELECT COUNT(*) FROM club_event_term_versions WHERE scope_type='athlete_registration'")
    ->fetchColumn()
        );
        self::assertSame(2, (int)$pdo->query("SELECT COUNT(*) FROM club_event_term_versions WHERE scope_type='athlete_registration' AND terms_version LIKE '%-vzor'")
    ->fetchColumn());
        self::assertSame(1, (int)$pdo->query(('SELECT COUNT(*) FROM club_event_term_versions WHERE scope_type=\'athlete_registration\' AND consent_pu'
 . 'rpose=\'csc_birth_number_sharing\' AND terms_version=\'csc-birth-number-sharing-2026-10-20-v1\''))->fetchColumn());
        self::assertTrue($this->tableExists($pdo, 'password_reset_tokens'));
        self::assertTrue($this->columnExists($pdo, 'password_reset_tokens', 'delivery_email'));
        self::assertTrue($this->tableExists($pdo, 'public_account_activation_events'));
        self::assertTrue($this->tableExists($pdo, 'family_calendar_feeds'));
        self::assertTrue($this->tableExists($pdo, 'family_calendar_feed_events'));
        self::assertTrue($this->tableExists($pdo, 'member_charge_reminder_preferences'));
        self::assertTrue($this->tableExists($pdo, 'member_charge_reminders'));
        self::assertTrue($this->tableExists($pdo, 'member_charge_reminder_events'));
        self::assertTrue($this->columnExists($pdo, 'member_charge_reminder_events', 'actor_type'));
        self::assertTrue($this->columnExists($pdo, 'member_charge_reminder_events', 'actor_id'));
        self::assertTrue($this->tableExists($pdo, 'family_weekly_summary_preferences'));
        self::assertTrue($this->tableExists($pdo, 'family_weekly_summaries'));
        self::assertTrue($this->tableExists($pdo, 'family_weekly_summary_events'));
        self::assertTrue($this->columnExists($pdo, 'mereni_zaznamy', 'contract_version'));
        self::assertTrue($this->columnExists($pdo, 'mereni_zaznamy', 'distance_unit'));
        self::assertTrue($this->columnExists($pdo, 'mereni_zaznamy', 'distance_meters'));
        self::assertTrue($this->columnExists($pdo, 'mereni_zaznamy', 'duration_ms'));
        self::assertTrue($this->columnExists($pdo, 'mereni_zaznamy', 'rpe_value'));
        self::assertTrue($this->columnExists($pdo, 'zavod_sportovec', 'result_contract_version'));
        self::assertTrue($this->columnExists($pdo, 'zavod_sportovec', 'result_status'));
        self::assertTrue($this->columnExists($pdo, 'zavod_sportovec', 'result_time_ms'));
        self::assertSame('10 km', $pdo->query('SELECT vzdalenost FROM mereni_zaznamy WHERE id=1')->fetchColumn());
        self::assertSame('30 min', $pdo->query('SELECT cas FROM mereni_zaznamy WHERE id=1')->fetchColumn());
        self::assertNull($pdo->query('SELECT contract_version FROM mereni_zaznamy WHERE id=1')->fetchColumn());
        self::assertSame('01:00', $pdo->query('SELECT cas FROM zavod_sportovec WHERE zavod_id=1')->fetchColumn());
        self::assertNull($pdo->query('SELECT result_contract_version FROM zavod_sportovec WHERE zavod_id=1')->fetchColumn());
        self::assertTrue($this->tableExists($pdo, 'shop_member_category_rules'));
        self::assertTrue($this->tableExists($pdo, 'shop_member_product_prices'));
        self::assertTrue($this->tableExists($pdo, 'shop_member_price_events'));
        self::assertTrue($this->tableExists($pdo, 'shop_category_meta'));
        self::assertTrue($this->tableExists($pdo, 'shop_category_meta_events'));
        self::assertTrue($this->tableExists($pdo, 'shop_attribute_definitions'));
        self::assertTrue($this->tableExists($pdo, 'shop_attribute_choices'));
        self::assertTrue($this->tableExists($pdo, 'shop_attribute_definition_events'));
        self::assertTrue($this->tableExists($pdo, 'kis_import_source_artifacts'));
        self::assertTrue($this->tableExists($pdo, 'public_velodrome_cart_items'));
        self::assertTrue($this->tableExists($pdo, 'public_velodrome_order_items'));
        self::assertTrue($this->columnExists($pdo, 'shop_orders', 'payment_expires_at'));
        self::assertTrue($this->columnExists($pdo, 'shop_orders', 'expired_at'));
        self::assertTrue($this->columnExists($pdo, 'shop_coupons', 'applicability_mask'));
        self::assertTrue($this->columnExists($pdo, 'shop_coupon_redemptions', 'eligible_subtotal_minor'));
        self::assertTrue($this->columnExists($pdo, 'shop_coupon_redemptions', 'applicability_mask_snapshot'));
        self::assertTrue($this->columnExists($pdo, 'club_program_enrollments', 'active_token'));
        self::assertTrue($this->columnExists($pdo, 'verejni_uzivatele', 'trener_id'));
        self::assertTrue($this->columnExists($pdo, 'planovane_treninky', 'je_verejny'));
        self::assertTrue(\trainer_password_is_modern_hash((string)$pdo->query('SELECT heslo FROM treneri WHERE id=1')
    ->fetchColumn()));
        self::assertTrue($this->indexExists($pdo, 'idx_auth_login_limits_blocked'));
        self::assertTrue($this->indexExists($pdo, 'uq_verejni_uzivatele_trener'));
        self::assertTrue($this->indexExists($pdo, 'idx_planovane_treninky_verejne'));
        self::assertNull($pdo->query('SELECT verifikacni_token FROM verejni_uzivatele WHERE id = 1')->fetchColumn());
        self::assertSame(1, (int)$pdo->query('SELECT email_overeno FROM verejni_uzivatele WHERE id = 1')->fetchColumn());
        self::assertSame(
            one_time_token_hash(ONE_TIME_TOKEN_BOOKING_APPROVAL, str_repeat('b', 48)),
            $pdo->query('SELECT potvrzovaci_token FROM verejne_rezervace WHERE id = 1')->fetchColumn()
        );
        self::assertNotFalse(
            $pdo->query('SELECT verifikacni_token_expires_at FROM verejni_uzivatele WHERE id = 1')->fetchColumn()
        );
        self::assertNotFalse(
            $pdo->query('SELECT potvrzovaci_token_expires_at FROM verejne_rezervace WHERE id = 1')->fetchColumn()
        );
        self::assertSame(
            1,
            (int)$pdo->query(
                "SELECT COUNT(*) FROM evidence_schema_migrations "
                . "WHERE id = '20260802120000_auth_revocation_rate_limit'"
            )->fetchColumn()
        );
    }

    private function baselineDatabase(): PDO
    {
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('CREATE TABLE nastaveni (klic TEXT PRIMARY KEY, hodnota TEXT NOT NULL)');
        $statement = $pdo->prepare('INSERT INTO nastaveni (klic, hodnota) VALUES (:key, :value)');
        $statement->execute(['key' => 'schema_version', 'value' => \LEGACY_SCHEMA_VERSION]);

        $pdo->exec(('CREATE TABLE treneri (id INTEGER PRIMARY KEY, jmeno TEXT, email TEXT UNIQUE, heslo TEXT, role TEXT, aktivni '
    .
    'INTEGER NOT NULL DEFAULT 1)'));
        $pdo->exec("INSERT INTO treneri (id,jmeno,email,heslo,role,aktivni) VALUES (1,'Admin','admin@example.test','x','admin',1)");
        $pdo->exec('CREATE TABLE sportovci (id INTEGER PRIMARY KEY,email TEXT)');
        $pdo->exec('CREATE TABLE kis_import_matches (id INTEGER PRIMARY KEY,run_id INTEGER NOT NULL,row_id INTEGER NOT NULL)');
        $pdo->exec('CREATE TABLE sportovist (id INTEGER PRIMARY KEY)');
        $pdo->exec('CREATE TABLE individualni_lekce (id INTEGER PRIMARY KEY)');
        $pdo->exec('CREATE TABLE mereni_zaznamy (id INTEGER PRIMARY KEY, vzdalenost TEXT, cas TEXT, rpe TEXT)');
        $pdo->exec("INSERT INTO mereni_zaznamy VALUES (1, '10 km', '30 min', 'lehké')");
        $pdo->exec('CREATE TABLE zavod_sportovec (zavod_id INTEGER, sportovec_id INTEGER, cas TEXT)');
        $pdo->exec("INSERT INTO zavod_sportovec VALUES (1, 1, '01:00')");
        $pdo->exec("CREATE TABLE planovane_treninky (id INTEGER PRIMARY KEY, datum TEXT NOT NULL, stav TEXT NOT NULL DEFAULT 'planovany')");
        $pdo->exec(
            'CREATE TABLE verejni_uzivatele ('
            . 'id INTEGER PRIMARY KEY, email TEXT NOT NULL, email_overeno INTEGER NOT NULL DEFAULT 0, '
            . 'aktivni INTEGER NOT NULL DEFAULT 1, verifikacni_token TEXT NULL, '
            . 'verifikacni_token_expires_at TEXT NULL, registrovan TEXT NOT NULL)'
        );
        $pdo->exec(
            "INSERT INTO verejni_uzivatele (id, email, aktivni, verifikacni_token, registrovan) "
            . "VALUES (1, 'parent@example.test', 1, '" . str_repeat('a', 64) . "', '2026-08-02 08:00:00')"
        );
        $pdo->exec(
            'CREATE TABLE verejne_rezervace ('
            . 'id INTEGER PRIMARY KEY, lekce_id INTEGER NULL, stav TEXT NOT NULL DEFAULT \'ceka\', '
            . 'slot_cas_od TEXT NULL, potvrzovaci_token TEXT NULL, cas_rezervace TEXT NOT NULL)'
        );
        $pdo->exec(
            "INSERT INTO verejne_rezervace (id, potvrzovaci_token, cas_rezervace) "
            . "VALUES (1, '" . str_repeat('b', 48) . "', '2026-08-02 08:00:00')"
        );

        return $pdo;
    }

    private function sessionVersion(PDO $pdo, string $table, int $id): int
    {
        return (int)$pdo->query(
            'SELECT session_version FROM ' . $table . ' WHERE id = ' . $id
        )->fetchColumn();
    }

    private function tableExists(PDO $pdo, string $table): bool
    {
        $statement = $pdo->prepare(
            "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = :name"
        );
        $statement->execute(['name' => $table]);
        return (bool)$statement->fetchColumn();
    }

    private function columnExists(PDO $pdo, string $table, string $column): bool
    {
        foreach ($pdo->query('PRAGMA table_info('.$table.')')->fetchAll(PDO::FETCH_ASSOC) as $definition) {
            if (($definition['name'] ?? null) === $column) {
                return true;
            }
        }
        return false;
    }

    private function indexExists(PDO $pdo, string $index): bool
    {
        $statement = $pdo->prepare(
            "SELECT 1 FROM sqlite_master WHERE type = 'index' AND name = :name"
        );
        $statement->execute(['name' => $index]);
        return (bool)$statement->fetchColumn();
    }
}
