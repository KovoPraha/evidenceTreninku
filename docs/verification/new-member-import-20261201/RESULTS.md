# NEW-MEMBER-IMPORT-01 — příprava podkladu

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
