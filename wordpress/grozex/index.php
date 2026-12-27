<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
  <?php if (is_page()) : the_content(); else : ?>
    <article class="gx-section"><div class="gx-wrap"><h1><?php the_title(); ?></h1><?php the_content(); ?></div></article>
  <?php endif; ?>
<?php endwhile; ?>
<?php if (!have_posts()) : ?><div class="gx-section"><div class="gx-wrap"><h1>Page not found</h1><p><a href="<?php echo esc_url(home_url('/')); ?>">Go to the home page</a></p></div></div><?php endif; ?>
<?php get_footer(); ?>
