<?php

declare(strict_types=1);

require_once __DIR__ . '/kis_widget_devices.php';
require_once __DIR__ . '/kis_member_announcements.php';
require_once __DIR__ . '/announcement_board.php';
require_once __DIR__ . '/training_rsvp.php';
require_once __DIR__ . '/club_calendar.php';

final class KisWidgetConflictException extends TrainingRsvpException
{
}

/** @param array<string,mixed> $plan */
function kisWidgetRsvpRevision(array $plan, int $person, int $lastChange): string
{
    return hash('sha256', implode('|', [$person, (int)$plan['id'], (string)$plan['datum'], (string)$plan['cas_od'], $lastChange]));
}

function kisWidgetRsvpLastChange(PDO $pdo, int $rsvpId): int
{
    if ($rsvpId <= 0) {
        return 0;
    }
    $lock = $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $query = $pdo->prepare('SELECT id FROM training_rsvp_events WHERE rsvp_id=? ORDER BY id DESC LIMIT 1' . $lock);
    $query->execute([$rsvpId]);
    return (int)$query->fetchColumn();
}

/** @param array<string,mixed> $device
 *  @return list<array<string,mixed>>
 */
function kisWidgetCalendar(PDO $pdo, array $device, DateTimeImmutable $now, int $limit): array
{
    $from = $now->format('Y-m-d');
    $to = $now->modify('+90 days')->format('Y-m-d');
    $person = (int)$device['person_id'];
    $public = $device['identity_type'] === 'public';
    $trainingPage = $public ? 'sportovni_prehled.php' : 'muj_sport.php';
    $items = [];
    // The domain reader orders trainings by date and time. Only the first N can reach the merged list.
    $trainings = array_slice(trainingRsvpUpcomingForPeople($pdo, [$person], $from, $to, true), 0, $limit);
    $places = [];
    if ($trainings !== []) {
        $marks = implode(',', array_fill(0, count($trainings), '?'));
        $query = $pdo->prepare('SELECT p.id,s.nazev FROM planovane_treninky p LEFT JOIN sportovist s ON s.id=p.sportoviste_id '
            . "WHERE p.id IN ($marks)");
        $query->execute(array_column($trainings, 'plan_id'));
        $places = $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    foreach ($trainings as $row) {
        $id = (int)$row['plan_id'];
        $date = substr((string)$row['datum'], 0, 10);
        $time = (string)($row['cas_od'] ?? '');
        $iso = $time === '' ? $date : (new DateTimeImmutable($date . ' ' . $time, $now->getTimezone()))->format(DATE_ATOM);
        $anchor = '#training-rsvp-' . $id . ($public ? '-' . $person : '');
        $items[] = [
            'id' => $id,
            'type' => 'training',
            'starts_at' => $iso,
            'title' => trim((string)$row['nazev']) ?: 'Trénink',
            'place' => (string)($places[$id] ?? ''),
            'status' => (string)($row['response'] ?? ''),
            'actions' => (int)$device['allow_rsvp'] === 1 && kisWidgetRsvpEnabled() ? ['going', 'not_going', 'maybe'] : [],
            // Match the revision under the same plan lock as the write. Audit id detects changes within one second.
            'revision' => kisWidgetRsvpRevision(['id' => $id, 'datum' => $date, 'cas_od' => $time], $person, (int)$row['widget_last_change']),
            'url' => appUrl('booking/' . $trainingPage . '?mesic=' . substr($date, 0, 7) . '&rsvp_plan=' . $id
                . ($public ? '&rsvp_person=' . $person : '') . $anchor),
        ];
    }
    if (trainingRsvpHasTables($pdo, ['club_events', 'club_event_sessions', 'club_event_registrations'])) {
        $query = $pdo->prepare("SELECT e.id,e.name,e.visibility,s.starts_at,s.location,
              (SELECT r.status FROM club_event_registrations r WHERE r.event_id=e.id AND r.sportovec_id=?
                AND r.status IN ('confirmed','waitlisted','payment_pending') ORDER BY r.id DESC LIMIT 1) AS response
            FROM club_events e JOIN club_event_sessions s ON s.event_id=e.id
            WHERE e.activity_kind='race' AND e.status<>'archived' AND e.planning_status IN ('planned','confirmed')
              AND s.status='scheduled' AND s.starts_at>=? AND s.starts_at<=? ORDER BY s.starts_at,e.id,s.id");
        $query->execute([$person, $now->format('Y-m-d H:i:s'), $to . ' 23:59:59']);
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $race) {
            $id = (int)$race['id'];
            if (!clubCalendarAccountCanSee($pdo, $id, $public ? (int)$device['identity_id'] : null, (string)$race['visibility'], $person)) {
                continue;
            }
            $date = new DateTimeImmutable((string)$race['starts_at'], $now->getTimezone());
            $items[] = [
                'id' => $id, 'type' => 'race', 'starts_at' => $date->format(DATE_ATOM),
                'title' => (string)$race['name'], 'place' => (string)$race['location'], 'status' => (string)$race['response'],
                'actions' => [], 'revision' => null,
                'url' => appUrl('booking/klubovy_kalendar.php?zobrazeni=register#akce-' . $id),
            ];
        }
    }
    usort($items, static fn (array $a, array $b): int => [$a['starts_at'], $a['type'], $a['id']] <=> [$b['starts_at'], $b['type'], $b['id']]);
    return array_slice($items, 0, $limit);
}

/** @param array<string,mixed> $device
 *  @return array<string,mixed>
 */
function kisWidgetDashboard(PDO $pdo, array $device, string $mode, int $events, int $messages): array
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Prague'));
    $news = [];
    if ($mode !== 'calendar') {
        foreach (announcementBoardInbox($pdo, (string)$device['identity_type'], (int)$device['identity_id'], $messages, false, null, (int)$device['person_id']) as $row) {
            $news[] = ['id' => (int)$row['id'], 'title' => (string)$row['nazev'], 'date' => announcementBoardLocalDate($row['published_at']),
                 'preview' => mb_strimwidth(announcementBoardPlain($row['obsah_html']), 0, 140, '…', 'UTF-8'),
                 'unread' => $row['first_read_at'] === null, 'author' => (string)$row['author_name'], 'url'
                => appUrl('booking/oznameni.php?id='.(int)$row['id'])];
        }
        foreach (count($news) < $messages ? kisMemberAnnouncements($pdo, (int)$device['person_id'], $messages - count($news)) : [] as $row) {
            $news[] = [
                'id' => (int)$row['id'], 'title' => (string)$row['nazev'], 'date' => (string)$row['datum'],
                'preview' => mb_strimwidth(kisMemberAnnouncementText((string)$row['obsah_html']), 0, 140, '…', 'UTF-8'),
                'url' => appUrl('booking/widgety.php?zprava=' . (int)$row['id'] . '&profil=' . (int)$device['person_id']),
            ];
        }
    }
    return [
        'generated_at' => $now->format(DATE_ATOM), 'profile' => (string)$device['profile'],
        'calendar_url' => appUrl('booking/' . ($device['identity_type'] === 'public' ? 'sportovni_prehled.php' : 'muj_sport.php')),
        'messages_url' => appUrl(announcementBoardEnabled($pdo) ? 'booking/oznameni.php' : 'booking/widgety.php?profil=' . (int)$device['person_id'] . '#zpravy'),
        'events' => $mode === 'messages' ? [] : kisWidgetCalendar($pdo, $device, $now, $events),
        'messages' => $news,
    ];
}

/** @param array<string,mixed> $device
 *  @return array<string,mixed>
 */
function kisWidgetRespond(PDO $pdo, string $credential, array $device, int $plan, string $response, string $revision): array
{
    if (preg_match('/^[a-f0-9]{64}$/D', $revision) !== 1) {
        throw new InvalidArgumentException('Chybí aktuální verze termínu.');
    }
    if (!kisWidgetRsvpEnabled() || (int)$device['allow_rsvp'] !== 1) {
        throw new TrainingRsvpException('Přímá změna účasti pro toto zařízení není povolena.');
    }
    return trainingRsvpSave(
        $pdo,
        $plan,
        (int)$device['person_id'],
        $response,
        $device['identity_type'] === 'public' ? 'account' : 'athlete',
        (int)$device['identity_id'],
        null,
        static function (array $lockedPlan, ?array $before) use ($pdo, $credential, $revision, $response, $device): void {
            kisWidgetDevice($pdo, $credential, time(), false, true);
            $lastChange = kisWidgetRsvpLastChange($pdo, (int)($before['id'] ?? 0));
            if (!hash_equals(kisWidgetRsvpRevision($lockedPlan, (int)$device['person_id'], $lastChange), $revision)
                && ($before['response'] ?? null) !== $response) {
                throw new KisWidgetConflictException('Účast nebo termín se mezitím změnily. Obnovte widget.');
            }
        }
    );
}
