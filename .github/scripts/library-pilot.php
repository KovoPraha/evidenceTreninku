<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require_once __DIR__ . '/board-flag.php';

function libraryPilotConfig(string $source, bool $enabled): string
{
    foreach (['KIS_LIBRARY_STATS' => false, 'KIS_LIBRARY_TIME' => false, 'KIS_LIBRARY' => $enabled] as $flag => $value) {
        $line = "define('$flag', " . ($value ? 'true' : 'false') . ');';
        $pattern = "~^([ \t]*)(?:defined\\('$flag'\\)\\s*\\|\\|\\s*)?define\\('$flag',\\s*(?:true|false|getenv\\('$flag'\\) === '1')\\);[ \t]*\\r?$~m";
        $next = preg_replace_callback($pattern, static fn (array $m): string => $m[1] . $line, $source, -1, $count);
        if ($count === 0 && !preg_match("~\\b$flag\\b~", $source)) {
            $next = preg_replace_callback(
                '~\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)\R~',
                static fn (array $m): string => $m[0] . $line . "\n",
                $source,
                1,
                $count
            );
        }
        if (!is_string($next) || $count !== 1 || preg_match_all("~\\b$flag\\b~", $next) !== 1) {
            throw new RuntimeException('Unexpected configuration');
        }
        $source = $next;
    }
    token_get_all($source, TOKEN_PARSE);
    return $source;
}

// Use the same unique active login as login.php. Never infer a name from a slug, email prefix or role.
function libraryPilotChief(PDO $db, #[SensitiveParameter] string $login, bool $apply): bool
{
    kbCheck(trim($login) !== '' && strlen($login) <= 254);
    $query = 'SELECT id FROM treneri WHERE aktivni=1 AND (jmeno=? OR email=?)' . staffAccessLockClause($db);
    $matches = kbQuery($db, $query, [$login, $login])->fetchAll(PDO::FETCH_COLUMN);
    kbCheck(count($matches) === 1, 'login_not_unique_or_missing');
    $id = (int)$matches[0];
    $people = kbCoaches($db);
    kbCheck(isset($people[$id]), 'coach_not_assigned');
    $chiefs = array_filter(array_column($people, 'chief'));
    if ($people[$id]['chief']) {
        kbCheck(count($chiefs) === 1, 'multiple_chiefs');
        return false;
    }
    kbCheck(!$chiefs && !$db->query('SELECT 1 FROM kb_access WHERE chief<>0 LIMIT 1')->fetchColumn(), 'other_chief');
    kbCheck($apply && $db->inTransaction(), 'grant_missing');
    if ($people[$id]['revision']) {
        kbQuery($db, 'UPDATE kb_access SET chief=1,revision=revision+1 WHERE trainer_id=?', [$id]);
    } else {
        kbQuery($db, "INSERT INTO kb_access(trainer_id,chief,audiences,revision) VALUES(?,1,'[]',1)", [$id]);
    }
    kbAudit($db, 0, 'first_chief_cli', $id);
    return true;
}

if (realpath($argv[0] ?? '') !== __FILE__) {
    return;
}

umask(0077);
ini_set('display_errors', '0');
ob_start();
$step = 'target';
try {
    [, $target, $action, $mode, $release] = $argv;
    $app = realpath($target);
    $private = realpath('data/.kis-backups/config');
    if (!$app || !$private || str_starts_with($private.'/', $app.'/')
        || !in_array($action, ['enable', 'disable'], true) || !in_array($mode, ['apply', 'verify'], true)
        || !preg_match('/^[a-f0-9]{40}$/D', $release) || !is_file($app . '/coach_library.php')) {
        throw new RuntimeException();
    }
    $step = 'release';
    $live = json_decode((string)file_get_contents($app . '/var/deployment.json'), true, 16, JSON_THROW_ON_ERROR);
    if ($live['sha'] !== $release) {
        throw new RuntimeException();
    }
    $step = 'config';
    putenv('APP_HOST=kis.kovopraha.cz');
    $_SERVER['HTTP_HOST'] = $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    $_SERVER['HTTPS'] = 'on';
    $path = $app . '/config.php';
    $old = file_get_contents($path);
    (static function (string $file): void {
        require $file;
    })($path);
    if (!$old || !defined('JE_LOKALNE') || constant('JE_LOKALNE') !== false) {
        throw new RuntimeException();
    }
    require_once $app . '/includes/library/media.php';
    $enable = $action === 'enable';
    $new = libraryPilotConfig($old, $enable);
    $granted = $changed = false;
    if ($enable) {
        $step = 'schema';
        $db = new PDO(
            'mysql:host=' . constant('DB_HOST') . ';dbname=' . constant('DB_NAME') . ';charset=utf8mb4',
            (string)constant('DB_USER'),
            (string)constant('DB_PASS'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
        );
        $file = $app . '/migrations/20261218210000_coach_library.php';
        $migration = require $file;
        $checksum = kbQuery($db, 'SELECT checksum FROM evidence_schema_migrations WHERE id=?', [$migration['id']])->fetchColumn();
        kbCheck($checksum === hash_file('sha256', $file) && $migration['verify']($db));
        $step = 'storage';
        foreach (['fileinfo','mbstring','dom','gd','zip'] as $extension) {
            kbCheck(extension_loaded($extension));
        }
        if ($mode === 'apply') {
            privateStorageEnsureDirectory(PRIVATE_STORAGE_KB);
        }
        $dir = privateStorageRoot() . DIRECTORY_SEPARATOR . PRIVATE_STORAGE_KB;
        kbCheck(!is_link($dir) && is_dir($dir) && is_writable($dir));
        $step = 'statistics';
        kbCheck(!kbFlag('KIS_LIBRARY_STATS') && !kbFlag('KIS_LIBRARY_TIME'));
        kbCheck(!$db->query('SELECT 1 FROM kb_visits LIMIT 1')->fetchColumn());
        $step = 'account';
        $login = trim((string)stream_get_contents(STDIN));
        if ($mode === 'apply') {
            $granted = staffAccessTransaction($db, static fn (): bool => libraryPilotChief($db, $login, true));
        } else {
            libraryPilotChief($db, $login, false);
        }
    }
    $step = 'switch';
    if ($mode === 'apply' && $new !== $old) {
        // Reuse the board workflow's atomic, hash-verified private backup implementation.
        boardFlagPersist($path, $old, $new, $private);
        $changed = true;
    }
    if ($mode === 'verify') {
        kbCheck($old === $new && kbEnabled() === $enable && !kbFlag('KIS_LIBRARY_STATS') && !kbFlag('KIS_LIBRARY_TIME'));
    }
    ob_end_clean();
    echo json_encode(['ok' => true, 'mode' => $mode, 'release' => $release, 'backup_and_change' => $changed, 'grant_created' => $granted,
        'unique_chief_checked' => $enable, 'enabled_at_read' => kbEnabled(), 'stats' => kbFlag('KIS_LIBRARY_STATS'),
        'time' => kbFlag('KIS_LIBRARY_TIME')], JSON_THROW_ON_ERROR) . PHP_EOL;
} catch (Throwable $e) {
    ob_end_clean();
    if ($step === 'account' && $e instanceof DomainException && in_array($e->getMessage(), [
        'login_not_unique_or_missing', 'coach_not_assigned', 'multiple_chiefs', 'other_chief', 'grant_missing',
    ], true)) {
        $step = $e->getMessage();
    }
    fwrite(STDERR, "Library pilot stopped at $step.\n");
    exit(1);
}
