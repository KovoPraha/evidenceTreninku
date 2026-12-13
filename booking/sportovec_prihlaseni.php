<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/session_security.php';
require_once dirname(__DIR__) . '/includes/booking_return.php';
app_session_send_auth_no_store_headers();

// Keep older submitted forms valid while directing bookmarks to the common login.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $legacyAthleteLogin = true;
    require __DIR__ . '/prihlaseni.php';
    exit;
}
$params = ['sportovec' => '1', 'redirect' => bookingAthleteDestination($_GET['redirect'] ?? null)];
if (($_GET['docasne'] ?? '') === '1') {
    $params['docasne'] = '1';
}
header('Location: prihlaseni.php?' . http_build_query($params), true, 303);
exit;
