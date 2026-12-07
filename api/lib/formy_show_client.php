<?php
declare(strict_types=1);
/**
 * api/lib/formy_show_client.php
 * Live HTTP Client for formy.show Shows, Tours, and Federated Auth APIs.
 */

require_once __DIR__ . '/../db.php';

function formy_show_get_config(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cfg = getAnimalsConfig();
    $fsCfg = is_array($cfg['formy_show'] ?? null) ? $cfg['formy_show'] : [];
    $serviceKey = trim((string) ($fsCfg['service_api_key'] ?? getenv('FORMY_SHOW_SERVICE_KEY') ?: ''));
    $apiBase = rtrim(trim((string) ($fsCfg['api_base_url'] ?? getenv('FORMY_SHOW_API_BASE') ?: '')), '/');
    $webBase = rtrim(trim((string) ($fsCfg['web_base_url'] ?? getenv('FORMY_SHOW_WEB_BASE') ?: '')), '/');

    $cached = [
        'api_base_url' => $apiBase,
        'web_base_url' => $webBase,
        'service_api_key' => $serviceKey,
    ];
    return $cached;
}

function formy_show_is_local_request(): bool
{
    if (PHP_SAPI === 'cli') {
        return true;
    }
    $host = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '')));
    $hostOnly = preg_replace('/:\d+$/', '', $host);
    return in_array($hostOnly, ['localhost', '127.0.0.1', '[::1]', '::1'], true);
}

function formy_show_api_base_url(): string
{
    $cfg = formy_show_get_config();
    if ($cfg['api_base_url'] !== '') {
        return $cfg['api_base_url'];
    }
    if (formy_show_is_local_request()) {
        $httpHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
        $port = '';
        if (preg_match('/:(\d+)$/', $httpHost, $m)) {
            $port = ':' . $m[1];
        }
        return 'http://127.0.0.1' . $port . '/formy.show/api';
    }
    return 'https://formy.show/api';
}

function formy_show_web_base_url(): string
{
    $cfg = formy_show_get_config();
    if ($cfg['web_base_url'] !== '') {
        return $cfg['web_base_url'];
    }
    if (formy_show_is_local_request()) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $httpHost = trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        if ($httpHost === '') {
            $httpHost = 'localhost';
        }
        return $scheme . '://' . $httpHost . '/formy.show';
    }
    return 'https://formy.show';
}

function formy_show_request(string $method, string $endpoint, array $query = [], ?array $jsonBody = null, int $timeout = 12): array
{
    $cfg = formy_show_get_config();
    $base = formy_show_api_base_url();
    $url = $base . '/' . ltrim($endpoint, '/');

    $filteredQuery = [];
    foreach ($query as $k => $v) {
        if ($v === null || $v === '') {
            continue;
        }
        $filteredQuery[$k] = $v;
    }
    if (!empty($filteredQuery)) {
        $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($filteredQuery);
    }

    if (!function_exists('curl_init')) {
        return ['ok' => false, 'status' => 0, 'data' => null, 'error' => 'cURL extension unavailable.'];
    }

    $headers = [
        'Accept: application/json',
        'Cache-Control: no-cache, no-store',
        'Pragma: no-cache',
    ];
    if ($cfg['service_api_key'] !== '') {
        $headers[] = 'X-Service-Key: ' . $cfg['service_api_key'];
    }

    $ch = curl_init($url);
    if (!$ch) {
        return ['ok' => false, 'status' => 0, 'data' => null, 'error' => 'Failed to initialize cURL.'];
    }

    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 2,
        CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_HTTPHEADER => $headers,
    ];

    $upperMethod = strtoupper($method);
    if ($upperMethod === 'POST') {
        $opts[CURLOPT_POST] = true;
        $headers[] = 'Content-Type: application/json';
        $opts[CURLOPT_HTTPHEADER] = $headers;
        $opts[CURLOPT_POSTFIELDS] = json_encode($jsonBody ?? new stdClass(), JSON_UNESCAPED_SLASHES);
    } elseif ($upperMethod !== 'GET') {
        $opts[CURLOPT_CUSTOMREQUEST] = $upperMethod;
        if ($jsonBody !== null) {
            $headers[] = 'Content-Type: application/json';
            $opts[CURLOPT_HTTPHEADER] = $headers;
            $opts[CURLOPT_POSTFIELDS] = json_encode($jsonBody, JSON_UNESCAPED_SLASHES);
        }
    }

    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $raw === '') {
        return [
            'ok' => false,
            'status' => $status,
            'data' => null,
            'error' => $err !== '' ? $err : 'Empty response from formy.show API.',
        ];
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [
            'ok' => false,
            'status' => $status,
            'data' => null,
            'error' => 'Invalid JSON returned by formy.show API.',
        ];
    }

    $isSuccess = ($status >= 200 && $status < 300) && !empty($decoded['success']);
    return [
        'ok' => $isSuccess,
        'status' => $status,
        'data' => $decoded,
        'error' => $isSuccess ? null : (string) ($decoded['message'] ?? $decoded['error'] ?? "Upstream HTTP {$status}"),
    ];
}

function formy_show_get_shows(array $params = []): array
{
    $res = formy_show_request('GET', 'shows.php', $params);
    if (!$res['ok'] || !is_array($res['data'])) {
        return [
            'ok' => false,
            'error' => $res['error'] ?? 'Failed to load shows.',
            'shows' => [],
            'total' => 0,
            'limit' => (int) ($params['limit'] ?? 24),
            'offset' => (int) ($params['offset'] ?? 0),
            'facets' => [],
        ];
    }
    $d = $res['data'];
    return [
        'ok' => true,
        'shows' => is_array($d['shows'] ?? null) ? $d['shows'] : [],
        'total' => (int) ($d['total'] ?? 0),
        'limit' => (int) ($d['limit'] ?? ($params['limit'] ?? 24)),
        'offset' => (int) ($d['offset'] ?? ($params['offset'] ?? 0)),
        'facets' => is_array($d['facets'] ?? null) ? $d['facets'] : [],
    ];
}

function formy_show_get_show_detail(string $slugOrId): ?array
{
    $query = (ctype_digit($slugOrId) && (int) $slugOrId > 0)
        ? ['id' => (int) $slugOrId]
        : ['slug' => trim($slugOrId)];

    $res = formy_show_request('GET', 'shows.php', $query);
    if (!$res['ok'] || !is_array($res['data']) || empty($res['data']['show'])) {
        return null;
    }
    return [
        'show' => $res['data']['show'],
        'related_shows' => is_array($res['data']['related_shows'] ?? null) ? $res['data']['related_shows'] : [],
    ];
}

function formy_show_get_stats(): array
{
    $res = formy_show_request('GET', 'shows.php', ['action' => 'stats']);
    if (!$res['ok'] || !is_array($res['data'])) {
        return ['ok' => false, 'total_shows' => 0, 'claimed_shows' => 0, 'error' => $res['error'] ?? null];
    }
    return [
        'ok' => true,
        'total_shows' => (int) ($res['data']['total_shows'] ?? 0),
        'claimed_shows' => (int) ($res['data']['claimed_shows'] ?? 0),
    ];
}

function formy_show_get_tours(array $params = []): array
{
    $res = formy_show_request('GET', 'tours.php', $params);
    if (!$res['ok'] || !is_array($res['data'])) {
        return ['ok' => false, 'tours' => [], 'error' => $res['error'] ?? 'Failed to load tours.'];
    }
    return [
        'ok' => true,
        'tours' => is_array($res['data']['tours'] ?? null) ? $res['data']['tours'] : [],
    ];
}

function formy_show_auth_verify_token(string $token): ?array
{
    $token = trim($token);
    if ($token === '') {
        return null;
    }
    $res = formy_show_request('POST', 'auth.php', [], [
        'action' => 'verify_token',
        'token' => $token,
    ], 8);
    if (!$res['ok']) {
        return null;
    }
    return $res['data']['data']['account'] ?? null;
}

function formy_show_auth_login(string $email, string $password): array
{
    return formy_show_request('POST', 'auth.php', [], [
        'action' => 'service_login',
        'email' => $email,
        'password' => $password,
    ], 10);
}

function formy_show_auth_register(string $name, string $email, string $password, string $phone = ''): array
{
    return formy_show_request('POST', 'auth.php', [], [
        'action' => 'service_register',
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'phone' => $phone,
    ], 10);
}

function formy_show_auth_logout(string $token): void
{
    $token = trim($token);
    if ($token === '') {
        return;
    }
    formy_show_request('POST', 'auth.php', [], [
        'action' => 'service_logout',
        'token' => $token,
    ], 5);
}
