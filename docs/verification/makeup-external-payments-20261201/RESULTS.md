# MAKEUP-EXTERNAL-PAYMENT-01 — ověření 1. 12. 2026

Prostředí: izolovaný worktree `codex/makeup-external-payments-20261201` z `origin/main` `ccd9df68`; PHP 8.2.12, PHPUnit 11.5.56, syntetická SQLite `:memory:`. Produkční data ani účty nebyly změněny. [Plán](../../MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md).

| Scénář | Výsledek a důkaz |
| --- | --- |
| Platba KIS, včasná omluva | PASS — stávající `ClubMakeupTest`, 21 testů / 164 assertions. |
| Externí potvrzení, včasná omluva | PASS — `testExternalPaymentRequiresActiveEnrollmentAndTimelyExcuse`; aktivní účast + externí potvrzení dává nárok. |
| Aktivní, ale nezaplacená účast | PASS — stejný test: bez e-shopové částky i externího potvrzení `unpaid`. |
| Potvrzená platba, neaktivní účast | PASS — stejný test: žádný nárok. |
| Pozdní omluva | PASS — stejný test: žádný nárok po lhůtě. |
| Potvrzená platba, dítě skutečně přítomné | PASS — `testExternalAndKisPaymentDoNotDuplicateCreditAndAttendanceStillWins`; přítomnost nevytvoří kredit. |
| Zrušení potvrzení a další nároky | PASS — `revoked` zablokuje nové nároky; zápisová služba vyžaduje důvod a audit. |
| Externě placené první/navazující pololetí | PASS — `testExternalContinuationAndOldCreditsArePreservedAfterRevocation`; navazující externí platba dovolí čerpání, zrušení jej do budoucna zablokuje. |
| KIS i externí potvrzení, bez duplicit | PASS — stejný kombinovaný test uzavře zdrojový trénink opakovaně a najde jediný kredit. |
| Rodič/sportovec nemůže potvrzovat | PASS — `testParentOrAthleteCannotConfirmPayment`; služba vyžaduje aktivního trenéra s finanční pozicí. Stránka používá přihlášení, pracovní pozici a CSRF; HTTP anonymní sweep níže. |
| Audit změn | PASS — `testFinanceManagerConfirmsCorrectsAndRevokesWithAudit`, časy/správce/reference v účasti a tři auditní události. |
| Stávající kredity a rezervace | PASS pro zachování kreditu po odvolání v `testExternalContinuationAndOldCreditsArePreservedAfterRevocation`; existující rezervace se zápisem potvrzení nemění (bez mutace této tabulky). |
| Současná změna platby a omluva/rezervace | NOT RUN na MySQL/MariaDB; kód zapisuje v transakci se zámkem účasti a čtení nároku v MySQL transakci používá `FOR UPDATE`. Syntetická SQLite neověří skutečné souběžné zámky InnoDB. |
| Nová účast bez fiktivní objednávky | PASS — `testOrderlessEnrollmentNeedsExistingActiveRosterAndDoesNotDuplicate`; bez aktivní soupisky odmítnuto, po ní účast s `NULL source_order_item_id`, opakování nevytvoří další řádek. |
| Migrace | PASS — `testMigrationPreservesExistingEnrollmentAndAllowsOrderlessOne`; dvojí běh, zachování vazby, nová null účast, foreign key check. Produkční MySQL migrace NOT RUN. |

Příkazy: `php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Integration/ClubMakeupTest.php tests/Integration/ClubExternalPaymentTest.php --no-progress` → PASS 25/183; `composer validate --strict` → PASS; `composer style:check` → PASS (7 změněných PHP souborů); syntaxe změněných PHP souborů PASS. `php tools/check-current-docs.php` → PASS (30 řádků CURRENT, 6133 odkazů, 0 chyb). `php tests/Support/AnonymousSweep.php` → PASS (37 public, 2 CLI, 265 protected, 0 chyb). `git diff --check` PASS.

Stav dodání: implementováno lokálně; automaticky testováno v uvedeném rozsahu; PR/CI NOT RUN; merge NOT RUN; produkční migrace a deploy NOT RUN; přihlášená praktická administrace NOT RUN. Před nasazením připravit konkrétní seznam účastí k jednotlivému potvrzení a samostatné schválení vlastníka. Neprovádět hromadný převod.
