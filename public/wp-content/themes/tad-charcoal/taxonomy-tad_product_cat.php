<?php
if (!defined('ABSPATH')) exit;
get_header();

$term          = get_queried_object();
$term_id       = ($term instanceof WP_Term) ? (int) $term->term_id : 0;
$term_name     = ($term instanceof WP_Term) ? html_entity_decode((string) $term->name, ENT_QUOTES | ENT_HTML5, 'UTF-8') : 'Danh mục sản phẩm';
$term_count    = ($term instanceof WP_Term) ? (int) $term->count : 0;
$term_link_raw = ($term instanceof WP_Term) ? get_term_link($term) : home_url('/#san-pham');
$term_url      = !is_wp_error($term_link_raw) ? set_url_scheme($term_link_raw, 'https') : set_url_scheme(home_url('/#san-pham'), 'https');
$term_desc     = ($term instanceof WP_Term) ? trim(wp_strip_all_tags((string) term_description($term->term_id, 'tad_product_cat'))) : '';
if ($term_desc === '') {
    $term_desc = 'Tổng hợp sản phẩm ' . $term_name . ' chính hãng tại CTCP TMDV & XNK Tân Ánh Dương — sẵn kho số lượng lớn, báo giá sỉ & lẻ, giao hàng toàn quốc.';
}

$phone_raw     = preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938'));
$phone_display = tad_opt('phone_display', '0948.381.938');
$zalo_url      = tad_opt('zalo_url', 'https://zalo.me/' . $phone_raw);

$all_terms = get_terms([
    'taxonomy'   => 'tad_product_cat',
    'hide_empty' => true,
    'orderby'    => 'term_id',
]);
$icon_pin  = tad_asset_url('images/icons/pin.svg');
$icon_map  = [1 => tad_asset_url('images/icons/spec-size.svg'), 2 => tad_asset_url('images/icons/spec-leaf.svg')];
?>

<main class="tad-single-wrap" id="top">
  <!-- 1. Category Hero Band -->
  <section class="tad-single-hero tad-cat-hero">
    <div class="tad-cat-shell">
      <nav class="tad-breadcrumb" aria-label="Đường dẫn">
        <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
        <span aria-hidden="true">/</span>
        <a href="<?php echo esc_url(home_url('/#san-pham')); ?>">Sản phẩm</a>
        <span aria-hidden="true">/</span>
        <span><?php echo esc_html($term_name); ?></span>
      </nav>

      <div class="tad-hero-badge">Danh mục sản phẩm · <?php echo esc_html((string) $term_count); ?> sản phẩm</div>
      <h1 class="tad-single-title"><?php echo esc_html($term_name); ?></h1>
      <p class="tad-cat-sub"><?php echo esc_html($term_desc); ?></p>

      <div class="tad-cat-tools">
        <button type="button" class="tad-copy-btn" id="tad-copy-cat-link" data-url="<?php echo esc_url($term_url); ?>">🔗 Sao chép link danh mục</button>
        <a class="tad-back-home" href="<?php echo esc_url(home_url('/#san-pham')); ?>">← Về trang chủ</a>
      </div>
    </div>
  </section>

  <!-- 2. Category Switcher & Product Grid -->
  <div class="tad-cat-shell">
    <?php if (!is_wp_error($all_terms) && !empty($all_terms)): ?>
      <nav class="category-filters tad-cat-filters" aria-label="Chuyển danh mục sản phẩm">
        <a class="cat-pill" href="<?php echo esc_url(home_url('/#san-pham')); ?>"><span>Tất cả sản phẩm</span></a>
        <?php foreach ($all_terms as $t):
            $tlink = get_term_link($t);
            if (is_wp_error($tlink)) {
                continue;
            }
            $is_cur = ((int) $t->term_id === $term_id);
        ?>
          <a class="cat-pill<?php echo $is_cur ? ' is-active' : ''; ?>" href="<?php echo esc_url(set_url_scheme($tlink, 'https')); ?>"<?php echo $is_cur ? ' aria-current="page"' : ''; ?>>
            <span><?php echo esc_html(html_entity_decode((string) $t->name, ENT_QUOTES | ENT_HTML5, 'UTF-8')); ?></span>
            <span class="cat-count">(<?php echo esc_html((string) (int) $t->count); ?>)</span>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php if (have_posts()): ?>
      <div class="listing-track tad-cat-grid">
        <?php while (have_posts()): the_post();
            $pid = get_the_ID();

            $photos  = [];
            $gallery = get_post_meta($pid, '_tad_gallery', true);
            if (is_array($gallery)) {
                foreach ($gallery as $g) {
                    $src = !empty($g['id']) ? wp_get_attachment_image_url((int) $g['id'], 'medium_large') : ($g['url'] ?? '');
                    if ($src) {
                        $photos[] = set_url_scheme((string) $src, 'https');
                    }
                }
            }
            $thumb = get_the_post_thumbnail_url($pid, 'medium_large');
            if ($thumb) {
                $thumb = set_url_scheme((string) $thumb, 'https');
                if (!in_array($thumb, $photos, true)) {
                    array_unshift($photos, $thumb);
                }
            }
            if (empty($photos)) {
                $photos[] = set_url_scheme(tad_asset_url('images/placeholders/loc-gaodua-1.jpg'), 'https');
            }
            $cover_img = $photos[0];
            $thumbs    = array_slice($photos, 1, 2);

            $location   = trim((string) get_post_meta($pid, '_tad_location', true)) ?: tad_opt('address', 'Hà Nội · Giao toàn quốc');
            $price_val  = trim((string) get_post_meta($pid, '_tad_price_display', true)) ?: 'Liên hệ';
            $price_unit = trim((string) get_post_meta($pid, '_tad_price_unit', true)) ?: 'báo giá';
            $tags_raw   = (string) get_post_meta($pid, '_tad_tags', true);
            $tags       = array_slice(array_values(array_filter(array_map('trim', explode(',', $tags_raw)))), 0, 2);

            $facts = [];
            for ($s = 1; $s <= 2; $s++) {
                $val = trim((string) get_post_meta($pid, "_tad_spec_{$s}", true));
                $lbl = trim((string) get_post_meta($pid, "_tad_spec_{$s}_label", true));
                if ($val !== '') {
                    $facts[] = ['icon' => $icon_map[$s], 'label' => $lbl ?: "Thông số {$s}", 'value' => $val];
                }
            }
        ?>
          <article class="property-card tad-cat-card">
            <a class="card-media" href="<?php the_permalink(); ?>">
              <img class="card-cover" src="<?php echo esc_url($cover_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="640" height="360" loading="lazy" decoding="async">
              <span class="card-type"><?php echo esc_html($term_name); ?></span>
              <span class="card-photo-count"><?php echo esc_html(count($photos) . ' ảnh'); ?></span>
              <?php if (!empty($thumbs)): ?>
                <span class="card-thumbnails" aria-hidden="true">
                  <?php foreach ($thumbs as $tsrc): ?>
                    <img src="<?php echo esc_url($tsrc); ?>" alt="" width="64" height="46" loading="lazy" decoding="async">
                  <?php endforeach; ?>
                </span>
              <?php endif; ?>
            </a>
            <div class="card-body">
              <a class="card-name" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              <span class="card-location">
                <img class="inline-icon" src="<?php echo esc_url($icon_pin); ?>" alt="" width="16" height="16" aria-hidden="true">
                <span><b><?php echo esc_html($location); ?></b></span>
              </span>
              <?php if (!empty($facts)): ?>
                <span class="card-facts">
                  <?php foreach ($facts as $f): ?>
                    <span title="<?php echo esc_attr($f['label']); ?>">
                      <img class="inline-icon" src="<?php echo esc_url($f['icon']); ?>" alt="" width="16" height="16" aria-hidden="true">
                      <span><?php echo esc_html($f['value']); ?></span>
                    </span>
                  <?php endforeach; ?>
                </span>
              <?php endif; ?>
              <?php if (!empty($tags)): ?>
                <span class="card-highlights">
                  <?php foreach ($tags as $tg): ?>
                    <span><?php echo esc_html($tg); ?></span>
                  <?php endforeach; ?>
                </span>
              <?php endif; ?>
              <span class="card-price-row">
                <span>
                  <span class="card-price"><?php echo esc_html($price_val); ?></span>
                  <span class="card-unit-price"><?php echo esc_html($price_unit); ?></span>
                </span>
              </span>
              <span class="card-actions">
                <a class="card-action-btn card-action-overview" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo</a>
                <a class="card-action-btn card-action-detail" href="<?php the_permalink(); ?>">Chi tiết <span aria-hidden="true">↗</span></a>
              </span>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <?php
      $pagination = paginate_links([
          'prev_text' => '‹ Trước',
          'next_text' => 'Sau ›',
      ]);
      if ($pagination): ?>
        <div class="wp-pagination"><?php echo $pagination; ?></div>
      <?php endif; ?>
    <?php else: ?>
      <p class="tad-cat-empty">Chưa có sản phẩm nào trong danh mục này.</p>
    <?php endif; ?>

    <!-- 3. Bottom Conversion Banner -->
    <div class="tad-cat-cta-wrap">
      <div class="tad-single-cta-box">
        <div>
          <strong>Cần tư vấn kỹ thuật hoặc nhận báo giá sỉ / lẻ <?php echo esc_html($term_name); ?>?</strong>
          <p>Đội ngũ Tân Ánh Dương hỗ trợ chọn đúng chủng loại, gửi mẫu &amp; giao hàng toàn quốc.</p>
        </div>
        <div class="tad-single-cta-actions">
          <a class="tad-cta-call" href="tel:<?php echo esc_attr($phone_raw); ?>">Gọi <?php echo esc_html($phone_display); ?></a>
          <a class="tad-cta-zalo" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo ↗</a>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
(function(){
  var copyBtn = document.getElementById('tad-copy-cat-link');
  var toast = document.getElementById('toast');
  if (copyBtn) {
    copyBtn.addEventListener('click', function(){
      var url = copyBtn.dataset.url || window.location.href;
      var done = function(){
        copyBtn.textContent = '✓ Đã sao chép link danh mục!';
        if (toast) {
          toast.textContent = 'Đã sao chép đường dẫn danh mục.';
          toast.hidden = false;
          setTimeout(function(){ toast.hidden = true; }, 2200);
        }
        setTimeout(function(){ copyBtn.textContent = '🔗 Sao chép link danh mục'; }, 2400);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(done);
      } else {
        var inp = document.createElement('input');
        inp.value = url;
        document.body.appendChild(inp);
        inp.select();
        document.execCommand('copy');
        document.body.removeChild(inp);
        done();
      }
    });
  }
})();
</script>

<?php get_footer(); ?>
