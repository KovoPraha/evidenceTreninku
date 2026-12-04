# TV programy

## TV-SCHEDULE-01 — termíny a správa vysílání

**K OVĚŘENÍ 3. 12. 2026.** Vlastník produktu klub, realizace vývoj KIS,
přejímka obsluha TV. Větev `codex/tv-scheduling-editor-20261203`, základ
`504bbd4b`, worktree `C:/Users/Marek/Documents/Codex/evidencePavel-tv-20261203`.
Rozsah ze zadání zahrnuje implementaci, místní ověření a PR. Vydání a zásah
do živého vysílání se řídí schváleným provozním postupem.

Původní přehrávač čte zveřejněnou revizi podle ID v adrese, přepíná verze
pollingem a dovoluje sdílet adresu mezi televizemi. Doplníme kalendář,
který může obsluha výslovně zapnout pro některou existující adresu. Jeden
program má jeden termín a jednu společnou adresu vysílání. Více adres
může mít různé kalendáře. Před publikací lze k programu uložit termín.
Prázdno nebo konflikt znamená neutrální obrazovku, nouzový režim dovolí
zastavit adresu nebo zvolit konkrétní zveřejněný program. Podrobnost
rozhodnutí je v [logu](DECISION_LOG.md#d2026-12-03-tv01--plánování-na-stávajících-tv-adresách).

Úplná místní migrace, cílený PHPUnit, MariaDB smoke a Chromium PASS.
Implementace je na GitHubu jako návrh [PR #575](https://github.com/KovoPraha/evidenceTreninku/pull/575).
[Protokol](verification/tv-scheduling-20261203/RESULTS.md) uvádí prostředí a meze. Závislosti
jsou pozice Obsluha TV, privátní úložiště, Dompdf a schválený
produkční postup. Následuje CI a přejímka na skutečné televizi.


Modul spravuje veřejné informační carousely na televizích v areálu. Pracovní
pozice **Obsluha TV** má přístup ke všem programům. Správce systému ji přiřazuje
v administraci pracovních pozic; migrace ji běžným uživatelům sama nepřiděluje.

## Tisk a správa obrazovek

**K OVĚŘENÍ, 3. 12. 2026.** Navázání na TV-SCHEDULE-01 v návrhu PR #575,
větev `codex/tv-scheduling-editor-20261203`, výchozí head `8134affe`.
Vývoj KIS připraví PDF všech snímků uložené verze a administraci názvů adres,
seznamů a filtrů. Vlastníkem je klub, přejímá obsluha. Volitelná tisková
velikost A4/A5/A6, výchozí dvě A5 na A4 na šířku s linkou řezu. Samostatný
název adresy neovlivní TV URL ani plánování. Místní ověření je v
[protokolu tisku](verification/tv-print-20261203/RESULTS.md).
[Přihlášené produkční ověření exportu](verification/tv-print-20261203/RESULTS.md#přihlášené-produkční-ověření-exportu) ze 3. 12. 2026 prošlo pro všechny tři dostupné programy. Fyzický tisk a přejímka na TV zůstávají otevřené.

## Schválené produkční vydání

[PR #575](https://github.com/KovoPraha/evidenceTreninku/pull/575) sloučen po 12/12 kontrolách jako `0edd9635`. Společný [deploy 47143231226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47143231226) prošel zálohou, migracemi, aktivací a HTTP ověřením. [Společný protokol](verification/kis-tv-whatsapp-release-20261203/RESULTS.md).

3. 12. 2026 vlastník schválil sloučení a nasazení TV programu a samostatně
také koordinované vydání již začleněného WhatsApp modulu. Vydání z main
provede TV vlákno jedním chráněným během `Nasadit produkci`. Spustí jej
po ověření integrovaného CI, s vypnutou deklarací schválené UAT a importem
kroužků. Převzatá změna WhatsApp přidává tři tabulky a jednu migraci,
TV přidává dvě migrace bez nových tabulek. Stávající provoz TV se ověří
čtecím veřejným postcheckem; konfiguraci kalendáře, pozvánky ani živé údaje
obsluhy vydání ručně nenastavuje. Navazující [přihlášený export](verification/tv-print-20261203/RESULTS.md#přihlášené-produkční-ověření-exportu) prošel. Fyzický tisk a přejímka na TV zůstávají otevřené. [Rozhodnutí](DECISION_LOG.md#d2026-12-03-tv03--společné-vydání-tv-a-whatsapp).

## Příprava vysílání

1. Přepněte pracovní pozici na **Obsluha TV** a otevřete **TV programy**.
2. Vytvořte pojmenovaný program, například Recepce nebo Bar.
3. Přidejte jeden či více snímků. Nastavte pořadí přetažením nebo šipkami a
   délku jednotlivých snímků v sekundách (výchozí hodnota 10).
4. Nahrajte obrázek, případně přidejte textové bloky. Vyberte zobrazení celého
   obrázku nebo vyplnění plochy ořezem. Text může být i bez obrázku.
5. Klikněte na textový blok nebo ho vyberte v seznamu. Nastavte typ a
   velikost písma, barvu, tučné písmo, kurzívu, zarovnání, barvu podkladu a
   krytí. Enter vloží nový řádek, delší řádky se zalamují samy. Blok přesunete
   myší nebo zadáním X/Y a šířku upravíte modrým úchytem nebo číselně. Vybraný
   blok lze posouvat šipkami, se Shiftem po deseti bodech.
6. **Uložit koncept** uloží práci bez změny veřejného programu.
   **Přehrát náhled** ukáže aktuálně rozepsaný carousel včetně neuložených změn.
7. **Zveřejnit změny** současně uloží koncept a vydá jeho novou veřejnou verzi.
   Vypnuté snímky se nezveřejní. Vysílaný obsah je veřejný bez přihlášení.
8. V části **Export do PDF** zvolte **Velikost panelu** a **Verzi pro tisk**.
   **Uložený koncept** zahrnuje i vypnuté snímky. **Zveřejněná verze** tiskne
   poslední zveřejněný obsah. Export v pořadí snímků zachová 16 : 9,
   obrázky, text, barvy a typografii. Název a pořadí jsou uvedené pod každým panelem.
   U formátu A5 jsou dva panely vedle sebe na listu A4 na šířku, uprostřed
   je čára pro rozříznutí. A4 tiskne jeden panel, A6 tiskne čtyři panely na list.
   V tiskovém dialogu zvolte A4 a skutečnou velikost 100 %.

V záložce **Obrazovky** založíte pojmenovanou adresu nebo otevřete její
správu. Název obrazovky má vlastní pole, takže přejmenování programu
nemění pojmenování již nastavené obrazovky. Přehled ukazuje adresu, režim,
aktuálně vysílaný program a odkaz na příslušné programy. Oba přehledy
lze procházet po stránkách a hledat názvem nebo adresou. V programech lze
kombinovat stav a obrazovku, v obrazovkách filtrovat režim. Uvnitř editoru
slouží **Hledat snímek**, filtr stavu a tlačítka **Předchozí** a **Další**.
Obsah PDF se vždy řídí vybranou uloženou verzí.

## Naplánování několika programů

1. V hlavním seznamu vytvořte postupně jednotlivé programy, například
   **Zimní provoz**, **Jarní nábor** a **Letní soustředění**.
2. V každém editoru nastavte **Platnost programu** a stejnou adresu
   vysílání, například `/tv/1`. Zvolte počáteční a koncové datum a uložte
   platnost. Koncové datum bez času zahrnuje i celý poslední den.
3. Po kontrole náhledu každý program zvlášť zveřejněte. V seznamu uvidíte
   platnost a stav. Uložení dalšího konceptu průběh vysílání nemění.
4. V editoru programu, jehož číslo odpovídá adrese, zvolte v části
   **Vysílání adresy** možnost **Zapnout kalendář**. Příklad pro `/tv/1`
   znamená použít ovládání v programu č. 1. Pokud chcete navázat na dosavadní
   vysílání, před zapnutím zahrňte současný program do aktuálního termínu.
5. Na libovolném počtu TV otevřete tuto adresu. Pro samostatný obsah používejte
   jinou existující adresu s vlastním kalendářem.

Čas se vyhodnocuje na serveru podle Europe/Prague. Začátek je včetně, konec
je výlučný. Přesný koncový čas tedy program okamžikem dosažení ukončí.
Při změně hodin editor odmítne neexistující nebo dvojznačný čas a vyžádá
jiný čas. Překryvy aktivních termínů na stejné adrese systém odmítne při
uložení i při obnovení pozastaveného programu. Když není žádný platný a
zveřejněný program nebo jsou data v konfliktu, TV ukáže neutrální obrazovku
KOVO Praha a dál zkouší načíst aktuální program.

V seznamu použijte **Pozastavit** pro jeden program. Uvolněný termín lze
obsadit jiným programem. Pro celou adresu zvolte **Nouzově zastavit** nebo
vyberte zveřejněný program a klikněte na **Vysílat ručně**. Ruční režim
vysílá vybranou verzi i mimo její termín až do návratu ke kalendáři nebo
zastavení. Pozastavené a archivované programy v něm nejsou dostupné.

## Odkazy na televizích

Adresa `https://kis.kovopraha.cz/tv/1` ve výchozím přímém režimu přehrává program
číslo 1. Po zapnutí kalendáře přehrává právě platný program z jeho seznamu.
Čísla přiděluje
aplikace a nemění se při přejmenování programu. Nejde o čísla fyzických TV:
stejnou adresu lze otevřít na libovolném počtu televizí. Sdílí obsah a pořadí,
ale začátek smyčky ani okamžiky přepnutí nejsou mezi zařízeními synchronizované.

Obraz má poměr 16 : 9 a návrhové plátno 1920 × 1080. Všechny rozměry v editoru
jsou body tohoto plátna. Celé plátno se proporcionálně přizpůsobí obrazovce;
jiný poměr stran přidá černé okraje. Přesahující text se ořízne hranou plátna a editor na přesah upozorní. Fonty
Arimo, Roboto, Open Sans, Montserrat, Poppins a Oswald se načítají ze stejného
serveru jako KIS ve formátech WOFF2 a WOFF. Arimo je metrická náhrada Arialu.
Oswald používá pro kurzívu sklon vytvářený prohlížečem.
Pořadí textových bloků určuje jejich vrstvení: později přidaný blok je navrchu.

Přehrávač kontroluje server každých 15 sekund. Novou revizi stejného
vysílání přebírá na konci snímku. Přechod mezi programy nebo ukončení
vysílání přebírá při nejbližší úspěšné kontrole bez čekání na konec snímku.
Pokud při výpadku sítě doběhne známá platnost vysílaného programu, obrazovka
se přepne na neutrální obsah a dál zkouší připojení. Po vydání nové verze
přehrávače je třeba jednou načíst znovu již otevřené televizní stránky.

Tlačítko **Celá obrazovka** se ukáže po pohybu ukazatele nebo stisku klávesy.
Po třech sekundách nečinnosti se skryje. Prohlížeč musí fullscreen podporovat;
automatický start do fullscreen či kiosku po zapnutí je nastavením konkrétní TV.

## Historie a archivace

Editor uchovává historii zveřejněných verzí a audit změn. Starší verzi lze
načíst do konceptu a následně znovu zveřejnit. Archivace zastaví veřejnou
dostupnost programu při další úspěšné kontrole. Kalendář adresy může dál
vysílat jiný program. Obnovení programu z archivu vyžaduje nové zveřejnění
a u naplánovaného programu také obnovení vysílání. Veřejné číslo se zachová.

Souběžné ukládání chrání číslovaná verze konceptu. Starší otevřený editor
nepřepíše cizí novější práci a ukáže výzvu k obnovení stránky.

## Technické předání

- Migrace `20261104180000_tv_programs` vytváří pět vlastněných tabulek a pozici
  `tv_operator`. Migrace `20261203120000_tv_broadcast` přidává do
  `tv_programs` sedm sloupců pro adresu, interval (UTC epoch v sekundách),
  reprezentaci konce, pauzu a ruční řízení adresy a index termínů. Výchozí
  nastavení existujících řádků zachovává dosavadní přímé vysílání.
  Migrace `20261203123000_tv_screen_name` přidává volitelný název obrazovky
  k existující adrese. Pokud není vyplněný, použije se název původního programu.
  Již nastavené TV adresy se při pojmenování nemění.
  Historické texty bez typografie dostanou výchozí Arial.
- Administrace `tv_programs_admin.php` vyžaduje aktivní pozici Obsluha TV a
  CSRF pro všechny změny včetně nahrávání. Superadmin do této pozice přepíná.
- Apache přepisuje `/tv/{kladné číslo}` na veřejný přehrávač `tv.php`. Koncové
  lomítko je podporované, dodané query parametry nenahrazují číslo v cestě.
- `tv.php?id=1&format=json` vrací jen aktuální veřejnou verzi. Obsluha zařízení
  nepotřebuje zaměstnanecké přihlašovací údaje a přehrávač nezakládá session.
- `tv_image.php?id=…` vydá obrázek pouze při použití v aktuální zveřejněné verzi
  některé právě vysílané adresy. `preview=1` a export PDF vyžadují
  přihlášenou pozici Obsluha TV. PDF vzniká na serveru z privátních dat,
  používá Dompdf a po renderu uklidí dočasné soubory.
- Fonty jsou převzaté z [Fontsource](https://fontsource.org/docs/getting-started/introduction),
  balíčky `@fontsource/arimo`, `roboto`, `open-sans`, `montserrat`, `poppins`
  a `oswald` verze 5.3.0. Součástí vydání jsou soubory Latin a Latin Extended
  a příslušné licence ve složce `assets/vendor/tv-fonts/5.3.0/`.
  Tiskové TTF v `includes/tv_pdf_fonts/` vznikly z týchž statických
  WOFF souborů sloučením Latin a Latin Extended nástrojem FontTools 4.69.1.
  Pro původní Arial používá PDF přiložené Arimo.
- JPG/PNG/WEBP/GIF (nejvýše 5 MB, rozměr nejvýše 6000 v každém směru a celkem
  24 milionů bodů) se dekódují a znovu ukládají jako JPEG bez metadat. Průhledné
  pozadí se převede na bílé; animace je statická. Obrázky leží mimo webroot v
  `APP_PRIVATE_STORAGE_ROOT/tv-images`. Na tuto složku se vztahuje souborové
  zálohování soukromého úložiště; samotná databázová záloha obrázky neobsahuje.
- Databázový backup ownership kontrakt zahrnuje všechny TV tabulky.
  Staré obrázky a verze se automaticky nemažou, aby zůstal možný návrat.
- Limity: 100 snímků na program, 20 textových bloků na snímek, 4000 znaků na
  blok, délka snímku 1–3600 sekund. Texty jsou prostý text, nikoli HTML/JS.

Před nasazením použijte standardní CI, databázovou a souborovou zálohu,
verzované migrace a samostatný produkční deploy. Před provozním převzetím
ověřte čitelnost a fullscreen na fyzické TV; test v desktopovém prohlížeči
nenahrazuje tento krok.

## Samostatný produkční funkční test

Ruční chráněný workflow **Produkcni provozni drill**, operace
`overit-tv-programy`, má fáze `prepare` a `cleanup`. Příprava vytvoří novou
jednoznačnou technickou identitu pouze s pozicí Obsluha TV. Nikdy nepoužije
ani neobnovuje heslo existujícího účtu. Vyžaduje veřejný RSA-4096 SPKI klíč
v base64. Přístup se předá výhradně v RSA-OAEP/SHA-256 šifrovaném artefaktu;
soukromý klíč zůstává na počítači, kde poběží prohlížečový test.

`tests/Support/TvProductionBrowserUat.cjs` provede běžné přihlášení,
vytvoření jediného programu `TEST TV <číslo běhu>`, skutečné uploady dvou
PNG, uložení a načtení textů/rozložení, zveřejnění, carousel a převzetí změn
v již otevřené stránce. Nakonec program archivuje. Nesahá na jiné programy.
Prohlížeč běží ze sítě, která má běžný přístup k produkci; test nemění síťová
pravidla ani nepoužívá tunel k obcházení omezení GitHub runneru.

Po každé přípravě je nutné spustit `cleanup` se stejným původním číslem běhu,
i když prohlížečový test selže. Úklid znovu ověří původ identity, archivuje
výhradně její testovací programy, deaktivuje technický i propojený zákaznický
účet, odebere TV pozici a zneplatní relace. Ověří skutečné soubory JPEG proti
databázovým otiskům a nezměněné původní programy. Teprve poté odstraní
soukromé provozní soubory. Historie a obrázky archivovaného testu se zachovají
pro audit; veřejně se nevydávají.

Pokud uživatel výslovně žádá ponechat ukázku pro fyzickou TV, lze při
`cleanup` zadat `tv_uat_keep_program_id`. Musí to být ID již zveřejněného
programu vytvořeného výhradně účtem stejného přípravného běhu. Jen tento
program zůstane veřejný; účet, jeho pozice, relace i provozní přístupové
soubory se zruší obvyklým způsobem. Bez tohoto parametru platí archivace
všech vlastních testovacích programů. Veřejnou URL a obrázek ověřte znovu
anonymně po úklidu.

Prohlížečový přepínač `--post-cleanup` ověří odmítnutí staré relace a HTTP 404
u archivovaného vysílání a obou obrázků. Přihlašovací údaje, soukromý klíč
a cookies nepatří do výsledků ani do Gitu. Výsledky a snímky testovacího
obsahu se ukládají do `output/playwright/`.
