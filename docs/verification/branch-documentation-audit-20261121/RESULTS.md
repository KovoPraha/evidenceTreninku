# DOC-BRANCH-AUDIT-01 — soulad dokumentace a větví, 21. 11. 2026

Stav: **inventurní a dokumentační řez HOTOVO; věcné drafty a provozní přejímky zůstávají otevřené**. Vlastník: vývoj KIS. Oprávnění: uživatel požádal o kontrolu skutečného stavu, rozpracovaných větví a zjednodušení dokumentace. Větev `codex/documentation-branch-audit-20261121`, samostatný worktree `evidencePavel-doc-audit-20261121` z `origin/main` `a4df047d`. Závislosti: GitHub PR, deploy workflow, repo plány a výsledkové protokoly. [Registr](../../WORK_PLAN_CURRENT.md#doc-branch-audit-01--soulad-dokumentace-a-větví-21-11-2026).

## Postup, varianty a akceptace

Prověřit čerstvý `origin/main`, otevřené PR, poslední produkční deploy workflow, místní větve a všechny registrované worktrees. Opravit konkrétní rozpory mezi přehledy a doloženým stavem; zachovat původní text přehledů v [historickém snímku](STATE_BEFORE.md). Vydat krátký CURRENT/HANDOFF s odkazy do registru a tematických důkazů. Vyhodnotit archivaci větví bez ztráty práce. Varianta okamžitého hromadného mazání odmítnuta: samotná ancestry neodhalí squash merge ani nepřevzatý obsah; přihlášené UAT a externí podklady nelze uzavřít úpravou Gitu. Akceptace: čitelné aktuální vstupy, úplná inventura refs/worktrees, zdůvodněná dispozice otevřených PR, kontrola dokumentace a diffu.

## Ověřený stav

| Kontrola | Výsledek |
| --- | --- |
| `git fetch --prune origin`, `origin/main` | PASS; při inventuře `a4df047d`, pozdější než původní checkout `622ade9d`. |
| GitHub PR | PASS; otevřených **5**, všechny draft. PR #508 a #510–#513 jsou sloučené; poslední tři jsou dokumentační záznamy vydání. |
| Produkční workflow | Poslední ověřený SUCCESS [44912234389](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44912234389) na `7d856ed6`; po něm jsou #511–#513 pouze dokumentace. Skutečný serverový SHA mimo workflow NOT RUN. |
| Větve | [Snímek refs](branches.csv): 478 místních a 437 `origin` refs. Z místních: 424 názvově spárovaných se sloučeným PR, 11 se zavřeným nesloučeným PR, 30 bez nalezeného PR, 9 dalších headů přímo v main a 4 otevřené drafty. Pátý otevřený draft #386 má jen remote ref. Z místních commitů je 10 přímým předkem `origin/main`, 468 nikoli. To **neznamená 468 chybějících změn**; historie používá PR/squash. |
| Worktrees | [Snímek worktrees](worktrees.csv): 207 registrovaných, 207 s nulou změněných sledovaných souborů, 0 chyb `git status --porcelain -uno`. Neversionované soubory a cizí soukromé výstupy nejsou zahrnuté ani měněné. |
| Dokumentace | CURRENT a HANDOFF měly přesně 80 řádků s dlouhými historickými odstavci. V katalogu E4-06 stálo chybně, že #474 je návrh a deploy je otevřený; [vydání](../coach-attendance-20261113/RESULTS.md) je doložené. DOC-WIP-01 označoval #505 jako připravený, ačkoli je sloučený. Opraveno v tomto řezu. |

## Dispozice pěti otevřených PR

| PR | Skutečný rozsah a rozhodnutí |
| --- | --- |
| [#376](https://github.com/KovoPraha/evidenceTreninku/pull/376) | P15 S1 čtecí ingest, závisí na S0 inventuře cílové stanice. Draft ponechat; merge/deploy/aktivace NOT RUN. |
| [#380](https://github.com/KovoPraha/evidenceTreninku/pull/380) | P15 S4 registrářský přehled navazující na #376. Draft ponechat do revize aktuálního main a kontraktu; merge/deploy/aktivace NOT RUN. |
| [#382](https://github.com/KovoPraha/evidenceTreninku/pull/382) | P15 panel osoby a audit rozhodnutí, obsahuje stack #376/#380. Draft ponechat do rozhodnutí o celém řetězci. |
| [#386](https://github.com/KovoPraha/evidenceTreninku/pull/386) | Dokumentační bezpečnostní audit #380; jeho vlastní výsledek není v main. Vyhodnotit s #380 a případný LOW nález ověřit proti aktuálnímu bootstrapu. |
| [#384](https://github.com/KovoPraha/evidenceTreninku/pull/384) | Nezávislé měření zdravotního filtru, v PR je rozpracovaný test a protokol; párové měření a úklid nebyly doložené. Draft ponechat do dokončení nebo věcné revize. |

Žádný z pěti PR není doklad nasazení. Ostatní místní/remote větve zůstávají v [CSV](branches.csv) jako archivní inventura k jednotlivé obsahové kontrole. Párování s PR je podle názvu head větve; zejména u 424 sloučených PR ještě není prokázáno, že pozdější head větve neobsahuje nové commity. Jedenáct zavřených nesloučených a 30 větví bez PR vyžaduje při skutečném mazání individuální dispozici. `commit_in_main` je bezpečně určena historií; absence ancestry sama nestačí k merge nebo mazání. Worktree existence neznamená běžící úkol. Žádná větev ani worktree nebyly tímto auditem smazány.

## Otevřené věcné hranice a další krok

Přihlášené UAT KIS-PARENT-LINK-01, TRAINING-PLAN-ACL-01, E4-06/MAKEUP-AUTO-01, ROSTER-HISTORY-01, KIS-ACT-01 a SEC01 je samostatná provozní/lidská přejímka. Doručení dvou obnov do schránek není potvrzené. BAR/P05/P07/Packeta potřebují skutečné vstupy od vlastníka. Tyto položky zůstávají v [registru](../../WORK_PLAN_CURRENT.md), neuzavírají se administrativním úklidem. Následující technický krok je jednotlivě porovnat obsah historických větví, pokud mají být odstraněny; prioritně vyřešit #384 a P15 řetězec po cílové inventuře. Historické dokumentační PR již převzaté v #505 nejsou otevřené.

## Ověření tohoto řezu

`php tools/check-current-docs.php`: PASS, 0 chyb. `git diff --check`: PASS. Kontrola textu a odkazů: PASS v rozsahu dokumentačního checkeru; úplná věcná revize všech historických plánů NOT RUN. [PR #514](https://github.com/KovoPraha/evidenceTreninku/pull/514): první PHPUnit běh FAIL v `CurrentDocumentationContractTest` kvůli chybějícímu historickému release odkazu ve zkráceném CURRENT. Odkaz, SHA, run ID a klubové rozhodnutí doplněny s výslovným označením historického vydání. Finální 11/11 CI PASS, sloučeno do main jako `cdf57d76`; produkční deploy NOT RUN, dokumentační změna jej nevyžaduje.

## KONCEPT DOC-BRANCH-CLOSE-01 — rozhodnutí o pěti draftech (21. 11. 2026)

Stav: **KONCEPT k volbě vlastníka, žádný PR zde není schválen k merge či zavření.** Vlastník produktového rozhodnutí Marek/klub; příprava vývoj KIS. Zadání v navazujícím dotazu: vysvětlit PR a navrhnout, zda je třeba drafty řešit. Větev konceptu `codex/pr-closeout-concept-20261121`, worktree `evidencePavel-doc-audit-20261121` z `origin/main` `d94203a4`. Rozsah oprávnění: čtecí revize a návrh dispozice, bez merge, deploye, aktivace, mazání větví nebo provozních zápisů. [Registr](../../WORK_PLAN_CURRENT.md#doc-branch-close-01--rozhodnutí-o-pěti-draftech-21-11-2026), [rozhodovací důvod](../../DECISION_LOG.md#d2026-11-21-da02).

| PR | Doporučená dispozice | Podmínka skutečného uzavření |
| --- | --- | --- |
| [#384](https://github.com/KovoPraha/evidenceTreninku/pull/384) | Doplňkové měření již vydaného zdravotního filtru; není nutné pro současný provoz. Pokud metrika není aktuální prioritou, zaznamenat nedokončené měření a zavřít draft jako odložený. | Před zavřením zachovat unikátní testy a poznatky, potvrdit, že se nevyžaduje výkonová brána; jinak dokončit měření na novém main a vytvořit čerstvý PR. |
| [#376](https://github.com/KovoPraha/evidenceTreninku/pull/376), [#380](https://github.com/KovoPraha/evidenceTreninku/pull/380), [#382](https://github.com/KovoPraha/evidenceTreninku/pull/382) | Jeden navazující návrh P15, ne tři nezávislé funkce. Nyní neintegrovat: chybí S0 inventura oddělené stanice a rozhodnutí o pilotu. | Při pokračování nejprve S0 inventura a aktuální kontrakt, pak přenést S1 a S4 na čerstvý main po etapách s novým CI a přihlášeným UAT. Při odložení P15 uzavřít drafty s odkazy na zachovaný plán a výsledky; kód ponechat dohledatelný v Git historii. |
| [#386](https://github.com/KovoPraha/evidenceTreninku/pull/386) | Audit navázaný na #380, nikoli samostatný release. Jeho LOW nález o přepsání `Referrer-Policy: no-referrer` v návrhové stránce je třeba věcně posoudit s P15. | Před uzavřením přenést relevantní nález do aktuálního bezpečnostního plánu nebo jej vyvrátit na dnešním kódu; historický audit nepřepisovat na produkční nález bez reprodukce. |

Varianty: (A) P15 zůstává prioritou → drafty podržet jen jako podklady, po S0 připravit nový lineární PR řetězec; (B) P15 se odkládá → zapsat ODLOŽENO a podmínku návratu do registru, bezpečně uzavřít čtyři P15 drafty po zachování důkazů. #384 posoudit samostatně. Důvod: otevřený draft neznamená chybu v `main` ani hotovou funkci; jeho uzavření neodstraňuje kód z Git historie a nezajišťuje produkční UAT. Staré větve fyzicky nemažte jen kvůli vzhledu seznamu.

Navržené pořadí: 1. produktově určit, zda P15 má nyní pokračovat; 2. vyřídit #384 podle potřeby měření; 3. u #386 ověřit a zachovat LOW nález; 4. u P15 provést S0 nebo zapsat odklad, potom teprve zavřít či nahradit jeho PR; 5. odděleně provést provozní přejímky z handoffu. Akceptace konceptu: každé z pěti PR má v registru jasný stav, důvod a další krok; žádné „HOTOVO“ bez evidence merge/deploy/UAT. Výsledek rozhodnutí vlastníka zatím NOT RUN.

## DOC-BRANCH-CLOSE-02

21. 12. 2026 · HOTOVO v rozsahu inventury a integrace · Marek / vývoj KIS. Větev `codex/kis-uzavreni-20261221`, worktree `ep-clean-1221`, základ `72edb146`.
Vlastník žádá koordinované dokončení, vydání smysluplných změn a archivaci. Porovnat všech 41 otevřených PR, lokální kopie i chráněná vydání. Převzít doklady bez návratu starého stavu, funkční změny ověřit v CI před vydáním. Závislost na pořadí #659 a #653. Bez mazání větví, přepínání integrací, importů či změn účtů.
Přijetí vyžaduje dohledatelný výsledek pro každý PR, zachování WIP, zelené kontroly a samostatné doložení nasazení a zbývající přejímky.

### Rozdělení práce

Výchozí inventura 21. 12. 2026 nad GitHubem, historií 659 PR a čerstvým fetch. Ze 261 původních pracovních kopií bylo 179 čistých a 77 s nesledovanými výstupy. Z pěti se změnami sledovaných souborů patřily dvě aktivním vláknům (UX a měsíční plán). Starý dočasný checkout auditu z října má chybějící soubory, jejich odstranění se nepřenáší. U #610 zůstal lokální záměr ověřit dvě osoby, bez důkazu výsledku. Založení neopakovat. Z místní větve UIUX-SEC-01 přenášíme pouze dvě rozpracované opravy a doplňujeme testy. Osobní přílohy a zkušební výstupy zůstávají na stanici.

U archivace zachováváme historii i zdrojové větve. Rozhoduje obsah a identifikátor revize, samotná absence přímého předka po squash merge nestačí. Při změně revize před uzavřením je potřeba nová kontrola. Původní přehledy ve větvích mají různá data a nesmějí přepsat novější rozhodnutí. Doklady, návody a koncepty přebíráme do tematických souborů. Odkazy v tabulce uchovávají celé původní revize včetně historických protokolů, testů a diskuse. Pro aktuální vydání platí jen [stav projektu](../../CURRENT_STATE.md).

| PR a původní revize | Předmět | Rozhodnutí |
| --- | --- | --- |
| [#376](https://github.com/KovoPraha/evidenceTreninku/pull/376) · [dc3dc66a](https://github.com/KovoPraha/evidenceTreninku/commit/dc3dc66af7c271f4d7e7821bbed023cd211904a8) | P15 S1: čtecí příjem ČSC/Sportsoftu a bezpečné párování UCI | Odložit příjem do inventury S0. |
| [#380](https://github.com/KovoPraha/evidenceTreninku/pull/380) · [ad80e3dc](https://github.com/KovoPraha/evidenceTreninku/commit/ad80e3dcd1f0bf2762e03f87a85600f20aff1202) | KIS S4: čtecí přehled synchronizací ČSC/Sportsoft pro registráře | Odložit přehled s příjmem a revizí HTTP hlaviček. |
| [#382](https://github.com/KovoPraha/evidenceTreninku/pull/382) · [52bdc22f](https://github.com/KovoPraha/evidenceTreninku/commit/52bdc22fc6e6482104487f8f0269f47f19b74d90) | S4: panel osoby a auditované řešení ČSC / Sportsoft | Odložit panel osoby do ověření S1 a pravomocí. |
| [#384](https://github.com/KovoPraha/evidenceTreninku/pull/384) · [6792ea37](https://github.com/KovoPraha/evidenceTreninku/commit/6792ea377cdd3f34941158eab6a0e80bf931dfe4) | test: ověření filtru Platné na původních větších sadách | Archivovat doplňkovou metodiku a [dílčí výsledky](../medical-valid-scale-recheck-20261107/RESULTS.md). Velké sady NOT RUN v tomto řezu. Optimalizaci #381 neopakovat. |
| [#386](https://github.com/KovoPraha/evidenceTreninku/pull/386) · [1d79c334](https://github.com/KovoPraha/evidenceTreninku/commit/1d79c334a67ea39882f61225fe30e4f2572814b8) | docs: bezpečnostní audit registrářského přehledu PR #380 | Převzít [audit](../pr380-security-audit-20261108/RESULTS.md) včetně LOW do bezpečnostního plánu. |
| [#569](https://github.com/KovoPraha/evidenceTreninku/pull/569) · [d2eb3546](https://github.com/KovoPraha/evidenceTreninku/commit/d2eb3546b52c6232b1a2c91a81bfa8212666462c) | KIS: náhrady v rodinném kalendáři a externě hrazené kroužky | Integrovat nad mobilními kartami a první návštěvou. [Podklady](../../RODINNY_KALENDAR_A_EXTERNI_KROUZKY_2026-12-03.md). |
| [#573](https://github.com/KovoPraha/evidenceTreninku/pull/573) · [de89bda4](https://github.com/KovoPraha/evidenceTreninku/commit/de89bda4f00a87482267c8debf0e3acc37e5f167) | Doložit nasazení pracovních e-mailů k žádostem o sportovce | Převzít do dokumentace. |
| [#581](https://github.com/KovoPraha/evidenceTreninku/pull/581) · [0fd67f5b](https://github.com/KovoPraha/evidenceTreninku/commit/0fd67f5b1bdceccd9344ff31568f68ed6a7d1e40) | KIS: rozlišit kolize účtů při nastavení prvního hesla | Kontroly i testy zahrnuty v #590, navíc zámky a kontrola vazeb. Zachovat čtecí SQL a návod. |
| [#585](https://github.com/KovoPraha/evidenceTreninku/pull/585) · [d9e0f226](https://github.com/KovoPraha/evidenceTreninku/commit/d9e0f2266d0fddb7339620a5c2f8627f8a24d503) | Doložit nasazení a audit trenérské obnovy hesla | Převzít do dokumentace. |
| [#586](https://github.com/KovoPraha/evidenceTreninku/pull/586) · [1b23e369](https://github.com/KovoPraha/evidenceTreninku/commit/1b23e369fbe63037b12401c48f0a34721599c5ef) | Doložit produkční ověření menu registráře | Převzít do dokumentace. |
| [#587](https://github.com/KovoPraha/evidenceTreninku/pull/587) · [86bac556](https://github.com/KovoPraha/evidenceTreninku/commit/86bac556455b8d2c3e88d24211cd25abfe6fc1c6) | Přejímka WhatsApp skupin v detailu soustředění | Převzít do dokumentace. |
| [#588](https://github.com/KovoPraha/evidenceTreninku/pull/588) · [244e8be8](https://github.com/KovoPraha/evidenceTreninku/commit/244e8be8a7ede300ef7ce978c5205224a12275a9) | Diagnostika kolizí mezi importovanými a pracovními účty | Převzít do dokumentace. |
| [#591](https://github.com/KovoPraha/evidenceTreninku/pull/591) · [c44b3373](https://github.com/KovoPraha/evidenceTreninku/commit/c44b3373892fb7ffad514adc307e98cc85e767ed) | Doložit nasazení a ověření detailu soustředění | Převzít do dokumentace. |
| [#592](https://github.com/KovoPraha/evidenceTreninku/pull/592) · [fa93a71b](https://github.com/KovoPraha/evidenceTreninku/commit/fa93a71b93802460e3f024f9fd50eaee9abeb523) | Doložit produkční ověření kontroly vlastníka účtů | Převzít do dokumentace. |
| [#593](https://github.com/KovoPraha/evidenceTreninku/pull/593) · [08ce8b63](https://github.com/KovoPraha/evidenceTreninku/commit/08ce8b634fb7422c77cd1b5c5b877c40d233c023) | Co KIS umí a která rozšíření pomohou sportovnímu klubu | Rozbor přijmout jako KONCEPT. |
| [#594](https://github.com/KovoPraha/evidenceTreninku/pull/594) · [927b0e52](https://github.com/KovoPraha/evidenceTreninku/commit/927b0e522fc62bdfc23eaad1080546546b94fa38) | Doložit aktivaci jediného trenéra pro Telegram a ověření oprávnění | Převzít do dokumentace. |
| [#596](https://github.com/KovoPraha/evidenceTreninku/pull/596) · [6f015a33](https://github.com/KovoPraha/evidenceTreninku/commit/6f015a3335a013c00591677ac40d7ec0469580ce) | Koncept osobních tréninkových konzultací v KIS | KONCEPT bez aktivace. |
| [#600](https://github.com/KovoPraha/evidenceTreninku/pull/600) · [de3bab86](https://github.com/KovoPraha/evidenceTreninku/commit/de3bab8611d4cd1b68c13f0a7c9bd343bd104362) | První návštěva člena – výsledek produkčního nasazení | Převzít do dokumentace. |
| [#601](https://github.com/KovoPraha/evidenceTreninku/pull/601) · [1fb253eb](https://github.com/KovoPraha/evidenceTreninku/commit/1fb253ebfac7db58d8081584cc64e6e1339c1572) | KIS: doložit nasazení výběru veřejného účtu | Převzít do dokumentace. |
| [#603](https://github.com/KovoPraha/evidenceTreninku/pull/603) · [bf69ce91](https://github.com/KovoPraha/evidenceTreninku/commit/bf69ce91384f25591d6f495bf07e8ceb12cfe729) | Doložit produkční vydání ruční aktivace KIS | Převzít do dokumentace. |
| [#604](https://github.com/KovoPraha/evidenceTreninku/pull/604) · [990aadb5](https://github.com/KovoPraha/evidenceTreninku/commit/990aadb549b959e89a754d964b21069f8e31494c) | Pokyny k produktům – návod pro správce a produkční ověření | Převzít do dokumentace. |
| [#605](https://github.com/KovoPraha/evidenceTreninku/pull/605) · [06f26362](https://github.com/KovoPraha/evidenceTreninku/commit/06f26362e2fc720c964b1f632319461ccac55298) | Analýza náhradních lekcí podle věkových skupin | Převzít rozbor. Čeká na interní inventuru. |
| [#609](https://github.com/KovoPraha/evidenceTreninku/pull/609) · [684bcc4f](https://github.com/KovoPraha/evidenceTreninku/commit/684bcc4ffcd05b7f65ccc64e7788ba6d0fad40c3) | Doložit produkční vydání první etapy mobilního KIS | Převzít do dokumentace. |
| [#610](https://github.com/KovoPraha/evidenceTreninku/pull/610) · [a3e3a21f](https://github.com/KovoPraha/evidenceTreninku/commit/a3e3a21f1f2c09479f17d2360d10cec9e733a9d1) | Doložit produkční vydání ručního založení osoby v KIS | Převzít do dokumentace. |
| [#611](https://github.com/KovoPraha/evidenceTreninku/pull/611) · [daa12287](https://github.com/KovoPraha/evidenceTreninku/commit/daa12287f97029aff4b9f79c630045a546f8d8e9) | Doložit produkční vydání PR #607 | Převzít do dokumentace. |
| [#619](https://github.com/KovoPraha/evidenceTreninku/pull/619) · [e25880cb](https://github.com/KovoPraha/evidenceTreninku/commit/e25880cbfbf891e794de1b9f7b8ae7a845ee2477) | Doložit příčinu odmítnuté obnovy a navigaci k poště | Převzít do dokumentace. |
| [#622](https://github.com/KovoPraha/evidenceTreninku/pull/622) · [6c8642e2](https://github.com/KovoPraha/evidenceTreninku/commit/6c8642e2cc0683388272e55a3e4d77a2d67e69ae) | KIS Widget 0.1.1 a přihlášení – produkční ověření po #621 | Převzít do dokumentace. |
| [#623](https://github.com/KovoPraha/evidenceTreninku/pull/623) · [81af2394](https://github.com/KovoPraha/evidenceTreninku/commit/81af23942a85f7b8abde4771a6791199610e307a) | Doložit vydání administrace KIS po #620 a předat scénáře k přejímce | Převzít do dokumentace. |
| [#624](https://github.com/KovoPraha/evidenceTreninku/pull/624) · [86b5120d](https://github.com/KovoPraha/evidenceTreninku/commit/86b5120d38e3ae4a1401f36e5e0d3ea37b8a35f9) | KONCEPT · Trenérský zápisník pro vlastní svěřence | KONCEPT zápisníku bez synchronizace. |
| [#628](https://github.com/KovoPraha/evidenceTreninku/pull/628) · [07966096](https://github.com/KovoPraha/evidenceTreninku/commit/079660965dc65943e266ac1b89c8ebd34f61afcb) | Doložit produkční nasazení opravy iOS widgetu KIS | Převzít do dokumentace. |
| [#640](https://github.com/KovoPraha/evidenceTreninku/pull/640) · [d36e77f6](https://github.com/KovoPraha/evidenceTreninku/commit/d36e77f671177be0a8d3b620915d9c1a34f77922) | KIS · Odložený návrh osobního přenosu do konceptů | Nahrazeno po částech #643, #649 a #655. Starou službu znovu nezapínat. |
| [#642](https://github.com/KovoPraha/evidenceTreninku/pull/642) · [8e7fce86](https://github.com/KovoPraha/evidenceTreninku/commit/8e7fce866fc1dc52fe6194215a126bb7c6d4c378) | SEC03 · Doklad vydání opravy #641 a kontroly čtyř formulářů | Převzít do dokumentace. |
| [#644](https://github.com/KovoPraha/evidenceTreninku/pull/644) · [8d72db08](https://github.com/KovoPraha/evidenceTreninku/commit/8d72db08f5ce7a2a890fb77d00cc47dab8116651) | KIS · Potvrzení soukromého vložení textu na produkci | Převzít do dokumentace. |
| [#646](https://github.com/KovoPraha/evidenceTreninku/pull/646) · [e13a241a](https://github.com/KovoPraha/evidenceTreninku/commit/e13a241a2d09c95e0d7a5c08a55d288b9b612d8a) | KIS · Doklad vydání #645 a ověření trenérského rozcestníku | Převzít do dokumentace. |
| [#648](https://github.com/KovoPraha/evidenceTreninku/pull/648) · [156fbd4f](https://github.com/KovoPraha/evidenceTreninku/commit/156fbd4f2d0012531186440ecfff44e4cef2b0b4) | KIS · Doklad vydání #647 a ověření rozšířeného pokynu | Převzít do dokumentace. |
| [#650](https://github.com/KovoPraha/evidenceTreninku/pull/650) · [15fe5b05](https://github.com/KovoPraha/evidenceTreninku/commit/15fe5b05e4edefaaa0370ab6213d471b396b2916) | KIS · Doklad vydání a aktivace přenosu do soukromých konceptů | Převzít do dokumentace. |
| [#652](https://github.com/KovoPraha/evidenceTreninku/pull/652) · [e679dc5c](https://github.com/KovoPraha/evidenceTreninku/commit/e679dc5c62a5442298a458c977cd0867fbb52f3a) | KIS · Doklad vydání sbalovacího katalogu Trenérské knihovny | Převzít do dokumentace. |
| [#653](https://github.com/KovoPraha/evidenceTreninku/pull/653) · [0b6fe539](https://github.com/KovoPraha/evidenceTreninku/commit/0b6fe5399f065a3b04842d26956b91e6eeab7fdc) | KIS · Měsíční plán sportovce podle aktivit a dnů, sdílení a tisk A4 | Vlastní vydání ve vlákně měsíčního plánu po #659. |
| [#656](https://github.com/KovoPraha/evidenceTreninku/pull/656) · [d027b4d5](https://github.com/KovoPraha/evidenceTreninku/commit/d027b4d54f9f7e8cb8cbad22c8618c2df3059b27) | KIS · Doklad řazení Kroužku a soukromých úprav v knihovně | Převzít do dokumentace. |
| [#658](https://github.com/KovoPraha/evidenceTreninku/pull/658) · [69a2fcc5](https://github.com/KovoPraha/evidenceTreninku/commit/69a2fcc5c8d5a87cf49a6f6674073f0b787c2ca3) | KIS · Doklad vydání obrázků v Trenérské knihovně | Převzít do dokumentace. |
| [#659](https://github.com/KovoPraha/evidenceTreninku/pull/659) · [6b3a8cb5](https://github.com/KovoPraha/evidenceTreninku/commit/6b3a8cb557f103b6a40407dba61d3b83e26f3fb1) | KIS · Přímý přenos obrázků z chatu do soukromého konceptu | Vlastní vydání ve vlákně knihovny před #653. |

### Kontroly před předáním

Windows, PHP 8.2.12. PASS Composer validate strict, 37 cílených testů / 345 tvrzení pro rodinné účasti, náhrady a kolize účtů. PASS porovnání zdrojů FamilyAssetsSourceContract, kontrola integrity hlavičky v Pythonu s UTF-8 a všech 12 zkoušek SharedHeaderScriptSmoke včetně odmítnutí registrace a odhlášení. PASS kontrola dokumentace po doplnění dvou rozhodnutí, git diff --check. #659 převzat po merge. Úplná sada v Linuxu, vydání tohoto řezu a lidské UAT v této fázi NOT RUN.

[PR #661](https://github.com/KovoPraha/evidenceTreninku/pull/661) · první CI na e8fa8f43. [Měření hlavičky](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50695470267) FAIL na obou MariaDB před HTTP porovnáním. Historická stránka sportovec_treninky.php před #607 a #614 se lišila od dnešní. Oprava načítá původní hlavičku a pro obě varianty aktuální ostatní stránky, ověřené proti HEAD. Limity a kontroly shody zachovány. Místní test příjemců s duplicitním ID a doslovným názvem PASS.

[Doklad #662](https://github.com/KovoPraha/evidenceTreninku/pull/662) doplněn po vydání #659. Revize 45006983 je obsažena v dokladu #656. Místní M1 4dead0a4 a M2 81c6a0aa mají shodné aplikační i testovací soubory s main. Starší e06f89a2 zachycuje [neúspěšný audit závislosti](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47392903206) u #581, změny identity převzala #590. Starší prototypy a místní diagnostické skripty nepatří do nasazení.

### Souběžné audity

K původním 41 PR přibyly [#660](https://github.com/KovoPraha/evidenceTreninku/pull/660) a [#663](https://github.com/KovoPraha/evidenceTreninku/pull/663). První zachycuje veřejné cesty a úplnost fronty, druhý i izolované přihlášené průchody rodin a 11 pozic. Obě části v [auditu](../../UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) zůstávají podkladem pro výběr priorit. Převzetí dokumentace neznamená implementaci doporučení.

### Místní archiv a přejímka

Následná kontrola dočasné kopie f2626b86 potvrdila chybějících 1 564 / 1 564 souborů, bez nových či připravených souborů. Obnova chybějících souborů z vlastního indexu bez přepisování, čistý stav PASS. Dvě historické sady místních změn (UIUX-SEC-01 a navazující záměr u #610) mají soukromé archivy včetně binárního rozdílu, úplných změněných souborů a identifikace revize. Porovnání každé uložené položky s originálem PASS. [Opakované kontroly rodinných účtů](../family-calendar-programs-20261203/RESULTS.md#převzetí-21-12-2026) PASS. Doplňující revize auditů #660 beb8ecd5 a #663 91ae5931 a doklad #662 dfde0d5b převzaty do řezu.

Po kontrole 13/13 a merge #653 převzat 0bb3c89c. Shoda jeho stromu s 83588314 PASS. Překryvy v CURRENT, předání a plánu vyřešeny se zachováním samostatných částí pro věk náhrad i měsíční plán. [Samostatné ověření hlavičky](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50696145111) nad opravenou přípravou prošlo na MariaDB 10.3. Rozhodující bude nové CI společného řezu.

### Uzavření 21. 12. 2026

Výchozích 41 PR vyřízeno. #659 a #653 sloučena samostatně, dalších 39 a souběžné #660, #662 a #663 uzavřeny po ověření původních revizí. Větve a původní lokální změny zachovány. Doložení na větvi `codex/kis-661-predani` v témže worktree. P15 čeká na inventuru stanice, doplňkové měření #384 se nevydává. Z návrhů UX nevzniká automaticky zadání.

- PASS [#661](https://github.com/KovoPraha/evidenceTreninku/pull/661) · 19/19 kontrol, [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50697037631) včetně 2 708 testů a 64 749 ověření. Strom `600c5a92` totožný s main `c899f8e63506bed7b249cd8538e55ace32491669`. Po převzetí #653 znovu PASS oba [rodinné průchody](../family-calendar-programs-20261203/RESULTS.md#převzetí-21-12-2026).
- PASS [chráněné vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50698932198) a kontrola na kis.kovopraha.cz. Úvod 200, bez relace Moje programy a sportovní přehled 302 na přihlášení, měsíční plán 303 na přihlášení, oznámení 302 na login. Nový skript hlavičky z původního 404 na 200, SHA-256 shodné s verzí v repozitáři.
- NOT RUN skutečné rodinné účty, fyzické zařízení a doručení oznámení. Stav vydání eviduje [CURRENT](../../CURRENT_STATE.md), samostatnou kontrolu kategorií řeší [měsíční plán](../kis-rozpis-20261220/RESULTS.md).

## DOC-LOCAL-03

21. 12. 2026 · MÍSTNÍ ÚKLID HOTOV · Marek a vývoj KIS · `codex/kis-lokalni-uklid-20261221`, `ep-clean-1221`, výchozí main `1f48e76e`.

Po DOC-BRANCH-CLOSE-02 vlastník povolil odstranit místní dokončené kopie a větve, pokud je lze obnovit z main nebo z archivu. Zachovat práci ostatních vláken, hlavní adresář, místní main, změny sledovaných souborů a nejasné případy. Ověřit aktivitu, inventuru včetně ignorovaných souborů, shodu revizí, čitelnost zálohy nezávisle na zdrojovém repozitáři a výsledný stav adresářů i Git. Bez vzdáleného mazání a bez zásahu do produkce.

### Kontroly před odstraněním

Výchozí inventura zahrnula 262 kopií včetně hlavního adresáře a 624 místních větví včetně této dokumentační větve. Při souběhu se počty mění. Rozhoduje cesta, přiřazení větve, revize a stav souborů při zásahu. Nové větve nejsou kandidátem. Vlákna knihovny a UX mají vlastní pracovní plochy. Při souběhu platí ochrana i pro původní adresář v XAMPP.

- PASS samostatný Git bundle všech výchozích větví, porovnání názvů a identifikátorů, kontrolní klon bez sdílených objektů a `git fsck --strict --full`. V archivu jsou i výchozí revize všech registrovaných kopií.
- U starých větví zohledněno převzetí funkcí ve #102, #167, #191, #206, #207, #314 a [dřívější inventura](../worktree-reconciliation-20261121/RESULTS.md). Historické varianty návratu a nepoužité prototypy ponechat obnovitelné. Archiv není schválením jejich nasazení.
- Místní výstupy a ignorované soubory přesunuty v rámci stejného svazku mimo Git. U odkazů zachovat informaci o cíli bez rekurzivního zásahu do cílových adresářů. Odstranění přes `git worktree remove` bez vynucení. Při změně stavu, zámku či chybě kopii znovu ověřit.

### Doklad místního úklidu

- PASS odstraněno 256 z 262 pracovních kopií. Žádná z odstraněných cest nezůstala na disku ani v registru Git. Kontrola `git worktree prune -n -v` bez nálezu. Ze šesti zachovaných kopií jedna patří hlavnímu adresáři, jedna tomuto dokladu, dvě UX a knihovně a dvě historickým úpravám UIUX-SEC-01 a #610. Obě historické sady odpovídají zálohám soubor po souboru včetně binárního rozdílu.
- PASS odstraněno 618 z 624 původních místních větví. Při kontrole zůstalo osm včetně dvou nových větví UX. Uvolněný místní main posunut pouze vpřed na `1f48e76e`. Hlavní pracovní adresář zůstal na své původní větvi. Vzdálené větve nebyly odstraňovány.
- PASS výstupy a konfigurace z 209 odstraněných kopií zachovány mimo repozitář. U 142 adresářových odkazů uloženo mapování a odpojeny pouze odkazy. Dříve sdílené zdroje odstraňovány až po odpojení závislých kopií. Lokální archiv obsahuje tabulky `kopie.csv`, `vetve.csv`, návod `OBNOVA.md` a úplný Git bundle.
- Dočasné zamčení konfigurace při změně větví a překryv adresářů s ignorovanými soubory vedly k opakování části kontrol. Před opakováním znovu ověřen stav. U kopie z 5. 11. zůstal příznak `initializing` z doby před následnými commity. Odemčena po ověření čistého stavu, celé historie místního reflogu v archivu a revize v main. Všechny opakované pokusy PASS.
- PASS `php tools/check-current-docs.php` (7 269 odkazů, 0 chyb), CurrentDocumentationContractTest (2 testy, 14 kontrol) a `git diff --check`. Produkční nasazení a lidská přejímka se na tuto místní operaci nevztahují. Dokumentační větev se předává odděleně od rozpracovaných změn ostatních vláken.

### Předání [#668](https://github.com/KovoPraha/evidenceTreninku/pull/668)

Počty výše zachycují stav před předáním. Původní revize `ce539178` prošla 12/12 kontrolami. Po změně main je potřeba opakovat CI nad společnou verzí. Vlastník povolil sloučení po úspěšných kontrolách a následné odstranění pouze `ep-clean-1221` a vlastní větve `codex/kis-lokalni-uklid-20261221` včetně jejího vzdáleného protějšku. Před odstraněním ověřit shodu souborů v main, stav pracovní kopie a přesnou revizi větve. Dokladem sloučení a kontrol je [#668](https://github.com/KovoPraha/evidenceTreninku/pull/668). Bez nasazení nebo zásahů do ostatních pracovních kopií.

## DOC-REMOTE-04

21. 12. 2026 · OVĚŘENO · Marek a vývoj KIS · `codex/kis-archiv-github-20261221`, `ep-remote-1221`, výchozí main `4a0ea447`.

Vlastník po uzavření #668 povolil odstranit z GitHubu pouze větve bezpečně zachované v main nebo v ověřeném archivu. Zachovat práci ostatních vláken, výchozí a chráněné větve, otevřené PR včetně základů a nové nebo změněné revize. Bez nasazení a bez změn v cizích kopiích. Závislost na souběžném vydání #671 a #672.

Před odstraněním porovnat jména i celé revize, obnovit samostatný archiv do prázdného repozitáře, zkontrolovat úplnost objektů, známé odkazy a využití větví. Při zápisu vyžadovat shodu očekávané revize. Po úklidu znovu načíst GitHub, porovnat výsledek s inventurou a doložit možnost obnovy.

### Výsledek inventury a první kontrola po úklidu

- PASS obnova 595 z 595 původních větví v odděleném repozitáři bez sdílených objektů. `git bundle verify`, `git fsck --strict --full` a shoda všech názvů a celých revizí. Druhá nezávislá kopie z GitHubu už zahrnula #671. Lišila se pouze v main.
- PASS odstraněno 581 původních větví v 11 dávkách. Z toho 516 odpovídalo revizi sloučeného PR, 55 revizi uzavřeného PR a 10 dalším archivovaným revizím. Každá dávka používala atomický zápis s přesnou očekávanou revizí každé větve. Opakovaně ověřeny chráněné větve, místní větve, otevřené PR a běžící úlohy. Kontrola GitHubu potvrdila přesnou shodu odstraněných větví se seznamem kandidátů.
- Při kontrole před odesláním tohoto dokladu zůstalo z původní sady 14 větví. Vedle main jde o pět větví UX a knihovny, dvě větve navázané na místní kopie, dva odložené prototypy a čtyři větve odkazované z dokumentace. Nové větve po inventuře nejsou součástí tohoto počtu. Posun main a změna revize #672 byly zachovány.
- Odkazy na podklady #191, #569 a #606 přesměrovány na celé revize, jejichž dostupnost ověřují také reference příslušných PR. U říjnového návratu bez vlastního PR uvádí původní protokol název, revizi i cestu k obnově. Čtyři odkazované větve ponechat do začlenění těchto odkazů do main a nové kontroly revizí a aktivity.
- PASS kontrola dokumentace po #671 (7 305 místních odkazů bez chyb), CurrentDocumentationContractTest (2 testy, 14 kontrol) a `git diff --check`.

### Obnova větve

Na stanici vlastníka je soukromý archiv `KIS-archiv-20261221/github`. Tabulka `vetve.csv` uvádí původní názvy, revize, odpovídající PR a výsledky. Postup je v `OBNOVA.md`. Z úplného archivu `puvodni-vetve.bundle` lze obnovit konkrétní větev do nové složky pomocí `git clone --branch <původní-název> --single-branch ./puvodni-vetve.bundle ./obnova-kis`. Před použitím porovnat HEAD s plnou revizí v tabulce. Zkouška obnovení větví `codex/kis-uzavreni-20261221` a `codex/integration-rollback-ready-20261025` do čistého repozitáře včetně kontroly objektů PASS. Úklid nemění produkční verzi ani přepínače.

## DOC-UX-05

22. 12. 2026 · HOTOVO · Marek a vývoj KIS · `codex/kis-archiv-674-676-20261222`, `ep-pr-674-676-1222`, základ `fda74a65`.

Po DOC-REMOTE-04 vlastník výslovně povolil odstranit místní a vzdálené větve sloučených #674, #675 a #676. Rozsah je omezen na tři zdrojové revize. #677, ostatní práce, hlavní adresář a cizí pracovní kopie zůstávají mimo zásah. Bez nasazení nebo změny main.

| PR | Odstraněná větev | Archivovaná revize | Výsledek v main |
| --- | --- | --- | --- |
| [#674](https://github.com/KovoPraha/evidenceTreninku/pull/674) | `codex/kis-ux-672-vydani-20261221` | `b3d54ee5b78a966af996407cd6e585ab2489ae96` | `d5e1265e` |
| [#675](https://github.com/KovoPraha/evidenceTreninku/pull/675) | `codex/kis-ux-obrazky-20261221` | `0f0542ef1abdf496470671da9a8e0bca5815ab4a` | `5ea6bc43` |
| [#676](https://github.com/KovoPraha/evidenceTreninku/pull/676) | `codex/kis-ux-675-vydani-20261221` | `33b32fd7a0fcd0f5db524894858c22215450219f` | `fda74a65` |

- PASS · U všech tří PR se obsah zdrojové revize přesně shodoval se stromem příslušného commitu v historii `main`. Žádnou z větví nepoužívala pracovní kopie, otevřený PR ani aktivní běh při kontrole.
- PASS · Obnova všech tří větví ze samostatného archivu, `git bundle verify`, `git fsck --strict --full` a shoda obnovených revizí i stromů. Soukromý archiv vlastníka `KIS-archiv-20261222/pr-674-676` obsahuje návod `OBNOVA.md` a soubor `kis-674-676.bundle` se SHA-256 `c5eb4c0868df9224f7c5092c979101e75cb63bae0d0117247f53094487d5c617`.
- PASS · GitHub odstranil všechny tři větve atomicky s kontrolou očekávaných revizí. Po místním úklidu chybějí i odpovídající odkazy `origin`. Bezprostřední porovnání místních a vzdálených větví před a po zásahu potvrdilo odebrání právě těchto tří na každé straně. Všechny ostatní revize včetně větve #677 (`42c17221`) zůstaly stejné.
- Úklid je dokončen. Samostatný dokumentační PR předává výsledek. Sloučení a produkční vydání #677 eviduje jeho vlastní vlákno.

### Pokračování po #677 až #681

22. 12. 2026 · Marek a vývoj KIS · `codex/kis-archiv-674-676-20261222`, pracovní kopie `ep-pr-677-681-1222`.

Vlastník schválil sloučení [#678](https://github.com/KovoPraha/evidenceTreninku/pull/678) po úspěšném CI a úklid místních i vzdálených zdrojových větví #677 až #681. Zvlášť chránit [doklad #682](https://github.com/KovoPraha/evidenceTreninku/pull/682) a pracovní kopie dalších vláken. Větev samotného #678 odebrat až po ověření výsledku v main.

| PR | Odstraněná větev | Archivovaná revize | Výsledek v main |
| --- | --- | --- | --- |
| [#677](https://github.com/KovoPraha/evidenceTreninku/pull/677) | `codex/kis-ux-cache-ucast-20261222` | `42c1722177d4b51e770de00de50951e4bceb4432` | `06ab3a0a` |
| [#679](https://github.com/KovoPraha/evidenceTreninku/pull/679) | `codex/kis-ux-677-vydani-20261222` | `80383a395460e6c2f6ed8cf4bea4bc6faf027936` | `16bb8ce2` |
| [#680](https://github.com/KovoPraha/evidenceTreninku/pull/680) | `codex/kis-ux-677-overeni-20261222` | `337cab96385d2c3e09ea33070f205765ae8ab9ff` | `d74f9056` |
| [#681](https://github.com/KovoPraha/evidenceTreninku/pull/681) | `codex/kis-ux-677-vysledek-20261222` | `be1afc4d92bf34ae988f6d9d55360c7cadc48150` | `6d0b440d` |

- PASS · U všech čtyř větví se shodovaly místní a vzdálené revize s hlavičkami PR a jejich stromy s výsledky sloučení v historii main. Žádná větev nebyla chráněná, otevřená v pracovní kopii ani použitá v otevřeném PR nebo aktivním běhu při kontrole.
- PASS · Ověřena obnova 4/4 větví v odděleném repozitáři, `git bundle verify`, `git fsck --strict --full` a shoda obnovených revizí. Soukromá záloha `KIS-archiv-20261222/pr-677-681/kis-677-679-681.bundle` má SHA-256 `20a75ef39e919c7d576a15ee461b636e6757350be2471707b3bc6792707afbf4`.
- PASS · Atomické odstranění na GitHubu s kontrolou očekávaných revizí a následný místní úklid. Při porovnání před a po zásahu zmizely pouze čtyři uvedené větve na každé straně. Větev dokladu #682 zůstala na `d337f20e`.
- #678 · Původní verze `f8d0073a` prošla 12/12 kontrolami. Po převzetí #682 z main `de6e635c` znovu ověřit CI. Výslednou revizi a stav sloučení dokládá [PR #678](https://github.com/KovoPraha/evidenceTreninku/pull/678). Úklid nezahrnuje vydání aplikace ani přejímku.

### Kontrola main po #678 a úklid po #682

22. 12. 2026 · Marek a vývoj KIS · `codex/kis-archiv-682-20261222`, `ep-pr-682-1222`.

Vlastník povolil po úspěšném CI na main po #678 odstranit pouze místní a vzdálenou větev [#682](https://github.com/KovoPraha/evidenceTreninku/pull/682). Úklid dokončen. [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) a další rozpracované změny spravují původní vlákna.

- PASS · [#678](https://github.com/KovoPraha/evidenceTreninku/pull/678) byl po 12/12 kontrolách sloučen do main jako `2bf4d09f`. Po ověření shody stromů a obnově ze zálohy `pr-677-681/kis-678.bundle` byla odstraněna také jeho vlastní větev.
- PASS · Na `2bf4d09f` uspělo 11/11 kontrol ve čtyřech bězích na main. [Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51086941576), [kvalita PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51086941626), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51086941470) a [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51086939276).
- PASS · Místní i vzdálená větev `codex/kis-ux-677-doklad-20261222` odpovídala zdrojové revizi #682 `d337f20ec89e9ebd6c7f8323d1395e3d9ca40a81`. Její strom se shodoval s výsledkem sloučení `de6e635c` v historii main. Žádná pracovní kopie, otevřený PR ani aktivní běh tuto větev nepoužívaly.
- PASS · Soukromá záloha vlastníka `KIS-archiv-20261222/pr-682/kis-682.bundle` má SHA-256 `1d05e0fe0418994db352d442a986c8b1621b992a32cd8e10db60e6735c4a903f`. V samostatném repozitáři prošly obnova větve, `git bundle verify`, `git fsck --strict --full` i kontrola revize a stromu.
- PASS · Po odstranění s kontrolou očekávané revize na GitHubu a místním úklidu chyběla na každé straně jen zdrojová větev #682. Všechny ostatní revize včetně větve #683 (`5bb46164`) byly při porovnání beze změny. Bez zásahu do produkce.

### Větve po #683 až #685

22. 12. 2026 · Marek a vývoj KIS · `codex/kis-archiv-682-20261222`, `ep-pr-683-685-1222`.

Vlastník dal přednost dokončení #685. Po uvolnění main schválil sloučení [#684](https://github.com/KovoPraha/evidenceTreninku/pull/684) po úspěšném CI a úklid místních i vzdálených zdrojových větví #683 až #685. U každé větve ověřit převzetí obsahu, samostatnou obnovu ze zálohy a ukončení práce na dané revizi. Vlastní větev #684 odebrat až po kontrole výsledku sloučení.

| PR | Odstraněná větev | Archivovaná revize | Výsledek v main |
| --- | --- | --- | --- |
| [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) | `codex/kis-ux-rodina-uat-20261222` | `5bb46164d564f3722a1560c125e15954771b93a1` | `b5f8f0f8` |
| [#685](https://github.com/KovoPraha/evidenceTreninku/pull/685) | `codex/kis-ux-rodina-doklad-20261222` | `9c1ad4db752a10c3a35fe4ff1b4d0cf906c1c4c7` | `9f003085` |

- PASS · Obě větve odpovídaly místním revizím, vzdáleným revizím a původním revizím PR. U obou se celý strom shodoval s výsledkem sloučení v historii main. Žádnou nepoužívala pracovní kopie, otevřený PR ani aktivní běh.
- PASS · Ze soukromé zálohy `KIS-archiv-20261222/pr-683-685/kis-683-685.bundle` se podařilo samostatně obnovit obě větve. Prošly `git bundle verify`, `git fsck --strict --full` a ověření obou revizí a jejich stromů. SHA-256 souboru je `1848fc97762dbcec8412525fb8963ffb8bde274b701a330417c33472dfca582c`.
- PASS · GitHub odstranil oba zdroje atomicky s kontrolou očekávaných revizí. Po místním úklidu chyběly na obou stranách jen uvedené dvě větve. Pracovní kopie a nová větev výsledků přejímky zůstaly v původním vlákně.
- #684 · Původní verze `1e9883c6` prošla 12/12 kontrolami. Po převzetí #685 z main `9f003085` znovu ověřit CI. [PR #684](https://github.com/KovoPraha/evidenceTreninku/pull/684) dokládá konečnou revizi a stav sloučení. Úklid nezahrnuje nasazení ani přejímku.
