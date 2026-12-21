# SEC01 — Bezpečnostní audit aplikace 8. 11. 2026

## SEC03

19. 12. 2026 · SLOUČENO · Vývoj KIS. Vlastník zadal bezpečnostní kontrolu všech modulů a přímé opravy. Základ `origin/main` 1be4bef1, větev `codex/kis-security-review-20261219`, worktree `C:\Users\Marek\Documents\Codex\kis-security-review-20261219`.

Postup a akceptace. Zmapovat moduly a jejich ochranná pravidla, provést kontroly závislostí, testy se syntetickými daty a statickou analýzu. Opravit doložené vady s regresí, uvést PASS/FAIL/NOT RUN po oblastech a předat přes PR. Potřeba PHP, Composer a Linux CI. Volíme opakovatelnou kontrolu v izolaci kvůli živým účtům a platbám. Původně mimo rozsah byly útoky na aplikaci, změny dat, merge, vydání a aktivace. [Výsledky po oblastech](verification/security-20261219/RESULTS.md). Předání přes [PR #641](https://github.com/KovoPraha/evidenceTreninku/pull/641). Vlastník následně 19. 12. výslovně schválil sloučení a nasazení. Po 12/12 CI na 60d77ac0 byl PR sloučen jako 0fdb96d9. Shoda stromů, chráněné vydání a čtecí kontrola čtyř formulářů PASS. Přihlášené UAT s testovacím účtem zůstává otevřené. Bez importu, dalších přepínačů nebo potvrzení UAT. Evidence na `codex/kis-sec03-release-20261219` ve stejném worktree.

### SEC03-1 · opraveno v main

Na Windows neodpovídalo rozpoznání lokálního vývoje [pravidlům session](session-security.md). Ovlivňuje ochranu cookie a zobrazení vývojového odkazu na obnovu hesla. Test na oddělené syntetické stránce potvrdil rozdíl. Doplněna kontrola přímého spojení, formátu hostitele a portu, zachována místní funkce. Dopad na linuxovou produkci ani zneužití nebyly doloženy. [Rozhodnutí](DECISION_LOG.md#d2026-12-19-sec03).


## SEC02 — hloubková kontrola současného kódu (1. 12. 2026)

- Stav: NASAZENO / PŘIHLÁŠENÉ UAT OTEVŘENÉ. [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) sloučený jako `b7d8bc94`, společný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) s UI-UX-AUDIT-01 na `94536963` SUCCESS. Vlastník vývoj KIS.
- Rozsah původního zadání: čtecí audit, oprava potvrzených vad, syntetické ověření, dokumentace a PR. Následný výslovný pokyn vlastníka v souběžné relaci schválil merge a společné produkční vydání; přihlášené/lidské UAT zůstává samostatné.
- Základ `origin/main` `a90c1cc9`, větev `codex/security-deep-audit-20261201`, samostatný worktree `C:\xampp\worktrees\evidencePavel-security-deep-20261201`.
- Postup: zmapovat webové hranice, autentizaci/autorizaci, CSRF, vstupy, SQL, soubory, externí volání a zamčené závislosti; nálezy reprodukovat, opravit a přidat cílené regrese.
- Varianty: starší SEC01 je výchozí podklad; nové závěry se opírají o současný zdroj. Preventivní refaktor bez doložené vady není součástí opravy.
- Akceptace: výsledkový protokol s konkrétními PASS/FAIL/NOT RUN, kontrola dokumentace a diffu, předání přes PR. Závislosti: dostupné místní PHP/Composer, CI a revize.
- Předání: implementační commit `d4470bd7` a evidenční `5d596241` pushnuté; CI na `5d596241` 11/11 PASS včetně PHPUnit 2570/60882 a obou MariaDB smoke běhů; [důkazy](verification/security-deep-audit-20261201/RESULTS.md). Merge a nasazení jsou popsány níže. Další krok: přihlášené UAT skutečně odvolaného práva trenéra a podporované cesty koordinátora.

### SEC02-1 — čtecí AJAX sportovišť obcházel nastavené oprávnění (střední)

Na `origin/main` obě trasy kontrolovaly pouze přítomnost `trener_id` a pracovní pozici. `ajax_denny_rozvrh.php` vrací interní názvy tréninků, jména trenérů a zkrácené poznámky rezervací; `ajax_dostupnost_sportovist.php` vrací obsazenost. Nadřazené stránky `kalendar_sportovist.php` a `rezervovat_sportoviste.php` navíc vyžadují aktuální legacy oprávnění z DB. Pokud je trenérovi toto oprávnění odebráno nebo zpřísněno, přímé AJAX čtení původně zůstalo dostupné. Anonymní přístup ani zneužití v produkci nejsou doložené.

Oprava ověřuje stejné oprávnění před prvním čtením dat. Registr tras nyní explicitně umožňuje koordinátorovi oba AJAX požadavky podporované rezervovací stránkou. Varianta omezit jen položky menu byla zamítnuta, protože přímou URL nechrání. [Rozhodnutí](DECISION_LOG.md#d2026-12-01-sec02), [ověření](verification/security-deep-audit-20261201/RESULTS.md).

### Výsledek společného vydání 1. 12. 2026

[PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) byl sloučen do `main` jako `b7d8bc94`. Po 20/20 CI na kombinovaném [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) proběhl jediný chráněný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) výsledného `main` `94536963`: testy, ověřená záloha, migrace, aktivace a HTTP smoke SUCCESS. Anonymní živý GET obou opravených AJAX tras po vydání vrací 403. [Výsledky](verification/security-deep-audit-20261201/RESULTS.md#společné-produkční-vydání-1-12-2026). Přihlášené ověření odebraného oprávnění trenéra a oprávněného koordinátora je `NOT RUN`.

## Převzetí na aktuální main — 21. 11. 2026

Původní [PR #391](https://github.com/KovoPraha/evidenceTreninku/pull/391) zůstal otevřený s konflikty v obecných projektových dokumentech. Jeho změny `includes/private_storage.php` a `tests/Unit/PrivateStorageTest.php` byly porovnány s dnešním `main`: po původní základně se tyto dva soubory věcně nezměnily. Byly proto přeneseny spolu s tímto auditem do [PR #504](https://github.com/KovoPraha/evidenceTreninku/pull/504) z větve `codex/wip-reconciliation-20261121`, založené na `origin/main` po #503. Tím se nemíchají zastaralé přehledy z 8. 11. do dnešního release stavu.

Cílený PHP lint obou souborů PASS. Místní Windows PHPUnit: 10 testů, 21 assertions PASS, tři testy symlinků SKIP z důvodu platformy. Původní Linux CI #391 mělo 11 PASS kontrol včetně obou MariaDB; dnešní společný strom byl samostatně ověřen novým CI níže. Test skutečného soukromého souboru zůstává NOT RUN; testovací soubory byly syntetické.

Aktualizace: nové [CI PR #504](https://github.com/KovoPraha/evidenceTreninku/pull/504) dokončeno 11/11 PASS včetně Linux PHPUnit, obou MariaDB, PHPStan/stylu, dokumentace a CodeQL. Sloučeno do `main` jako `11505aed`; konfliktní #391 uzavřen jako nahrazený. [Deploy 44899472344](https://github.com/KovoPraha/evidenceTreninku/actions/runs/44899472344) SUCCESS na stejném SHA: testy, předletová kontrola, ověřená záloha, příprava soukromého úložiště, migrace, zachování VS, aktivace a HTTP smoke PASS; import kroužků přeskočen, `uat_schvaleno=false`. Přihlášený provozní průchod se skutečným soukromým souborem NOT RUN.

- Stav: implementace a místní ověření HOTOVO, předáno PR #391 / CI otevřené; vlastník: vývoj / zadavatel.
- Oprávnění: přímé zadání auditu, oprav a dokumentace; předání přes PR.
- Větev: `codex/security-audit-20261108`, worktree `/workspace/evidenceTreninku`.
- Výchozí main: `a3cca282f4db5e9082313b8cf27b958b552ac897`.
- Rozsah: aktuální autentizace/session, CSRF, soukromé soubory, webové hranice,
  riziková volání a dostupné závislosti; lokální syntetická reprodukce.
- Postup: prověřit současný kód, reprodukovat vady, přidat regresní testy,
  opravit, spustit přiměřené kontroly a předat k revizi přes GitHub PR.
- Varianty: starší audity jsou vodítko; opravy pouze pro současný doložený problém.
- Akceptace: doložené nálezy, opravy, výsledky PASS/FAIL/NOT RUN a meze auditu.
- Závislosti: dočasné PHP a Composer připraveny, zamčené závislosti ověřeny.
- Produkční nasazení, aktivace, skutečné platby a rozesílky nejsou součástí práce.
- Další krok: předání přes PR, kontrola CI a revize; deploy vyžaduje samostatné pověření.

## Potvrzené nálezy a opravy

### SEC01-1 — nekánonická cesta soukromého úložiště (MEDIUM)

`privateStorageRoot()` porovnávala řetězec konfigurace s webrootem. Odkaz
umístěný mimo webroot, který ve skutečnosti mířil do aplikace, prošel kontrolou.
Stejná mezera existovala pro dosud neexistující podadresář takového odkazu.
Předpokladem je chybná konfigurace nebo možnost měnit souborový systém;
nejde o doložený anonymní vzdálený útok ani důkaz úniku na produkci.

Oprava: absolutní lokální cesta bez tečkových segmentů, ověření skutečné cesty
včetně nejbližšího existujícího předka před případným vytvořením adresářů.
Soukromé soubory tak nelze konfiguračním aliasem přesunout do veřejné aplikace.

### SEC01-2 — symbolické odkazy kategorií a souborů (MEDIUM)

`privateStorageEnsureDirectory()` přijala kategorii tvořenou odkazem a provedla
nad cílem `chmod`; následné ukládání opustilo určenou kategorii.
`privateStorageResolve()` kontrolovala jen `is_file`, takže při znalosti platného
klíče následovala odkaz souboru nebo kategorie. Doménová autorizace a znalost
klíče zůstávají podmínkou čtení; samotná tato vada je neobchází.

Oprava: odmítnutí odkazované kategorie před vytvořením/zápisem/chmod,
odmítnutí odkazovaných kategorií a souborů při čtení/mazání a kontrola skutečné
výsledné cesty uvnitř soukromého kořene. Platné běžné soubory zůstávají dostupné.

## Reprodukce a ověření

Prostředí: Linux, PHP 8.4.24 v dočasném adresáři, Composer ze zamčených závislostí.
PHP ani Composer nebyly původně nainstalované; Debian balíčky byly rozbaleny
pouze do `/tmp` a ověřeny SHA-256 proti oficiálnímu katalogu. Bez systémové instalace.
Testy používaly pouze syntetické dočasné soubory a vlastní session adresář.

| Kontrola | Výsledek |
| --- | --- |
| Reprodukce původního kódu: root symlink / category read / category write | Všechny tři nebezpečné případy ACCEPTED |
| Stejná reprodukce po opravě | Všechny tři REJECTED |
| PHPUnit cíleně: `PrivateStorage`, `SecurityAuditRegression`, `SessionSecurity`, `PasswordSecurity`, `AuthRateLimit`, `ContentSecurityPolicy`, `LegacySecurityHardening` | PASS: 95 testů, 15 114 assertions |
| Nové regresní scénáře | Relativní/tečkové cesty, webroot alias i chybějící potomek, odkazovaná kategorie pro čtení/zápis, odkazovaný soubor pro čtení/mazání |
| `composer validate --strict` | PASS |
| `composer audit --locked --format=json` | PASS: advisories i abandoned prázdné |
| PHPStan (`phpVersion: 80200`) | PASS: No errors |
| PHP lint obou změněných PHP souborů | PASS |
| `php tools/check-php-style.php` | PASS |
| `php tools/check-current-docs.php`, `git diff --check` | PASS v průběžné kontrole; zopakovat před commitem |
| Úplný PHPUnit | PASS: 2 381 testů, 47 789 assertions; 1:08, 115 MB |
| Produkční testy, Apache HTTP ochrany a MariaDB matice | NOT RUN v této relaci |

První cílený běh selhal kvůli chybějícímu `/var/lib/php/sessions` a omezení
lokálních socketů sandboxem. Po nastavení vlastního session adresáře a běhu
HTTP testů mimo sandbox prošlo všech 95 testů. Toto nebyla chyba aplikace.

## Další prověřené hranice a meze

- Staticky zkontrolovány session lifecycle, CSRF helper, politika hesel,
  IP za důvěryhodnou proxy, push endpoint allowlist, soukromý download a Apache
  blokace interních/upload cest. V tomto průchodu bez dalšího potvrzeného nálezu.
- Audit závislostí odpovídá databázi advisories v okamžiku kontroly, není zárukou
  absence dosud nepublikované chyby.
- Oprava neřeší útočníka se stejným OS účtem, který souběžně přepisuje adresáře
  mezi kontrolou a přístupem; úložiště musí vlastnit důvěryhodný účet a mít
  omezená práva. Produkční stav těchto práv nebyl v této relaci ověřován.
- Tento dokument uzavírá konkrétní statický a regresní řez. Úplný penetrační
  audit všech rolí, obchodních operací, provozní konfigurace a souběhu není proveden.
- Změny jsou určeny pro revizi přes PR; merge, deploy a provozní přejímka se
  evidují samostatně. Další krok: revize PR a výsledků CI.


Úplné ověření nejprve narazilo na výchozí limit 128 MB, poté na dvě vlastnosti
přenosného runtime: jméno binárky `php8.4` místo `php` a chybějící knihovnu
`libargon2` v procesu s úmyslně prázdným prostředím. Samostatná diagnostika
reprodukovala obě příčiny bez aplikačního kódu. Po opravě pouze `/tmp` runtime
prošlo cílených 9 testů / 72 assertions a následně celá sada 2 381 / 47 789.
Nebyly měněny aplikační testy ani jejich očekávání kvůli prostředí.

Předání: [PR #391](https://github.com/KovoPraha/evidenceTreninku/pull/391),
vlastní vzdálená větev `codex/security-audit-20261108`, implementační commit
`b52a989106a62553778400158c5f74b62f0ee18c`. Obsah byl uložen přes GitHub
connector, nikoli shellovým pushem. CI čeká na dokončení; merge / deploy /
provozní přejímka NOT RUN. Lokální kopie odpovídá obsahu předání.

## UIUX-SEC-01

21. 12. 2026 · Marek / vývoj KIS. Na větvi úklidu převzít dva rozpracované body z `codex/uiux-security-audit-20261201`. Příjemce oznámení vložit jako text, ID ověřit. U push zobrazit úspěch až po potvrzení. Ověřit se syntetickými daty včetně zamítnutí serverem. Výběr příjemců a 12 testů hlavičky v Node PASS. Úplná přejímka zařízení otevřená. [Koordinace](verification/branch-documentation-audit-20261121/RESULTS.md#doc-branch-close-02).

### Odložený audit P15

[Audit #386](verification/pr380-security-audit-20261108/RESULTS.md) identifikoval v návrhu #380 přepsání Referrer-Policy no-referrer. Před návratem P15 sjednotit hlavičky a ověřit výslednou HTTP odpověď. Tento nález není doložen na produkci.
