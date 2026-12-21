# Účast na tréninku a návrh náhradních lekcí

## KIS-ROSTER-CALENDAR-02

21. 12. 2026 · TECHNICKY OVĚŘENO · [Registr](WORK_PLAN_CURRENT.md#kis-roster-calendar-02).
Vlastník Marek / vývoj KIS schválil implementaci obou variant, výběr tisku a sdílení závodních
soupisek. Výchozí A na počítači, B na telefonu. Kroužky pouze vlastní.
Přímé závodní členství ověřit dnes i v den tréninku, v rodině po jednotlivých osobách.
Zachovat existující oprávnění k odpovědím. Ověřit izolovaně role, souběhy, tisk a mobil.
Implementace v [PR #653](https://github.com/KovoPraha/evidenceTreninku/pull/653), sloučeno jako 0bb3c89c. Oprava kontroly po odmítnutí parametrů PHP na hostingu v [#664](https://github.com/KovoPraha/evidenceTreninku/pull/664). Doklad ve větvi codex/kis-athlete-month-release-20261221. Ověřena shoda kódu a čtení obou skupin, zbývá lidská přejímka.
[Použití, výsledky a otevřená přejímka](verification/kis-rozpis-20261220/RESULTS.md).
Marek schválil ověření ostrého označení soupisek, merge, chráněné vydání a ověření závodníků a kroužků v produkci. Po inventuře výslovně schváleno zařazení MTB, Silnice a Dráhy jako závodních. Bez změny skupiny, členů, tarifů či účasti. Po ověřené záloze a vydání použit chráněný běh training-month-production.yml. Režim classify kontroluje nasazenou revizi i přesnou trojici kódů a jmen. Změní pouze nezařazené soupisky v jedné transakci včetně tří záznamů o změně pod neaktivní technickou identitou převodu evidence s číslem běhu. Režim probe je čtecí. Ověřeny volby, zamítnutí cizích soupisek a vykreslení A/B i tiskové šablony bez změn účtů či účasti. Níže je původní analýza a historie návrhu.
Větev `codex/kis-athlete-month-20261220`, worktree `kis-athlete-month-20261220`, základ `6dc292e9`.

Cílem je rychlý vstup po přihlášení, měsíční rozpis vlastní soupisky, výběr povolených dalších
soupisek a tisk. Navazuje na KIS-ROSTER-CALENDAR-01 a TRAINING-PLAN-COACHES-01.
Porovnat osobní a veřejné cesty s lednovým vzorem, zjistit rozsah dat, oddělit čtení od účasti.
Analýza hotová, větev odeslána na GitHub, [draft PR #653](https://github.com/KovoPraha/evidenceTreninku/pull/653) k revizi. Mimo main.

### Vizuální návrhy

20. 12. 2026 · KONCEPT · Vlastník požaduje srovnání variant A (sloupce podle aktivit)
a B (denní rozpis) na počítači, mobilu a při tisku A4. Zachovat stejnou zátěž lednového
rozpisu, připravit statické výstupy a ověřit čitelnost, počty a rozměry. Bez implementace.

[Oba návrhy v PDF](verification/kis-rozpis-20261220/Navrhy-KIS.pdf) · [Dvě stránky pro tisk](verification/kis-rozpis-20261220/Tisk-A4.pdf).
V obou je ilustrační program závodního týmu podle hustoty lednové předlohy. Změněné časy,
místa a modelová jména trenérů nejsou platným rozvrhem. Vybraný den je úterý 5. ledna.
Tlačítka výběru a tisku znázorňují zamýšlené ovládání. Aplikace se nemění.

| Náhled | A · Podle aktivit | B · Podle dnů |
| --- | --- | --- |
| [Počítač](verification/kis-rozpis-20261220/web-duo.png) | Deset pevných sloupců usnadňuje hledání všech tréninků jedné disciplíny. | Každý řádek začíná nejbližším časem daného dne, vedle něj další možnosti. |
| [Mobil](verification/kis-rozpis-20261220/mobil.png) | V mřížce jsou zkratky a začátky, po výběru dne má následovat detail. | U každého termínu je vidět čas, místo a případný trenér ihned. |
| [A4 na šířku](verification/kis-rozpis-20261220/print-duo.png) | Jedna tabulka, menší text u míst a trenérů. | Dva sloupce pro 1.–15. a 16.–31. ledna umožní větší písmo. |

Ověření na Windows 20. 12. 2026 · PASS. Vykreslení a vizuální kontrola statických maket
počítače 1440 px, mobilu 390 × 844 px a tisku přes Poppler. Kontrola pypdf pro obě tiskové
stránky v obou souborech potvrdila formát 297 × 210 mm, 31 dní a shodných 43 časových
položek včetně jednoho neupřesněného času. Kontrola dokumentace a změn PASS.
Fyzický tisk, skutečná zařízení, interakce a přihlášená přejímka NOT RUN.
Další krok vlastníka je vybrat zobrazení zvlášť pro jednotlivé formáty a upřesnit sdílení.

### Co sportovec najde dnes

| Vstup | Chování ve verzi 6dc292e9 |
| --- | --- |
| [Můj sport → Kalendář tréninků a účast](https://kis.kovopraha.cz/booking/muj_sport.php#potvrzeni-treninku) · [leden 2027](https://kis.kovopraha.cz/booking/muj_sport.php?mesic=2027-01#potvrzeni-treninku) | Samostatný účet sportovce. V osobní stránce pod dalšími kartami je společný měsíc platných soupisek. Kliknutí na čas a název vede k odpovědi a zprávě pro trenéra. |
| [Můj přehled → Potvrzení účasti](https://kis.kovopraha.cz/booking/sportovni_prehled.php#potvrzeni-treninku) | Rodinné přihlášení, termíny schválených profilů. Bez propojení se místo nich nabízí žádost o propojení. |
| [Tréninky ze soupisek](https://kis.kovopraha.cz/booking/soupiskove_treninky.php) | Roční seznam plánovaných i zaznamenaných termínů včetně historie. Skutečná účast je samostatný údaj. |
| [Tréninky v hlavním menu](https://kis.kovopraha.cz/booking/treninky.php) · [lednový seznam](https://kis.kovopraha.cz/booking/treninky.php?mesic=2027-01&zobrazeni=list) | Veřejný měsíc, seznam a ICS. Pouze zveřejněné plánované tréninky napříč klubem, i po přihlášení. „Akce a kalendář“ vede ke klubovým akcím. |

V [osobním přehledu](../booking/muj_sport.php) je mřížka Po–Ne, na úzkém displeji se podle
[stylů](../assets/app-ui.css) skládá po dnech a prázdné dny kromě dneška mizí.
[Nabídka účasti](../includes/training_rsvp.php) dovolí aktuální měsíc až +12 měsíců.
Začíná nejdříve dnes a vynechá už zahájené tréninky. Prázdné políčko v minulosti tedy
neznamená volno. V těchto pohledech chybí filtr jedné vlastní soupisky, výběr jiných
oprávněných kalendářů i tisk samotného měsíce. Běžný tisk osobní stránky zahrne další agendu.

### Rozdíl proti lednovému vzoru

Čtecí porovnání 20. 12. 2026. List Leden, oblast A1:L70, má 31 dní v řádcích, 10 sloupců
aktivit, řádek trenérů a vedle tabulky přehled srazů. Ve 43 vyplněných polích jsou i alternativy.
Ve 14 dnech jsou obsazena aspoň dvě pole, nejvýše tři. Veřejný lednový seznam měl 24 termínů
včetně kroužků. Z rozdílu nelze odvodit počet chybějících tréninků. Liší se publikum,
jednotka i zdroj a nebylo kontrolováno zadání jednotlivých tréninků do KIS.

[Plánovač](../planovany_trenink_form.php) zná čas, název, kategorii, sportoviště, cíle
a [více trenérů](../includes/training_plan_coaches.php). Kategorie nerozliší automaticky
například dvě varianty posilovny ani všechny srazy. Sportoviště nemusí být místem srazu.
Závod a soustředění mohou být v [klubových akcích](../booking/klubovy_kalendar.php).
Před přesnou kopií sloupců by bylo potřeba určit jejich mapování. Pro začátek použít údaje
vypsané v KIS, bez importu, rozpoznávání názvů nebo přebírání interního popisu.

### Návrh k rozhodnutí

1. **Měsíční plán** jedním kliknutím v Můj sport a u propojeného sportovce v Můj přehled.
   Odkaz po přihlášení zachová měsíc a výběr po novém ověření práv. Jedna soupiska se otevře
   rovnou. U více nabídnout společné **Moje tréninky** a výběr konkrétní soupisky.
   Šipky, **Dnes** a **Vytisknout měsíc**. Žádné povinné nastavování.
2. **Jeden řádek na den**, víkendy odlišit, více aktivit vedle sebe podle času.
   Na telefonu aktivity pod sebou. Zobrazit začátek a konec, název, potvrzené místo srazu
   nebo výslovně označené sportoviště a určené trenéry. Uplynulé plány zůstanou v měsíci
   bez možnosti odpovědi. Zrušení označit textem, změny promítnout do téhož termínu.
   Nezaměnit plán se skutečnou docházkou. Volba účasti jen u vlastního oprávněného termínu.
3. **Tisk A4 na šířku** se záhlavím měsíce, výběrem soupisek a časem vytvoření.
   Cílit na jednu stranu i s více aktivitami. Při přeplnění opakovat záhlaví, neřezat dny,
   nezmenšovat text do nečitelnosti. Bez osobních údajů členů, zpráv, ovládání a formulářů.

Příklad uspořádání se smyšlenými údaji pro společný pohled závodního týmu

| Leden 2027 | První trénink | Další trénink |
| --- | --- | --- |
| Po 4. 1. | 16.30–18.00 · Dráha · Velodrom | |
| Út 5. 1. | 15.30–16.30 · Posilovna · Hala | 17.00–18.00 · Běh · Park · pouze náhled |
| St 6. 1. | Bez vypsaného tréninku | |

### Kdo vidí které termíny

- **Vlastní plán** vychází z `planovane_treninky`, `training_roster_links` a časově platného
  členství v `club_roster_members`. [Hierarchie](../includes/roster_hierarchy.php) už zahrnuje
  členy podřízených soupisek do tréninku celé skupiny. Opačný směr ani sourozenecké
  soupisky tím automaticky přístupné nejsou. Společný termín zobrazit jednou podle ID.
  Dnešní výběr odpovědí používá jediný název přes `min($entry['names'])` ze všech cílů.
  Pro filtr i štítky použít skutečné povolené vazby podle ID.
- **Závodní tým** může navíc přepnout na **Celý závodní tým** nebo jednu povolenou
  soupisku. Navržený rozsah zahrnuje sdílené tréninky závodních soupisek bez kroužků.
  Mapu čtení schválí klub. Rozšíření jen po dobu platného oprávnění a pro příslušné
  dny. Bez výslovného sdílení interní termín jiné soupisky nezobrazit.
- **Kroužek** má pouze vlastní plán včetně společných termínů, které mu byly určeny.
  U člena obou oddílů zachovat vlastní termíny obou, rozšířený výběr odvodit pouze od
  závodního členství. U rodiče posuzovat každé dítě zvlášť. Veřejně zveřejněné termíny
  zůstávají dostupné každému podle [pravidel veřejného rozvrhu](../includes/public_training_schedule.php).
- **Náhled je pouze čtení**. Neměnit cíle tréninku ani členství kvůli viditelnosti.
  Samostatně sestavit měsíc od prvního do posledního dne, zachovat dosavadní pravidla pro
  odpovědi, docházku, náhrady, oznámení, widgety a soukromé ICS. Stejná kontrola na serveru
  pro výběr, přímý odkaz, detail a tisk. Bez seznamu členů, odpovědí i neveřejných poznámek.

### Ověření a navazující přejímka

- PASS · Chrome na produkci, veřejný prosinec → leden → seznam. Odkaz na leden v Můj sport
  vedl na sportovcovské přihlášení s návratem na leden. Dostupný rodinný účet bez propojení.
  Přihlášený pohled s tréninky doložen čtením kódu a izolovanými testy, živá přejímka NOT RUN.
- PASS · Windows, PHP 8.2.12, PHPUnit 11.5.56, 31 testů a 236 tvrzení stávajících funkcí.
  `AthleteRosterCalendarSeparationTest`, `TrainingRsvpTest`, `FamilyCalendarReadOptimizationTest`,
  `AthleteTimelineReadOptimizationTest`, `CalendarUiTest`, `FamilyCalendarWiringTest`,
  `PublicCalendarWiringTest`. Kontroly `php tools/check-current-docs.php` a `git diff --check` PASS.
- Po schválení ověřit jeden a dva týmy, souběh tří aktivit, společný termín bez duplikace,
  prázdný měsíc, uplynulý i zrušený termín, konec členství a rodiče dvou dětí. Ověřit i zamítnutí
  cizího detailu, tisku a odpovědi, zachování veřejného rozvrhu, mobil 360 px a čitelný tisk 31 dní.
- Další rozhodnutí vlastníka je rozsah „všechny tréninky“ a výběr mezi denními řádky
  s aktivitami a pevnými sloupci disciplín. Implementace, nasazení, aktivace a fyzický tisk NOT RUN.

## MAKEUP-AGE-01

8. 12. 2026 · Veřejná inventura a analýza kódu hotové, pravidlo potvrzeno vlastníkem. Před implementací probíhá interní inventura včetně Kunratic. Vlastník rozhodnutí Marek / klub, analýza vývoj KIS. Větev `codex/makeup-age-groups-20261208`, izolovaný worktree `C:/Users/Marek/.codex/worktrees/makeup-age-groups-20261208/evidencePavel`, výchozí `origin/main` `45d071f2`.

Zadání zahrnuje čtecí inventuru aktivních kroužků, průchod kódem a schématem a návrh shodné věkové kategorie bez ověřování úhrady. Vlastník potvrdil přesnou shodu včetně 4–6 a 6–10 let a odlišnou docházkovou skupinu. Výslovně určil pořadí ověřit neveřejné nabídky a poté implementovat bez kontroly úhrad. Přejímka zahrne shodu výpisu a rezervace, kapacitu, platnost, storno a zachování historie. [Registr](WORK_PLAN_CURRENT.md#makeup-age-01). Související [dosavadní externí platby](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md) a [automatika](#makeup-auto-01--automatické-cíle-a-termíny-12-11-2026).

### Přehled ověřených kroužků 2026/27

Dne 8. 12. 2026 vracel [živý přehled KIS](https://kis.kovopraha.cz/booking/cyklisticke_krouzky.php) 26 kroužků se 78 odkazy na přihlášení. Níže je inventura všech těchto kroužků. Na detailu každého produktu se pro celoroční a obě pololetní varianty shodují oba strukturované ročníky. Veřejný věk je samostatný popisek `club_program_presentations.age_label`. Sloupec **Ročníky v KIS** čte údaje z detailu produktu, kde `booking/produkt.php` volá `clubProgramBirthYearLabel()` nad `club_program_offers.birth_year_from` a `birth_year_to`. Převod na věk podle školního roku odpovídá stávajícímu importu `clubCatalogImportBirthYears()` pro výchozí rok 2026, tedy 2026 minus ročník.

| Kroužek | Věk v katalogu | Ročníky v KIS | Zdroj v KIS (produkt) |
| --- | --- | --- | --- |
| Papuchálci | 3–4 roky | 2022–2023 | [249](https://kis.kovopraha.cz/booking/produkt.php?id=249) |
| Kapybary | 3–4 roky | 2022–2023 | [255](https://kis.kovopraha.cz/booking/produkt.php?id=255) |
| Svišti | 4–5 let | 2021–2022 | [251](https://kis.kovopraha.cz/booking/produkt.php?id=251) |
| Lenochodi | 4–5 let | 2021–2022 | [256](https://kis.kovopraha.cz/booking/produkt.php?id=256) |
| Lvíčci | 4–5 let | 2021–2022 | [260](https://kis.kovopraha.cz/booking/produkt.php?id=260) |
| Kamzíci | 4–6 let | 2020–2022 | [248](https://kis.kovopraha.cz/booking/produkt.php?id=248) |
| Kroužek + | 4–6 let | 2020–2022 | [265](https://kis.kovopraha.cz/booking/produkt.php?id=265) |
| Předpřípravka | 4–6 let | 2020–2022 | [268](https://kis.kovopraha.cz/booking/produkt.php?id=268) |
| Zebry | 6–7 let | 2019–2020 | [250](https://kis.kovopraha.cz/booking/produkt.php?id=250) |
| Jezevci | 6–7 let | 2019–2020 | [252](https://kis.kovopraha.cz/booking/produkt.php?id=252) |
| Lemuři | 6–7 let | 2019–2020 | [261](https://kis.kovopraha.cz/booking/produkt.php?id=261) |
| Pumptrack | 6–10 let | 2016–2020 | [266](https://kis.kovopraha.cz/booking/produkt.php?id=266) |
| Sportovní přípravka | 6–10 let | 2016–2020 | [267](https://kis.kovopraha.cz/booking/produkt.php?id=267) |
| Cyklistická přípravka | 6–10 let | 2016–2020 | [269](https://kis.kovopraha.cz/booking/produkt.php?id=269) |
| Točňáci – úterý | 6–10 let | 2016–2020 | [291](https://kis.kovopraha.cz/booking/produkt.php?id=291) |
| Točňáci – čtvrtek | 6–10 let | 2016–2020 | [292](https://kis.kovopraha.cz/booking/produkt.php?id=292) |
| Točňáci 2× týdně | 6–10 let | 2016–2020 | [271](https://kis.kovopraha.cz/booking/produkt.php?id=271) |
| Aligátoři | 7–8 let | 2018–2019 | [247](https://kis.kovopraha.cz/booking/produkt.php?id=247) |
| Sumci | 7–8 let | 2018–2019 | [253](https://kis.kovopraha.cz/booking/produkt.php?id=253) |
| Pásovci | 7–8 let | 2018–2019 | [258](https://kis.kovopraha.cz/booking/produkt.php?id=258) |
| Surikaty | 7–8 let | 2018–2019 | [263](https://kis.kovopraha.cz/booking/produkt.php?id=263) |
| Zubříci | 8–9 let | 2017–2018 | [254](https://kis.kovopraha.cz/booking/produkt.php?id=254) |
| Žirafy | 8–9 let | 2017–2018 | [264](https://kis.kovopraha.cz/booking/produkt.php?id=264) |
| Lamy | 9–10 let | 2016–2017 | [257](https://kis.kovopraha.cz/booking/produkt.php?id=257) |
| Mývalové | 11–15 let | 2011–2015 | [259](https://kis.kovopraha.cz/booking/produkt.php?id=259) |
| Sloni | 11–15 let | 2011–2015 | [262](https://kis.kovopraha.cz/booking/produkt.php?id=262) |

Přehled má devět různých dvojic ročníků. Například 2020–2022 zasahuje do tří sousedních kategorií a 2016–2020 zahrnuje nebo překrývá čtyři užší skupiny. Při přesné shodě je 2016–2017 (Lamy) v této inventuře jediný kroužek své kategorie. Nabídku „5–6 let“ s rozsahem 2020–2021 katalog neobsahoval.

Veřejná stránka pokrývá publikované programy a veřejné varianty. [Historické mapování](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md#zš-kunratice--cyklistické-kroužky) uvádí také Kunratice (obecná soupiska, 3.–4. a 5.–6. třída) a Točňáky 1× týdně. Jde o kandidáty k dohledání v interní inventuře, jejich aktivitu ani ročníky k aktuálnímu datu přehled nepotvrzuje. Čtecí [diagnostika z 20. 10.](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39416426467) identifikuje dřívější produkty 270 (Točňáci 1× týdně) a 272 (obecné Kunratice). Oba dnes ve veřejném detailu vracejí 404, stejně jako původní produkt Kunratic 227. `includes/club_kunratice_prepare.php` zakládá dvě nové skupiny jako nezveřejněné nabídky s označením školních tříd, bez předání strukturovaných ročníků průvodci. Produkční [příprava z 20. 10.](https://github.com/KovoPraha/evidenceTreninku/actions/runs/39417684569) založila programy 32 a 33 (produkty 293 a 294), které dnes ve veřejném detailu také vracejí 404. Dnešní interní stav a případné pozdější doplnění zůstávají k ověření.

Pro úplnost je potřeba čtecí výpis živé DB nebo administrace Nabídky kroužků za školní rok 2026/27. Zahrnout aktivní i neveřejné nabídky, které již běží nebo začnou do konce školního roku, navíc zdrojové a cílové nabídky živých kreditů a rezervací bez ohledu na stav prodeje. Vypsat jen ID, program, nabídku, soupisku a fyzické skupiny, období/stav, ročníky, případné explicitní věkové pravidlo soupisky, pravidlo náhrad, kapacitu a souhrnné počty. Tím se rozliší i tři varianty jedné docházkové skupiny, skryté a historické číselníky a skupiny s více fyzickými soupiskami. Technické přihlášení na hosting dvěma dostupnými klíči bylo odmítnuto, chráněná administrace bez přihlášení vrací přesměrování na login a přihlášená UI kontrola se nezdařila. Vztah k interním nabídkám, výjimkám a aktuálním přepínačům je proto otevřený.

### Současný tok podle kódu a schématu

| Oblast | Dnešní chování a zdroj |
| --- | --- |
| Omluva | `includes/training_rsvp.php` ukládá omluvu rodiče/sportovce. `includes/training_closure.php` umí zapsat omluvu trenérem s časem, kdy ji klub dostal. `clubMakeupExcuseEntitlement()` a `clubMakeupExcuseFailureReason()` kontrolují naplánovaný trénink, cílovou soupisku, aktivní účast pokrývající datum, povolení kroužku, uloženou lhůtu a kladnou položku e-shopu nebo potvrzenou externí platbu. Omluva zůstává viditelná i bez nároku. Při více účastech má přednost celoroční. |
| Kredit | `clubMakeupFinalizeSource()` vydá po skončení a evidenci nepřítomné, včas omluvené osoby právě jeden kredit na osobu a zdrojový termín. Znovu zkoumá účast a platbu. Plný zápis docházky, oprava včetně obnovení kreditu, plánovaný Telegram zápis a doplnění z rodinného pohledu volají společnou službu. Automatika může uplatnit strop a kratší platnost. Jinak platnost končí s nabídkou nebo po explicitně navázaném druhém pololetí. Kontrola převodu a reakce na ukončení účasti dnes opět hledají placenou navazující účast. |
| Ruční termín | `training_rsvps_admin.php` dovolí příslušnému trenérovi zvolit nabídku, povolit termín jednotlivě nebo v sérii, nastavit počet náhradníků a zúžit ročníky. `clubMakeupAvailableSlots()` zkontroluje ročník dítěte vůči termínu a směr povolený `clubMakeupRouteAllowed()`. Ta připouští stejnou nabídku, ručně povolenou dvojici či automatický překryv. Při zapnuté automatice má směrová výjimka přednost. |
| Automatický termín | `clubMakeupAutoCandidates()` vybírá budoucí plánované termíny s aktivní nabídkou, povolenými náhradami, známým ročníkem dítěte, číselnou kapacitou a povolenou automatikou. Vyřazuje výslovně uzavřené termíny, rozpor více soupisek, zdrojový termín a běžné účastníky. Kompatibilita dnes přijímá i pouhý průnik ročníků. Volná místa vycházejí ze sdílené kapacity nabídky, existujících účastí, držení míst a počtu rezervovaných náhradníků. Ruční nebo dříve uložený slot má přednost před novým automatickým výběrem. Systém vybírá možnosti, rezervaci provádí rodič nebo sportovec. |
| Rezervace | `booking/nahrady.php` ověřuje CSRF a volá `clubMakeupReserve()`. Server znovu kontroluje oprávnění, kredit, směr, věk, datum a čas, stav termínu, kmenovou účast i volnou kapacitu. Při prvním automatickém čerpání založí záznam termínu v téže transakci. Kredit, cílový plán a podle větve slot a kapacita se zamykají. Unikátní klíče kryjí souběžnou rezervaci jednoho kreditu i dvojitou rezervaci dítěte na stejný trénink. |
| Storno a vyčerpání | Rodič nebo sportovec může do uzávěrky rezervaci zrušit a kredit se vrátí. Uzávěrka pochází z uložené hodnoty rezervace nebo náhradní politiky cíle. Zrušení celého tréninku vrací kredit. Uzavřená cílová docházka označí účast či nedostavení a v obou případech nárok vyčerpá. Stornování účasti a oprava docházky chrání již využitý nárok zvláštním postupem. Trenérská příprava, docházka, rodinná agenda a kalendář používají rezervaci nebo její stav. |
| Správa | `club_makeup_policies_admin.php` spravuje povolení, lhůty, období, směr mezi dvojicemi, automatiku a výjimky nabídky, směru a termínu. Automatické nastavení zahrnuje délku platnosti, strop kreditů a lhůtu storna. Přepínač automatiky má z migrace výchozí vypnutou hodnotu. Reálné nastavení 8. 12. nebylo z produkční DB přečteno. |
| Věk mimo náhrady | `club_program_offers.birth_year_from/to` používají veřejný detail, nákupní/administrativní cesty a dnes i služba náhrad. `club_program_presentations.age_label` a `club_teams.age_label` jsou volný text. `member_roster_age_rules` slouží registráři pro kontrolu stárnutí na soupisce a `club_team_series` pro přechody mezi roky. Obě pravidla mají vlastní referenční datum a zaslouží kontrolu případných rozporů, protože nerozhodují o dnešním párování náhrad. |

Schéma tvoří zejména `20260817130000_club_program_offer_age.php` (ročníky), `20261014110000_club_makeup_lessons.php` (snímky omluv, pravidla, období, místa, kredity, rezervace a audit), `20261016100000_training_rsvp_makeup_reason.php` (důvod zamítnutí), `20261102171000_offer_makeup_scopes.php` (politiky a směry konkrétních nabídek), `20261112140000_club_makeup_automatic.php` (automatická pravidla, výjimky, původ termínu a storno) a `20261201120000_makeup_external_payment.php` (nepovinná objednávka na účasti a evidence externích úhrad). Kredit dnes vyžaduje `source_enrollment_id` a má vlastní `source_offer_id`. Rezervace se odkazuje na kredit a plán. Storno zároveň potřebuje dochovaný řádek termínu s cílovou nabídkou a pravidlem. Dvěma historickým vazbám odpovídá [rozhodnutí o automatice a kapacitě](DECISION_LOG.md#d2026-11-12-01) a [rozhodnutí o evidenci externích plateb](DECISION_LOG.md#d2026-12-01-06--oddělená-externí-účast-a-platba).

### Schválené pravidlo a návrh provedení

1. Použít přesnou rovnost obou uložených ročníků. To platí i pro skupiny 4–6 a 6–10 let. Jiný kroužek znamená jinou skutečnou docházkovou skupinu. Varianty téže skupiny ani společný trénink, na kterém má dítě běžnou účast, nevytvářejí dodatečný cíl. Překryv, název, sám ročník dítěte ani ruční povolení dvojice nezakládají kompatibilitu. Neznámé údaje před spárováním vyžadují doplnění správce.
2. Vybrat vhodné budoucí termíny automaticky. V obou cestách použít společnou doménovou kontrolu kategorie i osobního ročníku. Server při rezervaci pod zámkem přepočte kompatibilitu, čas, kapacitu, oprávnění a kredit, ať termín už existuje jako staré ruční nastavení nebo vznikne automaticky. Zásahy trenéra mají praktické využití pro uzavření konkrétního termínu a omezení počtu hostů, případně pro určení správné cílové soupisky u společného tréninku. Současný ruční limit může dál omezovat počet hostů, ale nemá rozšiřovat věkovou kategorii ani překročit fyzickou kapacitu. Běžné termíny vybere automatika bez ručního vypsání. Termín bez doložené kapacity vyžaduje stanovený bezpečný počet míst.
3. Odebrat platební podmínku ze všech šesti zjištěných cest a z živých provozních hlášek. Ponechat aktivní a časově platnou účast, omluvu, skutečnou nepřítomnost, unikátnost, období, datum expirace, případné kvóty, storno a navazující účast při převodu. Historické důvody odmítnutí a finanční audit uchovat. Finance současně umějí z již existující soupisky založit účast bez objednávky, ale dnes tuto funkci vážou na potvrzení platby. Aby dítě na doložené soupisce nemuselo platbu potvrzovat jen kvůli náhradě, potřebuje KIS číst existující platnou účast nebo jednoznačně přiřazenou evidovanou přítomnost v kroužku bez objednávky. Varianta A pro existující registraci přidá neplatební vznik účasti v provozní agendě, pokud je potřeba udržovat `source_enrollment_id`. Varianta B opře nárok přímo o jednoznačnou datovanou soupisku a uloží původ jinou vazbou. Druhá cesta potřebuje aditivní migraci, řešení změny/ukončení členství a kontrolu více překrývajících se nabídek. Výběr podle čtecího porovnání účastí a soupisek. Samotný příznak zaplaceno ani nová platební evidence nejsou vstupem žádné varianty.
4. Odpojit ruční směrové dvojice, směrové výjimky a ruční rozšiřování cílů. Před vyřazením oddělených přepínačů přenést jejich odlišné účely. Zachovat povolení náhrad v kroužku, pravidla vzniku a období, stropy a lhůty tam, kde se používají, a možnost vypnout konkrétní termín. Zkontrolovat význam současných ručně vypnutých termínů a zákazových směrových výjimek před přechodem. Případné provozní omezení přesunout na kroužek nebo termín, pokud vlastník potvrdí, že platí i bez původní dvojice. Externí agendu neposuzovat jako pouhý přepínač náhrad, protože má vlastní evidenci a umí vytvořit účast viditelnou rodině. `includes/program_first_visit.php` externí potvrzení čte i při výběru pokynů k první návštěvě.
5. Starší kredity, aktivní rezervace, uložené termíny a audit ponechat. U již potvrzené rezervace zůstane dohledatelnost, kapacita, storno a docházka i při následném nesouladu kategorie. U nové rezervace použít nové pravidlo. Bez automatického přepočtu dříve zamítnutých omluv a bez hromadných změn plateb či historie. Případná první migrace má přidávat, zachovat odkazy a být opakovatelná. Čištění nevyužívaných číselníků posoudit až podle dopadu na historii a návrat ke starému vydání.

### Podmínka před implementací

Rozhodnutí o skupinách je potvrzené. Pro zbývající krok je potřeba aktuální čtecí inventura neveřejných či nepřihlásitelných nabídek včetně Kunratic. Pokud aktivní nabídce chybí strukturované ročníky, zařazení se předloží vlastníkovi k určení podle doloženého zaměření kroužku.

Produkční [čtecí inventura z 1. 12.](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46682326180) dokládá v Kunraticích aktivní celoroční nabídky 50 (obecná soupiska), 81 (3.–4. třída) a 82 (5.–6. třída) s koncem 30. 6. 2027. U staré varianty Točňáci 1× týdně byly nabídky 48 a 75 uzavřené. Výstup obsahuje stav a období, neobsahuje věkové hranice. K 8. 12. je potřeba ověřit aktuální hodnoty v KIS.

V [draft PR #605](https://github.com/KovoPraha/evidenceTreninku/pull/605) je analýza předaná. Produkční administrace v nově otevřeném prohlížeči zobrazila přihlášení. Pro pokračování je nutná přihlášená relace s přístupem k Nabídkám kroužků nebo namísto ní neosobní export. V produkci se v této etapě kontrolují pouze metadata, aplikační zápisy a nasazení mají samostatný rozsah.

### Ověření a předání

- PASS · Statická kontrola výše uvedených služeb, zapisujících cest, migrací a současných syntetických scénářů ve stavu `45d071f2`. Úspěšný produkční běh stejného SHA [47846039201](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47846039201) uvádí poslední ověřený základ analýzy.
- PASS · Veřejný GET 26 karet a 26 produktových detailů, 78 zobrazených variant s vyplněnými oběma ročníky. DONE v rozsahu veřejné inventury. NOT RUN · úplný čtecí produkční výpis neveřejných nabídek, kapacit, výjimek a stavů; chybí úspěšný přístup.
- NOT RUN · Implementace, migrace pro tuto změnu, testy nové logiky, začlenění funkční změny, produkční nasazení nebo lidská přejímka. Po interní inventuře doplnit integraci a HTTP scénáře pro všechny schválené věkové skupiny, částečný překryv, jedno stejné ohraničení, chybějící údaje, stejný kroužek, přímý POST, cizí dítě, ruční i automatický cíl, již běžnou účast, termín v minulosti, jedno zbývající místo a souběh, vyčerpaný/expirovaný/převedený kredit, včasné a pozdní storno, provoz bez platebních údajů i existující rezervaci mimo novou kategorii. Ověřit migraci opakovaně na MariaDB a SQLite; přihlášené UAT rodiče/sportovce, trenéra a koordinátora evidovat samostatně.

## TRAINING-PLAN-COACHES-01

**8. 12. 2026 · IMPLEMENTOVÁNO, K OVĚŘENÍ.** Vlastník vývoj KIS. Zadání schvaluje vývoj a testy. Provozní vydání je samostatný krok. Větev `codex/kis-training-coaches-20261208`, izolovaný worktree `~/.codex/worktrees/kis-training-coaches/evidencePavel`, výchozí main `45d071f2`. [Registr](WORK_PLAN_CURRENT.md#training-plan-coaches-01).

Rozšířit existující termín o více trenérů. Ověřit zápis a úpravu, rozvrh, role, docházku, RSVP, oznámení, exporty a kolize. Prověřit vazební tabulku se zachováním dosavadního trenéra, ID termínu a soupisek. Samostatné termíny by rozdělily docházku a obsadily stejné místo vícekrát.

Akceptace na izolované syntetické databázi: jeden, dva a tři trenéři, změna a odebrání, sdílený termín v agendě, odpovídající přístup k soupisce a docházce, starý termín, kolize místa a soupisky. Závislosti: plánování #508, docházka E4-06, řízené migrace. [Rozhodnutí](DECISION_LOG.md#d2026-12-08-01--trenéři-konkrétního-termínu). [Výsledky místní přejímky](verification/training-plan-coaches-20261208/RESULTS.md). Implementace pushnuta jako `c461c1c1` v [draft PR #607](https://github.com/KovoPraha/evidenceTreninku/pull/607). Vlastník 8. 12. schválil opravy CI, sloučení po zelených kontrolách, produkční vydání a ověření. Přihlášená klubová přejímka je samostatná. Kód je v main od 8. 12. 17:55 SEČ jako `cfc1bd9d` po 27 úspěšných kontrolách. [Aktuální vydání](CURRENT_STATE.md), [záznam výsledků](verification/training-plan-coaches-20261208/RESULTS.md).

## KIS-ROSTER-CALENDAR-01 — veřejný a osobní kalendář (26. 11. 2026)

**Stav:** NASAZENO, přihlášené sportovcovské UAT OTEVŘENÉ. [PR #543](https://github.com/KovoPraha/evidenceTreninku/pull/543)
sloučen 26. 11. jako [`c3a51d0c`](https://github.com/KovoPraha/evidenceTreninku/commit/c3a51d0cb5e1932aa535633b7429effa54f74f28),
[produkční deploy 45879461608](https://github.com/KovoPraha/evidenceTreninku/actions/runs/45879461608) SUCCESS;
vlastník vývoj KIS, zadání a souhlas s merge/nasazením od vlastníka 26. 11. 2026.
Větev `codex/athlete-roster-calendar-20261126`, izolovaný worktree
`C:\Users\Marek\Documents\Codex\evidencePavel-athlete-roster-calendar-20261126`,
base `origin/main` `cbc0da53`. [Registr](WORK_PLAN_CURRENT.md#kis-roster-calendar-01--veřejný-a-osobní-kalendář-tréninků-26-11-2026),
[výsledky](verification/athlete-roster-calendar-20261126/RESULTS.md).

**Zjištění a rozsah.** `booking/treninky.php` čte jen veřejně označené plánované
tréninky přes `publicTrainingSchedule()`. Jde o klubový rozvrh i při přihlášeném
sportovci. Obecný název „Tréninky“ v navigaci vedl sportovce sem a
vytvářel dojem osobního kalendáře. Osobní měsíční kalendář v `muj_sport.php`
volá `trainingRsvpUpcomingForChild()`, který po ověření identity na serveru
kontroluje cílovou soupisku a členství v den tréninku. Rodinný přehled a
soukromý ICS používají obdobnou kontrolu; `soupiskove_treninky.php` ukazuje
časově platnou historii a skutečnou účast. Zdroj pravdy je
`club_roster_members` spolu s `training_roster_links` a hierarchií soupisek.

**Rozhodnutí/postup.** Zachovat veřejný SELECT, zveřejnění a stávající
serverovou kontrolu osobních dat. Na veřejné stránce výslovně označit klubový
rozvrh a přidat přihlášenému sportovci přímý vstup do jeho kalendáře. Alternativa filtrovat
veřejnou stránku podle session by změnila veřejný význam URL a skryla
zveřejněné tréninky návštěvníkům. Nová tabulka, úprava členství a tréninků,
docházky či RSVP nejsou potřeba. Akceptace: dvě současné soupisky, vyloučení
cizí, poslední platný den a den po odebrání, zrušené členství, nezměněný
veřejný seznam a explicitní navigace. Přihlášené UAT a produkční vydání jsou
samostatné kroky po PR review a CI.

**Implementace a další krok.** Veřejná stránka nyní výslovně říká „Veřejný
klubový rozvrh tréninků“ a přihlášenému sportovci nabízí odkaz „Moje tréninky
ze soupisek“ do kalendáře v jeho ověřeném profilu. Dotčené SELECTy, RSVP,
docházka a publikace beze změny. Původní pokus upravit společnou navigaci
narazil v CI na historické výkonnostní parity s fixním obsahem `ui_shell.php`;
společná navigace proto zůstává beze změny.
Místní syntetické a regresní testy PASS; commit `882cce77` pushnut do PR #543.
Povinné kontroly na aktuální větvi `1b3d86f7` PASS: PHPUnit, MariaDB 10.3/11.4,
PHPStan, dokumentace a CodeQL. Deploy přesně sloučeného SHA `c3a51d0c`
provedl zálohu, kontrolu migrací (`pending=[]`), aktivaci a HTTP smoke; nový
veřejný nadpis i vysvětlení se 26. 11. v produkci vrátily s HTTP 200.
Přepínače UAT a importu kroužků byly vypnuté. Produkční členství ani tréninky
se pro tuto opravu neupravovaly. Další krok: v přihlášeném sportovcovském profilu
ověřit dvě vlastní soupisky, cizí Techniku MTB, odebrání a platnost členství;
veřejný rozvrh má nadále ukazovat všechny zveřejněné tréninky. Bez této lidské
přejímky není osobní chování potvrzeno přímo v KIS.


## TRAINING-PLAN-ACL-01 — plánování správcem a kolize (21. 11. 2026)

Stav: KÓD NASAZEN, přihlášené UAT otevřené. Vlastník: vývoj KIS. Oprávnění: zadání vlastníka a výslovný pokyn „merge a nasadit“ z 21. 11. 2026; produkční testovací zápis ani aktivace další automatiky nebyly zadány. Implementace `codex/training-plan-admin-collision-20261121` v [PR #508](https://github.com/KovoPraha/evidenceTreninku/pull/508), release dokumentace `codex/training-plan-admin-release-20261121` ve vlastním worktree.

Cíl: správce v aktivní pozici `sports_lead` může při vytvoření termínu zvolit libovolnou aktivní KIS skupinu/soupisku a aktivního trenéra. Jeden termín smí cílit na více soupisek. Běžný trenér nadále plánuje jen pod vlastním ID a nesmí potvrdit překryv. Editace zachová kontrolu vlastnictví plánu a správci umožní změnu přiřazeného trenéra.

Postup: oddělit oprávnění aktéra od ID přiřazeného trenéra; před zápisem celé série pod zámkem prověřit překryvy. Překryv trenéra ukázat s číslem a časem lekcí a vyžadovat nové výslovné potvrzení přesně tohoto návrhu. Kolize sportoviště, soupisek a rezervací zůstanou blokující. Potvrzenou výjimku zapsat do auditu v téže transakci. Ověřit syntetické role, editaci, sérii a více soupisek.

Akceptace: výběr aktivních soupisek i uložení kontrolují práva; správce může vybrat jiného trenéra nebo potvrdit aktuální kolizi, běžný trenér nemůže změnit trenéra či obejít kolizi; změna návrhu ruší potvrzení; uložení jedné lekce s více soupiskami nevytvoří duplicitní termíny. Stávající politika dovoluje aktivnímu trenérovi cílit i jiné aktivní soupisky jako záskok; tato změna ji nemění. Závislosti: stávající `training_closures`, `training_schedule_mutex`, `ucto_audit_log`. [Výsledky a meze](verification/training-plan-admin-collision-20261121/RESULTS.md): PR #508 sloučen jako `6dcd0a20` po 21/21 CI; [deploy 44910511209](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44910511209) SUCCESS na stejném SHA, 2536/60395 testů/tvrzení, migrace aktuální, HTTP 200, UAT/import false. Přihlášená a lidská přejímka NOT RUN; další krok kontrolovaný test správce a běžného trenéra bez zásahu do skutečných rozvrhů.

Stav k 14. 10. 2026: obě části jsou implementované v kódu. Provozní stav
konkrétní instalace ověřujte podle nasazeného commitu a migrací, nikoli podle
tohoto dokumentu. Před zapnutím náhrad pro konkrétní kroužek je potřeba
otestovat role a proces na oddělených účtech v prohlížeči. Nová politika je
ve výchozím stavu vypnutá a zapíná se výslovně v administraci.

## 1. Běžný trénink a zpráva trenérovi

1. Trenér vytvoří termín v `planovany_trenink_form.php` a vybere jednu nebo
   více KIS soupisek. Uložení vytvoří `training_roster_links` a snapshot
   očekávaných sportovců. Bez vybrané soupisky zůstává podporovaný interní
   trénink, ale nelze k němu sbírat odpovědi od sportovců.
2. Rodič ve `booking/sportovni_prehled.php` nebo sportovec v
   `booking/muj_sport.php` vidí kalendář svých budoucích tréninků po měsících.
   Termín se ukáže jen při aktivním členství v připojené soupisce, platném v
   den tréninku. Po kliknutí na termín lze potvrdit účast, omluvit se a přidat
   nepovinnou zprávu trenérovi (maximálně 500 znaků). Odpověď jde změnit do
   začátku tréninku; nejde o zápis skutečné docházky.
3. Při uložení se znovu ověří oprávnění rodiče/sportovce, členství v soupisce,
   stav a čas tréninku. Změna odpovědi nebo zprávy vytvoří auditní událost.
   Obsah zprávy se nekopíruje do auditní události.
   Odmítnutý nárok má při uložení konkrétní důvod (vypnutá politika, chybějící
   pravidlo termínu, nepotvrzená placená účast či pozdní omluva). Důvod se
   nemění zpětně při úpravě nabídky a rodič jej najde také v přehledu náhrad.
   Starší omluvy bez uloženého důvodu se nesmějí dodatečně vysvětlovat odhadem.
   Jakmile k termínu existuje odpověď nebo nastavení náhrad, změna data, času
   začátku či soupisky se odmítne; termín je potřeba zrušit a vypsat nový.
4. Přiřazený trenér nebo hlavní trenér otevře v `planovac.php` odkaz
   **Příprava**. V `training_rsvps_admin.php` vidí očekávané sportovce,
   odpovědi, zprávy i součty. Skutečnou docházku zapíše dál odděleně přes
   `formular.php?plan_id=…`.

Tato část používá existující `training_rsvps`; migrace
`20261014100000_training_rsvp_notes` přidává `member_note` a migrace
`20261016100000_training_rsvp_makeup_reason` uchovává důvod odmítnutí.
Je potřeba je aplikovat před otevřením upravených stránek. Kalendář,
odpovědi rodiče i sportovce a trenérská příprava byly 16. 10. ověřeny
v prohlížeči na produkčním releasu `276a5969`; pozitivní čerpání a převod
náhrad v něm ověřeny nebyly.

## 2. Náhradní lekce kroužků — implementované pravidlo

### Základní pravidlo

Nárok vzniká pouze z **předem omluvené, zaplacené kroužkové lekce**. Samotné
kliknutí na „Nezúčastním se“ ještě kredit nevytvoří: systém musí ověřit
uzávěrku, platnou programovou účast a po proběhnutí lekce skutečnou docházku.
Závodní a hobby oddíl, jednorázové akce ani obyčejné produkty e-shopu nárok
automaticky nevytvářejí. Jako jednotku je vhodné použít **jednu lekci**, ne
hodinu o 60 minutách; různé kroužky mají různou délku tréninku.

### Pravidla vydání a využití

- V administraci kroužků administrátor nastaví pro konkrétní program a školní
  sezonu **minimální předstih omluvy v hodinách**. Nastavení je společné pro
  celoroční a obě pololetní nabídky stejného programu, aby dítě na jedné
  soupisce nemělo různé lhůty podle zakoupené varianty. U termínu se uloží
  rozhodná hodnota nastavení. Změnu lze výslovně promítnout do vybraných
  budoucích termínů, ale nesmí zpětně změnit nárok za již uplynulý trénink.
  Omluva po uzávěrce se trenérovi stále zobrazí, ale
  nevytvoří náhradní lekci. Výchozí hodnota před prvním nastavením zůstává
  výchozím nastavením 12 hodin. Správce jej může pro daný kroužek změnit.
- Nárok je právě jeden za sportovce a zdrojový termín, i když je dítě v téže
  soupisce zapsané celoročně i pololetně. Programová účast musí pokrývat den
  zdrojového termínu a musí být aktivní. Při stornu či vratce se nárok znovu
  prověří; použitý nárok se řeší jako výjimka pro správce, ne tichým výmazem.
- Kredit se definitivně připíše až po skončení zdrojového tréninku a uzavření
  skutečné docházky. Pokud dítě navzdory omluvě přišlo, kredit nevznikne.
  Nespárovaná nebo neuzavřená docházka znamená stav „čeká na potvrzení“.
- Trenér může u **konkrétního termínu** zapnout náhradníky a stanovit počet
  míst. U opakovaného plánu může hromadně označit budoucí termíny v intervalu,
  ale každý termín má vlastní přepínač a vlastní kapacitu. Termín ve stavu
  zrušený či již proběhlý se nenabízí.
- Nabídka pro rodiče se filtruje podle ročníku narození dítěte,
  strukturovaného rozmezí ročníků cílové nabídky, sezony a volných míst. Volný text
  `club_teams.age_label` k rozhodování nestačí. Bez strukturovaného věkového
  pravidla se termín nenabídne, dokud jej správce nedoplní. Automatickou
  věkovou výjimku systém nepovoluje.
- Rezervace cílové lekce spotřebuje jeden dostupný kredit v jedné transakci.
  Dvě současné rezervace nesmějí utratit stejný kredit ani obsadit poslední
  místo dvakrát. Rezervace se trenérovi ukáže odděleně od kmenové soupisky.
  Samotná rezervace nevytváří členství v jiné soupisce ani nákup e-shopu.
- Zrušení rezervace před uzávěrkou cílového kroužku vrátí kredit. Pokud je
  cílový trénink zrušen pořadatelem v plánovači, kredit se vrátí vždy. Pozdní
  samostatné storno systém odmítne; nedostavení na proběhlý náhradní trénink
  nárok spotřebuje. Výjimka vyžaduje individuální zásah správce.
- Nevyčerpaný kredit z prvního pololetí přejde **jednou** do navazujícího
  druhého pololetí téhož programu/skupiny. Vazba musí být explicitní ID
  navazující nabídky, ne odhad podle názvu „Zubříci“. Celoroční nabídka pokrývá
  obě pololetí; stejný sportovec nemůže získat dva kredity z překryvných
  nabídek. **Převedený kredit lze čerpat pouze tehdy, když má dítě potvrzeně
  zakoupené navazující druhé pololetí nebo potvrzeně zakoupenou celoroční
  variantu, která druhé pololetí pokrývá.** Samotná objednávka čekající na
  platbu nestačí. Bez navazující účasti zůstane převedený kredit viditelný,
  ale uzamčený; po aktivaci nákupu se zpřístupní. Při stornu navazující
  účasti se další čerpání zablokuje. Po konci navazujícího pololetí kredit
  propadne; další převod není.

### Datový a uživatelský tok

1. Administrace `club_makeup_policies_admin.php` obsahuje číselné pole „Omluva nejpozději X hodin
   před tréninkem“ pro program a školní sezonu, s jasným textem, že pozdější
   omluva nárok nevytvoří. Při zveřejnění termínu uložit účinnou hodnotu
   této politiky; při změně ji lze výslovně použít na vypsané budoucí
   termíny. Konfigurace a změny termínů mají auditní stopu. V administraci se
   také určí celoroční, první a druhé pololetí a explicitní vazba pokračování.
   Nezařazená nabídka je označena samostatně, nikoli vydávána za
   „Jednorázové / jiné“. Systém typ z délky ani názvu neodvozuje.
2. V `training_rsvps_admin.php` trenér povolí náhradníky u konkrétního
   `planovane_treninky`, vybere kroužek, kapacitu a může zúžit strukturované
   ročníky. Lze použít hromadně na další výskyty stejné série do zvoleného
   data. Jiný termín nebo série tím nedostanou náhradníky automaticky.
3. Při včasné omluvě se u RSVP uloží čas a zaplacená zdrojová účast. Po
   zapsání skutečné docházky bez dítěte vznikne nanejvýš jeden kredit na
   `(source_plan_id,sportovec_id)`. Rezervace má samostatný audit a
   transakční zamykání nároku i kapacity. Převedený nárok se bez navazujícího
   zaplaceného pololetí pouze zobrazí jako uzamčený; každý pokus o rezervaci
   znovu kontroluje aktivní účast.
4. `booking/nahrady.php` ukazuje počty čekajících, dostupných, uzamčených,
   rezervovaných a využitých lekcí, odkud nárok vznikl, a pouze kompatibilní
   volné termíny. Rodič může spravovat jen schválené dítě, sportovec pouze
   svůj profil. Počty čekajících, dostupných, uzamčených a rezervovaných lekcí
   jsou také přímo na sportovním profilu dítěte. V trenérské přípravě jsou
   náhradníci oddělení od soupisek.
5. Ve `formular.php` jsou rezervovaní náhradníci předvybráni zvlášť od
   kmenového snapshotu, trenér jejich skutečnou docházku před uložením
   opraví. `ulozit_trenink.php` nároky vydá nebo spotřebuje v téže databázové
   transakci. Oprava docházky v `update_trenink.php` nárok přepočítá, ale
   zneplatnění už využitého či rezervovaného kreditu odmítne k ručnímu řešení.

### Akceptační scénáře před nasazením

- Včasná omluva zaplaceného dítěte → po uzavření skutečné docházky jeden
  dostupný kredit. Pozdní omluva, nezaplacené členství, závodní oddíl a
  skutečně přítomné dítě → žádný kredit.
- Změna lhůty v administraci kroužků ovlivní nové termíny a po výslovném
  výběru také stávající budoucí termíny, nikoli zpětně již uplynulou lekci;
  stejná skupina má stejnou lhůtu při celoroční i
  pololetní variantě.
- Září má náhradníky vypnuté, leden zapnuté jen u vybraných termínů;
  opakovaná série nesmí přepsat ruční nastavení lednového výskytu.
- Dítě mimo věkové rozmezí nebo termín bez rozsahu se v nabídce neobjeví.
  Dítě na hranici rozsahu ano. Volné místo se při souběhu dvou rezervací
  obsadí nanejvýš jednou.
- Jeden kredit nejde utratit na dvě lekce ani použít zároveň z rodičovského
  a dětského účtu. Celoroční + pololetní nákup stejného dítěte nezaloží dvojí
  nárok.
- Zrušení cílového tréninku vrátí kredit. Převod z 1. do 2. pololetí se
  provede právě jednou. Bez zaplaceného druhého pololetí je kredit viditelný,
  ale nedostupný; po potvrzení platby se odemkne. Zaplacená celoroční varianta
  platná pro druhé pololetí podmínku splňuje, nezaplacená či stornovaná nikoli.
  Do další sezony už kredit nepřejde. Storno navazujícího nákupu se rezervovanou
  převedenou náhradou rezervaci uvolní; již vyčerpaná převedená náhrada
  automatické storno blokuje a vyžaduje individuální kontrolu. Trenér vidí náhradníka v přípravě a
  zapíše jeho skutečnou docházku.

Implementované bezpečné výchozí volby: 12 hodin předem, pozdní storno bez
automatického vrácení, platnost celoročního nároku do konce zakoupené
celoroční nabídky a žádné automatické věkové výjimky. Lhůtu lze měnit v
administraci; pro pozdní storna a věkové výjimky nyní není samoobslužný
postup a případnou změnu pravidel je třeba navrhnout samostatně.

Migrace `20261014110000_club_makeup_lessons` přidává politiku, mapování
pololetí, pravidlo omluvy pro termín, kapacitu náhradníků, nároky, rezervace
a audity. V `bin/db-backup.php` jsou nové tabulky zahrnuté do vlastněné
produkční zálohy. Produkční rolový UAT a ověření nákupu navazujícího pololetí
je samostatná akceptační brána před provozním zapnutím pravidel.

## MAKEUP-AUTO-01 — automatické cíle a termíny (12. 11. 2026)

### Blokující závislost úplného funkčního ověření (13. 11. 2026)

**Stav: BLOKOVÁNO / end-to-end UAT NOT RUN.** Vlastník 13. 11. hlásí, že
rodičovská omluvenka se zobrazuje jako lekce čekající na potvrzení, ale trenér
zatím nemá dostupnou funkci k zápisu skutečné docházky konkrétního tréninku.
To je hlášení o dostupnosti v požadovaném uživatelském postupu; samotná
existence `formular.php?plan_id=…` v kódu ani dřívější syntetické testy
neprokazují, že jej trenér v tomto scénáři může dokončit. Příčinu je třeba
ověřit v samostatném zadání trenérské evidence docházky
([E4-06](plans/realization-20261022/etapa-4-2026-10-22/00_ETAPA_4_PLAN.md#e4-06--uzavírat-skutečnou-docházku-a-bezpečně-ji-opravovat)).

Pořadí dokončení:

1. Dokončit a nasadit trenérský zápis skutečné docházky ke konkrétnímu
   plánovanému tréninku podle samostatného zadání a ověřit jej přihlášeným
   trenérem v dostupné navigaci.
2. Ověřit propojení uložené a uzavřené docházky se zdrojovou omluvenkou,
   vyhodnocením nároku a případnou rezervací náhradníka.
3. Na vhodných testovacích účtech projít rodičovskou omluvu zaplacené lekce,
   čekající stav, trenérské uzavření skutečné absence, vznik právě jednoho
   nároku, zobrazení v rodičovském účtu a rezervaci vhodného cílového tréninku.
   Zaznamenat role, termíny, nastavení, výsledek a úklid testovacích dat.

Úplné funkční ověření automatických náhrad zůstává otevřené, dokud celý tok
neprojde. Samotné zadání omluvenky, technické vyhodnocování ani nasazení kódu
nejsou důkazem dokončeného UAT. Aktuální [protokol blokátoru](verification/makeup-attendance-e2e-20261113/RESULTS.md)
odděluje doložené kroky od neprovedených.

**Následné ověření 13. 11.:** [samostatný místní přihlášený scénář](verification/makeup-attendance-e2e-20261113/RESULTS.md#samostatný-syntetický-průchod-13-11-2026)
na vlastních syntetických datech dokončil omluvu, trenérský zápis skutečné
docházky, vznik právě jednoho nároku i rodičovskou rezervaci automatického
termínu. Stránka byla dostupná i po přihlášení s legacy rolí `trener` a
pracovní pozicí `coach`. Hlášení vlastníka o produkční dostupnosti to samo
nevyvrací; skutečné role, nastavení, lidská přejímka a produkční aktivace
zůstávají otevřené. Úklid dočasných souborů je popsán v protokolu.

**Stav 15. 11.:** trenérská evidence E4-06 byla vydána přes
[PR #474](https://github.com/KovoPraha/evidenceTreninku/pull/474) a
[deploy 43651304138](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43651304138)
na `ea995408`. Místní HTTP průchod náhrad 31/31, vizuální automatická
rezervace a zápis běžnou rolí `trener` prošly;
[důkazy a meze](verification/coach-attendance-20261113/RESULTS.md).
**Produkční přihlášený průchod celého toku dosud NOT RUN**; chybí nové
schválené testovací okno a určené TEST role. Automatický režim zůstává
výchozí vypnutý a pravidla musí být schválena před aktivací.
[Následná čtecí kontrola připravenosti](verification/coach-attendance-20261113/RESULTS.md#čtecí-prověrka-produkčního-uat-15-11-2026)
vrátila `ready=false`; žádné produkční TEST zápisy ani změna společného
přepínače při ní neproběhly.

### Vydání na pokyn vlastníka 12. 11. 2026

Vlastník požádal o nasazení implementace po úspěšném CI PR #459. Vydat přes
chráněný produkční workflow z `main` s `uat_schvaleno=false` a
`importovat_krouzky=false`; migrace ponechá organizační automatiku vypnutou.
Před merge ověřit aktuální základ, všechny PR kontroly a oddělený stav větve.
Po vydání ověřit workflow receipt, migraci a veřejný HTTP smoke. Aktivace pro
skutečné nabídky a lidské rolové UAT zůstávají samostatnými otevřenými kroky.
Výsledek zaznamenat v [protokolu](verification/makeup-auto-20261112/RESULTS.md).

**Provedeno:** PR #459 byl po 11 zelených kontrolách sloučen jako
`428a2258c3a740b0d244f9b93c4fbaa9db2713f1`. Chráněný
[deploy 43269836068](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43269836068)
skončil SUCCESS: záloha, migrace, zachování VS, aktivace release a HTTP 200.
Oba další vstupy zůstaly false. Organizační přepínač má v nové migraci default
off; samostatný produkční SELECT a rolové UAT zatím NOT RUN. Podrobnosti vede
[protokol](verification/makeup-auto-20261112/RESULTS.md).

**Stav: ROZPRACOVÁNO — implementace zahájena 12. 11. 2026.** Vlastník: vývoj KIS;
věkové kategorie, pravidla organizace a provozní přijetí: vedení KOVO Praha.
Zadání: automaticky nabídnout náhrady v každém vhodném kroužku podle
strukturovaného věku, volné kapacity a centrálních pravidel, bez ruční vazby
mezi nabídkami a bez ručního otevření termínu trenérem. Původní dodané zadání
zůstává mimo Git, protože není doložené jako podklad bez osobních údajů;
tento oddíl je bezpečný technický přepis. Evidence: [registr](WORK_PLAN_CURRENT.md),
[rozhodnutí](DECISION_LOG.md#d2026-11-12-01).
Příprava vznikla z `origin/main` `4b9bcb1a` na větvi
`codex/makeup-auto-20261112` v odděleném worktree
`C:\xampp\evidencePavel-makeup-auto-20261112`.
Návrh je sdílen v [draft PR #459](https://github.com/KovoPraha/evidenceTreninku/pull/459).
Vlastník 12. 11. výslovně požádal po analýze také o implementaci; merge,
aktivace a lidské UAT dosud neproběhly. Výsledek kódu a testů se doplní níže.

### Ověřený současný stav a omezení

- `includes/club_makeup.php` je jediná služba náhrad. Omluva se posoudí podle
  zaplacené účasti a pravidla termínu; kredit vzniká až po dokončení zdrojové
  lekce a skutečné absence. Je unikátní pro sportovce a zdrojový plán. Storno,
  převod pololetí, dokončení cílové docházky a události již existují.
- `clubMakeupRouteAllowed()` povoluje jen vlastní nabídku nebo řádek v
  `club_makeup_offer_routes`. Migrace `20261102171000_offer_makeup_scopes`
  uchovala historické směrové vazby; nové nabídky je automaticky nedědí.
  `clubMakeupAvailableSlots()` čte jen ručně vytvořené `club_makeup_slots`.
  `clubMakeupReserve()` vše znovu kontroluje v transakci a zamyká kredit a slot.
- `club_makeup_policies` a `club_makeup_offer_policies` jsou nyní politiky
  jednotlivých nabídek. Chybí společné organizační nastavení. `training_rsvps_admin.php`
  dovoluje trenérovi otevřít slot a zvlášť nastavit počet míst. Tento počet
  není totožný s `club_program_offers.capacity`; současná rezervace kontroluje
  jen počet náhradníků proti kapacitě slotu, nikoli součet běžných účastníků.
- Nabídka má strukturované `birth_year_from/to`, platnost a kapacitu. Kalendář
  plánu má vazbu na soupisku, ale nemá jednoznačné `offer_id`; celoroční a
  pololetní varianta mohou sdílet soupisu i termín. Mapování cílové nabídky
  proto nelze odvozovat z názvu ani z jediného stejného školního roku.
- Rezervace se uchovává podle `target_plan_id`, navazující přehled/storno čtou
  `club_makeup_slots`. Přechod na čistě virtuální termíny bez kompatibilního
  záznamu slotu by tyto cesty rozbil. Trenérská docházka náhradníky již čte
  odděleně ze stejných rezervací.
- Administrace je v `club_makeup_policies_admin.php` pod aktivní pozicí
  `program_coordinator`, rodičovský zápis v `booking/nahrady.php` znovu ověřuje
  vztah k dítěti; stránka přípravy trenéra má zvláštní rozsah soupisek.
  Poslední doložený syntetický průchod starého režimu je
  [6. 11.](verification/makeup-audit-20261106/RESULTS.md): 22 cílených testů,
  23 HTTP scénářů a místní prohlížeč PASS. To není ověření nové automatiky.

### Cílový kontrakt a implementační etapy

1. **Migrace a kompatibilita.** Přidat neměnnou migraci s organizačním
   přepínačem automatiky (výchozí `off`), společnými hodnotami omluvy, platnosti,
   limitu a storna, a per-offer výjimkami/režimem účasti. Explicitní
   `allow`/`deny` výjimky směrových vazeb přidat odděleně od staré tabulky;
   staré `club_makeup_offer_routes` zůstanou jako historické pozitivní vazby.
   Pro jednotlivý plán evidovat výslovné vyloučení automatických náhrad a
   ručně otevřené sloty nepřepisovat. Nové tabulky zahrnout do
   `bin/db-backup.php` a jeho kontraktových testů. Migrace nesmí mazat kredit,
   rezervaci, slot ani původní vazbu a nesmí automatiku sama zapnout.
2. **Výběr cíle.** Jedna společná doménová funkce pro zobrazení i POST
   rezervace vyhodnotí: aktivní zdrojový nárok, účinné organizační pravidlo,
   výjimku zdroje a cíle, stav a platnost nabídky, strukturovaný rozsah
   ročníků dítěte a termínu, explicitní zákaz/povolení směru a příslušnost
   plánu k cílové soupisce. `deny` má přednost; věkový limit nelze výjimkou
   obejít. Nejednoznačné přiřazení plánu ke více různým fyzickým skupinám
   fail-closed: koordinátor vybere cílovou nabídku nebo plán vyloučí.
   Celoroční a pololetní varianty stejné fyzické skupiny tvoří jeden cílový
   termín; rodič neuvidí duplicitní plán.
3. **Automatické termíny.** Plánovaný, budoucí, nezrušený termín v platnosti
   zapojené nabídky je kandidát bez zásahu trenéra. Stávající ruční slot má
   přednost jako vědomá výjimka a existující rezervace dál odkazují na něj.
   Při první automatické rezervaci vytvořit kompatibilní slot v téže transakci
   pod zámkem plánu; slot označit jako automatický a uložit ID cílové nabídky.
   Zápis z GET stránky nepoužít. Vyloučení termínu musí být auditované a nesmí
   rušit již potvrzené rezervace; ty řeší stávající storno plánu.
4. **Kapacita.** Pro automatiku používat skutečný limit cílové skupiny a
   počet unikátních aktivních běžných účastníků pokrývajících datum, plus
   aktivní náhradní rezervace. Do pravidla zahrnout již držená místa v
   nákupním procesu, pokud jsou relevantní ke stejnému fyzickému místu;
   navázat na kanonický výpočet v `club_program.php`, ne sestavit druhý
   konkurenční výklad. Nabídka bez bezpečně určeného pevného limitu potřebuje
   explicitní organizační strop náhradníků; bez něj se v automatice nenabízí.
   Zápis musí serializovat současné nákupy/rezervace nad stejným zámkem a
   přepočítat volno po zamknutí. Počet 20/15 znamená nejvýše pět náhrad,
   nikoli pět dalších ke starému ručnímu limitu.
5. **Pravidla nároku.** Existující uložené rozhodnutí o omluvě a jeho důvod
   zůstanou historickou pravdou; nové společné hodnoty a výjimky se použijí
   jen pro budoucí termíny podle výslovné volby koordinátora. Zachovat
   odložené připsání kreditu po uzavření docházky, rezervovaný stav kreditu,
   jednorázový převod pololetí a pravidla stornování. Změna platnosti/limitu
   nesmí zpětně odebrat už vydaný či rezervovaný nárok bez řízené výjimky.
6. **Rozhraní a oprávnění.** Centrální stránka ukáže společná pravidla,
   nabídky s věkovým rozsahem a stavem zapojení, výjimky, předhled termínů,
   počty nároků a audit; zápis jen koordinátor/správce s aktivní pozicí a
   serverovou kontrolou. Trenér vidí náhradníky a zapisuje docházku, ale
   běžné termíny nemusí povolovat. Rodič spravuje pouze své děti. V přehledu
   náhrad se u termínu zobrazí skutečná cílová skupina a volná místa, při
   nedostupnosti konkrétní důvod tam, kde jej lze bezpečně sdělit.
7. **Přechod a ověření.** Před aktivací provést čtecí inventuru starých vazeb,
   ručních slotů a aktivních rezervací; konflikty ručního směru s novým
   automatickým výsledkem předložit koordinátorovi. Na syntetických nabídkách
   ověřit všechny scénáře zadání včetně hranic věku, 20/15, dvou souběžných
   POST, storna, dokončení docházky, oprávnění a zachování staré historie.
   Zopakovat plné PHP/SQLite a MariaDB 10.3/11.4 CI a přihlášený rodičovský,
   trenérský a koordinační prohlížeč na mobilu i desktopu. Produkční aktivace
   je samostatný krok až po lidské přejímce věkových kategorií a pravidel.

### Otevřené vstupy pro bezpečnou aktivaci

Implementační větev `codex/makeup-auto-20261112` obsahuje opt-in migraci,
jediný serverový výběr automatických termínů, opakovanou kontrolu při POST,
výpočet volných míst se společnou kapacitou nákupu, výjimky, audit a rozhraní
koordinátora, rodiče a trenéra. Koordinátor má stránkovanou historii nároků a
rezervací, správce může upravit věkové hranice v kanonické nabídce.
Nová nabídka po zapnutí vytvoří politiku a
pravidla omluv také pro již naplánované budoucí termíny příslušné soupisky.
[Ověření a meze](verification/makeup-auto-20261112/RESULTS.md),
[draft PR #459](https://github.com/KovoPraha/evidenceTreninku/pull/459).

Vedení musí potvrdit skutečné strukturované věkové hranice KOVO skupin,
společnou lhůtu omluvy, dobu platnosti kreditu, maximální počet náhrad,
stornovací uzávěrku a zacházení s nabídkami bez číselné kapacity. Technický
návrh a výchozí vypnutý přepínač dovolují implementovat bez těchto hodnot;
automatiku pro skutečné nabídky nelze zapnout odhadem. Současná kontrola
úplné dohody o zdrojové a cílové fyzické kapacitě ještě vyžaduje transakční
návrh proti reálnému schématu a zátěžový test na MariaDB.
