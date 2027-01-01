<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    private function form(array $override = []): array
    {
        return $override + [
            'receiver_name' => 'Nguyễn Văn An',
            'phone' => '0901234567',
            'address_line' => '126 Nguyễn Thiện Thành',
            'ward' => 'Phường Hòa Thuận',
            'province' => 'Vĩnh Long',
            'payment_method' => 'cod',
            'checkout_token' => session('checkout_token'),
        ];
    }

    private function openCheckout(User $user, ProductVariant $variant, int $quantity = 1): void
    {
        $this->actingAs($user)->withSession(['cart' => [$variant->id => $quantity]])
            ->get('/thanh-toan')->assertOk()->assertSee('Xác nhận đặt hàng');
    }

    public function test_guest_must_log_in_and_empty_cart_is_sent_back(): void
    {
        $this->get('/thanh-toan')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/thanh-toan')->assertRedirect(route('cart.index'));
    }

    // TC14, TC15
    public function test_cod_order_uses_database_price_reduces_stock_and_clears_cart(): void
    {
        $user = User::factory()->create();
        $variant = $this->createVariant(['price' => 150000, 'sale_price' => 120000, 'stock' => 5]);
        $this->openCheckout($user, $variant, 2);

        $response = $this->post('/thanh-toan', $this->form(['price' => 1, 'total' => 1, 'status' => 'delivered', 'note' => 'Giao buổi chiều']));

        $order = Order::with('items')->sole();
        $response->assertRedirect(route('checkout.success', $order->code));
        $this->assertSame('pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(240000, $order->subtotal);
        $this->assertSame(config('shop.shipping_fee'), $order->shipping_fee);
        $this->assertSame(240000 + config('shop.shipping_fee'), $order->total);
        $this->assertSame('126 Nguyễn Thiện Thành, Phường Hòa Thuận, Vĩnh Long', $order->shipping_address);
        $this->assertSame(['Áo thun Basic', $variant->sku, 'M', 'Đen', 120000, 2], array_values(
            $order->items->sole()->only('product_name', 'sku', 'size', 'color', 'price', 'quantity')
        ));
        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertNull(session('cart'));
        $this->get(route('checkout.success', $order->code))->assertOk()->assertSee($order->code);
    }

    // TC16
    public function test_resubmitting_same_token_returns_same_order_and_keeps_new_cart(): void
    {
        $variant = $this->createVariant(['stock' => 5]);
        $this->openCheckout(User::factory()->create(), $variant);
        $form = $this->form();

        $first = $this->post('/thanh-toan', $form)->headers->get('Location');
        $this->withSession(['cart' => [$variant->id => 3]]);
        $this->post('/thanh-toan', $form)->assertRedirect($first);

        $this->assertSame(1, Order::count());
        $this->assertSame(4, $variant->fresh()->stock);
        $this->assertSame([$variant->id => 3], session('cart'));
    }

    public function test_unknown_token_does_not_create_order(): void
    {
        $this->openCheckout(User::factory()->create(), $this->createVariant());

        $this->post('/thanh-toan', $this->form(['checkout_token' => 'gia-mao']))->assertSessionHasErrors('order');

        $this->assertSame(0, Order::count());
    }

    public function test_out_of_stock_line_rolls_back_whole_order_and_keeps_cart(): void
    {
        $first = $this->createVariant(['stock' => 5]);
        $second = $this->createVariant(['stock' => 5]);
        $this->actingAs(User::factory()->create())->withSession(['cart' => [$first->id => 1, $second->id => 2]])->get('/thanh-toan');
        $second->forceFill(['stock' => 1])->save();

        $this->from('/thanh-toan')->post('/thanh-toan', $this->form())
            ->assertRedirect('/thanh-toan')->assertSessionHasErrors('order');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $first->fresh()->stock);
        $this->assertSame([$first->id => 1, $second->id => 2], session('cart'));
    }

    public function test_shipping_details_are_validated(): void
    {
        $this->openCheckout(User::factory()->create(), $this->createVariant());

        $this->post('/thanh-toan', $this->form(['receiver_name' => '', 'phone' => '123', 'ward' => '', 'payment_method' => 'the-tin-dung']))
            ->assertSessionHasErrors(['receiver_name', 'phone', 'ward', 'payment_method']);

        $this->assertSame(0, Order::count());
    }

    public function test_order_is_stopped_when_total_differs_from_what_customer_saw(): void
    {
        $variant = $this->createVariant(['price' => 100000]);
        $other = $this->createVariant(['price' => 900000]);
        $this->openCheckout(User::factory()->create(), $variant);
        $this->get('/thanh-toan')->assertSee('name="expected_total" value="125000"', false);

        // Admin đổi giá trong lúc khách đang điền form.
        $variant->update(['price' => 300000]);
        $this->from('/thanh-toan')->post('/thanh-toan', $this->form(['expected_total' => 125000]))
            ->assertRedirect('/thanh-toan')->assertSessionHasErrors('order');

        // Khách thêm hàng ở tab khác.
        $this->post('/gio-hang', ['variant_id' => $other->id, 'quantity' => 1]);
        $this->post('/thanh-toan', $this->form(['expected_total' => 325000]))->assertSessionHasErrors('order');
        $this->assertSame(0, Order::count());

        $this->post('/thanh-toan', $this->form(['expected_total' => 1225000]))->assertSessionHasNoErrors();
        $this->assertSame(1225000, Order::sole()->total);
    }

    public function test_order_too_large_for_the_database_is_rejected(): void
    {
        $this->openCheckout(User::factory()->create(), $this->createVariant(['price' => 5000000, 'stock' => 2000]), 1000);

        $this->post('/thanh-toan', $this->form())->assertSessionHasErrors('order');

        $this->assertSame(0, Order::count());
    }

    public function test_sold_out_message(): void
    {
        $variant = $this->createVariant(['stock' => 1]);
        $this->openCheckout(User::factory()->create(), $variant);
        $variant->update(['stock' => 0]);

        $this->post('/thanh-toan', $this->form())->assertSessionHasErrors(['order' => 'Áo thun Basic (Đen / M) đã hết hàng.']);
    }
}
