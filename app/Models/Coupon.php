<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    public const TYPE_PERCENT = 'percent';

    public const TYPE_FIXED = 'fixed';

    // used_count không nằm ở đây: chỉ hệ thống tăng giảm khi đặt và hủy đơn.
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order',
        'usage_limit',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /** Lý do mã không dùng được lúc này, null nếu đang áp dụng. Chưa xét giá trị đơn. */
    public function unavailableReason(): ?string
    {
        return match (true) {
            ! $this->is_active => 'đã ngừng áp dụng',
            $this->starts_at?->isFuture() => 'chưa đến thời gian áp dụng',
            $this->expires_at?->isPast() => 'đã hết hạn',
            $this->usage_limit !== null && $this->used_count >= $this->usage_limit => 'đã hết lượt sử dụng',
            default => null,
        };
    }

    /** Thông báo cho khách khi mã không dùng được với đơn có tạm tính này, null nếu dùng được (mục 8.6). */
    public function rejectionFor(int $subtotal): ?string
    {
        if ($reason = $this->unavailableReason()) {
            return "Mã {$this->code} {$reason}.";
        }

        return $subtotal < $this->min_order
            ? "Mã {$this->code} chỉ áp dụng cho đơn từ ".number_format($this->min_order, 0, ',', '.').' đ.'
            : null;
    }

    // Giảm tối đa bằng tạm tính, không giảm phí vận chuyển; phần lẻ của phần trăm làm tròn xuống.
    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === self::TYPE_PERCENT ? intdiv($subtotal * $this->value, 100) : $this->value;

        return min($discount, $subtotal);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
