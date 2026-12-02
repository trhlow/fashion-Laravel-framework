# Shop Online – Hướng dẫn cài đặt

### Đề tài: `Xây dựng ứng dụng web bán hàng thời trang trực tuyến sử dụng Laravel framework`

## Cấu trúc dự án
```
shop-online/
├── backend/                  Laravel 13 – REST API + MySQL (cổng 8000)
│   ├── app/                  Models, Controllers...
│   ├── config/cors.php       Cho phép frontend gọi API
│   ├── database/             Migrations, Seeders
│   ├── routes/api.php        Các endpoint /api/...
│   ├── routes/web.php        Trang gốc trả JSON thông tin API
│   └── .env                  Cấu hình CSDL MySQL XAMPP
└── frontend/                 React 19 + Bootstrap 5 + Vite (cổng 5173)
    ├── index.html
    ├── src/main.jsx          Điểm vào (import Bootstrap, Router)
    ├── src/components/       App, Header, Footer
    ├── src/pages/            Home, NotFound
    ├── src/services/api.js   Axios gọi API backend
    └── .env                  VITE_API_URL=http://localhost:8000/api
```

## Yêu cầu
- XAMPP có **PHP ≥ 8.3** (Laravel 13 yêu cầu). Kiểm tra: `E:\XAMPP\php\php.exe -v`
- Composer: https://getcomposer.org
- Node.js (kèm npm): https://nodejs.org

## Chạy lần đầu
1. Mở **XAMPP Control Panel**, Start **MySQL** (và Apache nếu dùng phpMyAdmin).
2. Vào http://localhost:8080/phpmyadmin, tạo CSDL `shop_online`, collation `utf8mb4_unicode_ci`.
3. Backend – terminal tại `shop-online\backend`:
   ```
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```
   → API chạy tại http://localhost:8000 (thử http://localhost:8000/api/health)
4. Frontend – terminal khác tại `shop-online\frontend`:
   ```
   npm install
   npm run dev
   ```
   → Mở http://localhost:5173. Trang chủ hiện "Đã kết nối backend Laravel" là thành công.

## Cấu hình
`backend/.env`:
```
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:5173
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop_online
DB_USERNAME=root
DB_PASSWORD=
```
`frontend/.env`:
```
VITE_API_URL=http://localhost:8000/api
```
Nếu đổi cổng của backend hoặc frontend, sửa lại cả hai file cho khớp.
