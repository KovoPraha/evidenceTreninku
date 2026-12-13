<?php

declare(strict_types=1);

require_once __DIR__ . '/ui_shell.php';
require_once __DIR__ . '/workspace_navigation.php';

function appAdminSidebar(string $position, string $route, bool $isLocal): void
{
    $areas = workspaceMenu($position, $isLocal);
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
    <link rel="stylesheet" href="<?=publicShellH(appUiUrl('assets/workspace-tabs.css'))?>?v=1213a">
    <script nonce="<?=$nonce?>">document.body.classList.add('app-admin-shell');</script>
    <script nonce="<?=$nonce?>" defer src="<?=publicShellH(appUiUrl('assets/workspace-tabs.js'))?>?v=1213a"></script>
    <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appAdminSidebar" aria-label="Pracovní nabídka"
      data-post="<?=in_array($_POST['action'] ?? '', ['create','preview','enqueue'], true) ? 'new' : ''?>" data-position="<?=publicShellH($position)?>" data-route="<?=publicShellH($route)?>">
      <div class="offcanvas-header"><strong>Pracovní nabídka</strong>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appAdminSidebar" aria-label="Zavřít nabídku"></button>
      </div>
      <div class="offcanvas-body">
        <a class="app-sidebar-home<?= $route === 'pracovni_pozice.php' ? ' active' : '' ?>" href="<?=publicShellH(appUiUrl('pracovni_pozice.php'))?>">
          <?=publicShellH(staffPositionDefinitions()[$position]['label'] ?? 'Pracovní rozcestník')?>
        </a>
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
          <a class="app-sidebar-link" href="<?=publicShellH(appUiUrl($item['route']))?>" data-terms="<?=publicShellH($terms[$item['route']])?>"><?=publicShellH($item['label'])?></a>
              <?php endforeach; ?>
          <?php endforeach; ?>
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
