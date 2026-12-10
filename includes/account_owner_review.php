<?php

declare(strict_types=1);

require_once __DIR__ . '/imported_account_activation.php';
require_once __DIR__ . '/password_security.php';
require_once __DIR__ . '/staff_email_policy.php';
require_once __DIR__ . '/staff_access_management.php';

/** Read-only preview. A submission obtains fresh locked data before linking. */
function accountOwnerReview(PDO $pdo, int $accountId): array
{
    $lock = $pdo->inTransaction() && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare('SELECT id,email,aktivni,email_overeno,trener_id FROM verejni_uzivatele WHERE id=?' . $lock);
    $q->execute([$accountId]);
    $public = $q->fetch(PDO::FETCH_ASSOC);
    if (!$public) {
        throw new ImportedAccountActivationException('Veřejný účet nenalezen.');
    }
    $email = mb_strtolower(trim((string)$public['email']), 'UTF-8');
    $matches = importedAccountEmailMatches($pdo, $email);
    $q = $pdo->prepare('SELECT t.id,t.jmeno,t.aktivni,u.id AS linked_id FROM treneri t '
        . 'LEFT JOIN verejni_uzivatele u ON u.trener_id=t.id WHERE LOWER(TRIM(t.email))=? ORDER BY t.id' . $lock);
    $q->execute([$email]);
    $staff = $q->fetchAll(PDO::FETCH_ASSOC);
    $q = $pdo->prepare('SELECT sportovec_id,relation_role,status FROM account_person_roles WHERE account_id=? ORDER BY sportovec_id,id' . $lock);
    $q->execute([$accountId]);
    $roles = $q->fetchAll(PDO::FETCH_ASSOC);
    $q = $pdo->prepare('SELECT account_state FROM kis_person_contacts WHERE account_id=?' . $lock);
    $q->execute([$accountId]);
    $importStates = $q->fetchAll(PDO::FETCH_COLUMN);
    $reason = '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $matches['public'] !== [$accountId] || count($staff) !== 1) {
        $reason = 'Je potřeba právě jeden veřejný a jeden pracovní účet se stejnou adresou včetně historických účtů.';
    } elseif ($public['trener_id'] !== null || $staff[0]['linked_id'] !== null) {
        $reason = 'Některý z těchto účtů už má pracovní nebo veřejné propojení.';
    } elseif (!(int)$staff[0]['aktivni'] || staffAccountHasTechnicalEmail($pdo, (int)$staff[0]['id'], $lock !== '')) {
        $reason = 'Propojit lze jen aktivní pracovní účet s osobní adresou.';
    } elseif (in_array('pending', array_column($roles, 'status'), true) || ($importStates !== [] && !importedAccountRolesReady($pdo, $accountId))) {
        $reason = 'Nejdříve ověřte a schvalte importované vazby.';
    } elseif (!(int)$public['email_overeno'] || (!(int)$public['aktivni'] && !in_array('disabled_reset_required', $importStates, true))) {
        $reason = 'Veřejný účet musí mít ověřený e-mail a být aktivní nebo čekat na první heslo z importu.';
    }
    return ['public' => $public, 'email' => $email, 'staff' => $staff, 'roles' => $roles, 'reason' => $reason];
}

function accountOwnerVerifyAndLink(PDO $pdo, int $accountId, int $trainerId, string $address, int $actorId, string $reason): void
{
    $reason = trim($reason);
    if (min($accountId, $trainerId, $actorId) < 1 || $actorId === $trainerId || mb_strlen($reason) < 10 || mb_strlen($reason) > 800) {
        throw new ImportedAccountActivationException('Propojení vyžaduje jiného správce a záznam o ověření (10–800 znaků).');
    }
    $pdo->beginTransaction();
    try {
        $workspaceAvailable = staffWorkspaceTablesAvailable($pdo);
        if ($workspaceAvailable) {
            staffAccessLock($pdo);
        }
        $review = accountOwnerReview($pdo, $accountId);
        if ($review['reason'] !== '') {
            throw new ImportedAccountActivationException($review['reason']);
        }
        if ((int)$review['staff'][0]['id'] !== $trainerId || $review['email'] !== mb_strtolower(trim($address), 'UTF-8')) {
            throw new ImportedAccountActivationException('Údaje nesouhlasí s ověřenou dvojicí účtů.');
        }
        if ($workspaceAvailable && staffAccessHasGrant($pdo, $trainerId)) {
            $actor = staffAccessAccount($pdo, $actorId);
            if ((int)($_SESSION['trener_id'] ?? 0) !== $actorId || $actor === null || (int)$actor['aktivni'] !== 1
                || (int)$actor['session_version'] !== (int)($_SESSION['trener_session_version'] ?? 0)
                || !staffAccessHasGrant($pdo, $actorId)) {
                throw new ImportedAccountActivationException('Tento privilegovaný pracovní účet smí propojit pouze Správce systému.');
            }
        }
        $q = $pdo->prepare('SELECT heslo FROM treneri WHERE id=?');
        $q->execute([$trainerId]);
        $hash = (string)$q->fetchColumn();
        if (!trainer_password_is_modern_hash($hash)) {
            throw new ImportedAccountActivationException('Pracovní účet nejprve potřebuje platné trenérské heslo.');
        }
        $update = $pdo->prepare('UPDATE verejni_uzivatele SET trener_id=?,heslo_hash=?,aktivni=1,session_version=session_version+1,'
            . 'verifikacni_token=NULL,verifikacni_token_expires_at=NULL WHERE id=? AND trener_id IS NULL AND email_overeno=1');
        $update->execute([$trainerId, $hash, $accountId]);
        if ($update->rowCount() !== 1) {
            throw new ImportedAccountActivationException('Stav účtu se změnil, obnovte přehled.');
        }
        $pdo->prepare('UPDATE treneri SET session_version=session_version+1 WHERE id=?')->execute([$trainerId]);
        $pdo->prepare("UPDATE password_reset_tokens SET consumed_at=CURRENT_TIMESTAMP WHERE consumed_at IS NULL "
            . "AND (delivery_account_id=? OR (target_id=? AND target_type IN ('public','activation')))")->execute([$accountId, $accountId]);
        $pdo->prepare('INSERT INTO public_account_activation_events(account_id,actor_trainer_id,action,reason) VALUES(?,?,?,?)')
            ->execute([$accountId, $actorId, 'owner_verified_link', 'Pracovní účet #' . $trainerId . '. ' . $reason]);
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}
