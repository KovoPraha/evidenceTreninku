<?php

declare(strict_types=1);

require_once __DIR__.'/editor_bridge.php';
require_once __DIR__.'/order.php';
require_once __DIR__.'/series_text.php';

const KS_STATES = ['plan' => 'Plánováno','draft' => 'Rozpracováno','check' => 'Ke kontrole',
    'ready' => 'Připraveno','source' => 'Vydaný zdroj','stale' => 'Prověřit zdroj'];
const KS_META = ['title' => 180,'brief' => 2000,'goal' => 700,'topics' => 1000,'references' => 1500,'note' => 1500,'author' => 100];

function ksAllowed(array $actor): bool
{
    return kbFlag('KIS_LIBRARY_SERIES') && kbIntakeOwner($actor);
}

function ksActor(PDO $db, ?string $key = null, bool $write = false): array
{
    if ($key === null) {
        $actor = kbActor($db);
    } else {
        kbCheck(kbEditorCredential($key) && kbFlag('KIS_SERIES_READ') && (!$write || kbFlag('KIS_SERIES_WRITE')));
        $actor = kbCoaches($db, (int)kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER'))[(int)kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER')] ?? [];
    }
    kbCheck(ksAllowed($actor));
    return $actor;
}

function ksLoad(PDO $db, int $owner, int $id): array
{
    $row = kbQuery($db, 'SELECT revision,plan FROM kb_series WHERE id=? AND owner=?'.staffAccessLockClause($db), [$id,$owner])->fetch(PDO::FETCH_ASSOC);
    kbCheck((bool)$row);
    return ['id' => $id,'revision' => (int)$row['revision']] + json_decode($row['plan'], true, 12, JSON_THROW_ON_ERROR);
}

function ksVersion(PDO $db, int $owner, int $version): array
{
    $row = kbQuery($db, 'SELECT r.* FROM kb_series_revisions r JOIN kb_series s ON r.series_id=s.id
        WHERE s.owner=? AND r.id=? AND r.author=?', [$owner,$version,$owner])->fetch(PDO::FETCH_ASSOC);
    kbCheck((bool)$row);
    $v = json_decode($row['payload'], true, 20, JSON_THROW_ON_ERROR);
    return ['id' => -$version,'modified' => (int)$row['modified'],'series' => (int)$row['series_id'],'chapter' => $row['chapter'],'article' => 0] + $v;
}

function ksString(mixed $value, int $max, bool $required = false): string
{
    kbCheck(is_string($value) && mb_strlen($value) <= $max && (!$required || trim($value) !== ''), 'Zkontrolujte délku a vyplnění polí.');
    return trim($value);
}

function ksSourceValid(array $c, array $catalog): bool
{
    return !$c['source'] || ($catalog[$c['source']]['id'] ?? null) === $c['sourceVersion'];
}

function ksStatus(array $c, array $catalog): string
{
    return ksSourceValid($c, $catalog) ? $c['state'] : 'stale';
}

function ksProgress(array $s, array $catalog): array
{
    $total = $ready = $sources = 0;
    foreach ($s['chapters'] as $c) {
        if (!$c['archived']) {
            ++$total;
            $sources += (int)($c['source'] && ksSourceValid($c, $catalog));
            $ready += (int)in_array(ksStatus($c, $catalog), ['ready','source'], true);
        }
    }
    return ['count' => $total,'ready' => $ready,'sources' => $sources,'percent' => $total ? round(100 * $ready / $total) : null];
}

function ksChapter(array &$s, string $title): string
{
    kbCheck(count($s['chapters']) < 150, 'V jedné sérii může být nejvýše 150 kapitol.');
    $id = 'c'.bin2hex(random_bytes(8));
    $s['chapters'][$id] = ['title' => ksString($title, 180, true),'priority' => 'B','state' => 'plan','text' => 0,'source' => 0,
        'sourceVersion' => 0,'archived' => false,'depends' => [],'links' => [],'modified' => time()] + array_fill_keys(array_keys(KS_META), '');
    return $id;
}

function ksSettings(array &$s, array $p): void
{
    $s['title'] = ksString($p['title'] ?? '', 180, true);
    foreach (['purpose' => 500,'intro' => 1800] as $k => $max) {
        $s[$k] = ksString($p[$k] ?? $s[$k] ?? '', $max);
    }
    foreach (['groups' => KB_GROUPS,'ages' => KB_AGES,'sports' => KB_SPORTS] as $k => $allowed) {
        $s[$k] = kbOptions($p[$k] ?? $s[$k] ?? [], $allowed);
        kbCheck(count($s[$k]) < 2 || !in_array('all', $s[$k], true), 'Volbu pro všechny nelze kombinovat s jednotlivými možnostmi.');
    }
}

function ksDependencies(array $chapters, string $id, array &$seen): void
{
    kbCheck(($seen[$id] ?? 0) !== 1, 'Návaznosti by vytvořily kruh.');
    if (isset($seen[$id])) {
        return;
    }
    $seen[$id] = 1;
    foreach ($chapters[$id]['depends'] as $dep) {
        ksDependencies($chapters, $dep, $seen);
    }
    $seen[$id] = 2;
}

function ksDetails(array &$s, string $id, array $p, array $catalog): void
{
    $c = &$s['chapters'][$id];
    foreach (KS_META as $k => $limit) {
        $c[$k] = ksString($p[$k] ?? $c[$k], $limit, $k === 'title');
    }
    $c['priority'] = $p['priority'] ?? $c['priority'];
    kbCheck(in_array($c['priority'], ['A','B','C'], true));
    foreach (['depends','links'] as $field) {
        $c[$field] = kbOptions($p[$field] ?? $c[$field], array_diff_key($s['chapters'], [$id => true]));
    }
    $seen = [];
    ksDependencies($s['chapters'], $id, $seen);
    if (isset($p['source'])) {
        $src = (int)$p['source'];
        kbCheck(!$src || isset($catalog[$src]), 'Vyberte aktuální vydaný článek.');
        if ($src && isset($p['sourceVersion'])) {
            kbCheck($catalog[$src]['id'] === (int)$p['sourceVersion'], KB_STALE);
        }
        $c['source'] = $src;
        $c['sourceVersion'] = $src ? $catalog[$src]['id'] : 0;
    }
    $c['state'] = $c['text'] ? 'draft' : 'plan';
}

function ksReorder(array &$s, array $p, string $id): void
{
    $ids = array_keys($s['chapters']);
    if (isset($p['direction'])) {
        $dir = $p['direction'];
        kbCheck(isset($s['chapters'][$id]) && in_array($dir, ['up','down'], true));
        $i = (int)array_search($id, $ids, true);
        $j = $i + ($dir === 'up' ? -1 : 1);
        while (isset($ids[$j]) && $s['chapters'][$ids[$j]]['archived']) {
            $j += $dir === 'up' ? -1 : 1;
        }
        kbCheck(isset($ids[$j]));
        [$ids[$i],$ids[$j]] = [$ids[$j],$ids[$i]];
    } else {
        $ids = $p['order'] ?? [];
        kbCheck(is_array($ids) && count($ids) === count($s['chapters']) && !array_diff(array_keys($s['chapters']), $ids));
    }
    $s['chapters'] = array_replace(array_fill_keys($ids, null), $s['chapters']);
}

function ksChange(PDO $db, array $actor, array &$s, array $p, array $files, bool $remote, array &$created): string
{
    $op = $p['op'];
    $id = ksString($p['chapter'] ?? '', 17);
    if ($op === 'create' || $op === 'settings') {
        ksSettings($s, $p);
        if ($op === 'settings') {
            foreach ($s['chapters'] as $k => $item) {
                $s['chapters'][$k]['state'] = $item['text'] ? 'draft' : 'plan';
            }
            return '';
        }
    }
    if ($op === 'create' || $op === 'add') {
        $lines = preg_split('/\R/u', ksString($p['outline'] ?? '', 28000, $op === 'add'));
        foreach ($lines as $title) {
            if (trim($title) !== '') {
                ksChapter($s, $title);
            }
        }
        return '';
    }
    if ($op === 'sources') {
        kbCheck(!$remote && !empty($p['selected']) && is_array($p['selected']));
        $group = $p['group'] ?? '';
        $orders = kbGroupOrders($db);
        $items = kbSections(kbCatalog($db, $actor), $orders)[$group] ?? [];
        kbCheck(isset(KB_GROUPS[$group]) && kbOrderSnapshot($group, $items, isset($orders[$group])) === ($p['snapshot'] ?? ''), KB_STALE);
        $chosen = array_intersect_key($items, array_flip($p['selected']));
        kbCheck(count($chosen) === count($p['selected']) && !array_intersect(array_keys($chosen), array_column($s['chapters'], 'source')), 'Zkontrolujte výběr a duplicity.');
        foreach ($chosen as $article => $item) {
            $newId = ksChapter($s, $item['title']);
            $s['chapters'][$newId]['source'] = $article;
            $s['chapters'][$newId]['sourceVersion'] = $item['id'];
        }
        return '';
    }
    if ($op === 'order') {
        ksReorder($s, $p, $id);
        return '';
    }
    kbCheck(isset($s['chapters'][$id]));
    $c = &$s['chapters'][$id];
    $c['modified'] = time();
    if ($op === 'archive' || $op === 'unarchive') {
        kbCheck(!$remote);
        $c['archived'] = $op === 'archive';
        if ($c['archived']) {
            foreach ($s['chapters'] as $k => $dependent) {
                if (in_array($id, array_merge($dependent['depends'], $dependent['links']), true)) {
                    $s['chapters'][$k]['state'] = $dependent['text'] ? 'draft' : 'plan';
                }
            }
        }
        return '';
    }
    kbCheck(!$c['archived']);
    $catalog = kbCatalog($db, $actor);
    if ($op === 'details') {
        ksDetails($s, $id, $p, $catalog);
    } elseif ($op === 'review' || $op === 'ready') {
        kbCheck(!$remote && ksSourceValid($c, $catalog), 'Nejprve ověřte zdroj.');
        kbCheck($c['text'] > 0 || $c['source'] > 0, 'Doplňte pracovní text nebo vydaný zdroj.');
        if ($op === 'ready') {
            kbCheck($c['state'] === 'check', 'Nejdřív předejte kapitolu ke kontrole.');
            foreach (array_merge($c['depends'], $c['links']) as $dep) {
                kbCheck(!$s['chapters'][$dep]['archived'], 'Kapitola odkazuje na archivovaný díl.');
            }
            if ($c['text']) {
                kbValidate(ksVersion($db, (int)$actor['id'], $c['text']), $actor, $catalog);
            } else {
                $groups = $catalog[$c['source']]['groups'];
                kbCheck($s['groups'] && (in_array('all', $groups, true) || !array_diff($s['groups'], $groups)), 'Ověřte publikum zdroje a série.');
            }
        }
        $c['state'] = $op === 'review' ? 'check' : ($c['text'] ? 'ready' : 'source');
    } else {
        ksSaveContent($db, $actor, $s, $c, $id, $p, $files, $remote, $created);
        $c['state'] = 'draft';
    }
    return $id;
}

function ksDigest(array $p, array $files): string
{
    $parts = [$p];
    foreach ($files as $field => $f) {
        foreach ($f['tmp_name'] as $i => $tmp) {
            if ($f['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                kbCheck($f['error'][$i] === UPLOAD_ERR_OK && is_uploaded_file($tmp));
                $parts[] = [$field,$i,$f['name'][$i],hash_file('sha256', $tmp)];
            }
        }
    }
    return hash('sha256', kbJson($parts));
}

function ksWrite(PDO $db, array $p, array $files = [], #[SensitiveParameter] ?string $key = null): array
{
    $created = [];
    $remote = $key !== null;
    ksActor($db, $key, true);
    kbCheck($remote || in_array($p['op'] ?? '', ['create','settings','sources','add','order','details','archive','unarchive','review','ready','copy','restore','save'], true));
    kbCheck(is_string($p['op'] ?? null) && preg_match('/^[a-zA-Z0-9_-]{16,80}$/D', $p['request'] ?? '') === 1);
    $ref = hash('sha256', $p['request']);
    unset($p['csrf_token']);
    $digest = ksDigest($p, $files);
    try {
        return staffAccessTransaction($db, static function () use ($db, $p, $files, $remote, $key, $ref, $digest, &$created): array {
            $actor = ksActor($db, $key, true);
            $owner = (int)$actor['id'];
            $receipt = kbQuery($db, 'SELECT * FROM kb_series_requests WHERE owner=? AND request_id=?'.staffAccessLockClause($db), [$owner,$ref])->fetch(PDO::FETCH_ASSOC);
            if ($receipt) {
                kbCheck(hash_equals($receipt['digest'], $digest), 'Změněná data vyžadují nový požadavek.');
                return ['repeated' => true] + json_decode($receipt['result'], true, 6, JSON_THROW_ON_ERROR);
            }
            $id = (int)($p['series'] ?? 0);
            if ($p['op'] === 'create') {
                kbCheck($id === 0 && (int)($p['revision'] ?? 0) === 0);
                kbQuery($db, 'INSERT INTO kb_series(owner,revision,plan,modified) VALUES(?,0,?,?)', [$owner,'{}',time()]);
                $id = (int)$db->lastInsertId();
                $s = ['id' => $id,'revision' => 0,'chapters' => []];
            } else {
                $s = ksLoad($db, $owner, $id);
                kbCheck((string)$s['revision'] === (string)($p['revision'] ?? ''), KB_STALE);
            }
            $chapter = ksChange($db, $actor, $s, $p, $files, $remote, $created);
            $revision = $s['revision'];
            unset($s['id'], $s['revision']);
            $rows = kbQuery(
                $db,
                'UPDATE kb_series SET revision=revision+1,plan=?,modified=? WHERE owner=? AND id=? AND revision=?',
                [kbJson($s),time(),$owner,$id,$revision]
            );
            kbCheck($rows->rowCount() === 1, KB_STALE);
            $result = ['series' => $id,'revision' => $revision + 1,'chapter' => $chapter,'published' => false,
                'order' => array_keys($s['chapters']),'version' => $s['chapters'][$chapter]['text'] ?? 0];
            if ($result['version']) {
                $v = ksVersion($db, $owner, $result['version']);
                $result += ['images' => count($v['images']),'files' => count($v['files'])];
            }
            kbQuery($db, 'INSERT INTO kb_series_requests(owner,request_id,digest,result) VALUES(?,?,?,?)', [$owner,$ref,$digest,kbJson($result)]);
            kbAudit($db, $owner, 'series_'.$p['op'], $id, ['revision' => $revision + 1,'chapter' => $chapter,'remote' => $remote]);
            return $result;
        });
    } catch (Throwable $e) {
        foreach ($created as $path) {
            @unlink($path);
        }
        throw $e;
    }
}
