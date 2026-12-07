<?php
declare(strict_types=1);

function getAnimalsConfig(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $config = [];
    $localConfigFile = __DIR__ . '/config.local.php';
    if (is_file($localConfigFile)) {
        $loaded = require $localConfigFile;
        if (is_array($loaded)) {
            $config = $loaded;
        }
    }
    $cached = $config;
    return $cached;
}

function getAnimalsPdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = getAnimalsConfig();
    $dbHost = (string) ($config['host'] ?? getenv('DB_HOST') ?: '127.0.0.1');
    $dbName = (string) ($config['db_name'] ?? getenv('DB_NAME') ?: 'animals_formy_show');
    $dbUser = (string) ($config['username'] ?? getenv('DB_USER') ?: 'root');
    $dbPass = (string) ($config['password'] ?? getenv('DB_PASS') ?: '');

    $pdoOptions = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $safeDbName = preg_replace('/[^a-zA-Z0-9_]/', '', $dbName) ?: 'animals_formy_show';

    try {
        $bootstrapPdo = new PDO("mysql:host={$dbHost};charset=utf8mb4", $dbUser, $dbPass, $pdoOptions);
        $bootstrapPdo->exec(
            "CREATE DATABASE IF NOT EXISTS `{$safeDbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
    } catch (Throwable $ignored) {
        // Shared hosts often pre-create the DB in cPanel and disallow CREATE DATABASE.
    }

    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$safeDbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        $pdoOptions
    );

    return $pdo;
}
