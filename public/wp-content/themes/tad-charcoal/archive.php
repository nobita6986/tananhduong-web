<?php
if (!defined('ABSPATH')) exit;
get_header();

$archive_heading = 'Tin tức & Kiến thức';
if (is_category() || is_tag() || is_tax()) {
    $archive_heading = single_term_title('', false) ?: $archive_heading;
} elseif (is_archive()) {
    $archive_heading = wp_strip_all_tags(get_the_archive_title()) ?: $archive_heading;
}
?>
<main class="wp-page-shell" id="top">
  <nav class="wp-breadcrumb" aria-label="Đường dẫn">
    <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
    <span>/</span>
    <span><?php echo esc_html($archive_heading); ?></span>
  </nav>

  <div class="news-head" style="margin-bottom:24px">
    <div>
      <p class="news-eyebrow">TÂN ÁNH DƯƠNG</p>
      <h1><?php echo esc_html($archive_heading); ?></h1>
    </div>
  </div>

  <?php if (have_posts()): ?>
    <div class="news-grid">
      <?php while (have_posts()): the_post();
          $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: tad_asset_url('images/placeholders/khumui-1.jpg');
      ?>
        <a class="news-card" href="<?php the_permalink(); ?>">
          <div class="news-thumb">
            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" decoding="async">
          </div>
          <div class="news-body">
            <div class="news-meta">
              <span><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
            </div>
            <h2 class="news-title"><?php the_title(); ?></h2>
            <p class="news-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 26, '…')); ?></p>
            <span class="news-more">Đọc chi tiết ↗</span>
          </div>
        </a>
      <?php endwhile; ?>
    </div>

    <div class="wp-pagination">
      <?php echo paginate_links(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
    </div>
  <?php else: ?>
    <p>Chưa có bài viết nào trong chuyên mục này.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
