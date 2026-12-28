<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require_once __DIR__ . '/board-flag.php';

function libraryPilotConfig(string $source, bool $enabled): string
{
    return libraryPilotFlags($source, ['KIS_LIBRARY_STATS' => false, 'KIS_LIBRARY_TIME' => false, 'KIS_LIBRARY' => $enabled]);
}

function librarySeriesFlags(string $action): array
{
    $stage = match ($action) {
        'series-off' => 0,
        'series-web' => 1,
        'series-read' => 2,
        'series-write' => 3,
    };
    return ['KIS_LIBRARY_SERIES' => $stage >= 1, 'KIS_SERIES_READ' => $stage >= 2, 'KIS_SERIES_WRITE' => $stage === 3];
}

function libraryPilotFlags(string $source, array $flags): string
{
    foreach ($flags as $flag => $value) {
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
    if (!token_get_all($source, TOKEN_PARSE)) {
        throw new RuntimeException('Empty configuration');
    }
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

// No grant path. Only an existing, unambiguous active coach with a current appointment qualifies.
function libraryPasteOwner(PDO $db, #[SensitiveParameter] string $login): int
{
    kbCheck(trim($login) !== '' && strlen($login) <= 254);
    $query = 'SELECT id FROM treneri WHERE aktivni=1 AND (jmeno=? OR email=?)';
    $matches = kbQuery($db, $query, [$login,$login])->fetchAll(PDO::FETCH_COLUMN);
    kbCheck(count($matches) === 1, 'login_not_unique_or_missing');
    $id = (int)$matches[0];
    kbCheck($id > 0 && !empty(kbCoaches($db, $id)[$id]['chief']), 'grant_missing');
    return $id;
}

function libraryPasteConfig(string $source, int $id): string
{
    kbCheck($id >= 0);
    $value = $id > 0 ? (string)$id : '';
    $line = "define('KIS_LIBRARY_IMPORT_OWNER', '$value');";
    $pattern = "~^([ \t]*)define\\('KIS_LIBRARY_IMPORT_OWNER',\\s*'([0-9]*)'\\);[ \t]*\\r?$~m";
    $next = preg_replace_callback($pattern, static function (array $m) use ($line, $value): string {
        kbCheck($value === '' || $m[2] === '' || $m[2] === $value, 'other_owner');
        return $m[1].$line;
    }, $source, -1, $count);
    if ($count === 0 && !str_contains($source, 'KIS_LIBRARY_IMPORT_OWNER')) {
        $next = preg_replace_callback(
            '~\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)\R~',
            static fn (array $m): string => $m[0].$line."\n",
            $source,
            1,
            $count
        );
    }
    kbCheck(is_string($next) && $count === 1 && substr_count($next, 'KIS_LIBRARY_IMPORT_OWNER') === 1 && (bool)token_get_all($next, TOKEN_PARSE));
    return $next;
}

function libraryDraftConfig(string $source, string $auth, bool $editor = false): string
{
    kbCheck($auth === '' || preg_match('/^[1-9][0-9]*:[a-f0-9]{64}$/D', $auth) === 1);
    $name = $editor ? 'KIS_LIBRARY_EDIT_AUTH' : 'KIS_LIBRARY_DRAFT_AUTH';
    $line = "define('$name', '$auth');";
    $pattern = "~^([ \t]*)define\\('$name',\\s*'(?:[1-9][0-9]*:[a-f0-9]{64})?'\\);[ \t]*\\r?$~m";
    $next = preg_replace_callback($pattern, static fn (array $m): string => $m[1].$line, $source, -1, $count);
    if ($count === 0 && !str_contains($source, $name)) {
        $next = preg_replace_callback(
            '~\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)\R~',
            static fn (array $m): string => $m[0].$line."\n",
            $source,
            1,
            $count
        );
    }
    kbCheck(is_string($next) && $count === 1 && substr_count($next, $name) === 1 && (bool)token_get_all($next, TOKEN_PARSE));
    return $next;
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
        || !in_array($action, ['enable', 'disable', 'paste-on', 'paste-off', 'draft-on', 'draft-off', 'edit-on', 'edit-off',
            'series-off', 'series-web', 'series-read', 'series-write'], true)
        || !in_array($mode, ['apply', 'verify'], true)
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
    if (str_starts_with($action, 'series-')) {
        $step = 'series_config';
        $flags = librarySeriesFlags($action);
        $new = libraryPilotFlags($old, $flags);
        $enabled = $flags['KIS_LIBRARY_SERIES'];
        if ($enabled) {
            require_once $app.'/includes/library/intake_bridge.php';
            kbCheck(kbEnabled() && !kbFlag('KIS_LIBRARY_STATS') && !kbFlag('KIS_LIBRARY_TIME'));
            $step = 'series_schema';
            $db = new PDO(
                'mysql:host='.constant('DB_HOST').';dbname='.constant('DB_NAME').';charset=utf8mb4',
                (string)constant('DB_USER'),
                (string)constant('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]
            );
            $file = $app.'/migrations/20261228123000_coach_library_series.php';
            $migration = require $file;
            $checksum = kbQuery($db, 'SELECT checksum FROM evidence_schema_migrations WHERE id=?', [$migration['id']])->fetchColumn();
            kbCheck($checksum === hash_file('sha256', $file) && $migration['verify']($db));
            $step = 'series_owner';
            [$login, $digest] = explode("\n", (string)stream_get_contents(STDIN), 2);
            $id = libraryPasteOwner($db, $login);
            $actors = kbCoaches($db);
            kbCheck(array_keys(array_filter($actors, 'kbIntakeOwner')) === [$id]);
            if ($flags['KIS_SERIES_READ']) {
                kbCheck(preg_match('/^[a-f0-9]{64}$/D', $digest) === 1);
                foreach (['KIS_LIBRARY_DRAFT_AUTH', 'KIS_LIBRARY_EDIT_AUTH'] as $name) {
                    kbCheck(hash_equals(kbIntakeSetting($name), $id.':'.$digest));
                }
            }
            $step = 'series_read';
            $page = ksRead($db, $id, ['op' => 'read','series' => 0,'chapter' => '','offset' => 0], kbCatalog($db, $actors[$id]));
            kbCheck(is_array($page['items']));
        }
        $step = 'series_switch';
        $changed = $mode === 'apply' && $old !== $new;
        if ($changed) {
            boardFlagPersist($path, $old, $new, $private);
        }
        if ($mode === 'verify') {
            kbCheck($old === $new);
            foreach ($flags as $name => $value) {
                kbCheck(kbFlag($name) === $value);
            }
            if ($enabled) {
                kbCheck(array_keys(array_filter($actors, 'ksAllowed')) === [$id]);
            }
        }
        ob_end_clean();
        echo json_encode(['ok' => true,'mode' => $mode,'release' => $release,'backup_and_change' => $changed,
            'eligible_count' => $mode === 'verify' ? (int)$enabled : null,'enabled_at_read' => kbEnabled(),'stats' => kbFlag('KIS_LIBRARY_STATS'),
            'time' => kbFlag('KIS_LIBRARY_TIME'),'grant_created' => false,'series' => $action], JSON_THROW_ON_ERROR).PHP_EOL;
        exit(0);
    }
    $editor = in_array($action, ['edit-on','edit-off'], true);
    if ($editor || $action === 'draft-on' || $action === 'draft-off') {
        $step = 'draft';
        require_once $app.'/includes/library/intake_bridge.php';
        $auth = '';
        if ($action === 'draft-on' || $action === 'edit-on') {
            kbCheck(kbEnabled() && !kbFlag('KIS_LIBRARY_STATS') && !kbFlag('KIS_LIBRARY_TIME'));
            [$login, $digest] = explode("\n", (string)stream_get_contents(STDIN), 2);
            kbCheck(preg_match('/^[a-f0-9]{64}$/D', $digest) === 1);
            $db = new PDO(
                'mysql:host='.constant('DB_HOST').';dbname='.constant('DB_NAME').';charset=utf8mb4',
                (string)constant('DB_USER'),
                (string)constant('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]
            );
            $id = libraryPasteOwner($db, $login);
            kbCheck((string)$id === kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER'));
            $auth = $id.':'.$digest;
            kbCheck(!$editor || (function_exists('kbEditorCredential') && hash_equals(kbIntakeSetting('KIS_LIBRARY_DRAFT_AUTH'), $auth)));
        }
        $readVerified = false;
        $step = 'draft_config';
        $new = libraryDraftConfig($old, $auth, $editor);
        if (!$editor && $auth === '' && str_contains($old, 'KIS_LIBRARY_EDIT_AUTH')) {
            $new = libraryDraftConfig($new, '', true);
        }
        $changed = $mode === 'apply' && $new !== $old;
        if ($changed) {
            boardFlagPersist($path, $old, $new, $private);
        }
        if ($mode === 'verify') {
            kbCheck($old === $new && kbIntakeSetting($editor ? 'KIS_LIBRARY_EDIT_AUTH' : 'KIS_LIBRARY_DRAFT_AUTH') === $auth);
            if ($action === 'edit-on') {
                $step = 'editor_read';
                $page = kbEditorSearch($db, $id, ['operation' => 'search','query' => '','scope' => 'article','offset' => 0]);
                if ($page['items']) {
                    $v = kbEditorSource($db, $id, $page['items'][0]);
                    [, $parts] = kbEditorParts($v['body']);
                    kbCheck(kbEditorRead($v, $parts, '', 0)['id'] === $page['items'][0]['id']);
                }
                $readVerified = true;
            }
        }
        ob_end_clean();
        echo json_encode(['ok' => true,'mode' => $mode,'release' => $release,'backup_and_change' => $changed,
            'editor_read_verified' => $readVerified,'edit_access_changed' => $editor,'operation_enabled' => $auth !== '','enabled_at_read' => kbEnabled(),'stats' => kbFlag('KIS_LIBRARY_STATS'),
            'time' => kbFlag('KIS_LIBRARY_TIME'),'grant_created' => false], JSON_THROW_ON_ERROR).PHP_EOL;
        exit(0);
    }
    if ($action === 'paste-on' || $action === 'paste-off') {
        $step = 'paste';
        require_once $app.'/includes/library/intake.php';
        kbCheck(kbEnabled() && !kbFlag('KIS_LIBRARY_STATS') && !kbFlag('KIS_LIBRARY_TIME'));
        $id = 0;
        $eligible = [];
        if ($action === 'paste-on') {
            $step = 'account';
            $db = new PDO(
                'mysql:host='.constant('DB_HOST').';dbname='.constant('DB_NAME').';charset=utf8mb4',
                (string)constant('DB_USER'),
                (string)constant('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]
            );
            $id = libraryPasteOwner($db, trim((string)stream_get_contents(STDIN)));
            $step = 'eligibility';
            $existing = kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER');
            kbCheck($existing === '' || $existing === (string)$id);
            $eligible = array_keys(array_filter(kbCoaches($db), 'kbIntakeOwner'));
            kbCheck(!$eligible || $eligible === [$id]);
            $sample = kbInputPayload(KB_INPUT_EXAMPLE);
            kbCheck(count($sample['outline']) === 2 && $sample['groups'] === []);
        }
        $step = 'paste_config';
        $new = libraryPasteConfig($old, $id);
        $changed = $mode === 'apply' && $new !== $old;
        if ($changed) {
            boardFlagPersist($path, $old, $new, $private);
        }
        if ($mode === 'verify') {
            kbCheck($old === $new && kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER') === ($id ? (string)$id : ''));
            kbCheck($eligible === ($id ? [$id] : []));
        }
        ob_end_clean();
        echo json_encode(['ok' => true,'mode' => $mode,'release' => $release,'backup_and_change' => $changed,
            'eligible_count' => count($eligible),'enabled_at_read' => kbEnabled(),'stats' => kbFlag('KIS_LIBRARY_STATS'),
            'time' => kbFlag('KIS_LIBRARY_TIME'),'grant_created' => false], JSON_THROW_ON_ERROR).PHP_EOL;
        exit(0);
    }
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
