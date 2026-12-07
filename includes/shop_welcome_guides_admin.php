<?php

declare(strict_types=1);

require_once __DIR__ . '/shop_inventory.php';

function shopGuideSave(PDO $pdo, int $actor, array $input): int
{
    return shopInventoryTransaction($pdo, static function () use ($pdo, $actor, $input): int {
        shopInventoryActor($pdo, $actor, 'catalog_manager');
        $id = (int) ($input['guide_id'] ?? 0);
        $revision = (int) ($input['revision'] ?? 0);
        $action = $input['action'] ?? '';
        if ($action === 'save') {
            $title = trim((string) ($input['title'] ?? ''));
            $body = trim(str_replace("\r\n", "\n", (string) ($input['body'] ?? '')));
            $published = ($input['published'] ?? '') === '1' ? 1 : 0;
            if ($title === '' || $body === '' || mb_strlen($title) > 160 || mb_strlen($body) > 6000
                || preg_match('/[\x00-\x1F]/', $title) || preg_match('/[\x00-\x08\x0B-\x1F]/', $body)) {
                throw new DomainException('Zadejte název do 160 znaků a text do 6 000 znaků.');
            }
            if ($id === 0) {
                $pdo->prepare('INSERT INTO shop_welcome_guides(title,body,published,updated_by) VALUES(?,?,?,?)')->execute([$title,$body,$published,$actor]);
                return (int) $pdo->lastInsertId();
            }
            $update = $pdo->prepare('UPDATE shop_welcome_guides SET title=?,body=?,published=?,updated_by=?,revision=revision+1 WHERE id=? AND revision=?');
            $update->execute([$title,$body,$published,$actor,$id,$revision]);
        } elseif (in_array($action, ['attach','detach'], true)) {
            $update = $pdo->prepare('UPDATE shop_welcome_guides SET updated_by=?,revision=revision+1 WHERE id=? AND revision=?');
            $update->execute([$actor,$id,$revision]);
        } else {
            throw new DomainException('Neznámá změna pokynů.');
        }
        if ($update->rowCount() !== 1) {
            throw new DomainException('Pokyny se od otevření změnily. Zkontrolujte aktuální verzi.');
        }
        if ($action !== 'save') {
            $product = (int) ($input['product_id'] ?? 0);
            $check = $pdo->prepare('SELECT id FROM shop_products WHERE id=?' . shopInventoryLock($pdo));
            $check->execute([$product]);
            if (!$check->fetchColumn()) {
                throw new DomainException('Produkt už není dostupný.');
            }
            $sql = $action === 'attach'
                ? 'INSERT INTO shop_product_guides(product_id,guide_id) VALUES(?,?)'
                : 'DELETE FROM shop_product_guides WHERE product_id=? AND guide_id=?';
            $pdo->prepare($sql)->execute([$product,$id]);
        }
        return $id;
    });
}
