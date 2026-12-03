<?php

declare(strict_types=1);

require_once __DIR__ . '/private_storage.php';
require_once __DIR__ . '/secure_upload.php';
require_once __DIR__ . '/tv_broadcast.php';

const TV_CANVAS_WIDTH = 1920;
const TV_CANVAS_HEIGHT = 1080;
const TV_DOCUMENT_MAX_BYTES = 2 * 1024 * 1024;

final class TvConflictException extends RuntimeException
{
}

function tvJson(array $data): string
{
    return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function tvText(mixed $value, int $maximum, bool $required = false): string
{
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $maximum
        || ($required && trim($value) === '') || preg_match('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', $value)) {
        throw new InvalidArgumentException('Text je prázdný, příliš dlouhý nebo obsahuje nepovolené znaky.');
    }
    return $value;
}

function tvNumber(mixed $value, int $minimum, int $maximum): int
{
    if (!is_int($value) || $value < $minimum || $value > $maximum) {
        throw new InvalidArgumentException("Číselná hodnota musí být celé číslo od $minimum do $maximum.");
    }
    return $value;
}

function tvColor(mixed $value): string
{
    if (!is_string($value) || !preg_match('/^#[0-9a-f]{6}$/iD', $value)) {
        throw new InvalidArgumentException('Vyberte platnou barvu.');
    }
    return strtolower($value);
}

const TV_FONTS = [
    'legacy' => 'Výchozí (Arial)',
    'arimo' => 'Arimo (podobné Arialu)',
    'roboto' => 'Roboto',
    'open-sans' => 'Open Sans',
    'montserrat' => 'Montserrat',
    'poppins' => 'Poppins',
    'oswald' => 'Oswald',
];

/** Only plain text and constrained layout values cross the publication boundary. */
function tvNormalizeDocument(array $input): array
{
    $name = trim(tvText($input['name'] ?? '', 120, true));
    $slides = $input['slides'] ?? null;
    if (!is_array($slides) || !array_is_list($slides) || count($slides) > 100) {
        throw new InvalidArgumentException('Program smí obsahovat nejvýše 100 snímků.');
    }
    $normalized = [];
    $ids = [];
    foreach ($slides as $slide) {
        if (!is_array($slide)) {
            throw new InvalidArgumentException('Neplatný snímek.');
        }
        $id = $slide['id'] ?? '';
        if (!is_string($id) || !preg_match('/^[a-zA-Z0-9_-]{1,64}$/D', $id) || isset($ids[$id])) {
            throw new InvalidArgumentException('Snímky musí mít jedinečné identifikátory.');
        }
        $ids[$id] = true;
        if (!is_bool($slide['enabled'] ?? null) || !in_array($slide['fit'] ?? '', ['contain', 'cover'], true)) {
            throw new InvalidArgumentException('Neplatné nastavení snímku.');
        }
        $assetId = $slide['asset_id'] ?? null;
        if ($assetId !== null) {
            $assetId = tvNumber($assetId, 1, PHP_INT_MAX);
        }
        $blocks = $slide['blocks'] ?? null;
        if (!is_array($blocks) || !array_is_list($blocks) || count($blocks) > 20) {
            throw new InvalidArgumentException('Snímek smí obsahovat nejvýše 20 textových bloků.');
        }
        $texts = [];
        foreach ($blocks as $block) {
            if (!is_array($block) || !is_bool($block['bold'] ?? null)
                || !in_array($block['align'] ?? '', ['left', 'center', 'right'], true)) {
                throw new InvalidArgumentException('Neplatný textový blok.');
            }
            $x = tvNumber($block['x'] ?? null, 0, TV_CANVAS_WIDTH - 20);
            $width = tvNumber($block['width'] ?? null, 20, TV_CANVAS_WIDTH);
            if ($x + $width > TV_CANVAS_WIDTH) {
                throw new InvalidArgumentException('Textový blok přesahuje pravý okraj plátna.');
            }
            $opacity = $block['background_opacity'] ?? null;
            if ((!is_int($opacity) && !is_float($opacity)) || !is_finite((float)$opacity) || $opacity < 0 || $opacity > 1) {
                throw new InvalidArgumentException('Průhlednost podkladu musí být od 0 do 1.');
            }
            $font = $block['font_family'] ?? 'legacy';
            $italic = $block['italic'] ?? false;
            if (!is_string($font) || !isset(TV_FONTS[$font]) || !is_bool($italic)) {
                throw new InvalidArgumentException('Neplatné nastavení písma.');
            }
            $text = [
                'text' => tvText($block['text'] ?? '', 4000),
                'x' => $x, 'y' => tvNumber($block['y'] ?? null, 0, TV_CANVAS_HEIGHT - 1), 'width' => $width,
                'font_size' => tvNumber($block['font_size'] ?? null, 8, 400),
                'color' => tvColor($block['color'] ?? ''), 'bold' => $block['bold'], 'align' => $block['align'],
                'background' => tvColor($block['background'] ?? ''), 'background_opacity' => (float)$opacity,
            ];
            if ($font !== 'legacy') {
                $text['font_family'] = $font;
            }
            if ($italic) {
                $text['italic'] = true;
            }
            $texts[] = $text;
        }
        $normalized[] = [
            'id' => $id, 'title' => trim(tvText($slide['title'] ?? '', 120, true)),
            'enabled' => $slide['enabled'], 'duration' => tvNumber($slide['duration'] ?? null, 1, 3600),
            'background' => tvColor($slide['background'] ?? ''), 'fit' => $slide['fit'],
            'asset_id' => $assetId, 'blocks' => $texts,
        ];
    }
    $document = ['name' => $name, 'slides' => $normalized];
    if (strlen(tvJson($document)) > TV_DOCUMENT_MAX_BYTES) {
        throw new InvalidArgumentException('Program je příliš velký. Zkraťte texty nebo uberte snímky.');
    }
    return $document;
}

function tvDecodeDocument(string $json): array
{
    if (strlen($json) > TV_DOCUMENT_MAX_BYTES) {
        throw new InvalidArgumentException('Program je příliš velký.');
    }
    $value = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($value)) {
        throw new InvalidArgumentException('Neplatný program.');
    }
    return tvNormalizeDocument($value);
}

function tvDocumentAssetIds(array $document, bool $enabledOnly = false): array
{
    $ids = [];
    foreach ($document['slides'] as $slide) {
        if ($slide['asset_id'] !== null && (!$enabledOnly || $slide['enabled'])) {
            $ids[] = (int)$slide['asset_id'];
        }
    }
    return array_values(array_unique($ids));
}

function tvAssertAssets(PDO $pdo, array $document): void
{
    $query = $pdo->prepare('SELECT storage_key FROM tv_assets WHERE id=?');
    foreach (tvDocumentAssetIds($document) as $id) {
        $query->execute([$id]);
        $key = $query->fetchColumn();
        if (!is_string($key) || privateStorageResolve($key) === null) {
            throw new InvalidArgumentException('Některý obrázek chybí. Nahrajte jej znovu.');
        }
    }
}

function tvProgramEvent(PDO $pdo, int $programId, int $actorId, string $action, array $detail = []): void
{
    $pdo->prepare('INSERT INTO tv_program_events(program_id,actor_id,action,detail_json) VALUES(?,?,?,?)')
        ->execute([$programId, $actorId, $action, tvJson($detail)]);
}

function tvCreateProgram(PDO $pdo, string $name, int $actorId, ?string $screenName = null): int
{
    $document = tvNormalizeDocument(['name' => $name, 'slides' => []]);
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO tv_programs(name,draft_json,tv_screen_name) VALUES(?,?,?)')
            ->execute([$document['name'], tvJson($document), $screenName]);
        $id = (int)$pdo->lastInsertId();
        tvProgramEvent($pdo, $id, $actorId, 'created', ['screen_name' => $screenName]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function tvProgram(PDO $pdo, int $id): ?array
{
    $query = $pdo->prepare('SELECT * FROM tv_programs WHERE id=?');
    $query->execute([$id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

/** Publication, restoration and archival share an optimistic lock and transaction. */
function tvMutateProgram(
    PDO $pdo,
    int $id,
    int $version,
    int $actorId,
    string $action,
    ?array $document = null,
    int $revisionId = 0,
    array $broadcastInput = []
): array {
    $window = $action === 'schedule' ? tvScheduleInput($broadcastInput) : null;
    $target = match ($action) {
        'schedule' => $window['channel'],
        'resume' => (int)(tvProgram($pdo, $id)['tv_channel_id'] ?? $id),
        'channel_manual' => (int)filter_var($broadcastInput['override_id'] ?? null, FILTER_VALIDATE_INT),
        default => $id,
    };
    $pdo->beginTransaction();
    try {
        if (in_array($action, ['schedule', 'resume', 'channel_manual'], true)) {
            tvLockSchedule($pdo, $id, $target);
        }
        $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        $query = $pdo->prepare('SELECT * FROM tv_programs WHERE id=?' . $lock);
        $query->execute([$id]);
        $program = $query->fetch(PDO::FETCH_ASSOC);
        if (!$program) {
            throw new InvalidArgumentException('Program nebyl nalezen.');
        }
        if ((int)$program['lock_version'] !== $version) {
            throw new TvConflictException('Program mezitím změnil jiný uživatel. Obnovte stránku; vaše změny se nepřepsaly.');
        }
        $archived = (int)$program['archived'];
        $published = $program['published_revision_id'];
        $next = tvDecodeDocument((string)$program['draft_json']);
        $channel = $program['tv_channel_id'];
        $start = $program['tv_starts_at'];
        $end = $program['tv_ends_at'];
        $dateOnly = (int)$program['tv_end_date_only'];
        $paused = (int)$program['tv_paused'];
        $mode = $program['tv_channel_mode'];
        $override = $program['tv_override_id'];
        $screenName = $program['tv_screen_name'];
        if ($action === 'screen_rename') {
            $screenName = trim(tvText($broadcastInput['screen_name'] ?? '', 120));
            $screenName = $screenName === '' ? null : $screenName;
        } elseif (in_array($action, ['schedule', 'pause', 'resume'], true)) {
            if ($archived) {
                throw new InvalidArgumentException('Nejprve obnovte archivovaný program.');
            }
            if ($action === 'schedule') {
                // Keep an already public programme on its own legacy address until the operator enables its calendar.
                if ($channel === null && $published && $mode === null && $window['channel'] === $id && !$paused) {
                    $mode = 'direct';
                }
                $channel = $window['channel'];
                $start = $window['start'];
                $end = $window['end'];
                $dateOnly = (int)$window['date_only'];
            }
            if (($action === 'schedule' && !$paused) || ($action === 'resume' && $channel !== null)) {
                tvAssertScheduleAvailable($pdo, $id, ['channel' => $channel, 'start' => $start, 'end' => $end]);
            }
            if ($action !== 'schedule') {
                $paused = (int)($action === 'pause');
            }
        } elseif (in_array($action, ['channel_auto', 'channel_stop', 'channel_direct', 'channel_manual'], true)) {
            $mode = match ($action) {
                'channel_auto' => 'auto',
                'channel_stop' => 'stop',
                'channel_manual' => 'manual',
                default => $channel !== null && (int)$channel === $id ? 'direct' : null,
            };
            $override = null;
            if ($mode === 'manual') {
                $candidate = tvProgram($pdo, $target);
                if (!$candidate || !$candidate['published_revision_id'] || $candidate['archived'] || $candidate['tv_paused']) {
                    throw new InvalidArgumentException('Vyberte zveřejněný program, který je dostupný pro vysílání.');
                }
                $override = $target;
            }
        } elseif (in_array($action, ['save', 'publish'], true)) {

            if ($archived) {
                throw new InvalidArgumentException('Nejprve obnovte archivovaný program.');
            }
            $next = tvNormalizeDocument($document ?? []);
            tvAssertAssets($pdo, $next);
            if ($action === 'publish') {
                // Disabled slides belong only to the draft, including their texts and assets.
                $public = $next;
                $public['slides'] = array_values(array_filter($next['slides'], static fn (array $slide): bool => $slide['enabled']));
                $pdo->prepare('INSERT INTO tv_program_revisions(program_id,document_json,created_by) VALUES(?,?,?)')
                    ->execute([$id, tvJson($public), $actorId]);
                $published = (int)$pdo->lastInsertId();
                $insertAsset = $pdo->prepare('INSERT INTO tv_revision_assets(revision_id,asset_id) VALUES(?,?)');
                foreach (tvDocumentAssetIds($public) as $assetId) {
                    $insertAsset->execute([$published, $assetId]);
                }
            }
        } elseif ($action === 'restore_revision') {
            $revision = $pdo->prepare('SELECT document_json FROM tv_program_revisions WHERE id=? AND program_id=?');
            $revision->execute([$revisionId, $id]);
            $json = $revision->fetchColumn();
            if (!is_string($json)) {
                throw new InvalidArgumentException('Verze nebyla nalezena v tomto programu.');
            }
            $next = tvDecodeDocument($json);
            tvAssertAssets($pdo, $next);
        } elseif ($action === 'archive') {
            $archived = 1;
        } elseif ($action === 'unarchive') {
            $archived = 0;
            // Restoring an archived programme never silently resumes public playback.
            $published = null;
            $paused = (int)($channel !== null);
        } else {
            throw new InvalidArgumentException('Neznámá operace.');
        }
        $update = $pdo->prepare('UPDATE tv_programs SET name=?,draft_json=?,lock_version=lock_version+1,'
            . 'published_revision_id=?,archived=?,tv_channel_id=?,tv_starts_at=?,tv_ends_at=?,tv_end_date_only=?,tv_paused=?,'
            . 'tv_channel_mode=?,tv_override_id=?,tv_screen_name=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND lock_version=?');
        $update->execute([
            $next['name'], tvJson($next), $published, $archived, $channel, $start, $end, $dateOnly, $paused,
            $mode, $override, $screenName, $id, $version,
        ]);
        if ($update->rowCount() !== 1) {
            throw new TvConflictException('Program mezitím změnil jiný uživatel. Obnovte stránku.');
        }
        tvProgramEvent($pdo, $id, $actorId, $action, [
            'version' => $version + 1, 'revision_id' => $published, 'source_revision_id' => $revisionId,
            'channel_id' => $channel, 'starts_at' => $start, 'ends_at' => $end, 'end_date_only' => $dateOnly,
            'paused' => $paused, 'channel_mode' => $mode, 'override_id' => $override, 'screen_name' => $screenName,
        ]);
        $pdo->commit();
        return ['version' => $version + 1, 'published_revision_id' => $published, 'archived' => $archived, 'document' => $next];
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function tvPublicProgram(PDO $pdo, int $id, ?int $now = null): ?array
{
    $now ??= time();
    $query = $pdo->prepare(tvPlaybackCte()
        . ' SELECT r.id,r.document_json,p.mode,p.program_id,p.ends_at FROM playback p JOIN tv_program_revisions r'
        . ' ON r.id=p.revision_id AND r.program_id=p.program_id WHERE p.channel_id=?');
    $query->execute([$now, $now, $id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return null;
    }
    return [
        'revision' => (int)$row['id'], 'document' => tvDecodeDocument((string)$row['document_json']),
        'playback_key' => $row['mode'] . ':' . $row['program_id'],
        'ends_at' => $row['ends_at'] === null ? null : (int)$row['ends_at'],
    ];
}

function tvOnAirByChannel(PDO $pdo, int $now): array
{
    $query = $pdo->prepare(tvPlaybackCte() . ' SELECT channel_id,program_id FROM playback WHERE revision_id IS NOT NULL');
    $query->execute([$now, $now]);
    return $query->fetchAll(PDO::FETCH_KEY_PAIR);
}

function tvAsset(PDO $pdo, int $id, bool $preview = false, ?int $now = null): ?array
{
    $now ??= time();
    $sql = 'SELECT a.* FROM tv_assets a WHERE a.id=?';
    if (!$preview) {
        $sql = tvPlaybackCte() . ' ' . $sql
            . ' AND EXISTS (SELECT 1 FROM tv_revision_assets ra JOIN playback p'
            . ' ON p.revision_id=ra.revision_id WHERE ra.asset_id=a.id)';
    }
    $query = $pdo->prepare($sql);
    $query->execute($preview ? [$id] : [$now, $now, $id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function tvUploadAsset(PDO $pdo, string $source, int $actorId, bool $uploaded = true): array
{
    $name = bin2hex(random_bytes(16)) . '.jpg';
    $path = privateStorageEnsureDirectory(PRIVATE_STORAGE_TV_IMAGES) . DIRECTORY_SEPARATOR . $name;
    try {
        $meta = secureUploadReencodeImageToJpeg($source, $path, $uploaded);
        $key = 'private://' . PRIVATE_STORAGE_TV_IMAGES . '/' . $name;
        $pdo->prepare('INSERT INTO tv_assets(storage_key,width_px,height_px,byte_size,sha256_hex,created_by) VALUES(?,?,?,?,?,?)')
            ->execute([$key, $meta['width_px'], $meta['height_px'], $meta['byte_size'], $meta['sha256_hex'], $actorId]);
        return ['id' => (int)$pdo->lastInsertId(), 'width' => $meta['width_px'], 'height' => $meta['height_px']];
    } catch (Throwable $e) {
        if (is_file($path)) {
            unlink($path);
        }
        throw $e;
    }
}
