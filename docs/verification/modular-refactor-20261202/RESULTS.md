# MODULAR-REFACTOR-01 — průběžné ověření

Datum 2. 12. 2026, Europe/Prague. [Plán](../../MODULAR_REFACTORING_2026-12-02.md); [registr](../../WORK_PLAN_CURRENT.md#modular-refactor-01--navazující-refaktoring-po-modulech-2-12-2026).

| Kontrola | Výsledek | Důkaz / mez |
| --- | --- | --- |
| Fetch a výchozí strom | PASS | `origin/main` `ba39394c`; izolované worktree. Primární checkout a jeho cizí WIP beze změny. |
| Tři čtecí audity | PASS | M1 coach roster N dotazů na počty; M2 dvojí schema probe obchod; M3 auth statické mapy bez doloženého přínosu. Vlny W6–W15 již technicky uzavřeny. |
| M1 baseline a paritní test | PASS | Syntetický SQLite fixture: 2 autorizované soupisky = 2 vykonané COUNT dotazy před změnou, 1 po změně. Test 501 soupisek = 2 dávky COUNT (502 a 3 parametry). Testy pokrývají 0/1/více týmů, revokaci, distinct a obě inkluzivní hranice. Nabídky nejsou součástí tohoto měření. |
| M1 implementace a lokální testy | PASS | `c889e4cc`; PHPUnit `CoachRosterReadTest` 10 testů / 38 assertions, PHPStan dotčených souborů bez chyb, PHP lint obou souborů, `composer validate --strict`, kontrola stylu, `php tools/check-current-docs.php` 0 chyb a `git diff --check`. Nezávislá read-only revize autorizačních invariantů PASS. |
| Linux CI, MariaDB a HTTP | NOT RUN | Před merge ověřit v čistém CI; místní SQLite není důkaz MariaDB ani prohlížeče. |
| PR, merge, produkční deploy a čtecí postcheck | NOT RUN | Produkce stále na posledním doloženém vydání v CURRENT. |
| Přihlášené/lidské produkční UAT | NOT RUN | Technický postcheck jej nenahrazuje. |
