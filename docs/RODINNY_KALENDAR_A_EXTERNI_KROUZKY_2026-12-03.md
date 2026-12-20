# Rodinný kalendář a externě placené kroužky

**KIS-VAZBY-01 · obě opravy k revizi, 3. prosince 2026.** Vlastník schválil realizaci obou etap z [produktového průzkumu](KIS_PROPOJENI_MODULU_2026-12-02.md). Vývoj nejprve ověřil storno a sourozence v rodinném kalendáři, poté opravil čtení účastí v části *Moje kroužky*. [Protokol z přihlášených testů](verification/family-calendar-programs-20261203/RESULTS.md)

Plán připravuje vývoj KIS, obsah přejímá vlastník klubu. Podkladem je `origin/main` na `504bbd4b`. Dokumentace pokračuje v samostatném worktree `evidencePavel-vazby-20261202` na větvi `codex/kis-vazby-20261202`, předání v [PR #569](https://github.com/KovoPraha/evidenceTreninku/pull/569). [Registr práce](WORK_PLAN_CURRENT.md)

## Pořadí práce

1. **Náhrada v kalendáři.** Rozšířit společné čtení webové agendy a soukromého odběru. Před předáním ověřit rezervaci, případný překryv se soupiskou, storno a odebrání rodinné vazby.
2. **Externě placené kroužky.** Zpřístupnit oprávněnému rodiči existující účast bez položky e-shopu. Ověřit příjemce, sourozence, stavy úhrady a pravdivé zobrazení zařazení.

Výchozí zkoušky jsou zaznamenané v [produktovém průzkumu](KIS_PROPOJENI_MODULU_2026-12-02.md#ověření-a-doporučený-postup). Ke každému kroku patří cílený test dat, průchod přihlášeným rozhraním a úloha pro rodiče.

## 1. Rezervovaná náhrada v rodinném kalendáři

**Co má rodič zvládnout.** Ve *Sportovním přehledu → Rodinný program* najde například „Čt 16.00 · Dráha · Náhrada · dítě A“. Zjistí, s kterým dítětem, kam a kdy přijít, i když jde na jedinou návštěvu do jiné skupiny. Stejnou informaci uvidí v soukromém kalendáři v telefonu při příští synchronizaci. [Rodinný program na webu](../booking/sportovni_prehled.php), [soukromý odběr ICS](../booking/rodinny_kalendar.php)

**Výchozí stav před opravou.** Stránka *Náhrady* už umí dohledat rezervaci konkrétního dítěte. Funkce `familyCalendarItems()` při sestavení tréninků pro rodinu čte plány přes členství v cílové soupisce. Pro hosta chybí druhý důvod k zobrazení téhož plánu. Společný výsledek dnes odebírají webová agenda, ICS a přes agendu také sedmidenní náhled. [Rezervace](../includes/club_makeup.php), [společné čtení](../includes/family_calendar_feed.php), [týdenní náhled](../includes/family_weekly_summary.php)

### Kroky vývoje

1. **Zachytit chybu před opravou.** Propojit dva stávající syntetické základy. Dítě A z úterní skupiny má jednu rezervaci na čtvrtek v cizí skupině. Dítě jiné rodiny je v cílové soupisce řádně. Rezervaci založit standardní službou a v testu vyžádat přesně den cílové lekce. U hosta prokázat rozdíl mezi jednou rezervací a prázdným kalendářem. [Test náhrad](../tests/Integration/ClubMakeupTest.php), [test kalendáře](../tests/Integration/FamilyCalendarFeedTest.php)
2. **Přidat rezervaci jako další zdroj.** V `familyCalendarItems()` použít už ověřená ID osob. Jedním dávkovým dotazem načíst jejich řádky z `club_makeup_reservations` ve stavu `booked`, spojit `target_plan_id` na `planovane_treninky.id` a vybrat plánovanou lekci v požadovaném rozsahu včetně krajních dnů. Datum, čas a sportoviště převzít z cílové lekce. Host nepotřebuje členství v cílové skupině. Vznik nároku, platbu a kapacitu již řešila rezervační služba. Na starším schématu bez tabulky rezervací dál funguje dosavadní čtení rozvrhu.
3. **Sloučit oba důvody do jedné události.** Klíč tvoří dítě a cílový plán. Zachovat stávající identitu události `family-training-{plan_id}-person-{sportovec_id}` i kategorii „Rodinný trénink“. Označení „Náhrada“ dát do názvu viditelného v seznamu a telefonu. Přidání či odebrání důvodu nesmí vytvořit druhý kalendářový záznam. Použít stávající převod času a escapování ICS. [Sestavení tréninku](../includes/family_calendar_feed.php), [vykreslení ICS](../includes/public_calendar_feed.php)
4. **Ověřit všechny výstupy a cenu čtení.** Porovnat skutečně vrácenou agendu, náhled týdne a počet, UID, čas a místo ve vygenerovaném ICS. Zahrnout rodinu s více dětmi a více termíny, změřit počet dotazů i na MariaDB 10.3/11.4. Počet dotazů na rezervace nemá růst s každým dítětem nebo lekcí. Zachovat stávající paritní sadu pro rodiny bez náhrad. Týdenní zkouška používá živý náhled, dříve vytvořený dopis má vlastní uložený obsah. [Test čtení](../tests/Integration/FamilyCalendarReadOptimizationTest.php), [měření](../tests/Support/FamilyCalendarReadProfile.php)

### Výjimky a očekávaný výsledek

| Situace při příštím načtení | Co uvidí rodič a co ověří tester |
| --- | --- |
| Pouze volné místo, omluva nebo nevyčerpaný kredit | V rodinném kalendáři z toho nevznikne plán cesty. Až rezervace `booked` přidá konkrétní termín hosta. |
| Dítě je host a později vstoupí do cílové soupisky | Jedna položka se stejným UID. Při stornu zůstane řádný trénink bez označení náhrady. U dítěte bez členství zmizí celá položka. |
| Dva sourozenci jdou na stejnou lekci | Dvě rozlišitelné položky podle dítěte. Storno jednoho neovlivní druhého. Storno a opětovná rezervace téhož cíle pro stejné dítě obnoví původní UID. |
| Klub zruší plán nebo nabídne náhradní termín | Zrušený plán zmizí. Nový termín se hostu zobrazí po nové platné rezervaci, případně samostatně z řádného členství. Pouhá nabídka přesunu nestačí. Historické `attended`, `no_show` a `cancelled` nezakládají náhradovou položku. [Zrušení a přesun](../includes/training_closure.php) |
| Špatně zadané nebo chybějící údaje o čase a místě | Zobrazení přebírá známé údaje cílové lekce. U nezadaného začátku ukáže datum a „čas zatím neurčen“, v ICS celodenní událost. Při chybějícím místě nevypíše domnělou adresu. Ověřit i převod známého začátku v Praze v letním a zimním čase a dosavadní pravidlo ICS pro chybějící konec. |
| Dva zástupci, odebraná vazba, cizí rodina | Při každém čtení rozhoduje aktuální schválené oprávnění k osobě. Po odebrání vazby zmizí dítě jen příslušnému účtu, příp. zůstanou jiní oprávnění sourozenci. Druhý oprávněný zástupce dítě stále vidí. Veřejný kalendář osobní náhradu nezveřejní. [Rodinné vazby](../includes/family_portal.php) |
| Změněný nebo odvolaný token, prodleva telefonu | Starý token po rotaci či odvolání vrátí 404. Platný token dotčeného účtu po odebrání vazby vrací už jen oprávněné osoby. ICS při stornu vynechá událost z aktuální odpovědi. Ověřit samostatně nový obsah serveru a následnou obnovu klienta. |

### Jak to převezme rodič

Na testovacím účtu s ověřenou vazbou připraví klub dvě děti a budoucí čtvrteční lekci s přesným místem. Tester zaznamená výchozí rezervaci na stránce *Náhrady*. Rodič začne na běžném úvodním přehledu na mobilu.

1. Zadání zní **„Které dítě jde ve čtvrtek na náhradu, v kolik a kam?“** Rodič odpoví z rodinného programu bez otevření stránky Náhrady a bez nápovědy. Tester porovná dítě, začátek a místo se zdrojem.
2. Rodič otevře rodinný **odběr** v kalendářové aplikaci, kterou skutečně používá. Po synchronizaci vyhledá stejnou událost právě jednou. Zaznamená se název klienta, čas poslední obnovy a výsledek. Jednorázově importovaný soubor není aktualizovatelný odběr.
3. Tester připraví dvě varianty storna. Rodič popíše, co mu v rodinném programu a po nové synchronizaci v telefonu zůstalo. U hosta očekáváme žádný termín, u řádného člena jednu běžnou lekci. Pokud nová odpověď serveru souhlasí a telefon ji ještě nepřevzal, přejímka telefonu zůstane otevřená.

## 2. Externě placené kroužky v přehledu Moje kroužky

**Co má rodič zvládnout.** Rodič zaplatil za jedno dítě přes e-shop, u druhého klub potvrdil úhradu mimo e-shop. V části *Moje kroužky → Účasti a zařazení do soupisek* najde obě děti, u každého program, období a doložené zařazení. Pozná, zda má vůbec něco dělat. Nemusí kvůli zobrazení již aktivní účasti zakládat další objednávku. [Stránka Moje kroužky](../booking/moje_programy.php)

**Výchozí stav před opravou.** `clubProgramEnrollmentsForAccount()` vyžaduje spojení přes objednávkovou položku i objednávku. Externí účast smí mít `source_order_item_id = NULL` a může vzniknout nad existujícím zařazením do soupisky. Současný přehled navíc hledá na soupisce odkaz vytvořený aktivací objednávkové položky. Samotné uvolnění vazby na e-shop by dítě zobrazilo, ale mohlo by zároveň neprávem hlásit chybějící zařazení. [Zdroj přehledu](../includes/club_program.php), [založení externí účasti](../includes/club_program_external_payment.php), [význam stavů externí úhrady](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md)

### Kroky vývoje

1. **Zafixovat výchozí příklad.** Dvě děti téhož rodiče mají ve stejné nabídce dvě aktivní účasti, e-shopovou a externí. V testu vyžadovat obě právě jednou a nulu pro cizí účet. Přidat druhého zástupce jen jednoho dítěte. Zachovat scénáře běžné objednávky, čekající identity, ukončeného období a papírového přijetí. [Test přehledu](../tests/Integration/ClubProgramAccountOverviewTest.php), [test externího potvrzení](../tests/Integration/ClubExternalPaymentTest.php)
2. **Číst od účasti a dítěte.** Povinný základ tvoří účast, osoba, nabídka a program. Objednávkovou položku a objednávku načíst volitelně. Nadále vyžadovat aktivní ověřený účet a právě platnou schválenou vazbu `self` nebo `guardian`. Plátce ani podobné jméno nejsou náhradou za toto ověření. Místo `e.*` vrátit výslovný seznam polí pro rodinnou stránku. Kód objednávky zobrazit jen oprávněnému majiteli této objednávky. Platební reference, interní poznámka, údaje plátce a potvrzující osoby rodinný pohled nepotřebuje.
3. **Doložit zařazení pro správné období.** U objednávkové účasti zachovat existující výslovnou vazbu `source_ref` a podporu starších dat. U externí účasti dohledat dítě v příslušných fyzických soupiskách nabídky podle `clubProgramPhysicalTeamIds()` a datovaného intervalu. Pokud údaje dokládají pokrytí celého období, zobrazit je. Při částečném, chybějícím nebo nejednoznačném pokrytí uvést doložitelné období a „Zařazení ověří klub“. Pozdější členství nesmí posloužit jako důkaz dřívějšího. Více odpovídajících řádků nerozmnoží účast. V testu zahrnout mapování nabídky do jiné fyzické soupisky a otevřený konec platnosti. [Pravidla programů](club-programs.md)
4. **Upravit obě místa, kde se rodič rozhoduje.** Ve spodním přehledu účastí uvést dítě, nabídku, platnost, stav zařazení a srozumitelný další krok. U externí účasti bez objednávky vynechat prázdný kód i akce „Zaplatit“ či „Aktivovat“. V horním seznamu vlastních objednávek opravit kontrolu jiné aktivní účasti na stejnou osobu a nabídku. Dnešní podmínka `other_enrollment.source_order_item_id <> oi.id` přehlíží hodnotu `NULL`, přestože zápisová služba již duplicitu odmítá. Zohlednit i tuto možnost, ukázat „Účast už je vedena, objednávku ověří klub“ a potlačit nabídku duplicitní aktivace. U ostatních objednávek zachovat další kroky i přechod do jejich detailu. [Čtení a aktivace](../includes/club_program.php), [vyhodnocení stavu řádku](../includes/club_program_account_status.php)
5. **Prověřit skutečnou stránku.** Načíst přihlášený mobilní pohled jako plátce, další oprávněný zástupce a cizí účet. Ověřit texty, odkazy, počet účastí i nepřítomnost interních finančních údajů v odpovědi. Porovnat před a po načtení počty a stavy objednávek, účastí a potvrzení. Opakované otevření přehledu má být pouze čtení. [Regrese rodičovské cesty](../tests/Integration/ParentJourneyAcceptanceTest.php)

### Výjimky a očekávaný výsledek

| Situace | Co uvidí rodič a co ověří tester |
| --- | --- |
| Externí potvrzení `confirmed`, žádná objednávka | Jedna účast správného dítěte, období a zařazení. Text „Úhradu mimo e-shop potvrdil klub“. Rodič může pokračovat do rodinného programu. |
| Potvrzení je `revoked` nebo chybí | Řádek účasti se řídí stavem a platností účasti. Při odvolání lze uvést „Potvrzení externí úhrady už neplatí. Podrobnosti ověří klub.“ Stav `unconfirmed` sám nedokládá dluh. Nevyžadovat novou platbu ani zpětně neměnit rezervace. U běžné úhrady e-shopem neruší odvolané externí potvrzení doklad e-shopu. |
| Budoucí, skončená nebo zrušená účast | Historie a budoucí období mají vlastní označení. Dvě různá období téže osoby mohou dát dva řádky. Jedna účast doložená dvěma způsoby dává jeden řádek. |
| Ručně vedená soupiska, přestup či překryv více soupisek | Samotná soupiska nezaloží účast. Existující účast s nejistým zařazením zůstane vidět s pokynem pro klub. Papírové přijetí může mít objednávkovou položku i bez účtu plátce, takže jej nelze označit za externí jen podle chybějícího účtu. |
| Zástupce jiného dítěte, bývalý plátce, čekající žádost | Uvidí pouze účasti osob s právě platným oprávněním. Po odvolání vazby k jednomu dítěti zůstane vidět druhé oprávněné dítě. Druhý schválený zástupce může vidět účast bez přístupu k cizí objednávce. Vlastní dosud nespárovaná přihláška zůstává mezi objednanými obdobími podle stávajících pravidel. |
| Zaplacená externí účast a nová objednávka pro stejné dítě a nabídku | Jedna aktivní účast dole. Nahoře se případná vlastní objednávka řeší jako samostatný případ pro klub. Při další návštěvě nic samo nevznikne, nezruší se ani nevrátí. |

**První návštěva jako další možné rozšíření.** K ověření obou účastí stačí viditelnost a správné zařazení. Pro informaci, kam přijít, lze nabídnout odkaz na existující *Rodinný program*. Pravidelný týdenní slot programu a konkrétní plán skupiny jsou odlišné údaje. Více nabídek může sdílet stejnou soupisku. Datum první lekce konkrétní nabídky uvést až tam, kde je její vazba k plánu doložená a termín leží v průniku platností nabídky, účasti a soupisky. Jinak nabídnout rozvrh skupiny nebo sdělit, že termín upřesní klub. [Rozvrhy a sdílené soupisky](club-programs.md), [rodinný program](../booking/sportovni_prehled.php)

### Jak to převezme rodič

1. Klub na testovacích datech připraví jedno dítě s objednávkou a druhé s již potvrzenou externí účastí. Zadání pro rodiče zní **„Najděte kroužky obou dětí. Do které skupiny patří, od kdy do kdy chodí a máte teď něco vyřídit?“** Rodič uspěje, pokud v *Moje kroužky* správně přiřadí obě děti, program a období a u potvrzené externí účasti rozpozná, že další úhrada ani aktivace nejsou potřeba.
2. Druhý testovací rodič má oprávnění pouze k externě vedenému dítěti. Najde jedinou účast. Tester porovná zobrazená pole s očekáváním. Cizí účet nenajde žádné z obou dětí a na žádném z těchto pohledů se neobjeví interní finanční poznámka.
3. V připravené variantě má klub potvrzení externí úhrady odvolané, účast nadále běží. Rodič vlastními slovy vysvětlí, co se změnilo a s kým to případně řešit. Pokud sdělení vyloží jako ukončení kroužku nebo pokyn znovu zaplatit, upraví se text a úloha se opakuje.

## Předání a vyhodnocení

| Co se předává | Kdo ověří a jak se zapíše výsledek |
| --- | --- |
| Výchozí stav · **PASS pro reprodukci obou mezer**, 3. 12. 2026 | Znovu spuštěné služby na syntetické SQLite 3.39.2 v paměti, PHP 8.2.12, proti kódu odpovídajícímu `504bbd4b`. Jeden host měl jednu rezervaci a 0 položek v agendě, ICS i týdenním náhledu. Řádný člen měl 1 událost v ICS. Ze dvou existujících účastí rodič viděl 1, cizí účet 0. [Základ a metoda](KIS_PROPOJENI_MODULU_2026-12-02.md#ověření-a-doporučený-postup) |
| Obě opravy a regrese · **PASS** | Ověřeno na SQLite a na místní MariaDB se syntetickými rodinami. Kalendář používá stejnou identitu dítěte a lekce pro běžný trénink i rezervovanou náhradu. Přehled účastí vyhodnocuje zvlášť zařazení, období a zdroj externího potvrzení. [Podrobné výsledky](verification/family-calendar-programs-20261203/RESULTS.md) |
| Přihlášená zkouška z pohledu rodiče · **PASS** | V Chromu prošly rezervace, storno a opětovná rezervace, sourozenci, odebrání oprávnění, aktuální soukromý ICS a týdenní náhled. Ve druhé etapě prošly pohledy plátce, dalšího zástupce a cizího účtu i odvolání externího potvrzení. [Očekávání a skutečnost](verification/family-calendar-programs-20261203/RESULTS.md) |
| Převzetí skutečnou rodinou a odběr na telefonu · **NOT RUN** | Po vydání rodič na vlastním zařízení provede úlohy obou etap výše. Klub zaznamená klienta, čas poslední synchronizace, rozpoznání dítěte a termínu i pochopení textu po odvolání platby. |
| Předání k revizi | [PR #569](https://github.com/KovoPraha/evidenceTreninku/pull/569) obsahuje kód, testy a dokumentaci. Vydání a produkční přejímka jsou otevřené. Každou čtecí změnu lze vrátit samostatně. |

## Převzetí pro společné vydání

21. 12. 2026 · Marek a vývoj KIS. [PR #661](https://github.com/KovoPraha/evidenceTreninku/pull/661) přebírá #569, řeší překryv s mobilními kartami a zachovává novější funkce. [Opakovaný test v Chromu](verification/family-calendar-programs-20261203/RESULTS.md#převzetí-21-12-2026) PASS. Stav vydání v [aktuálním přehledu](CURRENT_STATE.md).
