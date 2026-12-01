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
| Současná změna platby a omluva/rezervace | PASS — syntetický dvouprocesový MariaDB smoke `ClubExternalPaymentMariaDbSmoke.php` na 10.3 i 11.4: nezapsané potvrzení blokuje omluvu, nezapsané zrušení blokuje kontrolu platby při rezervaci navazující náhrady; po commitu se vrátí nový stav. [CI běh 46682951226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682951226). |
| Nová účast bez fiktivní objednávky | PASS — `testOrderlessEnrollmentNeedsExistingActiveRosterAndDoesNotDuplicate`; bez aktivní soupisky odmítnuto, po ní účast s `NULL source_order_item_id`, opakování nevytvoří další řádek. |
| Migrace | PASS — `testMigrationPreservesExistingEnrollmentAndAllowsOrderlessOne`; dvojí běh, zachování vazby, nová null účast, foreign key check. MariaDB integrační smoke 10.3/11.4 v prvním CI běhu PASS. Produkční migrace NOT RUN. |

Příkazy: `php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Integration/ClubMakeupTest.php tests/Integration/ClubExternalPaymentTest.php --no-progress` → PASS 25/183; `composer validate --strict` → PASS; `composer style:check` → PASS (7 změněných PHP souborů); syntaxe změněných PHP souborů PASS. `php tools/check-current-docs.php` → PASS (30 řádků CURRENT, 6133 odkazů, 0 chyb). `php tests/Support/AnonymousSweep.php` → PASS (37 public, 2 CLI, 265 protected, 0 chyb). `git diff --check` PASS.

Stav dodání: implementováno lokálně a pushnuto jako `c5b9d543` v [draft PR #556](https://github.com/KovoPraha/evidenceTreninku/pull/556); automaticky testováno v uvedeném rozsahu; CI běží. Merge NOT RUN; produkční migrace a deploy NOT RUN; přihlášená praktická administrace NOT RUN. Před nasazením připravit konkrétní seznam účastí k jednotlivému potvrzení a samostatné schválení vlastníka. Neprovádět hromadný převod.

## První CI běh a oprava

První [běh PR #556](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46673568411) na `c5b9d543`: MariaDB integrační smoke 10.3 i 11.4 PASS včetně nové migrace; dokumentace a CodeQL PASS. Celý PHPUnit FAIL na staré docházkové fixture bez nového sloupce a na pevně vypsaném seznamu migrací. PHPStan FAIL kvůli nedeklarovanému typu `$pdo` v nové stránce. Opravy v `98d6a266`: cílené opakování `CoachAttendanceTest::testFinalAttendanceConsumesBookedMakeupAndCorrectionUpdatesIt` PASS (1/8), `AuthSecurityMigrationTest::testActualMigrationUpgradesIsolatedBaselineDatabaseAndIsIdempotent` PASS (1/94); [druhý CI běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46679384274) má dokumentaci, CodeQL a PHPStan PASS, ostatní úlohy ještě běží.

Dva výkonové profily prvního běhu skončily na `Incomplete or incomparable measurement environments`: starší připnutý snapshot má 350 tabulek/163 migrací, aktuální syntetický profil 363 tabulek/170 migrací. Porovnávače čekaly 6 nových migračních záznamů, sedmý je tato migrace. Očekávání upraveno na +7 ve třech porovnávačích. Na staženém syntetickém artefaktu `synthetic-read-pages-mariadb-11.4` z prvního běhu všechny tři porovnávací skripty PASS: `complete=true`, `domain_results_equal=true`, 9/6/9 případů a požadovaná HTML parita. Následný [celý CI běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682951226) na `4ac1362b` má 11/11 PASS včetně obou profilů čtení.

## Souběh na MariaDB

Po opravě čtení navazující platby v `clubMakeupCreditUsableOn()` přibyl dvouprocesový test ve workflow pro MariaDB 10.3 i 11.4. Oba kroky „Ověřit souběh externí platby s omluvou a rezervací náhrady“ v [běhu 46682951226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682951226) PASS. Test drží nezapsanou změnu účasti v první transakci, druhý proces čte skutečnou funkci omluvy nebo kontrolu rezervace; ověřuje čekání na zámek a konečný výsledek po commitu. Celé integrační joby PASS.

Po synchronizaci s `main` `6c63ea44` má [běh 46690121875](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46690121875) na `0a26ee38` 11/11 PASS; souběžný krok PASS na obou MariaDB verzích. PR #556 je slučitelný, zůstává draft; merge, produkční migrace/deploy a přihlášená praktická přejímka NOT RUN.

## Vydání po pokynu vlastníka

Pokyn „nasadit“ 1. 12. 2026: schválen merge a chráněné vydání kódu a migrace, bez automatického označení skutečných účastí. [Běh CI 46694054503](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46694054503) na `e7c9f913` po synchronizaci s `main` `001127b7`: 11/11 PASS, PR slučitelný. Merge NOT RUN; chráněný deploy NOT RUN; produkční migrace NOT RUN; produkční ověření NOT RUN; přihlášené UAT NOT RUN. Produkční seznam plateb k jednotlivému potvrzení dosud nepředán.

## Produkční vydání 1. 12. 2026

- Implementace: [PR #556](https://github.com/KovoPraha/evidenceTreninku/pull/556) sloučen po 11/11 PASS na headu `3e76d870` ([CI 46700922319](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46700922319)); merge v `main` `d515810c8c3ca0528ffb77e9a688155442289c0c` PASS.
- Chráněný [deploy 46704133646](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46704133646) z `main` na stejném SHA SUCCESS; vstupy `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`. Předletová kontrola bez varování PASS, lokální testy workflow PASS.
- Záloha PASS: ověřený výsledek `ok=true`, 403 tabulek a 64znakový SHA-256; soukromý klíč archivu zálohován. Migrace v připraveném release PASS: `ok=true`, `current=true`, `catalog_count=169`, `pending=[]` při apply i check. Obsahuje `20261201120000_makeup_external_payment.php`. Variabilní symboly před/po `unchanged=true`.
- Aktivace release PASS, krok importu produktů kroužků SKIPPED. Interní HTTP smoke PASS; nezávislé čtení `https://kis.kovopraha.cz/` HTTP 200 a `club_program_external_payments_admin.php` HTTP 302 na login.
- Přímý čtecí dotaz na aktivní `var/deployment.json` zvenku vrací HTTP 403 (chráněný soubor); shoda nasazeného SHA je doložena během workflow na přesném SHA, vytvořeným release a úspěšnou aktivací, nikoli nezávislým čtením manifestu po aktivaci.
- Přihlášené finanční UAT NOT RUN. Potvrzení jakékoli skutečné externí platby NOT RUN; žádný hromadný převod účastí. Dále potřebujeme konkrétní účasti a důkazy úhrady pro jednotlivá potvrzení.
