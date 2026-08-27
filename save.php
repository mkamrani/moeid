<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('experiment.php');
}

csrf_verify();

try {
    Experiment::save(
        !empty($_POST['id']) ? (int) $_POST['id'] : null,
        LightSensor::first(),
        (string) ($_POST['title'] ?? ''),
        (int) ($_POST['light_level'] ?? 50),
        (int) ($_POST['trigger_level'] ?? 30),
        (string) ($_POST['notes'] ?? ''),
    );
    flash_set('success', 'Experiment saved to MySQL.');
    redirect('results.php');
} catch (InvalidArgumentException $error) {
    flash_set('error', $error->getMessage());
    redirect('experiment.php');
}
