<?php

declare(strict_types=1);

require_once __DIR__.'/editor_bridge.php';
require_once __DIR__.'/series_bridge.php';
require_once __DIR__.'/intake_illustrated.php';

function kbBridgeInput(#[SensitiveParameter] string $raw): string
{
    $input = json_decode($raw, true, 4, JSON_THROW_ON_ERROR);
    kbCheck(is_array($input) && count($input) === 1 && is_string($input['block'] ?? null));
    return trim(str_replace(["\r\n","\r"], "\n", $input['block']));
}

function kbBridgeAllowed(#[SensitiveParameter] array $server, array $query, #[SensitiveParameter] array $cookies): bool
{
    return ($query === ['intake' => 'mcp'] ||
        ($query === ['intake' => 'series'] && kbFlag('KIS_LIBRARY_SERIES') && kbFlag('KIS_SERIES_READ')
            && kbEditorCredential($server['HTTP_X_KIS_DRAFT_KEY'] ?? '')) || (in_array($query, [['intake' => 'editor'],['intake' => 'illustrated']], true)
            && kbEditorCredential($server['HTTP_X_KIS_DRAFT_KEY'] ?? ''))) && ($server['REQUEST_METHOD'] ?? '') === 'POST'
        && !isset($server['HTTP_ORIGIN']) && !$cookies && !isset($server['HTTP_COOKIE'])
        && kbIntakeCredential($server['HTTP_X_KIS_DRAFT_KEY'] ?? '');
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
        if (kbBridgeAllowed($_SERVER, $_GET, $_COOKIE)) {
            $status = 400;
            $illustrated = $_GET['intake'] === 'illustrated';
            $editor = $_GET['intake'] === 'editor';
            $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
            $captions = $uploads = [];
            $series = $_GET['intake'] === 'series';
            if ($series) {
                kbCheck($type === 'multipart/form-data' && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) <= PRIVATE_STORAGE_MAX_BATCH_BYTES + 262144);
                kbEditorFields($_POST, ['payload']);
                kbCheck(is_string($_POST['payload']) && strlen($_POST['payload']) <= 250000);
                $input = json_decode($_POST['payload'], true, 6, JSON_THROW_ON_ERROR);
                kbCheck(is_array($input));
            } elseif ($illustrated) {
                kbCheck($type === 'multipart/form-data' && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) <= PRIVATE_STORAGE_MAX_BATCH_BYTES + 262144);
                [$input,$captions,$uploads] = kbIllustratedFields($_POST, $_FILES);
            } else {
                kbCheck($type === 'application/json');
                $limit = 2 * KB_INPUT_LIMIT + 512;
                kbCheck((int)($_SERVER['CONTENT_LENGTH'] ?? 0) <= $limit);
                $raw = file_get_contents('php://input', false, null, 0, $limit + 1);
                kbCheck(is_string($raw) && strlen($raw) <= $limit);
                $input = $editor ? json_decode($raw, true, 6, JSON_THROW_ON_ERROR) : kbBridgeInput($raw);
                kbCheck(!$editor || is_array($input));
            }
            $status = 503;
            $db = new PDO(
                'mysql:host='.constant('DB_HOST').';dbname='.constant('DB_NAME').';charset=utf8mb4',
                (string)constant('DB_USER'),
                (string)constant('DB_PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false]
            );
            $status = 422;
            if ($series) {
                $result = ksBridge($db, $key, $input, $_FILES);
            } elseif ($illustrated) {
                $result = kbImportIllustrated($db, $key, $input, $captions, kbPictureBytes($uploads));
            } elseif ($editor) {
                $result = kbEditorRequest($db, $key, $input);
            } else {
                $id = kbImportDraft($db, $input, hash('sha256', $input), $key);
                $result = ['draft_id' => $id] + kbPictureSummary(kbVersion($db, $id));
            }
            $status = 200;
        }
    } catch (DomainException $e) {
        $result = ['error' => 'rejected'];
        if ($status === 422) {
            $result['reason'] = $e->getMessage();
        }
    } catch (JsonException) {
        $result = ['error' => 'invalid_json'];
    } catch (Throwable) {
        $result = ['error' => 'unconfirmed'];
        $status = 503;
    }
    http_response_code($status);
    echo kbJson($result);
    exit;
}
