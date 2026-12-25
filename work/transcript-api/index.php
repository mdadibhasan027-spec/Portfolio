<?php
$title = 'Transcript API case study';
$description = 'How Grozex built Transcript API: 20 endpoints across 12 platforms, with usage billing, a dashboard, docs and an MCP server.';
$path = '/work/transcript-api/';
require __DIR__ . '/../../includes/header.php';
?>
<div class="wrap page-head">
  <h1>Transcript API</h1>
  <p>One API for transcripts from 12 video, social and audio platforms.</p>
</div>

<div class="wrap"><img class="wide" src="/assets/img/transcript-api-home.webp" width="1374" height="860" alt="Transcript API home page with a sample request and its JSON response"></div>

<section class="wrap service">
  <h2>The problem</h2>
  <div class="prose">
    <p>Developers who want the words from a video or podcast face a different method on every platform. Each integration has its own format, its own failures and its own upkeep.</p>
  </div>
</section>

<section class="wrap service">
  <h2>What we built</h2>
  <div class="prose">
    <dl>
      <dt>The API</dt><dd>20 endpoints that share one key and one error format. YouTube search, channels and playlists are covered as well as single videos.</dd>
      <dt>Bulk runs</dt><dd>Large jobs run in the background, with progress and results your code can read while they finish.</dd>
      <dt>Billing</dt><dd>One transcript is one billable item, whatever its length. Failed requests are free, and customers can set a spend cap.</dd>
      <dt>Dashboard</dt><dd>Customers create and revoke API keys, and manage their usage and billing.</dd>
      <dt>Docs and website</dt><dd>A full API reference, landing pages for individual endpoints, a pricing calculator and 24 free tools.</dd>
      <dt>MCP server</dt><dd>AI assistants such as Claude and Cursor can fetch transcripts directly.</dd>
    </dl>
  </div>
</section>

<section class="wrap service">
  <h2>One request</h2>
  <div class="prose">
    <p>Send a link, get the text back with timings. This is the request from the public docs, with a shortened response.</p>
    <pre class="record" tabindex="0"><code>curl "https://api.transcriptapi.org/v1/youtube/transcript?video=dQw4w9WgXcQ" \
  -H "X-API-Key: YOUR_API_KEY"

{
  "video_id": "dQw4w9WgXcQ",
  "author": "Rick Astley",
  "length_seconds": 213,
  "language_code": "en",
  "transcript": [ … ],
  "cached": false
}</code></pre>
  </div>
</section>

<div class="wrap"><img class="wide" src="/assets/img/transcript-api-docs.webp" width="1374" height="860" loading="lazy" alt="Transcript API documentation with a sidebar listing every endpoint"></div>

<section class="wrap service">
  <h2>Where it is now</h2>
  <div class="prose">
    <p>Transcript API is live, with public pricing and a public status page. New accounts can try it with 100 free transcripts a month.</p>
    <p><a href="https://transcriptapi.org/">Visit Transcript API</a><br><a href="https://docs.transcriptapi.org/">Read its documentation</a></p>
    <p><a class="button" href="/contact/">Tell us what you need</a></p>
  </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php';
