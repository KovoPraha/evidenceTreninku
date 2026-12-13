<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__, 2);
$base = '01b2ca386a221f34ed6300148192c9af2cf4e7d9';
// Revisions with intentionally changed forms. The asset profiles still check rendered output and duplicate CSS.
$reviewed = [
    'prihlaseni.php' => ['43549cc9ac094180e22cdb658f1b26b0278511d1f2dd2455c9483a78c7ad0921', 'KIS-WIDGET-02'],
    'registrace.php' => ['126dd6505194d8a0bb6fe9a5f83250bf456394cadfb65bc580c0f64ab34627f4', 'UI-UX-AUDIT-01'],
    'sportovec_prihlaseni.php' => ['4b42d0e5ca29d8f83d0f087da8cd38b441d88080806b3893991eb9fc5cfc03f6', 'KIS-WIDGET-02'],
    'zapomenute_heslo.php' => ['9159f5bea9cce91b07d97653509f5149a873763a98fdd5e8006d3cd8bc57e223', 'AUTH-MAIL-04'],
];
$duplicate = '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"';
$report = [];
foreach ($reviewed as $name => [$approvedHash, $revision]) {
    $path = 'booking/' . $name;
    $process = proc_open(['git', 'show', $base . ':' . $path], [1 => ['pipe', 'w'], 2 => STDERR], $pipes, $root);
    if (!is_resource($process)) {
        throw new RuntimeException('Canonical source unavailable.');
    }
    $before = (string) stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || substr_count($before, $duplicate) !== 1) {
        throw new RuntimeException('Cannot find one canonical duplicate: ' . $path);
    }
    $after = str_replace("\r\n", "\n", (string) file_get_contents($root . '/' . $path));
    if (hash('sha256', $after) !== $approvedHash || str_contains($after, $duplicate) || substr_count($after, 'appUiAssets();') !== ($name === 'sportovec_prihlaseni.php' ? 0 : 1)) {
        throw new RuntimeException('Public route differs from the reviewed revision: ' . $path);
    }
    $report[$path] = ['source_sha256' => $approvedHash, 'reviewed_revision' => $revision];
}
echo json_encode(['baseline_sha' => $base, 'complete' => true, 'routes' => $report], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), "\n";
