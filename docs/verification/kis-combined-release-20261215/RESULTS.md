# Společné vydání KIS – 15. 12. 2026

Vlastník schválil merge a produkční nasazení #626 i #627, bez aktivace nové nástěnky, skutečné pošty, finančních změn a automatického naplnění mapy. [Nástěnka](../../KIS_NASTENKA_2026-12-15.md), [subjekty](../../KIS_MULTI_SUBJECT_2026-12-15.md), [rozhodnutí](../../DECISION_LOG.md#d2026-12-15-kis-combined-release).

## Evidenční a validační výsledky

| Fáze | Výsledek |
|---|---|
| #627 / subjekty | MERGED 0ec0bd023744279c7fbf4b5f31c1ce7c7f48be23; [main CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49590184811), [PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49590184838), [docs](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49590184725) PASS. |
| #627 produkce | [Nasazení 49596519905](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49596519905) SUCCESS. Záloha, migrace/check (pending []), VS, aktivace, HTTP, ochrana správce PASS; import kroužků SKIPPED. Živý GET club_subjects_admin.php z jiné pracovní pozice odmítnut, vyžaduje Registrář členů a KIS. Přihlášená přejímka registráře, mapování a osoby NOT RUN. |
| Konflikt #626 a #627 | PASS: přesná rekonstrukce 79 vstupních Git blobů v izolovaném lokálním klonu. Zachovány obě migrace, evidence a zálohování; přesné historické delty +14 tabulek/+2 migrace v součtu. Lokální 53 SQLite, PHPUnit 25/3092, 20 HTTP nástěnky, HTTP pilot subjektů, PHP lint 13 PHP, dokumentace a diff-check PASS. |
| #626 společné CI | [Testy 49600055994](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49600055994), [PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49600055970), [JS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49600055993), [docs](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49600056142) PASS. Head bfe46c2d, Git tree 7a594a90f0682884b537fc47677210b7e868e7af. |
| #626 merge | MERGED 43cd010fcbb64d5d5197495676dcf926fc5d0b90; kontrola 58/58 změněných blobů proti místnímu integrovanému stromu PASS. [Main docs](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49603269557), [main PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49603269475) PASS, [main Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49603269330) při incidentu stále běží. |
| #626 deploy | FAIL [49604232311](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49604232311), přesný SHA 43cd010f. Spuštěno souběžně mimo tento postup (prohlížeč pro další ruční spuštění odmítl přístup; duplicitní běh nebyl iniciován). Testy a syntax, SSH preflight, ověřená produkční záloha, příprava releasu, snapshot VS před migrací PASS. Aplikace migrací FAIL; ověření VS po migraci, aktivace, import, produkční HTTP a ověření správce SKIPPED. Vyčištění dočasné konfigurace PASS. |

## Incident – migrace nástěnky

17:40:21 UTC / 18:40:21 SEČ: migrační výstup je pouze `ok=false, current=false, reason=migration_error`. `bin/migrate.php` vypisuje konkrétní výjimku jen do serverového PHP error logu, proto přesná příčina NOT VERIFIED. Produkční migrátor nezakazuje chybějící menší (dřívější) ID, ale kontroluje všechny existující checksumy a neznámá ID; číslo migrace samo není prokázanou příčinou. Aditivní DDL v MariaDB může být částečně provedeno i bez ledger řádku, nelze tvrdit že DB je nezměněna.

Poslední prokázané aktivované vydání 0ec0bd02 obsahuje subjekty; 43cd010f aktivace SKIPPED. Neopakovat deploy, neoznačit novou migraci za aplikovanou, neodstraňovat tabulky, nespouštět obnovu ani neměnit již aplikovaný checksum bez skutečných důkazů. Neaktivovat nástěnku/poštovní frontu. Fyzické UAT a nový podepsaný APK NOT RUN; SDK/JDK nejsou v místním prostředí.

### Bezpečný další krok (čtecí diagnostika)

Vyžádat pouze sanitizovaný konkrétní řádek `migrate.php:` ze serverového PHP error logu kolem 18:40:21 SEČ, bez osobních údajů, tajemství, názvu DB a konfigurace. Pokud log není dostupný, v administraci hostingu nebo chráněným read-only diagnostickým postupem použít pouze následující metadata (ne export produkčních řádků):

```sql
SELECT VERSION() AS server_version;
SELECT TABLE_NAME, ENGINE, TABLE_COLLATION
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND (TABLE_NAME IN ('oznameni','oznameni_targets','sportovci','club_teams','roster_messages')
       OR TABLE_NAME LIKE 'announcement_board%')
ORDER BY TABLE_NAME;
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND ((TABLE_NAME IN ('oznameni','sportovci','club_teams','roster_messages') AND COLUMN_NAME='id')
       OR TABLE_NAME LIKE 'announcement_board%')
ORDER BY TABLE_NAME, ORDINAL_POSITION;
SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'announcement_board%'
ORDER BY TABLE_NAME, CONSTRAINT_NAME, ORDINAL_POSITION;
SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'announcement_board%'
ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX;
SELECT id, checksum
FROM evidence_schema_migrations
WHERE id IN ('20261215140000_kis_announcement_board','20261215180000_club_subject_memberships')
ORDER BY id;
```

Porovnat přesný typ podpisu FK a engine existujících tabulek, přítomnost nových tabulek, indexů a evidence migrace s definicí `20261215140000_kis_announcement_board.php`. Hypotéza rozdílu historického produkčního schématu vůči syntetickému InnoDB není zatím potvrzena. Teprve podle důkazu navrhnout minimální kompatibilní opravu a replikaci odpovídajícího schématu na izolované MariaDB; bezpečný opakovaný deploy až po CI a po ověření případného částečného DDL. Nenasazovat diagnostiku automaticky.

- Po incidentu 15. 12. 2026 dokončeno i celé [main CI 49603269330](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49603269330) PASS, včetně MariaDB 10.3/11.4. Na produkční migraci to nic nemění: FAIL a aktivace SKIPPED.

- Další ručně spuštěný [produkční běh 49604804159](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49604804159) pro 43cd010f je CANCELLED; seznam jobs je prázdný. Migrace, aktivace a postcheck NOT RUN v tomto běhu. Nejde o nové úspěšné vydání ani o diagnostický výsledek; původní blokátor trvá.

## Obnova vydání

[PR #629](https://github.com/KovoPraha/evidenceTreninku/pull/629) po zelených kontrolách sloučen na 1a203c5d. Při převzetí žádný další úspěšný deploy. Log Actions neposkytl SQLSTATE, přímý přístup k logu ze stanice není k dispozici. Chráněná sonda nejprve zkusí z PHP logu za minutu incidentu vybrat jen kódy a známé jméno tabulky, poté SELECT metadat a obou záznamů ledgeru. Před spuštěním sondy výsledky NOT RUN.

Akceptace po diagnóze zahrnuje izolovanou reprodukci, nové i částečné schéma, opakování a verify, FK, ledger včetně subjektů, zálohu a obnovu, regrese KIS a widgetů, celé CI a merge, chráněný deploy se zálohou, kontrolou VS, aktivací releasu, HTTP a čtecím postcheckem.

### Ověření diagnostiky

[PR #630](https://github.com/KovoPraha/evidenceTreninku/pull/630) merged c724bf70, [Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49615945368), [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49615945507), dokumentace i CodeQL PASS. Lokálně MariaDB 10.4.32 se syntetickým logem PASS pro redakci, odlišné znaménko PK, FK a neúplné DDL. Nástěnka SQLite 53, MariaDB 55, HTTP 20, PHPUnit 25/3092 + widget 3/39, Scriptable, HTTP pilot subjektů, obnova 378 tabulek a privátních souborů PASS. Vše pouze synteticky.

[První běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49619160060) FAIL před čtením. Hosting odmítl parametry PHP. Další krok je běh souboru podle ověřené diagnostiky profilu, včetně ověření metadat subjektů pro následný postcheck. Příčina migrace stále neznámá.

### Doložená příčina

[PR #631](https://github.com/KovoPraha/evidenceTreninku/pull/631) merged 0f348afd po [CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49619638974). [Diagnostika 49622481031](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49622481031) PASS, [report před opravou](before.json). Serverový PHP log 15. 12. v minutě incidentu obsahuje pro announcement_board HY000 / 1005 / errno 150. MariaDB 10.3.39, rodiče InnoDB. První DDL má jediný FK z announcement_id INT na oznameni.id INT UNSIGNED. Ostatní rodiče odpovídají. 0/7 nových tabulek, žádný řádek migrace nástěnky. Subjekty 7/7, ledger odpovídá Git blobu. Stav přepínače v CLI false.

Před opakováním ověřit na syntetické kopii typů původní chybu, neúplné DDL, opakování, referenční integritu, checksumy a CI. Před nasazením zachovat dosavadní podmínky.

### Oprava a izolovaná regrese

Nová [přípravná migrace](../../../migrations/20261215135959_announcement_unsigned_keys.php) se řadí před 140000 a nevytváří další vlastněnou tabulku. Pro INT UNSIGNED založí šest tabulek s odpovídajícím announcement_id, prověří typ, povinné hodnoty ID, unikátní klíče a vazby RESTRICT. Pro INT nevytváří žádné tabulky. Původní 140000 doplní chybějící tabulky a sekundární indexy. Staré soubory i runner beze změny. Tři historická srovnání očekávají přesně o jeden migrační záznam více.

[Regresní test](../../../tests/Support/AnnouncementBoardMigrationSmoke.php) na MariaDB 10.4.32 PASS. Se subjekty aplikovanými jako první původní migrace reprodukuje 1005/150 na unsigned. PASS čistý signed, historický unsigned, přerušení po třech tabulkách, odmítnutí nekompatibilní tabulky, kontrola stávajících cílů, replay/verify, checksumy, nedotčené subjekty, 10 FK a odmítnutí sirotka i mazání rodiče. Další lokální běh 55 kontrol nástěnky na unsigned s přípravou PASS, cílený PHPUnit 41/3175 PASS. Zálohovací test nově používá unsigned, lokální záloha a obnova 378 tabulek PASS včetně souborů. Vydání zatím NOT RUN.

### Integrace

[PR #632](https://github.com/KovoPraha/evidenceTreninku/pull/632) z codex/kis-board-fix-20261215 (a92ff8ae) všech 12 kontrol PASS. [Testy včetně MariaDB 10.3/11.4](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49623767949), [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49623767966), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49623767909), [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49623753351). Lokálně lint 7/7, plný PHPStan, styl, kontrola dokumentace a diff PASS. Merge d13bad8ec1d48e5c68a83365ed5a136a8a1f6d16 má stejný Git tree 284b9ef187a02886322876e8b6a38d814880ad28. Před nasazením veřejný index 200, správa subjektů a oznameni.php 302 na přihlášení, widgety 303, booking/oznameni.php 404.

### Kontroly před vydáním

Main PASS pro [Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49626680616), [PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49626680703), [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49626680622) a [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49626677162). [Opakované čtení před deployem](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49628408407) PASS. Proti before.json se liší jen čas a SHA sondy. Žádné jiné nasazení od incidentu. [Vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49628554381) spuštěno na d13bad8e s NASADIT, importovat_krouzky=false, uat_schvaleno=false.

### Výsledek nasazení a čtecí kontroly

[Produkční workflow 49628554381](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49628554381) pro d13bad8ec1d48e5c68a83365ed5a136a8a1f6d16 SUCCESS. [Kontrola 49629557385](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49629557385) PASS. [Metadata před](before.json) a [po](after.json) obsahují jen vybrané definice a migrační checksumy. Položka incident v obou souborech hledá výhradně původní chybu v minutě 18:40 SEČ.

| Rozsah | Výsledek |
|---|---|
| Produkční záloha | Vytvoření a ověření PASS před DDL. Obnova zkoušena izolovaně, produkční obnova NOT RUN. |
| Migrace | Apply 20:36:28 a následný check 20:36:30 SEČ PASS. Oba výstupy mají current=true, catalog_count=180 a pending=[]. Ledger 140000 a 180000 souhlasí s SHA-256 souborů z Git, původní řádek subjektů nezměněn. |
| Schéma | 7/7 tabulek InnoDB, 6× announcement_id INT UNSIGNED. PK, unikátní klíče, tři sekundární indexy a 10 FK RESTRICT s typy shodnými s rodiči PASS. Metadata všech pěti rodičů shodná. Přípravu 135959 dokládá úspěch úplného checku, sonda vybírá přímo jen dvě původní ID. |
| VS a vydání | Kontrola proti otiskům před migrací ok=true a unchanged=true PASS. Kontrola zdravotního indexu, správce před i po, aktivace releasu, ochrana klíče archivu a úklid PASS. Import SKIPPED. HTTP z runneru 200. |
| Čtecí ověření | Nezávislý anonymní GET index.php 200, club_subjects_admin.php a oznameni.php 302 na přihlášení, booking/widgety.php 303, nová booking/oznameni.php 303. Sonda potvrdila vypnutý přepínač v PHP CLI. |
| Subjekty | Všech 7 tabulek InnoDB přítomno. Git porovnání 0ec0bd02…d13bad8e beze změn správy subjektů, služeb členství, pilotu a migrace. Oprávnění, čtení, export a doménové scénáře PASS v izolaci. Přihlášená produkční přejímka registráře NOT RUN. |

Rozsah opravy a technického nasazení uzavřen. Aktivace nástěnky, skutečná pošta a oznámení, ruční mapa, členské a finanční změny, fyzická přejímka widgetů a vydání APK mimo rozsah. Další krok vlastníka je samostatné rozhodnutí o pilotu. [Aktuální stav](../../CURRENT_STATE.md).

## Aktivace pro testování

16. 12. 2026 · Marek schválil zapnutí nástěnky na produkci pro testování. Samostatná změna konfigurace bez nasazení aplikace a migrací. Ověřit v chráněném workflow z main dostupnost aplikace a sedmi tabulek, prázdnou frontu nástěnky před prvním zapnutím, soukromou zálohu, změnu jediného přepínače, skutečnou funkci announcementBoardEnabled v novém procesu a anonymní HTTP kontroly. Bez obsahu oznámení, vytvoření zprávy, spuštění pošty nebo změny oprávnění. Lidská přejímka je samostatná.

[Čtecí výchozí stav 49822493013](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49822493013) PASS, 7 tabulek, CLI vypnuto. Lokální PHP lint, styl, BoardActivationTest 4/20, nástěnka 53 SQLite a 20 HTTP scénářů PASS. Nástroj používá chráněné prostředí production, existující SSH a potvrzení ZAPNOUT-NASTENKU. Pro vypnutí po samostatném pokynu slouží VYPNOUT-NASTENKU. Při změně ověřuje privátní kopii konfigurace a před atomickou výměnou kontroluje souběh. Ověření čte aplikační funkci v novém procesu.

### Výsledek aktivace 16. 12. 2026

[PR #634](https://github.com/KovoPraha/evidenceTreninku/pull/634) sloučen na c2649ec6 po 12/12 kontrolách včetně [testů](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49823249673) a [PHPStan](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49823249811). Aplikace zůstala na d13bad8e. [Aktivace v production](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49826306585) PASS 15:58 SEČ. Před zapnutím žádná plánovaná zpráva ani čekající nebo zpracovávaný příjemce nové nástěnky. Ověřená neveřejná záloha konfigurace, změna přepínače, skutečná funkce announcementBoardEnabled v novém procesu vrátila true, úklid PASS.

[Nezávislé čtení 49826472555](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49826472555) PASS. Proti výchozí kontrole 49822493013 se liší pouze čas, SHA nástroje a board_enabled_cli z false na true. Všech sedm tabulek, metadata rodičů, oba sledované checksumy a tabulky subjektů shodné. Anonymní HTTP kontroly PASS pro index 200, správu a starší oznámení 302 na přihlášení, členskou nástěnku 303 na přihlášení a API widgetu 401. Prohlížeč zobrazil přihlášení do KIS. Přihlášená přejímka, publikace, rozesílka a fyzické widgety NOT RUN. Nebyl spuštěn poštovní worker ani vytvořeno oznámení.

Pro první ověření lze ve [správě](https://kis.kovopraha.cz/announcement_board_admin.php) ponechat vypnutou volbu „Současně odeslat e-mail příjemcům“ a použít „Uložit koncept a zobrazit náhled“. Koncept se uloží do produkce. Zveřejnění vyžaduje samostatné potvrzení a zasáhne skutečné příjemce. [Členská nástěnka](https://kis.kovopraha.cz/booking/oznameni.php) zobrazuje zprávy podle přihlášené identity.

## Návod pro testery nástěnky

16. 12. 2026 · [Postup pro web, iOS a Android](../../TESTER_KIS_NASTENKA_2026-12-16.md) včetně vyplnitelného PDF a přílohy KOLO 27. Ověření se týká přípravy podkladů.

- PASS · Postup porovnán se správou, členským seznamem a detailem, párováním a oběma klienty. Při testu stejného účtu zkontrolovat náhledy před prvním otevřením detailu.
- PASS · [Produkční skript iOS](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js) odpovídal d13bad8e, SHA-256 `20cd6027feffb842f71bd8e209248030d95eb48656280bed18c3aed1d1a44ed7`. Aktuální skript ukazuje tečku u nepřečtené zprávy.
- PASS · [Vydání Androidu 0.1.1](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49139582344) vychází z c8675f58. Porovnání zdrojů Androidu s d13bad8e ukázalo pozdější doplnění tečky. U verze 0.1.1 se přečtení ověřuje na webu.
- PASS · Vizuální kontrola šesti stran, testovací přílohy a zkušebně vyplněného formuláře. Kontrola šesti záložek, cílů 12 odkazů a zpětného načtení hodnot všech 16 polí po uložení kopie. Distribuovaný formulář je prázdný.
- NOT RUN · Přihlášená správa, skutečné doručení, oprávnění příjemců, čtenost, archiv a fyzický iPhone a Android. Při přípravě návodu nevzniklo žádné oznámení, párování ani e-mail.
