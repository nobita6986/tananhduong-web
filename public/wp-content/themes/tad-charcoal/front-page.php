<?php
if (!defined('ABSPATH')) exit;
get_header();

$brand_name    = tad_opt('brand_name', 'TÂN ÁNH DƯƠNG');
$phone_raw     = preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938'));
$phone_display = tad_opt('phone_display', '0948.381.938');
$zalo_url      = tad_opt('zalo_url', 'https://zalo.me/' . $phone_raw);
$company_photo = tad_company_photo_url();

$about_eyebrow = tad_opt('about_eyebrow', 'NHÀ CUNG CẤP THAN HOẠT TÍNH & VẬT LIỆU LỌC');
$about_title   = tad_opt('about_title', 'CTCP TMDV & XNK Tân Ánh Dương');
$about_lead    = tad_opt('about_lead', 'Đồng hành cùng nguồn nước sạch và không gian sống trong lành.');
$about_desc    = tad_opt('about_desc', 'Tân Ánh Dương chuyên cung cấp than hoạt tính tre, than hoạt tính gáo dừa lọc nước, gối & đệm than hoạt tính bảo vệ sức khỏe, hệ thống lọc nước đầu nguồn RO và đá thạch anh vụn với chất lượng kiểm định rõ ràng, nguồn hàng ổn định toàn quốc.');
$services      = array_filter([
    tad_opt('about_service_1', 'Nguồn nguyên liệu than tre & gáo dừa tự nhiên, kiểm định rõ ràng'),
    tad_opt('about_service_2', 'Tư vấn chọn đúng cỡ hạt, đúng vật liệu cho từng nhu cầu lọc & khử mùi'),
    tad_opt('about_service_3', 'Sẵn kho số lượng lớn, báo giá minh bạch cho khách lẻ và đại lý 63 tỉnh'),
]);

$news_query = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'ignore_sticky_posts' => true,
]);
?>

<main class="experience" id="top" aria-labelledby="site-title">
  <h1 class="sr-only" id="site-title"><?php echo esc_html($brand_name); ?> — Than Hoạt Tính, Vật Liệu Lọc Nước &amp; Sản Phẩm Sức Khỏe</h1>

  <!-- 1. Signature 3-Slice Rotating Circular Hero Wheel -->
  <section class="stage" aria-label="Ba góc nhìn của sản phẩm đang chọn">
    <div class="circle-shell" id="circle-shell">
      <div class="circle-outline" aria-hidden="true"></div>
      <div class="property-wheel" id="wheel"></div>
      <div class="wheel-labels">
        <button class="curved-room-label" type="button" data-rim-room="2"><span class="curved-room-text" data-room-label="2" aria-hidden="true">TÂN ÁNH DƯƠNG</span></button>
        <button class="curved-room-label" type="button" data-rim-room="0"><span class="curved-room-text" data-room-label="0" aria-hidden="true">CHÍNH HÃNG</span></button>
      </div>
      <button class="price-hub" id="price-hub" type="button" aria-label="Xem chi tiết sản phẩm đang chọn">
        <span class="hub-content">
          <span class="hub-label">BÁO GIÁ</span>
          <span class="hub-price"><strong id="hub-value">Liên hệ</strong><small id="hub-unit">báo giá</small></span>
          <span class="hub-link">Xem chi tiết <span aria-hidden="true">↗</span></span>
        </span>
      </button>
    </div>
  </section>

  <!-- 2. Active Product Overview + Quick Finder & Contact Asides -->
  <div class="property-overview">
    <div class="stage-arrows" aria-label="Chuyển sản phẩm trên vòng xoay">
      <button class="stage-nav stage-prev" id="stage-prev" type="button" aria-label="Quay về sản phẩm trước">
        <span class="stage-nav-icon" aria-hidden="true">←</span>
        <span class="stage-nav-text">Trước</span>
      </button>
      <button class="stage-nav stage-next" id="stage-next" type="button" aria-label="Chuyển sang sản phẩm tiếp theo">
        <span class="stage-nav-text">Tiếp</span>
        <span class="stage-nav-icon" aria-hidden="true">→</span>
      </button>
    </div>
    <section class="details" id="details" aria-label="Thông tin sản phẩm đang chọn" aria-live="polite" aria-atomic="true">
      <button class="center-room-label" id="center-room-label" type="button" aria-label="Mở ảnh sản phẩm"><span data-room-label="1">TÂN ÁNH DƯƠNG</span></button>
      <div class="eyebrow" id="category">THAN HOẠT TÍNH</div>
      <h2 class="property-title" id="property-name">Sản phẩm Tân Ánh Dương</h2>
      <p class="description" id="description"></p>
      <div class="details-info-box">
        <div class="property-meta" id="property-meta"></div>
        <div class="property-tags" id="tags"></div>
        <div class="details-cta-row">
          <a class="details-secondary-btn" href="tel:<?php echo esc_attr($phone_raw); ?>">📞 Gọi <?php echo esc_html($phone_display); ?></a>
          <button class="detail-link" id="open-details" type="button"><span class="detail-link-content">Xem chi tiết sản phẩm <span aria-hidden="true">↗</span></span></button>
          <a class="details-secondary-btn" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer">💬 Nhắn Zalo ↗</a>
        </div>
      </div>
    </section>

    <aside class="overview-aside home-finder quick-contact home-finder-card" aria-labelledby="home-finder-title">
      <div class="quick-contact-heading">
        <img class="quick-contact-icon" src="<?php echo esc_url(tad_asset_url('images/icons/eco-finder.svg')); ?>" alt="" width="40" height="40">
        <div>
          <h2 id="home-finder-title">Khám phá sản phẩm</h2>
          <p>Than hoạt tính, lọc nước &amp; sức khỏe</p>
        </div>
      </div>
      <div class="quick-contact-actions">
        <a class="quick-call" href="#san-pham">Danh mục ↗</a>
        <button class="quick-message saved-trigger-btn" id="open-saved-btn" type="button" aria-label="Xem danh sách sản phẩm đã lưu">
          <span class="saved-heart" aria-hidden="true">♥</span>
          <span>Đã lưu (<b id="saved-count">0</b>)</span>
        </button>
      </div>
    </aside>

    <aside class="overview-aside quick-contact" aria-labelledby="quick-contact-title">
      <div class="quick-contact-heading">
        <img class="quick-contact-icon" src="<?php echo esc_url(tad_asset_url('images/icons/chat.svg')); ?>" alt="" width="40" height="40">
        <div>
          <h2 id="quick-contact-title">Cần tư vấn báo giá?</h2>
          <p>Hỗ trợ khách lẻ &amp; đại lý 63 tỉnh</p>
        </div>
      </div>
      <div class="quick-contact-actions">
        <a class="quick-call" href="tel:<?php echo esc_attr($phone_raw); ?>" aria-label="Gọi ngay <?php echo esc_attr($phone_display); ?>">
          <img src="<?php echo esc_url(tad_asset_url('images/icons/phone-white.svg')); ?>" alt="" width="24" height="24">Gọi ngay
        </a>
        <a class="quick-message" href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="Nhắn Zalo tư vấn">
          <img src="<?php echo esc_url(tad_asset_url('images/icons/message.svg')); ?>" alt="" width="24" height="24">Nhắn Zalo
        </a>
      </div>
    </aside>
  </div>

  <!-- 3. Interactive Product Showcase Carousel with Category Filters -->
  <section class="listing-section" id="san-pham" aria-label="Danh mục sản phẩm">
    <span class="listing-counter" id="counter" aria-live="polite" hidden>TRANG 01 / 01</span>

    <div class="category-filters" id="category-filters" aria-label="Danh mục sản phẩm"></div>

    <div class="carousel">
      <button class="arrow-button" id="previous" type="button" aria-label="Trang sản phẩm trước">
        <img class="icon" src="<?php echo esc_url(tad_asset_url('images/icons/chevron-left.svg')); ?>" alt="" width="17" height="17">
      </button>
      <div class="listing-track" id="listing-track" aria-label="Danh sách sản phẩm"></div>
      <button class="arrow-button" id="next" type="button" aria-label="Trang sản phẩm tiếp theo">
        <img class="icon" src="<?php echo esc_url(tad_asset_url('images/icons/chevron-right.svg')); ?>" alt="" width="17" height="17">
      </button>
    </div>
    <div class="pager" id="pager" aria-label="Chọn trang sản phẩm"></div>
  </section>

  <!-- 4. News & Knowledge Articles (Powered by WordPress Posts) -->
  <?php if ($news_query->have_posts()): ?>
    <section class="news-section" id="tin-tuc" aria-labelledby="news-heading">
      <div class="news-inner">
        <div class="news-head">
          <div>
            <h2 id="news-heading">Tin tức &amp; Kiến thức than hoạt tính</h2>
          </div>
          <?php
          $news_cat = get_category_by_slug('tin-tuc-kien-thuc');
          if (!$news_cat || (int) $news_cat->count === 0) {
              $top_cats = array_values(get_categories([
                  'hide_empty' => true,
                  'orderby'    => 'count',
                  'order'      => 'DESC',
                  'number'     => 1,
              ]));
              $news_cat = $top_cats[0] ?? null;
          }
          if ($news_cat && !is_wp_error($news_cat)): ?>
            <a class="news-all-link" href="<?php echo esc_url(get_category_link($news_cat->term_id)); ?>">Xem tất cả bài viết ↗</a>
          <?php endif; ?>
        </div>

        <div class="news-grid">
          <?php
          $fallback_thumbs = [
              tad_asset_url('images/placeholders/khumui-1.jpg'),
              tad_asset_url('images/placeholders/ro-daunguon-1.jpg'),
              tad_asset_url('images/placeholders/goi-1.jpg'),
              tad_asset_url('images/placeholders/loc-gaodua-1.jpg'),
              tad_asset_url('images/placeholders/thachanh-1.jpg'),
              tad_asset_url('images/placeholders/thannuong-1.jpg'),
          ];
          $ni = 0;
          while ($news_query->have_posts()): $news_query->the_post();
              $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: $fallback_thumbs[$ni % count($fallback_thumbs)];
              $cats = get_the_category();
              $cat_label = !empty($cats) ? $cats[0]->name : 'Tin tức';
              $ni++;
          ?>
            <a class="news-card" href="<?php the_permalink(); ?>">
              <div class="news-thumb">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" decoding="async">
              </div>
              <div class="news-body">
                <div class="news-meta">
                  <span class="news-cat"><?php echo esc_html($cat_label); ?></span>
                  <span><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                </div>
                <h3 class="news-title"><?php the_title(); ?></h3>
                <p class="news-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24, '…')); ?></p>
                <span class="news-more">Đọc chi tiết ↗</span>
              </div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- 5. Company About + Inquiry Form -->
  <div class="agent-contact-section">
    <section class="agent-section" id="gioi-thieu" aria-labelledby="agent-name">
      <div class="agent-photo">
        <img src="<?php echo esc_url($company_photo); ?>" alt="<?php echo esc_attr($about_title); ?>" width="1024" height="1280" loading="lazy" decoding="async">
      </div>
      <div class="agent-content">
        <p class="agent-eyebrow"><?php echo esc_html($about_eyebrow); ?></p>
        <h2 id="agent-name"><?php echo esc_html($about_title); ?></h2>
        <p class="agent-lead"><?php echo esc_html($about_lead); ?></p>
        <p class="agent-description"><?php echo esc_html($about_desc); ?></p>
        <ul class="agent-services">
          <?php foreach ($services as $svc): ?>
            <li><?php echo esc_html($svc); ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="agent-cta" href="#san-pham"><span>Khám phá sản phẩm</span> <span aria-hidden="true">↗</span></a>
      </div>
    </section>

    <section class="contact-section" id="lien-he" aria-labelledby="contact-title">
      <div class="contact-heading">
        <p class="agent-eyebrow">KẾT NỐI CÙNG <?php echo esc_html($brand_name); ?></p>
        <h2 id="contact-title">Nhận tư vấn &amp; báo giá nhanh.</h2>
        <p>Để lại thông tin nhu cầu, đội ngũ kỹ thuật Tân Ánh Dương sẽ liên hệ tư vấn loại than &amp; quy cách tối ưu nhất.</p>
      </div>

      <form class="contact-form" id="contact-form" aria-labelledby="contact-title">
        <div class="contact-fields">
          <label>Họ và tên <span aria-hidden="true">*</span>
            <input name="name" autocomplete="name" placeholder="Tên của bạn" required maxlength="80">
          </label>
          <label>Số điện thoại <span aria-hidden="true">*</span>
            <input name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="Số điện thoại / Zalo" required pattern="[+0-9 ()\-]{9,20}" maxlength="20" title="Nhập số điện thoại từ 9 đến 20 ký tự.">
          </label>
          <label>Khu vực
            <select name="city">
              <option value="">Chọn khu vực</option>
              <option>Hà Nội</option>
              <option>TP. Hồ Chí Minh</option>
              <option>Đà Nẵng</option>
              <option>Miền Bắc</option>
              <option>Miền Trung</option>
              <option>Miền Nam</option>
            </select>
          </label>
          <label>Sản phẩm quan tâm
            <select name="need">
              <option>Than hoạt tính lọc nước</option>
              <option>Than hoạt tính tre khử mùi</option>
              <option>Gối &amp; Đệm than hoạt tính</option>
              <option>Hệ thống lọc nước đầu nguồn / RO</option>
              <option>Than nướng không khói</option>
              <option>Đá thạch anh vụn &amp; vật liệu lọc</option>
              <option>Báo giá sỉ / Đại lý</option>
            </select>
          </label>
        </div>
        <label class="contact-message">Lời nhắn
          <textarea name="message" rows="3" maxlength="1500" placeholder="Số lượng dự kiến, mục đích sử dụng (lọc nước, khử mùi, gia đình hay đại lý)…"></textarea>
        </label>
        <div class="contact-submit-row">
          <p>Thông tin gửi trực tiếp về bộ phận tư vấn Tân Ánh Dương.</p>
          <button class="contact-submit" type="submit">Gửi yêu cầu tư vấn <span aria-hidden="true">↗</span></button>
        </div>
        <p class="contact-status" data-contact-status role="status" hidden></p>
      </form>

      <a class="contact-phone" href="tel:<?php echo esc_attr($phone_raw); ?>">
        <span>Bạn cần trao đổi gấp?</span> <strong><span><?php echo esc_html($phone_display); ?></span> ↗</strong>
      </a>
    </section>
  </div>
</main>

<!-- 6. Morphing Product Detail Modal (<dialog>) -->
<dialog class="property-dialog" id="property-dialog" aria-labelledby="modal-name" tabindex="-1">
  <div class="hub-loading dialog-center-loading" aria-hidden="true"><span></span><span></span><span></span></div>
  <div class="dialog-surface">
    <div class="dialog-price-preview" aria-hidden="true">
      <span class="hub-label">BÁO GIÁ</span>
      <span class="hub-price"><strong id="morph-price"></strong><small id="morph-unit"></small></span>
      <span class="hub-link">Xem chi tiết <span aria-hidden="true">↗</span></span>
    </div>
    <button class="dialog-close" id="close-dialog" type="button" aria-label="Đóng chi tiết sản phẩm">×</button>
    <div class="dialog-layout">
      <div class="dialog-gallery">
        <div class="dialog-photo">
          <img id="modal-image" alt="">
          <span id="modal-room"></span>
          <button class="photo-arrow photo-prev" type="button" id="photo-prev" aria-label="Ảnh trước">‹</button>
          <button class="photo-arrow photo-next" type="button" id="photo-next" aria-label="Ảnh tiếp theo">›</button>
        </div>
        <div class="room-thumbnails" id="room-thumbnails" aria-label="Chọn góc nhìn sản phẩm"></div>
      </div>

      <article class="detail-panel">
        <div class="detail-kicker" id="modal-category"></div>
        <h2 id="modal-name"></h2>
        <div class="detail-tabs" role="tablist" aria-label="Chi tiết sản phẩm">
          <button id="tab-information" type="button" role="tab" aria-selected="true" aria-controls="panel-information" data-detail-tab="information">Thông số</button>
          <button id="tab-map" type="button" role="tab" aria-selected="false" aria-controls="panel-map" tabindex="-1" data-detail-tab="map">Kho &amp; Bản đồ</button>
          <button id="tab-contact" type="button" role="tab" aria-selected="false" aria-controls="panel-contact" tabindex="-1" data-detail-tab="contact">Nhận báo giá</button>
        </div>

        <div class="detail-tab-panel" id="panel-information" role="tabpanel" aria-labelledby="tab-information" tabindex="0">
          <p class="detail-copy" id="modal-description"></p>
          <div class="detail-facts" id="modal-facts"></div>
          <section class="detail-section">
            <h3>Ưu điểm nổi bật</h3>
            <ul class="feature-list" id="modal-features"></ul>
          </section>
          <div class="detail-bottom">
            <div>
              <span class="detail-price-label">Giá tham khảo</span>
              <div class="detail-price" id="modal-price"></div>
            </div>
            <button class="save-button" id="save-property" type="button" aria-pressed="false">
              <span aria-hidden="true">♡</span> Lưu quan tâm
            </button>
          </div>
          <a class="detail-share-link" id="modal-permalink" href="#">Mở trang chi tiết sản phẩm ↗</a>
          <p class="listing-disclaimer">Sản phẩm có giá ưu đãi riêng theo quy cách đóng gói và số lượng đại lý. Vui lòng liên hệ để nhận báo giá tốt nhất.</p>
        </div>

        <div class="detail-tab-panel" id="panel-map" role="tabpanel" aria-labelledby="tab-map" tabindex="0" hidden>
          <div class="map-heading">
            <h3>Kho hàng &amp; Khu vực phân phối</h3>
            <p id="modal-map-location"></p>
          </div>
          <div class="property-map">
            <iframe id="modal-map" title="Bản đồ vị trí Tân Ánh Dương" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
          <a class="map-external" id="modal-map-link" href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer">Mở trên Google Maps <span aria-hidden="true">↗</span></a>
          <p class="map-note">Tân Ánh Dương hỗ trợ giao hàng nhanh toàn quốc 63 tỉnh thành. Liên hệ hotline để kiểm tra tồn kho và chi phí vận chuyển.</p>
        </div>

        <div class="detail-tab-panel" id="panel-contact" role="tabpanel" aria-labelledby="tab-contact" tabindex="0" hidden>
          <div class="modal-advisor">
            <span class="modal-advisor-avatar">
              <img src="<?php echo esc_url($company_photo); ?>" alt="<?php echo esc_attr($brand_name); ?>" width="160" height="160" loading="lazy" decoding="async">
            </span>
            <div>
              <span>TƯ VẤN KỸ THUẬT &amp; BÁO GIÁ</span>
              <h3><?php echo esc_html($brand_name); ?></h3>
              <a href="tel:<?php echo esc_attr($phone_raw); ?>"><?php echo esc_html($phone_display); ?> ↗</a>
            </div>
            <a class="advisor-call" href="tel:<?php echo esc_attr($phone_raw); ?>">Gọi ngay <span aria-hidden="true">↗</span></a>
          </div>
          <p class="modal-contact-intro">Bạn quan tâm sản phẩm này? Để lại số điện thoại để Tân Ánh Dương báo giá và tư vấn quy cách phù hợp.</p>
          <form class="contact-form modal-contact-form" id="modal-contact-form" aria-label="Gửi yêu cầu báo giá sản phẩm">
            <input type="hidden" name="property">
            <input type="hidden" name="city" value="">
            <input type="hidden" name="need" value="Tư vấn báo giá sản phẩm">
            <div class="contact-fields">
              <label>Họ và tên <input name="name" autocomplete="name" placeholder="Tên của bạn" required maxlength="80"></label>
              <label>Số điện thoại <input name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="Số điện thoại / Zalo" required pattern="[+0-9 ()\-]{9,20}" maxlength="20"></label>
            </div>
            <label class="contact-message">Lời nhắn
              <textarea name="message" rows="3" maxlength="1500" placeholder="Số lượng cần đặt, quy cách hoặc địa chỉ nhận hàng…"></textarea>
            </label>
            <button class="contact-submit" type="submit">Gửi yêu cầu báo giá <span aria-hidden="true">↗</span></button>
            <p class="contact-status" data-contact-status role="status" hidden></p>
          </form>
        </div>
      </article>
    </div>
  </div>
</dialog>

<?php get_footer(); ?>
