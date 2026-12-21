# KIS-UX-02

21. 12. 2026 · Marek a vývoj KIS · SCHVÁLENO / ROZPRACOVÁNO · codex/kis-ux-overeni-20261221 v evidencePavel-ux-20261221. Navazuje na [#663](RESULTS.md), [#660](../../UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) a sdílenou realizaci [#667](https://github.com/KovoPraha/evidenceTreninku/pull/667). Vlastník schválil realizaci, testování, zápis výsledků a koordinaci. Vydání základní větve řídí KIS-CESTY-02. Tento doplněk nemění přepínače ani produkční data.

V pořadí ověřit úplnost finančních úkolů, nákup kroužků a zboží, rezervace sportovišť, odpovědi rodiče a závodníka, provozní obsluhu a měření. Zachovat oprávnění a předchozí měsíční plány. Podmínkou je izolovaná databáze, místní prohlížeč a následně samostatná lidská přejímka podle scénářů obou auditů.

## Rozdělení práce

Základ d6d4f0f9 přebíráme přímo z #667, abychom nezdvojili dvě implementace. Původní codex/kis-ux-etapy-20261221 nezahrnovat do vydání. V prototypu prošla E1 (112 testů, 4 312 kontrol) i nákup dvou dětí v Chromium. Statická kontrola odkazu v E2 selhala v 1 ze 70 testů. Výsledky dále patří společné verzi. Další krok je ověření a doplnění finanční fronty pro placené lekce bez objednávky.

## E1

PASS · společná fronta #667, SQLite 2 testy a 25 kontrol včetně 199/200/201/2 000, stránkování, čekací listiny, vázané objednávky, opakování a ztráty role. Doplněna evidence celé přijaté platby samostatné individuální lekce s referencí, kontrolou částky pod zámkem a auditem, bez vystavení nového předpisu. V místní MariaDB opraven konflikt porovnání jmen. Chromium 390 px otevřelo hospodáři přes číslo rezervace právě jeden formulář. Produkční úhrada NOT RUN.

## E2

Chromium PASS na místním demu v 390 px. Katalog skladem → host, dvě položky za 498 Kč, nula odmítnuta. Přihláška vrací stejnou variantu, tři kroky a návrat zachovají adresu. Sourozenci A a B v košíku za 498 Kč. Nový test tests/Support/KisJourneys.cjs neodesílá objednávku. V PHP regresi 1 ze 105 selhal na textu vyhledávání, po doplnění zástupného textu UxJourneyWiringTest PASS 2 / 20. Celá regrese bude zopakována.

## E3

FAIL → PASS · společné rezervace vracely 500, protože popis stavu byl funkcí jiné stránky. Po opravě Chromium ověřilo posilovnu (i s kódem gym_ux), dvě rezervace dráhy, splatnost a detail objednávky 250 Kč. Zápisy dráhy kontrolují kontext, storno lekce ověřuje i původní stav a úhradu v UPDATE. U uhrazené lekce vede odkaz na řešení s klubem, peníze se nevracejí automaticky. PHPUnit 40 / 487 PASS.

## E4

PASS · rodič s filtrem dítěte i závodník přešli na vlastní existující odpověď s revizí. V prázdném měsíci zůstává další měsíc. Původně odkaz na vypnutou nástěnku vedl na 503, nyní zmizí u obou rolí. Neznámé dítě nepředstírá prázdný program. PHPUnit 41 / 509 včetně změny odpovědi v souběhu. Bez zásahu do měsíčního plánování nebo skutečné docházky.

## E5

Místní průchod 11 pozic, 59 otevření ve dvou šířkách. Čtyři přímé pokusy o vypnutou nástěnku skončily 403 podle nastavení. FAIL → PASS · trenérovi selhalo řazení přes alias agregace (MariaDB 1247), nyní přímý výraz. Štítek přepínání pozic přesahoval na 488 px a akce lekce na 450 px při šířce 390 px, po zalomení zůstávají uvnitř okna. Chromium PASS pro detail lekce i dohledání ve financích, povinný doklad a potvrzení. Formulář úhrady patří na záložku plateb vedle objednávek. Přijetí či zamítnutí rezervace nehlásí úspěch při nulovém počtu změn.
