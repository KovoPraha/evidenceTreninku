<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__).'/includes/library/stats.php';

if (!in_array($argv[1] ?? '', ['--purge','--first-chief'], true)) {
    fwrite(STDERR, "Použití: --purge | --first-chief ID --confirm\n");
    exit(2);
}
require dirname(__DIR__).'/config.php';
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
if ($argv[1] === '--purge') {
    echo 'Odstraněné denní záznamy: '.kbPurge($db).PHP_EOL;
    exit;
}
$id = filter_var($argv[2] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
kbCheck($id && ($argv[3] ?? '') === '--confirm' && kbEnabled(), 'Vyžaduje zapnutý modul, ID a --confirm.');
staffAccessTransaction($db, static function () use ($db, $id): void {
    $people = kbCoaches($db);
    kbCheck(isset($people[$id]) && !array_filter(array_column($people, 'chief')), 'Vyžaduje skutečného trenéra a žádného aktivního šéfredaktora.');
    if ($people[$id]['revision']) {
        kbQuery($db, 'UPDATE kb_access SET chief=1,revision=revision+1 WHERE trainer_id=?', [$id]);
    } else {
        kbQuery($db, "INSERT INTO kb_access(trainer_id,chief,audiences,revision) VALUES(?,1,'[]',1)", [$id]);
    }
    kbAudit($db, 0, 'first_chief_cli', $id);
});
echo "Pověření uloženo.\n";
