<?php

declare(strict_types=1);

return [
    'id' => '20261220163000_coach_library_order',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $body = $mysql ? 'MEDIUMTEXT' : 'TEXT';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        $pdo->exec("CREATE TABLE IF NOT EXISTS kb_group_order (
            group_code VARCHAR(24) PRIMARY KEY,
            article_ids $body NOT NULL
        )$suffix");
    },
    'verify' => static function (PDO $pdo): bool {
        try {
            return $pdo->query('SELECT group_code, article_ids FROM kb_group_order WHERE 1=0') !== false;
        } catch (Throwable) {
            return false;
        }
    },
];
