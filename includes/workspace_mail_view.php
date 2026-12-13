<?php

declare(strict_types=1);

require_once __DIR__ . '/ui_shell.php';

function workspaceMailFilters(array $filters, bool $full, int $person): void
{
    $views = ['' => 'Vše', 'reset' => 'Obnova hesla', 'sent' => 'Odeslané', 'unsent' => 'Bez e-mailu'];
    if ($full) {
        $views += ['pending' => 'Čekají', 'failed' => 'Chyby'];
    }
    echo '<nav class="d-flex flex-wrap gap-2 my-3" aria-label="Rychlé filtry">';
    foreach ($views as $key => $title) {
        $query = ['view' => $key, 'reference' => $filters['reference']];
        if ($person > 0) {
            $query['sportovec_id'] = $person;
        }
        if ($full) {
            $query['email'] = $filters['email'];
        }
        $active = $filters['view'] === $key;
        echo '<a class="btn btn-sm ' . ($active ? 'btn-primary' : 'btn-outline-secondary') . '" href="?'
            . mailAdminH(http_build_query($query)) . '"' . ($active ? ' aria-current="true"' : '') . '>' . $title . '</a>';
    }
    echo '</nav>';
}

function workspaceMailReadOnly(PDO $pdo, array $filters): void
{
    $person = max(0, (int)($_GET['sportovec_id'] ?? 0));
    $reference = $person ? '' : $filters['reference'];
    $filters['reference'] = $reference;
    $rows = [];
    $error = '';
    try {
        $rows = workspaceAccountMail($pdo, $person, $reference, $filters['view']);
    } catch (InvalidArgumentException | MailAdminException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = 'Historii se nepodařilo načíst. Předejte referenci správci systému.';
    }
    ?>
    <!doctype html><html lang="cs"><head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
      <title>Historie e-mailů · KIS</title>
      <?php appUiAssets(); ?>
    </head><body>
    <?php include dirname(__DIR__) . '/hlavicka.php'; ?>
    <main class="container py-4">
      <h1 class="h3">Historie e-mailů</h1>
      <p><?=staffActivePositionIs('registrar') ? 'Přihlášení členů a veřejných účtů' : 'Přihlášení pracovníků'?> · pouze ke čtení.
      Pro opakování předejte referenci odpovědnému správci.</p>
      <?php if ($person && staffActivePositionIs('registrar')): ?>
      <p><a href="sportovec_karta.php?sportovec_id=<?=$person?>&amp;tab=prihlaseni">Zpět na kartu člena #<?=$person?></a>
        · Posledních 50 zpráv vlastního účtu. U rodiče nebo žádosti bez zprávy použijte referenci.</p>
      <?php endif; ?>
      <form method="get" class="d-flex gap-2 flex-wrap align-items-end">
        <label>Reference žádosti<input class="form-control" name="reference" maxlength="32" required value="<?=mailAdminH($reference)?>"></label>
        <button class="btn btn-primary">Prověřit žádost</button>
      </form>
      <?php workspaceMailFilters($filters, false, $person); ?>
      <?php if ($error): ?><p role="alert"><?=mailAdminH($error)?></p>
      <?php elseif (!$person && !$reference): ?><p>Otevřete příslušný účet nebo zadejte celou referenci žádosti.</p>
      <?php elseif (!$rows): ?><p>V tomto rozsahu jsme žádost nenašli. Zkontrolujte referenci a typ přihlášení.</p>
      <?php endif; ?>
      <?php foreach ($rows as $item): ?>
        <article class="card card-body mb-2">
          <h2 class="h6"><?=mailAdminH($item['created_at'])?> · <?= $item['kind'] === 'reset' ? 'Obnova hesla' : 'Registrace nebo ověření účtu' ?>
          · <?=mailAdminH($item['recipient_email'])?></h2>
          <p><?=mailAdminH(workspaceMailStatus($item['status']))?></p>
          <details><summary>Podrobnosti žádosti</summary>
          <p class="text-break">Reference <?=mailAdminH($item['reference_id'] ?? '—')?> · počet pokusů <?=(int)$item['attempts']?>
          · další pokus nebo přijetí <?=mailAdminH($item['sent_at'] ?? ($item['status'] === 'pending' ? $item['available_at'] : '—'))?></p></details>
        </article>
      <?php endforeach; ?>
    </main></body></html>
    <?php
}
