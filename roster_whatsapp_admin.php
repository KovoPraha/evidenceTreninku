<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session_security.php';
app_session_start();
header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/includes/init.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new LogicException('Databáze není dostupná.');
}
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/roster_whatsapp_admin.php';
require_once __DIR__ . '/includes/roster_target_selector.php';

try {
    rosterWhatsappActor($pdo);
} catch (DomainException $exception) {
    http_response_code(403);
    exit('Přístup odepřen.');
}

$defaults = ['id' => 0, 'version' => 0, 'name' => '', 'purpose' => '', 'contact' => '', 'invite_url' => '',
    'kind' => 'team', 'status' => 'draft', 'athletes' => 0, 'guardians' => 0, 'team_ids' => [],
    'starts_on' => '', 'ends_on' => '', 'event_id' => 0, 'event_only' => 0];
$form = $defaults;
$error = '';
$preview = null;
$teams = [];
$digest = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Platnost formuláře vypršela.');
    }
    $form = array_intersect_key($_POST, $defaults) + $defaults;
    try {
        [$values, $teams] = rosterWhatsappForm($form);
        $digest = hash_hmac('sha256', serialize([$values, $teams, (int)$form['id'], (int)$form['version']]), csrf_token());
        $action = $_POST['action'] ?? '';
        if ($action === 'preview' || ($form['status'] === 'published' && !hash_equals($digest, (string)($_POST['preview_hash'] ?? '')))) {
            $preview = rosterWhatsappPreview($pdo, $values, $teams);
        } elseif ($action === 'save') {
            $id = rosterWhatsappSave($pdo, $form);
            header('Location: roster_whatsapp_admin.php?edit=' . $id . '&saved=1', true, 303);
            exit;
        } else {
            throw new InvalidArgumentException('Neznámá akce.');
        }
    } catch (DomainException $exception) {
        http_response_code(403);
        exit('Přístup odepřen.');
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        $error = $exception->getCode() === '23000' ? 'Zkontrolujte přiřazení a zda už tato pozvánka není u jiné skupiny.'
            : 'Změnu se nepodařilo uložit. Obnovte seznam a zopakujte akci.';
        error_log('WhatsApp admin database operation failed (' . $exception->getCode() . ')');
    }
} elseif (isset($_GET['edit'])) {
    $query = $pdo->prepare('SELECT * FROM roster_whatsapp_groups WHERE id=?');
    $query->execute([(int)$_GET['edit']]);
    $record = $query->fetch(PDO::FETCH_ASSOC);
    if (!$record) {
        http_response_code(404);
        exit('Skupina nenalezena.');
    }
    $query = $pdo->prepare('SELECT team_id FROM roster_whatsapp_targets WHERE group_id=?');
    $query->execute([$record['id']]);
    $form = $record + ['team_ids' => array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN))];
    $form['event_only'] = $record['event_id'] && !$form['team_ids'];
}

$today = rosterWhatsappToday();
$teamNames = $pdo->query("SELECT id,name FROM club_teams WHERE status='active' ORDER BY name,id")->fetchAll(PDO::FETCH_KEY_PAIR);
$events = $pdo->query("SELECT id,name FROM club_events WHERE status NOT IN ('cancelled','archived') AND planning_status<>'cancelled' ORDER BY name,id")->fetchAll(PDO::FETCH_KEY_PAIR);
if ($form['event_id'] && !isset($events[$form['event_id']])) {
    $events[$form['event_id']] = 'Původní akce je uzavřená pro pozvánky. Vyberte jiné omezení nebo skupinu archivujte.';
}
$filterState = (string)($_GET['state'] ?? '');
$filterTeam = (int)($_GET['team'] ?? 0);
$filterFor = (string)($_GET['audience'] ?? '');
$where = [];
$params = [];
if (isset(ROSTER_WHATSAPP_STATES[$filterState])) {
    $where[] = 'g.status=?';
    $params[] = $filterState;
}
if ($filterTeam) {
    $where[] = 'EXISTS (SELECT 1 FROM roster_whatsapp_targets t WHERE t.group_id=g.id AND t.team_id=?)';
    $params[] = $filterTeam;
}
if (in_array($filterFor, ['athletes', 'guardians'], true)) {
    $where[] = 'g.' . $filterFor . '=1';
}
$query = $pdo->prepare('SELECT g.id,g.name,g.status,g.starts_on,g.ends_on,g.athletes,g.guardians FROM roster_whatsapp_groups g '
    . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY g.name,g.id');
$query->execute($params);
$listing = $query->fetchAll(PDO::FETCH_ASSOC);
function whatsappOptions(array $options, mixed $selected): void
{
    foreach ($options as $key => $label) {
        echo '<option value="' . rosterWhatsappH($key) . '"' . ((string)$key === (string)$selected ? ' selected' : '')
            . '>' . rosterWhatsappH($label) . '</option>';
    }
}
?>
<!doctype html>
<html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Skupiny WhatsApp</title><link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css"></head>
<body><?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4">
<h1>Skupiny WhatsApp</h1>
<p><a href="roster_whatsapp_admin.php#skupina">Přidat skupinu</a> · <a href="kis_roster_hierarchy_admin.php">Skupiny a soupisky</a></p>
<form method="get" class="d-flex flex-wrap gap-2 align-items-end mb-3">
<label>Soupiska<select name="team" class="form-select"><?php whatsappOptions([0 => 'Všechny soupisky'] + $teamNames, $filterTeam); ?></select></label>
<label>Publikum<select name="audience" class="form-select"><?php whatsappOptions(['' => 'Všichni', 'athletes' => 'Sportovci', 'guardians' => 'Rodiče'], $filterFor); ?></select></label>
<label>Stav<select name="state" class="form-select"><?php whatsappOptions(['' => 'Všechny stavy'] + ROSTER_WHATSAPP_STATES, $filterState); ?></select></label>
<button class="btn btn-outline-secondary">Filtrovat</button>
</form>
<?php if (!$listing): ?><p>Výběru neodpovídá žádná skupina.</p><?php endif; ?>
<ul class="list-group mb-4">
<?php foreach ($listing as $row):
    $state = ROSTER_WHATSAPP_STATES[$row['status']];
    if ($row['status'] === 'published') {
        if ($row['ends_on'] && $row['ends_on'] < $today) {
            $state = 'Po skončení';
        } elseif ($row['starts_on'] && $row['starts_on'] > $today) {
            $state = 'Naplánovaná';
        }
    }
    ?>
<li class="list-group-item"><a href="?edit=<?= (int)$row['id'] ?>#skupina"><?= rosterWhatsappH($row['name']) ?></a>
 · <?= rosterWhatsappH($state) ?> · <?= implode(', ', array_filter([$row['athletes'] ? 'Sportovci' : '', $row['guardians'] ? 'Rodiče' : ''])) ?></li>
<?php endforeach; ?>
</ul>
<section id="skupina"><h2 class="h4"><?= $form['id'] ? 'Upravit skupinu' : 'Nová skupina' ?></h2>
<?php if (isset($_GET['saved']) && !$error && $_SERVER['REQUEST_METHOD'] === 'GET'): ?><p role="status" class="alert alert-success">Skupina uložena.</p><?php endif; ?>
<?php if ($error): ?><p role="alert" class="alert alert-danger"><?= rosterWhatsappH($error) ?></p><?php endif; ?>
<form method="post" action="roster_whatsapp_admin.php#skupina" class="card card-body d-grid gap-3">
<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)$form['id'] ?>"><input type="hidden" name="version" value="<?= (int)$form['version'] ?>">
<label>Název<input name="name" class="form-control" maxlength="120" required value="<?= rosterWhatsappH($form['name']) ?>"></label>
<label>K čemu skupina slouží<input name="purpose" class="form-control" maxlength="500" value="<?= rosterWhatsappH($form['purpose']) ?>"></label>
<label>Kontakt na správce pro rodiny<input name="contact" class="form-control" maxlength="160" value="<?= rosterWhatsappH($form['contact']) ?>"></label>
<label>Odkaz na pozvánku z WhatsAppu<input name="invite_url" class="form-control" type="url" autocomplete="off" value="<?= rosterWhatsappH($form['invite_url']) ?>"></label>
<div class="d-flex flex-wrap gap-3">
<label>Typ<select class="form-select" name="kind"><?php whatsappOptions(ROSTER_WHATSAPP_KINDS, $form['kind']); ?></select></label>
<label>Stav<select class="form-select" name="status"><?php whatsappOptions(ROSTER_WHATSAPP_STATES, $form['status']); ?></select></label>
<label>Zobrazit od<input type="date" name="starts_on" class="form-control" value="<?= rosterWhatsappH($form['starts_on']) ?>"></label>
<label>Zobrazit do včetně<input type="date" name="ends_on" class="form-control" value="<?= rosterWhatsappH($form['ends_on']) ?>"></label>
</div>
<fieldset><legend class="h6">Komu skupinu zobrazit</legend>
<?php foreach (['athletes' => 'Sportovci', 'guardians' => 'Rodiče'] as $key => $label): ?>
<label class="me-3"><input type="checkbox" name="<?= $key ?>" value="1" <?= $form[$key] ? 'checked' : '' ?>> <?= $label ?></label>
<?php endforeach; ?></fieldset>
<fieldset><legend class="h6">Soupisky</legend><p>Výběr nadřazené skupiny zahrne i její platné podskupiny.</p>
<?= rosterTargetSelectorHtml($pdo, $today, array_map('intval', (array)$form['team_ids'])) ?>
</fieldset>
<label>Omezit na potvrzené účastníky akce<select name="event_id" class="form-select">
<?php whatsappOptions([0 => 'Všichni z vybraných soupisek'] + $events, $form['event_id']); ?></select></label>
<label><input type="checkbox" name="event_only" value="1" <?= $form['event_only'] ? 'checked' : '' ?>>
Všichni potvrzení účastníci vybrané akce (ponechte soupisky prázdné)</label>
<?php if ($preview): ?>
<div class="alert alert-info" role="status"><h3 class="h6">Náhled · <?= rosterWhatsappH($form['name']) ?></h3>
<p><?= rosterWhatsappH($form['purpose']) ?> · Kontakt: <?= rosterWhatsappH($form['contact']) ?></p>
<?php if ($form['event_id']): ?><p>Potvrzení účastníci: <?= rosterWhatsappH($events[$form['event_id']]) ?></p><?php endif; ?>
<?php if ($teams): ?><p>Soupisky: <?= rosterWhatsappH(implode(', ', array_intersect_key($teamNames, array_flip($teams)))) ?></p><?php endif; ?>
<p class="mb-0">Dosah k <?= rosterWhatsappH($preview['date']) ?> podle dnes ověřených účtů:
<?= $preview['athletes'] ?> sportovců, <?= $preview['guardians'] ?> rodičovských účtů.</p>
<?php if (!$preview['athletes'] && !$preview['guardians']): ?><strong>Skupinu podle tohoto výběru nikdo neuvidí.</strong><?php endif; ?>
</div>
<input type="hidden" name="preview_hash" value="<?= rosterWhatsappH($digest) ?>">
<?php endif; ?>
<div><button name="action" value="preview" class="btn btn-outline-primary">Náhled</button>
<button name="action" value="save" class="btn btn-primary"><?= $form['status'] === 'published' && !$preview ? 'Zkontrolovat zveřejnění' : 'Uložit skupinu' ?></button></div>
</form></section></main></body></html>
