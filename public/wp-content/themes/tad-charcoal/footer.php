<?php
if (!defined('ABSPATH')) exit;
$brand_name    = tad_opt('brand_name', 'TÂN ÁNH DƯƠNG');
$phone_raw     = preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938'));
$phone_display = tad_opt('phone_display', '0948.381.938');
$is_front      = is_front_page();
$home_prefix   = $is_front ? '' : home_url('/');
?>
  <footer class="site-footer tad-footer-v2">
    <div class="footer-inner">
      <div class="tad-ft-grid">
        <!-- Col 1: Brand Identity + 3 Branches -->
        <div class="tad-ft-col tad-ft-brand-col">
          <div class="tad-ft-logo-row">
            <a class="tad-ft-logo-pill" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($brand_name); ?> — Về đầu trang">
              <img src="<?php echo esc_url(tad_brand_logo_url()); ?>" alt="<?php echo esc_attr($brand_name); ?>" width="140" height="40" decoding="async">
            </a>
            <span class="tad-ft-mst">MST: 0104033225</span>
          </div>
          <p class="tad-ft-company">CÔNG TY CỔ PHẦN THƯƠNG MẠI DỊCH VỤ &amp; XUẤT NHẬP KHẨU TÂN ÁNH DƯƠNG</p>
          <ul class="tad-ft-branches">
            <li>
              <span class="tad-ft-pin" aria-hidden="true">📍</span>
              <span><strong>Trụ sở Hà Nội:</strong> Số 111C, Ngách 299/62, Đ. Hoàng Mai, Tổ 9, P. Tương Mai, TP. Hà Nội</span>
            </li>
            <li>
              <span class="tad-ft-pin" aria-hidden="true">📍</span>
              <span><strong>Chi nhánh Phú Thọ:</strong> Tổ Cao Quang, P. Xuân Hòa, tỉnh Phú Thọ</span>
            </li>
            <li>
              <span class="tad-ft-pin" aria-hidden="true">📍</span>
              <span><strong>Chi nhánh Đà Nẵng:</strong> 194 đường Thăng Long, P. Cẩm Lệ, TP. Đà Nẵng</span>
            </li>
          </ul>
        </div>

        <!-- Col 2: Navigation & Key Categories -->
        <nav class="tad-ft-col tad-ft-nav-col" aria-label="Điều hướng cuối trang">
          <h2 class="tad-ft-heading">Khám phá Tân Ánh Dương</h2>
          <ul class="tad-ft-links">
            <li><a href="<?php echo esc_url($is_front ? '#top' : home_url('/')); ?>">Trang chủ</a></li>
            <li><a href="<?php echo esc_url($home_prefix . '#san-pham'); ?>">Danh mục sản phẩm</a></li>
            <li><a href="<?php echo esc_url($home_prefix . '#tin-tuc'); ?>">Tin tức &amp; Kiến thức</a></li>
            <li><a href="<?php echo esc_url($home_prefix . '#gioi-thieu'); ?>">Về Tân Ánh Dương</a></li>
            <li><a href="<?php echo esc_url($home_prefix . '#lien-he'); ?>">Yêu cầu báo giá</a></li>
          </ul>
        </nav>

        <!-- Col 3: Direct Contact Card -->
        <div class="tad-ft-col tad-ft-contact-col">
          <h2 class="tad-ft-heading">Tư vấn &amp; Đặt hàng toàn quốc</h2>
          <div class="tad-ft-contact-card">
            <a class="tad-ft-hotline" href="tel:<?php echo esc_attr($phone_raw); ?>">
              <small>Hotline / Zalo mua lẻ</small>
              <strong><?php echo esc_html($phone_display); ?></strong>
            </a>
            <div class="tad-ft-contact-meta">
              <div><span>Zalo sỉ / Dự án:</span> <a href="https://zalo.me/0942688569" target="_blank" rel="noopener noreferrer"><strong>0942.688.569</strong></a></div>
              <div><span>Văn phòng:</span> <a href="tel:02436342899"><strong>024 3634 2899</strong></a></div>
              <div><span>Email:</span> <a href="mailto:ctythanhoattinh@gmail.com"><strong>ctythanhoattinh@gmail.com</strong></a></div>
            </div>
          </div>
        </div>
      </div>

      <div class="tad-ft-bottom">
        <span>© <?php echo esc_html(date('Y')); ?> CTCP TMDV &amp; XNK Tân Ánh Dương. Bảo lưu mọi quyền.</span>
        <span class="tad-ft-note">Than hoạt tính tự nhiên · Vật liệu lọc nước · Giao hàng 63 tỉnh thành.</span>
      </div>
    </div>
  </footer>

  <div class="toast" id="toast" role="status" hidden></div>
  <?php wp_footer(); ?>
</body>
</html>
