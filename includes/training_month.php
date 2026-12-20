<?php

declare(strict_types=1);

require_once __DIR__ . '/roster_membership_read_projection.php';
require_once __DIR__ . '/training_plan_coaches.php';
require_once __DIR__ . '/ui_format.php';

const TRAINING_MONTH_CATEGORIES = [
    'mtb' => ['MTB', 'MTB'], 'draha' => ['Dráha', 'DR'], 'silnice' => ['Silnice', 'SIL'],
    'cyklokros' => ['Cyklokros', 'CX'], 'posilovna' => ['Posilovna', 'POS'],
    'atletika' => ['Atletika', 'ATL'], 'cviceni' => ['Cvičení', 'CV'],
    'plavani' => ['Plavání', 'PL'], 'other' => ['Ostatní', 'OST'],
];

function trainingMonthDate(string $month, DateTimeImmutable $now): DateTimeImmutable
{
    $current = $now->modify('first day of this month')->setTime(0, 0);
    $parsed = DateTimeImmutable::createFromFormat('!Y-m', $month, $now->getTimezone());
    if (!$parsed || $parsed->format('Y-m') !== $month || $month < '2000-01' || $parsed > $current->modify('+12 months')) {
        return $current;
    }
    return $parsed;
}

/** @param list<array<string,mixed>> $people */
function trainingMonthPerson(array $people, string $requested): int
{
    foreach ($people as $person) {
        $id = (int)$person['sportovec_id'];
        if ($id > 0 && ($requested === '' || $requested === (string)$id)) {
            return $id;
        }
    }
    throw new DomainException('Tento profil není dostupný.');
}

/**
 * Read only. The caller has already checked the athlete identity or approved family link.
 * Shared access requires a direct competitive membership both now and on the training date.
 * @return array{options:array<string|int,string>,days:array,columns:array,count:int}
 */
function trainingMonthRead(PDO $pdo, int $person, DateTimeImmutable $month, DateTimeImmutable $now, string $scope): array
{
    $today = $now->format('Y-m-d');
    $first = $month->format('Y-m-01');
    $last = $month->format('Y-m-t');
    $read = new RosterMembershipReadProjection($pdo, [$person], min($first, $today), max($last, $today));
    $teams = [];
    $racing = [];
    $rows = $pdo->query("SELECT id,name,activity_kind,status FROM club_teams WHERE team_kind='roster' ORDER BY name,id");
    foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $team) {
        $id = (int)$team['id'];
        $teams[$id] = (string)$team['name'];
        if ($team['activity_kind'] === 'competitive' && $team['status'] === 'active') {
            $racing[$id] = true;
        }
    }

    $canShare = (bool)array_intersect_key($read->directTeamsOn($person, $today), $racing);
    $options = ['moje' => 'Moje tréninky'];
    $available = [];
    $days = [];
    $allowed = [];
    $own = [];
    for ($date = $month; $date->format('Y-m-d') <= $last; $date = $date->modify('+1 day')) {
        $key = $date->format('Y-m-d');
        $direct = $read->directTeamsOn($person, $key);
        $shared = $canShare && array_intersect_key($direct, $racing) ? $racing : [];
        if ($shared) {
            $options['tym'] = 'Celý závodní tým';
        }
        $visible = $direct + $shared;
        $available += $visible;
        $selected = match ($scope) {
            'moje' => $direct,
            'tym' => $shared,
            default => isset($visible[$scope]) ? [(int)$scope => true] : [],
        };
        $allowed[$key] = $read->targetsOn($selected, $key);
        $own[$key] = $read->targetsOn($direct, $key);
        $days[$key] = ['date' => $date, 'events' => []];
    }
    $options += array_intersect_key($teams, $available);
    if (!isset($options[$scope])) {
        throw new DomainException('Tato soupiska není pro vybraný měsíc dostupná.');
    }

    // Only the fields shown on the calendar. No roster of people, descriptions, responses or notes.
    $coaches = trainingPlanCoachNamesSql($pdo, 'p');
    $query = $pdo->prepare(
        "SELECT p.id,p.datum,p.cas_od,p.cas_do,p.nazev,p.kategorie,p.stav,s.nazev AS venue,
                l.team_id,$coaches AS coaches
         FROM planovane_treninky p JOIN training_roster_links l ON l.plan_id=p.id
         LEFT JOIN sportovist s ON s.id=p.sportoviste_id
         WHERE p.datum BETWEEN ? AND ? AND p.stav IN ('planovany','evidovany','zruseny')
         ORDER BY p.datum,p.cas_od IS NULL,p.cas_od,p.id,l.team_id"
    );
    $query->execute([$first, $last]);
    $titles = [];
    $count = 0;
    $personal = [];
    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        $key = (string)$row['datum'];
        $target = (int)$row['team_id'];
        $id = (int)$row['id'];
        // A shared plan can also have another target belonging to the viewer.
        if (isset($own[$key][$target])) {
            $personal[$id] = true;
        }
        if (!isset($allowed[$key][$target]) || isset($days[$key]['events'][$id])) {
            continue;
        }
        $category = (string)$row['kategorie'];
        if (!isset(TRAINING_MONTH_CATEGORIES[$category])) {
            $category = 'other';
        }
        $name = trim((string)$row['nazev']) ?: TRAINING_MONTH_CATEGORIES[$category][0];
        $titles[$category][$name] = true;
        $start = substr((string)$row['cas_od'], 0, 5);
        $end = substr((string)$row['cas_do'], 0, 5);
        $days[$key]['events'][$id] = [
            'id' => $id, 'category' => $category, 'name' => $name,
            'start' => $start, 'time' => $start === '' ? 'Čas neurčen' : $start . ($end === '' ? '' : '–' . $end),
            'venue' => (string)$row['venue'], 'coaches' => (string)$row['coaches'],
            'cancelled' => $row['stav'] === 'zruseny',
            'upcoming' => $row['stav'] === 'planovany' && new DateTimeImmutable(
                $key . ' ' . ($row['cas_od'] ?: '23:59:59'),
                $now->getTimezone()
            ) > $now,
        ];
        ++$count;
    }
    foreach ($days as $key => $day) {
        foreach ($day['events'] as $id => $event) {
            $days[$key]['events'][$id]['own'] = isset($personal[$id]);
        }
    }
    // Keep distinct session types (e.g. two gym groups) in their own columns when they fit.
    // For busy months fall back to the planner's categories and keep individual titles in the cells.
    $separate = array_sum(array_map('count', $titles)) <= 10;
    $columns = [];
    foreach (TRAINING_MONTH_CATEGORIES as $category => [$label, $short]) {
        if (!isset($titles[$category])) {
            continue;
        }
        $names = array_keys($titles[$category]);
        if (!$separate && count($names) > 1) {
            $columns[$category] = [$label, $short];
            continue;
        }
        foreach ($names as $i => $name) {
            $columns[$category . ':' . $name] = [(string)$name, count($names) > 1 ? mb_substr($short, 0, 2) . ($i + 1) : $short];
        }
    }
    return compact('options', 'days', 'columns', 'count');
}
