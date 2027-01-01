<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

// Đơn mẫu đủ các trạng thái cho trang đơn hàng và Dashboard; phải chạy sau User, Catalog và CouponSeeder.
// Đơn được tạo qua OrderService nên tồn kho và lượt coupon luôn khớp. Chạy lại không tạo trùng nhờ checkout_token cố định.
class OrderSeeder extends Seeder
{
    public function run(OrderService $orders): void
    {
        $customers = User::where('role', User::ROLE_CUSTOMER)->where('is_active', true)->orderBy('id')->limit(5)->get();
        $variants = ProductVariant::where('is_active', true)->where('stock', '>=', 10)
            ->whereHas('product', fn ($query) => $query->active())
            ->orderBy('id')->get()->unique('product_id')->take(8)->values();

        if ($customers->isEmpty() || $variants->isEmpty()) {
            return;
        }

        // [số ngày trước, trạng thái cuối, phương thức, mã giảm giá]
        $samples = [
            [40, 'delivered', 'cod', null],
            [33, 'delivered', 'online', 'VORA10'],
            [20, 'delivered', 'cod', null],
            [16, 'cancelled', 'cod', null],
            [12, 'delivered', 'cod', 'VORA10'],
            [9, 'delivered', 'online', null],
            [6, 'delivered', 'cod', null],
            [4, 'cancelled', 'online', null],
            [3, 'shipping', 'cod', null],
            [2, 'confirmed', 'online', null],
            [1, 'pending', 'cod', 'VORA10'],
            [0, 'pending', 'online', null],
        ];

        try {
            foreach ($samples as $i => [$days, $status, $method, $coupon]) {
                $token = 'don-mau-'.($i + 1);
                if (Order::where('checkout_token', $token)->exists()) {
                    continue;
                }

                // Lùi đồng hồ để created_at, paid_at, delivered_at rải đều trong các tuần trước.
                Carbon::setTestNow(now()->subDays($days));

                $customer = $customers[$i % $customers->count()];
                $lines = [
                    $variants[$i % $variants->count()]->id => 1 + $i % 2,
                    $variants[($i + 3) % $variants->count()]->id => 1,
                ];
                $order = $orders->place($customer, $lines, [
                    'receiver_name' => $customer->name,
                    'phone' => '0901234567',
                    'address_line' => '126 Nguyễn Thiện Thành',
                    'ward' => 'Phường Hòa Thuận',
                    'province' => 'Vĩnh Long',
                    'payment_method' => $method,
                    'checkout_token' => $token,
                ], $coupon);

                if ($method === Order::METHOD_ONLINE && $status !== Order::STATUS_PENDING) {
                    $orders->recordPayment($order, true);
                }

                $steps = match ($status) {
                    'delivered' => ['confirmed', 'shipping', 'delivered'],
                    'shipping' => ['confirmed', 'shipping'],
                    'pending' => [],
                    default => [$status],
                };
                foreach ($steps as $step) {
                    $orders->changeStatus($order, $step, $step === 'cancelled' ? 'Khách đổi ý' : null);
                }

                Carbon::setTestNow();
            }
        } finally {
            Carbon::setTestNow();
        }
    }
}
