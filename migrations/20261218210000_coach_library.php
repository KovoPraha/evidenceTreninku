<?php

declare(strict_types=1);

$libraryTables = static function (PDO $pdo): array {
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $pk = $mysql ? 'BIGINT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $body = $mysql ? 'MEDIUMTEXT' : 'TEXT';
    return [
        'kb_access' => 'trainer_id INT PRIMARY KEY, chief INT NOT NULL, audiences TEXT NOT NULL, revision INT NOT NULL',
        'kb_articles' => "id $pk, author INT NOT NULL, current_id BIGINT NOT NULL DEFAULT 0, archived INT NOT NULL DEFAULT 0, revision INT NOT NULL DEFAULT 1",
        'kb_versions' => "id $pk, article BIGINT NOT NULL, owner INT NOT NULL, published INT NOT NULL DEFAULT 0, base_revision INT NOT NULL,
            revision INT NOT NULL DEFAULT 1, method INT NOT NULL DEFAULT 0, payload $body NOT NULL, modified BIGINT NOT NULL,
            FOREIGN KEY(article) REFERENCES kb_articles(id)",
        'kb_audit' => "id $pk, actor INT NOT NULL, event VARCHAR(32) NOT NULL, target BIGINT NOT NULL, details TEXT NOT NULL, happened BIGINT NOT NULL",
        'kb_visits' => "id $pk, reader INT NOT NULL, version_id BIGINT NOT NULL, method INT NOT NULL, started BIGINT NOT NULL, touched BIGINT NOT NULL,
            visit_day CHAR(10) NOT NULL, opens INT NOT NULL, seconds INT NULL, UNIQUE(reader,version_id,visit_day,method), FOREIGN KEY(version_id) REFERENCES kb_versions(id)",
    ];
};

return [
    'id' => '20261218210000_coach_library',
    'up' => static function (PDO $pdo) use ($libraryTables): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        foreach ($libraryTables($pdo) as $table => $columns) {
            $pdo->exec("CREATE TABLE IF NOT EXISTS $table ($columns)$suffix");
        }
        foreach (['kb_versions' => 'article, published', 'kb_visits' => 'reader, touched', 'kb_audit' => 'target, event'] as $table => $columns) {
            $name = $table . '_lookup';
            if ($mysql) {
                $stmt = $pdo->prepare('SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?');
                $stmt->execute([$table, $name]);
                if ($stmt->fetchColumn()) {
                    continue;
                }
            }
            $guard = $mysql ? '' : 'IF NOT EXISTS ';
            $pdo->exec("CREATE INDEX $guard$name ON $table ($columns)");
        }
    },
    'verify' => static function (PDO $pdo) use ($libraryTables): bool {
        foreach ($libraryTables($pdo) as $table => $columns) {
            try {
                $pdo->query("SELECT 1 FROM $table WHERE 1=0");
            } catch (Throwable) {
                return false;
            }
        }
        return true;
    },
];
