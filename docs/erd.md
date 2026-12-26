# ERD – VORA

12 bảng nghiệp vụ theo mục 7.1 của tài liệu nghiên cứu. Mọi bảng có `id` và `timestamps` (lược bớt trong sơ đồ). Tiền lưu số nguyên VNĐ. Các bảng Laravel tạo sẵn (`password_reset_tokens`, `sessions`, `cache`, `jobs`) không vẽ.

GitHub hiển thị khối Mermaid dưới đây thành sơ đồ. Muốn lấy ảnh cho báo cáo: dán vào https://mermaid.live rồi tải PNG/SVG.

```mermaid
erDiagram
    users ||--o{ addresses : "có"
    users ||--o{ orders : "đặt"
    users ||--o{ reviews : "viết"
    categories ||--o{ categories : "danh mục con"
    categories ||--o{ products : "chứa"
    brands |o--o{ products : "sản xuất"
    products ||--o{ product_variants : "có biến thể"
    products ||--o{ product_images : "có ảnh"
    products ||--o{ reviews : "được đánh giá"
    coupons |o--o{ orders : "áp dụng"
    orders ||--|{ order_items : "gồm"
    product_variants ||--o{ order_items : "được mua"
    order_items ||--o| reviews : "được đánh giá"

    users {
        string name
        string email UK
        string phone "NULL"
        string password
        string role "customer | admin"
        boolean is_active "mặc định 1"
    }
    addresses {
        bigint user_id FK
        string receiver_name
        string phone
        string address_line
        string ward
        string province
        boolean is_default "mặc định 0"
    }
    categories {
        bigint parent_id FK "NULL, tối đa 2 cấp"
        string name
        string slug UK
    }
    brands {
        string name
        string slug UK
        string logo "NULL"
    }
    products {
        bigint category_id FK
        bigint brand_id FK "NULL"
        string name
        string slug UK
        text description "NULL"
        string thumbnail "NULL"
        boolean is_featured
        boolean is_active
        timestamp deleted_at "SoftDeletes"
    }
    product_variants {
        bigint product_id FK
        string sku UK
        string size "UK cùng product_id, color"
        string color
        int price
        int sale_price "NULL, nhỏ hơn price"
        int stock "mặc định 0"
        boolean is_active
        timestamp deleted_at "SoftDeletes"
    }
    product_images {
        bigint product_id FK
        string path
        int sort_order "mặc định 0"
    }
    coupons {
        string code UK
        string type "percent | fixed"
        int value
        int min_order "mặc định 0"
        int usage_limit "NULL"
        int used_count "mặc định 0"
        timestamp starts_at "NULL"
        timestamp expires_at "NULL"
        boolean is_active
    }
    orders {
        bigint user_id FK
        string code UK
        string checkout_token UK
        bigint coupon_id FK "NULL"
        string coupon_code "NULL"
        string receiver_name
        string phone
        string shipping_address
        int subtotal
        int discount
        int shipping_fee
        int total
        string payment_method "cod | online"
        string payment_status
        string status
        text note "NULL"
        string cancel_reason "NULL"
        timestamp paid_at "NULL"
        timestamp delivered_at "NULL"
        timestamp cancelled_at "NULL"
    }
    order_items {
        bigint order_id FK
        bigint variant_id FK
        string product_name
        string sku
        string size
        string color
        int price
        int quantity
    }
    reviews {
        bigint user_id FK
        bigint product_id FK
        bigint order_item_id FK "UK"
        int rating "1 - 5"
        text comment "NULL"
        boolean is_approved "mặc định 0"
    }
    banners {
        string image
        string link "NULL"
        int sort_order
        boolean is_active "mặc định 1"
    }
```

## Thứ tự migration

`users` → `categories`, `brands` → `products` → `product_variants`, `product_images` → `addresses`, `coupons` → `orders` → `order_items` → `reviews`, `banners`.

Khóa ngoại tới dữ liệu đơn hàng dùng `RESTRICT`: không xóa dây chuyền. Người dùng bị khóa bằng `is_active`, không xóa.
