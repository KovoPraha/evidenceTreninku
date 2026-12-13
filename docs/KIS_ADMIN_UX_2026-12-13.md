# Jak zjednodušit administraci KIS

KIS-ADMIN-UX-01 · 13. 12. 2026 · KONCEPT · Analýza hotová, návrh k rozhodnutí.
Vlastník návrhu je vývoj KIS, o prioritách rozhoduje vlastník klubu.
[Registr](WORK_PLAN_CURRENT.md) · [Rozhodnutí](DECISION_LOG.md) · [Deník](EVENT_LOG.md).

Zadání pokrývá všechny pracovní pozice včetně správy systému. Oprávnění zahrnuje
analýzu a návrh. Aplikace, data, oprávnění i provoz zůstávají beze změny.
Větev `codex/kis-admin-ux-20261213`, worktree `kis-admin-ux-1213/evidencePavel`,
základ `origin/main` na `d5ef90ad`. Předání přes samostatný návrhový PR.

[Klikací ukázka](verification/kis-admin-ux-20261213/navrh.html) · [Mapa všech 153 položek s odkazy do kódu](verification/kis-admin-ux-20261213/mapa.md)

**Začal bych u karty člena.** Když sportovec volá, že nedostal odkaz na heslo, správce zná člověka a problém. Dnes musí vědět, která pracovní pozice má v nabídce správný přehled a co v něm znamená „před frontou“. Cílem je vybrat u člena **Prověřit obnovu hesla**, vidět výsledek i další krok a vrátit se na stejnou kartu.

Pro vyzkoušení otevřete soubor `navrh.html` v prohlížeči. Začněte u registráře, zvolte **Členové a další osoby → Prověřit obnovu hesla** a porovnejte **Odeslané** s **Bez e-mailu**. Pak zkuste do hledání napsat „zapomenuté heslo“. Přepínač vpravo ukazuje další pozice. Ukázka používá smyšlené příklady. Mimo poštu končí průchody vysvětlením cíle.

## 1. Kde se dnes ztratí e-mail

**Praktická cesta dnes.** Oprávněný pracovník může otevřít [Veškerou poštu](https://kis.kovopraha.cz/mail_admin.php) přímo. V nabídce pozice **Zákaznická péče a objednávky → Komunikace → Další nástroje → Ověření a obnova** vede na stejný cíl přesměrování. Pro seznam odeslaných použijte [stav sent](https://kis.kovopraha.cz/mail_admin.php?status=sent). Pro problém s heslem ponechte **Oblast i Stav na Všechny** a vyhledejte **Referenci** žádosti, případně **Přesný e-mail**. Filtr pouze na odeslané vyloučí právě ty případy, kdy zpráva nevznikla. Souběžné šetření případu i cesta přes rozcestník jsou doložené v [draft PR #619](https://github.com/KovoPraha/evidenceTreninku/pull/619). Na rozcestníku je pořadí **Další agendy a nástroje → Komunikace → Ověření a obnova**.

| Odkud správce vyrazí | Co tam najde | Co upravit |
|---|---|---|
| [Karta sportovce](../sportovec_karta.php), Stav člena | U samostatného přihlášení vede „Obnova hesla“ na veřejnou žádost. | Oddělit **Prověřit obnovu hesla** a **Otevřít formulář pro nové heslo**. Druhé tlačítko nesmí budit dojem, že zpráva už odešla. |
| Registrář → Členové | Sportovci, Účty a osoby a registrační texty. Historie pošty v nabídce chybí. | Do **Evidence členů** přidat **Historie e-mailů**. Na kartě a u účtu otevřít stejný pohled v rozsahu konkrétního případu. |
| [Starší navigace](../hlavicka.php) → E-shop | „Veškerá pošta“ je v alternativní větvi hlavičky. [Běžné menu](../includes/admin_shell.php) se skládá z aktivní pozice. | V názvech i návodech vycházet z nabídky pozice. Starý název zachovat jako vyhledávací výraz. |
| Zákaznická péče → Komunikace | [Ověření a obnova](../auth_mail_admin.php) přesměruje na [Veškerou poštu](../mail_admin.php). Vedlejší [Fronta e-mailů](../eshop_notifications_admin.php) řeší rezervace, čekací listiny a objednávky. | **Historie e-mailů** a **E-maily objednávek a rezervací**. Nad historií uvést pokryté druhy a odkaz na druhý přehled pro oprávněné. |
| Správce systému → [Stav komunikace](../club_communication_admin.php) | Počty a stáří zpráv podle front. Chybí výběr konkrétního adresáta. | **Stav odesílání podle front** ponechat v kontrole provozu, **Historii e-mailů** dát i k účtům. |

### Jak má vypadat prověření žádosti

1. **Vybrat účet.** U sportovce ukázat zvlášť vlastní přihlášení a ověřené vazby na rodiče. Kontakt v evidenci nemusí být příjemcem. [Obnova](../includes/password_reset.php) umí pracovat i s přihlašovacím jménem a doručením přes oprávněný účet. U sdílené adresy nespojovat historii celé rodiny jen podle e-mailu.
2. **Najít pokus.** V čele historie nabídnout „Vše“, „Obnova hesla“, „Odeslané“, „Bez e-mailu“ a v plné verzi také „Čekají“ a „Chyby“. Dnešní [dotaz](../includes/mail_admin_unified.php) rozlišuje zprávu v `auth` a žádost bez zprávy v `reset_request`. Nový filtr musí zahrnout obě větve a z první vybrat jen obnovy. Pro případ bez spolehlivé vazby vyžádat referenci. Prázdný výsledek popsat jako „V tomto rozsahu jsme žádost nenašli“.
3. **Vysvětlit výsledek.** Na prvním řádku čas, typ, maskovaný příjemce, stav a další krok. Referenci, počet pokusů a podrobnosti chyby rozbalit. Hledání a výsledky přesunout před dnešní první panel „Testovací skrytá kopie“.

| Co se stalo | Co má správce vidět a udělat |
|---|---|
| Žádost bez navázané zprávy | „E-mail nevznikl.“ Ukázat dostupný srozumitelný důvod a ověřit, zda člověk použil správný typ přihlášení. |
| Čeká nebo se zpracovává | „Čeká na odeslání“ nebo „Odesíláme“. Uvést čas příštího pokusu, pokud je znám. |
| Odeslání selhalo nebo je výsledek nejistý | Rozlišit chybu a nejasný výsledek. Nejasný pokus předat ke kontrole před opakováním. |
| Systém zaznamenal přijetí transportem | „Poštovní server zprávu přijal. Doručení do schránky není potvrzené.“ Ověřit příjemce a spam. |
| Zrušeno | Zobrazit zrušení, čas a případný důvod. Nesmí vypadat jako čekající zpráva. |

**Podmínka pro realizaci.** [Přehled](../mail_admin.php) dnes kombinuje čtení šesti front, opakování i kontrolní kopie. Cílová stránka má kontrolu `roleAtLeast('admin')`, vlastní záznam `mail_admin.php` v [registru pozic](../includes/staff_workspaces.php) chybí. Viditelnost odkazu a oprávnění k jednotlivým krokům jsou dvě různé otázky. Před přidáním zkratek vymezit serverově čtení pro konkrétní účet, vyhledání podle reference a odděleně právo opakovat nebo měnit kopie. Na kartě člena nenabízet BCC, obsah odkazu ani opakování. Předávat interní identifikátor s novou kontrolou práv, bez adresy v odkazu. Bez oprávnění nabídnout předání reference odpovědné pozici. Navázat na [AUTH-MAIL-05](identity-email-queue.md) a dokumentaci AUTH-MAIL-06 v #619.

## 2. Které vstupy sloučit a které ponechat

| Zjištění ve zdrojích | Doporučená změna |
|---|---|
| [Správa struktur soupisek](../kis_roster_settings_admin.php) při GET vrací 302 na [Skupiny a soupisky](../kis_roster_hierarchy_admin.php). Registrář má obě volby. | Vyřadit duplicitní položku z nabídky, starou adresu zachovat. Samostatné [Skupiny](../sprava_skupin.php) a [Podskupiny](../sprava_podskupin.php) používají jinou evidenci. Přesunout pod **Starší evidence a importy** a před případným rušením ověřit používání. |
| [Lidé a přístupy](../sprava_pracovnich_pozic.php) i [Pracovní účty](../sprava_treneru.php) vypisují pracovníky, mění jméno a umožňují změnu aktivního stavu přes stejnou službu. Změna role už vede odkazem z první stránky na druhou. | Jeden vstup **Pracovníci a oprávnění**, hledání člověka jen jednou. V detailu **Údaje účtu a heslo**, **Pracovní pozice**, **Úroveň účtu**, **Stav účtu**. Přidání účtu nad seznamem. Nejdřív sdílet stávající formuláře a odkazy, potom odstranit dvojí ovládání. |
| Zvláštní povolení baru mění stejná funkce na kartě pracovníka i v [oprávněních baru](../bar/permissions.php). Obsluha má obdobně nazvaný [zápis spotřeby](../bar/consumption.php). | U pracovníka **Povolit vlastní spotřebu baru**, u obsluhy **Zapsat vlastní spotřebu**. Zachovat seznam držitelů povolení jako filtr a jen jeden editor. |
| „Správce systému“ je pracovní pozice i nejvyšší úroveň. Vedle toho existují „Správce“ a „Administrátor“. | Zachovat názvy rolí na serveru. V hlavičce **Pracovní pozice – Správce systému**, u nejvyšší úrovně doplnit **Může přepínat všechny pozice**. U delegace **Pouze svěřené činnosti**. Před uložením ukázat, co přibude, co zmizí a zda se člověk musí přihlásit znovu. [Pravidla](KIS_SPRAVCE_SYSTEMU_2026-12-10.md). |
| [Moje skupiny](../moje_skupiny.php) ukazují historii tréninků, [Moje skupiny a soupisky](../moje_soupisky.php) aktuálně svěřené děti. | Použít **Historie tréninků skupin** a **Svěřené skupiny a soupisky**. První název už používá odkaz z druhé stránky. |
| „Komunikace trenérům“ otevírá [Komunikaci se členy](../odeslat_emaily.php), původní odesílání skončilo. Navazující zprávy soupisek patří registráři. | Přesunout do nápovědy jako **Jak předat zprávu registráři**. Nabídnout přepnutí jen uživateli s potřebnou pozicí. |
| [Účty a osoby](../eshop_identity_admin.php) umějí z žádosti zařadit do soupisky i vystavit předpis. Další zařazení nabízí [seznam sportovců](../sprava_sportovcu.php). | Při registraci zachovat průvodce **Ověřit vazbu → Zkontrolovat zařazení → Zkontrolovat předpis**. U každého kroku zobrazit hotový výsledek nebo konkrétní chybějící údaj. Pro existujícího člena otevřít tentýž krok z karty. Žádné automatické založení ani povinný předpis pro každého. |
| [Kroužky](../club_program_offers_admin.php) už mají „Vypsat nový kroužek“ a „Doplnit celý rok“. „Správa programů“ otevírá [dlouhodobé názvy](../club_program_settings_admin.php). | Nechat akce u nabídky. Popsat „Doplnit celý rok ke stávajícímu kroužku“. Změnu názvu a podmínky účasti rozlišit přímo v nabídce. |
| [Vrácení zboží](../shop_returns_admin.php), [vrácení peněz](../eshop_payments_admin.php) a [oprava dokladu](../accounting_adjustments_admin.php) mají blízké názvy a jiný důsledek. | U objednávky jedna osa případu s oddělenými stavy **Zboží**, **Peníze**, **Doklad**. U každého vlastník a odkaz podle oprávnění. Převzetí zboží nesmí působit jako potvrzení výplaty. |

## 3. Nabídka pro první pracovní den

[Postranní menu](../includes/admin_shell.php) rozbaluje „Další nástroje“ v každé skupině. [Rozcestník](../pracovni_pozice.php) používá společné „Další agendy a nástroje“. Přitom i skupina s jediným úkolem „Případy a odpovědnosti“ se skrývá pod dalším rozbalením.

**Navrhuji jeden seznam oblastí a vedle něj konkrétní úkoly.** Rozcestník i postranní nabídku skládat ze stejného zdroje, držet stejné pořadí a titulky. Aktivní oblast zůstane zvýrazněná. Po návratu z detailu zachovat hledání, stránku i výběr. Každá položka má jednu větu o výsledku. Provozní úkoly označit slovesem, pro přehledy použít jméno. Uložení má hlásit přesně provedený krok a co zbývá.

| Pozice | Dnes hlavní + další | Co by měl nováček najít jako první |
|---|---:|---|
| Registrář členů a KIS | 5 + 19 | Evidence členů, účty a historie e-mailů. Soupisky, zprávy i WhatsApp ve viditelné oblasti. |
| Správce systému | 3 + 8 | Pracovníci a oprávnění, historie e-mailů, dočasné heslo. Kontrola provozu a testování odděleně. |
| Trenér | 3 + 15 | Plán, zápis účasti a uzavření docházky. Vedle toho svěřené soupisky. Zachovat dnešní tréninky na rozcestníku. |
| Vedoucí sportu | 3 + 12 | Tréninky, přiřazení trenérů, lhůty a kontrola výkazů. |
| Koordinátor programů a sportovišť | 3 + 7 | Kroužek, jeho varianty, omluvy a náhrady. Rezervace a sportoviště zvlášť. |
| Správce katalogu e-shopu | 3 + 10 | Produkty, ceny a zásoby. Viditelně oddělit stavy variant od inventury i ceny pro soupisky od základních cen. |
| Zákaznická péče a objednávky | 1 + 12 | Objednávky, prodej, výdej a vrácení. Doprava a e-maily přístupné přímo z objednávky. |
| Hospodář a platby | 3 + 30 | Platby a párování, příspěvky, vratky, účetnictví, odměny, provoz a nastavení. Dnes je jen pod Platbami dalších 20 voleb. |
| Obsluha TV | 1 + 0 | Zachovat jeden vstup. Pojmenovat **Programy a termíny vysílání**. |
| Obsluha baru | 3 + 1 | Prodej, kasa na směně, zápis vlastní spotřeby a náhled nabídky. |
| Administrátor baru | 3 + 8 | Sklad a vyúčtování, sortiment, prodej na směně. Zachovat delegované odkazy. |

**Hledání úkolu** má prohledávat povolené názvy a synonyma bez diakritiky, například „vratka“, „zapomenuté heslo“, „soupiska“ i starý název. Oddělit od vyhledávání člověka. Při více pozicích nabídnout výslovné přepnutí jen do přidělené pozice s vysvětlením cíle. Přepnutí nesmí zahodit rozepsaný formulář. U samostatného účtu bez další pozice vysvětlit, komu se úkol předává. Ukázka modeluje jen aktivní pozici.

## 4. Pořadí a přejímka

1. **Nejdřív dohledání e-mailu a názvy.** Sladit s paralelní prací na poště, ověřit matici práv a vazeb, doplnit čtecí vstup z evidence. Sjednotit titulky, odstranit duplicitní položku soupisek, přesunout ukončené rozesílání a rozlišit typy vratek. Zachovat původní adresy a aktualizovat návody.
2. **Pak jeden pracovník a jedna karta člena.** Sjednotit přehledy účtů a stavové akce. Rozlišit osobu, přihlášení, zastupování, členství a soupisku. Potvrzení s důvodem, historie změn a kontrola posledního správce zůstávají. Ověřit i delegovaného správce bez nejvyššího oprávnění.
3. **Po zkoušce s lidmi rozšířit nabídku.** Pilot u registráře, hospodáře a zákaznické péče, pak ostatní pozice. Zavádět po pozicích s možností návratu ke starému menu. Vycházet z [mapy](verification/kis-admin-ux-20261213/mapa.md), průběžně kontrolovat přímé odkazy a počet chybných odbočení.

### Jak ověřit přínos bez nápovědy

Navrhuji pět nových pracovníků, dvě srovnatelné sady smyšlených případů a střídání pořadí starého a nového rozhraní. Dát vždy jen větu ze sloupce Zadání a správnou výchozí pozici. Měřit první volbu, čas do nalezení cíle, návraty a žádosti o pomoc. V ukázce lze ověřit orientaci a příklad pošty. Úplné formuláře a zákaz zápisů ověřovat až v izolovaném KIS.

| Zadání | Co má pracovník správně určit |
|---|---|
| Sportovci nepřišlo nové heslo. Zjistěte, co se stalo. | Od člena najde oba pokusy a vysvětlí rozdíl mezi žádostí bez zprávy a přijetím serverem. Nic neodešle. |
| Rodič potřebuje přístup k dítěti. | Otevře vazby účtu, nevytvoří druhou osobu a nezmění členství. |
| Trenér má vidět konkrétní děti. | Najde přidělení soupisek ve sportu. Nezvýší úroveň pracovního účtu. |
| K pololetím přibyla cena za celý rok. | U stávající nabídky najde doplnění roku. Nezaloží další kroužek. |
| Rodina zaplatila jednou částkou za dvě děti. | Najde rozdělení rodinné platby, nevystaví další předpis. |
| Zákazník vrátil dres. Je refundace hotová? | Odliší přijetí zboží od vrácení peněz a opravy dokladu. |
| Pracovník baru potřebuje povolení k vlastní spotřebě. | Rozliší udělení práva a zápis spotřeby. Delegovaný správce bez tohoto práva změnu neprovede. |

Navržený cíl pro každý úkol je alespoň 4 z 5 lidí bez pomoci do 60 sekund k odpovídajícímu místu, u hesla do 30 sekund od otevřené karty. Žádný nechtěný zápis ani zpřístupnění cizí historie. Oproti výchozí verzi porovnat medián času i chybné první volby. Jde o kritéria pro budoucí test.

## 5. Rozsah a ověření

Navazuje na [starší koncept C02](navrh-informacni-architektury.md), [přístupové role](ACCESS_OVERVIEW_2026-11-07.md), [mobilní audit](KIS_MOBILNI_AUDIT_2026-12-08.md) a [WhatsApp](WHATSAPP_SKUPINY_2026-12-03.md).

- **PASS, inventura kódu.** V PHP CLI načteny `staffPositionDefinitions()`, `staffPositionPrimaryMenuGroups($code, false)` a `staffPositionAdvancedMenuGroups($code, false)` s modelovou pracovní relací s nejvyšším oprávněním i bez něj. Pro všech 11 pozic celkem 31 hlavních a 122 dalších výskytů, 135 různých cest před přesměrováním. Jeden člověk vidí nabídku aktivní pozice. Delegovaný správce má 3 + 6, bez nastavení starších oprávnění a zvláštního povolení baru.
- **PASS, kontrola rozsahu.** Všech 246 cest registru vlastníků existuje. Mimo menu jsou i podřízené formuláře, exporty, obslužné adresy a starší odkazy. Zkontrolovány cíle položek, titulky, přesměrování a vybrané navazující formuláře včetně dvou kořenových stránek `*admin*.php` mimo registr, [pošty](../mail_admin.php) a [celoroční nabídky](../club_program_year_offer_admin.php). Počet sdílených cest sám o sobě neudává počet duplicitních akcí.
- **PASS, ukázka.** Playwright CLI v Chrome, šířky 360 a 1 280 px. Na obou 11 pozic, 38 oblastí a 151 voleb v návrhu, nabídky bez vodorovného přesahu. Člen → prověření hesla → dva pokusy → filtr bez zprávy, hledání čtyř výrazů včetně starých názvů a vysvětlení odeslaného e-mailu. Vizuálně zkontrolován desktop i mobilní šířka.
- **NOT RUN.** Přihlášená produkční kontrola, přejímka s lidmi, fyzický telefon, odeslání, změny dat, implementace v aplikaci, nasazení a aktivace. Pokrytí inventury nelze vykládat jako vyzkoušení každého formuláře nebo potvrzení doručitelnosti.
