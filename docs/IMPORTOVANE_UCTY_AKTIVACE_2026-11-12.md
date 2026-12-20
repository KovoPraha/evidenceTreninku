# KIS: aktivace importovaných účtů rodičů

## KIS-ACT-AUDIT

Vlastník Marek, 4. 12. 2026. Schválena diagnostika dalších případů. Větev `codex/identity-diagnosis-20261204`, samostatný worktree `kis-identity-diagnosis-20261204`. Čtecí přehled importovaných účtů a chráněný stav trenérských obnov, následně kontrola pravidel v nasazené aplikaci. Akceptace zahrnuje počet unikátních účtů, vysvětlení rozdílů mezi cestami a odlišení očekávaných blokací od závad. Provozní data zůstanou v KIS, do Gitu patří pouze souhrny.

### Výsledek produkčního čtení 4. 12. 2026

Registrářský přehled bez filtru měl 10 stran, 1 878 řádků kontaktů a vazeb a 1 083 různých veřejných účtů. Počítáno jednou podle ID účtu. Každý účet je zařazen podle první překážky, kterou aplikace zobrazila.

| Další krok podle produkčního přehledu | Účty |
| --- | ---: |
| Kontrola importovaných vazeb | 1 061 |
| Nejednoznačná adresa | 13 |
| Existující přístup s možností obnovy | 7 |
| Lze nabídnout aktivaci | 1 |
| Nevhodná kontaktní adresa nebo už propojený účet | 1 |

Všech 13 účtů s kolizí bylo neaktivních s ověřeným e-mailem. Ve výběru všech 1 146 veřejných účtů se každá z těchto adres vyskytovala právě jednou. V pracovním seznamu měla každá jednu aktivní shodu. U jednoho případu měla stejnou adresu také čtveřice deaktivovaných pracovních účtů. U dvou veřejných účtů byla zobrazena schválená vazba na sebe, u jedenácti pouze čekající vazby. Shoda adres nedokládá totožnost držitelů.

[Chráněný produkční stav trenérských obnov](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47426451608) použil databázovou transakci pouze pro čtení. Z 31 aktivních pracovních účtů bylo 30 způsobilých pro obnovu, z toho 12 už má veřejnou vazbu. Agregovaný výstup konkrétní důvod u jediného blokovaného účtu neuvádí. Tyto počty měří jiné pravidlo než 13 blokovaných pozvánek.

### Příčina a navržená oprava

V nasazené verzi `2657c855` kontroluje `importedAccountInviteEligibility` shodu veřejné adresy se všemi pracovními účty ještě před stavem importovaných vazeb. Veřejná obnova používá vlastní pravidla pro aktivitu a důvěryhodnost importu. Úspěšné pracovní přihlášení může prostřednictvím `unifiedAccountEnsureTrainerCustomer` automaticky připojit dosud nepropojený veřejný účet podle stejné adresy. V tomto místě chybí potvrzení totožnosti pro kolidující importované účty. Kontrola skutečného přihlášení by mohla změnit data, proto se ověřovala pravidla v kódu a na syntetických datech. Diagnostika nedoložila žádné chybné skutečné propojení. Šest lokálních integračních sad na syntetických datech prošlo (31 testů, 230 kontrol). Produkční změna, odeslání a přihlášení za vlastníka nebyly součástí tohoto auditu.

Doporučení pro registráře je přednostně ověřit vlastníka u zbývající schválené vazby na sebe, u čekajících vazeb ověřit i vztah k osobě a případ s více historickými účty posoudit samostatně. Pro aplikaci navrhujeme sjednotit posouzení kolize při aktivaci, prvním hesle i propojení při přihlášení. U sporného importu může pracovník pokračovat v oprávněné pracovní části a propojení veřejné části má vyžadovat doložené rozhodnutí. [Otevřený PR #581](https://github.com/KovoPraha/evidenceTreninku/pull/581) řeší diagnostiku a první heslo. Kontrola připojení při pracovním přihlášení vyžaduje samostatnou úpravu.

## KIS-MANUAL-ACCESS-01

**7. 12. 2026 · IMPLEMENTOVÁNO a sloučeno v [PR #599](https://github.com/KovoPraha/evidenceTreninku/pull/599).** Vlastník zadání schválil analýzu, implementaci a syntetický test funkce. Provozní vydání povolil po úspěšném CI. Vývoj KIS, větev `codex/kis-manual-account-access-20261207`, izolovaná pracovní kopie `~/.codex/worktrees/kis-manual-account-access/evidencePavel` z `009e122b` s převzatou opravou závislosti z `d79244fd` a d27693b5. [Registr](WORK_PLAN_CURRENT.md#kis-manual-access-01--ruční-aktivace-účtu-7-12-2026).

### Analýza a postup

- Veřejný účet může být založený registrací nebo importem. Přihlášení vyžaduje aktivní účet a ověřený e-mail. Správce po nezávislém ověření držitele a stávající adresy potvrdí aktivaci vybraného účtu a nastaví dočasné heslo. Shodu s pracovním účtem i nevyřízené importované vazby musí vyřešit stávajícími postupy. Ruční aktivace nepřiřazuje osoby ani práva.
- Samostatný sportovní účet používá přihlašovací jméno a vlastní správu. U existujícího účtu doplnit společnou aktivaci a vydání hesla. Pracovní účty mají ruční nastavení hesla a aktivaci ve správě pracovních účtů. Pro propojený veřejný a pracovní účet zůstává řídící pracovní identita.
- Ručně předané trvalé heslo by znal i správce. Zvoleno dočasné heslo s platností 72 hodin od nastavení a výměnou bez e-mailu na běžném přihlášení před vytvořením plné relace. Správce předá heslo samostatně při osobním kontaktu nebo po ověření volajícího. Stávající odesílání a obnova zůstávají dostupné. Kód nebude přidávat nový typ účtu ani závislost na poštovní frontě.
- Zápis vyžaduje aktivní pozici Správce systému a ověří její aktuální oprávnění z DB, CSRF, zobrazený cíl a jeho aktuální stav. Aktivace, zneplatnění relací a starých odkazů a audit proběhnou v jedné transakci. Využijí se stávající sloupce hashů, audit a verze relace. Dočasný hash s účelovým označením a expirací běžný ověřovač hesel nepřijme.
- Akceptace na syntetických účtech zahrnuje správný cíl, odmítnutí jiného uživatele a změněného účtu, aktivaci veřejného a sportovního účtu, výměnu hesla bez schránky, jednorázovost, expiraci, odvolání starých relací a odkazů, audit a zachování běžné obnovy. Další krok přezkoumání PR a po případném schváleném nasazení klubová přejímka.

### Postup správce a uživatele

1. V pracovní pozici **Správce systému** otevřít **Účty a přístupy → Ruční přístup do KIS**. Vybrat typ účtu, vyhledat jej podle jména, e-mailu, přihlašovacího jména či ID a porovnat zobrazené údaje s držitelem účtu.
2. Zadat důvod ověření bez hesla nebo nadbytečných osobních údajů, potvrdit ověření a uložit. Předat dočasné heslo ověřenému držiteli spolu s přihlašovacím jménem a odkazem z administrace. U veřejného účtu je přihlašovacím jménem jeho e-mail.
3. Na odpovídajícím přihlášení vybrat **Mám dočasné heslo od správce**. Zadat dočasné heslo a dvakrát vlastní nové heslo. KIS uloží vlastní heslo a přihlásí uživatele. Po uplynutí 72 hodin lze požádat správce o nové dočasné heslo nebo použít běžnou obnovu.
4. Výdej i výměnu eviduje audit bez hesla. Účelový hash neslouží k běžnému přihlášení. Obvyklý reset může dokončit uživatel standardním odkazem a nahradí i případné dočasné heslo. U sportovce platí dosavadní pravidla doručení resetu na ověřenou kontaktní adresu nebo přes oprávněného zástupce.

### Vydání a klubová přejímka

Vlastník 7. 12. 2026 schválil sloučení [PR #599](https://github.com/KovoPraha/evidenceTreninku/pull/599) po kontrolách a produkční vydání. Provozní evidence se připravuje ve větvi `codex/kis-manual-account-release-20261207` v pracovním stromu ruční aktivace. Podmínka vydání je zelené CI na potvrzeném headu a shoda produkčního workflow s výsledným commitem v main. Vydání použije běžné chráněné workflow s `uat_schvaleno=false` a `importovat_krouzky=false`. Klub ověří konkrétní účet po vydání ve správě systému.

Akceptace vydání zahrnuje úspěšnou zálohu, migrace a HTTP smoke, dostupnost obou formulářů výměny dočasného hesla a odmítnutí anonymního přístupu ke správě. Výsledek přihlášené klubové přejímky se eviduje odděleně. Osobní údaje nepatří do této evidence.

### Ověření

- Vlastník 7. 12. upravil platnost nově vydaného dočasného hesla na 72 hodin. Expirace je uložená při vydání jako absolutní čas a výměnou hesla se dočasný přístup spotřebuje. Cílené PHPUnit PASS, 18 testů a 139 kontrol včetně uložení přesné lhůty 72 hodin.

- Lokální cílené PHPUnit PASS, 65 testů a 545 kontrol. Zahrnuje výměnu bez e-mailu, expiraci, opakované použití, oddělení účtů, souběžnou změnu cíle/oprávnění, kolizi a importované vazby, zneplatnění odkazů, obnovu a návrat transakce při selhání auditu.
- Přihlášené HTTP na izolované MariaDB 10.4.32, PHP 8.2.12 a syntetickém schématu PASS. Správce systému bez role registráře našel oba typy účtů a aktivoval je; anonymní požadavek a pokusy registráře i chybný CSRF byly odmítnuty. Dočasné heslo otevřelo pouze výměnu, po výměně byly dostupné chráněné stránky rodiče i sportovce, opakování selhalo a audit měl v obou případech výdej i výměnu. Poštovní fronta zůstala prázdná. Dočasná konfigurace, schéma a relace byly po testu uklizeny.
- HTTP odhalilo kolaci při hledání sportovce. Obě jmenná pole i přihlašovací identifikátor porovnává dotaz jednotně v `utf8mb4_unicode_ci`; po opravě prošlo i hledání celého jména veřejného účtu a hledání sportovce.
- Kontrola přístupu bez přihlášení PASS, 271 chráněných tras včetně nové stránky. Validace Composer, cílený PHPStan, styl PHP, dokumentace a `git diff --check` PASS. Test duplicitního Bootstrap CSS porovnává aktuální přihlašovací formuláře se stejnou variantou doplněnou o jediný historický CSS odkaz. Zahrnuje výměnu dočasného hesla a odmítnutí chybného CSRF v obou režimech.
- CI na d793957c: 13/13 PASS včetně [plné sady PHPUnit a integračních běhů](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47830367784), [PHPStan a stylu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47830367713) a [HTTP a Chrome pro přihlášení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47830367903). Následně převzat souběžný výběr účtů registráře z #598. Změny této ruční aktivace zůstaly při převzetí stejné; kontrolu společného stromu sleduje [PR #599](https://github.com/KovoPraha/evidenceTreninku/pull/599/checks).
- Celý lokální běh PHPUnit na Windows překročil 300sekundový Composer limit. Úplný výsledek sledovat v CI.
- Vydání ověřeno na `06894723`, 13/13 kontrol GitHub Actions PASS. Sloučení `62093c5a` a produkční stav jsou v [CURRENT_STATE](CURRENT_STATE.md). Produkční čtecí HTTP 6/6 PASS: `/index.php` 200, obě běžné stránky přihlášení 200 s odkazem „Mám dočasné heslo od správce“, obě varianty `?docasne=1` 200 s úplným formulářem, CSRF polem a hlavičkou `no-store`. Správa `/kis_manual_access_admin.php` anonymně 302 na pracovní přihlášení, bez administračního formuláře. Před vydáním vracela administrační cesta 404 a obě varianty přihlášení ještě neměly formulář výměny.
- Zásah do reálného účtu a přihlášená klubová přejímka NOT RUN.

## KIS-OWNER-CHECK

Vlastník Marek schválil obecnou opravu, syntetické testy a chráněné vydání. Větev `codex/kis-owner-check-20261204`, samostatný worktree `kis-owner-check-20261204`. Při kolizi zůstává pracovní přihlášení dostupné bez zákaznické identity. Spojení smí správce provést až po nezávislém ověření obou účtů a jejich vazeb v jednotlivém auditovaném kroku. Případová kontrola pouze čtecí. Akceptace zahrnuje staré odkazy, pracovní a zákaznické přihlášení, ochranu při změně údajů a zachování historie.

Implementace využívá stávající administrační oprávnění, ochranu CSRF a audit aktivačních událostí. Nový čtecí detail zobrazí obě strany vazby. Samostatné potvrzení znovu kontroluje vybrané účty, ověřenou adresu, stav importu a vztahy v jedné transakci. Při propojení se zneplatní původní relace a obnovy. Kolize s více pracovními účty včetně historických vyžaduje samostatné posouzení. Existující výslovná propojení se zachovávají. Lokální cílené integrační a smluvní testy pokryly 53 scénářů a 332 kontrol, včetně selhání auditu, starého odkazu a kolize s historickým účtem.

Výsledek vydání: [PR #590](https://github.com/KovoPraha/evidenceTreninku/pull/590) sloučen jako `1cae90a1`. [CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47434387441) PASS, 2 617 testů PHPUnit a 61 679 kontrol. Syntetické propojení a audit PASS na MariaDB 10.3 i 11.4. [Chráněné produkční vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47436811334) PASS včetně zálohy, aktivace a HTTP ověření. Přihlášený detail jednotlivého veřejného účtu prošel pouze čtením. Zobrazil stav účtu, shodného pracovníka, existující propojení na obou stranách a vazbu na sportovce. Produkční potvrzení vlastníka, propojení a odeslání se neprovádělo.

## KIS-PARENT-LINK-01 — oprávnění při propojení rodiče (21. 11. 2026)

Stav: KÓD NASAZEN, přihlášené UAT otevřené; [PR #507](https://github.com/KovoPraha/evidenceTreninku/pull/507) sloučený. Vlastník: vývoj KIS. Větev `codex/parent-link-permissions-20261121`, samostatný worktree z `origin/main` v `C:\Users\Marek\Documents\Codex\evidencePavel-parent-link-20261121`. Zadání vlastníka pokrývá opravu a syntetické ověření správy vazeb; neautorizuje zápis do produkčních účtů ani lidskou přejímku.

Nález: `sprava_sportovcu.php` načítá sekci „Napojené uživatelské účty“ běžným čtením bez dešifrování citlivého záznamu. Akce `attach_account` volá `sportovecEditorGuardianAccount()` → `sportovecEditorRequireActor()` → `personSensitiveRequireAdmin()`, která kontroluje přesnou legacy roli `admin` a vyhazuje hlášku o citlivém údaji. Správu vazeb přitom vlastní aktivní pozice `registrar` a `eshop_identity_admin.php` v této pozici schvaluje stejné `account_person_roles`.

Postup: oddělit kontrolu zápisu rodičovské vazby od oprávnění k rodnému číslu; na zápisu v transakci znovu ověřit aktivní pozici a její aktuální DB grant. Citlivé zobrazení a změna RČ si ponechají vlastní striktní kontrolu. Neaktivní/neověřený účet lze po kontrole identity propojit ke stávajícímu ID sportovce, portál jej ale podle stávající podmínky `accountPersonEligibleParticipants()` nepustí. Rozhraní uvede konkrétní překážku. Důvod schválení a audit vazby zůstávají povinné.

Akceptace: registrář načte vazby a schválí čekající vazbu bez přístupu k RČ; odebraný grant či jiná pozice zápis odmítne s vysvětlením; neaktivní/neověřený účet nemá přístup do portálu; nevznikne nový `sportovci` ani duplicitní vztah. Ověření pouze synteticky. [Výsledky a meze](verification/parent-link-permissions-20261121/RESULTS.md). Další krok: review [PR #507](https://github.com/KovoPraha/evidenceTreninku/pull/507); produkční UAT zůstává otevřené.

Souběh: `origin/main` `5acd225f` (#505) převzato v `84af1987`; obě konfliktní evidence byly sloučeny, 33 cílených testů / 218 assertions a dokumentační kontrola znovu PASS. Nová PR CI čeká na úplný výsledek.

Další souběh: head `f96abbf8` prošel všemi 11 CI kontrolami. Následné `main` `741c0625` (#506, rodičovské e-maily) převzato bez překryvu aplikačního kódu; společné dokumenty zachovány. Na výsledném stromu 40 cílených testů / 273 assertions PASS; head `5a372d46` má 11/11 CI PASS.

Vydání 21. 11.: vlastník výslovně napsal „nasadit“. Tím schválil merge této opravy a spuštění chráněného `deploy-production.yml` z `main`. Není tím schváleno zapnutí `uat_schvaleno`, import kroužků, jednorázové vydání resetů z AUTH-MAIL-02 ani zápis do účtu č. 453. Nejdříve převzít souběžné `main` `ccac61ab` (#510), ověřit společný strom a CI, sloučit PR #507, nasadit přes workflow s `potvrzeni=NASADIT`, ostatní přepínače false, ověřit release a zapsat důkaz. Přihlášené UAT zůstává samostatné.

Souběh před merge: revize `fa817de4` po #510 prošla 11/11 CI. Před samotným sloučením přibyl do `main` `6dcd0a20` (#508, plánování trenéra); jeho aplikační kód se s rodičovskou vazbou nepřekrývá. Nový společný strom se ověřuje a PR #507 zůstává otevřený do dokončení CI.

Výsledek vydání: finální head `069cbe37` po #508 prošel 11/11 CI a [PR #507](https://github.com/KovoPraha/evidenceTreninku/pull/507) byl sloučen jako `7d856ed6`. Chráněný [deploy 44912234389](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44912234389) na stejném SHA skončil SUCCESS s `uat_schvaleno=false` a `importovat_krouzky=false`. Ověřená záloha, migrace, zachování variabilních symbolů a HTTP smoke prošly. [Release důkazy](verification/parent-link-permissions-20261121/RESULTS.md#produkční-vydání-21-11-2026). Přihlášené UAT registráře/rodiče a skutečné propojení účtu č. 453 zůstávají otevřené.

## Povolení vydání 12. 11. 2026

Vlastník pokynem „nasadit“ povolil sloučení PR #463 a chráněné vydání kódu a migrace do KIS po zeleném CI, ověřené záloze a standardních kontrolách. [Vydání 43322186478](verification/parent-activation-release-20261112/RESULTS.md) skončilo SUCCESS na `373b8d89`, s `uat_schvaleno=false` a `importovat_krouzky=false`. Pokyn neautorizuje schválení rodinných vazeb, zařazení pozvánek do fronty ani odeslání pilotní dávky. Text pozvánky, identifikační postup a rozsah pilotu musí vedení potvrdit před první skutečnou pozvánkou.

ID: KIS-ACT-01 / PL-9d3bb013a4. Stav: **KÓD NASAZEN, PILOT OTEVŘEN**. Vlastník implementace: vývoj; kontrola identity, textu pozvánky a produkčního pilotu: vedení TJ KOVO Praha. Vývojová větev `codex/parent-account-activation`, izolovaný worktree `C:\xampp\htdocs\evidencePavel-parent-activation`. Skutečné počty a stav konkrétních osob v produkci je nutné ověřit chráněným administrativním přehledem. Tento dokument neobsahuje osobní údaje.

Aktuální kroky a očekávané výsledky pro testerku: [scénář první aktivace](TESTER_KIS_AKTIVACE_RODICU_2026-11-13.md). Čtecí kontrola je oddělená od schváleného pilotu; scénář sám nedokládá provedené UAT.

Sdílení: [PR #463](https://github.com/KovoPraha/evidenceTreninku/pull/463) sloučen jako `373b8d89`; poslední větev `bdece243` měla 11 CI PASS. Schválení vedením pro konkrétní pozvánky a produkční pilot zůstává samostatnou bránou.

Souběh: před merge byly převzaty `428a2258` (MAKEUP-AUTO-01) a `22d151f7` (ROSTER-SCROLL-01). Obě agendy a jejich dokumentace zůstaly zachovány; výsledek společného stromu potvrdilo poslední CI PR #463.

## Analýza současného stavu

| Záznam | Význam | Co dělá import starého KIS |
| --- | --- | --- |
| `sportovci`, `kis_person_profiles` a `kis_external_id` | Existující osoba a její importní identita; členství, soupisky a historie se vztahují k ID sportovce. | Zakládá nebo mapuje profil osoby. Samotný profil nedává přístup do portálu. Přehled zahrnuje oba importní původy. |
| `verejni_uzivatele` | Přihlašovací účet rodiče nebo dospělého; má `heslo_hash`, `aktivni`, `email_overeno` a `session_version`. | Jen pro jednoznačně určený kontakt bez kolize vytváří vypnutý, neověřený účet s náhodným neznámým heslem. U sdíleného či již obsazeného e-mailu vyžaduje ruční posouzení. |
| `account_person_roles` | Vazba účtu k osobě, `guardian` nebo `self`. | Importované vazby jsou `pending` a nedávají oprávnění. Při schválení administrátorem vzniká audit v `account_person_role_events`. |
| `child_access_accounts` | Samostatný přístup sportovce s vlastním jménem, heslem a verzí relace. | Není rodičovským účtem a nemá se vytvářet jako náhrada rodiče. |
| `kis_person_contacts` a `kis_person_links` | Podklad o importovaných kontaktech a rodinných vazbách. | Slouží k administrativní kontrole; e-mail ani jméno samy neprokazují totožnost. |

Přihlášení v `booking/prihlaseni.php` přes `unifiedAccountAuthenticate` přijímá jen aktivní účet; portál v `familyPortalAuthorizedPeople` ukazuje jen platné schválené vazby účtu s ověřeným e-mailem. `booking/zapomenute_heslo.php` a `includes/password_reset.php` vydávají jednorázový reset jen pro aktivní ověřený účet. Registrace vytváří veřejný účet a ověřuje e-mail; rodič bez účtu může pak v `booking/moje_osoby.php` požádat o propojení s již existujícím dítětem. Správce žádost posoudí v `eshop_identity_admin.php`. Samotná shoda jména automatické propojení neprovádí.

## Nejjednodušší bezpečný postup

1. Administrátor v novém přehledu dohledá importovanou osobu, rodičovský účet a všechny její vazby. Před schválením ověří totožnost zástupce a kontaktní adresu mimo samotný importní e-mail. Vazby schválí ve stávající správě identit. Účet se bez schválené vazby nepozve.
2. U neaktivního nebo neověřeného importovaného účtu po individuální kontrole zařadí pozvánku. Odkaz se uloží jen jako hash, tělo e-mailu šifrovaně do stávající fronty. Po otevření odkazu rodič nastaví vlastní heslo; jedna transakce ověří aktuální e-mail a vazby, aktivuje účet, ověří adresu, zvýší `session_version`, zneplatní ostatní odkazy a zaznamená audit. Pak se běžně přihlásí.
3. U již aktivního ověřeného účtu stejná správa zařadí odkaz na stávající obnovu hesla. Přístup k dětem se nemění. Doručovací e-mail nového odkazu je při použití kontrolován proti aktuálnímu e-mailu účtu.
4. Pokud existuje pouze profil sportovce, rodič použije běžnou registraci účtu bez vytváření dalšího profilu dítěte, ověří e-mail a odešle žádost v „Moje osoby“. Administrátor schválí vazbu ke stávajícímu ID sportovce. U více dětí schválí každou vazbu zvlášť.

Samostatný účet sportovce zůstává oddělený. Jeho případné zřízení nebo změnu podle věku řeší současná správa přístupů sportovců; tato úprava nezavádí další typ přihlášení.

## Rozsah změn

- Nová migrace `migrations/20261112150000_imported_account_activation.php`: volitelný `password_reset_tokens.delivery_email` a auditní tabulka `public_account_activation_events`. Existující tokeny zůstávají platné podle původních pravidel.
- `includes/imported_account_activation.php`: bezpečnostní podmínky, vydání pozvánky, ověření a jednorázové dokončení; omezení na jednoznačný e-mail, žádný trenérský účet, schválené platné vazby importovaných osob a žádné čekající importní vazby.
- `booking/aktivace_uctu.php`: stránka pro nastavení prvního hesla. Token je v fragmentu URL a do serverového logu URL se neposílá; odesílá se až v chráněném POST s CSRF.
- `kis_account_activation_admin.php`: stránkovaný přehled importovaných osob, hledání, filtry, stav účtu/vazby/samostatného přístupu/pozvánky a výběr až 100 účtů do dávky. Odeslání požaduje potvrzení individuální kontroly a důvod. Každý účet se znovu kontroluje v transakci.
- `includes/auth_mail_outbox.php`, `includes/password_reset.php`, `includes/one_time_token.php`: navázání aktivačního tokenu na existující šifrovanou frontu, kontrola aktuální adresy a audit změny hesla.
- Stávající znovuodeslání běžného ověřovacího odkazu a jeho použití odmítají účty vytvořené starým importem; ty musí projít kontrolovaným nastavením prvního hesla.
- `includes/staff_workspaces.php`: administrativní navigace k nové správě. `bin/db-backup.php` a kontrolní test: záloha auditní tabulky.
- `.github/workflows/tests.yml`: srovnávací MariaDB profily musí použít shodnou migrační sadu ve starém i novém worktree; nová migrace se proto kopíruje do tří srovnávacích běhů. `tests/Integration/AuthSecurityMigrationTest.php` kontroluje její přítomnost a opakovatelnost.

Fronta rozlišuje `pending`, `processing`, `sent`, `failed` a `cancelled`. Stav `sent` dokládá jen předání dopravci; infrastruktura nyní neposkytuje potvrzení doručení do schránky. Nové pozvání se nevydá, dokud pro účet existuje platný nepoužitý resetovací nebo aktivační odkaz. Heslo ani token se v administraci nezobrazuje.

## Rizika a kontrolní body

- Importovaná kontaktní adresa nemusí patřit rodiči. Schválení vazby a potvrzení kontroly adresy jsou lidský krok; pouhé otevření e-mailu neprokazuje rodičovství. U sporného nebo sdíleného e-mailu účet zůstává blokován, dokud správce nesjedná jednoznačný účet a vazbu.
- Pokud je část importovaných vazeb stále `pending`, pozvánka daného účtu se nevydá. Tím se brání částečnému přístupu u více dětí bez kontroly všech vazeb.
- Při změně e-mailu, zrušení schválené vazby, vypršení či použití tokenu se aktivace odmítne. Změna hesla a aktivace zvyšují verzi relace.
- Hromadné odeslání zatěžuje e-mailovou frontu; před první dávkou ověřit pracovníka, šifrovací klíče, transport, limity a vzor zprávy na syntetických účtech. Začít malou schválenou dávkou.
- Před první produkční pozvánkou vedení organizace schválí text, postup kontroly identity, rozsah pilotní dávky a způsob řešení nedoručených zpráv. Pokyn vlastníka k nasazení povoluje vydání kódu a migrace, nikoli odeslání.

## Ověření v této větvi

- PASS: CI na commitu `64b546da`: 2463 PHPUnit testů / 56435 kontrol, PHPStan a styl, dokumentace, CodeQL a integrační i profilovací joby MariaDB 10.3/11.4. [Běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/43263993335). Lokální neúplný vendor je popsán níže.
- PASS: cílená sada s dočasným bootstrapem namířeným na tento worktree: 68 testů / 3217 kontrol. Nevyřízená vazba blokuje pozvánku; schválený rodič se dvěma dětmi aktivuje účet jedním odkazem; opakované použití a vypršení nefungují; duplicitní či změněný e-mail, zrušená vazba i mezitím aktivovaný účet blokují; běžné ověření e-mailu obchvat nevytvoří; aktivní ověřený účet projde resetem; po aktivaci přihlášení ukazuje právě schválené děti. Sada zahrnuje obnovu hesla, poštovní frontu, žádosti o vazbu, rodinný portál, zálohovací kontrakt, katalog migrací a registraci administrativní stránky.
- PASS: cílené stávající testy obnovy hesla, poštovní fronty a zálohovacího kontraktu, 40 testů / 701 kontrol; existující tok žádosti o vazbu 8 testů / 76 kontrol s dočasným bootstrapem namířeným na tento worktree. Syntaktická kontrola dotčených PHP souborů, `composer validate --strict` a `git diff --check` PASS.
- Celá lokální sada `composer test` STOP po 248 testech: sdílený vendor původního checkoutu nemá `Symfony\Component\Filesystem\Path`. Jde o omezení lokálních závislostí; výsledek celé sady nelze označit PASS. CI se správně instalovaným `composer.lock` musí projít před merge.
- Autentizované prohlížečové UAT, počty skutečných importovaných účtů, doručitelnost a schválení pilotu zůstávají samostatnou provozní kontrolou po technickém vydání. Lokální testovací MariaDB na portu 3308 nebyla při implementační kontrole spuštěná; pokus o agregované čtení skončil odmítnutím spojení. Vydání nečetlo produkční osobní údaje a neodeslalo žádnou produkční zprávu.

Další krok: vedení schválí identifikační postup, text pozvánky a malou pilotní dávku; správce potom na ověřených vazbách provede pilot. Produkční pozvánky, doručení, přihlášení a správné zobrazení dětí dosud NOT RUN. [Technické vydání a přesné meze](verification/parent-activation-release-20261112/RESULTS.md).

## KIS-ACT-KOLIZE

4. 12. 2026 · ROZPRACOVÁNO. Vlastník případu je správce KIS. Větev a pracovní kopie jsou `codex/kis-activation-review-20261204` a `kis-activation-review-20261204`, základ `18b6349d`. Zadání opravňuje k cílenému čtení účtů a jejich vazeb a k přípravě obecného řešení. Nejprve ověřit, které identity vybírá aktivace a obnova, a proč. Správce poté rozhodne o příjemci a případném zásahu. Přijetí vyžaduje doložený výběr účtu, schválení, auditovanou pozvánku a potvrzení člena po nastavení hesla a přihlášení. Osobní údaje zůstanou mimo Git.

### Diagnostika, návrh a přejímka

- **Příčina hlášky v současné verzi.** Správa očekává právě jeden veřejný účet a žádný pracovní účet se stejnou adresou. Kontroluje i neaktivní pracovní účty. Vazby ověřuje až potom. Účet sportovce v `child_access_accounts` do této podmínky nevstupuje. Obnova používá jiný výběr. Při více veřejných shodách skončí a první heslo neaktivního účtu dovolí pouze původnímu vypnutému importu s odpovídajícím záznamem důvěry a bez předchozího nastavení hesla. Auditní kód `not_eligible` sám konkrétní důvod neurčuje.
- **Čtení na produkci · NOT RUN.** Použít [diagnostický SQL](verification/imported-account-collision-20261204/lookup.sql) v nové soukromé relaci MariaDB ke živé KIS. Správce nastaví `@case_email` a `@case_account` na údaje případu ve stejné relaci. První výsledek má potvrdit shodu ID s adresou. Další tři vrátí veřejné účty s vazbami a importním původem, pracovní účty včetně explicitně napojených veřejných účtů a samostatné sportovní přístupy. Rozlišit ověření veřejného e-mailu a původ důvěry. Pracovní registr používá správcem udržovaný e-mail. Osobní výsledek předat v soukromém případu. Pro společnou evidenci stačí anonymizovaná klasifikace a stav.
- **Rozhodnutí podle výpisu.** U více lidí užívajících stejnou schránku ověřit s klubem a držiteli, komu patří přihlašovací adresa, které vazby jsou platné a jakou ověřenou adresu lze použít pro další účet. U historického záznamu ověřit jeho původ, důvod vyřazení a explicitní propojení. U dvou rolí téže osoby doložit totožnost i pracovní oprávnění a předložit správci konkrétní postup pro zachování obou historií. U samostatného sportovního účtu ověřit určení přístupu. Shoda názvu či časová posloupnost nestačí k přiřazení. Pokud dotaz najde jediný veřejný účet a žádný pracovní, porovnat přesný stav při pokusu, nasazenou revizi a platnost vazeb, než správce rozhodne o další akci.
- **Obecná oprava k revizi.** Správce vidí typy a interní čísla kolidujících účtů. Pozvánka i samoobslužné první heslo původního importu ověřují normalizovanou adresu v obou registrech při rozhodnutí i při následném použití odkazu. Veřejná odpověď na obnovu zůstává obecná. Návrh neobsahuje výjimku pro konkrétní účet ani datovou migraci.
- **Ověření.** Lokální cílený PHPUnit PASS, 21 testů / 162 tvrzení v `ImportedAccountActivationTest`, `ExistingEmailTrustTest`, `AthleteEmailTrustTest` a `PasswordResetRequestAuditTest`. Pokrývá odmítnutí kolize, novou kolizi po vydání odkazu, předání frontě a přihlášení syntetického účtu po platné pozvánce. Čtecí SQL PASS na izolované MariaDB se syntetickými daty, ověřeny všechny čtyři sady výsledků včetně stavu historického pracovního účtu a samostatného sportovního přístupu.
- **Produkce a praktická přejímka · NOT RUN.** Další krok je soukromý čtecí výpis a rozhodnutí vlastníka. Po jeho schválení znovu zkontrolovat stejné účty a vazby, zapsat důvod, provést jen konkrétně schválený krok a vydat jednotlivou pozvánku přes správu aktivace. Zvlášť doložit stav fronty, potvrzení příjemce o doručení, audit nastavení vlastního hesla a potvrzení přihlášení ke správnému profilu. Heslo ani odkaz se do evidence nevkládá.
- **Předání.** Větev byla odeslána do [návrhu PR #581](https://github.com/KovoPraha/evidenceTreninku/pull/581). Produkční správa během čtecí kontroly vyžádala administrátorské oprávnění. Přístup k jednotlivým záznamům a schválení zásahu jsou otevřené. PHPStan nad změněnými službami a kontrola stylu PASS.
- **CI revize `93365af9`.** [Běh testů](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47392903206) dokončen. Čtyři úlohy MariaDB 10.3/11.4 PASS. Úloha PHPUnit FAIL v kroku `composer audit --locked` před spuštěním testů kvůli třem hlášením u stávající závislosti `web-token/jwt-library`. PR soubory Composeru nemění. Kontroly dokumentace, PHPStan/styl a CodeQL prošly. Starší místní úplný běh zahájený před dokončením změn byl ukončen bez souhrnu. Pro konečný kód je místně doložen cílený PHPUnit výše.
