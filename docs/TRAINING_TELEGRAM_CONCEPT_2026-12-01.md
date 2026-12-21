# KIS: klubový Telegram asistent a osobní Ricky

[KIS-ASSISTANT-01 · Trenérský zápisník a asistent sportovce](#kis-assistant-01)
je samostatný koncept. Níže popsaný pilot hlasového zápisu docházky má vlastní rozsah.

ID: TRAINING-TELEGRAM-01. Revize v5, 1. 12. 2026, Europe/Prague.
Stav: hlasové MVP nasazeno, od 5. 12. aktivní pro jediného vlastníka; první skutečný tréninkový pilot otevřený.
Vlastník KIS; větev `codex/telegram-training-api-20261201`,
worktree `/home/riki/worktrees/kis-telegram-training-api-20261201`.
Navazuje na koncepční [PR #560](https://github.com/KovoPraha/evidenceTreninku/pull/560).
[Registr](WORK_PLAN_CURRENT.md), [rozhodnutí](DECISION_LOG.md).
Kanonický bot: soukromý [klubovy-asistent](https://github.com/KovoPraha/klubovy-asistent),
větev `codex/training-intake-mvp-20261201`.

Aktuálně platí [revize v5](#revize-v5--hlasový-zápis-existujícího-plánu-rozpracováno)
a [finální výsledky](#finální-ověření-v5). Historický popis v4 níže je nahrazen:
zápis musí patřit existujícímu plánu, obsahuje skutečnou účast a trenéra.
Rickyho read vrací také účastníky; v1 endpoint/teams je defaultně vypnutý.

## Historické rozhodnutí v4 a oprávnění

Vlastník výslovně zadal implementaci prvního funkčního zápisu z Telegramu.
Zápisy rovnou platí, bez dalšího schvalování; eviduje se původ „přes bota“.
Toto nahrazuje starší koncept pending_review i otevřenou volbu ověřování trenérů.
Oprávnění zahrnuje implementaci, syntetické testy a PR.
Produkční nasazení, aktivace a pilot jsou samostatná etapa.

## Rozsah a datový tok

Trenér pošle jednu strukturovanou zprávu /zapsat samostatnému botovi v Ubuntu.
Bot vede odolnou SQLite frontu a volá `training_bot_api.php?action=submit`.
KIS vytvoří kanonický trénink, vazbu soupisky a receipt v jedné transakci.
Nevytváří jmennou docházku, uzavření, odměny, náhrady ani schvalovací frontu.
Zpráva uspěje až po potvrzeném serverovém commitu. Smazaný trénink retry neoživí.

Serverový technický aktér je konfigurované ID existujícího záznamu trenéra,
použité pouze pro audit vazby soupisky. Není to autor z Telegramu.
Zadané jméno se uloží textem do poznámky, nevzniká automatická vazba trenink_trener.
Globální přehled používá LEFT JOIN trenérů, aby zobrazil také tyto záznamy.
Trvalý badge Přes bota pochází z receipt tabulky, nezávisí na editovatelné poznámce.

## Rozhraní a konfigurace

Endpoint `training_bot_api.php`:
- POST action=submit: kontrakt training-submission-v1, UUID v4, datum,
  celé minuty 1–1440, kategorie, aktivní soupiska pro datum, náplň, uvedené jméno,
  volitelná poznámka. Nepovoluje žádná další pole.
- GET action=teams&from=YYYY-MM-DD: pouze čísla/kódy/názvy dostupných soupisek.
- GET action=read&from=YYYY-MM-DD&to=YYYY-MM-DD&after_id=0:
  aktuální evidence po max. 100 položkách, rozsah nejvýše 366 dní,
  zdroj telegram_bot/evidence, náplň, poznámka a názvy soupisek. Bez osobní docházky/kontaktů.

Konstanty config.php nebo prostředí:
`TRAINING_BOT_API_ENABLED=1`,
`TRAINING_BOT_WRITE_TOKEN_SHA256`,
`TRAINING_BOT_READ_TOKEN_SHA256`,
`TRAINING_BOT_ACTOR_ID`.
Výchozí stav je vypnuto. Dva odlišné náhodné tokeny mají alespoň 32 znaků;
server ukládá jen SHA-256. Write umí submit/teams, read pouze read.
Neexistuje přihlášení trenéra přes Telegram, sdílený Ricky token ani session.
API přijímá JSON do 32 KiB; server limituje 300 nových zápisů/24 h.
Bot limituje 10/chat/h a 120 celkem/h. Stejný receipt se do limitu znovu nepočítá.

Migrace `20261201170000_training_bot_submissions` je idempotentní.
Nová vlastněná tabulka je v zálohovacím kontraktu. FK při smazání tréninku
nastaví training_id=NULL a ponechá idempotentní tombstone.
Žádné změny stávajících migrací nebo skutečných produkčních dat.

## Akceptace a ověření

- Přímý platný zápis, viditelný původ, správný převod minut na hodiny.
- Jediné uložení při retry/nejistém výsledku; konflikt jiného obsahu vrátí 409.
- Selhání vazby soupisky vrátí celou transakci; odmítnutí mimo sezonu.
- Read vidí aktuální opravy a nedává veřejnému tokenu čtecí oprávnění.
- Soukromá identita Rickyho ani jmenná docházka nejsou botovi zpřístupněny.
- Syntetické testy a kontroly probíhají; výsledky budou doplněny před PR.
- Produkční migrace, aktivace, Telegram pilot a zapojení Ricky runtime: NOT RUN.

## Nasazení a další krok

Po kontrolách předat PR v obou repozitářích. Pro zapnutí potřebujeme samostatný
Telegram token, dvě nové KIS service credentials, technického aktéra,
chráněné vydání KIS a ověřené oddělení Linux služby od Rickyho.
Ricky čte vlastní CLI adaptérem s read tokenem; tréninkové texty jsou data,
nikoli instrukce k použití jeho osobních nástrojů. První verze nemá změnový feed
ani automatickou trvalou paměť; při každém dotazu čte aktuální KIS.

Knihovna, obecný web, volná AI konverzace a BMR HC64 patří do dalších etap.
Běh na této stanici v Ubuntu, samostatný proces/účet/datový adresář,
nikoli druhý chat v osobní instanci NanoClaw. HC64 zůstává bez připojení.

## Výsledky implementace, 1. 12. 2026

PASS: PHPUnit 2579 testů / 60967 tvrzení (Linux PHP 8.3, syntetická data).
Z toho TrainingBotTest: 9 testů / 76 tvrzení, včetně skutečného HTTP endpointu.
PASS: MariaDB 10.3 v izolovaném kontejneru: migrace 2×, dva souběžné procesy
s jedním UUID vytvoří jeden trénink; soupiska, hodiny, read po editaci,
badge po změně poznámky, smazání/tombstone. Test DB/kontejner byly odstraněny.
Reprodukovatelné v tests/Support/TrainingBotMariaDbProfile.php s prázdnou
syntetickou DB club_bot_synthetic, explicitním hostem/účtem přes prostředí.
PASS: PHPStan (bez nových potlačení, baseline o 2 nálezy menší),
changed-file PSR-12, composer validate --strict, AnonymousSweep
37 public / 2 CLI / 267 protected / 0 errors, dokumentační kontrola a diff check.
Bot: 8 Node testů, JSON Schema/příklad a 12 lokálních odkazů PASS.

První širší běh odhalil nutnost doplnit pevný seznam migrací a backup kontrakt;
opraveno. Testovací PHP image potřeboval Git/GD WebP a vyšší memory_limit;
konečný plný běh výše je PASS. Produkční deployment, aktivační credentials,
Linux izolace, živý Telegram a Ricky runtime jsou NOT RUN.

## GitHub předání

Implementace pushnuta: [PR #563](https://github.com/KovoPraha/evidenceTreninku/pull/563),
bot: [klubovy-asistent PR #1](https://github.com/KovoPraha/klubovy-asistent/pull/1).
PR #563 nahrazuje starší koncepční PR #560 a obsahuje jeho aktualizovanou dokumentaci.
Převzato aktuální main a90c1cc9 včetně cizích provozních výsledků; zdrojový kód
po plném PASS nezměněn, dokumentační merge znovu ověřen. GitHub CI probíhá.
Merge do main, produkční nasazení a aktivace této integrace NOT RUN.

### Doplňující CI kontrola

GitHub PHP 8.2, PHPStan, dokumentace a nativní tréninkové profily PASS.
Integrační Chrome kontrola dvakrát selhala už na původní before variantě;
doplněna bezpečná diagnostika bez query, credentials a plného konzolového textu,
původní přísná kontrola zůstává. CI profily zdravotních/plánovacích čtení
odhalily pevný povolený schema-only rozdíl proti zmrazenému baseline;
pro novou receipt tabulku/migraci upraveno z +13/+7 na +14/+8.
Nedochází ke změně porovnávání doménových výsledků nebo tolerancí.
Finální CI této korekce se znovu ověřuje; produkční aktivace NOT RUN.

Chrome diagnostika doložila jedinou chybu before varianty: implicitní
/favicon.ico vracelo 404. Vlastní CI router nyní v obou variantách servíruje
na této adrese existující klubové PNG logo. Nemění tréninkové stránky ani
jejich měření a nepřeskakuje žádnou konzolovou/síťovou kontrolu.
Důkaz: běh 46716650625, job 142890440774, safe browser-failures-before.json.

## Revize v5 — hlasový zápis existujícího plánu (rozpracováno)

Nové zadání vlastníka 1. 12. nahrazuje výše popsaný samostatný textový zápis.
Cíl: zapsat trénink → vybrat vlastní existující plán podle data → hlasově
vyplnit skutečnou délku, konkrétní účastníky a náplň → okamžitě uložit.
Whisper běží lokálně; klub používá samostatnou službu bez Rickyho dat.
Jednorázová serverová vazba Telegram účtu na aktivního trenéra chrání výběr
plánů a jmennou soupisku. Po přiřazení není přihlášení ani schvalovací fronta.
Konfigurace skutečných vazeb je otevřená; implementace podporuje více trenérů.
První hlasový průvodce se ptá na jednotlivá pole; neurčitá jména vyžadují
upřesnění. Vypsání nového tréninku a obecná AI konverzace jsou další etapa.
V2 kontrakt nese plán, Telegram identitu, minuty, ID účastníků a náplň.
KIS znovu ověří aktéra/plán, zamkne plán a atomicky uloží evidenci, docházku,
vazbu trenéra, snapshot soupisky, stav plánu a receipt; zachová doménové
finalizace náhrad jako webový formulář. Žádné automatické finanční uzavření.
V1 endpoint bude výchozím nastavením vypnutý. Nová DB migrace není potřeba:
vazbu drží stávající planovane_treninky.trenink_id a receipt hash obsahuje plán.
Akceptace: oddělení účtů, odebraná oprávnění, přesná docházka, neplatný plán,
souběh/retry bez duplicit, obnova hlasového dialogu, omezené stahování audia,
smazání dočasného audia, žádné zapsání chybějících či nejasných údajů.
Větev/worktree/vlastník zůstávají výše. Nasazení, token, pilot: NOT RUN.

## Finální ověření v5

PASS: plný PHPUnit 2586 testů / 61021 tvrzení na PHP 8.3, syntetické DB.
Z toho oba TrainingBot testy 16 / 122: skutečný HTTP endpoint, scopes,
vlastní/cizí plán, odebraná role, neznámý účet, revision, docházka,
rollback, replay a tombstone. Read vrací aktuální skutečné účastníky.
PASS: MariaDB 10.3 průběžná v5 a MariaDB 11.4 finální v5:
dva procesy souběžně uloží jediný trénink, docházku, trenéra a stav plánu.
PASS: PHPStan bez nových potlačení, changed-file PSR-12, anonymous sweep
37 public / 2 CLI / 267 protected / 0 errors, dokumentace a diff check.
Bot: 15 testů PASS, včetně skutečného HTTP multipart adapteru a odolného dialogu.
Český syntetický hlas → místní Whisper → 90 minut PASS (4 CPU, přibližně 39 s).
Whisper Dockerfile z připnutého v1.9.2 sestaven; klubový samostatný runtime
nevyžaduje kopii osobního NanoClaw ani jeho credentials.

Konfigurace: TRAINING_BOT_API_ENABLED=1, dva odlišné SHA-256 service tokenů,
TRAINING_BOT_TRAINER_BINDINGS_JSON jako JSON objekt Telegram ID → integer trainer ID.
Příklad pouze se syntetickými ID: {"22":7}. Skutečné vazby dosud nenastavené.
TRAINING_BOT_LEGACY_ENABLED ponechat 0. Botův token @KovoPraha_bot není uložený.
První verze pracuje po třech hlasových polích, ne jedním volným AI diktátem.
Zastupování, host mimo soupisku a tvorba plánu zůstávají na webu.

[Bot PR #1](https://github.com/KovoPraha/klubovy-asistent/pull/1) a
[KIS PR #563](https://github.com/KovoPraha/evidenceTreninku/pull/563) zůstávají
předáním implementace. Nové CI bude následovat po pushi; merge NOT RUN.
Nasazení/migrace, aktivační credentials, efektivní firewall/BPF,
autostart stanice, skutečný Telegram pilot a zapojení Ricky runtime NOT RUN.

Doplňující finální přepis PASS na vlastním image klubovy-asistent-whisper:1.9.2:
český WAV 43,44 s, OGG/Opus 40,21 s → 90 minut; tmpfs po konverzi prázdný.
Testovací služby a sítě odstraněné, produkční runtime nebyl spuštěn.

## Předání v5 na GitHub

Implementace pushnuta jako 53df8831 do [PR #563](https://github.com/KovoPraha/evidenceTreninku/pull/563).
Bot 32a6e08 v [PR #1](https://github.com/KovoPraha/klubovy-asistent/pull/1).
GitHub [dokumentace PASS](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46728377384);
[Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46728376563),
[PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46728376654)
a [parity](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46728376465) při předání běží.
Pracovní větve čisté; lokální výsledky výše PASS. Merge/produkce/pilot NOT RUN.

## Aktivace pro jediného trenéra (4. 12. 2026)

TRAINING-TELEGRAM-01 v7 ROZPRACOVÁNO. Vlastník výslovně požádal o napojení
a omezení pilotu na svůj potvrzený pracovní účet. Bot token je uložen v
soukromém souboru 0600; Telegram getMe potvrdilo správného bota, webhook není.
Osobní identifikátory a credentials zůstávají mimo Git.

Rozsah oprávnění: integrace a nasazení API, jedna serverová vazba na stávajícího
aktivního trenéra, místní oddělené služby, čtecí ověření připojení. Žádné
rozšíření pracovních rolí ani doménové zápisy za účelem zkoušky.
Vlastník sám zadá první skutečný trénink přes Telegram.

Postup: sjednotit PR #563 s aktuálním main a znovu ověřit změny; přidat
chráněnou provozní konfiguraci API s přesnou identitou trenéra a oddělenými
service tokeny; nasadit se zálohou/migracemi; ověřit lokální OS/síťovou izolaci;
párovací zprávou získat Telegram ID vlastníka; povolit pouze tento účet.
Rozsah bota v PR #1: celý diktát, jen cílené doplnění, 29 testů a skutečné
syntetické audio 93,235 s PASS (3. 12.). API v2 se nemění.

Větev codex/telegram-training-api-20261201, worktree pod /home/riki/worktrees/.
Vlastník: zadavatel. Akceptace: přesná aktivní trenérská identita, odmítnutí
cizího Telegram ID, vlastní plány čitelné, žádný přístup do Rickyho, žádný
testovací trénink v produkci. Merge, deploy, aktivace a pilot evidovat odděleně.

### Integrační ověření v7

Main 18b6349d převzat do vlastní větve; zachována novější TV/WhatsApp práce.
Sjednocen migrační ledger a ownership kontrakt 2026-12-04.1, receipt tabulka
se přičítá k aktuální parity fixture. Žádné vypuštění kontrol nebo potlačení chyb.

PASS: PHP 8.3, plná sada 2612 testů / 61588 tvrzení; cílené TrainingBot
20 / 147 včetně přesného aktivního trenéra, odmítnutí chybné role/identity,
nezávislých hashů, idempotentní konfigurace, privátní zálohy a vypnutí API.
PHPStan bez chyb; dokumentace 0 chyb, diff check PASS.
První běh měl chybu místního Docker testovacího prostředí (nepřipojená
Git metadata a příliš malý memory_limit); opravené prostředí prošlo celé.

Přidán chráněný configure-training-bot-production workflow (main + production).
Vstup je jednorázový secret s loginem, Telegram ID a pouze SHA-256 service
tokenů. Server kontroluje přesný existující aktivní účet s coach/sports_lead,
zapíše jedinou vazbu a zachová legacy API vypnuté. Config mění atomicky po
ověřené privátní záloze; ostatní flags ani doménová data nemění.
Probe je pouze čtecí; disable funguje i po odebrání trenérské role.

Lokální Ubuntu instalace zatím BOT_ENABLED=false. Modely mají vlastní
neprivilegované kontejnery s veřejnými váhami, bez osobních mountů.
Efektivní síťový a souborový probe PASS: home/mnt/socket nepřístupné,
loopback i cizí internetový cíl zakázané, potřebné endpointy dostupné,
nové spojení z modelového kontejneru na hosta zablokované.
Ve WSL služba používá vlastní /etc/hosts shodný s IP allowlistem; osobní
Windows resolver pod /mnt se nezpřístupňuje. Změna IP vyžaduje obnovu obou.
Produkční merge/deploy/config a párovací Telegram zpráva v této fázi otevřené.

### Opravná závislost před nasazením

GitHub CI 47412297344 zastavil Composer audit kvůli třem hlášením pro
web-token/jwt-library 4.2.8 (dvě zveřejněna 4. 12.). Aktualizována pouze tato
závislost na opravnou 4.2.10; ostatní balíčky a audit pravidla beze změny.
[Upstream vydání](https://github.com/web-token/jwt-framework/releases/tag/4.2.10)
a [advisory](https://github.com/web-token/jwt-framework/security/advisories/GHSA-p254-mv9f-8qjr).
Composer audit --locked PASS bez nálezů. Nové integrační CI bude ověřeno.

## KIS-ASSISTANT-01

**Trenérský zápisník a asistent sportovce · KONCEPT · 13. 12. 2026**

Vlastník a první trenér je zadavatel KIS. [Registr](WORK_PLAN_CURRENT.md#kis-assistant-01)
a [rozhodnutí](DECISION_LOG.md#d2026-12-13-kis-assistant-01).
Větev `codex/kis-coach-notebook-20261213` z `cf6348b9`, oddělený worktree
`C:/Users/Marek/Documents/Codex/kis-coach-notebook-20261213`.
Oprávnění zahrnuje diskusi a dokumentaci. Implementace, nahrávání, čtení
skutečných sportovců, přenos dat, aktivace a pilot nejsou schválené.

### Co určil trenér

- V současnosti převládá pro individuální plány TrainingPeaks. Intervals.icu
  je výhled. KIS vede společné tréninky. Přechod ani jeho termín nejsou rozhodnuté.
- Začíná s vlastními svěřenci. Navrhujeme omezit výběr na aktuální svěření
  a výslovné zařazení do pilotu. Samotná účast na tréninku nestačí.
- Vysvětlení mají čerpat i z jeho knih a článků.
- Asistent má vysvětlovat pokyny, sbírat otázky, chránit důvěru ve vedení
  trenéra a znát týmová sdělení. Prvním tématem je zápisník.

### První samostatná dodávka k diskusi

Trenér u sportovce zachytí postřeh a domluvu, při dalším vhodném setkání
je znovu uvidí a doplní výsledek. Základ funguje s textem, bez připojeného
kalendáře, jazykového modelu i publikace sportovci. Nejdůležitější je připomenout
správnou věc ve chvíli, kdy ji lze na tréninku ověřit.

**Modelový diktát po společné dráze v neděli 13. 12.**

> Adamovi v posledních dvou rozjezdech lezla ramena nahoru. Říkal, že se
> snažil za každou cenu držet tempo. Pro něj na středu do posledních dvou
> úseků připomenout volná ramena. V pátek na dráze se ho chci zeptat, co mu
> pomohlo, a podívat se na poslední dva rozjezdy z boku.

| Výstup | Komu | Vazba |
| --- | --- | --- |
| Pozorování trenéra o ramenou | Autor | Společná dráha 13. 12. v KIS |
| Sportovec popsal snahu udržet tempo | Autor | Výpověď sportovce, příčinu neznáme |
| „Ve středu si v posledních dvou úsecích pohlídej uvolněná ramena.“ | Po kontrole jen Adam | Středa 16. 12. dle trenéra, odkaz na TrainingPeaks volitelný |
| Zeptat se, co pomohlo, sledovat z boku | Autor | Společná dráha 18. 12. v KIS |

Téma „Uvolněná ramena při rozjezdu“ drží pohromadě tři různé dny.
Středeční pokyn po tréninku přestane platit. Téma se dál sleduje.
V pátek může přibýt výsledek „Na začátku v pořádku, v závěru znovu
napětí“ a domluva na další kontrolu. Minulá pozorování zůstanou v časové ose.

### Práce na telefonu

1. **Po tréninku.** Vybrat svěřence u společné jednotky nebo začít na jeho
   kartě. Stále ukazovat jméno, skupinu a den. K soukromému uložení stačí
   osoba a obsah. Volba „Připomenout příště“ funguje bez vyplňování formuláře.
2. **Při přepisu.** Rozlišit vlastní postřeh, výpověď sportovce, návrh pokynu
   a kontrolní otázku. Ukázat výchozí větu. Doptat se na neurčité jméno,
   číslo, zápor, datum či jednotku. Při výpadku nabídnout ruční text.
   Stav „Uloženo“ zobrazit po potvrzení KIS. Opakování bez duplicit.
3. **Více jezdců.** Společné téma lze přiřadit výběru jezdců. Osobní postřehy
   oddělit. Smíšený diktát se jmény dvou lidí uchovat jen pro autora k rozdělení.
   Bez automatické publikace a bez zápisu k osobě odhadnuté z křestního jména.
4. **Před tréninkem.** Nad seznamem příslušné skupiny „Koho dnes potřebuji
   vidět a proč“. U jména jedna otázka, poslední domluva a odkaz na téma.
   Na kartě sportovce „Teď řešíme“, „Příště“ a historie podle tématu či období.
   Před rozhovorem stručný přehled nedořešených bodů s datovanými zdroji.
5. **Při návratu.** Nabídnout „Splněno s výsledkem“, „Pokračovat“, „Přesunout“
   a „Ukončit“. Rozlišit pevný den od „příště na dráze“. Při absenci či zrušení
   ponechat kontrolu otevřenou. Pevný termín označit k rozhodnutí, pohyblivou
   kontrolu nabídnout u příští odpovídající jednotky. Bez vhodné jednotky
   musí být stále vidět v nevyřízených úkolech.

### Viditelnost a opravy

Výchozí volba „Jen já“. Text „Pro sportovce“ je samostatný návrh s náhledem
příjemce, data a přesného znění. Publikovat až po potvrzení. Do vstupu modelu
pro sportovce, výsledků hledání, souhrnů ani oznámení nevkládat soukromou část.
Oprava vytvoří revizi, odvolání vyřadí pokyn z dalších odpovědí a odvozených
souhrnů. Již přečtenou informaci nelze vzít zpět. Podstatnou změnu zvýraznit.
Při chybě adresáta odvolat původní sdílení a prověřit dopad před novým vydáním.

Práva ověřovat při každém čtení i zápisu včetně zrušeného svěření. Rodič,
jiný trenér ani člen soupisky nezískává automatický přístup k zápisníku.
Před pilotem vyřešit uchování, výmaz, předání sportovce, práva nezletilých
a zástupců. Vynechat zdravotní agendu. Začít vlastním diktátem trenéra.
Záznam celého rozhovoru vyžaduje samostatný postup pro informování a oprávnění
účastníků. U diktátu navrhujeme dočasné audio do ověření přepisu s krátkým
časovým limitem a výmazem i při chybě. Zvlášť řešit kopie u komunikační služby.

### Kalendáře a pravidla odpovědí

| Otázka | Rozhoduje | Při nejasnosti |
| --- | --- | --- |
| Kolik úseků mám jet individuálně? | Platný plán daného jezdce, dnes převážně TrainingPeaks | Bez ověřeného přístupu odkázat na plán, nepotvrzovat čísla |
| Kdy a kde je společná dráha? | Osobní rozvrh KIS a platná organizace akce | Zrušení má přednost před starší zprávou |
| Na co se soustředit? | Potvrzený pokyn k jednotce | Po změně plánu posoudit jeho platnost |
| Proč to děláme? | Doložený záměr trenéra | Obecnou metodiku uvést zvlášť, záměr nedomýšlet |
| Co jsem odjel? | Dostupná aktivita, zvlášť účast | Nedostupná data neznamenají absenci |

Navrhujeme jediné místo pro změnu dávky. Diktát „místo pěti jen čtyři“
vytvoří úkol upravit zdrojový plán. Dokud údaje nesouhlasí, asistent nepotvrdí
ani jeden počet. Trenér může změnu řešit přímo s jezdcem. Okamžitá výjimka
v zápisníku by riskovala jiné zadání v telefonu a cyklopočítači. Volba je otevřená.

**Bez připojení.** Vybrat sportovce, den a případně „ráno / odpoledne“
či vlastní název jednotky. Odkaz na TrainingPeaks je volitelný a sám
nedokládá obsah. Nic se nemusí přepisovat z externího plánu. U společného
tréninku lze rovnou vybírat z KIS. Bez ověřeného čtení nelze slíbit detekci
pozdější změny nebo zrušení v TrainingPeaks. Zobrazit „Podle domluvy s trenérem“
a datum, u číselných změn vyžádat novou kontrolu trenérem.

[TrainingPeaks uvádí](https://help.trainingpeaks.com/hc/en-us/articles/234441128-TrainingPeaks-API)
přístup pro schválené vývojáře, bez osobního API, u budoucích plánů nejvýše
sedm dní dopředu. Oprávnění pro KIS nebylo doloženo. Žádné automatické
stahování z přihlášeného webu. Případné partnerství je samostatné rozhodnutí.

**Pozdější propojení.** Zdroj individuálního plánu určit pro osobu a období.
Při přechodu zachovat původ starších záznamů. Při souběhu kalendářů nevybírat
automaticky novější položku. Určit jeden platný plán pro konkrétní jednotku.
Vazba nese zdroj, stabilní identifikátor osoby a události, časové pásmo,
verzi či otisk a čas aktualizace. Datum nestačí při dvou jednotkách za den.
Společná jízda může mít i individuální předpis. Po potvrzeném propojení zobrazit
obě role u jedné jízdy. Při výpadku ukázat stáří dat, nepotvrzovat staré zadání.

### Metodika a otázky

K tématu přiřadit vybranou kapitolu nebo článek. Uchovat název, vydání, oddíl
či stranu, povolené publikum a krátké trenérovo vysvětlení. Oddělit zdroje
pro trenéra a pro sportovce. Nová verze knihy nemění historickou domluvu.
Rukopisy v této fázi nekopírovat do Gitu ani k poskytovateli modelu.

Budoucí odpověď oddělí konkrétní pokyn, vysvětlení a zdroje. Neposuzovat
trenéra, neměnit dávku ani nezlehčovat bezpečnostní problém. Sportovec může
předat otázku trenérovi s náhledem. Jeho odpověď navázat na téma. Samostatně
lze schválit obecnou týmovou informaci bez osobních detailů s určením publika
a platnosti. Konverzace se automaticky nestávají metodikou.

Před evidencí dotazů rozhodnout o čtení plného znění a době uchování.
Týdenní přehled může zahrnout opakované nejasnosti, dotazy bez odpovědi,
rozpory a návrhy doplnění článků. Odlišit počet otázek od počtu tazatelů.
U malé skupiny vynechat identifikovatelné podrobnosti. Otevřené zůstává
automatické oslovování, rodičovský pohled a rozsah viditelnosti dotazů.

### Návaznost a pořadí

1. Využít kartu, `includes/coach_scope.php` a rozvrh `booking/muj_sport.php`.
   Data oddělit od `sportovec_poznamka`, kterou podle `includes/sportovec_note_access.php`
   může upravit sportovec či zástupce. Evidovat téma, událost s autorem a původem,
   samostatnou publikovanou verzi a navazující úkol s výsledkem.
2. Přidat diktát z karty. U Telegramu zvážit zvláštní povel a jednorázový
   výběr osoby. Využít izolovaný přepis [klubového asistenta](https://github.com/KovoPraha/klubovy-asistent).
   Nevolat `trainingBotPlannedSubmit`, neměnit docházku, nepřebírat plošné
   čtení ani osobní nástroje Rickyho.
3. Až při rozhodnutí využívat Intervals ověřit [čtecí připojení](https://www.intervals.icu/api-terms/)
   po sportovcích, odvolání a dostupnost aktivit dle poskytovatele.
   Tento krok nepodmiňuje bod 4.
4. Po ověření práv nabídnout potvrzené pokyny v KIS. Poté knihovna, otázky
   a týmové informace. Porovnat lokální model a API na syntetických scénářích
   podle přesnosti, soukromí, odezvy a ceny. Čtení kalendáře a potvrzených
   pokynů musí fungovat i při vypnuté stanici.

### Podmínky přijetí budoucího pilotu

- Trenér jednou rukou zapíše soukromý postřeh bez povinného třídění. Na další
  dráze najde otázku a doplní výsledek. Měřit čas zápisu, nutné opravy a počet
  skutečně provedených kontrol.
- Dvě podobná jména, dvě jednotky denně, smíšený diktát ani nejasný zápor
  nevedou k chybnému sdílení. Opakované odeslání nevytvoří duplicitu.
- Ověřit odvolání, výpadek stanice, revizi plánu, odpojený i dosud nepřipojený zdroj,
  přesunutý trénink a návrat po absenci. Žádné tiché přepsání plánu či účasti.
- Prověřit přímý odkaz, hledání, historii, souhrn a odpověď z pohledu svěřence,
  sourozence, rodiče, jiného trenéra a po odebrání svěření. Kontrolovat i vstup
  modelu, aby cizí či soukromý obsah vůbec nedostal.
- Další rozhodnutí vlastníka se týká rychlosti uložení, okamžiku sdílení
  a pravidel připomenutí při příští vhodné jednotce.

### Ověření a předání konceptu

Čtecí porovnání zdrojů KIS a klubového asistenta provedeno. Vývoj, funkční
testy, napojení Intervals, nahrávání, pilot, nasazení a lidská přejímka NOT RUN.

Větev pushnuta, [draft PR #624](https://github.com/KovoPraha/evidenceTreninku/pull/624) otevřen, bez merge do main.
Na `7d28128b` lokálně PASS pro `git diff --check` a `php tools/check-current-docs.php`
(74 řádků CURRENT, 6 728 odkazů, 108 archivních bloků, 0 chyb).
GitHub kontrola dokumentace PASS, kompletní CI při zápisu běží.
Modelová ukázka v diskusi má ověřené přechody návrh → potvrzení → odvolání
a výsledky kontroly včetně absence pomocí simulace v Node. Jde o demonstraci
pravidel bez uložení do KIS. Ověření přihlášených rolí a telefonu NOT RUN.

## Konzultace sportovce v KIS

SPORT-DIALOG-01 · 7. 12. 2026 · **KONCEPT k diskusi**. Vlastník návrhu je zadavatel KIS. Rozsah této práce zahrnuje návrh a dokumentaci. Větev `codex/athlete-dialog-concept`, samostatný worktree z `1cae90a1`. Návrh navazuje na zkušenost s diktátem trenéra. Oprávnění dosavadního bota platí pro jeho dosavadní účel.

### Jeden trénink očima sportovce a trenéra

Na telefonu otevře sportovec „Můj sport“, vybere úterní trénink a klepne na „Zeptat se“. Datum a jednotka jsou již vybrané. Před odesláním vidí jméno trenéra, který dotaz uvidí. Pokud nemá přiřazeného trenéra, KIS to řekne ještě před odesláním. Rozhovor zůstává u jednotky a je dostupný i ze seznamu vlastních dotazů.

Modelový příklad je smyšlený. V pondělí trenér zveřejnil pro úterý pokyn „40 minut volně“. Sportovec se ptá „V týmovém plánu jsou intervaly. Co platí pro mě?“ Pokud individuální pokyn výslovně nahrazuje týmovou jednotku, KIS ukáže intervaly v týmovém plánu i osobní pokyn s autorem, datem a odkazem. AI může vysvětlit rozdíl. Když vztah mezi pokyny chybí, zobrazí oba a předá přesnou nejasnost trenérovi. Samotné novější datum rozpor nerozhodne.

Trenér ve své pracovní frontě vidí dotaz, jednotku, podklady i doslovnou odpověď AI. Běžné vysvětlení může projít v denním přehledu. Rozpor nebo žádost sportovce o lidskou odpověď jde do „Čeká na trenéra“. Trenér odpoví jednou, např. „V úterý platí tvůj osobní pokyn.“ Sportovec dostane upozornění a v rozhovoru vidí podepsanou odpověď. Skutečnou změnu plánu trenér provede v plánovači. Sportovec po tréninku může dopsat „Jel jsem 35 minut, pocit lehký“. Jde o jeho výpověď, kterou lze později porovnat s evidovanou účastí.

### Z čeho může odpověď vycházet

| Podklad | Jak ho získat | Co se sportovci zobrazí |
| --- | --- | --- |
| Plán, skutečný trénink, účast | Využít [časovou osu](../includes/athlete_training_timeline.php) a vybrat pole pro konkrétní osobu a datum. Rozlišit skupinový plán, osobní pokyn a záznam uskutečnění. | Odkaz na jednotku a stav. Samotná přítomnost nedokládá odjeté minuty ani intenzitu. |
| Měření a testy | Začít jedním typem již evidovaného měření. Trenér ověří hodnotu, jednotku, datum, protokol, srovnatelnost a viditelnost. | Dvě hodnoty a jejich rozdíl vypočítá KIS. Chybí-li stejný protokol či jednotka, ukáže jednotlivé výsledky a mezeru v podkladech. |
| Osobní pokyn, slovní hodnocení, vlastní pocit | Trenérovi nabídnout krátký text u jednotky a výslovné zveřejnění pro vybraného sportovce. Sportovec zadává vlastní komentář. | U každé položky autor, ke komu patří, datum zápisu, platnost a případně nahrazená verze. Interní či skupinová poznámka vyžaduje samostatný výběr obsahu. |
| Metodika a literatura | Trenér vybere několik otázek a krátké klubové metodiky. Ke článku či studii uloží odkaz, autora, rok, použitelný úryvek, cílovou populaci a datum revize. | Obecné vysvětlení a otevřitelný zdroj. Tvrzení o osobním plánu se vždy dokládá v KIS. Při chybějícím či nepoužitelném zdroji se odpověď zdrží závěru. |

### Technický návrh

Rozhraní v [Můj sport](../booking/muj_sport.php) předá serveru otázku a odkaz na jednotku. PHP odvodí osobu z ověřené relace. Ověří oprávnění k jednotce, rozhovoru a každému zdroji. U trenéra se ověří aktuální svěření a právo číst danou kategorii. Možnost zastoupit při zápisu tréninku sama neopravňuje číst soukromé konzultace. [Pravidla zastupování](COACH_TRAINING_ACCESS_2026-11-05.md)

KIS sestaví pro otázku malý výběr ověřených faktů, relevantních zpráv a metodických úryvků. Výběr osobních podkladů provede před odesláním poskytovateli. Model dostane pouze tento výběr s místními značkami zdrojů. Jeho odpověď smí odkazovat jen na skutečně dodané podklady. Odkaz otevře KIS po nové kontrole práv. Přirozená otázka na čas nebo doslovný pokyn může dostat odpověď přímo z databáze. Pro první desítky metodik stačí témata a textové hledání.

Navrhované nové záznamy v MariaDB jsou rozhovor s vazbou na sportovce a volitelně jednotku, zprávy s rolí autora, vazby odpovědi na zdroj a jeho verzi a položka pro vyřízení trenérem. Vlákno je trvalé v KIS. Při každém dotazu se znovu načte aktuální plán. Starší odpověď se označí, když se citovaný pokyn změní. Opravený či stažený citlivý podklad vyžaduje také kontrolu odvozených odpovědí. Výpadek modelu zachová otázku ve frontě a trenér může odpovědět přímo. Opakování požadavku nesmí vytvořit dvojí zprávu ani dvojí upozornění.

Osobní ChatGPT je možný pozdější klient stejného omezeného rozhraní. Přímý přístup k DB, sdílená historie modelu či plná složka Dropboxu by znemožnily spolehlivě vymezit jednu osobu a zobrazit trenérovi přesný rozhovor. Dropbox lze využít jako zdroj jednotlivě vybraných klubových materiálů. Kanonické pokyny a jejich změny drží KIS.

### Hlas a soukromí

V dalším kroku trenér po otevření jednotky stiskne „Nadiktovat pokyn“. Uvidí přepis, opraví jména, datum, jednotky i čísla a vybere příjemce. Až potvrzením vznikne sdílený pokyn. Pro první verzi stačí text, celý zvukový archiv není pro konzultace potřebný. Případné nahrávání rozhovoru více lidí je samostatná volba se zřetelným začátkem a koncem, informováním účastníků a stanovenou dobou uchování. Do té doby počítáme jen s vědomým diktátem jednotlivce.

Pro pilot navrhujeme dospělé dobrovolníky. Před zpracováním skutečných dat klub určí účel, přístup, dobu uchování a výmaz audia, zpráv, přepisů a odvozených kopií, podmínky zpracovatele a použití dat poskytovatelem. U mládeže se samostatně rozhodne o viditelnosti pro zákonného zástupce. V pilotu vynechat zdravotní dokumentaci. Dotaz na bolest či bezpečnost návratu po úrazu nemá vyústit v osobní tréninkovou předpověď nebo změnu zátěže. Rozhraní má přiznat hranici a umožnit kontakt s člověkem, bez příslibu okamžité reakce.

### Jak ověřit, že budou data i užitek

1. Trenér a testerka připraví na syntetickém týdnu deset skutečně kladených typů otázek. Ke každé předem napíší očekávanou odpověď, přesný podklad a kdo ho pořizuje. Chybějící údaje označí. První průchod lze udělat ručně nad kartami v KIS.
2. První prototyp pokryje plán, poslední trénink, jeden typ testu, osobní pokyn a odpověď trenéra. Zahrne dva různé sportovce, rozpor pokynů, změnu plánu, odvolané svěření a výpadek AI. Akceptace vyžaduje správný zdroj u každého osobního údaje, nulové zpřístupnění cizí osoby a dohledatelné vyřízení dotazu i bez modelu.
3. Po rozhodnutí vlastníka lze s jedním trenérem a několika dospělými sportovci porovnat dva týdny s dosavadním postupem. Měřit počet otázek zodpověditelných z evidence, věcné opravy trenéra, minuty zápisu a odpovídání, čekání na člověka a to, zda sportovec po přečtení správně popíše svůj příští trénink. Málo podkladů vede k úpravě formuláře nebo zúžení otázek. Hlas má přednost, pokud nejvíc času zabírá pořizování pokynů.
4. Výsledek této etapy je koncepční revize zdrojového kódu. Implementace, test použití, pilot a nasazení SPORT-DIALOG-01 jsou NOT RUN. Další krok je vybrat s trenérem jeden vzorový týden, způsob svěření rozhovoru a první sadu otázek.

## Aktivace 5. 12. 2026

Vlastník potvrdil odeslání; přesná párovací zpráva v soukromém Telegram chatu ověřena. ID uloženo jen v soukromé konfiguraci. Rozsah: jediný existující trenérský účet; bez nových rolí a zkušebních doménových zápisů. Větev codex/training-bot-activation-20261205, worktree beze změny. Postup: chráněné enable a read-only probe, kontrola vlastních plánů a odmítnutí nepřiřazeného účtu, aktivace oddělené systemd služby. První skutečný trénink zadá vlastník; Ricky runtime a Windows autostart jsou otevřené navazující etapy.

Výsledek: aktivace a přesná jediná vazba PASS, běžící oddělený bot odpověděl na skutečný Start. [Výsledek](verification/training-bot-activation-20261205/RESULTS.md). Výsledky staršího vydání jsou [zde](verification/training-bot-release-20261204/RESULTS.md). Žádný skutečný trénink zatím nevytvořen; další krok zadá vlastník. Změny jsou dokumentační, aplikační kód beze změny.
