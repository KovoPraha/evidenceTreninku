<?php

declare(strict_types=1);

require_once __DIR__ . '/public_profile.php';
require_once __DIR__ . '/venue_operations.php';
require_once __DIR__ . '/individual_lesson_context.php';
require_once __DIR__ . '/club_finance.php';

final class PublicVelodromeException extends RuntimeException
{
}

function publicVelodromeCzkToMinor(string $value): int
{
    $value = trim(str_replace([' ',chr(194).chr(160),','], ['','','.'], $value));
    if (preg_match('/^[0-9]{1,7}(?:\.[0-9]{1,2})?$/D', $value) !== 1) {
        throw new InvalidArgumentException('Cena musí být částka v Kč, například 250 nebo 250,50.');
    }
    [$whole,$fraction] = array_pad(explode('.', $value, 2), 2, '');
    $minor = ((int)$whole * 100) + (int)str_pad($fraction, 2, '0');
    if ($minor > 100000000) {
        throw new InvalidArgumentException('Cena je příliš vysoká.');
    }
    return$minor;
}

/** @return array{id:int,created:bool} */
function publicVelodromeCreateSlot(
    PDO $pdo,
    int $actorTrainerId,
    string $date,
    string $startsAt,
    string $endsAt,
    int $capacity,
    bool $exclusive,
    int $priceMinor,
    string $reason = 'Vypsání veřejného termínu velodromu.',
    string $name = 'Veřejná hodina velodromu'
): array {
    $start = DateTimeImmutable::createFromFormat('!Y-m-d H:i', trim($date) . ' ' . trim($startsAt));
    $end = DateTimeImmutable::createFromFormat('!Y-m-d H:i', trim($date) . ' ' . trim($endsAt));
    if ($actorTrainerId < 1 || !$start || !$end || $end <= $start || $start <= new DateTimeImmutable('now')
        || $capacity < 1 || $capacity > 1000 || $priceMinor < 0 || $priceMinor > 100000000
        || trim($name) === '' || mb_strlen(trim($name), 'UTF-8') > 255 || preg_match('/[<>]/u', $name) === 1
    ) {
        throw new InvalidArgumentException('Termín, kapacita nebo cena nejsou platné.');
    }
    $pdo->beginTransaction();
    try {
        $result = publicVelodromeCreateSlotInTransaction($pdo, $actorTrainerId, $start, $end, $capacity, $exclusive, $priceMinor, $reason, trim($name));
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw $exception;
        }
        throw new PublicVelodromeException('Termín se nepodařilo vytvořit bez částečné změny.', 0, $exception);
    }
}

/** @return array{id:int,created:bool} */
function publicVelodromeCreateSlotInTransaction(
    PDO $pdo,
    int $actorTrainerId,
    DateTimeImmutable $start,
    DateTimeImmutable $end,
    int $capacity,
    bool $exclusive,
    int $priceMinor,
    string $reason,
    string $name
): array {
    if (!$pdo->inTransaction()) {
        throw new LogicException('Založení termínu vyžaduje otevřenou transakci.');
    }
    $actor = $pdo->prepare("SELECT id FROM treneri WHERE id=? AND aktivni=1");
    $actor->execute([$actorTrainerId]);
    if (!$actor->fetchColumn()) {
        throw new PublicVelodromeException('Aktivní administrátor nebyl nalezen.');
    }
    $placeSql = "SELECT id FROM sportovist WHERE kod='velodrom' AND je_verejne=1 AND aktivni=1";
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $placeSql .= ' FOR UPDATE';
    }
    $sportovisteId = (int)$pdo->query($placeSql)->fetchColumn();
    if ($sportovisteId < 1) {
        throw new PublicVelodromeException('Aktivní veřejný velodrom nebyl nalezen.');
    }
    $overlap = $pdo->prepare("SELECT id FROM individualni_lekce WHERE sportoviste_id=? AND datum=? AND stav='aktivni' AND cas_od<? AND cas_do>? LIMIT 1");
    $overlap->execute([$sportovisteId,$start->format('Y-m-d'),$end->format('H:i:s'),$start->format('H:i:s')]);
    if ($overlap->fetchColumn()) {
        throw new PublicVelodromeException('Termín '.$start->format('d. m. Y H:i').' se překrývá s jinou aktivní lekcí velodromu.');
    }
    $hasContext = individualLessonContextAvailable($pdo);
    $insert = $pdo->prepare('INSERT INTO individualni_lekce' .
' (trener_id,sportoviste_id,datum,cas_od,cas_do,slot_delka_min,typ,nazev,popis,cena_kc,max_osob,vyjimka_3_dny,stav,public_exclusive_booking'.($hasContext ?
',booking_context' : '').") VALUES (?,?,?,?,?,?,'zelena',?,?,?, ?,1,'aktivni',?".($hasContext ? ',?' : '').')');
    $minutes = max(1, (int)(($end->getTimestamp() - $start->getTimestamp()) / 60));
    $insert->execute([$actorTrainerId,$sportovisteId,$start->format('Y-m-d'),$start->format('H:i:s'),$end->format('H:i:s'),$minutes,$name,
$exclusive ? 'Výhradní rezervace celého slotu.' : 'Veřejná rezervace místa ve slotu.',number_format($priceMinor / 100, 2, '.', ''),$exclusive ? 1 : $capacity,
$exclusive ? 1 : 0,...($hasContext ? [INDIVIDUAL_LESSON_CONTEXT_VELODROME] : [])]);
    $id = (int)$pdo->lastInsertId();
    venueOperationAudit($pdo, 'lesson', $id, $actorTrainerId, 'create', $reason, ['date' => $start->format('Y-m-d'),'starts_at' => $start->format('H:i'),
'ends_at' => $end->format('H:i'),'capacity' => $exclusive ? 1 : $capacity,'exclusive' => $exclusive,'price_minor' => $priceMinor]);
    return['id' => $id,'created' => true];
}

/** @param list<int> $weekdays @return array{created:int,ids:list<int>} */
function publicVelodromeCreateRecurringSlots(
    PDO $pdo,
    int $actorTrainerId,
    string $from,
    string $to,
    array $weekdays,
    string $startsAt,
    string $endsAt,
    int $capacity,
    bool $exclusive,
    int $priceMinor,
    string $name,
    string $reason,
    bool $confirmed
): array {
    $startDate = DateTimeImmutable::createFromFormat('!Y-m-d', trim($from));
    $endDate = DateTimeImmutable::createFromFormat('!Y-m-d', trim($to));
    $days = array_values(array_unique(array_map('intval', $weekdays)));
    sort($days);
    $name = trim($name);
    if (!$confirmed || $actorTrainerId < 1 || !$startDate || !$endDate || $startDate->format('Y-m-d') !== trim($from) || $endDate->format('Y-m-d') !== trim($to) ||
$startDate > $endDate || $startDate->diff($endDate)->days > 366 || $days === [] || array_diff($days, [1,2,3,4,5,6,7]) !== [] || $name === '' || mb_strlen(
    $name,
    'UTF-8'
) > 255 || preg_match('/[<>]/u', $name) === 1 || trim($reason) === '' || mb_strlen(trim($reason), 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Série vyžaduje platný název, období do jednoho roku, dny, důvod a potvrzení.');
    }
    $slots = [];
    for ($date = $startDate;$date <= $endDate;$date = $date->modify('+1 day')) {
        if (!in_array((int)$date->format('N'), $days, true)) {
            continue;
        }$slotStart = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date->format('Y-m-d').' '.trim($startsAt));
        $slotEnd = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date->format('Y-m-d').' '.trim($endsAt));
        if (!$slotStart || !$slotEnd || $slotEnd <= $slotStart || $slotStart <= new DateTimeImmutable('now')) {
            throw new InvalidArgumentException('Čas série nebo některý její termín není platný.');
        }$slots[] = [$slotStart,$slotEnd];
    }
    if ($slots === [] || count($slots) > 110) {
        throw new InvalidArgumentException('Série nevytváří žádný termín nebo je příliš dlouhá.');
    }
    if ($capacity < 1 || $capacity > 1000 || $priceMinor < 0 || $priceMinor > 100000000) {
        throw new InvalidArgumentException('Kapacita nebo cena série není platná.');
    }
    $pdo->beginTransaction();
    try {
        $ids = [];
        foreach ($slots as [$slotStart,$slotEnd]) {
            $ids[] = publicVelodromeCreateSlotInTransaction($pdo, $actorTrainerId, $slotStart, $slotEnd, $capacity, $exclusive, $priceMinor, trim($reason), $name)['id'];
        }$pdo->commit();
        return['created' => count($ids),'ids' => $ids];
    } catch (Throwable$exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw$exception;
        }throw new PublicVelodromeException('Sérii termínů se nepodařilo vytvořit bez částečné změny.', 0, $exception);
    }
}

/** @return array{id:int,changed:bool} */
function publicVelodromeUpdateSlot(
    PDO $pdo,
    int $slotId,
    int $actorTrainerId,
    string $date,
    string $startsAt,
    string $endsAt,
    int $capacity,
    bool $exclusive,
    int $priceMinor,
    string $reason,
    bool $confirmed
): array {
    $reason = trim($reason);
    $start = DateTimeImmutable::createFromFormat('!Y-m-d H:i', trim($date) . ' ' . trim($startsAt));
    $end = DateTimeImmutable::createFromFormat('!Y-m-d H:i', trim($date) . ' ' . trim($endsAt));
    if ($slotId < 1 || $actorTrainerId < 1 || !$start || !$end || $end <= $start
        || $start <= new DateTimeImmutable('now') || $capacity < 1 || $capacity > 1000
        || $priceMinor < 0 || $priceMinor > 100000000 || $reason === '' || !$confirmed
        || mb_strlen($reason, 'UTF-8') > 1000
    ) {
        throw new InvalidArgumentException('Úprava termínu vyžaduje platné údaje, důvod a výslovné potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        $sql = "SELECT il.*,s.kod FROM individualni_lekce il JOIN sportovist s ON s.id=il.sportoviste_id WHERE il.id=? AND ".$context;
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$slotId]);
        $slot = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$slot || (string)$slot['kod'] !== 'velodrom' || (string)$slot['stav'] !== 'aktivni') {
            throw new PublicVelodromeException('Aktivní termín velodromu nebyl nalezen.');
        }
        $count = $pdo->prepare("SELECT COUNT(*) FROM verejne_rezervace WHERE lekce_id=? AND stav IN ('ceka','potvrzena')");
        $count->execute([$slotId]);
        $reserved = (int)$count->fetchColumn();
        $effectiveCapacity = $exclusive ? 1 : $capacity;
        if ($reserved > $effectiveCapacity) {
            throw new PublicVelodromeException('Kapacitu nelze snížit pod počet aktivních rezervací.');
        }
        $scheduleChanged = (string)$slot['datum'] !== $start->format('Y-m-d') || substr(
            (string)$slot['cas_od'],
            0,
            5
        ) !== $start->format('H:i') || substr((string)$slot['cas_do'], 0, 5) !== $end->format('H:i');
        $commercialChanged = (int)$slot['public_exclusive_booking'] !== ($exclusive ? 1 : 0) || (int)round((float)$slot['cena_kc'] * 100) !== $priceMinor;
        if ($reserved > 0 && ($scheduleChanged || $commercialChanged)) {
            throw new PublicVelodromeException('Termín s aktivní rezervací nelze přesunout ani změnit jeho cenu nebo režim. Nejprve vyřešte rezervace.');
        }
        $minutes = max(1, (int)(($end->getTimestamp() - $start->getTimestamp()) / 60));
        $pdo->prepare('UPDATE individualni_lekce SET datum=?,cas_od=?,cas_do=?,slot_delka_min=?,cena_kc=?,max_osob=?,public_exclusive_booking=? WHERE' .
' id=?')->execute([$start->format('Y-m-d'),$start->format('H:i:s'),$end->format('H:i:s'),$minutes,number_format($priceMinor / 100, 2, '.', ''),$effectiveCapacity,$exclusive ? 1 : 0,$slotId]);
        if (function_exists('venueOperationAudit')) {
            venueOperationAudit($pdo, 'lesson', $slotId, $actorTrainerId, 'update', $reason, ['from' => $slot,'to' => ['date' => $date,'starts_at' => $startsAt,
'ends_at' => $endsAt,'capacity' => $effectiveCapacity,'price_minor' => $priceMinor,'exclusive' => $exclusive]]);
        }
        $pdo->commit();
        return['id' => $slotId,'changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw$exception;
        }throw new PublicVelodromeException('Termín se nepodařilo upravit bez částečné změny.', 0, $exception);
    }
}

/** @return array{id:int,changed:bool} */
function publicVelodromeCloseSlot(PDO $pdo, int $slotId, int $actorTrainerId, string $reason, bool $confirmed): array
{
    $reason = trim($reason);
    if ($slotId < 1 || $actorTrainerId < 1 || $reason === '' || !$confirmed || mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Uzavření termínu vyžaduje důvod a výslovné potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        $sql = "SELECT il.id,il.stav,s.kod FROM individualni_lekce il JOIN sportovist s ON s.id=il.sportoviste_id WHERE il.id=? AND ".$context;
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }$st = $pdo->prepare($sql);
        $st->execute([$slotId]);
        $slot = $st->fetch(PDO::FETCH_ASSOC);
        if (!$slot || (string)$slot['kod'] !== 'velodrom') {
            throw new PublicVelodromeException('Termín velodromu nebyl nalezen.');
        }if ((string)$slot['stav'] === 'zrusena') {
            $pdo->commit();
            return['id' => $slotId,'changed' => false];
        }$count = $pdo->prepare("SELECT COUNT(*) FROM verejne_rezervace WHERE lekce_id=? AND stav IN ('ceka','potvrzena')");
        $count->execute([$slotId]);
        if ((int)$count->fetchColumn() > 0) {
            throw new PublicVelodromeException('Termín má aktivní rezervace. Nejprve je auditovaně zrušte nebo vyřešte přes objednávky.');
        }$pdo->prepare("UPDATE individualni_lekce SET stav='zrusena' WHERE id=?")->execute([$slotId]);
        if (function_exists('venueOperationAudit')) {
            venueOperationAudit($pdo, 'lesson', $slotId, $actorTrainerId, 'close', $reason, ['from_status' => 'aktivni','to_status' => 'zrusena']);
        }$pdo->commit();
        return['id' => $slotId,'changed' => true];
    } catch (Throwable$exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw$exception;
        }throw new PublicVelodromeException('Termín se nepodařilo uzavřít bez částečné změny.', 0, $exception);
    }
}

/** @return array{id:int,changed:bool} */
function publicVelodromeAdminCancelReservation(PDO$pdo, int$reservationId, int$actorTrainerId, string$reason, bool$confirmed): array
{
    $reason = trim($reason);
    if ($reservationId < 1 || $actorTrainerId < 1 || $reason === '' || !$confirmed || mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Storno vyžaduje rezervaci, důvod a výslovné potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        if (function_exists('publicVelodromeShopReservationIsOrderLinked') && publicVelodromeShopReservationIsOrderLinked($pdo, $reservationId)) {
            throw new PublicVelodromeException('Rezervace je součástí objednávky; storno proveďte přes objednávku.');
        }$sql = "SELECT r.*,s.kod FROM verejne_rezervace r JOIN individualni_lekce il ON il.id=r.lekce_id JOIN sportovist s ON s.id=il.sportoviste_id WHERE r.id=?"
            . ' AND ' . individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }$st = $pdo->prepare($sql);
        $st->execute([$reservationId]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        if (!$r || (string)$r['kod'] !== 'velodrom') {
            throw new PublicVelodromeException('Rezervace velodromu nebyla nalezena.');
        }if ((string)$r['stav'] === 'zrusena') {
            $pdo->commit();
            return['id' => $reservationId,'changed' => false];
        }if (!in_array((string)$r['stav'], ['ceka','potvrzena','cekaci_listina'], true)) {
            throw new PublicVelodromeException('Rezervaci v tomto stavu nelze zrušit.');
        }$pdo->prepare("UPDATE verejne_rezervace SET stav='zrusena',active_token=NULL,poznamka_trenera=? WHERE id=?")->execute([$reason,$reservationId]);
        publicVelodromeAudit($pdo, $reservationId, 'trainer', $actorTrainerId, 'admin_cancel', (string)$r['stav'], 'zrusena', $reason);
        $pdo->commit();
        return['id' => $reservationId,'changed' => true];
    } catch (Throwable$exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw$exception;
        }throw new PublicVelodromeException('Rezervaci se nepodařilo zrušit bez částečné změny.', 0, $exception);
    }
}

/** @return list<array<string,mixed>> */
function publicVelodromeAdminSlots(PDO$pdo): array
{
    $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
    return$pdo->query("SELECT il.*,s.nazev AS sportoviste_name,(SELECT COUNT(*) FROM verejne_rezervace r WHERE r.lekce_id=il.id AND r.stav IN ('ceka','potvrzena')) AS" .
" reserved_count FROM individualni_lekce il JOIN sportovist s ON s.id=il.sportoviste_id WHERE s.kod='velodrom' AND ".$context." AND il.datum>=CURRENT_DATE ORDER BY" .
" il.datum,il.cas_od,il.id")->fetchAll(PDO::FETCH_ASSOC);
}

/** @return list<array<string,mixed>> */
function publicVelodromeSlots(PDO $pdo): array
{
    $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
    $statement = $pdo->query(
        "SELECT il.*,s.nazev AS sportoviste_name, "
        . "(SELECT COUNT(*) FROM verejne_rezervace r WHERE r.lekce_id=il.id "
        . "AND r.stav IN ('ceka','potvrzena')) AS reserved_count "
        . 'FROM individualni_lekce il JOIN sportovist s ON s.id=il.sportoviste_id '
        . "WHERE s.kod='velodrom' AND ".$context." AND s.je_verejne=1 AND s.aktivni=1 "
        . "AND il.stav='aktivni' AND il.datum>=CURRENT_DATE ORDER BY il.datum,il.cas_od,il.id"
    );
    $slots = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($slots as &$slot) {
        $capacity = (int)$slot['public_exclusive_booking'] === 1 ? 1 : (int)$slot['max_osob'];
        $slot['effective_capacity'] = $capacity;
        $slot['remaining_capacity'] = max(0, $capacity - (int)$slot['reserved_count']);
    }
    unset($slot);
    return $slots;
}

/** Canonical order payment state takes precedence over the historical paid flag. */
function publicVelodromeReservationPaymentLabel(array $reservation): string
{
    if (!empty($reservation['shop_order_id'])) {
        return match ((string)($reservation['shop_payment_status'] ?? '')) {
            'paid' => 'Zaplaceno',
            'refund_required' => 'Čeká na vrácení platby',
            'refunded' => 'Peníze vráceny',
            'cancelled' => 'Předpis zrušen',
            'pending' => 'Čeká na úhradu',
            default => 'Stav platby ověřte v objednávce',
        };
    }
    if (isset($reservation['cena_kc']) && (float)$reservation['cena_kc'] === 0.0) {
        return 'Bezplatná rezervace';
    }
    return !empty($reservation['zaplaceno']) ? 'Zaplaceno' : 'Čeká na úhradu';
}

/** @return list<array<string,mixed>> */
function publicVelodromeReservationsForAccount(PDO $pdo, int $accountId): array
{
    if ($accountId < 1) {
        return [];
    }
    $shopAvailable = function_exists('publicVelodromeShopAvailable') && publicVelodromeShopAvailable($pdo);
    $shopSelect = $shopAvailable
        ? ',voi.order_id AS shop_order_id,o.public_code AS shop_order_code,o.payment_status AS shop_payment_status '
        : ',NULL AS shop_order_id,NULL AS shop_order_code,NULL AS shop_payment_status ';
    $shopJoin = $shopAvailable
        ? 'LEFT JOIN public_velodrome_order_items voi ON voi.reservation_id=r.id LEFT JOIN shop_orders o ON o.id=voi.order_id '
        : '';
    $statement = $pdo->prepare(
        'SELECT r.*,il.nazev,il.datum,il.cas_od,il.cas_do,il.cena_kc '
        . $shopSelect . ',s.nazev AS sportoviste_name,sp.jmeno,sp.prijmeni '
        . 'FROM verejne_rezervace r JOIN individualni_lekce il ON il.id=r.lekce_id '
        . 'JOIN sportovist s ON s.id=il.sportoviste_id JOIN sportovci sp ON sp.id=r.sportovec_id '
        . $shopJoin
        . "WHERE r.uzivatel_id=? AND s.kod='velodrom' AND r.sportovec_id IS NOT NULL AND "
        . individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME).' '
        . 'ORDER BY il.datum DESC,il.cas_od DESC,r.id DESC'
    );
    $statement->execute([$accountId]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** @return list<array<string,mixed>> */
function publicVelodromeAdminReservations(PDO $pdo, bool $paymentsOnly = false, string $query = ''): array
{
    $shopAvailable = function_exists('publicVelodromeShopAvailable') && publicVelodromeShopAvailable($pdo);
    $shopSelect = $shopAvailable
        ? ',voi.order_id AS shop_order_id,o.public_code AS shop_order_code,o.payment_status AS shop_payment_status '
        : ',NULL AS shop_order_id,NULL AS shop_order_code,NULL AS shop_payment_status ';
    $shopJoin = $shopAvailable
        ? 'LEFT JOIN public_velodrome_order_items voi ON voi.reservation_id=r.id LEFT JOIN shop_orders o ON o.id=voi.order_id '
        : '';
    $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
    $conditions = $paymentsOnly ? " AND r.stav='ceka' AND r.zaplaceno=0 AND il.cena_kc>0 ".($shopAvailable ? ' AND voi.order_id IS NULL ' : '') : '';
    $params = [];
    if ($query !== '') {
        $conditions .= ' AND (sp.jmeno LIKE ? OR sp.prijmeni LIKE ? OR vu.email LIKE ?)';
        $params = array_fill(0, 3, '%'.$query.'%');
    }
    $statement = $pdo->prepare(
        'SELECT r.*,il.nazev,il.datum,il.cas_od,il.cas_do,il.cena_kc '
        . $shopSelect . ',vu.email,sp.jmeno,sp.prijmeni FROM verejne_rezervace r '
        . 'JOIN individualni_lekce il ON il.id=r.lekce_id '
        . 'JOIN sportovist s ON s.id=il.sportoviste_id '
        . 'JOIN verejni_uzivatele vu ON vu.id=r.uzivatel_id '
        . 'JOIN sportovci sp ON sp.id=r.sportovec_id '
        . $shopJoin
        . "WHERE s.kod='velodrom' AND r.sportovec_id IS NOT NULL AND $context $conditions ORDER BY r.id DESC"
        . ($paymentsOnly ? '' : ' LIMIT 200')
    );
    $statement->execute($params);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array{id:int,status:string,changed:bool} */
function publicVelodromeManualConfirm(
    PDO $pdo,
    int $reservationId,
    int $actorTrainerId,
    string $note,
    bool $confirmed
): array {
    $note = trim($note);
    if ($reservationId < 1 || $actorTrainerId < 1 || $note === '' || !$confirmed
        || mb_strlen($note, 'UTF-8') > 1000
    ) {
        throw new InvalidArgumentException('Potvrzení platby vyžaduje rezervaci, správce, důvod a souhlas.');
    }
    $pdo->beginTransaction();
    try {
        if (function_exists('publicVelodromeShopReservationIsOrderLinked')
            && publicVelodromeShopReservationIsOrderLinked($pdo, $reservationId)
        ) {
            throw new PublicVelodromeException('Platbu této rezervace potvrďte na příslušné objednávce.');
        }
        $actor = $pdo->prepare("SELECT id FROM treneri WHERE id=? AND aktivni=1");
        $actor->execute([$actorTrainerId]);
        if (!$actor->fetchColumn()) {
            throw new PublicVelodromeException('Aktivní správce nebyl nalezen.');
        }
        $sql = 'SELECT r.*,il.cena_kc,s.kod FROM verejne_rezervace r '
            . 'JOIN individualni_lekce il ON il.id=r.lekce_id '
            . 'JOIN sportovist s ON s.id=il.sportoviste_id WHERE r.id=?'
            . ' AND ' . individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$reservationId]);
        $reservation = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$reservation || $reservation['kod'] !== 'velodrom' || $reservation['sportovec_id'] === null) {
            throw new PublicVelodromeException('Placená rezervace velodromu nebyla nalezena.');
        }
        if ($reservation['stav'] === 'potvrzena' && (int)$reservation['zaplaceno'] === 1) {
            $pdo->commit();
            return ['id' => $reservationId, 'status' => 'potvrzena', 'changed' => false];
        }
        if ($reservation['stav'] !== 'ceka' || (int)$reservation['zaplaceno'] !== 0
            || (float)$reservation['cena_kc'] <= 0.0 || $reservation['active_token'] !== 'active'
        ) {
            throw new PublicVelodromeException('Rezervace není v platném stavu pro ruční potvrzení platby.');
        }
        $pdo->prepare(
            "UPDATE verejne_rezervace SET stav='potvrzena',zaplaceno=1,cas_potvrzeni=CURRENT_TIMESTAMP WHERE id=?"
        )->execute([$reservationId]);
        publicVelodromeAudit(
            $pdo,
            $reservationId,
            'trainer',
            $actorTrainerId,
            'manual_payment_confirm',
            'ceka',
            'potvrzena',
            $note
        );
        $pdo->commit();
        return ['id' => $reservationId, 'status' => 'potvrzena', 'changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw $exception;
        }
        throw new PublicVelodromeException('Potvrzení platby selhalo bez částečného zápisu.', 0, $exception);
    }
}

/** @return array{id:int,status:string,created:bool} */
function publicVelodromeReserve(PDO $pdo, int $lessonId, int $accountId, string $note = ''): array
{
    $note = trim($note);
    if ($lessonId < 1 || $accountId < 1 || mb_strlen($note, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Rezervace vyžaduje termín, účet a platnou poznámku.');
    }
    $pdo->beginTransaction();
    try {
        $profile = publicVelodromeLockProfile($pdo, $accountId);
        if (!$profile) {
            throw new PublicVelodromeException('Nejprve dokončete svůj veřejný profil.');
        }
        $context = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        $lessonSql = 'SELECT il.*,s.kod,s.je_verejne,s.aktivni FROM individualni_lekce il '
            . 'JOIN sportovist s ON s.id=il.sportoviste_id WHERE il.id=? AND '.$context;
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $lessonSql .= ' FOR UPDATE';
        }
        $lessonStatement = $pdo->prepare($lessonSql);
        $lessonStatement->execute([$lessonId]);
        $lesson = $lessonStatement->fetch(PDO::FETCH_ASSOC);
        if (!$lesson || $lesson['kod'] !== 'velodrom' || (int)$lesson['je_verejne'] !== 1
            || (int)$lesson['aktivni'] !== 1 || $lesson['stav'] !== 'aktivni'
        ) {
            throw new PublicVelodromeException('Veřejný termín velodromu nebyl nalezen.');
        }
        if ((float)$lesson['cena_kc'] > 0.0) {
            throw new PublicVelodromeException('Placený termín vložte do košíku; platba proběhne objednávkou s QR kódem.');
        }
        $startsAt = new DateTimeImmutable((string)$lesson['datum'] . ' ' . (string)$lesson['cas_od']);
        if ($startsAt <= new DateTimeImmutable('now')) {
            throw new PublicVelodromeException('Termín už začal nebo skončil.');
        }
        $existing = $pdo->prepare(
            "SELECT id,stav FROM verejne_rezervace WHERE lekce_id=? AND sportovec_id=? "
            . "AND active_token='active' AND stav IN ('ceka','potvrzena') LIMIT 1"
        );
        $existing->execute([$lessonId, (int)$profile['sportovec_id']]);
        $reservation = $existing->fetch(PDO::FETCH_ASSOC);
        if ($reservation) {
            $pdo->commit();
            return ['id' => (int)$reservation['id'], 'status' => (string)$reservation['stav'], 'created' => false];
        }
        try {
            clubFinanceAssertCanRegister($pdo, (int)$profile['sportovec_id']);
        } catch (ClubFinanceException $exception) {
            throw new PublicVelodromeException($exception->getMessage(), 0, $exception);
        }
        $overlap = $pdo->prepare(
            'SELECT r.id FROM verejne_rezervace r JOIN individualni_lekce other ON other.id=r.lekce_id '
            . "WHERE r.sportovec_id=? AND r.active_token='active' AND r.stav IN ('ceka','potvrzena') "
            . 'AND other.datum=? AND other.cas_od<? AND other.cas_do>? LIMIT 1'
        );
        $overlap->execute([
            (int)$profile['sportovec_id'], $lesson['datum'], $lesson['cas_do'], $lesson['cas_od'],
        ]);
        if ($overlap->fetchColumn()) {
            throw new PublicVelodromeException('Účastník už má v tomto čase jinou aktivní rezervaci.');
        }
        $count = $pdo->prepare(
            "SELECT COUNT(*) FROM verejne_rezervace WHERE lekce_id=? AND stav IN ('ceka','potvrzena')"
        );
        $count->execute([$lessonId]);
        $capacity = (int)$lesson['public_exclusive_booking'] === 1 ? 1 : (int)$lesson['max_osob'];
        if ($capacity < 1 || (int)$count->fetchColumn() >= $capacity) {
            throw new PublicVelodromeException('Kapacita termínu je naplněna.');
        }
        $paid = (float)$lesson['cena_kc'] <= 0.0;
        $status = $paid ? 'potvrzena' : 'ceka';
        $insert = $pdo->prepare(
            'INSERT INTO verejne_rezervace '
            . '(lekce_id,uzivatel_id,sportovec_id,stav,zaplaceno,poznamka_klienta,slot_cas_od,slot_cas_do,active_token) '
            . "VALUES (?,?,?,?,?,?,?,?, 'active')"
        );
        $insert->execute([
            $lessonId,
            $accountId,
            (int)$profile['sportovec_id'],
            $status,
            $paid ? 1 : 0,
            $note !== '' ? $note : null,
            $lesson['cas_od'],
            $lesson['cas_do'],
        ]);
        $reservationId = (int)$pdo->lastInsertId();
        publicVelodromeAudit(
            $pdo,
            $reservationId,
            'account',
            $accountId,
            'reserve',
            null,
            $status,
            $paid ? 'Bezplatná rezervace velodromu.' : 'Rezervace čeká na ruční potvrzení platby.'
        );
        $pdo->commit();
        return ['id' => $reservationId, 'status' => $status, 'created' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw $exception;
        }
        throw new PublicVelodromeException('Rezervace selhala bez částečného zápisu.', 0, $exception);
    }
}

/** @return array{id:int,status:string,changed:bool} */
function publicVelodromeCancel(PDO $pdo, int $reservationId, int $accountId, string $note): array
{
    $note = trim($note);
    if ($reservationId < 1 || $accountId < 1 || $note === '' || mb_strlen($note, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Storno vyžaduje rezervaci, vlastníka a důvod.');
    }
    $pdo->beginTransaction();
    try {
        if (function_exists('publicVelodromeShopReservationIsOrderLinked')
            && publicVelodromeShopReservationIsOrderLinked($pdo, $reservationId)
        ) {
            throw new PublicVelodromeException('Tato rezervace je součástí objednávky; storno musí proběhnout přes objednávku.');
        }
        $sql = 'SELECT r.* FROM verejne_rezervace r JOIN individualni_lekce il ON il.id=r.lekce_id '
            . "JOIN sportovist s ON s.id=il.sportoviste_id WHERE r.id=? AND s.kod='velodrom' "
            . 'AND r.sportovec_id IS NOT NULL'
            . ' AND ' . individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_VELODROME);
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$reservationId]);
        $reservation = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$reservation || (int)$reservation['uzivatel_id'] !== $accountId) {
            throw new PublicVelodromeException('Rezervace nebyla nalezena.');
        }
        if ($reservation['stav'] === 'zrusena') {
            $pdo->commit();
            return ['id' => $reservationId, 'status' => 'zrusena', 'changed' => false];
        }
        if (!in_array($reservation['stav'], ['ceka', 'potvrzena'], true)) {
            throw new PublicVelodromeException('Tuto rezervaci už nelze zrušit.');
        }
        $pdo->prepare(
            "UPDATE verejne_rezervace SET stav='zrusena',active_token=NULL,poznamka_trenera=? WHERE id=?"
        )->execute([$note, $reservationId]);
        publicVelodromeAudit(
            $pdo,
            $reservationId,
            'account',
            $accountId,
            'cancel',
            (string)$reservation['stav'],
            'zrusena',
            $note
        );
        $pdo->commit();
        return ['id' => $reservationId, 'status' => 'zrusena', 'changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof PublicVelodromeException) {
            throw $exception;
        }
        throw new PublicVelodromeException('Storno selhalo bez částečného zápisu.', 0, $exception);
    }
}

/** @return array<string,mixed>|false */
function publicVelodromeLockProfile(PDO $pdo, int $accountId): array|false
{
    $sql = 'SELECT p.sportovec_id,vu.email_overeno,vu.aktivni FROM public_self_profiles p '
        . 'JOIN verejni_uzivatele vu ON vu.id=p.account_id JOIN sportovci s ON s.id=p.sportovec_id '
        . 'WHERE p.account_id=?';
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$accountId]);
    $profile = $statement->fetch(PDO::FETCH_ASSOC);
    return $profile && (int)$profile['aktivni'] === 1 && (int)$profile['email_overeno'] === 1
        ? $profile
        : false;
}

function publicVelodromeAudit(
    PDO $pdo,
    int $reservationId,
    string $actorType,
    ?int $actorId,
    string $action,
    ?string $fromStatus,
    string $toStatus,
    string $note,
    ?DateTimeImmutable $now = null
): void {
    if ($now === null) {
        $pdo->prepare(
            'INSERT INTO public_velodrome_reservation_events '
            . '(reservation_id,actor_type,actor_id,action,from_status,to_status,note) VALUES (?,?,?,?,?,?,?)'
        )->execute([$reservationId, $actorType, $actorId, $action, $fromStatus, $toStatus, $note]);
        return;
    }
    $pdo->prepare(
        'INSERT INTO public_velodrome_reservation_events '
        . '(reservation_id,actor_type,actor_id,action,from_status,to_status,note,created_at) VALUES (?,?,?,?,?,?,?,?)'
    )->execute([$reservationId, $actorType, $actorId, $action, $fromStatus, $toStatus, $note, $now->format('Y-m-d H:i:s')]);
}
