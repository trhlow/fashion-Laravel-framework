<x-layouts.auth title="Đăng nhập">
    <form method="POST" action="{{ route('login.store') }}" novalidate class="space-y-5">
        @csrf
        <x-form-field name="email" type="email" label="Email của bạn" required autofocus autocomplete="email" />
        <x-form-field name="password" type="password" label="Mật khẩu" required autocomplete="current-password" />

        <label class="flex w-fit cursor-pointer items-center gap-3 text-sm">
            <input type="checkbox" name="remember" value="1" class="size-4 accent-brand" @checked(old('remember'))>
            Ghi nhớ đăng nhập
        </label>

        <p class="text-sm"><a href="{{ route('password.request') }}" class="font-bold text-brand hover:underline">Quên mật khẩu?</a></p>

        <x-submit-button>Đăng nhập</x-submit-button>
    </form>

    <x-slot:switch>Chưa có tài khoản? <a href="{{ route('register') }}" class="font-bold text-brand hover:underline">Đăng ký</a></x-slot:switch>
</x-layouts.auth>
