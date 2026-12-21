<?php

declare(strict_types=1);

require_once __DIR__ . '/program_first_visit_admin.php';

/** Keep the order and the actual enrollment separate even for two siblings sharing an order. */
function registrarProgramOrders(PDO $pdo, int $personId): array
{
    $query = $pdo->prepare(
        'SELECT o.public_code,o.payment_status,cp.name AS program_name,f.name AS offer_name,e.status AS enrollment_status '
        . 'FROM shop_order_items i JOIN shop_orders o ON o.id=i.order_id '
        . 'JOIN club_program_offers f ON f.id=i.club_program_offer_id JOIN club_programs cp ON cp.id=f.program_id '
        . 'LEFT JOIN club_program_enrollments e ON e.source_order_item_id=i.id AND e.sportovec_id=i.beneficiary_sportovec_id '
        . "WHERE i.beneficiary_sportovec_id=? AND o.status<>'cancelled' AND o.payment_status IN ('pending','paid') "
        . 'AND f.ends_on>=CURRENT_DATE ORDER BY f.starts_on,i.id'
    );
    $query->execute([$personId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function registrarJourneyPanel(PDO $pdo, int $personId): void
{
    if (!staffActivePositionIs('registrar') || $personId < 1) {
        return;
    }
    $escape = static fn ($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $visitUrl = 'program_first_visit_admin.php?person_id=' . $personId;
    echo '<section class="card card-body mb-3"><h2 class="h5">Přihlášky a první návštěvy</h2>';
    try {
        $orders = registrarProgramOrders($pdo, $personId);
        $visits = firstVisitRegistrarPage($pdo, 0, 0, false, $personId);
        foreach ($orders as $order) {
            $paid = $order['payment_status'] === 'paid';
            $state = match ($order['enrollment_status']) {
                'active' => 'Aktivní účast',
                'cancelled' => 'Zrušená účast',
                default => $paid ? 'Registrář ověří aktivaci a vazbu na dítě. Nezakládejte druhou objednávku.' : 'Párování ověří hospodář.',
            };
            echo '<p class="mb-2"><strong>' . $escape($order['program_name'] . ' / ' . $order['offer_name']) . '</strong> · ' . $escape($order['public_code'])
                . ' · ' . ($paid ? 'Zaplaceno' : 'Čeká na úhradu') . ' · ' . $state . '</p>';
        }
        foreach ($visits['rows'] as $row) {
            $label = $row['plan'] ? firstVisitPlanLabel($row['plan']) : 'Registrář vybere první lekci';
            echo '<p><a href="' . $visitUrl . '#ucast-' . (int)$row['id'] . '">' . $escape($row['program_name'] . ' / ' . $row['offer_name'] . ' · ' . $label) . '</a>'
                . ($row['missing'] ? ' · Registrář doplní pokyny pro rodinu.' : '') . '</p>';
        }
        if (!$orders && !$visits['rows']) {
            echo '<p>U této osoby není aktuální přihláška kroužku ani první návštěva v tomto přehledu.</p>';
        }
    } catch (Throwable $error) {
        error_log('Registrar program summary: ' . get_class($error));
        echo '<p role="alert">Přihlášky nebo první návštěvy nelze ověřit. Zkontrolujte původní přihlášku.</p>';
    }
    echo '<div class="d-flex gap-3 flex-wrap"><a href="eshop_identity_admin.php?person_q=' . $personId . '">Prověřit vazbu</a>'
        . '<a href="' . $visitUrl . '">První návštěvy člena</a>'
        . '<a href="sportovec_karta.php?sportovec_id=' . $personId . '&amp;tab=prihlaseni#prihlaseni">Přístup a e-maily</a></div></section>';
}
