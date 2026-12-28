<?php

declare(strict_types=1);

require_once __DIR__.'/series.php';

// No raw HTML, disk paths, upload keys, download URLs or general draft references.
function ksRead(PDO $db, int $owner, array $p, array $catalog): array
{
    kbEditorFields($p, ['op','series','chapter','offset']);
    $offset = $p['offset'];
    $id = $p['series'];
    $chapter = $p['chapter'];
    kbCheck(is_int($id) && $id >= 0 && is_int($offset) && $offset >= 0 && is_string($chapter));
    if (!$id) {
        if ($chapter === 'sources') {
            $items = [];
            foreach (array_slice($catalog, $offset, 20, true) as $article => $source) {
                $items[] = ['source' => $article, 'sourceVersion' => $source['id'], 'title' => $source['title']];
            }
            return ['series' => 0,'items' => $items,'next_offset' => count($catalog) > $offset + 20 ? $offset + 20 : null];
        }
        kbCheck($chapter === '');
        $rows = kbQuery($db, 'SELECT id,revision,plan FROM kb_series WHERE owner=? ORDER BY id LIMIT 11 OFFSET '.$offset, [$owner])->fetchAll(PDO::FETCH_ASSOC);
        $items = [];
        foreach (array_slice($rows, 0, 10) as $row) {
            $s = json_decode($row['plan'], true, 12, JSON_THROW_ON_ERROR);
            $items[] = ['series' => (int)$row['id'],'revision' => (int)$row['revision'],'title' => $s['title']] + ksProgress($s, $catalog);
        }
        return ['series' => 0,'items' => $items,'next_offset' => count($rows) > 10 ? $offset + 10 : null];
    }
    $s = ksLoad($db, $owner, $id);
    $result = ['series' => $id,'revision' => $s['revision'],'chapter' => $chapter];
    if ($chapter === '') {
        $items = [];
        foreach (array_slice($s['chapters'], $offset, 8, true) as $cid => $c) {
            $items[] = ['chapter' => $cid,'status' => ksStatus($c, $catalog)] + $c;
        }
        return $result + ['items' => $items,'next_offset' => count($s['chapters']) > $offset + 8 ? $offset + 8 : null]
            + ksProgress($s, $catalog) + array_diff_key($s, ['chapters' => true]);
    }
    kbCheck(isset($s['chapters'][$chapter]));
    $c = $s['chapters'][$chapter];
    $result['assignment'] = ['status' => ksStatus($c, $catalog)] + $c;
    $result['contentKind'] = $c['text'] ? 'working' : ($c['source'] ? 'source' : 'empty');
    $v = $c['text'] ? ksVersion($db, $owner, $c['text']) : ($catalog[$c['source']] ?? null);
    if (!$v) {
        return $result + ['parts' => [],'next_offset' => null];
    }
    [, $parts] = kbEditorParts($v['body']);
    $token = $id.'.'.$s['revision'].'.'.$v['id'];
    $page = kbEditorRead($v + ['published' => 0,'base_revision' => 0,'article_revision' => 0], $parts, $token, $offset);
    $result['title'] = $v['title'];
    $result['currentSourceVersion'] = $catalog[$c['source']]['id'] ?? 0;
    $result['images'] = array_map(static fn ($key) => $v['files'][$key]['alt'], $v['images']);
    $result['attachments'] = array_column($v['files'], 'title');
    return $result + array_intersect_key($page, array_flip(['parts','next_offset','token','tags','intro']));
}

function ksBridge(PDO $db, #[SensitiveParameter] string $key, array $p, array $files): array
{
    $op = $p['op'] ?? '';
    if ($op === 'read') {
        kbCheck(!$files);
        return staffAccessTransaction($db, static function () use ($db, $key, $p): array {
            $actor = ksActor($db, $key);
            return ksRead($db, (int)$actor['id'], $p, kbCatalog($db, $actor));
        });
    }
    $fields = match ($op) {
        'create','settings' => ['title','intro','purpose','groups','sports','ages'],
        'add' => ['outline'],
        'order' => ['order'],
        'details' => [...array_keys(KS_META),'priority','source','sourceVersion','depends','links'],
        'copy_source' => ['sourceVersion'],
        'append' => ['body','captions'],
        'insert' => ['body','captions','before'],
        'patch' => ['index','before','after'],
        'link' => ['index','before','after','target'],
        'caption','replace' => ['image','label'],
        'attach' => ['label'],
        default => throw new DomainException('Operace není dostupná.'),
    };
    if ($op === 'create') {
        $fields[] = 'outline';
    }
    kbEditorFields($p, ['op','series','revision','chapter','request','confirmed',...$fields]);
    kbCheck($p['confirmed'] === true && is_int($p['series']) && is_int($p['revision']) && is_string($p['chapter']));
    if (in_array($op, ['details','copy_source'], true)) {
        kbCheck(is_int($p['sourceVersion']) && $p['sourceVersion'] >= 0);
    }
    kbCheck(!$files || in_array($op, ['append','insert','attach','replace'], true));
    return ksWrite($db, $p, $files, $key);
}
