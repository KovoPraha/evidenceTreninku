<?php

declare(strict_types=1);

return [
    'id' => '20261201170000_training_bot_submissions',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $pdo->exec($mysql ? <<<'SQL'
            CREATE TABLE IF NOT EXISTS training_bot_submissions (
                submission_id CHAR(36) NOT NULL PRIMARY KEY,
                payload_hash CHAR(64) NOT NULL,
                training_id INT NULL UNIQUE,
                created_at DATETIME NOT NULL,
                KEY idx_training_bot_created (created_at),
                CONSTRAINT fk_training_bot_training FOREIGN KEY(training_id) REFERENCES treninky(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL : <<<'SQL'
            CREATE TABLE IF NOT EXISTS training_bot_submissions (
                submission_id TEXT NOT NULL PRIMARY KEY,
                payload_hash TEXT NOT NULL,
                training_id INTEGER NULL UNIQUE,
                created_at TEXT NOT NULL,
                FOREIGN KEY(training_id) REFERENCES treninky(id) ON DELETE SET NULL
            )
            SQL);
    },
    'verify' => static function (PDO $pdo): bool {
        try {
            $pdo->query('SELECT submission_id,payload_hash,training_id,created_at FROM training_bot_submissions LIMIT 0');
            return true;
        } catch (PDOException) {
            return false;
        }
    },
];
