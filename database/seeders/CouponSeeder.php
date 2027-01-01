<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

// Mã mẫu để demo: hai mã dùng được, các mã còn lại để thử từng lý do bị từ chối. Chạy lại không tạo trùng.
class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            'VORA10' => ['type' => Coupon::TYPE_PERCENT, 'value' => 10],
            'GIAM50K' => ['type' => Coupon::TYPE_FIXED, 'value' => 50000, 'min_order' => 300000, 'usage_limit' => 100],
            'HETHAN' => ['type' => Coupon::TYPE_PERCENT, 'value' => 20, 'expires_at' => now()->subDay()],
            'SAPMO' => ['type' => Coupon::TYPE_PERCENT, 'value' => 15, 'starts_at' => now()->addMonth()],
            'DATAT' => ['type' => Coupon::TYPE_FIXED, 'value' => 30000, 'is_active' => false],
        ];

        foreach ($coupons as $code => $attributes) {
            Coupon::firstOrCreate(['code' => $code], $attributes);
        }

        // used_count không cho gán hàng loạt nên phải ghi riêng.
        $usedUp = Coupon::firstOrCreate(['code' => 'HETLUOT'], ['type' => Coupon::TYPE_FIXED, 'value' => 20000, 'usage_limit' => 1]);
        if ($usedUp->wasRecentlyCreated) {
            $usedUp->forceFill(['used_count' => 1])->save();
        }
    }
}
