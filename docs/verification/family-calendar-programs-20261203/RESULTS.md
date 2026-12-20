# Zkouška rodinného kalendáře a přehledu kroužků

3. prosince 2026 · KIS-VAZBY-01 · vývoj KIS. Obě opravy podle [realizačního plánu](../../RODINNY_KALENDAR_A_EXTERNI_KROUZKY_2026-12-03.md) jsou ve větvi `codex/kis-vazby-20261202`. [PR #569](https://github.com/KovoPraha/evidenceTreninku/pull/569)

## 1. Náhrada v kalendáři

| Zkouška | Výsledek |
| --- | --- |
| Výchozí regrese | Na předchozím kódu dvě nové zkoušky selhaly. Rezervace na cizí soupisce existovala, ale cílová lekce hostovi v rodinné agendě chyběla. |
| Přihlášení a rezervace | **PASS.** Před rezervací je v cílové lekci jen řádný sourozenec. Rodič rezervoval hostovi místo přes formulář *Náhrady*. V programu jsou dvě položky se správným dítětem, místem a časem, pouze u hosta označení „Náhrada“. |
| Storno a opětovná rezervace | **PASS.** Po stornu přes rodičovský formulář host zmizel, sourozenec zůstal jednou. Opětovná rezervace vrátila hostovu událost se stejným UID. V další variantě klub zařadil samotného hosta do cílové soupisky. Druhý rodič nejprve viděl jedinou označenou náhradu. Po stornu přes jeho formulář zůstala právě jedna běžná lekce se stejným UID na webu, v týdenním náhledu i v čerstvém ICS. |
| Týdenní náhled a ICS | **PASS.** V prohlížeči souhlasil počet, dítě a označení s webovou agendou. Čerstvá odpověď soukromého odběru obsahovala správný začátek i konec v UTC. Samostatné regrese prověřily zimní a letní čas, chybějící čas a zrušený plán. |
| Oprávnění | **PASS.** Cizí účet dostal nulu. Po odebrání vazby přihlášený rodič a jeho stávající odkaz ICS viděli už jen sourozence. Druhý oprávněný zástupce nadále viděl hosta. Veřejná agenda soukromou rezervaci nezobrazuje. |

Prohlížečový scénář vychází z připraveného syntetického nároku. Přihlášení, rezervace a storno proběhly běžným rodičovským formulářem. Výchozí schéma, vytvoření rezervace standardní službou a další stavy pokrývají také [integrační testy](../../../tests/Integration/FamilyCalendarFeedTest.php).

## 2. Externě placené kroužky

| Zkouška | Výsledek |
| --- | --- |
| Výchozí regrese | Před opravou rodič viděl jednu ze dvou účastí. Případná objednávka pro dítě se souběžnou externí účastí přehlédla duplicitu. Obě nové regrese zpočátku selhaly. |
| Rodič obou dětí | **PASS.** E-shopové i externě hrazené dítě právě jednou, včetně programu, období a doložené fyzické skupiny. U externí účasti byl text „Úhradu mimo e-shop potvrdil klub.“ Odkaz otevřel rodinný program. |
| Oprávnění a údaje | **PASS.** Zástupce jediného dítěte viděl pouze jeho externí účast. Další zástupce obou dětí viděl účasti bez čísel cizích objednávek. Cizí účet neviděl ani jedno dítě. V odpovědích chyběly interní reference a poznámky. |
| Další objednávka stejného dítěte | **PASS.** Majitel najde vlastní objednávku a sdělení „Účast už je vedena, objednávku ověří klub“. Stránka nenabízí opětovnou aktivaci. |
| Odvolání potvrzení | **PASS.** Po výslovném odvolání ve zkušebních datech rodič viděl, že potvrzení už neplatí, podrobnosti ověří klub a účast trvá. Žádné tlačítko platby či aktivace u externí účasti. |
| Obnovení stránky | **PASS.** Čtyři přihlášené účty provedly v součtu 16 čtení v potvrzeném a odvolaném stavu. Porovnání otisků před a po každé sérii čtení ověřilo shodu objednávek, položek, účastí, jejich událostí a soupisek. |
| Historie a sporné zařazení | **PASS v integraci.** Ruční a alternativní fyzická soupiska, navazující intervaly, mezera, souběh více skupin, pozdější nedoložené členství, ukončená období a papírová objednávka bez majitele. Při nejistotě rodič vidí doložená období a „Zařazení ověří klub“. [Test přehledu](../../../tests/Integration/ClubProgramAccountOverviewTest.php) |

## Prostředí a opakování

Místní izolovaný B1 na Windows, PHP 8.2.12, MariaDB 10.4.32, skutečný Chrome 158.0.8127.91. Kalendář použil tři samostatné relace a rozměry 390 × 844 i 1280 × 800. Kroužky použily čtyři samostatné relace při 390 × 844. Scénáře používají náhodné syntetické rodiny. Pro druhou etapu externí potvrzení i jeho odvolání zapisuje obvyklá klubová služba.

- Browser scénáře lze zopakovat v [místním sandboxu B1](../../../bin/setup-finance-b1-sandbox.ps1) s Chromem a Playwrightem. Nastavit `KIS_BROWSER_UAT=SYNTHETIC-ONLY`. Pokud Playwright není na běžné cestě Node, zadat `PLAYWRIGHT_MODULE`. Z kořene worktree spustit postupně `node tests/Support/FamilyCalendarBrowser.cjs` a `node tests/Support/FamilyProgramsBrowser.cjs`. [Kalendář](../../../tests/Support/FamilyCalendarBrowser.cjs), [kroužky](../../../tests/Support/FamilyProgramsBrowser.cjs)
- **PASS, 74 testů a 759 tvrzení.** Společný místní běh osmi sad pro kalendář, náhrady, kroužky, papírovou registraci a rodičovskou cestu. Historický čtecí profil v MariaDB 10.4.32 zachoval stejný výstup v 16 ze 16 kontrolních scénářů. Dalších pět databázových testů profilu prošlo s 28 tvrzeními.
- Úplný místní běh PHPUnit na Windows před přidáním dvou variant staršího schématu prošel. Celkem 2 583 testů, 61 030 tvrzení, osm podmíněných testů přeskočeno. Původní běh přes Composer překročil časový limit 300 sekund, přímo spuštěné PHPUnit doběhlo bez chyby.
- Statická analýza PHPStan, kontrola stylu, porovnání zdroje stránky a anonymní průchod trasami prošly. Historický kapacitní profil při prvním běhu CI hlásil změnu rodičovské projekce jako změnu administrace. Jeho kontrola nyní rozlišuje čtyři vyjmenované čtecí funkce, porovnává kompletní aktivační cestu a správu s původním zdrojem.
- Historická databáze bez vazby plánu na sportoviště v prvním MariaDB průchodu nedokázala sestavit agendu ani týdenní náhled. Regrese teď ověřuje obě varianty, chybějící sloupec i chybějící tabulku. Host a sourozenec si ponechají datum, čas a vlastní UID, místo zůstane prázdné. Při měření stylů rodinné stránky používá porovnání tutéž účast a šablonu na obou stranách. Jediným rozdílem je původní duplicitní CSS.
- **Otevřená přejímka.** Merge, vydání, vlastní zařízení s automaticky obnovovaným odběrem a porozumění skutečného rodiče při samostatném průchodu jsou samostatné kroky. Při telefonním testu zaznamenat použitý klient a čas obnovení. Klub může použít slovní úlohy v [plánu](../../RODINNY_KALENDAR_A_EXTERNI_KROUZKY_2026-12-03.md).

## Převzetí 21. 12. 2026

[PR #661](https://github.com/KovoPraha/evidenceTreninku/pull/661), verze 8cd9144e. Spojeny úpravy #569 s novějšími popisky mobilních karet a první návštěvou. Vstup i data jen v izolované B1 na Windows. Chrome 159.0.8154.107, PHP 8.2, MariaDB na loopbacku. Odesílání zakázáno.

- PASS FamilyCalendarBrowser.cjs, 390 × 844 a 1280 × 800. Tři přihlášené účty. Nárok bez rezervace, rezervace a storno, sourozenci, cizí rodina, odvolaná vazba v otevřené relaci i ICS, druhý zástupce, souběh se soupiskou a stabilní UID. Rodinná agenda, týden a nové stažení ICS shodné.
- PASS FamilyProgramsBrowser.cjs, 390 × 844. Čtyři přihlášení a 16 načtení. Doložené skupiny, soukromí finančních podkladů, kód jen pro kupujícího, ochrana před dvojí aktivací a odkaz do programu. Potvrzení i jeho odvolání. Čtení nezměnilo otisky údajů o platbách a členství.
- PASS zastavení obou vlastních služeb po testu. Osobní a finanční data klubu nebyla použita. Lidská přejímka na skutečném zařízení NOT RUN.
