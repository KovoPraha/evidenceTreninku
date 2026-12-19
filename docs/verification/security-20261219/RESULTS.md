# SEC03 · ověření 19. 12. 2026

[Plán, rozsah a oprava](../../SECURITY_AUDIT_2026-11-08.md#sec03) · výchozí main 1be4bef1, Windows, PHP 8.2.12, PHPunit 11.5.56, syntetická data.

| Kontrola | Výsledek |
| --- | --- |
| Místní režim a obnova přístupu | 2 FAIL před změnou. Po změně PASS včetně zachování náhledu na místním Windows a zařazení zprávy do testovací fronty. Bez skutečného odeslání. |
| SessionSecurityTest, PasswordResetRequestPageTest, PasswordResetWiringTest, ContentSecurityPolicyTest | PASS 23 testů, 15 965 kontrol |
| AnonymousSweep před změnou a po ní | PASS dvakrát, vždy 278 chráněných + 2 CLI, 0 chyb. GET a POST proti dočasnému serveru se SQLite. 38 veřejných výjimek evidováno, jejich odpovědi tato kontrola netestuje. |
| Composer validate --strict, audit --locked | PASS, žádné hlášené advisories v době kontroly |
| Syntaktická kontrola podle git ls-files | PASS 1 878 souborů PHP přes TOKEN_PARSE, 57 JS přes node --check včetně iOS skriptu v režimu modulu. Bez závěru o chování. |
| Styl PHP | PASS tři změněné soubory. V helperu je i mechanická úprava PSR-12, pravidla CSP zůstala zachována. |
| Android a iOS | Čtení manifestu, záloh, KisApi, WidgetStore a Scriptable. Oba klienti používají pevnou HTTPS adresu, odmítají přesměrování a používají AndroidKeyStore nebo Keychain. Android zakazuje cleartext a zálohu předvoleb. Fyzická zařízení NOT RUN. |
| Celá sada | Probíhá, rozhodující čisté Linux CI. |

Plošná automatizovaná kontrola a cílená revize. Ruční revize každého řádku, kompletní kombinace rolí, běžící Apache, reálné integrace, účty, produkční data, průnikové testy a lidské UAT NOT RUN. Stav nasazení tímto záznamem neměníme.
