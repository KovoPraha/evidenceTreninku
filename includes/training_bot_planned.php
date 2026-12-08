<?php

declare(strict_types=1);

require_once __DIR__ . '/training_bot.php';
require_once __DIR__ . '/training_plan_coaches.php';
require_once __DIR__ . '/club_makeup.php';

/** Server-owned mapping; never accept an arbitrary trainer id from Telegram. */
function trainingBotTrainer(PDO $pdo, string $telegramUser): int
{
    if (!preg_match('/^[1-9][0-9]{0,15}$/D', $telegramUser)) {
        throw new DomainException('Telegram účet není přiřazen trenérovi.', 403);
    }
    $bindings = json_decode(trainingBotSetting('TRAINING_BOT_TRAINER_BINDINGS_JSON'), true);
    $id = is_array($bindings) ? ($bindings[$telegramUser] ?? null) : null;
    if (!is_int($id) || $id < 1) {
        throw new DomainException('Telegram účet není přiřazen trenérovi.', 403);
    }
    $lock = $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare('SELECT id FROM treneri WHERE id=? AND aktivni=1' . $lock);
    $q->execute([$id]);
    if (!$q->fetchColumn()) {
        throw new DomainException('Pracovní oprávnění trenéra již neplatí.', 403);
    }
    $q = $pdo->prepare("SELECT trainer_id FROM staff_user_positions WHERE trainer_id=? AND position_code IN ('coach','sports_lead')" . $lock);
    $q->execute([$id]);
    if (!$q->fetchColumn()) {
        throw new DomainException('Pracovní oprávnění trenéra již neplatí.', 403);
    }
    return $id;
}

/** @return array<string,mixed> */
function trainingBotPlannedValidate(array $input): array
{
    if (array_diff(array_keys($input), ['schema_version', 'submission_id', 'telegram_user_id', 'plan_id', 'plan_revision', 'training'])
        || ($input['schema_version'] ?? null) !== 'planned-training-v2'
        || !is_string($input['submission_id'] ?? null)
        || !preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-4[a-f0-9]{3}-[89ab][a-f0-9]{3}-[a-f0-9]{12}$/D', $input['submission_id'])
        || !is_string($input['telegram_user_id'] ?? null)
        || !preg_match('/^[1-9][0-9]{0,15}$/D', $input['telegram_user_id'])
        || !is_string($input['plan_revision'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $input['plan_revision'])
        || !is_int($input['plan_id'] ?? null) || $input['plan_id'] < 1
        || !is_array($input['training'] ?? null)) {
        throw new InvalidArgumentException('Neplatný formát zápisu plánu.');
    }
    $t = $input['training'];
    if (array_diff(array_keys($t), ['duration_minutes', 'participant_ids', 'content'])
        || !is_int($t['duration_minutes'] ?? null) || $t['duration_minutes'] < 1 || $t['duration_minutes'] > 1440
        || !is_array($t['participant_ids'] ?? null) || !array_is_list($t['participant_ids'])
        || count($t['participant_ids']) > 200
        || !is_string($t['content'] ?? null) || !mb_check_encoding($t['content'], 'UTF-8')
        || trim($t['content']) === '' || mb_strlen($t['content']) > 4000
        || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $t['content'])) {
        throw new InvalidArgumentException('Neplatná délka, účast nebo náplň.');
    }
    foreach ($t['participant_ids'] as $id) {
        if (!is_int($id) || $id < 1) {
            throw new InvalidArgumentException('Neplatný účastník.');
        }
    }
    $ids = array_values(array_unique($t['participant_ids']));
    sort($ids, SORT_NUMERIC);
    return ['schema_version' => 'planned-training-v2', 'submission_id' => $input['submission_id'],
        'telegram_user_id' => $input['telegram_user_id'], 'plan_id' => $input['plan_id'], 'plan_revision' => $input['plan_revision'],
        'training' => ['duration_minutes' => $t['duration_minutes'], 'participant_ids' => $ids, 'content' => trim($t['content'])]];
}

/** MVP exposes owned plans only. Substitution remains available in the web form. */
function trainingBotPlans(PDO $pdo, string $telegramUser, string $from, string $to): array
{
    $actor = trainingBotTrainer($pdo, $telegramUser);
    trainingBotDate($from);
    trainingBotDate($to);
    if ($from > $to || (new DateTimeImmutable($from))->diff(new DateTimeImmutable($to))->days > 31) {
        throw new InvalidArgumentException('Neplatný rozsah plánů.');
    }
    $match = trainingPlanCoachMatch($pdo, 'p', $actor);
    $q = $pdo->prepare("SELECT id,datum AS date,cas_od AS time,kategorie AS category,nazev AS label FROM planovane_treninky p
        WHERE $match AND stav='planovany' AND trenink_id IS NULL AND datum BETWEEN ? AND ? ORDER BY datum DESC,cas_od,id LIMIT 51");
    $q->execute([$from, $to]);
    $rows = $q->fetchAll(PDO::FETCH_ASSOC);
    if (count($rows) > 50) {
        throw new InvalidArgumentException('Zúžte výběr na konkrétní den.');
    }
    foreach ($rows as &$row) {
        $row['id'] = (int) $row['id'];
    }
    unset($row);
    return $rows;
}

/** @return array<string,mixed> */
function trainingBotOwnedPlan(PDO $pdo, int $actor, int $planId): array
{
    $lock = $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare('SELECT * FROM planovane_treninky WHERE id=?' . $lock);
    $q->execute([$planId]);
    $plan = $q->fetch(PDO::FETCH_ASSOC);
    if (!$plan || !in_array($actor, trainingPlanCoachIds($pdo, $planId, (int)$plan['trener_id'], $lock !== ''), true)) {
        throw new DomainException('Plán není pro tento účet dostupný.', 403);
    }
    if ($plan['stav'] !== 'planovany' || $plan['trenink_id'] !== null) {
        throw new DomainException('Plán už není dostupný pro zápis.', 409);
    }
    return $plan;
}

/** @return list<array{id:int,label:string}> */
function trainingBotPlanRoster(PDO $pdo, int $planId): array
{
    $people = [];
    foreach (trainingRosterBridgeExpectedForPlan($pdo, $planId) as $person) {
        $people[$person['id']] = $person;
    }
    if (clubMakeupReady($pdo)) {
        foreach (clubMakeupReservationsForPlan($pdo, $planId) as $person) {
            $id = (int) $person['sportovec_id'];
            $people[$id] = ['id' => $id, 'label' => trim($person['prijmeni'] . ' ' . $person['jmeno'])];
        }
    }
    if (count($people) > 200) {
        throw new InvalidArgumentException('Pro tuto soupisku použijte webový formulář.');
    }
    return array_values($people);
}

function trainingBotPlanRevision(array $plan, array $roster): string
{
    return hash('sha256', json_encode(
        [$plan['datum'], $plan['cas_od'], $plan['kategorie'], $plan['nazev'] ?? null, $roster],
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    ));
}

function trainingBotPlan(PDO $pdo, string $telegramUser, int $planId): array
{
    $actor = trainingBotTrainer($pdo, $telegramUser);
    $p = trainingBotOwnedPlan($pdo, $actor, $planId);
    $roster = trainingBotPlanRoster($pdo, $planId);
    return ['revision' => trainingBotPlanRevision($p, $roster), 'id' => (int) $p['id'], 'date' => $p['datum'], 'time' => $p['cas_od'],
        'category' => $p['kategorie'], 'label' => $p['nazev'] ?? null, 'participants' => $roster];
}

/** Atomic equivalent of recording an owned plan in the Evidence form. */
function trainingBotPlannedSubmit(PDO $pdo, array $input): array
{
    $data = trainingBotPlannedValidate($input);
    $hash = hash('sha256', json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    if ($pdo->inTransaction()) {
        throw new RuntimeException('Unexpected transaction.');
    }
    $pdo->beginTransaction();
    try {
        $actor = trainingBotTrainer($pdo, $data['telegram_user_id']);
        $q = $pdo->prepare('SELECT training_id,payload_hash FROM training_bot_submissions WHERE submission_id=?');
        $q->execute([$data['submission_id']]);
        $prior = $q->fetch(PDO::FETCH_ASSOC);
        if ($prior) {
            if (!hash_equals($prior['payload_hash'], $hash)) {
                throw new DomainException('ID zápisu již bylo použito.', 409);
            }
            $pdo->commit();
            return ['status' => 'recorded', 'training_id' => $prior['training_id'] === null ? null : (int) $prior['training_id'],
                'source' => 'telegram_bot', 'duplicate' => true, 'deleted' => $prior['training_id'] === null];
        }
        $plan = trainingBotOwnedPlan($pdo, $actor, $data['plan_id']);
        $roster = trainingBotPlanRoster($pdo, $data['plan_id']);
        if (!hash_equals(trainingBotPlanRevision($plan, $roster), $data['plan_revision'])) {
            throw new DomainException('Plán nebo soupiska se změnily. Vyberte plán znovu.', 409);
        }
        if (array_diff($data['training']['participant_ids'], array_column($roster, 'id'))) {
            throw new InvalidArgumentException('Účastník není na soupisce vybraného plánu; použijte webový formulář.');
        }
        $q = $pdo->prepare('SELECT COUNT(*) FROM training_bot_submissions WHERE created_at>=?');
        $q->execute([gmdate('Y-m-d H:i:s', time() - 86400)]);
        if ((int) $q->fetchColumn() >= 300) {
            throw new DomainException('Denní limit zápisů byl dosažen.', 429);
        }
        $t = $data['training'];
        $pdo->prepare('INSERT INTO treninky(datum,delka,kategorie,napln,poznamka,obrazky) VALUES(?,?,?,?,?,?)')
            ->execute([$plan['datum'], $t['duration_minutes'] / 60, $plan['kategorie'], $t['content'], 'Přes bota', '[]']);
        $id = (int) $pdo->lastInsertId();
        $plannedCoaches = trainingPlanCoachIds($pdo, $data['plan_id'], (int)$plan['trener_id'], true);
        $insertCoach = $pdo->prepare('INSERT INTO trenink_trener(trenink_id,trener_id) VALUES(?,?)');
        foreach (trainingPlanRecordingCoaches($pdo, $plannedCoaches, $actor) as $coach) {
            $insertCoach->execute([$id, $coach]);
        }
        $attendance = $pdo->prepare('INSERT INTO trenink_sportovec(trenink_id,sportovec_id) VALUES(?,?)');
        foreach ($t['participant_ids'] as $person) {
            $attendance->execute([$id, $person]);
        }
        if (trainingRosterBridgePlanTeamIds($pdo, $data['plan_id']) === []) {
            // Historical plans retain their legacy group/subgroup targets.
            if (($plan['skupina_id'] ?? null) !== null) {
                $pdo->prepare('INSERT INTO trenink_skupina(trenink_id,skupina_id) VALUES(?,?)')->execute([$id, $plan['skupina_id']]);
            }
            $q = $pdo->prepare('SELECT podskupina_id FROM planovane_treninky_podskupiny WHERE plan_id=?');
            $q->execute([$data['plan_id']]);
            $subs = $q->fetchAll(PDO::FETCH_COLUMN);
            if ($subs === [] && ($plan['podskupina_id'] ?? null) !== null) {
                $subs = [$plan['podskupina_id']];
            }
            foreach (array_unique($subs) as $sub) {
                $pdo->prepare('INSERT INTO trenink_podskupina(trenink_id,podskupina_id) VALUES(?,?)')->execute([$id, $sub]);
            }
        }
        trainingRosterBridgeCopyPlanToTraining($pdo, $data['plan_id'], $id, $actor);
        $pdo->prepare("UPDATE planovane_treninky SET trenink_id=?,stav='evidovany' WHERE id=?")->execute([$id, $data['plan_id']]);
        clubMakeupFinalizeSource($pdo, $data['plan_id'], $id, $actor);
        clubMakeupFinalizeTarget($pdo, $data['plan_id'], $id, $actor);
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
