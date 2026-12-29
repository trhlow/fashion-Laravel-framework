# Sơ đồ UML – VORA

Ba sơ đồ của bước 2.4, theo mục 4 và mục 8 của tài liệu nghiên cứu. GitHub hiển thị các khối Mermaid thành sơ đồ. Muốn lấy ảnh cho báo cáo: dán vào https://mermaid.live rồi tải PNG/SVG.

## 1. Use case

Mermaid không có loại sơ đồ use case riêng nên dùng flowchart: hình bo tròn là use case. Khách hàng làm được mọi việc của khách vãng lai. Chức năng có dấu (*) ở mức Nên có.

```mermaid
flowchart LR
    guest["👤 Khách vãng lai"]
    customer["👤 Khách hàng"]
    admin["👤 Quản trị viên"]

    subgraph shop["Cửa hàng VORA"]
        view(["Xem danh mục, sản phẩm"])
        search(["Tìm kiếm, lọc, sắp xếp"])
        cart(["Quản lý giỏ hàng"])
        register(["Đăng ký"])
        login(["Đăng nhập"])
        forgot(["Quên mật khẩu"])
        profile(["Cập nhật hồ sơ, đổi mật khẩu"])
        checkout(["Đặt hàng COD"])
        coupon(["Áp mã giảm giá *"])
        pay(["Thanh toán mô phỏng *"])
        history(["Xem lịch sử, chi tiết đơn"])
        cancel(["Hủy đơn chờ xác nhận"])
        review(["Đánh giá sản phẩm đã mua *"])
    end

    subgraph manage["Trang quản trị"]
        catalog(["Quản lý danh mục, thương hiệu"])
        product(["Quản lý sản phẩm, biến thể, tồn kho"])
        orders(["Quản lý đơn, chuyển trạng thái"])
        users(["Khóa, mở khóa tài khoản"])
        coupons(["Quản lý coupon *"])
        content(["Quản lý banner, duyệt đánh giá *"])
        dashboard(["Xem Dashboard *"])
    end

    customer -- "kế thừa" --> guest
    guest --- view
    guest --- search
    guest --- cart
    guest --- register
    guest --- login
    guest --- forgot
    customer --- profile
    customer --- checkout
    customer --- history
    customer --- review
    coupon -. "extend" .-> checkout
    pay -. "extend" .-> checkout
    cancel -. "extend" .-> history
    checkout -. "include" .-> login
    admin --- catalog
    admin --- product
    admin --- orders
    admin --- users
    admin --- coupons
    admin --- content
    admin --- dashboard
```

## 2. Sơ đồ hoạt động: đặt hàng COD

```mermaid
flowchart TD
    start((Bắt đầu)) --> open["Khách mở trang thanh toán"]
    open --> logged{"Đã đăng nhập?"}
    logged -- "Chưa" --> login["Đăng nhập"] --> empty
    logged -- "Rồi" --> empty{"Giỏ hàng trống?"}
    empty -- "Có" --> back["Quay lại giỏ hàng"] --> stop((Kết thúc))
    empty -- "Không" --> token["Tạo checkout_token, lưu vào session"]
    token --> fill["Khách nhập địa chỉ, nhấn Đặt hàng"]
    fill --> valid{"Dữ liệu hợp lệ?"}
    valid -- "Không" --> fieldError["Báo lỗi dưới từng ô"] --> fill
    valid -- "Có" --> exists{"Token đã có đơn?"}
    exists -- "Có" --> success
    exists -- "Chưa" --> lock["Mở transaction, khóa biến thể theo id tăng dần"]
    lock --> recheck{"Token vừa có đơn?"}
    recheck -- "Có" --> success
    recheck -- "Chưa" --> stock{"Còn bán và đủ tồn kho?"}
    stock -- "Không" --> rollback["Hoàn tác, giữ nguyên giỏ, báo lỗi"] --> fill
    stock -- "Có" --> price["Tính lại giá từ CSDL"]
    price --> create["Tạo orders, order_items; trừ tồn kho"]
    create --> commit["Commit, xóa giỏ hàng"]
    commit --> success["Hiển thị trang đặt hàng thành công"]
    success --> stop
```

## 3. Sơ đồ trạng thái đơn hàng

```mermaid
stateDiagram-v2
    state "Chờ xác nhận (pending)" as pending
    state "Đã xác nhận (confirmed)" as confirmed
    state "Đang giao (shipping)" as shipping
    state "Đã giao (delivered)" as delivered
    state "Đã hủy (cancelled)" as cancelled

    [*] --> pending : Đặt hàng / trừ tồn kho
    pending --> confirmed : Admin xác nhận
    pending --> cancelled : Khách hoặc admin hủy / hoàn tồn kho
    confirmed --> shipping : Admin giao hàng
    confirmed --> cancelled : Admin hủy / hoàn tồn kho
    shipping --> delivered : Giao thành công / đơn COD thành đã thanh toán
    shipping --> cancelled : Giao thất bại / hoàn tồn kho
    delivered --> [*]
    cancelled --> [*]
```
