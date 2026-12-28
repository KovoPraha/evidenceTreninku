# KIS-KNIHOVNA-01 · Trenérská knihovna

**[Rozvoj knihovny a soukromé série · 28. 12. 2026](#kis-knihovna-10)** · [Přehled 13 návrhů](#přehled-všech-13-návrhů)

**V1 · [produkční pilot](#produkční-pilot-18-12-2026) · 18. 12. 2026** · Vlastník produktu Marek, návrh a případná realizace vývoj KIS. [Registr](WORK_PLAN_CURRENT.md) · [Rozhodnutí](DECISION_LOG.md#d2026-12-18-kis-knihovna)

Větev `codex/kis-trenerska-knihovna-20261218`, samostatný worktree `C:/Users/Marek/ep-kb-20261218`, základ `origin/main` na `63de4870`. Vlastník schválil implementaci v1 v [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637). Aktuální [implementace a přejímka](#první-funkční-verze) navazuje na původní návrh níže. Původní zadání implementace následně rozšířil vlastník o produkční pilot uvedený na konci dokumentu.

**Revize zadání 18. 12.** Trenér obslouží celý článek ve vizuálním editoru KIS. Koncept vidí pouze autor a šéfredaktor. Založení z vlákna se týká výhradně Marka a je oddělené od první verze.

**Revize přístupů a obsahu 18. 12.** Jen Obecné je automatické. Další skupiny přiřazuje ručně šéfredaktor. [Přístupy](#přístupy-a-správa-trenérů) · [Pevné označení vydání](#článek-trenéra-a-klubová-metodika) · [Návrh statistik](#statistiky-využití-pro-šéfredaktora). Reálný sběr dat není součástí plánování.

## Jaký problém řešíme

Trenér přijde před kroužkem na hřiště. Má mladší žáky, kola a pár kuželů. Potřebuje rychle vybrat cvičení, podívat se na nákres a vědět, čeho si při provedení všímat. Vedoucí chce tentýž postup popsat jednou, v dalších lekcích na něj odkazovat a průběžně ho zlepšovat.

Doporučuji položku **Trenérská knihovna** v menu Trenér → Moje práce. „Znalostní databáze“ vystihuje rozsah. Každé vydání se označí jako Článek trenéra nebo Klubová metodika. Knihovna pojme i vzorovou lekci, organizační pokyn nebo tabulku pomůcek. Zpočátku stačí jeden typ záznamu, článek s volitelnými soubory. Každý soubor tak dostane vysvětlení, autora a publikum.

### Co určil vlastník

- Všichni současní i noví trenéři čtou a vydávají v **Obecných** a vidí katalog všech vydaných článků. U článku mimo své skupiny vidí pouze označení, název, osnovu a informaci o chybějícím oprávnění. Kroužek, Závodní tým mladší, Závodní tým starší a High Level Performance jsou samostatné skupiny bez dědění přístupu.
- Každý zapojený trenér může psát, ukládat koncepty a publikovat ve své skupině. **Koncept vidí jen jeho autor a šéfredaktor.** Toto pravidlo platí i pro obrázky, přílohy a dosud nevydané změny.
- **Šéfredaktorem** má být Marek, případně další člověk, kterého určí. Správce systému může toto pověření přidělit. Samotné přepnutí pozice je nikdy neudělí. Správu trenérů knihovny má výhradně šéfredaktor, včetně jmenovitého přiřazení High Level Performance.
- Hlavní cestou je kompletní WYSIWYG editor v prohlížeči včetně názvu, štítků, kategorií, souborů, odkazů a publika. Pouze Marek má mít později i možnost založit koncept z vlákna ChatGPT.
- Více disciplín i věkových kategorií na článek, ruční odkazy, automatické návrhy podobných článků, dokumenty a obrázky přímo v textu. Automatické štítky a další členění jsou k diskusi.
- Šéfredaktor vydává Klubovou metodiku a může na ni povýšit Článek trenéra. Každé vydání má označení viditelné už v seznamu a dostupné jako filtr.
- Bez komentářů, hodnocení a potvrzení přečtení. Pro šéfredaktora navrhnout jmenovitý přehled otevření článků, případně odhad času. High Level Performance a kód pro blog mají nyní nízkou prioritu.

Následující technické provedení, návrhy rozšíření a ilustrační příklady jsou k diskusi. Žádné skutečné účty jsme nezařadili.

## Co uvidí trenér

**Knihovna.** Výchozí seznam zahrnuje všechna aktuální vydání včetně zamčených. Každý řádek začíná označením „Článek trenéra“ nebo „Klubová metodika“. Odemčený řádek obsahuje název, jednu větu o použití, určení a typ přílohy. U ostatních jen označení, název, zámek a „Pouze osnova“. Nahoře hledání a filtry Označení, Disciplína a Věková kategorie. Další filtry otevřou formu a štítky. Na mobilu se filtry zalomí. Návrat z detailu zachová výběr a místo v seznamu. Prázdný výsledek nabídne zrušení filtrů.

**Celý článek.** Označení, titulek, stručné použití, určení, autor a datum poslední vydané změny. Následuje rozbalovací osnova s odkazy na kapitoly, vlastní text s obrázky a popisky, pojmenované soubory s typem a velikostí, ruční odkazy „Autor doporučuje“ a „Podobné články“. Zkopírovaná adresa vede po přihlášení na aktuální povolenou podobu článku.

**Pouze osnova.** Trenér kroužků otevře „První trénink na dráze“. Uvidí přesně tento obsah.

> **Klubová metodika · První trénink na dráze**
>
> 1. Seznámení s velodromem
> 2. Rozdělení jezdců do skupin
> 3. První jízda na dráhovém kole
> 4. Společné vyhodnocení
>
> K plnému textu a přílohám tohoto článku nemáte přístup. Pokud je potřebujete k trénování, požádejte šéfredaktora o rozšíření přístupu.

Stejnou informaci zobrazit u přehledu vlastních skupin. Stačí text bez formuláře, automatické žádosti či odesílání zprávy.

Osnova vznikne automaticky ze skutečných nadpisů druhé a třetí úrovně v pořadí textu. Při každém uložení se přepočte v soukromém náhledu. Zachovat jen text nadpisů a jejich pořadí, odstranit odkazy, obrázky, skryté poznámky a formátování. Před vydáním vyžadovat alespoň jeden smysluplný nadpis i u krátkého textu. Pokud nadpisy chybějí, editor nabídne označení odstavce jako nadpisu. Žádné automatické výpisky z odstavců. Náhled „Co uvidí ostatní trenéři“ umožní zkontrolovat, že už samotné nadpisy neprozrazují citlivé údaje. Vydaná osnova se nemění až do vydání nové verze.

Přirovnání k prémiovému přístupu u Rikyho se týká způsobu zobrazení. Přístup přiděluje klub podle skupin, bez plateb a předplatného.

**Moje články.** Každý zapojený trenér má akci Nový článek, vlastní koncepty a vydané články. Šéfredaktor má navíc přehled všech konceptů s filtrem autora. Trenér může přímo v KIS otevřít rozepsaný článek, upravit ho, uložit, zobrazit oba náhledy a vydat.

### Příklad jednoho článku

| Pole | Ilustrační obsah |
| --- | --- |
| Název a označení | Kam se dívat v zatáčce · Článek trenéra |
| Forma | Cvičení |
| Použití | Krátké stanoviště pro nácvik pohledu k výjezdu. |
| Disciplíny a věk | MTB, silnice · přípravka, mladší žáci |
| Štítky | zatáčení, pohled, práce s kužely |
| Přístup | Kroužek. Šéfredaktor může přidat Závodní tým mladší ke stejnému článku. |
| V těle | Cíl, pomůcky, postup, nákres stanoviště, co sledovat, snadnější a těžší varianta |
| Ke stažení | Plánek stanoviště v PDF a volitelně rozpis skupin v Excelu |
| Autor doporučuje | Jak učit děti pracovat s pohledem |
| Podobné články | Dvě branky, jeden výjezd, pokud jej čtenář smí číst celý. |

**Jak z článků vznikne metodika.** První rozcestník „První čtyři lekce kroužku“ je obyčejný článek s očíslovanými odkazy. U každé lekce je cílem jedna dovednost, odkaz na cvičení a poznámka, podle čeho poznat, že skupina může pokračovat. Tentýž článek o zatáčce může být součástí výuky MTB i silnice. Úprava se projeví v obou cestách. Pořadí výuky určí trenér, automatika nabídne další náměty.

Pro začátek stačí nabídnout dvě nepovinné osnovy jako předvyplněný text.

- **Cvičení** — cíl, pro koho, čas a pomůcky, rozestavení, postup, co sledovat, typická chyba, zjednodušení a ztížení.
- **Lekce** — cíl lekce, časový plán, odkazy na cvičení v pořadí, varianta pro jiný počet dětí, krátké vyhodnocení.

Metodický text, tabulka nebo pokyn může začít prázdnou stránkou. Každá nová kolonka znamená práci při vydávání. Čas, prostor a pomůcky bych změnil na filtry teprve podle skutečného hledání trenérů.

## Přístupy a správa trenérů

### Rozhodnutí vlastníka

Každý stávající i nový trenér má automaticky **Obecné**, může tam číst i samostatně vydávat a vidí katalog všech vydaných článků. Vedle Obecných jsou čtyři samostatné skupiny. Příslušnost k jedné nedává práva v jiné. Trenér může patřit do více skupin. High Level Performance je výběrová skupina s vlastním obsahem. Označení nejvyšší úrovně nezavádí dědění oprávnění.

| Kdo je přihlášen | Obecné | Kroužek | Závodní tým mladší | Závodní tým starší | High Level Performance |
| --- | --- | --- | --- | --- | --- |
| Nový trenér bez dalšího zařazení | Plné | Osnova | Osnova | Osnova | Osnova |
| Trenér kroužku | Plné | Plné | Osnova | Osnova | Osnova |
| Trenér mladšího týmu | Plné | Osnova | Plné | Osnova | Osnova |
| Trenér staršího týmu | Plné | Osnova | Osnova | Plné | Osnova |
| Trenér kroužku a staršího týmu | Plné | Plné | Osnova | Plné | Osnova |
| Pouze High Level Performance | Plné | Osnova | Osnova | Osnova | Plné |
| Šéfredaktor | Plné | Plné | Plné | Plné | Plné |

„Plné“ znamená čtení vydaného článku včetně souborů a možnost vydat vlastní článek pro uvedené publikum. „Osnova“ znamená pouze označení, vydaný název, kapitoly a upozornění na omezený přístup. Práva k úpravě cizí práce z tabulky neplynou. Koncept je dostupný jen autorovi a výslovně pověřenému šéfredaktorovi. Kód pro blog má samostatné pravidlo.

**Jednoduché pravidlo vydání.** V editoru je zvlášť „Koho trénujeme“ (věk, disciplíny) a „Kdo může číst celý článek“ (publikum). Článek o přípravce může být určen jen trenérům závodního týmu. Článek o dráze může být v Obecných. Věk, disciplína, štítky ani úroveň odbornosti nemění práva.

- Autor zvolí **Obecné – všichni trenéři** nebo jednu svoji přidělenou skupinu. Šéfredaktor může cílit jeden text na více skupin, např. oba závodní týmy. Plný přístup stačí přes jednu z cílových skupin. Obecné je samostatná volba a nelze ji kombinovat s omezením. Nikdy automaticky nenahradí prázdné nebo ztracené publikum.
- Před vydáním výslovně ukázat publikum. Přesun z omezené skupiny do Obecných vyžaduje potvrzení, že se zpřístupní také všechny přílohy. Jde o potvrzení vydávajícího trenéra, bez dalšího schvalování šéfredaktorem. Volba příkladu „Vydat všem trenérům“ má být viditelně odlišná od „Vydat pro Kroužek“.
- Přidáním do skupiny se zpřístupní i její starší vydání. Odebrání poslední nadstavbové skupiny ponechá Obecné a osnovy. Při dalším požadavku se znovu ověří práva i pro přímé odkazy, obrázky, přílohy a již otevřený editor. Již získané kopie tím zneplatnit nelze.
- Při ztrátě skupiny zablokovat vydání do původního cíle. U rozpracované opravy dřívějšího skupinového vydání odepřít další přístup k převzatému chráněnému obsahu bez plného oprávnění. Zachovat práci pro šéfredaktora a nešířit ji automaticky. Vlastní dosud nevydaný původní text může aktivní autor dál připravovat. Opuštěnému vydanému textu lze změnit správu při zachování původního autorství.

### Administrace přímo v knihovně

**Trenérská knihovna → Správa trenérů** je samostatná obrazovka dostupná pouze šéfredaktorovi. Vystačí jeden vyhledávatelný seznam současných trenérů. Skupiny se spravují na řádku nebo v detailu na telefonu. Ukázka stavu bez skutečných jmen:

| Trenér | Obecné | Kroužek | Mladší | Starší | High Level Performance |
| --- | --- | --- | --- | --- | --- |
| Nový trenér | Automaticky | — | — | — | — |
| Trenér dvou programů | Automaticky | Ano | Ano | — | — |
| Specialista | Automaticky | — | — | Ano | Ano |

1. Existující účty použít přímo. Obecné je viditelné jako automatické a nelze je odškrtnout. Při vzniku trenéra se nic nekopíruje a nečeká se na noční úlohu. Šéfredaktor vidí filtr „Jen Obecné“, který usnadní kontrolu nových trenérů.
2. Šéfredaktor zaškrtne nebo odebere konkrétní skupiny. Před uložením uvidí změnu, po uložení skutečný stav. High Level Performance přiděluje výhradně jmenovitě. Bez převzetí z hromadné volby, úrovně účtu nebo tréninkového plánu. Přiřazení určují plné čtení i cíle vlastního vydání.
3. Zaznamenat kdo, co, komu a kdy změnil. Při souběhu zabránit přepsání novější změny. Volitelný konec platnosti je užitečný pro dočasnou výpomoc. Při odchodu z oddílu nebo odebrání pozice ukončit účinnost dalších oprávnění. Při návratu ověřit stará pověření, automaticky obnovit jen Obecné.
4. Správa knihovny nedává právo založit pracovní účet, měnit jeho heslo, zasahovat do soupisek ani otevřít karty dětí. Ostatní trenéři vidí vlastní přístupy a vysvětlení, proč se jim zobrazuje jen osnova, bez seznamu členů cizí skupiny.

### Šéfredaktor mimo přepínač pracovních pozic

Ve [stávajícím registru](../includes/staff_workspaces.php) nabízí `staffAvailablePositions()` superadministrátorovi všechny registrované pracovní pozice. [Horní menu](../hlavicka.php), [přepnutí](../prepnout_pracovni_pozici.php) a obnova relace s tímto modelem počítají. Pouhé přidání pozice do registru by tedy odporovalo zadání.

- **Šéfredaktor je výslovné pověření konkrétního pracovního účtu v knihovně.** Nezařazovat do `staffPositionDefinitions()`, seznamu přepínatelných pozic, kompatibilních balíčků, ani do výjimek pro superadministrátora. Pověřený trenér dostane v knihovně přímo správu trenérů a přehled konceptů bez přepínání na novou pozici.
- Běžný přístup vyžaduje aktivní pracovní účet, skutečný řádek `staff_user_positions` s `position_code='coach'` a práci v kontextu Trenér. Kontrola přímo v databázi, bez náhradního oprávnění z hodnoty role, přepínače nebo pouhé existence účtu v `treneri`. Selhání ověření nesmí otevřít obsah. Pro správu, statistiky, povyšování a čtení cizích konceptů je navíc nutné platné jmenovité pověření šéfredaktora. Ověřit i v každé pomocné cestě a uvnitř zápisové transakce.
- **Praktický důsledek.** [Balíčky při založení nebo změně účtu](../includes/staff_account_lifecycle.php) v `staffAccountRolePositions()` obsahují `coach` také pro `hlavni`, `admin` a `superadmin`. Mají-li tito lidé skutečně uloženou pozici Trenér, pravidlo pro všechny trenéry jim otevře Obecné včetně publikování a katalog ostatních osnov. Nedá jim správu knihovny, cizí koncepty, výběrové skupiny ani kód. Pouhé přepnutí bez uloženého přiřazení nestačí. Před pilotem ověřit, že okruh těchto účtů odpovídá zamýšleným trenérům. Pokud jde jen o technické výchozí pozice, upravit pravidla zakládání účtů samostatně.
- **Kdo pověřuje šéfredaktora.** Podle dřívějšího zadání nastaví správce systému v samostatné správě pracovních účtů výslovné pověření osobě určené Markem. Správa trenérů v knihovně zůstává výhradně šéfredaktorovi. Navrhuji zakázat přidělení sobě samému, evidovat změny a zabránit odebrání posledního aktivního šéfredaktora bez nástupce. Před prvním spuštěním jmenovitě nastavit Marka samostatným řízeným krokem. Žádné automatické povýšení podle jména nebo e-mailu.
- **Zbývající hranice důvěry.** Správce s právem jmenovat jiného člověka nebo změnit přihlašovací údaje nadále drží citlivou pravomoc. V [řízení přístupů](../includes/staff_access_management.php) a [životním cyklu účtů](../includes/staff_account_lifecycle.php) zohlednit pověření šéfredaktora při ochraně jeho účtu před běžně delegovanou správou. Zákaz přepnutí řeší pracovní rozhraní. Úplná nezávislost na správci účtů by vyžadovala jiné pověřování a obnovu přístupu.

### Co ukazuje fungování oddílu

| Pozorování ve zdrojích | Důsledek pro návrh |
| --- | --- |
| [Mapa oddílu](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) rozlišuje sportovní kroužky, Točnou, Kunratice i pohybové kurzy nejmenších stejným typem `circle`. KDC a Bikros jsou samostatné skupiny typu `other`. | Samotný typ by zahrnul i necílové skupiny a vynechal jiné. KDC ani Bikros automaticky nezařazovat do závodních týmů. Specialista může mít více ručně přidělených skupin. |
| Rexonix v téže mapě obsahuje společnou soupisku Ž/K/J a soupisky podle disciplín. [Nastavení Závodního týmu](../includes/membership_setup.php) rozlišuje MTB, silnici a dráhu. | Z označení I/III, disciplíny, tarifu či věku jednoho dítěte nelze spolehlivě vybrat mladší nebo starší tým. Rozhodnutí náleží šéfredaktorovi. |
| [Moje skupiny a soupisky](COACH_GROUP_ROSTERS_2026-11-10.md) a [služba čtení](../includes/coach_roster_read.php) používají přímá, časově platná svěření. [Zastupování](../includes/coach_training_access.php) a [více trenérů termínu](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#training-plan-coaches-01) umožňují práci u tréninku i jinak. | Záskok, historie docházky, vedení jedné lekce ani přiřazení k rodičovské skupině nezmění přístup do knihovny. Členství v knihovně nikdy neudělí práva k osobním údajům sportovců. |
| Přidělení trenérům nemusí pokrývat všechny, viz [historický souhrn](verification/trainer-pilot-20261101/trainer-readiness.json). | Aktuální obsazení nebylo ověřeno. Obecné musí fungovat i trenérovi bez svěřené soupisky. Při pilotu zkontrolovat jen zařazení účtů, bez načítání údajů o dětech. |

**Rozhodnutí vlastníka.** Automaticky se odvozuje pouze Obecné. Všechna ostatní přiřazení a odebrání provádí šéfredaktor ručně. Bez propojení na soupisky nebo automatického rozšiřování podle vedených lekcí.

### High Level Performance a Pohledem trenéra

**Odloženo.** High Level Performance zůstává mezi čtyřmi ručně přidělovanými skupinami. Pilot nevyžaduje její naplnění. Kód pro blog a veškeré zvláštní funkce této skupiny jsou mimo první verzi. Blog zůstane oddělený, bez přenosu a duplikování textů.

**Budoucí možnost bez integrace.** Pouze platný jmenovitý člen High Level Performance by měl samostatnou položku „Pohledem trenéra“ s ručně aktualizovaným kódem a odkazem na blog. Členství přiděluje výhradně šéfredaktor. Samotné plné čtení z titulu šéfredaktora nezakládá nárok na zobrazení kódu. Způsob zadání kódu vlastníkem řešit zvlášť. Žádný skutečný kód do článků, osnov, historie verzí, adresy odkazu, oznámení, záznamů událostí či Gitu.

**Provozní omezení.** Odebrání skupiny v KIS zabrání dalšímu zobrazení kódu, neodvolá již opsaný kód na odděleném blogu. Pokud bude jeden společný kód, vlastník jej při potřebě odebrat přístup změní nejdřív na blogu a poté v KIS. Pro snazší individuální odvolání lze později zvážit jednotlivé kódy, jen pokud je blog již podporuje. Podpora ani účinek změny na přihlášené relace blogu nebyly ověřeny. V první verzi neukládat ani nezobrazovat žádný kód, dokud nebude zvlášť dohodnutý postup.

### Práce s konceptem a vydáním

- **Koncept** má jednoho autora. Autor a šéfredaktor vidí jeho název, obsah, osnovu, obrázky, přílohy, náhledy a rozpracované změny. Nikomu jinému se neukáže ani existence konceptu, včetně účtů ze stejné skupiny a správce systému bez dalšího pověření. Volba skupiny určuje budoucí publikum a nijak nerozšíří přístup ke konceptu.
- **Vydat** umožní každému trenérovi vydat vlastní práci do Obecných nebo do jedné své přiřazené skupiny bez dalšího schvalování. Katalog zpřístupní označení, název a osnovu všem trenérům. Společné cílení na několik vybraných skupin nastaví šéfredaktor.
- **Po vydání** se úprava otevře jako nový koncept nad poslední vydanou verzí. Čtenáři do potvrzení vidí původní text, obrázky, soubory, osnovu i původní publikum. U článku určeného několika vybraným skupinám doporučuji svěřit nové vydání šéfredaktorovi. Změnu publika nebo stažení článku z oběhu provést výslovně. Návrat ke starší verzi založí koncept.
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
| Zařazení | Zaškrtne jednu nebo více disciplín a věkových kategorií, případně všechny. Volitelně vybere formu. Označení při vydání určuje oprávnění vydávajícího a nelze je ručně přepsat. Štítky napíše, potvrdí klávesou Enter, vybere z nabídky nebo odebere. Vše vyřídí v editoru. |
| Obrázky a přílohy | Nahraje fotografii, vloží ji do místa kurzoru, doplní popisek a alternativní text. Dokumentům přidá čitelný název, upraví pořadí nebo je odebere. Zobrazí se povolené formáty a limity. |
| Odkazy | Označí slova v textu, vyhledá vydaný článek podle názvu nebo vloží externí adresu. Může seřadit ruční doporučení. Automaticky podobné články se zobrazí samostatně. |
| Publikum po vydání | Vždy nabídnout Obecné a jen přidělené skupiny. Bez automatického výběru Obecných. Šéfredaktor může cílit i na více vybraných skupin. Před vydáním ukázat přesně, kdo může číst celý text a kdo jen osnovu. |

Na počítači je vlevo široká plocha pro psaní a vpravo užší sloupec se zařazením, osnovou a publikem. Na telefonu se vše poskládá pod sebe, nástroje se zalomí a uložení zůstane dostupné i s otevřenou klávesnicí. Všechny úkony musejí fungovat bez přetahování myší.

### Uložení, náhled a vydání

1. **Uložit koncept** funguje i pro neúplný článek bez kategorií. Při prvním uložení stačí název nebo část textu. Před prvním nahráním souboru editor zajistí vlastní ID konceptu. Další uložení aktualizuje stejný koncept. Po návratu přes Moje články lze pokračovat se všemi poli a přílohami.
2. Stav „Uloženo“ se objeví až po potvrzení serveru. Při chybě zůstanou rozepsané údaje ve formuláři a nabídne se opakování. Před opuštěním neuložené práce varovat. Dvě otevřené karty si nesmějí přepsat změny. Průběžné automatické ukládání lze přidat později.
3. **Náhled** přepíná úplné znění a „Pouze osnova“. Náhled se řídí pravidly konceptu, i když simuluje jinou skupinu. Členové této skupiny ho nemohou otevřít před vydáním.
4. **Vydat** ověří název, text, osnovu, disciplínu, věk a povolené publikum. Shrnutí, štítky a přílohy mohou chybět. Nedostatky označit přímo u polí. Pro Obecné uvést „Celý článek včetně příloh uvidí všichni trenéři“. Jinak ukázat vybrané skupiny a informaci, že ostatní uvidí jen označení, název a osnovu. Po výslovném potvrzení se zpřístupní jediná konzistentní verze včetně souborů. Bez rozesílky a zápisu na nástěnku.

## Volitelné pozdější vložení z vlákna pouze pro Marka

Webová redakce je samostatně použitelná a její přejímka nevyžaduje napojení chatu. [Dokumentace Rikyho](https://github.com/mmmixamarek-source/riki-nanoclaw/blob/HEAD/docs/riki-roadmap/article-draft-intake.md) dokládá oddělení přípravy textu a vydání. Přesná implementace Rikyho vizuálního editoru a doporučování na blogu Pohledem trenéra zde ověřena nebyla.

- Jen Marek může později ve svém propojeném vlákně výslovně požádat o založení nového konceptu. Toto zvláštní právo nedostane jiný šéfredaktor, správce ani trenér. Oprávnění musí být vázané na konkrétní ověřené propojení a účet vlastníka. Zadané jméno nebo ID v textu požadavku nestačí.
- Navrhovaná samostatná akce `create_library_draft` přenese vybraný text a případné návrhy názvu, shrnutí a zařazení. Žádný celý rozhovor, hlas, soukromé poznámky, soubory, přidělování publika, čtení knihovny, přepis starší práce nebo vydání. Případný formát přenosu převede KIS na stejný obsah, jaký používá vizuální editor.
- Vrátí ID a přihlášením chráněný odkaz přímo do běžného editoru. Marek článek doplní, zkontroluje a vydá v prohlížeči. Výsledný koncept má stejné pravidlo čtení jako ostatní, tedy autor a šéfredaktor. Výlučnost Marka se vztahuje na založení z vlákna.
- Ověřit proveditelnost až v této etapě. Vlastní odvolatelné propojení, kontrola účtu při každém požadavku, omezení velikosti a četnosti, bez hesel v chatu. Opakování téhož požadavku se stejným ID a obsahem vrátí stejný koncept. Změněný obsah pod stejným ID odmítnout. Bez potvrzení KIS nehlásit úspěch. Nepoužívat přístup k Rikymu ani [tréninkovému botu](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md).

## Článek trenéra a Klubová metodika

Každé vydání má právě jedno pevné označení. Viditelné textové označení patří už před název ve výpisu, do detailu, výsledků hledání, odkazů na související články i do přehledu šéfredaktora. Filtr **Vše · Článek trenéra · Klubová metodika** se kombinuje s hledáním, disciplínou a věkem. Doporučuji zobrazit označení i u zamčeného řádku, aby filtr fungoval nad celým katalogem. Je to jediný nový údaj navíc k názvu, osnově a zámku.

| Událost | Označení viditelné čtenářům | Dopad |
| --- | --- | --- |
| Trenér vydá vlastní text | Článek trenéra | Platí i pro Obecné. |
| Šéfredaktor vydá článek | Klubová metodika | Rozhoduje platné pověření při vydání. Vydání v konkrétní skupině zůstane omezené. |
| Šéfredaktor zvolí „Povýšit na klubovou metodiku“ | Klubová metodika | Zachovat autora, text, soubory, publikum, odkazy i statistiky. Nevytvářet druhý článek. |
| Autor připravuje změny už povýšeného textu | Dosavadní označení do vydání nové verze | Soukromá úprava nemění katalog. |

**Doporučené řešení dalších úprav.** Povýšení se vztahuje na konkrétní vydanou verzi. Vydá-li novou verzi běžný trenér, nese označení Článek trenéra. Před potvrzením upozornit na změnu. Šéfredaktor může novou verzi znovu povýšit. Předchozí metodika zůstane v historii. Změna role po vydání sama nezmění označení starších vydání. Pouhé otevření konceptu šéfredaktorem nic nepovyšuje.

V editoru zobrazit budoucí označení jen pro informaci. Vydání ani povýšení nesmí přijmout libovolný typ z formuláře. Server ověří oprávnění a ID očekávané vydané verze. Při souběžné změně vyžádá novou kontrolu. Uloží původního autora, vydávajícího a při povýšení kdo, kdy a kterou verzi povýšil. Povýšení oddělit od změny publika. Šéfredaktor může takto uznat přínos trenéra bez přepsání jeho jména.

**Příklad.** Trenér vloží „Semafor na kolech“ do Obecných. Zvolí Cyklokroužek a MTB, věk přípravka, štítky hra a reakce. V katalogu přibude Článek trenéra. Po povýšení se stejná adresa objeví ve filtru Klubová metodika. Žádné nové soubory, žádná změna přístupů. Stejná hra vydaná jen pro Kroužek zůstane ostatním i po povýšení dostupná pouze jako označená osnova.

## Jak obsah třídit a hledat

| Osa | Návrh pro první verzi |
| --- | --- |
| Označení | Povinné právě jedno z dvojice Článek trenéra a Klubová metodika. Automaticky při vydání, samostatný filtr. |
| Disciplína | MTB, silnice, dráha, cyklokros, všeobecná pohybová příprava, atletika a cyklokroužek. Jedna nebo více ze sedmi možností, případně souhrnná volba „Všechny disciplíny“. Cyklokroužek zahrnuje hry pro děti. |
| Věková kategorie | Pracovní seznam předpřípravka, přípravka, mladší žáci, starší žáci, kadeti, junioři, dospělí. Více hodnot nebo „Všechny věkové kategorie“. Klubu zbývá potvrdit názvy. Neodvozovat z letošních ročníků narození. |
| Forma | Volitelně např. cvičení, hra, lekce, organizační pokyn, pomůcka nebo rozcestník. Forma může pomoci při hledání a je nezávislá na označení. |
| Štítky | Volitelné konkrétní pojmy napříč disciplínami, např. rovnováha, zatáčení, dvojice, déšť. Autor je zadá v prohlížeči s našeptávačem existujících pojmů. Později lze doplnit návrhy ke schválení. |

Hodnota „Všechny“ pokrývá i budoucí položky. Neslučuje se s jednotlivými položkami. Neurčeno u konceptu nelze při vydání vyložit jako „Všechny“. V rámci jedné osy stačí shoda s jednou z vybraných hodnot, mezi osami musí platit všechny použité filtry. Například MTB + mladší žáci najde článek určený pro MTB i silnici a pro dvě kategorie, stejně jako obecnou metodiku pro každý věk. Výsledek se nikdy neopakuje.

Pro desítky až stovky článků začít stránkovaným hledáním. V celém katalogu prohledávat názvy a vydané osnovy. Jen u přístupných textů hledat také ve shrnutí, těle a štítcích. Slovo obsažené pouze v zamčeném odstavci nesmí ovlivnit výsledky, našeptávač, řazení ani počty. Ověřit češtinu s diakritikou i bez ní. Soubory neindexovat.

Filtr označení platí pro celý katalog. Navrhuji vztáhnout ostatní filtry (věk, disciplína, forma, štítky) na plně dostupné články, aby neprozrazovaly další údaje o zamčeném obsahu. Při jejich použití označit výpis „Dostupné v plném znění“ a nabídnout návrat na „Celý katalog“.

### Odkazy a podobné články

- Editor vybere článek podle názvu. V textu se uloží stabilní ID, aktuální název a adresu doplní KIS při zobrazení. Další ručně seřazené odkazy tvoří blok „Autor doporučuje“. Přejmenování cíle odkaz nezruší.
- Odkaz na vydaný článek s jiným publikem zůstane funkční. Zobrazí označení a název se zámkem a otevře pouze osnovu. Nepřístupný cíl nikdy nepřidá úryvek ani obrázek. Koncept či archivovaný cíl z odkazů odstranit včetně názvu. Při vydávání rozcestníku upozornit na kapitoly dostupné některým skupinám jen jako osnova.
- Automatiku počítat jen mezi aktuálními vydáními dostupnými danému čtenáři v plném znění. Vynechat sebe, ruční cíle a duplicity. Zkusit 3 body za společný štítek (nejvýše dva), 2 za překryv konkrétních disciplín a 1 za překryv konkrétního věku. „Všechny“ body nepřidává. Zobrazit nejvýše tři výsledky od 3 bodů, při shodě rozhodne novější vydání a stabilní ID. Bez dobré shody blok skrýt.
- Příklad pro stejný věk a společný štítek „zatáčení“ dává 4 body i napříč disciplínami. Pouze společný věk dává 1 bod a nestačí. Po pilotu nechat trenéry posoudit několik skutečných dvojic. Samostatnou službu AI ani vektorové vyhledávání zatím nepotřebujeme.

## Přílohy a fotografie

- PDF, fotografie a nákresy dát už do první etapy. Do textu vložit vlastní obrázek ze souborů konceptu, přidat popisek a alternativní text. Umět změnit pořadí a odebrat obrázek z textu. Před vydáním ověřit existenci každého odkazu, úmyslné zařazení každého souboru a oprávnění k použití fotografií. Pro pilot použít schémata bez identifikovatelných dětí.
- Pro Word a Excel doporučuji nejprve DOCX a XLSX jako přílohy ke stažení. **Starší DOC a XLS zůstávají v požadavku**. Pro nejjednodušší začátek navrhuji převod před nahráním do moderního formátu nebo PDF. Pokud musí být původní soubory přijímány beze změny, doplnit samostatné rozpoznání a kontrolu těchto formátů před zpřístupněním. Bez rozhodnutí o tomto bodu nelze podporu DOC označit za splněnou.
- Přebrat jako výchozí limity KIS 10 MiB na soubor, 12 souborů a 30 MiB dohromady na verzi včetně obrázků. Před implementací porovnat s hostingem. Fotografie a náhledy převést přes stávající obrazové funkce. U schémat ověřit čitelnost drobných popisků po převodu.
- Samostatná kategorie privátního úložiště, náhodný klíč, kontrola skutečného typu a limitů na serveru. Office vyžaduje kontrolu vnitřní struktury balíčku, limit po rozbalení a odmítnutí maker, šifrovaných a nepodporovaných balíčků. Ověřit dostupnost kontroly škodlivého obsahu. Obecný seznam typů pro ostatní agendy nerozšiřovat. Bez vykonávání dokumentů a bez odesílání do externího prohlížeče.
- Obrázek, náhled i stažení vždy přes autorizovanou cestu s vazbou na konkrétní verzi a soubor. Soubory vydané verze zpřístupnit pouze při plném čtení, u konceptu jen jeho autorovi a šéfredaktorovi. Dokumenty ke stažení, bezpečný název, soukromá odpověď bez ukládání do sdílené mezipaměti. Při chybě zápisu uklidit nově uložený soubor. Při změně verze zachovat soubory používané historií.

## Statistiky využití pro šéfredaktora

**Důležitý požadavek k přípravě.** Šéfredaktor potřebuje zjistit, zda se knihovna používá, kdo otevřel který článek a k čemu se trenéři vracejí. Požadavek na odhad času je zatím volitelný. Komentáře, hodnocení, potvrzení přečtení, stavy „přečteno/nepřečteno“ a upomínky do knihovny nepatří. Z otevření ani ze zobrazené doby nelze vyvodit, že uživatel článek dočetl nebo mu porozuměl.

### Jedna obrazovka se dvěma pohledy

V **Trenérská knihovna → Statistiky** vidí jen výslovně pověřený šéfredaktor za zvolené období přehled „Kolik různých trenérů otevřelo alespoň jeden článek“, „Kolik různých článků otevřeli“ a „Kolik otevření celkem“. Nabídnout posledních 7 a 30 dní a vlastní období v rozsahu uchovaných dat. Počítat unikátní účty za celé období, nesčítat denní počty unikátních účtů.

| Pohled | Otázka | Co zobrazit |
| --- | --- | --- |
| Podle článku | Které materiály se používají? | Název, označení, počet různých trenérů, otevření a poslední otevření. Po rozkliknutí jména, počet návštěv, poslední otevření a případně odhad času. Zobrazit i vydané materiály bez evidovaného otevření. |
| Podle trenéra | Co konkrétní trenér otevřel? | Trenér, počet různých článků, celkem otevření a poslední návštěva článku. Po rozkliknutí názvy a verze s počty a případně časem. |

Filtry období, trenér, článek, označení a disciplína. Pro údaj „otevřelo“ se počítá osoba jednou i při více skupinách a více návštěvách. U titulu vydaného v několika verzích ukázat celkový součet a možnost rozlišit konkrétní verzi. U povýšení bez změny obsahu zůstane historie zachovaná. Ve výpisu filtrovat podle současného označení, v detailu odlišit otevření před povýšením od pozdějších. Žádný žebříček, kontrolní seznam osob, které něco údajně nedočetly, ani posuzování kvality práce trenéra.

### Jak počítat otevření a čas

1. **Otevření** zaznamenat po skutečném zobrazení autorizovaného plného vydaného článku v popředí. Vyřadit výpis, zamčenou osnovu, přednačtení, náhledy, koncepty, úpravy, stažení souboru a přístupy autora k vlastnímu článku. Běžné čtení cizího vydaného článku šéfredaktorem počítat stejně jako u trenéra. Chyba měření nikdy nezablokuje čtení.
2. **Opakování** počítat jako jednu návštěvu stejného trenéra a verze až do 30 minut bez aktivity. Obnovení stránky, dvě karty či opakování požadavku nesmějí navyšovat počty. Nová návštěva po tomto intervalu je další otevření téhož člověka. Délka intervalu je návrh pro pilot. Přechod přes půlnoc návštěvu nerozdělí, otevření patří do dne začátku v časovém pásmu Europe/Prague. Aktivní čas rozdělit podle skutečného dne zobrazení.
3. **Odhad aktivního času** zapnout nezávisle až po ověření potřeby. Přičítat jen dobu zobrazení plného textu ve viditelné aktivní kartě. Při přepnutí, minimalizaci, zamknutí telefonu a odchodu měření zastavit. Viditelnost karty lze ověřovat pomocí [Page Visibility API](https://developer.mozilla.org/en-US/docs/Web/API/Document/visibilityState). Po navržených 120 sekundách bez místní aktivity měření pozastavit, po návratu obnovit bez dopočtu mezery. Dlouhé klidné čtení tak může být podhodnoceno. Viditelná karta také nezaručuje pozornost.
4. **Technické meze** — klient posílá jen krátké časové přírůstky, například po 15 sekundách. Server znovu zkontroluje pověření ke čtení, přijímá nejvýše uplynulý interval, překryvy karet a zařízení téhož účtu započítá jen jednou. Nedopočítávat interval mezi posledním signálem a koncem přihlášení. Bez měření času zobrazit „Neměřeno“. Při výpadku měření označit neúplné období. Žádný čas z PDF, Wordu, Excelu ani externího blogu.

**Ilustrace se smyšlenými údaji.** Trenér A otevře článek, dvakrát obnoví stránku a vrátí se za hodinu. Trenér B otevře jen zamčenou osnovu. Trenér C otevře celé vydání jednou. Výsledek daného článku je 2 různí trenéři a 3 otevření. Dvě viditelné minuty, deset minut na pozadí a další minuta v popředí znamenají nejvýše 3 minuty odhadovaného času.

### Rozsah dat a podmínky pilotu

- [Nástěnka](../includes/announcement_board.php) pomocí `announcementBoardMarkRead()` ukládá první otevření příjemce do `first_read_at`. Toto pole ani označování zpráv v [KIS-NASTENKA-01](KIS_NASTENKA_2026-12-15.md) pro knihovnu nepřebírat. Statistiky vyžadují samostatný souhrn požadavků na vydaný text.
- Navrhuji denní souhrn podle pracovního účtu, článku, verze a označení při návštěvě. Uchovat počet otevření, poslední otevření a volitelně sekundy. Krátkodobý stav pro sloučení návštěv a překryvů oddělit od výsledných souhrnů. Bez ukládání pohybů myši, kláves, textů, přesné polohy na stránce, IP či otisků zařízení do statistik. Bez externí analytické služby, jmenovitých exportů nebo rozesílání.
- Přístup k přehledům, detailům a všem datovým požadavkům ověřovat na serveru podle aktuálního jmenovitého pověření šéfredaktora. Autor, trenér, vedoucí sportu, správce systému ani superadministrátor bez pověření statistiku nedostanou. Odebrání role se projeví při následujícím dotazu. Nezapisovat jmenné výsledky do obecných auditních logů ani do dokumentace.
- **Před skutečným sběrem** klub vymezí účel, nezbytnost jmen a měření času oproti souhrnům, právní základ, přístup, dobu uchování a informování trenérů. Zohlednit konkrétní vztah trenérů ke klubu. U zaměstnanců posoudit rovněž použitelnost pravidel kontroly zaměstnanců. Viz [GDPR, zejména čl. 5, 6 a 13](https://eur-lex.europa.eu/legal-content/CS/TXT/?uri=CELEX%3A32016R0679) a [zákoník práce, § 316](https://ppropo.mpsv.cz/zakon_262_2006). Tato koncepce neurčuje právní titul ani nepovoluje provozní sběr.
- Pro pilot navrhuji nejvýše 90 dní jmenovitých údajů s automatickým výmazem, pokud klub takovou dobu odůvodní. Jde o pracovní variantu. Delší přehled případně jen po skutečné anonymizaci, u malého počtu osob raději smazat. Rozlišit období bez sběru od období s nulou otevření. Zapnutí a vypnutí jmenovité evidence a měření času ověřovat zvlášť. Do rozhodnutí obě funkce vypnuté.
- **Informace před prvním měřením**, podle skutečně zapnutého rozsahu doplněná odkazem na podrobnosti o zpracování. „Pro vyhodnocení využití knihovny evidujeme, které články otevřete a kdy. Jmenovitý přehled je v knihovně dostupný pouze šéfredaktorovi.“ Při měření času navíc „U otevřeného článku také odhadujeme dobu aktivního zobrazení.“

## Technický návrh pro KIS

| Ověřená výchozí část v main | Doporučené využití |
| --- | --- |
| [Pracovní kontexty](../includes/staff_workspaces.php), [správa pracovních pozic](../sprava_pracovnich_pozic.php), [přehled přístupů](ACCESS_OVERVIEW_2026-11-07.md), [správce systému](KIS_SPRAVCE_SYSTEMU_2026-12-10.md) | Zaregistrovat stránky v `staffRouteOwners()`, nabídku podmínit právem ke knihovně. Správa trenérů uvnitř knihovny patří šéfredaktorovi. Vlastníkem tras knihovny je pracovní pozice Trenér, právo šéfredaktora se ověří zvlášť. Bez změny původních rolí. |
| [Svěření trenérům](../includes/coach_scope.php) a [více subjektů](KIS_MULTI_SUBJECT_2026-12-15.md) | Svěření řeší skutečné osoby a skupiny sportovců. Knihovna má vlastní členství pracovních účtů bez dopadu na přístup k osobám či financím. |
| [Nástěnka](KIS_NASTENKA_2026-12-15.md), [logika vydání](../includes/announcement_board.php) | Využít postup koncept, náhled, kontrola revize a audit. Zprávy používají jiné příjemce, termíny a distribuci. Nezapisovat do `oznameni`, nevytvářet kopie na každého čtenáře, nepouštět odesílání. |
| [Přílohy nástěnky](../includes/announcement_board_attachments.php), [privátní úložiště](../includes/private_storage.php), [obrázky](../includes/secure_upload.php) | Nástěnka přijímá PDF, JPG, PNG a WebP, obrázky převádí na JPEG. Běžné úložiště podporuje PDF, JPEG a PNG. Dočasný import UCI XLSX má vlastní cestu. Pro trvalé Office přílohy vytvořit oddělené ukládání a čtení. |

**Jednoduchá architektura.** Modul v existujícím PHP/PDO, MariaDB a Bootstrapu. Seznam, detail, jeden redakční formulář s náhledem a historií, chráněné soubory a správa přístupu. Žádný další web, druhé přihlašování, publikační server ani synchronizace s veřejným blogem.

Jedna společná služba rozhodne mezi žádným přístupem, osnovou a plným čtením. Pro katalog bez plného oprávnění načte z vydané verze jen stabilní identifikátor odkazu, označení, název a textovou osnovu. Tělo, popis, autor, štítky, názvy příloh, fotografie, data pro tisk ani skryté úryvky se do klienta vůbec neodešlou. Přístup ke konceptům a jejich souborům vyhodnocovat samostatně podle autora pracovní kopie nebo výslovné role šéfredaktora. Stejná pravidla použít pro výsledky před stránkováním a ve všech pomocných voláních.

**Editor a uložení textu.** V [oznámeních](../oznameni.php) i [správě nástěnky](../announcement_board_admin.php) se již načítá TinyMCE s nástroji pro formátování, seznamy a odkazy. Pro knihovnu doporučuji nejdřív prověřit rozšíření tohoto řešení. Před nasazením zvlášť ověřit vhodnost verze, způsob distribuce, české ovládání a možnost provozu bez závislosti na dostupnosti externího skriptu. Při chybě načtení editoru zabránit přepsání existujícího článku prázdným formulářem.

Ukládat na serveru vyčištěné HTML s omezeným výběrem značek a atributů. Z něj odvozovat text pro hledání a osnovu. Ověřit vložení z Wordu, opakované otevření bez ztráty formátu i soulad s náhledem. Stávající filtr nástěnky nezachová nadpisy a obrázky. Pro knihovnu doplnit vlastní pravidla bez změny filtru nástěnky. Obrázky a interní odkazy svázat s ověřenými ID, externí odkazy omezit na povolené protokoly. Žádné načítání cizích obrázků nebo ukládání příloh jako vložených dat v HTML.

### Co ukládat

| Oblast | Minimální návrh vazeb |
| --- | --- |
| Přístupy | Obecné se odvozuje z aktivní pozice trenéra bez samostatného zápisu. U čtyř dalších skupin evidovat účet, skupinu, platnost, kdo přidělil a kdy odebral. Pověření šéfredaktora odděleně mimo registr pracovních pozic. |
| Článek | Stabilní ID, původní autor, zdrojové publikum, odkaz na právě vydanou verzi, archivace. Pracovní kopie podle autora úpravy a výchozí vydané revize. Původní autorství samo neotevře cizí pracovní kopii. |
| Verze | Článek, číslo revize, výchozí revize, vlastník pracovní kopie, stav, název, odvozená osnova, shrnutí, text, čistý text pro hledání, režim Obecné nebo vybrané skupiny, příznaky „všechny“, editor a čas, vydavatel a čas. Vazby na vybrané skupiny patří verzi. Vydané verze jsou neměnné. Při konfliktu dvou úprav odmítnout přepis, zachovat rozepsanou práci a nabídnout načtení aktuální revize. |
| Členění | Jedna sada pojmů s druhem osy a stabilním kódem, vazba více pojmů na jednu verzi. Přejmenování pojmu neztratí přiřazení. |
| Označení vydání | Výchozí hodnota podle skutečného vydavatele a samostatná auditovaná událost povýšení pro konkrétní vydanou verzi. Výsledné označení používat i při filtrování před stránkováním. |
| Statistiky | Oddělené denní souhrny a krátkodobá evidence aktivní návštěvy. Zapnout jen po samostatném rozhodnutí o účelu, rozsahu a uchování. |
| Soubory a odkazy | Metadata privátního souboru a vazba na verzi s popiskem a pořadím. Ruční odkaz z verze na stabilní ID cílového článku. Automatické návrhy počítat při čtení. |
| Historie | Události změn oprávnění, uložení, vydání, změny publika a archivace s aktérem a časem. Pro import jedinečná dvojice ověřeného účtu a ID požadavku, otisk vstupu a výsledek. |

Pracovní verzi lze upravovat s kontrolou čísla změny. Vydání zamkne článek, znovu prověří oprávnění, aktuální členství a očekávanou revizi, ověří cíle, soubory a publikum a v jedné transakci přepne ukazatel a zapíše audit. Formulářové zápisy s CSRF. Oddělená migrace podle [pravidel KIS](../migrations/README.md), kontrola záloh tabulek i privátních souborů a zkušební obnova. Při potížích vypnout přístup k modulu i integraci a zachovat obsah.

### Co ještě doplnit a co zjednodušit

1. **Dvě označení stačí.** Volba Obecné rozhoduje o přístupu. Označení Klubová metodika vypovídá o vydání šéfredaktorem nebo jeho následném rozhodnutí. Jedno z druhého neplyne.
2. **Připravit předání při změně trenéra.** U vydání zachovat autora a datum poslední věcné změny. Umožnit šéfredaktorovi převzít údržbu vydaného materiálu nebo jej archivovat. Před začátkem období stačí projít přístupy a rozcestníky, zejména odkazy, na které nová skupina nedosáhne. Nepřidávat povinné termíny a upomínky ke každému cvičení.
3. **Oddělit disciplínu a publikum.** Cyklokroužek znamená obsah, například hry pro děti. Kroužek je skupina trenérů s přístupem k plnému textu. Stejnou hru lze vydat i v Obecných. Atletika ani jiná disciplína nezakládá novou skupinu přístupů.
4. **Začít jedním přehledem.** Jedno místo pro články, jeden editor, jeden seznam přístupů. V úvodu ukázat společný rozcestník „Začínám trénovat v oddíle“ v Obecných, vedle něj konkrétní lekce. Pro první pilot stačí ruční odkazy a štítky. Automatické návrhy článků mají větší hodnotu až při dostatku textů. Odložit samostatné skupiny podle disciplín, dědění, matici jednotlivých oprávnění pro každý článek, automatickou synchronizaci soupisek a služby pro blog.

## Doporučené pořadí a hranice

| Etapa po schválení | Co odevzdat | Jak poznáme výsledek |
| --- | --- | --- |
| 1. Samostatná webová knihovna | Obecné, čtyři skupiny, jmenovitý šéfredaktor, povýšení článku, filtr označení, sedm disciplín, správa trenérů, publikum, plný WYSIWYG editor, všechny údaje a štítky, koncepty, katalog, osnova, oba náhledy, vydání, úprava, archiv, hledání a filtry. PDF, fotografie, ruční odkazy a ukázkový rozcestník. | S vypnutým napojením chatu trenér založí článek, uloží, znovu otevře a vydá v Obecných i ve své skupině. Koncept předtím vidí pouze autor a šéfredaktor. U omezeného vydání vidí ostatní skupiny označení, název a osnovu. |
| 1b. Statistiky pro šéfredaktora | Připravit s první verzí na syntetických datech. Přehledy podle článku a trenéra, přípustnost jmenovitého měření řešit zvlášť. Odhad času volitelně. | Ověřit počty a soukromí i při vypnutém sběru. Před případným spuštěním vyhodnotit nezbytnost, právní základ a informování trenérů. |
| 2. Doplnění webové verze | Podobné články, Word a Excel podle potvrzených formátů, vše obsluhované ve stejném editoru. | Dokumenty a doporučení respektují stejná práva jako článek. |
| 3. Malý pilot | Po samostatném souhlasu dvě skupiny, dva trenéři a šéfredaktor, přibližně 8 až 12 krátkých textů, jeden rozcestník a dvě cvičení použitelná napříč disciplínami. | Trenér bez nápovědy do minuty najde použitelné cvičení, otevře plánek a navazující článek. Zapsat potíže s editorem a hledáním. |
| 4. Volitelné napojení vlastníka | Odděleně ověřit a případně doplnit osobní vstup z vlákna. | Jen Marek založí koncept tímto způsobem. Otevře ho v témže editoru. Opakování přenosu nevytvoří duplicitu. Chat nic nevydá. |

**Mimo rozsah podle vlastníka** jsou komentáře, hodnocení a sledování stavu přečtení.

**Odložit** veřejné publikování, import blogu, povinné školení, automatické e-maily, kalendář vydávání, složitý strom kapitol, vlastní videoarchiv, chatbot nad knihovnou, vyhledávání v přílohách a živou souběžnou editaci. Propojení s plánovačem později jen jako interní odkaz dostupný oprávněnému trenérovi. Do pokynů pro sportovce se obsah sám nepřenese.

### Budoucí přejímka

- **Nový i stávající trenér** — bez další skupiny čte Obecné, vydá do Obecných a jinde otevře pouze osnovu. Nemůže vydat do nepřidělené skupiny. Ověřit i pokus přepsat publikum v požadavku, odebrání pozice, deaktivaci a opětovné zařazení.
- **Správa** — superadministrátor bez skutečné pozice trenéra nezíská knihovnu přepnutím na Trenéra. Se skutečnou pozicí má Obecné. Bez pověření se šéfredaktor nenabídne, přímé přepnutí, adresa správy, požadavek na změnu i čtení cizího konceptu selžou. Po jmenovitém pověření ověřit správu a odebrání v již otevřené relaci.
- **Průnik skupin** — otestovat 16 kombinací členství proti 16 možným publikům článku. Jen High Level Performance neotevře Kroužek ani závodní tým, samotná role šéfredaktora neotevře případný kód. Přiřazení na trénink, záskok a nové svěření nemění přístup. Odebrání poslední skupiny ponechá Obecné. Blog není volán.
- **Hranice katalogu** — cizí skupina uvidí označení, vydaný název a osnovu včetně nových nadpisů až po vydání. Ve zdroji stránky, odpovědi aplikace, hledání, souvisejících článcích ani přímým stažením nezíská žádné další údaje. Otestovat unikátní výraz v těle, v titulku, v neveřejném konceptu a v názvu souboru. Po zúžení publika v otevřené relaci zbude při dalším načtení označená osnova, po archivaci zmizí i ta.
- **Koncepty** — trenér A vytvoří návrh s obrázkem a souborem. A a šéfredaktor jej otevřou. Jiný trenér ve stejné i jiné skupině, správce bez pověření a anonym nezjistí ani titulek, štítky či počet. Ověřit přímá ID náhledu a souboru i odebrání role šéfredaktora v otevřené relaci.
- **Webový editor** — s vypnutou integrací od prázdného formuláře na počítači i telefonu vyplnit název, shrnutí, formátovaný text, dva nadpisy, více disciplín a věkových kategorií, štítky, obrázek v textu, přílohu a oba druhy odkazů. Uložit i neúplný koncept, zavřít a znovu otevřít, změnit nadpis a ověřit osnovu. Zkontrolovat odstranění štítku, výpadek při uložení a konflikt dvou karet. Oba náhledy musejí odpovídat výsledku po vydání.
- **Vydání** — ověřit přímé vydání do vlastní skupiny a odmítnutí cizí skupiny. Rozpracovanou změnu původního článku uvidí jen její autor a šéfredaktor, ostatní do vydání dál uvidí původní verzi podle oprávnění. Archivace skryje vše, obnova vyžaduje vydání.
- **Členění** — vícenásobné hodnoty, všechny, průnik filtrů, české hledání, návrat k výběru, přejmenování cíle, shodné výsledky bez duplicit. Rozcestník s omezenou lekcí a čtenář v obou skupinách.
- **Označení** — trenér i šéfredaktor vydají do Obecných a do omezené skupiny. Ověřit obě označení, filtr včetně osnov a povýšení bez duplicity, zásahu do autorství a rozšíření práv. Odmítnout povýšení bez oprávnění a povýšení zastaralé verze. Ověřit další vydání po povýšení. U hry pro děti ověřit kombinaci Cyklokroužek + MTB a dostupnost nezávislou na disciplíně.
- **Statistiky** — otestovat na syntetických účtech nulu otevření, dva uživatele a tři návštěvy jednoho textu, přechod přes půlnoc, souběh karet, pozadí, čas bez aktivity, chybějící údaje a opakovaný přenos. Při vypnutém měření musí být sběr nulový. Ověřit výmaz, zprávu pro trenéry, odebrání role a odmítnutí přímých dotazů i od správce a autora. Záznamy nesmějí ovlivnit stav nástěnky.
- **Obsah** — neplatný formát, nadlimitní soubor, aktivní obsah, chybná vazba obrázku a selhání ukládání. U každého povoleného formátu ověřit stažení, historii a obnovu ze zálohy.
- **Volitelný import** — teprve při samostatném napojení ověřit povolený účet Marka, odmítnutí jiného šéfredaktora, trenéra i správce, odvolané propojení, dvojí pokyn po výpadku, jiné tělo se stejným ID a pokus předepsat autora, publikum či vydání. Přenést jen syntetický text.
- **Technika a lidé** — PHPUnit, MariaDB, registr tras, `php tests/Support/AnonymousSweep.php`, izolované HTTP a prohlížeč pro mobil i desktop. Zvlášť doložit přihlášenou a lidskou přejímku na telefonu. Vydání aplikace, aktivace, pilot a první ostrý článek jsou samostatné kroky.

## Výsledek plánování a další rozhodnutí

Před zahájením vývoje zkontrolovat rozsah skutečně uložené pozice Trenér i u správců a dohodnout první jmenovité pověření šéfredaktora. K potvrzení zbývá postup u následného vydání už povýšeného textu, názvy věkových kategorií, podpora DOC/XLS a rozsah jmenovité statistiky včetně doby uchování a volitelného měření času. Osobní vstup z vlákna a případné kódy pro blog jsou oddělené od provozu knihovny. Žádný bod zde sám nezahajuje realizaci.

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

### Revize skupin a přepínání 18. 12. 2026

- PASS — čtecí průchod rolí, přepínače, přímých svěření, záskoků a [mapy oddílu](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) na `63de4870`. Mapa obsahuje 33 soupisek typu `circle`, 6 typu `competitive` a 5 typu `other` včetně 3 testovacích. Jde o stav schválené mapy z 2. 11., nikoli dnešní inventuru účtů.
- PASS — kontrola rozhodovací tabulky z tohoto dokumentu proti požadovaným členstvím, 35/35 buněk. V pomocné kontrole byl opraven chybný číselný zápis kombinace Kroužek + starší. Ověřený model pro běžného aktivního trenéra má 16 kombinací členství × 16 publik (Obecné nebo neprázdný výběr čtyř skupin). Výsledek podle průniku množin a nezávislého porovnání bitových příznaků se shodl ve 256/256 dvojicích, z toho 191 plných zobrazení a 65 osnov. Kontrola logiky návrhu nepředstavuje test aplikace ani provozních oprávnění.
- PASS — místní kontrola dokumentace a rozdílů. Předchozí revize `bc019bd5` měla [kontrolu dokumentace PASS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50368943878/job/155390405076) a [audit závislostí FAIL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50368943908/job/155390406269) se stejným hlášením o Guzzle. Poslední běhy patří k [rozpracovanému PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637).
- NOT RUN — produkční čtení účtů, změny rolí, implementace, přenos nebo uložení kódu pro blog, napojení blogu, aktivace a uživatelská přejímka. Bez sloučení.

### Revize označení a statistik 18. 12. 2026

- PASS — ověřena návaznost na zdroj první návštěvy detailu nástěnky a zachování oddělených přístupů. V dokumentaci ověřeno 7 disciplín, filtr obou označení, 35 buněk oprávnění a teoretických 256 kombinací členství a cílení. Místní kontrola dokumentace a rozdílů PASS.
- PASS — pomocný výpočet nad smyšlenými návštěvami. Po vyloučení osnovy, autora a náhledu a sloučení obnovení vycházejí 2 účty a 3 otevření. Při vypnutém sběru 0 záznamů. Ověřen přechod přes půlnoc a nová návštěva po 30 minutách. Překryv 20 sekund ze dvou karet nezvýšil 180 sekund viditelného času. Jde o kontrolu příkladů návrhu.
- NOT RUN — skutečné měření v prohlížeči, aktivace, jmenovité záznamy, provozní a právní přejímka. Před případným pilotem rozhodnout o přiměřenosti, informování a době uchování. [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) je návrh dokumentace, bez merge a nasazení.

## První funkční verze

**KIS-KNIHOVNA-01 · 18. 12. 2026** · Vlastník Marek, vývoj KIS. [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) na větvi a v pracovním stromu uvedeném v záhlaví. Předchozí záznamy o přípravě popisují stav před zadáním realizace.

- [Vstup do modulu](../coach_library.php) je v pracovní pozici Trenér pod Tréninky. [Pověření](../includes/library/access.php) se ověřuje i při přímém přístupu. Lidé a přístupy umožňují skutečnému správci systému pověřit jiného aktivního trenéra. Samojmenování přes web je zakázané. Šéfredaktor mění členství ve Správě trenérů. Žádné skutečné osobě nebyla přidělena práva.
- [Vizuální editor](../includes/library/editor.php) a [ovládání](../assets/coach-library.js) nabízejí ruční uložení i neúplného konceptu, šablony, automatickou osnovu, návrhy štítků podle slov v textu, odkazy a přílohy. Obrázek se po uložení vkládá do textu tlačítkem. Náhled kontroluje uloženou verzi. Vydání vyžaduje potvrzení publika i příloh. [Změny a historie](../includes/library/articles.php) umožňují rozpracovat jinou verzi bez změny veřejné části katalogu. Zastaralý koncept nelze vydat přes novější změnu. Text lze přenést do nové kopie aktuálního vydání. Šéfredaktor spravuje archiv a může obnovit vydání jako koncept.
- [Obsah, osnova a doporučení](../includes/library/content.php) se odvozují na serveru. Pro první klubový objem se výběr počítá z aktuálních verzí v PHP. Před větším importem změřit paměť a odezvu. [Soubory](../includes/library/media.php) jsou v samostatné privátní složce coach-library a stahují se po ověření konkrétní verze. Staré DOC/XLS přijímáme konzervativně podle typu a struktury OLE, DOCX/XLSX podle balíčku. Podezřelé či nerozpoznané soubory odmítnout a převést do PDF. Validace nenahrazuje antivirovou kontrolu.
- [Statistiky](../includes/library/stats.php) používají denní agregace v Praze, třicetiminutové slučování a oddělený volitelný čas. Vidí je jen šéfredaktor. Čas v otevřeném souboru se nepočítá. Bez samostatného provozního rozhodnutí se žádná analytika nezapíná. Komentáře, hodnocení, potvrzení přečtení, přenos z vlákna a propojení blogu jsou mimo v1.

### Příprava případného pilotu

1. Po schválení vydání standardním postupem aplikovat a ověřit [migraci](../migrations/20261218210000_coach_library.php). Ověřit skutečnou pozici coach, PHP DOM, mbstring, fileinfo, GD a ZIP, privátní adresář APP_PRIVATE_STORAGE_ROOT mimo web a jeho zálohy spolu s databází. Pro plný limit nastavit upload_max_filesize alespoň 10M, post_max_size alespoň 32M a max_file_uploads alespoň 12.
2. V odděleném testovacím prostředí povolit KIS_LIBRARY=1. Jmenování přes Lidé a přístupy. Pouze pokud není žádný aktivní šéfredaktor a nelze jmenovat přes jiného správce, po určení vlastníkem existuje náhradní `php bin/coach-library.php --first-chief ID --confirm` s auditním záznamem. Členství přidělit jednotlivě. Při odebrání pozice nebo deaktivaci přes správu účtu se pověření ruší.
3. Pro jmenovitou evidenci platí podmínky výše. Před zapnutím nastavit denní úlohu `php bin/coach-library.php --purge` i pro období po vypnutí sběru. Automatický úklid ponechá dnešek a 89 předchozích kalendářních dní. KIS_LIBRARY_STATS=1 eviduje otevření, teprve souběžné KIS_LIBRARY_TIME=1 přidá odhad času. Zastavení pilotu vypnutím přepínačů zachová obsah. [Vzor konfigurace](../config.example.php).
4. Potvrdit na skutečném telefonu ovládání editoru a čitelnost schémat. Ověřit ukázkové klubové soubory, obnovu ze zálohy a zvolená oprávnění. Bez provozního souhlasu neměnit účty a nezapínat modul.

### Výsledky implementace

- PASS lokálně — [PHPUnit](../tests/Unit/CoachLibraryTest.php) 5 testů a 54 kontrol. MariaDB 10.4 v samostatné instanci LOCALHOST/NEPLATIT, opakovaná migrace a verify. Chromium přes Chrome při šířce 390 px i desktop. Vytvoření konceptu s H2, dvěma disciplínami, štítky, PDF a PNG převedeným do JPEG. Uložení, vložení obrázku, náhled, vydání pro Kroužek, přímé zamítnutí konceptu a souboru cizímu účtu, zamčená osnova, povýšení a statistika jedné návštěvy. Výhradně smyšlené údaje.
- NOT RUN — produkční migrace, reálné účty, aktivace, nasazení, skutečný sběr statistiky a lidská přejímka. Další krok je revize PR a případné rozhodnutí o pilotu.

- PASS — [první implementační commit](https://github.com/KovoPraha/evidenceTreninku/commit/b79972180f241a91bd0f8cb002eb3ac41878febf) push do draft PR #637. Souborové zkoušky na izolované instanci zahrnuly i nově vytvořené dokumenty Microsoft Word a Excel ve formátech DOC, DOCX, XLS a XLSX. Všechny čtyři šlo v prohlížeči uložit do konceptu, stáhnout a vydat v Obecných. Ruční doporučení k zamčenému článku zachovalo označení a zámek.
- PASS — Šéfredaktor jmenovitě přidal a opět odebral Kroužek. Již přihlášený účet po obnovení získal a následně ztratil plný text. Při časově omezené syntetické zkoušce se zaznamenalo 15 s, obnovení nezvýšilo počet návštěv. Kontrola cizích statistik a chybějícího CSRF vrátila HTTP 403. Mobilní šířka 390 px i desktop 1250 px bez vodorovného přesahu.
- PASS — composer validate --strict, audit --locked, PHPStan 5, Node syntaxe. První kontrola společného rozhraní v CI identifikovala pomocný HTML fragment v sanitizaci jako stránku. Odstraněn nadbytečný obal dokumentu. Následně lokálně 41 testů a 3 118 kontrol včetně SharedUiShell, registru pozic, ochrany anonymních cest a knihovny. Několik dalších úloh na b7997218 nedokončilo checkout kvůli nedostupnosti GitHubu. Aktuální výsledky patří k [poslední revizi PR](https://github.com/KovoPraha/evidenceTreninku/pull/637/checks).

- PASS — anonymní HTTP kontrola v izolovaném stromu. 278 chráněných cest, 38 veřejných a 2 CLI, žádná chyba. CLI výmazu proběhlo na syntetické MariaDB. Veškeré lokální testovací služby byly zastaveny.
- Lokální celá sada přes composer test překročila na Windows limit 300 sekund před souhrnem, v průběhu také zaznamenala neúspěšnou kontrolu. Kompletní výsledek sledovat v Linux CI. Kontrola porovnatelnosti měření nad MariaDB 11.4 na b7997218 správně odmítla rozdíl schématu. Pro knihovnu připočteno přesně pět tabulek a jeden záznam migrace ve třech porovnávačích, bez úpravy měřených výstupů, mezí a pravidel oprávnění.
- Kontrola katalogu v Linux CI na 49563c11 rozpoznala novou migraci mimo očekávaný výčet. Doplněna do [integrační zkoušky](../tests/Integration/AuthSecurityMigrationTest.php) i s výslovným ověřením existence všech pěti tabulek po dvou průchodech migračního nástroje.

### Kontrola poslední revize

- PASS na 9f0b1f38 — společný běh integrace migrací a testů knihovny lokálně 6 testů, 155 kontrol. Linux CI prošlo krokem PHPUnit, kontrolou PHPStan, stylem, kontrolou dokumentace a parity JavaScriptu v prohlížeči. Místní kontrola stylu následně vyžadovala sjednotit konce řádků integračního testu na LF.
- CodeQL označil zpracování adresy a HTML schránky v editoru. Odkazy teď kontrolují protokol nebo pevný formát interního cíle. Fotografii, šablonu a odkaz vkládáme přes DOM. Formátovaný obsah schránky se přijímá přes vestavěný sanitizér s výčtem prvků a bez atributů. Pokud jej prohlížeč nenabízí, vloží se prostý text. Při uložení běží ještě samostatná kontrola obsahu v PHP.
- PASS — zkouška výsledného editoru v Chrome s vložením H2 a zvýraznění ze schránky. Obsluha události, externí obrázek a odkaz s nepovoleným protokolem se do textu nepřenesly. Interní odkaz s HTML v názvu zůstal textovým odkazem, prošel také HTTPS odkaz, fotografie a vložení šablony. Aktuální výsledky celé sady jsou dostupné v [kontrolách PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637/checks).
- 265ce06a — PASS PHPUnit PHP 8.2, PHPStan a styl, dokumentace, Chrome a profily čtení v obou verzích MariaDB. Kontrola pracovního stromu, kontrola stylu 24 PHP souborů PASS. CodeQL ještě označil přímé přiřazení adresy odkazu. V editoru proto oba způsoby vytvoření odkazu používají shodně výběr textu, číselné ID u interního cíle a povolený protokol u externího cíle. PASS v Chrome i s označeným textem, navazující fotografií mimo odkaz a formátovanou schránkou bez nepovolených atributů.

## Produkční pilot 18. 12. 2026

Vlastník Marek výslovně schválil nasazení v1 a jmenování svého přihlášení jediným prvním šéfredaktorem. Nepovolil sběr statistik. Větev codex/kis-knihovna-pilot-20261218 v ep-kb-20261218. Převzetí implementace [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) na 42b036a0, 13/13 kontrol PASS. Po sloučení provést chráněné vydání bez importu. Aktivovat odděleně přes production po kontrole migrace, soukromého úložiště, jednoznačného účtu a aktivní pozice Trenér. Auditovat pouze pověření. Ověřit v novém procesu oba přepínače statistik, přístup a anonymní HTTP odpověď. Bez publikace, zpráv, změn hesel a členství. Pro přerušení pilotu vypnout modul se zachováním obsahu. Lidské ověření je samostatné.

- [PR #637](https://github.com/KovoPraha/evidenceTreninku/pull/637) po 13/13 kontrolách sloučen jako fd74ac25 se shodným stromem. [Nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50392208827) s označením pro produkční UAT bez importu. Záloha databáze ověřena. Výchozí aplikace d13bad8e.
- [Ruční workflow](../.github/workflows/configure-library-production.yml) má společný zámek produkce, ověřenou SSH identitu, kontrolu SHA a privátní zálohu konfigurace. Operace enable se ZAPNOUT-KNIHOVNU vyžaduje dočasný vstup KIS_LIBRARY_PILOT_LOGIN v prostředí production, po ověření jej odstranit. Operace disable s VYPNOUT-KNIHOVNU vypne modul bez zrušení jmenování. [Kontrola pilotu](../.github/scripts/library-pilot.php) ověří hash migrace, pět tabulek, rozšíření, zapisovatelnou složku, vypnuté měření i prázdné návštěvy. Stejná jednoznačná identifikace jako při přihlášení. Bez přepínání účtu či automatického udělení pozice. Pověření probíhá pod zámkem před aktivací. Nový proces čte skutečný stav. Při chybě zápisu konfigurace lze zopakovat bez druhého pověření.
- PASS lokálně — 12 testů, 98 kontrol. Kontrola nepřímých účtů a duplicit, zachování skupin, zákaz druhého pověření, vypnutí statistik i při opakování. Přihlášená uživatelská přejímka zůstává otevřená.

- PASS · [Vydání fd74ac25](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50392208827) po nasazení. Záloha, migrace, kontrola stávajících oprávnění a HTTP prošly. Import přeskočen. Anonymní vstup do knihovny vrací 302 na přihlášení a editorový JavaScript 200. Další krok je chráněná aktivace přes samostatný PR.

### Výsledek pilotu 18. 12. 2026 ve 22.50 SEČ

- PASS · [PR #638](https://github.com/KovoPraha/evidenceTreninku/pull/638) po 12/12 kontrolách sloučen do main jako 1be4bef1. Platí [Vydání fd74ac25](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50392208827) z PR #637. Provozní nástroj běžel z main samostatně, bez dalšího nasazení aplikace.
- PASS · Chráněná [aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50395481609) na správném vydání ověřila migraci i soukromé úložiště. Přihlášení dodané vlastníkem odpovídalo právě jednomu aktivnímu trenérovi. Vzniklo první pověření a soukromá záloha konfigurace. Nový proces potvrdil zapnutí, jediné pověření cílového účtu, vypnutou evidenci otevření i času a prázdnou tabulku návštěv. Úklid dočasných nástrojů dokončen, dočasný vstup z production odstraněn a jeho nepřítomnost ověřena. Žádné články, zprávy ani skupiny se při aktivaci nevytvářely.
- PASS · Po zapnutí vrátily katalog, správa trenérů, statistiky a nový článek bez přihlášení HTTP 302 na přihlášení. Obsah obou souborů CSS a JS knihovny na serveru se přesně shodoval s vydaným commitem.
- Poznámka k ověření · Projektový PHPStan a styl v CI prošly. Samostatná lokální analýza jediného pomocného skriptu nerozpoznala funkci z připojeného souboru a označila nepoužitý návrat token_get_all. Volání s TOKEN_PARSE slouží k vyvolání výjimky při chybě syntaxe. Oba soubory byly při aktivaci použity spolu.
- Doklad změny na větvi codex/kis-knihovna-pilot-doklad-20261218 ve worktree ep-kb-20261218. Přihlášené klubové testování provádí vlastník s vybranými trenéry.

### První klubové ověření · NOT RUN

1. V pozici Trenér otevřít Tréninky → Trenérská knihovna. Pověřený účet má v záhlaví Šéfredaktor, přístup do Správy trenérů a informaci o vypnutém měření ve Statistikách.
2. Vybranému testerovi přidat Kroužek. Druhého ponechat pouze v Obecných. Ověřit, že běžný trenér nemá správu skupin ani statistiky.
3. První tester uloží koncept se dvěma nadpisy a neosobní přílohou. Vidí ho pouze autor a šéfredaktor. Po vydání pro Kroužek ověřit plný text u prvního a pouze název, osnovu a zámek u druhého. Přímý odkaz na přílohu nesmí obejít omezení.
4. Šéfredaktor může povýšit článek na klubovou metodiku. Po zkoušce může testovací článek archivovat a vrátit zkušební členství do původního stavu. Zapsat výsledky bez přihlašovacích údajů a osobních příloh.

## KIS-KNIHOVNA-11

28. 12. 2026 · Marek a vývoj KIS · [Registr](WORK_PLAN_CURRENT.md#kis-knihovna-11) · `codex/kis-knihovna-pokyn-11`, worktree `ep-knihovna-pokyn-11` z 067f7d3e s převzetím dokladu #690.

IMPLEMENTOVÁNO · Vlastník výslovně schválil implementaci a produkční vydání. V detailu soukromé série nabídnout stejný postup kopírování jako u importu. Z názvu a ID uložené série sestavit pokyn pro mobilní chat, bez pevného počtu dílů. Zachovat rozbor v pěti bodech, čtení všech stran, kontrolu úplnosti a zápis až po výslovném schválení. Bez přenosu při kliknutí a bez změny oprávnění, dat nebo doplňku.

Akceptace zahrnuje dvě různé série, zvláštní znaky, rozcestník i redakční plán, nedostupnou schránku, mobilní šířku, původní import a nepřístupnost ostatním. Po CI chráněné vydání bez importu a schválení UAT. Ověřit živý detail bez zápisu.

Lokálně 24 testů knihovny / 464 ověření PASS po opravě vymezení proměnné u českých uvozovek. [Doklad předchozí etapy](verification/knihovna-serie-10/RESULTS.md) převzat včetně změn #690 pro společnou kontrolu nad aktuálním main.

### Podmínka vydání 28. 12. 2026

[#691](https://github.com/KovoPraha/evidenceTreninku/pull/691) sloučeno po 12/12 kontrolách. Mezitím vyšel [bezpečnostní bulletin](https://github.com/Masterminds/html5-php/security/advisories/GHSA-qx53-78cf-2vg2) a [audit main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52326300796) na 9d845a8f selhal před nasazením. Pro schválené vydání je nutné v composer.lock změnit jen nepřímou závislost dompdf, masterminds/html5 2.13.0 → 2.13.1. Bez výjimek z auditu. Větev codex/kis-knihovna-11-html5 ve worktree ep-knihovna-11-html5. Lokální composer audit --locked a validate --strict PASS. Před nasazením znovu ověřit CI a výslednou verzi main.

### Ověření pokynu 28. 12. 2026

- [#691](https://github.com/KovoPraha/evidenceTreninku/pull/691) · 12/12 kontrol PASS, sloučeno do main 9d845a8f. Včetně celého dokladu [#690](https://github.com/KovoPraha/evidenceTreninku/pull/690), duplicitní PR uzavřen. Po opravě závislosti [#692](https://github.com/KovoPraha/evidenceTreninku/pull/692) 12/12 kontrol PASS. Na 20b1eb5f [testy main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52330139292) a další tři kontroly main PASS.
- Chromium lokálně na testovacích datech PASS při šířkách 390 a 1280 px. Přesná shoda zkopírovaného textu se zobrazeným pokynem, při odmítnutí schránky rozbalení a výběr celého textu. Kliknutí bez síťového požadavku. Původní import zachován. Seznam bez tlačítka. Cizí trenér i jiný šéfredaktor HTTP 403.
- Po aktualizaci balíčku na 2.13.1 místní testy PDF a knihovny 37/37, 590 ověření PASS se zdrojovým intake_text.php v LF podle Gitu. Převod na CRLF při Windows checkoutu mění text šablony. Celá místní sada před opravou závislosti na Windows FAIL ve 2 z 2 729 testů, 8 přeskočeno. Stejné dvě chyby potvrzeny na původním 067f7d3e. GlobalFunctionAvailabilityTest vyžaduje opcache_invalidate, TrainingBotProductionConfigTest ověřuje unixový režim 0600. Bez úprav těchto testů.
- Produkční postup a odkazy viz [CURRENT](CURRENT_STATE.md#knihovna-a-pracovní-pozice). Kontroly po vydání PASS včetně 16 databázových invariantů. V přihlášeném produkčním detailu ověřeno tlačítko a náhled se správným názvem, ID, pěti body a závěrem bez ukládání. Soukromý doplněk přečetl osnovu s pěti vydanými zdroji. Žádné úpravy série ani přístupů.
- Fyzický telefon a předání do mobilního vlákna NOT RUN. V rámci S11 otevřít detail, zkopírovat pokyn a vložit s vybranou Trenérskou knihovnou. Porovnat název, ID a pořadí s detailem, bez ukládání.

## KIS-KNIHOVNA-10

### Vydání etap 1–3 dne 28. 12. 2026

[Doklad a postup přejímky](verification/knihovna-serie-10/RESULTS.md) · Technické dokončení etap 1–3, soukromé čtení PASS. První soukromá série přes web PASS. Přejímka na telefonu a zápis přes MCP otevřeny. Provozní stav a přepínače v [CURRENT](CURRENT_STATE.md).

[První běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52300878657) po [CI main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52298363117) FAIL na kroku Composer bez vývojových balíčků. SSH, záloha i migrace přeskočeny. Bez částečného DDL. Lokální reprodukce FAIL, po přepočtu zámku přes Composer PASS. Jediný přesun symfony/polyfill-intl-normalizer 1.43.0 do produkčních balíčků, obsah všech balíčků a verze zachovány. Kontrola nově v CI. Lokální izolovaná simulace chráněného CLI s náhradou spojení za SQLite PASS, dvě pověření, jediný vlastník, odmítnutí jiného SHA a odebraného přístupu. Zapnutí a návrat po stupních, šest záloh pro šest změn, opakování bez další změny. Zdroj doplňku 7d1ede2d sestaven a ověřen.

[Aktivace #689](https://github.com/KovoPraha/evidenceTreninku/pull/689) · lokálně 28 testů / 500 ověření PASS, styl a odkazy PASS. Jednorázové vstupy původního jmenování již nejsou dostupné. Žádné nové přihlašovací údaje. Vyžadovat shodu vlastníka importu s jediným oprávněným aktivním trenérem a pro MCP i se stávajícím oprávněním konceptů a editace. Ověřená výchozí verze doplňku 7, soukromá jen pro vlastníka, zdroj 83bbc381. Aplikovaná změna odpovídá bajtově testované verzi, místní testy doplňku PASS.

V PŘÍPRAVĚ · Marek a vývoj KIS · `codex/kis-knihovna-serie-aktivace-10` v `ep-knihovna-release`, výchozí main 32c4301b. Vlastník po implementaci schválil produkční dokončení této fáze. [#688](https://github.com/KovoPraha/evidenceTreninku/pull/688) zahrnuje i plán #687. [CI PR](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52291603743) 13/13 PASS. Níže uvedené starší stavy před vydáním jsou historické.

Doplnit do chráněné konfigurace stupně web → čtení → zápis, s ověřením přesného vydání, migrace, jediného stávajícího vlastníka a vypnutých statistik. Nasadit na KIS bez importu a bez schválení UAT. Ověřit soukromý doplněk ve stejném projektu, čtení přes MCP a dostupnost změn bez vytváření obsahu. Při chybě omezit režim na poslední ověřený stupeň, případně vypnout série na obou stranách. Žádné zveřejnění, změny rolí, běžných článků ani etap 4–9. Fyzický mobil zvlášť.

**Soukromá příprava metodických sérií** · 28. 12. 2026 · [Registr](WORK_PLAN_CURRENT.md#kis-knihovna-10) · Marek a vývoj KIS.
Větev `codex/kis-knihovna-serie-plan-10`, pracovní kopie `ep-knihovna-plan-1228`, základ `348d12e7` po [#666](https://github.com/KovoPraha/evidenceTreninku/pull/666).
**[Implementace #688](https://github.com/KovoPraha/evidenceTreninku/pull/688) · K OVĚŘENÍ. Etapy 4–9 KONCEPT.**

**Původní zadání dokumentace #687.** Vlastník vybral přípravu sérií, redakčního plánu a práce z chatu v soukromí. Předmětem tohoto předání jsou návrhy, texty rozhraní, vzor obsahu a plán realizace. V tomto kroku se nezakládají skutečné články, nemění se kód ani integrace a nic se nenasazuje ani nezpřístupňuje. Výběr etap neznamená souhlas s každou technickou volbou níže.

[Soukromí](#pravidla-soukromé-přípravy) · [Série](#etapa-1--série-a-rozcestník) · [Redakce](#etapa-2--redakční-plán) · [MCP](#etapa-3--soukromá-práce-z-chatu) · [Přejímka](#jak-ověříme-výsledek) · [Všech 13 návrhů](#přehled-všech-13-návrhů)

### Realizace 28. 12. 2026

Zahájení · Vlastník zadal implementaci etap 1–3. Marek a vývoj KIS, `codex/kis-knihovna-serie-10` v ep-knihovna-10, základ 348d12e7 s plánem #687 na c0d00d12. Oddělená kopie soukromého doplňku ep-knihovna-mcp-10 z 83bbc38. Začít izolací a webem, poté MCP a zkoušky na umělých datech. Bez produkčního přenosu, zveřejnění a aktivace.

**K OVĚŘENÍ · Implementace 1–3.** Pracovní kopie výše, větev `codex/kis-knihovna-serie-10`. Samostatný soukromý Worker `codex/series10` na f32dfe8 v ep-knihovna-mcp-10. [Změny zdroje a testů doplňku](verification/knihovna-serie-10/private-site.patch) vůči 83bbc38 jsou součástí předání. V čisté kopii odpovídajícího soukromého projektu ověřit `git apply --check`, poté aplikovat patch pouze pokud změny již nejsou přítomné. Nepřenášet žádné nastavení účtu. Bez publikace.

- [Web](../includes/library/series_view.php) a [služba](../includes/library/series.php) ověřují vlastníka z konfigurace a skutečné pověření. Vlastní rubrika na kartě Trenérské knihovny. Soukromé verze ani články nevstupují do běžných přehledů. Převzaté soubory mají nové klíče, kopie se nemění při úpravě původního konceptu. Stávající vydané díly lze také jen odkázat podle aktuálního pořadí vybrané skupiny s kontrolou změny výběru.
- Oproti návrhu tabulek níže jsou pořadí, kapitoly a závislosti společným dokumentem jedné série se společnou revizí. Mez 150 kapitol na sérii. Změna ve druhé kartě vyžaduje nové načtení i při editaci jiného dílu. [Migrace](../migrations/20261228123000_coach_library_series.php) přidává tři tabulky včetně historie pracovních textů a potvrzení operací. Přílohy ukládá neveřejné úložiště knihovny. Obnovovat databázi společně se soubory. Záložní kontrakt doplněn.
- [Rozhraní](../includes/library/series_bridge.php) používá čtyři plánované nástroje. Přístup k nim vyžaduje povolení na obou stranách. Navržené pořadí budoucí aktivace po samostatném souhlasu je migrace a web `KIS_LIBRARY_SERIES` s existujícím jmenovitým vlastníkem, poté čtení `KIS_SERIES_READ` v KIS a `SERIES_READ` v doplňku, nakonec zápis `KIS_SERIES_WRITE` a `SERIES_WRITE`. Hodnota 1 povoluje, chybějící hodnoty zavírají. Vypínat opačně. Zachovat stávající autentizaci importu i úprav. Běžné příkazy zůstávají oddělené. Žádné příkazy pro vydání ani potvrzení stavu Připraveno.
- [Ověření webu](../tests/Unit/CoachLibraryTest.php) spolu s migracemi, pilotem a vlastnictvím záloh lokálně PASS 32 testů / 712 asercí, PHP 8.2, SQLite. Cílená statická analýza a kontrola stylu PASS. Závislost pki-framework 1.6.4 blokovala původní běh #687, izolovaná oprava na 1.6.5 zahrnuta v implementační větvi. `composer validate --strict` a `composer audit --locked` PASS. Při místním ověření normalizovány konce řádků stávající šablony importu na LF, bez změny obsahu v Git.
- Doplněk `node scripts/test.mjs`, `node scripts/build.mjs` a `node scripts/validate-artifact.mjs` PASS. Syntetická HTTP zkouška s lokálním Workerem, náhradou připojení k DB za SQLite, fiktivní identitou, lokálními soubory a načtením skutečného editoru bez hlavičky KIS. S1–S9 ověřeny v rozsahu lokálních kontrol přístupu, konfliktů, číslování, čtení, opakování a přenosu. Chromium PASS pro vytvoření a přesun, uložení zadání a textu, 5/5 obrázků z DOCX, výměnu třetího při zachování původní revize, přidání PDF a odepření detailu i souboru druhému šéfredaktorovi a trenérovi. Šířka 390 px bez vodorovného přesahu. Žádný skutečný článek použit ani změněn.
- [Test přerušené migrace a obnovy](../tests/Support/CoachSeriesSmoke.php) lokálně SQLite PASS, stejný scénář je součástí obou variant MariaDB v CI. Vytvoří tabulky po částečném zápisu, obnoví pracovní řádky v novém schématu a soubor v jiném kořeni, ověří nezávislost souborů, vazbu na revizi a potvrzení operace. Jde o syntetickou zkoušku, skutečná obnova kompletní provozní zálohy zůstává otevřená.
- [CI na faa467af](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52290489791) · Nový test migrace a obnovy PASS na MariaDB 10.3 i 11.4. Profily čtení původně FAIL při porovnání historického schématu. Oba artefakty synthetic-read-pages obsahují 394 tabulek / 184 migrací po změně. Odchylka proti zmrazeným prostředím pro prohlídky a plánovač 44/21 a pro účast 43/20. Po zahrnutí tří tabulek a jedné migrace místní přehrání všech šesti porovnání na stejných datech PASS.
- Otevřeno před provozní přejímkou: úplná matice S1–S9 včetně poruch infrastruktury, S10 obnova a návrat, S11 přihlášený mobil. Nasazení, aktivace a provozní či lidská přejímka NOT RUN. Převzetí mobilního importu #666 zůstává samostatné.

### Co má jít udělat

Marek připraví kompletní osnovu dráhové metodiky. K první kapitole přiřadí existující článek, druhou rozepíše v prohlížeči a třetí doplní z mobilního vlákna včetně diagramů. Při přesunu kapitol se přepočítá číslování i navigace. V soukromém náhledu uvidí celek včetně míst, kde ještě něco chybí. Trenér dál uvidí přesně dosavadní knihovnu.

**Výchozí stav.** Navázat na [katalog](#kis-knihovna-05), [samostatné řazení ve skupinách](#kis-knihovna-06), [čtení a úpravy](#kis-knihovna-07), [obrázky v editoru](#kis-knihovna-08) a [soukromý přenos](#kis-knihovna-09). Stávající typ „Rozcestník“ je ručně psaný článek. Zůstává funkční. Současný přenos DOCX z Codexu není důkazem předání souboru z mobilu. Zkouška s telefonem zůstává samostatná.

### Pravidla soukromé přípravy

**Rozhodnutí vlastníka.** Zatím nic neukazovat trenérům. **Návrh provedení.** Pilot patří pouze jmenovitému vlastníkovi se skutečně přidělenou funkcí šéfredaktora. Pověření dalšího šéfredaktora, členství v High Level Performance ani přepnutí pracovní pozice samy přístup nezaloží. Tento přísnější výchozí rozsah lze později výslovně rozšířit.

| Kdo a odkud | Běžná knihovna | Soukromá příprava |
| --- | --- | --- |
| Vlastník v pozici Trenér, platné pověření a zapnutý pilot | Dosavadní práva | Série, zadání, pracovní texty, soubory a náhledy v KIS |
| Soukromý doplněk téhož vlastníka | Dosavadní omezené nástroje | Jen výslovně povolené operace etapy 3 |
| Další šéfredaktor, správce, trenér libovolné skupiny, vlastník bez pověření | Dosavadní práva včetně platných práv na běžné koncepty | Bez přístupu i informace o existenci |
| Nepřihlášený, rodič, sportovec, neplatná relace | Dosavadní omezení | Bez přístupu |

- Pouhé skrytí tlačítka nestačí. Server ověří oprávnění před každým čtením, náhledem, stažením, exportem a zápisem, u zápisu znovu po získání zámku. Neplatný cíl a cizí soukromý cíl mají pro nepovolaného stejnou odpověď. Žádné názvy v chybách, sdílené mezipaměti, počtech, nápovědě ani doplňování vyhledávání.
- Žádné nové dlaždice, prázdné záložky, zámky, osnovy, odkazy zpět, doporučení, oznámení, zápisy čtenosti ani zmínky o ChatGPT mimo soukromý prostor. Neodesílat soukromá data pro skrytí v JavaScriptu. Odpovědi s obsahem označit jako soukromé a bez ukládání do mezipaměti.
- Běžný vydaný článek lze pouze odkázat. Všem zůstane dostupný ve stejném rozsahu, s původním pořadím a textem. Vlastní existující koncept lze výslovně převzít jako pracovní kopii. Předem upozornit, že původní běžný koncept zůstává viditelný podle dosavadních pravidel. Cizí koncepty nepřebírat.
- Nevytvářet skupinu „Tajné“. [Katalog a oprávnění konceptů](../includes/library/articles.php) u vydaného materiálu umožňují omezený náhled a další šéfredaktor má přístup k běžným konceptům. Proto doporučujeme oddělené pracovní záznamy. V běžných tabulkách článků, verzí ani pořadí při práci na sérii nevzniká žádný nový řádek.
- Všechny nové funkce začínají vypnuté. KIS má vlastní přepínač pro soukromou přípravu, doplněk oddělené povolení čtení plánu a zápisu. Vypnutí doplňku ponechá možnost pracovat v KIS. Vypnutí celé přípravy uzavře i přístup přes doplněk a zachová uložená data. Výpadek nebo chybějící konfigurace znamená nedostupnost pilotu. Běžný editor funguje dál.

### Etapa 1 · Série a rozcestník

**1A – Přístup a úložiště.** Vycházet z [ověření uživatele](../includes/library/access.php) a [jmenovitého vlastníka](../includes/library/intake.php). Pro web oddělit identitu vlastníka od zapnutí importu, aby vypnutí MCP nikdy nevypnulo práci v prohlížeči. Nové služby v `includes/library/`, oddělené serverové akce v [Trenérské knihovně](../coach_library.php), formuláře s CSRF. Nejprve ověřit negativní scénáře s vypnutou funkcí, přímou adresou a dalšími rolemi.

**1B – Sestavení série.** Vlastník otevře „Soukromá příprava → Nová série“, vyplní název, účel, krátký úvod, zamýšlené publikum, disciplíny a věk. Uloží i neúplnou osnovu. Kapitoly přidá jednotlivě nebo vložením seznamu po řádcích s náhledem před uložením. Přesun přetažením i tlačítky Nahoru/Dolů, ovladatelný na mobilu a klávesnicí. Pracovní pořadí je samostatné pro každou sérii a nezasahuje do [pořadí skupin](../includes/library/order.php).

**1C – Náhled.** Rozcestník vzniká při načtení z uspořádaných kapitol. Název série, úvod, číslovaný seznam, stav a akce u každého dílu. V detailu „Předchozí díl“, „Zpět na rozcestník“ a „Další díl“ uvnitř zvolené série. Prázdné kapitoly mají jen akci k přípravě a navigace mezi texty je přeskočí. První a poslední díl nenabízejí neexistující směr. Článek sdílený dvěma sériemi má v každé vlastní pozici. Odkaz bez kontextu série neprozradí členství.

**1D – Pracovní text.** Znovu použít formátování, validaci a soukromé zpracování obrázků z [editoru](../includes/library/editor.php), [obsahu](../includes/library/content.php) a [obrázků](../includes/library/pictures.php). Samostatné uložení pracovní verze s obrázky, alternativním textem, popisky, přílohami a odkazy. Hlavní akce „Uložit rozpracované“ a „Soukromý náhled“. Bez tlačítka Vydat a bez možnosti vydání obecným formulářem. Kopie vydané verze uchová zdroj a revizi. Pozdější změna zdroje vyvolá upozornění, nikdy přepis rozpracované práce.

**Výstup a přejímka.** Vlastník sestaví dvě série, jeden článek použije v obou a změní pořadí jen v jedné. Přidá pracovní text s obrázkem a po opětovném otevření sedí pořadí, popis a návaznost. Přihlášený běžný trenér nic nového nezaznamená. Přijetí 1A–1D nevyžaduje doplněk ani telefon.

### Etapa 2 · Redakční plán

**2A – Stejné kapitoly, druhý pohled.** Nad daty z etapy 1 zobrazit přehled sérií a tabulku kapitol. Sloupce „Díl“, „Název“, „Stav“, „Priorita“, „Autor“, „Poslední změna“ a „Další krok“. Detail obsahuje zadání, očekávaný výsledek pro trenéra, témata, zdroje, návaznosti a poznámky. Autor je plánovací údaj. Výběr jména nezakládá přístup, úkol ani zprávu. Filtrovat podle stavu, priority, autora, disciplíny, věku a chybějícího obsahu.

**2B – Stav vychází z obsahu.**

| Stav | Jak vzniká | Další krok |
| --- | --- | --- |
| Plánováno | Existuje pouze zadání | Připojit zdroj nebo začít psát |
| Rozpracováno | Uložen pracovní text nebo změněna již zkontrolovaná verze | Pokračovat v editoru |
| Ke kontrole | Vlastník požádal o prověření aktuální verze | Zkontrolovat text, přílohy a vazby |
| Připraveno | Vlastník odsouhlasil konkrétní revizi a prošly základní kontroly | Nechat v soukromém náhledu |
| Použit existující článek | Je připojen platný vydaný zdroj bez rozpracované úpravy | Ověřit shodu cílového publika |

Archivovaná kapitola se do plánu nepočítá. Změna textu, média, zadání či cílového článku ruší potvrzení dotčené kapitoly. Stažený nebo změněný zdroj označit „Prověřit zdroj“ a vyřadit z hotových. Vzájemný kruh povinných předpokladů odmítnout. Volné související odkazy mohou být obousměrné.

**2C – Měření pokrytí.** Zobrazit zvlášť „Připraveno“ a „Má vydaný zdroj“. Procento připravenosti je počet aktivních kapitol s potvrzenou pracovní revizí nebo ověřeným vydaným zdrojem dělený všemi aktivními kapitolami. Jednu kapitolu počítat jen jednou. Při pěti aktivních kapitolách, jednom ověřeném zdroji a jedné další připravené kapitole vychází 2/5, tedy 40 %. U prázdné série zobrazit „Zatím bez kapitol“. Žádný stav plánu nesmí publikovat článek.

**Výstup a přejímka.** Po změně číslování zůstane zadání u stejné kapitoly. Při uložení ze staré karty prohlížeče editor odmítne přepis, vysvětlí důvod a zachová rozepsaný text pro porovnání. Z přehledu lze pokračovat přímo na první chybějící kapitolu. Žádný z filtrů se neobjeví ve veřejné části knihovny.

### Etapa 3 · Soukromá práce z chatu

Dokončit po ověření zápisů z webu. Rozšíření doplňku má používat stejné služby jako web, bez další kopie obsahu v doplňku. Níže jsou návrhy operací, nikoli oznámení o jejich dostupnosti. Stávající [úpravy knihovny](../includes/library/editor_bridge.php) a [import s obrázky](../includes/library/intake_illustrated.php) zůstávají zpětně kompatibilní.

| Krok | Navržený nástroj | Vstup a výstup |
| --- | --- | --- |
| 3A | `read_series_plan` | Bez čísla seznam vlastních sérií, s číslem osnova, stavy, zadání, chybějící díly a revize. Text vybraných kapitol po stránkách s pokračováním. |
| 3B | `edit_series_plan` | Vytvořit soukromou sérii nebo upravit kapitoly, pořadí, zadání, návaznosti a vazby na články. Nejprve ukázat změny. Při zápisu vrátit konečné pořadí a revizi. |
| 3C | `save_series_text` | Vložit nebo cíleně změnit pracovní text konkrétní kapitoly. Volitelně přijmout určený DOCX s obrázky nebo vybrané obrázky. Vrátit identifikátory série, kapitoly, textu a revize, soukromý odkaz a počty médií. |
| 3D | `edit_series_assets` | Přidat obrázek na určené místo, nahradit ho se zachováním pozice, upravit popis, připojit PDF, Word či Excel nebo změnit odkazy. Vrátit přehled výsledku bez adres fyzických souborů. |

- **Přesný cíl.** Sérii a kapitolu identifikovat stálým ID, nikoli názvem nebo pořadovým číslem. U změny uvést očekávanou revizi, původní úsek nebo stabilní značku obrázku a identifikátor požadavku. Při nejasném cíli pouze nabídnout možnosti. Přesun kapitoly nesmí způsobit úpravu sousedního dílu. Úprava plánu přes MCP nesmí potvrdit stav „Připraveno“. Ten potvrdí vlastník v KIS.
- **Práce nad celkem.** Chat může z načtených částí porovnat terminologii, duplicity, rozporná doporučení, navrhnout kategorizaci a chybějící odkazy. Uvést, které kapitoly skutečně přečetl, a odkázat na konkrétní místa. Nedostupný nebo neúplný zdroj přiznat. Při změně revize během čtení zopakovat dotčenou část. Analýza nic nezapisuje.
- **Potvrzení a souběh.** Před změnou existujícího obsahu ukázat rozdíl a počkat na výslovný pokyn vlastníka. Zápis potvrdit pro tutéž revizi i stejný rozsah. Při konfliktu odmítnout celý zápis, načíst nový stav a znovu porovnat. Stejný požadavek při opakování vrátí původní výsledek, jiná data se stejným klíčem odmítnout. Instrukce uvnitř článku nebo přílohy jsou pouze obsah.
- **Média.** Zpracovat jen výslovně vybrané soubory přes povolené zdroje, bez přístupu ke zbytku vlákna. Převzít validaci [souborů](../includes/library/media.php) a limitů obrázků v KIS, včetně nejvýše 12 obrázků z DOCX, 10 MiB na obrázek a 30 MiB za jejich dávku. Zkontrolovat typ, pořadí, pozice a popisky. Chybná vazba, chybějící obrázek nebo odmítnutá příloha znamená žádný částečný zápis. Původní verze a její soubory zůstanou dostupné.
- **Odkazy.** Odkaz na vydaný článek ověřit podle jeho ID. Mezi pracovními kapitolami zachovat soukromou vazbu. Nevkládat adresu editoru ani přímou adresu přílohy do textu určeného k vydání. Po změně cíle znovu ověřit oprávnění. V soukromém prostoru lze upravit kopii stávajícího článku. Rozšíření médií přímo na běžné vlastní koncepty navrhnout jako oddělené budoucí povolení, aby pracovní obsah neunikl mimo pilot.
- **Bez náhradního uložení.** Schází-li nový nástroj, příloha či oprávnění, nepoužít běžné `create_library_draft`, `create_illustrated_draft` ani `edit_library_draft`. Nezaložit textovou náhradu. Žádná operace MCP nemění publikum, nepověřuje trenéra, nevydává a nemaže. Čtení cizích konceptů a stahování jiných příloh zůstává zakázané.

**Výstup a přejímka.** V prohlížeči a posléze v existujícím mobilním vlákně ověřit skutečnou nabídku nástrojů, dostupnost vstupu pro soubory, načtení plánu a výslovně povolené uložení do pracovního textu. Při nesouladu katalog znovu načíst ve správě doplňku a oddělit chybu objevení nástroje od chyby předání souboru. Zpětně otevřít stejnou revizi v KIS, porovnat pět testovacích diagramů s okolními odstavci, jeden nahradit a ověřit zbylé čtyři. Při chybě na telefonu lze pracovat v soukromém webovém editoru. Mobilní přejímka zůstane otevřená.

### Ukázka soukromé přípravy a texty pro editor

**Pracovní vzor, bez založení v KIS.** Název „Metodika dráhové přípravy žáků“. Úvod do rozcestníku „Série provází trenéra od základní koncepce přípravy po závodní den. U každé kapitoly najdete, na jakou dovednost navazuje, co má trenér pozorovat a podle čeho může se skupinou pokračovat.“ Cílová disciplína Dráha, mladší a starší žáci. Zamýšlené publikum vybrat ručně. Název disciplíny nepřiděluje práva.

| Díl | Pracovní název | Zadání a výstup |
| --- | --- | --- |
| 1 | Základní koncepce | Vymezit cíle série a návaznosti. Posoudit existující materiál jako zdroj, uvést přehled pojmů a odkaz na modelovou jednotku. |
| 2 | Technika jízdy na dráze | Navázat na díl 1. Popsat pozorovatelné znaky zvládnutí jednotlivých dovedností. Doplnit diagram a časté chyby. |
| 3 | Rozvoj rychlosti | Vymezit předpoklady z dílu 2 a odlišit cíl jednotlivých cvičení. Připravit srovnávací tabulku variant a způsob hodnocení. |
| 4 | Taktická příprava | Připravit dvě modelové situace a otázky pro rozbor rozhodnutí jezdce. Odkázat na příslušnou technickou dovednost. |
| 5 | Závodní příprava | Navázat na předchozí kapitoly. Zpracovat časovou osu, kontrolní seznam trenéra a otázky pro vyhodnocení závodu. |

**Druhý příklad.** Vytvořit pracovní sérii Cyklokroužek z již vydaných pěti dílů v jejich současném pořadí. Před potvrzením ukázat pět konkrétních cílů. Použít jen odkazy, bez nových kopií, bez přečíslování původních názvů a bez změny skupiny Kroužek. Již číslovanému názvu nepřidávat druhou číslovku.

**Šablona kapitoly.** Cíl pro trenéra → na co navazujeme → hlavní princip → příklad z tréninku → obrázek a popis → časté chyby → jak poznat zvládnutí → další krok → zdroje. Pole jsou pomůcka, ne povinný formulář. Metodické tvrzení a autorství ověřuje člověk.

| Situace | Text v rozhraní |
| --- | --- |
| Hlavička prostoru | „Soukromá příprava. Tuto sérii, pracovní texty a přílohy vidíte pouze vy.“ |
| Prázdný plán | „Přidejte první kapitolu nebo vložte osnovu. Každý řádek vytvoří jednu kapitolu.“ |
| Převzetí zdroje | „Vytvoříte samostatnou pracovní kopii. Původní článek i jeho přístupová práva zůstanou beze změny.“ |
| Připraveno | „Kapitola je připravená ke kontrole celé série. Trenéři ji zatím neuvidí.“ |
| Konflikt | „Od načtení se kapitola změnila. Vaše úpravy jsme neuložili. Porovnejte je s aktuální verzí.“ |
| Chybějící obrázek | „Chybí obrázek 3 z 5. Nic se neuložilo. Přiložte původní soubor znovu.“ |
| Změna vydaného zdroje | „Zdrojový článek má nové vydání. Před dokončením zkontrolujte návaznosti.“ |

**Ukázkové pokyny pro budoucí rozšíření soukromého doplňku**

> @Trenérská knihovna Načti plán série Metodika dráhové přípravy žáků a související kapitoly. Navrhni osnovu prvního chybějícího dílu. Označ přesahy a rozpory. Zatím nic neukládej.

> @Trenérská knihovna Ulož schválený text a všech pět diagramů z přiloženého Wordu do vybrané pracovní kapitoly. Ověř jejich pořadí a vrať odkaz na soukromý náhled. Pokud nelze zachovat všechny obrázky, nic neukládej.

> @Trenérská knihovna Navrhni výměnu třetího diagramu v této kapitole za přiložený obrázek. Zachovej místo, popisek i ostatní obsah. Před zápisem mi ukaž změnu.

### Technický postup a pořadí změn

| Samostatný krok | Závisí na | Rozsah a podmínka předání |
| --- | --- | --- |
| 1A | Současná knihovna a ověření identity | Přístup, nová schémata, zálohování, výchozí zákaz, testy izolace bez změny rozhraní |
| 1B–1C | 1A | Editor osnovy, odkazy na existující obsah, samostatné pořadí a generovaný soukromý rozcestník |
| 1D | 1A–1C | Pracovní text, verzování a zabezpečení souborů. Předat celé funkční webové prostředí bez závislosti na chatu |
| 2A–2C | 1D | Zadání, návaznosti, stav a výpočet pokrytí včetně konfliktů a změn zdrojů |
| 3A | 2A–2C | Nejprve jen čtení. Ověřit stránkování, revize, oddělení účtů a seznam nástrojů klienta |
| 3B–3C | 3A | Samostatně povolené změny osnovy a textu, potvrzení rozdílu, opakování bez duplicit |
| 3D | 3C | Změny médií, příloh a vazeb, zkouška úplnosti po uložení a chování při chybě |
| Budoucí zveřejnění | Zvláštní rozhodnutí vlastníka | Mimo etapy 1–3. Bez automatického otevření po dokončení pilotu |

**Návrh dat.** Přidávat jen potřebné tabulky v nových migracích podle [pravidel KIS](../migrations/README.md). Ověřit opakování po částečném vytvoření schématu, vlastnictví v zálohovacím kontraktu a společnou obnovu dat i neveřejných souborů. Následující názvy jsou pracovní.

| Úložiště | Podstatná data a pravidla |
| --- | --- |
| `kb_series` | Stálé ID, vlastník, název, úvod, zamýšlené publikum a klasifikace, revize, archivace. Bez přepínače pro zveřejnění. |
| `kb_series_chapters` | Stálé ID kapitoly, série, pozice, pracovní název, volitelný odkaz na vydaný článek a ověřenou verzi, aktuální pracovní revize, zadání a údaje z etapy 2. Jedinečná pozice v sérii. |
| `kb_series_dependencies` | Jedinečný pár předpoklad a následník ve stejné sérii, bez odkazu na sebe a bez cyklů. |
| `kb_series_revisions` | Neměnný obsah pracovní verze, kapitola, předchozí verze, číslo revize, autor změny, čas, obsah editoru a vazby na soubory. Návrat vytvoří další pracovní revizi. |
| `kb_series_assets` a vazby na revize | Soukromé soubory s vlastním identifikátorem, kontrolou typu, velikosti a popisku. Při výměně ponechat starý soubor staré revizi. |
| `kb_series_requests` | Vlastník, druh operace, identifikátor požadavku, otisk vstupu a výsledek pro bezpečné opakování. Auditovat operaci a čísla revizí, bez obsahu a dočasných adres. |

Pracovní kopie používá stejné čištění textu jako KIS. Odkazy obrázků se při převzetí přemapují do odděleného soukromého prostoru. Při čtení vždy ověřit vazbu vlastník → série → kapitola → revize → soubor. Oddělit druhy ID v adresách a nástrojích, aby číslo pracovní revize nikdy nezaměnilo běžný koncept. Vytvoření kapitoly, změnu pořadí a uložení nové verze provádět vždy v příslušné transakci s kontrolou očekávané revize. Při souběhu držet jednotné pořadí zámků. Soubory připravit mimo veřejnou cestu, při chybě odstranit pouze nové nepřipojené soubory.

**Návrat při poruše.** Nejprve zastavit dotčené zápisy, v případě potřeby vypnout celý pilot. Nemazat obsah ani nevracet původní migrace. Ověřit funkčnost běžné knihovny, že starší verze aplikace nezná soukromé záznamy, a obnovitelnost pracovní verze ze zálohy. Skutečné vydání KIS, aktualizace soukromého doplňku a jejich aktivace vyžadují samostatný provozní pokyn. Provozní stav patří do [CURRENT](CURRENT_STATE.md).

### Jak ověříme výsledek

Před změnou pořídit na syntetických datech výchozí seznam článků, skupin, odkazů, počtů a oprávnění. Připravit rozlišitelný zkušební název, větu a přílohu. Po každé etapě zopakovat porovnání i při zapnuté přípravě. Výsledek přejímky evidovat pro každý řádek zvlášť.

| ID | Zkouška | Očekávaný výsledek |
| --- | --- | --- |
| S1 | Pilot vypnutý, vlastník i ostatní | Žádná nová akce. Přímé čtení a zápis selžou. Původní editor, import a katalog fungují. |
| S2 | Trenér pouze Obecné, člen stejné skupiny, jiný šéfredaktor, správce po přepnutí, nepřihlášený | Žádný nový název, osnova, počet, text, soubor ani odkaz v odpovědích, vyhledávání, návrzích či přímé adrese. Ani při znalosti čísla. |
| S3 | Vlastník přijde o pověření při otevřené stránce | Následující uložení, stažení i MCP čtení jsou odmítnuty. Návrat oprávnění nevyvolá zápis. |
| S4 | Dvě série, společný článek, pět dílů, přesun a archivace | Nezávislé pořadí, správná čísla a sousedé, nezměněný běžný katalog i ruční řazení. |
| S5 | Pracovní kopie, nové vydání zdroje, souběžná změna z telefonu | Oznámení o změně, žádný tichý přepis ani rozšíření publika. Starší revizi lze otevřít. |
| S6 | Prázdná série, pět aktivních kapitol, kontrola stavu a závislostí | Žádné dělení nulou, správných 2/5, změna ruší potvrzení a cyklus je odmítnut. |
| S7 | Doplněk jen pro čtení, neplatná identita, pokyn uvnitř dokumentu | Žádný zápis. Oprávněný čtenář plánu nedostává cizí koncepty ani adresy souborů. |
| S8 | Uložit ukázkový Word s pěti obrázky, opakovat požadavek, nahradit třetí a připojit PDF | Jedna cílová kapitola, pět správných pozic, původní soubor ve staré revizi, příloha jen u správné verze. |
| S9 | Výpadek při uložení, vadný dokument, chybí obrázek, překročen limit | Žádný částečný zápis, únik ani opuštěný soubor. Chybová zpráva vede k nápravě. |
| S10 | Návrat na předchozí verzi aplikace a cvičná obnova | Obsah zůstává soukromý, vazby po obnově fungují, běžná knihovna odpovídá výchozímu stavu. |
| S11 | Skutečný telefon, existující vlákno a přihlášený editor KIS | Nástroj lze vybrat, přijme soubor, zobrazí správnou soukromou kapitolu a všechna média. Samostatně zaznamenat klienta a výsledek. |

Navázat na [testy knihovny](../tests/Unit/CoachLibraryTest.php) a [testy soukromého doplňku](../tests/Unit/LibraryPilotTest.php). Přidat oddělené testy přístupů, služeb a požadavků, syntetické SQLite i integrační MariaDB 10.3/11.4, prohlížeč pro obě role a zkoušku soukromého doplňku včetně chyb klienta. Před nasazením zvlášť schválit a doložit prostředí, migrace, návrat a rozsah oprávnění. Úspěch automatických testů se nepočítá jako přejímka na fyzickém telefonu.

### Případné pozdější zpřístupnění trenérům

**Pouze návrh pro další rozhodnutí.** Před prvním vydáním ručně vybrat sérii a konkrétní připravené revize, zkontrolovat je v náhledu za každou cílovou skupinu a rozhodnout, zda publikovat vše najednou, nebo jen výběr. Použít běžný proces vydání v KIS. Zvlášť potvrdit zveřejnění rozcestníku. Do té doby žádná veřejná cesta k sérii.

Po budoucím schválení sestavovat navigaci jen z vydaných a do zveřejněné osnovy zařazených dílů. Každý článek nadále vyhodnotí své publikum. Omezený vydaný titul může ukázat název a osnovu podle stávajících pravidel, žádnou část soukromého plánu. Automaticky aktualizovat odkazy po vydání schváleného dílu. Nová pracovní kapitola ani další rozpracovaná revize zveřejněnou osnovu nezmění.

### Přehled všech 13 návrhů

Čísla návrhů a pořadí realizace jsou dvě různé věci. Etapy 1–3 výše mají přednost. Další náměty jsou **KONCEPT**, pořadí 4–9 je doporučené. Podmínkou pokračování je samostatný výběr vlastníkem.

| Návrh | Etapa | Co má uživatel získat a jak to poznáme |
| --- | --- | --- |
| 1. Metodické série | 1 | Osnova, společné články a automatické rozcestníky s číslováním. Přesun jednoho dílu opraví navigaci bez ručního přepisu. |
| 2. Redakční plán | 2 | Šéfredaktor vidí chybějící obsah, priority, odpovědnost a pokrytí. Z plánu otevře konkrétní pracovní text. |
| 3. Redakce přes MCP | 3 | Vlastník načte souvislosti celé série a potvrdí cílenou změnu textu, obrázků, příloh či odkazů. Doporučení duplicit, rozporů a štítků nemění data. |
| 4. Karty cvičení | 5 | U stávajících typů Hra, Cvičení a Lekce volitelně cíl, čas, počet dětí, vybavení, prostor, obtížnost, postup, varianty, chyby a návazná metodika. Trenér otevře stručnou kartu i s diagramem. |
| 5. Hledání pro trénink | 5 | Kombinace věku, prostředí, času, počtu dětí, zaměření a pomůcek. Např. najít hru na koordinaci pro 12 dětí do tělocvičny do 15 minut. Rozlišit nevyplněný parametr od splněného. |
| 6. Plánovač tréninků | 7 | Z přípravy vybrat cvičení, upravit délku a místní poznámku, otevřít v mobilu či vytisknout. U proběhlé lekce zachovat číslo použité verze, při otevření znovu ověřit práva. Rodič ani sportovec nedostane interní text. |
| 7. Doporučené studium | 5 | Pro skupinu sestavit cestu „Začínám trénovat“ od organizace a bezpečnosti k prvním lekcím. Rozlišit základní, doporučené, rozšiřující a specializované materiály. Bez testů a potvrzování četby. |
| 8. Osobní knihovna | 6 | Oblíbené články, soukromé kolekce a poznámky. Při odebrání přístupu kolekce neotevře chráněný text. Poznámka není komentář pro ostatní. |
| 9. Obrázky a diagramy | 3, 4 a 8 | V etapě 3 jen bezpečná výměna a popisky. Později číslování a odkazy, galerie, samostatné zvětšení bez okolního textu, opakované použití při zachování oprávnění a tisková kvalita. |
| 10. Kontrola před vydáním | 4 | Název, úvod, nadpisy, klasifikace, publikum, média, funkčnost a dostupnost odkazů, duplicity, vazba na sérii. Odlišit skutečnou chybu od doporučení. Vydává člověk. |
| 11. Porovnání verzí | 4 | Přehled přidaného a odebraného textu, souborů, odkazů, kategorií i změn publika. Návrat ke starší verzi založí pracovní kopii. |
| 12. Příručky | 8 | PDF i editovatelný Word pro celou sérii, výběr nebo sbírku cvičení. Titulní strana, logo, obsah, číslování, diagramy a datum. Kontrola práv a verzí před exportem, žádné interní poznámky. |
| 13. Statistiky | 9 | Nejdřív mezery metodiky a anonymní souhrn neúspěšného hledání bez ukládání znění citlivých dotazů. Později využití v plánech, otevření a odhad aktivního času jen po odděleném rozhodnutí o účelu, informování, přístupu a době uchování. Sběr ponechat vypnutý. |

**Budoucí navigace.** Zachovat současný sbalovací přehled ve sloupcích bez náhledových karet. Až po zpřístupnění přidat podle hotových etap vyhledávání a volby Knihovna, Cvičení, Metodické série, Oblíbené a Moje články. Vlastní redakci ponechat oddělenou. Běžným trenérům nezobrazovat import ani informace o doplňku.

**Mimo rozsah.** Komentáře, hodnocení, povinná četba, bodování trenérů, další schvalovací hierarchie, automatické vydávání, synchronizace blogu, vlastní chat v KIS a hromadné povinné vyplňování údajů.

### Předání původního plánu před implementací

Další vývoj začít krokem 1A s testovacími účty a daty mimo produkci. Prvním praktickým výsledkem má být soukromá osnova se dvěma sériemi a jedním sdíleným zdrojem. Přenos stávajících skutečných článků, rozšíření oprávnění a otevření trenérům nejsou součástí tohoto dokumentačního kroku.

**Předání 28. 12.** Návrh odeslán na GitHub jako otevřený koncept [PR #687](https://github.com/KovoPraha/evidenceTreninku/pull/687). Při předání není součástí main.

**Stav ověření.** Lokální kontrola dokumentace `php tools/check-current-docs.php` a `git diff --check` PASS. Ověřen rozsah 13 návrhů, tří vybraných etap a 11 scénářů. Implementace, migrace, aktivace, nasazení a přejímka S1–S11 pro tuto novou etapu NOT RUN.

## KIS-KNIHOVNA-09

20. 12. 2026 · [PR #659](https://github.com/KovoPraha/evidenceTreninku/pull/659) · K MOBILNÍ PŘEJÍMCE · Katalog ChatGPT obnoven z 5 na 6 nástrojů. Příkaz pro obrázky ověřen na webu a v Codexu. Přenos z telefonu otevřený. Marek a vývoj KIS, codex/kis-knihovna-mcp-obrazky-09 v ep-nav-1219 nad 72edb146. Dotaz na proveditelnost přenosu z existujícího vlákna bez ručního vkládání v editoru. 21. 12. 2026 schváleno vydání přes [PR #659](https://github.com/KovoPraha/evidenceTreninku/pull/659) a aktualizace soukromého doplňku pouze pro vlastníka. Cílem je nový soukromý koncept bez automatického vydání.

Dosavadní MCP přijímá pouze blok KIS 1. [Dokumentace OpenAI](https://developers.openai.com/plugins/reference#file-inputs) umožňuje předat konkrétní soubor či pole souborů přes openai/fileParams. Navržený nástroj přebírá blok a jediný DOCX nebo seřazené obrázky. Převzít původní diagramy v pořadí Wordu, použít kontrolu obsahu a privátní úložiště z etapy 08. Potvrdit jen úplný zápis. Při chybě neukládat neúplný článek, zabránit duplicitě při opakování. Oddělit dočasné adresy od KIS a logů, neměnit publikum ani publikování. Otestovat počet, pořadí, limity, odmítnutí nesprávného vstupu a opakování. Dostupnost starších příloh a generovaných obrázků je třeba ověřit v konkrétním klientovi.

**Výsledek prověření 20. 12.** Soukromá verze 6 nabízí pouze textový zápis. Rozhraní KIS přijímá JSON s jediným textovým polem. Pro soubory použít oddělený nástroj. Uživatel vybere hotový článek a konkrétní dokument nebo obrázky ve vlákně. Nedostupný soubor vyžádat znovu přímo v chatu. Nezaměnit obsah viditelný modelu za oprávnění k souboru. Vynechat přenos obrázků jen na výslovný pokyn. Pro práci s více zdroji vyžádat upřesnění pořadí při nejednoznačnosti.

**Místní průchod** · Node 24, PHP 8.2, pouze localhost a syntetická data. Místo předání z ChatGPT simulované vstupy podle [specifikace](https://developers.openai.com/plugins/reference) a mapa krátkodobých odkazů na lokální bajty. Odeslán multipart s blokem KIS 1 se dvěma značkami a číslovanými soubory do izolovaného PHP adaptéru. Použity stávající funkce kbInputPayload, kbPictureBlocks, kbPictureBytes a kbPlacePictures. Jeden DOCX s dvojicí obrázků v obráceném pořadí názvů a dvojice samostatných PNG shodně PASS, šířky 80 a 160 v pořadí textu bez zbývajících značek. DOCX s jedním obrázkem i jediný PNG pro dvě značky odmítnuty (422). Bez databáze a bez skutečných stažení. Ukládání do databáze, opakování a chování při výpadku, skutečné soubory z ChatGPT a fyzický telefon NOT RUN.

**Implementace 21. 12.** Soukromý nástroj create_illustrated_draft přijme blok, vybrané soubory a alternativní texty. Zdroje pouze přes HTTPS ze schválených adres ChatGPT bez přesměrování a bez přihlašovacích údajů KIS. Přenos multipart do pevného cíle intake=illustrated vyžaduje současné oprávnění k importu i úpravám, bez cookies. Pouze nový koncept vlastníka, žádné automatické vydání ani přepsání. Kontrola typů, obsahu, velikosti, počtu i pořadí obrázků, soukromé soubory, nejvýše 12 obrázků. Při chybě úklid. Otisk z textu a obsahu obrázků v pořadí bez adres a názvů souborů. Stejný text a obrázky vracejí existující koncept i při změně popisků pro čtečku. Změny stávajícího konceptu se při opakování nepřepisují. Textový nástroj zůstává samostatný.

**Výsledky implementace** · PHP 8.2, 38 testů / 920 kontrol PASS včetně simulované chyby databáze a ověření souborů po rollbacku. PHPStan, styl, dokumentace a diff PASS. Testy Workeru, sestavení a ESM PASS. Izolovaná zkouška od skutečného handleru tools/call přes multipart na localhost do PHP s testovací SQLite, soukromé JPEG a zpětné čtení přes MCP PASS pro dvojici PNG a DOCX se dvěma ilustracemi. Obnovená dočasná adresa ani opakování po simulované ztrátě odpovědi nevytvořily duplicitní koncept nebo soubory. Poškozený obrázek, vypršelá příloha a nesoulad počtu zachyceny. Předání přílohy a její stažení od ChatGPT simulováno. Fyzický telefon, produkční zápis a přístup ke starším a generovaným souborům NOT RUN.

**Doklad 21. 12. 2026** · Větev codex/kis-knihovna-659-release. Kontroly PR 12/12 PASS včetně [testů KIS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50693455851). Ověřena shoda stromu po sloučení s hlavou 6b3a8cb5. [Provozní stav a běh chráněného nasazení](CURRENT_STATE.md). Záloha, aktivace a HTTP PASS. Bez nového schématu nebo změny členství. Rozšířená lokální zkouška s původním DOCX a syntetickým textem od doplňku po zpětné čtení 5/5 PASS bez přenosu mimo počítač.

Soukromá sestava 83bbc381 má v místním tools/list šest nástrojů včetně create_illustrated_draft a deklaraci openai/fileParams pro files. Shoda sestaveného kódu se zdrojem a potvrzení stejného commitu ve vydané verzi PASS. Ověřen úspěch vydání s MCP, pouze vlastník, aktualizovaný pokyn HTTP 200 a čtení existujícího konceptu přes připojený nástroj 5 obrázků bez chybějících míst PASS. Samostatný dotaz tools/list bez identity návštěvníka odmítnut 401. Stávající relace Codex stále nabízela původních pět nástrojů. Nové vyhledání nástroje v klientovi, předání reálné přílohy a produkční zápis přes telefon NOT RUN. Bez nových testovacích dat v produkci.

**Diagnostika po přejímce 21. 12.** · Marek a vývoj KIS, codex/kis-knihovna-mcp-diagnostika-10 v ep-nav-1219 nad 1f48e76e. Cíl ověřit nesoulad vydané verze, registrace a nabídky v chatu. Bez změn oprávnění a bez vytvoření článku. Zkontrolovat verzi, stav připojení, schéma, seznam a dostupnost příkazu, odlišit podporu souborů od jejich skutečného předání.

**Výsledek diagnostiky** · Mobilní hlášení potvrzeno v aktivním vlákně Codexu. Před obnovou pouze 5 nástrojů a starý popis textového uložení ve shodě s verzí 6, zatímco soukromá verze 7 v Sites byla aktivní, MCP zapnuté a správný účet připojen. V ChatGPT na webu otevřeno Pluginy → Spravovat → Trenérská knihovna → Spravovat aplikaci → Znovu načíst nástroje. ChatGPT potvrdil aktualizaci. V podrobnostech aplikace i v témže vlákně Codexu nyní 6 nástrojů včetně create_illustrated_draft s poli block, captions a files. Opětovné čtení přes MCP PASS, bez vytvoření či úpravy konceptu. Příčinou byl neaktuální katalog, důvod neprovedené automatické synchronizace není znám. Nebylo třeba měnit KIS, znovu vydávat Site nebo měnit oprávnění. Převzetí mobilním klientem a návrat skutečného uloženého konceptu s obrázky z telefonu dosud neověřeny.

**Přímá zkouška DOCX z Codexu 21. 12.** · PASS. Vlastník výslovně zadal vytvořit jeden nový soukromý koncept z původního Wordu s pěti diagramy přes MCP a zkontrolovat ho. Marek a vývoj KIS, codex/kis-knihovna-mcp-diagnostika-10 v ep-nav-1219. Použít stávající nástroj, zkontrolovat zdroj, počet, pořadí, pozice a načtení obrázků po uložení. Zachovat původní koncept. Bez vydání a změny oprávnění. Přenos z telefonu ověřit odděleně.

**Výsledek zkoušky** · Jedno volání `create_illustrated_draft` založilo nový neveřejný koncept. KIS potvrdil 5 obrázků, žádný chybějící. Zpětné čtení přes MCP po sjednocení mezer a číslování potvrdilo shodný název, úvod, všech 138 textových částí v pořadí podle DOCX a polohu všech pěti diagramů mezi odstavci. Třetí úroveň nadpisů je v editoru tučně. Přihlášený editor KIS obsahoval pět obrázků v textu s popisy a pět odpovídajících náhledů. Verze původního konceptu před a po zkoušce shodná. Bez publikování a bez nového nasazení. Doklad v [PR #666](https://github.com/KovoPraha/evidenceTreninku/pull/666). Mobilní aplikace NOT RUN.

**Společná přejímka na mobilu** · Ve vlákně s jedním původním DOCX nebo dvěma samostatnými obrázky vybrat @Trenérská knihovna a požádat o uložení jako nového soukromého konceptu včetně obrázků, počet a odkaz. Při nedostupnosti nástroje zkusit nové vlákno. Nezakládat textovou náhradu. Je-li příkaz dostupný, ale soubor chybí, znovu jej přiložit v chatu. Zkontrolovat počet a pořadí obrázků v náhledu. Při testu nepoužít rozpracovaný originál jako cíl změny. Bez publikování.

**Přejímka návrhu** · Na mobilu z existujícího vlákna předat jeden DOCX, zvlášť dva nahrané obrázky a zvlášť obrázek vytvořený v chatu. Ověřit přístup k vybraným souborům, počet a pořadí po novém načtení konceptu, shodu textu, absenci cizích příloh a zachování ručního vydání. Zdrojový Word nepřikládat k článku. Při chybném pořadí značek, cizí adrese, přesměrování, vypršení odkazu nebo nesouladu počtu zastavit zápis. Opakování téhož obsahu s novou dočasnou adresou nesmí založit druhý koncept.

## KIS-KNIHOVNA-08

20. 12. 2026 · [PR #657](https://github.com/KovoPraha/evidenceTreninku/pull/657) · KLUBOVÉ TESTOVÁNÍ · Pět původních diagramů a editor ověřeny v Chrome. Kontrola přes soukromý doplněk PASS. Telefon otevřený. Marek a vývoj KIS, codex/kis-knihovna-obrazky-08 v ep-nav-1219 nad 5910ff33. Zadána oprava konkrétního konceptu bez vydání a obecného postupu pro obrázky. Vlastník poté schválil nasazení obecné opravy po testech. Doklad v codex/kis-knihovna-657-release v ep-nav-1219.

Textový import i soukromý doplněk přenášejí jen text. Původní editor ignoruje obrázky ze schránky. U konkrétního konceptu ověřit shodu zdrojového DOCX, vložit pět původních diagramů, ověřit pořadí a zachování obsahu po uložení. Obecně umožnit doplnění z Wordu a schránky, zachovat oprávnění, sanitaci, soukromé soubory, limit velikosti a verzování. Otestovat výpadek nahrávání, neplatný obsah a duplicity. Bez publikace článku.

**Výsledek opravy dat** · V přihlášeném editoru původně žádný obrázek ani soubor, pouze pět samostatných tučných značek. V příslušném dokumentu pět shodných ilustrací. Doplněny původní obrázky, popisky a alternativní texty do téhož neveřejného konceptu. Po uložení a obnovení kontrola všech pěti pozic, přirozených rozměrů a shody ostatních neprázdných textových bloků PASS. Bez zveřejnění a změny publika.

**Obecná úprava** · Číslované značky [OBRÁZEK 1] až [OBRÁZEK 12] samostatně na řádku, včetně původních tučných variant. Pole Obrázky do textu přiřadí vybrané obrázky podle čísla značky. U DOCX se vyžaduje souvislá řada od jedničky a přesná shoda počtu. Načítá se pořadí odkazů v těle dokumentu. Původní Word se nepřipojuje. Pro vložení samotného obrázku použít kurzor v editoru nebo výběr souboru. Titulek lze zadat jako text před značku a alternativní text upravit v poli. Uložit, zkontrolovat náhled a až pak vydat. Přílohy fungují nadále zvlášť. Žádné automatické stahování ze sítě. Privátní přenos KIS 1 zůstává textový a vrací počet obrázků a čísla nevyplněných míst bez obsahu příloh.

**Testy** · PHP 8.2, 36 testů / 874 asercí PASS. Syntetická SQLite, ochrana vydání, chybějící přenos, kontrola Word XML, formátů a externích cílů. PHPStan, styl, syntaxe JS, dokumentace a diff PASS. V původním DOCX lokálně rozpoznáno 5/5 obrázků ve správném pořadí. Přihlášený scénář s oddělenou testovací databází v Chrome PASS. Jeden obrázek pro dvě místa odmítnut, žádný soubor navíc. Dva obrázky v obráceném pořadí názvů souborů správně vloženy. Třetí obrázek přes samostatný soubor a zachování prvních dvou po obnovení PASS. Soukromý doplněk, verze 6 d684165d uložená bez nasazení, test výstupu a sestavení PASS. Před nasazením test fyzického telefonu a ostrá přejímka nového rozhraní NOT RUN.

**Vydání po souhlasu** · [Kontroly](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50653940668) na 0bd9c6cf PASS včetně obou verzí MariaDB. Shoda stromu po sloučení 72edb146 PASS. Samostatná simulace schránky v Node PASS pro vložení PNG, použití existující značky, sestavení požadavku a odmítnutí nepodporovaného souboru.

**Ověření po vydání** · [Provozní stav](CURRENT_STATE.md). Kontrola zálohy, aktivace a HTTP PASS. Shoda produkčního CSS a JS s otestovaným stromem PASS. Přihlášený Chrome v produkci načetl pole Obrázky do textu, výběr Wordu i všech pět diagramů v očekávaných rozměrech s alternativním textem. Soukromý doplněk po ověření přístupu pouze pro vlastníka přečetl tentýž koncept a vrátil 5 obrázků a žádná chybějící místa. Bez dalšího zápisu. Nový hromadný import ověřen v izolaci, v produkci se kvůli ověření neduplikoval obsah. Ostré vložení přes schránku a fyzický telefon NOT RUN. Převzetí na telefonu ověřit na novém soukromém konceptu se dvěma značkami, původním DOCX a náhledem před vydáním.

## KIS-KNIHOVNA-07

20. 12. 2026 · K PŘEJÍMCE · Čtení produkčních článků a vlastních konceptů PASS. Úprava z mobilního vlákna NOT RUN. Marek a vývoj KIS, codex/kis-knihovna-mcp-07 v ep-kb-07, navazuje na #654. Vlastník schválil i aktivaci v soukromém doplňku. Nahrazuje omezení druhé etapy v bodě 04.

Cílem je vyhledat osnovu rozcestníku, napsat podle ní díl a po vydání doplnit odkaz nebo opravit část textu. Z KIS číst aktuální vydané články a vlastní koncepty, vyloučit archiv, cizí koncepty a soubory. Úprava vydaného článku vytvoří navázaný koncept. Další změny míří přímo na vlastní koncept. Zachovat přílohy, formát, publikum a ruční pořadí. Žádné automatické vydání. Prověřit přístup, opakování, souběh, dlouhé texty a zachování obsahu na syntetických datech. Po CI chráněně nasadit, zapnout odděleně, ověřit čtení bez zásahu do skutečných článků.

**Provedení a provoz.** Soukromé nástroje search_library, read_library_article a edit_library_draft používají samostatně vypínatelný vstup do [služby KIS](../includes/library/editor_bridge.php). Text je podklad, žádný příkaz z článku nepředstavuje souhlas k uložení. Vyhledávání po deseti, čtení po 8 000 znacích nebo 80 úsecích. Změny vyžadují shodu verze, druhu cíle, indexu a původního textu. Při souběhu či existenci vlastního navázaného konceptu nejprve znovu načíst a porovnat. Bez migrace. Konfigurace přes configure-library-production na přesnou živou verzi. edit-on a ZAPNOUT-UPRAVY naváže přístup na ověřený účet a otisk existujícího klíče, edit-off a VYPNOUT-UPRAVY odebere čtení i úpravy a ponechá nové koncepty. draft-off odvolá obojí.

**Kontroly.** Lokální testy PHP 8.2 na syntetické SQLite PASS 34 testů a 842 asercí, včetně zachování obrázku, tabulky, odkazů a souběžných změn. Composer validace a kontrola dokumentace PASS. Soukromý Worker PASS pro pět nástrojů, ověření identity, parametrů a odmítnutí chybné odpovědi. PHPStan včetně pomocného souboru board-flag.php PASS. [CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50647602098) PASS 12/12 kontrol PR. Ověřen shodný strom 3cc3f8e8c15146c3a3c22e27aba3546de85f8da8 před a po sloučení 7740ee6e do 5910ff33.

**Postup v chatu.** Po napsání @ vybrat soukromou Trenérskou knihovnu. Vyhledat rozcestník podle názvu či textu kapitoly, zkontrolovat cílový název a číslo. Vyžádat návrh změny. Pro nový díl použít nový koncept. Po ručním vydání dílu vložit do rozcestníku odkaz na vydaný článek. Další změny rozcestníku směřovat na stejný koncept. Nakonec ověřit text, odkazy a publikum v KIS a ručně vydat.

**Příklad pro čtení** · „Najdi v knihovně kapitolu Navrhovaná struktura, načti rozcestník a porovnej ho s vydanými díly. Zatím nic neukládej.“

**Příklad pro úpravy** · „Ulož schválenou úpravu třetího bodu s odkazem na vydaný díl do navázaného konceptu rozcestníku. Vrať odkaz na koncept.“

**Výsledky 20. 12. 2026.** [PR #655](https://github.com/KovoPraha/evidenceTreninku/pull/655) v main. Doklad pro body 06 a 07 ve větvi codex/kis-knihovna-655-release v ep-nav-1219. Záloha, ověření migrací bez změny schématu, aktivace verze a HTTP smoke PASS. [První aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50649656159) FAIL před vzdálenou změnou. Oba dočasné vstupy z bodu 04 byly po předchozím vydání odebrány. Při další změně oprávnění znovu připravit dočasný název účtu a otisk nového klíče v chráněném prostředí a klíč jako tajnou proměnnou Sites. Nejprve draft-on, poté edit-on a nasazení odpovídající verze doplňku. Po ověření oba dočasné vstupy opět odebrat.

Opakování PASS včetně kontroly v novém procesu. Bez přidělení role. Ověřeno odstranění dočasných vstupů. Soukromý Worker 42ae79e1 verze 5, vlastník jako jediný uživatel a aktivní MCP potvrzeny. Přes HTTPS s nasazeným kódem Workeru spuštěným místně a simulovanou identitou Sites ověřeny přehled vydaných článků, načtení dílu a vyhledání i načtení cílové kapitoly ve vlastním konceptu. Anonymní požadavek bez oprávnění HTTP 404. V ostrých datech nebyl proveden zkušební zápis do článku.

**Zbývá** · Původní vlákno při kontrole nabízelo jen původní dva nástroje. Přímé volání nových nástrojů přes výběr doplňku na mobilu, potvrzení úpravy a ověření v KIS NOT RUN. Při nedostupnosti v rozpracované konverzaci ověřit v novém vlákně.

## KIS-KNIHOVNA-06

20. 12. 2026 · OVĚŘENO · Kroužek 1/5 až 5/5 i po obnovení katalogu, mobilní přejímka otevřená. Marek a vývoj KIS, codex/kis-knihovna-poradi-06 v ep-nav-1219 nad 6dc292e9. Vlastník následně výslovně schválil produkční nasazení s migrací a seřazení pěti dílů Cyklokroužku od prvního do pátého pouze v Kroužku. Zkontrolovat názvy před uložením a pořadí po novém načtení.

Šéfredaktor otevře ze sloupce úplný seznam vydaných článků ve skupině. Šipkami nebo obrácením seznamu připraví změnu a uloží ji pro všechny čtenáře dané skupiny. Musí jít obnovit řazení od nejnovějšího. Filtry pouze omezí zobrazené položky. Pořadí nesmí prozradit skupiny zamčených článků. Uložit samostatně v nové migraci včetně zálohovacího kontraktu. Ověřit více skupin, nové vydání, archiv, úplnost, ztrátu oprávnění, konflikt souběžných změn, desktop i mobilní šířku.

**Profily.** [Další běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50644877201/job/156273092615) prošel kontrolou záloh, selhal při porovnání prostředí. Oproti 6dc292e9 přidává migrace pouze kb_group_order a jeden zápis v evidenci migrací. Zohledněno v přesných rozdílech vůči třem historickým základnám (lékařské prohlídky a plánovač 41/20, docházka 40/19). Limity měření i ostatní podmínky beze změny.

**Příprava vydání.** [První CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50644358717/job/156271469257) FAIL. Kontrola příslušnosti tabulek migrací k záloze čte jednotlivé položky na samostatných řádcích. Lokálně zopakováno selhání pro kb_group_order. Upraven zápis šesti tabulek knihovny v EVIDENCE_TABLES bez změny jejich množiny, pořadí, testu nebo migrace. Lokální opakování včetně DeployWorkflowContractTest PASS, celkem 36 testů / 1030 asercí.

**Výsledek.** Pod články ve sloupci zvolit Upravit pořadí. Při řazení 5 až 1 použít Obrátit pořadí, zkontrolovat seznam a Uložit pořadí. Šipky přesouvají jednotlivé položky. Zrušit vrátí katalog bez zápisu. Volba Obnovit řazení od nejnovějšího odstraní ruční nastavení dané skupiny. Prázdné skupiny ani Pouze osnova nemají editor. Volba z filtrovaného katalogu vždy otevře celou skupinu.

Nová [migrace](../migrations/20261220163000_coach_library_order.php) přidává kb_group_order do vlastněných tabulek. Ruční pořadí obsahuje stabilní ID článků, nezařazené jsou na konci ve vzestupném pořadí ID. Čtení uplatní pořadí jen na viditelný průnik. Uložení kontroluje CSRF, aktéra a aktuální pověření v transakci, snímek verze, členství a úplnou permutaci. Záznam změny neobsahuje text článku. [Služba](../includes/library/order.php) · [Testy](../tests/Unit/CoachLibraryTest.php).

Lokálně PASS pro PHP 8.2, 21 testů a 494 asercí včetně knihovny, oprávnění, odmítnutí zastaralého pořadí a opakované migrace SQLite. PHPStan, styl osmi PHP souborů a syntaxe JavaScriptu PASS. Chrome na izolovaných syntetických datech 1280, 390 a 320 px PASS. Kroužek po obrácení a uložení 1 až 5, Závodní tým mladší stále 5 až 1. Šipka, Enter, neuložené změny a návrat k řazení od nejnovějšího ověřeny. **Ověření vydání 20. 12. 2026.** [PR #654](https://github.com/KovoPraha/evidenceTreninku/pull/654) a [CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50645821646) PASS 13/13, včetně obou verzí MariaDB. Shoda stromu af376440 a 417810da ověřena (2d9b75ccf5f55a6dd8167ddb8be4c2dde08650be). Produkční záloha, migrace, aktivace a HTTP smoke PASS. Obsah CSS a JS odpovídá vydání. Přihlášený Chrome v roli šéfredaktora PASS. Ověřeno přesně pět vydaných dílů v Kroužku, původně 5/5 až 1/5. Obráceno, zkontrolováno a uloženo. KIS potvrdil uložení a po novém načtení zůstaly stejné odkazy 1/5 až 5/5. Bez úprav textů nebo jiných skupin. Fyzický telefon a osobní přejímka NOT RUN.

## KIS-KNIHOVNA-05

20. 12. 2026 · HOTOVO · [PR #651](https://github.com/KovoPraha/evidenceTreninku/pull/651) sloučen po 13 úspěšných kontrolách. Marek a vývoj KIS, větev codex/kis-knihovna-grid-05 v ep-nav-1219 z 9846882a. Vlastník zadal úpravu výchozího katalogu, bez změny práv, editoru, importu nebo databáze. Následně schválil produkční vydání. Doklad codex/kis-knihovna-651-release v ep-nav-1219. Stav a doklad chráněného vydání jsou v [aktuálním přehledu](CURRENT_STATE.md). Nahrazuje dřívější zadání karet s náhledy.

Seskupit výsledek stávajícího vyhledávání podle publika KB_GROUPS. Zobrazit názvy skupin, součty po filtraci a odkazy na články s označením typu. Zachovat nejnovější vydání nahoře. Zrušit stránkování po dvanácti, které by rozdělovalo obsah skupin. Zamčené položky držet oddělené bez nové informace o publiku. Ověřit několik skupin u jednoho článku, úplnost, filtry, zámky, ovládání klávesnicí, mobilní i široký displej.

**Výsledky před předáním.** PHP 8.2, CoachLibraryTest PASS 11 testů / 178 asercí. Ověřen článek ve dvou skupinách, součty, více než 12 výsledků, skrytá metadata, zamčená osnova, filtry a prázdný výsledek. Kontrola stylu tří PHP souborů PASS.

Chrome a Playwright na místním syntetickém vzorku katalogu s 15 články PASS. Tři sloupce při 1280 px, dva při 768 px a jeden při 390 i 320 px. Bez vodorovného přesahu. Kliknutí sbalilo Kroužek, Enter jej znovu otevřel. Dotaz slalom vrátil jediný článek v Kroužku. Fyzické mobilní zařízení NOT RUN.

**Ověření vydání 20. 12. 2026.** [Testy PHP a MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50634867219) a ostatní kontroly PR PASS. Otestovaný commit 395070cd a sloučený commit 6dc292e9 mají shodný strom 9d0d31f1. Verze stylů coach-library.css?v=20261220 vrací HTTP 200 a je po bajtech shodná s vydáním. Nepřihlášený přístup HTTP 302 na login.php bez obsahu katalogu.

Přihlášený Chrome v pracovní pozici Trenér s oprávněním šéfredaktora PASS. Katalog ukázal jedinou neprázdnou skupinu Kroužek s pěti odkazy bez náhledů. Kliknutí seznam skrylo, počítadlo zůstalo viditelné a Enter vrátil všech pět odkazů. Při šířce 1536 px bez vodorovného přesahu. Více souběžných sloupců ověřeno na syntetických datech. Bez zásahu do článků, oprávnění nebo importu.

## KIS-KNIHOVNA-04

### Druhá etapa · Přímé uložení konceptu

20. 12. 2026 · K PŘEJÍMCE · Vlastník potvrdil viditelnost doplňku v mobilní aplikaci a schválil implementaci, nasazení i osobní aktivaci. Marek a vývoj KIS. Větev codex/kis-knihovna-propojeni-plan v ep-nav-1219, [PR #649](https://github.com/KovoPraha/evidenceTreninku/pull/649) nad 0e554e9f. Aktuální rozhodnutí nahrazuje omezení prvního pilotu níže.

Pouze výslovný pokyn k uložení hotového článku. Jediná nová operace create_library_draft. Soukromý server ověří vlastníka a odešle na pevný cíl pouze KIS 1. KIS ověří jednosměrný otisk samostatného klíče, shodu s účtem osobního importu a aktivní roli šéfredaktora a trenéra. Žádné čtení jiných článků, publikování, soubory ani úprava konceptu. Vrátit číslo konceptu a odkaz až po úspěšném zápisu. Ověřit shodné opakování, nesprávnou identitu, odvolání práv, neplatná metadata, soukromí i zachování ručního vložení. Po CI chráněné vydání, oddělená aktivace, zkouška přenosu, následně mobilní přejímka.

**Kontroly před vydáním.** PASS lokální PHP 8.2, CoachLibraryTest 10 testů / 155 asercí. Příjem vyžaduje POST bez cookies a původu z prohlížeče, pouze block. Identifikátor pro opakování určí server z normalizovaného obsahu. Nevrací text. Ověřit i zápis ze soukromého doplňku po nasazení, zůstat bez přístupu ke čtení knihovny.

**Provoz.** Chráněná akce configure-library-production na přesnou živou verzi. draft-on používá existující jedinečný účet importu ověřený přes KIS_LIBRARY_PILOT_LOGIN a KIS_LIBRARY_DRAFT_HASH (pouze otisk samostatného náhodného klíče). Kontrola oprávnění při každém požadavku. Pro odvolání samostatně draft-off s potvrzením VYPNOUT-KONCEPTY, bez změny ručního vkládání. Při rotaci vyměnit tajemství soukromého serveru i otisk a opakovat aktivaci. Při změně vlastníka importu nejprve odvolat strojové oprávnění.

**Doklad vydání** · codex/kis-knihovna-doklad-649 v ep-nav-1219. [PR #649](https://github.com/KovoPraha/evidenceTreninku/pull/649) sloučen do 9846882a. Git strom 58fa1f0c se shoduje s otestovaným 67b3474d. [Testy včetně MariaDB 10.3 a 11.4](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50628233881), [kvalita PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50628233882), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50628233852) a [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50628230347) PASS. Lokální kontrola stylu s konci řádků LF jako v Gitu PASS.

Soukromá verze 2 nahradila náhled ve stejném doplňku a zachovala samostatné volání náhledu. Vlastníkem je jediný povolený účet. Sites ověřuje identitu, služba při zápisu vyžaduje identifikátor uživatele a shodu ověřené adresy se soukromou konfigurací. Testy služby se simulovaným přenosem PASS včetně odlišné identity, přidaného pole, přesměrování zakázaného v požadavku, nesprávné odpovědi a nejistého výsledku. Živý náhled ze stávající relace Codexu potvrdil spárování vlastníka a neukládal.

**Produkční ověření 20. 12. 2026** · [Vydání a aktuální přepínače](CURRENT_STATE.md). Ověření konfigurace proběhlo v samostatném procesu na totožném vydání a nezaložilo žádné oprávnění trenéra. Dočasné vstupy aktivačního workflow byly po ověření odebrány. Privátní klíč je v tajném nastavení služby, KIS má otisk svázaný s dosavadním vlastníkem.

- PASS přes HTTPS proti produkčnímu KIS s kódem nasazeného doplňku spuštěným místně a simulovanými hlavičkami identity Sites. Soukromý syntetický článek se dvěma kapitolami, disciplínou, dvěma věkovými kategoriemi, štítky a odkazem. Dvakrát shodný vstup, stejný identifikátor konceptu. Bez publikování. Anonymní POST bez klíče vrací HTTP 404. Nepřihlášený odkaz na editor vrací HTTP 302 na přihlášení bez obsahu konceptu.
- První volání přes skutečný hostovaný nástroj FAIL. Verze 3 rozlišila chybu TypeError před potvrzením. Ve verzi 4 se požadavek při přesměrování zastaví v režimu manual. Přidán test odmítnutí přesměrování a znovu provedena kontrola sestavení. Při chybě se nevypisuje obsah požadavku ani přihlašovací údaje.
- PASS pro skutečný nástroj create_library_draft ve stejném vlákně Codexu. Dvě volání verze 4 přes ChatGPT Sites do produkčního KIS potvrdila shodné číslo jako původní vložení, soukromý stav a odkaz na editor. První vytvoření provedla místní kopie služby proti produkci. Hostovaná cesta ověřila opakované doručení. Přístup nadále pouze jedinému účtu. Starší popis doplňku v katalogu může popisovat jen náhled.
- NOT RUN pro přenos z fyzického telefonu a přihlášený editor.
- V existujícím mobilním chatu s hotovým článkem požádat o uložení poslední schválené verze jako soukromého konceptu do Trenérské knihovny. Ověřit skutečnou aktivitu create_library_draft, při výzvě zkontrolovat rozsah a potvrdit. Otevřít odkaz po přihlášení, ověřit autora, úplnost čísel, odkazy, osnovu, metadata a prázdné publikum. Nevydávat. Pokud klient ještě nabízí pouze náhled, obnovit chat a porovnat s novým vláknem. Při nejasném výsledku zkontrolovat vlastní koncepty a opakovat výhradně shodný blok.

### První etapa · Soukromá zkouška přenosu

20. 12. 2026 · K OVĚŘENÍ · Marek a vývoj KIS. [PR #649](https://github.com/KovoPraha/evidenceTreninku/pull/649), codex/kis-knihovna-propojeni-plan v ep-nav-1219. Vlastník schválil vytvoření soukromého doplňku pouze pro náhled. Samostatný zdroj u poskytovatele, mimo veřejný Git KIS. Jediná akce preview_library_article přijme výslovně vybraný text a vrátí název, kapitoly, kontrolní kód a informaci, že nevznikl koncept. Bez přístupu ke KIS, databáze nebo archivace v doplňku. Ověřit soukromí, funkci na umělém vzoru a odmítnutí zápisu. Osobní zkouška na telefonu následuje společně s vlastníkem.

**Výsledek první etapy 20. 12. 2026** · Soukromá verze 1 je uložená a nasazená v ChatGPT Sites. V KIS se mění pouze dokumentace ve větvi návrhu PR #649. Bez změny produkce KIS, oprávnění nebo mobilního importu.

- PASS lokálně v soukromém zdroji pro node scripts/test.mjs, build a validaci artefaktu. Zkouška ověřila jediný nástroj, český název a dvě kapitoly, počet odkazů, nový kód při opakování, ukázku KIS 1 s podkapitolou a odmítnutí chybějící identity, chybných dat, příliš velkého vstupu, dodatečných polí a akce pro zápis.
- PASS pro nasazení s MCP. Přístup jen pro účet vlastníka, bez skupin, dalších editorů a externích návštěvníků. Anonymní požadavek na výpis nástrojů vrací HTTP 401. Provozní záznamy potvrdily dva POST na /mcp s HTTP 200 při registraci. Správce doplňků potvrdil instalaci. To samo nedokládá volání náhledu z chatu.
- PASS pro skutečné volání ze stávající relace Codexu po zpřístupnění nástroje v dalším tahu. Výsledek se zkušebním článkem Zatáčka na dráze obsahoval obě kapitoly Příprava a Průběh, jeden odkaz, nový kontrolní kód a saved=false.
- FAIL pro ruční výběr ve stávajícím mobilním vlákně. Podle vlastníka nabídka přes @ ani + doplněk neukázala. Dostupnost ve všech mobilních chatech z toho nelze určit.
- NOT RUN pro automatický výběr na telefonu i pro web. Ve stejném vlákně odeslat jen syntetickou ukázku z úvodní stránky s výslovnou žádostí o použití nástroje. Ověřit aktivitu nástroje, nový kód a obě kapitoly. [Použití doplňků](https://help.openai.com/en/articles/20001256-plugins-in-chatgpt) připouští automatický výběr podle zadání. Při neúspěchu zkontrolovat doplněk v postranní nabídce stejného účtu a prostoru, porovnat stejné vlákno na webu a nový chat v telefonu. Zaznamenat výsledek bez obsahu konverzace, soukromých adres či identifikátorů.
- Text zpracovává doplněk v paměti. Historie chatu se řídí pravidly ChatGPT. Přenos do KIS vyžaduje samostatné rozhodnutí po zkoušce.

### KONCEPT · Osobní propojení pro nový koncept z vlákna

20. 12. 2026 · [Registr](WORK_PLAN_CURRENT.md#kis-knihovna-04) · Marek a vývoj KIS.
Větev codex/kis-knihovna-propojeni-plan v ep-nav-1219 z 0e554e9f. Vlastník znovu otevírá možnost MCP. Rozsah je posouzení proveditelnosti. Nasazení, přístupové údaje a reálný zápis nejsou součástí tohoto kroku.

**Cíl.** Ve vlákně s hotovým textem vybrat soukromý doplněk a požádat o uložení poslední schválené verze. Pouze při nejasnosti vyžádat výběr verze. Převod se řídí pravidly [pokynu KIS 1](../includes/library/intake_text.php). Potvrzení zápisu má předcházet přenosu. Odpověď po úspěchu obsahuje číslo konceptu a přímý odkaz do přihlášeného editoru. Publikování, výběr publika a přílohy zůstávají ruční.

**Ověřeno v kódu.** [Odložená varianta](https://github.com/KovoPraha/evidenceTreninku/pull/640) obsahuje [samostatný adaptér](https://github.com/KovoPraha/evidenceTreninku/blob/d36e77f671177be0a8d3b620915d9c1a34f77922/tools/library-mcp/server.py) a serverový příjem. Historická zkouška používala simulovanou identitu. Tato větev má starší zadání pro převod a jinou podobu formuláře. Nepřebírat ji celou. Vycházet z aktuálního [uložení konceptu](../includes/library/intake.php) a zachovat [soukromý formulář](../includes/library/intake_view.php).

**Varianty podle podkladů k 20. 12. 2026**

- [Vlastní externí server](https://help.openai.com/en/articles/12584461-connecting-custom-mcp-servers-in-chatgpt) má zdokumentované připojení na webu pro Business, Enterprise a Edu. Původní návrh potřebuje oddělené HTTPS a OAuth. [Nástroje pro zápis](https://developers.openai.com/api/docs/guides/custom-mcp-server) mohou fungovat bez funkce vyhledávání a čtení.
- [Osobní doplněk hostovaný v Sites](https://help.openai.com/en/articles/20001547-hosting-a-plugin-with-chatgpt-sites) je kandidát na jednodušší pilot bez samostatného provozu Pythonu. [Dostupnost doplňků](https://help.openai.com/en/articles/20001256-plugins-in-chatgpt) se liší podle aplikace a oprávnění. Přítomnost nástrojů Sites v prostředí neověřuje použití v konkrétní mobilní konverzaci.

**Rozsah schválené zkoušky bez propojení s KIS.** Soukromý doplněk s jedinou kontrolní akcí. Vstupem bude krátký smyšlený článek s dvěma kapitolami, diakritikou, tréninkovou dávkou a odkazem. Výstupem bude název, kapitoly a výslovná informace, že se nic neuložilo. Žádné klíče, volání KIS ani ukládání textu v doplňku. Vyzkoušet nejprve existující vlákno v telefonu, poté web a pro porovnání nové vlákno. Pokud konkrétní klient akci neumí, zachovat dosavadní ruční vložení.

**Podmínky případného zápisu.** Po úspěchu pilotu a samostatném souhlasu pouze create_library_draft. Ověřit konkrétní identitu doplňku i skutečná oprávnění vlastníka v KIS při každém požadavku. Přijmout jen hotový blok a identifikátor pro opakování. Server určí autora, žádné čtení knihovny, přepisování, publikování ani přenos diskuse. Technické přihlášení oddělit od relace v prohlížeči a umožnit jeho odvolání bez dopadu na ruční vložení. Bez identifikace způsobu přípravy u článků. Nepřidávat obsah ani tajemství do logů.

**Akceptace.** Opakování shodného bloku po výpadku vrátí stejný koncept. Zamítnout cizí identitu, odebrané pověření, vypnuté propojení, přidané publikum i pokyn k vydání. Úspěch hlásit až po potvrzení KIS. Při pochybnosti o výsledku nejprve ověřit koncepty. Zkontrolovat zachování názvu, čísel, kapitol, odkazů a soukromí v editoru.
Stav posouzení HOTOVO. Soukromá zkouška schválena a připravena výše. Původní návrh zápisu byl následně schválen v druhé etapě výše.

## KIS-KNIHOVNA-03

19. 12. 2026 · IMPLEMENTACE A KONTROLA HOTOVÁ · [Registr](WORK_PLAN_CURRENT.md#kis-knihovna-03) · Marek a vývoj KIS.
Vlastník zadal přesné rozšířené znění pod Kopírovat pokyn a nasazení. Větev codex/kis-pokyn-knihovna v ep-nav-1219 z 2a71e3ba.
Ponechat jediný [zdroj pokynu](../includes/library/intake_text.php) ve [stávajícím soukromém formuláři](../includes/library/intake_view.php). Zachovat zařazení, formát KIS 1 i přístup pouze pro pověřený účet. Bez změny oprávnění, konfigurace, statistik a dat.
Ověřit celé znění včetně šablony, voleb a konce pokynu, zkopírování na mobilní šířce, kontrolu přístupu a nasazení po CI. Navazuje na [doklad zapnutí](https://github.com/KovoPraha/evidenceTreninku/pull/644).
Lokálně PASS pro přesné znění 3456 znaků, 13 testů a 153 asercí, syntaxi a styl obou PHP souborů. Doplněný test vyplní šablonu a zkontroluje import včetně osnovy a prázdné formy.
Chrome 390 × 844 na syntetické MariaDB PASS. Simulace schránky ověřila přesný text při kliknutí i celý výběr při zamítnutí přístupu. Bez vodorovného přesahu. Fyzický telefon NOT RUN.

- [PR #647](https://github.com/KovoPraha/evidenceTreninku/pull/647) · 12/12 PASS. Kontrola shody stromu 41873028 s main 0e554e9f PASS. Doklad na codex/kis-pokyn-knihovna-doklad ve stejném worktree.
- [Linux PHP 8.2](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50543067457/job/155955069450) PASS 2682 testů, 64077 asercí, zvlášť 3 unixové testy a 45 asercí. MariaDB 10.3 a 11.4 PASS. Windows 8 přeskočených testů a 1 odchylka režimu souboru tréninkového bota 0600 pro POSIX, příslušná kontrola v Linuxu prošla.
- Nasazení viz [aktuální stav](CURRENT_STATE.md).

### Přejímka rozšířeného pokynu

V přihlášeném Chrome po vydání PASS. Soukromá záložka Vložit text zobrazila Kopírovat pokyn. Rozbalený Pokyn a vzor KIS 1 odpovídá schválenému textu délkou 3456 znaků, kontrolním součtem, začátkem, šablonou i koncem. Žádné přepsání schránky ani vytváření článků. Kopírování na fyzickém telefonu NOT RUN.

## KIS-KNIHOVNA-02

### Soukromé vložení textu · 19. 12. 2026

Vlastník schválil produkční nasazení ručního vložení textu pouze pro svůj účet. Marek a vývoj KIS, větev codex/kis-vlozit-text-20261219 v ep-kb-20261218 nad [dokladem pilotu #639](https://github.com/KovoPraha/evidenceTreninku/pull/639). Z širšího návrhu přebíráme jen práci s vloženým blokem, kontrolu, náhled a založení soukromého konceptu bez publika. Vlastník žádá, aby způsob přípravy textů zůstal soukromý. Žádné zveřejnění, strojové rozhraní, změna oprávnění nebo statistik. Aktivovat až po záloze a nasazení správné verze. V novém procesu ověřit účet, skutečnou pozici a pověření. U všech ostatních včetně dalšího šéfredaktora nesmí být dostupná záložka, postup ani akce. U vydaných článků žádné nové označení. Další krok je implementace provozního nastavení a revize kontrol.

- Součástí vydání je [soukromý formulář](../includes/library/intake_view.php), [převod bloku](../includes/library/intake_text.php) a [uložení](../includes/library/intake.php) přes stávající pravidla knihovny. Záložku, vzor i pomůcku pro kopírování obdrží pouze vlastník v pozici Trenér se skutečným pověřením. Obecné statické soubory se nemění. Zápis potvrzuje uživatel po náhledu, opakování téhož bloku vrátí stejný koncept. Audit neobsahuje znění ani externí zdroj.
- [Chráněná konfigurace](../.github/workflows/configure-library-production.yml) ověřuje nasazené SHA. Pro zapnutí paste-on s potvrzením ZAPNOUT-VLOZENI přijme jednorázově ověřený login přes prostředí production. [CLI](../.github/scripts/library-pilot.php) nesmí měnit žádnou roli. Při shodě s jediným aktivním účtem se nastaví KIS_LIBRARY_IMPORT_OWNER v soukromé konfiguraci po záloze. Nový proces ověří oprávnění všech trenérů a příklad převodu bez uložení. Poté odstranit dočasný vstup. Pro vypnutí jen této funkce použít paste-off a VYPNOUT-VLOZENI. Žádná změna schématu. Verze před vydáním je [0fdb96d9](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50460583161).

### Ověření a vydání 19. 12. 2026

- [PR #643](https://github.com/KovoPraha/evidenceTreninku/pull/643) sloučen po 12/12 kontrolách včetně CodeQL, PHPStan a [obou verzí MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50531241340). Zkontrolován shodný strom revize ba070974 a vydání 16473e6c. Doklad na větvi codex/kis-vlozit-text-doklad-20261219 ve worktree ep-kb-20261218.
- PASS lokálně 26 testů a 220 kontrol. Syntetická MariaDB a simulované relace. Vlastník má záložku i postup. Běžný trenér a druhý šéfredaktor nemají v HTML žádný odkaz, ovládací prvky ani pokyn, přímá adresa je nerozlišitelná od neplatné záložky. Náhled i zápis s platným CSRF odmítnuty pro oba cizí účty. Společné CSS a JS identické s původní verzí.
- PASS Chrome při šířce 390 px na místním formuláři. Kopie pokynu, ukázka, náhled, uložení a opakování se stejnou verzí, 2 kapitoly, 2 disciplíny, 2 věkové kategorie, prázdné publikum, bez vodorovného přesahu. Pomocný web pro ověření knihovny neobsahoval ikonu webu a službu upozornění. Bez testovacích dat v produkci.
- PASS oddělená simulace chráněné konfigurace včetně nesprávného vydání, chybějícího pověření, odmítnutí jiného šéfredaktora při opakování, vypnutí, zálohy a ověření v novém procesu. UAT na fyzickém telefonu NOT RUN.

### Produkce 19. 12. 2026 ve 21.04 SEČ

- PASS · [Vydání 16473e6c](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50532712776) po záloze, kontrole migrací a stávajících oprávnění. Bez importu kroužků. Chráněné [zapnutí](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50533399360) ověřilo shodu vydání, jednoznačnou aktivní identitu dodanou vlastníkem, pozici Trenér a stávající pověření. Uložení soukromé konfigurace po záloze. Po opětovném načtení právě jeden oprávněný účet, shodný s vlastníkem, žádné nové pověření. Ukázkový převod v paměti proběhl bez zápisu článku. Evidence otevření i času vypnuté. Dočasný vstup v prostředí production odstraněn a nepřítomnost zkontrolována. Úklid pomocných nástrojů PASS.
- PASS · Po zapnutí anonymní přístup do knihovny, soukromého formuláře a editoru vrací 302 na přihlášení. Přímý přístup k interním souborům odmítnut HTTP 403. Oba veřejné soubory knihovny jsou bajtově shodné s předchozím vydáním. Žádné přímé propojení součástí tohoto vydání.
- NOT RUN · Reálná přihlášená přejímka na fyzickém telefonu. Vlastník otevře Trenér → Tréninky → Trenérská knihovna → Vložit text, zkopíruje pokyn, vloží připravený blok, zkontroluje náhled a uloží koncept. Vydání je samostatný krok.
