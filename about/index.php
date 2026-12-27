<?php
$title = 'About';
$description = 'Grozex is an IT company in Mohammadpur, Dhaka, offering IT services and building its own SaaS and API products.';
$path = '/about/';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap page-head">
  <h1>About Grozex</h1>
  <p>An IT company in Dhaka. We serve clients and build our own SaaS and API products.</p>
</div>

<section class="wrap service">
  <h2>Why us</h2>
  <div class="prose">
    <p>We sell our own APIs, so we work on both sides of the counter. We know what it takes to keep data flowing when a source changes, and what customers ask when a bill or an error isn’t clear.</p>
    <p>Client projects start from what those products taught us, which means less to invent and fewer surprises.</p>
  </div>
</section>

<section class="wrap service" id="team">
  <h2>Leadership</h2>
  <ul class="team">
<?php foreach (['Founder', 'Co-founder'] as $role): // Add the name and photo here later. ?>
    <li><div class="avatar" aria-hidden="true"></div><h3><?= $role ?></h3><p class="hint">Profile coming soon</p></li>
<?php endforeach ?>
  </ul>
</section>

<section class="wrap service">
  <h2>What we hold to</h2>
  <div class="prose">
    <ul>
      <li>We collect publicly available data and follow applicable law.</li>
      <li>We show you real sample output before the full build.</li>
      <li>We tell you when a source or an idea won’t work.</li>
    </ul>
    <p><a class="button" href="/contact/">Tell us what you need</a></p>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php';
