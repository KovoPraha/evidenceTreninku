<?php

declare(strict_types=1);

require_once __DIR__ . '/private_storage.php';

/** Daily totals only. Failure or contention must never block checkout.
 * @return array<string,int>|null
 */
function journeyCounts(string $event = ''): ?array
{
    $keys = ['catalog','club','guest_form','club_form','invalid_guest','invalid_club','hours','no_hours'];
    if ($event !== '' && !in_array($event, $keys, true)) {
        return null;
    }
    try {
        $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Prague'));
        $path = privateStorageRoot() . DIRECTORY_SEPARATOR . 'kis-journey-totals.json';
        $fp = @fopen($path, 'c+');
        if (!$fp) {
            return null;
        }
        try {
            if (!flock($fp, ($event === '' ? LOCK_SH : LOCK_EX) | LOCK_NB)) {
                return null;
            }
            $data = json_decode((string)stream_get_contents($fp), true);
            $totals = array_fill_keys($keys, 0);
            $days = [];
            for ($n = 0; $n < 30; $n++) {
                $day = $today->modify("-$n days")->format('Y-m-d');
                foreach ($keys as $key) {
                    $count = (int)($data[$day][$key] ?? 0) + (int)($n === 0 && $key === $event);
                    $days[$day][$key] = $count;
                    $totals[$key] += $count;
                }
            }
            if ($event !== '') {
                $bytes = json_encode($days, JSON_THROW_ON_ERROR);
                rewind($fp);
                if (fwrite($fp, $bytes) !== strlen($bytes) || !ftruncate($fp, strlen($bytes))) {
                    return null;
                }
            }
            return $totals;
        } finally {
            fclose($fp);
        }
    } catch (Throwable) {
        return null;
    }
}

function journeyFinanceOverview(PDO $pdo): void
{
    $totals = journeyCounts();
    $from = (new DateTimeImmutable('today', new DateTimeZone('Europe/Prague')))->modify('-29 days')->format('Y-m-d');
    $orders = $pdo->prepare("SELECT COUNT(*) AS placed, SUM(payment_status='paid') AS paid, SUM(status='completed') AS done FROM shop_orders WHERE created_at>=?");
    $orders->execute([$from]);
    $summary = $orders->fetch(PDO::FETCH_ASSOC);
    $active = $pdo->prepare("SELECT COUNT(*) FROM club_program_enrollments e JOIN shop_order_items i ON i.id=e.source_order_item_id JOIN shop_orders o ON" .
" o.id=i.order_id WHERE o.created_at>=? AND e.status='active'");
    $active->execute([$from]);
    echo '<p>Objednávky za 30 dní · vytvořeno ' . (int)$summary['placed'] . ' · nyní zaplaceno ' . (int)$summary['paid'] . ' · dokončeno ' . (int)$summary['done'] .
' · aktivní účasti z těchto objednávek ' . (int)$active->fetchColumn() . '</p>';
    if ($totals === null) {
        echo '<p>Počítadla návštěv nejsou dostupná.</p>';
        return;
    }
    echo '<p>Otevření od zavedení měření za posledních 30 dní, včetně opakování. Počty návštěv a objednávek se nepárují.</p>';
    foreach (['catalog' => 'Katalog','guest_form' => 'Nákup hosta','invalid_guest' => 'Chyby hosta','club' => 'Kroužky','club_form' => 'Přihláška',
'invalid_club' => 'Chyby přihlášky','hours' => 'Termíny','no_hours' => 'Bez dostupné nabídky'] as $key => $label) {
        echo '<span class="me-3">' . $label . ' · ' . $totals[$key] . '</span>';
    }
}
