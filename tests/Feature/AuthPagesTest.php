<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_page_has_only_its_own_form(): void
    {
        $login = 'action="'.route('login.store').'"';
        $register = 'action="'.route('register.store').'"';

        $this->get('/dang-nhap')->assertOk()->assertSee($login, false)->assertDontSee($register, false);
        $this->get('/dang-ky')->assertOk()->assertSee($register, false)->assertDontSee($login, false);
    }

    public function test_register_errors_show_and_keep_old_input(): void
    {
        $this->followingRedirects()->from('/dang-ky')
            ->post('/dang-ky', ['name' => 'An', 'email' => 'sai-email'])
            ->assertOk()
            ->assertSee('id="email-error"', false)
            ->assertSee('value="An"', false);
    }

    public function test_locked_account_message_shows_on_login_page(): void
    {
        $this->actingAs(User::factory()->locked()->create())
            ->followingRedirects()->get('/')
            ->assertSee('id="email-error"', false)
            ->assertSee('Tài khoản đã bị khóa');
    }

    public function test_account_icon_links_to_login_for_guest_and_opens_menu_for_user(): void
    {
        $guest = Blade::render('<x-site-header />');
        $this->assertStringContainsString('href="'.route('login').'"', $guest);
        $this->assertStringNotContainsString(route('register'), $guest);
        $this->assertStringNotContainsString('Đăng xuất', $guest);

        $this->actingAs(User::factory()->create(['name' => 'Nguyễn Văn An']));
        $user = Blade::render('<x-site-header />');
        $this->assertStringContainsString('Nguyễn Văn An', $user);
        $this->assertStringContainsString('Đăng xuất', $user);
        $this->assertStringNotContainsString('href="'.route('login').'"', $user);
    }
}
