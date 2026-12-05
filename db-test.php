
<?php
$host = '127.0.0.1';
$port = '3307';
$dbname = 'pokemon';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    echo "SUCCESS: PHP connected to the pokemon database!";
} catch (PDOException $e) {
    echo "FAILED: " . htmlspecialchars($e->getMessage());
}
