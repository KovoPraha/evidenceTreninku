# MODULAR-REFACTOR-01 — průběžné ověření

Datum 2. 12. 2026, Europe/Prague. [Plán](../../MODULAR_REFACTORING_2026-12-02.md); [registr](../../WORK_PLAN_CURRENT.md#modular-refactor-01--navazující-refaktoring-po-modulech-2-12-2026).

| Kontrola | Výsledek | Důkaz / mez |
| --- | --- | --- |
| Fetch a výchozí strom | PASS | `origin/main` `ba39394c`; izolované worktree. Primární checkout a jeho cizí WIP beze změny. |
| Tři čtecí audity | PASS | M1 coach roster N dotazů na počty; M2 dvojí schema probe obchod; M3 auth statické mapy bez doloženého přínosu. Vlny W6–W15 již technicky uzavřeny. |
| M1 baseline a paritní test | PASS | Syntetický SQLite fixture: 2 autorizované soupisky = 2 vykonané COUNT dotazy před změnou, 1 po změně. Test 501 soupisek = 2 dávky COUNT (502 a 3 parametry). Testy pokrývají 0/1/více týmů, revokaci, distinct a obě inkluzivní hranice. Nabídky nejsou součástí tohoto měření. |
| M1 implementace a lokální testy | PASS | `c889e4cc`; PHPUnit `CoachRosterReadTest` 10 testů / 38 assertions, PHPStan dotčených souborů bez chyb, PHP lint obou souborů, `composer validate --strict`, kontrola stylu, `php tools/check-current-docs.php` 0 chyb a `git diff --check`. Nezávislá read-only revize autorizačních invariantů PASS. |
| Linux CI | PASS | [PR #567](https://github.com/KovoPraha/evidenceTreninku/pull/567), revize `6640d7a2`: 11/11 kontrol PASS včetně PHPUnit, PHPStan/stylu, docs, CodeQL, MariaDB integračních smoke 10.3/11.4 a čtecích profilů 10.3/11.4. Cílené roster paritní testy jsou SQLite; obecné MariaDB běhy tuto funkci přímo netestují. |
| PR a merge | PASS | PR #567 sloučen 2. 12. jako `e3bc3db06be2d5c1dff673220f4e44d0ad21aed9`; otevřený PR #563 nebyl přepsán. |
| Produkční deploy | PASS | [Běh 46980472589](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46980472589) na přesném `e3bc3db0` SUCCESS. Kroky: ověřená produkční záloha, migrace, zachování VS, aktivace, HTTP smoke a odstranění kopie konfigurace SUCCESS; založení produktů kroužků SKIPPED (`importovat_krouzky=false`), `uat_schvaleno=false`. |
| Nezávislý čtecí produkční postcheck | PASS s mezí | `curl.exe` GET `https://kis.kovopraha.cz/` → HTTP 200; anonymní GET `/moje_soupisky.php` → 302 na `/login.php`. Bez přihlášení nelze tímto testem spustit dotčený dávkový dotaz ani prokázat dobu načtení trenérské stránky. |
| Přihlášené/lidské produkční UAT | NOT RUN | Technický postcheck jej nenahrazuje. |
