<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__, 2).'/includes/library/series.php';
require_once dirname(__DIR__, 2).'/includes/workspace_navigation.php';

function ksAssert(bool $ok, string $test): void
{
    if (!$ok) {
        throw new RuntimeException($test);
    }
}

final class KsSmokeConnection extends PDO
{
    public bool $interrupt = false;

    public function exec(string $statement): int|false
    {
        if ($this->interrupt && str_contains($statement, 'CREATE TABLE IF NOT EXISTS kb_series_revisions')) {
            throw new RuntimeException('Partial schema');
        }
        return parent::exec($statement);
    }
}

$mysql = in_array('--mariadb', $argv, true);
$port = (string)getenv('EVIDENCE_MARIADB_SMOKE_PORT');
if ($mysql && (getenv('GITHUB_ACTIONS') !== 'true' || !ctype_digit($port))) {
    throw new RuntimeException('Only the isolated CI service may be used');
}
$run = bin2hex(random_bytes(10));
$dbName = 'ks_test_'.$run;
$opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false];
$db = new KsSmokeConnection($mysql ? "mysql:host=127.0.0.1;port=$port;charset=utf8mb4" : 'sqlite::memory:', 'root', '', $opts);
if ($mysql) {
    $db->exec("CREATE DATABASE $dbName CHARACTER SET utf8mb4");
    $db->exec("USE $dbName");
}
$roots = [sys_get_temp_dir().'/'.$run.'-original',sys_get_temp_dir().'/'.$run.'-restored'];
$created = [];
try {
    putenv('APP_PRIVATE_STORAGE_ROOT='.$roots[0]);
    putenv('KIS_LIBRARY=1');
    putenv('KIS_LIBRARY_SERIES=1');
    putenv('KIS_LIBRARY_IMPORT_OWNER=1');
    $_SESSION = ['trener_id' => 1,'trener_session_version' => 1,'staff_active_position' => 'coach','staff_positions' => ['coach']];
    $db->exec('CREATE TABLE treneri(id INT PRIMARY KEY,jmeno VARCHAR(50),session_version INT,aktivni INT)');
    $db->exec("INSERT INTO treneri VALUES (1,'Synthetic',1,1)");
    $db->exec('CREATE TABLE staff_positions(code VARCHAR(50),active INT)');
    $db->exec("INSERT INTO staff_positions VALUES ('coach',1),('system_admin',1)");
    $db->exec('CREATE TABLE staff_user_positions(trainer_id INT,position_code VARCHAR(50))');
    $db->exec("INSERT INTO staff_user_positions VALUES (1,'coach')");
    $library = require dirname(__DIR__, 2).'/migrations/20261218210000_coach_library.php';
    $library['up']($db);
    $db->exec("INSERT INTO kb_access VALUES(1,1,'[]',1)");
    $migration = require dirname(__DIR__, 2).'/migrations/20261228123000_coach_library_series.php';
    $db->interrupt = true;
    try {
        $migration['up']($db);
        throw new LogicException('Expected interruption');
    } catch (RuntimeException $error) {
        ksAssert($error->getMessage() === 'Partial schema', 'Unexpected migration failure');
    }
    ksAssert(!$migration['verify']($db), 'Incomplete schema accepted');
    $db->interrupt = false;
    $migration['up']($db);
    $migration['up']($db);
    ksAssert($migration['verify']($db), 'Schema verification');
    $draft = kbPayload(['title' => 'Žáci','body' => '<h2>Kapitola</h2><p>[OBRÁZEK 1]</p>'], [], 1);
    ob_start();
    imagepng(imagecreatetruecolor(84, 24));
    $image = (string)ob_get_clean();
    $draft = kbPlacePictures($draft, 1, [1 => $image], [1 => 'Diagram'], 1, $created);
    $db->exec('INSERT INTO kb_articles(author) VALUES(1)');
    kbQuery($db, 'INSERT INTO kb_versions(article,owner,base_revision,payload,modified) VALUES(1,1,1,?,1)', [kbJson($draft)]);
    $s = ksWrite($db, ['op' => 'create','title' => 'Série','outline' => "První\nDruhý",'request' => bin2hex(random_bytes(16))]);
    $copy = ['series' => $s['series'],'revision' => $s['revision'],'chapter' => $s['order'][0],'op' => 'copy','kind' => 'draft',
        'target' => 1,'expected' => '1.1','request' => bin2hex(random_bytes(16))];
    $result = ksWrite($db, $copy);
    $v = ksVersion($db, 1, $result['version']);
    ksAssert($v['images'][0] !== $draft['images'][0], 'Draft storage alias');
    $file = kbPath($v['images'][0]);
    $created[] = $file;
    $bytes = file_get_contents($file);
    ksAssert(is_string($bytes) && $bytes !== '', 'Missing image');

    // Replay the owned rows into a fresh schema and use a separate media root.
    $backup = [];
    foreach (['kb_series','kb_series_revisions','kb_series_requests'] as $table) {
        $backup[$table] = $db->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);
    }
    foreach (array_reverse(array_keys($backup)) as $table) {
        $db->exec("DROP TABLE $table");
    }
    ksAssert(count(kbDrafts($db, kbActor($db))) === 1 && !kbCatalog($db, kbActor($db)), 'Old library exposed new content');
    $migration['up']($db);
    foreach ($backup as $table => $rows) {
        foreach ($rows as $record) {
            $markers = implode(',', array_fill(0, count($record), '?'));
            kbQuery($db, "INSERT INTO $table VALUES ($markers)", array_values($record));
        }
    }
    putenv('APP_PRIVATE_STORAGE_ROOT='.$roots[1]);
    $restored = kbPath($v['images'][0]);
    $created[] = $restored;
    ksAssert($restored !== $file && file_put_contents($restored, $bytes) === strlen($bytes), 'Separate storage');
    ksAssert(ksWrite($db, $copy)['repeated'], 'Lost receipt');
    $c = ksLoad($db, 1, $s['series'])['chapters'][$s['order'][0]];
    $loaded = ksVersion($db, 1, $c['text']);
    ksAssert($loaded === $v && file_get_contents(kbPath($loaded['images'][0])) === $bytes, 'Broken revision or media');
    ksAssert(str_contains($loaded['body'], 'tab=series'), 'Invalid image route');
    echo "PASS series schema interruption, recovery, isolated copy, record + image restore, retry\n";
} finally {
    if ($mysql) {
        $db->exec("DROP DATABASE $dbName");
    }
    foreach ($created as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    foreach ($roots as $root) {
        @rmdir($root.'/'.PRIVATE_STORAGE_KB);
        @rmdir($root);
    }
}
