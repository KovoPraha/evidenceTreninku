<?php

declare(strict_types=1);

require_once __DIR__.'/booking_notification.php';

final class ClubEventNotificationException extends RuntimeException
{
}

function clubEventNotificationEnqueuePromotion(PDO $pdo, int $registrationId, int $registrationEventId): int
{
    if (!$pdo->inTransaction() || $registrationId < 1 || $registrationEventId < 1) {
        throw new LogicException('Oznámení o povýšení vyžaduje aktivní registrační transakci.');
    }
    $statement = $pdo->prepare(
        'SELECT r.id,e.name,vu.email,vu.jmeno,vu.prijmeni,s.jmeno AS child_first_name,'
        . 's.prijmeni AS child_last_name FROM club_event_registrations r '
        . 'JOIN club_events e ON e.id=r.event_id JOIN verejni_uzivatele vu ON vu.id=r.account_id '
        . 'JOIN sportovci s ON s.id=r.sportovec_id JOIN club_event_registration_events re '
        . "ON re.id=? AND re.registration_id=r.id AND re.action='promote_waitlist' "
        . "WHERE r.id=? AND r.status='confirmed'"
    );
    $statement->execute([$registrationEventId, $registrationId]);
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$row || !filter_var((string)$row['email'], FILTER_VALIDATE_EMAIL)) {
        throw new ClubEventNotificationException('Povýšenou přihlášku nelze zařadit k oznámení.');
    }
    $recipientName = trim((string)$row['jmeno'] . ' ' . (string)$row['prijmeni']);
    $childName = trim((string)$row['child_first_name'] . ' ' . (string)$row['child_last_name']);
    $subject = 'Uvolnilo se místo: ' . (string)$row['name'];
    $body = "Dobrý den" . ($recipientName !== '' ? ' ' . $recipientName : '') . ",\n\n"
        . "pro " . $childName . " se uvolnilo místo na akci „" . (string)$row['name']
    . "“. "
        . "Přihláška byla automaticky potvrzena.\n\nKlub KOVO Praha";
    try {
        $insert = $pdo->prepare(
            'INSERT INTO club_event_notifications '
            . ('(registration_id,registration_event_id,notification_type,recipient_email,recipient_name,' .
    'subject_plain,body_plain) ')
            . "VALUES (?,?,'waitlist_promoted',?,?,?,?)"
        );
        $insert->execute([
            $registrationId, $registrationEventId, (string)$row['email'], $recipientName,
     $subject, $body,
        ]);
        return (int)$pdo->lastInsertId();
    } catch (PDOException $exception) {
        if ((string)$exception->getCode() !== '23000') {
            throw $exception;
        }
        $existing = $pdo->prepare(
            ("SELECT id FROM club_event_notifications WHERE registration_event_id=? AND " .
    "notification_type='waitlist_promoted'")
        );
        $existing->execute([$registrationEventId]);
        $id = (int)$existing->fetchColumn();
        if ($id < 1) {
            throw $exception;
        }
        return $id;
    }
}

/** @return array<string,mixed>|null */
function clubEventNotificationClaim(PDO $pdo, bool $staffOnly = false, bool $shopOnly = false): ?array
{
    require_once __DIR__ . "/notification_claim_retry.php";
    return notificationClaimWithRetry($pdo, static fn (): ?array => clubEventNotificationClaimAttempt(
        $pdo,
        $staffOnly,
        $shopOnly
    ));
}

function clubEventNotificationClaimAttempt(PDO $pdo, bool $staffOnly = false, bool $shopOnly = false): ?array
{
    $pdo->beginTransaction();
    try {
        $mysql = (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $staleExpression = $mysql
            ? 'CURRENT_TIMESTAMP - INTERVAL 15 MINUTE'
            : "datetime('now','-15 minutes')";
        $scope = $staffOnly ? " AND notification_type='staff_action'" : '';
        if ($shopOnly) {
            $scope .= ((" AND order_id IN (SELECT order_id FROM shop_order_documents) AND (notification_type LIKE " .
    "'shop_refund_paid:%' OR ") .
    "notification_type IN " .
    ("('shop_order_placed','shop_guest_order_placed','shop_quick_program_order_placed'," .
    "'shop_payment_received','shop_order_cancelled','shop_order_refunded','shop_invoice_issued'," .
    "'shop_correction_issued','shop_order_ready','shop_ppl_dispatched','shop_packeta_dispatched'))"))
            ;
        }
        // An abandoned claim may already have reached the transport. Never resend it automatically.
        $pdo->exec(('UPDATE club_event_notifications SET status=\'failed\',claim_token=NULL,last_error=\'delivery_unknown: s'
 . 'právce musí ověřit doručení před ručním opakováním.\',updated_at=CURRENT_TIMESTAMP WHERE status=\'proc'
 . 'essing\' AND claimed_at<').$staleExpression . $scope);
        $sql = "SELECT * FROM club_event_notifications WHERE status='pending' AND available_at<=CURRENT_TIMESTAMP" . $scope
     . ' ORDER BY id LIMIT 1';
        if ($mysql) {
            $sql .= ' FOR UPDATE';
        }
        $row = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $pdo->commit();
            return null;
        }
        $token = bin2hex(random_bytes(16));
        $update = $pdo->prepare(
            "UPDATE club_event_notifications SET status='processing',attempts=attempts+1,"
            . 'claimed_at=CURRENT_TIMESTAMP,claim_token=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'
        );
        $update->execute([$token, (int)$row['id']]);
        $pdo->commit();
        $row['claim_token'] = $token;
        $row['attempts'] = (int)$row['attempts'] + 1;
        return $row;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function clubEventNotificationComplete(PDO $pdo, int $id, string $token, bool $sent, ?string $error = null): void
{
    if ($id < 1 || preg_match('/^[a-f0-9]{32}$/D', $token) !== 1) {
        throw new InvalidArgumentException('Neplatné převzetí oznámení.');
    }
    if ($sent) {
        $statement = $pdo->prepare(
            "UPDATE club_event_notifications SET status='sent',sent_at=CURRENT_TIMESTAMP,"
            . 'claim_token=NULL,last_error=NULL,updated_at=CURRENT_TIMESTAMP '
            . "WHERE id=? AND status='processing' AND claim_token=?"
        );
        $statement->execute([$id, $token]);
    } else {
        $attempts = $pdo->prepare('SELECT attempts FROM club_event_notifications WHERE id=? AND claim_token=?');
        $attempts->execute([$id, $token]);
        $attempt = (int)$attempts->fetchColumn();
        $terminal = $attempt >= 5;
        $delay = min(3600, 300 * max(1, $attempt));
        $safeError = mb_substr(trim((string)$error), 0, 500, 'UTF-8');
        $available = (new DateTimeImmutable('now +' . $delay . ' seconds'))->format('Y-m-d H:i:s');
        $statement = $pdo->prepare(
            'UPDATE club_event_notifications SET status=?,available_at=?,claim_token=NULL,last_error=?,'
            . 'updated_at=CURRENT_TIMESTAMP WHERE id=? AND status=\'processing\' AND claim_token=?'
        );
        $statement->execute([$terminal ? 'failed' : 'pending', $available, $safeError, $id,
     $token]);
    }
    if ($statement->rowCount() !== 1) {
        throw new ClubEventNotificationException('Oznámení už nevlastní tento proces.');
    }
}

/** @param callable(string,string,string,array=,?string=):bool $sender */
function clubEventNotificationProcessOne(PDO $pdo, callable $sender, bool $staffOnly = false, bool $shopOnly = false): bool
|string|null
{
    $notification = clubEventNotificationClaim($pdo, $staffOnly, $shopOnly);
    if ($notification === null) {
        return null;
    }
    $attachments = [];
    try {
        if (in_array($notification['notification_type'], ['shop_invoice_issued','shop_correction_issued'], true)) {
            require_once __DIR__.'/shop_document_automation.php';
            $attachments = shopDocumentAttachments($pdo, $notification);
        }
        if (($notification['notification_type'] ?? '') === 'staff_action') {
            require_once __DIR__ . '/staff_notifications.php';
            $invalid = staffNotificationDeliveryInvalidReason($pdo, $notification);
            if ($invalid !== null) {
                $pdo->prepare((("UPDATE club_event_notifications SET status='cancelled',claim_token=NULL,last_error=?," .
    "updated_at=CURRENT_TIMESTAMP WHERE id=? AND ") .
    "status='processing' AND claim_token=?"))
                    ->execute([$invalid, $notification['id'], $notification['claim_token']]);
                return 'cancelled';
            }
        }
        $invalid = bookingNotificationInvalidReason($pdo, $notification);
        if ($invalid !== null) {
            clubEventNotificationHold($pdo, $notification, 'delivery_blocked: '.$invalid
    .'; správce rezervací musí zkontrolovat případ.');
            return false;
        }
        require_once __DIR__ . '/mail_admin_unified.php';
        $bcc = mailAdminBccFor($pdo, 'club', (int)$notification['id']);
        $body = (string)$notification['body_plain'];
        if ($notification['notification_type'] === 'staff_action' && $bcc === null) {
            $body = staffNotificationDirectMailBody($pdo, (int)$notification['id'], $body);
        }
    } catch (Throwable $exception) {
        clubEventNotificationHold(
            $pdo,
            $notification,
            'delivery_validation_unavailable: správce musí ověřit schéma a případ.'
        );
        return false;
    }
    try {
        $sent = $sender((string)$notification['recipient_email'], (string)$notification['subject_plain'], $body, $attachments, $bcc);
        if ($sent) {
            mailAdminBccAccepted($pdo, 'club', (int)$notification['id'], $bcc);
        }
        clubEventNotificationComplete(
            $pdo,
            (int)$notification['id'],
            (string)$notification['claim_token'],
            $sent,
            $sent ? null : 'Transport odmítl zprávu.'
        );
        return $sent;
    } catch (Throwable $exception) {
        clubEventNotificationHold(
            $pdo,
            $notification,
            'delivery_unknown: transport nebo uložení výsledku selhalo; správce musí ověřit doručení.'
        );
        return false;
    }
}

function clubEventNotificationMailSender(string $recipient, string $subject, string $body, array $attachments = [], ?string $bcc = null): bool
{
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)
        || preg_match('/[\r\n]/', $recipient . $subject) === 1
    ) {
        throw new ClubEventNotificationException('Oznámení obsahuje neplatnou e-mailovou hlavičku.');
    }
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    require_once __DIR__ . '/mail_admin_unified.php';
    $bccHeader = mailAdminBccHeader($bcc);
    if ($attachments !== []) {
        $mime = clubEventNotificationMime($body, $attachments);
        return mail($recipient, $encodedSubject, $mime['body'], $mime['headers'] . $bccHeader);
    }
    return mail($recipient, $encodedSubject, $body, "Content-Type: text/plain; charset=UTF-8\r\n" . $bccHeader);
}

/** Bounded, server-generated PDF attachments only; never a caller-supplied path or MIME header. */
function clubEventNotificationMime(string $body, array $attachments): array
{
    if (count($attachments) > 2) {
        throw new InvalidArgumentException('Příliš mnoho příloh.');
    }
    $boundary = 'kis_'.bin2hex(random_bytes(24));
    $message = '--'.$boundary."\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".
    chunk_split(base64_encode($body));
    foreach ($attachments as $file) {
        if (!preg_match('/^doklad-[0-9]+\.pdf$/D', (string)$file['name']) || !is_string($file['bytes'])
            || !str_starts_with($file['bytes'], '%PDF-') || strlen($file['bytes']) > 10000000) {
            throw new InvalidArgumentException('Neplatná PDF příloha.');
        }
        $message .= '--'.$boundary."\r\nContent-Type: application/pdf\r\nContent-Disposition: attachment; filename=\"".$file
    ['name']."\"\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($file['bytes']));
    }
    return ['headers' => "MIME-Version: 1.0\r\nContent-Type: multipart/mixed; boundary=\"".$boundary."\"\r\n", 'body' =>
    $message.'--'.$boundary."--\r\n"];
}

/** @return array{pending:int,processing:int,failed:int,sent:int,cancelled:int} */
function clubEventNotificationAdminSummary(PDO $pdo): array
{
    $summary = ['pending' => 0, 'processing' => 0, 'failed' => 0, 'sent' => 0, 'cancelled' => 0];
    foreach ($pdo->query(
        'SELECT status,COUNT(*) AS total FROM club_event_notifications GROUP BY status'
    )->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if (array_key_exists((string)$row['status'], $summary)) {
            $summary[(string)$row['status']] = (int)$row['total'];
        }
    }
    return $summary;
}

/** @return list<array<string,mixed>> */
function clubEventNotificationAdminList(PDO $pdo, string $status = '', int $limit = 100): array
{
    if (!in_array($status, ['', 'pending', 'processing', 'failed', 'sent', 'cancelled'], true)) {
        throw new InvalidArgumentException('Neplatný filtr stavu oznámení.');
    }
    $limit = max(1, min(500, $limit));
    $sql = ('SELECT n.*,(SELECT action FROM club_event_notification_events ne WHERE ne.notification_id=n.id ORDER'
 . ' BY ne.id DESC LIMIT 1) AS last_action,')
        . ('(SELECT attempts_before FROM club_event_notification_events ne WHERE ne.notification_id=n.id ORDER B'
 . 'Y ne.id DESC LIMIT 1) AS last_action_attempts,')
        . ('(SELECT reason FROM club_event_notification_events ne WHERE ne.notification_id=n.id ORDER BY ' .
    'ne.id DESC LIMIT 1) AS last_action_reason,')
        . ('(SELECT actor_trainer_id FROM club_event_notification_events ne WHERE ne.notification_id=n.id ORDER '
 . 'BY ne.id DESC LIMIT 1) AS last_action_actor,')
        . 'e.name AS event_name,s.jmeno AS child_first_name,'
        . 's.prijmeni AS child_last_name,o.public_code AS order_public_code '
        . 'FROM club_event_notifications n '
        . 'LEFT JOIN club_event_registrations r ON r.id=n.registration_id '
        . 'LEFT JOIN club_events e ON e.id=r.event_id '
        . 'LEFT JOIN sportovci s ON s.id=r.sportovec_id '
        . 'LEFT JOIN shop_orders o ON o.id=n.order_id ';
    $parameters = [];
    if ($status !== '') {
        $sql .= 'WHERE n.status=? ';
        $parameters[] = $status;
    } else {
        $sql .= "WHERE n.status<>'sent' ";
    }
    $sql .= 'ORDER BY CASE n.status WHEN \'failed\' THEN 0 WHEN \'processing\' THEN 1 ELSE 2 END,'
        . 'n.available_at,n.id LIMIT ' . $limit;
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array<string,mixed> */
function clubEventNotificationAdminPreview(PDO $pdo, int $notificationId): array
{
    if ($notificationId < 1) {
        throw new InvalidArgumentException('Neplatné oznámení pro náhled.');
    }
    require_once __DIR__.'/shop_system_email.php';
    $templateColumns = shopSystemEmailTableExists($pdo, 'shop_system_email_templates')
        ? 'system_template_key,system_template_version,'
        : 'NULL AS system_template_key,NULL AS system_template_version,';
    $statement = $pdo->prepare(
        'SELECT id,notification_type,recipient_email,subject_plain,body_plain,status,attempts,'
        . $templateColumns . 'available_at,sent_at,last_error FROM club_event_notifications WHERE id=?'
    );
    $statement->execute([$notificationId]);
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        throw new ClubEventNotificationException('Oznámení pro náhled nebylo nalezeno.');
    }
    return $row;
}

/** @return array{id:int,status:string,changed:bool} */
function clubEventNotificationAdminRetry(
    PDO $pdo,
    int $notificationId,
    int $actorTrainerId,
    string $reason,
    bool $confirmed
): array {
    $reason = trim($reason);
    if ($notificationId < 1 || $actorTrainerId < 1 || $reason === '' || !$confirmed) {
        throw new InvalidArgumentException(
            'Ruční opakování vyžaduje oznámení, administrátora, důvod a výslovné potvrzení.'
        );
    }
    if (mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Důvod smí mít nejvýše 1000 znaků.');
    }
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT * FROM club_event_notifications WHERE id=?';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$notificationId]);
        $notification = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$notification) {
            throw new ClubEventNotificationException('Oznámení nebylo nalezeno.');
        }
        if ($notification['status'] === 'sent') {
            throw new ClubEventNotificationException('Odeslané oznámení nelze znovu zařadit bez nového případu.');
        }
        if ($notification['status'] === 'processing') {
            throw new ClubEventNotificationException(
                'Oznámení právě vlastní worker. Vyčkejte alespoň 15 minut nebo ověřte jeho stav.'
            );
        }
        if (bookingNotificationInvalidReason($pdo, $notification) !== null) {
            throw new ClubEventNotificationException(
                'Příjemce nebo případ již není platný. Vyřešte kontakt či osobní předání v provozním přehledu.'
            );
        }
        $alreadyReady = $notification['status'] === 'pending'
            && (int)$notification['attempts'] === 0
            && new DateTimeImmutable((string)$notification['available_at']) <= new DateTimeImmutable('now');
        if ($alreadyReady) {
            $pdo->commit();
            return ['id' => $notificationId, 'status' => 'pending', 'changed' => false];
        }
        $pdo->prepare(
            "UPDATE club_event_notifications SET status='pending',attempts=0,available_at=CURRENT_TIMESTAMP,"
            . 'claimed_at=NULL,claim_token=NULL,last_error=NULL,updated_at=CURRENT_TIMESTAMP WHERE id=?'
        )->execute([$notificationId]);
        $audit = $pdo->prepare(
            'INSERT INTO club_event_notification_events '
            . '(notification_id,actor_trainer_id,action,from_status,attempts_before,reason) '
            . "VALUES (?,?,'manual_retry',?,?,?)"
        );
        $audit->execute([
            $notificationId,
            $actorTrainerId,
            (string)$notification['status'],
            (int)$notification['attempts'],
            $reason,
        ]);
        $pdo->commit();
        return ['id' => $notificationId, 'status' => 'pending', 'changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException
            || $exception instanceof ClubEventNotificationException
        ) {
            throw $exception;
        }
        throw new ClubEventNotificationException(
            'Ruční opakování selhalo bez částečného zápisu.',
            0,
            $exception
        );
    }
}

/** Hold ambiguous delivery for investigation; automatic retries are only for an explicit transport rejection. */
function clubEventNotificationHold(PDO $pdo, array $row, string $reason): void
{
    $q = $pdo->prepare(('UPDATE club_event_notifications SET status=\'failed\',claim_token=NULL,last_error=?,updated_at=CURRENT'
 . '_TIMESTAMP WHERE id=? AND status=\'processing\' AND claim_token=?'));
    $q->execute([$reason,(int)$row['id'],(string)$row['claim_token']]);
    if ($q->rowCount() !== 1) {
        throw new ClubEventNotificationException('Oznámení již vlastní jiný proces.');
    }
}

/** Records personal contact / verified delivery without pretending that the mail transport sent anything. */
function clubEventNotificationResolveManually(
    PDO $pdo,
    int $id,
    int $actor,
    string $reason,
    bool $confirmed
): array {
    $reason = trim($reason);
    if ($id < 1 || $actor < 1 || !$confirmed || $reason === '' || mb_strlen($reason) > 1000) {
        throw new InvalidArgumentException('Uveďte způsob ověření či osobního předání a výslovně potvrďte vyřízení.');
    }
    $pdo->beginTransaction();
    try {
        $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        $q = $pdo->prepare('SELECT id FROM treneri WHERE id=? AND aktivni=1'.$lock);
        $q->execute([$actor]);
        if (!$q->fetchColumn()) {
            throw new ClubEventNotificationException('Vyřízení vyžaduje aktivní oprávnění obsluhy objednávek.');
        }
        $q = $pdo->prepare("SELECT trainer_id FROM staff_user_positions WHERE trainer_id=? AND position_code='order_operator'"
    .$lock);
        $q->execute([$actor]);
        if (!$q->fetchColumn()) {
            $q = $pdo->prepare('SELECT trainer_id FROM staff_superadmins WHERE trainer_id=?'
    .$lock);
            $q->execute([$actor]);
            if (!$q->fetchColumn()) {
                throw new ClubEventNotificationException('Vyřízení vyžaduje aktivní oprávnění obsluhy objednávek.');
            }
        }
        $q = $pdo->prepare('SELECT status,attempts,last_error FROM club_event_notifications WHERE id=?'
    .$lock);
        $q->execute([$id]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        if (!$row || $row['status'] !== 'failed' || !preg_match(
            '/^(manual_contact_required|delivery_blocked|delivery_unknown):/',
            (string)$row['last_error']
        )) {
            throw new ClubEventNotificationException(
                'Tento výsledek nelze vyřídit osobním předáním. Nejprve ověřte chybu fronty.'
            );
        }
        $q = $pdo->prepare(
            ('SELECT action,attempts_before FROM club_event_notification_events WHERE notification_id=? ' .
    'ORDER BY id DESC LIMIT 1')
        );
        $q->execute([$id]);
        $last = $q->fetch(PDO::FETCH_ASSOC);
        if ($last && $last['action'] === 'manual_contact_resolved' && (int)$last['attempts_before'] === (int)$row['attempts'
    ]) {
            $pdo->commit();
            return ['changed' => false];
        }
        $pdo->prepare(('INSERT INTO club_event_notification_events(notification_id,actor_trainer_id,action,from_status,attem'
 . 'pts_before,reason) VALUES(?,?,\'manual_contact_resolved\',\'failed\',?,?)'))
            ->execute([$id,$actor,(int)$row['attempts'],$reason]);
        $pdo->commit();
        return ['changed' => true];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $error;
    }
}
