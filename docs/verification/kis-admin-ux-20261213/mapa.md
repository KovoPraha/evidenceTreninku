# Kam přesunout dnešní volby

[Hlavní doporučení](../../KIS_ADMIN_UX_2026-12-13.md) · KIS-ADMIN-UX-01 · KONCEPT · 13. 12. 2026

Každá dnešní položka má v tabulce svou cestu. Pro každou pozici zůstanou v nabídce pouze tučně uvedené vstupy. Zbytek se nabídne na popsaném místě podle stavu a oprávnění. Poslední sloupec je pracovní slovník pro úpravy, není to další seznam odkazů pro uživatele. H znamená dnešní hlavní nabídku, D další nástroje.

První tabulka u každé pozice navrhuje horní záložky. První je výchozí. Lomítko odděluje záložky. Kde se pracuje na jediné věci, otevírá se přímo. Pro konkrétního člena, nabídku či objednávku použít detail místo dalšího patra záložek. Viditelnost závisí na oprávnění. Překročení hranice pozice řeší [kontrola návazností](pozice.md).

## Trenér

**Tréninky · Sportovci a soupisky · Akce a rezervace · Moje výkazy**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Tréninky | Plán / Zapsat trénink / Docházka / Historie |
| Sportovci a soupisky | Moji sportovci / Svěřené soupisky / Historie tréninků |
| Akce a rezervace | Klubové akce / Sportoviště / Individuální lekce |
| Moje výkazy | Přehled / Zapsat činnost / Odměny |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Moje práce | [Kalendář klubových akcí](../../../club_calendar.php) | Akce a rezervace | vybrat akci nebo přepnout na rezervace | Kalendář klubových akcí |
| H | Moje práce | [Zadat trénink](../../../formular.php) | Tréninky | u termínu, bez termínu volba Zapsat jiný trénink | Zapsat trénink a účast |
| H | Moje práce | [Plánovač](../../../planovac.php) | Tréninky | plán s dnešními termíny | Plán tréninků |
| D | Moje práce | [Moje tréninky](../../../moje_treninky.php) | Tréninky | filtr mých zapsaných tréninků | Moje tréninky |
| D | Moje práce | [Docházka a uzavření](../../../training_closure_admin.php) | Tréninky | u tréninku po zápisu | Zkontrolovat a uzavřít docházku |
| D | Moje práce | [Podklady před aktivitou](../../../medical_activity_admin.php) | Sportovci a soupisky | před aktivitou u skupiny | Zdravotní podklady před aktivitou |
| D | Moje práce | [Zajištění akce](../../../club_event_work_admin.php) | Akce a rezervace | u akce | Zajištění a vyúčtování akce |
| D | Moje práce | [Sportovní činnost a podklady](../../../sports_activity_admin.php) | Sportovci a soupisky | u sportovce | Ověřená sportovní činnost |
| D | Moje práce | [Moje skupiny](../../../moje_skupiny.php) | Sportovci a soupisky | u skupiny | Historie tréninků skupin |
| D | Moje práce | [Moje skupiny a soupisky](../../../moje_soupisky.php) | Sportovci a soupisky | výběr skupiny nebo osoby | Svěřené skupiny a soupisky |
| D | Evidence | [Další činnost](../../../nova_cinnost.php) | Tréninky | u data bez tréninku | Zapsat další činnost |
| D | Evidence | [Zátěžový test](../../../zatezovy_test_form.php) | Sportovci a soupisky | u sportovce | Zapsat zátěžový test |
| D | Evidence | [Moje výkazy](../../../vypis_vykazu.php) | Moje výkazy | přehled období | Moje výkazy činností |
| D | Evidence | [Moji sportovci](../../../prehled_sportovcu.php) | Sportovci a soupisky | hledat přímo jménem | Moji sportovci |
| D | Rezervace a nástroje | [Kalendář sportovišť](../../../kalendar_sportovist.php) | Akce a rezervace | rezervace sportoviště | Kalendář sportovišť |
| D | Rezervace a nástroje | [Individuální lekce](../../../individualni_lekce_sprava.php) | Akce a rezervace | rezervace lekce | Individuální lekce |
| D | Rezervace a nástroje | [Cviky](../../../cviky.php) | Tréninky | při přípravě tréninku | Cviky |
| D | Navazující agenda | [Výkazy a odměny](../../../club_rewards_admin.php) | Moje výkazy | u výkazu | Výkazy a odměny |

## Vedoucí sportu

**Tréninky · Trenéři a svěřenci · Závody a výkony · Výkazy trenérů**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Tréninky | Plán / Docházka / Uzavřené tréninky |
| Trenéři a svěřenci | Trenéři / Svěření sportovci / K dořešení |
| Závody a výkony | Závody / Měření / Kontrola údajů |
| Výkazy trenérů | Výkazy / Odměny |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Sportovní provoz | [Všechny tréninky](../../../sprava_vsech_treninku.php) | Tréninky | seznam tréninků | Všechny tréninky |
| H | Sportovní provoz | [Závody](../../../sprava_zavodu.php) | Závody a výkony | kalendář závodů | Závody |
| H | Kontrola a výstupy | [Všechny výkazy](../../../prehled_vsech_vykazu.php) | Výkazy trenérů | přehled výkazů | Všechny výkazy |
| D | Sportovní provoz | [Svěřenci trenérů](../../../coach_scope_admin.php) | Trenéři a svěřenci | u trenéra | Přiřazení sportovců a soupisek trenérům |
| D | Sportovní provoz | [Segmenty](../../../sprava_segmentu.php) | Závody a výkony | nastavení segmentů | Segmenty |
| D | Sportovní provoz | [Okno zadávání](../../../nastaveni_zadavani.php) | Tréninky | pravidla zápisu | Lhůta pro zápis tréninků |
| D | Kontrola a výstupy | [Kvalita sportovních dat](../../../sports_data_quality_admin.php) | Závody a výkony | při zjištěné chybě nebo v kontrole dat | Kvalita sportovních dat |
| D | Kontrola a výstupy | [Import měření](../../../sports_import_review_admin.php) | Závody a výkony | u měření | Kontrola importu měření |
| D | Kontrola a výstupy | [Komunikace trenérům](../../../odeslat_emaily.php) | Trenéři a svěřenci | odebrat z menu, vysvětlit předání registráři v nápovědě | Bez samostatného odkazu |
| D | Navazující agenda | [Plánovač](../../../planovac.php) | Tréninky | režim plánování v kalendáři | Plán tréninků |
| D | Navazující agenda | [Docházka a uzavření](../../../training_closure_admin.php) | Tréninky | u tréninku | Zkontrolovat a uzavřít docházku |
| D | Navazující agenda | [Sportovní činnost a podklady](../../../sports_activity_admin.php) | Závody a výkony | u sportovního výkonu | Ověřená sportovní činnost |
| D | Navazující agenda | [Zátěžový test](../../../zatezovy_test_form.php) | Závody a výkony | u sportovce v měřeních | Zapsat zátěžový test |
| D | Navazující agenda | [Výkazy a odměny](../../../club_rewards_admin.php) | Výkazy trenérů | u výkazu | Výkazy a odměny |
| D | K dořešení | [Případy a odpovědnosti](../../../provozni_prehled_admin.php) | Trenéři a svěřenci | filtr úkolů za celou pozici | Případy k dořešení |

## Registrář členů a KIS

**Evidence členů · Žádosti a přihlášky · Skupiny a soupisky · Historie e-mailů · Nastavení a importy**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Evidence členů | Seznam lidí / Přidat osobu / K prověření |
| Žádosti a přihlášky | K vyřízení / Papírové přihlášky / První návštěvy |
| Skupiny a soupisky | Přehled / Nová skupina či soupiska / Zařadit soupisku do skupiny / Historie |
| Historie e-mailů | Vše / Obnova hesla / Odeslané / Bez e-mailu |
| Nastavení a importy | Souhlasy / Importy / Starší evidence |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Členové | [Sportovci](../../../sprava_sportovcu.php) | Evidence členů | hledání podle jména nebo účtu | Členové a další osoby |
| H | Členové | [Účty a osoby](../../../eshop_identity_admin.php) | Žádosti a přihlášky | vybrat žádost, existující vazby také u člena | Účty, rodinné vazby a žádosti |
| H | Členové | [Registrační texty a souhlasy](../../../registration_texts_admin.php) | Nastavení a importy | znění souhlasů | Registrační texty a souhlasy |
| H | KIS a soupisky | [Skupiny a soupisky](../../../kis_roster_hierarchy_admin.php) | Skupiny a soupisky | vybrat skupinu nebo soupisku | Skupiny a soupisky |
| H | KIS a soupisky | [Skupiny WhatsApp](../../../roster_whatsapp_admin.php) | Skupiny a soupisky | na vybrané soupisce, zachovat přímou správu WhatsApp v přehledu soupisek | Skupiny WhatsApp |
| D | Členové | [Vyřízení osoby](../../../person_lifecycle_admin.php) | Evidence členů | u člena podle jeho stavu | Přijetí, odchod a návrat člena |
| D | Členové | [Skupiny](../../../sprava_skupin.php) | Nastavení a importy | původní evidence | Skupiny v původní evidenci |
| D | Členové | [Podskupiny](../../../sprava_podskupin.php) | Nastavení a importy | pod původní skupinou | Podskupiny v původní evidenci |
| D | Členové | [Ověření identity](../../../identity_reviews_admin.php) | Evidence členů | jen při neshodě nebo ve filtru nejasných osob | Nejasné a duplicitní osoby |
| D | Členové | [Papírové přihlášky a souhlasy](../../../paper_registrations_admin.php) | Žádosti a přihlášky | u přihlášky | Papírové přihlášky a souhlasy |
| D | Členové | [Zdravotní prohlídky](../../../medical_clearance_admin.php) | Evidence členů | u člena a filtr končících prohlídek | Zdravotní prohlídky |
| D | Členové | [Osobní přijetí do programu](../../../club_program_admissions_admin.php) | Žádosti a přihlášky | u přihlášky | Přihlášky do programů |
| D | Členové | [První návštěvy](../../../program_first_visit_admin.php) | Žádosti a přihlášky | po přijetí | První návštěvy |
| D | Členové | [Úrovně zapojení](../../../member_engagement_admin.php) | Evidence členů | filtr seznamu podle zapojení | Úrovně zapojení |
| D | KIS a soupisky | [KIS centrum](../../../kis_sync_center.php) | Nastavení a importy | průvodce importem | Import z KIS a řešení konfliktů |
| D | KIS a soupisky | [Osoby ze starého KIS](../../../kis_person_import_admin.php) | Nastavení a importy | v průvodci při výběru zdroje | Osoby ze starého KIS |
| D | KIS a soupisky | [Aktivace účtů KIS](../../../kis_account_activation_admin.php) | Evidence členů | jen u importovaných účtů a jejich filtru | Aktivace importovaných účtů |
| D | KIS a soupisky | [Příprava dalšího období](../../../season_preparation_admin.php) | Skupiny a soupisky | u skupiny při přípravě období | Příprava dalšího období |
| D | KIS a soupisky | [Správa struktur soupisek](../../../kis_roster_settings_admin.php) | Skupiny a soupisky | odstranit z nabídky, starou adresu zachovat | Bez samostatného odkazu |
| D | KIS a soupisky | [Přístupy sportovců](../../../kis_child_access_admin.php) | Evidence členů | přihlášení na kartě člena | Samostatné účty sportovců |
| D | KIS a soupisky | [Komunikace se soupiskami](../../../roster_messages_admin.php) | Skupiny a soupisky | na vybrané soupisce | Zprávy soupiskám |
| D | Kontrola | [Auditní osa osoby](../../../person_audit_admin.php) | Evidence členů | u člena v historii | Historie změn osoby |
| D | Kontrola | [Synchronizace evidence](../../../sync_evidence.php) | Nastavení a importy | krok mapování importu | Mapování staršího importu |
| D | K dořešení | [Případy a odpovědnosti](../../../provozni_prehled_admin.php) | Žádosti a přihlášky | filtr úkolů za celou pozici | Případy k dořešení |

## Koordinátor programů a sportovišť

**Kroužky · Klubové akce · Sportoviště a rezervace**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Kroužky | Nabídky / Vypsat kroužek / Omluvy a náhrady / Podmínky |
| Klubové akce | Přehled / Přidat akci / Termíny |
| Sportoviště a rezervace | Kalendář / Kurzy a lekce / Sportoviště |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Kroužky | [Kroužky](../../../club_program_offers_admin.php) | Kroužky | seznam nabídek | Kroužky |
| H | Akce a sportoviště | [Klubové akce](../../../eshop_events_admin.php) | Klubové akce | seznam akcí | Klubové akce |
| H | Akce a sportoviště | [Veřejný velodrom](../../../verejny_velodrom_admin.php) | Sportoviště a rezervace | u velodromu | Veřejný velodrom |
| D | Kroužky | [Vypsat kroužek](../../../club_program_wizard_admin.php) | Kroužky | u seznamu nabídek | Vypsat nový kroužek |
| D | Kroužky | [Veřejný rozcestník](../../../club_program_storefront_admin.php) | Kroužky | u nabídky | Veřejná stránka kroužků |
| D | Kroužky | [Programy a podmínky](../../../club_programs_admin.php) | Kroužky | při přípravě podmínek | Programy a podmínky účasti |
| D | Kroužky | [Omluvy a náhrady](../../../club_makeup_policies_admin.php) | Kroužky | u nabídky nebo společná pravidla v seznamu | Omluvy a náhradní lekce |
| D | Kroužky | [Správa programů](../../../club_program_settings_admin.php) | Kroužky | nastavení názvů | Dlouhodobé názvy kroužků |
| D | Akce a sportoviště | [Kurzy a rezervační okna](../../../bookable_services_admin.php) | Sportoviště a rezervace | vybrat kurz nebo termín | Kurzy a rezervační okna |
| D | Akce a sportoviště | [Sportoviště](../../../sprava_sportovist.php) | Sportoviště a rezervace | seznam sportovišť | Sportoviště |

## Správce katalogu e-shopu

**Produkty · Ceny a slevy · Sklad**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Produkty | Seznam / Přidat produkt / Hromadné úpravy |
| Ceny a slevy | Ceník / Ceny pro soupisky / Kupóny |
| Sklad | Zásoby / Skladové doklady / Inventura / Vratky |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Katalog | [Produkty](../../../eshop_produkt_admin.php) | Produkty | seznam produktů | Produkty |
| H | Katalog | [Ceny](../../../eshop_ceny_admin.php) | Ceny a slevy | ceník | Základní ceny produktů |
| H | Katalog | [Sklad](../../../eshop_sklad_admin.php) | Sklad | přehled zásob | Zásoby a pohyby variant |
| D | Katalog | [Hromadná správa](../../../eshop_catalog_admin.php) | Produkty | po výběru více produktů | Hromadné úpravy produktů |
| D | Katalog | [Skladové doklady a inventura](../../../eshop_inventory_admin.php) | Sklad | u skladu | Skladové doklady a inventura |
| D | Katalog | [Pokyny k produktům](../../../eshop_pokyny_admin.php) | Produkty | u produktu | Pokyny po nákupu |
| D | Katalog | [Kategorie](../../../eshop_categories_admin.php) | Produkty | při úpravě produktu | Kategorie |
| D | Katalog | [Parametry](../../../eshop_attributes_admin.php) | Produkty | při úpravě produktu | Parametry |
| D | Ceny a zveřejnění | [Klubové ceny](../../../eshop_member_prices_admin.php) | Ceny a slevy | u ceny pro vybranou soupisku | Ceny pro soupisky |
| D | Ceny a zveřejnění | [Kupóny](../../../eshop_coupons_admin.php) | Ceny a slevy | slevy v ceníku | Kupóny |
| D | Ceny a zveřejnění | [Hromadné zveřejnění](../../../eshop_catalog_publication_admin.php) | Produkty | po výběru produktů | Hromadné zveřejnění |
| D | Ceny a zveřejnění | [Jednorázový import Shoptet](../../../eshop_admin.php) | Produkty | při importu katalogu | Jednorázový import Shoptet |
| D | Navazující agenda | [Vratky a výměny](../../../shop_returns_admin.php) | Sklad | u vrácené položky | Vrácení zboží, výměny a reklamace |

## Zákaznická péče a objednávky

**Objednávky · Prodej na místě · Vratky a reklamace · Historie e-mailů**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Objednávky | Seznam / K výdeji / Po splatnosti / K dořešení |
| Prodej na místě | Přímo prodej bez záložek |
| Vratky a reklamace | Přehled / Přijmout zboží / Výměny |
| Historie e-mailů | Vše / Obnova hesla / Odeslané / Bez e-mailu |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Objednávky | [Objednávky](../../../eshop_orders_admin.php) | Objednávky | seznam objednávek | Objednávky |
| D | Objednávky | [Prodej na místě](../../../eshop_assisted_sale_admin.php) | Prodej na místě | zahájit prodej | Prodej na místě |
| D | Objednávky | [Položkové výdeje](../../../eshop_fulfillment_admin.php) | Objednávky | u objednávky | Výdej položek objednávky |
| D | Objednávky | [Vratky a výměny](../../../shop_returns_admin.php) | Vratky a reklamace | seznam vratek | Vrácení zboží, výměny a reklamace |
| D | Objednávky | [Doprava PPL](../../../eshop_ppl_admin.php) | Objednávky | u zásilky PPL | Doprava PPL |
| D | Objednávky | [Doručení Zásilkovnou](../../../eshop_packeta_admin.php) | Objednávky | u zásilky Zásilkovny | Doručení Zásilkovnou |
| D | Objednávky | [Stavy a e-maily](../../../eshop_order_statuses_admin.php) | Objednávky | nastavení stavů | Stavy objednávek a šablony e-mailů |
| D | Objednávky | [Expirace objednávek](../../../eshop_order_expiry_admin.php) | Objednávky | filtr po splatnosti | Ukončení nezaplacených objednávek |
| D | Komunikace | [Zájemci o produkty](../../../shop_product_interests_admin.php) | Objednávky | filtr zájemců o produkt | Zájemci o produkty |
| D | Komunikace | [Fronta e-mailů](../../../eshop_notifications_admin.php) | Historie e-mailů | druh zprávy nebo konkrétní objednávka | E-maily objednávek a rezervací |
| D | Komunikace | [Ověření a obnova](../../../auth_mail_admin.php) | Historie e-mailů | společné hledání, zachovat starou adresu | Historie e-mailů |
| D | Komunikace | [Rodinné souhrny](../../../family_weekly_summaries_admin.php) | Historie e-mailů | druh zprávy | Týdenní souhrny pro rodiny |
| D | K dořešení | [Případy a odpovědnosti](../../../provozni_prehled_admin.php) | Objednávky | filtr úkolů za celou pozici | Případy k dořešení |

## Hospodář a platby

**Platby · Členské příspěvky · Doklady a účetnictví · Výdaje a odměny · Vozidla a události · Nastavení plateb a dokladů**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Platby | Přehled / Párování s bankou / Platby mimo KIS / K dořešení |
| Členské příspěvky | Předpisy / Nový předpis / Plány a tarify / Upomínky |
| Doklady a účetnictví | Doklady / Opravy a vratky / Pokladna / Exporty |
| Výdaje a odměny | Výdaje / Zálohy / Výkazy a odměny / Kredity |
| Vozidla a události | Vozidla / Jízdy / Události |
| Nastavení plateb a dokladů | Klub a banka / Způsoby platby / Číselné řady / Podmínky přihlášek |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Platby | [Platby a vratky](../../../eshop_payments_admin.php) | Platby | seznam plateb | Platby a vrácení peněz za objednávky |
| H | Platby | [Klubové platby](../../../member_charges_admin.php) | Členské příspěvky | seznam předpisů | Členské předpisy |
| H | Platby | [Plány příspěvků](../../../member_fee_plans_admin.php) | Členské příspěvky | při přípravě období | Plány členských příspěvků |
| D | Platby | [Účetní podklady baru](../../../bar/accounting.php) | Doklady a účetnictví | exporty za bar | Účetní podklady baru |
| D | Platby | [Peněžní evidence a pokladna](../../../accounting_ledger_admin.php) | Doklady a účetnictví | peněžní evidence | Peněžní evidence a pokladna |
| D | Platby | [Fakturační údaje klubu](../../../accounting_settings_admin.php) | Nastavení plateb a dokladů | údaje klubu | Fakturační údaje klubu |
| D | Platby | [Členství v klubu](../../../monthly_memberships_admin.php) | Členské příspěvky | při nastavení tarifu | Tarify členství v e-shopu |
| D | Platby | [Účetní doklady](../../../accounting_documents_admin.php) | Doklady a účetnictví | seznam dokladů | Účetní doklady |
| D | Platby | [Opravy a částečné vratky](../../../accounting_adjustments_admin.php) | Doklady a účetnictví | u dokladu | Opravy dokladů a vratky |
| D | Platby | [Účetní podklady](../../../accounting_exports_admin.php) | Doklady a účetnictví | při předání účetní | Export pro účetní |
| D | Platby | [Výdaje a zálohy](../../../club_expenses_admin.php) | Výdaje a odměny | seznam výdajů | Výdaje a zálohy |
| D | Platby | [Výkazy a odměny](../../../club_rewards_admin.php) | Výdaje a odměny | výkazy k vyplacení | Výkazy a odměny |
| D | Platby | [Finanční rozhodnutí](../../../financial_decisions_admin.php) | Výdaje a odměny | u finančního případu i přehled rozhodnutí | Finanční rozhodnutí |
| D | Platby | [Externí platby kroužků](../../../club_program_external_payments_admin.php) | Platby | u externí úhrady | Platby kroužků mimo KIS |
| D | Platby | [Způsoby platby](../../../eshop_payment_methods_admin.php) | Nastavení plateb a dokladů | platební metody | Způsoby platby |
| D | Platby | [Fio párování](../../../eshop_fio_admin.php) | Platby | u bankovních pohybů | Párování plateb z Fio |
| D | Platby | [Rodinné platby](../../../member_payer_receipts_admin.php) | Platby | u platby s více předpisy | Rozdělit rodinnou platbu |
| D | Platby | [Bankovní účet e-shopu](../../../eshop_bank_admin.php) | Nastavení plateb a dokladů | bankovní spojení | Bankovní účet e-shopu |
| D | Platby | [Číselné řady a účetní kategorie](../../../eshop_number_series_admin.php) | Nastavení plateb a dokladů | u nastavení dokladů | Číselné řady a účetní kategorie |
| D | Platby | [Roční úhrady](../../../member_fee_annual_admin.php) | Členské příspěvky | u ročního předpisu | Roční úhrady příspěvků |
| D | Platby | [Přijatá platba sportovce](../../../club_finance_receipt_admin.php) | Platby | u platby jednoho sportovce | Rozdělit platbu sportovce |
| D | Platby | [Finanční pravidla](../../../club_finance_admin.php) | Nastavení plateb a dokladů | při nastavení přihlášek | Finanční podmínky přihlášek |
| D | Platby | [Připomínky plateb](../../../member_charge_reminders_admin.php) | Členské příspěvky | u dlužných předpisů | Upomínky členských plateb |
| D | Kredity a provoz | [Kredity](../../../prehled_kreditu.php) | Výdaje a odměny | u sportovce v evidenci kreditů | Kredity |
| D | Kredity a provoz | [Kreditní období](../../../sprava_sportovec_obdobi.php) | Výdaje a odměny | u kreditů | Kreditní období |
| D | Kredity a provoz | [Sazby za trénink](../../../hromadne_odmeny.php) | Výdaje a odměny | při stanovení odměny | Sazby za trénink |
| D | Kredity a provoz | [Účtenky](../../../uctenky/seznam.php) | Doklady a účetnictví | doklady podle typu | Účtenky |
| D | Kredity a provoz | [Vozidla a jízdy](../../../vozidla/seznam.php) | Vozidla a události | výběr vozidla a jízd | Vozidla a jízdy |
| D | Kredity a provoz | [Provozní události](../../../udalosti/seznam.php) | Vozidla a události | přehled událostí | Provozní události |
| D | Navazující agenda | [Skladové doklady a inventura](../../../eshop_inventory_admin.php) | Doklady a účetnictví | doklady podle typu a inventura | Skladové doklady a inventura |
| D | Navazující agenda | [Vratky a výměny](../../../shop_returns_admin.php) | Doklady a účetnictví | u případu vratky | Vrácení zboží, výměny a reklamace |
| D | Navazující agenda | [Faktury baru](../../../bar/invoices.php) | Doklady a účetnictví | doklady podle typu | Faktury baru |
| D | K dořešení | [Případy a odpovědnosti](../../../provozni_prehled_admin.php) | Platby | filtr úkolů za celou pozici | Případy k dořešení |

## Obsluha TV

**Program vysílání**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Program vysílání | Program / Termíny vysílání |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | TV vysílání | [TV programy](../../../tv_programs_admin.php) | Program vysílání | přímo program | Programy a termíny vysílání |

## Obsluha baru

**Pokladna · Moje kasa · Vlastní spotřeba**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Pokladna | Přímo prodej, nabídka stánku jako náhled |
| Moje kasa | Přímo stav a uzávěrka směny |
| Vlastní spotřeba | Přímo zápis spotřeby pro oprávněnou obsluhu |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Bar | [Pokladna](../../../bar/checkout.php) | Pokladna | přímý prodej | Prodej na pokladně |
| H | Bar | [Moje kasa](../../../bar/cashbox.php) | Moje kasa | stav směny | Moje kasa na směně |
| H | Bar | [Vlastní spotřeba](../../../bar/consumption.php) | Vlastní spotřeba | záznam odběru | Zapsat vlastní spotřebu |
| D | Bar | [Nabídka stánku](../../../bar/index.php) | Pokladna | náhled z pokladny | Zobrazit nabídku stánku |

## Administrátor baru

**Sklad a faktury · Sortiment baru · Směny a pokladna**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Sklad a faktury | Zásoby / Faktury / Účetní podklady |
| Sortiment baru | Položky / Nabídky / Kategorie / Nastavení |
| Směny a pokladna | Směny / Pokladna / Moje kasa / Vlastní spotřeba |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Správa baru | [Faktury baru](../../../bar/invoices.php) | Sklad a faktury | u příjmu a v seznamu faktur | Faktury baru |
| H | Správa baru | [Katalog baru](../../../bar/catalog.php) | Sortiment baru | přehled sortimentu | Katalog baru |
| H | Správa baru | [Sklad baru](../../../bar/stock.php) | Sklad a faktury | přehled zásob | Sklad baru |
| D | Správa baru | [Vypořádání kas](../../../bar/operations.php) | Směny a pokladna | přehled směn | Vyúčtování kas |
| D | Správa baru | [Nabídky baru](../../../bar/offers.php) | Sortiment baru | při výběru nabídky | Prodejní nabídky baru |
| D | Správa baru | [Kategorie baru](../../../bar/categories.php) | Sortiment baru | u úpravy položky | Kategorie baru |
| D | Správa baru | [Nastavení baru](../../../bar/settings.php) | Sortiment baru | nastavení prodeje | Nastavení baru |
| D | Navazující agenda | [Účetní podklady baru](../../../bar/accounting.php) | Sklad a faktury | u faktur a exportů | Účetní podklady baru |
| D | Navazující agenda | [Pokladna](../../../bar/checkout.php) | Směny a pokladna | při práci na směně | Prodej na pokladně |
| D | Navazující agenda | [Moje kasa](../../../bar/cashbox.php) | Směny a pokladna | u vlastní směny | Moje kasa na směně |
| D | Navazující agenda | [Vlastní spotřeba](../../../bar/consumption.php) | Směny a pokladna | při práci na směně | Zapsat vlastní spotřebu |

## Správce systému

**Pracovníci a oprávnění · Pomoc s přihlášením · Kontrola provozu**

| Vstup vlevo | Co je vidět nahoře po otevření |
|---|---|
| Pracovníci a oprávnění | Seznam pracovníků / Přidat účet / Pravidla přístupu |
| Pomoc s přihlášením | Vyhledat účet / Historie e-mailů |
| Kontrola provozu | K řešení / Odesílání / Historie změn / Diagnostika |

| Dnes | Skupina | Odkaz ve zdroji | Nový vstup | Kdy a kde | Srozumitelný název |
|---|---|---|---|---|---|
| H | Účty a přístupy | [Lidé a přístupy](../../../sprava_pracovnich_pozic.php) | Pracovníci a oprávnění | jediný seznam pracovníků | Pracovníci a oprávnění |
| H | Účty a přístupy | [Pracovní účty](../../../sprava_treneru.php) | Pracovníci a oprávnění | přidání účtu a detail pracovníka | Údaje účtu a heslo |
| H | Účty a přístupy | [Ruční přístup do KIS](../../../kis_manual_access_admin.php) | Pomoc s přihlášením | až po kontrole účtu a historie zpráv | Dočasné heslo pro členy a rodiny |
| D | Účty a přístupy | [Vlastní spotřeba baru](../../../bar/permissions.php) | Pracovníci a oprávnění | u pracovníka a filtr držitelů povolení | Povolit vlastní spotřebu baru ¹ |
| D | Účty a přístupy | [Legacy oprávnění](../../../nastaveni_opravneni.php) | Pracovníci a oprávnění | pravidla pro starší funkce | Minimální role pro starší funkce ¹ |
| D | Bezpečnost a diagnostika | [Systémový audit](../../../auditlog/seznam.php) | Kontrola provozu | při kontrole změn | Historie systémových změn |
| D | Bezpečnost a diagnostika | [Diagnostika](../../../diagnostika_site_admin.php) | Kontrola provozu | při poruše nebo ruční kontrole | Technická diagnostika |
| D | Bezpečnost a diagnostika | [Kontrolní přehled](../../../provozni_prehled_admin.php) | Kontrola provozu | provozní výjimky | Provozní přehled |
| D | Bezpečnost a diagnostika | [Připravenost UAT](../../../uat_readiness_admin.php) | Kontrola provozu | příprava testování | Příprava uživatelských testů |
| D | Bezpečnost a diagnostika | [Příprava přechodu](../../../club_cutover_admin.php) | Kontrola provozu | při převodu evidence | Příprava přechodu do provozu |
| D | Bezpečnost a diagnostika | [Stav komunikace](../../../club_communication_admin.php) | Kontrola provozu | při kontrole chodu pošty | Stav odesílání podle front |

¹ Jen pro nejvyšší oprávnění v pozici správce. Zobrazení detailu vždy podle práv.

Nový vstup registráře Historie e-mailů a prověření u člena využijí čtecí pohled v povoleném rozsahu. U správce je kontrola v Pomoci s přihlášením. U zákaznické péče nahrazuje položku Ověření a obnova. Cílový [přehled pošty](../../../mail_admin.php) není v registru pod svým jménem. U kroužku zachovat [Doplnit celý rok](../../../club_program_year_offer_admin.php) pro existující nabídku.
