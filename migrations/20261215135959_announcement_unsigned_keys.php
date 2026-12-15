<?php

declare(strict_types=1);

// Prepare only the six dependent tables for the legacy unsigned parent.
// 140000 remains immutable and supplies the people table and secondary indexes.
$unsigned = static function (PDO $pdo): bool {
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
        return false;
    }
    $column = $pdo->query("SELECT COLUMN_TYPE FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='oznameni' AND COLUMN_NAME='id' AND COLUMN_KEY='PRI'")->fetchColumn();
    $type = preg_replace('/\(\d+\)/', '', strtolower((string) $column));
    if (!in_array($type, ['int', 'int unsigned'], true)) {
        throw new RuntimeException('Unexpected oznameni primary key');
    }
    return $type === 'int unsigned';
};

$tables = [
    "announcement_board" => "announcement_id INT UNSIGNED PRIMARY KEY, actor_position VARCHAR(32) NOT NULL,
        state VARCHAR(24) NOT NULL, target_mode VARCHAR(16) NOT NULL,
        publish_at DATETIME NOT NULL, expires_at DATETIME NULL, published_at DATETIME NULL,
        archived_at DATETIME NULL, send_email INT NOT NULL DEFAULT 0,
        request_key CHAR(64) NOT NULL UNIQUE, revision INT NOT NULL DEFAULT 1,
        author_name VARCHAR(255) NOT NULL, FOREIGN KEY(announcement_id) REFERENCES oznameni(id) ON DELETE RESTRICT",
    "announcement_board_targets" => "announcement_id INT UNSIGNED NOT NULL, team_id BIGINT UNSIGNED NOT NULL,
        PRIMARY KEY(announcement_id,team_id), FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT,
        FOREIGN KEY(team_id) REFERENCES club_teams(id) ON DELETE RESTRICT",
    "announcement_board_recipients" => "id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, announcement_id INT UNSIGNED NOT NULL, identity_type VARCHAR(16) NOT NULL,
        identity_id BIGINT UNSIGNED NOT NULL, recipient_name VARCHAR(255) NOT NULL, first_read_at DATETIME NULL,
        mail_disposition VARCHAR(24) NOT NULL DEFAULT 'not_requested', access_revoked_at DATETIME NULL,
        UNIQUE(announcement_id,identity_type,identity_id),
        FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT",
    "announcement_board_dispatch" => "announcement_id INT UNSIGNED PRIMARY KEY, message_id BIGINT UNSIGNED NOT NULL UNIQUE,
        FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT,
        FOREIGN KEY(message_id) REFERENCES roster_messages(id) ON DELETE RESTRICT",
    "announcement_board_audit" => "id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, announcement_id INT UNSIGNED NOT NULL, actor_id INT NOT NULL,
        action VARCHAR(32) NOT NULL, detail TEXT NOT NULL, occurred_at DATETIME NOT NULL,
        FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT",
    "announcement_board_attachments" => "id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, announcement_id INT UNSIGNED NOT NULL, storage_key VARCHAR(255) NOT NULL UNIQUE,
        file_name VARCHAR(255) NOT NULL, mime_type VARCHAR(100) NOT NULL, byte_size BIGINT UNSIGNED NOT NULL, sha256_hex CHAR(64) NOT NULL,
        FOREIGN KEY(announcement_id) REFERENCES announcement_board(announcement_id) ON DELETE RESTRICT"
];

// Existing DDL may have committed even if the corresponding ledger entry is absent.
$compatible = static function (PDO $pdo, bool $isUnsigned, bool $complete) use ($tables): bool {
    $expected = [
        'announcement_board' => ['announcement_id' => 'oznameni.id'],
        'announcement_board_targets' => ['team_id' => 'club_teams.id'],
        'announcement_board_recipients' => [],
        'announcement_board_dispatch' => ['message_id' => 'roster_messages.id'],
        'announcement_board_audit' => [],
        'announcement_board_attachments' => [],
        'announcement_board_recipient_people' => ['recipient_id' => 'announcement_board_recipients.id', 'sportovec_id' => 'sportovci.id'],
    ];
    $columns = $pdo->prepare("SELECT c.COLUMN_NAME, c.COLUMN_TYPE, c.IS_NULLABLE
        FROM information_schema.COLUMNS c
        WHERE c.TABLE_SCHEMA=DATABASE() AND c.TABLE_NAME=? ORDER BY c.ORDINAL_POSITION");
    $references = $pdo->prepare("SELECT k.COLUMN_NAME, CONCAT(k.REFERENCED_TABLE_NAME,'.',k.REFERENCED_COLUMN_NAME)
        FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r
        ON k.CONSTRAINT_SCHEMA=r.CONSTRAINT_SCHEMA AND k.TABLE_NAME=r.TABLE_NAME AND k.CONSTRAINT_NAME=r.CONSTRAINT_NAME
        WHERE k.TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME=? AND k.REFERENCED_TABLE_SCHEMA=DATABASE() AND r.DELETE_RULE='RESTRICT'");
    $keys = $pdo->prepare("SELECT GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND NON_UNIQUE=0 AND SUB_PART IS NULL
        GROUP BY INDEX_NAME ORDER BY INDEX_NAME='PRIMARY' DESC, INDEX_NAME");
    $unique = [
        'announcement_board' => ['announcement_id', 'request_key'],
        'announcement_board_targets' => ['announcement_id,team_id'],
        'announcement_board_recipients' => ['id', 'announcement_id,identity_type,identity_id'],
        'announcement_board_dispatch' => ['announcement_id', 'message_id'],
        'announcement_board_audit' => ['id'],
        'announcement_board_attachments' => ['id', 'storage_key'],
        'announcement_board_recipient_people' => ['recipient_id,sportovec_id'],
    ];
    foreach ($expected as $name => $foreignKeys) {
        $columns->execute([$name]);
        $fields = $columns->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
        if (!$fields) {
            if ($complete && isset($tables[$name])) {
                return false;
            }
            continue;
        }
        $keys->execute([$name]);
        if ($keys->fetchAll(PDO::FETCH_COLUMN) !== $unique[$name]) {
            return false;
        }
        if (isset($tables[$name])) {
            $id = $fields['announcement_id'] ?? [];
            $type = preg_replace('/\(\d+\)/', '', strtolower($id['COLUMN_TYPE'] ?? ''));
            if ($type !== ($isUnsigned ? 'int unsigned' : 'int') || $id['IS_NULLABLE'] !== 'NO') {
                return false;
            }
            if ($name !== 'announcement_board') {
                $foreignKeys['announcement_id'] = 'announcement_board.announcement_id';
            }
        }
        $references->execute([$name]);
        if ($references->fetchAll(PDO::FETCH_KEY_PAIR) != $foreignKeys) {
            return false;
        }
    }
    return true;
};

return [
    'id' => '20261215135959_announcement_unsigned_keys',
    'up' => static function (PDO $pdo) use ($unsigned, $compatible, $tables): void {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
            return;
        }
        $isUnsigned = $unsigned($pdo);
        if (!$compatible($pdo, $isUnsigned, false)) {
            throw new RuntimeException('Incompatible partial announcement board schema');
        }
        if ($isUnsigned) {
            foreach ($tables as $table => $definition) {
                $pdo->exec("CREATE TABLE IF NOT EXISTS $table ($definition) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }
        }
    },
    'verify' => static function (PDO $pdo) use ($unsigned, $compatible): bool {
        return !$unsigned($pdo) || $compatible($pdo, true, true);
    },
];
