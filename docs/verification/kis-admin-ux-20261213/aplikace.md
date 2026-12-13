# Kontrola administrace KIS v aplikaci

[KIS-ADMIN-UX-01](../../KIS_ADMIN_UX_2026-12-13.md) · 13. 12. 2026 · izolovaná databáze, Chrome přes Playwright, pracovní pozice měněná přepínačem v KIS. Role v tabulce identifikují oprávnění. Stav platí pro místní sestavení a cvičné případy.

## Výsledky

- PASS 39 vstupů z rozcestníků všech 11 pozic. Všude odpověď 200 a odpovídající zvýrazněná oblast. Otevřeno 111 záložek na 33 vstupech. Kontrola viditelnosti a obsahu právě zvoleného panelu. Zbývajících šest vstupů používá přímý úkon nebo poštovní filtry. Počet záložek závisí na případu i oprávnění.
- PASS na 360 × 730 i 1 280 × 730. U evidence, soupisek a žádostí po načtení přepnout všechny záložky a zpět. Posun lišty 0 px, 0 dalších požadavků, stejný vyplněný vstup v dokumentu. Ověřen odkaz na založení osoby i šipka vpravo. Karta člena zobrazuje záložky na telefonu od 533 px místo 1 640 px. Jde o simulovanou šířku, nikoli fyzický telefon.
- PASS 403 na POST registráře do historie e-mailů i na GET trenéra. Registrář má omezené čtení, zákaznická péče správu. Test SQLite ověřil rodinu se shodnou adresou, odlišné účty, odmítnutou žádost pouze s referencí, rozdíl mezi účtem člena a pracovníka, maskování a filtry.
- PASS 57 cílených testů (9 121 kontrol), lokální kontrola PHPStan po opravě karty a společných stylů. První Linux CI odhalilo chybějící výslovné načtení stylů historie a neošetřené připojení k databázi, obojí opraveno. Původní úplný běh Windows FAIL (stejný test stylů a tři testy bota závislé na unixových právech nebo /dev/null). Autoritativní úplný běh je v [PR #620](https://github.com/KovoPraha/evidenceTreninku/pull/620).
- PASS následný průchod přes skutečné prvky. Hledání „zapomenute heslo“ i „posta“ na mobilu našlo Historii e-mailů. Kliknutí na příjmení → Přihlášení a e-maily → Prověřit obnovu hesla → zpět na stejnou záložku. Při zkušebním výběru role v novém účtu se zobrazil výčet pozic. Formulář nového předpisu viditelný po přepnutí. Kontrola odhalila starý pokyn ke kliknutí na tužku, proto byl text opraven i ve zdrojové stránce. Popisky zařazení a schválení vazby nyní přímo v šabloně.
- Rozšířený průchod přes 156 adres včetně původních voleb a vybraných detailů. Všechny odpověděly bez HTTP chyby. Zjištěna jedna chybějící společná navigace na stránce přístupů sportovců. Po doplnění znovu otevřeno v pozici registráře, aktivní Evidence členů, PASS záložky Přístupy, Vytvořit přístup a Historie změn. Místo společného OK jsou zvlášť potvrzení změny hesla a zapnutí nebo vypnutí přístupů. Tato podřízená stránka není součástí 39 vstupů v tabulce.
- PASS opakovaný mobilní průchod 156 adres po sjednocení přístupů. Všech 39 vstupů a 111 záložek otevřeno i na šířce 360 px. Tři starší lišty u objednávek, kroužků a akcí přesahovaly šířku, dopravci jsou nyní ve společné nabídce a doplnění roku v sekci Vypsat kroužek. Samostatná kontrola těchto tří vstupů po opravě PASS, všechny jejich panely se vejdou na 360 px. Rozsáhlé tabulky uvnitř dál umožňují vlastní vodorovný posun.
- NOT RUN skutečné odeslání, změny členství, plateb a pracovních účtů na produkci, osobní přejímka, úplná kombinatorika dynamických stavů a práv. Kontrola dostupnosti vstupu nepotvrzuje výsledek zápisu.

## Co vyzkoušet po vydání

1. Přepnout na registráře. V Evidenci členů přepnout na Přidat osobu, začít psát, vrátit se do seznamu a zase zpět. Nic neukládat. Potom otevřít konkrétního člena a Přihlášení a e-maily. Prověřit poslední obnovu. U rodinného kontaktu zadat referenci. Nežádat o nové heslo.
2. V soupisce vybrat skupinu k zařazení a zobrazit historii. Po návratu zkontrolovat výběr. Pouhé otevření náhledu nesmí měnit zařazení.
3. Ve správě systému vyhledat pracovníka, odlišit změnu přístupů, změnu role a svěření sportovců. Před potvrzením ověřit dopad, na produkci zkoušku ukončit bez uložení.
4. V objednávkách porovnat běžný výdej a zásilku. U stejné vratky porovnat zvlášť zboží, peníze a doklad v péči, skladu a financích. Nikde nepotvrzovat výplatu pro účely testu.
5. Ověřit přímé odkazy, mobilní menu a vyhledání bez diakritiky, například „zapomenute heslo“. Zaznamenat pracovní pozici, název stránky, očekávaný účinek a skutečný výsledek. Nepřikládat osobní údaje ani přístupové odkazy.

## Skutečné vstupy při testu

Záložka ukazuje připravenou část aktuální stránky. Je-li formulář samostatná operace na jiné adrese, panel obsahuje popis a výslovný odkaz. Otevření takového odkazu provede nový požadavek s kontrolou oprávnění. U pošty se mění výběr v databázi pomocí filtrů. Související úlohy jsou dostupné i přes nabídku dané oblasti. Editor konkrétní osoby se přidá až po jejím výběru.

| Pozice | Vstup | Záložky ve cvičném případu |
|---|---|---|
| coach | `planovac.php` | Plán · Zapsat trénink · Docházka · Historie |
| coach | `moje_soupisky.php` | Svěřené soupisky · Moji sportovci · Historie tréninků |
| coach | `club_calendar.php` | Klubové akce · Nová nebo vybraná akce · Sportoviště · Individuální lekce |
| coach | `vypis_vykazu.php` | Přehled · Zapsat činnost · Odměny |
| sports_lead | `sprava_vsech_treninku.php` | Uzavřené tréninky · Plán · Docházka |
| sports_lead | `coach_scope_admin.php` | Přidělení · Přidělit svěřence · K dořešení |
| sports_lead | `sprava_zavodu.php` | Závody · Měření · Kontrola údajů |
| sports_lead | `prehled_vsech_vykazu.php` | Výkazy · Odměny |
| registrar | `sprava_sportovcu.php` | Seznam lidí · Přidat osobu · K prověření |
| registrar | `eshop_identity_admin.php` | K vyřízení · Papírové přihlášky · První návštěvy · Propojené účty · Historie |
| registrar | `kis_roster_hierarchy_admin.php` | Přehled · Nová skupina či soupiska · Zařadit soupisku do skupiny · Historie |
| registrar | `mail_admin.php` | Filtry vyhledání |
| registrar | `registration_texts_admin.php` | Souhlasy · Importy · Starší evidence |
| program_coordinator | `club_program_offers_admin.php` | Nabídky · Vypsat kroužek · Omluvy a náhrady · Podmínky |
| program_coordinator | `eshop_events_admin.php` | Přehled · Přidat akci |
| program_coordinator | `sprava_sportovist.php` | Sportoviště · Přidat sportoviště · Kalendář · Kurzy a lekce |
| catalog_manager | `eshop_produkt_admin.php` | Seznam · Přidat produkt · Hromadné úpravy |
| catalog_manager | `eshop_ceny_admin.php` | Ceník · Ceny pro soupisky · Kupóny |
| catalog_manager | `eshop_sklad_admin.php` | Zásoby · Skladové doklady a inventura · Vratky |
| order_operator | `eshop_orders_admin.php` | Seznam · K výdeji · Po splatnosti · K dořešení |
| order_operator | `eshop_assisted_sale_admin.php` | Přímá práce |
| order_operator | `shop_returns_admin.php` | Případy a další kroky · Založit požadavek |
| order_operator | `mail_admin.php` | Filtry vyhledání |
| finance_manager | `eshop_payments_admin.php` | Platby objednávek · Rezervace velodromu · Párování s bankou · Platby mimo KIS · K dořešení |
| finance_manager | `member_charges_admin.php` | Předpisy · Nový předpis · Plány a tarify · Upomínky |
| finance_manager | `accounting_documents_admin.php` | Doklady · Opravy a vratky · Pokladna · Exporty |
| finance_manager | `club_expenses_admin.php` | Případy · Založit případ · Výkazy a odměny · Kredity |
| finance_manager | `vozidla/seznam.php` | Vozidla · Jízdy · Události |
| finance_manager | `accounting_settings_admin.php` | Klub a banka · Způsoby platby · Číselné řady · Podmínky přihlášek |
| tv_operator | `tv_programs_admin.php` | Programy · Nový program |
| bar_operator | `bar/checkout.php` | Přímá práce |
| bar_operator | `bar/cashbox.php` | Přímá práce |
| bar_operator | `bar/consumption.php` | Přímá práce |
| bar_admin | `bar/stock.php` | Zásoby · Faktury · Účetní podklady |
| bar_admin | `bar/catalog.php` | Položky · Nabídky · Kategorie · Nastavení |
| bar_admin | `bar/operations.php` | Směny · Pokladna · Moje kasa · Vlastní spotřeba |
| system_admin | `sprava_pracovnich_pozic.php` | Seznam pracovníků · Přidat účet · Pravidla přístupu |
| system_admin | `kis_manual_access_admin.php` | Vyhledat účet · Historie e-mailů |
| system_admin | `provozni_prehled_admin.php` | K řešení · Odesílání · Historie změn · Diagnostika |

## Konečné ověření kódu

[PR #620](https://github.com/KovoPraha/evidenceTreninku/pull/620) · 15 z 15 kontrol PASS na `189ac30d`. [PHPUnit a MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141788628) včetně 2 656 testů, 62 907 kontrol, integrace a profily pro 10.3 i 11.4. [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141788702), [Chrome](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141788674), [pracovní stránky](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141788642), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141788636) a [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49141783426) PASS. Lokálně po opravách znovu prošlo 39 vstupů a 111 záložek včetně šířky celého dokumentu do 360 px na každé aktivní záložce.

## Ověření vydání

13. 12. 2026 · [Vydání 49143079841](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49143079841) z `cf6348b93e2abea69598cafab4fa59ebc6a2933d` po [PR #620](https://github.com/KovoPraha/evidenceTreninku/pull/620). Shodný strom se zkontrolovanou hlavou PR `28cd4d7fac8c1abf47d34a915e539efed3573af4`. Bez dodatečného importu kroužků a bez schválení UAT.

- PASS předletová kontrola, vytvoření i ověření zálohy, migrace, zachování variabilních symbolů, kontrola správce před aktivací a po ní, aktivace a HTTP test.
- PASS anonymní GET na kis.kovopraha.cz. Úvod 200. Pracovní rozcestník, evidence členů, karta člena, historie e-mailů, skupiny a soupisky i přístupy sportovců vrátily 302 na přihlášení.
- PASS veřejné soubory 200, SHA-256 odpovídají sloučenému kódu.

| Soubor | SHA-256 |
|---|---|
| `assets/workspace-tabs.js?v=1213e` | `b23796faedd16d59609853f2c2f5436251eaaeffd07cad5a5e441e84146430ed` |
| `assets/workspace-tabs.css?v=1213e` | `6198cf1a574be271500ff20f0969d552e02495b47b9d98af72b08a15dd2655d7` |

**NOT RUN** produkční přihlášení a přejímka vlastníkem. [Začít v KIS](https://kis.kovopraha.cz/pracovni_pozice.php). Přihlášené scénáře výše proběhly s cvičnými daty lokálně. Výsledek neprokazuje doručení žádného konkrétního e-mailu.
