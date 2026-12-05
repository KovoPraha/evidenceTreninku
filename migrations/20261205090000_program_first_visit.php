<?php

declare(strict_types=1);

return [
    'id' => '20261205090000_program_first_visit',
    'up' => static function (PDO $pdo): void {
        $columns = [
            'club_program_offers' => [
                'visit_meeting' => 'VARCHAR(240) NULL',
                'visit_equipment' => 'VARCHAR(500) NULL',
                'visit_contact' => 'VARCHAR(240) NULL',
                'visit_revision' => 'INTEGER NOT NULL DEFAULT 0',
            ],
            'club_program_enrollments' => [
                'visit_plan_id' => 'BIGINT NULL',
                'visit_revision' => 'INTEGER NOT NULL DEFAULT 0',
            ],
        ];
        foreach ($columns as $table => $fields) {
            $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
            $rows = $pdo->query($mysql ? "SHOW COLUMNS FROM $table" : "PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
            $names = array_column($rows, $mysql ? 'Field' : 'name');
            foreach ($fields as $field => $type) {
                if (!in_array($field, $names, true)) {
                    $pdo->exec("ALTER TABLE $table ADD COLUMN $field $type");
                }
            }
        }
    },
    'verify' => static function (PDO $pdo): bool {
        $pdo->query('SELECT visit_plan_id,visit_revision FROM club_program_enrollments WHERE 1=0');
        $pdo->query('SELECT visit_meeting,visit_equipment,visit_contact,visit_revision FROM club_program_offers WHERE 1=0');
        return true;
    },
];
