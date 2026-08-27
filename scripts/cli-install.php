<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/install_app.php';

try {
    fwrite(STDOUT, lightlab_install() . PHP_EOL);
    exit(0);
} catch (PDOException $e) {
    fwrite(STDERR, "MySQL error: " . $e->getMessage() . PHP_EOL);
    fwrite(STDERR, "Run make setup so Homebrew can install PHP and MySQL." . PHP_EOL);
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
