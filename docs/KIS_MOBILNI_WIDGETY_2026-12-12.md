# KIS-WIDGET-01 — widgety pro Android a iOS

16. 12. 2026 · [Návod pro testery](TESTER_KIS_NASTENKA_2026-12-16.md) rozšiřuje scénář W03 o cílenou nástěnku. Před otevřením detailu zkontrolujte náhledy na obou telefonech. [Rozdíly vydaných klientů](verification/kis-combined-release-20261215/RESULTS.md#návod-pro-testery-nástěnky).

## KIS-WIDGET-03

15. 12. 2026 · NASAZENO / FYZICKÁ PŘEJÍMKA OTEVŘENÁ · zadavatel Marek, vývoj KIS.
Větev `codex/kis-ios-widget-headers-20261215`, base `cf6348b9`; izolovaný export
v dočasném adresáři, protože metadata původního Gitu jsou jen pro čtení.
[PR #625](https://github.com/KovoPraha/evidenceTreninku/pull/625) po CI 13/13 PASS sloučen jako `536aa3d1`. Vlastník 15. 12. schválil produkční vydání. Tester má přístup pouze k produkci a provede fyzické W01/W02 po nasazení. Doklad vydání: `codex/kis-ios-widget-release-proof-20261215`, base `536aa3d1`; bez importu kroužků a bez potvrzení dokončeného UAT.

Fyzický iPhone hlásí při volbě Profil 1 HTTP 415 na POST pair. PHP odmítne
chybějící nebo odlišný CONTENT_TYPE ještě před dekódováním a párováním.
Podezření: Scriptable Request.headers je nativní vlastnost; změna položky
vráceného objektu nemusí vyvolat setter. Stejná cesta přidává Authorization
pro status, dashboard a RSVP. Přesná hlavička z telefonu zatím nezachycena.
[Reference Request](https://scriptable.app/docs/reference/request/).

Rozsah schválený vlastníkem: oprava iOS klienta, zachování bezpečnosti a Androidu,
regresní kontrola a přejímka na fyzickém iPhonu. Zvolená varianta je sestavit celý
slovník hlaviček lokálně a přiřadit jednou po nastavení metody a JSON těla.
Nezměkčovat PHP parser, neposílat tajemství v URL, neměnit Keychain klíče.
Akceptace: pair odešle JSON, status a dashboard použijí Bearer, RSVP obojí;
PHP stále odmítá ne-JSON, žádná změna Androidu; aktualizace na místě zachová
parametry a uložené profily. Fyzický průchod W01/W02 musí potvrdit tester na produkci.
Další krok: tester stáhne aktualizovaný skript přímo z produkce a potvrdí W01/W02. Neprovádět skutečný RSVP zápis bez domluveného tréninku a výsledného stavu.

### Výsledek dosavadního ověření

- FAIL očekávaný · původní skript při stejném testu ztratil Content-Type (kopírující getter).
- PASS · `php tools/check-current-docs.php`: 75 řádků CURRENT, 6 727 lokálních odkazů, 108 archivních bloků, 0 chyb. `git diff --no-index --check` mezi exportem base a upravenými soubory bez whitespace chyb; původní Git metadata jen pro čtení.
- PASS · Node: `node tests/Support/KisWidgetScriptableRequest.cjs`. Mock
  nativního getteru vrací kopii slovníku; ověřené pair, status, dashboard,
  RSVP, zpracování 415/401, zákaz redirectu a žádný automatický retry.
- NOT RUN · aktuální HTTPS postcheck z Windows: dvě bezpečné sondy s prázdným
  JSON (application/json a text/plain) se nepřipojily na port 443 (curl 7).
  Hlášení vlastníka 415 je důkaz odmítnutí media typu v PHP, nikoli záznam
  přesné přijaté hlavičky. Nevydávat simulaci za skutečný Scriptable runtime.
- NOT RUN · skutečný iPhone po opravě, autorizované čtení, RSVP. Tester
  má provést kroky [aktualizace](TESTER_KIS_WIDGETY_2026-12-12.md#aktualizace-skriptu-iphone-kis-widget-03).
- PHP API a Android se nemění. Server stále vyžaduje application/json a
  kontroluje typ platformy, velikost těla, rate limit, Bearer a schválení profilu.
- CI 13/13 PASS; [PR #625](https://github.com/KovoPraha/evidenceTreninku/pull/625) sloučen jako `536aa3d1`. [Chráněné produkční vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49563163318) SUCCESS. Aktivace, záloha, migrace, zachování variabilních symbolů a HTTP smoke test PASS; import kroužků přeskočen. [Job](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49563163318/job/152608154027) zapsal `>f.st...... assets/widgets/ios/KIS-Widget.js` při aktivaci 15:32 SEČ; index.php HTTP 200 v 15:32:43 SEČ. Přímý GET souboru z prohlížeče nebyl povolen, proto se neprohlašuje klientský download za ověřený. Dokumentace po vydání: `php tools/check-current-docs.php` PASS (75 řádků CURRENT, 6 729 lokálních odkazů, 108 archivních bloků, 0 chyb), `git diff --no-index --check` a Node regresní test PASS. Tester používá [produkční skript s verzovacím parametrem](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js?v=20261215) nebo [Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php#instalace).

- Po zopakování nasazení vlastníkem: [běh 49564363718](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49564363718) SUCCESS na stejném `536aa3d1`, [job](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49564363718/job/152612407320) dokládá `>f..t...... assets/widgets/ios/KIS-Widget.js` při aktivaci 15:37:42 SEČ a HTTP 200 indexu 15:38:07 SEČ. Záloha, testy, migrace, ochrany a aktivace PASS; import přeskočen. Aktuální schválení release pro UAT viz [CURRENT_STATE](CURRENT_STATE.md). Fyzická přejímka testerem zůstává NOT RUN.

## KIS-WIDGET-02

13. 12. 2026 · NASAZENO · PŘEJÍMKA NA TELEFONU OTEVŘENÁ · Marek a vývoj KIS. Větev
`codex/kis-widget-login-20261213`, worktree `kis-widget-login-20261213/evidencePavel`
z `d5ef90ad`. Vlastník schválil sloučení a produkční vydání po testech a CI.

Hlášení z Androidu po instalaci pilotu ukázalo dva různé přihlašovací formuláře.
Přihlášení e-mailem neověřovalo heslo samostatného sportovce. Párování navíc
vyžadovalo otevření odkazu v prohlížeči, který může mít jinou relaci.
Cílem je společný formulář s e-mailem i jménem a zadání kódu přímo ve Widgetech.
Ponechat oddělené role, ověřit vazbu adresy a zachovat odkazy nainstalovaných klientů.
Akceptace pokrývá sdílenou adresu, omezení pokusů, dočasná hesla, návrat
na původní párování, unikátní platný kód a odmítnutí kolize, opakování a cizího profilu.
Obě původní adresy vedou na jediný formulář. Samostatný sportovec může
použít jméno i jednoznačný ověřený e-mail. Doslovné jméno má přednost před
aliasem, oba vstupy sdílejí limit účtu. Při shodě hesel a adres lze výslovně
zvolit jen sportovce. Veřejný účet má jako identifikátor e-mail.
Pracovní přihlášení zůstává samostatné. Změna se týká přihlášení, obnovu
při souběhu účtů lze adresovat jménem sportovce.

- PASS · 90 cílených testů, 6 781 tvrzení. Kontroly PHPStan pěti souborů,
  PHP stylu, dokumentace, otisků formulářů a git diff --check prošly.
- PASS · Izolované HTTP se SQLite, neaktivní veřejný účet a aktivní sportovec
  se shodnou adresou. E-mail → kód v přihlášeném okně i jméno → původní
  odkaz z aplikace dokončily připojení včetně ověření stavu přes API.
  Starší odkaz zachoval cílové párování. Testovací účty jsou syntetické.
- PASS · Další izolované testy se dvěma aktivními účty na jedné adrese.
  Běžné i dočasné heslo každého účtu vedlo na odpovídající profil. Přihlášený
  sportovec se vrátil přímo na Widgety. Chybný identifikátor i vypršení kódu
  před potvrzením zastavily připojení. Ověřen i limit pokusů o zadání kódu.
- PASS · Emulátor Android API 35 přijal aktualizaci přes původní aplikaci
  a spustil obrazovku pro připojení (versionCode 2).
  Android 0.1.0 automaticky otevírá prohlížeč. V této verzi lze okno zavřít
  a kód zadat v přihlášeném KIS. Aktualizace 0.1.1 otevře prohlížeč pouze
  na vyžádání. Sestavení a lint PASS, podpis odpovídá verzi 0.1.0.
  APK SHA-256 `d86ccaab394990229190be77b9d44e2cf0472dd7dfdedce724de67434135b694`.
- [PR #621](https://github.com/KovoPraha/evidenceTreninku/pull/621) · první
  [audit v CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49136045879/job/151149925642)
  zastavil vydání na `masterminds/html5` 2.11.0. Cílená aktualizace na
  2.13.0 prošla místním `composer audit --locked` a `composer validate --strict`.
- PASS · Všech 14 kontrol PR včetně [testů na Linuxu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49136310195)
  (PHPUnit 2 654 testů a 62 446 tvrzení), MariaDB 10.3 i 11.4 a
  [kontroly přihlašovací stránky v Chrome](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49136310222).
  Sloučeno 13. 12. 2026 jako [c8675f58](https://github.com/KovoPraha/evidenceTreninku/commit/c8675f5850dac3f0505bb9e8b7e313642149a2b1).
  Strom souborů odpovídá otestovanému `82deaee6`.
- FAIL · Místní `composer test` na Windows po navýšení limitu z 300 s
  dokončil běh se třemi chybami testů TrainingBot (POSIX režim souboru,
  symlinky a `/dev/null`). Po vyloučení těchto tří případů 2 651 testů,
  62 332 tvrzení, osm přeskočeno, bez dalších chyb. [Linux na hlavní větvi](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49137817153/job/151155546735)
  prošel se všemi 2 654 testy bez výjimek.
- Doklady pokračují ve stejném worktree na větvi `codex/kis-widget-login-proof-20261213`.
- PASS · [Testy hlavní větve](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49137817153),
  [nasazení webu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49139079997)
  bez potvrzení UAT a importu kroužků a [distribuce Androidu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/49139582344)
  s ověřením podpisu, hashe, verze a čtení migrací. [Stav produkce](CURRENT_STATE.md).
- PASS · Živé HTTPS bez přihlášení. Původní přihlášení sportovce,
  Widgety, odkaz pro stažení i odkaz s ukázkovým identifikátorem párování
  vedou přes 303 na společný formulář (200). Návrat k párování zůstal
  zachovaný. Úvodní stránka 200, API přehledu bez oprávnění 401.
- NOT RUN · Přihlášení konkrétního sportovce, spárování fyzického telefonu
  a změna účasti na skutečném tréninku. Další krok pro vlastníka je
  [přejímka na zařízení](TESTER_KIS_WIDGETY_2026-12-12.md).

**PRODUKČNÍ PILOT AKTIVNÍ, 12. 12. 2026.** Vlastník produktu zadavatel KIS, technický vlastník vývoj KIS. Vlastník schválil implementaci a produkční vydání obou klientů s Android distribucí mimo Google Play. Přihlášená přejímka na telefonech zůstává otevřená. [Registr](WORK_PLAN_CURRENT.md#kis-widget-01--widgety-pro-android-a-ios), [produkční výsledek](#produkční-výsledek).

Pracovní větev `codex/kis-mobile-widgets-concept-20261212`, základ `13fd4776`, izolovaný worktree `C:/Users/Marek/.codex/worktrees/kis-mobile-widgets-20261212/evidencePavel`. Souvisí s [mobilním webem KIS](KIS_MOBILNI_AUDIT_2026-12-08.md) a [účastí na tréninku a náhradami](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md). Společný zdroj dat a pravidel zůstává v KIS.

## Doporučení k odsouhlasení

- **Jeden klient na platformu, tři režimy** — Kalendář, Zprávy a Přehled. Výchozí střední velikost otevře Kalendář. Uživatel může na jednu plochu přidat Kalendář i Zprávy s jediným párováním. Přehled má smysl hlavně ve velké velikosti.
- **Rodič a sportovec jako první uživatelé** — rodič s více dětmi při nastavení zvolí profil konkrétního widgetu, případně přidá další instanci. Profil je u akce viditelný. Nabídnout přepnutí nebo samostatný widget pro druhé dítě. Pracovní role trenérů a administrativy mají vlastní agendy a vyžadují zvláštní návrh.
- **Jedno klepnutí u běžného tréninku** — volby Budu, Nebudu a Nevím dostupné přímo tam, kde je lze pohodlně odlišit. Potvrzení až po odpovědi KIS. Trénink se otevře přes název, závod přes „Detail“ nebo „Přihlásit na webu“. Výslovné „Nevím“ se počítá samostatně a neodstraňuje existující omluvu evidovanou pro náhradu.
- **Jedna instalační stránka v KIS** — dvě platformní větve, společné přihlášení a obrazovka „Připojená zařízení“. Android ze stránky KIS jako podepsaný APK, iPhone přes Scriptable a jeden skript. Mobilní web slouží zároveň jako dostupná cesta pro uživatele bez widgetu.

| Varianta | Přínos a důsledek |
| --- | --- |
| Dva oddělené skripty nebo balíčky | Samostatné režimy se snadno pojmenují. Zdvojují distribuci, párovací toky, chyby a aktualizace. |
| Jeden vždy kombinovaný widget | Rovnou ukáže obě agendy, ve střední a malé velikosti rychle ubere místo termínům a ovládání. |
| Jedna aplikace nebo skript s režimy | Doporučeno. Jedno párování, více instancí, vhodné rozložení podle velikosti. Každý klient udržuje vlastní vykreslení a sdílí kontrakt KIS. |

## Zjištění ve zdrojích KIS a Riki

| Oblast | Co použít a co doplnit |
| --- | --- |
| KIS klienti | Ve stromu KIS jsou webový manifest a service worker pro Web Push. KIS Android widget nemá. Android klient i skript se navrhují jako nové. Webový manifest vytvoří vstup na plochu, systémový App Widget dodává Android aplikace. [Manifest KIS](../manifest.json), [service worker](../sw.js), [Android App Widget](https://developer.android.com/develop/ui/compose/glance/create-app-widget). |
| Riki | Uživatel popsal obdobnou funkci z projektu Riki. V dostupných výchozích větvích `riki-nanoclaw`, `riki-p2163-e-shop`, `riki-demo69` a `riki-autonomy-demo` nebyl v inventuře stromů nalezen Android manifest, Gradle/Kotlin ani cesta widgetu. Zjištění platí pro tyto stromy. Při dodání přesného repozitáře, větve nebo složky ověřit UX, konfiguraci a možnosti převzetí. Známé napojení KIS na Rickyho je služební integrace s odlišným rozsahem. K realizaci widgetů není potřeba. [Integrace Ricky/KIS](TRAINING_TELEGRAM_CONCEPT_2026-12-01.md), [služební API](../training_bot_api.php). |
| Osobní tréninky | `trainingRsvpUpcomingForAccount/Child()` už čtou termíny a odpovědi podle identity a platnosti soupisky v den tréninku. Navázat na stejnou projekci a připojit místo konání. Výchozí limit je pět, řadí se od nejbližšího, deduplikuje se termín pro jednu osobu a přidá se stabilní odkaz do správného měsíce a řádku webu. [Čtení a zápis RSVP](../includes/training_rsvp.php), [sportovec](../booking/muj_sport.php), [rodina](../booking/sportovni_prehled.php). |
| Klubové akce a závody | Rodinný kalendář už skládá data z přihlášek a akcí cílených na soupisky. Prověřit výběr typu a přístup pro sportovní identitu zvlášť. Převzít kontrolu viditelnosti a přihlášky KIS, včetně stavu čekací listiny nebo platby. Do widgetu vybírat sportovní akce. Technické položky rodinného kalendáře, například platby a administrativní termíny, nejsou součástí výběru. Registraci, souhlasy a platbu řeší web. [Rodinný kalendář](../includes/family_calendar_feed.php), [viditelnost akcí](../includes/club_calendar.php), [web klubových akcí](../booking/klubovy_kalendar.php). |
| Klubové zprávy | `oznameni` a `oznameni_targets` mají cílení na sportovce, podskupinu a skupinu. Stávající čtení ve `sportovec_treninky.php` používá legacy vazby a výpis v plánovači má jiný účel. Ověřit konkrétní pravidla pro staré skupiny a nové soupisky a vyčlenit společnou autorizovanou projekci pro členský web i widget. Zobrazit název, datum a volitelný zkrácený prostý text. Pro přesné otevření ověřit členskou trasu nebo doplnit autorizovaný detail podle ID. Členské potvrzení přečtení se v prověřených cestách nedoložilo. Pracovní zvoneček má vlastní `read_at` pro trenéry. První verze nabídne datum, zvýraznění skutečně nepřečtených až po případném zavedení jednotného stavu ve webu. Samotné načtení widgetu nikdy nic neoznačí jako přečtené. [Zdroj oznámení](../sportovec_treninky.php), [správa](../oznameni.php), [pracovní upozornění](../includes/staff_notifications.php). |
| Přístupy | Dvě existující identity mají různý význam a vlastní kontrolu revokace. Pro rodinu ověřené vazby, pro sportovní přístup jediná osoba. Soukromý ICS má použitelný vzor pro vydání, hash a odvolání, ale jeho URL token patří výhradně exportu. [Relace](../includes/auth_session.php), [rodinné vazby](../includes/family_portal.php), [sportovní přístup](../includes/child_access.php), [kalendářové klíče](../includes/family_calendar_feed.php). |

## Ovládání účasti

1. **Android** — Java, systémový AppWidgetProvider a RemoteViews, plánování obnovy přes JobScheduler. Tlačítko spustí časově omezenou akci na konkrétním termínu. Výsledek KIS se promítne přímo do widgetu. Aktualizaci na pozadí plánujeme po 30 minutách s omezením podle systému. [Android App Widgets](https://developer.android.com/develop/ui/views/appwidgets/overview).
2. **iOS** — aktuální Scriptable 1.8.5, interaktivní ovládání uvedeno v historii 1.8.1. Na iOS 17+ u podporované rodiny `addButton()` spustí nakonfigurovaný skript přímo ve widgetu, kde `args.widgetAction.id` určí akci. Skript počká na odpověď, uloží potřebný výsledek a Scriptable widget obnoví. Tři diskrétní stavy odpovídají tlačítkům, přepínač je dvoustavový. Periodické `refreshAfterDate` stanoví nejdřívější čas obnovy. Prototyp ověří rodiny widgetu, oprávnění Keychain a síť v akci, správné překreslení po zápisu i režim bez sítě. [App Store a historie verzí](https://apps.apple.com/cz/app/scriptable/id1405459188), [ListWidget](https://scriptable.app/docs/reference/listwidget/), [parametry a akce](https://scriptable.app/docs/reference/args/).
3. **Záložní cesta** — klepnutí otevře přímo konkrétní trénink v kompaktním webovém potvrzení, druhé zvolí stav. Při platné webové relaci jsou to dva kroky. Po případném přihlášení je návrat do stejné položky. Alternativní cesta, kde je skript už k dispozici, otevře konkrétní volbu ve Scriptable a vyžádá výslovné potvrzení. URL zvenčí vždy pouze otevírá detail nebo nabídku akcí. V malém iOS widgetu je pro odkazy jeden cíl na celý widget. Aktuální Scriptable v obchodě vyžaduje iOS 17, pro starší telefony lze nabídnout přímý webový vstup. [Odkazy na widgetu](https://scriptable.app/docs/reference/widgettext/), [Scriptable URL schéma](https://scriptable.app/docs/reference/urlscheme/).
4. **„Nevím“ a náhrady** — Původní KIS uměl uložit `going` a `not_going`. Neodpovězený stav vzniká absencí odpovědi. Doporučený model pro třetí volbu je explicitní `maybe`, viditelné označení „Nevím“ a samostatné rozlišení „Bez odpovědi“. Dosavadní sloupce RSVP a auditu jsou textové. Změnu potřebují validace, webové formuláře, popisky, trenérské součty, exporty a všechna pravidla, která dnes pracují se dvěma hodnotami. „Nevím“ nikoho nepřihlásí a nezaloží nárok na náhradu. Přechod z „Nebudu“ může odebrat dosavadní omluvu a ovlivnit související náhradu. Dokud je tato situace neověřená nebo vyžaduje doplnění, otevřít web s reálným stavem. Implementace přechod na „Nevím“ odmítne, pokud už je u „Nebudu“ uložená omluva pro náhradu. [Zápis a audit](../includes/training_rsvp.php), [typy a migrace](../migrations/20261007120000_training_rsvps.php), [plán náhrad](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md).
5. **Výsledek a chyby** — zobrazit serverem potvrzený stav a krátké „Uloženo“. Při změně na webu, vypršení platnosti nebo přesunu termínu znovu načíst stav a popsat důvod. V offline režimu ukázat čas posledního načtení, zápis nepředstírat a nenechávat čekat na pozdější připojení. U „Nebudu“ odkázat na úplný detail omluvy a náhrad. Zapsat jen účast, existující poznámka zůstává při rychlé akci zachována pod stejným zámkem. Závodní přihlášky ani trenérská docházka se touto akcí nemění.

## Návrh vzhledu

Rozložení je společné podle šířky a výšky. Android měří dostupný prostor launcheru, iOS použije rodinu widgetu. Typ se odliší slovem i ikonou, odpověď slovem a zvýrazněním. Podporovat světlou a tmavou plochu, zvýšenou velikost písma a čtení pořadí VoiceOver/TalkBack. Zprávy ve výchozím nastavení jen s titulkem a datem, náhled na přání. Soukromý obsah v první verzi patří na domovskou plochu. Rodinám nabídnout variantu bez názvu dítěte a místa, pokud používají sdílený telefon. TV, upozornění zámku a administrativní data mimo tento koncept.

| Velikost | Kalendář | Zprávy | Přehled |
| --- | --- | --- | --- |
| Malý | Jeden nejbližší termín, čas, typ a stav, celá plocha otevře detail. | Nejnovější titulek s datem. | Nejbližší termín a vstup do přehledu KIS, druhý obsah má prostor až ve větší velikosti. |
| Střední | Nejbližší trénink s ovládáním, pod ním další 1–2 termíny se stavem. | Dva až tři titulky a data, samostatné odkazy tam, kde to podporuje platforma. | Nejbližší termín a jedna zpráva, primární akce podle prostoru. |
| Velký | Výchozích pět termínů v kompaktních řádcích, plná ovládací řada u nejbližšího. U dalších podle místa a ověření ergonomie, jinak odkaz na konkrétní termín. | Tři až pět zpráv, u první volitelný náhled. | Tři termíny a dvě zprávy, rychlá účast u nejbližšího. |

Uživatel může omezit kalendář na 1–5 položek a zprávy na 1–5. Malému a střednímu zobrazení zůstane limit daný skutečně dostupným místem. Výchozí Zprávy zobrazují 3 položky a Kalendář 5. Android nabízí formulář pro každou instanci. V Scriptable se v nastavení widgetu uvede např. `calendar,5,3,2` pro Kalendář, pět termínů, tři zprávy a druhé spárování. Bez parametru se použije základní Kalendář s profilem 1. Všechny příklady používají smyšlený obsah.

```text
KALENDÁŘ · velký                    ZPRÁVY · střední
Osobní kalendář                     Přesun tréninku do haly     12. 12.
Trénink · po 14. 12.  17:00         Zimní rozpis                 9. 12.
Dráha · Motol                 ›     Všechny zprávy                   ›
[Budu ✓] [Nebudu] [Nevím]
16. 12.  16:00  Trénink · Bez odpovědi
19. 12.  10:00  Závod · Detail ›

PŘEHLED · velký                     KALENDÁŘ · malý
Nejbližší · Po 17:00                 Po 14. 12. · 17:00
Dráha · Motol                 ›     Trénink · Dráha
[Budu ✓] [Nebudu] [Nevím]            Budu ✓
Další termíny                  ›     Detail                         ›
Zprávy  Přesun tréninku        ›
```

## Jeden malý kontrakt uvnitř KIS

Názvy tras jsou pracovní. Přehled sloučí požadovaný režim do jednoho síťového čtení. Doménové služby a databáze KIS zůstanou společné pro všechny vstupy. Změny interního modelu se promítnou jen přes verzovanou projekci.

| Operace | Koncept kontraktu |
| --- | --- |
| `GET …/widgets/v1/dashboard` | Bearer, volitelně ověřený profil, režim a omezené počty. Výstup `generated_at`, klubová zóna, dostupné režimy, ID a typ termínu, začátek včetně offsetu nebo datum, název, volitelné místo, stav, konkrétní povolené akce, verze stavu a ověřené HTTPS odkazy. U zpráv ID, datum, titulek a nepovinný prostý náhled. Bez čísel účtů, soupisek ostatních, plateb a poznámek k omluvám. Odkazy server generuje z povolených tras. |
| `POST …/widgets/v1/rsvp` | Bearer s oprávněním zápisu, konkrétní trénink a oprávněný profil, absolutní stav, očekávaná verze odpovědi a termínu. Server odpoví kanonickým stavem nebo chybou. Souběžná změna dostane konflikt a nové čtení. Opakování shodné operace vrátí stejný výsledek bez druhého zápisu a opakování staršího požadavku nepřepíše novější volbu. Opakování stejného výsledného stavu je bez zápisu. Ověření revize a přístupu probíhá ve stejné transakci jako doménový zápis. |
| Párování a odvolání | Párovací žádost se vydává přes HTTPS POST. Prohlížeč schvaluje nebo odvolává v přihlášené webové relaci s CSRF. Klient po návratu ověří schválení přes HTTPS se svým dokladem. Přehled zařízení v účtu vede platformu, uživatelský název, platnost, poslední použití a akci odvolání. |

Zápis využije pravidla `trainingRsvpSave()`. Očekávanou verzi porovnat pod zámkem před změnou, včetně kontroly přeplánování. Oprávnění zařízení i profilu ověřit na serveru i u opakovaného požadavku, včetně odebrání vazby nebo revokace při čekání na zápis. Stejná úprava doménové cesty musí zachovat dosavadní webové chování a audit i při současné akci rodiče a sportovce. Přesný detail webu může potřebovat tenkou autorizovanou trasu, která po přihlášení otevře správný profil a měsíc. GET a veřejné odkazy vykreslují obsah.

### Párování a omezení přístupu

1. Klient zahájí párování a zobrazí šestimístný kód. Přihlášený uživatel ho zadá do KIS, zvolí profil a rozsah a schválí. V aplikaci pak dokončí párování. Více profilů má oddělené přístupy a volbu v každé instanci. [Vzory schválení zařízení](https://www.rfc-editor.org/rfc/rfc8628).
2. Požadavek vyprší po deseti minutách. Klient drží tajný doklad, použitelný pro data až po jednorázovém schválení na webu. URL přenáší identifikátor schvalovací stránky. Server vynucuje omezení počtu žádostí i pokusů o schválení.
3. Neprůhledný náhodný token uložit na serveru jako účelově oddělený hash a posílat jen v HTTPS `Authorization`. Na iPhonu použít Scriptable Keychain, na Androidu šifrované lokální uložení s klíčem v Android Keystore. Ověřit dostupnost v pozadí a chování při obnově telefonu. Cache minimální, lokální a bez synchronizace mezi zařízeními. [Scriptable Keychain](https://scriptable.app/docs/reference/keychain/), [Android Keystore](https://developer.android.com/privacy-and-security/keystore).
4. Rozsah pouze čtení kalendáře a členských zpráv, volitelně změna tréninkové odpovědi. Token nese typ uživatele, identitu zařízení a schválený rozsah profilů. Na každý požadavek se posuzuje současná platnost účtu, vazeb a rozsahu. Navržená platnost pilota 90 dní s jednoduchým opětovným potvrzením. Odvolání zařízení, zneplatnění účtu a bezpečnostní reset zneplatní příslušný přístup. Audit eviduje zařízení, aktéra, výsledek a změnu, bez tokenů. Server může odděleně vypnout RSVP a celé widgetové rozhraní. Při odmítnutí přístupu klient smaže soukromou cache. Už vykreslený snímek plochy zmizí při dalším běhu klienta, případně po odebrání widgetu.

## Distribuce, aktualizace a provoz

- **iPhone** — odkaz z KIS na Scriptable, poté „Stáhnout KIS widget“, import vydaného skriptu, otevření „Připojit KIS“, výběr Scriptable widgetu v galerii plochy a přiřazení skriptu. Prověřit sdílený export a import ze Safari/Souborů s iCloudem i bez něj. Oficiální URL schéma nabízí `/add`, `/open` a `/run`. Dokumentace neuvádí vzdálený import konkrétního souboru jedním odkazem z webu. Záloha je vytvořit skript přes `/add` a jednou vložit připravený zdroj, bez kopírování tajemství. Parametr Scriptable je nutný pouze při volbě dalšího režimu nebo instance. Pro běžnou instalaci nabídnout výchozí režim a krátký ilustrovaný postup. Český App Store uvádí 16+. U účtů dětí je dostupnost podle rodinných nastavení podmínkou pilotu, rodičovský telefon a autorizovaný mobilní web zůstávají dostupnou cestou. [Scriptable v App Store](https://apps.apple.com/cz/app/scriptable/id1405459188), [Soubory](https://scriptable.app/docs/reference/filemanager/), [schéma Scriptable](https://scriptable.app/docs/reference/urlscheme/), [přidání widgetu podle Apple](https://support.apple.com/en-us/118610).
- **Android** — podepsaný APK z HTTPS stránky KIS, zveřejněná verze, otisk SHA-256 a stejný klubový podpis pro aktualizace. Android může vyžádat jednorázové povolení instalace z konkrétního prohlížeče nebo správce souborů. APK nahrát až po ověření podpisu a testu instalace i aktualizace. Podmínky distribuce ověřit před vydáním. [Distribuce z webu](https://developer.android.com/distribute/marketing-tools/alternative-distribution), [ověřování vývojářů mimo obchod](https://developer.android.com/developer-verification).
- **Aktualizace** — server vrací data a dostupné funkce přes stabilní `v1`. Změny popisků a dostupnosti plynou ze serveru, klient respektuje podporované volby. Na iOS držet malý stabilní skript s vydáváním označených verzí na doméně KIS a upozorněním na nutnou aktualizaci. Ověřit výměnu skriptu při zachování párování, jména a existujících widgetů. Při významné změně uživatel potvrdí aktualizaci skriptu. Provozní skript nespouští stažený programový kód. Android aktualizuje APK ze stejné stránky KIS.
- **Obnova obsahu** — výchozí návrh požádat o periodické načtení přibližně po 30–60 minutách a aktualizovat po zápisu nebo ruční obnově. Interval doladit podle měření obou systémů a serverové zátěže. Zobrazit čas posledního úspěšného načtení, odlišit offline stav a po omezené době soukromý obsah skrýt. Při krátké nedostupnosti podržet poslední dostupný stav. Při návratu ověřit platnost profilu. Sdílené cache a analytika neukládají soukromé odpovědi.

## Etapy a přejímka

| Etapa po odsouhlasení | Výsledek a podmínka pokračování |
| --- | --- |
| 0. Technický prototyp se smyšlenými daty | Skutečný iPhone s aktuálním Scriptable, druhé zařízení na nejnižší podporované verzi, Android alespoň na dvou launcherech a s různými rozměry. Prokázat čtení a zápis jedním klepnutím, aktualizaci textu, funkční detail a náhradní postup. Změřit počet kroků a čas od čerstvé instalace s iCloudem i bez něj a bez vypnutí bezpečnostních nastavení. Prověřit možnost instalace pod rodinným účtem. Porovnat Riki po dodání přesného odkazu. |
| 1. Čtecí vrstva a spárování | Jeden KIS zdroj, dvě identity, jedna instalace s více widgety. Ověřit dvě děti a dva přihlášené účty, zrušené vazby, platnost členství v den termínu, vyloučené soukromé skupiny, souběh více soupisek, stavy a viditelnost akcí, vypršení a opakování párování, odvolání zařízení, přesný přechod na web po přihlášení. Srovnat výsledky webu s JSON. |
| 2. Změny účasti | KIS web i oba klienti přebírají stejný výsledek Budu/Nebudu. Ověřit zachování existující poznámky, platnost před/po začátku v klubové zóně, finance a omluvu, náhradu, souběžnou změnu na webu, dvojklik, timeout po dokončeném zápisu, zamítnutí bez oprávnění, přesun a zrušení lekce. Pro „Nevím“ ověřit zvolenou doménovou změnu preventivně na všech čteních, exportech a náhradách před jejím zapnutím. |
| 3. Zprávy a rozměry | Ověřit zobrazení na třech velikostech, CZ popisky, barvy a přístupnost, dlouhé názvy, prázdný seznam a starou cache. Oznámení cílené na osobu či skupinu otevře správný přihlášený detail a zcela se skryje ostatním. Pokud se přidá přečtení, prokázat shodu s webem a ověřit, že obnovení nic neoznačí. |
| 4. Klubový pilot | Malá skupina dobrovolníků s rodičovskou a sportovní identitou, zařízení obou platforem. Instalace podle návodu, běžné změny ve schváleném testovacím kontextu, odvolání ztraceného zařízení, upgrade skriptu a aplikace, pomoc při chybě. Samostatně zapsat technické ověření, schválení vydání, aktivaci a lidskou přejímku. |

Přejímka na telefonech ověří instalaci, párování, rychlou změnu stavu a výchozí rozložení. Ověřit zobrazení zpráv podle skutečných dětských a rodičovských účtů a instalaci i aktualizaci stejnojmenného podepsaného APK z KIS.

## Výsledky této etapy

- **PASS · čtecí audit** — aktuální `origin/main` `13fd4776`, zdroje KIS výše, dostupné stromy Riki podle inventury a primární dokumentace Scriptable/Apple/Android k 12. 12. 2026.
- **PASS · dokumentace** — `php tools/check-current-docs.php`, kontrola 21 místních odkazů konceptu, `git diff --check` a `git diff --cached --check`.
- **NOT RUN · Riki na cílovém zařízení, nový klient a runtime** — přesný zdroj obdobné funkce Riki se nepodařilo určit. Interaktivita je doložena dokumentací. Export/import, obnovy, podpora pro rodinné účty, Keychain při akci a UX na skutečném zařízení čekají na schválený prototyp.
- **NOT RUN · implementace, merge, vydání, aktivace a klubová přejímka** — předání pouze konceptu k revizi. Stav provozu se vede v [CURRENT](CURRENT_STATE.md).

## Implementace a příprava pilotu

- Webový vstup pro rodiče i sportovce je [Widgety KIS](../booking/widgety.php). Server používá [migraci zařízení](../migrations/20261212120000_kis_widget_devices.php) a [verzi 1 widgetového API](../booking/widget_api.php). Pro iPhone je zvlášť dostupný [skript Scriptable](../assets/widgets/ios/KIS-Widget.js). Oba klienti v sestavení očekávají doménu KIS.
- Android používá Java, AppWidget, RemoteViews a JobScheduler. Každý widget má samostatnou volbu profilu, režimu a počtu řádků. V Scriptable je výchozí profil 1, další instance může mít parametr `calendar,5,3,2` pro druhé spárování. Režimy jsou `calendar`, `messages` a `overview`. Na střední a velké ploše má ovládání nejbližší trénink.
- Oba klienti spustí párovací požadavek s platností 10 minut. Uživatel v prohlížeči zadá šestimístný kód z telefonu, ověří účet, zvolí profil a rozsah, schválí a dokončí párování v klientu. Klient už drží doklad, který je použitelný pro data až po jednorázovém schválení. URL nese identifikátor schvalovací stránky, platí omezení žádostí a pokusů. Platnost přístupu je 90 dní s možností odvolání. Přístup je vázaný na aktuální verzi relace, zařízení a schválený profil.
- Budu/Nebudu/Nevím používají společnou službu. „Nevím“ ještě nikoho nepřihlásí a nezaloží nárok. Přechod z „Nebudu“ na „Nevím“ je zamítnut, pokud už je evidovaná omluva pro náhradu. Rychlá odpověď zachová poznámku. Očekávanou revizi termínu a odpovědi porovnává server v transakci. Shodný opakovaný stav nemá druhý zápis, starý opačný stav se zamítne. Přihlášky na závody řeší web, stav přečtení členských zpráv se zatím neeviduje.
- Od kořene repozitáře sestavit Android příkazem `mobile/android/gradlew -p mobile/android assembleDebug assembleRelease lintDebug`, na Windows `mobile\android\gradlew.bat -p mobile/android assembleDebug assembleRelease lintDebug`. Požadavkem je JDK 17+ a Android SDK 35. Minimum telefonu je Android 8 (API 26). Výstup `mobile/android/app/build/outputs/apk/` obsahuje lokální debug APK s odděleným ID a nepodepsaný distribuční APK. Při novém vydání zvednout `versionCode`.
- Správce vydání podepíše připravený release APK klubovým klíčem pomocí `apksigner sign`, ověří `apksigner verify --print-certs`, spočítá SHA-256 a uloží soubor mimo webroot. Klíč, balíčky a hesla patří mimo Git. Nasazení očekává `KIS_WIDGET_APK_PATH`, `KIS_WIDGET_APK_SHA256` a `KIS_WIDGET_APK_VERSION`. Při stahování KIS porovná obsah s nakonfigurovaným hashem. Běžné aktualizace podepsat stejným klíčem.
- KIS rozhraní k pilotu aktivuje `KIS_WIDGET_ENABLED=1`. Přímý zápis přes widget se spravuje zvlášť pomocí `KIS_WIDGET_RSVP_ENABLED=1`. Pro zápis chce KIS potvrzený rozsah při spárování telefonu. Před nasazením a aktivací doložit migraci, zápis i odvolání a povolit pouze schválený pilot. Webová stránka zobrazí Android odkaz až po přidání balíčku.

## Ověření implementace 12. 12. 2026

| Výsledek | Důkaz a rozsah |
| --- | --- |
| PASS · PHP cílené kontroly | 67 testů a 7 320 tvrzení pokrylo migrace, schéma a zálohu, anonymní ochrany, styky veřejných stránek, RSVP a plánovač. Statická analýza PHPStan a styl prošly. |
| PASS s omezením · širší běh PHPUnit | Windows, PHP 8.2.12, celkem 2 649 testů, 62 319 tvrzení, 8 přeskočených. Tři starší testy TrainingBot byly z běhu vyjmuty po potvrzení místní nepodpory unixových práv, symlinku a /dev/null. |
| PASS · HTTP v izolaci | 13 kontrol se stavovým fixture SQLite. Zahrnuto odmítnutí bez přístupu a vadného formátu, párovací žádost bez tajemství v URL, zákaz čtení před schválením, schválení s CSRF, zobrazení autorizovaných položek, zápis Nevím, konflikt staré verze, skrytí cizí zprávy a odvolání. |
| PASS · Android 35 | Gradle Wrapper, sestavení debug i release a lint. V emulátoru instalace aktualizovaného APK, konfigurace v galerii launcheru, uložení a vykreslení na ploše. První běh odkryl chybějící oprávnění síťově podmíněného plánování. Po doplnění oprávnění proběhl opakovaný test bez pádu a je registrována periodická úloha. |
| PASS · iOS simulace skriptu | Osm scénářů s lokální náhradou rozhraní Scriptable. Zobrazení, malá velikost, Nevím, staré tlačítko po výměně profilu, režim offline, odvolání a druhý profil. Simulace neověřuje běh v oficiální aplikaci. |
| PASS · dokumentace a veřejné přihlášení | `php tools/check-current-docs.php`, kontrola whitespace a `PublicAccountAssetsSourceContract.php`. Změněné přihlašovací cesty zachovávají kontrolované lokální návraty a existující přípravu webových aktiv. |
| NOT RUN před vydáním · klubová přejímka a distribuce | Fyzický Android/iPhone, import Scriptable, přímá akce na iPhonu, distribuce APK a produkční aktivace. Aktuální stav uvádí [produkční výsledek](#produkční-výsledek). |

## Schválený produkční pilot

Vlastník 12. 12. 2026 schválil produkční vydání obou klientů k vlastnímu testu. Nejprve opravit čtyři kontroly MariaDB (HTML rodinného přehledu při vypnutých widgetech a schématická očekávání výkonových porovnání). Po kontrolách sloučit widgety, nasadit přes chráněný workflow s vypnutými nesouvisejícími vstupy a ověřit migraci. První Android APK podepsat samostatným klíčem balíčku KIS. Klíč a jeho heslo zůstávají v chráněném úložišti vlastníka mimo Git a hosting.

Samostatný chráněný krok zveřejní ověřený APK pro přihlášené uživatele a aktivuje párování, čtení a volitelný zápis účasti v rozsahu schváleném jednotlivým uživatelem. Ověřit skript přes veřejný HTTPS GET, vyžádání přihlášení u instalace, dostupnost API a podpis i SHA-256 APK. Produkční zápis účasti provede vlastník sám na telefonech.

- Podepsaný pilotní balíček 0.1.0, cz.kovopraha.kis.widgets. APK SHA-256 4853c0122df25bc52230a6f3e4ab12e8714046978a7a82291b600a75e97fb2cf, certifikát SHA-256 895469fb6e8d937b21b502e304e8b0e2fd361fb18447cd8d6e92cfd020b49841. Po ověření podpisu a názvu je balíček připravený v chráněném vstupu workflow. Při dalším sestavení použít původní klíč pod účtem správce vydání; před širší distribucí potvrdit předání zálohy podpisového klíče a obnovitelnost.

- PASS · [PR #614](https://github.com/KovoPraha/evidenceTreninku/pull/614) prošel 27 kontrolami a byl sloučen jako `3165ac069cfd89027770adf0fbc292fb53c4b7d1`. [Produkční vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48980947970) prošlo včetně migrace a HTTP smoke testu. Soubor pro iPhone je dostupný přes HTTPS.
- FAIL · [První pokus o aktivaci](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48981425888) ověřil SHA-256 APK a zastavil se v předsunuté kontrole před připojením k hostingu. Výpis nástroje `apksigner` z Android Build Tools 37.0.0 má změněné označení otisku certifikátu. Oprava používá vydání 35.0.0 ověřené při podpisu. Další krok je opakování aktivace po kontrolách a sloučení opravy. [Dokumentace apksigner](https://developer.android.com/tools/apksigner).
- Dočasný soubor při atomické výměně konfigurace má název začínající tečkou. Webserver tyto soubory blokuje podle kořenového `.htaccess`, zatímco soubor zůstává na stejném souborovém systému jako cílová konfigurace.

## Produkční výsledek

| Ověření | Stav a důkaz |
| --- | --- |
| Produkční web a migrace | PASS. Webové vydání `3165ac06` prošlo testy, ověřením zálohy, migrací a HTTP smoke testem. [Nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48980947970). |
| Aktivace distribuce, párování a účasti | PASS 12. 12. 2026 v 15:09 SEČ. Oprava [PR #616](https://github.com/KovoPraha/evidenceTreninku/pull/616) sloučena jako `8124a4b6`. Workflow ověřil podpis a identitu balíčku Android, SHA-256 obou klientů a čitelnost schématu produkční databáze. Provedl ověřenou zálohu a atomickou výměnu nastavení s `KIS_WIDGET_ENABLED` a `KIS_WIDGET_RSVP_ENABLED` a potvrdil SHA-256 souboru APK v soukromém úložišti. [Aktivace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48983689097). |
| Veřejné HTTPS po aktivaci | PASS. Skript pro iPhone odpověděl HTTP 200 a stažené bajty odpovídaly hlavní větvi, SHA-256 `60223449eb6512cb28aee23c3776df8b50112f016b928c8a357a99ef9d9a4e0e`. API přehledu bez tokenu vrátilo HTTP 401 s chybou JSON. Instalační stránka i odkaz na APK bez relace vrátily HTTP 303 na členské přihlášení s návratem na instalaci. [Skript](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js), [instalace](https://kis.kovopraha.cz/booking/widgety.php). |
| Přejímka na zařízeních | NOT RUN. Stažení APK s přihlášeným účtem, instalace na vlastním Androidu, import do Scriptable na iPhonu, autorizovaná data a zápis účasti v produkci čekají na vlastníka. Produkční účast během vydání nikdo jménem vlastníka neměnil. |

### Postup přejímky

Vlastník požádal o podklad pro testery dostupný v repozitáři. Vývoj KIS předá v PR #618 [instalaci a testovací scénáře](TESTER_KIS_WIDGETY_2026-12-12.md) s očekávanými výsledky a šablonou hlášení. Výsledky skutečných telefonů se doplní až po provedení testů.

## Návod přímo v KIS

Vlastník požádal o návod na produkčním webu. Vývoj KIS rozšíří existující instalační sekci na [stránce Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php) dostupné po přihlášení. Na stejné stránce zůstanou tlačítka ke stažení. Stručné kroky mají vysvětlit instalaci na Androidu a iPhonu, společné párování, přidání na plochu a první použití.

Změna navazuje na doklad vydání ve větvi `codex/kis-widget-production-verification-20261212` v izolovaném worktree. Akceptace zahrnuje vykreslení obou postupů v přihlášeném stavu, zachování instalačních odkazů a nasazení na produkci. Fyzická přejímka klientů pokračuje podle výše uvedeného postupu.

- PASS · Izolované HTTP se syntetickým přihlášením a databází SQLite. Stránka vykreslila oba návody i jejich odkazy. Se zapnutým stahováním prošel ověřený přenos podepsaného APK, po odebrání konfigurace balíčku se zobrazila informace o nedostupnosti a postup pro iPhone zůstal dostupný. Před přihlášením stahování vrací 303 na přihlášení.
- Názvy ovládacích prvků byly ověřeny v Android klientu a ve skriptu KIS. Postup galerie widgetů vychází z návodů [Apple](https://support.apple.com/cs-cz/118610) a [Google pro Pixel](https://support.google.com/pixelphone/answer/2781850?hl=cs-cz).
- PASS · Chrome přes Playwright, vykreslená přihlášená stránka v izolaci. Při šířkách 320 a 390 px jsou postupy pod sebou, při 1 280 px vedle sebe. Bez vodorovného přesahu. Dva cílené testy widgetu v PHPUnit prošly (29 tvrzení).
- PASS · [PR #617](https://github.com/KovoPraha/evidenceTreninku/pull/617) prošel 11 kontrolami a byl sloučen jako `ef0c8e904db749df8b5a3db17e9e8368e92f2000`. [Produkční vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48986912866) potvrdilo synchronizaci souboru `booking/widgety.php` do webrootu a HTTP smoke test.
- PASS · Po vydání vrací stránka i odkaz na APK bez relace přesměrování 303 na dostupné přihlášení, API vrací 401 a skript pro iPhone HTTP 200 s původním SHA-256. Přihlášené vykreslení bylo ověřeno v izolaci. Fyzická přejímka klientů zůstává otevřená. [Návod v KIS](https://kis.kovopraha.cz/booking/widgety.php#instalace).
