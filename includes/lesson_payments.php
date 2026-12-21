<?php

declare(strict_types=1);

require_once __DIR__ . '/public_velodrome.php';
require_once __DIR__ . '/staff_workspaces.php';

/** Unpaid individual lessons are not shop orders. Never collect for a waiting list. */
function lessonPaymentQueue(PDO $pdo, string $query): array
{
    if (!individualLessonContextAvailable($pdo)) {
        return [];
    }
    $sql = "SELECT r.id, r.slot_cas_od, l.datum, l.nazev, l.cena_kc, u.email,
        COALESCE(s.jmeno,u.jmeno) AS jmeno, COALESCE(s.prijmeni,u.prijmeni) AS prijmeni
        FROM verejne_rezervace r JOIN individualni_lekce l ON l.id=r.lekce_id
        JOIN verejni_uzivatele u ON u.id=r.uzivatel_id LEFT JOIN sportovci s ON s.id=r.sportovec_id
        WHERE l.booking_context='individual_lesson' AND l.stav='aktivni' AND r.stav='potvrzena'
        AND r.zaplaceno=0 AND l.cena_kc>0
        AND NOT EXISTS (SELECT 1 FROM public_velodrome_order_items i WHERE i.reservation_id=r.id)";
    $params = [];
    if ($query !== '') {
        $sql .= ' AND (r.id=? OR u.email LIKE ? OR u.jmeno LIKE ? OR u.prijmeni LIKE ?
            OR s.jmeno LIKE ? OR s.prijmeni LIKE ? OR l.nazev LIKE ?)';
        $params = array_merge([preg_match('/^#?[0-9]+$/D', $query) ? (int)ltrim($query, '#') : 0], array_fill(0, 6, '%' . $query . '%'));
    }
    $st = $pdo->prepare($sql . ' ORDER BY l.datum, r.slot_cas_od, r.id');
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

/** Record an already verified payment only. No gateway charge, no automatic matching. */
function lessonPaymentConfirm(PDO $pdo, int $id, int $actor, int $minor, string $reference, bool $confirmed): bool
{
    $reference = trim($reference);
    if (!$confirmed || $reference === '' || mb_strlen($reference) > 800 || $id < 1 || $minor < 1
        || $actor < 1 || $actor !== (int)($_SESSION['trener_id'] ?? 0) || !staffActivePositionIs('finance_manager')) {
        throw new InvalidArgumentException('Ověřte částku, uveďte doklad a potvrďte skutečné přijetí platby.');
    }
    $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $pdo->beginTransaction();
    try {
        $access = $pdo->prepare("SELECT t.id FROM treneri t
            LEFT JOIN staff_user_positions a ON a.trainer_id=t.id AND a.position_code='finance_manager'
            LEFT JOIN staff_superadmins b ON b.trainer_id=t.id
            WHERE t.id=? AND t.aktivni=1 AND (a.trainer_id IS NOT NULL OR b.trainer_id IS NOT NULL)" . $lock);
        $access->execute([$actor]);
        if (!$access->fetchColumn()) {
            throw new InvalidArgumentException('Pro ověření platby chybí oprávnění hospodáře.');
        }
        $st = $pdo->prepare("SELECT r.zaplaceno, l.cena_kc FROM verejne_rezervace r
            JOIN individualni_lekce l ON l.id=r.lekce_id
            WHERE r.id=? AND r.stav='potvrzena' AND l.stav='aktivni' AND l.booking_context='individual_lesson'
            AND NOT EXISTS (SELECT 1 FROM public_velodrome_order_items i WHERE i.reservation_id=r.id)" . $lock);
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row || publicVelodromeCzkToMinor((string)$row['cena_kc']) !== $minor) {
            throw new InvalidArgumentException('Rezervace nebo částka se změnila. Obnovte seznam a ověřte údaje.');
        }
        if ($row['zaplaceno']) {
            $pdo->commit();
            return false;
        }
        $pdo->prepare('UPDATE verejne_rezervace SET zaplaceno=1 WHERE id=?')->execute([$id]);
        publicVelodromeAudit(
            $pdo,
            $id,
            'trainer',
            $actor,
            'lesson_payment_confirm',
            'potvrzena',
            'potvrzena',
            $minor . ' hal. CZK · ' . $reference
        );
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
