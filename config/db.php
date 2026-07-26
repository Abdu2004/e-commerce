<?php
/**
 * Database Configuration
 * Uses PDO for secure, prepared-statement database access.
 */

// Change this if you rename the project folder on your server.
// Everything else references this constant instead of hardcoded paths.
define('BASE_URL', '/e-commerce');

define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');       // change if your WAMP MySQL user differs
define('DB_PASS', '');           // change if your WAMP MySQL has a password

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
