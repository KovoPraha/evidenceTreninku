<?php

declare(strict_types=1);
require_once __DIR__.'/FamilyOverviewPageFixture.php';
$worker = ($argv[1] ?? '') === '--worker';
$database = $worker ? ($argv[2] ?? '') : 'w73_profile_'.bin2hex(random_bytes(8));
if (!preg_match('/^w73_profile_[a-f0-9]{16}$/D', $database)) {
    throw new RuntimeException('Invalid owned schema.');
}
if ($worker) {
    define('APP_BASE_URL', 'http://localhost');
    $mode = $argv[3];
    $instrument = ($argv[4] ?? '') === 'profile';
    $pdo = w72Connection($database, $instrument);
    $root = dirname(__DIR__, 2);
    $_SERVER['REQUEST_METHOD'] = ($argv[5] ?? '') === 'POST' ? 'POST' : 'GET';
    // Each cache mode must observe the exact same request time, including second-precision race deadlines.
    $_SERVER['REQUEST_TIME'] = (int)$argv[6];
    $_SERVER['HTTP_HOST'] = 'localhost';
    $_SERVER['SERVER_NAME'] = 'localhost';
    $_SERVER['SCRIPT_NAME'] = '/booking/sportovni_prehled.php';
    require_once $root.'/includes/session_security.php';
    session_id('w72'.bin2hex(random_bytes(8)));
    app_session_start();
    $_SESSION = ['verejny_uzivatel_id' => 10,'verejny_uzivatel_session_version' => 1,'csrf_token' => str_repeat(
        'a',
        64
    )];
    require_once $root.'/includes/ui_shell.php';
    require_once $root.'/includes/auth_session.php';
    if (!auth_session_validate($pdo)) {
        throw new RuntimeException('Synthetic session invalid.');
    }
    // Compare the same live template with and without schema caching. W72
    // predates the new household controls and 30-day answer horizon.
    $source = (string)file_get_contents($root.'/booking/sportovni_prehled.php');
    if ($mode === 'baseline') {
        $scope = 'FamilySchemaReadScope::begin($pdo)';
        if (substr_count($source, $scope) !== 1) {
            throw new RuntimeException('Expected exactly one schema cache scope.');
        }
        $source = str_replace($scope, 'null', $source);
    }
    if (substr_count($source, "require_once dirname(__DIR__) . '/db.php';") !== 1
        || substr_count($source, 'familyPortalOverview($pdo, $accountId)') !== 1) {
        throw new RuntimeException('Page profile substitution contract changed.');
    }
    // Execute the actual GET controller and template, substituting only an already authenticated synthetic PDO bootstrap.
    $source = str_replace("require_once dirname(__DIR__) . '/db.php';", '', $source);
    $source = str_replace('dirname(__DIR__)', var_export($root, true), $source);
    if ($instrument) {
        $pdo->profile = [];
        $pdo->profiling = true;
        $pdo->traceCallers = true;
        $pdo->section = 'settings';
        $markers = [
            '$overview = familyPortalOverview' => 'profiles',
            '    foreach ($overview as $profile) {' => 'finance',
            "    if (shopBeneficiaryColumnExists(" => 'orders',
            'if (clubMakeupReady($pdo))' => 'makeup',
            '    $familyAgenda = familyCalendarAgenda' => 'agenda',
            '    $trainingRsvps = trainingRsvpUpcomingForAccount' => 'rsvp',
            '    $weeklySummary = familyWeeklySummaryPreview' => 'weekly',
            '    $annualPaidOverview = familyAnnualPaidOverview(' => 'annual',
            '$familyTasks' => 'tasks',
            '$roleLabels = [' => 'render',
        ];
        foreach ($markers as $anchor => $section) {
            $position = strpos($source, $anchor);
            if ($position === false) {
                throw new RuntimeException('Missing section anchor: '.$section);
            }
            $source = substr_replace(
                $source,
                '$pdo->section = '.var_export($section, true).';'.PHP_EOL,
                $position,
                0
            );
        }
    }
    set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
        throw new ErrorException($message, 0, $severity, $file, $line);
    });
    memory_reset_peak_usage();
    $memory = memory_get_usage();
    $start = hrtime(true);
    ob_start();
    eval(substr($source, 5));
    $html = (string)ob_get_clean();
    $ms = (hrtime(true) - $start) / 1e6;
    $peak = memory_get_peak_usage() - $memory;
    $outsideReads = 0;
    $outsideRead = static function () use (&$outsideReads): bool {
        $outsideReads++;
        return true;
    };
    FamilySchemaReadScope::remember($pdo, 'scope-cleanup-check', $outsideRead);
    FamilySchemaReadScope::remember($pdo, 'scope-cleanup-check', $outsideRead);
    if ($outsideReads !== 2) {
        throw new RuntimeException('The page leaked its schema scope after rendering.');
    }
    restore_error_handler();
    $data = compact(
        'overview',
        'financeBalances',
        'familyOrderItems',
        'familyAgenda',
        'trainingRsvps',
        'weeklySummary',
        'annualPaidOverview',
        'makeupProfileSummaries',
        'familyTasks'
    );
    foreach (['loadError','agendaError','weeklyError','annualPaidOverviewError','familyTasksError'] as $key) {
        if ($$key !== '') {
            throw new RuntimeException($key.': '.$$key);
        }
    }
    if (count($financeBalances) !== count($overview) || count($makeupProfileSummaries) !== count($overview)) {
        throw new RuntimeException('A profile section failed silently.');
    }
    if (str_contains($html, 'FOREIGN_SENTINEL') || str_contains(
        json_encode($data, JSON_THROW_ON_ERROR),
        'FOREIGN_SENTINEL'
    )) {
        throw new RuntimeException('Foreign family leak.');
    }
    // Each balance carries its observation timestamp; it is not business data.
    foreach ($data['financeBalances'] as &$balance) {
        $stamp = htmlspecialchars(
            uiFormatDateTime((string) $balance['as_of']),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        $html = str_replace('Stav k ' . $stamp . '.', 'Stav k SYNTHETIC_OBSERVATION.', $html);
        unset($balance['as_of']);
    }unset($balance);
    $result = ['mode' => $mode,
        'render_ms' => $ms,
        'incremental_peak_bytes' => $peak,
        'html_bytes' => strlen($html),
        'html_sha256' => hash(
            'sha256',
            str_replace(
                app_csp_nonce(),
                'SYNTHETIC_CSP_NONCE',
                $html
            )
        ),

        'data_sha256' => hash('sha256', json_encode($data, JSON_THROW_ON_ERROR)),'people' => count($overview),
    'queries' => $instrument ? $pdo->profile : []];
    session_destroy();
    echo json_encode($result, JSON_THROW_ON_ERROR);
    exit;
}
$admin = w72Connection();
$admin->exec('CREATE DATABASE `'.$database.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$dir = sys_get_temp_dir().'/'.$database;
mkdir($dir, 0700);
$before = in_array('--before', $argv, true);
$results = [];
try {
    $pdo = w72Connection($database);
    w72Seed($pdo);
    if (in_array('--history', $argv, true)) {
        for ($h = 1; $h <= 50; $h++) {
            $pdo->exec("INSERT INTO treninky(id,datum,napln,delka,kategorie) VALUES(".(101 + $h).",DATE_SUB(CURRENT_DATE,INTERVAL $h DAY),'LOCALHOST history',60,'draha')");
            $pdo->exec('INSERT INTO trenink_sportovec SELECT '.(101 + $h).',id FROM sportovci WHERE id BETWEEN 1 AND 20');
        }
    }
    $relation = $pdo->prepare("INSERT INTO "
        . "account_person_roles(account_id,sportovec_id,relation_role,status,valid_from,created_by_trainer_id,decision_note) "
        . "VALUES(10,?,'guardian','approved','2020-01-01',7,'Synthetic')");
    foreach (in_array('--post', $argv, true) ? [1] : (in_array('--family-size=20', $argv, true) ? [20] : [0,1,5,20]) as $size) {
        $pdo->exec('DELETE FROM account_person_roles WHERE account_id=10');
        for ($i = 1;$i <= $size;$i++) {
            $relation->execute([$i]);
        }
        $samples = ['baseline' => [],'current' => []];
        $queries = [];
        $hash = null;
        $htmlHash = null;
        $requestTime = time();
        for ($iteration = -1;$iteration < ($before ? 1 : 5);$iteration++) {
            foreach ($iteration % 2 === 0 ? ['baseline','current'] : ['current','baseline'] as $mode) {
                $instrument = $iteration === -1;
                $path = $dir.'/'.$size.'-'.$iteration.'-'.$mode;
                $proc = proc_open(
                    [PHP_BINARY,
                    __FILE__,
                    '--worker',
                    $database,
                    $mode,
                    $instrument ? 'profile' : 'plain',
                    in_array('--post', $argv, true) ? 'POST' : 'GET', (string)$requestTime],
                    [0 => ['pipe',
                    'r'],
                    1 => ['file',
                    $path.'.out',
                    'w'],
                    2 => ['file',
                    $path.'.err',
                    'w']],
                    $pipes
                );
                if (!is_resource($proc)) {
                    throw new RuntimeException('Cannot launch isolated page worker.');
                }fclose($pipes[0]);
                $deadline = microtime(true) + 60;
                do {
                    $status = proc_get_status($proc);
                    if (!$status['running']) {
                        break;
                    }usleep(20000);
                } while (microtime(true) < $deadline);
                if ($status['running']) {
                    proc_terminate($proc);
                    proc_close($proc);
                    throw new RuntimeException('Page worker timed out.');
                }proc_close($proc);
                $errors = (string)file_get_contents($path.'.err');
                if ($status['exitcode'] !== 0 || trim($errors) !== '') {
                    throw new RuntimeException('Page worker failed: '.$errors);
                }
                $row = json_decode((string)file_get_contents($path.'.out'), true, 512, JSON_THROW_ON_ERROR);
                $hash ??= $row['data_sha256'];
                $htmlHash ??= $row['html_sha256'];
                if ($row['data_sha256'] !== $hash || $row['html_sha256'] !== $htmlHash || $row['people'] !== $size) {
                    throw new RuntimeException('Page data or HTML changed size='.$size.' mode='.$mode);
                }
                if ($instrument) {
                    $queries[$mode] = $row['queries'];
                } else {
                    $row['queries'] = [];
                    $samples[$mode][] = $row;
                }
            }
        }
        $membership = static fn (array $qs): int => count(array_filter($qs, static fn (array $q): bool =>
     $q['sql'] === 'SELECT * FROM sportovci WHERE id=?'));
        $metadata = static fn (array $qs): array => array_values(array_filter($qs, static fn (array $q): bool =>
     str_contains($q['sql'], 'information_schema.')));
        $business = static fn (array $qs): array => array_values(array_map(static fn (array $q): array =>
     [$q['sql'],$q['parameters'],$q['fetched_rows']], array_filter($qs, static fn (array $q): bool =>
     !str_contains($q['sql'], 'information_schema.'))));
        if ($business($queries['baseline']) !== $business($queries['current'])) {
            throw new RuntimeException('Business queries or fetched rows changed.');
        }
        if (in_array('--post', $argv, true) && count($metadata($queries['current'])) !== count($metadata($queries['baseline']))) {
            throw new RuntimeException('POST must not activate schema caching.');
        }
        if (!$before && !in_array('--post', $argv, true) && $size > 0 && count($metadata($queries['current'])) >= count($metadata($queries['baseline'])) / 2) {
            throw new RuntimeException('Metadata query reduction budget failed.');
        }
        $sections = [];
        $callers = [];
        foreach ($queries as $mode => $entries) {
            foreach ($entries as $entry) {
                $section = $entry['section'];
                $sections[$mode][$section] ??= ['sql' => 0, 'metadata' => 0, 'fetched_rows' => 0];
                $sections[$mode][$section]['sql']++;
                $sections[$mode][$section]['fetched_rows'] += $entry['fetched_rows'];
                if (str_contains($entry['sql'], 'information_schema.')) {
                    $sections[$mode][$section]['metadata']++;
                    $caller = $entry['caller'];
                    $callers[$mode][$caller] = ($callers[$mode][$caller] ?? 0) + 1;
                }
            }
        }
        $median = static function (array $v): float {
            sort($v);
            return $v[intdiv(count($v), 2)];
        };
        $groups = [];
        $plans = [];
        foreach ($queries as $mode => $entries) {
            $groups[$mode] = [];
            foreach ($entries as $entry) {
                $sql = $entry['sql'];
                $groups[$mode][$sql] ??= ['sql' => $sql, 'count' => 0, 'fetched_rows' => 0];
                $groups[$mode][$sql]['count']++;
                $groups[$mode][$sql]['fetched_rows'] += $entry['fetched_rows'];
                if (str_starts_with($sql, 'SELECT s.id AS sportovec_id') && (!isset($plans[$mode]) ||
     str_contains($sql, 'AND s.id=?'))) {
                    $q = $pdo->prepare('EXPLAIN ' . $sql);
                    $q->execute($entry['parameters']);
                    $plans[$mode] = ['sql' => $sql, 'plan' => $q->fetchAll()];
                }
            }
            $groups[$mode] = array_values($groups[$mode]);
        }
        $results[] = ['family_size' => $size,
            'same_data_and_html' => true, 'same_business_queries' => true, 'sections' => $sections, 'metadata_callers' =>
     $callers,
            'samples' => $samples,
            'median_ms' => array_map(
                static fn (array $s): float => $median(array_column(
                    $s,
                    'render_ms'
                )),
                $samples
            ),

            'median_peak_bytes' => array_map(
                static fn (array $s): float => $median(array_column($s, 'incremental_peak_bytes')),
                $samples
            ),
            'sql_count' => array_map('count', $queries),'fetched_rows' => array_map(static fn (array $q): int =>
     array_sum(array_column($q, 'fetched_rows')), $queries),
            'membership_queries' => array_map($membership, $queries),'query_groups' => $groups,'authorization_explain' =>
     $plans];
    }
    echo json_encode(['database_version' => $pdo->query('SELECT VERSION()')->fetchColumn(),'native_prepares' =>
     true,'foreign_keys' => (int)$pdo->query('SELECT @@foreign_key_checks')->fetchColumn(),
        'scope' => 'Actual GET controller and HTML after synthetic authenticated PDO bootstrap; no network/browser assets or production data',

        'normalized_volatile_fields' => ['CSP nonce', 'finance as_of and its displayed observation time'],

        'production_mutations' => false,'request_method' => in_array('--post', $argv, true) ? 'POST with invalid CSRF; no action' : 'GET',
        'history_trainings_added' => in_array('--history', $argv, true) ? 50 : 0,
    'results' => $results], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR).PHP_EOL;
} finally {
    $admin->exec('DROP DATABASE `'.$database.'`');
    foreach (glob($dir.'/*') ?: [] as $file) {
        unlink($file);
    }rmdir($dir);
}
