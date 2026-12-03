<?php

declare(strict_types=1);

return [
    'id' => '20261203120000_roster_whatsapp_groups',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $id = $mysql ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $ref = $mysql ? 'BIGINT UNSIGNED' : 'INTEGER';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        $url = $mysql ? 'VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin' : 'VARCHAR(255)';
        $pdo->exec("CREATE TABLE IF NOT EXISTS roster_whatsapp_groups (
            id $id, name VARCHAR(120) NOT NULL, purpose VARCHAR(500) NOT NULL,
            invite_url $url NULL UNIQUE, kind VARCHAR(16) NOT NULL, status VARCHAR(16) NOT NULL,
            athletes INTEGER NOT NULL, guardians INTEGER NOT NULL, starts_on DATE NULL, ends_on DATE NULL,
            event_id $ref NULL, contact VARCHAR(160) NOT NULL, version INTEGER NOT NULL DEFAULT 1,
            FOREIGN KEY (event_id) REFERENCES club_events(id) ON DELETE RESTRICT
        )$suffix");
        $pdo->exec("CREATE TABLE IF NOT EXISTS roster_whatsapp_targets (
            group_id $ref NOT NULL, team_id $ref NOT NULL, PRIMARY KEY (group_id, team_id),
            FOREIGN KEY (group_id) REFERENCES roster_whatsapp_groups(id) ON DELETE CASCADE,
            FOREIGN KEY (team_id) REFERENCES club_teams(id) ON DELETE RESTRICT
        )$suffix");
        if (!$mysql) {
            $pdo->exec('CREATE INDEX IF NOT EXISTS idx_roster_whatsapp_team ON roster_whatsapp_targets(team_id)');
        }
        $pdo->exec("CREATE TABLE IF NOT EXISTS roster_whatsapp_audit (
            id $id, group_id $ref NOT NULL, actor_id INT NOT NULL, action VARCHAR(24) NOT NULL,
            version INTEGER NOT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (group_id) REFERENCES roster_whatsapp_groups(id) ON DELETE RESTRICT,
            FOREIGN KEY (actor_id) REFERENCES treneri(id) ON DELETE RESTRICT
        )$suffix");
    },
    'verify' => static function (PDO $pdo): bool {
        foreach ([
            'roster_whatsapp_groups' => 'id,name,purpose,invite_url,kind,status,athletes,guardians,starts_on,ends_on,event_id,contact,version',
            'roster_whatsapp_targets' => 'group_id,team_id',
            'roster_whatsapp_audit' => 'id,group_id,actor_id,action,version,created_at',
        ] as $table => $columns) {
            $pdo->query("SELECT $columns FROM $table WHERE 1=0");
        }
        return true;
    },
];
