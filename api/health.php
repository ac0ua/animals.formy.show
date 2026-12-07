<?php
declare(strict_types=1);

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/lib/formy_show_client.php';

header('Cache-Control: no-store, no-cache, must-revalidate');

$stats = formy_show_get_stats();

echo json_encode([
    'success' => true,
    'service' => 'animals.formy.show',
    'formy_show_api_base' => formy_show_api_base_url(),
    'formy_show_web_base' => formy_show_web_base_url(),
    'formy_show_connected' => !empty($stats['ok']),
    'formy_show_stats' => $stats,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
