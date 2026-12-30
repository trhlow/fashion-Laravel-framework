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
php artisan storage:link
php artisan migrate
php artisan db:seed
npm install
npm run build
```

3. Sửa `APP_URL` trong `.env` cho đúng địa chỉ mở trang. Sai địa chỉ này thì ảnh sản phẩm không hiện.

| Cách chạy | `APP_URL` |
| --- | --- |
| `php artisan serve` | `http://127.0.0.1:8000` |
| Apache của XAMPP, dự án nằm trong `htdocs/VORA` | `http://localhost/VORA/public` |

Nếu Apache dùng cổng khác 80 thì thêm cổng vào, ví dụ `http://localhost:8080/VORA/public`.

4. Mở đúng địa chỉ vừa đặt. Dùng `php artisan serve` thì phải chạy lệnh đó trước; dùng Apache thì chỉ cần bật **Apache** và **MySQL**.

Không chạy `php artisan config:cache` trên máy phát triển: cấu hình đã lưu có thể khiến `php artisan test` chạy vào `VORA_DB` và xóa dữ liệu.

Nếu MySQL có mật khẩu root, sửa `DB_PASSWORD` trong `.env`.

## Mỗi lần kéo code mới

```bash
git pull
composer install
php artisan migrate
npm install
npm run build
```

Chưa có sản phẩm mẫu hoặc ảnh sản phẩm không hiện thì chạy thêm (chạy lại nhiều lần không bị trùng):

```bash
php artisan storage:link
php artisan db:seed --class=CatalogSeeder
```

## Quy ước làm việc

- Không commit thẳng lên `main`. Mỗi người làm trên nhánh riêng (`dinh/...`, `bao/...`, `long/...`), gộp vào `main` qua Pull Request.
- Review chéo: Dinh review Bảo, Bảo review Long, Long review Dinh.
- Migration đã gộp vào `main` thì không sửa nữa; cần đổi cột thì tạo migration mới.
- Không commit file `.env`.
