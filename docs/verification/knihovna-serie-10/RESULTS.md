# KIS-KNIHOVNA-10 · Vydání soukromých sérií

28. 12. 2026 · Marek a vývoj KIS · `codex/kis-knihovna-serie-doklad-10` v `ep-knihovna-10-doklad`.
[Plán](../../KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-10) · [Aktuální vydání a přepínače](../../CURRENT_STATE.md)

Vlastník schválil provozní dokončení etap 1–3. Příprava zůstává soukromá. Bez změny přístupů trenérů, vložení ukázkového obsahu, vydání článků nebo potvrzení UAT. Etapy 4–9 zůstávají návrhem.

## Podklady a příprava

- [#688](https://github.com/KovoPraha/evidenceTreninku/pull/688) zahrnuje i obsah uzavřeného [#687](https://github.com/KovoPraha/evidenceTreninku/pull/687). [Testy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52291603743) PASS včetně přerušené migrace, opakování a obnovy. Prohlížeč, simulace telefonu a soubory S1–S9 v rozsahu uvedeném v plánu. S10 obnova na syntetických datech PASS, návrat živé aplikace na starou verzi NOT RUN.
- [První nasazení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52300878657) FAIL před SSH. Krok instalace bez vývojových balíčků nemohl najít požadovanou závislost. Bez zásahu do serveru, žádná rozpracovaná migrace.
- [#689](https://github.com/KovoPraha/evidenceTreninku/pull/689) · [Testy opravy](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52301587487) PASS. Sloučeno jako 067f7d3e se shodným stromem souborů. Kontrola obsahu balíčků, skutečná místní instalace bez vývojových závislostí a kontrola platformy PASS. Samostatná simulace přepínání včetně odebrání pověření a opakování PASS.
- Soukromý projekt ze zdroje 83bbc381, sestavení 7d1ede2d. Kontrola rozdílu, testy a validace balíku PASS. Zachovat stávající identitu a oprávnění.

## Výsledek na produkci

- [CI main](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52304266072) a [vydání](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52306811367) PASS. Ověřená záloha, migrace 20261228123000, kontrola stávajících oprávnění před a po aktivaci, HTTP a úklid PASS. [Kontrola vydání, účetnictví a skladu](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52307714244) PASS, [databázové kontroly](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52307856198) 16/16 PASS.
- [Web](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52307980249), [čtení](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52308126312) a [zápis](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52309443504) PASS. Každý krok samostatně zálohoval a změnil konfiguraci. Druhý proces ověřil shodu SHA, otisk migrace, načtení přehledu, jediný stávající oprávněný účet a vypnutý sběr statistik i času. Žádné nové pověření. Nepřihlášený prohlížeč skončil na přihlášení (302).
- Původní hledání článků v MCP PASS. Po první změně měla dlouho otevřená relace Codexu stále šest původních nástrojů. Soukromý web proto nabízí vlastní kontrolu. Verze 9 FAIL pro přímé volání /mcp z prohlížeče, požadavek nebyl vidět v obsluze. Verze 10 volá stejnou obsluhu na serveru. Ověřený vlastník kliknutím vyvolá pouze seznam nástrojů a pevně určené čtení přehledu. Do prohlížeče se nevrací články, série, přihlašovací údaje ani pracovní texty. Negativní test jiné identity a chybného požadavku PASS.
- Verze 10, zdroj 2e7e011a. Skutečné přihlášení vlastníka na webu doplňku a čtení ze živého KIS PASS. Při čtení sedm nástrojů, po zapnutí zápisu deset. Výsledný seznam zahrnuje `read_series_plan`, `edit_series_plan`, `save_series_text`, `edit_series_assets`. Ruční obnovení seznamu v nastavení ChatGPT potvrzeno. Opraven původní popis z doby bez přístupu ke KIS. Přístup k projektu zůstal pouze vlastníkovi.
- Pro obnovu zdrojů z 83bbc381 použít postupně [změnu sérií](private-site.patch) a [změnu kontroly](private-check.patch). Předem ověřit čistý stav, LF a `git apply --check`. Bez přenosu konfigurace účtu.
- NOT RUN · Výběr nových nástrojů přímo v tomto původním vlákně Codexu (stále původní nabídka), zápis přes MCP do reálné série, fyzický telefon a úplné zkoušky výpadků. V produkci nebyla založena ani publikována žádná zkušební série nebo článek. Zápis a obnova ověřeny na izolovaných datech.

## První soukromá série přes web · 28. 12. 2026

Na výslovný pokyn vlastníka v přihlášeném KIS vytvořena soukromá série z vydaných článků. Bez vyplnění zamýšleného publika. Ověření nezveřejňuje názvy, adresy soukromé práce ani identifikátory.

- PASS · Před vytvořením prázdný přehled. Připojení pěti vydaných zdrojů z jedné skupiny bez kopírování textů. Po novém načtení sedí 5/5 titulů i jejich pořadí. Stav Plánováno je samostatný redakční údaj. Při opětovném čtení přes doplněk beze změny všech pět verzí článků.
- PASS · Přístup v pozici Trenér pod účtem vlastníka. Nepřihlášený přímý požadavek na detail vede na přihlášení s HTTP 302 a prázdným tělem. [Poslední produkční kontrola](https://github.com/KovoPraha/evidenceTreninku/actions/runs/52309443504) zjistila právě jeden způsobilý účet. Seznam i detail kontrolují vlastníka. Na stejném kódu izolované testy testSeries v CoachLibraryTest PASS 4/4, 80 ověření včetně odepření jinému trenérovi a dalšímu šéfredaktorovi.
- NOT RUN · Přihlášení pod účtem jiného člověka v produkci. Práce přes web neověřuje zápis z mobilního chatu.

## Provozní postup

1. Po kontrole main nasadit bez importu a bez schválení UAT. Ověřit migraci, živé vydání a databázi.
2. V chráněné konfiguraci vždy zadat přesné nasazené SHA. Zapínat `series-web`, `series-read` a nakonec `series-write`. Každý stupeň prověřuje identitu, načtení knihovny, konfiguraci po novém spuštění a vypnutou statistiku.
3. Pro soukromý doplněk zachovat původní projekt a příjemce. Ověřit čtení seznamu a nabídku nástrojů. Zápis zkoušet jen na schváleném obsahu.
4. Pro omezení použít v KIS `series-read` (SERIE-CTENI), `series-web` (SERIE-WEB) nebo `series-off` (SERIE-VYPNOUT). V doplňku odebrat odpovídající volby a znovu nasadit soukromou verzi. Vypnutí zachová uložené série. Nemazat tabulky ani předchozí revize.

## Přejímka na fyzickém telefonu

S11 · NOT RUN. V existujícím vlákně vybrat @Trenérská knihovna a požádat „Ukaž mi přehled mých soukromých sérií v KIS. Nic neukládej.“ Prázdný přehled je v pořádku. Poté na vybraném vlastním zadání nejprve zobrazit návrh, po potvrzení uložit soukromou sérii a ověřit v KIS pořadí, stav a kapitoly. Znovu otevřít v chatu. Připojit zkušební dokument s obrázky a v přihlášeném editoru ověřit kapitolu, umístění obrázků i opětovné načtení. Změnu nepublikovat. Pokud se nabídka v mobilu neobnoví, porovnat nové vlákno a znovu načíst nástroje ve správě doplňku. Přejímka původního DOCX z #666 zůstává oddělená.
