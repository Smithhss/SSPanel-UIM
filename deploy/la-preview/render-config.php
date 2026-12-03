<?php

declare(strict_types=1);

$root = getenv('SSPANEL_ROOT') ?: '/var/www/html';

$required = [
    'APP_KEY',
    'BASE_URL',
    'MU_KEY',
    'DB_HOST',
    'DB_NAME',
    'DB_USER',
    'DB_PASSWORD',
    'REDIS_HOST',
];

foreach ($required as $key) {
    if (getenv($key) === false || getenv($key) === '') {
        fwrite(STDERR, "Missing required environment variable: {$key}\n");
        exit(1);
    }
}

$baseUrl = rtrim((string) getenv('BASE_URL'), '/');
$overrides = [
    'key' => getenv('APP_KEY'),
    'appName' => getenv('APP_NAME') ?: 'SSPanel LA Preview',
    'baseUrl' => $baseUrl,
    'webAPIUrl' => $baseUrl,
    'muKey' => getenv('MU_KEY'),
    'checkNodeIp' => false,
    'db_host' => getenv('DB_HOST'),
    'db_socket' => '',
    'db_database' => getenv('DB_NAME'),
    'db_username' => getenv('DB_USER'),
    'db_password' => getenv('DB_PASSWORD'),
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_charset' => 'utf8mb4',
    'db_collation' => 'utf8mb4_unicode_ci',
    'debug' => false,
    'redis_host' => getenv('REDIS_HOST'),
    'redis_port' => (int) (getenv('REDIS_PORT') ?: 6379),
    'redis_password' => '',
    'subUrl' => $baseUrl,
    'theme' => 'tabler',
    'locale' => 'zh-CN',
    'timeZone' => 'Asia/Shanghai',
    'enable_login_bind_ip' => false,
    'enable_login_bind_device' => false,
];

$lines = [
    '<?php',
    '',
    "require __DIR__ . '/.config.example.php';",
    '',
    '// Generated from environment variables at container startup.',
];

foreach ($overrides as $key => $value) {
    $lines[] = '$_ENV[' . var_export($key, true) . '] = ' . var_export($value, true) . ';';
}

$target = $root . '/config/.config.php';

if (file_put_contents($target, implode(PHP_EOL, $lines) . PHP_EOL) === false) {
    fwrite(STDERR, "Unable to write {$target}\n");
    exit(1);
}

chmod($target, 0640);
