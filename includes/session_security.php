<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
}

defined('APP_SESSION_NAME') || define('APP_SESSION_NAME', 'EVIDENCESESSID');
defined('APP_SESSION_IDLE_TIMEOUT') || define('APP_SESSION_IDLE_TIMEOUT', 7200);
defined('APP_SESSION_ABSOLUTE_TIMEOUT') || define('APP_SESSION_ABSOLUTE_TIMEOUT', 43200);
defined('APP_SESSION_ROTATION_INTERVAL') || define('APP_SESSION_ROTATION_INTERVAL', 900);

const APP_SESSION_AUTHENTICATED_AT = '__app_authenticated_at';
const APP_SESSION_LAST_ACTIVITY_AT = '__app_last_activity_at';
const APP_SESSION_ROTATED_AT = '__app_rotated_at';

function app_session_send_auth_no_store_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('Cache-Control: no-store');
    header('Pragma: no-cache');
}

/** @param array<string, mixed>|null $server */
function app_session_request_is_local(?array $server = null, ?string $platform = null): bool
{
    $server ??= $_SERVER;
    $platform ??= PHP_OS_FAMILY;
    if (strcasecmp($platform, 'Windows') !== 0) {
        return false;
    }

    // Local mode also controls whether a development reset link may be shown.
    // Only trust a direct loopback connection, never a forwarded client address.
    $loopback = ['127.0.0.1', '::1'];
    $address = $server['SERVER_ADDR'] ?? null;
    if ($address === null && PHP_SAPI === 'cli-server') {
        // PHP's development server supplies its bind name instead of SERVER_ADDR.
        $address = $server['SERVER_NAME'] ?? null;
    }
    if (!in_array($server['REMOTE_ADDR'] ?? null, $loopback, true)
        || !in_array($address, $loopback, true)
        || isset($server['HTTP_FORWARDED']) || isset($server['HTTP_X_FORWARDED_FOR'])
        || isset($server['HTTP_X_REAL_IP'])) {
        return false;
    }

    $authority = $server['HTTP_HOST'] ?? null;
    if (!is_string($authority)
        || preg_match('/^(\[::1\]|[a-z0-9.-]+)(?::([0-9]{1,5}))?$/iD', $authority, $parts) !== 1
        || (isset($parts[2]) && ((int)$parts[2] < 1 || (int)$parts[2] > 65535))) {
        return false;
    }
    $host = strtolower($parts[1]);
    return in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)
        || (filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false
            && (str_ends_with($host, '.local') || str_ends_with($host, '.test')));
}

/** @param array<string, mixed>|null $server */
function app_session_request_is_https(?array $server = null): bool
{
    $server ??= $_SERVER;
    $https = strtolower((string)($server['HTTPS'] ?? ''));

    return ($https !== '' && $https !== 'off' && $https !== '0')
        || strtolower((string)($server['REQUEST_SCHEME'] ?? '')) === 'https'
        || (int)($server['SERVER_PORT'] ?? 0) === 443;
}

/**
 * @param array<string, mixed>|null $server
 * @param array<string, int|string|bool> $overrides
 * @return array{name:string,idle_timeout:int,absolute_timeout:int,rotation_interval:int,cookie_path:string,cookie_secure:bool,cookie_httponly:bool,cookie_samesite:string}
 */
function app_session_policy(?array $server = null, array $overrides = [], ?string $platform = null): array
{
    $server ??= $_SERVER;
    $policy = [
        'name' => (string)APP_SESSION_NAME,
        'idle_timeout' => (int)APP_SESSION_IDLE_TIMEOUT,
        'absolute_timeout' => (int)APP_SESSION_ABSOLUTE_TIMEOUT,
        'rotation_interval' => (int)APP_SESSION_ROTATION_INTERVAL,
        'cookie_path' => '/',
        'cookie_secure' => !app_session_request_is_local($server, $platform) || app_session_request_is_https($server),
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ];

    foreach ($overrides as $key => $value) {
        if (array_key_exists($key, $policy)) {
            $policy[$key] = $value;
        }
    }

    return $policy;
}

/**
 * @param array<string, mixed>|null $server
 * @param array<string, int|string|bool> $overrides
 * @return array{lifetime:int,path:string,secure:bool,httponly:bool,samesite:string}
 */
function app_session_cookie_options(?array $server = null, array $overrides = [], ?string $platform = null): array
{
    $policy = app_session_policy($server, $overrides, $platform);

    return [
        'lifetime' => 0,
        'path' => (string)$policy['cookie_path'],
        'secure' => (bool)$policy['cookie_secure'],
        'httponly' => (bool)$policy['cookie_httponly'],
        'samesite' => (string)$policy['cookie_samesite'],
    ];
}

/**
 * @param array<string, mixed> $cookieParams
 * @return array{expires:int,path:string,domain:string,secure:bool,httponly:bool,samesite:string}
 */
function app_session_expired_cookie_options(array $cookieParams, int $now): array
{
    return [
        'expires' => $now - 42000,
        'path' => (string)($cookieParams['path'] ?? '/'),
        'domain' => (string)($cookieParams['domain'] ?? ''),
        'secure' => (bool)($cookieParams['secure'] ?? false),
        'httponly' => (bool)($cookieParams['httponly'] ?? true),
        'samesite' => (string)($cookieParams['samesite'] ?? 'Lax'),
    ];
}

/**
 * @param array<string, mixed> $session
 * @param array<string, int|string|bool>|null $policy
 * @return array{expired:?string,rotate:bool,initialize:bool}
 */
function app_session_lifecycle_decision(array $session, int $now, ?array $policy = null): array
{
    $policy ??= app_session_policy();
    $authenticatedAt = isset($session[APP_SESSION_AUTHENTICATED_AT])
        ? (int)$session[APP_SESSION_AUTHENTICATED_AT]
        : null;
    $lastActivityAt = isset($session[APP_SESSION_LAST_ACTIVITY_AT])
        ? (int)$session[APP_SESSION_LAST_ACTIVITY_AT]
        : null;
    $rotatedAt = isset($session[APP_SESSION_ROTATED_AT])
        ? (int)$session[APP_SESSION_ROTATED_AT]
        : null;

    if ($authenticatedAt === null || $lastActivityAt === null || $rotatedAt === null) {
        return ['expired' => null, 'rotate' => false, 'initialize' => true];
    }

    if ($now - $authenticatedAt >= (int)$policy['absolute_timeout']) {
        return ['expired' => 'absolute', 'rotate' => false, 'initialize' => false];
    }

    if ($now - $lastActivityAt >= (int)$policy['idle_timeout']) {
        return ['expired' => 'idle', 'rotate' => false, 'initialize' => false];
    }

    return [
        'expired' => null,
        'rotate' => $now - $rotatedAt >= (int)$policy['rotation_interval'],
        'initialize' => false,
    ];
}

function app_session_has_authenticated_identity(): bool
{
    return isset($_SESSION['trener_id'])
        || isset($_SESSION['verejny_uzivatel_id'])
        || isset($_SESSION['sportovec_pristup_id'])
        || (is_array($_SESSION['public_profile_access'] ?? null)
            && (int)($_SESSION['public_profile_access']['expires_at'] ?? 0) >= time());
}

function app_session_rotate_csrf_token(): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;

    return $token;
}

function app_csp_nonce(): string
{
    static $nonce = null;
    if (!is_string($nonce)) {
        $nonce = base64_encode(random_bytes(18));
    }
    return $nonce;
}

/** @param list<string> $attributeHashes */
function app_csp_header_value(array $attributeHashes = [], bool $pplWidget = false, bool $packetaWidget = false): string
{
    $nonce = "'nonce-" . app_csp_nonce() . "'";
    $pplStyle = $pplWidget ? ' https://www.ppl.cz' : '';
    $pplImages = $pplWidget ? ' https://www.ppl.cz https://api.dhl.com' : '';
    $pplConnect = $pplWidget ? ' https://api.dhl.com' : '';
    $packetaStyle = $packetaWidget ? ' https://widget.packeta.com' : '';
    $packetaImages = $packetaWidget ? ' https://*.packeta.com' : '';
    $packetaConnect = $packetaWidget ? ' https://pickup-point.api.packeta.com https://*.packeta.com' : '';
    $packetaFrames = $packetaWidget ? ' https://widget.packeta.com https://*.packeta.com' : '';
    $attributePolicy = $attributeHashes === []
        ? "script-src-attr 'none'"
        : "script-src-attr 'unsafe-hashes' " . implode(' ', array_map(static fn (string $hash): string => "'sha256-{$hash}'", $attributeHashes));
    return "default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; "
        . "script-src 'self' https://cdn.jsdelivr.net {$nonce} 'strict-dynamic'; script-src-elem 'self' https://cdn.jsdelivr.net {$nonce} 'strict-dynamic'; {$attributePolicy}; "
        . "style-src 'self' https://cdn.jsdelivr.net{$pplStyle}{$packetaStyle} {$nonce}; "
        . "style-src-elem 'self' https://cdn.jsdelivr.net{$pplStyle}{$packetaStyle} {$nonce}; "
        . "style-src-attr 'unsafe-inline'; img-src 'self'{$pplImages}{$packetaImages} data: blob:; "
        . "font-src 'self' https://cdn.jsdelivr.net{$pplStyle} data:; connect-src 'self'{$pplConnect}{$packetaConnect}; frame-src 'self'{$packetaFrames}; manifest-src 'self'; "
        . "worker-src 'self' blob:; upgrade-insecure-requests";
}

/** @return list<string> */
function app_csp_approved_handler_hashes(string $html): array
{
    $hashes = [];
    if (preg_match_all('/<[^>]+>/s', $html, $tags)) {
        $marker = 'data-app-csp-handler="' . app_csp_nonce() . '"';
        foreach ($tags[0] as $tag) {
            if (!str_contains($tag, $marker)) {
                continue;
            }
            if (!preg_match_all('/\son[a-z]+\s*=\s*(["\'])(.*?)\1/is', $tag, $matches)) {
                continue;
            }
            foreach ($matches[2] as $handler) {
                $decoded = html_entity_decode((string)$handler, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $hashes[] = base64_encode(hash('sha256', $decoded, true));
            }
        }
    }
    return array_values(array_unique($hashes));
}

function app_csp_filter_output(string $html): string
{
    foreach (headers_list() as $responseHeader) {
        if (stripos($responseHeader, 'Content-Type:') !== 0) {
            continue;
        }
        $contentType = strtolower(trim(substr($responseHeader, strlen('Content-Type:'))));
        if (!str_starts_with($contentType, 'text/html') && !str_starts_with($contentType, 'application/xhtml+xml')) {
            return $html;
        }
        break;
    }
    // Only templates that explicitly call app_csp_nonce() may authorize inline
    // script/style. Granting a nonce to arbitrary assembled HTML would also
    // authorize a script injected through an otherwise missed escaping bug.
    // Legacy inline handlers are approved only on source-owned elements that
    // carry this response's nonce marker. Injected markup cannot create it.
    $route = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $pplWidget = (str_ends_with($route, '/booking/eshop.php') || str_ends_with($route, '/booking/rychly_nakup.php'))
        && str_contains($html, '<ppl-access-point-widget');
    $packetaWidget = (str_ends_with($route, '/booking/eshop.php') || str_ends_with($route, '/booking/rychly_nakup.php')) && str_contains($html, 'widget.packeta.com/v6/www/js/library.js');
    if (!headers_sent()) {
        header('Content-Security-Policy: ' . app_csp_header_value(app_csp_approved_handler_hashes($html), $pplWidget, $packetaWidget), true);
    }
    return $html;
}

/** @param array<string,mixed> $server */
function app_session_is_private_booking_route(array $server): bool
{
    $script = str_replace('\\', '/', (string)($server['SCRIPT_NAME'] ?? ''));
    if (preg_match('~(?:^|/)booking/([a-z0-9_]+)\.php$~iD', $script, $match) !== 1) {
        return false;
    }
    return !in_array(strtolower($match[1]), [
        'cyklisticke_krouzky','eshop','produkt','klubovy_kalendar',
        'krouzky','treninky','kalendar','velodrom',
    ], true);
}

function app_session_send_security_headers(): void
{
    if (!headers_sent()) {
        header('Referrer-Policy: strict-origin-when-cross-origin', true);
        header('Content-Security-Policy: ' . app_csp_header_value(), true);
        if (app_session_request_is_https() && !app_session_request_is_local()) {
            header('Strict-Transport-Security: max-age=31536000', true);
        }
    }
    if (PHP_SAPI !== 'cli' && !in_array('app_csp_filter_output', ob_list_handlers(), true)) {
        ob_start('app_csp_filter_output');
    }
}

/**
 * @param array<string, mixed>|null $server
 * @param array<string, int|string|bool> $overrides
 */
function app_session_start(?array $server = null, ?int $now = null, array $overrides = []): void
{
    $server ??= $_SERVER;
    $now ??= time();
    $policy = app_session_policy($server, $overrides);

    app_session_send_security_headers();
    if (app_session_is_private_booking_route($server) && !headers_sent()) {
        header('X-Robots-Tag: noindex, nofollow, noarchive', true);
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name((string)$policy['name']);
        session_set_cookie_params(app_session_cookie_options($server, $overrides));

        if (!session_start()) {
            throw new RuntimeException('Session could not be started.');
        }
    }

    if (app_session_has_authenticated_identity() && !headers_sent()) {
        header('X-Robots-Tag: noindex, nofollow, noarchive', true);
    }

    if (!app_session_has_authenticated_identity()) {
        return;
    }

    $decision = app_session_lifecycle_decision($_SESSION, $now, $policy);
    if ($decision['expired'] !== null) {
        app_session_destroy($now);
        app_session_start($server, $now, $overrides);
        return;
    }

    if ($decision['initialize']) {
        $_SESSION[APP_SESSION_AUTHENTICATED_AT] = $now;
        $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
        $_SESSION[APP_SESSION_ROTATED_AT] = $now;
        return;
    }

    if ($decision['rotate']) {
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Session identifier could not be rotated.');
        }
        $_SESSION[APP_SESSION_ROTATED_AT] = $now;
    }

    $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
}

function app_session_mark_authenticated(?int $now = null): void
{
    $now ??= time();
    if (session_status() !== PHP_SESSION_ACTIVE) {
        app_session_start(null, $now);
    }
    $preserveAbsoluteStart = app_session_has_authenticated_identity()
        && isset($_SESSION[APP_SESSION_AUTHENTICATED_AT]);

    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Session identifier could not be rotated after authentication.');
    }

    app_session_rotate_csrf_token();
    $_SESSION[APP_SESSION_AUTHENTICATED_AT] = $preserveAbsoluteStart
        ? min((int)$_SESSION[APP_SESSION_AUTHENTICATED_AT], $now)
        : $now;
    $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
    $_SESSION[APP_SESSION_ROTATED_AT] = $now;
}

function app_session_destroy(?int $now = null): void
{
    $now ??= time();
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        return;
    }

    $_SESSION = [];
    if ((bool)ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', app_session_expired_cookie_options($params, $now));
        unset($_COOKIE[session_name()]);
    }

    session_destroy();
    session_id('');
}

function app_session_logout_public_identity(?int $now = null): void
{
    $now ??= time();
    unset(
        $_SESSION['verejny_uzivatel_id'],
        $_SESSION['verejny_uzivatel_jmeno'],
        $_SESSION['verejny_uzivatel_session_version']
    );

    if (!isset($_SESSION['trener_id']) && !isset($_SESSION['sportovec_pristup_id'])) {
        app_session_destroy($now);
        return;
    }

    if (!session_regenerate_id(true)) {
        app_session_destroy($now);
        return;
    }

    app_session_rotate_csrf_token();
    $_SESSION[APP_SESSION_AUTHENTICATED_AT] ??= $now;
    $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
    $_SESSION[APP_SESSION_ROTATED_AT] = $now;
}

function app_session_logout_child_identity(?int $now = null): void
{
    $now ??= time();
    unset(
        $_SESSION['sportovec_pristup_id'],
        $_SESSION['sportovec_pristup_jmeno'],
        $_SESSION['sportovec_session_version']
    );

    if (!isset($_SESSION['trener_id']) && !isset($_SESSION['verejny_uzivatel_id'])) {
        app_session_destroy($now);
        return;
    }

    if (!session_regenerate_id(true)) {
        app_session_destroy($now);
        return;
    }

    app_session_rotate_csrf_token();
    $_SESSION[APP_SESSION_AUTHENTICATED_AT] ??= $now;
    $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
    $_SESSION[APP_SESSION_ROTATED_AT] = $now;
}

function app_session_mark_identity_changed(?int $now = null): void
{
    $now ??= time();
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    if (!session_regenerate_id(true)) {
        app_session_destroy($now);
        return;
    }

    app_session_rotate_csrf_token();
    if (!app_session_has_authenticated_identity()) {
        unset(
            $_SESSION[APP_SESSION_AUTHENTICATED_AT],
            $_SESSION[APP_SESSION_LAST_ACTIVITY_AT],
            $_SESSION[APP_SESSION_ROTATED_AT]
        );
        return;
    }

    $_SESSION[APP_SESSION_AUTHENTICATED_AT] ??= $now;
    $_SESSION[APP_SESSION_LAST_ACTIVITY_AT] = $now;
    $_SESSION[APP_SESSION_ROTATED_AT] = $now;
}
