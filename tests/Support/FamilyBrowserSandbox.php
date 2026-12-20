<?php

declare(strict_types=1);

// Shared initialization for the disposable LOCALHOST / NEPLATIT browser scenarios.
if (PHP_SAPI !== 'cli' || getenv('KIS_BROWSER_UAT') !== 'SYNTHETIC-ONLY') {
    http_response_code(404);
    exit(1);
}
$root = dirname(__DIR__, 2);
require $root.'/config.php';
if (DB_NAME !== 'evidence_b1' || DB_HOST !== '127.0.0.1;port=33426'
    || APP_BASE_URL !== 'http://127.0.0.1:18086' || !JE_LOKALNE) {
    throw new RuntimeException('An isolated B1 configuration is required.');
}
$runtime = dirname(APP_PRIVATE_STORAGE_ROOT);
$owner = trim((string)file_get_contents($runtime.'/owner.txt'));
$descriptor = json_decode((string)file_get_contents($runtime.'/environment.json'), true, 512, JSON_THROW_ON_ERROR);
if (realpath($owner) !== realpath($root) || !$descriptor['synthetic_only'] || !$descriptor['external_sends_disabled']) {
    throw new RuntimeException('Synthetic B1 ownership did not match.');
}
$pdo = new PDO(
    'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
$database = $pdo->query('SELECT DATABASE() db,@@datadir dir,@@port port')->fetch();
if ($database['db'] !== DB_NAME || (int)$database['port'] !== 33426 || realpath($database['dir']) !== realpath($runtime.'/mysql')) {
    throw new RuntimeException('Database identity did not match the owned sandbox.');
}
date_default_timezone_set('Europe/Prague');

function familyBrowserInsert(PDO $pdo, string $table, array $fields): int
{
    $columns = implode(',', array_keys($fields));
    $placeholders = implode(',', array_fill(0, count($fields), '?'));
    $pdo->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)")->execute(array_values($fields));
    return (int)$pdo->lastInsertId();
}

function familyBrowserAccounts(PDO $pdo, string $run, array $groups): array
{
    $accounts = [];
    foreach ($groups as $group) {
        $email = $run.'-'.$group.'@example.invalid';
        $password = bin2hex(random_bytes(30));
        $account = familyBrowserInsert($pdo, 'verejni_uzivatele', ['jmeno' => 'LOCALHOST', 'prijmeni' => $run.' '.$group,
            'email' => $email, 'heslo_hash' => password_hash($password, PASSWORD_DEFAULT), 'aktivni' => 1, 'email_overeno' => 1]);
        $accounts[$group] = compact('account', 'email', 'password');
    }
    return $accounts;
}
