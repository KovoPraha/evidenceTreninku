# Provozní historie

Archiv původních stavových zápisů z `3b164e91`, řazený od nejnovějších.
Text uvnitř bloků je přesunut beze změny; shodné zápisy obou zdrojů zůstávají
kvůli úplnosti zachované. Hodnoty a oprávnění jsou historické, nikoli aktuální.
Aktuální stav je pouze v [CURRENT_STATE.md](CURRENT_STATE.md).

## 22. 12. 2026 — přihlášená účast po #677

[KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) a [#685](https://github.com/KovoPraha/evidenceTreninku/pull/685) v main, bez změny webu. [Produkční přejímka](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099507513) PASS pro rodiče i závodníka. Po uzavření testu žádný aktivní testovací přístup v jeho rozsahu a žádná odpověď.

## 22. 12. 2026 — převzetí dokladu #682

[#682](https://github.com/KovoPraha/evidenceTreninku/pull/682) sloučen do main jako de6e635c. [KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) sleduje odděleně přihlášenou přejímku obou rolí.

## 22. 12. 2026 — KIS-UX-05 na produkci

[#677](https://github.com/KovoPraha/evidenceTreninku/pull/677) vydán jako 06ab3a0a. [Doklad a omezení provozní zkoušky](verification/ux-cesty-20261221/IMPLEMENTACE.md#výsledek-produkční-kontroly) zahrnují náhledy i hranici účasti. [#679](https://github.com/KovoPraha/evidenceTreninku/pull/679), [#680](https://github.com/KovoPraha/evidenceTreninku/pull/680) a [#681](https://github.com/KovoPraha/evidenceTreninku/pull/681) doplňují kontrolu bez dalšího vydání webu.

## 22. 12. 2026 — doklad #676 a opravy KIS-UX-05

[Doklad #676](https://github.com/KovoPraha/evidenceTreninku/pull/676) sloučen jako fda74a65. [Výsledky místních zkoušek obou oprav](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) jsou vedeny odděleně od vydání #675.

## 21. 12. 2026 — KIS-UX-04 na produkci

[PR #675](https://github.com/KovoPraha/evidenceTreninku/pull/675) sloučený jako 5ea6bc43. [Vydání a výsledky na živém katalogu](verification/ux-cesty-20261221/IMPLEMENTACE.md#vydání-pr-675) zahrnují i obě otevřená zjištění. Provozní stav sleduje [CURRENT](CURRENT_STATE.md).

## 21. 12. 2026 — doklad #674 a KIS-UX-04

[Doklad #674](https://github.com/KovoPraha/evidenceTreninku/pull/674) přijat jako d5e1265e. Na jeho měření navazuje [optimalizace obrázků kroužků a místní výsledky](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-04). Stav vydání vlastní [CURRENT](CURRENT_STATE.md).

## 21. 12. 2026 — KIS-UX-03

[Doklad #671](https://github.com/KovoPraha/evidenceTreninku/pull/671) a [oprava #672](https://github.com/KovoPraha/evidenceTreninku/pull/672) sloučeny. [Plán, vydání a kontrola návratu filtrů](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-03). Stav produkce v [CURRENT](CURRENT_STATE.md).

## 21. 12. 2026 — KIS-UX-02 a KIS-CESTY-02

[#669](https://github.com/KovoPraha/evidenceTreninku/pull/669) společně s #667 a #670. [Plán a ověření po nasazení](verification/ux-cesty-20261221/IMPLEMENTACE.md#vydání-pr-669) popisuje i tehdejší ztrátu filtrů při změně skupiny, vyřešenou v #672. Provozní stav sleduje [CURRENT](CURRENT_STATE.md).

## 8. 12. 2026 — první etapa mobilního KIS

[PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608) sloučený jako `60c3bcf3`; chráněný [běh 48099709756](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48099709756) SUCCESS. Nasazený stylesheet a veřejný mobilní i desktopový průchod ověřeny. [Ověření](verification/kis-mobile-20261208/RESULTS.md#produkční-vydání-a-ověření-8-12-2026).

## 23. 11. 2026 — přednačtení fotografií TV baru

[PR #522](https://github.com/KovoPraha/evidenceTreninku/pull/522) sloučený jako `7918ca05`, [deploy 45233456861](https://github.com/KovoPraha/evidenceTreninku/actions/runs/45233456861) SUCCESS. Nová trojice fotografií se připravuje před výměnou karet, JS má nový klíč cache. Místní zpožděný browser test PASS, živé dlouhé měření rotace se zaseklo; fyzická TV přejímka otevřená. [Protokol](verification/bar-photo-screen-20261123/RESULTS.md).

## 23. 11. 2026 — první oprava fotografií TV baru

[PR #521](https://github.com/KovoPraha/evidenceTreninku/pull/521) sloučený jako `bc0c3067`, [deploy 45226205445](https://github.com/KovoPraha/evidenceTreninku/actions/runs/45226205445) SUCCESS. Veřejná obrazovka používá malé varianty; při výměně karet ještě vznikal krátký prázdný stav, navazuje přednačtení. [Protokol](verification/bar-photo-screen-20261123/RESULTS.md).

## 23. 11. 2026 — kompaktní pokladna BAR pro tablet

[PR #519](https://github.com/KovoPraha/evidenceTreninku/pull/519) byl po schválení vlastníka sloučen jako `e647b7bf`; [deploy 45156963794](https://github.com/KovoPraha/evidenceTreninku/actions/runs/45156963794) SUCCESS na stejném SHA. [Výsledky a meze](verification/bar-checkout-tablet-20261123/RESULTS.md). Přihlášená přejímka obsluhy na skutečném tabletu zůstává otevřená.

## 21. 11. 2026 — oprava propojení rodičovského účtu

[PR #507](https://github.com/KovoPraha/evidenceTreninku/pull/507) byl sloučen jako `7d856ed6` a [deploy 44912234389](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44912234389) skončil SUCCESS na stejném SHA. [Výsledky a meze](verification/parent-link-permissions-20261121/RESULTS.md#produkční-vydání-21-11-2026). Přihlášené produkční UAT a kontrola účtu č. 453 zůstávají otevřené.

## 6. 11. 2026 — přechod členství na hostingový denní plán

[Protokol přechodu](verification/membership-scheduler-20261106/RESULTS.md). Předchozí aktuální stav:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-06-before-membership-hosting-cron", "part": 0, "sha256": "43d085d882647074233f9a6816bc772208fcde5c457f21245f1c32bea1067884"} -->
# Aktuální stav projektu

Aktualizováno 6. 11. 2026 (Europe/Prague), podle doloženého nasazení a provozu. Další kroky vede jediný [registr práce](WORK_PLAN_CURRENT.md); [sjednocení předání](verification/documentation-reconcile-20261106/RESULTS.md) neprovádí produkční změny.

- **[Pracovní upozornění nasazená a minutový běh aktivní](verification/staff-notifications-release-20261106/RESULTS.md):** PR #330, produkční zvoneček, přesný odkaz a přečtení/nepřečtení ověřeny. Tři žádosti × šest účtů = 18 upozornění a 18 e-mailů přijatých transportem; další běhy bez duplikace či chyb. Vlastník 6. 11. [potvrdil přijetí zprávy do schránky](verification/membership-copy-wip-20261106/RESULTS.md); P01 splněné v tomto rozsahu, nejde o potvrzení všech 18 doručení. Čtecí dohled: staff-notifications-production.yml / status.
- **[Omluvenky a náhrady již nasazené a znovu ověřené](verification/makeup-audit-20261106/RESULTS.md):** 6. 11. prošlo 22 testů / 139 assertions, 23 HTTP scénářů a skutečný místní browser (omluva, čekání na docházku, rezervace a storno s vrácením nároku). Mobilní zobrazení a uložená historie PASS. Bez nové chyby či opravy, není potřeba další nasazení. Zápisy pouze na oddělených syntetických datech; přihlášené produkční UAT se nyní neprovádělo.
- **[Členství: zpracování a pošta povolené](MEMBERSHIP_MAIL_ACTIVATION_2026-11-05.md):** plán nastaven denně 05:23 UTC (06:23 CET / 07:23 CEST), proměnné plánu/zápisu/pošty true. Doložen ruční apply --send `42108711699` PASS (0 členství/předpisů/dokladů/zpráv), heartbeat `42108836694` v 21:01:18 UTC. Automatický schedule 42222661557 SUCCESS v 13:05 UTC, tedy opožděný vůči cron času; [důkaz](verification/autonomous-p01-p14-20261106/RESULTS.md). Skutečné P05/P07 a export P06 vlastník odložil. Tarif viz další bod.
- **[Klubové tarify #316 nasazené](verification/membership-catalog-release-20261105/RESULTS.md):** více disciplín za jednu cenu, měsíční/roční interval a formulář fakturačních údajů.
  **Závodní tým schválený a zveřejněný za 2200 Kč měsíčně:** produkt 297 / varianta 951, kategorie Členství v klubu, skupina 86 → MTB 87 / Silnice 88 / Dráha 89. [Produkční kontrola 6. 11.](verification/racing-team-status-20261106/RESULTS.md) potvrdila aktivní tarif a funkční odkaz ke sjednání.
  Fakturační údaje TJ KOVO jsou uložené. Sjednání vyžaduje klubem ověřenou vazbu zákazníka na sportovce; použitý účet ji nemá. Skutečné dokončení závazku, platba a PDF pro tento produkt nebyly tímto čtecím průchodem ověřeny.
  Historické vydání #316 `ad09174e`, deploy `42076138376` SUCCESS; Linux 2064/39368, obě MariaDB matice a 11 kontrol PASS. Platby/VS a Fio/SumUp zachované; automatizace a pošta zapnuty následně. [Oprava členských popisků #340 nasazena a ověřena](verification/membership-copy-release-20261106/RESULTS.md): katalog/detail členství správně mluví o tarifu; cena i sjednání zachované.

- **BAR → KIS: katalog, přístupy i doména převedené:** [Protokol B7](verification/bar-cutover-20261106/RESULTS.md), import `42128255522` a nezávislý status `42128603361` PASS. Přesně 68 produktů / 5 kategorií / 51 fotografií, při převodu zásoby a historie nula. Pouze lucka jako obsluha s původním heslem; jediný schválený správce má explicitní vlastní spotřebu. Úplná obnova KIS `42126301391` a 500 původních BAR souborů `42130849719` PASS. Přepnutí `42131182982` a status `42131378682`: 44 HTTP kontrol; aliasy 14/14 i přihlášený Chrome PASS. Pět původních produkčních workflow pozastaveno. [Technická provozní přejímka](verification/bar-acceptance-20261106/RESULTS.md) v prohlížeči nad syntetickou DB PASS: prodeje, čekající platby, kelímky, storna, uzávěrka −5 Kč a vlastní spotřeba podle grantu. **[Nabídka 1 / Bar KOVO – základní nabídka zveřejněná, vydání 1](verification/bar-menu-publication-20261106/RESULTS.md)**: 45 produktů a 45 veřejných fotografií, anonymní HTTP i staré menu → KIS PASS. Publikace neotevřela kasu ani nezaložila zásoby. Skutečný login Lucky, první zásoby/kasa, lidská finanční přejímka a účtování BAR zbývají podle [session handoffu](SESSION_HANDOFF_BAR_2026-11-06.md).

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** karta pro 223 aktivních produktů / nové objednávky, 8 starých plateb zachováno.
  **[Fio hostingový plán ověřený](verification/fio-followup-20261105/RESULTS.md):** dva skutečné importy, všech 45 pohybů bez shodného VS. Žádné vynucené přiřazení; skutečná placená úhrada stále nedoložená.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. zaznamenal 30 aktivních trenérských účtů, 29 bez rozsahu; po nasazeném #314 to neblokuje zápis ani zastupování. Soukromé profily mají samostatná práva.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Poslední doložené nasazení:** `7d8a62ba772f5d47fd0fa8af82f97cf63dcd1f55`, [deploy 42236370197](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42236370197) SUCCESS, 6. 11. v 15:46 CET; [členské popisky #340](verification/membership-copy-release-20261106/RESULTS.md). Předchozí upozornění zachována; dokumentační merge toto vydání nemění.
  Historické BAR vydání `76bf0370a06e0ab80bab5ee9af1815835ac24efc`, deploy `42084130988`: [protokol](verification/bar-release-20261105/RESULTS.md), shoda otestovaného a sloučeného stromu; členství #316 a předání #317 zachované.
- **Ověření aktuálního vydání:** všech 11 kontrol #340 PASS; deploy 2280 testů / 42180 assertions, MariaDB 10.3/11.4, PHPStan/styl/CodeQL PASS. Živý Chrome katalog/detail a anonymní HTTP 4 stránky / 19 kontrol PASS; nečlenské texty shodné. Následující BAR důkazy jsou historické.
  HTTP vydání před 71/71, po 77/77; přihlášený Chrome Finance/Správa baru/Obsluha i následný skutečný katalog PASS. Přihlášení lucky a skutečná barová platba NOT RUN.
  [Doklad aktuálního vydání](verification/membership-copy-release-20261106/release-comparison.json): přesné SHA, shodná konfigurace a kontrolované integrační flags před/po; import/UAT false. Čtecí audit 42235961200/42236997752 PASS. [Historické BAR porovnání](verification/bar-release-20261105/RESULTS.md) platí k tehdejšímu vydání.
- **Záloha a schéma:** [úplná izolovaná obnova 42080871410](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42080871410) PASS: 357 tabulek / 2 triggery a 4341 existujících souborů včetně konfigurace a příloh.
  [Aktuální DB záloha](verification/membership-copy-release-20261106/deploy-summary.json): 387 tabulek / 2 triggery již před aktivací, hash ověřen; obnova této nové zálohy NOT RUN. Tři předchozí generace (včetně 385 tabulek) obnoveny PASS v běhu 42224275796, [důkaz](verification/autonomous-p01-p14-20261106/restore-evidence.txt). Schéma current / pending [], dosavadní VS zachované. [Předchozí obnova 42085710492](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42085710492) PASS.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu. Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena. Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace při vydání #340:** Fio import/auto-confirm a SumUp true; Stripe/Velocota false, Packeta nedefinovaná; kontrolované flags i hash konfigurace před/po shodné. Hostingový cron s odstupem 600 s doložen předchozí relací; všechny spouštěče se znovu netestovaly.
  Dva skutečné importy PASS; redundantní GitHub plán vypnutý repozitářovou proměnnou, ruční spuštění zachované.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 6. 11. 2026 — ověření schválení a publikace Závodního týmu

[Čtecí produkční přejímka](verification/racing-team-status-20261106/RESULTS.md) nahrazuje nejistotu po starším záznamu konceptu.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-06-before-racing-team-status", "part": 0, "sha256": "ea33290548314a7a0a11fff83a053076f43c234b2b201940f301620e4f1ac1f0"} -->
# Aktuální stav projektu

Aktualizováno 6. 11. 2026 (Europe/Prague), po nasazení a aktivaci pracovních upozornění. [Rozpracovanost a další kroky](WORK_PLAN_CURRENT.md).

- **[Pracovní upozornění nasazená a minutový běh aktivní](verification/staff-notifications-release-20261106/RESULTS.md):** PR #330, produkční zvoneček, přesný odkaz a přečtení/nepřečtení ověřeny. Tři žádosti × šest účtů = 18 upozornění a 18 e-mailů přijatých transportem; další hostingové běhy bez duplikace či chyb. Doručení do schránky zatím nepotvrzené. Čtecí dohled: staff-notifications-production.yml / status.
- **[Omluvenky a náhrady již nasazené a znovu ověřené](verification/makeup-audit-20261106/RESULTS.md):** 6. 11. prošlo 22 testů / 139 assertions, 23 HTTP scénářů a skutečný místní browser (omluva, čekání na docházku, rezervace a storno s vrácením nároku). Mobilní zobrazení a uložená historie PASS. Bez nové chyby či opravy, není potřeba další nasazení. Zápisy pouze na oddělených syntetických datech; přihlášené produkční UAT se nyní neprovádělo.
- **[Pravidelné zpracování členství i pošta zapnuté](MEMBERSHIP_MAIL_ACTIVATION_2026-11-05.md):** automatizace, plán/zápis a pošta aktivní, denně 05:23 UTC. Ostrý apply --send `42108711699` PASS (0 členství/předpisů/dokladů/zpráv, žádná chyba), kontrola `42108836694` potvrdila úspěšný heartbeat v 21:01:18 UTC. Skutečné doručení při prázdné frontě neověřené. Stav publikace konkrétního tarifu viz navazující bod.
- **[Klubové tarify #316 nasazené](verification/membership-catalog-release-20261105/RESULTS.md):** více disciplín za jednu cenu, měsíční/roční interval a formulář fakturačních údajů.
  Původní záznam založení: **koncept Závodní tým / 2200 Kč měsíčně**, varianta 951, kategorie Členství v klubu; skupina 86 → MTB 87 / Silnice 88 / Dráha 89. Přihlášený zápis a kontrola UI PASS.
  **Následně schváleno vlastníkem:** vyplnění vystavovatele TJ KOVO, schválení tarifu a zveřejnění za 2200 Kč/měsíc. Starší protokol konceptu není důkazem dnešního stavu; doklad dokončení těchto UI kroků v repozitáři chybí, ověřit podle [plánu](WORK_PLAN_CURRENT.md).
  Linux 2064/39368, obě MariaDB matice a všech 11 kontrol PASS. Live `ad09174e`, deploy `42076138376` SUCCESS. Stávající platby/VS a Fio/SumUp zachované; nová automatizace i pošta následně zapnuty podle záznamu výše.

- **BAR → KIS: katalog, přístupy i doména převedené:** [Protokol B7](verification/bar-cutover-20261106/RESULTS.md), import `42128255522` a nezávislý status `42128603361` PASS. Přesně 68 produktů / 5 kategorií / 51 fotografií, při převodu zásoby a historie nula. Pouze lucka jako obsluha s původním heslem; jediný schválený správce má explicitní vlastní spotřebu. Úplná obnova KIS `42126301391` a 500 původních BAR souborů `42130849719` PASS. Přepnutí `42131182982` a status `42131378682`: 44 HTTP kontrol; aliasy 14/14 i přihlášený Chrome PASS. Pět původních produkčních workflow pozastaveno. [Technická provozní přejímka](verification/bar-acceptance-20261106/RESULTS.md) v prohlížeči nad syntetickou DB PASS: prodeje, čekající platby, kelímky, storna, uzávěrka −5 Kč a vlastní spotřeba podle grantu. Produkční nabídka **1 / Bar KOVO – základní nabídka**, 45 produktů, fotografie, je uložená jako **neveřejný návrh**; veřejná obrazovka stále čeká. Skutečný login Lucky, první zásoby/kasa, lidská finanční přejímka, publikace a účtování BAR zbývají.

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** karta pro 223 aktivních produktů / nové objednávky, 8 starých plateb zachováno.
  **[Fio hostingový plán ověřený](verification/fio-followup-20261105/RESULTS.md):** dva skutečné importy, všech 45 pohybů bez shodného VS. Žádné vynucené přiřazení; skutečná placená úhrada stále nedoložená.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `9c543ff9ef7870d3503ec7f38fc05f2b376d0a82`, [deploy 42172409868](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42172409868) SUCCESS; [přejímka upozornění](verification/staff-notifications-release-20261106/RESULTS.md).
  [BAR protokol](verification/bar-release-20261105/RESULTS.md): otestovaný a sloučený strom shodný; předchozí členství #316 a předání #317 zachované.
- **Ověření aktuálního vydání:** všech 11 kontrol PASS; Linux 2280/42176, unixové hranice 3/45, MariaDB 10.3/11.4, PHPStan/styl/CodeQL a HTTP deploy PASS. Následující BAR důkazy popisují předchozí vydání.
  HTTP vydání před 71/71, po 77/77; přihlášený Chrome Finance/Správa baru/Obsluha i následný skutečný katalog PASS. Přihlášení lucky a skutečná barová platba NOT RUN.
  [Doklad aktuálního vydání](verification/staff-notifications-release-20261106/release-comparison.json) vychází z úspěšného deploye, shody stromů a nezávislých provozních kontrol; úplný nový audit všech flags se neprováděl. [Historické BAR porovnání](verification/bar-release-20261105/RESULTS.md) platí k tehdejšímu vydání.
- **Záloha a schéma:** [úplná izolovaná obnova 42080871410](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42080871410) PASS: 357 tabulek / 2 triggery a 4341 existujících souborů včetně konfigurace a příloh.
  [Aktuální DB záloha](verification/staff-notifications-release-20261106/RESULTS.md): 385 tabulek / 2 triggery, hash ověřen před aktivací; samostatná obnova této zálohy neproběhla. Schéma current / pending [], dosavadní VS zachované. [Předchozí obnova 42085710492](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42085710492) PASS.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu. Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena. Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** Fio import/auto-confirm a SumUp true; vlastní hostingový cron s minimálním odstupem 600 s.
  Dva skutečné importy PASS; redundantní GitHub plán vypnutý repozitářovou proměnnou, ruční spuštění zachované.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->
## 6. 11. 2026 — zveřejnění základní nabídky BAR a souborový handoff

Po [přípravě neveřejného návrhu a technické přejímce](verification/bar-acceptance-20261106/RESULTS.md)
vlastník výslovně schválil zveřejnění. [Publikační protokol](verification/bar-menu-publication-20261106/RESULTS.md)
dokládá nabídku 1 / vydání 1, všech 45 produktů a fotografií, veřejné menu i starou adresu směrovanou do KIS.
Zveřejnění nezahájilo skutečný finanční provoz. [Session handoff](SESSION_HANDOFF_BAR_2026-11-06.md)
zachovává konkrétní zbývající kroky; [trvalé pravidlo](WORK_DOCUMENTATION_POLICY.md) ukládá rozpracovanou,
dokončenou i plánovanou práci přímo do souborů s odkazy. Původní archivované bloky níže zůstaly beze změny.

## 6. 11. 2026 — pracovní upozornění a souborové předání

[Produkční protokol](verification/staff-notifications-release-20261106/RESULTS.md) a [průběžný plán](WORK_PLAN_CURRENT.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-06-before-staff-notification-release", "part": 0, "sha256": "3cff6f120815d979c025a749c72b9c474f3559f43f0d7c225b798bd9997116eb"} -->
# Aktuální stav projektu

Aktualizováno 6. 11. 2026 (Europe/Prague), po skutečném převodu katalogu BAR a schválených přístupů; dřívější nasazení a aktivace zachované.

- **Pracovní upozornění připravená, zatím nenasazená:** [PR #330](https://github.com/KovoPraha/evidenceTreninku/pull/330) přidává zvoneček, osobní přehled a e-mail pro registráře při žádosti o propojení či registraci sportovce. Přečtení není vyřízení. [Rozsah, přejímka a postup](STAFF_NOTIFICATIONS_2026-11-06.md). Aktuální automatické kontroly jsou u PR; před uvedením do provozu ověřit plánování obecného workeru, příjemce a skutečné doručení. První běh zahrne i starší čekající žádosti. Produkční plánovač ani rozesílání nebyly touto prací změněny.
- **[Omluvenky a náhrady již nasazené a znovu ověřené](verification/makeup-audit-20261106/RESULTS.md):** 6. 11. prošlo 22 testů / 139 assertions, 23 HTTP scénářů a skutečný místní browser (omluva, čekání na docházku, rezervace a storno s vrácením nároku). Mobilní zobrazení a uložená historie PASS. Bez nové chyby či opravy, není potřeba další nasazení. Zápisy pouze na oddělených syntetických datech; přihlášené produkční UAT se nyní neprovádělo.
- **[Pravidelné zpracování členství i pošta zapnuté](MEMBERSHIP_MAIL_ACTIVATION_2026-11-05.md):** automatizace, plán/zápis a pošta aktivní, denně 05:23 UTC. Ostrý apply --send `42108711699` PASS (0 členství/předpisů/dokladů/zpráv, žádná chyba), kontrola `42108836694` potvrdila úspěšný heartbeat v 21:01:18 UTC. Skutečné doručení při prázdné frontě neověřené. Závodní tým zůstává konceptem.
- **[Klubové tarify #316 nasazené](verification/membership-catalog-release-20261105/RESULTS.md):** více disciplín za jednu cenu, měsíční/roční interval a formulář fakturačních údajů.
  Produkční **koncept Závodní tým / 2200 Kč měsíčně**, varianta 951, kategorie Členství v klubu; skupina 86 → MTB 87 / Silnice 88 / Dráha 89. Přihlášený zápis a kontrola UI PASS.
  **Prodej zatím neaktivovaný:** chybí skutečné údaje a schválení vystavovatele, tarifu a publikace.
  Linux 2064/39368, obě MariaDB matice a všech 11 kontrol PASS. Live `ad09174e`, deploy `42076138376` SUCCESS. Stávající platby/VS a Fio/SumUp zachované; nová automatizace i pošta následně zapnuty podle záznamu výše.

- **BAR → KIS: katalog, přístupy i doména převedené:** [Protokol B7](verification/bar-cutover-20261106/RESULTS.md), import `42128255522` a nezávislý status `42128603361` PASS. Přesně 68 produktů / 5 kategorií / 51 fotografií, při převodu zásoby a historie nula. Pouze lucka jako obsluha s původním heslem; jediný schválený správce má explicitní vlastní spotřebu. Úplná obnova KIS `42126301391` a 500 původních BAR souborů `42130849719` PASS. Přepnutí `42131182982` a status `42131378682`: 44 HTTP kontrol; aliasy 14/14 i přihlášený Chrome PASS. Pět původních produkčních workflow pozastaveno. [Technická provozní přejímka](verification/bar-acceptance-20261106/RESULTS.md) v prohlížeči nad syntetickou DB PASS: prodeje, čekající platby, kelímky, storna, uzávěrka −5 Kč a vlastní spotřeba podle grantu. Produkční nabídka **1 / Bar KOVO – základní nabídka**, 45 produktů, fotografie, je uložená jako **neveřejný návrh**; veřejná obrazovka stále čeká. Skutečný login Lucky, první zásoby/kasa, lidská finanční přejímka, publikace a účtování BAR zbývají.

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** karta pro 223 aktivních produktů / nové objednávky, 8 starých plateb zachováno.
  **[Fio hostingový plán ověřený](verification/fio-followup-20261105/RESULTS.md):** dva skutečné importy, všech 45 pohybů bez shodného VS. Žádné vynucené přiřazení; skutečná placená úhrada stále nedoložená.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `76bf0370a06e0ab80bab5ee9af1815835ac24efc`, [deploy 42084130988](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42084130988) SUCCESS.
  [BAR protokol](verification/bar-release-20261105/RESULTS.md): otestovaný a sloučený strom shodný; předchozí členství #316 a předání #317 zachované.
- **Ověření:** všech 11 kontrol PR, CI main i deploy PASS; Linux 2203/41286 bez skipů, samostatné unixové hranice 3/45, MariaDB 10.3/11.4, PHPStan/styl/JS PASS.
  HTTP vydání před 71/71, po 77/77; přihlášený Chrome Finance/Správa baru/Obsluha i následný skutečný katalog PASS. Přihlášení lucky a skutečná barová platba NOT RUN.
  [Čtecí porovnání](verification/bar-release-20261105/release-comparison.json): živé SHA a shodná konfigurace/flags v okamžiku BAR vydání; pozdější samostatná aktivace členství viz výše. Historický manifest není úplnou inventurou BAR.
- **Záloha a schéma:** [úplná izolovaná obnova 42080871410](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42080871410) PASS: 357 tabulek / 2 triggery a 4341 existujících souborů včetně konfigurace a příloh.
  [Nejnovější DB záloha](verification/bar-release-20261105/deploy-database.json) vznikla před migracemi; [obnova 42085710492](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42085710492) PASS. Schema current / pending [], ledger 159 a VS zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu. Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena. Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** Fio import/auto-confirm a SumUp true; vlastní hostingový cron s minimálním odstupem 600 s.
  Dva skutečné importy PASS; redundantní GitHub plán vypnutý repozitářovou proměnnou, ruční spuštění zachované.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 5. 11. 2026 — skutečný hostingový Fio plán a posouzení 45 pohybů

[Protokol](verification/fio-followup-20261105/RESULTS.md) dokládá automatické importy a nezměněné bankovní posouzení.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-05-before-fio-hosting-followup", "part": 0, "sha256": "728ff23d3e78e69017fdd0f5a8a64052e4859fd6ad0dabf6e82eaccbfa295bb4"} -->
# Aktuální stav projektu

Aktualizováno 5. 11. 2026 (Europe/Prague), po aktivaci ostrých plateb Fio a SumUp.

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** opravy #308 nasazené, bankovní historie do 5. 11. importovaná, automatické párování zapnuté. Karta povolená všem 223 aktivním produktům pro nové objednávky; 8 starých plateb zachováno. Živá úhrada a první přirozený běh plánu ještě nedoložené.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `436b1f85dc4319a0d22e9d00864b0fc5fdbe7e9d`,
  [deploy 42006918844](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42006918844) SUCCESS.
  Opravy #308 ověřují autoritativní detail SumUp a odmítají Fio pohyb starší než platba.
  [Protokol](verification/live-payments-20261105/ACTIVATION.md), [porovnání](verification/live-payments-20261105/release-comparison.json); audit 42010713390 potvrdil živé SHA/flags.
  Log aktivace dokládá změněné soubory; nejde o úplnou hash inventuru. Provozní #309/#310 nevyžadují deploy aplikace.
- **Ověření:** všech 11 kontrol #308 PASS, sloučený strom shodný s ověřeným.
  Linux i deploy 2014 testů / 38866 assertions bez skipů; MariaDB 10.3/11.4, PHPStan/styl PASS.
  Cílené 57/413 a provozní 5/35 PASS, HTTP před/po 54/54; živá karta CZK a čtecí API PASS.
  Chrome přesměroval na login; přihlášené platební UAT a skutečná úhrada NOT RUN. Heslo/T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 347 tabulek / 2 triggery;
  [izolovaná obnova 42008819858](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42008819858) PASS včetně počtů všech tabulek.
  SHA-256 `3dfff45238ccd520a6ac798da071f94f5b5c00ae8f20e8639bdda8ab46fe92ea`.
  Schéma current / pending [], migrační ledger 150; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** Fio import/auto-confirm a SumUp true; desetiminutový GitHub plán povolený.
  Ruční živý worker PASS; první přirozený plánovaný běh se zatím nepozoroval.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 5. 11. 2026 — aktivace ostrého Fio a SumUp

[Protokol](verification/live-payments-20261105/ACTIVATION.md) odděluje aktivaci, import a skutečné finanční E2E.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-05-before-live-payments", "part": 0, "sha256": "e6514963caf11b94e666391a71f884ffddd2cecbdfb1dbf5a217c67cdf42871b"} -->
# Aktuální stav projektu

Aktualizováno 5. 11. 2026 (Europe/Prague), po vydání PR #305 a produkčním ověření.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[PR #300 sloučený a nasazený](verification/functional-round9-release-20261105/RESULTS.md):** souhrn se přeskočí při opt-out nebo změně rodinného oprávnění během sestavování. Nové CI a deploy 1997/38644; MariaDB 10.3/11.4 po 49 kontrolách, HTTP před/po 42/42 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `bc627ab12c22ba16feb0ca6cba3340fb87de31a9`,
  [deploy 41987993980](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41987993980) SUCCESS.
  Oprava vratek #305 zachovává TV programy a schválený datový převod; převod se neopakoval.
  [Protokol](verification/functional-round10-release-20261105/RESULTS.md), [porovnání](verification/functional-round10-release-20261105/release-comparison.json).
  Živé SHA potvrdil audit 41988846624, oba změněné soubory log aktivace; nejde o úplnou hash inventuru.
- **Ověření:** všech 11 kontrol #305 PASS, sloučený strom shodný s ověřeným.
  Linux i deploy 2009 testů / 38764 assertions bez skipů; MariaDB 10.3/11.4, PHPStan/styl a audit PASS.
  HTTP před/po 48/48; Chrome ověřil testovací objednávku, návrat, chyby a tři pracovní kontexty.
  Trenérský kontext odmítnutý; bez skladových/finančních zápisů, původní TV kontext obnovený.
  Produkce nemá vratkové případy; historii nad 100 a křížené zápisy dokládá místní sada/CI. Heslo/T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 347 tabulek / 2 triggery;
  [izolovaná obnova 41988855944](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41988855944) PASS včetně počtů všech tabulek.
  SHA-256 `3a45fc043fc25b8d9220fdc43a103dabb74431dce45d8143ee27e19f0cba3bbd`.
  Schéma current / pending [], migrační ledger 150; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 5. 11. 2026 — PR #305 sloučený, nasazený a ověřený

[Protokol](verification/functional-round10-release-20261105/RESULTS.md) dokládá review, chráněné vydání, přihlášené čtecí ověření a izolovanou obnovu.
Předchozí místní snapshot zůstává níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-05-before-pr305-release", "part": 0, "sha256": "f937dfe0f31224791a00c07bad25decf3e138e7c7792404af9b0cd4227c55cb7"} -->
# Aktuální stav projektu

Aktualizováno 5. 11. 2026 (Europe/Prague), po desátém funkčním průchodu; nová oprava zatím nenasazená.

- **[Desátý funkční průchod](verification/functional-uat-round10-20261105/RESULTS.md):** F10 opravená místně: vratky zachovají objednávku a úplný přehled se stránkuje. Původní HTTP 33 před/po, nová sada 38 kontrol, souběhy MariaDB 19+6 a skutečný Chrome PASS. Oprava **nenasazená**; heslo/T07 vynechané.

- **[PR #300 sloučený a nasazený](verification/functional-round9-release-20261105/RESULTS.md):** souhrn se přeskočí při opt-out nebo změně rodinného oprávnění během sestavování. Nové CI a deploy 1997/38644; MariaDB 10.3/11.4 po 49 kontrolách, HTTP před/po 42/42 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `97cf47929e09fae420b2171c443b98289fa8a1b5`,
  [deploy 41978905942](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41978905942) SUCCESS.
  PR #300 změnil pouze generátor rodinného souhrnu; již nasazené TV programy #301 zachované.
  [Protokol](verification/functional-round9-release-20261105/RESULTS.md),
  [strojové porovnání](verification/functional-round9-release-20261105/release-comparison.json).
  Živé SHA potvrdil audit 41979427383, změněný soubor log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol aktualizovaného #300 PASS, sloučený strom shodný s ověřeným,
  Linux i deploy 1997 testů / 38644 assertions; MariaDB 10.3/11.4, profily, PHPStan/styl a audit PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 42/42 PASS.
  Přihlášený produkční průchod v Chrome bez relace NOT RUN; místní průchod má samostatný protokol. Heslo/T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 347 tabulek / 2 triggery;
  [izolovaná obnova 41979519304](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41979519304) PASS včetně počtů řádků všech tabulek.
  SHA-256 `1f3a5ef83d62a57fce0f5e25a7e36dfc101c49591f2eea9587c64712295c513b`.
  Schéma current / pending [], migrační ledger 150; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 5. 11. 2026 — desátý funkční průchod, kontext a historie vratek

[Protokol](verification/functional-uat-round10-20261105/RESULTS.md) dokládá místní reprodukci a opravu F10.
Bez dalšího nasazení; předchozí stav zachovaný níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-05-before-functional-round10", "part": 0, "sha256": "62b2c7fcf258c1c4c8c734b520d193e85edfdd269ec56174fe2401651478b527"} -->
# Aktuální stav projektu

Aktualizováno 5. 11. 2026 (Europe/Prague), po vydání PR #300 a jeho technickém ověření.

- **[PR #300 sloučený a nasazený](verification/functional-round9-release-20261105/RESULTS.md):** souhrn se přeskočí při opt-out nebo změně rodinného oprávnění během sestavování. Nové CI a deploy 1997/38644; MariaDB 10.3/11.4 po 49 kontrolách, HTTP před/po 42/42 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[PR #297/#298 sloučené a nasazené](verification/functional-round7-release-20261104/RESULTS.md):** úplný filtr úrovní zapojení a stránkování; nově hlášená dev závislost opravena bez oslabení gate. CI i deploy 1983/38433, HTTP před/po 37/37 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `97cf47929e09fae420b2171c443b98289fa8a1b5`,
  [deploy 41978905942](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41978905942) SUCCESS.
  PR #300 změnil pouze generátor rodinného souhrnu; již nasazené TV programy #301 zachované.
  [Protokol](verification/functional-round9-release-20261105/RESULTS.md),
  [strojové porovnání](verification/functional-round9-release-20261105/release-comparison.json).
  Živé SHA potvrdil audit 41979427383, změněný soubor log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol aktualizovaného #300 PASS, sloučený strom shodný s ověřeným,
  Linux i deploy 1997 testů / 38644 assertions; MariaDB 10.3/11.4, profily, PHPStan/styl a audit PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 42/42 PASS.
  Přihlášený produkční průchod v Chrome bez relace NOT RUN; místní průchod má samostatný protokol. Heslo/T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 347 tabulek / 2 triggery;
  [izolovaná obnova 41979519304](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41979519304) PASS včetně počtů řádků všech tabulek.
  SHA-256 `1f3a5ef83d62a57fce0f5e25a7e36dfc101c49591f2eea9587c64712295c513b`.
  Schéma current / pending [], migrační ledger 150; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 5. 11. 2026 — PR #300 sloučený, nasazený a technicky ověřený

[Protokol](verification/functional-round9-release-20261105/RESULTS.md) dokládá nové CI nad aktuálním main, chráněné vydání a izolovanou obnovu.
Předchozí místní snapshot zůstává níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-05-before-pr300-release", "part": 0, "sha256": "e2aabc956b7f7b3041eff228a32cd0410816000e3923cecff170338c16020fc8"} -->
# Aktuální stav projektu

Aktualizováno 4. 11. 2026 (Europe/Prague), po devátém funkčním průchodu; nová oprava zatím nenasazená.

- **[Devátý funkční průchod](verification/functional-uat-round9-20261104/RESULTS.md):** F09 opravená místně: souběh sestavení rodinného souhrnu s opt-out či změnou oprávnění. HTTP 37/37, cílené testy 34/365, MariaDB kontrakt 49 kontrol a skutečný browser PASS. Oprava **nenasazená**; heslo/T07 vynechané.

- **[PR #297/#298 sloučené a nasazené](verification/functional-round7-release-20261104/RESULTS.md):** úplný filtr úrovní zapojení a stránkování; nově hlášená dev závislost opravena bez oslabení gate. CI i deploy 1983/38433, HTTP před/po 37/37 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `0171ba5ad2c05c26caf4322db1837bb81fd396b7`,
  [deploy 41899167396](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41899167396) SUCCESS.
  PR #297 dodal dva runtime soubory přehledu; #298 pouze opravenou dev závislost a její kontrakt.
  [Protokol](verification/functional-round7-release-20261104/RESULTS.md),
  [strojové porovnání](verification/functional-round7-release-20261104/release-comparison.json).
  Živé SHA potvrdil audit 41899829857, dodání obou souborů log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol #297 i #298 PASS, sloučené stromy shodné s ověřenými,
  Linux i deploy 1983 testů / 38433 assertions; MariaDB 10.3/11.4, profily, PHPStan/styl a audit PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 37/37 PASS.
  Přihlášený produkční průchod bez relace NOT RUN; místní browser PASS. Heslo a T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 342 tabulek / 2 triggery;
  [izolovaná obnova 41899840214](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41899840214) PASS včetně počtů řádků všech tabulek.
  SHA-256 `d837d9d8b1400a9e8eba511329bf43fc53ae4486dcef6885cc83be1bcc42a7e2`.
  Schéma current / pending [], migrační ledger 149; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 4. 11. 2026 — devátý funkční průchod, oprava rodinných souhrnů

[Protokol](verification/functional-uat-round9-20261104/RESULTS.md) popisuje dvě reprodukované chyby souběhu a místní opravu.
Bez dalšího nasazení; předchozí stav zůstává níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-04-before-functional-round9", "part": 0, "sha256": "80389d60b3090f4ad9e2761c1e895c31cea5deca3ca1f7934b000bd99e41ec1e"} -->
# Aktuální stav projektu

Aktualizováno 4. 11. 2026 (Europe/Prague), po vydání PR #297/#298 a osmém funkčním průchodu.

- **[PR #297/#298 sloučené a nasazené](verification/functional-round7-release-20261104/RESULTS.md):** úplný filtr úrovní zapojení a stránkování; nově hlášená dev závislost opravena bez oslabení gate. CI i deploy 1983/38433, HTTP před/po 37/37 a izolovaná obnova PASS. Přihlášené produkční UAT bez relace NOT RUN; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Čtvrtý funkční průchod](verification/functional-uat-round4-20261104/RESULTS.md):** 70 HTTP kontrol zdravotních podkladů, docházky a náhrad PASS; browser ověřil papírový podklad a návaznost do rodiny. Opravené zachování původu papírové docházky je **nasazené v PR #295**. Místní sada 1977 testů; heslo/T07 dále odložené.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `0171ba5ad2c05c26caf4322db1837bb81fd396b7`,
  [deploy 41899167396](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41899167396) SUCCESS.
  PR #297 dodal dva runtime soubory přehledu; #298 pouze opravenou dev závislost a její kontrakt.
  [Protokol](verification/functional-round7-release-20261104/RESULTS.md),
  [strojové porovnání](verification/functional-round7-release-20261104/release-comparison.json).
  Živé SHA potvrdil audit 41899829857, dodání obou souborů log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol #297 i #298 PASS, sloučené stromy shodné s ověřenými,
  Linux i deploy 1983 testů / 38433 assertions; MariaDB 10.3/11.4, profily, PHPStan/styl a audit PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 37/37 PASS.
  Přihlášený produkční průchod bez relace NOT RUN; místní browser PASS. Heslo a T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 342 tabulek / 2 triggery;
  [izolovaná obnova 41899840214](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41899840214) PASS včetně počtů řádků všech tabulek.
  SHA-256 `d837d9d8b1400a9e8eba511329bf43fc53ae4486dcef6885cc83be1bcc42a7e2`.
  Schéma current / pending [], migrační ledger 149; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 4. 11. 2026 — vydání PR #297/#298 a osmý funkční průchod

[Protokol vydání](verification/functional-round7-release-20261104/RESULTS.md) dokládá bezpečnostní odblokování a nasazení.
[Osmý průchod](verification/functional-uat-round8-20261104/RESULTS.md) přidal přípravu období bez nové chyby runtime.
Předchozí stav je zachovaný níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-04-before-functional-round7-release", "part": 0, "sha256": "38253f1e31cf1a12b91ce514d116a3423e0ced8ec62a8f0b66dec5a10d82fe6c"} -->
# Aktuální stav projektu

Aktualizováno 4. 11. 2026 (Europe/Prague), po sedmém funkčním průchodu; nová oprava zatím nenasazená.

- **[Sedmý funkční průchod](verification/functional-uat-round7-20261104/RESULTS.md):** oprava F08 filtru úrovní zapojení za hranicí 1000 osob, nově úplné počty a stránkování. Chrome i 39 HTTP scénářů adresáře/sportovní činnosti PASS; místně 1982 testů (3 Windows skipy). Oprava **nenasazená**, heslo/T07 vynechané.

- **[PR #295 sloučený a nasazený](verification/functional-round4-release-20261104/RESULTS.md):** zachování papírového původu při opravě docházky. CI i deploy 1977/38403, HTTP před/po 35/35 a izolovaná obnova zálohy PASS. Produkční formulář ověřen bez zápisu; heslo/T07 vynechané.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Čtvrtý funkční průchod](verification/functional-uat-round4-20261104/RESULTS.md):** 70 HTTP kontrol zdravotních podkladů, docházky a náhrad PASS; browser ověřil papírový podklad a návaznost do rodiny. Opravené zachování původu papírové docházky je **nasazené v PR #295**. Místní sada 1977 testů; heslo/T07 dále odložené.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `7e7a6364a3527bce1c6ec4b789468bd716f28fb4`,
  [deploy 41870966110](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41870966110) SUCCESS.
  PR #295 dodal opravu přípravy formuláře docházky; bez změny writeru, historie a schématu.
  [Protokol](verification/functional-round4-release-20261104/RESULTS.md),
  [strojové porovnání](verification/functional-round4-release-20261104/release-comparison.json).
  Živé SHA potvrdil čtecí audit 41871614594, dodání souboru log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol #295 PASS, sloučený strom shodný s ověřeným,
  Linux i deploy 1977 testů / 38403 assertions; MariaDB 10.3/11.4, profily a PHPStan/styl PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 35/35 PASS.
  Produkční formulář docházky PASS bez uložení; úplné UAT, změna hesla a T07 nejsou uzavřené.
- **Záloha a schéma:** čerstvá záloha vydání, 342 tabulek / 2 triggery;
  [izolovaná obnova 41871628355](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41871628355) PASS včetně počtů řádků všech tabulek.
  SHA-256 `9f4d39a022d78e44ea2eb434c87bfb3e19007566d8850443df24cfa4bdc5ee11`.
  Schéma current / pending [], migrační ledger 149; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 4. 11. 2026 — sedmý funkční průchod

[Následující průchod](verification/functional-uat-round7-20261104/RESULTS.md) zachycuje místní opravu F08; produkce beze změny.
Předchozí aktuální stav je zachovaný níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-04-before-functional-round7", "part": 0, "sha256": "cbfbdffa3ddf43c0155b73644bcaf8e1bb017ecb71bfb740b642b12aa4183a4d"} -->
# Aktuální stav projektu

Aktualizováno 4. 11. 2026 (Europe/Prague), po vydání PR #295 a ověření produkce.

- **[PR #295 sloučený a nasazený](verification/functional-round4-release-20261104/RESULTS.md):** zachování papírového původu při opravě docházky. CI i deploy 1977/38403, HTTP před/po 35/35 a izolovaná obnova zálohy PASS. Produkční formulář ověřen bez zápisu; heslo/T07 vynechané.

- **[Šestý funkční průchod](verification/functional-uat-round6-20261104/RESULTS.md):** skutečný Chrome registráře: produkční mobilní UI bez doménových zápisů a místní koncept/publikace/skrytí, historický papírový podklad s opravou a uzavření pracovního úkolu PASS. Všech 16 kontrol persistence PASS; bez nové chyby runtime. PR #295 již nasazený; heslo/T07 vynechané.

- **[Pátý funkční průchod](verification/functional-uat-round5-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob PASS; cílená sada 35/288 a souběžné zveřejnění v MariaDB PASS. Bez nové potvrzené chyby runtime; browser této vlny kvůli timeoutům NOT RUN. PR #295 již nasazený; heslo/T07 odložené.

- **[Čtvrtý funkční průchod](verification/functional-uat-round4-20261104/RESULTS.md):** 70 HTTP kontrol zdravotních podkladů, docházky a náhrad PASS; browser ověřil papírový podklad a návaznost do rodiny. Opravené zachování původu papírové docházky je **nasazené v PR #295**. Místní sada 1977 testů; heslo/T07 dále odložené.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `7e7a6364a3527bce1c6ec4b789468bd716f28fb4`,
  [deploy 41870966110](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41870966110) SUCCESS.
  PR #295 dodal opravu přípravy formuláře docházky; bez změny writeru, historie a schématu.
  [Protokol](verification/functional-round4-release-20261104/RESULTS.md),
  [strojové porovnání](verification/functional-round4-release-20261104/release-comparison.json).
  Živé SHA potvrdil čtecí audit 41871614594, dodání souboru log aktivace; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol #295 PASS, sloučený strom shodný s ověřeným,
  Linux i deploy 1977 testů / 38403 assertions; MariaDB 10.3/11.4, profily a PHPStan/styl PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 35/35 PASS.
  Produkční formulář docházky PASS bez uložení; úplné UAT, změna hesla a T07 nejsou uzavřené.
- **Záloha a schéma:** čerstvá záloha vydání, 342 tabulek / 2 triggery;
  [izolovaná obnova 41871628355](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41871628355) PASS včetně počtů řádků všech tabulek.
  SHA-256 `9f4d39a022d78e44ea2eb434c87bfb3e19007566d8850443df24cfa4bdc5ee11`.
  Schéma current / pending [], migrační ledger 149; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 4. 11. 2026 — nasazení opravy papírové docházky PR #295

Autorizované sloučení, chráněné nasazení a produkční kontroly popisuje
[samostatný protokol](verification/functional-round4-release-20261104/RESULTS.md).
Původní stav před vydáním je zachovaný níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-04-before-functional-round4-release", "part": 0, "sha256": "5e6cafbb0520bd4f4fedcc529034e12d34426cccdaab971b6b0cd73f0b67265c"} -->
# Aktuální stav projektu

Aktualizováno 4. 11. 2026 (Europe/Prague), po vydání PR #293 a šestém funkčním průchodu.

- **[Šestý funkční průchod](verification/functional-uat-round6-20261104/RESULTS.md):** skutečný Chrome registráře: produkční mobilní UI bez doménových zápisů a místní koncept/publikace/skrytí, historický papírový podklad s opravou a uzavření pracovního úkolu PASS. Všech 16 kontrol persistence PASS; bez nové chyby runtime. PR #295 stále otevřený/nenasazený, heslo/T07 vynechané.

- **[Pátý funkční průchod](verification/functional-uat-round5-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob PASS; cílená sada 35/288 a souběžné zveřejnění v MariaDB PASS. Bez nové potvrzené chyby runtime; browser této vlny kvůli timeoutům NOT RUN. PR #295 zůstává nesloučený/nenasazený, heslo/T07 odložené.

- **[Čtvrtý funkční průchod](verification/functional-uat-round4-20261104/RESULTS.md):** 70 HTTP kontrol zdravotních podkladů, docházky a náhrad PASS; browser ověřil papírový podklad a návaznost do rodiny. Opravené zachování původu papírové docházky je **nenasazené**. Místní sada 1977 testů; heslo/T07 dále odložené.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. potvrdil 30 aktivních pracovních účtů s pozicí trenéra, 29 bez rozsahu.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `94982c44d7b7737bddcca46d3ebb9fb4f698abef`,
  [deploy 41835865547](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41835865547) SUCCESS.
  PR #293 dodal čtyři runtime soubory; evidence bez sezon a předchozí CLI opravy jsou zahrnuté.
  [Protokol](verification/functional-round3-release-20261104/RESULTS.md),
  [strojové porovnání](verification/functional-round3-release-20261104/release-comparison.json).
  Živé SHA potvrdil čtecí audit 41836644728, aktivaci souborů log rsync; nejde o úplnou hash inventuru.
  Schválený datový převod zůstává zachovaný, při vydání se neopakoval.
- **Ověření:** všech 11 kontrol #293 PASS, sloučený strom shodný s ověřeným,
  Linux i deploy 1971 testů / 38392 assertions; MariaDB 10.3/11.4, profily a PHPStan/styl PASS.
  Deploy ověřil dostupnost a ochranu klíče archivu; anonymní HTTP před/po 30/30 PASS.
  Produkční náhled členství PASS; úplné přihlášené UAT, změna hesla a T07 nejsou uzavřené.
- **Záloha a schéma:** čerstvá záloha vydání, 342 tabulek / 2 triggery;
  [izolovaná obnova 41837623683](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41837623683) PASS včetně počtů řádků všech tabulek.
  SHA-256 `bd429f420f6fd0592b52f1a93ad2967b938731fa6ee881f8c5676bb1b182a553`.
  Schéma current / pending [], migrační ledger 149; dosavadní variabilní symboly zachované.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** čtecí audit po nasazení potvrdil Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 2. 11. 2026 — nasazení druhé funkční vlny PR #274

Následné autorizované sloučení, nasazení a produkční kontroly mají
[samostatný protokol](verification/functional-round2-release-20261102/RESULTS.md).
Předchozí stav před tímto vydáním je zachován níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-02-before-functional-round2-release", "part": 0, "sha256": "8439a12a325402a5c969b92ac5073ed527e46babd80ed7cea7f5d8c2eac2668d"} -->
# Aktuální stav projektu

Aktualizováno 2. 11. 2026 (Europe/Prague), po druhém místním funkčním průchodu; živé vydání beze změny.

- [Další funkční testování](verification/functional-uat-round2-20261102/RESULTS.md): 35 PASS a opravený seed dema; Windows 1905/38260 (3 skipy). Nová oprava zatím nesloučena a nenasazena.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  37 aktivních pracovních účtů má pozici trenéra, 36 zůstává bez rozsahu;
  29 účtů je způsobilých k obnově hesla a původních 8 zůstává blokovaných.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `c1686b4895c2d45428a4ca492b3c56fc4d0fe286`,
  [deploy 41365449270](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41365449270) SUCCESS.
  [PR #272](https://github.com/KovoPraha/evidenceTreninku/pull/272) přidává tři UI opravy;
  předchozí oprava neplatných/použitých odkazů PR #269, pilot a W6–W15 zachovány.
  [Protokol](verification/functional-release-20261102/RESULTS.md),
  [porovnání](verification/functional-release-20261102/release-comparison.json).
  Živé SHA/run potvrdil čtecí audit 41365953921; rsync všech tří runtime souborů
  a přesný veřejný CSS hash ověřeny. Nejde o úplnou inventuru hashů runtime.
- **Ověření:** všech 11 PR kontrol PASS, sloučený strom shodný s ověřeným,
  Linux 1902 testů / 38239 assertions, JavaScript 19/19;
  POSIX bez skipů, MariaDB 10.3/11.4 a objemové profily PASS.
  Deploy zopakoval 1902/38239; HTTP před i po 26/26; produkční katalog/filtry PASS.
  Produkční relace odhlášená: přihlášené UI znovu neověřeno; syntetické UAT je místní.
  Změna hesla, skutečný použitý odkaz a T07 jsou dle vlastníka nyní vynechány.
- **Záloha a schéma:** nová ověřená záloha 337 tabulek / 2 triggery;
  [doklad](verification/functional-release-20261102/deployment.json). Poslední doložená
  [izolovaná obnova starší generace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41330986065)
  PASS; nová generace se v tomto vydání neobnovovala. Schéma current / pending [], ledger 143,
  dosavadní variabilní symboly beze změny.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** hash i přílohy před/po shodné; Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 2. 11. 2026 — druhé místní funkční ověření

Další syntetické testy a oprava přípravy dema mají [samostatný protokol](verification/functional-uat-round2-20261102/RESULTS.md).
Produkční vydání se v této vlně neměnilo; předchozí stav je zachován níže.

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-02-before-functional-round2", "part": 0, "sha256": "2e030d6b71e20993a5aa27331d07bebb631991d0738bacf2c2c6267090dbe079"} -->
# Aktuální stav projektu

Aktualizováno 2. 11. 2026 (Europe/Prague), po nasazení funkčních oprav PR #272.

- [Funkční opravy PR #272 nasazeny](verification/functional-release-20261102/RESULTS.md): vrstvy účtového menu, přístupné názvy měření a viditelná poznámka Kolo. [Místní browser](verification/functional-uat-20261102/RESULTS.md): 36 PASS / 3 FIXED.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  37 aktivních pracovních účtů má pozici trenéra, 36 zůstává bez rozsahu;
  29 účtů je způsobilých k obnově hesla a původních 8 zůstává blokovaných.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `c1686b4895c2d45428a4ca492b3c56fc4d0fe286`,
  [deploy 41365449270](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41365449270) SUCCESS.
  [PR #272](https://github.com/KovoPraha/evidenceTreninku/pull/272) přidává tři UI opravy;
  předchozí oprava neplatných/použitých odkazů PR #269, pilot a W6–W15 zachovány.
  [Protokol](verification/functional-release-20261102/RESULTS.md),
  [porovnání](verification/functional-release-20261102/release-comparison.json).
  Živé SHA/run potvrdil čtecí audit 41365953921; rsync všech tří runtime souborů
  a přesný veřejný CSS hash ověřeny. Nejde o úplnou inventuru hashů runtime.
- **Ověření:** všech 11 PR kontrol PASS, sloučený strom shodný s ověřeným,
  Linux 1902 testů / 38239 assertions, JavaScript 19/19;
  POSIX bez skipů, MariaDB 10.3/11.4 a objemové profily PASS.
  Deploy zopakoval 1902/38239; HTTP před i po 26/26; produkční katalog/filtry PASS.
  Produkční relace odhlášená: přihlášené UI znovu neověřeno; syntetické UAT je místní.
  Změna hesla, skutečný použitý odkaz a T07 jsou dle vlastníka nyní vynechány.
- **Záloha a schéma:** nová ověřená záloha 337 tabulek / 2 triggery;
  [doklad](verification/functional-release-20261102/deployment.json). Poslední doložená
  [izolovaná obnova starší generace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41330986065)
  PASS; nová generace se v tomto vydání neobnovovala. Schéma current / pending [], ledger 143,
  dosavadní variabilní symboly beze změny.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** hash i přílohy před/po shodné; Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 2. 11. 2026 — funkční opravy PR #272

Předchozí stav před nasazením UI oprav je zachován beze změny níže.
Nové vydání dokládá [produkční protokol](verification/functional-release-20261102/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-02-before-functional-release", "part": 0, "sha256": "a0314443b411d270ca3dda5df13ad61079a46c7886c6b55f2e2a2847d2f49562"} -->
# Aktuální stav projektu

Aktualizováno 2. 11. 2026 (Europe/Prague), bez dalšího produkčního nasazení.

- [Funkční browser ověření](verification/functional-uat-20261102/RESULTS.md): 36 PASS a 3 místně opravené UI nálezy; veřejná produkce pouze čtena, zápisy pouze synteticky místně. Nové opravy dosud nenasazeny.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  37 aktivních pracovních účtů má pozici trenéra, 36 zůstává bez rozsahu;
  29 účtů je způsobilých k obnově hesla a původních 8 zůstává blokovaných.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `acce3c1351cddbcad12fb5fea11afe6ae8936001`,
  [deploy 41349120615](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41349120615) SUCCESS.
  [PR #269](https://github.com/KovoPraha/evidenceTreninku/pull/269) ověřuje odkaz před zadáním hesla;
  použitý/neplatný odkaz nenabízí heslový formulář. Pilot a W6–W15 zůstávají součástí vydání.
  [Protokol](verification/trainer-reset-release-20261101/RESULTS.md),
  [porovnání](verification/trainer-reset-release-20261101/release-comparison.json).
  Živé SHA/run potvrdil čtecí audit 41349491104 a nové chování prohlížeč;
  nejde o úplnou inventuru hashů runtime ani nový skutečný reset hesla.
- **Ověření:** všech 11 PR kontrol PASS, sloučený strom shodný s ověřeným,
  Linux 1900 testů / 38192 assertions,
  POSIX bez skipů, MariaDB 10.3/11.4 a objemové profily PASS.
  Deploy zopakoval 1900/38192; HTTP před i po 26/26 a browser odmítnutí neplatného odkazu PASS.
  [Částečné browser UAT](verification/trainer-browser-uat-20261101-1955-a7c2/RESULTS.md) před opravou
  zůstává historické; skutečný použitý odkaz po opravě a T07 vyžadují součinnost vlastníka.
- **Záloha a schéma:** nová ověřená záloha 337 tabulek / 2 triggery;
  [doklad](verification/trainer-reset-release-20261101/deployment.json). Poslední doložená
  [izolovaná obnova starší generace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41330986065)
  PASS; nová generace se v tomto vydání neobnovovala. Schéma current / pending [], ledger 143,
  dosavadní variabilní symboly beze změny.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** hash i přílohy před/po shodné; Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->

## 1. 11. 2026 — pilot před opravou obnovovacího formuláře

Původní živé vydání `87596760`, deploy 41330031591 a jeho technické ověření
jsou zachovány v následujícím stavovém snímku. Následná oprava a nasazení
PR #269 mají [samostatný protokol](verification/trainer-reset-release-20261101/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-11-01-before-reset-release", "part": 0, "sha256": "126a9f6356cbab950e25a05f6a8891c48ddac4f31f10e476daca8ac8594be431"} -->
# Aktuální stav projektu

Aktualizováno 1. 11. 2026 (Europe/Prague), po založení odděleného trenérského pilotu.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  37 aktivních pracovních účtů má pozici trenéra, 36 zůstává bez rozsahu;
  29 účtů je způsobilých k obnově hesla a původních 8 zůstává blokovaných.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Jediný schválený testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json). Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Živé vydání:** `87596760f4267c9db378e8a4062e604fd22d68fa`,
  [deploy 41330031591](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41330031591) SUCCESS.
  Zahrnuje provozní pilot PR #266, předchozí obnovu hesla a W6–W15.
  [Protokol](verification/trainer-pilot-20261101/RESULTS.md),
  [porovnání vydání](verification/trainer-pilot-20261101/release-comparison.json).
  Živé SHA/run potvrdil následný read-only audit 41330824978;
  identita je doložena deployment metadata a workflow, nikoli novou inventurou všech souborů.
- **Ověření:** všech 11 PR kontrol PASS, sloučený strom shodný s ověřeným,
  Linux 1895 testů / 38095 assertions,
  POSIX bez skipů, MariaDB 10.3/11.4 a objemové profily PASS.
  Deploy znovu provedl 1895/38095; HTTP před i po 26/26, trenérské stránky 3/3.
  Izolovaný HTTP průchod prokázal reset, přihlášení a odvolání původní relace.
- **Záloha a schéma:** čerstvá záloha 337 tabulek / 2 triggery včetně hotového
  pilotu. [Izolovaná obnova této zálohy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41330986065)
  PASS. Schéma current / pending [], ledger 143 beze změny,
  dosavadní variabilní symboly beze změny.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu.
  Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena.
  Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace a flags:** hash i přílohy před/po shodné; Fio import/auto-confirm,
  SumUp, Stripe a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  UAT false, import false; žádné integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 31. 10. 2026 — obnova trenérských hesel

Navazující PR #260 a deploy 41188114928 SUCCESS: místo opožděného GitHub
schedule samostatný minutový cron KOVO. Dva automatické heartbeat PASS,
Linux 1878/37987, nová záloha a skutečná obnova 337 tabulek / 2 triggerů.
[Protokol plánovače](verification/trainer-recovery-20261031/scheduler/RESULTS.md).

PR #258, deploy 41185815825 SUCCESS. Trenérský reset přes jednoznačný e-mail,
odvolání relací, šifrovaná fronta a samostatný worker. Linux 1873/37959,
MariaDB 10.3/11.4, izolovaný HTTP průchod a obnova zálohy PASS.
Produkční read-only inventura: 28/36 pracovních účtů způsobilých k obnově,
8 blokovaných; 36 trenérských pozic bez explicitního rozsahu. Jednorázový
testovací e-mail přijat transportem, příjemce dosud nepotvrdil doručení.
[Protokol a limity](verification/trainer-recovery-20261031/RESULTS.md).

## 30. 10. 2026 — obnova DB kapacity a nasazení W10.3–W15

Deploy 41129311692 SUCCESS; nová záloha a její izolovaná obnova, HTTP 26/26, ledger 142. [Protokol](verification/db-temp-recovery-20261030/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-blocked-final", "part": 0, "sha256": "1f656ec61198ece6c74c376d36d2253adc1682ab62d70bfa28b970e421e92e75"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague), po pokusu o nasazení v 17:04 UTC.

- **Implementace W6–W15:** dokončená a sloučená, poslední [PR #255](https://github.com/KovoPraha/evidenceTreninku/pull/255).
  [Přehled oblastí a omezení](REFACTORING_CLOSURE_2026-10-30.md).
  Cílové aplikační SHA `2345b648a237973e96593daa5d8588be2a99c28a`.
- **CI přesného cíle:** [Testy 41094283333](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41094283333),
  [PHP quality 41094283244](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41094283244),
  [docs 41094283278](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41094283278),
  [CodeQL 41094283424](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41094283424) SUCCESS.
  Linux 1864 testů / 37843 assertions, POSIX bez skipů, MariaDB 10.3/11.4,
  typy/styl, JS, souběhy, rozpočty a skutečná izolovaná obnova PASS.
- **Poslední doložené živé vydání:** W10.2 `7828758cfe832a99c11ddeafe916b8480e501feb`,
  [deploy 41077903487](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41077903487).
  [Poslední úspěšné porovnání vydání](verification/refactoring-w102-release-20261030/release-comparison.json).
  Ověřeno read-only runem 41094301278 před novým pokusem.
- **Nasazení W10.3–W15 BLOKOVÁNO:** [41095272194](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41095272194)
  selhalo při záloze, před migrací a aktivací: MariaDB 1021 / disk full v `/tmp`.
  [Protokol a podklady pro hosting](verification/refactoring-final-release-20261030/RESULTS.md).
  Následný audit chybu potvrdil 3×. Web vidí 17,9 GB volných; stav DB prostoru,
  inodeů a kvót tím není prokázán. Nic z rollbacků/záloh nebylo odstraňováno.
  HTTP před 26/26, po pokusu 13/26: katalog/detail vracejí 500 na původní verzi.
- **Provozní zásah:** správce hostingu musí prověřit skutečný DB `/tmp`,
  inody/kvóty a namespace procesu. Po nápravě čerstvý audit + HTTP,
  nový deploy se zálohou a následný release důkaz. Finální brána není uzavřena.
- **Poslední úspěšná kontrola flags:** Fio import/auto-confirm, SumUp, Stripe
  a Velocota false; Packeta nedefinovaná, KIS canonical writes false.
  Config hash a přílohy odpovídaly W10.2; ledger 141. Nová migrace čeká (cílově 142).
  Selhaný pokus měl UAT false a import false; integrace nebyly aktivovány.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 - W10.3-W15: CI PASS, release blocked

PR #255; deploy 41095272194 failed before migrations and activation. [Evidence](verification/refactoring-final-release-20261030/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w102", "part": 0, "sha256": "4d241c3f883b378103c1d0a89793ff2d21dcbfa345b40a11f77f933ad3e197ed"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `7828758cfe832a99c11ddeafe916b8480e501feb`,
  [PR #247](https://github.com/KovoPraha/evidenceTreninku/pull/247),
  [deploy 41077903487](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41077903487), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w102-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41076568762](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41076568762), [PHP quality 41076571091](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41076571091), [Testy 41076568814](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41076568814), [Push on main 41076568914](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41076568914).
  1848 testů / 37639 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** průběžný XLSX zápis zvládá 100 000 pohybů pod 256 MiB;
  shodné hodnoty, typy, formátování, textové VS a účetní snapshot.
  [W10.2](REFACTORING_W102_2026-10-30.md); v CI celý export 23 s / 190 MB.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w102-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W10.3 / W10.4 a W11–W15 podle
  [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 - W10.2 release

PR #247; deploy 41077903487 SUCCESS. [Evidence](verification/refactoring-w102-release-20261030/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w92", "part": 0, "sha256": "a771c065d2aa87abadd5f1418a4b3d4eb5ec49667f7dcbcfbf6acdb891b6224c"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `360355fd30238c11fc7bdd608b7c30f5a0140c0c`,
  [PR #245](https://github.com/KovoPraha/evidenceTreninku/pull/245) / [#246](https://github.com/KovoPraha/evidenceTreninku/pull/246),
  [deploy 41074968191](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41074968191), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w92-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41073944566](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41073944566), [PHP quality 41073944540](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41073944540), [Testy 41073944651](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41073944651), [Push on main 41073944352](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41073944352).
  1847 testů / 37281 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W9.2 dávkuje podmínky programového košíku, 1862 → 275 SQL;
  W10.1 indexuje finanční projekce při zachování snapshotu a XLSX.
  [W9.2](REFACTORING_W92_2026-10-30.md), [W10](REFACTORING_W10_2026-10-30.md).
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w92-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W10.2 / W10.3 a W11–W15 podle
  [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 - W9.2 / W10.1 release

PR #245 / #246; deploy 41074968191 SUCCESS. [Evidence](verification/refactoring-w92-release-20261030/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w91", "part": 0, "sha256": "b4098aad18947a62a573026e60377695b25df85b5c45bcdd4e199016a5e050e4"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `a9906d6552e56f20471016a23ff98cc6535ed254`,
  [PR #244](https://github.com/KovoPraha/evidenceTreninku/pull/244),
  [deploy 41070277597](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41070277597), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w91-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41068909919](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41068909919), [PHP quality 41068909820](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41068909820), [Testy 41068909842](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41068909842), [Push on main 41068909367](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41068909367).
  1844 testů / 36778 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W9.1 dávkuje zůstatky skladu, 10000 variant 20008 → 34 SQL;
  stejné HTML, data a role. Filtrované čtení omezuje PHP paměť.
  [W9](REFACTORING_W9_2026-10-30.md); W8.5 přidává sportovní souběhy do CI.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w91-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W9.2 a W10–W15 podle
  [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W9.1 skladový přehled nasazen

PR #244, release `a9906d6552e56f20471016a23ff98cc6535ed254`, deploy 41070277597 SUCCESS.
1844 testů / 36778 assertions; HTTP 26/26,
konfigurace, flags, VS a ledger shodné, UAT false.
[Protokol](verification/refactoring-w91-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w84", "part": 0, "sha256": "21957a3306872640f22706bd37771346a8b7984710da54976a8e3262679ee3fb"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `46ffede1c368d33c25c524f967be02f2040cb1a9`,
  [PR #241](https://github.com/KovoPraha/evidenceTreninku/pull/241),
  [deploy 41063201796](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41063201796), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w84-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [PHP quality 41062190133](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41062190133), [Push on main 41062189830](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41062189830), [Current documentation 41062190230](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41062190230), [Testy 41062190138](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41062190138).
  1842 testů / 36744 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W8.4 dávkuje přílohy povolených klubových akcí a vozidla;
  roční seznam správce 2913 → 9 SQL, veřejnost 521 → 6, rodina 2289 → 734.
  Shodná data, nižší paměť; autorizace a zápisové kontroly zachované.
  [W8.4](REFACTORING_W84_2026-10-30.md). Předchozí
  [W8.2/W8.3](verification/refactoring-w82-release-20261030/RESULTS.md) také nasazené.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w84-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W8.5 sportovní kontrakty a W9–W15 podle
  [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W8.4 klubový kalendář nasazen

PR #241, release `46ffede1c368d33c25c524f967be02f2040cb1a9`,
[deploy 41063201796](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41063201796) SUCCESS.
1842 testů / 36744 assertions; HTTP 26/26,
konfigurace, VS a ledger shodné, UAT false.
[Protokol](verification/refactoring-w84-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w82", "part": 0, "sha256": "7a8d35ee1fe1a0295053ff7c1de980a34d3aace0c50aef99524503ad006aba7e"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `50c542b057944c740e9424ad12f56d28e8183e98`,
  [PR #238](https://github.com/KovoPraha/evidenceTreninku/pull/238) a
  [PR #240](https://github.com/KovoPraha/evidenceTreninku/pull/240),
  [deploy 41060582108](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41060582108), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w82-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41059610473](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41059610473), [Push on main 41059610417](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41059610417), [PHP quality 41059610479](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41059610479), [Testy 41059610469](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41059610469).
  1839 testů / 36699 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W8.2 historické filtry 1875 → 5 SQL, kopírovací náhled 3 → 1;
  W8.3 rodinný kalendář 4199 → 39 SQL, členství jen autorizovaných osob.
  Přesně shodná data, nižší paměť; bez změny writerů a autorizace.
  [W8.2](REFACTORING_W82_2026-10-30.md), [W8.3](REFACTORING_W83_2026-10-30.md).
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w82-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W8.4 klubový kalendář, W8.5 sportovní kontrakty,
  potom W9–W15 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W8.2 / W8.3 plánovač a rodinný kalendář nasazeny

PR #238/#240, release `50c542b057944c740e9424ad12f56d28e8183e98`,
[deploy 41060582108](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41060582108) SUCCESS.
1839 testů / 36699 assertions, HTTP před/po 26/26.
Konfigurace, VS a ledger shodné; UAT false.
[Protokol](verification/refactoring-w82-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w81", "part": 0, "sha256": "36f9b766daad046387dff2290e12aa70d102ad3be7bbdcf21f50e08549d34d12"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `df09eab94ccc6545e57b71a41bc24aa0011850c0`,
  [PR #237](https://github.com/KovoPraha/evidenceTreninku/pull/237),
  [deploy 41055183388](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41055183388), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w81-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41054548544](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41054548544), [PHP quality 41054548565](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41054548565), [Testy 41054548557](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41054548557), [Push on main 41054548082](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41054548082).
  1831 testů / 36291 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.6 / W8.1 načítá historické členství a hierarchii časové osy
  jednou za volání. Roční profil 4176 → 16 SQL, členské dotazy 2082 → 2.
  Přesně shodná data, nižší paměť; bez změny writerů a autorizace.
  [Plán a měření](REFACTORING_W76_W81_2026-10-30.md); nejde o měření produkční latence.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w81-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W8.2 — historické filtry a kopírovací náhled,
  potom W8–W15 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W7.6 / W8.1 časová osa nasazena

PR #237: historická časová osa, roční profil 4176 → 16 SQL.
Release `df09eab94ccc6545e57b71a41bc24aa0011850c0`, [deploy 41055183388](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41055183388) SUCCESS.
1831 testů / 36291 assertions; HTTP před/po 26/26,
konfigurace, VS a ledger shodné, UAT false.
[Protokol](verification/refactoring-w81-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w75", "part": 0, "sha256": "8382f9523a4a0356ee9dcde48a3f021c567a721fe83f4a059fdb0a8e3173f1bd"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `c6a260acef86218bb3e429c912d12746f712b75f`,
  [PR #235](https://github.com/KovoPraha/evidenceTreninku/pull/235),
  [deploy 41051708252](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051708252), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w75-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41051145037](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051145037), [Push on main 41051145192](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051145192), [PHP quality 41051145270](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051145270), [Testy 41051145060](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051145060).
  1825 testů / 36217 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.5 načítá stránku registráře v SQL a zachovává celé statistiky.
  Pro 10 000 osob stránka 50: 10 003 → 53 řádků; CI stránka 100 paměť
  36,8 MB → 0,43 MB, shodné výsledky 50 scénářů. Bez změny writerů.
  [Plán a měření](REFACTORING_W74_2026-10-30.md); nejde o měření produkční latence.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w75-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W7.6 / W8.1 — zbývající R03/R04 a časová osa,
  potom W8–W15 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W7.5 stránkování registráře nasazeno

PR #235: stránkování registráře v SQL, 10 003 → 53 načtených řádků.
Release `c6a260acef86218bb3e429c912d12746f712b75f`, [deploy 41051708252](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41051708252) SUCCESS.
1825 testů / 36217 assertions; HTTP před/po 26/26,
konfigurace, VS a ledger shodné, UAT false.
[Protokol](verification/refactoring-w75-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w74", "part": 0, "sha256": "1a6e25ba08a7759f732e80c22f398d74a9198bcefad8f8a2d659840921d59559"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí přehled nahradit.

- **Poslední doložené nasazení:** `a3fae123cf6dcb2a4ce5ffe37ddd892874e436fe`,
  [PR #233](https://github.com/KovoPraha/evidenceTreninku/pull/233),
  [deploy 41047950067](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047950067), SUCCESS.
  Živé SHA/run ID ověřeny novou read-only kontrolou.
  [Protokol](verification/refactoring-w74-release-20261030/RESULTS.md): HTTP před/po 26/26,
  schéma current / pending [], VS zachovány, záloha 336 tabulek / 2 triggery.
- **CI přesného main:** [Current documentation 41047505501](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047505501), [PHP quality 41047505574](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047505574), [Push on main 41047505219](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047505219), [Testy 41047505559](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047505559).
  1824 testů / 36200 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.4 načítá členská pole v dávkách uvnitř jednoho čerstvě
  autorizovaného volání. Celý GET 20 osob 752 → 619 SQL, členství 160 → 27.
  Data, HTML, ostatní SQL i řádky zachovány. Bez cache osob a změny writerů.
  [Plán a měření](REFACTORING_W74_2026-10-30.md); nejde o měření produkční latence.
- **Provoz:** Evidence/KIS, katalog, rodinné/sportovní účty a klubové agendy,
  finanční/účetní/skladová implementace a bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta nedefinovaná, KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Porovnání](verification/refactoring-w74-release-20261030/release-comparison.json).
- **Otevřené provozní body:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, ověřené vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  UAT false; importy, brány ani další integrace nebyly aktivovány.
- **Další práce:** autonomně W7.5 — stránkování registráře a R03/R04,
  potom W8–W15 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Vlastník autorizoval pokračování včetně sloučení/nasazení po úspěšném ověření.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W7.4 dávkové členství nasazeno

PR #233: čerstvé autorizované dávky členství, celý přehled 752 → 619 SQL.
Release `a3fae123cf6dcb2a4ce5ffe37ddd892874e436fe`, [deploy 41047950067](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41047950067) SUCCESS.
1824 testů / 36200 assertions; HTTP před/po 26/26,
konfigurace, VS a ledger shodné, UAT false.
[Protokol](verification/refactoring-w74-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-30-w73", "part": 0, "sha256": "4d33a1c833ea84af0cd9fa1b466228ee69650cbed0fff10ecbe61e19c2024eda"} -->
# Aktuální stav projektu

Aktualizováno 30. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `4628845c9e0a7b61e2f2e24b4a6362c27fa70e55`,
  [PR #231](https://github.com/KovoPraha/evidenceTreninku/pull/231),
  [deploy 41029345885](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41029345885), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-w73-release-20261030/RESULTS.md):
  před/po 26/26 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [Current documentation 41028951282](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41028951282), [Push on main 41028951254](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41028951254), [PHP quality 41028951333](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41028951333), [Testy 41028951249](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41028951249).
  1821 testů / 36135 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.3 sdílí metadata jen během GET rodinného přehledu. U 20 osob
  celá stránka 2244 → 752 SQL, metadata 1590 → 98; shodná data/HTML.
  Čerstvá autorizace zachována, bez změny W7.1b writerů; POST bez cache.
  [Plán a měření](REFACTORING_W73_2026-10-30.md). Časové závěry mají meze profilu.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 30. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-w73-release-20261030/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** W7.4 — opakované čtení členských polí v R02,
  následně R03–R04 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 30. 10. 2026 — W7.3 metadata rodinného přehledu nasazena

PR #231: scoped metadata během GET, SQL 2244 → 752; aktuální autorizace zachována.
Release `4628845c9e0a7b61e2f2e24b4a6362c27fa70e55`, [deploy 41029345885](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41029345885) SUCCESS.
1821 testů / 36135 assertions; před i po 26/26 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-w73-release-20261030/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-29-w72", "part": 0, "sha256": "8efca1c0441697948edb21a5c505f34027e4f1abce29080c82a627b1d8d3dca1"} -->
# Aktuální stav projektu

Aktualizováno 29. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `7000ec60007015d0ca0044190de7db68f6e25a46`,
  [PR #229](https://github.com/KovoPraha/evidenceTreninku/pull/229),
  [deploy 40951722439](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951722439), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-w72-release-20261029/RESULTS.md):
  před/po 26/26 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [Current documentation 40951317765](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951317765), [Push on main 40951316661](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951316661), [PHP quality 40951317779](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951317779), [Testy 40951317762](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951317762).
  1814 testů / 36118 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.2 cíleně načítá jednotlivé rodinné profily. U 20 osob
  celá stránka 2706 → 2326 SQL, 2953 → 2193 načtených řádků; shodná data/HTML.
  Čerstvá autorizace zachována, bez cache či změny W7.1b writerů.
  [Plán a měření](REFACTORING_W72_2026-10-29.md). Časové závěry mají meze profilu.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 29. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-w72-release-20261029/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** W7.3 — rozpad zbylých nákladů R02 na sekce/metadata,
  následně R03–R04 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 29. 10. 2026 — W7.2 cílené profily rodinného přehledu nasazeny

PR #229: odstraněno opakované načítání celé rodiny pro každý profil, čerstvá autorizace zachována.
Release `7000ec60007015d0ca0044190de7db68f6e25a46`, [deploy 40951722439](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40951722439) SUCCESS.
1814 testů / 36118 assertions; před i po 26/26 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-w72-release-20261029/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-29-w71b", "part": 0, "sha256": "da7ccc53839b9e357c6e9c816c4553128fec29f939c368819e10d0acdb8df3c3"} -->
# Aktuální stav projektu

Aktualizováno 29. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `66521929f7e9ce55f7a03d669cb7821f49382f6c`,
  [PR #227](https://github.com/KovoPraha/evidenceTreninku/pull/227),
  [deploy 40939479761](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939479761), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-w71b-release-20261029/RESULTS.md):
  před/po 26/26 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [Current documentation 40939142743](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939142743), [Push on main 40939144235](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939144235), [PHP quality 40939142856](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939142856), [Testy 40939142879](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939142879).
  1808 testů / 36095 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.1b zastaví RSVP, rezervaci i storno náhrady po revokaci
  oprávnění během čekání na zámek. Aktuální zamykající kontrola před zápisem;
  32/32 souběhových scénářů na MariaDB 10.3/11.4 PASS.
  [Plán a hranice](REFACTORING_W71B_2026-10-29.md). Schéma a čtecí helpery beze změny.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 29. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-w71b-release-20261029/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** W7.2 — úplný profil R02 (rodinný přehled), následně R03–R04
  podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 29. 10. 2026 — W7.1b autorizace souběžných zápisů nasazena

PR #227: aktuální zamykající kontrola oprávnění po doménových zámcích RSVP/náhrad.
Release `66521929f7e9ce55f7a03d669cb7821f49382f6c`, [deploy 40939479761](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40939479761) SUCCESS.
1808 testů / 36095 assertions; před i po 26/26 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-w71b-release-20261029/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-29-w71a", "part": 0, "sha256": "c52656650397c5f75948a0d51e33233150bafa016a247975e3bfdee0c097844a"} -->
# Aktuální stav projektu

Aktualizováno 29. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `81544542bb40cb96e7141791ea22e4b382531d5e`,
  [PR #225](https://github.com/KovoPraha/evidenceTreninku/pull/225),
  [deploy 40930536923](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930536923), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-w71-release-20261029/RESULTS.md):
  před/po 26/26 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [PHP quality 40930090645](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930090645), [Current documentation 40930090635](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930090635), [Testy 40930090693](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930090693), [Push on main 40930089391](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930089391).
  1804 testů / 36058 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W7.1a ověřuje rodinný přístup cíleně: u 20 osob 24 → 4 SQL,
  nejvýše jeden datový řádek. Stejná autorizační pravidla, bez cache oprávnění
  a změny transakcí nebo schématu. [Plán](REFACTORING_W71_2026-10-29.md).
  K0/W6.1 přidal mapu 16 cest, charakterizaci a měřicí nástroje.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 29. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-w71-release-20261029/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** W7.1b — race test revokace u RSVP/náhrad a případná oprava;
  dále úplné profily R02–R04 podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 29. 10. 2026 — W7.1a cílený rodinný přístup nasazen

PR #225: cílené ověření rodinného přístupu, charakterizace a migrovaný profil.
Release `81544542bb40cb96e7141791ea22e4b382531d5e`, [deploy 40930536923](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40930536923) SUCCESS.
1804 testů / 36058 assertions; před i po 26/26 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-w71-release-20261029/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-29-w63", "part": 0, "sha256": "7e9b54bf28a5f8f6e691dbf73e06a372e1b8e59ddea09a1c1782a0b7b9395987"} -->
# Aktuální stav projektu

Aktualizováno 29. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `3a168a68050be1d44648086bdb190df7c556617e`,
  [PR #223](https://github.com/KovoPraha/evidenceTreninku/pull/223),
  [deploy 40914561899](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914561899), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-w63-release-20261029/RESULTS.md):
  před/po 22/22 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [Current documentation 40914037135](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914037135), [Push on main 40914036628](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914036628), [PHP quality 40914037212](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914037212), [Testy 40914037413](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914037413).
  1799 testů / 35956 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W6.3 zpracovává rezervované položky postupně; přírůstek špičky
  paměti při 10 000 položkách klesl o 66,6 % na migrovaném syntetickém schématu.
  SQL, stavy a zámky shodné; bez migrace nebo nového indexu. [Plán](REFACTORING_W63_2026-10-29.md).
  K0/W6.1 přidal mapu 16 cest, charakterizaci a měřicí nástroje.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 29. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-w63-release-20261029/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** K0.2/W7 — profil osob, rodin a oprávnění;
  další agendy průběžně podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 29. 10. 2026 — W6.3 paměť kapacity sloučena a nasazena

PR #223: postupné zpracování rezervovaných řádků a profil migrovaného schématu.
Release `3a168a68050be1d44648086bdb190df7c556617e`, [deploy 40914561899](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40914561899) SUCCESS.
1799 testů / 35956 assertions; před i po 22/22 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-w63-release-20261029/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-29-wave6", "part": 0, "sha256": "2a75a20fdee220ebbb2bc9103e422a2954bbf4e31543f71f55078deb05a8c819"} -->
# Aktuální stav projektu

Aktualizováno 29. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `330f8bde7a02984e21dc59309a7d8e6fb85bac62`,
  [PR #221](https://github.com/KovoPraha/evidenceTreninku/pull/221),
  [deploy 40877039442](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40877039442), SUCCESS.
  Živé SHA/run ID ověřeny novou čtecí kontrolou.
  [Protokol a důkazy](verification/refactoring-wave6-release-20261029/RESULTS.md):
  před/po 22/22 HTTP PASS, schéma current / pending [], VS zachovány.
  Ověřená záloha 336 tabulek / 2 triggery; obnova v tomto vydání neopakována.
- **CI přesného main:** [PHP quality 40876631658](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40876631658), [Push on main 40876631075](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40876631075), [Testy 40876631205](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40876631205), [Current documentation 40876631269](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40876631269).
  1798 testů / 35952 assertions; MariaDB 10.3/11.4,
  POSIX bez skipů, PHPStan, styl, anonymous sweep a JS PASS.
- **Změna:** W6.2 odděluje čistý výpočet kapacity od databázového čtení.
  Shodné výsledky, SQL, parametry a řádky; zámky a checkout zachovány.
  Bez migrace, indexu nebo deklarovaného zrychlení. [Plán](REFACTORING_WAVE6_2026-10-29.md).
  K0/W6.1 přidal mapu 16 cest, charakterizaci a měřicí nástroje.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 29. 10.:** Fio import/auto-confirm, SumUp, Stripe a Velocota
  vypnuté; Packeta flag nedefinovaný. KIS canonical writes false.
  Konfigurace, flags, ledger 141 a stav příloh před/po shodné.
  [Čtecí porovnání](verification/refactoring-wave6-release-20261029/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, účetní D12–D14,
  skutečná inventura/ocenění, ověřené rodinné vazby a trenérské rozsahy,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání autorizované; UAT false, importy/integrace neaktivovány.
- **Další krok:** W6.3 profil migrovaného schématu před dávkovou optimalizací;
  K0.2 dalších agend průběžně podle [komplexního plánu](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md).
  Lidské/účetní převzetí a ověřená provozní data zůstávají samostatné.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 29. 10. 2026 — K0/W6.1 sloučeno a W6.2 nasazeno

PR #219 plán, #220 charakterizace a měření, #221 čistý výpočet kapacity.
Release `330f8bde7a02984e21dc59309a7d8e6fb85bac62`, [deploy 40877039442](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40877039442) SUCCESS.
1798 testů / 35952 assertions; před i po 22/22 HTTP PASS.
Konfigurace, flags a ledger shodné, VS zachovány, UAT false.
[Protokol](verification/refactoring-wave6-release-20261029/RESULTS.md). Předchozí stav celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-28-wave5", "part": 0, "sha256": "8f4b02c32f684249e5cccc1d00e4d33af4f7dbbbe72a6311629af2fc49e998b9"} -->
# Aktuální stav projektu

Aktualizováno 28. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `a14d1026800822a09ee713a9e6924651be052913`,
  [PR #217](https://github.com/KovoPraha/evidenceTreninku/pull/217),
  [deploy 40777286733](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40777286733),
  28. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/refactoring-wave5-release-20261028/RESULTS.md):
  před i po nasazení 22/22 anonymních HTTP kontrol PASS, schéma current / pending [], VS zachovány.
  Záloha 336 tabulek / 2 triggery vytvořena a ověřena; obnova v tomto vydání neopakována.
- **CI nasazeného main:**
  [Testy 40776670809](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40776670809),
  [PHP quality 40776670614](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40776670614),
  [CodeQL 40776671215](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40776671215)
  a [dokumentace 40776670646](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40776670646), PASS.
  1 782 testů / 35 866 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Změna:** pátá vlna dávkově načítá nabídky a vazby fyzických týmů.
  Pro 50 programů SQL 218 → 120, nabídky 50 → 1, vazby týmů 50 → 1; výstupy shodné.
  Bez nové migrace, změny kapacity, členských cen či checkoutu. [Plán a důkazy](REFACTORING_WAVE5_2026-10-28.md).
  Produkční medián katalogu 0,683 → 0,270 s; tři vzorky před/po,
  orientační měření HTTP včetně sítě, nikoli zátěžový test.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 28. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. KIS canonical writes false.
  [Živá verze a čtecí kontrola](verification/refactoring-wave5-release-20261028/release-comparison.json).
  Konfigurace, flags a ledger 141 záznamů shodné v čerstvé kontrole před/po vydání.
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání má souhlas vlastníka; UAT flag zůstává false.
  Historické přejímky se na toto vydání automaticky nepřenášejí.
- **Další krok:** dokončit lidské/účetní převzetí a doplnit ověřená provozní data;
  další výkonový kandidát je zbývající kanonické čtení obsazenosti a rezervací.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 28. 10. 2026 — pátá vlna refaktoringu sloučena a nasazena

PR #217 → `a14d1026800822a09ee713a9e6924651be052913`, [deploy 40777286733](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40777286733) SUCCESS.
1 782 testů / 35 866 assertions, před i po 22/22 HTTP PASS. SQL pro 50 programů 218 → 120.
Konfigurace, vypnuté integrace a ledger shodné, VS zachovány.
[Protokol a limity](verification/refactoring-wave5-release-20261028/RESULTS.md).
Bez importu kroužků a bez plného UAT. Předchozí přehled zachován celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-28-wave4", "part": 0, "sha256": "67f2e38d1dc13dba099624e988b5e32f6a7bea9c6baf00db06db4ac5164cba2d"} -->
# Aktuální stav projektu

Aktualizováno 28. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `e40df7d3c532ed933541013f833b8f64e5951c47`,
  [PR #215](https://github.com/KovoPraha/evidenceTreninku/pull/215),
  [deploy 40771509403](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771509403),
  28. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/refactoring-wave4-release-20261028/RESULTS.md):
  před i po nasazení 22/22 anonymních HTTP kontrol PASS, schéma current / pending [], VS zachovány.
  Záloha 336 tabulek / 2 triggery vytvořena a ověřena; obnova v tomto vydání neopakována.
- **CI nasazeného main:**
  [Testy 40771201596](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771201596),
  [PHP quality 40771201654](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771201654),
  [CodeQL 40771202202](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771202202)
  a [dokumentace 40771201612](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771201612), PASS.
  1 776 testů / 35 830 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Změna:** čtvrtá vlna dávkově načítá zveřejněné podmínky programů.
  Pro 50 programů SQL 416 → 218, podmínky 200 → 2; výstupy shodné.
  Bez nové migrace, změny kapacity, členských cen či checkoutu. [Plán a důkazy](REFACTORING_WAVE4_2026-10-28.md).
  Produkční medián katalogu 0,949 → 0,571 s; tři vzorky před/po,
  orientační měření HTTP včetně sítě, nikoli zátěžový test.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 28. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. KIS canonical writes false.
  [Živá verze a čtecí kontrola](verification/refactoring-wave4-release-20261028/release-comparison.json).
  Konfigurace, flags a ledger 141 záznamů shodné v čerstvé kontrole před/po vydání.
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání má souhlas vlastníka; UAT flag zůstává false.
  Historické přejímky se na toto vydání automaticky nepřenášejí.
- **Další krok:** dokončit lidské/účetní převzetí a doplnit ověřená provozní data;
  další výkonový kandidát je zbývající kanonické čtení nabídky a kapacity programů.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 28. 10. 2026 — čtvrtá vlna refaktoringu sloučena a nasazena

PR #215 → `e40df7d3c532ed933541013f833b8f64e5951c47`, [deploy 40771509403](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40771509403) SUCCESS.
1 776 testů / 35 830 assertions, před i po 22/22 HTTP PASS. SQL pro 50 programů 416 → 218.
Konfigurace, vypnuté integrace a ledger shodné, VS zachovány.
[Protokol a limity](verification/refactoring-wave4-release-20261028/RESULTS.md).
Bez importu kroužků a bez plného UAT. Předchozí přehled zachován celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-28-wave3", "part": 0, "sha256": "901664147fdcaade3219a80b15fca1948cd7a05339aff9b56b0670d61efba7f2"} -->
# Aktuální stav projektu

Aktualizováno 28. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `09510ac6e44cfd01f571b91f5e52bc2d9d6eb9df`,
  [PR #213](https://github.com/KovoPraha/evidenceTreninku/pull/213),
  [deploy 40761965370](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761965370),
  28. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/refactoring-wave3-release-20261028/RESULTS.md):
  před i po nasazení 22/22 anonymních HTTP kontrol PASS, schéma current / pending [], VS zachovány.
  Záloha 336 tabulek / 2 triggery vytvořena a ověřena; obnova v tomto vydání neopakována.
- **CI nasazeného main:**
  [Testy 40761603743](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761603743),
  [PHP quality 40761603769](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761603769),
  [CodeQL 40761603485](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761603485)
  a [dokumentace 40761603643](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761603643), PASS.
  1 769 testů / 35 789 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Změna:** třetí vlna používá již načtené identity, kategorie a nabídky pro
  karty programů v katalogu. Pro 50 programů SQL 1 366 → 416, metadata 711 → 11.
  Bez nové migrace, změny členských cen či checkoutu. [Plán a důkazy](REFACTORING_WAVE3_2026-10-28.md).
  Produkční medián katalogu 2,92 → 0,32 s; tři vzorky před/po,
  orientační měření HTTP včetně sítě, nikoli zátěžový test.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 28. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. KIS canonical writes false.
  [Živá verze a čtecí kontrola](verification/refactoring-wave3-release-20261028/release-comparison.json).
  Konfigurace, flags a ledger 141 záznamů shodné v čerstvé kontrole před/po vydání.
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání má souhlas vlastníka; UAT flag zůstává false.
  Historické přejímky se na toto vydání automaticky nepřenášejí.
- **Další krok:** dokončit lidské/účetní převzetí a doplnit ověřená provozní data;
  další výkonový kandidát je zbývající kanonické čtení kapacity a podmínek programů.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 28. 10. 2026 — třetí vlna refaktoringu sloučena a nasazena

PR #213 → `09510ac6e44cfd01f571b91f5e52bc2d9d6eb9df`, [deploy 40761965370](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40761965370) SUCCESS.
1 769 testů / 35 789 assertions, před i po vydání 22/22 HTTP PASS.
Konfigurace, vypnuté integrace a ledger shodné, dosavadní VS zachovány.
Katalog medián 2,92 → 0,32 s (tři pozorování každé cesty).
[Protokol a limity](verification/refactoring-wave3-release-20261028/RESULTS.md).
Bez importu kroužků a bez plného UAT. Předchozí přehled zachován celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-28-wave2", "part": 0, "sha256": "3180f960ddf727eb576995e7072dc0b3bb8be7fb2b672b90705e58fd1dfa6764"} -->
# Aktuální stav projektu

Aktualizováno 28. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `331bd97474b676bf4e22f529508a9db434dc64c6`,
  [PR #211](https://github.com/KovoPraha/evidenceTreninku/pull/211),
  [deploy 40752209335](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40752209335),
  28. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/refactoring-wave2-release-20261028/RESULTS.md):
  před i po nasazení 22/22 anonymních HTTP kontrol PASS, schéma current / pending [], VS zachovány.
  Záloha 336 tabulek / 2 triggery vytvořena a ověřena; obnova v tomto vydání neopakována.
- **CI nasazeného main:**
  [Testy 40751905929](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40751905929),
  [PHP quality 40751906121](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40751906121),
  [CodeQL 40751905422](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40751905422)
  a [dokumentace 40751906128](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40751906128), PASS.
  1 764 testů / 35 753 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Změna:** druhá vlna sdílí metadata, nabídky a prodejnost programů uvnitř
  jediné čtecí operace e-shopu; checkout ověřuje čerstvý stav pod zámkem.
  Žádná nová migrace ani změna členských cen. [Plán a backlog](REFACTORING_WAVE2_2026-10-28.md).
  Produkční medián katalogu 7,95 → 3,32 s, tří detailů 5,2–5,9 → 0,67–1,03 s;
  tři vzorky na cestu před/po, orientační měření HTTP včetně sítě, nikoli zátěžový test.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 28. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. KIS canonical writes false.
  [Živá verze a čtecí kontrola](verification/refactoring-wave2-release-20261028/release-comparison.json).
  Konfigurace, flags a ledger 141 záznamů shodné v čerstvé kontrole před/po vydání.
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání má souhlas vlastníka; UAT flag zůstává false.
  Historické přejímky se na toto vydání automaticky nepřenášejí.
- **Další krok:** dokončit lidské/účetní převzetí a doplnit ověřená provozní data;
  další výkonový kandidát je dávkové čtení prezentačních informací programů v katalogu.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 28. 10. 2026 — druhá vlna refaktoringu sloučena a nasazena

PR #211 byl sloučen jako `331bd97474b676bf4e22f529508a9db434dc64c6`.
[Deploy 40752209335](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40752209335)
skončil SUCCESS; 1 764 testů / 35 753 assertions, před i po nasazení 22/22 HTTP PASS.
Čtecí kontroly bezprostředně před a po vydání potvrdily nové živé SHA/run ID,
shodnou konfiguraci, integrační flags a migrační ledger. Medián katalogu
7,95 → 3,32 s, tří detailů 5,2–5,9 → 0,67–1,03 s (jen tři vzorky na cestu).
[Protokol, důkazy a limity](verification/refactoring-wave2-release-20261028/RESULTS.md).
Bez importu kroužků a bez plného UAT. Předchozí přehled je zachován celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-28-wave1", "part": 0, "sha256": "a4b5b2db031729ed2d4c7a65669bcbeafec6305dacb5a085bb99fa396eeba36d"} -->
# Aktuální stav projektu

Aktualizováno 28. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `20ab863701bfb1b90e3a7f5a7c1357cceda3c30b`,
  [PR #209](https://github.com/KovoPraha/evidenceTreninku/pull/209),
  [deploy 40701923049](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701923049),
  28. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/refactoring-release-20261028/RESULTS.md):
  14/14 anonymních HTTP kontrol PASS, schéma current / pending [], dosavadní VS zachovány.
  Záloha 336 tabulek / 2 triggery vytvořena a ověřena; obnova v tomto vydání neopakována.
- **CI nasazeného main:**
  [Testy 40701687558](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701687558),
  [PHP quality 40701687766](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701687766),
  [CodeQL 40701687067](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701687067)
  a [dokumentace 40701688066](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701688066), PASS.
  1 757 testů / 35 705 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Změna:** cílené čtení detailu a lehká navigace e-shopu, sdílená strukturální
  kontrola prodejnosti, PhpSpreadsheet 5.10.0. Žádná nová migrace ani doménový stav.
  [Plán, měření a navazující backlog](REFACTORING_WAVE1_2026-10-28.md).
  Produkční katalog/detail v jednom HTTP průchodu 6,8–15,6 s; výkon celé stránky
  vyžaduje další měření, syntetické SQL zlepšení není produkční benchmark.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
- **Flags ověřené 28. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. KIS canonical writes false.
  [Živá verze a čtecí kontrola](verification/refactoring-release-20261028/release-comparison.json).
  Konfigurace a integrační flags shodné s doloženým stavem z 26. 10.; ledger 141 záznamů.
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické vydání má výslovný souhlas vlastníka; UAT flag zůstává false.
  Historické přejímky se na toto vydání automaticky nepřenášejí.
- **Další krok:** dokončit lidské/účetní převzetí, doplnit ověřená provozní data
  a samostatně změřit zbývající náklady programových nabídek a členských cen.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 28. 10. 2026 — první vlna refaktoringu sloučena a nasazena

Po výslovném pokynu vlastníka „Takze sloučit a nasadit“ byl sloučen PR #209
jako `20ab863701bfb1b90e3a7f5a7c1357cceda3c30b` a nasazen na kis.kovopraha.cz.
[Deploy 40701923049](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40701923049),
SUCCESS. 1 757 testů / 35 705 assertions; následně 14/14 HTTP kontrol PASS
a čtecí ověření živého SHA, run ID, konfigurace a vypnutých integrací.
[Protokol vydání a limity](verification/refactoring-release-20261028/RESULTS.md).
Bez importu kroužků a bez plného UAT. Předchozí přehled je zachován celý:

<!-- archive {"source": "docs/CURRENT_STATE.md@2026-10-26", "part": 0, "sha256": "85a5bb0c913394c073de21f935d8eb74fc9f62fbea227fe0643fb80a48832c8e"} -->
# Aktuální stav projektu

Aktualizováno 26. 10. 2026 (Europe/Prague); další vydání musí tento přehled nahradit.

- **Poslední doložené nasazení:** `fc0d3779306e70362e013f088f30974725bbf8ff`,
  [deploy 40330758548](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40330758548),
  26. 10. 2026, SUCCESS; živé SHA a run ID ověřeny následnou čtecí kontrolou.
  [Protokol vydání a důkazy](verification/dozor-release-20261026/RESULTS.md):
  24 HTTP, 16 databázových, 14 účetních a 20 skladových kontrol PASS;
  záloha obnovena pouze v izolaci, 336 tabulek / 2 triggery.
- **CI nasazeného main:**
  [Testy 40330507391](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40330507391),
  [PHP quality 40330507279](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40330507279)
  a [CodeQL 40330508180](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40330508180), PASS.
  1 748 testů / 35 593 assertions; MariaDB 10.3/11.4, PHPStan a sweep PASS.
- **Historická produkční přejímka:** `a23e393f64eeffafd75df834e6e5ba8c78213b72`,
  [deploy 40198413027](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40198413027),
  25. 10. 2026. [Důkazy a jejich hranice](verification/release-acceptance-20261025/RESULTS.md)
  se automaticky nepřenášejí na další vydání.
- **Zapnuté:** společná Evidence/KIS, veřejný katalog, rodinné a sportovní účty,
  klubová, finanční, účetní a skladová implementace; bankovní/ruční platební postup.
  Technické ověření samo nepotvrzuje připravenost obsluhy ani dodání provozních dat.
- **Flags ověřené 26. 10. / bez nové aktivace:** Fio import a automatické potvrzování,
  SumUp, Stripe a Velocota vypnuté; Packeta flag není definovaný. Další transporty,
  periodické rozesílky a skutečný cutover vyžadují vlastní schválení.
  [Konfigurace, flags a ledger beze změny](verification/dozor-release-20261026/release-comparison.json).
- **Blokery ostrého převzetí:** lidská přejímka a pilot, převzetí účetní D12–D14,
  skutečná inventura a ocenění, ověřené rodinné vazby a rozsahy trenérů,
  dohody/částky příspěvků a dvě chybějící přílohy účtenek.
  [Rozhodnutí D01–D20](CLUB_COMPLETION_DECISIONS.md),
  [pilot](CLUB_PILOT_D12_D14.md), [aktuální hranice ověření](verification/dozor-release-20261026/RESULTS.md#hranice-ověření).
  Technické vydání má výslovný souhlas vlastníka; UAT flag zůstává false.
- **Další krok:** dokončit lidské/účetní převzetí a doplnit ověřená provozní data.
  Před každým vydáním ověřit společný stav schválených změn, CI a konkrétní souhlas
  vlastníka; po vydání aktualizovat tento přehled včetně SHA a důkazů.
- **PR dozoru dokončeny:** #196 → #199 → #197 → #198 → #200 jsou sloučené a nasazené;
  [opravy F1–F3 a negativní zkoušky](DOZOR_F1_F3_2026-10-26.md).
  Protokol dokládá vlastní technické ověření, nikoli novou nezávislou přejímku dozoru.

[Postup převzetí stanice](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)

<!-- /archive -->

## 26. 10. 2026 — opravy dozoru F1–F3 sloučeny a nasazeny

Po výslovném souhlasu vlastníka byly postupně sloučeny PR #196, #199, #197,
#198 a #200. Nasazen `fc0d3779306e70362e013f088f30974725bbf8ff`,
[deploy 40330758548](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40330758548), SUCCESS.
Předchozí živé vydání bylo `d12e7c792ce796260f3fc5d07b25a395c310fcca`
([deploy 40317875183](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40317875183)).
Finální obsah main je totožný s prověřeným společným headem `65a61b5b`.
Linux 1 748 testů / 35 593 assertions, MariaDB 10.3/11.4, PHPStan, sweep,
CodeQL a dokumentace PASS. Produkce: 24 HTTP, 16 databázových, 14 účetních
a 20 skladových kontrol PASS, 8 runtime hashů shodných; záloha obnovena
v izolaci (336 tabulek / 2 triggery). Konfigurace, integrační flags,
dosavadní VS a 141 záznamů ledgeru beze změny. Žádný import nebo aktivace;
UAT false, dvě historicky chybějící přílohy nadále otevřené.
[Protokol a hranice ověření](verification/dozor-release-20261026/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 0, "sha256": "fb3e50b08bb8825e6fbb0a4e756a147782dcb4aebb5b00874dc41d1c9b772996"} -->
# Aktuální stav projektu


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 1, "sha256": "5c95262037a15907203a7babec271bc6d28cb7f17e5f770644aed65938c9379f"} -->
**25. 10. 2026 — dokončené opravy sloučené, nasazené a automatizovaně ověřené.**
Produkce: `a23e393f64eeffafd75df834e6e5ba8c78213b72` (PR #194,
[deploy 40198413027](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40198413027), SUCCESS).
[Souhrnný protokol a otevřené provozní body](verification/release-acceptance-20261025/RESULTS.md).
Linux: 1 718 testů / 34 748 assertions; MariaDB 10.3/11.4 a CodeQL PASS.
Izolovaně: 26 HTTP sad / 805 kontrol, 6 sad souběhů / 78 kontrol a 17 migračních
kontrol PASS. Produkce pouze čtením: 16 databázových + 14 účetních + 20 skladových
kontrol PASS; záloha obnovena v izolaci (330 tabulek, 2 triggery).
Živý trenérský přehled už odkazuje na nejstarší nezapsanou lekci z 30. 5. 2026.
Konfigurace, dosavadní VS a 139 migračních záznamů zachovány; nové integrace,
importy ani automatické schvalování vazeb nebyly zapnuté. Bez testovacích
obchodních zápisů v produkci. D15 je splněno pro toto vydání kódu.
Technická přejímka nenahrazuje lidské převzetí ani doplnění provozních dat:
36 trenérů bez aktuálního rozsahového oprávnění, 0 schválených rodinných vazeb
(poslední čtecí UI kontrola), 799 zveřejněných variant bez počátečního řízeného
skladu, příspěvkový plán bez dohod/rozhodnutí částek a 2 již dříve chybějící
přílohy účtenek. Přesné hranice a kroky uvádí protokol; nic se nedoplňuje odhadem.
Původní checkout `C:\xampp\htdocs\evidencePavel` zůstává starou větví s WIP
`kis_rosters_admin.php`; není zdrojem release. Aktuální důkazy jsou v main a
checkoutu `C:\xampp\htdocs\evidencePavel-browser-acceptance-20261025`.
Následující datované zápisy jsou historie, nikoli aktuální stav nasazení.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 2, "sha256": "30741ce8d60ae2f603436d4b5c3afc15c90d3ab9a149d7abb8eb65380dd0820a"} -->
**25. 10. 2026 — integrační vydání sloučeno a nasazeno.**
Produkce běží na `115a617d3660bc9e3cba48891737b56fc6ab068f` (PR #191 + #192,
deploy `40189517120`). Uživatel výslovně povolil tento merge a deploy včetně
nutných migrací. Nové integrace nebyly zapnuté, skutečná data nebyla importovaná
a nevznikaly testovací obchodní záznamy na produkci. D15 je splněno pro toto
vydání; souhlas účetní, podklady pilotu a další aktivace zůstávají samostatné.
[Protokol nasazení a čtecí kontroly](verification/production-integration-20261025/RESULTS.md)
a [ověřená příprava návratu](verification/production-integration-20261025/ROLLBACK.md).
Následující datované zápisy popisují historický stav před tímto nasazením.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 3, "sha256": "65e74377fdf9ef1c53b84c4f2bb23fe6bfbf05d3592251575618a655c2a1ddeb"} -->
**25. 10. 2026 — společná integrační větev ověřena, NENASAZENO.**
Větev `codex/integration-20261025` v samostatném checkoutu
`C:\xampp\htdocs\evidencePavel-integration-20261025` sjednocuje aktuální
`origin/main` (`6bf57d6f`, bezpečnostní PR #190) a dokončené klubové balíky
z `420e78a0`. Ověřený technický commit `075d92ac` prošel Linuxem
(1 717 testů / 34 744 assertions), MariaDB 10.3/11.4, 26 místními HTTP sadami,
souběhy, migracemi a obnovou. [Výsledky, rozsah a výjimky](verification/integration-20261025/RESULTS.md).
Inventura 249 výchozích odkazů neodhalila další chybějící dokončenou implementaci.
Žádný merge do main, nasazení, aktivace služeb ani převod skutečných dat neproběhl.
Následující datované záznamy jsou historické; jejich údaje o otevřeném PR #190,
produkčním SHA a počtech testů nejsou stavem dnešní integrační větve.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 0, "sha256": "c25549fb35378366c46b9e40ef411e93208f4c3b0350b80872334694df17602e"} -->
# Aktuální předání vývoje na další stanici


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 1, "sha256": "5c95262037a15907203a7babec271bc6d28cb7f17e5f770644aed65938c9379f"} -->
**25. 10. 2026 — dokončené opravy sloučené, nasazené a automatizovaně ověřené.**
Produkce: `a23e393f64eeffafd75df834e6e5ba8c78213b72` (PR #194,
[deploy 40198413027](https://github.com/KovoPraha/evidenceTreninku/actions/runs/40198413027), SUCCESS).
[Souhrnný protokol a otevřené provozní body](verification/release-acceptance-20261025/RESULTS.md).
Linux: 1 718 testů / 34 748 assertions; MariaDB 10.3/11.4 a CodeQL PASS.
Izolovaně: 26 HTTP sad / 805 kontrol, 6 sad souběhů / 78 kontrol a 17 migračních
kontrol PASS. Produkce pouze čtením: 16 databázových + 14 účetních + 20 skladových
kontrol PASS; záloha obnovena v izolaci (330 tabulek, 2 triggery).
Živý trenérský přehled už odkazuje na nejstarší nezapsanou lekci z 30. 5. 2026.
Konfigurace, dosavadní VS a 139 migračních záznamů zachovány; nové integrace,
importy ani automatické schvalování vazeb nebyly zapnuté. Bez testovacích
obchodních zápisů v produkci. D15 je splněno pro toto vydání kódu.
Technická přejímka nenahrazuje lidské převzetí ani doplnění provozních dat:
36 trenérů bez aktuálního rozsahového oprávnění, 0 schválených rodinných vazeb
(poslední čtecí UI kontrola), 799 zveřejněných variant bez počátečního řízeného
skladu, příspěvkový plán bez dohod/rozhodnutí částek a 2 již dříve chybějící
přílohy účtenek. Přesné hranice a kroky uvádí protokol; nic se nedoplňuje odhadem.
Původní checkout `C:\xampp\htdocs\evidencePavel` zůstává starou větví s WIP
`kis_rosters_admin.php`; není zdrojem release. Aktuální důkazy jsou v main a
checkoutu `C:\xampp\htdocs\evidencePavel-browser-acceptance-20261025`.
Následující datované zápisy jsou historie, nikoli aktuální stav nasazení.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 2, "sha256": "30741ce8d60ae2f603436d4b5c3afc15c90d3ab9a149d7abb8eb65380dd0820a"} -->
**25. 10. 2026 — integrační vydání sloučeno a nasazeno.**
Produkce běží na `115a617d3660bc9e3cba48891737b56fc6ab068f` (PR #191 + #192,
deploy `40189517120`). Uživatel výslovně povolil tento merge a deploy včetně
nutných migrací. Nové integrace nebyly zapnuté, skutečná data nebyla importovaná
a nevznikaly testovací obchodní záznamy na produkci. D15 je splněno pro toto
vydání; souhlas účetní, podklady pilotu a další aktivace zůstávají samostatné.
[Protokol nasazení a čtecí kontroly](verification/production-integration-20261025/RESULTS.md)
a [ověřená příprava návratu](verification/production-integration-20261025/ROLLBACK.md).
Následující datované zápisy popisují historický stav před tímto nasazením.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 3, "sha256": "65e74377fdf9ef1c53b84c4f2bb23fe6bfbf05d3592251575618a655c2a1ddeb"} -->
**25. 10. 2026 — společná integrační větev ověřena, NENASAZENO.**
Větev `codex/integration-20261025` v samostatném checkoutu
`C:\xampp\htdocs\evidencePavel-integration-20261025` sjednocuje aktuální
`origin/main` (`6bf57d6f`, bezpečnostní PR #190) a dokončené klubové balíky
z `420e78a0`. Ověřený technický commit `075d92ac` prošel Linuxem
(1 717 testů / 34 744 assertions), MariaDB 10.3/11.4, 26 místními HTTP sadami,
souběhy, migracemi a obnovou. [Výsledky, rozsah a výjimky](verification/integration-20261025/RESULTS.md).
Inventura 249 výchozích odkazů neodhalila další chybějící dokončenou implementaci.
Žádný merge do main, nasazení, aktivace služeb ani převod skutečných dat neproběhl.
Následující datované záznamy jsou historické; jejich údaje o otevřeném PR #190,
produkčním SHA a počtech testů nejsou stavem dnešní integrační větve.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 4, "sha256": "76749ba6f9d791d243a1e0982824b7a4d78fcfd53b8bc4adc28b026a83b7479f"} -->
**24. 10. 2026 — čtyři bezpečnostní nálezy opraveny, PR #190 / Linux CI PASS, NENASAZENO.**
[Opravy a regresní důkazy](verification/security-fixes-20261024/RESULTS.md).
Větev `codex/security-audit-fixes-20261024`: aktuální práva před akcí na 27 cestách,
textové buňky UCI, bezpečné JSON účastníků a pracovní vlastnictví `list.php`.
38 cílených testů / 2017 assertions PASS, syntaxe 1088 PHP/PHP3 PASS.
Plná Windows sada 1685 / 33580: pouze známý failure POSIX scanneru a 3 skips.
Větev odeslána, [PR #190](https://github.com/KovoPraha/evidenceTreninku/pull/190) otevřen.
Linux CI40130990758: 1685 / 33629 PASS, MariaDB10.3/11.4 a CodeQL PASS.
Bez konfliktů s main; bez migrací, merge, produkčních změn a deploye.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 5, "sha256": "a67de4e0732cde671bac4fe577229e4b4ffb078a446db42df6cba84522b02c8d"} -->
**24. 10. 2026 — balík C „Akce a klubová administrativa“ lokálně implementován, NENASAZEN.**
[Protokol, přejímka a hranice](verification/event-administration-20261024/RESULTS.md).
Větev `codex/event-administration-20261024`, navazuje na B (`f521a10d`).
Přehled akce s účastníky a odkazy na skutečnost, dopravu a vyúčtování;
pojmenované finanční výběry, tabulka položek, soukromá účtenka s návratem do
případu, detaily/historie/salda výdajů a záloh, filtry vypořádání odměn.
79 testů / 2110 assertions; HTTP C 49, výdaje 47, odměny 29, regrese A 32 PASS.
Otevřené D20 (samoobslužné předkládání výdajů), D04/D06 (sazby a metodika),
D05 (schvalovatelé a výjimky); předchozí D17–D19 se tím nepotvrzují.
Bez migrací, změn e-shopu, produkčních zásahů a aktivace transportů.
Další nezávislý krok je balík D; reálné převody a komunikace vyžadují podklady.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 6, "sha256": "900aafd04c942f41271a4f7154df9cfe6f10eee86d76da90a7af18e92527c0f4"} -->
**24. 10. 2026 — balík B „Život osoby a podklady“ lokálně implementován v rozsahu bez otevřených rozhodnutí, NENASAZEN.**
[Protokol a odložený rozsah](verification/person-life-documents-20261024/RESULTS.md).
Větev `codex/person-life-documents-20261024` navazuje na A (`1925f88c`).
Vyřízení osoby s odpovědností a historií, dohledatelná rozhodnutí o členství,
upozornění na neověřené znění papírového podkladu, zdravotní stav skupiny/lekce
k datu a úkoly rodiny. Role, soukromé dokumenty a oddělení členství od závazků zachovány.
155 testů / 2563 assertions; HTTP B 30 + regrese A 32 scénářů PASS v syntetickém B1.
D17 datovaná účinnost členství, D18 zdravotní pravidla a D19 online změny/přílohy
rodiny zůstávají odložené. Bez migrací, změn e-shopu, produkčních zásahů a aktivace zpráv.
Další nezávislý balík C lze realizovat bez schvalování těchto odložených bodů.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 7, "sha256": "2c0bad5d892467fa8059af0a114829ddc0b137b6a6d39fe0b216585ac440ec7c"} -->
**24. 10. 2026 — balík A „Každodenní práce trenéra a registráře“ implementován lokálně, NENASAZEN.**
[Protokol a rozsah](verification/daily-coach-registrar-20261024/RESULTS.md).
Větev `codex/daily-coach-registrar-20261024` v izolovaném B1 checkoutu.
Případy vedoucího sportu; propojení lekce/omluvy/zápisu/uzavření;
pojmenovaný výběr a opravy sportovní účasti; hledání, stav a stránky přehledů;
registrátorský přehled kroků u osoby. Opravené chybějící delegace trenérských tras
pro vedoucího sportu; souběhy a rozsah přístupu zachované.
135 testů / 2433 assertions, nový HTTP průchod 32 scénářů PASS.
Bez produkčních zásahů, migrací a změn e-shopu. Navazují balíky B–D;
společná přejímka včetně e-shopu až E. Živý release zůstává uveden níže.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 8, "sha256": "4d42ac1f96fb9c6734f6ab59b5ef3626468c9654bb654ecde5f5b743080c1679"} -->
**24. 10. 2026 — skladové opravy PR #187 nasazeny, čtecí produkční kontrola dokončena.**
[Protokol a důkazy](verification/stock-production-20261024/RESULTS.md).
Release `065ed2a6fb797e21928d0eb5d1d5b84af0c04d93`, deploy **40085679569 SUCCESS**:
záloha330 tabulek, pending=[], VS zachovány, HTTP200; 8/8 živých otisků souhlasí.
16 základních + 20 skladových + 14 účetních kontrol PASS. Produkce: 8 objednávek,
skladové/účetní tabulky zatím prázdné; **855 katalogových variant zboží bez řízeného
skladového stavu**. Není to počet kusů ani závěr o aktivní nabídce. Skutečné
počátky vyžadují inventuru, nebyly doplněny odhadem. Celý průchod prokázán izolovaně.
Diagnostika PR #188: 1677 testů / 33411 assertions, MariaDB10.3/11.4 a CodeQL PASS.
Bez prohlížeče a bez testovacích doménových zápisů do produkce. Lidská přejímka otevřená.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 9, "sha256": "3ec7c9116ffae242457bd79a6b53e0c7459adf041493f8442d210b7c4e04d15e"} -->
**24. 10. 2026 — přejímka skladů, výdejů a vratek bez prohlížeče; oprava zatím nenasazena.**
[Protokol](verification/stock-followup-20261024/RESULTS.md), PR #187.
Opraveno přehlédnutí úplné vratky z příjmů propojených jen příděly a chybné
blokování výdeje kvůli vratce jiné objednávky ze společného příjmu.
80 cílených testů / 834 assertions; CI 1676 / 33403, MariaDB10.3/11.4 a CodeQL PASS.
Ověřen celý průchod výdej → blokovaná vratka → posouzení → opravný doklad
→ skutečná vratka peněz → skladové PDF v účetním ZIP; kurzy obou dětí zachovány.
Souběhy skladu/výdejů/vratek a konzistentní export PASS. Produkce v tomto kole
nebyla měněna ani čtena, testovací zápisy pouze v izolovaných datech.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 4, "sha256": "7de8371b8b64c2842b502fbd889129b3861645fd1af219fea87a33a2424a330b"} -->
**24. 10. 2026 — opravy SEC-01 až SEC-04 v PR #190, Linux CI PASS, výslovně NENASAZOVAT.**
[Protokol a testy](verification/security-fixes-20261024/RESULTS.md).
Větev `codex/security-audit-fixes-20261024` vychází z `f2626b86`; checkout
`C:\Users\Marek\Documents\Codex\evidencePavel-security-fixes-20261024`.
27 pořadí bootstrap/autorizace, UCI literal text, JSON v HTML, `list.php` sports_lead.
Nových 8 regresí; 38 cílených testů PASS. Plná Windows sada 1685 / 33580:
stejný známý POSIX failure, 3 symlink skips, bez nových selhání. Lint 1088 PASS.
Implementační commit `f7d58d8d` odeslán; [PR #190](https://github.com/KovoPraha/evidenceTreninku/pull/190) je otevřený do main.
Linux CI40130990758: 1685 / 33629 PASS, MariaDB10.3/11.4 a CodeQL PASS.
Původní checkout s rozpracovaným `kis_rosters_admin.php` zachován. Bez migrací,
merge a nasazení; další krok je rozhodnutí o sloučení PR, deploy samostatně.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 5, "sha256": "a67de4e0732cde671bac4fe577229e4b4ffb078a446db42df6cba84522b02c8d"} -->
**24. 10. 2026 — balík C „Akce a klubová administrativa“ lokálně implementován, NENASAZEN.**
[Protokol, přejímka a hranice](verification/event-administration-20261024/RESULTS.md).
Větev `codex/event-administration-20261024`, navazuje na B (`f521a10d`).
Přehled akce s účastníky a odkazy na skutečnost, dopravu a vyúčtování;
pojmenované finanční výběry, tabulka položek, soukromá účtenka s návratem do
případu, detaily/historie/salda výdajů a záloh, filtry vypořádání odměn.
79 testů / 2110 assertions; HTTP C 49, výdaje 47, odměny 29, regrese A 32 PASS.
Otevřené D20 (samoobslužné předkládání výdajů), D04/D06 (sazby a metodika),
D05 (schvalovatelé a výjimky); předchozí D17–D19 se tím nepotvrzují.
Bez migrací, změn e-shopu, produkčních zásahů a aktivace transportů.
Další nezávislý krok je balík D; reálné převody a komunikace vyžadují podklady.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 6, "sha256": "900aafd04c942f41271a4f7154df9cfe6f10eee86d76da90a7af18e92527c0f4"} -->
**24. 10. 2026 — balík B „Život osoby a podklady“ lokálně implementován v rozsahu bez otevřených rozhodnutí, NENASAZEN.**
[Protokol a odložený rozsah](verification/person-life-documents-20261024/RESULTS.md).
Větev `codex/person-life-documents-20261024` navazuje na A (`1925f88c`).
Vyřízení osoby s odpovědností a historií, dohledatelná rozhodnutí o členství,
upozornění na neověřené znění papírového podkladu, zdravotní stav skupiny/lekce
k datu a úkoly rodiny. Role, soukromé dokumenty a oddělení členství od závazků zachovány.
155 testů / 2563 assertions; HTTP B 30 + regrese A 32 scénářů PASS v syntetickém B1.
D17 datovaná účinnost členství, D18 zdravotní pravidla a D19 online změny/přílohy
rodiny zůstávají odložené. Bez migrací, změn e-shopu, produkčních zásahů a aktivace zpráv.
Další nezávislý balík C lze realizovat bez schvalování těchto odložených bodů.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 7, "sha256": "2c0bad5d892467fa8059af0a114829ddc0b137b6a6d39fe0b216585ac440ec7c"} -->
**24. 10. 2026 — balík A „Každodenní práce trenéra a registráře“ implementován lokálně, NENASAZEN.**
[Protokol a rozsah](verification/daily-coach-registrar-20261024/RESULTS.md).
Větev `codex/daily-coach-registrar-20261024` v izolovaném B1 checkoutu.
Případy vedoucího sportu; propojení lekce/omluvy/zápisu/uzavření;
pojmenovaný výběr a opravy sportovní účasti; hledání, stav a stránky přehledů;
registrátorský přehled kroků u osoby. Opravené chybějící delegace trenérských tras
pro vedoucího sportu; souběhy a rozsah přístupu zachované.
135 testů / 2433 assertions, nový HTTP průchod 32 scénářů PASS.
Bez produkčních zásahů, migrací a změn e-shopu. Navazují balíky B–D;
společná přejímka včetně e-shopu až E. Živý release zůstává uveden níže.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 8, "sha256": "512df1a4070634f87b43831053647b71a5984fcb04cb8ae88ea376eb494949ae"} -->
**24. 10. 2026 — PR #187 nasazen, produkční skladový/účetní audit PASS.**
[Protokol a souhrnné důkazy](verification/stock-production-20261024/RESULTS.md).
Živý release `065ed2a6fb797e21928d0eb5d1d5b84af0c04d93`, deploy40085679569 SUCCESS.
Záloha330 tabulek, pending=[], VS zachovány, HTTP200; ověřeny hashe8 souborů.
Drill40085999249: 16 kontrol PASS; audit40086062724: 20 skladových + 14 účetních PASS.
Produkce: 8 objednávek, 0 skladových/účetních záznamů a souborů, 855 katalogových
variant zboží bez řízeného skladového stavu. Bez skutečné inventury nelze doplnit
počátky; nulové tabulky nejsou dokladem reálného průchodu. Testovací zápisy jen izolovaně.
Opakovatelná diagnostika PR #188 (main283c46db) není další aplikační deploy:
1677 testů / 33411 assertions, MariaDB10.3/11.4, CodeQL a negativní kontroly PASS.
Použít `production-drills.yml`, `overit-ucetni-vazby`, `PROVEST`; žádný aplikační
bootstrap, konzistentní READ ONLY, dočasné skripty mimo webroot se odstraní.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 9, "sha256": "876d48f5ba5cb909f36aae88b23da27a447eca7c016d3a96c8cc63babfca8fe4"} -->
**24. 10. 2026 — skladové návaznosti ověřeny, PR #187 zatím bez nasazení.**
[Protokol a souběžné kontroly](verification/stock-followup-20261024/RESULTS.md).
Výdej respektuje úplné účetní vratky z historie přídělů; při sdíleném příjmu
má přednost výslovný původní doklad. Obě chyby reprodukovány před opravou.
1676 testů / 33403 assertions, MariaDB10.3/11.4, CodeQL PASS; fyzická vratka
trička prošla až do skladového PDF v účetním exportu a nezměnila kurzy dětí.
Produkce nedotčena; testovací data jen izolovaná. Další nasazení nebylo provedeno.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 10, "sha256": "0f98d95e1c70d3a14252d46dfbc1c88ccf6c2654c27f04aac4fb9ddae9cadd6c"} -->
**23. 10. 2026 — účetní opravy nasazeny, přejímka bez prohlížeče dokončena v čtecím rozsahu.**
[Protokol a důkazy](verification/accounting-production-20261023/RESULTS.md).
Release `ebc3081cbee3a1b38f75bcc2989e4bf6800b1cb9`, deploy **40025423618 SUCCESS**:
1669 testů, záloha 330 tabulek, žádné pending migrace, dosavadní VS beze změny.
Produkce: 16 databázových kontrol PASS; čtecí účetní audit 40026086361 PASS,
otisky tří nasazených účetních souborů přesně souhlasí s ověřeným commitem.
Produkce má **8 objednávek a 0 účetních dokladů/pohybů/exportů**: PDF/ZIP průchod
je prokázán izolovaně, nikoli nad neexistujícími produkčními podklady.
Nová opakovatelná diagnostika PR #185: 1674 testů / 33371 assertions,
MariaDB 10.3/11.4 a CodeQL PASS včetně detekce záměrně poškozených testovacích souborů.
Žádné testovací doménové zápisy do produkce, žádné aktivace integrací.
Lidská přejímka, metodika a převzetí účetní zůstávají otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 11, "sha256": "5e174db621ef31ad06e3e385f84de55eb9ae45539ac1ecff92bbde60127d664d"} -->
**23. 10. 2026 — účetní návaznosti objednávek opravené, zatím nenasazeno.**
[Protokol](verification/accounting-followup-20261023/RESULTS.md).
XLSX nově zachová účastníka, období, referenci případu, VS a splatnost z dokladu.
Opraveny kontroly dvojí vratky přes dílčí příjmy a dokončení úplné vratky z více příjmů.
73 cílených testů / 456 assertions PASS; nativní průchod PDF → příjmy → XLSX/ZIP
→ opravný doklad a vratka → neměnná revize exportu. Ukázka pouze syntetická.
Bez migrace a bez produkční změny. Účetní převzetí i browser UAT zůstávají otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 12, "sha256": "88dc32d3cb9738ec924c23f04d407dcfdf3464830ce136e5ef4208a102f3bbc3"} -->
**23. 10. 2026 — rozšířená technická přejímka rodinného nákupu, bez nasazení.**
[Protokol](verification/family-followup-20261023/RESULTS.md), PR #183.
38 cílených testů / 960 assertions a nativní MariaDB smoke PASS: dva sourozenci,
zboží, různé rozsahy kupónu, přesné finanční podíly, rollback posledního místa,
účetní řádky, dílčí příjmy, přeplatek a idempotentní výdej. Pouze testy a dokumentace.
Prohlížeč se odpojil; mobilní přejímka, doplnění B15 přes UI a nový export odloženy.
B15 zůstává PARTIAL, lidské převzetí i účetní otevřené. Produkce se v tomto kole nemění.

<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 13, "sha256": "c01e262cce41a508bb17939d29dc4e3963746807e682ec85ddb966915a2e43e4"} -->
**23. 10. 2026 21:12 — stejný kurz pro více dětí v jedné objednávce, nasazeno.**
[Protokol a důkazy](verification/multi-child-course-20261023/RESULTS.md).
Samostatné položky a souhlasy, přesná kapacita, neměnné finanční podíly,
jména v detailu objednávky. Browser B1 objednávka33/varianta55: Anna91 + Bára93,
300 Kč, účasti12/13 aktivní, podíly150+150Kč. Nativní MariaDB smoke včetně
postupné úhrady podílů PASS. Migrace137 zahrnuje zálohování finančních podílů.
Předchozí omezení na samostatné objednávky sourozenců je nahrazeno touto změnou.
PR #181, release `43a825e01235e66baa1601c3bc957365df011009`, chráněný deploy
**40009024140 SUCCESS**, záloha/migrace/zachování VS/HTTP smoke PASS.
Linux **1659 testů / 33138 assertions**, MariaDB10.3/11.4 a CodeQL PASS.
Živý browser potvrdil release, úložiště PASS a nový postup na produktu247.
B15 nadále PARTIAL; částečné storno uhrazené objednávky nepřidáno.
Produkční doménová data pouze čtena, žádné zkušební objednávky ani aktivace integrací.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 14, "sha256": "307bd1eccb5e2f48a1faf8b480c3778f1b8c6d753fdf864f2463d3b465499f3b"} -->
**23. 10. 2026 20:28 — přejímka rodinných a sportovních účtů, opravy nasazeny.**
[Protokol a přesné meze](verification/family-course-20261023/RESULTS.md).
B1 browser prošel žádost → schválení → nákup kurzu → simulovaná úhrada → soupiska,
odvolání přístupu a obnovení vazby. Produkce pouze čtení; návrat ke konkrétnímu
termínu a prázdné profily bez vazeb PASS. Opravy: kontrola aktuálního ověření účtu
při výběru příjemce, ochrana před tichým přepsáním dítěte v košíku a rozlišení
potvrzené docházky sportovce. Cílené testy 229/2596 + reset/návrat 8/78 PASS.
Browser sportovního účtu odložen: B1 nemá žádný existující sportovní účet.
PR #179, release `c6e3328b`, chráněný deploy **40002714298 SUCCESS**.
Linux **1656 testů / 33008 assertions**, MariaDB 10.3/11.4 a CodeQL PASS.
Živý browser potvrdil SHA, soukromé úložiště PASS a rodinnou stránku bez cizích údajů.
B15/B18 v hubu PARTIAL; stejné období pro sourozence vyžaduje samostatné objednávky.
Žádné syntetické produkční doménové zápisy ani aktivace integrací. Lidské přijetí otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 15, "sha256": "19b57e6c002671ed954b8c3283677c130427b874cc89ed16b8b4f9d73e2e917a"} -->
**23. 10. 2026 19:49 — přihlášená produkční přejímka osob a tréninků dokončena v čtecím rozsahu.**
[Protokol, opravy a meze](verification/people-training-production-20261023/RESULTS.md).
Opraveno HTTP 500 při hledání osoby nad rozdílnými kolacemi jmen, chybný cíl upozornění
na nezapsané lekce a HTML entity v náhledu oznámení. PR #177, release `313cd61b`,
deploy **39997113354 SUCCESS**. Linux **1653 testů / 32963 assertions**, MariaDB 10.3/11.4
a CodeQL PASS. Produkční browser potvrdil správné hledání osoby i auditní osy,
skutečný cílový týden nezapsané lekce, aktuální SHA a soukromé úložiště PASS.
Produkční osoby, vztahy a tréninky se neměnily. Zápis výsledků jen v izolovaném B1.
Předchozí překážka přihlášení je vyřešena; lidská přejímka, účetní převzetí a aktivace integrací zůstávají otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 16, "sha256": "88bc1b4f5ab4a11cb20777d98fed516fc278fbf69e55e4ef0820afcdd8ece98b"} -->
**23. 10. 2026 — detailní kontrola osob, tréninků a vazeb na e-shop.**
[Nový protokol a přesné meze](verification/people-training-20261023/RESULTS.md).
Opraven souběh editace osob, atomická poznámka/audit, rychlá přihláška kurzu,
aktuální oprávnění rodiny a historické soupisky. Tréninky: opraven JavaScript,
identita měření, zachování spolutrenérů, bezpečnost snímků, opakování formuláře
včetně návratu Zpět, rozepsaná docházka a viditelné odmítnutí změny uzavřeného záznamu.
Browser B1 potvrdil osobu92 a plán15/trénink31 s uzávěrkou v2; zkouška34 po opravě
nevytvořila při návratu Zpět duplicitu. Pouze syntetická místní data.
Cílená sada 232/2491 PASS, Node 8/8 PASS; plná Windows sada má známé POSIX selhání.
PR #175 nasazen jako `ee6cff62`, deploy **39987332095 SUCCESS**. Linux CI **1 650 testů / 32 947 assertions PASS**, MariaDB i CodeQL PASS. Produkční přihlášení při reloadu
vypršelo; přihlášená živá prohlídka zůstává odložená. Lidských 43 scénářů NEPROVEDENO,
účetní NEPŘEVZATO. Žádné aktivace integrací ani opravy historických vazeb odhadem.



<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 17, "sha256": "cb90e6c86a3175237d05d3cea69166c63e24e4f215046254896f8ace359965fd"} -->
**23. 10. 2026 — souvislá technická browser přejímka a opravy obsluhy.**
V izolovaném B1 prošel řetězec sklad → osobní prodej → úhrada → částečný výdej
→ doklady → vratky → stažený účetní export a řetězec papírová přihláška
→ kroužek → úhrada → soupiska → docházka → oddělené schválení odměny.
[Protokol, opravy a přesné meze](verification/browser-acceptance-20261023/RESULTS.md).
Všechny nové provozní záznamy jsou syntetické a pouze místní. Účetní export
má 20 ověřených technických kontrol, ale zůstává NEÚPLNÝ bez schváleného
členění a odsouhlasení. Lidských 43 scénářů je nadále NEPROVEDENO,
účetní převzetí NEPŘEVZATO. Opravy PR #173 jsou nasazeny jako `e78af565`,
chráněný deploy **39937236344 SUCCESS**, Linux **1 614 testů / 32 689 assertions PASS**.
Živá čtecí kontrola změněných obrazovek prošla; soukromé úložiště PASS.
Celková připravenost zůstává BLOKOVÁNO provozními předpoklady a rozhodnutími.



<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 18, "sha256": "93fb38fd310a7b28705f1f81e1f109dc25db3b5cd25ba44dd9cd34979a3e1bd7"} -->
**23. 10. 2026 — hostingový přístup k soukromému úložišti obnoven.**
Po výslovném schválení vlastníkem změněno pouze PHP `open_basedir` pro KIS
na režim Posunuto. Nový webový požadavek potvrzuje dostupný soukromý adresář
a oprávnění k zápisu; ostatní nastavení hostingu beze změny.
Nasazený diagnostický doplněk `fb2e00c7`, deploy 39926289201 SUCCESS.
Skutečná webová zkouška vytvoření/0600/zápisu/čtení/odstranění PASS;
1 584 testů / 32 313 assertions a obě MariaDB integrační sady v Linux CI PASS.
[Navazující důkazy a stav skutečné souborové zkoušky](verification/private-storage-20261023/RESULTS.md).
Původní P0 nález níže je uzavřený. Plná provozní přejímka zůstává otevřená.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 19, "sha256": "7a5b875f7c7ad0f4624fbe3e5fca747f1d94bbc34d1b100ed2ce673c0d9e35b7"} -->
**23. 10. 2026 — společné vydání R01–R44 nasazené, provozní přejímka má otevřený P0 blok.**
Živé SHA `0b03b564dfa6b20817478848fa8721fea09ca082`; [deploy SUCCESS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39922198281).
[Produkční důkazy a zbývající práce](verification/production-club-20261023/RESULTS.md):
1 572 testů / 31 989 assertions PASS; 64 čtecích browser pozorování / 59 cest.
Opravený vstup do položkových výdejů, ochrana pracovních pozic a vyprodaná varianta přejaté prohlížečem.
**P0: webové PHP `open_basedir` nepovoluje připravené soukromé úložiště.**
[Konkrétní zásah hostingu a následné ověření](CLUB_STORAGE_HOSTING_BLOCKER.md).
Do vyřešení není vystavování soukromých PDF/archivů provozně převzaté.
Doložit granty 36 trenérů, počáteční inventuru 799 variant a dohodu/částku jednoho plánu příspěvků.
Nic z toho nebylo doplněno odhadem. Shoptet/Evidence běží dál, žádné finanční testovací zápisy ani aktivace integrací.
43 scénářů lidské přejímky nadále NEPROVEDENO, účetní převzetí NEPŘEVZATO.

Následující záznamy popisují historický stav před autorizovaným nasazením:



<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 20, "sha256": "db36f60c5a58db6326c12acf089b54a64e609cacf755ee433a17dc4ac70700ce"} -->
**23. 10. 2026 — připravená lidská přejímka a ukázkové předání účetní.**
Větev `codex/club-acceptance-package-20261023`, aplikační základ `abbb4be9`.
[Předání balíčku](acceptance-20261023/README.md): 43 scénářů / 188 kroků,
18 účetních kontrol, přenosný HTML průvodce, PDF a nezměněný nativní export.
Veškerá lidská přejímka **NEPROVEDENO**, účetní převzetí **NEPŘEVZATO**.
Nově jen dokumenty/nástroje balíčku a syntetické katalogové podklady přes místní UI;
aplikační kód ani produkce se neměnily. D01–D16 a omezený testovací účet odložené.
Žádný push, merge, deploy ani odeslání účetní.

Následující technické výsledky pocházejí z předchozího balíku:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 21, "sha256": "3719d3c6cd0e9c419d4e21a6085d32732a2f76a0c701dc23e8e1ffde8f080953"} -->
**23. 10. 2026 — navazující společná kontrola R01–R44 dokončena lokálně.**
Větev `codex/club-followup-review-20261023`, základ `7aff7884`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`.
[Předání oprav](CLUB_AUTONOMOUS_FOLLOWUP.md),
[aktuální důkazy](verification/autonomous-followup/RESULTS.md).
**1 545 testů / 31 583 assertions PASS; obnova 326 tabulek a 175 souborů PASS.**
136 migrací current, kontrakt `2026-10-23.3`. Opravena i nalezená závada místní
databáze: původní datadir zůstal zachovaný; nejistota historie jediné nečitelné
tabulky je uvedena v protokolu. Produkce, skutečný pilot a převzetí účetní
zůstávají beze změny, D01–D16 odložené. Žádný push, merge ani deploy.

Následuje historické předání před touto navazující kontrolou:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 22, "sha256": "73889ba39f9f1ba89850692d6a41802b7d578e3b43054e933848851d764a64d6"} -->
Lokální vývoj 23. 10. 2026: **dokončená technická příprava R38–R44** a
závěrečná finanční regrese ve větvi `codex/migration-cutover-r38-r44-20261023`.
Pracovní kopie `C:\xampp\htdocs\evidencePavel-finance-b1-20261022`.
[Společné předání R01–R44](CLUB_IMPLEMENTATION_HANDOFF.md),
[místní prohlídka](CLUB_LOCAL_REVIEW.md),
[závěrečné ověření](verification/r38-r44/RESULTS.md).
**1 526 testů, 132 HTTP kontrol a obnova 326 tabulek / 157 souborů PASS.**
136 migrací, zálohovací kontrakt `2026-10-23.3`.
Bez push, merge, nasazení a produkčních změn. Skutečné zdroje, metodika,
pilot, účetní převzetí a přepnutí zůstávají odložené podle D01–D16.

Následuje historické místní předání; jeho stav „pokračuje“ je překryt výše:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 23, "sha256": "31c71f95ba67d47223474fb8f806a31cfb1f42c14bb95edea2a8ed64b07ef1a3"} -->
Lokální vývoj 23. 10. 2026: **R31–R37 — výdaje, zálohy, odměny a účetní předání**,
větev `codex/club-administration-r31-r37-20261023`, izolovaná pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ `4033bf18`.
[Implementace](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md),
[přejímka](verification/r31-r37/RESULTS.md),
[odložená rozhodnutí](CLUB_COMPLETION_DECISIONS.md).
**Bez nasazení a produkčních změn.** Lokálně ověřeno 1 479 testů,
93 skutečných HTTP kontrol, 36 souběžných kontrol a souvislý syntetický scénář.
Uživatelská přejímka, skutečné účetní předání a ostrý přechod zůstávají oddělené.
Pokračuje technická příprava migrace a přechodu R38–R44.

Následuje předchozí místní balík:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 24, "sha256": "641fb6a76c062fd4647b64ccb0cc29163b3a8f1059294c8f611ba57878807a09"} -->
Lokální vývoj 23. 10. 2026: **R25–R30 — členská a sportovní agenda**,
větev `codex/membership-sports-r25-r30-20261023`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ R18–R24
`12f28b611a8781968ca6b73821c0df3e2e4075dc`.
[Rozsah a pracovní postupy](MEMBERSHIP_SPORTS_R25_R30_IMPLEMENTATION.md),
[výsledky přejímky](verification/r25-r30/RESULTS.md).
**Výhradně izolovaná syntetická data; bez push, merge, nasazení a produkčních změn.**
Skutečná klubová pravidla, ostré historické převody a aktivace rozesílání nejsou
tímto balíkem schváleny. Navazují výdaje, zálohy a odměny R31–R34;
úplné účetní předání dokončuje R36.

Následuje historické předání předchozích lokálních balíků:


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 10, "sha256": "557c1b483cbd8588b5e6f25e2ba429a76ce3fe219a4690edfcd8ef4be6bcb6ae"} -->
**23. 10. 2026 — účetní opravy PR #184 nasazeny; další kontroly bez prohlížeče hotové.**
[Protokol a důkazy](verification/accounting-production-20261023/RESULTS.md).
Produkční release `ebc3081cbee3a1b38f75bcc2989e4bf6800b1cb9`, deploy40025423618 SUCCESS.
Záloha330 tabulek, pending=[], VS zachovány; 16 čtecích databázových kontrol PASS.
Účetní audit40026086361 PASS, živé hashe souborů odpovídají commitu.
**8 objednávek, účetní tabulky zatím prázdné**: nevydávat testovací doklady/exporty
v produkci; produkční PDF/ZIP ani lidské převzetí zatím nelze označit za prokázané.
Diagnostika PR #185 (main59725050) není další aplikační deploy. Běží přes
`production-drills.yml`, operace `overit-ucetni-vazby`, potvrzení `PROVEST`, READ ONLY;
dočasné skripty mimo webroot se uklidí. 1674 testů / 33371 assertions,
MariaDB10.3/11.4 + CodeQL PASS, detekce poškození ověřena izolovaně.
Žádné nové produkční účetní/doménové zápisy ani aktivace integrací.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 11, "sha256": "5e174db621ef31ad06e3e385f84de55eb9ae45539ac1ecff92bbde60127d664d"} -->
**23. 10. 2026 — účetní návaznosti objednávek opravené, zatím nenasazeno.**
[Protokol](verification/accounting-followup-20261023/RESULTS.md).
XLSX nově zachová účastníka, období, referenci případu, VS a splatnost z dokladu.
Opraveny kontroly dvojí vratky přes dílčí příjmy a dokončení úplné vratky z více příjmů.
73 cílených testů / 456 assertions PASS; nativní průchod PDF → příjmy → XLSX/ZIP
→ opravný doklad a vratka → neměnná revize exportu. Ukázka pouze syntetická.
Bez migrace a bez produkční změny. Účetní převzetí i browser UAT zůstávají otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 12, "sha256": "88dc32d3cb9738ec924c23f04d407dcfdf3464830ce136e5ef4208a102f3bbc3"} -->
**23. 10. 2026 — rozšířená technická přejímka rodinného nákupu, bez nasazení.**
[Protokol](verification/family-followup-20261023/RESULTS.md), PR #183.
38 cílených testů / 960 assertions a nativní MariaDB smoke PASS: dva sourozenci,
zboží, různé rozsahy kupónu, přesné finanční podíly, rollback posledního místa,
účetní řádky, dílčí příjmy, přeplatek a idempotentní výdej. Pouze testy a dokumentace.
Prohlížeč se odpojil; mobilní přejímka, doplnění B15 přes UI a nový export odloženy.
B15 zůstává PARTIAL, lidské převzetí i účetní otevřené. Produkce se v tomto kole nemění.

<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 13, "sha256": "c01e262cce41a508bb17939d29dc4e3963746807e682ec85ddb966915a2e43e4"} -->
**23. 10. 2026 21:12 — stejný kurz pro více dětí v jedné objednávce, nasazeno.**
[Protokol a důkazy](verification/multi-child-course-20261023/RESULTS.md).
Samostatné položky a souhlasy, přesná kapacita, neměnné finanční podíly,
jména v detailu objednávky. Browser B1 objednávka33/varianta55: Anna91 + Bára93,
300 Kč, účasti12/13 aktivní, podíly150+150Kč. Nativní MariaDB smoke včetně
postupné úhrady podílů PASS. Migrace137 zahrnuje zálohování finančních podílů.
Předchozí omezení na samostatné objednávky sourozenců je nahrazeno touto změnou.
PR #181, release `43a825e01235e66baa1601c3bc957365df011009`, chráněný deploy
**40009024140 SUCCESS**, záloha/migrace/zachování VS/HTTP smoke PASS.
Linux **1659 testů / 33138 assertions**, MariaDB10.3/11.4 a CodeQL PASS.
Živý browser potvrdil release, úložiště PASS a nový postup na produktu247.
B15 nadále PARTIAL; částečné storno uhrazené objednávky nepřidáno.
Produkční doménová data pouze čtena, žádné zkušební objednávky ani aktivace integrací.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 14, "sha256": "62160ff2d0f02d6906c93e8c2c49361a598176a38db49483ffbbe244417d5a2a"} -->
**23. 10. 2026 20:28 — rodinné účty a nákup kurzů, PR #179 nasazen.**
[Nový protokol](verification/family-course-20261023/RESULTS.md) obsahuje tři opravy,
browser B1 objednávku32 / osobu91 / vazbu86, čtecí produkční kontrolu a odložený
sportovní login. Cílené testy 229/2596 + 8/78 PASS; plná Windows sada má pouze
známé selhání POSIX scanneru. Linux **1656/33008**, MariaDB 10.3/11.4 a CodeQL PASS.
Produkční release `c6e3328be0567a1ea4b242f18eb6d66c4e1e9202`, chráněný deploy
**40002714298 SUCCESS**, dokončen 20:28:10 SELČ. Browser SHA a private storage PASS;
celková UAT brána zůstává BLOKOVÁNO. Moje kroužky načteny bez cizích údajů.
Další browser krok vyžaduje existující izolovaný sportovní účet; nevytvářet heslo za uživatele.
Nenahrazovat tím lidské přijetí, nevytvářet syntetické zápisy v produkci.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 15, "sha256": "925671a9fab12e8d5435aa7f3ff933e461e7af9f0cfd01bf69fbe73f3d32366c"} -->
**23. 10. 2026 19:49 — produkční prohlídka osob a tréninků po obnoveném přihlášení.**
Začít [novým protokolem](verification/people-training-production-20261023/RESULTS.md).
Aktuální produkční kód `313cd61ba5111f0d88e158b5107bb1160cb0d374` (PR #177), chráněný
deploy **39997113354 SUCCESS**, dokončen 19:46:45 SELČ. Opravené hledání osoby nad
různými kolacemi, odkaz na skutečný nejstarší nezapsaný plán a české entity v oznámeních.
Browser na produkci ověřil obě opravy, auditní hledání a soukromé úložiště; bez doménových zápisů.
CI 1653/32963, MariaDB 10.3/11.4 a CodeQL PASS. B1 protokol B05/B26 doplněn, stále PARTIAL.
Přihlášení již není překážkou této kontroly. Plná lidská/účetní přejímka zůstává otevřená;
neprovádět historické opravy vazeb, přidělování přístupů ani zapnutí integrací odhadem.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 16, "sha256": "88bc1b4f5ab4a11cb20777d98fed516fc278fbf69e55e4ef0820afcdd8ece98b"} -->
**23. 10. 2026 — detailní kontrola osob, tréninků a vazeb na e-shop.**
[Nový protokol a přesné meze](verification/people-training-20261023/RESULTS.md).
Opraven souběh editace osob, atomická poznámka/audit, rychlá přihláška kurzu,
aktuální oprávnění rodiny a historické soupisky. Tréninky: opraven JavaScript,
identita měření, zachování spolutrenérů, bezpečnost snímků, opakování formuláře
včetně návratu Zpět, rozepsaná docházka a viditelné odmítnutí změny uzavřeného záznamu.
Browser B1 potvrdil osobu92 a plán15/trénink31 s uzávěrkou v2; zkouška34 po opravě
nevytvořila při návratu Zpět duplicitu. Pouze syntetická místní data.
Cílená sada 232/2491 PASS, Node 8/8 PASS; plná Windows sada má známé POSIX selhání.
PR #175 nasazen jako `ee6cff62`, deploy **39987332095 SUCCESS**. Linux CI **1 650 testů / 32 947 assertions PASS**, MariaDB i CodeQL PASS. Produkční přihlášení při reloadu
vypršelo; přihlášená živá prohlídka zůstává odložená. Lidských 43 scénářů NEPROVEDENO,
účetní NEPŘEVZATO. Žádné aktivace integrací ani opravy historických vazeb odhadem.



<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 17, "sha256": "05a720b7387150d277b68165691f44c4bf7f1cf338ac5b4c133d872ce41fdbb8"} -->
**23. 10. 2026 — technická browser přejímka dvou propojených toků.**
Začít [aktuálním protokolem](verification/browser-acceptance-20261023/RESULTS.md),
který obsahuje reprodukované chyby, opravy, identifikátory syntetických záznamů,
ověření skutečně staženého exportu a stav vydání. PR #173 sloučen a nasazen
jako `e78af565`, chráněný deploy **39937236344 SUCCESS**. Linux CI
**1 614 testů / 32 689 assertions PASS**; produkční čtecí ověření prošlo.
Větev oprav `codex/browser-acceptance-fixes-20261023`, dokumentační doplnění
`codex/browser-acceptance-release-proof-20261023`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`.
Původní pracovní kopie obsahuje cizí rozpracované změny; nepřepisovat.
Technické ověření agenta není lidské převzetí ani schválení účetní metodiky.
A01–A10 ani 43 scénářů lidské přejímky tím nejsou uzavřeny.



<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 18, "sha256": "93fb38fd310a7b28705f1f81e1f109dc25db3b5cd25ba44dd9cd34979a3e1bd7"} -->
**23. 10. 2026 — hostingový přístup k soukromému úložišti obnoven.**
Po výslovném schválení vlastníkem změněno pouze PHP `open_basedir` pro KIS
na režim Posunuto. Nový webový požadavek potvrzuje dostupný soukromý adresář
a oprávnění k zápisu; ostatní nastavení hostingu beze změny.
Nasazený diagnostický doplněk `fb2e00c7`, deploy 39926289201 SUCCESS.
Skutečná webová zkouška vytvoření/0600/zápisu/čtení/odstranění PASS;
1 584 testů / 32 313 assertions a obě MariaDB integrační sady v Linux CI PASS.
[Navazující důkazy a stav skutečné souborové zkoušky](verification/private-storage-20261023/RESULTS.md).
Původní P0 nález níže je uzavřený. Plná provozní přejímka zůstává otevřená.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 19, "sha256": "7a5b875f7c7ad0f4624fbe3e5fca747f1d94bbc34d1b100ed2ce673c0d9e35b7"} -->
**23. 10. 2026 — společné vydání R01–R44 nasazené, provozní přejímka má otevřený P0 blok.**
Živé SHA `0b03b564dfa6b20817478848fa8721fea09ca082`; [deploy SUCCESS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39922198281).
[Produkční důkazy a zbývající práce](verification/production-club-20261023/RESULTS.md):
1 572 testů / 31 989 assertions PASS; 64 čtecích browser pozorování / 59 cest.
Opravený vstup do položkových výdejů, ochrana pracovních pozic a vyprodaná varianta přejaté prohlížečem.
**P0: webové PHP `open_basedir` nepovoluje připravené soukromé úložiště.**
[Konkrétní zásah hostingu a následné ověření](CLUB_STORAGE_HOSTING_BLOCKER.md).
Do vyřešení není vystavování soukromých PDF/archivů provozně převzaté.
Doložit granty 36 trenérů, počáteční inventuru 799 variant a dohodu/částku jednoho plánu příspěvků.
Nic z toho nebylo doplněno odhadem. Shoptet/Evidence běží dál, žádné finanční testovací zápisy ani aktivace integrací.
43 scénářů lidské přejímky nadále NEPROVEDENO, účetní převzetí NEPŘEVZATO.

Následující záznamy popisují historický stav před autorizovaným nasazením:



<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 20, "sha256": "3393c7676a2c8284e2409536e8e627a5367b1624546752441a571a01049df0ee"} -->
**23. 10. 2026 — balíček pro skutečnou uživatelskou přejímku je připraven.**
Začít [návodem a mezemi přejímky](acceptance-20261023/README.md),
[inventářem podkladů](acceptance-20261023/fixtures.md)
a [ověřením artefaktů](acceptance-20261023/verification.md).
Větev `codex/club-acceptance-package-20261023`, základ `abbb4be9`.
ZIP je v `output/KOVO-prejimka-a-ucetni-20261023.zip`; není verzovaný v Gitu.
Nezaměnit technické kontroly za výsledky člověka: 43 scénářů je NEPROVEDENO,
účetní ukázka NEPŘEVZATO. Podklady v isolated B1 přibyly jen přes UI (produkty
44/45, varianty 50–52); žádný skladový pohyb ani peníze. Přístupy zůstávají soukromé.
Omezený trenér, rozhodnutí D01–D16 a produkční přechod jsou odložené.
Bez změny aplikačního kódu, push, merge, nasazení a odesílání podkladů.

Následuje předání před přípravou tohoto balíčku:


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 21, "sha256": "ee79a781e15af45187168c75c4709242e9d39be97816e9efc121cbde50f84efa"} -->
**23. 10. 2026 — společné navazující opravy a místní přejímka dokončeny.**
Větev `codex/club-followup-review-20261023`, základ `7aff7884`, izolovaná kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`.
Začít [předáním oprav](CLUB_AUTONOMOUS_FOLLOWUP.md),
[finálními důkazy](verification/autonomous-followup/RESULTS.md)
a [návodem k prohlídce](CLUB_LOCAL_REVIEW.md).
1 545 testů / 31 583 assertions PASS; záloha a nezávislá obnova 326 tabulek,
2 triggerů a 175 soukromých souborů PASS. 136 migrací current.
Nový runtime DB vznikl po izolované obnově jediné nečitelné tabulky;
původní datadir je zachovaný, nejistota její historie je zdokumentovaná.
Nepouštět souběžně starý archivovaný datadir a nemažte jej jako odpad.
Žádný push, merge, deploy ani produkční změna. D01–D16 nadále odložené;
technické ověření není skutečný pilot nebo převzetí účetní.

Následuje historické předání před společnou kontrolou:


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 22, "sha256": "21886804551510092532fedd28cd8ddc2da493a990b8693aa26ca42e303ff669"} -->
**23. 10. 2026 — místní implementace a technická příprava R38–R44 dokončena.**
Větev `codex/migration-cutover-r38-r44-20261023`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ `67121f0b`.
Nejprve číst [společné předání R01–R44](CLUB_IMPLEMENTATION_HANDOFF.md)
a [výsledky](verification/r38-r44/RESULTS.md). Pro uživatele je připravený
[návod k místní kontrole](CLUB_LOCAL_REVIEW.md) a dva izolované účty.
Finální regrese: 1 526 testů / 31 327 assertions, 132 HTTP kontrol,
326 obnovených tabulek a 157 soukromých souborů. Katalog 136 migrací current;
kontrakt záloh `2026-10-23.3`.
**Žádný push, merge, deploy, reálný import ani produkční zápis.**
Produkční brána zůstává zavřená; skutečný pilot, převzetí účetní a přepnutí
neproběhly. Rozhodnutí D01–D16 jsou odložená, nikoli automaticky schválená.
Původní checkout `C:\xampp\htdocs\evidencePavel` má cizí WIP a neupravoval se.

Následuje historické předání předchozího balíku:

Lokální R31–R37 dokončené v pracovní kopii
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, větev
`codex/club-administration-r31-r37-20261023`, základ `4033bf18`.
[Rozsah](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md),
[výsledky](verification/r31-r37/RESULTS.md).
133 migrací tohoto vydání; zálohovací kontrakt `2026-10-23.2`.
Pouze syntetický localhost, žádný push ani produkční změna.
Uživatel požaduje autonomně pokračovat: navazují R38–R44 technická příprava
migrace a přechodu. Reálná rozhodnutí jsou v
[registru k pozdějšímu potvrzení](CLUB_COMPLETION_DECISIONS.md).
Pilot, účetní převzetí a nasazení nejsou místními testy nahrazeny.

Následuje předchozí předání:


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 23, "sha256": "83b8dba04bea43d63ced63669568ef5acea6fdc81e34acc8c5ccb3b700246812"} -->
Lokální vývoj 23. 10. 2026: **R25–R30 — členská a sportovní agenda**,
větev `codex/membership-sports-r25-r30-20261023`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ R18–R24
`12f28b611a8781968ca6b73821c0df3e2e4075dc`.
Nejprve číst [předání R25–R30](MEMBERSHIP_SPORTS_R25_R30_IMPLEMENTATION.md)
a [ověření](verification/r25-r30/RESULTS.md).
**Bez push, merge, nasazení a produkčních změn; pouze izolované syntetické prostředí.**
Migrace 130 položek, zálohovací kontrakt `2026-10-23.1`.
Osobní přijetí podporuje doloženého plátce bez účtu. Sportovní skutečnost je
verzovaná; zdravotní skeny čte jen registrář. Reálné politiky a údaje nebyly
odhadnuty ani importovány, automatické úlohy nebyly aktivovány.
Navazují R31–R34; úplný účetní export R36 a ostrá migrace/pilot později.

Následuje historické předání předchozích lokálních balíků:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 25, "sha256": "d64df785229347b90675bff11097fefb2d40c0dc7f529b5680faab52bb0201c6"} -->
Lokální vývoj 22. 10. 2026: **R18–R24 — sklady, prodej a vratky**, větev
`codex/inventory-r18-r24-20261022`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ R13–R17
`fd402b6d9e12a86d932f376c8eaff76877d9a029`.
Předání: [implementace R18–R24](INVENTORY_R18_R24_IMPLEMENTATION.md),
[důkazy přejímky](verification/r18-r24/RESULTS.md).
**Pouze izolované syntetické prostředí; bez push, merge, nasazení a produkčních změn.**
Fyzické počátky, FIFO a účetní údaje pro skutečný provoz se nepřebíraly.
Úplnost účetního předání dokončí R36; navazuje R25–R30.

Následuje historické předání předchozího lokálního balíku:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 26, "sha256": "55d969a4be5e868cca54b89602aedf819944f0557d9a3608a14f9a5791be939a"} -->
Lokální vývoj 22. 10. 2026: na B1 a R07–R12 navazuje **R13–R17** ve větvi
`codex/finance-r13-r17-20261022`. Peněžní evidence, doklady/PDF, účetní
členění, vratky a první export jsou popsány v
[předání finančního základu](FINANCE_R13_R17_IMPLEMENTATION.md).
Výsledky ověření jsou v [protokolu R13–R17](verification/r13-r17/RESULTS.md).
**Pouze izolovaný lokální vývoj; bez push, merge, nasazení a produkčních změn.**
Export je pracovní rozsah R13–R17; úplné účetní předání včetně skladu,
výdajů a odměn dokončí R36. Metodiku a reálnou konfiguraci schvaluje účetní.

Následuje předchozí dokončený lokální balík:


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 27, "sha256": "451d390a5ffc5f726ba376d8f067c630dd77af14b489f999691f8e2808dcb2f5"} -->
Lokální vývoj 22. 10. 2026: na B1 navazuje balík **R07–R12** ve větvi
`codex/club-foundation-r07-r12-20261022`. Identita, oddělené členství, trenérské
rozsahy, papírové podklady, bezpečné fronty a provozní případy jsou popsány v
[předání R07–R12](CLUB_FOUNDATION_R07_R12.md). Lokální implementace a přejímka jsou
dokončené: 1 294 testů, 110 HTTP scénářů, souběhy a obnova syntetické DB.
**Bez push, merge, nasazení nebo aktivace produkčních služeb.**
Výsledky společné přejímky jsou v [protokolu](verification/r07-r12/RESULTS.md).

Následující produkční údaje jsou dříve zaznamenaný stav, v tomto lokálním úkolu
se znovu neověřovaly:

Vydání 21. 10. 2026: číselné řady RR N KK XXXXX a účetní kategorie

Historický produkční záznam převzatý z origin/main při přípravě vydání:

22. 10. 2026: kontrola účetního zařazení před zveřejněním produktu je na
produkci z [PR #164](https://github.com/KovoPraha/evidenceTreninku/pull/164),
SHA `cc9c9280f137465eb59f20523d827b5502416e20`,
[deploy 39779478133](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39779478133)
úspěšný. PR i aplikační main: 1 214 testů / 26 960 kontrol, MariaDB 10.3/11.4
a CodeQL zelené. Záloha 246 tabulek / 2 triggerů, migrace aktuální,
`pending=[]`, HTTP 200. Osm původních VS nezměněno (`unchanged=true`), obě
tabulky stálých VS zůstaly prázdné. Živé GET ověření ukázalo blokaci
Nezařazeno bez publikačního formuláře u #274 a #243; data, ceny, sklady
a dosavadní stav zveřejnění všech tří odložených produktů jsou shodné.
Bez migrace a automatické datové opravy, false/false. Podrobnosti v
[produkčním reportu](SHOP_PUBLICATION_ACCOUNTING_RELEASE_2026-10-22.md).
Následující časové záznamy zachycují starší vydání.

Nejnovější vydání 21. 10. 2026: číselné řady RR N KK XXXXX a účetní kategorie
z [PR #160](https://github.com/KovoPraha/evidenceTreninku/pull/160) jsou na produkci.
Aplikační SHA `1441683ae1ae2bb9da16d8be3af62ce40f35385c`,
[deploy 39609254832](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39609254832)
je zelený: záloha 238 tabulek / 2 triggerů, 111 migrací aktuálních, porovnání
dosavadních VS `unchanged=true`, aktivace a HTTP smoke 200. Osm starých plateb
zachováno, obě tabulky stálých příspěvkových VS zatím prázdné. CI výsledného
main, MariaDB 10.3/11.4 i CodeQL prošly; 1 193 testů / 26 739 kontrol.
Hospodář má správu řad, kategorií, mapování a čítačů; smíšené košíky mají 9/00,
nezařazené 8/00. Živá prohlídka bez ukládání prošla, původní VS objednávky
`0000000013` nezměněn. Fakturace a účetní export nejsou součástí vydání,
`uat_schvaleno=false`, `importovat_krouzky=false`. Podrobnosti a hranice jsou
v [produkčním reportu](SHOP_NUMBER_SERIES_RELEASE_2026-10-21.md).
Následující záznamy jsou historická vydání.

Nejnovější vydání 21. 10. 2026: [PR #156](https://github.com/KovoPraha/evidenceTreninku/pull/156)
opravil výdejové akce Zásilkovny a oddělil skutečné systémové stavy od vlastních
zákaznických upřesnění. Správa stavů nyní obsahuje editor šesti existujících
systémových e-mailů, syntetický náhled, historii a zmrazený obsah/verzi ve frontě.
Nasazeno SHA `574328421fff748b48f7d744a3ce454b9b50dd1e`,
[deploy 39603396933](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39603396933)
prošel zálohou 236 tabulek / 2 triggerů, 110 migracemi bez čekajících kroků a
HTTP 200. PHPUnit 1 178/26 530, MariaDB 10.3/11.4 a CodeQL zelené. Živě ověřen
přehled stavů, editor/náhled bez zápisu a fronta; starší zpráva nezměněna,
3 pending / 0 pokusů / 0 sent. Simulace Zásilkovny vypnuta; ostrá doprava
neaktivní do zadání ceny, veřejného klíče a povolení. Fakturace je odložená,
`uat_schvaleno=false`, `importovat_krouzky=false`. Podrobnosti a hranice v
[produkčním reportu](ORDER_STATUS_EMAIL_RELEASE_2026-10-21.md).
Následující záznamy jsou historická vydání.

Navazující produkční ověření 21. 10. 2026: **PASS** pro celý TEST cyklus
převod → hotovost → příjem → storno → vratka. Nová TEST objednávka
`KP2610218B7C69C006` za 1 Kč je Stornováno/Vráceno, TEST produkt je stažený
a sklad se vrátil na původní 1 kus. Skutečné peníze ani objednávky se neměnily.
[Protokol a důkazy](ORDER_CASH_REFUND_PRODUCTION_2026-10-21.md) zachycují
audit, přesný rozsah, úklid a vztah k souběžnému navazujícímu deployi.
Scénář je uzavřený, žádná TEST vratka již nečeká na dokončení. Dokumentace
testu je v [PR #157](https://github.com/KovoPraha/evidenceTreninku/pull/157),
commit `a0e2bac1`, s úspěšnými PHPUnit, MariaDB 10.3/11.4 a CodeQL.
[Provozní postup příjmu a vratky](ORDER_PAYMENTS_2026-10-21.md) je dostupný
také z [rozcestníku dokumentace](README.md). Plné UAT tím není schválené.

Nejnovější doplnění: 21. 10. 2026. [PR #152](https://github.com/KovoPraha/evidenceTreninku/pull/152)
přidal možnost změnit **název registračního dokumentu**, i bez změny jeho těla.
Koncept a zveřejněná verze uchovávají název spolu s textem; přihlášky a historie
zobrazují název příslušné verze. Registrář má nové pole přímo v editoru.
Nasazený aplikační SHA `f5d6276838239ace6426aa8c326c01a213730a36` má úspěšný
[deploy 39593524611](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39593524611),
zálohu 234 tabulek / dvou triggerů, 108 migrací bez čekajících kroků a živé
ověření nového pole. PHPUnit, MariaDB 10.3/11.4 i CodeQL prošly; produkční
texty se při ověření neměnily. Podrobnosti jsou v
[reportu názvů](REGISTRATION_TEXT_TITLES_2026-10-21.md). Plné UAT zůstává otevřené.
Následující release jsou historické body.

Nejnovější produkční doplnění: 21. 10. 2026, hotovostní úhrady objednávek z
[PR #150](https://github.com/KovoPraha/evidenceTreninku/pull/150).
Aplikační SHA `f813264b16ffd49224bd41a908adc33d9687af88` má úspěšný
[deploy 39590481900](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39590481900):
ověřená záloha, 107 aktuálních migrací, aktivace a HTTP 200. Hospodář může
společně změnit převod na hotovost a zaevidovat příjem celé částky; součástí
je audit, navazující aktivace, zobrazení způsobu úhrady a ruční vratka.
CI: 1 155 testů / 26 040 kontrol, MariaDB 10.3/11.4 a CodeQL.
[Postup a ověřovací hranice](ORDER_PAYMENTS_2026-10-21.md) obsahují dokončené
přihlášené ověření formuláře z 21. 10.: přechod od objednávky, volbu hotovosti,
povinná pole, CSRF, vizuální kontrolu a konzoli bez chyb. Formulář platby nebyl
odeslán a následná kontrola potvrdila nezměněnou objednávku. Kontrola proběhla
na navazujícím release `f5d6276`. Plné UAT aplikace zůstává samostatné.
Následující produkční záznamy jsou historické.

Nejnovější doplnění: 21. 10. 2026. PR [#148](https://github.com/KovoPraha/evidenceTreninku/pull/148)
přidal **Registrační texty a souhlasy** pod pozici **Registrář členů a KIS**.
Samostatně se ukládá neměnný koncept a zveřejňuje jeho přesné znění; historie
obsahuje předchozí verze, autora a důvod. Nasazený aplikační commit je
`3c64dc530fa8025854f2cc8be07e74bdc1a51aab`,
[deploy 39588673226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39588673226)
prošel zálohou 233 tabulek / dvou triggerů, 107 migracemi bez čekajících kroků
a HTTP smoke. CI ověřilo PHPUnit i MariaDB 10.3/11.4; živý browser potvrdil
menu a všech pět typů textů. Dosavadní schválená znění a staré přihláškové
snapshoty se neměnily. Návod a přesné důkazy jsou v
[reportu registračních textů](REGISTRATION_TEXTS_ADMIN_2026-10-21.md).
Plné UAT zůstává otevřené. Následující release jsou historické body.

Nejnovější produkční oprava: 21. 10. 2026. PR
[#146](https://github.com/KovoPraha/evidenceTreninku/pull/146) opravil chybějící
načtení bankovního nastavení v rychlé přihlášce a rychlém nákupu bez účtu.
Nasazený aplikační SHA je `e935950ed5be7181687dadba4b1fc2daf8dd5095`;
[deploy 39585582515](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39585582515)
dokončil ověřenou zálohu 233 tabulek, kontrolu 106 migrací bez čekajících kroků,
aktivaci a HTTP smoke. [CI main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39585403375)
ověřilo PHPUnit a MariaDB 10.3/11.4, CodeQL také prošel. Celá testovací sada
včetně dvou nových regresních testů: 1 140 testů / 25 706 kontrol.
Po nasazení byla rychlá přihláška Aligátoři (`product_id=247&variant_id=813`)
ověřena v prohlížeči; přihláška, detail produktu, e-shop a homepage vracejí
HTTP 200 bez PHP fatální chyby. Ověření nevytvářelo produkční přihlášku ani
objednávku. Nasazení má `uat_schvaleno=false` a `importovat_krouzky=false`.
Podrobnosti jsou v [aktuálním předání](HANDOFF_CURRENT.md); následující
produkční záznamy zachycují historické body.

Nejnovější doplnění administrace: 20. 10. 2026. PR [#144](https://github.com/KovoPraha/evidenceTreninku/pull/144) sjednotil zbývající starší formuláře, ukládací tlačítka, navazující karty a opravil vnořené akce hlavičky i ztrátu vyplněného tréninku při chybějící soupisce. Release `246dee2a4df5dc3152c1a769a9af128b87a91092` má úspěšný [deploy 39496342888](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39496342888) a nezávislé potvrzení SHA v produkčním prohlížeči. Lokálně prošlo 1 138 testů / 25 708 kontrol, 105 adres v osmi rolích a konkrétní syntetické zápisy; produkčně osm formulářových stránek a přepnutí role z podadresáře. Přesný rozsah a omezení popisuje [report formulářů](REMAINING_ADMIN_FORMS_2026-10-20.md). Plné UAT zůstává otevřené. Následující release jsou historické body.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 24, "sha256": "991e1252249b9832cf0f2a3e01fb0b6922331ebeaabe0018411da0a0673a952c"} -->
Lokální vývoj 22. 10. 2026: **R18–R24 — sklady, prodej a vratky**, větev
`codex/inventory-r18-r24-20261022`, pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, základ R13–R17
`fd402b6d9e12a86d932f376c8eaff76877d9a029`.
Předání: [implementace R18–R24](INVENTORY_R18_R24_IMPLEMENTATION.md),
[důkazy přejímky](verification/r18-r24/RESULTS.md).
**Pouze izolované syntetické prostředí; bez push, merge, nasazení a produkčních změn.**
Fyzické počátky, FIFO a účetní údaje pro skutečný provoz se nepřebíraly.
Úplnost účetního předání dokončí R36; navazuje R25–R30.

Následuje historické předání předchozího lokálního balíku:

Aktuální úkol 22. 10. 2026: **R13–R17**, izolovaná pracovní kopie
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, větev
`codex/finance-r13-r17-20261022`, základ `0e23e9e766079ce658bbc7687fed7f19b53779de`.
Implementace a ověření se subagenty autorizovány, produkční změny a nasazení
výslovně zakázány. Žádný push/PR/merge/deploy tohoto balíku.
Nejprve přečíst [předání R13–R17](FINANCE_R13_R17_IMPLEMENTATION.md)
a [výsledky přejímky](verification/r13-r17/RESULTS.md). Dále podle plánu
R18–R24 (sklady/prodej); úplné měsíční předání uzavírá R36.
Syntetické účetní nastavení není schválením skutečných údajů a číselných řad.

Následuje předchozí lokální úkol a dále historický produkční kontext:

Aktuální úkol 22. 10. 2026: balík **R07–R12** v izolované pracovní kopii
`C:\xampp\htdocs\evidencePavel-finance-b1-20261022`, větev
`codex/club-foundation-r07-r12-20261022`, základ B1 `2ccd30e27fa209302db4d1e17d4eb411a4c87cca`.
Vlastník schválil implementaci a ověření se subagenty; výslovně **zakázal změny
produkce a nasazení**. Žádný push/PR/merge/deploy tohoto balíku není proveden.
Před pokračováním přečíst [předání balíku](CLUB_FOUNDATION_R07_R12.md)
a [výsledky přejímky](verification/r07-r12/RESULTS.md). Další realizační balík:
R13–R17. Reálné trenérské rozsahy ani historické identity se nemigrovaly.

Následující odstavce jsou kontext předchozího úkolu; nejsou autorizací k nasazení
R07–R12:

Předchozí autorizace 22. 10. 2026: vlastník výslovně schválil push kontroly
účetního zařazení před publikací, PR, merge po zelených kontrolách a chráněné
produkční nasazení. Ověření blokace pouze čtením; produkty #274, #243, #245
a existující/stálé VS zachovat. Nasazení tohoto řezu se teprve připravuje.

22. 10. 2026: schválené účetní mapování uloženo v produkční administraci
(38 auditovaných změn); produkty #274, #243, #245 a kontrolované původní VS
zachovány. Následná nová kontrola účetního zařazení před zveřejněním produktu
je implementována lokálně v `evidencePavel-publication-accounting-20261022`
na větvi `codex/shop-publication-accounting-guard-20261022`; zatím není nasazená.
Ověření: 1 214 testů / 26 960 kontrol, PHP lint, `git diff --check` a lokální
MariaDB smoke číslování včetně nové publikační kontroly prošly.
Podrobnosti, rozsah ověření a omezení jsou v
[plánu kontroly publikace](SHOP_PUBLICATION_ACCOUNTING_GUARD_2026-10-22.md).

Historický produkční záznam převzatý z origin/main při přípravě vydání:

22. 10. 2026 nasazena kontrola účetního zařazení před zveřejněním produktu:
[PR #164](https://github.com/KovoPraha/evidenceTreninku/pull/164), aplikační SHA
`cc9c9280f137465eb59f20523d827b5502416e20`, úspěšný
[deploy 39779478133](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39779478133).
PR i aplikační main mají zelené PHPUnit (1 214 testů / 26 960 kontrol),
MariaDB 10.3/11.4 a CodeQL. Záloha 246 tabulek / 2 triggerů, migrace aktuální,
`pending=[]`, HTTP 200, `uat_schvaleno=false`, `importovat_krouzky=false`.
Automatické porovnání VS `unchanged=true`: osm původních plateb nezměněno,
obě tabulky stálých VS zůstaly prázdné. Živě pouze čtením ověřena blokace
Nezařazeno u #274 a #243 a shoda katalogových i hlavních údajů, cen a skladů
#274, #243 a #245 před/po. Žádný produkt ani platba se při kontrole neuložily.
Předchozí schválené účetní mapování (38 auditovaných změn) zůstává zachováno.
Neprovádět automatickou opravu ani deaktivaci tří odložených produktů,
nepřepisovat existující VS. [Produkční report](SHOP_PUBLICATION_ACCOUNTING_RELEASE_2026-10-22.md)
a [implementace](SHOP_PUBLICATION_ACCOUNTING_GUARD_2026-10-22.md) popisují
důkazy i omezení. Dokumentační dokončení je na větvi
`codex/shop-publication-release-proof-20261022`, bez dalšího deploye.
Následující datované záznamy popisují starší řezy.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 25, "sha256": "be28b96b59c37be787d7e5bb9b2642ba456f416d6b2f1634137d2f5dc4c7570c"} -->
## Autorizované vydání Zásilkovny — 22. 10. 2026

Vlastník schválil commit, push a nasazení připravených úprav. Dopravu i
simulaci ponechat vypnutou, neodesílat e-maily ani zásilky, fakturace odložená.
[Aktuální release checklist](PACKETA_RELEASE_2026-10-22.md) má přednost před
staršími zákazy vzdálených kroků a historickými průběžnými výsledky níže.
PR #162 sloučen na `b6b4251548fc6a99a4c654dc00a70589cc8d2386`;
CI 39776280900 (PHPUnit, MariaDB 10.3/11.4) a CodeQL 39776275878 zelené.
Deploy 39776493246 úspěšně nasadil tento SHA, oba volitelné příznaky false.
Lokálně 1 198/26 816 PASS, záloha/obnova 198 tabulek PASS, 112 migrací.
Záloha 246 tabulek / 2 triggerů, 112 aktuálních migrací, původní VS
nezměněny (osm plateb), HTTP 200. Produkčně přes UI ověřeny cena **150 Kč**,
**doprava vypnutá, simulace vypnutá, klíč prázdný**. Produkt #296 zůstává
Stažený a má nový checkbox Packety; PPL je samostatné. Objednávky i stavy
se načítají. Fronta před/po shodná: **3 pending / 0 pokusů / 0 sent**,
shodný otisk celé tabulky. Žádné objednání, podání, opakování zprávy ani
worker; původní pozice Finance obnovena. Veřejný klíč zůstal jen lokálně.
Packeta objednávky na produkci nejsou, expediční akce tedy ověřeny testy,
nikoli skutečným podáním. Aktuální produkční protokol je v release checklistu.
Dokumentační větev nyní
`codex/packeta-release-proof-20261022`, žádná změna aplikace v tomto řezu.
Začleněn main `886c07b2` včetně číselných řad a ochrany původních VS;
společný zálohovací kontrakt `2026-10-22.1` zachovává obě nové datové smlouvy.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 26, "sha256": "15fc0ca57971d16e4e49ff04fca14687ebaf3a5ca3361ab41899e49b83d6b92a"} -->
## Veřejný klíč a skutečná mapa — lokální PASS 22. 10. 2026

Po přihlášení vlastníka převzat jen veřejný klíč widgetu do lokálního KIS,
uložen přes UI (audit #3); API heslo se nepřenášelo. In-app browser načetl
skutečnou mapu CZ Z-BOXů a callback vybral **22312, Nad Kapličkou 3324/15
(TJ Kovo Praha)** do guest checkoutu 5/5; součet 125 + 150 = 275 Kč.
Serverová aktuální validace stejného boxu PASS, pobočka 39209 a syntetické
ID 999000001 správně odmítnuty. Po zkoušce UI dopravu vypnulo (audit #4).
Konečné lokální nastavení **enabled=0, cena=15000, délka klíče=16,
SHOP_PACKETA_LOCAL_DEMO=false**. Fronta nezměněna: 5 pending / 0 pokusů,
2 objednávky, auth/roster fronty a email_log 0. Nic objednáno, odesláno,
commitnuto, pushnuto ani nasazeno. První mapa se načítala několik minut;
starý nepoužívaný celý v5 feed timeout 12 s, bodová validace prošla.
[Výsledek a důkazy](PACKETA_MODULE_AUDIT_2026-10-21.md#propojení-veřejného-klíče-a-skutečná-mapa--dokončeno-22-10-2026).
Zbývá ověřit obchodní připravenost účtu, skutečný štítek/podání/doručení
a budoucí schválené nasazení/aktivaci. Fakturace nadále odložena.

## Živý účet Packeta — nastavení po přihlášení vlastníka

Účet již existuje. Uložen kontakt Marek Mixa (+420724116963,
`mixa@kovopraha.cz`), firemní adresa IČO 00541753 / Nad Kapličkou 3324/15,
100 00 Praha 10 (#718887) a po výslovném potvrzení VOP odesílatel Kovo Praha
(`#577459`, označení `kovopraha`). Povoleny jen CZ Z-BOXy, ostatní země,
pobočky a externí místa vypnuté. Veřejný klíč nyní pouze v lokální DB;
API heslo nebylo kopírováno.
**Vratkové místo dokončeno:** podle výslovné volby vlastníka uložena
Praha 10, Strašnice, Počernická 3492/1a **#39209** místo automatického depa
Olomouc #9936. Úspěšné uložení i přetrvání po novém otevření ověřeny;
důkaz `var/local-status-mail-review/packeta-account-return-39209.png`.
Veřejný klíč a mapa již lokálně ověřeny podle aktuálního výsledku výše.
Žádná zásilka nebyla vytvořena/podána a KIS nebyl nasazen ani zapnut.
[Detaily a důkazy v plánu](PACKETA_MODULE_AUDIT_2026-10-21.md).

## Lokálně připraven jednoduchý ruční provoz Zásilkovny

Rozhodnutí vlastníka a výsledky jsou v
[plánu modulu](PACKETA_MODULE_AUDIT_2026-10-21.md#schválené-zjednodušení-od-vlastníka--21-10-2026).
CZ Z-BOXy, podání pouze přes box, vše vyřizuje Kovo Praha; účet nastaven výše.
Výchozí dopravné 150 Kč měnitelné v administraci; nový samostatný checkbox
u fyzického produktu, kroužky blokované. Lokálně dále opraven widget a
aktuální validace, expediční přehled, oprava/duplicita štítku a potvrzení
storna v Klientu. Žádný API konektor pro založení nebo tracking.
PHPUnit 1 183 / 26 590 PASS; MariaDB backup/restore 190 tabulek PASS,
lokálních 111 migrací aktuálních. UI cena/checkbox uloženy a ověřeny.
Lokálně doprava vypnutá, cena 150 Kč, veřejný klíč uložen, simulace false,
fronta 5 pending / 0 pokusů. Žádný worker/skutečný e-mail či balík.
Změny jsou necommitnuté na `codex/packeta-module-audit-20261021` ve stejném
worktree. Neprovádět nové nasazení/aktivaci; fakturace odložená. Zbývá ověřit
obchodní připravenost účtu, skutečný štítek/podání a poštovní provoz před
pozdější schválenou aktivací.

## Historie auditu a předchozího nasazení

Navazující analýza Zásilkovny 21. 10. 2026 dokončena: plán a výsledky jsou v
[auditu modulu](PACKETA_MODULE_AUDIT_2026-10-21.md), větev
`codex/packeta-module-audit-20261021`, stejný vývojový worktree. Pouze analýza
a dokumentace; neaktivovat dopravu ani skutečné zásilky/e-maily. Výchozí
nasazený kód a doklady o vydání zůstávají níže. Zdrojově zjištěn nesoulad
widgetu `carrierId:czzbox` proti současnému `group:zbox`, chybějící aktuální
validace, expediční přehled Packety, limity balení a náprava štítku/storna.
Audit obsahuje úkoly mimo KIS, oddělení cílového boxu od místa podání,
bezpečný postup pro sdílenou poštovní frontu, API etapu a šest rozhodnutí
vlastníka. Ostrý účet/mapa, CRON ani doručení nebyly v analýze ověřeny.

Nasazeno 21. 10. 2026: číselné řady a účetní kategorie z [PR #160](https://github.com/KovoPraha/evidenceTreninku/pull/160).
Aplikační SHA `1441683ae1ae2bb9da16d8be3af62ce40f35385c`,
[deploy 39609254832](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39609254832)
prošel zálohou 238 tabulek / 2 triggerů, 111 aktuálními migracemi, aktivací a HTTP 200.
Kontrola VS před/po vrátila `unchanged=true`: osm plateb nezměněno; obě
tabulky stálých příspěvkových VS jsou prázdné a zůstaly prázdné. CI výsledného
main i CodeQL zelené; 1 193 testů / 26 739 kontrol a MariaDB 10.3/11.4.
Živě ověřeno finanční menu, sedm řad, náhledy, mapování, audit, ochrana formulářů
a odmítnutí jiné aktivní pozice. Původní VS objednávky `0000000013` zachován,
role Objednávky obnovena. Žádné nastavení, objednávka ani úhrada se při browser
kontrole nezapsaly; mapování z localhostu se nepřenášelo. `uat_schvaleno=false`,
`importovat_krouzky=false`. [Produkční report](SHOP_NUMBER_SERIES_RELEASE_2026-10-21.md)
a [návod](SHOP_NUMBER_SERIES_2026-10-21.md) jsou aktuální. Tento navazující
dokumentační řez nepřidává aplikační změny; následující lokální stavy jsou historie.

Aktuální autorizace 21. 10. 2026 pro číselné řady: vlastník výslovně schválil
push, PR, merge po zelených kontrolách a chráněné produkční nasazení. Starší
lokální omezení tohoto řezu níže je historické. Zachovat všechny existující
VS a příspěvkové rezervace; produkční ověření administrace pouze čtením.
Podrobný průběh vydání je v [plánu číselných řad](SHOP_NUMBER_SERIES_2026-10-21.md).


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 27, "sha256": "12e659d2b66473f008dea04a44cfb68247499b42458374ff296cb61b8c7b4537"} -->
Lokální práce 21. 10. 2026: číselné řady e-shopu RR N KK XXXXX a účetní
kategorie na větvi `codex/shop-number-series-20261021`, worktree
`C:\xampp\htdocs\evidencePavel-number-series-20261021`.
[Plán a stav](SHOP_NUMBER_SERIES_2026-10-21.md) je autoritou pro tento řez.
Vlastník schválil implementaci bez produkčního nasazení; staré VS a stálé VS
příspěvků zachovat. Následující autorizace jiných řezů se na tuto práci nevztahují.
Lokálně dokončeno: administrace v agendě Hospodář a platby, účetní číselník,
mapování s děděním, smíšená řada 9/00, nezařazené 8/00, všechny tři nákupní
cesty a neměnné zařazení položek. Závěrem 1 190 testů / 26 730 kontrol, nový
MariaDB souběh a původní checkout smoke prošly; záloha/obnova 198 tabulek.
Browser ověřil oprávnění, uložení čítače a mapování i audit bez konzolových chyb.
Bez push, merge a nasazení. Lokální náhled je `http://localhost:8921/`;
podrobnosti, limity a historické migrační varování jsou v odkazovaném plánu.

Aktuální autorizace 21. 10. 2026: vlastník schválil commit, push a produkční
nasazení stavů/Zásilkovny/systémových e-mailů. Starší zákaz nasazení níže je
historický. Platí zákaz skutečné pošty při ověřování a odložení fakturace.
Simulace v lokálním configu vypnuta. Začleněno `61ed7385`, kontrakt `.4`,
nové testy 1 178/26 530 a MariaDB záloha/obnova 190 tabulek prošly.
[Aktuální kroky vydání](ORDER_STATUS_EMAIL_PLAN_2026-10-21.md#aktuální-autorizace-vydání-21-10-2026)
jsou nyní autoritou pro tento řez; pokračovat push/PR/CI a chráněným deployem.
Nasazeno 21. 10. 2026: stavy, oprava akcí Zásilkovny a verzovaný editor šesti
systémových e-mailů z [PR #156](https://github.com/KovoPraha/evidenceTreninku/pull/156).
Aplikační SHA `574328421fff748b48f7d744a3ce454b9b50dd1e`,
[deploy 39603396933](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39603396933)
je zelený: záloha 236 tabulek / 2 triggerů, 110 aktuálních migrací a HTTP 200.
PHPUnit 1 178/26 530, CI MariaDB 10.3/11.4 a CodeQL prošly. Živě ověřeny
systémové stavy, editor a syntetický náhled bez uložení a odeslání, seznam
objednávek a fronta. Starší zpráva zachovala obsah; konečná fronta 3 pending,
0 pokusů a 0 sent. Dvě další zprávy jsou z nezávislého testu před aktivací.
Simulace Zásilkovny vypnuta; ostrá doprava také zůstává neaktivní, protože
chybí cena a veřejný klíč. Žádné objednávky ani produkční šablony jsme při
této kontrole neměnili, worker nespouštěli. Fakturace je odložená.
[Plán](ORDER_STATUS_EMAIL_PLAN_2026-10-21.md) a
[produkční report](ORDER_STATUS_EMAIL_RELEASE_2026-10-21.md) jsou aktuální
autoritou; starší zákazy push/deploy a průběžné počty níže jsou historie.
Dokumentační větev `codex/order-status-release-proof-20261021` nepřidává
aplikační změny a nevyžaduje nové nasazení; vývojový worktree zůstává stejný.

Navazující TEST ověření 21. 10. 2026: produkční cyklus změny převodu na
hotovost, příjmu, storna a samostatné vratky byl dokončen na nové objednávce
`KP2610218B7C69C006` za 1 Kč. Konečný stav Stornováno/Vráceno, způsob Hotově,
TEST reference a audit zachovány. Nový TEST produkt #296 / varianta #950
zůstává stažený, sklad 1 → 0 → 1. Skutečné objednávky ani peníze se neměnily;
původní pracovní pozice byla obnovena. [Přesný protokol](ORDER_CASH_REFUND_PRODUCTION_2026-10-21.md)
rozlišuje tuto simulaci od plného UAT a ověření skutečného převodu.

Platební scénář je uzavřený; nečeká na další potvrzení ani vratku. Protokol
byl začleněn v [PR #157](https://github.com/KovoPraha/evidenceTreninku/pull/157),
commit `a0e2bac12cf6818120f2dd5515499bfe5d7dc601`; PHPUnit, MariaDB 10.3/11.4
a CodeQL prošly. [Provozní návod](ORDER_PAYMENTS_2026-10-21.md) obsahuje příjem
i samostatnou vratku. TEST záznamy ponechat pro audit. Tato dokumentační
aktualizace nevyžaduje nový produkční deploy; plné UAT zůstává samostatné.



<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 28, "sha256": "8090b5bd27660a6c4588b746f7e9f1df687237f97b8f645a2525330f337b27f3"} -->
Lokální výsledek 21. 10. 2026: na větvi
`codex/order-status-system-mail-20261021` je připravena oprava Zásilkovny,
oddělené zobrazení systémového a zákaznického stavu a editor šesti existujících
systémových e-mailů s náhledem, historií a verzí uloženou ve frontě.
[Plán a výsledky](ORDER_STATUS_EMAIL_PLAN_2026-10-21.md#úplný-lokální-browser-průchod-21-10-2026)
obsahují dokončený browser nákup/výdej osobního odběru i Z-BOXu, lokální B09
PASS a přesnou kontrolu pěti zpráv ve frontě (5 pending, 0 pokusů, 0 odesláno).
Sklad 10→9→7, oba koncové stavy, odstranění podacího kódu a zachování starší
zprávy po editaci šablony ověřeny. Nová úplná PHPUnit sada: 1 169/26 302, OK;
předchozí MariaDB souběh editorů, záloha/obnova 188 tabulek a 109 migrací platí.
Výběr boxu, štítek, platby a fyzické předání byly syntetické lokální simulace;
reálný dopravce ani doručení pošty tím nejsou ověřeny. Režim Z-BOX demo vyžaduje
výslovný příznak v ignorovaném configu a striktní loopback všech adres.
Pracovní složka: `C:\xampp\htdocs\evidencePavel-order-status-system-mail-20261021`.
Žádný push, merge, deploy ani skutečná rozesílka. Worker nespouštěn; čekající
testovací zprávy nepředávat skutečnému mail transportu. Fakturace je odložená.
Implementační commity jsou `55f43e68` a `690fefd8`. Plán eviduje i navazující
dokumentační PR #154 na `origin/main`, který zatím není do pracovní větve převzat.

## Pravidlo pro větší změny a pokračování po kompaktaci

Na výslovný pokyn vlastníka z 21. 10. 2026 ukládej před větší implementací
konkrétní plán do samostatného souboru v `docs/` a odkazuj na něj z tohoto
handoffu. Průběžně zapisuj rozsah autorizace, pracovní větev/složku,
dokončené kroky, výsledky testů, zbývající práci a přesný další krok.
Před kompaktací nebo předáním stav obnov; chat nesmí být jediným úložištěm
plánu. Po pokračování nejdřív přečti plán a aktuální stav souborů.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 29, "sha256": "33fd314bbafd95b71ba03b51033d20cd6a7dfbb55cebe55085af7673b5bb26d5"} -->
Lokální práce 21. 10. 2026: oprava Zásilkovny, přehled stavů a editor
systémových e-mailů se připravují na větvi
`codex/order-status-system-mail-20261021` v odděleném worktree
`C:\xampp\htdocs\evidencePavel-order-status-system-mail-20261021`.
Podrobný rozsah, průběžné úkoly a odložená rozhodnutí jsou v
[plánu stavů a e-mailů](ORDER_STATUS_EMAIL_PLAN_2026-10-21.md).
Vlastník schválil pouze lokální přípravu a testování; žádný push, merge,
deploy ani skutečná rozesílka. Fakturace je výslovně odložená.



<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 30, "sha256": "e2da765cd113ea5336320473b1963bbc62a7723603e0312633f989d1181194de"} -->
Nejnovější předání: 21. 10. 2026, názvy registračních textů z
[PR #152](https://github.com/KovoPraha/evidenceTreninku/pull/152). Nasazený aplikační
SHA je `f5d6276838239ace6426aa8c326c01a213730a36`,
[deploy 39593524611](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39593524611)
prošel zálohou 234 tabulek / dvou triggerů, 108 aktuálními migracemi a HTTP smoke.
Registrář může upravit **Název souhlasu / informace** a zveřejnit i změnu samotného
názvu. Název se verzovaně ukládá s textem; nové nadpisy používají přihlášky
i historie. Původní potvrzení zachovávají vazbu na původní dokument a název.
Živě bylo ověřeno nové pole na `registration_texts_admin.php?purpose=member_data_notice`;
produkční názvy a texty se při kontrole neměnily. Podrobnosti a návod jsou v
[reportu názvů souhlasů](REGISTRATION_TEXT_TITLES_2026-10-21.md). Plné UAT zůstává otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 31, "sha256": "ff7b8b44374656e7ac2ec12bd542527b5a48aa5c324dff01e9404055b65848e7"} -->
Nejnovější předání: 21. 10. 2026, hotovostní platby objednávek z [PR #150](https://github.com/KovoPraha/evidenceTreninku/pull/150).
Nasazený aplikační SHA je `f813264b16ffd49224bd41a908adc33d9687af88`;
[deploy 39590481900](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39590481900)
prošel ověřenou zálohou, 107 aktuálními migracemi, aktivací a HTTP 200.
Hospodář může současně změnit převod na hotovost a přijmout celou platbu;
objednávka má audit, navazující aktivace a podporuje ruční vratku.
CI: 1 155 testů / 26 040 kontrol, MariaDB 10.3/11.4 a CodeQL.
Postup a hranice ověření jsou v [předání plateb](ORDER_PAYMENTS_2026-10-21.md).
Přihlášená kontrola formuláře byla 21. 10. dokončena: role, přechod na správnou
platbu, volba hotovosti, povinná pole, CSRF a čistá konzole. Platební formulář
nebyl odeslán; následná kontrola potvrdila nezměněný řádek objednávky.
Podrobné ověření proběhlo na navazujícím release `f5d6276`; původní pracovní
pozice byla obnovena. Skutečné ani testovací platby nebyly potvrzovány.
`uat_schvaleno=false`, `importovat_krouzky=false`. Následující předání jsou historická.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 32, "sha256": "afba18c5210d17eed7e9b010b125fcd0b9c15a1fb8824f0ef5d1207aec24c494"} -->
Nejnovější předání: 21. 10. 2026, správa registračních textů a souhlasů z PR
[#148](https://github.com/KovoPraha/evidenceTreninku/pull/148). Nasazený aplikační
SHA je `3c64dc530fa8025854f2cc8be07e74bdc1a51aab`,
[deploy 39588673226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39588673226)
prošel zálohou, 107 aktuálními migracemi a HTTP smoke. Registrář má v běžném
menu **Členové → Registrační texty a souhlasy**: neměnné koncepty, samostatné
zveřejnění, historie a audit autora/času/důvodu. Dosavadní přihláškové snapshoty
i schválené veřejné texty zůstaly zachované. Živý prohlížeč načetl všech pět
typů textů; publikační zápisy se ověřily v odděleném localhostu. Podrobný
[report a návod](REGISTRATION_TEXTS_ADMIN_2026-10-21.md) obsahuje CI, produkční
důkazy a hranice ověření. Plné UAT aplikace zůstává otevřené.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 33, "sha256": "d74aef5730bbb798a30b92d8e0a651f4c37c4323d3eb198f6c1535a313c1089c"} -->
Nejnovější předání: 21. 10. 2026, oprava rychlé přihlášky z PR
[#146](https://github.com/KovoPraha/evidenceTreninku/pull/146). Nasazený aplikační
SHA je `e935950ed5be7181687dadba4b1fc2daf8dd5095`,
[deploy 39585582515](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39585582515)
prošel. Formulář `booking/rychla_prihlaska.php` volal
`shopBankSettingsEffective()` bez načtení její definice a po odeslání zobrazil
obecnou chybu ukládání. Explicitní načtení `includes/shop_bank_settings.php`
je doplněno do rychlé přihlášky i rychlého nákupu bez účtu.
Oba nové testy samostatného načtení před opravou selhaly; po opravě prošlo
1 140 testů / 25 706 kontrol, MariaDB 10.3/11.4 a CodeQL.
[CI výsledného main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39585403375)
je zelené. Deploy ověřil zálohu 233 tabulek, 106 migrací bez čekajících kroků,
aktivaci a HTTP smoke. Po aktivaci byla přihláška Aligátoři
`product_id=247&variant_id=813` načtena v prohlížeči; přihláška, detail produktu,
e-shop a homepage vracejí HTTP 200 bez PHP fatální chyby. Produkční přihláška
ani objednávka nebyla v rámci ověření vytvořena. `uat_schvaleno=false`,
`importovat_krouzky=false`; další plné UAT zůstává samostatné.
Následující předání jsou historické body.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 28, "sha256": "62f009db0b3ae5243ebd40db75990fedc78952a0e9bdcc6af31ee78fc72892c9"} -->
Produkční doplnění administrace: 20. 10. 2026. Sjednocený vzhled a správa produktů, importovaných variant, cen a skladu z PR #140–142 jsou nasazené v release `175f92c7a59294acff7e15fe09cbed258707fa2e`; [deploy 39483597831](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39483597831) prošel. Chrome ověřil přidání a editaci skryté varianty importovaného zboží, ceny, sklad 0 → 2 → 0 s auditem, archivaci konceptu, veřejné skrytí testovacích dat, mobilní navigaci i kontrast. CI: 1 137 testů / 25 679 kontrol, MariaDB 10.3/11.4 a CodeQL. Přesné důkazy a stav testovacích dat obsahuje [produkční report](UNIFIED_ADMIN_SHOP_PRODUCTION_2026-10-20.md). Nejde o schválení plného UAT ani zapnutí plateb, Fio nebo rozesílek. Níže uvedené starší SHA jsou historické body svých částí.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 29, "sha256": "8ef26c7e788ab54484cd9cede4d08921db18a7b98af6a0d2e589880090edad33"} -->
Produkční doplnění: 20. 10. 2026, Europe/Prague, po nasazení hierarchie soupisek.
PR [#138](https://github.com/KovoPraha/evidenceTreninku/pull/138) byl sloučen jako
`4991c91f966eb65852876fd0084dd6ad041e3b69` a tento přesný SHA nasadil
[běh 39472709660](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472709660).
Povinné PHPUnit a MariaDB 10.3/11.4 kontroly nad `main` prošly v
[CI 39472026706](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472026706),
CodeQL v [běhu 39472026146](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472026146).
Deploy ověřil zálohu, 106 aktuálních migrací bez čekajících kroků, aktivaci
release, ochranu klíče archivu a HTTP 200. Samostatný živý test potvrdil HTTP
200 na homepage, HTTP 403 na soukromém klíči a načtení nové administrační
stránky v roli Registrář členů a KIS. První pokus o deploy
[39472178866](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472178866)
skončil po úspěšné aktivaci na síťovém timeoutu bezpečnostního HTTP testu;
opakovaný běh nad stejným SHA dokončil všechny kroky.

Nasazený kód zatím sám nepřiřadil soupisky k nadřazeným skupinám ani nezapnul
opakování nabídek či automatické párování plateb. Živá administrace ukázala
43 soupisek bez skupiny; read-only porovnání starých názvů ukázalo
0 přesných shod a 46 položek bez vazby. Jejich rozhodnutí a časově platné
zařazení je další datový krok. Plné produkční UAT tohoto releasu nebylo
schváleno (`uat_schvaleno=false`). Rozsah a předání popisuje
[implementační protokol](ROSTER_HIERARCHY_IMPLEMENTATION_HANDOFF_2026-10-20.md).

Níže uvedené dřívější produkční doplnění je historický stav před PR #138.


<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 30, "sha256": "0e02b3cd8c54fdf87833609dbc41d095848844dea56bf2d26a5038f2665501cf"} -->
Produkční doplnění: 20. 10. 2026, Europe/Prague

Rodičovská cesta z PR #91 je nasazená včetně ověření 94 migrací. Poslední
aplikační release po opravě příslušenství z PR #92 má SHA
`fd6ccc1584beb3a3266e8147497263cb8a38044f`:
[produkční běh 39402251446](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39402251446)
i [CI 39402250654](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39402250654)
prošly. Rozsah živého ověření a úplný seznam
52 nepropojených účastnických variant uvádí
[produkční report rodičovské cesty](PARENT_JOURNEY_PRODUCTION_2026-10-20.md).
Podrobnosti implementace a syntetického akceptačního testu zachycuje
[lokální předání](PARENT_JOURNEY_2026-10-20.md).

V prohlížeči prošlo přihlášení testovacího rodiče, zobrazení jeho rodiny
a stránka Moje kroužky. Novou žádost o dítě blokuje chybějící platná informace
o zpracování osobních údajů. Všech 52 kontrolovaných účastnických variant
správně brání nákupu bez návazností. Současně existuje 26 zveřejněných programů
a 74 aktivních nabídek se soupiskami: scházejí vazby importovaných variant,
platný souhlas se storno podmínkami všech 74 nabídek a potvrzení jejich
neomezené kapacity.
Pumptrack má rozporné ceny, Točňáci 1× týdně nevyřešený výběr dne
a Kunratice neúplný čas / rozdělení věkových skupin.

Úplný produkční průchod novou registrací, platbou a zařazením do soupisky
ani doručení e-mailů zatím nejsou ověřené. Fio, Stripe a SumUp se nezapínaly
a skutečné produktové vazby se neměnily. Lokální sada po opravě příslušenství
v PR #92: **1 019 testů / 23 532 kontrol**, bez selhání a chyb.
Po posledním deployi prohlížeč ověřil správné rozlišení Triček / Uskladnění
od kroužku Aligátoři. Veřejná prezentace TEST programu je koncept;
rodičovský katalog jej nenabízí. Pozitivní produkční nákup
nebyl dokončen.

Následující původní stavový přehled je **historický snapshot z 11. 10. 2026**,
včetně SHA, CI a produkčních výsledků. Nepopisuje aktuální změny ani
nepotvrzuje současný produkční stav.

Tento soubor je autoritativní stavový rozcestník. Historické audity, předávací
záznamy a implementační prompty zachycují stav v datu svého vzniku a nesmí se
používat jako důkaz aktuální verze. Před každou novou prací má přednost čerstvý
`git fetch`, větev `origin/main`, aktuální GitHub Actions a skutečný kód.

## GitHub a produkce

- Repozitář: <https://github.com/KovoPraha/evidenceTreninku>
- Výchozí větev: `main`
- Stav vzdálené větve `origin/main` při této kontrole:
  `16b7d4d60883f3f4f655c097339339c68c1be07d`
- Otevřené pull requesty při této kontrole: žádné
- Produkční aplikace: <https://kis.kovopraha.cz/>
- Poslední ověřené nasazení: GitHub Actions běh
  [`37886677875`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886677875)
  nasadil přesně commit `16b7d4d60883f3f4f655c097339339c68c1be07d`.
- Nasazení vytvořilo a ověřilo databázovou zálohu, připravilo úplný release,
  aplikovalo migrace, aktivovalo kód a dokončilo HTTP smoke test.
- Po nasazení byly z prohlížeče ověřeny domovská stránka, e-shop, veřejný
  rozvrh tréninků, klubový kalendář, velodrom a přihlášení. Žádná z těchto
  cest neobsahovala fatální chybu ani chybu či varování v konzoli.
- Veřejná domovská stránka a bezpečný vstup k veřejnému profilu po nasazení
  odpovídají HTTP 200 a posílají nonce CSP bez povolených inline skriptů.
  Soubor `var/deployment.json` není veřejný a správně odpovídá HTTP 403; důkaz
  release se proto čte z chráněného workflow, nikoli z veřejné URL.

Publikování tohoto dokumentu vytvoří novější dokumentační commit na `main`, ale
nemění nasazený aplikační commit. Přesné aktuální SHA `main` se proto vždy čte
pomocí `git fetch --prune origin` a `git rev-parse origin/main`, nikoli opisem z
dokumentu. Samotný push ani merge do `main` produkci nemění. Produkční nasazení
je vždy samostatný ručně spuštěný workflow podle
[`NASAZENI.md`](NASAZENI.md).

Bezpečnostní nastavení repozitáře bylo 8. 10. 2026 zpřísněno: je zapnuté
secret scanning, push protection, Dependabot alerts i automatické bezpečnostní
aktualizace. GitHub CodeQL default setup běží v rozšířeném režimu pro Actions a
JavaScript/TypeScript; první běh
[`37764312992`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37764312992)
prošel bez otevřeného nálezu. PHP závislosti navíc kontroluje `composer audit`
v hlavním CI jobu.

## Poslední automatické ověření

GitHub Actions běh
[`37886667244`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886667244)
nad aktuálním `origin/main` a současně nasazeným commitem
`16b7d4d60883f3f4f655c097339339c68c1be07d` prošel v tomto rozsahu:

- PHPUnit na PHP 8.2: **877 testů / 11 995 kontrol**;
- integrační smoke na MariaDB 10.3: úspěch;
- integrační smoke na MariaDB 11.4: úspěch;
- kontrola Composer konfigurace: úspěch.

CodeQL běh
[`37886667406`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886667406)
nad stejným commitem prošel pro GitHub Actions i JavaScript/TypeScript.

Migrační katalog obsahuje 84 verzovaných PHP migrací včetně bezpečnostních
migrací připravených v pracovní větvi a zmrazený legacy baseline 2.20.2.
Aktuální zálohovací ownership kontrakt zdrojového kódu je `2026-10-08.1`.
Počet souborů není důkazem stavu konkrétní databáze; ten se na každé stanici
ověřuje pomocí `php bin/migrate.php --check --json` s nastaveným `APP_HOST`.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 34, "sha256": "fee6a0cf9da792c064be3b70afe9e45e484a17c8fa9d56cc46da0dc7280b1d57"} -->
Nejnovější předání: 20. 10. 2026, zbývající administrační formuláře z PR [#144](https://github.com/KovoPraha/evidenceTreninku/pull/144). Nasazený aplikační SHA je `246dee2a4df5dc3152c1a769a9af128b87a91092`, [deploy 39496342888](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39496342888) i živé ověření prošly. Navazujte podle [reportu formulářů](REMAINING_ADMIN_FORMS_2026-10-20.md): společné styly starších editorů, zelené ukládání, funkční popisky, kořenové cesty hlavičky a zachování rozepsaného tréninku při chybějící soupisce. Lokálně 1 138 testů / 25 708 kontrol; 105 adres v osmi rolích, syntetické zápisy, mobil a tmavý režim. Produkčně osm stránek a přepnutí pracovní pozice z vnořeného formuláře. B30 zůstává PARTIAL, plné UAT není schválené. Následující předání jsou historické body.

Nejnovější doplnění: 20. 10. 2026, sjednocená administrace a správa e-shopu z PR #140–142. Release `175f92c7a59294acff7e15fe09cbed258707fa2e` má úspěšný [deploy 39483597831](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39483597831) a produkční browser ověření variant, cen, skladu, archivace konceptu a společného vzhledu. Navazujte podle [produkčního reportu](UNIFIED_ADMIN_SHOP_PRODUCTION_2026-10-20.md), který uvádí také ponechanou skrytou testovací variantu se skladem 0 a archivovaný testovací koncept. Plné UAT zůstává samostatně otevřené. Níže uvedené starší SHA jsou historické body svých částí.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 35, "sha256": "c28906879acf5920c3fafc8ba1557fd8f1142da6a1ff3246131f68f310767402"} -->
Produkční doplnění: 20. 10. 2026, Europe/Prague. Hierarchie skupin a soupisek,
časové členství, sjednocené cílení tréninků a akcí, opakované nabídky kroužků
a rozdělení rodinných bankovních plateb jsou nasazené z PR
[#138](https://github.com/KovoPraha/evidenceTreninku/pull/138). Přesný aplikační
SHA je `4991c91f966eb65852876fd0084dd6ad041e3b69`;
[deploy 39472709660](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472709660)
prošel zálohou, 106 migracemi bez čekajících kroků, aktivací, ochranou
soukromého klíče a HTTP smoke testem. [CI 39472026706](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39472026706)
ověřilo PHPUnit i MariaDB 10.3/11.4. Živá stránka správy hierarchie se načetla
v roli Registrář. První pokus o deploy skončil po aktivaci na síťovém timeoutu
runneru; druhý běh stejného SHA dokončil celý protokol.

**Další krok je datové zařazení, nikoli opakovaný import osob:** 43 živých
soupisek zatím nemá skupinu a read-only mapování starých skupin/podskupin
ukazuje 0 přesných shod a 46 položek bez vazby. V administraci je třeba
založit cílové skupiny, ověřit každé zařazení a použít náhled dopadu;
historické tréninky a přihlášky se nepřepisují. Generátor nových nabídek,
automatické bankovní párování a plné UAT zůstávají vypnuté.
Podrobný postup je v
[předání hierarchie](ROSTER_HIERARCHY_IMPLEMENTATION_HANDOFF_2026-10-20.md).

Následující doplnění je historický stav před PR #138.


<!-- /archive -->

<!-- archive {"source": "docs/HANDOFF_CURRENT.md", "part": 36, "sha256": "f8f08b4d60601002ca734c052d0ecec9003652c0d863230ebd460fb633f55261"} -->
Produkční doplnění: 20. 10. 2026, Europe/Prague

Aktuální důkazy nasazení a prohlížečového ověření shrnuje
[PARENT_JOURNEY_PRODUCTION_2026-10-20.md](PARENT_JOURNEY_PRODUCTION_2026-10-20.md).
Rodičovská cesta z PR #91 prošla nasazením a ověřením 94 migrací. Poslední
aplikační release včetně opravy příslušenství z PR #92 je
`fd6ccc1584beb3a3266e8147497263cb8a38044f`:
[deploy 39402251446](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39402251446)
a [CI 39402250654](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39402250654)
prošly. Lokální implementační a akceptační podrobnosti
zůstávají v [původním předání](PARENT_JOURNEY_2026-10-20.md).

Produkční prohlížeč potvrdil přihlášení testovacího rodiče, existující rodinu
a stránku Moje kroužky. **Úplná cesta nové registrace až do soupisky zatím
ověřena není.** Novou žádost o dítě blokuje chybějící platná informace
o zpracování osobních údajů. Všech 52 zkontrolovaných účastnických variant
je veřejně viditelných, ale čeká na propojení; přesné produktové identifikátory
jsou v novém reportu. Existujících 26 programů a 74 nabídek se soupiskami
není třeba plošně zakládat znovu: všech 74 nabídek hlásí chybějící platný
souhlas se storno podmínkami
a všude je nyní neomezená kapacita. Je třeba rozhodnout skutečné vazby
a nastavení, včetně rozdílných cen Pumptracku a termínů Točňáků / Kunratic.

Fio, Stripe a SumUp se nezapínaly. Skutečné produktové vazby nebyly měněny.
Lokální sada po opravě příslušenství v PR #92 prošla:
**1 019 testů / 23 532 kontrol**. Doručení e-mailu ani skutečná platba
se tím nepotvrzují. Po posledním deployi jsou Trička a Uskladnění správně
bez blokace na program; Aligátoři zůstávají blokováni kvůli chybějícím vazbám.
Syntetický testovací program má připravenou nabídku, ale veřejná prezentace
TEST programu je koncept; rodičovský katalog jej nenabízí. Pozitivní produkční nákup proto
nebyl dokončen.

Níže je **historický bod předání z 11. 10. 2026**. Jeho SHA, počty testů,
produkční UAT a stav nasazení nejsou aktuálním důkazem současného provozu.

Tento dokument je stabilní vstupní bod pro další počítač nebo vývojáře.
Autoritativní zdroj je vždy vzdálená větev `origin/main` repozitáře
<https://github.com/KovoPraha/evidenceTreninku>. SHA uvedené níže je kontrolní
snapshot z data aktualizace, nikoli náhrada za nový `git fetch`.

## Ověřený bod předání

| Položka | Hodnota |
|---|---|
| Větev | `main`; přesné aktuální SHA zjistí nový clone pomocí `git rev-parse origin/main` |
| `origin/main` při kontrole | `16b7d4d60883f3f4f655c097339339c68c1be07d` |
| Nasazený aplikační commit | `16b7d4d60883f3f4f655c097339339c68c1be07d` |
| Otevřené pull requesty | žádné při kontrole 11. 10. 2026 |
| CI aktuálního `main` | [běh 37886667244](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886667244), úspěch |
| CI nasazeného aplikačního commitu | [běh 37886667244](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886667244), úspěch |
| CodeQL nasazeného commitu | [běh 37886667406](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886667406), Actions a JavaScript/TypeScript úspěch |
| Produkční deploy | [běh 37886677875](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37886677875), úspěch, `uat_schvaleno=true` |
| Obnovení UAT účtů a dat | [běh 38093332413](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093332413), úspěch, okno do 12. 10. 2026 20:00 |
| UAT připravenost | [běh 38093377833](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093377833), `ready=true`, 10/10 oblastí |
| Produkční invarianty | [běh 38093408270](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093408270), 16/16 bez porušení |
| Obnova zálohy | [běh 37701691548](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37701691548), 195 tabulek a 2 triggery |
| Produkční fronta zpráv | [běh 37606107788](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37606107788), úspěch |
| CodeQL default setup | [běh 37764312992](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37764312992), Actions a JavaScript/TypeScript bez otevřeného nálezu |
| Produkce | <https://kis.kovopraha.cz/> |

UX navigace, kalendářů, e-shopu a pracovních přehledů je popsána v
[`UX-NAVIGACE-A-KALENDARE-2026-10-08.md`](UX-NAVIGACE-A-KALENDARE-2026-10-08.md).
Nová stanice musí před další změnou ověřit aktuální SHA a poslední produkční
běh; stavové hodnoty v tomto dokumentu se po každém release aktualizují
samostatným dokumentačním commitem.

CI nad aplikačním commitem ověřilo 877 testů / 11 995 kontrol a MariaDB 10.3 i
11.4. Produkce běží na tomto commitu; dokumentace může být na `main` novější.
Po deployi prošla z prohlížeče domovská stránka, e-shop, veřejný rozvrh,
klubový kalendář, velodrom a přihlášení bez fatálních chyb a bez chyb či
varování v konzoli. Databázové invarianty jsou zelené. Poslední deploy má
`uat_schvaleno=true`; nové časově omezené UAT okno bylo schváleno a ověřeno do
12. 10. 2026 20:00 Europe/Prague. Po jeho skončení je nutné testovací účty a
data deaktivovat auditovaným workflow.

Automatický Fio import je dočasně vypnutý. Workflow zůstává jen ručně
spustitelné a produkční `FIO_IMPORT_ENABLED` má zůstat `false`, dokud vlastník
znovu neschválí token, účet a provozní dohled.

## Nová stanice: čisté převzetí

```powershell
cd C:\xampp\htdocs
git clone https://github.com/KovoPraha/evidenceTreninku.git evidencePavel
cd evidencePavel
git fetch --prune origin
git switch main
git pull --ff-only origin main
git rev-parse HEAD
git rev-parse origin/main
```

Poslední dva příkazy musí vrátit stejné SHA. Potom spusťte
`PRIPRAVIT_LOCALHOST_TESTOVANI.cmd`. Skript připraví ignorovaný `config.php`,
oddělenou lokální MariaDB na portu 3308, migrace a syntetická demo data. Pro
další starty slouží `START_LOCALHOST_TESTOVANI.cmd`.

## Existující clone: bezpečná synchronizace

Nejdřív zjistěte, zda stanice neobsahuje rozpracovanou práci:

```powershell
git status --short --branch
git fetch --prune origin
git branch --show-current
git rev-list --left-right --count HEAD...origin/main
```

Pokud je pracovní strom čistý a lokální `main` nemá vlastní commity:

```powershell
git switch main
git pull --ff-only origin main
```

Pokud jsou přítomné lokální změny nebo vlastní commity, nepoužívejte force,
reset ani přepis souborů. Nejdřív práci uložte do samostatné větve a teprve
potom synchronizujte `main`. Cizí rozpracované změny se nesmí přidat do nového
commitu jen proto, že leží ve stejném adresáři.

## Zahájení nové práce

```powershell
git fetch --prune origin
git switch -c codex/kratky-popis origin/main
```

Před commitem zkontrolujte změněné soubory a spusťte přiměřené testy. Úplná
základní brána je:

```powershell
composer install
composer validate --strict
composer test
$env:APP_HOST='localhost'
php bin/migrate.php --check --json
git diff --check
```

Nová migrace musí být nový neměnný soubor v `migrations/`. Již přijatá migrace
se neupravuje. Pokud přidává tabulku vlastněnou aplikací, musí se současně
aktualizovat zálohovací ownership kontrakt v `bin/db-backup.php` a jeho testy.

## GitHub pracovní postup

`main` má vynucené aktuální tři CI kontroly, strict aktualizaci větve,
zamítnutí zastaralých review a pravidla platí i pro administrátora. Povinný
počet schválení zůstává dočasně `0`, protože repozitář i organizace mají pouze
jediného člověka s přístupem (`mmmixamarek-source`); hodnota `1` by znemožnila
schválit vlastní pull request. Jakmile bude přidán druhý důvěryhodný reviewer,
zvyšte počet na `1` a zapněte stejného reviewera také pro prostředí
`production`.

1. Pushnout pouze vlastní pracovní větev.
2. Otevřít pull request do `main`.
3. Počkat na PHPUnit a MariaDB 10.3/11.4 kontroly.
4. Před merge znovu ověřit, zda se `origin/main` mezitím neposunul.
5. Sloučit až po zelených kontrolách.
6. Po merge provést `git fetch --prune origin` a ověřit výsledný SHA.

Push ani merge není produkční nasazení. Produkční workflow se spouští ručně a
jen po výslovném rozhodnutí podle [`NASAZENI.md`](NASAZENI.md).

## Co není v GitHubu

- `config.php` a jakákoli tajemství;
- lokální nebo produkční databáze a obnovovací dumpy;
- skutečné osobní údaje, importy a přílohy;
- lokální outboxy, session a cache;
- `vendor/`, který obnoví Composer podle `composer.lock`.

Tyto výjimky jsou bezpečnostní hranice, nikoli chybějící část synchronizace.

## Kde hledat aktuální informace

- stav GitHubu, produkce a posledních oprav: [`CURRENT_STATE.md`](CURRENT_STATE.md);
- dokumentační rozcestník: [`README.md`](README.md);
- lokální instalace: [`localhost-testovani.md`](localhost-testovani.md);
- produkční nasazení: [`NASAZENI.md`](NASAZENI.md);
- produkční UAT: [`PRODUKCNI-UZIVATELSKE-TESTOVANI.md`](PRODUKCNI-UZIVATELSKE-TESTOVANI.md);
- pravidla migrací: [`../migrations/README.md`](../migrations/README.md).

Datované dokumenty jako `HANDOFF_2026-08-29.md`, auditní zprávy a implementační
prompty jsou historické záznamy. Při rozporu nemají přednost před aktuálním
kódem, `origin/main`, CI ani tímto dokumentem.

<!-- /archive -->

<!-- archive {"source": "docs/CURRENT_STATE.md", "part": 31, "sha256": "b5d98be7780f85fa8ff4225899355842206608a36902dbf3f6594ef3cf1c78e3"} -->
## Funkční stav po změnách z 9. 10. 2026

Pull requesty
[#34](https://github.com/KovoPraha/evidenceTreninku/pull/34),
[#35](https://github.com/KovoPraha/evidenceTreninku/pull/35),
[#36](https://github.com/KovoPraha/evidenceTreninku/pull/36),
[#38](https://github.com/KovoPraha/evidenceTreninku/pull/38) a
[#39](https://github.com/KovoPraha/evidenceTreninku/pull/39),
[#53](https://github.com/KovoPraha/evidenceTreninku/pull/53) a
[#55](https://github.com/KovoPraha/evidenceTreninku/pull/55) jsou sloučené do
`main`. Aktuální release mimo jiné obsahuje:

- srozumitelnější registraci a práci s heslem;
- předletovou kontrolu klubové akce před otevřením přihlašování;
- dvoukrokové ruční založení sportovce;
- bezpečné opakování nebo návrat při nedostupné platební bráně;
- auditované odebírání pracovních pozic a aktivaci/deaktivaci účtů;
- povinnou vazbu plánovaného tréninku na soupisku, nebo výslovné označení
  interního tréninku bez účastníků;
- potvrzení účasti na tréninku rodičem či sportovcem a přehled odpovědí pro
  trenéra;
- zachování vazeb na soupisky při kopírování týdne;
- opravené produkční spouštění fronty zpráv soupiskám přes neveřejný PHP
  bootstrap;
- opravy druhé vlny testerových bodů a pravdivé zobrazení neomezené kapacity
  ve zrychlené přihlášce;
- centralizované a validované ukládání souborů mimo veřejný webroot;
- jednorázové časově omezené odkazy pro veřejný přístup k profilu místo
  přímého přenosu interního identifikátoru;
- limity těla Stripe a SumUp webhooků, fail-closed ověření SumUp odpovědi,
  transakční zápisy a odstranění runtime DDL z obsluhy požadavků;
- nonce CSP pro inline skripty a styly a zúžený přístup k servisním endpointům.
- opravy druhé iterace prohlížečového UAT: bezpečný přechod mezi účtem
  sportovce a rodiče, funkční našeptávač poplatků, QR fallback, lepší mobilní
  správa trenérů, filtrování a stránkování administrativních seznamů a
  idempotentní lokální demonstrační data.

Produkční běh fronty zpráv
[`37606107788`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37606107788)
nad commitem `623e161` skončil úspěšně. Workflow je naplánovaný každých pět
minut a lze jej spustit také ručně.

Podrobný uživatelský dopad testerových oprav popisuje
[`UAT-OPRAVY-2026-10-07.md`](UAT-OPRAVY-2026-10-07.md).

Navazující UX release sjednocuje veřejné akce a kalendář, přidává skutečný
měsíční rozvrh tréninků, hierarchickou navigaci e-shopu, kratší anonymní
nákupní cestu a prioritní přehledy rodiče a trenéra. Rozsah a ověřovací hranice
jsou popsány v
[`UX-NAVIGACE-A-KALENDARE-2026-10-08.md`](UX-NAVIGACE-A-KALENDARE-2026-10-08.md).

## Důležitá provozní hranice

Poslední deploy má `uat_schvaleno=true`, což označuje schválení přesného
commitu pro řízené produkční UAT, nikoli neomezené povolení zápisů. Read-only
kontrola připravenosti
[`38093377833`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093377833)
potvrdila `ready=true` ve všech deseti oblastech: release, rodiče, děti,
správce, TEST data, technické vlastnictví, Stripe sandbox, banka, inbox i
úklidové okno. Časově omezené účty a data byly předtím idempotentně obnoveny
během
[`38093332413`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093332413).
Schválené okno končí 12. 10. 2026 ve 20:00 Europe/Prague. Reálné e-maily,
bankovní pohyby a provozní účty se používají jen v rozsahu schváleného scénáře
podle
[`PRODUKCNI-UZIVATELSKE-TESTOVANI.md`](PRODUKCNI-UZIVATELSKE-TESTOVANI.md).

Navazující read-only kontrola databázových invariantů
[`38093408270`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/38093408270)
skončila `ok=true`: 16/16 kontrol bez porušení. Deploy před aktivací vytvořil
ověřenou komprimovanou zálohu 196 tabulek a 2 triggerů mimo webroot.

Obnova poslední generace produkční zálohy v izolované MariaDB byla ověřena
během [`37701691548`](https://github.com/KovoPraha/evidenceTreninku/actions/runs/37701691548):
195 tabulek a 2 databázové triggery.

Fio import je od 7. 10. 2026 záměrně provozně pozastavený. Automatický plán byl
odstraněn; kód zůstává připravený pro budoucí ruční obnovení po samostatném
schválení read-only tokenu a provozního postupu.

## Převzetí práce na jiné stanici

Aktuální postup je v [`HANDOFF_CURRENT.md`](HANDOFF_CURRENT.md). Základní pravidla:

1. vždy začít `git fetch --prune origin`;
2. ověřit čistý pracovní strom a shodu lokálního `main` s `origin/main`;
3. novou práci založit z čerstvého `origin/main` na větvi `codex/<téma>`;
4. nemíchat do commitu `config.php`, tajemství, produkční data, lokální importy
   ani cizí rozpracované změny;
5. změnu dostat do `main` přes pull request a zelené kontroly;
6. produkční deploy považovat za samostatné, výslovně schválené rozhodnutí.

## Autorita dokumentace

Pro pokračování ve vývoji platí toto pořadí:

1. skutečný `origin/main`, migrace, testy a workflow;
2. tento stavový soubor a [`HANDOFF_CURRENT.md`](HANDOFF_CURRENT.md);
3. provozní runbooky, zejména [`NASAZENI.md`](NASAZENI.md);
4. tematické dokumenty k jednotlivým funkcím;
5. datované audity, staré handoffy, roadmapy a implementační prompty pouze jako
   historický kontext.

Starší soubory nebyly mazány, protože zachovávají rozhodovací a auditní stopu.
Jejich stará SHA, počty testů a tvrzení typu „plánováno“ nejsou aktuálním
stavem, pokud jsou v rozporu s výše uvedenými autoritami.

<!-- /archive -->


Původní vývojový kontext: [CLAUDE_HISTORY.md](CLAUDE_HISTORY.md).


## Stav před vydáním #314 — 5. 11. 2026

- **Živé vydání:** `504fd69a415488bbd4c4039e78311978a44f888c`,
  [deploy 42019877235](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42019877235) SUCCESS.
  Vydání #312 zachovává opravy #308; samostatný hostingový spouštěč používá kanonický Fio import.
  [Protokol](verification/fio-followup-20261105/RESULTS.md), [porovnání](verification/fio-followup-20261105/release-comparison.json); audit 42021224333 potvrdil živé SHA/flags.
  Log aktivace dokládá nový CLI soubor; vlastní cron/worker je mimo webroot. Nejde o úplnou hash inventuru.
- **Ověření:** všech 11 kontrol #312 PASS, sloučený strom shodný s ověřeným.
  Linux i deploy 2029 testů / 38953 assertions bez skipů; MariaDB 10.3/11.4, PHPStan/styl PASS.
  Cílené Fio 35/233 PASS, HTTP před/po 57/57; ruční status nevytvářel heartbeat. Karta CZK ověřená při aktivaci.
  Přihlášené platební UI UAT a skutečná úhrada NOT RUN v této vlně; heslo/T07 vynechané.
- **Záloha a schéma:** čerstvá záloha vydání, 347 tabulek / 2 triggery;
  [izolovaná obnova 42020816687](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42020816687) PASS včetně počtů všech tabulek.
  SHA-256 `897e4bd44e37da88caa0fae427175ccb3d36e243a5db5c09f61a239a59d2c33e`.
  Schéma current / pending [], migrační ledger 150; dosavadní variabilní symboly zachované.

## 5. 11. 2026 – schválené vydání BAR do KIS

PR #306 sloučen a modul nasazen po výslovném souhlasu vlastníka. [Protokol](verification/bar-release-20261105/RESULTS.md) dokládá všech 11 kontrol, Linux 2203/41286, úplnou skutečnou obnovu 357 tabulek a 4341 souborů, HTTP 71/71 před a 77/77 po vydání a čtecí Chrome tří pracovních kontextů. Původní vydání ad09174e zachované ve společném základu, živý kód 76bf0370, deploy 42084130988; konfigurace/integrační flags beze změny, ledger 152 → 159. Skutečný katalog, fotografie a lucka dosud nepřevedené, starý BAR bez přesměrování, lidská a účetní přejímka otevřené.


## 6. 11. 2026 — ranní kontrola převedena na server

[Převod a důkazy](verification/membership-morning-server-release-20261106/RESULTS.md).

<!-- archive {"source": "docs/CURRENT_STATE.md@before-server-morning-setup-20261106", "part": 0, "sha256": "e6ca81826994978d2d4302cd1d3222f3f9256b7e83147bf97406c16613b0f5ad"} -->
# Aktuální stav projektu

Aktualizováno 6. 11. 2026 (Europe/Prague), po nasazení a ověření hostingového plánu členství. Další kroky vede jediný [registr práce](WORK_PLAN_CURRENT.md).

- **[Pracovní upozornění nasazená a minutový běh aktivní](verification/staff-notifications-release-20261106/RESULTS.md):** PR #330, produkční zvoneček, přesný odkaz a přečtení/nepřečtení ověřeny. Tři žádosti × šest účtů = 18 upozornění a 18 e-mailů přijatých transportem; další běhy bez duplikace či chyb. Vlastník 6. 11. [potvrdil přijetí zprávy do schránky](verification/membership-copy-wip-20261106/RESULTS.md); P01 splněné v tomto rozsahu, nejde o potvrzení všech 18 doručení. Čtecí dohled: staff-notifications-production.yml / status.
- **[Omluvenky a náhrady již nasazené a znovu ověřené](verification/makeup-audit-20261106/RESULTS.md):** 6. 11. prošlo 22 testů / 139 assertions, 23 HTTP scénářů a skutečný místní browser (omluva, čekání na docházku, rezervace a storno s vrácením nároku). Mobilní zobrazení a uložená historie PASS. Bez nové chyby či opravy, není potřeba další nasazení. Zápisy pouze na oddělených syntetických datech; přihlášené produkční UAT se nyní neprovádělo.
- **[Denní členství převedeno na hosting a ověřeno](verification/membership-scheduler-20261106/RESULTS.md):** #341 nasazeno, vlastní spouštěč v minutovém cronu aktivní; denně **05:23 UTC (06:23 CET / 07:23 CEST)**. Přirozené tiky 15:18:02, 15:20:04 a 15:21:02 UTC, poslední odstup 58 s; dnešní úspěšné zpracování 13:05:33 UTC se neopakovalo. GitHub schedule false, APPLY/MAIL i soukromá automatizace/pošta true. Časová brána UTC/DST, retry a souběh PASS v testech; příští ranní běh zatím nelze doložit. Skutečné P05/P07 a export P06 zůstávají odložené.
- **[Klubové tarify #316 nasazené](verification/membership-catalog-release-20261105/RESULTS.md):** více disciplín za jednu cenu, měsíční/roční interval a formulář fakturačních údajů.
  **Závodní tým schválený a zveřejněný za 2200 Kč měsíčně:** produkt 297 / varianta 951, kategorie Členství v klubu, skupina 86 → MTB 87 / Silnice 88 / Dráha 89. [Produkční kontrola 6. 11.](verification/racing-team-status-20261106/RESULTS.md) potvrdila aktivní tarif a funkční odkaz ke sjednání.
  Fakturační údaje TJ KOVO jsou uložené. Sjednání vyžaduje klubem ověřenou vazbu zákazníka na sportovce; použitý účet ji nemá. Skutečné dokončení závazku, platba a PDF pro tento produkt nebyly tímto čtecím průchodem ověřeny.
  Historické vydání #316 `ad09174e`, deploy `42076138376` SUCCESS; Linux 2064/39368, obě MariaDB matice a 11 kontrol PASS. Platby/VS a Fio/SumUp zachované; automatizace a pošta zapnuty následně. [Oprava členských popisků #340 nasazena a ověřena](verification/membership-copy-release-20261106/RESULTS.md): katalog/detail členství správně mluví o tarifu; cena i sjednání zachované.

- **BAR → KIS: katalog, přístupy i doména převedené:** [Protokol B7](verification/bar-cutover-20261106/RESULTS.md), import `42128255522` a nezávislý status `42128603361` PASS. Přesně 68 produktů / 5 kategorií / 51 fotografií, při převodu zásoby a historie nula. Pouze lucka jako obsluha s původním heslem; jediný schválený správce má explicitní vlastní spotřebu. Úplná obnova KIS `42126301391` a 500 původních BAR souborů `42130849719` PASS. Přepnutí `42131182982` a status `42131378682`: 44 HTTP kontrol; aliasy 14/14 i přihlášený Chrome PASS. Pět původních produkčních workflow pozastaveno. [Technická provozní přejímka](verification/bar-acceptance-20261106/RESULTS.md) v prohlížeči nad syntetickou DB PASS: prodeje, čekající platby, kelímky, storna, uzávěrka −5 Kč a vlastní spotřeba podle grantu. **[Nabídka 1 / Bar KOVO – základní nabídka zveřejněná, vydání 1](verification/bar-menu-publication-20261106/RESULTS.md)**: 45 produktů a 45 veřejných fotografií, anonymní HTTP i staré menu → KIS PASS. Publikace neotevřela kasu ani nezaložila zásoby. Skutečný login Lucky, první zásoby/kasa, lidská finanční přejímka a účtování BAR zbývají podle [session handoffu](SESSION_HANDOFF_BAR_2026-11-06.md).

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** karta pro 223 aktivních produktů / nové objednávky, 8 starých plateb zachováno.
  **[Fio hostingový plán ověřený](verification/fio-followup-20261105/RESULTS.md):** dva skutečné importy, všech 45 pohybů bez shodného VS. Žádné vynucené přiřazení; skutečná placená úhrada stále nedoložená.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. zaznamenal 30 aktivních trenérských účtů, 29 bez rozsahu; po nasazeném #314 to neblokuje zápis ani zastupování. Soukromé profily mají samostatná práva.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Poslední doložené nasazení:** `c55b1615885c9e8753bb334d95f06119022963cd`, [deploy 42240723957](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42240723957) SUCCESS, 6. 11. v 16:14 CET; [hostingové členství #341](verification/membership-scheduler-20261106/RESULTS.md). Popisky #340 i upozornění zachované; následné předání samo vydání nemění.
  Historické BAR vydání `76bf0370a06e0ab80bab5ee9af1815835ac24efc`, deploy `42084130988`: [protokol](verification/bar-release-20261105/RESULTS.md), shoda otestovaného a sloučeného stromu; členství #316 a předání #317 zachované.
- **Ověření aktuálního vydání:** všech 11 kontrol #341 PASS; Linux CI i deploy 2290 testů / 42246 assertions, MariaDB 10.3/11.4, PHPStan/styl/CodeQL PASS. Nasazené hashe workeru/služeb ověřené, skutečný minutový cron i čtecí kontroly před/po PASS. Produkční UI se touto opravou neměnilo; přihlášený Chrome #340 je předchozí důkaz.
  HTTP vydání před 71/71, po 77/77; přihlášený Chrome Finance/Správa baru/Obsluha i následný skutečný katalog PASS. Přihlášení lucky a skutečná barová platba NOT RUN.
  [Doklad aktuálního vydání](verification/membership-scheduler-20261106/release-comparison.json): přesné SHA, shodný otestovaný/sloučený strom a hash konfigurace/integrační flags před/po; import/UAT false. Čtecí audity 42240286470/42241933037 PASS. [Předchozí popisky #340](verification/membership-copy-release-20261106/RESULTS.md) zůstávají zachované.
- **Záloha a schéma:** [úplná izolovaná obnova 42080871410](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42080871410) PASS: 357 tabulek / 2 triggery a 4341 existujících souborů včetně konfigurace a příloh.
  [Aktuální DB záloha](verification/membership-scheduler-20261106/deploy-summary.json): 387 tabulek / 2 triggery již před aktivací, hash ověřen; obnova této nové zálohy NOT RUN. Tři předchozí generace obnoveny PASS v běhu 42224275796, [důkaz](verification/autonomous-p01-p14-20261106/restore-evidence.txt). Schéma current / pending [], 8 dosavadních VS zachovaných. [Předchozí obnova 42085710492](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42085710492) PASS.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu. Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena. Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace při vydání #341:** Fio import/auto-confirm a SumUp true; Stripe/Velocota false, Packeta nedefinovaná; kontrolované flags i hash configu před/po shodné. Znovu ověřen pouze hostingový plán členství; ostatní crony se nepřeinstalovaly.
  Dva skutečné importy PASS; redundantní GitHub plán vypnutý repozitářovou proměnnou, ruční spuštění zachované.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.

[Převzetí](HANDOFF_CURRENT.md) · [Historie](CHANGELOG-PROVOZ.md) · [Dokumentace](README.md)
<!-- /archive -->


<!-- archive {"source": "docs/CURRENT_STATE.md@before-membership-morning-audit-20261107", "part": 0, "sha256": "62e46c83af729cb962a3ddcc68385f432dc65e2b2f3e52ae9187dc9dd0f3f479"} -->
# Aktuální stav projektu

Aktualizováno 7. 11. 2026 (Europe/Prague) po nasazení dokladů jednorázových objednávek; starší provozní body mají vlastní datované důkazy. Otevřené úkoly: [registr práce](WORK_PLAN_CURRENT.md); [úplný katalog](PLAN_CATALOG.md). P11: [klubové ceny / plán](MEMBER_PRICING_READ_PERFORMANCE_2026-11-07.md) sloučené v #358, bez dalšího deploye.
- **P07 N1/N2 NASAZENO / ZAPNUTO:** [protokol](verification/shop-document-automation-20261107/RESULTS.md), #355 / `9460ee76`, deploy 42362258878 SUCCESS. 2337 testů / 43257 assertions, 11 CI PASS; migrace current, původní VS beze změny. Pověření 1 / vystavovatel TJ KOVO 1 aktivované během 42362688999. Import/UAT flag false; záloha 387 tabulek / 2 triggery ověřená. Status 42362771928 PASS: přirozený tick 10:13:03 UTC, fronta/chyby 0. Skutečné doručení nového PDF do schránky neověřené.
- **ROLE01-MOB rozpracováno:** [mobilní karty / plán](ACCESS_OVERVIEW_2026-11-07.md), implementace/CI/merge #361 (`3b37e053`) hotové; schválený deploy a nový čtecí Chrome zbývají. **ROLE01 NASAZENO A OVĚŘENO:** [Lidé a přístupy](ACCESS_OVERVIEW_2026-11-07.md), release `ebb8b2e3`, [deploy 42360171293 a přejímka 42360515313](verification/access-release-20261107/RESULTS.md) PASS. 2325 testů / 42966 assertions, skutečné formuláře 16/16, HTTP 7/7. Všech 46 původních účtů a 82 rolí beze změny; oba nové testovací účty deaktivované a bez oprávnění. Záloha 387 tabulek / 2 triggery ověřená, import false, migrace current / pending [].
- **[Pracovní upozornění nasazená a minutový běh aktivní](verification/staff-notifications-release-20261106/RESULTS.md):** PR #330, produkční zvoneček, přesný odkaz a přečtení/nepřečtení ověřeny. Tři žádosti × šest účtů = 18 upozornění a 18 e-mailů přijatých transportem; další běhy bez duplikace či chyb. Vlastník 6. 11. [potvrdil přijetí zprávy do schránky](verification/membership-copy-wip-20261106/RESULTS.md); P01 splněné v tomto rozsahu, nejde o potvrzení všech 18 doručení. Čtecí dohled: staff-notifications-production.yml / status.
- **[Omluvenky a náhrady již nasazené a znovu ověřené](verification/makeup-audit-20261106/RESULTS.md):** 6. 11. prošlo 22 testů / 139 assertions, 23 HTTP scénářů a skutečný místní browser (omluva, čekání na docházku, rezervace a storno s vrácením nároku). Mobilní zobrazení a uložená historie PASS. Bez nové chyby či opravy, není potřeba další nasazení. Zápisy pouze na oddělených syntetických datech; přihlášené produkční UAT se nyní neprovádělo.
- **[Členství a ranní kontrola bez PC](verification/membership-morning-server-release-20261106/RESULTS.md):** denně **05:23 UTC (06:23 CET / 07:23 CEST)**, hlavní hostingový plán #341 zachovaný. Pozorovatel #346 je instalovaný na 7. 11. od 05:30 UTC; přirozený čekající tick a celý serverový zápis/CI/merge ověřené. Místní úloha PAUSED, GitHub plán účtování false, soukromá automatizace/pošta true. Časová brána a chyby prošly testy; ranní výsledek zatím není doložen v Gitu. Skutečné P05/P07 a export P06 dále odložené.
- **[Klubové tarify #316 nasazené](verification/membership-catalog-release-20261105/RESULTS.md):** více disciplín za jednu cenu, měsíční/roční interval a formulář fakturačních údajů.
  **Závodní tým schválený a zveřejněný za 2200 Kč měsíčně:** produkt 297 / varianta 951, kategorie Členství v klubu, skupina 86 → MTB 87 / Silnice 88 / Dráha 89. [Produkční kontrola 6. 11.](verification/racing-team-status-20261106/RESULTS.md) potvrdila aktivní tarif a funkční odkaz ke sjednání.
  Fakturační údaje TJ KOVO jsou uložené. Sjednání vyžaduje klubem ověřenou vazbu zákazníka na sportovce; použitý účet ji nemá. Skutečné dokončení závazku, platba a PDF pro tento produkt nebyly tímto čtecím průchodem ověřeny.
  Historické vydání #316 `ad09174e`, deploy `42076138376` SUCCESS; Linux 2064/39368, obě MariaDB matice a 11 kontrol PASS. Platby/VS a Fio/SumUp zachované; automatizace a pošta zapnuty následně. [Oprava členských popisků #340 nasazena a ověřena](verification/membership-copy-release-20261106/RESULTS.md): katalog/detail členství správně mluví o tarifu; cena i sjednání zachované.
- **BAR → KIS: katalog, přístupy i doména převedené:** [Protokol B7](verification/bar-cutover-20261106/RESULTS.md), import `42128255522` a nezávislý status `42128603361` PASS. Přesně 68 produktů / 5 kategorií / 51 fotografií, při převodu zásoby a historie nula. Pouze lucka jako obsluha s původním heslem; jediný schválený správce má explicitní vlastní spotřebu. Úplná obnova KIS `42126301391` a 500 původních BAR souborů `42130849719` PASS. Přepnutí `42131182982` a status `42131378682`: 44 HTTP kontrol; aliasy 14/14 i přihlášený Chrome PASS. Pět původních produkčních workflow pozastaveno. [Technická provozní přejímka](verification/bar-acceptance-20261106/RESULTS.md) v prohlížeči nad syntetickou DB PASS: prodeje, čekající platby, kelímky, storna, uzávěrka −5 Kč a vlastní spotřeba podle grantu. **[Nabídka 1 / Bar KOVO – základní nabídka zveřejněná, vydání 1](verification/bar-menu-publication-20261106/RESULTS.md)**: 45 produktů a 45 veřejných fotografií, anonymní HTTP i staré menu → KIS PASS. Publikace neotevřela kasu ani nezaložila zásoby. Skutečný login Lucky, první zásoby/kasa, lidská finanční přejímka a účtování BAR zbývají podle [session handoffu](SESSION_HANDOFF_BAR_2026-11-06.md).

- **[Ostré Fio a SumUp zapnuté](verification/live-payments-20261105/ACTIVATION.md):** karta pro 223 aktivních produktů / nové objednávky, 8 starých plateb zachováno.
  **[Fio hostingový plán ověřený](verification/fio-followup-20261105/RESULTS.md):** dva skutečné importy, všech 45 pohybů bez shodného VS. Žádné vynucené přiřazení; skutečná placená úhrada stále nedoložená.

- **[PR #305 sloučený a nasazený](verification/functional-round10-release-20261105/RESULTS.md):** vratky zachovávají objednávku a stránkují úplnou historii. Linux i deploy 2009/38764, HTTP před/po 48/48 a izolovaná obnova PASS. Přihlášený čtecí Chrome PASS v dostupném rozsahu; heslo/T07 vynechané.

- **[Osmý funkční průchod](verification/functional-uat-round8-20261104/RESULTS.md):** příprava období, hierarchie ke dni lekce, věkové návrhy a stránkování. Skutečný místní browser, 25 kontrol HTTP/model/persistence a cílené 21/190 PASS; všech 12 doménových snapshotů shodných. Bez nové chyby runtime.

- **[Pátý](verification/functional-uat-round5-20261104/RESULTS.md) a [šestý průchod](verification/functional-uat-round6-20261104/RESULTS.md):** 73 HTTP kontrol souhlasů, papírových podkladů a vyřízení osob; následný skutečný Chrome a 16 kontrol persistence PASS. Bez další chyby runtime; výsledky jsou v nasazeném PR #295, heslo/T07 vynechané.

- **[Třetí funkční vlna sloučena a nasazena](verification/functional-round3-release-20261104/RESULTS.md):** opravené náhledy členství a české časové stavy rodinného přehledu. Přihlášený produkční náhled PASS bez potvrzení změny; rodinná stránka načtena, účet nemá propojené sportovce pro ověření štítků. Místní matice 119/119 PASS; úplné UAT všech rolí není uzavřené. Heslo/T07 nadále odložené.

- **Evidence členů bez sezon: aplikace nasazena a schválená data převedena.**
  [Převod 41542954307](https://github.com/KovoPraha/evidenceTreninku/actions/runs/41542954307)
  potvrdil 435 výchozích zařazení od **2. 11. 2026**, odstranění 560 historických
  intervalů a 560 importních událostí. Osoby, doklady a dosavadní trenérské rozsahy zachované.
  [Schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) je živá: sedm provozních
  skupin / 41 soupisek a TEST / 3 soupisky. Rexonix závodní, KDC a Bikros samostatně `other`.
  Čtecí inventura 41545932556 potvrdila počátky všech 435 intervalů i neaktivní technickou identitu bez oprávnění.
  Běh skončil červeně až na HTTP timeoutu runneru po commitu; následné nezávislé
  HTTP 40/40 a čtecí inventura všech 44 soupisek / 8 skupin PASS.
  [Důkazy a meze](verification/member-evidence-cutover-20261102/RESULTS.md).
  Jedna poslední synchronizace čeká na nový export, počáteční den se neposouvá.
  Přihlášené UAT a E8 nejsou dokončené; převodní mapy a bod návratu zůstávají zachované.

- [Druhá funkční vlna nasazena](verification/functional-round2-release-20261102/RESULTS.md): oprava přípravy localhost dema, [35 syntetických PASS](verification/functional-uat-round2-20261102/RESULTS.md). Seed se v produkci nespouštěl.

- **Trenérská obnova hesla nasazena:** samostatný režim obnovy, šifrovaná fronta,
  odvolání relací a výhradně trenérský worker. [Příprava pilotu](TRAINER_READINESS_2026-10-31.md).
  [Oddělený syntetický pilot](verification/trainer-pilot-20261101/RESULTS.md) je založen:
  trenér 56, soupiska 77, dvě syntetické osoby, třetí mimo rozsah. Grant končí
  15. 11. 2026 v 18:17:31 databázového času; obnova hesla způsobilá.
  Audit 4. 11. zaznamenal 30 aktivních trenérských účtů, 29 bez rozsahu; po nasazeném #314 to neblokuje zápis ani zastupování. Soukromé profily mají samostatná práva.
  Historické počty způsobilosti k obnově určuje datovaná příprava pilotu.
  [Provozní auditní identita](TRAINER_PILOT_OPERATIONAL_2026-11-01.md) je neaktivní a bez oprávnění;
  veřejné účty se nepropojovaly ani nepovyšovaly. Úplné lidské UAT ještě neproběhlo.
  Původní testovací e-mail transport přijal a příjemce 31. 10.
  [potvrdil doručení](verification/trainer-recovery-20261031/mailbox-confirmation.json).
  [Autonomní ověření 1. 11. 23:42](verification/trainer-recovery-autonomous-20261101-2341/RESULTS.md)
  potvrdilo doručení nové žádosti ve webmailu, platný odkaz i anonymní/mobilní formulář;
  produkční heslo nezměněno, skutečné spotřebování a T07 nadále nejsou ověřeny.
  Hostingový minutový cron znovu ověřen
  [1. 11. v 17:22:03 UTC](verification/trainer-pilot-20261101/trainer-readiness.json). Tři staré klubové zprávy nedotčeny.

- **W6–W15 implementovány, sloučeny, nasazeny a technicky ověřeny.**
  [Rozsah a omezení přejímky](REFACTORING_CLOSURE_2026-10-30.md).
- **Předchozí doložené nasazení #346:** acb511cc5338911f141bc49334d515c0b21034fa, [deploy 42265034726](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42265034726) SUCCESS; [pozorovatel #346](verification/membership-morning-server-release-20261106/RESULTS.md). GitHub předání #350 aktivované sloučením, bez dalšího deploye webu; následná dokumentace toto vydání nemění.
  Historické BAR vydání `76bf0370a06e0ab80bab5ee9af1815835ac24efc`, deploy `42084130988`: [protokol](verification/bar-release-20261105/RESULTS.md), shoda otestovaného a sloučeného stromu; členství #316 a předání #317 zachované.
- **Ověření předchozího vydání #346:** všech 11 kontrol #346 i #350 PASS; Linux/deploy 2300 testů / 42293 assertions, Python publikace 5 testů, MariaDB 10.3/11.4, PHPStan/styl/CodeQL PASS. Hostingový pozorovatel přirozeně čeká a server sám sloučil preflight #348 po skutečných PR CI kontrolách. Přihlášené UI UAT se tímto CLI vydáním nedělalo.
  HTTP vydání před 71/71, po 77/77; přihlášený Chrome Finance/Správa baru/Obsluha i následný skutečný katalog PASS. Přihlášení lucky a skutečná barová platba NOT RUN.
  [Doklad předchozího vydání #346](verification/membership-morning-server-release-20261106/release-comparison.json): přesné SHA a úspěšný deploy, shodná konfigurace/integrační flags před/po, import/UAT false. Čtecí audity 42264116168/42266770816 PASS. [Předchozí členství #341](verification/membership-scheduler-20261106/RESULTS.md) a popisky #340 zachované.
- **Záloha a schéma:** [úplná izolovaná obnova 42080871410](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42080871410) PASS: 357 tabulek / 2 triggery a 4341 existujících souborů včetně konfigurace a příloh.
  [Předchozí DB záloha #346](verification/membership-morning-server-release-20261106/deploy-summary.json): 387 tabulek / 2 triggery, hash ověřen před aktivací; obnova této generace NOT RUN. Tři předchozí generace obnoveny PASS v běhu 42224275796, [důkaz](verification/autonomous-p01-p14-20261106/restore-evidence.txt). Schéma current / pending [], 8 dosavadních VS zachovaných.
- **DB kapacita obnovena:** po úplné externí záloze a skutečné obnově Search
  byl autorizovaně vyprázdněn pouze odvozený index Velocoty; +3,35 GB,
  31. 10. v 09:34 CET přibližně 4,64 GB volných na systémovém oddílu. Diskové temporary tables fungují. Příčina kolísání kapacity není definitivně určena. Globální hledání Velocoty a jeho cron zůstávají dočasně vypnuté;
  návrat vyžaduje trvalou kapacitu nebo ověřený úspornější index.
  [Předání Velocoty](https://github.com/velocota/velocota-docs/pull/93).
- **Konfigurace při vydání #346:** Fio import/auto-confirm a SumUp true; Stripe/Velocota false, Packeta nedefinovaná. Hash configu a kontrolované flags před/po shodné; změněna jen samostatná serverová kontrola. Hlavní čas účtování a ostatní crony se nepřeinstalovaly.
  Dva skutečné importy PASS; redundantní GitHub plán vypnutý repozitářovou proměnnou, ruční spuštění zachované.
  Stripe/Velocota false, Packeta nedefinovaná, KIS canonical writes false; UAT/import false.
- **Otevřené provozní převzetí:** lidská/účetní přejímka D12–D14, skutečná
  inventura/ocenění, vazby a trenérské rozsahy, dohody/částky a dvě přílohy.
  [Rozhodnutí](CLUB_COMPLETION_DECISIONS.md), [pilot](CLUB_PILOT_D12_D14.md).
  Technické dokončení není odstranění všech legacy nálezů ani schválení UAT.
P11: [celé HTTP/browser a další kroky](SESSION_HANDOFF_FULL_HTTP_PERFORMANCE_2026-11-07.md); DOC01: [pravidla a audit](DOCUMENTATION_GOVERNANCE_2026-11-07.md).
[Převzetí](HANDOFF_CURRENT.md) · [Deník](EVENT_LOG.md) · [Rozhodnutí / uzavřené plány](DECISION_LOG.md) · [Historie provozu](CHANGELOG-PROVOZ.md) · [Pravidla](WORK_DOCUMENTATION_POLICY.md)
<!-- /archive -->

## 7. 11. 2026 — zdravotní stavový filtr #381

[Plán](MEDICAL_STATE_READ_PERFORMANCE_2026-11-07.md), [finální důkazy](verification/medical-state-read-performance-20261107/RESULTS.md), [provozní předání](verification/medical-state-release-20261107/RESULTS.md), [session](SESSION_HANDOFF_MEDICAL_STATE_2026-11-07.md). #381/938e9c50 a deploy42405912779 SUCCESS. Parita12CI/oběDB/2160HTTP/208Chrome, celý GET100k Platné1062,80→519,94ms. Původní hledání/datum/osoba/transakce, malá pevná režie a meze v protokolu. WIP zachovaný; přihlášené UAT/rows examined/mobil/souběh a K0.2 otevřené. Další deploy neopakovat.

## 13. 12. 2026 · KIS-ADMIN-UX-01

[Plán](KIS_ADMIN_UX_2026-12-13.md) · [PR #620](https://github.com/KovoPraha/evidenceTreninku/pull/620) · [Vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49143079841) · [Doklady a přejímka](verification/kis-admin-ux-20261213/aplikace.md). Ověřeno technické vydání, osobní přejímka samostatně.
