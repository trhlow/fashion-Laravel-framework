{{-- View tạm; giao diện Dashboard do Dinh làm ở bước 6.1, dữ liệu ở bước 6.3 --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị – {{ config('app.name') }}</title>
</head>
<body>
    <h1>Trang quản trị</h1>
    <p>Xin chào {{ auth()->user()->name }}.</p>
    <p><a href="{{ route('admin.orders.index') }}">Quản lý đơn hàng</a></p>
    <p><a href="{{ route('admin.users.index') }}">Quản lý người dùng</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
