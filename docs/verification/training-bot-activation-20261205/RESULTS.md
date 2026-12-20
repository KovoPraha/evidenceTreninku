# Aktivace jediného trenéra — 5. 12. 2026

ID TRAINING-TELEGRAM-01. Vlastník potvrdil odeslání párovací zprávy.
Přesný kód přišel v jednom soukromém chatu, from.id = chat.id, odesílatel není bot.
Číselná identita zůstává pouze v soukromé konfiguraci; žádné přiřazení odhadem.

## Server

- Implementační PR #563 sloučen jako c1c9e945; [vydání 47415308056](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47415308056) SUCCESS 4. 12.
- [Aktivace 47495471649](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47495471649) SUCCESS.
  Chráněný workflow main + production, nástroj z 1cae90a1; od vydané implementace beze změny.
  Soukromá záloha a atomická změna pouze pěti vlastních konfiguračních konstant.
- [Čtecí probe 47495530762](https://github.com/KovoPraha/evidenceTreninku/actions/runs/47495530762) SUCCESS:
  exact_active_coach=true, enabled=true, legacy_enabled=false, binding_count=1,
  expected_binding=true, credentials_match=true, target_only=true.
- Konfigurační workflow: messages_sent=0, training_mutations=0.
  Dočasný produkční secret TRAINING_BOT_CONFIG_JSON po ověření odstraněn.

## Ubuntu a skutečný Telegram

Bot /opt/klubovy-asistent, revize d1b853ee; BOT_ENABLED=true.
klubovy-asistent.service enabled a active/running, NRestarts=0.
Modelová jednotka active/exited a obě vlastní služby připravené.
Dříve ověřené oddělení od Rickyho zůstává: DynamicUser, vlastní data,
home/mnt/socket nepřístupné, konkrétní síťový allowlist a modelový firewall.

Čtecí probe ve stejné systemd izolaci PASS:
autentizovaný @KovoPraha_bot, žádný webhook, vlastní plans HTTP 200,
nepřiřazené Telegram ID 403, write credential nesmí číst historii,
Whisper HTTP 200 a extraktor health HTTP 200.
Za 29. 11.–5. 12. 2026 vráceno 0 vlastních plánů čekajících na evidenci.

První probe zachytil načítání modelů (NOT READY); po dokončení načtení
opakovaný probe PASS. Nešlo o problém oprávnění ani změnu firewallu.
Po startu worker zpracoval skutečnou párovací zprávu a Telegram přijal jeho
odpověď: inbox done, attempts=0, pending=0. Při kontrole submitted=0.
Obsah tréninků, tokeny ani osobní ID nejsou v důkazech/repozitáři.

## Rozsah přejímky a další krok

Aktivace a skutečná odpověď botem PASS. Celý hlasový tok byl dříve ověřen
syntetickým audionahrávkovým testem pod skutečnou izolací (110,56 s).
První skutečný trénink musí zvolit a nadiktovat vlastník: NOT RUN.
Žádný zkušební plán ani trénink nebyl v produkci vytvořen.
Při prázdném výběru zadat konkrétní starší datum nebo připravit plán na webu.
Rickyho read CLI a oddělený token existují; napojení jeho runtime NOT RUN.
Start služby při startu Ubuntu nastaven; start Ubuntu po restartu Windows
a chování uspání stanice nejsou touto aktivací ověřeny.
