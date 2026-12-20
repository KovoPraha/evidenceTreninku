<?php

declare(strict_types=1);

require_once __DIR__.'/media.php';

// The document is used only during this request. Read embedded pictures in body order,
// never in ZIP filename order. No external relationships or extracted directories.
function kbWordXml(ZipArchive $zip, string $part): DOMDocument
{
    $xml = $zip->getFromName($part, 4194305);
    $doc = new DOMDocument();
    kbCheck(is_string($xml) && strlen($xml) <= 4194304 && !str_contains($xml, "\0") && stripos($xml, '<!DOCTYPE') === false
        && $doc->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) && !$doc->doctype, 'Dokument nelze načíst. Vyberte jednotlivé obrázky.');
    return $doc;
}

function kbWordImages(string $path): Generator
{
    kbOffice($path, 'docx', '');
    $zip = new ZipArchive();
    kbCheck($zip->open($path, ZipArchive::RDONLY) === true);
    try {
        $targets = [];
        foreach (kbWordXml($zip, 'word/_rels/document.xml.rels')->getElementsByTagNameNS('*', 'Relationship') as $rel) {
            if (str_ends_with($rel->getAttribute('Type'), '/image') && strtolower($rel->getAttribute('TargetMode')) !== 'external') {
                $id = $rel->getAttribute('Id');
                kbCheck($id !== '' && !isset($targets[$id]));
                $targets[$id] = $rel->getAttribute('Target');
            }
        }
        $xp = new DOMXPath(kbWordXml($zip, 'word/document.xml'));
        $images = $xp->query('//*[local-name()="body"]//*[local-name()="blip" or local-name()="imagedata"]');
        kbCheck($images && $images->length > 0 && $images->length <= 12, 'Ve Wordu musí být 1 až 12 vložených obrázků v těle dokumentu.');
        $total = 0;
        foreach ($images as $i => $image) {
            $id = $xp->evaluate('string(@*[local-name()="embed" or local-name()="id"])', $image);
            $target = $targets[$id] ?? '';
            kbCheck(
                preg_match('~^(?:/word/)?media/[^/\\\\:]+\\.(?:png|jpe?g|webp)$~iD', $target) === 1,
                'Dokument obsahuje odkaz nebo nepodporovaný obrázek. Vložte přímo JPG, PNG nebo WebP.'
            );
            $name = str_starts_with($target, '/') ? substr($target, 1) : 'word/'.$target;
            $bytes = $zip->getFromName($name, PRIVATE_STORAGE_DEFAULT_MAX_BYTES + 1);
            kbCheck(is_string($bytes) && $bytes !== '' && strlen($bytes) <= PRIVATE_STORAGE_DEFAULT_MAX_BYTES, 'Obrázek chybí nebo je větší než 10 MiB.');
            $total += strlen($bytes);
            kbCheck($total <= PRIVATE_STORAGE_MAX_BATCH_BYTES, 'Obrázky ve Wordu přesáhly 30 MiB.');
            yield $i + 1 => $bytes;
        }
    } finally {
        $zip->close();
    }
}

const KB_PICTURE_MARK = '\[\s*obr[aá]zek\s+([0-9]+)\s*\]';

function kbMissingPictures(string $html): array
{
    preg_match_all('~'.KB_PICTURE_MARK.'~iu', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'), $found);
    return $found[1];
}

function kbPictureSummary(array $item): array
{
    return ['image_count' => count($item['images'] ?? []),'missing_pictures' => array_map('intval', kbMissingPictures($item['body'] ?? ''))];
}

function kbPictureBlocks(string $html): array
{
    // Match whole standalone paragraphs only, including the bold placeholders in older imports.
    preg_match_all('~<(p|div)>(?:\s|<(?:strong|b|em|i|br)>)*'.KB_PICTURE_MARK.'(?:\s|</(?:strong|b|em|i)>|<br>)*</\1>~iu', $html, $matches, PREG_SET_ORDER);
    $blocks = [];
    foreach ($matches as [$block,,$number]) {
        kbCheck(
            (string)(int)$number === $number && (int)$number >= 1 && (int)$number <= 12 && !isset($blocks[$number]),
            'Každou značku použijte jen jednou s číslem od 1 do 12.'
        );
        $blocks[$number] = $block;
    }
    kbCheck(count($blocks) === count(kbMissingPictures($html)), 'Umístěte každou značku [OBRÁZEK 1] na samostatný odstavec.');
    return $blocks;
}

function kbPictureBytes(#[SensitiveParameter] array $uploads): Generator
{
    $errors = $uploads['error'] ?? [];
    kbCheck(is_array($errors) && count($errors) >= 1 && count($errors) <= 12, 'Vyberte soubor znovu.');
    foreach ($errors as $n => $error) {
        $path = $uploads['tmp_name'][$n] ?? '';
        kbCheck(
            $error === UPLOAD_ERR_OK && is_string($path) && is_uploaded_file($path) && filesize($path) <= PRIVATE_STORAGE_DEFAULT_MAX_BYTES,
            'Nahrání obrázků se nezdařilo. Zkontrolujte limit 10 MiB na soubor.'
        );
        if ($n === 0) {
            kbCheck(count($errors) === 1 && strtolower(pathinfo($uploads['name'][$n], PATHINFO_EXTENSION)) === 'docx', 'Vyberte jeden soubor DOCX.');
            yield from kbWordImages($path);
            return;
        }
        kbCheck(is_int($n) && $n >= 1 && $n <= 12);
        yield $n => file_get_contents($path);
    }
}

function kbPlacePictures(array $data, int $version, iterable $pictures, array $captions, int $expected, array &$created): array
{
    $blocks = kbPictureBlocks($data['body']);
    $replace = [];
    $added = [];
    kbCheck($expected > 0 && $expected <= 12 && count($data['files']) + $expected <= 12, 'Nejvýše 12 obrázků a příloh na článek.');
    foreach ($pictures as $number => $bytes) {
        kbCheck(
            isset($blocks[$number]) && !isset($replace[$blocks[$number]]) && count($replace) < $expected,
            'Obrázky nesouhlasí se značkami v textu. Zkontrolujte jejich počet a číslování.'
        );
        kbCheck(
            is_string($bytes) && in_array((new finfo(FILEINFO_MIME_TYPE))->buffer($bytes), ['image/png','image/jpeg','image/webp'], true),
            'Podporované obrázky jsou JPG, PNG a WebP.'
        );
        $tmp = tmpfile();
        kbCheck($tmp !== false, 'Obrázek nelze zpracovat.');
        try {
            kbCheck(fwrite($tmp, $bytes) === strlen($bytes) && fflush($tmp));
            $key = bin2hex(random_bytes(16));
            $dest = kbPath($key);
            $created[] = $dest;
            $stored = secureUploadReencodeImageToJpeg(stream_get_meta_data($tmp)['uri'], $dest, false, PRIVATE_STORAGE_DEFAULT_MAX_BYTES);
            @chmod($dest, 0600);
        } finally {
            fclose($tmp);
        }
        $title = mb_substr(trim((string)($captions[$number] ?? '')), 0, 160) ?: 'Obrázek '.$number;
        $data['files'][$key] = ['title' => $title,'alt' => $title,'ext' => 'jpg','size' => $stored['byte_size']];
        kbCheck(
            $stored['byte_size'] <= PRIVATE_STORAGE_DEFAULT_MAX_BYTES && array_sum(array_column($data['files'], 'size')) <= PRIVATE_STORAGE_MAX_BATCH_BYTES,
            'Obrázek po uložení přesáhl 10 MiB nebo přílohy dohromady přesáhly 30 MiB.'
        );
        $replace[$blocks[$number]] = '<figure><img data-file="'.$key.'"></figure>';
        $added[] = $key;
    }
    kbCheck(count($replace) === $expected, 'Počet obrázků neodpovídá značkám. Zkontrolujte dokument a číslování.');
    $clean = kbClean(strtr($data['body'], $replace), $data['files'], $version);
    kbCheck(!array_diff($added, $clean['images']) && !array_diff($data['images'], $clean['images']), 'Zkontrolujte polohu obrázků.');
    return $clean + $data;
}
