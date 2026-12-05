# TRAINING-TELEGRAM-01 — vydání 4. 12. 2026

Vlastník autorizoval napojení pouze pro svůj již existující trenérský účet.
Osobní identifikátory a credentials nejsou součástí tohoto protokolu.

## Integrace a vydání

- [PR #563](https://github.com/KovoPraha/evidenceTreninku/pull/563) sloučen
  po 14/14 zelených kontrolách; merge SHA c1c9e945a65c4f568dbcc5cc8c78804c91ab6710.
- Finální PR HEAD 6b9778d2892de7f68f4d22b5ca9fab11d00ab2d7:
  [testy a obě MariaDB](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47412867049),
  [historie HTTP/Chrome a native](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47412866747),
  [PHP quality](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47412866510),
  [dokumentace](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47412866699) PASS.
- Místní PHP 8.3 po opravě JWT: 2612 testů / 61588 tvrzení PASS.
  Composer audit bez nálezů; pouze jwt-library 4.2.8 → 4.2.10.
- [Chráněný deploy 47415308056](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47415308056)
  SUCCESS na c1c9e945. Vstupy potvrzeni=NASADIT, uat_schvaleno=false,
  importovat_krouzky=false.
- Ověřená produkční záloha, migrace current=true/pending=[], beze změny
  otisků dosavadních VS, HTTP index 200, privátní konfigurace HTTP 403.
  Import kroužků přeskočen. Žádné skutečné tréninky ani zprávy nevytvořeny.
- Živý anonymní training_bot_api.php?action=plans vrací HTTP 401.

## Čtecí předaktivační kontrola

[Probe 47416375939](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47416375939)
SUCCESS:
ok=true, read_only=true, exact_active_coach=true,
enabled=false, legacy_enabled=false, binding_count=0,
expected_binding=false, credentials_match=false, target_only=false,
messages_sent=0, training_mutations=0.

Probe ověřil přesný vlastníkem uvedený aktivní účet s trenérskou pozicí.
Nevytvářel účet, neměnil role ani serverovou konfiguraci.
Vazba a service hashe ještě nejsou aktivované; false u jejich porovnání je
před aktivací očekávaný výsledek. Dočasný GitHub environment secret
TRAINING_BOT_CONFIG_JSON po probe odstraněn; lokální nezávislé klíče zůstaly
v privátním úložišti 0600. Pomocné serverové soubory workflow uklidil.

## Lokální část a další krok

Bot [PR #1](https://github.com/KovoPraha/klubovy-asistent/pull/1) sloučen
jako c82f97ac277461ca1b79dd7690f2d956fb6589b1. Samostatná instalace,
BPF/firewall, nepřístupnost osobních souborů/socketů, autentizovaný Telegram
a celá syntetická hlasová cesta pod systemd sandboxem PASS (110,56 s).
Dočasné testovací jednotky odstraněné. Bot je vypnutý; modelové služby
po zkoušce zastavené a při aktivaci je spustí jeho systemd závislost.

Telegram dosud neobsahuje párovací zprávu vlastníka. Nepřiřazovat první
náhodný účet ani neodvozovat Telegram ID z loginu KIS. Po doložené párovací
zprávě doplnit privátní konfigurační secret, použít enable/ TRAINING-BOT,
ověřit probe s jedinou správnou vazbou a shodnými hashi, čtecí plans
a odmítnutí jiného Telegram ID. Potom BOT_ENABLED=true a enable/start
klubovy-asistent.service. Toto napojení jediného vlastníka je již autorizované;
nejde o nový požadavek na schválení.

Živý hlasový pilot, první skutečný zápis, Windows/WSL autostart po rebootu
a zapojení Ricky runtime NOT RUN. Plán zůstává částečně otevřený.
