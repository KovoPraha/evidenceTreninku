<?php

declare(strict_types=1);

function tvScreenName(array $program): string
{
    return $program['tv_screen_name'] ?? $program['name'];
}

function tvSearchKey(string $value): string
{
    return strtr(mb_strtolower($value, 'UTF-8'), [
        'á' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i', 'ň' => 'n',
        'ó' => 'o', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ů' => 'u', 'ý' => 'y', 'ž' => 'z',
    ]);
}

function tvOverviewFilters(array $input): array
{
    return [
        'view' => ($input['view'] ?? '') === 'screens' ? 'screens' : 'programs',
        'q' => is_string($input['q'] ?? null) ? trim(mb_substr($input['q'], 0, 120)) : '',
        'state' => is_string($input['state'] ?? null) ? mb_substr($input['state'], 0, 50) : '',
        'screen' => (int)filter_var($input['screen'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
        'page' => max(1, (int)filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT)),
    ];
}

function tvOverviewUrl(array $filters): string
{
    $query = http_build_query(array_diff_assoc($filters, tvOverviewFilters([])), '', '&', PHP_QUERY_RFC3986);
    return appUiUrl('tv_programs_admin.php' . ($query === '' ? '' : '?' . $query));
}

function tvChannelModeLabel(?string $mode): string
{
    return match ($mode) {
        'auto' => 'Podle kalendáře',
        'stop' => 'Nouzově zastaveno',
        'manual' => 'Ruční vysílání',
        default => 'Přímé vysílání',
    };
}

function tvOverview(array $programs, array $onAir, array $onAirByChannel, int $now, array $filters): array
{
    $byId = array_column($programs, null, 'id');
    $assigned = array_count_values(array_map(static fn (array $row): int => (int)($row['tv_channel_id'] ?? $row['id']), $programs));
    $screens = $filters['view'] === 'screens';
    $rows = [];
    $searchQuery = tvSearchKey($filters['q']);
    foreach ($programs as $program) {
        $id = (int)$program['id'];
        $route = (int)($program['tv_channel_id'] ?? $id);
        if ($screens && $route !== $id && !isset($assigned[$id]) && $program['tv_screen_name'] === null && $program['tv_channel_mode'] === null) {
            continue;
        }
        $screen = $screens ? $program : ($byId[$route] ?? $program);
        $route = (int)$screen['id'];
        $playing = $onAirByChannel[$route] ?? null;
        $mode = tvChannelModeLabel($screen['tv_channel_mode']);
        $status = $screens ? $mode : tvProgramStatus($program, $onAir, $now);
        $label = tvScreenName($screen);
        $search = tvSearchKey($program['name'] . ' ' . $label . ' /tv/' . $route);
        if (($searchQuery !== '' && !str_contains($search, $searchQuery))
            || ($filters['state'] !== '' && $status !== $filters['state'])
            || ($filters['screen'] && $route !== $filters['screen'])
        ) {
            continue;
        }
        $rows[] = $program + [
            'route_id' => $route, 'screen_label' => $label, 'status' => $status,
            'playing' => $byId[$playing]['name'] ?? null, 'program_count' => $assigned[$route] ?? 0,
        ];
    }
    $perPage = 20;
    $pages = max(1, (int)ceil(count($rows) / $perPage));
    $filters['page'] = min($filters['page'], $pages);
    return [
        'rows' => array_slice($rows, ($filters['page'] - 1) * $perPage, $perPage),
        'count' => count($rows), 'pages' => $pages, 'filters' => $filters,
    ];
}
