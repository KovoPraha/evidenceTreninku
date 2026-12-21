<?php
declare(strict_types=1);

require_once __DIR__ . '/app_url.php';
require_once __DIR__ . '/session_security.php';
require_once dirname(__DIR__) . '/csrf_helper.php';

function appUiBasePath(): string
{
    $path = (string)(parse_url(appCanonicalBaseUrl(), PHP_URL_PATH) ?: '');
    return rtrim('/' . ltrim($path, '/'), '/');
}

function appUiUrl(string $path): string
{
    return appUiBasePath() . '/' . ltrim($path, '/');
}

function appUiAssets(): void
{
    static $rendered = false;
    if ($rendered) {
        return;
    }
    $rendered = true;
    $root = dirname(__DIR__);
    $versions = require $root . '/includes/ui_asset_versions.php';
    $bootstrapCssVersion = $versions['assets/vendor/bootstrap/bootstrap.min.css'];
    $bootstrapJsVersion = $versions['assets/vendor/bootstrap/bootstrap.bundle.min.js'];
    $iconsVersion = $versions['assets/vendor/bootstrap-icons/font/bootstrap-icons.css'];
    $cssVersion = $versions['assets/app-ui.css'];
    $jsVersion = $versions['assets/app-ui.js'];
    $bootstrapCss = htmlspecialchars(appUiUrl('assets/vendor/bootstrap/bootstrap.min.css') . '?v=' . rawurlencode($bootstrapCssVersion), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $bootstrapJs = htmlspecialchars(appUiUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js') . '?v=' . rawurlencode($bootstrapJsVersion), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $icons = htmlspecialchars(appUiUrl('assets/vendor/bootstrap-icons/font/bootstrap-icons.css') . '?v=' . rawurlencode($iconsVersion), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $css = htmlspecialchars(appUiUrl('assets/app-ui.css') . '?v=' . rawurlencode($cssVersion), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $js = htmlspecialchars(appUiUrl('assets/app-ui.js') . '?v=' . rawurlencode($jsVersion), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $nonce = htmlspecialchars(app_csp_nonce(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $favicon = htmlspecialchars(appUiUrl('assets/kovo-praha-logo.png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<link rel="icon" type="image/png" href="' . $favicon . '">';
    echo '<link href="' . $bootstrapCss . '" rel="stylesheet">';
    echo '<link href="' . $icons . '" rel="stylesheet">';
    echo '<link href="' . $css . '" rel="stylesheet">';
    echo '<link rel="stylesheet" href="'.htmlspecialchars(appUiUrl('assets/journeys.css'), ENT_QUOTES, 'UTF-8').'?v=1">';
    echo '<script nonce="' . $nonce . '" src="' . $bootstrapJs . '"></script>';
    echo '<script nonce="' . $nonce . '" defer src="' . $js . '"></script>';
}

function publicShellH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function publicShellNav(string $active = ''): void
{
    $customer = isset($_SESSION['verejny_uzivatel_id']);
    $athlete = isset($_SESSION['sportovec_pristup_id']);
    $trainer = isset($_SESSION['trener_id']);
    $items = [
        'home' => ['Domů', 'index.php'],
        'programs' => ['Kroužky', 'booking/cyklisticke_krouzky.php'],
        'shop' => ['E-shop', 'booking/eshop.php'],
        'training' => ['Tréninky', 'booking/treninky.php'],
        'calendar' => ['Akce a kalendář', 'booking/klubovy_kalendar.php'],
        'lessons' => ['Individuální lekce', 'booking/kalendar.php'],
        'velodrome' => ['Velodrom', 'booking/velodrom.php'],
    ];
    ?>
    <nav class="app-public-nav navbar navbar-expand-xxl bg-white border-bottom shadow-sm" aria-label="Klubový portál">
      <div class="container<?= $customer || $athlete ? ' app-public-account-nav' : '' ?>">
        <a class="navbar-brand app-brand-link" href="<?=
 publicShellH(appUiUrl('index.php')) ?>" aria-label="KOVO Praha – úvodní stránka"><span class="app-brand-logo" aria-hidden="true"><img src="<?=
 publicShellH(appUiUrl('assets/kovo-praha-logo.png')) ?>" alt="" width="500" height="167"></span></a>
        <?php if ($customer || $athlete): ?>
          <a class="btn btn-primary btn-sm app-mobile-account-home d-md-none" href="<?=
 publicShellH(appUiUrl($customer ? 'booking/sportovni_prehled.php' : 'booking/muj_sport.php')) ?>"><?= $customer ? 'Můj přehled' : 'Můj sport' ?></a>
        <?php endif; ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appPublicNav"
                aria-controls="appPublicNav" aria-expanded="false" aria-label="Otevřít hlavní nabídku">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="appPublicNav">
          <ul class="navbar-nav me-auto mb-2 mb-xxl-0">
            <?php foreach ($items as $key => [$label, $href]): ?>
              <li class="nav-item"><a class="nav-link<?=
 $active === $key ? ' active fw-semibold' : '' ?>" href="<?=
 publicShellH(appUiUrl($href)) ?>"<?=
 $active === $key ? ' aria-current="page"' : '' ?>><?=
 publicShellH($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <div class="d-flex flex-column flex-xxl-row align-items-stretch align-items-xxl-center gap-2 ms-xxl-2 pb-2 pb-xxl-0">
            <?php if ($customer): ?>
              <a class="btn btn-outline-primary btn-sm app-desktop-account-home"
                 href="<?= publicShellH(appUiUrl('booking/sportovni_prehled.php')) ?>"><i class="bi bi-person-heart me-1"></i>Můj přehled</a>
              <details class="dropdown app-account-menu">
                <summary class="btn btn-outline-secondary btn-sm dropdown-toggle"><i class="bi bi-person-circle me-1"></i>Můj účet</summary>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/verejny_profil.php')) ?>">Profil</a></li>
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/moje_osoby.php')) ?>">Moje osoby</a></li>
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/moje_programy.php')) ?>">Moje kroužky</a></li>
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/moje_programy.php#prvni-navsteva')) ?>">První návštěva</a></li>
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/moje_rezervace.php')) ?>">Rezervace</a></li>
                  <li><a class="dropdown-item" href="<?= publicShellH(appUiUrl('booking/moje_objednavky.php')) ?>">Objednávky</a></li>
                </ul>
              </details>
            <?php endif; ?>
            <?php if ($athlete): ?>
              <a class="btn btn-outline-primary btn-sm<?= $customer ? '' : ' app-desktop-account-home' ?>"
                 href="<?= publicShellH(appUiUrl('booking/muj_sport.php')) ?>"><i class="bi bi-activity me-1"></i>Můj sport</a>
            <?php endif; ?>
            <?php if ($trainer): ?>
              <a class="btn btn-outline-primary btn-sm" href="<?= publicShellH(appUiUrl('index.php')) ?>"><i class="bi bi-speedometer2 me-1"></i>Evidence</a>
            <?php endif; ?>
            <?php if (!$customer && !$athlete && !$trainer): ?>
              <a class="btn btn-primary btn-sm" href="<?= publicShellH(appUiUrl('booking/prihlaseni.php')) ?>">Přihlásit se</a>
            <?php elseif ($athlete && !$customer && !$trainer): ?>
              <form method="post" action="<?=
 publicShellH(appUiUrl('booking/sportovec_odhlaseni.php')) ?>" class="d-inline"><?=
 csrf_field() ?><button class="btn btn-outline-danger btn-sm w-100">Odhlásit</button></form>
            <?php else: ?>
              <form method="post" action="<?=
 publicShellH(appUiUrl('booking/odhlaseni.php')) ?>" class="d-inline"><?=
 csrf_field() ?><button class="btn btn-outline-danger btn-sm w-100">Odhlásit</button></form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <?php
}

function publicShellFooter(): void
{
    ?>
    <footer class="app-public-footer border-top mt-5 py-4">
      <div class="container d-flex flex-wrap justify-content-between gap-2 small text-muted">
        <span>Klubový portál Kovopraha</span>
        <span><a href="<?=
 publicShellH(appUiUrl('index.php')) ?>">Domů</a> · <a href="<?=
 publicShellH(appUiUrl('booking/cyklisticke_krouzky.php')) ?>">Kroužky</a> · <a href="<?=
 publicShellH(appUiUrl('booking/kalendar.php')) ?>">Individuální lekce</a> · <a href="<?=
 publicShellH(appUiUrl('booking/treninky.php')) ?>">Veřejné tréninky</a> · <a href="<?=
 publicShellH(appUiUrl('booking/eshop.php')) ?>">E-shop</a></span>
      </div>
    </footer>
    <?php
}
