<?php

declare(strict_types=1);

require_once __DIR__.'/articles.php';

function kbGroupOrders(PDO $db): array
{
    $orders = [];
    foreach (kbQuery($db, 'SELECT group_code, article_ids FROM kb_group_order'.staffAccessLockClause($db)) as $row) {
        $orders[$row['group_code']] = json_decode($row['article_ids'], true, 4, JSON_THROW_ON_ERROR);
    }
    return $orders;
}

// Project the saved positions onto the visible catalog. Never add an article from a stored ID.
function kbSections(array $catalog, array $orders): array
{
    $sections = [];
    foreach ($catalog as $id => $item) {
        $groups = !empty($item['locked']) ? ['locked'] : $item['groups'];
        foreach ($groups as $group) {
            $sections[$group][$id] = $item;
        }
    }
    foreach ($orders as $group => $ids) {
        if (!isset(KB_GROUPS[$group], $sections[$group])) {
            continue;
        }
        $items = $sections[$group];
        $ordered = [];
        foreach ($ids as $id) {
            if (isset($items[$id])) {
                $ordered[$id] = $items[$id];
                unset($items[$id]);
            }
        }
        // Keep new arrivals after the curated series, independent of subsequent revisions.
        ksort($items, SORT_NUMERIC);
        $sections[$group] = $ordered + $items;
    }
    return $sections;
}

function kbOrderSnapshot(string $group, array $items, bool $manual): string
{
    return hash('sha256', kbJson([$group, $manual, array_keys($items), array_column($items, 'id')]));
}

function kbSaveGroupOrder(PDO $db, string $group, string $snapshot, string $mode, string $payload): void
{
    kbCheck(isset(KB_GROUPS[$group]) && in_array($mode, ['manual', 'latest'], true));
    staffAccessTransaction($db, static function () use ($db, $group, $snapshot, $mode, $payload): void {
        $actor = kbActor($db);
        kbCheck((bool)$actor['chief']);
        $orders = kbGroupOrders($db);
        $items = kbSections(kbCatalog($db, $actor), $orders)[$group] ?? [];
        kbCheck(
            $items && $snapshot === kbOrderSnapshot($group, $items, isset($orders[$group])),
            'Seznam se mezitím změnil. Otevřete řazení znovu.'
        );
        $ids = [];
        if ($mode === 'manual') {
            $ids = json_decode($payload, true, 3);
            kbCheck(is_array($ids) && array_is_list($ids) && count($ids) === count($items));
            $remaining = $items;
            foreach ($ids as $id) {
                kbCheck(is_int($id) && isset($remaining[$id]));
                unset($remaining[$id]);
            }
        }
        kbQuery($db, 'DELETE FROM kb_group_order WHERE group_code=?', [$group]);
        if ($mode === 'manual') {
            kbQuery($db, 'INSERT INTO kb_group_order (group_code,article_ids) VALUES (?,?)', [$group,kbJson($ids)]);
        }
        kbAudit($db, (int)$actor['id'], 'group_order', 0, ['group' => $group,'mode' => $mode,'count' => count($items)]);
    });
}
