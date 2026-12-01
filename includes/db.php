<?php
/**
 * PDO connection. Configure credentials with environment variables:
 * STN_DB_HOST, STN_DB_NAME, STN_DB_USER, STN_DB_PASS.
 * Alternatively create private-config.php in the project root (never commit it)
 * and define STN_DB_HOST, STN_DB_NAME, STN_DB_USER, STN_DB_PASS there.
 */
$localConfig = dirname(__DIR__) . '/private-config.php';
if (is_file($localConfig)) require_once $localConfig;
$dbHost = defined('STN_DB_HOST') ? STN_DB_HOST : (getenv('STN_DB_HOST') ?: '127.0.0.1');
$dbName = defined('STN_DB_NAME') ? STN_DB_NAME : (getenv('STN_DB_NAME') ?: 'smart_tourist_navigator');
$dbUser = defined('STN_DB_USER') ? STN_DB_USER : (getenv('STN_DB_USER') ?: 'root');
$dbPass = defined('STN_DB_PASS') ? STN_DB_PASS : (getenv('STN_DB_PASS') ?: '');
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('STN database connection failed: ' . $e->getMessage());
    http_response_code(503);
    die('The website database is not configured yet. Import database/smart_tourist_navigator.sql and check your private database settings.');
}
