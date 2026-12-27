# VORA

Đồ án môn Phát triển ứng dụng web với mã nguồn mở (ĐH Trà Vinh, GVHD ThS. Phạm Thị Trúc Mai).

- Mã đề tài: 01
- Đề tài: Xây dựng ứng dụng web bán hàng thời trang trực tuyến sử dụng Laravel framework
- Nhóm: Trần Phú Dinh (110123007), Khưu Gia Bảo (110123004), Trần Hoàng Long (110123025) — DA23TTA

## Yêu cầu

| Công cụ | Phiên bản |
| --- | --- |
| XAMPP | PHP 8.2 trở lên, MySQL/MariaDB |
| Composer | 2.x |
| Node.js | 20 trở lên |
| Git | bất kỳ |

Dự án dùng Laravel 12 để chạy được trên XAMPP bản PHP 8.2.

Trong `C:\xampp\php\php.ini`, bỏ dấu `;` ở đầu hai dòng `extension=zip` và `extension=intl`.

## Cài đặt lần đầu

1. Bật **MySQL** trong XAMPP Control Panel, vào phpMyAdmin tạo database `VORA_DB` (collation `utf8mb4_unicode_ci`).
2. Chạy:

```bash
git clone https://github.com/trhlow/fashion-Laravel-framework.git
cd fashion-Laravel-framework
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

3. Mở http://127.0.0.1:8000

Nếu MySQL có mật khẩu root, sửa `DB_PASSWORD` trong `.env`.

## Mỗi lần kéo code mới

```bash
git pull
composer install
php artisan migrate
npm install
npm run build
```

## Quy ước làm việc

- Không commit thẳng lên `main`. Mỗi người làm trên nhánh riêng (`dinh/...`, `bao/...`, `long/...`), gộp vào `main` qua Pull Request.
- Review chéo: Dinh review Bảo, Bảo review Long, Long review Dinh.
- Migration đã gộp vào `main` thì không sửa nữa; cần đổi cột thì tạo migration mới.
- Không commit file `.env`.
