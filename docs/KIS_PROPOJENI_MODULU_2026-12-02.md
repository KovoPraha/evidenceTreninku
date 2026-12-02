# Kde mohou moduly KIS lépe spolupracovat

**KIS-VAZBY-01 · 2. prosince 2026 · KONCEPT k výběru vlastníkem.**
Zadání pokrývá produktový průzkum, pracovní prompt, návrhy a jejich předání. Vlastníkem priorit je vedení klubu. Podklad připravil plánovač KIS nad verzí `e3bc3db0` z `origin/main`, ve větvi `codex/kis-vazby-20261202`, worktree `evidencePavel-vazby-20261202`. [Registr práce](WORK_PLAN_CURRENT.md)

## Pracovní prompt pro další průchody

> Jsi produktový plánovač cyklistického klubu. Vezmi jeden obyčejný den konkrétního člověka. Co se snaží rozhodnout, komu dnes volá, mezi kterými obrazovkami přechází a kterou informaci vyplňuje podruhé? Začni událostí, třeba přesunem lekce, opravou docházky, úhradou za dvě děti nebo výměnou trenéra. Sleduj její důsledky až k poslednímu člověku, pro kterého se něco mění. Projdi stejnou cestu opačně: co může příjemce udělat, když výsledek nesedí?
>
> U každého předání pojmenuj zdroj údaje, přesnou osobu nebo položku, čas platnosti, okamžik rozhodnutí, oprávněného příjemce a místo opravy. Rozliš plátce, účastníka, zákonného zástupce a přihlášený účet. Vyzkoušej i sourozence, dva zástupce, přestup mezi soupiskami, souběh akcí, chybějící údaj, pozdní opravu a odvolané oprávnění. Jak se liší záměr, potvrzení, skutečnost a její oprava? Kdo má vidět jen výsledek a kdo potřebuje znát důvod?
>
> U každé příležitosti dohledávej vlastníka dat v kódu či schématu, otevřený plán a důkaz rozsahu. Uveď, co už člověk může udělat dnes, co je pouze navržené a co přesně přidáváš. Inspiraci odjinud převeď na konkrétní rozhodnutí klubu a přilož primární zdroj. Kde dostupnost nebo četnost neznáš, napiš, co by ji doložilo.
>
> Navrhni nejmenší užitečnou změnu na místě, kde člověk pracuje. Nový modul zdůvodni vlastním procesem, odpovědnou rolí a životním cyklem. Uveď přínos, závislost, výjimku, očekávaný výsledek zkoušky a způsob měření. Seřaď nápady podle přínosu pro lidi, připravenosti dat, náročnosti a následků chyby. Skonči jedním prvním krokem a otázkami, jejichž odpovědi by pořadí opravdu změnily.

## Způsob ověření a rozsah práce

Průzkum prošel od registru a starších auditů přes uživatelské cesty až ke konkrétním čtecím a zápisovým službám. Výsledkem je mapa dvanácti oblastí a jedenáct návrhů s kritérii přijetí. U dvou nejslibnějších návrhů šlo konkrétní mezeru reprodukovat v paměťové databázi. Pořadí vychází z doloženosti vazeb a náročnosti změny. Četnost problému a lidskou přejímku může potvrdit až klub.

## Co už dnes klub může použít

Mapa sleduje, kdo pořizuje skutečnost a pro koho má její další použití cenu. Základem jsou [uživatelská příručka](uzivatelska-prirucka.md), [mapa cest a ukládání dat](../outputs/data-flow-audit-2026-10-19/DATOVE_TOKY_KOD.md), [analýza oddílové agendy](NONSHOP_FUNCTIONAL_ANALYSIS_2026-10-24.md) a níže uvedené doménové zdroje. Aktuální nasazení a rozsah přejímky jednotlivých funkcí dokládá [CURRENT](CURRENT_STATE.md).

| Oblast | Co již navazuje | Rozlišení, které rozhoduje o dalším kroku |
| --- | --- | --- |
| Evidence a přijetí | Registrář ověřuje osobu, papírové či elektronické podklady, verze souhlasů a vazbu k účtu. Rodina vidí oprávněné profily a úkoly. [Rodinná cesta](PARENT_JOURNEY_2026-10-20.md), [evidence členů](MEMBER_EVIDENCE_IMPLEMENTATION_2026-11-02.md) | Přijetí do klubu, aktivace účtu, právo jednat za dítě a nákup kurzu jsou samostatná rozhodnutí. |
| Soupisky, kroužky a kalendáře | Datované zařazení a hierarchie určují skupinové termíny, přijatá účast patří konkrétní nabídce. Existuje veřejný rozvrh i osobní rodinná agenda a ICS. [Soupisky](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md), [programy](club-programs.md), [rodinný program](plan-eshop-tymova-evidence/12-milnik-m3-clenska-hodnota.md) | Jedno dítě může mít více soupisek. Členství v cílové skupině a jednorázová hostující rezervace mají různé zdroje. |
| Omluvy, tréninky a náhrady | Předběžná odpověď, omluva, uzavřená skutečná docházka, nárok, rezervace a čerpání tvoří sled kroků. Finance mohou doložit i externě placenou účast. [Trénink a náhrady](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md), [externí úhrady](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md) | U náhrady rozhoduje stav konkrétní rezervace. Samotné potvrzení externí platby nevytvoří kredit. Odvolání potvrzení samo nepřepíše minulá čerpání. |
| Zdravotní podklady a činnost | Registrář ověřuje dokument, trenér a rodina mohou ve svém rozsahu číst stav. Uzavřená docházka, závodní činnost a opravy jsou dohledatelné. [Sportovní a zdravotní agenda](MEMBERSHIP_SPORTS_R25_R30_IMPLEMENTATION.md) | Účel, rozhodný den, stav ověření a oprávnění rozhodují o tom, co lze při konkrétní akci použít. |
| Výkon, výsledky a výstupy | Evidence propojuje tréninky a závody s měřeními, má segmenty, zátěžové testy, výstupy pro trenéry a generování story. Existují pravidla pro jednotky i stavy závodního výsledku. [Formuláře a toky](formulare-tok-dat.md), [kvalita měření](sports-data-quality.md) | Shodná vzdálenost sama nestačí k porovnání výkonů. DNS, DNF a chybějící údaj znamenají různou věc. |
| Akce a logistika | Kalendář pracuje s částmi akce, nominací, přihláškami, čekáním na místo, lidmi, vozidly a kolizemi. Na kartě zajištění se setkává účast i stav výdajových případů. [Klubové akce](club-events-k3.md), [zajištění](../includes/club_event_work.php), [kalendář akcí](../includes/club_calendar.php) | Přihlášený, nominovaný a skutečný účastník mohou být tři různé seznamy se zcela oprávněným rozdílem. |
| Sportoviště, velodrom a lekce | Interní rezervace prostor, veřejné hodiny, individuální lekce a zákaznické rezervace používají termíny sportovišť. [Rezervace](formulare-tok-dat.md), [velodrom](public-velodrome-shop-m18.md), [obsazení drah a prostor](../includes/venue_calendar.php) | Díl sportoviště, místo pro sportovce a skutečně přítomný člověk mají různé jednotky. |
| E-shop a sklad | Košík obslouží více dětí, slevy a dopravu. Objednávka má položky, peněžní podíly, rezervace zboží, částečné výdeje, vratky a výměny. [Příjemci položek](shop-beneficiaries.md), [sklad a výdej](INVENTORY_R18_R24_IMPLEMENTATION.md) | Plátce nemusí být příjemcem. U fyzické výměny sleduje sklad kus a finance případnou peněžní opravu zvlášť. |
| Příspěvky, účetnictví a odměny | Předpis, skutečný pohyb a jeho rozdělení, opravný doklad, uzávěrka a předání účetní mají vlastní stavy. Výdaje, zálohy i výkazy odměn navazují na podklady. [Peněžní kniha](ACCOUNTING_LEDGER_R13_R16.md), [klubová administrativa](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md), [měsíční členství](MONTHLY_MEMBERSHIP_PLAN.md) | Jedna platba může krýt více účelů. Předaná záloha, uznaný výdaj a proplacení nesmějí vytvořit trojí náklad. |
| Komunikace a pracovní pozice | Rodinné úkoly, pracovní případy s vlastníkem, zvoneček, historie zpráv, ruční kontakt i týdenní souhrn už mají své místo. [Rodinné úkoly](../includes/family_tasks.php), [provozní případy](../includes/operational_cases.php), [pracovní upozornění](STAFF_NOTIFICATIONS_2026-11-06.md) | Předání zprávy transportu, potvrzení člověkem, přihláška a účast se prokazují různými záznamy. |
| Bar, veřejná TV a zázemí | Bar má katalog, receptury, skladová místa, pokladnu, zveřejněné menu a exportní kontrakt. Obsluha TV vydává revize programu. [Bar](BAR_INTEGRATION_PLAN_2026-11-05.md), [účetní rozhraní](BAR_ACCOUNTING_ADAPTER_PLAN_2026-11-05.md), [TV](TV-PROGRAMY.md) | Veřejná obrazovka smí použít zveřejněnou nabídku. Provozní dostupnost zboží i schválené účetní převzetí mají své zdroje. |
| Externí zdroje, předání a správa | Platební a přepravní adaptéry, řízené importy, exporty, audit, obnova a rozpracovaná synchronizace svazu mají své plány. [Provozní inventura](CLUB_OPERATIONS_SOURCE_INVENTORY.md), [ČSC/Sportsoft](CSC_SPORTSOFT_READ_SYNC_PLAN_2026-11-07.md), [aktuální registr](WORK_PLAN_CURRENT.md) | Pro automatické převzetí potřebuje klub určený zdroj, stabilní identitu a pravidlo pro spor. Shoda jména sama nestačí. |

## Kam má smysl investovat

Pořadí je doporučení plánovače. Úsilí je relativní. „Malé“ znamená čtení z existujících zdrojů v jedné uživatelské cestě. „Střední“ přidává porovnání více agend nebo novou podobu výstupu. „Větší“ vyžaduje novou evidenci či rozhodnutí více rolí. Četnost situací a skutečně uspořený čas klub zatím nezměřil.

| Pořadí | Příležitost a příjemce | Úsilí a rozhodující závislost | Jak poznáme přínos v pilotu |
| --- | --- | --- | --- |
| 1 | Rodina najde rezervovanou náhradu v kalendáři | Malé · vazba rezervace na dítě a cílový plán existuje | Rodina najde čas a místo bez otevření stránky Náhrady. |
| 2 | Rodina pozná první lekci po přijetí do programu | Malé až střední · ověřit vazbu nabídky na termín u společných soupisek | Počet přijetí, u kterých lze ukázat jeden doložený první termín, a počet dotazů na první návštěvu. |
| 3 | Rodina zjistí, který kus objednávky ještě čeká na výdej | Malé až střední · historické varianty a příjemci mají různé pokrytí | Rodič správně určí zbývající kusy a důvod, proč čekají. |
| 4 | Pořadatel vidí, proč se liší seznam přihlášených a účastníků | Střední · společná identita, výslovný stav pro externí osobu | Počet nevysvětlených rozdílů před odjezdem a čas k jejich vyřízení. |
| 5 | Registrář zkontroluje platnost podkladu na všechny dny soustředění | Střední · klub určí požadovaný účel a které části se osoby týkají | Počet mezer poprvé nalezených až při odjezdu a počet chybných výzev. |
| 6 | Pořadatel před přesunem termínu vidí dotčené osoby a rezervace | Střední pro náhled, větší pro evidenci převzetí změny | Čas na vyřízení změny a počet účastníků bez dosažitelného kontaktu či potvrzení. |
| 7 | Vedoucí sportu rozhodne, zda vypsat další lekci | Střední · shodné období, odlišení jednotek a doloženost docházky | U kolika rozhodnutí lze doložit poptávku, volný prostor i pokrytí docházkou. |
| 8 | Hospodář vysvětlí hospodaření konkrétní akce | Střední až větší · vazba peněžního přídělu na řádek akce, pravidla účetní | Kolik řádků hospodář vysvětlí bez vlastního přepočtu v tabulce. |
| 9 | Sportovec s trenérem porovná dva skutečně srovnatelné pokusy | Střední · disciplína, způsob měření a údaje ve stejné kvalitě | U každého zobrazeného srovnání lze doložit oba zdroje i důvod srovnatelnosti. |
| 10 | Pořadatel obsadí konkrétní časové směny | Větší · odpovědnost za převzetí, zrušení a náhradu | Počet neobsazených časových úseků a ručních telefonátů před akcí. |
| 11 | Návštěvník na recepci vidí nejbližší veřejnou hodinu dráhy | Malé až střední · schválený snímek TV a pravidlo čerstvosti | Kolikrát obsluha znovu přepisuje údaj, který už je ve veřejném programu. |

## Rodina, která má zítra někam přijít

### 1. Host na náhradě v rodinném kalendáři

Dítě z úterní skupiny má rezervovanou čtvrteční náhradu u jiné skupiny. V přehledu náhrad ji rodič najde. Funkce `familyCalendarItems()` však sestavuje tréninkovou část agendy podle členství v cílové soupisce ke dni lekce. Rezervace náhrady přitom už má dítě, cílový plán i stav `booked`. Webová rodinná agenda a soukromý odběr ICS sdílejí stejnou čtecí funkci. [Rodinný kalendář](../includes/family_calendar_feed.php), [rezervace náhrad](../includes/club_makeup.php), [stránka Náhrady](../booking/nahrady.php), [soukromý ICS](../booking/rodinny_kalendar.php)

**První změna.** Rodina uvidí například „Čt 16.00 · Dráha · náhrada úterní lekce“. Stačí číst potvrzenou rezervaci a platný cílový termín, převzít jeho čas a místo a připojit původ účasti. Pokud dítě vstoupí mezitím i do cílové soupisky, musí stále dostat jednu položku se stabilní identitou dítě + cílový plán. Sourozenci na stejném termínu potřebují každý svůj záznam. Bez rezervace jsou volné místo i samotný kredit pouze možnost. Storno rezervace odebere důvod „náhrada“. Řádné členství může dál opravňovat k zobrazení téhož termínu. [Opravy, storna a přesuny lekce](../includes/training_closure.php)

**Přejímka.** Dítě mimo cílovou soupisku má v nově načtené agendě i ICS tentýž čas a místo právě jednou. Druhá rodina jej nevidí. Po zrušení rezervace host v obou výstupech zmizí, po odvolání vazby účet neuvidí jeho osobní položky. Kontrolovat odpověď serveru a pak zvlášť obnovu v telefonu, který může mít starší kopii kalendáře.

### 2. První návštěva po schválení přihlášky

Rodič koupí dvěma dětem kurz. Jedna účast je schválená, u druhé registrář ještě ověřuje, pro koho byla zaplacena. U objednané položky už KIS umí zobrazit pravidelný týdenní čas i při čekání na platbu. Rodič potřebuje datum první skutečně naplánované lekce včetně výjimek a přesunů. Navíc seznam schválených účastí v části Moje kroužky povinně spojuje účast s položkou a objednávkou. Při externí úhradě může být vazba na položku prázdná, takže zde chybí samotný řádek dítěte. [Moje programy](../booking/moje_programy.php), [služba programu](../includes/club_program.php), [externě uhrazené účasti](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md), [cesta od objednávky k přijetí](PARENT_JOURNEY_2026-10-20.md)

**První změna.** Nejprve zahrnout oprávněnému zástupci aktivní účast bez objednávky. Původní potvrzení platby a údaje cizího plátce zůstávají ve finanční agendě. Pak na řádku dítěte připojit první odpovídající lekci z průniku účasti v nabídce, členství ke dni tréninku a platného termínu. U čekající žádosti se zobrazí odpovědná role a další krok pro rodiče, pokud ho má. [Pravidla pro termíny a osoby](../includes/training_rsvp.php)

**Přejímka.** Předchozí pololetí, zrušená lekce a termín před platností členství se přeskočí. Pokud dvě nabídky na jedné soupisce sdílejí několik možných termínů bez jednoznačné vazby, rodina uvidí „Klub upřesní první termín“. Plánovač dohledá konkrétní nabídku. U stejné rodiny zůstane druhé dítě ve vlastním stavu. Registrář má stejnou provozní informaci pro rodinu odbavenou na papíře.

### 3. Co ještě zbývá vyzvednout

Dvě děti mají v jednom nákupu dresy a kurz. Jeden dres už klub předal a připravuje výměnu S za M. U druhého rodič čeká na výdej. Sklad pohyby zná podle `order_item_id`, objednávka zobrazuje řádky, dopravu a stav platby. Do stávajícího detailu doplnit k fyzickému řádku variantu, vydané a zbývající množství, uvolněnou rezervaci a případnou výměnu. Příjemce převzít jen z doložené vazby konkrétní položky. [Detail rodičovské objednávky](../booking/objednavka.php), [výdej](../includes/shop_fulfillment.php), [výměny a finanční řešení vratky](../includes/shop_returns.php)

**Přejímka.** U prvního dresu rodič přečte „Převzato S, velikost M rezervována k výměně“, u druhého „Čeká na výdej“. Kurz nevstoupí do počtu kusů. U staršího zboží s nedoloženým výdejem se ukáže „Výdej nelze z evidence určit“. Vrácení kusu do skladu, příprava náhradní velikosti i peněžní vratka jsou samostatné kroky. Rodič uvidí jen objednávku, pro kterou má oprávnění.

## Jedna klubová akce od přihlášky po vyúčtování

### 4. Kdo je přihlášený, kdo nominovaný a kdo skutečně jel

Před závodem trenér řeší dítě na seznamu k odjezdu, které rodinná registrace ještě neukazuje jako potvrzené. Karta zajištění už staví vedle sebe plánovanou a skutečnou účast. Registrace má vlastní životní cyklus a u potvrzené nominace s plátcem již služba umí propojit registraci a případný předpis. Doplnit ke konkrétní osobě třetí údaj z registrace a vysvětlení rozdílu. Dokud akce neproběhla, „skutečnost dosud nezapsána“ je očekávaný výsledek. [Karta zajištění](../includes/club_event_work.php), [přihlášky a čekací listina](../includes/club_event_registration.php), [nominace a počty](../includes/club_calendar.php), [export účastníků](../includes/club_event_export.php)

**Přejímka.** Jedno dítě je potvrzené, druhé z téže rodiny čeká na úhradu a klub má v doprovodu externího řidiče. Děti mají vlastní řádky, řidič patří mezi doprovod a identita se nedopočítává ze jména. Zpětná oprava skutečné účasti ukáže poslední revizi. Trenér vidí jen povolený provozní stav, hospodář přejde ve své pozici na předpis. Čtení přehledu nevytváří místa, předpisy ani docházku.

### 5. Platí podklad i poslední den soustředění?

Registrář dnes může zjistit stav podkladu ke zvolenému dni, rodina vidí své úkoly. U vícedenní akce potřebuje před odjezdem odpovědět, zda jsou pokryty všechny dny příslušné činnosti. Spojit potvrzeného účastníka, konkrétní části akce a klubem schválený účel. Výstup má říct například „Pátek pokrytý, pro sobotu chybí ověřený podklad“. Registrář zkontroluje zdroj, rodina dostane konkrétní další krok a trenér jen stav v rozsahu potřebném pro jeho činnost. [Čtení stavu k datu](../includes/medical_activity.php), [rodinné úkoly](../includes/family_tasks.php), [rozhodnutí D18](CLUB_COMPLETION_DECISIONS.md)

**Přejímka.** Pátek kryje první ověřený podklad, sobotu druhý stejného účelu. Ověřit i mezeru mezi nimi, dosud neověřenou obnovu a přesunutí sobotní části o týden. Čekatel se po přijetí přepočte. Když není určen účel nebo účast jen na části akce, uvidí registrář požadavek k posouzení. Rozhodnutí o účasti přísluší určenému člověku.

### 6. Co zasáhne změna odjezdu a kdo o ní ví

Pořadatel zvažuje posun sobotního odjezdu o dvě hodiny. Existují konflikty vozidel, náhled příjemců soupiskové zprávy i záznam osobního předání u některých selhání. Úprava termínu ve službě klubové akce má vlastní omezení pro koncept akce. Nejprve přidat **náhled** rozdílu proti dosavadnímu termínu. Ukáže dotčenou část, rezervace aut, kolize a skupiny lidí, kterých se změna týká. Pokud je přihláška společná pro celou akci, uvést, že přesná účast na jednotlivém odjezdu vyžaduje potvrzení. [Změny termínů](../includes/club_event.php), [kolize vozidel](../includes/club_calendar.php), [náhled komunikace](../includes/roster_message.php)

**Druhá etapa.** Pokud pořadatel takové změny běžně řeší, zavést převzetí konkrétní verze pokynu a ruční záznam osobního předání. U dvou sourozenců může stačit jedna zpráva oprávněnému účtu a pořadatel přitom vidí pokrytí po osobách. Při další změně času zůstane dřívější potvrzení u starého času. Před předáním znovu ověřit vazbu příjemce. Stav „předáno transportu“ nechává převzetí otevřené. Kdo smí měnit už zveřejněnou akci a zda stačí potvrzení jednoho zástupce, určí klub. [Oprávnění příjemce](../includes/roster_message_recipient.php), [osobní řešení komunikace](../includes/club_event_notification.php)

## Rozhodnutí pro provoz, sport a vedení

### 7. Má cenu vypsat další hodinu dráhy?

Vedoucí potřebuje odlišit plnou kapacitu, opakovaně odmítnutý zájem a několik přihlášek téže osoby. Pro jednu srovnatelnou skupinu a období dát vedle sebe doložené čekání tam, kde existuje čekací listina, místa držená objednávkami, účast z uzavřených lekcí a volné díly sportoviště v kandidátním čase. V první verzi agregát vedoucímu pomůže rozhodnout, který termín má osobně prověřit s trenérem. U nabídky bez evidence čekajících zůstane poptávka neznámá. [Kapacita a držená místa](../includes/club_program_capacity_read.php), [registrace na akci](../includes/club_event_registration.php), [sportoviště](../includes/venue_calendar.php), [uzavření docházky](../includes/training_closure.php)

**Přejímka.** Dva díly na hodinu znamenají dvě dílohodiny. Dvanáct dětí na téže lekci představuje dvanáct osob. Když z šesti termínů trenéři uzavřeli čtyři, přehled výslovně uvede pokrytí 4/6 a počítá skutečnou účast pouze z těch čtyř. Sdílené kapacity více nabídek a čekatel přihlášený vícekrát potřebují samostatnou kontrolu. Hypotéza o vhodném čase se ověří nabídkou konkrétním zájemcům až po rozhodnutí klubu.

### 8. Jak dopadlo hospodaření konkrétní akce?

Hospodář před vyúčtováním soustředění potřebuje rozlišit předepsanou cenu, přiřazenou úhradu, vrácené peníze, uznaný výdaj a nevypořádanou zálohu. KIS už umí přidělit části společné objednávky, navázat výdaje na akci, držet verze i předat podklady účetní. Doplnit čtecí rozpad na zdrojové řádky pro jednu akci a jedno rozhodné datum. U každé částky musí být zřejmé, proč k akci patří. Řádky s chybějící vazbou zůstanou v seznamu k rozdělení, s vlastníkem dalšího kroku. [Podíly objednávky](../includes/club_finance.php), [výdaje a zálohy](../includes/club_expenses.php), [peněžní kniha](ACCOUNTING_LEDGER_R13_R16.md), [předání účetní](CLUB_ADMINISTRATION_R31_R37_IMPLEMENTATION.md)

**Přejímka.** Platba za dres a startovné přispěje k příjmům akce pouze přídělem na startovné. Záloha a její vyúčtování nevytvoří dvojitý výdaj. Opravný doklad vystavený po uzávěrce musí mít dohledatelný vztah k dříve předanému období. Definici přehledu a společné náklady potvrdí hospodář s účetní. Až pokud klub pravidelně připravuje konkrétní dotační výkaz, lze na stejných zdrojích zkusit výpočet podle jeho definice osoby, dne nebo výkonu.

### 9. Dva srovnatelné cyklistické pokusy

V backlogu už jsou osobní rekordy a pokrok. První výřez může trenér použít před dalším měřením: na kartě jednoho sportovce vedle sebe otevře dva pokusy na stejném úseku a uvidí čas, rozdíl a odkazy na původní trénink či závod. Začít jednou klubem zvolenou disciplínou s jednoznačnou délkou, způsobem startu a měření. Pokud tyto podmínky klub dnes nezaznamenává, první krok je jejich označení u příštího měření. [Dřívější návrh V5](plan-eshop-tymova-evidence/11-backlog-hodnota-pro-cleny.md), [kontrakt jednotek a výsledků](sports-data-quality.md), [měření na kartě sportovce](../includes/athlete_measurement_list.php)

**Přejímka.** Dva řádky 200 m mohou být letmý a pevný start. Dokud chybí tato informace, oba záznamy zůstávají čitelné a pořadí ani rozdíl se nevypočte. Nejednoznačný historický čas, diskvalifikace a zátěžový test mají jiné užití. Ověřit soukromé zobrazení u oprávněného trenéra a sportovce. Před přípravou grafu spočítat, u kolika dvojic klubu lze srovnatelnost skutečně doložit.

### 10. Směny při závodě jako možný nový modul

KIS už zná pořadatele, trenéry, auta a řidiče u akce. Pokud klub opakovaně shání lidi na konkrétní čas, dává smysl rozšíření se samostatnou odpovědností pořadatele. Uvede místo, roli, interval a počet lidí. Dobrovolník nebo pořadatel obsadí konkrétní úsek. Směna pak může být potvrzená, vrácená, převzatá náhradníkem a po akci označená za odpracovanou. [Lidé a vozidla na akci](../includes/club_calendar.php), [zajištění](../includes/club_event_work.php), [pravidla odměn D04–D06](CLUB_COMPLETION_DECISIONS.md)

**Přejímka.** Ze dvou potřebných lidí u prezentace přijde jeden jen na první hodinu. Přehled ukáže přesný nepokrytý interval. Omluva dítěte sama nezruší směnu jeho rodiče. Externí člověk se přidělí výslovně a může se domluvit osobně. Odpracování směny samo nezaloží peněžní nárok. Před rozvojem zjistit, zda stejný problém vzniká na opakovaných akcích.

### 11. Veřejný program dráhy na recepci

Obsluha TV dnes publikuje konkrétní revizi snímků. Veřejné hodiny má klub v kalendáři a bar vydává vlastní nabídku. Volitelný snímek „Dnes na dráze“ by do schváleného TV programu četl nejbližší **zveřejněný** termín. Umožnit také odkaz na právě publikovanou nabídku baru, pokud to má pro danou obrazovku smysl. [TV programy](TV-PROGRAMY.md), [veřejný kalendář](../includes/public_calendar_feed.php), [publikované menu](../includes/bar/offers.php)

**Přejímka.** Po stažení hodiny z nabídky se snímek při další úspěšné obnově změní. Při výpadku zdroje po stanovené době přejde na neutrální klubový snímek. Soukromé rezervace, jména a pracovní poznámky na veřejný vstup vůbec nepatří. Ověřit na skutečné recepční TV čitelnost času a místa z obvyklé vzdálenosti.

## Co jsme převzali odjinud a co už má KIS

- Spond u plné akce nabízí uvolněné místo dalšímu čekajícímu a pracuje s termínem pro odpověď. KIS již má čekací listinu a povýšení přihlášky. Přínosem pro příležitosti 4 a 6 je čitelně ukázat, jak nově potvrzená osoba vstoupí do seznamu k odjezdu a ke komu má dorazit aktuální pokyn. [Spond – Features in events](https://help.spond.com/app/en/articles/129730-features-in-events), [registrace KIS](../includes/club_event_registration.php)
- TeamSnap umožňuje členům převzít volný úkol u konkrétní akce. Pro klub z toho u příležitosti 10 plyne přesnější otázka: kdo obsadí prezentaci od 8 do 9 hodin, kdo ji převezme poté a kdo smí náhradu potvrdit? [TeamSnap – Create Team Assignments](https://helpme.teamsnap.com/article/387-create-and-sign-up-for-team-assignments)
- Starší náměty již zahrnují osobní kalendář, týdenní souhrn, progres, retenci, kredit a integrace. M3 dokládá čtecí přehledy a dobrovolný rodinný souhrn. Roční přehled uhrazených služeb již existuje. Případný výstup s konkrétním účelem potřebuje potvrzení klubu. Peněženka pro odměny a TrainingPeaks zůstávají samostatné záměry. Výpůjčky vybavení majitel už dříve vymezil mimo rozsah. [Audit nápadů](AUDIT-PRILEZITOSTI-A-NAPADY.md), [hloubkový audit](AUDIT-PRILEZITOSTI-HLOUBKOVE.md), [milník M3](plan-eshop-tymova-evidence/12-milnik-m3-clenska-hodnota.md), [schválené hranice](CLUB_COMPLETION_DECISIONS.md)
- V době průzkumu byl zápis tréninku z Telegramu v samostatném [PR #563](https://github.com/KovoPraha/evidenceTreninku/pull/563). Čtení a posuzování údajů ČSC/Sportsoft má vlastní plán a otevřené větve. Příležitosti 1–8 se obejdou bez výsledku těchto integrací. [Plán ČSC/Sportsoft](CSC_SPORTSOFT_READ_SYNC_PLAN_2026-11-07.md)

## Ověření a doporučený postup

**Ověření mezery u náhrady · místní syntetická reprodukce PASS.** Na výchozí verzi `e3bc3db0` použil jednorázový pokus PHP 8.2.12 a SQLite 3.39.2 v paměti. Nad základem `ClubMakeupTest::fixture()` vznikly kredit přes `clubMakeupFinalizeSource()` a rezervace přes `clubMakeupReserve()`. Dvě syntetické ověřené rodiny měly odlišný vztah k cílové soupisce. Do čtecí části byly doplněny potřebné sloupce podle `FamilyCalendarFeedTest`. [Základ rezervace](../tests/Integration/ClubMakeupTest.php), [základ kalendáře](../tests/Integration/FamilyCalendarFeedTest.php)

| Pozorování před případnou změnou | Rodina hosta mimo cílovou soupisku | Kontrolní rodina běžného člena cílové soupisky |
| --- | --- | --- |
| Cílová lekce mezi rezervovanými náhradami | 1 ve stavu `booked` | Kontrola nevyžadovala rezervaci |
| Tatáž lekce v datech rodinného kalendáře | 0 | 1 |
| Tatáž lekce ve vygenerovaném ICS | 0 událostí | 1 událost |
| Webová agenda / náhled týdenního souhrnu | 0 / 0 | Samostatně neměřeno |

**Ověření mezery u externě uhrazeného kroužku · místní syntetická reprodukce PASS.** Ve stejném prostředí vznikly podle existujícího testu dvě aktivní účasti ve stejné nabídce s platnými soupiskami a dvěma schválenými vazbami na jednoho rodiče. První dítě mělo položku objednávky. Druhé mělo potvrzenou externí účast a prázdné `source_order_item_id`. Z obou účastí vrátila `clubProgramEnrollmentsForAccount()` rodině **1 ze 2**, pouze účast s objednávkou. Cizímu účtu vrátila **0 ze 2**. Tím je doložena mezera konkrétního seznamu. Zkouška připravila syntetický stav přímo a nezkoušela zadání úhrady. [Integrační test a příprava dat](../tests/Integration/ClubProgramAccountOverviewTest.php), [čtení účastí](../includes/club_program.php)

Jde o výstupy skutečných služeb nad umělými údaji. Přihlášený produkční průchod, chování kalendářových aplikací a četnost případů v klubu zůstávají **NOT RUN**. U ostatních příležitostí je důkazem průchod zdroji, přínos a výsledky uvedených přejímek jsou hypotézy k ověření.

**První rozhodnutí.** Doporučuji vybrat příležitost 1. Má reprodukovanou mezeru, existující zdroj a jeden společný bod pro web i ICS. Před vývojem nechat jednoho rodiče na syntetickém příkladu najít rezervovanou náhradu a zaznamenat cestu. Po změně zopakovat tutéž úlohu, zkontrolovat přesný počet a čas položek, storno, druhou rodinu, sourozence a obnovu jednoho skutečného kalendářového klienta. Úspěch znamená, že rodič správně řekne kam a kdy přijít bez přechodu na stránku náhrad.

**Co může pořadí změnit.** Jestli převažují dotazy nově přijatých rodin, má přednost příležitost 2. Pokud rodiny volají hlavně kvůli částečným výdejům nebo se blíží velké soustředění, má větší okamžitý přínos 3 nebo 4–5. Na jedné skutečné akci lze nejprve pozorovat pořadatele, registráře a hospodáře při běžné práci a zaznamenat jen druh nesrovnalosti, počet otevřených přehledů a čas. Odpovědi rozhodnou, zda další investici věnovat seznamu k odjezdu, organizaci směn nebo vyúčtování.

**Předání.** Dokumentace byla commitnuta, pushnuta a předána v otevřeném [PR #569](https://github.com/KovoPraha/evidenceTreninku/pull/569) z větve `codex/kis-vazby-20261202` do `main`. Místní `php tools/check-current-docs.php` a `git diff --cached --check` prošly. Aktuální výsledky CI a stav začlenění jsou přímo u PR. O výběru prvního výřezu rozhodne vedení klubu. [Registr](WORK_PLAN_CURRENT.md), [deník](EVENT_LOG.md).
