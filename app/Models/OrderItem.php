<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'variant_id',
        'product_name',
        'sku',
        'size',
        'color',
        'price',
        'quantity',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Biến thể đã xóa mềm vẫn phải tìm được từ đơn cũ.
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id')->withTrashed();
    }

    public function lineTotal(): int
    {
        return $this->price * $this->quantity;
    }
}
