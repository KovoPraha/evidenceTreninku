<?php

declare(strict_types=1);

namespace Tests\Unit;

use DomainException;
use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2).'/includes/library/views.php';
require_once dirname(__DIR__, 2).'/includes/library/intake_bridge.php';
require_once dirname(__DIR__, 2).'/includes/workspace_navigation.php';

final class CoachLibraryTest extends TestCase
{
    private PDO $db;
    private array $env = [];
    private const SAVE = ['action' => 'save','revision' => 1,'title' => 'Zatáčky','intro' => 'Skrytý úvod',
        'body' => '<h2>Nácvik</h2><p onclick="alert(1)">Brzdění</p><script>leak</script><img src="https://example.test/x">',
        'tags' => 'Zatáčka, zatacka','groups' => ['all'],'sports' => ['mtb','road'],'ages' => ['all']];
    private const PUBLISH = ['action' => 'publish','version' => 1,'revision' => 2,'article_revision' => 1,'confirmed' => '1','label' => 0];

    protected function setUp(): void
    {
        foreach (['KIS_LIBRARY','KIS_LIBRARY_STATS','KIS_LIBRARY_TIME'] as $name) {
            $this->env[$name] = getenv($name);
            putenv($name.'=1');
        }
        foreach (['KIS_LIBRARY_IMPORT_OWNER','KIS_LIBRARY_DRAFT_AUTH','KIS_LIBRARY_EDIT_AUTH'] as $name) {
            $this->env[$name] = getenv($name);
            putenv($name);
        }
        $this->db = new PDO('sqlite::memory:');
        $this->db->exec("PRAGMA foreign_keys=ON;
            CREATE TABLE treneri(id INTEGER PRIMARY KEY, jmeno TEXT, session_version INT DEFAULT 1, aktivni INT DEFAULT 1, role TEXT DEFAULT 'trener', email TEXT);
            INSERT INTO treneri(id,jmeno) VALUES(1,'A'),(2,'B'),(3,'C'),(4,'D');
            CREATE TABLE staff_positions(code TEXT,active INT);
            INSERT INTO staff_positions VALUES('coach',1),('system_admin',1);
            CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT,is_default INT,assigned_by_trainer_id INT);
            INSERT INTO staff_user_positions(trainer_id,position_code,is_default) VALUES(1,'coach',1),(2,'coach',1),(3,'coach',1),(4,'system_admin',1);
            CREATE TABLE staff_superadmins(trainer_id INT);
            INSERT INTO staff_superadmins VALUES(4)");
        $m = require dirname(__DIR__, 2).'/migrations/20261218210000_coach_library.php';
        $m['up']($this->db);
        $m['up']($this->db);
        self::assertTrue($m['verify']($this->db));
        $ordering = require dirname(__DIR__, 2).'/migrations/20261220163000_coach_library_order.php';
        $ordering['up']($this->db);
        $ordering['up']($this->db);
        self::assertTrue($ordering['verify']($this->db));
        $this->user(4, 'system_admin');
        kbAssign($this->db, 3, 0, true, [], 'Test pověření');
        $this->user(1);
    }

    private function user(int $id, string $position = 'coach'): void
    {
        $_SESSION = ['trener_id' => $id,'staff_is_superadmin' => $id === 4,'staff_positions' => [$position],'staff_active_position' => $position,'trener_session_version' => 1];
    }

    private function denied(callable $fn): void
    {
        try {
            $fn();
            self::fail('Přístup měl být odepřen.');
        } catch (DomainException) {
            self::assertFalse($this->db->inTransaction());
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->env as $key => $value) {
            putenv($value === false ? $key : $key.'='.$value);
        }
        $_SESSION = [];
    }

    public function testDashboardAndEmptyCatalogRespectTheAssignedCoachPosition(): void
    {
        require_once dirname(__DIR__, 2).'/includes/library/views.php';
        self::assertTrue(staffLibraryAvailable());
        self::assertSame(['coach'], staffContinuationPositions('coach_library.php'));
        ob_start();
        kbIndex([], kbActor($this->db), []);
        $html = (string)ob_get_clean();
        self::assertStringContainsString('žádné vydané články', $html);
        self::assertStringContainsString('?edit=new', $html);
        self::assertStringContainsString('Moje koncepty', $html);
        self::assertStringNotContainsString('import', $html);
        $this->user(4, 'system_admin');
        self::assertFalse(staffLibraryAvailable());
        self::assertSame([], staffContinuationPositions('coach_library.php'));
        $_SESSION['staff_positions'][] = 'coach';
        self::assertTrue(staffLibraryAvailable());
        putenv('KIS_LIBRARY=0');
        self::assertFalse(staffLibraryAvailable());
        self::assertSame([], staffContinuationPositions('coach_library.php'));
    }

    public function testCatalogGroupsFilteredTitlesWithoutShowingPreviewsOrPrivateMetadata(): void
    {
        require_once dirname(__DIR__, 2).'/includes/library/views.php';
        $catalog = [];
        for ($id = 1; $id <= 13; $id++) {
            $catalog[$id] = ['article' => $id,'title' => 'Slalom '.$id,'groups' => ['club'],'method' => 0,
                'outline' => [['h2','První kapitola']],'author' => 1,'jmeno' => 'Skrytý autor','tags' => [],
                'intro' => 'Skrytý úvod','body' => 'Tělo článku','sports' => ['mtb'],'ages' => ['young'],'form' => 'game'];
        }
        $catalog[13]['groups'][] = 'young';
        $catalog[13]['method'] = 1;
        $catalog[13]['title'] = 'Zatáčky & <slalom>';
        $catalog[14] = ['article' => 14,'locked' => true,'title' => 'Dráha','method' => 1,'outline' => [['h2','Nácvik']]];
        $render = static function (array $filters) use ($catalog): string {
            ob_start();
            kbIndex($catalog, ['id' => 1], $filters);
            return (string)ob_get_clean();
        };
        $html = $render([]);
        self::assertStringContainsString('Vydané články · 14', $html);
        self::assertStringNotContainsString('Upravit pořadí', $html);
        self::assertSame(3, substr_count($html, '<details class="kb-section" open>'));
        self::assertStringContainsString('13 článků', $html);
        self::assertSame(2, substr_count($html, '1 článek'));
        self::assertSame(2, substr_count($html, 'href="?article=13"'));
        self::assertStringContainsString('Zatáčky &amp; &lt;slalom&gt;', $html);
        self::assertStringContainsString('Pouze osnova', $html);
        self::assertStringContainsString('href="?article=14"', $html);
        foreach (['První kapitola','Nácvik','Skrytý úvod','Tělo článku','Skrytý autor','page=','High Level Performance'] as $hidden) {
            self::assertStringNotContainsString($hidden, $html);
        }
        $filtered = $render(['full' => '1','type' => '1']);
        self::assertStringNotContainsString('Pouze osnova', $filtered);
        self::assertStringContainsString('Dostupné v plném znění · 1', $filtered);
        self::assertSame(2, substr_count($filtered, 'href="?article=13"'));
        self::assertStringNotContainsString('href="?article=1"', $filtered);
        $locked = $render(['q' => 'nacvik']);
        self::assertStringContainsString('href="?article=14"', $locked);
        self::assertStringNotContainsString('Kroužek', $locked);
        self::assertStringContainsString('žádné odpovídající články', $render(['ages' => ['adult']]));
    }

    public function testChiefCanOrderSeriesIndependentlyAndRestoreLatest(): void
    {
        $db = $this->db;
        $this->user(3);
        kbAssign($db, 1, 0, null, ['club','young']);
        for ($i = 1; $i <= 5; $i++) {
            kbWrite($db, ['title' => 'Cyklokroužek '.$i.'/5','groups' => ['club','young']] + self::SAVE);
            kbWrite($db, ['version' => $i,'label' => 1] + self::PUBLISH);
        }
        $sections = static fn () => kbSections(kbCatalog($db, kbActor($db)), kbGroupOrders($db));
        $club = $sections()['club'];
        self::assertSame([5,4,3,2,1], array_keys($club));
        $snapshot = kbOrderSnapshot('club', $club, false);
        foreach (['[]','[1,2,3,4,4]','[1,2,3,4,6]','[1,2,3,4,"5"]','[1,2,3,4]', 'invalid'] as $bad) {
            $this->denied(fn () => kbSaveGroupOrder($db, 'club', $snapshot, 'manual', $bad));
        }
        $save = static fn () => kbSaveGroupOrder($db, 'club', $snapshot, 'manual', '[1,2,3,4,5]');
        $this->denied(fn () => kbSaveGroupOrder($db, 'locked', $snapshot, 'manual', '[1,2,3,4,5]'));
        $this->denied(fn () => kbSaveGroupOrder($db, 'young', $snapshot, 'manual', '[1,2,3,4,5]'));
        $this->user(1);
        $this->denied($save);
        $this->denied(fn () => kbOrderEditor(kbCatalog($db, kbActor($db)), kbActor($db), [], 'club'));
        $this->user(4, 'system_admin');
        $this->denied($save);
        $this->user(3);
        self::assertSame([], kbGroupOrders($db));
        $save();
        $this->denied($save);
        $this->user(1);
        self::assertSame([1,2,3,4,5], array_keys($sections()['club']));
        self::assertSame([5,4,3,2,1], array_keys($sections()['young']));
        $subset = array_intersect_key(kbCatalog($db, kbActor($db)), array_flip([4,2]));
        self::assertSame([2,4], array_keys(kbSections($subset, kbGroupOrders($db))['club']));
        $this->user(2);
        self::assertSame(['locked'], array_keys($sections()));
        self::assertSame([5,4,3,2,1], array_keys($sections()['locked']));
        $this->user(3);
        $old = kbOrderSnapshot('club', $sections()['club'], true);
        kbWrite($db, ['action' => 'copy','article_revision' => 2] + self::PUBLISH);
        kbWrite($db, ['version' => 6,'label' => 1,'revision' => 1,'article_revision' => 2] + self::PUBLISH);
        self::assertSame([1,2,3,4,5], array_keys($sections()['club']));
        $this->denied(fn () => kbSaveGroupOrder($db, 'club', $old, 'latest', ''));
        kbWrite($db, ['groups' => ['club']] + self::SAVE);
        kbWrite($db, ['version' => 7,'label' => 1] + self::PUBLISH);
        self::assertSame([1,2,3,4,5,6], array_keys($sections()['club']));
        kbWrite($db, ['action' => 'archive','version' => 4,'article_revision' => 2] + self::PUBLISH);
        self::assertSame([1,2,3,5,6], array_keys($sections()['club']));
        $snapshot = kbOrderSnapshot('club', $sections()['club'], true);
        kbSaveGroupOrder($db, 'club', $snapshot, 'latest', '');
        self::assertSame([6,1,5,3,2], array_keys($sections()['club']));
        self::assertSame([], kbGroupOrders($db));
        self::assertSame(2, (int)$db->query("SELECT COUNT(*) FROM kb_audit WHERE event='group_order'")->fetchColumn());
    }

    public function testNamedAccessOnlyAndLiveRevocation(): void
    {
        $db = $this->db;
        self::assertSame(['all'], kbActor($db)['groups']);
        self::assertContains('coach_library.php', array_column(array_merge(...array_values(workspaceMenu('coach', false))), 'route'));
        $this->denied(fn () => kbAssign($db, 1, 0, null, ['hlp']));
        $this->denied(fn () => kbWrite($db, ['groups' => ['club']] + self::SAVE));
        $this->user(4);
        $this->denied(fn () => kbActor($db));
        $this->user(4, 'system_admin');
        $this->denied(fn () => kbAssign($db, 4, 0, true, [], 'Test pověření'));
        $this->denied(fn () => kbAssign($db, 3, 1, false, [], 'Test pověření'));
        $this->user(3);
        kbAssign($db, 1, 0, null, ['club','hlp']);
        $this->denied(fn () => kbAssign($db, 1, 0, null, ['young']));
        $this->user(1);
        self::assertSame(['all','club','hlp'], kbActor($db)['groups']);
        staffAccessWritePositions($db, 1, 4, [['position_code' => 'coach','is_default' => 1]], [], '');
        $this->denied(fn () => kbActor($db));
        $db->exec("INSERT INTO staff_user_positions(trainer_id,position_code,is_default) VALUES(1,'coach',1)");
        self::assertSame(['all'], kbActor($db)['groups']);
    }

    public function testDraftOwnershipLockedProjectionAndNoSearchLeaks(): void
    {
        $db = $this->db;
        $this->user(3);
        kbAssign($db, 1, 0, null, ['club']);
        kbAssign($db, 2, 0, null, ['older','hlp']);
        $this->user(1);
        kbWrite($db, ['groups' => ['club']] + self::SAVE);
        $this->user(2);
        self::assertSame([], kbDrafts($db, kbActor($db)));
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), 1));
        $this->user(3);
        self::assertCount(1, kbDrafts($db, kbActor($db)));
        $this->denied(fn () => kbWrite($db, self::PUBLISH));
        $this->user(1);
        $this->denied(fn () => kbWrite($db, ['label' => 1] + self::PUBLISH));
        kbWrite($db, self::PUBLISH);
        $item = kbCatalog($db, kbActor($db))[1];
        self::assertSame('<h2 id="kap-1">Nácvik</h2><p>Brzdění</p>', $item['body']);
        self::assertCount(1, $item['tags']);
        self::assertTrue(kbMatches($item, ['sports' => ['road'],'ages' => ['pre']]));
        $this->user(2);
        $locked = kbCatalog($db, kbActor($db))[1];
        self::assertEqualsCanonicalizing(['locked','article','method','title','outline'], array_keys($locked));
        self::assertTrue(kbMatches($locked, ['q' => 'nacvik']));
        self::assertFalse(kbMatches($locked, ['q' => 'brzdeni']));
        self::assertFalse(kbMatches($locked, ['sports' => ['road']]));
        $this->denied(fn () => kbVisit($db, 1, 0));
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), 1));
        $this->user(3);
        kbAssign($db, 2, 1, null, ['club']);
        $this->user(2);
        self::assertSame($item, kbAccessibleVersion($db, kbActor($db), 1));
        $this->denied(fn () => kbWrite($db, ['action' => 'copy'] + self::PUBLISH));
    }

    public function testPublishedSnapshotPromotionAndArchive(): void
    {
        $db = $this->db;
        kbWrite($db, self::SAVE);
        kbWrite($db, self::PUBLISH);
        kbWrite($db, ['action' => 'copy','article_revision' => 2] + self::PUBLISH);
        kbWrite($db, ['version' => 2,'title' => 'Další'] + self::SAVE);
        $this->denied(fn () => kbWrite($db, ['version' => 2] + self::SAVE));
        $this->user(3);
        $this->denied(fn () => kbWrite($db, ['action' => 'promote'] + self::PUBLISH));
        kbWrite($db, ['action' => 'promote','article_revision' => 2] + self::PUBLISH);
        $live = kbCatalog($db, kbActor($db))[1];
        self::assertSame(1, $live['method']);
        self::assertSame(1, $live['author']);
        self::assertSame('Zatáčky', $live['title']);
        $this->user(1);
        $this->denied(fn () => kbWrite($db, ['version' => 2,'article_revision' => 3] + self::PUBLISH));
        kbWrite($db, ['action' => 'copy','article_revision' => 3] + self::PUBLISH);
        kbWrite($db, ['version' => 3,'article_revision' => 3,'revision' => 1] + self::PUBLISH);
        self::assertSame(0, kbCatalog($db, kbActor($db))[1]['method']);
        $this->user(3);
        kbWrite($db, ['action' => 'archive','version' => 3,'article_revision' => 4] + self::PUBLISH);
        self::assertSame([], kbCatalog($db, kbActor($db)));
        self::assertCount(1, kbCatalog($db, kbActor($db), true));
        $this->user(2);
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), 3));
    }

    public function testVisitsAreOptionalBoundedAndPrivate(): void
    {
        $db = $this->db;
        kbWrite($db, self::SAVE);
        kbWrite($db, self::PUBLISH);
        $this->denied(fn () => kbVisit($db, 1, 0));
        $this->user(2);
        putenv('KIS_LIBRARY_STATS=0');
        $this->denied(fn () => kbVisit($db, 1, 0));
        putenv('KIS_LIBRARY_STATS=1');
        kbVisit($db, 1, 40);
        $db->exec('UPDATE kb_visits SET touched=touched-20');
        kbVisit($db, 1, 300);
        kbVisit($db, 1, 0);
        $db->exec('UPDATE kb_visits SET touched=touched-1801');
        kbVisit($db, 1, 0);
        $this->denied(fn () => kbReport($db, []));
        $this->user(3);
        $report = kbReport($db, []);
        self::assertSame(2, $report['opens']);
        self::assertCount(1, $report['readers']);
        self::assertLessThanOrEqual(15, $report['people'][2]['seconds']);
        $db->exec("UPDATE kb_visits SET visit_day='2001-01-01'");
        self::assertSame(1, kbPurge($db));
    }

    public function testMethodAndRecommendationRules(): void
    {
        $db = $this->db;
        $this->user(3);
        kbWrite($db, ['groups' => ['club','young']] + self::SAVE);
        kbWrite($db, ['label' => 1] + self::PUBLISH);
        $a = kbCatalog($db, kbActor($db))[1];
        self::assertSame(1, $a['method']);
        self::assertSame([2], kbSimilar($a, [1 => $a,2 => ['article' => 2] + $a,3 => ['locked' => true],4 => ['article' => 4,'tags' => []] + $a]));
        $this->user(2);
        kbWrite($db, ['body' => '<p>Bez nadpisu</p>'] + self::SAVE);
        $this->denied(fn () => kbWrite($db, ['version' => 2] + self::PUBLISH));
        kbWrite($db, ['groups' => []] + self::SAVE);
        $this->denied(fn () => kbWrite($db, ['version' => 3] + self::PUBLISH));
    }

    public function testExpandedPromptUsesImportChoicesAndProducesAValidTemplate(): void
    {
        $prompt = str_replace("\r\n", "\n", kbInputPrompt());
        self::assertStringContainsString('Nic nezkracuj, nesumarizuj ani obsahově nepřepracovávej.', $prompt);
        self::assertStringContainsString('Štítky – navrhni 5 až 10', $prompt);
        foreach ([KB_SPORTS, KB_AGES, KB_FORMS] as $choices) {
            self::assertStringContainsString("\n".implode(', ', $choices)."\n", $prompt);
        }
        self::assertStringEndsWith('Výsledek této kontroly nevypisuj.', $prompt);
        self::assertSame(1, substr_count($prompt, "\nKIS 1\n"));
        $template = explode("\n\nPokračuj až", explode("\nKIS 1\n", $prompt)[1])[0];
        $data = kbInputPayload("KIS 1\n".strtr($template, [
            '[Název článku]' => 'Jízda ve skupině',
            '[Vybrané disciplíny]' => 'Silnice, Dráha',
            '[Vybrané věkové kategorie]' => 'Kadeti, Junioři',
            '[Vybraná forma]' => '',
            '[Jednotlivé štítky oddělené čárkou]' => 'střídání, vedení',
        ]));
        self::assertSame('Jízda ve skupině', $data['title']);
        self::assertSame(['road','track'], $data['sports']);
        self::assertSame(['cadet','junior'], $data['ages']);
        self::assertSame('', $data['form']);
        self::assertCount(3, $data['outline']);
    }

    public function testMobilePasteCreatesOnePrivateVersion(): void
    {
        $db = $this->db;
        $this->user(3);
        $block = KB_INPUT_EXAMPLE."\n### Druhá část\n- **3 × 20 s**\n- [Zdroj](https://example.org/a?b=1&c=2)";
        $request = str_repeat('a', 32);
        $this->denied(fn () => kbImportDraft($db, $block, $request));
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        self::assertTrue(kbIntakeOwner(kbActor($db)));
        $data = kbInputPayload(str_replace("\n", "\r\n", $block));
        self::assertSame(['kids','mtb'], $data['sports']);
        self::assertSame(['start','young'], $data['ages']);
        self::assertSame('game', $data['form']);
        self::assertCount(3, $data['outline']);
        self::assertSame(['reakce','rovnováha'], $data['tags']);
        self::assertStringContainsString('<ul><li><strong>3 × 20 s</strong>', $data['body']);
        self::assertStringContainsString('https://example.org/a?b=1&amp;c=2', $data['body']);
        self::assertSame([], kbDrafts($db, kbActor($db)));
        $id = kbImportDraft($db, $block, $request);
        self::assertSame($id, kbImportDraft($db, $block, $request));
        $this->denied(fn () => kbImportDraft($db, $block.'!', $request));
        $saved = kbVersion($db, $id);
        self::assertSame(3, $saved['owner']);
        self::assertSame([], $saved['groups']);
        self::assertSame($data['body'], $saved['body']);
        self::assertSame([], kbCatalog($db, kbActor($db)));
        $this->user(1);
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), $id));
        $this->denied(fn () => kbImportDraft($db, $block, $request));
        $db->exec("INSERT INTO kb_access VALUES(1,1,'[]',1)");
        $this->denied(fn () => kbImportDraft($db, $block, $request));
        self::assertFalse(kbIntakeOwner(kbActor($db)));
        self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM kb_versions WHERE published=0')->fetchColumn());
        self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_visits')->fetchColumn());
        self::assertStringNotContainsString('Semafor', implode('', $db->query('SELECT details FROM kb_audit')->fetchAll(PDO::FETCH_COLUMN)));
        $this->user(3);
        kbWrite($db, ['action' => 'discard','version' => $id,'confirmed' => 1,'revision' => 1]);
        $this->denied(fn () => kbImportDraft($db, $block, str_repeat('a', 32)));
        $db->exec('UPDATE kb_access SET chief=0 WHERE trainer_id=3');
        $this->denied(fn () => kbImportDraft($db, $block.'!', str_repeat('b', 32)));
        $db->exec('UPDATE kb_access SET chief=1 WHERE trainer_id=3');
        $db->exec('DELETE FROM staff_user_positions WHERE trainer_id=3');
        $this->denied(fn () => kbImportDraft($db, $block.'!', str_repeat('b', 32)));
    }

    public function testEditorUsesOnlyOwnDraftsAndCurrentArticlesWithStableLinks(): void
    {
        require_once dirname(__DIR__, 2).'/.github/scripts/library-pilot.php';
        $db = $this->db;
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        $config = libraryDraftConfig("<?php\n", $auth);
        $edit = libraryDraftConfig($config, $auth, true);
        self::assertSame($edit, libraryDraftConfig($edit, $auth, true));
        self::assertStringContainsString("KIS_LIBRARY_DRAFT_AUTH', '$auth", libraryDraftConfig($edit, '', true));
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        $server = ['REQUEST_METHOD' => 'POST','HTTP_X_KIS_DRAFT_KEY' => $key];
        $query = ['intake' => 'editor'];
        $request = fn (array $in) => kbEditorRequest($db, $key, $in);
        $search = ['operation' => 'search','query' => '','scope' => 'all','offset' => 0];
        $read = ['operation' => 'read','kind' => 'article','id' => 1,'offset' => 0];
        self::assertFalse(kbBridgeAllowed($server, $query, []));
        $this->denied(fn () => $request($search));
        putenv('KIS_LIBRARY_EDIT_AUTH='.$auth);
        self::assertTrue(kbBridgeAllowed($server, $query, []));
        self::assertFalse(kbBridgeAllowed($server, $query, ['session' => 'x']));
        $this->denied(fn () => kbEditorRequest($db, str_repeat('0', 64), $search));
        $this->denied(fn () => $request($search + ['owner' => 1]));
        $this->denied(fn () => $request(['operation' => 'publish']));
        kbWrite($db, ['body' => '<h2>Plán</h2><p><strong>Část 1</strong> a cíl.</p>'] + self::SAVE);
        kbWrite($db, self::PUBLISH);
        kbWrite($db, self::SAVE);
        kbWrite($db, ['version' => 2] + self::PUBLISH);
        kbWrite($db, ['title' => 'Cizí koncept'] + self::SAVE);
        $this->denied(fn () => $request(['kind' => 'draft','id' => 3] + $read));
        self::assertCount(2, $request($search)['items']);
        self::assertCount(1, $request(['query' => 'plan'] + $search)['items']);
        $data = $request($read);
        self::assertSame('Část 1', $data['parts'][1]['text']);
        self::assertArrayNotHasKey('files', $data);
        self::assertArrayNotHasKey('owner', $data);
        $part = ['index' => $data['parts'][1]['index'],'before' => 'Část 1','after' => 'První díl','link_article' => 2];
        $save = ['operation' => 'edit','kind' => 'article','id' => 1,'token' => $data['token'],'changes' => [$part],'append' => '## Další krok'];
        $this->denied(fn () => $request(['changes' => [['link_article' => 3] + $part]] + $save));
        $this->denied(fn () => $request(['token' => 'old'] + $save));
        $this->denied(fn () => $request($save + ['publish' => true]));
        $this->denied(fn () => $request(['append' => '[Koncept](https://kis.kovopraha.cz/coach_library.php?edit=3)'] + $save));
        self::assertSame(['draft_id' => 4,'article_id' => 1,'published' => false,'image_count' => 0,'missing_pictures' => []], $request($save));
        self::assertSame($data, $request($read));
        $this->denied(fn () => $request($save));
        $v = kbVersion($db, 4);
        self::assertSame([2], $v['links']);
        self::assertSame(['all'], $v['groups']);
        self::assertStringContainsString('<strong><a href="coach_library.php?article=2">První díl</a></strong>', $v['body']);
        self::assertCount(2, $v['outline']);
        $draft = $request(['kind' => 'draft','id' => 4] + $read);
        self::assertSame('coach_library.php?article=2', $draft['parts'][1]['url']);
        $change = ['kind' => 'draft','id' => 4,'token' => $draft['token'],'changes' => [['index' => -1,'before' => 'Zatáčky','after' => 'Rozcestník','link_article' => 0]],
            'append' => '[Díl](https://kis.kovopraha.cz/coach_library.php?article=2)'] + $save;
        self::assertSame(4, $request($change)['draft_id']);
        $this->denied(fn () => $request($change));
        self::assertSame('Rozcestník', kbVersion($db, 4)['title']);
        self::assertSame([2,2], kbVersion($db, 4)['links']);
        self::assertCount(1, $request(['scope' => 'draft'] + $search)['items']);
        $this->user(3);
        kbWrite($db, ['version' => 4,'label' => 1,'article_revision' => 2] + self::PUBLISH);
        self::assertSame('Rozcestník', $request($read)['title']);
        $this->denied(fn () => $request($save));
        $this->denied(fn () => $request(['kind' => 'draft','id' => 4] + $read));
        $db->exec('UPDATE kb_articles SET archived=1 WHERE id=1');
        $this->denied(fn () => $request($read));
        self::assertCount(1, $request($search)['items']);
        $db->exec('UPDATE kb_access SET chief=0 WHERE trainer_id=3');
        $this->denied(fn () => $request($search));
    }

    public function testEditingOnePartPreservesPrivateFilesAndDetectsBrowserWrites(): void
    {
        $db = $this->db;
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        putenv('KIS_LIBRARY_EDIT_AUTH='.$auth);
        $id = kbImportDraft($db, KB_INPUT_EXAMPLE, str_repeat('r', 32), $key);
        $files = ['privatekey' => ['alt' => 'Private label','ext' => 'jpg']];
        $body = '<h2>Plán</h2><p>A &amp; B</p><img data-file="privatekey"><table><tr><td>12</td></tr></table>';
        $p = kbPayload(['body' => $body] + self::SAVE, $files, $id);
        kbQuery($db, 'UPDATE kb_versions SET payload=? WHERE id=?', [kbJson($p),$id]);
        $read = ['operation' => 'read','kind' => 'draft','id' => $id,'offset' => 0];
        $data = kbEditorRequest($db, $key, $read);
        self::assertStringNotContainsString('privatekey', kbJson($data));
        self::assertStringNotContainsString('Private label', kbJson($data));
        self::assertSame(1, $data['image_count']);
        $change = ['index' => $data['parts'][1]['index'],'before' => 'A & B','after' => 'A & C','link_article' => 0];
        $save = ['operation' => 'edit','kind' => 'draft','id' => $id,'token' => $data['token'],'changes' => [$change],'append' => ''];
        kbEditorRequest($db, $key, $save);
        $after = kbVersion($db, $id);
        self::assertSame(str_replace('A &amp; B', 'A &amp; C', $p['body']), $after['body']);
        self::assertSame($files, $after['files']);
        $next = kbEditorRequest($db, $key, $read);
        kbQuery($db, 'UPDATE kb_versions SET revision=revision+1 WHERE id=?', [$id]);
        $this->denied(fn () => kbEditorRequest($db, $key, ['token' => $next['token'],'changes' => [],'append' => 'Další'] + $save));
        self::assertSame($after['body'], kbVersion($db, $id)['body']);
    }

    public function testEditorPreservesLongCzechTextWithoutSendingFileData(): void
    {
        $text = str_repeat('ř', 16001);
        [, $parts] = kbEditorParts('<p>'.$text.'</p><img data-file="secret" src="private"><p>konec</p>');
        $v = ['published' => 1,'article' => 1,'title' => 'Test','intro' => '','tags' => []];
        $body = '';
        $offset = 0;
        do {
            $page = kbEditorRead($v, $parts, 't', $offset);
            $body .= implode('', array_column($page['parts'], 'text'));
            self::assertStringNotContainsString('secret', kbJson($page));
            $offset = $page['next_offset'];
        } while ($offset !== null);
        self::assertSame($text.'konec', $body);
    }

    public function testPrivateBridgeRejectsBrowserAuthorityAndCanBeRevoked(): void
    {
        require_once dirname(__DIR__, 2).'/.github/scripts/library-pilot.php';
        $db = $this->db;
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        $config = "<?php\ndeclare(strict_types=1);\n";
        $enabled = libraryDraftConfig($config, $auth);
        self::assertSame($enabled, libraryDraftConfig($enabled, $auth));
        self::assertStringNotContainsString($auth, libraryDraftConfig($enabled, ''));
        $this->denied(fn () => libraryDraftConfig($enabled, 'invalid'));
        $server = ['REQUEST_METHOD' => 'POST','HTTP_X_KIS_DRAFT_KEY' => $key];
        $query = ['intake' => 'mcp'];
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        self::assertFalse(kbBridgeAllowed($server, $query, []));
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        self::assertTrue(kbBridgeAllowed($server, $query, []));
        self::assertFalse(kbBridgeAllowed($server, $query, ['session' => 'a']));
        self::assertFalse(kbBridgeAllowed($server + ['HTTP_ORIGIN' => 'https://example.org'], $query, []));
        self::assertFalse(kbBridgeAllowed($server, $query + ['user' => '3'], []));
        self::assertFalse(kbBridgeAllowed(['REQUEST_METHOD' => 'GET'] + $server, $query, []));
        self::assertFalse(kbBridgeAllowed(['HTTP_X_KIS_DRAFT_KEY' => str_repeat('0', 64)] + $server, $query, []));
        foreach (['publish','owner','groups','url','request_id','version'] as $name) {
            $this->denied(fn () => kbBridgeInput(kbJson(['block' => KB_INPUT_EXAMPLE,$name => 1])));
        }
        $block = kbBridgeInput(kbJson(['block' => str_replace("\n", "\r\n", KB_INPUT_EXAMPLE)."\r\n"]));
        self::assertSame(KB_INPUT_EXAMPLE, $block);
        $request = hash('sha256', $block);
        $_SESSION = [];
        $this->denied(fn () => kbImportDraft($db, $block, $request, ''));
        $id = kbImportDraft($db, $block, $request, $key);
        self::assertSame($id, kbImportDraft($db, $block, $request, $key));
        self::assertSame($id, kbImportDraft($db, $block, str_repeat('a', 32), $key));
        $this->denied(fn () => kbImportDraft($db, $block.'!', $request, $key));
        $saved = kbVersion($db, $id);
        self::assertSame(3, $saved['owner']);
        self::assertSame(0, $saved['published']);
        self::assertSame([], $saved['groups']);
        self::assertSame(['kids','mtb'], $saved['sports']);
        self::assertSame(['start','young'], $saved['ages']);
        self::assertSame(['reakce','rovnováha'], $saved['tags']);
        $this->user(1);
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), $id));
        putenv('KIS_LIBRARY_IMPORT_OWNER=1');
        self::assertFalse(kbBridgeAllowed($server, $query, []));
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        foreach (['UPDATE treneri SET aktivni=0 WHERE id=3','UPDATE kb_access SET chief=0 WHERE trainer_id=3',
            'DELETE FROM staff_user_positions WHERE trainer_id=3'] as $sql) {
            $db->exec($sql);
            $this->denied(fn () => kbImportDraft($db, $block, $request, $key));
            $db->exec('UPDATE treneri SET aktivni=1 WHERE id=3');
            $db->exec('UPDATE kb_access SET chief=1 WHERE trainer_id=3');
        }
        self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM kb_versions')->fetchColumn());
        self::assertSame(1, (int)$db->query("SELECT COUNT(*) FROM kb_audit WHERE event='draft_import'")->fetchColumn());
        self::assertStringNotContainsString($key, implode('', $db->query('SELECT details FROM kb_audit')->fetchAll(PDO::FETCH_COLUMN)));
    }

    public function testIllustratedEnvelopeHasNoBrowserAuthorityOrExtraFields(): void
    {
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        $server = ['REQUEST_METHOD' => 'POST','HTTP_X_KIS_DRAFT_KEY' => $key];
        $q = ['intake' => 'illustrated'];
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        self::assertFalse(kbBridgeAllowed($server, $q, []));
        putenv('KIS_LIBRARY_EDIT_AUTH='.$auth);
        self::assertTrue(kbBridgeAllowed($server, $q, []));
        self::assertFalse(kbBridgeAllowed($server, $q, ['session' => 'x']));
        self::assertFalse(kbBridgeAllowed($server + ['HTTP_ORIGIN' => 'https://example.invalid'], $q, []));
        self::assertFalse(kbBridgeAllowed($server, $q + ['publish' => '1'], []));
        $post = ['block' => "text\r\nline",'captions' => '["A","B"]'];
        foreach ([[0 => 20],[1 => 10,2 => 10]] as $sizes) {
            $files = ['pictures' => ['size' => $sizes,'error' => array_fill_keys(array_keys($sizes), 0)]];
            self::assertSame(["text\nline",['A','B'],$files['pictures']], kbIllustratedFields($post, $files));
            $this->denied(fn () => kbIllustratedFields($post + ['owner' => '3'], $files));
            $this->denied(fn () => kbIllustratedFields($post, $files + ['other' => []]));
        }
        foreach ([[1 => 10],[1 => 1,3 => 2],[0 => 1,1 => 1],[1 => PRIVATE_STORAGE_MAX_BATCH_BYTES,2 => 1]] as $bad) {
            $this->denied(fn () => kbIllustratedFields($post, ['pictures' => ['size' => $bad,'error' => array_fill_keys(array_keys($bad), 0)]]));
        }
    }

    public function testIllustratedDraftIsCompletePrivateAtomicAndRetrySafe(): void
    {
        $db = $this->db;
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        putenv('KIS_LIBRARY_EDIT_AUTH='.$auth);
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kb09-'.bin2hex(random_bytes(8));
        $old = getenv('APP_PRIVATE_STORAGE_ROOT');
        putenv('APP_PRIVATE_STORAGE_ROOT='.$root);
        $block = KB_INPUT_EXAMPLE."\nPrvní\n[OBRÁZEK 1]\nDruhý\n**[OBRÁZEK 2]**";
        $pics = [];
        foreach ([40,72] as $width) {
            ob_start();
            imagepng(imagecreatetruecolor($width, 12));
            $pics[count($pics) + 1] = (string)ob_get_clean();
        }
        $labels = ['Čára A','Čára B'];
        $save = static fn ($source, $images) => kbImportIllustrated($db, $key, $source, $labels, $images);
        $dir = dirname(kbPath(str_repeat('b', 32)));
        $disk = static fn () => glob($dir.DIRECTORY_SEPARATOR.'*') ?: [];
        try {
            $this->denied(fn () => kbImportIllustrated($db, 'bad', $block, $labels, $pics));
            $this->denied(fn () => $save(str_replace('OBRÁZEK 1', 'OBRÁZEK 3', $block), $pics));
            $this->denied(fn () => $save(KB_INPUT_EXAMPLE, $pics));
            $this->denied(fn () => $save($block, [1 => $pics[1]]));
            $this->denied(fn () => $save($block, [1 => $pics[1],2 => 'bogus']));
            $this->denied(fn () => $save($block, $pics + [3 => $pics[1]]));
            $this->denied(fn () => kbImportIllustrated($db, $key, $block, ['A','<img>'], $pics));
            self::assertSame([], $disk());
            self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_versions')->fetchColumn());
            $result = $save($block, $pics);
            $id = $result['draft_id'];
            self::assertTrue($result['created']);
            self::assertFalse($result['published']);
            self::assertSame(2, $result['image_count']);
            self::assertSame([], $result['missing_pictures']);
            $v = kbVersion($db, $id);
            self::assertSame(3, $v['owner']);
            self::assertEmpty($v['groups']);
            self::assertEmpty($v['published']);
            self::assertSame($labels, array_column($v['files'], 'alt'));
            self::assertSame([40,72], array_map(static fn ($k) => getimagesize(kbPath($k))[0], $v['images']));
            self::assertSame(2, substr_count($v['body'], '?version='.$id.'&amp;file='));
            $original = $disk();
            self::assertCount(2, $original);
            self::assertSame(array_replace($result, ['created' => false]), $save($block, $pics));
            self::assertSame($original, $disk());
            self::assertSame($v, kbVersion($db, $id));
            $db->exec("CREATE TRIGGER fail_kb BEFORE INSERT ON kb_audit BEGIN SELECT RAISE(ABORT, 'fixture'); END");
            try {
                $save($block."\nJiný článek", $pics);
                self::fail('Expected database failure');
            } catch (\PDOException $e) {
                self::assertStringContainsString('fixture', $e->getMessage());
            }
            self::assertSame($original, $disk());
            self::assertSame(1, (int)$db->query('SELECT COUNT(*) FROM kb_versions')->fetchColumn());
            $db->exec('DROP TRIGGER fail_kb');
            self::assertNotSame($id, $save($block, [1 => $pics[2],2 => $pics[1]])['draft_id']);
        } finally {
            foreach ($disk() as $file) {
                unlink($file);
            }
            @rmdir($dir);
            @rmdir($root);
            putenv($old === false ? 'APP_PRIVATE_STORAGE_ROOT' : 'APP_PRIVATE_STORAGE_ROOT='.$old);
        }
    }

    public function testPictureMarkersBlockPublishingUntilResolvedAndRejectAmbiguousInput(): void
    {
        $p = kbInputPayload(KB_INPUT_EXAMPLE."\n**[OBRÁZEK 1]**\n[obrazek 2]");
        self::assertSame(['image_count' => 0,'missing_pictures' => [1,2]], kbPictureSummary($p));
        self::assertSame([1,2], array_keys(kbPictureBlocks($p['body'])));
        self::assertStringContainsString('[OBRÁZEK 1]', kbInputPrompt());
        $this->denied(fn () => kbPictureBlocks('<p>[OBRÁZEK 1]</p><div>[OBRÁZEK 1]</div>'));
        $this->denied(fn () => kbPictureBlocks('<p>[OBRÁZEK 13]</p>'));
        $this->denied(fn () => kbPictureBlocks('<p>Text [OBRÁZEK 1]</p>'));
        $db = $this->db;
        kbWrite($db, ['body' => $p['body']] + self::SAVE);
        $this->denied(fn () => kbWrite($db, self::PUBLISH));
        $this->denied(fn () => kbWrite($db, ['version' => 1,'revision' => 2,'pictureCount' => 1] + self::SAVE));
        self::assertSame($p['body'], kbVersion($db, 1)['body']);
        self::assertSame(2, kbVersion($db, 1)['revision']);
    }

    public function testWordPicturesFollowBodyOrderAndNeverReadExternalData(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'kb-doc-');
        self::assertNotFalse($path);
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kb-'.bin2hex(random_bytes(6));
        $old = getenv('APP_PRIVATE_STORAGE_ROOT');
        putenv('APP_PRIVATE_STORAGE_ROOT='.$root);
        $created = [];
        $make = static function (string $rel, string $extra = '') use ($path): void {
            $zip = new \ZipArchive();
            self::assertTrue($zip->open($path, \ZipArchive::OVERWRITE | \ZipArchive::CREATE));
            $zip->addFromString('[Content_Types].xml', '<Types>wordprocessingml.document.main+xml</Types>');
            $zip->addFromString('word/document.xml', $extra.'<w:document xmlns:w="urn:w" xmlns:a="urn:a" xmlns:r="urn:r">'
                .'<w:body><a:blip r:embed="b"/><a:blip r:embed="a"/></w:body></w:document>');
            $zip->addFromString('word/_rels/document.xml.rels', '<Relationships><Relationship Id="a" Type="urn:/image" Target="media/a.png"/>'
                .'<Relationship Id="b" Type="urn:/image" '.$rel.'/></Relationships>');
            foreach (['a' => 10,'b' => 20] as $name => $width) {
                ob_start();
                imagepng(imagecreatetruecolor($width, 8));
                $zip->addFromString('word/media/'.$name.'.png', (string)ob_get_clean());
            }
            $zip->close();
        };
        try {
            $make('Target="media/b.png"');
            $input = kbInputPayload(KB_INPUT_EXAMPLE."\n**[OBRÁZEK 1]**\nPopisek\n[OBRÁZEK 2]");
            $p = kbPlacePictures($input, 42, kbWordImages($path), [1 => 'A & B'], 2, $created);
            self::assertSame(['image_count' => 2,'missing_pictures' => []], kbPictureSummary($p));
            self::assertSame([20,10], array_map(static fn ($f) => getimagesize($f)[0], $created));
            self::assertStringContainsString('alt="A &amp; B"', $p['body']);
            self::assertSame(2, substr_count($p['body'], '?version=42&amp;file='));
            self::assertSame($input['outline'], $p['outline']);
            self::assertSame($input['tags'], $p['tags']);
            self::assertSame(['jpg','jpg'], array_column($p['files'], 'ext'));
            foreach (['TargetMode="External" Target="media/b.png"','Target="https://invalid.test/b.png"','Target="../b.png"'] as $bad) {
                $make($bad);
                $this->denied(fn () => iterator_to_array(kbWordImages($path)));
            }
            $make('Target="media/b.png"', '<!DOCTYPE document>');
            $this->denied(fn () => iterator_to_array(kbWordImages($path)));
        } finally {
            unlink($path);
            foreach ($created as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            if ($created) {
                @rmdir(dirname($created[0]));
                @rmdir($root);
            }
            putenv($old === false ? 'APP_PRIVATE_STORAGE_ROOT' : 'APP_PRIVATE_STORAGE_ROOT='.$old);
        }
    }

    public function testMalformedIntakeAndAuthorityFieldsAreRejected(): void
    {
        $example = KB_INPUT_EXAMPLE;
        self::assertStringContainsString('<p>15. den</p><ol><li>A</li><li>B</li></ol>', kbInputPayload($example."\n15. den\n1. A\n2. B")['body']);
        foreach (['','KIS 1',str_repeat('a', 120001),$example.'<script>bad()</script>',$example.'![foto](https://example.org)',
            $example.'[odkaz](javascript:bad)',str_replace('MTB', 'Nesmysl', $example),
            str_replace('MTB', 'Všechny disciplíny', $example),str_replace('Hra', 'Hra, Lekce', $example),
            str_replace('---', "Název: znovu\n---", $example),str_replace('---', "Publikum: Obecné\n---", $example)] as $block) {
            $this->denied(fn () => kbInputPayload($block));
        }
    }

    private function privatePilot(): string
    {
        require_once dirname(__DIR__, 2).'/includes/session_security.php';
        require_once dirname(__DIR__, 2).'/includes/library/series_view.php';
        require_once dirname(__DIR__, 2).'/csrf_helper.php';
        $m = require dirname(__DIR__, 2).'/migrations/20261228123000_coach_library_series.php';
        $m['up']($this->db);
        $m['up']($this->db);
        self::assertTrue($m['verify']($this->db));
        $this->user(3);
        $key = bin2hex(random_bytes(32));
        $auth = '3:'.hash('sha256', $key);
        foreach (['KIS_LIBRARY_SERIES','KIS_SERIES_READ','KIS_SERIES_WRITE'] as $name) {
            $this->env[$name] = getenv($name);
            putenv($name.'=1');
        }
        putenv('KIS_LIBRARY_IMPORT_OWNER=3');
        putenv('KIS_LIBRARY_DRAFT_AUTH='.$auth);
        putenv('KIS_LIBRARY_EDIT_AUTH='.$auth);
        return $key;
    }

    private function series(array $p = []): array
    {
        return ksWrite($this->db, $p + ['request' => bin2hex(random_bytes(16)),'op' => 'create','title' => 'Soukromá série',
            'outline' => "První\nDruhý\nTřetí\nČtvrtý\nPátý",'ages' => ['young'],'groups' => ['club'],'sports' => ['track']]);
    }

    public function testPrivateSeriesPromptUsesSavedIdentityAndNoArticleContent(): void
    {
        $this->privatePilot();
        $actor = kbActor($this->db);
        $this->series(['title' => 'Základy','outline' => 'Skrytá kapitola']);
        $second = $this->series(['title' => "Dráha & </textarea><script>1</script>\nDíl „A“",'outline' => '']);
        foreach ([1 => 'Základy',2 => 'Dráha & </textarea><script>1</script> Díl „A“'] as $id => $title) {
            $s = ksLoad($this->db, 3, $id);
            $prompt = ksSeriesPrompt($s);
            self::assertStringContainsString("„{$title}“ (ID série $id)", $prompt);
            self::assertStringContainsString("series=$id, chapter=\"\", offset=0", $prompt);
            foreach (['read_series_plan','next_offset','Po mém výslovném schválení','Nikdy automaticky nepublikuj','Načtení ani uložení nesimuluj'] as $phrase) {
                self::assertStringContainsString($phrase, $prompt);
            }
            self::assertStringEndsWith('Nic neukládej.', $prompt);
            self::assertStringNotContainsString('Skrytá kapitola', $prompt);
            self::assertStringNotContainsString('pěti', $prompt);
            ob_start();
            try {
                ksPage($this->db, $actor, [], ['series' => $id,'title' => 'Jiný název']);
                $html = (string)ob_get_contents();
            } finally {
                ob_end_clean();
            }
            self::assertStringContainsString(kbH($prompt).'</textarea>', $html);
            self::assertStringNotContainsString('</textarea><script>1', $html);
        }
        $this->series(['series' => $second['series'],'revision' => 1,'op' => 'settings','title' => 'Nový název']);
        self::assertStringContainsString('„Nový název“ (ID série 2)', ksSeriesPrompt(ksLoad($this->db, 3, 2)));
    }

    public function testSeriesIsInvisibleByDefaultAndToOtherChiefs(): void
    {
        $key = $this->privatePilot();
        $db = $this->db;
        $server = ['REQUEST_METHOD' => 'POST','HTTP_X_KIS_DRAFT_KEY' => $key];
        $q = ['intake' => 'series'];
        putenv('KIS_LIBRARY_SERIES=0');
        self::assertFalse(kbBridgeAllowed($server, $q, []));
        $this->denied(fn () => $this->series());
        putenv('KIS_LIBRARY_SERIES=1');
        self::assertTrue(kbBridgeAllowed($server, $q, []));
        self::assertFalse(kbBridgeAllowed($server, $q, ['session' => 'a']));
        $s = $this->series();
        $p = ['series' => 1,'chapter' => $s['order'][0],'revision' => 1,'op' => 'save'];
        $this->series($p + self::SAVE);
        self::assertSame([], kbDrafts($db, kbActor($db)));
        self::assertSame([], kbCatalog($db, kbActor($db)));
        $this->denied(fn () => kbAccessibleVersion($db, kbActor($db), 1));
        $this->user(4, 'system_admin');
        kbAssign($db, 2, 0, true, [], 'Další šéfredaktor');
        foreach ([1,2,4] as $user) {
            $this->user($user);
            $this->denied(fn () => ksActor($db));
            $this->denied(fn () => $this->series());
            $this->denied(fn () => ksVersion($db, $user, 1));
            $this->denied(fn () => ksLoad($db, $user, 1));
        }
        $this->user(3);
        $db->exec('UPDATE kb_access SET chief=0 WHERE trainer_id=3');
        $this->denied(fn () => ksActor($db, $key));
        $this->denied(fn () => ksActor($db));
        self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_visits')->fetchColumn());
    }

    public function testSeriesPlanOrderingProgressAndCopies(): void
    {
        $this->privatePilot();
        $db = $this->db;
        kbWrite($db, self::SAVE);
        kbWrite($db, ['label' => 1] + self::PUBLISH);
        $actor = kbActor($db);
        $catalog = kbCatalog($db, $actor);
        $s = $this->series();
        $b = $this->series();
        [$a,$c] = $s['order'];
        $r = 1;
        $edit = function (string $op, string $chapter, array $params = []) use (&$r): array {
            $out = $this->series(['op' => $op,'series' => 1,'revision' => $r,'chapter' => $chapter] + $params);
            ++$r;
            return $out;
        };
        $edit('details', $a, ['source' => 1,'depends' => [$c]]);
        $this->denied(fn () => $edit('details', $c, ['depends' => [$a]]));
        $edit('review', $a);
        $edit('ready', $a);
        $copy = $edit('copy', $c, ['kind' => 'article','target' => 1,'expected' => '1.2']);
        $edit('review', $c);
        $edit('ready', $c);
        self::assertEquals(40, ksProgress(ksLoad($db, 3, 1), $catalog)['percent']);
        $edit('order', $c, ['direction' => 'up']);
        self::assertSame($c, array_key_first(ksLoad($db, 3, 1)['chapters']));
        self::assertSame($b['order'], array_keys(ksLoad($db, 3, 2)['chapters']));
        $edit('save', $c, ['title' => 'Nová verze'] + self::SAVE);
        $edit('restore', $c, ['target' => $copy['version']]);
        $plan = ksLoad($db, 3, 1);
        self::assertSame('draft', $plan['chapters'][$c]['state']);
        self::assertSame('Zatáčky', ksVersion($db, 3, $plan['chapters'][$c]['text'])['title']);
        self::assertSame($catalog, kbCatalog($db, $actor));
        foreach ([[],['series' => 1],['series' => 1,'mode' => 'plan'],['series' => 1,'chapter' => $c],['series' => 1,'chapter' => $c,'mode' => 'edit'],
            ['series' => 1,'chapter' => $c,'mode' => 'preview']] as $query) {
            ob_start();
            try {
                ksPage($db, $actor, $catalog, $query);
                $html = (string)ob_get_contents();
            } finally {
                ob_end_clean();
            }
            self::assertSame(isset($query['series']) && !isset($query['chapter']) ? 1 : 0, substr_count($html, 'Kopírovat pokyn'));
            self::assertStringContainsString('Soukromá příprava', $html);
            self::assertStringNotContainsString('Náhled a vydání', $html);
        }
        $edit('archive', $c);
        self::assertSame(4, ksProgress(ksLoad($db, 3, 1), $catalog)['count']);
        $db->exec('UPDATE kb_articles SET archived=1');
        self::assertSame('stale', ksStatus($plan['chapters'][$a], kbCatalog($db, $actor)));
    }

    public function testSeriesMcpIsScopedPaginatedAndIdempotent(): void
    {
        $key = $this->privatePilot();
        $db = $this->db;
        $s = $this->series();
        $id = $s['order'][0];
        $read = ['op' => 'read','chapter' => $id,'series' => 1,'offset' => 0];
        $p = ['op' => 'append','revision' => 1,'confirmed' => true,'request' => str_repeat('r', 20),
            'series' => 1,'chapter' => $id,'body' => "## Úvod\nTady začínáme\n".str_repeat('x', 9000),'captions' => []];
        putenv('KIS_SERIES_WRITE=0');
        $this->denied(fn () => ksBridge($db, $key, $p, []));
        self::assertSame([], ksBridge($db, $key, $read, [])['parts']);
        putenv('KIS_SERIES_WRITE=1');
        $this->denied(fn () => ksBridge($db, $key, ['confirmed' => false] + $p, []));
        $this->denied(fn () => ksBridge($db, $key, ['op' => 'ready'] + $p, []));
        $this->denied(fn () => ksBridge($db, $key, ['body' => '[OBRÁZEK 1]'] + $p, []));
        $out = ksBridge($db, $key, $p, []);
        self::assertFalse($out['published']);
        self::assertTrue(ksBridge($db, $key, $p, [])['repeated']);
        $this->denied(fn () => ksBridge($db, $key, ['body' => 'Změna'] + $p, []));
        $this->denied(fn () => ksBridge($db, $key, ['request' => str_repeat('x', 20)] + $p, []));
        $page = ksBridge($db, $key, $read, []);
        self::assertSame(8000, $page['next_offset']);
        self::assertNull(ksBridge($db, $key, ['offset' => 8000] + $read, [])['next_offset']);
        $patch = ['op' => 'patch','series' => 1,'chapter' => $id,'revision' => 2,'request' => str_repeat('p', 18),
            'index' => $page['parts'][1]['index'],'before' => 'Tady','after' => 'Zde','confirmed' => true];
        ksBridge($db, $key, $patch, []);
        self::assertSame('Zde začínáme', ksBridge($db, $key, $read, [])['parts'][1]['text']);
        self::assertSame(2, (int)$db->query('SELECT COUNT(*) FROM kb_series_revisions')->fetchColumn());
        self::assertSame(0, (int)$db->query('SELECT COUNT(*) FROM kb_articles')->fetchColumn());
    }

    public function testSeriesUsesTheReviewedGroupOrderWithoutEditingTheGroup(): void
    {
        $key = $this->privatePilot();
        $db = $this->db;
        for ($i = 1; $i <= 5; ++$i) {
            kbWrite($db, ['title' => $i.'. Lekce','groups' => ['club']] + self::SAVE);
            kbWrite($db, ['version' => $i,'label' => 1] + self::PUBLISH);
        }
        $order = [1,2,3,4,5];
        kbQuery($db, 'INSERT INTO kb_group_order(group_code,article_ids) VALUES(?,?)', ['club',kbJson($order)]);
        $catalog = kbCatalog($db, kbActor($db));
        $items = kbSections($catalog, kbGroupOrders($db))['club'];
        $this->series(['outline' => '']);
        $p = ['op' => 'sources','series' => 1,'revision' => 1,'group' => 'club','selected' => [5,3,2,1,4]];
        $this->denied(fn () => $this->series($p + ['snapshot' => 'obsolete']));
        $this->series($p + ['snapshot' => kbOrderSnapshot('club', $items, true)]);
        $s = ksLoad($db, 3, 1);
        self::assertSame($order, array_column($s['chapters'], 'source'));
        self::assertSame($order, kbGroupOrders($db)['club']);
        self::assertSame($catalog, kbCatalog($db, kbActor($db)));
        self::assertSame([], kbDrafts($db, kbActor($db)));
        self::assertSame('1. Lekce', ksNumber(1, '1. Lekce'));
        $sources = ksBridge($db, $key, ['op' => 'read','series' => 0,'chapter' => 'sources','offset' => 0], []);
        self::assertCount(5, $sources['items']);
        $copy = ['op' => 'copy_source','series' => 1,'chapter' => array_key_first($s['chapters']),'revision' => 2,'sourceVersion' => 1,
            'request' => bin2hex(random_bytes(16)),'confirmed' => true];
        $this->denied(fn () => ksBridge($db, $key, ['sourceVersion' => 2] + $copy, []));
        $result = ksBridge($db, $key, $copy, []);
        self::assertSame('1. Lekce', ksVersion($db, 3, $result['version'])['title']);
        self::assertSame([], kbDrafts($db, kbActor($db)));
        self::assertSame($catalog, kbCatalog($db, kbActor($db)));
    }
}
