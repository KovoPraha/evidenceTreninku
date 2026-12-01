# NEW-MEMBER-IMPORT-01 — příprava podkladu

## Živý cílený preview po PR #555

[PR #555](https://github.com/KovoPraha/evidenceTreninku/pull/555) prošel 11/11 CI a byl sloučen jako `a0a7b55c`. Soukromý payload byl vložen do krátkodobého environment secret (nikoli do Git) a [chráněný preview 46685998619](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46685998619) běžel pouze čtecí transakcí. Výsledek `ok=false`, `read_only=true`, produkční SHA `c3a51d0c`: řádky 1 a 3 mají každý jednu jmennou a jednu kontaktní shodu, řádky 2 a 4 žádnou. U všech je 0 shod RČ a 0 předchozích oznámení této dávky. Workflow skončil FAIL záměrně na preflight podmínce, úklid soukromých souborů PASS. Produkční zápis, záloha pro zápis, e-mailová fronta a odeslání **NOT RUN**. Shodné ID osoby a kontaktu, pravidlo jmenné shody, existující datum/RČ a stav profilu dosavadní výstup neuvádí; proto nelze řádky 1 a 3 automaticky spojit ani zapsat zbývající dvě osoby bez úpravy zvoleného atomického postupu. Další krok je detailnější neosobní čtecí diagnostika v nové větvi `codex/new-member-import-diagnostic-20261201` z `origin/main` po merge.

## Pokračování po pokynu k importu

Vlastník následně povolil import a chybějící hodnoty chce doplnit až v administraci. Zdrojový sešit se nezměnil. Kontrola kódu: `sportovci.narozeni` je po migraci `20261020180000_kis_full_person_import.php` nullable; `sportovecEditorSave` umí pozdější doplnění. Administrační `sprava_sportovcu.php::create` a `personMatchV1CreateManual` vyžadují datum, proto neúplný řádek 3 touto běžnou cestou nevznikne. Lokální `config.php` míří na syntetickou DB `127.0.0.1:3308`; chráněný produkční preflight a zápis NOT RUN. Pokusy o sdílený prohlížeč skončily timeoutem před přihlášením. CI přípravného [PR #555](https://github.com/KovoPraha/evidenceTreninku/pull/555): 11/11 PASS; stav nového importního kódu se posoudí zvlášť.

Nový řízený importní kód a workflow jsou lokálně připravené. `php -l` pro import a test PASS; `NewMemberImportTest` + stávající `PersonSensitiveTest`: **8 testů / 44 tvrzení PASS**. Soukromý payload z původního sešitu: čtyři řádky, 3/3 přítomná RČ znovu validní; výstup testu neobsahoval hodnoty. YAML se načetl, sedm kroků workflow. Chráněný produkční preview, záloha, apply, postcheck fronty, skutečné předání zpráv a doručení: **NOT RUN**. Místní test používá jen smyšlené osoby v paměťové SQLite; lokální syntetická MySQL nebyla změněna.

CI commitu `d1eeb3eb`: docs, CodeQL a PHPStan PASS; změnový styl FAIL kvůli PSR-12/čtyřem dlouhým řádkům. Opraveno a místní `composer style:check` PASS, 8/8 testů PASS; další CI běží. [Čtecí diagnostika 46682326180](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682326180) nakonec **PASS**: `read_only=true`, současný produkční SHA `c3a51d0cb5e1932aa535633b7429effa54f74f28`; konkrétní čtyři osoby neporovnávala. Importní workflow používá jednorázový skript v soukromé cestě a kontroluje skutečný SHA nasazené aplikace z preview, nevyžaduje deploy celého webu.

Datum: 1. 12. 2026, Europe/Prague. Zdroj: soukromý sešit vlastníka `nový člen.xlsx` (uložen mimo Git). Kontrolován jediný list `List1`, 4 řádky × 7 sloupců bez záhlaví. Žádné instrukce ze sešitu nebyly přijaty jako pokyn.

| Kontrola | Výsledek | Mez |
| --- | --- | --- |
| Struktura, typy buněk, názvy, mezery a e-mail/telefon | PASS: čtyři řádky; názvy očištěny o okrajové mezery; čtyři různé syntakticky platné adresy a čtyři devítimístné telefony. | Kontakt rodičů potvrdil vlastník, držení konkrétní schránky nebylo testováno. |
| Datum narození a RČ | PASS pro řádky 1, 2, 4: vzájemná shoda data, formát a součet podle `personSensitiveBirthDate`; řádek 3 INCOMPLETE. | RČ je pouze v původním soukromém sešitu, nikoli v tomto protokolu ani v normalizovaném manifestu. |
| Adresa | PASS struktura řádků 1–2; řádek 3 chybí, řádek 4 nemá PSČ. | Adresy se v Gitu neevidují. |
| Vnitřní opakování e-mailů | PASS: žádné. | Nejde o porovnání s produkční databází. |
| Shoda s aktuálními osobami, účty, vazbami a citlivým indexem | NOT RUN. | Vyžaduje čtecí oprávněnou kontrolu současné produkční DB. |
| Skutečný import / vznik členství / e-mailová fronta / doručení | NOT RUN. | Vlastník určil pouze profily bez zařazení; podklad není importní transakce. |

Dokumentační kontrola `php tools/check-current-docs.php`: **PASS**, `CURRENT_STATE` 30 řádků, 6 132 místních odkazů, 108 archivních bloků, 0 chyb. `git diff --check`: **PASS**. Změny aplikačního kódu ani databázové testy v tomto přípravném řezu nejsou.

Soukromý normalizovaný manifest `nový člen - podklad importu 2026-12-01.json` je na ploše vlastníka. Má zdrojový řádek, normalizovaná jména, datum, původní adresní text, rodičovský kontakt, stav doplnění a čtyři individualizované návrhy oznámení. RČ neobsahuje a není určen k přímému spuštění proti databázi ani k odeslání. Po každé úpravě původního sešitu je nutné manifest a návrhy obnovit; do té doby má přednost původní sešit a tento záznam omezení.

Repozitářový podklad a podmínky dokončení jsou v [pracovním plánu](../../MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#new-member-import-01--příprava-čtyř-profilů-z-tabulky-1-12-2026). Příprava je pushnutá v [PR #555](https://github.com/KovoPraha/evidenceTreninku/pull/555), otevřeném bez merge a deploye.
