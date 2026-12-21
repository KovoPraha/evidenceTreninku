<?php
declare(strict_types=1);
require_once __DIR__.'/includes/init.php';
require_once __DIR__.'/csrf_helper.php';
require_once __DIR__.'/includes/shop_checkout.php';
staffRequireActivePosition('order_operator');
function fulfillmentH(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !array_key_exists('order_id', $_GET)) {
    require_once __DIR__.'/includes/ui_shell.php';
    header('Cache-Control: no-store, private');
    ?>
    <!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Položkové výdeje</title><?php appUiAssets(); ?></head>
    <body class="bg-light"><?php include __DIR__.'/hlavicka.php'; ?><main class="container py-4">
        <h1>Položkové výdeje</h1>
        <p>Nejprve vyberte objednávku. V jejím přehledu otevřete odkaz „Položkový výdej a doručení“.</p>
        <p>U vybrané objednávky uvidíte jednotlivé položky, zbývající rezervace a historii předání.</p>
        <a class="btn btn-primary" href="eshop_orders_admin.php">Vybrat objednávku</a>
    </main></body></html>
    <?php
    exit;
}
$backFilters = http_build_query(['q' => mb_substr((string)($_GET['q'] ?? ''), 0, 100),'strana' => max(1, (int)($_GET['strana'] ?? 1)),'scope' => ($_GET['scope'] ?? '') === 'open' ? 'open' : 'all']);
$orderId = (int)($_GET['order_id'] ?? $_POST['order_id'] ?? 0);
$error = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
            throw new InvalidArgumentException('Formulář vypršel.');
        }if (($_POST['confirmed'] ?? '') !== '1') {
            throw new InvalidArgumentException('Potvrďte skutečné předání nebo ověřený stav zásilky.');
        }
        $actor = (int)$_SESSION['trener_id'];
        $recipient = (string)($_POST['recipient'] ?? '');
        $date = str_replace('T', ' ', (string)($_POST['occurred_at'] ?? ''));
        if (strlen($date) === 16) {
            $date .= ':00';
        }$reason = (string)($_POST['reason'] ?? '');
        $key = (string)($_POST['request_key'] ?? '');
        if (($_POST['action'] ?? '') === 'issue') {
            $result = shopFulfillmentIssue($pdo, $orderId, (array)($_POST['quantity'] ?? []), $actor, $recipient, $date, $reason, $key);
        } elseif (($_POST['action'] ?? '') === 'release') {
            $result = shopFulfillmentReleaseRemainder($pdo, $orderId, (int)($_POST['order_item_id'] ?? 0), (int)($_POST['correction_id'] ?? 0), $actor, $reason, $key);
        } elseif (($_POST['action'] ?? '') === 'delivery') {
            $result = shopFulfillmentDeliveryRecord($pdo, $orderId, (string)($_POST['delivery_status'] ?? ''), $actor, $recipient, $date, $reason, $key);
        } else {
            throw new InvalidArgumentException('Neznámá operace.');
        }
        $_SESSION['fulfillment_message'] = $result['changed'] ? 'Záznam je uložen. Peněžní vratka a návrat zboží na sklad se řeší samostatně.' : 'Tento úkon už byl zaznamenán; nevznikla další změna.';
        header('Location: eshop_fulfillment_admin.php?order_id='.$orderId.'&'.$backFilters, true, 303);
        exit;
    } catch (Throwable $e) {
        $error = $e instanceof PDOException ? 'Databázová operace selhala bez částečného zápisu.' : $e->getMessage();
    }
}
$message = (string)($_SESSION['fulfillment_message'] ?? '');
unset($_SESSION['fulfillment_message']);
$s = $pdo->prepare('SELECT * FROM shop_orders WHERE id=?');
$s->execute([$orderId]);
$order = $s->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    http_response_code(404);
    exit('Objednávka nebyla nalezena.');
}
$s = $pdo->prepare('SELECT oi.*,p.offer_type FROM shop_order_items oi JOIN shop_products p ON p.id=oi.product_id WHERE oi.order_id=? ORDER BY oi.id');
$s->execute([$orderId]);
$items = $s->fetchAll(PDO::FETCH_ASSOC);
$s = $pdo->prepare('SELECT f.*,i.order_item_id,i.variant_id,i.quantity,i.inventory_movement_id,oi.sku_snapshot FROM shop_fulfillments f JOIN shop_fulfillment_items i' .
' ON i.fulfillment_id=f.id JOIN shop_order_items oi ON oi.id=i.order_item_id WHERE f.order_id=? ORDER BY f.id,i.id');
$s->execute([$orderId]);
$history = $s->fetchAll(PDO::FETCH_ASSOC);
$s = $pdo->prepare('SELECT * FROM shop_delivery_events WHERE order_id=? ORDER BY id');
$s->execute([$orderId]);
$delivery = $s->fetchAll(PDO::FETCH_ASSOC);
$s = $pdo->prepare("SELECT * FROM shop_stock_movements WHERE order_id=? AND kind='release' ORDER BY id");
$s->execute([$orderId]);
$released = $s->fetchAll(PDO::FETCH_ASSOC);
$resolution = shopFulfillmentResolution($pdo, $orderId);
$resolutionLabel = shopFulfillmentResolutionLabel($resolution);
$carrier = in_array($order['fulfillment_method'], ['ppl_box','packeta_zbox'], true);
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Předání zboží</title><?php require_once __DIR__.'/includes/ui_shell.php';
appUiAssets();?><style nonce="<?=fulfillmentH(app_csp_nonce())?>">@media print{nav,form,.no-print{display:none!important}body{background:white!important}}</style><?php
?></head><body class="bg-light"><?php include __DIR__.'/hlavicka.php';?><main class="container py-4"><a class="no-print"
 href="eshop_orders_admin.php?<?= fulfillmentH($backFilters) ?>#order-<?= $orderId ?>">Zpět na výběr objednávek</a><?php
?><h1>Předání zboží <?=fulfillmentH($order['public_code'])?></h1><p>Kupující: <?=fulfillmentH($order['customer_name_snapshot'])
?> · Platba: <?=fulfillmentH($order['payment_status'])?> · Objednávka: <?=fulfillmentH(shopOrderSystemStatusLabel($order))?></p><?php if ($resolutionLabel !== ''):?><p
 class="alert alert-success"><strong><?=fulfillmentH($resolutionLabel)?></strong></p><?php endif;?><p class="no-print"><a
 href="eshop_orders_admin.php?q=<?=urlencode($order['public_code'])?>">Objednávka a platba</a> · <a href="shop_returns_admin.php?order_id=<?=$orderId
?>">Vratka / reklamace</a> · <a href="accounting_documents_admin.php?source_type=order&amp;source_id=<?=$orderId?>">Účetní doklady</a> · <button
 class="btn btn-sm btn-outline-secondary" id="print-handoff">Vytisknout předávací podklad</button></p>
<?php foreach ([$error => 'danger',$message => 'success'] as $text => $style):if ($text !== ''):?><div class="alert alert-<?=$style?>"><?=fulfillmentH($text)?></div><?php endif;endforeach;?>
<?php if ($carrier):?><div class="alert alert-info">Výdej celé zásilky zaznamenejte v objednávce při fyzickém předání dopravci. Předání dopravci není potvrzení <?php
    ?>doručení zákazníkovi. Ztráta ani nevyzvednutí automaticky nevrátí zboží na sklad.</div><?php endif;?>
<form method="post" class="card card-body"><?=csrf_field()?><input type="hidden" name="action" value="issue"><input type="hidden" name="order_id"
 value="<?=$orderId?>"><input type="hidden" name="request_key" value="<?=fulfillmentH($_POST['request_key'] ?? bin2hex(random_bytes(16)))?>"><h2
 class="h5">Položky a zbývající rezervace</h2><table class="table"><thead><tr><th>Položka</th><th>Objednáno</th><th>Vydáno</th><th>Zbývá</th><?php
?><th>Nevydáno / uvolněno</th><th>Předat nyní</th></tr></thead><tbody>
<?php foreach ($items as $item):$managed = $item['offer_type'] === 'goods' && shopInventoryManaged($pdo, (int)$item['variant_id']);
    $r = $managed ? shopInventoryReservation($pdo, (int)$item['id']) : null;?><tr><td><?=fulfillmentH($item['product_name_snapshot'].' · '.$item['sku_snapshot'])
    ?><?php if (!$managed):?><div class="text-muted"><?=$item['offer_type'] === 'goods' ? 'Neověřený původní sklad; nutný převod' : 'Služba – bez skladového výdeje'?><?php
        ?></div><?php endif;?></td><td><?=(int)$item['quantity']?></td><td><?=$r ? (int)$r['issued_quantity'] : '—'?></td><td><?=$r ? (int)$r['remaining_quantity'] : '—'?></td><?php
    ?><td><?=$r ? (int)$r['released_quantity'] : '—'?></td><td><?php if (!$carrier && $r && (int)$r['remaining_quantity'] > 0 && $order['payment_status'] === 'paid' &&
    in_array($order['status'], ['processing','ready'], true)):?><input class="form-control" type="number" min="0" max="<?=(int)$r['remaining_quantity']?>"
 name="quantity[<?=(int)$item['id']?>]" value="0"><?php endif;?></td></tr><?php endforeach;?></tbody></table>
<?php if (!$carrier && $order['payment_status'] === 'paid' && in_array($order['status'], ['processing','ready'], true)):?><label>Přebírající<input class="form-control"
 name="recipient" maxlength="200" required value="<?=fulfillmentH($_POST['recipient'] ?? $order['customer_name_snapshot'])?>"></label><label>Skutečný čas<input
 class="form-control" type="datetime-local" name="occurred_at" required value="<?=date('Y-m-d\TH:i')?>"></label><label>Poznámka / důkaz předání<input
 class="form-control" name="reason" maxlength="1000" required></label><label><input type="checkbox" name="confirmed"
 value="1" required> Uvedené kusy byly skutečně předány.</label><button class="btn btn-primary mt-2">Zapsat položkový výdej</button><?php endif;?></form>
<?php if ($order['payment_status'] === 'paid' && in_array($order['status'], ['processing','ready'], true)):?><details class="card card-body mt-3"><?php
    ?><summary>Vypořádat nevydaný zbytek podle opravného dokladu</summary><p>Hospodář nejprve vystaví opravný doklad s množstvím zrušených kusů. Tento krok uvolní <?php
    ?>rezervaci, fyzické kusy zůstávají ve skladu. Peníze musí hospodář vrátit samostatně.</p><form method="post"><?=csrf_field()?><input type="hidden" name="action"
 value="release"><input type="hidden" name="order_id" value="<?=$orderId?>"><input type="hidden" name="request_key" value="<?=bin2hex(random_bytes(16))?>"><?php
    ?><label>Položka<select class="form-select" name="order_item_id" required><?php foreach ($items as $item):if ($item['offer_type'] !== 'goods' ||
    !shopInventoryManaged($pdo, (int)$item['variant_id'])) {
        continue;
    }$r = shopInventoryReservation($pdo, (int)$item['id']);
        if (!$r || (int)$r['remaining_quantity'] < 1) {
            continue;
        }?><option value="<?=(int)$item['id']?>"><?=fulfillmentH($item['sku_snapshot'])?> · nevydáno <?=(int)$r['remaining_quantity']?> ks</option><?php endforeach;?><?php
    ?></select></label><label>ID vydaného opravného dokladu<input class="form-control" name="correction_id" type="number" min="1" required></label><label>Důvod<input
 class="form-control" name="reason" maxlength="1000" required></label><label><input type="checkbox" name="confirmed"
 value="1" required> Zbytek nebyl předán a oprava odpovídá zrušeným kusům.</label><button class="btn btn-outline-danger mt-2">Uvolnit doložený nevydaný zbytek</button><?php
    ?></form></details><?php endif;?>
<?php if ($carrier && (!empty($order['ppl_dispatched_at']) || !empty($order['packeta_deposited_at']))):?><form method="post"
 class="card card-body mt-3"><?=csrf_field()?><input type="hidden" name="action" value="delivery"><input type="hidden" name="order_id" value="<?=$orderId?>"><input
 type="hidden" name="request_key" value="<?=bin2hex(random_bytes(16))?>"><h2 class="h5">Ověřený výsledek doručení</h2><select class="form-select"
 name="delivery_status"><option value="delivered">Převzato zákazníkem</option><option value="undelivered">Nedoručeno / nevyzvednuto</option><option
 value="lost">Ztraceno</option><option value="damaged">Poškozeno</option></select><label>Příjemce nebo ověřený kontakt<input class="form-control" name="recipient"
 maxlength="200" required></label><label>Skutečný čas<input class="form-control" type="datetime-local" name="occurred_at" value="<?=date('Y-m-d\TH:i')?>" required><?php
        ?></label><label>Zdroj ověření a další postup<input class="form-control" name="reason" maxlength="1000" required></label><label><input type="checkbox" name="confirmed"
 value="1" required> Stav jsem ověřil/a. Tento záznam nepřijímá zboží zpět na sklad.</label><button class="btn btn-outline-primary mt-2">Zaznamenat výsledek</button></form><?php endif;?>
<h2 class="h4 mt-4">Předávací podklad</h2><table class="table"><thead><tr><th>Výdej</th><th>Čas</th><th>SKU / kusy</th><th>Přebírající</th><th>Pracovník</th><?php
?><th>Poznámka</th></tr></thead><tbody><?php foreach ($history as $line):?><tr><td>#<?=(int)$line['id']?> · <?=fulfillmentH($line['channel'])?><br><a class="no-print"
 href="shop_stock_document.php?id=<?=(int)$line['inventory_movement_id']?>">Archivovaná výdejka PDF</a></td><td><?=fulfillmentH($line['occurred_at'])?></td><?php
    ?><td><?=fulfillmentH($line['sku_snapshot'])?> × <?=(int)$line['quantity']?></td><td><?=fulfillmentH($line['recipient'])?></td><td>#<?=(int)$line['actor_trainer_id']?><?php
    ?></td><td><?=fulfillmentH($line['reason'])?></td></tr><?php endforeach;?></tbody></table><h2 class="h5">Uvolněné nevydané kusy</h2>
<?php foreach ($released as $line):$meta = json_decode($line['meta_json'], true);?><p><?=fulfillmentH($line['recorded_at'].' · '.(-(int)$line['reserved_delta']).' ks · '.$line['reason'])?><?php
if (isset($meta['correction_document_id'])):?> · opravný doklad #<?=(int)$meta['correction_document_id']?><?php endif;?></p><?php endforeach;?><h2
 class="h5">Historie doručení</h2><?php foreach ($delivery as $line):?><?php
     ?><p><?=fulfillmentH($line['occurred_at'].' · '.$line['status'].' · '.$line['recipient'].' · '.$line['reason'])?></p><?php endforeach;?></main><script
 nonce="<?=fulfillmentH(app_csp_nonce())?>">document.getElementById("print-handoff").addEventListener("click",function(){window.print();});</script></body></html>
