<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__, 2);
$base = getenv('WORKSPACE_ASSETS_BASE_SHA') ?: 'faed76c0ee94d210c99f67a20a92604da8f61206';
if (!preg_match('/^[a-f0-9]{40}$/D', $base)) {
    throw new RuntimeException('An exact source baseline is required.');
}
$process = proc_open(['git', 'show', $base . ':pracovni_pozice.php'], [1 => ['pipe', 'w'], 2 => STDERR], $pipes, $root);
if (!is_resource($process)) {
    throw new RuntimeException('Cannot read canonical source.');
}
$before = (string) stream_get_contents($pipes[1]);
fclose($pipes[1]);
if (proc_close($process) !== 0) {
    throw new RuntimeException('Cannot read canonical baseline.');
}
$before = str_replace("\r\n", "\n", $before);
$after = str_replace("\r\n", "\n", (string) file_get_contents($root . '/pracovni_pozice.php'));
$duplicate = "    <link href=\"<?=staffDashboardH(appUiUrl('assets/vendor/bootstrap/bootstrap.min.css'))?>\" rel=\"stylesheet\">\n";
$anchor = "    <?php appUiAssets(); ?>\n";
if (substr_count($before, $duplicate . $anchor) !== 1) {
    throw new RuntimeException('The canonical baseline must have the duplicate immediately before the shared assets.');
}
if (substr_count($after, $duplicate) !== 0 || substr_count($after, $anchor) !== 1) {
    throw new RuntimeException('The current workspace must have one shared asset call and no duplicate.');
}
$comparisonSource = str_replace($anchor, $duplicate . $anchor, $after);
if (substr_count($comparisonSource, $duplicate) !== 1 || str_replace($duplicate, '', $comparisonSource) !== $after) {
    throw new RuntimeException('Only the known duplicate may be restored for the baseline.');
}
if (in_array('--before-source', $argv, true)) {
    echo $comparisonSource;
    exit(0);
}
echo json_encode([
    'baseline_sha' => $base,
    'sole_html_change' => 'known duplicate CSS link deleted',
    'other_php_and_html_identical' => true,
    'comparison_baseline_sha256' => hash('sha256', $comparisonSource),
    'source_sha256' => hash('sha256', $after),
], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), "\n";
