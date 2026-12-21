# Měsíční plán tréninků · KIS-ROSTER-CALENDAR-02

20. 12. 2026 · [Zadání a makety](../../TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#kis-roster-calendar-02).
Větev `codex/kis-athlete-month-20261220` v [PR #653](https://github.com/KovoPraha/evidenceTreninku/pull/653).

## Použití

- Sportovec otevře **Můj sport → Měsíční plán tréninků**. Rodina otevře plán z **Můj přehled**
  a zvolí profil. Ve veřejném rozvrhu je pro přihlášené také odkaz na právě zobrazený měsíc.
- Na adrese `booking/mesicni_plan.php` se otevře aktuální měsíc. Šipky posouvají měsíc,
  Dnes vrací současný měsíc. Základní pohled **Moje tréninky** zahrnuje vlastní soupisky
  včetně společných termínů jejich skupin. Výběr jedné soupisky je dostupný i pro prázdný měsíc.
- **Celý závodní tým** je k dispozici při platném přímém členství v aktivní závodní soupisce
  dnes i v příslušných dnech. Rozhoduje `club_teams.activity_kind = competitive` na soupisce.
  Název, nadřazená skupina ani zakoupený tarif samy právo nedávají. U nezařazených soupisek
  před přejímkou ověřit zaměření s registrářem. Nic nebylo automaticky překlasifikováno.
- Vlastní plán zachovává i uplynulé dny podle členství v den termínu. Sdílený termín je
  pouze náhled. Odkaz **Účast** vede na stávající formulář u vlastního budoucího plánu.
  Změna dítěte vždy vrátí rozsah na vlastní tréninky nového profilu. Veřejný rozvrh bez změny
  rozsahu. Žádné rozšíření oprávnění pro zápisy, soukromé kanály ani docházku.
- A seskupuje podle druhu a názvu, při více než deseti kombinacích podle kategorií s názvy
  uvnitř buněk. Na mobilu se po výběru řádku otevře detail. B řadí termíny po dnech a časech.
  Výchozí B pod 768 px, jinak A. Ruční výběr se zachová při navigaci, tisku i výběru profilu.
- **Tisk A4** dává před tiskem nezávislou volbu A nebo B a znovu kontroluje přístup na serveru.
  Pro tisk zvolit A4 na šířku, vypnout záhlaví a zápatí prohlížeče. Dlouhé názvy a hustší
  program se mohou zalomit na další stranu. Místo pochází ze sportoviště v plánu.

## Ověření

| Kontrola | Výsledek |
| --- | --- |
| Windows, PHP 8.2.12, PHPUnit 11.5.56, SQLite | PASS 41 testů / 349 tvrzení. TrainingMonthTest, AthleteRosterCalendarSeparationTest, TrainingRsvpTest, FamilyCalendarReadOptimizationTest, AthleteTimelineReadOptimizationTest, CalendarUiTest, FamilyCalendarWiringTest, PublicCalendarWiringTest, BookingReturnTest. |
| Oprávnění | PASS výběr profilu, odvolaná vazba, kroužek pod závodní skupinou, jiná a nezařazená soupiska, smíšené členství, začátek a poslední den, zrušení, společný termín, dva trenéři a více položek v jedné buňce. |
| Anonymní vstupy | PASS `php tests/Support/AnonymousSweep.php`, 279 chráněných, 38 veřejných, 2 CLI, 0 chyb. |
| Lokální Playwright / Chromium | PASS na syntetickém rodinném účtu, stránka renderovaná PHP CLI proti SQLite s lokálně dodanou identitou a zachovanou kontrolou verze účtu. Počítač 1440 px, telefony 320 a 390 px, výchozí A/B, přepnutí, posun měsíce, detail dne, změna dítěte, zamítnutí cizího týmového tisku. |
| Tisk do PDF | První A přesáhl stránku. Po přesunu názvů do záhlaví A i B PASS pro vzorek 31 dní a 43 položek. Oba výstupy mají jednu stránku 841,92 × 594,96 bodu. |
| Kvalita a předání | `git diff --check` a `php tools/check-current-docs.php` PASS. První kontrola PHPStan našla návrat čísla ve filtru popisku. Nahrazeno explicitní podmínkou pro neprázdný text, upraveno formátování. Kompletní kontroly na [PR #653](https://github.com/KovoPraha/evidenceTreninku/pull/653). |
| Srovnání rodinné stránky | Původní porovnání HTML na MariaDB 10.3 i 11.4 zachytilo přidaný vstup. Referenční šablona FamilyOverviewPageW72 dostala jen stejný odkaz. Porovnání dat, celého HTML a limitů dotazů zůstalo beze změny. |
| Širší testy | [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50647282402) i krok Spustit testy na [Linuxu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50647282377) po opravě PASS. Lokální plná sada Windows zastavena před převzetím souběžného main, bez čistého výsledku. Mimo kalendář reprodukovány CRLF u ukázky v knihovně a chybějící OPcache v CLI. Samostatně potvrzen také rozdíl v právech souboru v TrainingBotProductionConfigTest na Windows (0666 oproti 0600). Kontrolní běh se zapnutou OPcache 3/3 PASS, normalizovaná ukázka LF PASS. |
| Sportovec lokálně | PASS samostatný syntetický účet v Chromium. Vlastní termín nabízí odkaz na účast, cizí závodní soupiska jen náhled. Odvolaný přístup i cizí profil zamítnuty. |
| CI před synchronizací s #655 | [7295ef9a](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50647934280) PASS, 13 kontrol v PR, hlavní sada 2 691 testů a 64 433 tvrzení. Rodinná stránka prošla na MariaDB 10.3 i 11.4. Nové výsledky po synchronizaci patří k poslední revizi PR #653. |
| Produkce a přejímka | NOT RUN. Samostatně vyzkoušet skutečný závodní a kroužkový profil, pro oba ještě rodiče, aktuální klasifikaci soupisek, fyzický telefon a papírovou A4. |

Původní implementace bez migrace, změny dat, nových přepínačů a provozního vydání.

## Ověření před vydáním 21. 12. 2026

[Inventura pouze pro čtení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50693004327) PASS. Aktivní soupisky před změnou zahrnují 7 závodních, 34 kroužků, 5 ostatních a 3 nezařazené. Vlastník následně potvrdil změnu všech tří v rozsahu schváleném v plánu. Žádné skutečné mapy ID, údaje osob ani přihlašovací údaje nejsou součástí výstupu.

Před integrací ověřeno 43 cílených testů / 361 tvrzení včetně obou profilů, správnosti výpisu a odmítnutí jiných soupisek. Test kolize třetí soupisky na SQLite ověřil vrácení předchozích změn i auditních událostí. Úspěšná změna vytvořila právě tři záznamy, opakování nezměnilo nic. Po nasazení zkontrolovat také počty napojených tréninků v aktuálním a příštím měsíci.

## Ověření po sloučení 21. 12. 2026

[PR #653](https://github.com/KovoPraha/evidenceTreninku/pull/653) PASS 13/13, hlavní sada 2 700 testů a 64 612 tvrzení. Strom 0bb3c89c je shodný s testovanou verzí 83588314. Anonymní vstup, závodní tým i přímý tisk HTTP 303 na přihlášení s návratem a no-store, přihlašovací stránka HTTP 200. CSS a JS shodné podle SHA-256.

[První čtecí běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50697542454) FAIL před vstupem do PHP. Hosting zakázal parametry interpretu, bez zásahu do dat. Oprava používá soukromé soubory v adresáři pro vydání, jejich úklid a kontrolu nasazeného SHA. Do běhu se vkládá výhradně shodný kód nebo jeho přímý rodič bez rozdílů mimo tento workflow a dokumentaci.

## Provozní kontrola 21. 12. 2026

[Plán po přihlášení](https://kis.kovopraha.cz/booking/mesicni_plan.php) · [Rozpis závodního týmu](https://kis.kovopraha.cz/booking/mesicni_plan.php?soupiska=tym). Doklady vydání jsou v [CURRENT](../../CURRENT_STATE.md). Větev codex/kis-athlete-month-release-20261221, worktree kis-athlete-month-20261220.

- [Integrovaná sada #653](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50696929704) PASS po opakování neúspěšného jobu MariaDB 11.4. První běh skončil v MedicalStateProfile.php při porovnání výstupu v 00:00:01 UTC, příčina neprokázána. Beze změny revize či testů. [Navazující sada #661](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50698914294) PASS.
- [Oprava #664](https://github.com/KovoPraha/evidenceTreninku/pull/664) PASS 12/12. Pouze workflow a dokumentace, ověřen nulový rozdíl běžící aplikace. [Čtení před změnou](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50701311935) PASS na skutečném schématu a datech.
- [Klasifikace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50701419718) změnila tři zaměření. Porovnání [původní inventury](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50693004327) s [novou inventurou](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50701501062) PASS. Jediný rozdíl u týmů je MTB, Silnice a Dráha z unclassified na competitive. Nyní 10 aktivních závodních soupisek, 34 kroužků, 5 ostatních, žádná aktivní nezařazená soupiska. Nadřazená skupina beze změny.
- [Opakovaná zkouška bez zápisu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50701523038) PASS. Serverový test použil povolenou rodinnou vazbu závodníka a samostatný profil sportovce v kroužku. Ověřil přesnou množinu voleb, individuální načtení všech deseti závodních soupisek, týmový souhrn, vlastní rozpis, generování A/B, počty odkazů na účast a tiskovou šablonu. Závodník nedostal cizí kroužek. Kroužek nemohl otevřít jiný kroužek, závodní soupisku ani společný týmový rozpis.
- Napříč evidencí bylo k soupiskám či skupinám připojeno 43 tréninků v prosinci 2026 a 32 v lednu 2027. Vzorek závodního profilu načetl 8 a 0 termínů, kroužek 5 a 4. V prosincovém vzorku závodníka bylo všech osm termínů vlastních. Cizí termín pouze pro náhled ověřen na syntetických datech. Prázdný leden ve vzorku sám o sobě neprokazuje absenci všech závodních tréninků v evidenci.
- Anonymní vstup v prohlížeči PASS po navazujícím vydání. Přihlášená lidská přejímka obou typů účtu, fyzický telefon a papírový tisk NOT RUN. Serverová zkouška nezakládala relace a neodesílala odpovědi za členy.
