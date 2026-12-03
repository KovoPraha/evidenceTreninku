<?php

declare(strict_types=1);

return [
    'id' => '20261203120000_tv_broadcast',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $columns = $mysql
            ? $pdo->query('SHOW COLUMNS FROM tv_programs')->fetchAll(PDO::FETCH_COLUMN)
            : array_column($pdo->query('PRAGMA table_info(tv_programs)')->fetchAll(PDO::FETCH_ASSOC), 'name');
        $definitions = [
            'tv_channel_id' => 'BIGINT NULL',
            'tv_starts_at' => 'BIGINT NULL',
            'tv_ends_at' => 'BIGINT NULL',
            'tv_end_date_only' => 'INT NOT NULL DEFAULT 0',
            'tv_paused' => 'INT NOT NULL DEFAULT 0',
            'tv_channel_mode' => 'VARCHAR(10) NULL',
            'tv_override_id' => 'BIGINT NULL',
        ];
        foreach (array_diff_key($definitions, array_flip($columns)) as $column => $type) {
            $pdo->exec("ALTER TABLE tv_programs ADD COLUMN $column $type");
        }
        $indexes = $mysql
            ? array_column($pdo->query('SHOW INDEX FROM tv_programs')->fetchAll(PDO::FETCH_ASSOC), 'Key_name')
            : array_column($pdo->query('PRAGMA index_list(tv_programs)')->fetchAll(PDO::FETCH_ASSOC), 'name');
        if (!in_array('idx_tv_channel_window', $indexes, true)) {
            $pdo->exec('CREATE INDEX idx_tv_channel_window ON tv_programs(tv_channel_id,tv_starts_at,tv_ends_at)');
        }
    },
    'verify' => static function (PDO $pdo): bool {
        $pdo->query('SELECT tv_channel_id,tv_starts_at,tv_ends_at,tv_end_date_only,tv_paused,'
            . 'tv_channel_mode,tv_override_id FROM tv_programs WHERE 1=0');
        return true;
    },
];
