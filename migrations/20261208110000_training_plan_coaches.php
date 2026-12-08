<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/member_charge_read.php';

return [
    'id' => '20261208110000_training_plan_coaches',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $pdo->exec('CREATE TABLE IF NOT EXISTS training_plan_coaches (
            plan_id INT NOT NULL,
            trainer_id INT NOT NULL,
            PRIMARY KEY (plan_id, trainer_id),
            ' . ($mysql ? 'KEY idx_training_plan_coaches_trainer (trainer_id, plan_id),' : '') . '
            CONSTRAINT fk_plan_coaches_plan FOREIGN KEY (plan_id) REFERENCES planovane_treninky(id) ON DELETE CASCADE,
            CONSTRAINT fk_plan_coaches_trainer FOREIGN KEY (trainer_id) REFERENCES treneri(id) ON DELETE CASCADE
        )' . ($mysql ? ' ENGINE=InnoDB' : ''));
        // The composite primary key covers plan lookups. The reverse index covers coach lookups.
        if (!$mysql) {
            $pdo->exec('CREATE INDEX IF NOT EXISTS idx_training_plan_coaches_trainer ON training_plan_coaches(trainer_id, plan_id)');
        }
    },
    'verify' => static function (PDO $pdo): bool {
        if (!memberChargeReadTableExists($pdo, 'training_plan_coaches')) {
            return false;
        }
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $indexes = $pdo->query('SHOW INDEX FROM training_plan_coaches')->fetchAll(PDO::FETCH_ASSOC);
            return in_array('idx_training_plan_coaches_trainer', array_column($indexes, 'Key_name'), true);
        }
        $indexes = $pdo->query('PRAGMA index_list(training_plan_coaches)')->fetchAll(PDO::FETCH_ASSOC);
        return in_array('idx_training_plan_coaches_trainer', array_column($indexes, 'name'), true);
    },
];
