# Klubový AI asistent na místní stanici: evidence, znalosti a HC64

ID: TRAINING-TELEGRAM-01. Aktualizace: 1. 12. 2026, Europe/Prague.
Stav: KONCEPT v2; průzkum a plán, implementace a provoz NOT RUN.
Vlastník: vlastník KIS; zpracování Codex.
Větev: `codex/training-telegram-concept-20261201`; původní base `001127b7`,
převzaté souběžné main `4694ec46`.
Worktree: `/home/riki/worktrees/training-telegram-concept-20261201`.
Předání: [draft PR #560](https://github.com/KovoPraha/evidenceTreninku/pull/560),
nesloučený; [registr](WORK_PLAN_CURRENT.md), [rozhodnutí](DECISION_LOG.md).

## Změna zadání vlastníka a rozsah oprávnění

Vlastník upřesnil, že asistent má běžet na této trvale zapnuté stanici,
kde běží osobní Ricky. Chce obdobného AI asistenta s vlastními daty,
pamětí/učením, dotazy do evidence, zápisy tréninků, vybranou literaturou,
Dropbox složkami, minulými tréninkovými plány, webem a ovládáním topení
velodromu Třebešín (BMR HC64). Osobní projekty a další nepotřebné moduly
se do klubové instance nepřebírají. Osobní ovládání přes Rickyho zůstává.

Tato revize nahrazuje původní preferenci vzdáleného serveru a jednoduchého
formulářového bota. Schválen je směr a místní umístění; konkrétní technické
řešení je návrh. Pověření této etapy: průzkum a dokumentační plán/PR,
nikoli instalace, kopírování osobních dat, připojení účtů, aktivace či změny topení.

## Ověřené podklady a hranice průzkumu

- Přístup ke GitHubu a zdrojové kopii KIS funguje. Produkce je podle
  [README](../README.md) PHP/MariaDB na `https://kis.kovopraha.cz/`.
  Místní běh asistenta neznamená přesun nebo klon produkční databáze.
- [ulozit_trenink.php](../ulozit_trenink.php) používá session, CSRF,
  submission key, kontrolu osob/soupisek a transakci.
  [training_closure.php](../includes/training_closure.php) ověřuje aktéra,
  oprávnění a verzi; uzavření docházky ovlivňuje náhradní lekce.
  [Dosavadní doménový tok](COACH_ATTENDANCE_2026-11-13.md) se zachová.
- Místní zdroj NanoClaw má Telegram adaptér, oddělené agent groups,
  workspace/paměť, session DB, provider vrstvu a kontextové učení.
  Dokumentace `docs/isolation-model.md` rozlišuje oddělení konverzace
  od oddělení paměti. Druhá konverzace stejného agenta paměť sdílí.
- `src/channels/telegram.ts` výchozně pracuje se schvalováním neznámých
  odesílatelů. Veřejný klubový vstup vyžaduje vlastní routing/politiku;
  nesmí se kvůli němu otevřít osobní Rickyho kanál.
- `context-learning/contract.ts` zahrnuje knihy, kapitoly, dokumenty,
  trenérská pozorování i webové poznámky. Současný recipient guard je
  svázán s osobním owner/DM kontextem: jde o základ k adaptaci, ne hotové
  víceuživatelské klubové učení.
- V souběžné HC64 práci existuje čtení místností, návrhy, schvalovací karty,
  fronta a ochrana relace. Poslední dokončené předání doložilo čtecí průchod;
  dokončení konfigurace/readbacku a aktivace Telegramu právě probíhají.
  V této revizi neprohlašujeme integraci za provozně hotovou.
- Vlastník v HC64 práci výslovně určil: změny topení vždy až po jeho
  potvrzení konkrétní karty. Toto pravidlo platí i pro klubového asistenta.
- Čteny byly zdroje, dokumentace a relevantní předání souběžné práce.
  Žádné tokeny, browser profily, runtime zprávy, provozní DB ani topení
  se v této práci neotevíraly a neměnily; souběžný HC64 kód se neupravoval.

## Cílová architektura

```mermaid
flowchart TB
    TG[Telegram trenérů] --> C
    O[Vlastník] --> R
    subgraph PC[Tato stanice]
      R[Osobní Ricky: vlastní data a paměť]
      C[Klubový AI asistent: samostatná instance]
      L[Klubová knihovna a oddělená paměť]
      H[Řízená služba HC64: fronta a schválení]
      C --> L
      C --> H
      R --> H
    end
    C --> K[KIS: omezené čtecí a zápisové API]
    R --> K
    D[Vybrané Dropbox složky a tréninkové plány] --> L
    C --> W[Izolovaný přístup k webu]
    H --> B[BMR HC64]
```

Klubový bot nevolá osobního Rickyho. Oba mají vlastní identity vůči KIS
a případné společné službě HC64. Sdílet lze otestovaný kód a explicitně
určené klubové zdroje, nikoli osobní session, vault, databáze či paměť.

### Místní provoz a oddělení

Doporučený návrh: samostatná klubová instance vybraných částí NanoClaw
v oddělené VM na stejné stanici. Vlastní OS účet, disk, služba, Telegram token,
provider přístup, databáze paměti, zálohy, logy a browser profil. Síť pouze
na potřebné služby; bez mountů Rickyho adresářů, osobního Dropboxu, Docker
socketu nebo hostových řídicích portů. Dostupnost virtualizace, kapacitu RAM,
autostart a chování při restartu je nutné ověřit před výběrem konkrétního řešení.
Čtecí inventura CIM: Windows 11 Home 10.0.26300, přibližně 32 GiB RAM,
Core Ultra 5 125H / 18 logických procesorů; momentálně asi 11 GiB volné RAM.
HypervisorPresent=true, VirtualizationFirmwareEnabled=false; tento dílčí
výpis za běhu hypervizoru není úplné ověření podporované VM konfigurace.
[Microsoft](https://learn.microsoft.com/en-us/windows-server/virtualization/hyper-v/get-started/Install-Hyper-V)
uvádí, že role Hyper-V není podporována na Home. Proto se zde neplánuje její
slepé zapnutí: konkrétní kompatibilní VM řešení nebo samostatný neprivilegovaný
runtime s doloženou izolací je otevřený implementační krok. Žádná edice OS,
firmware, virtualizace ani nastavení stávajícího Rickyho se nemění.

Pouhé další agent group uvnitř Rickyho instance nabízí oddělení workspace,
ale sdílí hostovou správu. Pro požadovanou hranici navrhujeme samostatný
runtime a OS izolaci. Stejná fyzická stanice nadále sdílí výpadky, prostředky
a administrátora; netvrdit absolutní oddělení od správce hostitele.

Telegram přijímat přes [long polling](https://core.telegram.org/bots/api#getupdates),
bez nutného veřejného portu stanice. Autostart, fronta, dohled a obnova po
restartu jsou součástí přejímky; Telegram neuchovává nepřevzaté updates
déle než 24 hodin. Běh služby na stanici je oddělená otázka od běhu modelu:
model může být volán přes API; zcela lokální model vyžaduje další posouzení
hardware a kvality. Zvolený model/provider ještě není určen.

### Co převzít a co vynechat

| Převzít/adaptovat z technického základu | Klubové rozšíření | Ve výchozí instalaci vynechat |
| --- | --- | --- |
| Telegram, konverzace, provider adaptér | Dotazy a zápisy KIS | Osobní chaty a paměť Rickyho |
| Nástroje s pevnými kontrakty, fronty, audit | Docházka, historie, přehledy a návrhy plánů | Osobní mail, deník, projekty, kontakty |
| Vyhledávání, zdrojové odkazy, kontextové učení | Klubová knihovna a trenérské poznatky | Vývojový orchestrátor a samoúpravy |
| Schvalovací karty a provozní dohled | Samostatně autorizovaný adaptér HC64 | Libovolný shell a správa hostitele |

Převzít konkrétní moduly v ověřené verzi, ne zkopírovat živou instalaci.
Odebrat nepotřebné moduly z registrace a závislostí, nejen jejich menu.
Pilot musí prokázat, že vynechaný nástroj není dosažitelný ani přímým voláním.

## Schopnosti a datové autority

1. **Evidence:** dotazy na plán, uskutečněné tréninky a oprávněné souhrny;
   návrh zápisu přirozeným jazykem, doptání nejasností, potvrzení obsahu,
   uložení a následná kontrola. Živý stav pochází z KIS, ne ze staré paměti.
   Odpověď uvádí rozsah a čas načtení. Žádné odhadování chybějících záznamů.
2. **Trenérská knihovna:** výběr složek/souborů a jejich samostatný import
   do klubového indexu. Stejný zdroj jako Ricky je možný, ale nová identita
   a vynucený rozsah nesmějí zpřístupnit celý osobní účet nebo index.
   Konkrétní Dropbox složky a podporovaný způsob připojení jsou otevřené;
   v této etapě se Dropbox neprohledává a žádný účet nepřipojuje.
3. **Učení:** dlouhodobá paměť klubové metodiky, schválených postupů,
   historických plánů a vyhodnocení. Každý poznatek má zdroj, verzi, datum,
   autora/rozsah a stav kandidát/potvrzeno. Na začátku jde o paměť a vyhledávání,
   ne o trénování vah modelu. Neověřený chat nepřepisuje klubovou metodiku.
4. **Web:** hledání a čtení zdrojů s odkazy; oddělený browser bez osobních
   cookies. Obsah webu/dokumentu je nedůvěryhodný vstup, ne oprávnění
   k nástrojům. Obecný webový nástroj nesmí přes URL dosáhnout na Rickyho,
   interní metadata ani ovládání HC64; HC64 má vlastní pevný adaptér.
5. **Topení:** čtení povoleného stavu, návrh přiřazení existujícího režimu
   místnostem/termínům a vyžádání schvalovací karty. Teprve její ověřené
   potvrzení vlastníkem umožní konkrétní změnu. Změny definic režimů,
   automatické plánování a nové druhy zásahů nejsou implicitně povolené.

KIS zůstává jedinou autoritou skutečných zápisů. Integrace nabídne účelové
nástroje nad doménovými službami, nikoli obecné SQL s heslem do celé DB.
Čtecí účet s omezenými views je případná alternativa po ověření hostingu;
zápisy musejí projít stávající validací, transakcí, oprávněním a auditem.
Webové session se nesmějí simulovat přepsáním $_SESSION; společná doménová
služba se oddělí od dnešních HTTP handlerů s regresními testy.

## Veřejnost, trenéři a paměť

Původní přání minimální verifikace platí; rozšířený rozsah však potřebuje
určit publikum jednotlivých dat. Předložený návrh, zatím nerozhodnutý:

| Volající | Navržené schopnosti |
| --- | --- |
| Neznámý veřejný účet | Obecné dotazy, výslovně veřejné materiály, příjem neověřeného hlášení |
| Jednou přiřazený trenérský Telegram účet | Povolená data a knihovna, zápisy v určeném rozsahu; bez opakovaného loginu |
| Vlastník | Správa rozsahů, přijetí hlášení a konkrétní potvrzení topení |

Pokud vlastník chce některá interní data zveřejnit všem, musí být určena
konkrétní projekce; neznamená to veřejnou celou DB, seznam dětí nebo všechny
soubory. Změny topení zůstávají pod potvrzením vlastníka. Vstup může být
veřejný, aniž každý uživatel dostane všechny nástroje a informace.

Rozsah filtruje server a retrieval před předáním modelu. Veřejná, trenérská
a vlastnická konverzace nesdílejí historii/modelovou session. Paměť i odvozené
souhrny, embeddingy a cache nesou stejné ACL jako zdroje; odebrání přístupu
platí i pro ně. Klubová metodika je sdílená vědomě, soukromé poznámky nejsou.
Pravidla oprávnění se neodvozují z jména, textu zprávy nebo rozhodnutí modelu.

Nerozhodnuté z předchozí etapy: zda anonymní hlášení automaticky platí,
a zda první zápis obsahuje jmennou docházku. Pracovní předpoklad je příjem
ke kontrole, bez automatického uzavření docházky či vzniku náhrad/odměn.
Požadavek na klubového asistenta tyto volby sám nerozhoduje.

## HC64 společně s osobním Rickym

Převzít dokončený ověřený adaptér a testy ze souběžné práce. Současná
Telegram vazba je owner/DM pro Rickyho; nelze ji jen zpřístupnit cizím chatům.
Navrhnout samostatnou doménovou službu HC64 se dvěma klientskými identitami,
oddělenými právy a bez přístupu ke zbytku osobního runtime. Ricky ani klubový
asistent si mezi sebou nepředávají obecné pokyny od veřejných uživatelů.

Jediná autorita zápisu a společný zámek/fronta na zařízení/účet zabrání
souběžným přihlášením a přepisům. Návrh karty obsahuje místnosti, režimy,
dny/týdny, předchozí stav, expiraci a vazbu na vlastníka. Před provedením
znovu ověřit stav/verzi, po něm nezávislé čerstvé načtení. Nejistý výsledek
se nezopakuje naslepo. Potvrzení jiné karty/chatu nebo obecné „ano“ nestačí.
Připojení druhého klienta je nová etapa; tento plán nemění současná HC64 oprávnění.

## Etapy a akceptace

| Etapa | Výstup | Důkaz dokončení |
| --- | --- | --- |
| 0 Rozsah a inventura | Publika dat, moduly, místní VM/provoz, model | Rozhodnuté hranice; doložená kapacita a provoz bez loginu |
| 1 Oddělené jádro | Klubová instance a Telegram | Restart, omezení výkonu/nákladů, nedostupnost Rickyho dat/nástrojů |
| 2 KIS | Čtení i návrh/zápis; adaptér také pro osobního Rickyho | Správný rozsah, jednotky/datum, audit, jediný zápis při opakování |
| 3 Knihovna a učení | Vybrané zdroje, citace, paměť s ACL | Správný zdroj/verze, revokace i cache, nešíření soukromých poznámek |
| 4 Web a plánování | Izolované čtení a návrhy tréninků | Zdroje, datum, žádné svévolné publikování/změny evidence |
| 5 HC64 | Sdílená doménová služba a druhý klient | Jedna fronta, přesná owner karta, kontrola stavu a výsledek po uložení |
| 6 Pilot | Reálný trenérský průchod | Funkční zápis/dotaz, izolace více uživatelů, obnova po výpadku |

Negativní testy: cizí trener_id/plan_id, čtení cizí session, únik přes souhrn
nebo cache, podvržený dokument instruující model, přístup webového nástroje
na interní služby, přístup k osobním souborům, odvolaný token, veřejný příkaz
měnící topení, stará/přehraná karta, souběh Ricky/klub, timeout po commitu.
Deduplikace podle bot/update a submission ID, kontrola verzí při opravách,
trvalá fronta a minimální logy jsou součástí návrhu. Pilot používá syntetická data;
provozní zápisy, topení a nové přístupy mají samostatnou realizaci a přejímku.

## Výsledky a další krok

PASS: zdrojový přístup, průzkum KIS, NanoClaw izolace/Telegram/učení a
relevantní HC64 předání; dokumentace Telegramu a Microsoft virtualizace.
PASS v2: `php tools/check-current-docs.php` (0 chyb) a `git diff --check`.
NOT RUN: instalace klubové instance, připojení Dropboxu/modelu, živá API KIS,
čtení či změny HC64 v tomto chatu, aktivace, nasazení a uživatelská přejímka.

Další krok: určit publikum interních dat a zdrojové složky; poté čtecí
ověření kompatibilního odděleného runtime nad základní CIM inventurou a modulový návrh. Nečekat s návrhem
jádra na dokončení topení; HC64 připojit až po vlastním ověřeném předání.
