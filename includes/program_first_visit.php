<?php

declare(strict_types=1);

require_once __DIR__ . '/club_program.php';
require_once __DIR__ . '/roster_membership_read_projection.php';

/** Active enrollments are the source for both online and paper reception. */
function firstVisitEnrollmentSql(): string
{
    return "SELECT e.id,e.offer_id,e.sportovec_id,e.valid_from,e.valid_to,e.activated_at,e.visit_plan_id,e.visit_revision,
                   o.program_id,o.team_id,o.starts_on,o.ends_on,o.name AS offer_name,
                   o.visit_meeting,o.visit_equipment,o.visit_contact,s.jmeno,s.prijmeni,cp.name AS program_name
            FROM club_program_enrollments e JOIN club_program_offers o ON o.id=e.offer_id
            JOIN club_programs cp ON cp.id=o.program_id JOIN sportovci s ON s.id=e.sportovec_id
            WHERE e.status='active' AND (e.source_order_item_id IS NOT NULL OR e.external_payment_status='confirmed')
              AND e.valid_to>=CURRENT_DATE AND o.ends_on>=CURRENT_DATE ";
}

function firstVisitFamilyRows(PDO $pdo, int $accountId): array
{
    if (!clubProgramColumnExists($pdo, 'club_program_enrollments', 'visit_revision')) {
        return [];
    }
    $query = $pdo->prepare(firstVisitEnrollmentSql() . "AND EXISTS (
        SELECT 1 FROM account_person_roles r JOIN verejni_uzivatele a ON a.id=r.account_id
        WHERE a.id=? AND a.aktivni=1 AND a.email_overeno=1 AND r.sportovec_id=e.sportovec_id
          AND r.status='approved' AND r.relation_role IN ('guardian','self')
          AND r.valid_from<=CURRENT_TIMESTAMP AND (r.valid_to IS NULL OR r.valid_to>CURRENT_TIMESTAMP))
        ORDER BY s.prijmeni,s.jmeno,e.valid_from DESC,e.id");
    $query->execute([$accountId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

/** Match a dated plan and effective roster membership. Weekly sales slots alone do not identify a lesson. */
function firstVisitCandidates(PDO $pdo, array $row): array
{
    return firstVisitCandidateMap($pdo, [$row])[$row['id']] ?? [];
}

function firstVisitCandidateMap(PDO $pdo, array $rows): array
{
    $byOffer = [];
    foreach ($rows as $row) {
        $byOffer[$row['offer_id']][] = $row;
    }
    $result = [];
    foreach ($byOffer as $group) {
        $result += firstVisitOfferCandidates($pdo, $group);
    }
    return $result;
}

function firstVisitOfferCandidates(PDO $pdo, array $rows): array
{
    $row = $rows[0];
    $teams = clubProgramPhysicalTeamIds($pdo, $row);
    if (!$teams) {
        return [];
    }
    $from = max(min(array_column($rows, 'valid_from')), $row['starts_on']);
    $to = min(max(array_column($rows, 'valid_to')), $row['ends_on']);
    $marks = implode(',', array_fill(0, count($teams), '?'));
    $venue = clubProgramColumnExists($pdo, 'planovane_treninky', 'sportoviste_id') && clubProgramRuntimeTableExists($pdo, 'sportovist');
    $location = $venue ? 'v.nazev' : 'NULL';
    $join = $venue ? 'LEFT JOIN sportovist v ON v.id=p.sportoviste_id ' : '';
    $physical = clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams');
    $competing = $physical
        ? '(EXISTS (SELECT 1 FROM club_program_physical_teams x WHERE x.program_id=other.program_id AND x.team_id=l.team_id)
            OR (other.team_id=l.team_id AND NOT EXISTS (SELECT 1 FROM club_program_physical_teams x WHERE x.program_id=other.program_id)))'
        : 'other.team_id=l.team_id';
    $query = $pdo->prepare("SELECT p.id,p.datum,p.cas_od,p.cas_do,p.nazev,$location AS venue,l.team_id,
            EXISTS (SELECT 1 FROM club_program_offers other WHERE other.id<>? AND other.starts_on<=p.datum AND other.ends_on>=p.datum
                    AND other.status<>'draft' AND $competing) AS shared_offer
        FROM training_roster_links l JOIN planovane_treninky p ON p.id=l.plan_id $join
        WHERE l.team_id IN ($marks) AND p.datum BETWEEN ? AND ? AND p.stav IN ('planovany','evidovany')
          AND p.cas_od IS NOT NULL
        ORDER BY p.datum,p.cas_od,p.id");
    $query->execute([$row['offer_id'], ...$teams, $from, $to]);
    $members = new RosterMembershipReadProjection($pdo, array_map('intval', array_column($rows, 'sportovec_id')), $from, $to);
    $plans = [];
    foreach ($query as $plan) {
        $eligible = $members->membersForTarget((int) $plan['team_id'], $plan['datum']);
        foreach ($rows as $enrollment) {
            if (!isset($eligible[$enrollment['sportovec_id']]) || $plan['datum'] < $enrollment['valid_from'] || $plan['datum'] > $enrollment['valid_to']
                || $plan['datum'] . ' ' . $plan['cas_od'] < (string) $enrollment['activated_at']) {
                continue;
            }
            $enrollmentId = (int) $enrollment['id'];
            $id = (int) $plan['id'];
            $existing = $plans[$enrollmentId][$id] ?? null;
            $plans[$enrollmentId][$id] = $plan;
            $plans[$enrollmentId][$id]['shared_offer'] = (bool) $plan['shared_offer'] || !empty($existing['shared_offer']);
        }
    }
    return $plans;
}

function firstVisitSelectedPlan(array $row, array $plans): ?array
{
    if ($row['visit_plan_id'] !== null) {
        return $plans[(int) $row['visit_plan_id']] ?? null;
    }
    $first = reset($plans);
    if (!$first || $first['shared_offer']) {
        return null;
    }
    foreach (array_slice($plans, 1) as $next) {
        if ($next['team_id'] !== $first['team_id'] || ($next['datum'] === $first['datum'] && $next['cas_od'] === $first['cas_od'])) {
            return null;
        }
    }
    return $first;
}

function firstVisitPlanLabel(array $plan): string
{
    return (new DateTimeImmutable($plan['datum']))->format('j. n. Y') . ' · ' . substr($plan['cas_od'], 0, 5)
        . ($plan['cas_do'] ? '–' . substr($plan['cas_do'], 0, 5) : '')
        . ' · ' . $plan['nazev'] . ($plan['venue'] ? ' · ' . $plan['venue'] : '');
}
