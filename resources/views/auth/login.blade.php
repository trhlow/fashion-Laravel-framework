{{-- View tạm của bước 3.2; bước 3.5 thay bằng giao diện của Dinh --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập – {{ config('app.name') }}</title>
</head>
<body>
    <h1>Đăng nhập</h1>

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            @error('email') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="password">Mật khẩu</label><br>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password') <br><small role="alert">{{ $message }}</small> @enderror
        </p>

        <p>
            <label><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label>
        </p>

        <button type="submit">Đăng nhập</button>
    </form>

    <p>Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
</body>
</html>
