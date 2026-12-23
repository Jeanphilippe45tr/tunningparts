<?php
declare(strict_types=1);

/**
 * T&M Tunning Parts - Database configuration (MySQL / PDO)
 */

$DB_HOST = '127.0.0.1';
$DB_NAME = 'tm_tunning_parts';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default (empty). Set a password in production.
$DB_CHARSET = 'utf8mb4';

function tm_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $DB_CHARSET;
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
    return $pdo;
}

// Backward-compatible variable.
try {
    $pdo = tm_pdo();
} catch (PDOException $e) {
    // Don't hard-die here; callers can handle. Public pages may still use static fallbacks.
    $pdo = null;
}
