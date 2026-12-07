# Vazby účtů, rodičů a sportovců

Tento modul je bezpečnostní základ pro budoucí přihlášky na kroužky, kurzy a
zážitky. Přihlášený veřejný účet je objednatel; sportovec nebo dítě je samostatná
osoba z klubové evidence.

## Co je nyní možné

Přihlášený uživatel otevře `booking/moje_osoby.php` a odešle žádost s rolí,
jménem a datem narození osoby. Veřejná stránka nikdy nenabízí seznam sportovců
ani sama nehledá shodu. Jeden účet může mít nejvýše pět současně čekajících
žádostí a stejná opakovaná žádost se nevytvoří podruhé.

Administrátor otevře `eshop_identity_admin.php`, zkontroluje podklady a ručně
vybere odpovídajícího sportovce. Nadále může také založit vazbu přímo. Vztahy jsou:

- `self` – účet spravuje vlastní profil,
- `guardian` – účet rodiče nebo zástupce spravuje dítě.

Schválení, zamítnutí i zrušení vyžaduje nebo zaznamenává důvod. Každá změna se
uloží do samostatné auditní historie. Schválení žádosti a vytvoření vazby je jedna
transakce; při konfliktu se neuloží ani jedna část. Opakované odeslání stejné
žádosti, schválení nebo zrušení je idempotentní a nevytvoří duplicitní událost.

Budoucí e-shop smí nabídnout účastníka pouze tehdy, když je vazba schválená a
časově platná a veřejný účet je aktivní a má ověřený e-mail.

## Co se záměrně neděje

- Žádná vazba nevzniká automaticky podle shodného e-mailu nebo jména.
- Modul neslučuje podobné osoby.
- Modul nezapisuje do KIS.
- Samotné odeslání žádosti nezpřístupní dítě ani sportovce.

## Nasazení

Kód vyžaduje migrace `20260802230000_account_person_roles` a
`20260802233000_account_person_claim_requests`. Standardní deploy je provede
migrátorem před přepnutím nové verze. Před nasazením lze stav ověřit příkazem
`php bin/migrate.php --check`; samotná kontrola databázi nemění.

## KIS-ACCOUNT-PICKER-01

**7. 12. 2026 · NASAZENO / PŘEJÍMKA OTEVŘENÁ.** Vlastník je zadavatel KIS. Zadání schvaluje vývoj
a ověření vyhledávání ve formuláři Schválit vazbu. Větev
`codex/kis-public-account-picker-20261207` z `origin/main` (`009e122b`, před integrací převzato `d79244fd`),
worktree `C:/Users/Marek/.codex/worktrees/kis-public-account-picker/evidencePavel`.

- Vyhledávání používá čtecí dotaz ve stávající agendě registráře, omezené a stránkované výsledky,
  česká kolace pro řazení, průběžné hledání podle jména, příjmení, e-mailu nebo ID.
  Dlouhý seznam by dál zatěžoval přenos a vykreslení. Výběr je výslovný a používá
  interní ID i při duplicitě adresy. Pole pro osobu, vztah a důvod používají původní zápis.
- Akceptace zahrnuje všechny vyhledávací režimy, české řazení a diakritika, duplicity,
  prázdný dotaz, žádná shoda, desktop/mobil, kontrola oprávnění, ověření cílové vazby
  i auditu a měření na rozsáhlých syntetických datech.
- Změna vyžaduje MariaDB s českou kolací a existující agendu registráře.
  Po CI a chráněném vydání následuje přihlášená přejímka v KIS. Zápisovou přejímku provádět
  s určenými TEST daty. Lokální implementace, CI, merge, deploy i produkční
  přejímka při zahájení NOT RUN.

### Místní ověření a závislost vydání

- Implementace používá průběžný čtecí POST se stálým limitem 20 účtů na stránku po
  200 ms od zadání, s kontrolou role a CSRF. Abecední řazení používá
  `utf8mb4_czech_ci`, porovnání textu je nezávislé na velikosti písmen a
  diakritice. Zápis ve stávající akci `approve` bere zvolený identifikátor.
- MariaDB 10.4.32 PASS pro 15 scénářů vyhledávání, stav účtu a stránkování na
  50 012 syntetických účtech. Přihlášená produkční přejímka je samostatný krok.
- Pokus o deploy jiné změny z main [47823611639](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47823611639)
  zastavil `composer audit --locked` kvůli PKI Framework 1.6.3. Opravu na
  [1.6.4](https://github.com/Spomky-Labs/pki-framework/releases/tag/1.6.4) převzal
  současný main v [PR #597](https://github.com/KovoPraha/evidenceTreninku/pull/597).
  Audit po aktualizaci PASS a změna zámku závislostí je součástí #597. Nasazení
  výběru NOT RUN.
- PHPUnit (vazby účtů a osob, práva pracovišť, anonymní průchod a pravidla vystavení): 47 testů / 2 749 tvrzení PASS. Větev odeslána, [PR #598](https://github.com/KovoPraha/evidenceTreninku/pull/598) otevřený.
- Přihlášený Chrome/Playwright PASS při šířkách 1366 a 360 px. Ověřeno prázdné
  hledání, obě tlačítka stránkování po opravě, jméno, příjmení, e-mail celý
  i část, ID, diakritika, stav, žádná shoda a zrušení volby. Duplicitní e-mail
  zobrazil oba účty v českém pořadí a vyžádal výslovný výběr. Obě role přítomny,
  důvod povinný. Schválení syntetické vazby přes formulář PASS. Databáze
  potvrdila jedinou vazbu `guardian` pro zvolené ID, stav `approved`,
  událost `approve` se stejným aktérem a důvodem a nula vazeb pro druhé ID.
  Anonymní požadavek vrátil 302 a přihlášený bez CSRF 403.

### Sloučení a produkční stav

- [PR #598](https://github.com/KovoPraha/evidenceTreninku/pull/598) sloučen
  7. 12. 2026 jako `d27693b5`. Strom shodný s otestovaným `f93f3ac7`.
  CI 12/12 PASS, [PHPUnit a MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47828665766)
  2 624 testů / 61 823 tvrzení, MariaDB 10.3.39 i 11.4.14 PASS.
- Na MariaDB 11.4.14 se měřila odezva výběru nad 50 012 účty. Při 25 opakováních
  na dotaz vyšlo p95 databázové části 25,60 ms pro prázdný dotaz, 48,17 ms pro
  běžnou část e-mailu, 27,31 ms pro selektivní část e-mailu a 0,28 ms pro ID.
  Jde o syntetické CI měření bez odezvy sítě a prohlížeče.
- [Deploy 47831162657](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47831162657)
  SUCCESS na sloučeném SHA s `uat_schvaleno=false` a `importovat_krouzky=false`.
  Provozní stav sleduje [CURRENT](CURRENT_STATE.md).
- Produkční JavaScript vrácen přes HTTPS, shoda SHA-256
  `33c5f3221230a3a3294c7e6467d3981f0a5075c7c11c572ffe9d8ae1eeb0a6ca`.
  Anonymní GET agendy a POST vyhledávání vrátily 302 na `login.php`.
- Přihlášená kontrola v produkční administraci NOT RUN. K dispozici byla
  anonymní relace, pro funkční ověření je potřeba karta KIS s přihlášenou
  pozicí Registrář. Další krok je v produkci otevřít Schválit vazbu a projít
  prázdný dotaz, jméno nebo příjmení, e-mail, ID a zobrazení vybraného účtu.
  Úspěšný zápis a audit jsou ověřené na oddělených syntetických datech.
