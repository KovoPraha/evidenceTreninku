<?php

declare(strict_types=1);

/** Build the download from one saved programme's draft and current published revision. */
function tvBuildImageZip(PDO $pdo, int $id): string
{
    $query = $pdo->prepare('SELECT p.draft_json,r.document_json FROM tv_programs p LEFT JOIN tv_program_revisions r'
        . ' ON r.id=p.published_revision_id AND r.program_id=p.id WHERE p.id=?');
    $query->execute([$id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        throw new InvalidArgumentException('Program nebyl nalezen.');
    }
    $entries = [];
    foreach (['draft_json' => '', 'document_json' => 'zverejneny-'] as $field => $prefix) {
        if ($row[$field] === null) {
            continue;
        }
        foreach (tvDecodeDocument($row[$field])['slides'] as $index => $slide) {
            if ($slide['asset_id'] === null) {
                continue;
            }
            $title = strtr(mb_strtolower($slide['title'], 'UTF-8'), [
                'á' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i', 'ň' => 'n',
                'ó' => 'o', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ů' => 'u', 'ý' => 'y', 'ž' => 'z',
            ]);
            $title = substr(trim((string)preg_replace('/[^a-z0-9]+/', '-', $title), '-'), 0, 70);
            $entries[$slide['asset_id']] ??= sprintf('%s%03d-%s.jpg', $prefix, $index + 1, $title ?: 'snimek');
        }
    }
    if ($entries === []) {
        throw new InvalidArgumentException('V uloženém konceptu ani ve zveřejněné verzi nejsou obrázky.');
    }
    $file = tempnam(sys_get_temp_dir(), 'kis-tv-');
    if ($file === false) {
        throw new RuntimeException('Nepodařilo se vytvořit dočasný archiv.');
    }
    try {
        $zip = new ZipArchive();
        if ($zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Nepodařilo se otevřít dočasný archiv.');
        }
        $seen = [];
        foreach ($entries as $assetId => $name) {
            $asset = tvAsset($pdo, $assetId, true);
            $path = $asset ? privateStorageResolve($asset['storage_key']) : null;
            if ($path === null) {
                throw new InvalidArgumentException('Některý obrázek chybí. Nahrajte jej znovu.');
            }
            if (isset($seen[$asset['sha256_hex']])) {
                continue;
            }
            if (!$zip->addFile($path, $name)) {
                throw new RuntimeException('Obrázek nelze zapsat do archivu.');
            }
            $seen[$asset['sha256_hex']] = true;
        }
        if (!$zip->close()) {
            throw new RuntimeException('Archiv nelze dokončit.');
        }
        return $file;
    } catch (Throwable $e) {
        unset($zip);
        if (is_file($file)) {
            unlink($file);
        }
        throw $e;
    }
}

function tvSendImageZip(PDO $pdo, int $id): void
{
    $file = tvBuildImageZip($pdo, $id);
    register_shutdown_function(static function () use ($file): void {
        if (is_file($file)) {
            unlink($file);
        }
    });
    try {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/zip');
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: attachment; filename="tv-program-' . $id . '-obrazky.zip"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
    } finally {
        unlink($file);
    }
}
