<?php
$title = 'Services';
$description = 'Custom data APIs and scrapers, API and SaaS development, and product websites with technical SEO.';
$path = '/services/';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap page-head">
  <h1>Services</h1>
  <p>Take one of these on its own, or all three as a finished product.</p>
</div>

<section class="wrap service" id="data">
  <h2>Custom data APIs and scrapers</h2>
  <div class="prose">
    <p>For teams that need data from public websites and don’t want to maintain the collection themselves.</p>
    <h3>What you get</h3>
    <ul>
      <li>An API that returns the fields you agreed, in the same structure every time</li>
      <li>Search, listing and single-item endpoints, with paging and bulk runs where you need them</li>
      <li>Clear errors, so your code knows when to retry and when to stop</li>
      <li>Reference documentation with working examples</li>
    </ul>
    <h3>What we collect</h3>
    <p>Publicly available data only, in line with applicable law. We don’t collect from private accounts or behind someone else’s login. If a source isn’t suitable, we’ll say so at the scoping stage.</p>
    <p><a href="/work/">See Transcript API and SoldComps</a></p>
  </div>
</section>

<section class="wrap service" id="saas">
  <h2>API and SaaS development</h2>
  <div class="prose">
    <p>For founders and companies with data, a scraper or an idea, and no product around it yet.</p>
    <h3>What you get</h3>
    <ul>
      <li>Sign-up, API keys and account settings</li>
      <li>Usage metering, plans, prepaid credit and spend caps</li>
      <li>A customer dashboard with a place to try each endpoint</li>
      <li>An admin console for your own team</li>
      <li>An MCP server, so AI assistants can call your API directly</li>
    </ul>
    <p><a href="/work/transcript-api/">See how we built Transcript API</a></p>
  </div>
</section>

<section class="wrap service" id="sites">
  <h2>Product websites and technical SEO</h2>
  <div class="prose">
    <p>For API and SaaS products that work well but are hard to find or hard to understand.</p>
    <h3>What you get</h3>
    <ul>
      <li>A marketing site with pricing, and a cost calculator if you bill by usage</li>
      <li>Landing pages planned from keyword research, one for each thing people search for</li>
      <li>A documentation site that matches the product</li>
      <li>Technical SEO: page speed, structure, metadata and indexing</li>
    </ul>
    <p><a href="https://transcriptapi.org/">Visit transcriptapi.org</a></p>
  </div>
</section>

<section class="wrap section">
  <h2>How a project runs</h2>
  <?php require __DIR__ . '/../includes/steps.php' ?>
  <p class="more"><a class="button" href="/contact/">Tell us what you need</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php';
