<?php
$title = 'Privacy policy';
$description = 'What grozex.com collects, why, and how to have it deleted.';
$path = '/privacy/';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap page-head">
  <h1>Privacy policy</h1>
  <p>Last updated 26 December 2026. This policy covers grozex.com. Our products have their own policies.</p>
</div>
<div class="wrap service">
  <h2>In short</h2>
  <div class="prose">
    <p>We collect what you type into the contact form and use it to answer you. This site sets no cookies and has no advertising or analytics.</p>
    <h3>What we collect</h3>
    <p>The contact form asks for your name, email address, company (optional) and message. Like most websites, our hosting provider may also log technical details such as IP addresses to keep the site secure.</p>
    <h3>How we use it</h3>
    <p>We use your details to reply to your enquiry and, if you become a client, to work with you. We don’t sell them or add you to a mailing list.</p>
    <h3>Who else handles it</h3>
    <p>Our hosting and email providers process this information for us so the site and our email can work.</p>
    <h3>How long we keep it</h3>
    <p>We keep enquiries for as long as we need them to deal with your request and meet our legal obligations.</p>
    <h3>Your choices</h3>
    <p>To see, correct or delete the information we hold about you, email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>.</p>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';
