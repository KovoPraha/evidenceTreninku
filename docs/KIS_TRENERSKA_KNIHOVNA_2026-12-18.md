# KIS-KNIHOVNA-01 · Trenérská knihovna

**KONCEPT k diskusi · 18. 12. 2026** · Vlastník produktu Marek, návrh a případná realizace vývoj KIS. [Registr](WORK_PLAN_CURRENT.md) · [Rozhodnutí](DECISION_LOG.md#d2026-12-18-kis-knihovna)

Větev `codex/kis-trenerska-knihovna-20261218`, samostatný worktree `C:/Users/Marek/ep-kb-20261218`, základ `origin/main` na `63de4870`. Zadání zahrnuje plánování, návrh a dokumentaci. Implementace, přenos podkladů, změny účtů, aktivace a provozní pilot zůstávají mimo zadání.

## Jaký problém řešíme

Trenér přijde před kroužkem na hřiště. Má mladší žáky, kola a pár kuželů. Potřebuje rychle vybrat cvičení, podívat se na nákres a vědět, čeho si při provedení všímat. Vedoucí chce tentýž postup popsat jednou, v dalších lekcích na něj odkazovat a průběžně ho zlepšovat.

Doporučuji položku **Trenérská knihovna** v menu Trenér → Moje práce. „Znalostní databáze“ vystihuje rozsah. „Metodika“ je jeden z druhů obsahu. Knihovna pojme i vzorovou lekci, organizační pokyn nebo tabulku pomůcek. Zpočátku stačí jeden typ záznamu, článek s volitelnými soubory. Každý soubor tak dostane vysvětlení, autora a publikum.

### Co určil vlastník

- Trenér s přístupem do knihovny vidí **katalog všech vydaných článků**. U článku mimo jeho publikum vidí pouze název, osnovu a informaci o chybějícím oprávnění. Přístup do knihovny je založen na samostatných skupinách trenérů, samotná pozice Trenér nestačí.
- Každý zapojený trenér může psát a publikovat ve své skupině. **Rozpracovaný soukromý koncept vidí výhradně jeho autor.** Pověření vydavatelé mohou spolupracovat i na cizích článcích v rozsahu popsaném níže.
- **Šéfredaktorem** má být Marek, případně další člověk, kterého určí. Správce systému může tuto roli přidělit, automaticky ji nezískává.
- Text se může vyvíjet diktováním ve vlákně ChatGPT. Na pokyn se má uložit jako koncept do KIS. Člověk doplní odkazy a soubory, zkontroluje náhled a rozhodne o vydání.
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

Osnova vznikne automaticky ze skutečných nadpisů druhé a třetí úrovně v pořadí textu. Při každém uložení se přepočte v soukromém náhledu. Zachovat jen text nadpisů a jejich pořadí, odstranit odkazy, obrázky, skryté poznámky a formátování. Před vydáním vyžadovat alespoň jeden smysluplný nadpis i u krátkého textu. Pokud nadpisy chybějí, může je navrhnout ChatGPT, autor je doplní přímo do textu. Žádné automatické výpisky z odstavců. Náhled „Co uvidí ostatní trenéři“ umožní zkontrolovat, že už samotné nadpisy neprozrazují citlivé údaje. Vydaná osnova se nemění až do vydání nové verze.

Přirovnání k prémiovému přístupu u Rikyho se týká způsobu zobrazení. Přístup přiděluje klub podle skupin, bez plateb a předplatného.

**Moje články.** Každý zapojený trenér má akci Nový článek, vlastní koncepty a vydané články. Vidí zvolenou skupinu a vedle sebe Uložit koncept, Náhled a Vydat. Náhled ukáže obě čtenářské podoby i změny publika. Pověření lidé mají navíc Redakci. V cizích seznamech se soukromá práce neobjeví ani jako počet nebo datum změny.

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
| Pověřený vydavatel skupiny | Přebírá redakční práci ve svěřené skupině v rozsahu popsaném níže. Nemá přístup k cizím soukromým konceptům. |
| Šéfredaktor | Explicitně pověřený vlastník nebo jím určená osoba. Všechny vydané texty, změny publika napříč skupinami, redakční dohled a archiv. Bez přístupu k cizím soukromým konceptům. |
| Správce systému | Může přidělit a odebrat roli šéfredaktora. Z této správy mu neplyne ani katalog, plný text, přístup ke konceptům nebo možnost publikovat. Pokud je současně členem skupiny, má v trenérském kontextu jen práva z členství a samostatných pověření. |
| Napojení ChatGPT | Pouze vytvoření soukromého konceptu jménem připojeného autora. Bez čtení knihovny, předávání a publikace. |

**Správa práv.** Využít existující přehled pracovních účtů. U role Šéfredaktor doporučuji samostatné potvrzení, zákaz přidělení sobě samému a záznam kdo, komu, kdy a z jakého důvodu oprávnění změnil. Rozhodnutí, koho pověřit, zůstává na Markovi. Správce má technickou možnost přidělit roli jinému účtu a tento krok sám o sobě nedokazuje souhlas vlastníka. Pro první verzi doporučuji audit bez zavádění druhého schvalovatele. Běžnou správu skupin, členství a skupinových vydavatelů svěřit šéfredaktorovi.

### Pravidla publika

1. Skupiny knihovny jako „Trenéři kroužků“ a „Dráhoví trenéři“ jsou samostatné seznamy pracovních účtů. Nepřebírají soupisky dětí, subjekty ani disciplíny. Skupiny jsou rovnocenné. Zařazení do více skupin rozšiřuje čtení, nevytváří nadřízenost. Platné členství otevírá katalog i tehdy, když skupina zatím nemá vlastní vydaný text.
2. Vyžadovat aktivní pracovní účet, oprávněnou pozici a aktivní kontext Trenér. Kontrola proběhne i při přepnutí administrátora do této pozice. Nad tím platí členství a průnik s publikem, případně samostatné pověření šéfredaktora. Ztráta posledního oprávnění zavře i katalog. Při odebrání skupiny se zastaví i práce s jejími koncepty, ty se tím nikomu jinému neotevřou.
3. Plné znění pro další skupiny nebo **Všechny skupiny knihovny** včetně budoucích může povolit šéfredaktor. Prázdný výběr při vydání odmítnout. Zánik poslední cílové skupiny nikdy neotevře text všem. Doporučuji pozastavit takové vydání a upozornit šéfredaktora, aby zvolil jiné publikum nebo archiv.
4. Nový člen vidí i dříve vydaný povolený obsah. Po změně práv se při dalším požadavku uplatní nový rozsah včetně uložené adresy souboru. Již stažené kopie nelze odvolat. Článek o dráze smí číst trenér kroužku, pokud patří do jeho publika. Filtr „Dráha“ práva nemění.
5. Oddělit původního autora, vlastníka pracovní kopie, posledního editora a vydavatele. Kontrolovat oprávnění v každém požadavku, při zápisu opět v transakci. Zastaralé uložení či vydání odmítnout, nabídnout načtení nové verze a možnost zkopírovat vlastní změny.

### Soukromá práce a vydání

Doporučený kompromis mezi soukromím a společnou redakcí k potvrzení vlastníkem.

- **Soukromý koncept** vzniká pro jednoho autora v jedné zvolené skupině. Ani kolega ze stejné skupiny, její vydavatel, šéfredaktor či správce neuvidí jeho existenci, osnovu, obrázky ani přílohy. Změny oprávnění z konceptu neudělají sdílený obsah.
- **Vydat ve skupině** umožní trenérovi přímo vydat vlastní práci do jedné zvolené skupiny. Při více členstvích musí být zřejmé, za kterou skupinu píše. Katalog zpřístupní název a osnovu všem členům knihovny. Širší publikum spravuje šéfredaktor.
- **Předat redakci** je volitelný samostatný krok. Autor výslovně potvrdí, komu předává hotový návrh. Vznikne redakční kopie pro pověřené vydavatele dané skupiny a šéfredaktora. Původní soukromé verze, poznámky a nepoužité soubory se nesdílejí. Redakce může text upravit a vydat se zachováním autorství. Ohlídat jediné vydání téhož předaného textu.
- **Po vydání** autor, příslušný vydavatel nebo šéfredaktor může připravit opravu z vydané verze ve vlastní pracovní kopii. U článku rozšířeného na další skupiny má nové vydání potvrdit šéfredaktor, aby skupinovou úpravou nešlo změnit obsah pro cizí skupiny. Každé nové vydání zneplatní starší rozpracované pokusy o vydání stejného základu, zachová ale soukromou práci autorů.

## Od diktátu k vydání

1. **Ve vlákně** autor diktuje, upravuje a doplňuje podklady. Například „Připrav z toho cvičení pro přípravku a mladší žáky, MTB i silnice. Doplň typické chyby a navrhni štítky.“ V chatu může vzniknout více verzí.
2. **Na výslovný pokyn** „Ulož do KIS jako koncept“ se předá výsledný text. Do KIS se nepřenáší celý rozhovor, hlas, soukromé poznámky, seznam sportovců ani zdrojové soubory. Výsledkem má být číslo konceptu a přihlášením chráněný odkaz. Bez potvrzení KIS se úspěch nehlásí.
3. **V KIS** autor otevře soukromý koncept ve zvolené skupině, zkontroluje automatickou osnovu, potvrdí nebo změní navržené členění, připojí obrázky a přílohy, vybere související články a publikum v rámci svých práv. Nadpis, osnova, krátké shrnutí, text, obě osy určení a publikum jsou nutné až pro vydání.
4. **Náhled** ukáže skutečný vzhled pro vlastní skupinu i pro čtenáře s přístupem jen k osnově, stav odkazů, počet dostupných příloh a změny proti poslednímu vydání. Při rozšíření publika výslovně upozorní na nově dostupné soubory. Oprávněný člověk potvrdí „Vydat v knihovně“. Bez e-mailu, widgetu nebo zápisu na nástěnku.
5. **Další úprava** založí pracovní kopii z posledního vydání. Čtenáři do potvrzení vidí původní text, obrázky, odkazy i původní publikum. Vydáním se vše přepne současně. Při naléhavém stažení lze článek ihned archivovat. Vrácení starší verze vytvoří nový koncept s novou kontrolou publika.

### Jak připojit ChatGPT jednoduše

[Rikyho dokumentace přípravy článku](https://github.com/mmmixamarek-source/riki-nanoclaw/blob/HEAD/docs/riki-roadmap/article-draft-intake.md) dokládá oddělené shromažďování podkladů, verzovaný Markdown a samostatné vydání. Přebíráme tento postup. Přístup k cizím zdrojům, stávající přihlašovací údaje ani publikační cíle se do KIS nepřenášejí. Přesný způsob doporučování na blogu Pohledem trenéra nebyl ověřen. Níže je vlastní jednoduchá varianta.

**První použitelný krok.** Stejný formulář zvládne ruční psaní i vložení připraveného Markdownu z vlákna. Uloží koncept, který lze normálně upravit. Knihovna zůstane použitelná i při výpadku integrace. Ruční vložení je mezikrok, přímé uložení z chatu zůstává součástí cíle.

**Cílový krok.** Samostatná akce `create_library_draft` přístupná přes autorizované propojení ChatGPT s KIS. Současný přístup k článkům u Rikyho ani [rozhraní tréninkového bota](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md) tuto operaci neposkytují. Jako první ověřit, zda zamýšlený klient a účet dovolí připojit nástroj se zápisem a ověřit konkrétního autora. Forma propojení zůstává otevřená, do té doby nelze slíbit přímé ukládání z libovolného vlákna.

| Součást navržené akce | Pravidlo |
| --- | --- |
| Identita | Samostatné odvolatelné propojení s účtem oprávněného autora, omezené na vytvoření konceptu. Server odvodí osobu z ověřeného spojení a prověří zvolenou pracovní skupinu. Při více skupinách bez výběru uložit až po upřesnění. Bez sdílení session, hesla nebo klíče v chatu. |
| Vstup | Jedinečné ID požadavku, název, shrnutí, tělo Markdown, volitelné návrhy disciplín, věku, druhu a štítků. Bez publika, ID autora, stavu vydání, souborů a automatického stahování z adres. |
| Výsledek | ID, verze a interní odkaz na právě uložený koncept. Tentýž požadavek od téhož účtu vrátí stejný výsledek, jiný obsah se stejným ID vyvolá konflikt. Po časovém limitu zopakovat se stejným ID. |
| Hranice | Bez výpisu knihovny, čtení cizích draftů, přepisu existujícího článku, mazání a vydávání. Neznámé položky číselníků nabídnout autorovi k doplnění. Omezit velikost a četnost požadavků, zaznamenat původ a výsledek bez obsahu chatu. |

Pro první verzi stačí jeden přenos až po dopracování textu. Pokud bude nutné pokračovat v témže vlákně po redakčních změnách, samostatně navrhnout aktualizaci podle konkrétního ID a očekávané revize. Automatické párování podle názvu by mohlo přepsat práci kolegy.

## Jak obsah třídit a hledat

| Osa | Návrh pro první verzi |
| --- | --- |
| Disciplína | Horská kola (MTB), silnice, dráha. Více hodnot nebo samostatná volba „Všechny disciplíny“. |
| Věková kategorie | Pracovní seznam předpřípravka, přípravka, mladší žáci, starší žáci, kadeti, junioři, dospělí. Více hodnot nebo „Všechny věkové kategorie“. Klubu zbývá potvrdit názvy. Neodvozovat z letošních ročníků narození. |
| Druh | Volitelně jedna hodnota z nabídky Metodika, Cvičení, Lekce, Organizace, Pomůcka. Rozcestník lze vytvořit jako metodický článek. |
| Štítky | Volitelné konkrétní pojmy napříč disciplínami, např. rovnováha, zatáčení, dvojice, déšť. Chat navrhne 3 až 5, vydavatel potvrdí, sjednotí nebo smaže. Použít našeptávač existujících názvů, nové založit vědomě. |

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
- Obrázek, náhled i stažení vždy přes autorizovanou cestu s vazbou na konkrétní verzi a soubor. Soubory vydané verze zpřístupnit pouze při plném čtení, u soukromé verze pouze jejímu autorovi. Dokumenty ke stažení, bezpečný název, soukromá odpověď bez ukládání do sdílené mezipaměti. Při chybě zápisu uklidit nově uložený soubor. Při změně verze zachovat soubory používané historií.

## Technický návrh pro KIS

| Ověřená výchozí část v main | Doporučené využití |
| --- | --- |
| [Pracovní kontexty](../includes/staff_workspaces.php), [správa pracovních pozic](../sprava_pracovnich_pozic.php), [přehled přístupů](ACCESS_OVERVIEW_2026-11-07.md), [správce systému](KIS_SPRAVCE_SYSTEMU_2026-12-10.md) | Zaregistrovat stránky v `staffRouteOwners()`, nabídku podmínit právem ke knihovně. Pro správu oddělená cesta správce a samostatná kontrola pověření. Bez změny původních rolí. |
| [Svěření trenérům](../includes/coach_scope.php) a [více subjektů](KIS_MULTI_SUBJECT_2026-12-15.md) | Svěření řeší skutečné osoby a skupiny sportovců. Knihovna má vlastní členství pracovních účtů bez dopadu na přístup k osobám či financím. |
| [Nástěnka](KIS_NASTENKA_2026-12-15.md), [logika vydání](../includes/announcement_board.php) | Využít postup koncept, náhled, kontrola revize a audit. Zprávy používají jiné příjemce, termíny a distribuci. Nezapisovat do `oznameni`, nevytvářet kopie na každého čtenáře, nepouštět odesílání. |
| [Přílohy nástěnky](../includes/announcement_board_attachments.php), [privátní úložiště](../includes/private_storage.php), [obrázky](../includes/secure_upload.php) | Nástěnka přijímá PDF, JPG, PNG a WebP, obrázky převádí na JPEG. Běžné úložiště podporuje PDF, JPEG a PNG. Dočasný import UCI XLSX má vlastní cestu. Pro trvalé Office přílohy vytvořit oddělené ukládání a čtení. |

**Jednoduchá architektura.** Modul v existujícím PHP/PDO, MariaDB a Bootstrapu. Seznam, detail, jeden redakční formulář s náhledem a historií, chráněné soubory a správa přístupu. Žádný další web, druhé přihlašování, publikační server ani synchronizace s veřejným blogem.

Jedna společná služba rozhodne mezi žádným přístupem, osnovou a plným čtením. Pro katalog bez plného oprávnění načte z vydané verze jen stabilní identifikátor odkazu, název a textovou osnovu. Tělo, popis, autor, štítky, názvy příloh, fotografie, data pro tisk ani skryté úryvky se do klienta vůbec neodešlou. Oddělit čtení vlastního konceptu od čtení vydání, včetně náhledu souborů. Stejná pravidla použít pro výsledky před stránkováním a ve všech pomocných voláních.

Pro text doporučuji omezený Markdown s lištou pro nadpis, zvýraznění, seznam, odkaz a obrázek, včetně náhledu před uložením. Použít udržovaný parser ověřený s Composerem a vypnout surové HTML. Obrázky a interní odkazy vykreslit vlastními prvky podle ID s kontrolou oprávnění. Adresy zdrojů jen s povoleným protokolem, bez automatického načítání externích médií. Sanitizace nástěnky sama nezachová nadpisy a obrázky. Alternativou je stávající vizuální editor s přísnou filtrací HTML, ten by ale přidal převod z textu připraveného ve vlákně.

### Co ukládat

| Oblast | Minimální návrh vazeb |
| --- | --- |
| Přístupy | Skupiny knihovny, členství pracovní účet × skupina, případné pověření vydavatele pro danou skupinu, nezávislé výslovné pověření šéfredaktora a evidence odebrání. |
| Článek | Stabilní ID, původní autor, zdrojová skupina, odkaz na právě vydanou verzi, archivace. Pracovní kopie podle autora úpravy a výchozí vydané revize. Rozpracovanou cizí kopii nelze převzít přes ID článku. |
| Verze | Článek, číslo revize, výchozí revize, vlastník pracovní kopie, stav, název, odvozená osnova, shrnutí, text, čistý text pro hledání, rozsah publika, příznaky „všechny“, editor a čas, vydavatel a čas. Vazby na vybrané skupiny patří verzi. Vydané verze jsou neměnné. |
| Členění | Jedna sada pojmů s druhem osy a stabilním kódem, vazba více pojmů na jednu verzi. Přejmenování pojmu neztratí přiřazení. |
| Soubory a odkazy | Metadata privátního souboru a vazba na verzi s popiskem a pořadím. Ruční odkaz z verze na stabilní ID cílového článku. Automatické návrhy počítat při čtení. |
| Historie | Události změn oprávnění, uložení, vydání, změny publika a archivace s aktérem a časem. Pro import jedinečná dvojice ověřeného účtu a ID požadavku, otisk vstupu a výsledek. |

Pracovní verzi lze upravovat s kontrolou čísla změny. Vydání zamkne článek, znovu prověří oprávnění a očekávanou revizi, ověří cíle, soubory a publikum a v jedné transakci přepne ukazatel a zapíše audit. Formulářové zápisy s CSRF. Oddělená migrace podle [pravidel KIS](../migrations/README.md), kontrola záloh tabulek i privátních souborů a zkušební obnova. Při potížích vypnout přístup k modulu i integraci a zachovat obsah.

## Doporučené pořadí a hranice

| Etapa po schválení | Co odevzdat | Jak poznáme výsledek |
| --- | --- | --- |
| 1. Knihovna v KIS | Skupiny, šéfredaktor, publikum, soukromé koncepty, společný katalog, generovaná osnova, vložení textu, oba náhledy, vydání, úprava, archiv, hledání a obě osy. PDF, fotografie, ruční odkazy a ukázkový rozcestník. | Trenér vydá ve své skupině. Druhá skupina uvidí jen název a osnovu. Na telefonu lze otevřít vlastní plánek. |
| 2. Dokončení první verze | Podobné články, štítky, Word a Excel podle potvrzených formátů, přímé uložení konceptu z chatu. Proveditelnost připojení ověřit už na začátku etapy 1. | Opakování přenosu nevytvoří duplicitu. Chat nic nevydá. Dokumenty a doporučení respektují stejná práva jako článek. |
| 3. Malý pilot | Po samostatném souhlasu dvě skupiny, dva vydavatelé, přibližně 8 až 12 krátkých textů, jeden rozcestník a dvě cvičení použitelná napříč disciplínami. | Trenér bez nápovědy do minuty najde použitelné cvičení, otevře plánek a navazující článek. Zapsat chybějící filtry, nevhodné návrhy a důvody. |

**Odložit** veřejné publikování, import blogu, komentáře, známkování, sledování přečtení, povinné školení, automatické e-maily, kalendář vydávání, složitý strom kapitol, vlastní videoarchiv, chatbot nad knihovnou, vyhledávání v přílohách a živou souběžnou editaci. Propojení s plánovačem později jen jako interní odkaz dostupný oprávněnému trenérovi. Do pokynů pro sportovce se obsah sám nepřenese.

### Budoucí přejímka

- **Viditelnost** — vytvořit skupiny A a B, trenéry bez skupiny, v A, v B a v obou. Vydat článek pro všechny, jen A a pro A+B. Trenér B otevře u článku A pouze osnovu. Ověřit i prázdné publikum, změnu členství, deaktivaci účtu, odebrání poslední skupiny, přepnutí pracovní pozice a anonymní požadavek.
- **Správa** — správce bez pověření neotevře katalog ani přes přímou adresu nebo přepnutí pozice. Přidělí a odebere šéfredaktora jiné osobě, existuje audit, sám přístup nezíská. Ověřit i pokus přidělit roli sobě.
- **Hranice katalogu** — cizí skupina uvidí vydaný název a osnovu včetně nových nadpisů až po vydání. Ve zdroji stránky, odpovědi aplikace, hledání, souvisejících článcích ani přímým stažením nezíská žádné další údaje. Otestovat unikátní výraz v těle, v titulku, v neveřejném konceptu a v názvu souboru. Po zúžení publika v otevřené relaci zbude při dalším načtení jen osnova, po archivaci zmizí i ta.
- **Redakce** — A uloží soukromý koncept, kolega ve stejné skupině, vydavatel i šéfredaktor jej nedohledají. Ověřit přímé vydání do vlastní skupiny a odmítnutí cizí skupiny. U druhého článku A výslovně předá kopii, B ji upraví a vydá, A má zachované autorství. Stará karta A nesmí přepsat práci B. Rozpracovaná nová verze včetně publika a příloh neovlivní vydanou. Archivace skryje vše, obnova vyžaduje vydání.
- **Členění** — vícenásobné hodnoty, všechny, průnik filtrů, české hledání, návrat k výběru, přejmenování cíle, shodné výsledky bez duplicit. Rozcestník s omezenou lekcí a čtenář v obou skupinách.
- **Obsah** — neplatný formát, nadlimitní soubor, aktivní obsah, chybná vazba obrázku a selhání ukládání. U každého povoleného formátu ověřit stažení, historii a obnovu ze zálohy.
- **Chat** — platné, neplatné a odvolané pověření, dvojí pokyn po výpadku, jiné tělo se stejným ID, pokus předepsat autora, publikum či vydání. Přenést jen syntetický text.
- **Technika a lidé** — PHPUnit, MariaDB, registr tras, `php tests/Support/AnonymousSweep.php`, izolované HTTP a prohlížeč pro mobil i desktop. Zvlášť doložit přihlášenou a lidskou přejímku na telefonu. Vydání aplikace, aktivace, pilot a první ostrý článek jsou samostatné kroky.

## Výsledek plánování a další rozhodnutí

Před zahájením vývoje projít s vlastníkem obě podoby článku a potvrdit pravidla pro filtrování zamčených položek a potřebu původních DOC/XLS. Upřesnit názvy věkových kategorií, správu členství a dostupný způsob připojení chatu. Žádný bod zde sám nezahajuje realizaci.

- PASS — čtecí průchod pracovních pozic, svěření, nástěnky, soukromých příloh a dokumentace přípravy článku u Rikyho. Ověřený rozsah uvádějí odkazy výše.
- PASS — samostatná ilustrační ukázka se čtyřmi smyšlenými články v lokálním Playwrightu / Chrome na šířkách 320, 390 a 736 px. Zamčený detail má čtyři body, upozornění a žádný odstavec těla, odkaz ani obrázek. Výběr MTB a přípravky vrátí dva výsledky, přechod na podobné cvičení a návrat zachová oba, vyčištění filtrů vrátí všechny čtyři. Bez vodorovného přetečení. Ukázka neprověřuje KIS, práva ani stažení souborů.
- NOT RUN — implementace, změny dat, přenos z ChatGPT, runtime testy KIS, nasazení, aktivace a lidská přejímka. Bez publikace článků.

### Předání dokumentace

- PASS — Windows, PHP CLI, `php tools/check-current-docs.php`, `git diff --check` a kontrola připravených změn `git diff --cached --check`. Katalog JSON je čitelný, původní záznamy zachovány, nový plán je v obou indexech, přehledech, registru a obou denících.
- Lokální zpracování, commit a push větve proběhly. [Rozpracovaný PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) do `main` obsahuje pouze dokumentaci. Kontroly GitHubu sledovat přímo v PR. Bez sloučení a bez změny aplikace.
