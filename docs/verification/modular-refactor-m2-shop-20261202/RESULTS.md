# MODULAR-REFACTOR-M2 — průběžný protokol čtení vratek

Datum 2. 12. 2026, Europe/Prague. [Tematický plán](../../MODULAR_REFACTORING_2026-12-02.md#m2--dávkové-zobrazení-vratek-v-seznamu-objednávek), [registr](../../WORK_PLAN_CURRENT.md#modular-refactor-m2--čtení-vratek-v-seznamu-objednávek-2-12-2026).

| Kontrola | Výsledek | Důkaz / mez |
| --- | --- | --- |
| Čtecí inventura callpath | PASS | `booking/moje_objednavky.php` volá `shopOrderPaymentPresentation()` pro každý řádek; `accountingLedgerOrderRefundCoverage()` pro `paid`/`refund_required` provede 2 existence probe + 1 SUM/MAX. Detail objednávky používá stejnou původní jednotlivou funkci. |
| Syntetická SQLite baseline | PASS s mezí | 30 opakování skutečných helperů a `QueryProfilePdo`: 1/50/100 eligible objednávek → 3/150/300 SQL; medián 0,100/5,082/8,867 ms, p95 0,178/6,899/14,183 ms. Při 100: 20 partial, 60 refunded, 20 paid. Reprodukce v [syntetickém skriptu](../../../tests/Support/RefundCoverageBaseline.php): místní běh 1/50/100 → 3/150/300 SQL, medián 0,039/5,715/12,934 ms, p95 0,048/7,251/20,470 ms. Původní dočasný a verzovaný běh mají shodné počty/stavy; čas je proměnlivý. In-memory SQLite bez síťové latence, bez list SELECT/renderu; nejde o produkční odezvu. |
| Souběh kódu | PASS | `origin/main` `b0c55748` po #568; PR #563 neobsahuje dotčené PHP/test soubory, ale obsahuje společné docs. |
| M2 implementace, parita, MariaDB/HTTP | NOT RUN | Reprodukční baseline je verzovaná; před změnou doplnit paritní kontrakt obou účetních větví. |
| CI, PR, merge, deploy, aktivace, lidské UAT | NOT RUN | M1 vydání není důkaz M2. |
