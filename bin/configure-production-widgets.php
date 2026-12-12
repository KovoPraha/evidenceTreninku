<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

const KIS_WIDGET_CONFIG_START = '// BEGIN KIS MANAGED WIDGETS PRODUCTION';
const KIS_WIDGET_CONFIG_END = '// END KIS MANAGED WIDGETS PRODUCTION';

function kisMergeWidgetConfig(string $config, string $apk, string $sha, string $version): string
{
    $settings = KIS_WIDGET_CONFIG_START . "\n"
        . "defined('KIS_WIDGET_ENABLED') || define('KIS_WIDGET_ENABLED', true);\n"
        . "defined('KIS_WIDGET_RSVP_ENABLED') || define('KIS_WIDGET_RSVP_ENABLED', true);\n"
        . 'putenv(' . var_export('KIS_WIDGET_APK_PATH=' . $apk, true) . ");\n"
        . 'putenv(' . var_export('KIS_WIDGET_APK_SHA256=' . $sha, true) . ");\n"
        . 'putenv(' . var_export('KIS_WIDGET_APK_VERSION=' . $version, true) . ");\n"
        . KIS_WIDGET_CONFIG_END;
    $block = '~\R*' . preg_quote(KIS_WIDGET_CONFIG_START, '~') . '.*?' . preg_quote(KIS_WIDGET_CONFIG_END, '~') . '\R*~s';
    $without = preg_replace($block, "\n", $config);
    if (!is_string($without) || str_contains($without, KIS_WIDGET_CONFIG_START) || str_contains($without, KIS_WIDGET_CONFIG_END)) {
        throw new RuntimeException('Invalid managed widget block.');
    }
    $opening = '~\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)\R*~';
    $merged = preg_replace_callback($opening, static fn (array $match): string => $match[1] . "\n\n" . $settings . "\n", $without, 1, $count);
    if (!is_string($merged) || $count !== 1 || token_get_all($merged, TOKEN_PARSE) === []) {
        throw new RuntimeException('Production config syntax validation failed.');
    }
    return $merged;
}

function kisPersistWidgetConfig(string $config, string $old, string $new, string $backupDir): bool
{
    if ($old === $new) {
        return false;
    }
    $suffix = gmdate('Ymd-His') . '-' . bin2hex(random_bytes(6));
    $backup = $backupDir . '/config-widgets-' . $suffix . '.php';
    $staged = dirname($config) . '/.config-widgets-' . $suffix . '.tmp';
    if (!is_dir($backupDir) || file_put_contents($backup, $old, LOCK_EX) !== strlen($old)
        || !chmod($backup, 0600) || hash_file('sha256', $backup) !== hash('sha256', $old)) {
        throw new RuntimeException('Private config backup verification failed.');
    }
    try {
        if (file_put_contents($staged, $new, LOCK_EX) !== strlen($new) || !chmod($staged, 0600)
            || hash_file('sha256', $staged) !== hash('sha256', $new)
            || hash_file('sha256', $config) !== hash('sha256', $old) || !rename($staged, $config)) {
            throw new RuntimeException('Could not replace the unchanged production configuration atomically.');
        }
    } finally {
        if (is_file($staged)) {
            unlink($staged);
        }
    }
    return true;
}

/** @param list<string> $args */
function kisActivateWidgetRelease(array $args): void
{
    if (count($args) !== 7) {
        throw new InvalidArgumentException('Widget activation requires app root, backup dir, upload suffix, SHA, version and script SHA.');
    }
    [, $app, $backups, $suffix, $hash, $version, $scriptHash] = $args;
    if (preg_match('/^[0-9]+-[0-9]+$/D', $suffix) !== 1
        || preg_match('/^[a-f0-9]{64}$/D', $hash) !== 1 || preg_match('/^[a-f0-9]{64}$/D', $scriptHash) !== 1
        || preg_match('/^[0-9]+\.[0-9]+\.[0-9]+$/D', $version) !== 1) {
        throw new InvalidArgumentException('Invalid widget release metadata.');
    }
    $appRoot = realpath($app);
    $privateDir = realpath(__DIR__ . '/widgets');
    $backupDir = realpath($backups);
    if ($appRoot === false || $privateDir === false || $backupDir === false || str_starts_with($privateDir . '/', $appRoot . '/')) {
        throw new RuntimeException('Production widget paths are not available outside the web root.');
    }
    $config = $appRoot . '/config.php';
    $script = $appRoot . '/assets/widgets/ios/KIS-Widget.js';
    if (!is_file($config) || !is_file($appRoot . '/booking/widget_api.php') || !is_file($appRoot . '/booking/widgety.php')
        || !is_file($script) || hash_file('sha256', $script) !== $scriptHash) {
        throw new RuntimeException('The expected widget release is not deployed.');
    }
    $_SERVER['HTTP_HOST'] = 'kis.kovopraha.cz';
    $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    $_SERVER['HTTPS'] = 'on';
    require $config;
    if (!defined('JE_LOKALNE') || constant('JE_LOKALNE') !== false) {
        throw new RuntimeException('A production database is required.');
    }
    require_once $appRoot . '/includes/auth_rate_limit.php';
    auth_rate_limit_pepper();
    $pdo = new PDO(
        'mysql:host=' . (string)constant('DB_HOST') . ';dbname=' . (string)constant('DB_NAME') . ';charset=utf8mb4',
        (string)constant('DB_USER'),
        (string)constant('DB_PASS'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->query('SELECT id,credential_hash,session_version,allow_rsvp FROM kis_widget_devices WHERE 1=0');
    $pdo->query('SELECT scope,key_hash FROM auth_login_limits WHERE 1=0');

    $upload = $privateDir . '/pending-' . $suffix . '.apk';
    $apk = $privateDir . '/kis-widget-' . $hash . '.apk';
    if (!is_file($apk)) {
        if (!is_file($upload) || hash_file('sha256', $upload) !== $hash
            || !chmod($upload, 0600) || !rename($upload, $apk)) {
            throw new RuntimeException('Could not publish the verified APK atomically.');
        }
    }
    if (!is_readable($apk) || hash_file('sha256', $apk) !== $hash) {
        throw new RuntimeException('Hosted APK verification failed.');
    }
    umask(0077);
    $old = file_get_contents($config);
    if ($old === false) {
        throw new RuntimeException('Production config could not be read.');
    }
    $configChanged = kisPersistWidgetConfig($config, $old, kisMergeWidgetConfig($old, $apk, $hash, $version), $backupDir);
    echo json_encode([
        'ok' => true, 'config_changed' => $configChanged, 'version' => $version, 'apk_sha256' => $hash,
        'ios_sha256' => $scriptHash, 'migration_read_check' => true,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . "\n";
}

if (realpath($argv[0] ?? '') === __FILE__) {
    try {
        kisActivateWidgetRelease($argv);
    } catch (Throwable $exception) {
        // PDO errors may include private connection parameters.
        $message = $exception instanceof PDOException ? 'The production database or migration check failed.' : $exception->getMessage();
        fwrite(STDERR, $message . "\n");
        exit(1);
    }
}
