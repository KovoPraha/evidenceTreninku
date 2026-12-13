<?php

declare(strict_types=1);

require_once __DIR__ . '/mail_admin_unified.php';

function workspaceMailStatus(string $status): string
{
    return [
        'sent' => 'Poštovní server zprávu přijal. Doručení do schránky není potvrzené.',
        'processing' => 'Odesíláme. Vyčkejte na výsledek.',
        'failed' => 'Odeslání selhalo nebo není potvrzené. Před opakováním ověřte výsledek.',
        'pending' => 'Čeká na odeslání',
        'cancelled' => 'Zrušeno',
        'rejected' => 'E-mail nevznikl. Ověřte typ přihlášení a zadané údaje.',
        'queued' => 'Zařazeno k odeslání',
        'received' => 'Žádost přijata, výsledek zatím není znám.',
    ][$status] ?? 'Výsledek vyžaduje kontrolu.';
}

function workspaceMailMask(?string $address): string
{
    if (!$address || !str_contains($address, '@')) {
        return '—';
    }
    return mb_substr($address, 0, 1) . '•••@•••';
}

function workspaceMailCanManage(): bool
{
    return roleAtLeast('admin') && (staffActivePositionIs('order_operator')
        || (staffActivePositionIs('system_admin') && staffIsSuperadmin()));
}

/**
 * Use the account ID, never a shared household address. Unlinked requests require an exact reference.
 * @return list<array<string,mixed>>
 */
function workspaceAccountMail(PDO $pdo, int $person, string $reference, string $view): array
{
    mailAdminAssertActor((int)($_SESSION['trener_id'] ?? 0));
    $registrar = staffActivePositionIs('registrar');
    if (!$registrar && !staffActivePositionIs('system_admin')) {
        throw new MailAdminException('Ověření není pro tuto pozici dostupné.');
    }
    $reference = strtolower(trim($reference));
    if ($reference !== '' && !preg_match('/^[a-f0-9]{32}$/D', $reference)) {
        throw new InvalidArgumentException('Použijte celou referenci žádosti (32 znaků).');
    }
    if ($person < 1 && $reference === '') {
        return [];
    }
    $params = [];
    $sql = "SELECT o.created_at,o.kind,o.recipient_email,o.status,COALESCE(p.request_id,r.request_id) AS reference_id,
        o.available_at,o.sent_at,o.attempts FROM auth_mail_outbox o
        LEFT JOIN password_reset_request_audit p ON p.outbox_id=o.id
        LEFT JOIN mail_request_audit r ON r.outbox_id=o.id WHERE ";
    if ($person > 0) {
        if (!$registrar) {
            throw new MailAdminException('Kartu člena může prověřit registrář.');
        }
        $sql .= "((o.target_type='child' AND EXISTS (SELECT 1 FROM child_access_accounts a WHERE a.id=o.target_id AND a.sportovec_id=?))
            OR (o.target_type='public' AND EXISTS (SELECT 1 FROM account_person_roles l WHERE l.account_id=o.target_id
            AND l.sportovec_id=? AND l.status='approved' AND l.relation_role='self' AND l.valid_from<=CURRENT_TIMESTAMP
            AND (l.valid_to IS NULL OR l.valid_to>CURRENT_TIMESTAMP))))";
        $params = [$person, $person];
    } else {
        $sql .= $registrar ? "o.target_type IN ('public','child')" : "o.target_type='trainer'";
        $sql .= " AND (p.request_id=? OR r.request_id=?)
          UNION ALL SELECT created_at,'reset',NULL,outcome,request_id,NULL,NULL,0 FROM password_reset_request_audit
          WHERE outbox_id IS NULL AND audience=? AND request_id=?";
        $params = [$reference, $reference, $registrar ? 'public' : 'trainer', $reference];
        if ($registrar) {
            $sql .= ' UNION ALL SELECT created_at,kind,NULL,outcome,request_id,NULL,NULL,0 FROM mail_request_audit WHERE outbox_id IS NULL AND request_id=?';
            $params[] = $reference;
        }
    }
    $filter = match ($view) {
        'reset' => " WHERE kind='reset'",
        'unsent' => ' WHERE recipient_email IS NULL',
        'sent' => " WHERE status='sent'",
        default => '',
    };
    $stmt = $pdo->prepare('SELECT * FROM (' . $sql . ') cases_mail' . $filter . ' ORDER BY created_at DESC LIMIT 50');
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['recipient_email'] = workspaceMailMask($row['recipient_email']);
    }
    unset($row);
    return $rows;
}

function workspacePersonMailPanel(PDO $pdo, int $person): void
{
    if (!staffActivePositionIs('registrar')) {
        return;
    }
    try {
        $last = workspaceAccountMail($pdo, $person, '', 'reset')[0] ?? null;
        $status = $last ? $last['created_at'] . ' · ' . $last['recipient_email'] . ' · ' . workspaceMailStatus($last['status'])
            : 'U vlastního přihlášení nemáme navázanou zprávu. Žádost bez zprávy nebo přihlášení rodiče prověřte podle reference.';
    } catch (Throwable $exception) {
        $status = 'Přehled nyní není dostupný. Předejte referenci správci systému.';
    }
    ?>
    <section class="card card-body mb-3">
      <h2 class="h5">Přihlášení a e-maily</h2>
      <p>Poslední obnova hesla · <?=htmlspecialchars($status, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')?></p>
      <div><a href="mail_admin.php?view=reset&amp;sportovec_id=<?=$person?>">Prověřit obnovu hesla</a>
      · <a href="mail_admin.php?view=reset">Hledat podle reference</a></div>
    </section>
    <?php
}
