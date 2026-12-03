# Společné produkční vydání TV a WhatsApp

Vlastník 3. 12. 2026 schválil merge a koordinované nasazení.
[TV plán](../../TV-PROGRAMY.md#schválené-produkční-vydání),
[WhatsApp plán](../../WHATSAPP_SKUPINY_2026-12-03.md).

- Integrované [PR #575](https://github.com/KovoPraha/evidenceTreninku/pull/575)
  prošlo 12/12 kontrolami na `796e6edd` a bylo sloučeno jako
  `0edd96359a0daf50c8d6e9b90e67b97bd938e1c7`. Výchozí main už zahrnoval
  [#574](https://github.com/KovoPraha/evidenceTreninku/pull/574) s WhatsApp
  a navazující dokumentaci [#576](https://github.com/KovoPraha/evidenceTreninku/pull/576).
- Před vydáním odpověděly titulní stránka, přehrávač i JSON kanál `/tv/1`
  HTTP 200. JSON nesl revizi 9 a 6 snímků. Anonymní administrace a PDF
  přesměrovaly 302 na přihlášení. Nová sada TV písem vracela 404.
- Chráněný [běh 47143231226](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47143231226)
  byl spuštěný na uvedeném SHA jako společné vydání se vstupy
  `uat_schvaleno=false` a `importovat_krouzky=false`.

## Výsledek běhu a následné ověření

| Brána | Výsledek |
| --- | --- |
| Chráněný produkční běh | SUCCESS, 3. 12. 2026 v 16:54 CET na SHA `0edd96359a0daf50c8d6e9b90e67b97bd938e1c7`. Interní testy, ověřená produkční záloha 403 tabulek a 2 triggerů, migrace `current=true`, `pending=[]`, kontrola zachování VS, aktivace a HTTP smoke PASS. Import produktů kroužků přeskočen. |
| Veřejná TV a KIS | HTTP 200 na titulní stránce, `/tv/1` a jeho JSON. Revize 9 a 6 snímků odpovídají výchozí kontrole, JSON identifikuje přímé vysílání `direct:1`. |
| TV písma a anonymní ochrana | CSS písem i ověřený soubor WOFF2 HTTP 200, SHA-256 shodné s vydaným kódem. Anonymní administrace i export PDF HTTP 302 na přihlášení. |
| WhatsApp, nezávislá anonymní kontrola | Administrace HTTP 302 na přihlášení, přímá pozvánka HTTP 403. Ověření hlavičky pozvánky a přihlášenou přejímku vede samostatná agenda WhatsApp. |
| Přihlášené produkční UAT při vydání | NOT RUN pro skutečný export PDF, fyzický tisk, fyzickou TV i WhatsApp pilot. Produkční TV harmonogram a skutečné pozvánky nebyly v rámci vydání měněny. |

Následné [přihlášené ověření produkčního PDF](../../verification/tv-print-20261203/RESULTS.md#přihlášené-produkční-ověření-exportu) prošlo 3. 12. 2026.
