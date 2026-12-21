<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
if (!isset($_SESSION['verejny_uzivatel_id'])) {
    header('Location: prihlaseni.php?redirect=moje_programy.php');
    exit;
}
require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/csrf_helper.php';
require_once dirname(__DIR__) . '/includes/club_program.php';
require_once dirname(__DIR__) . '/includes/program_first_visit.php';
require_once dirname(__DIR__) . '/includes/program_first_visit_view.php';
function clubProgramPageH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
    ;
}
function clubProgramPageWeekday(int $day): string
{
    return [1 => 'Pondělí', 2 => 'Úterý', 3 => 'Středa', 4 => 'Čtvrtek', 5 => 'Pátek', 6 => 'Sobota', 7 => 'Neděle'][$day] ?? '';
}
$accountId = (int)$_SESSION['verejny_uzivatel_id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku.';
    } else {
        try {
            $result = clubProgramActivateOrderItem($pdo, $accountId, (int)(
                $_POST['order_item_id'] ?? 0
            ));
            $_SESSION['club_program_success'] = $result['created'] ? 'Účast byla aktivována a dítě je v soupisce.'
: 'Položku jsme ověřili. Aktuální stav účasti najdete níže.';
            header('Location: moje_programy.php', true, 303);
            exit;
        } catch (InvalidArgumentException|ClubProgramException|ShopCheckoutException $exception
        ) {
            $errors[] = $exception->getMessage();
        } catch (Throwable $exception) {
            error_log('booking/moje_programy.php: '.$exception->getMessage());
            $errors[] = 'Aktivace selhala bez částečného zápisu.';
        }
    }
}
$success = (string)($_SESSION['club_program_success'] ?? '');
unset($_SESSION['club_program_success']);
$items = clubProgramPendingOrderItems($pdo, $accountId);
$enrollments = clubProgramEnrollmentsForAccount($pdo, $accountId);
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Moje kroužky</title>
    <?php
?>

    <?php
appUiAssets();
?>
</head>
<body class="bg-light">
<?php
publicShellNav();
?>
<main class="container py-4" style="max-width:1100px"><div class="d-flex justify-content-between mb-3 app-program-heading"><div><h1 class="h4 mb-0">Moje<?php
?> kroužky</h1><div class="text-muted">Zakoupená období a historie účastí vašich profilů.</div></div><div><a class="btn btn-outline-primary<?php
?> btn-sm" href="eshop.php">E-shop</a> <a class="btn btn-outline-secondary btn-sm" href="sportovni_prehled.php">Sportovní přehled</a></div></div>
<?php
foreach ($errors as $error):
    ?><div class="alert alert-danger"><?=
    clubProgramPageH($error)
    ?></div><?php
endforeach;
?><?php
if ($success !== ''):
    ?><div class="alert alert-success"><?=
    clubProgramPageH($success)
    ?></div><?php
endif;
?>
<?php firstVisitFamilySection($pdo ?? throw new LogicException('Databáze není dostupná.'), $accountId); ?>
<section class="card mb-4">
    <div class="card-header fw-semibold">Přihlášky a objednaná období</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0 app-program-table" role="table">
        <thead role="rowgroup">
            <tr role="row">
                <th role="columnheader" scope="col">Program</th>
                <th role="columnheader" scope="col">Sportovec</th>
                <th role="columnheader" scope="col">Objednávka a platba</th>
                <th role="columnheader" scope="col">Stav a další krok</th>
            </tr>
        </thead>
        <tbody role="rowgroup">
        <?php
foreach ($items as $item): $state = clubProgramAccountItemState($item);
    $schedule = clubProgramOrderedSchedule($pdo, $item);
    ?>
        <tr role="row">
            <td role="cell" class="app-program-card-title"><?=
    clubProgramPageH($item['program_name'].' / '.$item['offer_name'])
    ?><div class="small text-muted"><?=
    clubProgramPageH($item['starts_on'].' – '.$item['ends_on'])
    ?></div></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Sportovec</span><?=
    clubProgramPageH(trim($item['prijmeni'].' '.$item['jmeno']))
    ?><?php
if (empty($item['beneficiary_sportovec_id'])):
    ?><div class="small text-muted">Údaje z vaší přihlášky</div><?php
endif;
    ?></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Objednávka a platba</span><a href="objednavka.php?code=<?=
    rawurlencode((string)$item['public_code'])
    ?>"><?=
    clubProgramPageH($item['public_code'])
    ?></a><div class="small"><?=
    clubProgramPageH(clubProgramAccountPaymentLabel((string)$item['payment_status']))
    ?></div></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Stav a další krok</span><span class="badge text-bg-<?=
    clubProgramPageH($state['tone'])
    ?>"><?=
    clubProgramPageH($state['label'])
    ?></span><div class="small my-1"><?=
    clubProgramPageH($state['detail'])
    ?></div>
    <?php if ($schedule !== []): ?>
        <div class="small border-top pt-1">
            <strong>Rozvrh objednaného kroužku:</strong>
            <?php foreach ($schedule as $slot): ?>
                <div><?= clubProgramPageH(
                    clubProgramPageWeekday((int)$slot['weekday']) . ' '
                    . substr((string)$slot['starts_at'], 0, 5) . '–' . substr((string)$slot['ends_at'], 0, 5)
                    . (!empty($slot['location_name']) ? ' · ' . $slot['location_name'] : '')
                ) ?></div>
            <?php endforeach; ?>
            <?php if ($state['code'] === 'payment_pending'): ?>
                <div class="text-muted">Rozvrh je dostupný po objednání; účast se aktivuje až podle pravidel platby.</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
                <?php
if ($state['can_activate']):
    ?><form method="post"><?=
    csrf_field()
    ?><input type="hidden" name="order_item_id" value="<?=
    (int)$item['order_item_id']
    ?>"><button class="btn btn-sm btn-primary">Aktivovat účast</button></form>
                <?php elseif ($state['code'] === 'email_pending'):
                    ?><a href="znovu_overit_email.php?redirect=moje_programy.php">Získat nový ověřovací e-mail</a>
                <?php elseif (in_array($state['code'], ['identity_pending','request_closed'], true)):
                    ?><a href="moje_osoby.php">Stav žádosti v Moje osoby</a><div class="small">Vazbu ověřuje klub. Při zamítnutí nebo delším čekání <a
 href="mailto:velodromtrebesin@gmail.com?subject=Overeni%20prihlasky">kontaktujte klub</a>. Nevytvářejte novou objednávku.</div><?php
                endif;
    ?>
            </td>
        </tr>
        <?php
endforeach;
?>
        <?php
if ($items === []):
    ?><tr role="row"><td role="cell" colspan="4" class="text-muted">Zatím zde nemáte žádná objednaná období.</td></tr><?php
endif;
?>
        </tbody>
    </table></div>
</section>
<section class="card">
    <div class="card-header fw-semibold">Účasti a zařazení do soupisek</div>
    <div class="table-responsive"><table class="table table-sm mb-0 app-program-table" role="table">
        <thead role="rowgroup">
            <tr role="row">
                <th role="columnheader" scope="col">Sportovec</th>
                <th role="columnheader" scope="col">Program</th>
                <th role="columnheader" scope="col">Platnost účasti</th>
                <th role="columnheader" scope="col">Soupiska</th>
                <th role="columnheader" scope="col">Stav</th>
            </tr>
        </thead>
        <tbody role="rowgroup">
        <?php
foreach ($enrollments as $enrollment):
    ?>
        <tr role="row">
            <td role="cell" class="app-program-card-title"><?=
    clubProgramPageH($enrollment['prijmeni'].' '.$enrollment['jmeno'])
    ?></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Program</span><?=
    clubProgramPageH($enrollment['program_name'].' / '.$enrollment['offer_name'])
    ?><?php if ($enrollment['public_code'] !== null): ?><div class="small"><code><?=
    clubProgramPageH($enrollment['public_code'])
        ?></code></div><?php endif; ?>
            <?php if ($enrollment['is_external']): ?>
                <div class="small"><?= clubProgramPageH(clubProgramAccountExternalPaymentLabel($enrollment)) ?></div>
            <?php endif; ?></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Platnost účasti</span><?=
        clubProgramPageH($enrollment['valid_from'].' – '.$enrollment['valid_to'])
    ?></td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Soupiska</span>
                <?php foreach ($enrollment['roster_periods'] as $period): ?>
                    <div><?= clubProgramPageH($period['team_name']) ?>
                        <small class="text-muted"><?= clubProgramPageH($period['valid_from'].' – '.$period['valid_to']) ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if ($enrollment['roster_coverage'] !== 'full'): ?>
                    <div>Zařazení ověří klub.</div>
                <?php endif; ?>
            </td>
            <td role="cell"><span class="d-md-none d-block fw-semibold small" aria-hidden="true">Stav</span><?=
    clubProgramPageH(clubProgramAccountEnrollmentLabel($enrollment))
    ?><?php if ($enrollment['is_external'] && $enrollment['status'] === 'active' && $enrollment['valid_to'] >= date('Y-m-d')): ?>
                <div class="small"><a href="sportovni_prehled.php#rodinny-program">Rodinný program</a></div>
            <?php endif; ?></td>
        </tr>
        <?php
endforeach;
?>
        <?php
if ($enrollments === []):
    ?><tr role="row"><td role="cell" colspan="5" class="text-muted">Zatím není aktivována žádná účast. Stav přihlášky a platby najdete výše.</td></tr><?php
endif;
?>
        </tbody>
    </table></div>
</section>
<p class="mt-3"><a href="moje_osoby.php">Moje osoby a žádosti o propojení</a></p>
</main></body></html>
