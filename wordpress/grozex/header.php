<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="gx-header"><div class="gx-wrap">
  <a class="gx-logo" href="<?php echo esc_url(home_url('/')); ?>">Grozex</a>
  <nav aria-label="Main"><?php wp_nav_menu(['theme_location' => 'main', 'container' => false, 'menu_class' => 'gx-menu', 'fallback_cb' => false]); ?></nav>
</div></header>
<main>
