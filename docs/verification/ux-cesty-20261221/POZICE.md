# Průchod pracovními pozicemi

[UX-CESTY-01 · výsledky a omezení](RESULTS.md). Nabídka sestavená funkcí `workspaceMenu` s parametrem pro běžný web a bez volitelné knihovny. Pro každou pozici bylo v demu použito přepnutí přihlášeného správce a přímé otevření cíle, potom změna šířky ze 390 na 1 366 CSS px. Druhé vykreslení není nový požadavek. Stav je konečný HTTP po přesměrování. Rozměry jsou šířky dokumentu, nikoli vnitřních tabulek. Při opakování má přednost poslední vzorek.

## Trenér

Tréninky · Sportovci a soupisky · Akce a rezervace · Moje výkazy

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `planovac.php` | 200 | 390 | 1366 |  |
| `formular.php` | 200 | 390 | 1366 |  |
| `training_closure_admin.php` | 200 | 390 | 1366 |  |
| `moje_treninky.php` | 200 | 390 | 1366 |  |
| `nova_cinnost.php` | 200 | 390 | 1366 |  |
| `cviky.php` | 200 | 390 | 1366 |  |
| `moje_soupisky.php` | 200 | 390 | 1366 |  |
| `prehled_sportovcu.php` | 200 | 390 | 1366 |  |
| `moje_skupiny.php` | 200 | 390 | 1366 |  |
| `announcement_board_admin.php` | 403 | 390 | 1366 | Nástěnka v demu vypnutá |
| `medical_activity_admin.php` | 200 | 390 | 1366 |  |
| `sports_activity_admin.php` | 200 | 390 | 1366 |  |
| `zatezovy_test_form.php` | 200 | 390 | 1366 |  |
| `club_calendar.php` | 200 | 390 | 1366 |  |
| `club_event_work_admin.php` | 200 | 390 | 1366 |  |
| `kalendar_sportovist.php` | 200 | 390 | 1366 |  |
| `individualni_lekce_sprava.php` | 200 | 450 | 1366 | Přesah stránky |
| `vypis_vykazu.php` | 200 | 390 | 1366 |  |
| `club_rewards_admin.php` | 200 | 390 | 1366 |  |

## Vedoucí sportu

Tréninky · Trenéři a svěřenci · Závody a výkony · Výkazy trenérů

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `sprava_vsech_treninku.php` | 200 | 390 | 1366 |  |
| `planovac.php` | 200 | 390 | 1366 |  |
| `training_closure_admin.php` | 200 | 390 | 1366 |  |
| `nastaveni_zadavani.php` | 200 | 488 | 1366 | Cíl po přesměrování `pracovni_pozice.php`, Přesah stránky |
| `coach_scope_admin.php` | 200 | 390 | 1366 |  |
| `provozni_prehled_admin.php` | 200 | 390 | 1366 |  |
| `announcement_board_admin.php` | 403 | 390 | 1366 | Nástěnka v demu vypnutá |
| `sprava_zavodu.php` | 200 | 390 | 1366 |  |
| `sprava_segmentu.php` | 200 | 390 | 1366 |  |
| `sports_data_quality_admin.php` | 200 | 390 | 1366 |  |
| `sports_import_review_admin.php` | 200 | 390 | 1366 |  |
| `sports_activity_admin.php` | 200 | 390 | 1366 |  |
| `zatezovy_test_form.php` | 200 | 390 | 1366 |  |
| `prehled_vsech_vykazu.php` | 200 | 390 | 1366 |  |
| `club_rewards_admin.php` | 200 | 390 | 1366 |  |

## Registrář členů a KIS

Evidence členů · Žádosti a přihlášky · Skupiny a soupisky · Historie e-mailů · Nastavení a importy

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `sprava_sportovcu.php` | 200 | 390 | 1366 |  |
| `club_subjects_admin.php` | 200 | 390 | 1366 |  |
| `person_lifecycle_admin.php` | 200 | 390 | 1366 |  |
| `identity_reviews_admin.php` | 200 | 390 | 1366 |  |
| `medical_clearance_admin.php` | 200 | 390 | 1366 |  |
| `member_engagement_admin.php` | 200 | 390 | 1366 |  |
| `kis_account_activation_admin.php` | 200 | 390 | 1366 |  |
| `kis_child_access_admin.php` | 200 | 390 | 1366 |  |
| `person_audit_admin.php` | 200 | 390 | 1366 |  |
| `eshop_identity_admin.php` | 200 | 390 | 1366 |  |
| `paper_registrations_admin.php` | 200 | 390 | 1366 |  |
| `club_program_admissions_admin.php` | 200 | 390 | 1366 |  |
| `program_first_visit_admin.php` | 200 | 390 | 1366 |  |
| `provozni_prehled_admin.php` | 200 | 390 | 1366 |  |
| `kis_roster_hierarchy_admin.php` | 200 | 390 | 1366 |  |
| `roster_whatsapp_admin.php` | 200 | 390 | 1366 |  |
| `announcement_board_admin.php` | 403 | 390 | 1366 | Nástěnka v demu vypnutá |
| `roster_messages_admin.php` | 200 | 390 | 1366 |  |
| `season_preparation_admin.php` | 200 | 390 | 1366 |  |
| `mail_admin.php` | 200 | 390 | 1366 |  |
| `registration_texts_admin.php` | 200 | 390 | 1366 |  |
| `sprava_skupin.php` | 200 | 390 | 1366 |  |
| `sprava_podskupin.php` | 200 | 390 | 1366 |  |
| `kis_sync_center.php` | 200 | 390 | 1366 |  |
| `kis_person_import_admin.php` | 200 | 390 | 1366 |  |
| `sync_evidence.php` | 200 | 390 | 1366 |  |

## Koordinátor programů a sportovišť

Kroužky · Klubové akce · Sportoviště a rezervace

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `club_program_offers_admin.php` | 200 | 390 | 1366 |  |
| `club_program_wizard_admin.php` | 200 | 390 | 1366 |  |
| `club_program_storefront_admin.php` | 200 | 390 | 1366 |  |
| `club_programs_admin.php` | 200 | 390 | 1366 |  |
| `club_makeup_policies_admin.php` | 200 | 390 | 1366 |  |
| `club_program_settings_admin.php` | 200 | 390 | 1366 |  |
| `eshop_events_admin.php` | 200 | 390 | 1366 |  |
| `sprava_sportovist.php` | 200 | 390 | 1366 |  |
| `kalendar_sportovist.php` | 200 | 390 | 1366 |  |
| `bookable_services_admin.php` | 200 | 390 | 1366 |  |
| `individualni_lekce_sprava.php` | 200 | 450 | 1366 | Přesah stránky |
| `verejny_velodrom_admin.php` | 200 | 390 | 1366 |  |

## Správce katalogu e-shopu

Produkty · Ceny a slevy · Sklad

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `eshop_produkt_admin.php` | 200 | 390 | 1366 | Vnitřní posun tabulky |
| `eshop_catalog_admin.php` | 200 | 390 | 1366 |  |
| `eshop_pokyny_admin.php` | 200 | 390 | 1366 |  |
| `eshop_categories_admin.php` | 200 | 390 | 1366 |  |
| `eshop_attributes_admin.php` | 200 | 390 | 1366 |  |
| `eshop_catalog_publication_admin.php` | 200 | 390 | 1366 |  |
| `eshop_admin.php` | 200 | 390 | 1366 |  |
| `eshop_ceny_admin.php` | 200 | 390 | 1366 | Vnitřní posun tabulky |
| `eshop_member_prices_admin.php` | 200 | 390 | 1366 |  |
| `eshop_coupons_admin.php` | 200 | 390 | 1366 |  |
| `eshop_sklad_admin.php` | 200 | 390 | 1366 | Vnitřní posun tabulky |
| `eshop_inventory_admin.php` | 200 | 390 | 1366 |  |
| `shop_returns_admin.php` | 200 | 390 | 1366 |  |

## Zákaznická péče a objednávky

Objednávky · Prodej na místě · Vratky a reklamace · Historie e-mailů

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `eshop_orders_admin.php` | 200 | 390 | 1366 |  |
| `eshop_fulfillment_admin.php` | 200 | 390 | 1366 |  |
| `eshop_ppl_admin.php` | 200 | 390 | 1366 |  |
| `eshop_packeta_admin.php` | 200 | 390 | 1366 |  |
| `eshop_order_statuses_admin.php` | 200 | 390 | 1366 |  |
| `eshop_order_expiry_admin.php` | 200 | 390 | 1366 |  |
| `shop_product_interests_admin.php` | 200 | 390 | 1366 |  |
| `provozni_prehled_admin.php` | 200 | 390 | 1366 |  |
| `eshop_assisted_sale_admin.php` | 200 | 390 | 1366 |  |
| `shop_returns_admin.php` | 200 | 390 | 1366 |  |
| `mail_admin.php` | 200 | 390 | 1366 |  |
| `eshop_notifications_admin.php` | 200 | 390 | 1366 |  |
| `family_weekly_summaries_admin.php` | 200 | 390 | 1366 |  |

## Hospodář a platby

Platby · Členské příspěvky · Doklady a účetnictví · Výdaje a odměny · Vozidla a události · Nastavení plateb a dokladů

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `eshop_payments_admin.php` | 200 | 390 | 1366 |  |
| `eshop_fio_admin.php` | 200 | 390 | 1366 |  |
| `member_payer_receipts_admin.php` | 200 | 390 | 1366 |  |
| `club_finance_receipt_admin.php` | 200 | 390 | 1366 |  |
| `club_program_external_payments_admin.php` | 200 | 390 | 1366 |  |
| `provozni_prehled_admin.php` | 200 | 390 | 1366 |  |
| `member_charges_admin.php` | 200 | 390 | 1366 |  |
| `member_fee_plans_admin.php` | 200 | 390 | 1366 |  |
| `monthly_memberships_admin.php` | 200 | 390 | 1366 |  |
| `member_fee_annual_admin.php` | 200 | 390 | 1366 |  |
| `member_charge_reminders_admin.php` | 200 | 390 | 1366 |  |
| `accounting_documents_admin.php` | 200 | 390 | 1366 |  |
| `accounting_adjustments_admin.php` | 200 | 390 | 1366 |  |
| `accounting_exports_admin.php` | 200 | 390 | 1366 |  |
| `accounting_ledger_admin.php` | 200 | 390 | 1366 |  |
| `bar/accounting.php` | 200 | 390 | 1366 |  |
| `uctenky/seznam.php` | 200 | 390 | 1366 |  |
| `eshop_inventory_admin.php` | 200 | 390 | 1366 |  |
| `shop_returns_admin.php` | 200 | 390 | 1366 |  |
| `bar/invoices.php` | 200 | 390 | 1366 |  |
| `club_expenses_admin.php` | 200 | 390 | 1366 |  |
| `club_rewards_admin.php` | 200 | 390 | 1366 |  |
| `financial_decisions_admin.php` | 200 | 390 | 1366 |  |
| `hromadne_odmeny.php` | 200 | 390 | 1366 |  |
| `prehled_kreditu.php` | 200 | 390 | 1366 |  |
| `sprava_sportovec_obdobi.php` | 200 | 390 | 1366 |  |
| `vozidla/seznam.php` | 200 | 390 | 1366 |  |
| `udalosti/seznam.php` | 200 | 390 | 1366 |  |
| `accounting_settings_admin.php` | 200 | 390 | 1366 |  |
| `eshop_payment_methods_admin.php` | 200 | 390 | 1366 |  |
| `eshop_bank_admin.php` | 200 | 390 | 1366 |  |
| `eshop_number_series_admin.php` | 200 | 390 | 1366 |  |
| `club_finance_admin.php` | 200 | 390 | 1366 |  |

## Obsluha TV

Program vysílání

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `tv_programs_admin.php` | 200 | 390 | 1366 |  |

## Obsluha baru

Pokladna · Moje kasa · Vlastní spotřeba

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `bar/checkout.php` | 200 | 390 | 1366 |  |
| `bar/index.php` | 200 | 390 | 1366 |  |
| `bar/cashbox.php` | 200 | 390 | 1366 |  |
| `bar/consumption.php` | 200 | 390 | 1366 |  |

## Administrátor baru

Sklad a faktury · Sortiment baru · Směny a pokladna

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `bar/stock.php` | 200 | 390 | 1366 |  |
| `bar/invoices.php` | 200 | 390 | 1366 |  |
| `bar/accounting.php` | 200 | 390 | 1366 |  |
| `bar/catalog.php` | 200 | 390 | 1366 |  |
| `bar/offers.php` | 200 | 390 | 1366 |  |
| `bar/categories.php` | 200 | 390 | 1366 |  |
| `bar/settings.php` | 200 | 390 | 1366 |  |
| `bar/operations.php` | 200 | 390 | 1366 |  |
| `bar/checkout.php` | 200 | 390 | 1366 |  |
| `bar/cashbox.php` | 200 | 390 | 1366 |  |
| `bar/consumption.php` | 200 | 390 | 1366 |  |

## Správce systému

Pracovníci a oprávnění · Pomoc s přihlášením · Kontrola provozu

| Cíl | HTTP | Mobil | Desktop | Pozorování |
| --- | ---: | ---: | ---: | --- |
| `sprava_pracovnich_pozic.php` | 200 | 390 | 1366 |  |
| `sprava_treneru.php` | 200 | 390 | 1366 | Cíl po přesměrování `sprava_pracovnich_pozic.php` |
| `bar/permissions.php` | 200 | 390 | 1366 |  |
| `nastaveni_opravneni.php` | 200 | 390 | 1366 |  |
| `kis_manual_access_admin.php` | 200 | 390 | 1366 |  |
| `mail_admin.php` | 200 | 390 | 1366 |  |
| `provozni_prehled_admin.php` | 200 | 390 | 1366 |  |
| `club_communication_admin.php` | 200 | 390 | 1366 |  |
| `announcement_board_admin.php` | 403 | 390 | 1366 | Nástěnka v demu vypnutá |
| `auditlog/seznam.php` | 200 | 390 | 1366 |  |
| `diagnostika_site_admin.php` | 200 | 390 | 1366 |  |
| `uat_readiness_admin.php` | 200 | 390 | 1366 |  |
| `club_cutover_admin.php` | 200 | 390 | 1366 |  |
