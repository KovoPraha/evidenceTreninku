# KIS-UX-02

21. 12. 2026 · Marek a vývoj KIS · SCHVÁLENO / ROZPRACOVÁNO · codex/kis-ux-overeni-20261221 v evidencePavel-ux-20261221. Navazuje na [#663](RESULTS.md), [#660](../../UI_UX_AUDIT_2026-12-01.md#kis-cesty-01) a sdílenou realizaci [#667](https://github.com/KovoPraha/evidenceTreninku/pull/667). Vlastník schválil realizaci, testování, zápis výsledků a koordinaci. Vydání základní větve řídí KIS-CESTY-02. Tento doplněk nemění přepínače ani produkční data.

V pořadí ověřit úplnost finančních úkolů, nákup kroužků a zboží, rezervace sportovišť, odpovědi rodiče a závodníka, provozní obsluhu a měření. Zachovat oprávnění a předchozí měsíční plány. Podmínkou je izolovaná databáze, místní prohlížeč a následně samostatná lidská přejímka podle scénářů obou auditů.

## Rozdělení práce

Základ d6d4f0f9 přebíráme přímo z #667, abychom nezdvojili dvě implementace. Původní codex/kis-ux-etapy-20261221 nezahrnovat do vydání. V prototypu prošla E1 (112 testů, 4 312 kontrol) i nákup dvou dětí v Chromium. Statická kontrola odkazu v E2 selhala v 1 ze 70 testů. Výsledky dále patří společné verzi. Další krok je ověření a doplnění finanční fronty pro placené lekce bez objednávky.
