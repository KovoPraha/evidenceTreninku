<?php

declare(strict_types=1);

function trainingBotConfigInput(array $input): array
{
    $action = $input['action'] ?? '';
    $login = $input['login'] ?? '';
    if (!in_array($action, ['probe', 'enable', 'disable'], true)
        || !is_string($login) || !preg_match('/^[a-zA-Z0-9._-]{1,100}$/D', $login)) {
        throw new RuntimeException('Invalid action or login.');
    }
    if ($action === 'enable') {
        foreach (['write_sha256', 'read_sha256'] as $name) {
            if (!is_string($input[$name] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $input[$name])) {
                throw new RuntimeException('Invalid service credential hash.');
            }
        }
        if (hash_equals($input['write_sha256'], $input['read_sha256'])
            || !is_string($input['telegram_id'] ?? null)
            || !preg_match('/^[1-9][0-9]{0,15}$/D', $input['telegram_id'])) {
            throw new RuntimeException('Invalid independent credentials or identity.');
        }
    }
    return $input;
}

/** Exact existing active coach only: no provisioning, linking or role changes. */
function trainingBotConfigTrainer(PDO $pdo, string $login): int
{
    $q = $pdo->prepare('SELECT id,jmeno,aktivni FROM treneri WHERE jmeno=?');
    $q->execute([$login]);
    $rows = $q->fetchAll(PDO::FETCH_ASSOC);
    if (count($rows) !== 1 || $rows[0]['jmeno'] !== $login || (int)$rows[0]['aktivni'] !== 1) {
        throw new RuntimeException('Exact active trainer not found.');
    }
    $id = (int)$rows[0]['id'];
    $q = $pdo->prepare("SELECT COUNT(*) FROM staff_user_positions WHERE trainer_id=? AND position_code IN ('coach','sports_lead')");
    $q->execute([$id]);
    if ((int)$q->fetchColumn() < 1) {
        throw new RuntimeException('Existing coach position required.');
    }
    return $id;
}

function trainingBotMergeConfig(string $config, array $values): string
{
    $begin = '// BEGIN KIS MANAGED TRAINING BOT';
    $end = '// END KIS MANAGED TRAINING BOT';
    if (substr_count($config, $begin) !== substr_count($config, $end) || substr_count($config, $begin) > 1) {
        throw new RuntimeException('Ambiguous managed configuration.');
    }
    $without = preg_replace('/\R*' . preg_quote($begin, '/') . '.*?' . preg_quote($end, '/') . '\R*/s', "\n", $config);
    if (!is_string($without) || str_contains($without, 'TRAINING_BOT_')) {
        throw new RuntimeException('Unmanaged training bot configuration requires review.');
    }
    $block = $begin . "\n";
    foreach ($values as $name => $value) {
        if (!in_array($name, ['TRAINING_BOT_API_ENABLED', 'TRAINING_BOT_LEGACY_ENABLED',
            'TRAINING_BOT_WRITE_TOKEN_SHA256', 'TRAINING_BOT_READ_TOKEN_SHA256',
            'TRAINING_BOT_TRAINER_BINDINGS_JSON'], true) || !is_string($value)) {
            throw new RuntimeException('Unknown setting.');
        }
        $block .= 'define(' . var_export($name, true) . ', ' . var_export($value, true) . ");\n";
    }
    $block .= $end;
    $merged = preg_replace_callback(
        '/\A(<\?php(?:\s*declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;)?)[\r\n]*/',
        static fn (array $m): string => $m[1] . "\n\n" . $block . "\n",
        $without,
        1,
        $count
    );
    if (!is_string($merged) || $count !== 1 || token_get_all($merged, TOKEN_PARSE) === []) {
        throw new RuntimeException('Invalid PHP configuration.');
    }
    return $merged;
}

function trainingBotWriteConfig(string $configPath, string $newConfig, string $backupDir): bool
{
    if (token_get_all($newConfig, TOKEN_PARSE) === []) {
        throw new RuntimeException('New production config is empty.');
    }
    $oldConfig = (string)file_get_contents($configPath);
    $changed = !hash_equals(hash('sha256', $oldConfig), hash('sha256', $newConfig));
    if (!$changed) {
        return false;
    }
    if (!is_dir($backupDir) && !mkdir($backupDir, 0700, true) && !is_dir($backupDir)) {
        throw new RuntimeException('Production config backup directory could not be created.');
    }
    $backupPath = $backupDir.'/config-training-bot-'.gmdate('Ymd-His').'-'.substr(hash('sha256', $oldConfig), 0, 12).'-'.bin2hex(random_bytes(4)).'.php';
    if (file_put_contents($backupPath, $oldConfig, LOCK_EX) !== strlen($oldConfig)) {
        throw new RuntimeException('Production config backup could not be written.');
    }
    if (!chmod($backupPath, 0600) || !hash_equals(hash('sha256', $oldConfig), (string)hash_file('sha256', $backupPath))) {
        throw new RuntimeException('Private production config backup could not be verified.');
    }
    $temporaryPath = $configPath.'.training-bot-'.bin2hex(random_bytes(6)).'.tmp';
    if (file_put_contents($temporaryPath, $newConfig, LOCK_EX) !== strlen($newConfig)) {
        throw new RuntimeException('Temporary production config could not be written.');
    }
    if (!chmod($temporaryPath, 0600) || !hash_equals(hash('sha256', $newConfig), (string)hash_file('sha256', $temporaryPath))) {
        @unlink($temporaryPath);
        throw new RuntimeException('Temporary production config could not be verified.');
    }
    if (!rename($temporaryPath, $configPath)) {
        @unlink($temporaryPath);
        throw new RuntimeException('Production config could not be activated atomically.');
    }
    chmod($configPath, 0600);
    return true;
}


function trainingBotConfigureMain(): void
{
    if (PHP_SAPI !== 'cli') {
        http_response_code(404);
        exit;
    }
    umask(0077);
    $input = trainingBotConfigInput(json_decode((string)file_get_contents(__DIR__ . '/training-bot-config-input.json'), true, 512, JSON_THROW_ON_ERROR));
    $root = realpath((string)$input['root']);
    if ($root === false || basename($root) !== 'kis.kovopraha.cz'
        || realpath(dirname($root) . '/data/.kis-deploy') !== __DIR__) {
        throw new RuntimeException('Invalid production root.');
    }
    putenv('APP_HOST=kis.kovopraha.cz');
    $_SERVER['HTTP_HOST'] = 'kis.kovopraha.cz';
    $_SERVER['SERVER_NAME'] = 'kis.kovopraha.cz';
    require $root . '/config.php';
    if (!defined('JE_LOKALNE') || JE_LOKALNE !== false
        || !defined('APP_BASE_URL') || rtrim(APP_BASE_URL, '/') !== 'https://kis.kovopraha.cz') {
        throw new RuntimeException('Production guard failed.');
    }
    if ($input['action'] === 'disable') {
        $config = $root . '/config.php';
        $new = trainingBotMergeConfig(
            (string)file_get_contents($config),
            ['TRAINING_BOT_API_ENABLED' => '0', 'TRAINING_BOT_LEGACY_ENABLED' => '0']
        );
        $changed = trainingBotWriteConfig($config, $new, dirname($root) . '/data/.kis-backups/config');
        echo json_encode(['ok' => true, 'changed' => $changed, 'requested_mode' => 'disable',
            'messages_sent' => 0, 'training_mutations' => 0], JSON_THROW_ON_ERROR) . PHP_EOL;
        return;
    }
    require $root . '/includes/training_bot.php';
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $pdo->exec('START TRANSACTION READ ONLY');
    try {
        $trainer = trainingBotConfigTrainer($pdo, $input['login']);
        $pdo->query('SELECT submission_id FROM training_bot_submissions WHERE 1=0');
    } finally {
        $pdo->rollBack();
    }
    $bindings = json_decode(trainingBotSetting('TRAINING_BOT_TRAINER_BINDINGS_JSON'), true);
    if ($input['action'] === 'probe') {
        echo json_encode(['ok' => true, 'read_only' => true, 'exact_active_coach' => true,
            'enabled' => trainingBotSetting('TRAINING_BOT_API_ENABLED') === '1',
            'legacy_enabled' => trainingBotSetting('TRAINING_BOT_LEGACY_ENABLED') === '1',
            'binding_count' => is_array($bindings) ? count($bindings) : 0,
            'expected_binding' => isset($input['telegram_id']) && is_array($bindings) && ($bindings[$input['telegram_id']] ?? null) === $trainer,
            'credentials_match' => isset($input['write_sha256'], $input['read_sha256'])
                && hash_equals($input['write_sha256'], trainingBotSetting('TRAINING_BOT_WRITE_TOKEN_SHA256'))
                && hash_equals($input['read_sha256'], trainingBotSetting('TRAINING_BOT_READ_TOKEN_SHA256')),
            'target_only' => is_array($bindings) && count($bindings) === 1 && array_values($bindings) === [$trainer],
            'messages_sent' => 0, 'training_mutations' => 0], JSON_THROW_ON_ERROR) . PHP_EOL;
        return;
    }
    $values = ['TRAINING_BOT_API_ENABLED' => '0', 'TRAINING_BOT_LEGACY_ENABLED' => '0'];
    if ($input['action'] === 'enable') {
        $values['TRAINING_BOT_API_ENABLED'] = '1';
        $values['TRAINING_BOT_WRITE_TOKEN_SHA256'] = $input['write_sha256'];
        $values['TRAINING_BOT_READ_TOKEN_SHA256'] = $input['read_sha256'];
        $values['TRAINING_BOT_TRAINER_BINDINGS_JSON'] = json_encode((object)[$input['telegram_id'] => $trainer], JSON_THROW_ON_ERROR);
    }
    $config = $root . '/config.php';
    $new = trainingBotMergeConfig((string)file_get_contents($config), $values);
    $changed = trainingBotWriteConfig($config, $new, dirname($root) . '/data/.kis-backups/config');
    echo json_encode(['ok' => true, 'changed' => $changed, 'requested_mode' => $input['action'],
        'messages_sent' => 0, 'training_mutations' => 0], JSON_THROW_ON_ERROR) . PHP_EOL;
}

if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    try {
        trainingBotConfigureMain();
    } catch (Throwable $error) {
        fwrite(STDERR, "Training bot configuration failed; no private diagnostics logged.\n");
        exit(1);
    }
}
