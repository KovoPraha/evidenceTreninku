# KIS: klubový Telegram asistent a osobní Ricky

ID: TRAINING-TELEGRAM-01. Revize v4, 1. 12. 2026, Europe/Prague.
Stav: IMPLEMENTACE MVP, syntetické ověřování; provoz NOT RUN.
Vlastník KIS; větev `codex/telegram-training-api-20261201`,
worktree `/home/riki/worktrees/kis-telegram-training-api-20261201`.
Navazuje na koncepční [PR #560](https://github.com/KovoPraha/evidenceTreninku/pull/560).
[Registr](WORK_PLAN_CURRENT.md), [rozhodnutí](DECISION_LOG.md).
Kanonický bot: soukromý [klubovy-asistent](https://github.com/KovoPraha/klubovy-asistent),
větev `codex/training-intake-mvp-20261201`.

## Rozhodnutí vlastníka a oprávnění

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
