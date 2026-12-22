<?php
require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
if (!isset($_SESSION['verejny_uzivatel_id'])) {
    header('Location: prihlaseni.php');
    exit;
}
require_once __DIR__ . '/../db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
require_once __DIR__ . '/../csrf_helper.php';
require_once __DIR__ . '/../includes/individual_lesson_context.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$uzivatelId = (int)$_SESSION['verejny_uzivatel_id'];
$individualContext = individualLessonContextCondition(
    $pdo,
    'il',
    INDIVIDUAL_LESSON_CONTEXT_LESSON
);
$warning = '';
$success = $_SESSION['flash_booking_success'] ?? '';
unset($_SESSION['flash_booking_success']);

// ── Storno ────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify(
    $_POST['csrf_token'] ?? ''
)) {
    $rezervId = (int)($_POST['rezervace_id'] ?? 0);
    if ($rezervId) {
        $st = $pdo->prepare("
            SELECT vr.*, il.datum, il.cas_od FROM verejne_rezervace vr
            JOIN individualni_lekce il ON il.id = vr.lekce_id
            WHERE vr.id=? AND vr.uzivatel_id=? AND {$individualContext}
        ");
        $st->execute([$rezervId, $uzivatelId]);
        $rez = $st->fetch(PDO::FETCH_ASSOC);
        if ($rez) {
            $minDatum = (new DateTime())->modify('+3 days')->format('Y-m-d');
            $isCekaci = $rez['stav'] === 'cekaci_listina';
            $canCancel = $isCekaci // z čekací listiny lze vždy odstoupit
                || ($rez['datum'] >= $minDatum && in_array($rez['stav'], ['ceka', 'potvrzena'], true));
            $cancel = $pdo->prepare(
                "UPDATE verejne_rezervace SET stav='zrusena'
                 WHERE id=? AND uzivatel_id=? AND stav=? AND zaplaceno=0"
            );
            if ($canCancel && !$rez['zaplaceno']) {
                $cancel->execute([$rezervId, $uzivatelId, $rez['stav']]);
            }
            if ($cancel->rowCount() === 1) {
                // Pokud to byla aktivní rezervace, upozorníme dalšího čekajícího
                if (!$isCekaci) {
                    require_once __DIR__ . '/waiting_list.php';
                    notifyWaitingList(
                        $pdo,
                        (int)$rez['lekce_id'],
                        (string)$rez['slot_cas_od']
                    );
                }
                $success = $isCekaci ? 'Odhlásili jste se z čekací listiny.' : 'Rezervace zrušena.';
            } else {
                $warning = 'Rezervaci nelze zrušit online. Zkontrolujte aktuální stav a obraťte se na klub.';
            }
        }
    }
}

// ── Načtení rezervací ─────────────────────────────────────────────────────────
$rezervace = $pdo->prepare("
    SELECT vr.*, il.nazev, il.datum, il.cas_od, il.cas_do, il.cena_kc, il.typ,
           s.nazev AS sport_nazev, t.jmeno AS trener_jmeno
    FROM verejne_rezervace vr
    JOIN individualni_lekce il ON il.id = vr.lekce_id
    JOIN sportovist s ON s.id = il.sportoviste_id
    JOIN treneri t    ON t.id = il.trener_id
    WHERE vr.uzivatel_id=? AND {$individualContext}
    ORDER BY il.datum DESC, vr.slot_cas_od DESC
");
$rezervace->execute([$uzivatelId]);
$rezervace = $rezervace->fetchAll(PDO::FETCH_ASSOC);
require_once dirname(__DIR__) . '/includes/public_velodrome_shop.php';
$ridesFailed = false;
$dueDates = [];
try {
    $rides = publicVelodromeReservationsForAccount($pdo, $uzivatelId);
    $rezervace = array_merge($rezervace, $rides);
    $orderIds = array_filter(array_map('intval', array_column($rides, 'shop_order_id')));
    if ($orderIds !== []) {
        $marks = implode(',', array_fill(0, count($orderIds), '?'));
        $dates = $pdo->prepare("SELECT payable_id,due_at FROM payments WHERE payable_type='shop_order' AND payable_id IN ($marks)");
        $dates->execute(array_values($orderIds));
        $dueDates = $dates->fetchAll(PDO::FETCH_KEY_PAIR);
    }
} catch (Throwable $exception) {
    $ridesFailed = true;
    error_log('Velodrome reservations: '.$exception->getMessage());
}
$now = (new DateTimeImmutable('now', new DateTimeZone('Europe/Prague')))->format('Y-m-d H:i');
usort($rezervace, static function (array $a, array $b) use ($now): int {
    $x = $a['datum'].' '.substr($a['slot_cas_od'] ?: $a['cas_od'], 0, 5);
    $y = $b['datum'].' '.substr($b['slot_cas_od'] ?: $b['cas_od'], 0, 5);
    return ($x < $now && $y < $now) ? $y <=> $x : [($x < $now),$x] <=> [($y < $now),$y];
});

$minDatum3 = (new DateTime())->modify('+3 days')->format('Y-m-d');

$stavBadge = [
    'ceka'            => ['warning',  'Čeká na potvrzení'],
    'potvrzena'       => ['success',  'Potvrzena'],
    'zamitnuta'       => ['danger',   'Zamítnuta'],
    'zrusena'         => ['secondary','Zrušena'],
    'cekaci_listina'  => ['warning',  'Na čekací listině'],
];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Moje rezervace — Kovopraha</title>
    <?php
?>

    <?php
appUiAssets();
?>
</head>
<body class="bg-light">
<?php
publicShellNav();
?>
<div class="container mt-4" style="max-width:700px">
    <h1 class="h5 mb-3"><i class="bi bi-calendar-check me-2"></i>Moje rezervace</h1>
<p><a href="kalendar.php#terminy">Najít další hodinu</a> · <a href="velodrom.php">Správa hodin velodromu</a></p>
<?php if ($ridesFailed): ?><p role="alert">Hodiny velodromu či splatnosti se nepodařilo načíst. <a href="moje_rezervace.php">Zkusit znovu</a></p><?php endif; ?>

    <?php
if ($warning): ?><p role="alert" class="alert alert-warning"><?= h($warning) ?></p><?php endif;
if ($success):
    ?>
        <div class="alert alert-success"><?=
     h($success)
    ?></div>
    <?php
endif;
?>

    <?php
if (empty($rezervace)):
    ?>
        <div class="alert alert-info">
            Žádné rezervace. <a href="kalendar.php">Prohlédněte dostupné termíny</a>.
        </div>
    <?php
endif;
?>

    <?php
foreach ($rezervace as $r):
    if (isset($r['sportoviste_name'])): ?>
<article class="card card-body mb-3">
<strong><?= h($r['sportoviste_name'].' · '.$r['nazev'].' · '.$r['jmeno'].' '.$r['prijmeni']) ?></strong>
<div><?= h($r['datum'].' '.substr($r['cas_od'], 0, 5).'–'.substr($r['cas_do'], 0, 5)) ?> · <?= number_format((float)$r['cena_kc'], 2, ',', ' ') ?> Kč</div>
<div>Rezervace · <?= h($stavBadge[$r['stav']][1] ?? 'Neznámý stav') ?></div>
<?php if ($r['shop_order_id'] || $r['stav'] === 'potvrzena'): ?>
<div>Platba · <?= h(publicVelodromeReservationPaymentLabel($r)) ?>
<?php if ($r['shop_payment_status'] === 'pending' && !empty($dueDates[$r['shop_order_id']])): ?>
 · Splatnost <?= h($dueDates[$r['shop_order_id']]) ?>
<?php endif; ?></div>
<?php endif; ?>
<?php if ($r['shop_order_code']): ?>
<a href="objednavka.php?code=<?= rawurlencode($r['shop_order_code']) ?>">Objednávka a platba</a>
<a href="mailto:velodromtrebesin@gmail.com?subject=Storno%20hodiny">Požádat klub o storno objednávky</a>
<?php else: ?>
<a href="velodrom.php#rezervace-<?= (int)$r['id'] ?>">Detail a možnosti storna</a>
<?php endif; ?>
</article>
<?php continue; endif;
    [$bColor, $bLabel] = $stavBadge[$r['stav']] ?? ['secondary', $r['stav']];
    $isCekaci       = $r['stav'] === 'cekaci_listina';
    $muzeStoornovat = $isCekaci // z čekací listiny vždy
        || ($r['datum'] >= $minDatum3 && in_array($r['stav'], ['ceka', 'potvrzena'], true));

    ?>
    <div class="card shadow-sm mb-3 <?=
     in_array($r['stav'], ['zamitnuta','zrusena']) ? 'opacity-60' : ''
    ?>">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <strong><?=
     h($r['nazev'])
    ?></strong>
                    <span class="badge bg-<?=
     $bColor
    ?> ms-2"><?=
     $bLabel
    ?></span>
                    <?php
if ((float)$r['cena_kc'] <= 0 && $r['stav'] === 'potvrzena'):
    ?>
                        <span class="badge bg-info text-dark ms-1"><i class="bi bi-gift me-1"></i>Bez platby</span>
                    <?php elseif ($r['zaplaceno'] && $r['stav'] === 'potvrzena'):
                        ?>
                        <span class="badge bg-success ms-1"><i class="bi bi-check-circle me-1"></i>Zaplaceno</span>
                    <?php elseif ($r['stav'] === 'potvrzena'):
                        ?>
                        <span class="badge bg-warning text-dark ms-1">Nezaplaceno</span>
                        <a href="mailto:velodromtrebesin@gmail.com?subject=Platba%20lekce%20%23<?= (int)$r['id'] ?>">
                            Vyžádat pokyny k úhradě od klubu · #<?= (int)$r['id'] ?></a>
<?php elseif ($isCekaci): ?>Místo zatím není potvrzené. Nic neplaťte.
                    <?php
endif;
    ?>
                </div>
                <span class="fw-bold text-primary"><?=
     number_format($r['cena_kc'], 0)
    ?> Kč</span>
            </div>
            <div class="text-muted small mt-2">
                <i class="bi bi-building me-1"></i><?=
     h($r['sport_nazev'])
    ?> &nbsp;
                <i class="bi bi-calendar me-1"></i><?=
     h($r['datum'])
    ?> &nbsp;
                <?php
if (!empty($r['slot_cas_od']) && !empty($r['slot_cas_do'])):
    ?>
                    <i class="bi bi-clock-fill me-1 text-primary"></i>
                    <strong class="text-dark"><?=
     h(substr($r['slot_cas_od'], 0, 5))
    ?>–<?=
     h(substr($r['slot_cas_do'], 0, 5))
    ?></strong>
                <?php else:
                    ?>
                    <i class="bi bi-clock me-1"></i><?=
                     h(substr($r['cas_od'], 0, 5))
                    ?>–<?=
                     h(substr($r['cas_do'], 0, 5))
                    ?>
                <?php
                endif;
    ?>
                &nbsp;<i class="bi bi-person me-1"></i><?=
     h($r['trener_jmeno'])
    ?>
            </div>
            <?php
if ($r['zaplaceno'] && (float)$r['cena_kc'] > 0 && in_array($r['stav'], ['potvrzena', 'zrusena'], true)): ?>
                <a href="mailto:velodromtrebesin@gmail.com?subject=Storno%20lekce%20%23<?= (int)$r['id'] ?>">
                    Vyřešit s klubem storno a platbu za lekci #<?= (int)$r['id'] ?>
                </a>
            <?php elseif ($muzeStoornovat):
                ?>
                <details class="mt-2">
                <summary class="text-danger">Zrušit rezervaci</summary>
                <p class="small mt-2">Opravdu zrušit rezervaci <?=
                 h($r['nazev'])
                ?>? Uvolněné místo může získat další zájemce.</p>
                <form method="post">
                    <?=
                 csrf_field()
                ?>
                    <input type="hidden" name="rezervace_id" value="<?=
                 $r['id']
                ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i>Potvrdit zrušení rezervace
                    </button>
                </form>
                </details>
            <?php elseif ($r['datum'] < $minDatum3 && in_array($r['stav'], ['ceka','potvrzena'])):
                ?>
                <div class="text-muted small mt-2">
                    <i class="bi bi-lock me-1"></i>Storno již není možné (méně než 3 dny do lekce)
                </div>
            <?php
            endif;
    ?>
        </div>
    </div>
    <?php
endforeach;
?>
</div>

</body>
</html>
