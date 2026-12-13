<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
header('Referrer-Policy: no-referrer');

require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/csrf_helper.php';
require_once dirname(__DIR__) . '/includes/auth_rate_limit.php';
require_once dirname(__DIR__) . '/includes/kis_widget_devices.php';
require_once dirname(__DIR__) . '/includes/kis_member_announcements.php';

function kisWidgetH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$type = isset($_SESSION['sportovec_pristup_id']) ? 'child' : 'public';
$identity = auth_session_identity_definition($type);
$id = (int)($_SESSION[$identity['id_key']] ?? 0);
$version = (int)($_SESSION[$identity['version_key']] ?? 0);
$pair = is_string($_GET['pair'] ?? null) && preg_match('/^[a-f0-9]{32}$/D', $_GET['pair']) === 1 ? $_GET['pair'] : '';
$messageId = (int)($_GET['zprava'] ?? 0);
$selected = (int)($_GET['profil'] ?? 0);
$return = 'widgety.php' . ($pair !== '' ? '?pair=' . $pair
    : ($messageId > 0 ? '?zprava=' . $messageId . '&profil=' . $selected : ''));
if ($id <= 0 || $version <= 0) {
    header('Location: prihlaseni.php?redirect=' . rawurlencode($return), true, 303);
    exit;
}
if (!isset($pdo) || !$pdo instanceof PDO || !kisWidgetEnabled()) {
    http_response_code(403);
    exit('Widgety teď nejsou dostupné.');
}
$now = time();
$profiles = kisWidgetProfiles($pdo, $type, $id);
$apkFile = getenv('KIS_WIDGET_APK_PATH');
$apkDigest = getenv('KIS_WIDGET_APK_SHA256');
$apkVersion = getenv('KIS_WIDGET_APK_VERSION');
$hasApk = is_string($apkFile) && is_file($apkFile) && is_readable($apkFile)
    && is_string($apkDigest) && preg_match('/^[a-f0-9]{64}$/D', $apkDigest) === 1
    && is_string($apkVersion) && preg_match('/^[0-9]+\.[0-9]+\.[0-9]+(?:-[a-zA-Z0-9.-]+)?$/D', $apkVersion) === 1;
if (($_GET['download'] ?? '') === 'android' && $hasApk && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $stream = fopen($apkFile, 'rb');
    if ($stream === false) {
        http_response_code(503);
        exit('APK nyní není dostupný.');
    }
    $hash = hash_init('sha256');
    hash_update_stream($hash, $stream);
    if (!hash_equals($apkDigest, hash_final($hash)) || !rewind($stream)) {
        fclose($stream);
        http_response_code(503);
        exit('APK nyní není dostupný.');
    }
    session_write_close();
    header('Content-Type: application/vnd.android.package-archive');
    header('Content-Disposition: attachment; filename="KIS-widget.apk"');
    fpassthru($stream);
    fclose($stream);
    exit;
}
$feedback = '';
$manualPair = $pair === '' && !isset($_GET['pair']) && $messageId === 0;
$confirmedCode = '';
$pending = $pair !== '' ? kisWidgetPendingPair($pdo, $pair, $now) : null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    $csrf = $_POST['csrf_token'] ?? null;
    if (!is_string($csrf) || !csrf_verify($csrf)) {
        http_response_code(403);
        $feedback = 'Platnost formuláře vypršela. Otevřete jej znovu.';
    } elseif ($action === 'find' && $manualPair) {
        unset($_SESSION['widget_pair_check']);
        $code = is_string($_POST['code'] ?? null) ? trim($_POST['code']) : '';
        $ip = auth_rate_limit_request_ip();
        $owner = $type . ':' . $id;
        $allowed = auth_rate_limit_reserve_attempt($pdo, 'widget_find', $owner, $ip);
        $found = $allowed ? kisWidgetPairByCode($pdo, $code, $now) : null;
        if ($found !== null) {
            $pair = $found;
            $pending = kisWidgetPendingPair($pdo, $pair, $now);
            $_SESSION['widget_pair_check'] = ['owner' => $owner, 'id' => $pair, 'code' => $code];
            $confirmedCode = $code;
            auth_rate_limit_record_success($pdo, 'widget_find', $owner, $ip);
        } else {
            $feedback = $allowed ? 'Kód není platný nebo jednoznačný. Spusťte nové párování v telefonu.'
                : 'Příliš mnoho pokusů. Zkuste to znovu za 15 minut.';
        }
    } elseif ($action === 'approve' && ($pending !== null || $manualPair)) {
        $code = is_string($_POST['code'] ?? null) ? trim($_POST['code']) : '';
        if ($manualPair) {
            $check = $_SESSION['widget_pair_check'] ?? null;
            unset($_SESSION['widget_pair_check']);
            if (is_array($check) && $check['owner'] === $type . ':' . $id
                && $check['id'] === ($_POST['confirmed_pair'] ?? null)
                && kisWidgetPairByCode($pdo, $check['code'], $now) === $check['id']) {
                $pair = $check['id'];
                $code = $check['code'];
            }
        }
        $person = (int)($_POST['person'] ?? 0);
        $allowed = $pair !== '' && auth_rate_limit_reserve_attempt($pdo, 'widget_approve', $pair, auth_rate_limit_request_ip());
        if ($allowed && kisWidgetApprove(
            $pdo,
            $pair,
            $code,
            $type,
            $id,
            $version,
            $person,
            kisWidgetRsvpEnabled() && ($_POST['allow_rsvp'] ?? '') === '1',
            $now
        )) {
            $feedback = 'Spárováno. Vraťte se do aplikace a klepněte na Dokončit párování.';
            $pending = null;
        } else {
            $feedback = 'Spárování se nezdařilo. Zkontrolujte kód z telefonu nebo spusťte nové párování.';
        }
    } elseif ($action === 'revoke' && is_string($_POST['device'] ?? null)) {
        kisWidgetRevoke($pdo, $_POST['device'], $type, $id, $now);
        header('Location: widgety.php', true, 303);
        exit;
    }
}
$news = [];
if ($selected > 0 && isset($profiles[$selected])) {
    $news = kisMemberAnnouncements($pdo, $selected, $messageId > 0 ? 1 : 50, $messageId > 0 ? $messageId : null);
}
if ($messageId > 0 && $news === []) {
    http_response_code(404);
}
$devices = kisWidgetDevicesForOwner($pdo, $type, $id, $now);
?>
<!doctype html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Widgety KIS</title>
  <?php appUiAssets(); ?>
</head>
<body>
<?php publicShellNav(); ?>
<main class="container py-4">
  <h1>Widgety KIS</h1>
  <?php if ($pair === '' && $messageId === 0): ?><p><a href="#instalace">Návod k instalaci a párování</a></p><?php endif; ?>
  <?php if ($feedback !== ''): ?><p class="alert alert-info" role="status"><?= kisWidgetH($feedback) ?></p><?php endif; ?>
  <?php if ($manualPair && $pair === '' && $profiles !== []): ?>
  <section class="card card-body mb-4">
    <h2 class="h4">Připojit telefon</h2>
    <p>V aplikaci spusťte párování a kód opište sem. Platí 10 minut. Pokud se otevře nové okno, můžete ho zavřít.</p>
    <form method="post" action="widgety.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="find">
      <label class="form-label" for="pair-code">Kód z telefonu</label>
      <div class="input-group" style="max-width:25rem">
        <input id="pair-code" class="form-control" name="code" autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
        <button type="submit" class="btn btn-primary">Ověřit kód</button>
      </div>
    </form>
  </section>
  <?php endif; ?>
  <?php if (($manualPair || $pending !== null) && $profiles === []): ?>
  <p>Tento účet zatím nemá ověřený sportovní profil.
    <a href="prihlaseni.php?sportovec=1&amp;redirect=<?= rawurlencode($return) ?>">Přihlásit se jako sportovec</a></p>
  <?php elseif ($pending !== null): ?>
  <section class="card card-body mb-4">
    <h2 class="h4">Připojit <?= $pending['platform'] === 'ios' ? 'iPhone' : 'Android' ?></h2>
    <p>Potvrďte jen svůj telefon, na kterém jste právě spustili párování.</p>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="approve">
      <?php if ($confirmedCode !== ''): ?>
      <input type="hidden" name="confirmed_pair" value="<?= kisWidgetH($pair) ?>">
      <p>Zkontrolujte kód na telefonu <strong><?= kisWidgetH($confirmedCode) ?></strong>.</p>
      <?php else: ?>
      <label class="form-label" for="widget-code">Kód z telefonu</label>
      <input class="form-control mb-3" id="widget-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
      <?php endif; ?>
      <label class="form-label" for="widget-person">Profil ve widgetu</label>
      <select class="form-select mb-3" id="widget-person" name="person">
        <?php foreach ($profiles as $person => $name): ?><option value="<?= $person ?>"><?= kisWidgetH($name) ?></option><?php endforeach; ?>
      </select>
      <?php if (kisWidgetRsvpEnabled()): ?>
      <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="allow_rsvp" value="1" checked>
        Povolit potvrzení účasti na tréninku z widgetu
      </label>
      <?php endif; ?>
      <button class="btn btn-primary" type="submit">Připojit zařízení</button>
    </form>
    <a class="mt-2" href="widgety.php">Zadat jiný kód</a>
  </section>
  <?php elseif ($pair !== '' && $feedback === ''): ?>
  <p>Platnost párování vypršela nebo již proběhlo. <a href="widgety.php">Zadat nový kód</a></p>
  <?php endif; ?>

  <section class="mb-4" id="zpravy">
    <h2 class="h4">Zprávy</h2>
    <?php if ($messageId > 0 && $news === []): ?><p>Zpráva není dostupná.</p><?php endif; ?>
    <?php if (isset($profiles[$selected]) && $messageId === 0 && $news === []): ?><p>Pro tento profil tu zatím nejsou žádné zprávy.</p><?php endif; ?>
    <ul class="list-inline">
      <?php foreach ($profiles as $person => $name): ?>
      <li class="list-inline-item"><a href="?profil=<?= $person ?>#zpravy"><?= kisWidgetH($name) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php foreach ($news as $message): ?>
    <article class="card card-body mb-2">
      <h3 class="h5"><?= kisWidgetH($message['nazev']) ?></h3>
      <p class="text-body-secondary"><?= kisWidgetH($message['datum']) ?></p>
      <?php if ($messageId > 0): ?>
      <p><?= nl2br(kisWidgetH(kisMemberAnnouncementText((string)$message['obsah_html']))) ?></p>
      <?php else: ?>
      <a href="?profil=<?= $selected ?>&amp;zprava=<?= (int)$message['id'] ?>#zpravy">Otevřít zprávu</a>
      <?php endif; ?>
    </article>
    <?php endforeach; ?>
  </section>

  <section class="mb-4" aria-labelledby="instalace">
    <h2 class="h4" id="instalace">Návod k instalaci a párování</h2>
    <div class="row g-3 mb-4">
      <div class="col-12 col-lg-6">
        <div class="card card-body h-100">
          <h3 class="h5">Android</h3>
          <?php if ($hasApk): ?>
          <p><a class="btn btn-outline-primary" href="?download=android">Stáhnout KIS Widget pro Android</a></p>
          <ol class="mb-2">
            <li>Otevřete stažený soubor APK. Pokud telefon požádá o povolení, povolte instalaci z prohlížeče,
              ve kterém jste soubor stáhli, a potvrďte instalaci.</li>
            <li>Otevřete aplikaci <strong>KIS Widget</strong>, klepněte na <strong>Připojit KIS</strong>
              a postupujte podle <a href="#parovani">pokynů k párování</a>.</li>
            <li>Po spárování klepněte v aplikaci na <strong>Přidat widget na plochu</strong>. Pokud se nabídka neotevře,
              podržte prst na volném místě na ploše a v nabídce <strong>Widgety</strong> vyberte <strong>KIS Widget</strong>.</li>
            <li>Vyberte profil a režim <strong>Kalendář</strong>, <strong>Zprávy</strong> nebo <strong>Přehled</strong>.
              Klepněte na <strong>Uložit widget</strong>.</li>
          </ol>
          <p class="small text-break mb-0">Verze <?= kisWidgetH($apkVersion) ?> · SHA-256 <code><?= kisWidgetH($apkDigest) ?></code></p>
          <?php else: ?><p class="mb-0">Podepsaný instalační balíček pro Android teď není k dispozici.</p><?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-lg-6">
        <div class="card card-body h-100">
          <h3 class="h5">iPhone</h3>
          <p><a class="btn btn-outline-primary" href="../assets/widgets/ios/KIS-Widget.js" download>Stáhnout skript pro iPhone</a></p>
          <ol class="mb-0">
            <li>Nainstalujte <a href="https://apps.apple.com/cz/app/scriptable/id1405459188">Scriptable z App Storu</a> a stáhněte skript KIS.</li>
            <li>V aplikaci Soubory u staženého skriptu zvolte <strong>Sdílet</strong> a vyberte <strong>Scriptable</strong>,
              pokud je v nabídce. Jinak v Scriptable vytvořte přes <strong>+</strong> skript <strong>KIS Widget</strong>
              a vložte do něj celý text staženého souboru.</li>
            <li>Spusťte skript v Scriptable, pro první widget vyberte <strong>Profil 1</strong> a klepněte na
              <strong>Otevřít KIS</strong>. Pokračujte podle <a href="#parovani">pokynů k párování</a>.</li>
            <li>Podržte prst na ploše, klepněte na <strong>Upravit</strong> a <strong>Přidat widget</strong>.
              Vyberte <strong>Scriptable</strong> a pro první použití zvolte střední velikost.</li>
            <li>Podržte přidaný widget, zvolte <strong>Upravit widget</strong> a v poli <strong>Script</strong> vyberte skript KIS.
              Prázdné pole <strong>Parameter</strong> zobrazí kalendář. Pro zprávy zadejte <code>messages</code>,
              pro kombinovaný přehled <code>overview</code>.</li>
          </ol>
        </div>
      </div>
    </div>

    <h3 class="h5" id="parovani">Jak propojit telefon s účtem KIS</h3>
    <ol>
      <li>Na této stránce opište šestimístný kód z telefonu, klepněte na <strong>Ověřit kód</strong>
        nebo použijte přímo odkaz z aplikace
        a v poli <strong>Profil ve widgetu</strong> vyberte správného sportovce.</li>
      <li>Pokud chcete měnit účast z widgetu a formulář tuto možnost nabízí, ponechte povolení zaškrtnuté.
        Potvrďte tlačítkem <strong>Připojit zařízení</strong>.</li>
      <li>Na Androidu se vraťte do aplikace KIS Widget. Na iPhonu se vraťte do Scriptable a spusťte skript znovu.
        Pak klepněte na <strong>Dokončit párování</strong>.</li>
    </ol>
    <p>Pokud kód vyprší, spusťte v telefonu nové párování. Přístup můžete kdykoli zrušit v části <a href="#zarizeni">Připojená zařízení</a>.</p>

    <h3 class="h5">Jak potvrdit účast</h3>
    <p>U nejbližšího tréninku mohou být podle velikosti widgetu k dispozici volby <strong>Budu</strong>, <strong>Nebudu</strong>
      a <strong>Nevím</strong>. Pokud je widget nezobrazuje, klepněte na název tréninku a změňte účast v KIS.</p>
  </section>
  <section class="mb-4" aria-labelledby="zarizeni">
    <h2 class="h4" id="zarizeni">Připojená zařízení</h2>
    <?php if ($devices === []): ?><p>Žádné aktivní zařízení.</p><?php endif; ?>
    <?php foreach ($devices as $device): ?>
    <form method="post" action="widgety.php" class="card card-body mb-2">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="revoke">
      <input type="hidden" name="device" value="<?= kisWidgetH($device['id']) ?>">
      <p><?= $device['platform'] === 'ios' ? 'iPhone' : 'Android' ?>
        · <?= kisWidgetH($profiles[(int)$device['person_id']] ?? 'Neaktivní profil') ?>
        · Platí do <?= kisWidgetH(date('j. n. Y', (int)$device['expires_at'])) ?></p>
      <div><button class="btn btn-outline-danger" type="submit">Odpojit zařízení</button></div>
    </form>
    <?php endforeach; ?>
  </section>
</main>
</body>
</html>
