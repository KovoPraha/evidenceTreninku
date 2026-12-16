<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

function boardFlagConfig(string $source, bool $enabled): string
{
    $flag = 'KIS_ANNOUNCEMENT_BOARD_ENABLED';
    $line = "define('$flag', " . ($enabled ? 'true' : 'false') . ');';
    // Accept only a single literal switch or the guarded environment fallback in config.example.php.
    $pattern = "~^([ \t]*)(?:defined\\('$flag'\\)\\s*\\|\\|\\s*)?define\\('$flag',\\s*(?:true|false|getenv\\('$flag'\\) === '1')\\);[ \t]*\\r?$~m";
    $result = preg_replace_callback($pattern, static fn (array $match): string => $match[1] . $line, $source, -1, $count);
    if ($count === 0 && !str_contains($source, $flag)) {
        $opening = '~\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)\R~';
        $result = preg_replace_callback($opening, static fn (array $match): string => $match[0] . $line . "\n", $source, 1, $count);
    }
    if (!is_string($result) || $count !== 1 || substr_count($result, $flag) !== 1 || !token_get_all($result, TOKEN_PARSE)) {
        throw new RuntimeException('Unexpected switch definition');
    }
    return $result;
}

function boardFlagPersist(string $config, string $old, string $new, string $private): void
{
    $stem = $private . '/config-board-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(8));
    $backup = $stem . '.php';
    $stage = $stem . '.next';
    if (is_link($config) || stat(dirname($config))['dev'] !== stat($private)['dev']) {
        throw new RuntimeException('Atomic replacement unavailable');
    }
    try {
        foreach ([$backup => $old, $stage => $new] as $path => $data) {
            if (file_put_contents($path, $data, LOCK_EX) !== strlen($data) || !chmod($path, 0600)
                || hash_file('sha256', $path) !== hash('sha256', $data)) {
                throw new RuntimeException('Private file verification failed');
            }
        }
        if (hash_file('sha256', $config) !== hash('sha256', $old) || !rename($stage, $config)) {
            throw new RuntimeException('Configuration changed or replacement failed');
        }
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($config, true);
        }
    } finally {
        if (is_file($stage)) {
            unlink($stage);
        }
    }
}

function boardFlagPreflight(PDO $pdo): void
{
    foreach (['announcement_board', 'announcement_board_targets', 'announcement_board_recipients',
        'announcement_board_recipient_people', 'announcement_board_dispatch', 'announcement_board_audit', 'announcement_board_attachments'] as $table) {
        $pdo->query("SELECT 1 FROM $table WHERE 1=0");
    }
    if ($pdo->query("SELECT 1 FROM announcement_board WHERE state='scheduled' LIMIT 1")->fetchColumn()
        || $pdo->query("SELECT 1 FROM announcement_board_dispatch d JOIN roster_message_recipients r ON r.message_id=d.message_id
            WHERE r.status IN ('pending','processing') LIMIT 1")->fetchColumn()) {
        throw new RuntimeException('Pending publication or dispatch');
    }
}

if (realpath($argv[0] ?? '') !== __FILE__) {
    return;
}

umask(0077);
ini_set('display_errors', '0');
ob_start();
$step = 'target';
try {
    [, $target, $action, $mode] = $argv;
    $app = realpath($target);
    $private = realpath('data/.kis-backups/config');
    if ($app === false || $private === false || str_starts_with($private . '/', $app . '/')
        || !in_array($action, ['ZAPNOUT-NASTENKU', 'VYPNOUT-NASTENKU'], true)
        || !in_array($mode, ['apply', 'verify'], true)
        || !is_file($app . '/announcement_board_admin.php') || !is_file($app . '/booking/oznameni.php')) {
        throw new RuntimeException();
    }
    $want = $action === 'ZAPNOUT-NASTENKU';
    $path = $app . '/config.php';
    $step = 'production';
    putenv('APP_HOST=kis.kovopraha.cz');
    $_SERVER['HTTP_HOST'] = $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    $_SERVER['HTTPS'] = 'on';
    $old = file_get_contents($path);
    (static function (string $file): void {
        require $file;
    })($path);
    if (!$old || !defined('JE_LOKALNE') || constant('JE_LOKALNE') !== false) {
        throw new RuntimeException();
    }
    require_once $app . '/includes/announcement_board.php';
    $pdo = new PDO(
        'mysql:host=' . constant('DB_HOST') . ';dbname=' . constant('DB_NAME') . ';charset=utf8mb4',
        (string) constant('DB_USER'),
        (string) constant('DB_PASS'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $step = 'availability';
    if (!announcementBoardReady($pdo)) {
        throw new RuntimeException();
    }
    $enabled = announcementBoardEnabled($pdo);
    $changed = false;
    if ($mode === 'verify' && $enabled !== $want) {
        throw new RuntimeException();
    }
    if ($mode === 'apply' && $enabled !== $want) {
        if ($want) {
            $step = 'preflight';
            boardFlagPreflight($pdo);
        }
        $step = 'switch';
        $new = boardFlagConfig($old, $want);
        $step = 'backup_and_replace';
        boardFlagPersist($path, $old, $new, $private);
        $changed = true;
    }
    ob_end_clean();
    echo json_encode(['ok' => true, 'mode' => $mode, 'changed' => $changed, 'backup_verified' => $changed,
        'enabled_at_read' => $enabled], JSON_THROW_ON_ERROR) . PHP_EOL;
} catch (Throwable) {
    ob_end_clean();
    fwrite(STDERR, "Board switch failed at $step.\n");
    exit(1);
}
