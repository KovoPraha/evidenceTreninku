<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/tv_program.php';
require_once dirname(__DIR__, 2) . '/includes/tv_program_pdf.php';
require_once dirname(__DIR__, 2) . '/includes/tv_admin_overview.php';
require_once dirname(__DIR__, 2) . '/includes/staff_workspaces.php';

final class TvProgramsTest extends TestCase
{
    private PDO $pdo;
    private string $storage;
    private string|false $previousStorage;

    protected function setUp(): void
    {
        $this->previousStorage = getenv('APP_PRIVATE_STORAGE_ROOT');
        $this->storage = sys_get_temp_dir() . '/evidence-tv-test-' . bin2hex(random_bytes(8));
        putenv('APP_PRIVATE_STORAGE_ROOT=' . $this->storage);
        $this->pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->pdo->exec('PRAGMA foreign_keys=ON');
        $this->pdo->exec('CREATE TABLE treneri(id INTEGER PRIMARY KEY)');
        $this->pdo->exec('INSERT INTO treneri VALUES(1),(2)');
        $this->pdo->exec('CREATE TABLE staff_positions(code TEXT PRIMARY KEY,label TEXT,sort_order INTEGER,active INTEGER)');
        $migration = require dirname(__DIR__, 2) . '/migrations/20261104180000_tv_programs.php';
        $migration['up']($this->pdo);
        $broadcast = require dirname(__DIR__, 2) . '/migrations/20261203120000_tv_broadcast.php';
        $broadcast['up']($this->pdo);
        $screen = require dirname(__DIR__, 2) . '/migrations/20261203123000_tv_screen_name.php';
        $screen['up']($this->pdo);
        $migration['up']($this->pdo);
        self::assertTrue($migration['verify']($this->pdo));
    }

    protected function tearDown(): void
    {
        if (is_dir($this->storage . '/tv-images')) {
            foreach (glob($this->storage . '/tv-images/*') ?: [] as $file) {
                unlink($file);
            }
            rmdir($this->storage . '/tv-images');
            rmdir($this->storage);
        }
        $this->previousStorage === false ? putenv('APP_PRIVATE_STORAGE_ROOT') : putenv('APP_PRIVATE_STORAGE_ROOT=' . $this->previousStorage);
        $_SESSION = [];
    }

    private function document(string $text = 'Vítejte v areálu'): array
    {
        return ['name' => 'Recepce', 'slides' => [[
            'id' => 'welcome', 'title' => 'Úvod', 'enabled' => true, 'duration' => 10,
            'background' => '#112233', 'fit' => 'contain', 'asset_id' => null,
            'blocks' => [[
                'text' => $text, 'x' => 120, 'y' => 80, 'width' => 1200, 'font_size' => 72,
                'bold' => true, 'align' => 'center', 'color' => '#ffffff',
                'background' => '#000000', 'background_opacity' => 0.5,
            ]],
        ]]];
    }

    private function image(int $red = 0): int
    {
        $source = tempnam(sys_get_temp_dir(), 'tv-image');
        $image = imagecreatetruecolor(32, 18);
        imagefill($image, 0, 0, imagecolorallocate($image, $red, 0, 0));
        imagepng($image, $source);
        imagedestroy($image);
        try {
            return \tvUploadAsset($this->pdo, $source, 1, false)['id'];
        } finally {
            unlink($source);
        }
    }

    private function schedule(int $id, int $version, int $channel, string $date): void
    {
        \tvMutateProgram($this->pdo, $id, $version, 1, 'schedule', null, 0, [
            'channel_id' => $channel, 'start_date' => $date, 'end_date' => $date,
        ]);
    }

    public function testCalendarSwitchesPublishedRevisionsAtBoundariesAndRestrictsImages(): void
    {
        $route = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $next = \tvCreateProgram($this->pdo, 'Jaro', 1);
        $draft = \tvCreateProgram($this->pdo, 'Nezveřejněná středa', 1);
        $other = \tvCreateProgram($this->pdo, 'Bar', 1);
        $old = $this->document('Zima');
        $new = $this->document("Jaro\nPříliš žluťoučký kůň");
        $asset = $this->image();
        $new['slides'][0]['asset_id'] = $asset;
        $new['slides'][0]['blocks'][0]['font_family'] = 'montserrat';
        $new['slides'][0]['blocks'][0]['italic'] = true;
        \tvMutateProgram($this->pdo, $route, 1, 1, 'publish', $old);
        \tvMutateProgram($this->pdo, $other, 1, 1, 'publish', $this->document('Bar'));
        $this->schedule($route, 2, $route, '2027-01-31');
        $this->schedule($next, 1, $route, '2027-02-01');
        $this->schedule($draft, 1, $route, '2027-02-02');
        \tvMutateProgram($this->pdo, $next, 2, 1, 'publish', $new);

        $switch = \tvLocalTime('2027-02-01', '');
        self::assertSame('direct:' . $route, \tvPublicProgram($this->pdo, $route, $switch)['playback_key']);
        self::assertNull(\tvPublicProgram($this->pdo, $next, $switch));
        self::assertNull(\tvAsset($this->pdo, $asset, false, $switch));
        \tvMutateProgram($this->pdo, $route, 3, 1, 'channel_auto');
        self::assertSame('Zima', \tvPublicProgram($this->pdo, $route, $switch - 1)['document']['slides'][0]['blocks'][0]['text']);
        self::assertNull(\tvAsset($this->pdo, $asset, false, $switch - 1));

        $air = \tvPublicProgram($this->pdo, $route, $switch);
        self::assertSame('auto:' . $next, $air['playback_key']);
        self::assertSame('montserrat', $air['document']['slides'][0]['blocks'][0]['font_family']);
        self::assertTrue($air['document']['slides'][0]['blocks'][0]['italic']);
        self::assertSame($asset, (int)\tvAsset($this->pdo, $asset, false, $switch)['id']);
        self::assertSame($air, \tvPublicProgram($this->pdo, $route, $switch));
        \tvMutateProgram($this->pdo, $next, 3, 1, 'save', $this->document('Rozpracováno'));
        self::assertSame($air, \tvPublicProgram($this->pdo, $route, $switch));
        self::assertNull(\tvPublicProgram($this->pdo, $route, $air['ends_at']));
        self::assertNull(\tvAsset($this->pdo, $asset, false, $air['ends_at']));
        self::assertNull(\tvPublicProgram($this->pdo, $route, $air['ends_at'] + 86400));
        self::assertSame('Bar', \tvPublicProgram($this->pdo, $other, $switch)['document']['slides'][0]['blocks'][0]['text']);
    }

    public function testPauseOverlapAndEmergencyModesAreAuditedAndDeterministic(): void
    {
        $route = \tvCreateProgram($this->pdo, 'Televize', 1);
        $first = \tvCreateProgram($this->pdo, 'První', 1);
        $second = \tvCreateProgram($this->pdo, 'Druhý', 1);
        $date = '2027-01-31';
        $time = \tvLocalTime($date, '');
        $this->schedule($first, 1, $route, $date);
        try {
            $this->schedule($second, 1, $route, $date);
            self::fail('Overlapping term was accepted.');
        } catch (\TvConflictException $error) {
            self::assertStringContainsString('První', $error->getMessage());
        }
        \tvMutateProgram($this->pdo, $first, 2, 1, 'publish', $this->document('První'));
        \tvMutateProgram($this->pdo, $route, 1, 1, 'channel_auto');
        \tvMutateProgram($this->pdo, $first, 3, 1, 'pause');
        self::assertNull(\tvPublicProgram($this->pdo, $route, $time));
        $this->schedule($second, 1, $route, $date);
        try {
            \tvMutateProgram($this->pdo, $first, 4, 1, 'resume');
            self::fail('Resuming an overlapping term was accepted.');
        } catch (\TvConflictException $error) {
            self::assertStringContainsString('Druhý', $error->getMessage());
        }
        \tvMutateProgram($this->pdo, $second, 2, 1, 'publish', $this->document('Druhý'));
        $this->pdo->exec('UPDATE tv_programs SET tv_paused=0 WHERE id=' . $first);
        self::assertNull(\tvPublicProgram($this->pdo, $route, $time), 'Conflicting rows must never select an arbitrary programme.');
        \tvMutateProgram($this->pdo, $route, 2, 1, 'channel_manual', null, 0, ['override_id' => $second]);
        self::assertSame('manual:' . $second, \tvPublicProgram($this->pdo, $route, $time - 86400)['playback_key']);
        \tvMutateProgram($this->pdo, $route, 3, 1, 'channel_stop');
        self::assertNull(\tvPublicProgram($this->pdo, $route, $time));
        self::assertSame('channel_stop', $this->pdo->query('SELECT action FROM tv_program_events ORDER BY id DESC')->fetchColumn());
    }

    public function testPragueDatesUseRealCalendarDaysAndRejectAmbiguousTimes(): void
    {
        foreach (['2027-03-28' => 23, '2027-10-31' => 25] as $date => $hours) {
            self::assertSame($hours * 3600, \tvLocalTime($date, '', true) - \tvLocalTime($date, ''));
            self::assertSame($date, \tvScheduleDate(\tvLocalTime($date, '', true), true)->format('Y-m-d'));
            try {
                \tvLocalTime($date, '02:30');
                self::fail('Ambiguous or missing local time was accepted.');
            } catch (\InvalidArgumentException $error) {
                self::assertStringContainsString('změně hodin', $error->getMessage());
            }
        }
        self::assertSame(strtotime('2027-03-28T01:15:00Z'), \tvLocalTime('2027-03-28', '03:15'));
        self::assertSame(strtotime('2027-10-31T02:15:00Z'), \tvLocalTime('2027-10-31', '03:15', true));
    }

    public function testPdfPacksEverySavedSlideOnA4SheetsAndChoosesThePublishedVersion(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $draft = $this->document("Příliš žluťoučký kůň\nDruhý řádek");
        $draft['slides'][0]['asset_id'] = $this->image();
        $draft['slides'][0]['fit'] = 'cover';
        $draft['slides'][0]['blocks'][0]['font_family'] = 'open-sans';
        $draft['slides'][0]['blocks'][0]['italic'] = true;
        $draft['slides'][1] = array_replace($draft['slides'][0], ['id' => 'same', 'title' => 'Druhý panel']);
        $draft['slides'][2] = array_replace($draft['slides'][0], [
            'id' => 'off', 'title' => 'Třetí panel', 'enabled' => false, 'asset_id' => null,
        ]);
        \tvMutateProgram($this->pdo, $id, 1, 1, 'publish', $draft);
        foreach ([
            ['a4', 'draft', 3], ['a5', 'draft', 2], ['a6', 'draft', 1], ['a5', 'published', 1],
        ] as [$format, $source, $pages]) {
            $pdf = \tvBuildProgramPdf($this->pdo, $id, $format, $source);
            self::assertStringStartsWith('%PDF-', $pdf);
            self::assertSame($pages, preg_match_all('~/Type\s*/Page\b~', $pdf));
            self::assertMatchesRegularExpression('~/MediaBox\s*\[\s*0(?:\.0+)?\s+0(?:\.0+)?\s+841\.89\d*\s+595\.28\d*\s*\]~', $pdf);
            self::assertStringContainsString('/Subtype /Image', $pdf);
        }
        self::assertSame(2, preg_match_all('~/Type\s*/Page\b~', \tvBuildProgramPdf($this->pdo, $id)));
    }

    public function testScreenNamesAndFiltersRemainSeparateFromProgrammeNamesAndAddresses(): void
    {
        $route = \tvCreateProgram($this->pdo, 'Původní program', 1, 'Foyer');
        $item = \tvCreateProgram($this->pdo, 'Jarní nábor', 1);
        $this->schedule($item, 1, $route, '2027-02-01');
        \tvMutateProgram($this->pdo, $route, 1, 1, 'screen_rename', null, 0, ['screen_name' => 'Dolní recepce']);
        $programs = $this->pdo->query('SELECT * FROM tv_programs ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $screen = \tvOverview($programs, [], [], time(), \tvOverviewFilters(['view' => 'screens', 'q' => 'dolni']));
        self::assertSame(1, $screen['count']);
        self::assertSame($route, $screen['rows'][0]['route_id']);
        self::assertSame('Dolní recepce', $screen['rows'][0]['screen_label']);
        self::assertSame('Původní program', $screen['rows'][0]['name']);
        $filtered = \tvOverview($programs, [], [], time(), \tvOverviewFilters(['screen' => $route, 'q' => 'jarni']));
        self::assertSame([$item], array_column($filtered['rows'], 'id'));
        self::assertSame('Koncept', $filtered['rows'][0]['status']);
        self::assertSame('screen_rename', $this->pdo->query('SELECT action FROM tv_program_events ORDER BY id DESC')->fetchColumn());
    }

    public function testOverviewPagesHaveStableProgrammeCountsAndClampOutOfRangePages(): void
    {
        for ($number = 1; $number <= 23; $number++) {
            \tvCreateProgram($this->pdo, sprintf('Program %02d', $number), 1);
        }
        $programs = $this->pdo->query('SELECT * FROM tv_programs ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $firstPage = \tvOverview($programs, [], [], time(), \tvOverviewFilters([]));
        $lastPage = \tvOverview($programs, [], [], time(), \tvOverviewFilters(['page' => '99']));
        self::assertCount(20, $firstPage['rows']);
        self::assertSame(23, $firstPage['count']);
        self::assertSame(2, $lastPage['filters']['page']);
        self::assertSame(['Program 21', 'Program 22', 'Program 23'], array_column($lastPage['rows'], 'name'));
    }

    public function testDraftPublicationAndSubsequentEditsHaveSeparateVisibility(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        self::assertNull(\tvPublicProgram($this->pdo, $id));
        $saved = \tvMutateProgram($this->pdo, $id, 1, 1, 'save', $this->document('První'));
        self::assertNull(\tvPublicProgram($this->pdo, $id));
        $published = \tvMutateProgram($this->pdo, $id, $saved['version'], 1, 'publish', $this->document('První'));
        \tvMutateProgram($this->pdo, $id, $published['version'], 2, 'save', $this->document('Rozpracováno'));
        self::assertSame('První', \tvPublicProgram($this->pdo, $id)['document']['slides'][0]['blocks'][0]['text']);
        self::assertSame('Rozpracováno', \tvDecodeDocument(\tvProgram($this->pdo, $id)['draft_json'])['slides'][0]['blocks'][0]['text']);
        self::assertSame(4, (int)$this->pdo->query('SELECT COUNT(*) FROM tv_program_events')->fetchColumn());
    }

    public function testDisabledSlideTextsAndAssetsNeverAppearInPublication(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $asset = $this->image();
        $document = $this->document('Veřejný text');
        $hidden = $document['slides'][0];
        $hidden['id'] = 'private';
        $hidden['enabled'] = false;
        $hidden['asset_id'] = $asset;
        $hidden['blocks'][0]['text'] = 'Tajný koncept';
        $document['slides'][] = $hidden;
        \tvMutateProgram($this->pdo, $id, 1, 1, 'publish', $document);
        self::assertCount(1, \tvPublicProgram($this->pdo, $id)['document']['slides']);
        self::assertStringNotContainsString('Tajný', \tvJson(\tvPublicProgram($this->pdo, $id)));
        self::assertNull(\tvAsset($this->pdo, $asset));
        self::assertNotNull(\tvAsset($this->pdo, $asset, true));
    }

    public function testImagesRequireACurrentPublishedReferenceIncludingSharedUse(): void
    {
        $first = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $second = \tvCreateProgram($this->pdo, 'Bar', 1);
        $asset = $this->image();
        self::assertNull(\tvAsset($this->pdo, $asset));
        $doc = $this->document();
        $doc['slides'][0]['asset_id'] = $asset;
        \tvMutateProgram($this->pdo, $first, 1, 1, 'publish', $doc);
        \tvMutateProgram($this->pdo, $second, 1, 1, 'publish', $doc);
        self::assertNotNull(\tvAsset($this->pdo, $asset));
        \tvMutateProgram($this->pdo, $first, 2, 1, 'archive');
        self::assertNotNull(\tvAsset($this->pdo, $asset));
        \tvMutateProgram($this->pdo, $second, 2, 1, 'publish', $this->document());
        self::assertNull(\tvAsset($this->pdo, $asset));
    }

    public function testRestoringOldRevisionCreatesOnlyADraftAndOtherProgramsAreRejected(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $first = \tvMutateProgram($this->pdo, $id, 1, 1, 'publish', $this->document('První'));
        \tvMutateProgram($this->pdo, $id, 2, 1, 'publish', $this->document('Druhý'));
        $restored = \tvMutateProgram($this->pdo, $id, 3, 2, 'restore_revision', null, $first['published_revision_id']);
        self::assertSame('První', $restored['document']['slides'][0]['blocks'][0]['text']);
        self::assertSame('Druhý', \tvPublicProgram($this->pdo, $id)['document']['slides'][0]['blocks'][0]['text']);
        $other = \tvCreateProgram($this->pdo, 'Bar', 1);
        $this->expectException(\InvalidArgumentException::class);
        \tvMutateProgram($this->pdo, $other, 1, 1, 'restore_revision', null, $first['published_revision_id']);
    }

    public function testArchivalStopsPlaybackAndRestorationRequiresPublication(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        \tvMutateProgram($this->pdo, $id, 1, 1, 'publish', $this->document());
        \tvMutateProgram($this->pdo, $id, 2, 1, 'archive');
        self::assertNull(\tvPublicProgram($this->pdo, $id));
        \tvMutateProgram($this->pdo, $id, 3, 1, 'unarchive');
        self::assertNull(\tvPublicProgram($this->pdo, $id));
        self::assertCount(1, \tvDecodeDocument(\tvProgram($this->pdo, $id)['draft_json'])['slides']);
    }

    public function testStaleWriterCannotOverwriteOrPublishAndDoesNotCreateAuditOrRevision(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        \tvMutateProgram($this->pdo, $id, 1, 1, 'save', $this->document('První'));
        try {
            \tvMutateProgram($this->pdo, $id, 1, 2, 'publish', $this->document('Přepsáno'));
            self::fail('Stale publication must fail.');
        } catch (\TvConflictException $e) {
            self::assertSame(0, (int)$this->pdo->query('SELECT COUNT(*) FROM tv_program_revisions')->fetchColumn());
            self::assertSame(2, (int)$this->pdo->query('SELECT COUNT(*) FROM tv_program_events')->fetchColumn());
            self::assertSame('První', \tvDecodeDocument(\tvProgram($this->pdo, $id)['draft_json'])['slides'][0]['blocks'][0]['text']);
        }
    }

    public function testMissingAssetRollsBackPublication(): void
    {
        $id = \tvCreateProgram($this->pdo, 'Recepce', 1);
        $doc = $this->document();
        $doc['slides'][0]['asset_id'] = 123;
        try {
            \tvMutateProgram($this->pdo, $id, 1, 1, 'publish', $doc);
            self::fail('Missing image must fail.');
        } catch (\InvalidArgumentException $e) {
            self::assertNull(\tvPublicProgram($this->pdo, $id));
            self::assertSame(1, (int)\tvProgram($this->pdo, $id)['lock_version']);
        }
    }

    public function testEmptyAndSingleSlideProgramsAreValidAndInvalidLayoutIsRejected(): void
    {
        self::assertSame([], \tvNormalizeDocument(['name' => 'Prázdný', 'slides' => []])['slides']);
        $doc = $this->document('</script><script>alert(1)</script>');
        self::assertSame($doc['slides'][0]['blocks'][0]['text'], \tvNormalizeDocument($doc)['slides'][0]['blocks'][0]['text']);
        $doc['slides'][0]['blocks'][0]['x'] = 1900;
        $this->expectException(\InvalidArgumentException::class);
        \tvNormalizeDocument($doc);
    }

    public function testDuplicateSlidesAndUnboundedDurationAreRejected(): void
    {
        foreach (['duplicate', 'duration', 'color', 'font', 'boolean'] as $case) {
            $doc = $this->document();
            if ($case === 'duplicate') {
                $doc['slides'][] = $doc['slides'][0];
            } elseif ($case === 'duration') {
                $doc['slides'][0]['duration'] = 0;
            } elseif ($case === 'color') {
                $doc['slides'][0]['background'] = 'url(javascript:alert(1))';
            } elseif ($case === 'font') {
                $doc['slides'][0]['blocks'][0]['font_size'] = 10000;
            } else {
                $doc['slides'][0]['enabled'] = 'false';
            }
            try {
                \tvNormalizeDocument($doc);
                self::fail('Invalid case accepted: ' . $case);
            } catch (\InvalidArgumentException $e) {
                self::assertNotSame('', $e->getMessage());
            }
        }
    }

    public function testUploadedImagesAreReencodedAndNoStoragePathIsPublic(): void
    {
        $asset = $this->image();
        $meta = \tvAsset($this->pdo, $asset, true);
        self::assertSame('image/jpeg', (new \finfo(FILEINFO_MIME_TYPE))->file(\privateStorageResolve($meta['storage_key'])));
        self::assertSame(32, (int)$meta['width_px']);
        self::assertStringStartsWith('private://tv-images/', $meta['storage_key']);
        $source = tempnam(sys_get_temp_dir(), 'bad-tv-image');
        file_put_contents($source, '<?php echo "bad";');
        try {
            $this->expectException(\SecureUploadException::class);
            \tvUploadAsset($this->pdo, $source, 1, false);
        } finally {
            unlink($source);
        }
    }

    public function testTvPositionIsSeparateFromOtherWorkspaces(): void
    {
        self::assertSame(['tv_operator'], \staffRouteAllowedPositions('tv_programs_admin.php'));
        self::assertSame('trener', \staffPositionDefinitions()['tv_operator']['legacy_role']);
        $_SESSION = ['trener_id' => 1, 'role' => 'admin', 'staff_positions' => ['tv_operator'], 'staff_active_position' => 'tv_operator'];
        self::assertSame(['tv_operator'], \staffAvailablePositions());
        self::assertNotContains('tv_operator', \staffRouteAllowedPositions('sprava_sportovcu.php'));
    }
}
