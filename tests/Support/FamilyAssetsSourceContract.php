<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__, 2);
$base = '4d1e99412d83c7bb70da77694f32e31b93ff8284';
$signature = static function (string $source): array {
    $result = [];
    foreach (token_get_all($source) as $token) {
        if (is_array($token)) {
            if (in_array($token[0], [T_OPEN_TAG, T_CLOSE_TAG, T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $type = token_name($token[0]);
            $last = array_key_last($result);
            if ($type === 'T_INLINE_HTML' && $last !== null && is_array($result[$last]) && $result[$last][0] === 'T_INLINE_HTML') {
                $result[$last][1] .= $token[1];
                continue;
            }
            $result[] = [$type, $token[1]];
        } else {
            $result[] = $token;
        }
    }
    return $result;
};

// Pin every permitted brace insertion against the immutable baseline.
$insertions = json_decode('{
    "booking/moje_osoby.php": [],
    "booking/moje_objednavky.php": [],
    "booking/moje_programy.php": [
        [
            125,
            [
                "{"
            ]
        ],
        [
            131,
            [
                "}"
            ]
        ],
        [
            132,
            [
                "{"
            ]
        ],
        [
            223,
            [
                "}"
            ]
        ]
    ],
    "booking/moje_rezervace.php": []
}', true, 512, JSON_THROW_ON_ERROR);
$tag = '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"'
        . ' integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">';
// KIS-CESTY-02. Keep the historical token comparison on its exact predecessor.
// HTTP profiles replay only the old duplicate link on today's pinned markup.
$journeySources = [
    'booking/moje_rezervace.php' => '0843fb44fdec503f95407f309a81393f45993bbe074706fcc267e1be89419d31',
];
$routes = [];
foreach ($insertions as $path => $changes) {
    $process = proc_open(['git', 'show', $base . ':' . $path], [1 => ['pipe', 'w'], 2 => STDERR], $pipes, $root);
    if (!is_resource($process)) {
        throw new RuntimeException('Canonical source unavailable.');
    }
    $before = str_replace("\r\n", "\n", (string) stream_get_contents($pipes[1]));
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || substr_count($before, $tag) !== 1) {
        throw new RuntimeException('Exact baseline duplicate required.');
    }
    $tokens = $signature(str_replace($tag, '', $before));
    foreach (array_reverse($changes) as [$position, $braces]) {
        array_splice($tokens, $position, 0, $braces);
    }
    $after = str_replace("\r\n", "\n", (string) file_get_contents($root . '/' . $path));
    if ($path === 'booking/moje_objednavky.php') {
        // MODULAR-REFACTOR-M2 changes only PHP data preparation for the order list.
        // Pin the reviewed route and retain literal HTML parity with the CSS baseline.
        $approvedHash = '1e5b8666d70210bcd24d399fc652c014d56ee5b8c0d7ecc97fce26af9758a758';
        $html = static fn (array $items): string => implode('', array_map(
            static fn (array $item): string => $item[1],
            array_values(array_filter($items, static fn ($item): bool => is_array($item) && $item[0] === 'T_INLINE_HTML'))
        ));
        if (hash('sha256', $after) !== $approvedHash) {
            throw new RuntimeException('Order route differs from approved M2 source: ' . hash('sha256', $after));
        }
        if ($html($tokens) !== $html($signature($after))) {
            throw new RuntimeException('Order route differs from literal HTML baseline.');
        }
        $routes[$path] = ['source_sha256' => $approvedHash, 'approved_m2_batch_read_revision' => true,
            'whole_literal_html_except_exact_duplicate_equal' => true,
            'php_tokens_except_exact_listed_guard_braces_equal' => false,
            'brace_insertions' => []];
        continue;
    }
    if ($path === 'booking/moje_programy.php') {
        // KIS-CESTY-02 adds contact guidance. KIS-VAZBY-01 also displays dated external enrollments on the schedule preview route.
        // Keep the complete reviewed source pinned; the other routes retain token parity.
        $approvedHash = 'd6d365124175164887283bb3288a092eeb269d4eba3a9f672c5008f49be44605';
        if (hash('sha256', $after) !== $approvedHash) {
            throw new RuntimeException('Program route differs from the verified family enrollment source.');
        }
        $routes[$path] = ['source_sha256' => $approvedHash, 'approved_schedule_preview_revision' => true, 'first_visit_revision' => true,
            'family_enrollment_projection' => true,
            'whole_literal_html_except_exact_duplicate_equal' => false,
            'php_tokens_except_exact_listed_guard_braces_equal' => false,
            'brace_insertions' => []];
        continue;
    }
    if (isset($journeySources[$path])) {
        if (hash('sha256', $after) !== $journeySources[$path] || str_contains($after, $tag) || substr_count($after, 'appUiAssets();') !== 1) {
            throw new RuntimeException('Unexpected KIS-CESTY-02 route or asset loader: ' . $path);
        }
        $prior = proc_open(['git', 'show', '1f48e76ed3183769ad5ff76ab44a407bc3dc9f62:' . $path], [1 => ['pipe', 'w'], 2 => STDERR], $pipes, $root);
        if (!is_resource($prior)) {
            throw new RuntimeException('Historical route unavailable.');
        }
        $original = str_replace("\r\n", "\n", (string)stream_get_contents($pipes[1]));
        fclose($pipes[1]);
        if (proc_close($prior) !== 0 || $tokens !== $signature($original)) {
            throw new RuntimeException('Historical asset change failed token comparison: ' . $path);
        }
        $routes[$path] = ['source_sha256' => $journeySources[$path], 'historical_token_parity' => true,
            'journey_revision' => true, 'whole_literal_html_except_exact_duplicate_equal' => false,
            'php_tokens_except_exact_listed_guard_braces_equal' => false, 'brace_insertions' => $changes];
        continue;
    }
    if ($tokens !== $signature($after)) {
        throw new RuntimeException('Unexpected PHP token or literal HTML change: ' . $path);
    }
    $routes[$path] = ['source_sha256' => hash('sha256', $after), 'whole_literal_html_except_exact_duplicate_equal' => true,
        'php_tokens_except_exact_listed_guard_braces_equal' => true, 'brace_insertions' => $changes];
}
echo json_encode(['complete' => true, 'baseline_sha' => $base, 'routes' => $routes], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
