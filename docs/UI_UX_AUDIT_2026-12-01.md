# UI-UX-AUDIT-01 — hloubková kontrola rozhraní (1. 12. 2026)

Stav: NASAZENO / PŘIHLÁŠENÉ A LIDSKÉ UAT OTEVŘENÉ. Vlastník: vývoj KIS; zadání vlastníka 1. 12. 2026 povolilo kontrolu, přímé opravy a následně výslovně merge a deploy. Větev `codex/uiux-audit-20261201`, [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) sloučený do `main` jako `94536963`; worktree `C:\Users\Marek\Documents\Codex\evidence-uiux-audit-20261201`, původní základ `a90c1cc9`. Registr: [UI-UX-AUDIT-01](WORK_PLAN_CURRENT.md#ui-ux-audit-01--hloubková-kontrola-rozhraní-1-12-2026).

## UX-CESTY-01

[PR #663](https://github.com/KovoPraha/evidenceTreninku/pull/663) · Push a samostatné předání v draftu. Převzat souběžný main `9b98e959`. Kontrola dokumentace a diffu PASS. CI na PR, merge a vydání NOT RUN.

21. 12. 2026 · Audit HOTOVO, návrhy KONCEPT · [Registr](WORK_PLAN_CURRENT.md#ux-cesty-01). Marek / vývoj KIS, větev `codex/ux-cesty-20261221`, worktree `evidencePavel-ux-20261221`, základ `72edb146`. Samostatné zadání k auditu a návrhům. Bez implementace, změn v provozu a vydání.

Cíl je najít překážky od první volby po potvrzení a následnou obsluhu. Ověřit rodiče kupujícího kroužek, rodinu závodníka, jeho vlastní účet, posilovnu i dráhu a běžný e-shop. Na místní MariaDB s ukázkovými daty projít mobil a desktop, rozlišit odezvu a pracnost, projít pracovní pozice a návazné výjimky. Přijmout po doložení nálezů, priorit, ověřitelných cílů a mezí. [Výsledky a přejímka](verification/ux-cesty-20261221/RESULTS.md) a [matice 11 pozic](verification/ux-cesty-20261221/POZICE.md) samostatně doplňují [#660](https://github.com/KovoPraha/evidenceTreninku/pull/660). Další krok je výběr oprav vlastníkem. Navazuje na [správu](KIS_ADMIN_UX_2026-12-13.md) a [mobilní audit](KIS_MOBILNI_AUDIT_2026-12-08.md).

## Rozsah a postup

- Prověřit veřejné vstupní cesty, navigaci, e-shop, kalendáře, přihlášení a formuláře na desktopu i mobilu; podle dostupnosti oddělené syntetické databáze také role rodiče, sportovce, trenéra a správce.
- Kontrolovat dokončitelnost toků, srozumitelnost stavů, mobilní přetékání, klávesnici, přístupné názvy a reakci při chybě. U každého nálezu zapsat reprodukci, dopad, opravu a ověření před/po.
- Čtecí produkční průchod může doplnit lokální kontrolu, ale produkční zápisy, migrace, odeslání a skutečné platby nejsou tímto zadáním povolené.
- Opravit reprodukované vady v tomto worktree, otestovat cíleně, spustit kontrolu dokumentace a diffu, předat v PR. Merge, nasazení a lidská přejímka jsou samostatné kroky.

## Varianty, závislosti a akceptace

Přednost má skutečný prohlížeč proti pouhé statické prohlídce kódu; statická kontrola doplní stránky, které vyžadují nedostupnou roli. Závislostí pro přihlášené toky jsou výhradně bezpečné syntetické účty a oddělená testovací databáze. Akceptace: každý ověřený nález má reprodukční kroky a kontrolu po opravě; neověřené oblasti jsou výslovně `NOT RUN`; dokumentace, PHP syntaxe změn a `git diff --check` jsou PASS.

## Nález UI01 a volba opravy

Produkční anonymní katalog 1. 12. vykresloval všech 19 stránkovacích odkazů v jednom řádku; při 390 px byl `scrollWidth=561` a stránky 16–19 ležely mimo obraz. Stejná konstrukce by rostla s katalogem. [Rozhodnutí D2026-12-01-UI01](DECISION_LOG.md#d2026-12-01-ui01--omezené-stránkování-katalogu): zobrazit okno pěti čísel, první/poslední stranu, případné výpustky a předchozí/další; řádky se mohou zalomit. Oproti pouhému skrytí přesahu zůstane každá cílová strana dostupná. URL zachová kategorii, hledání a řazení.

## Zjištění, opravy a další krok

Zahájeno z čistého `origin/main`; cizí rozpracovaná hlavní kopie zůstala nedotčená. V anonymní produkci byl reprodukován UI01. V oddělené syntetické databázi byly prověřeny hlavní trasy rodiče, sportovce, trenéra, registráře a systémového správce. Opraven UI01 (stránkování a mobilní šířka), UI02 (automatické vyplňování přihlášení/registrace) a UI03 (ikona webu). Přesné počty, kroky, PASS/FAIL/NOT RUN a meze jsou v [protokolu](verification/ui-ux-audit-20261201/RESULTS.md). Úplná sada `composer test` prošla: 2570 testů, 60 830 assertions, 8 skipped; kombinovaný head `e1944ea7` po převzetí SEC02 měl 20/20 CI SUCCESS. Produkční vydání prošlo, další krok je přihlášené a lidské UAT relevantních rolí.

## Schválené vydání 1. 12. 2026

Vlastník výslovně zadal „sloučit a nasadit“ pro UI-UX-AUDIT-01. Rozsah této práce: změny [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565), bez nové migrace, importu, rozesílky nebo změny obchodních přepínačů. Souběžně schválený bezpečnostní [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) (SEC02) byl sloučen do `main` jako `b7d8bc94`; jediný následný deploy `main` zahrne oba PR. Před merge #565 převzít nový `main`, zachovat změny SEC02, ověřit slučitelnost a všechny CI kontroly přesného head commitu. Poté sloučit schválenou cestou, ověřit merge SHA v `main` a spustit výhradně `.github/workflows/deploy-production.yml` z `main` s `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`. Workflow musí potvrdit předletovou kontrolu, zálohu, migrace bez čekajících kroků, aktivaci a HTTP smoke. Čtecí postcheck porovná živé assety a mobilní stránkování s nasazeným commitem. Při chybě zastavit další operace a ověřit skutečný živý SHA; technický deploy nenahrazuje přihlášené ani lidské UAT.

## Výsledek společného vydání 1. 12. 2026

Po převzetí SEC02 prošel přesný head `e1944ea7` 20/20 CI, [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) byl sloučen jako `94536963`. Jediný chráněný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) z `main` na stejném SHA skončil SUCCESS: testy, předletová kontrola, ověřená produkční záloha, migrace, zachování variabilních symbolů, kontrola zdravotního indexu, aktivace a HTTP smoke. Import kroužků byl přeskočen; `uat_schvaleno=false`. Anonymní živý [postcheck](verification/ui-ux-audit-20261201/RESULTS.md#produkční-vydání-a-čtecí-postcheck-1-12-2026) potvrdil katalog, formuláře, asset a SEC02 403. Přihlášená produkční přejímka rodiče, sportovce, trenéra a registráře, fyzická zařízení a skutečné transakce zůstávají `NOT RUN`.

## KIS-CESTY-01

21. 12. 2026 · Audit HOTOVO v uvedeném rozsahu · Návrhy KONCEPT. Vlastník analýzy vývoj KIS, priority určuje Marek.
[Registr](WORK_PLAN_CURRENT.md#kis-cesty-01) · [Deník](EVENT_LOG.md) · [Rozhodnutí](DECISION_LOG.md).
Samostatný pracovní strom C:/workspace/kis-cesty-1221, větev `codex/kis-cesty-20261221`, GitHub main `72edb146`.

Zadání vlastníka pokrývá průchod od výběru kroužku, termínu i zboží přes účet, platbu a potvrzení, dále rodinnou a závodnickou agendu i následnou obsluhu klubu. Jen audit a návrhy, bez změn aplikace, ostrého nákupu, rozesílání či nasazení.
Porovnali jsme návaznosti obrazovek s [mobilní přejímkou](KIS_MOBILNI_AUDIT_2026-12-08.md) a [administrací](KIS_ADMIN_UX_2026-12-13.md). Závislosti jsou dostupnost syntetických dat, rolí a testovacího prostředí. Akceptace vyžaduje konkrétní překážku, důkaz, dopad a test návrhu pro každou roli, oddělení dnešních a dřívějších ověření a vyznačení nezměřených částí. Další krok je rozhodnutí o prioritách a přejímka s testovacími účty.

### Co řešit nejdřív

Nejdůležitější je úplný seznam finančních úkolů. Pro zákazníky má nejširší dopad kratší cesta od výběru k potvrzení, pro tým viditelnost příštího tréninku i přes hranici měsíce. Priorita vychází z následku chyby a počtu dotčených cest. Nemáme změřenou míru opuštění nákupu ani četnost problémů.

| Pořadí | Kde a co se děje | Navrhovaná změna a přejímka | Rozsah |
| --- | --- | --- | --- |
| 1 | Hospodář může vidět prázdnou frontu při otevřené vratce či platbě. | Vybrat finanční úkoly před omezením počtu řádků. Test 201 níže musí ukázat právě jeden úkol i bez hledání. | střední |
| 2 | Kupující dvou knih nevidí součet. Rodič se z přihlášky nevrací na vybrané období. | Zobrazovat celkovou cenu u potvrzení a opravit odkaz na variantu. Dva kusy za 450 Kč při bezplatném odběru musí ukázat 900 Kč. Zpět musí ukázat vybrané období. | malý |
| 3 | V měsíci bez dalšího tréninku zmizí rodiči navigace k účasti. Po uložení se obě role vracejí nad kalendář. | Zachovat měsíce a otevřít nejbližší nezodpovězený trénink. Po uložení zůstat u stejné osoby a termínu. | malý až střední |
| 4 | Stejná nabídka kategorií předchází katalogu, přihlášce i dokončení nákupu. Rodič vyplňuje dvě adresy. | Sbalit kategorie, zobrazit výběr, cenu a první pole hned. Převzít adresu jedním potvrzením. | střední |
| 5 | U hodin jsou dva kalendáře, dva přehledy a odlišné způsoby úhrady. | Na úvodu nabídnout výběr sportoviště, nejbližší dostupnost a způsob placení. Sjednotit přehled rezervací. | střední až větší |

### Nákup a obsluha podle role

**Rodič kupující kroužek.** Na veřejném webu funguje kombinace věku a dne. Sedm let a pondělí zúžily výběr z 26 na 3 skupiny. Zachovat maskoty, místo, čas a cenové srovnání. Viditelná akce na zavřené kartě nabízí zanechání e-mailu, zatímco přihlášení je uvnitř „Zobrazit možnosti platby“. Přejmenovat na „Vybrat období a přihlásit“ a rovnou rozlišit otevřeno, plno a připravuje se. Při nákupu v prosinci vysvětlit, od kdy může dítě nastoupit, i když jde o probíhající pololetí. První lekci slíbit jen při známém termínu.

- Aligátoři, druhé pololetí, 4 100 Kč. [Přihláška](../booking/rychla_prihlaska.php) na 390 × 844 měla výšku 5 534 CSS px. Kontakt začínal na y ≈ 1 227, potvrzení objednávky na 5 249. Na 1 440 × 900 to bylo 439 a 2 787. Před formulářem se opakuje i nabídka oblečení a výprodeje.
- Zkrátit na „Kdo přijde“, „Kontakt a doklad“, „Kontrola a platba“. Zobrazit den, místo, období, cenu a volná místa. U známé rodiny vybrat oprávněné dítě, u sourozence nabídnout přidání před platbou. [Detail](../booking/produkt.php) již umožňuje postupné přidávání dětí. Ověřit nákup dvou sourozenců jednou objednávkou i vyčerpání kapacity mezi výběrem a potvrzením.
- Nabídnout „Fakturační adresa je stejná jako adresa dítěte“ s možností úprav. Spojit viditelné popisky s poli pomocí for/id, vyznačit povinnost a ukázat chybu u konkrétního pole. Vysvětlit požadované údaje, oddělit nepovinný souhlas a neukládat rozepsané rodné číslo. Interní identifikátor verze oznámení přesunout do podrobností. Zachovat dostupné plné znění i evidenci verzí.
- **FAIL v prohlížeči.** „Zpět na vybraný termín“ vedlo na fragment `#varianta-%20%20%20%20864`, cíl měl ID `varianta-864`. Posun zůstal nula, vybrané období začínalo na y ≈ 2 091. Opravit skládání odkazu na řádcích 154–161 a zvlášť ověřit návrat přes přihlášení. Pro změnu skupiny nabídnout i návrat k původním filtrům.
- Po nákupu využít stávající [Moje kroužky](../booking/moje_programy.php) a pokyny pro první návštěvu. Oddělit zaplacení, ověření vztahu k dítěti a aktivaci. Při čekání uvést, kdo je na řadě, kam se obrátit a že se nemá objednávat znovu.

**Rodič závodníka.** [Sportovní přehled](../booking/sportovni_prehled.php) již má počty, kalendář, účast, platby a program na 30 dní. Při prázdném seznamu v aktuálním měsíci podmínka na řádcích 542–685 skryje také „Další měsíc“. Následující trénink se může vejít do 30denního programu, jeho řádek na 724–775 však nemá přímou odpověď. [Rozsah odpovědí](../includes/training_rsvp.php) končí posledním dnem vybraného měsíce.

- Nahoře ukázat „Dnes a zítra“, „Čeká na vás“ a přepínač Všechny děti / jednotlivé dítě. Přednost mají změna místa či času, chybějící odpověď, splatný předpis a přihláška na závod před uzávěrkou. Každou položku označit jménem a jedinou další akcí. Rodinný kalendář a nastavení ponechat níže.
- Testovat dva sourozence ve stejné skupině, prázdný prosinec a první lednový trénink. Rodič otevře správný termín i z programu a potvrdí jen jedno dítě. Při neúspěšném načtení ukázat chybu s opakováním místo dojmu, že nic není v plánu.

**Závodník.** [Můj sport](../booking/muj_sport.php) dovoluje procházet i prázdné měsíce. Karta odpovědi ukazuje název, datum, začátek a skupinu. Oproti rodiči tu chybí popis tréninku. Obě role po uložení přistávají na začátku oddílu `#potvrzeni-treninku`. Odpověď je společná pro osobu a trénink, takže dvě otevřená okna rodiče a sportovce mohou přepsat starší zprávu.

- Nad měsíc dát tři nejbližší termíny s místem, časem do konce, pokyny a změnou od minula, pokud data existují. Přímo u termínu „Budu / Nebudu / Nevím“ podle dostupných voleb. Poznámku otevírat na vyžádání, existující zobrazit. Oznámení vést přímo na [nástěnku](../booking/oznameni.php), nastavení widgetu odděleně.
- Při souběhu kontrolovat verzi odpovědi a před přepsáním ukázat novější stav. Testovat změnu rodičem mezi načtením a uložením sportovcem. Zachovat poznámku, oprávnění, termín uzávěrky a rozlišení omluvy od skutečné docházky a nároku na náhradu.

**Návštěvník posilovny a velodromu.** Na úvodu při 390 × 844 je „Najít termín“ na y ≈ 403, ale vede na [individuální lekce](../booking/kalendar.php). „Hodiny velodromu“ jsou až na y ≈ 898. V lekcích lze vybrat Velodrom i Posilovna (horní), veřejná jízda a výhradní pronájem jsou jinde. Ve vzorku nebyla vypsaná veřejná hodina velodromu ani individuální lekce v horní posilovně v prosinci 2026 a lednu 2027. Přechod mezi měsíci udržel filtr. Prázdná nabídka sama o sobě nedokazuje závadu.

- Nejprve „Posilovna / Velodrom“, potom podle nabídky vstup, lekce s trenérem, sdílená jízda nebo celý ovál. Před přihlášením ukázat nejbližší volný čas napříč měsíci, délku, kapacitu, celkovou cenu, storno a způsob potvrzení. Pokud ještě není termín, uvést kdy bude rozpis nebo nabídnout nezávazné upozornění. Teprve podle provozního rozhodnutí případně přidat samostatný prodej vstupu do posilovny.
- [Individuální rezervace](../booking/rezervovat.php) může být potvrzená, čekající nebo na čekací listině. [Moje rezervace](../booking/moje_rezervace.php) vybírají individuální kontext a u placené potvrzené lekce umějí ukázat „Nezaplaceno“, na této kartě není návod k úhradě. Uvést podle reality „Zaplatíte na místě“ nebo konkrétní platební krok. Nevyžadovat úhradu za pořadník.
- [Velodrom](../booking/velodrom.php) vede po doplnění profilu zpět jen obecně přes [profil](../booking/verejny_profil.php). Placená hodina vede na eshop.php bez cíle košíku. [Košík](../booking/eshop.php) se s položkou na mobilu již řadí před seznam produktů. Zachovat zvolenou hodinu i po doplnění údajů, otevřít přímo košík a vysvětlit, že přidání samo místo nezajišťuje. [Kapacita a úhrada](../includes/public_velodrome_shop.php) se řeší odděleně. Zobrazit zvlášť rezervaci, splatnost a platbu. Jediný přehled pro obě sportoviště má u placené hodiny vést na objednávku i podmínky storna.
- Test pro oba režimy s vypsanými daty včetně posledního místa obsazeného druhým účtem, dvojího kliknutí, storna, vypršení platby a opětovného uvolnění místa.

**Návštěvník e-shopu.** Host již může nakoupit bez účtu. Na mobilu se 12 kategorií opakuje v navigaci a v kartách. Vyhledávací pole začíná na y ≈ 1 607 oproti 773 na desktopu. V kategorii Knihy byl název první knihy na y ≈ 1 192 a „Detail a varianty“ na 1 345. Na detailu skladové knihy s jedinou variantou vidí kupující „Vyberte variantu“, 864, SKU 864 a dotaz na chybějící velikost.

- Vyhledávání a košík nahoru, kategorie v jednom sbalitelném seznamu. [Karta zboží](../booking/produkt.php) s jedinou skladem dostupnou variantou může vést rovnou na „Koupit za 450 Kč“. U dresu zachovat výběr velikosti, dostupnost a tabulku rozměrů. Nabízet upozornění na velikost jen tam, kde to dává smysl. Zachovat filtry při návratu.
- **FAIL v prohlížeči.** Knihy → Když trénink dává smysl → Koupit bez účtu → množství 2 → opustit pole. [Formulář](../booking/rychly_nakup.php) ve variantě s osobním odběrem dál zobrazoval 450,00 CZK, součet 900 Kč chyběl. Jde o zobrazení před odesláním. Chybná účtovaná částka nebyla zjištěna. Uvést cenu za kus, dopravu, celkem, způsob úhrady i předání ještě před potvrzením. Částku ověřit na serveru a při změně ji nechat znovu odsouhlasit. Ověřit i jinou dostupnou dopravu a vícekusový nákup.
- Hostovi ukázat osobní odběr a převod již u produktu. Dnes musí před cestou e-mailem ověřit čas. Doplnit výdejní okno a stav „Připraveno k převzetí“. Zachovat [objednávku](../booking/objednavka.php) s náhradními údaji při chybě QR a návratem z nedokončené platby. Nepřisuzovat konkrétní nabídce dopravu nebo kartu, pokud nejsou aktivní.

### Administrace a rychlost

**Reprodukce neúplné fronty.** [Čtení objednávek](../includes/shop_checkout.php) 1264–1293 řadí od nejnovější a omezuje počet výsledků. [Finance](../eshop_payments_admin.php) 52–56 filtrují až nad 200 načtenými záznamy, řádek 79 může ohlásit, že nic nečeká. [Objednávky](../eshop_orders_admin.php) 60–76 také uvádějí počet výřezu. Na produkční data se test nedotazoval.

| Pokus v SQLite v paměti s reálnou funkcí shopOrderAdminList a podmínkou stránky | Úkolů v datech | Výchozí seznam po filtru | Hledání přesným VS |
| --- | ---: | ---: | ---: |
| 200 novějších dokončených a uhrazených, nejstarší stornovaná čeká na vratku | 1 | 0 | 1 |
| Stejných 200, nejstarší vytvořená čeká na platbu | 1 | 0 | 1 |

**FAIL** pro úplnost obou výchozích seznamů úkolů v testu. Při limitu 201 vrátil dotaz i poslední případ. Náprava vyžaduje samostatný dotaz s podmínkou stavu před stránkováním, stabilní řazení, skutečný počet a nejstarší čekající úkol. Ověřit 199/200/201 i více než 500 položek, vyhledávání a souběžné vyřízení. Nezvyšovat jen pevný limit. Samostatný seznam plateb velodromu mimo objednávky navíc nepoužívá hledaný výraz. Rozsah hledání označit nebo rozšířit.

| Pracovní úkol | Zjištění a doporučení | Jak převzít |
| --- | --- | --- |
| Registrář při telefonátu | Zachovat kartu člena, historii pošty a přístupů. Z jednoho hledání podle oprávnění přejít na dítě, stav vazby, úhradu, aktivaci a první návštěvu. Uvést, co blokuje další krok a kdo to řeší. | Dohledat zaplacenou přihlášku bez aktivní účasti i dvě děti se stejným kontaktem. Bez zakládání duplicit. |
| Správce nabídky | [Kroužky](../club_program_offers_admin.php) 164–229 ukazují celý seznam před editorem na užším displeji. „Upravit“ míří na ID bez kotvy. Důvod prodejnosti je až uvnitř detailu. | Ukázat důvod přímo v seznamu, období, filtr „nelze koupit“, odkaz do veřejného náhledu. Otevřít editor bez rolování, vrátit se k původnímu filtru. |
| Správce sportovišť | [Velodrom](../verejny_velodrom_admin.php) již podporuje série, [individuální lekce](../individualni_lekce_sprava.php) kopii. U lekcí se čtou i minulé termíny a všechny rezervace, nejvzdálenější data jsou nahoře. Součet na_listine na řádku 128 předem vylučuje čekací listinu v JOIN na 133. Detail rezervace čte jiným dotazem. | Výchozí „Dnes a příštích 14 dní“, čekající potvrzení nahoře, historii a detaily načítat na vyžádání. Pořadník počítat zvlášť bez obsazení kapacity. Ověřit naplněnou lekci se dvěma čekajícími a přesun po stornu. |
| Péče, sklad a finance | Sedm sloupců objednávek, poslední pro akce má minimum 330 px. Hledání přes kontakt, kód nebo VS i odkaz na výdej už existují. | Na mobilu karta s částkou, stavem a jednou relevantní akcí. Po výdeji návrat ke stejnému filtru. U vrácení oddělit zboží, peníze a opravný doklad. Zachovat role, důvod, potvrzení a audit. |
| Trenér a vedení | Při kontrole účasti procházet hlavně odchylky. Přímý odkaz ze změny termínu na seznam dotčených osob a náhled příjemců oznámení. | Odlišit omluvu, chybějící odpověď a skutečnou docházku. Neuzavřít docházku při odeslání oznámení. |

**Rychlost.** V lokálním SQLite testu výše, 15 opakování na limit, medián samotného čtení 20/100/200 řádků byl 1,66 / 3,59 / 5,54 ms. Nezahrnuje síť, produkční MariaDB, další dotazy, HTML ani čas obsluhy. [Dřívější kontrola administrace](verification/kis-admin-ux-20261213/aplikace.md) doložila 39 vstupů a 111 záložek, ve vybraných záložkách přepnutí bez dalších požadavků. [Dřívější mobilní test](verification/kis-mobile-20261208/RESULTS.md) zachytil i uložení omluvy, náhrady a docházky. Nelze z toho potvrdit dnešní rychlost celého provozu.

### Jak ověřit přínos

Nejdřív změřit výchozí stav a po změně zopakovat stejné úkoly. U nové rodiny rozlišit čas vyplňování a čekání na ověření. U nákupu sledovat po krocích výběr → formulář → objednávka → úhrada → aktivace nebo předání. U hodin oddělit chybějící nabídku od opuštění nákupu. Počítat návraty, chyby, potřebu pomoci a hodnocení snadnosti 1–5. Měřit anonymní události bez jmen, údajů dětí, formulářových hodnot či platebních identifikátorů.

Navržené cíle pro první test s pěti lidmi na roli jsou alespoň čtyři samostatná dokončení, žádná záměna dítěte, období ani částky. Již přihlášený sportovec potvrdí účast do 10 s, rodič najde vhodný kroužek do 30 s, hospodář najde výjimku do 30 s a registrář vysvětlí blokaci do 60 s. U seznamů změřit medián a 95. percentil od otevření po možnost pracovat i od uložení po viditelný výsledek na běžném zařízení. Pro první srovnání použít 20 opakování s 200 a 2 000 objednávkami, zvlášť první a opakované otevření. Jsou to cíle k otestování.

### Stav ověření a předání

- PASS pro čtecí průchod veřejným KIS v prohlížeči dne 21. 12. 2026 při 390 × 844, srovnání katalogu a přihlášky také při 1 440 × 900. Kontrola zahrnula úvod, filtrování kroužků, přihlášku, oba kalendáře, katalog, knihu, nákup bez účtu a přihlašovací obrazovky. Polohy prvků jsou orientační pro tento vzorek. FAIL jednotlivých úloh výše.
- Lokálně PHP 8.2.12, SQLite. FAIL úplnost fronty ve dvou scénářích. Samostatné vykreslení úseků původních PHP šablon potvrdilo nula odkazů na měsíce při prázdném seznamu rodiče a čtyři mezery v návratovém odkazu přihlášky.
- PASS lokální PHP 8.2.12 a PHPUnit 11.5.56, širší výběr 347 testů a 6 965 ověření (tests/Integration a tests/Unit, filtr `ParentJourney|PublicVelodrome|QuickAccount|ShopAnonymousCheckout|ShopCheckout|BookingReturn|PublicLoginDestination|FamilyPortal|TrainingRsvp|StaffWorkspace|UxJourney|ShopPublicNavigation|PublicPortal|ClubMakeup|FamilyCalendar|SportovniPrehled|AthleteAccess|AnnouncementBoard|ShopCart|ShopFulfillment|AdminDashboard|ClubProgram|PublicTrainingSchedule|PublicCalendar|ShopOrder|PaymentStatus|ShopInventory|StaffNavigation|FirstVisit|RegistrationJourney`). Samostatně 82 testů a 4 058 ověření v překrývající se sadě. TrainingRsvpTest, ParentJourneyAcceptanceTest, PublicVelodromeShopTest, ShopCheckoutTest, StaffWorkspaceRegistryTest a UxJourneyWiringTest. Po odmítnutí kontroly čitelnosti automatického bootstrapu v sandboxu Windows použito explicitní načtení přes php -d auto_prepend_file=tests/bootstrap.php vendor/bin/phpunit --no-configuration s výčtem těchto šesti souborů.
- PASS php tools/check-current-docs.php (7 028 odkazů, 0 chyb), git diff --check i git diff --cached --check. [První kontrola dokumentace na GitHubu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50694855442) PASS. [První PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50694855353) PASS. Lokální a vzdálený commit mají odlišné identifikátory, první společný strom 7b537072.
- NOT RUN nové přihlášené průchody rolemi v produkci, ostrý nákup, platba, vratka, doručení, fyzický telefon, lidská přejímka a měření celých odezev v provozu. Pokus o oddělené lokální HTTP prostředí skončil timeoutem spojení PHP s izolovanou MariaDB. Zdrojová kontrola a starší protokoly jsou uvedeny zvlášť.
- [PR #660](https://github.com/KovoPraha/evidenceTreninku/pull/660). Pouze dokumentace. Merge, implementace, vydání a aktivace NOT RUN. Stav CI sledovat na PR.

## KIS-CESTY-02

21. 12. 2026 · Vývoj KIS pro Marka · větev codex/kis-cesty-realizace-20261221 v odděleném pracovním stromu kis-cesty-implement, základ 1f48e76e. [PR #667](https://github.com/KovoPraha/evidenceTreninku/pull/667) · Implementováno v PR. Kontroly a stav sloučení u PR, vydání se ověřuje samostatně.

Marek schválil realizaci všech šesti etap KIS-CESTY-01 včetně sloučení a produkčního vydání. Zohlednit #661 i návaznou kontrolu UX-CESTY-01. Pořadí práce a akceptace vychází z výše uvedených scénářů. Ověřit úplnost financí, průchod nákupem, rodinné a sportovní odpovědi, objednávku dráhy i rezervaci lekce, práci pozic a měření. Zachovat stávající oprávnění, režimy plateb a předání. Nevytvářet fiktivní termíny, úhrady ani tréninky. Závislosti jsou CI, schválený produkční postup a dostupná data. Import a potvrzení lidské přejímky vypnuté.

### Rozsah a podmínky vydání

- Finance vybírají neuhrazené předpisy a vratky v SQL před omezením počtu řádků. Celkový počet, stáří a řazení vycházejí ze stejného filtru. Samostatné platby dráhy respektují hledání. Neuhrazená individuální lekce je ke kontrole, bez vytvoření nové pohledávky.
- Kroužky začínají výběrem a prodejností. Rychlá přihláška má tři kroky, editovatelné převzetí adresy a návrat na konkrétní variantu. Údaje zůstávají ve formuláři, rodné číslo se po chybě nedoplňuje. Více oprávněných účastníků stejného termínu se do košíku přidává v jedné transakci. Před platbou probíhá kontrola kapacity. V režimu bez skriptů zůstává jediný formulář.
- Tréninky nabízejí přímou odpověď u tří nejbližších termínů, rozšířený výhled přes konec měsíce, místo, pokyny, poznámku, odkaz na aktivní nástěnku a změnu termínu oproti poslednímu zobrazení v relaci. Rodič vybere dítě a z programu přejde na konkrétní odpověď. Nahoře najde předpisy, u kterých je plátcem, a otevřené závodní přihlášky s uzávěrkou do 30 dnů. U již evidované účasti, čekající platby, pořadníku či plánované účasti se další přihláška nenabízí. Úkoly u jednotlivých dětí respektují vazby a soupisky. Kontrola obsahu původní odpovědi v zámku brání přepsání novější zprávy z druhého okna. Skutečná docházka i náhrady zůstávají samostatné.
- Veřejné termíny rozlišují trenéra, sdílenou jízdu a celý ovál, cenu, volná místa a potvrzení. Nabídka lekcí hledá dvanáct měsíců dopředu. Kontakt při prázdném rozpisu otevírá e-mail. Nevytváří automatický odběr ani samostatný vstup do posilovny. Po profilu následuje vybraná hodina, po přidání placené jízdy košík. Vlastní rezervace obsahují i dráhu a vazbu na objednávku.
- Katalog soustředí kategorie, zobrazuje velikosti a sklad a vede z jednoznačné nabídky přímo na nákup. Cena za kus, předání a součet reagují na množství a dopravu. Cena se porovnává v transakci. Čas odběru se dohaduje s klubem až podle skutečného stavu, pevná okna vlastník neurčil.
- Obsluha má hledání podle povolených cílů, přímé otevření editoru, filtr blokací, návrat z výdeje, odchylky účasti, oddělené vypsání série a v lekcích výchozí období do +14 dnů. Pořadník nezvyšuje obsazenost a osobní detail se načte pro zvolený řádek. Oznámení stále vyžaduje samostatný výběr a náhled příjemců. Karta člena registráři propojuje zaplacenou a dosud neaktivovanou položku, stav skutečné účasti, první termín, vazby a historii pošty. U návštěv lze omezit výběr na člena i při stránkování. Správce katalogu přenese dotaz mezi skladovými variantami, cenami a produkty. Nabídka okna zadávání pro vedoucího sportu respektuje i oprávnění cílové stránky.
- Hospodář může vyžádat 30denní přehled aktuálního stavu objednávek a aktivních účastí. Doplňková denní počítadla v souboru kis-journey-totals.json v již nastaveném soukromém úložišti zachovávají nejvýše 30 dní při dalším zápisu. Pevný seznam událostí bez identifikátorů a hodnot formulářů. Bez spojování návštěv, při nedostupném úložišti či souběhu lze událost ztratit. Čísla nelze vydávat za konverzní poměr. Bez migrace, změny rolí, importu a aktivace přepínačů.

### Ověření realizace

PASS lokální PHP 8.2.12 a SQLite, souběh rodič a závodník a fronta se 515 objednávkami (14 testů / 107 ověření). Výběr dvou sourozenců v jedné operaci při nedostatku míst, opakování a společná platba (2 testy / 67 ověření). PASS kontrola syntaxe upravených PHP při formátování, node --check assets/journey-steps.js a git diff --check. [PHPUnit v CI na fc68909f](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50760101931/job/156637101594) PASS 2 713 testů a 65 019 ověření. V této revizi následně selhalo porovnání SQL dvou samostatných požadavků u rodiny. Pro oba režimy se nyní předává stejný začátek požadavku, aby při porovnání uzávěrek nehrála roli odlišná sekunda. Kontroly všech dotazů, parametrů, počtů řádků a HTML zůstávají. Historické kontroly CSS ověřují původní verzi, u změněných šablon kontrolní součet nové verze a v prohlížeči rozdíl s duplicitním stylem i bez něj na stejném novém obsahu.

PASS izolovaný JavaScript součtu se simulovanými vstupy. Dvakrát 450 Kč s odběrem 900 Kč, s modelovými cenami dopravy 79 a 59 Kč celkem 979 a 959 Kč. Dále 1 kus, 99 kusů, 0 a 1,5. Nejde o ceny skutečného dopravce. Lokální širší běh na Windows nebyl průkazný kvůli čtení souborů a starším kontrolám šablon. Směrodatné je opakování na GitHubu včetně nových testů registráře.

### Převzetí a provoz

Výsledky posledního běhu a stav sloučení sleduje [PR #667](https://github.com/KovoPraha/evidenceTreninku/pull/667). Po úspěchu všech kontrol ověřit přesný main a použít [Nasadit produkci](https://github.com/KovoPraha/evidenceTreninku/actions/workflows/deploy-production.yml) s potvrzením NASADIT, bez importu a bez schválení UAT. Zkontrolovat výsledek workflow, veřejné cíle a verzi. Samotné sloučení nenasazuje. Při chybě zastavit vydání, postupovat podle produkčního postupu a zaznamenat výsledek do CURRENT.  NOT RUN živá objednávka, platba, zprávy, fyzické přístroje, časované úkoly jedenácti pracovních pozic a lidská přejímka.

### KIS-CESTY-02 · Kontrola po sloučení

[PR #667](https://github.com/KovoPraha/evidenceTreninku/pull/667) sloučen 21. 12. 2026 jako `d2b0a44c`. [Kontroly větve](https://github.com/KovoPraha/evidenceTreninku/pull/667/checks) PASS 16/16 včetně obou verzí MariaDB a Chrome. [PHPUnit](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50761587337/job/156642046603) PASS 2 714 testů a 65 053 ověření. Dokumentace 7 267 odkazů, 0 chyb. Ověřen shodný obsah všech 67 souborů po sloučení.

[Kontrola na main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50764265521/job/156650977969) FAIL na samostatném porovnání členství v rodinném přehledu. Dva izolované procesy dosud přebíraly různé časy zahájení požadavku. Větev `codex/kis-cesty-mereni-20261221` předává oběma stejný čas pro každou velikost rodiny, stejně jako v testu schématu. Nepřeskakuje žádný dotaz ani kontrolu parametrů, HTML či počtů řádků. Beze změny aplikace a živých dat. Přejímkou je průchod FamilyMembershipPageProfile pro běžný průchod, historii i POST na MariaDB 10.3 a 11.4. Nasazení vyžaduje chráněné workflow na výsledném main, bez přepínačů UAT a importu.

### KIS-CESTY-02 · Společné vydání s KIS-UX-02

[Oprava #670](https://github.com/KovoPraha/evidenceTreninku/pull/670) převzata do [#669](https://github.com/KovoPraha/evidenceTreninku/pull/669). [Opakování na main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792553240) PASS na MariaDB 10.3 i 11.4 včetně testu členství v rodinných sekcích. Pro #667, #670 a #669 platí jeden [protokol vydání](verification/ux-cesty-20261221/IMPLEMENTACE.md#vydání-pr-669) a [společný aktuální stav](CURRENT_STATE.md). Lidské měření všech pozic zůstává otevřené.
