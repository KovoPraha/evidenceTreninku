<?php
declare(strict_types=1);

require_once __DIR__.'/includes/init.php';
require_once __DIR__.'/csrf_helper.php';
require_once __DIR__.'/includes/shop_checkout.php';

if (!isset($_SESSION['trener_id']) || !roleAtLeast('admin')) {
    header('Location: login.php');
    exit;
}

function orderAdminH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function orderAdminMoney(int $minor, string $currency): string
{
    return number_format($minor / 100, 2, ',', ' ').' '.orderAdminH($currency);
}
function orderAdminStatusLabel(string $status): string
{
    return ['placed' => 'Vytvořená objednávka','processing' => 'Připravuje se','ready' => 'Připraveno','completed' => 'Vydáno','cancelled' => 'Stornováno'][$status] ?? $status;
}
function orderAdminPaymentLabel(string $status): string
{
    return ['pending' => 'Čeká','paid' => 'Zaplaceno','cancelled' => 'Zrušeno','refund_required' => 'Čeká na vrácení hospodářem','refunded' => 'Vráceno'][$status] ?? $status;
}
function orderAdminActionLabel(?string $action): string
{
    return ['place' => 'Objednávka vytvořena','checkout_created' => 'Objednávka vytvořena','confirm_bank_payment' => 'Bankovní platba potvrzena',
'confirm_cash_payment' => 'Hotovost přijata','mark_ready' => 'Příprava dokončena','complete_pickup' => 'Osobní výdej potvrzen','dispatch_ppl' => 'Zásilka předána PPL',
'prepare_packeta' => 'Údaje štítku Zásilkovny uloženy','correct_packeta' => 'Údaje štítku Zásilkovny opraveny','deposit_packeta' => 'Zásilka podána do Z-BOXu',
'cancel' => 'Objednávka stornována','confirm_refund' => 'Vrácení platby potvrzeno','expire' => 'Nezaplacená objednávka expirována',
'set_customer_status' => 'Zákaznický stav změněn'][$action ?? ''] ?? 'Záznam změny';
}

$scope = ($_GET['scope'] ?? '') === 'open' ? 'open' : 'all';
$page = max(1, (int)($_GET['strana'] ?? 1));
$query = trim((string)($_GET['q'] ?? ''));
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku.';
    } else {
        try {
            $action = (string)($_POST['action'] ?? '');
            $actor = (int)$_SESSION['trener_id'];
            $reason = (string)($_POST['reason'] ?? '');
            $confirmed = ($_POST['confirm_action'] ?? '') === '1';
            if ($action === 'customer_status') {
                $result = shopOrderCustomerStatusAssign($pdo, (int)($_POST['order_id'] ?? 0), (int)($_POST['customer_status_id'] ?? 0), $actor, 'Ruční změna zákaznického stavu v administraci.');
                $message = $result['changed'] ? ($result['notification_id'] !== null ? 'Stav změněn; e-mail je ve frontě.' : 'Stav změněn bez e-mailu.') :
'Stav se nezměnil; e-mail se znovu nezařadil.';
            } elseif ($action === 'cancel') {
                $result = shopOrderAdminCancel($pdo, (int)($_POST['order_id'] ?? 0), $actor, $reason, $confirmed, ($_POST['packeta_cancelled'] ?? '') === '1');
                if (!$result['changed']) {
                    $message = 'Objednávka už byla stornována.';
                } elseif ($result['payment_status'] === 'refund_required') {
                    $message = 'Objednávka byla stornována a sklad vrácen. Přijatou platbu je nutné samostatně vrátit zákazníkovi.';
                } else {
                    $message = 'Objednávka byla stornována, platební předpis zrušen a sklad vrácen.';
                }
            } elseif ($action === 'ready') {
                $result = shopOrderAdminMarkReady($pdo, (int)($_POST['order_id'] ?? 0), $actor, $reason, $confirmed);
                $message = $result['changed'] ? 'Objednávka je připravena k předání.' : 'Objednávka už je připravena.';
            } elseif ($action === 'complete') {
                $result = shopOrderAdminCompletePickup($pdo, (int)($_POST['order_id'] ?? 0), $actor, $reason, $confirmed);
                $message = $result['changed'] ? 'Výdej byl potvrzen a objednávka dokončena.' : 'Objednávka už byla vydána.';
            } elseif ($action === 'dispatch_ppl') {
                $result = shopOrderAdminDispatchPpl($pdo, (int)($_POST['order_id'] ?? 0), $actor, (string)($_POST['tracking_number'] ?? ''), $reason, $confirmed);
                $message = $result['changed'] ? 'Předání PPL je zaznamenáno a číslo zásilky je viditelné zákazníkovi.' : 'Předání PPL již bylo zaznamenáno.';
            } elseif (in_array($action, ['prepare_packeta','correct_packeta'], true)) {
                $result = shopOrderAdminPreparePacketa(
                    $pdo,
                    (int)($_POST['order_id'] ?? 0),
                    $actor,
                    (string)($_POST['tracking_number'] ?? ''),
                    (string)($_POST['consignment_code'] ?? ''),
                    $reason,
                    $confirmed,
                    $action === 'correct_packeta'
                );
                $message = 'Štítek byl zaznamenán. Po skutečném vložení zásilky do Z-BOXu potvrďte podání.';
            } elseif ($action === 'deposit_packeta') {
                $result = shopOrderAdminDepositPacketa($pdo, (int)($_POST['order_id'] ?? 0), $actor, $reason, $confirmed);
                $message = $result['changed'] ? 'Podání do Z-BOXu je zaznamenáno a zákazník dostane sledovací údaje.' : 'Podání už bylo zaznamenáno.';
            } else {
                throw new InvalidArgumentException('Neznámá akce objednávky.');
            }
            $_SESSION['flash_order_admin'] = $message;
            $target = 'eshop_orders_admin.php'.'?'.http_build_query(['q' => $query,'scope' => $scope,'strana' => $page]).'#order-'.(int)$result['order_id'];
            header('Location: '.$target, true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log('eshop_orders_admin.php: '.$exception->getMessage());
            $errors[] = 'Databázová operace selhala bez částečného zápisu.';
        } catch (InvalidArgumentException|ShopCheckoutException|ShopOrderCustomerStatusException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}
$success = (string)($_SESSION['flash_order_admin'] ?? '');
unset($_SESSION['flash_order_admin']);
$queue = shopOrderQueue($pdo, $query, $scope, $page);
$orders = $queue['rows'];
$orderItems = shopOrderAdminItemMap($pdo, array_column($orders, 'id'));
$customerStatuses = shopOrderCustomerStatusDefinitions($pdo);
?>
<!doctype html>
<html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Objednávky</title><link
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
 integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"><link
 href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"
 integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous"></head>
<body class="bg-light"><?php include __DIR__.'/hlavicka.php';?>
<main class="container-fluid py-4" style="max-width:1550px">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h4 mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Objednávky</h1><div
 class="small text-muted">Na jednom místě zjistíte, co připravit, vydat nebo stornovat.</div></div><div class="d-flex gap-2"><a href="eshop_ppl_admin.php"
 class="btn btn-outline-primary btn-sm">Doprava PPL</a><a href="eshop_packeta_admin.php" class="btn btn-outline-primary btn-sm">Zásilkovna</a><a
 href="eshop_order_statuses_admin.php" class="btn btn-outline-primary btn-sm">Spravovat stavy a e-maily</a><details class="text-end">
<summary class="btn btn-outline-secondary btn-sm">Pokročilé</summary>
<div class="card card-body position-absolute end-0 mt-2 shadow-sm" style="z-index:10"><a
 href="eshop_order_expiry_admin.php" class="btn btn-sm btn-link text-start">Ruční expirace nezaplacených</a><a href="eshop_notifications_admin.php"
 class="btn btn-sm btn-link text-start">Fronta e-mailů</a></div></details></div></div>
<?php foreach ($errors as $error):?><div class="alert alert-danger"><?=orderAdminH($error)?></div><?php endforeach;?>
<?php if ($success !== ''):?><div class="alert alert-success"><?=orderAdminH($success)?></div><?php endif;?>
<div class="alert alert-info small">Tady řešíte zboží a zákazníka. Skutečný pohyb peněz potvrzuje pozice <strong>Hospodář a platby</strong>; potřebný úkol se jí zobrazí automaticky.</div>
<form method="get" class="card card-body border-0 shadow-sm mb-3" role="search">
<label for="order-search" class="form-label fw-semibold">Najít objednávku</label>
<div class="input-group"><input id="order-search" name="q" class="form-control" value="<?=orderAdminH($query)?>" maxlength="100"
 placeholder="Kód objednávky, zákazník, e-mail nebo variabilní symbol"><button class="btn btn-primary" type="submit">Hledat</button><?php if ($query !== ''):?><a
 class="btn btn-outline-secondary" href="eshop_orders_admin.php">Zrušit filtr</a><?php endif;?></div>
<label class="mt-2"><input type="checkbox" name="scope" value="open" <?=$scope === 'open' ? 'checked' : ''?>> Pouze k vyřízení</label>
</form>
<?=shopQueuePager($queue, $query, $scope)?>
<div class="card border-0 shadow-sm"><div class="table-responsive journey-orders"><table class="table table-sm align-middle mb-0"><thead><tr><th>Objednávka</th><?php
?><th>Zákazník</th><th>Částka / VS</th><th>Stav</th><th>Platba</th><th>Poslední změna</th><th style="min-width:330px">Dostupné akce</th></tr></thead><tbody>
<?php foreach ($orders as $order):?><?php $items = $orderItems[(int)$order['id']] ?? [];
    $isProgramOrder = in_array('program', array_column($items, 'line_type'), true);
    $isPpl = ($order['fulfillment_method'] ?? '') === 'ppl_box';
    $isPacketa = ($order['fulfillment_method'] ?? '') === 'packeta_zbox';
    $fulfillmentAction = shopOrderFulfillmentAction($order, $isProgramOrder);
    $managedOrder = shopFulfillmentHasManagedItems($pdo, (int)$order['id']);
    $issuedQuantity = shopFulfillmentIssuedQuantity($pdo, (int)$order['id']);
    $resolutionLabel = shopFulfillmentResolutionLabel(shopFulfillmentResolution($pdo, (int)$order['id']));
    if ($resolutionLabel !== '') {
        $fulfillmentAction = null;
    }if ($managedOrder && $fulfillmentAction === 'complete') {
        $fulfillmentAction = 'item_issue';
    }?><tr id="order-<?=(int)$order['id']?>">
<td><code><?=orderAdminH($order['public_code'])?></code><div class="small text-muted"><?=orderAdminH($order['created_at'])?></div></td>
<td><?=orderAdminH($order['customer_name_snapshot'])?><div class="small"><?=orderAdminH($order['customer_email_snapshot'])?></div><?php if (($order['checkout_mode'] ??
'account') === 'guest'):?><span class="badge text-bg-light border mt-1">bez registrace</span><?php elseif (($order['checkout_mode'] ?? '') === 'quick_program'):?><span
 class="badge text-bg-primary mt-1">rychlá přihláška</span><?php endif;?></td>
<td><?=orderAdminMoney((int)$order['total_minor'], (string)$order['currency'])?><div><code>VS <?=orderAdminH($order['variable_symbol'])?></code><?php
    ?></div><?php if ($order['coupon_code_snapshot'] !== null):?><div class="small text-success">kupón <?=orderAdminH($order['coupon_code_snapshot'])
        ?> · sleva <?=orderAdminMoney((int)$order['discount_minor'], (string)$order['currency'])?></div><?php endif;?></td>
<td><?php if ($resolutionLabel !== ''):?><div class="alert alert-success p-1 small"><strong><?=orderAdminH($resolutionLabel)?></strong></div><?php else:?><?php
    ?><strong><?=orderAdminH(shopOrderSystemStatusLabel($order))?></strong><?php endif;?><?php if ($isPpl):?><div class="small text-primary">Doručení PPL box</div>
<?php elseif ($isPacketa):?><div class="small text-primary">Doručení Zásilkovna Z-BOX</div><?php endif;?><?php if ($order['customer_status_label'] !== null &&
    in_array($order['status'], ['placed','processing'], true)):?><div class="small text-muted">Zákaznické upřesnění: <?=orderAdminH($order['customer_status_label'])?><?php
        ?></div><?php endif;?><?php if (!$isProgramOrder && $order['ready_at'] !== null):?><div class="small text-muted">Připraveno <?=orderAdminH($order['ready_at'])?><?php
            ?></div><?php endif;?><?php if (!$isProgramOrder && $order['completed_at'] !== null):?><div class="small text-muted"><?=$isPpl ? 'Předáno PPL' : ($isPacketa ?
            'Podáno do Z-BOXu' : 'Vydáno')?> <?=orderAdminH($order['completed_at'])?></div><?php endif;?><?php if ($order['cancelled_at'] !== null):?><div
 class="small text-muted">Storno <?=orderAdminH($order['cancelled_at'])?></div><?php endif;?></td>
<td><span class="badge text-bg-<?=$order['payment_record_status'] === 'paid' ? 'success' : ($order['payment_record_status'] === 'pending' ? 'warning' : 'secondary')
    ?>"><?=$order['payment_record_status'] === 'paid' ? '● ' : ''?><?=orderAdminH(orderAdminPaymentLabel((string)$order['payment_record_status']))?><?php
    ?></span><?php if ($order['payment_record_status'] === 'pending'):?><div class="small text-muted">Čeká na úhradu převodem nebo hotově</div><?php endif;?><div
 class="small"><?=orderAdminH(shopOrderPaymentMethodLabel((string)$order['method']))?></div><?php if ($order['paid_at'] !== null):?><div
 class="small text-muted">Přijato <?=orderAdminH($order['paid_at'])?></div><?php endif;?><?php if ($order['refund_sent_at'] !== null):?><div
 class="small text-muted"><?=orderAdminH($order['refund_sent_at'])?><br>ref. <?=orderAdminH($order['refund_reference'])?></div><?php endif;?></td>
<td class="small" style="max-width:260px"><details><summary>Historie</summary><strong><?=orderAdminH(orderAdminActionLabel($order['last_event_action']))?><?php
    ?></strong><?php if ($order['last_event_actor_id'] !== null):?> · administrátor<?php endif;?><div><?=orderAdminH($order['last_event_note'])?></div><div
 class="text-muted"><?=orderAdminH($order['last_event_at'])?></div></details></td>
<td>
<?php foreach ($items as $line): if ($line['line_type'] === 'velodrome'): ?>
<div class="fw-semibold"><?=orderAdminH($line['line_name'].' · '.$line['starts_at'])?></div>
<?php endif; endforeach;
    if (in_array('catalog', array_column($items, 'line_type'), true)): ?>
<a class="btn btn-sm btn-outline-primary mb-2" href="eshop_fulfillment_admin.php?order_id=<?=(int)$order['id']?>&amp;<?=orderAdminH(http_build_query(['q' => $query,
'scope' => $scope,'strana' => $page]))?>">Položkový výdej a doručení</a><?php endif; ?>
<?php if ($order['payment_record_status'] === 'refund_required'): ?>
<p>Vratka čeká na hospodáře. Samostatně zkontrolujte převzetí zboží a opravný doklad.</p><?php endif; ?>
<?php if (in_array($order['status'], ['placed','processing'], true)):?><form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden"
 name="action" value="customer_status"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><label class="small fw-semibold"
 for="customer-status-<?=(int)$order['id']?>">Zákaznické upřesnění</label><select class="form-select form-select-sm my-1" id="customer-status-<?=(int)$order['id']?>"
 name="customer_status_id"><option value="0" <?=((int)($order['customer_status_id'] ?? 0) === 0 ? 'selected' : '')?>>Bez vlastního upřesnění</option>
<?php foreach ($customerStatuses as $customerStatus):if ((int)$customerStatus['active'] !== 1 && (int)($order['customer_status_id'] ?? 0) !== (int)$customerStatus['id']) {
     continue;
 }?><option value="<?=(int)$customerStatus['id']?>" <?=((int)($order['customer_status_id'] ?? 0) === (int)$customerStatus['id'] ? 'selected' : '')
     ?>><?=orderAdminH($customerStatus['label'])?><?=((int)$customerStatus['active'] !== 1 ? ' · deaktivován' : ((int)$customerStatus['email_enabled'] === 1 ? ' · e-mail' :
     ''))?></option><?php endforeach;?></select><button class="btn btn-sm btn-outline-primary">Uložit stav</button><div
 class="form-text">Při změně na stav s e-mailem se zpráva zařadí do fronty.</div></form><?php endif;?>
<?php if ($fulfillmentAction === 'ready'):?>
<form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="ready"><input type="hidden" name="order_id"
 value="<?=(int)$order['id']?>"><label class="small fw-semibold">Dokončit přípravu</label><input class="form-control form-control-sm my-1" name="reason"
 maxlength="1000" required aria-label="Poznámka k přípravě <?=orderAdminH($order['public_code'])?>" placeholder="Kde a kým bylo připraveno"><label
 class="small d-block"><input type="checkbox" name="confirm_action" value="1" required> Zboží je skutečně připravené</label><button
 class="btn btn-sm btn-outline-primary mt-1">Označit jako připravené</button></form>
<?php elseif ($fulfillmentAction === 'item_issue'):?><div class="alert alert-info small">Připravené kusy vydejte po položkách. <a
 href="eshop_fulfillment_admin.php?order_id=<?=(int)$order['id']?>">Zadat množství a příjemce</a></div>
<?php elseif ($fulfillmentAction === 'complete'):?>
<form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="complete"><input type="hidden" name="order_id"
 value="<?=(int)$order['id']?>"><label class="small fw-semibold">Potvrdit osobní výdej</label><input class="form-control form-control-sm my-1" name="reason"
 maxlength="1000" required aria-label="Poznámka k výdeji <?=orderAdminH($order['public_code'])?>" placeholder="Komu a kým bylo vydáno"><label class="small d-block"><?php
    ?><input type="checkbox" name="confirm_action" value="1" required> Zboží bylo skutečně předáno</label><button class="btn btn-sm btn-outline-success mt-1">Dokončit výdej</button></form>
<?php elseif ($fulfillmentAction === 'dispatch_ppl'):?>
<form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="dispatch_ppl"><input type="hidden" name="order_id"
 value="<?=(int)$order['id']?>"><label class="small fw-semibold" for="tracking-<?=(int)$order['id']?>">Potvrdit předání PPL</label><input
 id="tracking-<?=(int)$order['id']?>" class="form-control form-control-sm my-1" name="tracking_number" maxlength="64" required
 placeholder="Číslo zásilky ze štítku PPL"><input class="form-control form-control-sm my-1" name="reason" maxlength="1000" required
 aria-label="Poznámka k předání <?=orderAdminH($order['public_code'])?>" placeholder="Kdy a komu byla zásilka předána"><label class="small d-block"><input
 type="checkbox" name="confirm_action" value="1" required> Štítek je vytvořen v Klient PPL a zásilka byla předána dopravci</label><button
 class="btn btn-sm btn-outline-success mt-1">Zaznamenat předání</button></form>
<?php elseif ($fulfillmentAction === 'prepare_packeta'):?><form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action"
 value="prepare_packeta"><input type="hidden" name="order_id" value="<?=(int)$order['id']?>"><strong class="small">Připravit zásilku v Klientu Zásilkovny</strong><input
 class="form-control form-control-sm my-1" name="tracking_number" maxlength="11" required pattern="Z[0-9]{10}" placeholder="Čárový kód Z1234567890"><input
 class="form-control form-control-sm my-1" name="consignment_code" maxlength="9" minlength="9" required pattern="[0-9]{9}" inputmode="numeric"
 placeholder="9místný podací kód Z-BOXu"><input class="form-control form-control-sm my-1" name="reason" maxlength="1000" required placeholder="Poznámka k přípravě"><?php
    ?><label class="small d-block"><input type="checkbox" name="confirm_action" value="1" required> Štítek je vytvořen a kód odpovídá této zásilce</label><button
 class="btn btn-sm btn-outline-primary mt-1">Uložit údaje štítku</button></form>
<?php elseif ($fulfillmentAction === 'deposit_packeta'):?><div class="alert alert-warning py-2 small"><?php
    ?><strong>Podací kód Z-BOXu: <?=orderAdminH($order['packeta_consignment_code'])?></strong><br>Po fyzickém vložení balíku potvrďte podání níže.</div><form method="post"
 class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="deposit_packeta"><input type="hidden" name="order_id"
 value="<?=(int)$order['id']?>"><input class="form-control form-control-sm my-1" name="reason" maxlength="1000" required placeholder="Poznámka k podání"><label
 class="small d-block"><input type="checkbox" name="confirm_action" value="1" required> Balík je vložen do schránky a schránka je zavřená</label><button
 class="btn btn-sm btn-outline-success mt-1">Potvrdit podání do Z-BOXu</button></form>
<?php elseif ($order['status'] === 'processing' && $isProgramOrder):?><div
 class="alert alert-info py-2 small">Kroužek se nevydává. Po schválení údajů sportovce se účast automaticky propojí se soupiskou.</div><?php endif;?>
<?php if ($fulfillmentAction === 'deposit_packeta'):?><details class="border rounded p-2 mb-2"><summary class="small">Opravit údaje štítku před podáním</summary><form
 method="post" class="mt-2"><?=csrf_field()?><input type="hidden" name="action" value="correct_packeta"><input type="hidden" name="order_id"
 value="<?=(int)$order['id']?>"><input class="form-control form-control-sm my-1" name="tracking_number" value="<?=orderAdminH($order['packeta_tracking_number'])?>"
 maxlength="11" required pattern="Z[0-9]{10}" aria-label="Správné číslo zásilky"><input class="form-control form-control-sm my-1" name="consignment_code" maxlength="9"
 minlength="9" required pattern="[0-9]{9}" inputmode="numeric" placeholder="Správný 9místný podací kód"><input class="form-control form-control-sm my-1" name="reason"
 maxlength="1000" required placeholder="Důvod opravy"><label class="small d-block"><input type="checkbox" name="confirm_action"
 value="1" required> Údaje jsem ověřil v Klientu. Při výměně zásilky jsem původní zásilku v Klientu zrušil. Balík dosud nebyl podán.</label><button
 class="btn btn-sm btn-outline-primary mt-1">Uložit opravu štítku</button></form></details><?php endif;?>
<?php if ($order['status'] === 'placed' && $order['payment_record_status'] === 'pending'):?><div class="border border-success-subtle rounded p-2 mb-2"><strong
 class="small d-block">Převod nebo hotovost</strong><?php if (staffCanUsePosition('finance_manager')):?><form method="post" action="prepnout_pracovni_pozici.php"
 class="mt-2"><?=csrf_field()?><input type="hidden" name="position" value="finance_manager"><input type="hidden" name="next" value="eshop_payments_admin.php"><input
 type="hidden" name="payment_order_code" value="<?=orderAdminH($order['public_code'])?>"><input type="hidden" name="reason"
 value="Přijetí platby objednávky <?=orderAdminH($order['public_code'])?>"><button class="btn btn-sm btn-outline-success">Přejít na Hospodáře a přijmout platbu</button><?php
     ?></form><?php else:?><span class="small text-muted">Přijetí převodu nebo hotovosti potvrzuje pozice Hospodář a platby.</span><?php endif;?></div><?php endif;?>
<?php if ($order['payment_record_status'] === 'refund_required'):?><div class="border border-warning-subtle bg-warning-subtle rounded p-2 mb-2"><strong
 class="small d-block">Objednávka je stornovaná. Peníze ještě nebyly vráceny.</strong><?php if (staffCanUsePosition('finance_manager')):?><form method="post"
 action="prepnout_pracovni_pozici.php" class="mt-2" data-refund-handoff><?=csrf_field()?><input type="hidden" name="position" value="finance_manager"><input
 type="hidden" name="next" value="eshop_payments_admin.php"><input type="hidden" name="reason" value="Dokončení vratky objednávky <?=orderAdminH($order['public_code'])
     ?>"><button type="submit" class="btn btn-sm btn-warning">Přepnout na Hospodáře a otevřít vratku</button></form><?php else:?><span
 class="small">Vrácení peněz provádí pracovní pozice <strong>Hospodář a platby</strong>. Požádejte správce o její přiřazení.</span><?php endif;?></div><?php endif;?>
<?php if (in_array($order['status'], ['placed','processing','ready'], true) && $issuedQuantity === 0):?>
<form method="post" class="border border-danger-subtle rounded p-2"><?=csrf_field()?><input type="hidden" name="action" value="cancel"><input type="hidden"
 name="order_id" value="<?=(int)$order['id']?>"><label class="small fw-semibold text-danger">Stornovat objednávku</label><input
 class="form-control form-control-sm my-1" name="reason" maxlength="1000" required aria-label="Důvod storna <?=orderAdminH($order['public_code'])?>"
 placeholder="Důvod storna"><?php if ($isPacketa && !empty($order['packeta_tracking_number'])):?><div
 class="alert alert-warning py-1 small">KIS zásilku u dopravce automaticky nezruší. Pokud už byl balík podán, objednávku zde nestornujte; řešte vratku.</div><label
 class="small d-block mb-1"><input type="checkbox" name="packeta_cancelled"
 value="1" required> Zásilku jsem zrušil v Klientu Zásilkovny a balík nebyl podán.</label><?php endif;?><label class="small d-block"><input type="checkbox"
 name="confirm_action" value="1" required> Potvrzuji storno<?=$isProgramOrder ? ' přihlášky' : ' a vrácení skladu'?></label><button
 class="btn btn-sm btn-outline-danger mt-1">Stornovat</button></form>
<?php elseif (in_array($order['status'], ['completed','cancelled'], true) && $order['payment_record_status'] !== 'refund_required'):?><span
 class="small text-muted">Objednávka je v koncovém stavu.</span><?php endif;?>
</td></tr>
<tr class="table-light"><td colspan="7" class="p-3"><strong class="small text-uppercase text-muted"><?=$isProgramOrder ? 'Obsah přihlášky' : 'Co přesně připravit'?><?php
    ?></strong><?php if ($isPpl):?><div class="alert alert-primary small py-2 mt-2 mb-2"><strong>PPL Parcelbox:</strong> <?=orderAdminH($order['ppl_access_point_name'])
        ?> · <?=orderAdminH($order['ppl_access_point_address'])?> (<?=orderAdminH($order['ppl_access_point_code'])
        ?>)<br>Telefon příjemce: <?=orderAdminH($order['customer_phone_snapshot'])?> · doprava <?=orderAdminMoney(
            (int)$order['shipping_amount_minor'],
            (string)$order['currency']
        )?><?php if ($order['ppl_tracking_number'] !== null):?><br>Číslo zásilky: <strong><?=orderAdminH($order['ppl_tracking_number'])?><?php
            ?></strong><?php endif;?></div><?php endif;?>
<?php if ($isPacketa):?><div class="alert alert-primary small py-2 mt-2 mb-2"><strong>Zásilkovna Z-BOX:</strong> <?=orderAdminH($order['packeta_point_name'])
                ?> · <?=orderAdminH($order['packeta_point_address'])?> (ID <?=orderAdminH($order['packeta_point_id'])?>)<br>Příjemce: <?=orderAdminH($order['customer_name_snapshot'])
                ?><br>Telefon: <?=orderAdminH($order['customer_phone_snapshot'])?> · e-mail: <?=orderAdminH($order['customer_email_snapshot'])?><?php
                ?><br>Doprava: <?=orderAdminMoney((int)$order['shipping_amount_minor'], (string)$order['currency'])?> · odesílatel: Kovo Praha
<?php if (!empty($order['packeta_tracking_number'])):?><br>Číslo zásilky: <strong><?=orderAdminH($order['packeta_tracking_number'])?></strong><?php endif;?><br><a
 href="https://client.packeta.com/" target="_blank" rel="noopener noreferrer">Otevřít Klienta Zásilkovny</a><div
 class="mt-1">Zásilku vyplňte ručně v Klientu, vytiskněte jeho štítek a zkontrolujte příjemce i cílové ID. Podací kód není kód pro zákazníka.</div></div><?php endif;?>
<?php if ($items !== []):?><div class="table-responsive mt-2"><table class="table table-sm table-bordered bg-white mb-0"><thead><tr><th>Položka</th><th>SKU / typ</th><?php
     ?><th>Pro koho</th><th class="text-end">Množství</th><th class="text-end">Cena za kus</th><th class="text-end">Celkem</th></tr></thead><tbody>
<?php foreach ($items as $item):?><?php $attributes = json_decode((string)($item['detail_json'] ?? ''), true);?><tr><td><strong><?=orderAdminH($item['line_name'])?><?php
    ?></strong><?php if ($item['starts_at'] !== null):?><div class="small text-muted"><?=orderAdminH($item['starts_at'])?>–<?=orderAdminH($item['ends_at'])?><?php
        ?></div><?php endif;?><?php if (is_array($attributes) && $attributes !== []):?><div class="small text-muted"><?=orderAdminH(implode(' · ', array_map(static fn ($key,
            $value): string => (string)$key.': '.(is_scalar($value) ? (string)$value : '—'), array_keys($attributes), $attributes)))?></div><?php endif;?></td><td><?php
    ?><code><?=orderAdminH($item['sku'])?></code><div class="small text-muted"><?=orderAdminH(['catalog' => 'zboží','program' => 'kroužek',
    'velodrome' => 'lekce na velodromu','event' => 'klubová akce'][$item['line_type']] ?? $item['line_type'])?></div></td><td><?=trim((string)($item['jmeno'] ??
    '').' '.(string)($item['prijmeni'] ?? '')) !== '' ? orderAdminH(trim((string)$item['jmeno'].' '.(string)$item['prijmeni'])) : 'čeká na kontrolu'?></td><td
 class="text-end fw-semibold"><?=(int)$item['quantity']?></td><td class="text-end"><?=orderAdminMoney((int)$item['unit_amount_minor'], (string)$item['currency'])?></td><?php
    ?><td class="text-end fw-semibold"><?=orderAdminMoney((int)$item['line_amount_minor'], (string)$item['currency'])?></td></tr><?php endforeach;?></tbody></table><?php
?></div><?php else:?><div class="alert alert-warning py-2 mb-0 mt-2">Objednávka nemá žádnou dohledatelnou položku. Před změnou stavu ji prověřte.</div><?php endif;?></td></tr><?php endforeach;?>
<?php if ($orders === []):?><tr><td colspan="7" class="text-center text-muted py-4"><?=$query !== '' ? 'Tomuto hledání neodpovídá žádná objednávka.' :
'Zatím není žádná objednávka.'?></td></tr><?php endif;?>
</tbody></table></div></div><?=shopQueuePager($queue, $query, $scope)?></main></body></html>
