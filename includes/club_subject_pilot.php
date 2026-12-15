<?php

declare(strict_types=1);

require_once __DIR__ . '/club_subject_membership.php';

/** Read-only pilot dashboard. Counts are deduplicated per person, not per source period. */
function clubSubjectPilotInitialize(array $ctx, array $teams, string $date): array
{
    $report = [
        'date' => clubSubjectDate($date),
        'area' => 0, 'area_ready' => 0, 'area_unmapped' => 0, 'area_no_primary' => 0,
        'conflicts' => 0, 'grant_ready' => 0, 'grant_outside_area' => 0,
        'former_area' => 0, 'historical_gap' => 0, 'subjects' => [], 'teams' => [],
    ];
    foreach ($ctx['subjects'] as $id => $subject) {
        $report['subjects'][$id] = [
            'name' => $subject['name'], 'ico' => $subject['ico'],
            'active' => 0, 'archived' => 0, 'grant' => 0,
        ];
    }
    foreach ($teams as $team) {
        $id = (int) $team['id'];
        $rules = clubSubjectRules($ctx['rules'][$id] ?? []);
        $current = null;
        foreach ($rules as $rule) {
            if (clubSubjectOn($rule, $date)) {
                $current = $rule;
                break;
            }
        }
        $subject = (int) ($current['subject_id'] ?? 0);
        $section = (int) ($current['section_id'] ?? 0);
        $report['teams'][$id] = [
            'id' => $id,
            'name' => $team['name'],
            'code' => $team['code'] ?? '',
            'season' => $team['season'] ?? '',
            'status' => $team['status'] ?? '',
            'subject' => $ctx['subjects'][$subject]['name'] ?? '',
            'ico' => $ctx['subjects'][$subject]['ico'] ?? '',
            'section' => $ctx['sections'][$section]['name'] ?? '',
            'effective_on' => $current['effective_on'] ?? '',
            'mapping' => $subject ? 'mapped' : ($current !== null ? 'unmapped_explicit' : 'unmapped'),
            'current' => 0, 'former' => 0, 'historical_gap' => 0,
            'rules' => $rules,
        ];
    }
    return $report;
}

/** Does a documented roster period contain even one date without a subject map? */
function clubSubjectPilotHasGap(array $period, array $rules, string $date): bool
{
    $cursor = $period['valid_from'];
    $end = min($period['valid_to'] ?? $date, $date);
    if ($cursor > $end) {
        return false;
    }
    foreach ($rules as $rule) {
        $to = $rule['valid_to'] ?? $end;
        if ($rule['subject_id'] === null || $to < $cursor) {
            continue;
        }
        if ($rule['valid_from'] > $cursor) {
            return true;
        }
        if ($to >= $end) {
            return false;
        }
        $cursor = clubSubjectNextDay($to);
    }
    return true;
}

/** Call exactly once for each person returned by the canonical projection. */
function clubSubjectPilotRecord(array &$report, array $project): void
{
    $date = $report['date'];
    $area = $project['area_active'];
    $ready = $project['primary'] > 0 && !$project['unmapped'];
    if ($area) {
        $report['area']++;
        $report['area_ready'] += (int) $ready;
        $report['area_unmapped'] += (int) (bool) $project['unmapped'];
        $report['area_no_primary'] += (int) !$project['primary'];
    }
    if ($project['current'] && !$project['primary']) {
        $report['conflicts']++;
    }
    if ($ready) {
        $report['grant_ready']++;
        $report['grant_outside_area'] += (int) !$area;
        $report['subjects'][$project['primary']]['grant']++;
    }
    foreach ($project['current'] as $id => $membership) {
        if ($membership['status'] === 'active') {
            $report['subjects'][$id]['active']++;
        }
    }
    foreach ($project['archived'] as $id => $membership) {
        $report['subjects'][$id]['archived']++;
    }
    $byTeam = [];
    foreach ($project['rosters'] as $period) {
        $id = (int) $period['team_id'];
        if ($period['valid_from'] > $date || !isset($report['teams'][$id])) {
            continue;
        }
        $byTeam[$id] ??= ['current' => false, 'gap' => false];
        $byTeam[$id]['current'] = $byTeam[$id]['current'] || clubSubjectOn($period, $date);
        $byTeam[$id]['gap'] = $byTeam[$id]['gap']
            || clubSubjectPilotHasGap($period, $report['teams'][$id]['rules'], $date);
    }
    $anyGap = false;
    foreach ($byTeam as $id => $state) {
        $report['teams'][$id][$state['current'] ? 'current' : 'former']++;
        $report['teams'][$id]['historical_gap'] += (int) $state['gap'];
        $anyGap = $anyGap || $state['gap'];
    }
    $report['former_area'] += (int) (!$area && (bool) $byTeam);
    $report['historical_gap'] += (int) $anyGap;
}

/** Rows contain roster/subject information and aggregate counts only, never person data. */
function clubSubjectPilotCsvRows(array $report): Generator
{
    foreach ($report['teams'] as $row) {
        yield [
            $report['date'], $row['id'], $row['name'], $row['code'], $row['season'], $row['status'],
            match ($row['mapping']) {
                'mapped' => 'Namapováno',
                'unmapped_explicit' => 'Výslovně odmapováno',
                default => 'Bez mapování',
            },
            $row['subject'], $row['ico'], $row['section'], $row['effective_on'],
            $row['current'], $row['former'], $row['historical_gap'], '', '', '',
        ];
    }
}
