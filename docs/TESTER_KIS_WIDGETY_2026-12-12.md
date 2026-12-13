# Přejímka widgetů KIS na Androidu a iPhonu

Produkční pilot běží od 12. 12. 2026. **Přihlášená přejímka na fyzických telefonech čeká na výsledky.** Technické ověření zahrnulo Android v emulátoru, simulaci skriptu pro iPhone, zobrazení webového návodu a produkční dostupnost instalace. [Doklady vydání a ověření](KIS_MOBILNI_WIDGETY_2026-12-12.md#produkční-výsledek).

## Instalace a propojení

1. Na telefonu otevřete stránku **Widgety KIS**, přihlaste se členským nebo rodičovským účtem s ověřeným sportovním profilem a klepněte na **Návod k instalaci a párování**. [Widgety KIS](https://kis.kovopraha.cz/booking/widgety.php).
2. **Android** — stáhněte podepsaný APK **0.1.1** přímo z KIS, otevřete ho a potvrďte instalaci. V aplikaci **KIS Widget** klepněte na **Připojit KIS**. [Stažení APK po přihlášení](https://kis.kovopraha.cz/booking/widgety.php?download=android).
3. **iPhone** — nainstalujte Scriptable a stáhněte skript z KIS. Otevřete ho přes sdílení do Scriptable, pokud je v nabídce, nebo vytvořte skript **KIS Widget** a vložte celý text souboru. Spusťte skript, vyberte **Profil 1** a klepněte na **Otevřít KIS**. [Scriptable v App Storu](https://apps.apple.com/cz/app/scriptable/id1405459188) · [Skript KIS](https://kis.kovopraha.cz/assets/widgets/ios/KIS-Widget.js).
4. V přihlášeném KIS otevřete **Widgety**, opište šestimístný kód a zvolte **Ověřit kód**. Kód platí 10 minut. Můžete také použít odkaz z telefonu. Při přihlášení zadejte e-mail nebo přihlašovací jméno sportovce. Potom ověřte jméno vybraného profilu a klepněte na **Připojit zařízení**. Pro zápisový scénář povolte změnu účasti z widgetu. Na Androidu se vraťte do aplikace KIS Widget. Na iPhonu znovu spusťte skript ve Scriptable. Potom zvolte **Dokončit párování**.
5. Na Androidu použijte **Přidat widget na plochu** a uložte výběr profilu a režimu. Na iPhonu přidejte střední widget **Scriptable**, podržte ho, zvolte **Upravit widget** a vyberte skript KIS. Prázdné pole **Parameter** zobrazí Kalendář, `messages` Zprávy a `overview` Přehled.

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
