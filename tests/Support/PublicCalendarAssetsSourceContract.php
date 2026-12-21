<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__, 2);
$base = '37f1ba8fed86d7dacd14bbb17daa7207b04d313e';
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
// Exact token positions against the immutable baseline, not a blanket brace allowance.
$insertions = json_decode('{
    "booking/kalendar.php": [
        [
            1288,
            [
                "{"
            ]
        ],
        [
            1298,
            [
                "}"
            ]
        ],
        [
            1299,
            [
                "{"
            ]
        ],
        [
            1309,
            [
                "}"
            ]
        ],
        [
            1334,
            [
                "{"
            ]
        ],
        [
            1336,
            [
                "}"
            ]
        ],
        [
            1376,
            [
                "{"
            ]
        ],
        [
            1378,
            [
                "}"
            ]
        ],
        [
            1491,
            [
                "{"
            ]
        ],
        [
            1494,
            [
                "}"
            ]
        ],
        [
            1963,
            [
                "{"
            ]
        ],
        [
            1967,
            [
                "}"
            ]
        ],
        [
            1971,
            [
                "{"
            ]
        ],
        [
            1975,
            [
                "}"
            ]
        ],
        [
            1979,
            [
                "{"
            ]
        ],
        [
            1983,
            [
                "}"
            ]
        ]
    ],
    "booking/velodrom.php": []
}', true, 512, JSON_THROW_ON_ERROR);
$tag = '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-'
    . 'QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">';
// KIS-CESTY-02. Keep the historical token comparison on its exact predecessor.
// HTTP profiles replay only the old duplicate link on today's pinned markup.
$journeySources = [
    'booking/kalendar.php' => '24433f32015b0a70e0e88e7b6dad0422450eaa6b7ade1b0caf3a80ee3a8f96a6',
    'booking/velodrom.php' => 'f5f0713e917340dd186701b3fdf2b773ea0a9e5cf4cdf3af540ae8d5a2d62d09',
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
    $expected = $path === 'booking/kalendar.php' ? str_replace('    ' . $tag . "\n", '', $before) : str_replace($tag, '', $before);
    $tokens = $signature($expected);
    foreach (array_reverse($changes) as [$position, $braces]) {
        array_splice($tokens, $position, 0, $braces);
    }
    $after = str_replace("\r\n", "\n", (string) file_get_contents($root . '/' . $path));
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
