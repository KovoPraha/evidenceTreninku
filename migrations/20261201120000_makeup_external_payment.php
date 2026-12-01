<?php

declare(strict_types=1);

return [
    'id' => '20261201120000_makeup_external_payment',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        if ($mysql) {
            $columns = $pdo->query('SHOW COLUMNS FROM club_program_enrollments')->fetchAll(PDO::FETCH_ASSOC);
            $names = array_column($columns, 'Field');
            foreach ([
                'external_payment_status' => "VARCHAR(16) NOT NULL DEFAULT 'unconfirmed'",
                'external_payment_confirmed_at' => 'DATETIME NULL',
                'external_payment_confirmed_by_trainer_id' => 'INT NULL',
                'external_payment_reference' => 'VARCHAR(120) NULL',
                'external_payment_note' => 'VARCHAR(1000) NULL',
            ] as $name => $definition) {
                if (!in_array($name, $names, true)) {
                    $pdo->exec('ALTER TABLE club_program_enrollments ADD COLUMN ' . $name . ' ' . $definition);
                }
            }
            $source = array_values(array_filter($columns, static fn (array $column): bool => $column['Field'] === 'source_order_item_id'))[0] ?? null;
            $foreignKey = "SELECT 1 FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() "
                . "AND TABLE_NAME='club_program_enrollments' AND CONSTRAINT_NAME='fk_club_program_enrollment_order_item' LIMIT 1";
            if ($source !== null && $source['Null'] === 'NO') {
                if ($pdo->query($foreignKey)->fetchColumn()) {
                    $pdo->exec('ALTER TABLE club_program_enrollments DROP FOREIGN KEY fk_club_program_enrollment_order_item');
                }
                $pdo->exec('ALTER TABLE club_program_enrollments MODIFY source_order_item_id BIGINT UNSIGNED NULL');
            }
            if (!$pdo->query($foreignKey)->fetchColumn()) {
                $pdo->exec('ALTER TABLE club_program_enrollments ADD CONSTRAINT fk_club_program_enrollment_order_item '
                    . 'FOREIGN KEY (source_order_item_id) REFERENCES shop_order_items(id) ON DELETE RESTRICT');
            }
            return;
        }

        $columns = $pdo->query('PRAGMA table_info(club_program_enrollments)')->fetchAll(PDO::FETCH_ASSOC);
        $names = array_column($columns, 'name');
        $source = array_values(array_filter($columns, static fn (array $column): bool => $column['name'] === 'source_order_item_id'))[0] ?? null;
        if ($source !== null && (int) $source['notnull'] === 1) {
            if ($pdo->inTransaction()) {
                throw new RuntimeException('SQLite rebuild requires a standalone migration.');
            }
            $sql = (string) $pdo->query("SELECT sql FROM sqlite_master WHERE type='table' AND name='club_program_enrollments'")->fetchColumn();
            $sql = preg_replace('/^CREATE\s+TABLE\s+[`"]?club_program_enrollments[`"]?/i', 'CREATE TABLE club_program_enrollments_external_next', $sql, 1);
            $sql = preg_replace('/\bsource_order_item_id\s+INTEGER\s+NOT\s+NULL\b/i', 'source_order_item_id INTEGER NULL', (string) $sql, 1, $changed);
            if ($changed !== 1) {
                throw new RuntimeException('Cannot make source order item nullable.');
            }
            $objects = $pdo->query("SELECT sql FROM sqlite_master WHERE tbl_name='club_program_enrollments' AND type IN ('index','trigger') AND sql IS NOT NULL")
                ->fetchAll(PDO::FETCH_COLUMN);
            $quoted = implode(',', array_map(static fn (string $name): string => '"' . $name . '"', $names));
            $foreignKeys = (int) $pdo->query('PRAGMA foreign_keys')->fetchColumn();
            $pdo->exec('PRAGMA foreign_keys=OFF');
            try {
                $pdo->beginTransaction();
                $pdo->exec((string) $sql);
                $pdo->exec('INSERT INTO club_program_enrollments_external_next(' . $quoted . ') SELECT ' . $quoted . ' FROM club_program_enrollments');
                $pdo->exec('DROP TABLE club_program_enrollments');
                $pdo->exec('ALTER TABLE club_program_enrollments_external_next RENAME TO club_program_enrollments');
                foreach ($objects as $object) {
                    $pdo->exec((string) $object);
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            } finally {
                $pdo->exec('PRAGMA foreign_keys=' . ($foreignKeys ? 'ON' : 'OFF'));
            }
            if ($pdo->query('PRAGMA foreign_key_check')->fetchColumn() !== false) {
                throw new RuntimeException('Enrollment foreign key check failed.');
            }
        }
        foreach ([
            'external_payment_status' => "TEXT NOT NULL DEFAULT 'unconfirmed'",
            'external_payment_confirmed_at' => 'TEXT NULL',
            'external_payment_confirmed_by_trainer_id' => 'INTEGER NULL',
            'external_payment_reference' => 'TEXT NULL',
            'external_payment_note' => 'TEXT NULL',
        ] as $name => $definition) {
            if (!in_array($name, $names, true)) {
                $pdo->exec('ALTER TABLE club_program_enrollments ADD COLUMN ' . $name . ' ' . $definition);
            }
        }
    },
    'verify' => static function (PDO $pdo): bool {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $columns = $mysql
            ? $pdo->query('SHOW COLUMNS FROM club_program_enrollments')->fetchAll(PDO::FETCH_ASSOC)
            : $pdo->query('PRAGMA table_info(club_program_enrollments)')->fetchAll(PDO::FETCH_ASSOC);
        $byName = [];
        foreach ($columns as $column) {
            $byName[$mysql ? $column['Field'] : $column['name']] = $column;
        }
        foreach (['source_order_item_id', 'external_payment_status', 'external_payment_confirmed_at',
            'external_payment_confirmed_by_trainer_id', 'external_payment_reference', 'external_payment_note'] as $name) {
            if (!isset($byName[$name])) {
                return false;
            }
        }
        if ($mysql) {
            $foreignKey = $pdo->query("SELECT 1 FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() "
                . "AND TABLE_NAME='club_program_enrollments' AND CONSTRAINT_NAME='fk_club_program_enrollment_order_item' LIMIT 1");
            return $byName['source_order_item_id']['Null'] === 'YES' && (bool) $foreignKey->fetchColumn();
        }
        return (int) $byName['source_order_item_id']['notnull'] === 0;
    },
];
