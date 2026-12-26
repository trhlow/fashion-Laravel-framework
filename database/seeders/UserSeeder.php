<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Tài khoản mẫu để demo, mật khẩu đều là "password". Chạy lại nhiều lần không bị trùng email.
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->createOnce('admin@vora.test', 'Quản trị viên', fn ($factory) => $factory->admin());

        $customer = $this->createOnce('khach@vora.test', 'Nguyễn Văn An', fn ($factory) => $factory);
        if ($customer->addresses()->doesntExist()) {
            $customer->addresses()->create([
                'receiver_name' => 'Nguyễn Văn An',
                'phone' => '0901234567',
                'address_line' => '126 Nguyễn Thiện Thành',
                'ward' => 'Phường Hòa Thuận',
                'province' => 'Vĩnh Long',
                'is_default' => true,
            ]);
        }

        $this->createOnce('bikhoa@vora.test', 'Tài khoản bị khóa', fn ($factory) => $factory->locked());

        $missing = 10 - User::where('role', User::ROLE_CUSTOMER)->count();
        if ($missing > 0) {
            User::factory($missing)->create();
        }
    }

    private function createOnce(string $email, string $name, callable $state): User
    {
        return User::where('email', $email)->first()
            ?? $state(User::factory())->create(['email' => $email, 'name' => $name]);
    }
}
