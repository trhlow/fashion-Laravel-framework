<x-layouts.app title="Tài khoản của tôi">
    <div class="site-container max-w-xl py-10">
        <h1 class="mb-8 font-heading text-3xl font-bold">Tài khoản của tôi</h1>

        <section aria-labelledby="profile-title" class="mb-10">
            <h2 id="profile-title" class="mb-4 font-heading text-xl font-bold">Thông tin cá nhân</h2>
            <form method="POST" action="{{ route('profile.update') }}" novalidate class="space-y-4">
                @csrf
                @method('PUT')
                <x-form-field name="name" label="Họ và tên" :value="$user->name" required autocomplete="name" />
                <x-form-field name="email" type="email" label="Email" :value="$user->email" required autocomplete="email" />
                <x-form-field name="phone" type="tel" label="Số điện thoại (tùy chọn)" :value="$user->phone" autocomplete="tel" />

                <x-submit-button>Lưu thông tin</x-submit-button>
            </form>
        </section>

        <section aria-labelledby="password-title">
            <h2 id="password-title" class="mb-4 font-heading text-xl font-bold">Đổi mật khẩu</h2>
            <form method="POST" action="{{ route('profile.password') }}" novalidate class="space-y-4">
                @csrf
                @method('PUT')
                <x-form-field name="current_password" type="password" label="Mật khẩu hiện tại" required autocomplete="current-password" />
                <x-form-field name="password" type="password" label="Mật khẩu mới (ít nhất 8 ký tự)" required autocomplete="new-password" />
                <x-form-field name="password_confirmation" type="password" label="Nhập lại mật khẩu mới" required autocomplete="new-password" />

                <x-submit-button>Đổi mật khẩu</x-submit-button>
            </form>
        </section>
    </div>
</x-layouts.app>
