# MODULAR-REFACTOR-M2 — průběžný protokol čtení vratek

Datum 2. 12. 2026, Europe/Prague. [Tematický plán](../../MODULAR_REFACTORING_2026-12-02.md#m2--dávkové-zobrazení-vratek-v-seznamu-objednávek), [registr](../../WORK_PLAN_CURRENT.md#modular-refactor-m2--čtení-vratek-v-seznamu-objednávek-2-12-2026).

| Kontrola | Výsledek | Důkaz / mez |
| --- | --- | --- |
| Čtecí inventura callpath | PASS | `booking/moje_objednavky.php` volá `shopOrderPaymentPresentation()` pro každý řádek; `accountingLedgerOrderRefundCoverage()` pro `paid`/`refund_required` provede 2 existence probe + 1 SUM/MAX. Detail objednávky používá stejnou původní jednotlivou funkci. |
| Syntetická SQLite baseline | PASS s mezí | 30 opakování skutečných helperů a `QueryProfilePdo`: 1/50/100 eligible objednávek → 3/150/300 SQL; medián 0,100/5,082/8,867 ms, p95 0,178/6,899/14,183 ms. Při 100: 20 partial, 60 refunded, 20 paid. Reprodukce v [syntetickém skriptu](../../../tests/Support/RefundCoverageBaseline.php): místní běh 1/50/100 → 3/150/300 SQL, medián 0,039/5,715/12,934 ms, p95 0,048/7,251/20,470 ms. Původní dočasný a verzovaný běh mají shodné počty/stavy; čas je proměnlivý. In-memory SQLite bez síťové latence, bez list SELECT/renderu; nejde o produkční odezvu. |
| Souběh kódu | PASS | `origin/main` `b0c55748` po #568; PR #563 neobsahuje dotčené PHP/test soubory, ale obsahuje společné docs. |
| M2 implementace a SQLite parita | PASS lokálně | První kód `7c13917a`, oprava kolace `58c24573`: 60 cílených testů / 975 tvrzení, PHPStan 5 dotčených souborů, syntaxe, styl a dokumentace PASS. SQLite BINARY/NOCASE case variant, issued doc/legacy, měna, cizí ID, chybějící tabulky, 0/1/50/100/200 objednávek pokryty. Dávkový coverage SQL count pro 1/50/100/200 = 3/3/3/3; změřený baseline pro 1/50/100 = 3/150/300. |
| Párové syntetické měření | PASS s mezí | Implementátor po opravě, 30 opakování SQLite: baseline 1/50/100 medián 0,025/1,801/4,925 ms; batch 0,054/0,773/1,943 ms. Jediná objednávka mírně pomalejší, 50/100 rychlejší. Paměťová SQLite a jiný běh mají jiné absolutní časy; produkční odezva a úplné vykreslení stránky NOT RUN. |
| Cílené MariaDB/HTTP ověření | NOT RUN v CI | Do CI matice přidán [syntetický smoke](../../../tests/Support/ShopRefundReadBatchMariaDbSmoke.php) obou verzí s case variant měny. Místní MariaDB na portu 3306 není dostupná. Nový helper má přímý HTTP GET 404 podle izolovaného ověření implementátora; živá produkční stránka M2 ještě neexistuje. |
| CI, PR, merge, deploy, aktivace, lidské UAT | NOT RUN | M1 vydání není důkaz M2. |
