# Jak zjednodušit administraci KIS

KIS-ADMIN-UX-01 · 13. 12. 2026 · IMPLEMENTOVÁNO · Přihlášená přejímka vlastníkem otevřená.
Vlastník návrhu je vývoj KIS, o prioritách rozhoduje vlastník klubu.
[Registr](WORK_PLAN_CURRENT.md) · [Rozhodnutí](DECISION_LOG.md) · [Deník](EVENT_LOG.md).

Vlastník schválil realizaci všech částí i nasazení pro svůj test. Původní návrh a jeho ověření níže jsou podkladem. Aktuální výsledky evidujeme na konci dokumentu.
Větev `codex/kis-admin-ux-20261213`, worktree `kis-admin-ux-1213/evidencePavel`,
základ `origin/main` na `d5ef90ad`. Větev pushnuta, [PR #620](https://github.com/KovoPraha/evidenceTreninku/pull/620) sloučený do main na `cf6348b9`.

**První změna má odstranit rozhodnutí, která dnes zbytečně dělá pracovník.** Při telefonátu o hesle otevře člena. KIS ukáže, co se stalo s poslední žádostí. Správce nemusí vybírat mezi „Ověření a obnova“, „Fronta e-mailů“, „Stav komunikace“ a „Ruční přístup do KIS“. Vystavení dočasného hesla se nabídne zvlášť až po ověření totožnosti a oprávnění.

[Mapa všech 153 dnešních položek a jejich dalšího použití](verification/kis-admin-ux-20261213/mapa.md)

## Levé menu podle pozice, záložky podle úkolu

[Vyzkoušet kartotékové záložky](verification/kis-admin-ux-20261213/zalozky.html) · [Návrh pro všech 39 vstupů](verification/kis-admin-ux-20261213/mapa.md) · [Kontrola návazností všech 11 pozic](verification/kis-admin-ux-20261213/pozice.md)

**Vlevo vybírám oblast práce. Nahoře hned vidím, co v ní mohu dělat.** U více samostatných úkolů se zobrazí vedle sebe kartotékové záložky s mírně překrytými okraji. Vybraná je tmavší, před ostatními a přímo navazuje na obsah. Zachovat název pozice, zvýraznit vybranou položku vlevo a v detailu vždy uvést, koho nebo čeho se týká. Stránku s jediným úkolem otevřít rovnou.

### Co si vyzkoušet

Soubor `zalozky.html` otevřete přímo v prohlížeči. Ve výchozí pozici registráře napište na záložce **Přidat osobu** cvičné jméno. Přepněte na **Seznam lidí**, do hledání zadejte „01“ a otevřete výsledek poslední žádosti. Vraťte se na **Přidat osobu**. Jméno zůstane vyplněné. Zkuste i **Skupiny a soupisky** a přepnutí pracovní pozice na **Správce systému**. Ukázka má dvě modelové pozice, osm stránek a 26 záložek. Používá výhradně smyšlené údaje, nic neukládá na server. Přepínač ukazuje různé nabídky, nesimuluje ověřování práv.

| Po otevření | Záložky nahoře | Co zůstane až u vybraného záznamu |
|---|---|---|
| Evidence členů | **Seznam lidí** · Přidat osobu · K prověření | Oprava konkrétních údajů, vazby na rodiče, přihlášení, zařazení a změna stavu. |
| Skupiny a soupisky | **Přehled** · Nová skupina či soupiska · Zařadit soupisku do skupiny · Historie | Výběr soupisky zpřístupní členy, zprávy a WhatsApp. V přehledu ponechat i filtr bez skupiny. |
| Žádosti a přihlášky | **K vyřízení** · Papírové přihlášky · První návštěvy | Konkrétní žádost ukáže hotové kroky a první chybějící krok. |
| Pracovníci a oprávnění | **Seznam pracovníků** · Přidat účet · Pravidla přístupu | U účtu jen dostupné změny podle oprávnění správce. |
| Členské příspěvky | **Předpisy** · Nový předpis · Plány a tarify · Upomínky | Potvrdit platbu, opravit či zrušit až na vybraném předpisu ve správném stavu. |

**Záložka pouze ukazuje obsah.** „Přidat osobu“ otevře prázdný formulář nebo rozpracovaný návrh. Člověk vznikne až výslovným uložením. Stejně tak změna stavu patří k vybrané osobě. Například **Ukončit členství**, **Odebrat ze soupisky** a **Deaktivovat pracovní účet** mají různé důsledky. Nezavádět univerzální „Smazat člověka“. Před potvrzením ukázat jméno, datum a dopad konkrétní změny.

### Co dnes na stránkách překáží

- [Správa sportovců](../sprava_sportovcu.php) obsahuje [založení osoby](../includes/sportovec_creation_view.php) nad filtrem a výpisem. [Editor](../includes/sportovec_editor_view.php) je až za seznamem. „Přidat osobu“ a tužka vedou na různé kotvy. Výchozí seznam zachová filtr a stránku. Založení bude viditelné jako vedlejší záložka, úprava otevře vybraného člověka.
- [Karta člena](../sportovec_karta.php) už používá záložky Přehled, KIS a platby, Sport, Poznámky a Historie. Na ni navázat. V detailu nahradit horní záložky seznamu sadou pro vybraného člověka a nabídnout **Zpět na seznam**. Nevrstvit dvě řady navigace nad sebe. Sloučit čtení a úpravu téže oblasti, například v **Údajích člena**. Vazby a přihlášení, soupisky, platby a historii ponechat rozlišitelné. Zachovat i sport a poznámky.
- [Skupiny a soupisky](../kis_roster_hierarchy_admin.php) současně ukazují založení, přiřazení, případný náhled dopadu, nezařazené soupisky a historii. Náhled a potvrzení tvoří jediný postup v **Zařadit soupisku do skupiny**. Po otevření historie zůstane rozepsané přiřazení beze změny. Ukončení vazby nabídnout u příslušného řádku.
- [Pošta](../mail_admin.php) může být otevřená jak ze seznamu zpráv, tak od člena. V obou případech má stejný výklad stavů. U člena je omezená na oprávněný případ. Funkce skryté kopie není záložka pro běžné dohledání. „Obnova hesla“ zahrne také žádosti bez zprávy. Jde o záměrný překryv s filtrem „Bez e-mailu“.

### Podmínky přepínání

1. Server při otevření sestaví všechny **povolené** panely aktuální stránky, jejich formuláře a první stránku výsledků. JavaScript mění pouze viditelnost a označení výběru. Nesestavuje formuláře znovu, neodesílá požadavek a nepoužívá skok na kotvu. Zachovat hodnoty, výběr řádků, filtr, stránkování a vnitřní posun každého seznamu. Výšku obsahu řešit tak, aby i při kratším panelu zůstala lišta na stejném místě.
2. Přepnutí záložky nesmí načítat ani ukládat data. Výslovné hledání v databázi, přechod na další stránku výsledků, otevření jiného člena nebo uložení jsou samostatné operace. Předem načíst obsah aktuální stránky v jejím povoleném rozsahu. Nepřenášet celé databázové seznamy, data jiných osob mimo výběr, soukromé přílohy ani údaje vyžadující doložení důvodu. Skrytý panel není ochrana údajů.
3. Po chybě otevřít správný panel s rozepsanými hodnotami, hlášením a označením chybného pole. Po úspěchu uvést, co se změnilo. Ostatní rozpracované formuláře zachovat. Před přechodem na jinou osobu, odchodem ze stránky nebo přepnutím pozice řešit neuložené údaje. Nepřenášet je do cizího kontextu.
4. Existující odkazy na vytvoření a úpravu osoby zachovat. Při vstupu otevřou příslušný panel bez následného skoku. Stejně se mají chovat odkazy z upozornění. Bez JavaScriptu zůstanou dostupné pojmenované oddíly a běžné formuláře.
5. Ovládání myší, dotykem i klávesnicí. Vybraný panel určit pomocí `aria-selected`, každou záložku spojit s panelem a podporovat šipky, Home a End. Na telefonu umožnit zalomení bez neviditelných voleb za okrajem. Aktivní stav zachovat i při ovládání klávesnicí.

### Má se pracovník přepínat?

Při běžném úkolu má v jedné pozici vidět potřebné podklady, provést oprávněný krok a vrátit se k případu. Pokud odpovědnost přechází na jiného pracovníka, zobrazit **co je hotovo, kdo má pokračovat a co zbývá**. Do jiné pozice přechází člověk jen vědomě při převzetí jiné odpovědnosti. Dvě cesty ke stejnému výsledku mohou pomoci, dvě samostatné verze téže změny by zvyšovaly nejistotu.

[Kontrola návazností](verification/kis-admin-ux-20261213/pozice.md) našla shodu všech 153 položek menu s registrem. Uvnitř stránek ale vybrala 12 situací k přihlášenému ověření, například odkaz hospodáře na členskou kartu registráře. První pilot má pokrýt evidenci členů a soupisky včetně zachování formuláře, kroku z žádosti, návratu a historie obnovy hesla. Potom ověřit vrácení zboží a peněz na jednom případu se třemi pozicemi.

## Co zjednodušit jako první

1. **Odstranit zbytečné volby.** Název člověka už otevírá kartu, druhý odkaz na tutéž kartu v řádku je zbytečný. Naopak odlišnou akci s tužkou pojmenovat **Upravit osobní údaje**. [Seznam osob](../sprava_sportovcu.php).
2. **Přestat se ptát na kontext, který už KIS má.** Z vybrané objednávky přejít rovnou na výdej nebo konkrétního dopravce. U platby s více předpisy nabídnout rozdělení, u předpisu po splatnosti upomínku. Nevyžadovat druhé hledání téže osoby nebo objednávky.
3. **Z názvu musí být předem jasné, zda se něco změní.** Před výběrem použít „Vybrat“, před kontrolou „Zobrazit“ nebo „Prověřit“. Zápis pojmenovat výsledkem. U peněz, změny přístupu nebo rozesílky uvést koho nebo čeho se týká a před potvrzením popsat důsledek.
4. **Zachovat hromadnou práci.** Když registrář řeší deset končících prohlídek, nesmí je hledat na deseti kartách. Stejnou agendu zpřístupnit filtrem „Končící prohlídky“ nad členy. Přehledy případů, termíny a upozornění musí dál vést přímo na úkol.

### Konkrétní tlačítka a odkazy

| Kde a dnešní text | Co se skutečně stane | Doporučený popisek |
|---|---|---|
| [Žádost](../eshop_identity_admin.php) – „Zařadit sportovce“ poprvé | `review_assignment` teprve připraví výběr. | **Vybrat soupisku** |
| Tatáž žádost – „Zařadit sportovce“ podruhé | `assign_registration` uloží změnu s platností. | **Potvrdit zařazení do soupisky**. Vedle zobrazit název a datum od. |
| Tatáž žádost – „Schválit“ | Schválí žádost o vazbu k vybrané osobě. | **Schválit propojení účtu s osobou** |
| Výběr veřejného účtu – „Změnit účet“ | Vrací pracovníka k výběru. | **Vybrat jiný účet** |
| [Pošta](../mail_admin.php) – „Opakovat“ | Akce nad obnovou vydá nový odkaz. Jiný druh zprávy lze vrátit do fronty. | Pro obnovu **Vystavit nový odkaz a zařadit k odeslání**. Pro ostatní **Zařadit zprávu znovu k odeslání**. |
| Pošta – „Přidat BCC“ | Další adresa dostane skrytou kopii včetně případného přístupového odkazu. | **Přidat příjemce skryté kopie**. Jen v oprávněném testovacím postupu. |
| [Zpráva soupisce](../roster_messages_admin.php) – „Zařadit“ | `enqueue` připraví rozeslání ověřeným účtům. | **Zařadit zprávu k odeslání**. Uvést počet příjemců z náhledu. |
| [Předpis](../member_charges_admin.php) – „Uhrazeno“ | `confirm_paid` zapisuje úhradu. | **Potvrdit přijetí platby** s částkou a předpisem |
| Předpis – „Zrušit“ | `cancel` ruší předpis. Může se splést se zavřením úpravy. | **Zrušit předpis**. Pro opuštění formuláře použít **Zavřít bez uložení**. |
| Předpis – „Uložit“ | `correct` ukládá opravu předpisu. | **Uložit opravu předpisu** |
| Platba čekající na vrácení – „Potvrdit“ | `confirm_refund` zaznamená dříve provedenou platbu v bance. | **Zaznamenat vrácení peněz**. Doplnit „Peníze už musí být odeslané z banky.“ |
| [Expirace](../eshop_order_expiry_admin.php) – „Expirovat vybrané“ | Ukončí nezaplacené objednávky a uvolní rezervace. | **Ukončit vybrané objednávky a uvolnit rezervace**. Předem ukázat počet. |
| [Pracovní účty](../sprava_treneru.php) – „Uložit“ | Zakládá účet nebo mění existující účet včetně možné změny role. | Podle změny **Vytvořit pracovní účet**, **Uložit údaje účtu** nebo **Potvrdit změnu role**. Shrnutí musí zahrnout i současnou změnu hesla. |

Už dnes dobře funguje slovní spojení [Vypsat a zveřejnit kroužek](../club_program_wizard_admin.php) nebo [Aktivovat a nastavit dočasné heslo](../kis_manual_access_admin.php). Obě výslovně říkají, že jedním potvrzením nastanou dva důsledky.

### Čtyři postupy, ve kterých ubude rozhodování

| Co potřebuji | Jak by postupoval nováček | Co už nemusí vybírat |
|---|---|---|
| Člen se nedostane do KIS | Evidence členů → najít člena → Přihlášení a e-maily. Rovnou ukázat poslední výsledek a nabídnout **Prověřit obnovu hesla** pro podrobnosti. | Druh poštovní fronty, pozici e-shopu ani technický stav zprávy. |
| Vyřídit novou přihlášku | Žádosti a přihlášky → konkrétní žádost → první nedokončený krok. Po schválení vazby ukázat aktuální soupisku, poté podle potřeby předpis. | Mezi kroky se nevrací do nabídky a znovu nehledá dítě. Dokončený krok se znovu nenabízí jako nový. |
| Změnit přístup trenéra | Pracovníci a oprávnění → pracovník → změnit jeho pracovní pozice. Jestli má jen vidět jinou soupisku, odkázat na její přidělení vedoucím sportu. | Mezi dvěma seznamy účtů ani mezi změnou role a svěřením dětí. |
| Vydat zásilku | Objednávky → vybrat objednávku → nabídnout akci podle uloženého způsobu doručení. | Výběr mezi osobním výdejem, PPL a Zásilkovnou, když už je rozhodnuto. |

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

## 3. Kolik možností má zůstat v nabídce

**Návrh počítá s 39 samostatnými vstupy napříč 11 pozicemi.** Dnes je při úplném rozbalení 153 výskytů, z toho 31 hlavních. Jde o porovnání rozsahu celé nabídky, nikoli počtu tlačítek viditelných při otevření nebo ušetřených kliknutí. Například registrář dnes začíná s pěti hlavními volbami a dalších 19 najde po rozbalení. Nově by měl pět vstupů celkem. Otevření vstupu ukáže přímo seznam, kalendář nebo hledání. Nevznikne další rozcestník se stejnými 19 odkazy.

U technických nastavení zachovat přístup pro odpovědnou pozici. Původní cesty ponechat pro záložky a vyhledávání podle dřívějšího názvu. Při nedostatku oprávnění ukázat, komu lze případ předat. Přepnutí pozice nabídnout pouze oprávněnému uživateli. Při rozpracovaném formuláři nejprve ochránit neuložené údaje.

| Pracovní pozice | Dnes → návrh | Všechny samostatné vstupy po změně |
|---|---:|---|
| Trenér | 18 → 4 | Tréninky · Sportovci a soupisky · Akce a rezervace · Moje výkazy |
| Vedoucí sportu | 15 → 4 | Tréninky · Trenéři a svěřenci · Závody a výkony · Výkazy trenérů |
| Registrář členů a KIS | 24 → 5 | Evidence členů · Žádosti a přihlášky · Skupiny a soupisky · Historie e-mailů · Nastavení a importy |
| Koordinátor programů a sportovišť | 10 → 3 | Kroužky · Klubové akce · Sportoviště a rezervace |
| Správce katalogu e-shopu | 13 → 3 | Produkty · Ceny a slevy · Sklad |
| Zákaznická péče a objednávky | 13 → 4 | Objednávky · Prodej na místě · Vratky a reklamace · Historie e-mailů |
| Hospodář a platby | 33 → 6 | Platby · Členské příspěvky · Doklady a účetnictví · Výdaje a odměny · Vozidla a události · Nastavení plateb a dokladů |
| Obsluha TV | 1 → 1 | Program vysílání |
| Obsluha baru | 4 → 3 | Pokladna · Moje kasa · Vlastní spotřeba |
| Administrátor baru | 11 → 3 | Sklad a faktury · Sortiment baru · Směny a pokladna |
| Správce systému | 11 → 3 | Pracovníci a oprávnění · Pomoc s přihlášením · Kontrola provozu |

## 4. Pořadí změn a ověření

1. **Nízké riziko.** Opravit stejná tlačítka s různým účinkem, nejasné potvrzení plateb a opakování e-mailu. Vyřadit druhý odkaz na kartu, přesměrování soupisek a odkaz na ukončené rozesílání. Zachovat původní adresy.
2. **První úplný postup.** Ověřit s registrářem dohledání obnovy u člena včetně odmítnuté žádosti, práva ke čtení a bezpečné předání. U pracovních účtů sjednotit vyhledání pracovníka, teprve potom převést obě místa změny stavu na jediný editor.
3. **Postupné zkrácení nabídek.** Nejdřív registrář, objednávky a finance. Každý odkaz vyřadit až tehdy, když lze jeho úkon provést od správného záznamu i z potřebného hromadného přehledu. Zachovat přímé zkratky pro časté úkony. Pokud úkon trvá déle nebo přibydou návraty, vrátit zkratku a upravit postup před rozšířením na další pozice.

### Jak ověřit přínos bez nápovědy

Navrhuji pět nových pracovníků, dvě srovnatelné sady smyšlených případů a střídání pořadí starého a nového rozhraní. Dát vždy jen větu ze sloupce Zadání a správnou výchozí pozici. Měřit první volbu, čas do nalezení cíle, návraty a žádosti o pomoc. Před kliknutím se zeptat „Co přesně se teď stane?“ a zaznamenat, zda člověk čeká náhled, uložení, odeslání nebo změnu přístupu. Úplné formuláře ověřovat až v izolovaném KIS.

| Zadání | Co má pracovník správně určit |
|---|---|
| Sportovci nepřišlo nové heslo. Zjistěte, co se stalo. | Od člena najde oba pokusy a vysvětlí rozdíl mezi žádostí bez zprávy a přijetím serverem. Nic neodešle. |
| Rodič potřebuje přístup k dítěti. | Otevře vazby účtu, nevytvoří druhou osobu a nezmění členství. |
| Trenér má vidět konkrétní děti. | Najde přidělení soupisek ve sportu. Nezvýší úroveň pracovního účtu. |
| K pololetím přibyla cena za celý rok. | U stávající nabídky najde doplnění roku. Nezaloží další kroužek. |
| Rodina zaplatila jednou částkou za dvě děti. | Najde rozdělení rodinné platby, nevystaví další předpis. |
| Zákazník vrátil dres. Je refundace hotová? | Odliší přijetí zboží od vrácení peněz a opravy dokladu. |
| Pracovník baru potřebuje povolení k vlastní spotřebě. | Rozliší udělení práva a zápis spotřeby. Delegovaný správce bez tohoto práva změnu neprovede. |

Navržený cíl pro každý úkol je alespoň 4 z 5 lidí bez pomoci do 60 sekund k odpovídajícímu místu, u hesla do 30 sekund od otevřené karty. U každé nevratné akce musí všech pět lidí předem správně popsat účinek. Žádný nechtěný zápis ani zpřístupnění cizí historie. Oproti výchozí verzi porovnat medián času i chybné první volby. Jde o kritéria pro budoucí test.

## 5. Rozsah a ověření

Navazuje na [starší koncept C02](navrh-informacni-architektury.md), [přístupové role](ACCESS_OVERVIEW_2026-11-07.md), [mobilní audit](KIS_MOBILNI_AUDIT_2026-12-08.md) a [WhatsApp](WHATSAPP_SKUPINY_2026-12-03.md).

- **PASS, inventura kódu.** V PHP CLI načteny `staffPositionDefinitions()`, `staffPositionPrimaryMenuGroups($code, false)` a `staffPositionAdvancedMenuGroups($code, false)` s modelovou pracovní relací s nejvyšším oprávněním i bez něj. Pro všech 11 pozic celkem 31 hlavních a 122 dalších výskytů, 135 různých cest před přesměrováním. Jeden člověk vidí nabídku aktivní pozice. Delegovaný správce má 3 + 6, bez nastavení starších oprávnění a zvláštního povolení baru.
- **PASS, kontrola rozsahu.** Všech 246 cest registru vlastníků existuje. Mimo menu jsou i podřízené formuláře, exporty, obslužné adresy a starší odkazy. Zkontrolovány cíle položek, titulky, přesměrování a vybrané navazující formuláře včetně dvou kořenových stránek `*admin*.php` mimo registr, [pošty](../mail_admin.php) a [celoroční nabídky](../club_program_year_offer_admin.php). Počet sdílených cest sám o sobě neudává počet duplicitních akcí.
- **NAHRAZENO.** Původní ukázka v `a67a7532` ponechávala 151 voleb. Po upřesnění vlastníka ji nahrazuje slovní návrh omezení voleb, revize konkrétních ovládacích prvků a mapa postupů. Testy původní ukázky nedokládají použitelnost této revize.
- **PASS, samostatná ukázka záložek 13. 12.** Playwright CLI v Chrome při 1 280 × 800 a 360 × 730 px. Na obou šířkách otevřeno všech 26 záložek osmi stránek dvou pozic, vždy jeden aktivní panel a žádný přesah stránky doprava. Přepnutí myší a návrat šipkou v evidenci členů zachovaly stejný vstupní prvek, rozepsané jméno a filtr. V testu před přepnutím, po něm i po návratu byl posun dokumentu na počítači 38 px a horní okraj záložek 135,5 px, na mobilní šířce 375 px a 19,5 px. Rozdíl 0 px. Po úvodním načtení 0 síťových požadavků. Technický test ukázky nedokládá chování nasazeného KIS.
- **NOT RUN.** Přihlášená produkční kontrola, přejímka s lidmi, fyzický telefon, odeslání, změny dat, implementace v aplikaci, nasazení a aktivace. Pokrytí inventury nelze vykládat jako vyzkoušení každého formuláře nebo potvrzení doručitelnosti.

**Předání.** PASS pro porovnání 153 řádků s nabídkou příslušné pozice a 39 navržených vstupů s mapou. Místní odkazy, `php tools/check-current-docs.php` a `git diff --check` PASS. Stav CI je u PR. Po tomto původním předání vlastník schválil celý návrh.

## Realizace a vydání

13. 12. 2026 · Zadání realizace · Vývoj KIS. Vlastník schválil návrh, implementaci a následné vydání. Platí uvedená větev a PR. Postup zahrnuje sdílenou nabídku, záložky a orientaci na pracovních stránkách, zpřesnění úkonů, omezenou kontrolu pošty a návaznosti pozic. Ověřit obsah mapy, zachování práv, návraty a rozepsané údaje na izolovaných příkladech. Po testech a zeleném CI sloučit, vydat z main chráněným postupem bez importu a bez označení UAT za schválené, ověřit vydání. Přejímku provádí vlastník.

### Průběžná kontrola aplikace

- 13. 12. 2026 · izolovaná cvičná databáze, PHP a Chrome. PASS 42 cílených testů (9 029 kontrol), kontrola stylu 21 PHP souborů, kontrola dokumentace a mezer. Včetně vlastníka každé položky, historie sdílené adresy, odlišení žádosti bez zprávy a maskování.
- PASS na 360 a 1 280 px pro přepínání panelů evidence, žádostí a soupisek. Posun lišty 0 px, zachován formulář. Registráři odmítnut POST pošty, trenérovi i GET (403). Kartu člena ještě zkrátit nad záložkami. Ověřit síťové požadavky po úplném načtení.
- Odchylka v popisu opakování. U selhané přístupové zprávy může služba znovu použít platný odkaz. Nový odkaz slibujeme pouze u dříve odeslané zprávy.
- Composer audit původní větve blokovala verze masterminds/html5 2.11.0. Cílená aktualizace na 2.13.0 i audit PASS, stejný soubor již obsahuje souběžná změna #621.

### Realizace pro předání k testu

[Ověření aplikace, seznam skutečných záložek a scénáře pro vlastníka](verification/kis-admin-ux-20261213/aplikace.md). [Oblasti](../includes/workspace_areas.php) řídí rozcestník i nabídku. [Přepínání](../assets/workspace-tabs.js) pracuje s již vykreslenými prvky. Samostatné cíle se otevírají výslovným odkazem z panelu. Zápisy zůstávají na původních serverových akcích. [Omezená historie](../includes/workspace_mail.php) spojuje vlastní přístup sportovce a platnou schválenou vazbu na sebe. Žádosti bez vazby, včetně rodiče, vyžadují celou referenci. Ochrana platí i při ručním vyvolání adresy.

U členů je filtr kontrol prohlídek podle data další kontroly oddělený od skutečného konce platnosti. Výběr k výdeji pracuje s načtenými výsledky. Změny popisků a předání v některých starších šablonách používají JavaScript. Při vypnutém skriptování se tam zachovává původní znění. Původní adresy a validační pravidla zůstávají. Stav vydání eviduje [CURRENT](CURRENT_STATE.md).

### Předání po sloučení

13. 12. 2026 · Vývoj KIS · evidence ve větvi `codex/kis-admin-ux-release-20261213` ze sloučeného `cf6348b9`, stejný worktree. Vlastníkem schválené vydání spuštěno po ověření shodného stromu s hlavou PR `189ac30d`. Všech 15 kontrol PASS. Odkaz na vydání a stav přejímky u [položky KIS-ADMIN-UX-01 v CURRENT](CURRENT_STATE.md).

Ověření vydání dokončeno. [Výsledky včetně mezí kontroly](verification/kis-admin-ux-20261213/aplikace.md#ověření-vydání). K přejímce zůstávají zejména srozumitelnost popisků, práce na skutečném telefonu a postup na konkrétních případech. Záložka mění viditelnost. Odkaz na další agendu nebo filtr historie otevírá nový výsledek na serveru.

## KIS-POZICE-01

**Pokračovat po přepnutí pozice**

19. 12. 2026 · Marek a vývoj KIS · IMPLEMENTACE HOTOVÁ, OSOBNÍ PŘEJÍMKA OTEVŘENÁ · [Registr](WORK_PLAN_CURRENT.md#kis-pozice-01)
Vlastník schválil realizaci napříč KIS a nasazení. Větev codex/kis-pozice-navrat, worktree ep-nav-1219 z 16473e6c.
Navazuje na pracovní oblasti a [knihovnu](KIS_TRENERSKA_KNIHOVNA_2026-12-18.md).

Přímý odkaz skončil u obecné chyby 403. Rozcestník ukazoval jen první položku oblasti Tréninky.
Nabídnout povolené pozice na stránce odmítnutého odkazu a na rozcestníku skutečných trenérů otevřít katalog i bez článků.
Pozici přepíná uživatel výslovně. Bez změny oprávnění, konfigurace, měření nebo databázového schématu.

### Akceptace přepnutí

- Přepnutí z HTML odkazu zachová stránku i hledání, záložku nebo ID. Ověřit i delegaci, podadresář a více oken.
- Nedostupná pozice, odebrané oprávnění a neplatné potvrzení nedají přístup. AJAX zůstane JSON. Původní zápis se neopakuje.
- Na rozcestníku trenéra je knihovna dostupná přímo. Z jiné pozice ji otevře potvrzení přepnutí. Prázdný katalog umožní založit koncept.
- Ověřit lokálně, předat PR, zkontrolovat CI a shodu změny, nasadit chráněným postupem a oddělit provozní a osobní přejímku.

### Výsledky přepnutí

Lokální PASS na PHP 8.2 pro 57 testů a 3316 asercí, Composer validate, styl 8 souborů, kontrolu dokumentace a diff. První běh odhalil chybějící společný vzhled, nyní ověřen po připojení appUiAssets.
Chrome 390 × 844 na syntetické MariaDB PASS. Ze správce na přímém odkazu jedním potvrzením do soukromé záložky trenéra. Z rozcestníku do prázdného katalogu s odkazy na psaní a koncepty.
Původní cíl je vázaný na účet a relaci, nejvýše 16 odkazů na 30 minut, jen GET. Stav CI a chráněného vydání viz [CURRENT](CURRENT_STATE.md). Osobní přejímka NOT RUN.

- [PR #645](https://github.com/KovoPraha/evidenceTreninku/pull/645) · 14/14 PASS na 73cb6528, shodný strom main 2a71e3ba. Doklad na codex/kis-pozice-navrat-doklad ve stejném worktree.
- [Linux PHP 8.2](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50535551964/job/155931537753) PASS 2681 testů, 64064 asercí a zvlášť 3/45 unixových kontrol. MariaDB 10.3 i 11.4 včetně testů pracovního rozhraní PASS.
- Windows plná sada 2681 testů, 8 přeskočeno, 2 chyby prostředí. Kontrola funkcí s načteným OPcache opakovaně PASS 3/13. POSIX 0600 ověřeno v Linuxu.
- Syntetická HTTP relace PASS pro dvě otevřená okna, hledání s diakritikou v jednotkovém testu, přesné parametry, neplatné CSRF, opakované potvrzení, odmítnutý POST a AJAX. Tři skutečná přepnutí v lokálním auditu.
- Z jiné pozice trenéra jedním potvrzením do katalogu PASS. Správce bez přidělení Trenéra nevidí kartu ani přechod do knihovny. Běžný trenér vidí katalog bez osobního nástroje.

### Přihlášená kontrola v Chrome po vydání

- PASS na živém rozcestníku v pozici Trenér. Karta Trenérská knihovna → Otevřít články → prázdný katalog s volbou Začít psát článek. Návrat na rozcestník ověřen.
- PASS po obnovení původní karty s chybou. Osobní formulář se zobrazil uživateli v aktivní pozici Trenér.
- PASS pro nabídku Přepnout na pozici Správce systému a pokračovat na jiné agendě. Žádné přepnutí, tvorba konceptu nebo publikace v produkční relaci.
- NOT RUN pro osobní přejímku vlastníkem a skutečný přepínací POST v jeho relaci. Při další změně pozice otevřít odkaz do jiné oprávněné agendy a po potvrzení ověřit zachování záložky.
