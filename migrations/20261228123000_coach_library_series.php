<?php

declare(strict_types=1);

// Chapters and dependencies are one ordered, revision-locked document. Text revisions are append-only.
return [
    'id' => '20261228123000_coach_library_series',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $pk = $mysql ? 'BIGINT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $body = $mysql ? 'MEDIUMTEXT' : 'TEXT';
        $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        $pdo->exec("CREATE TABLE IF NOT EXISTS kb_series (
            id $pk, owner INT NOT NULL, revision INT NOT NULL, plan $body NOT NULL, modified BIGINT NOT NULL
        )$suffix");
        $pdo->exec("CREATE TABLE IF NOT EXISTS kb_series_revisions (
            id $pk, series_id BIGINT NOT NULL, chapter CHAR(17) NOT NULL, author INT NOT NULL,
            payload $body NOT NULL, modified BIGINT NOT NULL, FOREIGN KEY(series_id) REFERENCES kb_series(id)
        )$suffix");
        $pdo->exec("CREATE TABLE IF NOT EXISTS kb_series_requests (
            owner INT NOT NULL, request_id CHAR(64) NOT NULL, digest CHAR(64) NOT NULL,
            result TEXT NOT NULL, PRIMARY KEY(owner,request_id)
        )$suffix");
    },
    'verify' => static function (PDO $pdo): bool {
        try {
            return $pdo->query('SELECT id, owner, revision, plan, modified FROM kb_series WHERE 1=0') !== false
                && $pdo->query('SELECT id, series_id, chapter, author, payload, modified FROM kb_series_revisions WHERE 1=0') !== false
                && $pdo->query('SELECT owner, request_id, digest, result FROM kb_series_requests WHERE 1=0') !== false;
        } catch (Throwable) {
            return false;
        }
    },
];
