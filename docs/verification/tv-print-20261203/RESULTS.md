# Tisk TV panelů a správa obrazovek — 3. 12. 2026

Navazuje na TV-SCHEDULE-01 a [PR #575](https://github.com/KovoPraha/evidenceTreninku/pull/575).
Rozsah a návod jsou v [TV programy](../../TV-PROGRAMY.md#tisk-a-správa-obrazovek).
Nová migrace `20261203123000_tv_screen_name` přidává volitelný název do
`tv_programs`, bez nové tabulky. Porovnání historických profilů čtení
počítají s přesným přírůstkem jednoho dalšího ID.

| Kontrola | Výsledek |
| --- | --- |
| Cílené PHPUnit | PASS, 25 testů a 242 kontrol, včetně českých názvů, samostatného názvu obrazovky, kombinovaných filtrů, volby uložené verze a A4 MediaBox. |
| Místní MariaDB 10.4.32 | PASS, celý katalog `bin/migrate.php --apply`, `--check` na syntetické základně a TV smoke. |
| Přehrávač | PASS, 6 scénářů `node --test tests/Support/TvPlayerSmoke.cjs`. |
| Prohlížeč Chromium | PASS, syntetický účet Obsluha TV, založení a přejmenování obrazovky, vyhledání bez diakritiky, filtr názvu/stavu/adresy, předchozí/další snímek v omezeném seznamu a stažení PDF pro A5 a A6. Anonymní PDF vrací 302 na přihlášení. |
| Skutečný formát a obsah PDF | PASS, Poppler vizuálně na všech sedmi stranách vzorků A4, A5, A6 a publikované verze. Stránky mají 841,89 × 595,28 pt, A4 na šířku. A5 má dva rámy vedle sebe a při lichém počtu prázdnou polovinu. Obrázek, český text, pozadí, několik fontů a popisky jsou viditelné. |
| Extrakce textu | PASS, šest PDF souborů včetně dvou HTTP stažení z prohlížeče, české znaky, pořadí, správný počet stran a vypnutý panel z uloženého konceptu i při aktivním filtru. |
| Celý povolený rozsah 100 snímků | PASS, místní syntetický koncept s opakovaným obrázkem a více fonty. Výchozí A5 má 50 stran A4 na šířku, PHP 8.2 zaznamenalo špičku 18 MiB přidělené paměti. |
| Fyzický tisk, nasazení a kontrola na skutečné TV | NOT RUN. Produkční vydání a praktická přejímka čekají na schválený provozní postup. |

Všechny obrázky a přihlašovací údaje v testu byly syntetické. Provozní data
nebyla použita. Render a ukázkový soubor jsou mimo Git.

## Přihlášené produkční ověření exportu

**PASS, 3. 12. 2026.** Návaznost na TV-SCHEDULE-01.
Vlastník požádal o ověření běžného stažení a přihlásil se do produkčního KIS.
Vývoj KIS použil existující pozici Obsluha TV a po kontrole vrátil původní pozici.
Větev záznamu je codex/tv-pdf-production-uat-20261203.

Ve všech třech programech dostupných ve výchozím seznamu zůstaly zvolené
**Uložený koncept**, **Všechny snímky** a **A5 · 2 panely vedle sebe na A4**.
Soubory byly staženy přímo tlačítkem **Stáhnout PDF**. Počet, názvy a pořadí
panelů v editoru odpovídají popiskům a vykresleným panelům v PDF.

| Program | Panely v PDF / editoru | Listy A4 |
| --- | ---: | ---: |
| č. 1, testovací | 6/6 | 3 |
| č. 2, testovací pro fyzickou TV | 2/2 | 1 |
| č. 3, Klubovna | 2/2 | 1 |

Rozbor v PyMuPDF a vizuální kontrola všech pěti vykreslených listů potvrdily
formát A4 na šířku (297 × 210 mm), v každé polovině právě jeden panel s
poměrem obrazu 16 : 9 a svislou přerušovanou čáru v 148,5 mm od levého okraje.
Ověření proběhlo stažením existujících konceptů. Žádný z vybraných konceptů
neobsahoval vypnutý panel. Ověření vypnutého panelu je doložené výše v místním
syntetickém scénáři. Fyzický tisk a skutečná TV zůstávají NOT RUN.
