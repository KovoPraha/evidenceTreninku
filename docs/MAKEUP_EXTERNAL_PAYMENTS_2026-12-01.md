# MAKEUP-EXTERNAL-PAYMENT-01 — externě uhrazené kroužky

Stav: K OVĚŘENÍ (1. 12. 2026). Vlastník: Marek/klub; realizace: vývoj KIS. Větev `codex/makeup-external-payments-20261201`, samostatný worktree z `origin/main` `ccd9df68`. Rozsah oprávnění: implementace, lokální syntetické ověření a PR; žádný produkční zápis, migrace, nasazení ani úprava skutečných účastí.

## Zjištěný stav a příčina

`clubMakeupExcuseEntitlement()` i uzavření docházky vyžadují aktivní `club_program_enrollments` propojené s kladnou položkou `shop_order_items`. Obdobně se platba znovu ověřuje pro navazující pololetí a opravu docházky. `training_rsvp.php` při omluvě ukládá rozhodnutí a zdroj účasti. Schéma účasti dnes vyžaduje `source_order_item_id`; u sportovce placeného jinde proto může účast pro tento účel úplně chybět. Aktivní členství ani pouhá soupiska platbu nedokládají. Historické nároky, rezervace a kredity mají vlastní tabulky a unikátní klíč zdrojový trénink + sportovec.

## Návrh a dopad do dat

- Nová migrace povolí `NULL` v `source_order_item_id` pro samostatnou externí účast. Stávající řádky ani objednávky se nemění. Externí účast vznikne jen pro existující aktivní zařazení do příslušné soupisky, konkrétního sportovce a nabídky; správce uvede rozsah platnosti a doložitelnou referenci.
- Samostatné potvrzení bude u účasti s příznakem, časem, administrátorem a volitelnou externí referencí/poznámkou. Historie změn zůstane v `club_program_enrollment_events` jako audit; identifikátor dokladu/VS je volitelný text. Žádné automatické hromadné naplnění.
- Společný predikát „placená účast“ bude znamenat kladnou položku e-shopu **nebo** platné externí potvrzení. Ve všech cestách náhrad zůstane požadavek na aktivní a časově platnou účast, pravidla, lhůtu, uzavření docházky, nepřítomnost a jedinečnost kreditu. Externí potvrzení samo kredit nevytváří.
- Zrušení potvrzení blokuje **nové** nároky a navazující převod od okamžiku zrušení. Již založené omluvy, kredity, rezervace a čerpání se nemění zpětně; případná oprava historie vyžaduje samostatný zdokumentovaný postup. Současné změny potvrzení a omluvy se serializují zámkem účasti v transakci.

## Varianty a rozhodnutí

Fiktivní objednávka by zkreslovala e-shop a účetnictví. Odvození z členství/soupisky by považovalo nezaplacené děti za zaplacené. Proto se volí samostatná účast a explicitní auditované potvrzení. Produkční data se nepřevádějí automaticky; administrátor určí jednotlivé účasti po kontrole skutečné platby. Rozhodnutí je zaznamenané v `DECISION_LOG.md`.

## Akceptace a další krok

Pokrýt automatickými testy KIS, externí, neplacenou/neaktivní účast, pozdní omluvu, přítomnost, zrušení, navazující pololetí, dvojí evidenci bez duplicity, přístup rodiče/sportovce, audit, zachování historie a souběh. Ověřit migraci na syntetické DB, PHP syntax, dokumentační kontrolu a `git diff --check`. Výsledky v `verification/makeup-external-payments-20261201/RESULTS.md`. Poté PR a CI. Produkční nasazení a praktické přihlášené UAT zůstávají samostatné kroky.

Implementováno: `club_program_external_payments_admin.php` v pracovní pozici Finance; zápisová služba ověřuje aktuální finanční pozici v DB, konkrétní nabídku a sportovce, zámkem serializuje změny, zapíše audit. U nové externí účasti vyžaduje existující aktivní soupisku po celou dobu účasti. E-shopová účast zůstává navázaná na svůj doklad. Zrušení označí potvrzení `revoked`; audit zachová původní čas, správce a referenci. [Průběžné výsledky](verification/makeup-external-payments-20261201/RESULTS.md).

Předání: commit `c5b9d543` pushnut do origin; [draft PR #556](https://github.com/KovoPraha/evidenceTreninku/pull/556) otevřený, CI běží. Merge, nasazení, migrace produkce a přihlášené UAT NOT RUN.

CI doplnění: `98d6a266` opravuje fixtures a anotaci PHPStan; nový migrační záznam vyžádal úpravu tří připnutých porovnávačů výkonových profilů. [Přesné výsledky a meze](verification/makeup-external-payments-20261201/RESULTS.md). PR zůstává draft, produkční kroky NOT RUN.

Souběh: kontrola platby navazující účasti při rezervaci nyní v MySQL transakci zamyká čtený řádek stejně jako nárok při omluvě. Dvouprocesový syntetický MariaDB test obou cest na 10.3 i 11.4 PASS v [CI 46682951226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682951226). Již založené nároky a rezervace se při zrušení externího potvrzení nemění. Implementační commit `4ac1362b` má 11/11 zelených kontrol; merge/deploy/přihlášené UAT NOT RUN.

Předání po synchronizaci: větev na `main` `6c63ea44`, commit `0a26ee38` v [draft PR #556](https://github.com/KovoPraha/evidenceTreninku/pull/556) má [CI 46690121875](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46690121875) 11/11 PASS a PR je slučitelný. Před nasazením samostatně schválit migraci a vydání; před změnou skutečných účastí dodat seznam konkrétních sportovců, nabídek, období a potvrzení jejich externí úhrady. Produkční zápis ani přihlášené UAT neproběhly.

## Schválené vydání 1. 12. 2026

Vlastník dal pokyn „nasadit“ pro tuto změnu. Rozsah: PR #556 včetně migrace `20261201120000_makeup_external_payment.php`, bez individuálního potvrzování plateb nebo hromadného převodu účastí. Před merge ověřit aktuální `main`, čistý diff, 11/11 kontrol přesného head commitu a slučitelnost; draft PR připravit k review a sloučit chráněným postupem. Po merge ověřit SHA v `main` a spustit pouze `.github/workflows/deploy-production.yml` z `main` s `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`. Workflow musí projít produkční předletovou kontrolou, úplnou ověřenou zálohou, migrací, aktivací a HTTP smoke. Při chybě zastavit další operace, zjistit skutečný živý SHA a stav migrace, nevyvozovat úspěch z merge ani z pouhého HTTP 200.

Po deployi čtecí kontrolou ověřit aktivní SHA, aplikovanou migraci a dostupnost chráněné administrace; bez přihlášeného praktického UAT jej uvést jako NOT RUN. Skutečné externí platby zůstanou nepotvrzené, dokud klub nedodá konkrétní účasti a podklady. Výsledky nasazení zapsat odděleně do [protokolu](verification/makeup-external-payments-20261201/RESULTS.md) a aktuálních přehledů; další evidenční PR nesmí předstírat nový deploy.

## Výsledek vydání 1. 12. 2026

PR #556 sloučen jako `d515810c` po 11/11 zelených kontrolách; chráněný deploy 46704133646 na stejném SHA SUCCESS. Záloha, migrace, zachování VS, aktivace a HTTP smoke PASS. Administrace je na živé doméně chráněná přihlášením. Přihlášené UAT a ověření konkrétních externích úhrad zůstávají otevřené. [Přesný protokol](verification/makeup-external-payments-20261201/RESULTS.md#produkční-vydání-1-12-2026).
