<?php

namespace Tests\Support;

use App\Models\ProductVariant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Tạo dữ liệu sản phẩm cho test. Bảng tạm theo cột ở mục 7.1, chỉ dùng khi chưa có migration của Dinh;
// sau khi bước 2.3 được gộp thì xóa phần bảng tạm và thư mục tests/stubs.
trait WithCatalog
{
    protected function setUpWithCatalog(): void
    {
        if (! class_exists(ProductVariant::class)) {
            require_once __DIR__.'/../stubs/catalog_models.php';
        }

        if (Schema::hasTable('product_variants')) {
            return;
        }

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('thumbnail')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('sku')->unique();
            $table->string('size');
            $table->string('color');
            $table->unsignedInteger('price');
            $table->unsignedInteger('sale_price')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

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
