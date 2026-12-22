<?php

declare(strict_types=1);

// Prepare a disposable, loopback-only benchmark. No live DB or local config is loaded.
use Tests\Integration\ClubCatalogImportTest;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
putenv('APP_BASE_URL=http://127.0.0.1:18975');
$repo = dirname(__DIR__, 2);
require $repo . '/vendor/autoload.php';
require_once $repo . '/tests/Integration/ClubCatalogImportTest.php';

$baseline = proc_open(
    ['git', 'show', 'd5e1265e8143bc91da85d8a8fe40b1cd5f4c7031:booking/cyklisticke_krouzky.php'],
    [1 => ['pipe', 'w'], 2 => STDERR],
    $pipes,
    $repo
);
if (!is_resource($baseline)) {
    throw new RuntimeException('Cannot start Git.');
}
$source = stream_get_contents($pipes[1]);
fclose($pipes[1]);
if (proc_close($baseline) !== 0 || !$source) {
    throw new RuntimeException('Fetch the baseline revision first.');
}
$dir = sys_get_temp_dir() . '/kis-club-images-' . bin2hex(random_bytes(6));
$web = $dir . '/web';
mkdir($web . '/booking', 0700, true);
foreach (['includes', 'assets'] as $name) {
    mkdir($web . '/' . $name, 0700);
    $from = $repo . '/' . $name;
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($files as $item) {
        if ($item->isLink()) {
            continue;
        }
        $dest = $web . '/' . $name . substr($item->getPathname(), strlen($from));
        if ($item->isDir()) {
            mkdir($dest, 0700);
        } elseif (!copy($item->getPathname(), $dest)) {
            throw new RuntimeException('Fixture copy failed.');
        }
    }
}
foreach (['csrf_helper.php', 'booking/cyklisticke_krouzky.php', 'booking/club_image.php'] as $name) {
    copy($repo . '/' . $name, $web . '/' . $name);
}
file_put_contents($web . '/booking/baseline.php', $source);
file_put_contents($web . '/db.php', <<<'PHP'
<?php
require_once __DIR__ . '/includes/session_security.php';
require_once __DIR__ . '/includes/app_url.php';
$pdo = new PDO('sqlite:' . dirname(__DIR__) . '/lab.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
PHP);
$pdo = ClubCatalogImportTest::database();
clubCatalogImport($pdo, 7, $web);
if (count(clubProgramStorefrontCatalog($pdo)) !== 26) {
    throw new RuntimeException('Expected 26 fixture cards.');
}
$pdo->exec('VACUUM INTO ' . $pdo->quote($dir . '/lab.sqlite'));
echo $web . PHP_EOL;
