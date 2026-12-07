<?php

declare(strict_types=1);

require_once __DIR__ . '/imported_account_activation.php';
require_once __DIR__ . '/staff_workspaces.php';

final class ManualAccountAccessException extends RuntimeException
{
}

const MANUAL_ACCOUNT_ACCESS_TTL_HOURS = 72;

function manualAccountAccessLock(PDO $pdo): string
{
    return $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
}

function manualAccountAccessAdmin(PDO $pdo): int
{
    if (!staffActivePositionIs('system_admin')) {
        throw new ManualAccountAccessException('Ruční přístup může nastavit pouze správce systému.');
    }
    $actorId = (int)$_SESSION['trener_id'];
    $lock = manualAccountAccessLock($pdo);
    $actor = $pdo->prepare('SELECT session_version FROM treneri WHERE id=? AND aktivni=1' . $lock);
    $actor->execute([$actorId]);
    $version = $actor->fetchColumn();
    $grant = $pdo->prepare(
        "SELECT 1 FROM staff_user_positions WHERE trainer_id=? AND position_code='system_admin'" . $lock
    );
    $grant->execute([$actorId]);
    if ($version && (int)$version === (int)($_SESSION['trener_session_version'] ?? 0)) {
        if ($grant->fetchColumn()) {
            return $actorId;
        }
        $super = $pdo->prepare('SELECT 1 FROM staff_superadmins WHERE trainer_id=?' . $lock);
        $super->execute([$actorId]);
        if ($super->fetchColumn()) {
            return $actorId;
        }
    }
    throw new ManualAccountAccessException('Oprávnění správce už není platné. Přihlaste se znovu.');
}

function manualAccountAccessValidatePassword(#[SensitiveParameter] string $password): void
{
    passwordPolicyValidate($password);
    if (!mb_check_encoding($password, 'UTF-8') || strlen($password) > 72 || str_contains($password, chr(0))) {
        throw new InvalidArgumentException('Použijte heslo do 72 bajtů (znaky s diakritikou mohou zabrat více bajtů).');
    }
}

/** @return array{table:string,login:string,password:string,active:string,extra:string} */
function manualAccountAccessFields(string $kind): array
{
    return match ($kind) {
        'public' => ['table' => 'verejni_uzivatele', 'login' => 'email', 'password' => 'heslo_hash',
            'active' => 'aktivni', 'extra' => 'email_overeno,trener_id,'],
        'child' => ['table' => 'child_access_accounts', 'login' => 'login_key', 'password' => 'password_hash',
            'active' => 'active', 'extra' => ''],
        default => throw new InvalidArgumentException('Neplatný druh účtu.'),
    };
}

function manualPublicAccessEligible(PDO $pdo, array $account): bool
{
    $email = strtolower((string)$account['identifier']);
    if ($account['trener_id'] !== null || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $matches = importedAccountEmailMatches($pdo, $email);
    if ($matches['public'] !== [(int)$account['id']] || $matches['staff'] !== []) {
        return false;
    }
    $import = $pdo->prepare('SELECT account_state FROM kis_person_contacts WHERE account_id=?' . manualAccountAccessLock($pdo));
    $import->execute([(int)$account['id']]);
    return $import->fetchColumn() === false || importedAccountRolesReady($pdo, (int)$account['id']);
}

/** @param array{table:string,login:string,password:string,active:string,extra:string} $fields */
function manualAccountAccessLoad(PDO $pdo, array $fields, int|string $target): ?array
{
    $where = is_int($target) ? 'id=?' : 'LOWER(' . $fields['login'] . ')=?';
    $query = $pdo->prepare(
        'SELECT id,session_version,' . $fields['extra'] . $fields['login'] . ' AS identifier,'
        . $fields['password'] . ' AS credential,' . $fields['active'] . ' AS enabled FROM ' . $fields['table']
        . ' WHERE ' . $where . ' LIMIT 1' . manualAccountAccessLock($pdo)
    );
    $query->execute([$target]);
    return $query->fetch(PDO::FETCH_ASSOC) ?: null;
}

function manualAccountAccessRevokeLinks(PDO $pdo, string $kind, int $accountId): void
{
    $scope = $kind === 'public' ? "target_type IN ('public','activation')" : "target_type='child'";
    $pdo->prepare(
        'UPDATE password_reset_tokens SET consumed_at=? WHERE ' . $scope . ' AND target_id=? AND consumed_at IS NULL'
    )->execute([gmdate('Y-m-d H:i:s'), $accountId]);
}

function manualAccountAccessAudit(PDO $pdo, string $kind, int $accountId, ?int $actorId, string $reason): void
{
    $action = $actorId === null ? 'manual_password_replaced' : 'manual_access_issued';
    if ($kind === 'public') {
        $pdo->prepare(
            'INSERT INTO public_account_activation_events(account_id,actor_trainer_id,action,reason) VALUES(?,?,?,?)'
        )->execute([$accountId, $actorId, $action, $reason]);
    } else {
        childAccessEvent($pdo, $accountId, $actorId === null ? 'athlete' : 'trainer', $actorId ?? $accountId, $action, $reason);
    }
}

function manualAccountAccessIssue(
    PDO $pdo,
    string $kind,
    int $accountId,
    string $identifier,
    int $version,
    #[SensitiveParameter] string $password,
    string $reason,
    bool $confirmed
): void {
    $reason = trim($reason);
    if (!$confirmed || $accountId < 1 || $version < 1 || mb_strlen($reason) < 10 || mb_strlen($reason) > 1000) {
        throw new InvalidArgumentException('Potvrďte kontrolu držitele účtu a zadejte důvod (10–1000 znaků).');
    }
    manualAccountAccessValidatePassword($password);
    if (str_contains($reason, $password)) {
        throw new InvalidArgumentException('Důvod nesmí obsahovat dočasné heslo.');
    }
    $fields = manualAccountAccessFields($kind);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->beginTransaction();
    try {
        $actorId = manualAccountAccessAdmin($pdo);
        $account = manualAccountAccessLoad($pdo, $fields, $accountId);
        if (!$account || (int)$account['session_version'] !== $version || (string)$account['identifier'] !== $identifier) {
            throw new ManualAccountAccessException('Účet se změnil. Znovu jej vyhledejte a zkontrolujte.');
        }
        if ($kind === 'public' && !manualPublicAccessEligible($pdo, $account)) {
            throw new ManualAccountAccessException(
                'Zkontrolujte platnost a jednoznačnost adresy, případné propojení s pracovním účtem a schválení importovaných vazeb.'
            );
        }
        $extra = $kind === 'public'
            ? ',email_overeno=1,verifikacni_token=NULL,verifikacni_token_expires_at=NULL'
            : ',password_changed_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP';
        // The tagged hash cannot authenticate through the ordinary login or legacy code.
        $temporaryHash = 'kis-manual:' . (time() + MANUAL_ACCOUNT_ACCESS_TTL_HOURS * 3600) . ':' . $hash;
        $pdo->prepare(
            'UPDATE ' . $fields['table'] . ' SET ' . $fields['password'] . '=?,' . $fields['active'] . '=1,'
            . 'session_version=session_version+1' . $extra . ' WHERE id=?'
        )->execute([$temporaryHash, $accountId]);
        manualAccountAccessRevokeLinks($pdo, $kind, $accountId);
        manualAccountAccessAudit($pdo, $kind, $accountId, $actorId, $reason);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function manualAccountAccessReplace(
    PDO $pdo,
    string $kind,
    string $identifier,
    #[SensitiveParameter] string $temporaryPassword,
    #[SensitiveParameter] string $newPassword,
    #[SensitiveParameter] string $confirmation
): bool {
    manualAccountAccessValidatePassword($newPassword);
    if ($newPassword !== $confirmation || $newPassword === $temporaryPassword) {
        throw new InvalidArgumentException('Zadejte dvakrát stejné nové heslo, které se liší od dočasného.');
    }
    if ($temporaryPassword === '' || strlen($temporaryPassword) > 72 || str_contains($temporaryPassword, chr(0))) {
        return false;
    }
    $fields = manualAccountAccessFields($kind);
    $pdo->beginTransaction();
    try {
        $account = manualAccountAccessLoad($pdo, $fields, strtolower(trim($identifier)));
        if (!$account || (int)$account['enabled'] !== 1
            || preg_match('/\Akis-manual:([0-9]+):(.+)\z/D', (string)$account['credential'], $parts) !== 1
            || (int)$parts[1] <= time() || !password_verify($temporaryPassword, $parts[2])
            || ($kind === 'public' && ((int)$account['email_overeno'] !== 1 || !manualPublicAccessEligible($pdo, $account)))
        ) {
            $pdo->rollBack();
            return false;
        }
        $extra = $kind === 'child' ? ',password_changed_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP' : '';
        $accountId = (int)$account['id'];
        $pdo->prepare(
            'UPDATE ' . $fields['table'] . ' SET ' . $fields['password'] . '=?,session_version=session_version+1'
            . $extra . ' WHERE id=?'
        )->execute([password_hash($newPassword, PASSWORD_DEFAULT), $accountId]);
        manualAccountAccessRevokeLinks($pdo, $kind, $accountId);
        manualAccountAccessAudit($pdo, $kind, $accountId, null, 'Uživatel nahradil dočasné heslo vlastním.');
        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}
