{{-- View tạm của bước 3.2; bước 3.5 thay bằng giao diện của Dinh --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký – {{ config('app.name') }}</title>
</head>
<body>
    <h1>Đăng ký</h1>

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        <p>
            <label for="name">Họ tên</label><br>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="phone">Số điện thoại</label><br>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel">
            @error('phone') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="password">Mật khẩu</label><br>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="password_confirmation">Nhập lại mật khẩu</label><br>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </p>

        <button type="submit">Đăng ký</button>
    </form>

    <p>Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
</body>
</html>
