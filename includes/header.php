<?php
// Each page sets $title, $description and $path before including this file.
require_once __DIR__ . '/config.php';
$nav = ['/services/' => 'Services', '/work/' => 'Products', '/about/' => 'About', '/contact/' => 'Contact'];
$full = $path === '/' ? $title : $title . ' | ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex">
<?php else: ?><link rel="canonical" href="<?= SITE_URL . e($path) ?>">
<?php endif ?>
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= SITE_URL . e($path) ?>">
<meta property="og:image" content="<?= SITE_URL ?>/assets/img/share.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/assets/fonts/archivo.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
<?php if ($path === '/'): ?>
<script type="application/ld+json"><?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => SITE_NAME, 'url' => SITE_URL . '/',
  'email' => CONTACT_EMAIL, 'description' => $description,
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'House 8, Road 1, Future Town, Mohammadpur', 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD'],
], JSON_UNESCAPED_SLASHES) ?></script>
<?php endif ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header wrap">
  <a class="logo" href="/">Grozex</a>
  <nav aria-label="Main">
<?php foreach ($nav as $url => $label): ?>
    <a href="<?= $url ?>"<?= str_starts_with($path, $url) ? ' aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach ?>
  </nav>
</header>
<main id="main">
