<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__, 2) . '/includes/identity_admin_account_search.php';

$port = (int) (getenv('KIS_PICKER_TEST_PORT') ?: 3306);
$pdo = new PDO("mysql:host=127.0.0.1;port=$port;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$database = 'kis_picker_test_' . bin2hex(random_bytes(6));
$pdo->exec('CREATE DATABASE ' . $database);

try {
    $pdo->exec('USE ' . $database);
    $pdo->exec('CREATE TABLE verejni_uzivatele (id INT PRIMARY KEY, jmeno VARCHAR(80), prijmeni VARCHAR(80), '
        . 'email VARCHAR(160), email_overeno TINYINT NOT NULL DEFAULT 1, aktivni TINYINT NOT NULL DEFAULT 1)'
        . ' DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $insert = $pdo->prepare(
        'INSERT INTO verejni_uzivatele (id, jmeno, prijmeni, email, aktivni) VALUES (?, ?, ?, ?, ?)'
    );
    foreach ([
        [51, 'Hana', 'Fernandes', 'hana@example.test', 1],
        [95, 'Jakub', 'Klíma', 'sdileny@example.test', 0],
        [13, 'Jan', 'Novák', 'novak@example.test', 1],
        [14, 'Anna', 'Novák', 'novak+anna@example.test', 1],
        [52, 'Anna', 'Nováková', 'sdileny@example.test', 1],
        [15, 'Adéla', 'Tichá', 'adela_15@example.test', 1],
        [2, 'Jan', 'Černý', 'cerny@example.test', 1],
        [1, 'Anna', 'Cyril', 'cyril@example.test', 1],
        [3, 'Anna', 'Havel', 'havel@example.test', 1],
        [4, 'Anna', 'Chalupa', 'chalupa@example.test', 1],
        [5, 'Anna', 'Jelínek', 'jelinek@example.test', 1],
        [6, 'Pavel', 'Novák', 'pavel@example.test', 1],
    ] as $values) {
        $insert->execute($values);
    }

    $checks = [
        ['prázdný dotaz', '', [1, 2, 51, 3, 4, 5, 95, 14, 13, 6, 52, 15]],
        ['jméno', 'Jakub', [95]],
        ['příjmení', 'Novák', [14, 13, 6, 52]],
        ['jméno a příjmení', '  Jakub   Klima ', [95]],
        ['příjmení a jméno', 'Klíma Jakub', [95]],
        ['bez diakritiky', 'cerny', [2]],
        ['diakritika a velikost písmen', 'ČERNÝ', [2]],
        ['část e-mailu', 'leny@exa', [95, 52]],
        ['celý duplicitní e-mail', 'SDILENY@example.test', [95, 52]],
        ['ID', '95', [95]],
        ['ID s mřížkou', '#00052', [52]],
        ['neexistující ID', '995', []],
        ['literál podtržítka', '_15', [15]],
        ['literál procenta', '%', []],
        ['bez výsledků', 'žádná-shoda', []],
    ];
    foreach ($checks as [$scenario, $query, $expected]) {
        $page = identityAdminSearchAccounts($pdo, $query, 0);
        if (array_map('intval', array_column($page['accounts'], 'id')) !== $expected
            || $page['previous_offset'] !== null || $page['next_offset'] !== null) {
            throw new RuntimeException('Hledání selhalo: ' . $scenario);
        }
    }
    $inactive = identityAdminSearchAccounts($pdo, '#95', 0)['accounts'][0];
    if ((int) $inactive['aktivni'] !== 0 || (int) $inactive['email_overeno'] !== 1) {
        throw new RuntimeException('Výsledek neobsahuje skutečný stav účtu.');
    }

    $pdo->exec("INSERT INTO verejni_uzivatele (id, jmeno, prijmeni, email) "
        . "SELECT 1000 + seq, 'Zkušební', CONCAT('Záznam ', LPAD(seq, 5, '0')), "
        . "CONCAT('mereni-', seq, '@example.test') FROM seq_1_to_50000");
    $first = identityAdminSearchAccounts($pdo, '', 0);
    $second = identityAdminSearchAccounts($pdo, '', 20);
    $last = identityAdminSearchAccounts($pdo, 'mereni-', 49980);
    if (count($first['accounts']) !== 20 || $first['next_offset'] !== 20
        || count($second['accounts']) !== 20 || $second['previous_offset'] !== 0 || $second['next_offset'] !== 40
        || array_intersect(array_column($first['accounts'], 'id'), array_column($second['accounts'], 'id')) !== []
        || count($last['accounts']) !== 20 || $last['next_offset'] !== null) {
        throw new RuntimeException('Stránkování nad velkou sadou selhalo.');
    }

    printf(
        "PASS: %d vyhledávacích scénářů, stav účtu a stránkování. MariaDB %s, 50 012 účtů.\n",
        count($checks),
        $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)
    );
    foreach (['prázdný' => '', 'častý' => 'example.test', 'selektivní' => 'mereni-43210', 'ID' => '#44210'] as $label => $query) {
        $samples = [];
        for ($i = 0; $i < 25; $i++) {
            $start = hrtime(true);
            identityAdminSearchAccounts($pdo, $query, 0);
            $samples[] = (hrtime(true) - $start) / 1e6;
        }
        sort($samples);
        printf("%s: medián %.2f ms, p95 %.2f ms\n", $label, $samples[12], $samples[23]);
    }
} finally {
    $pdo->exec('DROP DATABASE ' . $database);
}
