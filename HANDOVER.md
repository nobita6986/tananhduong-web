# Tài liệu bàn giao cho Coding Agent tiếp quản (`tananhduong.com.vn`)

> **Ngày bàn giao**: 01/12/2026  
> **Repository**: `https://github.com/nobita6986/tananhduong-web`  
> **Trạng thái production**: Đang chạy ổn định tại `https://tananhduong.com.vn` (HTTP 200, SSL valid đến 21/02/2027, tự gia hạn qua Certbot).

---

## 1. Tổng quan hệ thống & Kiến trúc Production

| Thành phần | Giá trị / Đường dẫn trên VPS |
|---|---|
| **Document root** | `/var/www/tananhduong.com.vn/public` |
| **OS / Web server** | Ubuntu 24.04 · Nginx + FastCGI Cache (`WP_TAD`, valid 10 phút) |
| **PHP Runtime** | PHP 8.3.6 (`unix:/run/php/php8.3-fpm-wp-tananhduong.sock`) |
| **CMS** | WordPress `7.1.5` (tiếng Việt) |
| **Theme đang kích hoạt** | `tad-charcoal` (`public/wp-content/themes/tad-charcoal/`) |
| **Plugins đang cài** | **0 plugin** (cố tình giữ trống để tối đa tốc độ & bảo mật; SEO/OG/Schema được code native ngay trong `tad-charcoal/functions.php`) |
| **Nginx config** | `/etc/nginx/sites-available/tananhduong.com.vn` (bản sao trong `deploy/nginx/tananhduong.com.vn.conf`) |
| **SSL Certificate** | Let's Encrypt `/etc/letsencrypt/live/tananhduong.com.vn/` (6 SAN domains, webroot `/var/www/acme-webroot`, phía sau Cloudflare) |
| **Domain chính** | `https://tananhduong.com.vn` |
| **Domains Redirect 301** | `www.tananhduong.com.vn`, `congtythanhoattinh.com.vn`, `www.congtythanhoattinh.com.vn`, `congtythanhoattinh.org`, `www.congtythanhoattinh.org` |

---

## 2. Cấu trúc Custom Theme `tad-charcoal`

Toàn bộ giao diện và logic tùy biến nằm trong `public/wp-content/themes/tad-charcoal/`:

```text
tad-charcoal/
├── style.css                  # Metadata theme
├── functions.php              # Enqueue assets, CPT/Meta sản phẩm, SEO meta/OG/JSON-LD Schema, 5-palette skin switcher
├── header.php                 # Header desktop/mobile, nút đổi giao diện 5 bảng màu, sidebar popover drawer
├── footer.php                 # Footer thông tin công ty, chi nhánh, hotline, sitemap links
├── front-page.php             # Trang chủ: Hero vòng quay sản phẩm, Danh mục 10 sản phẩm thật, Tin tức & Báo giá, Về Tân Ánh Dương
├── single.php                 # Trang chi tiết bài viết / sản phẩm
├── archive.php                # Trang danh mục tin tức / lưu trữ
├── page.php                   # Trang tĩnh
├── index.php                  # Fallback template
└── assets/
    ├── css/styles.css         # Toàn bộ CSS responsive (desktop + mobile) & 5 bảng màu UI
    ├── js/app.js              # Vòng quay sản phẩm hero, skin switcher (localStorage), tương tác UI
    ├── js/admin-gallery.js    # Chọn ảnh gallery trong WP Admin
    └── fonts/Inter-*.woff2    # Font Inter self-hosted (không phụ thuộc Google Fonts)
```

### Các tính năng đã hoàn thiện trên website
1. **10 sản phẩm thật** cùng bộ **18 ảnh studio hero renders** (`public/wp-content/uploads/tad-hero-renders/`).
2. **Bộ chuyển đổi 5 bảng màu giao diện (UI Skin Switcher)** trên header & sidebar mobile, lưu lựa chọn trên trình duyệt.
3. **7 bài viết chuẩn SEO** trong chuyên mục **Tin tức & Kiến thức** (`category` ID `88`, slug `tin-tuc-kien-thuc`), bao gồm bài mới nhất:
   - *Giới thiệu Công ty CP TMDV & XNK Tân Ánh Dương — Hồ sơ năng lực & Lĩnh vực hoạt động* (Post ID `#828`, MST `0104033225`, 3 chi nhánh Hà Nội – Phú Thọ – Đà Nẵng, 2 hotline `0948.381.938` / `0942.688.569`).
4. **Native SEO & Structured Data**: tự động sinh `<meta name="description">`, Open Graph (`og:*`), Twitter Card và JSON-LD Schema.org không cần plugin nặng.
5. **Hardening & Performance**: chặn `xmlrpc.php`, chặn thực thi PHP trong `uploads/`, FastCGI cache bỏ qua admin/login/POST/logged-in cookies, cache static assets 30 ngày.

---

## 3. Cơ sở dữ liệu (`database/tananhduong_sanitized.sql`)

- File `database/tananhduong_sanitized.sql` (~1.2 MB) chứa đầy đủ schema + toàn bộ bài viết, trang, sản phẩm, chuyên mục, cấu hình và 69 media attachments tính đến ngày 01/12/2026.
- **Lưu ý bảo mật (quan trọng vì repo đang PUBLIC)**:
  - `public/wp-config.php` **không** được đưa lên repo (đã chặn trong `.gitignore`).
  - Mật khẩu hash trong `wp_users` đã được thay bằng `$P$REDACTED_RESET_ON_RESTORE`, và `session_tokens` trong `wp_usermeta` đã được xóa sạch.
  - Khi khôi phục (restore) lên môi trường mới:
    1. Tạo database MySQL UTF8MB4 và import `database/tananhduong_sanitized.sql`.
    2. Copy `public/wp-config-sample.php` → `public/wp-config.php`, điền thông tin DB & tạo lại bộ AUTH/SECURE/LOGGED_IN/NONCE keys mới.
    3. Đặt lại mật khẩu tài khoản admin qua SQL hoặc PHP (`wp_set_password('NEW_STRONG_PASS', 1);`).

---

## 4. Quy trình triển khai & Vận hành trên VPS

> **Lưu ý**: Trên VPS hiện tại **chưa cài WP-CLI** (`wp` command không có sẵn). Khi thao tác dữ liệu WordPress bằng script trên server, nạp trực tiếp WordPress bằng PHP:
> ```php
> define('WP_USE_THEMES', false);
> require '/var/www/tananhduong.com.vn/public/wp-load.php';
> ```

### Quy tắc BẮT BUỘC sau mỗi lần cập nhật code hoặc nội dung
1. **Xóa Nginx FastCGI Cache** để người dùng thấy thay đổi ngay lập tức:
   ```bash
   find /var/cache/nginx -type f -delete 2>/dev/null || true
   systemctl reload nginx
   ```
2. **Đảm bảo quyền sở hữu file** đúng user `wp_tananhduong` (để PHP-FPM đọc/upload được):
   ```bash
   chown -R wp_tananhduong:wp_tananhduong /var/www/tananhduong.com.vn/public/wp-content
   ```
3. **Kiểm tra live sau khi sửa**:
   - Kiểm tra `curl -sI https://tananhduong.com.vn/` → `HTTP/1.1 200 OK`.
   - Kiểm tra cả desktop và mobile viewport (đặc biệt header, nút menu sidebar drawer và vòng quay hero — trước đây từng có lỗi đè chữ trên màn hình nhỏ đã được xử lý triệt để).
   - Nếu sửa `styles.css` hoặc `app.js`, tăng version query string (`?v=...`) trong `functions.php` để tránh Cloudflare/trình duyệt giữ cache cũ.

---

## 5. Lưu ý & Việc có thể làm tiếp (Backlog gợi ý)

- **Chuyển repo sang Private (khuyến nghị nếu sau này cần chứa tài liệu nội bộ)**: hiện repo `nobita6986/tananhduong-web` đang ở chế độ `PUBLIC`; tuyệt đối không commit `wp-config.php`, thông tin VPS hoặc mật khẩu.
- **Dọn các trang mẫu cũ (sample pages)**: trong DB còn một số page mẫu tiếng Anh từ bản cài đầu (`elements`, `contact`, `sale-mens-and-womens`, `free-delivery`, … — không gắn vào menu). Có thể cân nhắc chuyển sang `trash` nếu Owner đồng ý.
- **Tích hợp CI/CD deploy tự động** (nếu Owner muốn phát triển thường xuyên trên GitHub): có thể thêm GitHub Actions workflow rsync riêng thư mục `public/wp-content/themes/tad-charcoal/` lên VPS và tự xóa cache Nginx sau khi merge vào `main`.
- **Backup định kỳ**: thiết lập cron trên VPS dump MySQL hàng tuần (không commit lên public repo) để phòng sự cố.

---

## 6. Nguyên tắc làm việc với Owner

- Luôn kiểm tra thực tế trên site live (`https://tananhduong.com.vn`) sau mỗi chỉnh sửa.
- Không bao giờ để lộ thông tin đăng nhập VPS, DB password, hoặc token trong commit, log hay tin nhắn trả lời.
- Giữ giao diện sạch, tinh gọn, không cài thêm plugin WordPress nặng khi có thể viết gọn trong `tad-charcoal`.
