<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Giỏ hàng lưu trong session dạng variant_id => quantity, không cần bảng (mục 7.2).
class Cart
{
    private const KEY = 'cart';

    private const COUPON_KEY = 'coupon_code';

    /** @return array<int, int> */
    public function lines(): array
    {
        return session(self::KEY, []);
    }

    public function isEmpty(): bool
    {
        return $this->lines() === [];
    }

    public function has(int $variantId): bool
    {
        return isset($this->lines()[$variantId]);
    }

    public function add(int $variantId, int $quantity): void
    {
        $this->put($variantId, ($this->lines()[$variantId] ?? 0) + $quantity);
    }

    public function update(int $variantId, int $quantity): void
    {
        $this->put($variantId, $quantity);
    }

    public function remove(int $variantId): void
    {
        $lines = $this->lines();
        unset($lines[$variantId]);
        session([self::KEY => $lines]);
    }

    public function clear(): void
    {
        session()->forget([self::KEY, self::COUPON_KEY]);
    }

    public function couponCode(): ?string
    {
        return session(self::COUPON_KEY);
    }

    public function applyCoupon(string $code): Coupon
    {
        $coupon = Coupon::firstWhere('code', Str::upper(trim($code)));
        $error = $coupon ? $coupon->rejectionFor($this->items()->sum('line_total')) : 'Mã giảm giá không tồn tại.';

        if ($error) {
            throw ValidationException::withMessages(['coupon_code' => $error]);
        }

        session([self::COUPON_KEY => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    /**
     * Mã đang áp dụng cho tạm tính hiện tại. Mã không còn hợp lệ thì bị gỡ và trả về lý do.
     *
     * @return array{coupon: ?Coupon, discount: int, couponNotice: ?string}
     */
    public function discount(int $subtotal): array
    {
        $none = ['coupon' => null, 'discount' => 0, 'couponNotice' => null];

        if ($this->couponCode() === null || $this->isEmpty()) {
            return $none;
        }

        $coupon = Coupon::firstWhere('code', $this->couponCode());
        $notice = $coupon ? $coupon->rejectionFor($subtotal) : 'Mã giảm giá không còn tồn tại.';

        if ($notice) {
            $this->removeCoupon();

            return ['couponNotice' => $notice] + $none;
        }

        return ['coupon' => $coupon, 'discount' => $coupon->discountFor($subtotal), 'couponNotice' => null];
    }

    /** Bỏ các dòng đã ngừng bán hoặc bị xóa; trả về số dòng đã bỏ. */
    public function removeUnavailable(): int
    {
        $lines = $this->lines();
        $kept = array_intersect_key($lines, $this->variants()->all());
        session([self::KEY => $kept]);

        return count($lines) - count($kept);
    }

    /** @return Collection<int, array<string, mixed>> Cấu trúc mỗi phần tử theo mục 9.3, thêm stock. */
    public function items(): Collection
    {
        $lines = $this->lines();

        return $this->variants()->map(fn (ProductVariant $variant) => [
            'variant_id' => $variant->id,
            'name' => $variant->product->name,
            'image' => $variant->product->thumbnail
                ? Storage::disk('public')->url($variant->product->thumbnail)
                : asset('images/brand/placeholder.svg'),
            'size' => $variant->size,
            'color' => $variant->color,
            'price' => self::priceOf($variant),
            'quantity' => $lines[$variant->id],
            'line_total' => self::priceOf($variant) * $lines[$variant->id],
            'stock' => $variant->stock,
        ])->values();
    }

    // Giá áp dụng là sale_price nếu có, ngược lại là price (mục 7.2).
    public static function priceOf(ProductVariant $variant): int
    {
        return $variant->sale_price ?? $variant->price;
    }

    public static function isSellable(?ProductVariant $variant): bool
    {
        return $variant !== null && $variant->is_active && $variant->product?->is_active;
    }

    private function put(int $variantId, int $quantity): void
    {
        $variant = ProductVariant::with('product')->find($variantId);

        if (! self::isSellable($variant)) {
            throw ValidationException::withMessages(['variant_id' => 'Sản phẩm này không còn bán.']);
        }

        if ($quantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => $variant->stock > 0
                    ? "{$variant->product->name} chỉ còn {$variant->stock} sản phẩm."
                    : "{$variant->product->name} đã hết hàng.",
            ]);
        }

        session([self::KEY => [$variantId => $quantity] + $this->lines()]);
    }

    /** @return Collection<int, ProductVariant> */
    private function variants(): Collection
    {
        if ($this->isEmpty()) {
            return collect();
        }

        return ProductVariant::with('product')
            ->whereKey(array_keys($this->lines()))
            ->orderBy('id')
            ->get()
            ->filter(fn (ProductVariant $variant) => self::isSellable($variant))
            ->keyBy('id')
            ->toBase();
    }
}
