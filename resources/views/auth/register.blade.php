<x-layouts.auth title="Đăng ký">
    <form method="POST" action="{{ route('register.store') }}" novalidate class="space-y-4">
        @csrf
        <x-form-field name="name" label="Họ và tên" required autofocus autocomplete="name" />
        <x-form-field name="email" type="email" label="Email của bạn" required autocomplete="email" />
        <x-form-field name="phone" type="tel" label="Số điện thoại (tùy chọn)" autocomplete="tel" />
        <x-form-field name="password" type="password" label="Mật khẩu (ít nhất 8 ký tự)" required autocomplete="new-password" />
        <x-form-field name="password_confirmation" type="password" label="Xác nhận mật khẩu" required autocomplete="new-password" />

        <x-submit-button>Đăng ký</x-submit-button>
    </form>

    <x-slot:switch>Đã có tài khoản? <a href="{{ route('login') }}" class="font-bold text-brand hover:underline">Đăng nhập</a></x-slot:switch>
</x-layouts.auth>
