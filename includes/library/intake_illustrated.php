<?php

declare(strict_types=1);

require_once __DIR__.'/editor_bridge.php';

function kbIllustratedFields(#[SensitiveParameter] array $post, #[SensitiveParameter] array $files): array
{
    kbEditorFields($post, ['block','captions']);
    kbEditorFields($files, ['pictures']);
    kbCheck(is_string($post['block']) && strlen($post['block']) <= KB_INPUT_LIMIT && is_string($post['captions']) && strlen($post['captions']) <= 16000);
    $captions = json_decode($post['captions'], false, 3, JSON_THROW_ON_ERROR);
    $uploads = $files['pictures'];
    kbCheck(is_array($captions) && is_array($uploads) && is_array($uploads['size'] ?? null));
    $sizes = $uploads['size'];
    kbCheck(array_keys($sizes) === [0] || array_keys($sizes) === range(1, count($captions)));
    kbCheck(array_keys($sizes) === array_keys($uploads['error'] ?? []) && array_sum($sizes) <= PRIVATE_STORAGE_MAX_BATCH_BYTES);
    return [trim(str_replace(["\r\n","\r"], "\n", $post['block'])), $captions, $uploads];
}

// Fingerprint actual image contents in order, never expiring URLs, filenames or the Word container.
function kbImportIllustrated(PDO $db, #[SensitiveParameter] string $key, #[SensitiveParameter] string $block, array $captions, iterable $pictures): array
{
    kbCheck(kbIntakeCredential($key) && kbEditorCredential($key));
    $owner = (int)kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER');
    kbCheck(kbIntakeOwner(kbCoaches($db, $owner)[$owner] ?? []));
    $payload = kbInputPayload($block);
    $slots = array_keys(kbPictureBlocks($payload['body']));
    $count = count($slots);
    kbCheck($count > 0 && $slots === range(1, $count) && array_is_list($captions) && count($captions) === $count, 'Chybí obrázky nebo nesouhlasí pořadí značek a popisů.');
    $labels = [];
    foreach ($captions as $i => $alt) {
        kbCheck(is_string($alt) && mb_strlen($alt) <= 160 && !preg_match('/[\x00-\x1f<>]/u', $alt), 'Zkontrolujte popis obrázku.');
        $labels[$i + 1] = $alt;
    }
    $hash = hash_init('sha256');
    hash_update($hash, "illustrated-v1:".hash('sha256', $block));
    $stream = static function () use ($pictures, $hash): Generator {
        $next = 1;
        foreach ($pictures as $n => $bytes) {
            kbCheck($n === $next++ && is_string($bytes));
            hash_update($hash, hash('sha256', $bytes));
            yield $n => $bytes;
        }
    };
    $created = [];
    $keep = false;
    try {
        // Decode and re-encode before acquiring the shared staff lock.
        $payload = kbPlacePictures($payload, 0, $stream(), $labels, $count, $created);
        kbCheck(!kbMissingPictures($payload['body']) && count($payload['images']) === $count);
        $digest = hash_final($hash);
        [$id,$keep] = kbSaveImport($db, $payload, $digest, $digest, $key);
        $summary = kbPictureSummary(kbVersion($db, $id));
        return ['draft_id' => $id,'created' => $keep,'published' => false] + $summary;
    } finally {
        if (!$keep) {
            foreach ($created as $path) {
                @unlink($path);
            }
        }
    }
}
