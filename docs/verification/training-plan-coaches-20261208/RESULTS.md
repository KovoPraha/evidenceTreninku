# TRAINING-PLAN-COACHES-01 · ověření 8. 12. 2026

[Tematický plán](../../TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md#training-plan-coaches-01)

## Zjištění a provedená změna

- Plán měl povinné `planovane_treninky.trener_id`. Rozvrh, nedokončené lekce, příprava před tréninkem, oprávnění i kolize používaly tento jediný údaj. Skutečná evidence už používala `trenink_trener` s více řádky na trénink.
- Migrace `20261208110000_training_plan_coaches` vytváří `training_plan_coaches`. Klíč `(plan_id, trainer_id)` zajišťuje unikátní dvojici. Index `(trainer_id, plan_id)` slouží pro hledání podle trenéra. Dosavadní `trener_id` zůstává primárním trenérem a nezměněný historický plán je platný i bez vazebních řádků. Migrace nemění existující řádky ani soupisky, sportoviště, RSVP nebo rezervace. Tabulka je součástí úplné zálohy.
- Vedoucí sportu vybere nejméně jednoho trenéra při vytvoření nebo editaci. Úprava působí na jeden termín. Plánovač, agenda, filtry, příprava, docházka, přehledy soupisek/sportovců, kalendáře sportovišť a Telegram načítají sdílený termín podle přiřazení. Běžný přiřazený trenér může pracovat s termínem a soupiskou v dosavadní roli. Při kopírování týdne zachová celé obsazení vedoucí sportu, běžný trenér vypisuje nové kopie pod sebou.
- U sdíleného termínu se do běžného zápisu docházky a Telegramu přebírají aktivní přiřazení trenéři. Klasický formulář je vybere předem pro potvrzení skutečného obsazení. Stávající CSV/XLS čtou uložené skutečné vazby `trenink_trener` a pro každého trenéra načtou jeden trénink. Přihlášené exporty ve skutečném provozu zůstávají k ověření.
- Kontrola porovnává všechny trenéry. Kolizi trenérů může stejně jako dříve potvrdit vedoucí sportu. Kolize soupisky, místa a rezervace zůstávají blokující. Připomínka se ukládá do fronty jednou pro každého aktivního trenéra, příjemce se před případným doručením znovu ověří.

## Výsledky

| Kontrola | Výsledek |
| --- | --- |
| Izolovaná MariaDB 10.4.32 se syntetickým schématem a starším termínem | PASS. Řízená migrace, opakování a zachování starého trenéra. |
| Místní přihlášené PHP HTTP formuláře a přímé ověření DB | PASS 42 kontrol. Vytvoření s 1, 2 a 3 trenéry, deduplikace výběru, jedna lekce v agendě všech tří, příprava a soupiska, změna primárního trenéra, odebrání přístupu k přípravě, zachování jiné lekce a vlastních rolí. Dva různí trenéři zapsali revize do jednoho záznamu. Kolize soupisek, sportovišť a dalšího trenéra zablokovaly uložení. |
| Přihlášený export CSV a XLSX | PASS 16 kontrol. S oprávněním vedoucího sportu je jeden exportovaný řádek na trenéra a žádný pro nepřiřazeného. Běžný účet trenéra nadále dostává 403 na těchto dvou exportních cestách. |
| Opakování a kopie týdne | PASS 8 kontrol. Dvě opakování, úplná kopie obsazení vedoucím a kopie pod vlastním účtem běžným spolutrenérem. |
| Fronta připomínek v izolované DB | PASS. Dvě položky, při opakování nula nových, odebraný trenér neprošel kontrolou pro doručení, starší klíč fungoval. Bez odesílání. |
| Profil čtení `php tests/Support/TrainingDayChoicesProfile.php` | PASS 12 scénářů na SQLite a 12 na MariaDB 10.4.32, shoda pořadí a transakčních výsledků pro starší data. Jeden dotaz na dostupnost tabulky, např. 153 → 7 SQL pro neprázdný běžný výběr. |
| Cílené PHPUnit | PASS 116 testů a 3 281 tvrzení. Pokrývá docházku, verze zápisů, kolize, práva, plánovač, náhrady, návazné čtení a katalog migrací včetně opakování a kontraktu záloh. |
| Úplné PHPUnit na Linux CI | PASS 2 635 testů a 62 134 tvrzení na `53f5d911`, doplňková sada 3 testy a 45 tvrzení. [GitHub job](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271634/job/147561695724). |
| Projektové kontroly | PASS `composer validate --strict`, `composer style:check`, PHPStan na změněném PHP, `php tools/check-current-docs.php` a `git diff --check`. |
| Celá sada na Windows | První běh přes Composer překročil 300 s. HTTP test Telegramu používá symlink a `/dev/null`, místní Windows běh jej nedokončil. Rozhodující je Linux CI. |
| Přihlášená přejímka po vydání | NOT RUN. Ověřit více trenérů na klubovém termínu, otevření téže soupisky ze dvou účtů, jednu uloženou a následně opravenou docházku, přehled CSV/XLS a doručování případných připomínek. |

GitHub kontrola plánovače na `32def13d` skončila před měřením na kontrole hashe upraveného `planovac.php` ([běh](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48089031344)). Profil eviduje hash aktuálního plánovače a vazeb pro obě varianty. Porovnání nezměněných zdrojů, HTML a zápisů do DB zůstává součástí ověření.

Na `53f5d911` prošla [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271394) a [PHPStan se stylem](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271410). Historické profily [Bootstrapu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271686) a [pracovního rozcestníku](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271371) narazily na nový zdroj stránky sportovce. Obě varianty nyní sdílejí aktuální aplikaci a do srovnávací varianty se vrací pouze původní duplicitní CSS odkaz. [Profil plánovače](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271859) po přijetí změny zdroje zastavil běh na Chrome chybě; nový výstup označuje variantu a roli a uvádí hostitele a typ selhání bez adres s přihlašovacími údaji.

[Historické profily čtení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48090271634) při kopírování sdíleného čtení vyžadují i nový pomocný soubor a očekávají jednu novou tabulku a migraci. Historické zdrojové soubory mají své původní revize. Lokální testy porovnání CSS mají 2/2 PASS a obnova duplicitního odkazu splnila kontrolu shody ostatního zdroje.

Při převzetí `71d6d079` prošlo 24 kontrol. Oba historické databázové profily překročily rozpočet dotazů či načtených řádků a Chrome skončil na chybě už v referenční variantě. Z artefaktů MariaDB vyšlo 34 dotazů pro plánovač trenéra a 57 pro docházku. Plánovač nyní sdílí jeden rozsah čtení metadat a docházkové měření používá migraci na obou stranách s rozpočtem navýšeným výhradně o jeden dotaz na schéma. Místní Chrome reprodukoval HTTP 404 pro automatický požadavek na `/favicon.ico`. Výslovný odkaz na existující logo je v hlavičce plánovače. Zachovány jsou změny #606 a #608 z main.

Stav GitHub kontrol je v [PR #607](https://github.com/KovoPraha/evidenceTreninku/pull/607/checks).

Rozsah a rozhodnutí o rolích: [D2026-12-08-01](../../DECISION_LOG.md#d2026-12-08-01--trenéři-konkrétního-termínu).

## Sloučení a produkční ověření 8. 12. 2026

Poslední revize PR `9b7d5708` měla všech **27 úspěšných kontrol**, včetně [PHPUnit 2 641 testů a 62 202 tvrzení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48107669698/job/147623746200), profilů a integračních sad na MariaDB 10.3/11.4 i [plánovače v Chrome](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48107669577). [PR #607](https://github.com/KovoPraha/evidenceTreninku/pull/607) byl sloučen v 17:55 SEČ jako [`cfc1bd9d`](https://github.com/KovoPraha/evidenceTreninku/commit/cfc1bd9dc65b05ce01b606f6f53b61a1b7213acf).

Chráněný [deploy 48112040214](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48112040214) ověřen jako **SUCCESS** na plném SHA `cfc1bd9dc65b05ce01b606f6f53b61a1b7213acf`. Produkční workflow znovu provedlo 2 641 testů a 62 202 tvrzení. Záloha před migrací obsahovala 409 tabulek a 2 triggery. Workflow ověřilo zachování variabilních symbolů a aktuální schéma s katalogem 176 migrací a `pending=[]`.

Log aktivace v 18:00:46 SEČ ukazuje přenos `includes/training_plan_coaches.php`, `migrations/20261208110000_training_plan_coaches.php` a `var/deployment.json` do aktivní aplikace. HTTP smoke přímo z runneru v 18:01:01 SEČ vrátil 200. Celý workflow skončil v 18:01 SEČ. Vstupy `uat_schvaleno=false` a `importovat_krouzky=false`. [Log produkční úlohy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/48112040214/job/147639407259).

Samostatná čtecí kontrola po aktivaci vrátila HTTP 200 na `index.php`, `login.php` a klubovém logu. Nepřihlášené vstupy `planovac.php` a `coach_attendance.php` přesměrovaly 302 na přihlášení. Klubový scénář zůstává k ověření na dvou přihlášených účtech. [Aktuální stav](../../CURRENT_STATE.md).
