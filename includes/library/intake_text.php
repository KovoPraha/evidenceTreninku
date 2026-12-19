<?php

declare(strict_types=1);

require_once __DIR__.'/content.php';

const KB_INPUT_LIMIT = 120000;
const KB_INPUT_EXAMPLE = <<<'TEXT'
KIS 1
Název: Semafor na kolech
Úvod: Hra na reakci na signál.
Disciplíny: Cyklokroužek, MTB
Věk: Přípravka, Mladší žáci
Forma: Hra
Štítky: reakce, rovnováha
---
## Příprava
Vyznačte prostor pro hru.

## Průběh
Před startem si společně zopakujte význam jednotlivých barev.
TEXT;

function kbInputChoices(string $line, array $choices, string $field): array
{
    $result = [];
    $lookup = array_flip(array_map('kbFold', $choices));
    foreach (preg_split('/[,;]/', $line) ?: [] as $value) {
        $key = kbFold($value);
        if ($key !== '') {
            kbCheck(isset($lookup[$key]), 'Neznámá volba v poli '.$field.'. Použijte některou z nabízených hodnot.');
            $result[$lookup[$key]] = true;
        }
    }
    return array_keys($result);
}

// Text nodes only. No raw HTML, embedded media, URL fetching or recursive Markdown.
function kbInputInline(string $line): string
{
    $pattern = '~(\*\*[^*\n]+\*\*|\*[^*\n]+\*|\[[^\]\n]+\]\([^\s()]+\))~u';
    $parts = preg_split($pattern, $line, -1, PREG_SPLIT_DELIM_CAPTURE);
    kbCheck(is_array($parts), 'Rozdělte dlouhý řádek na kratší odstavce.');
    $html = '';
    foreach ($parts as $index => $part) {
        if ($index % 2 === 0) {
            $html .= kbH($part);
        } elseif ($part[0] === '[') {
            [$label,$href] = explode('](', substr($part, 1, -1), 2);
            kbCheck(preg_match('~^https?://~i', $href) === 1 && filter_var($href, FILTER_VALIDATE_URL) !== false, 'Zkontrolujte odkaz. Použijte adresu s https:// nebo http://.');
            $html .= '<a href="'.kbH($href).'">'.kbH($label).'</a>';
        } elseif (str_starts_with($part, '**')) {
            $html .= '<strong>'.kbH(substr($part, 2, -2)).'</strong>';
        } else {
            $html .= '<em>'.kbH(substr($part, 1, -1)).'</em>';
        }
    }
    return $html;
}

function kbInputBody(string $body): string
{
    kbCheck(trim($body) !== '', 'Doplňte text článku za oddělovač ---.');
    kbCheck(!preg_match('~</?[a-zA-Z][^>]*>|!\[~', $body), 'Odstraňte HTML a obrázky. Fotografie můžete přidat v editoru.');
    $html = $list = '';
    $next = 1;
    foreach (explode("\n", $body) as $raw) {
        $line = trim($raw);
        kbCheck(strlen($line) <= 12000, 'Rozdělte dlouhý řádek na kratší odstavce.');
        $kind = '';
        if (preg_match('/^([-*+]|\d+[.)])\s+(.+)$/u', $line, $match)) {
            if (strlen($match[1]) === 1) {
                $kind = 'ul';
            } elseif (substr($match[1], 0, -1) === (string)$next) {
                $kind = 'ol';
            }
        }
        // Keep dates, non-sequential numbers and training loads verbatim.
        $next = $kind === 'ol' ? $next + 1 : 1;
        if ($list !== $kind) {
            $html .= ($list ? '</'.$list.'>' : '').($kind ? '<'.$kind.'>' : '');
            $list = $kind;
        }
        if ($kind) {
            $html .= '<li>'.kbInputInline($match[2]).'</li>';
        } elseif (preg_match('/^(##|###)\s+(.+)$/u', $line, $h)) {
            $tag = strlen($h[1]) === 2 ? 'h2' : 'h3';
            $html .= '<'.$tag.'>'.kbH($h[2]).'</'.$tag.'>';
        } elseif ($line !== '') {
            $html .= '<p>'.kbInputInline($line).'</p>';
        }
    }
    return $html.($list ? '</'.$list.'>' : '');
}

function kbInputPayload(string $source): array
{
    kbCheck(
        strlen($source) <= KB_INPUT_LIMIT && mb_check_encoding($source, 'UTF-8') && !preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $source),
        'Vložte platný text do 120 000 bajtů.'
    );
    $text = trim(str_replace(["\r\n","\r"], "\n", $source));
    $fence = str_repeat(chr(96), 3);
    if (str_starts_with($text, $fence) && str_ends_with($text, "\n".$fence)) {
        $text = trim(substr($text, (int)strpos($text, "\n"), -4));
    }
    $parts = preg_split('/^---[ \t]*$/m', $text, 2);
    $lines = explode("\n", trim($parts[0]));
    kbCheck(count($parts) === 2 && trim(array_shift($lines)) === 'KIS 1', 'Vložte celý blok od KIS 1 včetně oddělovače --- a článku. Vzor je níže.');
    $fields = ['nazev' => 'title','uvod' => 'intro','discipliny' => 'sports','vek' => 'ages','forma' => 'form','stitky' => 'tags'];
    $p = [];
    foreach ($lines as $line) {
        if (trim($line) === '') {
            continue;
        }
        $pair = explode(':', $line, 2);
        $key = $fields[kbFold($pair[0])] ?? '';
        kbCheck($key !== '' && !isset($p[$key]) && count($pair) === 2, 'Zkontrolujte hlavičku podle vzoru. Pole se nesmějí opakovat.');
        $p[$key] = trim($pair[1]);
    }
    kbCheck(($p['title'] ?? '') !== '', 'Doplňte název článku.');
    foreach ($p as $field) {
        kbCheck(!preg_match('~</?[a-zA-Z][^>]*>~', $field), 'Odstraňte HTML z hlavičky.');
    }
    $p['sports'] = kbInputChoices($p['sports'] ?? '', KB_SPORTS, 'Disciplíny');
    $p['ages'] = kbInputChoices($p['ages'] ?? '', KB_AGES, 'Věk');
    $forms = kbInputChoices($p['form'] ?? '', KB_FORMS, 'Forma');
    kbCheck(count($forms) <= 1, 'Vyberte nejvýše jednu formu.');
    $p['form'] = $forms[0] ?? '';
    $p['body'] = kbInputBody($parts[1]);
    return kbPayload($p, [], 0);
}

function kbInputPrompt(): string
{
    return "Převeď poslední schválenou verzi článku do jediného bloku KIS 1 podle vzoru níže. Zachovej přesné znění, čísla a odkazy. "
        ."Vynech naši diskusi, přílohy a publikum. Navrhni úvod, štítky a zařazení, nejistá pole nech prázdná. "
        ."Název do 180 znaků, úvod do 700, nejvýše 20 štítků po 48 znacích. "
        ."Použij ## a ### pro nadpisy, jednotlivé odstavce odděl novým řádkem. Povoleny jsou seznamy, **tučně**, *kurzíva* a [popis](https://example.org). "
        ."Bez HTML a obrázků. Více hodnot odděl čárkou.\nDisciplíny: ".implode(', ', KB_SPORTS)
        .".\nVěk: ".implode(', ', KB_AGES).".\nJedna forma: ".implode(', ', KB_FORMS).".\n\n".KB_INPUT_EXAMPLE;
}
