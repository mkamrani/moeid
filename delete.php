<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('results.php');
}

csrf_verify();
Experiment::delete((int) ($_POST['id'] ?? 0));
flash_set('success', 'Experiment deleted.');
redirect('results.php');
