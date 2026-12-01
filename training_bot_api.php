<?php

declare(strict_types=1);

// No browser session or trainer impersonation: independent service credentials.
if (is_file(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}
require_once __DIR__ . '/includes/training_bot_planned.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function trainingBotRespond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : '';
if (!trainingBotAuthorized($action, (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? ''))) {
    trainingBotRespond(401, ['error' => 'unauthorized']);
}
$method = (string) ($_SERVER['REQUEST_METHOD'] ?? '');
if ($method !== ($action === 'submit' ? 'POST' : 'GET')) {
    trainingBotRespond(405, ['error' => 'method_not_allowed']);
}
try {
    $payload = [];
    if ($action === 'submit') {
        if (strtolower(trim(explode(';', (string) ($_SERVER['CONTENT_TYPE'] ?? ''))[0])) !== 'application/json') {
            trainingBotRespond(415, ['error' => 'json_required']);
        }
        $body = file_get_contents('php://input', false, null, 0, 32769);
        if ($body === false || strlen($body) > 32768) {
            trainingBotRespond(413, ['error' => 'too_large']);
        }
        $payload = json_decode($body, true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($payload)) {
            throw new InvalidArgumentException('Očekáván objekt JSON.');
        }
        if (($payload['schema_version'] ?? null) === 'planned-training-v2') {
            $payload = trainingBotPlannedValidate($payload);
        } elseif (trainingBotSetting('TRAINING_BOT_LEGACY_ENABLED') === '1') {
            $payload = trainingBotValidate($payload);
        } else {
            throw new InvalidArgumentException('Zápis musí patřit existujícímu plánu.');
        }
    }
    require __DIR__ . '/db.php';
    if (!isset($pdo) || !$pdo instanceof PDO) {
        throw new RuntimeException('Database unavailable.');
    }
    if ($action === 'submit') {
        trainingBotRespond(200, $payload['schema_version'] === 'planned-training-v2'
            ? trainingBotPlannedSubmit($pdo, $payload)
            : trainingBotSubmit($pdo, $payload, (int) trainingBotSetting('TRAINING_BOT_ACTOR_ID')));
    }
    $date = new DateTimeImmutable('now', new DateTimeZone('Europe/Prague'));
    $from = $_GET['from'] ?? $date->format('Y-m-d');
    if (!is_string($from)) {
        throw new InvalidArgumentException('Neplatné datum.');
    }
    if (in_array($action, ['plans', 'plan'], true)) {
        $user = $_GET['telegram_user_id'] ?? '';
        if (!is_string($user)) {
            throw new InvalidArgumentException('Neplatný účet.');
        }
        if ($action === 'plans') {
            $to = $_GET['to'] ?? $from;
            if (!is_string($to)) {
                throw new InvalidArgumentException('Neplatné datum.');
            }
            trainingBotRespond(200, ['plans' => trainingBotPlans($pdo, $user, $from, $to)]);
        }
        $plan = $_GET['plan_id'] ?? '';
        if (!is_string($plan) || !preg_match('/^[1-9][0-9]{0,9}$/D', $plan)) {
            throw new InvalidArgumentException('Neplatný plán.');
        }
        trainingBotRespond(200, trainingBotPlan($pdo, $user, (int) $plan));
    }
    if ($action === 'teams') {
        if (trainingBotSetting('TRAINING_BOT_LEGACY_ENABLED') !== '1') {
            trainingBotRespond(403, ['error' => 'legacy_disabled']);
        }
        trainingBotRespond(200, ['teams' => trainingBotTeams($pdo, $from)]);
    }
    $to = $_GET['to'] ?? $from;
    $after = $_GET['after_id'] ?? '0';
    if (!is_string($to) || !is_string($after) || !preg_match('/^[0-9]{1,15}$/D', $after)) {
        throw new InvalidArgumentException('Neplatný rozsah.');
    }
    trainingBotRespond(200, trainingBotRead($pdo, $from, $to, (int) $after));
} catch (JsonException | InvalidArgumentException $error) {
    trainingBotRespond(422, ['error' => 'invalid_submission', 'message' => $error->getMessage()]);
} catch (DomainException $error) {
    trainingBotRespond(
        in_array($error->getCode(), [403, 409, 429], true) ? $error->getCode() : 422,
        ['error' => 'submission_rejected', 'message' => $error->getMessage()]
    );
} catch (Throwable $error) {
    error_log('Training bot API failure: ' . get_class($error));
    trainingBotRespond(503, ['error' => 'temporarily_unavailable']);
}
