# KIS-MULTI-SUBJECT-01 — společná evidence více právních subjektů

15. 12. 2026 · **ROZPRACOVÁNO – vlastník schválil E1/E2; produkce a finanční etapy mimo rozsah.**
Vlastník: Marek / vedení klubu; vývoj zpracovává návrh, účetní a správci subjektů ověří finanční a přístupový kontrakt.
Základ: GitHub main `cf6348b93e2abea69598cafab4fa59ebc6a2933d` (ověřený přes GitHub).
Větev `codex/kis-multi-subject-concept-20261215`, oddělená lokální kopie v TEMP; původní checkout a WIP zachovány.
Zdroj: soukromý přepis hovoru vlastníka z 15. 12. 2026, do Gitu pouze tento věcný souhrn, ne příloha.
Registr: [KIS-MULTI-SUBJECT-01](WORK_PLAN_CURRENT.md#kis-multi-subject-01--společná-evidence-více-subjektů).



## Schválení E1/E2 a realizační kontrakt — 15. 12. 2026

**SCHVÁLENO vlastníkem:** „schvaluji, implementuj“ po potvrzení prvního evidenčního řezu. Oprávnění zahrnuje vývoj a izolované testy E1/E2, nikoli nasazení, migraci reálných osob, změny příspěvků, peněžní přesuny, rozesílku a aktivaci. Pokračování ve vlastní větvi `codex/kis-multi-subject-concept-20261215`, draft PR #627, base main 536aa3d, oddělená kopie. Původní WIP zachován.

- Aditivní migrace subjektů, oddílů, datovaných mapování soupisek, rozhodnutí ručních výjimek a primární příslušnosti (append-only), historie konfiguračních změn. Žádné automatické přiřazení živých osob v migraci. Obsluha registráře dle současných oprávnění.
- Automatický členský read model z platných přímých časových období `club_roster_members` a datovaných mapování; neukládat duplicitní seznam automatických členů. Platné přímé mapování, bez implicitního dědění ze skupiny. Použít dostupné historické uzavřené intervaly; historickou mapu doplní vlastník. Uložené ruční výjimky a primární volby mají přednost, data k rozhodnému dni lze rekonstruovat. Konfliktní návrh bez platné primární vazby se označí k vyřešení (nepovažovat za aktivní členství ani grant). Původní sportovní soupiska je zachována, neměnit platební programy kvůli grantové nejasnosti.
- Správa registru, datovaná mapa, seznam/matice s filtrem a výběrem osoby, editace výjimek a primární (serverová validace v transakci, revize), historie a oddělené CSV pro aktivní členy, archiv a primární grantové přiřazení. Výstup grantového přiřazení je podklad, nikoli automatická právní certifikace výzvy.
- E1/E2 není ostrý cutover. Neznámé/nenamapované případy neoznačit automaticky Kovo ani grantově aktivní; žádné nové subjektové ACL. Legacy členství, ceny, přístupy, platby, uzávěrky a ostatní exporty neměnit, nové výstupy jasně označit.
- Akceptace: výše uvedená pravidla a scénáře v SQLite, kompatibilní MariaDB migrace, autorizační a CSV hranice, žádné runtime migrace/platby/odesílání; aktuální testy a omezení do výsledků před předáním.

## Potvrzený členský a grantový model — 15. 12. 2026

**Vlastník potvrdil variantu A a odpověděl na zbývající tři otázky.** Tento závazný kontrakt má přednost před dřívějšími otevřenými variantami v dokumentu. Jde o potvrzení požadavků, nikoli výslovný pokyn k nasazení nebo migraci.

### Příslušnost, členství a archiv
- Příslušnost ke společnému areálu je samostatná informace, nevytváří automaticky právní členství Kovo. Člen CK Bítovská může být v areálu bez skutečného členství Kovo. Skutečné druhé členství je nadále možné.
- Při odchodu z poslední aktivní soupisky daného subjektu se automaticky odvozená členská vazba stává **archivní / neaktivní**, nikoli smazanou. Pokud existuje další aktivní soupiska téhož subjektu nebo výslovné ruční aktivní členství (trvalá výjimka), respektovat její platnost. Je-li aktivní v jiném subjektu, archivace se týká pouze opuštěného subjektu.
- Archivní člen: bývalé zařazení a období členství zůstávají dohledatelné, nevznikají nové členské předpisy jen z této vazby, člen není v exportu aktuálních aktivních členů ani v aktuálním grantovém počtu za tento subjekt. Historické exporty k datu původní aktivity mohou člena zahrnout podle tehdejší platnosti a pravidel. Archiv není právní závěr o formálním ukončení členství ani způsob vymazání skutečné pohledávky.
- Nezaplacení již existujícího předpisu samo o sobě neudělá z aktivního sportovce archivního. Naopak odchod ze soupisky neodpustí historický dluh, nepřepíše vystavené doklady ani automaticky nezruší smlouvu. Přesná účinnost ukončení sjednané služby je samostatný finanční kontrakt E3.
- Návrat po letech: zachovat person ID, uzavřená historická období členství a soupisek, vytvořit nové aktuální období na základě platného zařazení; neobnovovat staré období zpětně. Ruční trvalé vyloučení při návratu nepřebít bez výslovného rozhodnutí.
- Kartotéka nabídne výchozí filtr aktuální sportovci a přepínač **Všichni / Aktivní / Archivní**; na kartě osoby zobrazit historii subjektů, oddílů i soupisek a od/do, včetně primárního subjektu k tehdejšímu datu. V matici zřetelně oddělit archivní stav od nezařazeného člověka. Historie osoby bez současného přístupu má zůstat dostupná oprávněnému personálu.
- Příklad: dítě v kroužku před třemi lety je dnes archivní člen CK Bítovská, mimo aktuální grantový export. Lze je dohledat jako bývalého účastníka vybraného kroužku nebo subjektu a zvolit jako kandidáta pro zprávu jen při platném oprávnění kontaktovat pro daný účel (ověřit aktuální souhlas/odvolání, existující pravidla komunikační fronty a příjemce). Tato evidence sama nezaloží nové marketingové oprávnění ani neodešle zprávu.

### Povinný jediný primární subjekt
- **Každý aktivní sportovec má vždy právě jeden primární skutečný subjekt.** Primární je aktivní členská vazba sportovce s datovanou platností, nikoli příslušnost k areálu, platební subjekt, soupiska nebo automatický příjemce platby.
- První/jediné platné členství: automaticky primární. Další členství se smí přidat, jen pokud v téže transakci zůstane nebo je explicitně vybrán právě jeden platný primární subjekt. UI zobrazí radio/volbu primárního subjektu (nezávisle na checkboxes členství); stejná kontrola musí být serverová.
- Pokud změna archivuje/vylučuje stávající primární vazbu a zbývá právě jedna aktivní, doporučená deterministická volba je tato jediná vazba; při více zbývajících vyžadovat explicitní výběr před uložením. Dvě nové konfliktní mapované soupisky bez existující platné primární vazby se nepřijmou jako vyřízené aktivní dvojčlenství. Přidání do více subjektů nikdy nesmí vytvořit druhou současnou primární vazbu nebo aktivní sportovce bez primární. U dávkového importu/rolloveru používat validační náhled/případy k dořešení před potvrzením; dosavadní platný stav beze změny. Nehádat primární podle abecedy, platby nebo věku.
- Přesun primárního subjektu je auditované časové ukončení původní primární platnosti a založení nové, přičemž souběžné aktivní členství může zůstat. Zamknout/revidovat person ID v transakci, stejné invarianty pro zakládání, import, ruční hromadnou editaci, změnu soupisky, grantovou projekci a rollover.
- Jestliže žádný aktivní členský vztah již nezůstane, sportovec je archivní pro účely aktuální evidence; žádný současný primární subjekt, avšak poslední/historické primární zařazení uloženo. Toto není výjimka z pravidla právě jednoho subjektu u aktivních sportovců. Žadatel/zákazník/plátce bez aktivního sportovního členství není uměle aktivním sportovcem; migrační nejasnosti zůstávají k ověření, ne grantově aktivní.
- Aktuální export aktivních členů subjektu může zobrazovat i sekundární skutečné členství. Výslovně odlišný grantový export vybere jen aktivní primární členství k rozhodnému datu a podle dalších potvrzených podmínek konkrétního grantového výstupu, vždy bez dvojího započítání osoby napříč subjekty. Počet sportovců areálu je deduplikován podle person ID. Archivní ani nevyřešená data se nevydávají za aktuální grantově aktivní osoby.

### Testovací scénáře E1/E2 (doplnění akceptace)
| Událost | Očekávaný výsledek |
| --- | --- |
| Nová osoba na Lamách (mapovaná CK Bítovská) | Jedno aktivní členství, CK Bítovská primární; žádný automatický právní vztah ke Kovu. |
| Přidání do druhého subjektu Kovo | Dvě aktivní členské vazby, stále přesně jeden primární (původní zůstane, nebo uživatel vybere Kovo); jeden unikátní sportovec areálu. |
| Neplatná volba primární / pokus o dva primární | UI i server odmítnou, transakce beze změny, nelze obejít dávkovým importem. |
| Odebrání poslední Bítovská soupisky, zůstává jedna Kovo | Bítovská archivní, Kovo aktivní a primární; historie zachována, grantově jen Kovo. |
| Odebrání jedné ze dvou soupisek stejného subjektu | Členství subjektu a primární platnost zachovány. |
| Odchod z poslední aktivní soupisky bez ruční výjimky | Aktuální členství archivní, žádný aktuální grantový export; staré období, soupiska a případný dluh nedotčeny. |
| Návrat po třech letech | Stejná osoba, nové období a právě jeden primární subjekt, stará období čitelná. |
| Aktivní sportovec bez uhrazeného předpisu | Stále aktivní sportovec; dluh samostatný stav, grantové podmínky se posuzují výslovně. |
| Cílení na bývalé členy v komunikaci | Výběr historie funguje; příjemce bez aktuálního oprávnění pro účel není odeslán, žádná automatická rozesílka. |
| Dvě současná ruční rozhodnutí / přepočet | Ani souběhem nevzniknou dva primární nebo aktivní stav bez primární; konflikt auditovaný. |

### Stav a navržený první implementační řez
Klíčový členský a grantový model je rozhodnut. E1–E2 jsou připravené ke schválení realizace: registr subjektů/oddílů bez mazání, datované vazby, automatické členství/archivace, trvalé ruční výjimky, právě jeden primární subjekt, matice, historie, základní oddělené aktivní/archivní a grantové výstupy. Rozšíření dnešního členského modelu a soupisek, nikoli druhý personální registr. Nejprve syntetické migrace a testy; konkrétní úplná mapa subjektů/oddílů/soupisek a pilot/migrační náhled získat před převodem skutečných dat. Definici aktivních sportovců bez soupisky a grantové detaily (datum, věk, podmínky) lze potvrdit při přípravě konkrétního pilotu, nikoli odhadovat. Před finančními etapami E3/E4 zůstává potřeba schválené účetní a platební konfigurace. Nadále bez nové subjektové ACL a smíšeného košíku. Samostatně schválit implementaci, merge/release, migraci, aktivaci a lidskou přejímku.

## Dřívější aktualizace rozhodnutí vlastníka — 15. 12. 2026 (historie před potvrzením členského modelu)

Historická první sada upřesnění P0; další potvrzení v aktuálním kontraktu výše nahradilo tehdy otevřený význam virtuálního členství, ukončení a primární příslušnosti. Finanční pravidla zůstávají otevřená. Stále jde o KONCEPT, nikoli souhlas s implementací, migrací nebo aktivací.

### Potvrzeno vlastníkem
- Každý právní subjekt má vlastní IČO. Administrace umožní přidávání a úpravu subjektů. Mazání/odebírání subjektů není v rozsahu první verze (neohrozit historii vazeb a dokladů). Konkrétní IČO a oficiální názvy dodat před konfigurací živých subjektů.
- Zařazení osoby do mapované soupisky automaticky zakládá členství v příslušném subjektu/oddílu. Aktuální výslovný příklad vlastníka: Lamy → CK Bítovská; nahrazuje předchozí ilustrativní mapování Lam na Kovo. Vlastník dodá úplnou mapu; příklad není pokyn ke změně živých soupisek.
- Ruční změna členství trvale přebíjí automatiku soupisky. Není dovoleno obnovit zrušené automatické členství při dalším výpočtu nebo sezónním rolloveru; změnu lze později výslovně přepsat/zrušit auditovanou akcí. Detail odebírání automatického členství při odchodu ze soupisky ještě otevřený.
- Více členských vztahů samo o sobě **nikdy neznamená druhý členský příspěvek**. Rozhoduje konkrétně vybraná služba a sjednaný platební předpis, nikoli počet členství. Při nákupu další samostatné služby může vzniknout další legitimní předpis.
- Grantové vykazování: vlastník požaduje, aby dítě mladší 18 let nebylo vykázáno zároveň za Kovo a CK Bítovskou. Primární vykazovaná příslušnost (u dětského kroužku typicky CK Bítovská) musí být jednoznačná a datovaná. Nejde o konstatování pravidel konkrétní dotační výzvy; přesný rozsah, věkové datum a případné další podmínky potvrdí odpovědná osoba před exportem.
- Všechny uvedené oddíly působí v areálu Kovo Praha. Vlastník potřebuje vedle počtu členů jednotlivých subjektů znát celkový počet unikátních aktivních sportovců areálu, bez dvojího započítání.
- Preferovaný běžný obchodní model: platby a prodej (zejména oblečení) převážně přes Kovo Praha, případná následná rozúčtování mezi subjekty řešit samostatně. Zachovat možnost, aby například CK Bítovská nabízela vlastní službu a přijala vlastní platbu. Přímý příjem musí být konfigurovaný na službě/platebním předpisu a nemá vznikat automaticky z členství. Způsob vnitřního rozúčtování zatím není rozhodnut ani schválen k automatizaci.
- Smíšený košík s různými prodávajícími se **nyní neimplementuje**. Preferovat jednoduchý nákup od Kova; první verze má nejvýše jednoho prodávajícího na objednávku. Budoucí varianta: společný nákup rozdělit na dvě samostatné objednávky a platby, nezávislé stavy, možnost doplatit druhou později; žádné propojení úhrad a doručení pouze podle zaplaceného případu. Návrh dat nesmí tuto budoucí variantu blokovat.
- Nové subjektové omezení pracovních oprávnění je odloženo. Stávající oprávnění a role personálu platí beze změny napříč subjekty; žádné rozšiřování práv role či rodinných/veřejných účtů. Subjektový filtr v administraci/exportu je funkční filtr, nikoli nová bezpečnostní role. Zachovat stávající ochrany URL/POST, souborů, rodin, tokenů a finančních operací.

### Doporučený model k poslednímu potvrzení vlastníka

Nesnažit se řešit počet sportovců v areálu přidáním druhého právního členství. Z pohledu dat rozlišit pět nezávislých dimenzí:

| Dimenze | Význam | Kardinalita a příklad |
| --- | --- | --- |
| Identita | Jeden kanonický profil osoby | 1, stejný sportovec i v dalších oddílech |
| Příslušnost k areálu / společnému systému | Skutečná účast v areálu bez tvrzení o právním členství | aktivní sportovci deduplikovaní person ID, typicky všichni ze zdejších aktivních soupisek |
| Členství v právním subjektu a oddílu | Skutečný evidovaný členský vztah, zdroj, platnost, ruční výjimka | 0..N, Lamy → CK Bítovská |
| Primární vykazovaný subjekt | Jediné přiřazení pro společný grantový přehled k rozhodnému datu; nesmí vzniknout dva výstupy pro stejné dítě | 0..1, typicky CK Bítovská; nulový nebo rozporný stav je k vyřízení, ne odhadu |
| Služba a finanční subjekt | Sjednaná služba/předpis, právní poskytovatel/prodávající, věřitel a schválená platební instrukce | 0..N legitimních nákupů/služeb, jeden finanční subjekt na každém závazku |

**Preferovaná varianta A**: "virtuální členství Kovo" je pouze uživatelský název pro společnou příslušnost k areálu, nikoli druhý formální členský vztah. Pokud je Kovo skutečně druhým právním členstvím, zapíše se explicitně vedle Bítovské, avšak primární vykazovaný subjekt zůstane jediný. Vlastník pak vidí společný počet všech sportovců i oba členské vztahy tam, kde opravdu existují. Příjemce platby Kovo nevyžaduje formální členství v Kovu, pokud jde o řádně určenou službu Kova.

**Varianta B**: automaticky zakládat také skutečné členství Kovo všem členům areálu a označovat je jako vedlejší/nevykazované. Jde o výslovně otevřenou variantu z hovoru. Vyžadovala by potvrzení, že jde opravdu o právní členství (přijetí, případné právní/členské podklady), a samostatná grantová pravidla; pouhá evidence návštěvníků ani výběr peněz nejsou důvodem k vytvoření právního členství. Nepreferovat bez potvrzení vlastníka.

Nezávisle na variantě A/B neodvozovat členství či grantový export z IBAN, platby, ceny, produktu ani z prostého faktu, že osoba existuje v kartotéce. Současný `sportovci.stav_clenstvi` zůstane do schválené migrace zachován; projekce a její migrace výslovně určeny, aby programy/členské ceny a současné výstupy nezměnily význam.

### Upřesněný kontrakt soupisek a ručního rozhodnutí
- Soupiska nese mapování na skutečné členství/oddíl; samostatně lze určit primární vykazovaný subjekt jako návrh pravidla. Zařazení na přímou mapovanou soupisku vytvoří/udrží platnou členskou vazbu bez dvojího zápisu. Dvě soupisky stejného subjektu nezakládají dvě právní vazby.
- Ruční výjimka má vyšší prioritu (např. povinné zahrnutí či vyloučení subjektu a/nebo ruční volba primární příslušnosti); uložit kdo, kdy, důvod, účinnost, zdroj, předchozí hodnotu. Další změny soupisky ji nesmějí přepsat; zrušení výjimky vrátí aktuální pravidla bez ztráty historie.
- Dvě různé aktivní mapované soupisky s odlišným primárním subjektem jsou konflikt k vyřešení (není-li doložené explicitní pravidlo priority nebo ruční rozhodnutí). Přijetí do obou subjektů se nesmí zaměnit se započtením za oba. Export musí odmítnout/zřetelně izolovat nevyřešené případy.
- Odchod ze soupisky: zatím neukončovat formální členství automaticky, dokud není potvrzeno pravidlo vlastníka. Zánik zdroje, další platné soupisky, výjimku a právní členství rozlišit. Časové platnosti umožní přehled k historickému rozhodnému datu.

### Finance a objednávky v první verzi
- Kovo jako výchozí subjekt pro dnešní prodej a většinu služeb; konfigurace konkrétní služby/tarifu/platebního předpisu může zvolit jiného prodávajícího/věřitele. První verze validuje jednoho prodávajícího na celý košík; při přidání zboží jiného prodávajícího nabídne dokončení samostatného nákupu, nikoli smíšený checkout. Nepoužít jiného prodávajícího automaticky jen podle soupisky.
- Příklad: dítě v CK Bítovská, grantově CK Bítovská, vybírá službu kroužku s platbou Kovo a dostane jeden předpis/QR Kovo. Pokud koupí speciální službu Bítovské, dostane samostatný závazek Bítovské; nejde o další automatický členský příspěvek.
- Výběr peněz Kovo a následné rozúčtování mezi různými IČO je samostatný účetní tok. Pracovní návrh: u sjednané služby lze evidovat organizační subjekt/případné určení výnosu, ale nelze na základě toho přepsat právního vystavovatele, majitele účtu, příjem či dluh. Nezaměnit převod mezi dvěma právnickými osobami za převod mezi dvěma vlastními účty nebo za automatický přeplatek. Smluvní a účetní pravidlo i případné další doklady potvrdí účetní každého subjektu; žádné automatické přeposílání ani rozdělování peněz v první verzi.
- Pozdější společný košík bude mít samostatný order, payment a dokumenty pro každého prodávajícího. Jedna uhrazená objednávka nesmí označit druhou za zaplacenou; platby a storna nezávisle, vlastní potvrzení a historie.

### Přehledy a osvědčení proti dvojímu započtení
| Příklad (syntetická data) | Aktivní sportovec areálu | Skutečné členství | Primární grant | Předpis / platba |
| --- | --- | --- | --- | --- |
| Dítě Lamy | Ano, 1× | CK Bítovská | CK Bítovská, 1× | kroužek Kovo |
| Dítě Jezevci + Lamy, oba CK Bítovská | Ano, 1× | CK Bítovská, 1× | CK Bítovská, 1× | jediný sjednaný členský tarif |
| Dítě na dvou soupiskách, Kovo + CK Bítovská | Ano, 1× | dle skutečných vztahů oba | právě jeden, nebo konflikt k vyřízení | vybraná služba; bez automatického dvojího příspěvku |
| Člen Kovo bez aktuální sportovní aktivity | Ne v přehledu aktivních sportovců (pravidlo ještě potvrdit) | Kovo | dle schválených grantových podmínek | jen skutečně sjednaný předpis |
| Rodič pouze zákazník/plátce | Ne | žádné automatické | žádný | svou objednávku ano |
| Dítě s ruční výjimkou Kovo místo Bítovská | Ano, 1× | auditované přidání/vyloučení dle rozhodnutí | ručně určené Kovo | stále subjekt původní sjednané služby |

Administrace poskytne oddělené počty skutečných členů subjektů, unikátních aktivních osob areálu a jedinečné primární grantové příslušnosti. Součty právních členství se mohou překrývat, grantový export nikoli. Filtr na datum, věk podle rozhodného dne (potvrdit podmínky), subjekt, oddíl, ruční výjimky a konflikty; k archivaci uložit parametry exportu a stav k datu, bez osobních příloh v Gitu.

### Historické otevřené otázky před druhým potvrzením (aktuální stav viz potvrzený kontrakt výše)
- Vlastník: potvrdit preferovanou variantu A (areál nezakládá právní členství Kovo, skutečné členství Kovo se vede jen tam, kde existuje) nebo variantu B. Může být primární vykazovaný subjekt jeden pro všechny osoby (doporučeno), i u dospělých, s možností manuálního přepsání; grantová pravidla využít jen tam, kde se export skutečně vyžaduje?
- Vlastník: když osoba opustí poslední příslušnou soupisku, má se automaticky ukončit její právní členství, nebo jej má registrář ručně ukončit? A pokud má současně dvě soupisky s různým subjektem, použít ručně určenou prioritu/konflikt namísto automatické volby?
- Vlastník: má být „aktivní sportovec areálu“ definován jako unikátní osoba na nejméně jedné platné sportovní soupisce k datu (plus případné ruční zařazení pro sportovce bez soupisky)? Oddělit zákazníky/rodiče a historickou evidenci.
- Vlastník: dodat mapu subjektů/oddílů/soupisek a strategii prvotního přiřazení existujících osob; děti přes současné soupisky, ostatní Kovo pouze po potvrzení. Přehled rozdílů před migrací a stav „k ověření“ místo vymyšlené příslušnosti.
- Před E3/E4: potvrdit vlastníka služby, účet/řadu/doklad a zúčtovací vztah Kovo vs další subjekty s účetní. Nezavádět automatické finanční vypořádání. Dosavadní platby, tarify a doklady bez změny.

### Dopad na rozsah etap
E0 je částečně upřesněn; první skutečnou implementaci zahájit až po schválení členského a grantového modelu. E1–E2: subjekty bez mazání, oddíly, automatika a trvalé ruční výjimky, jednotný přehled areálu a primárního vykazování (s testy proti duplicitě); žádné nové subjektové ACL. E3–E4: připravit oddělené finanční subjekty, ale bez dvojího členského předpisu a automatického převodu; jeden prodávající na objednávku, smíšený košík odložený. E5: ověření historie, počtů k datu, kontroly neoprávněného přístupu dle stávajících rolí, samostatný souhlas s migrací/release/aktivací. Budoucí subjektové ACL i vícesubjektový košík jsou odložené samostatné části, nikoli blokátory E1/E2.

### Akceptace doplněná po upřesnění
- Platné zařazení do Lam vytvoří právě jeden členský vztah CK Bítovská; ruční vyloučení/vstup a ruční volba primárního subjektu přežijí opakované zpracování i rollover. Bez mapování nebo při konfliktu nevznikne neověřený grantový výstup.
- Sportovec se dvěma členstvími či třemi soupiskami se v počtu unikátních sportovců areálu počítá právě jednou; v grantovém exportu dítěte k témuž rozhodnému datu pro jednotlivé subjekty nanejvýš v jednom. Primární příslušnost i datum lze auditovaně rekonstruovat.
- Změna členství nebo primárního subjektu sama nevytvoří nový platební předpis, nepřesměruje starý QR a nevymaže závazek. Při nákupu dvou skutečně různých služeb vznikají jen jejich samostatné oprávněné závazky. Kovo jako prodejce a Bítovská jako členství jsou běžný podporovaný scénář.
- Nepřidávat subjektová oprávnění v této etapě, ale všechny dosavadní autorizační testy nadále PASS; žádné nové veřejné či rodinné zpřístupnění. Checkout nikdy nezávazně ani závazně nesloučí platbu dvou prodejců do jedné; první verze nepřijme smíšený košík.

## Původní zadání vlastníka (baseline před upřesněním; aktuální kontrakt výše)
- Jedna evidence lidí zastřešuje Kovo Praha, CK Bítovská, TSM Kovo Praha, Velodrom Třebešín a další konfigurovatelné subjekty. Názvy jsou pracovní; ověřit právní identitu a IČO.
- Osoba může být členem libovolného počtu subjektů a sportovních oddílů v rámci subjektu. Jeden člověk = jeden kanonický profil, i bez účtu či soupisky.
- Registrář má matici osob × subjekt/oddíl s editovatelným členstvím; primární návrh přiřazení vychází ze soupisek (např. Jezevci → Bítovská, Lamy → Kovo); ruční přesun musí být možný a auditovaný.
- Každý skutečný právní subjekt má vlastní účetnictví, vystavovatele, účet, číselné řady a platební QR. Závazek je payable správnému subjektu. Na soupisce lze konfigurovat „virtuální členství“: sportovní příslušnost A, úhrada subjektu B, kde je osoba také členem.
- Výstup evidence rozlišuje samostatná i vícenásobná členství. E-shop/služba má určený prodávající subjekt (typicky Kovo), jiný subjekt lze zvolit pro konkrétní službu/produkt; zákazník jej zná před závazným objednáním.
- Čtecí inventura, kritická místa, otázky a akceptace před jakýmkoli vývojem. Žádné schéma, data, finanční doklady, platby, rozesílky, změny rolí, produkční aktivace ani deployment v tomto řezu.

## Související kontrakty
[Identita a oddělené stavy](CLUB_FOUNDATION_R07_R12.md), [kartotéka](MEMBER_EVIDENCE_WORK_PLAN_2026-11-02.md),
[soupisky](kis-teams-rosters.md), [hierarchie](ROSTER_HIERARCHY_IMPLEMENTATION_HANDOFF_2026-10-20.md),
[měsíční členství](MONTHLY_MEMBERSHIP_PLAN.md), [příspěvky](MEMBERSHIP_SPORTS_R25_R30_IMPLEMENTATION.md),
[peněžní kniha](ACCOUNTING_LEDGER_R13_R16.md), [účetní rozhodnutí](CLUB_COMPLETION_DECISIONS.md),
[refaktoring](MODULAR_REFACTORING_2026-12-02.md), [nová správa KIS](KIS_ADMIN_UX_2026-12-13.md).

## Stav
Čtecí audit dokončen; vlastník upřesnil automatiku členství, ruční výjimky, jedinečné grantové vykazování, platby podle služby, odložený smíšený košík a ACL. Model skutečného členství vs příslušnost k areálu, archivace poslední soupisky a přesně jeden primární subjekt potvrzeny. Navazuje schválení E1/E2, konkrétní mapa a pilot před převodem dat. Implementace dosud neschválena.

## Čtecí audit kódu (main cf6348b9)

Toto je statická inventura, ne audit skutečných členů/účtů v produkční DB. Názvy níže odpovídají kódu a migracím; navrhované nové entity dále jsou pracovní názvy. Nezjišťoval jsem skutečné IČO, bankovní účty, souhlasy a přístupová oprávnění osob.

| Oblast / existující zdroj | Dnešní chování a dopad | Nutná změna |
| --- | --- | --- |
| Osoba: `sportovci`, `includes/sportovec_status_lib.php`, `sportovecMembershipDecide()`, `includes/person_state.php` | Jeden `stav_clenstvi`, `stav_manualni`, důvod a revize na osobě. Rozhodnutí je explicitní a nemění soupisky/peníze. Nelze znázornit A aktivní, B ukončený. | Nový zdroj pravdy pro datované členství subjektu/oddílu. Zachovat osobu, schválené rodinné vazby a historičnost; globální stav pouze popsaná kompatibilní projekce, nikoli paralelní editace. |
| Kartotéka: `sprava_sportovcu.php`, `sportovci_hromadne.php`, `sportovec_karta.php`, `includes/person_state.php`, `includes/member_evidence_*` | Výpis, profil, ruční rozhodnutí a importy pracují s celoklubovou identitou. | Matice členství a záložka na kartě; filtry, historie, dávkové změny s náhledem a kontrolou revize. Zahrnout osobu bez účtu/soupisky, bývalého člena, rodiče, případné zákazníky. |
| Soupisky: `club_teams`, `club_roster_members`, `includes/kis_roster.php`, `includes/roster_hierarchy.php` (`kisRosterEffectiveMemberIds`, `kisRosterGrantPeriod`), `kis_roster_hierarchy_admin.php` | Tým má sezónu/kód/disciplinu; efektivní členové zahrnují hierarchii, historická období, trvalé a sezónní soupisky. Není samostatná vazba právního subjektu. | Mapování týmu na právní členství a oddíl, zvlášť platební pravidlo, s platností. Rozlišit skutečné vs organizační nadřazené soupisky, přechod sezóny a vícenásobné cesty. |
| Program/přijetí: `club_program_offers`, `club_program_enrollments`, `includes/club_program_admission.php`, `booking/rychla_prihlaska.php`, `club_program_*_admin.php` | Produkt/varianta, soupiska a konkrétní sportovec; přijetí či placená nabídka nemá nutně právní členství. Přijetí používá globální banku. | Na nabídce určit organizátora, zamýšlené členství i prodávajícího. Jednoznačně řešit vznik členství a náhrady/docházku bez druhého předpisu. |
| Příspěvky: `club_member_charges`, `member_fee_plans`, `member_fee_standing_orders`, `member_payer_variable_symbols`; `includes/member_fee_plan.php`, `member_fee_annual.php`, `member_charge_admin.php` | Plán je vázán na team_id, generace a roční úhrada používá společnou banku. `memberFeePlanStandingVariableSymbol` vyhledává podle payer_account_id. `clubFinanceAllocateCreditToCharge` volána pro sportovce. | Každý plán/dohoda/předpis musí mít neměnný subjekt věřitele; konkrétní období se deduplikuje dle smluvního pravidla, ne pouhého počtu soupisek. Ruční, roční, automatické, importované i stornované příspěvky pokrýt stejně. |
| Měsíční/roční prodej: `includes/monthly_membership.php` (`monthlyMembershipConfigure`, `Subscribe`, `GenerateLocked`, `Credit`, `AllocateLocked`), scheduler/worker | Tarif již nese issuer_id, rule_id, document_kind a soupiska; dohoda nese IBAN a VS. Generace čte globální shopBankSettingsEffective; alokace a kredit vyhledávají podle plátce, kontrola více IBAN může blokovat nejasné případy. | Kritická změna alokace na subjekt+plátce+měnu, účet jako další kontrola; snapshot smlouvy. Platby, budoucí období, upomínky/ukončení a opakovaný worker bez přesahu. |
| Bankovní nastavení: `includes/shop_bank_settings.php` (`SHOP_BANK_SETTINGS_ROW_ID = 1`, `shopBankSettingsEffective`), `eshop_bank_admin.php` | Jeden konfigurační řádek a fallback do konfigurace. Použit v e-shopu, rychlém nákupu/přihlášce, asistovaném prodeji, kalendáři, ručních předpisech, ročních a měsíčních platbách, Fio nástrojích a readiness. | Změnit všechny producenty na explicitní subjektový bankovní resolver; bez jednoznačné konfigurace platební závazek nevznikne. QR z neměnného platebního snapshotu, ne z aktuálního nastavení. |
| Fio: `includes/fio_readonly_import.php` (`fioImportJson`, `fioProposePaymentMatch`, `fioConfirmExactMovement`), `includes/fio_sync.php`, `bin/fio-import.php`, `bin/fio-production-operations.php` | Import má expectedIban; návrh shody zatím přijímá částku/měnu/VS bez parametru subjektu/účtu. Synchronizace a aktivace pracuje s IBAN z globálního nastavení. | Samostatný zdroj/přístup a checkpoint na bankovní účet, idempotence účet+provider reference, žádná shoda na cizí závazek ani při totožném VS; nejasné příjmy do fronty konkrétního subjektu. |
| Brány: `includes/stripe_gateway.php` (`stripeSettingsFromConfig`), `includes/sumup_gateway.php` (`sumupSettingsFromConfig`, `sumupValidateCheckout`) | Nastavení providera z konfigurace; validace checkoutu kontroluje reference, částku a u SumUp merchant. | Samostatná identita merchant účtu/klíče/webhook/settlement a refund podle původní platby. Nepovolená metoda se nenabízí; tajné klíče mimo repo. |
| Doklady: migrace `20261022221000_accounting_documents.php`, `includes/accounting_documents.php` | Existují verzovaní vystavovatelé `accounting_issuer_versions`, pravidla a neměnné snapshoty dokladů. Řady mají UNIQUE(kind,series_year) i UNIQUE(prefix,series_year), číslo dokladu je globálně unikátní. | Využít aktuální službu, doplnit stabilní ID subjektu na vydavateli/pravidle/řadě/dokladu a explicitní volbu řady. Unikátnost minimálně subjekt+druh+rok, obchodní identifikátor nezaměňovat s ID. Historická PDF/čísla neměnit. |
| Automatické dokumenty: `includes/shop_document_automation.php`, `shopDocumentPolicy()`, `shopDocumentRegister()`, `shopDocumentProcessOrder()` | Politika bere poslední globální řádek ORDER BY id DESC LIMIT 1; registrace ukládá vazbu, pozdější worker používá issuer_id/rule_id. | Politika podle prodávajícího a snapshot při checkoutu, vynucení issuer/rule stejného subjektu a původní řada při opravě. E-mail a stažení dokladu nesmí zaměnit subjekt. |
| Číslování: `includes/shop_number_series.php`, `eshop_number_series_admin.php` | Čítač podle category_id, series_year; smíšená kategorie 9/00 je globální. VS se kontroluje proti jiným záznamům. | Oddělit VS, objednávkové identifikátory a právní čísla dokladů; samostatný čítač subjektu a kategorie/roku a zámky; zachovat původní VS tam, kde to lze. |
| E-shop: `shop_products`, `shop_variants`, `shop_orders`, `shop_order_items`, `includes/shop_checkout.php` (`shopCartDetail`, `shopCheckoutPlace`), `booking/eshop.php`, `booking/rychly_nakup.php`, `eshop_assisted_sale_admin.php` | Košík může mít více položek/beneficientů, checkout tvoří objednávku / payment, platební údaje jsou předávány společné. | Prodávající na produktu/variantě, immutable snapshot objednávky, jednosubjektové objednávky i při společném výběru, explicitní souhlas s každou částí. Změna katalogu po nákupu nepřesměruje banku. |
| Ceny, slevy a fulfillment: `includes/shop_member_pricing.php` (`shopMemberPricingEligibleTeams`), `eshop_member_prices_admin.php`, `eshop_coupons_admin.php`, sklad/vratky/přepravci | Klubové ceny podle aktivního účtu+efektivní soupisky, stávající pravidla a sklad jsou celoklubové. | Určit, které členství zakládá slevu u konkrétního prodejce; kde je sklad vlastněn, kdo poskytuje dopravu, kupón a řeší vratku. Nedědit subjekt prostým přihlášením. |
| Peněžní kniha, saldo, účetní export: `includes/club_finance.php`, `member_payer_receipt.php`, `accounting_ledger.php`, `accounting_export.php`, `accounting_club_export.php`, migrace `20261022220000_accounting_ledger.php` | Peněžní pohyby mají vlastní účet, identitu zdroje, alokaci a schválené klasifikace; accounting_accounts nemá owner-subject. `accountingExportSnapshot` a `accountingClubSnapshot` přijímají jen datum od/do. | Účet/pokladna patří jednomu subjektu, příjmy i alokace nepřekračují jeho hranici, závěrka/export/saldo/refundy se filtrují podle subjektu. Převody mezi právnickými osobami nejsou interní převod dvou vlastních účtů. Posoudit rovněž výdaje, zálohy, odměny, sklad a BAR. |
| Role, soukromí, rodiny: `includes/staff_workspaces.php`, `account_person_roles`, `includes/person_state.php`, `coach_scope_admin.php` | Pracovní pozice a datované svěřené soupisky, schválené rodinné vazby; identita osoby globální. | Rozsah pracovní role subjekt/oddíl nadále společně s objektovým oprávněním; ochrana přímých URL, exportů, AJAX/POST, souborů, workerů. Rodič vidí oprávněnou osobu napříč subjekty, ale nemůže přistupovat k cizím členům ani volit platební konto. |
| Exporty, svaz, kontakty: `export_csv.php`, `export_seznam.php`, `export_xls.php`, `export_uci.php`, `sports_activity_export.php`, kartotéka/externí sync, `includes/roster_membership_read_projection.php` | Výstupy jsou převážně orientované na sportovce/soupisky; členství cílové právnické osoby nelze odvodit bez nové dimenze. | Centrální členství read model, datum platnosti, export řádek/osoba i normalizovaný členství/řádek; dle práv, subjektu a cíle exportu. Nezdvojit sportovní výsledky ani počty osob. |
| Navazující služby: registrace a souhlasy, rezervace, tréninky/RSVP, náhrady, zprávy, widgety, veřejný kalendář, pracovní upozornění | Pracují s osobou/soupiskou nebo objednávkou; rozšířená organizační hierarchie sama nesmí měnit přístup, stav účasti a historii. | Pro každou službu rozlišit organizátora, vlastníka dat, kontakt, cílení zprávy a případný platební subjekt. Regresní testy klientů a již platných odkazů. Nevyžaduje kopii těchto modulů. |

### Blokující mezery a hraniční případy
1. Člověk bez členství nebo bez soupisky (host, zákazník, bývalý sportovec, nevyřízená žádost, rodič pouze plátce). Nesmí zmizet z hlavní kartotéky ani automaticky dostat výchozí právní členství; zákazník může koupit službu bez členství, pokud je nabídka veřejná.
2. Dvě soupisky téhož subjektu nebo rodičovská hierarchie – členství se nepočítá dvakrát, závazek vzniká pouze podle schváleného tarifu; pokud jsou dvě placené služby, může jít o dva legitimní předpisy.
3. Ruční změna vs pravidlo soupisky: odstranění checkboxu nesmí být následující synchronizací potichu přepsáno. Zobrazit konflikt, období, zdroj, návrh a autoritu. Ukončení jedné vazby nesmí ukončit další aktivní zdroj nebo samostatné ruční členství.
4. Právě probíhající měsíc, přesun/sezóna, pozdější změna prodejce, platební instrukce vydána před přesunem, historický dluh a částečná úhrada: neměnit původního věřitele, IBAN, VS či doklad; nové období podle potvrzené změny.
5. Plátce se dvěma dětmi nebo dvojím členstvím: dnes alokace a VS podle plátce bez dimenze subjektu; to by mohlo spotřebovat přeplatek A na dluh B. Stejná částka i VS se musí udržet odděleně.
6. Prodejce B bez členství osoby v B: veřejný nákup může být přípustný; „virtuální členství“ vyžaduje potvrzenou vazbu B nebo explicitní proces jejího vzniku, ne fiktivní členství vygenerované kvůli platbě.
7. Chybějící či neshodné IČO, účet, issuer, pravidlo, souhlas, ceník, role nebo účetní řada → stav „k rozhodnutí“, bez automatického předpisu. Administrátor uvidí proč a kdo napraví. Historické případy bez důkazu oddělit, ne hádat.
8. Oprava objednávky/refund/účtovací období, souběh dvou pracovníků, duplicitní job/webhook, smíšený košík s neúspěšnou druhou platbou: nezaměnit subjekt, zamezit duplicitě, zobrazit jednotlivé stavy a bezpečně pokračovat.

## Původní doporučený model (varianty před upřesněním, nadřazený aktuální kontrakt výše)
- `club_subjects`: stabilní interní ID, pracovní kód, ověřená právní identita (IČO není ID osoby ani účet), stav/platnost, veřejný název, odkazy na právní/účetní konfiguraci. Právní subjekt není tým ani oddíl.
- `club_subject_sections`: sportovní oddíly jednoho subjektu, datované změny; volitelný oddíl. Oddíly nemají vlastní účetnictví, pokud nejsou samostatným subjektem.
- `person_subject_memberships` / `person_section_memberships`: osoba/subject/section, období, stav (navrženo/čeká na schválení/aktivní/ukončené/k ověření), audit, jednotlivé zdroje (ruční rozhodnutí, soupiska, přijatá přihláška). Není možné aktivní oddílové členství bez právního členství daného subjektu; případně nejdřív navrhnout vstup. Zamezit překryvu stejné vazby, nikoli členství v různých subjektech.
- `roster_subject_rules`: časově platné mapování soupisky na standardní členství/oddíl a oddělený platební subjekt nebo konkrétní schválený tarif. U hierarchie nepředpokládat dědění bez pravidla; membership provenance odkazuje na skutečný zdroj.
- Pracovní význam „virtuální členství“: sportovní zařazení do A, účetní závazek vůči B, kde je osoba také platným členem; A a B se zobrazují odděleně. Není to typ fiktivní osoby/oddíl ani mechanismus převodu plateb. Členský vztah B a důvod financování musí být explicitní. Alternativa: B je poskytovatel služby, nikoli členství – rozhodnout s vlastníkem, nepoužívat jednu zkratku pro oba scénáře.
- Všechny nové obchodní objekty (nabídka, tarif/dohoda, předpis, objednávka, platba, účet, čítač, doklad, export) mají explicitní subjekt nebo ověřenou vazbu na subjekt. Historický závazek má uložen právní/platební snapshot v okamžiku vzniku. Nepoužívat global current subject ze session jako jediný klíč. Vše ověřit serverově v transakci.
- Jedna aplikace, jeden person ID, společné služby; ne klon instalace ani databáze na každý klub. Subjektově omezené čtení i zápis. Samostatná instalace by ztížila dvojí členství/rodinné přístupy a neřešila konsolidovaný přehled.

### Návrh administrace a rodinného pohledu
Registrář: záložka Členství v kartotéce, vyhledávání a stránkování. Řádek osoba, sloupce subjekt (seskupené sloupce oddílů lze rozbalit), checkbox jen tam, kde lze autorizovanou změnu uložit, jinak indikátor čeká/rozpor/ukončeno. Filtr datum, všechny osoby / bez členství / vícenásobné členství / nejasné mapování / subjekt a oddíl. Vidět zdroj a dobu platnosti; hromadná změna s preview, účinností, důvodem, počtem změn a konflikty (ne destruktivní přepis). Klik na osobu otevře historii a platební vztahy pouze s oprávněním.

Správce: seznam právních subjektů, oddíly, konfigurace právních údajů, soupiska → členství/oddíl, platební pravidlo; jasný rozdíl „Členství“ versus „Platby směřují na…“. Hospodář: subjektový přehled dluhu a přeplatku, doklady, banky, fronty, účetní export; globální pohled jen s explicitní rolí. Košík a rodičovský účet: zobrazit prodávajícího před zaplacením, rozpad na objednávky po subjektech, jejich součty, VS a QR, sjednané měsíční podmínky, nedoplatky a historie zvlášť. Žádné skutečné číslo banky v návrhu.

### Příklady akceptace logiky (syntetické)
| Osoba | Soupiska | Právní členství | Platební pravidlo | Výsledek |
| --- | --- | --- | --- | --- |
| A | Jezevci | CK Bítovská | Bítovská | jeden závazek Bítovská |
| B | Lamy + Jezevci | Kovo + Bítovská | podle dvou sjednaných tarifů | dva oddělené závazky, pokud jsou oba tarify schváleny; žádné automatické dvojité placení |
| C | Jezevci | Bítovská + Kovo | aktivní pravidlo platby Kovo | oba členské vztahy viditelné, pouze určený závazek Kovo |
| D | žádná | ruční členství Kovo | bez sjednaného tarifu | člen, ne automaticky dlužník |
| E | žádná | žádné | veřejný produkt A | zákazník, ne člen; objednávka a doklad A |
| B + C | stejný plátce | různé kombinace | banky A/B | přeplatek jedné právnické osoby nikdy nehradí dluh druhé |
| F | Jezevci | návrh Bítovská, konflikt ručního vyloučení | nevyřešeno | výjimka k posouzení, žádný automatický závazek |

## Původní rozhodovací otázky (zodpovězené body a zbývající otázky viz aktualizace výše)

### P0 — bez odpovědi nelze uzavřít finanční a členský model
1. **Subjekty:** Jaké jsou skutečné právnické osoby a jejich IČO; je TSM či Velodrom skutečně samostatným subjektem, nebo jen oddíl/projekt Kova? Které jsou nyní aktivní a který je stávající účetní subjekt?
2. **Oddíly:** Jaký je úplný seznam sportovních oddílů pod každým subjektem? Může být člen právního subjektu bez oddílu a současně člen více oddílů? Jsou oddíly někdy přesouvány mezi subjekty?
3. **Vznik členství:** Má soupiskové pravidlo přímo založit platné členství, nebo pouze návrh registráři? Jak se eviduje přihláška, souhlas, datum a schvalující? Lze členství bez soupisky, bez aktivního uživatelského účtu a pouze jako nesportující člen?
4. **Ruční editace:** Je checkbox právním rozhodnutím o vstupu/výstupu, nebo ruční výjimkou vůči soupisce? Má ruční výjimka přednost i po změně/rolloveru soupisky, do kdy trvá, vyžaduje-li potvrzení/souhlas? Má odchod ze všech soupisek automaticky ukončit členství, nebo jen navrhnout ukončení?
5. **Konflikty:** Jedna soupiska = jeden členský subjekt/oddíl, nebo může vytvářet více členství? Dědí se z nadřazené soupisky? Co když systém najde odlišná pravidla v rodičovském a podřízeném týmu? Kdo rozhoduje ruční výjimky?
6. **Virtuální členství:** Je B skutečně vždy právním členstvím, které musí již existovat/nově vzniknout přijetím, nebo pouze jiným dodavatelem služby? Má současně zůstat členství A? Smí jednotliví sportovci na stejné soupisce platit jinému subjektu? Jaké jsou podmínky B vůči A a jaký doklad má být vydán?
7. **Příspěvky a tarif:** Platí se jeden příspěvek za subjekt, za oddíl, za osobu nebo za tarif/službu? Kdy je členství ve dvou subjektech bez příplatku vs má mít dva samostatné příspěvky? Může se překrývat měsíční členský tarif a jiný příspěvek? Kdo potvrzuje roční/měsíční částku, výjimku a slevu v každém subjektu?
8. **Účinnost:** Jak řešit vstup/odchod/přesun uprostřed měsíce, již zaplacené roční členství, rozpracované přihlášky a existující dluhy? Doporučení: zachovat původní smlouvu/období a změnu použít pro další období; oprava samostatným auditovaným dokladem.
9. **Prodej:** Smí košík směšovat různé prodávající? Doporučení v první verzi: nepovolit odeslání smíšeného košíku bez rozdělení; další etapa společný košík vytvoří samostatné objednávky a platby. Má být subjekt vidět už na produktu, při volbě varianty i před potvrzením? Prodávající se nastavuje na produktu, variantě, službě či na jednotlivé nabídce?
10. **Účetní tok:** Každý subjekt dodá schválenou právní, bankovní, fakturační a účetní konfiguraci, režim dokladů a oprávnění. Jaké číselné řady (typ/rok/prefix), účty a pokladny, režim oprav/storen a účetní exporty potřebuje? Jednotlivé varianty musí potvrdit účetní; tento dokument neurčuje právní/daňové posouzení.
11. **Banky a online platby:** Jeden účet každého subjektu nebo více? Každý vlastní Fio připojení a Stripe/SumUp merchant, či jen některé? Potřebujeme VS stejný pro plátce u různých subjektů, nebo odlišný? Doporučení unikátní globálně tam, kde lze, vždy však ověřovat subjekt+účet. Jak vyřídit chybnou platbu na jiný účet a žádost o vrácení/převod?
12. **Přístupy:** Kdo vidí společnou kartotéku a kdo pouze svůj subjekt/oddíl? Má registrář B vidět členství v A, kontakt plátce či dluh A? Mají trenéři a organizátoři přesah? Kdo může editovat a schválit změny, účetní export a platební nastavení? Kdo je správce dat a jak řeší souhlasy, právo na přístup/retenci osob mezi subjekty? Potvrdit odpovědnými osobami.

### P1 — provozní funkce a UX
13. Jaké konkrétní soupisky mapovat od počátku a jak naložit s těmi bez mapování, bývalými a importovanými osobami? Dodá vlastník ověřenou mapu (Jezevci/Lamy jsou příklady)?
14. Co znamená člen v exportu pro interní přehled, sportovní svaz, dotaci a jednotlivé právní subjekty (stav k datu, placené vs skutečné členství, oddíl, dvojčlenství)? Jaké externí identifikátory a který subjekt exportuje?
15. Platí klubová cena/sleva, kupon a náhrady kroužku napříč subjekty nebo jen lokálně? Má společný BAR/sklad/doprava účetního vlastníka? Kdo prodává závody, tábory, rezervace, dráhu a jiné služby?
16. Má mít každý subjekt vlastní registrační texty, informační e-maily, odesílatele/podpis a cílení oznámení? U člena s více vazbami deduplikovat jeden obecný e-mail či zaslat zvlášť subjektové dokumenty?
17. Preferovaný výpis: matice všech subjektů s rozbalenými oddíly, nebo volba několika sloupců a zvláštní detail? Má checkbox rovnou měnit členství, nebo se změny sbírají a jednotlivě schválí?
18. Jaký pilot (subjekt, soupisky, syntetické scénáře a odpovědné osoby) a datum přechodu? Staré záznamy nepřepisovat; kdo potvrdí historické přiřazení? Kdo schválí postup „nejprve evidence, poté platby“?

## Původní etapy po schválení (upravený rozsah viz aktualizace výše)
- E0 — vlastník odpoví na P0/P1, účetní/správci subjektů doloží role, mapu, právní a platební konfiguraci. Odsouhlasit model a akceptaci; doplnit úplný soupis producentů ledgers/exports/workerů, případů použití a migrací.
- E1 — aditivní subjektový registr, oddíly, datovaný členský model, read-only náhled mapy a konfliktů; migrace MariaDB/SQLite, žádné implicitní zakládání ani změna globálních stavů. Syntetická validace, audit a dokumentace záloh.
- E2 — kartotéka/matice, ruční rozhodnutí, mapování soupisek a dry-run, integrace přijetí/importu a výstupů, role; zachovat dosavadní tréninkovou a rodinnou logiku. Přejímka výhradně evidence před zapojením finančního toku.
- E3 — stabilní subjekt a snapshot ve finančním modelu; migrace stávajících závazků pouze podle schválených důkazů. Přestavět alokace, kredity, VS, bankovní zdroje, ledger, exporty, ruční a periodické předpisy. Dokladové issuer/rules/series a worker. Oddělené zapínání konfigurací, žádná automatická rozesílka.
- E4 — katalog a checkout: nejprve jeden prodejce na objednávku; souběžně rychlý/asistovaný prodej, programy, akce a rezervace. Teprve podle rozhodnutí smíšený košík orchestrace více objednávek, dílčí úhrady, doprava, sklad, slevy, vratky a brány.
- E5 — integrační/bezpečnostní audit, před/po migraci počty a haléřová kontrola per-subjektu, test obnovy, účetní/UAT pilot se syntetickými daty, samostatné schválení release, nasazení s kompatibilitou, aktivace a živá přejímka po subjektu. Historické PDF, již účtované platby a uzávěrky neměnit.
- Rollback: dokud žádný nový finanční zápis, návrat konfigurace/feature flagů; po skutečných právních závazcích neprovádět destruktivní downgrade, zastavit nové generování, opravy přes standardní účetní evidenci. Migraci nejdřív testovat na izolované obnově; živá data bez explicitního schválení nepřevádět.

## Původní akceptace budoucí realizace (aktuální doplňky a odložené funkce viz výše)
- Jeden person ID, členství A+B či oddílů A1+A2 současně, bez dvojí osoby; různé datum/stav, výjimka ruční editace i po synchronizaci, žádná ztráta historie. Žadatel bez účtu/soupisky zůstane viditelný.
- Zařazení a odchod ze soupisky, sezónní rollover, hierarchie, více zdrojů, konflikty a přesuny včetně privilegovaných a zakázaných změn; platební tarif zvlášť.
- Obě platební cesty (předpis i nákup) správný příjemce/VS/QR/issuer/řada z neměnného snapshotu; chybný účet nebo neúplná konfigurace fail closed. Stejné VS/částka na dvou účtech, stejný plátce s dětmi, částečná/roční platba, přeplatek, refund, změna subjektu po nákupu a duplicita API/workeru testovány bez přeshraniční alokace.
- Doklady a exporty subjekt A nikdy neobsahují peníze či doklady B; samostatné čítače i při souběhu. Historická čísla, uzávěrky a PDF zachovány; globální konsolidace bez dvojího počítání.
- Přímé URL, AJAX, POST, export a přílohy: role A nepřečte/needituje B; podvržený subject_id odmítnut; odpovědná role a rodina vidí jen rozsah oprávnění. Zákazník se před závazkem dozví prodejce; rozdělené objednávky a stavy srozumitelné na mobilu.
- Regrese stávajícího jednosubjektového režimu: členství, knihy, importy, cenotvorba, RSVP, náhrady, rychlá přihláška, Fio, Stripe, SumUp, notifikace, přístup rodiny/widgety a zálohy. Existující integrační/testovací scénáře rozšířit o druhý syntetický subjekt, ne přepisovat očekávání bez důvodu.
- Dokumentace, testy, merge, migrace, release, aktivace a provozní přejímka mají oddělené důkazy. Žádný nový subjekt se nezapne pouhým mergetím kódu.

## Výsledky tohoto řezu a předání
- PASS: přepis načten celý (48 řádků); požadavek přepsán do konceptu; GitHub main ověřen na uvedeném SHA, oddělená pracovní kopie z něj. Lokální fetch původní .git odmítnut kvůli právům, původní checkout se nezměnil.
- PASS: statická inventura výše, identifikována globální členská pole, bankovní singleton, globální dokladová politika, unikátnost řad a párování/alokace podle plátce. Navrženy hranice, otázky, etapy a akceptace.
- NOT RUN: runtime/DB inventura, migrace, testy finančních změn, produkční přístupy/release/aktivace/UAT – nic z toho není povoleným rozsahem konceptu.
- Další krok: vlastník zodpoví zbývající rozhodnutí z aktualizace, pak revize architektury a schválení po etapách. Samotné předání dokumentu ke schválení není povolením zapnout další subjekt.
- PASS: php tools/check-current-docs.php (0 chyb, CURRENT 75 řádků, HANDOFF 80); git diff --check a kontrola staged diff po odstranění koncového prázdného řádku.
- Předání: lokální commit 8cb0e7b4; přímý git push blokován sítí, obsah všech devíti Git blobů se shodou SHA předán přes GitHub API do commitu ab56a9cf a [draft PR #627](https://github.com/KovoPraha/evidenceTreninku/pull/627). Otevřený draft, merge/CI přejímka/deployment NOT RUN, žádná aktivace.
- 15. 12. 2026 upřesnění: PASS dokumentační kontrola a diff check; změněny pouze projektové dokumenty v již otevřeném draft PR #627. Runtime/DB/finanční testy, merge, migrace a nasazení NOT RUN. Rozhodnutí vlastníka o variantě A/B otevřené.
- 15. 12. 2026 druhé potvrzení: PASS dokumentační kontrola a diff check; převzat souběžný main 536aa3d (#625), všech 9 změněných blobů shodných s GitHub, konflikt deníku a rozhodovacího logu vyřešen zachováním obou prací; handoff do 80 řádků. Předání v draft PR #627. Větev obsahuje pouze dokumentační změny tohoto konceptu oproti main. Implementace, migrace, reálné finance, produkční přejímka a deployment tohoto požadavku NOT RUN.

## Implementace a ověření E1/E2 - 15. 12. 2026

- Realizován evidenční řez: migrace `20261215180000_club_subject_memberships` (7 aditivních tabulek, bez seedů), `includes/club_subject_membership.php` a registrátorská agenda `club_subjects_admin.php`. Vlastnictví tabulek doplněno do zálohy `bin/db-backup.php`; nové subjektové ACL nevzniklo.
- Přímá časová projekce ze všech kanonických soupisek respektuje období, více paralelních zdrojů, datované změny mapování a trvalé ruční výjimky. Náhled mapování obsahuje počet zdrojových osob, dopad a konflikty, stale fingerprint je odmítnut. Mapování mohou změnit historický výstup pouze s explicitním datem a důvodem. Dřívější primární vazba se zachovává, je-li stále platná; při nejednoznačnosti bez primární volby je stav ke kontrole, nikoli aktivní dvojčlenství. Ruční transakce odmítá změny bez platného primárního subjektu. Platné denní intervaly stejného složení se kontinuálně slučují.
- Historie obsahuje i úplné uzavřené snapshoty starších přepsaných období z auditních událostí reaktivace / rolloveru. Nekompletní, nedoložené nebo dříve smazané zdrojové období nelze rekonstruovat; historická mapa a kontrola importů jsou součástí pilotu. Současný subjekt/oddíl má aktuální název a IČO; změny identity jsou auditované, název/IČO v historickém CSV nejsou neměnný účetní snapshot.
- V administraci evidence osob: matice se stavem, primární/sekundární/archiv, přehled unikátních osob areálu podle soupisek, filtry k datu, subjektu, historické soupisce a jménu; jednotlivé ruční změny jsou auditované a s ochranou CSRF. Oddělené aktivní/archivní/primární CSV, žádná aktivní grantová osoba bez primárního subjektu; při nenamapované aktuální soupisce se grantový podklad konzervativně vynechá. Export neověřuje podmínky výzvy a neodesílá e-mail. Výběr historie je podklad pro budoucí cílení; integrace komunikační fronty a živé ověření souhlasu zatím nevznikly.
- Rozlišení vůči existujícím procesům: projekce neinterceptuje a neblokuje staré zápisy soupisek, objednávky ani platby; skutečně souběžné/stejnodenní konfliktní zdroje, jejichž pořadí není spolehlivě prokázáno, zůstávají k ručnímu vyřešení. Nepřepisuje globální stav sportovce. Vynucení primárního při všech legacy zápisech/rolloveru před jejich potvrzením, rozsáhlý souběh a runtime výkon na reprezentativních datech jsou otevřené před ostrým cutoverem. Žádné automatické přepínání subjektů podle platby.
- PASS: PHPUnit 4 testy / 41 assertions pro SQLite migraci (včetně opakování), více zdrojů, archiv/návrat, legacy snapshot, primární, konflikty, nezávislost evidence, ruční výjimku, stale/invalid update, mapování a grant. PASS: StaffWorkspaceRegistryTest 15 / 2767; DatabaseBackupOwnershipContractTest 4 / 139. PHP lint všech změněných PHP, dokumentační kontrola a staged diff check viz předání.
- NOT RUN: izolovaná MariaDB migrace, reálné HTTP UI/RBAC a plný suite, výkon a souběh DB, pilot a kontrola historické mapy. Merge, migrace skutečných dat, release, aktivace, lidská přejímka a finance NO. Zůstává otevřeno E1/E2 ověření a pilot; před E3/E4 je nutný schválený finanční kontrakt. Předání v existujícím draft PR #627, oddělená větev, bez merge.
