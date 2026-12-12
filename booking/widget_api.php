<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/kis_widget_read.php';
require_once dirname(__DIR__) . '/includes/auth_rate_limit.php';
require_once dirname(__DIR__) . '/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function kisWidgetReply(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    exit;
}

/** @return array<string,mixed> */
function kisWidgetRequestBody(): array
{
    if (strtolower(trim(explode(';', (string)($_SERVER['CONTENT_TYPE'] ?? ''), 2)[0])) !== 'application/json') {
        kisWidgetReply(415, ['error' => 'Nepodporovaný formát požadavku.']);
    }
    $input = file_get_contents('php://input', false, null, 0, 4097);
    if (!is_string($input) || strlen($input) > 4096) {
        kisWidgetReply(413, ['error' => 'Příliš velký požadavek.']);
    }
    $body = json_decode($input, true, 12, JSON_THROW_ON_ERROR);
    if (!is_array($body) || array_is_list($body)) {
        throw new InvalidArgumentException('Neplatný požadavek.');
    }
    return $body;
}

if (!isset($pdo) || !$pdo instanceof PDO || !kisWidgetEnabled()) {
    kisWidgetReply(403, ['error' => 'Widgety teď nejsou dostupné.']);
}
$action = $_GET['action'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$now = time();
try {
    if ($action === 'pair' && $method === 'POST') {
        $body = kisWidgetRequestBody();
        $platform = $body['platform'] ?? null;
        if (!is_string($platform) || !in_array($platform, ['android', 'ios'], true)) {
            throw new InvalidArgumentException('Neznámé zařízení.');
        }
        $ip = auth_rate_limit_request_ip();
        if (!auth_rate_limit_reserve_attempt(
            $pdo,
            'widget_pair',
            $ip,
            $ip,
            $now,
            ['max_attempts' => 20, 'ip_max_attempts' => 20, 'window_seconds' => 600, 'block_seconds' => 600]
        )) {
            kisWidgetReply(429, ['error' => 'Příliš mnoho párování. Zkuste to za několik minut.']);
        }
        kisWidgetReply(201, kisWidgetStartPairing($pdo, $platform, $now));
    }
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/^Bearer ([a-f0-9]{32}\.[a-f0-9]{64})$/Di', (string)$header, $match) !== 1) {
        kisWidgetReply(401, ['error' => 'Připojte widget k účtu KIS.']);
    }
    $credential = $match[1];
    if ($action === 'status' && $method === 'GET') {
        $device = kisWidgetDevice($pdo, $credential, $now, true);
        kisWidgetReply(200, ['paired' => $device['approved_at'] !== null, 'profile' => $device['profile'] ?? null]);
    }
    $device = kisWidgetDevice($pdo, $credential, $now);
    if ($action === 'dashboard' && $method === 'GET') {
        $mode = $_GET['mode'] ?? 'calendar';
        if (!in_array($mode, ['calendar', 'messages', 'overview'], true)) {
            throw new InvalidArgumentException('Neznámý režim.');
        }
        $events = filter_var($_GET['events'] ?? 5, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        $messages = filter_var($_GET['messages'] ?? 3, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        if ($events === false || $messages === false) {
            throw new InvalidArgumentException('Počet položek musí být mezi 1 a 5.');
        }
        $payload = kisWidgetDashboard($pdo, $device, $mode, $events, $messages);
        kisWidgetRecordUse($pdo, (string)$device['id'], $now);
        kisWidgetReply(200, $payload);
    }
    if ($action === 'rsvp' && $method === 'POST') {
        $body = kisWidgetRequestBody();
        $plan = $body['id'] ?? null;
        $response = $body['response'] ?? null;
        $revision = $body['revision'] ?? null;
        if (!is_int($plan) || !is_string($response) || !is_string($revision)) {
            throw new InvalidArgumentException('Vyberte trénink a odpověď.');
        }
        $result = kisWidgetRespond($pdo, $credential, $device, $plan, $response, $revision);
        kisWidgetReply(200, ['status' => $result['response'], 'message' => trainingRsvpSavedMessage($result)]);
    }
    kisWidgetReply(405, ['error' => 'Nepodporovaná operace.']);
} catch (KisWidgetAccessException $exception) {
    kisWidgetReply(401, ['error' => $exception->getMessage()]);
} catch (TrainingRsvpException $exception) {
    kisWidgetReply(409, ['error' => $exception->getMessage()]);
} catch (InvalidArgumentException | JsonException $exception) {
    kisWidgetReply(400, ['error' => 'Neplatný požadavek.']);
} catch (Throwable $exception) {
    error_log('KIS widget API: ' . get_class($exception));
    kisWidgetReply(503, ['error' => 'KIS nyní neodpovídá. Zkuste to později.']);
}
