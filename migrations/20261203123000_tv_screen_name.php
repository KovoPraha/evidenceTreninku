<?php

declare(strict_types=1);

return [
    'id' => '20261203123000_tv_screen_name',
    'up' => static function (PDO $pdo): void {
        $columns = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql'
            ? $pdo->query('SHOW COLUMNS FROM tv_programs')->fetchAll(PDO::FETCH_COLUMN)
            : array_column($pdo->query('PRAGMA table_info(tv_programs)')->fetchAll(PDO::FETCH_ASSOC), 'name');
        if (!in_array('tv_screen_name', $columns, true)) {
            $pdo->exec('ALTER TABLE tv_programs ADD COLUMN tv_screen_name VARCHAR(120) NULL');
        }
    },
    'verify' => static function (PDO $pdo): bool {
        $pdo->query('SELECT tv_screen_name FROM tv_programs WHERE 1=0');
        return true;
    },
];
