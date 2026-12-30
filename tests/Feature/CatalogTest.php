<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Database\Seeders\CatalogSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    public function test_seeder_creates_sample_catalog(): void
    {
        Storage::fake('public');
        $this->seed(CatalogSeeder::class);

        $this->assertSame(50, Product::count());
        $this->assertSame(54, ProductImage::count());
        $this->assertSame(3, Category::whereNull('parent_id')->count());
        $this->assertSame(0, Product::doesntHave('variants')->count());
        $this->assertSame(0, ProductVariant::whereColumn('sale_price', '>=', 'price')->count());

        foreach (ProductImage::pluck('path') as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $polo = Product::where('slug', 'ao-polo-classic')->firstOrFail();
        $this->assertSame('Thời trang nam', $polo->category->parent->name);
        $this->assertSame('VORA', $polo->brand->name);
        $this->assertSame($polo->thumbnail, $polo->images->first()->path);
        $this->assertCount(8, $polo->variants);

        $this->get('/san-pham')->assertOk()->assertSee('Hiển thị 1 – 12 trong 50 kết quả');
    }

    public function test_seeding_again_keeps_edited_and_deleted_data(): void
    {
        Storage::fake('public');
        $this->seed(CatalogSeeder::class);
        $variants = ProductVariant::count();
        Product::where('slug', 'ao-thun-basic')->firstOrFail()->variants()->update(['stock' => 1]);
        Product::where('slug', 'tui-tote')->firstOrFail()->delete();

        $this->seed(CatalogSeeder::class);

        $this->assertSame(49, Product::count());
        $this->assertSame(54, ProductImage::count());
        $this->assertSame($variants, ProductVariant::count());
        $this->assertSame([1], Product::where('slug', 'ao-thun-basic')->first()->variants()->distinct()->pluck('stock')->all());
    }

    public function test_variant_cannot_repeat_color_and_size_of_same_product(): void
    {
        $variant = $this->createVariant();

        $this->expectException(UniqueConstraintViolationException::class);
        ProductVariant::create(['sku' => 'KHAC'] + $variant->only(['product_id', 'size', 'color', 'price']));
    }

    public function test_active_scope_hides_disabled_and_deleted_products(): void
    {
        $shown = $this->createVariant()->product;
        $this->createVariant()->product->update(['is_active' => false]);
        $this->createVariant()->product->delete();

        $this->assertSame([$shown->id], Product::active()->pluck('id')->all());
    }

    public function test_search_treats_percent_as_plain_text(): void
    {
        $this->createVariant();

        $this->get('/san-pham?q=%25')->assertOk()->assertDontSee('Áo thun Basic');
        $this->getJson('/goi-y?q=%25')->assertOk()->assertExactJson([]);
        $this->getJson('/goi-y?q=Basic')->assertOk()->assertJsonCount(1);
    }

    public function test_home_uses_active_banners_instead_of_sample_slides(): void
    {
        $this->get('/')->assertOk()->assertSee('01-desktop.webp')->assertSee('data-slide-next', false);

        Banner::create(['image' => 'banners/he.webp', 'link' => 'https://example.com/he']);

        $this->get('/')->assertOk()->assertSee('banners/he.webp')->assertSee('https://example.com/he')
            ->assertDontSee('01-desktop.webp')->assertDontSee('data-slide-next', false);
    }
}
