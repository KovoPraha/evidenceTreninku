<?php

/**
 * cron_upominky.php
 * Zasílá upomínky trenérům na plánované tréninky, které proběhly,
 * ale dosud nebyly zaevidovány v evidenci.
 *
 * Spuštění:
 *   - CLI:  php cron_upominky.php
 *
 * Doporučené nastavení cronu (každý den v 7:00):
 *   0 7 * * * php /cesta/k/evidencePavel/cron_upominky.php >> /var/log/upominky.log 2>&1
 */

// ── Bezpečnost ────────────────────────────────────────────────────────────────
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__.'/db.php';
require_once __DIR__ . '/includes/training_plan_coaches.php';
require_once __DIR__.'/includes/app_url.php';
require_once __DIR__.'/includes/operational_jobs.php';
$run = operationalJobStart($pdo, 'training_reminders');
try {
    $pdo->beginTransaction();
    $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare("SELECT id,trener_id,datum FROM planovane_treninky
        WHERE stav='planovany' AND datum>=? AND datum<=? AND upominka_cas IS NULL" . $lock);
    $q->execute([date('Y-m-d', strtotime('-14 days')), date('Y-m-d', strtotime('-1 day'))]);
    $queued = 0;
    $trainer = $pdo->prepare('SELECT email FROM treneri WHERE id=? AND aktivni=1');
    $existing = $pdo->prepare('SELECT id FROM club_event_notifications WHERE dedupe_key IN (?,?)');
    $enqueue = $pdo->prepare('INSERT INTO club_event_notifications
        (dedupe_key,notification_type,recipient_email,recipient_name,subject_plain,body_plain,status,last_error) VALUES(?,?,?,?,?,?,?,?)');
    $mark = $pdo->prepare('UPDATE planovane_treninky SET upominka_cas=CURRENT_TIMESTAMP WHERE id=? AND upominka_cas IS NULL');
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $planId = (int)$row['id'];
        $prefix = 'training_reminder:' . $planId;
        $coachIds = trainingPlanCoachIds($pdo, $planId, (int)$row['trener_id'], true);
        foreach ($coachIds as $coachId) {
            $trainer->execute([$coachId]);
            $email = $trainer->fetchColumn();
            if ($email === false) {
                continue;
            }
            $key = $prefix . ':' . $coachId;
            // A legacy reminder belongs to the primary coach and may already be queued.
            $legacyKey = $coachId === (int)$row['trener_id'] ? $prefix : $key;
            $existing->execute([$key, $legacyKey]);
            if ($existing->fetchColumn()) {
                continue;
            }
            $valid = filter_var($email, FILTER_VALIDATE_EMAIL);
            $body = 'Plán #' . $planId . ' dne ' . $row['datum'] . " dosud nemá záznam.\nPřehled: "
                . appUrl('planovac.php?jen_moje=1');
            $enqueue->execute([$key, 'training_reminder', $valid ?: '', '', 'Doplňte evidenci tréninku', $body,
                $valid ? 'pending' : 'failed', $valid ? null : 'manual_contact_required: vedoucí trenér ověří kontakt.']);
            $queued++;
        }
        $mark->execute([$planId]);
    }
    $pdo->commit();
    operationalJobFinish($pdo, $run, true);
    echo json_encode(['queued' => $queued,'transport' => 'queue_only'], JSON_THROW_ON_ERROR).PHP_EOL;
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    operationalJobFinish($pdo, $run, false, 'enqueue_failed');
    fwrite(STDERR, "Zařazení připomínek selhalo; žádné zprávy nebyly odeslány.\n");
    exit(1);
}
