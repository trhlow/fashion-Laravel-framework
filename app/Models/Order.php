<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_SHIPPING = 'shipping';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    public const PAYMENT_REFUNDED = 'refunded';

    public const METHOD_COD = 'cod';

    public const METHOD_ONLINE = 'online';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_SHIPPING => 'Đang giao',
        self::STATUS_DELIVERED => 'Đã giao',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    public const PAYMENT_LABELS = [
        self::PAYMENT_UNPAID => 'Chưa thanh toán',
        self::PAYMENT_PAID => 'Đã thanh toán',
        self::PAYMENT_FAILED => 'Thanh toán thất bại',
        self::PAYMENT_REFUNDED => 'Đã hoàn tiền',
    ];

    public const METHOD_LABELS = [
        self::METHOD_COD => 'Thanh toán khi nhận hàng (COD)',
        self::METHOD_ONLINE => 'Trực tuyến (mô phỏng)',
    ];

    // Các bước chuyển hợp lệ theo mục 8.1; bước nào không có ở đây đều bị từ chối.
    private const TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED],
        self::STATUS_CONFIRMED => [self::STATUS_SHIPPING, self::STATUS_CANCELLED],
        self::STATUS_SHIPPING => [self::STATUS_DELIVERED, self::STATUS_CANCELLED],
        self::STATUS_DELIVERED => [],
        self::STATUS_CANCELLED => [],
    ];

    protected $attributes = [
        'status' => self::STATUS_PENDING,
        'payment_status' => self::PAYMENT_UNPAID,
        'discount' => 0,
    ];

    // Trạng thái, thanh toán và các mốc thời gian không nằm ở đây; OrderService ghi bằng forceFill.
    protected $fillable = [
        'user_id',
        'code',
        'checkout_token',
        'coupon_id',
        'coupon_code',
        'receiver_name',
        'phone',
        'shipping_address',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'payment_method',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** @return list<string> */
    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status];
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    // Đơn trực tuyến chưa trả tiền: khách được thanh toán hoặc thử lại khi đơn còn chờ xác nhận.
    public function awaitsOnlinePayment(): bool
    {
        return $this->payment_method === self::METHOD_ONLINE
            && $this->status === self::STATUS_PENDING
            && in_array($this->payment_status, [self::PAYMENT_UNPAID, self::PAYMENT_FAILED], true);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status];
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status];
    }

    public function methodLabel(): string
    {
        return self::METHOD_LABELS[$this->payment_method];
    }
}
