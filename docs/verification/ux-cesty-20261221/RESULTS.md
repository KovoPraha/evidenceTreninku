# Kde lidé při nákupu a správě KIS ztrácejí čas

[UX-CESTY-01](../../UI_UX_AUDIT_2026-12-01.md#ux-cesty-01) · 21. 12. 2026 · pracovní výsledky. Návrhy jsou KONCEPT.

## Co ověřil prohlížeč

- PASS · Na veřejné nabídce bylo 26 kroužků. Věk 7 a pondělí zúžily výběr na tři. U Aligátorů bylo vidět rozdělení ceny na celý rok a dvě pololetí, po výběru roku správná částka 7 200 Kč. Přihláška nabídla přihlášení i pokračování pro novou rodinu.
- FAIL · Na formuláři zvolit „Zpět na vybraný termín“. V Chromium vzniklo `#varianta-%20%20%20%20814`. Skutečný cíl měl ID `varianta-814`, posun zůstal 0. [Zalomení v odkazu](../../../booking/rychla_prihlaska.php#L158) vkládá mezery. Produkt se načte, návrat na konkrétní variantu selže.
- PASS · Veřejné hledání „dres“ vrátilo 41 výsledků z 223 nabídek. První detail rozlišil velikosti skladem a vyprodané. Nákup bez účtu zachoval vybranou variantu a cenu. Veřejný test skončil před odesláním.
- PASS · Veřejná posilovna měla v prosinci 2026 i lednu 2027 prázdný kalendář individuálních lekcí. Velodrom neměl vypsanou veřejnou hodinu. Jde o časový snímek nabídky. Místní rezervace s připravenou kapacitou viz níže.
- PASS · Na syntetickém účtu sportovce stisk „Zúčastním se“ potvrdil uložení. Po novém přihlášení rodiče počet úkolů rodiny klesl z 1 na 0 a odpověď byla vidět. Položky čekající na klub zůstaly tři. Přístup sportovce k rodině a objednávkám vyžadoval rodičovské přihlášení.
- PASS pro zápis, FAIL pro dohledání obou rezervací na jednom místě · Zvolit osobu a potvrdit individuální hodinu v posilovně za 250 Kč. Poté potvrdit bezplatnou veřejnou hodinu velodromu. Volná kapacita klesla ze tří na dvě. [Moje rezervace](../../../booking/moje_rezervace.php#L66) ukázaly jen posilovnu, [velodrom](../../../booking/velodrom.php#L209) má vlastní seznam. V první kartě se zobrazilo „Potvrzena“, „Nezaplaceno“ a částka, chyběl postup úhrady. Dráha za 250 Kč přešla do košíku s termínem, cenou a osobou.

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
3. Pro sourozence nabídnout u stejného termínu výběr více oprávněných dětí. Před platbou zobrazit cenu, dostupnost a případné varování zvlášť pro každé dítě. Při posledním volném místě nevybrat vítěze automaticky. Po objednání rozlišit přijetí objednávky, úhradu a přijetí dítěte. Odkázat na existující **První návštěvu** s konkrétním srazem, vybavením a kontaktem, až jsou údaje dostupné.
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
