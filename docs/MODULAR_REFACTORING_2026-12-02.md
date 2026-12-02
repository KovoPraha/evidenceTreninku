# MODULAR-REFACTOR-01 — navazující refaktoring a optimalizace po modulech

Stav: **K OVĚŘENÍ (M1 implementován a místně ověřen; CI/produkce otevřené)**. Zahájeno 2. 12. 2026. Vlastník: Marek / vývoj EvidencePavel. Oprávnění: aktuální pokyn vlastníka provést autonomně refaktoring po modulech, spolupracovat se subagenty, dokumentovat a po testech nasazovat do produkce. Tento pokyn zahrnuje běžné vydání kódu; skutečné importy, hromadné zprávy, finanční transakce a provozní aktivace zůstávají samostatné operace. Registr: [MODULAR-REFACTOR-01](WORK_PLAN_CURRENT.md#modular-refactor-01--navazující-refaktoring-po-modulech-2-12-2026).

Výchozí větev `codex/modular-refactor-20261202`, izolované worktree `C:/Users/Marek/Documents/Codex/evidencePavel-modular-refactor-20261202`, base `origin/main` `ba39394c` po fetch 2. 12. 2026. Primární checkout je na starší rozpracované větvi a obsahuje cizí soubory; zůstává nedotčen. Aktuální release určuje výhradně [CURRENT](CURRENT_STATE.md). Předchozí [W6–W15](REFACTORING_CLOSURE_2026-10-30.md) byly technicky dokončeny a nasazeny; tato práce je nová navazující série podle současného kódu, nikoli opakování uzavřených vln.

## Cíl a způsob práce

Každý modul projde inventurou volajících a otevřených PR, měřením výchozího stavu, jediným omezeným řezem, paritním a negativním testem, CI, revizí, merge, chráněným produkčním workflow a čtecím postcheckem. V každé etapě se zvlášť zapíše implementace, CI, merge, deploy, aktivace a lidské UAT. Pokud měření neukáže přínos ani konkrétní zlepšení udržovatelnosti, kandidát se zamítne s důvodem. Pravidla oprávnění, transakcí, částek, historických snapshotů a URL se nemění bez samostatného plánu.

Subagenti souběžně provedli čtecí průzkum tří oblastí. Pro jednu realizovanou etapu pracuje implementátor v samostatné větvi/worktree, druhý agent provede nezávislou revizi invariantů a testů, hlavní agent integruje dokumentaci, CI, PR a release. Modulové změny se vydávají postupně; rozpracovaný další modul není součástí aktuálního nasazení. Názvy agentů jsou role v tomto běhu, nikoli trvalí vlastníci aplikace.

## Pořadí kandidátů

| Etapa | Rozsah a hypotéza | Ověření a rozhodnutí |
| --- | --- | --- |
| M1 — trenérské soupisky | `coachRosterAssignedTeams()` v `includes/coach_roster_read.php`: N samostatných `COUNT(DISTINCT ...)` pro N autorizovaných soupisek nahradit dávkami nejvýše 500 ID, vybraných živým autorizačním dotazem. Souhrn nabídky ponechat. | Počet dotazů pro počty N→`ceil(N/500)` při N>0; přesná parita pro 0/1/více soupisek, duplicitní a hraniční členství, revokaci oprávnění. `CoachRosterReadTest`, SQLite a MariaDB CI, čtecí HTTP. Otevřený PR #563 a starší plánovací práce nesmějí být přepsány. |
| M2 — seznam objednávek | V `shopOrderListForAccount()` se v jednom sestavení SQL dvakrát kontroluje sloupec `customer_status_id`; lokální výsledek použít pro projekci i JOIN. | Schématové probe 2→1 na volání a stejný výstup se sloupcem i bez něj; cílené integrační testy. Do writerů, plateb a účetnictví nezasahovat. Otevřít až po vyhodnocení M1. |
| M3 — bootstrap/autorizace | Statické mapy tras se mohou sestavovat opakovaně v jednom requestu. | Nejdřív profil a srovnání; pouze při doloženém přínosu navrhnout request-local cache statických map. Živá DB oprávnění a revokace session se nesmějí cachovat. |
| Další moduly | Rodiny, programy, sklad, finance, komunikace, importy, UI a provozní nástroje podle [doménové mapy](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md#4-rozsah-celé-aplikace-a-invarianta). | Po každém vydání znovu zvolit konkrétní úzké místo podle aktuálního profilu a otevřené práce; nepředjímat přepis bez důkazu. |

## Brána M1 a vydání

Před změnou změřit počet dotazů a zachytit dosavadní výstup na syntetických datech. Nová agregace musí obsahovat jen ID vrácená autorizačním dotazem, zachovat aktivní stav, `COUNT(DISTINCT sportovec_id)` a inkluzivní `valid_from`/`valid_to`. Prázdný seznam nesmí sestavit neplatné `IN ()`; u velkého seznamu ověřit limity parametrů nebo zvolit jinou bezpečnou strategii. Ověřit `php tools/check-current-docs.php`, `git diff --check`, syntaxi, cílené testy a čisté Linux CI. Po úspěchu aktualizovat výsledek v `docs/verification/modular-refactor-20261202/RESULTS.md`, sloučit PR a spustit `.github/workflows/deploy-production.yml` z přesného `main` SHA s `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`. Workflow má chráněné prostředí; případnou čekající lidskou bránu zaznamenat přesně. Po úspěchu zkontrolovat SHA, zálohu, migrace, HTTP a čtecí trenérskou trasu. Přihlášené produkční UAT je samostatný výsledek.

## Stav a další krok

Čtecí audit a výběr M1 dokončeny. M1 implementace převzata z oddělené větve `codex/modular-refactor-m1-coach-roster-20261202` (commit `4dead0a4`) do této větve jako `c889e4cc`; [místní výsledky](verification/modular-refactor-20261202/RESULTS.md) PASS, čisté Linux CI/PR/merge/deploy/UAT **NOT RUN**. Následuje PR, Linux CI a chráněné vydání s čtecím postcheckem; pak samostatné rozhodnutí o M2 podle naměřeného přínosu.
