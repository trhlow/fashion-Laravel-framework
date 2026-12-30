<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    private function data(): array
    {
        $category = Category::create(['name' => 'Áo', 'slug' => 'ao']);

        return ['category_id' => $category->id, 'name' => 'Áo mùa hè', 'is_active' => 1, 'variants' => [
            ['sku' => 'VR-S', 'color' => 'Đen', 'size' => 'S', 'price' => 150000, 'sale_price' => 120000, 'stock' => 5, 'is_active' => 1],
            ['sku' => 'VR-M', 'color' => 'Trắng', 'size' => 'M', 'price' => 180000, 'stock' => 4, 'is_active' => 1],
        ]];
    }

    private function product(): Product
    {
        $data = $this->data();
        $product = Product::create(['name' => $data['name'], 'category_id' => $data['category_id'], 'slug' => 'ao-he']);
        $product->variants()->createMany($data['variants']);

        return $product;
    }

    public function test_filters_apply_to_a_single_variant(): void
    {
        $product = $this->product();
        $this->get('/')->assertOk()->assertSee($product->name);
        $this->get('/san-pham?'.http_build_query(['color' => 'Đen', 'size' => 'M']))->assertOk()->assertDontSee($product->name);
        $this->get('/san-pham?category=ao&size=S&max=125000&sort=asc')->assertOk()->assertSee('120.000 đ');
        $this->get('/san-pham/ao-he')->assertOk()->assertSee('Thêm vào giỏ hàng');
        $this->post('/bo-suu-tap/compare/'.$product->id)->assertRedirect();
        $this->get('/bo-suu-tap/compare')->assertOk()->assertSee($product->name);
        $product->update(['is_active' => false]);
        $this->get('/san-pham/ao-he')->assertNotFound();
    }

    public function test_images_sale_validation_and_new_variant(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = $this->data();
        $data['variants'][0]['sale_price'] = 150000;
        $this->post('/admin/san-pham', $data)->assertSessionHasErrors('variants.0.sale_price');
        $this->assertDatabaseCount('products', 0);
        $data['variants'][0]['sale_price'] = 125000;
        $data['photos'] = [UploadedFile::fake()->create('test.webp', 30, 'image/webp')];
        $this->post('/admin/san-pham', $data)->assertSessionHasNoErrors();
        $product = Product::firstOrFail();
        $this->assertNotNull($product->thumbnail);
        Storage::disk('public')->assertExists($product->thumbnail);
        unset($data['photos']);
        $data['remove'] = [$product->images->first()->id];
        $data['variants'] = [['sku' => 'VR-X', 'color' => 'Kem', 'size' => 'XL', 'stock' => 1, 'price' => 110000, 'is_active' => 1]];
        $this->put('/admin/san-pham/'.$product->id, $data)->assertSessionHasNoErrors();
        $this->assertNull($product->fresh()->thumbnail);
        $this->assertSame(3, $product->variants()->count());
    }

    public function test_admin_catalog_and_stock_conflict(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/san-pham')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach (['', '/san-pham', '/san-pham/create', '/don-hang', '/nguoi-dung', '/danh-gia'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
        $data = $this->data();
        $this->post('/admin/san-pham', $data)->assertSessionHasNoErrors()->assertRedirect();
        $product = Product::firstOrFail();
        $this->get('/admin/san-pham/'.$product->id.'/edit')->assertOk()->assertSee('VR-S');
        $variant = $product->variants->firstWhere('sku', 'VR-S');
        $data['variants'] = [$data['variants'][0] + ['id' => $variant->id, 'original' => 5]];
        $data['name'] = 'Áo mới';
        $this->put('/admin/san-pham/'.$product->id, $data)->assertSessionHasNoErrors();
        $this->assertSame('Áo mới', $product->fresh()->name);
        $variant->decrement('stock');
        $this->put('/admin/san-pham/'.$product->id, $data)->assertSessionHasErrors('variants');
        $this->assertSame(4, $variant->fresh()->stock);
        $this->delete('/admin/san-pham/'.$product->id)->assertRedirect();
        $this->assertSoftDeleted($product);
    }

    public function test_checkout_reviews_and_dashboard(): void
    {
        $product = $this->product();
        $this->actingAs(User::factory()->create());
        $this->postJson('/gio-hang', ['variant_id' => $product->variants->firstWhere('sku', 'VR-S')->id, 'quantity' => 2])->assertOk()->assertJsonStructure(['html']);
        $this->get('/gio-hang/nhanh')->assertSee('240.000 đ');
        $this->get('/thanh-toan')->assertOk()->assertSee('240.000 đ');
        $this->post('/thanh-toan', ['checkout_token' => session('checkout_token'), 'receiver_name' => 'Test', 'phone' => '0901234567',
            'province' => 'Vĩnh Long', 'ward' => 'Trà Vinh', 'address_line' => '123', 'payment_method' => 'cod'])->assertSessionHasNoErrors()->assertRedirect();
        $order = Order::firstOrFail();
        $url = '/danh-gia/'.$product->id;
        $data = ['rating' => 5, 'comment' => 'Rất vừa'];
        $this->post($url, $data)->assertForbidden();
        foreach (['confirmed', 'shipping', 'delivered'] as $status) {
            app(OrderService::class)->changeStatus($order, $status);
        }
        $this->post($url, $data)->assertRedirect();
        $this->post($url, $data)->assertForbidden();
        $this->get('/san-pham/ao-he')->assertDontSee('Rất vừa');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin')->assertOk()->assertViewHas('weeks', fn ($weeks) => array_sum($weeks) === 240000);
        $this->patch('/admin/danh-gia/'.Review::firstOrFail()->id, ['approved' => 1])->assertRedirect();
        $this->get('/san-pham/ao-he')->assertSee('Rất vừa');
    }
}
