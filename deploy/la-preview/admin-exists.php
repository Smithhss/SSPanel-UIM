<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/predefine.php';
require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/config/.config.php';

\App\Services\Boot::setTime();
\App\Services\Boot::bootDb();

$email = getenv('ADMIN_EMAIL');

if ($email === false || $email === '') {
    fwrite(STDERR, "ADMIN_EMAIL is required.\n");
    exit(2);
}

$user = (new \App\Models\User())->where('email', $email)->first();

if ($user === null) {
    exit(1);
}

if ((int) $user->is_admin !== 1) {
    fwrite(STDERR, "User exists but is not an administrator.\n");
    exit(2);
}

exit(0);
