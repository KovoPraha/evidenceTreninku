<?php

declare(strict_types=1);

/**
 * Only the same opaque IDs as public uploads/shop-products/<id>.jpg.
 * Replacing a catalog image always creates a new random ID.
 */
function clubCardImage(string $root, string $id): ?string
{
    if (!preg_match('/\A[a-f0-9]{32}\z/', $id)) {
        return null;
    }
    $source = $root . '/uploads/shop-products/' . $id . '.jpg';
    if (is_link($source) || !is_file($source) || !is_readable($source)) {
        return null;
    }
    $directory = $root . '/var/club-cards-v1';
    $preview = $directory . '/' . $id . '.jpg';
    if (is_link($directory) || is_link($preview)) {
        return $source;
    }
    $size = @filesize($source);
    if (!$size || $size < 24576 || $size > 8 * 1024 * 1024) {
        return $source;
    }
    if (is_file($preview) && is_readable($preview)
        && @filemtime($preview) >= @filemtime($source) && @filesize($preview) > 0) {
        return $preview;
    }
    // Never block a card on optional GD support or a read-only cache.
    if (!function_exists('imagecreatefromjpeg') || !function_exists('imagejpeg')
        || (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory))
        || !is_writable($directory)) {
        return $source;
    }
    $dimensions = @getimagesize($source);
    if (!$dimensions || $dimensions[2] !== IMAGETYPE_JPEG || $dimensions[0] < 1 || $dimensions[1] < 1
        || $dimensions[0] * $dimensions[1] > 8000000) {
        return $source;
    }
    [$width, $height] = $dimensions;
    // The card is at most 148 CSS pixels high. Preserve the full image at 2x.
    $scale = min(320 / $height, 1200 / $width);
    if ($scale >= 1) {
        return $source;
    }
    $w = max(1, (int)round($width * $scale));
    $h = max(1, (int)round($height * $scale));
    $original = @imagecreatefromjpeg($source);
    if (!$original) {
        return $source;
    }
    $small = imagecreatetruecolor($w, $h);
    if (!$small || !imagecopyresampled($small, $original, 0, 0, 0, 0, $w, $h, $width, $height)) {
        return $source;
    }
    unset($original);
    $tmp = @tempnam($directory, 'card-');
    if ($tmp === false) {
        return $source;
    }
    try {
        if (!@imagejpeg($small, $tmp, 82)) {
            return $source;
        }
        clearstatcache(true, $source);
        if (@filemtime($source) === false) {
            return null;
        }
        $bytes = @filesize($tmp);
        if ($bytes > 0 && $bytes < $size && @rename($tmp, $preview)) {
            return $preview;
        }
    } finally {
        if (is_file($tmp)) {
            @unlink($tmp);
        }
    }
    return $source;
}
