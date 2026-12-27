<?php
$title = 'Products';
$description = 'Products by Grozex: Transcript API, SoldComps, Job API and Scraveo.';
$path = '/work/';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap page-head">
  <h1>Our products</h1>
  <p>These are our own products. We designed them, built them and answer the support email.</p>
</div>

<div class="wrap">
  <article class="feature">
    <a class="shot" href="/work/transcript-api/"><img src="/assets/img/transcript-api-home.webp" width="1374" height="860" alt="Transcript API home page with a sample request and its JSON response"></a>
    <div>
      <h2>Transcript API</h2>
      <p>Transcripts from 12 video, social and audio platforms through one API, with a dashboard, docs, usage billing and an MCP server.</p>
      <p><a href="/work/transcript-api/">Read the case study</a></p>
    </div>
  </article>

  <article class="feature">
    <a class="shot" href="https://soldcomps.co/"><img src="/assets/img/soldcomps-home.webp" width="1374" height="860" loading="lazy" alt="SoldComps home page showing a search for sold camera listings, using sample data"></a>
    <div>
      <h2>SoldComps</h2>
      <p>What items actually sold for on eBay, with the price, condition and sold date on every row. It has 15 APIs, and sold searches cover the US, UK and Australian sites.</p>
      <p><a href="https://soldcomps.co/">Visit SoldComps</a></p>
      <p class="hint">SoldComps is not affiliated with eBay Inc.</p>
    </div>
  </article>

  <article class="upcoming">
    <h2>Job API</h2>
    <div class="prose">
      <p>In development. Job listings from major job platforms through one API.</p>
    </div>
  </article>

  <article class="upcoming">
    <h2>Scraveo</h2>
    <div class="prose">
      <p>In development. One account for hundreds of data APIs, organised by category and platform, where you pay only for successful requests. Planned for early 2027.</p>
    </div>
  </article>
</div>
<?php require __DIR__ . '/../includes/footer.php';
