<?php

declare(strict_types=1);

function tvActionFields(array $program): void
{
    echo csrf_field();
    ?>
    <input type="hidden" name="id" value="<?=(int)$program['id']?>">
    <input type="hidden" name="version" value="<?=(int)$program['lock_version']?>">
    <?php
}

function tvRenderSchedule(array $program, array $programs, array $onAir, int $now): void
{
    $route = (int)$program['id'];
    $start = tvScheduleDate($program['tv_starts_at']);
    $dateOnly = (bool)$program['tv_end_date_only'];
    $end = tvScheduleDate($program['tv_ends_at'], $dateOnly);
    $modeLabel = match ($program['tv_channel_mode']) {
        'auto' => 'Podle kalendáře',
        'stop' => 'Nouzově zastaveno',
        'manual' => 'Ruční vysílání programu č. ' . (int)$program['tv_override_id'],
        default => 'Přímé vysílání',
    };
    ?>
    <div class="row g-3 my-3">
        <?php if (!$program['archived']): ?>
            <section class="col-lg-7" aria-labelledby="tv-schedule-title">
                <div class="card h-100"><div class="card-body">
                    <h2 class="h5" id="tv-schedule-title">Platnost programu</h2>
                    <p class="mb-2"><strong><?=publicShellH(tvProgramStatus($program, $onAir, $now))?></strong></p>
                    <form method="post">
                        <?php tvActionFields($program); ?>
                        <label class="form-label" for="tv-channel-id">Adresa vysílání</label>
                        <select id="tv-channel-id" class="form-select mb-2" name="channel_id" required>
                            <?php foreach ($programs as $channel): ?>
                                <option value="<?=(int)$channel['id']?>" <?=((int)$channel['id'] === (int)($program['tv_channel_id'] ?? $route)) ? 'selected' : ''?>>
                                    /tv/<?=(int)$channel['id']?> · <?=publicShellH(tvScreenName($channel))?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label class="form-label" for="tv-start-date">Platnost od</label>
                                <input class="form-control" id="tv-start-date" name="start_date" type="date" required value="<?=publicShellH($start?->format('Y-m-d') ?? '')?>">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="tv-start-time">Čas začátku</label>
                                <input class="form-control" id="tv-start-time" name="start_time" type="time" value="<?=publicShellH($start?->format('H:i') ?? '')?>">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="tv-end-date">Platnost do</label>
                                <input class="form-control" id="tv-end-date" name="end_date" type="date" required value="<?=publicShellH($end?->format('Y-m-d') ?? '')?>">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="tv-end-time">Čas konce</label>
                                <input class="form-control" id="tv-end-time" name="end_time" type="time" value="<?=publicShellH($dateOnly ? '' : ($end?->format('H:i') ?? ''))?>">
                            </div>
                        </div>
                        <p class="small text-body-secondary my-2">Pražský čas. Bez času se vysílá od půlnoci nebo do konce dne.
                            Pro plánované vysílání program zveřejněte a na zvolené adrese zapněte kalendář.
                            Přesun již zveřejněného programu na jinou adresu ukončí jeho přímé vysílání.</p>
                        <button class="btn btn-outline-primary" name="action" value="schedule" type="submit">Uložit platnost</button>
                    </form>
                </div></div>
            </section>
        <?php endif; ?>
        <section class="col-lg-5" aria-labelledby="tv-channel-title">
            <div class="card h-100"><div class="card-body">
                <h2 class="h5" id="tv-channel-title"><?=publicShellH(tvScreenName($program))?> <small class="text-body-secondary">/tv/<?=$route?></small></h2>
                <p><?=publicShellH($modeLabel)?></p>
                <form method="post" class="mb-3">
                    <?php tvActionFields($program); ?>
                    <label class="form-label" for="tv-screen-name">Název obrazovky</label>
                    <div class="d-flex flex-wrap gap-2">
                        <input class="form-control w-auto flex-grow-1" id="tv-screen-name" name="screen_name"
                            maxlength="120" value="<?=publicShellH($program['tv_screen_name'] ?? '')?>" placeholder="<?=publicShellH($program['name'])?>">
                        <button class="btn btn-outline-secondary" name="action" value="screen_rename" type="submit">Uložit název obrazovky</button>
                    </div>
                </form>
                <form method="post" class="d-flex gap-2 flex-wrap mb-3">
                    <?php tvActionFields($program); ?>
                    <button class="btn btn-outline-primary" name="action" value="channel_auto" type="submit">Zapnout kalendář</button>
                    <button class="btn btn-outline-danger" name="action" value="channel_stop" type="submit">Nouzově zastavit</button>
                    <?php if ($program['tv_channel_mode'] !== null): ?>
                        <button class="btn btn-outline-secondary" name="action" value="channel_direct" type="submit">Vrátit přímý režim</button>
                    <?php endif; ?>
                </form>
                <form method="post">
                    <?php tvActionFields($program); ?>
                    <label class="form-label" for="tv-override">Program pro ruční vysílání</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <select class="form-select w-auto mw-100" id="tv-override" name="override_id" required>
                            <option value="">Vyberte program</option>
                            <?php foreach ($programs as $candidate): ?>
                                <?php if ($candidate['published_revision_id'] && !$candidate['archived'] && !$candidate['tv_paused']): ?>
                                    <option value="<?=(int)$candidate['id']?>" <?=((int)$candidate['id'] === (int)$program['tv_override_id']) ? 'selected' : ''?>>
                                        <?=publicShellH($candidate['name'])?> · č. <?=(int)$candidate['id']?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-outline-secondary" name="action" value="channel_manual" type="submit">Vysílat ručně</button>
                    </div>
                </form>
            </div></div>
        </section>
    </div>
    <?php
}

function tvRenderAdminPage(
    PDO $pdo,
    array $programs,
    string $error,
    ?array $program,
    ?array $boot,
    array $revisions,
    array $events,
    array $onAir,
    int $now,
    array $overview
): void {
    ?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>TV programy | Evidence</title>
    <?php appUiAssets(); ?>
    <link rel="stylesheet" href="<?=publicShellH(appUiUrl('assets/tv.css'))?>?v=20261203-pdf">
    <?php if ($boot !== null): ?>
        <link rel="stylesheet" href="<?=publicShellH(appUiUrl('assets/tv-fonts.css'))?>?v=20261203">
        <script nonce="<?=publicShellH(app_csp_nonce())?>" defer src="<?=publicShellH(appUiUrl('assets/tv-canvas.js'))?>?v=20261203"></script>
        <script nonce="<?=publicShellH(app_csp_nonce())?>" defer src="<?=publicShellH(appUiUrl('assets/tv-editor.js'))?>?v=20261203-pdf"></script>
    <?php endif; ?>
</head>
<body>
<?php include dirname(__DIR__) . '/hlavicka.php'; ?>
<main class="container-fluid px-lg-4 py-4">
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?=publicShellH($error)?></div><?php endif; ?>
    <?php if ($program === null): ?>
        <?php
        $filters = $overview['filters'];
        $screens = $filters['view'] === 'screens';
        $states = $screens
            ? ['Přímé vysílání', 'Podle kalendáře', 'Ruční vysílání', 'Nouzově zastaveno']
            : ['Koncept', 'Zveřejněný', 'Naplánovaný', 'Aktuálně vysílaný', 'Ukončený', 'Pozastavený', 'Archivovaný'];
        ?>
        <nav class="nav nav-tabs mb-3" aria-label="Správa vysílání">
            <a class="nav-link <?=$screens ? '' : 'active'?>" href="<?=publicShellH(tvOverviewUrl(tvOverviewFilters([])))?>"
                <?=$screens ? '' : 'aria-current="page"'?>>TV programy</a>
            <a class="nav-link <?=$screens ? 'active' : ''?>" href="<?=publicShellH(tvOverviewUrl(tvOverviewFilters(['view' => 'screens'])))?>"
                <?=$screens ? 'aria-current="page"' : ''?>>Obrazovky</a>
        </nav>
        <h1 class="h3 mb-3"><?=$screens ? 'Obrazovky' : 'TV programy'?></h1>
        <section class="card mb-4"><div class="card-body">
            <h2 class="h5"><?=$screens ? 'Nová obrazovka' : 'Nový program'?></h2>
            <form method="post" class="d-flex gap-2 flex-wrap align-items-end">
                <?=csrf_field()?><input type="hidden" name="action" value="<?=$screens ? 'create_screen' : 'create'?>">
                <div class="flex-grow-1"><label class="form-label" for="tv-name"><?=$screens ? 'Název obrazovky' : 'Název programu'?></label>
                    <input class="form-control" id="tv-name" name="name" maxlength="120" placeholder="Například Recepce" required>
                </div>
                <button class="btn btn-primary" type="submit"><?=$screens ? 'Vytvořit obrazovku' : 'Vytvořit program'?></button>
            </form>
        </div></section>
        <form method="get" class="row g-2 align-items-end mb-3" aria-label="Filtry seznamu">
            <?php if ($screens): ?><input type="hidden" name="view" value="screens"><?php endif; ?>
            <div class="col-sm-5 col-lg-4">
                <label class="form-label" for="tv-search">Název nebo adresa</label>
                <input class="form-control" type="search" id="tv-search" name="q" maxlength="120" value="<?=publicShellH($filters['q'])?>">
            </div>
            <div class="col-sm-4 col-lg-3">
                <label class="form-label" for="tv-state"><?=$screens ? 'Režim obrazovky' : 'Stav programu'?></label>
                <select class="form-select" id="tv-state" name="state">
                    <option value="">Všechny</option>
                    <?php foreach ($states as $state): ?>
                        <option value="<?=publicShellH($state)?>" <?=$filters['state'] === $state ? 'selected' : ''?>><?=publicShellH($state)?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!$screens): ?>
                <div class="col-sm-4 col-lg-3">
                    <label class="form-label" for="tv-filter-screen">Obrazovka</label>
                    <select class="form-select" id="tv-filter-screen" name="screen">
                        <option value="">Všechny</option>
                        <?php foreach ($programs as $channel): ?>
                            <option value="<?=(int)$channel['id']?>" <?=$filters['screen'] === (int)$channel['id'] ? 'selected' : ''?>>
                                <?=publicShellH(tvScreenName($channel))?> · /tv/<?=(int)$channel['id']?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-outline-primary" type="submit">Filtrovat</button>
                <a class="btn btn-outline-secondary" href="<?=publicShellH(tvOverviewUrl(tvOverviewFilters(['view' => $filters['view']])))?>">Vymazat filtry</a>
            </div>
        </form>
        <p class="small text-body-secondary">Výsledků: <?=(int)$overview['count']?></p>
        <?php if ($screens): ?>
            <div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>Obrazovka</th><th>Adresa</th><th>Režim</th><th>Vysílaný program</th><th>Akce</th></tr></thead>
                <tbody>
                <?php foreach ($overview['rows'] as $item): ?>
                    <?php $route = (int)$item['route_id']; ?>
                    <tr>
                        <td><?=publicShellH($item['screen_label'])?></td>
                        <td><a target="_blank" rel="noopener" href="<?=publicShellH(appUrl('tv/' . $route))?>">/tv/<?=$route?></a></td>
                        <td><?=publicShellH($item['status'])?></td>
                        <td><?=publicShellH($item['playing'] ?? '—')?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="<?=publicShellH(appUiUrl('tv_programs_admin.php?id=' . $route) . '#tv-channel-title')?>">Spravovat</a>
                            <a class="btn btn-sm btn-outline-secondary" href="<?=publicShellH(tvOverviewUrl(tvOverviewFilters(['screen' => $route])))?>">
                                Programy (<?=(int)$item['program_count']?>)
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($overview['rows'] === []): ?><tr><td colspan="5">Žádná odpovídající obrazovka.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        <?php else: ?>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Program</th><th>Adresa vysílání</th><th>Platnost od</th><th>Platnost do</th><th>Stav</th><th>Akce</th></tr></thead><tbody>
            <?php foreach ($overview['rows'] as $item): ?>
                <?php
                $route = (int)$item['route_id'];
                $dateOnly = (bool)$item['tv_end_date_only'];
                $start = tvScheduleDate($item['tv_starts_at']);
                $end = tvScheduleDate($item['tv_ends_at'], $dateOnly);
                ?>
                <tr>
                    <td><a href="<?=publicShellH(appUiUrl('tv_programs_admin.php?id=' . (int)$item['id']))?>"><?=publicShellH($item['name'])?></a></td>
                    <td class="tv-program-link">
                        <a target="_blank" rel="noopener" href="<?=publicShellH(appUrl('tv/' . $route))?>"><?=publicShellH($item['screen_label'])?> · /tv/<?=$route?></a>
                    </td>
                    <td><?=publicShellH($start?->format('j. n. Y H:i') ?? '—')?></td>
                    <td><?=publicShellH($end?->format($dateOnly ? 'j. n. Y' : 'j. n. Y H:i') ?? '—')?></td>
                    <td><?=publicShellH($item['status'])?></td>
                    <td class="d-flex flex-wrap gap-2">
                        <?php if (!$item['archived']): ?>
                            <form method="post">
                                <?php tvActionFields($item); ?>
                                <button class="btn btn-sm btn-outline-secondary" type="submit" name="action"
                                    value="<?=$item['tv_paused'] ? 'resume' : 'pause'?>"><?=$item['tv_paused'] ? 'Obnovit vysílání' : 'Pozastavit'?></button>
                            </form>
                        <?php endif; ?>
                        <form method="post">
                            <?php tvActionFields($item); ?>
                            <input type="hidden" name="action" value="<?=(int)$item['archived'] ? 'unarchive' : 'archive'?>">
                            <button class="btn btn-sm btn-outline-secondary" type="submit">
                                <?=(int)$item['archived'] ? 'Obnovit jako koncept' : 'Archivovat a zastavit vysílání'?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($overview['rows'] === []): ?><tr><td colspan="6">Žádný odpovídající program.</td></tr><?php endif; ?>
            </tbody>
        </table></div>

        <?php endif; ?>
        <?php if ($overview['pages'] > 1): ?>
            <nav class="d-flex align-items-center gap-3" aria-label="Stránky seznamu">
                <?php if ($filters['page'] > 1): ?>
                    <a class="btn btn-sm btn-outline-secondary" href="<?=publicShellH(tvOverviewUrl(array_replace($filters, ['page' => $filters['page'] - 1])))?>">Předchozí</a>
                <?php endif; ?>
                <span>Stránka <?=(int)$filters['page']?> z <?=(int)$overview['pages']?></span>
                <?php if ($filters['page'] < $overview['pages']): ?>
                    <a class="btn btn-sm btn-outline-secondary" href="<?=publicShellH(tvOverviewUrl(array_replace($filters, ['page' => $filters['page'] + 1])))?>">Další</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <a href="<?=publicShellH(appUiUrl('tv_programs_admin.php'))?>">← Všechny TV programy</a>
        <h1 class="h3 mt-3">Editor TV programu č. <?=(int)$program['id']?></h1>
        <?php $displayRoute = (int)($program['tv_channel_id'] ?? $program['id']); ?>
        <p class="tv-program-link mb-2">Adresa vysílání
            <a target="_blank" rel="noopener" href="<?=publicShellH(appUrl('tv/' . $displayRoute))?>">
                <?=publicShellH(appUrl('tv/' . $displayRoute))?>
            </a>
        </p>
        <p class="small text-body-secondary">Na TV je vidět pouze zveřejněná verze. Koncept můžete nejprve upravit a prohlédnout.</p>
        <?php if ((int)$program['archived']): ?>
            <div class="alert alert-warning">Program je archivovaný. Obnovte jej v seznamu programů a potom jej znovu zveřejněte.</div>
        <?php endif; ?>
        <?php tvRenderSchedule($program, $programs, $onAir, $now); ?>
        <div class="tv-editor-toolbar">
            <div class="d-flex gap-2 flex-wrap align-items-end">
                <div class="flex-grow-1"><label for="tv-program-name" class="form-label">Název programu</label>
                    <input id="tv-program-name" class="form-control" maxlength="120" value="<?=publicShellH($program['name'])?>">
                </div>
                <button id="tv-save" class="btn btn-primary" type="button">Uložit koncept</button>
                <button id="tv-preview" class="btn btn-outline-primary" type="button">Přehrát náhled</button>
                <button id="tv-publish" class="btn btn-success" type="button">Zveřejnit změny</button>
            </div>
            <div id="tv-status" class="tv-status small mt-2" role="status" aria-live="polite">
                <?=$program['published_revision_id'] ? 'Program má zveřejněnou verzi.' : 'Program dosud není zveřejněný.'?>
            </div>
        </div>
        <form method="get" id="tv-pdf-form" class="d-flex align-items-end gap-2 flex-wrap mb-4" aria-label="Export do PDF">
            <input type="hidden" name="id" value="<?=(int)$program['id']?>">
            <input type="hidden" name="download" value="pdf">
            <div>
                <label class="form-label" for="tv-pdf-size">Velikost panelu</label>
                <select class="form-select" id="tv-pdf-size" name="size">
                    <?php foreach (TV_PDF_FORMATS as $size => $format): ?>
                        <option value="<?=publicShellH($size)?>" <?=$size === 'a5' ? 'selected' : ''?>><?=publicShellH($format['label'])?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="tv-pdf-source">Verze pro tisk</label>
                <select class="form-select" id="tv-pdf-source" name="source">
                    <option value="draft">Uložený koncept</option>
                    <?php if ($program['published_revision_id']): ?><option value="published">Zveřejněná verze</option><?php endif; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-outline-primary">Stáhnout PDF</button>
            <p class="w-100 small text-body-secondary mb-0">List A4 na šířku, tisk na 100 %.</p>
        </form>
        <div class="tv-editor-layout">
            <section aria-label="Snímky programu">
                <h2 class="h5">Snímky</h2>
                <p class="small text-body-secondary">Pořadí změňte přetažením nebo šipkami.</p>
                <label class="form-label" for="tv-slide-search">Hledat snímek</label>
                <input class="form-control form-control-sm mb-2" id="tv-slide-search" type="search" maxlength="120">
                <label class="visually-hidden" for="tv-slide-filter">Stav snímku</label>
                <select class="form-select form-select-sm mb-2" id="tv-slide-filter">
                    <option value="">Všechny snímky</option>
                    <option value="enabled">Zařazené do vysílání</option>
                    <option value="disabled">Vypnuté</option>
                </select>
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    <button class="btn btn-sm btn-outline-secondary" type="button" id="tv-slide-prev">Předchozí</button>
                    <button class="btn btn-sm btn-outline-secondary" type="button" id="tv-slide-next">Další</button>
                    <span class="small text-body-secondary" id="tv-slide-count" role="status"></span>
                </div>
                <div id="tv-slide-list" class="tv-slide-list"></div>
                <button id="tv-add-slide" class="btn btn-outline-primary w-100 mt-3" type="button">+ Přidat snímek</button>
            </section>
            <section aria-label="Plátno snímku">
                <h2 class="h5">Plátno 16 : 9</h2>
                <div id="tv-editor-canvas" class="tv-viewport tv-editor-viewport"></div>
                <div id="tv-overflow" class="tv-overflow-warning" role="status" hidden></div>
                <p class="small text-body-secondary mt-2">Text přesunete tažením. Modrým úchytem změníte šířku.
                    Vybraný blok lze posouvat také šipkami, se Shiftem po 10 bodech.</p>
            </section>
            <section class="card tv-properties"><div class="card-body">
                <h2 class="h5">Vlastnosti snímku</h2>
                <p id="tv-no-slide" class="text-body-secondary">Přidejte první snímek.</p>
                <div id="tv-properties" hidden class="tv-properties-fields">
                    <div>
                        <label for="tv-slide-title">Název snímku</label>
                        <input id="tv-slide-title" class="form-control" data-slide="title" maxlength="120">
                        <label for="tv-duration">Délka zobrazení (sekundy)</label>
                        <input id="tv-duration" class="form-control" data-slide="duration" type="number" min="1" max="3600">
                        <label class="mb-3"><input id="tv-enabled" data-slide="enabled" type="checkbox"> Snímek zařadit do vysílání</label>
                        <label for="tv-slide-background">Barva pozadí</label>
                        <input id="tv-slide-background" class="form-control form-control-color" data-slide="background" type="color">
                        <label for="tv-fit">Zobrazení obrázku</label>
                        <select id="tv-fit" class="form-select" data-slide="fit">
                            <option value="contain">Celý obrázek</option><option value="cover">Vyplnit plochu ořezem</option>
                        </select>
                        <label for="tv-image" class="form-label">Nahrát / nahradit obrázek</label>
                        <input id="tv-image" type="file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <p class="small text-body-secondary">JPG, PNG, WEBP nebo GIF, nejvýše 5 MB a 24 milionů bodů. Animace se uloží jako statický obrázek.</p>
                        <button id="tv-remove-image" class="btn btn-sm btn-outline-secondary mb-3" type="button">Odebrat obrázek</button>
                    </div>
                    <div>
                        <h3 class="h6">Textové bloky</h3>
                        <label for="tv-block-select">Vybraný blok</label>
                        <select id="tv-block-select" class="form-select tv-block-select"></select>
                        <div class="d-flex gap-2 mb-3">
                            <button id="tv-add-text" class="btn btn-sm btn-outline-primary" type="button">+ Přidat text</button>
                            <button id="tv-delete-text" class="btn btn-sm btn-outline-danger" type="button">Smazat blok</button>
                        </div>
                        <div id="tv-block-properties" hidden>
                            <label for="tv-text">Text</label>
                            <textarea id="tv-text" class="form-control" data-block="text" rows="4" maxlength="4000"></textarea>
                            <div class="tv-inline-fields">
                                <div><label for="tv-x">Pozice X</label><input id="tv-x" class="form-control" data-block="x" type="number" min="0" max="1900"></div>
                                <div><label for="tv-y">Pozice Y</label><input id="tv-y" class="form-control" data-block="y" type="number" min="0" max="1079"></div>
                                <div><label for="tv-width">Šířka bloku</label><input id="tv-width" class="form-control" data-block="width" type="number" min="20" max="1920"></div>
                                <div><label for="tv-font-size">Velikost písma</label><input id="tv-font-size" class="form-control" data-block="font_size" type="number" min="8" max="400"></div>
                            </div>
                            <label for="tv-font-family">Typ písma</label>
                            <select class="form-select" id="tv-font-family" data-block="font_family">
                                <?php foreach (TV_FONTS as $key => $label): ?>
                                    <option value="<?=publicShellH($key)?>"><?=publicShellH($label)?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="tv-text-color">Barva písma</label>
                            <input id="tv-text-color" class="form-control form-control-color" data-block="color" type="color">
                            <label class="mb-3"><input id="tv-bold" data-block="bold" type="checkbox"> Tučné písmo</label>
                            <label class="mb-3"><input id="tv-italic" data-block="italic" type="checkbox"> Kurzíva</label>
                            <label for="tv-align">Zarovnání</label>
                            <select id="tv-align" class="form-select" data-block="align">
                                <option value="left">Vlevo</option><option value="center">Na střed</option><option value="right">Vpravo</option>
                            </select>
                            <label for="tv-text-background">Barva podkladu textu</label>
                            <input id="tv-text-background" class="form-control form-control-color" data-block="background" type="color">
                            <label for="tv-opacity">Krytí podkladu (0 = průhledný, 1 = plný)</label>
                            <input id="tv-opacity" class="form-control" data-block="background_opacity" type="number" min="0" max="1" step="0.1">
                        </div>
                    </div>
                </div>
            </div></section>
        </div>
        <details class="card mt-4"><summary class="card-header">Historie zveřejnění a změn</summary><div class="card-body">
            <p class="small text-body-secondary">Předchozí zveřejnění můžete načíst do konceptu. Na televizích se projeví až po novém zveřejnění.</p>
            <?php foreach ($revisions as $revision): ?>
                <div class="d-flex gap-3 flex-wrap align-items-center mb-2">
                    <span>Verze č. <?=(int)$revision['id']?> · <?=publicShellH($revision['created_at'])?> · <?=publicShellH($revision['jmeno'])?></span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-restore="<?=(int)$revision['id']?>">Načíst do konceptu</button>
                </div>
            <?php endforeach; ?>
            <?php if ($revisions === []): ?><p>Zatím není zveřejněna žádná verze.</p><?php endif; ?>
            <h3 class="h6 mt-4">Poslední změny</h3>
            <?php $labels = ['created' => 'Vytvoření', 'save' => 'Uložení konceptu', 'publish' => 'Zveřejnění',
                    'screen_rename' => 'Přejmenování obrazovky', 'schedule' => 'Změna termínu', 'pause' => 'Pozastavení', 'resume' => 'Obnovení vysílání',
                    'channel_auto' => 'Zapnutí kalendáře', 'channel_stop' => 'Nouzové zastavení',
                    'channel_manual' => 'Ruční vysílání', 'channel_direct' => 'Přímé vysílání',
                    'archive' => 'Archivace', 'unarchive' => 'Obnovení', 'restore_revision' => 'Načtení předchozí verze']; ?>
            <?php foreach ($events as $event): ?>
                <p class="small mb-1">
                    <?=publicShellH($event['created_at'])?> · <?=publicShellH($event['jmeno'])?>
                    · <?=publicShellH($labels[$event['action']] ?? $event['action'])?>
                </p>
            <?php endforeach; ?>
        </div></details>
        <dialog id="tv-preview-dialog" class="tv-preview-dialog">
            <div class="tv-preview-toolbar"><span>Náhled konceptu</span><button id="tv-close-preview" class="btn btn-light btn-sm" type="button">Zavřít náhled</button></div>
            <div id="tv-preview-canvas" class="tv-viewport"></div>
        </dialog>
        <script type="application/json" id="tv-editor-boot" nonce="<?=publicShellH(app_csp_nonce())?>"><?=
                json_encode($boot, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
    ?></script>
    <?php endif; ?>
</main>
</body>
</html>
<?php
}
