<?php
require_once __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Keep Week 4 code working
    $conn = $pdo;

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>