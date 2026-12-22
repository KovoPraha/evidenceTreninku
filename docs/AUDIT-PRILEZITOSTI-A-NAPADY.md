# Funkční audit příležitostí — co by aplikace mohla umět navíc

## KLUB-ROZVOJ-01

**Správa sportovního klubu, 5. 12. 2026.** Analýza pro vedení, které rozhoduje o prioritách. Větev `codex/klub-analyza-20261205`, worktree `evidencePavel-klub-analyza-20261205`, výchozí revize `1cae90a1`. Zadání pokrývá analýzu a předání dokumentace.

### Co už KIS umí

Stav společné větve k 5. 12. 2026 na revizi `1cae90a1`. Mapa vychází z uživatelských stránek, služeb, klubových rozhodnutí a otevřených PR. Dokládá rozsah aplikace. Četnost ruční práce, kvalitu konkrétních klubových dat a úsporu času musí potvrdit lidé, kteří agendu vedou.

| Agenda | Co může uživatel vyřídit | Kde je postup v aplikaci |
|---|---|---|
| Člen a rodina | Registrář zpracuje přihlášku, papírové podklady, verzi souhlasu, vazbu rodiče k dítěti a změnu stavu osoby. Rodina může spravovat více dětí a vidí, co musí vyřídit sama a co čeká na klub. | [Papírové registrace](../paper_registrations_admin.php), [vazby osob](../booking/moje_osoby.php), [rodinné úkoly](../includes/family_tasks.php) |
| Kroužky a členská základna | Klub vypíše nabídku, vyřídí přijetí a zařazení do soupisky. Umí i přijetí mimo e-shop a doložení externí úhrady. Vedoucí může porovnat složení skupiny dnes a k vybranému datu. | [Přijetí](../club_program_admissions_admin.php), [externí úhrady](../club_program_external_payments_admin.php), [porovnání sestav](../includes/season_preparation.php) |
| Každodenní práce trenéra | Trenér plánuje trénink, pracuje se soupiskou a omluvami a uzavírá skutečnou docházku. Rodina rezervuje náhradu podle pravidel klubu. Trenér eviduje měření, závodní účast a výsledky. | [Docházka](../coach_attendance.php), [náhrady](../booking/nahrady.php), [sportovní činnost](../sports_activity_admin.php) |
| Zdravotní podklady a oprávnění | Registrář vede účel, platnost a ověření podkladu. Pracovní role určují, kdo smí otevřít soubor, kdo vidí stav a které osoby má trenér svěřené. | [Zdravotní agenda](../medical_activity_admin.php), [stav podkladu](../medical_clearance_status.php), [svěření trenéra](../coach_scope_admin.php) |
| Závod, soustředění a výjezd | Pořadatel pracuje s přihláškami, nominacemi, odpovědnými lidmi, řidičem a rezervací auta. Na akci navazuje skutečná účast, finanční případ, zálohy a doklady. Klub vede také jízdy a servis vozidel. | [Kalendář a role u akce](../includes/club_calendar.php), [zajištění a vyúčtování](../club_event_work_admin.php), [jízdy](../jizdy/seznam.php), [servis](../servis/seznam.php) |
| Dráha, sportoviště a veřejnost | Obsluha vidí kapacitu a kolize, rezervuje sportoviště, vypíše veřejné hodiny velodromu, řeší rezervace a storna. Pro informační obrazovky má klub plánování TV programu. | [Kalendář sportovišť](../kalendar_sportovist.php), [veřejná dráha](../verejny_velodrom_admin.php), [TV](../tv_programs_admin.php) |
| Členské peníze a hospodaření | Hospodář pracuje s předpisy, příspěvky, platbami, výdaji, zálohami, výkazy a odměnami. Účetní má export a historii předání. Rodina má přehled zaplacených služeb. | [Příspěvky](../member_charges_admin.php), [výdaje](../club_expenses_admin.php), [výkazy](../club_rewards_admin.php), [účetní předání](../accounting_exports_admin.php), [roční přehled rodiny](../includes/family_annual_paid_overview.php) |
| Prodej, sklad a bar | Obsluha zpracuje objednávku, skladový příjem, výdej a vratku. Bar má vlastní prodej, zásoby, pokladnu a postup uzavření kasy. | [Výdej](../eshop_fulfillment_admin.php), [vratky](../shop_returns_admin.php), [prodej v baru](../bar/checkout.php), [kontrola kasy](../bar/operations.php) |
| Komunikace a řízení práce | Rodina má kalendář s odběrem a týdenní souhrn, klub zprávy soupiskám a pozvánky do WhatsAppu. Pracovní případy mají odpovědnou osobu a termín. KIS eviduje také finanční rozhodnutí a jejich podklady. | [Rodinný kalendář](../includes/family_calendar_feed.php), [souhrny](../family_weekly_summaries_admin.php), [WhatsApp](../roster_whatsapp_admin.php), [pracovní případy](../includes/operational_cases.php), [rozhodnutí](../financial_decisions_admin.php) |

**Co už je rozpracované.** Rodinný kalendář existuje. Konkrétní doplnění rezervované náhrady a zobrazení externě hrazeného kroužku v sekci *Moje kroužky* bylo při kontrole v otevřeném PR. Prosincový průzkum v téže větvi už popisuje první lekci, změnu odjezdu, kapacitu, ekonomiku akce i směny. Níže na něj přímo navazujeme. Čtecí propojení ČSC/Sportsoft má vlastní plán a otevřené návrhy. Provozní stav integrací a lidské převzetí jednotlivých agend dokládá projekt samostatně. [PR #569](https://github.com/KovoPraha/evidenceTreninku/pull/569), [prosincový průzkum](https://github.com/KovoPraha/evidenceTreninku/blob/d2eb3546b52c6232b1a2c91a81bfa8212666462c/docs/KIS_PROPOJENI_MODULU_2026-12-02.md), [plán ČSC/Sportsoft](CSC_SPORTSOFT_READ_SYNC_PLAN_2026-11-07.md), [provozní stav](CURRENT_STATE.md).

### Kde se rozšíření může vyplatit

Pořadí vyjadřuje můj odhad pro klub, který pořádá vlastní akce a provozuje sportoviště. Rozhoduje, jak často problém vzniká, kolika lidem přidává práci, kolik vstupů už KIS má a jak snadno klub pozná výsledek. „Menší“ znamená převážně čtení existujících dat, „střední“ přidává odpovědnost nebo vlastní pracovní postup, „větší“ vyžaduje sladit více agend a jejich pravidla. Jde o relativní náročnost první verze.

| Pořadí a uživatel | Situace a první použitelná verze | Co musí klub dodat a jak pozná přínos |
|---|---|---|
| **1. Služby na závodě** · pořadatel · střední pro interní rozpis | U akce už lze určit pořadatele nebo řidiče. Doplnit stanoviště, čas od–do, potřebný počet lidí a potvrzení služby. Například registrace potřebuje dva lidi od 8 do 10 a bar jednoho od 9 do 12. Vedoucí ihned uvidí mezeru i po odřeknutí. | Použít rozpis z jednoho minulého závodu. Na srovnatelné akci sledovat neobsazená místa den před startem, čas přípravy a počet telefonátů kvůli obsazení. |
| **2. Dopad uzavření dráhy** · správce areálu · menší až střední pro čtecí náhled | Správce zadá sportoviště a interval. KIS vedle sebe ukáže dotčené skupinové tréninky, individuální lekce a veřejné rezervace s odkazem a odpovědnou osobou. Obsluha už dnes umí zrušit jednotlivý termín. | Ověřit napojení plánů na sportoviště. Na jednom minulém uzavření porovnat náhled s ručním seznamem. Chybějící vazbu ukázat jako údaj k prověření. [Kalendář](../kalendar_sportovist.php), [operace nad rezervacemi](../includes/venue_operations.php), [veřejné termíny](../includes/public_velodrome.php) |
| **3. Rozpočet a výsledek soustředění** · vedoucí akce a hospodář · střední | Před vypsáním akce zadat plán ubytování, dopravy, startovného a příjmů při zvoleném počtu účastníků. Po akci porovnat plán s doloženými příjmy a vypořádanými výdaji. Ukázat, kolik peněz ještě čeká na doklad či přiřazení. | Hospodář vybere jednu uzavřenou akci a vysvětlí rozdíly proti vlastnímu vyúčtování. Záloha, její vyúčtování a vratka se musí projevit ve správných sloupcích bez dvojího součtu. [Finanční případ akce](../includes/club_event_work.php), [pravidla započtení peněz](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md) |
| **4. Dotační složka** · hospodář a vedení · větší | Pro jeden skutečně používaný titul založit období, termíny a odpovědnou osobu. Připojit existující doklady s částkou hrazenou z daného zdroje, zobrazit zbytek a sestavit pracovní přehled podle vzoru poskytovatele. | Vybrat jedno uzavřené vyúčtování. Účetní porovná součty i jednotlivé doklady a ověří případ děleného financování. Pro každý ročník vycházet z jeho vlastních podkladů. Příklad poskytovatelské dokumentace nabízí [výzva NSA Můj klub 2026](https://nsa.gov.cz/dotace/vyzva-8-2026-muj-klub-2026/). |
| **5. První návštěva nového člena** · rodina a registrář · menší | Po přijetí ukázat první doložený termín, místo srazu, co přinést a kontakt na skupinu. Pokud má nabídka více možných skupin, připadne registráři úkol místo upřesnit. | Vyzkoušet na dvou kroužcích včetně přijetí v půlce období. Rodič podle portálu správně určí první návštěvu. Porovnat dotazy „kam a kdy máme přijít“ před pilotem a po něm. [Moje programy](../booking/moje_programy.php), [rodinné úkoly](../includes/family_tasks.php) |
| **6. Nábor od zájmu po nástup** · koordinátor mládeže · střední | Zájemce o kroužek dostane pozvánku na ukázkovou lekci. Koordinátor zobrazí pozvané, skutečně příchozí, přijaté a ty, kdo hledají jiný termín. Využít evidovaný zájem, čekací listiny a existující přijetí. | Vybrat jeden náborový běh. Zjistit počet přijatých z účastníků ukázky a rodin čekajících na odpověď. U sourozenců a opakovaného zájmu ověřit správné přiřazení. [Zájemci](../shop_product_interests_admin.php), [přijetí](../club_program_admissions_admin.php) |
| **7. Způsobilost a zástup trenéra** · vedoucí sportu · střední | U kvalifikace či klubového proškolení evidovat doloženou platnost a rozsah. Při hledání záskoku ukázat volného trenéra, jeho vztah ke skupině a stav požadovaného podkladu. Výběr potvrdí vedoucí. | Vedoucí vyjmenuje činnosti, kde tento údaj skutečně potřebuje. U jednoho záskoku rozezná platný, prošlý a neověřený podklad. [Svěření trenérů](../coach_scope_admin.php), [plánování tréninku](../planovany_trenink_form.php) |
| **8. Závazky výboru a partnerů** · tajemník · střední | Ze zápisu schůze nebo dohody s partnerem vybrat konkrétní plnění, vlastníka, datum a doklad splnění. Například dodat fotografie z akce partnerovi do dohodnutého termínu. Využít vzor pracovních případů a existující soukromé uložení podkladu. | Tajemník projde dvě poslední schůze a jednu dohodu. Smysl má pilot, pokud najde opakované závazky spravované jinde. Na následující schůzi dohledá otevřené body i doklad splnění. [Provozní případy](../includes/operational_cases.php), [klubová rozhodnutí](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md) |
| **9. Měsíční přehled vedení** · výbor a vedoucí sportu · menší až střední pro jednu skupinu | Při rozhodování, zda otevřít další kroužek, zobrazit aktivní členy k datu, obsazenost, skutečnou docházku, poptávku po jiném termínu a dostupnou kapacitu. U každého čísla uvést období, definici a pokrytí daty. | Porovnat jednu skupinu s podklady vedoucího. Neuzavřená docházka musí být vidět jako mezera. Měřit čas přípravy rozhodnutí a počet ukazatelů, které dnes vedení přepisuje. [Příprava období](../includes/season_preparation.php), [docházka](../coach_attendance.php), [provozní přehled](../includes/admin_operational_overview.php) |

### Jak vybrat první pilot

**Začal bych rozpisem služeb na jedné domácí akci.** Klub už má akci, datum a odpovědné lidi. První verzi může pořadatel obsloužit sám. Stačí zadat místa, zapsat obsazení a označit, kdo službu potvrdil. Potvrzování přímo rodinou, hromadné zprávy a propojení se skutečnou obsluhou pokladny lze posoudit až podle výsledku. Stav obsazení služby sám o sobě nikomu neuděluje přístup k pokladně.

1. Pořadatel projde rozpis posledního domácího závodu a označí, kde musel lidi shánět nebo kam zapisoval změny dvakrát. Jestli všechny služby spolehlivě vyřeší současný seznam odpovědných osob, vybrat další námět.
2. Na příští akci předem zaznamenat délku přípravy, počet neobsazených míst den před startem a dodatečné telefonáty. Ověřit konkrétní změnu během přípravy, například odřeknutí jednoho ze dvou lidí na registraci a převzetí jeho služby náhradníkem.
3. Po akci s pořadatelem rozhodnout, zda lze příště opustit paralelní tabulku. Pokud klub nyní nejvíc zatěžují dotazy nových rodičů, vzít bod 5 jako menší první změnu. Pokud hospodář uzavírá sezonu, upřednostnit rozbor jedné akce podle bodu 3 před stavbou dotační agendy.

**Rozhodnutí, která pořadí ovlivňují.** Půjčované vybavení vlastník výslovně vyňal z rozsahu. Kreditní peněženka čeká na finanční rozhodnutí. KIS už má roční přehled plateb, soukromý ICS, seznam rodinných úkolů i evidenci zdravotních podkladů. U těchto oblastí dává smysl zkoušet konkrétní cestu uživatele a doplnit zjištěnou mezeru. [Rozhodnutí klubu](CLUB_COMPLETION_DECISIONS.md), [backlog členských služeb](plan-eshop-tymova-evidence/11-backlog-hodnota-pro-cleny.md).

### Rozsah předání

Analýza dokončena, devět rozšíření má stav **KONCEPT**. Výběr pilotu patří vedení a odpovědné osobě uvedené u návrhu. Podkladem je společný kód, agendové stránky, otevřené návrhy a dostupné záznamy klubu. Rozhovory s obsluhou, měření současných časů a přihlášená uživatelská přejímka pro tuto analýzu mají stav **NOT RUN**.

Místní ověření dokumentace ve Windows prošlo. `php tools/check-current-docs.php` a `git diff --check` mají výsledek **PASS**. Samostatná kontrola potvrdila všech 45 různých místních cílů odkazů v prosincovém rozboru.

Dokumentace byla commitována a větev odeslána k revizi. Stav při předání je otevřený [PR #593](https://github.com/KovoPraha/evidenceTreninku/pull/593).

## Historický podklad ze srpna 2026

> **Status v projektu (4. 8. 2026):** Informační produktový podklad, nikoli
> schválená roadmapa. Tvrzení o právu, účetnictví, přínosu a náročnosti jsou
> hypotézy k ověření. Implementace se řídí kanonickým milníkem M2 a rozhodnutími
> vlastníka.

**Projekt:** Evidence tréninků + e‑shop + KIS (TJ Kovo Praha)
**Datum:** 2026‑08‑04
**Charakter:** produktově‑inovativní úhel. Ne chyby, ale **hodnota** — co ještě propojit, dotáhnout a přidat, aby uživatelé (rodiče, sportovci, trenéři, vedení) měli lepší službu. Každý nápad je zakotvený v tom, co aplikace **už dnes sbírá nebo umí**, aby to nebyly plané sny, ale realizovatelné kroky.

---

## Vůdčí myšlenka

Aplikace už dnes sbírá nečekaně bohatá data: **docházku, tréninková měření (výkon, čas, převod, RPE, segmenty), závody, soupisky napříč sezonami, rodinné vazby, platby a odměny za docházku (Kč/trénink), rezervace sportovišť.** Většina téhle hodnoty se ale nikam „nevrací" uživateli. Největší příležitost není přidávat nové moduly, ale **uzavřít smyčky** nad daty, která už máte: *trénuj → vidíš pokrok → jsi motivovaný → zůstáváš v klubu → utrácíš získaný kredit → klub roste.*

Nápady jsou seřazené podle poměru hodnota/úsilí do čtyř skupin: **Rychlé výhry**, **Větší sázky**, **Napojení navenek** a **Moonshoty**.

---

## A. Rychlé výhry (nízké úsilí, využívají existující data)

**A1 — Roční potvrzení o zaplacení pro slevu na dani / příspěvek zaměstnavatele.**
V Česku si rodiče mohou nechat proplatit sportovní aktivity dětí (zaměstnavatel, benefity, případně daňové úlevy). Aplikace už zná všechny platby a účastníky. Jedno tlačítko „Stáhnout potvrzení za rok 2026" → PDF se jménem dítěte, částkami a účelem. **Extrémně žádaná věc rodiči, minimální práce** (data máte, přidá se jen generátor PDF). Skvělý „aha" moment.

**A2 — Kalendář ke stažení / synchronizaci (ICS).**
Tréninky, události, rezervace velodromu a závody export do `.ics` + odkaz „Přidat do Google/Apple kalendáře". Rodič má termíny dítěte automaticky v telefonu. Data máte, jde jen o ICS feed s tokenem. Obrovský UX skok za pár hodin práce.

**A3 — „Sezónní shrnutí" à la Spotify Wrapped.**
Už máte `generuj_story.php` (generování story obsahu) i tréninková měření a docházku. Na konci sezony/pololetí vygenerovat sportovci a rodiči hezkou vizuální kartu: počet tréninků, najeté km, nejlepší segment, docházková série, posun oproti loňsku. **Motivace + sdílitelný marketing klubu zadarmo.**

**A4 — Rodičovský týdenní přehled (push/e‑mail digest).**
Push notifikace už v aplikaci jsou (`push_helper`). Jednou týdně: „Anička byla na 2/2 trénincích, nový osobák na 200 m, v sobotu výjezd — potvrďte účast." Drží rodiče v obraze bez jejich námahy a snižuje no‑show.

**A5 — Docházkové série a odznaky.**
Z docházky, kterou stejně počítáte kvůli odměnám, udělejte i motivaci: série („5 tréninků v řadě"), odznaky, měsíční žebříček skupiny. Nulová nová data, čistě prezentace nad existujícím.

**A6 — Připomínky nezaplacených předpisů a expirujících objednávek.**
Expirace pending objednávek už existuje; přidejte jemné automatické připomenutí platby (predpis/QR) 2 dny před splatností. Méně ruční práce ekonoma, méně propadlých plateb.

---

## B. Větší sázky (vyšší hodnota, střední úsilí)

**B1 — Uzavřít kreditní smyčku: odměna za docházku → útrata v e‑shopu.**
Tohle je podle mě **nejsilnější nápad**. Už dnes evidujete odměnu Kč za trénink (`sportovec_obdobi`, `prehled_kreditu`) a máte e‑shop s klubovými cenami. Propojte to: nasbíraný kredit jde utratit za dres, soustředění, startovné nebo pronájem velodromu. Vznikne návykový flywheel (trénuj → vydělej → utrať v klubu → zůstaň). Kreditní wallet už máte na roadmapě (Změna 2) — tímhle mu dáte smysl a tah. Pozor: účetní/právní rozhodnutí D‑009 to musí posvětit (odměna vs. peníze), takže rozdělte na „reward" kapsu (čerpatelná ve shopu) a „cash" zvlášť.

**B2 — Osobní progres a osobáky (athlete dashboard).**
Máte měření kolo/běh/posilovna (vzdálenost, čas, převod, váha, opakování, RPE) i segmenty. Postavte sportovci/rodiči jednoduchý graf pokroku a tabulku osobních rekordů (PB). Dnes se data zapisují, ale nikdo z nich nevidí trend. **Z evidence uděláte trenérský i motivační nástroj.**

**B3 — Klubové segmentové žebříčky.**
Segmenty s časy (a fotkami) už máte (`sprava_segmentu`). Udělejte z nich klubové KOM/QOM a věkové žebříčky — zdravá soutěživost, obsah pro nástěnku i sociální sítě. Skvěle sedí na dráhový/silniční klub.

**B4 — Monitoring tréninkové zátěže a wellness.**
RPE už sbíráte. Agregujte týdenní zátěž na sportovce a upozorněte trenéra na skok/přetížení (jednoduchý acute:chronic poměr). Volitelně krátký „jak se dnes cítíš" check‑in od sportovce. **Prevence přetrénování a zranění = velká hodnota u dětí a dorostu.**

**B5 — Retenční radar (kdo odpadá).**
Z docházky poznáte, komu klesá účast — první signál odchodu z klubu. Trenér/vedení dostane list „3 děti, které v posledních 3 týdnech vynechaly", než je ztratíte. Napojení na rollover: automaticky nabídnout přihlášku na další sezonu těm, co končí (rollover už umíte).

**B6 — Digitální souhlasy, zdravotní způsobilost a GDPR self‑service.**
Souhlasy k událostem už máte verzované. Rozšiřte na: souhlas s fotkami, prohlášení o zdravotní způsobilosti (s expirací a připomínkou obnovy), a self‑service export osobních dat pro rodiče. **Méně papírů, splněné compliance, méně administrativy.**

**B7 — Členská karta do peněženky telefonu (Apple/Google Wallet pass).**
Z jednotného profilu vygenerovat digitální členskou kartu s QR — vstup na velodrom, identifikace u trenéra, sleva ve shopu. Moderní dojem, drobná integrace.

---

## C. Napojení navenek (integrace)

**C1 — Napojení na časomíru závodů (máte Velocota Timing na stejném stroji!).**
Unikátní pozice: vedle běží Velocota Timing (`/velocota/…/mereni`). Automatický import výsledků závodů/měření do evidence sportovce místo ručního přepisu → okamžité výsledky v profilu, žebříčcích i story. Máte i `export_uci` — dá se propojit obousměrně.

**C2 — Strava / TrainingPeaks (TrainingPeaks už máte jako budoucí záměr).**
Import aktivit sportovce (km, čas, výkon) automaticky doplní tréninková měření — sportovec nemusí nic přepisovat. Segmenty se dají párovat se Stravou. Začněte read‑only importem, ať to není velký závazek.

**C3 — Upload .FIT/.GPX a rozbor souboru z cyklopočítače.**
I bez Stravy: nahraj soubor z Garminu/Wahoo → parser vytáhne výkon, tep, kadenci, čas do měření. Napojení na B2/B4 (progres, zátěž).

**C4 — Automatické párování plateb z Fio (dnes shadow) + chytré upomínky.**
Fio read‑only import už existuje jako návrh. Další krok (po samostatné finanční akceptaci): automaticky spárovat příchozí platbu s předpisem podle VS a označit „uhrazeno" — ušetří ekonomovi hodiny. Kombinovat s A6.

**C5 — Doprava Packeta pro e‑shop (už na roadmapě F7).**
Dresy a zboží doručit domů/na výdejní místo. Uzavře e‑shopovou zkušenost.

**C6 — Počasí pro venkovní tréninky a velodrom.**
K plánovanému tréninku/rezervaci ukázat předpověď; automatické upozornění „zítra déšť, trénink v hale?". Drobnost s velkým UX efektem u venkovního sportu.

**C7 — Sdílení a komunikace: carpooling a týmový feed k výjezdům.**
Události/výjezdy už máte. Přidejte ke každé akci jednoduchou koordinaci odvozů („kdo koho veze") a týmový feed s výsledky/fotkami. Komunita = retence.

---

## D. Moonshoty (velká vize, delší horizont)

**D1 — AI trenérský asistent nad vlastními daty.**
Nad měřeními, docházkou a závody: shrnutí sezony sportovce v lidské řeči, návrh, na co se zaměřit, upozornění na anomálie. Ne „chatbot", ale asistent, který čte data, která už máte.

**D2 — Predikce progrese a talentu napříč věkovými kategoriemi.**
Máte historii U13→U15→U17 a měření. Dlouhodobě lze modelovat vývoj a pomáhat trenérům s výběrem i individualizací — s velkou opatrností a etikou u dětí.

**D3 — Dashboard pro vedení klubu (KPI).**
Jedna obrazovka pro výbor: členská základna, docházka, obsazenost, příjmy z e‑shopu/předpisů, retence, naplněnost velodromu. Data máte roztroušená; agregace z nich udělá řídicí nástroj.

**D4 — Klubový „marketplace" a bazar.**
Rodiče prodávají/darují dětská kola a vybavení uvnitř klubu přes existující e‑shop infrastrukturu. Komunitní hodnota + oběh vybavení.

---

## Prioritizace (můj návrh pořadí)

| Pořadí | Nápad | Proč teď | Úsilí | Nové vs. plán |
|---:|---|---|---|---|
| 1 | A1 Roční potvrzení o platbě (daně) | Okamžitá hmatatelná hodnota rodiči, data hotová | Nízké | **Nové** |
| 2 | A2 Kalendář ICS | Velký UX skok za málo práce | Nízké | **Nové** |
| 3 | B1 Kredit → e‑shop (uzavřít smyčku) | Retenční flywheel, staví na existující odměně | Střední | Rozšiřuje plán #2 |
| 4 | B2 Osobní progres/PB | Zhodnotí data, co se stejně zapisují | Střední | **Nové** |
| 5 | A4 Rodičovský týdenní digest | Drží rodiče, snižuje no‑show | Nízké | **Nové** |
| 6 | C1 Napojení na Velocota časomíru | Unikátní výhoda, konec ručního přepisu výsledků | Střední | **Nové** |
| 7 | B5 Retenční radar + auto‑nabídka další sezony | Přímý dopad na členskou základnu | Střední | **Nové** (staví na rolloveru) |
| 8 | A3 Sezónní shrnutí (Wrapped) | Motivace + marketing zdarma, máte generuj_story | Nízké | **Nové** |
| 9 | B4 Monitoring zátěže/wellness | Prevence zranění u dětí | Střední | **Nové** |
| 10 | A6/C4 Upomínky + auto‑párování Fio | Šetří ekonoma | Nízké→Střední | Rozšiřuje shadow Fio |

---

## Jedna věta na závěr

Nemusíte stavět nové velké moduly — stačí **vrátit uživatelům hodnotu z dat, která už sbíráte**: dát rodiči potvrzení a kalendář, dát sportovci vidět svůj pokrok, dát odměně smysl v e‑shopu a dát trenérovi včas vědět, kdo odpadá. To jsou levné kroky s velkým dopadem na spokojenost i na to, jestli lidé v klubu zůstanou.
