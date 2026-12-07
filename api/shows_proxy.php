<?php
declare(strict_types=1);
/**
 * api/shows_proxy.php
 * Live proxy to formy.show/api/shows.php for exhibitor show discovery & entry linking.
 */

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/lib/formy_show_client.php';

header('Cache-Control: no-store, no-cache, must-revalidate');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!empty($_GET['id']) || !empty($_GET['slug'])) {
    $key = !empty($_GET['id']) ? (string) $_GET['id'] : (string) $_GET['slug'];
    $detail = formy_show_get_show_detail($key);
    if (!$detail) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Show not found on formy.show.']);
        exit;
    }
    echo json_encode(array_merge(['success' => true], $detail), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$params = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'state' => trim((string) ($_GET['state'] ?? '')),
    'species' => trim((string) ($_GET['species'] ?? '')),
    'limit' => max(1, min(48, (int) ($_GET['limit'] ?? 12))),
    'offset' => max(0, (int) ($_GET['offset'] ?? 0)),
];

$res = formy_show_get_shows($params);
echo json_encode([
    'success' => !empty($res['ok']),
    'message' => $res['error'] ?? null,
    'shows' => $res['shows'],
    'total' => $res['total'],
    'limit' => $res['limit'],
    'offset' => $res['offset'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
