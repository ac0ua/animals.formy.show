<?php
// Copy this file to config.local.php with your local or production MySQL and formy.show credentials.
return [
    'host' => '127.0.0.1',
    'db_name' => 'animals_formy_show',
    'username' => 'root',
    'password' => '',
    'formy_show' => [
        // Leave blank to auto-detect http://127.0.0.1/formy.show/api locally and https://formy.show/api in prod.
        'api_base_url' => '',
        'web_base_url' => '',
        'service_api_key' => 'replace_with_shared_service_secret_from_formy_show',
    ],
];
