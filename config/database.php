<?php
declare(strict_types=1);

// Database connection via PDO.
// Update these settings to match your local MySQL setup.

$dbConfig = [
    'host' => '127.0.0.1',
    'database' => 'startopdracht_takenplanner',
    'username' => 'root',
    'password' => 'root',
    'charset' => 'utf8mb4',
];

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $dbConfig['host'],
    $dbConfig['database'],
    $dbConfig['charset']
);

try {
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    throw new RuntimeException('Database connection failed: ' . $e->getMessage());
}
