<?php
http_response_code(404);
$title = 'Page not found';
$description = 'This page does not exist on grozex.com.';
$path = '/404';
$noindex = true;
require __DIR__ . '/includes/header.php';
?>
<div class="wrap page-head">
  <h1>Page not found</h1>
  <p>The address may be mistyped, or the page has moved.</p>
  <p><a href="/">Go to the home page</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php';
