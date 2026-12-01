# Ricky a veřejný Telegram pro zápisy tréninků

ID: TRAINING-TELEGRAM-01. Datum: 1. 12. 2026, Europe/Prague.
Stav: KONCEPT; průzkum a návrh, implementace ani provoz nejsou hotové.
Vlastník: vlastník KIS; zpracování Codex.
Větev: `codex/training-telegram-concept-20261201`, base `001127b7`.
Izolované worktree: `/home/riki/worktrees/training-telegram-concept-20261201`.
[Registr](WORK_PLAN_CURRENT.md), [rozhodnutí](DECISION_LOG.md),
[výchozí docházka](COACH_ATTENDANCE_2026-11-13.md).

## Zadání a oprávnění

Vlastník žádá přístup ke GitHub projektu odsud a plán dvou nezávislých cest:
1. Osobní ovládání evidence přes Rickyho vlastníkem.
2. Veřejný vstup přes Telegram pro ostatní trenéry, prakticky bez ověřování,
   s nulovým přístupem k Rickymu, jeho datům, nástrojům a přihlašovacím údajům.

Pověření této etapy pokrývá průzkum a dokumentační koncept včetně PR podle
pravidel projektu. Nejde o realizaci, založení bota, změnu směrování zpráv,
produkční zápisy nebo nasazení. Není nutné předem pořizovat další stanici.

## Ověřený výchozí stav a meze

- Připojený GitHub úspěšně načetl zdroje KovoPraha/evidenceTreninku.
  Existuje místní checkout; nová práce používá vlastní worktree z origin/main.
  Přístup ke zdrojům není přístup do živé databáze nebo přihlášené administrace.
- Podle [README](../README.md) je produkce na `https://kis.kovopraha.cz/`;
  PHP 8.2+ a MariaDB, změna GitHub větve sama aplikaci nenasazuje.
- [ulozit_trenink.php](../ulozit_trenink.php) vyžaduje trenérskou session,
  CSRF a submission key; kontroluje osoby/soupisky a zapisuje v transakci.
  Obsahuje datum, délku, kategorii, náplň, poznámku, trenéry a účastníky.
  Nelze ho pouze prohlásit za anonymní JSON endpoint.
- [training_closure.php](../includes/training_closure.php) ověřuje aktéra,
  pracovní pozici a verzi. Uzavření docházky má návaznost na náhradní lekce.
  Nová integrace musí zachovat rozdíl mezi hlášením, draftem a uzavřením.
- V prohlédnutých includes/bin nebyla nalezena hotová integrace Telegram/Ricky.
  Nejde o úplný audit všech vzdálených větví ani důkaz stavu živé konfigurace.
- Místní zdroj NanoClaw obsahuje router, session DB a nástrojový runtime.
  Byly čteny pouze zdrojové instrukce a package.json, ne soukromé zprávy,
  tajemství, runtime DB nebo profily. Aktivní nasazení Rickyho se neověřovalo.
- Předchozí [koncept oddělené stanice](CSC_SPORTSOFT_S0_STATION.md) již
  požaduje oddělení od Rikiho. Tento plán jej nenahrazuje a nepřebírá jeho worker.

## Architektura dvou cest

```mermaid
flowchart LR
    O[Vlastník] --> R[Ricky]
    R --> A[Soukromé rozhraní evidence]
    A --> K[KIS: doménové služby a databáze]
    T[Trenéři v Telegramu] --> B[Samostatný bot evidence]
    B --> I[Omezený příjem hlášení]
    I --> Q[KIS: přijatá hlášení]
    Q --> V[Kontrola a přijetí podle zvolené politiky]
    V --> K
```

Mezi veřejným botem a Rickym není směrování ani sdílená paměť. Obě cesty
sdílejí pouze určenou evidenci v KIS a doménová pravidla zápisu.
Veřejný text je údaj k evidenci; nikdy není pokyn pro osobního agenta.

### A — osobní ovládání přes Rickyho

Navrhnout autentizované integrační rozhraní KIS a úzký nástrojový adaptér pro
Rickyho. Začít čtením plánu a existujících zápisů, poté návrhem a uložením
tréninku, následně opravami a docházkou podle skutečné potřeby vlastníka.
Identita služby a oprávnění se kontrolují serverově; ani vlastník nepotřebuje
předávat agentovi databázové heslo nebo ho nutit vyplňovat webové formuláře.

Použít vlastní odvolatelný integrační klíč. V auditu rozlišit vlastníka,
službu Ricky, použitý nástroj a výsledný záznam. Žádné libovolné SQL nebo
spouštění příkazů přes integrační endpoint. Mazání, hromadné změny a finance
nepatří do první verze tréninkového adaptéru. Serverové oprávnění nevychází
z textu zprávy nebo z klientem dodaného trener_id.

Rozhraní není dosud implementováno. Při realizaci nejprve oddělit doménovou
zápisovou službu od dnešního session/HTTP handleru, s regresním ověřením webu;
nevyrábět falešné přihlášení pomocí přepsání $_SESSION.

### B — samostatný veřejný bot evidence

Vlastní Telegram bot a token, vlastní proces/služba, vlastní úložiště
konverzačních draftů a vlastní omezený klíč do KIS. Bez přístupu k souborům,
API, síťovým portům, poště, paměti, frontám, MCP a tajemstvím Rickyho.
Bez shellu, prohlížeče, Docker socketu a univerzálního vykonávání nástrojů.
Oddělený bot není pouhý další chat v osobní instanci NanoClaw.

Pro MVP řízený průvodce: datum → skupina/termín → délka a kategorie → popis
→ shrnutí → potvrzení. Později volný text nebo hlas; případný model pouze
extrahuje návrh do schématu, nemá nástroje ani kontext Rickyho. Validaci,
rozsah oprávnění a zápis provádí deterministická služba. Potvrzení shrnutí
je kontrola obsahu, nikoli ověřování identity trenéra.

Veřejný uživatel může založit vlastní hlášení a získat jeho referenci.
Nemůže číst cizí záznamy, seznam sportovců, rodinné kontakty nebo měnit
hotovou docházku. Rozpracovaný návrh je svázán s chat/user ID a má expiraci;
callback nelze přehrát v jiném chatu. Změny již odeslaného hlášení jsou novou
verzí/návrhem opravy, nikoli přepsáním cizího záznamu.

## Bez ověřování: co přesně znamená platný zápis

Telegram účet je technický původ zprávy, ne ověřená totožnost klubového trenéra.
Zvolené nebo napsané jméno se ukládá jako deklarované; nesmí se tím automaticky
udělit trenérská role ani napodobit účet jiné osoby. Server rozlišuje
odesílatele, deklarovaného trenéra a skutečného schvalujícího aktéra.

Varianty předložené vlastníkovi, zatím bez odpovědi:

| Varianta | Chování | Důsledek |
| --- | --- | --- |
| Veřejné hlášení ke kontrole | Bez registrace, uložit do příjmové evidence; převzetí oprávněnou osobou | Doporučený výchozí koncept; nevyvolá samo uzavření docházky/náhrady |
| Okamžité přijetí bez ověřování | Automaticky zařadit jako neověřený zápis se servisním aktérem | Každý se znalostí bota může tvrdit libovolného trenéra; rozsah následků musí být výslovně určen |
| Jednorázové propojení | Jednou spárovat Telegram ID s trenérem, poté bez opakovaného loginu | Ověřený rozsah lze použít i pro jmennou docházku; jde o alternativu nad původní požadavek |

Do rozhodnutí pracuje návrh s první variantou a základním zápisem bez
jmenné docházky. Jde o pracovní předpoklad, nikoli schválenou změnu zadání.
Pokud má být vstup zcela veřejný i pro docházku, seznam dětí se mu nevydává;
lze přijmout pouze dodané údaje ke kontrole a párování v KIS. Z veřejného
hlášení nesmějí samovolně vznikat nároky, odměny nebo finanční operace.

Zpracování přijatých hlášení přes Rickyho se provádí jako čtení nedůvěryhodných
dat pevným nástrojem. Text hlášení nesmí spouštět instrukce ani další nástroje.
Hromadné automatické schvalování Rickym není součástí tohoto konceptu.

## Kde služba poběží

Preferovaný návrh: nezávislá služba na serveru, případně webhook na hostingu KIS,
pokud podporuje potřebnou izolaci a spolehlivé zpracování fronty. Konkrétní
host a jeho možnosti zatím nebyly ověřeny. Rickyho počítač ani pokladna pak
nemusejí být zapnuté. Neukládá se tam Rickyho konfigurace ani klíče.

Alternativa: oddělená stanice/VM s long pollingem getUpdates a pouze odchozím
HTTPS do Telegramu a omezeného KIS API. Je nutný vlastní účet, síťová omezení,
autostart, obnova po restartu a dostupnost. Stejný Windows účet/WSL nebo jen
jiná složka vedle Rickyho není doklad izolace. Při požadavku úplné provozní
nezávislosti preferovat i jiný host; sdílený host sdílí výpadky a správce.

[Telegram Bot API](https://core.telegram.org/bots/api#getting-updates)
podporuje polling nebo webhook, nikoli oba současně. Telegram drží nepřevzaté
updates nejvýše 24 hodin: dlouhodobě vypnutá pokladna není spolehlivá fronta.
[Webhook](https://core.telegram.org/bots/api#setwebhook) používá HTTPS a
secret_token. To ověřuje technický přenos, nikoli trenéra; trenér nevyplňuje
žádné další přihlašovací údaje. Služba používá vlastní klíč vůči KIS i při
veřejném uživatelském vstupu.

## Zápisový kontrakt a provoz

- Verze schématu, typ zdroje, deklarovaný trenér, datum Europe/Prague,
  skupina/termín, délka s explicitní jednotkou, kategorie, náplň a poznámka.
  Chybějící údaje doptat; datum, jednotky a jména neodhadovat.
- Bot přijímá v MVP pouze soukromé chaty a text/tlačítka. Limity velikosti,
  délky, frekvence na účet i celkem; kvóta fronty a možnost vstup vypnout.
- Před potvrzením zobrazit normalizovaný návrh. Po úspěchu odlišit
  „hlášení přijato ke kontrole“ od „trénink uložen“ a vrátit referenci.
- Deduplikace podle bot instance/update_id i stabilního submission_id
  potvrzeného návrhu. Potvrzení offsetu/HTTP až po trvalém přijetí do fronty;
  po timeoutu ověřit výsledek, neopakovat neřízeně doménové vedlejší účinky.
- Transakční přijetí/převzetí, kontrola verze při opravě, audit výsledku
  i odmítnutí. Rozlišit pending/accepted/rejected a vazbu na výsledný trénink.
- Trvalá fronta, opakování s odstupem, přehled nedoručených zápisů a obnova
  po restartu. Logy bez textů, tokenů a seznamů osob. Retenci obsahu a záloh
  určit před pilotem; odvolání veřejného klíče nesmí zrušit osobní přístup.

## Pořadí realizace a přejímka

| Etapa | Výstup | Podmínka dokončení |
| --- | --- | --- |
| 0 Přístup a koncept | Zdrojový přístup, tento plán a otevřené volby | Čtecí průzkum doložen, koncept oddělen od provozu |
| 1 KIS integrační rozhraní | Servisní identity, doménová služba, příjmové hlášení, audit a deduplikace | Webová pravidla beze změny; opakovaný přenos vytvoří jediný záznam |
| 2 Osobní Ricky | Čtení, návrh a uložení přes vlastní klíč | Vlastník provede syntetický průchod, cizí identita je odmítnuta |
| 3 Veřejný Telegram | Oddělený bot a průvodce podle vybrané politiky | Bez registrace přijme hlášení, potvrdí referenci, nečte cizí data |
| 4 Provoz a pilot | Konkrétní host, monitoring, restart a malý trenérský pilot | Doložená izolace, výpadek/retry, použitelnost a správné výsledky v KIS |

Povinné negativní scénáře při implementaci: žádost o Rickyho poštu/soubory,
podvržené trener_id/plan_id, čtení cizího hlášení, neplatný webhook secret,
kradený/revokovaný veřejný klíč, opakovaný callback/update, stará verze opravy,
text požadující spouštění příkazů a nepovolený výdej soupisek. Testovat také
výpadek KIS po commitu před odpovědí a restart workeru s plnou frontou.
Izolaci doložit efektivními právy/mounty/sítí, nikoli jen odpovědí AI „nesmím“.

## Výsledky a další krok

PASS: přístup k repozitáři, vlastní worktree, zdrojový průzkum zápisu/docházky
a ověření transportních možností v oficiální dokumentaci Telegramu.
PASS: `php tools/check-current-docs.php` (0 chyb) a `git diff --check`.
NOT RUN: implementace, změny Rickyho, vytvoření bota/tokenů, runtime inventura,
produkční čtení soukromých dat, produkční zápis, merge, deploy, aktivace a UAT.

Další krok: vlastník určí přijetí hlášení (kontrola / okamžité neověřené
přijetí / jednorázové propojení) a zda MVP zahrnuje jmennou docházku. Poté
upřesnit kontrakt a vybrat umístění služby podle skutečných možností hostingu.
Předání: větev pushnuta, otevřen [draft PR #560](https://github.com/KovoPraha/evidenceTreninku/pull/560).
Souběžné změny main převzaty rebase na `4694ec46`; jejich obsah zachován.
PR není sloučen; koncept není součástí společného main. CI viz aktuální PR.
