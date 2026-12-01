<?php

declare(strict_types=1);

require_once __DIR__ . '/club_program.php';

final class ClubExternalPaymentException extends DomainException
{
}

/** Financial confirmation is independent of the shop order lifecycle. */
function clubExternalPaymentActor(PDO $pdo, int $actorId): void
{
    if (!$pdo->inTransaction() || $actorId < 1) {
        throw new ClubExternalPaymentException('Potvrzení platby vyžaduje přihlášeného správce a transakci.');
    }
    $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $trainer = $pdo->prepare('SELECT id FROM treneri WHERE id=? AND aktivni=1' . $lock);
    $trainer->execute([$actorId]);
    if (!$trainer->fetchColumn()) {
        throw new ClubExternalPaymentException('Správce nemá aktivní účet.');
    }
    $position = $pdo->prepare("SELECT trainer_id FROM staff_user_positions WHERE trainer_id=? AND position_code='finance_manager'" . $lock);
    $position->execute([$actorId]);
    if ($position->fetchColumn()) {
        return;
    }
    $super = $pdo->prepare('SELECT trainer_id FROM staff_superadmins WHERE trainer_id=?' . $lock);
    $super->execute([$actorId]);
    if (!$super->fetchColumn()) {
        throw new ClubExternalPaymentException('Potvrzení externí platby vyžaduje finančního správce.');
    }
}

/** @return array{id:int,created:bool,status:string} */
function clubExternalPaymentSave(
    PDO $pdo,
    int $actorId,
    int $offerId,
    int $sportovecId,
    string $action,
    string $validFrom,
    string $validTo,
    string $reference,
    string $note
): array {
    $reference = trim($reference);
    $note = trim($note);
    if ($offerId < 1 || $sportovecId < 1 || !in_array($action, ['confirm', 'revoke'], true)
        || mb_strlen($reference) > 120 || mb_strlen($note) > 1000
        || ($action === 'confirm' && $reference === '' && $note === '')) {
        throw new InvalidArgumentException('Vyberte sportovce, nabídku, akci a alespoň referenci nebo poznámku k platbě.');
    }
    if ($pdo->inTransaction()) {
        throw new LogicException('Zápis externí platby vyžaduje vlastní transakci.');
    }
    $pdo->beginTransaction();
    try {
        clubExternalPaymentActor($pdo, $actorId);
        $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        $offerQuery = $pdo->prepare('SELECT * FROM club_program_offers WHERE id=?' . $lock);
        $offerQuery->execute([$offerId]);
        $offer = $offerQuery->fetch(PDO::FETCH_ASSOC);
        if (!$offer || (string) $offer['status'] !== 'active') {
            throw new ClubExternalPaymentException('Nabídka není aktivní.');
        }
        $person = $pdo->prepare('SELECT id FROM sportovci WHERE id=?' . $lock);
        $person->execute([$sportovecId]);
        if (!$person->fetchColumn()) {
            throw new ClubExternalPaymentException('Sportovec neexistuje.');
        }
        $enrollmentQuery = $pdo->prepare("SELECT * FROM club_program_enrollments WHERE offer_id=? AND sportovec_id=? AND status='active'" . $lock);
        $enrollmentQuery->execute([$offerId, $sportovecId]);
        $enrollment = $enrollmentQuery->fetch(PDO::FETCH_ASSOC);
        $created = false;
        if (!$enrollment) {
            if ($action !== 'confirm') {
                throw new ClubExternalPaymentException('Aktivní účast pro tuto nabídku neexistuje.');
            }
            $from = DateTimeImmutable::createFromFormat('!Y-m-d', $validFrom);
            $to = DateTimeImmutable::createFromFormat('!Y-m-d', $validTo);
            if (!$from || !$to || $from->format('Y-m-d') !== $validFrom || $to->format('Y-m-d') !== $validTo
                || $validFrom < (string) $offer['starts_on'] || $validTo > (string) $offer['ends_on'] || $validFrom > $validTo) {
                throw new ClubExternalPaymentException('Platnost účasti musí ležet v období nabídky.');
            }
            $teams = clubProgramPhysicalTeamIds($pdo, $offer);
            if ($teams === []) {
                throw new ClubExternalPaymentException('Nabídka nemá cílovou soupisku.');
            }
            $placeholders = implode(',', array_fill(0, count($teams), '?'));
            $roster = $pdo->prepare("SELECT id FROM club_roster_members WHERE sportovec_id=? AND team_id IN ($placeholders) "
                . "AND status='active' AND valid_from<=? AND (valid_to IS NULL OR valid_to>=?) LIMIT 1" . $lock);
            $roster->execute(array_merge([$sportovecId], $teams, [$validFrom, $validTo]));
            if (!$roster->fetchColumn()) {
                throw new ClubExternalPaymentException('Chybí aktivní soupiska pokrývající celou platnost účasti.');
            }
            if ($offer['capacity'] !== null) {
                $capacity = clubProgramOfferCapacityState($pdo, $offer, null, true, $sportovecId);
                if ((int) $capacity['occupied_count'] >= (int) $offer['capacity']
                    && !clubProgramPersonOccupiesSharedCapacity($pdo, $offer, $sportovecId, true)) {
                    throw new ClubExternalPaymentException('Kapacita nabídky je vyčerpaná.');
                }
            }
            $pdo->prepare("INSERT INTO club_program_enrollments(offer_id,sportovec_id,account_id,source_order_item_id,status,active_token,"
                . "valid_from,valid_to,activated_at) VALUES (?,?,NULL,NULL,'active','active',?,?,CURRENT_TIMESTAMP)")
                ->execute([$offerId, $sportovecId, $validFrom, $validTo]);
            $enrollmentId = (int) $pdo->lastInsertId();
            $created = true;
            $pdo->prepare("INSERT INTO club_program_enrollment_events(offer_id,enrollment_id,actor_type,actor_id,action,payload_json) "
                . "VALUES (?,?,'trainer',?,'external_activate',?)")
                ->execute([$offerId, $enrollmentId, $actorId, json_encode([
                    'sportovec_id' => $sportovecId, 'valid_from' => $validFrom, 'valid_to' => $validTo,
                    'source' => 'existing_roster',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            $enrollmentQuery->execute([$offerId, $sportovecId]);
            $enrollment = $enrollmentQuery->fetch(PDO::FETCH_ASSOC);
        }
        $enrollmentId = (int) $enrollment['id'];
        $before = [
            'status' => (string) $enrollment['external_payment_status'],
            'confirmed_at' => $enrollment['external_payment_confirmed_at'],
            'confirmed_by_trainer_id' => $enrollment['external_payment_confirmed_by_trainer_id'],
            'reference' => $enrollment['external_payment_reference'],
            'note' => $enrollment['external_payment_note'],
        ];
        if ($action === 'revoke' && $before['status'] !== 'confirmed') {
            throw new ClubExternalPaymentException('Externí platba není potvrzená.');
        }
        if ($action === 'revoke' && $note === '') {
            throw new InvalidArgumentException('Při zrušení potvrzení uveďte důvod.');
        }
        $status = $action === 'confirm' ? 'confirmed' : 'revoked';
        if ($action === 'confirm') {
            $pdo->prepare("UPDATE club_program_enrollments SET external_payment_status='confirmed',"
                . 'external_payment_confirmed_at=CURRENT_TIMESTAMP,external_payment_confirmed_by_trainer_id=?, '
                . 'external_payment_reference=?,external_payment_note=? WHERE id=?')
                ->execute([$actorId, $reference ?: null, $note ?: null, $enrollmentId]);
        } else {
            $pdo->prepare("UPDATE club_program_enrollments SET external_payment_status='revoked' WHERE id=?")
                ->execute([$enrollmentId]);
        }
        $pdo->prepare("INSERT INTO club_program_enrollment_events(offer_id,enrollment_id,actor_type,actor_id,action,payload_json) "
            . "VALUES (?,?,'trainer',?,?,?)")
            ->execute([$offerId, $enrollmentId, $actorId, $action === 'confirm' ? 'external_payment_confirm' : 'external_payment_revoke',
                json_encode(['before' => $before, 'after_status' => $status, 'reference' => $reference ?: null,
                    'note' => $note, 'created_enrollment' => $created], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
        $pdo->commit();
        return ['id' => $enrollmentId, 'created' => $created, 'status' => $status];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}
