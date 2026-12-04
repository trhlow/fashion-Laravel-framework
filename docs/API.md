# Hợp đồng API – Shop Online

Ranh giới giữa frontend (Dinh) và backend (Long, Bảo). Muốn đổi tên trường, endpoint hay mã lỗi thì sửa file này trong một Pull Request và báo cả nhóm **trước** khi sửa code.

Cột **Phụ trách** cho biết ai làm endpoint đó ở backend. Cột **Bước** khớp với bảng thứ tự thực hiện trong tài liệu nghiên cứu.

## 1. Quy ước chung

| Mục | Quy ước |
| --- | --- |
| Địa chỉ gốc | `http://localhost:8000/api` (frontend đọc từ `VITE_API_URL`) |
| Header gửi lên | `Accept: application/json`; có đăng nhập thì thêm `Authorization: Bearer <token>` |
| Định dạng | JSON, tên trường `snake_case` |
| Tiền | Số nguyên VNĐ, không có phần thập phân: `459000` |
| Ngày giờ | ISO 8601 có múi giờ: `2026-12-18T09:30:00+07:00` |
| Ảnh | URL đầy đủ, ví dụ `http://localhost:8000/storage/products/ao-thun-1.jpg` |
| Upload file | `multipart/form-data` |
| Đăng nhập | Token Sanctum lấy từ `/auth/login` hoặc `/auth/register`, frontend tự lưu (localStorage) |
| Quyền | `—` ai cũng gọi được · `user` cần token · `admin` cần token của tài khoản `role = admin` |

### Một đối tượng

Bọc trong `data`:

```json
{ "data": { "id": 1, "name": "Áo thun basic" } }
```

### Danh sách có phân trang

Mặc định 12 dòng một trang, đổi bằng `?per_page=` (tối đa 50), chọn trang bằng `?page=`:

```json
{
  "data": [ { "id": 1 }, { "id": 2 } ],
  "links": { "first": "…?page=1", "last": "…?page=5", "prev": null, "next": "…?page=2" },
  "meta": { "current_page": 1, "last_page": 5, "per_page": 12, "total": 54 }
}
```

### Lỗi

| Mã | Khi nào | Nội dung |
| --- | --- | --- |
| 401 | Thiếu token hoặc token hết hạn | `{ "message": "Unauthenticated." }` |
| 403 | Không đủ quyền, tài khoản bị khóa | `{ "message": "…" }` |
| 404 | Không tìm thấy | `{ "message": "…" }` |
| 422 | Dữ liệu gửi lên sai | Xem mẫu dưới |

```json
{
  "message": "Email đã được sử dụng.",
  "errors": {
    "email": ["Email đã được sử dụng."],
    "password": ["Mật khẩu phải có ít nhất 8 ký tự."]
  }
}
```

Frontend hiện `errors.<tên trường>[0]` dưới ô nhập tương ứng.

### Trạng thái đơn hàng

| `status` | Hiển thị | Ai chuyển |
| --- | --- | --- |
| `pending` | Chờ xác nhận | Hệ thống, khi đặt hàng |
| `confirmed` | Đã xác nhận | Admin |
| `shipping` | Đang giao | Admin |
| `delivered` | Đã giao | Admin |
| `cancelled` | Đã hủy | Khách (khi còn `pending`) hoặc admin |

`payment_status`: `unpaid` (chưa thanh toán) · `paid` (đã thanh toán) · `failed` (thanh toán lỗi).
`payment_method`: `cod` (trả khi nhận hàng) · `online` (thanh toán mô phỏng).

## 2. Đối tượng dùng chung

### User

```json
{
  "id": 7,
  "name": "Nguyễn Văn An",
  "email": "an@example.com",
  "phone": "0901234567",
  "role": "customer",
  "is_active": true,
  "created_at": "2026-12-10T08:00:00+07:00"
}
```

`role`: `customer` hoặc `admin`.

### Address

```json
{
  "id": 3,
  "receiver_name": "Nguyễn Văn An",
  "phone": "0901234567",
  "address_line": "12 Nguyễn Thiện Thành",
  "ward": "Phường 5",
  "province": "Vĩnh Long",
  "is_default": true
}
```

### Product (trong danh sách)

```json
{
  "id": 15,
  "name": "Áo thun basic cổ tròn",
  "slug": "ao-thun-basic-co-tron",
  "thumbnail": "http://localhost:8000/storage/products/ao-thun-basic.jpg",
  "base_price": 199000,
  "sale_price": 159000,
  "category": { "id": 4, "name": "Áo thun", "slug": "ao-thun" },
  "brand": { "id": 2, "name": "Basic Wear", "slug": "basic-wear" },
  "rating_avg": 4.5,
  "rating_count": 12,
  "in_stock": true
}
```

`sale_price` là `null` khi không giảm giá. Giá hiển thị = `sale_price ?? base_price`.

### Product (chi tiết)

Thêm các trường sau vào đối tượng trên:

```json
{
  "description": "Chất cotton 100%, form regular…",
  "images": [
    { "id": 51, "url": "http://localhost:8000/storage/products/ao-thun-basic-1.jpg" }
  ],
  "variants": [
    { "id": 101, "sku": "ATB-TRANG-M", "size": "M", "color": "Trắng", "price": 159000, "stock": 8 },
    { "id": 102, "sku": "ATB-TRANG-L", "size": "L", "color": "Trắng", "price": 159000, "stock": 0 }
  ],
  "sizes": ["S", "M", "L", "XL"],
  "colors": ["Trắng", "Đen"]
}
```

Khách chọn size + màu → frontend tìm `variant` tương ứng → lấy `variant.id` và `variant.price`. `stock = 0` thì không cho thêm vào giỏ.

### Order

```json
{
  "id": 30,
  "code": "DH20261218001",
  "status": "pending",
  "status_label": "Chờ xác nhận",
  "payment_method": "cod",
  "payment_status": "unpaid",
  "receiver_name": "Nguyễn Văn An",
  "phone": "0901234567",
  "shipping_address": "12 Nguyễn Thiện Thành, Phường 5, Vĩnh Long",
  "note": "Giao giờ hành chính",
  "subtotal": 318000,
  "discount": 30000,
  "shipping_fee": 30000,
  "total": 318000,
  "coupon_code": "GIAM30K",
  "items": [
    {
      "variant_id": 101,
      "product_slug": "ao-thun-basic-co-tron",
      "product_name": "Áo thun basic cổ tròn",
      "thumbnail": "http://localhost:8000/storage/products/ao-thun-basic.jpg",
      "size": "M",
      "color": "Trắng",
      "price": 159000,
      "quantity": 2,
      "line_total": 318000
    }
  ],
  "can_cancel": true,
  "created_at": "2026-12-18T09:30:00+07:00"
}
```

`total = subtotal - discount + shipping_fee`. Tên, size, màu, giá trong `items` là bản chép lúc mua, admin sửa sản phẩm cũng không đổi.

## 3. Tài khoản – Long

| Phương thức | Đường dẫn | Quyền | Gửi lên | Trả về | Bước |
| --- | --- | --- | --- | --- | --- |
| POST | `/auth/register` | — | `name`, `email`, `password`, `password_confirmation`, `phone`? | 201 `{ "data": { "user": User, "token": "…" } }` | 3 |
| POST | `/auth/login` | — | `email`, `password` | `{ "data": { "user": User, "token": "…" } }`; sai mật khẩu → 422; bị khóa → 403 | 3 |
| POST | `/auth/logout` | user | — | 204, token hiện tại bị hủy | 3 |
| GET | `/me` | user | — | User | 3 |
| PUT | `/me` | user | `name`, `phone` | User | 4 |
| PUT | `/me/password` | user | `current_password`, `password`, `password_confirmation` | 204 | 4 |
| POST | `/auth/forgot-password` | — | `email` | 200 `{ "message": "…" }` (thư ghi vào log, không gửi thật) | 4 |
| POST | `/auth/reset-password` | — | `token`, `email`, `password`, `password_confirmation` | 200 `{ "message": "…" }` | 4 |
| GET | `/me/addresses` | user | — | `{ "data": [Address] }` | 4 |
| POST | `/me/addresses` | user | các trường của Address (trừ `id`) | 201 Address | 4 |
| PUT | `/me/addresses/{id}` | user | như trên | Address | 4 |
| DELETE | `/me/addresses/{id}` | user | — | 204 | 4 |

## 4. Sản phẩm và nội dung công khai – Bảo

| Phương thức | Đường dẫn | Quyền | Tham số | Trả về | Bước |
| --- | --- | --- | --- | --- | --- |
| GET | `/categories` | — | — | `{ "data": [ { "id", "name", "slug", "children": [ … ] } ] }` (danh mục 2 cấp) | 4 |
| GET | `/brands` | — | — | `{ "data": [ { "id", "name", "slug", "logo" } ] }` | 4 |
| GET | `/banners` | — | — | `{ "data": [ { "id", "image", "link" } ] }` (chỉ banner đang bật, đã sắp thứ tự) | 6 |
| GET | `/products` | — | `category` (slug, gồm cả danh mục con), `brand` (slug), `search`, `min_price`, `max_price`, `size`, `color`, `sort` = `newest` (mặc định) · `price_asc` · `price_desc` · `best_selling`, `page`, `per_page` | Danh sách phân trang Product | 4 |
| GET | `/products/{slug}` | — | — | Product chi tiết | 4 |
| GET | `/products/{slug}/reviews` | — | `page` | Phân trang `{ "id", "user_name", "rating", "comment", "created_at" }` (chỉ đánh giá đã duyệt) | 6 |
| POST | `/products/{slug}/reviews` | user | `rating` (1–5), `comment` | 201; chưa mua sản phẩm → 403 | 6 |
| POST | `/coupons/check` | user | `code`, `subtotal` | `{ "data": { "code", "discount": 30000 } }`; mã sai/hết hạn/chưa đủ giá trị → 422 | 6 |

## 5. Đơn hàng – Long

Giỏ hàng nằm ở frontend (localStorage, dạng `[{ "variant_id", "quantity" }]`). Backend không có API giỏ hàng; khi đặt hàng, backend tự lấy lại giá và kiểm tra tồn kho, không dùng giá do frontend gửi.

| Phương thức | Đường dẫn | Quyền | Gửi lên | Trả về | Bước |
| --- | --- | --- | --- | --- | --- |
| POST | `/orders` | user | `items`: `[{ "variant_id", "quantity" }]`, `address_id` **hoặc** (`receiver_name`, `phone`, `shipping_address`), `payment_method`, `coupon_code`?, `note`? | 201 Order; hết hàng → 422 với `errors.items` | 5 |
| POST | `/orders/{code}/pay` | user | `result` = `success` · `fail` | Order (chỉ cho đơn `online` đang `unpaid`) | 5 |
| GET | `/orders` | user | `page` | Phân trang Order của chính mình, mới nhất trước | 5 |
| GET | `/orders/{code}` | user | — | Order (đơn người khác → 404) | 5 |
| POST | `/orders/{code}/cancel` | user | — | Order; đơn không còn `pending` → 422 | 5 |

Thanh toán mô phỏng: sau khi tạo đơn `online`, frontend mở trang giả lập có hai nút **Thanh toán thành công** / **Thất bại** và gọi `/orders/{code}/pay`. Không gọi cổng thanh toán thật.

## 6. Quản trị – tiền tố `/admin`, quyền admin

### Long

| Phương thức | Đường dẫn | Gửi lên / tham số | Trả về | Bước |
| --- | --- | --- | --- | --- |
| GET | `/admin/orders` | `status`, `search` (mã đơn, tên, SĐT), `page` | Phân trang Order | 6 |
| GET | `/admin/orders/{id}` | — | Order + `user` | 6 |
| PATCH | `/admin/orders/{id}/status` | `status` | Order; chuyển sai thứ tự (ví dụ `delivered` → `pending`) → 422 | 6 |
| GET | `/admin/users` | `search`, `page` | Phân trang User | 6 |
| PATCH | `/admin/users/{id}` | `is_active` | User; không tự khóa chính mình → 422 | 6 |

### Bảo

| Phương thức | Đường dẫn | Gửi lên / tham số | Trả về | Bước |
| --- | --- | --- | --- | --- |
| GET, POST | `/admin/categories` | `name`, `parent_id`? | Danh sách / 201 | 5 |
| PUT, DELETE | `/admin/categories/{id}` | như trên | Category / 204; còn sản phẩm → 422 | 5 |
| GET, POST | `/admin/brands` | `name`, `logo` (file)? | Danh sách / 201 | 5 |
| PUT, DELETE | `/admin/brands/{id}` | như trên | Brand / 204 | 5 |
| GET | `/admin/products` | `search`, `category`, `page` | Phân trang Product (cả sản phẩm đang ẩn) | 5 |
| POST | `/admin/products` | `name`, `category_id`, `brand_id`, `description`, `base_price`, `sale_price`?, `is_active`, `thumbnail` (file) | 201 Product chi tiết | 5 |
| PUT, DELETE | `/admin/products/{id}` | như trên | Product / 204 | 5 |
| POST | `/admin/products/{id}/variants` | `size`, `color`, `sku`, `price`, `stock` | 201 variant; trùng size + màu → 422 | 5 |
| PUT, DELETE | `/admin/variants/{id}` | như trên | variant / 204 | 5 |
| POST | `/admin/products/{id}/images` | `images[]` (nhiều file, mỗi file ≤ 2 MB, jpg/png/webp) | 201 `{ "data": [ { "id", "url" } ] }` | 5 |
| DELETE | `/admin/images/{id}` | — | 204 | 5 |
| GET, POST | `/admin/coupons` | `code`, `type` (`percent`/`fixed`), `value`, `min_order`, `usage_limit`, `expires_at` | Danh sách / 201 | 6 |
| PUT, DELETE | `/admin/coupons/{id}` | như trên | Coupon / 204 | 6 |
| GET | `/admin/reviews` | `is_approved`, `page` | Phân trang review | 6 |
| PATCH, DELETE | `/admin/reviews/{id}` | `is_approved` | Review / 204 | 6 |
| GET, POST | `/admin/banners` | `image` (file), `link`, `sort_order`, `is_active` | Danh sách / 201 | 6 |
| PUT, DELETE | `/admin/banners/{id}` | như trên | Banner / 204 | 6 |
| GET | `/admin/stats/revenue` | `from`, `to` (YYYY-MM-DD), `group` = `day` · `month` | `{ "data": [ { "period": "2026-12-18", "orders": 5, "revenue": 1590000 } ] }` (chỉ tính đơn `delivered`) | 7 |
| GET | `/admin/stats/top-products` | `limit` (mặc định 5), `from`, `to` | `{ "data": [ { "product_id", "name", "quantity_sold", "revenue" } ] }` | 7 |
| GET | `/admin/stats/summary` | — | `{ "data": { "orders_today", "revenue_month", "pending_orders", "customers" } }` | 7 |
