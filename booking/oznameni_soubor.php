<?php

declare(strict_types=1);
require_once dirname(__DIR__).'/includes/session_security.php';
app_session_start();
app_session_send_auth_no_store_headers();
require_once dirname(__DIR__).'/db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
require_once dirname(__DIR__).'/includes/announcement_board_ui.php';
require_once dirname(__DIR__).'/includes/private_storage.php';
[$type,$identity] = announcementBoardSessionIdentity();
if (!$identity) {
    http_response_code(403);
    exit;
}
if (!announcementBoardEnabled($pdo)) {
    http_response_code(404);
    exit;
}
$row = announcementBoardQuery($pdo, 'SELECT * FROM announcement_board_attachments WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch(PDO::FETCH_ASSOC);
if (!$row || !announcementBoardInbox($pdo, $type, $identity, 1, false, (int)$row['announcement_id'])) {
    http_response_code(404);
    exit;
}
$path = privateStorageResolve($row['storage_key']);
if ($path === null || !hash_equals($row['sha256_hex'], (string)hash_file('sha256', $path))) {
    http_response_code(404);
    exit;
}
session_write_close();
header('Content-Type: '.$row['mime_type']);
header('X-Content-Type-Options: nosniff');
header("Content-Disposition: attachment; filename=\"priloha\"; filename*=UTF-8''".rawurlencode($row['file_name']));
header('Content-Length: '.filesize($path));
readfile($path);
