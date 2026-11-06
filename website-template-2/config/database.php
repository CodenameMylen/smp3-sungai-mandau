<?php

declare(strict_types=1);

$host = '127.0.0.1';
$port = 3306;
$dbname = 'veloria_living';
$username = 'root';
$password = '';

$serverDsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port);
$dbDsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbname);

try {
    $pdo = new PDO($dbDsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $exception) {
    try {
        $serverPdo = new PDO($serverDsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $serverPdo->exec('CREATE DATABASE IF NOT EXISTS `' . $dbname . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo = new PDO($dbDsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $innerException) {
        http_response_code(500);
        echo 'Koneksi database gagal. Cek config/database.php. Detail: ' . htmlspecialchars($innerException->getMessage(), ENT_QUOTES, 'UTF-8');
        exit;
    }
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS contact_messages (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(40) DEFAULT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);
