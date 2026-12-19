<?php

declare(strict_types=1);

function kbEnabled(): bool
{
    return in_array(defined('KIS_LIBRARY') ? constant('KIS_LIBRARY') : getenv('KIS_LIBRARY'), [true,1,'1'], true);
}

/**
 * Kanonicky registr pracovnich pozic, jejich rozcestniku a vlastnictvi tras.
 *
 * Pozice nejsou hierarchie. Uzivatel pracuje vzdy v jedne aktivni pozici;
 * superadmin smi prepnout kontext do kterekoli z nich, ale menu se neslevaji.
 */

/** @return array<string,array<string,mixed>> */
function staffPositionDefinitions(): array
{
    return [
        'coach' => [
            'label' => 'Trenér',
            'short_label' => 'Trenér',
            'description' => 'Vlastní tréninky, docházka, skupiny, výkazy a rezervace.',
            'icon' => 'person-workspace',
            'legacy_role' => 'trener',
            'sort' => 10,
            'groups' => [
                ['label' => 'Moje práce', 'icon' => 'calendar-check', 'items' => [
                    ['route' => 'club_calendar.php', 'label' => 'Kalendář klubových akcí', 'description'
    => 'Závody, soustředění, schůze, účastníci a vozidla', 'icon' => 'calendar-event'],
                    ['route' => 'formular.php', 'label' => 'Zadat trénink', 'description' => 'Evidence tréninku a účasti',

     'icon' => 'calendar-plus'],
                    ['route' => 'planovac.php', 'label' => 'Plánovač', 'description' => 'Naplánované tréninky',

     'icon' => 'calendar3-week'],
                    ...(kbEnabled() ? [['route' => 'coach_library.php','label' => 'Trenérská knihovna','icon' => 'journal-bookmark',
                         'description' => 'Klubová metodika, cvičení a články trenérů']] : []),
                    ['route' => 'moje_treninky.php', 'label' => 'Moje tréninky', 'description' => 'Vlastní historie a úpravy',

     'icon' => 'list-check'],
                    ['route' => 'training_closure_admin.php','label' => 'Docházka a uzavření','description'
    => 'Potvrzení skutečné účasti a auditované opravy','icon' => 'clipboard-check'],
                    ['route' => 'medical_activity_admin.php','label' => 'Podklady před aktivitou','description'
    => 'Platnost podkladů skupiny nebo lekce','icon' => 'clipboard-heart'],
                    ['route' => 'club_event_work_admin.php','label' => 'Zajištění akce','description'
    => 'Účast, doprava a návazné vyúčtování','icon' => 'calendar-check'],
                    ['route' => 'sports_activity_admin.php','label' => 'Sportovní činnost a podklady',

    'description' => 'Skutečné starty a verzované podklady za období','icon' => 'activity'],
                    ['route' => 'moje_skupiny.php', 'label' => 'Moje skupiny', 'description' => 'Svěřené skupiny sportovců',

     'icon' => 'people'],
                    ['route' => 'moje_soupisky.php', 'label' => 'Moje skupiny a soupisky',
                     'description' => 'Aktuálně svěřené soupisky a děti', 'icon' => 'people-fill'],
                ]],
                ['label' => 'Evidence', 'icon' => 'clipboard-data', 'items' => [
                    ['route' => 'nova_cinnost.php', 'label' => 'Další činnost', 'description' => 'Výkaz práce mimo trénink',

     'icon' => 'journal-plus'],
                    ['route' => 'zatezovy_test_form.php', 'label' => 'Zátěžový test', 'description' => 'Záznam testu sportovce',

     'icon' => 'heart-pulse'],
                    ['route' => 'vypis_vykazu.php', 'label' => 'Moje výkazy', 'description' => 'Souhrn vlastní činnosti',

     'icon' => 'file-earmark-bar-graph'],
                    ['route' => 'prehled_sportovcu.php', 'label' => 'Moji sportovci', 'description' => 'Sportovní přehled svěřenců',

     'icon' => 'person-lines-fill'],
                ]],
                ['label' => 'Rezervace a nástroje', 'icon' => 'building', 'items' => [
                    ['route' => 'kalendar_sportovist.php', 'label' => 'Kalendář sportovišť', 'description'
    => 'Moje termíny a dostupnost', 'icon' => 'calendar3'],
                    ['route' => 'individualni_lekce_sprava.php', 'label' => 'Individuální lekce', 'description'
    => 'Moje individuální výuka', 'icon' => 'person-video3'],
                    ['route' => 'cviky.php', 'label' => 'Cviky', 'description' => 'Katalog cviků pro trénink',

     'icon' => 'activity'],
                ]],
            ],
        ],
        'sports_lead' => [
            'label' => 'Vedoucí sportu',
            'short_label' => 'Vedoucí sportu',
            'description' => 'Sportovní metodika, závody, kontrola tréninků a souhrnné výkazy.',
            'icon' => 'trophy',
            'legacy_role' => 'hlavni',
            'sort' => 20,
            'groups' => [
                ['label' => 'Sportovní provoz', 'icon' => 'clipboard-check', 'items' => [
                    ['route' => 'sprava_vsech_treninku.php', 'label' => 'Všechny tréninky', 'description'
    => 'Kontrola klubové evidence', 'icon' => 'clipboard-data'],
                    ['route' => 'announcement_board_admin.php','label' => 'Nástěnka','description' => 'Klubová oznámení, plánování a přehled přečtení','icon' => 'megaphone'],
                    ['route' => 'coach_scope_admin.php','label' => 'Svěřenci trenérů','description' => 'Časově omezené svěření skupin a soupisek',

    'icon' => 'person-check'],
                    ['route' => 'sprava_zavodu.php', 'label' => 'Závody', 'description' => 'Kalendář a správa závodů',

     'icon' => 'flag'],
                    ['route' => 'sprava_segmentu.php', 'label' => 'Segmenty', 'description' => 'Správa sportovních segmentů',

     'icon' => 'signpost-split'],
                    ['route' => 'nastaveni_zadavani.php', 'label' => 'Okno zadávání', 'description' => 'Pravidla evidence tréninků',

     'icon' => 'calendar-lock'],
                ]],
                ['label' => 'Kontrola a výstupy', 'icon' => 'graph-up', 'items' => [
                    ['route' => 'prehled_vsech_vykazu.php', 'label' => 'Všechny výkazy', 'description'
    => 'Souhrn práce trenérů', 'icon' => 'graph-up'],
                    ['route' => 'sports_data_quality_admin.php', 'label' => 'Kvalita sportovních dat',

     'description' => 'Chyby a neúplné záznamy', 'icon' => 'clipboard-data'],
                    ['route' => 'sports_import_review_admin.php', 'label' => 'Import měření', 'description'
    => 'Kontrola sportovního importu', 'icon' => 'clipboard-check'],
                    ['route' => 'odeslat_emaily.php', 'label' => 'Komunikace trenérům', 'description'
    => 'Hromadné provozní zprávy', 'icon' => 'envelope'],
                ]],
            ],
        ],
        'registrar' => [
            'label' => 'Registrář členů a KIS',
            'short_label' => 'Členové a KIS',
            'description' => 'Osoby, skupiny, účty, KIS importy, týmy a soupisky.',
            'icon' => 'person-vcard',
            'legacy_role' => 'admin',
            'sort' => 30,
            'groups' => [
                ['label' => 'Členové', 'icon' => 'people', 'items' => [
                    ['route' => 'person_lifecycle_admin.php','label' => 'Vyřízení osoby','description'
    => 'Přijetí, odchod, návrat a návazné kroky','icon' => 'person-check'],
                    ['route' => 'club_subjects_admin.php', 'label' => 'Subjekty a členství', 'description' => 'Právní členství, historie a exporty', 'icon' => 'people'],
                    ['route' => 'sprava_sportovcu.php', 'label' => 'Sportovci', 'description' => 'Kmenová evidence členů',

     'icon' => 'person-lines-fill'],
                    ['route' => 'sprava_skupin.php', 'label' => 'Skupiny', 'description' => 'Klubové skupiny',

     'icon' => 'diagram-2'],
                    ['route' => 'sprava_podskupin.php', 'label' => 'Podskupiny', 'description' => 'Zařazení sportovců',

     'icon' => 'diagram-3'],
                    ['route' => 'eshop_identity_admin.php', 'label' => 'Účty a osoby', 'description'
    => 'Rodiče, sportovci a propojení', 'icon' => 'person-badge'],
                    ['route' => 'identity_reviews_admin.php', 'label' => 'Ověření identity', 'description'
    => 'Nejasné a duplicitní osoby, ověřené zdrojové vazby', 'icon' => 'person-check'],
                    ['route' => 'paper_registrations_admin.php', 'label' => 'Papírové přihlášky a souhlasy',

     'description' => 'Záznam osobního podání a jeho doložení', 'icon' => 'file-earmark-text'],
                    ['route' => 'medical_clearance_admin.php','label' => 'Zdravotní prohlídky','description'
    => 'Ověření a platnost soukromých podkladů','icon' => 'clipboard-heart'],
                    ['route' => 'club_program_admissions_admin.php','label' => 'Osobní přijetí do programu',

    'description' => 'Přihláška, plátce a návazná účast','icon' => 'person-check'],
                    ['route' => 'program_first_visit_admin.php', 'label' => 'První návštěvy',
                        'description' => 'Pokyny pro nové členy a upřesnění prvních termínů', 'icon' => 'calendar-check'],
                    ['route' => 'registration_texts_admin.php', 'label' => 'Registrační texty a souhlasy',

     'description' => 'Koncepty, zveřejnění a historie verzí', 'icon' => 'file-earmark-text'],
                    ['route' => 'member_engagement_admin.php', 'label' => 'Úrovně zapojení', 'description'
    => 'Veřejnost, kroužky a závodní oddíl podle živých dat', 'icon' => 'layers'],
                ]],
                ['label' => 'KIS a soupisky', 'icon' => 'arrow-repeat', 'items' => [
                    ['route' => 'kis_sync_center.php', 'label' => 'KIS centrum', 'description' => 'Import a konflikty osob',

     'icon' => 'arrow-repeat'],
                    ['route' => 'kis_person_import_admin.php', 'label' => 'Osoby ze starého KIS', 'description'
    => 'Úplné osoby, kontakty a zdrojové vazby', 'icon' => 'person-lines-fill'],
                    ['route' => 'kis_account_activation_admin.php', 'label' => 'Aktivace účtů KIS',
                        'description' => 'Prověřené vazby a pozvánky rodičům', 'icon' => 'person-lock'],

                    ['route' => 'season_preparation_admin.php','label' => 'Příprava dalšího období',
                        'description' => 'Pokračující osoby, svěření trenérům a navazující lekce','icon'
    => 'calendar-range'],
                    ['route' => 'kis_roster_hierarchy_admin.php', 'label' => 'Skupiny a soupisky', 'description'
    => 'Hierarchie a časová platnost', 'icon' => 'diagram-3'],
                    ['route' => 'kis_roster_settings_admin.php', 'label' => 'Správa struktur soupisek',

     'description' => 'Nastavení trvalých skupin a soupisek', 'icon' => 'pencil-square'],
                    ['route' => 'kis_child_access_admin.php', 'label' => 'Přístupy sportovců', 'description'
    => 'Samostatné účty dětí', 'icon' => 'key'],
                    ['route' => 'roster_whatsapp_admin.php', 'label' => 'Skupiny WhatsApp',
                        'description' => 'Pozvánky pro sportovce a rodiče podle soupisek', 'icon' => 'whatsapp'],
                    ['route' => 'roster_messages_admin.php', 'label' => 'Komunikace se soupiskami', 'description'
    => 'Auditované zprávy členům a rodičům', 'icon' => 'envelope-paper'],
                ]],
                ['label' => 'Kontrola', 'icon' => 'clock-history', 'items' => [
                    ['route' => 'person_audit_admin.php', 'label' => 'Auditní osa osoby', 'description'
    => 'Historie změn jedné osoby', 'icon' => 'clock-history'],
                    ['route' => 'sync_evidence.php', 'label' => 'Synchronizace evidence', 'description'
    => 'Mapování staršího importu', 'icon' => 'diagram-3'],
                ]],
            ],
        ],
        'program_coordinator' => [
            'label' => 'Koordinátor programů a sportovišť',
            'short_label' => 'Programy',
            'description' => 'Kroužky, klubové akce, kapacity, velodrom a sportoviště.',
            'icon' => 'calendar-event',
            'legacy_role' => 'admin',
            'sort' => 40,
            'groups' => [
                ['label' => 'Kroužky', 'icon' => 'calendar-range', 'items' => [
                    ['route' => 'club_program_wizard_admin.php', 'label' => 'Vypsat kroužek', 'description'
    => 'Průvodce novou nabídkou', 'icon' => 'magic'],
                    ['route' => 'club_program_offers_admin.php', 'label' => 'Kroužky', 'description'
    => 'Založení, úpravy, kapacity a přihlášky', 'icon' => 'calendar2-check'],
                    ['route' => 'club_program_storefront_admin.php', 'label' => 'Veřejný rozcestník', 'description'
    => 'Texty, rozvrh a fotografie kroužků', 'icon' => 'images'],
                    ['route' => 'club_programs_admin.php', 'label' => 'Programy a podmínky', 'description'
    => 'Kanonické programy a dokumenty', 'icon' => 'calendar-range'],
                    ['route' => 'club_makeup_policies_admin.php', 'label' => 'Omluvy a náhrady', 'description'
    => 'Lhůty omluv a návaznost pololetí', 'icon' => 'arrow-repeat'],
                    ['route' => 'club_program_settings_admin.php', 'label' => 'Správa programů', 'description'
    => 'Opravy názvů a archivace', 'icon' => 'pencil-square'],
                ]],
                ['label' => 'Akce a sportoviště', 'icon' => 'building', 'items' => [
                    ['route' => 'bookable_services_admin.php', 'label' => 'Kurzy a rezervační okna', 'description'
    => 'Cena, kapacita, sloty a čekací listiny', 'icon' => 'calendar2-plus'],
                    ['route' => 'eshop_events_admin.php', 'label' => 'Klubové akce', 'description' => 'Termíny, přihlášky a čekací listiny',

     'icon' => 'calendar-event'],
                    ['route' => 'verejny_velodrom_admin.php', 'label' => 'Veřejný velodrom', 'description'
    => 'Veřejné hodiny a rezervace', 'icon' => 'bicycle'],
                    ['route' => 'sprava_sportovist.php', 'label' => 'Sportoviště', 'description' => 'Provozní nastavení sportovišť',

     'icon' => 'building-gear'],
                ]],
            ],
        ],
        'catalog_manager' => [
            'label' => 'Správce katalogu e-shopu',
            'short_label' => 'Katalog',
            'description' => 'Produkty, ceny, sklad, slevy a zveřejnění.',
            'icon' => 'boxes',
            'legacy_role' => 'admin',
            'sort' => 50,
            'groups' => [
                ['label' => 'Katalog', 'icon' => 'boxes', 'items' => [
                    ['route' => 'eshop_catalog_admin.php', 'label' => 'Hromadná správa', 'description'
    => 'Výjimečné hromadné opravy katalogu', 'icon' => 'boxes'],
                    ['route' => 'eshop_produkt_admin.php', 'label' => 'Produkty', 'description' => 'Přehled produktů a variant',

     'icon' => 'box-seam'],
                    ['route' => 'eshop_ceny_admin.php', 'label' => 'Ceny', 'description' => 'Ceny jednotlivých variant',

     'icon' => 'tags'],
                    ['route' => 'eshop_sklad_admin.php', 'label' => 'Sklad', 'description' => 'Skladové stavy a pohyby variant',

     'icon' => 'boxes'],
                    ['route' => 'eshop_inventory_admin.php','label' => 'Skladové doklady a inventura',

    'description' => 'Ověřený počátek, příjemky, blokace a inventura','icon' => 'boxes'],
                    ['route' => 'eshop_pokyny_admin.php', 'label' => 'Pokyny k produktům', 'description' => 'Uvítací texty pro kupující a členy', 'icon' => 'journal-text'],
                    ['route' => 'eshop_categories_admin.php', 'label' => 'Kategorie', 'description' => 'Hierarchie kategorií',

     'icon' => 'diagram-3'],
                    ['route' => 'eshop_attributes_admin.php', 'label' => 'Parametry', 'description' => 'Číselník parametrů produktů',

     'icon' => 'sliders'],
                ]],
                ['label' => 'Ceny a zveřejnění', 'icon' => 'tags', 'items' => [
                    ['route' => 'eshop_member_prices_admin.php', 'label' => 'Klubové ceny', 'description'
    => 'Členské ceny a pravidla', 'icon' => 'tags'],
                    ['route' => 'eshop_coupons_admin.php', 'label' => 'Kupóny', 'description' => 'Slevové kupóny',

     'icon' => 'ticket-perforated'],
                    ['route' => 'eshop_catalog_publication_admin.php', 'label' => 'Hromadné zveřejnění',

     'description' => 'Výjimečná publikace více nabídek', 'icon' => 'eye'],
                    ['route' => 'eshop_admin.php', 'label' => 'Jednorázový import Shoptet', 'description'
    => 'Jednorázový převod původního katalogu', 'icon' => 'cloud-arrow-down'],
                ]],
            ],
        ],
        'order_operator' => [
            'label' => 'Zákaznická péče a objednávky',
            'short_label' => 'Objednávky',
            'description' => 'Příprava, výdej, provozní storna a zákaznické zprávy.',
            'icon' => 'receipt',
            'legacy_role' => 'admin',
            'sort' => 60,
            'groups' => [
                ['label' => 'Objednávky', 'icon' => 'receipt', 'items' => [
                    ['route' => 'eshop_orders_admin.php', 'label' => 'Objednávky', 'description' => 'Příprava, výdej a provozní storna',

     'icon' => 'receipt'],
                    ['route' => 'eshop_assisted_sale_admin.php','label' => 'Prodej na místě','description'
    => 'Prodej členu nebo veřejnosti za platné ceny','icon' => 'cart'],
                    ['route' => 'eshop_fulfillment_admin.php','label' => 'Položkové výdeje','description'
    => 'Skutečné předání zboží a doručení','icon' => 'box-seam'],
                    ['route' => 'shop_returns_admin.php','label' => 'Vratky a výměny','description' => 'Převzetí, posouzení, výměna a finanční vyřešení',

    'icon' => 'arrow-return-left'],
                    ['route' => 'eshop_ppl_admin.php', 'label' => 'Doprava PPL', 'description' => 'Cena doručení a volba PPL Parcelbox',

     'icon' => 'box-seam'],
                    ['route' => 'eshop_packeta_admin.php', 'label' => 'Doručení Zásilkovnou', 'description'
    => 'Cena doručení a volba Z-BOXu', 'icon' => 'box-seam'],
                    ['route' => 'eshop_order_statuses_admin.php', 'label' => 'Stavy a e-maily', 'description'
    => 'Systémové stavy, zákaznická upřesnění a texty e-mailů', 'icon' => 'tags'],
                    ['route' => 'eshop_order_expiry_admin.php', 'label' => 'Expirace objednávek', 'description'
    => 'Potvrzené ukončení nezaplacených objednávek', 'icon' => 'hourglass-split'],
                ]],
                ['label' => 'Komunikace', 'icon' => 'envelope', 'items' => [
                    ['route' => 'shop_product_interests_admin.php', 'label' => 'Zájemci o produkty', 'description'
    => 'Kontakty z nedostupných termínů a variant', 'icon' => 'person-heart'],
                    ['route' => 'eshop_notifications_admin.php', 'label' => 'Fronta e-mailů', 'description'
    => 'Selhané a čekající zprávy', 'icon' => 'envelope-exclamation'],
                    ['route' => 'auth_mail_admin.php', 'label' => 'Ověření a obnova', 'description' => 'Bezpečná fronta přístupových odkazů',

     'icon' => 'shield-lock'],
                    ['route' => 'family_weekly_summaries_admin.php', 'label' => 'Rodinné souhrny', 'description'
    => 'Týdenní zákaznické souhrny', 'icon' => 'envelope-paper'],
                ]],
            ],
        ],
        'finance_manager' => [
            'label' => 'Hospodář a platby',
            'short_label' => 'Finance',
            'description' => 'Bankovní účet, párování, vratky, členské předpisy a firemní evidence.',
            'icon' => 'cash-coin',
            'legacy_role' => 'admin',
            'sort' => 70,
            'groups' => [
                ['label' => 'Platby', 'icon' => 'bank', 'items' => [
                    ['route' => 'bar/accounting.php', 'label' => 'Účetní podklady baru', 'description' => 'Kontrola a neměnný export podkladů', 'icon' => 'journal-text'],
                    ['route' => 'accounting_ledger_admin.php','label' => 'Peněžní evidence a pokladna',

    'description' => 'Skutečné pohyby, příděly a odsouhlasení zůstatků','icon' => 'journal-text'],
                    ['route' => 'accounting_settings_admin.php', 'label' => 'Fakturační údaje klubu',
                        'description' => 'Vystavovatel a výchozí doklady členství', 'icon' => 'building'],
                    ['route' => 'monthly_memberships_admin.php', 'label' => 'Členství v klubu',
                        'description' => 'Měsíční a roční tarify, disciplíny a doklady', 'icon' => 'people'],
                    ['route' => 'accounting_documents_admin.php','label' => 'Účetní doklady','description'
    => 'Vystavovatel, dokladové řady, náhled a vydání PDF','icon' => 'file-earmark-pdf'],
                    ['route' => 'accounting_adjustments_admin.php','label' => 'Opravy a částečné vratky',


                        'description' => 'Rozhodnutí, vrácené peníze a samostatné předání zboží','icon'
    => 'arrow-return-left'],
                    ['route' => 'accounting_exports_admin.php','label' => 'Účetní podklady','description'
    => 'Neměnné revize XLSX a PDF s přehledem úplnosti','icon' => 'file-earmark-spreadsheet'],
                    ['route' => 'club_expenses_admin.php','label' => 'Výdaje a zálohy','description'
    => 'Schválení výdajů, proplacení a vyúčtování akcí','icon' => 'receipt'],
                    ['route' => 'club_rewards_admin.php','label' => 'Výkazy a odměny','description' => 'Schválené nároky, doložené výplaty a opravné verze',

    'icon' => 'journal-check'],
                    ['route' => 'financial_decisions_admin.php','label' => 'Finanční rozhodnutí','description'
    => 'Doložená pravidla a otevřené úkoly hospodáře','icon' => 'clipboard-check'],
                    ['route' => 'eshop_payments_admin.php', 'label' => 'Platby a vratky', 'description'
    => 'Úkoly čekající na ověření v bance', 'icon' => 'cash-coin'],
                    ['route' => 'club_program_external_payments_admin.php', 'label' => 'Externí platby kroužků',
                        'description' => 'Potvrzení zaplacené účasti mimo KIS', 'icon' => 'check2-circle'],
                    ['route' => 'eshop_payment_methods_admin.php', 'label' => 'Způsoby platby', 'description'
    => 'QR převod nebo karta přes SumUp podle nabídky', 'icon' => 'credit-card-2-front'],
                    ['route' => 'eshop_fio_admin.php', 'label' => 'Fio párování', 'description' => 'Návrhy bankovních shod',

     'icon' => 'bank'],
                    ['route' => 'member_payer_receipts_admin.php', 'label' => 'Rodinné platby', 'description'
    => 'Ruční rozdělení bankovní platby mezi předpisy dětí', 'icon' => 'people'],
                    ['route' => 'eshop_bank_admin.php', 'label' => 'Bankovní účet e-shopu', 'description'
    => 'IBAN, BIC a splatnost', 'icon' => 'credit-card'],
                    ['route' => 'eshop_number_series_admin.php', 'label' => 'Číselné řady a účetní kategorie',


                        'description' => 'Variabilní symboly nových nákupů, mapování a historie', 'icon'
    => '123'],
                    ['route' => 'member_charges_admin.php', 'label' => 'Klubové platby', 'description'
    => 'Stav členských plateb', 'icon' => 'cash-stack'],
                    ['route' => 'member_fee_plans_admin.php', 'label' => 'Plány příspěvků', 'description'
    => 'Měsíční předpisy podle platných soupisek', 'icon' => 'calendar2-check'],
                    ['route' => 'member_fee_annual_admin.php', 'label' => 'Roční úhrady', 'description'
    => 'Jedna ověřená platba za dvanáct měsíčních předpisů', 'icon' => 'calendar2-range'],
                    ['route' => 'club_finance_receipt_admin.php', 'label' => 'Přijatá platba sportovce',

     'description' => 'Ověřená bankovní platba a rozpis na závazky', 'icon' => 'cash-stack'],
                    ['route' => 'club_finance_admin.php', 'label' => 'Finanční pravidla', 'description'
    => 'Lhůta a limity pro nové přihlášky', 'icon' => 'sliders'],
                    ['route' => 'member_charge_reminders_admin.php', 'label' => 'Připomínky plateb', 'description'
    => 'Auditovaná fronta upomínek', 'icon' => 'bell'],
                ]],
                ['label' => 'Kredity a provoz', 'icon' => 'wallet2', 'items' => [
                    ['route' => 'prehled_kreditu.php', 'label' => 'Kredity', 'description' => 'Kredity sportovců',

     'icon' => 'wallet2'],
                    ['route' => 'sprava_sportovec_obdobi.php', 'label' => 'Kreditní období', 'description'
    => 'Platnost kreditních období', 'icon' => 'calendar2-range'],
                    ['route' => 'hromadne_odmeny.php', 'label' => 'Sazby za trénink', 'description' => 'Hromadné nastavení peněžních sazeb',

     'icon' => 'star'],
                    ['route' => 'uctenky/seznam.php', 'label' => 'Účtenky', 'description' => 'Doklady a výdaje',

     'icon' => 'receipt-cutoff'],
                    ['route' => 'vozidla/seznam.php', 'label' => 'Vozidla a jízdy', 'description' => 'Vozidla, jízdy a servis',

     'icon' => 'car-front'],
                    ['route' => 'udalosti/seznam.php', 'label' => 'Provozní události', 'description'
    => 'Události a vyúčtování', 'icon' => 'calendar-event'],
                ]],
            ],
        ],
        'tv_operator' => [
            'label' => 'Obsluha TV',
            'short_label' => 'TV programy',
            'description' => 'Obrázky, texty, programy a zveřejnění vysílání na televizích.',
            'icon' => 'tv',
            'legacy_role' => 'trener',
            'sort' => 75,
            'groups' => [
                ['label' => 'TV vysílání', 'icon' => 'tv', 'items' => [
                    ['route' => 'tv_programs_admin.php', 'label' => 'TV programy',
                        'description' => 'Programy, editor snímků a zveřejnění', 'icon' => 'collection-play'],
                ]],
            ],
        ],
        'bar_operator' => [
            'label' => 'Obsluha baru',
            'short_label' => 'Bar',
            'description' => 'Pokladna, vlastní kasa a nabídka stánku.',
            'icon' => 'cup-straw',
            'legacy_role' => 'trener',
            'sort' => 76,
            'groups' => [
                ['label' => 'Bar', 'icon' => 'cup-straw', 'items' => [
                    ['route' => 'bar/checkout.php', 'label' => 'Pokladna', 'description' => 'Prodej a potvrzení objednávky', 'icon' => 'cart-check'],
                    ['route' => 'bar/cashbox.php', 'label' => 'Moje kasa', 'description' => 'Hotovost a uzávěrka vlastní kasy', 'icon' => 'cash-stack'],
                    ['route' => 'bar/consumption.php', 'label' => 'Vlastní spotřeba', 'description' => 'Odběr s výslovně přiděleným oprávněním', 'icon' => 'cup-hot'],
                    ['route' => 'bar/index.php', 'label' => 'Nabídka stánku', 'description' => 'Produkty, ceny a zásoba stánku', 'icon' => 'cup-straw'],
                ]],
            ],
        ],
        'bar_admin' => [
            'label' => 'Administrátor baru',
            'short_label' => 'Správa baru',
            'description' => 'Katalog a skladové údaje baru.',
            'icon' => 'shop',
            'legacy_role' => 'trener',
            'sort' => 77,
            'groups' => [
                ['label' => 'Správa baru', 'icon' => 'shop', 'items' => [
                    ['route' => 'bar/invoices.php', 'label' => 'Faktury baru', 'description' => 'Kontrola PDF a příjem zboží', 'icon' => 'file-earmark-pdf'],
                    ['route' => 'bar/operations.php', 'label' => 'Vypořádání kas', 'description' => 'Kontrola a nouzová uzávěrka opuštěné kasy', 'icon' => 'clipboard-check'],
                    ['route' => 'bar/offers.php', 'label' => 'Nabídky baru', 'description' => 'Pracovní návrhy a zveřejněná obrazovka', 'icon' => 'display'],
                    ['route' => 'bar/catalog.php', 'label' => 'Katalog baru', 'description' => 'Produkty, ceny a obě skladová místa', 'icon' => 'boxes'],
                    ['route' => 'bar/categories.php', 'label' => 'Kategorie baru', 'description' => 'Členění a pořadí nabídky', 'icon' => 'tags'],
                    ['route' => 'bar/stock.php', 'label' => 'Sklad baru', 'description' => 'Příjem, přesun a inventura', 'icon' => 'box-seam'],
                    ['route' => 'bar/settings.php', 'label' => 'Nastavení baru', 'description' => 'Záloha za vratný kelímek', 'icon' => 'gear'],
                ]],
            ],
        ],
        'system_admin' => [
            'label' => 'Správce systému',
            'short_label' => 'Systém',
            'description' => 'Pracovní účty, pozice, bezpečnost, diagnostika a systémový audit.',
            'icon' => 'shield-lock',
            'legacy_role' => 'admin',
            'sort' => 80,
            'groups' => [
                ['label' => 'Účty a přístupy', 'icon' => 'person-gear', 'items' => [
                    ['route' => 'sprava_pracovnich_pozic.php', 'label' => 'Lidé a přístupy', 'description'
      => 'Přehled rolí pro sport, e-shop a bar; úprava přístupů', 'icon' => 'person-workspace'],
                    ['route' => 'bar/permissions.php', 'label' => 'Vlastní spotřeba baru',
                        'description' => 'Přidělení a odebrání zvláštního oprávnění', 'icon' => 'key'],
                    ['route' => 'sprava_treneru.php', 'label' => 'Pracovní účty', 'description' => 'Účty, hesla a aktivace',

     'icon' => 'person-gear'],
                    ['route' => 'kis_manual_access_admin.php', 'label' => 'Ruční přístup do KIS',
                        'description' => 'Aktivace účtu a dočasné heslo bez e-mailu', 'icon' => 'person-lock'],
                    ['route' => 'nastaveni_opravneni.php', 'label' => 'Legacy oprávnění', 'description'
    => 'Dočasný kompatibilní práh starých obrazovek', 'icon' => 'sliders'],
                ]],
                ['label' => 'Bezpečnost a diagnostika', 'icon' => 'shield-check', 'items' => [
                    ['route' => 'auditlog/seznam.php', 'label' => 'Systémový audit', 'description' => 'Auditní události aplikace',

     'icon' => 'journal-text'],
                    ['route' => 'diagnostika_site_admin.php', 'label' => 'Diagnostika', 'description'
    => 'Bezpečný technický stav aplikace', 'icon' => 'activity'],
                    ['route' => 'provozni_prehled_admin.php', 'label' => 'Kontrolní přehled', 'description'
    => 'Read-only souhrn provozních výjimek', 'icon' => 'speedometer2'],
                    ['route' => 'uat_readiness_admin.php', 'label' => 'Připravenost UAT', 'description'
    => 'Read-only brána produkčního uživatelského testu', 'icon' => 'clipboard2-check'],
                    ['route' => 'club_cutover_admin.php','label' => 'Příprava přechodu','description'
    => 'Zdroje, odpovědnosti, kontrolní snímky a podmínky přechodu','icon' => 'signpost-split'],
                    ['route' => 'club_communication_admin.php','label' => 'Stav komunikace','description'
    => 'Fronty zpráv a meze ověření doručení','icon' => 'envelope-paper'],
                    ['route' => 'testovaci_scenare.php', 'label' => 'Lokální testovací scénáře', 'description'
    => 'Pouze localhost', 'icon' => 'check2-square', 'local_only' => true],
                ]],
            ],
        ],
    ];
}

/** @return list<string> */
function staffPositionCodes(): array
{
    $definitions = staffPositionDefinitions();
    uasort($definitions, static fn (array $a, array $b): int => (int)$a['sort'] <=> (int)$b['sort']);
    return array_keys($definitions);
}

/**
 * Běžná navigace ukazuje jen činnosti, které člověk vykonává opakovaně.
 * Ostatní vlastněné trasy zůstávají dostupné jako pokročilé nástroje na
 * pracovním rozcestníku, takže zjednodušení nemění oprávnění ani data.
 *
 * @return array<string,list<string>>
 */
function staffPositionPrimaryRoutes(): array
{
    return [
        'coach' => ['club_calendar.php','formular.php','planovac.php'],
        'sports_lead' => ['sprava_vsech_treninku.php','sprava_zavodu.php','prehled_vsech_vykazu.php'],


        'registrar' => [
            'sprava_sportovcu.php', 'kis_roster_hierarchy_admin.php', 'roster_whatsapp_admin.php',
            'eshop_identity_admin.php', 'registration_texts_admin.php',
        ],
        'program_coordinator' => ['club_program_offers_admin.php','eshop_events_admin.php','verejny_velodrom_admin.php'],


        'catalog_manager' => ['eshop_produkt_admin.php','eshop_ceny_admin.php','eshop_sklad_admin.php'],


        'order_operator' => ['eshop_orders_admin.php'],
        'finance_manager' => ['eshop_payments_admin.php','member_charges_admin.php','member_fee_plans_admin.php'],


        'tv_operator' => ['tv_programs_admin.php'],
        'bar_operator' => ['bar/checkout.php', 'bar/cashbox.php', 'bar/consumption.php'],
        'bar_admin' => ['bar/catalog.php', 'bar/stock.php', 'bar/invoices.php'],
        'system_admin' => ['sprava_pracovnich_pozic.php','sprava_treneru.php','kis_manual_access_admin.php'],
    ];
}

/** @return array<string,string> route => position */
function staffRouteOwners(): array
{
    static $owners;
    if (is_array($owners)) {
        return $owners;
    }

    $owners = [];
    foreach (staffPositionDefinitions() as $position => $definition) {
        foreach ($definition['groups'] as $group) {
            foreach ($group['items'] as $item) {
                $route = (string)$item['route'];
                if (isset($owners[$route]) && $owners[$route] !== $position) {
                    throw new LogicException('Administracni trasa ma vice vlastniku: ' . $route);
                }
                $owners[$route] = $position;
            }
        }
    }

    $additional = [
        'bar_operator' => ['bar/image.php', 'bar/receipt.php', 'bar/request-status.php'],
        'bar_admin' => ['bar/invoice-file.php', 'bar/menu-pdf.php'],
        'coach' => [
            'coach_library.php','ajax_denny_rozvrh.php','ajax_dostupnost_sportovist.php','ajax_nova_oznameni.php',
            'ajax_podskupiny.php','ajax_roster_target_selector.php','ajax_sportovci.php','ajax_treninky.php',

    'ajax_update_plan.php',
            'ajax_update_poznamka.php','duplikovat_trenink.php','edit_trenink.php',
            'individualni_lekce_form.php','nacti_podskupiny.php','nacti_skupiny.php',
            'planovany_trenink_form.php','training_rsvps_admin.php','coach_attendance.php',
            'rezervovat_sportoviste.php','smazat_trenink.php',
            'sportovec_detail.php','ulozit_trenink.php','ulozit_zatezovy_test.php',
            'medical_clearance_status.php','sports_activity_export.php',
            'zatezove_testy/ulozit_zatezovy_test.php','zatezove_testy/zatezovy_test_form.php',
        ],
        'sports_lead' => [
            'generuj_story.php','nastaveni_story.php','google_sheets_linky.php',
            'prehled_podskupin.php','prehled_popisu.php','prehled_skupina.php','prehled_skupin.php','list.php',


            'prehled_skupiny.php','prehled_stories.php','prehled_trenera.php','prehled_treninku_skupiny_kalendar.php',


            'ajax_global_search.php','download_import.php','edit_zavod.php','edit_zavod_form.php',
            'export.php','export_csv.php','export_draha.php','export_seznam.php','export_uci.php','export_xls.php',


            'formular_zavod.php','import_vysledku_zavodu.php','announcement_board_admin.php','oznameni.php','prehled_zavodu.php',
            'search_sportovci.php','sprava_treninku.php','tydenni_report.php','weekly_report_file.php',

    'ulozit_zavod.php',
            'update_trenink.php','update_zavod.php','verejny_prehled.php','vypis_vsech_vykazu.php',
            'zavod_detail.php','zavod_vysledky.php',
        ],
        'registrar' => [
            'kis_rosters_admin.php','kis_current_rosters_admin.php','kis_legacy_rosters_admin.php','kis_rollover_a06_admin.php',

    'kis_transition_admin.php','athlete_sensitive_admin.php','hromadne_podskupiny.php','kis_training_a07_admin.php',

    'kis_review_admin.php',
            'sportovci_hromadne.php','sportovec_karta.php','paper_registration_file.php',
            'medical_clearance_file.php',
        ],
        'program_coordinator' => [
            'club_event_participants_export.php',
        ],
        'catalog_manager' => ['eshop_produkt_novy_admin.php','eshop_produkt_stahnout_admin.php','eshop_varianta_admin.php'],


        'order_operator' => ['shop_stock_document.php', 'mail_admin.php'],
        'finance_manager' => [
            'accounting_export_download.php','accounting_document_download.php',
            'financial_decision_file.php',
            'jizdy/formular.php','jizdy/seznam.php','jizdy/smazat.php','jizdy/uloz.php',
            'servis/formular.php','servis/seznam.php','servis/smazat.php','servis/uloz.php',
            'uctenky/formular.php','uctenky/smazat.php','uctenky/uloz.php',
            'udalosti/formular.php','udalosti/smazat.php','udalosti/uloz.php','udalosti/uzavrit.php','udalosti/vyuctovat.php',


            'vozidla/formular.php','vozidla/smazat.php','vozidla/uloz.php',
        ],
        'system_admin' => [
            'admin_dashboard.php','registrace.php',
        ],
    ];
    foreach ($additional as $position => $routes) {
        foreach ($routes as $route) {
            if (isset($owners[$route]) && $owners[$route] !== $position) {
                throw new LogicException('Administracni trasa ma vice vlastniku: ' . $route);
            }
            $owners[$route] = $position;
        }
    }
    ksort($owners);
    return $owners;
}

/** @return list<string> */
function staffSharedRoutes(): array
{
    return [
        'index.php','login.php','logout.php','pracovni_pozice.php','prepnout_pracovni_pozici.php',
        'private_download.php','push_subscribe.php','program_skupiny.php',
        'staff_notifications.php',
    ];
}

/**
 * Podpurne editory mohou obsluhovat vice pracovnich agend, aniz by se jejich
 * rozcestniky nebo hlavni vlastnictvi trasy sloucily.
 *
 * @return array<string,list<string>> route => dalsi povolene aktivni pozice
 */
function staffRouteDelegates(): array
{
    return [
        'bar/index.php' => ['bar_admin'],
        'bar/invoices.php' => ['finance_manager'],
        'bar/invoice-file.php' => ['finance_manager'],
        'bar/accounting.php' => ['bar_admin'],
        'bar/image.php' => ['bar_admin'],
        'bar/request-status.php' => ['bar_admin', 'finance_manager'],
        'bar/checkout.php' => ['bar_admin'],
        'bar/cashbox.php' => ['bar_admin'],
        'bar/consumption.php' => ['bar_admin'],
        'bar/receipt.php' => ['bar_admin'],
        'season_preparation_admin.php' => ['sports_lead'],
        'club_communication_admin.php' => ['registrar','order_operator'],
        'announcement_board_admin.php' => ['coach','registrar','system_admin'],
        'mail_admin.php' => ['registrar','system_admin'],
        'club_rewards_admin.php' => ['coach','sports_lead'],
        'medical_clearance_status.php' => ['sports_lead','registrar'],
        'medical_activity_admin.php' => ['sports_lead','registrar'],
        'training_closure_admin.php' => ['sports_lead'],
        'coach_attendance.php' => ['sports_lead'],
        'training_rsvps_admin.php' => ['sports_lead'],
        'formular.php' => ['sports_lead'],
        'ulozit_trenink.php' => ['sports_lead'],
        'zatezovy_test_form.php' => ['sports_lead'],
        'ulozit_zatezovy_test.php' => ['sports_lead'],
        'zatezove_testy/zatezovy_test_form.php' => ['sports_lead'],
        'zatezove_testy/ulozit_zatezovy_test.php' => ['sports_lead'],
        'ajax_dostupnost_sportovist.php' => ['sports_lead','program_coordinator'],
        'ajax_denny_rozvrh.php' => ['program_coordinator'],
        'ajax_update_plan.php' => ['sports_lead'],
        'planovac.php' => ['sports_lead'],
        'planovany_trenink_form.php' => ['sports_lead'],
        'sports_activity_admin.php' => ['sports_lead'],
        'sports_activity_export.php' => ['sports_lead'],
        'eshop_inventory_admin.php' => ['finance_manager'],
        'shop_returns_admin.php' => ['catalog_manager','finance_manager'],
        'shop_stock_document.php' => ['catalog_manager','finance_manager'],
        'ajax_sportovci.php' => ['finance_manager','sports_lead'],
        'nacti_podskupiny.php' => ['sports_lead'],
        'provozni_prehled_admin.php' => ['registrar','order_operator','finance_manager','sports_lead'],


        'ajax_roster_target_selector.php' => ['sports_lead', 'program_coordinator', 'finance_manager'],


        'edit_trenink.php' => ['sports_lead'],
        'update_trenink.php' => ['coach'],
        'smazat_trenink.php' => ['sports_lead'],
        'sportovec_detail.php' => ['sports_lead'],
        'kalendar_sportovist.php' => ['program_coordinator'],
        'rezervovat_sportoviste.php' => ['program_coordinator'],
        'club_calendar.php' => ['sports_lead','program_coordinator','finance_manager'],
        'club_event_work_admin.php' => ['sports_lead','finance_manager'],
        'individualni_lekce_sprava.php' => ['program_coordinator'],
        'individualni_lekce_form.php' => ['program_coordinator'],
    ];
}

/** @return list<string> */
function staffRouteAllowedPositions(string $route): array
{
    $route = staffNormalizeRoute($route);
    $owner = staffRouteOwner($route);
    if ($owner === null) {
        return [];
    }
    return array_values(array_unique(array_merge([$owner], staffRouteDelegates()[$route] ?? [])));
}

/** @return list<array<string,mixed>> */
function staffPositionMenuGroups(string $position, bool $isLocal): array
{
    $definition = staffPositionDefinitions()[$position] ?? null;
    if (!is_array($definition)) {
        return [];
    }
    $groups = [];
    foreach ($definition['groups'] as $group) {
        $items = array_values(array_filter(
            $group['items'],
            static fn (array $item): bool => ($isLocal || empty($item['local_only']))
                && (!isset($_SESSION['trener_id']) || staffIsSuperadmin()
                    || !in_array($item['route'], ['nastaveni_opravneni.php', 'bar/permissions.php'], true))
        ));
        if ($items === []) {
            continue;
        }
        $group['items'] = $items;
        $groups[] = $group;
    }
    // A delegated screen must be reachable by its actual operator without
    // changing the canonical owner or exposing unrelated actions from that role.
    $workflowRoutes = [
        'coach' => ['club_rewards_admin.php','announcement_board_admin.php'],
        'registrar' => ['announcement_board_admin.php'],
        'system_admin' => ['announcement_board_admin.php'],
        'sports_lead' => ['planovac.php', 'training_closure_admin.php', 'sports_activity_admin.php', 'club_rewards_admin.php',

     'zatezovy_test_form.php'],
        'catalog_manager' => ['shop_returns_admin.php'],
        'finance_manager' => ['eshop_inventory_admin.php', 'shop_returns_admin.php', 'bar/invoices.php'],
        'bar_admin' => ['bar/checkout.php', 'bar/cashbox.php', 'bar/consumption.php', 'bar/accounting.php'],
    ][$position] ?? [];
    $workflowItems = [];
    foreach (staffPositionDefinitions() as $ownerDefinition) {
        foreach ($ownerDefinition['groups'] as $ownerGroup) {
            foreach ($ownerGroup['items'] as $item) {
                if (in_array($item['route'], $workflowRoutes, true)
                    && in_array($position, staffRouteAllowedPositions($item['route']), true)
                    && ($isLocal || empty($item['local_only']))) {
                    $workflowItems[] = $item;
                }
            }
        }
    }
    if ($workflowItems !== []) {
        $groups[] = ['label' => 'Navazující agenda', 'icon' => 'arrow-left-right', 'items' => $workflowItems];
    }
    if (in_array($position, ['registrar','order_operator','finance_manager','sports_lead'], true)) {
        $groups[] = ['label' => 'K dořešení','icon' => 'clipboard-check','items' => [
            ['route' => 'provozni_prehled_admin.php','label' => 'Případy a odpovědnosti','description'
    => 'Další kroky, termíny kontroly a historie předání','icon' => 'clipboard-check'],
        ]];
    }
    return $groups;
}

/** @return list<array<string,mixed>> */
function staffPositionPrimaryMenuGroups(string $position, bool $isLocal): array
{
    $primary = array_fill_keys(staffPositionPrimaryRoutes()[$position] ?? [], true);
    $groups = [];
    foreach (staffPositionMenuGroups($position, $isLocal) as $group) {
        $items = array_values(array_filter($group['items'], static fn (array$item): bool => isset($primary[(string)$item['route']])));
        if ($items === []) {
            continue;
        }$group['items'] = $items;
        $groups[] = $group;
    }
    return$groups;
}

/** @return list<array<string,mixed>> */
function staffPositionAdvancedMenuGroups(string $position, bool $isLocal): array
{
    $primary = array_fill_keys(staffPositionPrimaryRoutes()[$position] ?? [], true);
    $groups = [];
    foreach (staffPositionMenuGroups($position, $isLocal) as $group) {
        $items = array_values(array_filter($group['items'], static fn (array$item): bool => !isset($primary[(string)$item['route']])));
        if ($items === []) {
            continue;
        }$group['items'] = $items;
        $groups[] = $group;
    }
    return$groups;
}

function staffNormalizeRoute(string $route): string
{
    $route = str_replace('\\', '/', trim($route));
    return ltrim((string)preg_replace('~/+~', '/', $route), '/');
}

function staffCurrentRoute(string $appRoot): ?string
{
    $script = (string)($_SERVER['SCRIPT_FILENAME'] ?? '');
    if ($script === '') {
        return null;
    }
    $root = realpath($appRoot);
    $resolved = realpath($script);
    if ($root === false || $resolved === false) {
        return null;
    }
    $root = rtrim(str_replace('\\', '/', $root), '/');
    $resolved = str_replace('\\', '/', $resolved);
    if ($resolved !== $root && !str_starts_with($resolved, $root . '/')) {
        return null;
    }
    return staffNormalizeRoute(substr($resolved, strlen($root)));
}

function staffRouteOwner(string $route): ?string
{
    return staffRouteOwners()[staffNormalizeRoute($route)] ?? null;
}

/** @return list<string> */
function staffLegacyPositions(string $role): array
{
    return match ($role) {
        'admin' => array_values(array_diff(staffPositionCodes(), ['system_admin'])),
        'hlavni' => ['coach','sports_lead','registrar','program_coordinator'],
        default => ['coach'],
    };
}

function staffIsSuperadmin(): bool
{
    return !empty($_SESSION['staff_is_superadmin']);
}

/** @return list<string> */
function staffAssignedPositions(): array
{
    $valid = array_fill_keys(staffPositionCodes(), true);
    if (!array_key_exists('staff_positions', $_SESSION)) {
        return staffLegacyPositions((string)($_SESSION['role'] ?? 'trener'));
    }
    $positions = array_values(array_unique(array_filter(
        array_map('strval', (array)($_SESSION['staff_positions'] ?? [])),
        static fn (string $code): bool => isset($valid[$code])
    )));
    return $positions;
}

/** @return list<string> */
function staffAvailablePositions(): array
{
    $allowed = staffIsSuperadmin() ? staffPositionCodes() : staffAssignedPositions();
    $order = array_flip(staffPositionCodes());
    usort($allowed, static fn (string $a, string $b): int => ($order[$a] ?? 999) <=> ($order[$b] ?? 999));
    return $allowed;
}

function staffCanUsePosition(string $position): bool
{
    return in_array($position, staffAvailablePositions(), true);
}

function staffActivePosition(): string
{
    $active = (string)($_SESSION['staff_active_position'] ?? '');
    if ($active !== '' && staffCanUsePosition($active)) {
        return $active;
    }
    return staffAvailablePositions()[0] ?? '';
}

function staffEffectiveLegacyRole(string $fallbackRole): string
{
    if (!isset($_SESSION['trener_id'])) {
        return $fallbackRole;
    }
    // Pred prvnim DB refresh requestu jeste pracovni snapshot neexistuje.
    // Stary guard smi docasne pouzit DB roli; centralni route guard se spusti
    // hned po refreshi a pred jakoukoli mutaci stranky.
    if (!isset($_SESSION['staff_active_position'])) {
        return $fallbackRole;
    }
    $definition = staffPositionDefinitions()[staffActivePosition()] ?? null;
    return is_array($definition) ? (string)$definition['legacy_role'] : 'trener';
}

function staffActivePositionIs(string $position): bool
{
    return isset($_SESSION['trener_id']) && hash_equals($position, staffActivePosition());
}

function staffRequireActivePosition(string $position): void
{
    if (!isset($_SESSION['trener_id'])) {
        header('Location: login.php');
        exit;
    }
    if (!staffActivePositionIs($position)) {
        http_response_code(403);
        exit('Tato operace nepatří do aktivní pracovní pozice.');
    }
}

function staffWorkspaceTablesAvailable(PDO $pdo): bool
{
    try {
        $driver = (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'mysql') {
            $statement = $pdo->query(('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN '
    .
    '(\'staff_positions\',\'staff_user_positions\',\'staff_superadmins\')'));
            return (int)$statement->fetchColumn() === 3;
        }
        $statement = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name IN ('staff_positions','staff_user_positions','staff_superadmins')");
        return (int)$statement->fetchColumn() === 3;
    } catch (Throwable) {
        return false;
    }
}

function staffWorkspaceRefreshSession(PDO $pdo, int $trainerId): void
{
    $legacyRole = (string)($_SESSION['role'] ?? 'trener');
    $positions = [];
    $default = '';
    $superadmin = false;

    $tablesAvailable = staffWorkspaceTablesAvailable($pdo);
    if ($tablesAvailable) {
        $statement = $pdo->prepare(
            'SELECT position_code,is_default FROM staff_user_positions WHERE trainer_id=? '
            . 'ORDER BY is_default DESC, position_code'
        );
        $statement->execute([$trainerId]);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $code = (string)$row['position_code'];
            if (!array_key_exists($code, staffPositionDefinitions())) {
                continue;
            }
            $positions[] = $code;
            if ((int)$row['is_default'] === 1 && $default === '') {
                $default = $code;
            }
        }
        $super = $pdo->prepare('SELECT 1 FROM staff_superadmins WHERE trainer_id=? LIMIT 1');
        $super->execute([$trainerId]);
        $superadmin = (bool)$super->fetchColumn();
    }

    if (!$tablesAvailable) {
        $positions = staffLegacyPositions($legacyRole);
    }
    if ($default === '' || !in_array($default, $positions, true)) {
        $default = $positions[0] ?? '';
    }

    $_SESSION['staff_positions'] = array_values(array_unique($positions));
    $_SESSION['staff_is_superadmin'] = $superadmin;
    $active = (string)($_SESSION['staff_active_position'] ?? '');
    $available = $superadmin ? staffPositionCodes() : $_SESSION['staff_positions'];
    if ($active === '' || !in_array($active, $available, true)) {
        $_SESSION['staff_active_position'] = in_array($default, $available, true) ? $default : ($available[0] ?? '');
    }
}

function staffSwitchPosition(PDO $pdo, int $trainerId, string $target, string $reason = ''): void
{
    if (!array_key_exists($target, staffPositionDefinitions()) || !staffCanUsePosition($target)) {
        throw new InvalidArgumentException('Požadovaná pracovní pozice není dostupná.');
    }
    $from = staffActivePosition();
    if ($from === $target) {
        return;
    }
    if (staffWorkspaceTablesAvailable($pdo)) {
        $statement = $pdo->prepare(
            'INSERT INTO staff_position_switch_events '
            . '(trainer_id,from_position_code,to_position_code,used_superadmin,reason,ip_address,user_agent) '
            . 'VALUES (?,?,?,?,?,?,?)'
        );
        $statement->execute([
            $trainerId,
            $from,
            $target,
            staffIsSuperadmin() && !in_array($target, staffAssignedPositions(), true) ? 1 : 0,
            mb_substr(trim($reason) !== '' ? trim($reason) : 'Přepnutí pracovního kontextu', 0, 1000, 'UTF-8'),


            mb_substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45, 'UTF-8'),
            mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500, 'UTF-8'),
        ]);
    }
    $_SESSION['staff_active_position'] = $target;
}

function staffLibraryAvailable(): bool
{
    return kbEnabled() && in_array('coach', staffAssignedPositions(), true);
}

/** @return list<string> */
function staffContinuationPositions(string $route): array
{
    if ($route === 'coach_library.php' && !staffLibraryAvailable()) {
        return [];
    }
    if (in_array($route, ['nastaveni_opravneni.php', 'bar/permissions.php'], true) && !staffIsSuperadmin()) {
        return [];
    }
    return array_values(array_intersect(staffRouteAllowedPositions($route), staffAvailablePositions()));
}

// Keep the original GET on the server. Separate, bounded entries allow multiple tabs.
function staffRememberContinuation(string $route): ?string
{
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || strlen($query) > 8192
        || preg_match('/[\x00-\x20\x7f#]/', $query)) {
        return null;
    }
    $key = bin2hex(random_bytes(16));
    $entries = array_slice($_SESSION['staff_returns'] ?? [], -15, null, true);
    $entries[$key] = [
        'trainer' => (int)$_SESSION['trener_id'], 'expires' => time() + 1800,
        'route' => $route, 'query' => $query,
    ];
    $_SESSION['staff_returns'] = $entries;
    return $key;
}

function staffConsumeContinuation(string $key, string $position): string
{
    $entry = $_SESSION['staff_returns'][$key] ?? null;
    unset($_SESSION['staff_returns'][$key]);
    if (!$entry || $entry['trainer'] !== (int)$_SESSION['trener_id'] || $entry['expires'] <= time()
        || !isset(staffRouteOwners()[$entry['route']])
        || !in_array($position, staffContinuationPositions($entry['route']), true)) {
        throw new InvalidArgumentException('Pokračování už není dostupné. Otevřete původní odkaz znovu.');
    }
    return $entry['route'] . ($entry['query'] !== '' ? '?' . $entry['query'] : '');
}

function staffEnforceCurrentRoute(string $appRoot): void
{
    if (PHP_SAPI === 'cli' || !isset($_SESSION['trener_id'])) {
        return;
    }
    $route = staffCurrentRoute($appRoot);
    if ($route === null || in_array($route, staffSharedRoutes(), true)) {
        return;
    }
    $owner = staffRouteOwner($route);
    if ($owner === null || in_array(staffActivePosition(), staffRouteAllowedPositions($route), true)) {
        return;
    }

    http_response_code(403);
    header('Cache-Control: no-store, private');
    $definition = staffPositionDefinitions()[$owner];
    if (str_starts_with(basename($route), 'ajax_') || str_ends_with($route, '_admin.php') && str_contains((string)($_SERVER['HTTP_ACCEPT']
    ?? ''), 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Tato operace patří do jiné pracovní pozice.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Content-Type: text/html; charset=utf-8');
    require_once __DIR__ . '/ui_shell.php';
    $positions = staffContinuationPositions($route);
    $key = $positions ? staffRememberContinuation($route) : null;
    $base = publicShellH(appUiUrl(''));
    $definitions = staffPositionDefinitions();
    ?>
    <!doctype html>
    <html lang="cs">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Pracovní pozice · KIS</title>
        <?php appUiAssets(); ?>
    </head>
    <body class="bg-body-tertiary">
    <main class="container py-4 py-md-5">
        <div class="row justify-content-center"><section class="col-md-9 col-lg-7">
            <div class="card border-0 shadow-sm p-4">
                <h1 class="h4">Tato stránka patří do jiné pracovní pozice</h1>
                <p>Vlastník agendy: <strong><?= htmlspecialchars($definition['label'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                <?php if ($key !== null): ?>
                    <form method="post" action="<?= $base ?>prepnout_pracovni_pozici.php" class="d-grid gap-2 mb-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="continuation" value="<?= $key ?>">
                        <?php foreach ($positions as $code): ?>
                            <button type="submit" class="btn btn-primary" name="position" value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>">
                                Přepnout na pozici <?= htmlspecialchars($definitions[$code]['label'], ENT_QUOTES, 'UTF-8') ?> a pokračovat
                            </button>
                        <?php endforeach; ?>
                    </form>
                <?php elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'): ?>
                    <p>Změny se neuložily. Otevřete formulář ve správné pozici a odešlete ho znovu.</p>
                <?php endif; ?>
                <a href="<?= $base ?>pracovni_pozice.php">Zpět na aktivní rozcestník</a>
            </div>
        </section></div>
    </main>
    </body></html>
    <?php
    exit;
}
