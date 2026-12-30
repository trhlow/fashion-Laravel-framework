<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(fn (object $user, string $token) => (new MailMessage)
            ->subject('Đặt lại mật khẩu – '.config('app.name'))
            ->greeting('Xin chào '.$user->name.',')
            ->line('Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.')
            ->action('Đặt lại mật khẩu', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Đường dẫn có hiệu lực trong 60 phút. Nếu bạn không yêu cầu, hãy bỏ qua thư này.')
            ->salutation(config('app.name')));
    }
}
