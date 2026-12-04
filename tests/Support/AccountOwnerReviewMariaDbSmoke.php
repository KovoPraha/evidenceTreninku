<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__, 2) . '/includes/account_owner_review.php';
require_once dirname(__DIR__, 2) . '/includes/unified_account.php';

$pdo = new PDO('mysql:host=127.0.0.1;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$database = 'kis_owner_test_' . bin2hex(random_bytes(6));
$pdo->exec('CREATE DATABASE ' . $database);
try {
    $pdo->exec('USE ' . $database);
    $pdo->exec('CREATE TABLE treneri(id INT PRIMARY KEY,jmeno VARCHAR(50),email VARCHAR(120),heslo VARCHAR(255),aktivni INT,session_version INT DEFAULT 1)');
    $pdo->exec('CREATE TABLE verejni_uzivatele(id INT PRIMARY KEY,email VARCHAR(120),heslo_hash VARCHAR(255),aktivni INT,email_overeno INT,'
        . 'trener_id INT UNIQUE,session_version INT DEFAULT 1,verifikacni_token TEXT,verifikacni_token_expires_at DATETIME)');
    $pdo->exec('CREATE TABLE sportovci(id INT PRIMARY KEY,kis_external_id VARCHAR(12))');
    $pdo->exec('CREATE TABLE kis_person_profiles(sportovec_id INT)');
    $pdo->exec('CREATE TABLE kis_person_contacts(account_id INT,account_state VARCHAR(50))');
    $pdo->exec('CREATE TABLE password_reset_tokens(target_type VARCHAR(12),target_id INT,delivery_account_id INT,consumed_at DATETIME)');
    foreach (['20260802230000_account_person_roles','20261112150000_imported_account_activation'] as $name) {
        (require dirname(__DIR__, 2) . '/migrations/' . $name . '.php')['up']($pdo);
    }
    $pdo->prepare("INSERT INTO treneri(id,jmeno,email,heslo,aktivni) VALUES(2,'Test','coach@example.test',?,1),(1,'Admin','admin@example.test',NULL,1)")
        ->execute([password_hash('Synthetic sample 123!', PASSWORD_DEFAULT)]);
    $pdo->exec("INSERT INTO verejni_uzivatele(id,email,aktivni,email_overeno) VALUES(3,'coach@example.test',0,1)");
    $pdo->exec("INSERT INTO kis_person_contacts VALUES(3,'disabled_reset_required')");
    $pdo->exec("INSERT INTO sportovci VALUES(4,'test')");
    $pdo->exec("INSERT INTO account_person_roles(account_id,sportovec_id,relation_role,status,source,valid_from,created_by_trainer_id,decision_note) "
        . "VALUES(3,4,'self','approved','admin',CURRENT_TIMESTAMP,1,'synthetic')");
    $trainer = $pdo->query('SELECT * FROM treneri WHERE id=2')->fetch(PDO::FETCH_ASSOC);
    if (unifiedAccountEnsureTrainerCustomer($pdo, $trainer) !== null || accountOwnerReview($pdo, 3)['reason'] !== '') {
        throw new RuntimeException('Unexpected unreviewed account state.');
    }
    accountOwnerVerifyAndLink($pdo, 3, 2, 'coach@example.test', 1, 'Ověřeno v syntetickém scénáři.');
    if ((int)$pdo->query('SELECT trener_id FROM verejni_uzivatele WHERE id=3')->fetchColumn() !== 2
        || (int)$pdo->query("SELECT COUNT(*) FROM public_account_activation_events WHERE action='owner_verified_link'")->fetchColumn() !== 1) {
        throw new RuntimeException('Missing reviewed link or audit event.');
    }
    echo "PASS: unreviewed collision, locked verification and audit.\n";
} finally {
    $pdo->exec('DROP DATABASE ' . $database);
}
