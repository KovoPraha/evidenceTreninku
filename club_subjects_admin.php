<?php
declare(strict_types=1);
require_once __DIR__.'/includes/init.php';
require_once __DIR__.'/csrf_helper.php';
require_once __DIR__.'/includes/ui_shell.php';
require_once __DIR__.'/includes/member_roster_admin.php';
require_once __DIR__.'/includes/club_subject_membership.php';
require_once __DIR__.'/includes/club_subject_pilot.php';
if (!isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(503);
    exit('Databáze není dostupná.');
}
if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php');
    exit;
}
staffRequireActivePosition('registrar');
try {
    memberRosterActor($pdo);
    operationalCaseActor($pdo, (int)$_SESSION['trener_id'], 'registrar');
} catch (DomainException $e) {
    http_response_code(403);
    exit('Přístup odepřen.');
}
header('Cache-Control: no-store');
function csa(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csaMode(string $name, string $mode): void
{
    echo '<select class="form-select form-select-sm" name="'.csa($name).'">';
    foreach (['auto' => 'Podle soupisky','include' => 'Ruční zařazení','exclude' => 'Ruční vyloučení'] as $k => $label) {
        echo '<option value="'.$k.'"'.($k === $mode ? ' selected' : '').'>'.csa($label).'</option>';
    }
    echo '</select>';
}
function csaReason(): void
{
    echo '<label class="form-label">Důvod změny <input class="form-control" name="reason" required maxlength="1000"></label>';
}
function csaStatus(?array $current, ?array $archived): string
{
    if ($current) {
        return $current['status'] === 'review' ? 'K vyřešení' : ($current['primary'] ? 'Primární' : 'Vedlejší');
    }
    return $archived ? 'Archivní' : '—';
}
$today = clubSubjectToday();
$errors = [];
$preview = null;
$available = clubSubjectAvailable($pdo);
$date = $today;
$dateValid = true;
$person = max(0, (int)($_GET['person'] ?? $_POST['person'] ?? 0));
try {
    $date = clubSubjectDate((string)($_GET['on'] ?? $today));
} catch (InvalidArgumentException $e) {
    $dateValid = false;
    $errors[] = $e->getMessage();
}
$actor = (int)$_SESSION['trener_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $available) {
    try {
        if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
            throw new DomainException('Formulář vypršel.');
        }
        $action = (string)($_POST['action'] ?? '');
        $reason = (string)($_POST['reason'] ?? '');
        if ($action === 'subject') {
            clubSubjectSave($pdo, $actor, (int)($_POST['id'] ?? 0), (string)($_POST['ico'] ?? ''), (string)($_POST['name'] ?? ''), $reason);
        } elseif ($action === 'section') {
            clubSubjectSaveSection($pdo, $actor, (int)($_POST['id'] ?? 0), (int)($_POST['subject'] ?? 0), (string)($_POST['name'] ?? ''), $reason);
        } elseif ($action === 'mapping') {
            $team = (int)($_POST['team'] ?? 0);
            $subject = (int)($_POST['subject'] ?? 0) ?: null;
            $section = (int)($_POST['section'] ?? 0) ?: null;
            $when = (string)($_POST['effective_on'] ?? '');
            if (empty($_POST['fingerprint'])) {
                $preview = clubSubjectMappingPreview($pdo, $team, $subject, $section, $when);
                $preview['reason'] = clubSubjectText($reason, 1000, 'Důvod');
            } else {
                clubSubjectSaveMapping($pdo, $actor, $team, $subject, $section, $when, $reason, (string)$_POST['fingerprint']);
            }
        } elseif ($action === 'person') {
            clubSubjectSavePerson(
                $pdo,
                $actor,
                $person,
                $today,
                (array)($_POST['mode'] ?? []),
                (array)($_POST['section_mode'] ?? []),
                (int)($_POST['primary'] ?? 0),
                $reason,
                (string)($_POST['revision'] ?? '')
            );
        } else {
            throw new DomainException('Neznámá změna.');
        }
        if (!$preview) {
            $_SESSION['club_subject_notice'] = 'Změna byla uložena.';
            header('Location: club_subjects_admin.php'.($person ? '?person='.$person : ''), true, 303);
            exit;
        }
    } catch (InvalidArgumentException|DomainException $e) {
        $errors[] = $e->getMessage();
    } catch (Throwable $e) {
        error_log('club_subjects_admin: '.$e->getMessage());
        $errors[] = 'Změnu se nepodařilo uložit.';
    }
}
$notice = (string)($_SESSION['club_subject_notice'] ?? '');
unset($_SESSION['club_subject_notice']);
$people = [];
$ctx = ['subjects' => [],'sections' => [],'rules' => []];
$teams = [];
$results = [];
$selected = null;
$filter = (string)($_GET['status'] ?? 'active');
$subjectFilter = max(0, (int)($_GET['subject'] ?? 0));
$rosterFilter = max(0, (int)($_GET['roster'] ?? 0));
$search = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
$page = max(1, (int)($_GET['page'] ?? 1));
$area = 0;
$active = 0;
$archive = 0;
$review = 0;
$pilot = null;
$mapTeam = max(0, (int)($_GET['map_team'] ?? 0));
if ($available) {
    try {
        $pdo->beginTransaction();
        $people = $pdo->query('SELECT id,jmeno,prijmeni FROM sportovci ORDER BY prijmeni,jmeno,id')->fetchAll(PDO::FETCH_ASSOC);
        $ctx = clubSubjectContext($pdo);
        $teams = $pdo->query("SELECT t.id,t.name,t.code,t.status,s.code AS season FROM club_teams t
            JOIN club_seasons s ON s.id=t.season_id WHERE t.team_kind='roster' ORDER BY t.name,t.id")->fetchAll(PDO::FETCH_ASSOC);
        $pdo->commit();
        $pilot = clubSubjectPilotInitialize($ctx, $teams, $date);
        foreach ($people as $row) {
            $p = clubSubjectProject($ctx, (int)$row['id'], $date);
            clubSubjectPilotRecord($pilot, $p);
            if ($p['area_active']) {
                $area++;
            }
            if ($p['status'] === 'active') {
                $active++;
            }
            if ($p['status'] === 'archived') {
                $archive++;
            }
            if ($p['status'] === 'review' || $p['unmapped']) {
                $review++;
            }
            if ((int)$row['id'] === $person) {
                $selected = [$row,$p];
            }
            if ($search !== '' && mb_stripos($row['prijmeni'].' '.$row['jmeno'].' '.$row['id'], $search) === false
                && mb_stripos($row['jmeno'].' '.$row['prijmeni'], $search) === false) {
                continue;
            }
            if ($rosterFilter && !array_filter($p['rosters'], static fn ($r) => (int)$r['team_id'] === $rosterFilter && $r['valid_from'] <= $date)) {
                continue;
            }
            if ($subjectFilter && !isset($p['current'][$subjectFilter]) && !isset($p['archived'][$subjectFilter])) {
                continue;
            }
            $filterStatus = $subjectFilter ? ($p['current'][$subjectFilter]['status'] ?? (isset($p['archived'][$subjectFilter]) ? 'archived' : 'none')) : $p['status'];
            if ($filter === 'review' ? ($filterStatus !== 'review' && !$p['unmapped']) : ($filter !== 'all' && $filterStatus !== $filter)) {
                continue;
            }
            $results[] = [$row,$p];
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('club_subjects_read: '.$e->getMessage());
        $available = false;
    }
}
if (isset($_GET['export'])) {
    $export = (string)$_GET['export'];
    if (!$available || !$dateValid || !in_array($export, ['active','archived','grant','pilot'], true)
        || ($subjectFilter && !isset($ctx['subjects'][$subjectFilter]))) {
        http_response_code(400);
        exit('Export není dostupný.');
    }
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="clenstvi-'.$export.'-'.$date.'.csv"');
    $out = fopen('php://output', 'wb');
    fwrite($out, "\xEF\xBB\xBF");
    if ($export === 'pilot') {
        fputcsv($out, ['Ke dni','ID soupisky','Soupiska','Kód','Sezóna','Stav soupisky','Mapa','Subjekt','IČO','Oddíl','Platí od',
            'Současné osoby','Bývalé osoby','Osoby s mezerou v mapě','Návrh subjektu','Návrh platnosti od','Důvod / poznámka'], ';', '"', '');
        foreach (clubSubjectPilotCsvRows($pilot) as $row) {
            fputcsv($out, array_map('clubSubjectCsvCell', $row), ';', '"', '');
        }
        fclose($out);
        exit;
    }
    fputcsv($out, ['ID osoby','Příjmení','Jméno','Subjekt','IČO','Oddíly','Primární','Stav','Od','Ke dni / do'], ';', '"', '');
    foreach (clubSubjectExportRows($people, $ctx, $date, $export, $subjectFilter) as $row) {
        fputcsv($out, array_map('clubSubjectCsvCell', $row), ';', '"', '');
    }
    fclose($out);
    exit;
}
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Subjekty a členství</title><?php appUiAssets(); ?></head>
<body class="bg-light"><?php include __DIR__.'/hlavicka.php'; ?>
<main class="container-fluid px-lg-4 py-4">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
<h1 class="h4">Subjekty a členství</h1>
<a href="sprava_sportovcu.php" class="btn btn-outline-secondary btn-sm">Evidence osob</a>
</div>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?=csa($e)?></div><?php endforeach; ?>
<?php if ($notice): ?><div class="alert alert-success"><?=csa($notice)?></div><?php endif; ?>
<?php if (!$available): ?><p class="alert alert-warning">Evidence subjektů zatím není dostupná. Je potřebná databázová migrace nebo kontrola dostupnosti.</p>
<?php else: ?>
<p class="text-secondary">Členství je nezávislé na platbách. Účast v areálu není právním členstvím v Kovo Praha.</p>
<div class="row g-2 mb-3"><?php foreach (['Sportovci v areálu' => $area,'Aktivní osoby' => $active,'Pouze archivní' => $archive,'Ke kontrole' => $review] as $label => $n): ?>
<div class="col-6 col-lg-3"><div class="card card-body"><span class="text-secondary"><?=csa($label)?></span><strong class="fs-4"><?=csa($n)?></strong></div></div><?php endforeach; ?></div>
<details class="card mb-3" open>
    <summary class="card-header fw-semibold">Pilotní kontrola mapy soupisek k <?= csa($date) ?></summary>
    <div class="card-body">
        <form method="get" class="d-flex flex-wrap gap-2 align-items-end mb-3">
            <label class="form-label mb-0">Rozhodné datum
                <input type="date" name="on" value="<?= csa($date) ?>" class="form-control" required>
            </label>
            <button type="submit" class="btn btn-outline-primary">Přepočítat</button>
        </form>
        <p class="text-secondary">
            Čtecí kontrola pokrytí; počty vycházejí z doložených období soupisek a rozhodnutí.
            Výstup není potvrzení podmínek žádné grantové výzvy.
        </p>
        <div class="row g-2 mb-3">
            <?php foreach ([
                'Osoby v areálu s primárním podkladem' => $pilot['area_ready'],
                'Osoby v areálu bez úplné mapy' => $pilot['area_unmapped'],
                'Osoby v areálu bez primárního subjektu' => $pilot['area_no_primary'],
                'Konfliktní členství' => $pilot['conflicts'],
                'Bývalé osoby areálu' => $pilot['former_area'],
                'Osoby s mezerou v mapě období' => $pilot['historical_gap'],
                'Primární podklad celkem' => $pilot['grant_ready'],
                'Z toho bez aktivní soupisky' => $pilot['grant_outside_area'],
            ] as $label => $value): ?>
                <div class="col-6 col-lg-3"><div class="border rounded p-2 h-100">
                    <div class="small text-secondary"><?= csa($label) ?></div>
                    <strong class="fs-5"><?= csa($value) ?></strong>
                </div></div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="h6 mb-0">Pokrytí soupisek</h2>
            <a class="btn btn-outline-secondary btn-sm"
               href="?<?= csa(http_build_query(['on' => $date, 'export' => 'pilot'])) ?>">Export mapy CSV bez osobních údajů</a>
        </div>
        <p class="small text-secondary">
            Počty v řádcích se mohou překrývat. Bývalá osoba již v konkrétní soupisce k datu není;
            mezera znamená alespoň jeden doložený den bez mapy. Neznámá či chybějící historická data nelze vyčíslit.
        </p>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr>
                    <th>Soupiska / sezóna</th><th>Mapa k datu</th><th>Platí od</th>
                    <th>Současné osoby</th><th>Bývalé osoby</th><th>Osoby s mezerou</th><th>Akce</th>
                </tr></thead>
                <tbody>
                <?php foreach ($pilot['teams'] as $team): ?>
                    <tr>
                        <td><?= csa($team['name']) ?><div class="small text-secondary">
                            <?= csa($team['season'].' · '.$team['code'].' · #'.$team['id'].' · '.$team['status']) ?>
                        </div></td>
                        <td>
                            <?php if ($team['mapping'] === 'mapped'): ?>
                                <?= csa($team['subject']) ?><div class="small text-secondary">
                                    <?= csa($team['ico'].' '.$team['section']) ?>
                                </div>
                            <?php else: ?>
                                <span class="badge text-bg-warning">
                                    <?= $team['mapping'] === 'unmapped_explicit' ? 'Výslovně odmapováno' : 'Bez mapování' ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><?= csa($team['effective_on'] ?: '—') ?></td>
                        <td><?= csa($team['current']) ?></td>
                        <td><?= csa($team['former']) ?></td>
                        <td class="<?= $team['historical_gap'] ? 'text-danger fw-semibold' : '' ?>">
                            <?= csa($team['historical_gap']) ?>
                        </td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm"
                               href="?<?= csa(http_build_query(['on' => $date, 'map_team' => $team['id']])) ?>#subject-map">Mapovat</a>
                            <a class="btn btn-outline-secondary btn-sm"
                               href="?<?= csa(http_build_query(['on' => $date, 'roster' => $team['id'], 'status' => 'all'])) ?>#subject-people">Osoby</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$pilot['teams']): ?>
                    <tr><td colspan="7">Nebyla nalezena žádná přímá soupiska.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <h2 class="h6">Kontrola počtů subjektů</h2>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Subjekt</th><th>Aktivní členství</th><th>Archivní členství</th><th>Primární podklad</th></tr></thead>
                <tbody>
                <?php foreach ($pilot['subjects'] as $subject): ?>
                    <tr>
                        <td><?= csa($subject['name'].' · '.$subject['ico']) ?></td>
                        <td><?= csa($subject['active']) ?></td>
                        <td><?= csa($subject['archived']) ?></td>
                        <td><?= csa($subject['grant']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$pilot['subjects']): ?>
                    <tr><td colspan="4">Nejdříve přidejte ověřené subjekty.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</details>

<details id="subject-map" class="card mb-3" <?= ($preview || $mapTeam) ? 'open' : '' ?>>
<summary class="card-header fw-semibold">Registr subjektů, oddíly a mapování soupisek</summary><div class="card-body">
<div class="row g-3"><section class="col-xl-4"><h2 class="h6">Subjekty (vlastní IČO)</h2>
<?php foreach (array_merge(array_values($ctx['subjects']), [['id' => 0,'name' => '','ico' => '']]) as $s): ?>
<form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="subject"><input type="hidden" name="id" value="<?=csa($s['id'])?>">
<label class="form-label">Název<input name="name" class="form-control" maxlength="160" required value="<?=csa($s['name'])?>"></label>
<label class="form-label">IČO<input name="ico" class="form-control" pattern="[0-9]{8}" maxlength="8" inputmode="numeric" required value="<?=csa($s['ico'])?>"></label>
<?php csaReason(); ?> <button class="btn btn-primary btn-sm"><?=$s['id'] ? 'Uložit' : 'Přidat subjekt'?></button></form>
<?php endforeach; ?></section>
<section class="col-xl-4"><h2 class="h6">Oddíly v subjektu</h2>
<?php foreach (array_merge(array_values($ctx['sections']), [['id' => 0,'subject_id' => 0,'name' => '']]) as $s): ?>
<form method="post" class="border rounded p-2 mb-2"><?=csrf_field()?><input type="hidden" name="action" value="section"><input type="hidden" name="id" value="<?=csa($s['id'])?>">
<label class="form-label">Subjekt<select class="form-select" name="subject" required>
<option value="">Vyberte</option>
<?php foreach ($ctx['subjects'] as $id => $sub): if ($s['id'] && $id != (int)$s['subject_id']) {
    continue;
} ?><option value="<?=$id?>" <?=$id == (int)$s['subject_id'] ? 'selected' : ''?>><?=csa($sub['name'])?></option><?php endforeach;?></select></label>
<label class="form-label">Oddíl<input name="name" class="form-control" maxlength="160" required value="<?=csa($s['name'])?>">
</label>
<?php csaReason(); ?> <button class="btn btn-primary btn-sm">
<?=$s['id'] ? 'Uložit' : 'Přidat oddíl'?>
</button>
</form>
<?php endforeach; ?></section>
<section class="col-xl-4"><h2 class="h6">Mapování skutečné soupisky</h2>
<form method="post" class="border rounded p-2"><?=csrf_field()?><input type="hidden" name="action" value="mapping">
<label class="form-label d-block">Soupiska<select class="form-select" name="team" required>
<option value="">Vyberte</option>
<?php foreach ($teams as $t):?>
<option value="<?=csa($t['id'])?>" <?=(int)$t['id'] === $mapTeam ? 'selected' : ''?>>
<?=csa($t['name'].' · '.$t['season'].' · #'.$t['id'])?>
</option>
<?php endforeach;?>
</select>
</label>
<label class="form-label d-block">Subjekt<select name="subject" class="form-select">
<option value="0">Bez mapování</option>
<?php foreach ($ctx['subjects'] as $id => $s):?>
<option value="<?=$id?>">
<?=csa($s['name'])?>
</option>
<?php endforeach;?>
</select>
</label>
<label class="form-label d-block">Oddíl<select name="section" class="form-select">
<option value="0">Bez oddílu</option>
<?php foreach ($ctx['sections'] as $id => $s):?>
<option value="<?=$id?>">
<?=csa($ctx['subjects'][(int)$s['subject_id']]['name'].' / '.$s['name'])?>
</option>
<?php endforeach;?>
</select>
</label>
<label class="form-label">Platí od<input class="form-control" type="date" name="effective_on" value="<?=csa($today)?>" required>
</label>
<?php csaReason(); ?> <button class="btn btn-outline-primary btn-sm">Náhled dopadu</button>
</form>
<?php if ($preview): ?><form method="post" class="alert alert-warning mt-2"><?=csrf_field()?><input type="hidden" name="action" value="mapping">
<?php foreach (['team' => $preview['team']['id'],
    'subject' => $preview['subject'] ?? 0,'section' => $preview['section'] ?? 0,
    'effective_on' => $preview['date'],'reason' => $preview['reason'],
    'fingerprint' => $preview['fingerprint']] as $k => $v):?>
<input type="hidden" name="<?=csa($k)?>" value="<?=csa($v)?>">
<?php endforeach;?>
<strong>
<?=csa($preview['team']['name'])?>
</strong> → <?=csa($ctx['subjects'][$preview['subject']]['name'] ?? 'Bez mapování')?> <?=csa($ctx['sections'][$preview['section']]['name'] ?? '')?>
<br>Platnost od <?=csa($preview['date'])?>; osob na soupisce k tomuto dni: <?=csa($preview['count'])?>.
Ke dni <?=csa($preview['reference'])?> změněných osob: <?=csa($preview['changed'])?>; k vyřešení: <?=csa($preview['conflicts'])?>. Změna ovlivní i další data dle období platnosti.
<button class="btn btn-warning btn-sm mt-2">Potvrdit mapování</button></form><?php endif; ?>
<details class="mt-3">
<summary>Historie mapování</summary>
<ul class="small list-unstyled">
<?php foreach ($teams as $t): foreach (array_reverse($ctx['rules'][(int)$t['id']] ?? []) as $rule):?>
<li class="border-bottom py-1">
<?=csa($t['name'].' — '.$rule['effective_on'].' → '.($ctx['subjects'][(int)$rule['subject_id']]['name'] ?? 'Bez mapování')
    .' / '.($ctx['sections'][(int)$rule['section_id']]['name'] ?? '').' — '.$rule['reason'])?>
</li>
<?php endforeach; endforeach;?>
</ul>
</details>
</section></div></div></details>
<?php if ($selected): [$who,$p] = $selected; ?>
<section class="card mb-3">
<div class="card-header d-flex justify-content-between">
<h2 class="h6 mb-0">
<?=csa($who['prijmeni'].' '.$who['jmeno'])?> · #<?=csa($who['id'])?>
</h2>
<a href="club_subjects_admin.php?<?=csa(http_build_query(['on' => $date]))?>">Zavřít</a>
</div>
<div class="card-body">
<?php if ($p['unmapped']): ?><p class="alert alert-warning">Bez mapování: <?=csa(implode(', ', array_column($p['unmapped'], 'team_name')))?></p><?php endif;?>
<?php if ($date === $today): ?>
<form method="post">
<?=csrf_field()?>
<input type="hidden" name="action" value="person">
<input type="hidden" name="person" value="<?=$person?>">
<input type="hidden" name="revision" value="<?=csa($p['revision'])?>">
<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Subjekt / oddíl</th><th>Stav</th><th>Ruční rozhodnutí</th><th>Primární subjekt</th></tr></thead><tbody>
<?php foreach ($ctx['subjects'] as $id => $s):?>
<tr>
<th>
<?=csa($s['name'])?>
</th>
<td>
<?=csa(csaStatus($p['current'][$id] ?? null, $p['archived'][$id] ?? null))?>
</td>
<td>
<?php csaMode('mode['.$id.']', $p['overrides'][$id][0] ?? 'auto');?>
</td>
<td>
<input aria-label="Primární <?=csa($s['name'])?>" type="radio" name="primary" value="<?=$id?>" <?=$p['primary'] === $id ? 'checked' : ''?>>
</td>
</tr>
<?php foreach ($ctx['sections'] as $sec => $ss): if ((int)$ss['subject_id'] !== $id) {
    continue;
}?>
<tr>
<td class="ps-4">
<?=csa($ss['name'])?>
</td>
<td>
<?=in_array($sec, $p['current'][$id]['sections'] ?? [], true) ? 'Zařazen' : '—'?>
</td>
<td>
<?php csaMode('section_mode['.$sec.']', $p['overrides'][$id][$sec] ?? 'auto');?>
</td>
<td>
</td>
</tr>
<?php endforeach; endforeach;?>
</tbody>
</table>
</div>
<label class="d-block mb-2">
<input type="radio" name="primary" value="0" <?=$p['primary'] === 0 ? 'checked' : ''?>> Automaticky určit, je-li to jednoznačné</label>
<?php csaReason();?> <button class="btn btn-primary btn-sm">Uložit rozhodnutí</button>
</form>
<?php else: ?>
<p>Historie k <?=csa($date)?> je pouze ke čtení.</p>
<?php endif;?>
<h3 class="h6 mt-3">Historie členství k vybranému datu</h3>
<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>Subjekt</th>
<th>Od</th>
<th>Do / ke dni</th>
<th>Stav v období</th>
<th>Oddíly</th>
<th>Soupisky</th>
</tr>
</thead>
<tbody>
<?php foreach (array_reverse($p['history']) as $row):?>
<tr>
<td>
<?=csa($ctx['subjects'][$row['subject_id']]['name'])?>
</td>
<td>
<?=csa($row['valid_from'])?>
</td>
<td>
<?=csa($row['valid_to'])?>
</td>
<td>
<?=csa(csaStatus($row, null))?>
</td>
<td>
<?=csa(implode(', ', array_map(fn ($id) => $ctx['sections'][$id]['name'] ?? '', $row['sections'])))?>
</td>
<td>
<?=csa(implode(', ', $row['teams']))?>
</td>
</tr>
<?php endforeach;?>
</tbody>
</table>
</div>
<h3 class="h6">Audit ručních rozhodnutí</h3><ul class="small">
<?php foreach (array_reverse($ctx['manual'][$person] ?? []) as $e): if ($e['effective_on'] > $date) {
    continue;
} ?>
<li>
<?=csa($e['effective_on'].' · '.$ctx['subjects'][(int)$e['subject_id']]['name']
    .' / '.($ctx['sections'][(int)$e['section_id']]['name'] ?? '').' · '.([
        'auto' => 'Podle soupisky','include' => 'Zařazení','exclude' => 'Vyloučení',
    ][$e['mode']] ?? $e['mode']).' · '.$e['reason'].' · správce #'.$e['actor_trainer_id'])?>
</li>
<?php endforeach;?>
<?php foreach (array_reverse($ctx['primary'][$person] ?? []) as $e): if ($e['effective_on'] > $date) {
    continue;
} ?>
<li><?=csa($e['effective_on'].' · primární: '.($ctx['subjects'][(int)$e['subject_id']]['name'] ?? 'žádný').' · '.$e['reason'].' · správce #'.$e['actor_trainer_id'])?></li><?php endforeach;?>
</ul><h3 class="h6">Zdrojové soupisky</h3><ul class="small"><?php foreach (array_reverse($p['rosters']) as $r): if ($r['valid_from'] > $date) {
    continue;
}?><li><?=csa($r['team_name'].' — '.$r['valid_from'].' až '.($r['valid_to'] ?? 'dosud'))?></li><?php endforeach;?></ul>
</div></section><?php endif;?>
<form id="subject-people" method="get" class="row g-2 mb-3 align-items-end">
<div class="col-md-3"><label class="form-label">Hledat osobu<input class="form-control" name="q" value="<?=csa($search)?>"></label></div>
<div class="col-md-2"><label class="form-label">Ke dni<input class="form-control" type="date" name="on" value="<?=csa($date)?>"></label></div>
<div class="col-md-2">
<label class="form-label">Stav<select class="form-select" name="status">
<?php foreach (['all' => 'Vše','active' => 'Aktivní','archived' => 'Archivní osoby','review' => 'Ke kontrole','none' => 'Bez členství'] as $k => $v):?>
<option value="<?=$k?>" <?=$filter === $k ? 'selected' : ''?>>
<?=csa($v)?>
</option>
<?php endforeach;?>
</select>
</label>
</div>
<div class="col-md-3">
<label class="form-label">Subjekt<select class="form-select" name="subject">
<option value="0">Všechny</option>
<?php foreach ($ctx['subjects'] as $id => $s):?>
<option value="<?=$id?>" <?=$id === $subjectFilter ? 'selected' : ''?>>
<?=csa($s['name'])?>
</option>
<?php endforeach;?>
</select>
</label>
</div>
<div class="col-md-3">
<label class="form-label">Historická soupiska<select class="form-select" name="roster">
<option value="0">Všechny</option>
<?php foreach ($teams as $t):?>
<option value="<?=csa($t['id'])?>" <?=$rosterFilter === (int)$t['id'] ? 'selected' : ''?>>
<?=csa($t['name'])?>
</option>
<?php endforeach;?>
</select>
</label>
</div>
<div class="col-md-2 mb-2"><button class="btn btn-primary">Zobrazit</button></div></form>
<div class="d-flex gap-2 flex-wrap mb-2">
<?php foreach (['active' => 'Aktivní členství CSV','archived' => 'Archivní členství CSV','grant' => 'Primární členství CSV (podklad pro granty)'] as $k => $v):?>
<a class="btn btn-outline-secondary btn-sm" href="?<?=csa(http_build_query(['on' => $date,'subject' => $subjectFilter,'export' => $k]))?>">
<?=csa($v)?>
</a>
<?php endforeach;?>
</div>
<p class="small text-secondary">Export podle data a subjektu, nikoli hledaného jména nebo historické soupisky.
    Grantový podklad obsahuje nejvýše jeden subjekt na osobu; další podmínky výzvy se zde neposuzují.</p>
<div class="table-responsive bg-white border rounded">
<table class="table table-hover table-sm align-middle mb-0">
<thead>
<tr>
<th>Osoba</th>
<th>Areál</th>
<th>Stav</th>
<?php foreach ($ctx['subjects'] as $s):?>
<th>
<?=csa($s['name'])?>
</th>
<?php endforeach;?>
</tr>
</thead>
<tbody>
<?php foreach (array_slice($results, ($page - 1) * 50, 50) as [$row,$p]):?>
<tr>
<td>
<a href="?<?=csa(http_build_query(['on' => $date,'subject' => $subjectFilter,'q' => $search,'roster' => $rosterFilter,'status' => $filter,'page' => $page,'person' => $row['id']]))?>">
<?=csa($row['prijmeni'].' '.$row['jmeno'])?>
</a>
</td>
<td>
<?=$p['area_active'] ? 'Ano' : '—'?>
</td>
<td>
<?=csa(['active' => 'Aktivní','archived' => 'Archivní','review' => 'Ke kontrole','none' => 'Bez členství'][$p['status']])?>
<?=$p['unmapped'] ? ' · bez mapování' : ''?>
</td>
<?php foreach ($ctx['subjects'] as $id => $s): $state = csaStatus($p['current'][$id] ?? null, $p['archived'][$id] ?? null);?>
<td>
<span class="badge text-bg-<?=match($state) {
    'Primární' => 'success','Vedlejší' => 'primary','Archivní' => 'secondary','K vyřešení' => 'warning',default => 'light'
}?>"><?=csa($state)?></span></td><?php endforeach;?></tr><?php endforeach;?>
</tbody>
</table>
</div>
<div class="d-flex gap-2 align-items-center mt-2">
<?php foreach ([$page - 1 => 'Předchozí',$page + 1 => 'Další'] as $n => $label): if ($n < 1 || ($n - 1) * 50 >= count($results)) {
    continue;
}?>
<a class="btn btn-outline-secondary btn-sm" href="?<?=csa(http_build_query(['on' => $date,'subject' => $subjectFilter,'q' => $search,'roster' => $rosterFilter,'status' => $filter,'page' => $n]))?>">
<?=csa($label)?>
</a>
<?php endforeach;?> <span>
<?=count($results)?> osob</span>
</div>
<?php endif; ?></main></body></html>
