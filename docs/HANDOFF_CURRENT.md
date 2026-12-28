# Aktuální session handoff
[KIS-UX-02](verification/ux-cesty-20261221/IMPLEMENTACE.md) · [#669](https://github.com/KovoPraha/evidenceTreninku/pull/669) · Vydání s #667 a #670 · [stav a důkazy](CURRENT_STATE.md). [KIS-UX-03](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-03) · [#672](https://github.com/KovoPraha/evidenceTreninku/pull/672) · Návrat k vybraným kroužkům · [stav a důkazy](CURRENT_STATE.md) · codex/kis-ux-672-vydani-20261221. Lidská přejímka otevřena. [KIS-UX-04](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-04) · [#675](https://github.com/KovoPraha/evidenceTreninku/pull/675) · Obrázky kroužků · [stav a důkazy](CURRENT_STATE.md) · codex/kis-ux-675-vydani-20261221. [KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · [#676](https://github.com/KovoPraha/evidenceTreninku/pull/676) sloučen. [#677](https://github.com/KovoPraha/evidenceTreninku/pull/677) v main jako 06ab3a0a. [Vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062009015) PASS, [verze a účetnictví](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062958544) a [DB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51063076886) 16/16 PASS. Náhledy 24/24, druhé načtení 0 B. [Ověření účasti na produkci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51070322800) PASS 3/3, živý vzorek rodiny 0 odkazů, sportovec 3 formuláře. Testy #679–681 v main bez dalšího vydání. [KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · [#682](https://github.com/KovoPraha/evidenceTreninku/pull/682) v main de6e635c. [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) v main b5f8f0f8. [#685](https://github.com/KovoPraha/evidenceTreninku/pull/685) v main 9f003085 bez vydání webu. [Produkční přejímka](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099507513) rodiče i závodníka PASS, úklid PASS, 0 odpovědí.
[KIS-CESTY-02](UI_UX_AUDIT_2026-12-01.md#kis-cesty-02) · [PR #667](https://github.com/KovoPraha/evidenceTreninku/pull/667) · Sloučeno do main `d2b0a44c` po 16/16 kontrolách. [Oprava #670](https://github.com/KovoPraha/evidenceTreninku/pull/670) PASS na obou MariaDB. Společný [doklad s #669](verification/ux-cesty-20261221/IMPLEMENTACE.md#vydání-pr-669).
[DOC-BRANCH-CLOSE-02](verification/branch-documentation-audit-20261121/RESULTS.md#doc-branch-close-02) · [#661](https://github.com/KovoPraha/evidenceTreninku/pull/661) · 42 převzatých či odložených PR uzavřeno. Zbývá lidská přejímka rodinného kalendáře, kroužků a oznámení na skutečném zařízení. [Vydání](CURRENT_STATE.md).
Základ vždy načíst z origin/main. Vydání a přepínače viz [CURRENT_STATE](CURRENT_STATE.md).
- [KIS-ROSTER-CALENDAR-02](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#kis-roster-calendar-02) · Serverová kontrola obou skupin PASS. [Výsledky](verification/kis-rozpis-20261220/RESULTS.md). Zbývá lidská přejímka a papírová A4. U ověřeného závodního profilu byl leden prázdný.

## Závěry auditů

- [UX-CESTY-01](UI_UX_AUDIT_2026-12-01.md#ux-cesty-01) · [PR #663](https://github.com/KovoPraha/evidenceTreninku/pull/663) · Audit hotov · Přednost mají platby a rezervace.
- [KIS-CESTY-01](UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) · KONCEPT · Priority pro rozhodnutí klubu zahrnují úplnost plateb, cenu a návrat na termín. [PR #660](https://github.com/KovoPraha/evidenceTreninku/pull/660).

## Nejbližší přejímky

- [Správa a pozice](KIS_ADMIN_UX_2026-12-13.md) · projít oprávnění a návraty se skutečnými rolemi. [Widgety](TESTER_KIS_WIDGETY_2026-12-12.md) projít na fyzických telefonech.
- [KIS-KNIHOVNA-09](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-09) · [PR #659](https://github.com/KovoPraha/evidenceTreninku/pull/659) · [#666](https://github.com/KovoPraha/evidenceTreninku/pull/666) · DOCX z Codexu 5/5 PASS, mobil otevřený.
- [KIS-KNIHOVNA-11](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-11) · [#691](https://github.com/KovoPraha/evidenceTreninku/pull/691) · Kopírování i ruční výběr v Chromium PASS. V přihlášeném produkčním detailu ověřeno tlačítko a náhled se správným názvem, ID, pěti body a závěrem bez ukládání. Zbývá vložit pokyn z telefonu v rámci S11. [Stav](CURRENT_STATE.md).
- [KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · [#688](https://github.com/KovoPraha/evidenceTreninku/pull/688) · [#689](https://github.com/KovoPraha/evidenceTreninku/pull/689) · [Doklad](verification/knihovna-serie-10/RESULTS.md) · Produkční čtení přehledu přes soukromý doplněk PASS. Přihlášený web, vytvoření série a kontrola pořadí po načtení PASS. Otevřený telefon S11 a zápis přes MCP. Stav viz [CURRENT](CURRENT_STATE.md).
- [Nástěnka](TESTER_KIS_NASTENKA_2026-12-16.md) · projít web, iOS a Android. [Více subjektů](KIS_MULTI_SUBJECT_2026-12-15.md) · ruční mapa a přejímka.
- [Správce systému](KIS_SPRAVCE_SYSTEMU_2026-12-10.md) · čtení v oprávněné produkční relaci, zkoušky zápisu v izolaci.
- [Ruční osoba](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md) a [účty](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md) · ověřit individuálně, bez opakování zápisů. Doručení a první přihlášení evidovat zvlášť.
- [První návštěva](club-programs.md) · ověřit uvítání s rodinou a [pokyny k produktům](NAVOD_POKYNY_K_PRODUKTUM.md) na další skutečné objednávce.
- [Plánování trenérů a náhrady](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md) · přihlášená přejímka a interní inventura věkových skupin otevřeny.
- [Mobilní úpravy](KIS_MOBILNI_AUDIT_2026-12-08.md) · fyzická zařízení. [WhatsApp](WHATSAPP_SKUPINY_2026-12-03.md) · provozní předání klubu.
- [Telegram](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md) · vyzkoušet skutečný hlasový zápis v původním rozsahu. Zápisník a konzultace zůstávají koncepty.
- [Pracovní zprávy](STAFF_NOTIFICATIONS_2026-11-06.md) · potvrdit doručení při běžné žádosti. [SEC03](SECURITY_AUDIT_2026-11-08.md) · pokračovat přihlášenými scénáři.
- TV-SCHEDULE-01 · fyzický tisk a přejímka na monitoru. [Protokol](verification/tv-print-20261203/RESULTS.md).
- [Refaktoring](MODULAR_REFACTORING_2026-12-02.md) · ověřit soupisky M1 a seznam vratek M2. Před M3 změřit současný stav.
- [Rozhraní](UI_UX_AUDIT_2026-12-01.md) a [SEC02](SECURITY_AUDIT_2026-11-08.md) · ověřit rodiče, sportovce, koordinátora a trenéra po odebrání práva.
- [Externí platby](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md) · doložit každou účast a platbu. Po importu členů ověřit přijetí ve schránkách a doplnit chybějící údaje.
- Osobní kalendář · ověřit dvě soupisky, cizí trénink a časovou platnost. Neměnit skutečné členství kvůli testu.
- [Stav účtů](ACCOUNT_ACTIVATION_AND_MEMBER_STATUS_2026-11-24.md) · ověřit první heslo a obnovu s vlastní schránkou. [Pošta](identity-email-queue.md) · projít dohledání a řízenou kontrolu BCC.
- [Bar](BAR_INTEGRATION_PLAN_2026-11-05.md) · ověřit střídání snímků na TV a obsluhu na tabletu.

## Co převzít jako další

| Oblast | Skutečný další krok |
| --- | --- |
| Rodičovská pošta AUTH-MAIL-01/02 | Dvě nové obnovy byly přijaty `mail()`; potvrdit přijetí ve dvou schránkách nebo prověřit MTA logy. [Plán a záložní KONCEPT](identity-email-queue.md), [výsledek](verification/auth-mail-reset-20261121/RESULTS.md). |
| AUTH-MAIL-04 | [#517](https://github.com/KovoPraha/evidenceTreninku/pull/517) sloučen, [deploy 44972109908](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44972109908) PASS a syntetický veřejný POST vrátil referenci. [Plán](identity-email-queue.md#auth-mail-04--dohledatelnost-požadavku-na-obnovu-hesla-22-11-2026), [výsledek](verification/auth-mail-request-audit-20261122/RESULTS.md), [registr](WORK_PLAN_CURRENT.md#auth-mail-04--dohledatelnost-požadavku-na-obnovu-hesla-22-11-2026). Další krok: přihlášeně dohledat syntetickou referenci a na vlastním kontrolním účtu ověřit oprávněný reset a doručení; historický případ bez staré reference zůstává neurčen. |
| KIS-PARENT-LINK-01 | Přihlášeně ověřit registráře a rodiče, včetně dotčeného účtu; [plán](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-parent-link-01--oprávnění-při-propojení-rodiče-21-11-2026), [protokol](verification/parent-link-permissions-20261121/RESULTS.md). |
| TRAINING-PLAN-ACL-01 | V kontrolovaném UAT zkusit plánování správcem a běžným trenérem, bez zásahu do skutečných rozvrhů; [plán](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#training-plan-acl-01--plánování-správcem-a-kolize-21-11-2026), [výsledek](verification/training-plan-admin-collision-20261121/RESULTS.md). |
| E4-06 / MAKEUP-AUTO-01 | Zajistit TEST role a nové okno pro celý tok omluva → docházka → nárok → rezervace. Aktivace pravidel vyžaduje samostatné schválení; [plán](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md), [protokol](verification/coach-attendance-20261113/RESULTS.md). |
| ROSTER-HISTORY-01 / KIS-ACT-01 / SEC01 | Testerka ověří denní a historickou soupisku, rodičovský pilot a soukromý dokument ve svých řízených scénářích. [Inventura](verification/worktree-reconciliation-20261121/RESULTS.md), [pilot](TESTER_KIS_AKTIVACE_RODICU_2026-11-13.md). |
| P02/P04, P05/P07, Packeta | Čekají na skutečné stavy zásob/kasy, objednávku/platbu/PDF a cenu/první zásilku. [BAR předání](SESSION_HANDOFF_BAR_2026-11-06.md), [registr](WORK_PLAN_CURRENT.md). |
| P15 a větší sady | Odloženo. Před obnovou [ČSC/Sportsoft](CSC_SPORTSOFT_READ_SYNC_PLAN_2026-11-07.md) je nutná inventura stanice a revize nálezu #386. [Měření #384](verification/medical-valid-scale-recheck-20261107/RESULTS.md) není podmínkou vydaného filtru. |

<!-- membership-morning-publish:start -->
## Ranní serverový výsledek PASS

[Ranní serverový výsledek PASS](verification/membership-scheduler-20261107/RESULTS.md).
Kontrola i přenos běží na serverech, bez zapnutého počítače vlastníka.
Skutečné P05/P07 a export P06 zůstávají odložené.
<!-- membership-morning-publish:end -->
<!-- membership-morning-preflight:start -->
## Serverový preflight

[Serverový preflight](verification/membership-morning-server-20261106/RESULTS.md).
Kontrola i přenos běží na serverech, bez zapnutého počítače vlastníka.
Skutečné P05/P07 a export P06 zůstávají odložené.
<!-- membership-morning-preflight:end -->
Při převzetí načti [AGENTS](../AGENTS.md), [pravidla dokumentace](WORK_DOCUMENTATION_POLICY.md), [registr](WORK_PLAN_CURRENT.md) a dotčený tematický plán. Ověř `git fetch --prune origin`, stav checkoutu, PR a důkazy; cizí WIP zachovej. Změny stavu zapiš do [deníku](EVENT_LOG.md), volby do [rozhodovacího logu](DECISION_LOG.md), úplný rozcestník je [katalog](PLAN_CATALOG.md). [Historický snímek](verification/branch-documentation-audit-20261121/STATE_BEFORE.md) uchovává zkrácené předchozí přehledy. [DOC-LOCAL-03](verification/branch-documentation-audit-20261121/RESULTS.md#doc-local-03) · Doklad místního úklidu [#668](https://github.com/KovoPraha/evidenceTreninku/pull/668).
[DOC-REMOTE-04](verification/branch-documentation-audit-20261121/RESULTS.md#doc-remote-04) · Archiv všech 595 původních větví ověřen. Po první kontrole 581 odstraněno.
[DOC-UX-05](verification/branch-documentation-audit-20261121/RESULTS.md#doc-ux-05) · Po #674 až #683 a #685 uklizeno. Výsledky přejímky po #685 spravuje původní vlákno.
