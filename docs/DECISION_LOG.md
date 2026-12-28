# Rozhodovací log a rejstřík uzavřených plánů
[KIS-KNIHOVNA-11](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-11) · 28. 12. 2026 · Kvůli PKSA-6wck-thwd-6py1 opravit pouze verzi nepřímé závislosti dompdf. Zachovat povinný audit i původní rozsah vydání.
[KIS-KNIHOVNA-11](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-11) · 28. 12. 2026 · Tlačítko a náhradní ruční výběr sdílet s importem. Použít údaje načtené po kontrole vlastníka. Počet článků může růst a série může obsahovat i kapitoly bez textu.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Při starém seznamu v chatu nabídnout soukromou kontrolu spojení přes pevné čtení přehledu. Žádné libovolné operace, přenos názvů nebo zápisy do knihovny. Počet nástrojů serveru a dostupnost v konkrétním klientovi ověřovat odděleně.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Při přechodu na pki-framework 1.6.5 zůstal potřebný polyfill jen ve vývojovém oddílu zámku Composeru. Přepočítat zařazení stejné verze a ověřovat i instalaci bez vývojových balíčků v každém CI.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · #689 pouze ověří stávající identitu importu a shodu obou oprávnění MCP na serveru. Dočasné vstupy z prvního pověření není důvod obnovovat ani znovu předávat.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Použít stávající chráněný postup se zálohou konfigurace a ověřením v novém procesu. Samostatné stupně umožní vrátit jen zápis nebo i čtení bez výpadku dosavadní knihovny.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Ze souhrnů obou MariaDB u #688 vychází 394 tabulek / 184 migrací proti 350/163 (plánovač, prohlídky) a 351/164 (účast). Posunout očekávaný rozdíl přesně o +3/+1 pro KIS-KNIHOVNA-10, ostatní parametry porovnání zachovat.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Pořadí, zadání a závislosti ukládat jako jeden dokument s revizí série, aby se díl nepřesunul během souběžné úpravy. Verze textů a potvrzení zápisů odděleně. Závislost opravit cíleně v samostatném commitu ece21572, zachovat audit.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Pracovní série budou oddělené od kb_versions. Běžné koncepty vidí i další šéfredaktoři, proto by pouhé skrytí položky nestačilo.
[KIS-KNIHOVNA-10](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · 28. 12. 2026 · Vlastník vybral soukromou přípravu etap 1–3. Plánované názvy a rozpracované kapitoly nesmějí být vidět ani jako zamčené položky. Stávající katalog zůstane beze změny. Ostatní zlepšení zůstávají návrhy.
[KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · 22. 12. 2026 · Přijmout osobní a rodinné odkazy po opětovném načtení podle výsledků [Produkční přejímka](https://github.com/KovoPraha/evidenceTreninku/actions/runs/51099507513). Ponechat uzavřenou historii TEST. Žádné opakování zápisu ani další běh úklidu. Fyzický telefon a lidské posouzení pohodlí zůstávají mimo tento automatizovaný důkaz.
[KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · 22. 12. 2026 · Pro dokončení schválené přejímky připnout jen systém hostitele testu na ubuntu-24.04. Balíček Playwright 1.56.1 pro něj obsahuje seznam závislostí a příkaz install --dry-run chromium vybral sestavení 1194. Postup, rozsah zápisů, ochrana prostředí i aplikace zůstávají shodné s #683.
[KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · 22. 12. 2026 · Souhlas vlastníka omezený na přihlášenou přejímku [#683](https://github.com/KovoPraha/evidenceTreninku/pull/683) a úklid jejího testovacího rozsahu. Ponechat vydání #677, ostatní účty i globální UAT beze změny. Výsledek přihlášení, časové hranice a uzavření posoudit samostatně.
[KIS-UX-06](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-06) · 22. 12. 2026 · Původní hromadná příprava TEST dat vytváří také nabídky, akce a prodejní položky. Pro účast stačí jedna oddělená rodina, dvě běžná přihlášení a dva neveřejné termíny. Není zapotřebí měnit stávající hesla ani uvolňovat objednávky a platby. Do rozhodnutí vlastníka probíhá příprava jen na místní ukázce.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Zachovat 06ab3a0a jako vydanou revizi. #679, #680 a #681 mění jen čtecí zkoušku, její ověření a dokumentaci. V přehledech odlišovat výsledek na serveru, dostupnost vzorku v produkčních datech a přihlášenou přejímku.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Pro test účasti použít samostatné připojení se SET SESSION TRANSACTION READ ONLY. Výslovná transakce při načtení soupisky vyvolala SELECT FOR UPDATE, který MariaDB v transakci pouze pro čtení odmítla. Měsíční plán si ponechá svou transakci. Standardní stránka soupisek čte bez této explicitní transakce. Bez změny chování aplikace či zápisových kontrol.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Oprava čtecí kontroly v rámci schváleného testu zachovává porovnání celého aplikačního stromu. Pouze pro probe vyžaduje přesný pár předků 06ab3a0a a 16bb8ce2. První krok může měnit jen daný test, scénář PHPUnit a dokumentaci. Druhý jen dokumentaci a tento workflow. Beze změny přístupu k hostingu a podmínek zápisového režimu.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Vlastník navíc výslovně schválil po úspěšných kontrolách sloučení samostatného PR jen s čtecím testem a jeho dokumentací. Prostředí production vyžaduje chráněnou větev a kontrola plánu běží pouze z main. Po sloučení spustit probe nad nasazenou revizí #677, bez opětovného vydání aplikace.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Vlastník výslovně schválil sloučení a produkční vydání [#677](https://github.com/KovoPraha/evidenceTreninku/pull/677). Použít standardní chráněný postup bez importu kroužků a bez přiznání UAT. Ověřit hlavičky přímo na webu a dostupnost účasti na produkční verzi bez zásahu do skutečných odpovědí.
[KIS-UX-05](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-05) · 22. 12. 2026 · Apache s výchozí dobou JPEG 14 dní zopakoval oba max-age. Explicitní Expires odvozené ze stejné hodiny odstranilo druhou hodnotu při GET i HEAD a ponechalo statické obrázky beze změny. V rodinném programu samotné UID neprokazuje otevřený formulář, například u náhrady mimo soupisku. Odkazy proto vycházejí z oprávněných odpovědí pro datum, plán a osobu před filtrem dítěte. Pro pozdější měsíc dočíst pouze chybějící interval programu, vyhnout se čtení všech měsíců mezi nimi.
[KIS-UX-04](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-04) · 21. 12. 2026 · [Návrh #675](https://github.com/KovoPraha/evidenceTreninku/pull/675) 0f0542ef nad d5e1265e prošel 12/12 kontrolami. Vlastník schválil jedno chráněné vydání. Pro srovnání použít stejný prohlížeč, výřezy 390 × 844 a 1 366 × 900 a pět opakování na živé síti bez mezipaměti prohlížeče. Celou sadu obrázků změřit jednou před a jednou po změně. Pokračovat po ověření výsledné revize.
[KIS-UX-04](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-04) · 21. 12. 2026 · V živé nabídce bylo 26 karet a 26 různých URL obrázků. Při prvním otevření se přeneslo 1 417 530 B při 390 px a 1 150 854 B při 1 366 px včetně fotografie dole. Původní JPEG mají až 1 800 px, karta je vysoká nejvýše 148 px. Pro malé zobrazení zvolit zmenšený náhled uložený mimo veřejné soubory a načíst dolní fotografii až u její sekce. Vybírat podle skutečného uloženého souboru, ne podle názvu skupiny. Pro srovnání použít stejnou sadu 26 skupin v místní SQLite a Chromium se simulovanou sítí.
[KIS-UX-04](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-04) · 21. 12. 2026 · [Doklad #674](https://github.com/KovoPraha/evidenceTreninku/pull/674) sloučen po 12/12 kontrolách jako d5e1265e. Strom shodný s b3d54ee5. Koordinace se správou větví. Nejprve ověřit, které soubory prohlížeč skutečně stahuje a kdy. Zachovat možnost zobrazit původní obrázek při chybějícím náhledu.
[KIS-UX-03](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-03) · 21. 12. 2026 · Vlastník schválil přijetí dokladu #671 a opravy #672 v tomto pořadí. Podklad #671 obsahuje pouze dokumentaci. Pro zachování společné historie obou větví upřednostnit spojení #671 se zachováním commitů a poté zkontrolovat změny #672 proti main. Jediné chráněné vydání až pro výslednou revizi. Před změnou cíle CI PASS 12/12 a 7/7, lokální test návratu a resetu PASS na obou šířkách.
[KIS-UX-03](verification/ux-cesty-20261221/IMPLEMENTACE.md#kis-ux-03) · 21. 12. 2026 · Ztráta filtrů při změně skupiny v #669. Uložit seznam cílových odkazů před úpravou jejich adres. Samostatná oprava bez dalšího vydání.
[KIS-UX-02](verification/ux-cesty-20261221/IMPLEMENTACE.md) · 21. 12. 2026 · Vlastník schválil vydání #669. Po 18/18 kontrolách d9e619d5 nad f8161d19 zvoleno jediné vydání včetně #667 a #670, bez souběžného nasazení nebo změny nastavení. Další krok je sloučení a ověření main.
[KIS-UX-02](verification/ux-cesty-20261221/IMPLEMENTACE.md) · 21. 12. 2026 · E0 · Základ d6d4f0f9 přebíráme přímo z #667, abychom nezdvojili dvě implementace. Původní codex/kis-ux-etapy-20261221 nezahrnovat do vydání. V prototypu prošla E1 (112 testů, 4 312 kontrol) i nákup dvou dětí v Chromium. Statická kontrola odkazu v E2 selhala v 1 ze 70 testů. Výsledky dále patří společné verzi. Další krok je ověření a doplnění finanční fronty pro placené lekce bez objednávky.
## 21. 12. 2026 · KIS-CESTY-02

[KIS-CESTY-02](UI_UX_AUDIT_2026-12-01.md#kis-cesty-02) · Na pokyn vlastníka přijaty návrhy KIS-CESTY-01. Přednost mají úplná fronta před stránkováním a ověřené stavy před domnělým potvrzením. Sdílet existující pravidla rolí, kapacit, plateb a souhlasů. Měření bez osobních údajů.

## 22. 12. 2026 · DOC-UX-05

[DOC-UX-05](verification/branch-documentation-audit-20261121/RESULTS.md#doc-ux-05) · Po sloučení porovnat přesné stromy Git a chránit revize při odstranění. Podobnost názvů větví není dokladem převzetí. #677 spravuje samostatné vlákno. Větev dokladu #682 má stejné číslo vydání v názvu jako část uklízených větví. Rozhodují přesná jména a revize zdrojů PR, nikoli společná předpona. Po samostatném souhlasu vlastníka pro #682 ověřit CI přímo na sloučení #678, protože main už obsahuje také #683. Před sloučením #684 počkat na dokončení #685 a uvolnění main, aby přejímka původního vlákna mohla pracovat s přesnou revizí.

## 21. 12. 2026 · DOC-REMOTE-04

[DOC-REMOTE-04](verification/branch-documentation-audit-20261121/RESULTS.md#doc-remote-04) · Po squash merge nemusí být původní revize předkem main. Proto před úklidem uchovat úplný archiv s názvy a revizemi. Při souběhu má zachování živé práce přednost i u již archivovaných větví. U čtyř větví nejprve nahradit odkazy v main, aby historické doklady zůstaly použitelné.

## 21. 12. 2026 · DOC-LOCAL-03

[DOC-LOCAL-03](verification/branch-documentation-audit-20261121/RESULTS.md#doc-local-03) · Po sloučení squash se mohou lišit původní revize. Proto před odstraněním dokončených větví uchovat přesné objekty Git i mapování pracovních kopií v soukromém archivu. Živé změny jiných vláken zůstávají na místě. Kopie s rozpracovanými soubory byly ponechány i při existenci zálohy. [Výsledek](verification/branch-documentation-audit-20261121/RESULTS.md#doklad-místního-úklidu).

## 21. 12. 2026 · DOC-BRANCH-CLOSE-02 · uzavření

[DOC-BRANCH-CLOSE-02](verification/branch-documentation-audit-20261121/RESULTS.md#doc-branch-close-02) · Historické revize zůstávají dohledatelné přes původní PR. U souběžných změn rozhoduje shoda obsahu a důkazy v [#661](https://github.com/KovoPraha/evidenceTreninku/pull/661). Tím se zachovají i podklady odložených změn bez vracení dřívější konfigurace.

## 21. 12. 2026 · UX-CESTY-01

[UX-CESTY-01](UI_UX_AUDIT_2026-12-01.md#ux-cesty-01) · Vývoj doporučuje nejprve ověřit úplnost finančních úkolů a cestu platby za lekci. [Důvody a meze](verification/ux-cesty-20261221/RESULTS.md). Samotný počet funkcí ani odezva serveru nevystihují náročnost obsluhy. Návrhy jsou KONCEPT, bez schválení realizace.

## 21. 12. 2026 · KIS-CESTY-01

[KIS-CESTY-01](UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) · Vlastník žádá návrhy. Vývoj upřednostnil riziko přehlédnuté vratky před přestavbou navigace na základě testu 201 objednávek. Počet stránek ani HTTP 200 neprokazují použitelnost. Rozhodnutí o implementaci zůstává otevřené.

## 21. 12. 2026 · DOC-BRANCH-CLOSE-02

[DOC-BRANCH-CLOSE-02](verification/branch-documentation-audit-20261121/RESULTS.md#doc-branch-close-02) · Staré přehledy by obnovily již překonané stavy. Zachovat tematické doklady a revize, odložit P15 do S0 a měření #384 do nového požadavku. #581 a #640 nahradily novější změny. Archivace bez mazání větví až po ověření nástupce.

## 21. 12. 2026 · KIS-KNIHOVNA-09

[KIS-KNIHOVNA-09](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-09) · Po každé změně nástrojů v Sites ověřit konkrétní názvy a vstupy i v připojeném klientovi. Při neshodě použít Znovu načíst nástroje ve správě aplikace a ověřit výsledek. Samotný úspěch vydání a funkční staré příkazy neprokazují aktualizaci katalogu.

## 20. 12. 2026 · KIS-KNIHOVNA-09

[KIS-KNIHOVNA-09](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-09) · 21. 12. schváleno. Oddělit uložení s obrázky od čistě textového. Přenášet jen vybrané soubory přes privátní doplněk a omezit cíle stažení. Uložit výhradně při shodě všech značek a obrázků. Žádné automatické vydání, veřejné odkazy ani přístup k celému vláknu.

## 20. 12. 2026 · KIS-KNIHOVNA-08

[KIS-KNIHOVNA-08](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-08) · Přenášet obrázky přes ověřené soubory v editoru. Nepřipojovat externí zdroje, obsah dokumentu neukládat jako veřejný odkaz. Zachovat soukromí konceptů.

## 20. 12. 2026 · KIS-KNIHOVNA-07

[KIS-KNIHOVNA-07](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-07) · Úpravu vydaného článku navázat na stabilní ID. Měnit jen vybraná místa s kontrolou verze. Soukromé rozhraní nepředává cizí koncepty, přílohy ani přístupové údaje do chatu.

## 20. 12. 2026 · KIS-ROSTER-CALENDAR-02

[KIS-ROSTER-CALENDAR-02](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#kis-roster-calendar-02) · Vlastník žádá nejprve analýzu. Vývoj navrhuje samostatný měsíční pohled. Kalendář odpovědí po začátku skrývá termíny a rozšíření cílových soupisek by měnilo právo potvrdit účast. Obě statické makety používají totožný ukázkový rozpis, aby se dalo porovnat hledání podle disciplín a podle času. Vlastník zvolil obě varianty, výchozí A na počítači, B na mobilu a výběr při tisku. Rozšíření čtení určuje přímé závodní členství podle explicitního zaměření v [evidenci členů](MEMBER_EVIDENCE_IMPLEMENTATION_2026-11-02.md). Kroužek zůstává u vlastních termínů. Dne 21. 12. po inventuře Marek schválil přímou změnu zaměření samostatných soupisek MTB, Silnice a Dráha pod Závodním týmem. Kód skupiny ani názvy samy o sobě přístup neudělují. Hosting vyžaduje samostatný soukromý PHP soubor. Při opravě pouze workflow a dokumentace ověřit shodu nasazeného rodiče s aktuální aplikací a ověřit jeho SHA na serveru.

## 20. 12. 2026 · KIS-KNIHOVNA-06

[KIS-KNIHOVNA-06](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-06) · Pořadí navázat na stabilní ID článku a skupinu, odděleně od verzí textu. Po ručním seřazení přidat nezařazené články na konec. Ponechat volbu návratu k nejnovějším vydáním. Změny uložit až výslovným potvrzením celé skupiny.

## 20. 12. 2026 · KIS-KNIHOVNA-05

[KIS-KNIHOVNA-05](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-05) · Řadit podle existujícího publika. Více skupin znamená více odkazů na stejný článek, celkem jej počítat jednou. Zamčený článek uvést zvlášť pod Pouze osnova, protože se jeho skupiny nepředávají čtenáři.

## 20. 12. 2026 · KIS-KNIHOVNA-04

[KIS-KNIHOVNA-04](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-04) · Použít stávající soukromý doplněk a parser KIS 1. Strojový přístup svázat s konkrétním vlastníkem, nezávisle odvolat a znovu ověřit oprávnění v každé transakci. Shodný blok vrátí původní koncept. Bez čtení obsahu, přepisu, výběru publika a publikování.

[KIS-KNIHOVNA-04](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-04) · První etapa je schválená. Použít dočasný náhled s kontrolním kódem a ověřit viditelné použití nástroje v chatu. Samotný kód může napodobit i běžná odpověď. Přístup jen vlastníkovi, bez klíčů KIS. Po chybě ručního výběru v mobilu nejdřív ověřit použití přímou žádostí ve stejném vlákně. Volání z Codexu funguje, příčina v mobilním klientovi zůstává otevřená.

[KIS-KNIHOVNA-04](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-04) · KONCEPT. Starší větev obsahuje odlišný formulář a krátký pokyn. Při dalším vývoji vycházet z aktuálního main. O volbě hostování má rozhodnout zkouška v cílovém klientu. Připojení k produkci zůstává samostatným rozhodnutím.

## 19. 12. 2026 · KIS-KNIHOVNA-03

[KIS-KNIHOVNA-03](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-03) · Podle žádosti vlastníka zachovat schválené znění v soukromém formuláři. Kopie i ruční výběr čtou stejný text. Hodnoty zařazení vycházejí ze stejných seznamů jako kontrola importu.

## 19. 12. 2026 · KIS-POZICE-01

[KIS-POZICE-01](KIS_ADMIN_UX_2026-12-13.md#kis-pozice-01) · Vědomé přepnutí zachová oddělení pozic. Server uchová cíl původního čtení, uživatel potvrdí změnu přes stávající auditovaný formulář. Samostatný vstup do knihovny neprozradí soukromé nástroje.

## 19. 12. 2026 · KIS-KNIHOVNA-02

[KIS-KNIHOVNA-02](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-02) · Pokyn pro převod textu a ovládání schránky jsou součástí výhradně soukromé stránky. Sdílené skripty a styly neměníme.

[KIS-KNIHOVNA-02](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-02) · Ověření identity je nezávislé na přepínači rolí. Soukromé rozhraní nesmí přidávat do veřejných skriptů návod ani informace o zdroji textu.

[KIS-KNIHOVNA-02](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-02) · Vlastník schválil produkční nasazení pouze pro vlastní účet. Bez přímého propojení a bez změn měření.

## D2026-12-19-SEC03

Pro místní režim Windows ověřujeme přímé spojení na obou koncích a platný lokální název. Pouhé rozpoznání názvu neplní [pravidlo lokální výjimky](session-security.md). Jedna společná kontrola platí pro příznak Secure i pro vývojový náhled obnovy hesla. Zachovává lokální XAMPP, HTTPS a linuxové chování. Kvůli chybějícím právům k symlinkům na Windows načítají obě testovací instalace bota přímo skutečnou službu. Kontroly oprávnění zůstávají stejné. [Rozsah a testy](SECURITY_AUDIT_2026-11-08.md#sec03).

## D2026-12-18-KIS-KNIHOVNA

[KIS-KNIHOVNA-01](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md) · První klubová přejímka probíhá se samostatným pověřením a bez sběru údajů o čtení. Úspěšné načtení konfigurace dokládá provozní stav, přihlášené scénáře hodnotí tester zvlášť.

[KIS-KNIHOVNA-01](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md) · Dočasný vstup jmenování v chráněném prostředí a kontrola proti skutečnému přihlášení chrání identitu vlastníka před zveřejněním a záměnou.

[KIS-KNIHOVNA-01](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md) · Pro první klubové testování vlastník povolil nasazení a jmenovité pověření svého účtu, oba druhy měření zůstávají vypnuté. Přihlašovací údaj nevkládat do veřejného repozitáře ani logu.

Guzzle 7.19.1 vyžaduje také PSR-7 2.13.8. Obojí je v odděleném commitu kvůli PKSA-m2sm-vwsc-j9wy. První jmenování může při absenci jiného správce vyřešit pouze řízené CLI. Vydání z vlastního konceptu zachová autora článku. Povýšení náleží vydání.

Přístup ověřovat podle skutečného přidělení. Kvůli ochraně soukromí mají otevření a čas samostatné vypínače, výchozí stav vypnuto.

Vlastník žádá pouze návrh [KIS-KNIHOVNA-01](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md). Vývoj k diskusi doporučuje vlastní knihovnu v KIS s výslovným přístupem. Zprávy nástěnky mají jiné příjemce a životní cyklus. Volba je KONCEPT, realizace ani přenos obsahu nejsou schválené.

Vlastník upřesnil samostatné skupiny trenérů s možností omezit publikum každého článku a společnou redakci. Každý pověřený vydavatel může upravit a vydat i cizí článek. Tím odpadá odvozování přístupu od soupisek i omezení redakčních změn na autora. Pozdější upřesnění níže omezuje rozsah společné redakce.

Vlastník následně výslovně žádá společný přehled všech vydaných názvů a generovaných osnov pro členy knihovny. Trenér tak zjistí, že existuje materiál pro jinou skupinu. Plné znění je omezené. Každý zapojený trenér může publikovat pro vlastní skupinu, koncept je soukromý. Právo šéfredaktora je samostatné, protože správci systému nemají mít automatický přístup k metodice. Správce jej smí přidělit osobě určené vlastníkem.

**Aktuální upřesnění vlastníka 18. 12.** Návrh sdílené redakční kopie i dřívější režim pouze pro autora jsou nahrazeny. Každý koncept včetně příloh vidí výhradně jeho autor a šéfredaktor. Trenér samostatně píše, ukládá koncepty a vydává ve své skupině. Veškerá práce včetně štítků a kategorizace probíhá ve vizuálním editoru KIS v prohlížeči. Tím není žádný trenér závislý na chatu. Volitelné pozdější založení konceptu z vlákna je jen pro Marka a neplyne ani z role šéfredaktora. Pověření k vývoji či vydání tím nevzniká.

**Přístupy, další upřesnění 18. 12.** Vlastník přidává Obecné automaticky pro každého současného i nového trenéra. Další zařazení spravuje pouze výslovně pověřený šéfredaktor. Přepnutí pracovní pozice superadministrátora nesmí toto pověření vytvořit. Požadovaná publika jsou Kroužek, Závodní tým mladší, Závodní tým starší a High Level Performance. Blog zůstane oddělený, bez synchronizace a duplicit článků. Případné zobrazení měnitelného kódu pro nejvyšší skupinu se zatím jen zvažuje.
**Upřesněno vlastníkem pro KIS-KNIHOVNA-01.** Každý trenér čte i samostatně vydává v Obecných. Další publika jsou rovnocenná bez dědění. High Level Performance přiděluje výhradně šéfredaktor jmenovitě. [Pravidla](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#přístupy-a-správa-trenérů). Vývoj doporučuje pověření šéfredaktora mimo registr pracovních pozic kvůli plošnému přepínání superadministrátorů. Záskok a smíšené soupisky neprokazují zařazení do mladšího či staršího týmu.

**Označení a využití knihovny 18. 12.** Vlastník potvrzuje automaticky jen Obecné, další přístupy přiděluje ručně šéfredaktor. Vydání trenérem je Článek trenéra, vydání šéfredaktorem i povýšení existujícího článku je Klubová metodika. Označení musí být ve výpisu a filtru. Disciplíny jsou MTB, silnice, dráha, cyklokros, všeobecná pohybová příprava, atletika a cyklokroužek. Bez komentářů, hodnocení a příznaku přečtení. High Level Performance zatím odložit. Připravit přehled otevření podle trenéra a článku jen pro šéfredaktora, zvážit odhad času. Provozní sběr nebyl schválen. Vývoj doporučuje vázat [označení](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#článek-trenéra-a-klubová-metodika) na vydání, aby úpravy po povýšení nepřevzaly automaticky předchozí stanovisko. [Statistiky](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#statistiky-využití-pro-šéfredaktora) oddělit od stavu nástěnky, protože otevření neprokazuje dočtení.

## D2026-12-16-KIS-BOARD-TEST

Vývoj odlišuje zobrazení stavu přečtení podle vydaného klienta. Před otevřením detailu se kontrolují náhledy na všech telefonech téhož účtu. Android 0.1.1 nemá indikátor nově přidaný do zdrojů. Tuto odlišnost v [návodu](KIS_NASTENKA_2026-12-15.md#návod-pro-testery-16-12-2026) nehodnotíme jako selhání.

## D2026-12-16-KIS-BOARD-ACTIVE

Technická aktivace na žádost vlastníka uzavřena. [Výsledek a meze ověření](verification/kis-combined-release-20261215/RESULTS.md#aktivace-pro-testování). Původní zákaz zapnutí byl nahrazen souhlasem s aktivací pro testování. Odeslání skutečných zpráv agentem schváleno nebylo.

## D2026-12-16-KIS-BOARD-ENABLE

Vlastník schválil zapnutí [nástěnky](KIS_NASTENKA_2026-12-15.md) pro testování v KIS. Přepínač platí globálně podle existujících oprávnění. Měníme pouze konfiguraci hostingu, protože schéma a kód jsou nasazené. Bez vytváření oznámení a skutečné rozesílky. Přihlášená přejímka zůstává otevřená.

## D2026-12-15-KIS-BOARD-RECOVERED

Uzavřena technická náprava [KIS-NASTENKA-01](KIS_NASTENKA_2026-12-15.md) podle doložené diagnózy a kontrol. Pozastavení opakování po incidentu skončilo pro schválené vydání d13bad8e. Zapnutí funkce a komunikace vyžadují další rozhodnutí vlastníka. [Protokol](verification/kis-combined-release-20261215/RESULTS.md#obnova-vydání).

## D2026-12-15-KIS-BOARD-UNSIGNED

Vývoj po zjištění 1005/150 volí samostatnou migraci s ID bezprostředně před 140000. Pozdější oprava by se přes chybu nedostala. Zachováme původní soubory, runner i checksumy. Pouze pro unsigned připravit tabulky odkazující na oznámení, při nekompatibilním rozpracovaném schématu zastavit. Nezmění se počet vlastněných tabulek. [Protokol](verification/kis-combined-release-20261215/RESULTS.md#obnova-vydání).

## D2026-12-15-KIS-BOARD-DIAG

Vlastník povolil zjištění příčiny a podmíněnou nápravu. Log Actions neobsahuje detail. Samostatná chráněná diagnostika bez úprav produkční DB zachová důkazy před dalším DDL. [Protokol](verification/kis-combined-release-20261215/RESULTS.md#obnova-vydání).

## D2026-12-15-KIS-COMBINED-RELEASE-FAIL

Vývoj po neúspěšné migraci zastavuje další deploy. Neznámá příčina a možné částečné DDL neumožňují bezpečný retry, přepis checksumu nebo obnovu. Vyžádat log a neosobní metadata, reprodukce v izolaci; [důkazy](verification/kis-combined-release-20261215/RESULTS.md). Vydání subjektů 0ec0bd02 prokázáno dříve.

## D2026-12-15-KIS-COMBINED-RELEASE

**SCHVÁLENO vlastníkem 15. 12. 2026:** společně sloučit a nasadit #626 a #627. Zvoleno propojení obou změn, nikoli nahrazení jedné druhou; aditivní migrace +14 tabulek/+2 migrace, zachování testů. Nasazení po společném CI, bez importu kroužků, seedů subjektů, aktivace nové nástěnky či pošty. [Nástěnka](KIS_NASTENKA_2026-12-15.md), [subjekty](KIS_MULTI_SUBJECT_2026-12-15.md).

## D2026-12-15-KIS-NASTENKA

V autonomním pokračování se změna cíle/termínu vrací do konceptu s novým potvrzením; zastaralá revize je odmítnuta. Autor a jeho původní rozsah zůstávají závazné; audit revokace vyjadřuje pozorování, nikoli datum skutečného odebrání. [Výsledek](KIS_NASTENKA_2026-12-15.md#výsledek-autonomní-etapy).

Implementace zachovává nenulové team_id staré dávky jako technickou kotvu kvůli kompatibilitě; autoritativní vztah je announcement_board_dispatch, scope se nikdy neodvozuje z kotvy. Výchozí nový přepínač vypnutý. [Důvody a meze](KIS_NASTENKA_2026-12-15.md#9-implementační-předání-a-skutečné-ověření).

**SCHVÁLENO vlastníkem 15. 12. 2026:** Realizovat návrh; stejný zdroj zpráv v Android a iOS widgetech. Produkční nasazení a rozesílka nejsou povoleny.

KONCEPT, nikoli schválené rozhodnutí. Vývoj doporučuje rozšířit existující oznameni a použít roster mail místo nové fronty (zachování historie, widgetů a deduplikace). Snapshot při publikaci, bezpečné přílohy a explicitní role k potvrzení vlastníkem. [Varianty a akceptace](KIS_NASTENKA_2026-12-15.md). Vlastník povolil jen analýzu a návrh.
## D2026-12-15-KIS-MULTI-SUBJECT-05

**SCHVÁLENO podmíněně 15. 12. 2026.** Po úspěšném CI vlastník žádá produkční E1/E2 pouze k nastavení subjektů a soupisek. Nepovoluje hromadnou inicializaci subjektů, přepis zdrojových soupisek, finanční změny ani grantovou přejímku. [Plán vydání](KIS_MULTI_SUBJECT_2026-12-15.md#schválené-vydání-pro-nastavení---15-12-2026).

## D2026-12-15-KIS-MULTI-SUBJECT-04

**SCHVÁLENO vlastníkem E1/E2 15. 12. 2026.** Aditivní subjektový registr, časová mapa, ruční rozhodnutí, členské projekce a výstupy. Vývoj volí jednotnou projekci z existujících datovaných soupisek místo kopie automatických členů a ruční append-only výjimky. Konfliktní návrhy bez právě jednoho primárního nejsou aktivní členství pro nový výstup. [Kontrakt](KIS_MULTI_SUBJECT_2026-12-15.md). Finanční část, reálné naplnění mapy/migrace, merge, nasazení a aktivace samostatně.

## D2026-12-15-KIS-MULTI-SUBJECT-03

**POTVRZENO vlastníkem 15. 12. 2026 — členský a grantový model.** Varianta A: příslušnost k areálu bez automatického právního členství Kovo, možné skutečné členství ve více subjektech. Po odchodu z poslední soupisky archivní/neaktivní členský vztah s historií, nikoliv současný grant; zachovat předchozí subjekt a soupisky pro oprávněnou komunikaci s bývalými členy. Aktivní sportovec musí mít právě jeden primární subjekt; dvojčlenství bez jeho označení nepovolit. Návrh vývoje: jediná platná vazba automaticky primární, zachovat platný primární vztah při přidání, více konfliktujících bez výběru blokovat, auditovaně chránit transakci; nezaplacený předpis je samostatný stav. Varianta B nahrazena A. [Kontrakt, scénáře, etapy](KIS_MULTI_SUBJECT_2026-12-15.md). Finanční a migrační souhlas samostatně, realizace E1/E2 zatím k potvrzení.

## D2026-12-15-KIS-MULTI-SUBJECT-02

**UPŘESNĚNO vlastníkem 15. 12. 2026, KONCEPT.** Každý subjekt vlastní IČO, pouze přidávání/úprava, ne mazání. Mapovaná soupiska zakládá členství, ruční rozhodnutí je trvalá výjimka. Dvojčlenství samo nevytvoří druhý příspěvek; primární grantové vykazování dítěte pouze za jeden subjekt. Platba dle služby/předpisu, převážně Kovo, možnost přímého prodeje dalšího subjektu; rozúčtování mezi IČO není dosud dohodnuto. Jeden prodávající na objednávku, smíšený košík a subjektové ACL odloženy; zachovat původní práva. Vývoj doporučuje variantu A, oddělit skutečné členství, aktivní příslušnost k areálu, jedinečnou primární grantovou příslušnost a finanční subjekt. Alternativa B (skutečné členství Kovo všem) nebyla vlastníkem rozhodnuta. [Aktualizovaný koncept a zbývající otázky](KIS_MULTI_SUBJECT_2026-12-15.md), [PR #627](https://github.com/KovoPraha/evidenceTreninku/pull/627). Bez schválení implementace/migrace či aktivace.

## D2026-12-15-KIS-MULTI-SUBJECT

KONCEPT. Vlastník požaduje společnou evidenci více subjektů a návrh odděleného členství a fakturace; výslovně zatím režim plánování. Preferovaný návrh vývoje rozšiřuje kanonickou osobu a existující finanční služby místo duplicitních kartoték/systémů. Finanční, členské a přístupové varianty čekají na potvrzení; [koncept](KIS_MULTI_SUBJECT_2026-12-15.md).

## D2026-12-15-KIS-WIDGET-03

Vývoj volí jednorázový setter kompletních hlaviček Scriptable místo změny tolerovaného Content-Type na serveru. Zachová se striktní JSON, autorizace, rate limit i Android. [Rozsah a ověření](KIS_MOBILNI_WIDGETY_2026-12-12.md#kis-widget-03).

## D2026-12-13-KIS-ADMIN-UX

**SCHVÁLENO vlastníkem 13. 12. 2026.** Realizovat [celý návrh](KIS_ADMIN_UX_2026-12-13.md) a po ověření vydat přes chráněné workflow pro následný test vlastníkem. Zachovat oddělení pracovních pozic. Bez importů, zásahů do živých účtů a rozesílek.

Vlastník upřesnil dvoustupňové ovládání. Levé menu podle pozice, nahoře kartotékové záložky souvisejících činností. Přepnutí má zachovat práci a polohu. Prověřit, kde je nutné předání a kde pouze chybí cesta. Jde o návrh bez změny práv. [Návrh](KIS_ADMIN_UX_2026-12-13.md).

KONCEPT. Na pokyn vlastníka vycházet z úkolu pracovníka. Obnovu hesla hledá u člena. Vývoj navrhuje společnou historii s místními vstupy a samostatnými právy pro zásahy. Přesun celého nástroje s kontrolními kopiemi k členům by míchal dohledání a odesílání. [Návrh správy KIS](KIS_ADMIN_UX_2026-12-13.md). Implementace k rozhodnutí. Vlastník upřesnil prioritu jednoduchosti ovládání. Původní seskupení 151 položek nepřinášelo dostatečnou redukci. Nahradit je malým počtem vstupů a konkrétními úkony až u vybraného záznamu.

## D2026-12-13-KIS-WIDGET-02

[KIS-WIDGET-02](KIS_MOBILNI_WIDGETY_2026-12-12.md#kis-widget-02) využije existující párovací kód i v přihlášeném okně. Jediný formulář zachová samostatné identity a jejich oprávnění. Adresa u dvou profilů sama o sobě nedokládá právo k žádnému z nich.

## D2026-12-12-KIS-WIDGET-PILOT

Vlastník schválil produkční vydání pro vlastní test. Nasazení kódu a migrace předchází chráněné aktivaci stahování a párování. APK se podepisuje samostatným klíčem KIS uloženým u vlastníka a instaluje přímo z KIS. [Pilot](KIS_MOBILNI_WIDGETY_2026-12-12.md#schválený-produkční-pilot).

## D2026-12-12-KIS-WIDGET

PŘIJATO vlastníkem KIS 12. 12. 2026. Oba klienty implementovat autonomně. Android se distribuuje podepsaným APK z webu KIS kvůli jednoduché klubové distribuci. Návrh vývoje sdílí v KIS data, oprávnění a zápis účasti a nabízí režimy Kalendář, Zprávy a Přehled v jednom klientu na platformu. Důvodem je jednoduchá instalace a samostatné rozložení pro malou plochu. Přímá akce v Scriptable má oporu v aktuální dokumentaci. O povolených rodinách widgetu a použitelnosti rozhodne prototyp. Vývoj zavedl výslovné „Nevím“ oddělené od stavu Bez odpovědi. Přechod, který by odstranil omluvu uznanou pro náhradu, server zastaví. Tím se zachovají stávající nároky v pilotu. [Varianty, důvody a akceptace](KIS_MOBILNI_WIDGETY_2026-12-12.md).

## D2026-12-10-KIS-SYSTEM-ADMIN

PŘIJATO 10. 12. 2026 vlastníkem KIS. Návrh využije stávající explicitní grant a doplnit ho do založení i editace účtu. Čtvrtá hodnota v legacy enumu by rozšířila paralelní model a vyžadovala změnu přihlašování, doménových kontrol i kompatibilních integrací. Volba ochrání dosavadní přístupy s výslovnou výjimkou vyhrazených změn pro případné delegované systémové účty. [Varianty, hranice a akceptace](KIS_SPRAVCE_SYSTEMU_2026-12-10.md).

## D2026-12-08-01 — trenéři konkrétního termínu

Vedoucí sportu spravuje obsazení. Dosavadní povinný trenér zůstává v plánu, další jsou ve vazební tabulce. Termín, soupiska a rezervace se sdílí, bez přepisu starších řádků. [Rozsah a akceptace](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#training-plan-coaches-01).

8. 12. 2026 · KIS-MANUAL-PERSON-01 · Podle vlastníka má každý údaj ve formuláři samostatný řádek. Jednosloupcové rozložení zpřehlední postupné ruční vyplňování na počítači i mobilu. [Rozsah a akceptace](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#rozložení-formuláře-po-jednom-poli).

8. 12. 2026 · KIS-MANUAL-PERSON-01 · Rozšířit existující kontrolované založení osoby. Vložení řádku jen předvyplní formulář; jednotná potvrzovací cesta zachová kontrolu shod, šifrované uložení a audit. [Plán a ověření](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#kis-manual-person-01--ruční-založení-osoby-8-12-2026).

## D2026-12-08-KIS-MOBILE

Vývoj KIS zvolil úpravy společného responzivního webu. Jeden formulář a jeden zdroj dat na obrazovku zachovají původní pravidla akcí. První etapa řeší nejbližší časté kroky a vnitřní posuv kroužků. Pro denní agendu a hromadnou správu se připraví samostatné rozložení se stejnými rolemi a akcemi. [Plán](KIS_MOBILNI_AUDIT_2026-12-08.md), [Ověření](verification/kis-mobile-20261208/RESULTS.md).

PRVNI-NAVSTEVA-03 · Na kartě se čte současná publikovaná verze podle zaplaceného produktu. Objednávka a členství mají odlišné účetní toky, které určují první oprávněný okamžik pro zprávu. [Plán](club-programs.md#prvni-navsteva-03).

PRVNI-NAVSTEVA-02 · Uvítání patří do existujícího potvrzení o aktivaci. Odkaz na aktuální kartu zabrání tomu, aby po změně termínu či srazu rodina vycházela ze starých údajů v e-mailu. [Plán a ověření](club-programs.md#prvni-navsteva-02).

## D2026-12-07-MANUAL-ACCESS

Vlastník 7. 12. upravil platnost nově vydaného dočasného hesla na 72 hodin. [Rozsah a ověření](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-manual-access-01).

Původní zadání požadovalo individuální ruční nastavení přístupu jako zálohu při nedoručení e-mailu. Zvoleno dočasné heslo na 24 hodin s výměnou před vstupem a možností pozdější standardní obnovy. Každý zásah vyžaduje ověření identity a audit. Jedna obrazovka v pozici Správce systému přijímá veřejné a sportovní účty; správu pracovních účtů vlastní existující agenda. [Rozsah a ověření](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-manual-access-01).

7. 12. 2026 · KIS-ACCOUNT-PICKER-01: požadavek vlastníka na výběr podle interního ID řeší stránkovaný čtecí dotaz v agendě registráře. Oproti plnému výběru omezuje přenos osobních údajů i práci prohlížeče. [Plán a výsledky](shop-account-person-roles.md#kis-account-picker-01).

7. 12. 2026 · PRVNI-NAVSTEVA-01 · Po zjištění 12 nových bezpečnostních hlášení se aktualizuje pouze dotčená nepřímá závislost. Zachovat audit jako podmínku vydání. [Postup](club-programs.md#prvni-navsteva-01).

PRVNI-NAVSTEVA-01 · Termín odvozujeme z doložené lekce, časového členství a aktivované účasti. Nejasný termín vybere registrář. Stejné pokyny slouží online i při osobním předání. [Zadání a ověření](club-programs.md#prvni-navsteva-01).

KIS-OWNER-CHECK · Schválena individuální kontrola vlastníka před propojením účtů při shodě adres. [Rozsah a ověření](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-owner-check).

## D2026-12-04-TRAINER72

Vlastník schválil obecnou platnost 72 hodin pro novou obnovu trenérského hesla, aby ji trenér mohl vyřídit během tří dnů. Uložená expirace stávajících odkazů a kontrola vazeb při použití zůstávají v platnosti. [Plán a ověření](identity-email-queue.md#auth-trainer-72h).

## TRAINING-TELEGRAM-01 — 4. 12. 2026

První pilot omezen na jediný již existující aktivní pracovní účet vlastníka. Žádné odhadování ID ani přidávání trenérských rolí; Telegram identitu doloží párovací zpráva. [Plán](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md#aktivace-pro-jediného-trenéra-4-12-2026).

## D2026-12-01-CLUB-REPO — samostatný projekt a první Telegram zápis

Vlastník potvrdil soukromý KovoPraha/klubovy-asistent a prioritu postupovat
po krocích: běžné zápisy přes klubový bot, Ricky čte a učí se z evidence.
Nové repo vlastní architekturu/runtime asistenta, KIS vlastní databázi/doménu/API.
Čtecí inventura potvrdila Ubuntu 26.04 pod WSL2 a aktivní NanoClaw službu;
Windows/Hyper-V není blokátor již existujícího Linux prostředí.
Pro MVP navržen lehký samostatný bot, místo předčasné kopie celé NanoClaw
instalace s osobními moduly; model zůstává nezávislý a vyměnitelný.
Samostatná NanoClaw instance zůstává alternativou. [Plán a návazné ADR](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md).
Politika přijetí a provozní implementace tím nejsou rozhodnuté ani provedené.

## D2026-12-01-CLUB-AI — místní klubová instance a širší schopnosti

Vlastník upřesnil běh na této stanici s Rickym a rozsah téměř samostatného
AI asistenta: evidence, paměť/učení, vybrané trenérské zdroje/Dropbox,
minulé plány, web a topení BMR HC64. Nahrazuje se původní preferovaný
server/formulářový bot; osobní cesta zůstává. Návrh je samostatná modulová
instance s OS izolací, novou pamětí a identitami. Sdílet lze kód a určené
klubové zdroje, ne osobní runtime. Veřejné publikum nedostává automaticky
interní data. Zachováno výslovné HC64 pravidlo vlastníka: změny až po potvrzení
konkrétní karty; budoucí dva klienti vyžadují společnou řízenou službu.
[Koncept v2](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md); instalace/aktivace NOT RUN.

## D2026-12-01-TRAINING-TELEGRAM — oddělení veřejného vstupu od Rickyho

Požadavek vlastníka: osobní ovládání přes Rickyho a veřejný Telegram pro trenéry
prakticky bez ověřování, bez přístupu k čemukoli Rickyho. Návrh Codexu:
samostatný bot/služba/klíč a omezený příjem hlášení v KIS; osobní cesta používá
vlastní servisní identitu. Veřejný účet není ověřený trenér. Doporučené hlášení
ke kontrole, přímé neověřené přijetí a jednorázové propojení jsou dosud varianty,
nikoli schválená politika. Stanice není nutnost; host se vybere po ověření možností.
[Koncept a důvody](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md). Implementace/provoz NOT RUN.


## D2026-12-03-TV03 — společné vydání TV a WhatsApp

Vlastník schválil sloučení a produkční vydání obou změn a jejich koordinaci.
TV PR přebírá aktuální main, který už obsahuje WhatsApp #574. Výsledný
main vydá jediný chráněný běh, se zálohou a ověřením obou částí.
Za dispatch a evidenci vydání odpovídá TV vlákno, ověření WhatsApp
navazuje z jeho pracovního vlákna. Pilot a uživatelská přejímka zůstávají
samostatné. [Plán TV](TV-PROGRAMY.md#schválené-produkční-vydání),
[WhatsApp](WHATSAPP_SKUPINY_2026-12-03.md).

## D2026-12-03-TV02 — tiskový formát a stálý název obrazovky

Na základě upřesnění vlastníka nahradil vývoj KIS archiv obrázků tiskem
vybrané celé uložené verze. Výchozí dva panely A5 zůstávají na jednom
listu A4 na šířku, poměr obrazu 16 : 9 zachováváme při všech velikostech.
Názvy TV adres evidujeme zvlášť od názvů obsahových programů na stávajících
adresách. [Návod a plán](TV-PROGRAMY.md#tisk-a-správa-obrazovek),
[protokol](verification/tv-print-20261203/RESULTS.md).
Doloženo při [přihlášeném ověření na produkci](verification/tv-print-20261203/RESULTS.md#přihlášené-produkční-ověření-exportu) ve třech programech s uloženými koncepty. Fyzický tisk je samostatná kontrola.


## D2026-12-03-TV01 — plánování na stávajících TV adresách

Vývoj KIS zvolil výslovný režim kalendáře na existující TV adrese ze zadání.
Oddělené URL by vyžadovalo změnu každé TV a plán pro jednotlivý fyzický přístroj
by duplikoval společnou obsluhu. Konce bez času zahrnují celý místní den.
Při výpadku zůstane poslední získaný obsah do známého konce platnosti.
[Plán](TV-PROGRAMY.md#tv-schedule-01--termíny-a-správa-vysílání).

## D2026-12-04-WA02

Viditelnost soupiskového soustředění pro sportovce vychází z ověřené identity a cílových soupisek k datu akce. Pozvánka a QR samostatně vyžadují oprávněnou potvrzenou účast. [oprava detailu soustředění](WHATSAPP_SKUPINY_2026-12-03.md#oprava-detailu-soustředění).

## D2026-12-04-WA01

Správa skupin patří do běžné navigace registráře v oddílu KIS a soupisky, vedle čtyř dosavadních hlavních agend. Obě navigace používají stejný výběr tras a dosavadní oprávnění. [Odkaz v hlavním menu](WHATSAPP_SKUPINY_2026-12-03.md#odkaz-v-hlavním-menu).

## D2026-12-03-WA05

Obě vlákna se dohodla na jednom vydání z výsledného main, aby nevznikla dvě postupná přepnutí produkce. Vlákno TV spravuje dispatch a kontrolu TV, vlákno WhatsApp kontroluje pozvánky. [Rozsah a výsledek](WHATSAPP_SKUPINY_2026-12-03.md#společné-vydání-s-tv).

## D2026-12-03-WA04

Po potvrzení vlastníka bylo do hlavní větve převzato ověřené řešení. [PR #574](https://github.com/KovoPraha/evidenceTreninku/pull/574) byl sloučen do `main` jako `619cda9b`. Všech 11 kontrol prošlo na `4d74e377`. [Ověření a otevřená přejímka](WHATSAPP_SKUPINY_2026-12-03.md).

## D2026-12-03-WA03

Na přání vlastníka může být samotná potvrzená účast zdrojem přístupu ke skupině. Správce tuto možnost volí výslovně. U skupin s konkrétní soupiskou dál platí průnik členství a účasti. Detail události používá stejný výběr skupin jako profil. [Rozsah a ověření](WHATSAPP_SKUPINY_2026-12-03.md#wa-roster-02--skupina-v-detailu-události).

## D2026-12-03-WA02

Vlastník schválil první verzi. Vývoj využil existující soupisky i potvrzené přihlášky na akce, aby soustředění mohlo cílit na přihlášenou část týmu. Zobrazení přepočítává podmínky za každou osobu. Pozvánky spravuje registrář a QR vzniká místně z odkazu. [Rozhodnutí a ověření](WHATSAPP_SKUPINY_2026-12-03.md).

## D2026-12-03-WA01

Vlastník zadal plánovací fázi. Vývoj navrhuje uložit jednu pozvánku a generovat z ní QR, aby správce při výměně odkazu upravil jen jednu hodnotu. Screenshot lze doplnit jako vstup. Rozsah dočasných skupin určuje vybraná soupiska, zúžení na potvrzené účastníky akce je návrh další etapy. Volby k potvrzení vlastníkem obsahuje [návrh skupin WhatsApp](WHATSAPP_SKUPINY_2026-12-03.md).

## D2026-12-03-SM01

Dne 3. 12. 2026 požádal vlastník o srozumitelnější e-mail při více správcích. Vývoj proto označil konkrétního adresáta pracovním jménem a číslem účtu a uvedl důvod jeho výběru. Vlastník následně výslovně vybral jméno žadatele i sportovce přímo v těle pracovního e-mailu, aby adresát poznal, koho se žádost týká. Tato volba mění dosavadní pravidlo pro e-maily při registraci a propojování. Zdrojem jména žadatele je jeho rodinný účet, u sportovce jméno uvedené v žádosti. Předmět obsahuje pouze druh a číslo žádosti. Vývoj zvolil doplnění obou jmen až do těla ověřené přímé zásilky. Sdílená fronta tak neukládá další osobní údaje. Ručně připojená aktivní BCC dostává společně s pracovníkem původní text bez těchto jmen. Datum narození, kontakty a soukromé poznámky zůstávají v přihlášené agendě. [Plán pracovních upozornění](STAFF_NOTIFICATIONS_2026-11-06.md#staff-claim-mail-01).

## D2026-12-01-UI02 — společné vydání UI a bezpečnostní opravy

Vlastník 1. 12. 2026 výslovně schválil merge a deploy UI-UX-AUDIT-01. Souběžný schválený SEC02 [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) je již v `main` jako `b7d8bc94`. Po převzetí těchto změn, zeleném CI a merge [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) poběží jeden chráněný produkční deploy výsledného `main`; dvě rychle po sobě jdoucí produkční vydání by zbytečně opakovala zálohování a měnila aktivní SHA mezi kontrolami. Vstupy `uat_schvaleno=false`, `importovat_krouzky=false` nevyjadřují lidskou přejímku ani povolení importu. [Plán](UI_UX_AUDIT_2026-12-01.md#schválené-vydání-1-12-2026), [protokol](verification/ui-ux-audit-20261201/RESULTS.md).

Výsledek: kombinovaný PR #565 po 20/20 CI sloučen jako `94536963`; jediný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) skončil SUCCESS na stejném SHA. Čtecí postcheck UI a anonymního AJAX přístupu PASS, přihlášené/lidské UAT `NOT RUN`. [Společný protokol](verification/ui-ux-audit-20261201/RESULTS.md#produkční-vydání-a-čtecí-postcheck-1-12-2026).

## D2026-12-01-UI01 — omezené stránkování katalogu

Na základě reprodukovaného mobilního přesahu veřejného e-shopu 1. 12. 2026 zvolil vývoj KIS okno pěti čísel s dostupnou první/poslední stranou, výpustkami a předchozí/další stranou. Zalamování drží ovládání v šířce mobilu. Pouhé `overflow: hidden` by skrylo odkazy, horizontální rolování by ponechalo obtížné ovládání a výpis všech stran by rostl s katalogem. Parametry filtru a řazení se zachovávají v každém odkazu. [Plán](UI_UX_AUDIT_2026-12-01.md), [protokol](verification/ui-ux-audit-20261201/RESULTS.md).

## D2026-12-01-SEC02

AJAX čtení rozvrhu a obsazenosti sportovišť musí mít stejnou kontrolu legacy oprávnění jako nadřazené stránky; samotná přihlášená trenérská session a vlastnictví trasy pracovní pozicí nestačí, pokud je příslušné oprávnění v DB odebráno nebo zpřísněno. Koordinátor programu má mít explicitní delegaci obou AJAX tras, protože používá podporovanou stránku rezervací. Oprava zachovává stávající role a neprovádí změnu produkčních práv. [Plán](SECURITY_AUDIT_2026-11-08.md#sec02--hloubková-kontrola-současného-kódu-1-12-2026), [výsledky](verification/security-deep-audit-20261201/RESULTS.md).

## D2026-12-01-07 — vydat podporu externích plateb bez označení účastí

Vlastník 1. 12. 2026 dal pokyn „nasadit“ pro MAKEUP-EXTERNAL-PAYMENT-01. Vydání zahrne kód a schématovou migraci, ale žádnému dítěti samo nepotvrdí platbu. Chráněný deploy poběží z `main` s `potvrzeni=NASADIT`, `uat_schvaleno=false` a `importovat_krouzky=false`; konkrétní externí účasti a doklady vyžadují pozdější jednotlivou kontrolu. Tím se odděluje aktivace schopnosti systému od neověřeného hromadného zásahu do plateb. [Plán vydání](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md#schválené-vydání-1-12-2026), [výsledky](verification/makeup-external-payments-20261201/RESULTS.md).

## D2026-12-01-06 — oddělená externí účast a platba

Na základě zadání vlastníka z 1. 12. se zavádí explicitní externí potvrzení u konkrétní účasti. Nová účast bez položky e-shopu smí vzniknout jen při existující aktivní soupisce; samotné členství nestačí. Fiktivní objednávka by zkreslovala prodej a odvození platby ze soupisky by uznalo i nezaplacené děti. Zrušení potvrzení blokuje budoucí nároky, již vzniklé kredity a rezervace nepřepisuje. Kontrola platby při nové omluvě i rezervaci převedeného kreditu se v MySQL transakci serializuje řádkovým zámkem účasti; volné čtení pro zobrazení zůstává bez zámku. [Plán](MAKEUP_EXTERNAL_PAYMENTS_2026-12-01.md), [výsledky](verification/makeup-external-payments-20261201/RESULTS.md).
## D2026-12-01-05 — cílené odeslání bez cizího backlogu

Produkční status po importu ukázal čtyři dosud čekající oznámení této dávky a nulový běh sdíleného klubového workeru; v téže frontě čeká 19 starších cizích zpráv. Spuštění obecného workeru by překročilo zadaný rozsah. Zvolený jednorázový režim `send` smí převzít pouze čtyři přesné klíče dávky po kontrole obsahu, rodičovského kontaktu, profilu a nepoužitého stavu. Mail transport vrátí pouze přijetí, nikoli doručení do schránky. Neurčitý výsledek se zadrží k ručnímu prověření, bez automatického opakování. [Plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#pokyn-k-importu-a-změna-postupu-1-12-2026), [protokol](verification/new-member-import-20261201/RESULTS.md).

## D2026-12-01-04 — zachovat dva existující profily a založit dva chybějící

Detailní chráněný preview 1. 12. 2026 prokázal jeden společný jmenný a kontaktní profil u řádků 1 a 3. Řádek 1 odpovídá přesně jménem, datem a rodičovským e-mailem; telefon se liší. Řádek 3 odpovídá jménem, e-mailem i telefonem a již má v systému datum, které v podkladu chybí. Oba profily jsou aktivní. Nový profil pro ně by byl duplicitou; doplňování telefonu, RČ, data či změna stavu by nepřípustně měnily existující osoby mimo potřebný rozsah. Rozhodnutí je zachovat oba beze změny a připravit pouze chybějící řádky 2/4 jako čekající profily bez zařazení. Nový preflight musí v jednom běhu znovu doložit přesné kandidáty a čisté nové osoby; při driftu se vše zastaví. Vlastník potvrdil oznámení všem čtyřem rodičovským kontaktům; existujícím dvěma musí text pravdivě potvrzovat již evidovaný profil, nikoli nově založený profil. [Plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#pokyn-k-importu-a-změna-postupu-1-12-2026), [protokol](verification/new-member-import-20261201/RESULTS.md).

## D2026-12-01-03 — jednorázový chráněný import bez nasazení celého webu

Pro čtyři profily se importní CLI skript po sloučení do `main` přenese do soukromé dočasné cesty na hostingu. Použije stávající produkční knihovny a schéma, čtecí preview vrátí aktuální produkční SHA a zapisující režim vyžaduje stejný SHA, čistou shodu, zámek, transakci a ověřenou zálohu. Celé vydání webu by měnilo i nesouvisející kód a není pro tento úkon potřebné. GitHub prostředí `production` stále vyžaduje samostatné schválení běhu; toto pravidlo se neobchází. Soukromý payload je krátkodobým environment secret a po běhu se odstraní. [Plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#pokyn-k-importu-a-změna-postupu-1-12-2026), [výsledky](verification/new-member-import-20261201/RESULTS.md).

## D2026-12-01-02 — čekající profily s neúplnými údaji a pozdějším doplněním

Po připravené analýze vlastník 1. 12. 2026 výslovně zadal import a sdělil, že chybějící údaje doplní až v administraci. Přijatý rozsah: čtyři čekající profily bez členství a soupisek; u řádku 3 prázdné datum, RČ a adresa, u řádku 4 prázdné PSČ. Migrace již povoluje `sportovci.narozeni=NULL` a editor umožňuje pozdější opravu. Varianta doplnit smyšlené datum či RČ je nepřijatelná, varianta použít historický hromadný cutover by měnila jiné osoby. Řízený import se zastaví při jakékoli nejasné živé shodě; samotný pokyn nepředjímá výsledek preflightu. Rodičovské zprávy až po ověřeném zápisu. [Plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#pokyn-k-importu-a-změna-postupu-1-12-2026), [výsledky](verification/new-member-import-20261201/RESULTS.md).

## D2026-12-01-01 — jen profily bez členství a hromadného KIS převodu

Vlastník 1. 12. 2026 určil pro čtyři osoby z dodaného soukromého sešitu pouze založení profilů, bez soupisky a členského tarifu; e-mailové kontakty jsou podle něj rodičovské. Chybějící údaje doplní později. Pro přípravu je zvolen jednotlivě kontrolovaný a auditovaný registrační/registrářský postup, protože `kisPersonImportApply` je historický cutover odstraňující výchozí osoby a přímý SQL insert by obešel validaci RČ a shody. Alternativa okamžitého dávkového zápisu je odložena kvůli neúplným řádkům 3/4 a chybějícímu živému matching. Oznámení rodičům naváže až na skutečně založený profil; text nyní pouze návrh. [Plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md#new-member-import-01--příprava-čtyř-profilů-z-tabulky-1-12-2026), [výsledky](verification/new-member-import-20261201/RESULTS.md).

SERVER-STORAGE-01 dokončeno 27. 11. 2026: historická vydání a vlastní záložní položky odstraněny podle [rozhodnutí D2026-11-26-02](#d2026-11-26-02--vlastník-požaduje-odstranit-historická-vydání-i-vlastní-zálohy); hostingové zálohy zachovány. [Plán a uzavření](SERVER_STORAGE_AUDIT_2026-11-25.md#dokončený-úklid-27-11), [protokol](verification/server-storage-20261125/RESULTS.md), [událost E2026-11-27-05](EVENT_LOG.md), [výsledkový PR #553](https://github.com/KovoPraha/evidenceTreninku/pull/553) sloučen jako `5ab2f209`.

## D2026-11-26-20 — veřejný rozvrh ponechat pro všechny, sportovci zpřístupnit osobní vstup

Na základě zadání vlastníka 26. 11. zůstává `booking/treninky.php` veřejným rozvrhem podle příznaku publikace i po přihlášení. Přímo na stránce je výslovně označen a sportovec získá odkaz do již serverově filtrovaného kalendáře v „Můj sport“. Původní úprava společné navigace vyvolala selhání starých paritních testů s pevně uloženým zdrojem; po diagnostice byla vrácena. Filtrovat veřejné URL podle session by změnilo význam stejné adresy; další evidence členství by zdvojila `club_roster_members`. [Rozsah](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#kis-roster-calendar-01--veřejný-a-osobní-kalendář-26-11-2026), [důkazy](verification/athlete-roster-calendar-20261126/RESULTS.md).

## D2026-11-26-04 — Při ověření hostingové DB vycházet z živé konfigurace KIS

Import historicky dokumentovaného `kovoprahacz09.sql.gz` dokončil jen 122 tabulek a 1 trigger, zatímco nedávná produkční záloha KIS uvádí 400 tabulek a 2 triggery. Nelze proto považovat přítomnost souboru `09` za důkaz obnovitelnosti dnešní aplikace. Ověřovací workflow smí z produkčního `config.php` vypsat pouze název DB (nikoli přihlašovací údaje), porovnat jej s omezeným seznamem hostingových exportů a v odděleném kontejneru obnovit odpovídající generaci. Pokud název či obnova nesedí, vlastní zálohy se nemažou. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [výsledky](verification/server-storage-20261125/RESULTS.md).

## D2026-11-26-05 — Obnovovací zkoušku zaměřit na DB 10 podle správy hostingu

Přihlášená správa hostingu jednoznačně označuje `kovoprahacz10` jako „new KIS“ (45 MB), zatímco `kovoprahacz09` má 10 MB a izolovaně jen 122 tabulek/1 trigger. Pokusy číst DB jméno přes omezený hostingový PHP shell se zastavily před importem. Pro tuto zkoušku se proto použije explicitní hostingový export DB 10; jeho počet tabulek/triggerů a úplný import musí stále projít původní branou. Pomocný čtecí skript se odstraní. Pokud export DB 10 neprojde, vlastní archivy se nemažou. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [výsledek](verification/server-storage-20261125/RESULTS.md).

## D2026-11-26-03 — obnovu hostingu prověřit odděleně od produkce

Po ověření shodných počtů a velikostí WWW generace a dostupnosti `kovoprahacz09.sql.gz` se skutečná obnovitelnost prověří v dočasném runneru a izolovaném kontejneru MariaDB. Produkční DB ani živé soukromé soubory nejsou cílem této zkoušky. Důvod: seznam snapshotů ani přítomnost souboru neprokazují úspěšný import a čitelnost. Akceptace: SQL gzip integrita, dokončený import, nejméně 390 tabulek a dva triggery; všech 57 soukromých souborů přenesených se shodným součtem bajtů. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md#připojená-hostingová-www-záloha-26-11), [protokol](verification/server-storage-20261125/RESULTS.md).

## D2026-11-26-02 — vlastník požaduje odstranit historická vydání i vlastní zálohy

Vlastník po úplné inventuře 26. 11. výslovně požádal uklidit a smazat historická vydání KIS i aplikační zálohy. Návrh se tedy posouvá od ponechání deseti vydání k ponechání pouze aktuálního aktivovaného vydání. Vlastní zálohy aplikace jsou v rozsahu, ale podmínkou jejich odstranění zůstává prokázaná úplnost a obnova hostingové generace webu, soukromých příloh a DB. Pouhé vypsání jedenácti generací tuto podmínku nesplňuje. Chráněný postup před zásahem znovu ověří produkční cesty a objemy; tajemství, živý web a kanonická data nejsou cílem. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md#pokyn-vlastníka-k-úklidu-26-11-2026), [protokol](verification/server-storage-20261125/RESULTS.md).

## D2026-11-26-01 — koncept ponechat deset vydání

Úplná čtecí inventura 26. 11. prokázala 280 release adresářů o součtu 13,87 GiB. Deset nejnovějších odpovídá posledním deseti úspěšným produkčním deployům a zabírá 568 MiB; zbylých 270 historických kopií zabírá 13,31 GiB. Návrh úklidu se proto omezí na tyto přesné cesty v [manifestu](verification/server-storage-20261125/release-manifest-20261126.json). Jde o **KONCEPT**, nikoli schválení mazání. Varianta odstranit všechny release by zrušila místní návratové kopie; varianta odstranit vlastní KIS zálohy 4,70 GiB čeká na ověření hostingové obnovy. Před zásahem znovu zkontrolovat skutečný produkční stav, obsah a obnovu záloh, pak požádat vlastníka o konkrétní schválení dávky. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [protokol](verification/server-storage-20261125/RESULTS.md).

## D2026-11-25-03 — nejprve staré release kopie

Aktuální čtecí měření celé domény prokázalo 13,89 GiB v `data/.kis-deploy`, 4,70 GiB ve vlastních zálohách a pouze 0,63 GiB v živém webu KIS. Deploy kopíruje připravený release do živého webového adresáře pomocí rsync; staré adresáře v `releases/` jsou historické kopie. Přednost při návrhu úklidu proto mají staré release po úplném manifestu a výslovném ponechání několika posledních úspěšných vydání pro návrat. Vlastní zálohy ponechat do ověření obsahu a obnovy konkrétní generace hostingu; seznam generací sám nestačí. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [výsledky](verification/server-storage-20261125/RESULTS.md).

## D2026-11-25-02 — rozsah celé domény a příčina kvóty

Vlastník upřesnil kontrolu na celý hosting domény `kovopraha.cz`, nikoli jen KIS, a schválil merge čtecí diagnostiky. Přihlášená administrace po aktualizaci potvrdila překročení WWW kvóty o 2 773 MB; pošta a DB mají vlastní volnou kvótu. Přednost proto má soupis všech webových adresářů včetně subdomén a skrytých položek, s porovnáním k 22 773 MB a 996 361 souborům. E-mailové schránky a DB byly ověřeny jako samostatné segmenty; jejich mazání by neřešilo překročenou WWW kvótu. Seznamy 11 hostingových WWW a DB záloh potvrzují existenci generací, nikoli jejich úplnost nebo obnovitelnost. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [výsledky](verification/server-storage-20261125/RESULTS.md).

## D2026-11-25-01 — pořadí úklidu hostingu

Vlastník požaduje zmenšit obsazené místo a dovoluje odstranit vlastní zálohy při zajištění obnovy hostingem. Historický důkaz ukazuje velký počet kompletních release kopií; soupis 116 MiB pokryl jen přímé DB záložní soubory, nikoli úplné ZIP archivy v podsložce `files/` (jednotlivě doloženo 0,6–0,7 GB). Proto současně inventarizovat release adresáře, DB zálohy a ZIP archivy, pak vybrat dávku podle skutečné úspory, aktivní/rollback verze a konkrétní hostingové obnovy. Varianta okamžitě smazat všechny zálohy bez dnešního rozpisu by mohla ztratit delší historii i obnovu souborů nad 1 GB; varianta čistit soukromé přílohy není doložená. [Plán](SERVER_STORAGE_AUDIT_2026-11-25.md), [výsledky](verification/server-storage-20261125/RESULTS.md).

Společný vstup pro rozhodnutí napříč projektem. Aktuální stav je v
[CURRENT](CURRENT_STATE.md), otevřené koncepty/plány v [registru](WORK_PLAN_CURRENT.md),
časová posloupnost v [deníku](EVENT_LOG.md). Nová rozhodnutí přidávej s ID
`DYYYY-MM-DD-NN`; ID neměň. Starší doménová rozhodnutí nepřečíslovávej.
Při nahrazení doplň stav a odkaz na nástupce; zachovej původní důvody.

## D2026-12-02-01 — pořadí navazujícího modulového refaktoringu

Vlastník 2. 12. zadal autonomní refaktoring a optimalizaci modul po modulu se subagenty, dokumentací a produkčním vydáním po testech. Po třech čtecích auditech je první M1 trenérský čtecí přehled soupisek: samostatné počty členů vykazují N+1 dotazů a lze je změnit bez zásahu do writerů. M2 odstraní dvojí schema probe v seznamu objednávek až po M1; auth M3 vyžaduje profil, protože jeho potenciální přínos zatím není prokázaný a riziko oprávnění je vyšší. Varianta znovu provést uzavřené W6–W15 by duplikovala hotovou práci; paralelní změny do stejného release by ztížily dohledání regrese. Chráněný produkční workflow a oddělení technického výsledku od lidského UAT zůstávají závazné. [Plán](MODULAR_REFACTORING_2026-12-02.md), [výsledky](verification/modular-refactor-20261202/RESULTS.md).

## D2026-12-02-02 — malé metadata čtení e-shopu není samostatný release

Čtecí audit M2 potvrdil, že `shopOrderListForAccount()` provádí dvě stejné kontroly schématu na každém zobrazení seznamu objednávek. Odstranění duplicity ušetří jeden metadata dotaz, ale samo o sobě má malý dopad. M2 se proto nezačne jako samostatný produkční balík; po vydání M1 se hledá další změřené úzké místo čtecí cesty e-shopu a tato drobná oprava se případně spojí s ním. Varianta vydat ihned jediný metadata dotaz by vyžadovala celý chráněný release bez doloženého uživatelského zisku. Oprávnění, platby, částky a účetní writer zůstávají mimo tento návrh. [Plán](MODULAR_REFACTORING_2026-12-02.md).

## D2026-12-02-03 — dávková čtecí projekce vratek objednávek

Po vydání M1 byl nalezen konkrétní N+1 v seznamu objednávek: pro každou způsobilou objednávku tři SQL dotazy ke coverage vratek, synteticky 3/150/300 pro 1/50/100 položek. Zvolena kandidátní dávková read-only projekce pouze přes autorizovaný seznam a měnu; jednotlivý detail ponechává stávající funkci. Původní alternativa vydat jen ušetřený metadata probe z [D2026-12-02-02](#d2026-12-02-02--malé-metadata-čtení-e-shopu-není-samostatný-release) nepokrývá hlavní N+1. Přijetí změny podmiňuje parita obou účetních větví, stavů, částek, dat, chybějících tabulek a izolace účtů plus párové měření a čisté CI. Vlastník dal obecné oprávnění k autonomnímu refaktoringu a vydávání po testech; tato volba nedává oprávnění k finančním zápisům ani skutečné refundaci. [Plán](MODULAR_REFACTORING_2026-12-02.md#m2--dávkové-zobrazení-vratek-v-seznamu-objednávek), [baseline](verification/modular-refactor-m2-shop-20261202/RESULTS.md).

## D2026-12-02-04 — samostatný čtecí helper M2 místo přepisu ledgeru

První cílené testy M2 prošly, ale změna velkého historického `includes/accounting_ledger.php` by vynutila rozsáhlé nesouvisející formátování kvůli stylové bráně. Dávkovou read-only projekci proto umístit do nového úzce vymezeného `includes/accounting_refund_read_batch.php` a použít ji pouze v seznamové prezentaci. Původní single helper a ledger writer zůstanou nedotčené. Alternativa přeformátovat celý ledger by rozšířila revizi a riziko bez funkčního přínosu. Nový helper musí projít syntaxí, stylem, PHPStan, paritním testem a nesmí být veřejným endpointem. [Plán](MODULAR_REFACTORING_2026-12-02.md#m2--dávkové-zobrazení-vratek-v-seznamu-objednávek).

## D2026-12-02-05 — měnovou kolaci M2 vyhodnocuje databáze

Nezávislá revize odhalila, že původní single SQL filtruje `d.currency` i `m.currency` požadovanou měnou podle databázové kolace, zatímco první dávkový návrh po agregaci použil přísné PHP porovnání. Historické `czk` a `CZK` by se na MariaDB s necitlivou kolací rozcházely. Zvolená oprava váže obě měnové hodnoty pro každé autorizované ID přímo v SQL; čtení tak následuje stejné porovnání jako původní funkce. Alternativa normalizovat řetězce v PHP by nemusela odpovídat databázové kolaci a ignorování měny by přimíchalo cizí částky. Testy SQLite BINARY/NOCASE prošly, syntetický MariaDB 10.3/11.4 smoke s variantou `czk`/`CZK` je před PR povinný. [Plán](MODULAR_REFACTORING_2026-12-02.md#m2--dávkové-zobrazení-vratek-v-seznamu-objednávek), [výsledky](verification/modular-refactor-m2-shop-20261202/RESULTS.md).

## D2026-11-24-07 — samostatný přístup sportovce pro všechny profily

**PŘIJATO vlastníkem 24. 11. 2026 pro implementaci.** Na výslovnou otázku, zda přístup sportovcům bez dosavadního loginu založit automaticky, vlastník odpověděl „Automaticky pro všechny sportovce“. Jednorázový převod proto vytvoří pro každý dosud nepokrytý profil samostatný vypnutý účet s náhodným heslem a unikátním loginem; prokazatelně připojenou současnou adresu uzná podle [D2026-11-24-06](#d2026-11-24-06--současné-e-mailové-adresy-v-databázi-jsou-ověřené). První přístup vznikne až použitím jednorázového odkazu zaslaného na tuto adresu. Sdílená adresa vyžaduje login konkrétního sportovce; chybějící/neplatná adresa zůstane výjimkou bez samoobslužné obnovy. Nepřidávají se schválené rodinné vazby ani automatické e-maily. Důvod: každý sportovec má mít vlastní možnost nastavit/obnovit heslo bez závislosti na rodičovském účtu, přitom adresní kolize nesmějí vybrat náhodný profil. [Realizace a testy](ACCOUNT_ACTIVATION_AND_MEMBER_STATUS_2026-11-24.md#implementace-po-schválení-24-11-2026).

## D2026-11-24-06 — současné e-mailové adresy v databázi jsou ověřené

**PŘIJATO jako produktové pravidlo vlastníka, bez souhlasu s implementací nebo produkčním přepisem.** Vlastník 24. 11. výslovně určil, že všechny aktuálně evidované e-mailové adresy osob považuje za ověřené. Jde o jednorázovou výchozí důvěru v současná data; adresy nově vložené či změněné po přechodovém snímku mají projít obvyklým ověřením, pokud vlastník neurčí jiné pravidlo. Toto rozhodnutí nahrazuje doporučení individuálně ověřovat nynější importované adresy v [D2026-11-24-04](#d2026-11-24-04--otevřená-volba-ověření-importovaných-kontaktů-a-členství). Důvod: vlastník garantuje současný kontakt a chce zpřístupnit obnovu hesla všem existujícím lidem. Technický převod musí zaznamenat původ „uznáno rozhodnutím vlastníka“, bez tvrzení o prokliknutí odkazu. `email_overeno=1` u `verejni_uzivatele` samo nestačí pro vypnuté importované účty (`aktivni=0`) ani pro sportovce bez přihlašovacího účtu. První heslo/obnova, kolize adres a vazby na osoby se navrhnou podle [konceptu](ACCOUNT_ACTIVATION_AND_MEMBER_STATUS_2026-11-24.md#potvrzené-pravidlo-vlastníka-pro-nynější-databázi-24-11); schválení e-mailu automaticky neschvaluje rodinnou vazbu.

## D2026-11-24-05 — aktivní členství před úhradou první faktury

**PŘIJATO jako produktové pravidlo vlastníka, bez souhlasu s implementací nebo provozní změnou.** Po platném sjednání členského tarifu je sportovec ihned aktivní a zařazený na odpovídající soupisce. Do splatnosti první faktury je stav „Aktivní · nezaplaceno, v termínu“ a oprávněný sportovec/rodič vidí svůj rozvrh a navázané členské funkce. Potvrzená úhrada mění platební stav, po splatnosti se vykazuje dluh a po zvolené toleranci upozornění správci; žádná z těchto událostí sama nepřesouvá osobu do neaktivních či archivu. Důvod: člen má od začátku vykonávat činnost, zatímco první splatnost nastává později. Stávající `monthly_membership.php` soupisu a předpis vytváří hned, ale nemění obecný štítek `sportovci.stav_clenstvi`; budoucí implementace musí sjednotit zobrazení a oprávnění. Rozhodnutí se týká členského tarifu, nikoli běžného zboží ani dosud samostatně řešeného jednorázového kroužku. [Koncept a akceptace](ACCOUNT_ACTIVATION_AND_MEMBER_STATUS_2026-11-24.md#potvrzené-pravidlo-vlastníka-pro-první-fakturu-členství-24-11).

## D2026-11-24-04 — otevřená volba ověření importovaných kontaktů a členství

**PŮVODNÍ KONCEPT, částečně nahrazený.** Pravidlo aktivního člena před úhradou první faktury bylo přijato v [D2026-11-24-05](#d2026-11-24-05--aktivní-členství-před-úhradou-první-faktury). Původní doporučení individuálně ověřovat e-mail každého importovaného účtu bylo nahrazeno rozhodnutím vlastníka [D2026-11-24-06](#d2026-11-24-06--současné-e-mailové-adresy-v-databázi-jsou-ověřené). Historický důvod doporučení: samotný import neprokazuje držení schránky a příznak `email_overeno=1` může otevřít jiné cesty účtu; zároveň sám nepovolí reset při `aktivni=0`. Nové pravidlo uznává současné adresy jako správné, zatímco vazby na osoby a aktivace přihlašovacích účtů zůstávají samostatné. Pro placený jednorázový kroužek je stále otevřená volba okamžitého náhledu rozvrhu či plné účasti před úhradou s pravidly kapacity a storna. Zbývající otázky jsou v [konceptu](ACCOUNT_ACTIVATION_AND_MEMBER_STATUS_2026-11-24.md).

## D2026-11-24-03 — opakování přes původní fronty a vazbu nových odkazů

Vlastník 24. 11. požádal o implementaci a nasazení AUTH-MAIL-05. Zvoleno
sjednocené čtecí zobrazení nad šesti existujícími frontami, zatímco jejich
workery a obchodní ochrany zůstávají místem skutečného odeslání. Adminem
potvrzené opakování neautentizační zprávy vrací původní řádek do původní fronty;
nový ověřovací či resetovací odkaz vytváří atomicky nový token a nový řádek,
vazba na původní ID brání dvojitému vydání z jednoho starého e-mailu. Přímé
odeslání z administračního POST by obešlo souběh a audit. Přesné hledání
nezařazených žádostí používá účelově oddělený klíčovaný otisk adresy z
existujícího autentizačního tajemství; audit neukládá plaintext adresu. BCC
je po migraci vypnutá, s omezenou dobou zapnutí. Přijetí PHP `mail()` není
důkaz doručení do schránky. [Plán](identity-email-queue.md#auth-mail-05--společný-přehled-pošty-kontrolní-kopie-a-bezpečné-opakování-24-11-2026),
[ověření](verification/auth-mail-unified-20261124/RESULTS.md).

## D2026-11-24-02 — administrátorská skrytá kopie pro testování

**PŘIJATO jako produktová volba vlastníka pro návrh AUTH-MAIL-05; v okamžiku
tohoto rozhodnutí nešlo o souhlas s implementací, aktivací nebo produkčním
odesláním. Následně vlastník výslovně požádal „implementuj a nasaď“;
viz [D2026-11-24-03](#d2026-11-24-03--opakování-přes-původní-fronty-a-vazbu-nových-odkazů).** Vlastník
24. 11. upřesnil, že chce skutečnou BCC stejného e-mailu, také u registrace
a obnovy hesla, kterou může nastavit pouze administrátor a po testování
vypnout. Nahrazuje doporučení redigované kontrolní zprávy v
[D2026-11-24-01](#d2026-11-24-01--navržená-hranice-kontrolních-kopií).
Jednorázový odkaz v BCC je použitelný; administrace proto vyžaduje
výslovné potvrzení, důvod, audit a dočasný vypínatelný režim. Adresa BCC
se nesmí objevit u hlavního příjemce. Vypnutí zastaví další kopie, nevrací
již přijatou zprávu. U dříve `sent` zprávy lze BCC dodat jen v nové bezpečně
vydané zprávě. Přijetí BCC nedokazuje doručení hlavnímu příjemci.
[Plán](identity-email-queue.md#auth-mail-05--společný-přehled-pošty-kontrolní-kopie-a-bezpečné-opakování-24-11-2026).

## D2026-11-24-01 — navržená hranice kontrolních kopií

**NAHRAZENO rozhodnutím [D2026-11-24-02](#d2026-11-24-02--administrátorská-skrytá-kopie-pro-testování).** Po hlášení nedoručené
registrace je navržen sjednocený přehled požadavků a transportních důkazů.
Doslovná BCC libovolné adresy u hesla nebo ověření by předala použitelný
jednorázový odkaz další osobě. Doporučena kontrolní zpráva bez odkazu a
testovací účet pro ověření plného e-mailu; u běžných zpráv jen kopie na
ověřenou správcovskou adresu. Přijatá kopie ani výsledek PHP `mail()`
neprokazují doručení hlavnímu příjemci. Nejasné `sent` se nemá slepě
opakovat a vypršelý odkaz se nemá znovu odeslat; nový odkaz vydá bezpečná
doménová služba. Rozsah, varianty a akceptace: [AUTH-MAIL-05](identity-email-queue.md#auth-mail-05--společný-přehled-pošty-kontrolní-kopie-a-bezpečné-opakování-24-11-2026).

## D2026-11-23-BAR03

Po prvním vydání BAR-PHOTO-SCREEN-01 se malé fotografie načítají, ale výměna DOM okamžitě po desetisekundovém cyklu vytvořila krátce prázdné karty. Zvoleno přednačíst a dekódovat další trojici mimo DOM, starou ponechat viditelnou až do dokončení, a teprve pak provést původní 720ms přechod. Při chybě či 8s čekání se použije textový zástupný obsah, aby obrazovka nezůstala zablokovaná. Varianta pouze dále zmenšit obrázky by nevyloučila krátké zpoždění sítě; prodloužit cyklus by měnilo původní TV chování. Rozhodnutí vývoje k živě reprodukovanému stavu 23. 11.; [plán](BAR_DISPLAY_STOCK_PARITY_2026-11-10.md#bar-photo-screen-01--chybějící-fotografie-na-živé-obrazovce-23-11-2026), [protokol](verification/bar-photo-screen-20261123/RESULTS.md).

## D2026-11-23-BAR02

Fotografická TV obrazovka po migraci načítala ověřené, ale příliš velké originály: 2MB JPEG potřeboval při čtecím měření více než její 10s interval pro výměnu karet. Zvolena převodní JPEG varianta pouze pro veřejné TV karty, nejvýše 960 px na delší straně, zachovávající originál a stejnou kontrolu publikace. Nevytváří se nový soubor v soukromém úložišti ani nový katalogový záznam; data a zálohy zůstávají beze změny. Prodloužení střídání by změnilo původní chování, nové nahrání originálů by zasáhlo skutečná data. Rozhodnutí vývoje k hlášené závadě vlastníka 23. 11. 2026; [plán](BAR_DISPLAY_STOCK_PARITY_2026-11-10.md#bar-photo-screen-01--chybějící-fotografie-na-živé-obrazovce-23-11-2026), [ověření](verification/bar-photo-screen-20261123/RESULTS.md).

## D2026-11-23-BAR01

Pro tabletovou pokladnu zvoleno hustší rozvržení produktu a úspora vertikálního prostoru pouze na stránce pokladny. Zůstane čitelná cena, dostupnost a minimálně 44px vysoké pole pro počet. Prosté celkové zmenšení stránky by zmenšilo dotykové cíle; přestavba pokladního procesu by měnila obchodní tok mimo zadání. Rozhodnutí vývoje podle požadavku vlastníka z 23. 11.; [plán](BAR_INTEGRATION_PLAN_2026-11-05.md#bar-checkout-tablet-01--kompaktní-pokladna-na-tabletu-23-11-2026).

## D2026-11-22-AM05

Assetový HTTP profil vznikl pro porovnání odstranění duplicitního CSS a původně vyžadoval stejný PHP obsah resetovací stránky. AUTH-MAIL-04 mění její formulář i POST, proto je v profilu výjimka omezena na přesný otisk schválené nové stránky. Ostatní tři stránky stále podléhají původnímu tokenovému porovnání; reset se kontroluje přímým testem POST a v profilu HTTP, CSRF a dvěma očekávanými auditními zápisy. Historické profily čtení připouštějí jen prokazatelný rozdíl +5 tabulek/+2 migrační řádky proti svému starému základu, z toho +1/+1 tvoří tato migrace. Varianta odstranit reset z kontroly bez náhradního otisku by skryla pozdější nechtěnou změnu. [Výsledky](verification/auth-mail-request-audit-20261122/RESULTS.md).

## D2026-11-22-AM04

Nové hlášení obnovy bez záznamu v outboxu vyžaduje dohledatelný výsledek každého POST, aniž by veřejná odpověď prozradila existenci účtu. Zvoleno náhodné referenční ID, audit pouze stavu/strojového důvodu a případného outbox ID, atomický zápis úspěchu s tokenem a frontou a administrátorské dohledání reference. Samotný serverový log by nepokryl tiché zamítnutí limitem či nezpůsobilý účet; ukládat plaintext e-mailů/IP do nové evidence je zbytečné. Dřívější ochrany CSRF a limit zůstávají. Bez údaje o konkrétním pokusu jde zatím o potvrzené možné cesty v kódu, nikoli o forenzně určenou příčinu hlášeného případu. [Plán](identity-email-queue.md#auth-mail-04--dohledatelnost-požadavku-na-obnovu-hesla-22-11-2026).

## D2026-11-21-DA02

Vývojové doporučení ke schválení vlastníkem: pět starých draftů neslučovat kvůli úklidu seznamu. #376/#380/#382 tvoří navazující P15 runtime a #386 jeho audit; jejich další práce závisí na S0 inventuře a volbě pokračovat. #384 měří již vydaný zdravotní filtr a lze jej po zachování unikátních důkazů odložit, není-li měření aktuální prioritou. Varianta hromadného merge by zavedla neověřený starý runtime, hromadné zavření bez evidence by skrylo LOW nález a nedokončené měření. **Jde o KONCEPT, nikoli o rozhodnutí vlastníka zavřít PR nebo spustit P15.** [Postup](verification/branch-documentation-audit-20261121/RESULTS.md#koncept-doc-branch-close-01--rozhodnutí-o-pěti-draftech-21-11-2026).

## D2026-11-21-DA01

Na žádost vlastníka zjednodušit dokumentaci a prověřit nedokončené větve byly krátké přehledy převedeny na navigaci k aktuálním vydáním a otevřeným přejímkám; původní text je zachován v [historickém snímku](verification/branch-documentation-audit-20261121/STATE_BEFORE.md). Větve se nyní pouze inventarizují v CSV, protože 468 místních headů není přímým předkem main a toto samo nerozliší squash merge od chybějící práce. Pět otevřených draft PR má věcný rozsah a zůstává k individuální revizi. Alternativa hromadně smazat nebo sloučit staré větve by mohla ztratit obsah či vrátit zastaralý kód. [Metoda a výsledky](verification/branch-documentation-audit-20261121/RESULTS.md), [registr](WORK_PLAN_CURRENT.md#doc-branch-audit-01--soulad-dokumentace-a-větví-21-11-2026).

## D2026-11-21-AM03

Podnět vlastníka k záložnímu režimu e-mailů je zatím koncept, nikoli schválení druhého odesílatele. První volba k prověření je nezávislý čtecí dohled a řízené záložní spuštění již zabezpečeného workeru; navazuje na potvrzený výpadek plánovače. Druhý transport má smysl při prokázané nedoručitelnosti, ale automaticky přeposlat zprávu s nejasným přijetím `mail()` by mohlo vytvořit duplicitní odkazy. Výběr poskytovatele, kanál upozornění a aktivace jsou otevřené. [Koncept](identity-email-queue.md#auth-mail-03--záložní-provoz-rodičovské-pošty-21-11-2026).

## D2026-11-21-PL02

Vlastník 21. 11. výslovně požádal „nasadit“ opravu propojení rodiče. Vydání PR #507 proto proběhne pouze chráněným `deploy-production.yml` z `main`, s `uat_schvaleno=false` a `importovat_krouzky=false`. Souběžný kód AUTH-MAIL-02 v main nebude v tomto kroku spouštět jednorázovou operaci vydání resetů; ta má samostatný provozní postup a oprávnění. Produkční zásah do účtu č. 453 ani lidské UAT nejsou automatickou součástí deploye. [Plán](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-parent-link-01--oprávnění-při-propojení-rodiče-21-11-2026).

## D2026-11-21-PL01

Podle zadání vlastníka se správa rodičovské vazby řídí pracovní pozicí registráře a aktuálním DB grantem; přístup k RČ zůstává samostatně omezený. Dosavadní opětovné použití `personSensitiveRequireAdmin()` pro obě operace odmítalo oprávněného registráře matoucí hláškou. Schválení vztahu neaktivního či neověřeného účtu je možné po kontrole identity, ale `accountPersonEligibleParticipants()` jej nesmí pustit do portálu před splněním obou podmínek. [Plán](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-parent-link-01--oprávnění-při-propojení-rodiče-21-11-2026), [syntetické ověření](verification/parent-link-permissions-20261121/RESULTS.md).
## D2026-11-21-TP01

Podle zadání vlastníka je při plánování správcem organizačně potvrditelná pouze kolize přiřazeného trenéra. Zvolený postup před prvním zápisem celé série zobrazí čísla a časy všech překryvů a vyžaduje druhé odeslání stejného návrhu v téže session; změna návrhu nebo překrývající lekce potvrzení zneplatní. Zápis potvrzení a přiřazeného trenéra je auditován v transakci. Kolize soupisky, sportoviště a skutečné rezervace zůstávají blokující. Alternativa vypnout kontrolu kolizí pro správce by skryla organizační konflikt i nebezpečné rezervace. Stávající politika záskoků dovoluje trenérům vybírat všechny aktivní soupisky; tato práce ji nemění, běžný trenér však nemůže potvrdit překryv ani přiřadit jiného trenéra. [Plán](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#training-plan-acl-01--plánování-správcem-a-kolize-21-11-2026), [ověření](verification/training-plan-admin-collision-20261121/RESULTS.md).
## D2026-11-21-AM02

Vlastník požádal o nové obnovovací e-maily pro dva zrušené odkazy a platnost 3 dny. Zvoleno nové vydání jednorázových tokenů v jedné DB transakci s frontou, po kontrole dvou různých aktuálně oprávněných účtů a novějších žádostí. Staré zrušené odkazy nelze bezpečně opakovat ani prodloužit; ruční vložení plaintextu či duplicitní odeslání se nepoužije. Běžné rodičovské resety budou mít 72 hodin; trenérské, aktivační a ověřovací odkazy nejsou součástí tohoto pokynu. [Plán](identity-email-queue.md#auth-mail-02--třídenní-obnova-a-náhrada-dvou-starých-odkazů-21-11-2026), [výsledky](verification/auth-mail-reset-20261121/RESULTS.md).

Po [PR #510](https://github.com/KovoPraha/evidenceTreninku/pull/510) byla čtecí kontrola dvou starých řádků PASS; jednorázové vydání zařadilo dvě nové zprávy a přirozený běh obě předal `mail()`. Doručení příjemci zůstává k ověření.

## D2026-11-21-AM01

Pokyn vlastníka opravit automatické odesílání rodičovských ověřovacích a obnovovacích zpráv. Nejprve provést čtecí produkční diagnostiku, poté zřídit omezený plán pouze pro `public` ověření/obnovu a `child` obnovu. Společný CLI worker je sice již implementován, ale jeho spuštění bez inventury by mohlo uvolnit i klubová oznámení. Trenérský plán veřejné účty výslovně vylučuje. Ruční opakování jednotlivých e-mailů problém plánování neřeší. [Plán, meze a akceptace](identity-email-queue.md#auth-mail-01--oprava-automatického-zpracování-rodičovské-fronty-21-11-2026), [výsledky](verification/auth-mail-worker-20261121/RESULTS.md).

Čtecí produkční stav tuto volbu potvrdil: tři splatné rodičovské zprávy, chybějící plán a sedm splatných klubových oznámení. Samostatný rodičovský plán vyprázdnil rodičovskou frontu bez zásahu do klubové. Výsledek `mail()` se eviduje jen jako přijetí transportem; bez kontrolní schránky nelze rozhodnout o skutečném doručení.

## D2026-11-21-WIP01

Pokyn vlastníka vyjasnit a dokončit zdánlivé souběžné WIP. Původní hlavní checkout se vrací na dnešní `main`, protože lokální změna měnila jen neaktivní přesměrovací stránku a funkční Fio bylo dávno vydané. Před obnovou se lokální patch uchoval mimo Git. Historické checkouty ani soukromé výstupy se nemažou: BAR a P05/P07 potřebují skutečné provozní hodnoty, Packeta cenu a první zásilku, picker čtecí přejímku. Bezpečnostní #391 má věcný kód a prošlé původní CI, proto se jeho dvě změny převádějí na současný main s novým CI namísto přijetí konfliktů starých souhrnných dokumentů. [Inventura a důkazy](verification/worktree-reconciliation-20261121/RESULTS.md), [SEC01](SECURITY_AUDIT_2026-11-08.md).

## D2026-11-21-RH01

Podle zadání testerky má hlavní tabulka zobrazovat členství platné k vybranému dni a ostatní intervaly mají být dostupné v rozbalovací historii. Zvolený výklad `removed`: ukončené členství zůstává platné do uloženého `valid_to` včetně, stejně jako v existujícím výpočtu `kisRosterEffectiveMemberIds()`. Alternativa bezpodmínečně vyloučit všechny řádky `removed` by skryla dítě i při zobrazení dne před ukončením a rozcházela by se s počtem členů a nadřazenými skupinami. Změna odděluje pouze čtení a vykreslení; historické řádky se nemažou. [Rozsah a ověření](MEMBER_EVIDENCE_IMPLEMENTATION_2026-11-02.md#roster-history-01--výchozí-soupiska-a-historie-členství-21-11-2026).

## D2026-11-21-DOC01

Pět dokumentačních PR #399/#401/#402/#417/#371 zůstalo otevřených s konflikty v obecných přehledech, přesto obsahují samostatné release důkazy, přihlášené UAT, přejímací scénář a P15 S0 kontrakt. Věcný obsah se převádí na dnešní `main` a historické CURRENT/HANDOFF z jejich větví se nepřebírají. Původní PR lze po ověření a merge nového společného předání uzavřít jako nahrazené. P15 runtime drafty #376/#380/#382 a audit #386 zůstávají samostatně otevřené do cílové inventury a revize; přenesení S0 dokumentace nespouští ingest ani worker. [Inventura](verification/worktree-reconciliation-20261121/RESULTS.md), [registr](WORK_PLAN_CURRENT.md#doc-wip-01--převzetí-starých-dokumentačních-pr-21-11-2026).

## D2026-11-15-CA01

Po zeleném CI vydat trenérskou docházku E4-06 jako kód, ale neschvalovat tím
produkční uživatelské UAT ani aktivaci automatických náhrad. Pokyn vlastníka
„najdi řešení a dokonči to“ pokrývá dokončení a nasazení funkce; staré
testovací okno pro zápisy však skončilo a pravidla náhrad potřebují samostatné
schválení. [Deploy 43651304138](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43651304138)
proto použil `uat_schvaleno=false` a import kroužků přeskočil. Automatika má
výchozí vypnutý režim; skutečný produkční přepínač ještě nebyl čtením ověřen.
Úplné produkční ověření zůstává otevřené do
schváleného testovacího okna s TEST rolemi.
[Release protokol](verification/coach-attendance-20261113/RESULTS.md#vydání-15-11-2026).

## D2026-11-13-CA01

E4-06 ukládá stavy do verzovaného snapshotu stávajícího `training_closures` a skutečnou přítomnost do `trenink_sportovec`. Datovaný seznam vychází z existujících vazeb soupisek; rodičovské omluvy a rezervace náhrad se čtou z jejich kanonických záznamů. Volba zachovává auditní historii, vazbu na náhrady a staré docházky bez druhé tabulky účasti. Neúplný zápis je `draft` bez vyčerpání náhrady; úplný zápis po konci termínu je `closed`. Náhradníka bez rezervace nelze přidat. [Audit a provozní meze](COACH_ATTENDANCE_2026-11-13.md), [ověření](verification/coach-attendance-20261113/RESULTS.md).

## D2026-11-12-ACT01

Pro importované rodiče použít existující veřejný účet a schvalované `account_person_roles`. Alternativu automatického spojení podle jména nebo importního e-mailu odmítnout: obojí může přiřadit cizí dítě. Alternativu nového systému přístupových účtů odmítnout: rodinný portál a samostatný sportovec už mají odlišné identity. Po lidské kontrole vydat jednorázový odkaz pro první heslo; u již aktivního ověřeného účtu využít reset. U samotného profilu dítěte rodič registruje účet a správce schválí vazbu ke stávajícímu ID. Jde o technickou volbu podle zadání vlastníka 12. 11.; text, identifikační postup a pilot ještě schvaluje vedení. [Plán](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md).

## D2026-11-12-01

MAKEUP-AUTO-01: připravit rozšíření jediné existující služby náhrad s výchozím
vypnutým organizačním přepínačem. Zachovat historické kredity, rezervace,
ruční sloty a směrové vazby; automatický výběr musí sdílet serverovou kontrolu
věku a kapacity s rezervací. Varianta hromadně vygenerovat všechny dvojice
nabídek a předem zapsat všechny sloty byla odmítnuta: nové nabídky by vyžadovaly
další synchronizaci, dvojice se mohou stát zastaralými a měnily by význam
historických řádků. Virtuální nabídka se materializuje až při první rezervaci
pod zámkem plánu. Vedení musí dodat skutečné kategorie a provozní hodnoty před
aktivací; technický návrh neurčuje jejich čísla. Pokyn vlastníka 12. 11.:
připravit implementaci dle dodaného zadání.
[Technická analýza a etapy](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#makeup-auto-01--automatické-cíle-a-termíny-12-11-2026).

## D2026-11-12-02

MAKEUP-AUTO-01: automatická kapacita používá kanonický výpočet fyzických
soupisek a placených držení v `club_program.php`; odečítá aktivní náhradní
rezervace. Stejné fyzické zámky používá aktivace nové účasti a rezervace.
Potvrzené náhrady chrání kapacitu i po vypnutí automatiky; snížení kapacity
pod běžná místa a budoucí rezervace se odmítne.
Výpočet přes celé překryvné období je konzervativní: některý den může zůstat
nevypsaný, ale automatikou nevznikne místo nad limit. Ruční sloty zůstávají
historickým vědomým rozhodnutím trenéra. Varianta nezávisle přepočítávat
kapacitu jen podle daného dne by se rozešla s e-shopem a mohla pustit
souběžný nákup i náhradu na stejné místo. Nabídka bez číselné kapacity do
automatiky nevstupuje; případný organizační strop je další rozhodnutí vedení.
[Plán](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#makeup-auto-01--automatické-cíle-a-termíny-12-11-2026),
[výsledky](verification/makeup-auto-20261112/RESULTS.md).

## D2026-11-12-03

MAKEUP-AUTO-01: porovnání syntetických MariaDB GET profilů se zmrazeným
`main` může při nové migraci porovnávat věcně stejnou čtecí cestu přes schéma
rozšířené o tabulky jiné agendy. Pro tuto migraci komparátory přijmou pouze
přesný přírůstek čtyř tabulek a jednoho záznamu ledgeru; nadále vyžadují
shodu doménových dat, HTML, autorizace a počtu měřicích vzorků. Varianta
obecně ignorovat počty schématu byla odmítnuta, protože by přehlédla
neočekávané rozdíly. [Artefakt a ověření](verification/makeup-auto-20261112/RESULTS.md).
## D2026-11-12-RS01

ROSTER-SCROLL-01: jednorázový, číselně validovaný posun je předán formulářem a po POST/303/GET odstraněn z URL po obnovení stránky. Varianta `sessionStorage` by při přerušené navigaci mohla obnovit starou pozici na nezávislé návštěvě. Přenášejí se jen povolené parametry výběru soupisky, data a hledání; žádná libovolná návratová URL. Rozhodnutí vývoje podle přímého zadání vlastníka 12. 11. 2026. [Plán](ROSTER_SCROLL_POSITION_2026-11-12.md), [ověření](verification/roster-scroll-20261112/RESULTS.md).

## D2026-11-10-08

COACH-ROSTER-01: trenérská agenda čte pouze přímo svěřené `club_teams` a jejich aktuální `club_roster_members`. Varianta dědění jmen z rodičovské skupiny byla odmítnuta, protože grant rodiče neopravňuje ke každé podřízené soupisce. Registrátorská projekce `memberRosterRead()` vrací širší osobní údaje a je vázána na editační pracovní roli; místo ní je úzká čtecí projekce jméno/příjmení. Čekající a ukončená jména vyžadují zvláštní oprávnění, proto první etapa ukazuje jen aktivní členství. [Plán](COACH_GROUP_ROSTERS_2026-11-10.md), [testy](verification/coach-group-rosters-20261110/RESULTS.md).

## D2026-11-10-BAR02

Technické provedení schváleného přesného kopírování: počáteční zůstatky mohou zachovat i případné záporné celé hodnoty původního signed INT skladu, v mezích původního maxima. Je to volba vývoje pro zachování dat, nikoli nový pokyn vlastníka ani povolení nových prodejů do mínusu. Nulování/zaokrouhlení by měnilo požadovaná data; běžné skladové služby zůstávají beze změny. Neplatné/zlomkové/nadlimitní hodnoty se nekopírují. Diagnostika nejprve doloží skutečná data; bez konkrétního platného snímku není zápis. [Plán](BAR_DISPLAY_STOCK_PARITY_2026-11-10.md#navazující-preflight-zásob).

Provedení 10. 11. doložilo pět záporných zůstatků; všech 68 produktů / obě místa byly přesně převzaté a nezávisle ověřené. [Provozní důkazy](verification/bar-display-stock-20261110/RESULTS.md). KIS je od tohoto bodu jediný provozní sklad, starý BAR se znovu nesynchronizuje.

## D2026-11-10-BAR01

Výslovný pokyn vlastníka: původní formát, velikosti a grafika TV lístků se při začlenění nemění; převzít také zásobu stánku i předskladu podle původních ID. Dřívější nulový počátek byl proveden podle tehdejšího zadání, nový navazující převod jej doplní bez opakování katalogového importu. Nové cílové pohyby mají přednost a konflikt převod zastaví. [Plán](BAR_DISPLAY_STOCK_PARITY_2026-11-10.md).

## D2026-11-10-07

P11-ASSET4: před další změnou nejprve zjistit povahu tří katalogových rozdílů a vytvořit bezpečné dílčí otisky. Starý agregovaný hash bez beforeHTML neopravňuje libovolně normalizovat obsah. Varianty další optimalizace vybírat podle aktuálních přenosů, nikoliv starých časů. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset4--katalogová-diagnóza-a-další-měřený-řez-10-11-2026).

## D2026-11-10-06

P11-ASSET3: další řez z bodu7 analýzy zúžen na čtyři veřejné vstupy k účtu. Explicitní CDN Bootstrap je shodná verze/SRI jako společná lokální CSS. Přednost před defer společného JS kvůli nezměněnému spouštění inline skriptů; rozhodující skutečný cold přenos a přesná vizuální/source/HTTP shoda. Kalendář a další nalezené linky mimo rozsah. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset3--veřejné-vstupy-k-účtu-10-11-2026).

P11-ASSET3 uzavřen v[release](verification/public-account-assets-20261110/release/RESULTS.md): cílová parity/payload přejímka PASS. Neodstraňovat nonce/CSRF kontrolu ani libovolně maskovat HTML; povoleno jen přesně5ověřených assetfilemtime verzí. DoplňkovýcatalogDOM5/8 nepovažovat zaPASS; další katalogová práce potřebuje novou bezpečnou strukturovanou baseline.

## D2026-11-09-01

PŘIJATO 9. 11. 2026 podle přímého zadání vlastníka: v [QR01](QUICK_REGISTRATION_TERMS_2026-11-09.md) opravit přesný HTML název `term_version[účel]` a zachovat serverové porovnání aktuálních verzí. Odstranění kontroly by dovolilo potvrdit zastaralý text. Při změně verze mezi GET a POST se požadavek odmítne; nový formulář načte současný text a dřívější potvrzení už neponechá zaškrtnuté. [Izolovaný důkaz](verification/quick-registration-terms-20261109/RESULTS.md).

## D2026-11-08-01

PŘIJATO 8. 11. 2026 na přímé zadání vlastníka: zjednodušit doplnění celoročních nabídek k existujícím kroužkům. Správce má vybrat současné skupiny a zadat schválené ceny, zatímco datum, vazby, kapacita, věk, kód a SKU se odvodí z obou pololetí. Zápis více skupin musí být atomický a opakování bez duplicit. Nový samostatný program nebo produkt pro stejnou skupinu by rozpojil existující soupisku; ruční vyplnění všech polí zůstane jako pokročilá cesta. [Plán](club-programs.md#ux01--doplnění-celoroční-nabídky-ke-stávajícím-skupinám-8-11-2026). Ceny a produkční zápis toto rozhodnutí neschvaluje.

## D2026-11-07-13

PŘIJATO 7. 11. 2026 na přímé zadání vlastníka: [P11-SCALE](MEDICAL_PLANNER_SCALE_2026-11-07.md).
Měřit stejnou zmrazenou aplikaci 69f49033 při větším objemu; neimplementovat
souběžnou optimalizaci plánovače. Nový datadir, standardní login a SELECT-only
web účet, oddělené prosté HTTP časy a diagnostika se skutečnými rows examined
ze slow logu. Zdravotní růst a růst historie měnit odděleně; členství a šířku
hierarchie rozšířit společně a tuto mez uvést. Staré časy nejsou kontrolní skupina.
Žádné produkční změny, deploy ani nové zápisové UAT. [Předání](SESSION_HANDOFF_MEDICAL_PLANNER_SCALE_2026-11-07.md).

Dokončení: primární2160 a aktuální#374 540HTTP,90parit a oba úklidy PASS.
Po přijetí nové aplikace přidané dvě největší sady; přímá shoda se starými
doménami, strukturální přínos prokázaný, časový poměr není kontrolovaný experiment.
[Obě fáze](SESSION_HANDOFF_MEDICAL_PLANNER_SCALE_2026-11-07.md), bez produkce.

## D2026-11-07-11

PŘIJATO, 7.11.2026, nové přímé zadání vlastníka pro měření bez změny produkce.
Volba: nový jediný seed, původní d958fd6e proti společné faae75e8, všech9GET
scénářů ve skutečném Chrome a 21HTTP včetně negativních rolí. Staré časy nejsou
kontrolní skupina; oddělená SQL diagnostika, 20doménových checksumů, JS/noJS,
zápisové UAT až po časování a vlastní úklid. Aplikace se nemění.
[Výsledek](verification/attendance-integrated-http-20261107/RESULTS.md):540HTTP/234Chrome,
role/drafty/kanonické zápisy PASS. [Plán](ATTENDANCE_PERSON_PICKER_2026-11-07.md),
[předání](SESSION_HANDOFF_ATTENDANCE_HTTP_2026-11-07.md). K0.2 zůstává otevřené.
Přijaté D10 je jiné pověření k deployi #372; nepřenáší se na tuto relaci.
Původní pracovní D10/E30 v3ca7e028 kolidovaly s přijatými ID, nyní D11/E36/E37.

## D2026-11-07-P15-S0

Vlastník 7. 11. určil jiný Windows počítač s osobním Rikim a předání čtecí inventury místnímu Codexu. KIS nesmí číst, zapisovat ani indexovat soukromá data Rikiho. Navržen je samostatný nativní Windows účet a worker; WSL/Docker a Rikiho interaktivní úloha nejsou důkazem izolace ani bootu bez loginu. Když účet a ACL nepostačí, je alternativou oddělený host/VM. S0 stanoví pouze čtyři čtecí kolekce, striktní UCI párování na serveru a nejisté hodnoty ponechává jako neznámé. Instalace a aktivace nebyly schváleny ani provedeny. [Plán stanice](CSC_SPORTSOFT_S0_STATION.md), [kontrakt](CSC_SPORTSOFT_S0_CONTRACT_V1.md), [výsledek](verification/csc-sportsoft-s0-20261107/RESULTS.md).

## D2026-11-07-P15

Přijatý směr vlastníka 7. 11.: čtecí synchronizace licencí ČSC, členů Sportsoftu a existujících přihlášek přes oddělené integrační snímky a UCI ID. Existující jmenný/data narození fallback se pro automatické spojení této integrace nepoužije a kanonické karty se nepřepisují. Nejde o povolení zápisu do portálů, produkčního ingestu nebo pravidelné aktivace. [P15 plán](CSC_SPORTSOFT_READ_SYNC_PLAN_2026-11-07.md), [průzkum](verification/csc-sportsoft-discovery-20261107/RESULTS.md), [registr](WORK_PLAN_CURRENT.md#p15--čtecí-čsc--sportsoft-a-oddělená-stanice). ID P15 nahrazuje pracovní ID 09, které kolidovalo s dřívějším rozhodnutím pro picker.

## D2026-11-07-09

- **Stav / datum:** PŘIJATO, 7. 11. 2026; vlastník zadal optimalizovat výběr osob
  podle měření, ověřit stejná syntetická data a zachovat chování/WIP bez produkce.
- **Volba / důvod:** omezená hledaná stránka plus všechny již vybrané osoby;
  nativní POST hledání zachová práci i bez JavaScriptu. AJAX není pro omezení
  HTML nutný a přidal by další asynchronní stav/endpoint.
  Změna neomezuje hosty a nedotýká se kanonického writeru ani oprávnění.
- **Varianty:** pouhé skrytí dlouhého seznamu nezmenší HTML; vlastní soupiska
  jako hranice by změnila chování. Cache oprávnění není přípustná.
- **Akceptace / stav:** [plán a průběh](ATTENDANCE_PERSON_PICKER_2026-11-07.md),
  implementace/místní měření/UAT HOTOVO; větev `codex/attendance-person-picker-20261107`,
  [PR #366](https://github.com/KovoPraha/evidenceTreninku/pull/366), finální CI/merge u PR.

Pracovní ID 06/07 kolidovalo s přijatým DOC02/katalogem; ta ID zůstávají,
vlastní rozhodnutí je 09. Historické commitové doklady se nemění.

Doplnění před přijetím PR #366: dvě nativní formy nepředávají neodeslaná pole
sousední části. Volba se zpřesňuje na společný formulář s oddělenými prefixy
omluvy a původní serverovou validací. Nový úplný pár měření a JS/noJS
regrese obou současných draftů PASS; předběžný pár zůstává historický; bez produkce.

[Finální důkazy](verification/attendance-person-picker-20261107/final/RESULTS.md);
#367 dávkové lekce převzaté, celé integrované HTTP zatím nepřeměřené.


Doplnění integračního měřidla: starý celostránkový cap45 je po započtení nové
UI projekce a #367 nahrazen přesným cap56. Původní validator budget, cap1000řádků,
HTML/data parita a relativní úspora zůstávají; vadné reporty jsou odmítané.


## D2026-11-07-05

- **Stav / datum:** PŘIJATO, 7. 11. 2026; autonomní měření podle pokynu vlastníka bez produkčních změn.
- **Volba:** standardní HTTP/UI přihlášení a celé stránky, další pozice/filtry,
  oddělené nezinstrumentované časy a diagnostika, stejné syntetické schéma.
- **Důvod / alternativa:** izolovaný PHP profil neobsahuje bootstrap/navigaci ani
  práci prohlížeče. Lokální časy nejsou produkční SLA; samotný SQL count neurčuje příčinu.
- **Dopad:** 65 HTTP případů a 403 browser pozorování hotové; další priorita
  R06 výběr osob / lekce, nikoli neověřená další optimalizace nebo nasazení.
  Měřená verze feb8fe8c zůstává oddělená od souběžného main 37d0ad68 / ROLE01.
- **Podklady:** [výsledky](verification/full-http-performance-20261107/RESULTS.md),
  [předání a otevřené etapy](SESSION_HANDOFF_FULL_HTTP_PERFORMANCE_2026-11-07.md),
  [událost](EVENT_LOG.md). Větev `codex/full-http-performance-20261107`; [PR #363](https://github.com/KovoPraha/evidenceTreninku/pull/363), CI/merge u PR.

## D2026-11-07-01

- **Stav / datum:** PŘIJATO, 7. 11. 2026. Rozhodl vlastník explicitním zadáním.
- **Otázka:** kde uchovávat plány, koncepty, změny, zamýšlené postupy a rozhodnutí,
  aby na ně mohli navazovat všichni vývojáři přes GitHub bez původního vlákna?
- **Volba a důvod:** verzované tematické soubory jsou projektovou evidencí;
  CURRENT a hlavní session handoff jsou malé průběžně udržované rozcestníky.
  Historii a uzavřené plány zpřístupňují deník, tento log a propojené archivy.
- **Varianty:** paměť/chats samotné nejsou dostupné všem; kumulování historie
  v handoffu prodlužovalo načítání a směšovalo staré a aktuální výsledky.
- **Dopad:** povinné načtení/zápis souborů před implementací, při změně i před
  předáním; limity CURRENT/HANDOFF 80 řádků, kompatibilní session cesta 25.
  Plány se při uzavření nemažou. Dokumentace se předává spolu se změnou přes PR.
- **Realizace a ověření:** [DOC01](DOCUMENTATION_GOVERNANCE_2026-11-07.md),
  [závazný postup](WORK_DOCUMENTATION_POLICY.md), [deník](EVENT_LOG.md).
  Zavedení pravidla neuděluje nové oprávnění k produkčním zásahům.

## D2026-11-07-02

- **Stav / datum:** PŘIJATO, 7. 11. 2026. Vlastník po přípravě přehledu výslovně
  zadal nasazení a ověření změn rolí; stávající role lidí se nesmějí měnit.
- **Volba a důvod:** zachovat současné role a audit, rozšířit dosavadní stránku
  o společný přehled. Ověření zápisů jen na nových technických účtech, nikoli
  na existujícím zaměstnanci nebo dosavadním testovacím účtu.
- **Provozní ověření:** před nasazením čtecí otisk původních přístupů; následně
  skutečné HTTPS formuláře a odvolání všech nových testovacích přístupů s
  deaktivací účtů. Hesla jen v paměti procesu, bez e-mailů. Obnova úklidu má
  vlastní chráněnou fázi a odmítá původní ID.
- **Varianta a omezení:** Computer Use skončil kvůli neurčené URL prohlížeče;
  nepokračuje ovládání desktopu. Serverové formulářové ověření neoznačovat
  za vizuální produkční Chrome UAT. [Plán a akceptace](ACCESS_OVERVIEW_2026-11-07.md).
- **Navazující výslovné zadání ROLE01-VIS:** vlastník následně požádal o nové
  vizuální ověření v prohlížeči pouze čtením. Dokončeno na desktopu a 390/360 px;
  mobilní tabulka má výhradu čitelnosti, posun a editor fungují. Žádné role se
  neměnily. [Nový vizuální protokol](verification/access-visual-20261107/RESULTS.md)
  doplňuje původní technickou přejímku; mobilní redesign zatím jen doporučený.

## D2026-11-07-03

- Doplnění 8. 11. 2026: vlastník výslovně požadoval reálnou přejímku. [P07-UAT](SHOP_DOCUMENT_AUTOMATION_2026-11-07.md#p07-uat--reálná-produkční-přejímka) stanoví důkazy a vlastníky; CI a prázdný worker nenahrazují bankovní pohyb ani přijetí PDF ve schránce. Kroky zůstávají NOT RUN, podklady vlastník 21. 11. přislíbil dodat později.

- **Stav / datum:** PŘIJATO, 7. 11. 2026. Vlastník zadal automatické doklady,
  e-maily při vytvoření/stornu/vratce, ověření, sloučení a nasazení.
- **Volba a důvod:** nové objednávky s výslovným finančním pověřením a adresou;
  neměnný podklad při nákupu, faktura až po úhradě, opravný doklad při stornu.
  Existující minutový worker, stejné účetní služby a unikátní události chrání
  před duplicitami. PDF chyba neblokuje zaúčtování příjmu.
- **Hranice:** samotné storno nevyplácí peníze. Potvrzení vratky až po evidované
  výplatě. Nejasné doručení držet k prověření, neodesílat naslepo znovu.
  Historické objednávky bez pověření zpětně nerozesílat; ruční doklady nepřepisovat.
- **Varianty:** vystavení během platební transakce by spojilo PDF výpadek s penězi;
  plošný nový odesílač by zasáhl staré zprávy. Zvolen omezený worker a verze pověření.
- **Provozní cesta:** při nefunkčním Computer Use chráněná operace s přesným
  vystavovatelem/IČ a existujícím platným finančním pověřením; bez falešné session.
- **Realizace / akceptace:** [plán a provoz](SHOP_DOCUMENT_AUTOMATION_2026-11-07.md),
  [lokální důkazy a otevřené meze](verification/shop-document-automation-20261107/RESULTS.md).

## D2026-11-07-04

- **Stav / datum:** PŘIJATO, 7. 11. 2026; vlastník výslovně zadal začít
  klubovými cenami, změřit před/po, ověřit shodu a nic nenasazovat.
- **Volba a důvod:** oddělený reader pro jednu cenovou prezentaci katalogu/detailu.
  Společné soupisky a pravidla načíst dávkově, zachovat databázové kolace
  a původní cenová rozhodnutí. Checkout a transakční cesta zůstanou kanonické.
- **Varianty:** rozšíření na celý katalogový výřez nebo dlouhodobá cache
  oprávnění nejsou potřeba k odstranění prokázaných opakovaných SQL.
  Měření celého HTTP zůstává další samostatný krok.
- **Dopad a důkazy:** [plán P11 cen](MEMBER_PRICING_READ_PERFORMANCE_2026-11-07.md),
  [parita a měření](verification/member-pricing-read-performance-20261107/RESULTS.md),
  [předání](SESSION_HANDOFF_MEMBER_PRICING_READ_PERFORMANCE_2026-11-07.md),
  [PR #358](https://github.com/KovoPraha/evidenceTreninku/pull/358).
  Implementace/parita hotové a sloučené jako `37d0ad68` / #358; bez deploye a aktivace.

Pracovní označení této volby ve starších commitech PR #358 bylo D2026-11-07-02.
Při převzetí #356 je kolize s jeho již přijatým ROLE01 rozhodnutím vyřešena
společným ID D2026-11-07-04; obsah ani původní commitové důkazy se nemění.

## D2026-11-07-06

- **Stav / datum:** PŘIJATO, 7. 11. 2026, výslovné zadání vlastníka po ROLE01-VIS.
- **Volba:** pod 768 px samostatné sémantické karty osob se skupinami rolí,
  stavem a přímým tlačítkem editoru; nad breakpointem zůstává tabulka.
  Obě zobrazení používají stejný filtrovaný seznam a kanonické definice.
- **Důvod / varianta:** boční posun původní tabulky fungoval, ale skryl jméno
  a lámal štítky do úzkých sloupců. Fixování jména by nevyřešilo šířku rolí.
- **Oprávnění:** implementace, merge, standardní nasazení a čtecí vizuální
  kontrola schválené. Žádná změna stávajících rolí ani založení nových účtů.
- **Realizace / další krok:** [ROLE01-MOB](ACCESS_OVERVIEW_2026-11-07.md), PR #361;
  testy a vizuální produkční přejímka se zaznamenají samostatně.


Následné výslovné potvrzení vlastníka: společně nasadit karty a cenovou optimalizaci #358. Tím je pro toto vydání schválen i deploy původně omezený v D2026-11-07-04.
Realizace: #361 / `3b37e053`, deploy 42365946802 SUCCESS. [Výsledky](verification/access-mobile-cards-20261107/RESULTS.md): role zachované, nové karty vizuálně NOT RUN.

## Úplný rejstřík plánů a jejich výsledků

[Dokončené technické a dokumentační řezy](PLAN_CATALOG.md#dokončené-technické-a-dokumentační-řezy)
mají pro každý soubor vlastní ID, registr a důkaz vymezeného uzavření.
[Historické a nahrazené plány](PLAN_CATALOG.md#historické-a-nahrazené-plány)
včetně etap 0–6 zůstávají dostupné se zdrojem nebo nástupcem.
[Aktivní a neuzavřené plány](PLAN_CATALOG.md#aktivní-a-neuzavřené-plány)
se neztrácejí uvnitř starých promptů. [Úplný index](PLAN_DOCUMENT_INDEX.md)
zahrnuje také datované protokoly a textové podpůrné artefakty.
Tento zpětný audit není novým produktovým rozhodnutím ani dodatečným schválením konceptů.






## Starší rozhodnutí — zachovaná v původních souborech

| Oblast | Trvalý zdroj | Jak číst |
| --- | --- | --- |
| ROLE01 — Lidé a přístupy: implementace, nasazení a technická produkční přejímka hotové | [Plán](ACCESS_OVERVIEW_2026-11-07.md), [důvod a oprávnění](#d2026-11-07-02), [produkční protokol](verification/access-release-20261107/RESULTS.md) | [Uzavření E2026-11-07-07/16](EVENT_LOG.md), #356; původní role přesně zachované, nové testovací účty deaktivované. Formuláře 16/16 PASS; [navazující skutečný Chrome průchod](verification/access-visual-20261107/RESULTS.md) dokončen s výhradou čitelnosti mobilní tabulky |
| Klubové dokončení a přejímka | [CLUB_COMPLETION_DECISIONS](CLUB_COMPLETION_DECISIONS.md) | D01–D20 a jejich skutečné podmínky; není to seznam všech hotových kroků |
| Členská evidence bez sezon | [Pracovní plán](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md), [schválená mapa](MEMBER_EVIDENCE_APPROVED_MAP_2026-11-02.md) | D1–D8 a provozní rozhodnutí; E6–E8 ověřit v aktuálním registru |
| Původní architektura a program | [Zadání a rozhodnutí](plan-eshop-tymova-evidence/02-zadani-a-rozhodnuti.md) | Historické programové D-xxx; dnešní stav a priority určuje registr |
| BAR a účetní hranice | [Plán](BAR_INTEGRATION_PLAN_2026-11-05.md), [kontrakt](BAR_ACCOUNTING_CONTRACT_V1.md) | Provozní přejímka a adaptér zůstávají oddělené |

## Rejstřík uzavřených prací a jejich plánů

Uzavření zde označuje jen uvedený rozsah; zbývající etapy dál patří do registru.
Při každém dokončení doplň řádek nebo odkaz na datovanou část deníku.

| Práce / rozsah | Plán, výsledek a důvody | Historie / další etapy |
| --- | --- | --- |
| AUTO01 / P14 / P10 — konkrétní izolovaná obnova a čtecí triáž hotové | [Plán](AUTONOMOUS_PRIORITIES_1_7_8_2026-11-07.md), [důkazy a meze](verification/autonomous-priorities-20261107/RESULTS.md) | #370; 389 tabulek / 2 triggery, WIP zachované. Neuzavírá celé C04, živé finanční ani vizuální přejímky |
| P05 ranní serverový audit 7. 11. — technický důkaz dokončený | [Plán](MEMBERSHIP_SCHEDULER_MORNING_AUDIT_2026-11-07.md), [výsledek PASS](verification/membership-scheduler-20261107/RESULTS.md) | #347 / 599979d4, start s odchylkou 3 s. Skutečné sjednání/platba a export dál odložené |
| P07 N1/N2 — automatické doklady a komunikace nasazené/zapnuté | [Plán a provoz](SHOP_DOCUMENT_AUTOMATION_2026-11-07.md), [důkazy](verification/shop-document-automation-20261107/RESULTS.md), [volba](#d2026-11-07-03) | #355, přirozený worker ověřen; skutečný bankovní převod a externí doručení zůstávají samostatnou přejímkou |
| P11 klubové ceny — implementace a párové měření sloučené #358 | [Plán](MEMBER_PRICING_READ_PERFORMANCE_2026-11-07.md), [důkazy](verification/member-pricing-read-performance-20261107/RESULTS.md), [volba](#d2026-11-07-04) | [Předání](SESSION_HANDOFF_MEMBER_PRICING_READ_PERFORMANCE_2026-11-07.md), [PR](https://github.com/KovoPraha/evidenceTreninku/pull/358); v main `37d0ad68`, bez deploye, katalog/HTTP dál otevřené |
| DOC01 — souborová dokumentace a stručné předání | [Plán a ověření](DOCUMENTATION_GOVERNANCE_2026-11-07.md), [důvod rozhodnutí](#d2026-11-07-01) | [Předání #357](https://github.com/KovoPraha/evidenceTreninku/pull/357), [deník](EVENT_LOG.md); stav CI/přijetí určuje PR |
| P11 R13 — implementace #352, zahrnutá v nasazení ROLE01 | [Plán a důkazy](verification/medical-read-performance-20261106/RESULTS.md) | [Předání](SESSION_HANDOFF_MEDICAL_READ_PERFORMANCE_2026-11-06.md), celé K0.2 otevřené |
| P11 R05 — implementace #353, zahrnutá v nasazení ROLE01 | [Plán a důkazy](verification/planner-read-performance-20261106/RESULTS.md) | [Předání](SESSION_HANDOFF_PLANNER_READ_PERFORMANCE_2026-11-06.md), hierarchický filtr/HTTP otevřené |
| P11 R06 — implementace #354, zahrnutá v nasazení ROLE01 | [Plán a důkazy](verification/attendance-read-performance-20261107/RESULTS.md) | [Předání](SESSION_HANDOFF_ATTENDANCE_READ_PERFORMANCE_2026-11-07.md), role/HTTP otevřené |
| Refaktoring W6–W15 — technické dokončení | [Komplexní plán](COMPREHENSIVE_REFACTORING_PLAN_2026-10-29.md), [uzavření](REFACTORING_CLOSURE_2026-10-30.md) | Lidská/účetní přejímka v P09; [provozní historie](CHANGELOG-PROVOZ.md) |
| Starší session a dokončené části programu | [Deník a archivní rozcestník](EVENT_LOG.md) | Původní plány, důkazy a rozhodnutí zůstávají v Gitu; nejde o zpětné schválení neověřených kroků |

P11 celé HTTP/browser — [uzavřené měření a důkazy](verification/full-http-performance-20261107/RESULTS.md), [navazující etapy](SESSION_HANDOFF_FULL_HTTP_PERFORMANCE_2026-11-07.md); celé K0.2 otevřené.

## D2026-11-07-07

PŘIJATO, 7. 11. 2026, podle zadání vlastníka pokračovat katalogem.
[Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md): lehká operační projekce celého
katalogu zachová prodejnost, počty a ceny; těžká prezentace jen pro stránku.
SQL LIMIT před cenami/prodejností zamítnuto kvůli změně výsledků; trvalá cache
by potřebovala invalidaci. Parita a měření jsou podmínkou předání. Bez deploye.
První nativní měření ukázalo režii malého katalogu; do 64 aktivních produktů
proto původní cesta podle sondy nejvýše 65 ID. Sonda neurčuje výsledný katalog.
Pracovní ID v předchozích commitech této větve bylo 05; přijaté HTTP rozhodnutí
#363 ponecháno jako 05, katalog nyní 06. Historické doklady zůstávají v Gitu.

P11 katalog — [plán a volba](CATALOG_READ_PERFORMANCE_2026-11-07.md), [důkazy](verification/catalog-read-performance-20261107/RESULTS.md), [předání](SESSION_HANDOFF_CATALOG_READ_PERFORMANCE_2026-11-07.md); implementace/parita/měření hotové v #364, bez merge/deploye.

Při převzetí #361 zůstává jeho přijaté mobilní rozhodnutí 06, katalogové pracovní 06 nyní nese 07. V tomto katalogovém úkolu se deploy nadále neprovádí; samostatné produkční oprávnění ROLE01-MOB se zde nevykonává.

Aktuální pokyn vlastníka v tomto úkolu: ověřené změny commitnout, podle vhodnosti nasadit a pokračovat implementací další doložené optimalizace. Pro katalog je nyní merge/deploy schválený; pro další etapu se nejprve dokládá parita a měření.

## D2026-11-07-08

PŘIJATO podle pokračovacího zadání vlastníka. [Dávkové lekce](ATTENDANCE_LESSON_READ_PERFORMANCE_2026-11-07.md): omezit opakování stejné aktuální kontroly v GET, zachovat výběr kandidátů a transakční writer. Bez cache mezi voláními; parita a měření před/po nutné. UI výběru osob je samostatný větší zásah.

Po nativní paritě a přínosu přibližně 20× u 50 lekcí je podle aktuálního zadání vhodné nasadit i tuto čtecí optimalizaci. Merge a standardní deploy následují až po zelených požadovaných kontrolách; žádné změny osob, rolí nebo docházky.

P11 R06 nabídka lekcí — uzavřený dílčí řez podle D2026-11-07-08: #367, finální CI, parita a měření PASS; [plán](ATTENDANCE_LESSON_READ_PERFORMANCE_2026-11-07.md), [produkční důkaz a meze](verification/attendance-lesson-release-20261107/RESULTS.md), [předání](SESSION_HANDOFF_ATTENDANCE_LESSON_READ_PERFORMANCE_2026-11-07.md). Výběr osob a celé K0.2 dál otevřené.

P11 picker — [finální místní výsledek](verification/attendance-person-picker-20261107/final/RESULTS.md), [plán](ATTENDANCE_PERSON_PICKER_2026-11-07.md), [předání](SESSION_HANDOFF_ATTENDANCE_PERSON_PICKER_2026-11-07.md), PR #366 bez našeho deploye.

## D2026-11-07-10

PŘIJATO 7. 11. podle nového výslovného zadání vlastníka: dokončit #366,
ověřit shodu a přínos, po zelených kontrolách commit/merge/deploy. Původní
zákaz nasazení je historický. Před nasazením doplnit celý HTTP/browser pár
aktuálního main s #367 a pickerem; žádné aktivace ani skutečné zápisy docházky.
[Plán](ATTENDANCE_PERSON_PICKER_2026-11-07.md), [předání](SESSION_HANDOFF_ATTENDANCE_PERSON_PICKER_2026-11-07.md).
Kanonické D09 původního pickeru zachované; dočasné přeznačení na D10 v pracovním
75801847 bylo sjednocené při převzetí d62c3ad2. D10 označuje toto nové pokračování.

P11 picker — dílčí řez uzavřený podle D10 a nového výslovného zadání: #366, nové společné měření, parita a schválené nasazení hotové. [Plán](ATTENDANCE_PERSON_PICKER_2026-11-07.md), [provozní důkaz a meze](verification/attendance-picker-release-20261107/RESULTS.md), [předání](SESSION_HANDOFF_ATTENDANCE_PERSON_PICKER_2026-11-07.md). Celé K0.2 a lidská přejímka otevřené.

Rozšířené celé R06 Windows měření — [plán](ATTENDANCE_PERSON_PICKER_2026-11-07.md), [důkazy](verification/attendance-integrated-http-20261107/RESULTS.md), [předání](SESSION_HANDOFF_ATTENDANCE_HTTP_2026-11-07.md), [volba D11](#d2026-11-07-11). Bez změny produkce v této relaci, další P11 otevřené.

## D2026-11-07-12

PŘIJATO podle nového zadání vlastníka: [P11-R05-H](PLANNER_HIERARCHY_READ_PERFORMANCE_2026-11-07.md) omezí přenos historických kandidátů čtecí agregací podle dne a hierarchie. Předek/potomek odděleně, bez sourozenců, počty přes EXISTS; složité/nekánonické případy a transakce původní cestou. Rekurzivní SQL a trvalá cache zamítnuty kvůli složitosti/invalidaci. Parita a nativní přínos před zelenými kontrolami a schváleným merge/deployem.

P11-R05-H podle D12: finální parita a objemový přínos PASS na obou DB i celém HTTP/Chrome. [Důkazy](verification/planner-hierarchy-read-performance-20261107/RESULTS.md). Vhodné pro schválený standardní deploy až po zelených kontrolách výsledkového commitu; drobná režie jednoho SQL u malé filtrované historie doložená, bez soupisky čas neutrální.

P11-R05-H — uzavřený technický řez podle D12: [plán](PLANNER_HIERARCHY_READ_PERFORMANCE_2026-11-07.md), [parita/přínos](verification/planner-hierarchy-read-performance-20261107/RESULTS.md), [merge/deploy/čtecí důkaz](verification/planner-hierarchy-release-20261107/RESULTS.md), [handoff](SESSION_HANDOFF_PLANNER_HIERARCHY_2026-11-07.md). #374/e36c9ba6 a deploy42394551344 SUCCESS. Lidské UAT/rows examined a celé K0.2 tím nejsou uzavřené.

## D2026-11-07-14

PŘIJATO podle aktuálního zadání vlastníka: [P11-R13-S](MEDICAL_STATE_READ_PERFORMANCE_2026-11-07.md) oddělí běžnou čtecí SQL projekci od složitých budoucích řetězců. Ty zůstávají kanonické, nad limitem a v transakci původní stream. Práva, writer a zdravotní rozhodnutí beze změny. Persistentní stavy/rekurzivní SQL odmítnuté kvůli invalidaci a složitosti. Parita, měření a CI před schváleným merge/deploy. Historický zákaz deploye #352 není aktuální pokyn.

D13 průběžně: první prototyp a7b1bee9 zamítnut pro deploy kvůli regresi celého GET. Opakované agregace nahrazuje cílená sonda a jediná agregace s COUNT/ROW_NUMBER OVER; nejde o rekurzivní SQL ani cache. [Důkaz](verification/medical-state-read-performance-20261107/RESULTS.md), [oficiální MariaDB reference](https://mariadb.com/docs/server/reference/sql-functions/special-functions/window-functions/window-functions-overview). Po změně opakovat paritu a měření obou DB i HTTP, bez předčasného deploye.

D14 upřesnění po měření V3: rychlá projekce pouze pro stav bez doplňkových filtrů; hledání/datum/osoba původní SQL, protože nativní11.4 profil doložil režii scoped větve. Žádný odhad velikosti ani další prahová sonda. Finální časování s explicitně vypnutou SQL query cache, malá pevná režie přiznaná. [Výsledky](verification/medical-state-read-performance-20261107/RESULTS.md).

P11-R13-S — uzavřený technický řez podle D14: [plán](MEDICAL_STATE_READ_PERFORMANCE_2026-11-07.md), [finální parita/přínos](verification/medical-state-read-performance-20261107/RESULTS.md), [merge/deploy/čtecí kontrola](verification/medical-state-release-20261107/RESULTS.md), [handoff](SESSION_HANDOFF_MEDICAL_STATE_2026-11-07.md). #381/938e9c50, deploy42405912779 SUCCESS. Malá pevná režie přiznaná; původní doplňkové filtry zachované. Přihlášené UAT/rows examined a celé K0.2 dál otevřené.

## D2026-11-07-15

PŘIJATO podle nového výslovného zadání Marka: [P11-R13-F](MEDICAL_FILTER_READ_PERFORMANCE_2026-11-07.md). Oddělit bounded výběr kandidátů od stavové historie; malé/prázdné dotazy neopakují plnou tabulku, široké dotazy neopakují textové hledání uvnitř agregace. Datum předfiltruje i historii. Přesná kanonická parita a cache-off měření všech tvarů před schváleným merge/deploy. D14/#381 zůstává historií, novým oprávněním jsou hledání a datum. Bez cache/DDL/rekurze, práva a writer zachované.

D15 upřesnění8.11.2026: cc2a825e hledání přínos PASS, ale dva datumové smíšené profily regresní. Pro datum zkusit nejnovější verified/poslední záznam korelovaným indexovým lookupem, aby se neagregovala širší historie. Bez DDL a bez změny stavu; rozhodne nové párové měření. [Důkazy](verification/medical-filter-read-performance-20261107/RESULTS.md).

D15/V3: korelované head lookupy V2 měřením zamítnuté i při existujícím owner/id indexu. Datumový kandidát/head se vypočte jednou s původním filtrem, vnější dotaz už jen spojuje vypočtené head ID a stránkuje. Žádné produkční DDL nebo nový indexový předpoklad. [Důkazy](verification/medical-filter-read-performance-20261107/RESULTS.md).

D15/V4: po mírné regresi V3 datum_day zvolené latest-verified anti-join pro platnostní datumové stavy, a časné HAVING pro běžné skupiny bez verified. Budoucí missing/revoked s verified hlavičkou musí zůstat výjimkou podle matching ID. Nutné nové široké datumové legacy testy a pending hledání; měření rozhodne. Bez DDL.

D15/V5,8.11.: po čtyřech SQL-only měřeních zůstává datum/poloviční pending regresní. Schválený cíl optimalizace nyní řeší i krycí index bez změny klinických hodnot. Původní plán bezDDL nahrazen; samotný index i kód měřit odděleně. Produkční metadata přečíst před migrací, online ADD INDEX až po záloze a testech, ověřit před aktivací. [Online ADD INDEX/LOCK NONE a krátké metadata zámky — MariaDB](https://mariadb.com/docs/server/server-usage/storage-engines/innodb/innodb-online-ddl/innodb-online-ddl-operations-with-the-inplace-alter-algorithm); žádný slib nulového blokování. [Výsledky](verification/medical-filter-read-performance-20261107/RESULTS.md).

D15 uzavření8.11.2026: V5 přijatá po přesné paritě, opakovaném nativním/HTTP přínosu a15CI; #385/519ff098 nasazeno42477866185. Produkční metadata potvrdila krycí index, klinická data beze změny. Přihlášené UAT zůstává samostatné. [Trvalé důkazy](verification/medical-filter-release-20261108/RESULTS.md).

## D2026-11-08-RH — stránka před podrobnostmi správní historie

PŘIJATO podle nového zadání Marka: po dokončení cen/katalogu/docházky a R05/R13 zvolené zbývající pořadí4 analýzy. Tenké kandidáty a kanonická hierarchie před stránkou25, plné detaily až po ní; přesné celkové souhrny a dostupnost celé historie zachovat. Datové remízy zpřesnit idDESC, hledání potvrzovat serveru. Parita a naměřený přínos před release. [Plán](TRAINING_HISTORY_PAGE_PERFORMANCE_2026-11-08.md).

Uzavření D2026-11-08-RH: po přesné paritě všech stránek a přínosu odstraněné nepoužité LEFT JOIN bez ztráty filtrů; malá režie jediného záznamu přiznaná. #394/ab49947d a deploy42486500282 SUCCESS po14CI. [Výsledky](verification/training-history-page-performance-20261108/RESULTS.md), [produkční protokol](verification/training-history-release-20261108/RESULTS.md). Technický řez hotový; přihlášené UAT a ostatní P11 otevřené.

## D2026-11-08-RHC — stránka před drahými trenérskými AJAX detaily

PŘIJATO podle nového zadání Marka: pokračování zbývající priority4 analýzy po uzavřeném RH. Moje tréninky stále načítají celou historii včetně účastníků; zvoleno před samostatným osobním profilem a plošným bootstrap/session zásahem. Zachovat veškeré výsledky a oprávnění, nejprve měřit celou cestu. [Plán](COACH_HISTORY_PAGE_PERFORMANCE_2026-11-08.md); převzaté ukončené P11-SCALE/R13-F zůstávají v registru a trvalých protokolech.

Uzavření D2026-11-08-RHC: #400/da152282 a deploy42494231010 SUCCESS po14CI a přesné paritě. [Důkazy](verification/coach-history-page-performance-20261108/RESULTS.md), [provozní protokol](verification/coach-history-release-20261108/RESULTS.md). CSRF otáčení se normalizuje pouze v porovnání; žádné oslabení aplikace. Původní veřejný katalog má nově produkt298, výsledek neshody zůstává zachovaný, nový současný průchod stabilní; žádný rollback dat. Technický řez hotový, lidské UAT/ostatní P11 samostatné.

## D2026-11-08-RHA — omezené čtení historie a lazy měření profilu

PŘIJATO podle nového zadání Marka: navázat na uzavřené RHC a prioritu4 analýzy. Zachovat kanonické přístupy/poznámky a přesné celé souhrny, odstranit násobení cizích měření při členství, detaily až pro stránku a měření až po otevření. UNION/window varianty jsou kandidáti k paritě a měření, nikoli předem tvrzený přínos. [Plán](ATHLETE_PROFILE_READ_PERFORMANCE_2026-11-08.md). Historické RH zůstává v registru a trvalých protokolech.

Upřesnění RHA: místo window/group agregace zvolen seřazený úzký sloupec typů a původní PHP počítání; zachovává case/mezery, PHP klíče a pořadí prvního výskytu. Počáteční GET čte pouze COUNT; souhrn typů zůstává lineární až při otevření měření.

RHA měření nahradilo první úzkou PHP agregaci: nativně se prokázala regrese až23% v záložce všech měření. Zvolena binární SQL window/group agregace se stejným prvním výskytem a LIMIT úzkých ID před širokými detaily; předchozí měření zůstane v důkazech.

RHA finální varianta: pouze číselné ID/ordinal uvnitř window, binární typy agregovat až po připojení a detaily číst po LIMIT. Native3/651 obě verze a skutečné HTTP/Chrome PASS; finální časy i přiznané malé režie jsou v [protokolu](verification/athlete-profile-read-performance-20261108/RESULTS.md). Přenos35 místo90909 řádků a lazy HTML řeší celý profil, nikoli jen izolovaný helper. Uvolnění čeká na aktuální CI a exacttree.

Uzavření D2026-11-08-RHA: #404/82efa16d a deploy42521982178 SUCCESS po14CI, přesné paritě a měřeném přínosu. Původní dvě regresní varianty zachované, finální číselné okno+LIMIT a lazy HTML výrazně omezují paměť/přenos. [Výsledky](verification/athlete-profile-read-performance-20261108/RESULTS.md), [release/meze](verification/athlete-profile-release-20261108/RESULTS.md). Původní veřejný wholehash neměl úplnou normalizaci nonce/asset verzí; neshoda zachovaná, nový současný8/8stabilní. Technický řez hotový, UAT a ostatní P11 samostatné.

## D2026-11-08-RGS — souběh globálního hledání bez změny shod

PŘIJATO podle nového zadání Marka: po uzavřených hlavních řezech1–4 ověřit mechanismus analýzy5/6 na skutečné HTTP cestě. Globální substringové SQL neměnit na prefix/fulltext kvůli paritě. Kandidát je bezpečné uzavření session až po čerstvých kontrolách a zápisech, před dlouhým čistým čtením. Syntetický souběh a session revokace/odhlášení musí prokázat přínos a zachování stavu; production handler není zatím doložený. [Plán](GLOBAL_SEARCH_SESSION_PERFORMANCE_2026-11-08.md). Starší RHC zůstává v registru a protokolu.

## D2026-11-08-RAS — aktuální aktivní cesta před teoretickou optimalizací

RGS nevybrané po ověření aktuálníhlavicka.php: false guard vypíná input. Nezapínat funkci kvůli benchmarku. Session mechanismus analýzy6 zacílit na skutečná dvě profilová AJAX čtení, kde již existuje nativní profil vysokého objemu. [Plán](AJAX_PROFILE_SESSION_PERFORMANCE_2026-11-08.md); změna až po fresh auth/profile/note gate, stejné SQL a výstupy. Předchozí koncept/důvody zůstávají verzované.

## D2026-11-08-RAS-RELEASE

PŘIJATO a technicky dokončeno podle podmíněné autorizace vlastníka: #406/95cb33e5,
deploy42531190845 SUCCESS. Přesné celé fragmenty/16CI/SQLfilelock/souběžný logout
a přínos actualpair +Chrome opravňují úzké early-close po fresh gates; žádné SQL
změny/cachepráv či globální read_and_close. První kandidát RGS nevybrán kvůli
vypnutému UI a nebyl aktivován. První fixture/login FAIL zachován.
[Plán a akceptace](AJAX_PROFILE_SESSION_PERFORMANCE_2026-11-08.md),
[provozní důkaz a meze](verification/ajax-profile-session-release-20261108/RESULTS.md).
Handler/lockwait produkce a přihlášené UAT NOT RUN; nevyvozovat produkční SLA.
Parent profil~2,7sTTFB při extrémní fixture je další diagnostický KONCEPT,
bez autorství nového release nebo cache čerstvých práv v tomto řezu.

## D2026-11-09-RAP

Podle dalšího zadání vlastníka zvolen největší doložený zbývající úsek
[analýzy4/6](verification/performance-analysis-20261107/RESULTS.md): parent profil
po RAS stále~2,7sTTFB na extrémní fixture. Nejprve SQL diagnostika; kandidáti
jsou vynechání nepoužitých measurement snapshotů v panelu3součtů nebo dávkové
header agregace. Žádná předem deklarovaná úspora, kanonický export/hash se
nesmí ochudit. [Plán a akceptace](ATHLETE_PROFILE_PARENT_PERFORMANCE_2026-11-09.md).

Upřesnění D2026-11-09-RAP: native diagnostika42570580742 potvrzuje nejdražší
sportsActivityMeasurements (649/1665ms,94752řádků). Vybrána čistá3polová
projekce; používá kanonické closure/event readers a paritu proti úplnému souhrnu,
aniž by měnila legacy souhrn/writery nebo vydávala neúplný contract snapshot.

## D2026-11-09-RAP-RELEASE

Podle podmíněné autorizace vlastníka po přesné paritě a doloženém přínosu
sloučeno #408/ca5fc219, deploy42574460894 SUCCESS. Nová3polová projekce
odstranila nevyužité measurement snapshoty; plný canonical/export/hash i
writery zůstávají byte-identické.16CI/current whole-tree/source, oběDB a
Chrome PASS. [Plán](ATHLETE_PROFILE_PARENT_PERFORMANCE_2026-11-09.md),
[release/meze](verification/athlete-profile-parent-release-20261109/RESULTS.md).
Syntetická data nejsou produkční SLA, přihlášené produkční UAT NOT RUN.
Původní diagnóza/první páry zachované, další header agregace pouze KONCEPT.


## D2026-11-09-TIME

Vlastník 9. 11. zadal blokování chybného času a odolnost zápisu vůči ztrátě
rozepsaných dat. Q2-TIME používá lokální koncept oddělený podle trenéra a
formuláře plus session zálohu při odmítnutém POST. Nejasný výsledek odeslání
neobnovuje automaticky jako nový zápis, protože by mohl duplikovat trénink.
Přílohy nelze bezpečně obnovit z úložiště formulářových hodnot. Rozsah a důkazy:
[plán](QUALITY_NEXT_SLICES_2026-11-08.md#q2-time--odolný-zápis-tréninku-9-11-2026),
[protokol](verification/training-form-resilience-20261109/RESULTS.md).

Následné výslovné pověření vlastníka zahrnulo merge, deploy a ověření.
[Produkční výsledek](verification/training-form-resilience-release-20261109/RESULTS.md)
uzavírá technické vydání; přihlášené UAT ponecháno otevřené po blokaci
Computer Use při zjištění URL. Blokace se neobchází výrobou session ani
zápisem skutečného tréninku. Testerka má konkrétní přejímací scénář.
## D2026-11-09-RAH

Zadání vlastníka 9. 11. vybírá zbývající tři header agregace po RAP.
Zkusit jednu agregaci s nezávislým původním fallbackem; alternativou dvě SQL,
pokud celé HTTP nezrychlí. Bez cache, DDL a změny práv/session.
[Plán a akceptace](ATHLETE_PROFILE_HEADER_PERFORMANCE_2026-11-09.md).

## D2026-11-09-RAH-RELEASE

Po přesné paritě, přínosu celé stránky a18CI na b8f91037 dle podmíněného pokynu
vlastníka sloučeno #410/c47d4008 a chráněně nasazeno42587406908 SUCCESS.
Jedna agregace zachovává duplicity/null/0roky/PDOtypy i nezávislý fallback.
Bez nových suppression/cache/DDL a změny AJAX/writerů/práv/session.
[Plán](ATHLETE_PROFILE_HEADER_PERFORMANCE_2026-11-09.md),
[release/meze](verification/athlete-profile-header-release-20261109/RESULTS.md).
Produkční UAT samostatné; syntetické časy nejsou produkční SLA.

## D2026-11-09-RHI

Vlastník vybral načítání historie po RAH. Ověřit EXISTS membership/detail
s omezenými klíči a postupný původní PHP součet; SQL SUM by měnil numerickou
sémantiku. Bez cache/DDL/změny práv/session. [Plán](ATHLETE_PROFILE_HISTORY_PERFORMANCE_2026-11-09.md).

## D2026-11-09-RHI-RELEASE

Dle podmíněného pokynu vlastníka po přesné paritě a prokázaném přínosu historie
sloučeno #413/c3d34b87,18CI SUCCESS, protected deploy42625502461 SUCCESS.
EXISTS a postupné klíče zachovávají původní orderedPHPsoučet i opětovnou kontrolu
vlastnictví/roku detailů. Bez DDL/cache/práv/session/writer změn. Přijaté #412 zachované.
[Plán](ATHLETE_PROFILE_HISTORY_PERFORMANCE_2026-11-09.md),
[release a meze včetně proměnlivého Měření](verification/athlete-profile-history-release-20261109/RESULTS.md).

## D2026-11-09-RHM

Podle aktuálního pokynu vlastníka ověřit přímý binární souhrn a první klíč
MariaDB GROUP_CONCAT LIMIT1 místo číslování celé historie. Původní reference
zůstává fallbackem při nepodporovaném backendu/krátkém limitu. Bez změny DB
nastavení, cache nebo DDL. [Plán](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

### D2026-11-09-RHM-2 — odmítnutí pomalejšího kandidáta

Nativní parita sama nestačí: první JSON varianta má regresi HTTP, neuvolnit.
Zachovat první vzorky a změřit integer tuple + bounded training selector;
[plán a důkazy](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

### D2026-11-09-RHM-3 — ponechat původní souhrn

Druhý native pokus izoloval přínos detailu165→4ms, ale regresi agregace.
Obě GROUP_CONCAT varianty zamítnuté; další kandidát obsahuje jen bounded
selector a původní souhrn, bez přidaného SQL. [Důkazy](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

### D2026-11-09-RHM-4 — reprezentativní spojení a pořadí joinů

Původní oddělený instrument přednačítal db.php; jeho dílčí SQL čísla se
nepřenesla do HTTP. Celý bootstrap17SQL ukázal pomalý detail i po omezení.
Změna nyní nejprve provede bounded eligible seznam a zachová pořadí pomocí
STRAIGHT_JOIN; ověřit EXPLAIN a celé HTTP, neměnit20%gate.
[Plán a původní důkazy](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

### D2026-11-09-RHM-STATS — reprezentativní statistiky fixture

SHOW INDEX prokázal1–2cardinality při300křádcích a EXPLAIN ALL/BNL.
Obnovit statistiky3vlastních tabulek před OBOU měřenými variantami, uložit
metadata i původní FAIL; žádné aplikační ANALYZE/DDL, gate20% zachovaná.
[Plán a důkazy](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

### D2026-11-09-RHM-PREFIX — omezený pokus s úplným fallbackem

Hledání vlastních25tréninků přes celý klub může u starého profilu škálovat
s cizí historií. Před vydáním zvolen globálníprefix64tréninků; jen plná
25řádková stránka je přesný prefix původního pořadí, jinak původní selector.
Typ/vlastník a původní souhrn zachované. Doplněn velký starý profil900MZ
1990 a gate bez podstatné regrese; případný fallback přidává1SQL.
[Plán a důkazy](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md).

## D2026-11-09-RHM-RELEASE

Po přesné paritě, doloženém přínosu a20CI sloučeno#418/5cc9cf83, protecteddeploy42654922651 SUCCESS dle podmíněného pokynu vlastníka. Původní souhrn ponechaný, dvě agregace odmítnuté, pouze bounded selector dlouhých přehledů. Obnova statistik výhradně ve společné syntetické přípravě obou variant. [Plán](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md), [release a meze](verification/athlete-profile-measurement-release-20261109/RESULTS.md).

## D2026-11-09-RHMS — nové zadání souhrnu

Vlastník nyní výslovně převzal koncept souhrnu do implementace a podmíněně
povolil release. Zachovat nasazený prefix64 selector. Porovnat přesné
binární počty a první klíč typu s původním numeric-window souhrnem na
stejných čerstvých statistikách, nejprve plný bootstrap a pak celé HTTP.
Staré neúspěchy zůstávají historickými důkazy. Žádná změna SQL nastavení,
cache, rolí, writerů nebo DDL. [Akceptace](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md#p11-rhms--souhrn-měření-nové-zadání-9-11-2026).

### D2026-11-09-RHMS-2 — neskládat klíč pro každou vazbu

První přesný pevný klíč prokázal nativní paritu, ale plná bootstrap diagnóza
ukázala vysokou per-row režii. Není vybraný pro release. Měřit count/MAX-date
po typech a první tuple nejnovějšího data; zachovat jeden SQL statement a
původní stránkový selector. Surové důkazy zůstávají v [protokolu](verification/athlete-profile-measurement-summary-20261109/RESULTS.md).

### D2026-11-09-RHMS-GATE — chybějící job není PASS

Přestože kandidát2 má přesnou nativní10.3 paritu a předběžný SQL přínos,
GitHub Internal server error opakovaně nevytvořil11.4/část aktuálních CI.
Podmíněný pokyn vlastníka nelze zatím naplnit merge/deployem; žádná změna
produkce. Nevynechávat backend ani20%HTTPgate, neoznačovat diagnózu za
párový medián. [Důkazy a další postup](verification/athlete-profile-measurement-summary-20261109/RESULTS.md).

### D2026-11-09-RHMS-ACCEPT — souhrn podle nejnovějšího data typu

Kandidát2 má přesnou nativní paritu na obouDB a celé párové HTTP/Chrome
PASS. Počty/MAX datum a první klíč jsou v jednom statementu; PHP řadí jen
seznam typů. Oproti window přes všechny vazby HTTP −36.7/41.6 %, Chrome
warm celá navigace −24.1 %. Původní selector a autorizace/canonical writer
beze změny. Kandidát1 i infrastrukturní neúspěchy zůstávají doložené.
Přijetí implementace ještě není release: čeká všech20aktuálních CI,
whole-tree/source proof a chráněné nasazení dle aktuálního pokynu vlastníka.
[Úplná metoda a hranice](verification/athlete-profile-measurement-summary-20261109/validated-d8/RESULTS.md).

## D2026-11-09-RHMS-RELEASE

Po přesné paritě, doloženém přínosu a všech20CI sloučeno #422/17110a7f;
protected deploy42679050552 SUCCESS dle podmíněného pokynu vlastníka. Souhrn
COUNT/MAX datum a první tuple zachovává přesné pořadí/počty, původní selector
a canonical/autorizaci. Původní pokusy i infrastruktura zachované. Závěrečné
důkazy samostatným docs PR bez druhého nasazení. [Plán](ATHLETE_PROFILE_MEASUREMENT_PERFORMANCE_2026-11-09.md),
[release a hranice](verification/athlete-profile-measurement-summary-20261109/release/RESULTS.md).

## D2026-11-09-RIX — ověřit skutečné schéma před další optimalizací

Aktuální pokyn vlastníka dovoluje další optimalizaci a podmíněný release.
Zbylý drahý profilový read je nejsilnější současný kandidát, ale PK-only
fixture se liší od local-demo indexů. Neodvozovat produkční nedostatek ani
produkční úsporu z neúplného schématu. Testovaný metadata-only support
workflow nejprve přečte skutečné definice; potom obě A/B varianty dostanou
stejné odpovídající indexy a rozhodne nový celý HTTP/Chrome výsledek.
Support PR není dokončením optimalizace. [Postup a brány](ATHLETE_PROFILE_TARGETED_READ_2026-11-09.md).


## D2026-11-09-RIX-H — filtrovat materializaci ownership stejným rokem

Vývoj/Codex podle pokynu vlastníka vybral po nativním42709050977 kandidáta
YEAR v measurement EXISTS: SQL −58.0/55.8%, úplná shoda12scénářů oběDB.
PlainJOIN/IN, summary join-order/narrow/HEX i pokrývající index nevybrané
kvůli nedostatečnému přínosu nebo regresím; raw v [plánu](ATHLETE_PROFILE_TARGETED_READ_2026-11-09.md).
Pouze redundantní filtr stejného tréninku, žádná změna scope, sčítání či schématu.
Commit/merge/deploy aplikace zůstává podmíněný celým HTTP/paritou/Chrome/CI.


## D2026-11-10-ASSET — odstranit prokázaně identickou druhou kopii Bootstrap CSS

Po nativním vyřazení RIX SQL/index variant zvolen bod7 původní analýzy:
3stránky mají stejný CDN i lokální Bootstrap5.3.3. Canonical232803bytes a živé
oba payloady mají shodný SHA384/SRI; appUiAssets poskytuje lokální kopii.
Pouze3tagy odstranit, ostatní zdroje/SQL/roles/writery beze změny. Přínos
primárně2→1Bootstrapstylesheet/30829CDNgzip bytes; FCP/cold/warm/ready změřit
reálně bez mockování sítě a zachovat bez významné regrese. Úzká normalizace
jediného známého resource rozdílu s negativními testy; data/HTML/UI jinak shodné.
Nasadit jen po celé přejímce a aktuálním CI podle [plánu](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md).


## D2026-11-10-ASSET-V — přijmout pouze ověřené odstranění duplicitních stylů

Přijato po 30 zelených CI kontrolách, dvou čerstvých nativních bězích obou DB,
544 měřených Chrome navigacích a 8 pixelově shodných dvojicích screenshotů.
Cold FCP je podle stránky/zařízení o 7–35 % nižší, CSS požadavky 2→1, živý gzip
přenos o 30 829 bytes menší. SQL se nemění a jeho čas není deklarovaným ziskem.
Baseline fyzické PHP kopie mají vlastní správný route root a jediný bootstrap;
jedinou úmyslnou HTML výjimkou je přesný druhý identický CDN tag. PHPUnit
fixture hodin se izolovaně sjednotila na Europe/Prague po reprodukci chyby i na
mainu. Žádná produkční účetní, rolová nebo datová změna. #425/9dbd9eaf sloučeno,
whole-tree totožné s6162; chráněný deploy42727693090 probíhá podle původního
podmíněného zadání vlastníka. [Přejímka](verification/bootstrap-assets-20261110/RESULTS.md).


Potvrzení vydání:42727693090 SUCCESS, záloha389/2, konfigurace/VS/migrace/indexy
zachované, HTTP smoke200 přes serverový fallback a8nezávislýchGET/DOM shodných.
Produkční /bin vrací stávající Apache403 před PHP, stejné jako migrate.php;
nativní PHP404/0 zůstává backstop. Přijato skutečné hostingové odmítnutí bez
uvolnění přístupu; nebylo nutné měnit aplikaci nebo rewrite pravidla.
Dokumentace426 neměníruntime9dbd9eaf a nevyžaduje druhý deploy.


## D2026-11-10-HJS — měřit cachovatelný společný staff JavaScript

Podle nového zadání vybrán neuzavřený bod7 původní analýzy:14.7kB stejného
kódu v každém staff HTML. P11-ASSET ani zamítnuté RIX varianty se neopakují.
Pouze kandidát do měření, nikoli slíbené zrychlení: nový studený request musí
projít bezregresním gate a úspora teplého HTML/cache být skutečně doložená.
Šest serverových hodnot zůstane čerstvých/soukromých, nikdy ve statickém JS;
stejný JS/pořadí/SQL a žádná aktivace hledání nebo push. [Plán](SHARED_HEADER_SCRIPT_PERFORMANCE_2026-11-10.md).


## D2026-11-10-JSZ — přednost skutečné kompresi před novým inline assetem

ProdukčníGET obou stávajícíchJS ukázaly89282bytes identity a max-age30; CSSgzip
není důkazem kompreseJS. HJS by přidal nový nekomprimovaný cold request, proto
není přijat. Prototyp zachovat vevlastnívětvi, novýslice JSZ ověří gzip stejného
veřejnéhoJS podassets skutečnýmApache. Žádná změnaTTL, SWroot, privátníhoHTML,
JSbytes, práv nebo zápisů. [Doklad](verification/shared-header-script-20261110/production-js-transport.json).


### P11-JSZ — přijetí a uzavření

Úzký7řádkový assets/.htaccess prošel12CI, nativním Apache2.4.58/2.4.66,
Chrome a produkčním ověřením po deploy42774356221. Rozbalenébytes13JS i8DOM
shodné, skutečný payload−69 % (hlavní2−70 %); časové zrychlení stránky
neprokázané. Cache30s zachovaná, standardní gzipETag revalidace200 přiznaná,
žádné oslabeníETag nebo force-gzip. PHP/SQL/JS/rootSW/práva beze změny.
HJS4c6ffea0 zůstává pouze prototypem; původní WIP zachovaný. [Release](verification/javascript-compression-20261110/release/RESULTS.md).


## D2026-11-10-HJS2 — nová přejímka inline JS po skutečném gzip

Po dokončeném JSZ má odložený14.7kB staff modul jiné transportní předpoklady.
Znovu jej posoudit podle aktuálního faed76c0 a skutečného Apache gzip/30s cache,
nikoli přeznačit původní zamítnutí. Nevynucovat výsledek změnou TTL, umělými
latencemi nebo oslabením cold/public gate. [Plán](SHARED_HEADER_SCRIPT_PERFORMANCE_2026-11-10.md#p11-hjs2--nové-posouzení-po-nasazení-gzip-10-11-2026).


## D2026-11-10-ASSET2 — skutečná duplicita rozcestníku před inlineJS

Chrome42783645170 odhalil skutečnéCSS2: unversioned +verzovaná totožnáBootstrap,
APItrue/chyby0. HJS2výběr tedy uzavřít bezrelease, všechnycommity/prototyp zachovat.
JednaodstraněnáduplicitníCSSodpověď v centrálním pracovnímrozcestníku má větší
přímýpayloadpřínos a menší sémantickýrozsah nežnováDOMJSONhranice. Ostatnínálezy
bezaktuálníhoHTTP/browserdůkazu nerozšiřovat. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset2--pracovní-rozcestník-nový-řez-10-11-2026).


### ASSET2 — přijetí a release

13CI i oběnativníDB, skutečnýApache/Chrome/cold/warm, source/wholeHTML/pixels/
role/security/checksum/cleanup PASS; přesnýmergedtree nasazen42790212078.
BootstrapCSS2→1, cold−31248gzipB; coldFCPmedian−13,3%desktop/−7,1%mobile,
warmFCP/payload bezezměny, žádné produkčníSLA. Prod8GET/DOM i CSS/SRI/cache
shodné; authUAT kvůlibrowserAPI NOTRUN. HJSprototypy a původníWIP zachované.
[Trvalérelease](verification/workspace-bootstrap-assets-20261110/release/RESULTS.md).

- D2026-11-10-08 — P11-ASSET4: obsahové verze pěti společných assetů místo mtime zachovají payloady i TTL a ušetří při nezměněném vydání CSS 51890 B (v JS TTL 78508 B). Manifest vzniká offline a skutečné bytes hlídá PHPUnit/deploy. Lossless WebP zamítnuto pro zvětšení. Nová přísná katalogová parita je doložená samostatně; chybějící historické before HTML se nenahrazuje domněnkou o fotografiích. Explicitní system-curl ve verifikačním CLI obchází pozorovanou místní transportní chybu, obsah/status/HTTPS gate se nemění. [Měření a meze](verification/catalog-audit-assets-20261110/RESULTS.md).

- D2026-11-10-09 — P11-ASSET5: odstranit dvě CDN Bootstrap CSS kopie z kalendáře individuálních lekcí a velodromu; společné lokální CSS ponechat byte-for-byte. Klubový kalendář již duplicitu nemá, slouží jako control. Akceptace samostatná, bez rozšiřování SQL/rezervací/manifestu. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset5--veřejný-kalendář-a-velodrom-10-11-2026).

- D2026-11-10-10 — P11-ASSET5 přijat dle podmíněného pověření vlastníka: source/HTTP/checksum/role/pixely na2DB i produkci PASS. Silný důkaz je odstranění jedné identické CSS odpovědi a22709 B v živém cold průchodu; FCP zlepšení i controlu nepodporuje zaručený časový zisk. Přesná oprava4zdrojových mezer v comparatoru bez obecné normalizace. [Finální protokol](verification/public-calendar-assets-20261110/RESULTS.md); doklady poCI sloučit bez druhého deploye.

10.11.2026 — P11-ASSET6: vybrána další okamžitá přenosová úspora na dostupných checkout formulářích. Při výběru byly porovnány aktuální veřejné GET a růst SQL; EVENTREAD podmíněný objemový návrh není přijatý runtime. Změna jen dvou tagů, přísná úplná shoda dat/skriptů/podmínek, žádné vypínání guardů. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset6--rychlý-nákup-a-přihláška-10-11-2026).

- 10. 11. 2026 — P11-ASSET6 přijat dle podmíněného pověření vlastníka po source/native2DB/Chrome/13CI a produkční shodě. Odložený EVENTREAD má nyní veřejně0karet, jeho helper se nepřebírá; checkout duplicity mají okamžitý ověřený přenosový zisk22709 B/cold v produkci. FCP zisk12–20ms v izolovaném Chrome není produkční SLA. Guardy beze změny, fixture očekávání zpřesněna podle původního zdroje. [Metoda a meze](verification/checkout-assets-20261110/RESULTS.md); doklady sloučit bez dalšího deploye.

- 10. 11. 2026 — P11-ASSET7 vybraný podle bodu7 analýzy: čtyři stránky stejného rodinného účtu, potenciál celé nadbytečné CSS odpovědi. Můj sport má jinou autentizaci, zůstává mimo řez; HJS2/EVENTREAD/RIX WIP zachované. Přínos bude přijat až podle skutečné baseline/před-po, návštěvnost není známá. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset7--stránky-rodinného-účtu-10-11-2026).

- 10. 11. 2026 — P11-ASSET7 přijatý dle nového podmíněného pověření vlastníka: čtyři CSS odpovědi2→1, přesná source/HTTP/datová i pixelová shoda na2DB, kontrola10/10nativepixelpárů a13CI. Úspora přenosu a FCP jsou skutečná CI měření; produkční anonymní redirecty neprovádějí soukromé šablony, proto přihlášené produkční UAT explicitně NOT RUN. Registrace/role/CSRF/podmínky/writery nezměněné; fixture kalibrace včetně canonicalpayments a updated_at obnovy zachované. Doklady #448 bez druhého deploye. [Metoda a meze](verification/family-assets-20261110/RESULTS.md).

- 10. 11. 2026 — P11-HJS3 zvolen dle bodu7 analýzy po odstranění hlavních staff CSS duplicit: celá hlavička stále opakuje14,8kB JS. Staré HJS2 není přijaté měření; selektivní prověření prototypu a nové gates. Oproti30s prototypu nový obsahový název umožní bezpečnou7dimmutablecache jen veřejného JS bez tokenů; ostatní politiky a privátní HTML zůstanou stejné, shoda/transport/security se musí prokázat. [Plán](SHARED_HEADER_SCRIPT_PERFORMANCE_2026-11-10.md#p11-hjs3--společný-skript-po-odstranění-duplicitních-stylů-10-11-2026).

11.11.2026 P11-HJS3: po14CI a nové native/Chrome přejímce sloučen#449 a nasazen b753f6e7/deploy42920002806 dle podmíněného zadání. Akceptovaná warm úspora25–30% při cold+955–1264B; časové rozdíly nejsou produkční SLA. Delší cache jen veřejného obsahového JS, fresh context zůstává privátní. UAT/importfalse, přihlášené UAT NOT RUN; doklady#450 bez druhého nasazení. [Rozhodnutí a měření](SHARED_HEADER_SCRIPT_PERFORMANCE_2026-11-10.md#hjs3-konečné-vydání--11-11-2026).

- 11. 11. 2026 P11-ASSET8. Doložená duplicita Bootstrap CSS v plánovači má přednost před extrakcí menšího inline CSS hlavičky. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset8--plánovač-11-11-2026).

- 11. 11. 2026 P11-ASSET8. #451/d8ae4f85 nasazen po shodě HTML, pixelů a úspoře 33 206 B cold CSS. [Výsledky](verification/schedule-bootstrap-20261111/RESULTS.md), [deploy 42979420239](https://github.com/KovoPraha/evidenceTreninku/actions/runs/42979420239).

- 11. 11. 2026 P11-ASSET9. Vybrána úspora duplicitního Bootstrapu na veřejném vstupu do KIS. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset9--vstupní-přihlášení-11-11-2026).

- 11. 11. 2026 P11-ASSET9. #453/18bd541b vydán po shodě formuláře a úspoře 33 206 B. [Doklady](verification/signin-bootstrap-20261111/RESULTS.md), [deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43104809135).

- 12. 11. 2026 P11-ASSET10. Vybrána úspora duplicitního Bootstrapu na třech trasách tréninků. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset10--zápis-úprava-a-kopírování-tréninku-12-11-2026).

- 12. 11. 2026 P11-ASSET10. #455/dbab9e6e vydán po shodě zobrazení a úspoře 33 206 B na každé trase. [Doklady](verification/training-form-bootstrap-20261112/RESULTS.md), [deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43164465663).

- 12. 11. 2026 P11-RHC2. Navazující měření a omezení agregace kopírovacího seznamu. [Plán](TRAINING_HISTORY_PAGE_PERFORMANCE_2026-11-08.md#p11-rhc2--omezená-agregace-vzorů-kopírování-12-11-2026).

- 12. 11. 2026 P11-RHC2. #457/87171a67 vydán po shodě celých řádků/HTTP, snímků a měřeném přínosu. [Doklady](verification/training-copy-20261112/RESULTS.md), [deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43215069511).

- 12. 11. 2026 P11-ADM. Zahájeno měření společné agregace čtyř administrátorských počtů. [Plán](ADMIN_DASHBOARD_PERFORMANCE_2026-11-12.md).

- 13. 11. 2026 P11-ADM. #465/be4ce55a vydán po 13 CI a přesné paritě. Vybrány 2 SQL, varianta 1 SQL zamítnuta kvůli regresi. [Doklady](verification/admin-dashboard-20261112/RESULTS.md), [deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43326177751). Přihlášené produkční UAT NOT RUN.

- 13. 11. 2026 P11-ASSET11 zahájeno. Vybrána přesná duplicitní CDN značka administrátorského přehledu po dokončené agregaci; oddělený baseline 722099b7. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset11--administrátorský-přehled-13-11-2026), [důkazy](verification/admin-dashboard-bootstrap-20261113/RESULTS.md).

- 13. 11. 2026 P11-ASSET11 #470/cd04bad6 vydán po 15 CI, HTTP a pixelové shodě. Cold CSS 64454→31248 B. [Důkazy](verification/admin-dashboard-bootstrap-20261113/RESULTS.md), [deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43386354560). UAT/import false; přihlášené produkční UAT NOT RUN.

13. 11. 2026 — P11-ASSET12: zvolen doložený duplicitní Bootstrap ve správě programů. P11-RHC2/ADM již nasazené; EVENTREAD odložený, nepřebírat prototypy. Přijmout jen přesnou shodu a měřený přenosový přínos. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset12--správa-kroužkových-programů-13-11-2026).

13. 11. 2026 — P11-ASSET12 přijat podle úspory reálného CSS přenosu a přesné shody. HTTP časový přínos neprokázán, produkční UAT otevřené. Celý plán zůstává PARTIAL kvůli historickým mezím; doklady bez druhého deploye. **P11-ASSET12 NASAZENO:** [plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset12--správa-kroužkových-programů-13-11-2026), [měření](verification/program-admin-bootstrap-20261113/RESULTS.md). #473/b2ca9f4b, [deploy 43447880903](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43447880903) SUCCESS, 13 CI. Studený Bootstrap CSS 53957→31248 B (−42,09 %), 4 pixelové páry shodné; přihlášené produkční UAT NOT RUN.

13. 11. 2026 — P11-PADMIN: využít existující metadata/terms/roster čtecí kontext pro všechny správní nabídky; zachovat kanonické kapacitní SQL a všechny zamykající/writer cesty. Menší bezpečný řez s doloženým růstem 21N+1 SQL. [Plán](club-programs.md#p11-padmin--dávkové-čtení-správy-programů-13-11-2026).

13. 11. 2026 — P11-PADMIN přijat: omezené dávky metadat, fyzických soupisek a podmínek, stejná kapacitní sémantika a lock writery. Přínos času/SQL za menší paměťovou režii; ne produkční SLA. Výsledkové doklady bez dalšího deploye. **P11-PADMIN NASAZENO:** [plán](club-programs.md#p11-padmin--dávkové-čtení-správy-programů-13-11-2026), [výsledky](verification/program-admin-read-20261113/RESULTS.md). #477/b4d5cfe2, [deploy 43478690110](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43478690110) SUCCESS, 15 CI. CI GET100 nabídek 727→91 / 890→118 ms, přesná shoda; přihlášené produkční UAT NOT RUN.

14. 11. 2026 — P11-PCAP: omezené read-only UNION dávky a společný pure výpočet. Canonical locking/public/checkout zůstává byte-shodný, oddělené predikáty chrání diferenciální parita. [Plán](club-programs.md#p11-pcap--dávkové-kapacity-správy-programů-14-11-2026), [výsledky](verification/program-capacity-read-20261114/RESULTS.md). Původní WIP zachovaný, vydání až po PASS.

14. 11. 2026 — P11-PCAP přijat: omezené dávky read-only SQL a společný pure výpočet, původní writer/locking beze změny. Získaný čas a SQL za režii dávkování, nikoli produkční SLA. Doklady bez redeploye. **P11-PCAP NASAZENO:** [plán](club-programs.md#p11-pcap--dávkové-kapacity-správy-programů-14-11-2026), [výsledky](verification/program-capacity-read-20261114/RESULTS.md). #479/c7b77fa5, [deploy 43633315305](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43633315305) SUCCESS,15CI. Syntetický GET100 94→56 / 93→52ms, přesná shoda; přihlášené produkční UAT NOT RUN.

14. 11. 2026 — P11-ASSET13 volí přesné odebrání CSS tagů na dvou stránkách, společný shell a databázová pravidla zachované. Přijmout až skutečný měřený transport a striktní HTTP/Chrome shodu. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset13--klubový-kalendář-a-správa-katalogu-14-11-2026), [výsledky](verification/calendar-catalog-bootstrap-20261114/RESULTS.md).

14. 11. 2026 — ASSET13 přijat: jen odstranění duplicitních CSS a ověřené ekvivalentní formátování; statický SRI důkaz i negativní kontroly zachované. Přínos je transport, ne produkční SLA; doklady bez redeploye. **P11-ASSET13 NASAZENO:** [plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset13--klubový-kalendář-a-správa-katalogu-14-11-2026), [výsledky](verification/calendar-catalog-bootstrap-20261114/RESULTS.md). #481/837a7112, [deploy 43649462751](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43649462751) SUCCESS, 13 CI. Cold Bootstrap CSS −22709 B, osm pixelových párů stejných. Přihlášené produkční UAT NOT RUN.

17. 11. 2026 — P11-ASSET14: další prokázaný CSS nález v kategoriích a parametrech; hlavní přehledy již dávkové, žádný spekulativní SQL refaktoring. Vyžadována přesná shoda a skutečný transport před přijetím. [Plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset14--kategorie-a-parametry-e-shopu-17-11-2026).

17. 11. 2026 — P11-ASSET14 přijat: přesné odstranění duplicitního CSS a ekvivalentní formátování; přínos je transport, ne serverové SLA. **P11-ASSET14 NASAZENO:** [plán](BOOTSTRAP_ASSET_PERFORMANCE_2026-11-10.md#p11-asset14--kategorie-a-parametry-e-shopu-17-11-2026), [výsledky](verification/category-attribute-bootstrap-20261117/RESULTS.md). #486/9a0bc834, [deploy 44114428641](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44114428641) SUCCESS, 13 CI. Obě DB 39 HTTP/355 checksumů a osm pixelových párů PASS; cold CSS 53957→31248 B (−42,09 %). Přihlášené produkční UAT NOT RUN.

17. 11. 2026 — P11-ATTR zahájen izolovaným měřením: celé fetchAll a opakované dekódování JSON v parametrech variant. Kandidát musí zachovat přesné raw hodnoty a čerstvost každého volání; SQL kolace ani perzistentní cache se nemění. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-attr--objevování-parametrů-variant-17-11-2026).

17. 11. 2026 — P11-ATTR přijat: přibližně poloviční PHP peak a rychlejší repeated data za zveřejněnou režii unique; dvě další sondy nevybrané. **P11-ATTR NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-attr--objevování-parametrů-variant-17-11-2026), [výsledky](verification/attribute-discovery-20261117/RESULTS.md). #488/4270d0cc, [deploy 44131137781](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44131137781) SUCCESS, 13 CI. Repeated30k celé HTTP129→75 /234→118ms; PHP peak přibližně poloviční. Unique HTTP má 6–12 % režii. Parita obou DB/8pixelpárů PASS, přihlášené produkční UAT NOT RUN.

17. 11. 2026 — P11-REVIEW zahájeno: ověřit sdružené COUNT/MIN/MAX částky variant pouze vybraných produktů, zachovat samostatné MIN měny, filtry, limity a celý zbytek katalogové kontroly. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-review--agregace-kontroly-importovaného-katalogu-17-11-2026).

17. 11. 2026 — P11-REVIEW nevybráno kvůli nestálému zisku v místním profilu, produkční kód beze změny. Nový P11-CATMENU měří opakované průchody stromu katalogu, bez změny jeho sémantiky. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catmenu--strom-kategorií-veřejného-katalogu-17-11-2026).

17. 11. 2026 — P11-CATMENU přijat index v rámci jednoho volání: stejné výsledky, velké HTTP ≥20 % na obou DB, zveřejněná paměťová režie. **P11-CATMENU NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catmenu--strom-kategorií-veřejného-katalogu-17-11-2026), [výsledky](verification/category-menu-20261117/RESULTS.md). #490/a3796752, [deploy 44152881039](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44152881039) SUCCESS, 13 CI. Tree1000 celé HTTP 94.0→25.2ms / 76.3→19.2ms; parita/32scénářů naDB/4pixelpáry PASS. Paměťová režie indexu v protokolu. Přihlášené produkční UAT NOT RUN; WIP zachovaný.

17. 11. 2026 — P11-CATLABEL zahájen novým pokynem vlastníka. Porovnat oba kandidáty navazující na CATMENU; zatím diagnóza bez změny aplikace. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catlabel--skládání-popisků-kategorií-17-11-2026).

17. 11. 2026 — P11-CATLABEL: vybráno append/reverse skládání popisků, místní chain250/500 −41–45 % se shodným celým menu. Duplicitní čtení uzlů zůstává koncept. Aktuální striktní CI nahrazuje historickou CATMENU lane (ta se zachová jako ruční replay původního commitu); [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catlabel--skládání-popisků-kategorií-17-11-2026). Nativní přejímka/release čekají.

17. 11. 2026 — P11-CATLABEL přijato append/reverse skládání popisků: přesná shoda a chain250/500 ≥20 % na obou DB, původní i nové CI přísné. **P11-CATLABEL NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catlabel--skládání-popisků-kategorií-17-11-2026), [výsledky](verification/category-label-20261117/RESULTS.md). #492/8347ff50, [deploy 44189981302](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44189981302) SUCCESS,13 CI. Chain500 celé HTTP 81.1→32.3ms / 110.7→43.3ms; parita/36scénářů naDB/4pixelpáry PASS. Přihlášené produkční UAT NOT RUN; WIP zachovaný.

18. 11. 2026 — P11-CATTOP zahájen explicitním pokynem vlastníka. Jen počty kořenů nad všemi záznamy, zachovat doslovné cesty/duplicitní záznamy a fallback neobvyklých typů. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-cattop--počty-kořenových-kategorií-18-11-2026); zatím diagnóza, bez změny app.

18. 11. 2026 — CATTOP vybrán po přesné místní paritě:5000×500 1013→163ms a10000×1000 4898→444ms; jediný kořen +14,7 %. Žádné změkčení bran, nativní/HTTP/Chrome přejímka čeká. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-cattop--počty-kořenových-kategorií-18-11-2026).

18. 11. 2026 — P11-CATTOP přijat souhrn doslovných kořenů: přesná shoda i původní fallback, oba velké cíle native/HTTP ≥20% na obou DB a nezměněné kontroly. **P11-CATTOP NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-cattop--počty-kořenových-kategorií-18-11-2026), [výsledky](verification/catalog-top-counts-20261118/RESULTS.md). #494/43121578, [deploy 44269813909](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44269813909) SUCCESS,13 CI. 10000×1000 celé HTTP 1079.3→321.1ms / 828.4→232.8ms; parita/36scénářů naDB/4pixelpáry PASS. Přihlášené produkční UAT NOT RUN; WIP zachovaný.

18. 11. 2026 — P11-CATREAD zahájen po CATTOP; dvě varianty k nové místní diagnóze (sdílení uzlů / indexovaný filtr potomků), nikoli předem deklarovaný zisk. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catread--další-čtení-kategorií-18-11-2026), aplikace zatím beze změny.

18. 11. 2026 — CATREAD vybrán veřejný indexovaný filtr potomků: tree500/1000 celý filtrovaný výběr lokálně187,9→77,6ms /623,8→107,9ms, přesná shoda. Výkyvy kontrol zveřejněné, sdílení uzlů koncept. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catread--další-čtení-kategorií-18-11-2026), native/HTTP/Chrome čekají.

18. 11. 2026 — CATREAD samostatný index head7b0e0bc7 nepřijat kvůli HTTP tree500 pod20%. Rozšíření o původně profilované lokální sdílení uzlů,6→3SQL při stejné veřejné signatuře menu, source contract obou modulů; původní brány beze změny. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catread--další-čtení-kategorií-18-11-2026).

18. 11. 2026 — CATREAD kombinace lokálně shodná,6→3SQL mimo transakci. Původní transakční sekvence zachovaná bez oslabení CatalogPageReadCompatibilityTest, doplněn guard a oba query budgety. Native/HTTP brány zůstávají20%; finální přejímka čeká.

18. 11. 2026 — CATREAD přijata kombinace indexu a lokálního sdílení uzlů mimoTX; původní transakční sekvence i brány zachované, samostatný index dříve odmítnut. **P11-CATREAD NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catread--další-čtení-kategorií-18-11-2026), [výsledky](verification/category-descendants-20261118/RESULTS.md). #496/e846e5a5, [deploy44367469594](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44367469594) SUCCESS,13CI. Tree1000 filtrHTTP 45.0→21.8ms / 32.2→15.8ms; stav/36scénářů naDB/4pixelpáry PASS. MimoTX6→3SQL, insideTX původní6SQL. Přihlášené produkční UAT NOT RUN; WIP zachovaný.

18. 11. 2026 — CATSEL zahájen aktuálním pokynem vlastníka po CATREAD; dvě varianty k nové diagnóze celého výběru (membership filtru / řadicí klíče). [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsel--výběr-katalogu-po-catread-18-11-2026), aplikace zatím beze změny, WIP zachovaný.

18. 11. 2026 — CATSEL vybrán membership filtr pro největší absolutní místní zisk na širokém katalogu;2500/500745→243ms a5000/10002740→706ms, celé stavy/hash shodné. Řadicí klíče koncept. Pouze vybraný blok, přesný fallback, SourceContract PASS; native/HTTP brány5000/500 a10000/1000≥20% předem, ostatní tolerance stejné. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsel--výběr-katalogu-po-catread-18-11-2026).

18. 11. 2026 — CATSEL statická analýza zachytila nadbytečný is_array(product) při platném list<array> kontraktu. Odstraněna jen tato redundantní část guardu, žádné rozšíření typů/potlačení/baseline. Kontrola typů kategorií a původní fallback zůstaly. Dotčené6testů/100kontrol i source contract PASS, plná předchozí33/4194 PASS. Celá aktuální CI přejímka znovu; brány stejné. [PHPStan pravidlo](https://phpstan.org/error-identifiers/function.alreadyNarrowedType).

18. 11. 2026 — CATSEL přijat membership filtr: přesná shoda i fallback, největší absolutní místní zisk a oba velké native/HTTP cíle≥20%, původní SQL/transakční sekvence i brány zachované. **P11-CATSEL NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsel--výběr-katalogu-po-catread-18-11-2026), [výsledky](verification/catalog-selection-20261118/RESULTS.md). #498/a752cd96, [deploy44404265875](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44404265875) SUCCESS,13CI. 10000/1000 filtrHTTP 1321.5→415.9ms / 632.6→206.8ms; stav/46scénářů naDB/4pixelpáry PASS. SQL3outside/6insideTX stejné. Přihlášené produkční UAT NOT RUN; WIP zachovaný.

19. 11. 2026 — CATSORT zahájen pokračovacím pokynem vlastníka po CATSEL. Nová diagnóza jednorázových řadicích klíčů se stejným PHP tuple porovnáním a původním fallbackem. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsort--řazení-katalogu-19-11-2026), aplikace zatím beze změny, WIP zachovaný.

19. 11. 2026 — CATSORT místní24profilů celý stav/hash PASS, tuple klíče vybrané pro další přejímku; bezpečný guard zachová původní callback, prefix/suffix a celý category modul připnuté. Pevné cíle/tolerance nezměněné. [Data](verification/catalog-sort-20261119/RESULTS.md), native/HTTP/Chrome čekají.

19. 11. 2026 — CATSORT uasort head7d54ffb4 odmítnut:10.3 large5000 overview-customer147,209→120,995ms pouze17,807% pod pevnými20%. Zpřesnění stejného bloku na asort(SORT_REGULAR), nezměněné brány/všechny případy, původní guard/fallback. [Plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsort--řazení-katalogu-19-11-2026).

19. 11. 2026 — CATSORT asort head0b8ed5a2 odmítnut:10.3 large10000 overview-anonymous274,934→225,040ms pouze18,147% pod20%. Profilovaný další kandidát: samostatné sloupce array_multisort(SORT_REGULAR) a původní pozice pro ties, fallback navíc pro ne-list, jinak stejný. Všechny brány/případy stejné, žádný merge/deploy.

19. 11. 2026 — CATSORT finální sloupce/mapa původních klíčů39testů/4869kontrol,12lokálních profilů, plný PHPStan/styl/source contract PASS. Nadbytečné list kontroly nahrazeny přesnou mapou bez potlačení pravidel nebo rozšíření typů; asociativní klíče i velká int ID/ceny mají diferenciální pokrytí. Původní brány/případy stejné, finální CI čekají.

19. 11. 2026 — CATSORT přijaty jednorázové tuple klíče: přesná shoda i původní fallback, všechny pevné order/name cíle≥20% na obou DB, původní SQL/transakční sekvence a všechny tolerance zachované. **P11-CATSORT NASAZENO:** [plán](CATALOG_READ_PERFORMANCE_2026-11-07.md#p11-catsort--řazení-katalogu-19-11-2026), [výsledky](verification/catalog-sort-20261119/RESULTS.md). #500/62c00649, [deploy44473829467](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44473829467) SUCCESS,13CI. 10000/1000 přehledHTTP 318.8→237.3ms / 232.7→164.0ms;30native/82HTTP scénářů naDB/4pixelpáry PASS. SQL3outside/6insideTX stejné. Přihlášené produkční UAT NOT RUN; WIP zachovaný.


## 1. 12. 2026 — Telegram MVP implementace

Vlastník výslovně zadal přímé platné zápisy bez schvalování, původ přes bota.
Implementace ve vlastní větvi codex/telegram-training-api-20261201.
Technický aktér jen audituje vazbu soupisky; uvedené jméno není přihlášení trenéra.
Veřejný write token a osobní Ricky read token jsou oddělené.
Syntetické ověření PASS: 2579 PHP testů, MariaDB souběh, PHPStan, anonymous sweep. Deploy/aktivace NOT RUN.
[Plán](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md).

## 1. 12. 2026 — TRAINING-TELEGRAM-01 v5 hlasový zápis plánu

Nové zadání vlastníka nahrazuje standalone textovou šablonu: výběr vlastního
existujícího plánu, hlasová délka, jmenná účast a náplň, bez schvalování.
Implementace ve stejných PR #563 a klubovy-asistent #1; produkce NOT RUN.
[Plán, rozhodnutí a průběžné výsledky](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md#revize-v5--hlasový-zápis-existujícího-plánu-rozpracováno).
Lokální Whisper byl ověřen českým syntetickým hlasem v odděleném kontejneru.
KIS používá serverové vazby Telegram účtů na trenéry; konkrétní vazby dosud
nejsou nastavené. V1 endpoint defaultně vypnutý. Finální místní ověření PASS:
2586 PHP testů / 61021 tvrzení, MariaDB 11.4 souběh, PHPStan, PSR-12,
15 Node testů, samostatný Whisper build i český WAV/OGG přepis. Provoz NOT RUN.

Volba: deterministický průvodce místo odhadu účasti; revision plánu proti
změně během diktování, atomický zápis docházky a původu. Model není autorita
pro oprávnění. Nová migrace není potřeba, receipt a vazba plánu už existují.

13. 12. 2026 · [KIS-ADMIN-UX-01](KIS_ADMIN_UX_2026-12-13.md) · Registrář dostane pouze maskované výsledky vlastní vazby a přesné reference pro veřejné účty. Delegovaný správce jen pracovní referenci. Změny pošty vyžadují původní kontrolu administrátora a pozici objednávek nebo správce systému s nejvyšším oprávněním. Sdílená adresa není vazba.

- 15. 12. 2026 — KIS-MULTI-SUBJECT-01: nezdvojovat zdrojové soupisky; při neprokazatelném konfliktu primárního nevydat grantový řádek, legacy platby a členství nezastavovat. Archiv rekonstruovat jen z doložených intervalů a úplných auditních snapshotů. Viz [realizace](KIS_MULTI_SUBJECT_2026-12-15.md).

- 15. 12. 2026 — KIS-MULTI-SUBJECT-01: pilot mapy je výhradně čtecí agregovaný check skutečných a doložených historických období, nikoli odhad IČO či hromadný import. Případy bez úplné mapy a primárního mimo grantový podklad; potvrzení skutečné mapy a data účinnosti náleží vlastníkovi, viz [pilot](KIS_MULTI_SUBJECT_2026-12-15.md).

## D2026-11-08-SEC380

- Na přímé zadání vlastníka auditovat PR #380 a předat dokumenty; žádná oprava runtime ani produkční operace.
- Zvolen samostatný dokumentační PR z main, aby audit byl dohledatelný i před integrací S1/S4. Auditovaná revize je pevně uvedená.
- Oddělen potvrzený LOW nález od nedoložené celé HTTP přejímky; globální registrářský rozsah není bez důkazu požadavku na ACL označen za IDOR.
- [Výsledek, otevřená oprava a testy](verification/pr380-security-audit-20261108/RESULTS.md).

## D2026-12-03-VAZ02 — totožnost lekce a zdroj účasti

Rezervovaná náhrada sdílí identifikátor cílové lekce a dítěte s běžným členstvím. Díky tomu může storno odebrat jeho důvod zobrazení a zachovat lekci řádnému členovi. Rodičovský přehled bere účast z evidence kroužku, objednávku připojí jen jejímu majiteli. U účasti bez objednávkové položky se při určování skupiny uplatní skutečné fyzické soupisky a jejich datovaná platnost. Mezeru či nejednoznačné zařazení uvidí rodič jako věc k ověření klubem. [Realizační plán](RODINNY_KALENDAR_A_EXTERNI_KROUZKY_2026-12-03.md), [výsledky](verification/family-calendar-programs-20261203/RESULTS.md).

## D2026-12-03-VAZ01 — pořadí dvou rodinných oprav

Vlastník vybral k rozpracování nejprve rezervovanou náhradu v rodinném kalendáři a poté externě hrazenou účast v přehledu kroužků. Dosavadní služby již evidují obě skutečnosti. Plán proto rozšiřuje jejich čtení, určuje hraniční případy a samostatnou rodičovskou přejímku. [Plán](RODINNY_KALENDAR_A_EXTERNI_KROUZKY_2026-12-03.md), [původní reprodukce](KIS_PROPOJENI_MODULU_2026-12-02.md#ověření-a-doporučený-postup).

## D2026-12-02-VAZ01 — doporučený první výřez propojení KIS

Plánovač navrhuje začít hostem na náhradě v rodinném kalendáři. Rezervace už existuje a společný zdroj obsluhuje web i ICS. Místní syntetický příklad ukázal chybějící cílovou lekci. Alternativní první výřez zpřístupní v přehledu programů oprávněné rodině platnou účast uhrazenou mimo e-shop. Její vynechání se podařilo také reprodukovat. Vlastník si vyžádal plánování a rozšířený prompt, výběr realizace zůstává otevřený. [Koncept, důkazy a varianty](KIS_PROPOJENI_MODULU_2026-12-02.md).

## D2026-12-03-SM02

Vlastník 3. 12. výslovně schválil sloučení [PR #572](https://github.com/KovoPraha/evidenceTreninku/pull/572) a nasazení společného `main` chráněným postupem. Vstupy `uat_schvaleno=false` a `importovat_krouzky=false` zachovávají otevřenou lidskou přejímku a vypnutý import kroužků. Skutečné doručení nové podoby e-mailu potvrdí až příjemce. [Vydání a důkazy](STAFF_NOTIFICATIONS_2026-11-06.md#vydání-3-12-2026).

## D2026-12-04-KOLIZE

Správce rozhodne o příjemci až po kontrole všech účtů a jejich vazeb. Na žádost vlastníka ze 4. 12. je přípustná čtecí diagnostika. Shoda adresy, schválené `self` ani neaktivní pracovní účet samy nepovolují přepsat kontakt, propojit identity nebo vydat první heslo. [Kolize při aktivaci importovaných účtů](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-act-kolize).

## D2026-12-04-ACTAUDIT

KIS-ACT-AUDIT. Během diagnostiky zůstaly produkční kontroly pouze čtecí. Přihlášení za vlastníka by mohlo samo změnit vazbu. Rozhodnutí o jednotlivých účtech vyžaduje ověření vlastníka a vztahu ke sportovci. [Výsledky](IMPORTOVANE_UCTY_AKTIVACE_2026-11-12.md#kis-act-audit).

## TRAINING-TELEGRAM-01 — jediné ověřené párování 5. 12. 2026

Vlastník potvrdil párovací zprávu. Přesná privátní identita přeložena na existující aktivní účet; žádné nové role ani automatické přidávání dalších trenérů. Aktivace v původním autorizovaném rozsahu. [Výsledek](verification/training-bot-activation-20261205/RESULTS.md).

## D2026-12-08-MAKEUP-AGE

Vlastník 8. 12. potvrdil rovnost obou ročníků včetně věku 4–6 a 6–10 let. Náhrada musí mířit do jiné skutečné docházkové skupiny. Důvodem přesné shody jsou překryvy devíti nastavených rozsahů. Před implementací bez ověřování úhrady se ověří neveřejné nabídky včetně Kunratic. [Plán a výsledky](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#makeup-age-01).

## D2026-12-13-KIS-ASSISTANT-01

Vlastník následně upřesnil, že dnes používá převážně TrainingPeaks. Intervals
je výhledová možnost. Tím opravuje původní předpoklad individuálních plánů
v Intervals. Návrh proto nevyžaduje API ani přepis plánu. Nadále platí společné
tréninky v KIS, vlastní svěřenci a využití knih a článků. Prioritou diskuse
je [trenérský zápisník](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md#kis-assistant-01). Samostatný pokyn pro sportovce
navrhujeme kvůli důvěrnosti trenérských postřehů a dohledatelnosti oprav.
Způsob publikace, volba modelu a případný záznam rozhovoru zůstávají otevřené.
Oprávnění zahrnuje koncept a dokumentaci.
