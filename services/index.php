<?php
$title = 'Services';
$description = 'Custom software, SaaS development, APIs and data, SEO, project management tools, websites, AI chatbots and social media automation.';
$path = '/services/';
$services = require __DIR__ . '/../includes/services.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap page-head">
  <h1>Services</h1>
  <p>Take one service on its own, or let us handle the whole product.</p>
</div>

<?php foreach ($services as $id => [$name, $text, $points]): ?>
<section class="wrap service" id="<?= $id ?>">
  <h2><?= e($name) ?></h2>
  <div class="prose">
    <p><?= e($text) ?></p>
    <ul>
<?php foreach ($points as $point): ?>
      <li><?= e($point) ?></li>
<?php endforeach ?>
    </ul>
<?php if ($id === 'data'): ?>
    <p>We collect publicly available data only, in line with applicable law, and never from behind someone else’s login.</p>
<?php endif ?>
  </div>
</section>
<?php endforeach ?>

<section class="wrap section">
  <h2>How a project runs</h2>
  <?php require __DIR__ . '/../includes/steps.php' ?>
  <p class="more"><a class="button" href="/contact/">Tell us what you need</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php';
