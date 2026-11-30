<?php
if (!defined('ABSPATH')) exit;
$brand_name    = tad_opt('brand_name', 'TÂN ÁNH DƯƠNG');
$tagline       = tad_opt('tagline', 'Than hoạt tính tự nhiên · Giải pháp lọc sạch bền vững.');
$phone_raw     = preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938'));
$phone_display = tad_opt('phone_display', '0948.381.938');
$is_front      = is_front_page();
$home_prefix   = $is_front ? '' : home_url('/');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="<?php echo esc_attr(tad_opt('color_primary', '#166534')); ?>">
  <link rel="icon" type="image/x-icon" href="<?php echo esc_url(tad_asset_url('images/brand/favicon.ico') . '?v=' . TAD_THEME_VER); ?>">
  <link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url(tad_asset_url('images/brand/favicon-48x48.png') . '?v=' . TAD_THEME_VER); ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(tad_asset_url('images/brand/apple-touch-icon.png') . '?v=' . TAD_THEME_VER); ?>">
  <script>(function(){try{var s=localStorage.getItem('tad_theme_skin');if(s&&/^(tad|ocean|charcoal|royal|teal)$/.test(s)){document.documentElement.setAttribute('data-skin',s);}}catch(e){}})();</script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <a class="skip-link" href="<?php echo esc_url($home_prefix . '#san-pham'); ?>">Đến danh sách sản phẩm</a>

  <header class="site-header">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($brand_name . ' — Trang chủ'); ?>">
      <img src="<?php echo esc_url(tad_brand_logo_url()); ?>" alt="<?php echo esc_attr($brand_name); ?>" width="210" height="44" decoding="async">
      <span class="brand-company-name">CTCP TMDV &amp; XNK TÂN ÁNH DƯƠNG</span>
    </a>
    <a class="header-note header-contact" href="tel:<?php echo esc_attr($phone_raw); ?>" aria-label="Gọi tư vấn <?php echo esc_attr($phone_display); ?> — Giao hàng toàn quốc">
      <span>Hotline tư vấn</span> <strong><?php echo esc_html($phone_display); ?></strong><span class="header-ship-note"> · Giao hàng toàn quốc</span>
    </a>
  </header>

  <div class="tad-skin-picker" id="tad-skin-picker">
    <button class="tad-skin-trigger" id="tad-skin-trigger" type="button" aria-label="Đổi bộ màu giao diện" aria-haspopup="menu" aria-expanded="false" aria-controls="tad-skin-menu">
      <span class="tad-skin-dots" id="tad-skin-active-dots" aria-hidden="true">
        <i style="background:#166534"></i><i style="background:#0f291a"></i><i style="background:#d97706"></i>
      </span>
    </button>
    <div class="tad-skin-menu" id="tad-skin-menu" role="menu" aria-label="Chọn bộ màu giao diện" hidden>
      <button type="button" role="menuitemradio" aria-checked="true" data-skin-opt="tad">
        <span class="tad-skin-dots" aria-hidden="true"><i style="background:#166534"></i><i style="background:#0f291a"></i><i style="background:#d97706"></i></span>
        <span class="tad-skin-name">TAD</span>
        <span class="tad-skin-check" aria-hidden="true">✓</span>
      </button>
      <button type="button" role="menuitemradio" aria-checked="false" data-skin-opt="ocean">
        <span class="tad-skin-dots" aria-hidden="true"><i style="background:#0369a1"></i><i style="background:#0c4a6e"></i><i style="background:#0d9488"></i></span>
        <span class="tad-skin-name">Ocean Pure</span>
        <span class="tad-skin-check" aria-hidden="true">✓</span>
      </button>
      <button type="button" role="menuitemradio" aria-checked="false" data-skin-opt="charcoal">
        <span class="tad-skin-dots" aria-hidden="true"><i style="background:#27272a"></i><i style="background:#52525b"></i><i style="background:#c2410c"></i></span>
        <span class="tad-skin-name">Charcoal Amber</span>
        <span class="tad-skin-check" aria-hidden="true">✓</span>
      </button>
      <button type="button" role="menuitemradio" aria-checked="false" data-skin-opt="royal">
        <span class="tad-skin-dots" aria-hidden="true"><i style="background:#3730a3"></i><i style="background:#1d4ed8"></i><i style="background:#ea580c"></i></span>
        <span class="tad-skin-name">Royal Indigo</span>
        <span class="tad-skin-check" aria-hidden="true">✓</span>
      </button>
      <button type="button" role="menuitemradio" aria-checked="false" data-skin-opt="teal">
        <span class="tad-skin-dots" aria-hidden="true"><i style="background:#047857"></i><i style="background:#0f766e"></i><i style="background:#2563eb"></i></span>
        <span class="tad-skin-name">Emerald Jade</span>
        <span class="tad-skin-check" aria-hidden="true">✓</span>
      </button>
    </div>
  </div>

  <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false" aria-controls="site-sidebar">
    <span></span><span></span><span></span>
  </button>
  <button class="sidebar-backdrop" id="sidebar-backdrop" type="button" tabindex="-1" aria-label="Đóng menu" hidden></button>

  <aside class="site-sidebar tad-sidebar-v2" id="site-sidebar" aria-labelledby="sidebar-heading" aria-hidden="true" inert hidden>
    <div class="sidebar-top">
      <div class="sidebar-brand-row">
        <img src="<?php echo esc_url(tad_brand_logo_url()); ?>" alt="<?php echo esc_attr($brand_name); ?>" width="110" height="32" decoding="async">
        <div>
          <p class="sidebar-eyebrow">CTCP TMDV &amp; XNK</p>
          <h2 id="sidebar-heading"><?php echo esc_html($brand_name); ?></h2>
        </div>
      </div>
    </div>
    <nav class="sidebar-nav" aria-label="Menu chính">
      <a href="<?php echo esc_url($is_front ? '#top' : home_url('/')); ?>"><span class="sb-nav-left"><span class="sb-dot"></span>Trang chủ</span><span class="sb-arrow" aria-hidden="true">↗</span></a>
      <a href="<?php echo esc_url($home_prefix . '#san-pham'); ?>"><span class="sb-nav-left"><span class="sb-dot"></span>Danh mục sản phẩm</span><span class="sb-arrow" aria-hidden="true">↗</span></a>
      <a href="<?php echo esc_url($home_prefix . '#tin-tuc'); ?>"><span class="sb-nav-left"><span class="sb-dot"></span>Tin tức &amp; Báo giá</span><span class="sb-arrow" aria-hidden="true">↗</span></a>
      <a href="<?php echo esc_url($home_prefix . '#gioi-thieu'); ?>"><span class="sb-nav-left"><span class="sb-dot"></span>Về Tân Ánh Dương</span><span class="sb-arrow" aria-hidden="true">↗</span></a>
      <a href="<?php echo esc_url($home_prefix . '#lien-he'); ?>"><span class="sb-nav-left"><span class="sb-dot"></span>Liên hệ tư vấn</span><span class="sb-arrow" aria-hidden="true">↗</span></a>
    </nav>
    <div class="sidebar-contact">
      <span class="sidebar-contact-label">HỖ TRỢ KHÁCH HÀNG &amp; ĐẠI LÝ</span>
      <a class="sb-hotline-row" href="tel:<?php echo esc_attr($phone_raw); ?>">
        <small>Hotline / Zalo mua lẻ</small>
        <strong><?php echo esc_html($phone_display); ?> ↗</strong>
      </a>
      <div class="sb-meta-links">
        <span>Zalo sỉ: <a href="https://zalo.me/0942688569" target="_blank" rel="noopener noreferrer">0942.688.569</a></span>
        <span>Tel: <a href="tel:02436342899">024 3634 2899</a></span>
      </div>
      <a class="sb-zalo-cta" href="https://zalo.me/<?php echo esc_attr($phone_raw); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo nhận báo giá ↗</a>
    </div>
    <p class="sidebar-footnote">MST: 0104033225 · Giao hàng 63 tỉnh thành</p>
  </aside>
