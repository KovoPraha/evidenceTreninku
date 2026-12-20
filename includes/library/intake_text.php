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
    kbCheck(!preg_match('~</?[a-zA-Z][^>]*>|!\[~', $body), 'Použijte značku [OBRÁZEK 1] na vlastním řádku. Soubor doplníte v editoru. HTML není podporováno.');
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
    $sports = implode(', ', KB_SPORTS);
    $ages = implode(', ', KB_AGES);
    $forms = implode(', ', KB_FORMS);
    $tags = 'Štítky – navrhni 5 až 10 relevantních českých klíčových slov nebo krátkých slovních spojení, '
        . 'která umožní vyhledávání a automatické doporučování tematicky podobných článků. '
        . 'Používej ustálenou trenérskou terminologii. Každý štítek smí mít maximálně 48 znaků.';

    return <<<PROMPT
Převeď poslední finální verzi článku připraveného v tomto vlákně do importního formátu KIS 1 pro Trenérskou knihovnu našeho cyklistického oddílu.

OBSAH ČLÁNKU

- Zachovej kompletní obsah článku, jeho odbornou úroveň, autorský styl a terminologii.
- Nic nezkracuj, nesumarizuj ani obsahově nepřepracovávej.
- Zachovej všechny číselné údaje, tréninkové parametry, jednotky, příklady, citace, zdroje a odkazy.
- Nezahrnuj naši předchozí diskusi, pracovní poznámky ani komentáře k tvorbě článku.
- Nedoplňuj žádné nové odborné informace.
- Zachovej přirozený autorský projev trenéra.
- Pokud článek obsahuje tabulky, převeď je do přehledných seznamů se zachováním všech údajů.

METADATA

Automaticky připrav následující údaje podle obsahu článku.

Název – zachovej původní název, případně navrhni výstižný název do 180 znaků.

Úvod – vytvoř krátký, věcný a atraktivní perex o 2 až 4 větách, maximálně 700 znaků. Trenér by měl pochopit, co se v článku dozví a jak jej může využít.

Disciplíny – vyber jednu nebo více odpovídajících hodnot výhradně z tohoto seznamu:
$sports

Věk – vyber jednu nebo více odpovídajících hodnot výhradně z tohoto seznamu:
$ages

Forma – vyber nejvýše jednu odpovídající hodnotu:
$forms

Pokud žádná forma neodpovídá charakteru článku, například u odborného metodického textu, ponech pole prázdné.

$tags

Více hodnot odděluj čárkou. Volbu pro všechny nikdy nekombinuj s jednotlivými možnostmi. Pokud si zařazením nejsi jistý, ponech příslušné pole prázdné.

FORMÁTOVÁNÍ

- Hlavní kapitoly označ pomocí ##
- Podkapitoly označ pomocí ###
- Nadpisy formuluj srozumitelně a výstižně, protože z nich systém automaticky vytvoří osnovu článku.
- Nevytvářej samostatný obsah ani seznam kapitol.
- Každý odstavec začni na novém řádku.
- Pro odrážky používej pomlčku.
- Pro číslované seznamy používej 1. 2. 3.
- Důležité pojmy můžeš zvýraznit pomocí **tučného textu**.
- Pro kurzívu používej *text*.
- Odkazy zapisuj jako [název odkazu](https://adresa.cz).
- Každý skutečný obrázek, graf či fotografii ve zdroji zachovej na původním místě pomocí značky [OBRÁZEK 1] na samostatném řádku.
- Čísluj od 1 v pořadí obrázků v dokumentu. Popisek napiš na řádek před značkou.
- Zachovej i existující značky, nezdvojuj je, nevymýšlej nové obrázky. Soubory se doplní zvlášť v editoru.
- Nepoužívej HTML, obrázkové odkazy, markdownové tabulky ani emoji.
- Název článku již neopakuj v samotném těle článku.
- Nepřidávej autora, datum, přístupová oprávnění, publikum ani stav publikace.

VÝSTUP

Výsledek vrať jako jediný kopírovatelný blok kódu v prostém textu. Před blok ani za něj nepiš žádný komentář, vysvětlení nebo doporučení.

Dodrž přesně následující strukturu včetně názvů polí a oddělovače tří pomlček. Text v hranatých závorkách nahraď skutečným obsahem.

KIS 1
Název: [Název článku]
Úvod: [Krátký perex]
Disciplíny: [Vybrané disciplíny]
Věk: [Vybrané věkové kategorie]
Forma: [Vybraná forma]
Štítky: [Jednotlivé štítky oddělené čárkou]
---
## [Název první kapitoly]

[Text první kapitoly]

## [Název druhé kapitoly]

[Text druhé kapitoly]

### [Případná podkapitola]

[Text podkapitoly]

Pokračuj až do úplného konce článku.

Před odevzdáním interně zkontroluj správnost importního formátu, povolené hodnoty kategorií a úplnost článku. Výsledek této kontroly nevypisuj.
PROMPT;
}
