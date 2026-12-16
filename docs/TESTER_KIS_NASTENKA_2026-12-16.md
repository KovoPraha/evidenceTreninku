# Nástěnka KIS a widgety pro iOS a Android

16. 12. 2026 · [Stáhnout návod s vyplnitelným záznamem](../output/pdf/TESTER_KIS_NASTENKA_2026-12-16.pdf) · [Zkušební příloha KOLO 27](../output/pdf/TEST-KIS-KOLO-27.pdf)

## 1. Jak otestovat nástěnku KIS

Ověřte, že zprávu dostanou jen správné účty, že se zobrazí na telefonu a že se přečtení započítá jen jednou.

[Správa nástěnky](https://kis.kovopraha.cz/announcement_board_admin.php) · [Oznámení pro členy](https://kis.kovopraha.cz/booking/oznameni.php) · [Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php#instalace)

> **Pracujete v ostrém KIS**
>
> Bez domluvené testovací soupisky nic neukládejte ani nezveřejňujte. Můžete ověřit přístup a nastavení vlastního telefonu. Při celém testu nechte **Současně odeslat e-mail příjemcům** vypnuté. Neměňte účast na tréninku.

### Kdo se zapojí

**A · Autor**

Použije pracovní pozici s právem psát na vybranou soupisku. Předem ověří, že všichni její příjemci včetně rodičů s testem počítají.

**B · Příjemce**

Použije vlastní účet s přístupem k cílovému sportovci. Připraví iPhone, Android nebo oba telefony. Každý telefon má vlastní párování.

**C · Kontrolní účet**

Další tester mimo cílovou soupisku a bez vazby na kohokoli z ní. Ověří, že zprávu nevidí. Každý používá své přihlášení.

### V jakém pořadí postupovat

**1 · Nejdřív telefony**

Na iPhonu dokončete kroky I1 až I3, na Androidu D1 až D3 (části 3 a 4). Domluvte si nadpis, například **TEST KIS 16-12 A**. Autor poté postupuje podle části 2.

**2 · Potom náhledy**

Zkontrolujte W1 až W3 v části 5 včetně náhledů na obou telefonech. **Zatím neotvírejte detail.** Na druhém telefonu se stejným účtem by už zpráva mohla být přečtená.

**3 · Nakonec detail a archiv**

Společný test dokončete podle části 5. V části 6 zapište výsledky. Chybějící telefon označte jako neotestovaný.

## 2. Od konceptu ke zveřejnění

Začněte až po potvrzení, že jde o domluvenou skupinu a telefony jsou připravené. Každé uložení mění skutečná data.

[Otevřít správu nástěnky](https://kis.kovopraha.cz/announcement_board_admin.php)

**A1 · Vyberte správnou pracovní pozici**

Ve správě otevřete **Nové oznámení**. Zadejte domluvený nadpis a text „Toto je test nástěnky. Trénink se nemění.“ Pokud správu nevidíte, ověřte svou roli u koordinátora.

**A2 · Omezte příjemce**

Zvolte **Vybrané soupisky / skupiny** a jen testovací soupisku. Celá skupina může zahrnout i další soupisky. **Všechny aktivní soupisky klubu** nevybírejte. Pro okamžitý test nechte oba časy prázdné a e-mail vypnutý.

**A3 · Zkontrolujte koncept**

Klepněte na **Uložit koncept a zobrazit náhled**. Má se objevit stav **Koncept**. Porovnejte počty sportovců, účtů a osob bez účtu s domluvou. Příjemce v této chvíli zprávu na webu ani v telefonu nevidí.

**A4 · Vyzkoušejte přílohu a opravu**

Vyberte soubor a přes **Přiložit** přidejte zkušební PDF **KOLO 27** nebo vlastní neosobní PDF do 10 MB. Ověřte název. Volitelně vyzkoušejte **Odebrat** a přiložte ho znovu. Přes **Upravit koncept, příjemce a termín** změňte text, uložte ho k novému potvrzení a znovu zkontrolujte cílení.

> **Tady lze bezpečně skončit**
>
> Při nejasném cílení, nesouhlasu s počty či zapnutém e-mailu nic nepotvrzujte. Vlastní nepotřebný koncept ukončíte tlačítkem **Zrušit**. Náhled ukazuje počty. Skutečné příjemce systém určí při zveřejnění.

**A5 · Zveřejněte jen po domluvě**

Zaškrtněte **Potvrzuji zveřejnění pro vybrané příjemce** a jednou stiskněte **Zveřejnit / naplánovat**. Očekávejte **Zveřejněno**. Zapište čas a počty v **Přečtení a pošta**. Pro tuto zprávu nesmí vzniknout e-mailová rozesílka.

## 3. iOS a Scriptable

Připravte střední widget v režimu Zprávy. Pokud už máte funkční propojení, zachovejte je a aktualizujte pouze skript.

[Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php#instalace) · [Scriptable v App Storu](https://apps.apple.com/cz/app/scriptable/id1405459188) · [Skript KIS](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js)

**I1 · Nahrajte aktuální skript**

Nainstalujte **Scriptable** a ve Widgetech KIS zvolte **Stáhnout skript pro iPhone**. V Souborech použijte **Sdílet** a vyberte Scriptable. Případně přes **+** vytvořte skript **KIS Widget** a vložte celý obsah souboru.

> **Pokud již widget používáte**
>
> V editoru původního skriptu nahraďte celý text aktuální verzí. Ponechte název i párování. Pokračujte krokem I3. Pokud se při párování objeví HTTP 415, ověřte aktuální skript a případné opakování chyby zaznamenejte.

**I2 · Připojte svůj telefon**

Spusťte skript, zvolte **Profil 1** a **Otevřít KIS**. Použijte odkaz nebo do 10 minut ve Widgetech KIS opište šestimístný kód a zvolte **Ověřit kód**. Zkontrolujte kód i **Profil ve widgetu**. Pro tento test zrušte povolení změny účasti. Zvolte **Připojit zařízení**, znovu spusťte skript a klepněte na **Dokončit párování**.

**I3 · Nastavte zprávy na ploše**

Podržte plochu a přes **Upravit** a **Přidat widget** přidejte střední Scriptable. Podržte widget, zvolte **Upravit widget** a v poli **Script** vyberte skript KIS. Do **Parameter** napište `messages`. Prázdné pole zobrazí kalendář. V části **Připojená zařízení** ověřte, že KIS uvádí iPhone a správného sportovce.

**I4 · Ověřte náhled po vydání zprávy**

Widget **Zprávy KIS** má po obnovení ukázat nadpis, datum a u nové nepřečtené zprávy tečka. Zatím na ni neklepejte. Ve velkém widgetu je u první zprávy i krátký text. Pro kombinovaný přehled zkuste `overview`.

> **Druhý profil a obnova**
>
> Pro již spárovaný Profil 2 zadejte `messages,5,3,2`. Poslední číslo určuje profil. Při hlášce **Bez obnovy** vidíte starší data. Pro první profil vraťte `messages`, počkejte na obnovu a pokračujte v části 5.

## 4. Android a KIS Widget

Vydaná aplikace 0.1.1 zobrazuje zprávy i odkazy na detail. Před testem zkontrolujte svou verzi a vybraný sportovní profil.

[Instalace a párování](https://kis.kovopraha.cz/booking/widgety.php#instalace) · [Připojená zařízení](https://kis.kovopraha.cz/booking/widgety.php#zarizeni)

**D1 · Nainstalujte aplikaci z KIS**

Po přihlášení na telefonu otevřete **Widgety KIS** a zvolte **Stáhnout KIS Widget pro Android**. Otevřete stažený APK a potvrďte instalaci. Pokud už máte správný profil připojený, začněte krokem D3.

**D2 · Ověřte párování**

V aplikaci zvolte **Připojit KIS** a **Otevřít párování v prohlížeči**. Alternativně ve Widgetech KIS zadejte šestimístný kód a klepněte na **Ověřit kód**. Platí 10 minut. Zkontrolujte **Profil ve widgetu**, zrušte povolení změny účasti a zvolte **Připojit zařízení**. V aplikaci klepněte na **Dokončit párování**.

**D3 · Přidejte widget na plochu**

Zvolte **Přidat widget na plochu** nebo ho přidejte přes nabídku widgetů telefonu. Vyberte připojený profil, režim **Zprávy** a počet zpráv 3. Klepněte na **Uložit widget**. Zvětšete ho tak, aby se vešlo několik řádků. V KIS ověřte profil v **Připojených zařízeních**.

**D4 · Porovnejte nadpis a datum**

Po zveřejnění a obnovení hledejte domluvený nadpis ve widgetu **Zprávy KIS**. Ve velkém widgetu má být u první zprávy i část textu. Na samotnou zprávu zatím neklepejte. Klepnutí na záhlaví widgetu otevře nastavení. Údaj **Načteno** s časem může znamenat starší data.

> **Android 0.1.1 nezobrazuje tečku**
>
> Stav **Nepřečtené** zkontrolujte v seznamu na webu. Chybějící tečka ve verzi 0.1.1 je očekávaná. U jiné verze do výsledku uveďte, co telefon ukázal.

**D5 · Vyzkoušejte Přehled**

Přes záhlaví změňte režim na **Přehled** a uložte. Při dostatku místa uvidíte termín i zprávu. V malém widgetu má termín přednost. Vraťte se do **Zpráv** a pokračujte v části 5.

## 5. Od náhledu po archiv

Začněte hned po zveřejnění. Příjemce a autor si potvrdí pořadí kroků, aby šlo odlišit zobrazený náhled od skutečného přečtení.

[Členská nástěnka](https://kis.kovopraha.cz/booking/oznameni.php) · [Archiv](https://kis.kovopraha.cz/booking/oznameni.php?archiv=1) · [Správa](https://kis.kovopraha.cz/announcement_board_admin.php)

**W1 · Najděte zprávu bez otevření**

V přehledu člena hledejte **Oznámení**. Ukazuje až tři aktuální položky. Přes **Všechna oznámení a archiv** otevřete **Aktuální**. Zpráva má být jednou, se správným nadpisem, autorem, časem a štítkem **Nepřečtené**. Náhled štítek nesmaže.

**W2 · Porovnejte telefony a profily**

Než otevřete detail, zkontrolujte náhledy I4 a D4. U rodiče s více dětmi má cílenou zprávu jen widget cílového dítěte, i když rodič vidí na webu společný seznam. Porovnávejte konkrétní nadpis. Widget může doplnit i starší zprávy.

**W3 · Ověřte soukromí**

Kontrolní účet mimo cílovou skupinu zprávu v seznamu ani widgetu neuvidí. Pokud máte pro tento test domluvené odkazy na detail a přílohu, otevřete je v jeho oddělené relaci. Obsah i soubor musí zůstat nedostupné. Při úniku test zastavte a soukromě upozorněte koordinátora.

**W4 · Otevřete nadpis ve widgetu**

Zkuste to na každém telefonu. Bez widgetu otevřete zprávu na webu. Po případném přihlášení stejným účtem má prohlížeč zobrazit správný detail. Ověřte text a otevřete přílohu. Zkušební PDF obsahuje **KOLO 27**. Zobrazení detailu automaticky označí zprávu jako přečtenou. Po obnovení seznamu má štítek zmizet. Pokud zůstal, zaznamenejte to a zkuste **Označit jako přečtené** v detailu.

**W5 · Porovnejte počty s autorem**

Při jediném novém čtenáři stoupne **Přečetlo** o 1 a **Nepřečetlo** klesne o 1. Otevření na druhém telefonu stejného účtu počet nezvýší. Na iPhonu po obnově zmizí tečka. Samostatný účet dítěte má vlastní stav.

**W6 · Ukončete test**

Až všichni skončí, autor u vlastní testovací zprávy zvolí **Archivovat**. Příjemce ji dál najde v **Archivu**. Ze seznamu **Aktuální** i z obnovených widgetů zmizí.

## 6. Záznam testera

Pro každý telefon uložte samostatnou kopii. Vyberte výsledek u kontrol, které jste měli na starost. List můžete také vytisknout.

Datum, role, typ účtu, model telefonu, verze systému a aplikace, velikost widgetu. Zaznamenejte čas zveřejnění a prvního zobrazení.

**PASS** splněno · **FAIL** chyba · **BLOCKED** překážka · **NOT RUN** neprovedeno

| Krok | Co ověřit | Výsledek |
|---|---|---|
| A1-A3 | Správná soupiska, koncept skrytý před příjemci | |
| A4-A5 | Příloha a cílené zveřejnění bez odeslání e-mailu | |
| I1-I4 | iPhone · připojení, Zprávy, tečka a Přehled | |
| D1-D5 | Android · připojení, Zprávy a Přehled | |
| W1-W2 | Web a widgety · cílení a náhled bez přečtení | |
| W3 | Účet mimo cílovou skupinu nemá přístup | |
| W4 | Správný detail, příloha a změna stavu na webu | |
| W5 | Přečtení se stejnému účtu započítá pouze jednou | |
| W6 | Zpráva zůstala v archivu a zmizela z widgetů | |
| T1 | Volitelně · plánovaný začátek a konec zobrazení | |

### Volitelný test T1

Po domluvě zadejte jiný nadpis, budoucí čas **Zveřejnit** a pozdější **Konec zobrazení**. Stejná soupiska, e-mail vypnutý. Ověřte stav **Naplánováno**. Před termínem se zpráva nesmí ukázat. Automatické vydání se může zpozdit. Zapište oba časy. Po skončení ji hledejte v archivu.

### Když se zpráva neukáže

Nejdřív ověřte web, připojení, profil a režim Zprávy. Telefon plánuje obnovu zhruba po 30 minutách, může ji odložit. Zapište čas zveřejnění i prvního zobrazení. Při zpoždění zprávu znovu nevydávejte.

### Co předat koordinátorovi

Uveďte datum, roli, typ účtu, model, systém, verzi aplikace, velikost widgetu a kód kroku. Doplňte očekávání, skutečnost a čas. Neposílejte jména, adresy, párovací kódy, přístupové údaje ani snímky se soukromým obsahem.

[Další scénáře widgetů](TESTER_KIS_WIDGETY_2026-12-12.md) · [Podklady k nástěnce](KIS_NASTENKA_2026-12-15.md)
