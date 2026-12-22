<?php

declare(strict_types=1);

require_once __DIR__ . '/ui_shell.php';
require_once __DIR__ . '/workspace_navigation.php';

function appAdminSidebar(string $position, string $route, bool $isLocal): void
{
    global $pdo;
    $document = '';
    if (isset($pdo) && $pdo instanceof PDO && $position === 'order_operator') {
        $order = match ($route) {
            'eshop_assisted_sale_admin.php' => (int)($_SESSION['assisted_last_order']['id'] ?? 0),
            'eshop_fulfillment_admin.php' => (int)($_GET['order_id'] ?? $_POST['order_id'] ?? 0),
            default => 0,
        };
        if ($order > 0) {
            $document = workspaceOrderDocumentStatus($pdo, $order);
        }
    }
    $areas = workspaceMenu($position, $isLocal);
    $restrictedWindow = $position === 'sports_lead' && function_exists('canAccess') && !canAccess('nastaveni_zadavani');
    if ($restrictedWindow) {
        foreach ($areas as $title => $items) {
            $areas[$title] = array_values(array_filter($items, static fn (array $item): bool => $item['route'] !== 'nastaveni_zadavani.php'));
        }
        $areas = array_filter($areas);
    }
    $active = workspaceParentRoute($route);
    $aliases = workspaceSearchTerms();
    $current = '';
    $terms = [];
    foreach ($areas as $title => $items) {
        foreach ($items as $item) {
            $key = $item['route'];
            $terms[$key] = implode(' ', [$title, $item['alias'] ?? '', $aliases[$key] ?? '', $item['description'] ?? '']);
            if ($key === $active) {
                $current = $title;
            }
        }
    }
    $nonce = publicShellH(app_csp_nonce());
    ?>
    <link rel="stylesheet" href="<?=publicShellH(appUiUrl('assets/journeys.css'))?>?v=2">
    <link rel="stylesheet" href="<?=publicShellH(appUiUrl('assets/workspace-tabs.css'))?>?v=1213e">
    <script nonce="<?=$nonce?>">document.body.classList.add('app-admin-shell');</script>
    <script nonce="<?=$nonce?>" defer src="<?=publicShellH(appUiUrl('assets/workspace-tabs.js'))?>?v=1213e"></script>
    <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appAdminSidebar" aria-label="Pracovní nabídka"
      data-post="<?=in_array($_POST['action'] ?? '', ['create','preview','enqueue'], true) ? 'new' : ''?>"
      data-document="<?=publicShellH($document)?>" data-position="<?=publicShellH($position)?>" data-route="<?=publicShellH($route)?>">
      <div class="offcanvas-header"><strong>Pracovní nabídka</strong>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appAdminSidebar" aria-label="Zavřít nabídku"></button>
      </div>
      <div class="offcanvas-body">
        <a class="app-sidebar-home<?= $route === 'pracovni_pozice.php' ? ' active' : '' ?>" href="<?=publicShellH(appUiUrl('pracovni_pozice.php'))?>">
          <?=publicShellH(staffPositionDefinitions()[$position]['label'] ?? 'Pracovní rozcestník')?>
        </a>
        <?php
$lookups = array_intersect_key(['sprava_sportovcu.php' => 'Sportovci','eshop_identity_admin.php' => 'Vazby a přihlášky','eshop_orders_admin.php' => 'Objednávky',
'eshop_payments_admin.php' => 'Platby', 'eshop_produkt_admin.php' => 'Produkty', 'eshop_ceny_admin.php' => 'Ceny', 'eshop_sklad_admin.php' => 'Sklad'], $terms);
    if ($lookups): ?>
<form class="small mt-2" method="get" action="<?= publicShellH(appUiUrl((string)array_key_first($lookups))) ?>">
<label class="w-100">Hledat v evidenci
<input class="form-control form-control-sm" name="q" minlength="2" maxlength="100" required autocomplete="off"
 placeholder="<?= isset($lookups['eshop_produkt_admin.php']) ? 'Název nebo kód' : 'Jméno nebo kontakt' ?>"
 value="<?= publicShellH(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>"></label>
<div class="d-flex flex-wrap gap-1 mt-1">
<?php foreach ($lookups as $destination => $caption): ?>
<button class="btn btn-light btn-sm" formaction="<?= publicShellH(appUiUrl($destination)) ?>"><?= publicShellH($caption) ?></button>
<?php endforeach; ?>
</div></form>
<?php endif; ?>
<?php if ($position === 'catalog_manager' && in_array($route, ['eshop_produkt_admin.php', 'eshop_ceny_admin.php', 'eshop_sklad_admin.php'], true)): ?>
<script nonce="<?=$nonce?>" defer src="<?=publicShellH(appUiUrl('assets/journey-catalog.js'))?>?v=1"></script>
<?php endif; ?>
<?php if ($restrictedWindow): ?>
<p class="small">Okno zadávání může změnit jen pověřený správce. O změnu požádejte správce systému.</p>
<?php endif; ?>
<label id="work-search" class="small w-100 my-2" hidden>Najít v této pozici
          <input type="search" class="form-control form-control-sm" autocomplete="off" placeholder="Název nebo úkol">
        </label>
        <section class="app-sidebar-group" id="work-results" aria-live="polite" hidden></section>
        <section class="app-sidebar-group" id="work-areas">
        <?php foreach ($areas as $title => $items):
            $open = $title === $current;
            ?>
          <a class="app-sidebar-link<?=$open ? ' active' : ''?>" href="<?=publicShellH(appUiUrl($items[0]['route']))?>"<?=$open ? ' aria-current="location"' : ''?>>
            <i class="bi bi-<?=publicShellH($items[0]['icon'])?>" aria-hidden="true"></i><span><?=publicShellH($title)?></span>
          </a>
        <?php endforeach; ?>
        </section>
        <details id="work-directory" class="app-sidebar-group">
          <summary>Všechny úkoly pozice</summary>
          <?php foreach ($areas as $title => $items): ?>
          <h2><?=publicShellH($title)?></h2>
              <?php foreach ($items as $item): ?>
          <a class="app-sidebar-link" href="<?=publicShellH(appUiUrl($item['route']))?>"
            data-description="<?=publicShellH($item['description'] ?? '')?>" data-terms="<?=publicShellH($terms[$item['route']])?>"><?=publicShellH($item['label'])?></a>
              <?php endforeach; ?>
          <?php endforeach; ?>
          <?php if ($position === 'finance_manager' && canAccess('jizdy')): ?>
          <a class="app-sidebar-link" href="<?=publicShellH(appUiUrl('jizdy/seznam.php'))?>" data-terms="Vozidla kniha jízd">Kniha jízd</a>
          <?php endif; ?>
        </details>
        <?php if ($position === 'registrar' && isset($terms['roster_whatsapp_admin.php'])): ?>
        <a class="app-sidebar-link" href="<?=publicShellH(appUiUrl('roster_whatsapp_admin.php'))?>">WhatsApp soupisek</a>
        <?php endif; ?>
        <div class="app-sidebar-footer">KOVO Praha · KIS</div>
      </div>
    </aside>
    <?php if ($current !== '' && count($areas[$current]) > 1): ?>
    <nav class="work-related" aria-label="<?=publicShellH($current)?>">
      <details>
        <summary><?=publicShellH($current)?> · související úkoly</summary>
        <div>
        <?php foreach ($areas[$current] as $item): ?>
            <?php if ($item['route'] !== $route): ?>
          <a href="<?=publicShellH(appUiUrl($item['route']))?>"><?=publicShellH($item['label'])?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        </div>
      </details>
    </nav>
    <?php endif; ?>
    <?php
}
