<?php
$title = 'Grozex: IT services, SaaS and APIs in Dhaka';
$description = 'Grozex is a Dhaka IT company offering custom software, SaaS development, APIs, SEO, project management tools and websites.';
$path = '/';
$services = require __DIR__ . '/includes/services.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero wrap">
  <div>
    <h1>We help your business grow.</h1>
    <p class="tagline">We plan it. We build it.</p>
  </div>
  <div class="hero-side">
    <p>Software, SaaS, APIs, SEO and project management tools from one team in Dhaka.</p>
    <a class="button" href="#contact">Start a project</a>
    <a class="button ghost" href="/work/">See our products</a>
  </div>
</section>

<section class="wrap stats" aria-label="Grozex in numbers">
  <p><strong>8</strong> service areas</p>
  <p><strong>20</strong> endpoints in Transcript API</p>
  <p><strong>12</strong> platforms it covers</p>
  <p><strong>15</strong> APIs in SoldComps</p>
</section>

<section class="wrap section">
  <h2>What we do</h2>
  <ul class="cards">
<?php foreach ($services as $id => [$name, $text]): ?>
    <li><h3><a href="/services/#<?= $id ?>"><?= e($name) ?></a></h3><p><?= e($text) ?></p></li>
<?php endforeach ?>
  </ul>
</section>

<section class="wrap section">
  <h2>Our own products</h2>
  <ul class="cards products">
    <li><p class="tag">Live</p><h3><a href="/work/transcript-api/">Transcript API</a></h3><p>Transcripts from YouTube, TikTok, Instagram, podcasts and more through one API.</p></li>
    <li><p class="tag">Live</p><h3><a href="https://soldcomps.co/">SoldComps</a></h3><p>What items actually sold for on eBay, as an API.</p></li>
    <li><p class="tag soon">In development</p><h3>Job API</h3><p>Job listings from major job platforms through one API.</p></li>
    <li><p class="tag soon">Planned for 2027</p><h3>Scraveo</h3><p>One account for hundreds of data APIs. Pay only for successful requests.</p></li>
  </ul>
</section>

<section class="wrap section">
  <h2>From web page to clean data</h2>
  <p class="lead">An example of what our data APIs do.</p>
<div class="demo" aria-label="Example: a web page turned into a data record">
  <div class="demo-tabs" role="tablist" aria-label="Example source" hidden>
    <button role="tab" id="t-video" aria-controls="p-video" aria-selected="true">Video</button>
    <button role="tab" id="t-sale" aria-controls="p-sale" aria-selected="false" tabindex="-1">Sold listing</button>
  </div>

  <div class="demo-panel" id="p-video">
    <div class="source">
      <div class="thumb" aria-hidden="true"><svg viewBox="0 0 160 90"><path d="M0 62c20-10 34-10 54 0s34 10 54 0 34-10 52-1v29H0z" fill="#fff" opacity=".35"/><path d="M0 73c20-10 34-10 54 0s34 10 54 0 34-10 52-1v18H0z" fill="#fff" opacity=".55"/><circle cx="118" cy="26" r="11" fill="#fff" opacity=".9"/></svg><mark data-f="c">4:12</mark></div>
      <p class="source-title"><mark data-f="a">Why the tide comes in twice a day</mark></p>
      <p class="source-meta"><mark data-f="b">Harbour Notes</mark><span>Subscribe</span></p>
      <p class="source-body"><mark data-f="d">Stand on any beach for a day and the sea will visit you twice.</mark> The moon explains only one of those visits.</p>
    </div>
    <pre class="record"><code>{
  "title": <mark data-f="a">"Why the tide comes in twice a day"</mark>,
  "author": <mark data-f="b">"Harbour Notes"</mark>,
  "length_seconds": <mark data-f="c">252</mark>,
  "transcript": [
    {
      "text": <mark data-f="d">"Stand on any beach for a day</mark>
              <mark data-f="d">and the sea will visit you twice."</mark>,
      "start": 0.4,
      "duration": 4.1
    }
  ]
}</code></pre>
  </div>

  <div class="demo-panel" id="p-sale" hidden>
    <div class="source">
      <div class="thumb sale" aria-hidden="true"><svg viewBox="0 0 160 90"><rect x="42" y="27" width="76" height="46" rx="6" fill="#fff" opacity=".85"/><rect x="66" y="19" width="26" height="10" rx="3" fill="#fff" opacity=".85"/><circle cx="80" cy="50" r="16" fill="#15251f"/><circle cx="80" cy="50" r="9" fill="#fff" opacity=".4"/></svg></div>
      <p class="source-title"><mark data-f="a">35mm rangefinder camera, tested</mark></p>
      <p class="source-price"><mark data-f="b">$184.00</mark></p>
      <p class="source-body">Condition: <mark data-f="c">Used</mark></p>
      <p class="source-body">Sold <mark data-f="d">12 December 2026</mark></p>
    </div>
    <pre class="record"><code>{
  "title": <mark data-f="a">"35mm rangefinder camera, tested"</mark>,
  "price": <mark data-f="b">184.00</mark>,
  "currency": "USD",
  "condition": <mark data-f="c">"Used"</mark>,
  "sold_date": <mark data-f="d">"2026-12-12"</mark>
}</code></pre>
  </div>
  <p class="demo-note">Invented example. Each colour marks the same field on the page and in the record.</p>
</div>

</section>

<section class="wrap section">
  <h2>Who we work with</h2>
  <ul class="chips">
    <li>Startups</li><li>Small and medium businesses</li><li>Schools and colleges</li><li>Universities</li><li>Government and public bodies</li><li>E-commerce sellers</li><li>Developers</li><li>Agencies</li>
  </ul>
</section>

<section class="wrap section">
  <h2>How a project runs</h2>
  <?php require __DIR__ . '/includes/steps.php' ?>
</section>

<section class="wrap section split">
  <h2>Why Grozex</h2>
  <div class="prose">
    <p>We run our own API products, so we know the problems yours will face: billing, failed requests, support and search traffic.</p>
    <ul>
      <li>You deal with the people who build your project.</li>
      <li>You see real output before the full build starts.</li>
      <li>We tell you when an idea or a data source won’t work.</li>
    </ul>
    <p><a href="/about/">More about us</a></p>
  </div>
</section>

<section class="wrap section split">
  <h2>Common questions</h2>
  <div class="faq">
    <details><summary>Do you work with clients outside Bangladesh?</summary><p>Yes. Our own products are built for customers in many countries, and we take client work both locally and abroad.</p></details>
    <details><summary>How much does a project cost?</summary><p>It depends on the scope. Tell us what you need and we will agree the price with you before work starts.</p></details>
    <details><summary>How long does it take?</summary><p>That also depends on the scope. We give you a timeline together with the price.</p></details>
    <details><summary>Do you help after launch?</summary><p>Yes. We fix problems and make improvements after your product is live.</p></details>
  </div>
</section>

<section class="contact-band" id="contact">
  <div class="wrap split">
    <div>
      <h2>Tell us what you need</h2>
      <p>A few sentences are enough. We’ll reply by email with questions or a proposed scope.</p>
      <p><strong>Office</strong><br><?= e(ADDRESS) ?></p>
    </div>
    <?php require __DIR__ . '/includes/contact-form.php' ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
