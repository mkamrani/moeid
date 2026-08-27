<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

try {
    $sensor = LightSensor::first();
} catch (Throwable) {
    redirect('install.php');
}

$pageTitle = 'Learn about LDRs';
$currentPage = 'learn';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">Light Dependent Resistor</p>
    <h1>How does a light sensor know when it is dark?</h1>
    <p class="intro">Experiment with the <?= h($sensor->getName()) ?>, a small electronic component that changes resistance when the amount of light changes.</p>
    <a class="button" href="experiment.php">Try the experiment</a>
  </div>
  <div class="ldr-picture" aria-label="Drawing of a light-dependent resistor">
    <span class="sun">☀</span>
    <div class="sensor-face"><i></i><i></i><i></i></div>
    <div class="sensor-legs"></div>
  </div>
</section>

<section class="lesson-section">
  <p class="eyebrow">The main idea</p>
  <h2>Light changes resistance</h2>
  <p><?= h($sensor->getDescription()) ?></p>

  <div class="comparison">
    <article class="concept-card dark-card">
      <span class="concept-icon">☾</span>
      <h3>In darkness</h3>
      <p>The LDR has <strong>high resistance</strong>. Less electric current can pass through it.</p>
      <p class="reading">About <?= h((string) $sensor->getDarkResistance()) ?> kΩ in our model</p>
    </article>
    <article class="concept-card light-card">
      <span class="concept-icon">☀</span>
      <h3>In bright light</h3>
      <p>The LDR has <strong>low resistance</strong>. More electric current can pass through it.</p>
      <p class="reading">About <?= h((string) $sensor->getBrightResistance()) ?> kΩ in our model</p>
    </article>
  </div>
</section>

<section class="lesson-section two-columns">
  <div>
    <p class="eyebrow">A simple circuit</p>
    <h2>The voltage divider</h2>
    <p>An LDR is often connected to a fixed resistor. Together they make a <strong>voltage divider</strong>. A microcontroller can read the changing output voltage and decide whether a lamp should be on or off.</p>
    <p class="note">Real LDR readings depend on the exact component, temperature and circuit. LightLab uses an educational estimate, not laboratory measurements.</p>
  </div>
  <div class="circuit" aria-label="Simple LDR voltage divider diagram">
    <span>5 V</span>
    <div class="wire"></div>
    <div class="ldr-symbol">LDR</div>
    <div class="junction">Output →</div>
    <div class="resistor">10 kΩ</div>
    <div class="wire"></div>
    <span>Ground</span>
  </div>
</section>

<section class="lesson-section">
  <p class="eyebrow">Where are LDRs used?</p>
  <h2>Everyday examples</h2>
  <div class="uses">
    <?php foreach (explode(', ', $sensor->getCommonUses()) as $use): ?>
      <span><?= h($use) ?></span>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
