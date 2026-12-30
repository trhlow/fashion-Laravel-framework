<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_user_management(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin/nguoi-dung')->assertForbidden();
        $this->actingAs($customer)->patch('/admin/nguoi-dung/'.$customer->id, ['is_active' => 0])->assertForbidden();
        $this->assertTrue($customer->fresh()->is_active);
    }

    public function test_admin_lists_and_searches_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['name' => 'Nguyễn Văn An', 'email' => 'an@example.com']);
        User::factory()->create(['name' => 'Trần Thị Bình', 'email' => 'binh@example.com', 'phone' => '0987654321']);

        $this->actingAs($admin)->get('/admin/nguoi-dung')
            ->assertOk()->assertSee('an@example.com')->assertSee('binh@example.com');

        $this->actingAs($admin)->get('/admin/nguoi-dung?q=0987654321')
            ->assertOk()->assertSee('binh@example.com')->assertDontSee('an@example.com');
    }

    // TC06
    public function test_locked_customer_is_logged_out_and_cannot_log_back_in(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['email' => 'an@example.com', 'password' => 'matkhau123']);

        $this->actingAs($customer)->get('/')->assertOk();

        $this->actingAs($admin)->patch('/admin/nguoi-dung/'.$customer->id, ['is_active' => 0])
            ->assertSessionHas('status', 'Đã khóa tài khoản an@example.com.');
        $this->assertFalse($customer->fresh()->is_active);

        $this->actingAs($customer->fresh())->get('/')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/dang-nhap', ['email' => 'an@example.com', 'password' => 'matkhau123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_unlocks_customer(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->locked()->create();

        $this->actingAs($admin)->patch('/admin/nguoi-dung/'.$customer->id, ['is_active' => 1])->assertRedirect();

        $this->assertTrue($customer->fresh()->is_active);
    }

    public function test_admin_accounts_cannot_be_locked(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch('/admin/nguoi-dung/'.$admin->id, ['is_active' => 0])->assertForbidden();
        $this->actingAs($admin)->patch('/admin/nguoi-dung/'.$otherAdmin->id, ['is_active' => 0])->assertForbidden();

        $this->assertTrue($admin->fresh()->is_active);
        $this->assertTrue($otherAdmin->fresh()->is_active);
    }

    public function test_is_active_must_be_boolean(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $this->actingAs($admin)->patch('/admin/nguoi-dung/'.$customer->id, ['is_active' => 'abc'])
            ->assertSessionHasErrors('is_active');
    }
}
