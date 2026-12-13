# Lze dokončit práci v jedné pozici?

[KIS-ADMIN-UX-01](../../KIS_ADMIN_UX_2026-12-13.md) · [Levé menu, záložky a umístění jednotlivých úkonů](mapa.md) · 13. 12. 2026 · KONCEPT

**Většinu potíží lze řešit na konkrétní stránce.** Hospodář se například od přiřazení platby potřebuje vrátit na přehled plateb. Odkaz „Zpět na kartu“ ho posílá do evidence registráře. Opravit cíl návratu je jednodušší než dávat hospodáři další pracovní pozici.

## Co je v pořádku a kde pokračovat

| Pracovní pozice | Návaznost podle registru a kódu | Co předat nebo ještě ověřit |
|---|---|---|
| Registrář členů a KIS | Od seznamu má přístup k osobě, rodinné vazbě, soupisce, přihlášce i zprávám soupisce. [Současný přehled kroků](../../../includes/person_workflow.php) už zachovává identifikátor člena. | Zobrazit u člena stav obnovy. Pro běžnou kontrolu nemá uživatel přecházet do objednávek. Vydání dočasného hesla patří oprávněnému správci. |
| Správce systému | Pracovní účty a přidělení pozic jsou v jedné pozici. Spojit jejich vyhledávání a zachovat omezení delegovaného správce. | Svěření konkrétních dětí trenérovi je odpovědnost vedoucího sportu. Založení trenéra má skončit údajem, kdo skupinu přidělí. |
| Trenér | Plán → formulář tréninku → uložení → uzavření docházky jsou v dosahu jedné pozice. | Na kalendář s výsledky navazuje jiná agenda. Ověřit čtení výsledků a zachovat omezení rozsahu u dětí. |
| Vedoucí sportu | Plán, zápis i uzavření jsou výslovně sdílené s trenérem. Příprava období je sdílená s registrářem. | Odeslání zpráv soupisce registrářem nenahrazovat původní rozesílkou. |
| Koordinátor programů a sportovišť | Kalendář sportovišť, rezervace a individuální lekce jsou delegované. Otevřít od termínu s předvybraným sportovištěm. | Propojení placené akce s produktem může vyžadovat součinnost katalogu. |
| Správce katalogu e-shopu | Katalog, sklad a inventura jsou dostupné, vratky jsou sdílené. | Zpracovat zboží u vratky. Potvrzení peněz a účetní export předat hospodáři. |
| Zákaznická péče a objednávky | Objednávka → výdej → případ vratky zůstávají v jedné pozici. | Při výdeji stačí stav dokladu. Zápis do účetnictví a vratku peněz vede hospodář. |
| Hospodář a platby | Předpis, úhrada, doklad a export se vejdou do jedné pozice. Hospodář má navíc přístup k inventuře, vratkám a fakturám baru. | Potřebuje finanční souvislosti osoby nebo položky bez editace členské karty, katalogu a výdeje. |
| Obsluha TV | V hlavní nabídce jediný vstup do programu. Není důvod k další pozici kvůli orientaci v termínech. | Ověřit založení a změnu termínu v konkrétním programu při zkoušce. |
| Obsluha baru | Pokladna, kasa a evidence vlastní spotřeby jsou samostatné cíle téže pozice. | Pro vlastní spotřebu navíc zvláštní osobní povolení. Není-li udělené, vysvětlit, kdo ho spravuje. |
| Administrátor baru | Pokladna, kasa i vlastní spotřeba jsou sdílené s obsluhou, účetní podklady s hospodářem. | Nemíchat právo řídit bar a povolení vlastní spotřeby. [Rozdělení oprávnění](../../ADMIN-PRACOVNI-POZICE.md). |

## Dvanáct míst ke kontrole v přihlášeném KIS

U těchto odkazů **zdroj připouští uvedenou pozici a cíl ji v registru nepřipouští**. Podle stavu zakázky, dostupnosti záznamu, oprávnění i podmínek šablony se nemusí odkaz vůbec zobrazit. Jde o výsledek čtení zdrojů. Potvrzenou chybou pro uživatele bude až odkaz, který se mu skutečně nabídne a pak ho zastaví. Návrhy v tabulce zatím nejsou implementované.

| Pozice | Odkud a kam | Navržené dokončení bez přepnutí | Zdroje |
|---|---|---|---|
| Registrář | Přihláška → Nabídky a navazující období | U nabídky ukázat termín, cenu a místo ke čtení. Úpravu nabídky nechat koordinátorovi. | [club_program_admissions_admin](../../../club_program_admissions_admin.php) → [club_program_offers_admin](../../../club_program_offers_admin.php) |
| Koordinátor | Placená akce → Katalog | Ukázat vhodné produkty k propojení přímo u akce. Když produkt chybí, předat založení a zveřejnění správci katalogu. | [eshop_events_admin](../../../eshop_events_admin.php) → [eshop_produkt_admin](../../../eshop_produkt_admin.php) |
| Zákaznická péče | Po prodeji na místě → Účetní doklad | Ukázat stav vystavení u objednávky. Při chybě předat hospodáři s číslem objednávky. | [eshop_assisted_sale_admin](../../../eshop_assisted_sale_admin.php) → [accounting_documents_admin](../../../accounting_documents_admin.php) |
| Zákaznická péče | Výdej → Účetní doklady | Stejný stav a stejný postup jako u prodeje, bez přechodu do účetnictví. | [eshop_fulfillment_admin](../../../eshop_fulfillment_admin.php) → [accounting_documents_admin](../../../accounting_documents_admin.php) |
| Hospodář | Přijatá platba → Zpět na kartu | Vrátit na rozpis plateb daného sportovce v agendě hospodáře. Nevyžadovat otevření osobní karty. | [club_finance_receipt_admin](../../../club_finance_receipt_admin.php) → [sportovec_karta](../../../sportovec_karta.php) |
| Hospodář | Prázdná soupiska → Zkontrolovat soupisku | Ukázat počet a platnost k měsíci předpisu. Opravu členství předat registráři. | [member_fee_plans_admin](../../../member_fee_plans_admin.php) → [kis_rosters_admin](../../../kis_rosters_admin.php) |
| Hospodář | Členský tarif → Založit nebo zveřejnit produkt | Hospodář připraví tarif. Chybějící produkt a publikaci předat správci katalogu. Vedle tarifu ukázat, co už proběhlo. | [monthly_memberships_admin](../../../monthly_memberships_admin.php) → [eshop_produkt_novy_admin](../../../eshop_produkt_novy_admin.php), [eshop_catalog_publication_admin](../../../eshop_catalog_publication_admin.php) |
| Hospodář | Inventura → Katalog a varianty | Ukázat potřebnou variantu na dokladu. Editaci produktu ponechat katalogu. | [eshop_inventory_admin](../../../eshop_inventory_admin.php) → [eshop_sklad_admin](../../../eshop_sklad_admin.php) |
| Správce katalogu | Inventura → Účetní exporty | Ukázat stav předání dokladu, export ponechat hospodáři. | [eshop_inventory_admin](../../../eshop_inventory_admin.php) → [accounting_exports_admin](../../../accounting_exports_admin.php) |
| Správce katalogu a Hospodář | Vratka → Objednávky a výdej nebo Zpět na předání | Ve vratce ponechat číslo objednávky, vracené položky a příslušný stav. Zpět má vést na vlastní seznam. Výdej mění zákaznická péče. | [shop_returns_admin](../../../shop_returns_admin.php) → [eshop_orders_admin](../../../eshop_orders_admin.php), [eshop_fulfillment_admin](../../../eshop_fulfillment_admin.php) |
| Vedoucí sportu | Ukončené rozesílání → Otevřít zprávy soupisek | Zobrazit postup předání registráři. Pro člověka bez této pozice odstranit nedostupný odkaz. | [odeslat_emaily](../../../odeslat_emaily.php) → [roster_messages_admin](../../../roster_messages_admin.php) |
| Trenér | Kalendář → Výsledky závodu při existujícím záznamu | Ověřit potřebu čtení výsledků u trenéra. Úpravy ponechat vedoucímu sportu. Odkaz na nepřístupný detail vynechat. | [club_calendar](../../../club_calendar.php) → [zavod_detail](../../../zavod_detail.php) |

### Kdy překryv pomáhá

- **Stejná informace na dvou místech.** Výsledek obnovy má být u člena i ve společné historii. Sdílet jeden záznam a jeho význam. U člena otevřít jen povolený výřez. Podobně u objednávky zobrazit stav dokladu, bez přístupu ke všem dokladům.
- **Stejný krok při různém začátku.** Výběr soupisky z žádosti i z karty sportovce otevře stejný postup. Předvyplnit osobu, zachovat výchozí místo návratu. Změnu provádí stejná služba se stejnou kontrolou.
- **Jeden případ, více odpovědností.** U vratky mají tři pozice přístup ke stejné stránce. Zákaznická péče řeší případ, sklad zboží, hospodář peníze. Každý vidí svůj krok a výsledek práce ostatních v povoleném rozsahu. Předání má ukázat například „Zboží přijato. Na vrácení peněz čeká hospodář.“ Zprávu o skutečném předání zobrazit až po potvrzeném převzetí nebo založení úkolu.
- **Samostatné oprávnění.** Vytvoření nového přístupu, potvrzení úhrady a změna role nejsou vedlejším účinkem jiné záložky. Přechod do jiné pracovní pozice připadá v úvahu pouze tehdy, když tentýž člověk vědomě přebírá jinou odpovědnost a smí ji vykonávat. Přepnutí nesmí být automatické.

### Jak byl proveden rozbor

Základ `d5ef90ad`. V PHP CLI vyhodnotit [registr](../../../includes/staff_workspaces.php) pro všech 11 pozic přes `staffPositionMenuGroups($code, false)` s modelovým nejvyšším oprávněním. Porovnat položky s `staffRouteAllowedPositions()`. V registru je 48 cest s dalšími povolenými pozicemi a 65 jednotlivých delegací včetně pomocných operací. Všech 153 výskytů v nabídce sedí s registrem. Rozpor se objevuje až **v odkazech uvnitř stránek**.

U 135 různých souborů z nabídky byly prohledány přímo uvedené cíle odkazů a formulářů. Vybrané nálezy byly dočteny v šabloně. V tabulce 12 situací, strojově zkontrolováno 16 kombinací pozice, zdroje a cíle včetně existence odkazu. Například u skladu jsou odkazy do katalogu i účetnictví vedle sebe, přestože každý z obou pracovníků má dostupný jen jeden z nich. Naproti tomu [příprava období](../../../season_preparation_admin.php) cíle rozlišuje podle pozice. Tento vzor zachovat.

[Centrální kontrola](../../../db.php) pro známou cizí trasu vrací 403. Další ověření dělá konkrétní služba a datový rozsah. Registr sám o sobě nedokazuje možnost zápisu. U společného [přehledu e-mailů](../../../mail_admin.php) není uveden vlastník cesty, [původní přesměrování](../../../auth_mail_admin.php) směřuje do tohoto přehledu. Dostupnost historie podle účtu je zvláštní otevřený bod.

**Meze.** Nebyly vyzkoušeny přihlášené produkční účty, dynamicky generované odkazy všech stavů ani zápisové operace. Pro ověření připravit syntetické účty vždy s jedinou pozicí a bez superadministrace. U každého řádku otevřít uvedený případ, ověřit dostupný krok nebo jasné předání, návrat na konkrétní záznam a zachování aktivní pozice. Současně ověřit, že přímá adresa ani formulář nepovolí cizí úkon. Zvlášť ověřit člověka se dvěma pozicemi a delegovaného správce.
