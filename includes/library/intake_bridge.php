<?php

declare(strict_types=1);

require_once __DIR__.'/intake.php';

function kbBridgeInput(#[SensitiveParameter] string $raw): array
{
    $input = json_decode($raw, true, 4, JSON_THROW_ON_ERROR);
    kbCheck(is_array($input) && count($input) === 2 && is_string($input['request_id'] ?? null)
        && is_string($input['block'] ?? null) && preg_match('/^[a-zA-Z0-9_-]{16,80}$/D', $input['request_id']) === 1);
    return $input;
}

// Machine endpoint. Never accept browser sessions, arbitrary actions or user-selected destinations.
function kbBridgeHttp(): never
{
    header('Cache-Control: no-store, private');
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    $status = 404;
    $result = ['error' => 'unavailable'];
    try {
        $key = $_SERVER['HTTP_X_KIS_DRAFT_KEY'] ?? '';
        if ($_GET === ['intake' => 'mcp'] && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
            && !isset($_SERVER['HTTP_ORIGIN']) && !$_COOKIE && kbIntakeCredential($key)) {
            $status = 400;
            kbCheck(strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) === 'application/json');
            $limit = 2 * KB_INPUT_LIMIT + 512;
            kbCheck((int)($_SERVER['CONTENT_LENGTH'] ?? 0) <= $limit);
            $raw = file_get_contents('php://input', false, null, 0, $limit + 1);
            kbCheck(is_string($raw) && strlen($raw) <= $limit);
            $input = kbBridgeInput($raw);
            $db = new PDO(
                'mysql:host='.constant('DB_HOST').';dbname='.constant('DB_NAME').';charset=utf8mb4',
                (string)constant('DB_USER'),
                (string)constant('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]
            );
            $id = kbImportDraft($db, $input['block'], $input['request_id'], $key);
            $result = ['draft_id' => $id];
            $status = 200;
        }
    } catch (DomainException|JsonException) {
        $result = ['error' => 'rejected'];
    } catch (Throwable) {
        $result = ['error' => 'unconfirmed'];
        $status = 503;
    }
    http_response_code($status);
    echo kbJson($result);
    exit;
}
