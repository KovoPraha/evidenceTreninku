# SEC03 · ověření 19. 12. 2026

[Plán, rozsah a oprava](../../SECURITY_AUDIT_2026-11-08.md#sec03) · výchozí main 1be4bef1, Windows, PHP 8.2.12, PHPUnit 11.5.56, syntetická data.

| Kontrola | Výsledek |
| --- | --- |
| Místní režim a obnova přístupu | 2 FAIL před změnou. Po změně PASS včetně zachování náhledu na místním Windows a zařazení zprávy do testovací fronty. Bez skutečného odeslání. |
| SessionSecurityTest, PasswordResetRequestPageTest, PasswordResetWiringTest, ContentSecurityPolicyTest | PASS 23 testů, 15 965 kontrol |
| AnonymousSweep před změnou a po ní | PASS dvakrát, vždy 278 chráněných + 2 CLI, 0 chyb. GET a POST proti dočasnému serveru se SQLite. 38 veřejných výjimek evidováno, jejich odpovědi tato kontrola netestuje. |
| Composer validate --strict, audit --locked | PASS, žádné hlášené advisories v době kontroly |
| Syntaktická kontrola podle git ls-files | PASS 1 878 souborů PHP přes TOKEN_PARSE, 57 JS přes node --check včetně iOS skriptu v režimu modulu. Bez závěru o chování. |
| Styl PHP | PASS pět změněných souborů. V helperu je i mechanická úprava PSR-12, pravidla CSP zůstala zachována. |
| Android a iOS | Čtení manifestu, záloh, KisApi, WidgetStore a Scriptable. Oba klienti používají pevnou HTTPS adresu, odmítají přesměrování a používají AndroidKeyStore nebo Keychain. Android zakazuje cleartext a zálohu předvoleb. Fyzická zařízení NOT RUN. |
| PHPStan | PASS celá konfigurace level 5 včetně běhu po opravě session. Zahrnuje existující baseline a výluky v phpstan.neon.dist. |
| Frontend | PASS 39 testů Node pro tréninky, plánovač, formuláře, měření, obnovu hesla a BAR. Simulace Scriptable PASS pro párování, stav, přehled, RSVP a odpovědi 401 a 415. |
| Nástěnka | AnnouncementBoardSmoke PASS 53 kontrol. AnnouncementBoardHttpSmoke PASS včetně oddělení příjemců, stavu čtení dítěte a archivace. |
| Dokumentace a diff | PASS check-current-docs a git diff --check. |
| První Linux CI na aae9b12d | [Krok composer test](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420108822/job/155568000292) PASS. [PHPStan a styl](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420108780) PASS. |

Plošná automatizovaná kontrola a cílená revize. Ruční revize každého řádku, kompletní kombinace rolí, běžící Apache, reálné integrace, účty, produkční data, průnikové testy a lidské UAT NOT RUN. Tento rozsah se vztahuje k původnímu auditu před vydáním.

## Rozsah po modulech

Soupis z `php vendor/bin/phpunit --list-tests` po změně obsahuje 2 675 případů. Každý se počítá jednou podle hlavního tématu třídy. Počty zahrnují i funkční, výkonnostní a statické kontroly. Nevypovídají o procentu pokrytí kódu ani o počtu bezpečnostních scénářů. Sloupec s příkladem uvádí konkrétní třídu bez přípony Test.

| Oblast | Případů | Co sada ověřuje | Příklad |
| --- | ---: | --- | --- |
| Session, přihlášení, reset a SSO | 145 | CSRF při odhlášení, změna identity, expirace, odvolání session a jednorázové odkazy | `SessionSecurity` |
| Pracovní pozice a správa | 114 | Registr pracovních tras, rozsah trenéra, pověření a oprávnění k zápisu | `StaffWorkspaceRegistry` |
| Rodiče, děti a sdílení | 123 | Vazba účtu k osobě, dětská identita, omezení profilu na jednoho sportovce a odvolání kalendáře | `FamilyPortal` |
| Osoby, registrace a souhlasy | 163 | Citlivé údaje v exportu a historii, důvěra v e-mail, interní poznámky, souhlasy | `PersonSensitiveExportGuard` |
| Zdraví a sportovní evidence | 123 | Prohlídky, filtry, záznamy měření, historie, výsledky a kontrola vstupů | `MedicalClearance` |
| Soupisky a členství | 196 | Časová platnost členství, hierarchie, příspěvky a příjemci dokladů | `RosterHierarchyTemporal` |
| Přenosy KIS a importy | 131 | Náhled, oddělení syntetických dat, vazby osob, archiv a přenos bez automatického přidělení přístupu | `KisPersonImport` |
| Tréninky a docházka | 153 | Přístup trenéra, účast, uzavírání, kopie, náhrady a formuláře | `TrainingClosure` |
| Programy, klubové akce a rezervace | 259 | Kapacita, identita účastníka, výběr soupisky, veřejný kalendář a rezervace | `ClubEventRegistration` |
| Knihovna trenérů | 8 | Jmenovité pověření a jeho odebrání, podmínky pilotu | `CoachLibrary` |
| Komunikace, nástěnka a bot | 67 | Výběr adresátů, opakování doručení, aktivace, konfigurace bota a soukromí zpráv | `TrainingBotPlanned` |
| E-shop a katalog | 322 | Objednávka hosta, příjemce, ceny, dostupnost nabídky a publikace | `ShopCheckout` |
| Sklad, výdej a vratky | 80 | Skladové pohyby, výdej, vazba vratky k objednávce a místní simulace dopravy | `ShopInventory` |
| Platby a banky | 118 | Platební pravidla, párování, validace webhooku a adaptéry Stripe, SumUp a Fio | `WebhookRequest` |
| Účetnictví, odměny a finance | 190 | Alokace, rozhodnutí, opravy dokladů, číslování a export | `AccountingLedger` |
| BAR | 202 | Oprávnění, přesuny zásob, dokončení prodeje, obnova potvrzení a veřejná projekce | `BarCutoverPermissions` |
| TV | 24 | Publikovaná revize pořadu, správa a zkušební scénáře | `TvPrograms` |
| Soubory a přílohy | 45 | Soukromé úložiště, validace uploadu, přesuny a návrat při chybě | `PrivateStorage` |
| Společné webové ochrany | 57 | Odmítnutí přístupu, CSP, sanitizace HTML, URL, neveřejné sestavy a diagnostika | `SecurityInfrastructureWiring` |
| Provoz, migrace a CI | 113 | Zálohy a vlastnictví tabulek, ochrana interních souborů, oddělení UAT a migrací | `DeploymentExposure` |
| Rozhraní a společné šablony | 42 | Společná navigace, formuláře, prostředky a jejich konzistence | `SharedUiShell` |

### Kde důkaz končí

- Veřejné výjimky jsou jednotlivě popsány v `tests/Support/AnonymousRouteInventory.php`. Přihlášení, profily, objednávky, veřejné kalendáře, platby, TV, BAR a widgety mají odlišné podmínky. Úspěch anonymní kontroly neprokazuje správnou práci všech těchto cest.
- U jízd, vozidel, servisu, účtenek, zátěžových testů a auditlogu proběhla společná kontrola přístupu. U příloh zahrnuje syntetické typy receipt, service, stress a athlete-photo. Samostatnou přejímku všech zápisů pro jednotlivé role tím nelze uzavřít.
- U mobilních klientů chybí fyzická přejímka a nový build Androidu. Syntaktická kontrola zahrnuje i verzované knihovny JS. Composer audit pokrývá balíčky PHP podle locku, nikoli celý dodavatelský řetězec.
- Zůstávají otevřené scénáře SEC02 s přihlášeným trenérem po odebrání práva a oprávněným koordinátorem. Neprovádělo se žádné přenastavení rolí.

## Rozdíly prostředí

První místní běh začal před přidáním regresí. Z 2 673 případů skončily 4 FAIL a 8 SKIP. Vynucení unixového režimu 0600 nelze na Windows prokázat prostřednictvím fileperms. Osm testů symlinků se týká úložiště, jeho přípravy a plánovače členství. Očekávání zůstávají zachována.

- Po načtení lokálního rozšíření OPcache pouze v procesu PHP prošel GlobalFunctionAvailabilityTest (3 testy / 13 kontrol). Publikační skript už dostupnost funkce ověřuje za běhu.
- Dva izolované HTTP testy bota původně vyžadovaly symlink a /dev/null. Nyní přímo načítají původní službu z dočasné testovací instalace, používají systémové nulové zařízení a předávají pouze vybrané systémové proměnné a syntetická nastavení. PASS 16 testů / 122 kontrol. Rozsah práv, ověření zápisu i opakované zpracování zůstaly zachované.

## Vydání SEC03

- Konečný Windows běh s OPcache měl 2 666 PASS, 8 SKIP kvůli symlinkům a 1 FAIL kontroly unixových práv 0600. Při místním ověření PHP serveru na loopbacku byla zachována vývojová výjimka i HttpOnly a SameSite=Lax.
- [PR #641](https://github.com/KovoPraha/evidenceTreninku/pull/641) na `60d77ac0` prošel 12/12 kontrolami. [Linux PHP 8.2](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420706486/job/155570025986) PASS 2 675 testů a 63 873 kontrol, samostatné unixové testy 3/45. [MariaDB 10.3 i 11.4](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420706486) PASS včetně revokace při čekání a souběhů, [kvalita PHP](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420706489), [CodeQL](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420701122) a [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50420706394) PASS.
- Po schválení vlastníkem proběhl squash do [main 0fdb96d9](https://github.com/KovoPraha/evidenceTreninku/commit/0fdb96d98178885bd9b1add5aff59f454faf93b1). Obsah obou Git stromů je shodný (`11b4fb21cbfe6688c55ba3347c6e0c4f0b8145e1`). Ověřeno před spuštěním [chráněného nasazení 50460583161](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50460583161) nad přesným SHA. Vstupy `uat_schvaleno=false` a `importovat_krouzky=false`.

### Produkční kontrola 19. 12. 2026

[Úloha nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/50460583161/job/155698995635) skončila v 08.42 SEČ s výsledkem SUCCESS. Opakované testy PASS 2 675 / 63 873. Záloha mimo webroot ověřena před změnou aplikace. Migrace apply i check, shoda variabilních symbolů, zdravotní index a přístupy správce před aktivací a po ní PASS. V 08.41.58 SEČ potvrzen přenos `includes/session_security.php` do aktivní instalace. Chráněná konfigurace vrátila HTTP 403, veřejný web 200. Import kroužků SKIP. Bez samostatného přepínače SEC03.

Po dokončení proběhla nezávislá anonymní kontrola HTTPS na kis.kovopraha.cz. Každý GET bez následování přesměrování a bez přenosu cookie z předchozího požadavku.

| Cesta | Formulář a pole CSRF | Cookie Secure, HttpOnly, SameSite=Lax | CSP a no-store |
| --- | --- | --- | --- |
| `/login.php` | 200 PASS | PASS | PASS |
| `/booking/prihlaseni.php` | 200 PASS | PASS | PASS |
| `/booking/zapomenute_heslo.php` | 200 PASS | PASS | PASS |
| `/booking/zapomenute_heslo.php?pro=trener` | 200 PASS | PASS | PASS |

Na žádné kontrolované stránce nebyl zobrazen vývojový odkaz. GET neověřuje zpracování žádosti. Odeslání formuláře, doručení e-mailu, změna hesla, přihlášení a lidská přejímka na produkci NOT RUN. Rozlišení místního režimu Windows ověřují izolované regrese. Žádné tokeny ani hodnoty cookies se do protokolu neukládají.
