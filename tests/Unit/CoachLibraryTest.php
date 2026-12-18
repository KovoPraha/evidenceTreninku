<?php

declare(strict_types=1);

namespace Tests\Unit;

use DomainException;
use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2).'/includes/library/stats.php';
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
}
