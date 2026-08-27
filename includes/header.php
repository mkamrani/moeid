<?php

$pageTitle = $pageTitle ?? APP_NAME;
$currentPage = $currentPage ?? '';
$success = flash_get('success');
$error = flash_get('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?> · <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="css/app.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">
      <span class="brand-icon" aria-hidden="true">☀</span>
      <span>LightLab</span>
    </a>
    <nav aria-label="Main navigation">
      <a class="<?= $currentPage === 'learn' ? 'active' : '' ?>" href="index.php">Learn</a>
      <a class="<?= $currentPage === 'experiment' ? 'active' : '' ?>" href="experiment.php">Experiment</a>
      <a class="<?= $currentPage === 'results' ? 'active' : '' ?>" href="results.php">Results</a>
    </nav>
  </header>
  <main class="page">
    <?php if ($success): ?>
      <p class="message success"><?= h($success) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
      <p class="message error"><?= h($error) ?></p>
    <?php endif; ?>
