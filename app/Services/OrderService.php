<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Mọi thao tác ghi đơn hàng và trừ, hoàn tồn kho theo đơn đều đi qua đây (mục 8).
// Lỗi nghiệp vụ ném ValidationException: transaction được hoàn tác, người dùng quay lại form kèm thông báo.
class OrderService
{
    /**
     * @param  array<int, int>  $lines  variant_id => quantity
     * @param  array<string, mixed>  $data  dữ liệu đã qua CheckoutRequest
     */
    public function place(User $user, array $lines, array $data): Order
    {
        try {
            return DB::transaction(fn () => $this->createOrder($user, $lines, $data), 3);
        } catch (UniqueConstraintViolationException $e) {
            // Request trùng đã tạo đơn trước: trả về chính đơn đó.
            return $this->findByToken($user, $data['checkout_token']) ?? throw $e;
        }
    }

    public function findByToken(User $user, string $token): ?Order
    {
        return Order::whereBelongsTo($user)->where('checkout_token', $token)->first();
    }

    public function cancelByCustomer(Order $order, ?string $reason): void
    {
        DB::transaction(function () use ($order, $reason) {
            $locked = $this->lock($order);

            if (! $locked->canBeCancelledByCustomer()) {
                $this->fail('Đơn hàng đã được xử lý nên không thể hủy.');
            }

            $this->cancel($locked, $reason);
        }, 3);
    }

    public function changeStatus(Order $order, string $status, ?string $reason = null): void
    {
        DB::transaction(function () use ($order, $status, $reason) {
            $locked = $this->lock($order);

            if (! in_array($status, $locked->nextStatuses(), true)) {
                $this->fail("Không thể chuyển đơn từ \"{$locked->statusLabel()}\" sang \"".Order::STATUS_LABELS[$status].'".');
            }

            if ($status === Order::STATUS_CANCELLED) {
                $this->cancel($locked, $reason);

                return;
            }

            if ($status === Order::STATUS_CONFIRMED
                && $locked->payment_method === Order::METHOD_ONLINE
                && $locked->payment_status !== Order::PAYMENT_PAID) {
                $this->fail('Chỉ xác nhận đơn trực tuyến khi đã thanh toán.');
            }

            $locked->forceFill(['status' => $status]);

            if ($status === Order::STATUS_DELIVERED) {
                $locked->delivered_at = now();

                if ($locked->payment_method === Order::METHOD_COD) {
                    $locked->forceFill(['payment_status' => Order::PAYMENT_PAID, 'paid_at' => now()]);
                }
            }

            $locked->save();
        }, 3);
    }

    /**
     * @param  array<int, int>  $lines
     * @param  array<string, mixed>  $data
     */
    private function createOrder(User $user, array $lines, array $data): Order
    {
        // Khóa theo id tăng dần để hai đơn có chung sản phẩm không khóa chéo nhau.
        $variants = ProductVariant::whereKey(array_keys($lines))->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        // Kiểm tra sau khi khóa: nếu nhấn đặt hai lần, request thứ hai chờ ở trên rồi thấy đơn vừa tạo.
        if ($existing = $this->findByToken($user, $data['checkout_token'])) {
            return $existing;
        }

        $variants->load('product');
        $items = [];
        $subtotal = 0;

        foreach ($lines as $variantId => $quantity) {
            $variant = $variants->get($variantId);

            if (! Cart::isSellable($variant)) {
                $this->fail('Có sản phẩm trong giỏ không còn bán. Vui lòng kiểm tra lại giỏ hàng.');
            }

            if ($variant->stock < $quantity) {
                $this->fail("{$variant->product->name} ({$variant->color} / {$variant->size}) chỉ còn {$variant->stock} sản phẩm.");
            }

            // Giá luôn lấy từ CSDL, không nhận từ form.
            $price = Cart::priceOf($variant);
            $subtotal += $price * $quantity;
            $items[] = [
                'variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'sku' => $variant->sku,
                'size' => $variant->size,
                'color' => $variant->color,
                'price' => $price,
                'quantity' => $quantity,
            ];
        }

        $shippingFee = config('shop.shipping_fee');

        // Coupon làm ở bước 6.2, hiện discount luôn bằng 0.
        $order = Order::create([
            'user_id' => $user->id,
            'code' => 'VR'.now()->format('ymd').Str::upper(Str::random(5)),
            'checkout_token' => $data['checkout_token'],
            'receiver_name' => $data['receiver_name'],
            'phone' => $data['phone'],
            'shipping_address' => implode(', ', [$data['address_line'], $data['ward'], $data['province']]),
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'payment_method' => $data['payment_method'],
            'note' => $data['note'] ?? null,
        ]);
        $order->items()->createMany($items);

        foreach ($lines as $variantId => $quantity) {
            $variants->get($variantId)->decrement('stock', $quantity);
        }

        return $order;
    }

    // Đọc lại đơn sau khi khóa dòng, tránh dùng trạng thái cũ khi khách và admin thao tác cùng lúc.
    private function lock(Order $order): Order
    {
        return Order::whereKey($order->getKey())->lockForUpdate()->firstOrFail();
    }

    // Chỉ gọi khi đơn đã được khóa và đã kiểm tra được phép hủy, nên tồn kho chỉ hoàn một lần.
    private function cancel(Order $order, ?string $reason): void
    {
        $quantities = $order->items()->pluck('quantity', 'variant_id');

        ProductVariant::withTrashed()
            ->whereKey($quantities->keys())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->each(fn (ProductVariant $variant) => $variant->increment('stock', $quantities[$variant->id]));

        $order->forceFill([
            'status' => Order::STATUS_CANCELLED,
            'cancel_reason' => $reason,
            'cancelled_at' => now(),
        ]);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            $order->payment_status = Order::PAYMENT_REFUNDED;
        }

        $order->save();
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['order' => $message]);
    }
}
