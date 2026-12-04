<?php

declare(strict_types=1);

require_once __DIR__ . '/roster_whatsapp.php';
require_once __DIR__ . '/operational_cases.php';
require_once __DIR__ . '/staff_workspaces.php';

function rosterWhatsappActor(PDO $pdo): int
{
    if (!staffActivePositionIs('registrar')) {
        throw new DomainException('Správa skupin vyžaduje pozici registráře.');
    }
    $actor = (int)($_SESSION['trener_id'] ?? 0);
    operationalCaseActor($pdo, $actor, 'registrar');
    return $actor;
}

function rosterWhatsappForm(array $input): array
{
    $group = [];
    foreach (['name' => 120, 'purpose' => 500, 'contact' => 160] as $field => $limit) {
        $value = trim((string)($input[$field] ?? ''));
        if (mb_strlen($value) > $limit || ($field === 'name' && $value === '')) {
            throw new InvalidArgumentException('Doplňte název a dodržte vyznačené délky polí.');
        }
        $group[$field] = $value;
    }
    $url = trim((string)($input['invite_url'] ?? ''));
    $group['invite_url'] = $url === '' ? null : rosterWhatsappInvite($url);
    $group['kind'] = (string)($input['kind'] ?? '');
    $group['status'] = (string)($input['status'] ?? '');
    if (!isset(ROSTER_WHATSAPP_KINDS[$group['kind']], ROSTER_WHATSAPP_STATES[$group['status']])) {
        throw new InvalidArgumentException('Vyberte typ a stav skupiny.');
    }
    foreach (['athletes', 'guardians'] as $audience) {
        $group[$audience] = (int)(($input[$audience] ?? '') === '1');
    }
    foreach (['starts_on', 'ends_on'] as $field) {
        $value = trim((string)($input[$field] ?? ''));
        $group[$field] = $value === '' ? null : kisRosterDate($value);
    }
    if ($group['starts_on'] && $group['ends_on'] && $group['ends_on'] < $group['starts_on']) {
        throw new InvalidArgumentException('Konec zobrazení musí být od prvního dne platnosti dále.');
    }
    $eventId = filter_var($input['event_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($eventId === false) {
        throw new InvalidArgumentException('Vyberte platnou akci nebo všechny členy soupisky.');
    }
    $group['event_id'] = $eventId ?: null;
    $teams = array_values(array_unique(array_map('intval', (array)($input['team_ids'] ?? []))));
    sort($teams, SORT_NUMERIC);
    $eventOnly = ($input['event_only'] ?? '') === '1';
    if ($eventOnly && (!$eventId || $teams)) {
        throw new InvalidArgumentException('Pro všechny účastníky vyberte akci a ponechte soupisky prázdné.');
    }
    if ($group['status'] === 'published' && (!$group['invite_url'] || (!$teams && !$eventOnly) || !($group['athletes'] || $group['guardians'])
        || $group['contact'] === '' || $group['purpose'] === '' || ($group['kind'] !== 'team' && !$group['ends_on']))) {
        throw new InvalidArgumentException('Pro zveřejnění doplňte účel, kontakt, odkaz, cílovou soupisku nebo účastníky akce, publikum a u akce datum konce.');
    }
    return [$group, $teams];
}

function rosterWhatsappCheckTargets(PDO $pdo, array $group, array $teams): void
{
    $lock = $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    if ($teams) {
        $marks = implode(',', array_fill(0, count($teams), '?'));
        $check = $pdo->prepare("SELECT id FROM club_teams WHERE status='active' AND id IN ($marks)" . $lock);
        $check->execute($teams);
        if (count($check->fetchAll(PDO::FETCH_COLUMN)) !== count($teams)) {
            throw new InvalidArgumentException('Vyberte platné aktivní soupisky.');
        }
    }
    if ($group['event_id'] && $group['status'] !== 'archived') {
        $check = $pdo->prepare("SELECT id FROM club_events WHERE id=? AND status NOT IN ('cancelled','archived') AND planning_status<>'cancelled'" . $lock);
        $check->execute([$group['event_id']]);
        if (!$check->fetchColumn()) {
            throw new InvalidArgumentException('Vyberte dostupnou klubovou akci.');
        }
    }
}

function rosterWhatsappPreview(PDO $pdo, array $group, array $teams): array
{
    rosterWhatsappActor($pdo);
    rosterWhatsappCheckTargets($pdo, $group, $teams);
    $date = max(rosterWhatsappToday(), (string)$group['starts_on']);
    $members = [];
    foreach ($teams as $team) {
        foreach (kisRosterEffectiveMemberIds($pdo, $team, $date, false) as $personId) {
            $members[$personId] = true;
        }
    }
    if ($group['event_id']) {
        $check = $pdo->prepare('SELECT sportovec_id FROM (' . rosterWhatsappEventMembersSql() . ') em WHERE em.event_id=?');
        $check->execute([$group['event_id']]);
        $confirmed = array_fill_keys($check->fetchAll(PDO::FETCH_COLUMN), true);
        $members = $teams ? array_intersect_key($members, $confirmed) : $confirmed;
    }
    $athletes = [];
    $guardians = [];
    if (!$group['ends_on'] || $group['ends_on'] >= $date) {
        foreach (array_chunk(array_keys($members), 400) as $batch) {
            $marks = implode(',', array_fill(0, count($batch), '?'));
            $query = $pdo->prepare("SELECT r.relation_role,r.sportovec_id,r.account_id FROM account_person_roles r
                JOIN verejni_uzivatele vu ON vu.id=r.account_id WHERE vu.aktivni=1 AND vu.email_overeno=1
                AND r.status='approved' AND r.valid_from<=CURRENT_TIMESTAMP AND (r.valid_to IS NULL OR r.valid_to>CURRENT_TIMESTAMP)
                AND r.sportovec_id IN ($marks)");
            $query->execute($batch);
            foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $r) {
                if ($group['athletes'] && $r['relation_role'] === 'self') {
                    $athletes[$r['sportovec_id']] = true;
                }
                if ($group['guardians'] && $r['relation_role'] === 'guardian') {
                    $guardians[$r['account_id']] = true;
                }
            }
            if ($group['athletes']) {
                $query = $pdo->prepare("SELECT sportovec_id FROM child_access_accounts WHERE active=1 AND sportovec_id IN ($marks)");
                $query->execute($batch);
                $athletes += array_fill_keys($query->fetchAll(PDO::FETCH_COLUMN), true);
            }
        }
    }
    return ['date' => $date, 'athletes' => count($athletes), 'guardians' => count($guardians)];
}

function rosterWhatsappSave(PDO $pdo, array $input): int
{
    [$group, $teams] = rosterWhatsappForm($input);
    $id = (int)($input['id'] ?? 0);
    $version = (int)($input['version'] ?? 0);
    $pdo->beginTransaction();
    try {
        $actor = rosterWhatsappActor($pdo);
        rosterWhatsappCheckTargets($pdo, $group, $teams);
        $fields = array_keys($group);
        if ($id === 0) {
            $marks = implode(',', array_fill(0, count($fields), '?'));
            $query = $pdo->prepare('INSERT INTO roster_whatsapp_groups (' . implode(',', $fields) . ") VALUES ($marks)");
            $query->execute(array_values($group));
            $id = (int)$pdo->lastInsertId();
            $version = 1;
            $action = 'create';
        } else {
            $sets = implode('=?,', $fields) . '=?';
            $query = $pdo->prepare("UPDATE roster_whatsapp_groups SET $sets,version=version+1 WHERE id=? AND version=?");
            $query->execute([...array_values($group), $id, $version]);
            if ($query->rowCount() !== 1) {
                throw new InvalidArgumentException('Skupina byla mezitím změněna. Obnovte ji a zkontrolujte poslední úpravu.');
            }
            ++$version;
            $action = $group['status'] === 'archived' ? 'archive' : 'update';
            $pdo->prepare('DELETE FROM roster_whatsapp_targets WHERE group_id=?')->execute([$id]);
        }
        $target = $pdo->prepare('INSERT INTO roster_whatsapp_targets (group_id,team_id) VALUES (?,?)');
        foreach ($teams as $team) {
            $target->execute([$id, $team]);
        }
        $pdo->prepare('INSERT INTO roster_whatsapp_audit (group_id,actor_id,action,version) VALUES (?,?,?,?)')
            ->execute([$id, $actor, $action, $version]);
        $pdo->commit();
        return $id;
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}
