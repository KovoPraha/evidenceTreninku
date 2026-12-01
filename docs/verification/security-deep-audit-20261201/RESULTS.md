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
| Merge, deploy, aktivace, produkční UAT | NOT RUN |

Předání: commit `d4470bd7` a evidenční `5d596241` pushnuté na `codex/security-deep-audit-20261201`, [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) připravený k revizi. Tento záznam CI je pro `5d596241`; následující čistě dokumentační commit spustí nové kontroly. Žádná změna dosud není v `main`.

Čtecí audit zahrnul session revokaci a pracovní pozice, POST/CSRF vstupní body, dynamické SQL identifikátory, soukromé soubory a upload, webhooky/externí HTTPS volání, bezpečnostní hlavičky a `.htaccess`. Šlo o statický a regresní průchod současným stromem; neprokazuje úplné pokrytí všech rolí ani konfigurace hostingu. Původní SEC01 pro soukromé úložiště zůstává samostatným starším výsledkem.
