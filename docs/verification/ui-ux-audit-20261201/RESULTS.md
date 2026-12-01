# UI-UX-AUDIT-01 — ověřovací protokol

Stav: implementace a technické nasazení PASS; přihlášené/lidské UAT otevřené. Zdroj a rozsah: [plán](../../UI_UX_AUDIT_2026-12-01.md). Místní prostředí: samostatný worktree z `origin/main` (`a90c1cc9`), PHP 8.2.12, MariaDB 10.4.32 na portu 3308, Chromium/Playwright CLI, 1. 12. 2026. Místní databáze `evidence_uiux_20261201` vznikla z prázdného verzovaného schématu, prošla 169 řízenými migracemi a byla naplněna výhradně syntetickými daty `LOCALHOST/NEPLATIT`. Neobsahuje produkční dump.

| Oblast | Výsledek | Důkaz / meze |
| --- | --- | --- |
| Veřejné UI, desktop a mobil | PASS po nasazení; původní UI01 FAIL | 13 anonymních tras na 390/1280 px, 14 platných tras na 320/360/768 px před vydáním; H1, obrázky, odkazy a mobilní šířka prověřeny. Původní katalog 320/360/390 px přetékal; živý postcheck po vydání viz níže. Chybný pokus o neexistující `/booking/obnova_hesla.php` se nezapočítává: skutečný odkaz `/booking/zapomenute_heslo.php` prošel. |
| Rodič, sportovec a pracovní pozice na syntetických datech | PASS v uvedeném vzorku | Rodič 11 tras × 390/1280 px; sportovec 5 tras × 390/1280 px (rodina/objednávky správně přesměrovány na rodičovské přihlášení); systémový správce 3, trenér 6 a registrář 7 tras × dvě šířky. Všechny očekávané vlastní cesty HTTP 200, H1 a bez vodorovného posunu stránky; v nesprávné trenérské pozici `prehled_trenera.php` správně 403. |
| Interakce a opravy UI01–UI03 | PASS lokálně | Mobilní veřejná nabídka, přechod do kroužků, přepnutí účelu registrace a povinnosti data narození, zobrazení hesla, cesta k obnově hesla, přepnutí pracovní pozice a otevření mobilní pracovní nabídky → soupisky. Stránkování 15 kombinací šířky/strany, filtr/řazení a kliknutí „Další stránka“ PASS. |
| Dokumentace, syntaxe, diff, manifest a styl | PASS k 1. 12. | `php tools/check-current-docs.php`: 0 chyb, CURRENT 32 řádků; `git diff --check`, lint čtyř změněných aplikačních PHP, asset manifest `--check`, `composer validate --strict`, styl šesti PHP souborů PASS. Celá sada `composer test`: 2570 testů, 60 830 assertions, 8 skipped, exit 0. |
| Push, PR a merge | PASS | Kombinovaný head `e1944ea7` po převzetí SEC02, 20/20 CI SUCCESS; [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) sloučený jako `94536963` z `main`. |
| CI implementační a finální revize | PASS | `32ff66fc`: 20/20 SUCCESS, včetně [Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46754066400), [stabilních assetů](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46754066832), [veřejných účtů](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46754067020), [pracovního UI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46754066808), MariaDB 10.3/11.4, PHPStan, dokumentace a CodeQL. Finální kombinovaný head `e1944ea7` po převzetí SEC02: 20/20 SUCCESS. |
| Produkční deploy | PASS | [Workflow 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) SUCCESS na `94536963`; viz níže. |
| Přihlášené/lidské UAT | NOT RUN | Oddělené od technického nasazení. |

## Povolení vydání 1. 12. 2026

Vlastník zadal „sloučit a nasadit“. Předpis přesného postupu je v [plánu](../../UI_UX_AUDIT_2026-12-01.md#schválené-vydání-1-12-2026). Souběžný [SEC02 / PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) byl sloučen jako `b7d8bc94`; jediný deploy výsledného `main` zahrnul obě schválené práce. Po synchronizaci měl head #565 `e1944ea7` 20/20 CI SUCCESS a byl sloučen jako `94536963`.

## Produkční vydání a čtecí postcheck 1. 12. 2026

- [Deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) z `main` na SHA `94536963d0f05479ab10945cc0c1240f7c7a3dce`: `completed/success`. Kroky syntaxe, `composer test`, předletové kontroly, ověřené zálohy, migrací apply/check, zachování existujících VS, zdravotního indexu, aktivace a HTTP smoke mají `success`. Smoke z runneru dostal HTTP 200. Vstupy `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`; krok importu je `skipped`.
- Čtecí Chromium na živém `/booking/eshop.php`: strany 1, 10 a 19 × 320/390/1280 px, vše HTTP 200, aktuální stránka přes `aria-current`, 7/9/7 stránkovacích odkazů, `scrollWidth=viewport`, `scrollX=0`, žádný rozbitý načtený obrázek. Link „Další stránka“ je na 1/10 a chybí na poslední stránce. Opravený katalog již na mobilu nepřetéká.
- Živý `/booking/prihlaseni.php` a `/booking/registrace.php?purpose=sport` HTTP 200: `username`/`current-password` a všech pět registračních `autocomplete` atributů odpovídají zdroji. Ikona `/assets/kovo-praha-logo.png` HTTP 200. Načtený `/assets/app-ui.css` má verzi i skutečný SHA-256 `f24a5e513d63d305b2792171dba2034a75447a69ece4eea74d9b135855326e1e`.
- Anonymní GET `/ajax_denny_rozvrh.php` a `/ajax_dostupnost_sportovist.php` vrátily HTTP 403. To potvrzuje anonymní odmítnutí SEC02; revokaci oprávnění již přihlášeného trenéra na produkci neověřuje. [SEC02 protokol](../security-deep-audit-20261201/RESULTS.md).
- Přihlášené produkční UAT rodiče/sportovce/trenéra/registráře, skutečná rezervace, registrace, objednávka nebo platba, fyzická zařízení a ověření po odebrání práva z DB: `NOT RUN`.

## CI po prvním pushi

První běh PR #565: dokumentace, PHPStan/styl, CodeQL a Apache/Chrome kontrola PASS; historické profily `PublicAccountAssets` a `StableAssets` FAIL na záměrných změnách HTML/assetů, protože jejich zdrojové kontrakty připouštěly jen přesné starší úpravy. Kontrakty jsou rozšířeny o přesně ověřené atributy a SHA současného katalogu/CSS, zachovávají kontrolu nezměněných součástí. `WorkspaceAssets` FAIL kvůli dřívější změně sdílené hlavičky vůči historickému baseline; ve srovnání obou variant se použije identická aktuální hlavička. Druhý běh: `WorkspaceAssets` na MariaDB 10.3 PASS, `PublicAccountAssets` stále FAIL na celém HTML přihlášení a `StableAssets` FAIL na celém HTML po přidání ikony. Přihlašovací srovnání nyní normalizuje pouze dva zdrojovým kontraktem ověřené atributy; stabilní assetový profil připravuje oba běhy z aktuálního UI a mění historickou strategii verzování. Třetí běh: `PublicAccountAssets` na 10.3 PASS, `WorkspaceAssets` na obou MariaDB PASS, `StableAssets` na 10.3 PASS, úplný PHPUnit a statické kontroly PASS; `StableAssets` na 11.4 FAIL až v kontrolním scénáři úmyslně rozbité fotografie, protože po sjednocení UI zmizel historický rozdíl CSP atributu. Varianta „before“ v syntetickém profilu nyní vrací přesně původní marker; běžné nové UI v obou variantách zůstává stejné. Čtvrtý běh na `32ff66fc`: 20/20 SUCCESS. Kombinovaný head `e1944ea7` po převzetí SEC02 také dokončil 20/20 SUCCESS.

## UI01 — katalog přetéká na mobilu

Reprodukce v produkci 1. 12. 2026: anonymně otevřít `/booking/eshop.php`, nastavit viewport 390×844, přejít na navigaci „Stránky produktů“ pod produkty. Původní kód zobrazil odkazy 1–19 v jediném řádku; `document.documentElement.scrollWidth=561`, poslední odkaz začínal na x=518. Žádné produkční zápisy. Příčina: smyčka přes všechny stránky a nezalamovaná `.pagination`.

Oprava: okno pěti čísel, první/poslední, výpustky, předchozí/další a zalamování. Syntetický katalog má 227 viditelných nabídek / 19 stran. Po opravě na první, desáté a devatenácté straně při 320, 360, 390, 768 a 1280 px: `scrollWidth=viewport`, skutečný `scrollX=0`, aktuální číselný odkaz má `aria-current="page"`. Prostřední strana má odkazy 1, 8–12, 19, předchozí a další; při `q=LOCALHOST&razeni=name&strana=10` kliknutí na další otevřelo stranu 11 a zachovalo oba parametry. [Snímek po opravě](pagination-after.png) používá pouze syntetické produkty. Živý postcheck po nasazení tento výsledek potvrdil na stránkách 1/10/19 při 320/390/1280 px.

## UI02 — neúplné automatické vyplňování účtu

Produkční Chromium hlásilo chybějící `autocomplete` pro rodičovské přihlašovací heslo a registrační identifikátor; zdrojové HTML je nemělo. Lokální oprava: přihlášení `username`/`current-password`, registrace `given-name`, `family-name`, `username`, `bday` a `tel`; obě nová hesla si ponechala `new-password`. Prohlížeč potvrdil atributy a funkční přepínač viditelnosti hesla. Formulář nebyl odeslán.

## UI03 — chybějící ikona webu

Produkční Chromium na veřejném webu požadovalo `/favicon.ico` s HTTP 404. Sdílený `appUiAssets()` nyní odkazuje na existující klubové PNG; místní HTTP 200, čistá konzole při otevření přihlášení a registrace. Test manifestu byl upraven tak, aby počítal jen pět verzovaných CSS/JS souborů, nikoli ikonu.

## Meze a nezaměněné signály

U klubového kalendáře při 768 px vykázal `documentElement.scrollWidth` vyšší hodnotu, ale skutečný posun stránky byl `scrollX=0`: jde o záměrný vnitřní vodorovný posuv sedmisloupcové mřížky, nikoli další chybu celého layoutu. Ověření na produkci bylo anonymní a čtecí. Přihlášené produkční UAT, fyzická zařízení, skutečná rezervace, registrace, objednávka/platba a další pracovní pozice jsou `NOT RUN`; provedené technické scénáře je nenahrazují.
