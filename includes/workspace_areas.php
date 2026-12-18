<?php

declare(strict_types=1);

/** First route opens the area. Access always comes from staff_workspaces.
 * @return array<string,array<string,list<string>>>
 */
function workspaceAreas(): array
{
    return [
        'coach' => [
            'Tréninky' => [
                'planovac.php', 'formular.php', 'training_closure_admin.php',
                'moje_treninky.php', 'nova_cinnost.php', 'cviky.php', 'coach_library.php',
            ],
            'Sportovci a soupisky' => [
                'moje_soupisky.php', 'prehled_sportovcu.php', 'moje_skupiny.php', 'announcement_board_admin.php',
                'medical_activity_admin.php', 'sports_activity_admin.php', 'zatezovy_test_form.php',
            ],
            'Akce a rezervace' => [
                'club_calendar.php', 'club_event_work_admin.php', 'kalendar_sportovist.php',
                'individualni_lekce_sprava.php',
            ],
            'Moje výkazy' => [
                'vypis_vykazu.php', 'club_rewards_admin.php',
            ],
        ],
        'sports_lead' => [
            'Tréninky' => [
                'sprava_vsech_treninku.php', 'planovac.php', 'training_closure_admin.php',
                'nastaveni_zadavani.php',
            ],
            'Trenéři a svěřenci' => [
                'coach_scope_admin.php', 'provozni_prehled_admin.php', 'announcement_board_admin.php',
            ],
            'Závody a výkony' => [
                'sprava_zavodu.php', 'sprava_segmentu.php', 'sports_data_quality_admin.php',
                'sports_import_review_admin.php', 'sports_activity_admin.php', 'zatezovy_test_form.php',
            ],
            'Výkazy trenérů' => [
                'prehled_vsech_vykazu.php', 'club_rewards_admin.php',
            ],
        ],
        'registrar' => [
            'Evidence členů' => [
                'sprava_sportovcu.php', 'club_subjects_admin.php', 'person_lifecycle_admin.php', 'identity_reviews_admin.php',
                'medical_clearance_admin.php', 'member_engagement_admin.php', 'kis_account_activation_admin.php',
                'kis_child_access_admin.php', 'person_audit_admin.php',
            ],
            'Žádosti a přihlášky' => [
                'eshop_identity_admin.php', 'paper_registrations_admin.php', 'club_program_admissions_admin.php',
                'program_first_visit_admin.php', 'provozni_prehled_admin.php',
            ],
            'Skupiny a soupisky' => [
                'kis_roster_hierarchy_admin.php', 'roster_whatsapp_admin.php', 'announcement_board_admin.php', 'roster_messages_admin.php',
                'season_preparation_admin.php',
            ],
            'Historie e-mailů' => [
                'mail_admin.php',
            ],
            'Nastavení a importy' => [
                'registration_texts_admin.php', 'sprava_skupin.php', 'sprava_podskupin.php',
                'kis_sync_center.php', 'kis_person_import_admin.php', 'sync_evidence.php',
            ],
        ],
        'program_coordinator' => [
            'Kroužky' => [
                'club_program_offers_admin.php', 'club_program_wizard_admin.php', 'club_program_storefront_admin.php',
                'club_programs_admin.php', 'club_makeup_policies_admin.php', 'club_program_settings_admin.php',
            ],
            'Klubové akce' => [
                'eshop_events_admin.php',
            ],
            'Sportoviště a rezervace' => [
                'sprava_sportovist.php', 'kalendar_sportovist.php', 'bookable_services_admin.php',
                'individualni_lekce_sprava.php', 'verejny_velodrom_admin.php',
            ],
        ],
        'catalog_manager' => [
            'Produkty' => [
                'eshop_produkt_admin.php', 'eshop_catalog_admin.php', 'eshop_pokyny_admin.php',
                'eshop_categories_admin.php', 'eshop_attributes_admin.php', 'eshop_catalog_publication_admin.php',
                'eshop_admin.php',
            ],
            'Ceny a slevy' => [
                'eshop_ceny_admin.php', 'eshop_member_prices_admin.php', 'eshop_coupons_admin.php',
            ],
            'Sklad' => [
                'eshop_sklad_admin.php', 'eshop_inventory_admin.php', 'shop_returns_admin.php',
            ],
        ],
        'order_operator' => [
            'Objednávky' => [
                'eshop_orders_admin.php', 'eshop_fulfillment_admin.php', 'eshop_ppl_admin.php',
                'eshop_packeta_admin.php', 'eshop_order_statuses_admin.php', 'eshop_order_expiry_admin.php',
                'shop_product_interests_admin.php', 'provozni_prehled_admin.php',
            ],
            'Prodej na místě' => [
                'eshop_assisted_sale_admin.php',
            ],
            'Vratky a reklamace' => [
                'shop_returns_admin.php',
            ],
            'Historie e-mailů' => [
                'mail_admin.php', 'eshop_notifications_admin.php', 'family_weekly_summaries_admin.php',
            ],
        ],
        'finance_manager' => [
            'Platby' => [
                'eshop_payments_admin.php', 'eshop_fio_admin.php', 'member_payer_receipts_admin.php',
                'club_finance_receipt_admin.php', 'club_program_external_payments_admin.php', 'provozni_prehled_admin.php',
            ],
            'Členské příspěvky' => [
                'member_charges_admin.php', 'member_fee_plans_admin.php', 'monthly_memberships_admin.php',
                'member_fee_annual_admin.php', 'member_charge_reminders_admin.php',
            ],
            'Doklady a účetnictví' => [
                'accounting_documents_admin.php', 'accounting_adjustments_admin.php', 'accounting_exports_admin.php',
                'accounting_ledger_admin.php', 'bar/accounting.php', 'uctenky/seznam.php',
                'eshop_inventory_admin.php', 'shop_returns_admin.php', 'bar/invoices.php',
            ],
            'Výdaje a odměny' => [
                'club_expenses_admin.php', 'club_rewards_admin.php', 'financial_decisions_admin.php',
                'hromadne_odmeny.php', 'prehled_kreditu.php', 'sprava_sportovec_obdobi.php',
            ],
            'Vozidla a události' => [
                'vozidla/seznam.php', 'udalosti/seznam.php',
            ],
            'Nastavení plateb a dokladů' => [
                'accounting_settings_admin.php', 'eshop_payment_methods_admin.php', 'eshop_bank_admin.php',
                'eshop_number_series_admin.php', 'club_finance_admin.php',
            ],
        ],
        'tv_operator' => [
            'Program vysílání' => [
                'tv_programs_admin.php',
            ],
        ],
        'bar_operator' => [
            'Pokladna' => [
                'bar/checkout.php', 'bar/index.php',
            ],
            'Moje kasa' => [
                'bar/cashbox.php',
            ],
            'Vlastní spotřeba' => [
                'bar/consumption.php',
            ],
        ],
        'bar_admin' => [
            'Sklad a faktury' => [
                'bar/stock.php', 'bar/invoices.php', 'bar/accounting.php',
            ],
            'Sortiment baru' => [
                'bar/catalog.php', 'bar/offers.php', 'bar/categories.php',
                'bar/settings.php',
            ],
            'Směny a pokladna' => [
                'bar/operations.php', 'bar/checkout.php', 'bar/cashbox.php',
                'bar/consumption.php',
            ],
        ],
        'system_admin' => [
            'Pracovníci a oprávnění' => [
                'sprava_pracovnich_pozic.php', 'sprava_treneru.php', 'bar/permissions.php',
                'nastaveni_opravneni.php',
            ],
            'Pomoc s přihlášením' => [
                'kis_manual_access_admin.php', 'mail_admin.php',
            ],
            'Kontrola provozu' => [
                'provozni_prehled_admin.php', 'club_communication_admin.php', 'announcement_board_admin.php', 'auditlog/seznam.php',
                'diagnostika_site_admin.php', 'uat_readiness_admin.php', 'club_cutover_admin.php',
            ],
        ],
    ];
}

/** @return array<string,string> */
function workspaceLabels(): array
{
    return [
        'accounting_adjustments_admin.php' => 'Opravy dokladů a vratky',
        'accounting_documents_admin.php' => 'Účetní doklady',
        'accounting_exports_admin.php' => 'Export pro účetní',
        'accounting_ledger_admin.php' => 'Peněžní evidence a pokladna',
        'accounting_settings_admin.php' => 'Fakturační údaje klubu',
        'auditlog/seznam.php' => 'Historie systémových změn',
        'bar/accounting.php' => 'Účetní podklady baru',
        'bar/cashbox.php' => 'Moje kasa na směně',
        'bar/catalog.php' => 'Katalog baru',
        'bar/categories.php' => 'Kategorie baru',
        'bar/checkout.php' => 'Prodej na pokladně',
        'bar/consumption.php' => 'Zapsat vlastní spotřebu',
        'bar/index.php' => 'Zobrazit nabídku stánku',
        'bar/invoices.php' => 'Faktury baru',
        'bar/offers.php' => 'Prodejní nabídky baru',
        'bar/operations.php' => 'Vyúčtování kas',
        'bar/permissions.php' => 'Povolení vlastní spotřeby',
        'bar/settings.php' => 'Nastavení baru',
        'bar/stock.php' => 'Sklad baru',
        'bookable_services_admin.php' => 'Kurzy a rezervační okna',
        'club_calendar.php' => 'Kalendář klubových akcí',
        'club_communication_admin.php' => 'Stav odesílání podle front',
        'club_cutover_admin.php' => 'Příprava přechodu do provozu',
        'club_event_work_admin.php' => 'Zajištění a vyúčtování akce',
        'club_expenses_admin.php' => 'Výdaje a zálohy',
        'club_finance_admin.php' => 'Finanční podmínky přihlášek',
        'club_finance_receipt_admin.php' => 'Rozdělit platbu sportovce',
        'club_makeup_policies_admin.php' => 'Omluvy a náhradní lekce',
        'club_program_admissions_admin.php' => 'Přihlášky do programů',
        'club_program_external_payments_admin.php' => 'Platby kroužků mimo KIS',
        'club_program_offers_admin.php' => 'Kroužky',
        'club_program_settings_admin.php' => 'Dlouhodobé názvy kroužků',
        'club_program_storefront_admin.php' => 'Veřejná stránka kroužků',
        'club_program_wizard_admin.php' => 'Vypsat nový kroužek',
        'club_programs_admin.php' => 'Programy a podmínky účasti',
        'club_rewards_admin.php' => 'Výkazy a odměny',
        'coach_scope_admin.php' => 'Přiřazení sportovců a soupisek trenérům',
        'cviky.php' => 'Cviky',
        'diagnostika_site_admin.php' => 'Technická diagnostika',
        'eshop_admin.php' => 'Jednorázový import Shoptet',
        'eshop_assisted_sale_admin.php' => 'Prodej na místě',
        'eshop_attributes_admin.php' => 'Parametry',
        'eshop_bank_admin.php' => 'Bankovní účet e-shopu',
        'eshop_catalog_admin.php' => 'Hromadné úpravy produktů',
        'eshop_catalog_publication_admin.php' => 'Hromadné zveřejnění',
        'eshop_categories_admin.php' => 'Kategorie',
        'eshop_ceny_admin.php' => 'Základní ceny produktů',
        'eshop_coupons_admin.php' => 'Kupóny',
        'eshop_events_admin.php' => 'Klubové akce',
        'eshop_fio_admin.php' => 'Párování plateb z Fio',
        'eshop_fulfillment_admin.php' => 'Výdej položek objednávky',
        'eshop_identity_admin.php' => 'Účty, rodinné vazby a žádosti',
        'eshop_inventory_admin.php' => 'Skladové doklady a inventura',
        'eshop_member_prices_admin.php' => 'Ceny pro soupisky',
        'eshop_notifications_admin.php' => 'E-maily objednávek a rezervací',
        'eshop_number_series_admin.php' => 'Číselné řady a účetní kategorie',
        'eshop_order_expiry_admin.php' => 'Ukončení nezaplacených objednávek',
        'eshop_order_statuses_admin.php' => 'Stavy objednávek a šablony e-mailů',
        'eshop_orders_admin.php' => 'Objednávky',
        'eshop_packeta_admin.php' => 'Doručení Zásilkovnou',
        'eshop_payment_methods_admin.php' => 'Způsoby platby',
        'eshop_payments_admin.php' => 'Platby a vrácení peněz za objednávky',
        'eshop_pokyny_admin.php' => 'Pokyny po nákupu',
        'eshop_ppl_admin.php' => 'Doprava PPL',
        'eshop_produkt_admin.php' => 'Produkty',
        'eshop_sklad_admin.php' => 'Zásoby a pohyby variant',
        'family_weekly_summaries_admin.php' => 'Týdenní souhrny pro rodiny',
        'financial_decisions_admin.php' => 'Finanční rozhodnutí',
        'formular.php' => 'Zapsat trénink a účast',
        'hromadne_odmeny.php' => 'Sazby za trénink',
        'identity_reviews_admin.php' => 'Nejasné a duplicitní osoby',
        'individualni_lekce_sprava.php' => 'Individuální lekce',
        'kalendar_sportovist.php' => 'Kalendář sportovišť',
        'kis_account_activation_admin.php' => 'Aktivace importovaných účtů',
        'kis_child_access_admin.php' => 'Samostatné účty sportovců',
        'kis_manual_access_admin.php' => 'Dočasné heslo pro členy a rodiny',
        'kis_person_import_admin.php' => 'Osoby ze starého KIS',
        'kis_roster_hierarchy_admin.php' => 'Skupiny a soupisky',
        'kis_sync_center.php' => 'Import z KIS a řešení konfliktů',
        'mail_admin.php' => 'Historie e-mailů',
        'medical_activity_admin.php' => 'Zdravotní podklady před aktivitou',
        'medical_clearance_admin.php' => 'Zdravotní prohlídky',
        'member_charge_reminders_admin.php' => 'Upomínky členských plateb',
        'member_charges_admin.php' => 'Členské předpisy',
        'member_engagement_admin.php' => 'Úrovně zapojení',
        'member_fee_annual_admin.php' => 'Roční úhrady příspěvků',
        'member_fee_plans_admin.php' => 'Plány členských příspěvků',
        'member_payer_receipts_admin.php' => 'Rozdělit rodinnou platbu',
        'moje_skupiny.php' => 'Historie tréninků skupin',
        'moje_soupisky.php' => 'Svěřené skupiny a soupisky',
        'moje_treninky.php' => 'Moje tréninky',
        'monthly_memberships_admin.php' => 'Tarify členství v e-shopu',
        'nastaveni_opravneni.php' => 'Minimální role pro starší funkce',
        'nastaveni_zadavani.php' => 'Lhůta pro zápis tréninků',
        'nova_cinnost.php' => 'Zapsat další činnost',
        'paper_registrations_admin.php' => 'Papírové přihlášky a souhlasy',
        'person_audit_admin.php' => 'Historie změn osoby',
        'person_lifecycle_admin.php' => 'Přijetí, odchod a návrat člena',
        'planovac.php' => 'Plán tréninků',
        'prehled_kreditu.php' => 'Kredity',
        'prehled_sportovcu.php' => 'Moji sportovci',
        'prehled_vsech_vykazu.php' => 'Všechny výkazy',
        'program_first_visit_admin.php' => 'První návštěvy',
        'provozni_prehled_admin.php' => 'Případy k dořešení',
        'registration_texts_admin.php' => 'Registrační texty a souhlasy',
        'announcement_board_admin.php' => 'Nástěnka',
        'roster_messages_admin.php' => 'Historie zpráv soupiskám',
        'roster_whatsapp_admin.php' => 'Skupiny WhatsApp',
        'season_preparation_admin.php' => 'Příprava dalšího období',
        'shop_product_interests_admin.php' => 'Zájemci o produkty',
        'shop_returns_admin.php' => 'Vrácení zboží, výměny a reklamace',
        'sports_activity_admin.php' => 'Ověřená sportovní činnost',
        'sports_data_quality_admin.php' => 'Kvalita sportovních dat',
        'sports_import_review_admin.php' => 'Kontrola importu měření',
        'sprava_podskupin.php' => 'Podskupiny v původní evidenci',
        'sprava_pracovnich_pozic.php' => 'Pracovníci a oprávnění',
        'sprava_segmentu.php' => 'Segmenty',
        'sprava_skupin.php' => 'Skupiny v původní evidenci',
        'club_subjects_admin.php' => 'Subjekty a členství',
        'sprava_sportovcu.php' => 'Seznam lidí',
        'sprava_sportovec_obdobi.php' => 'Kreditní období',
        'sprava_sportovist.php' => 'Sportoviště',
        'sprava_treneru.php' => 'Údaje účtu a heslo',
        'sprava_vsech_treninku.php' => 'Všechny tréninky',
        'sprava_zavodu.php' => 'Závody',
        'sync_evidence.php' => 'Mapování staršího importu',
        'training_closure_admin.php' => 'Zkontrolovat a uzavřít docházku',
        'tv_programs_admin.php' => 'Programy a termíny vysílání',
        'uat_readiness_admin.php' => 'Příprava uživatelských testů',
        'uctenky/seznam.php' => 'Účtenky',
        'udalosti/seznam.php' => 'Provozní události',
        'verejny_velodrom_admin.php' => 'Veřejný velodrom',
        'vozidla/seznam.php' => 'Vozidla a jízdy',
        'vypis_vykazu.php' => 'Moje výkazy činností',
        'zatezovy_test_form.php' => 'Zapsat zátěžový test',
    ];
}
