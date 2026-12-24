<?php
/**
 * Database Configuration
 * ---------------------------------------------------------
 * By default, USE_DATABASE is set to false so the portfolio
 * runs instantly on XAMPP using decoupled JSON/PHP data files
 * (data/projects.json and storage/messages.jsonl).
 *
 * When you are ready to use MySQL:
 * 1. Open phpMyAdmin (http://localhost/phpmyadmin)
 * 2. Import sql/schema.sql
 * 3. Set USE_DATABASE to true below and update credentials.
 */

declare(strict_types=1);

define('USE_DATABASE', false);
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'portfolio_2027');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a PDO connection when USE_DATABASE is enabled,
 * or null when operating in file-based mode or if unavailable.
 */
function get_db_connection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if (!USE_DATABASE) {
        return null;
    }

    if ($attempted) {
        return $pdo;
    }

    $attempted = true;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        return null;
    }
}
