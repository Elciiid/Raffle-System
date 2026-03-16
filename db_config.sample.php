<?php
// db_config.sample.php - Template for Raffle-35th Database Configuration
define('DB_HOST', 'YOUR_DATABASE_HOST');
define('DB_NAME', 'YOUR_DATABASE_NAME');
define('DB_USER', 'YOUR_DATABASE_USER');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');

$connectionOptions = [
    "Database" => DB_NAME,
    "UID" => DB_USER,
    "PWD" => DB_PASS,
    "TrustServerCertificate" => true,
    "Encrypt" => false,
    "CharacterSet" => "UTF-8"
];

function getDbConnection()
{
    global $connectionOptions;
    if (!function_exists('sqlsrv_connect'))
        return false;
    try {
        $conn = sqlsrv_connect(DB_HOST, $connectionOptions);
        return $conn;
    } catch (Exception $e) {
        return false;
    }
}

// ... rest of the helper functions from db_config.php ...
// Copy the full content of db_config.php but keep the credentials as placeholders.
