<?php
require_once __DIR__ . '/includes/session_security.php';
app_session_start();
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/funkce.php';
require_once 'db.php';
if (!canAccess('individualni_lekce')) {
    header('Location: index.php');
    exit;
}
require_once 'csrf_helper.php';
require_once __DIR__ . '/includes/venue_operations.php';
require_once __DIR__ . '/includes/booking_notification.php';
require_once __DIR__ . '/includes/individual_lesson_context.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$allDates = isset($_GET['historie']);
$lessonDetail = max(0, (int)($_GET['detail'] ?? 0));
$lessonFilters = array_filter(['historie' => $allDates ? 1 : 0,'vse' => roleAtLeast('hlavni') && isset($_GET['vse']) ? 1 : 0]);
$lessonQuery = http_build_query($lessonFilters);
$lessonReturn = 'individualni_lekce_sprava.php?' . http_build_query($lessonFilters + ['detail' => $lessonDetail]) . ($lessonDetail ? '#lekce-'.$lessonDetail : '');
$trenerId = (int)$_SESSION['trener_id'];
$individualContext = individualLessonContextCondition($pdo, 'il', INDIVIDUAL_LESSON_CONTEXT_LESSON);

// ── POST akce ─────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $action   = $_POST['action'] ?? '';
    $lekceId  = (int)($_POST['lekce_id'] ?? 0);
    $rezervId = (int)($_POST['rezervace_id'] ?? 0);

    if ($action === 'zrusit_lekci' && $lekceId) {
        $reason = trim((string)($_POST['reason'] ?? ''));
        if ($reason === '') {
            $_SESSION['flash_error'] = 'Uveďte důvod zrušení lekce.';
            header('Location: '.$lessonReturn);
            exit;
        }
        // Ověř vlastnictví lekce
        $stOwn = $pdo->prepare("SELECT il.nazev,il.datum,il.cas_od,il.cas_do FROM individualni_lekce il WHERE il.id=? AND il.trener_id=? AND ".$individualContext);
        $stOwn->execute([$lekceId, $trenerId]);
        $lek = $stOwn->fetch(PDO::FETCH_ASSOC);
        if ($lek) {
            // Načti zákazníky s živými rezervacemi pro informační email
            $stCust = $pdo->prepare("
                SELECT vr.id, vu.email, vu.jmeno
                FROM verejne_rezervace vr
                JOIN verejni_uzivatele vu ON vu.id = vr.uzivatel_id
                WHERE vr.lekce_id=? AND vr.stav IN ('ceka','potvrzena','cekaci_listina')
            ");
            $stCust->execute([$lekceId]);
            $dotceni = $stCust->fetchAll(PDO::FETCH_ASSOC);

            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE individualni_lekce SET stav='zrusena' WHERE id=?")->execute([$lekceId]);
                $pdo->prepare("UPDATE verejne_rezervace SET stav='zrusena' WHERE lekce_id=? AND stav IN ('ceka','potvrzena','cekaci_listina')")->execute([$lekceId]);
                $pdo->prepare("DELETE FROM rezervace_sportovist WHERE lekce_id=?")->execute([$lekceId]);
                foreach ($dotceni as $d) {
                    bookingNotificationEnqueue($pdo, (int)$d['id'], 'cancelled');
                }
                venueOperationAudit($pdo, 'lesson', $lekceId, $trenerId, 'cancel', $reason, ['affected_reservations' => count($dotceni)]);
                $pdo->commit();
            } catch (Throwable$exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }throw$exception;
            }

            $_SESSION['flash_success'] = 'Lekce zrušena, informováno ' . count($dotceni) . ' oznámení zařazeno do fronty.';
        }
    }

    if ($action === 'potvrdit' && $rezervId) {
        $st = $pdo->prepare("
            SELECT vr.*, vu.email, vu.jmeno, vu.prijmeni,
                   il.nazev, il.datum, il.cas_od, il.cas_do, il.trener_id
            FROM verejne_rezervace vr
            JOIN verejni_uzivatele vu ON vu.id = vr.uzivatel_id
            JOIN individualni_lekce il ON il.id = vr.lekce_id
            WHERE vr.id=? AND {$individualContext}
        ");
        $st->execute([$rezervId]);
        $rez = $st->fetch(PDO::FETCH_ASSOC);
        // Only a pending reservation already owns a capacity slot. Waitlisted
        // reservations are promoted exclusively by the capacity-locked queue.
        if ($rez && (int)$rez['trener_id'] === $trenerId && $rez['stav'] === 'ceka') {
            $pdo->beginTransaction();
            try {
                $q = $pdo->prepare("UPDATE verejne_rezervace SET stav='potvrzena',cas_potvrzeni=CURRENT_TIMESTAMP WHERE id=? AND stav='ceka'");
                $q->execute([$rezervId]);
                if ($q->rowCount() === 1) {
                    bookingNotificationEnqueue($pdo, $rezervId, 'confirmed');
                    venueOperationAudit(
                        $pdo,
                        'lesson',
                        (int)$rez['lekce_id'],
                        $trenerId,
                        'reservation_confirmed',
                        'Ruční potvrzení čekající rezervace.',
                        ['reservation_id' => $rezervId,'before' => 'ceka','after' => 'potvrzena']
                    );
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                } throw $exception;
            }
            if ($q->rowCount() === 1) {
                $_SESSION['flash_success'] = 'Rezervace potvrzena, oznámení zařazeno do fronty.';
            } else {
                $_SESSION['flash_error'] = 'Stav rezervace se změnil. Zkontrolujte aktuální seznam.';
            }
        }
    }

    if ($action === 'zamit' && $rezervId) {
        $st = $pdo->prepare("
            SELECT vr.*, vu.email, vu.jmeno, il.nazev, il.datum, il.cas_od, il.cas_do, il.trener_id
            FROM verejne_rezervace vr
            JOIN verejni_uzivatele vu ON vu.id = vr.uzivatel_id
            JOIN individualni_lekce il ON il.id = vr.lekce_id
            WHERE vr.id=? AND {$individualContext}
        ");
        $st->execute([$rezervId]);
        $rez = $st->fetch(PDO::FETCH_ASSOC);
        if ($rez && (int)$rez['trener_id'] === $trenerId && in_array($rez['stav'], ['ceka','cekaci_listina'], true)) {
            $pdo->beginTransaction();
            try {
                $q = $pdo->prepare("UPDATE verejne_rezervace SET stav='zamitnuta' WHERE id=? AND stav IN ('ceka','cekaci_listina')");
                $q->execute([$rezervId]);
                if ($q->rowCount() === 1) {
                    bookingNotificationEnqueue($pdo, $rezervId, 'rejected');
                    venueOperationAudit(
                        $pdo,
                        'lesson',
                        (int)$rez['lekce_id'],
                        $trenerId,
                        'reservation_rejected',
                        'Ruční zamítnutí rezervace.',
                        ['reservation_id' => $rezervId,'before' => $rez['stav'],'after' => 'zamitnuta']
                    );
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                } throw $exception;
            }
            require_once __DIR__.'/booking/waiting_list.php';
            notifyWaitingList($pdo, (int)$rez['lekce_id'], (string)($rez['slot_cas_od'] ?? ''));
            if ($q->rowCount() === 1) {
                $_SESSION['flash_success'] = 'Rezervace zamítnuta.';
            } else {
                $_SESSION['flash_error'] = 'Stav rezervace se změnil. Zkontrolujte aktuální seznam.';
            }
        }
    }

    header('Location: '.$lessonReturn);
    exit;
}

// ── Filtr ─────────────────────────────────────────────────────────────────────
$zobrazitVse = roleAtLeast('hlavni') && isset($_GET['vse']);
$podminka = $zobrazitVse ? '' : ' AND il.trener_id = ' . $trenerId;
$podminka .= ' AND '.$individualContext;
if (!$allDates) {
    $podminka .= " AND il.datum BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 14 DAY)";
}
$lessonSort = $allDates ? 'il.datum DESC, il.cas_od DESC' : "MAX(CASE WHEN vr.stav='ceka' THEN 1 ELSE 0 END) DESC, il.datum, il.cas_od";

// ── Lekce s rezervacemi ───────────────────────────────────────────────────────
$lekce = $pdo->query("
    SELECT il.*,
           s.nazev AS sport_nazev,
           t.jmeno AS trener_jmeno,
           SUM(CASE WHEN vr.stav IN ('ceka','potvrzena') THEN 1 ELSE 0 END) AS pocet_rezervaci,
           SUM(vr.stav='potvrzena') AS potvrzenych,
           SUM(vr.stav='ceka') AS cekajicich,
           SUM(vr.stav='cekaci_listina') AS na_listine,
           SUM(vr.zaplaceno=1 AND vr.stav='potvrzena') AS zaplaceno
    FROM individualni_lekce il
    JOIN sportovist s ON s.id = il.sportoviste_id
    JOIN treneri t    ON t.id = il.trener_id
    LEFT JOIN verejne_rezervace vr ON vr.lekce_id = il.id AND vr.stav IN ('ceka','potvrzena','cekaci_listina')
    WHERE 1=1 {$podminka}
    GROUP BY il.id
    ORDER BY {$lessonSort}, il.id
")->fetchAll(PDO::FETCH_ASSOC);

// Rezervace pro každou lekci
$historyLessonId = (int)($_GET['history_lesson_id'] ?? 0);
$historyLesson = null;
$historyEvents = [];
if ($historyLessonId > 0) {
    foreach ($lekce as $visibleLesson) {
        if ((int)$visibleLesson['id'] === $historyLessonId) {
            $historyLesson = $visibleLesson;
        }
    }
    if ($historyLesson === null) {
        http_response_code(404);
        exit('Lekce není dostupná.');
    }
    $historyEvents = venueLessonHistory($pdo, $historyLessonId);
}
$rezervaceByLekce = [];
if (in_array($lessonDetail, array_map('intval', array_column($lekce, 'id')), true)) {
    $lekceIds = (string)$lessonDetail;
    $rezervace = $pdo->query("
        SELECT vr.*, vu.jmeno, vu.prijmeni, vu.email, vu.telefon
        FROM verejne_rezervace vr
        JOIN verejni_uzivatele vu ON vu.id = vr.uzivatel_id
        WHERE vr.lekce_id IN ({$lekceIds})
        ORDER BY vr.cas_rezervace
    ")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rezervace as $r) {
        $rezervaceByLekce[$r['lekce_id']][] = $r;
    }
}

$stavBadge = [
    'ceka'           => ['warning',  'Čeká na potvrzení'],
    'potvrzena'      => ['success',  'Potvrzena'],
    'zamitnuta'      => ['danger',   'Zamítnuta'],
    'zrusena'        => ['secondary','Zrušena'],
    'cekaci_listina' => ['warning',  'Čekací listina'],
];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Individuální lekce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
 integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
<?php include 'hlavicka.php'; ?>
<div class="container mt-4">
<a class="btn btn-outline-primary mb-2" href="?<?= h(http_build_query(array_filter(['historie' => $allDates ? 0 : 1,'vse' => $zobrazitVse ? 1 : 0]))) ?>"><?= $allDates
? 'Dnes a příštích 14 dní' : 'Všechny termíny včetně historie' ?></a>
<p><?= $allDates ? 'Všechny termíny' : 'Dnes a příštích 14 dní · přednost mají žádosti o potvrzení' ?></p>
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <h1 class="h4 mb-0"><i class="bi bi-person-circle me-2 text-success"></i>Individuální lekce</h1>
        <div class="d-flex flex-wrap gap-2">
            <?php if (roleAtLeast('hlavni')): ?>
                <a href="?<?= $allDates ? 'historie=1&amp;' : '' ?><?= $zobrazitVse ? '' : 'vse' ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-people me-1"></i><?= $zobrazitVse ? 'Jen moje' : 'Všechny' ?>
                </a>
            <?php endif; ?>
            <a href="individualni_lekce_form.php" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Nová lekce
            </a>
            <a href="kalendar_sportovist.php" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-calendar3 me-1"></i>Kalendář
            </a>
        </div>
    </div>

    <?php if ($historyLesson !== null): ?>
    <section class="card mb-3" aria-label="Historie lekce">
        <div class="card-body">
        <h2 class="h5">Historie lekce: <?= h($historyLesson['nazev']) ?></h2>
        <p class="text-muted small">Pouze čtení. Nejnovějších nejvýše 100 auditních událostí. Chybějící události ani důvody se nedoplňují odhadem.</p>
        <div class="table-responsive"><table class="table table-sm">
            <thead><tr><th>Kdy</th><th>Kdo</th><th>Co</th><th>Důvod</th></tr></thead><tbody>
            <?php foreach ($historyEvents as $event): ?>
            <tr><td><?= h($event['created_at']) ?></td><td><?= h($event['actor_name'] ?? 'Neznámý aktér') ?> (#<?= (int)$event['actor_trainer_id'] ?>)</td><?php
                ?><td><?= h(['reservation_confirmed' => 'Potvrzení rezervace','reservation_rejected' => 'Zamítnutí rezervace','cancel' => 'Zrušení lekce',
                'update' => 'Úprava lekce'][$event['action']] ?? $event['action']) ?></td><td><?= h($event['reason']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$historyEvents): ?><tr><td colspan="4">Dosud žádné auditní události.</td></tr><?php endif; ?>
            </tbody></table></div>
        </div>
    </section>
    <?php endif; ?>
    <?php if (empty($lekce)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Žádné lekce. <a href="individualni_lekce_form.php">Vypište první lekci</a>.
        </div>
    <?php endif; ?>

    <?php foreach ($lekce as $l):
        $rezervace = $rezervaceByLekce[$l['id']] ?? [];
        $jeMinulost = $l['datum'] < date('Y-m-d');
        $barvaTyp = $l['typ'] === 'zelena' ? 'success' : 'warning';
        $labelTyp = $l['typ'] === 'zelena' ? 'Zelená' : 'Žlutá';
        ?>
    <div id="lekce-<?= (int)$l['id'] ?>" class="card shadow-sm mb-3 <?= $l['stav'] === 'zrusena' ? 'opacity-50' : '' ?>">
        <div class="card-header d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <span class="badge bg-<?= $barvaTyp ?> me-1"><?= $labelTyp ?></span>
                <strong><?= h($l['nazev']) ?></strong>
                <span class="text-muted ms-2 small"><?= h($l['sport_nazev']) ?></span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mw-100">
                <a href="?history_lesson_id=<?= (int)$l['id'] ?>&amp;<?= h($lessonQuery) ?>" class="btn btn-sm btn-outline-secondary">Historie lekce</a>
                <span class="text-muted small">
                    <i class="bi bi-calendar me-1"></i><?= h($l['datum']) ?>
                    <?= h(substr($l['cas_od'], 0, 5)) ?>–<?= h(substr($l['cas_do'], 0, 5)) ?>
                    <?php if (!empty($l['slot_delka_min'])): ?>
                        <span class="badge bg-light text-dark border ms-1"><?= (int)$l['slot_delka_min'] ?> min/slot</span>
                    <?php endif; ?>
                </span>
                <span class="fw-bold"><?= number_format($l['cena_kc'], 0) ?> Kč</span>
                <a href="individualni_lekce_form.php?kopie_id=<?= $l['id'] ?>"
                   class="btn btn-sm btn-outline-secondary" title="Duplikovat (+7 dní)">
                    <i class="bi bi-copy"></i>
                </a>
                <?php if ($l['stav'] === 'aktivni' && $l['trener_id'] == $trenerId):?><a href="individualni_lekce_form.php?edit_id=<?=(int)$l['id']?>"
 class="btn btn-sm btn-outline-primary" title="Upravit lekci"><i class="bi bi-pencil"></i></a><?php endif;?>
                <?php if ($l['stav'] === 'aktivni' && !$jeMinulost): ?>
                    <form method="post" class="d-inline"
                          data-confirm="Zrušit lekci a všechny rezervace?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="zrusit_lekci">
                        <input type="hidden" name="lekce_id" value="<?= $l['id'] ?>">
                        <input type="text" name="reason" maxlength="1000" required class="form-control form-control-sm d-inline-block"
                               aria-label="Důvod zrušení lekce" placeholder="Důvod zrušení">
                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Zrušit lekci <?= h($l['nazev']) ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                <?php endif; ?>
                <?php if ($l['stav'] === 'zrusena'): ?>
                    <span class="badge bg-secondary">Zrušena</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body pb-1">
            <!-- Stats -->
            <div class="d-flex flex-wrap gap-3 mb-2 small text-muted">
                <a href="?<?= h($lessonQuery) ?>&amp;detail=<?= (int)$l['id'] ?>#lekce-<?= (int)$l['id'] ?>">Detail rezervací</a>
                <span>Pořadník · <?= (int)$l['na_listine'] ?></span>
                <span><i class="bi bi-people me-1"></i>Rezervací celkem <?= (int)$l['pocet_rezervaci'] ?> · kapacita jednoho času <?= (int)$l['max_osob'] ?></span>
                <span class="text-success"><i class="bi bi-check-circle me-1"></i>Potvrzeno: <?= $l['potvrzenych'] ?></span>
                <?php if ($l['cekajicich'] > 0): ?>
                    <span class="text-warning fw-semibold"><i class="bi bi-clock me-1"></i>Čeká: <?= $l['cekajicich'] ?></span>
                <?php endif; ?>
                <?php if ($l['potvrzenych'] > 0 && (float)$l['cena_kc'] > 0): ?>
                    <span class="text-<?= $l['zaplaceno'] >= $l['potvrzenych'] ? 'success' : 'danger' ?>">
                        <i class="bi bi-cash me-1"></i>Zaplaceno: <?= $l['zaplaceno'] ?>/<?= $l['potvrzenych'] ?>
                    </span>
                <?php endif; ?>
                <?php if ($zobrazitVse): ?>
                    <span class="ms-auto">
                        <i class="bi bi-person me-1"></i><?= h($l['trener_jmeno']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Rezervace -->
            <?php if (!empty($rezervace)): ?>
            <table class="table table-sm table-hover mb-0 journey-cards">
                <thead class="table-light">
                    <tr>
                        <th>Zákazník</th>
                        <th>Slot</th>
                        <th>Kontakt</th>
                        <th>Stav</th>
                        <th>Platba</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rezervace as $r):
                    [$bColor, $bLabel] = $stavBadge[$r['stav']] ?? ['secondary', $r['stav']];
                    $slotCas = (!empty($r['slot_cas_od']) && !empty($r['slot_cas_do']))
                        ? substr($r['slot_cas_od'], 0, 5) . '–' . substr($r['slot_cas_do'], 0, 5)
                        : '—';
                    ?>
                    <tr>
                        <td><?= h($r['jmeno'] . ' ' . $r['prijmeni']) ?></td>
                        <td class="text-muted small"><?= h($slotCas) ?></td>
                        <td>
                            <a href="mailto:<?= h($r['email']) ?>" class="text-muted small"><?= h($r['email']) ?></a>
                            <?php if ($r['telefon']): ?>
                                <br><small><?= h($r['telefon']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-<?= $bColor ?>"><?= $bLabel ?></span></td>
                        <td>
                            <?php if ($r['stav'] === 'potvrzena'): ?>
                                <?php if ((float)$l['cena_kc'] <= 0): ?>
                                    <span class="text-muted small">Bez platby</span>
                                <?php elseif ($r['zaplaceno']): ?>
                                    <span class="text-success small"><i class="bi bi-check-circle-fill me-1"></i>Zaplaceno</span>
                                <?php else: ?>
                                    <span class="text-danger small"><i class="bi bi-x-circle me-1"></i>Nezaplaceno</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($r['stav'] === 'ceka' && $l['trener_id'] == $trenerId): ?>
                                <form method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="potvrdit">
                                    <input type="hidden" name="rezervace_id" value="<?= $r['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-lg"></i> Potvrdit
                                    </button>
                                </form>
                                <form method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="zamit">
                                    <input type="hidden" name="rezervace_id" value="<?= $r['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Zamítnout rezervaci <?= h(trim($r['jmeno'] . ' ' . $r['prijmeni'])) ?>">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            <?php elseif ($r['stav'] === 'potvrzena' && (float)$l['cena_kc'] > 0): ?>
                                <span class="small text-muted">Platbu ověřuje Hospodář a platby.</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php elseif ($l['stav'] === 'aktivni'): ?>
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>Zatím žádné rezervace.
                    <?php if ($l['je_verejne'] ?? false): ?>
                        Zákazníci mohou rezervovat na <a href="booking/kalendar.php" target="_blank">veřejném kalendáři</a>.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>
