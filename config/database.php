<?php
declare(strict_types=1);

$host = '127.0.0.1';
$port = '3307';
$dbname = 'pokemon';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Poke-Inv database connection error: ' . $e->getMessage());
    http_response_code(500);

    if (PHP_SAPI === 'cli') {
        throw $e;
    }

    die('Database connection failed: ' . $e->getMessage());
}
