<?php

declare(strict_types=1);

// CLI via verified SSH. Never return raw PHP errors, paths, SQL or application rows.
if (PHP_SAPI !== 'cli') {
    exit(1);
}

function boardIncident(array $tables): array
{
    $release = 'data/.kis-deploy/releases/43cd010fcbb64d5d5197495676dcf926fc5d0b90-49604232311';
    $log = (string) ini_get('error_log');
    $paths = [$release . '/error_log', $release . '/php_errors.log'];
    if ($log !== '' && $log !== 'syslog' && !str_contains($log, '://')) {
        $paths[] = str_starts_with($log, '/') ? $log : $release . '/' . $log;
    }
    $result = ['status' => 'unavailable'];
    foreach (array_unique($paths) as $path) {
        if (!@is_file($path) || !@is_readable($path) || !($file = @fopen($path, 'rb'))) {
            continue;
        }
        $result['status'] = 'no_match';
        while (($line = fgets($file, 8192)) !== false) {
            if (!preg_match('/^\[15-Dec-2026 (?:17|18):40:\d\d [^\]]+\] migrate\.php: /', $line)) {
                continue;
            }
            preg_match('/SQLSTATE\[([0-9A-Z]{5})\].*?: (\d{3,5})\b/', $line, $code);
            preg_match('/errno: (\d{1,5})/', $line, $errno);
            $found = [];
            foreach ($tables as $table) {
                if (preg_match('/\b' . $table . '\b/', $line)) {
                    $found[] = $table;
                }
            }
            fclose($file);
            return ['status' => 'matched', 'sqlstate' => $code[1] ?? null, 'driver' => $code[2] ?? null,
                'errno' => $errno[1] ?? null, 'tables' => $found];
        }
        fclose($file);
    }
    return $result;
}

function boardInventory(PDO $pdo, array $parents, array $board): array
{
    $tables = [];
    foreach (array_merge(array_keys($parents), $board) as $name) {
        $tables[$name] = ['exists' => false, 'columns' => [], 'indexes' => [], 'foreign_keys' => []];
    }
    $all = "'" . implode("','", array_keys($tables)) . "'";
    $new = "'" . implode("','", $board) . "'";
    $queries = [
        'columns' => "SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
            FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($all)
            AND (TABLE_NAME IN ($new) OR COLUMN_KEY='PRI') ORDER BY TABLE_NAME, ORDINAL_POSITION",
        'indexes' => "SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, SUB_PART, INDEX_TYPE
            FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($new)
            ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX",
        'foreign_keys' => "SELECT k.TABLE_NAME, k.CONSTRAINT_NAME, k.COLUMN_NAME, k.REFERENCED_TABLE_NAME, k.REFERENCED_COLUMN_NAME,
            r.DELETE_RULE, r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r
            ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.TABLE_NAME=k.TABLE_NAME AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME
            WHERE k.TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME IN ($new) ORDER BY k.TABLE_NAME,k.CONSTRAINT_NAME,k.ORDINAL_POSITION",
    ];
    $meta = "SELECT TABLE_NAME, ENGINE, ROW_FORMAT, TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($all)";
    foreach ($pdo->query($meta) as $row) {
        $tables[$row['TABLE_NAME']]['exists'] = true;
        $tables[$row['TABLE_NAME']]['engine'] = $row['ENGINE'];
        $tables[$row['TABLE_NAME']]['row_format'] = $row['ROW_FORMAT'];
        $tables[$row['TABLE_NAME']]['collation'] = $row['TABLE_COLLATION'];
    }
    foreach ($queries as $key => $query) {
        foreach ($pdo->query($query) as $row) {
            $name = $row['TABLE_NAME'];
            unset($row['TABLE_NAME']);
            $tables[$name][$key][] = $row;
        }
    }
    $incompatible = [];
    foreach ($parents as $name => $type) {
        $table = $tables[$name];
        $pk = $table['columns'];
        if ($type !== null && (($table['engine'] ?? '') !== 'InnoDB' || count($pk) !== 1 || $pk[0]['COLUMN_NAME'] !== 'id'
            || preg_replace('/\(\d+\)/', '', strtolower($pk[0]['COLUMN_TYPE'])) !== $type)) {
            $incompatible[] = $name;
        }
    }
    $ledger = $pdo->query("SELECT id, checksum FROM evidence_schema_migrations
        WHERE id IN ('20261215140000_kis_announcement_board','20261215180000_club_subject_memberships') ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);
    $created = array_values(array_filter($board, static fn ($table) => $tables[$table]['exists']));
    $subjects = $pdo->query("SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
        AND TABLE_NAME IN ('club_subjects','club_subject_sections','club_subject_roster_rules','club_subject_manual_events',
            'club_subject_primary_events','club_subject_config_events','club_subject_mutex') ORDER BY TABLE_NAME")->fetchAll(PDO::FETCH_KEY_PAIR);
    $enabled = defined('KIS_ANNOUNCEMENT_BOARD_ENABLED') ? constant('KIS_ANNOUNCEMENT_BOARD_ENABLED') === true : getenv('KIS_ANNOUNCEMENT_BOARD_ENABLED') === '1';
    return ['subject_engines' => $subjects, 'board_enabled_cli' => $enabled, 'server' => $pdo->query('SELECT VERSION()')->fetchColumn(), 'tables' => $tables,
        'incompatible_original_parents' => $incompatible, 'board_tables' => $created,
        'unrecorded_ddl' => $created !== [] && !isset($ledger['20261215140000_kis_announcement_board']), 'ledger' => $ledger];
}

$parents = ['oznameni' => 'int', 'oznameni_targets' => null, 'sportovci' => 'int',
    'club_teams' => 'bigint unsigned', 'roster_messages' => 'bigint unsigned'];
$board = ['announcement_board', 'announcement_board_targets', 'announcement_board_recipients',
    'announcement_board_recipient_people', 'announcement_board_dispatch', 'announcement_board_audit', 'announcement_board_attachments'];
$incident = boardIncident(array_merge(array_keys($parents), $board));
$step = 'target';
try {
    $root = realpath((string) getenv('APP_ROOT'));
    $sha = (string) getenv('BOARD_SOURCE_SHA');
    if (getenv('APP_HOST') !== 'kis.kovopraha.cz' || $root === false || !is_file($root . '/config.php')
        || !preg_match('/^[a-f0-9]{40}$/D', $sha)) {
        throw new RuntimeException('Unexpected metadata diagnostic target.');
    }
    $_SERVER['HTTP_HOST'] = 'kis.kovopraha.cz';
    $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    $step = 'configuration';
    ob_start();
    try {
        require $root . '/config.php';
    } finally {
        ob_end_clean();
    }
    if (!defined('JE_LOKALNE') || constant('JE_LOKALNE') !== false) {
        throw new RuntimeException('Production configuration required.');
    }
    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $name) {
        if (!defined($name)) {
            throw new RuntimeException('Incomplete configuration.');
        }
    }
    $step = 'connection';
    $pdo = new PDO(
        'mysql:host=' . constant('DB_HOST') . ';dbname=' . constant('DB_NAME') . ';charset=utf8mb4',
        (string) constant('DB_USER'),
        (string) constant('DB_PASS'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false]
    );
    $step = 'metadata';
    $inventory = boardInventory($pdo, $parents, $board);
    echo json_encode(['contract' => 'board-schema-v1', 'read_only' => true, 'source_sha' => $sha,
        'at_utc' => gmdate('c'), 'incident' => $incident] + $inventory, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . PHP_EOL;
} catch (Throwable $error) {
    // Connection exception messages can contain credentials: never print them.
    file_put_contents('php://stderr', json_encode(['ok' => false, 'read_only' => true, 'step' => $step,
        'error_type' => get_class($error)], JSON_THROW_ON_ERROR) . PHP_EOL);
    exit(1);
}
