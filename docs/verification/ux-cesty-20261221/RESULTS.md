# Kde lidé při nákupu a správě KIS ztrácejí čas

[UX-CESTY-01](../../UI_UX_AUDIT_2026-12-01.md#ux-cesty-01) · 21. 12. 2026 · výsledek auditu. Návrhy jsou KONCEPT.

**Největší riziko je nedokončená úhrada.** Potvrzená lekce bez pokynu k zaplacení zůstala stranou objednávek. Přitom dráha za stejnou částku přes objednávku prošla. V e-shopu chyběl přepočet ceny a v přihlášce nefungoval přesný návrat. Rodinné odpovědi na tréninky naopak fungují napříč účty.

## Co ověřil prohlížeč

- PASS · Na veřejné nabídce bylo 26 kroužků. Věk 7 a pondělí zúžily výběr na tři. U Aligátorů bylo vidět rozdělení ceny na celý rok a dvě pololetí, po výběru roku správná částka 7 200 Kč. Přihláška nabídla přihlášení i pokračování pro novou rodinu.
- FAIL · Na formuláři zvolit „Zpět na vybraný termín“. V Chromium vzniklo `#varianta-%20%20%20%20814`. Skutečný cíl měl ID `varianta-814`, posun zůstal 0. [Zalomení v odkazu](../../../booking/rychla_prihlaska.php#L158) vkládá mezery. Produkt se načte, návrat na konkrétní variantu selže.
- PASS · Veřejné hledání „dres“ vrátilo 41 výsledků z 223 nabídek. První detail rozlišil velikosti skladem a vyprodané. Nákup bez účtu zachoval vybranou variantu a cenu. Veřejný test skončil před odesláním.
- PASS · Veřejná posilovna měla v prosinci 2026 i lednu 2027 prázdný kalendář individuálních lekcí. Velodrom neměl vypsanou veřejnou hodinu. Jde o časový snímek nabídky. Místní rezervace s připravenou kapacitou viz níže.
- PASS · Na syntetickém účtu sportovce stisk „Zúčastním se“ potvrdil uložení. Po novém přihlášení rodiče počet úkolů rodiny klesl z 1 na 0 a odpověď byla vidět. Položky čekající na klub zůstaly tři. Přístup sportovce k rodině a objednávkám vyžadoval rodičovské přihlášení.
- PASS pro zápis, FAIL pro dohledání obou rezervací na jednom místě · Zvolit osobu a potvrdit individuální hodinu v posilovně za 250 Kč. Poté potvrdit bezplatnou veřejnou hodinu velodromu. Volná kapacita klesla ze tří na dvě. [Moje rezervace](../../../booking/moje_rezervace.php#L66) ukázaly jen posilovnu, [velodrom](../../../booking/velodrom.php#L209) má vlastní seznam. V první kartě se zobrazilo „Potvrzena“, „Nezaplaceno“ a částka, chyběl postup úhrady. Dráha za 250 Kč přešla do košíku s termínem, cenou a osobou.

- PASS · Placená dráha vytvořila právě jednu místní objednávku. Prohlížeč při odeslání překročil testovací limit 8 s. Bez opakování požadavku ověřeno v databázi, po novém přihlášení v detailu s platebními údaji, v rezervacích dráhy i u obsluhy a hospodáře. Stav čeká na úhradu. Žádné peníze nebyly poslány ani potvrzeny. Ze tří rezervací zůstala v obecném seznamu jen posilovna.
- PASS · Přihlášený rodič postupně vložil dvě děti přes stejnou variantu. Košík správně ukázal 2 × 249 Kč, součet 498 Kč a samostatné souhlasy. Už po prvním dítěti nabízí „Přidat kurz pro další dítě“. Odeslání společné objednávky NOT RUN.
- FAIL · V lednu 2027 bez tréninku se v rodičovském přehledu zobrazila prázdná hláška a žádný odkaz s parametrem měsíce. [Podmínka nad navigací](../../../booking/sportovni_prehled.php#L543) schová spolu s tréninky i přepínání měsíců. Ponechat měsíc, šipky a návrat na dnešek viditelné i v prázdném období.

## Co změnit jako první

Pořadí vychází z rizika nedokončené úhrady, chybného rozhodnutí a opakované práce. Návštěvnost, opuštění nákupu ani spokojenost tu neměříme. Náročnost S znamená úpravu jedné obrazovky, M několik obrazovek nebo společný čtecí přehled, L změnu procesu s návazností na finance. Jde o předběžný odhad.

### 1. Návštěvník sportoviště má vědět, zda může přijít a co má zaplatit

**P1 · M, případná změna účtování L.** [Úvod](../../../index.php#L103) nabízí „Najít termín“. Následují individuální lekce s možnostmi Posilovna a Velodrom. Pronájem dráhy je přitom samostatná cesta. Návštěvník prázdného měsíce může snadno zaměnit absenci lekcí za obsazené sportoviště.

- Na úvodu nabídnout **Posilovna**, **Velodrom** a **Lekce s trenérem**. U každé možnosti zobrazit nejbližší skutečně dostupný čas, cenu, délku, kapacitu a způsob potvrzení. Rozlišit samostatný vstup, lekci, sdílenou jízdu a výhradní pronájem. Veřejný samostatný vstup do posilovny nebyl doložen. Dokud ho klub nenabízí, pojmenovat cestu „Posilovna s trenérem“ a neslibovat volný vstup.
- Při prázdném měsíci vyhledat nejbližší vypsaný termín napříč měsíci při zachování sportoviště. Rozlišit „zatím nevypsáno“ od „obsazeno“. Existující čekací listinu nabídnout jen u termínu, který ji skutečně podporuje. Při doplnění profilu vrátit člověka přímo k původní hodině a znovu ověřit kapacitu.
- V **Mých rezervacích** spojit čtení obou zdrojů. Jedna karta na termín, včetně účastníka, místa, storna, stavu místa a samostatného stavu peněz. U objednávky ukázat „Zobrazit platbu“ s termínem splatnosti, po odeslání platby možnost zkontrolovat spárování. U platby na místě uvést kde a komu. Dokud není způsob stanoven, zobrazit konkrétní kontakt. Čekání na trenéra, čekací listina a čekání na úhradu vyžadují různé pokyny.
- **Ověření.** Na jednom účtu otevřít přehled po rezervaci posilovny, bezplatné dráhy a objednání placené dráhy. Mají se ukázat tři termíny, objednávka nesmí duplikovat termín. U každého musí být jasné, zda je místo jisté, co zbývá a kdo je na řadě. Otestovat i storno, vypršení rezervace a obsazení posledního místa během přihlášení.

### 2. Rodič kupující kroužek potřebuje vybrat dítě a termín jen jednou

**P1 · S až M.** Filtr i varianty fungují. Na mobilu 390 × 844 začínal věk na y = 818 px. Po výběru sahala [rychlá přihláška](../../../booking/rychla_prihlaska.php) do 5 372 px, první kontakt rodiče začínal na 1 196 px a odeslání na 5 087 px. Nad formulářem se opakovaly kategorie obchodu. Dvě samostatné adresy mají význam, při shodě se dnes zbytečně opisují.

1. Opravit návrat na variantu a ověřit ho u celého roku i obou pololetí. Zobrazit kompaktní shrnutí „Dítě · skupina · den a místo · období · celkem“ s možností úpravy. Filtr posunout před úvodní vysvětlování. Při nákupu v průběhu období výslovně uvést první dostupnou lekci a cenu za zvolené období.
2. Po výběru ukázat dvě jasné možnosti „Už mám účet“ a „Přihlašuji poprvé“. Pro novou rodinu seskupit údaje do Kontakt, Dítě, Kontrola a platba. Nabídnout vědomé převzetí stejné adresy, odlišnou fakturační adresu ponechat. Souhlasy a pravidla registrace zachovat. U citlivého údaje dopředu vysvětlit, proč se žádá a proč se po chybě znovu nevyplní.
3. Stávající zkratku pro sourozence v košíku doplnit výběrem více oprávněných dětí přímo u termínu. Tlačítko „Přihlásit účastníka“ přejmenovat na „Přidat dítě do košíku“, protože přihlášení tím teprve začíná. Před platbou zobrazit cenu, dostupnost a případné varování zvlášť pro každé dítě. Při posledním volném místě nevybrat vítěze automaticky. Po objednání rozlišit přijetí objednávky, úhradu a přijetí dítěte. Odkázat na existující **První návštěvu** s konkrétním srazem, vybavením a kontaktem, až jsou údaje dostupné.
4. **Ověření.** Nový rodič vyplní shodnou adresu jednou. Vracející se rodič vybere dvě děti bez druhého hledání produktu. Při návratu z chyby zůstane období, ostatní bezpečné údaje i cena. Ověřit i druhého rodiče bez schválené vazby.

### 3. Zákazník e-shopu potřebuje rychle najít dostupnou velikost a znát konečnou cenu

**P1 · S pro cenu a hledání, M pro filtry.** Na [úvodu obchodu](../../../booking/eshop.php) byly kategorie v horní nabídce i jako dlaždice. Při 390 px bylo vyhledávání na y = 1 553 px a první odkaz na detail na 2 258 px. U dresu byly velikosti 1, 3+, 4+, 2, 3… včetně vyprodaných ve stejném seznamu. Nákup bez účtu už existuje.

- Do první obrazovky dát vyhledávání, košík a jednu sbalitelnou nabídku kategorií. U oblečení filtrovat velikost a sklad již ve výsledcích. Řadit v pořadí podle velikostní řady, vyprodaným ponechat možnost projevit zájem.
- **FAIL pro informaci o ceně.** V [nákupu bez účtu](../../../booking/rychly_nakup.php#L255) změnit množství z 1 na 2 a opustit pole. Vstup byl platný, text stránky se nezměnil a zůstalo jediné „2 410,00 CZK“. Při osobním odběru zobrazit hned vedle tlačítka „2 × 2 410 Kč = 4 820 Kč“, samostatně dopravu, slevu a celkem. Ověření ceny a skladu na serveru ponechat. Skutečně účtovaná částka se v tomto průchodu netestovala.
- Nyní se má zákazník o čase a místě převzetí informovat e-mailem. Zobrazit výdejní místo a režim předání, po přípravě viditelné „Připraveno k vyzvednutí“. U služeb skrýt vysvětlování dopravy zboží.
- **Ověření.** Zákazník vyhledá dres bez posunu stránky, vybere dostupnou velikost a před odesláním správně řekne cenu dvou kusů. Vyzkoušet také změnu skladu a dopravy. V případě změny ceny si vyžádat novou kontrolu.

### 4. Rodina závodníka a závodník mají odlišný první úkol

**P2 · M.** [Rodič](../../../booking/sportovni_prehled.php) má funkční rozlišení vlastních a klubových úkolů, rodinný program, odpovědi, souhrny, export do kalendáře, platby i náhrady. V rodině se dvěma dětmi byl odkaz k odpovědi už na y = 310 px. Pod ním tři podobné zprávy o čekání na klub. Náhrady otevřené obecným odkazem začínaly na profilu rodiče. Specifické odkazy pro jednotlivé osoby už existují.

- Ponechat „Co zbývá vyřídit“. Přidat volbu **Celá rodina / dítě** nad programem a zachovat ji při přechodu na omluvu, náhradu a platbu. Klubové čekání seskupit pod jeden počet. U závodu zobrazit sraz, dopravu, termín odpovědi, vybavení a odpovědnou osobu, pokud ji pořadatel zadal. Na detailu odlišit zájem, nominaci a potvrzený start podle skutečného stavu. Nedostupné informace označit.
- [Závodník](../../../booking/muj_sport.php) v testu viděl nejprve prázdný WhatsApp, nulové saldo, vysvětlení přístupu a náhrady. Trénink začínal na y = 1 354 px, tlačítka na 1 606 px. Přesunout nejbližší akci, čas, místo, pokyn trenéra a odpověď nahoru. Prázdné sekce skrýt nebo sbalit. Už existující srozumitelné rozlišení odpovědi a skutečné docházky zachovat.
- **P1 · S, nesoulad popisu práv.** [Správa přístupů](../../../kis_child_access_admin.php) uvádí „Umožňuje pouze čtení jeho vlastních dat.“ Sportovec však může uložit účast a zprávu. Upravit popis podle ověřených práv. Při změně odpovědi druhou osobou zobrazit poslední platnou odpověď, autora v přiměřeném rozsahu a čas. Oprávnění nerozšiřovat.
- **Ověření.** Rodič vybere správné dítě ze dvou souběžných tréninků, vidí odpověď dítěte a nezamění omluvenku s přiznanou náhradou. Sportovec pozná příští trénink bez posunu, potvrdí ho jedním stiskem a po obnovení vidí výsledek. Zvlášť prověřit závod s nominací a změnou srazu. Tento případ nebyl v demu naplněn.

## Jak svižná je obsluha

**Běžná práce má dobrý základ. Největší riziko má pracovník, který z prázdné fronty usoudí, že je vše vyřízeno.** Záložky objednávek, plateb a historie zpráv už existují. U objednávek se rozlišují příprava, výdej a platba. Správce v demu měnil pracovní pozici, jednotlivé nabídky zůstaly oddělené.

### Nejdřív zajistit úplnost úkolů

1. **P1 · M, viditelnost starších plateb a vratek.** V [přehledu plateb](../../../eshop_payments_admin.php#L52) se nejprve načte až 200 objednávek a teprve poté se vybírají úkoly. Souběžný [test s 201 objednávkami](https://github.com/KovoPraha/evidenceTreninku/blob/beb8ecd5a3d00c1c25b002af059441d03599e5e4/docs/UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) doložil vynechanou čekající platbu i vratku. Zde ověřeno pořadí operací v kódu. Scénář 201 nebyl znovu spuštěn. Vybírat nevyřešené případy před omezením počtu, uvést skutečný počet a nejstarší termín, stránkovat stabilně. Ověřit 199, 200, 201 a 2 000 objednávek, dohledání přes VS a změnu stavu během práce druhé osoby.
2. **P1 · M až L, individuální lekce.** Ve vzorku dvou různých placených služeb za tutéž cenu zobrazil hospodář objednávku dráhy s variabilním symbolem. Samostatnou potvrzenou lekci v posilovně jsme tam nedohledali. [Trenér i koordinátor](../../../individualni_lekce_sprava.php#L348) přitom dostali pokyn „Platbu ověřuje Hospodář a platby.“ [Samostatná fronta mimo objednávky](../../../eshop_payments_admin.php#L57) vybírá čekající rezervace velodromu. V testované cestě tak schází předání. Neznamená to zjištěnou ztrátu reálných peněz. Nejdříve ověřit, zda klub vybírá při příchodu, nebo převodem. Podle toho zajistit dohledatelný případ s identifikátorem lekce a účastníkem. Pro převod využít existující objednávkový tok, pro úhradu na místě oprávněný evidovaný příjem. Každý závazek se musí vyřešit právě jednou. Dvě stejné částky samy o sobě nic nepárují.
3. **P2 · M, denní práce.** Začínat aktuálním seznamem. U velodromu jsou před rezervacemi dva formuláře pro vypsání jednoho termínu a série. Nabídnout přepnutí „Dnes / Další termíny / Vypsat“ s první záložkou podle skutečné práce. U obsluhy vidět jméno, čas, počet míst, stav, důvod čekání a nejbližší povolenou akci. Po návratu z detailu zachovat filtr a polohu. Při předání jiné pozici předat odkaz nebo referenci, nezvyšovat práva.
4. **P2 · S až M, mobil.** Po naplnění posilovny jedinou rezervací měla [správa lekcí](../../../individualni_lekce_sprava.php#L290) šířku dokumentu 450 px při 390 px v obou pozicích. Prázdný trenérský seznam se vešel. V katalogu, cenách a skladu byly vnitřní tabulky široké 445, 466 a 461 px při dostupných 324 px. Zákaznický seznam dráhy se dvěma rezervacemi měl 428 px na 366 px. Na telefonu dát stav a akci pod název na kartu, podrobnosti rozbalit. Testovat dlouhé názvy a plná data i na 360 px.

### Všech jedenáct pracovních pozic

[Matice kontrolovaných cílů](POZICE.md) obsahuje 39 skupin, 160 kombinací pozice a cesty, 135 jedinečných cest. Jde o výčet pro tuto konfiguraci. Žádný pracovník nemá před sebou všech 160 možností.

| Pozice | Skupiny / cíle | Nejpraktičtější změna nebo ověření |
| --- | ---: | --- |
| Trenér | 4 / 19 | Ze dne otevřít konkrétní soupisku, odlišit omluvy od skutečnosti a po uzavření ukázat nevyřízené případy náhrad. |
| Vedoucí sportu | 4 / 15 | V demu vstup do nastavení zadávání vrátil pracovní rozcestník se šířkou 488 px. Prověřit shodu nabídky s další kontrolou oprávnění a vysvětlit nedostupnost. |
| Registrář | 5 / 26 | U člena spojit stav vazby, přijetí, přístupu a poslední komunikace. Zachovat historii pošty pouze pro čtení a samostatné oprávnění k zásahu. |
| Koordinátor | 3 / 12 | Oddělit denní příchody od tvorby termínů. Před zveřejněním ukázat náhled očima zákazníka a kontrolu prodejnosti. |
| Správce katalogu | 3 / 13 | Z jednoho výsledku otevřít variantu, cenu nebo sklad se zachovaným hledáním. V mobilu dát akci ke konkrétní variantě. |
| Péče a objednávky | 4 / 13 | U čisté rezervace upřednostnit termín a odkaz na správu rezervace před částí „Výdej a doručení po položkách“. U smíšené objednávky zachovat obojí. |
| Hospodář | 6 / 33 | Nejprve úplná fronta nevyřešených úhrad a vratek, potom nastavení. Uvést, co hledání zahrnuje. |
| Obsluha TV | 1 / 1 | Zachovat jediný vstup, při přejímce ověřit náhled a právě vysílaný program. |
| Obsluha baru | 3 / 4 | Při přejímce měřit čas druhého prodeje na tabletu i návrat po omylu. |
| Administrátor baru | 3 / 11 | Ověřit návaznost dokladu, fyzického skladu, prodeje a uzávěrky. |
| Správce systému | 3 / 13 | U potíží s přístupem popsat důvod a další krok, odlišit dohledání zprávy od nového odeslání. |

### Odezva v místním demu

Chromium na Windows, PHP 8.2.12, MariaDB 10.4.32, 1 366 × 900. Šest otevření každé stránky, první vyřazeno. Časy v ms z Navigation Timing. První sloupec měří medián od začátku požadavku po první bajt odpovědi. Další dva sledují celou navigaci do konce události load. Měření používá malá data, lokální PHP server a sdílenou stanici s další zátěží. Větší výkyvy nelze připsat konkrétní příčině.

| Obrazovka | První bajt | Načtení, medián | Načtení, min–max |
| --- | ---: | ---: | ---: |
| Evidence členů | 112 | 899 | 413–2 007 |
| Objednávky | 504 | 703 | 628–1 037 |
| Platby | 464 | 867 | 553–2 510 |
| Velodrom | 129 | 922 | 588–1 723 |
| Plánovač | 606 | 881 | 707–3 501 |

Mediány dovolují plynulé opakované čtení v tomto malém vzorku. Výkyvy nad dvě sekundy stojí za další měření. Doba, než člověk najde a vyřeší správný úkol, může být podstatně delší. Na běžném zařízení měřit otevření i uložení a celkový čas úkolu s realistickými frontami.

## Přejímka a hranice závěru

**Navržené pořadí.** Nejprve uzavřít mezery v placení lekcí a viditelnosti finančních úkolů. Současně lze nezávisle opravit součet ceny, návrat, prázdný měsíc a popis sportovního účtu. Potom zjednodušit první obrazovky, sourozence a denní obsluhu. Následně měřit, které zbývající části skutečně zdržují.

**Navržená přejímka bez nápovědy.** Pět lidí na roli, alespoň čtyři samostatná dokončení a žádná záměna osoby, období nebo ceny. Závodník odpoví do 10 s. Rodič vybere vhodný termín do 30 s. Druhý rodič najde změnu a správné dítě do 20 s. Návštěvník vysvětlí cenu a zbývající krok u všech rezervací do 30 s. Kupující zná cenu dvou kusů před odesláním. Hospodář dohledá nejstarší výjimku do 30 s a registrář vysvětlí blokaci do minuty. Zaznamenat pomoc, návraty a hodnocení snadnosti 1–5. Jsou to cíle, žádná výsledná známka od uživatelů zatím neexistuje.

**Rozsah.** Čtecí veřejný průchod na kis.kovopraha.cz dne 21. 12. 2026, osm základních stránek ve dvou šířkách a navazující mobilní kroky. Bez přihlášení a odeslání na veřejném webu. Přihlášené průchody na místním kódu `72edb146`, izolovaná databáze z verzovaného schématu, migrace, ukázkový CSV katalog a seed LOCALHOST/NEPLATIT s doplněnou fiktivní lekcí. Rozlišení 390 × 844 a 1 366 × 900 CSS px. Výšky a polohy jsou pro tento snímek. Starší testy jsou v [samostatném auditu #660](https://github.com/KovoPraha/evidenceTreninku/pull/660). Tento průchod ho doplňuje samostatně. Souběžné změny rodinného kalendáře, historie kroužků a oznámení z [#661](https://github.com/KovoPraha/evidenceTreninku/pull/661) nebyly součástí testovaného kódu.

**Technický průchod.** [Registr pracovních nabídek](../../../includes/workspace_navigation.php) byl projit přes `workspaceMenu` s vypnutou volitelnou knihovnou. PASS pro získání odpovědi u 156 ze 160 kombinací, včetně dvou přesměrování uvedených v matici. Čtyři přímé požadavky na administraci vypnuté nástěnky skončily 403, obě členské cesty k ní 503. Funkce nástěnky NOT RUN. Přímý dotaz na rodinný kalendář bez tokenu a na objednávku bez identifikátoru vyvolal 404. Tyto neúplné adresy nepočítáme jako vadné odkazy. Platný detail objednávky byl ověřen zvlášť.

**NOT RUN.** Všechny varianty formulářů a oprávnění, lidská přejímka, fyzický telefon a pokladna, živé přihlášené účty, zátěž produkce, skutečné platby, párování, vratka, doručení, výdej a provozní aktivace. Nevznikla žádná úprava aplikace.
