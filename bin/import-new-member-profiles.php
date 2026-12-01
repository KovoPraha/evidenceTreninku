<?php

declare(strict_types=1);

/** One-off, fail-closed production import for NEW-MEMBER-IMPORT-01. */
function newMemberImportMain(): void
{
    $root = realpath((string)getenv('APP_ROOT'));
    $payloadPath = (string)getenv('NEW_MEMBER_PAYLOAD');
    $mode = (string)getenv('NEW_MEMBER_MODE');
    $expectedHash = (string)getenv('NEW_MEMBER_EXPECT_SHA256');
    if (PHP_SAPI !== 'cli' || getenv('APP_HOST') !== 'kis.kovopraha.cz'
        || $root === false || !is_file($root . '/config.php')
        || !in_array($mode, ['preview', 'apply', 'status', 'send'], true)
        || !preg_match('/^[a-f0-9]{64}$/D', $expectedHash)
        || !is_file($payloadPath)) {
        throw new RuntimeException('Unexpected import target or inputs.');
    }
    $bytes = file_get_contents($payloadPath);
    if ($bytes === false || !hash_equals($expectedHash, hash('sha256', $bytes))) {
        throw new RuntimeException('Private payload checksum mismatch.');
    }
    $payload = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
    $rows = newMemberImportValidate($payload);
    $noticeExisting = $payload['notice_existing'] ?? false;
    if (in_array($mode, ['apply', 'send'], true) && (!$noticeExisting || ($rows[0]['expected_existing_id'] ?? null) === null
        || ($rows[1]['expected_existing_id'] ?? null) !== null
        || ($rows[2]['expected_existing_id'] ?? null) === null
        || ($rows[3]['expected_existing_id'] ?? null) !== null)) {
        throw new RuntimeException('Unexpected import decision plan.');
    }
    $_SERVER['HTTP_HOST'] = 'kis.kovopraha.cz';
    $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    require $root . '/config.php';
    if (!defined('JE_LOKALNE') || JE_LOKALNE !== false) {
        throw new RuntimeException('Production target required.');
    }
    $deployment = json_decode((string)file_get_contents($root . '/var/deployment.json'), true, 512, JSON_THROW_ON_ERROR);
    $deploymentSha = (string)($deployment['sha'] ?? '');
    $expectedDeploymentSha = (string)getenv('NEW_MEMBER_DEPLOY_SHA');
    if (!preg_match('/^[a-f0-9]{40}$/D', $deploymentSha)
        || ($mode !== 'preview' && (!preg_match('/^[a-f0-9]{40}$/D', $expectedDeploymentSha)
            || !hash_equals($expectedDeploymentSha, $deploymentSha)))
        || ($mode === 'preview' && $expectedDeploymentSha !== ''
            && !hash_equals($expectedDeploymentSha, $deploymentSha))) {
        throw new RuntimeException('Production deployment SHA mismatch.');
    }
    require_once $root . '/includes/person_match.php';
    require_once $root . '/includes/person_sensitive.php';
    require_once $root . '/includes/sportovec_history_lib.php';
    require_once $root . '/includes/club_event_notification.php';
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    newMemberImportSchema($pdo);
    if ($mode === 'status') {
        echo json_encode(newMemberImportStatus($pdo, $rows, $noticeExisting), JSON_THROW_ON_ERROR) . "\n";
        return;
    }
    if ($mode === 'send') {
        $locked = (int)$pdo->query("SELECT GET_LOCK('new_member_mail_20261201',10)")->fetchColumn() === 1;
        if (!$locked) {
            throw new RuntimeException('Mail lock unavailable.');
        }
        try {
            $result = newMemberImportSend($pdo, $rows, 'clubEventNotificationMailSender');
            echo json_encode($result, JSON_THROW_ON_ERROR) . "\n";
        } finally {
            $pdo->query("SELECT RELEASE_LOCK('new_member_mail_20261201')")->fetchColumn();
        }
        return;
    }
    $lock = false;
    try {
        if ($mode === 'apply') {
            if (getenv('NEW_MEMBER_BACKUP_OK') !== '1') {
                throw new RuntimeException('Verified backup required.');
            }
            $lock = (int)$pdo->query("SELECT GET_LOCK('new_member_import_20261201',10)")->fetchColumn() === 1;
            if (!$lock) {
                throw new RuntimeException('Import lock unavailable.');
            }
        }
        $pdo->exec($mode === 'preview' ? 'START TRANSACTION READ ONLY' : 'START TRANSACTION');
        $preflight = newMemberImportPreflight($pdo, $rows);
        if ($mode === 'preview') {
            $pdo->rollBack();
            echo json_encode(['ok' => $preflight['ok'], 'read_only' => true,
                'deployment_sha' => $deploymentSha, 'rows' => $preflight['rows']], JSON_THROW_ON_ERROR) . "\n";
            return;
        }
        if (!$preflight['ok']) {
            throw new RuntimeException('Production preflight found possible duplicates; no rows imported.');
        }
        $personIds = [];
        $noticeIds = [];
        $createdCount = 0;
        $reusedCount = 0;
        foreach ($rows as $row) {
            $reused = ($row['expected_existing_id'] ?? null) !== null;
            if ($reused) {
                $personId = $row['expected_existing_id'];
                $reusedCount++;
            } else {
                $personId = newMemberImportCreatePerson($pdo, $row);
                $createdCount++;
            }
            $personIds[] = $personId;
            if (!$reused || $noticeExisting) {
                $noticeIds[] = newMemberImportQueueNotice($pdo, $row, $personId, $reused);
            }
        }
        $expectedNoticeCount = $noticeExisting ? 4 : 2;
        if (count($personIds) !== 4 || count(array_unique($personIds)) !== 4
            || $createdCount !== 2 || $reusedCount !== 2 || count($noticeIds) !== $expectedNoticeCount) {
            throw new RuntimeException('Import postcondition failed.');
        }
        $pdo->commit();
        echo json_encode(['ok' => true, 'created_count' => $createdCount, 'reused_count' => $reusedCount,
            'queued_count' => count($noticeIds), 'expected_notice_count' => $expectedNoticeCount,
            'person_ids' => $personIds, 'notice_ids' => $noticeIds], JSON_THROW_ON_ERROR) . "\n";
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($lock) {
            $pdo->query("SELECT RELEASE_LOCK('new_member_import_20261201')")->fetchColumn();
        }
    }
}

/** @return list<array<string,mixed>> */
function newMemberImportValidate(mixed $payload): array
{
    if (!is_array($payload) || ($payload['batch'] ?? null) !== 'NEW-MEMBER-IMPORT-01-20261201'
        || !isset($payload['rows']) || !is_array($payload['rows']) || count($payload['rows']) !== 4) {
        throw new InvalidArgumentException('Unexpected private payload shape.');
    }
    if (isset($payload['notice_existing']) && !is_bool($payload['notice_existing'])) {
        throw new InvalidArgumentException('Invalid notice policy.');
    }
    $emails = [];
    foreach ($payload['rows'] as $index => $row) {
        if (!is_array($row) || ($row['source_row'] ?? null) !== $index + 1) {
            throw new InvalidArgumentException('Unexpected source row.');
        }
        $existingId = $row['expected_existing_id'] ?? null;
        if ($existingId !== null && (!is_int($existingId) || $existingId < 1
            || !in_array($index + 1, [1, 3], true))) {
            throw new InvalidArgumentException('Unexpected existing-person assignment.');
        }
        foreach (['first_name','last_name','email','phone','subject','body'] as $key) {
            if (!isset($row[$key]) || !is_string($row[$key]) || trim($row[$key]) === '') {
                throw new InvalidArgumentException('Required field missing.');
            }
        }
        if (mb_strlen($row['first_name']) > 100 || mb_strlen($row['last_name']) > 200
            || !filter_var($row['email'], FILTER_VALIDATE_EMAIL)
            || preg_match('/^[0-9]{9}$/D', $row['phone']) !== 1
            || preg_match('/[\r\n]/', $row['subject']) === 1 || mb_strlen($row['subject']) > 255
            || strlen($row['body']) > 4000 || in_array(mb_strtolower($row['email']), $emails, true)) {
            throw new InvalidArgumentException('Invalid person or notice field.');
        }
        $emails[] = mb_strtolower($row['email']);
        $birth = $row['birth_date'] ?? null;
        $parsedDate = is_string($birth) ? DateTimeImmutable::createFromFormat('!Y-m-d', $birth) : false;
        if ($birth !== null && (!$parsedDate || $parsedDate->format('Y-m-d') !== $birth)) {
            throw new InvalidArgumentException('Invalid date.');
        }
        $rc = $row['birth_number'] ?? null;
        if ($rc !== null && (!is_string($rc) || $birth === null)) {
            throw new InvalidArgumentException('Invalid birth number context.');
        }
        if (!isset($row['address']) || !is_array($row['address'])) {
            throw new InvalidArgumentException('Invalid address.');
        }
        foreach (['street','house_number','orientation_number','city','postal_code'] as $field) {
            if (($row['address'][$field] ?? null) !== null && !is_string($row['address'][$field])) {
                throw new InvalidArgumentException('Invalid address field.');
            }
        }
    }
    return array_values($payload['rows']);
}

function newMemberImportSchema(PDO $pdo): void
{
    foreach (['sportovci' => ['narozeni','stav_clenstvi','stav_manualni','rc','hash'],
        'osoba_citlive_udaje' => ['rc_blind_index','sportovec_id','request_id'],
        'club_event_notifications' => ['dedupe_key','registration_id','registration_event_id','status']] as $table => $required) {
        $columns = array_column($pdo->query('SHOW COLUMNS FROM ' . $table)->fetchAll(), 'Field');
        if (array_diff($required, $columns) !== []) {
            throw new RuntimeException('Production schema missing required fields.');
        }
    }
    $nullable = $pdo->query("SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sportovci' AND COLUMN_NAME='narozeni'")->fetchColumn();
    if ($nullable !== 'YES') {
        throw new RuntimeException('Missing nullable birth date migration.');
    }
    foreach (['registration_id', 'registration_event_id'] as $column) {
        $check = $pdo->prepare("SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='club_event_notifications' AND COLUMN_NAME=?");
        $check->execute([$column]);
        if ($check->fetchColumn() !== 'YES') {
            throw new RuntimeException('Missing notification outbox migration.');
        }
    }
}

/** @param list<array<string,mixed>> $rows */
function newMemberImportPreflight(PDO $pdo, array $rows): array
{
    $results = [];
    $ok = true;
    foreach ($rows as $row) {
        $match = personMatchV1($pdo, ['jmeno' => $row['first_name'], 'prijmeni' => $row['last_name'], 'narozeni' => $row['birth_date']]);
        $contact = $pdo->prepare('SELECT id FROM sportovci WHERE LOWER(email)=LOWER(?) OR telefon=? ORDER BY id');
        $contact->execute([$row['email'], $row['phone']]);
        $contactIds = array_map('intval', $contact->fetchAll(PDO::FETCH_COLUMN));
        $contactCount = count($contactIds);
        $candidateDetails = [];
        foreach ($match['candidates'] as $candidate) {
            $candidateQuery = $pdo->prepare('SELECT email,telefon,narozeni,stav_clenstvi,rc FROM sportovci WHERE id=?');
            $candidateQuery->execute([$candidate['id']]);
            $existing = $candidateQuery->fetch(PDO::FETCH_ASSOC);
            if (!$existing) {
                throw new RuntimeException('Candidate disappeared during preview.');
            }
            $sensitiveQuery = $pdo->prepare('SELECT COUNT(*) FROM osoba_citlive_udaje WHERE sportovec_id=?');
            $sensitiveQuery->execute([$candidate['id']]);
            $candidateDetails[] = [
                'id' => $candidate['id'], 'level' => $candidate['level'], 'rules' => $candidate['rules'],
                'email_match' => mb_strtolower((string)$existing['email']) === mb_strtolower($row['email']),
                'phone_match' => (string)$existing['telefon'] === $row['phone'],
                'birth_date_match' => $row['birth_date'] === null ? null : $existing['narozeni'] === $row['birth_date'],
                'existing_birth_date_present' => personMatchV1BirthDate($existing['narozeni']) !== null,
                'sensitive_record_present' => (int)$sensitiveQuery->fetchColumn() > 0,
                'legacy_birth_number_present' => trim((string)$existing['rc']) !== '',
                'state' => (string)$existing['stav_clenstvi'],
            ];
        }
        $rcCount = 0;
        if ($row['birth_number'] !== null) {
            $digits = personSensitiveValidateBirthNumber($row['birth_number'], $row['birth_date']);
            $keyring = personSensitiveConfig();
            $blind = hash_hmac('sha256', $digits, $keyring['index_key'], true);
            $sensitive = $pdo->prepare('SELECT COUNT(*) FROM osoba_citlive_udaje WHERE rc_blind_index=?');
            $sensitive->execute([$blind]);
            $legacy = $pdo->prepare("SELECT COUNT(*) FROM sportovci WHERE REPLACE(REPLACE(rc,'/',''),' ','')=?");
            $legacy->execute([$digits]);
            $rcCount = (int)$sensitive->fetchColumn() + (int)$legacy->fetchColumn();
            sodium_memzero($digits);
        }
        $notice = $pdo->prepare('SELECT COUNT(*) FROM club_event_notifications WHERE dedupe_key=?');
        $notice->execute([newMemberImportDedupe($row)]);
        $noticeCount = (int)$notice->fetchColumn();
        $existingId = $row['expected_existing_id'] ?? null;
        $reuse = $existingId !== null && count($candidateDetails) === 1
            && count($contactIds) === 1 && $contactIds[0] === $existingId
            && $candidateDetails[0]['id'] === $existingId
            && $candidateDetails[0]['email_match'] && $candidateDetails[0]['state'] === 'aktivni';
        if ($reuse && $row['birth_date'] !== null) {
            $reuse = $candidateDetails[0]['level'] === PERSON_MATCH_EXACT
                && $candidateDetails[0]['birth_date_match'] === true;
        } elseif ($reuse) {
            $reuse = $candidateDetails[0]['level'] === PERSON_MATCH_SIMILARITY
                && in_array('P2', $candidateDetails[0]['rules'], true)
                && $candidateDetails[0]['phone_match']
                && $candidateDetails[0]['existing_birth_date_present'];
        }
        $create = $existingId === null && $match['level'] === PERSON_MATCH_NONE && $contactCount === 0;
        $clear = ($reuse || $create) && $rcCount === 0 && $noticeCount === 0;
        $ok = $ok && $clear;
        $results[] = ['source_row' => $row['source_row'], 'clear' => $clear,
            'action' => $clear ? ($reuse ? 'reuse' : 'create') : 'review',
            'name_candidate_count' => count($match['candidates']), 'name_candidates' => $candidateDetails,
            'contact_candidate_count' => $contactCount, 'contact_candidate_ids' => $contactIds,
            'birth_number_candidate_count' => $rcCount, 'prior_notice_count' => $noticeCount];
    }
    return ['ok' => $ok, 'rows' => $results];
}

function newMemberImportCreatePerson(PDO $pdo, array $row): int
{
    $hash = public_profile_token_generate();
    $collision = $pdo->prepare('SELECT id FROM sportovci WHERE hash=?');
    for ($attempt = 0; $attempt < 3; $attempt++) {
        $collision->execute([$hash]);
        if (!$collision->fetchColumn()) {
            break;
        }
        $hash = public_profile_token_generate();
    }
    $collision->execute([$hash]);
    if ($collision->fetchColumn()) {
        throw new RuntimeException('Public profile token collision.');
    }
    $address = $row['address'];
    $insert = $pdo->prepare('INSERT INTO sportovci (jmeno,prijmeni,narozeni,email,telefon,hash,uci,stav_clenstvi,stav_manualni,rc,adresa_ulice,adresa_cp,adresa_co,adresa_obec,adresa_psc) '
        . "VALUES (?,?,?,?,?,?,0,'cekajici',1,NULL,?,?,?,?,?)");
    $insert->execute([$row['first_name'], $row['last_name'], $row['birth_date'], $row['email'], $row['phone'], $hash,
        $address['street'], $address['house_number'], $address['orientation_number'], $address['city'], $address['postal_code']]);
    $id = (int)$pdo->lastInsertId();
    if ($row['birth_number'] !== null) {
        $digits = personSensitiveValidateBirthNumber($row['birth_number'], $row['birth_date']);
        $token = bin2hex(random_bytes(16));
        $encrypted = personSensitiveEncrypt($digits, $token, 0, null, $id);
        $pdo->prepare('INSERT INTO osoba_citlive_udaje '
            . '(record_token,request_id,sportovec_id,rc_ciphertext,rc_nonce,rc_key_version,rc_blind_index,'
            . "contract_version,status) VALUES (?,NULL,?,?,?,?,?,'person-sensitive-person-v1','approved')")
            ->execute([$token,$id,$encrypted['ciphertext'],$encrypted['nonce'],$encrypted['key_version'],$encrypted['blind_index']]);
        sodium_memzero($digits);
    }
    sportovecLogEvent(
        $pdo,
        $id,
        'new_member_import',
        'Založení čekajícího profilu',
        [],
        ['batch' => 'NEW-MEMBER-IMPORT-01-20261201', 'source_row' => $row['source_row'], 'state' => 'cekajici'],
        'system'
    );
    return $id;
}

function newMemberImportDedupe(array $row): string
{
    return 'new_member_20261201:' . $row['source_row'];
}

function newMemberImportQueueNotice(PDO $pdo, array $row, int $personId, bool $reused = false): int
{
    $check = $pdo->prepare('SELECT id,stav_clenstvi,stav_manualni FROM sportovci WHERE id=?');
    $check->execute([$personId]);
    $person = $check->fetch();
    if (!$person || ($reused && $person['stav_clenstvi'] !== 'aktivni')
        || (!$reused && ($person['stav_clenstvi'] !== 'cekajici' || (int)$person['stav_manualni'] !== 1))) {
        throw new RuntimeException('Profile verification failed before notice.');
    }
    $insert = $pdo->prepare('INSERT INTO club_event_notifications (dedupe_key,notification_type,recipient_email,recipient_name,subject_plain,body_plain) VALUES (?,?,?,?,?,?)');
    $insert->execute([newMemberImportDedupe($row),$reused ? 'member_profile_confirmed' : 'member_profile_added',$row['email'],
        $row['first_name'] . ' ' . $row['last_name'],$row['subject'],$row['body']]);
    return (int)$pdo->lastInsertId();
}

/** @param list<array<string,mixed>> $rows */
function newMemberImportStatus(PDO $pdo, array $rows, bool $noticeExisting = false): array
{
    $result = [];
    foreach ($rows as $row) {
        $notice = $pdo->prepare('SELECT id,status,sent_at,attempts FROM club_event_notifications WHERE dedupe_key=?');
        $notice->execute([newMemberImportDedupe($row)]);
        $item = $notice->fetch();
        $skipped = $row['expected_existing_id'] !== null && !$noticeExisting;
        $result[] = ['source_row' => $row['source_row'], 'notice_id' => $item ? (int)$item['id'] : null,
            'status' => $item['status'] ?? ($skipped ? 'skipped' : 'missing'), 'attempts' => $item ? (int)$item['attempts'] : 0,
            'sent_at' => $item['sent_at'] ?? null];
    }
    return ['ok' => true, 'rows' => $result];
}

/**
 * Claim only this batch after checking all four exact queued messages and profiles.
 * An uncertain transport outcome is held for manual review and must never be replayed blindly.
 * @param list<array<string,mixed>> $rows
 * @param callable(string,string,string):bool $sender
 * @return array<string,mixed>
 */
function newMemberImportSend(PDO $pdo, array $rows, callable $sender): array
{
    if (count($rows) !== 4 || array_column($rows, 'source_row') !== [1, 2, 3, 4]) {
        throw new RuntimeException('Unexpected mail batch.');
    }
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $pdo->beginTransaction();
    try {
        $claimed = [];
        foreach ($rows as $row) {
            $reused = $row['expected_existing_id'] !== null;
            $type = $reused ? 'member_profile_confirmed' : 'member_profile_added';
            $find = $pdo->prepare('SELECT * FROM club_event_notifications WHERE dedupe_key=?'
                . ($mysql ? ' FOR UPDATE' : ''));
            $find->execute([newMemberImportDedupe($row)]);
            $notice = $find->fetch(PDO::FETCH_ASSOC);
            if (!$notice || $notice['notification_type'] !== $type
                || !hash_equals((string)$row['email'], (string)$notice['recipient_email'])
                || !hash_equals((string)$row['subject'], (string)$notice['subject_plain'])
                || !hash_equals((string)$row['body'], (string)$notice['body_plain'])
                || $notice['recipient_name'] !== $row['first_name'] . ' ' . $row['last_name']
                || $notice['status'] !== 'pending' || (int)$notice['attempts'] !== 0
                || $notice['claim_token'] !== null
                || strtotime((string)$notice['available_at']) > time()) {
                throw new RuntimeException('Exact notice preflight failed.');
            }
            $profile = $pdo->prepare('SELECT id,stav_clenstvi,stav_manualni FROM sportovci '
                . 'WHERE jmeno=? AND prijmeni=? AND email=?'
                . ($row['birth_date'] === null ? '' : ' AND narozeni=?')
                . ($reused ? ' AND id=?' : '')
                . ($mysql ? ' FOR UPDATE' : ''));
            $args = [$row['first_name'], $row['last_name'], $row['email']];
            if ($row['birth_date'] !== null) {
                $args[] = $row['birth_date'];
            }
            if ($reused) {
                $args[] = $row['expected_existing_id'];
            }
            $profile->execute($args);
            $matches = $profile->fetchAll(PDO::FETCH_ASSOC);
            if (count($matches) !== 1
                || $matches[0]['stav_clenstvi'] !== ($reused ? 'aktivni' : 'cekajici')
                || (!$reused && (int)$matches[0]['stav_manualni'] !== 1)) {
                throw new RuntimeException('Profile preflight failed.');
            }
            $notice['claim_token'] = bin2hex(random_bytes(16));
            $claimed[] = $notice;
        }
        $claim = $pdo->prepare("UPDATE club_event_notifications SET status='processing',attempts=1,"
            . 'claimed_at=CURRENT_TIMESTAMP,claim_token=?,updated_at=CURRENT_TIMESTAMP '
            . "WHERE id=? AND status='pending' AND attempts=0 AND claim_token IS NULL");
        foreach ($claimed as $notice) {
            $claim->execute([$notice['claim_token'], (int)$notice['id']]);
            if ($claim->rowCount() !== 1) {
                throw new RuntimeException('Notice claim failed.');
            }
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
    $sent = 0;
    $failed = 0;
    foreach ($claimed as $notice) {
        try {
            $accepted = $sender($notice['recipient_email'], $notice['subject_plain'], $notice['body_plain']);
            if ($accepted !== true) {
                clubEventNotificationHold($pdo, $notice, 'transport_rejected: manual review required');
                $failed++;
                continue;
            }
            clubEventNotificationComplete($pdo, (int)$notice['id'], $notice['claim_token'], true);
            $sent++;
        } catch (Throwable $exception) {
            clubEventNotificationHold($pdo, $notice, 'delivery_unknown: manual review required');
            $failed++;
        }
    }
    return ['ok' => $sent === 4 && $failed === 0, 'targeted_count' => count($claimed),
        'sent_count' => $sent, 'failed_count' => $failed];
}

if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    try {
        newMemberImportMain();
    } catch (Throwable $e) {
        fwrite(STDERR, "Import stopped: " . get_class($e) . "\n");
        exit(1);
    }
}
