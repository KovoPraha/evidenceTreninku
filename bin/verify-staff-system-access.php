<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/includes/password_security.php';

$appHost = getenv('APP_HOST');
if (!is_string($appHost) || !preg_match('/\A[a-z0-9.-]+(?::\d+)?\z/i', $appHost)) {
    fwrite(STDERR, "Inventura systémových přístupů vyžaduje APP_HOST.\n");
    exit(2);
}
$_SERVER['HTTP_HOST'] = $appHost;
$_SERVER['SERVER_NAME'] = (string)preg_replace('/:\d+$/', '', $appHost);

$step = 'configuration';
try {
    require dirname(__DIR__) . '/config.php';
    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $setting) {
        if (!defined($setting)) {
            throw new RuntimeException('Missing database configuration.');
        }
    }
    $step = 'connection';
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $step = 'inventory';
    $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
    $grants = $pdo->query(
        'SELECT t.aktivni,t.email,t.heslo FROM staff_superadmins s JOIN treneri t ON t.id=s.trainer_id'
    )->fetchAll(PDO::FETCH_ASSOC);
    $active = array_filter($grants, static fn (array $row): bool => (int)$row['aktivni'] === 1);
    $localSignIn = array_filter($active, static fn (array $row): bool => trim((string)$row['email']) !== ''
        && trainer_password_is_modern_hash((string)$row['heslo']));
    $result = [
        'ok' => $localSignIn !== [],
        'read_only' => true,
        'total_grants' => count($grants),
        'active_grants' => count($active),
        'active_with_local_credentials' => count($localSignIn),
        'active_with_delegated_system_position' => (int)$pdo->query(
            "SELECT COUNT(*) FROM staff_user_positions p JOIN treneri t ON t.id=p.trainer_id
            LEFT JOIN staff_superadmins s ON s.trainer_id=t.id
            WHERE p.position_code='system_admin' AND t.aktivni=1 AND s.trainer_id IS NULL"
        )->fetchColumn(),
    ];
    $pdo->exec('ROLLBACK');
    $report = json_encode($result, JSON_THROW_ON_ERROR) . PHP_EOL;
    if (!$result['ok']) {
        fwrite(STDERR, $report);
        exit(1);
    }
    echo $report;
} catch (Throwable) {
    fwrite(STDERR, "Inventuru systémových přístupů se nepodařilo ověřit ($step).\n");
    exit(1);
}
