<?php
/**
 * Tân Ánh Dương — Than Hoạt Tính WordPress Theme
 */
if (!defined('ABSPATH')) {
    exit;
}

define('TAD_THEME_VER', '1.9.1');

/* =========================================================================
 * 1. Theme Setup & Assets
 * ========================================================================= */
add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 320,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => 'Menu chính (Sidebar & Footer)',
    ]);
});

function tad_opt(string $key, string $default = ''): string
{
    $val = get_theme_mod('tad_' . $key, $default);
    return is_string($val) && trim($val) !== '' ? $val : $default;
}

function tad_asset_url(string $path): string
{
    return get_template_directory_uri() . '/assets/' . ltrim($path, '/');
}

function tad_brand_logo_url(): string
{
    $custom_logo_id = (int) get_theme_mod('custom_logo');
    if ($custom_logo_id > 0) {
        $src = wp_get_attachment_image_url($custom_logo_id, 'full');
        if ($src) {
            return set_url_scheme($src, 'https');
        }
    }
    return set_url_scheme(tad_asset_url('images/brand/logo-tad.png'), 'https') . '?v=' . TAD_THEME_VER;
}

function tad_company_photo_url(): string
{
    $img_id = (int) get_theme_mod('tad_company_photo_id', 0);
    if ($img_id > 0) {
        $src = wp_get_attachment_image_url($img_id, 'large');
        if ($src) {
            return set_url_scheme($src, 'https');
        }
    }
    return set_url_scheme(tad_asset_url('images/hero-renders/tad-c08.jpg'), 'https') . '?v=' . TAD_THEME_VER;
}

add_action('wp_enqueue_scripts', function (): void {
    wp_enqueue_style('tad-styles', tad_asset_url('css/styles.css'), [], TAD_THEME_VER);

    // Dynamic Customizer theme colors
    $primary = sanitize_hex_color(tad_opt('color_primary', '#166534')) ?: '#166534';
    $navy    = sanitize_hex_color(tad_opt('color_navy', '#0f291a')) ?: '#0f291a';
    $accent  = sanitize_hex_color(tad_opt('color_accent', '#d97706')) ?: '#d97706';
    wp_add_inline_style('tad-styles', ":root{--primary:{$primary};--navy:{$navy};--accent:{$accent};}");

    wp_enqueue_script('tad-app', tad_asset_url('js/app.js'), [], TAD_THEME_VER, true);

    $payload = tad_get_frontend_payload();
    wp_localize_script('tad-app', 'TAD_SITE', $payload);
});

add_action('admin_enqueue_scripts', function (string $hook): void {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'tad_product') {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('tad-admin-gallery', tad_asset_url('js/admin-gallery.js'), ['jquery'], TAD_THEME_VER, true);
});

/* =========================================================================
 * 2. Custom Post Types: Sản phẩm (tad_product) & Yêu cầu tư vấn (tad_inquiry)
 * ========================================================================= */
add_action('init', function (): void {
    register_taxonomy('tad_product_cat', ['tad_product'], [
        'labels' => [
            'name'          => 'Danh mục sản phẩm',
            'singular_name' => 'Danh mục',
            'add_new_item'  => 'Thêm danh mục mới',
            'edit_item'     => 'Sửa danh mục',
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'danh-muc-san-pham'],
    ]);

    register_post_type('tad_product', [
        'labels' => [
            'name'               => 'Sản phẩm',
            'singular_name'      => 'Sản phẩm',
            'add_new'            => 'Thêm sản phẩm',
            'add_new_item'       => 'Thêm sản phẩm mới',
            'edit_item'          => 'Sửa sản phẩm',
            'new_item'           => 'Sản phẩm mới',
            'view_item'          => 'Xem sản phẩm',
            'search_items'       => 'Tìm sản phẩm',
            'not_found'          => 'Chưa có sản phẩm nào.',
            'menu_name'          => 'Sản phẩm TAD',
        ],
        'public'        => true,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-products',
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'san-pham'],
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'  => true,
    ]);

    register_post_type('tad_inquiry', [
        'labels' => [
            'name'          => 'Yêu cầu tư vấn',
            'singular_name' => 'Yêu cầu tư vấn',
            'menu_name'     => 'Yêu cầu tư vấn',
            'not_found'     => 'Chưa có yêu cầu tư vấn nào.',
        ],
        'public'          => false,
        'show_ui'         => true,
        'menu_position'   => 25,
        'menu_icon'       => 'dashicons-email-alt',
        'supports'        => ['title', 'editor'],
        'capability_type' => 'post',
        'capabilities'    => ['create_posts' => false],
        'map_meta_cap'    => true,
    ]);
});

/* Custom admin columns for Yêu cầu tư vấn */
add_filter('manage_tad_inquiry_posts_columns', function (array $cols): array {
    return [
        'cb'          => $cols['cb'],
        'title'       => 'Khách hàng',
        'inq_phone'   => 'Số điện thoại',
        'inq_product' => 'Sản phẩm / Nhu cầu',
        'inq_city'    => 'Khu vực',
        'date'        => 'Thời gian gửi',
    ];
});

add_action('manage_tad_inquiry_posts_custom_column', function (string $col, int $post_id): void {
    if ($col === 'inq_phone') {
        $phone = get_post_meta($post_id, '_inq_phone', true);
        echo $phone ? '<a href="tel:' . esc_attr(preg_replace('/\D+/', '', $phone)) . '"><strong>' . esc_html($phone) . '</strong></a>' : '—';
    } elseif ($col === 'inq_product') {
        $prod = get_post_meta($post_id, '_inq_product', true);
        $need = get_post_meta($post_id, '_inq_need', true);
        echo esc_html(trim(implode(' · ', array_filter([$prod, $need]))) ?: '—');
    } elseif ($col === 'inq_city') {
        echo esc_html(get_post_meta($post_id, '_inq_city', true) ?: '—');
    }
}, 10, 2);

/* =========================================================================
 * 3. Product Meta Box (Specs + 1–6 Photo Gallery with Media Picker)
 * ========================================================================= */
add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'tad_product_specs',
        'Thông số sản phẩm & Bộ ảnh 3 góc nhìn',
        'tad_render_product_meta_box',
        'tad_product',
        'normal',
        'high'
    );
});

function tad_render_product_meta_box(WP_Post $post): void
{
    wp_nonce_field('tad_save_product_meta', 'tad_product_nonce');

    $price_val   = get_post_meta($post->ID, '_tad_price_display', true);
    $price_unit  = get_post_meta($post->ID, '_tad_price_unit', true);
    $spec1_lbl   = get_post_meta($post->ID, '_tad_spec_1_label', true) ?: 'Quy cách';
    $spec1_val   = get_post_meta($post->ID, '_tad_spec_1', true);
    $spec2_lbl   = get_post_meta($post->ID, '_tad_spec_2_label', true) ?: 'Chất liệu';
    $spec2_val   = get_post_meta($post->ID, '_tad_spec_2', true);
    $spec3_lbl   = get_post_meta($post->ID, '_tad_spec_3_label', true) ?: 'Xuất xứ';
    $spec3_val   = get_post_meta($post->ID, '_tad_spec_3', true);
    $location    = get_post_meta($post->ID, '_tad_location', true) ?: 'Hà Nội · Giao toàn quốc';
    $tags        = get_post_meta($post->ID, '_tad_tags', true);
    $features    = get_post_meta($post->ID, '_tad_features', true);
    $youtube_urls = get_post_meta($post->ID, '_tad_youtube_urls', true);
    $button_text = get_post_meta($post->ID, '_tad_button_text', true) ?: 'Xem chi tiết sản phẩm';
    $gallery     = get_post_meta($post->ID, '_tad_gallery', true);
    if (!is_array($gallery)) {
        $gallery = [];
    }
    ?>
    <style>
      .tad-meta-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:14px}
      .tad-meta-field label{display:block;font-weight:600;margin-bottom:4px;font-size:12.5px}
      .tad-meta-field input,.tad-meta-field textarea{width:100%}
      .tad-gallery-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;margin:10px 0}
      .tad-gallery-item{border:1px solid #dcdcde;border-radius:8px;padding:8px;background:#f9fafb;position:relative}
      .tad-gallery-item img{width:100%;height:105px;object-fit:cover;border-radius:6px;margin-bottom:6px;display:block}
      .tad-gallery-remove{position:absolute;top:4px;right:4px;background:#dc2626;color:#fff;border:0;border-radius:50%;width:22px;height:22px;cursor:pointer;font-weight:700;line-height:20px}
    </style>

    <div class="tad-meta-grid">
      <div class="tad-meta-field">
        <label for="tad_price_display">Giá tham khảo / Nhãn vòng tròn (vd: Liên hệ, 180k, 2,5)</label>
        <input id="tad_price_display" name="tad_price_display" value="<?php echo esc_attr($price_val); ?>" placeholder="Liên hệ">
      </div>
      <div class="tad-meta-field">
        <label for="tad_price_unit">Đơn vị hiển thị (vd: báo giá, đ/cái, đ/kg, triệu)</label>
        <input id="tad_price_unit" name="tad_price_unit" value="<?php echo esc_attr($price_unit); ?>" placeholder="báo giá">
      </div>
      <div class="tad-meta-field">
        <label for="tad_location">Kho hàng / Khu vực cung cấp</label>
        <input id="tad_location" name="tad_location" value="<?php echo esc_attr($location); ?>" placeholder="Hà Nội · Giao toàn quốc">
      </div>
      <div class="tad-meta-field">
        <label for="tad_button_text">Chữ trên nút xem chi tiết</label>
        <input id="tad_button_text" name="tad_button_text" value="<?php echo esc_attr($button_text); ?>" placeholder="Xem chi tiết sản phẩm">
      </div>
    </div>

    <div class="tad-meta-grid">
      <div class="tad-meta-field">
        <label>Thông số 1 — Tên &amp; Giá trị</label>
        <input name="tad_spec_1_label" value="<?php echo esc_attr($spec1_lbl); ?>" placeholder="Quy cách" style="margin-bottom:4px">
        <input name="tad_spec_1" value="<?php echo esc_attr($spec1_val); ?>" placeholder="VD: Bao 25 kg / 62×42 cm">
      </div>
      <div class="tad-meta-field">
        <label>Thông số 2 — Tên &amp; Giá trị</label>
        <input name="tad_spec_2_label" value="<?php echo esc_attr($spec2_lbl); ?>" placeholder="Chất liệu / Chỉ số" style="margin-bottom:4px">
        <input name="tad_spec_2" value="<?php echo esc_attr($spec2_val); ?>" placeholder="VD: Than tre 100% / Iodine 900">
      </div>
      <div class="tad-meta-field">
        <label>Thông số 3 — Tên &amp; Giá trị</label>
        <input name="tad_spec_3_label" value="<?php echo esc_attr($spec3_lbl); ?>" placeholder="Xuất xứ / Bảo hành" style="margin-bottom:4px">
        <input name="tad_spec_3" value="<?php echo esc_attr($spec3_val); ?>" placeholder="VD: Việt Nam / Sẵn kho">
      </div>
    </div>

    <div class="tad-meta-grid">
      <div class="tad-meta-field">
        <label for="tad_tags">Thẻ nổi bật ngắn (phân cách bằng dấu phẩy)</label>
        <input id="tad_tags" name="tad_tags" value="<?php echo esc_attr($tags); ?>" placeholder="Khử mùi tự nhiên, Hút ẩm 67%, An toàn sức khỏe">
      </div>
    </div>

    <div class="tad-meta-field" style="margin-bottom:16px">
      <label for="tad_features">Điểm nổi bật &amp; Ưu điểm (mỗi dòng 1 ý — hiển thị trong popup chi tiết)</label>
      <textarea id="tad_features" name="tad_features" rows="4" placeholder="100% nguyên liệu tự nhiên không hóa chất&#10;Hấp phụ mùi hôi, tạp chất hiệu quả cao&#10;Giao hàng toàn quốc, có báo giá đại lý"><?php echo esc_textarea($features); ?></textarea>
    </div>

    <div class="tad-meta-field" style="margin-bottom:16px">
      <label for="tad_youtube_urls">Link Video YouTube sản phẩm (tùy chọn — mỗi dòng 1 link, vd: https://youtu.be/... hoặc https://www.youtube.com/watch?v=...)</label>
      <textarea id="tad_youtube_urls" name="tad_youtube_urls" rows="2" placeholder="Dán link YouTube vào đây sau khi tải clip lên YouTube..."><?php echo esc_textarea((string) $youtube_urls); ?></textarea>
    </div>

    <hr>
    <p><strong>Bộ ảnh sản phẩm (khuyên chọn 3–6 ảnh cho vòng xoay 3 góc nhìn ở đầu trang):</strong><br>
    <span class="description">Ảnh đầu tiên (hoặc Ảnh đại diện bên phải) làm ảnh bìa. 3 ảnh đầu tiên hiển thị trên 3 góc vòng xoay hero.</span></p>

    <div id="tad-gallery-list" class="tad-gallery-list">
      <?php foreach ($gallery as $idx => $item):
          $img_url = !empty($item['id']) ? wp_get_attachment_image_url((int) $item['id'], 'medium') : ($item['url'] ?? '');
          if (!$img_url) continue;
          $lbl = $item['label'] ?? ('Góc nhìn ' . ($idx + 1));
      ?>
        <div class="tad-gallery-item">
          <button type="button" class="tad-gallery-remove" title="Xóa ảnh">×</button>
          <img src="<?php echo esc_url($img_url); ?>" alt="">
          <input type="hidden" name="tad_gallery_id[]" value="<?php echo esc_attr((string) ($item['id'] ?? 0)); ?>">
          <input type="hidden" name="tad_gallery_url[]" value="<?php echo esc_attr($item['url'] ?? ''); ?>">
          <input type="text" name="tad_gallery_label[]" value="<?php echo esc_attr($lbl); ?>" placeholder="Nhãn góc nhìn (vd: Cận cảnh)" style="width:100%">
        </div>
      <?php endforeach; ?>
    </div>
    <p>
      <button type="button" class="button button-secondary" id="tad-add-gallery-btn">+ Chọn thêm ảnh từ Thư viện Media</button>
    </p>
    <?php
}

add_action('save_post_tad_product', function (int $post_id): void {
    if (!isset($_POST['tad_product_nonce']) || !wp_verify_nonce($_POST['tad_product_nonce'], 'tad_save_product_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'tad_price_display' => '_tad_price_display',
        'tad_price_unit'    => '_tad_price_unit',
        'tad_spec_1_label'  => '_tad_spec_1_label',
        'tad_spec_1'        => '_tad_spec_1',
        'tad_spec_2_label'  => '_tad_spec_2_label',
        'tad_spec_2'        => '_tad_spec_2',
        'tad_spec_3_label'  => '_tad_spec_3_label',
        'tad_spec_3'        => '_tad_spec_3',
        'tad_location'      => '_tad_location',
        'tad_tags'          => '_tad_tags',
        'tad_button_text'   => '_tad_button_text',
    ];
    foreach ($fields as $input => $meta) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $meta, sanitize_text_field(wp_unslash($_POST[$input])));
        }
    }
    if (isset($_POST['tad_features'])) {
        update_post_meta($post_id, '_tad_features', sanitize_textarea_field(wp_unslash($_POST['tad_features'])));
    }
    if (isset($_POST['tad_youtube_urls'])) {
        update_post_meta($post_id, '_tad_youtube_urls', sanitize_textarea_field(wp_unslash($_POST['tad_youtube_urls'])));
    }

    $ids    = isset($_POST['tad_gallery_id']) && is_array($_POST['tad_gallery_id']) ? $_POST['tad_gallery_id'] : [];
    $urls   = isset($_POST['tad_gallery_url']) && is_array($_POST['tad_gallery_url']) ? $_POST['tad_gallery_url'] : [];
    $labels = isset($_POST['tad_gallery_label']) && is_array($_POST['tad_gallery_label']) ? $_POST['tad_gallery_label'] : [];
    $clean_gallery = [];
    $count = max(count($ids), count($urls));
    for ($i = 0; $i < min($count, 6); $i++) {
        $att_id = isset($ids[$i]) ? absint($ids[$i]) : 0;
        $raw_url = isset($urls[$i]) ? esc_url_raw(wp_unslash($urls[$i])) : '';
        if ($att_id === 0 && $raw_url === '') {
            continue;
        }
        $lbl = isset($labels[$i]) ? sanitize_text_field(wp_unslash($labels[$i])) : '';
        $clean_gallery[] = [
            'id'    => $att_id,
            'url'   => $raw_url,
            'label' => $lbl !== '' ? $lbl : ('Góc nhìn ' . (count($clean_gallery) + 1)),
        ];
    }
    update_post_meta($post_id, '_tad_gallery', $clean_gallery);
});

/* =========================================================================
 * 4. WordPress Customizer — Cài đặt Công ty Tân Ánh Dương
 * ========================================================================= */
add_action('customize_register', function (WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_section('tad_company_section', [
        'title'    => 'Cài đặt Tân Ánh Dương (Hotline, Giới thiệu, Màu)',
        'priority' => 25,
    ]);

    $text_settings = [
        'brand_name'      => ['Tên thương hiệu', 'TÂN ÁNH DƯƠNG'],
        'tagline'         => ['Slogan', 'Than hoạt tính tự nhiên · Vật liệu lọc nước & xử lý khí thải chuyên nghiệp.'],
        'phone_raw'       => ['Hotline / Zalo mua lẻ (chỉ số)', '0948381938'],
        'phone_display'   => ['Hotline mua lẻ hiển thị', '0948.381.938'],
        'phone_wholesale' => ['Zalo mua sỉ / số lượng lớn', '0942.688.569'],
        'zalo_url'        => ['Link Zalo tư vấn', 'https://zalo.me/0948381938'],
        'email'           => ['Email nhận yêu cầu tư vấn', 'ctythanhoattinh@gmail.com'],
        'address'         => ['Địa chỉ trụ sở & chi nhánh', 'Số 111C, Ngách 299/62, Đ. Hoàng Mai, Tổ 9, P. Tương Mai, Hà Nội · CN Phú Thọ · CN Đà Nẵng'],
        'map_query'       => ['Từ khóa bản đồ Google Maps', 'Ngách 299/62 Đường Hoàng Mai, Tương Mai, Hà Nội, Việt Nam'],
        'about_eyebrow'   => ['Tiêu đề nhỏ khối Về công ty', 'MST: 0104033225 · HÀ NỘI · PHÚ THỌ · ĐÀ NẴNG'],
        'about_title'     => ['Tiêu đề chính khối Về công ty', 'Công ty CP TMDV & XNK Tân Ánh Dương'],
        'about_lead'      => ['Câu mở đầu khối Về công ty', 'Đồng hành cùng nguồn nước sạch và không gian sống trong lành.'],
        'about_desc'      => ['Mô tả công ty', 'Công ty Cổ phần Thương mại Dịch vụ & Xuất nhập khẩu Tân Ánh Dương chuyên cung cấp than hoạt tính tre, than hoạt tính gáo dừa lọc nước, muối viên tinh khiết Ấn Độ, hạt xốp lọc nước, gối & đệm than hoạt tính, hệ thống lọc nước công nghiệp, than nướng không khói và vật liệu xử lý khí thải với 3 chi nhánh Hà Nội, Phú Thọ và Đà Nẵng.'],
        'about_service_1' => ['Cam kết 1', 'Chất lượng kiểm định rõ ràng, đúng thông số kỹ thuật'],
        'about_service_2' => ['Cam kết 2', 'Sẵn kho số lượng lớn tại Hà Nội — Phú Thọ — Đà Nẵng, giao hàng 63 tỉnh'],
        'about_service_3' => ['Cam kết 3', 'Giá gốc tận kho, chiết khấu hấp dẫn cho đại lý & dự án (Zalo sỉ: 0942.688.569)'],
    ];

    foreach ($text_settings as $key => [$label, $default]) {
        $wp_customize->add_setting('tad_' . $key, [
            'default'           => $default,
            'sanitize_callback' => $key === 'about_desc' ? 'sanitize_textarea_field' : ($key === 'zalo_url' ? 'esc_url_raw' : 'sanitize_text_field'),
        ]);
        $wp_customize->add_control('tad_' . $key, [
            'label'   => $label,
            'section' => 'tad_company_section',
            'type'    => $key === 'about_desc' ? 'textarea' : 'text',
        ]);
    }

    $wp_customize->add_setting('tad_company_photo_id', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'tad_company_photo_id', [
        'label'     => 'Ảnh đại diện công ty / nhà máy',
        'section'   => 'tad_company_section',
        'mime_type' => 'image',
    ]));

    foreach ([
        'color_primary' => ['Màu chủ đạo (mặc định Xanh lá tre #166534)', '#166534'],
        'color_navy'    => ['Màu nền đậm (#0F291A)', '#0f291a'],
        'color_accent'  => ['Màu nhấn (#D97706)', '#d97706'],
    ] as $key => [$label, $default]) {
        $wp_customize->add_setting('tad_' . $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_hex_color',
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'tad_' . $key, [
            'label'   => $label,
            'section' => 'tad_company_section',
        ]));
    }
});

/* =========================================================================
 * 5. AJAX Inquiry Handler (Saves to WP Admin "Yêu cầu tư vấn" + Email)
 * ========================================================================= */
function tad_handle_inquiry(): void
{
    check_ajax_referer('tad_inquiry_nonce', 'nonce');

    $name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $city    = sanitize_text_field(wp_unslash($_POST['city'] ?? ''));
    $need    = sanitize_text_field(wp_unslash($_POST['need'] ?? ''));
    $product = sanitize_text_field(wp_unslash($_POST['property'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    if ($name === '' || $phone === '') {
        wp_send_json_error(['message' => 'Vui lòng nhập đầy đủ Họ tên và Số điện thoại.'], 422);
    }

    $body = "Khách hàng: {$name}\nSố điện thoại: {$phone}\n";
    if ($product !== '') $body .= "Sản phẩm quan tâm: {$product}\n";
    if ($need !== '')    $body .= "Nhu cầu: {$need}\n";
    if ($city !== '')    $body .= "Khu vực: {$city}\n";
    if ($message !== '') $body .= "\nLời nhắn:\n{$message}\n";

    $post_id = wp_insert_post([
        'post_type'    => 'tad_inquiry',
        'post_status'  => 'publish',
        'post_title'   => "{$name} ({$phone})" . ($product ? " — {$product}" : ''),
        'post_content' => $body,
    ]);

    if (!is_wp_error($post_id) && $post_id > 0) {
        update_post_meta($post_id, '_inq_phone', $phone);
        update_post_meta($post_id, '_inq_city', $city);
        update_post_meta($post_id, '_inq_need', $need);
        update_post_meta($post_id, '_inq_product', $product);
    }

    $to = sanitize_email(tad_opt('email', get_option('admin_email')));
    if ($to) {
        @wp_mail($to, '[Tân Ánh Dương] Yêu cầu tư vấn mới từ ' . $name, $body);
    }

    wp_send_json_success([
        'message' => 'Cảm ơn ' . $name . '! Yêu cầu tư vấn của bạn đã được gửi tới Tân Ánh Dương. Chúng tôi sẽ gọi lại sớm nhất.',
    ]);
}
add_action('wp_ajax_tad_submit_inquiry', 'tad_handle_inquiry');
add_action('wp_ajax_nopriv_tad_submit_inquiry', 'tad_handle_inquiry');

/* =========================================================================
 * 6. Build Product Catalog JSON Payload for Front Page JS
 * ========================================================================= */
function tad_youtube_embed_id(string $url): ?string
{
    $url = trim($url);
    if ($url === '') return null;
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
        return $m[1];
    }
    return null;
}

function tad_get_product_youtube_ids(int $post_id): array
{
    $raw = (string) get_post_meta($post_id, '_tad_youtube_urls', true);
    $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)));
    $ids = [];
    foreach ($lines as $line) {
        $vid = tad_youtube_embed_id($line);
        if ($vid && !in_array($vid, $ids, true)) {
            $ids[] = $vid;
        }
    }
    return $ids;
}

function tad_get_products_for_frontend(): array
{
    $query = new WP_Query([
        'post_type'      => 'tad_product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
    ]);

    $items = [];
    foreach ($query->posts as $post) {
        $terms = get_the_terms($post->ID, 'tad_product_cat');
        $cat_name = (!is_wp_error($terms) && !empty($terms))
            ? html_entity_decode($terms[0]->name, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            : 'Than hoạt tính';
        $cat_slug = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->slug : 'khac';
        $cat_slugs = (!is_wp_error($terms) && !empty($terms)) ? array_values(array_map(fn ($t) => $t->slug, $terms)) : ['khac'];

        $photos = [];
        $gallery = get_post_meta($post->ID, '_tad_gallery', true);
        if (is_array($gallery)) {
            foreach ($gallery as $g) {
                $src = !empty($g['id']) ? wp_get_attachment_image_url((int) $g['id'], 'large') : ($g['url'] ?? '');
                if ($src) {
                    $src = set_url_scheme($src, 'https');
                    $photos[] = [
                        'label' => !empty($g['label']) ? html_entity_decode((string) $g['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8') : 'Hình sản phẩm',
                        'src'   => $src,
                    ];
                }
            }
        }
        $thumb = get_the_post_thumbnail_url($post->ID, 'large');
        if ($thumb) {
            $thumb = set_url_scheme($thumb, 'https');
            $already = array_filter($photos, fn ($p) => $p['src'] === $thumb);
            if (empty($already)) {
                array_unshift($photos, ['label' => 'Tổng thể', 'src' => $thumb]);
            }
        }
        if (empty($photos)) {
            $photos[] = ['label' => 'Sản phẩm', 'src' => set_url_scheme(tad_asset_url('images/placeholders/loc-gaodua-1.jpg'), 'https')];
        }

        // Pad to at least 3 entries for the 3-slice circular wheel (only hero uses indices 0..2; gallery shows unique ones!)
        $unique_photos = $photos;
        $hero_photos = $photos;
        while (count($hero_photos) < 3) {
            $hero_photos[] = $photos[count($hero_photos) % count($photos)];
        }

        $tags_raw = get_post_meta($post->ID, '_tad_tags', true);
        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $tags_raw))));

        $feat_raw = get_post_meta($post->ID, '_tad_features', true);
        $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $feat_raw))));

        $desc = trim((string) $post->post_excerpt);
        if ($desc === '') {
            $desc = wp_trim_words(wp_strip_all_tags($post->post_content), 34, '…');
        }

        $price_val  = trim((string) get_post_meta($post->ID, '_tad_price_display', true)) ?: 'Liên hệ';
        $price_unit = trim((string) get_post_meta($post->ID, '_tad_price_unit', true)) ?: 'báo giá';

        $specs = [];
        for ($s = 1; $s <= 3; $s++) {
            $val = trim((string) get_post_meta($post->ID, "_tad_spec_{$s}", true));
            $lbl = trim((string) get_post_meta($post->ID, "_tad_spec_{$s}_label", true));
            if ($val !== '') {
                $icons = [1 => 'spec-size', 2 => 'spec-leaf', 3 => 'spec-shield'];
                $specs[] = [
                    'icon'  => $icons[$s],
                    'label' => $lbl ?: "Thông số {$s}",
                    'value' => $val,
                ];
            }
        }

        $items[] = [
            'id'          => 'p-' . $post->ID,
            'postId'      => $post->ID,
            'permalink'   => get_permalink($post->ID),
            'name'        => html_entity_decode($post->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'category'    => $cat_name,
            'categorySlug'=> $cat_slug,
            'categorySlugs'=> $cat_slugs,
            'priceValue'  => $price_val,
            'priceUnit'   => $price_unit,
            'description' => $desc,
            'specs'       => $specs,
            'tags'        => $tags,
            'features'    => $features,
            'location'    => trim((string) get_post_meta($post->ID, '_tad_location', true)) ?: tad_opt('address', 'Hà Nội · Giao toàn quốc'),
            'mapQuery'    => tad_opt('map_query', 'Hà Nội, Việt Nam'),
            'buttonText'  => trim((string) get_post_meta($post->ID, '_tad_button_text', true)) ?: 'Xem chi tiết sản phẩm',
            'cover'       => 0,
            'photos'      => $unique_photos,
            'heroPhotos'  => array_slice($hero_photos, 0, 3),
        ];
    }

    return $items;
}

function tad_get_frontend_payload(): array
{
    $terms = get_terms([
        'taxonomy'   => 'tad_product_cat',
        'hide_empty' => true,
        'orderby'    => 'term_id',
    ]);
    $categories = [];
    if (!is_wp_error($terms)) {
        foreach ($terms as $term) {
            $tlink = get_term_link($term);
            $categories[] = [
                'slug'  => $term->slug,
                'name'  => html_entity_decode($term->name, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'count' => (int) $term->count,
                'url'   => !is_wp_error($tlink) ? set_url_scheme($tlink, 'https') : '',
            ];
        }
    }

    return [
        'ajaxUrl'    => admin_url('admin-ajax.php'),
        'nonce'      => wp_create_nonce('tad_inquiry_nonce'),
        'iconsBase'  => tad_asset_url('images/icons/'),
        'brand'      => tad_opt('brand_name', 'TÂN ÁNH DƯƠNG'),
        'phone'      => preg_replace('/\D+/', '', tad_opt('phone_raw', '0948381938')),
        'phoneDisplay' => tad_opt('phone_display', '0948.381.938'),
        'zaloUrl'    => tad_opt('zalo_url', 'https://zalo.me/0948381938'),
        'categories' => $categories,
        'products'   => tad_get_products_for_frontend(),
    ];
}

add_action('pre_get_posts', function (WP_Query $query): void {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_tax('tad_product_cat') || $query->is_post_type_archive('tad_product')) {
        $query->set('posts_per_page', 20);
        $query->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC']);
    }
});

/* =========================================================================
 * 7. Official 17 Product Categories (from congtythanhoattinh.org) & Seeding
 * ========================================================================= */
function tad_official_categories(): array
{
    return [
        'giam-tre-sinh-hoc'             => 'Giấm tre sinh học',
        'dem-than-tre-hoat-tinh'        => 'Đệm than tre hoạt tính',
        'goi-than-hoat-tinh'            => 'Gối than hoạt tính',
        'he-thong-loc-nuoc-dau-nguon'   => 'Hệ thống lọc nước đầu nguồn',
        'vat-lieu-loc-nuoc'             => 'Vật liệu lọc nước',
        'gio-than-hoat-tinh'            => 'Giỏ than hoạt tính',
        'than-hoat-tinh-tre-khu-mui'    => 'Than hoạt tính tre khử mùi',
        'tui-khu-mui-than-hoat-tinh'    => 'Túi khử mùi than hoạt tính',
        'than-hoat-tinh-xu-ly-khi-thai'  => 'Than hoạt tính xử lý khí thải',
        'than-hoat-tinh-dang-bot'       => 'Than hoạt tính dạng bột',
        'than-hoat-tinh-dang-hat'       => 'Than hoạt tính dạng hạt',
        'than-hoat-tinh-gao-dua'        => 'Than hoạt tính gáo dừa',
        'than-hoat-tinh-an-do'          => 'Than hoạt tính Ấn Độ',
        'than-hoat-tinh-dang-vien'      => 'Than hoạt tính dạng viên',
        'da-nuong-thit'                 => 'Đá nướng thịt',
        'than-nuong-khong-khoi'         => 'Than nướng không khói',
        'than-cui-khong-khoi'           => 'Than củi không khói',
        'bot-nhuom-toc-thao-duoc'       => 'Bột nhuộm tóc thảo dược',
        'kem-danh-rang-than-hoat-tinh'  => 'Kem đánh răng than hoạt tính',
        'xa-phong-than-hoat-tinh'       => 'Xà phòng than hoạt tính',
        'san-pham-tu-cay-tre'           => 'Sản phẩm từ cây tre',
        'da-thach-anh-vun-phong-thuy'   => 'Đá thạch anh vụn phong thủy',
        'vien-go-nen'                   => 'Viên gỗ nén',
        'may-loc-nuoc-ro-hydrogen'      => 'Máy lọc nước RO, Hydrogen Ion Kiềm',
    ];
}

function tad_seed_initial_content(bool $force_reset_demo = false): void
{
    $cat_defs = tad_official_categories();
    $cat_ids = [];
    foreach ($cat_defs as $slug => $name) {
        $term = term_exists($slug, 'tad_product_cat');
        if (!$term) {
            $term = wp_insert_term($name, 'tad_product_cat', ['slug' => $slug]);
        }
        if (!is_wp_error($term)) {
            $cat_ids[$slug] = (int) (is_array($term) ? $term['term_id'] : $term);
        }
    }

    $existing = get_posts([
        'post_type'      => 'tad_product',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    if (!empty($existing) && !$force_reset_demo) {
        return;
    }

    if ($force_reset_demo) {
        $old_prods = get_posts([
            'post_type'      => 'tad_product',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ]);
        foreach ($old_prods as $oid) {
            wp_delete_post((int) $oid, true);
        }
        // Remove old placeholder category slugs not in official 17 list
        $all_terms = get_terms(['taxonomy' => 'tad_product_cat', 'hide_empty' => false]);
        if (!is_wp_error($all_terms)) {
            foreach ($all_terms as $t) {
                if (!isset($cat_defs[$t->slug])) {
                    wp_delete_term((int) $t->term_id, 'tad_product_cat');
                }
            }
        }
    }

    $ph = set_url_scheme(tad_asset_url('images/placeholders/'), 'https');
    $seed_products = [
        [
            'title'    => 'Gối Than Hoạt Tính Tre TAD',
            'cat'      => 'goi-than-hoat-tinh',
            'price'    => 'Liên hệ',
            'unit'     => 'báo giá',
            'excerpt'  => 'Kết hợp bông êm ái và hạt than hoạt tính tre tự nhiên, giúp hút ẩm đến 67%, khử mùi hôi, tạo cảm giác thoáng mát và hỗ trợ giấc ngủ sâu.',
            's1'       => ['Kích thước', '62 × 42 cm / Gối cổ'],
            's2'       => ['Chất liệu', 'Than tre + Bông sạch'],
            's3'       => ['Xuất xứ', 'Tân Ánh Dương · VN'],
            'tags'     => 'Hút ẩm 67%, Khử mùi tự nhiên, Giảm mất ngủ',
            'features' => "Khử mùi hôi, tạo sự thông thoáng dễ chịu suốt đêm\nGiảm độ ẩm, hạn chế vi khuẩn và nấm mốc mùa nồm\nĐa dạng mẫu gối vuông 62×42 cm và gối cổ văn phòng 35×32 cm\nVỏ vải mềm thoáng, dễ vệ sinh và bền đẹp theo thời gian",
            'gallery'  => [
                ['url' => $ph . 'goi-1.jpg', 'label' => 'Gối than tre'],
                ['url' => $ph . 'goi-2.jpg', 'label' => 'Lõi hạt than'],
                ['url' => $ph . 'goi-3.jpg', 'label' => 'Các mẫu gối'],
            ],
        ],
        [
            'title'    => 'Đệm Than Hoạt Tính Tre Cao Cấp',
            'cat'      => 'dem-than-hoat-tinh-tre',
            'price'    => 'Liên hệ',
            'unit'     => 'theo kích cỡ',
            'excerpt'  => 'Đệm chứa lớp than tre hoạt tính giúp kháng khuẩn, khử mùi phòng ngủ, giữ bề mặt luôn khô thoáng và nâng đỡ cột sống êm ái.',
            's1'       => ['Kích thước', '1m6 · 1m8 · 2m2'],
            's2'       => ['Chất liệu', 'Than tre hoạt tính'],
            's3'       => ['Bảo hành', 'Chính hãng TAD'],
            'tags'     => 'Kháng khuẩn, Thoáng khí, Đặt theo kích cỡ',
            'features' => "Hỗ trợ lưu thông không khí, không gây bí lưng mùa hè\nKhử mùi ẩm mốc hiệu quả cho phòng ngủ gia đình\nNhận gia công đúng kích thước giường theo yêu cầu\nĐóng gói gọn gàng, giao hàng tận nơi toàn quốc",
            'gallery'  => [
                ['url' => $ph . 'dem-1.jpg', 'label' => 'Đệm than tre'],
                ['url' => $ph . 'dem-2.jpg', 'label' => 'Lõi than hoạt tính'],
                ['url' => $ph . 'dem-3.jpg', 'label' => 'Không gian ngủ'],
            ],
        ],
        [
            'title'    => 'Than Hoạt Tính Gáo Dừa & Vật Liệu Lọc Nước',
            'cat'      => 'vat-lieu-loc-nuoc',
            'price'    => 'Liên hệ',
            'unit'     => 'theo số lượng',
            'excerpt'  => 'Than hoạt tính gáo dừa hoạt hóa hơi nước chỉ số Iodine 850–1050 mg/g, cùng than Anthracite, cát Mangan, cát thạch anh chuyên xử lý nước sạch.',
            's1'       => ['Quy cách', 'Bao 25 kg'],
            's2'       => ['Cỡ hạt', '4–8 / 6–12 / 8–20 mesh'],
            's3'       => ['Iodine', '850 – 1050 mg/g'],
            'tags'     => 'Iodine cao, Lọc nước sạch, Sẵn kho Hà Nội',
            'features' => "100% nguyên liệu gáo dừa tự nhiên, độ cứng cao ít vỡ vụn\nHấp phụ mạnh Clo dư, mùi tanh, hóa chất và hợp chất hữu cơ\nPhù hợp cột lọc nước sinh hoạt, bể lọc giếng khoan và nhà máy\nCó chứng từ chất lượng và báo giá sỉ cạnh tranh cho đại lý",
            'gallery'  => [
                ['url' => $ph . 'loc-gaodua-1.jpg', 'label' => 'Hạt than gáo dừa'],
                ['url' => $ph . 'loc-gaodua-2.jpg', 'label' => 'Hiệu quả lọc nước'],
                ['url' => $ph . 'loc-gaodua-3.jpg', 'label' => 'Quy cách bao 25kg'],
            ],
        ],
        [
            'title'    => 'Than Hoạt Tính Tre Khử Mùi TAD',
            'cat'      => 'than-hoat-tinh-tre-khu-mui',
            'price'    => 'Liên hệ',
            'unit'     => 'giá sỉ & lẻ',
            'excerpt'  => 'Túi và hộp than tre hoạt tính khử mùi tự nhiên cho tủ lạnh, ô tô, tủ giày, phòng mới sơn — hoàn toàn không hóa chất tạo hương.',
            's1'       => ['Quy cách', 'Túi 200g / 500g / 1kg'],
            's2'       => ['Thành phần', '100% Than tre già'],
            's3'       => ['Tái dùng', 'Phơi nắng dùng 1–2 năm'],
            'tags'     => 'Khử mùi ô tô, Khử mùi giày, Không hóa chất',
            'features' => "Hút mùi hôi, khí Formaldehyde và ẩm mốc trong không gian kín\nAn toàn tuyệt đối cho trẻ nhỏ, phụ nữ mang thai và thú cưng\nCó thể phơi nắng 2–3 giờ mỗi tháng để tái tạo khả năng hấp phụ\nPhù hợp dùng cho gia đình, văn phòng, khách sạn và xe hơi",
            'gallery'  => [
                ['url' => $ph . 'khumui-1.jpg', 'label' => 'Than tre khử mùi'],
                ['url' => $ph . 'khumui-2.jpg', 'label' => 'Túi vải thoáng khí'],
                ['url' => $ph . 'khumui-3.jpg', 'label' => 'Ứng dụng thực tế'],
            ],
        ],
        [
            'title'    => 'Hệ Thống Lọc Nước Đầu Nguồn 3 Cột',
            'cat'      => 'he-thong-loc-nuoc-dau-nguon',
            'price'    => 'Liên hệ',
            'unit'     => 'khảo sát miễn phí',
            'excerpt'  => 'Bộ lọc tổng đầu nguồn 3 cột Composite / Inox 304 sử dụng than hoạt tính gáo dừa, than Anthracite và cát thạch anh xử lý triệt để phèn, cặn, Clo dư.',
            's1'       => ['Công suất', '1.000 – 2.500 L/giờ'],
            's2'       => ['Vật liệu', 'Than gáo dừa · Anthracite'],
            's3'       => ['Lắp đặt', 'Trọn gói tận nơi'],
            'tags'     => 'Lọc tổng gia đình, Van sục rửa tiện lợi, Bền bỉ',
            'features' => "Loại bỏ sắt, mangan, cặn bẩn, màu vàng và mùi Clo trong nước máy\nBảo vệ thiết bị vệ sinh, bình nóng lạnh, máy giặt và làn da gia đình\nTích hợp van 3 cửa / van tự động sục rửa vật liệu đơn giản\nĐội ngũ kỹ thuật Tân Ánh Dương khảo sát và bảo hành định kỳ",
            'gallery'  => [
                ['url' => $ph . 'ro-daunguon-1.jpg', 'label' => 'Bộ lọc 3 cột'],
                ['url' => $ph . 'ro-daunguon-2.jpg', 'label' => 'Tầng vật liệu lọc'],
                ['url' => $ph . 'ro-daunguon-3.jpg', 'label' => 'Lắp đặt trọn gói'],
            ],
        ],
        [
            'title'    => 'Máy Lọc Nước RO Tạo Ion Hydrogen',
            'cat'      => 'may-loc-nuoc-ro-hydrogen',
            'price'    => 'Liên hệ',
            'unit'     => 'tư vấn chọn máy',
            'excerpt'  => 'Máy lọc nước RO 2 trong 1 tích hợp lõi tạo Ion Hydrogen giàu khoáng, cung cấp nguồn nước uống trực tiếp tinh khiết và tốt cho sức khỏe.',
            's1'       => ['Công nghệ', 'RO + Tạo Ion Hydrogen'],
            's2'       => ['Tiện ích', 'Uống trực tiếp tại vòi'],
            's3'       => ['Bảo hành', '24 tháng chính hãng'],
            'tags'     => 'Tạo Ion Hydrogen, Lọc đa cấp, Thiết kế gọn đẹp',
            'features' => "Màng RO loại bỏ đến 99,9% vi khuẩn, kim loại nặng và tạp chất hòa tan\nBổ sung khoáng chất tự nhiên và Hydrogen chống oxy hóa\nKiểu dáng hiện đại phù hợp phòng bếp, phòng khách và văn phòng\nHỗ trợ lắp đặt, thay lõi lọc chính hãng định kỳ",
            'gallery'  => [
                ['url' => $ph . 'ro-hydrogen-1.jpg', 'label' => 'Máy RO Hydrogen'],
                ['url' => $ph . 'ro-hydrogen-2.jpg', 'label' => 'Hệ lõi lọc đa cấp'],
                ['url' => $ph . 'ro-hydrogen-3.jpg', 'label' => 'Không gian bếp'],
            ],
        ],
        [
            'title'    => 'Than Nướng Không Khói BBQ Cao Cấp',
            'cat'      => 'than-nuong-khong-khoi',
            'price'    => 'Liên hệ',
            'unit'     => 'sỉ nhà hàng',
            'excerpt'  => 'Than nướng ép tự nhiên từ mùn cưa và gáo dừa, cháy đều nhiệt lượng cao 3–4 giờ, không khói, không mùi hóa chất, ít tro trắng.',
            's1'       => ['Quy cách', 'Thùng 10 kg'],
            's2'       => ['Thời gian cháy', '3 – 4 giờ liên tục'],
            's3'       => ['Đặc tính', 'Không khói · Ít tro'],
            'tags'     => 'Không cay mắt, Nhà hàng BBQ, Nguồn hàng ổn định',
            'features' => "Không phát sinh khói độc hay tia lửa bắn khi nướng thịt hải sản\nNhiệt lượng ổn định giúp món nướng chín đều, giữ trọn hương vị\nĐóng thùng carton sạch sẽ, thuận tiện lưu kho cho quán ăn BBQ\nChiết khấu tốt cho nhà hàng, quán nướng và đại lý các tỉnh",
            'gallery'  => [
                ['url' => $ph . 'thannuong-1.jpg', 'label' => 'Than nướng BBQ'],
                ['url' => $ph . 'thannuong-2.jpg', 'label' => 'Thanh than ép sạch'],
                ['url' => $ph . 'thannuong-3.jpg', 'label' => 'Đóng thùng 10kg'],
            ],
        ],
        [
            'title'    => 'Đá Thạch Anh Vụn Phong Thủy',
            'cat'      => 'da-thach-anh-vun-phong-thuy',
            'price'    => 'Liên hệ',
            'unit'     => 'theo kg / tấn',
            'excerpt'  => 'Cung cấp đá thạch anh vụn thô, đánh bóng màu trắng, hồng, ngũ sắc tự nhiên dùng rải nền nhà, chậu cây và vật liệu lọc nước.',
            's1'       => ['Phân loại', 'Trắng · Hồng · Ngũ sắc'],
            's2'       => ['Quy cách', 'Bao 25 kg / 50 kg'],
            's3'       => ['Ứng dụng', 'Rải nền & Lọc nước'],
            'tags'     => 'Đá tự nhiên 100%, Sẵn kho Hà Nội, Giao toàn quốc',
            'features' => "Đá thạch anh tự nhiên được sàng rửa sạch, kích thước đồng đều\nDùng rải nền nhà, chậu cây, bể cá và vật liệu lọc nước đầu nguồn\nCung ứng linh hoạt từ đơn hàng lẻ đến đơn hàng công trình số lượng lớn\nTư vấn định lượng chuẩn theo diện tích hoặc công suất cột lọc",
            'gallery'  => [
                ['url' => $ph . 'thachanh-1.jpg', 'label' => 'Đá thạch anh vụn'],
                ['url' => $ph . 'thachanh-2.jpg', 'label' => 'Đá tuyển chọn'],
                ['url' => $ph . 'thachanh-3.jpg', 'label' => 'Ứng dụng phong thủy'],
            ],
        ],
        [
            'title'    => 'Giấm Tre Sinh Học Tự Nhiên TAD',
            'cat'      => 'giam-tre-sinh-hoc',
            'price'    => 'Liên hệ',
            'unit'     => 'chai / can',
            'excerpt'  => 'Chiết xuất chưng cất tự nhiên từ quá trình đốt than tre nguyên chất, ứng dụng khử mùi, chăm sóc cây trồng sạch và nông nghiệp hữu cơ.',
            's1'       => ['Quy cách', 'Chai 1L / Can 5L / 20L'],
            's2'       => ['Thành phần', '100% Chưng cất từ tre'],
            's3'       => ['Ứng dụng', 'Nông nghiệp & Khử mùi'],
            'tags'     => 'Hữu cơ tự nhiên, Khử mùi chuồng trại, Sẵn hàng',
            'features' => "Chưng cất hoàn toàn tự nhiên, không pha trộn hóa chất tổng hợp\nHỗ trợ khử mùi chuồng trại, rác hữu cơ và xua đuổi côn trùng\nPha loãng phun lá giúp cây trồng khỏe mạnh, giảm sâu bệnh\nCung cấp quy cách chai lẻ và can công nghiệp cho trang trại",
            'gallery'  => [
                ['url' => $ph . 'giamtre-1.jpg', 'label' => 'Giấm tre sinh học'],
                ['url' => $ph . 'giamtre-2.jpg', 'label' => 'Chiết xuất tự nhiên'],
                ['url' => $ph . 'giamtre-3.jpg', 'label' => 'Ứng dụng hữu cơ'],
            ],
        ],
        [
            'title'    => 'Viên Gỗ Nén Sinh Học (Wood Pellets)',
            'cat'      => 'vien-go-nen',
            'price'    => 'Liên hệ',
            'unit'     => 'giá theo tấn',
            'excerpt'  => 'Viên nén gỗ sạch ép từ mùn cưa tự nhiên độ ẩm thấp, nhiệt trị cao, ít tro dùng cho lò hơi công nghiệp và lót chuồng thú cưng.',
            's1'       => ['Quy cách', 'Bao 20 kg / Jumbo'],
            's2'       => ['Đường kính', '6 mm – 8 mm'],
            's3'       => ['Nhiệt trị', '4.300 – 4.600 kcal/kg'],
            'tags'     => 'Nhiên liệu sạch, Lò hơi công nghiệp, Lót chuồng mèo',
            'features' => "Ép từ mùn cưa tự nhiên không keo dính hóa học, thân thiện môi trường\nNhiệt lượng ổn định, tỷ lệ tro thấp giúp tiết kiệm chi phí vận hành lò hơi\nKhả năng thấm hút và khử mùi tốt khi dùng lót chuồng vật nuôi\nSẵn hàng số lượng lớn tại kho Hà Nội, giao xe tải toàn miền Bắc",
            'gallery'  => [
                ['url' => $ph . 'viengonen-1.jpg', 'label' => 'Viên gỗ nén'],
                ['url' => $ph . 'viengonen-2.jpg', 'label' => 'Nhiệt trị cao'],
                ['url' => $ph . 'viengonen-3.jpg', 'label' => 'Đóng bao sỉ'],
            ],
        ],
    ];

    foreach ($seed_products as $idx => $p) {
        $pid = wp_insert_post([
            'post_type'    => 'tad_product',
            'post_status'  => 'publish',
            'post_title'   => $p['title'],
            'post_excerpt' => $p['excerpt'],
            'post_content' => '<p>' . esc_html($p['excerpt']) . '</p><ul><li>' . implode('</li><li>', array_map('esc_html', explode("\n", $p['features']))) . '</li></ul>',
            'menu_order'   => $idx + 1,
        ]);
        if (is_wp_error($pid) || !$pid) {
            continue;
        }
        if (isset($cat_ids[$p['cat']])) {
            wp_set_object_terms($pid, [$cat_ids[$p['cat']]], 'tad_product_cat');
        }
        update_post_meta($pid, '_tad_price_display', $p['price']);
        update_post_meta($pid, '_tad_price_unit', $p['unit']);
        update_post_meta($pid, '_tad_spec_1_label', $p['s1'][0]);
        update_post_meta($pid, '_tad_spec_1', $p['s1'][1]);
        update_post_meta($pid, '_tad_spec_2_label', $p['s2'][0]);
        update_post_meta($pid, '_tad_spec_2', $p['s2'][1]);
        update_post_meta($pid, '_tad_spec_3_label', $p['s3'][0]);
        update_post_meta($pid, '_tad_spec_3', $p['s3'][1]);
        update_post_meta($pid, '_tad_location', 'Hà Nội · Giao 63 tỉnh');
        update_post_meta($pid, '_tad_tags', $p['tags']);
        update_post_meta($pid, '_tad_features', $p['features']);
        update_post_meta($pid, '_tad_button_text', 'Xem chi tiết sản phẩm');
        update_post_meta($pid, '_tad_gallery', array_map(fn ($g) => ['id' => 0, 'url' => $g['url'], 'label' => $g['label']], $p['gallery']));
    }

    // Seed 6 authentic Vietnamese news articles modeled on congtythanhoattinh.org
    $posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 10]);
    if ($force_reset_demo || count($posts) <= 1) {
        if ($force_reset_demo) {
            foreach ($posts as $old_post) {
                wp_trash_post($old_post->ID);
            }
        }
        $news_cat = term_exists('tin-tuc-kien-thuc', 'category');
        if (!$news_cat) {
            $news_cat = wp_insert_term('Tin tức & Kiến thức', 'category', ['slug' => 'tin-tuc-kien-thuc']);
        }
        $news_cat_id = !is_wp_error($news_cat) ? (int) (is_array($news_cat) ? $news_cat['term_id'] : $news_cat) : 1;

        $articles = [
            [
                'title'   => 'Báo giá Than hoạt tính tre khử mùi TAD mới nhất',
                'excerpt' => 'Cập nhật quy cách đóng gói túi 200g, 500g, 1kg và hướng dẫn chọn than tre hoạt tính khử mùi ô tô, tủ lạnh, phòng ngủ.',
                'content' => '<p>Than hoạt tính tre TAD được sản xuất từ tre già hoạt hóa ở nhiệt độ cao, sở hữu cấu trúc lỗ rỗng siêu nhỏ giúp hấp phụ mùi hôi, khí Formaldehyde và độ ẩm tự nhiên.</p><p>Quý khách có thể liên hệ trực tiếp Hotline 0948.381.938 để nhận bảng báo giá bán lẻ và chiết khấu đại lý 63 tỉnh thành.</p>',
            ],
            [
                'title'   => 'Máy lọc nước RO 2 trong 1 tạo Ion Hydrogen cho gia đình',
                'excerpt' => 'Tìm hiểu ưu điểm của dòng máy lọc nước RO kết hợp tạo Ion Hydrogen giàu khoáng chất, uống trực tiếp an toàn tại vòi.',
                'content' => '<p>Hệ thống màng lọc RO tinh khiết kết hợp lõi khoáng tạo Ion Hydrogen giúp loại bỏ vi khuẩn, kim loại nặng và bổ sung khoáng chất tự nhiên cho nguồn nước uống hàng ngày của gia đình.</p>',
            ],
            [
                'title'   => 'Túi than hoạt tính tre khử mùi giày & tủ quần áo hiệu quả',
                'excerpt' => 'Giải pháp hút ẩm, khử mùi hôi giày dép tự nhiên 100% không hóa chất, có thể phơi nắng tái sử dụng nhiều lần.',
                'content' => '<p>Chỉ cần đặt 1 cặp túi than hoạt tính tre vào bên trong giày sau khi sử dụng, toàn bộ hơi ẩm và mùi khó chịu sẽ được hấp phụ tự nhiên sau một đêm mà không cần xịt hương liệu hóa học.</p>',
            ],
            [
                'title'   => 'Nơi bán than Anthracite & cát Mangan lọc nước giá tốt ở Hà Nội',
                'excerpt' => 'Tư vấn phối hợp các tầng vật liệu lọc nước đầu nguồn: sỏi đệm, cát thạch anh, cát Mangan và than Anthracite chuẩn kỹ thuật.',
                'content' => '<p>Tân Ánh Dương luôn sẵn kho số lượng lớn than hoạt tính gáo dừa, than Anthracite, cát Mangan khử phèn và cát thạch anh lọc nước tại Hà Nội, hỗ trợ vận chuyển công trình toàn quốc.</p>',
            ],
            [
                'title'   => 'Nơi bán Đá Thạch Anh Vụn phong thủy rải nền nhà tại Hà Nội',
                'excerpt' => 'Hướng dẫn chọn đá thạch anh vụn trắng, hồng, ngũ sắc tự nhiên và cách tính định lượng rải nền chuẩn theo diện tích.',
                'content' => '<p>Đá thạch anh vụn tự nhiên được sàng rửa sạch, kích thước đồng đều, phù hợp rải nền công trình, trang trí chậu cây phong thủy hoặc làm lớp đệm trong bể lọc nước sinh hoạt.</p>',
            ],
            [
                'title'   => 'Than nướng sạch không khói BBQ cho nhà hàng & gia đình',
                'excerpt' => 'Ưu điểm vượt trội của than nướng không khói ép tự nhiên: cháy lâu 3–4 giờ, nhiệt đều, ít tro trắng và không cay mắt.',
                'content' => '<p>Than nướng không khói Tân Ánh Dương đóng thùng carton 10 kg sạch sẽ, tiện lợi bảo quản, đáp ứng nguồn hàng ổn định quanh năm cho các nhà hàng lẩu nướng BBQ và khách hàng gia đình.</p>',
            ],
        ];
        foreach ($articles as $a) {
            wp_insert_post([
                'post_type'     => 'post',
                'post_status'   => 'publish',
                'post_title'    => $a['title'],
                'post_excerpt'  => $a['excerpt'],
                'post_content'  => $a['content'],
                'post_category' => [$news_cat_id],
            ]);
        }
    }

    flush_rewrite_rules();
}
add_action('after_switch_theme', 'tad_seed_initial_content');

/* =========================================================================
 * 9. Built-in Technical SEO: Meta Description, Canonical, Open Graph & JSON-LD
 *    (Auto-yields if Yoast SEO or Rank Math is ever activated later)
 * ========================================================================= */
add_action('wp', function (): void {
    if (!defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION')) {
        remove_action('wp_head', 'rel_canonical');
    }
});

function tad_og_image_from_attachment(int $att_id): ?array
{
    if ($att_id <= 0) {
        return null;
    }
    $src = wp_get_attachment_image_src($att_id, 'large');
    if (!is_array($src) || empty($src[0])) {
        return null;
    }
    $mime = get_post_mime_type($att_id) ?: '';
    return [
        'url'    => set_url_scheme((string) $src[0], 'https'),
        'width'  => isset($src[1]) ? (int) $src[1] : 0,
        'height' => isset($src[2]) ? (int) $src[2] : 0,
        'mime'   => is_string($mime) ? $mime : '',
    ];
}

function tad_og_image_from_post(int $post_id): ?array
{
    $thumb_id = (int) get_post_thumbnail_id($post_id);
    if ($thumb_id > 0) {
        $img = tad_og_image_from_attachment($thumb_id);
        if ($img) {
            return $img;
        }
    }

    $gallery = get_post_meta($post_id, '_tad_gallery', true);
    if (is_array($gallery) && !empty($gallery)) {
        foreach ($gallery as $g) {
            $gid = !empty($g['id']) ? (int) $g['id'] : 0;
            if ($gid > 0) {
                $img = tad_og_image_from_attachment($gid);
                if ($img) {
                    return $img;
                }
            }
            if (!empty($g['url'])) {
                return [
                    'url'    => set_url_scheme((string) $g['url'], 'https'),
                    'width'  => 0,
                    'height' => 0,
                    'mime'   => '',
                ];
            }
        }
    }

    $post = get_post($post_id);
    if ($post instanceof WP_Post && $post->post_content !== '') {
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $m) && !empty($m[1])) {
            return [
                'url'    => set_url_scheme(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'https'),
                'width'  => 0,
                'height' => 0,
                'mime'   => '',
            ];
        }
    }

    return null;
}

add_action('wp_head', function (): void {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
        return;
    }

    $site_name   = 'CTCP TMDV & XNK Tân Ánh Dương';
    $home_url    = set_url_scheme(home_url('/'), 'https');
    $logo_url    = tad_brand_logo_url();
    $default_rel = 'images/hero-renders/tad-p01.jpg';
    $default_abs = get_template_directory() . '/assets/' . $default_rel;
    $def_dims    = is_file($default_abs) ? @getimagesize($default_abs) : false;
    $og_img      = [
        'url'    => set_url_scheme(tad_asset_url($default_rel), 'https'),
        'width'  => is_array($def_dims) ? (int) $def_dims[0] : 0,
        'height' => is_array($def_dims) ? (int) $def_dims[1] : 0,
        'mime'   => is_array($def_dims) && !empty($def_dims['mime']) ? (string) $def_dims['mime'] : 'image/jpeg',
    ];

    $title   = wp_get_document_title();
    $desc    = 'CTCP TMDV & XNK Tân Ánh Dương (MST 0104033225) — Tổng kho than hoạt tính tre, vật liệu lọc nước, hệ thống lọc đầu nguồn, than nướng không khói và gối than hoạt tính. Giao hàng 63 tỉnh.';
    $url     = $home_url;
    $type    = 'website';
    $img_alt = $title;

    if (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            $url     = set_url_scheme(get_permalink($post->ID), 'https');
            $type    = ($post->post_type === 'tad_product') ? 'product' : 'article';
            $img_alt = get_the_title($post->ID);
            $raw_desc = trim((string) $post->post_excerpt);
            if ($raw_desc === '') {
                $raw_desc = wp_trim_words(wp_strip_all_tags((string) $post->post_content), 28, '…');
            }
            if ($raw_desc !== '') {
                $desc = $raw_desc;
            }
            $post_img = tad_og_image_from_post($post->ID);
            if ($post_img) {
                $og_img = $post_img;
            }
        }
    } elseif (is_category() || is_tax()) {
        $term = get_queried_object();
        if ($term && !is_wp_error($term)) {
            $tlink = get_term_link($term);
            if (!is_wp_error($tlink)) {
                $url = set_url_scheme($tlink, 'https');
            }
            $term_name = html_entity_decode((string) $term->name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $img_alt   = $term_name;
            $is_prod_tax = is_tax('tad_product_cat');
            if (!empty($term->description)) {
                $desc = wp_strip_all_tags((string) $term->description);
            } elseif ($is_prod_tax) {
                $desc = 'Danh mục ' . $term_name . ' chính hãng tại CTCP TMDV & XNK Tân Ánh Dương — báo giá sỉ & lẻ toàn quốc.';
            } else {
                $desc = 'Tổng hợp bài viết chuyên mục ' . $term_name . ' tại CTCP TMDV & XNK Tân Ánh Dương — kiến thức than hoạt tính, vật liệu lọc nước và xử lý khí thải.';
            }

            $latest_in_term = get_posts([
                'post_type'      => $is_prod_tax ? 'tad_product' : 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 1,
                'orderby'        => $is_prod_tax ? ['menu_order' => 'ASC', 'date' => 'DESC'] : 'date',
                'order'          => 'DESC',
                'tax_query'      => [[
                    'taxonomy' => $term->taxonomy,
                    'field'    => 'term_id',
                    'terms'    => (int) $term->term_id,
                ]],
            ]);
            if (!empty($latest_in_term)) {
                $term_img = tad_og_image_from_post((int) $latest_in_term[0]->ID);
                if ($term_img) {
                    $og_img = $term_img;
                }
            }
        }
    }

    $image = $og_img['url'];
    $desc = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($desc)));
    if (mb_strlen($desc, 'UTF-8') > 160) {
        $desc = mb_substr($desc, 0, 157, 'UTF-8') . '…';
    }

    echo "\n<!-- TAD Native SEO & Open Graph -->\n";
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:locale" content="vi_VN">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta property="og:image:secure_url" content="' . esc_url($image) . '">' . "\n";
    if (!empty($og_img['width']) && !empty($og_img['height'])) {
        echo '<meta property="og:image:width" content="' . esc_attr((string) $og_img['width']) . '">' . "\n";
        echo '<meta property="og:image:height" content="' . esc_attr((string) $og_img['height']) . '">' . "\n";
    }
    if (!empty($og_img['mime'])) {
        echo '<meta property="og:image:type" content="' . esc_attr($og_img['mime']) . '">' . "\n";
    }
    echo '<meta property="og:image:alt" content="' . esc_attr($img_alt) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta name="twitter:image:alt" content="' . esc_attr($img_alt) . '">' . "\n";

    // Structured Data (Schema.org JSON-LD)
    $graph = [
        [
            '@type'       => 'Organization',
            '@id'         => $home_url . '#organization',
            'name'        => 'CÔNG TY CỔ PHẦN THƯƠNG MẠI DỊCH VỤ & XUẤT NHẬP KHẨU TÂN ÁNH DƯƠNG',
            'alternateName' => 'Tân Ánh Dương (TAD)',
            'url'         => $home_url,
            'logo'        => $logo_url,
            'taxID'       => '0104033225',
            'email'       => 'ctythanhoattinh@gmail.com',
            'telephone'   => '+84948381938',
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Số 111C, Ngách 299/62, Đ. Hoàng Mai, Tổ 9, P. Tương Mai',
                'addressLocality' => 'Hà Nội',
                'addressCountry'  => 'VN',
            ],
        ],
        [
            '@type'       => 'WebSite',
            '@id'         => $home_url . '#website',
            'url'         => $home_url,
            'name'        => $site_name,
            'inLanguage'  => 'vi-VN',
            'publisher'   => ['@id' => $home_url . '#organization'],
        ],
    ];

    if (is_singular('tad_product')) {
        $p = get_queried_object();
        $terms = get_the_terms($p->ID, 'tad_product_cat');
        $cat_name = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'Than hoạt tính';
        $graph[] = [
            '@type'       => 'Product',
            'name'        => get_the_title($p->ID),
            'description' => $desc,
            'image'       => [$image],
            'category'    => $cat_name,
            'brand'       => ['@type' => 'Brand', 'name' => 'Tân Ánh Dương (TAD)'],
            'offers'      => [
                '@type'         => 'Offer',
                'url'           => $url,
                'priceCurrency' => 'VND',
                'availability'  => 'https://schema.org/InStock',
                'seller'        => ['@id' => $home_url . '#organization'],
            ],
        ];
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => $home_url],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sản phẩm', 'item' => $home_url . '#san-pham'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($p->ID), 'item' => $url],
            ],
        ];
    } elseif (is_singular('post')) {
        $p = get_queried_object();
        $graph[] = [
            '@type'         => 'Article',
            'headline'      => get_the_title($p->ID),
            'description'   => $desc,
            'image'         => [$image],
            'datePublished' => get_the_date('c', $p->ID),
            'dateModified'  => get_the_modified_date('c', $p->ID),
            'inLanguage'    => 'vi-VN',
            'author'        => ['@id' => $home_url . '#organization'],
            'publisher'     => ['@id' => $home_url . '#organization'],
            'mainEntityOfPage' => $url,
        ];
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => $home_url],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tin tức', 'item' => $home_url . '#tin-tuc'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($p->ID), 'item' => $url],
            ],
        ];
    }

    $ld = [
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 5);
