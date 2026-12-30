<x-layouts.auth title="Đặt lại mật khẩu">
    <form method="POST" action="{{ route('password.update') }}" novalidate class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-form-field name="email" type="email" label="Email của bạn" :value="$email" required autocomplete="email" />
        <x-form-field name="password" type="password" label="Mật khẩu mới (ít nhất 8 ký tự)" required autofocus autocomplete="new-password" />
        <x-form-field name="password_confirmation" type="password" label="Nhập lại mật khẩu mới" required autocomplete="new-password" />

        <x-submit-button>Đặt lại mật khẩu</x-submit-button>
    </form>

    <x-slot:switch><a href="{{ route('login') }}" class="font-bold text-brand hover:underline">Quay lại đăng nhập</a></x-slot:switch>
</x-layouts.auth>
