<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2).'/includes/club_subject_membership.php';
require_once dirname(__DIR__, 2).'/includes/club_subject_pilot.php';

final class ClubSubjectMembershipTest extends TestCase
{
    private PDO $db;
    private int $a;
    private int $b;
    private int $sec;
    private string $today;
    private string $before;
    private string $old;

    protected function setUp(): void
    {
        $this->db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $this->db->exec('PRAGMA foreign_keys=ON');
        foreach ([
            'CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT)',
            'CREATE TABLE club_teams(id INTEGER PRIMARY KEY,name TEXT,team_kind TEXT)',
            'CREATE TABLE club_roster_members(id INTEGER PRIMARY KEY,team_id INT,sportovec_id INT,valid_from TEXT,valid_to TEXT,status TEXT)',
            'CREATE TABLE club_roster_events(id INTEGER PRIMARY KEY,team_id INT,roster_member_id INT,action TEXT,before_json TEXT)',
            'CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INT)',
            'CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT)',
            'CREATE TABLE staff_superadmins(trainer_id INT)',
        ] as $sql) {
            $this->db->exec($sql);
        }
        $this->db->exec("INSERT INTO treneri VALUES(1,1),(2,1); INSERT INTO staff_user_positions VALUES(1,'registrar')");
        $this->db->exec("INSERT INTO sportovci VALUES(1,'Eva','Test'),(2,'Petr','Test'),(3,'Anna','Test'),(4,'Jan','Test')");
        $this->db->exec("INSERT INTO club_teams VALUES(1,'Lamy','roster'),(2,'Kovo','roster'),(3,'Jezevci','roster'),(4,'Skupina','group'),(5,'Unmapped','roster')");
        $migration = require dirname(__DIR__, 2).'/migrations/20261215180000_club_subject_memberships.php';
        self::assertFalse(\clubSubjectAvailable($this->db));
        $migration['up']($this->db);
        $migration['up']($this->db);
        self::assertTrue($migration['verify']($this->db));
        $this->today = \clubSubjectToday();
        $this->before = \clubSubjectPreviousDay($this->today);
        $this->old = \clubSubjectPreviousDay($this->before);
        $this->a = \clubSubjectSave($this->db, 1, 0, '01234567', 'A', 'test');
        $this->b = \clubSubjectSave($this->db, 1, 0, '12345678', 'B', 'test');
        $this->sec = \clubSubjectSaveSection($this->db, 1, 0, $this->a, 'Kids', 'test');
        $this->map(1, $this->a, $this->sec, $this->old);
        $this->map(2, $this->b, null, $this->old);
        $this->map(3, $this->a, null, $this->old);
    }
    private function map(int $team, ?int $s, ?int $sec, string $date): void
    {
        $p = \clubSubjectMappingPreview($this->db, $team, $s, $sec, $date);
        \clubSubjectSaveMapping($this->db, 1, $team, $s, $sec, $date, 'test', $p['fingerprint']);
    }
    private function grant(int $team, int $person, string $from, ?string $to = null, string $status = 'active'): void
    {
        $this->db->prepare('INSERT INTO club_roster_members(team_id,sportovec_id,valid_from,valid_to,status) VALUES(?,?,?,?,?)')->execute([$team,$person,$from,$to,$status]);
    }
    private function person(int $id, ?string $date = null): array
    {
        return \clubSubjectProject(\clubSubjectContext($this->db, [$id]), $id, $date ?? $this->today);
    }
    private function save(int $id, array $m, array $sec, int $primary, ?string $rev = null): array
    {
        return \clubSubjectSavePerson($this->db, 1, $id, $this->today, $m, $sec, $primary, 'test', $rev ?? $this->person($id)['revision']);
    }
    public function testMembershipArchiveHistoryAndGrantDeduplication(): void
    {
        $this->grant(1, 1, $this->old);
        self::assertSame($this->a, $this->person(1)['primary']);
        self::assertTrue($this->person(1)['area_active']);
        $this->grant(2, 1, $this->before);
        self::assertSame($this->a, $this->person(1)['primary']);
        self::assertCount(2, $this->person(1)['current']);
        $this->grant(3, 1, $this->before);
        $this->db->exec("UPDATE club_roster_members SET valid_to='".$this->before."',status='removed' WHERE team_id=1");
        self::assertSame($this->a, $this->person(1)['primary']);
        $this->db->exec("UPDATE club_roster_members SET valid_to='".$this->before."',status='removed' WHERE team_id=3");
        self::assertSame($this->b, $this->person(1)['primary']);
        self::assertArrayHasKey($this->a, $this->person(1)['archived']);
        $this->grant(1, 2, $this->old, $this->old, 'removed');
        self::assertSame('archived', $this->person(2)['status']);
        self::assertSame('active', $this->person(2, $this->old)['status']);
        $this->grant(1, 3, $this->old);
        $this->grant(2, 3, $this->old);
        self::assertSame('review', $this->person(3)['status']);
        $this->grant(5, 4, $this->old);
        self::assertSame('review', $this->person(4)['status']);
        $people = $this->db->query('SELECT * FROM sportovci')->fetchAll(PDO::FETCH_ASSOC);
        $ctx = \clubSubjectContext($this->db);
        $grant = iterator_to_array(\clubSubjectExportRows($people, $ctx, $this->today, 'grant'));
        self::assertCount(1, $grant);
        self::assertSame(1, (int)$grant[0][0]);
        self::assertCount(2, iterator_to_array(\clubSubjectExportRows($people, $ctx, $this->today, 'archived')));
        $this->grant(1, 2, $this->today);
        self::assertSame($this->a, $this->person(2)['primary']);
        self::assertCount(2, $this->person(2)['history']);
        self::assertSame('01234567', $ctx['subjects'][$this->a]['ico']);
        self::assertSame("'=cmd", \clubSubjectCsvCell('=cmd'));
    }
    public function testManualOverridesConflictAndOptimisticWrite(): void
    {
        $this->grant(1, 1, $this->old);
        $this->grant(2, 1, $this->old);
        self::assertSame('review', $this->person(1)['status']);
        $rev = $this->person(1)['revision'];
        $this->save(1, [], [], $this->a, $rev);
        self::assertSame($this->a, $this->person(1)['primary']);
        try {
            $this->save(1, [], [], $this->b, $rev);
            self::fail('stale accepted');
        } catch (\DomainException $e) {
        }
        $p = $this->save(1, [$this->a => 'exclude'], [], $this->b);
        self::assertSame($this->b, $p['primary']);
        self::assertArrayNotHasKey($this->a, $p['current']);
        $this->grant(3, 1, $this->today);
        self::assertArrayNotHasKey($this->a, $this->person(1)['current']);
        $p = $this->save(1, [$this->a => 'auto'], [$this->sec => 'exclude'], $this->b);
        self::assertSame([], $p['current'][$this->a]['sections']);
        try {
            $this->save(1, [$this->a => 'exclude'], [], $this->a);
            self::fail('invalid primary accepted');
        } catch (\DomainException $e) {
        }
        self::assertArrayHasKey($this->a, $this->person(1)['current']);
        $this->save(2, [$this->b => 'include'], [], $this->b);
        self::assertSame($this->b, $this->person(2)['primary']);
        self::assertFalse($this->person(2)['area_active']);
    }
    public function testLegacyHistoryAndSameDayMappingPreservePrimary(): void
    {
        $this->grant(1, 1, $this->today);
        $id = (int)$this->db->lastInsertId();
        $before = ['id' => $id,'team_id' => 1,'sportovec_id' => 1,'status' => 'removed',
            'valid_from' => $this->old,'valid_to' => $this->old];
        $this->db->prepare("INSERT INTO club_roster_events(team_id,roster_member_id,action,before_json) VALUES(1,?,'reactivate_member',?)")
            ->execute([$id,json_encode($before)]);
        self::assertCount(2, $this->person(1)['history']);
        $this->grant(1, 2, $this->today);
        $this->grant(5, 2, $this->today);
        self::assertSame($this->a, $this->person(2)['primary']);
        $this->map(5, $this->b, null, $this->today);
        self::assertCount(2, $this->person(2)['current']);
        self::assertSame($this->a, $this->person(2)['primary']);
    }
    public function testPilotChecksCoverageWithoutPersonalDataOrWrites(): void
    {
        $this->grant(1, 1, $this->old);
        $this->grant(1, 1, $this->before); // duplicate source, same person
        $this->grant(2, 1, $this->before); // settled primary A
        $this->grant(1, 2, $this->old, $this->old, 'removed'); // former
        $this->grant(1, 3, $this->old);
        $this->grant(2, 3, $this->old); // ambiguous
        $this->grant(5, 4, $this->old); // missing map
        $ctx = \clubSubjectContext($this->db);
        $teams = $this->db->query("SELECT id,name FROM club_teams WHERE team_kind='roster'")->fetchAll(PDO::FETCH_ASSOC);
        $report = \clubSubjectPilotInitialize($ctx, $teams, $this->today);
        foreach (range(1, 4) as $person) {
            \clubSubjectPilotRecord($report, \clubSubjectProject($ctx, $person, $this->today));
        }
        self::assertSame(3, $report['area']);
        self::assertSame(1, $report['area_ready']);
        self::assertSame(1, $report['area_unmapped']);
        self::assertSame(2, $report['area_no_primary']);
        self::assertSame(1, $report['conflicts']);
        self::assertSame(1, $report['grant_ready']);
        self::assertSame(1, $report['former_area']);
        self::assertSame(1, $report['historical_gap']);
        self::assertSame(2, $report['teams'][1]['current']);
        self::assertSame(1, $report['teams'][1]['former']);
        self::assertSame(0, $report['teams'][1]['historical_gap']);
        self::assertSame(1, $report['teams'][5]['historical_gap']);
        self::assertSame('unmapped', $report['teams'][5]['mapping']);
        self::assertSame(1, $report['subjects'][$this->a]['grant']);
        $csv = iterator_to_array(\clubSubjectPilotCsvRows($report));
        self::assertCount(4, $csv);
        self::assertStringNotContainsString('Eva', json_encode($csv));
        self::assertSame($ctx, \clubSubjectContext($this->db));
        self::assertTrue(\clubSubjectPilotHasGap(
            ['valid_from' => $this->old,'valid_to' => null],
            [['valid_from' => $this->before,'valid_to' => null,'subject_id' => $this->a]],
            $this->today
        ));
        $this->map(1, null, null, $this->before);
        $ctx = \clubSubjectContext($this->db);
        $report = \clubSubjectPilotInitialize($ctx, $teams, $this->today);
        \clubSubjectPilotRecord($report, \clubSubjectProject($ctx, 1, $this->today));
        self::assertSame('unmapped_explicit', $report['teams'][1]['mapping']);
        self::assertSame(1, $report['teams'][1]['historical_gap']);
    }

    public function testMappingPreviewAndAuthorization(): void
    {
        try {
            $this->map(4, $this->a, null, $this->today);
            self::fail('group accepted');
        } catch (\DomainException $e) {
        }
        try {
            $this->map(5, $this->b, $this->sec, $this->today);
            self::fail('foreign section accepted');
        } catch (\DomainException $e) {
        }
        $p = \clubSubjectMappingPreview($this->db, 5, $this->b, null, $this->today);
        $this->grant(5, 1, $this->today);
        try {
            \clubSubjectSaveMapping($this->db, 1, 5, $this->b, null, $this->today, 'test', $p['fingerprint']);
            self::fail('stale map accepted');
        } catch (\DomainException $e) {
        }
        try {
            \clubSubjectSave($this->db, 2, 0, '11112222', 'C', 'test');
            self::fail('unauthorized');
        } catch (\DomainException $e) {
        }
        self::assertCount(2, \clubSubjectContext($this->db)['subjects']);
        $this->map(5, $this->b, null, $this->today);
        self::assertSame($this->b, $this->person(1)['primary']);
    }
}
