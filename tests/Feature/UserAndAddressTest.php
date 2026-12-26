<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAndAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_defaults_to_active_customer(): void
    {
        $user = User::create([
            'name' => 'An',
            'email' => 'an@example.com',
            'password' => 'password123',
        ])->refresh();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertFalse($user->isAdmin());
    }

    public function test_role_and_is_active_cannot_be_mass_assigned(): void
    {
        $user = User::create([
            'name' => 'Hacker',
            'email' => 'h@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ])->refresh();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_user_has_many_addresses(): void
    {
        $user = User::factory()->create();
        $user->addresses()->create([
            'receiver_name' => 'An',
            'phone' => '0901234567',
            'address_line' => '12 Nguyễn Thiện Thành',
            'ward' => 'Phường 5',
            'province' => 'Vĩnh Long',
        ]);

        $address = $user->addresses()->first();
        $this->assertFalse($address->is_default);
        $this->assertTrue($address->user->is($user));
    }

    public function test_user_seeder_can_run_twice(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@vora.test')->count());
        $this->assertTrue(User::where('email', 'admin@vora.test')->first()->isAdmin());
        $this->assertFalse(User::where('email', 'bikhoa@vora.test')->first()->is_active);
        $this->assertSame(10, User::where('role', User::ROLE_CUSTOMER)->count());
    }
}
