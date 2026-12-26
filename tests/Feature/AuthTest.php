<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Theo các test case TC01, TC02, TC03, TC05, TC06 ở mục 9.6 của tài liệu nghiên cứu.
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/dang-nhap')->assertOk()->assertSee('Đăng nhập');
        $this->get('/dang-ky')->assertOk()->assertSee('Đăng ký');
    }

    // TC01
    public function test_register_creates_customer_with_hashed_password(): void
    {
        $this->post('/dang-ky', [
            'name' => 'Nguyễn Văn An',
            'email' => 'an@example.com',
            'phone' => '0901234567',
            'password' => 'matkhau123',
            'password_confirmation' => 'matkhau123',
            'role' => 'admin',
        ])->assertRedirect('/');

        $user = User::where('email', 'an@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotSame('matkhau123', $user->password);
        $this->assertTrue(Hash::check('matkhau123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    // TC02
    public function test_register_rejects_existing_email(): void
    {
        User::factory()->create(['email' => 'an@example.com']);

        $this->from('/dang-ky')->post('/dang-ky', [
            'name' => 'An',
            'email' => 'an@example.com',
            'password' => 'matkhau123',
            'password_confirmation' => 'matkhau123',
        ])->assertRedirect('/dang-ky')->assertSessionHasErrors(['email' => 'Email đã được sử dụng.']);

        $this->assertSame(1, User::where('email', 'an@example.com')->count());
        $this->assertGuest();
    }

    public function test_register_validates_phone_and_password_confirmation(): void
    {
        $this->post('/dang-ky', [
            'name' => 'An',
            'email' => 'an@example.com',
            'phone' => '12345',
            'password' => 'matkhau123',
            'password_confirmation' => 'khac',
        ])->assertSessionHasErrors(['phone', 'password']);

        $this->assertGuest();
    }

    public function test_customer_logs_in_and_goes_home(): void
    {
        User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhau123']);

        $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'matkhau123'])
            ->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_admin_logs_in_and_goes_to_admin(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'matkhau123']);

        $this->post('/dang-nhap', ['email' => 'admin@example.com', 'password' => 'matkhau123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Trang quản trị');
    }

    // TC03
    public function test_wrong_password_does_not_log_in(): void
    {
        User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhau123']);

        $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'sai-mat-khau'])
            ->assertSessionHasErrors(['email' => 'Email hoặc mật khẩu không đúng.']);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_attempts(): void
    {
        User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhau123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'sai']);
        }

        $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'matkhau123'])
            ->assertStatus(429);
        $this->assertGuest();
    }

    public function test_locked_account_cannot_log_in(): void
    {
        User::factory()->locked()->create(['email' => 'khoa@example.com', 'password' => 'matkhau123']);

        $this->post('/dang-nhap', ['email' => 'khoa@example.com', 'password' => 'matkhau123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // TC06
    public function test_user_locked_while_logged_in_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->get('/')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    // TC05
    public function test_customer_cannot_open_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_guest_is_sent_to_login_from_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_logout_ends_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/dang-xuat')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
