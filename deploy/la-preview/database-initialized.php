<?php

declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_NAME') ?: 'sspanel';
$username = getenv('DB_USER') ?: 'sspanel';
$password = getenv('DB_PASSWORD') ?: '';

$pdo = new PDO(
    "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
    $username,
    $password,
    [PDO::ATTR_TIMEOUT => 3]
);

$table = $pdo->query("SHOW TABLES LIKE 'config'")->fetchColumn();

exit($table === false ? 1 : 0);
