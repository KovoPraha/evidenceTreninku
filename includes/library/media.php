<?php

declare(strict_types=1);

require_once __DIR__ . '/access.php';
require_once dirname(__DIR__) . '/private_storage.php';
require_once dirname(__DIR__) . '/secure_upload.php';

function kbPath(string $key): string
{
    kbCheck(preg_match('/^[a-f0-9]{32}$/D', $key) === 1);
    $path = privateStorageEnsureDirectory(PRIVATE_STORAGE_KB) . DIRECTORY_SEPARATOR . $key;
    kbCheck(!is_link($path));
    return $path;
}

function kbOffice(string $path, string $ext, string $mime): void
{
    $error = 'Soubor Office není podporovaný. Uložte jej bez maker, vložených objektů a hesla nebo jako PDF.';
    if ($ext === 'doc' || $ext === 'xls') {
        $word = $ext === 'doc';
        kbCheck($mime === ($word ? 'application/msword' : 'application/vnd.ms-excel'), $error);
        $bytes = (string)file_get_contents($path);
        kbCheck(str_starts_with($bytes, hex2bin('d0cf11e0a1b11ae1')) && strlen($bytes) % 512 === 0, $error);
        $names = [];
        // Legacy OLE directory records are 128-byte aligned. Reject unexpected storages and active streams.
        for ($i = 512;$i + 128 <= strlen($bytes);$i += 128) {
            $length = ord($bytes[$i + 64]);
            $type = ord($bytes[$i + 66]);
            if (!in_array($type, [1,2,5], true) || $length < 4 || $length > 64 || $length % 2 || substr($bytes, $i + $length - 2, 2) !== "\0\0") {
                continue;
            }
            $name = strtolower(mb_convert_encoding(substr($bytes, $i, $length - 2), 'UTF-8', 'UTF-16LE'));
            if (!preg_match('/^[\x01-\x05]?[a-z0-9_ .-]+$/D', $name)) {
                continue;
            }
            kbCheck($type !== 1 && !preg_match('/vba|macro|objectpool|encrypted|ole10native|package/', $name), $error);
            $names[$name] = 1;
        }
        kbCheck(isset($names['root entry']) && ($word ? isset($names['worddocument']) : isset($names['workbook']) || isset($names['book'])), $error);
        return;
    }
    kbCheck(in_array($ext, ['docx','xlsx'], true) && class_exists(ZipArchive::class), $error);
    $zip = new ZipArchive();
    kbCheck($zip->open($path, ZipArchive::RDONLY) === true, $error);
    try {
        $main = $ext === 'docx' ? 'word/document.xml' : 'xl/workbook.xml';
        $expected = $ext === 'docx' ? 'wordprocessingml.document' : 'spreadsheetml.sheet';
        $total = 0;
        kbCheck($zip->numFiles <= 1500, $error);
        $seen = [];
        for ($i = 0;$i < $zip->numFiles;$i++) {
            $file = $zip->statIndex($i);
            kbCheck((bool)$file, $error);
            $total += $file['size'];
            $name = strtolower($file['name']);
            kbCheck($total <= 64 * 1024 * 1024 && ($file['encryption_method'] ?? -1) === 0 && !isset($seen[$name]), $error);
            kbCheck(!str_contains($name, '\\') && !preg_match('~(^/|\.\.|vba|activex|macrosheet|embedding|\.bin$|\.exe$|\.js$)~', $name), $error);
            $seen[$name] = true;
        }
        $types = $zip->getFromName('[Content_Types].xml', 262144);
        kbCheck($types && stripos($types, 'macroEnabled') === false && str_contains($types, $expected.'.main+xml') && $zip->locateName($main) !== false, $error);
    } finally {
        $zip->close();
    }
}

function kbUpload(array $file, array &$created): array
{
    $source = (string)$file['tmp_name'];
    kbCheck(
        $file['error'] === UPLOAD_ERR_OK && is_uploaded_file($source) && filesize($source) <= PRIVATE_STORAGE_DEFAULT_MAX_BYTES,
        'Nahrání selhalo. Zkontrolujte limit souboru a připojení.'
    );
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($source);
    $photo = in_array($mime, ['image/png','image/jpeg','image/webp'], true);
    $key = bin2hex(random_bytes(16));
    $dest = kbPath($key);
    if ($photo) {
        $ext = 'jpg';
        secureUploadReencodeImageToJpeg($source, $dest, true, PRIVATE_STORAGE_DEFAULT_MAX_BYTES);
    } else {
        if ($ext === 'pdf') {
            kbCheck($mime === 'application/pdf' && file_get_contents($source, false, null, 0, 5) === '%PDF-', 'Soubor není platné PDF.');
        } else {
            kbOffice($source, $ext, (string)$mime);
        }
        kbCheck(move_uploaded_file($source, $dest), 'Soubor nelze uložit.');
    }
    $created[] = $dest;
    @chmod($dest, 0600);
    $size = filesize($dest);
    kbCheck($size > 0 && $size <= PRIVATE_STORAGE_DEFAULT_MAX_BYTES, 'Příloha přesáhla limit 10 MiB.');
    $title = mb_substr(trim(pathinfo($file['name'], PATHINFO_FILENAME)), 0, 140) ?: 'Příloha';
    return [$key, ['title' => $title,'alt' => $title,'ext' => $ext,'size' => $size]];
}

function kbFiles(array $files, array $form, array $uploads, array &$created): array
{
    $result = [];
    foreach ($files as $key => $file) {
        if (isset($form['remove'][$key])) {
            continue;
        }
        foreach (['title','alt'] as $field) {
            $file[$field] = trim(mb_substr((string)($form[$field.'File'][$key] ?? $file[$field]), 0, 160));
        }
        $file['order'] = (int)($form['order'][$key] ?? 100);
        $result[$key] = $file;
    }
    uasort($result, static fn ($a, $b) => $a['order'] <=> $b['order']);
    foreach (($uploads['error'] ?? []) as $index => $error) {
        if ($error !== UPLOAD_ERR_NO_FILE) {
            kbCheck(count($result) < 12, 'Nejvýše 12 příloh na článek.');
            [$key,$asset] = kbUpload(array_map(static fn ($values) => $values[$index], $uploads), $created);
            $result[$key] = $asset;
        }
    }
    kbCheck(array_sum(array_column($result, 'size')) <= PRIVATE_STORAGE_MAX_BATCH_BYTES, 'Přílohy dohromady přesáhly 30 MiB.');
    return $result;
}

function kbSendFile(array $item, string $key): never
{
    $file = $item['files'][$key] ?? null;
    kbCheck($file && is_file(kbPath($key)));
    $path = kbPath($key);
    $image = $file['ext'] === 'jpg';
    $name = preg_replace('~[^\p{L}\p{N} ._-]~u', '_', $file['title']) . '.' . $file['ext'];
    header('Content-Type: '.($image ? 'image/jpeg' : 'application/octet-stream'));
    header('Content-Disposition: '.($image ? 'inline' : 'attachment')."; filename*=UTF-8''".rawurlencode($name));
    header('Content-Security-Policy: sandbox');
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: '.filesize($path));
    session_write_close();
    readfile($path);
    exit;
}
