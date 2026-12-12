<?php

declare(strict_types=1);

return [
    'id' => '20261212120000_kis_widget_devices',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $pdo->exec('CREATE TABLE IF NOT EXISTS kis_widget_devices (
            id CHAR(32) NOT NULL PRIMARY KEY,
            credential_hash CHAR(64) NOT NULL,
            verification_code CHAR(6) NOT NULL,
            platform VARCHAR(12) NOT NULL,
            pairing_expires_at BIGINT NOT NULL,
            identity_type VARCHAR(12) NULL,
            identity_id INT NULL,
            session_version INT NULL,
            person_id INT NULL,
            allow_rsvp SMALLINT NOT NULL DEFAULT 0,
            approved_at BIGINT NULL,
            expires_at BIGINT NULL,
            revoked_at BIGINT NULL,
            last_used_at BIGINT NULL
            ' . ($mysql ? ', INDEX idx_widget_owner (identity_type, identity_id), INDEX idx_widget_pairing (pairing_expires_at)' : '') . '
        )' . ($mysql ? ' ENGINE=InnoDB' : ''));
        if (!$mysql) {
            $pdo->exec('CREATE INDEX IF NOT EXISTS idx_widget_owner ON kis_widget_devices(identity_type,identity_id)');
            $pdo->exec('CREATE INDEX IF NOT EXISTS idx_widget_pairing ON kis_widget_devices(pairing_expires_at)');
        }
    },
    'verify' => static function (PDO $pdo): bool {
        try {
            return $pdo->query('SELECT id,credential_hash,verification_code,platform,pairing_expires_at,identity_type,'
                . 'identity_id,session_version,person_id,allow_rsvp,approved_at,expires_at,revoked_at,last_used_at '
                . 'FROM kis_widget_devices WHERE 1=0') !== false;
        } catch (PDOException) {
            return false;
        }
    },
];
