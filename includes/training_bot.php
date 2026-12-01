<?php

declare(strict_types=1);

require_once __DIR__ . '/training_roster_bridge.php';

function trainingBotSetting(string $name): string
{
    return defined($name) ? (string) constant($name) : (string) (getenv($name) ?: '');
}

/** Service credentials never represent a Telegram user's identity. */
function trainingBotAuthorized(string $action, string $authorization): bool
{
    if (trainingBotSetting('TRAINING_BOT_API_ENABLED') !== '1') {
        return false;
    }
    $write = trainingBotSetting('TRAINING_BOT_WRITE_TOKEN_SHA256');
    $read = trainingBotSetting('TRAINING_BOT_READ_TOKEN_SHA256');
    if (!preg_match('/^[a-f0-9]{64}$/D', $write) || !preg_match('/^[a-f0-9]{64}$/D', $read) || hash_equals($write, $read)) {
        return false;
    }
    $expected = in_array($action, ['submit', 'teams', 'plans', 'plan'], true) ? $write : ($action === 'read' ? $read : '');
    return $expected !== '' && preg_match('/^Bearer ([A-Za-z0-9_-]{32,256})$/D', $authorization, $match)
        && hash_equals($expected, hash('sha256', $match[1]));
}

function trainingBotDate(string $date): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('Datum musí být platné YYYY-MM-DD.');
    }
    return $date;
}

/** @return array<string, mixed> */
function trainingBotValidate(array $input): array
{
    if (array_diff(array_keys($input), ['schema_version', 'submission_id', 'training'])
        || ($input['schema_version'] ?? null) !== 'training-submission-v1'
        || !is_string($input['submission_id'] ?? null)
        || !preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-4[a-f0-9]{3}-[89ab][a-f0-9]{3}-[a-f0-9]{12}$/D', $input['submission_id'])
        || !is_array($input['training'] ?? null)) {
        throw new InvalidArgumentException('Neplatný formát zápisu.');
    }
    $t = $input['training'];
    if (array_diff(array_keys($t), ['date', 'duration_minutes', 'category', 'content', 'note', 'team_id', 'declared_trainer'])) {
        throw new InvalidArgumentException('Zápis obsahuje nepovolená pole.');
    }
    foreach (['date' => 10, 'category' => 20, 'content' => 4000, 'declared_trainer' => 200, 'note' => 2000] as $key => $limit) {
        $value = $t[$key] ?? ($key === 'note' ? '' : null);
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > $limit
            || ($key !== 'note' && trim($value) === '') || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $value)) {
            throw new InvalidArgumentException('Neplatné pole: ' . $key);
        }
        $t[$key] = trim($value);
    }
    trainingBotDate($t['date']);
    if (!is_int($t['duration_minutes'] ?? null) || $t['duration_minutes'] < 1 || $t['duration_minutes'] > 1440
        || !is_int($t['team_id'] ?? null) || $t['team_id'] < 1
        || !in_array($t['category'], ['silnice', 'mtb', 'draha', 'cyklokros', 'posilovna', 'atletika', 'cviceni', 'plavani'], true)) {
        throw new InvalidArgumentException('Neplatná délka, soupiska nebo kategorie.');
    }
    ksort($t);
    return ['schema_version' => 'training-submission-v1', 'submission_id' => $input['submission_id'], 'training' => $t];
}

/** @return list<array<string, mixed>> */
function trainingBotTeams(PDO $pdo, string $date): array
{
    trainingBotDate($date);
    $query = $pdo->prepare("SELECT t.id,t.code,t.name FROM club_teams t JOIN club_seasons s ON s.id=t.season_id
        WHERE t.status='active' AND s.starts_on<=? AND s.ends_on>=? ORDER BY t.id");
    $query->execute([$date, $date]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array<string, mixed> */
function trainingBotSubmit(PDO $pdo, array $input, int $actorId): array
{
    $data = trainingBotValidate($input);
    $hash = hash('sha256', json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    if ($actorId < 1 || $pdo->inTransaction()) {
        throw new RuntimeException('Service actor or transaction configuration is invalid.');
    }
    $pdo->beginTransaction();
    try {
        // Serialize intake, including duplicate requests, on the configured service actor.
        $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        $actor = $pdo->prepare('SELECT id FROM treneri WHERE id=?' . $lock);
        $actor->execute([$actorId]);
        if (!$actor->fetchColumn()) {
            throw new RuntimeException('Service actor is missing.');
        }
        $previous = $pdo->prepare('SELECT training_id,payload_hash FROM training_bot_submissions WHERE submission_id=?');
        $previous->execute([$data['submission_id']]);
        $row = $previous->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            if (!hash_equals($row['payload_hash'], $hash)) {
                throw new DomainException('Stejné ID již patří jinému zápisu.', 409);
            }
            $pdo->commit();
            return ['status' => 'recorded', 'training_id' => $row['training_id'] === null ? null : (int) $row['training_id'],
                'source' => 'telegram_bot', 'duplicate' => true, 'deleted' => $row['training_id'] === null];
        }
        $count = $pdo->prepare('SELECT COUNT(*) FROM training_bot_submissions WHERE created_at>=?');
        $count->execute([gmdate('Y-m-d H:i:s', time() - 86400)]);
        if ((int) $count->fetchColumn() >= 300) {
            throw new DomainException('Denní limit zápisů byl dosažen.', 429);
        }
        $t = $data['training'];
        $teams = trainingBotTeams($pdo, $t['date']);
        $team = null;
        foreach ($teams as $candidate) {
            if ((int) $candidate['id'] === $t['team_id']) {
                $team = $candidate;
                break;
            }
        }
        if ($team === null) {
            throw new InvalidArgumentException('Soupiska není aktivní pro uvedené datum.');
        }
        $note = "Přes bota\nTrenér (uvedené jméno): " . $t['declared_trainer'] . "\n" . $t['note'];
        $insert = $pdo->prepare('INSERT INTO treninky(datum,delka,kategorie,napln,poznamka,obrazky) VALUES(?,?,?,?,?,?)');
        $insert->execute([$t['date'], $t['duration_minutes'] / 60, $t['category'], $t['content'], trim($note), '[]']);
        $id = (int) $pdo->lastInsertId();
        trainingRosterBridgeReplaceTrainingTeams($pdo, $id, [$t['team_id']], $actorId);
        $pdo->prepare('INSERT INTO training_bot_submissions(submission_id,payload_hash,training_id,created_at) VALUES(?,?,?,?)')
            ->execute([$data['submission_id'], $hash, $id, gmdate('Y-m-d H:i:s')]);
        $pdo->commit();
        return ['status' => 'recorded', 'training_id' => $id, 'source' => 'telegram_bot', 'duplicate' => false, 'deleted' => false];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

/** Current data, not a cached submission snapshot. Read credential includes basic attendance, never health or contact data. */
function trainingBotRead(PDO $pdo, string $from, string $to, int $afterId = 0): array
{
    trainingBotDate($from);
    trainingBotDate($to);
    $days = (new DateTimeImmutable($from))->diff(new DateTimeImmutable($to));
    if ($from > $to || $days->days > 366 || $afterId < 0) {
        throw new InvalidArgumentException('Rozsah musí být vzestupný, nejvýše 366 dní.');
    }
    $query = $pdo->prepare("SELECT t.id,t.datum AS date,t.delka AS duration_hours,t.kategorie AS category,
        t.napln AS content,t.poznamka AS note,CASE WHEN b.submission_id IS NULL THEN 'evidence' ELSE 'telegram_bot' END AS source
        FROM treninky t LEFT JOIN training_bot_submissions b ON b.training_id=t.id
        WHERE t.datum BETWEEN ? AND ? AND t.id>? ORDER BY t.id LIMIT 101");
    $query->execute([$from, $to, $afterId]);
    $rows = $query->fetchAll(PDO::FETCH_ASSOC);
    $more = count($rows) > 100;
    $rows = array_slice($rows, 0, 100);
    $ids = array_column($rows, 'id');
    $teams = [];
    $participants = [];
    if ($ids !== []) {
        $links = $pdo->prepare('SELECT trenink_id,team_id,team_code_snapshot AS code,team_name_snapshot AS name
            FROM training_roster_links WHERE trenink_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ') ORDER BY team_id');
        $links->execute($ids);
        foreach ($links->fetchAll(PDO::FETCH_ASSOC) as $link) {
            $teams[(int) $link['trenink_id']][] = ['id' => (int) $link['team_id'], 'code' => $link['code'], 'name' => $link['name']];
        }
    }
    if ($ids !== []) {
        $attendance = $pdo->prepare('SELECT ts.trenink_id,sp.id,sp.jmeno,sp.prijmeni FROM trenink_sportovec ts
            JOIN sportovci sp ON sp.id=ts.sportovec_id WHERE ts.trenink_id IN ('
            . implode(',', array_fill(0, count($ids), '?')) . ') ORDER BY sp.prijmeni,sp.jmeno,sp.id');
        $attendance->execute($ids);
        foreach ($attendance->fetchAll(PDO::FETCH_ASSOC) as $person) {
            $participants[(int) $person['trenink_id']][] = ['id' => (int) $person['id'],
                'label' => trim($person['prijmeni'] . ' ' . $person['jmeno'])];
        }
    }
    foreach ($rows as &$row) {
        $row['participants'] = $participants[(int) $row['id']] ?? [];
        $row['teams'] = $teams[(int) $row['id']] ?? [];
    }
    unset($row);
    return ['trainings' => $rows, 'next_after_id' => $more ? (int) $rows[99]['id'] : null];
}

/** Batch provenance lookup; old installations without the migration remain readable. */
function trainingBotSources(PDO $pdo, array $trainings): array
{
    if ($trainings === [] || !kisRosterHierarchyHasTable($pdo, 'training_bot_submissions')) {
        return [];
    }
    $ids = array_map('intval', array_column($trainings, 'id'));
    $query = $pdo->prepare('SELECT training_id FROM training_bot_submissions WHERE training_id IN ('
        . implode(',', array_fill(0, count($ids), '?')) . ')');
    $query->execute($ids);
    return array_fill_keys(array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN)), true);
}
