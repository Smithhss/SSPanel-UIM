<?php

declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_NAME') ?: 'sspanel';
$username = getenv('DB_USER') ?: 'sspanel';
$password = getenv('DB_PASSWORD') ?: '';

for ($attempt = 1; $attempt <= 60; $attempt++) {
    try {
        new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_TIMEOUT => 3]
        );
        echo "Database is ready.\n";
        exit(0);
    } catch (Throwable $e) {
        sleep(2);
    }
}

fwrite(STDERR, "Database did not become ready in time.\n");
exit(1);
