# KIS-SYSTEM-ADMIN-01 — přidělování role Správce systému

12. 12. 2026 · NASAZENO / PŘIHLÁŠENÁ PRODUKČNÍ PŘEJÍMKA OTEVŘENÁ. Vlastník schválil hierarchii, vyhrazené operace, implementaci, testování, sloučení a produkční vydání po úspěšných kontrolách. Vlastník schválení: zadavatel KIS. Vlastník práce: vývoj KIS.
Větev `codex/kis-spravce-systemu-20261210`, základ `origin/main` `cfc1bd9d`,
izolované worktree `C:/Users/Marek/.codex/worktrees/kis-spravce-systemu-20261210/evidencePavel`.

Vlastník požaduje nejprve analýzu účtů, autorizace a dostupnosti administrace a návrh k odsouhlasení.
Akceptací tohoto kroku je doložený model rolí, vysvětlení omezení, popis datového a oprávňovacího dopadu a návrh testů.
Závislost vydání: úspěšné kontroly a potvrzený existující aktivní správce. Produkční změny skutečných účtů jsou samostatný krok.
Předchozí související práce: [ROLE01](ACCESS_OVERVIEW_2026-11-07.md).

## Postup pro testery

Přihlášená přejímka je otevřená. Na produkčním KIS zatím proveďte pouze kontroly
bez ukládání v účtech, které máte pro testování k dispozici. Běh
`48986912866` byl nasazen s `uat_schvaleno=false`. Pro scénáře se zápisem
použijte izolovaná testovací data a samostatné pracovní účty. [Produkční KIS](https://kis.kovopraha.cz/)
· [Poslední ověřený deploy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48986912866)
· [Místní testování](localhost-testovani.md)

### Kontroly bez ukládání v produkci

| ID | Přihlášení a kroky | Očekávaný výsledek |
| --- | --- | --- |
| SYS-01 | Jako Správce systému přepněte na pracovní pozici **Správce systému**. Otevřete **Pracovní účty → Přidat účet**, potom použijte **Upravit** u existujícího účtu. | V obou formulářích nabízí pole **Role** volby **Trenér**, **Správce**, **Administrátor** a **Správce systému**. U existujícího účtu je předvolená jeho aktuální role. |
| SYS-02 | V pozici **Správce systému** otevřete **Lidé a přístupy**, vyberte pracovní účet a použijte **Změnit roli pracovního účtu**. V nabídce pozice otevřete také **Legacy oprávnění**. | Odkaz otevře stejný formulář **Upravit pracovní účet** se správným účtem. Stránka **Nastavení oprávnění** zobrazí tabulku prahů. |
| SYS-03 | Přihlaste se jako běžný Administrátor a zvolte jednu z jeho přidělených pracovních pozic. Zkuste otevřít **Pracovní účty** a **Nastavení oprávnění** přímými odkazy. | Správa systémových přístupů zůstane nepřístupná. [Pracovní účty](https://kis.kovopraha.cz/sprava_treneru.php) · [Nastavení oprávnění](https://kis.kovopraha.cz/nastaveni_opravneni.php) |
| SYS-04 | Přihlaste se jako uživatel s delegovanou pracovní pozicí **Správce systému**, který nemá nejvyšší roli. Přepněte na tuto pozici a otevřete **Pracovní účty** a **Lidé a přístupy**. | Pracovní účty jsou dostupné v rámci delegace. Pole **Role** v dostupném formuláři je pouze pro čtení, tlačítko **Změnit roli pracovního účtu** chybí a **Nastavení oprávnění** je nepřístupné. |

### Zápisové kontroly v izolovaném prostředí

| ID | Kroky | Očekávaný výsledek |
| --- | --- | --- |
| SYS-05 | Jako Správce systému založte nový testovací účet. Vyplňte jméno, e-mail a heslo, zvolte **Správce systému**, uveďte **Důvod změny**, zaškrtněte potvrzení a uložte. V samostatném profilu prohlížeče se přihlaste novým účtem. | Účet se zobrazí s rolí **Správce systému** a v přepínači má dostupné všechny pracovní pozice. |
| SYS-06 | U aktivního testovacího účtu nejprve založte přihlášenou relaci v jiném profilu prohlížeče. Z účtu Správce systému jej povyšte, v původní relaci obnovte stránku a přihlaste se znovu. Potom snižte roli zpět a výslovně zvolte pozice, které se mají ponechat. Zopakujte obnovení stránky. | Při každé změně role si původní relace vyžádá nové přihlášení. Po povýšení jsou dostupné všechny pozice. Po odebrání odpovídají práva cílové roli a vybraným delegacím. V auditu lze dohledat aktéra, cíl, čas, důvod a stav před a po změně. |
| SYS-07 | Použijte oddělenou testovací databázi s jedním aktivním držitelem nejvyšší role. Z jeho účtu zkuste snížit vlastní roli přes **Pracovní účty**. | KIS odmítne odebrání přístupu poslednímu aktivnímu Správci systému. Po obnovení stránky má stejnou roli a stále otevře **Nastavení oprávnění**. |

Ke každému scénáři zapište ID, prostředí, testovanou verzi nebo běh nasazení,
roli a aktivní pracovní pozici, čas a výsledek **PASS**, **FAIL** nebo **NOT RUN**.
U chyby přidejte kroky a očekávaný a skutečný výsledek. Snímky ořízněte na ovládací
prvky a hlášky, osobní údaje a přihlašovací údaje do hlášení nevkládejte.

## Stav před změnou a příčina

Analýza kódu na `cfc1bd9d`. Stejný commit uvádí úspěšný
[produkční deploy z 8. 12.](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48112040214).
Aktuální přiřazení v produkční databázi ani přihlášená produkční stránka se v této etapě neověřovaly.

| Vrstva | Co rozhoduje dnes |
| --- | --- |
| Kompatibilní role | `treneri.role` má hodnoty `trener`, `hlavni`, `admin`. Stejné tři prahy má `opravneni.min_role`. [Referenční schéma](../database/local-demo-schema.sql), [definice prahů](../includes/auto_migrace.php). |
| Pracovní pozice | `staff_positions` definuje agendy, `staff_user_positions` přiřazuje dostupné pozice a výchozí pozici. Pozice `system_admin` se zobrazuje jako „Správce systému“. Existuje přidělení této jedné pozice bez globálního oprávnění. [Registr, navigace a serverová kontrola tras](../includes/staff_workspaces.php). |
| Nejvyšší oprávnění | Záznam `staff_superadmins` dovolí aktivnímu pracovnímu účtu přepínat do všech pracovních pozic. Superadmin pracuje v jednom kontextu, s pravidly konkrétní agendy. Už dnes lze oprávnění přidělit existujícímu účtu přes **Správce systému → Lidé a přístupy → Udělit superadmina**. Historická migrace ho při svém běhu přiřadila tehdy aktivním `admin`; současný výběr `admin` nic takového neprovádí. [Editor](../sprava_pracovnich_pozic.php), [historická migrace](../migrations/20260821150000_staff_workspaces.php). |
| Formulář pracovních účtů | Výběr, serverový allowlist, SQL i označení role pracují jen s kompatibilní trojicí. Nový účet při dostupných tabulkách vždy dostane pouze pozici `coach`, i při volbě `admin`. Změna kompatibilní role současné pozice ani grant superadmina neupraví. [Pracovní účty](../sprava_treneru.php). |
| Přihlášení a průběh relace | Login načte aktivní účet, ověří heslo, vytvoří relaci s `session_version` a načte kompatibilní roli, prahy, pozice a grant. Při dalším požadavku `db.php` ověří identitu/verzi a obnoví autorizaci z DB před centrální kontrolou trasy. Přihlašovací cesty zahrnují též booking a kompatibilní SSO. [Login](../login.php), [booking](../booking/prihlaseni.php), [SSO](../auth/sso_bridge.php), [bootstrap](../db.php), [relace](../includes/auth_session.php). |
| Kontrola funkcí a menu | `roleAtLeast()` porovnává jen tři úrovně, při existenci pracovního kontextu podle efektivní legacy role aktivní pozice. Správce systému v pozici trenéra proto funguje jako trenér. `canAccess()` ověřuje registrovaný legacy práh, trasy kontroluje registr vlastníků a delegací, služby mají další doménové a datové podmínky. Menu a přepínač pozic odrážejí aktivní kontext. [Legacy kontrola](../includes/funkce.php), [navigace](../hlavicka.php), [pracovní rozcestník](../pracovni_pozice.php). |
| Nastavení oprávnění | `nastaveni_opravneni.php` upravuje starší prahy, nikoli přiřazení pracovních pozic, a v POST přijímá tři hodnoty. Dnes kombinuje předběžnou kontrolu `roleAtLeast('admin')` s následným centrálním požadavkem na aktivní `system_admin`. Uložení ani reset prahů nemají vlastní transakční audit. [Nastavení oprávnění](../nastaveni_opravneni.php). |

Změny pracovních účtů zaznamenává `staff_account_events` (aktér, cíl, čas, důvod a stav před/po),
změny pozic a superadmina `staff_position_assignment_events`. V pracovních účtech
se běžný účet a audit při vytvoření/úpravě zapisují odděleně. Odebrání superadmina počítá všechny
granty včetně neaktivních a počítá je před transakcí. Deaktivace účet zamyká, ale
počet zbývajících aktivních superadminů nekontroluje. Změna kompatibilní role nebo hesla
zvyšuje verzi relace, změna grantu ji dnes nezvyšuje. [Životní cyklus](../includes/staff_account_lifecycle.php),
[editor přístupů](../sprava_pracovnich_pozic.php), [audit účtů](../migrations/20260822180000_staff_account_events.php).

## Schválená hierarchie

| Výběr v pracovním účtu | Uložení a navržené výchozí přístupy pro nová přiřazení |
| --- | --- |
| Trenér | `trener`, pozice Trenér. |
| Správce | `hlavni`, navíc Vedoucí sportu, Registrář členů a KIS a Koordinátor programů a sportovišť. |
| Administrátor | `admin`, navíc Správce katalogu e-shopu a Zákaznická péče a objednávky. Finance, bar, TV a další odborné agendy se delegují jednotlivě. Samotné `admin` nedává správu systémových oprávnění. |
| Správce systému | Kompatibilní `admin` a explicitní grant v `staff_superadmins`. Zpřístupní všechny pracovní pozice a vyhrazenou správu účtů, rolí, přístupů a systémových oprávnění. Nadále platí doménová potvrzení a zvláštní osobní povolení, například pro vlastní spotřebu baru. |

Čtyři volby vyjadřují úroveň pracovního účtu. Skutečné oprávnění ke konkrétní agendě dál určuje
pracovní pozice a její pravidla. U existujících účtů se před volbou ukáže uložená úroveň i skutečné
pozice. Stávající členství se při vydání nepřepočítá. Při výslovné změně úrovně formulář předloží
změny pracovních pozic k potvrzení a označí, které další pozice správce chce ponechat. Databáze
dnes nerozlišuje původ pozice z balíčku od ruční delegace. Při odebrání nejvyšší úrovně se proto
potvrdí cílová nižší úroveň i ponechané delegace. Při obyčejné úpravě údajů se pozice nepřepisují.

### Hranice kompatibility ke schválení

Běžný `admin` bez výslovné delegace nejvyšší správu nedostane. Účet s explicitní pracovní pozicí
`system_admin` bez grantu si zachová delegovanou provozní správu, například diagnostiku,
systémový audit a běžnou obsluhu neprivilegovaných účtů. Vyhrazené budou změny úrovní
a přístupů, změny globálních prahů a správa privilegovaných účtů, včetně změn jejich
přihlašovacích údajů. Jestliže delegovaný účet některou z těchto operací dnes dělá,
přesune se k nejvyšší roli. Před vydáním ověřit počty a typy těchto delegací pouze čtením.
Pokud se mají zachovat i uvedené citlivé zápisy pro konkrétní delegované uživatele,
vlastník musí rozhodnout o jejich výslovné delegaci a její hranici nebo o cíleném přidělení
nejvyšší role. Stávající explicitní granty zůstávají platné.

## Návrh implementace po schválení

1. **Jeden zdroj nejvyššího oprávnění.** Vytvořit společnou serverovou službu pro uložení
   účtu, auditované povýšení/odebrání a ovlivňující životní cyklus. Znovu použít
   `staff_superadmins`, `staff_user_positions` a obě auditní tabulky. Čtvrtá hodnota formuláře
   se přeloží na existující grant. Schéma enumů ani historickou migraci měnit netřeba.
   Pro zámek lze použít existující stabilní řádek `staff_positions.code='system_admin'`;
   DDL, plošná konverze a automatické přidávání grantů se v této variantě neplánují.
2. **Stejná pravidla pro každý vstup.** `sprava_treneru.php` při vytvoření i editaci
   zobrazí 4 úrovně oprávněnému aktérovi. `sprava_pracovnich_pozic.php` použije tutéž službu
   a konzistentní označení. Vyhrazené operace vyžadují aktivní identitu, správný kontext
   a aktuální explicitní grant. Ověřit i přidělení/odebrání pozic, aktivaci a deaktivaci
   privilegovaných účtů a změny hesla, e-mailu a jiných prostředků převzetí účtu.
   Validace proběhne i při přímém GET/POST podle operace. Citlivé zápisy vyžadují CSRF,
   důvod a výslovné potvrzení. Projít produktivní službu ručního přístupu a oddělené
   provisioning/úklidové nástroje, aby přímý zásah do grantu nebo stavu neobcházel
   ochranu posledního aktivního správce.
3. **Atomický zápis a revokace.** Operace měnící grant nebo způsobující ztrátu aktivního
   správce musejí získat tentýž zámek ve stejném pořadí, potom znovu načíst aktéra,
   cíl a počet ostatních použitelných aktivních držitelů. Odebrání nebo deaktivaci
   posledního odmítnout, souběžné změny serializovat. U neaktivního účtu musí být stav zřetelný
   a nepočítá se jako náhrada. Změny účtu, přiřazení, verze relace a audit uložit v jedné transakci.
   Audit obsahuje aktéra, cíl, čas, důvod a skutečnou změnu před/po. Změna oprávnění vynutí nové
   přihlášení dotčené pracovní identity. Opakování shodné operace nesmí založit další účet,
   přepsat údaje o původním udělení grantu ani vykázat další skutečné povýšení. Stav s nulou
   aktivních držitelů řešit jednotlivým ověřeným provozním postupem po souhlasu vlastníka.
4. **Pracovní kontext, menu a prahy.** `includes/staff_workspaces.php`, přehled přístupů,
   `hlavicka.php` a pracovní rozcestník použijí společnou informaci o nejvyšší roli.
   `nastaveni_opravneni.php` načte aktuální autorizaci před kontrolou a auditovaně uloží změny
   prahů nebo reset v jedné transakci. Povolené pozice a funkce vyhrazené pro nejvyšší roli
   určuje server. `roleAtLeast()` ponechá kompatibilní význam v nižších třech úrovních.
   `includes/auth_session.php` a přihlašovací cesty prověřit zejména pro obnovení grantu,
   kontrolu aktivního účtu a revokaci. U `admin` se nedovolí plošné dědění všech
   pracovních pozic jako náhrada za databázový grant.
5. **Vydání.** Před nasazením porovnat počty grantů a přiřazení bez osobních údajů, ověřit
   nejméně jednoho použitelného existujícího správce a zkontrolovat delegované pozice.
   Existující granty ani přiřazení nasazením nepřepisovat. Produkční nasazení a případná
   první cílená změna skutečného účtu jsou samostatné provozní kroky.

## Implementace a ověření

- Oba editory pracovních účtů sdílejí jednu cestu změny úrovně v Pracovních účtech.
  Lidé a přístupy spravují konkrétní pozice a nabízejí přímý odkaz na změnu úrovně vybraného účtu.
- Vyhrazené změny znovu ověřují aktéra v databázi, kontrolují aktivní účet, verzi relace, kontext a explicitní grant.
  Globální prahy a osobní oprávnění vlastní spotřeby baru mají samostatný serverový guard.
- Nejvyšší úroveň používá stávající schéma. Před nasazením a po aktivaci proběhne souhrnná kontrola aktivních grantů a delegací pouze pro čtení.
- Místní MariaDB 10.4.32 PASS. Dvě paralelní odebrání společného oprávnění se serializovala.
  Jedno proběhlo, druhé bylo odmítnuto, zůstal jeden aktivní správce a jeden audit odebrání.
- Místní preflight pro produkční postup PASS na syntetické DB. Ověřil existující aktivní grant s přihlašovacími údaji a jednu samostatnou delegaci.


| Ověření | Stav / podmínka |
| --- | --- |
| Statická kontrola modelu, přihlašování, správy účtů, oprávnění a navigace | PASS na `cfc1bd9d`. [CI základní verze](https://github.com/KovoPraha/evidenceTreninku/pull/607), 27 úspěšných kontrol. |
| Syntetické volání existujících `roleAtLeast` a pracovních pozic bez DB, PHP CLI 8.2.12 | PASS 3 případy: `admin` v trenérském kontextu, explicitní systémová pozice bez grantu, superadmin v trenérském kontextu a možnost přepnutí do finance. Žádný případ nepoužívá čtvrtý kompatibilní práh. |
| Vytvoření správce, povýšení existujícího a nové přihlášení | PASS. Chrome a izolovaná MariaDB, běžné formuláře, KIS i rezervace. Přepnutí a reprezentativní trasa HTTP 200 ve všech 11 pracovních pozicích. |
| Role, pozice, prahy a audit | PASS. V Chrome editor Pracovních účtů i vstup přes Lidé a přístupy, povýšení a odebrání, auditované uložení a reset prahů, zamítnutí administrátora a delegovaného účtu. PHP integrace pokryla revokaci relace, znovuověření aktéra a rollback při chybě auditu. |
| Poslední aktivní správce | MariaDB 10.4.32 PASS pro souběh, integrační testy pokrývají také neaktivního držitele a odhlášení. |
| Regrese nižších rolí a delegací | PASS na syntetické MariaDB pro přihlášeného trenéra, správce a administrátora a provozní stránku delegované systémové pozice. Produkční externí SSO a lidská přejímka NOT RUN. |
| Integrované kontroly, sloučení a schéma | [PR #612](https://github.com/KovoPraha/evidenceTreninku/pull/612) 13/13 PASS na `6dcdc2f4`; [Linux CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48557845380): 2 648 testů, 62 276 assertions, další 3 testy režimů úložiště, MariaDB 10.3 a 11.4. Merge `13fd4776`. Žádná nová migrace. |

## Produkční vydání

První [běh 48560756437](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48560756437)
10. 12. na `13fd4776` prošel zálohou, kontrolou migrací a variabilních symbolů.
Přístupová inventura skončila před aktivací s chybou. Nová diagnostika byla spuštěna
bez předání produkčního hostitele do konfigurace. Aktivace a následný test se přeskočily.
Oprava z 12. 12. zavádí ověřený způsob předání `APP_HOST` pro obě inventury a uvádí fázi
selhání bez citlivých údajů. Předaktivní kontrola a režim pouze pro čtení zůstávají.
Syntetická MariaDB prokázala úspěšný běh s explicitním hostitelem a odmítnutí bez něj.

Kontrolu [PR #613](https://github.com/KovoPraha/evidenceTreninku/pull/613) následně zastavil
[nový audit závislostí](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48966462618/job/150607243567).
V rozsahu nutném k vydání byly v `composer.lock` aktualizovány
`guzzlehttp/guzzle` 7.17.5, `guzzlehttp/psr7` 2.13.7, `smalot/pdfparser` 2.15.0
a vyžádaný `guzzlehttp/promises` 2.6.2.

### Ověřené nasazení 12. 12. 2026

[PR #613](https://github.com/KovoPraha/evidenceTreninku/pull/613) prošel 11/11 kontrolami a byl
sloučen na `180ea0531d9ad8475c71abf3b974bb3bf8837a22`. Po změně závislostí místní
`composer audit --locked` prošel bez bezpečnostních hlášení a cílený PHP běh prošel
70 testy a 719 assertions. [Linux CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48966814313)
ověřilo i MariaDB 10.3 a 11.4.

[Chráněný produkční běh 48968470828](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48968470828)
na uvedeném SHA skončil SUCCESS ve 12:28:59 SEČ. Prošly záloha, migrace bez čekajících položek
a ověření variabilních symbolů. Kód byl aktivován ve 12:28:42 SEČ.
Obě čtecí inventury vrátily shodně 5 aktivních grantů z celkem 5, všechny s údaji
pro místní přihlášení, a 1 aktivní samostatnou systémovou delegaci. Vydání nezahrnovalo
změny rolí skutečných účtů ani novou migraci schématu.

Produkční `index.php` a následně `login.php` odpověděly HTTP 200.
Anonymní `sprava_treneru.php`, `sprava_pracovnich_pozic.php` a `nastaveni_opravneni.php`
vrátily HTTP 302 na přihlášení. Přihlášená přejímka na produkci zůstává otevřená.

Navazující [produkční běh 48986912866](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48986912866)
na `ef0c8e90` 12. 12. rovněž prošel aktivací, oběma inventurami a HTTP 200.
Obě inventury znovu evidovaly 5 aktivních správců a 1 samostatnou systémovou delegaci.

Místní cílená sada PHP původní implementace PASS, 225 testů a 10 005 assertions. Kompletní lokální Windows běh má tři platformní pády testů tréninkového bota kvůli POSIX režimu souboru, symlinkům a `/dev/null`. Linux CI je zelené. Kontroly dokumentace, stylu a diffu prošly.
