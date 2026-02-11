<?php
declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'schema';
$DB_USER = 'root';
$DB_PASS = '1234'; 
$charset = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/db.php and your MySQL service.');
}
