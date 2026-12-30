<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'product_id', 'order_item_id', 'rating', 'comment'];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public static function eligibleItems(Product $product, int $userId)
    {
        return OrderItem::whereHas('order', fn ($q) => $q->where('user_id', $userId)->where('status', Order::STATUS_DELIVERED))
            ->whereHas('variant', fn ($q) => $q->where('product_id', $product->id))
            ->whereNotIn('id', self::select('order_item_id'));
    }
}
