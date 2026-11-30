# Tân Ánh Dương — Website Chính Thức (`tananhduong.com.vn`)

Mã nguồn website giới thiệu doanh nghiệp & sản phẩm của **Công ty CP TMDV và XNK Tân Ánh Dương** (`https://tananhduong.com.vn`).

> **Tài liệu bàn giao chi tiết cho Agent tiếp quản**: xem [HANDOVER.md](./HANDOVER.md).

## Cấu trúc thư mục

```text
tananhduong-web/
├── public/                        # Document root WordPress (trừ wp-config.php)
│   ├── wp-content/themes/tad-charcoal/   # Custom theme chính (chỉnh sửa chủ yếu tại đây)
│   ├── wp-content/uploads/               # Ảnh sản phẩm thật, 18 ảnh studio hero, logo
│   └── wp-config-sample.php              # Mẫu cấu hình (không commit wp-config.php thật)
├── database/
│   └── tananhduong_sanitized.sql  # Dump MySQL đầy đủ nội dung (đã ẩn hash mật khẩu & session)
├── deploy/
│   └── nginx/
│       └── tananhduong.com.vn.conf # Cấu hình Nginx production (FastCGI cache + 301 redirects)
├── HANDOVER.md                    # Tài liệu bàn giao kỹ thuật cho Coding Agent tiếp quản
└── README.md
```

## Thông tin nhanh
- **Domain chính**: `https://tananhduong.com.vn`
- **Các domain redirect 301 về domain chính**:
  - `www.tananhduong.com.vn`
  - `congtythanhoattinh.com.vn` / `www.congtythanhoattinh.com.vn`
  - `congtythanhoattinh.org` / `www.congtythanhoattinh.org`
- **Stack**: WordPress 7.1.5 · PHP 8.3 (FPM) · MySQL 8 · Nginx + FastCGI Cache (`WP_TAD`) · Cloudflare Proxy · Let's Encrypt SSL (Certbot auto-renew)
- **Theme tùy biến**: `tad-charcoal` (0 plugin rác — tối ưu tốc độ & bảo mật)
