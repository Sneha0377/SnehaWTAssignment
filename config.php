<?php
declare(strict_types=1);

// Update these for your local MySQL setup.
const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'sneha_auth';

/**
 * Auto-creates the database and users table the very first time this
 * runs, so no manual setup step is ever needed.
 */
function db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_OFF);

    // Step 1: connect WITHOUT selecting a database
    $server = @new mysqli(DB_HOST, DB_USER, DB_PASS, '', 3307);
    if ($server->connect_errno) {
        http_response_code(500);
        echo "Cannot connect to MySQL. Check that XAMPP MySQL is running "
           . "and that the credentials in config.php are correct.";
        exit;
    }
    $server->set_charset('utf8mb4');

    // Step 2: ensure the database exists
    $dbSafe = str_replace('`', '``', DB_NAME);
    $server->query(
        "CREATE DATABASE IF NOT EXISTS `{$dbSafe}`"
        . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );

    // Step 3: select it
    if (!$server->select_db(DB_NAME)) {
        http_response_code(500);
        echo "Database '" . DB_NAME . "' could not be selected after creation.";
        exit;
    }

    // Step 4: ensure the users table exists
    $server->query("
        CREATE TABLE IF NOT EXISTS users (
            id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
            name          VARCHAR(100)  NOT NULL,
            email         VARCHAR(190)  NOT NULL,
            password_hash VARCHAR(255)  NOT NULL,
            created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_users_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $conn = $server;
    return $conn;
}