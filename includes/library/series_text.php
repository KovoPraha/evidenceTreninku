<?php

declare(strict_types=1);

// Re-key copied assets. A later discard of the original draft must not break a series.
function ksCopy(PDO $db, int $owner, array $p, array &$created): array
{
    $item = kbEditorSource($db, $owner, ['kind' => $p['kind'] ?? '', 'id' => (int)($p['target'] ?? 0)]);
    kbCheck((string)$item['id'].'.'.$item['revision'] === ($p['expected'] ?? ''), KB_STALE);
    $files = [];
    foreach ($item['files'] as $old => $file) {
        $key = bin2hex(random_bytes(16));
        $dest = kbPath($key);
        $created[] = $dest;
        kbCheck(copy(kbPath($old), $dest), 'Soubor nelze zkopírovat.');
        @chmod($dest, 0600);
        $files[$key] = $file;
        $item['body'] = str_replace('data-file="'.$old.'"', 'data-file="'.$key.'"', $item['body']);
    }
    return ['files' => $files,'origin' => [$item['article'],$item['id'],$item['revision']]] + $item;
}

function ksRemoteContent(array $v, array $p, array $uploads, array &$created): array
{
    $op = $p['op'];
    $label = ksString($p['label'] ?? '', 160);
    $files = $v['files'];
    $pictures = $uploads['pictures'] ?? [];
    $captions = $p['captions'] ?? [];
    kbCheck(is_array($captions) && array_is_list($captions) && count($captions) <= 12);
    kbCheck((bool)$pictures === (bool)$captions && (!$pictures || in_array($op, ['append','insert'], true)));
    kbCheck(!array_diff(array_keys($uploads), ['pictures','uploads','replacement']) && isset($uploads['replacement']) === ($op === 'replace') && isset($uploads['uploads']) === ($op === 'attach'));
    if ($op === 'attach') {
        kbCheck(count($uploads['uploads']['error']) === 1 && $uploads['uploads']['error'][0] === UPLOAD_ERR_OK);
        $v['files'] = kbFiles($files, ['order' => array_map(static fn ($f) => $f['order'] ?? 100, $files)], $uploads['uploads'], $created);
        $last = array_key_last($v['files']);
        kbCheck($v['files'][$last]['ext'] !== 'jpg', 'Obrázky přidejte do textu.');
        if ($label !== '') {
            $v['files'][$last]['title'] = $label;
        }
    } elseif (in_array($op, ['caption','replace'], true)) {
        $index = (int)($p['image'] ?? 0) - 1;
        kbCheck(isset($v['images'][$index]));
        $old = $v['images'][$index];
        if ($op === 'caption') {
            kbCheck($label !== '');
            $v['files'][$old]['alt'] = $v['files'][$old]['title'] = $label;
        } else {
            kbCheck(count($uploads['replacement']['error'] ?? []) === 1);
            [$key,$asset] = kbUpload(array_map(static fn ($values) => $values[0], $uploads['replacement']), $created);
            kbCheck($asset['ext'] === 'jpg' && count(array_keys($v['images'], $old, true)) === 1);
            unset($v['files'][$old]);
            $v['files'][$key] = ['size' => $asset['size']] + $files[$old];
            if ($label !== '') {
                $v['files'][$key]['title'] = $v['files'][$key]['alt'] = $label;
            }
            $v['body'] = str_replace('data-file="'.$old.'"', 'data-file="'.$key.'"', $v['body']);
        }
    } elseif ($op === 'patch' || $op === 'link') {
        $before = ksString($p['before'] ?? '', 6000, true);
        $after = ksString($p['after'] ?? '', 6000, true);
        [$chunks,$parts] = kbEditorParts($v['body']);
        $i = (int)($p['index'] ?? -1);
        $part = array_column($parts, null, 'index')[$i] ?? null;
        kbCheck($part && substr_count($part['text'], $before) === 1, KB_STALE);
        $insert = kbH($after);
        if ($op === 'link') {
            kbCheck(!$part['url'] && !preg_match('~(^|/)h[23](/|$)~', $part['context']) && (int)$p['target'] > 0);
            $insert = '<a href="coach_library.php?article='.(int)$p['target'].'">'.$insert.'</a>';
        }
        $pos = (int)strpos($part['text'], $before);
        $chunks[$i] = kbH(substr($part['text'], 0, $pos)).$insert.kbH(substr($part['text'], $pos + strlen($before)));
        $v['body'] = implode('', $chunks);
    } elseif ($op === 'append' || $op === 'insert') {
        $html = kbInputBody(ksString($p['body'] ?? '', KB_INPUT_LIMIT, true));
        kbCheck(!preg_match('~href="https?://kis\.kovopraha\.cz/coach_library\.php(?!\?article=[1-9]\d*")~i', $html), 'Použijte odkaz na vydaný článek.');
        $html = preg_replace('~href="https?://kis\.kovopraha\.cz/coach_library\.php\?article=([1-9]\d*)"~i', 'href="coach_library.php?article=$1"', $html);
        if ($op === 'insert') {
            $anchor = '<p>'.kbH(ksString($p['before'] ?? '', 6000, true)).'</p>';
            kbCheck(substr_count($v['body'], $anchor) === 1, KB_STALE);
            $v['body'] = str_replace($anchor, $anchor.$html, $v['body']);
        } else {
            $v['body'] .= $html;
        }
        if ($pictures) {
            $labels = [];
            foreach ($captions as $i => $caption) {
                $labels[$i + 1] = ksString($caption, 160, true);
            }
            $v = kbPlacePictures($v, 0, kbPictureBytes($pictures), $labels, count($labels), $created);
        }
    } else {
        kbCheck(false);
    }
    return $v;
}

function ksSaveContent(PDO $db, array $actor, array $s, array &$c, string $id, array $p, array $uploads, bool $remote, array &$created): void
{
    $owner = (int)$actor['id'];
    $op = $p['op'];
    $v = $c['text'] ? ksVersion($db, $owner, $c['text']) : kbPayload(['title' => $c['title'],'groups' => $s['groups'],'ages' => $s['ages'],'sports' => $s['sports']], [], 0);
    $origin = $v['origin'] ?? null;
    if ($remote && $op === 'copy_source') {
        kbCheck(!$c['text'] && $c['source'] && $c['sourceVersion'] === $p['sourceVersion'], KB_STALE);
        $source = kbEditorSource($db, $owner, ['kind' => 'article','id' => $c['source']]);
        kbCheck($source['id'] === $c['sourceVersion'], KB_STALE);
        $v = ksCopy($db, $owner, ['kind' => 'article','target' => $c['source'],'expected' => $source['id'].'.'.$source['revision']], $created);
        $origin = $v['origin'];
    } elseif ($remote) {
        kbCheck($c['text'] || !$c['source'], 'Nejdřív po potvrzení vytvořte pracovní kopii vydaného zdroje.');
        $v = ksRemoteContent($v, $p, $uploads, $created);
    } elseif ($op === 'restore') {
        $v = ksVersion($db, $owner, (int)$p['target']);
        kbCheck($v['series'] === $s['id'] && $v['chapter'] === $id);
        $origin = $v['origin'] ?? null;
    } elseif ($op === 'copy') {
        kbCheck(!$c['text']);
        $v = ksCopy($db, $owner, $p, $created);
        $origin = $v['origin'];
        if ($v['published']) {
            $c['source'] = $v['article'];
            $c['sourceVersion'] = $v['id'];
        }
    } else {
        kbCheck($op === 'save');
        $files = kbFiles($v['files'], $p, $uploads['uploads'] ?? [], $created);
        $v = kbPayload($p, $files, 0);
        if (isset($uploads['pictures']) || !empty($p['pictureCount'])) {
            $v = kbPlacePictures($v, 0, kbPictureBytes($uploads['pictures'] ?? []), $p['pictureCaption'] ?? [], (int)($p['pictureCount'] ?? 0), $created);
        }
    }
    kbCheck(array_sum(array_column($v['files'], 'size')) <= PRIVATE_STORAGE_MAX_BATCH_BYTES);
    kbCheck(!kbMissingPictures($v['body']), 'V textu chybí obrázky. Nic se neuložilo.');
    kbQuery($db, 'INSERT INTO kb_series_revisions(series_id,chapter,author,payload,modified) VALUES(?,?,?,?,?)', [$s['id'],$id,$owner,'{}',time()]);
    $version = (int)$db->lastInsertId();
    $data = kbPayload(['tags' => implode(',', $v['tags'])] + $v, $v['files'], -$version);
    $data['origin'] = $origin;
    $catalog = kbCatalog($db, $actor);
    foreach (array_merge($data['links'], $data['related']) as $target) {
        kbCheck(isset($catalog[$target]), 'Neplatný odkaz na vydaný článek.');
    }
    kbQuery($db, 'UPDATE kb_series_revisions SET payload=? WHERE id=?', [kbJson($data),$version]);
    $c['text'] = $version;
}
