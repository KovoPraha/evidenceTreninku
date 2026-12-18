<?php

declare(strict_types=1);

require_once __DIR__ . '/staff_access_management.php';
require_once __DIR__ . '/password_security.php';
require_once __DIR__ . '/library/access.php';

final class StaffAccountLifecycleException extends RuntimeException
{
}

function staffAccountReason(string $reason): string
{
    $reason = trim((string)preg_replace('/\s+/u', ' ', $reason));
    if (mb_strlen($reason, 'UTF-8') < 5 || mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Důvod musí mít 5 až 1000 znaků.');
    }
    return $reason;
}

function staffAccountName(string $name): string
{
    if (!mb_check_encoding($name, 'UTF-8')) {
        throw new InvalidArgumentException('Zadejte platné jméno.');
    }
    $name = trim((string)preg_replace('/\s+/u', ' ', $name));
    if ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
        throw new InvalidArgumentException('Jméno musí mít 1 až 100 znaků.');
    }
    return $name;
}

function staffAccountSnapshot(array $row): array
{
    return array_intersect_key($row, array_flip(['id', 'jmeno', 'email', 'role', 'aktivni', 'session_version']));
}

function staffAccountEvent(PDO $pdo, int $trainerId, int $actorId, string $action, string $reason, ?array $before, array $after): void
{
    $pdo->prepare(
        'INSERT INTO staff_account_events(trainer_id,actor_trainer_id,action,reason,before_json,after_json) VALUES (?,?,?,?,?,?)'
    )->execute([
        $trainerId, $actorId, $action, $reason,
        $before === null ? null : json_encode(staffAccountSnapshot($before), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        json_encode(staffAccountSnapshot($after), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
    ]);
}

function staffAccountRoles(): array
{
    return ['trener' => 'Trenér', 'hlavni' => 'Správce', 'admin' => 'Administrátor', 'superadmin' => 'Správce systému'];
}

function staffAccountRolePositions(string $role): array
{
    $manager = ['coach', 'sports_lead', 'registrar', 'program_coordinator'];
    return match ($role) {
        'trener' => ['coach'],
        'hlavni' => $manager,
        'admin' => [...$manager, 'catalog_manager', 'order_operator'],
        'superadmin' => ['coach'],
        default => throw new InvalidArgumentException('Vyberte platnou úroveň pracovního účtu.'),
    };
}

function staffAccountCheckEmail(PDO $pdo, int $id, string $email): void
{
    $statement = $pdo->prepare('SELECT id FROM treneri WHERE aktivni=1 AND LOWER(TRIM(email))=? AND id<>? LIMIT 1' . staffAccessLockClause($pdo));
    $statement->execute([mb_strtolower(trim($email), 'UTF-8'), $id]);
    if ($statement->fetchColumn() !== false) {
        throw new StaffAccountLifecycleException('Tento e-mail už používá jiný aktivní pracovní účet.');
    }
}

function staffAccountRequireTargetAccess(bool $superadmin, array $target, array $access): void
{
    if (!$superadmin && staffAccessIsPrivileged((string)$target['role'], $access['superadmin'], array_column($access['positions'], 'position_code'))) {
        throw new DomainException('Tento privilegovaný účet může spravovat pouze Správce systému s nejvyšším oprávněním.');
    }
}

function staffAccountSave(
    PDO $pdo,
    int $id,
    int $actor,
    string $name,
    string $email,
    #[SensitiveParameter] string $password,
    string $role,
    array $retain,
    ?int $revision,
    string $reason,
    bool $confirmed
): int {
    if (!$confirmed || $id < 0 || ($role !== '' && !array_key_exists($role, staffAccountRoles()))) {
        throw new InvalidArgumentException('Vyberte platný účet a potvrďte změnu.');
    }
    $name = staffAccountName($name);
    $email = mb_strtolower(trim($email), 'UTF-8');
    $reason = staffAccountReason($reason);
    $retain = staffAccessValidatePositions($retain);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Zadejte platnou e-mailovou adresu.');
    }
    if ($id === 0 || $password !== '') {
        passwordPolicyValidate($password);
        if (str_contains($password, "\0") || strlen($password) > 72) {
            throw new InvalidArgumentException('Použijte heslo do 72 bajtů.');
        }
    }
    $hash = $password === '' ? null : trainer_password_hash($password);

    return staffAccessTransaction($pdo, function () use ($pdo, $id, $actor, $name, $email, $hash, $role, $retain, $revision, $reason): int {
        $actorIsSuperadmin = staffAccessActor($pdo, $actor);
        $before = $id > 0 ? staffAccessAccount($pdo, $id) : null;
        if ($id > 0 && $before === null) {
            throw new StaffAccountLifecycleException('Pracovní účet nebyl nalezen.');
        }
        if ($before !== null && (int)$before['session_version'] !== $revision) {
            throw new StaffAccountLifecycleException('Přístup účtu se mezitím změnil. Znovu otevřete jeho úpravu.');
        }
        $accessBefore = $id > 0 ? staffAccessSnapshot($pdo, $id) : ['positions' => [], 'superadmin' => false];
        $oldRole = $accessBefore['superadmin'] ? 'superadmin' : (string)($before['role'] ?? 'trener');
        $selectedRole = $role === '' ? $oldRole : $role;
        $roleChanged = $selectedRole !== $oldRole;
        if (!$actorIsSuperadmin && ($roleChanged || $retain !== [])) {
            throw new DomainException('Úroveň pracovního účtu může změnit pouze Správce systému s nejvyšším oprávněním.');
        }
        if ($before !== null) {
            staffAccountRequireTargetAccess($actorIsSuperadmin, $before, $accessBefore);
            if (!$actorIsSuperadmin && !empty(kbStaffGrant($pdo, $id)['chief'])) {
                throw new StaffAccountLifecycleException('Účet šéfredaktora může změnit jen správce systému.');
            }
        }
        $emailChanged = $email !== (string)($before['email'] ?? '');
        if ($emailChanged) {
            staffAccountCheckEmail($pdo, $id, $email);
        }
        $becomesSuperadmin = $selectedRole === 'superadmin';
        if ($accessBefore['superadmin'] && !$becomesSuperadmin && (int)$before['aktivni'] === 1) {
            staffAccessAssertOtherActiveSuperadmin($pdo, $id);
        }
        if ($becomesSuperadmin && !$accessBefore['superadmin'] && $before !== null && (int)$before['aktivni'] !== 1) {
            throw new StaffAccountLifecycleException('Před povýšením nejprve aktivujte pracovní účet.');
        }
        $legacyRole = $roleChanged || $before === null
            ? ($becomesSuperadmin ? 'admin' : $selectedRole)
            : $before['role'];
        if ($before === null) {
            $pdo->prepare('INSERT INTO treneri (jmeno,email,heslo,role) VALUES (?,?,?,?)')->execute([$name, $email, $hash, $legacyRole]);
            $id = (int)$pdo->lastInsertId();
        } else {
            $pdo->prepare('UPDATE treneri SET jmeno=?,email=?,heslo=COALESCE(?,heslo),role=? WHERE id=?')
                ->execute([$name, $email, $hash, $legacyRole, $id]);
            if ($emailChanged || $hash !== null || $roleChanged) {
                staffAccessRevokeSessions($pdo, $id);
            }
        }

        if ($before === null || $roleChanged) {
            $existing = array_column($accessBefore['positions'], 'is_default', 'position_code');
            if (array_diff($retain, array_keys($existing)) !== []) {
                throw new StaffAccountLifecycleException('Ponechat lze pouze skutečně přiřazené pozice.');
            }
            // A promotion keeps existing named delegations. Revocation applies the lower bundle and the explicitly retained positions.
            $positions = $becomesSuperadmin ? array_keys($existing) : $retain;
            $positions = array_values(array_unique([...staffAccountRolePositions($selectedRole), ...$positions]));
            $default = match ($selectedRole) {
                'superadmin' => 'system_admin',
                'hlavni' => 'sports_lead',
                'admin' => 'catalog_manager',
                default => 'coach',
            };
            // The grant is the sole source of all-position access. A newly promoted user needs no standing system delegation.
            if ($becomesSuperadmin && !in_array('system_admin', $positions, true)) {
                $default = 'coach';
            }
            staffAccessWritePositions($pdo, $id, $actor, $accessBefore['positions'], $positions, $default);
            if ($accessBefore['superadmin'] !== $becomesSuperadmin) {
                if ($becomesSuperadmin) {
                    $pdo->prepare('INSERT INTO staff_superadmins(trainer_id,granted_by_trainer_id,reason) VALUES(?,?,?)')
                        ->execute([$id, $actor, $reason]);
                } else {
                    $pdo->prepare('DELETE FROM staff_superadmins WHERE trainer_id=?')->execute([$id]);
                }
            }

            $accessAfter = staffAccessSnapshot($pdo, $id);
            if ($accessAfter !== $accessBefore) {
                $action = $accessBefore['superadmin'] === $becomesSuperadmin
                    ? 'positions_changed' : ($becomesSuperadmin ? 'superadmin_granted' : 'superadmin_revoked');
                staffAccessRecord($pdo, $id, $actor, $action, $accessBefore, $accessAfter, $reason);
            }
        }

        $after = staffAccessAccount($pdo, $id);
        if ($before !== $after) {
            $action = $before === null ? 'create' : ($roleChanged ? 'role_changed' : 'update');
            staffAccountEvent($pdo, $id, $actor, $action, $reason, $before, $after);
        }
        return $id;
    });
}

/** @return array{id:int,changed:bool,active:bool} */
function staffAccountSetActive(PDO $pdo, int $trainerId, int $actorId, bool $active, string $reason, bool $confirmed): array
{
    if (min($trainerId, $actorId) < 1 || !$confirmed) {
        throw new InvalidArgumentException('Změna stavu účtu vyžaduje důvod a potvrzení.');
    }
    $reason = staffAccountReason($reason);
    if (!$active && $trainerId === $actorId) {
        throw new StaffAccountLifecycleException('Vlastní účet nelze deaktivovat.');
    }
    return staffAccessTransaction($pdo, function () use ($pdo, $trainerId, $actorId, $active, $reason): array {
        $actorIsSuperadmin = staffAccessActor($pdo, $actorId);
        $before = staffAccessAccount($pdo, $trainerId);
        if ($before === null) {
            throw new StaffAccountLifecycleException('Pracovní účet nebyl nalezen.');
        }
        $access = staffAccessSnapshot($pdo, $trainerId);
        staffAccountRequireTargetAccess($actorIsSuperadmin, $before, $access);
        if (!$actorIsSuperadmin && !empty(kbStaffGrant($pdo, $trainerId)['chief'])) {
            throw new StaffAccountLifecycleException('Účet šéfredaktora může změnit jen správce systému.');
        }
        $changed = (bool)$before['aktivni'] !== $active;
        if ($changed && !$active) {
            kbEndAccess($pdo, $trainerId, $actorId);
        }
        if ($changed) {
            if ($active) {
                staffAccountCheckEmail($pdo, $trainerId, $before['email']);
            } elseif ($access['superadmin']) {
                staffAccessAssertOtherActiveSuperadmin($pdo, $trainerId);
            }
            $pdo->prepare('UPDATE treneri SET aktivni=?,session_version=session_version+1 WHERE id=?')
                ->execute([(int)$active, $trainerId]);
            staffAccountEvent($pdo, $trainerId, $actorId, $active ? 'activate' : 'deactivate', $reason, $before, staffAccessAccount($pdo, $trainerId));
        }
        return ['id' => $trainerId, 'changed' => $changed, 'active' => $active];
    });
}

/** @return array{id:int,changed:bool,name:string} */
function staffAccountRename(PDO $pdo, int $trainerId, int $actorId, string $name, string $reason): array
{
    if (min($trainerId, $actorId) < 1) {
        throw new InvalidArgumentException('Vyberte platný pracovní účet.');
    }
    $name = staffAccountName($name);
    $reason = staffAccountReason($reason);

    try {
        return staffAccessTransaction($pdo, function () use ($pdo, $trainerId, $actorId, $name, $reason): array {
            $actorIsSuperadmin = staffAccessActor($pdo, $actorId);
            $before = staffAccessAccount($pdo, $trainerId);
            if ($before === null) {
                throw new StaffAccountLifecycleException('Pracovní účet nebyl nalezen.');
            }
            staffAccountRequireTargetAccess($actorIsSuperadmin, $before, staffAccessSnapshot($pdo, $trainerId));
            $changed = $before['jmeno'] !== $name;
            if ($changed) {
                $pdo->prepare('UPDATE treneri SET jmeno=? WHERE id=?')->execute([$name, $trainerId]);
                staffAccountEvent($pdo, $trainerId, $actorId, 'rename', $reason, $before, staffAccessAccount($pdo, $trainerId));
            }
            return ['id' => $trainerId, 'changed' => $changed, 'name' => $name];
        });
    } catch (DomainException $exception) {
        throw new StaffAccountLifecycleException($exception->getMessage(), 0, $exception);
    } catch (PDOException $exception) {
        throw new StaffAccountLifecycleException('Jméno se nepodařilo změnit.', 0, $exception);
    }
}
