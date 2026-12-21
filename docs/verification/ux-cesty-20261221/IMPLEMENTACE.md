# KIS-UX-02

21. 12. 2026 · Marek a vývoj KIS · IMPLEMENTOVÁNO / CI KÓDU PASS / LIDSKÁ PŘEJÍMKA OTEVŘENA · codex/kis-ux-overeni-20261221 v evidencePavel-ux-20261221. Navazuje na [#663](RESULTS.md), [#660](../../UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) a sdílenou realizaci [#667](https://github.com/KovoPraha/evidenceTreninku/pull/667). Vlastník schválil realizaci, testování, zápis výsledků a koordinaci. Vydání základní větve řídí KIS-CESTY-02. Tento doplněk nemění přepínače ani produkční data.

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

Pro další pozice použít [scénáře všech 11 pozic](RESULTS.md#všech-jedenáct-pracovních-pozic). Fyzický telefon, živé platby, vratky, odeslání oznámení, uživatelská přejímka a produkční aktivace doplňku #669 zůstávají NOT RUN.

### Společná revize

[PR #669](https://github.com/KovoPraha/evidenceTreninku/pull/669) · větev codex/kis-ux-overeni-20261221. Po sloučení #667 a #670 převzat main f8161d19. Ponechána novější přímá odpověď a podmíněná nástěnka z #667, doplněn stav bez tréninků a kontrola výběru dítěte. Znovu PASS celý KisJourneys.cjs nad vzniklou kombinací, 390 px, lokální MariaDB 10.4.32. Aktualizovány kontrolní součty dvou cíleně změněných šablon při zachování testů původního načtení stylů. Dokumentace 80 řádků, 7 278 odkazů a žádná chyba.

První širší běh na Windows před sjednocením s main měl 5 selhání z 2 712 testů, 8 přeskočených. Vedle opraveného rozsahu CURRENT šlo o vynucenou lokální URL, nedostupnou funkci OPcache a dva testy práv souborů. První CI #669 nad rozpracovaným #667 selhalo také na formátu, PHPStan a kontrolních součtech. Rozhodující je nová [kontrola spojeného PR](https://github.com/KovoPraha/evidenceTreninku/pull/669/checks). Sloučení a produkční vydání tohoto doplňku NOT RUN.

Po přesměrování PR na main doplněna kontrola vyhledání přes #1, odmítnutí #1x a dokladu tvořeného mezerami. V místní MariaDB 10.4.32 se stejnou službou a dvěma dočasnými tabulkami PASS · první potvrzení změnilo rezervaci, druhé nic nezměnilo, jeden záznam v historii a prázdná fronta. V nové relaci původní zkušební rezervace stále neuhrazená. Lokální kontrola stylu 12 PHP souborů PASS, git diff --check PASS.

### Předání #669

21. 12. 2026 · [revize f1a922a1](https://github.com/KovoPraha/evidenceTreninku/commit/f1a922a1f1b4f4fdfaf1ad15bedc45418cb7945e) na větvi codex/kis-ux-overeni-20261221 nad main f8161d19. Push a [návrh PR #669](https://github.com/KovoPraha/evidenceTreninku/pull/669) PASS. Po této revizi následuje pouze zápis dokladu. Před sloučením zkontrolovat kontroly posledního commitu. Prototyp z jiné větve nepřidávat.

- GitHub CI PASS 18/18. [PHPUnit a integrační testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426219) zahrnují 2 716 testů / 65 106 ověření, samostatně tři testy unixových oprávnění / 45 ověření a obě verze MariaDB 10.3 a 11.4. [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426422) PASS.
- Obě verze MariaDB s prohlížečem PASS pro [rodinu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426405), [kalendář](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426222) i [pracovní plochy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426283). [Dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50787426288) a CodeQL PASS.
- Místní výběr 190/191 PASS, kvůli nenačtenému OPcache jeden FAIL. Opakování celého GlobalFunctionAvailabilityTest s rozšířením pro jediný proces PASS 3/3 a 13 ověření. Samostatně CustomerJourneyTest po přidání kontrol PASS 2/2 a 28 ověření. Testovací servery zastaveny. Bez změny instalace PHP.
- Otevřené kroky pro #669 jsou revize, sloučení, řízené vydání a lidská přejímka. Stav #667 a #670 je oddělený. Bez nového importu, přepnutí rolí uživatelům, automatického párování nebo ostré transakce.

## Vydání PR #669

21. 12. 2026 · Marek a vývoj KIS · codex/kis-ux-669-vydani-20261221, evidencePavel-ux-20261221. Vlastník výslovně schválil sloučení #669 do main, produkční nasazení, následnou kontrolu a předání. Vydání zahrnuje #667 a #670. Závisí na zelených kontrolách přesné revize a chráněném postupu včetně zálohy. Bez importů, změn přepínačů, živých nákupů či schválení lidské přejímky. Prověřit veřejné průchody i ochranu neveřejných stránek, dostupné přihlášené průchody oddělit od simulací. Při chybě zastavit, vyhodnotit fázi vydání a rozsah dopadu. Aktuální stav patří do [CURRENT](../../CURRENT_STATE.md).

Vlastník schválil vydání #669. Po 18/18 kontrolách d9e619d5 nad f8161d19 zvoleno jediné vydání včetně #667 a #670, bez souběžného nasazení nebo změny nastavení. Další krok je sloučení a ověření main.

Sloučeno jako e5dae9fc. Strom Git přesně odpovídá d9e619d5, proti poslednímu vydání c899f8e6 nepřibyla žádná migrace. Koordinace se souběžnou správou větví a v diskusi #667. Další krok je dokončit kontroly a nasadit přes chráněný workflow.
