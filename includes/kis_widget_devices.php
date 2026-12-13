<?php

declare(strict_types=1);

require_once __DIR__ . '/app_url.php';
require_once __DIR__ . '/auth_session.php';
require_once __DIR__ . '/family_portal.php';
require_once __DIR__ . '/child_access.php';

require_once __DIR__ . '/training_rsvp.php';

final class KisWidgetAccessException extends TrainingRsvpException
{
}

function kisWidgetEnabled(): bool
{
    return defined('KIS_WIDGET_ENABLED') ? KIS_WIDGET_ENABLED === true : getenv('KIS_WIDGET_ENABLED') === '1';
}

function kisWidgetRsvpEnabled(): bool
{
    return defined('KIS_WIDGET_RSVP_ENABLED') ? KIS_WIDGET_RSVP_ENABLED === true : getenv('KIS_WIDGET_RSVP_ENABLED') === '1';
}

function kisWidgetCredentialHash(string $secret): string
{
    return hash('sha256', 'kis-widget-v1:' . $secret);
}

/** @return array{id:string,credential:string,code:string,expires_at:int,approval_url:string} */
function kisWidgetStartPairing(PDO $pdo, string $platform, int $now): array
{
    if (!in_array($platform, ['android', 'ios'], true)) {
        throw new InvalidArgumentException('Neznámé zařízení.');
    }
    $id = bin2hex(random_bytes(16));
    $secret = bin2hex(random_bytes(32));
    $code = sprintf('%06d', random_int(0, 999999));
    $expires = $now + 600;
    $approval = appUrl('booking/widgety.php?pair=' . $id);
    // Expired, unapproved requests have no audit value. Keep cleanup off refresh.
    $pdo->prepare('DELETE FROM kis_widget_devices WHERE pairing_expires_at<? AND approved_at IS NULL')
        ->execute([$now - 3600]);
    $pdo->prepare('INSERT INTO kis_widget_devices(id,credential_hash,verification_code,platform,pairing_expires_at) VALUES(?,?,?,?,?)')
        ->execute([$id, kisWidgetCredentialHash($secret), $code, $platform, $expires]);
    return ['id' => $id, 'credential' => $id . '.' . $secret, 'code' => $code, 'expires_at' => $expires, 'approval_url' => $approval];
}

/** @return array<string,mixed>|null */
function kisWidgetPendingPair(PDO $pdo, string $id, int $now): ?array
{
    if (preg_match('/^[a-f0-9]{32}$/D', $id) !== 1) {
        return null;
    }
    $query = $pdo->prepare('SELECT id,platform FROM kis_widget_devices '
        . 'WHERE id=? AND approved_at IS NULL AND revoked_at IS NULL AND pairing_expires_at>?');
    $query->execute([$id, $now]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    return is_array($row) ? $row : null;
}

// A short code can be entered in an already signed-in browser. Reject
// collisions, including codes just used by another phone.
function kisWidgetPairByCode(PDO $pdo, string $code, int $now): ?string
{
    if (preg_match('/^[0-9]{6}$/D', $code) !== 1) {
        return null;
    }
    $query = $pdo->prepare('SELECT id FROM kis_widget_devices WHERE verification_code=? AND pairing_expires_at>? LIMIT 2');
    $query->execute([$code, $now - 3600]);
    $ids = $query->fetchAll(PDO::FETCH_COLUMN);
    if (count($ids) !== 1 || kisWidgetPendingPair($pdo, (string)$ids[0], $now) === null) {
        return null;
    }
    return (string)$ids[0];
}

/** @return array<int,string> */
function kisWidgetProfiles(PDO $pdo, string $type, int $id): array
{
    if ($type === 'public') {
        $rows = familyPortalAuthorizedPeople($pdo, $id);
    } elseif ($type === 'child') {
        $row = childAccessIdentity($pdo, $id);
        $rows = $row === null ? [] : [$row];
    } else {
        return [];
    }
    $profiles = [];
    foreach ($rows as $row) {
        $profiles[(int)$row['sportovec_id']] = trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']);
    }
    return $profiles;
}

function kisWidgetApprove(PDO $pdo, string $pair, string $code, string $type, int $id, int $version, int $person, bool $rsvp, int $now): bool
{
    if (preg_match('/^[0-9]{6}$/D', $code) !== 1
        || !isset(kisWidgetProfiles($pdo, $type, $id)[$person])
        || auth_session_active_version($pdo, $type, $id) !== $version) {
        return false;
    }
    $query = $pdo->prepare('UPDATE kis_widget_devices SET identity_type=?,identity_id=?,session_version=?,person_id=?,'
        . 'allow_rsvp=?,approved_at=?,expires_at=? WHERE id=? AND verification_code=? AND pairing_expires_at>? '
        . 'AND approved_at IS NULL AND revoked_at IS NULL');
    $query->execute([$type, $id, $version, $person, (int)$rsvp, $now, $now + 90 * 86400, $pair, $code, $now]);
    return $query->rowCount() === 1;
}

/** @return array<string,mixed> */
function kisWidgetDevice(PDO $pdo, string $credential, int $now, bool $includePending = false, bool $lock = false): array
{
    if (preg_match('/^([a-f0-9]{32})\.([a-f0-9]{64})$/D', $credential, $parts) !== 1) {
        throw new KisWidgetAccessException('Připojení widgetu vypršelo nebo bylo odvoláno.');
    }
    if ($lock && !$pdo->inTransaction()) {
        throw new LogicException('A widget device lock requires a transaction.');
    }
    $mysqlLock = $lock && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $query = $pdo->prepare('SELECT * FROM kis_widget_devices WHERE id=?' . $mysqlLock);
    $query->execute([$parts[1]]);
    $device = $query->fetch(PDO::FETCH_ASSOC);
    if (!is_array($device) || $device['revoked_at'] !== null
        || !hash_equals((string)$device['credential_hash'], kisWidgetCredentialHash($parts[2]))) {
        throw new KisWidgetAccessException('Připojení widgetu vypršelo nebo bylo odvoláno.');
    }
    if ($device['approved_at'] === null && $includePending && (int)$device['pairing_expires_at'] > $now) {
        return $device;
    }
    if ((int)$device['expires_at'] <= $now || !in_array($device['identity_type'], ['public', 'child'], true)) {
        throw new KisWidgetAccessException('Připojení widgetu vypršelo nebo bylo odvoláno.');
    }
    $type = (string)$device['identity_type'];
    $id = (int)$device['identity_id'];
    $definition = auth_session_identity_definition($type);
    $versionQuery = $pdo->prepare('SELECT session_version FROM ' . $definition['table']
        . ' WHERE id=? AND ' . $definition['active_column'] . '=1' . $mysqlLock);
    $versionQuery->execute([$id]);
    $version = $versionQuery->fetchColumn();
    $profile = kisWidgetProfiles($pdo, $type, $id)[(int)$device['person_id']] ?? null;
    if ($version === false || (int)$version !== (int)$device['session_version'] || $profile === null) {
        throw new KisWidgetAccessException('Přístup k profilu byl odvolán.');
    }
    return $device + ['profile' => $profile];
}

/** @return list<array<string,mixed>> */
function kisWidgetDevicesForOwner(PDO $pdo, string $type, int $id, int $now): array
{
    $query = $pdo->prepare('SELECT id,platform,person_id,expires_at,allow_rsvp,last_used_at FROM kis_widget_devices '
        . 'WHERE identity_type=? AND identity_id=? AND revoked_at IS NULL AND expires_at>? ORDER BY approved_at DESC');
    $query->execute([$type, $id, $now]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function kisWidgetRevoke(PDO $pdo, string $device, string $type, int $id, int $now): void
{
    $pdo->prepare('UPDATE kis_widget_devices SET revoked_at=? WHERE id=? AND identity_type=? AND identity_id=? AND revoked_at IS NULL')
        ->execute([$now, $device, $type, $id]);
}

function kisWidgetRecordUse(PDO $pdo, string $id, int $now): void
{
    $pdo->prepare('UPDATE kis_widget_devices SET last_used_at=? WHERE id=? AND revoked_at IS NULL '
        . 'AND (last_used_at IS NULL OR last_used_at<?)')->execute([$now, $id, $now - 1800]);
}
