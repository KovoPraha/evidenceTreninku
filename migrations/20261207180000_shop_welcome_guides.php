<?php

declare(strict_types=1);

return [
    'id' => '20261207180000_shop_welcome_guides',
    'up' => static function (PDO $pdo): void {
        $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $id = $mysql ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
        $pdo->exec("CREATE TABLE IF NOT EXISTS shop_welcome_guides (
            id $id, title VARCHAR(160) NOT NULL UNIQUE, body TEXT NOT NULL, published INTEGER NOT NULL DEFAULT 0,
            revision INTEGER NOT NULL DEFAULT 1, updated_by INT NOT NULL
        )$tail");
        $pdo->exec("CREATE TABLE IF NOT EXISTS shop_product_guides (
            product_id BIGINT UNSIGNED NOT NULL, guide_id BIGINT UNSIGNED NOT NULL,
            PRIMARY KEY(product_id,guide_id), FOREIGN KEY(product_id) REFERENCES shop_products(id),
            FOREIGN KEY(guide_id) REFERENCES shop_welcome_guides(id)
        )$tail");
    },
    'verify' => static function (PDO $pdo): bool {
        $pdo->query('SELECT g.title,g.body,g.published,g.revision,g.updated_by,p.product_id FROM shop_welcome_guides g JOIN shop_product_guides p ON p.guide_id=g.id WHERE 1=0');
        return true;
    },
];
