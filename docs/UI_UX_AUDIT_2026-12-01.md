# UI-UX-AUDIT-01 — hloubková kontrola rozhraní (1. 12. 2026)

Stav: NASAZENO / PŘIHLÁŠENÉ A LIDSKÉ UAT OTEVŘENÉ. Vlastník: vývoj KIS; zadání vlastníka 1. 12. 2026 povolilo kontrolu, přímé opravy a následně výslovně merge a deploy. Větev `codex/uiux-audit-20261201`, [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) sloučený do `main` jako `94536963`; worktree `C:\Users\Marek\Documents\Codex\evidence-uiux-audit-20261201`, původní základ `a90c1cc9`. Registr: [UI-UX-AUDIT-01](WORK_PLAN_CURRENT.md#ui-ux-audit-01--hloubková-kontrola-rozhraní-1-12-2026).

## UX-CESTY-01

[PR #663](https://github.com/KovoPraha/evidenceTreninku/pull/663) · Push a samostatné předání v draftu. Převzat souběžný main `9b98e959`. Kontrola dokumentace a diffu PASS. CI na PR, merge a vydání NOT RUN.

21. 12. 2026 · Audit HOTOVO, návrhy KONCEPT · [Registr](WORK_PLAN_CURRENT.md#ux-cesty-01). Marek / vývoj KIS, větev `codex/ux-cesty-20261221`, worktree `evidencePavel-ux-20261221`, základ `72edb146`. Samostatné zadání k auditu a návrhům. Bez implementace, změn v provozu a vydání.

Cíl je najít překážky od první volby po potvrzení a následnou obsluhu. Ověřit rodiče kupujícího kroužek, rodinu závodníka, jeho vlastní účet, posilovnu i dráhu a běžný e-shop. Na místní MariaDB s ukázkovými daty projít mobil a desktop, rozlišit odezvu a pracnost, projít pracovní pozice a návazné výjimky. Přijmout po doložení nálezů, priorit, ověřitelných cílů a mezí. [Výsledky a přejímka](verification/ux-cesty-20261221/RESULTS.md) a [matice 11 pozic](verification/ux-cesty-20261221/POZICE.md) samostatně doplňují [#660](https://github.com/KovoPraha/evidenceTreninku/pull/660). Další krok je výběr oprav vlastníkem. Navazuje na [správu](KIS_ADMIN_UX_2026-12-13.md) a [mobilní audit](KIS_MOBILNI_AUDIT_2026-12-08.md).

## Rozsah a postup

- Prověřit veřejné vstupní cesty, navigaci, e-shop, kalendáře, přihlášení a formuláře na desktopu i mobilu; podle dostupnosti oddělené syntetické databáze také role rodiče, sportovce, trenéra a správce.
- Kontrolovat dokončitelnost toků, srozumitelnost stavů, mobilní přetékání, klávesnici, přístupné názvy a reakci při chybě. U každého nálezu zapsat reprodukci, dopad, opravu a ověření před/po.
- Čtecí produkční průchod může doplnit lokální kontrolu, ale produkční zápisy, migrace, odeslání a skutečné platby nejsou tímto zadáním povolené.
- Opravit reprodukované vady v tomto worktree, otestovat cíleně, spustit kontrolu dokumentace a diffu, předat v PR. Merge, nasazení a lidská přejímka jsou samostatné kroky.

## Varianty, závislosti a akceptace

Přednost má skutečný prohlížeč proti pouhé statické prohlídce kódu; statická kontrola doplní stránky, které vyžadují nedostupnou roli. Závislostí pro přihlášené toky jsou výhradně bezpečné syntetické účty a oddělená testovací databáze. Akceptace: každý ověřený nález má reprodukční kroky a kontrolu po opravě; neověřené oblasti jsou výslovně `NOT RUN`; dokumentace, PHP syntaxe změn a `git diff --check` jsou PASS.

## Nález UI01 a volba opravy

Produkční anonymní katalog 1. 12. vykresloval všech 19 stránkovacích odkazů v jednom řádku; při 390 px byl `scrollWidth=561` a stránky 16–19 ležely mimo obraz. Stejná konstrukce by rostla s katalogem. [Rozhodnutí D2026-12-01-UI01](DECISION_LOG.md#d2026-12-01-ui01--omezené-stránkování-katalogu): zobrazit okno pěti čísel, první/poslední stranu, případné výpustky a předchozí/další; řádky se mohou zalomit. Oproti pouhému skrytí přesahu zůstane každá cílová strana dostupná. URL zachová kategorii, hledání a řazení.

## Zjištění, opravy a další krok

Zahájeno z čistého `origin/main`; cizí rozpracovaná hlavní kopie zůstala nedotčená. V anonymní produkci byl reprodukován UI01. V oddělené syntetické databázi byly prověřeny hlavní trasy rodiče, sportovce, trenéra, registráře a systémového správce. Opraven UI01 (stránkování a mobilní šířka), UI02 (automatické vyplňování přihlášení/registrace) a UI03 (ikona webu). Přesné počty, kroky, PASS/FAIL/NOT RUN a meze jsou v [protokolu](verification/ui-ux-audit-20261201/RESULTS.md). Úplná sada `composer test` prošla: 2570 testů, 60 830 assertions, 8 skipped; kombinovaný head `e1944ea7` po převzetí SEC02 měl 20/20 CI SUCCESS. Produkční vydání prošlo, další krok je přihlášené a lidské UAT relevantních rolí.

## Schválené vydání 1. 12. 2026

Vlastník výslovně zadal „sloučit a nasadit“ pro UI-UX-AUDIT-01. Rozsah této práce: změny [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565), bez nové migrace, importu, rozesílky nebo změny obchodních přepínačů. Souběžně schválený bezpečnostní [PR #564](https://github.com/KovoPraha/evidenceTreninku/pull/564) (SEC02) byl sloučen do `main` jako `b7d8bc94`; jediný následný deploy `main` zahrne oba PR. Před merge #565 převzít nový `main`, zachovat změny SEC02, ověřit slučitelnost a všechny CI kontroly přesného head commitu. Poté sloučit schválenou cestou, ověřit merge SHA v `main` a spustit výhradně `.github/workflows/deploy-production.yml` z `main` s `potvrzeni=NASADIT`, `uat_schvaleno=false`, `importovat_krouzky=false`. Workflow musí potvrdit předletovou kontrolu, zálohu, migrace bez čekajících kroků, aktivaci a HTTP smoke. Čtecí postcheck porovná živé assety a mobilní stránkování s nasazeným commitem. Při chybě zastavit další operace a ověřit skutečný živý SHA; technický deploy nenahrazuje přihlášené ani lidské UAT.

## Výsledek společného vydání 1. 12. 2026

Po převzetí SEC02 prošel přesný head `e1944ea7` 20/20 CI, [PR #565](https://github.com/KovoPraha/evidenceTreninku/pull/565) byl sloučen jako `94536963`. Jediný chráněný [deploy 46761328339](https://github.com/KovoPraha/evidenceTreninku/actions/runs/46761328339) z `main` na stejném SHA skončil SUCCESS: testy, předletová kontrola, ověřená produkční záloha, migrace, zachování variabilních symbolů, kontrola zdravotního indexu, aktivace a HTTP smoke. Import kroužků byl přeskočen; `uat_schvaleno=false`. Anonymní živý [postcheck](verification/ui-ux-audit-20261201/RESULTS.md#produkční-vydání-a-čtecí-postcheck-1-12-2026) potvrdil katalog, formuláře, asset a SEC02 403. Přihlášená produkční přejímka rodiče, sportovce, trenéra a registráře, fyzická zařízení a skutečné transakce zůstávají `NOT RUN`.
