<?php

declare(strict_types=1);

/** Only the three explicitly approved, permanent racing rosters. No parent changes. */
function monthReleaseClassify(PDO $pdo, string $run): int
{
    $targets = ['CLEN-ZAVODNI-MTB' => 'MTB', 'CLEN-ZAVODNI-SILNICE' => 'Silnice', 'CLEN-ZAVODNI-DRAHA' => 'Dráha'];
    $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $pdo->beginTransaction();
    try {
        $actor = (int)$pdo->query("SELECT t.id FROM member_evidence_cutover_runs c JOIN treneri t ON t.id=c.actor_trainer_id
            WHERE t.aktivni=0 AND t.jmeno='Převod evidence členů' ORDER BY c.created_at DESC LIMIT 1" . $lock)->fetchColumn();
        $find = $pdo->prepare('SELECT * FROM club_teams WHERE standing_code=? OR code=?' . $lock);
        $update = $pdo->prepare("UPDATE club_teams SET activity_kind='competitive' WHERE id=? AND activity_kind='unclassified'");
        $changed = 0;
        foreach ($targets as $code => $name) {
            $find->execute([$code, $code]);
            $rows = $find->fetchAll(PDO::FETCH_ASSOC);
            if (!$actor || count($rows) !== 1 || $rows[0]['standing_code'] !== $code || $rows[0]['code'] !== $code
                || $rows[0]['team_kind'] !== 'roster' || $rows[0]['status'] !== 'active' || $rows[0]['name'] !== $name
                || !in_array($rows[0]['activity_kind'], ['unclassified', 'competitive'], true)) {
                throw new RuntimeException('Unexpected roster or missing technical audit identity.');
            }
            if ($rows[0]['activity_kind'] === 'competitive') {
                continue;
            }
            $id = (int)$rows[0]['id'];
            $update->execute([$id]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('Concurrent roster change.');
            }
            kisRosterStructureEvent(
                $pdo,
                'team',
                $id,
                $actor,
                'set_activity_kind',
                'KIS-ROSTER-CALENDAR-02, schváleno vlastníkem 21. 12. 2026, produkční běh GitHub Actions ' . $run,
                ['activity_kind' => 'unclassified'],
                ['activity_kind' => 'competitive']
            );
            ++$changed;
        }
        $pdo->commit();
        return $changed;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Exercise the deployed helpers without writing fixtures, creating a session or submitting answers.
 * @return array<string,bool|int|null>
 */
function monthReleaseRsvpProbe(PDO $pdo, DateTimeImmutable $now, int $familyId, int $childId): array
{
    $plan = ['id' => 17, 'plan_id' => 17, 'datum' => '2026-12-22', 'cas_od' => '16:00:00', 'nazev' => 'Test', 'jmeno' => '', 'prijmeni' => ''];
    $row = $plan + ['sportovec_id' => 7];
    $agenda = [familyCalendarTrainingItem($row), familyCalendarTrainingItem($plan + ['sportovec_id' => 8])];
    if (!$agenda[0] || !$agenda[1]) {
        throw new RuntimeException('Calendar fixture missing.');
    }
    $start = new DateTimeImmutable('2026-12-22 15:00:00 UTC');
    $expected = ['family-training-17-person-7' => '?mesic=2026-12&dite=7#training-rsvp-17-7'];
    foreach ([-1, 0, 1] as $seconds) {
        $open = trainingRsvpBeforeStart($row, $start->modify("$seconds seconds"));
        $links = trainingRsvpAgendaLinks($pdo, 0, $agenda, $open ? [$row] : [], $row['datum']);
        if ($links !== ($seconds < 0 ? $expected : [])) {
            throw new RuntimeException('Training response boundary mismatch.');
        }
    }

    // Reuse at most one already authorized sample per role. No profile details leave the host.
    $from = $now->format('Y-m-d');
    $to = $now->modify('+29 days')->format('Y-m-d');
    $report = ['boundary_cases' => 3, 'family_links' => null, 'athlete_forms' => null];
    if ($familyId > 0) {
        $items = familyCalendarAgenda($pdo, $familyId, $from, 30);
        $rows = trainingRsvpUpcomingForAccount($pdo, $familyId, $from, $to);
        $links = trainingRsvpAgendaLinks($pdo, $familyId, $items, $rows, $from);
        $targets = [];
        foreach ($rows as $training) {
            if (!trainingRsvpBeforeStart($training, $now)) {
                throw new RuntimeException('Closed family training offered.');
            }
            $id = (int)$training['plan_id'];
            $person = (int)$training['sportovec_id'];
            $month = substr($training['datum'], 0, 7);
            $targets["family-training-$id-person-$person"] = "?mesic=$month&dite=$person#training-rsvp-$id-$person";
        }
        foreach ($items as $item) {
            $uid = $item['uid'];
            if (($links[$uid] ?? null) !== ($targets[$uid] ?? null)) {
                throw new RuntimeException('Unexpected family training link.');
            }
        }
        $report['family_links'] = count($links);
    }
    if ($childId > 0) {
        $rows = trainingRsvpUpcomingForChild($pdo, $childId, $from, $to);
        foreach ($rows as $training) {
            if (!trainingRsvpBeforeStart($training, $now)) {
                throw new RuntimeException('Closed athlete training offered.');
            }
        }
        $report['athlete_forms'] = count($rows);
    }
    return $report;
}

/** No sessions, account writes, names, IDs, event details or HTML in the report. */
function monthReleaseProbe(PDO $pdo, DateTimeImmutable $now, ?PDO $rsvpReader = null): array
{
    $familyId = $childId = 0;
    $day = $now->format('Y-m-d');
    $month = trainingMonthDate('', $now);
    $active = $pdo->query("SELECT id,activity_kind FROM club_teams WHERE status='active' AND team_kind='roster'")->fetchAll(PDO::FETCH_KEY_PAIR);
    $race = array_keys($active, 'competitive', true);
    $circles = array_keys($active, 'circle', true);
    if (count($race) < 2 || count($circles) < 2) {
        throw new RuntimeException('Insufficient coverage.');
    }
    $result = ['competitive' => count($race), 'circle' => count($circles)];
    $coverage = $pdo->prepare("SELECT COUNT(DISTINCT p.id) FROM planovane_treninky p
        JOIN training_roster_links l ON l.plan_id=p.id
        WHERE p.datum BETWEEN ? AND ? AND p.stav IN ('planovany','evidovany','zruseny')");
    foreach ([$month, $month->modify('+1 month')] as $period) {
        $coverage->execute([$period->format('Y-m-d'), $period->format('Y-m-t')]);
        $result['linked'][$period->format('Y-m')] = (int)$coverage->fetchColumn();
    }
    // Choose a current member of just one roster for an independent, exact visibility comparison.
    $sample = $pdo->prepare("SELECT m.sportovec_id, MIN(m.team_id) AS team, MAX(a.id) AS child, MAX(r.account_id) AS family
        FROM club_roster_members m JOIN club_teams t ON t.id=m.team_id
        LEFT JOIN child_access_accounts a ON a.sportovec_id=m.sportovec_id AND a.active=1
        LEFT JOIN account_person_roles r ON r.sportovec_id=m.sportovec_id AND r.status='approved'
        WHERE m.status<>'cancelled' AND (m.status<>'removed' OR m.valid_to IS NOT NULL)
          AND m.valid_from<=? AND (m.valid_to IS NULL OR m.valid_to>=?)
        GROUP BY m.sportovec_id HAVING COUNT(DISTINCT m.team_id)=1 AND MIN(t.activity_kind)=?
          AND MIN(t.team_kind)='roster' AND MIN(t.status)='active'
          AND MAX(CASE WHEN m.valid_from<=? AND (m.valid_to IS NULL OR m.valid_to>=?) THEN 1 ELSE 0 END)=1
        ORDER BY MAX(a.id) IS NULL, MAX(r.account_id) IS NULL, m.sportovec_id LIMIT 40");
    foreach (['competitive', 'circle'] as $kind) {
        $sample->execute([$month->format('Y-m-t'), $month->format('Y-m-d'), $kind, $day, $day]);
        $best = null;
        $seen = [];
        foreach ($sample->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $person = (int)$row['sportovec_id'];
            $team = (int)$row['team'];
            $child = childAccessIdentity($pdo, (int)$row['child']);
            $family = familyPortalAuthorizedPeople($pdo, (int)$row['family'], $person);
            if ($family && !$familyId) {
                $familyId = (int)$row['family'];
            }
            if ($child && !$childId) {
                $childId = (int)$row['child'];
            }
            $profiles = $child ? [$child] : $family;
            if ($profiles && trainingMonthPerson($profiles, (string)$person) !== $person) {
                throw new RuntimeException('Invalid profile.');
            }
            if (isset($seen[$team]) || (!$profiles && $best !== null)) {
                continue;
            }
            if ($profiles) {
                $seen[$team] = true;
            }
            $mine = trainingMonthRead($pdo, $person, $month, $now, 'moje');
            $racer = $kind === 'competitive';
            $expected = $racer ? ['moje', 'tym', ...$race] : ['moje', $team];
            $keys = array_keys($mine['options']);
            sort($expected);
            sort($keys);
            if ($expected !== $keys) {
                throw new RuntimeException('Scope mismatch.');
            }
            $forbidden = array_values(array_diff($circles, [$team]));
            foreach ($racer ? [$forbidden[0]] : [$forbidden[0], $race[0], 'tym'] as $scope) {
                try {
                    trainingMonthRead($pdo, $person, $month, $now, (string)$scope);
                    throw new RuntimeException('Unexpected access.');
                } catch (DomainException) {
                    // Same rejection as on a direct link or a print request.
                }
            }
            $plan = $racer ? trainingMonthRead($pdo, $person, $month, $now, 'tym') : $mine;
            $direct = trainingMonthRead($pdo, $person, $month, $now, (string)$team);
            if ($direct['days'] != $mine['days']) {
                throw new RuntimeException('Own plan mismatch.');
            }
            if ($racer) {
                foreach (array_diff($race, [$team]) as $other) {
                    trainingMonthRead($pdo, $person, $month, $now, (string)$other);
                }
            }
            $next = $month->modify('+1 month');
            $nextPlan = trainingMonthRead($pdo, $person, $next, $now, 'moje');
            $nextCount = $nextPlan['count'];
            if ($racer && isset($nextPlan['options']['tym'])) {
                $nextCount = trainingMonthRead($pdo, $person, $next, $now, 'tym')['count'];
            }
            $replies = 0;
            $shared = 0;
            foreach ($plan['days'] as $date => $entry) {
                foreach ($entry['events'] as $id => $event) {
                    if ($event['own'] !== isset($mine['days'][$date]['events'][$id])) {
                        throw new RuntimeException('Unexpected attendance right.');
                    }
                    $replies += (int)($event['own'] && $event['upcoming']);
                    $shared += (int)!$event['own'];
                }
            }
            ob_start();
            try {
                trainingMonthMatrix($plan, $now, '#training-rsvp-', '');
                trainingMonthAgenda($plan, $now, '#training-rsvp-', '');
                trainingMonthPaper($plan['days']);
                $html = (string)ob_get_contents();
            } finally {
                ob_end_clean();
            }
            if (substr_count($html, 'href="#training-rsvp-') !== 2 * $replies
                || substr_count($html, 'class="tm-event ') !== 2 * $plan['count']
                || substr_count($html, 'class="tm-day ') !== count($plan['days']) || !str_contains($html, 'tm-paper')) {
                throw new RuntimeException('Rendering mismatch.');
            }
            if ($best === null || !$best['profile'] || $plan['count'] > $best['events']) {
                $best = ['profile' => (bool)$profiles, 'child' => (bool)$child, 'family' => (bool)$family,
                    'events' => $plan['count'], 'next_month' => $nextCount, 'shared' => $shared, 'own' => $mine['count'], 'denied' => $racer ? 1 : 3];
            }
            if ($profiles && $mine['count'] && (!$racer || $shared)) {
                break;
            }
        }
        if ($best === null) {
            throw new RuntimeException('No suitable sample.');
        }
        $result[$kind . '_check'] = $best;
    }
    if ($rsvpReader !== null) {
        $result['rsvp'] = monthReleaseRsvpProbe($rsvpReader, $now, $familyId, $childId);
    }
    return $result;
}

if (PHP_SAPI !== 'cli' || getenv('MONTH_RUN') === false) {
    return;
}

$phase = 'target';
ob_start();
try {
    $root = realpath((string)getenv('APP_ROOT'));
    $mode = getenv('MONTH_MODE');
    $run = (string)getenv('MONTH_RUN');
    if ($root === false || !ctype_digit($run) || !in_array($mode, ['probe', 'classify'], true)) {
        throw new RuntimeException();
    }
    $release = json_decode((string)file_get_contents($root . '/var/deployment.json'), true, 512, JSON_THROW_ON_ERROR);
    if (!is_string($release['sha'] ?? null) || !hash_equals($release['sha'], (string)getenv('MONTH_SHA'))) {
        throw new RuntimeException();
    }
    $_SERVER['HTTP_HOST'] = $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    require $root . '/config.php';
    if (!defined('JE_LOKALNE') || JE_LOKALNE !== false) {
        throw new RuntimeException();
    }
    $phase = 'runtime';
    require_once $root . '/includes/training_month_view.php';
    require_once $root . '/includes/child_access.php';
    require_once $root . '/includes/family_portal.php';
    $connect = static fn (): PDO => new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo = $connect();
    $phase = 'classification';
    $changed = $mode === 'classify' ? monthReleaseClassify($pdo, $run) : 0;
    $phase = 'read_only';
    $pdo->exec('START TRANSACTION READ ONLY');
    $rsvpReader = null;
    if ($mode === 'probe') {
        require_once $root . '/includes/training_rsvp.php';
        require_once $root . '/includes/family_calendar_feed.php';
        // In an explicit transaction the roster helper requests FOR UPDATE.
        // Match normal page reads while keeping every statement read-only on the server.
        $rsvpReader = $connect();
        $rsvpReader->exec('SET SESSION TRANSACTION READ ONLY');
    }
    $report = monthReleaseProbe($pdo, new DateTimeImmutable('now', new DateTimeZone('Europe/Prague')), $rsvpReader);
    $pdo->rollBack();
    if ($mode === 'probe') {
        foreach (['booking/sportovni_prehled.php', 'booking/muj_sport.php', 'includes/training_rsvp.php'] as $file) {
            $report['runtime_sha256'][$file] = hash_file('sha256', $root . '/' . $file);
        }
    }
    ob_end_clean();
    echo json_encode(['ok' => true, 'sha' => $release['sha'], 'changed' => $changed] + $report, JSON_THROW_ON_ERROR) . PHP_EOL;
} catch (Throwable $e) {
    ob_end_clean();
    echo json_encode(['ok' => false, 'phase' => $phase, 'error' => get_class($e), 'line' => $e->getLine(),
        'file' => basename($e->getFile()), 'changed' => $changed ?? null], JSON_THROW_ON_ERROR) . PHP_EOL;
    exit(1);
}
