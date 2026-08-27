<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/install_app.php';

try {
    lightlab_pdo(false);
    exit(0);
} catch (Throwable) {
    exit(1);
}
