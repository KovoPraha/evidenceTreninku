# KIS-UX-02

21. 12. 2026 · Marek a vývoj KIS · NASAZENO / NÁVRAT FILTRŮ OVĚŘEN / LIDSKÁ PŘEJÍMKA OTEVŘENA · codex/kis-ux-overeni-20261221 v evidencePavel-ux-20261221. Navazuje na [#663](RESULTS.md), [#660](../../UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) a sdílenou realizaci [#667](https://github.com/KovoPraha/evidenceTreninku/pull/667). Vlastník schválil realizaci, testování, zápis výsledků a koordinaci. Společné vydání s KIS-CESTY-02 a následné kontroly jsou v závěru.

V pořadí ověřit úplnost finančních úkolů, nákup kroužků a zboží, rezervace sportovišť, odpovědi rodiče a závodníka, provozní obsluhu a měření. Zachovat oprávnění a předchozí měsíční plány. Podmínkou je izolovaná databáze, místní prohlížeč a následně samostatná lidská přejímka podle scénářů obou auditů.

## Rozdělení práce

Základ d6d4f0f9 přebíráme přímo z #667, abychom nezdvojili dvě implementace. Původní codex/kis-ux-etapy-20261221 nezahrnovat do vydání. V prototypu prošla E1 (112 testů, 4 312 kontrol) i nákup dvou dětí v Chromium. Statická kontrola odkazu v E2 selhala v 1 ze 70 testů. Výsledky dále patří společné verzi. Další krok je ověření a doplnění finanční fronty pro placené lekce bez objednávky.

## E1

PASS · společná fronta #667, SQLite 2 testy a 25 kontrol včetně 199/200/201/2 000, stránkování, čekací listiny, vázané objednávky, opakování a ztráty role. Doplněna evidence celé přijaté platby samostatné individuální lekce s referencí, kontrolou částky pod zámkem a auditem, bez vystavení nového předpisu. V místní MariaDB opraven konflikt porovnání jmen. Chromium 390 px otevřelo hospodáři přes číslo rezervace právě jeden formulář. Produkční úhrada NOT RUN.

## E2

Chromium PASS na místním demu v 390 px. Katalog skladem → host, dvě položky za 498 Kč, nula odmítnuta. Přihláška vrací stejnou variantu, tři kroky a návrat zachovají adresu. Sourozenci A a B v košíku za 498 Kč. Nový test tests/Support/KisJourneys.cjs neodesílá objednávku. V PHP regresi 1 ze 105 selhal na textu vyhledávání, po doplnění zástupného textu UxJourneyWiringTest PASS 2 / 20. Celá regrese bude zopakována.

## E3

FAIL → PASS · společné rezervace vracely 500, protože popis stavu byl funkcí jiné stránky. Po opravě Chromium ověřilo posilovnu (i s kódem gym_ux), dvě rezervace dráhy, splatnost a detail objednávky 250 Kč. Zápisy dráhy kontrolují kontext, storno lekce ověřuje i původní stav a úhradu v UPDATE. U uhrazené lekce vede odkaz na řešení s klubem, peníze se nevracejí automaticky. PHPUnit 40 / 487 PASS.

## E4

PASS · rodič s filtrem dítěte i závodník přešli na vlastní existující odpověď s revizí. V prázdném měsíci zůstává další měsíc. Původně odkaz na vypnutou nástěnku vedl na 503, nyní zmizí u obou rolí. Neznámé dítě nepředstírá prázdný program. PHPUnit 41 / 509 včetně změny odpovědi v souběhu. Bez zásahu do měsíčního plánování nebo skutečné docházky.

## E5

Místní průchod 11 pozic, 59 otevření ve dvou šířkách. Čtyři přímé pokusy o vypnutou nástěnku skončily 403 podle nastavení. FAIL → PASS · trenérovi selhalo řazení přes alias agregace (MariaDB 1247), nyní přímý výraz. Štítek přepínání pozic přesahoval na 488 px a akce lekce na 450 px při šířce 390 px, po zalomení zůstávají uvnitř okna. Chromium PASS pro detail lekce i dohledání ve financích, povinný doklad a potvrzení. Formulář úhrady patří na záložku plateb vedle objednávek. Přijetí či zamítnutí rezervace nehlásí úspěch při nulovém počtu změn.

## E6

Výsledky místní zkoušky na syntetických datech. První měření proběhlo nad rozpracovaným #667 s opravami #669, před sjednocením s main. Měřeno vždy první otevření a dalších 20 opakování. Medián vychází z prostředních dvou hodnot, p95 je 19. hodnota po seřazení.

| Měření | První | Medián dalších 20 | p95 |
| --- | ---: | ---: | ---: |
| SQLite, 200 objednávek, dva finanční úkoly | 1,47 ms | 1,07 ms | 3,98 ms |
| SQLite, 2 000 objednávek, dva finanční úkoly | 4,50 ms | 4,88 ms | 16,41 ms |
| SQLite, 200 objednávek, první stránka všech | 2,18 ms | 2,34 ms | 13,47 ms |
| SQLite, 2 000 objednávek, první stránka všech | 28,77 ms | 15,34 ms | 21,69 ms |
| Chromium, finance 390 px, demo MariaDB | 888 ms | 789,5 ms | 1 045 ms |
| Chromium, finance 1 366 px, demo MariaDB | 688 ms | 811 ms | 1 063 ms |

SQLite měří volání shopOrderQueue včetně souhrnu na datech [regresního testu](../../../tests/Integration/CustomerJourneyTest.php). Prohlížeč měří navigaci po použitelné vyhledávací pole v hlavní části stránky, včetně načtení. Jde o malou samostatnou databázi, prohlížeč blokuje zdroje mimo localhost. Doba hledání člověkem, produkční zátěž a dopad na dokončené objednávky dosud nejsou změřené.

### Opakování

[Kontrola prohlížečem](../../../tests/Support/KisJourneys.cjs) vyžaduje Node, Playwright a izolovanou instalaci s účty LOCALHOST. APP_BASE_URL musí mířit na 127.0.0.1, KIS_UX_CHROMIUM na místní spustitelný soubor, KIS_UX_SEED na soukromý výstup s přihlášeními a KIS_UX_FIXTURE musí být LOCALHOST-NEPLATIT. Příkaz `node tests/Support/KisJourneys.cjs` mění obsah testovacího košíku a aktivní pracovní pozici. Předpokládá demo s prvním zbožím po 249 Kč, kroužkem a variantou 5 po 249 Kč, dvěma dětmi A a B, budoucím tréninkem pro A, vypnutou nástěnkou, prázdným lednem 2027, dvěma rezervacemi dráhy (jedna objednávka 250 Kč) a potvrzenou neuhrazenou rezervací posilovny #1 za 250 Kč v následujících 14 dnech. Pro pozdější opakování posunout data scénáře společně s daty ukázky. Neodesílá objednávku ani platbu.

### Lidská přejímka · NOT RUN

Každý účastník začne bez nápovědy. U každého úkolu zaznamenat zařízení, čas, počet návratů, potřebnou pomoc, výsledek, případnou záměnu a hodnocení snadnosti 1–5. Měřit odděleně čekání na ověření účtu. Kritériem je alespoň 90 % dokončených úkolů bez pomoci a žádná záměna dítěte, období, ceny či úhrady.

| Role | Úkol a kritérium |
| --- | --- |
| Nový a vracející se rodič | Najít kroužek do 30 s, zkontrolovat vybranou variantu, vrátit se k adrese, ověřit cenu pro dvě děti a rozeznat objednávku od aktivace. |
| Rodič závodníka | Do 20 s najít změnu pro správné dítě. Ve dvou oknech vyzkoušet ochranu rozpracované odpovědi. |
| Závodník | Do 10 s potvrdit trénink. Zkontrolovat pokyny a odlišit odpověď od skutečné docházky. |
| Návštěvník sportoviště | Do 30 s vysvětlit zbývající krok u lekce, pořadníku, sdílené dráhy a celého oválu. Dohledat splatnost a postup storna. |
| Kupující zboží | Vybrat dostupnou velikost a před odesláním správně uvést konečnou cenu dvou kusů s dopravou. |
| Hospodář a registrář | Najít nejstarší výjimku do 30 s. Do minuty vysvětlit blokaci účasti zaplaceného dítěte se shodným kontaktem sourozence. |
| Trenér, správce a výdej | Rozlišit jedno obsazené místo a dvě čekající osoby, ověřit přesun po stornu, přejít z filtru do editoru a po výdeji zpět. |

Pro další pozice použít [scénáře všech 11 pozic](RESULTS.md#všech-jedenáct-pracovních-pozic). Fyzický telefon, živé platby, vratky, odeslání oznámení a uživatelská přejímka zůstávají NOT RUN. Technické vydání je popsáno níže.

### Společná revize

[PR #669](https://github.com/KovoPraha/evidenceTreninku/pull/669) · větev codex/kis-ux-overeni-20261221. Po sloučení #667 a #670 převzat main f8161d19. Ponechána novější přímá odpověď a podmíněná nástěnka z #667, doplněn stav bez tréninků a kontrola výběru dítěte. Znovu PASS celý KisJourneys.cjs nad vzniklou kombinací, 390 px, lokální MariaDB 10.4.32. Aktualizovány kontrolní součty dvou cíleně změněných šablon při zachování testů původního načtení stylů. Dokumentace 80 řádků, 7 278 odkazů a žádná chyba.

První širší běh na Windows před sjednocením s main měl 5 selhání z 2 712 testů, 8 přeskočených. Vedle opraveného rozsahu CURRENT šlo o vynucenou lokální URL, nedostupnou funkci OPcache a dva testy práv souborů. První CI #669 nad rozpracovaným #667 selhalo také na formátu, PHPStan a kontrolních součtech. Rozhodující je nová [kontrola spojeného PR](https://github.com/KovoPraha/evidenceTreninku/pull/669/checks). Sloučení a produkční vydání tohoto doplňku NOT RUN.

Po přesměrování PR na main doplněna kontrola vyhledání přes #1, odmítnutí #1x a dokladu tvořeného mezerami. V místní MariaDB 10.4.32 se stejnou službou a dvěma dočasnými tabulkami PASS · první potvrzení změnilo rezervaci, druhé nic nezměnilo, jeden záznam v historii a prázdná fronta. V nové relaci původní zkušební rezervace stále neuhrazená. Lokální kontrola stylu 12 PHP souborů PASS, git diff --check PASS.

### Předání #669 před sloučením

21. 12. 2026 · [revize f1a922a1](https://github.com/KovoPraha/evidenceTreninku/commit/f1a922a1f1b4f4fdfaf1ad15bedc45418cb7945e) na větvi codex/kis-ux-overeni-20261221 nad main f8161d19. Push a [návrh PR #669](https://github.com/KovoPraha/evidenceTreninku/pull/669) PASS. Po této revizi následuje pouze zápis dokladu. Před sloučením zkontrolovat kontroly posledního commitu. Prototyp z jiné větve nepřidávat.

- GitHub CI PASS 18/18. [PHPUnit a integrační testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426219) zahrnují 2 716 testů / 65 106 ověření, samostatně tři testy unixových oprávnění / 45 ověření a obě verze MariaDB 10.3 a 11.4. [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426422) PASS.
- Obě verze MariaDB s prohlížečem PASS pro [rodinu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426405), [kalendář](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426222) i [pracovní plochy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426283). [Dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426288) a CodeQL PASS.
- Místní výběr 190/191 PASS, kvůli nenačtenému OPcache jeden FAIL. Opakování celého GlobalFunctionAvailabilityTest s rozšířením pro jediný proces PASS 3/3 a 13 ověření. Samostatně CustomerJourneyTest po přidání kontrol PASS 2/2 a 28 ověření. Testovací servery zastaveny. Bez změny instalace PHP.
- V okamžiku předání byly pro #669 otevřené revize, sloučení, řízené vydání a lidská přejímka. Stav #667 a #670 je oddělený. Bez nového importu, přepnutí rolí uživatelům, automatického párování nebo ostré transakce.

## Vydání PR #669

Doklad vydání #669 · [PR #671](https://github.com/KovoPraha/evidenceTreninku/pull/671) do main převzal přehledy z #668. Sloučeno jako 306abf20 před opravou návratu filtrů.

21. 12. 2026 · Marek a vývoj KIS · codex/kis-ux-669-vydani-20261221, evidencePavel-ux-20261221. Vlastník výslovně schválil sloučení #669 do main, produkční nasazení, následnou kontrolu a předání. Vydání zahrnuje #667 a #670. Závisí na zelených kontrolách přesné revize a chráněném postupu včetně zálohy. Bez importů, změn přepínačů, živých nákupů či schválení lidské přejímky. Prověřit veřejné průchody i ochranu neveřejných stránek, dostupné přihlášené průchody oddělit od simulací. Při chybě zastavit, vyhodnotit fázi vydání a rozsah dopadu. Aktuální stav patří do [CURRENT](../../CURRENT_STATE.md).

Vlastník schválil vydání #669. Po 18/18 kontrolách d9e619d5 nad f8161d19 zvoleno jediné vydání včetně #667 a #670, bez souběžného nasazení nebo změny nastavení. Další krok je sloučení a ověření main.

Sloučeno jako e5dae9fc. Strom Git přesně odpovídá d9e619d5, proti poslednímu vydání c899f8e6 nepřibyla žádná migrace. Koordinace se souběžnou správou větví a v diskusi #667. Další krok je dokončit kontroly a nasadit přes chráněný workflow.


### Výchozí stav a rozsah kontroly

- [Ověření vazeb před nasazením](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792978055) PASS. Běžela verze `c899f8e6`, vydání 50698932198, bez schválení UAT. Účetní vazby 14 kontrol a sklad v pořádku. [Databázová pravidla](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50793147445) PASS 16/16 bez porušení.
- Prohlížeč Chromium použil veřejnou produkci na kis.kovopraha.cz. Povolené jsou pouze požadavky GET na stejný server. Cizí domény a odeslání formulářů jsou blokované. Zadávané hodnoty jsou smyšlené a zůstanou v prohlížeči. Tímto postupem se neověří služby dopravců, externí zdroje, odeslání objednávky ani platba.
- Přihlášené průchody s testovacími účty patří k místnímu ověření. V dostupném Chrome nebylo přihlášení do KIS. Okno produkční přejímky již skončilo, pro vydání se neprodlužuje. Provedeny veřejné průchody, přesměrování na přihlášení a serverové kontroly bez vytváření přístupů či změny rolí.

Main e5dae9fc PASS pro [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792553240) na obou MariaDB včetně opravy #670, [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792553137), [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792553172) a [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50792552713). Spuštěno [vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50795091473) totožné revize. Po aktivaci ověřit verzi, účetní vazby, sklad, databázová pravidla a průchody v prohlížeči.

[Aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50795091473) e5dae9fc dokončena 21. 12. 2026 ve 13.01 SEČ. PASS včetně ověření zálohy, shody variabilních symbolů, indexu, přístupu Správce systému před i po aktivaci, ochrany klíče a HTTP kontroly. Založení produktů přeskočeno. Veřejné soubory journeys.css, journey-steps.js a journey-catalog.js přes HTTP 200 po sjednocení konců řádků přesně odpovídají sloučené verzi. Pokračuje ověření produkce.

[Ověření po vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50796179942) PASS. Server hlásí e5dae9fc8f703f8de57b959824d96290cc1776a6 z běhu 50795091473, bez schválení UAT. Účetní vazby 14 kontrol, sklad i [databázová pravidla](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50796737865) 16/16 opět bez nálezu. Veřejné scénáře 12/12 po opravě výběru odkazu v testu a přesměrování 19/19 PASS. Dodatečný scénář změny skupiny FAIL, vrací se celý seznam. Opravu ověřit odděleně, další vydání není součástí souhlasu s #669.

### Výsledek na produkci dne 21. 12. 2026

Opakování přihlášených scénářů po nasazení ve 13.14 SEČ · PASS v izolovaném demu na MariaDB 10.4.32 a Chromium. Aplikační soubory v revizi 3f563f03 jsou shodné s vydáním e5dae9fc. [KisJourneys](../../../tests/Support/KisJourneys.cjs) prošel pro hosta, rodinu, košík, posilovnu, dráhu, objednávku, rodiče, prázdný měsíc, závodníka, detail trenéra a finanční kontroly. Použity pouze lokální účty a syntetická data. Po kontrole oba dočasné servery zastaveny.

Údaj release na serveru nese čas 13.00.20 SEČ, krok aktivace na GitHubu doběhl ve 13.01.21 SEČ. U veřejných scénářů se kontrolovalo i vodorovné přetékání. Při šířkách 390 a 1 366 px nebyl zaznamenán přesah stránky, chyba JavaScriptu ani odpověď vlastního serveru s chybou 4xx nebo 5xx.

| Scénář | Výsledek |
| --- | --- |
| Úvod, posilovna, velodrom a veřejné jízdy | PASS na obou šířkách. Odkazy na obě sportoviště, dostupnost termínů a rozlišení sdílených jízd. |
| Kroužek | PASS na obou šířkách. Prázdný výsledek, reset, rozbalení variant, blokace neúplného formuláře, tři kroky, nezaškrtnutý souhlas, zachovaná adresa po kroku zpět. Odkaz „Zpět na vybraný termín“ míří na odpovídající variantu. První dva pokusy testu nenalezly relativní odkaz, po rozbalení a zohlednění absolutní URL průchod prošel. |
| E-shop | PASS na obou šířkách. Hledání a velikosti v katalogu, kategorie Knihy, detail, rychlý nákup, dva kusy po 450 Kč s předáním za 0 Kč dávají 900 Kč. Nulové množství zobrazí výzvu k opravě. |
| Ochrana neveřejných stránek | PASS bez přihlášení. Všech šest změněných neveřejných stránek zákazníka a sportovce a všech třináct změněných stránek obsluhy skončilo u přihlášení s polem pro heslo. Kontrola nepokrývá oprávnění po přihlášení. |
| Změnit skupinu | FAIL při 390 px. Vybrat den a název, rozbalit jedinou skupinu, otevřít přihlášku a zvolit „Změnit skupinu“. Namísto jednoho výsledku se vrátilo všech 26. Po první změně fragmentu URL prohlížeč převede odkaz na absolutní a výběr podle začátku relativní cesty jej při dalších změnách přeskočí. |

V posledním průchodu kroužky bylo načtení nabídky po událost load přibližně 5,4 a 6,6 s, z toho čekání na první bajt odpovědi 1,4 a 1,7 s. Jde o dvě orientační pozorování s blokovanými externími zdroji. Rychlost podle skutečných návštěv a čas do dokončení úkolu ještě ověřit.

Z nálezu při vydání #669 vzniklo KIS-UX-03. Při změnách filtru zachovat den, věk a hledaný text jen ve fragmentu URL, po resetu je odstranit. Ověřit více změn, návrat a reset v Chromium. Vlastníkem je vývoj KIS pro Marka. Důkaz o vydání #669 se předává samostatně, bez dalšího zásahu do produkce. Přihlášená produkční přejímka, skutečné transakce, odeslání zpráv, fyzické telefony a časování s lidmi zůstávají NOT RUN.

## KIS-UX-03

21. 12. 2026 · Marek a vývoj KIS · NASAZENO · [PR #672](https://github.com/KovoPraha/evidenceTreninku/pull/672) · codex/kis-ux-669-filtry-20261221 v evidencePavel-ux-20261221. Navazuje na [doklad #671](https://github.com/KovoPraha/evidenceTreninku/pull/671) a souhlas s realizací uživatelských cest. Rozsah je oprava přenosu filtrů do již existujících odkazů na přihlášku, prohlížečový test a dokumentace. Původní návrh nezahrnoval vydání. Pozdější souhlas a výsledky jsou níže. Zachovat přesný výběr původních odkazů před prvním nastavením fragmentu. Není třeba měnit serverovou logiku, ukládat údaje do účtu ani rozšiřovat výběr o libovolné adresy. Ověřit neúspěch před opravou a úspěch po ní pro opakovanou změnu, návrat, správné ID varianty a reset.

### Kontrola opravy

- FAIL před opravou na verzi e5dae9fc. Při dalším výběru dne se po návratu očekávala hodnota 1, prohlížeč dostal prázdnou hodnotu. Na produkci se z jedné skupiny stalo 26.
- PASS po opravě na obou šířkách 390 a 1 366 px. [Test pro Chromium](../../../tests/Support/ClubFiltersBrowser.cjs) spustit příkazem `node tests/Support/ClubFiltersBrowser.cjs` s dostupným Playwrightem. Lze použít PLAYWRIGHT_MODULE a KIS_UX_CHROMIUM pro cestu k modulu a prohlížeči. Test načítá oba skutečné skripty včetně přihlášky, stránky a odkazy dodává z paměti. Ověří změny dne, věku a názvu včetně diakritiky a znaku &, obě varianty, návrat a reset.
- PASS i na skutečné veřejné nabídce v prohlížeči s lokálně nahrazeným skriptem. Na obou šířkách po návratu zůstala jedna vybraná skupina se správným dnem i názvem, reset opět ukázal všech 26. Změna proběhla pouze v paměti testovacího prohlížeče.
- PASS PHP syntaxe a ShopStorefrontWiringTest, 4 testy a 49 ověření. Oprava původně navazovala na doklad #671. Po jeho sloučení ověřena proti main.

### Vydání PR #672

Předání na GitHubu · [návrh PR #674](https://github.com/KovoPraha/evidenceTreninku/pull/674) do main. První revize 0bc07420 prošla 12/12 kontrolami. Převzaty souběžné přehledy a historické odkazy z #673, kontrola dokumentace PASS. Návrh doplňuje pouze doklad, bez opakovaného vydání.

21. 12. 2026 · Marek a vývoj KIS · codex/kis-ux-672-vydani-20261221 v evidencePavel-ux-20261221. Schválené sloučení #671 a #672 a nasazení opravy. Před vydáním ověřit čistý rozdíl, zelené kontroly výsledné revize a připravit zálohu. Přijmout po kontrole skutečné verze serveru, účetních a databázových pravidel, návratu z přihlášky a resetu při 390 i 1 366 px. Bez importů, reálných objednávek nebo změn UAT. Při chybě zastavit a posoudit stav aktivace před dalším krokem. Provozní stav sleduje [CURRENT](../../CURRENT_STATE.md).

Vlastník schválil přijetí dokladu #671 a opravy #672 v tomto pořadí. Podklad #671 obsahuje pouze dokumentaci. Pro zachování společné historie obou větví upřednostnit spojení #671 se zachováním commitů a poté zkontrolovat změny #672 proti main. Jediné chráněné vydání až pro výslednou revizi. Před změnou cíle CI PASS 12/12 a 7/7, lokální test návratu a resetu PASS na obou šířkách.

[Doklad #671](https://github.com/KovoPraha/evidenceTreninku/pull/671) sloučen jako 306abf20. GitHub pro tento cíl odmítl spojovací commit, použit squash. Po přesměrování #672 na main sjednoceno šest dokumentů po ověření shody stromu 306abf20 s aa406470. Nová revize b8df1718 je obsahově totožná s 4998ef57. Čeká na CI. [Výchozí stav](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50802727169) na serveru e5dae9fc, 14 účetních kontrol a sklad PASS. [Pravidla databáze](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50802904960) PASS 16/16. Před změnou návrat z jedné skupiny na všech 26 potvrzen v obou šířkách.

[#672](https://github.com/KovoPraha/evidenceTreninku/pull/672) po změně cíle [PASS 12/12](https://github.com/KovoPraha/evidenceTreninku/pull/672/checks), sloučeno do main jako aaba0d12. Strom shodný s b8df1718. Proti produkční revizi e5dae9fc se mimo dokumentaci mění jen skript na stránce kroužků a přibývá samostatný test. Bez změny migrací. Před nasazením ověřit [testy main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50805183384) a ostatní kontroly.

Main aaba0d12 PASS pro [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50805183384) včetně MariaDB 10.3 i 11.4, [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50805183283), [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50805182173) a [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50805183144). Znovu ověřena shoda main a absence jiného vydání. Zahájeno [vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50806893943) bez importu a schválení UAT. Další krok je ověření aktivace na serveru.

[Vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50806893943) PASS včetně ověření zálohy, shody variabilních symbolů, indexu, přístupu Správce systému před i po aktivaci, ochrany klíče a HTTP kontroly. Import přeskočen. [Server](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50808103270) potvrdil aaba0d12, 14 účetních kontrol a sklad PASS bez schválení UAT. Živý návrat, změna varianty i reset PASS při 390 i 1 366 px. Zbývá uzavřít širší ověření.

[Databázová pravidla](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50808250158) po vydání PASS 16/16. Vedle opraveného návratu filtrů úspěšně prošlo všech 12 veřejných scénářů a 19 přesměrování na přihlášení. Na místním demu opakovaně PASS pro zákazníka, rodiče, závodníka, trenéra a hospodáře. Koordinace vydání ukončena. Lidská přejímka otevřená, došetřit kolísání doby načtení obrázků.

### KIS-UX-03 · Výsledky po aktivaci

Produkce kis.kovopraha.cz vrátila revizi `aaba0d12fed579455d1a2c94c327c712651e1f58`, běh 50806893943 s časem sestavení vydání 14.09.18 SEČ. Aktivace dokončena ve 14.10.16 SEČ. Skript v živé stránce kroužků, soubory journey-steps.js, journey-catalog.js a journeys.css odpovídají obsahu této revize po sjednocení konců řádků. V prohlížeči nebyl skript nahrazen. Povolené byly jen požadavky GET na stejnou doménu. Služby mimo KIS nebyly součástí ověření.

**Opakovatelný průchod v Chromium** při šířkách 390 a 1 366 px. Z otevřené skupiny převzít den a nejnižší nabízený věk. Zadat neexistující text, pak jej změnit na název skupiny. Otevřít druhou variantu, ověřit identifikátory a zvolit „Změnit skupinu“. Po návratu vymazat filtry, otevřít první variantu a vrátit se znovu.

| Stav | 390 px | 1 366 px |
| --- | --- | --- |
| Před vydáním po návratu | FAIL, 26 místo 1 | FAIL, 26 místo 1 |
| Po vydání se zvolenými filtry | PASS, 1 z 26 | PASS, 1 z 26 |
| Po resetu a návratu přes jinou variantu | PASS, všech 26 | PASS, všech 26 |

V obou průchodech se zachoval správný produkt a odlišné ID obou variant. Den, věk a hledaný text se přenesly ve fragmentu odkazu. Dotaz přihlášky obsahoval jen identifikátory, cílový seznam neměl parametry dotazu. Po resetu zůstala pole prázdná. Bez vodorovného přesahu, JS výjimek a chyb 4xx nebo 5xx.

**Další ověření po vydání**

- PASS 12/12 ve veřejné části. Na obou šířkách úvod, nabídka a tři kroky přihlášky včetně neúplných údajů, zachování adresy a návratu na zvolený termín, e-shop s přepočtem dvou knih na 900 Kč a odmítnutím nuly, kalendáře posilovny i velodromu a sdílené jízdy.
- PASS 19/19 bez přihlášení. Stejná sada šesti zákaznických a třinácti obslužných stránek jako u #669 vedla k přihlášení. Celá širší kontrola měla 41 načtení stránek bez zachycené chyby.
- PASS [KisJourneys](../../../tests/Support/KisJourneys.cjs) na izolované kopii aplikace odpovídající aaba0d12. Host, zákazník a košík, sportoviště a objednávka, rodič a závodník včetně prázdného měsíce, detail trenéra a kontroly plateb hospodáře. Dočasné servery zastaveny.
- NOT RUN skutečné nákupy, platby, oznámení, produkční přihlášení uživatelů, fyzické telefony a lidské časování. Pro tyto průchody platí [scénáře přejímky](#lidská-přejímka--not-run).

**Rychlost nabídky** zůstává podnětem k samostatnému měření. Před vydáním jeden pokus na desktopu překročil limit 18 s. Opakování dokončilo zpracování dokumentu za 4,8 s a načtení stránky za 34,0 s. Mezi posledními dobíhaly obrázky. Po vydání trvalo úvodní načtení v cíleném testu 5,3 a 10,2 s, v širší kontrole 4,5 a 6,7 s v pořadí mobilní a desktopové šířky. Jde o jednotlivé průchody bez mezipaměti. Z rozdílu nelze usuzovat na zrychlení vlivem opravy. Při dalším měření oddělit čekání na odpověď serveru, čas do použitelného filtru a stažení obrázků.

## KIS-UX-04

21. 12. 2026 · Marek a vývoj KIS · codex/kis-ux-obrazky-20261221 v evidencePavel-ux-20261221. Schváleno sloučení #674 a samostatná optimalizace obrázků kroužků s porovnáním před a po, testy a dokumentací. Souhlas s vydáním následoval až po místním ověření, viz oddíl níže. Zachovat vzhled, aktuální obrázek, textovou alternativu, volbu varianty, filtry a návrat. Porovnat objem a počet požadavků, rychlost načtení a použitelnost filtru při 390 i 1 366 px ve stejných podmínkách. Oddělit živou výchozí stránku od místního srovnání. Nepřepisovat originály, neměnit zákaznická data.

[Doklad #674](https://github.com/KovoPraha/evidenceTreninku/pull/674) sloučen po 12/12 kontrolách jako d5e1265e. Strom shodný s b3d54ee5. Koordinace se správou větví. Nejprve ověřit, které soubory prohlížeč skutečně stahuje a kdy. Zachovat možnost zobrazit původní obrázek při chybějícím náhledu.

V živé nabídce bylo 26 karet a 26 různých URL obrázků. Při prvním otevření se přeneslo 1 417 530 B při 390 px a 1 150 854 B při 1 366 px včetně fotografie dole. Původní JPEG mají až 1 800 px, karta je vysoká nejvýše 148 px. Pro malé zobrazení zvolit zmenšený náhled uložený mimo veřejné soubory a načíst dolní fotografii až u její sekce. Vybírat podle skutečného uloženého souboru, ne podle názvu skupiny. Pro srovnání použít stejnou sadu 26 skupin v místní SQLite a Chromium se simulovanou sítí.

Karty používají náhled z veřejného JPEG, při prvním vyžádání vzniká v neveřejném adresáři var/club-cards-v1. Dolní fotografie je samostatný obrázek načítaný odloženě. Test karet původně kontroloval i dolní fotografii. Po oddělení požadavku na celý obrázek karty a na výplň spodní fotografie PASS. První místní sada 38 testů a 3 265 ověření PASS, kontrola stylu a PHPStan PASS. Následuje opakování s reprodukovatelným měřením.

### Provedení

- [Šablona nabídky](../../../booking/cyklisticke_krouzky.php) používá pro existující obrázky z veřejného úložiště [náhled JPEG](../../../booking/club_image.php). Obrázek karty se vejde do výšky 135 nebo 148 px bez oříznutí. Spodní fotografie vyplňuje původní prostor a načte se až poblíž zobrazení. Původní obrázek pro sdílení a náhradní obrázky skupin bez vlastního souboru zůstávají.
- [Zmenšení](../../../includes/club_card_image.php) zachovává poměr stran do 1 200 × 320 px a nikdy nezvětšuje. Při prvním vyžádání vzniká kopie s kvalitou 82, použitá jen pokud je menší. Další požadavky stejnou kopii čtou bez práce s databází a bez otevření relace. Malé a nadlimitní soubory, chybějící GD nebo nezapisovatelná mezipaměť ponechají původní obrázek.
- Povoleny jsou jen GET a HEAD s 32místným šestnáctkovým identifikátorem veřejného souboru v uploads/shop-products. Volná cesta, vlastní rozměry ani vzdálená adresa se nepřijímají. Odstraněný zdroj vrací 404 i při existující kopii, nahrání nové fotografie má nové ID. Náhled může v soukromé mezipaměti zůstat do jejího vyčištění a v prohlížeči až hodinu. Při návratu ke starému kódu se znovu použijí originály, bez zásahu do dat.
- Technický předpoklad pro úsporu na serveru je PHP GD s podporou JPEG a zapisovatelný neveřejný adresář var. Ověřit po případném schváleném nasazení podle rozměrů a počtu přenesených bajtů. Samotné HTTP 200 neprokazuje menší soubor.

### Jak měření opakovat

1. V repozitáři s výchozí revizí d5e1265e, testovacími závislostmi Composeru, SQLite a GD spustit `php tests/Support/ClubImagesFixture.php`. Vypíše cestu k dočasnému webu. Používá pouze syntetický katalog a obrázky uložené v repozitáři.
2. Nastavit APP_BASE_URL na `http://127.0.0.1:18975`. Nad vypsanou cestou jako kořenem spustit `php -S 127.0.0.1:18975 -t "<cesta>"`. V druhém terminálu nastavit stejnou APP_BASE_URL a spustit `node tests/Support/ClubImagesBrowser.cjs 5`. Modul Playwright a prohlížeč mohou být zadány přes PLAYWRIGHT_MODULE a KIS_UX_CHROMIUM. Po kontrole ukončit místní server.
3. [Měření](../../../tests/Support/ClubImagesBrowser.cjs) střídá po každém kole pořadí původní a upravené stránky. Počítá těla odpovědí pro obrázky kroužků včetně dolní fotografie, bez hlaviček, písma a loga. Zaznamená dokončení dokumentu a viditelných obrázků, první vyplněné počítadlo filtru a stav po uklidnění sítě. Nakonec vyhledá poslední skupinu, zruší filtr a vynutí dekódování všech obrázků. Nejde o měření lidské přejímky.

### KIS-UX-04 · Výsledky

**Výchozí produkce** dne 21. 12. 2026 před změnou. Na kis.kovopraha.cz v Chromium bylo 26 karet a 26 různých adres. Při šířce 390 px se zobrazila jedna karta, stáhlo se osm obrázků kroužků včetně dolní fotografie (1 417 530 B) a událost load nastala za 22,1 s. Při 1 366 px byly vidět čtyři karty, šest přenosů obrázků (1 150 854 B) a load za 16,5 s. Jednotlivé návštěvy bez mezipaměti a s požadavky omezenými na vlastní server. Neúplný sběr těl odpovědí při přechodu mezi šířkami nebyl použit k výpočtu velikosti celé nabídky. Pro srovnání před a po se používají pouze následující párové běhy.

**Místní srovnání** · [20 měření v CSV](club-images.csv). Chromium 156.0.8078.4, PHP 8.2.12, SQLite, 26 skupin z testovacího importu. Stejná data a server, 5 kol v každé šířce, bez mezipaměti prohlížeče, model 5 Mbit/s, latence 60 ms. Mezipaměť náhledů byla na začátku prázdná. Hodnoty v tabulce jsou mediány. Časy zahrnují načtení stránky od navigace.

| Metrika | 390 × 844 před | 390 × 844 po | 1 366 × 900 před | 1 366 × 900 po |
| --- | ---: | ---: | ---: | ---: |
| Obrázky při otevření v B | 797 575 | 72 039 | 1 344 284 | 199 589 |
| Počet požadavků na obrázky kroužků | 4 | 3 | 9 | 8 |
| Dokončení viditelných obrázků v ms | 2 137 | 1 455 | 2 342 | 1 494 |
| Dokončení všech úvodních obrázků v ms | 2 776 | 1 449 | 3 644 | 1 707 |
| Událost load v ms | 2 779 | 1 632 | 3 646 | 1 795 |
| První bajt HTML od odeslání požadavku v ms | 113 | 113 | 86 | 96 |
| První vyplněné počítadlo filtru v ms | 1 237 | 1 239 | 1 212 | 1 219 |
| Po vynucení všech 27 obrázků v B | 6 925 722 | 1 156 923 | 6 925 722 | 1 156 923 |

Výsledek PASS pro úsporu obrázků při otevření (91,0 % a 85,2 %), načtení viditelných obrázků (o 31,9 % a 36,2 % dříve) a celý soubor 27 obrázků (83,3 %). Čas do inicializace filtru zůstal prakticky stejný. I při prvním průchodu bez vytvořených náhledů klesl čas do dokončení viditelných obrázků na mobilní šířce z 2 409 na 1 591 ms. Toto ověřuje přenos a příznak dokončení obrázků v prohlížeči, nikoli přesný okamžik vykreslení na fyzickém displeji. Pro produkční rychlost použít samostatné měření v oddílu o vydání.

**Funkční ověření** · Po úpravě skutečná výška rámečku 135 a 148 px, spodní fotografie 125 a 385 px. Vizuální kontrola obou šířek zachytila celou ilustraci i původní popis. Původní měření samotného obsahu bez odsazení bylo opraveno na kontrolu vnějšího rámečku. HTTP GET a HEAD PASS pro JPEG se správnou délkou bez vytvoření relace. Chybějící ID vrací 404, POST vrací 405. Jednotkové testy ověřují neměnnost originálu, rozměry, opakované čtení, nedostupný originál, neplatná ID, malý soubor a nedostupnou mezipaměť.

Místní porovnání 20 průchodů PASS. Úspora dat obrázků při otevření 91,0 % a 85,2 %. Viditelné obrázky dokončeny o 31,9 % a 36,2 % dříve. První příprava samostatné ukázky vyžadovala doplnit vytvoření adresářů a místní URL. Po opravě opakování na čisté ukázce PASS v obou šířkách včetně stejného objemu dat. Závěrem 38 testů / 3 265 ověření, test návratu filtrů v obou šířkách, styl sedmi souborů PHP a cílený PHPStan PASS. Předání přes samostatný návrh do main. Při předání návrhu byly nasazení, měření na produkci a fyzická přejímka ještě otevřené.

### Vydání PR #675

21. 12. 2026 · Marek a vývoj KIS · codex/kis-ux-675-vydani-20261221 v evidencePavel-ux-20261221. Schváleno sloučení #675, nasazení do produkce, koordinace a následná kontrola včetně opakování měření. Před nasazením ověřit přesný výsledek sloučení, zelené kontroly a zálohu. Bez importů, živých nákupů a schválení UAT. Ověřit verzi, stav účetních vazeb a databáze, velikosti i rozměry obrázků a funkci filtrů. Při chybě zastavit a ověřit fázi nasazení. Aktuální stav vlastní [CURRENT](../../CURRENT_STATE.md).

[Návrh #675](https://github.com/KovoPraha/evidenceTreninku/pull/675) 0f0542ef nad d5e1265e prošel 12/12 kontrolami. Vlastník schválil jedno chráněné vydání. Pro srovnání použít stejný prohlížeč, výřezy 390 × 844 a 1 366 × 900 a pět opakování na živé síti bez mezipaměti prohlížeče. Celou sadu obrázků změřit jednou před a jednou po změně. Pokračovat po ověření výsledné revize.

Sloučeno do main jako 5ea6bc43. Strom shodný s 0f0542ef. Od předchozí verze žádná nová migrace. [Kontrola před vydáním](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50847706417) potvrdila aaba0d12 z běhu 50806893943, účetní vazby 14 kontrol a sklad PASS bez schválení UAT. [Databázová pravidla](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50847880665) PASS 16/16. Dokončit výchozí měření a kontroly sloučené verze.

#### Měření na produkci

Veřejná stránka kis.kovopraha.cz/booking/cyklisticke_krouzky.php, Chromium 156.0.8078.4 na jedné stanici, pět návštěv pro každou šířku, střídání pořadí podle kola. Pro každou návštěvu nový kontext bez uložené relace a s vypnutou mezipamětí prohlížeče. Povolené pouze požadavky GET na stejnou doménu. Skutečné spojení bez umělého omezení přenosu. Tyto výsledky porovnávat mezi sebou, odděleně od místního testu s omezením na 5 Mbit/s.

Kritéria podle [místního testu](../../../tests/Support/ClubImagesBrowser.cjs). Ve všech průchodech 26 karet. Čas filtru odpovídá inicializaci počítadla. Čas viditelných obrázků je první pozorování po inicializaci, kdy všechny karty s obrázkem začínajícím ve výřezu hlásí dokončené načtení a nenulovou přirozenou šířku. Není to čas do vykreslení na fyzickém displeji. Čas load nezahrnuje všechny odložené obrázky. Objem při otevření je součet encodedBodySize pro obrázky kroužků po uklidnění sítě, bez hlaviček, písma a loga. Až na závěr pátého desktopového průchodu vynuceno načtení a dekódování všech 26 obrázků a dolní fotografie.

Výchozí měření dokončeno na aaba0d12. Při otevření obrázky 1 417 530 B na mobilní šířce a 2 626 884 B na desktopu, po načtení všech 27 souborů 7 242 435 B. Na main 5ea6bc43 PASS pro [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50848050283) s MariaDB 10.3 i 11.4, [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50848050159), [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50848049407) a [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50848050134). Po ověření shody spuštěno chráněné [vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50850700101). Další krok je měření po aktivaci.

[Aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50850700101) 5ea6bc43 PASS. [Verze, účetní vazby a sklad](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50851669473) i [16 databázových pravidel](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50851925525) PASS. Na produkci náhledy 24/24 a dvě náhradní fotografie. Úvodní přenos obrázků klesl o 87,6 % a 84,8 %. Veřejné scénáře 12/12 a přesměrování 19/19 PASS. Při širší kontrole zaznamenán odkaz na už uzavřenou účast a dvojí platnost mezipaměti. Okno vydání uvolněno.

#### Srovnání po nasazení

[Zdrojová data ze všech 20 návštěv](club-images-production.csv) obsahují stav před i po, číslo kola, šířku, časy v milisekundách a objem obrázků v bajtech. Sloupce fullBytes, fullRequests a rozměry jsou vyplněny jen pro celý katalog. Hodnota thumb320 byla sledována až po vydání. V tabulce jsou mediány z pěti návštěv pro každou kombinaci. Záporná změna znamená nižší hodnotu.

| Ukazatel | 390 px před | Po | Změna | 1 366 px před | Po | Změna |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Obrázky při otevření v B | 1 417 530 | 175 577 | −87,6 % | 2 626 884 | 398 270 | −84,8 % |
| Počet přenosů obrázků | 8 | 7 | −12,5 % | 17 | 16 | −5,9 % |
| Viditelné obrázky v ms | 3 326 | 1 981 | −40,4 % | 3 233 | 2 287 | −29,3 % |
| Poslední úvodní obrázek v ms | 5 972 | 2 243 | −62,4 % | 7 778 | 2 980 | −61,7 % |
| Událost load v ms | 4 714 | 2 042 | −56,7 % | 4 536 | 1 817 | −59,9 % |
| První vyplněné počítadlo v ms | 1 454 | 1 315 | −9,6 % | 1 630 | 1 340 | −17,8 % |
| První bajt HTML od odeslání v ms | 750 | 674 | −10,1 % | 671 | 697 | +3,9 % |

Načtení viditelných obrázků kolísalo při 390 px v rozsahu 2 190–5 371 ms před a 1 697–2 881 ms po změně. Při 1 366 px byly rozsahy 2 946–5 611 a 1 895–2 462 ms. Výsledky zahrnují první úplný průchod po opravě předpokladu o počtu náhledů. Měření před a po proběhla za sebou na živém serveru. Rozdíly v časech zahrnují i aktuální zátěž a síť.

Po vynucení všech 27 obrázků se přeneslo 7 242 435 B před a 1 875 434 B po změně (−74,1 %). V obou případech jde o jeden úplný průchod. Původní obrázky dosahovaly výšky 1 800 px. Po vydání mělo 24 z 26 obrázků karet výšku 320 px.

#### Kontroly a otevřená zjištění

- [GitHub na main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50848050283/job/156937402936) PASS 2 720 testů a 65 142 ověření, odděleně tři testy unixových oprávnění a 45 ověření. PASS na MariaDB 10.3 i 11.4. Cílené místní opakování osmi testů náhledů a e-shopu s 66 ověřeními a návrat filtrů na obou šířkách PASS.
- [Nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50850700101) PASS včetně ověření zálohy, shody variabilních symbolů, databázového indexu, přístupu Správce systému před i po aktivaci, ochrany klíče a HTTP kontroly. Založení produktů přeskočeno. [Produkční stav](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50851669473) uvádí revizi `5ea6bc43ff01f3439888b929528fcf900c625cac`, běh 50850700101 a čas vydání 17.53.48 SEČ. Aktivace dokončena v 17.54.23 SEČ. Schválení UAT vypnuté. Všech 14 účetních kontrol, sklad i [16 databázových pravidel](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50851925525) PASS.
- Náhledy PASS u všech 24 nahraných JPEG. První kontrolní návštěva po vydání skončila na očekávání 26 náhledů podle místního katalogu. Dvě karty na produkci používají výchozí children-trail.webp a children-descent.webp přímo z assets/clubs. Po ověření zdrojů kontrola vyžadovala 24 náhledů a 2 výchozí obrázky. Objem nadále zahrnuje i tyto dvě fotografie. Čas neúplného pokusu nebyl použit. Tento pokus již mohl vytvořit část serverových náhledů. Samostatnou dobu prvního generování proto nelze z výsledků určit.
- HTTP GET a HEAD prvního a posledního náhledu PASS, JPEG se správnou délkou, bez cookie relace, opakovaný přenos vrací stejné bajty. Otevření v novém panelu téhož kontextu Chromium s běžnou mezipamětí vrátilo obrázek z disku s přenosem 0 B. Kontrola vzhledu první karty na obou šířkách PASS, celé ilustrace, alternativní text a správné rozměry. Skript nabídky, oba skripty průchodů a styl odpovídají vydaným souborům po normalizaci konců řádků.
- Návrat filtrů na živé stránce PASS na obou šířkách. Po výběru dne, věku a názvu a volbě „Změnit skupinu“ zůstala jedna vybraná skupina. Po resetu a návratu přes jinou variantu opět všech 26. Širší sada PASS pro 12 veřejných scénářů a 19 přesměrování k přihlášení. Celkem 41 načtení bez chyby JS nebo odpovědí 4xx či 5xx vlastního serveru. Zahrnuje neúplnou přihlášku, tři kroky, návrat na termín, dvě knihy za 900 Kč a odmítnutí nuly, kalendáře obou sportovišť i veřejné jízdy.
- Přihlášené scénáře [KisJourneys](../../../tests/Support/KisJourneys.cjs) na izolovaném demu. Při prvním průchodu místní trénink ze 16.00 již začal. Odkaz na odpověď v rodičovském přehledu vedl na chybějící cíl i po další sekundě (FAIL). Po dočasném posunu jediné ukázky na 23. 12. prošel tentýž nezměněný test pro hosta, rodinu, košík, obě sportoviště, objednávku, rodiče, závodníka, prázdný měsíc, trenéra i hospodáře. Obnoveno původní datum ukázky a zastaveny obě místní služby. Na produkční data se změna nevztahovala.
- NOT RUN přihlášená uživatelská přejímka na produkci, fyzické telefony, skutečné platby, objednávky a odesílání zpráv. Měření šířky odpovídá rozměrům okna v Chromium.

**Otevřené podněty pro další revizi** bez změny vydané aplikace.

1. Sjednotit platnost náhledů. Server vedle aplikačního max-age=3600 poslal i max-age=1209600. Opakované načtení z disku bylo ověřeno, dobu platnosti mezi prohlížeči nelze z těchto protichůdných údajů potvrdit. Ověřit zdroj druhé hodnoty a po případné úpravě otestovat čerstvý i uložený náhled.
2. V rodinném přehledu skrýt odkaz na odpověď, pokud už není příslušný formulář dostupný. Ověřit přechod přes čas zahájení tréninku a ponechat pravidlo, které po začátku nepřijímá odpovědi. Tyto stránky se v #675 neměnily.

## KIS-UX-05

22. 12. 2026 · Vlastník Marek, provedení vývoj KIS. Větev `codex/kis-ux-cache-ucast-20261222`, worktree `evidencePavel-ux-20261221`. Oprávnění zahrnuje sloučení [#676](https://github.com/KovoPraha/evidenceTreninku/pull/676), řešení obou nálezů, testy a dokumentaci. Nové opravy mají vlastní PR. Bez nasazení nebo změn přepínačů.

- Doklad #676 prošel 12/12 kontrolami a je v main jako fda74a65 se shodným stromem jako 33b32fd7.
- Cíl pro náhledy je jediná hodinová platnost u GET i HEAD při zapnuté automatické platnosti JPEG na serveru. Ověřit i opakované načtení, obsah, chyby a zachování pravidel pro ostatní fotografie. Upřednostnit místní úpravu odpovědi před plošnou změnou konfigurace.
- Rodinný program má zachovat informaci o tréninku a nabízet odpověď pouze tam, kde existuje odpovídající formulář. Závisí na termínu a osobě. Ověřit okamžik startu, oba směry od něj, sourozence, přepnutí měsíce i závodníka. Zachovat serverový zákaz pozdního zápisu.
- Zahájeno ve vlastním worktree po koordinaci se správou větví. Další krok je reprodukce na Apache a v izolované rodině.

### Ověření platnosti obrázků

- Výchozí produkce 22. 12. 2026, pouze čtení. Veřejný náhled z nabídky kroužků při GET i HEAD vrátil HTTP 200, dvě hodnoty `max-age` (3 600 a 1 209 600 s) a `Expires` za 14 dní. Statický originál měl jen 1 209 600 s. Konfigurace hostingu nebyla měněna ani přímo zjištěna.
- Izolovaný Apache s PHP a `mod_expires`, `ExpiresActive On` a `ExpiresByType image/jpeg "access plus 14 days"`. Ve dvou kořenech použít stejnou fotografii `assets/clubs/source-group.jpg` pod 32místným hexadecimálním jménem v `uploads/shop-products`. Porovnat `booking/club_image.php?id=…` z fda74a65 a z této větve. Původní verze přidávala ke 3 600 s dalších 1 209 600 s, na místním serveru v jednom poli.
- Po úpravě PASS. Jeden údaj `Cache-Control: public, max-age=3600` a jediný `Expires` za hodinu při prvním i druhém GET a HEAD. Náhled před a po úpravě shodný po bajtech, 43 938 B, šířka 480 px. HEAD bez těla, se správnou délkou. Bez cookie. Chybné ID 404, POST 405, obojí bez veřejné hodinové platnosti. Originál 779 145 B dál 14 dní. Chromium při opakovaném otevření v nové kartě potvrdilo zásah diskové mezipaměti.
- Druhé prostředí bez pravidla Apache, místní PHP a SQLite. `tests/Support/ClubImagesFixture.php`, `node tests/Support/ClubImagesBrowser.cjs 1` a `node tests/Support/ClubFiltersBrowser.cjs` PASS. Chromium 156, 390 a 1 366 px, 26 karet a 27 obrázků po úplném načtení. Celkem 1 156 923 B oproti starému katalogu bez náhledů s 6 925 722 B. Toto srovnání ověřuje zachování přínosu #675. Samotná úprava hlaviček nemění velikost obrázků. Kontrola GET, HEAD a diskové mezipaměti běží až po měření.

### Ověření účasti

- Zobrazení i zápis používají stejnou hranici v Europe/Prague. Bez uvedeného času zůstává uzávěrka ve 23:59:59. Zápis znovu posuzuje oprávnění a čas po zamčení plánu. Žádné nové oprávnění, migrace ani změna kalendářového exportu.
- V běžném měsíci žádný další dotaz. Pokud se při zvoleném pozdějším měsíci v rodinném programu objeví dřívější tréninky, aplikace pro ně jednou dočte rozsah od prvního do posledního takového data. Tím funguje přechod na jiné dítě i měsíc. Odkaz se vytváří při načtení stránky, otevřená karta nemá časovač.
- PASS `php vendor/bin/phpunit tests/Integration/TrainingRsvpTest.php tests/Integration/FamilyCalendarFeedTest.php tests/Integration/TrainingMonthTest.php tests/Unit/ClubCardImageTest.php` (41 testů, 330 kontrol). Včetně sekundy před startem, při startu a po něm, letního času bez uvedené hodiny, jiného profilu, chybějícího formuláře a zákazu zápisu po zahájení pro oba typy účtu.
- V izolované ukázce s MariaDB při posunu začátku na dnešních 08:00 před úpravou FAIL. Rodič viděl jednu položku a jeden odkaz bez formuláře v prosinci i při volbě druhého dítěte v lednu. Po opravě PASS, položka zůstala v obou případech a počet odkazů i formulářů byl nula. Závodník také bez odkazu a formuláře. Při posunu na 23. 12. 16:00 všechny zobrazené odkazy vedly na formulář se správnou revizí.
- PASS `node tests/Support/KisJourneys.cjs` v izolované ukázce. Host, rodina, košík, posilovna, velodrom, objednávka, rodič včetně přechodu od sourozence z lednového přehledu, závodník, trenér a hospodář. Ukázkový trénink po každém běhu obnoven na 21. 12. 16:00 a lokální služby ukončeny.
- PASS styl čtyř změněných souborů PHP, PHPStan tří změněných aplikačních souborů, kontrola dokumentace a rozdílů.

### Přechod přes začátek v otevřeném prohlížeči

PASS v izolované MariaDB a dvou nezávislých relacích Chromium. Ukázkovému tréninku nastavit dnešní začátek zhruba minutu v budoucnu. Rodič otevřel formulář 50 sekund a závodník 48 sekund před začátkem. Oba po začátku stiskli „Zúčastním se“ bez obnovení stránky. V obou odpovědích server vysvětlil uzavření účasti. Po odeslání nula odkazů a formulářů. Ověřena shoda uložené odpovědi a času i počtu a posledního ID událostí před pokusem a po něm. Obnoven původní termín a zastaveny obě místní služby.

### Předání KIS-UX-05

Po sloučení #676 na main fda74a65 PASS pro [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51052418106), [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51052418176), [analýzu kódu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51052417405) i [testy včetně obou verzí MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51052418257).

Lokální implementace a ověření dokončeny. Odesláno jako [návrh #677](https://github.com/KovoPraha/evidenceTreninku/pull/677) nad fda74a65, implementace a3d1eeaf. [Výsledky CI pro předávanou revizi](https://github.com/KovoPraha/evidenceTreninku/pull/677/checks) ověřit před sloučením. Sloučení oprav, nasazení, aktivace, kontrola změněných hlaviček na skutečném hostingu a přihlášená přejímka na produkci NOT RUN. Bez skutečných objednávek nebo plateb. Po případném vydání zopakovat GET, HEAD, kontrolu stáří proti Date u nového požadavku a opakované otevření stejného obrázku. U rodiče i závodníka ověřit budoucí a již zahájený trénink po načtení stránky.

## Vydání PR 677

22. 12. 2026 · KIS-UX-05 · Vlastník Marek, provedení vývoj KIS. Nový pokyn schvaluje sloučení a vydání [#677](https://github.com/KovoPraha/evidenceTreninku/pull/677), kontrolu obou změn po nasazení a samostatný doklad. Nahrazuje předchozí stav předání. Větev dokladu `codex/kis-ux-677-vydani-20261222`, worktree `evidencePavel-ux-20261221`. Ohlášeno okno správě větví. Mimo rozsah zůstává #666, import produktů, změna přepínačů a označení lidské přejímky.

Před vydáním ověřit účetní vazby, sklad, databázová pravidla a výsledek kontrol na main. Po ověření aktivované verze a zálohy opakovat provozní kontroly. Na veřejném webu porovnat hlavičky a opakované načtení. U účasti preferovat ověření skutečné nasazené logiky s časovou hranicí a rozlišením rolí bez zápisu uživatelských odpovědí.

Po 12/12 kontrolách včetně 2 722 testů PHPUnit a 65 153 kontrol sloučeno do main jako 06ab3a0a. Strom souborů shodný s 42c17221. Oproti vydání 5ea6bc43 se mění tři aplikační soubory, testy a dokumentace, žádná migrace. Zahájena [kontrola před vydáním](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059197068).

Před vydáním PASS. Čtecí běh 51059197068 potvrdil 5ea6bc43 z vydání 50850700101, účetnictví 14 kontrol, sklad v pořádku a UAT bez schválení. [Databázová pravidla](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059368407) PASS 16/16 bez porušení. Všech 24 náhledů při GET i HEAD mělo před vydáním dvě max-age (3 600 a 1 209 600 s) a Expires za 14 dní. Součet 599 926 B. Statický originál měl jedinou platnost 14 dní.

V Chrome obě chráněné stránky vyžádaly přihlášení. Testovací okno skončilo 22. 10. a přímé SSH není dostupné. Standardní čtecí zkouška měsíčního plánu kontroluje odkazy v plánu, nikoli odkaz v rodinném programu. Pro přesnější provozní zkoušku připravit oddělené rozšíření testu na chráněné větvi. Bez dalšího souhlasu je neslučovat.

### Čtecí test pro KIS-UX-05

Dodatečně schváleno vlastníkem dne 22. 12. 2026. Po úspěšných kontrolách sloučit samostatný návrh na větvi dokladu s čtecím testem a dokumentací. Vydávaná aplikace zůstane na verzi 06ab3a0a. Neměnit GitHub oprávnění, konfiguraci, účty ani data. Bez dalšího nasazení.

Rozšíření `.github/scripts/training-month-release.php` běží při `mode=probe` ze stávajícího workflow na main. Nejdříve ověřuje nasazenou revizi. V transakci READ ONLY používá funkce z nasazeného webu. Na dvojici umělých položek pouze v paměti otestuje propojení na správné dítě sekundu před začátkem, v okamžiku startu a sekundu po něm. Vzorek z již ověřených profilů dovoluje navíc zkontrolovat skutečné dostupné formuláře a odkazy v třicetidenním programu. Hodnota null znamená nedostupnou roli a nula prázdný výsledek. Počty nevypovídají o ruční přejímce. Do protokolu nejdou jména, identifikátory osob či tréninků, HTML ani texty odpovědí. Porovnat také otisky přehledu, stránky závodníka a knihovny účasti s vydaným commitem.

Čtecí test lokálně PASS. SQLite v režimu query_only včetně kladného příkladu pro obě role a chybějících profilů. Cílená sada 42 testů a 334 kontrol. Samostatný PHPStan upozornil na dvě duplicitní podmínky původní diagnostiky. Zjednodušeno se zachováním vstupní kontroly CLI a výběru vzorku, opakovaně PHPStan i styl PASS. Kód pro zařazování soupisek se nemění.

### Doklad vydání a provozní zkoušky

KIS-UX-05 · 22. 12. 2026 · Marek a vývoj KIS. Samostatná dokumentace ve větvi `codex/kis-ux-677-overeni-20261222`, stejný vyhrazený worktree. Čtecí test odeslán v [#679](https://github.com/KovoPraha/evidenceTreninku/pull/679) jako 80383a39. Před sloučením testu vydat schválenou aplikaci a ověřit, že aktuální verze na hostingu zůstává stejná i po doplnění zkoušky.

Na main 06ab3a0a PASS pro [testy včetně obou verzí MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059093625), [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059093362), [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059093469) a [dokumentaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51059093393). Ověřena shoda main s testovaným stromem, spuštěno [chráněné vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062009015) bez importu a bez schválení UAT.

[Aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062009015) PASS. [Kontrola běžící verze a účetnictví](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062958544) potvrdila 06ab3a0a, běh 51062009015, platnost účetních vazeb a sklad. [Kontrola DB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51063076886) PASS 16/16. Obrázky 24/24 se shodným obsahem, po opakovaném načtení 0 B. Účast ověřit samostatně.

#### Nasazení a veřejná kontrola 22. 12. 2026

- Aktivace ve 13:54:53 SEČ. Ověřená záloha, zachování variabilních symbolů, zdravotní index, přístup Správce systému před i po aktivaci, ochrana klíče a kontrola HTTP prošly. Import přeskočen. Čtecí kontrola 14 účetních pravidel a skladu PASS, databáze bez porušení, `uat_approved=false`.
- Na [živém katalogu](https://kis.kovopraha.cz/booking/cyklisticke_krouzky.php) porovnány všechny jedinečné URL náhledů z HTML před a po nasazení. GET i HEAD 200, image/jpeg, žádná cookie, délka souhlasí a HEAD bez těla. Shodné otisky SHA-256 pro 24/24 dvojic obrázků, celkem 599 926 B. Kontrolní statický originál nadále 14 dní.

| Měření na hostingu | Před změnou | Po změně |
| --- | --- | --- |
| 24 GET a 24 HEAD, max-age v sekundách | 3 600 i 1 209 600 u všech | pouze 3 600 u všech |
| Expires minus Date | 1 209 600 s u všech | 47× 3 600 s a 1× 3 599 s |

V čerstvém kontextu Chromium a pak v nové kartě téhož kontextu nechat dekódovat všech 26 obrázků včetně dvou náhradních. V obou šířkách bez přetečení stránky. Síťový přenos podle Resource Timing zahrnuje režii a týká se jen 24 náhledů, nikoli celé stránky. Zásahy disku ověřeny přes Network.responseReceived.

| Výřez | První otevření všech náhledů | Druhé otevření | Z disku podruhé |
| --- | ---: | ---: | ---: |
| 390 × 844 | 607 126 B | 0 B | 24/24 |
| 1 366 × 900 | 607 126 B | 0 B | 24/24 |

Zpětný návrat k výběru i po resetu filtrů na obou šířkách PASS. Veřejný průchod 41 načtení bez chyby, 12/12 scénářů (úvod, kroužky, e-shop, posilovna, velodrom a jízdy ve dvou šířkách), 19/19 chráněných stránek vyžádalo přihlášení včetně rodiny a sportovce. Bez objednávek, plateb a odesílání produkčních formulářů.

#### Kontrola shody nasazené aplikace a testu

[Kontroly #679](https://github.com/KovoPraha/evidenceTreninku/pull/679/checks) PASS 12/12. Main 16bb8ce2 má shodný strom s 80383a39, žádné další vydání. [První zkouška](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51063630349) FAIL ještě před SSH. Nasazená revize byla správná. Původní porovnání uznávalo mezi verzemi pouze dokumentaci a jeden soubor workflow. Samotné doplnění testu ve skriptu a PHPUnit proto zkoušku zastavilo.

Oprava spouštění schváleného testu ve větvi dokladu zachovává stejnou kontrolu pro zápisový režim. U režimu probe vyžaduje přesné SHA dvou schválených předků. Samostatně porovná rozdíl #677 → #679 (jen dokumentace, diagnostický skript a jeho test) a rozdíl od #679 (jen dokumentace a tento workflow). SSH je až za oběma kroky. Test na oddělené lokální kopii spustil přímo příkazy z YAML, 11/11 očekávaných výsledků včetně reprodukce původního odmítnutí. Povolena totožná revize, běžný předek pro oba režimy a přesná čtecí kombinace. Odmítnut zápis přes dvě revize, jiná verze, změněné UI, dodatečná změna diagnostiky, jiný workflow i neplatné SHA.

Po vydání prošla také místní přihlášená regrese nad aplikačním stromem shodným s 06ab3a0a. Při prvním startu nebyla soukromá MariaDB ještě připravena. Po ověření datového adresáře a zopakování otevřeli rodič a závodník formuláře 69 a 65 sekund před začátkem. Obě opožděná odeslání zamítnuta, bez změny odpovědi a historie, bez neplatných odkazů. Prošly nákupní, sportovní a administrativní scénáře včetně přechodu od sourozence. Obnoven původní termín, služby ukončeny.

[#680](https://github.com/KovoPraha/evidenceTreninku/pull/680) po 12/12 kontrolách v main d74f9056. [Druhá zkouška](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51066501657) prošla shodou a skončila v read_only bez změn, PDOException v roster_hierarchy.php na řádku 47. Lokálně reprodukováno SQLSTATE 25006/1792. Čtecí spojení pro účast ověřeno odděleně na MariaDB.

#### Samostatné čtení účasti

22. 12. 2026 · KIS-UX-05 · Větev `codex/kis-ux-677-vysledek-20261222` ve stejném worktree, Marek a vývoj KIS. Dokončení schváleného čtecího testu, pouze diagnostický skript, jeho spouštění a doklad. [#680](https://github.com/KovoPraha/evidenceTreninku/pull/680) je v main jako d74f9056, shodné s 337cab96. Produkce dál 06ab3a0a. [Testy sloučeného #679](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51063592350) PASS.

V původní explicitní transakci vyžádalo čtení potomků soupisky zámek FOR UPDATE. Účast proto používá druhé spojení s režimem pouze pro čtení nastaveným na celou relaci. Měsíčnímu plánu zůstává původní samostatná transakce READ ONLY. Nasazený kód soupisek, jeho zámky ani oprávnění se nemění. Test porovnává přesnou posloupnost revizí #677, #679 a #680 a odděleně poslední změnu spouštění testu. Pravidla pro režim zápisu zůstávají původní.

Lokální MariaDB 10.4.32 se stejnou ukázkovou rodinou a budoucím termínem, stejné místo chyby jako na serveru. Po opravě při otevřené původní transakci dva úspěšné průchody druhým připojením, pokaždé tři hraniční případy, jeden odkaz rodiny a jeden formulář sportovce. Neúčinný UPDATE s WHERE 1=0 pouze v místní ukázce byl databází odmítnut s 25006. Původní termín obnoven. PHPUnit 42 testů a 334 kontrol, PHPStan i styl PASS. Příkazy z YAML na izolované kopii prošly 13/13 pozitivních i negativních případů včetně odmítnutí jiného workflow, změny aplikace a pokusu o zápisový režim přes starší verzi. Další krok je zopakovat čtecí test po CI, bez vydání aplikace.

### Výsledek produkční kontroly

KIS-UX-05 · 22. 12. 2026 · Technické ověření dokončeno. Vlastník Marek, vývoj KIS. Samostatný závěrečný doklad `codex/kis-ux-677-doklad-20261222` v témže worktree. Stav k předání návrhu, jeho přijetí do main se sleduje odděleně. Předchozí neúspěšné pokusy jsou výše včetně příčin. Produkční okno uvolněno a předáno souběžnému vláknu.

- [Vydání #677](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51062009015) je jediným nasazením aplikace. Ověřená revize `06ab3a0a9e1a312aa68955e8e58ad42b284f7a77`. Dvě kontroly se shodly na aktivní verzi, před doplněním diagnostiky i po něm.
- [#679](https://github.com/KovoPraha/evidenceTreninku/pull/679), [#680](https://github.com/KovoPraha/evidenceTreninku/pull/680) a [#681](https://github.com/KovoPraha/evidenceTreninku/pull/681) prošly každá 12/12 kontrolami. Závěrečný test sloučený jako 6d0b440d má shodný strom s be1afc4d. Oproti #677 jsou odlišné jen testovací soubory, workflow a dokumentace. [Testy sloučeného #680](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51066468481) prošly.
- [Kontrola měsíčního plánu a účasti](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51070322800) PASS v režimu probe. Potvrzena shoda aplikace, úklid dočasné diagnostiky i `changed=0`. SHA-256 souborů `booking/sportovni_prehled.php`, `booking/muj_sport.php` a `includes/training_rsvp.php` přímo z webu shodné s bajty z `git show 06ab3a0a:<cesta>`.
- Schválený rozsah výjimky pro ověření přes více revizí je omezený na toto pořadí commitů. Pro další vydání je rozhodující shoda revizí podle workflow. Žádné trvalé právo spouštět diagnostiku z vývojové větve nevzniklo.

| Kontrola | Výsledek |
| --- | --- |
| Náhledy na živém webu | PASS 24/24 GET i HEAD, jediná hodina, obsah nezměněn, druhé načtení všech náhledů 0 B na obou šířkách |
| Rodinný odkaz na serveru, umělé položky pouze v paměti | PASS 3/3. V 15:59:59 SEČ jediný odkaz pro oprávněné dítě, v 16:00:00 a 16:00:01 již žádný |
| Produkční data, autorizovaný vzorek na 30 dní | Rodina 0 odkazů, sportovec 3 dostupné položky pro odpověď. Kontrola cílů prošla. Kladné prokliknutí skutečného rodinného odkazu tento vzorek nedokládá |
| Měsíční plán | PASS. Kontrola nad 10 závodními soupiskami a 34 kroužky, v kalendáři 43 navázaných plánů za prosinec a 32 za leden. Přístup k cizím rozsahům zamítnut ve čtyřech zkouškách |
| Přihlášená místní ukázka | PASS pro rodiče, přechod od sourozence, závodníka i opožděné odeslání obou rolí bez změny uložené účasti |
| Přihlášená přejímka v prohlížeči na produkci a fyzické telefony | NOT RUN. Nebyla dostupná přihlášená relace, zkouška neobnovovala účty a nezapisovala odpovědi. Produkční příznak UAT zůstává vypnutý |

Otevřená stránka se sama při startu nepřekreslí. Při dalším načtení se odkaz skryje. Při pozdním odeslání platí kontrola na serveru. Pro případnou lidskou přejímku ověřit na přihlášeném profilu s budoucím termínem cíl odkazu a po začátku stránku znovu načíst.

## KIS-UX-06

**Dokončeno** · [Výsledek KIS-UX-06](#výsledek-kis-ux-06) · Obě role a úklid na produkci PASS. Níže je chronologie včetně původních omezení.

22. 12. 2026 · Marek a vývoj KIS. Větev `codex/kis-ux-rodina-uat-20261222` v `evidencePavel-ux-20261221`. Vlastník schválil sloučení dokladu #682 a přihlášenou přejímku na produkci pro rodiče i závodníka po vydání #677. Bez nového nasazení aplikace. Koordinace se správou větví a samostatným #678.

Cíl je přihlášení obou rolí přes skutečný formulář ve dvou oddělených relacích a kontrola přehledů, nabídky účasti, správnosti cílů a uzávěrky. Použít jen vyhrazená testovací data, bez odpovědí skutečných členů, zasílání zpráv, objednávek a plateb. Rozlišit prázdnou nabídku, případ s otevřeným formulářem a již zahájený trénink. Závislosti jsou živá verze 06ab3a0a, vyhrazená testovací rodina a chráněné prostředí. Nejprve ověřit [pravidla produkční zkoušky](../../PRODUKCNI-UZIVATELSKE-TESTOVANI.md) a [stav TEST profilů](../../PRODUKCNI-UAT-UCTY-A-DATA.md). Uložit jen neosobní výsledky.

[#682](https://github.com/KovoPraha/evidenceTreninku/pull/682) po 12/12 kontrolách sloučen do main de6e635c, shoda s d337f20e. Spuštěna [čtecí kontrola připravenosti](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51083713958).

Kontrola připravenosti 51083713958 vrátila ready=false. Aktivní rodiče 2/2, aktivní dětské přístupy 0/2, očekávané schválené vazby 0/2, testovací trénink 0. Konfigurace okna končí 22. 10. 2026 a obecné schválení UAT je vypnuté. Stávající workflow pro nákup rodičem nemá kroky pro účast ani přihlášení sportovce. Vlastníka jsme požádali o schválení cílené přejímky přes chráněný test a oddělené dočasné identity.

Po sloučení #682 prošly [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51083437584), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51083437406), [kvalita PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51083437451) a [kontrola hlavní větve](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51083436804). Místní přihlášená zkouška přechodu přes začátek tréninku pro obě role PASS, dvakrát ověřený úklid. Produkční přihlášení obou rolí NOT RUN.

### Příprava před schválením vyhrazených dat

- Chrome na produkci 22. 12. kolem 15:50 SEČ otevřel z přehledu rodiče správný návrat po přihlášení. Z odkazu Můj sport byl přepínač samostatného sportovce předvolený. Obě relace skončily na přihlášení. Bez odeslání údajů. Žádné otevřené testovací přihlášení.
- Místní izolovaná MariaDB, PHP 8.2 a Chromium, šířky 390 a 1366 px, dvě samostatné relace. Přihlášení rodiče i sportovce PASS. Při prvním průchodu bylo nutné zpřesnit hledání názvu tréninku na přesnou shodu. Poté cíle A a B před začátkem shodné u obou rolí (−60 a −58 s), správný profil dítěte, volby ano i ne. Po načtení v +3 a +4 s zůstal A v programu rodiny bez odkazu a B vedl na svůj formulář. Obě role 2 → 1 formulář, bez vodorovného přesahu, bez chyb skriptu, po jednom přihlášení, bez odeslání účasti.
- Úklid místně PASS i po opakování. Další zkouška odmítla osm stavů včetně kolize označení, cizího rodiče, záměny termínu a chybějícího souboru s rozsahem. Ověřeno vrácení transakce. Po uzavření 0 aktivních přístupů, 0 odpovědí. `TrainingRsvpTest` PASS 17 testů, 124 tvrzení.
- Produkční přihlášení a případná zkouška na fyzickém telefonu NOT RUN. Místní simulace šířky displeje neposuzuje pohodlí skutečného uživatele. Ze zkoušky nelze odvodit uložení účasti ani chování při souběhu odpovědí.

### Původní návrh pro vyhrazený produkční běh

Po samostatném souhlasu vlastníka a úspěchu kontrol lze sloučit [ruční test](../../../.github/workflows/rsvp-browser-uat.yml) do chráněné hlavní větve. Bez vydání webu a bez změny globálního nastavení UAT. Vyžaduje prostředí production, volnou skupinu produkčních běhů a aplikaci 06ab3a0a. Pouze pro tuto přejímku použít potvrzení `TEST-RODINA-677`, ne v posledních 45 minutách pražského dne. [Příprava a úklid](../../../.github/scripts/rsvp-browser-uat.php) používá pouze vyhrazeného TEST správce jako autora, náhodná hesla a unikátní rozsah jednoho běhu. Bez zakládání produktů nebo zásahu do původních TEST rodin.

[Prohlížeč](../../../.github/scripts/rsvp-browser-uat.cjs) má dvě relace, jednu dočasnou rodinu, samostatný přístup sportovce a dva neveřejné tréninky na vlastní jednodenní soupisce mimo sdílený závodní kalendář. Test pokrývá osobní přehled závodníka a rodinnou účast. Povolí jediný POST přihlášení za každou roli. Přípravu znovu nespouštět při neznámém výsledku zápisu.

Vždy zkontrolovat krok uzavření i při selhání prohlížeče. Vyžadovat `closed=true active=0 answers=0`. Zruší se oba termíny, členství na soupisce i vazba rodiče, uzavře se soupiska, profil se archivuje, zneplatní se relace a přístupy. Uzavřené TEST záznamy a auditní historie zůstanou v databázi. Po tvrdém přerušení před potvrzeným úklidem použít samostatné `UKLID-677` a přesný `cleanup_tag` z původního běhu. Při chybě rozsahu zastavit a posoudit stav, nikdy nerozšiřovat výběr na jiné účty.

Převzato [#678](https://github.com/KovoPraha/evidenceTreninku/pull/678) z main 2bf4d09f. Návrh chráněného testu se předává samostatně přes GitHub. Čeká na schválení sloučení a dočasných TEST dat. Žádná aktivace ani nové nasazení.

### Produkční přejímka po #683

Vlastník 22. 12. 2026 schválil sloučení [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) i použití dočasné rodiny a neveřejných tréninků včetně následného úklidu. Test 5bb46164 po 12/12 kontrolách sloučen nad 2bf4d09f, výsledek b5f8f0f8 je obsahově totožný. Marek a vývoj KIS, doklad na větvi `codex/kis-ux-rodina-doklad-20261222` v původní pracovní kopii. Po koordinaci s úklidem následuje izolovaný běh a ověření uzavření.

[První běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51095937885) FAIL v přípravě prohlížeče. Ubuntu 26.04 z ubuntu-latest odmítl Playwright 1.56.1. SSH, příprava rodiny i přihlášení přeskočeny. Odstranění dočasných souborů běhového prostředí PASS. Na produkci nevznikla data k uzavření.

Jednořádková oprava prostředí testu na téže větvi dokladu. Playwright 1.56.1 má pro ubuntu-24.04 závislosti a instalační plán Chromium 1194. Ověřen přesný rozdíl proti #683, syntaxe YAML, Bash a odkazy dokumentace. Po kontrolách zopakovat schválený scénář.

[#685](https://github.com/KovoPraha/evidenceTreninku/pull/685) po 12/12 kontrolách v main jako 9f003085, strom odpovídá 9c1ad4db. Změněn pouze systém pro spuštění testu a doprovodná dokumentace. [Produkční přejímka](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099507513) spuštěna z této revize. Doklad na větvi `codex/kis-ux-rodina-vysledek-20261222`. Souběžné vlákno spravuje #684 a zdrojové větve. Žádné nové vydání aplikace.

Kontroly po sloučení #683 PASS · [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51095871554), [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51095871478), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51095871555) a [kontrola hlavní větve](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51095872102). Místně zopakováno s Playwright 1.56.1, dvěma relacemi a časovým odstupem 150 s. Obě role PASS, 2 → 1 formulář, po úklidu 0 aktivních přístupů a 0 odpovědí. Prošlé okno i cizí označení byly odmítnuty. Regrese účasti 17/17, 124 tvrzení.

### Výsledek KIS-UX-06

**PASS 22. 12. 2026 od 16:43 do 16:47 SEČ.** [Běh 51099507513](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099507513) na Ubuntu 24.04 s Playwrightem 1.56.1 otevřel živý portál kis.kovopraha.cz. Test vyžadoval vydanou revizi 06ab3a0a (#677) a dva skutečné průchody přihlašovacím formulářem v oddělených relacích Chromium. Každá role se přihlásila jednou. Před začátkem i po něm proběhlo načtení přehledu a kontrola na šířkách 390 a 1366 px. Časy jsou odchylky okamžiku dokončení kontroly od začátku tréninku A.

| Role a cesta | Před začátkem A | Po novém načtení | Výsledek |
| --- | --- | --- | --- |
| Rodič, Sportovní přehled | −141 s, dvě účasti, odkaz A otevřel formulář pro správné dítě | +6 s, A zůstal v rodinném programu bez odkazu na účast, odkaz B otevřel formulář pro stejné dítě | PASS |
| Závodník, Můj sport | −139 s, dva formuláře, odkaz A vedl na správný trénink | +8 s, odkaz i formulář A chyběly, odkaz B vedl na jediný dostupný formulář | PASS |

Obě role mířily na tytéž dva termíny a u otevřených formulářů měly volby ano i ne. Kontrola nezachytila vodorovný přesah ani chybu JavaScriptu. Jediným odeslaným formulářem v každé relaci bylo přihlášení.

**Úklid PASS v 16:47:10 SEČ.** Rozsah `ux510995075131` prošel kontrolou identity. Oba přístupy byly deaktivovány, hesla vyměněna a relace zneplatněny. Vazba byla odvolána, členství na soupisce ukončeno, samostatná soupiska uzavřena, profil archivován a oba tréninky zrušeny. Kontrola po zápisu vrátila `closed=true active=0 answers=0`. Odstranění pomocných souborů a dočasných přístupů z pracovního prostředí prošlo. Uzavřené záznamy TEST a auditní historie zůstaly v databázi. Není potřeba znovu spouštět úklid.

**Rozsah výsledku.** Přihlášená automatizovaná přejímka osobní a rodinné účasti splněna. Bez změny původních uživatelů, plateb a obecného okna UAT. Závodník používal samostatný přístup sportovce a izolovanou soupisku mimo sdílený kalendář týmu. Test neověřoval zápis odpovědi, aktualizaci bez obnovení stránky, skutečný telefon ani lidské hodnocení pohodlí. Zkouška nezakládá oprávnění k dalšímu produkčnímu běhu.

Po sloučení #685 PASS · [testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099476172), [PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099476398), [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099476345) a [kontrola hlavní větve](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099474063). Doklad porovnán s výstupem všech dvanácti kroků běhu 51099507513 včetně čtyř měření, shody termínů a úklidu.

Před předáním převzato [#684](https://github.com/KovoPraha/evidenceTreninku/pull/684) z main 57621529 včetně DOC-UX-05. Následuje samostatný dokumentační PR s výsledkem, bez dalších zásahů do provozu.
