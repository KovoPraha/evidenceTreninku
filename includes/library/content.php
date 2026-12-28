<?php

declare(strict_types=1);

require_once __DIR__ . '/pictures.php';

function kbH(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function kbFold(string $s): string
{
    return strtr(mb_strtolower(trim($s)), array_combine(
        mb_str_split('áčďéěíňóřšťúůýžäľôöü'),
        str_split('acdeeinorstuuyzaloou')
    ));
}

function kbTags(string $s): array
{
    $tags = [];
    foreach (preg_split('/[,;\n]+/', $s) ?: [] as $tag) {
        $tag = trim($tag);
        if ($tag !== '') {
            kbCheck(mb_strlen($tag) <= 48, 'Štítek smí mít nejvýše 48 znaků.');
            $tags[kbFold($tag)] = $tag;
        }
    }
    kbCheck(count($tags) <= 20, 'Použijte nejvýše 20 štítků.');
    return array_values($tags);
}

function kbFileUrl(int $id, string $key): string
{
    if ($id < 0) {
        return 'coach_library.php?tab=series&asset='.(-$id).'&file='.$key;
    }
    return 'coach_library.php?version='.$id.'&file='.$key;
}

// Reconstruct supported nodes from text and validated references. Never output pasted markup or arbitrary attributes.
function kbClean(string $html, array $files, int $version): array
{
    kbCheck(strlen($html) <= 300000 && mb_check_encoding($html, 'UTF-8'), 'Text je příliš dlouhý nebo poškozený.');
    $doc = new DOMDocument();
    $doc->loadHTML(
        '<meta charset="utf-8"><body>'.$html.'</body>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
    );
    $outline = $links = $images = [];
    $walk = static function (DOMNode $node, bool $heading = false) use (&$walk, &$outline, &$links, &$images, $version, $files): string {
        if ($node instanceof DOMText) {
            return kbH($node->nodeValue);
        }
        if (!$node instanceof DOMElement || $node->hasAttribute('hidden')) {
            return '';
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['style','script','iframe','video','svg','object','form','template','math','noscript'], true)) {
            return '';
        }
        if ($tag === 'br') {
            return '<br>';
        }
        if ($tag === 'img') {
            $key = $node->getAttribute('data-file');
            if ($heading || ($files[$key]['ext'] ?? '') !== 'jpg') {
                return '';
            }
            $images[] = $key;
            return '<img data-file="'.$key.'" src="'.kbH(kbFileUrl($version, $key)).'" alt="'.kbH($files[$key]['alt']).'">';
        }
        $h = in_array($tag, ['h2','h3'], true);
        $inside = '';
        foreach ($node->childNodes as $child) {
            $inside .= $walk($child, $h || $heading);
        }
        if ($h) {
            $label = trim(html_entity_decode(strip_tags(str_replace('<br>', ' ', $inside)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($label === '') {
                return '';
            }
            $outline[] = [$tag,$label];
            return '<'.$tag.' id="kap-'.count($outline).'">'.kbH($label).'</'.$tag.'>';
        }
        if ($tag === 'a' && !$heading) {
            $url = trim($node->getAttribute('href'));
            if (preg_match('~^coach_library\.php\?article=([1-9]\d*)$~D', $url, $matches)) {
                $links[] = (int)$matches[1];
                return '<a href="'.kbH($url).'">'.$inside.'</a>';
            }
            if (preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
                return '<a rel="noopener noreferrer" href="'.kbH($url).'">'.$inside.'</a>';
            }
        }
        if (in_array($tag, ['p','div','strong','b','em','i','ul','ol','li','blockquote','u','s','sub','sup','figure','figcaption','table','tr','th','td','tbody'], true)) {
            return '<'.$tag.'>'.$inside.'</'.$tag.'>';
        }
        return $inside;
    };
    $body = $doc->getElementsByTagName('body')->item(0);
    $clean = $body ? $walk($body) : '';
    return ['body' => $clean,'outline' => $outline,'links' => $links,'images' => $images];
}

function kbPayload(array $p, array $files, int $id): array
{
    $data = kbClean((string)($p['body'] ?? ''), $files, $id);
    foreach (['title' => 180,'intro' => 700] as $field => $limit) {
        $data[$field] = trim((string)($p[$field] ?? ''));
        kbCheck(mb_strlen($data[$field]) <= $limit, 'Zkraťte název nebo úvod.');
    }
    foreach (['sports' => KB_SPORTS,'ages' => KB_AGES,'groups' => KB_GROUPS] as $key => $options) {
        $values = kbOptions($p[$key] ?? [], $options);
        kbCheck(count($values) < 2 || !in_array('all', $values, true), 'Volbu pro všechny nelze kombinovat s jednotlivými možnostmi.');
        $data[$key] = $values;
    }
    $data['form'] = isset(KB_FORMS[$p['form'] ?? '']) ? $p['form'] : '';
    $data['tags'] = kbTags((string)($p['tags'] ?? ''));
    $data['related'] = array_values(array_unique(array_filter(array_map('intval', (array)($p['related'] ?? [])))));
    kbCheck(count($data['related']) <= 12, 'Vyberte nejvýše 12 doporučených článků.');
    $data['files'] = $files;
    return $data;
}

function kbValidate(array $item, array $actor, array $catalog): void
{
    kbCheck(
        $item['title'] !== '' && $item['outline'] && trim(str_replace(
            ["\u{a0}",'&nbsp;'],
            '',
            strip_tags((string)preg_replace('~<h[23][^>]*>.*?</h[23]>~s', '', $item['body']))
        )) !== '',
        'Vyplňte název, alespoň jednu kapitolu (H2 nebo H3) a vlastní text.'
    );
    kbCheck(!kbMissingPictures($item['body']), 'V článku zbývají značky obrázků. Doplňte obrázky v editoru nebo nepotřebné značky odstraňte.');
    kbCheck($item['sports'] && $item['ages'] && $item['groups'], 'Vyberte disciplínu, věk a publikum.');
    kbCheck($actor['chief'] || (count($item['groups']) === 1 && !array_diff($item['groups'], $actor['groups'])), 'Ověřte publikum článku.');
    foreach (array_merge($item['links'], $item['related']) as $id) {
        kbCheck(isset($catalog[$id]) && $id !== (int)$item['article'], 'Odkaz musí vést na jiný vydaný článek.');
    }
    foreach ($item['files'] as $key => $file) {
        kbCheck($file['title'] !== '' && is_file(kbPath($key)) && ($file['ext'] !== 'jpg' || $file['alt'] !== ''), 'Zkontrolujte názvy, soubory a alternativní texty.');
    }
}

function kbCanRead(array $v, array $actor): bool
{
    return $actor['chief'] || array_intersect($actor['groups'], $v['groups']);
}

function kbCanManage(array $v, array $actor): bool
{
    return $actor['chief'] || ((int)$v['author'] === (int)$actor['id'] && count($v['groups']) === 1 && kbCanRead($v, $actor));
}

function kbProject(array $v, array $actor): array
{
    if (kbCanRead($v, $actor)) {
        return $v;
    }
    return ['locked' => true] + array_intersect_key($v, array_flip(['article','title','outline','method']));
}

function kbMatches(array $v, array $filters): bool
{
    if (in_array($filters['type'] ?? '', ['0','1'], true) && (int)$v['method'] !== (int)$filters['type']) {
        return false;
    }
    $text = [$v['title'],...array_column($v['outline'], 1)];
    if (!empty($v['locked'])) {
        foreach (['full','sports','ages','form','tag','mine'] as $key) {
            if (!empty($filters[$key])) {
                return false;
            }
        }
    } else {
        foreach (['sports','ages'] as $key) {
            if (!empty($filters[$key]) && !array_intersect(['all',...(array)$filters[$key]], $v[$key])) {
                return false;
            }
        }
        if (!empty($filters['form']) && $filters['form'] !== $v['form']) {
            return false;
        }
        if (!empty($filters['tag']) && !in_array(kbFold($filters['tag']), array_map('kbFold', $v['tags']), true)) {
            return false;
        }
        $text = array_merge($text, [$v['intro'],$v['jmeno'],html_entity_decode(strip_tags($v['body']))], $v['tags']);
    }
    return str_contains(kbFold(implode(' ', $text)), kbFold((string)($filters['q'] ?? '')));
}

function kbSimilar(array $item, array $catalog): array
{
    $scores = [];
    foreach ($catalog as $id => $v) {
        if (!empty($v['locked']) || $id === $item['article'] || in_array($id, $item['related'], true)) {
            continue;
        }
        $score = 3 * min(2, count(array_intersect(array_map('kbFold', $item['tags']), array_map('kbFold', $v['tags']))));
        foreach (['sports' => 2,'ages' => 1] as $key => $points) {
            if (array_intersect(array_diff($v[$key], ['all']), $item[$key])) {
                $score += $points;
            }
        }
        if ($score >= 3) {
            $scores[$id] = $score;
        }
    }
    arsort($scores);
    return array_slice(array_keys($scores), 0, 3);
}
