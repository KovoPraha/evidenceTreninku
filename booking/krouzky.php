<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
require_once dirname(__DIR__) . '/db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new LogicException('Databáze není dostupná.');
}
require_once dirname(__DIR__) . '/csrf_helper.php';
require_once dirname(__DIR__) . '/includes/club_event_registration.php';
require_once dirname(__DIR__) . '/includes/shop_checkout.php';
require_once dirname(__DIR__) . '/includes/ui_format.php';
require_once dirname(__DIR__) . '/includes/public_seo.php';
require_once dirname(__DIR__) . '/includes/roster_whatsapp.php';

function clubRegistrationH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$isLoggedIn = isset($_SESSION['verejny_uzivatel_id']);
$accountId = (int)($_SESSION['verejny_uzivatel_id'] ?? 0);
$errors = [];
$postedEventId = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedEventId = (int)($_POST['event_id'] ?? 0);
    $returnUrl = 'krouzky.php#akce-'.$postedEventId;
    if (!$isLoggedIn) {
        header('Location: prihlaseni.php?redirect='.rawurlencode($returnUrl), true, 303);
        exit;
    }
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku a zkuste to znovu.';
    } else {
        try {
            $action = (string)($_POST['action'] ?? '');
            if ($action === 'register') {
                $result = clubEventRegisterParticipant(
                    $pdo,
                    (int)($_POST['event_id'] ?? 0),
                    $accountId,
                    (int)($_POST['sportovec_id'] ?? 0),
                    (string)($_POST['consent_version'] ?? ''),
                    ($_POST['consented'] ?? '') === '1'
                );
                $_SESSION['flash_club_registration'] = $result['status'] === 'waitlisted'
                    ? ($result['created'] ? 'Kapacita je plná. Účastník byl zařazen na čekací listinu.' : 'Účastník už je na čekací listině.')
                    : ($result['created'] ? 'Účastník byl na akci přihlášen.' : 'Účastník už je na tuto akci přihlášen.');
            } elseif ($action === 'add_paid') {
                $result = clubEventShopAddToCart(
                    $pdo,
                    $accountId,
                    (int)($_POST['event_id'] ?? 0),
                    (int)($_POST['sportovec_id'] ?? 0),
                    (int)($_POST['variant_id'] ?? 0),
                    (string)($_POST['consent_version'] ?? ''),
                    ($_POST['consented'] ?? '') === '1'
                );
                $_SESSION['flash_club_registration'] = $result['created'] ? 'Placená událost byla přidána do košíku. Dokončete objednávku a platbu.' : 'Událost už v košíku je.';
                $_SESSION['flash_club_registration_cart'] = true;
            } elseif ($action === 'cancel') {
                $returnUrl = 'krouzky.php#moje-prihlasky';
                $result = clubEventCancelRegistration(
                    $pdo,
                    (int)($_POST['registration_id'] ?? 0),
                    $accountId,
                    (string)($_POST['note'] ?? '')
                );
                $_SESSION['flash_club_registration'] = $result['changed']
                    ? ($result['promoted_registration_id'] !== null
                        ? 'Přihláška byla zrušena a místo automaticky získala první oprávněná osoba z čekací listiny.'
                        : 'Přihláška nebo čekání byly zrušeny.')
                    : 'Přihláška už byla zrušena.';
            } else {
                throw new InvalidArgumentException('Neplatná akce.');
            }
            $_SESSION['flash_club_registration_event_id'] = $action === 'cancel' ? 0 : $postedEventId;
            header('Location: '.$returnUrl, true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log('booking/krouzky.php: ' . $exception->getMessage());
            $errors[] = 'Databázová operace selhala. Nebyla uložena částečná změna.';
        } catch (InvalidArgumentException | ClubEventRegistrationException | ClubEventShopException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$success = (string)($_SESSION['flash_club_registration'] ?? '');
unset($_SESSION['flash_club_registration']);
$showCartLink = !empty($_SESSION['flash_club_registration_cart']);
unset($_SESSION['flash_club_registration_cart']);
$feedbackEventId = $postedEventId ?: (int)($_SESSION['flash_club_registration_event_id'] ?? 0);
unset($_SESSION['flash_club_registration_event_id']);
$participants = $isLoggedIn ? accountPersonEligibleParticipants($pdo, $accountId) : [];
$events = clubEventOpenFreeList($pdo);
$paidEvents = clubEventOpenPaidList($pdo);
$registrations = $isLoggedIn ? clubEventMyRegistrations($pdo, $accountId) : [];
[$whatsappContext, $whatsappEvents] = rosterWhatsappSessionEvents($pdo);
$activeByEventAndPerson = [];
$eligibleByEventAndPerson = [];
foreach ($events as &$event) {
    $event['roster_targets'] = clubEventRosterTargets($pdo, (int)$event['id']);
    foreach ($participants as $person) {
        if (clubEventRosterEligibility($pdo, (int)$event['id'], (int)$person['sportovec_id'])) {
            $eligibleByEventAndPerson[(int)$event['id']][(int)$person['sportovec_id']] = true;
        }
    }
}
unset($event);
foreach ($paidEvents as &$event) {
    $event['roster_targets'] = clubEventRosterTargets($pdo, (int)$event['id']);
    foreach ($participants as $person) {
        if (clubEventRosterEligibility($pdo, (int)$event['id'], (int)$person['sportovec_id'])) {
            $eligibleByEventAndPerson[(int)$event['id']][(int)$person['sportovec_id']] = true;
        }
    }
}
unset($event);
$eventIds = array_values(array_unique(array_map('intval', array_column(array_merge($events, $paidEvents), 'id'))));
$feedbackInCard = $feedbackEventId > 0 && in_array($feedbackEventId, $eventIds, true);
$participantIds = array_values(array_unique(array_map('intval', array_column($participants, 'sportovec_id'))));
if ($eventIds !== [] && $participantIds !== []) {
    $eventPlaceholders = implode(',', array_fill(0, count($eventIds), '?'));
    $participantPlaceholders = implode(',', array_fill(0, count($participantIds), '?'));
    $activeRegistrations = $pdo->prepare(
        'SELECT event_id,sportovec_id,status FROM club_event_registrations '
        . "WHERE event_id IN ($eventPlaceholders) AND sportovec_id IN ($participantPlaceholders) "
        . "AND status IN ('confirmed','waitlisted','payment_pending')"
    );
    $activeRegistrations->execute(array_merge($eventIds, $participantIds));
    foreach ($activeRegistrations->fetchAll(PDO::FETCH_ASSOC) as $registration) {
        $activeByEventAndPerson[(int)$registration['event_id']][(int)$registration['sportovec_id']] = (string)$registration['status'];
    }
    if (clubEventTableExists($pdo, 'club_event_planned_participants')) {
        $planned = $pdo->prepare(
            'SELECT event_id,sportovec_id FROM club_event_planned_participants '
            . "WHERE event_id IN ($eventPlaceholders) AND sportovec_id IN ($participantPlaceholders) "
            . "AND status='confirmed'"
        );
        $planned->execute(array_merge($eventIds, $participantIds));
        foreach ($planned->fetchAll(PDO::FETCH_ASSOC) as $participant) {
            $activeByEventAndPerson[(int)$participant['event_id']][(int)$participant['sportovec_id']] ??= 'confirmed';
        }
    }
}
$orderLinkedRegistrations = [];
if (clubEventShopAvailable($pdo)) {
    $linkedStatement = $pdo->prepare('SELECT order_id FROM club_event_order_items WHERE registration_id=?');
    foreach ($registrations as $registration) {
        $linkedStatement->execute([(int)$registration['id']]);
        $linkedOrderId = (int)$linkedStatement->fetchColumn();
        if ($linkedOrderId > 0) {
            $orderLinkedRegistrations[(int)$registration['id']] = $linkedOrderId;
        }
    }
}
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akce — Kovopraha</title>
    <?php publicSeoHead('Přihlášení na cyklistické akce – KOVO Praha',
        'Přihlaste se na klubové cyklistické akce KOVO Praha. Na jednom místě najdete termíny, kapacity, podmínky účasti i dostupné platební možnosti.', 'booking/krouzky.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?php appUiAssets(); ?>
</head>
<body class="bg-light">
<?php publicShellNav('calendar'); ?>
<main class="container py-4" style="max-width:1000px">
    <div class="mb-3"><h1 class="h3 mb-1">Akce</h1>
    <p class="text-muted mb-0">Jednorázové klubové akce, nábory, kempy a závody. Pro pravidelné dětské tréninky použijte <a href="cyklisticke_krouzky.php">rozcestník kroužků</a>.</p>
    </div>
    <nav class="nav nav-pills gap-2 mb-4" aria-label="Akce a kalendář"><a class="nav-link" href="klubovy_kalendar.php"><i class="bi bi-calendar3 me-1">
    </i>Kalendář</a><a class="nav-link active" aria-current="page" href="krouzky.php"><i class="bi bi-check2-square me-1"></i>K přihlášení</a></nav>
    <?php if (!$feedbackInCard): ?>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?= clubRegistrationH($error) ?></div><?php endforeach; ?>
    <?php if ($success !== ''): ?><div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
    <span><?= clubRegistrationH($success) ?></span><?php if ($showCartLink):?><a class="btn btn-success btn-sm" href="eshop.php#kosik">
    <i class="bi bi-cart-check me-1"></i>Přejít přímo do košíku</a><?php endif;?></div><?php endif; ?>
    <?php endif; ?>
    <section aria-labelledby="free-clubs-title"><div class="d-flex flex-wrap justify-content-between align-items-start gap-2"><div>
    <h2 id="free-clubs-title" class="h4 mb-1"><i class="bi bi-people-fill me-2 text-primary"></i>Bezplatné akce a nábory</h2>
    <p class="text-muted">Jde o jednorázové akce bez ceny, například nábor, otevřený trénink nebo klubové setkání.
        Nabídku, termíny a volnou kapacitu vidíte bez registrace; k přihlášení účastníka potřebujete účet.</p>
    </div><a class="btn btn-outline-primary btn-sm" href="verejny_kalendar.php">Veřejný kalendář (.ics)</a></div>
    <?php if ($isLoggedIn && $participants === []): ?><div class="alert alert-info">Nejprve si nechte schválit dítě v části <a href="moje_osoby.php">Moje osoby</a>.</div><?php endif; ?>

    <div class="row g-3 mb-4">
    <?php foreach ($events as $event): ?>
        <div class="col-lg-6" id="akce-<?=(int)$event['id']?>"><section class="card border-0 shadow-sm h-100"><div class="card-body">
            <?php if ($feedbackInCard && $feedbackEventId === (int)$event['id']): ?>
                <?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?=clubRegistrationH($error)?></div><?php endforeach; ?>
                <?php if ($success !== ''): ?><div class="alert alert-success" role="status"><?=clubRegistrationH($success)?></div><?php endif; ?>
            <?php endif; ?>
            <div class="d-flex justify-content-between gap-2"><div><h3 class="h5 mb-1"><?= clubRegistrationH($event['name']) ?></h3>
            <div class="small text-muted"><?= clubRegistrationH($event['audience_label']) ?></div></div>
            <span class="badge text-bg-success align-self-start">zdarma</span></div>
            <?= rosterWhatsappEventLinks($whatsappEvents, (int)$event['id'], $whatsappContext) ?>
            <?php if ($event['description_plain'] !== ''): ?><p class="mt-3 mb-2"><?= nl2br(clubRegistrationH($event['description_plain'])) ?></p><?php endif; ?>
            <div class="small mb-3">
            <strong>Volná místa:</strong> <?= (int)$event['remaining_capacity'] ?> z <?= (int)$event['effective_capacity'] ?> · <strong>čeká:</strong> <?= (int)$event['waitlist_count'] ?>
            </div>
            <?php if ($event['roster_targets'] !== []): ?>
            <div class="alert alert-info small py-2">Určeno pro soupisky: <?= clubRegistrationH(implode(', ', array_column($event['roster_targets'], 'team_name'))) ?>
            </div><?php endif; ?>
            <?php foreach ($event['sessions'] as $session): ?><div class="border-top py-2 small"><i class="bi bi-calendar3 me-1">
            </i><?= clubRegistrationH(uiFormatDateTimeRange((string)$session['starts_at'], (string)$session['ends_at'])) ?><br><span class="text-muted">
            <i class="bi bi-geo-alt me-1"></i><?= clubRegistrationH($session['location']) ?></span></div><?php endforeach; ?>
            <?php $termsReady = !empty($event['terms_version']) && !empty($event['consent_text_plain']) && !empty($event['cancellation_policy_plain']) && !empty($event['cancellation_deadline_at']); ?>
            <?php if (!$termsReady): ?>
            <div class="alert alert-warning small mb-0">Přihlašování se připravuje. Pořadatel musí doplnit souhlas a storno podmínky.</div>
            <?php elseif (!$isLoggedIn):?>
            <a class="btn btn-outline-primary btn-sm" href="prihlaseni.php?redirect=<?=rawurlencode('krouzky.php#akce-'.(int)$event['id'])?>">Přihlásit se a pokračovat</a>
            <?php elseif (!empty($eligibleByEventAndPerson[(int)$event['id']])):
                $freeFormEvent = $event;
                $freeFormAction = 'krouzky.php#akce-'.(int)$event['id'];
                $freeFormPeople = [];
                foreach ($participants as $person) {
                    $personId = (int)$person['sportovec_id'];
                    if (!isset($eligibleByEventAndPerson[(int)$event['id']][$personId])) {
                        continue;
                    }
                    $freeFormPeople[] = ['id' => $personId,'name' => $person['prijmeni'].' '.$person['jmeno'],'disabled' => isset($activeByEventAndPerson[(int)$event['id']][$personId])];
                }
                include __DIR__.'/free_event_registration_form.php';
            elseif ($event['roster_targets'] !== []): ?><div class="alert alert-secondary small mb-0">Žádná z vašich schválených osob není v cílové soupisce.</div><?php endif; ?>
        </div></section></div>
    <?php endforeach; ?>
    <?php if ($events === []): ?><div class="col-12">
    <div class="alert alert-secondary">Momentálně není otevřena žádná bezplatná akce ani nábor. <a href="klubovy_kalendar.php">Podívejte se do kalendáře klubových akcí</a>.</div>
    </div><?php endif; ?>
    </div>
    </section>

    <section aria-labelledby="paid-events-title"><h2 id="paid-events-title" class="h4 mb-3">Placené klubové události</h2>
    <div class="row g-3 mb-4">
    <?php foreach ($paidEvents as $event): ?>
        <div class="col-lg-6" id="akce-<?=(int)$event['id']?>"><section class="card border-0 shadow-sm h-100"><div class="card-body">
            <?php if ($feedbackInCard && $feedbackEventId === (int)$event['id']): ?>
                <?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?=clubRegistrationH($error)?></div><?php endforeach; ?>
                <?php if ($success !== ''): ?><div class="alert alert-success" role="status"><?=clubRegistrationH($success)?>
                <?php if ($showCartLink):?> <a href="eshop.php#kosik" class="alert-link">Přejít do košíku</a><?php endif;?></div><?php endif; ?>
            <?php endif; ?>
            <div class="d-flex justify-content-between"><div><h3 class="h5 mb-1"><?=clubRegistrationH($event['name'])?></h3>
            <div class="small text-muted"><?=clubRegistrationH($event['audience_label'])?></div></div>
            <span class="badge text-bg-primary align-self-start"><?=number_format((int)$event['amount_minor'] / 100, 2, ',', ' ')?> Kč</span></div>
            <div class="small my-3"><strong>Volná místa:</strong> <?=(int)$event['remaining_capacity']?> z <?=(int)$event['effective_capacity']?>
            <?php if ($event['roster_targets'] !== []):?> · <strong>Soupisky:</strong> <?=clubRegistrationH(implode(', ', array_column($event['roster_targets'], 'team_name')))?>
            <?php endif;?></div>
            <?= rosterWhatsappEventLinks($whatsappEvents, (int)$event['id'], $whatsappContext) ?>
            <?php foreach ($event['sessions'] as $session):?>
            <div class="border-top py-2 small"><?=clubRegistrationH(uiFormatDateTimeRange((string)$session['starts_at'], (string)$session['ends_at'])
            .(trim((string)$session['location']) !== '' ? ' · '.$session['location'] : ''))?>
            </div><?php endforeach;?>
            <?php if (!$isLoggedIn): ?>
                <a class="btn btn-outline-primary btn-sm" href="prihlaseni.php?redirect=<?=rawurlencode('krouzky.php#akce-'.(int)$event['id'])?>">Přihlásit se a pokračovat</a>
            <?php elseif (!empty($eligibleByEventAndPerson[(int)$event['id']]) && (int)$event['remaining_capacity'] > 0): ?>
                <form method="post" action="krouzky.php#akce-<?=(int)$event['id']?>" class="row g-2 mt-2">
                    <?=csrf_field()?>
                    <input type="hidden" name="action" value="add_paid">
                    <input type="hidden" name="event_id" value="<?=(int)$event['id']?>">
                    <input type="hidden" name="variant_id" value="<?=(int)$event['variant_id']?>">
                    <input type="hidden" name="consent_version" value="<?=clubRegistrationH($event['terms_version'])?>">
                    <div class="col-8">
                        <label class="visually-hidden" for="paid-person-<?=(int)$event['id']?>">Účastník placené akce</label>
                        <select class="form-select" id="paid-person-<?=(int)$event['id']?>" name="sportovec_id" required>
                            <option value="">Vyberte účastníka</option>
                            <?php foreach ($participants as $person):
                                if (!isset($eligibleByEventAndPerson[(int)$event['id']][(int)$person['sportovec_id']])) {
                                    continue;
                                }
                                $activeStatus = $activeByEventAndPerson[(int)$event['id']][(int)$person['sportovec_id']] ?? null;
                                $activeLabel = $activeStatus === 'payment_pending' ? ' — čeká na platbu'
                                    : ($activeStatus === 'waitlisted' ? ' — na čekací listině' : ($activeStatus !== null ? ' — již přihlášeno' : ''));
                                ?>
                                <option value="<?=(int)$person['sportovec_id']?>"
                                    <?=$activeStatus !== null ? 'disabled' : ''?>><?=clubRegistrationH($person['prijmeni'].' '.$person['jmeno'].$activeLabel)?>
                                </option>
                            <?php endforeach;?>
                        </select>
                    </div>
                    <div class="col-4 d-grid"><button class="btn btn-primary">Přidat do košíku</button></div>
                    <div class="col-12 small border rounded bg-light p-2"><strong>Souhlas s účastí</strong>
                    <br><?=nl2br(clubRegistrationH($event['consent_text_plain']))?><hr class="my-2">
                    <strong>Storno do <?=clubRegistrationH(uiFormatDateTime((string)$event['cancellation_deadline_at']))?></strong>
                    <br><?=nl2br(clubRegistrationH($event['cancellation_policy_plain']))?></div>
                    <div class="col-12 form-check ms-2">
                    <input class="form-check-input" type="checkbox" name="consented" value="1" id="paid-consent-<?=(int)$event['id']?>" required>
                    <label class="form-check-label" for="paid-consent-<?=(int)$event['id']?>">Potvrzuji podmínky pro vybraného účastníka.</label></div>
                </form>
            <?php elseif ((int)$event['remaining_capacity'] < 1): ?>
                <div class="alert alert-warning mb-0">Kapacita je naplněna.</div>
            <?php else: ?>
                <div class="alert alert-secondary mb-0">Žádná schválená osoba není v cílové soupisce.</div>
            <?php endif;?>
        </div></section></div>
    <?php endforeach;?>
    <?php if ($paidEvents === []):?><div class="col-12">
    <div class="alert alert-secondary">Momentálně není otevřena žádná placená klubová událost. <a href="klubovy_kalendar.php">Zobrazit další klubové termíny</a>.</div>
    </div><?php endif;?>
    </div>
    </section>

    <?php if ($isLoggedIn):?><section class="card border-0 shadow-sm" id="moje-prihlasky"><div class="card-header bg-white fw-semibold">Moje přihlášky na akce</div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Akce</th><th>Účastník</th><th>Stav</th><th></th></tr></thead><tbody>
    <?php foreach ($registrations as $registration):
        $isOrderLinked = isset($orderLinkedRegistrations[(int)$registration['id']]);
        $status = (string)$registration['status'];
        $hasCalendarCharge = !empty($registration['calendar_charge_id']);
        $canCancel = !$isOrderLinked && !$hasCalendarCharge
            && ($status === 'waitlisted' || ($status === 'confirmed' && !empty($registration['cancellation_deadline_snapshot'])
            && new DateTimeImmutable('now') <= new DateTimeImmutable((string)$registration['cancellation_deadline_snapshot'])));
        $statusLabel = $status === 'payment_pending' ? 'čeká na platbu'
            : ($status === 'confirmed' ? 'přihlášeno' : ($status === 'waitlisted' ? 'čekací listina #'.(int)$registration['waitlist_position'] : 'zrušeno'));
        $statusColor = $status === 'confirmed' ? 'success' : (in_array($status, ['waitlisted', 'payment_pending'], true) ? 'warning' : 'secondary');
        ?>
        <tr>
            <td>
                <strong><?=clubRegistrationH($registration['event_name'])?></strong>
                <?= rosterWhatsappEventLinks($whatsappEvents, (int)$registration['event_id'], $whatsappContext, (int)$registration['sportovec_id']) ?>
                <div class="small text-muted"><?=clubRegistrationH(uiFormatDateTime((string)$registration['registered_at']))?>
                    <?=!empty($registration['promoted_at']) ? ' · povýšeno '.clubRegistrationH(uiFormatDateTime((string)$registration['promoted_at'])) : ''?>
                </div>
                <?php if (!empty($registration['cancellation_deadline_snapshot'])): ?>
                <div class="small text-muted">Storno do <?=clubRegistrationH(uiFormatDateTime((string)$registration['cancellation_deadline_snapshot']))?></div>
                <?php endif;?>
            </td>
            <td><?=clubRegistrationH($registration['prijmeni'].' '.$registration['jmeno'])?></td>
            <td><span class="badge text-bg-<?=$statusColor?>"><?=clubRegistrationH($statusLabel)?></span></td>
            <td>
                <?php if ($canCancel): ?>
                    <form method="post" class="d-flex gap-2 justify-content-end"><?=csrf_field()?><input type="hidden" name="action" value="cancel">
                    <input type="hidden" name="registration_id" value="<?=(int)$registration['id']?>">
                    <input class="form-control form-control-sm" style="max-width:220px" name="note" maxlength="1000" required placeholder="Důvod zrušení">
                    <button class="btn btn-sm btn-outline-danger"><?=$status === 'waitlisted' ? 'Opustit čekací listinu' : 'Zrušit'?></button></form>
                <?php elseif ($isOrderLinked && $status !== 'cancelled'): ?>
                    <a class="btn btn-sm btn-outline-secondary" href="moje_objednavky.php">Řešit přes objednávku</a>
                <?php elseif ($hasCalendarCharge && $status !== 'cancelled'): ?>
                    <span class="small text-muted">Storno řeší oddíl včetně předpisu</span>
                <?php elseif ($status === 'confirmed'): ?>
                    <span class="small text-muted">Bezplatné storno skončilo</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if ($registrations === []): ?><tr><td colspan="4" class="text-center text-muted py-3">Zatím nemáte žádnou přihlášku.</td></tr><?php endif; ?>
    </tbody></table></div></section><?php endif;?>
</main>
<?php publicShellFooter(); ?>

</body>
</html>
