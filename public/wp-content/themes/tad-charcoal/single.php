<?php
if (!defined('ABSPATH')) exit;
get_header();

$phone_raw     = preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938'));
$phone_display = tad_opt('phone_display', '0948.381.938');
$zalo_url      = tad_opt('zalo_url', 'https://zalo.me/' . $phone_raw);
?>

<main class="tad-single-wrap" id="top">
<?php if (have_posts()): while (have_posts()): the_post();
    $post_id    = get_the_ID();
    $is_product = (get_post_type() === 'tad_product');

    // Category / Taxonomy badge
    $badge_name = $is_product ? 'Sản phẩm' : 'Tin tức & Kiến thức';
    $term_ids   = [];
    if ($is_product) {
        $terms = get_the_terms($post_id, 'tad_product_cat');
        if (!is_wp_error($terms) && !empty($terms)) {
            $badge_name = $terms[0]->name;
            $term_ids   = wp_list_pluck($terms, 'term_id');
        }
    } else {
        $cats = get_the_category();
        if (!empty($cats)) {
            $badge_name = $cats[0]->name;
        }
    }

    // Estimated reading time for articles
    $word_count = str_word_count(wp_strip_all_tags(get_the_content()));
    $read_mins  = max(2, (int) ceil($word_count / 180));

    // Product gallery & specs
    $gallery_items = [];
    $specs         = [];
    $features      = [];
    if ($is_product) {
        $raw_gal = get_post_meta($post_id, '_tad_gallery', true);
        if (is_array($raw_gal)) {
            foreach ($raw_gal as $g) {
                $src = !empty($g['id']) ? wp_get_attachment_image_url((int) $g['id'], 'large') : ($g['url'] ?? '');
                if ($src) {
                    $gallery_items[] = [
                        'src'   => set_url_scheme($src, 'https'),
                        'label' => !empty($g['label']) ? (string) $g['label'] : get_the_title(),
                    ];
                }
            }
        }
        for ($s = 1; $s <= 3; $s++) {
            $val = trim((string) get_post_meta($post_id, "_tad_spec_{$s}", true));
            $lbl = trim((string) get_post_meta($post_id, "_tad_spec_{$s}_label", true));
            if ($val !== '') {
                $specs[] = ['label' => $lbl ?: "Thông số {$s}", 'value' => $val];
            }
        }
        $feat_raw = (string) get_post_meta($post_id, '_tad_features', true);
        $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $feat_raw))));
    }

    $hero_img = get_the_post_thumbnail_url($post_id, 'large');
    if ($hero_img) {
        $hero_img = set_url_scheme($hero_img, 'https');
    } elseif (!empty($gallery_items[0]['src'])) {
        $hero_img = $gallery_items[0]['src'];
    }

    // Sidebar Featured Products (4 items, excluding current if product)
    $sidebar_products = get_posts([
        'post_type'      => 'tad_product',
        'post_status'    => 'publish',
        'posts_per_page' => 4,
        'post__not_in'   => $is_product ? [$post_id] : [],
        'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ]);

    // Active product categories for sidebar
    $product_cats = get_terms([
        'taxonomy'   => 'tad_product_cat',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
    ]);
?>
  <!-- 1. Full-width Soft-Mint Header Band -->
  <section class="tad-single-hero">
    <div class="tad-single-container">
      <nav class="tad-breadcrumb" aria-label="Đường dẫn">
        <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
        <span aria-hidden="true">/</span>
        <?php if ($is_product): ?>
          <a href="<?php echo esc_url(home_url('/#san-pham')); ?>">Sản phẩm</a>
        <?php else: ?>
          <a href="<?php echo esc_url(home_url('/#tin-tuc')); ?>">Tin tức</a>
        <?php endif; ?>
        <span aria-hidden="true">/</span>
        <span><?php the_title(); ?></span>
      </nav>

      <div class="tad-hero-badge"><?php echo esc_html($badge_name); ?></div>
      <h1 class="tad-single-title"><?php the_title(); ?></h1>

      <div class="tad-single-meta">
        <span>📅 Đăng ngày <?php echo esc_html(get_the_date('d/m/Y')); ?></span>
        <?php if ($is_product):
            $loc = trim((string) get_post_meta($post_id, '_tad_location', true)) ?: 'Hà Nội · Giao toàn quốc'; ?>
            <span>📍 <?php echo esc_html($loc); ?></span>
            <span>🏷️ Báo giá sỉ &amp; lẻ toàn quốc</span>
        <?php else: ?>
            <span>⏱️ Khoảng <?php echo esc_html((string) $read_mins); ?> phút đọc</span>
            <span>✍️ Biên tập: Tân Ánh Dương</span>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 2. 2-Column Editorial & Conversion Layout -->
  <div class="tad-single-container tad-single-grid">
    <!-- Left Main Column -->
    <article class="tad-single-main">
      <?php if ($is_product && count($gallery_items) > 1): ?>
        <div class="tad-sp-gallery">
          <div class="tad-sp-stage">
            <img id="tad-sp-main-img" src="<?php echo esc_url($gallery_items[0]['src']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
          </div>
          <div class="tad-sp-thumbs" role="tablist" aria-label="Chọn ảnh sản phẩm">
            <?php foreach ($gallery_items as $gi => $gitem): ?>
              <button type="button" class="tad-sp-thumb<?php echo $gi === 0 ? ' is-active' : ''; ?>" data-src="<?php echo esc_url($gitem['src']); ?>" data-label="<?php echo esc_attr($gitem['label']); ?>">
                <img src="<?php echo esc_url($gitem['src']); ?>" alt="<?php echo esc_attr($gitem['label']); ?>" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php elseif ($hero_img): ?>
        <div class="tad-single-cover">
          <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
        </div>
      <?php endif; ?>

      <?php if ($is_product && (!empty($specs) || !empty($features))): ?>
        <div class="tad-sp-summary-box">
          <?php if (!empty($specs)): ?>
            <div class="tad-sp-specs">
              <?php foreach ($specs as $sp): ?>
                <div class="tad-sp-spec-card">
                  <span><?php echo esc_html($sp['label']); ?></span>
                  <strong><?php echo esc_html($sp['value']); ?></strong>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($features)): ?>
            <div class="tad-sp-highlights">
              <h3>Điểm nổi bật của sản phẩm</h3>
              <ul>
                <?php foreach ($features as $ft): ?>
                  <li><?php echo esc_html($ft); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="tad-article-prose">
        <?php the_content(); ?>
      </div>

      <?php if ($is_product):
          $yt_ids = function_exists('tad_get_product_youtube_ids') ? tad_get_product_youtube_ids($post_id) : [];
          if (!empty($yt_ids)): ?>
            <section class="wp-video-section">
              <h2>Video thực tế sản phẩm</h2>
              <div class="wp-video-grid">
                <?php foreach ($yt_ids as $vid): ?>
                  <div class="wp-video-frame">
                    <iframe src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($vid); ?>" title="Video sản phẩm <?php echo esc_attr(get_the_title()); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  </div>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif;
      endif; ?>

      <!-- Share & Quick Action Strip -->
      <div class="tad-single-share">
        <span class="tad-share-label">Chia sẻ bài viết:</span>
        <button type="button" class="tad-copy-btn" id="tad-copy-link" data-url="<?php echo esc_url(get_permalink()); ?>">🔗 Sao chép liên kết</button>
        <a class="tad-back-home" href="<?php echo esc_url(home_url($is_product ? '/#san-pham' : '/#tin-tuc')); ?>">← Quay lại danh sách</a>
      </div>

      <!-- Bottom Conversion Banner -->
      <div class="tad-single-cta-box">
        <div>
          <strong>Cần tư vấn kỹ thuật hoặc nhận báo giá sỉ / lẻ?</strong>
          <p>Đội ngũ Tân Ánh Dương hỗ trợ chọn đúng chủng loại, gửi mẫu &amp; giao hàng toàn quốc.</p>
        </div>
        <div class="tad-single-cta-actions">
          <a class="tad-cta-call" href="tel:<?php echo esc_attr($phone_raw); ?>">Gọi <?php echo esc_html($phone_display); ?></a>
          <a class="tad-cta-zalo" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo ↗</a>
        </div>
      </div>
    </article>

    <!-- Right Sticky Sidebar -->
    <aside class="tad-single-aside" aria-label="Thông tin hỗ trợ & sản phẩm gợi ý">
      <!-- Card 1: Dark Forest-Emerald Consultation Card -->
      <div class="tad-aside-card tad-aside-contact">
        <span class="tad-aside-kicker">TƯ VẤN &amp; BÁO GIÁ NHANH</span>
        <h3>Liên hệ Tân Ánh Dương</h3>
        <a class="tad-aside-hotline" href="tel:<?php echo esc_attr($phone_raw); ?>">
          <small>Hotline / Zalo mua lẻ</small>
          <strong><?php echo esc_html($phone_display); ?></strong>
        </a>
        <div class="tad-aside-meta">
          <div>Zalo sỉ / Dự án: <a href="https://zalo.me/0942688569" target="_blank" rel="noopener noreferrer"><strong>0942.688.569</strong></a></div>
          <div>Văn phòng: <a href="tel:02436342899"><strong>024 3634 2899</strong></a></div>
          <div>Email: <a href="mailto:ctythanhoattinh@gmail.com"><strong>ctythanhoattinh@gmail.com</strong></a></div>
        </div>
        <div class="tad-aside-btns">
          <a class="tad-abtn-primary" href="tel:<?php echo esc_attr($phone_raw); ?>">Gọi ngay</a>
          <a class="tad-abtn-outline" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo ↗</a>
        </div>
      </div>

      <!-- Card 2: Featured Products -->
      <?php if (!empty($sidebar_products)): ?>
        <div class="tad-aside-card">
          <h3 class="tad-aside-title">Sản phẩm nổi bật</h3>
          <div class="tad-aside-products">
            <?php foreach ($sidebar_products as $sp):
                $sp_img = get_the_post_thumbnail_url($sp->ID, 'medium');
                if ($sp_img) $sp_img = set_url_scheme($sp_img, 'https');
                $sp_terms = get_the_terms($sp->ID, 'tad_product_cat');
                $sp_cat = (!is_wp_error($sp_terms) && !empty($sp_terms)) ? $sp_terms[0]->name : 'Sản phẩm';
            ?>
              <a class="tad-aside-prod" href="<?php echo esc_url(get_permalink($sp->ID)); ?>">
                <?php if ($sp_img): ?>
                  <img src="<?php echo esc_url($sp_img); ?>" alt="<?php echo esc_attr($sp->post_title); ?>" loading="lazy">
                <?php endif; ?>
                <div>
                  <span class="tad-aside-prod-cat"><?php echo esc_html($sp_cat); ?></span>
                  <strong><?php echo esc_html($sp->post_title); ?></strong>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
          <a class="tad-aside-all" href="<?php echo esc_url(home_url('/#san-pham')); ?>">Xem tất cả sản phẩm ↗</a>
        </div>
      <?php endif; ?>

      <!-- Card 3: Product Categories -->
      <?php if (!is_wp_error($product_cats) && !empty($product_cats)): ?>
        <div class="tad-aside-card">
          <h3 class="tad-aside-title">Danh mục chính</h3>
          <div class="tad-aside-cats">
            <?php foreach ($product_cats as $pcat):
                $pcat_link = get_term_link($pcat);
                $pcat_url  = !is_wp_error($pcat_link) ? set_url_scheme($pcat_link, 'https') : home_url('/#san-pham');
            ?>
              <a href="<?php echo esc_url($pcat_url); ?>" target="_blank" rel="noopener noreferrer">
                <span><?php echo esc_html($pcat->name); ?></span>
                <b><?php echo esc_html((string) $pcat->count); ?></b>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </aside>
  </div>

  <!-- 3. Related Posts / Products Grid -->
  <?php
  $related_args = $is_product
      ? [
          'post_type'      => 'tad_product',
          'post_status'    => 'publish',
          'posts_per_page' => 3,
          'post__not_in'   => [$post_id],
          'orderby'        => 'rand',
      ]
      : [
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => 3,
          'post__not_in'   => [$post_id],
          'orderby'        => 'date',
          'order'          => 'DESC',
      ];
  $related_q = new WP_Query($related_args);
  if ($related_q->have_posts()): ?>
    <section class="tad-related-section">
      <div class="tad-single-container">
        <div class="tad-related-head">
          <h2><?php echo $is_product ? 'Sản phẩm khác tại Tân Ánh Dương' : 'Bài viết liên quan'; ?></h2>
          <a href="<?php echo esc_url(home_url($is_product ? '/#san-pham' : '/#tin-tuc')); ?>">Xem thêm ↗</a>
        </div>
        <div class="tad-related-grid">
          <?php while ($related_q->have_posts()): $related_q->the_post();
              $r_img = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
              if ($r_img) $r_img = set_url_scheme($r_img, 'https');
              $r_cat = $is_product ? 'Sản phẩm' : 'Tin tức & Kiến thức';
              if ($is_product) {
                  $rt = get_the_terms(get_the_ID(), 'tad_product_cat');
                  if (!is_wp_error($rt) && !empty($rt)) $r_cat = $rt[0]->name;
              }
          ?>
            <a class="news-card" href="<?php the_permalink(); ?>">
              <?php if ($r_img): ?>
                <div class="news-thumb"><img src="<?php echo esc_url($r_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"></div>
              <?php endif; ?>
              <div class="news-body">
                <div class="news-meta">
                  <span class="news-cat"><?php echo esc_html($r_cat); ?></span>
                  <span><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                </div>
                <h3 class="news-title"><?php the_title(); ?></h3>
                <p class="news-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20, '…')); ?></p>
                <span class="news-more">Xem chi tiết ↗</span>
              </div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

<?php endwhile; endif; ?>
</main>

<script>
(function(){
  var mainImg = document.getElementById('tad-sp-main-img');
  var caption = document.getElementById('tad-sp-caption');
  document.querySelectorAll('.tad-sp-thumb').forEach(function(btn){
    btn.addEventListener('click', function(){
      if (mainImg) mainImg.src = btn.dataset.src || mainImg.src;
      if (caption) caption.textContent = btn.dataset.label || '';
      document.querySelectorAll('.tad-sp-thumb').forEach(function(b){ b.classList.remove('is-active'); });
      btn.classList.add('is-active');
    });
  });
  var copyBtn = document.getElementById('tad-copy-link');
  if (copyBtn) {
    copyBtn.addEventListener('click', function(){
      var url = copyBtn.dataset.url || window.location.href;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function(){
          copyBtn.textContent = '✓ Đã sao chép liên kết!';
          setTimeout(function(){ copyBtn.textContent = '🔗 Sao chép liên kết'; }, 2200);
        });
      }
    });
  }
})();
</script>

<?php get_footer(); ?>
