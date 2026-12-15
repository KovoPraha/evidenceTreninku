<?php

declare(strict_types=1);

// Run with PHP CLI only. The HTTP server is a disposable, loopback-only SQLite fixture.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__, 2);
require_once $root . '/includes/club_subject_membership.php';
require_once $root . '/includes/auth_session.php';
require_once $root . '/csrf_helper.php';

function pilotHttpCheck(bool $ok, string $label): void
{
    if (!$ok) {
        throw new RuntimeException('FAIL ' . $label);
    }
}

function pilotHttpSession(PDO $pdo, int $id): array
{
    session_id('');
    app_session_start();
    $_SESSION = [];
    auth_session_bind_trainer($id, 1);
    auth_session_refresh_trainer_authorization($pdo, $id);
    app_session_mark_authenticated();
    $result = ['cookie' => session_name() . '=' . session_id(), 'csrf' => csrf_token()];
    session_write_close();
    return $result;
}

function pilotHttpRequest(string $base, string $path, string $cookie = '', ?array $post = null): array
{
    $headers = ['Connection: close'];
    if ($cookie !== '') {
        $headers[] = 'Cookie: ' . $cookie;
    }
    $options = ['ignore_errors' => true, 'follow_location' => 0, 'timeout' => 10];
    if ($post !== null) {
        $options['method'] = 'POST';
        $options['content'] = http_build_query($post);
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    }
    $options['header'] = implode("\r\n", $headers);
    $body = file_get_contents($base . '/' . $path, false, stream_context_create(['http' => $options]));
    preg_match('/^HTTP\/\S+ (\d+)/', $http_response_header[0] ?? '', $m);
    $status = (int) ($m[1] ?? 0);
    if (!is_string($body) || $status >= 500 || $status === 0) {
        throw new RuntimeException('HTTP ' . $status . ' ' . $path);
    }
    return ['status' => $status, 'body' => $body, 'headers' => $http_response_header];
}

$sandbox = sys_get_temp_dir() . '/kis-subject-pilot-http-' . bin2hex(random_bytes(6));
if (!mkdir($sandbox, 0700) || !mkdir($sandbox . '/web') || !mkdir($sandbox . '/sessions')) {
    throw new RuntimeException('Cannot create a dedicated synthetic fixture.');
}
$server = null;
try {
    $web = $sandbox . '/web';
    mkdir($web . '/includes');
    foreach (glob($root . '/includes/*.php') as $file) {
        copy($file, $web . '/includes/' . basename($file));
    }
    foreach (['club_subjects_admin.php', 'db.php', 'hlavicka.php', 'csrf_helper.php'] as $file) {
        copy($root . '/' . $file, $web . '/' . $file);
    }
    mkdir($web . '/vendor');
    file_put_contents($web . '/vendor/autoload.php', '<?php return require ' . var_export($root . '/vendor/autoload.php', true) . ';');
    $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
    if ($socket === false) {
        throw new RuntimeException($error);
    }
    $address = stream_socket_get_name($socket, false);
    fclose($socket);
    $base = 'http://' . $address;
    $config = "<?php\ndefine('DB_HOST','isolated'); define('DB_NAME','isolated'); define('DB_USER',''); define('DB_PASS','');"
        . "define('JE_LOKALNE',false); define('VELOCOTA_INTEGRATION',false); define('APP_BASE_URL'," . var_export($base, true) . ");";
    file_put_contents($web . '/config.php', $config);
    // Use real db.php auth/version/workspace guards and substitute only the connection.
    $db = file_get_contents($web . '/db.php');
    $start = strpos($db, 'try {');
    $end = strpos($db, '// Webovy request');
    if ($start === false || $end === false || $end <= $start) {
        throw new RuntimeException('Review the isolated PDO connection seam.');
    }
    $dsn = 'sqlite:' . $sandbox . '/fixture.sqlite';
    $db = substr($db, 0, $start) . '$pdo = new PDO(' . var_export($dsn, true)
        . ',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);' . "\n" . substr($db, $end);
    file_put_contents($web . '/db.php', $db);
    $pdo = new PDO($dsn, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    foreach ([
        'CREATE TABLE treneri(id INTEGER PRIMARY KEY,aktivni INT,session_version INT,jmeno TEXT,role TEXT)',
        'CREATE TABLE opravneni(klic TEXT,min_role TEXT)',
        'CREATE TABLE staff_positions(code TEXT)',
        'CREATE TABLE staff_user_positions(trainer_id INT,position_code TEXT,is_default INT)',
        'CREATE TABLE staff_superadmins(trainer_id INT)',
        'CREATE TABLE sportovci(id INTEGER PRIMARY KEY,jmeno TEXT,prijmeni TEXT)',
        'CREATE TABLE club_seasons(id INTEGER PRIMARY KEY,code TEXT)',
        'CREATE TABLE club_teams(id INTEGER PRIMARY KEY,season_id INT,code TEXT,name TEXT,team_kind TEXT,status TEXT)',
        'CREATE TABLE club_roster_members(id INTEGER PRIMARY KEY,team_id INT,sportovec_id INT,valid_from TEXT,valid_to TEXT,status TEXT)',
        'CREATE TABLE club_roster_events(id INTEGER PRIMARY KEY,team_id INT,roster_member_id INT,action TEXT,before_json TEXT)',
        'CREATE TABLE nastaveni(klic TEXT,hodnota TEXT)',
    ] as $sql) {
        $pdo->exec($sql);
    }
    $pdo->exec("INSERT INTO treneri VALUES(1,1,1,'Pilot registrator','admin'),(2,1,1,'Pilot coach','trener')");
    $pdo->exec("INSERT INTO staff_user_positions VALUES(1,'registrar',1),(2,'coach',1)");
    $pdo->exec("INSERT INTO sportovci VALUES(1,'SYNTHETIC_GIVEN','SYNTHETIC_SURNAME'),(2,'Former','Synthetic')");
    $pdo->exec("INSERT INTO club_seasons VALUES(1,'PILOT')");
    $pdo->exec("INSERT INTO club_teams VALUES(1,1,'LAMY','Lamy','roster','active'),(2,1,'UNKNOWN','Bez mapy','roster','active')");
    $migration = require $root . '/migrations/20261215180000_club_subject_memberships.php';
    $migration['up']($pdo);
    $date = clubSubjectToday();
    $past = clubSubjectPreviousDay($date);
    $a = clubSubjectSave($pdo, 1, 0, '01234567', 'Syntetický subjekt', 'fixture');
    $preview = clubSubjectMappingPreview($pdo, 1, $a, null, $past);
    clubSubjectSaveMapping($pdo, 1, 1, $a, null, $past, 'fixture', $preview['fingerprint']);
    $q = $pdo->prepare('INSERT INTO club_roster_members(team_id,sportovec_id,valid_from,valid_to,status) VALUES(?,?,?,?,?)');
    $q->execute([1, 1, $past, null, 'active']);
    $q->execute([2, 1, $past, null, 'active']);
    $q->execute([1, 2, $past, $past, 'removed']);
    session_save_path($sandbox . '/sessions');
    $registrar = pilotHttpSession($pdo, 1);
    $coach = pilotHttpSession($pdo, 2);
    file_put_contents($web . '/prepend.php', '<?php $_SERVER["SERVER_ADDR"]="127.0.0.1";');
    $server = proc_open([
        PHP_BINARY, '-d', 'session.save_path=' . $sandbox . '/sessions',
        '-d', 'display_errors=0', '-d', 'log_errors=1', '-d', 'disable_functions=mail',
        '-d', 'auto_prepend_file=' . $web . '/prepend.php', '-S', $address, '-t', $web,
    ], [0 => ['pipe', 'r'], 1 => ['file', $sandbox . '/server.log', 'a'], 2 => ['file', $sandbox . '/server.log', 'a']], $pipes, $web);
    if (!is_resource($server)) {
        throw new RuntimeException('Cannot start loopback HTTP server.');
    }
    fclose($pipes[0]);
    for ($i = 0; $i < 100; $i++) {
        $connection = @stream_socket_client('tcp://' . $address, $errno, $error, 0.1);
        if ($connection !== false) {
            fclose($connection);
            break;
        }
        usleep(50000);
    }
    $route = 'club_subjects_admin.php';
    $export = $route . '?export=pilot';
    foreach ([$route, $export] as $path) {
        pilotHttpCheck(in_array(pilotHttpRequest($base, $path)['status'], [302, 303], true), 'anonymous denied');
        pilotHttpCheck(pilotHttpRequest($base, $path, $coach['cookie'])['status'] === 403, 'coach denied');
    }
    $before = clubSubjectContext($pdo);
    $page = pilotHttpRequest($base, $route . '?map_team=2', $registrar['cookie']);
    pilotHttpCheck($page['status'] === 200 && str_contains($page['body'], 'Pilotní kontrola mapy'), 'registrar pilot page');
    pilotHttpCheck(str_contains($page['body'], 'Bez mapy') && str_contains($page['body'], 'subject-map'), 'roster mapping controls');
    pilotHttpCheck(pilotHttpRequest($base, $export . '&on=invalid', $registrar['cookie'])['status'] === 400, 'invalid export date denied');
    $csv = pilotHttpRequest($base, $export, $registrar['cookie']);
    pilotHttpCheck($csv['status'] === 200 && str_contains($csv['body'], 'Lamy') && str_contains($csv['body'], 'Bez mapy'), 'pilot CSV');
    pilotHttpCheck(!str_contains($csv['body'], 'SYNTHETIC_GIVEN') && !str_contains($csv['body'], 'SYNTHETIC_SURNAME'), 'no personal data');
    pilotHttpCheck(clubSubjectContext($pdo) === $before, 'GET and CSV are read-only');
    $bad = pilotHttpRequest($base, $route, $registrar['cookie'], [
        'action' => 'subject', 'ico' => '11112222', 'name' => 'not persisted', 'reason' => 'test', 'csrf_token' => 'wrong',
    ]);
    pilotHttpCheck($bad['status'] === 200 && str_contains($bad['body'], 'Formulář vypršel'), 'CSRF denied');
    pilotHttpCheck(clubSubjectContext($pdo) === $before, 'invalid POST is read-only');
    $valid = pilotHttpRequest($base, $route, $registrar['cookie'], [
        'action' => 'mapping', 'team' => 2, 'subject' => $a, 'section' => 0, 'effective_on' => $date,
        'reason' => 'synthetic preview', 'csrf_token' => $registrar['csrf'],
    ]);
    pilotHttpCheck($valid['status'] === 200 && str_contains($valid['body'], 'Potvrdit mapování'), 'authorized mapping preview');
    pilotHttpCheck(clubSubjectContext($pdo) === $before, 'mapping preview is read-only');
    echo "PASS: anonymous/coach denied; registrar page/CSV; no person data; read-only GET/preview; CSRF denied.\n";
} catch (Throwable $e) {
    if (is_file($sandbox . '/server.log')) {
        fwrite(STDERR, substr(file_get_contents($sandbox . '/server.log'), -4000));
    }
    throw $e;
} finally {
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    // The test-created directory contains no live data. Leave it for local debugging.
}
