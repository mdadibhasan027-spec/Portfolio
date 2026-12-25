<?php
$title = 'Grozex: data APIs and SaaS development';
$description = 'Grozex builds custom data APIs, scrapers and complete SaaS products, from the first endpoint to billing, dashboard and docs.';
$path = '/';
require __DIR__ . '/includes/header.php';
?>
<section class="hero wrap">
  <h1>We build data APIs and the products around them.</h1>
  <div class="hero-side">
    <p>Public web pages in, clean records out. Then the accounts, billing, dashboard and docs that turn those records into something you can sell.</p>
    <a class="button" href="#contact">Tell us what you need</a>
  </div>
</section>

<section class="demo wrap" aria-label="Example: a web page turned into a data record">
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
</section>

<section class="proof wrap">
  <p>Our own <a href="/work/transcript-api/">Transcript API</a> does this in production, with 20 endpoints across 12 platforms.</p>
</section>

<section class="wrap section">
  <h2>What we do</h2>
  <ul class="rows">
    <li><h3><a href="/services/#data">Custom data APIs and scrapers</a></h3><p>Structured data from the public sources you need, delivered through an API your team can rely on.</p></li>
    <li><h3><a href="/services/#saas">API and SaaS development</a></h3><p>Accounts, API keys, usage billing, dashboard and docs, built around your data or idea.</p></li>
    <li><h3><a href="/services/#sites">Product websites and technical SEO</a></h3><p>The marketing site, landing pages and documentation that help buyers find and understand the product.</p></li>
  </ul>
</section>

<section class="wrap section">
  <h2>Selected work</h2>
  <article class="feature">
    <a class="shot" href="/work/transcript-api/"><img src="/assets/img/transcript-api-home.webp" width="1374" height="860" alt="Transcript API home page with a sample request and its JSON response"></a>
    <div>
      <h3>Transcript API</h3>
      <p>One API for transcripts from YouTube, TikTok, Instagram, podcasts and more. We designed, built and run the whole product.</p>
      <p><a href="/work/transcript-api/">Read the case study</a></p>
    </div>
  </article>
  <p class="more">We also built SoldComps, an API for eBay sold prices, and are now building Scraveo, one account for hundreds of data APIs. <a href="/work/">See all work</a></p>
</section>

<section class="wrap section">
  <h2>How a project runs</h2>
  <?php require __DIR__ . '/includes/steps.php' ?>
</section>

<section class="wrap section split">
  <h2>You deal with the people who build it</h2>
  <div class="prose">
    <p>Grozex is a three-person team in Dhaka, led by Najmus Sakib Adib. We run our own API products, so we have already met the problems yours will face: changing sources, metered billing, failed requests and support.</p>
    <p><a href="/about/">More about us</a></p>
  </div>
</section>

<section class="contact-band" id="contact">
  <div class="wrap split">
    <div>
      <h2>Tell us what you need</h2>
      <p>A few sentences are enough. We’ll reply by email with questions or a proposed scope.</p>
    </div>
    <?php require __DIR__ . '/includes/contact-form.php' ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
