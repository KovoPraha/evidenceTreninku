# TV-SCHEDULE-01 — ověření rozšíření TV programů

Tento dobový protokol zachycuje i původní ZIP. Zadání ho následně nahradilo
[tiskem PDF](../tv-print-20261203/RESULTS.md).

Ověření proběhlo 3. 12. 2026 na izolovaných syntetických datech. Nové
nastavení vysílání vzniklo ve větvi `codex/tv-scheduling-editor-20261203`.
Zadání, provozní návod a stav předání jsou v [TV programy](../../TV-PROGRAMY.md).

| Scénář | Výsledek a důkaz |
| --- | --- |
| Vytvoření, koncept, publikace, historie, archivace a souběžný zápis | PASS, cílený PHPUnit. Nové změny sdílejí původní optimistickou verzi a audit. Starý editor dostává konflikt. |
| Unicode, kurzíva, font, barvy a více řádků | PASS v normalizaci, uložení a publikované revizi. |
| ZIP uloženého konceptu i poslední zveřejněné verze | PASS, PHPUnit čte oba JPEG soubory z archivu. Dvojice odlišných ID se stejnými obrazovými daty je v ZIP jednou. Vypnutý snímek z konceptu je zahrnut. |
| Začátek, konec, návaznost, mezera a koncept v termínu | PASS, SQLite a MariaDB s řízeným časem. Koncept v termínu nic nevysílá. |
| Překryv, pozastavení, nouzový stop, ruční režim | PASS, PHPUnit; při neočekávaném překryvu se vrátí neutrální obrazovka. Překryv běžných termínů ověřen také na MariaDB. |
| Změna obsahu během termínu, jiné adresy, obrázky | PASS, PHPUnit. Pozdější koncept nezměnil zveřejněný obsah; obrázek je veřejný jen při vysílání některé revize, která jej obsahuje. |
| Přechod mezi režimy, průběh snímku, mezera a obnovení načtení po výpadku | PASS, šest scénářů `node --test tests/Support/TvPlayerSmoke.cjs`. Při výpadku se po známém konci vysílání zobrazí neutrální obrazovka. |
| Letní a zimní čas | PASS, PHPUnit. Den 28. 3. 2027 má 23 hodin, den 31. 10. 2027 má 25 hodin; neexistující a dvojznačná 02:30 jsou odmítnutá. |
| Kompatibilní migrace | PASS, PHP 8.2.12 a MariaDB 10.4.32, čistá syntetická základna a úplné `bin/migrate.php --apply`, `--check` → `current`; cílená migrace TV také opakovaně v MariaDB smoke. SQLite v cíleném PHPUnit. |
| Přihlášená administrace a dva přehrávače v Chromium | PASS, Playwright CLI a místní MariaDB. Skutečné přihlášení obsluhy, dva plánované programy, náhled před publikací a v obou přehrávačích. Načtených šest fontů včetně českých znaků. Překryv vrací HTTP 409, anonymní ZIP 302 a obrázek jen v konceptu 404. Stažení ZIP přes prohlížeč PASS. |
| Uložení konceptu a termínu na jedné stránce | PASS v přihlášeném Chromium. Po uložení konceptu přebírají formuláře platnosti a ručního řízení stejnou optimistickou verzi. Termín uložen bez ručního obnovení. Kontrola verze přidaná i do budoucího produkčního UAT. |
| Časová výměna ve dvou otevřených přehrávačích | PASS v Chromium. V místní testovací DB byly nastaveny blízké hranice termínů. Obě otevřené záložky přešly z hodinového snímku na druhý program bez otevřené administrace. Po konci zobrazily KOVO Praha i při blokovaném JSON požadavku jedné z nich. Obnovení druhé stránky během mezery vrátilo HTTP 404 s neutrální plochou. |
| Ruční režim, pauza, obnovení a zastavení | PASS v PHPUnit a přes přihlášené ovládání v Chromium; v syntetické DB odpovídající audit a režim adresy. |
| Anonymní inventura | PASS, 37 veřejných výjimek, 2 CLI trasy a 266 chráněných tras, 0 chyb. Chráněná administrace a ZIP anonymně přesměrovávají na přihlášení. |
| Produkční nasazení a aktivace kalendáře pro skutečnou adresu | NOT RUN. |
| Fyzická TV, čitelnost na cílovém zařízení a fullscreen | NOT RUN. Po schváleném nasazení otevřít stejnou adresu na dvou televizích, ověřit české znaky, časově řízený přechod a obnovení po odpojení. |

`php vendor/bin/phpunit --filter 'TvProgramsTest|TvProductionUatTest|AuthSecurityMigrationTest'`
ověřuje integraci s katalogem migrací i s izolovaným testem obsluhy.
`TV_SMOKE_DB_PORT=13497 php tests/Support/TvProgramsMariaDbSmoke.php`
ověřuje původní a nový tok v samostatné místní MariaDB.

Na výsledné větvi prošel také rozšířený filtr PHPUnit s kontrolami oprávnění
(43 testů a 2738 kontrol). Změny jsou předané jako návrh [PR #575](https://github.com/KovoPraha/evidenceTreninku/pull/575).
Merge, chráněný deploy a fyzická přejímka jsou samostatné kroky.

Úplná místní sada PHP před poslední úpravou JavaScriptu dokončila 2581
scénářů / 61014 kontrol, 8 přeskočených v prostředí Windows. GitHub CI se
průběžně ověřuje na výsledném HEAD uvedeném v PR.

Historické profily zdravotní agendy, plánovače a docházky vyžadují přesný
rozdíl počtu schématových migrací. První běh CI s novou TV migrací se v této
kontrole zastavil. TV nepřidává tabulku, takže přibylo právě jedno očekávané
ID migrace. Opravené porovnání nad archivovanými syntetickými měřeními
[CI 47120320971](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47120320971)
prošlo na MariaDB 10.3 i 11.4. V každé verzi bylo 9 zdravotních, 6 plánovacích
a 9 docházkových scénářů se shodnými doménovými výsledky. Kontroly vzorků,
úklidu, oprávnění a HTML zůstaly ve vyhodnocení.
