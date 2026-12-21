# Přejímka widgetů KIS na Androidu a iPhonu

Pro test nástěnky použijte [společný postup pro web, iPhone a Android](TESTER_KIS_NASTENKA_2026-12-16.md). V kroku W03 otevřete zprávu až po kontrole obou náhledů, protože detail zaznamenává přečtení.

Produkční pilot běží od 12. 12. 2026. **Přihlášená přejímka na fyzických telefonech čeká na výsledky.** Technické ověření zahrnulo Android v emulátoru, simulaci skriptu pro iPhone, zobrazení webového návodu a produkční dostupnost instalace. [Doklady vydání a ověření](KIS_MOBILNI_WIDGETY_2026-12-12.md#produkční-výsledek).

## Instalace a propojení

1. Na telefonu otevřete stránku **Widgety KIS**, přihlaste se členským nebo rodičovským účtem s ověřeným sportovním profilem a klepněte na **Návod k instalaci a párování**. [Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php).
2. **Android** — stáhněte podepsaný APK **0.1.1** přímo z KIS, otevřete ho a potvrďte instalaci. V aplikaci **KIS Widget** klepněte na **Připojit KIS**. [Stažení APK po přihlášení](https://kis.kovopraha.cz/booking/widgety.php?download=android).
3. **iPhone** — nainstalujte Scriptable a stáhněte skript z KIS. Otevřete ho přes sdílení do Scriptable, pokud je v nabídce, nebo vytvořte skript **KIS Widget** a vložte celý text souboru. Spusťte skript, vyberte **Profil 1** a klepněte na **Otevřít KIS**. [Scriptable v App Storu](https://apps.apple.com/cz/app/scriptable/id1405459188) · [Skript KIS](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js).
4. V přihlášeném KIS otevřete **Widgety**, opište šestimístný kód a zvolte **Ověřit kód**. Kód platí 10 minut. Můžete také použít odkaz z telefonu. Při přihlášení zadejte e-mail nebo přihlašovací jméno sportovce. Potom ověřte jméno vybraného profilu a klepněte na **Připojit zařízení**. Pro zápisový scénář povolte změnu účasti z widgetu. Na Androidu se vraťte do aplikace KIS Widget. Na iPhonu znovu spusťte skript ve Scriptable. Potom zvolte **Dokončit párování**.
5. Na Androidu použijte **Přidat widget na plochu** a uložte výběr profilu a režimu. Na iPhonu přidejte střední widget **Scriptable**, podržte ho, zvolte **Upravit widget** a vyberte skript KIS. Prázdné pole **Parameter** zobrazí Kalendář, `messages` Zprávy a `overview` Přehled.

## Aktualizace skriptu iPhone (KIS-WIDGET-03)

1. Otevřete [aktualizovaný KIS-Widget.js na produkci](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js?v=20261215) nebo v přihlášeném KIS stránku **Widgety** → **Stáhnout skript pro iPhone**. Zkopírujte celý text souboru; použijte nově stažený soubor, nikoli starší kopii. Není potřeba přístup do GitHubu.
2. V Scriptable otevřete editor **stávajícího** skriptu, označte vše a nahraďte
   obsahem opraveného souboru. Zachovejte jeho název, widget na ploše i Parameter;
   nemažte Scriptable, skript ani Keychain. Oprava nemění klíče profilu, cache
   ani případnou rozpracovanou žádost. Pokud už kód vypršel, skript vyžádá nový.
3. Spusťte skript. U dosud nepřipojeného widgetu zvolte **Profil 1**.
   Musí se zobrazit šestimístný kód, nikoli HTTP 415. Potvrďte jej v KIS ke
   správnému profilu a do deseti minut spusťte skript znovu: **Dokončit párování**.
4. Spusťte náhled Kalendáře a porovnejte identitu a termíny s webem.
   Už spárované profily mají fungovat bez nového párování. Uveďte jen model iPhonu,
   verzi iOS a Scriptable, úspěch či chybovou hlášku; neposílejte kód/token ani soukromá data.

Při přetrvávající 415 lze na fyzickém iPhonu spustit tento **samostatný**
diagnostický skript. Nemění nastavení ani nezakládá zařízení: obě varianty
mají úmyslně neplatný prázdný JSON objekt, který server odmítne před rate limitem
a před založením žádosti. Neobsahuje token, nezapisuje tělo odpovědi ani osobní data.
404/403/503 nebo síťová chyba znamenají neprůkazný test.

```js
for (const fixed of [false, true]) {
  const req = new Request("https://kis.kovopraha.cz/booking/widget_api.php?action=pair");
  req.timeoutInterval = 5;
  req.onRedirect = () => null;
  req.method = "POST";
  req.body = "{}";
  if (fixed) {
    req.headers = { Accept: "application/json", "Content-Type": "application/json" };
  } else {
    req.headers = { Accept: "application/json" };
    req.headers["Content-Type"] = "application/json";
  }
  await req.loadString();
  console.log((fixed ? "Opravený" : "Původní") + ": HTTP " + req.response.statusCode);
}
```

Očekávané: původní 415, opravený 400 (JSON prošel kontrolou a prázdný objekt
je neplatný požadavek). Dvě 400 nepotvrzují hypotézu o getteru; dvě 415 vyžadují
dohledání transportu/serveru. Tento test nenahrazuje úspěšné skutečné párování W01.

## Co ověřit na každé platformě

Pro čtecí scénáře se hodí profil s nadcházejícím termínem a dostupnou zprávou. Změnu účasti v produkci proveďte pouze v domluveném rozsahu na určeném tréninku. Předem si domluvte také stav, který má po testu zůstat. Bez domluveného tréninku ověřte zobrazení ovládání a zápis označte `NOT RUN`.

| ID | Postup | Očekávaný výsledek |
| --- | --- | --- |
| W01 | Projděte instalaci a párování podle návodu. | Klient potvrdí připojení. KIS zobrazí správnou platformu a sportovní profil v části **Připojená zařízení**. |
| W02 | Zobrazte Kalendář v malé a následně ve střední velikosti. Klepněte na trénink nebo závod a porovnejte údaje s webem. | Zobrazí se nadcházející událost správného profilu s datem, časem a případným místem. Klepnutí otevře odpovídající detail. Malá velikost ukazuje méně položek. |
| W03 | Přepněte na Zprávy a poté na Přehled. Otevřete konkrétní zprávu. | Zprávy mají správný titulek a datum, odkaz vede na vybranou zprávu. Přehled kombinuje události a zprávy podle velikosti. U profilu bez obsahu se zobrazí prázdný stav. |
| W04 | U nejbližší položky, která je tréninkem a umožňuje odpověď, použijte ve středním nebo velkém widgetu domluvené volby **Budu**, **Nebudu** a **Nevím**. Po každé změně zkontrolujte web KIS a nakonec nastavte domluvený výsledný stav. | Web a widget se shodují po načtení aktuálních dat. Trénink a profil se při změně nepřepnou. Na iPhonu zaznamenejte, zda akce proběhla přímo, otevřela Scriptable, nebo byla dostupná jen na webu. |
| W05 | V KIS odpojte zařízení, které jste právě připojili k testu. Počkejte na další načtení widgetu. | Po dalším načtení widget vyžaduje nové párování. Zaznamenejte čas odpojení i čas obnovení zobrazení, protože aktualizaci plochy plánuje telefon. |

Pokud na iPhonu nebo v malém widgetu chybí tlačítka účasti, otevřete trénink z widgetu a ověřte, že se na webu dá odpovědět v rámci oprávnění profilu. Uveďte samostatně výsledek této náhradní cesty a výsledek přímého ovládání.

## Jak zapsat výsledek

Pro každý telefon uveďte datum, model, verzi Androidu nebo iOS, verzi APK nebo Scriptable, velikost widgetu a druh účtu (sportovec nebo rodič). Ke každému scénáři zapište `PASS`, `FAIL`, `BLOCKED` nebo `NOT RUN`. Při chybě připište kroky, očekávaný výsledek a skutečné chování. U W04 doplňte, zda se potvrzená volba zobrazila na webu a zda zůstal domluvený výsledný stav.

Do veřejného GitHubu patří výsledky bez osobních údajů. Párovací kódy, přihlašovací údaje a snímky se jmény sportovců ponechte mimo veřejný repozitář.

[Aktuální stav projektu](CURRENT_STATE.md) · [Produkční nasazení webového návodu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48986912866).
