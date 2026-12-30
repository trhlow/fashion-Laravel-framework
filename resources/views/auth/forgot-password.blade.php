<x-layouts.auth title="Quên mật khẩu">
    <p class="mb-5 text-sm text-muted">Nhập email đã đăng ký, chúng tôi sẽ gửi đường dẫn để bạn đặt mật khẩu mới.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate class="space-y-5">
        @csrf
        <x-form-field name="email" type="email" label="Email của bạn" required autofocus autocomplete="email" />

        <x-submit-button>Gửi đường dẫn</x-submit-button>
    </form>

    <x-slot:switch>Nhớ mật khẩu rồi? <a href="{{ route('login') }}" class="font-bold text-brand hover:underline">Đăng nhập</a></x-slot:switch>
</x-layouts.auth>
