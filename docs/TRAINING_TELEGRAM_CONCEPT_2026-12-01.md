# KIS: klubový Telegram asistent a osobní Ricky

ID: TRAINING-TELEGRAM-01. Revize v3, 1. 12. 2026, Europe/Prague.
Stav: ARCHITEKTURA A NOVÝ REPOZITÁŘ PŘIPRAVENY; integrace/provoz NOT RUN.
Vlastník KIS; větev `codex/training-telegram-concept-20261201`, původní base
`001127b7`, souběžné main převzato až po `d515810c`.
Worktree: `/home/riki/worktrees/training-telegram-concept-20261201`.
Předání KIS: [draft PR #560](https://github.com/KovoPraha/evidenceTreninku/pull/560),
nesloučený; [registr](WORK_PLAN_CURRENT.md), [rozhodnutí](DECISION_LOG.md).

## Zadání vlastníka a první priorita

Vlastník potvrdil nový soukromý repozitář
[KovoPraha/klubovy-asistent](https://github.com/KovoPraha/klubovy-asistent).
Běžné zadávání bude přes klubový Telegram bot. Ricky má být nadstavbou,
číst evidenci a čerpat z jejích dat vlastní kontext; možnost ovládání přes
Rickyho zůstává pozdější samostatně oprávněnou schopností.
První realizace má postupovat krok po kroku a dokončit zápis tréninku.
Knihovna, obecný web a HC64 jsou další etapy a neblokují první zápis.

Nový repozitář obsahuje kanonickou
[architekturu](https://github.com/KovoPraha/klubovy-asistent/blob/main/docs/ARCHITECTURE.md),
[volbu runtime](https://github.com/KovoPraha/klubovy-asistent/blob/main/docs/decisions/0001-runtime.md),
[MVP](https://github.com/KovoPraha/klubovy-asistent/blob/main/docs/MVP.md) a
[čtení/učení Rickyho](https://github.com/KovoPraha/klubovy-asistent/blob/main/docs/RICKY_INTEGRATION.md).
Tento dokument nově vlastní pouze integrační část KIS; neudržuje druhou
konkurenční roadmapu asistenta. Historie v1/v2 je v Gitu a rozhodovacím logu.

## Oprava popisu prostředí a doporučený runtime

Čtecí inventura potvrdila běžící **Ubuntu 26.04 LTS pod WSL2** a aktivní
systemd službu NanoClaw. Windows 11 Home je hostitelský systém, nikoli místo
běhu samotného Node hostu Rickyho. Dostupnost Hyper-V role není podmínkou
použití již funkčního Ubuntu; tím se opravuje zavádějící důraz v revizi v2.
[WSL2](https://learn.microsoft.com/en-us/windows/wsl/compare-versions) má
linuxové jádro ve spravovaném virtualizovaném prostředí.

Pro MVP je doporučen samostatný účelový Node/TypeScript bot v Ubuntu s vlastní
konfigurací, stavem a identitou. Samostatná odlehčená instance NanoClaw zůstává
alternativou pro pozdější širší agentní práci; sdílená osobní instance není
zvolena. Doporučení v3 zpřesňuje v2 podle priority jednoduchého prvního kroku.
Model je vyměnitelný nezávisle na NanoClaw, lze stejnou modelovou rodinu,
ale s vlastním přístupem/rozpočtem a bez Rickyho osobní modelové session.

Izolaci vlastního účtu, cest, Windows interop, sítě a řídicích socketů je
nutné doložit před veřejným pilotem. Pouhá jiná složka/chat/distribuce nestačí.
Žádný OS účet, služba, provider ani Telegram bot se touto etapou nevytvářel.

## Rozdělení odpovědnosti

- **klubovy-asistent:** Telegram, návrh/doptávání, konkrétní potvrzení,
  lokální drafty a outbox, modelový adaptér, autentizovaný KIS klient.
- **evidenceTreninku:** příjem hlášení, servisní identity a oprávnění,
  doménové převzetí, databáze, deduplikace, audit a čtecí/revizní rozhraní.
- **Osobní Ricky:** vlastní čtecí adaptér a paměť odvozená z oprávněných
  záznamů KIS. Přijatý text je údaj, nikdy pokyn k vykonání nástrojů.

Bot → KIS ← Ricky. Klubový bot nemá cestu do osobní paměti, pošty, profilů,
vaultu ani univerzálních nástrojů Rickyho. Nesdílejí token ani runtime DB.
Přístup Rickyho do KIS je záměrný a nesmí se ztratit při izolaci obou botů.

## První změny v KIS

Podrobný [kontrakt](https://github.com/KovoPraha/klubovy-asistent/blob/main/docs/KIS_CONTRACT.md)
a [JSON schéma](https://github.com/KovoPraha/klubovy-asistent/blob/main/contracts/training-submission.schema.json)
jsou návrhy, nikoli existující serverové endpointy.

1. Účelová autentizovaná služba pro potvrzené hlášení a dotaz na jeho stav.
   Vlastní klíč bot-submit; oddělený ricky-read. Servisní aktér a oprávnění
   vznikají serverově, ne z klientem dodaného jména/role.
2. submission_id + hash obsahu a transakční deduplikace; opakovaný přenos
   vrací původní výsledek, jiný obsah pod stejným ID konflikt.
3. Datum, délka s explicitní jednotkou, kategorie, náplň, poznámka,
   deklarovaná skupina/trenér; přesnou jednotku delka ověřit v dnešním UI/DB.
   Nejasné vazby doptat nebo podržet ke kontrole, neodhadovat.
4. Z dnešního [zápisu](../ulozit_trenink.php) oddělit doménovou službu
   s explicitním aktérem; neotevřít session/CSRF handler anonymně a
   nesimulovat oprávnění přepsáním $_SESSION.
5. Zachovat [verzovanou docházku](../includes/training_closure.php) a
   [její doménová pravidla](COACH_ATTENDANCE_2026-11-13.md). Veřejné hlášení
   samo neuzavírá docházku ani nevytváří náhrady/odměny.
6. Filtrované čtení skutečných tréninků pro Rickyho. Následně revizní feed
   s neprůhledným cursorem, opravami, tombstones a revokací projekcí;
   staré odvozené souhrny se zneplatňují, živé dotazy čtou KIS.

Výsledný stav pending_review / recorded / rejected je autorita serveru.
Telegram ohlásí „uloženo“ pouze pro skutečný recorded s referencí tréninku.

## Otevřené rozhodnutí a pozdější rozsah

Dosud není rozhodnuto, zda veřejná hlášení mají přímo platit, nebo čekat na
kontrolu, případně jednorázově propojit Telegram s trenérem. Pracovní návrh
je pending_review; není to změna původního přání minimální verifikace.
Jmenná docházka v MVP dosud nerozhodnuta. Pilot platných zápisů potřebuje
výslovně zvolenou politiku, ne pouze technický úspěch příjmu hlášení.

Později vybrané trenérské zdroje, klubová paměť, web a HC64. Topení nadále
vyžaduje konkrétní potvrzení vlastníka; budoucí oba klienti potřebují jednu
řízenou frontu a čerstvé ověření výsledku. Souběžné HC64 práce se nemění.

## Výsledky, předání a další krok

PASS: nový soukromý repo založen a bootstrap pushnut do main; základní
WSL/Ubuntu/service inventura; nové schéma/příklad/JSON/lokální odkazy ověřeny.
PASS v3: php tools/check-current-docs.php (0 chyb, 6233 lokálních odkazů)
a git diff --check. Rozdíl vůči main pouze přidává vlastní dokumentaci.
NOT RUN: živé KIS API, instalace/start klubového bota, nové přístupy, produkční
zápisy, změny Rickyho, aktivace či změny HC64 a přejímka.

Další krok: vyjasnit politiku přijetí a implementovat syntetický KIS příjem
spolu s jedním Telegram tokem podle MVP. Čtení Rickyho naváže na stejnou
evidenci; knihovna a topení zůstávají následujícími etapami.
