<?php

declare(strict_types=1);

// The setup script creates this file with the local MySQL credentials it finds.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

defined('DB_HOST') || define('DB_HOST', '127.0.0.1');
defined('DB_NAME') || define('DB_NAME', 'lightlab');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_CHARSET') || define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'LightLab - MoeidReza Kamrani');
define('APP_TAGLINE', 'Learn how an LDR senses light');
