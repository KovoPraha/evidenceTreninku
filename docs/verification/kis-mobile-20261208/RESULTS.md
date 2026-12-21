# KIS-MOBILE-01 — ověření auditu a první etapy

Datum 8. 12. 2026. Aplikační základ `45d071f23b88e9aa0d68884ebb10e174810ab9bc`. [Plán a nálezy](../../KIS_MOBILNI_AUDIT_2026-12-08.md). Na produkci jsme pouze načítali veřejné stránky. Přihlášené scénáře a zápisy proběhly v izolované MariaDB 10.4.32 se syntetickými daty projektu a 176 migracemi. PHP 8.2.12, Playwright CLI 0.1.25, Chromium s profilem Android a WebKit s profilem iPhone na Windows. Syntetický HTTP server byl pro WebKit zpřístupněn přes HTTPS proxy vázanou na loopback s vlastním testovacím certifikátem. Snímky přihlášených stránek obsahují jen syntetické osoby a objednávky.

## Výchozí stav a šířky

Při 360 × 800, 390 × 844, 430 × 932 a 1440 × 900 CSS px se měřila šířka dokumentu, skutečný `scrollX` po pokusu posunout stránku a šířky jednotlivých vnitřních posuvů. Rozměry dotykových cílů vychází z jejich obdélníku. U radio voleb je dotykovým cílem popisek, který volbu obaluje. Samostatná kontrola kliknutím ověřila význam interakce.

- Produkční veřejné přihlášení rodiče a trenéra, vstup sportovce, registrace a katalog byly měřeny bez zápisů. Na 360, 390 a 430 px v emulaci nebyl při pokusu o posun stránky nenulový `scrollX`. Produkční 1440 px vzorek se také vešel.
- Výchozí syntetické Moje kroužky na 390 px měly dva vnitřní posuvy (364/507 a 364/380 px). Po změně karet byly oba odstraněny. V syntetickém Sportovním přehledu a administraci některé záměrné vnitřní posuvy zůstávají. Historie vazeb soupisek na 390 px měla vnitřní posuv 364/498 px a druhá tabulka 332/414 px.
- Při doplnění starších polí místní testovací databáze se některé prvotní průchody přesměrovaly nebo skončily chybou. S opravenou syntetickou výbavou prošla konečná matice Chromium ve všech čtyřech šířkách.

## První etapa

| Kontrola | Výsledek | Důkaz a hranice |
| --- | --- | --- |
| Přihlášené Chromium 360, 390 a 430 px | PASS 48/48 | Na každé šířce 16 očekávaných obrazovek po přihlášení jako rodič, trenér, vedoucí sportu a registrář. Vše HTTP 200, bez posuvu celého dokumentu, včetně naplněných seznamů a formuláře úprav tréninku. |
| Desktop Chromium 1440 × 900 | PASS 16/16 | Stejné čtyři role a 16 očekávaných obrazovek, HTTP 200 a `scrollX=0`. Moje kroužky vykreslují tabulku na desktopu a karty na mobilu z jediného zdroje údajů. |
| Dotykové průchody 390 × 844 | PASS 9/9 | Přihlášení rodiče; otevření účtového menu a kroužků; uložení omluvy s viditelným stavem; přihlášení sportovce a odkaz Můj sport; rezervace a zrušení náhrady; pracovní menu, odkrytí důvodu a uložení docházky; otevření úpravy tréninku; otevření plánovacího formuláře; vyhledání člena a otevření soupisek. Na soupisce se 40 osobami bylo tlačítko Uložit docházku vysoké 48 px a dostupné při posunu. |
| WebKit v profilu iPhone | PASS 48/48 + 9/9 | Přes místní HTTPS přihlášení a stejných 16 obrazovek na 360, 390 a 430 px bez posuvu celého dokumentu. Stejných devět interakcí při 390 px včetně skutečného syntetického uložení docházky. Veřejný produkční vzorek WebKit i Chromium 15/15 bez zápisů. |
| Cílené PHP regrese | PASS | 60 testů / 380 assertions. Docházka, náhrady, RSVP, stav účasti a rodinný přístup. |
| Úplná místní sada `composer test` | TIMEOUT | Výchozí časový limit Composeru 300 sekund. Úplná sada je součástí CI v [draft PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608). |
| Zápisy mimo syntetickou docházku, omluvu a náhrady | NOT RUN | Nová registrace s poštou, nová skutečná objednávka nebo platba, zápis změny plánu, úprava tréninku a mutace soupisek či členů. Jejich obrazovky jsou součástí matice. |
| Fyzická zařízení a přihlášená produkční přejímka | NOT RUN | Na iPhonu se Safari a Androidu s Chrome ověřit mobilní menu a zobrazení při otevřené klávesnici, automatické vyplňování přihlášení, omluvu a náhradu, dlouhou docházku s uložením a posuv administrativních tabulek. |
| Dokumentace, styl, zdrojové a statické kontroly | PASS | Kontrola propojení dokumentů, `git diff --check`, PHP lint, styl změněných PHP, oba zdrojové kontrakty assetů a manifest verzí. |
| GitHub | PŘEDÁNO | Aplikační commit `81bb5882`, větev `codex/kis-mobile-audit-20261208`, [draft PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608). |
| Merge a produkční nasazení | PASS | [Produkční vydání a ověření](#produkční-vydání-a-ověření-8-12-2026). |

## Snímky

- [Výchozí veřejné přihlášení](pred-prihlaseni.png), [výchozí Moje kroužky](pred-krouzky.png), [výchozí správa soupisek](pred-soupisky.png).
- [Návrh pro rodiče, trenéry a administraci](navrh.png).
- [Karty kroužků po úpravě](po-krouzky.png) a [docházka po úpravě s dostupným uložením](po-dochazka.png). Stejný průchod ve [WebKitu v profilu iPhone](webkit-dochazka.png).

## Příprava vydání 8. 12. 2026

- Opakovaný úplný běh PHPUnit na Windows doběhl s 2 634 testy a 62 007 assertions. Tři případy tréninkového bota používají unixová oprávnění, symlinky nebo `/dev/null` a ve Windows selhaly. Dotčené aplikační soubory a testy jsou shodné s `main`. Pro vydání je rozhodující výsledek úplné sady v Linux CI.
- [Profil plánovače MariaDB 10.3](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090613997/job/147562920253) zastavil historické porovnání HTML na novém mobilním CSS. Normalizace před porovnáním nově odebere právě jeden přesně zadaný blok. Obsah, ostatní HTML, oprávnění a limity počtu dotazů i řádků se nadále kontrolují.
- `composer audit --locked` PASS. Čtecí výchozí měření produkce v Chromium zahrnulo pět veřejných tras na každé ze tří mobilních šířek, dva dotykové průchody a pět přesměrování chráněných stránek. Všechny veřejné trasy načetly původní verzi CSS a nepřetékaly.

## Produkční vydání a ověření 8. 12. 2026

- Revize `15078fd4a84e8c013acc05641dd6f2d35a3f0ac5` prošla 20/20 kontrolami v [CI](https://github.com/KovoPraha/evidenceTreninku/pull/608/checks). Linuxový PHPUnit provedl 2 634 testů a 62 103 assertions. Oba profily čtení MariaDB prošly po přesné normalizaci mobilního CSS; šest místních případů plánovače mělo shodná data i normalizovaný otisk HTML s historickým referenčním během na MariaDB 10.3. Rozpočet každého z nich byl splněn s 28 dotazy a nejvýše 125 řádky.
- [PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608) byl sloučen do `main` jako `60c3bcf37a3655a18182e3bd236fc47669366fd6` v 16:56 SEČ. Strom výsledného commitu se přesně shodoval s ověřeným PR. Chráněný [běh 48099709756](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48099709756) na stejném SHA skončil v 17:02 SEČ jako SUCCESS. Testy a audit závislostí, záloha, ověření migrací (`pending=[]`), variabilních symbolů, aktivace a HTTP smoke 200 ověřeny z logu. `uat_schvaleno=false`, `importovat_krouzky=false`; krok importu byl přeskočen.
- Živý `app-ui.css` vrací ve skutečně staženém souboru otisk `48cfc444a72dedfb5f9f61635bb2cc2278fa93b754d40574c51e8f60d1d3c816`, shodný s vydaným souborem. Chromium s profilem Androidu a WebKit s profilem iPhonu otevřely přihlášení rodiče, sportovce a trenéra, registraci a katalog na 360, 390 a 430 px (30/30). Chromium desktop 1440 × 900 prošlo stejných pět tras (5/5). Vše HTTP 200, CSS nového vydání, nulový vodorovný posuv.
- V obou mobilních profilech při 390 px prošlo rozbalení hlavní nabídky se zobrazením přihlášení a přepnutí požadavku data narození podle účelu registrace (4/4 interakce). Pět chráněných tras včetně kroužků, docházky a správy správně přesměrovalo na přihlášení. [Naměřené hodnoty](LIVE_2026-12-08.json).
- Přihlášené produkční zobrazení kroužků, docházky a správy čeká na oprávněnou relaci. Připojený prohlížeč pro tyto části otevřel přihlašovací formuláře. Fyzické telefony a produkční zápisy mají stav NOT RUN.
