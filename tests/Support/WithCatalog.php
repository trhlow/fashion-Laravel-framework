<?php

namespace Tests\Support;

use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

// Tạo dữ liệu sản phẩm cho test.
trait WithCatalog
{
    /** @param  array<string, mixed>  $attributes  cột của product_variants cần ghi đè */
    protected function createVariant(array $attributes = [], string $productName = 'Áo thun Basic'): ProductVariant
    {
        $key = uniqid();
        $times = ['created_at' => now(), 'updated_at' => now()];
        $categoryId = DB::table('categories')->insertGetId(['name' => 'Áo', 'slug' => "ao-$key"] + $times);
        $productId = DB::table('products')->insertGetId([
            'category_id' => $categoryId,
            'name' => $productName,
            'slug' => "ao-thun-$key",
            'is_featured' => false,
            'is_active' => true,
        ] + $times);
        $variantId = DB::table('product_variants')->insertGetId($attributes + [
            'product_id' => $productId,
            'sku' => "SKU-$key",
            'size' => 'M',
            'color' => 'Đen',
            'price' => 150000,
            'sale_price' => null,
            'stock' => 10,
            'is_active' => true,
        ] + $times);

        return ProductVariant::findOrFail($variantId);
    }
}
