<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_forgot_password(): void
    {
        $this->get('/dang-nhap')->assertSee(route('password.request'), false);
        $this->get('/quen-mat-khau')->assertOk()->assertSee('action="'.route('password.email').'"', false);
    }

    // TC04
    public function test_user_can_reset_password_with_emailed_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhaucu1']);

        $this->post('/quen-mat-khau', ['email' => 'an@example.com'])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use (&$token, $user) {
            $token = $mail->token;
            $message = $mail->toMail($user);

            return $message->subject === 'Đặt lại mật khẩu – '.config('app.name')
                && str_contains($message->actionUrl, '/dat-lai-mat-khau/'.$token);
        });

        $this->get('/dat-lai-mat-khau/'.$token.'?email=an@example.com')
            ->assertOk()->assertSee('value="an@example.com"', false);

        $this->post('/dat-lai-mat-khau', [
            'token' => $token,
            'email' => 'an@example.com',
            'password' => 'matkhaumoi1',
            'password_confirmation' => 'matkhaumoi1',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('matkhaumoi1', $user->fresh()->password));

        $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'matkhaumoi1'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_unknown_email_gets_the_same_message(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'an@example.com']);

        $known = $this->post('/quen-mat-khau', ['email' => 'an@example.com'])->getSession()->get('status');
        $unknown = $this->post('/quen-mat-khau', ['email' => 'khongco@example.com'])->getSession()->get('status');

        $this->assertSame($known, $unknown);
        Notification::assertCount(1);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhaucu1']);

        $this->post('/dat-lai-mat-khau', [
            'token' => 'sai-token',
            'email' => 'an@example.com',
            'password' => 'matkhaumoi1',
            'password_confirmation' => 'matkhaumoi1',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('matkhaucu1', $user->fresh()->password));
    }
}
