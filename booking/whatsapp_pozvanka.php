<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
app_session_start();
header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
$context = $_GET['context'] ?? 'family';
$account = match ($context) {
    'family' => (int)($_SESSION['verejny_uzivatel_id'] ?? 0),
    'athlete' => (int)($_SESSION['sportovec_pristup_id'] ?? 0),
    default => 0,
};
if (!$account) {
    http_response_code(403);
    exit('Přístup odepřen.');
}
require_once dirname(__DIR__) . '/db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new LogicException('Databáze není dostupná.');
}
header('Referrer-Policy: no-referrer');
require_once dirname(__DIR__) . '/includes/roster_whatsapp.php';
$id = (int)($_GET['id'] ?? 0);
$cards = rosterWhatsappCards($pdo, rosterWhatsappPeople($pdo, $context, $account), rosterWhatsappToday(), $id);
if (!isset($cards[$id])) {
    http_response_code(403);
    exit('Pozvánka není dostupná.');
}
$url = rosterWhatsappInvite($cards[$id]['invite_url']);
if (($_GET['qr'] ?? '') === '1') {
    require_once dirname(__DIR__) . '/vendor/autoload.php';
    $qr = new Endroid\QrCode\QrCode(data: $url, size: 260, margin: 20);
    $svg = (new Endroid\QrCode\Writer\SvgWriter())->write($qr);
    header('Content-Type: image/svg+xml');
    echo $svg->getString();
    exit;
}
header('Location: ' . $url, true, 302);
