# KIS-KNIHOVNA-01 · Trenérská knihovna

**KONCEPT k diskusi · 18. 12. 2026** · Vlastník produktu Marek, návrh a případná realizace vývoj KIS. [Registr](WORK_PLAN_CURRENT.md) · [Rozhodnutí](DECISION_LOG.md#d2026-12-18-kis-knihovna)

Větev `codex/kis-trenerska-knihovna-20261218`, samostatný worktree `C:/Users/Marek/ep-kb-20261218`, základ `origin/main` na `63de4870`. Zadání zahrnuje plánování, návrh a dokumentaci. Implementace, přenos podkladů, změny účtů, aktivace a provozní pilot zůstávají mimo zadání.

**Revize zadání 18. 12.** Trenér obslouží celý článek ve vizuálním editoru KIS. Koncept vidí pouze autor a šéfredaktor. Založení z vlákna se týká výhradně Marka a je oddělené od první verze.

## Jaký problém řešíme

Trenér přijde před kroužkem na hřiště. Má mladší žáky, kola a pár kuželů. Potřebuje rychle vybrat cvičení, podívat se na nákres a vědět, čeho si při provedení všímat. Vedoucí chce tentýž postup popsat jednou, v dalších lekcích na něj odkazovat a průběžně ho zlepšovat.

Doporučuji položku **Trenérská knihovna** v menu Trenér → Moje práce. „Znalostní databáze“ vystihuje rozsah. „Metodika“ je jeden z druhů obsahu. Knihovna pojme i vzorovou lekci, organizační pokyn nebo tabulku pomůcek. Zpočátku stačí jeden typ záznamu, článek s volitelnými soubory. Každý soubor tak dostane vysvětlení, autora a publikum.

### Co určil vlastník

- Trenér s přístupem do knihovny vidí **katalog všech vydaných článků**. U článku mimo jeho publikum vidí pouze název, osnovu a informaci o chybějícím oprávnění. Přístup do knihovny je založen na samostatných skupinách trenérů, samotná pozice Trenér nestačí.
- Každý zapojený trenér může psát, ukládat koncepty a publikovat ve své skupině. **Koncept vidí jen jeho autor a šéfredaktor.** Toto pravidlo platí i pro obrázky, přílohy a dosud nevydané změny.
- **Šéfredaktorem** má být Marek, případně další člověk, kterého určí. Správce systému může tuto roli přidělit, automaticky ji nezískává.
- Hlavní cestou je kompletní WYSIWYG editor v prohlížeči včetně názvu, štítků, kategorií, souborů, odkazů a publika. Pouze Marek má mít později i možnost založit koncept z vlákna ChatGPT.
- Více disciplín i věkových kategorií na článek, ruční odkazy, automatické návrhy podobných článků, dokumenty a obrázky přímo v textu. Automatické štítky a další členění jsou k diskusi.

Všechny konkrétní názvy, výchozí hodnoty, technické volby a příklady níže jsou doporučení vývoje. Žádné skutečné skupiny ani účty jsme nevybrali.

## Co uvidí trenér

**Knihovna.** Výchozí seznam zahrnuje všechna aktuální vydání včetně zamčených. Odemčený řádek obsahuje název, jednu větu o použití, určení a typ přílohy. U ostatních jen název, zámek a „Pouze osnova“. Nahoře hledání a filtry Disciplína a Věková kategorie. Další filtry otevřou druh a štítky. Na mobilu se filtry zalomí. Návrat z detailu zachová výběr a místo v seznamu. Prázdný výsledek nabídne zrušení filtrů.

**Celý článek.** Titulek, stručné použití, určení, autor a datum poslední vydané změny. Následuje rozbalovací osnova s odkazy na kapitoly, vlastní text s obrázky a popisky, pojmenované soubory s typem a velikostí, ruční odkazy „Autor doporučuje“ a „Podobné články“. Zkopírovaná adresa vede po přihlášení na aktuální povolenou podobu článku.

**Pouze osnova.** Trenér kroužků otevře „První trénink na dráze“. Uvidí přesně tento obsah.

> **První trénink na dráze**
>
> 1. Seznámení s velodromem
> 2. Rozdělení jezdců do skupin
> 3. První jízda na dráhovém kole
> 4. Společné vyhodnocení
>
> K plnému textu a přílohám tohoto článku nemáte oprávnění.

Osnova vznikne automaticky ze skutečných nadpisů druhé a třetí úrovně v pořadí textu. Při každém uložení se přepočte v soukromém náhledu. Zachovat jen text nadpisů a jejich pořadí, odstranit odkazy, obrázky, skryté poznámky a formátování. Před vydáním vyžadovat alespoň jeden smysluplný nadpis i u krátkého textu. Pokud nadpisy chybějí, editor nabídne označení odstavce jako nadpisu. Žádné automatické výpisky z odstavců. Náhled „Co uvidí ostatní trenéři“ umožní zkontrolovat, že už samotné nadpisy neprozrazují citlivé údaje. Vydaná osnova se nemění až do vydání nové verze.

Přirovnání k prémiovému přístupu u Rikyho se týká způsobu zobrazení. Přístup přiděluje klub podle skupin, bez plateb a předplatného.

**Moje články.** Každý zapojený trenér má akci Nový článek, vlastní koncepty a vydané články. Šéfredaktor má navíc přehled všech konceptů s filtrem autora. Trenér může přímo v KIS otevřít rozepsaný článek, upravit ho, uložit, zobrazit oba náhledy a vydat.

### Příklad jednoho článku

| Pole | Ilustrační obsah |
| --- | --- |
| Název a druh | Kam se dívat v zatáčce · Cvičení |
| Použití | Krátké stanoviště pro nácvik pohledu k výjezdu. |
| Disciplíny a věk | MTB, silnice · přípravka, mladší žáci |
| Štítky | zatáčení, pohled, práce s kužely |
| Přístup | Trenéři kroužků. Šéfredaktor může rozšířit i na Trenéry žactva. |
| V těle | Cíl, pomůcky, postup, nákres stanoviště, co sledovat, snadnější a těžší varianta |
| Ke stažení | Plánek stanoviště v PDF a volitelně rozpis skupin v Excelu |
| Autor doporučuje | Jak učit děti pracovat s pohledem |
| Podobné články | Dvě branky, jeden výjezd, pokud jej čtenář smí číst celý. |

**Jak z článků vznikne metodika.** První rozcestník „První čtyři lekce kroužku“ je obyčejný článek s očíslovanými odkazy. U každé lekce je cílem jedna dovednost, odkaz na cvičení a poznámka, podle čeho poznat, že skupina může pokračovat. Tentýž článek o zatáčce může být součástí výuky MTB i silnice. Úprava se projeví v obou cestách. Pořadí výuky určí trenér, automatika nabídne další náměty.

Pro začátek stačí nabídnout dvě nepovinné osnovy jako předvyplněný text.

- **Cvičení** — cíl, pro koho, čas a pomůcky, rozestavení, postup, co sledovat, typická chyba, zjednodušení a ztížení.
- **Lekce** — cíl lekce, časový plán, odkazy na cvičení v pořadí, varianta pro jiný počet dětí, krátké vyhodnocení.

Metodický text, tabulka nebo pokyn může začít prázdnou stránkou. Každá nová kolonka znamená práci při vydávání. Čas, prostor a pomůcky bych změnil na filtry teprve podle skutečného hledání trenérů.

## Kdo co vidí a kdo může vydávat

Doporučuji dvě nezávislé otázky. Je člověk členem knihovny? Pokud ano, vidí katalog. Smí číst celý konkrétní článek? O tom rozhodují jeho skupiny nebo výslovná role šéfredaktora. Možnost upravovat text se kontroluje zvlášť.

| Kdo je přihlášen | Co smí |
| --- | --- |
| Anonym, rodič, sportovec, trenér bez přístupu ke knihovně | Bez nabídky knihovny a bez přístupu i k názvům či osnovám. |
| Aktivní trenér v alespoň jedné aktivní skupině knihovny | Celý katalog vydání. Čte plné znění pro všechny skupiny knihovny a pro kteroukoli ze svých skupin. Má vlastní soukromé koncepty a vydává ve své skupině. |
| Šéfredaktor | Explicitně pověřený vlastník nebo jím určená osoba. Vidí všechny koncepty včetně souborů a všechny vydané články. Spravuje publikum napříč skupinami a archiv. |
| Správce systému | Může přidělit a odebrat roli šéfredaktora. Z této správy mu neplyne ani katalog, plný text, přístup ke konceptům nebo možnost publikovat. Pokud je současně členem skupiny, má v trenérském kontextu jen práva z členství a samostatných pověření. |
| Pozdější napojení ChatGPT | Pouze založení nového konceptu jménem Marka na jeho výslovný pokyn. Žádné jiné účty ani operace. |

**Správa práv.** Využít existující přehled pracovních účtů. U role Šéfredaktor doporučuji samostatné potvrzení, zákaz přidělení sobě samému a záznam kdo, komu, kdy a z jakého důvodu oprávnění změnil. Rozhodnutí, koho pověřit, zůstává na Markovi. Správce má technickou možnost přidělit roli jinému účtu a tento krok sám o sobě nedokazuje souhlas vlastníka. Pro první verzi doporučuji audit bez zavádění druhého schvalovatele. Běžnou správu skupin a členství svěřit šéfredaktorovi.

### Pravidla publika

1. Skupiny knihovny jako „Trenéři kroužků“ a „Dráhoví trenéři“ jsou samostatné seznamy pracovních účtů. Nepřebírají soupisky dětí, subjekty ani disciplíny. Skupiny jsou rovnocenné. Zařazení do více skupin rozšiřuje čtení, nevytváří nadřízenost. Platné členství otevírá katalog i tehdy, když skupina zatím nemá vlastní vydaný text.
2. Vyžadovat aktivní pracovní účet, oprávněnou pozici a aktivní kontext Trenér. Kontrola proběhne i při přepnutí administrátora do této pozice. Nad tím platí členství a průnik s publikem, případně samostatné pověření šéfredaktora. Ztráta posledního oprávnění zavře i katalog. Při odebrání skupiny se zastaví i práce s jejími koncepty, ty se tím nikomu jinému neotevřou.
3. Plné znění pro další skupiny nebo **Všechny skupiny knihovny** včetně budoucích může povolit šéfredaktor. Prázdný výběr při vydání odmítnout. Zánik poslední cílové skupiny nikdy neotevře text všem. Doporučuji pozastavit takové vydání a upozornit šéfredaktora, aby zvolil jiné publikum nebo archiv.
4. Nový člen vidí i dříve vydaný povolený obsah. Po změně práv se při dalším požadavku uplatní nový rozsah včetně uložené adresy souboru. Již stažené kopie nelze odvolat. Článek o dráze smí číst trenér kroužku, pokud patří do jeho publika. Filtr „Dráha“ práva nemění.
5. Oddělit původního autora, vlastníka pracovní kopie, posledního editora a vydavatele. Kontrolovat oprávnění v každém požadavku, při zápisu opět v transakci. Zastaralé uložení či vydání odmítnout, nabídnout načtení nové verze a možnost zkopírovat vlastní změny.

### Práce s konceptem a vydáním

- **Koncept** má jednoho autora. Autor a šéfredaktor vidí jeho název, obsah, osnovu, obrázky, přílohy, náhledy a rozpracované změny. Nikomu jinému se neukáže ani existence konceptu, včetně účtů ze stejné skupiny a správce systému bez dalšího pověření. Volba skupiny určuje budoucí publikum a nijak nerozšíří přístup ke konceptu.
- **Vydat ve skupině** umožní trenérovi přímo vydat vlastní práci do vybrané vlastní skupiny bez povinného schválení. Při více členstvích musí být zřejmé, za kterou skupinu píše. Katalog zpřístupní název a osnovu všem členům knihovny. Širší publikum spravuje šéfredaktor.
- **Po vydání** se úprava otevře jako nový koncept nad poslední vydanou verzí. Čtenáři do potvrzení vidí původní text, obrázky, soubory, osnovu i původní publikum. U článku rozšířeného na další skupiny doporučuji svěřit nové vydání šéfredaktorovi. Změnu publika nebo stažení článku z oběhu provést výslovně. Návrat ke starší verzi založí koncept.
- **Šéfredaktor** má přehled všech konceptů a plný náhled bez ohledu na skupinu. Pro první verzi doporučuji ponechat úpravu a vydání rozpracovaného textu jeho autorovi. Dříve požadovanou společnou správu vydaných článků mohou zajistit výslovně jmenovaní šéfredaktoři. Otevře-li šéfredaktor úpravu vydaného článku jiného trenéra, vytváří vlastní koncept, původní autorství článku se zachová. Rozpracované kopie druhých nepřepisuje.
- **Bez dalšího sdílení.** Žádné předávání kopie do redakce, skupinové koncepty, veřejný odkaz na náhled ani mezistupeň ke schválení. Změna pověření šéfredaktora se uplatní při příštím načtení včetně souborů. Pro údaje konceptů platí stejná omezení v našeptávači, výpisech, vyhledávání a historii. Nepublikované štítky nebo návrhy nových pojmů se ostatním nesmějí objevit v nabídkách.

## Vizuální editor v prohlížeči

**Trenér → Trenérská knihovna → Moje články → Nový článek.** Jedna stránka pro celý postup od prázdného článku po vydání a pozdější opravy. Trenér píše jako v běžném textovém procesoru. Veškeré formátování vidí přímo při psaní. Nepotřebuje znát HTML, Markdown, pracovat se souborem zdrojového textu ani používat externí službu.

### Rozložení a ovládání

| Místo | Co zde trenér udělá |
| --- | --- |
| Horní lišta | Vidí stav „Koncept · vidíte vy a šéfredaktor“, čas posledního úspěšného uložení a případné neuložené změny. Má po ruce Uložit koncept, Náhled a Vydat. |
| Název a úvod | Napíše název a krátké shrnutí pro oprávněné čtenáře. Titulek tvoří hlavní nadpis stránky. |
| Velká plocha WYSIWYG | Píše přímo do formátovaného textu. Volí Odstavec, Nadpis kapitoly a Podnadpis, tučné, kurzívu, odrážky, číslování, odkaz, obrázek, odstranit formátování, zpět a znovu. Při vložení z Wordu má zůstat čitelný text a podporované formátování. |
| Osnova | Z nadpisů se při psaní sestavuje pořadí kapitol. Volba bodu vrátí kurzor na dané místo v textu. Uložená osnova se odvodí z konečné podoby textu na serveru. |
| Zařazení | Zaškrtne jednu nebo více disciplín a věkových kategorií, případně všechny. Vybere druh. Štítky napíše, potvrdí klávesou Enter, vybere z nabídky nebo odebere. Všechna pole může upravovat přímo zde. |
| Obrázky a přílohy | Nahraje fotografii, vloží ji do místa kurzoru, doplní popisek a alternativní text. Dokumentům přidá čitelný název, upraví pořadí nebo je odebere. Zobrazí se povolené formáty a limity. |
| Odkazy | Označí slova v textu, vyhledá vydaný článek podle názvu nebo vloží externí adresu. Může seřadit ruční doporučení. Automaticky podobné články se zobrazí samostatně. |
| Publikum po vydání | Zvolí vlastní skupinu. Při jediném členství je předvyplněná. Šéfredaktor může vybrat více skupin nebo všechny. Vždy je vidět, kdo získá plný text a kdo jen osnovu. |

Na počítači je vlevo široká plocha pro psaní a vpravo užší sloupec se zařazením, osnovou a publikem. Na telefonu se vše poskládá pod sebe, nástroje se zalomí a uložení zůstane dostupné i s otevřenou klávesnicí. Všechny úkony musejí fungovat bez přetahování myší.

### Uložení, náhled a vydání

1. **Uložit koncept** funguje i pro neúplný článek bez kategorií. Při prvním uložení stačí název nebo část textu. Před prvním nahráním souboru editor zajistí vlastní ID konceptu. Další uložení aktualizuje stejný koncept. Po návratu přes Moje články lze pokračovat se všemi poli a přílohami.
2. Stav „Uloženo“ se objeví až po potvrzení serveru. Při chybě zůstanou rozepsané údaje ve formuláři a nabídne se opakování. Před opuštěním neuložené práce varovat. Dvě otevřené karty si nesmějí přepsat změny. Průběžné automatické ukládání lze přidat později.
3. **Náhled** přepíná úplné znění a „Pouze osnova“. Náhled se řídí pravidly konceptu, i když simuluje jinou skupinu. Členové této skupiny ho nemohou otevřít před vydáním.
4. **Vydat** ověří název, text, osnovu, disciplínu, věk a povolené publikum. Shrnutí, štítky a přílohy mohou chybět. Nedostatky označit přímo u polí. Zobrazit „Plný článek uvidí … / ostatní členové knihovny uvidí název a osnovu“. Po výslovném potvrzení se zpřístupní jediná konzistentní verze včetně souborů. Bez rozesílky a zápisu na nástěnku.

## Volitelné pozdější vložení z vlákna pouze pro Marka

Webová redakce je samostatně použitelná a její přejímka nevyžaduje napojení chatu. [Dokumentace Rikyho](https://github.com/mmmixamarek-source/riki-nanoclaw/blob/HEAD/docs/riki-roadmap/article-draft-intake.md) dokládá oddělení přípravy textu a vydání. Přesná implementace Rikyho vizuálního editoru a doporučování na blogu Pohledem trenéra zde ověřena nebyla.

- Jen Marek může později ve svém propojeném vlákně výslovně požádat o založení nového konceptu. Toto zvláštní právo nedostane jiný šéfredaktor, správce ani trenér. Oprávnění musí být vázané na konkrétní ověřené propojení a účet vlastníka. Zadané jméno nebo ID v textu požadavku nestačí.
- Navrhovaná samostatná akce `create_library_draft` přenese vybraný text a případné návrhy názvu, shrnutí a zařazení. Žádný celý rozhovor, hlas, soukromé poznámky, soubory, přidělování publika, čtení knihovny, přepis starší práce nebo vydání. Případný formát přenosu převede KIS na stejný obsah, jaký používá vizuální editor.
- Vrátí ID a přihlášením chráněný odkaz přímo do běžného editoru. Marek článek doplní, zkontroluje a vydá v prohlížeči. Výsledný koncept má stejné pravidlo čtení jako ostatní, tedy autor a šéfredaktor. Výlučnost Marka se vztahuje na založení z vlákna.
- Ověřit proveditelnost až v této etapě. Vlastní odvolatelné propojení, kontrola účtu při každém požadavku, omezení velikosti a četnosti, bez hesel v chatu. Opakování téhož požadavku se stejným ID a obsahem vrátí stejný koncept. Změněný obsah pod stejným ID odmítnout. Bez potvrzení KIS nehlásit úspěch. Nepoužívat přístup k Rikymu ani [tréninkovému botu](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md).

## Jak obsah třídit a hledat

| Osa | Návrh pro první verzi |
| --- | --- |
| Disciplína | Horská kola (MTB), silnice, dráha. Více hodnot nebo samostatná volba „Všechny disciplíny“. |
| Věková kategorie | Pracovní seznam předpřípravka, přípravka, mladší žáci, starší žáci, kadeti, junioři, dospělí. Více hodnot nebo „Všechny věkové kategorie“. Klubu zbývá potvrdit názvy. Neodvozovat z letošních ročníků narození. |
| Druh | Volitelně jedna hodnota z nabídky Metodika, Cvičení, Lekce, Organizace, Pomůcka. Rozcestník lze vytvořit jako metodický článek. |
| Štítky | Volitelné konkrétní pojmy napříč disciplínami, např. rovnováha, zatáčení, dvojice, déšť. Autor je zadá v prohlížeči s našeptávačem existujících pojmů. Později lze doplnit návrhy ke schválení. |

Hodnota „Všechny“ pokrývá i budoucí položky. Neslučuje se s jednotlivými položkami. Neurčeno u konceptu nelze při vydání vyložit jako „Všechny“. V rámci jedné osy stačí shoda s jednou z vybraných hodnot, mezi osami musí platit všechny použité filtry. Například MTB + mladší žáci najde článek určený pro MTB i silnici a pro dvě kategorie, stejně jako obecnou metodiku pro každý věk. Výsledek se nikdy neopakuje.

Pro desítky až stovky článků začít stránkovaným hledáním. V celém katalogu prohledávat názvy a vydané osnovy. Jen u přístupných textů hledat také ve shrnutí, těle a štítcích. Slovo obsažené pouze v zamčeném odstavci nesmí ovlivnit výsledky, našeptávač, řazení ani počty. Ověřit češtinu s diakritikou i bez ní. Soubory neindexovat.

Protože i filtr může prozradit skryté zařazení, navrhuji vztáhnout filtry věku, disciplíny, druhu a štítků pouze na plně dostupné články. Při filtraci označit výpis „Dostupné v plném znění“ a nabídnout návrat na „Celý katalog“. Zamčený článek o dráze najde trenér podle názvu nebo kapitoly. Pokud mají trenéři objevovat uzamčené články i přes filtry, je třeba zpřístupnit navíc příslušné údaje o zařazení.

### Odkazy a podobné články

- Editor vybere článek podle názvu. V textu se uloží stabilní ID, aktuální název a adresu doplní KIS při zobrazení. Další ručně seřazené odkazy tvoří blok „Autor doporučuje“. Přejmenování cíle odkaz nezruší.
- Odkaz na vydaný článek s jiným publikem zůstane funkční. Zobrazí název se zámkem a otevře pouze osnovu. Nepřístupný cíl nikdy nepřidá úryvek ani obrázek. Koncept či archivovaný cíl z odkazů odstranit včetně názvu. Při vydávání rozcestníku upozornit na kapitoly dostupné některým skupinám jen jako osnova.
- Automatiku počítat jen mezi aktuálními vydáními dostupnými danému čtenáři v plném znění. Vynechat sebe, ruční cíle a duplicity. Zkusit 3 body za společný štítek (nejvýše dva), 2 za překryv konkrétních disciplín a 1 za překryv konkrétního věku. „Všechny“ body nepřidává. Zobrazit nejvýše tři výsledky od 3 bodů, při shodě rozhodne novější vydání a stabilní ID. Bez dobré shody blok skrýt.
- Příklad pro stejný věk a společný štítek „zatáčení“ dává 4 body i napříč disciplínami. Pouze společný věk dává 1 bod a nestačí. Po pilotu nechat trenéry posoudit několik skutečných dvojic. Samostatnou službu AI ani vektorové vyhledávání zatím nepotřebujeme.

## Přílohy a fotografie

- PDF, fotografie a nákresy dát už do první etapy. Do textu vložit vlastní obrázek ze souborů konceptu, přidat popisek a alternativní text. Umět změnit pořadí a odebrat obrázek z textu. Před vydáním ověřit existenci každého odkazu, úmyslné zařazení každého souboru a oprávnění k použití fotografií. Pro pilot použít schémata bez identifikovatelných dětí.
- Pro Word a Excel doporučuji nejprve DOCX a XLSX jako přílohy ke stažení. **Starší DOC a XLS zůstávají v požadavku**. Pro nejjednodušší začátek navrhuji převod před nahráním do moderního formátu nebo PDF. Pokud musí být původní soubory přijímány beze změny, doplnit samostatné rozpoznání a kontrolu těchto formátů před zpřístupněním. Bez rozhodnutí o tomto bodu nelze podporu DOC označit za splněnou.
- Přebrat jako výchozí limity KIS 10 MiB na soubor, 12 souborů a 30 MiB dohromady na verzi včetně obrázků. Před implementací porovnat s hostingem. Fotografie a náhledy převést přes stávající obrazové funkce. U schémat ověřit čitelnost drobných popisků po převodu.
- Samostatná kategorie privátního úložiště, náhodný klíč, kontrola skutečného typu a limitů na serveru. Office vyžaduje kontrolu vnitřní struktury balíčku, limit po rozbalení a odmítnutí maker, šifrovaných a nepodporovaných balíčků. Ověřit dostupnost kontroly škodlivého obsahu. Obecný seznam typů pro ostatní agendy nerozšiřovat. Bez vykonávání dokumentů a bez odesílání do externího prohlížeče.
- Obrázek, náhled i stažení vždy přes autorizovanou cestu s vazbou na konkrétní verzi a soubor. Soubory vydané verze zpřístupnit pouze při plném čtení, u konceptu jen jeho autorovi a šéfredaktorovi. Dokumenty ke stažení, bezpečný název, soukromá odpověď bez ukládání do sdílené mezipaměti. Při chybě zápisu uklidit nově uložený soubor. Při změně verze zachovat soubory používané historií.

## Technický návrh pro KIS

| Ověřená výchozí část v main | Doporučené využití |
| --- | --- |
| [Pracovní kontexty](../includes/staff_workspaces.php), [správa pracovních pozic](../sprava_pracovnich_pozic.php), [přehled přístupů](ACCESS_OVERVIEW_2026-11-07.md), [správce systému](KIS_SPRAVCE_SYSTEMU_2026-12-10.md) | Zaregistrovat stránky v `staffRouteOwners()`, nabídku podmínit právem ke knihovně. Pro správu oddělená cesta správce a samostatná kontrola pověření. Bez změny původních rolí. |
| [Svěření trenérům](../includes/coach_scope.php) a [více subjektů](KIS_MULTI_SUBJECT_2026-12-15.md) | Svěření řeší skutečné osoby a skupiny sportovců. Knihovna má vlastní členství pracovních účtů bez dopadu na přístup k osobám či financím. |
| [Nástěnka](KIS_NASTENKA_2026-12-15.md), [logika vydání](../includes/announcement_board.php) | Využít postup koncept, náhled, kontrola revize a audit. Zprávy používají jiné příjemce, termíny a distribuci. Nezapisovat do `oznameni`, nevytvářet kopie na každého čtenáře, nepouštět odesílání. |
| [Přílohy nástěnky](../includes/announcement_board_attachments.php), [privátní úložiště](../includes/private_storage.php), [obrázky](../includes/secure_upload.php) | Nástěnka přijímá PDF, JPG, PNG a WebP, obrázky převádí na JPEG. Běžné úložiště podporuje PDF, JPEG a PNG. Dočasný import UCI XLSX má vlastní cestu. Pro trvalé Office přílohy vytvořit oddělené ukládání a čtení. |

**Jednoduchá architektura.** Modul v existujícím PHP/PDO, MariaDB a Bootstrapu. Seznam, detail, jeden redakční formulář s náhledem a historií, chráněné soubory a správa přístupu. Žádný další web, druhé přihlašování, publikační server ani synchronizace s veřejným blogem.

Jedna společná služba rozhodne mezi žádným přístupem, osnovou a plným čtením. Pro katalog bez plného oprávnění načte z vydané verze jen stabilní identifikátor odkazu, název a textovou osnovu. Tělo, popis, autor, štítky, názvy příloh, fotografie, data pro tisk ani skryté úryvky se do klienta vůbec neodešlou. Přístup ke konceptům a jejich souborům vyhodnocovat samostatně podle autora pracovní kopie nebo výslovné role šéfredaktora. Stejná pravidla použít pro výsledky před stránkováním a ve všech pomocných voláních.

**Editor a uložení textu.** V [oznámeních](../oznameni.php) i [správě nástěnky](../announcement_board_admin.php) se již načítá TinyMCE s nástroji pro formátování, seznamy a odkazy. Pro knihovnu doporučuji nejdřív prověřit rozšíření tohoto řešení. Před nasazením zvlášť ověřit vhodnost verze, způsob distribuce, české ovládání a možnost provozu bez závislosti na dostupnosti externího skriptu. Při chybě načtení editoru zabránit přepsání existujícího článku prázdným formulářem.

Ukládat na serveru vyčištěné HTML s omezeným výběrem značek a atributů. Z něj odvozovat text pro hledání a osnovu. Ověřit vložení z Wordu, opakované otevření bez ztráty formátu i soulad s náhledem. Stávající filtr nástěnky nezachová nadpisy a obrázky. Pro knihovnu doplnit vlastní pravidla bez změny filtru nástěnky. Obrázky a interní odkazy svázat s ověřenými ID, externí odkazy omezit na povolené protokoly. Žádné načítání cizích obrázků nebo ukládání příloh jako vložených dat v HTML.

### Co ukládat

| Oblast | Minimální návrh vazeb |
| --- | --- |
| Přístupy | Skupiny knihovny, členství pracovní účet × skupina a samostatné pověření šéfredaktora s evidencí odebrání. Osobní propojení pro import řešit až ve zvláštní etapě. |
| Článek | Stabilní ID, původní autor, zdrojová skupina, odkaz na právě vydanou verzi, archivace. Pracovní kopie podle autora úpravy a výchozí vydané revize. Původní autorství samo neotevře cizí pracovní kopii. |
| Verze | Článek, číslo revize, výchozí revize, vlastník pracovní kopie, stav, název, odvozená osnova, shrnutí, text, čistý text pro hledání, rozsah publika, příznaky „všechny“, editor a čas, vydavatel a čas. Vazby na vybrané skupiny patří verzi. Vydané verze jsou neměnné. |
| Členění | Jedna sada pojmů s druhem osy a stabilním kódem, vazba více pojmů na jednu verzi. Přejmenování pojmu neztratí přiřazení. |
| Soubory a odkazy | Metadata privátního souboru a vazba na verzi s popiskem a pořadím. Ruční odkaz z verze na stabilní ID cílového článku. Automatické návrhy počítat při čtení. |
| Historie | Události změn oprávnění, uložení, vydání, změny publika a archivace s aktérem a časem. Pro import jedinečná dvojice ověřeného účtu a ID požadavku, otisk vstupu a výsledek. |

Pracovní verzi lze upravovat s kontrolou čísla změny. Vydání zamkne článek, znovu prověří oprávnění a očekávanou revizi, ověří cíle, soubory a publikum a v jedné transakci přepne ukazatel a zapíše audit. Formulářové zápisy s CSRF. Oddělená migrace podle [pravidel KIS](../migrations/README.md), kontrola záloh tabulek i privátních souborů a zkušební obnova. Při potížích vypnout přístup k modulu i integraci a zachovat obsah.

## Doporučené pořadí a hranice

| Etapa po schválení | Co odevzdat | Jak poznáme výsledek |
| --- | --- | --- |
| 1. Samostatná webová knihovna | Skupiny, šéfredaktor, publikum, plný WYSIWYG editor, všechny údaje a štítky, koncepty, katalog, osnova, oba náhledy, vydání, úprava, archiv, hledání a filtry. PDF, fotografie, ruční odkazy a ukázkový rozcestník. | S vypnutým napojením chatu trenér založí článek, uloží, znovu otevře a vydá ve své skupině. Koncept předtím vidí pouze autor a šéfredaktor. Ostatní skupiny po vydání získají název a osnovu. |
| 2. Doplnění webové verze | Podobné články, Word a Excel podle potvrzených formátů, vše obsluhované ve stejném editoru. | Dokumenty a doporučení respektují stejná práva jako článek. |
| 3. Malý pilot | Po samostatném souhlasu dvě skupiny, dva trenéři a šéfredaktor, přibližně 8 až 12 krátkých textů, jeden rozcestník a dvě cvičení použitelná napříč disciplínami. | Trenér bez nápovědy do minuty najde použitelné cvičení, otevře plánek a navazující článek. Zapsat potíže s editorem a hledáním. |
| 4. Volitelné napojení vlastníka | Odděleně ověřit a případně doplnit osobní vstup z vlákna. | Jen Marek založí koncept tímto způsobem. Otevře ho v témže editoru. Opakování přenosu nevytvoří duplicitu. Chat nic nevydá. |

**Odložit** veřejné publikování, import blogu, komentáře, známkování, sledování přečtení, povinné školení, automatické e-maily, kalendář vydávání, složitý strom kapitol, vlastní videoarchiv, chatbot nad knihovnou, vyhledávání v přílohách a živou souběžnou editaci. Propojení s plánovačem později jen jako interní odkaz dostupný oprávněnému trenérovi. Do pokynů pro sportovce se obsah sám nepřenese.

### Budoucí přejímka

- **Viditelnost** — vytvořit skupiny A a B, trenéry bez skupiny, v A, v B a v obou. Vydat článek pro všechny, jen A a pro A+B. Trenér B otevře u článku A pouze osnovu. Ověřit i prázdné publikum, změnu členství, deaktivaci účtu, odebrání poslední skupiny, přepnutí pracovní pozice a anonymní požadavek.
- **Správa** — správce bez pověření neotevře katalog ani přes přímou adresu nebo přepnutí pozice. Přidělí a odebere šéfredaktora jiné osobě, existuje audit, sám přístup nezíská. Ověřit i pokus přidělit roli sobě.
- **Hranice katalogu** — cizí skupina uvidí vydaný název a osnovu včetně nových nadpisů až po vydání. Ve zdroji stránky, odpovědi aplikace, hledání, souvisejících článcích ani přímým stažením nezíská žádné další údaje. Otestovat unikátní výraz v těle, v titulku, v neveřejném konceptu a v názvu souboru. Po zúžení publika v otevřené relaci zbude při dalším načtení jen osnova, po archivaci zmizí i ta.
- **Koncepty** — trenér A vytvoří návrh s obrázkem a souborem. A a šéfredaktor jej otevřou. Jiný trenér ve stejné i jiné skupině, správce bez pověření a anonym nezjistí ani titulek, štítky či počet. Ověřit přímá ID náhledu a souboru i odebrání role šéfredaktora v otevřené relaci.
- **Webový editor** — s vypnutou integrací od prázdného formuláře na počítači i telefonu vyplnit název, shrnutí, formátovaný text, dva nadpisy, více disciplín a věkových kategorií, štítky, obrázek v textu, přílohu a oba druhy odkazů. Uložit i neúplný koncept, zavřít a znovu otevřít, změnit nadpis a ověřit osnovu. Zkontrolovat odstranění štítku, výpadek při uložení a konflikt dvou karet. Oba náhledy musejí odpovídat výsledku po vydání.
- **Vydání** — ověřit přímé vydání do vlastní skupiny a odmítnutí cizí skupiny. Rozpracovanou změnu původního článku uvidí jen její autor a šéfredaktor, ostatní do vydání dál uvidí původní verzi podle oprávnění. Archivace skryje vše, obnova vyžaduje vydání.
- **Členění** — vícenásobné hodnoty, všechny, průnik filtrů, české hledání, návrat k výběru, přejmenování cíle, shodné výsledky bez duplicit. Rozcestník s omezenou lekcí a čtenář v obou skupinách.
- **Obsah** — neplatný formát, nadlimitní soubor, aktivní obsah, chybná vazba obrázku a selhání ukládání. U každého povoleného formátu ověřit stažení, historii a obnovu ze zálohy.
- **Volitelný import** — teprve při samostatném napojení ověřit povolený účet Marka, odmítnutí jiného šéfredaktora, trenéra i správce, odvolané propojení, dvojí pokyn po výpadku, jiné tělo se stejným ID a pokus předepsat autora, publikum či vydání. Přenést jen syntetický text.
- **Technika a lidé** — PHPUnit, MariaDB, registr tras, `php tests/Support/AnonymousSweep.php`, izolované HTTP a prohlížeč pro mobil i desktop. Zvlášť doložit přihlášenou a lidskou přejímku na telefonu. Vydání aplikace, aktivace, pilot a první ostrý článek jsou samostatné kroky.

## Výsledek plánování a další rozhodnutí

Před zahájením vývoje projít s vlastníkem webový formulář, ověřit rozsah případných zásahů šéfredaktora do cizí práce, pravidla pro filtrování zamčených položek a potřebu původních DOC/XLS. Upřesnit názvy věkových kategorií. Přímý vstup z chatu má vlastní pozdější etapu. Žádný bod zde sám nezahajuje realizaci.

- PASS — čtecí průchod pracovních pozic, svěření, nástěnky, soukromých příloh a dokumentace přípravy článku u Rikyho. Ověřený rozsah uvádějí odkazy výše.
- PASS — samostatná ilustrační ukázka se čtyřmi smyšlenými články v lokálním Playwrightu / Chrome na šířkách 320, 390 a 736 px. Zamčený detail má čtyři body, upozornění a žádný odstavec těla, odkaz ani obrázek. Výběr MTB a přípravky vrátí dva výsledky, přechod na podobné cvičení a návrat zachová oba, vyčištění filtrů vrátí všechny čtyři. Bez vodorovného přetečení. Ukázka neprověřuje KIS, práva ani stažení souborů.
- NOT RUN — implementace, změny dat, přenos z ChatGPT, runtime testy KIS, nasazení, aktivace a lidská přejímka. Bez publikace článků.

### Předání dokumentace

- PASS — Windows, PHP CLI, `php tools/check-current-docs.php`, `git diff --check` a kontrola připravených změn `git diff --cached --check`. Katalog JSON je čitelný, původní záznamy zachovány, nový plán je v obou indexech, přehledech, registru a obou denících.
- Lokální zpracování, commit a push větve proběhly. [Rozpracovaný PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) do `main` obsahuje pouze dokumentaci. Kontroly GitHubu sledovat přímo v PR. Bez sloučení a bez změny aplikace.

### Revize editoru a oprávnění 18. 12. 2026

- PASS — ověřeny oba stávající vstupy TinyMCE v PHP, pravidla pro koncepty, oddělení volitelného vstupu z vlákna a dohledatelnost kroků v návrhu. Kontroly dokumentace a rozdílů prošly. Samotný editor knihovny ani jeho ukládání zatím nejsou implementované.
- FAIL — u předchozí revize `4c36ebbe` [běh na PHP 8.2](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50367256630/job/155384535831) skončil při `composer audit --locked` na hlášení `PKSA-m2sm-vwsc-j9wy` pro `guzzlehttp/guzzle`. PHPUnit se nespustil. Ověřeno proti `origin/main`, že se v tomto PR nemění `composer.json` ani `composer.lock`. Závislost vyžaduje samostatné posouzení. Výsledky nových běhů sledovat v [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637).
- PASS — samostatná interaktivní ukázka webového editoru s fiktivním článkem. Chrome / Playwright, šířky 320, 390, 736 a 1024 px. Změna názvu a úrovně nadpisu, přepnutí úplného náhledu a tříbodové osnovy, zobrazení publika a návrat bez vodorovného přetečení. Uložení a vydání byly jen simulované, bez trvalého zápisu. Připojování souborů ani skutečná oprávnění se ukázkou netestovala.
- Revize `d9302209` v #637 — [kontrola dokumentace PASS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50368488874/job/155388829646), [audit závislostí FAIL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50368488846/job/155388830865) se stejným nálezem před testy PHP.
