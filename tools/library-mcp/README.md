# Osobní propojení Trenérské knihovny

Součást [KIS-KNIHOVNA-02](../../docs/KIS_TRENERSKA_KNIHOVNA_2026-12-18.md#kis-knihovna-02). Oba vstupy jsou volitelné. Výchozí stav je vypnuto. Služba v tomto adresáři běží odděleně od PHP a běžné nasazení KIS ji na web nezkopíruje.

## Samostatné mobilní vložení

V neveřejné konfiguraci KIS nastavte `KIS_LIBRARY_IMPORT_OWNER` na desetinné ID ověřeného pracovního účtu vlastníka v tabulce treneri. Nespoléhejte na pořadí uživatelů ani na jediné aktuální pověření. Ponechte `KIS_LIBRARY_MCP_SHA256` prázdné, dokud není připravena samostatná služba. Lze použít proměnné prostředí nebo stejnojmenné konstanty config.php. Definovaná konstanta má přednost. Databáze potřebuje existující migraci knihovny. Nemění se přepínače statistik.

1. V pozici Trenér otevřete Trenérskou knihovnu → **Vložit z ChatGPT**. Vlastník musí mít současně skutečnou pozici Trenér a pověření šéfredaktora.
2. V oddílu Pokyn pro ChatGPT zvolte **Kopírovat pokyn**. Vložte ho do mobilního vlákna s hotovým textem.
3. Do jednoho pole v KIS vložte celý blok KIS 1. V náhledu ověřte čísla, kapitoly, odkazy a zařazení. Při chybě opravte blok.
4. **Uložit koncept** otevře editor. Před případným vydáním doplňte publikum, soubory a interní odkazy. Do té doby přístup odpovídá běžnému soukromému konceptu.

## Samostatná služba MCP

Pro uživatele s možností připojit vlastní server v [ChatGPT na webu](https://help.openai.com/en/articles/12584461-connecting-custom-mcp-servers-in-chatgpt). Přístup z konkrétní mobilní aplikace ověřte zvlášť. Zápis jde přes samostatnou službu Pythonu, která přijme finální text, ověří oprávnění a předá jej přímo do KIS. GitHub OAuth je zde zvolen pro ověření identity vlastníka. Článek do GitHubu neodesíláme. Nikdy nezadávejte tajemství do konverzace.

### Příprava

- Použijte samostatný proces s neveřejným, zapisovatelným a trvalým domovským adresářem pro data OAuth. Podporovaný provozní tvar je jedna instance za reverzní proxy na samostatném HTTPS hostiteli bez prefixu cesty. Na lokálním portu 8765 služba očekává původní hlavičku Host. Předejte i metadata OAuth, registraci, souhlas a callback. Nezaznamenávejte těla požadavků, klíče, cookies, autorizační hlavičky ani query parametry OAuth. Na vstupu omezte velikost požadavku a četnost volání.
- Založte samostatnou [GitHub OAuth aplikaci pro FastMCP](https://gofastmcp.com/docs/integrations/github), návrat na `/auth/callback` na veřejném hostiteli služby. Rozsah `read:user`. Ověřte číselné ID vlastníka vůči jeho účtu GitHub. Je odlišné od ID trenéra v KIS.
- Pro adaptér vygenerujte privátně náhodný klíč o 32 bajtech zapsaný jako 64 malých hexadecimálních znaků. Uložte jej pouze do správce tajemství adaptéru. KIS obdrží do `KIS_LIBRARY_MCP_SHA256` jen hexadecimální SHA-256 textového klíče bez koncového odřádkování. KIS přijímá pouze JSON POST přes HTTPS na pevný cíl v server.py. Nepředávejte hlavičky z prohlížeče, redirecty se nenásledují.
- Nastavte proměnné pouze na straně procesu.

| Proměnná | Hodnota |
| --- | --- |
| KIS_MCP_ORIGIN | Veřejný HTTPS origin adaptéru bez koncového lomítka |
| KIS_CHATGPT_CALLBACK | Přesná [návratová URL klienta ChatGPT](https://developers.openai.com/plugins/build/auth) z nastavení propojení, bez zástupných znaků |
| KIS_GITHUB_OWNER_ID | Povolené číselné ID GitHub |
| KIS_GITHUB_CLIENT_ID, KIS_GITHUB_CLIENT_SECRET | Údaje samostatné OAuth aplikace |
| KIS_DRAFT_KEY | Samostatný klíč pro přenos do KIS |

### Spuštění a kontrola

V tomto adresáři a v samostatném virtuálním prostředí Pythonu 3.14 proveďte následující příkazy. Testy používají simulované přihlášení a dopravu, nevyžadují provozní údaje.

```sh
python -m pip install -r requirements.txt
python -m unittest -v test_server
python server.py
```

V nastavení pluginů ChatGPT přidejte vlastní MCP server s cestou `/mcp`, použijte OAuth a dynamickou registraci klienta. Před udělením souhlasu ověřte shodu callbacku. Při prvním nastavení lze nejprve spustit službu s povoleným pouze standardním callbackem `https://chatgpt.com/connector_platform_oauth_redirect`. Jakmile ChatGPT zobrazí adresu pro konkrétní propojení, nastavte přesně tuto adresu a restartujte. Nástroj má být dostupný pouze v osobním propojení s potvrzením zápisu. Ověřte, že existuje jediná akce `create_library_draft`. Přihlaste se povolenou identitou a až po souhlasu s testovacím zápisem použijte syntetický článek.

> Ulož poslední schválenou verzi do Trenérské knihovny jako nový koncept. Vrať mi odkaz do editoru.

Ověřte ID a otevření soukromé verze. Pokud je odpověď nejasná, zkontrolujte Koncepty a opakujte pouze se stejným blokem. Žádné automatické vydání. Přístup do KIS i po otevření odkazu vyžaduje samostatné přihlášení.

### Odvolání

Vyprázdnění `KIS_LIBRARY_MCP_SHA256` a načtení nové konfigurace vypne strojové volání a ponechá mobilní vložení. Odpojte plugin, odvolejte souhlas OAuth a podle potřeby zastavte adaptér. Vyprázdnění `KIS_LIBRARY_IMPORT_OWNER` zavře oba vstupy bez změn článků. Zkontrolujte odmítnutí dalšího zápisu. Při změně vlastníka vždy zrušte dosavadní přihlašovací údaje a vazby před novým nastavením.
