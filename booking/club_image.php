<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/club_card_image.php';

header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
header('X-Robots-Tag: noindex');
if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
$id = $_GET['id'] ?? null;
$file = is_string($id) ? clubCardImage(dirname(__DIR__), $id) : null;
$stream = $file === null ? false : @fopen($file, 'rb');
if (!$stream) {
    http_response_code(404);
    exit;
}
header('Content-Type: image/jpeg');
// An explicit Expires keeps the server's default JPEG lifetime out of this response.
$maxAge = 3600;
header('Cache-Control: public, max-age=' . $maxAge);
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT');
$stat = fstat($stream);
if ($stat !== false) {
    header('Content-Length: ' . $stat['size']);
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    fpassthru($stream);
}
fclose($stream);
