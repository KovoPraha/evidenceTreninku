<?php

declare(strict_types=1);
require_once __DIR__ . '/roster_membership_read_projection.php';

require_once __DIR__ . '/family_portal.php';
require_once __DIR__ . '/public_calendar_feed.php';
require_once __DIR__ . '/app_url.php';
require_once __DIR__ . '/roster_hierarchy.php';

final class FamilyCalendarFeedException extends RuntimeException
{
}

/** @return array<string,mixed>|null */
function familyCalendarFeedState(PDO $pdo, int $accountId): ?array
{
    if ($accountId < 1 || !publicCalendarHasTables($pdo, ['family_calendar_feeds'])) {
        return null;
    }
    $statement = $pdo->prepare('SELECT id,account_id,token_hint,active,created_at,rotated_at,revoked_at FROM family_calendar_feeds WHERE account_id=?');
    $statement->execute([$accountId]);
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    return is_array($row) ? $row : null;
}

/** @return array{token:string,hint:string,created:bool} */
function familyCalendarFeedIssue(PDO $pdo, int $accountId): array
{
    if ($accountId < 1 || !publicCalendarHasTables($pdo, ['family_calendar_feeds', 'family_calendar_feed_events'])) {
        throw new FamilyCalendarFeedException('Rodinný kalendář zatím není připravený.');
    }
    if (familyPortalAuthorizedPeople($pdo, $accountId) === []) {
        throw new FamilyCalendarFeedException('Rodinný kalendář vyžaduje alespoň jeden schválený profil.');
    }
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $hint = substr($token, -8);
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT * FROM family_calendar_feeds WHERE account_id=?';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$accountId]);
        $existing = $statement->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            $pdo->prepare(
                'UPDATE family_calendar_feeds SET token_hash=?,token_hint=?,active=1,rotated_at=CURRENT_TIMESTAMP,'
                . 'revoked_at=NULL,updated_at=CURRENT_TIMESTAMP WHERE id=?'
            )->execute([$hash, $hint, (int)$existing['id']]);
            $feedId = (int)$existing['id'];
            $action = 'rotate';
            $created = false;
        } else {
            $pdo->prepare(
                'INSERT INTO family_calendar_feeds(account_id,token_hash,token_hint,active,rotated_at) '
                . 'VALUES(?,?,?,1,CURRENT_TIMESTAMP)'
            )->execute([$accountId, $hash, $hint]);
            $feedId = (int)$pdo->lastInsertId();
            $action = 'create';
            $created = true;
        }
        familyCalendarFeedAudit(
            $pdo,
            $feedId,
            $accountId,
            $action,
            $hint,
            $created ? 'Vytvořen rodinný kalendář.' : 'Odkaz rodinného kalendáře byl otočen.'
        );
        $pdo->commit();
        return compact('token', 'hint', 'created');
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof FamilyCalendarFeedException) {
            throw $exception;
        }
        throw new FamilyCalendarFeedException('Odkaz kalendáře se nepodařilo bezpečně vytvořit.', 0, $exception);
    }
}

/** @return array{changed:bool} */
function familyCalendarFeedRevoke(PDO $pdo, int $accountId): array
{
    if ($accountId < 1 || !publicCalendarHasTables($pdo, ['family_calendar_feeds', 'family_calendar_feed_events'])) {
        return ['changed' => false];
    }
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT * FROM family_calendar_feeds WHERE account_id=?';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$accountId]);
        $feed = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$feed || (int)$feed['active'] !== 1) {
            $pdo->commit();
            return ['changed' => false];
        }
        $pdo->prepare(
            'UPDATE family_calendar_feeds SET active=0,revoked_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP WHERE id=?'
        )->execute([(int)$feed['id']]);
        familyCalendarFeedAudit(
            $pdo,
            (int)$feed['id'],
            $accountId,
            'revoke',
            (string)$feed['token_hint'],
            'Rodinný kalendář byl odvolán.'
        );
        $pdo->commit();
        return ['changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw new FamilyCalendarFeedException('Odkaz kalendáře se nepodařilo bezpečně odvolat.', 0, $exception);
    }
}

function familyCalendarFeedResolveAccount(PDO $pdo, string $token): ?int
{
    $token = trim($token);
    if (preg_match('/^[a-f0-9]{64}$/D', $token) !== 1 || !publicCalendarHasTables($pdo, ['family_calendar_feeds', 'verejni_uzivatele'])) {
        return null;
    }
    $statement = $pdo->prepare(
        'SELECT f.account_id FROM family_calendar_feeds f JOIN verejni_uzivatele a ON a.id=f.account_id '
        . 'WHERE f.token_hash=? AND f.active=1 AND a.aktivni=1 AND a.email_overeno=1 LIMIT 1'
    );
    $statement->execute([hash('sha256', $token)]);
    $accountId = (int)$statement->fetchColumn();
    return $accountId > 0 ? $accountId : null;
}

/** @return list<array{uid:string,start:string,end:string,all_day:bool,summary:string,location:string,description:string,category:string,time_label?:string}> */
function familyCalendarItems(PDO $pdo, int $accountId, string $from, string $to): array
{
    $fromDate = publicCalendarDate($from);
    $toDate = publicCalendarDate($to);
    if ($fromDate === null || $toDate === null || $toDate < $fromDate || $toDate->diff($fromDate)->days > 370) {
        throw new InvalidArgumentException('Neplatné období rodinného kalendáře.');
    }
    $personDetails = array_column(familyPortalAuthorizedPeople($pdo, $accountId), null, 'sportovec_id');
    $personIds = array_keys($personDetails);
    if ($personIds === []) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($personIds), '?'));
    $items = [];

    $membershipRead = new RosterMembershipReadProjection($pdo, $personIds, null, $to);
    $membersForTarget = $membershipRead->membersForTarget(...);

    $hasTrainingPlans = publicCalendarTableExists($pdo, 'planovane_treninky');
    $hasTrainingVenue = $hasTrainingPlans && publicCalendarColumnExists($pdo, 'planovane_treninky', 'sportoviste_id')
        && publicCalendarColumnExists($pdo, 'sportovist', 'nazev');
    $venueName = $hasTrainingVenue ? 's.nazev' : 'NULL';
    $venueJoin = $hasTrainingVenue ? 'LEFT JOIN sportovist s ON s.id=p.sportoviste_id ' : '';
    if ($hasTrainingPlans && publicCalendarHasTables($pdo, ['training_roster_links', 'club_roster_members'])) {
        $statement = $pdo->prepare(
            "SELECT p.id,p.datum,p.cas_od,p.cas_do,p.nazev,$venueName AS sportoviste,"
            . 'l.team_id,l.team_name_snapshot FROM training_roster_links l '
            . 'JOIN planovane_treninky p ON p.id=l.plan_id ' . $venueJoin
            . "WHERE p.stav='planovany' AND p.datum BETWEEN ? AND ? ORDER BY p.datum,p.cas_od,p.id,l.team_id"
        );
        $statement->execute([$from, $to]);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $members = $membersForTarget((int)$row['team_id'], (string)$row['datum']);
            foreach ($personDetails as $sportovecId => $person) {
                if (!isset($members[$sportovecId])) {
                    continue;
                }
                $key = (int)$row['id'] . ':' . $sportovecId;
                if (isset($items[$key])) {
                    continue;
                }
                $item = familyCalendarTrainingItem($row + [
                    'sportovec_id' => $sportovecId,
                    'jmeno' => $person['jmeno'],
                    'prijmeni' => $person['prijmeni'],
                ]);
                if ($item !== null) {
                    $items[$key] = $item;
                }
            }
        }
    }

    if ($hasTrainingPlans && publicCalendarTableExists($pdo, 'club_makeup_reservations')) {
        $statement = $pdo->prepare(
            "SELECT r.sportovec_id,p.id,p.datum,p.cas_od,p.cas_do,p.nazev,$venueName AS sportoviste "
            . 'FROM club_makeup_reservations r JOIN planovane_treninky p ON p.id=r.target_plan_id '
            . $venueJoin
            . "WHERE r.sportovec_id IN ($placeholders) AND r.status='booked' AND p.stav='planovany' AND p.datum BETWEEN ? AND ?"
        );
        $statement->execute([...$personIds, $from, $to]);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $key = (int)$row['id'] . ':' . (int)$row['sportovec_id'];
            // A booked guest can subsequently join the roster. Both reasons identify the same calendar event.
            $item = $items[$key] ?? familyCalendarTrainingItem($row + $personDetails[(int)$row['sportovec_id']]);
            if ($item !== null) {
                $item['summary'] = 'Náhrada · ' . $item['summary'];
                if ($item['all_day']) {
                    $item['time_label'] = 'čas zatím neurčen';
                }
                $items[$key] = $item;
            }
        }
    }

    if (publicCalendarHasTables($pdo, ['club_event_registrations', 'club_events', 'club_event_sessions', 'sportovci'])) {
        $statement = $pdo->prepare(
            'SELECT r.id AS registration_id,r.status AS registration_status,r.sportovec_id,e.name,s.id AS session_id,'
            . 's.starts_at,s.ends_at,s.location,sp.jmeno,sp.prijmeni FROM club_event_registrations r '
            . 'JOIN club_events e ON e.id=r.event_id JOIN club_event_sessions s ON s.event_id=e.id '
            . 'JOIN sportovci sp ON sp.id=r.sportovec_id WHERE r.sportovec_id IN (' . $placeholders . ') '
            . "AND r.status IN ('confirmed','waitlisted','payment_pending') AND s.status='scheduled' "
            . 'AND s.starts_at<? AND s.ends_at>=? ORDER BY s.starts_at,s.id,r.id'
        );
        $statement->execute([...$personIds, $toDate->modify('+1 day')->format('Y-m-d 00:00:00'), $from . ' 00:00:00']);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $status = familyCalendarRegistrationStatus((string)$row['registration_status']);
            $item = publicCalendarTimedItem(
                'family-event-' . (int)$row['registration_id'] . '-session-' . (int)$row['session_id'],
                (string)$row['starts_at'],
                (string)$row['ends_at'],
                (string)$row['name'] . ' – ' . trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']),
                (string)$row['location'],
                'Stav přihlášky: ' . $status,
                'Rodinná akce'
            );
            if ($item !== null) {
                $items[] = $item;
            }
        }
    }

    // Soupiskový předběžný plán patří do soukromého rodinného kalendáře ještě před přihlášením.
    if (publicCalendarHasTables($pdo, ['club_events','club_event_sessions','club_event_roster_targets','club_roster_members','sportovci'])
        && publicCalendarColumnExists($pdo, 'club_events', 'visibility')
        && publicCalendarColumnExists($pdo, 'club_events', 'planning_status')) {
        $statement = $pdo->prepare(
            'SELECT e.id AS event_id,e.name,e.planning_status,s.id AS session_id,s.starts_at,s.ends_at,s.location,'
            . 'rt.team_id FROM club_events e '
            . 'JOIN club_event_sessions s ON s.event_id=e.id JOIN club_event_roster_targets rt ON rt.event_id=e.id '
            . "WHERE e.visibility='rosters' "
            . "AND e.planning_status IN ('planned','confirmed') AND e.status<>'archived' AND s.status='scheduled' "
            . 'AND s.starts_at<? AND s.ends_at>=? ORDER BY s.starts_at,s.id,rt.team_id'
        );
        $statement->execute([$toDate->modify('+1 day')->format('Y-m-d 00:00:00'),$from.' 00:00:00']);
        $registrations = $pdo->prepare(
            'SELECT event_id,sportovec_id FROM club_event_registrations WHERE sportovec_id IN (' . $placeholders . ") AND status IN ('confirmed','waitlisted','payment_pending')"
        );
        $registrations->execute($personIds);
        $registered = [];
        foreach ($registrations->fetchAll(PDO::FETCH_ASSOC) as $registration) {
            $registered[(int)$registration['event_id'].':'.(int)$registration['sportovec_id']] = true;
        }
        $seenPlans = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $eventDate = substr((string)$row['starts_at'], 0, 10);
            $members = $membersForTarget((int)$row['team_id'], $eventDate);
            foreach ($personDetails as $sportovecId => $person) {
                if (!isset($members[$sportovecId]) || isset($registered[(int)$row['event_id'].':'.$sportovecId])) {
                    continue;
                }
                $key = (int)$row['session_id'].':'.$sportovecId;
                if (isset($seenPlans[$key])) {
                    continue;
                }
                $seenPlans[$key] = true;
                $state = (string)$row['planning_status'] === 'planned' ? 'Předběžný plán – termín se může změnit.' : 'Potvrzená akce, účast zatím není přihlášená.';
                $item = publicCalendarTimedItem(
                    'family-plan-'.(int)$row['event_id'].'-'.(int)$row['session_id'].'-'.$sportovecId,
                    (string)$row['starts_at'],
                    (string)$row['ends_at'],
                    (string)$row['name'].' – '.trim((string)$person['jmeno'].' '.(string)$person['prijmeni']),
                    (string)$row['location'],
                    $state,
                    'Rodinný plán'
                );
                if ($item !== null) {
                    $items[] = $item;
                }
            }
        }
    }

    if (publicCalendarHasTables($pdo, ['verejne_rezervace', 'individualni_lekce', 'sportovist', 'sportovci'])) {
        $statement = $pdo->prepare(
            'SELECT r.id AS reservation_id,r.stav,r.sportovec_id,il.datum,il.cas_od,il.cas_do,il.nazev,'
            . 's.nazev AS sportoviste,sp.jmeno,sp.prijmeni FROM verejne_rezervace r '
            . 'JOIN individualni_lekce il ON il.id=r.lekce_id JOIN sportovist s ON s.id=il.sportoviste_id '
            . 'JOIN sportovci sp ON sp.id=r.sportovec_id WHERE r.sportovec_id IN (' . $placeholders . ') '
            . "AND r.stav IN ('ceka','potvrzena') AND il.stav='aktivni' AND il.datum BETWEEN ? AND ? "
            . 'ORDER BY il.datum,il.cas_od,r.id'
        );
        $statement->execute([...$personIds, $from, $to]);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $item = publicCalendarTimedItem(
                'family-reservation-' . (int)$row['reservation_id'],
                (string)$row['datum'] . ' ' . (string)$row['cas_od'],
                (string)$row['datum'] . ' ' . (string)$row['cas_do'],
                (string)$row['nazev'] . ' – ' . trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']),
                (string)$row['sportoviste'],
                'Stav rezervace: ' . ((string)$row['stav'] === 'potvrzena' ? 'potvrzená' : 'čeká na potvrzení'),
                'Rodinná rezervace'
            );
            if ($item !== null) {
                $items[] = $item;
            }
        }
    }

    if (publicCalendarHasTables($pdo, ['club_member_charges', 'sportovci'])) {
        $statement = $pdo->prepare(
            'SELECT c.id,c.due_on,c.title_snapshot,c.amount_minor,c.currency,c.sportovec_id,sp.jmeno,sp.prijmeni '
            . 'FROM club_member_charges c JOIN sportovci sp ON sp.id=c.sportovec_id '
            . 'WHERE c.sportovec_id IN (' . $placeholders . ") AND c.status='pending' AND c.due_on BETWEEN ? AND ? "
            . 'ORDER BY c.due_on,c.id'
        );
        $statement->execute([...$personIds, $from, $to]);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $date = publicCalendarDate((string)$row['due_on']);
            if ($date === null) {
                continue;
            }
            $items[] = [
                'uid' => 'family-charge-' . (int)$row['id'], 'start' => $date->format('Y-m-d'),
                'end' => $date->modify('+1 day')->format('Y-m-d'), 'all_day' => true,
                'summary' => 'Splatnost: ' . (string)$row['title_snapshot'] . ' – ' . trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']),
                'location' => '', 'description' => number_format(((int)$row['amount_minor']) / 100, 2, ',', ' ') . ' ' . (string)$row['currency'],
                'category' => 'Členský předpis',
            ];
        }
    }

    usort($items, static fn (array $a, array $b): int => [$a['start'], $a['uid']] <=> [$b['start'], $b['uid']]);
    return $items;
}

/**
 * Read-only web agenda over the same authorization and source model as the
 * private family ICS feed.
 *
 * @return list<array{uid:string,start:string,end:string,all_day:bool,summary:string,location:string,description:string,category:string,date_label:string,time_label:string}>
 */
function familyCalendarAgenda(PDO $pdo, int $accountId, string $from, int $days = 30): array
{
    $fromDate = publicCalendarDate($from);
    if ($accountId < 1 || $fromDate === null || $days < 1 || $days > 90) {
        throw new InvalidArgumentException('Neplatné období rodinného přehledu.');
    }
    $to = $fromDate->modify('+' . ($days - 1) . ' days')->format('Y-m-d');
    $items = familyCalendarItems($pdo, $accountId, $from, $to);
    foreach ($items as &$item) {
        $start = (string)$item['start'];
        $date = publicCalendarDate(substr($start, 0, 10));
        if ($date === null) {
            throw new FamilyCalendarFeedException('Kalendář obsahuje neplatné datum.');
        }
        $item['date_label'] = $date->format('d. m. Y');
        $item['time_label'] ??= $item['all_day']
            ? 'celý den'
            : substr($start, 11, 5) . '–' . substr((string)$item['end'], 11, 5);
    }
    unset($item);
    return $items;
}

/** @param array<string,mixed> $row @return array{uid:string,start:string,end:string,all_day:bool,summary:string,location:string,description:string,category:string}|null */
function familyCalendarTrainingItem(array $row): ?array
{
    $date = publicCalendarDate((string)$row['datum']);
    if ($date === null) {
        return null;
    }
    $personName = trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']);
    $summary = (string)$row['nazev'] . ' – ' . $personName;
    $description = trim((string)($row['team_name_snapshot'] ?? $row['skupina'] ?? ''));
    $startTime = trim((string)($row['cas_od'] ?? ''));
    if ($startTime === '') {
        return ['uid' => 'family-training-' . (int)$row['id'] . '-person-' . (int)$row['sportovec_id'],
            'start' => $date->format('Y-m-d'), 'end' => $date->modify('+1 day')->format('Y-m-d'), 'all_day' => true,
            'summary' => $summary, 'location' => (string)($row['sportoviste'] ?? ''),
            'description' => $description, 'category' => 'Rodinný trénink'];
    }
    $start = $date->format('Y-m-d') . ' ' . $startTime;
    $startAt = publicCalendarLocalDateTime($start);
    if ($startAt === null) {
        return null;
    }
    $endTime = trim((string)($row['cas_do'] ?? ''));
    $end = $endTime === '' ? $startAt->modify('+1 hour')->format('Y-m-d H:i:s') : $date->format('Y-m-d') . ' ' . $endTime;
    return publicCalendarTimedItem(
        'family-training-' . (int)$row['id'] . '-person-' . (int)$row['sportovec_id'],
        $start,
        $end,
        $summary,
        (string)($row['sportoviste'] ?? ''),
        $description,
        'Rodinný trénink'
    );
}

function familyCalendarRegistrationStatus(string $status): string
{
    return ['confirmed' => 'potvrzeno', 'waitlisted' => 'čeká na místo', 'payment_pending' => 'čeká na úhradu'][$status] ?? $status;
}

function familyCalendarFeedUrl(string $token): string
{
    return appUrl('booking/rodinny_kalendar.php') . '?token=' . rawurlencode($token);
}

function familyCalendarFeedAudit(PDO $pdo, int $feedId, int $accountId, string $action, string $hint, string $note): void
{
    $pdo->prepare(
        'INSERT INTO family_calendar_feed_events(feed_id,actor_account_id,action,token_hint_snapshot,note) VALUES(?,?,?,?,?)'
    )->execute([$feedId, $accountId, $action, $hint, $note]);
}
