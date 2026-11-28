<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    try { $pdo = new PDO($dsn, DB_USER, DB_PASS, $options); }
    catch (PDOException $e) { 
        error_log($e->getMessage()); 
        http_response_code(500); 
        exit('Database connection failed. Check config/config.php and MySQL.'); }
    return $pdo;
}
