<?php

declare(strict_types=1);

require_once __DIR__ . '/club_calendar.php';
require_once __DIR__ . '/family_portal.php';
require_once __DIR__ . '/public_calendar_feed.php';

/** Only use the household profiles already authorized by familyPortalOverview. */
function familyPaymentActions(array $overview, int $accountId, int $selectedChild): array
{
    $items = [];
    foreach ($overview as $profile) {
        $person = $profile['person'];
        $id = (int)$person['sportovec_id'];
        if ($selectedChild > 0 && $selectedChild !== $id) {
            continue;
        }
        foreach ($profile['member_charges'] as $charge) {
            if ($charge['status'] !== 'pending' || (int)($charge['payer_account_id'] ?? 0) !== $accountId) {
                continue;
            }
            $items[] = [
                'name' => $person['jmeno'] . ' ' . $person['prijmeni'],
                'title' => $charge['title_snapshot'],
                'date' => $charge['due_on'] ?: null,
                'race' => false,
                'href' => 'platba_predpisu.php?id=' . (int)$charge['id'],
                'action' => 'Zkontrolovat platbu',
            ];
        }
    }
    return $items;
}

/** Same visibility, roster and registration window as the calendar. No registrations are created here. */
function familyRaceActions(PDO $pdo, array $overview, int $accountId, int $selectedChild, DateTimeImmutable $now): array
{
    if (!$overview || !familyPortalTableExists($pdo, 'club_events') || !publicCalendarColumnExists($pdo, 'club_events', 'activity_kind')) {
        return [];
    }
    $query = $pdo->prepare(
        "SELECT e.id,e.name,e.visibility,e.registration_ends_at,e.pricing_policy,e.terms_version,e.consent_text_plain,e.cancellation_policy_plain,e.cancellation_deadline_at "
        . "FROM club_events e WHERE e.activity_kind='race' AND e.planning_status='confirmed' AND e.status='open' "
        . "AND e.visibility IN ('public','rosters','members') AND (e.registration_starts_at IS NULL OR e.registration_starts_at<=?) "
        . "AND e.registration_ends_at BETWEEN ? AND ? AND EXISTS (SELECT 1 FROM club_event_sessions s WHERE s.event_id=e.id "
        . "AND s.status='scheduled' AND s.starts_at BETWEEN ? AND ?) ORDER BY e.registration_ends_at,e.id"
    );
    $stamp = $now->format('Y-m-d H:i:s');
    $query->execute([$stamp, $stamp, $now->modify('+30 days')->format('Y-m-d H:i:s'), $stamp, $now->modify('+1 year')->format('Y-m-d 23:59:59')]);
    $events = $query->fetchAll(PDO::FETCH_ASSOC);
    if (!$events) {
        return [];
    }
    $registered = $pdo->prepare(
        "SELECT 1 FROM club_event_registrations WHERE event_id=? AND sportovec_id=? AND status IN ('confirmed','payment_pending','waitlisted') "
        . "UNION ALL SELECT 1 FROM club_event_planned_participants WHERE event_id=? AND sportovec_id=? AND status IN ('confirmed','planned','waitlisted') LIMIT 1"
    );
    $items = [];
    foreach ($events as $event) {
        $eventId = (int)$event['id'];
        if (!clubCalendarAccountCanSee($pdo, $eventId, $accountId, (string)$event['visibility'])) {
            continue;
        }
        $hasTerms = !empty($event['terms_version']) && !empty($event['consent_text_plain']) && !empty($event['cancellation_policy_plain']) && !empty($event['cancellation_deadline_at']);
        if ($event['pricing_policy'] === 'free' && !$hasTerms) {
            continue;
        }
        foreach ($overview as $profile) {
            $person = $profile['person'];
            $id = (int)$person['sportovec_id'];
            if (($selectedChild > 0 && $selectedChild !== $id) || !clubEventRosterEligibility($pdo, $eventId, $id)) {
                continue;
            }
            $registered->execute([$eventId, $id, $eventId, $id]);
            if ($registered->fetchColumn()) {
                continue;
            }
            $items[] = [
                'name' => $person['jmeno'] . ' ' . $person['prijmeni'],
                'title' => $event['name'],
                'date' => $event['registration_ends_at'],
                'race' => true,
                'action' => 'Zobrazit přihlášku',
                'href' => 'klubovy_kalendar.php?zobrazeni=register#akce-' . $eventId,
            ];
        }
    }
    return $items;
}
