<?php

// Model tạm chỉ dùng trong test khi Dinh chưa gộp bước 2.3. Có model thật thì file này không được nạp nữa.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $casts = ['is_active' => 'boolean'];
}

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $casts = ['is_active' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
