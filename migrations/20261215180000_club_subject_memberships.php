<?php

declare(strict_types=1);

return [
    'id' => '20261215180000_club_subject_memberships',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $id = $mysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $teamId = $mysql ? 'BIGINT UNSIGNED' : 'INTEGER';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subjects (
            id '.$id.', ico CHAR(8) NOT NULL UNIQUE, name VARCHAR(160) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'.$suffix);
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_sections (
            id '.$id.', subject_id INT NOT NULL, name VARCHAR(160) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(subject_id,name),
            FOREIGN KEY(subject_id) REFERENCES club_subjects(id) ON DELETE RESTRICT
        )'.$suffix);
        // Append-only rules: a null subject ends a mapping. The last event per date wins.
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_roster_rules (
            id '.$id.', team_id '.$teamId.' NOT NULL, subject_id INT NULL, section_id INT NULL,
            effective_on DATE NOT NULL, actor_trainer_id INT NOT NULL, reason VARCHAR(1000) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(team_id) REFERENCES club_teams(id) ON DELETE RESTRICT,
            FOREIGN KEY(subject_id) REFERENCES club_subjects(id) ON DELETE RESTRICT,
            FOREIGN KEY(section_id) REFERENCES club_subject_sections(id) ON DELETE RESTRICT
        )'.$suffix);
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_manual_events (
            id '.$id.', sportovec_id INT NOT NULL, subject_id INT NOT NULL, section_id INT NULL,
            mode VARCHAR(12) NOT NULL, effective_on DATE NOT NULL,
            actor_trainer_id INT NOT NULL, reason VARCHAR(1000) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(sportovec_id) REFERENCES sportovci(id) ON DELETE RESTRICT,
            FOREIGN KEY(subject_id) REFERENCES club_subjects(id) ON DELETE RESTRICT,
            FOREIGN KEY(section_id) REFERENCES club_subject_sections(id) ON DELETE RESTRICT
        )'.$suffix);
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_primary_events (
            id '.$id.', sportovec_id INT NOT NULL, subject_id INT NULL, effective_on DATE NOT NULL,
            actor_trainer_id INT NOT NULL, reason VARCHAR(1000) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(sportovec_id) REFERENCES sportovci(id) ON DELETE RESTRICT,
            FOREIGN KEY(subject_id) REFERENCES club_subjects(id) ON DELETE RESTRICT
        )'.$suffix);
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_config_events (
            id '.$id.', entity_type VARCHAR(20) NOT NULL, entity_id INT NOT NULL,
            actor_trainer_id INT NOT NULL, reason VARCHAR(1000) NOT NULL,
            before_json TEXT NOT NULL, after_json TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'.$suffix);
        $pdo->exec('CREATE TABLE IF NOT EXISTS club_subject_mutex (id INT PRIMARY KEY, revision INT NOT NULL)'.$suffix);
        $pdo->exec($mysql ? 'INSERT IGNORE INTO club_subject_mutex(id,revision) VALUES(1,0)'
            : 'INSERT OR IGNORE INTO club_subject_mutex(id,revision) VALUES(1,0)');
        foreach ([
            ['club_subject_roster_rules','idx_subject_roster_date','team_id,effective_on,id'],
            ['club_subject_manual_events','idx_subject_manual_person','sportovec_id,effective_on,id'],
            ['club_subject_primary_events','idx_subject_primary_person','sportovec_id,effective_on,id'],
        ] as [$table,$index,$columns]) {
            if ($mysql) {
                $q = $pdo->prepare('SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?');
                $q->execute([$table,$index]);
                if ($q->fetchColumn()) {
                    continue;
                }
            }
            $pdo->exec('CREATE INDEX '.($mysql ? '' : 'IF NOT EXISTS ').$index.' ON '.$table.'('.$columns.')');
        }
    },
    'verify' => static function (PDO $pdo): bool {
        try {
            foreach (['club_subjects','club_subject_sections','club_subject_roster_rules','club_subject_manual_events',
                'club_subject_primary_events','club_subject_config_events','club_subject_mutex'] as $table) {
                $pdo->query('SELECT id FROM '.$table.' WHERE 1=0');
            }
            return (int)$pdo->query('SELECT COUNT(*) FROM club_subject_mutex WHERE id=1')->fetchColumn() === 1;
        } catch (PDOException) {
            return false;
        }
    },
];
