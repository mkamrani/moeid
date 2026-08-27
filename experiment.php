<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$sensor = LightSensor::first();
$savedExperiment = isset($_GET['id']) ? Experiment::find((int) $_GET['id']) : null;

$lightLevel = $savedExperiment?->getLightLevel() ?? 35;
$triggerLevel = $savedExperiment?->getTriggerLevel() ?? 45;
$title = $savedExperiment?->getTitle() ?? 'Sensitive automatic light test';
$notes = $savedExperiment?->getNotes() ?? '';
$reading = $sensor->simulate($lightLevel, $triggerLevel);

$pageTitle = $savedExperiment ? 'Edit experiment' : 'LDR experiment';
$currentPage = 'experiment';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
  <p class="eyebrow">Interactive experiment</p>
  <h1>Move from night to daylight</h1>
  <p>Change the light level and watch the automatic lamp respond.</p>
</section>

<div class="experiment-layout" data-light-lab>
  <section class="simulation">
    <div class="sky" data-sky>
      <span class="scene-sun" data-sun>☀</span>
      <span class="scene-moon" data-moon>☾</span>
      <div class="house">
        <div class="window"></div>
        <div class="lamp" data-lamp>
          <span class="lamp-glow"></span>
          <span class="lamp-head"></span>
          <span class="lamp-post"></span>
        </div>
      </div>
    </div>

    <div class="readings">
      <article>
        <span>Light level</span>
        <strong data-light-reading><?= $lightLevel ?>%</strong>
      </article>
      <article>
        <span>LDR resistance</span>
        <strong><b data-resistance><?= h((string) $reading['resistance']) ?></b> kΩ</strong>
      </article>
      <article>
        <span>Output</span>
        <strong><b data-voltage><?= h((string) $reading['outputVoltage']) ?></b> V</strong>
      </article>
    </div>
    <p class="lamp-status" data-status>
      Lamp is <?= $reading['lampOn'] ? 'ON' : 'OFF' ?>:
      <?= $lightLevel ?>% light is <?= $reading['lampOn'] ? 'below' : 'at or above' ?>
      the <?= $triggerLevel ?>% trigger.
    </p>
  </section>

  <form class="experiment-form" method="post" action="save.php">
    <?= csrf_field() ?>
    <?php if ($savedExperiment): ?>
      <input type="hidden" name="id" value="<?= $savedExperiment->getId() ?>">
    <?php endif; ?>

    <label class="slider-label" for="light-level">
      <span>Light level</span>
      <output data-slider-output><?= $lightLevel ?>%</output>
    </label>
    <input
      id="light-level"
      name="light_level"
      type="range"
      min="0"
      max="100"
      value="<?= $lightLevel ?>"
      data-light-slider
    >
    <div class="range-labels"><span>Dark</span><span>Bright</span></div>

    <label class="slider-label" for="trigger-level">
      <span>Lamp trigger level</span>
      <output data-trigger-output><?= $triggerLevel ?>%</output>
    </label>
    <input
      id="trigger-level"
      name="trigger_level"
      type="range"
      min="10"
      max="60"
      value="<?= $triggerLevel ?>"
      data-trigger-slider
    >
    <div class="range-labels"><span>Turns on later</span><span>Turns on sooner</span></div>

    <label class="field">
      <span>Experiment title</span>
      <input name="title" required maxlength="80" value="<?= h($title) ?>">
    </label>
    <label class="field">
      <span>What did you observe?</span>
      <textarea name="notes" maxlength="500" placeholder="Example: When I reduced the light below 30%, the lamp turned on."><?= h($notes) ?></textarea>
    </label>

    <button class="button" type="submit">
      <?= $savedExperiment ? 'Update experiment' : 'Save experiment to MySQL' ?>
    </button>
  </form>
</div>

<p class="note">Light level is the sensor’s input. Trigger level is the controller’s decision point. The lamp turns on whenever the light level falls below the trigger.</p>
<script src="js/lightlab.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
