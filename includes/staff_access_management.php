<?php

declare(strict_types=1);

require_once __DIR__ . '/staff_workspaces.php';

function staffAccessLockClause(PDO $pdo): string
{
    return $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
}

/** All operations that can remove an active system administrator acquire this lock first. */
function staffAccessLock(PDO $pdo): void
{
    if (!$pdo->inTransaction()) {
        throw new LogicException('Změna přístupu vyžaduje transakci.');
    }
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $pdo->exec("UPDATE staff_positions SET active=active WHERE code='system_admin'");
    }
    $sql = "SELECT active FROM staff_positions WHERE code='system_admin'" . staffAccessLockClause($pdo);
    if ((int)$pdo->query($sql)->fetchColumn() !== 1) {
        throw new DomainException('Správa systémových přístupů není dostupná.');
    }
}

function staffAccessTransaction(PDO $pdo, callable $operation): mixed
{
    $pdo->beginTransaction();
    try {
        staffAccessLock($pdo);
        $result = $operation();
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function staffAccessAccount(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare(
        'SELECT id,jmeno,email,role,aktivni,session_version FROM treneri WHERE id=?' . staffAccessLockClause($pdo)
    );
    $statement->execute([$id]);
    return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
}

function staffAccessSnapshot(PDO $pdo, int $id): array
{
    $lock = staffAccessLockClause($pdo);
    $positions = $pdo->prepare(
        'SELECT position_code,is_default FROM staff_user_positions WHERE trainer_id=? ORDER BY position_code' . $lock
    );
    $positions->execute([$id]);
    $rows = $positions->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['is_default'] = (int)$row['is_default'];
    }
    unset($row);
    return ['positions' => $rows, 'superadmin' => staffAccessHasGrant($pdo, $id)];
}

function staffAccessHasGrant(PDO $pdo, int $id): bool
{
    $super = $pdo->prepare('SELECT trainer_id FROM staff_superadmins WHERE trainer_id=?' . staffAccessLockClause($pdo));
    $super->execute([$id]);
    return $super->fetchColumn() !== false;
}

/** Recheck the live account, session version, position and grant after waiting for any lock. */
function staffAccessActor(PDO $pdo, int $id, bool $requireSuperadmin = false): bool
{
    if ($id < 1 || (int)($_SESSION['trener_id'] ?? 0) !== $id || !staffActivePositionIs('system_admin')) {
        throw new DomainException('Přepněte do systémové pracovní pozice.');
    }
    $actor = staffAccessAccount($pdo, $id);
    if ($actor === null || (int)$actor['aktivni'] !== 1
        || (int)$actor['session_version'] !== (int)($_SESSION['trener_session_version'] ?? 0)) {
        throw new DomainException('Přihlášení již není platné. Přihlaste se znovu.');
    }
    $access = staffAccessSnapshot($pdo, $id);
    if ($access['superadmin']) {
        return true;
    }
    if ($requireSuperadmin || !in_array('system_admin', array_column($access['positions'], 'position_code'), true)) {
        throw new DomainException('Tuto operaci může provést pouze Správce systému s nejvyšším oprávněním.');
    }
    return false;
}

function staffAccessRequireSuperadmin(PDO $pdo): void
{
    staffRequireActivePosition('system_admin');
    try {
        staffAccessActor($pdo, (int)$_SESSION['trener_id'], true);
    } catch (DomainException $exception) {
        http_response_code(403);
        header('Cache-Control: no-store, private');
        exit($exception->getMessage());
    }
}

function staffAccessIsPrivileged(string $role, bool $superadmin, array $positions): bool
{
    return $superadmin || $role === 'admin'
        || array_intersect(['system_admin', 'finance_manager', 'bar_admin'], $positions) !== [];
}

function staffAccessAssertOtherActiveSuperadmin(PDO $pdo, int $targetId): void
{
    $statement = $pdo->prepare(
        'SELECT t.id FROM staff_superadmins s JOIN treneri t ON t.id=s.trainer_id '
        . 'WHERE t.aktivni=1 AND t.id<>? LIMIT 1' . staffAccessLockClause($pdo)
    );
    $statement->execute([$targetId]);
    if ($statement->fetchColumn() === false) {
        throw new DomainException('Nelze odebrat přístup poslednímu aktivnímu Správci systému.');
    }
}

function staffAccessRevokeSessions(PDO $pdo, int $targetId): void
{
    $pdo->prepare('UPDATE treneri SET session_version=session_version+1 WHERE id=?')->execute([$targetId]);
}

function staffAccessRecord(PDO $pdo, int $targetId, int $actorId, string $action, array $before, array $after, string $reason): void
{
    $pdo->prepare(
        'INSERT INTO staff_position_assignment_events(trainer_id,actor_trainer_id,action,before_json,after_json,reason) '
        . 'VALUES(?,?,?,?,?,?)'
    )->execute([
        $targetId, $actorId, $action,
        json_encode($before, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        json_encode($after, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        $reason,
    ]);
}

/** Update only changed assignments so retained delegations preserve their original provenance. */
function staffAccessWritePositions(PDO $pdo, int $target, int $actor, array $before, array $positions, string $default): void
{
    $existing = array_column($before, 'is_default', 'position_code');
    if (isset($existing['coach']) && !in_array('coach', $positions, true)) {
        require_once __DIR__.'/library/access.php';
        kbEndAccess($pdo, $target, $actor);
    }
    $delete = $pdo->prepare('DELETE FROM staff_user_positions WHERE trainer_id=? AND position_code=?');
    foreach (array_diff(array_keys($existing), $positions) as $code) {
        $delete->execute([$target, $code]);
    }
    $insert = $pdo->prepare(
        'INSERT INTO staff_user_positions(trainer_id,position_code,is_default,assigned_by_trainer_id) VALUES(?,?,?,?)'
    );
    $update = $pdo->prepare('UPDATE staff_user_positions SET is_default=? WHERE trainer_id=? AND position_code=?');
    foreach ($positions as $code) {
        $isDefault = (int)($code === $default);
        if (!array_key_exists($code, $existing)) {
            $insert->execute([$target, $code, $isDefault, $actor]);
        } elseif ($existing[$code] !== $isDefault) {
            $update->execute([$isDefault, $target, $code]);
        }
    }
}

function staffAccessValidatePositions(array $positions): array
{
    foreach ($positions as $position) {
        if (!is_string($position) || !in_array($position, staffPositionCodes(), true)) {
            throw new InvalidArgumentException('Vyberte platné pracovní pozice.');
        }
    }
    return array_values(array_unique($positions));
}

function staffAccessChangePositions(
    PDO $pdo,
    int $target,
    int $actor,
    array $positions,
    string $default,
    string $reason,
    bool $confirmed,
    ?string $remove = null
): bool {
    if (!$confirmed) {
        throw new InvalidArgumentException('Změnu pozic je nutné potvrdit.');
    }
    $reason = staffAccountReason($reason);
    $positions = staffAccessValidatePositions($positions);

    return staffAccessTransaction($pdo, function () use ($pdo, $target, $actor, $positions, $default, $reason, $remove): bool {
        staffAccessActor($pdo, $actor, true);
        if (!staffAccessAccount($pdo, $target)) {
            throw new InvalidArgumentException('Pracovní účet nebyl nalezen.');
        }
        $before = staffAccessSnapshot($pdo, $target);
        if ($remove !== null) {
            $existing = array_column($before['positions'], 'is_default', 'position_code');
            if (!isset($existing[$remove])) {
                throw new InvalidArgumentException('Tato pracovní pozice už není přiřazená.');
            }
            $positions = array_values(array_diff(array_keys($existing), [$remove]));
            $currentDefault = array_search(1, $existing, true);
            $default = in_array($currentDefault, $positions, true) ? $currentDefault : ($positions[0] ?? '');
        }
        if ($positions === []) {
            throw new InvalidArgumentException('Účet musí mít alespoň jednu platnou pracovní pozici.');
        }
        if (!in_array($default, $positions, true)) {
            throw new InvalidArgumentException('Výchozí pozice musí být mezi přiřazenými.');
        }

        staffAccessWritePositions($pdo, $target, $actor, $before['positions'], $positions, $default);
        $after = staffAccessSnapshot($pdo, $target);
        if ($before === $after) {
            return false;
        }
        staffAccessRevokeSessions($pdo, $target);
        staffAccessRecord($pdo, $target, $actor, $remove === null ? 'positions_changed' : 'position_removed', $before, $after, $reason);
        return true;
    });
}
