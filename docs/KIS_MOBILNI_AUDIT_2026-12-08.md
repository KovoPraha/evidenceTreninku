# KIS-MOBILE-01 — audit a zlepšení mobilního KIS

Stav 8. 12. 2026: audit a první etapa hotové, veřejné ověření PASS, přihlášená a fyzická přejímka otevřené, další změny KONCEPT. Vlastník produktu je zadavatel KIS, technický vlastník vývoj KIS. [Registr](WORK_PLAN_CURRENT.md#kis-mobile-01). Větev `codex/kis-mobile-audit-20261208`, izolovaný worktree `C:/Users/Marek/.codex/worktrees/kis-mobile-audit-20261208/evidencePavel`, základ `45d071f2`.

Zadání dovoluje audit, poté implementaci a testování. Nejprve se předloží zjištění, priority a návrh podle rolí. Syntetické scénáře běží na localhostu v samostatné DB, produkční ověření je čtecí. Přihlášená přejímka na skutečných telefonech a případné vydání se evidují samostatně.

Rozsah zahrnuje veřejné přihlášení, registraci, objednávky a rezervace; přihlášeného člena a rodiče (dítě, kroužky, omluvy, náhrady); trenéra (tréninky, detail, soupiska, docházka, editace); správce (plánování, soupisky, členové, přehledy). Předchozí práce: [UI-UX-AUDIT-01](UI_UX_AUDIT_2026-12-01.md), [tréninky a náhrady](TRAINING-RSVP-AND-MAKEUPS-2026-10-14.md).

Akceptace auditu: ověřit 360, 390, 430 a 1440 CSS px, úlohy podle rolí, čitelnost, dotyk, skutečný posun stránky a lokální posuv tabulek. Doložit prohlížeč, měření, reprodukci, prioritu, návrh a neprovedené kontroly. Další krok je přihlášená produkční přejímka a ověření na skutečných telefonech. [Ověření](verification/kis-mobile-20261208/RESULTS.md).

## Technické řešení

KIS používá společné PHP stránky, Bootstrap, `app-ui.css` a lokální styly jednotlivých obrazovek. Viewport sleduje šířku zařízení. Veřejná hlavička má sbalovací navigaci, pracovní část vysouvací menu podle pozice. Součástí zdrojů jsou také manifest pro režim standalone a service worker pro Web Push. Používají stejné URL jako web. Projekt neobsahuje samostatné klientské rozhraní pro Android ani iOS. Instalace na plochu a doručení push zpráv jsou mimo rozsah tohoto auditu.

## Návrh podle rolí

| Oblast | Mobilní zobrazení |
| --- | --- |
| Přihlášení a registrace | Jednosloupcový formulář. Zřetelné rozlišení rodičovského, sportovního a pracovního vstupu. Akce na celou šířku, popisky přímo u polí, chyby u konkrétního vstupu. Při registraci nejdřív zvolit účel a zobrazit potřebná pole. |
| Rodič a člen | Přístup ke sportovnímu přehledu přímo z horní lišty. V přehledu začít nejbližším tréninkem, jménem dítěte a akcemi účasti; přímý odkaz na náhrady. V kartách kroužků zvýraznit období, dítě, místo, stav a další krok. Rezervace a objednávky rozdělit na aktuální a historii, stav a detail ukázat v každé kartě. Členské předpisy začínají splatnou položkou a odkazem na doklad či platbu. |
| Trenér | Denní agenda s časem, skupinou, místem a přímou akcí Docházka. Detail drží pohromadě účastníky, trénink a úpravu. Souřadné volby docházky, počty vyplněných osob a dostupné uložení; pole důvodu po výběru omluvy. Úpravy tréninku po sekcích, s viditelnou primární akcí a zachováním všech polí. |
| Administrace | Denní a týdenní seznam plánů s filtrem a přesunem tlačítkem. Členové a soupisky mají mobilní výběr, vyhledání a detail; u každé položky zobrazit dostupné hlavní akce. Široké tabulky pro hromadnou práci zachovat s označeným vnitřním posuvem a přístupnými záhlavími. |

[Koncept tří mobilních obrazovek](verification/kis-mobile-20261208/navrh.png). [Současné veřejné přihlášení na 390 px](verification/kis-mobile-20261208/pred-prihlaseni.png).

## Pořadí práce

- Rychlé opravy: zvýraznit vstup do sportovního přehledu, zpřehlednit účtovou navigaci, sjednotit dotykové cíle hlavních akcí na 44 px a pole na 16 px tam, kde to chybí, upravit zalamování. U docházky zpřístupnit uložení a u plánovače zvětšit stávající dotykové akce. Ověřit změny proti výchozí stránce na desktopu.
- Větší změny: mobilní seznam podle úloh a dní, sjednocení přehledu dítěte a termínů, karty objednaných kroužků, průchod náhradou, zhuštění formuláře docházky při dlouhé soupisce, kartové přehledy členů a soupisek s návazností na hromadné operace. Po každé etapě ověřit, že rozhraní zachovává stav, dostupné akce, validaci a oprávnění.
- Výstupní podmínky: bez posuvu celého dokumentu, čitelné neuseknuté popisky a stav, funkční menu a formuláře při dotyku, stejný výsledek serverových akcí; Safari na skutečném iPhonu a Chrome na skutečném Androidu ověřit odděleně.

## Nálezy a závažnost

| Priorita | Problém a reprodukce | Výsledek etapy |
| --- | --- | --- |
| Vysoká | Rodič otevře web na 390 px. Vstup do sportovního přehledu vyžaduje rozbalení hlavního menu. Omluva a náhrada jsou až v delším přehledu. | Přímý odkaz na přehled v horní liště, účtové položky se rozbalují v toku menu. Zkrácení cesty mezi dítětem, omluvou a náhradou patří do dalšího návrhu. |
| Vysoká | Přihlášený rodič v naplněných Moje kroužky na 390 px. Objednaná období mají prostor 364 px a obsah 507 px, druhá tabulka 364 a 380 px. | Obě tabulky se na mobilu skládají do karet se stejnými údaji a akcemi. Syntetický scénář na 390 px má po úpravě nula vnitřních posuvů. |
| Vysoká | Trenér otevře docházku s delší soupiskou. Čtyři volby stavu mají klikatelné popisky, ale opakované pole pro důvod zvyšuje délku a uložení je pod seznamem. | Na mobilu se důvod odkryje při volbě Omluven a tlačítko zůstává u spodního okraje při průchodu seznamem. |
| Vysoká | Registrář otevře naplněnou správu soupisek na 390 px. Naměřeno 364/498 px u historie vazeb a 332/414 px u druhé tabulky. Přehled členů má také vlastní vodorovný posuv. | Přehled členů a historie vazeb mají pojmenovanou oblast pro posuv a mobilní popisek. Mobilní karty a prioritní akce patří do další etapy. |
| Střední | Plánovač, 390 px. Pracovní menu má 40 px na výšku, některé výběry mají 38 px a text 15 px. Datum či stav v existujících kartách mohou zůstat dále od hlavních akcí. | Nabídka a pole filtrů mají na mobilu minimálně 44 px, vstupní text ve filtrech 16 px. Dotykový přesun využívá stávající tlačítko. |
| Střední | Registrace a různé přístupové cesty. Na vzorku veřejných tras se přihlašovací formuláře i registrace vejdou na mobil. Význam výběru účelu a rozcestí vstupů vyžaduje obsahovou přejímku. | Zachována funkční formulářová vrstva. Sjednocené přístupové rozcestí zůstává návrhem. |

## Předání první etapy

Změny jsou zaměřené na prezentaci do 767,98 CSS px. Obsah a akce kroužků vykresluje stejná tabulka v mobilním a desktopovém rozvržení. Docházka používá původní formulář; starší prohlížeč bez selektoru `:has()` ponechá pole důvodu viditelné. Implementace je sloučená v [PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608). Produkční stav dokládá [CURRENT_STATE](CURRENT_STATE.md), výsledek čtecího ověření protokol. Přihlášená a fyzická přejímka jsou otevřené. Zbytek návrhu zahrnuje denní agendu, sjednocení práce s termíny a kartové zobrazení členů a soupisek.

[Matice testů, snímky a meze](verification/kis-mobile-20261208/RESULTS.md).

## Schválené vydání první etapy

Vlastník 8. 12. 2026 povolil opravit případné chyby kontrol, po zeleném CI sloučit [PR #608](https://github.com/KovoPraha/evidenceTreninku/pull/608), nasadit první etapu a ověřit živý mobilní web. Před sloučením zkontrolovat celý výsledek kontrol přesného head commitu a změny souběžně sloučených PR. Produkční vydání poběží chráněným workflow `deploy-production.yml` z ověřeného `main` s `potvrzeni=NASADIT`, `uat_schvaleno=false` a `importovat_krouzky=false`.

Po vydání ověřit stav a SHA workflow, zálohu, migrace, aktivaci a základní HTTP kontrolu. Na webu `https://kis.kovopraha.cz` ověřit živý asset, veřejné mobilní trasy a nabídku ve šířkách 360, 390 a 430 px plus desktop. Přihlášené zobrazení prověřit čtením podle dostupných oprávněných účtů. Produkční ověření nevyžaduje zápisy docházky, rezervací, plateb ani novou přípravu testovacích dat.
