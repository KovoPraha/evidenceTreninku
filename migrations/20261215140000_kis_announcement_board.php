<?php

declare(strict_types=1);

return [
    'id' => '20261215140000_kis_announcement_board',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $int = $mysql ? 'INT' : 'INTEGER';
        $big = $mysql ? 'BIGINT UNSIGNED' : 'INTEGER';
        $pk = $mysql ? 'BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        $tables = [
            "announcement_board" => "announcement_id $int PRIMARY KEY, actor_position VARCHAR(32) NOT NULL,
                state VARCHAR(24) NOT NULL, target_mode VARCHAR(16) NOT NULL,
                publish_at DATETIME NOT NULL, expires_at DATETIME NULL, published_at DATETIME NULL,
                archived_at DATETIME NULL, send_email $int NOT NULL DEFAULT 0,
                request_key CHAR(64) NOT NULL UNIQUE, revision $int NOT NULL DEFAULT 1,
                author_name VARCHAR(255) NOT NULL, FOREIGN KEY(announcement_id) REFERENCES oznameni(id) ON DELETE RESTRICT",
            "announcement_board_targets" => "announcement_id $int NOT NULL, team_id $big NOT NULL,
                PRIMARY KEY(announcement_id,team_id), FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT,
                FOREIGN KEY(team_id) REFERENCES club_teams(id) ON DELETE RESTRICT",
            "announcement_board_recipients" => "id $pk, announcement_id $int NOT NULL, identity_type VARCHAR(16) NOT NULL,
                identity_id $big NOT NULL, recipient_name VARCHAR(255) NOT NULL, first_read_at DATETIME NULL,
                mail_disposition VARCHAR(24) NOT NULL DEFAULT 'not_requested', access_revoked_at DATETIME NULL,
                UNIQUE(announcement_id,identity_type,identity_id),
                FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT",
            "announcement_board_recipient_people" => "recipient_id $big NOT NULL, sportovec_id $int NOT NULL,
                PRIMARY KEY(recipient_id,sportovec_id), FOREIGN KEY(recipient_id) REFERENCES announcement_board_recipients(id) ON DELETE RESTRICT,
                FOREIGN KEY(sportovec_id) REFERENCES sportovci(id) ON DELETE RESTRICT",
            "announcement_board_dispatch" => "announcement_id $int PRIMARY KEY, message_id $big NOT NULL UNIQUE,
                FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT,
                FOREIGN KEY(message_id) REFERENCES roster_messages(id) ON DELETE RESTRICT",
            "announcement_board_audit" => "id $pk, announcement_id $int NOT NULL, actor_id $int NOT NULL,
                action VARCHAR(32) NOT NULL, detail TEXT NOT NULL, occurred_at DATETIME NOT NULL,
                FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT",
            "announcement_board_attachments" => "id $pk, announcement_id $int NOT NULL, storage_key VARCHAR(255) NOT NULL UNIQUE,
                file_name VARCHAR(255) NOT NULL, mime_type VARCHAR(100) NOT NULL, byte_size $big NOT NULL, sha256_hex CHAR(64) NOT NULL,
                FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT"
        ];
        foreach ($tables as $table => $definition) {
            $pdo->exec("CREATE TABLE IF NOT EXISTS $table ($definition)$suffix");
        }
        foreach ([
            ['announcement_board','idx_announcement_due','state,publish_at'],
            ['announcement_board_recipients','idx_announcement_inbox','identity_type,identity_id,announcement_id'],
            ['announcement_board_audit','idx_announcement_audit','announcement_id,id']
        ] as [$table,$index,$columns]) {
            if ($mysql) {
                $q = $pdo->prepare("SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?");
                $q->execute([$table,$index]);
                if ($q->fetchColumn()) {
                    continue;
                }
                $pdo->exec("CREATE INDEX $index ON $table ($columns)");
            } else {
                $pdo->exec("CREATE INDEX IF NOT EXISTS $index ON $table ($columns)");
            }
        }
    },
    'verify' => static function (PDO $pdo): bool {
        foreach (['announcement_board','announcement_board_targets','announcement_board_recipients',
            'announcement_board_recipient_people','announcement_board_dispatch','announcement_board_audit','announcement_board_attachments'] as $table) {
            try {
                $pdo->query("SELECT 1 FROM $table WHERE 1=0");
            } catch (Throwable) {
                return false;
            }
        }
        return true;
    },
];
