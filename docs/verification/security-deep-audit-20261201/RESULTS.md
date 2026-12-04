# SEC02 — průběžné výsledky, 1. 12. 2026

Základ: `origin/main` `a90c1cc9`; samostatná větev a worktree uvedené v [plánu](../../SECURITY_AUDIT_2026-11-08.md#sec02--hloubková-kontrola-současného-kódu-1-12-2026). Jde o kontrolu zdrojového kódu a místní syntetické testy; produkční penetrační test ani lidské UAT se tím nenahrazují.

| Kontrola | Výsledek |
| --- | --- |
| `composer audit --locked --format=json` | PASS: prázdné advisories a abandoned k 1. 12. 2026 |
| Porovnání `origin/main` a opravy SEC02-1 | PASS: původní AJAX kontroloval jen `trener_id`; nadřazené stránky měly `canAccess`; oprava ověřuje právo před prvním SQL čtením. Jde o kontrolu zdroje, nikoli produkční exploit. |
| Cílené PHPUnit `StaffWorkspaceRegistryTest`, `TrainingCalendarWiringTest` | PASS: 17 testů / 2378 assertions po závěrečném zpřesnění pořadí guardu. |
| Širší bezpečnostní PHPUnit filtr (role, session, rate limit, soukromé soubory) | PASS: 80 testů / 2887 assertions, 3 symlink testy SKIP na Windows. |
| `php tests/Support/AnonymousSweep.php` | PASS: 37 veřejných, 2 CLI, 266 chráněných tras, 0 chyb v izolovaném syntetickém serveru. |
| PHP syntaxe 5 změněných souborů | PASS |
| `composer validate --strict` | PASS |
| `php tools/check-php-style.php` | PASS: 0 z 5 změněných PHP souborů k opravě. |
| `php tools/check-current-docs.php`, JSON katalogu | PASS: 32 řádků CURRENT, 6227 lokálních odkazů, 0 chyb; JSON platný. |
| `git diff --check` | PASS. |
| PHPStan dotčených aplikačních souborů | PASS: žádné chyby. |
| `composer test`, `composer analyse` pro celý strom | NOT RUN do konce: obě kontroly skončily na limitu 300 s spouštěče Composeru; průběžně bez hlášeného FAIL, nikoli plný PASS. Rozhodující plné Linux CI po PR. |
| CI implementačního stromu `5d596241` | PASS: 11/11 kontrol [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564): [PHPUnit 2570 testů / 60882 assertions a unixové 3/45](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46743862731), MariaDB integrační smoke i čtecí profily na 10.3/11.4, PHPStan level 5/styl, docs a CodeQL. |
| Merge a deploy | PASS: PR #564 → `b7d8bc94`; společný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) na `94536963` SUCCESS. |
| Přihlášené produkční UAT | NOT RUN: skutečné odebrání práva trenéra ani oprávněná cesta koordinátora nebyly na produkci provedeny. |

Původní předání: commit `d4470bd7` a evidenční `5d596241` byly pushnuté na `codex/security-deep-audit-20261201`; v té době byl [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) připravený k revizi a změna ještě nebyla v `main`. Následující merge a vydání jsou zaznamenány níže.

## Společné produkční vydání 1. 12. 2026

[PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) byl sloučen do `main` jako `b7d8bc94`. Souběžně schválený UI [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) převzal SEC02, prošel 20/20 CI a byl sloučen jako `94536963`. Jediný chráněný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) tohoto SHA má `completed/success`: předlet, testy, ověřená záloha, migrace apply/check, aktivace a HTTP 200 smoke. `uat_schvaleno=false`, import kroužků přeskočen. Čtecí anonymní GET `/ajax_denny_rozvrh.php` a `/ajax_dostupnost_sportovist.php` po aktivaci vrátil HTTP 403 bez přístupu k rozvrhu nebo obsazenosti. To prokazuje anonymní ochranu, nikoli odvolání oprávnění již přihlášeného uživatele. Přihlášené UAT trenéra s odebraným právem a koordinátora je `NOT RUN`.

Čtecí audit zahrnul session revokaci a pracovní pozice, POST/CSRF vstupní body, dynamické SQL identifikátory, soukromé soubory a upload, webhooky/externí HTTPS volání, bezpečnostní hlavičky a `.htaccess`. Šlo o statický a regresní průchod současným stromem; neprokazuje úplné pokrytí všech rolí ani konfigurace hostingu. Původní SEC01 pro soukromé úložiště zůstává samostatným starším výsledkem.
