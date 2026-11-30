<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="wp-page-shell" id="top">
  <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <nav class="wp-breadcrumb" aria-label="Đường dẫn">
      <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
      <span>/</span>
      <span><?php the_title(); ?></span>
    </nav>
    <article class="wp-article">
      <h1 class="wp-article-title"><?php the_title(); ?></h1>
      <div class="wp-article-content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
