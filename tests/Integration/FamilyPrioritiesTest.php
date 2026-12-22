<?php

declare(strict_types=1);

namespace Tests\Integration;

use DateTimeImmutable;
use PDO;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/family_priorities.php';

final class FamilyPrioritiesTest extends TestCase
{
    public function testPaymentsAreScopedToThePayerAndSelectedChild(): void
    {
        $charge = ['status' => 'pending', 'payer_account_id' => 6, 'title_snapshot' => 'Klub', 'due_on' => null];
        $people = [
            ['person' => ['sportovec_id' => 1, 'jmeno' => 'Eva', 'prijmeni' => 'A'], 'member_charges' => [
                ['id' => 1, 'payer_account_id' => 8] + $charge,
                ['id' => 2, 'status' => 'paid'] + $charge,
                ['id' => 3] + $charge,
            ]],
            ['person' => ['sportovec_id' => 2, 'jmeno' => 'Petr', 'prijmeni' => 'A'], 'member_charges' => [['id' => 4] + $charge]],
        ];
        self::assertSame(['platba_predpisu.php?id=3', 'platba_predpisu.php?id=4'], array_column(\familyPaymentActions($people, 6, 0), 'href'));
        self::assertSame(['Petr A'], array_column(\familyPaymentActions($people, 6, 2), 'name'));
        self::assertSame([], \familyPaymentActions($people, 6, 3));
    }

    public function testOnlyUpcomingOpenRacesWithoutAnExistingEntryAppear(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE club_events (id INTEGER, name TEXT, visibility TEXT, activity_kind TEXT, planning_status TEXT, status TEXT, '
            . 'registration_starts_at TEXT, registration_ends_at TEXT, pricing_policy TEXT, '
            . 'terms_version TEXT, consent_text_plain TEXT, cancellation_policy_plain TEXT, cancellation_deadline_at TEXT)');
        $pdo->exec('CREATE TABLE club_event_sessions (event_id INTEGER, status TEXT, starts_at TEXT)');
        $pdo->exec('CREATE TABLE club_event_registrations (event_id INTEGER, sportovec_id INTEGER, status TEXT)');
        $pdo->exec('CREATE TABLE club_event_planned_participants (event_id INTEGER, sportovec_id INTEGER, status TEXT)');
        $pdo->exec('CREATE TABLE club_event_roster_targets (event_id INTEGER, team_id INTEGER)');
        foreach ([1 => 'members', 2 => 'staff', 3 => 'members'] as $id => $visibility) {
            $pdo->exec("INSERT INTO club_events VALUES ($id, 'Sprint', '$visibility', 'race', 'confirmed', 'open', NULL, '2027-01-03 15:00:00', 'member_charge', NULL, NULL, NULL, NULL)");
            $pdo->exec("INSERT INTO club_event_sessions VALUES ($id, 'scheduled', '2027-01-12 15:00:00')");
        }
        $pdo->exec("UPDATE club_events SET registration_ends_at='2026-12-20 15:00:00' WHERE id=3");
        $pdo->exec("INSERT INTO club_event_registrations VALUES (1, 1, 'waitlisted')");
        $people = [
            ['person' => ['sportovec_id' => 1, 'jmeno' => 'Eva', 'prijmeni' => 'A']],
            ['person' => ['sportovec_id' => 2, 'jmeno' => 'Petr', 'prijmeni' => 'A']],
        ];
        $now = new DateTimeImmutable('2026-12-21');
        $due = \familyRaceActions($pdo, $people, 6, 0, $now);
        self::assertSame(['Petr A'], array_column($due, 'name'));
        self::assertSame('klubovy_kalendar.php?zobrazeni=register#akce-1', $due[0]['href']);
        self::assertSame([], \familyRaceActions($pdo, $people, 6, 1, $now));
        $pdo->exec("INSERT INTO club_event_planned_participants VALUES (1, 2, 'planned')");
        self::assertSame([], \familyRaceActions($pdo, $people, 6, 0, $now));
    }
}
