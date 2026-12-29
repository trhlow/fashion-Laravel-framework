<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

// Giỏ hàng lưu trong session dạng variant_id => quantity, không cần bảng (mục 7.2).
class Cart
{
    private const KEY = 'cart';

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
        session()->forget(self::KEY);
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
