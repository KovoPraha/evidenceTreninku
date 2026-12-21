<?php

declare(strict_types=1);

require_once __DIR__ . '/shop_catalog_page_read.php';

/** @param array<string,mixed> $input @return array<string,mixed> */
function journeyFilteredCatalog(PDO $pdo, ?int $accountId, array $input): array
{
    $products = shopPublicCatalogCards($pdo);
    if ($accountId !== null) {
        $products = shopMemberPricesApplyToCatalog($pdo, $accountId, $products);
    }
    $size = trim((string)($input['velikost'] ?? ''));
    $stock = ($input['skladem'] ?? '') === '1';
    if ($size !== '' || $stock) {
        $products = array_values(array_filter($products, static function (array $product) use ($size, $stock): bool {
            foreach ($product['variants'] as $variant) {
                if ($stock && empty($variant['in_stock'])) {
                    continue;
                }
                if ($size === '' || mb_strtolower(shopCatalogSize($variant)) === mb_strtolower($size)) {
                    return true;
                }
            }
            return false;
        }));
    }
    return shopCatalogPageSelect($pdo, array_map('shopCatalogPageAmounts', $products), $input);
}

/** @param array<string,mixed> $variant */
function shopCatalogSize(array $variant): string
{
    foreach ($variant['attributes_detail'] ?? [] as $attribute) {
        if (preg_match('/velikost|size/iu', ($attribute['key'] ?? '').' '.($attribute['display_name'] ?? ''))) {
            return trim((string)$attribute['formatted_value']);
        }
    }
    return '';
}
