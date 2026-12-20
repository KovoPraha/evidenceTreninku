<?php

declare(strict_types=1);

require_once __DIR__.'/intake.php';

function kbEditorCredential(#[SensitiveParameter] string $key): bool
{
    return kbIntakeCredential($key)
        && hash_equals(kbIntakeSetting('KIS_LIBRARY_EDIT_AUTH'), kbIntakeSetting('KIS_LIBRARY_DRAFT_AUTH'));
}

function kbEditorFields(array $input, array $fields): void
{
    kbCheck(!array_diff(array_keys($input), $fields) && !array_diff($fields, array_keys($input)), 'Zkontrolujte pole požadavku.');
}

function kbEditorReference(array $v): array
{
    return ['kind' => $v['published'] ? 'article' : 'draft','id' => $v['published'] ? $v['article'] : $v['id'],
        'article_id' => $v['article'],'title' => $v['title']];
}

function kbEditorSearch(PDO $db, int $owner, array $input): array
{
    kbEditorFields($input, ['operation','scope','query','offset']);
    kbCheck(is_string($input['query']) && mb_strlen($input['query']) <= 160);
    kbCheck(in_array($input['scope'], ['all','article','draft'], true));
    $needle = kbFold($input['query']);
    $matches = [];
    $skip = $input['offset'];
    $where = match ($input['scope']) {
        'article' => 'v.published=1 AND v.id=a.current_id',
        'draft' => 'v.published=0 AND v.owner=?',
        default => '(v.published=1 AND v.id=a.current_id) OR (v.published=0 AND v.owner=?)',
    };
    $stmt = kbQuery($db, KB_SELECT."a.archived=0 AND ($where) ORDER BY v.modified DESC,v.id DESC", $input['scope'] === 'article' ? [] : [$owner]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $v = kbDecode($row);
        $fields = [$v['title'],$v['intro'],...$v['tags'],...array_column($v['outline'], 1),
            KB_FORMS[$v['form']] ?? '',html_entity_decode(strip_tags($v['body']), ENT_QUOTES, 'UTF-8')];
        if (($needle !== '' && !str_contains(kbFold(implode(' ', $fields)), $needle)) || $skip-- > 0) {
            continue;
        }
        if (count($matches) === 10) {
            return ['items' => $matches,'next_offset' => $input['offset'] + 10];
        }
        $matches[] = kbEditorReference($v);
    }
    return ['items' => $matches,'next_offset' => null];
}

function kbEditorSource(PDO $db, int $owner, array $input): array
{
    kbCheck(is_int($input['id']) && $input['id'] > 0 && in_array($input['kind'], ['article','draft'], true));
    $published = $input['kind'] === 'article';
    $where = $published ? 'a.id=? AND v.id=a.current_id AND v.published=1' : 'v.id=? AND v.owner=? AND v.published=0';
    $args = $published ? [$input['id']] : [$input['id'],$owner];
    $row = kbQuery($db, KB_SELECT.'a.archived=0 AND '.$where.staffAccessLockClause($db), $args)->fetch(PDO::FETCH_ASSOC);
    kbCheck((bool)$row);
    return kbDecode($row);
}

// Only split canonical kbClean output. Tags, media references and file metadata never enter the text sent to the client.
function kbEditorParts(string $html): array
{
    $chunks = preg_split('~(<[^>]+>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    kbCheck(is_array($chunks));
    $parts = $stack = [];
    $url = null;
    foreach ($chunks as $i => $chunk) {
        if ($chunk[0] !== '<') {
            $text = html_entity_decode($chunk, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (trim($text) !== '') {
                $parts[] = ['index' => $i,'context' => implode('/', $stack),'text' => $text,'url' => $url];
            }
        } elseif (str_starts_with($chunk, '</')) {
            if (array_pop($stack) === 'a') {
                $url = null;
            }
        } elseif (preg_match('~^<([a-z0-9]+)~', $chunk, $m) && !in_array($m[1], ['img','br'], true)) {
            $stack[] = $m[1];
            if ($m[1] === 'a' && preg_match('~ href="([^"]+)"~', $chunk, $href)) {
                $url = html_entity_decode($href[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }
    }
    return [$chunks,$parts];
}

function kbEditorRead(array $v, array $parts, string $token, int $offset): array
{
    // Character offsets permit even one long paragraph to span multiple responses.
    $page = [];
    $pos = 0;
    $next = null;
    foreach ($parts as $part) {
        $length = mb_strlen($part['text']);
        $start = max(0, $offset - $pos);
        $pos += $length;
        if ($start >= $length) {
            continue;
        }
        if (count($page) >= 80 || $pos - $length >= $offset + 8000) {
            $next = $pos - $length;
            break;
        }
        $part['text'] = mb_substr($part['text'], $start, min($length - $start, $offset + 8000 - ($pos - $length + $start)));
        $page[] = $part;
        if ($pos > $offset + 8000) {
            $next = $offset + 8000;
            break;
        }
    }
    return kbEditorReference($v) + kbPictureSummary($v) + ['token' => $token,'intro' => $v['intro'],'tags' => $v['tags'],'parts' => $page,'next_offset' => $next,
        'stale' => !$v['published'] && $v['base_revision'] !== $v['article_revision']];
}

function kbEditorModify(PDO $db, int $owner, array $v, array $chunks, array $parts, array $input): array
{
    kbCheck(is_array($input['changes']) && array_is_list($input['changes']) && count($input['changes']) <= 40);
    kbCheck(is_string($input['append']) && strlen($input['append']) <= KB_INPUT_LIMIT);
    if ($v['published']) {
        $other = kbQuery(
            $db,
            'SELECT id FROM kb_versions WHERE article=? AND owner=? AND published=0 AND base_revision=? LIMIT 1'.staffAccessLockClause($db),
            [$v['article'],$owner,$v['article_revision']]
        )->fetchColumn();
        kbCheck(!$other, 'Pro článek již máte vlastní koncept. Načtěte jej podle čísla '.(int)$other.'.');
    } else {
        kbCheck($v['base_revision'] === $v['article_revision'], KB_STALE);
    }
    $byIndex = array_column($parts, null, 'index');
    $used = [];
    $source = $v;
    foreach ($input['changes'] as $change) {
        kbCheck(is_array($change));
        kbEditorFields($change, ['index','before','after','link_article']);
        ['index' => $index,'before' => $before,'after' => $after,'link_article' => $link] = $change;
        kbCheck(is_int($index) && !isset($used[$index]) && is_string($before) && ($before !== '' || $index === -2) && is_string($after));
        kbCheck(is_int($link) && $link >= 0 && !str_contains($after, "\0"));
        $used[$index] = true;
        if ($index === -1 || $index === -2) {
            $field = $index === -1 ? 'title' : 'intro';
            kbCheck(!$link && $v[$field] === $before && ($index !== -1 || trim($after) !== ''), KB_STALE);
            $source[$field] = $after;
            continue;
        }
        kbCheck(isset($byIndex[$index]), KB_STALE);
        $part = $byIndex[$index];
        $text = $part['text'];
        $pos = strpos($text, $before);
        kbCheck($pos !== false && $pos === strrpos($text, $before), 'Vyberte jednoznačný úsek v dané části.');
        $insert = kbH($after);
        $heading = preg_match('~(?:^|/)h[23](?:/|$)~', $part['context']);
        if ($link) {
            kbCheck(!$heading && $part['url'] === null && trim($after) !== '' && $link !== $v['article'], 'Vyberte text mimo nadpis a odkaz na jiný vydaný článek.');
            $insert = '<a href="coach_library.php?article='.$link.'">'.$insert.'</a>';
        }
        $chunks[$index] = kbH(substr($text, 0, $pos)).$insert.kbH(substr($text, $pos + strlen($before)));
        kbCheck(!$heading || trim($chunks[$index]) !== '', 'Nadpis nesmí být prázdný.');
    }
    $source['body'] = implode('', $chunks);
    if (trim($input['append']) !== '') {
        $extra = kbInputBody($input['append']);
        kbCheck(
            !preg_match('~href="https?://kis\.kovopraha\.cz/coach_library\.php(?!\?article=[1-9]\d*")~i', $extra),
            'Použijte odkaz na vydaný článek, nikoli do editoru, verze či přílohy.'
        );
        $source['body'] .= preg_replace('~href="https://kis\.kovopraha\.cz/coach_library\.php\?article=([1-9]\d*)"~', 'href="coach_library.php?article=$1"', $extra);
    }
    $payload = kbPayload(['tags' => implode(',', $v['tags'])] + $source, $v['files'], $v['id']);
    kbCheck($payload['images'] === $v['images'] && $payload['groups'] === $v['groups']);
    kbCheck($payload['body'] !== $v['body'] || $payload['title'] !== $v['title'] || $payload['intro'] !== $v['intro'], 'Žádná změna.');
    foreach (array_diff($payload['links'], $v['links']) as $target) {
        kbCheck(
            $target !== $v['article'] && kbQuery($db, 'SELECT id FROM kb_articles WHERE id=? AND archived=0 AND current_id>0'.staffAccessLockClause($db), [$target])->fetchColumn(),
            'Odkaz musí vést na jiný vydaný článek.'
        );
    }
    if ($v['published']) {
        $id = kbNewDraft($db, $owner, $v['article'], $v['article_revision'], $source);
    } else {
        $id = $v['id'];
        $changed = kbQuery(
            $db,
            'UPDATE kb_versions SET payload=?,revision=revision+1,modified=? WHERE id=? AND revision=? AND owner=? AND published=0',
            [kbJson($payload),time(),$id,$v['revision'],$owner]
        );
        kbCheck($changed->rowCount() === 1, KB_STALE);
    }
    kbAudit($db, $owner, 'draft_edit', $id, ['article' => $v['article'],'source' => $v['id'],'revision' => $v['revision']]);
    return ['draft_id' => $id,'article_id' => $v['article'],'published' => false] + kbPictureSummary($payload);
}

function kbEditorRequest(PDO $db, #[SensitiveParameter] string $key, #[SensitiveParameter] array $input): array
{
    return staffAccessTransaction($db, static function () use ($db, $key, $input): array {
        kbCheck(kbEditorCredential($key));
        $owner = (int)kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER');
        kbCheck(kbIntakeOwner(kbCoaches($db, $owner)[$owner] ?? []));
        $op = $input['operation'] ?? null;
        kbCheck(in_array($op, ['search','read','edit'], true));
        if ($op !== 'edit') {
            kbCheck(is_int($input['offset'] ?? null) && $input['offset'] >= 0 && $input['offset'] <= 1000000);
        }
        if ($op === 'search') {
            return kbEditorSearch($db, $owner, $input);
        }
        kbEditorFields($input, $op === 'read' ? ['operation','kind','id','offset'] : ['operation','kind','id','token','changes','append']);
        $v = kbEditorSource($db, $owner, $input);
        $token = hash('sha256', kbJson([$v['article'],$v['id'],$v['revision'],$v['article_revision'],$v['published']]));
        [$chunks,$parts] = kbEditorParts($v['body']);
        if ($op === 'read') {
            return kbEditorRead($v, $parts, $token, $input['offset']);
        }
        kbCheck($input['token'] === $token, KB_STALE);
        return kbEditorModify($db, $owner, $v, $chunks, $parts, $input);
    });
}
