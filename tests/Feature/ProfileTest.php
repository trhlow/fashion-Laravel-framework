<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/tai-khoan')->assertRedirect(route('login'));
    }

    public function test_profile_page_shows_current_info(): void
    {
        $user = User::factory()->create(['name' => 'Nguyễn Văn An', 'phone' => '0901234567']);

        $this->actingAs($user)->get('/tai-khoan')
            ->assertOk()
            ->assertSee('value="Nguyễn Văn An"', false)
            ->assertSee('value="0901234567"', false);
    }

    public function test_user_updates_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/tai-khoan', [
            'name' => 'Tên mới',
            'email' => 'moi@example.com',
            'phone' => '0912345678',
            'role' => 'admin',
        ])->assertRedirect(route('profile.edit'))->assertSessionHas('status', 'Đã cập nhật hồ sơ.');

        $user->refresh();
        $this->assertSame('Tên mới', $user->name);
        $this->assertSame('moi@example.com', $user->email);
        $this->assertSame('0912345678', $user->phone);
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_cannot_take_another_users_email(): void
    {
        User::factory()->create(['email' => 'daco@example.com']);
        $user = User::factory()->create(['email' => 'an@example.com']);

        $this->actingAs($user)->put('/tai-khoan', ['name' => 'An', 'email' => 'daco@example.com'])
            ->assertSessionHasErrors(['email' => 'Email đã được sử dụng.']);

        $this->actingAs($user)->put('/tai-khoan', ['name' => 'An', 'email' => 'an@example.com'])
            ->assertSessionHasNoErrors();
    }

    public function test_user_changes_password_with_current_password(): void
    {
        $user = User::factory()->create(['password' => 'matkhaucu1']);

        $this->actingAs($user)->put('/tai-khoan/mat-khau', [
            'current_password' => 'matkhaucu1',
            'password' => 'matkhaumoi1',
            'password_confirmation' => 'matkhaumoi1',
        ])->assertRedirect(route('profile.edit'))->assertSessionHas('status', 'Đã đổi mật khẩu.');

        $this->assertTrue(Hash::check('matkhaumoi1', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'matkhaucu1']);

        $this->actingAs($user)->put('/tai-khoan/mat-khau', [
            'current_password' => 'sai',
            'password' => 'matkhaumoi1',
            'password_confirmation' => 'matkhaumoi1',
        ])->assertSessionHasErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);

        $this->assertTrue(Hash::check('matkhaucu1', $user->fresh()->password));
    }
}
