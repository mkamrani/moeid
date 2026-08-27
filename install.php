<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/install_app.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $message = lightlab_install();
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Set up · LightLab</title>
  <link rel="stylesheet" href="css/app.css">
</head>
<body>
  <main class="page">
    <section class="empty-state">
      <span>☀</span>
      <p class="eyebrow">First-time setup</p>
      <h1>Prepare LightLab</h1>
      <p>Add the lesson content and prepare a place for saved experiments.</p>
      <?php if ($error): ?>
        <p class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
      <?php if ($message): ?>
        <p class="message success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="button" href="index.php">Open LightLab</a>
      <?php else: ?>
        <form method="post">
          <button class="button" type="submit">Finish setup</button>
        </form>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
