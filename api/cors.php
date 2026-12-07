<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? '';
$sameOrigin = $host !== '' ? ($scheme . '://' . $host) : '';

$allowedOrigins = [
    'https://animals.formy.show',
    'https://www.animals.formy.show',
    'https://formy.show',
    'https://www.formy.show',
    'https://manager.formy.show',
    'https://judge.formy.show',
];
if ($sameOrigin !== '' && !in_array($sameOrigin, $allowedOrigins, true)) {
    $allowedOrigins[] = $sameOrigin;
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    $isLocalOrigin = (bool) preg_match('#^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?$#i', $origin);
    if ($isLocalOrigin || in_array($origin, $allowedOrigins, true)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-Admin-Key, X-Service-Key');
        header('Vary: Origin');
    } else {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Cross-origin request denied.',
        ]);
        exit;
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}
