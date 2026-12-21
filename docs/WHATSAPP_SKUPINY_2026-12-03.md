# Skupiny WhatsApp pro sportovce a rodiče

**WA-ROSTER-01 · NASAZENO · 3. 12. 2026.** Vlastník schválil realizaci první verze se zadáním odkazu, oběma profily a soupiskou účastníků. Větev `codex/whatsapp-roster-plan-20261203`, základ `b22bdf35`, worktree `C:/Users/Marek/Documents/Codex/evidencePavel-whatsapp-roster-plan`. [Registr práce](WORK_PLAN_CURRENT.md#wa-roster-01)

## Oprava detailu soustředění

WA-CAMP-FIX-01 · Vlastník schválil opravu obou odchylek, opakování přejímky a vydání. Vývoj KIS, větev `codex/whatsapp-camp-detail-fix-20261204`, worktree evidencePavel-whatsapp-roster-plan. Sportovní účet smí vidět akci své soupisky podle identity ze session a členství k datu akce. Detail musí nabídnout odkaz i rozbalitelný QR ke konkrétní autorizované skupině. Přejímka zopakuje veřejné i soupiskové soustředění před a po potvrzení účasti a kontrolu cizí osoby.

**Opakovaná přejímka před vydáním PASS.** Ve stejné izolované instalaci PHP/SQLite jako při reprodukci rodič přes skutečný formulář přihlásil dítě na veřejné i soupiskové soustředění. Obě účasti byly potvrzeny. Sportovec způsobilý k účasti viděl cílený detail už před přihlášením, pozvánku až po potvrzení. Pro obě role a obě akce byl odkaz i rozbalitelný QR přímo na kartě dané akce. Kontrola následovala HTML cesty z detailu, ověřila přesný cíl přesměrování 302 a dekódovala SVG pomocí ZXing. Všechny čtyři dvojice vedly na shodnou testovací adresu. Rodina bez účasti a sportovec z jiné soupisky žádnou pozvánku nezískali. Soupiskové soustředění se cizímu sportovci nezobrazilo. Cílené PHPUnit 28 testů / 194 tvrzení PASS. Testovací adresa byla syntetická, vstup do živé skupiny WhatsApp nebyl předmětem tohoto běhu.

**Nasazeno 4. 12. 2026.** [PR #589](https://github.com/KovoPraha/evidenceTreninku/pull/589) prošel všemi 11 kontrolami a byl sloučen do `main` jako `4f619b8b`. Chráněné [produkční nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47434142677) na tomto commitu dokončilo ověřenou zálohu, migrace, aktivaci a HTTP smoke test. Následná čtecí kontrola produkce vrátila HTTP 200 na klubovém kalendáři a HTTP 403 s `private, no-store` na všech čtyřech anonymních požadavcích na odkaz a QR v kontextu rodiče a sportovce. Přihlášené role a dekódování QR jsou ověřené na testovacích soustředěních popsaných výše. Vstup do živé skupiny WhatsApp zůstává neověřený.

## Přejímka skupiny soustředění

WA-CAMP-UAT-01, 4. 12. 2026. Vlastník požaduje ověřit účast, zobrazení skupiny přímo v detailu a obě cesty do WhatsAppu. Vývoj KIS ověří nasazený kód na izolované skupině s rodičovskou vazbou a sportovním účtem, před a po potvrzení účasti. Kontrola zahrne skutečný cíl přesměrování a dekódování obrázku QR. V produkční administraci zatím není evidovaná skupina. Pro ověření platnosti pozvánky v samotném WhatsAppu je potřeba pozvánka testovací skupiny. Větev `codex/whatsapp-camp-acceptance-20261204`, worktree evidencePavel-whatsapp-roster-plan.

**Výsledek nad produkční verzí `2657c855`: ČÁSTEČNĚ / dvě odchylky.** V izolovaném PHP serveru se SQLite jsme otevřeli skutečnou stránku `booking/klubovy_kalendar.php?zobrazeni=register` a pro dvě budoucí bezplatná soustředění použili její formulář s CSRF a souhlasem. Rodič přihlásil dítě, které je členem cílové soupisky. Databáze potvrdila obě registrace. Každá akce měla svoji zveřejněnou testovací skupinu pro obě publika, vázanou na potvrzenou účast. Oddělené syntetické relace použily aplikační identity rodiče, dítěte a cizí rodiny. Identita byla ověřena při požadavku, zadávání hesla součástí tohoto testu nebylo.

| Po potvrzení účasti | Detail v klubovém kalendáři rodiče | Detail v klubovém kalendáři sportovce |
| --- | --- | --- |
| Veřejné soustředění | Skupina a odkaz PASS | Skupina a odkaz PASS |
| Soustředění pro vybranou soupisku | Skupina a odkaz PASS | FAIL. Kalendář akci sportovci vůbec nezobrazil. |
| Zobrazení QR přímo z detailu | FAIL u obou akcí | FAIL u veřejné akce; u neveřejné nebyl dostupný detail |

Před registrací odkaz chyběl u obou rolí. Po registraci vracely odkazy z dostupných detailů 302 na přesnou testovací adresu příslušné skupiny. Pro oba účty a obě skupiny jsme samostatně vykreslili produkční komponentu profilové karty a následovali její odkaz a zdroj QR. SVG bylo vráceno s HTTP 200; nezávislý dekodér ZXing po rasterizaci přečetl ve všech čtyřech případech přesně adresu v přesměrování. Cizí rodina v detailu odkaz neviděla, přímá cesta i QR pro ni vrátily 403.

**Příčiny a rozsah.** [Členský kalendář](../booking/klubovy_kalendar.php) předává pro výběr viditelných akcí pouze ID rodinného účtu. [Vykreslení odkazu v detailu](../includes/roster_whatsapp.php) vytváří pro skupinu odkaz do WhatsAppu, ovládání QR obsahuje profilová karta. Technická zkouška tak reprodukuje dvě různé překážky. Testovací adresa byla syntetická. Živý přechod do konkrétní skupiny ve WhatsAppu a fyzické načtení telefonem NOT RUN. Produkční administrace při kontrole se všemi filtry ukazovala prázdný seznam. Další krok je doplnit viditelnost pro oprávněného sportovce a QR do detailu a zopakovat průchod s platnou testovací pozvánkou.

## Odkaz v hlavním menu

WA-MENU-01, 4. 12. 2026. Vlastník nahlásil chybějící odkaz po přihlášení na pracovní pozici. Odkaz je registrovaný u registráře, hlavní menu i rozcestník ho ale filtrují do pokročilých agend. Vývoj KIS na větvi `codex/whatsapp-admin-menu-20261204` doplní pozvánky mezi hlavní trasy registráře. Akceptace vyžaduje viditelný odkaz ve skupině KIS a soupisky, jediný výskyt v menu a dosavadní omezení přístupu. Závislostí je sdílený registr pracovních pozic. Další krok je ověření horní navigace a cílové stránky.

Před úpravou regresní test ověřil chybějící trasu registráře (FAIL). Po doplnění hlavní trasy prošly testy pracovních pozic a skupin WhatsApp, 20 testů a 2412 tvrzení.

Přihlášený syntetický registrář na místní MariaDB otevřel skutečný pracovní rozcestník. Odkaz byl jednou v horním menu, jednou přímo v boční nabídce a jednou v hlavní části rozcestníku, vždy mimo sbalené nástroje. Přechod z menu na formulář správy vrátil HTTP 200. [PR #583](https://github.com/KovoPraha/evidenceTreninku/pull/583).

**Produkční ověření 4. 12. 2026.** [PR #583](https://github.com/KovoPraha/evidenceTreninku/pull/583) po 11/11 úspěšných kontrolách začleněn jako `2657c855`. Chráněné [nasazení 47421125382](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47421125382) na stejném SHA uspělo. Před obnovením byl ve stávající relaci registráře v boční nabídce vidět jen odkaz na soupisky. Po obnovení se v sekci KIS a soupisky přímo objevily Skupiny WhatsApp v boční nabídce i jako samostatná karta rozcestníku. Kliknutí v boční nabídce otevřelo stránku Skupiny WhatsApp s odkazem Přidat skupinu. Ověření bylo čtecí. Přihlášený klubový pilot rodiny a sportovce zůstává samostatný.

## Společné vydání s TV

Vlastník 3. 12. 2026 schválil sloučení a produkční nasazení s druhým vláknem. [PR #576](https://github.com/KovoPraha/evidenceTreninku/pull/576) prošel 11 kontrolami a je v hlavní větvi jako `fe2d4509`. Po začlenění [TV změn #575](https://github.com/KovoPraha/evidenceTreninku/pull/575) spustí správce TV vydání jeden společný chráněný deploy. Vlákno WhatsApp ověří dokončení migrace, dostupnost aplikace a anonymní přístup k administraci, odkazu a QR. Další krok klubu je přihlášená přejímka přes testovací skupinu.

**Výsledek 3. 12. 2026.** [společné vydání 47143231226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47143231226) na `0edd9635` SUCCESS. Workflow ověřil zálohu před migracemi, migrace hlásí `current=true`, `pending=[]`. Ověření dosavadních variabilních symbolů, aktivace a HTTP smoke prošly. Produkční index vrátil 200, správa skupin 302 na přihlášení. Bez přihlášení vrátil odkaz i QR pro obě publika 403, bez cílového URL, s privátní cache a zákazem ukládání.

**Oprava po produkční kontrole.** Produkční Apache přepsal aplikační hlavičku pozvánky na `strict-origin-when-cross-origin`. Výjimka v kořenovém `.htaccess` pro soubor `whatsapp_pozvanka.php` nastavuje jedinou hodnotu `no-referrer`. Lokální Apache se skutečným konfiguračním souborem, syntetickým PHP přesměrováním a odmítnutím přístupu: HTTP 302 a 403 nesou jedinou hlavičku `no-referrer`, kontrolní stránka 200 zachovává `strict-origin-when-cross-origin` (3/3 PASS). Přihlášené produkční UAT a potvrzení členství ve WhatsAppu jsou otevřené.

**Ověření opravy na produkci.** [PR #578](https://github.com/KovoPraha/evidenceTreninku/pull/578) prošel 12/12 kontrolami včetně společné dokumentace TV a byl začleněn jako `40949e09`. [opravné vydání 47148111499](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47148111499) na tomto SHA úspěšně ověřilo zálohu, migrace, aktivaci a HTTP smoke. Opakované veřejné GET bez přihlášení potvrdily index 200, správu skupin 302 na `login.php` a pro rodinný i sportovní účet odkaz i QR 403. Všechny čtyři odpovědi nesly jedinou hodnotu `Referrer-Policy: no-referrer` a `Cache-Control: private, no-store`, bez přesměrování či pozvánky v těle. Veřejná TV `/tv/1` vrátila 200. Přihlášený klubový pilot NOT RUN.

## WA-ROSTER-02 · Skupina v detailu události

NASAZENO · 3. 12. 2026. Vlastník požaduje automatickou dostupnost skupiny po přihlášení a odkaz přímo u akce. Skupina může cílit přímo na potvrzené účastníky akce, volitelně jen na vybrané soupisky. Veřejná registrace dnes může proběhnout i bez soupisky. Při zobrazení odkazu se nadále kontroluje publikum za konkrétní osobu, účast, zrušení a platnost pozvánky. Akceptace zahrnuje dvě souběžné akce, oba typy účtů a vymizení odkazu po stornu. [PR #574](https://github.com/KovoPraha/evidenceTreninku/pull/574) byl sloučen do `main` jako `619cda9b`. Všech 11 kontrol prošlo na `4d74e377`. [kontroly](https://github.com/KovoPraha/evidenceTreninku/pull/574/checks). Dalším krokem je klubová přejímka.

Registrář zvolí „Všichni potvrzení účastníci vybrané akce“ a ponechá soupisky prázdné, nebo omezí účastníky vybranými soupiskami. Dosavadní skupiny s vybranými soupiskami zachovávají svůj dosah. Pozvánky jsou přímo u příslušné události v kalendáři, na kartách bezplatných i placených akcí, v mých přihláškách a u osobních událostí obou profilů. Stejná autorizace chrání kliknutí i QR.

Místní ověření PASS. Vykreslení skutečné šablony detailu kalendáře nad syntetickou SQLite se dvěma akcemi potvrdilo správnou skupinu u rodiče i účastníka mimo soupisku, žádný odkaz u druhé akce, u cizího účtu, anonymně a po stornu. Cílené PHPUnit 59 testů / 6270 tvrzení zahrnuje pokrytí čekací listiny, sourozenců a ochranu před nechtěným rozšířením skupiny vynecháním soupisek. Produkční vydání je doložené výše. Lidská přejímka NOT RUN.

## Implementace a ověření 3. 12. 2026

**Začleněno do hlavní větve přes [PR #574](https://github.com/KovoPraha/evidenceTreninku/pull/574).** Registrář v nové agendě vybírá soupisky a publikum, případně omezí skupinu na potvrzené účastníky vybrané akce. Karta uvádí kontaktní údaj, který vyplnil správce. Sportovní a rodičovský profil načítají aktuální skupiny. Otevření i QR znovu ověří práva. Rodinný přehled umožňuje filtrovat podle osoby. Vstupem je odkaz. Import screenshotu zůstává volitelným námětem.

- Nová migrace přidává skupiny, vazby na soupisky a audit. Zálohovací kontrakt zahrnuje všechny tři tabulky. Zápis skupiny, výměna přiřazení a audit mají společnou transakci a kontrolu verze.
- Potvrzená účast zahrnuje ručně potvrzeného účastníka i potvrzenou registraci. Při vazbě mezi oběma musí být potvrzené oba záznamy. Storno plánované účasti, zrušená či archivovaná akce vyloučí pozvánku. Uzavření přihlašování na stále platnou akci ji zachová.
- PASS na místní SQLite a MariaDB 10.4.32 se syntetickými daty. Ověřeno opakované spuštění migrace, zacílení v hierarchii, publikum za každou osobu a přepočet pozvánky. Automatizované scénáře jsou v [integračních testech](../tests/Integration/RosterWhatsappTest.php).
- Izolovaný HTTP test na MariaDB načetl přímou pozvánku a QR jako rodič i sportovec. Nezávislý dekodér přečetl z obou SVG přesně adresu odpovídající přesměrování. Obě cesty odmítly anonymní a cizí účet, odpovědi nesly privátní cache a přesměrování zakázalo referrer. Anonymní sweep celého stromu prošel s 268 chráněnými trasami.
- Registrář v izolovaném HTTP testu otevřel formulář, vybral soupisku, ověřil dosah, zveřejnil skupinu, otevřel uložený záznam a archivoval jej. Kontrola CSRF PASS. Cílené PHPUnit 7 testů / 133 tvrzení, PHPStan level 5, styl změněných PHP, Composer a kontrola dokumentace PASS. Linuxové kontroly implementace jsou u [commitu v PR #574](https://github.com/KovoPraha/evidenceTreninku/pull/574/checks).
- Na [běhu CI](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47122998196) prošlo plné PHPUnit a ověření záloh na MariaDB 10.3 i 11.4. Samostatný pokus o celý test zálohy na lokálním Windows skončil výpadkem testovacího serveru. CI odhalilo starou referenční podobu rodinného profilu a očekávaný počet migrací ve třech porovnáních výkonu. Reference nyní zahrnuje stejnou novou kartu a přesně tři tabulky v jedné migraci. Oba profily pro vykreslení využívají už ověřené osoby z právě načteného přehledu. Otevření pozvánky a QR nadále vyžaduje čerstvé ověření.
- Migrace a nasazení jsou doložené ve výsledku vydání výše. Dalším krokem je přihlášená klubová přejímka s pilotní skupinou.

## Původní návrh

Správce vytvoří skupinu ve WhatsAppu a zkopíruje pozvánku. V KIS otevře **Soupisky → Skupiny WhatsApp → Přidat skupinu**. Vyplní název a krátký účel (například „změny srazů při závodech“), vloží odkaz, zaškrtne jednu či více soupisek a příjemce **Sportovci**, **Rodiče** nebo obě volby. Určí, zda jde o týmovou skupinu, soustředění nebo jinou akci. Náhled ukáže výslednou kartu, zvolené soupisky včetně podskupin a počet různých oprávněných osob podle publika. Upozorní na prázdný výběr nebo nulový dosah. Zveřejnění vyžaduje platný odkaz, alespoň jednu soupisku a jedno publikum.

| Příklad | Nastavení | Kdo ji na profilu uvidí |
| --- | --- | --- |
| Závodní tým – příjezdy na závody | Závodní tým, sportovci | Sportovec v týmu, včetně člena platné podskupiny |
| Doprava na tréninky | Dvě soupisky, rodiče | Ověřený rodič dítěte alespoň v jedné z nich |
| Soustředění – odjezd a návrat | Soupiska účastníků soustředění, obě publika, datum konce | Účastník i jeho ověřený rodič po dobu platnosti |

V rodinném sportovním přehledu a v obrazovce **Můj sport** přibude oddíl **Moje skupiny WhatsApp**. Karta ukáže název, účel, koho se týká a u dočasné skupiny dokdy platí. Na telefonu vede **Otevřít ve WhatsAppu** na pozvánku, vedle je **Zobrazit QR kód** pro druhé zařízení. Přijetí pozvánky dokončí člověk ve WhatsAppu. U rodiny se dvěma dětmi ve stejné skupině stačí jedna karta s oběma jmény. Po přepnutí na jedno dítě se zobrazí jen jeho skupiny. Bez shody stačí „Momentálně pro vás není zveřejněna žádná skupina.“ Rodina nemusí mít WhatsApp, aby v KIS našla platný čas a místo. Změnu srazu má pořadatel aktualizovat také v detailu tréninku či akce.

## Kdo získá pozvánku

Všechny podmínky se musí sejít u **téže osoby**. Příklad: dospělý závodí za A a je rodičem dítěte v B. Vidí sportovní skupinu A a rodičovskou B. Rodičovské oprávnění k dítěti mu neotevře rodičovskou A ani sportovní B.

1. Aktivní ověřený veřejný účet s aktuálně schválenou vazbou `self` získá nabídku sportovce za sebe. Vazba `guardian` přidává rodičovské skupiny za konkrétní dítě. Samostatný sportovní přístup používá po kontrole platnosti pouze vlastní osobu a sportovní publikum.
2. Osoba musí dnes patřit alespoň do jedné z vybraných aktivních soupisek. Navrhujeme převzít klubové pravidlo včetně aktuálních potomků, platnosti hierarchie a posledního dne členství včetně. V administraci je tento dosah viditelný ještě před zveřejněním. Shody přes více týmů se sloučí.
3. Skupina musí být zveřejněná a v období zobrazení podle Europe/Prague. Začátek i konec jsou včetně. U celoroční skupiny lze konec vynechat, u soustředění či akce ho správce zadá. Archivace ji skryje ihned, konec intervalu automaticky při příštím načtení.
4. Odvolání rodinné vazby či sportovního účtu, přestup nebo konec platnosti se promítne i při novém otevření odkazu či QR v KIS. Již získanou pozvánku lze přeposlat. Při úniku ji správce obnoví ve WhatsAppu a v KIS vymění. Odebrání člověka ze samotného chatu provádí správce skupiny ve WhatsAppu. [Nápověda WhatsApp k pozvánkám a jejich obnově](https://faq.whatsapp.com/3242937609289432/)

## Pozvánka, QR a správa v čase

- **Jeden zdroj.** QR kóduje text odkazu a kdokoli jej může přečíst. KIS uloží jeden aktuální odkaz na pozvánku. Tlačítko i QR vždy použijí tutéž hodnotu. Existující lokální knihovna umožní vytvořit QR na požádání bez předání pozvánky jiné službě. Při nedostupnosti obrázku zůstane funkční textové tlačítko.
- **Screenshot jako volitelný vstup.** První verzi pokryje vložení odkazu. Pokud správci v praxi dostávají jen screenshoty, lze doplnit výběr obrázku, místní přečtení QR v prohlížeči a potvrzení nalezeného odkazu stejným formulářem. Obrázek může obsahovat jména, notifikace nebo více kódů. Po výběru jedné platné pozvánky se zahodí. Při nečitelném kódu formulář vyžádá odkaz. Tím odpadá galerie screenshotů i ruční výměna obrázků.
- **Správa.** Seznam podle soupisky, publika a stavu. U skupiny lze upravit přiřazení, nahradit pozvánku, předčasně skrýt či archivovat záznam. Stavy koncept, zveřejněná a archivovaná doplní odvozené štítky „naplánovaná“ a „po skončení“. Po výměně odkazu se QR obnoví ze stejného záznamu. Správce eviduje odpovědnou osobu pro vyřešení nefunkční pozvánky. Rodina uvidí kontakt přes KIS.
- **Rozsah klubové komunikace.** Před otevřením zobrazit krátkou informaci, že jde o externí skupinu a účast je dobrovolná. Před pilotem klub určí, pro které dětské kategorie zveřejní skupiny sportovcům a kdo moderuje. U mladších kategorií může zvolit jen rodiče. V KIS se evidují pozvánky, jejich publikum a platnost. Kliknutí nevypovídá o členství v chatu.

## Jak odlišit tým od účastníků akce

V první verzi určuje publikum soupiska. Kategorie „Soustředění“ pomáhá orientaci. Jede-li jen část týmu, správce vybere samostatnou soupisku účastníků. Dokud taková soupiska neexistuje, pozvánka pro účastníky zůstane konceptem. Jde-li naopak o informace před přihlášením určené celému týmu, lze výslovně vybrat týmovou soupisku.

Další etapa může nabídnout přepínač **Jen potvrzení účastníci vybrané akce** a odkaz na detail akce. Když je přepínač zapnutý, viditelnost vyžaduje současně vhodnou soupisku **a** potvrzenou účast téže osoby. Zrušení přihlášky přístup odebere. Před realizací ověřit význam potvrzené plánované účasti, registrace, čekání na platbu a storna napříč bezplatnými i placenými akcemi. Samotné zobrazení akce ani rezervace kapacity nepotvrzuje účast. Rozhodnutí, zda klub potřebuje tento filtr hned v pilotu, závisí na tom, zda už vede samostatné soupisky soustředění.

## Technický rozsah pro implementaci

| Oblast | Návrh a návaznost na současný KIS |
| --- | --- |
| Rodinné a sportovní rozhraní | Napojit [rodinný přehled](../booking/sportovni_prehled.php) a [Můj sport](../booking/muj_sport.php) na společný výběr karet. U rodiny zachovat role každé osoby z `familyPortalAuthorizedPeople()`. U sportovního účtu převzít ověřenou identitu z `childAccessOverview()`. [Rodinné vazby](../includes/family_portal.php) |
| Soupisky | Opřít průnik o `kisRosterPersonTargetIds()` a stejná pravidla časových hranic jako `kisRosterEffectiveMemberIds()`. Vybrané cíle ověřovat vůči aktivním soupiskám i po archivaci týmu. Použít stávající výběr soupisek, jeho pracovní oprávnění ověřit v kontextu registráře. [Hierarchie](../includes/roster_hierarchy.php), [výběr](../includes/roster_target_selector.php), [časové členství](MEMBER_EVIDENCE_IMPLEMENTATION_2026-11-02.md#roster-history-01--výchozí-soupiska-a-historie-členství-21-11-2026) |
| Správa | Nová stránka ve správě soupisek s výslovným oprávněním v aktivní pracovní pozici. Pro první verzi navrhujeme registráře podle již existující správy komunikace. Vývoj registruje trasu i menu, ověří oprávnění při čtení i před zápisem, použije POST a CSRF. [Pracovní pozice](../includes/staff_workspaces.php), [současná komunikace se soupiskami](../roster_messages_admin.php) |
| Data | Nová tabulka skupin s názvem, účelem, typem, pozvánkou, dvěma příznaky publika, stavem, obdobím, odpovědným pracovníkem a verzí změny. Spojovací tabulka skupina–soupiska s cizími klíči, unikátní dvojicí a indexem podle soupisky. Uložení skupiny, přiřazení a auditu proběhne společně. Při souběžné editaci novější verzi zachovat a ukázat konflikt. Migraci zahrnout do zálohovacího kontraktu. |
| Ochrana pozvánky | Přijímat HTTPS skupinovou pozvánku na přesný host `chat.whatsapp.com`. Při vývoji ověřit běžný formát sdílení z telefonu, normalizovat jen doložené varianty. Bez načítání externího náhledu. Odkaz a QR vydávat po čerstvém vyhodnocení přístupu přes interní ID, soukromé odpovědi s `no-store`, externí přechod bez referreru. Audit nese aktéra, čas, ID a typ změny. Pozvánky vynechat z logů, analytiky, veřejného kalendáře, e-mailu a push notifikací. |
| QR a akce | V repozitáři již je `endroid/qr-code` a vzor lokálního vykreslení SVG. Použít knihovnu s textem pozvánky. Pro etapu automatických účastníků posoudit stávající zdroje účasti a storna. [Generování QR](../includes/shop_checkout.php), [registrace na akce](../includes/club_event_registration.php) |

## Etapy a přejímka

1. **Potvrdit rozsah pilotu.** Vlastník rozhodne o správci agendy, pravidlech pro mladší sportovce a potřebě automatického filtru účastníků od prvního dne. Výchozí návrh je registrář, ruční přiřazení soupisek, zadání odkazu a QR na profilu.
2. **Implementovat první verzi po schválení.** Migrace a audit, společná služba pro rozhodnutí o přístupu, administrace s náhledem a oba přihlášené profily. Ověřit více dětí i týmů v jednom účtu a počet databázových dotazů při běžné velikosti rodiny.
3. **Ověřit se syntetickou soupiskou a TEST skupinou.** Lidská přejímka pokryje správce, rodiče, sportovní účet, mobilní odkaz a načtení QR telefonem z monitoru. Pilotní zveřejnění pro skutečný tým je samostatné provozní rozhodnutí.
4. **Podle zkušeností klubu** přidat import QR ze screenshotu nebo automatické účastníky. Jako první rozšíření administrace nabízí smysl vstup „Skupiny WhatsApp“ přímo z detailu soupisky s předvyplněným cílem.

| Přejímací scénář | Očekávaný výsledek |
| --- | --- |
| Rodič, sportovec, obě publika, cizí osoba a účet v obou rolích | Každý dostane jen skupiny odpovídající jeho roli za konkrétní osobu, včetně přímého otevření karty a QR. |
| Dvě děti, dvě soupisky nebo dvě cesty hierarchií | Jedna karta za skupinu, správné vysvětlení pro rodinu i jednotlivé dítě. |
| Přestup, poslední den členství, začátek nové soupisky, odvolaná vazba a deaktivovaný účet | Viditelnost odpovídá skutečnému datu a živé autorizaci. Anonymní ani cizí požadavek nemá přístup k URL nebo QR. |
| Upravit, souběžně uložit, vyměnit pozvánku, archivovat, přejít přes konec období | Žádná částečná změna, odkaz a dekódovaný QR souhlasí po výměně, archivovaná i vypršelá skupina zmizí. |
| Účastník soustředění a jeho spoluhráč, který nejede | Při výběru soupisky účastníků vidí kartu pouze účastník a povolené publikum. Pro budoucí propojení s akcí tentýž test zopakovat po stornu. |
| Správce a pracovník bez pověření | Správce zvládne celý postup. Jiná pracovní pozice nemůže pozvánku číst ani měnit. |

**Stav při předání konceptu.** Čtecí mapování autorizace, soupisek, účasti a QR na návrhovém základu PASS. Výsledek následné realizace je uveden nahoře.

**Předání.** Dokumentace prošla místním `php tools/check-current-docs.php` a `git diff --cached --check` (PASS). Koncept je na GitHubu jako [pracovní PR #574](https://github.com/KovoPraha/evidenceTreninku/pull/574) k připomínkám.
