<?php

declare(strict_types=1);

require_once __DIR__.'/club_registration_consents.php';
require_once __DIR__.'/monthly_membership_catalog.php';

require_once __DIR__.'/shop_coupon.php';
require_once __DIR__.'/shop_payment_policy.php';
require_once __DIR__.'/club_finance.php';
require_once __DIR__.'/shop_number_series.php';
require_once __DIR__.'/shop_inventory.php';
require_once __DIR__.'/shop_fulfillment.php';

final class ShopCheckoutException extends RuntimeException
{
}

function shopCheckoutPragueNow(?DateTimeImmutable $now = null): DateTimeImmutable
{
    $timezone = new DateTimeZone('Europe/Prague');
    return ($now ?? new DateTimeImmutable('now', $timezone))->setTimezone($timezone);
}

function shopCheckoutPublicCodeDate(?DateTimeImmutable $now = null): string
{
    return shopCheckoutPragueNow($now)->format('ymd');
}

function shopCheckoutPaymentDueAt(int $dueDays, ?DateTimeImmutable $now = null): string
{
    if ($dueDays < 1 || $dueDays > 365) {
        throw new InvalidArgumentException('Splatnost objednávky není platná.');
    }
    return shopCheckoutPragueNow($now)->modify('+' . $dueDays . ' days')->setTime(23, 59, 59)->format('Y-m-d H:i:s');
}

require_once __DIR__.'/shop_beneficiary.php';
require_once __DIR__.'/club_program.php';
require_once __DIR__.'/club_event_shop.php';
require_once __DIR__.'/public_velodrome_shop.php';
require_once __DIR__.'/shop_member_pricing.php';
require_once __DIR__.'/shop_payment_notification.php';
require_once __DIR__.'/shop_purchase_mode.php';
require_once __DIR__.'/shop_order_customer_status.php';
require_once __DIR__.'/shop_ppl.php';
require_once __DIR__.'/shop_packeta.php';

function shopCheckoutColumnExists(PDO$pdo, string$table, string$column): bool
{
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $statement = $pdo->prepare(
            ('SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND ' .
    'COLUMN_NAME=? LIMIT 1')
        );
        $statement->execute([$table,$column]);
        return(bool)$statement->fetchColumn();
    }
    foreach ($pdo->query('PRAGMA table_info('.$table.')')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ((string)$row['name'] === $column) {
            return true;
        }
    }return false;
}

require_once __DIR__ . '/shop_storefront_read.php';
require_once __DIR__ . '/shop_variant_saleability.php';

/** @return list<array<string,mixed>> */
function shopStorefrontProducts(PDO $pdo, ?DateTimeImmutable $now = null): array
{
    return shopStorefrontReadRows($pdo, null, $now);
}
/** @return array<string,mixed> */
function shopCartGetOrCreate(PDO $pdo, int $accountId): array
{
    if ($accountId < 1) {
        throw new InvalidArgumentException('Košík vyžaduje přihlášený účet.');
    }
    $statement = $pdo->prepare("SELECT * FROM shop_carts WHERE active_account_id=? AND status='active'");
    $statement->execute([$accountId]);
    $cart = $statement->fetch(PDO::FETCH_ASSOC);
    if ($cart) {
        return $cart;
    }
    try {
        $insert = $pdo->prepare(
            "INSERT INTO shop_carts(cart_key,account_id,active_account_id,status) VALUES (?,?,?,'active')"
        );
        $insert->execute([bin2hex(random_bytes(16)), $accountId, $accountId]);
    } catch (PDOException $exception) {
        if ((string)$exception->getCode() !== '23000') {
            throw $exception;
        }
    }
    $statement->execute([$accountId]);
    $cart = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$cart) {
        throw new ShopCheckoutException('Aktivní košík se nepodařilo bezpečně založit.');
    }
    return $cart;
}

/** @return array<string,mixed> */
function shopCartDetail(PDO $pdo, int $accountId): array
{
    $cart = shopCartGetOrCreate($pdo, $accountId);
    $beneficiarySelect = shopBeneficiaryColumnExists($pdo, 'shop_cart_items')
        ? 'ci.beneficiary_sportovec_id'
        : 'NULL AS beneficiary_sportovec_id';
    $paymentPolicy = shopPaymentPolicyProductSelect($pdo, 'p');
    $deliveryMode = shopCheckoutColumnExists($pdo, 'shop_products', 'delivery_mode') ? 'p.delivery_mode' : "'pickup_only'"
    ;
    $statement = $pdo->prepare(
        'SELECT ci.id AS cart_item_id,ci.quantity,'.
            $beneficiarySelect.
            ',p.id AS product_id,p.offer_type,'.
            shopPacketaProductSelect($pdo).
            ' AS packeta_shipping_enabled,'.
            $deliveryMode.
            ' AS delivery_mode,'.
            $paymentPolicy.
            ' AS payment_method_policy,pub.public_name,'
        . 'v.id AS variant_id,v.sku,v.attributes_json,v.amount_minor,v.currency,v.catalog_status '
        . 'FROM shop_cart_items ci JOIN shop_variants v ON v.id=ci.variant_id '
        . 'JOIN shop_products p ON p.id=v.product_id '
        . 'JOIN shop_product_publications pub ON pub.product_id=p.id WHERE ci.cart_id=? ORDER BY ci.id'
    );
    $statement->execute([(int)$cart['id']]);
    $items = $statement->fetchAll(PDO::FETCH_ASSOC);
    $programRead = new ClubProgramReadContext($pdo);
    $programRead->warmTermsForVariants(array_map(
        static fn (array $item): int => (int) $item['variant_id'],
        array_values(array_filter($items, static fn (array $item): bool => $item['offer_type'] === 'program' && $item['catalog_status'
    ] === 'active'))
    ));
    $total = 0;
    $currency = null;
    foreach ($items as &$item) {
        shopMemberPriceApplyToItem($pdo, $accountId, $item);
        $item['line_amount_minor'] = (int)$item['amount_minor'] * (int)$item['quantity'];
        $total += $item['line_amount_minor'];
        $currency ??= (string)$item['currency'];
        $decoded = json_decode((string)$item['attributes_json'], true);
        $item['attributes'] = is_array($decoded) ? $decoded : [];
        $item['program_terms'] = null;
        $item['availability_error'] = null;
        if (($item['catalog_status'] ?? null) !== 'active') {
            $item['availability_error'] = 'Tato nabídka již není v prodeji. Odeberte ji z košíku a vyberte aktuální kroužek.'
            ;
            continue;
        }
        if (($item['offer_type'] ?? null) === 'program') {
            $state = clubProgramVariantSaleState($pdo, (int)$item['variant_id'], null, false, $programRead);
            $offer = $state['offer'];
            if (!$state['saleable']) {
                $item['availability_error'] = $state['reason'];
            } elseif ((int)($item['beneficiary_sportovec_id'] ?? 0) < 1) {
                $item['availability_error'] = 'U kroužku není vybrané dítě nebo účastník.';
            }
            if ($offer) {
                $item['program_terms'] = clubProgramTermsEffective($pdo, (int)$offer['program_id'], (int)$offer['id'], false, $programRead);
            }
        } elseif (shopProductRequiresAthlete($pdo, (int)$item['product_id'])) {
            $item['availability_error'] = 'Tato nabídka vyžaduje sportovce a řádně vypsaný termín. Odeberte ji z košíku a přejděte na detail nabídky.'
            ;
        }
    }
    unset($item);
    $eventItems = clubEventShopCartItems($pdo, (int)$cart['id']);
    foreach ($eventItems as $item) {
        $total += (int)$item['line_amount_minor'];
        $currency ??= (string)$item['currency'];
        if ($currency !== (string)$item['currency']) {
            throw new ShopCheckoutException('Cart currency mismatch.');
        }
    }
    $velodromeItems = publicVelodromeShopCartItems($pdo, (int)$cart['id']);
    foreach ($velodromeItems as $item) {
        $total += (int)$item['line_amount_minor'];
        $currency ??= (string)$item['currency'];
        if ($currency !== (string)$item['currency']) {
            throw new ShopCheckoutException('Jeden košík nesmí míchat různé měny.');
        }
    }
    $coupon = null;
    $couponError = null;
    $couponBreakdown = null;
    if ($cart['coupon_id'] !== null) {
        try {
            $couponBreakdown = shopCouponBreakdownFromItems($pdo, $items, $eventItems, $velodromeItems);
            $coupon = shopCouponQuoteById($pdo, (int)$cart['coupon_id'], $couponBreakdown);
        } catch (ShopCouponException $exception) {
            $couponError = $exception->getMessage();
        }
    }
    $discount = $coupon !== null ? (int)$coupon['discount_minor'] : 0;
    $paymentPolicy = shopPaymentPolicyForItemGroups($items, $eventItems, $velodromeItems);
    return ['cart' => $cart,
        'items' => $items,
        'event_items' => $eventItems,
        'velodrome_items' => $velodromeItems,
        'subtotal_minor' => $total,
        'discount_minor' => $discount,
        'total_minor' => $total - $discount,
        'currency' => $currency,
        'coupon' => $coupon,
        'coupon_error' => $couponError,
        'payment_method_policy' => $paymentPolicy,
        'fingerprint' => shopCartFingerprint(
            $items,
            $coupon,
            $velodromeItems,
            $eventItems
        )];
}

function shopCartSetQuantity(PDO $pdo, int $accountId, int $variantId, int $quantity, ?int $beneficiarySportovecId = null, ?int $cartItemId = null, array $additionalPeople = []): void
{
    if ($accountId < 1 || $variantId < 1 || $quantity < 0 || $quantity > 99) {
        throw new InvalidArgumentException('Neplatná položka nebo množství košíku.');
    }
    $pdo->beginTransaction();
    try {
        $cart = shopCartLockActive($pdo, $accountId);
        $people = [$beneficiarySportovecId];
        if ($additionalPeople !== []) {
            if (!$beneficiarySportovecId || $quantity !== 1 || $cartItemId !== null) {
                throw new ShopCheckoutException('Výběr více osob vyžaduje konkrétní kroužek.');
            }
            $people = array_unique(array_merge($people, array_map('intval', $additionalPeople)));
            sort($people);
            $offer = clubProgramOfferForVariant($pdo, $variantId, null, true);
            if (!$offer || min($people) < 1 || !clubProgramOfferSaleState($offer)['saleable']) {
                throw new ShopCheckoutException('Vyberte platný termín a účastníky.');
            }
            $already = $pdo->prepare('SELECT beneficiary_sportovec_id FROM shop_cart_items WHERE cart_id=? AND variant_id=?');
            $already->execute([(int)$cart['id'],$variantId]);
            if ($offer['capacity'] !== null && count(array_unique(array_merge($people, $already->fetchAll(PDO::FETCH_COLUMN)))) > (int)$offer['available_count']) {
                throw new ShopCheckoutException('Pro všechny vybrané děti už není místo. Výběr upravte, do košíku jsme nic nepřidali.');
            }
        }
        foreach ($people as $beneficiarySportovecId) {
            $line = $pdo->prepare('SELECT id,'.
                (shopBeneficiaryColumnExists(
                    $pdo,
                    'shop_cart_items'
                ) ? 'beneficiary_sportovec_id' : 'NULL AS beneficiary_sportovec_id').
                ' FROM shop_cart_items WHERE cart_id=? AND variant_id=?'.
                ($cartItemId !== null ? ' AND id=?' : ''));
            $line->execute($cartItemId !== null ? [(int)$cart['id'],$variantId,$cartItemId] : [(int)$cart['id'],$variantId]);
            $matches = $line->fetchAll(PDO::FETCH_ASSOC);
            if ($cartItemId !== null && $matches === []) {
                throw new ShopCheckoutException('Položka aktivního košíku nebyla nalezena.');
            }
            if ($quantity === 0) {
                if ($cartItemId === null && count($matches) > 1) {
                    throw new ShopCheckoutException('Vyberte konkrétní položku dítěte k odebrání.');
                }
                if ($matches !== []) {
                    $pdo->prepare('DELETE FROM shop_cart_items WHERE id=? AND cart_id=?')->execute([(int)$matches[0]['id']
    ,(int)$cart['id']]);
                }
            } else {
                $variant = shopCheckoutLockVariant($pdo, $variantId);
                if (!$variant || !shopCheckoutVariantIsSaleable($variant, $pdo, null, true)) {
                    throw new ShopCheckoutException('Varianta není aktuálně dostupná pro nákup.');
                }
                if (($variant['offer_type'] ?? null) !== 'program'
                    && shopProductRequiresAthlete($pdo, (int)($variant['product_id'] ?? 0))) {
                    throw new ShopCheckoutException('Tato nabídka vyžaduje sportovce a řádně vypsaný termín.');
                }
                if (($variant['offer_type'] ?? null) === 'program' && $quantity !== 1) {
                    throw new ShopCheckoutException('Období kroužku lze vložit pouze jednou pro jedno dítě.');
                }
                if ($cart['currency'] !== null && $cart['currency'] !== $variant['currency']) {
                    throw new ShopCheckoutException('Jeden košík nesmí míchat různé měny.');
                }
                $hasBeneficiaryColumn = shopBeneficiaryColumnExists($pdo, 'shop_cart_items');
                $existing = $matches[0] ?? false;
                $familyCart = shopCheckoutColumnExists($pdo, 'shop_cart_items', 'participant_key');
                if (($variant['offer_type'] ?? null) === 'program') {
                    if (!$hasBeneficiaryColumn) {
                        throw new ShopCheckoutException('Databáze košíku nepodporuje bezpečný výběr dítěte.');
                    }
                    if ($beneficiarySportovecId === null && count($matches) > 1) {
                        throw new ShopCheckoutException('Vyberte konkrétní položku dítěte.');
                    }
                    $beneficiary = $beneficiarySportovecId ?? ($existing['beneficiary_sportovec_id'] ?? null);
                    if ((int)$beneficiary < 1) {
                        throw new ShopCheckoutException('Před vložením kroužku vyberte dítě nebo účastníka.');
                    }
                    $offer = clubProgramOfferForVariant($pdo, $variantId, null, true);
                    if (!$offer) {
                        throw new ShopCheckoutException('Nabídka kroužku už není dostupná.');
                    }
                    shopBeneficiaryAssertAccessible($pdo, $accountId, (int)$beneficiary, true);
                    $existing = false;
                    foreach ($matches as $match) {
                        if ((int)$match['beneficiary_sportovec_id'] === (int)$beneficiary) {
                            $existing = $match;
                        }
                    }
                    if ($cartItemId !== null && !$existing) {
                        throw new ShopCheckoutException('Příjemce změňte přímo u položky v košíku.');
                    }
                    if (!$existing && $matches !== [] && !$familyCart) {
                        throw new ShopCheckoutException('Nákup pro více dětí vyžaduje aktualizaci databáze.');
                    }
                    $beneficiarySportovecId = (int)$beneficiary;
                }
                if ($existing) {
                    if (($variant['offer_type'] ?? null) === 'program') {
                        $pdo->prepare(
                            'UPDATE shop_cart_items SET quantity=?,beneficiary_sportovec_id=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'
                        )
                            ->execute([$quantity,$beneficiarySportovecId,(int)$existing['id']]);
                    } else {
                        $pdo->prepare('UPDATE shop_cart_items SET quantity=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')
                            ->execute([$quantity,(int)$existing['id']]);
                    }
                } else {
                    if (($variant['offer_type'] ?? null) === 'program') {
                        $pdo->prepare('INSERT INTO shop_cart_items(cart_id,variant_id,beneficiary_sportovec_id,quantity'
    .
                            ($familyCart ? ',participant_key' : '').
                            ') VALUES (?,?,?,?'.
                            ($familyCart ? ',?' : '').
                            ')')
                            ->execute(array_merge([(int)$cart['id'],$variantId,$beneficiarySportovecId,$quantity], $familyCart
     ? [$beneficiarySportovecId]
    : []));
                    } else {
                        $pdo->prepare('INSERT INTO shop_cart_items(cart_id,variant_id,quantity) VALUES (?,?,?)')
                            ->execute([(int)$cart['id'],$variantId,$quantity]);
                    }
                }
                $pdo->prepare('UPDATE shop_carts SET currency=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')
                    ->execute([(string)$variant['currency'],(int)$cart['id']]);
            }
        }
        $remaining = $pdo->prepare('SELECT COUNT(*) FROM shop_cart_items WHERE cart_id=?');
        $remaining->execute([(int)$cart['id']]);
        if ((int)$remaining->fetchColumn() === 0) {
            $pdo->prepare('UPDATE shop_carts SET currency=NULL,updated_at=CURRENT_TIMESTAMP WHERE id=?')
                ->execute([(int)$cart['id']]);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        if ($exception instanceof ClubProgramException) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        throw new ShopCheckoutException('Košík se nepodařilo změnit bez částečného zápisu.', 0, $exception);
    }
}

/** @param array{iban:string,bic:string,account_label:string,due_days:int} $bank @return array<string,mixed> */
function shopCheckoutPlace(
    PDO $pdo,
    int $accountId,
    string $idempotencyKey,
    array $bank,
    string $expectedCartFingerprint,
    array $programTermsAccepted = [],
    ?int $financeSportovecId = null,
    string $deliveryMethod = 'personal_pickup',
    string $accessPointCode = '',
    string $customerPhone = '',
    int $expectedShippingMinor = 0,
    ?callable $pplLookup = null,
    string $packetaPointId = '',
    int $expectedPacketaShippingMinor = 0,
    ?callable $packetaLookup = null,
    array $customConsentInput = []
): array {
    if ($accountId < 1 || preg_match('/^[a-f0-9]{32}$/D', $idempotencyKey) !== 1
        || preg_match('/^[a-f0-9]{64}$/D', $expectedCartFingerprint) !== 1
    ) {
        throw new InvalidArgumentException('Checkout vyžaduje účet a platný jednorázový klíč.');
    }
    $keyHash = hash('sha256', $accountId.':'.$idempotencyKey);
    $checkoutLockName = null;
    $orderId = 0;
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $checkoutLockName = 'shop_checkout:'.substr($keyHash, 0, 48);
        $lock = $pdo->prepare('SELECT GET_LOCK(?,5)');
        $lock->execute([$checkoutLockName]);
        if ((int)$lock->fetchColumn() !== 1) {
            throw new ShopCheckoutException(
                'Objednávku právě zpracovává jiný požadavek. Zkuste ji prosím za okamžik znovu.'
            );
        }
    }
    try {
        $pdo->beginTransaction();
        try {
            $existing = $pdo->prepare('SELECT * FROM shop_orders WHERE idempotency_key_hash=? AND account_id=?');
            $existing->execute([$keyHash,$accountId]);
            $order = $existing->fetch(PDO::FETCH_ASSOC);
            if ($order) {
                $pdo->commit();
                return $order + ['replayed' => true];
            }
            $bank = shopBankValidateSettings($bank);
            $cart = shopCartLockActive($pdo, $accountId);
            $account = $pdo->prepare(
                'SELECT jmeno,prijmeni,email,aktivni,email_overeno FROM verejni_uzivatele WHERE id=?'
            );
            $account->execute([$accountId]);
            $account = $account->fetch(PDO::FETCH_ASSOC);
            if (!$account || (int)$account['aktivni'] !== 1 || (int)$account['email_overeno'] !== 1
                || !filter_var((string)$account['email'], FILTER_VALIDATE_EMAIL)) {
                throw new ShopCheckoutException('Objednávku může vytvořit pouze aktivní účet s ověřeným e-mailem.');
            }
            $beneficiarySelect = shopBeneficiaryColumnExists($pdo, 'shop_cart_items')
                ? 'ci.beneficiary_sportovec_id'
                : 'NULL AS beneficiary_sportovec_id';
            $paymentPolicySelect = shopPaymentPolicyProductSelect($pdo, 'p');
            $deliveryMode = shopCheckoutColumnExists($pdo, 'shop_products', 'delivery_mode') ? 'p.delivery_mode' : "'pickup_only'"
            ;
            $sql = 'SELECT ci.id AS cart_item_id,ci.quantity,'.
                $beneficiarySelect.
                ',p.id AS product_id,p.offer_type,'.
                shopPacketaProductSelect($pdo).
                ' AS packeta_shipping_enabled,'.
                $deliveryMode.
                ' AS delivery_mode,'.
                $paymentPolicySelect.
                ' AS payment_method_policy,p.catalog_status AS product_status,'
                . 'pub.status AS publication_status,pub.public_name,v.id AS variant_id,v.* FROM shop_cart_items ci '
                . 'JOIN shop_variants v ON v.id=ci.variant_id JOIN shop_products p ON p.id=v.product_id '
                . 'JOIN shop_product_publications pub ON pub.product_id=p.id WHERE ci.cart_id=? ORDER BY v.id,ci.id';
            if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
                $sql .= ' FOR UPDATE';
            }
            $itemsStatement = $pdo->prepare($sql);
            $itemsStatement->execute([(int)$cart['id']]);
            $items = $itemsStatement->fetchAll(PDO::FETCH_ASSOC);
            foreach ($items as &$item) {
                shopMemberPriceApplyToItem($pdo, $accountId, $item);
            }
            unset($item);
            // Lock order: cart -> catalog variants -> club events -> lessons/reservations -> program offers -> beneficiary relations/people.
            $eventItems = clubEventShopLockCheckoutItems($pdo, (int)$cart['id'], $accountId);
            $velodromeItems = publicVelodromeShopLockCheckoutItems($pdo, (int)$cart['id'], $accountId);
            if ($items === [] && $eventItems === [] && $velodromeItems === []) {
                throw new ShopCheckoutException('Prázdný košík nelze objednat.');
            }
            $beneficiaries = [];
            foreach (array_merge($items, $eventItems, $velodromeItems) as $line) {
                if (!empty($line['beneficiary_sportovec_id'])) {
                    $beneficiaries[(int)$line['beneficiary_sportovec_id']] = true;
                }
            }
            $familyOrder = count($beneficiaries) > 1;
            $unassignedItems = array_filter(array_merge($items, $eventItems, $velodromeItems), static fn (array $line): bool
    => empty($line['beneficiary_sportovec_id']));
            if ($familyOrder && !clubFinanceTableExists($pdo, 'shop_order_finance_shares')) {
                throw new ShopCheckoutException('Společná objednávka vyžaduje aktualizaci finanční evidence.');
            }
            if (!$familyOrder || $unassignedItems !== []) {
                $financeSportovecId = clubFinanceOrderAthlete($pdo, $accountId, $financeSportovecId ?? (count(
                    $beneficiaries
                ) === 1 ? (int)array_key_first($beneficiaries)
    : null));
            } else {
                $financeSportovecId = null;
            }
            if (!$familyOrder && clubFinanceColumnExists($pdo, 'shop_orders', 'finance_sportovec_id') && $beneficiaries !==
     []
    && $financeSportovecId
    !== array_key_first($beneficiaries)) {
                throw new ShopCheckoutException('Vybraný finanční profil musí odpovídat sportovci v objednávce.');
            }
            $customConsentSnapshots = [];
            foreach ($items as $consentItem) {
                if (($consentItem['offer_type'] ?? null) === 'program') {
                    $customConsentSnapshots = clubConsentValidate($pdo, $customConsentInput);
                    break;
                }
            }
            $total = 0;
            $currency = null;
            foreach ($items as &$item) {
                if (($item['offer_type'] ?? null) !== 'program' && shopProductRequiresAthlete($pdo, (int)$item['product_id'
    ])) {
                    throw new ShopCheckoutException('Tato nabídka vyžaduje sportovce a řádně vypsaný termín.');
                }
                if (!shopCheckoutVariantIsSaleable($item, $pdo, null, true)) {
                    if (($item['offer_type'] ?? null) === 'program') {
                        $saleState = clubProgramVariantSaleState($pdo, (int)$item['variant_id'], null, true);
                        if (!$saleState['saleable']) {
                            throw new ShopCheckoutException('Kroužek nelze objednat: '.$saleState['reason']);
                        }
                    }
                    throw new ShopCheckoutException('Některá položka už není dostupná. Obnovte košík.');
                }
                if (($item['offer_type'] ?? null) === 'program') {
                    if ($item['beneficiary_sportovec_id'] === null) {
                        throw new ShopCheckoutException('U kroužku vyberte dítě nebo účastníka.');
                    }
                    try {
                        clubFinanceAssertCanRegister($pdo, (int)$item['beneficiary_sportovec_id']);
                    } catch (ClubFinanceException $exception) {
                        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
                    }
                    $offer = clubProgramOfferForVariant($pdo, (int)$item['variant_id'], null, true);
                    if (!$offer) {
                        throw new ShopCheckoutException('Nabídka kroužku už není dostupná.');
                    }
                    $item['club_program_offer_id'] = (int)$offer['id'];
                    shopBeneficiaryAssertAccessible($pdo, $accountId, (int)$item['beneficiary_sportovec_id'], true);
                    $item['program_age_warning'] = clubProgramBeneficiaryBirthYearWarning($pdo, $offer, (int)$item['beneficiary_sportovec_id'
    ], true);
                    $item['program_terms'] = clubProgramTermsEffective($pdo, (int)$offer['program_id'], (int)$offer['id'], true);
                    if (clubProgramTermsRegistryAvailable($pdo)) {
                        if (!clubProgramTermsComplete($item['program_terms'])) {
                            throw new ShopCheckoutException('Kroužek nemá zveřejněné platné storno podmínky a souhlas.');
                        }
                        if (empty($programTermsAccepted['item:'.(int)$item['cart_item_id']]) && ($familyOrder || empty($programTermsAccepted
    [(int)$item['variant_id']]))) {
                            throw new ShopCheckoutException(
                                'Před objednáním potvrďte storno podmínky a souhlas u každého dítěte.'
                            );
                        }
                        $item['program_terms_snapshot_json'] = clubProgramTermsSnapshotJson($item['program_terms']);
                    }
                } elseif ($item['beneficiary_sportovec_id'] !== null) {
                    shopBeneficiaryAssertAccessible($pdo, $accountId, (int)$item['beneficiary_sportovec_id'], true);
                }
                $quantity = (int)$item['quantity'];
                $unit = (int)$item['amount_minor'];
                if ($quantity < 1 || $quantity > 99 || $unit < 0) {
                    throw new ShopCheckoutException('Košík obsahuje neplatné množství nebo cenu.');
                }
                $currency ??= (string)$item['currency'];
                if ($currency !== $item['currency']) {
                    throw new ShopCheckoutException('Objednávka nesmí míchat měny.');
                }
                $line = $unit * $quantity;
                if ($line < 0 || $total > PHP_INT_MAX - $line) {
                    throw new ShopCheckoutException('Celková částka je mimo podporovaný rozsah.');
                }
                $total += $line;
            }
            unset($item);
            foreach ($velodromeItems as $item) {
                $unit = (int)$item['amount_minor'];
                if ($unit < 1) {
                    throw new ShopCheckoutException('Placený termín obsahuje neplatnou cenu.');
                }
                $currency ??= (string)$item['currency'];
                if ($currency !== $item['currency']) {
                    throw new ShopCheckoutException('Objednávka nesmí míchat měny.');
                }
                if ($total > PHP_INT_MAX - $unit) {
                    throw new ShopCheckoutException('Celková částka je mimo podporovaný rozsah.');
                }
                $total += $unit;
            }
            foreach ($eventItems as $item) {
                $unit = (int)$item['amount_minor'];
                if ($unit < 1) {
                    throw new ShopCheckoutException('Placená událost obsahuje neplatnou cenu.');
                }
                $currency ??= (string)$item['currency'];
                if ($currency !== $item['currency']) {
                    throw new ShopCheckoutException('Objednávka nesmí míchat měny.');
                }
                if ($total > PHP_INT_MAX - $unit) {
                    throw new ShopCheckoutException('Celková částka je mimo podporovaný rozsah.');
                }
                $total += $unit;
            }
            $paymentPolicy = shopPaymentPolicyForItemGroups($items, $eventItems, $velodromeItems);
            $subtotal = $total;
            $coupon = null;
            $discount = 0;
            if ($cart['coupon_id'] !== null) {
                try {
                    $couponBreakdown = shopCouponBreakdownFromItems($pdo, $items, $eventItems, $velodromeItems);
                    $coupon = shopCouponQuoteById($pdo, (int)$cart['coupon_id'], $couponBreakdown, true);
                    $discount = (int)$coupon['discount_minor'];
                } catch (ShopCouponException $exception) {
                    throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
                }
            }
            $total = $subtotal - $discount;
            if (!hash_equals(
                $expectedCartFingerprint,
                shopCartFingerprint($items, $coupon, $velodromeItems, $eventItems)
            )) {
                throw new ShopCheckoutException(
                    'Cena, obsah nebo kupón košíku se změnily. Zkontrolujte nový souhrn a odešlete jej znovu.'
                );
            }
            if (in_array($deliveryMethod, ['ppl_box','packeta_zbox'], true) && ($eventItems !== [] || $velodromeItems !==
     [])) {
                throw new ShopCheckoutException(
                    'Doručení do boxu lze zvolit jen pro košík se zbožím. Akce a lekce objednejte zvlášť.'
                );
            }
            try {
                $delivery = $deliveryMethod === 'packeta_zbox'
                    ? shopPacketaCheckoutChoice($pdo, $items, $deliveryMethod, $packetaPointId, $expectedPacketaShippingMinor, $packetaLookup)
                    : shopPplCheckoutChoice($pdo, $items, $deliveryMethod, $accessPointCode, $customerPhone, $expectedShippingMinor, $pplLookup);
            } catch (ShopPplException|ShopPacketaException $exception) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
            if ($deliveryMethod === 'packeta_zbox' && preg_match('/^\+?[0-9][0-9 ()-]{7,22}$/D', trim($customerPhone)) !==
     1) {
                throw new ShopCheckoutException('Pro doručení do Z-BOXu zadejte platné telefonní číslo.');
            }
            if ($total > PHP_INT_MAX - $delivery['price_minor']) {
                throw new ShopCheckoutException('Celková částka je mimo podporovaný rozsah.');
            }
            $total += $delivery['price_minor'];
            if ($currency !== 'CZK' || $total < 1) {
                throw new ShopCheckoutException('První bankovní checkout podporuje pouze kladnou částku v CZK.');
            }
            $publicCode = 'KP'.shopCheckoutPublicCodeDate().strtoupper(bin2hex(random_bytes(5)));
            $dueAt = shopCheckoutPaymentDueAt((int)$bank['due_days']);
            $orderValues = [$publicCode,
                $accountId,
                (int)$cart['id'],
                $keyHash,
                trim((string)$account['jmeno'].
                ' '.
                (string)$account['prijmeni']),
                (string)$account['email'],
                $subtotal,
                $discount,
                $total,
                $currency];
            if (shopOrderExpirationAvailable($pdo)) {
                $insert = $pdo->prepare('INSERT INTO shop_orders(public_code,account_id,source_cart_id,idempotency_key_hash,status,payment_status,'
                    . ('fulfillment_method,customer_name_snapshot,customer_email_snapshot,subtotal_minor,' .
    'discount_minor,total_minor,currency,')
                    . 'placed_at,payment_expires_at) '
                    . "VALUES (?,?,?,?,'placed','pending','personal_pickup',?,?,?,?,?,?,CURRENT_TIMESTAMP,?)");
                $orderValues[] = $dueAt;
            } else {
                $insert = $pdo->prepare('INSERT INTO shop_orders(public_code,account_id,source_cart_id,idempotency_key_hash,status,payment_status,'
                    . ('fulfillment_method,customer_name_snapshot,customer_email_snapshot,subtotal_minor,' .
    'discount_minor,total_minor,currency,')
                    . 'placed_at) '
                    . "VALUES (?,?,?,?,'placed','pending','personal_pickup',?,?,?,?,?,?,CURRENT_TIMESTAMP)");
            }
            $insert->execute($orderValues);
            $orderId = (int)$pdo->lastInsertId();
            if ($delivery['method'] === 'ppl_box') {
                $pdo->prepare('UPDATE shop_orders SET '
                    . ('fulfillment_method=?,shipping_amount_minor=?,ppl_access_point_code=?,ppl_access_point_name=?,ppl_acc'
 . 'ess_point_address=?,customer_phone_snapshot=? WHERE id=?'))->execute([
                    'ppl_box',$delivery['price_minor'],$delivery['point']['code'],$delivery['point']['name'],$delivery['point'
    ]['address']
    ,$delivery['phone'],$orderId,
                ]);
            } elseif ($delivery['method'] === 'packeta_zbox') {
                $pdo->prepare('UPDATE shop_orders SET '
                    . ('fulfillment_method=?,shipping_amount_minor=?,packeta_point_id=?,packeta_point_name=?,packeta_point_a'
 . 'ddress=?,customer_phone_snapshot=? WHERE id=?'))->execute([
                    'packeta_zbox',$delivery['price_minor'],$delivery['point']['id'],$delivery['point']['name']
    ,$delivery['point']['address'],trim($customerPhone),$orderId,
                ]);
            }
            if (!$familyOrder && $financeSportovecId !== null) {
                $pdo->prepare('UPDATE shop_orders SET finance_sportovec_id=? WHERE id=?')->execute([$financeSportovecId
    ,$orderId]);
            }
            if ($familyOrder) {
                clubFinanceStoreOrderShares(
                    $pdo,
                    $orderId,
                    $items,
                    $eventItems,
                    $velodromeItems,
                    $coupon,
                    $financeSportovecId,
                    (int)$delivery['price_minor'],
                    $total
                );
            }
            foreach ($items as $item) {
                $quantity = (int)$item['quantity'];
                $line = (int)$item['amount_minor'] * $quantity;
                $physicalStock = ($item['offer_type'] ?? null) === 'goods' && shopInventoryManaged(
                    $pdo,
                    (int)$item['id']
                );
                $managedStock = ($item['offer_type'] ?? null) !== 'program' && $item['stock_quantity_decimal'] !== null;
                if ($managedStock && !$physicalStock) {
                    $reserve = $pdo->prepare(('UPDATE shop_variants SET stock_quantity_decimal=stock_quantity_decimal-?,' .
    'updated_at=CURRENT_TIMESTAMP WHERE id=? AND ')
                        . 'stock_quantity_decimal>=?');
                    $reserve->execute([$quantity,(int)$item['id'],$quantity]);
                    if ($reserve->rowCount() !== 1) {
                        throw new ShopCheckoutException(
                            'Mezitím se vyprodala položka '.$item['sku'].'. Objednávka nebyla vytvořena.'
                        );
                    }
                }
                if (shopBeneficiaryColumnExists($pdo, 'shop_order_items')) {
                    if (($item['offer_type'] ?? null) === 'program' && clubProgramTermsRegistryAvailable($pdo)) {
                        if (!clubProgramTermsAcceptanceAvailable($pdo)) {
                            throw new ShopCheckoutException(
                                'Databáze objednávek nepodporuje doložitelný souhlas kroužku.'
                            );
                        }
                        $acceptedAt = (new DateTimeImmutable('now', new DateTimeZone('Europe/Prague')))->format(
                            'Y-m-d H:i:s'
                        );
                        $orderItem = $pdo->prepare('INSERT INTO shop_order_items(order_id,product_id,variant_id,beneficiary_sportovec_id,'
                            . ('product_name_snapshot,sku_snapshot,attributes_json_snapshot,quantity,unit_amount_minor,' .
    'line_amount_minor,currency,')
                            . 'includes_vat_snapshot,vat_rate_basis_points_snapshot,program_terms_snapshot_json,program_terms_accepted_at,'
                            . 'program_terms_accepted_by_account_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
                        $orderItem->execute([$orderId,
                            (int)$item['product_id'],
                            (int)$item['id'],
                            (int)$item['beneficiary_sportovec_id'],
                            (string)$item['public_name'],
                            (string)$item['sku'],
                            (string)$item['attributes_json'],
                            $quantity,
                            (int)$item['amount_minor'],
                            $line,
                            (string)$item['currency'],
                            $item['includes_vat'],
                            $item['vat_rate_basis_points'],
                            (string)$item['program_terms_snapshot_json'],
                            $acceptedAt,
                            $accountId]);
                    } else {
                        $orderItem = $pdo->prepare('INSERT INTO shop_order_items(order_id,product_id,variant_id,beneficiary_sportovec_id,'
                            . ('product_name_snapshot,sku_snapshot,attributes_json_snapshot,quantity,unit_amount_minor,' .
    'line_amount_minor,currency,')
                            . 'includes_vat_snapshot,vat_rate_basis_points_snapshot) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
                        ;
                        $orderItem->execute([$orderId,
                            (int)$item['product_id'],
                            (int)$item['id'],
                            $item['beneficiary_sportovec_id'] !== null ? (int)$item['beneficiary_sportovec_id'] : null
    ,
                            (string)$item['public_name'],
                            (string)$item['sku'],
                            (string)$item['attributes_json'],
                            $quantity,
                            (int)$item['amount_minor'],
                            $line,
                            (string)$item['currency'],
                            $item['includes_vat'],
                            $item['vat_rate_basis_points']]);
                    }
                } else {
                    $orderItem = $pdo->prepare('INSERT INTO shop_order_items(order_id,product_id,variant_id,product_name_snapshot,sku_snapshot,'
                        . 'attributes_json_snapshot,quantity,unit_amount_minor,line_amount_minor,currency,includes_vat_snapshot,'
                        . 'vat_rate_basis_points_snapshot) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
                    $orderItem->execute([$orderId,
                        (int)$item['product_id'],
                        (int)$item['id'],
                        (string)$item['public_name'],
                        (string)$item['sku'],
                        (string)$item['attributes_json'],
                        $quantity,
                        (int)$item['amount_minor'],
                        $line,
                        (string)$item['currency'],
                        $item['includes_vat'],
                        $item['vat_rate_basis_points']]);
                }
                $orderItemId = (int)$pdo->lastInsertId();
                if (($item['offer_type'] ?? null) === 'program' && shopCheckoutColumnExists(
                    $pdo,
                    'shop_order_items',
                    'participant_key'
                )) {
                    $pdo->prepare('UPDATE shop_order_items SET participant_key=? WHERE id=?')->execute([(int)$item['beneficiary_sportovec_id'
    ]
    ,$orderItemId]);
                }
                if (($item['offer_type'] ?? null) === 'program') {
                    clubConsentStore($pdo, $orderItemId, $accountId, $customConsentSnapshots);
                }
                if (($item['offer_type'] ?? null) === 'program' && shopCheckoutColumnExists(
                    $pdo,
                    'shop_order_items',
                    'club_program_offer_id'
                )) {
                    if ((int)($item['club_program_offer_id'] ?? 0) < 1) {
                        throw new ShopCheckoutException('Položka kroužku nemá určené období.');
                    }
                    $pdo->prepare('UPDATE shop_order_items SET club_program_offer_id=? WHERE id=?')->execute([(int)$item[
    'club_program_offer_id']
    ,$orderItemId]);
                }
                if (($item['offer_type'] ?? null) === 'program') {
                    if ($quantity !== 1) {
                        throw new ShopCheckoutException('Každé dítě musí mít vlastní položku kurzu s množstvím 1.');
                    }
                    $offer = clubProgramOfferForVariant($pdo, (int)$item['variant_id'], null, true);
                    if (!$offer) {
                        throw new ShopCheckoutException('Nabídka kroužku už není dostupná.');
                    }
                    $capacity = clubProgramOfferCapacityState($pdo, $offer, null, true);
                    if ($offer['capacity'] !== null && $capacity['occupied_count'] > (int)$offer['capacity']) {
                        throw new ShopCheckoutException(
                            'Kapacita kroužku nestačí pro všechny vybrané děti. Objednávka nebyla vytvořena.'
                        );
                    }
                }
                if ($physicalStock) {
                    shopInventoryReserveInTransaction($pdo, (int)$item['id'], $orderId, $orderItemId, $quantity, 'checkout:'
    .$orderItemId);
                } elseif ($managedStock) {
                    $stock = $pdo->prepare('SELECT stock_quantity_decimal FROM shop_variants WHERE id=?');
                    $stock->execute([(int)$item['id']]);
                    $stockAfter = (string)$stock->fetchColumn();
                    $pdo->prepare('INSERT INTO '
                        . ('shop_inventory_movements(variant_id,order_id,order_item_id,movement_type,' .
    'quantity_delta_decimal,stock_after_decimal) ')
                        . 'VALUES (?,?,?,\'reserve\',?,?)')
                        ->execute([(int)$item['id'],$orderId,$orderItemId,(string)(-$quantity),$stockAfter]);
                }
            }
            $eventOrderItems = clubEventShopCreateOrderItemsInTransaction($pdo, $orderId, $accountId, $eventItems);
            $velodromeOrderItems = publicVelodromeShopCreateOrderItemsInTransaction(
                $pdo,
                $orderId,
                $accountId,
                $velodromeItems
            );
            if ($coupon !== null) {
                $usage = $pdo->prepare(('UPDATE shop_coupons SET usage_count=usage_count+1,updated_at=CURRENT_TIMESTAMP WHERE id=? AND ' .
    '(usage_limit_total IS ')
                    . 'NULL OR usage_count<usage_limit_total)');
                $usage->execute([(int)$coupon['id']]);
                if ($usage->rowCount() !== 1) {
                    throw new ShopCheckoutException('Limit použití kupónu byl mezitím vyčerpán.');
                }
                $pdo->prepare(
                    'INSERT INTO shop_coupon_redemptions(coupon_id,order_id,account_id,code_snapshot,discount_type_snapshot,'
                    . ('value_snapshot,discount_minor,eligible_subtotal_minor,applicability_mask_snapshot) VALUES (?,?,' .
    '?,?,?,?,?,?,?)')
                )
                    ->execute([(int)$coupon['id'],
                        $orderId,
                        $accountId,
                        (string)$coupon['code'],
                        (string)$coupon['discount_type'],
                        (int)$coupon['value_minor_or_basis_points'],
                        $discount,
                        (int)$coupon['eligible_subtotal_minor'],
                        (int)$coupon['applicability_mask']]);
            }
            $variableSymbol = shopOrderAssignVariableSymbol($pdo, $orderId);
            $spd = shopPaymentSpdPayload($bank['iban'], $total, $currency, $variableSymbol, 'OBJEDNAVKA '.$publicCode);
            if (shopPaymentPolicyColumnExists($pdo, 'payments', 'accepted_payment_methods')) {
                $pdo->prepare('INSERT INTO payments(payable_type,payable_id,method,accepted_payment_methods,status,amount_minor,currency,'
                    . 'variable_symbol,iban_snapshot,bic_snapshot,account_label_snapshot,spd_payload,due_at) '
                    . "VALUES ('shop_order',?,'bank_transfer',?,'pending',?,?,?,?,?,?,?,?)")
                    ->execute([$orderId,$paymentPolicy,$total,$currency,$variableSymbol,$bank['iban'],$bank['bic'] !== ''
     ? $bank['bic'] : null
    ,$bank['account_label'],$spd,$dueAt]);
            } else {
                $pdo->prepare('INSERT INTO '
                    . ('payments(payable_type,payable_id,method,status,amount_minor,currency,variable_symbol,iban_snapshot,b'
 . 'ic_snapshot,account_label_snapshot,spd_payload,due_at) ')
                    . "VALUES ('shop_order',?,'bank_transfer','pending',?,?,?,?,?,?,?,?)")
                    ->execute([$orderId,$total,$currency,$variableSymbol,$bank['iban'],$bank['bic'] !== '' ? $bank['bic']
     : null
    ,$bank['account_label'],$spd,$dueAt]);
            }
            $programAgeWarnings = [];
            foreach ($items as $item) {
                if (trim((string)($item['program_age_warning'] ?? '')) !== '') {
                    $programAgeWarnings[] = (string)$item['program_age_warning'];
                }
            }
            $placeNote = 'Objednávka vytvořena serverovým checkoutem.'.
                ($eventOrderItems > 0 ? ' Obsahuje '.
                $eventOrderItems.
                ' placenou klubovou událost.' : '').
                ($velodromeOrderItems > 0 ? ' Obsahuje '.
                $velodromeOrderItems.
                ' rezervaci velodromu.' : '').
                ($coupon !== null ? ' Kupón '.
                $coupon['code'].
                ' poskytl slevu '.
                $discount.
                ' minor units.' : '').
                ($programAgeWarnings !== [] ? ' Věk mimo doporučení: '.
                implode(
                    ' ',
                    array_unique($programAgeWarnings)
                ) : '');
            $pdo->prepare('INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) VALUES '
                . '(?,\'account\',?,\'place\',NULL,\'placed\',?)')->execute([$orderId,
                $accountId,
                $placeNote]);
            $pdo->prepare(
                ("UPDATE shop_carts SET status='converted',active_account_id=NULL,converted_at=CURRENT_TIMESTAMP," .
    "updated_at=CURRENT_TIMESTAMP WHERE id=?")
            )
                ->execute([(int)$cart['id']]);
            require_once __DIR__.'/shop_document_automation.php';
            shopDocumentRegister($pdo, $orderId, $customConsentInput);
            $pdo->commit();
            return shopOrderByCode($pdo, $accountId, $publicCode) + ['replayed' => false];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
                throw $exception;
            }
            if ($exception instanceof ShopNumberSeriesException) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
            if ($exception instanceof ClubProgramException) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
            if ($exception instanceof PublicVelodromeShopException ||
                 $exception instanceof ClubEventShopException ||
                 $exception instanceof ClubEventRegistrationException ||
                 $exception instanceof ClubFinanceException) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
            $reference = shopCheckoutDiagnosticReference($keyHash, $orderId);
            if (shopCheckoutIsSerializationFailure($exception)) {
                error_log('shop_checkout serialization failure: '.$reference.' '.shopCheckoutDiagnosticTrace($exception))
                ;
                throw new ShopCheckoutException(shopCheckoutSerializationFailureMessage($pdo, $accountId), 0, $exception)
                ;
            }
            error_log('shop_checkout failed: '.$reference.' '.shopCheckoutDiagnosticTrace($exception));
            throw new ShopCheckoutException('Objednávka se nepodařila vytvořit bez částečného zápisu.', 0, $exception);
        }
    } finally {
        if ($checkoutLockName !== null) {
            try {
                $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
                $release->execute([$checkoutLockName]);
            } catch (Throwable $releaseError) {
                error_log('shop_checkout lock release: '.$releaseError->getMessage());
            }
        }
    }
}

/**
 * True only for a serialization failure, never for any other database error.
 * A lock wait timeout, a schema error or a constraint violation must keep the
 * generic fail-closed message so that a real defect is not hidden behind
 * "someone else has just ordered it".
 */
function shopCheckoutIsSerializationFailure(Throwable $exception): bool
{
    return $exception instanceof PDOException
        && ((string)$exception->getCode() === '40001' || (int)($exception->errorInfo[1] ?? 0) === 1213);
}

/**
 * After a deadlock, re-lock program variants in the normal checkout order and
 * classify the now-committed winner. This turns the loser of the last-place
 * race into the same concrete capacity message as an ordinary later checkout.
 */
function shopCheckoutSerializationFailureMessage(PDO $pdo, int $accountId): string
{
    $fallback = 'Některá položka už není dostupná nebo ji právě objednal jiný zákazník. Obnovte košík.';
    if ($accountId < 1 || $pdo->inTransaction()) {
        return $fallback;
    }
    try {
        $pdo->beginTransaction();
        $sql = "SELECT DISTINCT v.id FROM shop_carts c JOIN shop_cart_items ci ON ci.cart_id=c.id JOIN shop_variants v ON "
            . ("v.id=ci.variant_id JOIN shop_products p ON p.id=v.product_id WHERE c.active_account_id=? AND " .
    "c.status='active' AND ")
            . "p.offer_type='program' ORDER BY v.id";
        $mysql = (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        if ($mysql) {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$accountId]);
        $variantIds = array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
        $message = null;
        foreach ($variantIds as $variantId) {
            $state = clubProgramVariantSaleState($pdo, $variantId, null, $mysql);
            if (!$state['saleable']) {
                $message = 'Kroužek nelze objednat: '.$state['reason'];
                break;
            }
        }
        $pdo->rollBack();
        return $message ?? $fallback;
    } catch (Throwable $classificationError) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('shop_checkout serialization classification failed: '.get_class($classificationError).' code='
    .(string)$classificationError->getCode());
        return $fallback;
    }
}

/**
 * Non-personal identification of a failed checkout. The key hash prefix also
 * appears in shop_orders.idempotency_key_hash, so a log line can be joined to
 * the order without carrying the live checkout token.
 */
function shopCheckoutDiagnosticReference(string $keyHash, int $orderId): string
{
    return 'ref='.substr($keyHash, 0, 16).' order='.($orderId > 0 ? (string)$orderId : '-');
}

/**
 * Diagnostic chain of an exception: class, SQLSTATE, driver code and origin.
 * Exception messages are deliberately omitted, because a driver message can
 * quote row values such as an e-mail address; file and line already identify
 * the failing statement.
 */
function shopCheckoutDiagnosticTrace(Throwable $exception): string
{
    $parts = [];
    $current = $exception;
    for ($depth = 0;$current !== null && $depth < 5;$depth++) {
        $frame = get_class($current);
        if ($current instanceof PDOException) {
            $sqlstate = (string)$current->getCode();
            $frame .= ' sqlstate='.($sqlstate !== '' ? $sqlstate : '-')
                .' driver='.(isset($current->errorInfo[1]) ? (string)(int)$current->errorInfo[1] : '-');
        }
        $parts[] = $frame.' at '.basename($current->getFile()).':'.$current->getLine();
        $current = $current->getPrevious();
    }
    return implode(' <- ', $parts);
}

/** @return array<string,mixed> */
function shopOrderByCode(PDO $pdo, int $accountId, string $publicCode): array
{
    $paymentPolicy = shopPaymentPolicyPaymentSelect($pdo, 'p');
    $statement = $pdo->prepare('SELECT o.*,p.id AS payment_id,p.method,'.
        $paymentPolicy.
        ' AS accepted_payment_methods,p.status AS '
        . ('payment_record_status,p.variable_symbol,p.iban_snapshot,p.bic_snapshot,' .
    'p.account_label_snapshot,p.spd_payload,p.due_at,p.paid_at,')
            . 'p.refund_sent_at,p.refund_reference,r.code_snapshot AS coupon_code_snapshot,'
            . 'r.discount_minor AS coupon_discount_minor FROM shop_orders o '
            . 'JOIN payments p ON p.payable_type=\'shop_order\' AND p.payable_id=o.id LEFT JOIN shop_coupon_redemptions r '
            . 'ON r.order_id=o.id WHERE o.account_id=? AND o.public_code=?');
    $statement->execute([$accountId,$publicCode]);
    $order = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        throw new ShopCheckoutException('Objednávka nebyla nalezena.');
    }
    if (isset($order['customer_status_id'])) {
        $order = shopOrderCustomerStatusAttach($pdo, $order);
    }
    $items = $pdo->prepare('SELECT * FROM shop_order_items WHERE order_id=? ORDER BY id');
    $items->execute([(int)$order['id']]);
    $order['items'] = $items->fetchAll(PDO::FETCH_ASSOC);
    $personIds = array_values(array_unique(array_filter(array_map('intval', array_column(
        $order['items'],
        'beneficiary_sportovec_id'
    )))));
    if ($personIds !== []) {
        $people = $pdo->prepare('SELECT id,jmeno,prijmeni FROM sportovci WHERE id IN ('.implode(',', array_fill(0, count(
            $personIds
        ), '?')).')');
        $people->execute($personIds);
        $names = [];
        foreach ($people->fetchAll(PDO::FETCH_ASSOC) as $person) {
            $names[(int)$person['id']] = trim((string)$person['jmeno'].' '.(string)$person['prijmeni']);
        }
        foreach ($order['items'] as &$orderItem) {
            $orderItem['participant_name'] = $names[(int)($orderItem['beneficiary_sportovec_id'] ?? 0)] ?? null;
        }
        unset($orderItem);
    }
    $order['event_items'] = clubEventShopOrderRows($pdo, (int)$order['id']);
    if ($order['event_items'] !== []) {
        $personIds = array_values(array_unique(array_map('intval', array_column(
            $order['event_items'],
            'beneficiary_sportovec_id'
        ))));
        $placeholders = implode(',', array_fill(0, count($personIds), '?'));
        $people = $pdo->prepare("SELECT id,jmeno,prijmeni FROM sportovci WHERE id IN ($placeholders)");
        $people->execute($personIds);
        $names = [];
        foreach ($people->fetchAll(PDO::FETCH_ASSOC) as $person) {
            $names[(int)$person['id']] = trim((string)$person['prijmeni'].' '.(string)$person['jmeno']);
        }
        foreach ($order['event_items'] as &$eventItem) {
            $eventItem['participant_name'] = $names[(int)$eventItem['beneficiary_sportovec_id']] ?? 'Účastník akce';
        }
        unset($eventItem);
    }
    $order['velodrome_items'] = publicVelodromeShopOrderRows($pdo, (int)$order['id']);
    return $order;
}

/** @return list<array<string,mixed>> */
function shopOrderListForAccount(PDO $pdo, int $accountId, int $limit = 100): array
{
    if ($accountId < 1) {
        throw new InvalidArgumentException('Přehled objednávek vyžaduje přihlášený účet.');
    }
    $limit = max(1, min(200, $limit));
    $eventItemCount = clubEventShopAvailable($pdo) ? '(SELECT COUNT(*) FROM club_event_order_items ei WHERE ei.order_id=o.id)'
     : '0';
    $velodromeItemCount = publicVelodromeShopAvailable($pdo) ? '(SELECT COUNT(*) FROM public_velodrome_order_items vi WHERE vi.order_id=o.id)'
     : '0';
    $customerStatus = shopCheckoutColumnExists($pdo, 'shop_orders', 'customer_status_id')
        ? 'o.customer_status_id,cs.label AS customer_status_label,' : 'NULL AS customer_status_id,NULL AS customer_status_label,'
    ;
    $customerJoin = shopCheckoutColumnExists($pdo, 'shop_orders', 'customer_status_id')
        ? ' LEFT JOIN shop_order_status_definitions cs ON cs.id=o.customer_status_id ' : ' ';
    $statement = $pdo->prepare('SELECT '
        . ('o.id,o.public_code,o.status,o.payment_status,o.total_minor,o.currency,o.placed_at,o.created_at,' .
    'o.cancelled_at,o.ready_at,o.completed_at,')
        .$customerStatus
        .'p.status AS '
            . ('payment_record_status,p.variable_symbol,p.due_at,p.paid_at,p.refund_sent_at,p.refund_reference,' .
    'r.code_snapshot AS ')
            . 'coupon_code_snapshot,'
        .'((SELECT COUNT(*) FROM shop_order_items oi WHERE oi.order_id=o.id)+'.$eventItemCount.'+'.$velodromeItemCount
    .') AS item_count '
        .'FROM shop_orders o JOIN payments p ON p.payable_type=\'shop_order\' AND p.payable_id=o.id LEFT JOIN '
            . 'shop_coupon_redemptions r ON r.order_id=o.id '.$customerJoin
        .'WHERE o.account_id=? ORDER BY o.created_at DESC,o.id DESC LIMIT '.$limit);
    $statement->execute([$accountId]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array{iban:string,bic:string,account_label:string,due_days:int} */
function shopBankSettingsFromConfig(): array
{
    return shopBankValidateSettings([
        'iban' => defined('SHOP_BANK_IBAN') ? (string)SHOP_BANK_IBAN : '',
        'bic' => defined('SHOP_BANK_BIC') ? (string)SHOP_BANK_BIC : '',
        'account_label' => defined('SHOP_BANK_ACCOUNT_LABEL') ? (string)SHOP_BANK_ACCOUNT_LABEL : '',
        'due_days' => defined('SHOP_BANK_DUE_DAYS') ? (int)SHOP_BANK_DUE_DAYS : 7,
    ]);
}

/** @param array<string,mixed> $settings @return array{iban:string,bic:string,account_label:string,due_days:int} */
function shopBankValidateSettings(array $settings): array
{
    $iban = strtoupper((string)preg_replace('/\s+/', '', (string)($settings['iban'] ?? '')));
    $bic = strtoupper(trim((string)($settings['bic'] ?? '')));
    $label = trim((string)($settings['account_label'] ?? ''));
    $days = (int)($settings['due_days'] ?? 0);
    // Jediný validátor bankovních údajů pro checkout i pro administraci.
    // Rozsah názvu účtu je shodný s bin/configure-production-bank.php, aby obě
    // cesty přijímaly přesně totéž.
    if (!shopBankIbanValid($iban) || ($bic !== '' && preg_match('/^[A-Z0-9]{8}([A-Z0-9]{3})?$/D', $bic) !== 1)
        || mb_strlen($label, 'UTF-8') < 3 || mb_strlen($label, 'UTF-8') > 120 || preg_match('/[\x00-\x1F\x7F]/u', $label)
     === 1
        || $days < 1 || $days > 30) {
        throw new ShopCheckoutException(
            'Bankovní checkout není bezpečně nakonfigurován. Zkontrolujte IBAN, BIC, název účtu a splatnost.'
        );
    }
    return ['iban' => $iban,'bic' => $bic,'account_label' => $label,'due_days' => $days];
}

function shopBankIbanValid(string $iban): bool
{
    if (preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,30}$/D', $iban) !== 1) {
        return false;
    }
    $rearranged = substr($iban, 4).substr($iban, 0, 4);
    $remainder = 0;
    foreach (str_split($rearranged) as $character) {
        $digits = ctype_alpha($character) ? (string)(ord($character) - 55) : $character;
        foreach (str_split($digits) as $digit) {
            $remainder = ($remainder * 10 + (int)$digit) % 97;
        }
    }
    return $remainder === 1;
}

function shopPaymentVariableSymbol(int $orderId): string
{
    if ($orderId < 1 || strlen((string)$orderId) > 10) {
        throw new ShopCheckoutException('Objednávka nemůže získat platný variabilní symbol.');
    }
    return str_pad((string)$orderId, 10, '0', STR_PAD_LEFT);
}

function shopPaymentSpdPayload(string $iban, int $amountMinor, string $currency, string $variableSymbol, string $message): string
{
    if (!shopBankIbanValid($iban) || $amountMinor < 1 || preg_match('/^[A-Z]{3}$/D', $currency) !== 1 || preg_match('/^[0-9]{1,10}$/D', $variableSymbol)
    !== 1) {
        throw new InvalidArgumentException('Neplatné údaje pro QR platbu.');
    }
    $message = preg_replace('/[^A-Z0-9 ._-]/', '', strtoupper($message));
    $message = substr(trim((string)$message), 0, 60);
    return 'SPD*1.0*ACC:'.$iban.'*AM:'.number_format($amountMinor / 100, 2, '.', '').'*CC:'.$currency.'*X-VS:'.$variableSymbol
    .'*MSG:'.$message;
}

function shopPaymentQrDataUri(string $payload): string
{
    $autoload = dirname(__DIR__).'/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('Generátor QR platby není nainstalovaný.');
    }
    require_once $autoload;
    if (!class_exists(Endroid\QrCode\Writer\SvgWriter::class)) {
        throw new RuntimeException('Generátor QR platby není dostupný.');
    }
    $writer = new Endroid\QrCode\Writer\SvgWriter();
    $qrCode = new Endroid\QrCode\QrCode(data:$payload, size:280, margin:12);
    return $writer->write($qrCode)->getDataUri();
}

/** @param list<array<string,mixed>> $items @param array<string,mixed>|null $coupon */
function shopCartFingerprint(array $items, ?array $coupon = null, array $velodromeItems = [], array $eventItems = []): string
{
    $contract = [];
    foreach ($items as $item) {
        $contract[] = [
            'variant_id' => (int)$item['variant_id'],
            'quantity' => (int)$item['quantity'],
            'amount_minor' => (int)$item['amount_minor'],
            'currency' => (string)$item['currency'],
            'beneficiary_sportovec_id' => $item['beneficiary_sportovec_id'] === null ? null : (int)$item['beneficiary_sportovec_id'
    ]
    ,
            'payment_method_policy' => (string)($item['payment_method_policy'] ?? SHOP_PAYMENT_POLICY_BANK_ONLY)
    ,
            'program_terms' => isset($item['program_terms']) &&
                 is_array($item['program_terms']) &&
                 clubProgramTermsComplete($item['program_terms']) ? clubProgramTermsSnapshot($item['program_terms']) : null
    ,

        ];
    }
    usort($contract, static fn (array $a, array $b): int => [$a['variant_id'],$a['beneficiary_sportovec_id']] <=> [$b['variant_id'
    ]
    ,$b['beneficiary_sportovec_id']]);
    $couponContract = $coupon === null ? null : ['id' => (int)$coupon['id'],
        'code' => (string)$coupon['code'],
        'discount_minor' => (int)$coupon['discount_minor'],
        'eligible_subtotal_minor' => (int)($coupon['eligible_subtotal_minor'] ?? 0),
        'applicability_mask' => (int)($coupon['applicability_mask'] ?? SHOP_COUPON_GOODS)];
    $velodromeContract = publicVelodromeShopFingerprintItems($velodromeItems);
    usort($velodromeContract, static fn (array $a, array $b): int => [$a['lesson_id'],$a['beneficiary_sportovec_id']] <=>
     [$b['lesson_id']
    ,$b['beneficiary_sportovec_id']]);
    $eventContract = clubEventShopFingerprintItems($eventItems);
    usort($eventContract, static fn (array $a, array $b): int => [$a['event_id'],$a['beneficiary_sportovec_id']] <=> [$b[
    'event_id']
    ,$b['beneficiary_sportovec_id']]);
    return hash(
        'sha256',
        (string)json_encode(
            ['items' => $contract,
        'event_items' => $eventContract,
        'velodrome_items' => $velodromeContract,
        'coupon' => $couponContract],
            JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        )
    );
}

function shopOrderPaymentMethodLabel(string $method): string
{
    return ['bank_transfer' => 'Bankovním převodem','cash' => 'Hotově','sumup' => 'Online přes SumUp','stripe'
    => 'Kartou online'][$method] ?? $method;
}

/** @return list<array<string,mixed>> */
function shopOrderAdminList(PDO $pdo, int $limit = 200, string $query = ''): array
{
    return shopOrderQueue($pdo, $query, 'all', 1, $limit)['rows'];
}

/** @return array{rows:array,total:int,page:int,pages:int,oldest:?string} */
function shopOrderQueue(PDO $pdo, string $query, string $scope, int $page, int $limit = 30): array
{
    $limit = max(1, min(500, $limit));
    $query = trim($query);
    $withCustomerStatus = shopCheckoutColumnExists($pdo, 'shop_orders', 'customer_status_id');
    $sql = 'SELECT o.*,'.
        ($withCustomerStatus ? 'cs.label' : 'NULL').
        ' AS customer_status_label,p.id AS payment_id,p.method,p.status AS '
        . ('payment_record_status,p.variable_symbol,p.due_at,p.paid_at,p.refund_sent_at,p.refund_reference,' .
    'p.refund_confirmed_by_trainer_id,')
            . 'p.refund_confirmation_note,r.code_snapshot AS coupon_code_snapshot,'
        .('e.action AS last_event_action,e.actor_id AS last_event_actor_id,e.note AS last_event_note,' .
    'e.created_at AS last_event_at ')
        .'FROM shop_orders o JOIN payments p ON p.payable_type=\'shop_order\' AND p.payable_id=o.id LEFT JOIN '
            . 'shop_coupon_redemptions r ON r.order_id=o.id '
        .($withCustomerStatus ? 'LEFT JOIN shop_order_status_definitions cs ON cs.id=o.customer_status_id ' : '')
        .'LEFT JOIN shop_order_events e ON e.id=(SELECT MAX(e2.id) FROM shop_order_events e2 WHERE e2.order_id=o.id) ';
    $where = match ($scope) {
        'finance' => "((o.status='placed' AND p.status='pending') OR p.status='refund_required')",
        'open' => "o.status IN ('placed','processing','ready')",
        'all' => '1=1',
        default => throw new InvalidArgumentException('Neznámý filtr objednávek.'),
    };
    $parameters = [];
    if ($query !== '') {
        $where .= ' AND (o.public_code LIKE ? OR o.customer_name_snapshot LIKE ? OR o.customer_email_snapshot LIKE ? OR p.variable_symbol LIKE ?)';
        $parameters = array_fill(0, 4, '%'.$query.'%');
    }
    $summary = $pdo->prepare("SELECT COUNT(*) AS total, MIN(o.created_at) AS oldest FROM shop_orders o
        JOIN payments p ON p.payable_type='shop_order' AND p.payable_id=o.id WHERE ".$where);
    $summary->execute($parameters);
    $info = $summary->fetch(PDO::FETCH_ASSOC);
    $total = (int)$info['total'];
    $pages = max(1, (int)ceil($total / $limit));
    $page = max(1, min($pages, $page));
    $order = $scope === 'finance' ? 'o.created_at,o.id' : 'o.created_at DESC,o.id DESC';
    $statement = $pdo->prepare($sql.'WHERE '.$where.' ORDER BY '.$order.' LIMIT '.$limit.' OFFSET '.(($page - 1) * $limit));
    $statement->execute($parameters);
    return ['rows' => $statement->fetchAll(PDO::FETCH_ASSOC),'total' => $total,'page' => $page,'pages' => $pages,'oldest' => $info['oldest']];
}

function shopQueuePager(array $queue, string $query, string $scope): string
{
    $label = 'Celkem '.$queue['total'];
    if ($scope === 'finance' && $queue['oldest']) {
        $label .= ' · nejstarší objednávka '.date('j. n. Y', (int)strtotime($queue['oldest']));
    }
    $html = '<nav class="d-flex align-items-center flex-wrap gap-2 my-3" aria-label="Stránky objednávek">'.$label;
    foreach ([-1 => 'Předchozí', 1 => 'Další'] as $step => $text) {
        $next = $queue['page'] + $step;
        if ($next >= 1 && $next <= $queue['pages']) {
            $href = http_build_query(['q' => $query,'scope' => $scope,'strana' => $next]);
            $html .= ' <a class="btn btn-outline-primary btn-sm" href="?'.htmlspecialchars($href, ENT_QUOTES, 'UTF-8').'">'.$text.'</a>';
        }
    }
    return $html.' · '.$queue['page'].' / '.$queue['pages'].'</nav>';
}

/**
 * Complete immutable fulfillment lines, grouped by order id.
 *
 * @param list<int|string> $orderIds
 * @return array<int,list<array<string,mixed>>>
 */
function shopOrderAdminItemMap(PDO $pdo, array $orderIds): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $orderIds), static fn (int $id): bool => $id > 0)))
    ;
    if ($ids === []) {
        return[];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $result = array_fill_keys($ids, []);
    $catalogLineType = clubProgramRuntimeTableExists($pdo, 'club_program_offers')
        ? ("CASE WHEN EXISTS(SELECT 1 FROM club_program_offers co WHERE co.product_id=i.product_id AND " .
    "co.variant_id=i.variant_id) ")
            . "THEN 'program' ELSE 'catalog' END"
        : "'catalog'";
    $queries = [
        "SELECT i.order_id,{$catalogLineType} AS line_type,i.product_name_snapshot AS line_name,i.sku_snapshot AS sku,i.quantity,"
            . ("i.unit_amount_minor,i.line_amount_minor,i.currency,i.attributes_json_snapshot AS detail_json," .
    "i.beneficiary_sportovec_id,s.jmeno,")
            . "s.prijmeni,NULL AS starts_at,"
            . "NULL AS ends_at FROM shop_order_items i LEFT JOIN sportovci s ON s.id=i.beneficiary_sportovec_id WHERE i.order_id IN ({$placeholders}) ORDER BY i.id"
    ,

        ("SELECT i.order_id,'velodrome' AS line_type,i.lesson_name_snapshot AS line_name,('Lekce #' || " .
    "i.lesson_id) AS sku,i.quantity,")
            . ("i.unit_amount_minor,i.line_amount_minor,i.currency,NULL AS detail_json," .
    "i.beneficiary_sportovec_id,s.jmeno,s.prijmeni,")
            . "(i.lesson_date_snapshot || ' ' || i.starts_at_snapshot) AS starts_at,"
            . "i.ends_at_snapshot AS ends_at FROM public_velodrome_order_items i LEFT JOIN sportovci s ON s.id=i.beneficiary_sportovec_id WHERE i.order_id IN ({$placeholders}) ORDER BY i.id"
    ,

        ("SELECT i.order_id,'event' AS line_type,i.event_name_snapshot AS line_name,i.sku_snapshot AS " .
    "sku,i.quantity,i.unit_amount_minor,")
            . ("i.line_amount_minor,i.currency,NULL AS detail_json,i.beneficiary_sportovec_id,s.jmeno," .
    "s.prijmeni,NULL AS starts_at,")
            . "NULL AS ends_at FROM club_event_order_items i LEFT JOIN sportovci s ON s.id=i.beneficiary_sportovec_id WHERE i.order_id IN ({$placeholders}) ORDER BY i.id"
    ,

    ];
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $queries[1] = str_replace(
            ["('Lekce #' || i.lesson_id)",
            "(i.lesson_date_snapshot || ' ' || i.starts_at_snapshot)"],
            ["CONCAT('Lekce #',i.lesson_id)",
            "CONCAT(i.lesson_date_snapshot,' ',i.starts_at_snapshot)"],
            $queries[1]
        );
    }
    foreach ($queries as $sql) {
        try {
            $statement = $pdo->prepare($sql);
            $statement->execute($ids);
        } catch (PDOException) {
            continue;
        }
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $result[(int)$row['order_id']][] = $row;
        }
    }
    return$result;
}

function shopOrderExpirationAvailable(PDO $pdo): bool
{
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $statement = $pdo->query(("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND " .
    "TABLE_NAME='shop_orders' AND ")
            . "COLUMN_NAME IN ('payment_expires_at','expired_at')");
        return (int)$statement->fetchColumn() === 2;
    }
    foreach ($pdo->query('PRAGMA table_info(shop_orders)')->fetchAll(PDO::FETCH_ASSOC) as $column) {
        $names[] = (string)$column['name'];
    }
    return isset($names) && in_array('payment_expires_at', $names, true) && in_array('expired_at', $names, true);
}

/** @return list<array<string,mixed>> */
function shopOrderExpirationPreview(PDO $pdo, DateTimeImmutable $now, int $limit = 200): array
{
    if (!shopOrderExpirationAvailable($pdo)) {
        throw new ShopCheckoutException('Expirace objednávek zatím není migrována.');
    }
    $limit = max(1, min(500, $limit));
    $velodromeCount = publicVelodromeShopAvailable($pdo)
        ? '(SELECT COUNT(*) FROM public_velodrome_order_items vi WHERE vi.order_id=o.id)'
        : '0';
    $statement = $pdo->prepare(
        "SELECT o.id,o.public_code,o.customer_name_snapshot,o.customer_email_snapshot,o.total_minor,o.currency,"
        . "o.payment_expires_at,p.due_at,{$velodromeCount} AS velodrome_items "
        . "FROM shop_orders o JOIN payments p ON p.payable_type='shop_order' AND p.payable_id=o.id "
        . "WHERE o.status='placed' AND o.payment_status='pending' AND p.status='pending' "
        . 'AND COALESCE(o.payment_expires_at,p.due_at) IS NOT NULL '
        . 'AND COALESCE(o.payment_expires_at,p.due_at)<=? ORDER BY COALESCE(o.payment_expires_at,p.due_at),o.id LIMIT '
    .$limit
    );
    $statement->execute([$now->format('Y-m-d H:i:s')]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array{examined:int,expired:int,unchanged:int,failed:int,results:list<array<string,mixed>>} */
function shopOrderExpireBatch(PDO $pdo, DateTimeImmutable $now, bool $apply = false, int $limit = 200): array
{
    $candidates = shopOrderExpirationPreview($pdo, $now, $limit);
    $summary = ['examined' => count($candidates),'expired' => 0,'unchanged' => 0,'failed' => 0,'results' => []];
    foreach ($candidates as $candidate) {
        if (!$apply) {
            $summary['results'][] = ['order_id' => (int)$candidate['id'],'public_code' => (string)$candidate['public_code'
    ]
    ,'status' => 'dry-run'];
            continue;
        }
        try {
            $result = shopOrderExpirePending($pdo, (int)$candidate['id'], $now, true);
            $key = $result['changed'] ? 'expired' : 'unchanged';
            $summary[$key]++;
            $summary['results'][] = ['order_id' => (int)$candidate['id'],'public_code' => (string)$candidate['public_code'
    ]
    ,'status' => $key];
        } catch (ShopCheckoutException $exception) {
            $summary['failed']++;
            $summary['results'][] = ['order_id' => (int)$candidate['id'],'public_code' => (string)$candidate['public_code'
    ]
    ,'status' => 'rejected','error'
    => $exception->getMessage()];
        }
    }
    return $summary;
}

/** @return array<string,mixed> */
function shopOrderExpirePending(PDO $pdo, int $orderId, DateTimeImmutable $now, bool $confirmed): array
{
    if ($orderId < 1 || !$confirmed) {
        throw new InvalidArgumentException('Expirace vyžaduje objednávku a výslovné potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        shopFulfillmentLockFinance($pdo);
        $paymentSql = "SELECT * FROM payments WHERE payable_type='shop_order' AND payable_id=?";
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $paymentSql .= ' FOR UPDATE';
        }
        $paymentStatement = $pdo->prepare($paymentSql);
        $paymentStatement->execute([$orderId]);
        $payment = $paymentStatement->fetch(PDO::FETCH_ASSOC);
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$payment || !$order) {
            throw new ShopCheckoutException('Objednávka nebo její platba nebyla nalezena.');
        }
        if ($order['status'] === 'cancelled' && $order['payment_status'] === 'cancelled' && $payment['status'] === 'cancelled'
        ) {
            $pdo->commit();
            return ['order_id' => $orderId,'payment_status' => 'cancelled','changed' => false,'restocked_items'
    => 0,'velodrome_items' => 0,'velodrome_cancelled'
    => 0];
        }
        if ($order['status'] !== 'placed' || $order['payment_status'] !== 'pending' || $payment['status'] !== 'pending') {
            throw new ShopCheckoutException('Expirovat lze pouze nezaplacenou objednávku čekající na platbu.');
        }
        $deadline = (string)($order['payment_expires_at'] ?? $payment['due_at'] ?? '');
        if ($deadline === '' || new DateTimeImmutable($deadline) > $now) {
            throw new ShopCheckoutException('Lhůta pro zaplacení objednávky ještě neuplynula.');
        }
        $reason = 'Automatická expirace nezaplacené objednávky po lhůtě '.$deadline.'.';
        $result = shopOrderCancelLocked($pdo, $payment, $order, 'system', null, $reason, 'expire', $now);
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        throw new ShopCheckoutException('Expirace selhala bez částečného zápisu.', 0, $exception);
    }
}

/** @return array{order_id:int,payment_status:string,changed:bool} */
function shopOrderAdminConfirmBankPayment(PDO $pdo, int $paymentId, int $actorTrainerId, string $reason, bool $confirmed): array
{
    return shopOrderAdminConfirmManualPayment($pdo, $paymentId, $actorTrainerId, 'bank_transfer', $reason, $confirmed);
}

/** Change the actual payment method and confirm receipt in one audited transaction. */
function shopOrderAdminConfirmManualPayment(PDO $pdo, int $paymentId, int $actorTrainerId, string $method, string $reason, bool $confirmed): array
{
    $reason = trim($reason);
    if ($paymentId < 1 || $actorTrainerId < 1 || $reason === '' || !$confirmed) {
        throw new InvalidArgumentException(
            'Potvrzení platby vyžaduje platbu, administrátora, důvod a výslovné potvrzení.'
        );
    }
    if (mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Důvod smí mít nejvýše 1000 znaků.');
    }
    if (!in_array($method, ['bank_transfer','cash'], true)) {
        throw new InvalidArgumentException('Ručně lze potvrdit pouze převod nebo hotovost.');
    }
    return shopOrderConfirmPayment($pdo, $paymentId, $method, 'trainer', $actorTrainerId, $reason);
}

/** @return array<string,mixed> */
function shopOrderConfirmPayment(
    PDO $pdo,
    int $paymentId,
    string $source,
    string $actorType,
    ?int $actorId,
    string $reason
): array {
    shopOrderValidatePaymentActor($paymentId, $source, $actorType, $actorId, $reason);
    $pdo->beginTransaction();
    try {
        $result = shopOrderConfirmPaymentInTransaction($pdo, $paymentId, $source, $actorType, $actorId, $reason);
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        if ($exception instanceof ClubProgramException) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        throw new ShopCheckoutException('Potvrzení platby selhalo bez částečného zápisu.', 0, $exception);
    }
}

/** @return array<string,mixed> */
function shopOrderConfirmPaymentInTransaction(
    PDO $pdo,
    int $paymentId,
    string $source,
    string $actorType,
    ?int $actorId,
    string $reason
): array {
    shopOrderValidatePaymentActor($paymentId, $source, $actorType, $actorId, $reason);
    if (!$pdo->inTransaction()) {
        throw new LogicException('Kanonický přechod platby vyžaduje aktivní transakci.');
    }
    $sql = 'SELECT * FROM payments WHERE id=?';
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$paymentId]);
    $payment = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$payment || $payment['payable_type'] !== 'shop_order') {
        throw new ShopCheckoutException('Platba objednávky nebyla nalezena.');
    }
    if ($source === 'bank_transfer' && $payment['method'] !== 'bank_transfer') {
        throw new ShopCheckoutException('Bankovní platba objednávky nebyla nalezena.');
    }
    if ($source === 'stripe' && empty($payment['stripe_checkout_session_id'])) {
        throw new ShopCheckoutException('Stripe relace platby nebyla nalezena.');
    }
    if ($source === 'sumup' && empty($payment['sumup_checkout_id'])) {
        throw new ShopCheckoutException('SumUp relace platby nebyla nalezena.');
    }
    $orderId = (int)$payment['payable_id'];
    $order = shopOrderAdminLockOrder($pdo, $orderId);
    if (!$order) {
        throw new ShopCheckoutException('Objednávka platby nebyla nalezena.');
    }
    if ($payment['status'] === 'paid') {
        if ($order['payment_status'] !== 'paid' || !in_array($order['status'], ['processing','ready','completed'], true)
    || (string)($payment['payment_source']
    ?? $payment['method']) !== $source) {
            throw new ShopCheckoutException('Stav potvrzené platby a objednávky není konzistentní.');
        }
        $programSync = ['program_items' => 0,'created' => 0];
        if (clubProgramLifecycleAvailable($pdo)) {
            try {
                $programSync = clubProgramActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
            } catch (ClubProgramException $exception) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
        }
        try {
            $eventSync = clubEventShopActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
        } catch (ClubEventShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        try {
            $velodromeSync = publicVelodromeShopActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
        } catch (PublicVelodromeShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        shopPaymentNotificationEnqueue($pdo, $orderId);
        return ['order_id' => $orderId,
            'payment_status' => 'paid',
            'changed' => false] + $programSync + ['velodrome_items' => $velodromeSync['items'],
            'velodrome_activated' => $velodromeSync['activated']];
    }
    if ($payment['status'] !== 'pending' || $order['payment_status'] !== 'pending' || $order['status'] !== 'placed') {
        throw new ShopCheckoutException('Platbu nebo objednávku v tomto stavu nelze potvrdit.');
    }
    if ($source === 'cash') {
        if ($payment['method'] !== 'bank_transfer') {
            throw new ShopCheckoutException('Na hotovost lze změnit pouze čekající platbu převodem.');
        }
        if ((int)$payment['amount_minor'] !== (int)$order['total_minor'] || $payment['currency'] !== $order['currency']) {
            throw new ShopCheckoutException('Částka nebo měna platby neodpovídá objednávce.');
        }
    }
    if (clubFinanceTableExists($pdo, 'club_finance_allocations')) {
        $allocated = $pdo->prepare('SELECT COALESCE(SUM(amount_minor),0) FROM club_finance_allocations WHERE order_id=?')
        ;
        $allocated->execute([$orderId]);
        $allocatedMinor = (int)$allocated->fetchColumn();
        if ($allocatedMinor > 0 && ($allocatedMinor !== (int)$order['total_minor'] || $source !== 'bank_transfer')) {
            throw new ShopCheckoutException(
                'Objednávka má částečnou úhradu. Novou platbu nejprve ověřte a přidělte ve finančním přehledu sportovce.'
            );
        }
    }
    $trainerId = $actorType === 'trainer' ? $actorId : null;
    $pdo->prepare("UPDATE payments SET "
        . ('method=?,payment_source=?,status=\'paid\',paid_at=CURRENT_TIMESTAMP,confirmed_by_trainer_id=?,confirma'
 . 'tion_note=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'))
        ->execute([$source,$source,$trainerId,$reason,$paymentId]);
    $pdo->prepare(
        "UPDATE shop_orders SET payment_status='paid',status='processing',updated_at=CURRENT_TIMESTAMP WHERE id=?"
    )
    ->execute([$orderId]);
    $action = match($source) {
        'stripe' => 'confirm_stripe_payment','sumup' => 'confirm_sumup_payment','cash' => 'confirm_cash_payment'
        ,default => 'confirm_bank_payment'
    };
    $eventNote = $source === 'cash' ? 'Způsob úhrady změněn z převodu na hotovost; přijata celá částka. '.$reason : $reason
    ;
    $pdo->prepare(
        ('INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) ' .
    'VALUES (?,?,?,?,\'placed\',\'processing\',?)')
    )
        ->execute([$orderId,$actorType,$actorId,$action,$eventNote]);
    $programSync = ['program_items' => 0,'created' => 0];
    if (clubProgramLifecycleAvailable($pdo)) {
        try {
            $programSync = clubProgramActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
        } catch (ClubProgramException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
    }
    try {
        $eventSync = clubEventShopActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
    } catch (ClubEventShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    try {
        $velodromeSync = publicVelodromeShopActivatePaidOrderInTransaction($pdo, $orderId, $actorId, $actorType);
    } catch (PublicVelodromeShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    shopPaymentNotificationEnqueue($pdo, $orderId);
    return ['order_id' => $orderId,'payment_status' => 'paid','changed' => true] + $programSync + ['velodrome_items'
    => $velodromeSync['items'],'velodrome_activated'
    => $velodromeSync['activated']];
}

function shopOrderValidatePaymentActor(int $paymentId, string $source, string $actorType, ?int $actorId, string $reason): void
{
    $reason = trim($reason);
    if ($paymentId < 1 ||
         !in_array(
             $source,
             ['bank_transfer',
        'cash',
        'stripe',
        'sumup'],
             true
         ) ||
         !in_array(
             $actorType,
             ['trainer',
        'system'],
             true
         ) ||
         ($source === 'cash' &&
         $actorType !== 'trainer') ||
         ($actorType === 'trainer' &&
         ($actorId ?? 0) < 1) ||
         ($actorType === 'system' &&
         $actorId !== null) ||
         $reason === '') {
        throw new InvalidArgumentException('Potvrzení platby nemá platný zdroj, auditora nebo důvod.');
    }
    if (mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Důvod smí mít nejvýše 1000 znaků.');
    }
}

/** @return array{order_id:int,payment_status:string,restocked_items:int,changed:bool} */
function shopOrderAdminCancel(PDO $pdo, int $orderId, int $actorTrainerId, string $reason, bool $confirmed, bool $packetaCancelled
     = false): array
{
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, 'Storno');
    $pdo->beginTransaction();
    try {
        shopFulfillmentLockFinance($pdo);
        $paymentSql = "SELECT * FROM payments WHERE payable_type='shop_order' AND payable_id=?";
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $paymentSql .= ' FOR UPDATE';
        }
        $paymentStatement = $pdo->prepare($paymentSql);
        $paymentStatement->execute([$orderId]);
        $payment = $paymentStatement->fetch(PDO::FETCH_ASSOC);
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$payment || !$order) {
            throw new ShopCheckoutException('Objednávka nebo její platba nebyla nalezena.');
        }
        $result = shopOrderCancelStateInTransaction(
            $pdo,
            $payment,
            $order,
            'trainer',
            $actorTrainerId,
            $reason,
            $packetaCancelled
        );
        $programSync = ['cancelled' => 0,'rosters_ended' => 0];
        if ($result['changed'] && clubProgramLifecycleAvailable($pdo)) {
            try {
                $programSync = clubProgramCancelOrderInTransaction($pdo, $orderId, $actorTrainerId, $reason);
            } catch (ClubProgramException $exception) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
        }
        try {
            $eventSync = clubEventShopCancelOrderInTransaction($pdo, $orderId, $actorTrainerId, $reason);
        } catch (ClubEventShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        try {
            $velodromeSync = publicVelodromeShopCancelOrderInTransaction($pdo, $orderId, $actorTrainerId, $reason);
        } catch (PublicVelodromeShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        $pdo->commit();
        return $result + $programSync + ['velodrome_items' => $velodromeSync['items'],'velodrome_cancelled' => $velodromeSync
    ['cancelled']];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        throw new ShopCheckoutException('Storno selhalo bez částečného zápisu.', 0, $exception);
    }
}

/**
 * Canonical cancellation state change; callers own the transaction and payment/order locks,
 * and must either cancel dependent entitlements or prove there are none before committing.
 * No money is sent: paid orders enter the existing manual refund queue.
 * @return array{order_id:int,payment_status:string,restocked_items:int,changed:bool}
 */
function shopOrderCancelStateInTransaction(PDO $pdo, array $payment, array $order, string $actorType, int $actorId, string
     $reason, bool $packetaCancelled
    = false): array
{
    if (!$pdo->inTransaction() || !in_array($actorType, ['trainer','account'], true) || $actorId < 1 || trim($reason) ===
     '') {
        throw new InvalidArgumentException('Storno vyžaduje transakci, auditora a důvod.');
    }
    $orderId = (int)$order['id'];
    if (($payment['payable_type'] ?? '') !== 'shop_order' || (int)($payment['payable_id'] ?? 0) !== $orderId) {
        throw new ShopCheckoutException('Platba nepatří stornované objednávce.');
    }
    if ($actorType === 'account' && (int)($order['account_id'] ?? 0) !== $actorId) {
        throw new ShopCheckoutException('Tuto objednávku nemůžete stornovat.');
    }
    if (shopFulfillmentIssuedQuantity($pdo, $orderId) > 0) {
        throw new ShopCheckoutException(
            'Objednávka už obsahuje vydané kusy. Použijte položkovou vratku; nevydaný zbytek řešte samostatně.'
        );
    }
    if ($order['status'] === 'cancelled') {
        if (!in_array($payment['status'], ['cancelled','refund_required','refunded'], true) || $order['payment_status'] !==
     $payment['status']) {
            throw new ShopCheckoutException('Stornovaná objednávka má nekonzistentní stav platby.');
        }
        return ['order_id' => $orderId,'payment_status' => (string)$payment['status'],'restocked_items' => 0,'changed'
    => false];
    }
    if (!in_array($order['status'], ['placed','processing','ready'], true)) {
        throw new ShopCheckoutException('Objednávku v tomto stavu nelze stornovat.');
    }
    if (($order['fulfillment_method'] ?? '') === 'packeta_zbox' && !empty($order['packeta_tracking_number'])) {
        if ($actorType !== 'trainer' || !$packetaCancelled) {
            throw new ShopCheckoutException('Nejdříve zrušte zásilku v Klientu Zásilkovny a potvrďte její zrušení.');
        }
        $reason .= ' Obsluha potvrdila zrušení zásilky v Klientu Zásilkovny.';
    }
    $paid = in_array($order['status'], ['processing','ready'], true);
    if ($paid && ($order['payment_status'] !== 'paid' || $payment['status'] !== 'paid')) {
        throw new ShopCheckoutException('Zaplacená objednávka má nekonzistentní stav platby.');
    }
    if (!$paid && ($order['payment_status'] !== 'pending' || $payment['status'] !== 'pending')) {
        throw new ShopCheckoutException('Nezaplacená objednávka má nekonzistentní stav platby.');
    }
    if (!$paid) {
        shopFulfillmentAssertUnpaid($pdo, $orderId);
    }
    $paymentStatus = $paid ? 'refund_required' : 'cancelled';
    $restocked = shopOrderAdminRestock($pdo, $orderId);
    $pdo->prepare('UPDATE payments SET status=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')->execute([$paymentStatus
    ,(int)$payment['id']]);
    $cancelSql = shopCheckoutColumnExists($pdo, 'shop_orders', 'packeta_consignment_code')
        ? "UPDATE shop_orders SET "
            . ("status='cancelled',payment_status=?,packeta_consignment_code=NULL," .
    "cancelled_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP WHERE id=?")
        : ("UPDATE shop_orders SET status='cancelled',payment_status=?,cancelled_at=CURRENT_TIMESTAMP," .
    "updated_at=CURRENT_TIMESTAMP WHERE id=?")
    ;
    $pdo->prepare($cancelSql)->execute([$paymentStatus,$orderId]);
    $note = $paid ? $reason.' Platba vyžaduje samostatné vrácení zákazníkovi.' : $reason;
    $pdo->prepare(
        ("INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) " .
    "VALUES (?,?,?,'cancel',?,'cancelled',?)")
    )
        ->execute([$orderId,$actorType,$actorId,(string)$order['status'],$note]);
    require_once __DIR__.'/shop_document_automation.php';
    shopDocumentNotify($pdo, $orderId, 'shop_order_cancelled');
    return ['order_id' => $orderId,'payment_status' => $paymentStatus,'restocked_items' => $restocked,'changed'
    => true];
}

/**
 * Expiration-only cancellation core. Caller must hold payment then order locks and own the transaction.
 * Lock order continues with inventory order items/variants, program rows, then velodrome lessons/reservations.
 * @param array<string,mixed> $payment
 * @param array<string,mixed> $order
 * @return array<string,mixed>
 */
function shopOrderCancelLocked(
    PDO $pdo,
    array $payment,
    array $order,
    string $actorType,
    ?int $actorId,
    string $reason,
    string $action,
    DateTimeImmutable
    $now
): array {
    if ($actorType !== 'system' || $action !== 'expire') {
        throw new LogicException('Toto jadro je vyhrazeno pro auditovanou expiraci.');
    }
    $orderId = (int)$order['id'];
    if ($order['status'] !== 'placed' || $order['payment_status'] !== 'pending' || $payment['status'] !== 'pending') {
        throw new ShopCheckoutException('Expirovat lze pouze nezaplacenou objednávku čekající na platbu.');
    }
    shopFulfillmentAssertUnpaid($pdo, $orderId);
    $programSync = ['cancelled' => 0,'rosters_ended' => 0];
    if (clubProgramLifecycleAvailable($pdo)) {
        try {
            clubProgramAssertOrderHasNoActiveEnrollments($pdo, $orderId);
        } catch (ClubProgramException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
    }
    $timestamp = $now->format('Y-m-d H:i:s');
    $restocked = shopOrderAdminRestock($pdo, $orderId);
    $pdo->prepare("UPDATE payments SET status='cancelled',updated_at=? WHERE id=?")
        ->execute([$timestamp,(int)$payment['id']]);
    $pdo->prepare(
        ("UPDATE shop_orders SET status='cancelled',payment_status='cancelled',cancelled_at=?," .
    "expired_at=?,updated_at=? WHERE id=?")
    )
        ->execute([$timestamp,$timestamp,$timestamp,$orderId]);
    $pdo->prepare(("INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note," .
    "created_at) VALUES (?,? ")
        . ",?,'expire','placed','cancelled',?,?)")
        ->execute([$orderId,$actorType,$actorId,$reason,$timestamp]);
    require_once __DIR__.'/shop_document_automation.php';
    shopDocumentNotify($pdo, $orderId, 'shop_order_cancelled');
    // Pending orders never activate program enrollment; the pre-mutation assertion above enforces it.
    try {
        $eventSync = clubEventShopCancelOrderInTransaction($pdo, $orderId, $actorId, $reason, $actorType, $now);
    } catch (ClubEventShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    try {
        $velodromeSync = publicVelodromeShopCancelOrderInTransaction($pdo, $orderId, $actorId, $reason, $actorType, $now)
        ;
    } catch (PublicVelodromeShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    return ['order_id' => $orderId,
        'payment_status' => 'cancelled',
        'restocked_items' => $restocked,
        'changed' => true] + $programSync + ['velodrome_items' => $velodromeSync['items'],
        'velodrome_cancelled' => $velodromeSync['cancelled']];
}

/** @return array{order_id:int,payment_status:string,changed:bool} */
function shopOrderAdminConfirmRefund(PDO $pdo, int $orderId, int $actorTrainerId, string $reference, string $reason, bool
     $confirmed): array
{
    require_once __DIR__.'/accounting_adjustments.php';
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, 'Potvrzení vratky');
    $reference = trim($reference);
    $referenceControlCheck = preg_match('/[\x00-\x1F\x7F]/u', $reference);
    if ($reference === '' || mb_strlen($reference, 'UTF-8') > 255 || $referenceControlCheck !== 0) {
        throw new InvalidArgumentException(
            'Vratka vyžaduje platnou referenci transakce nebo pokladního dokladu bez řídicích znaků, nejvýše 255 znaků.'
        );
    }
    $pdo->beginTransaction();
    try {
        if (clubFinanceTableExists($pdo, 'accounting_ledger_mutex')) {
            $pdo->exec('UPDATE accounting_ledger_mutex SET revision=revision+1 WHERE id=1');
        }
        $paymentSql = "SELECT * FROM payments WHERE payable_type='shop_order' AND payable_id=?";
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $paymentSql .= ' FOR UPDATE';
        }
        $paymentStatement = $pdo->prepare($paymentSql);
        $paymentStatement->execute([$orderId]);
        $payment = $paymentStatement->fetch(PDO::FETCH_ASSOC);
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$payment || !$order || !in_array($payment['method'], ['bank_transfer','cash'], true)) {
            throw new ShopCheckoutException('Objednávka nebo její ručně vypořádaná platba nebyla nalezena.');
        }
        if (clubProgramLifecycleAvailable($pdo)) {
            try {
                clubProgramAssertOrderHasNoActiveEnrollments($pdo, $orderId);
            } catch (ClubProgramException $exception) {
                throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
            }
        }
        try {
            clubEventShopAssertRefundableInTransaction($pdo, $orderId);
        } catch (ClubEventShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        try {
            publicVelodromeShopAssertRefundableInTransaction($pdo, $orderId);
        } catch (PublicVelodromeShopException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
        if ($payment['status'] === 'refunded') {
            if ($order['status'] !== 'cancelled' || $order['payment_status'] !== 'refunded' || $payment['refund_sent_at']
     === null
    || $payment['refund_reference']
    === null) {
                throw new ShopCheckoutException('Dokončená vratka má nekonzistentní stav.');
            }
            $pdo->commit();
            return ['order_id' => $orderId,'payment_status' => 'refunded','changed' => false];
        }
        if ($payment['status'] !== 'refund_required' || $order['status'] !== 'cancelled' || $order['payment_status'] !==
    'refund_required') {
            throw new ShopCheckoutException(
                'Vratku lze potvrdit pouze u stornované zaplacené objednávky čekající na vrácení peněz.'
            );
        }
        try {
            accountingAdjustmentAssertLegacyRefundAllowed($pdo, $orderId);
        } catch (DomainException $e) {
            throw new ShopCheckoutException($e->getMessage(), 0, $e);
        }
        shopOrderCompleteRefundInTransaction($pdo, $payment, $order, $actorTrainerId, $reference, $reason);
        $pdo->commit();
        return ['order_id' => $orderId,'payment_status' => 'refunded','changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        throw new ShopCheckoutException('Potvrzení vratky selhalo bez částečného zápisu.', 0, $exception);
    }
}

/** Shared final state transition. Callers prove money separately and hold payment/order locks. */
function shopOrderCompleteRefundInTransaction(PDO $pdo, array $payment, array $order, int $actorTrainerId, string $reference, string $reason, ?string
    $actualRefundAt = null): void
{
    if (!$pdo->inTransaction()) {
        throw new LogicException('Potvrzení vratky vyžaduje transakci.');
    }
    $orderId = (int)$order['id'];
    if ($payment['payable_type'] !== 'shop_order' ||
         (int)$payment['payable_id'] !== $orderId ||
         $payment['status'] !== 'refund_required' ||
         $order['status'] !== 'cancelled' ||
         $order['payment_status'] !== 'refund_required') {
        throw new ShopCheckoutException(
            'Vratku lze dokončit jen u stornované zaplacené objednávky čekající na vrácení peněz.'
        );
    }
    if (clubProgramLifecycleAvailable($pdo)) {
        try {
            clubProgramAssertOrderHasNoActiveEnrollments($pdo, $orderId);
        } catch (ClubProgramException $exception) {
            throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
        }
    }
    try {
        clubEventShopAssertRefundableInTransaction($pdo, $orderId);
    } catch (ClubEventShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    try {
        publicVelodromeShopAssertRefundableInTransaction($pdo, $orderId);
    } catch (PublicVelodromeShopException $exception) {
        throw new ShopCheckoutException($exception->getMessage(), 0, $exception);
    }
    $pdo->prepare("UPDATE payments SET "
        . ('status=\'refunded\',refund_sent_at=COALESCE(?,CURRENT_TIMESTAMP),refund_reference=?,refund_confirmed_b'
 . 'y_trainer_id=?,refund_confirmation_note=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'))
        ->execute([$actualRefundAt,$reference,$actorTrainerId,$reason,(int)$payment['id']]);
    $pdo->prepare("UPDATE shop_orders SET payment_status='refunded',updated_at=CURRENT_TIMESTAMP WHERE id=?")->execute([$orderId
    ]);
    $note = ($payment['method'] === 'cash' ? 'Reference vratky hotovostní platby: ' : 'Bankovní reference: ').$reference
    .'. '.$reason;
    $pdo->prepare('INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) VALUES '
        . '(?,\'trainer\',?,\'confirm_refund\',\'cancelled\',\'cancelled\',?)')
        ->execute([$orderId,$actorTrainerId,$note]);
    require_once __DIR__.'/shop_document_automation.php';
    shopDocumentNotify($pdo, $orderId, 'shop_order_refunded');
}

/** @return array{order_id:int,status:string,changed:bool} */
function shopOrderAdminMarkReady(PDO $pdo, int $orderId, int $actorTrainerId, string $reason, bool $confirmed): array
{
    return shopOrderAdminFulfillmentTransition(
        $pdo,
        $orderId,
        $actorTrainerId,
        $reason,
        $confirmed,
        'processing',
        'ready',
        'mark_ready',
        'ready_at',
        'Příprava',
        true
    );
}

/** @return array{order_id:int,status:string,changed:bool} */
function shopOrderAdminCompletePickup(PDO $pdo, int $orderId, int $actorTrainerId, string $reason, bool $confirmed): array
{
    return shopOrderAdminFulfillmentTransition(
        $pdo,
        $orderId,
        $actorTrainerId,
        $reason,
        $confirmed,
        'ready',
        'completed',
        'complete_pickup',
        'completed_at',
        'Výdej'
    );
}

/** @return array{order_id:int,status:string,changed:bool} */
function shopOrderAdminFulfillmentTransition(
    PDO $pdo,
    int $orderId,
    int $actorTrainerId,
    string $reason,
    bool $confirmed,
    string $from,
    string $to,
    string $action,
    string $timestampColumn,
    string $label,
    bool $notifyReady = false
): array {
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, $label);
    if (!in_array($timestampColumn, ['ready_at','completed_at'], true)) {
        throw new LogicException('Nepovolený časový sloupec přechodu.');
    }
    $pdo->beginTransaction();
    try {
        $paymentSql = "SELECT status FROM payments WHERE payable_type='shop_order' AND payable_id=?";
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $paymentSql .= ' FOR UPDATE';
        }
        $paymentStatement = $pdo->prepare($paymentSql);
        $paymentStatement->execute([$orderId]);
        if ($paymentStatement->fetchColumn() !== 'paid') {
            throw new ShopCheckoutException('Výdejový stav nelze změnit bez konzistentní zaplacené platby.');
        }
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$order) {
            throw new ShopCheckoutException('Objednávka nebyla nalezena.');
        }
        if (clubProgramRuntimeTableExists($pdo, 'club_program_offers')) {
            $programItems = $pdo->prepare('SELECT COUNT(*) FROM shop_order_items oi JOIN club_program_offers co ON co.product_id=oi.product_id AND '
                . 'co.variant_id=oi.variant_id WHERE oi.order_id=?');
            $programItems->execute([$orderId]);
            if ((int)$programItems->fetchColumn() > 0) {
                throw new ShopCheckoutException(
                    'Kroužek nemá výdejový stav. Po platbě a schválení sportovce se aktivuje v soupisce.'
                );
            }
        }
        $ppl = ($order['fulfillment_method'] ?? '') === 'ppl_box';
        $boxCarrier = in_array(($order['fulfillment_method'] ?? ''), ['ppl_box','packeta_zbox'], true);
        if ($ppl && $action === 'complete_pickup') {
            throw new ShopCheckoutException('PPL zásilku nelze dokončit jako osobní výdej. Použijte předání PPL.');
        }
        if (($order['fulfillment_method'] ?? '') === 'packeta_zbox' && $action === 'complete_pickup') {
            throw new ShopCheckoutException(
                'Zásilku Zásilkovny nelze dokončit jako osobní výdej. Potvrďte podání do Z-BOXu.'
            );
        }
        if ($action === 'complete_pickup' && shopFulfillmentHasManagedItems($pdo, $orderId)) {
            throw new ShopCheckoutException('Sledované zboží vydejte po položkách s příjemcem a množstvím.');
        }
        if ($order['status'] === $to) {
            $pdo->commit();
            return ['order_id' => $orderId,'status' => $to,'changed' => false];
        }
        if ($order['status'] !== $from || $order['payment_status'] !== 'paid') {
            throw new ShopCheckoutException('Objednávka není ve stavu povoleném pro tuto akci.');
        }
        $pdo->prepare(
            "UPDATE shop_orders SET status=?,{$timestampColumn}=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP WHERE id=?"
        )
    ->execute([$to,$orderId]);
        $pdo->prepare(
            ('INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) ' .
    'VALUES (?,\'trainer\',?,?,?,?,?)')
        )
            ->execute([$orderId,$actorTrainerId,$action,$from,$to,$reason]);
        if ($notifyReady && !$boxCarrier) {
            shopOrderReadyNotificationEnqueue($pdo, $orderId);
        }
        $pdo->commit();
        return ['order_id' => $orderId,'status' => $to,'changed' => true];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        throw new ShopCheckoutException($label.' selhala bez částečného zápisu.', 0, $exception);
    }
}

/** Records a parcel handed to PPL; the label itself is created in Klient PPL. */
function shopOrderAdminDispatchPpl(PDO $pdo, int $orderId, int $actorTrainerId, string $trackingNumber, string $reason, bool
     $confirmed): array
{
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, 'Předání PPL');
    $trackingNumber = trim($trackingNumber);
    if (preg_match('/^[A-Za-z0-9-]{6,64}$/D', $trackingNumber) !== 1) {
        throw new InvalidArgumentException('Zadejte platné číslo zásilky PPL.');
    }
    $pdo->beginTransaction();
    try {
        shopFulfillmentLockFinance($pdo);
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$order) {
            throw new ShopCheckoutException('Objednávka nebyla nalezena.');
        }
        if (($order['fulfillment_method'] ?? '') !== 'ppl_box') {
            throw new ShopCheckoutException('Objednávka není určena k doručení PPL.');
        }
        if ($order['status'] === 'completed' && (string)($order['ppl_tracking_number'] ?? '') === $trackingNumber) {
            $pdo->commit();
            return ['order_id' => $orderId,'status' => 'completed','changed' => false];
        }
        if ($order['status'] !== 'ready' || $order['payment_status'] !== 'paid') {
            throw new ShopCheckoutException('PPL lze předat až po zaplacení a přípravě objednávky.');
        }
        $payment = $pdo->prepare("SELECT status FROM payments WHERE payable_type='shop_order' AND payable_id=?");
        $payment->execute([$orderId]);
        if ($payment->fetchColumn() !== 'paid') {
            throw new ShopCheckoutException('Platba objednávky není potvrzena.');
        }
        shopFulfillmentDispatchManagedInTransaction($pdo, $order, $actorTrainerId, 'PPL', $reason, 'ppl:'.$orderId);
        $pdo->prepare('UPDATE shop_orders SET '
            . ('status=\'completed\',completed_at=CURRENT_TIMESTAMP,ppl_dispatched_at=CURRENT_TIMESTAMP,ppl_tracking_n'
 . 'umber=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'))->execute([$trackingNumber,
            $orderId]);
        $pdo->prepare('INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) VALUES '
            . '(?,\'trainer\',?,\'dispatch_ppl\',\'ready\',\'completed\',?)')->execute([$orderId,
            $actorTrainerId,
            $reason.
            ' | PPL '.
            $trackingNumber]);
        shopPplDispatchedNotificationEnqueue($pdo, $orderId);
        $pdo->commit();
        return ['order_id' => $orderId,'status' => 'completed','changed' => true];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($error instanceof InvalidArgumentException || $error instanceof ShopCheckoutException) {
            throw $error;
        }throw new ShopCheckoutException('Předání PPL selhalo bez částečného zápisu.', 0, $error);
    }
}

/** Stores Packeta Client label details before a real Z-BOX deposit. The consign code is admin-only and temporary. */
function shopOrderAdminPreparePacketa(
    PDO $pdo,
    int $orderId,
    int $actorTrainerId,
    string $trackingNumber,
    string $consignmentCode,
    string $reason,
    bool $confirmed,
    bool $replacePrevious = false
): array {
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, 'Příprava zásilky Zásilkovny')
    ;
    $trackingNumber = strtoupper(trim($trackingNumber));
    $consignmentCode = trim($consignmentCode);
    if (preg_match('/^Z[0-9]{10}$/D', $trackingNumber) !== 1) {
        throw new InvalidArgumentException('Zadejte čárový kód zásilky ve formátu Z a 10 číslic.');
    }
    if (preg_match('/^[0-9]{9}$/D', $consignmentCode) !== 1) {
        throw new InvalidArgumentException('Podací kód Z-BOXu musí mít přesně 9 číslic.');
    }
    if (str_contains($reason, $consignmentCode)) {
        throw new InvalidArgumentException('Podací kód nepište do poznámky; ukládá se odděleně a po podání se smaže.');
    }
    $pdo->beginTransaction();
    try {
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$order) {
            throw new ShopCheckoutException('Objednávka nebyla nalezena.');
        }
        if (($order['fulfillment_method'] ?? '') !== 'packeta_zbox') {
            throw new ShopCheckoutException('Objednávka není určena pro Zásilkovnu.');
        }
        if ($order['status'] !== 'ready' || $order['payment_status'] !== 'paid') {
            throw new ShopCheckoutException('Zásilku lze připravit až po zaplacení a zabalení objednávky.');
        }
        $payment = $pdo->prepare("SELECT status FROM payments WHERE payable_type='shop_order' AND payable_id=?");
        $payment->execute([$orderId]);
        if ($payment->fetchColumn() !== 'paid') {
            throw new ShopCheckoutException('Platba objednávky není potvrzena.');
        }
        $previousTracking = trim((string)($order['packeta_tracking_number'] ?? ''));
        $previousCode = trim((string)($order['packeta_consignment_code'] ?? ''));
        if ($previousCode !== '' && str_contains($reason, $previousCode)) {
            throw new InvalidArgumentException('Podací kód nepište do poznámky.');
        }
        $hasPrevious = $previousTracking !== '' || trim((string)($order['packeta_consignment_code'] ?? '')) !== '';
        if ($hasPrevious && !$replacePrevious) {
            throw new ShopCheckoutException('Zásilka už má podací údaje. Pro opravu použijte opravu údajů štítku.');
        }
        // Low-volume manual operation: serialize label assignment across orders.
        $settingsSql = 'SELECT id FROM shop_packeta_settings WHERE id=1';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $settingsSql .= ' FOR UPDATE';
        }
        if (!$pdo->query($settingsSql)->fetchColumn()) {
            throw new ShopCheckoutException('Nastavení Zásilkovny není připravené.');
        }
        // A current read must see assignments committed while waiting for the settings lock.
        $duplicateSql = 'SELECT id FROM shop_orders WHERE packeta_tracking_number=? AND id<>? LIMIT 1';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $duplicateSql .= ' FOR UPDATE';
        }
        $duplicate = $pdo->prepare($duplicateSql);
        $duplicate->execute([$trackingNumber,$orderId]);
        if ($duplicate->fetchColumn()) {
            throw new ShopCheckoutException('Toto číslo zásilky je již u jiné objednávky. Zkontrolujte štítek.');
        }
        $pdo->prepare(
            ('UPDATE shop_orders SET packeta_tracking_number=?,packeta_consignment_code=?,' .
    'updated_at=CURRENT_TIMESTAMP WHERE id=?')
        )
    ->execute([$trackingNumber,$consignmentCode,$orderId]);
        $eventAction = $hasPrevious ? 'correct_packeta' : 'prepare_packeta';
        $eventNote = $reason.' | Zásilkovna '.$trackingNumber.($hasPrevious ? ' | Oprava po kontrole v Klientu; původní číslo '
    .$previousTracking :
    '');
        $pdo->prepare("INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) VALUES "
            . "(?,'trainer',?,?,'ready','ready',?)")->execute([$orderId,
            $actorTrainerId,
            $eventAction,
            $eventNote]);
        $pdo->commit();
        return ['order_id' => $orderId,'status' => 'ready','changed' => true];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($error instanceof InvalidArgumentException || $error instanceof ShopCheckoutException) {
            throw $error;
        }throw new ShopCheckoutException('Příprava zásilky Zásilkovny selhala bez částečného zápisu.', 0, $error);
    }
}

/** Completes a Packeta order only after the operator confirms the parcel was physically deposited. */
function shopOrderAdminDepositPacketa(PDO $pdo, int $orderId, int $actorTrainerId, string $reason, bool $confirmed): array
{
    $reason = shopOrderAdminValidateAction($orderId, $actorTrainerId, $reason, $confirmed, 'Podání zásilky do Z-BOXu');
    $pdo->beginTransaction();
    try {
        shopFulfillmentLockFinance($pdo);
        $order = shopOrderAdminLockOrder($pdo, $orderId);
        if (!$order) {
            throw new ShopCheckoutException('Objednávka nebyla nalezena.');
        }
        if (($order['fulfillment_method'] ?? '') !== 'packeta_zbox') {
            throw new ShopCheckoutException('Objednávka není určena pro Zásilkovnu.');
        }
        if ($order['status'] === 'completed' && $order['packeta_deposited_at'] !== null) {
            $pdo->commit();
            return ['order_id' => $orderId,'status' => 'completed','changed' => false];
        }
        if ($order['status'] !== 'ready' ||
             $order['payment_status'] !== 'paid' ||
             !preg_match(
                 '/^Z[0-9]{10}$/D',
                 (string)($order['packeta_tracking_number'] ?? '')
             ) ||
             !preg_match(
                 '/^[0-9]{9}$/D',
                 (string)($order['packeta_consignment_code'] ?? '')
             )) {
            throw new ShopCheckoutException(
                'Zásilku lze potvrdit až po zaplacení, zabalení a uložení platných údajů ze Zásilkovny.'
            );
        }
        if (str_contains($reason, (string)$order['packeta_consignment_code'])) {
            throw new InvalidArgumentException(
                'Podací kód nepište do poznámky; ukládá se odděleně a po podání se smaže.'
            );
        }
        $payment = $pdo->prepare("SELECT status FROM payments WHERE payable_type='shop_order' AND payable_id=?");
        $payment->execute([$orderId]);
        if ($payment->fetchColumn() !== 'paid') {
            throw new ShopCheckoutException('Platba objednávky není potvrzena.');
        }
        shopFulfillmentDispatchManagedInTransaction($pdo, $order, $actorTrainerId, 'Zásilkovna', $reason, 'packeta:'
    .$orderId);
        $pdo->prepare("UPDATE shop_orders SET "
            . ('status=\'completed\',completed_at=CURRENT_TIMESTAMP,packeta_deposited_at=CURRENT_TIMESTAMP,packeta_con'
 . 'signment_code=NULL,updated_at=CURRENT_TIMESTAMP WHERE id=?'))->execute([$orderId]);
        $pdo->prepare("INSERT INTO shop_order_events(order_id,actor_type,actor_id,action,from_status,to_status,note) VALUES "
            . "(?,'trainer',?,'deposit_packeta','ready','completed',?)")->execute([$orderId,
            $actorTrainerId,
            $reason.
            ' | Zásilkovna '.
            (string)$order['packeta_tracking_number']]);
        shopPacketaDispatchedNotificationEnqueue($pdo, $orderId);
        $pdo->commit();
        return ['order_id' => $orderId,'status' => 'completed','changed' => true];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }if ($error instanceof InvalidArgumentException || $error instanceof ShopCheckoutException) {
            throw $error;
        }throw new ShopCheckoutException('Podání zásilky do Z-BOXu selhalo bez částečného zápisu.', 0, $error);
    }
}

/** @return array<string,mixed>|false */
function shopOrderAdminLockOrder(PDO $pdo, int $orderId): array|false
{
    $sql = 'SELECT * FROM shop_orders WHERE id=?';
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$orderId]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

function shopOrderAdminValidateAction(int $orderId, int $actorTrainerId, string $reason, bool $confirmed, string $label): string
{
    $reason = trim($reason);
    if ($orderId < 1 || $actorTrainerId < 1 || $reason === '' || !$confirmed) {
        throw new InvalidArgumentException($label.' vyžaduje objednávku, administrátora, poznámku a výslovné potvrzení.')
        ;
    }
    if (mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Poznámka smí mít nejvýše 1000 znaků.');
    }
    return $reason;
}

function shopOrderAdminRestock(PDO $pdo, int $orderId): int
{
    $managedCount = 0;
    $managed = $pdo->prepare('SELECT id,variant_id FROM shop_order_items WHERE order_id=? ORDER BY variant_id,id');
    $managed->execute([$orderId]);
    foreach ($managed->fetchAll(PDO::FETCH_ASSOC) as $line) {
        if (!shopInventoryManaged($pdo, (int)$line['variant_id'])) {
            continue;
        }
        $reservation = shopInventoryReservation($pdo, (int)$line['id']);
        if (!$reservation) {
            throw new ShopCheckoutException('Sledovaná položka nemá doloženou rezervaci. Vyžaduje opravu evidence.');
        }
        if ((int)$reservation['remaining_quantity'] > 0) {
            shopInventoryReleaseInTransaction(
                $pdo,
                (int)$line['id'],
                'cancel:'.$line['id'],
                null,
                'Uvolnění nevydané rezervace objednávky'
            );
            $managedCount++;
        }
    }
    $sql = "SELECT oi.id AS order_item_id,oi.variant_id,oi.quantity FROM shop_order_items oi "
        ."JOIN shop_inventory_movements reserve ON reserve.order_item_id=oi.id AND reserve.movement_type='reserve' "
        ."WHERE oi.order_id=? ORDER BY oi.id";
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$orderId]);
    $items = $statement->fetchAll(PDO::FETCH_ASSOC);
    $count = 0;
    foreach ($items as $item) {
        if (shopInventoryManaged($pdo, (int)$item['variant_id'])) {
            continue;
        }
        $restock = $pdo->prepare(
            "SELECT id FROM shop_inventory_movements WHERE order_item_id=? AND movement_type='restock'"
        );
        $restock->execute([(int)$item['order_item_id']]);
        if ($restock->fetchColumn() !== false) {
            continue;
        }
        $variantSql = 'SELECT stock_quantity_decimal FROM shop_variants WHERE id=?';
        if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $variantSql .= ' FOR UPDATE';
        }
        $variant = $pdo->prepare($variantSql);
        $variant->execute([(int)$item['variant_id']]);
        if ($variant->fetchColumn() === false) {
            throw new ShopCheckoutException('Skladová varianta stornované položky nebyla nalezena.');
        }
        $update = $pdo->prepare(('UPDATE shop_variants SET stock_quantity_decimal=stock_quantity_decimal+?,' .
    'updated_at=CURRENT_TIMESTAMP WHERE id=? AND ')
            . 'stock_quantity_decimal IS NOT NULL');
        $update->execute([(int)$item['quantity'],(int)$item['variant_id']]);
        if ($update->rowCount() !== 1) {
            throw new ShopCheckoutException('Sklad stornované položky není spravovaný nebo jej nelze vrátit.');
        }
        $stock = $pdo->prepare('SELECT stock_quantity_decimal FROM shop_variants WHERE id=?');
        $stock->execute([(int)$item['variant_id']]);
        $pdo->prepare('INSERT INTO '
            . ('shop_inventory_movements(variant_id,order_id,order_item_id,movement_type,' .
    'quantity_delta_decimal,stock_after_decimal) ')
            . 'VALUES (?,?,?,\'restock\',?,?)')
            ->execute([(int)$item['variant_id'],$orderId,(int)$item['order_item_id'],(string)(int)$item['quantity']
    ,(string)$stock->fetchColumn()]);
        $count++;
    }
    return $count + $managedCount;
}

/** @return array<string,mixed> */
function shopCartLockActive(PDO $pdo, int $accountId): array
{
    shopCartGetOrCreate($pdo, $accountId);
    $sql = "SELECT * FROM shop_carts WHERE active_account_id=? AND status='active'";
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$accountId]);
    $cart = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$cart) {
        throw new ShopCheckoutException('Aktivní košík nebyl nalezen.');
    }return $cart;
}

/** @return array<string,mixed>|false */
function shopCheckoutLockVariant(PDO $pdo, int $variantId): array|false
{
    $paymentPolicy = shopPaymentPolicyProductSelect($pdo, 'p');
    $deliveryMode = shopCheckoutColumnExists($pdo, 'shop_products', 'delivery_mode') ? 'p.delivery_mode' : "'pickup_only'"
    ;
    $sql = 'SELECT v.*,p.offer_type,'.
        shopPacketaProductSelect($pdo).
        ' AS packeta_shipping_enabled,'.
        $deliveryMode.
        ' AS delivery_mode,'.
        $paymentPolicy.
        (' AS payment_method_policy,p.catalog_status AS product_status,pub.status AS publication_status,' .
    'pub.public_name FROM ')
        . ('shop_variants v JOIN shop_products p ON p.id=v.product_id JOIN shop_product_publications pub ' .
    'ON pub.product_id=p.id ')
        . 'WHERE v.id=?';
    if ((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$variantId]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

/** @param array<string,mixed> $variant */
function shopCheckoutVariantIsSaleable(
    array $variant,
    ?PDO $pdo = null,
    ?DateTimeImmutable $now = null,
    bool $lockProgramOffer = false
): bool {
    if ($pdo !== null && monthlyMembershipTariffForVariant($pdo, (int)($variant['variant_id'] ?? $variant['id'] ?? 0)) !==
     null) {
        return false;
    }
    $structurallySaleable = shopVariantIsStructurallySaleable($variant);
    if (!$structurallySaleable) {
        return false;
    }
    if (($variant['offer_type'] ?? null) === 'goods') {
        if ($pdo !== null && shopInventoryTable($pdo) && ($variant['stock_quantity_decimal'] ?? null) === null) {
            return false;
        }
        return true;
    }
    if (($variant['offer_type'] ?? null) !== 'program' || $pdo === null) {
        return false;
    }
    $variantId = (int)($variant['variant_id'] ?? $variant['id'] ?? 0);
    return $variantId > 0 && clubProgramVariantSaleState($pdo, $variantId, $now, $lockProgramOffer)['saleable'];
}
