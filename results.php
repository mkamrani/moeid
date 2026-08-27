<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$experiments = Experiment::all();
$pageTitle = 'Saved results';
$currentPage = 'results';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading results-heading">
  <div>
    <h1>Saved results</h1>
    <p>Load the existing experiments or create a new one.</p>
  </div>
  <a class="button" href="experiment.php">New experiment</a>
</section>

<?php if (!$experiments): ?>
  <section class="empty-state">
    <span>☀</span>
    <h2>No experiments yet</h2>
    <p>Try the light slider, write an observation and save your first result.</p>
    <a class="button" href="experiment.php">Start experimenting</a>
  </section>
<?php else: ?>
  <section class="result-list">
    <?php foreach ($experiments as $experiment): ?>
      <article class="result-card">
        <div class="result-top">
          <div>
            <p class="eyebrow"><?= $experiment->isLampOn() ? 'Lamp on' : 'Lamp off' ?></p>
            <h2><?= h($experiment->getTitle()) ?></h2>
          </div>
          <span class="light-badge"><?= $experiment->getLightLevel() ?>% light</span>
        </div>

        <div class="result-values">
          <span><b><?= h((string) $experiment->getResistance()) ?></b> kΩ</span>
          <span><b><?= h((string) $experiment->getOutputVoltage()) ?></b> V output</span>
          <span><b><?= $experiment->getTriggerLevel() ?>%</b> trigger</span>
        </div>

        <?php if ($experiment->getNotes() !== ''): ?>
          <p class="observation">“<?= h($experiment->getNotes()) ?>”</p>
        <?php endif; ?>
        <p class="date">Updated <?= h(date('j M Y, g:i a', strtotime($experiment->getUpdatedAt()))) ?></p>

        <div class="card-actions">
          <a class="button secondary" href="experiment.php?id=<?= $experiment->getId() ?>">Load and edit</a>
          <form method="post" action="delete.php" onsubmit="return confirm('Delete this experiment?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $experiment->getId() ?>">
            <button class="button danger" type="submit">Delete</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
