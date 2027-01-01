<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    private ProductVariant $variant;

    private Order $order;

    private string $url;

    protected function setUp(): void
    {
        parent::setUp();

        $this->variant = $this->createVariant(['stock' => 5]);
        $this->order = $this->checkout('online');
        $this->url = "/thanh-toan/mo-phong/{$this->order->code}";
    }

    private function checkout(string $method): Order
    {
        $this->actingAs(User::factory()->create())->withSession(['cart' => [$this->variant->id => 1]])->get('/thanh-toan');
        $response = $this->post('/thanh-toan', [
            'receiver_name' => 'Nguyễn Văn An',
            'phone' => '0901234567',
            'address_line' => '126 Nguyễn Thiện Thành',
            'ward' => 'Phường Hòa Thuận',
            'province' => 'Vĩnh Long',
            'payment_method' => $method,
            'checkout_token' => session('checkout_token'),
        ]);
        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect(route($method === 'online' ? 'payment.show' : 'checkout.success', $order->code));

        return $order;
    }

    // TC23
    public function test_successful_payment_is_recorded_only_once(): void
    {
        $this->assertSame(['pending', 'unpaid'], array_values($this->order->only('status', 'payment_status')));
        $this->assertSame(4, $this->variant->fresh()->stock);
        $this->get($this->url)->assertOk()->assertSee('mô phỏng')->assertSee('không yêu cầu số thẻ');

        $this->post($this->url, ['result' => 'success'])->assertRedirect(route('checkout.success', $this->order->code));
        $paidAt = $this->order->fresh()->paid_at;
        $this->assertNotNull($paidAt);

        $this->travel(5)->minutes();
        $this->post($this->url, ['result' => 'success'])->assertRedirect(route('checkout.success', $this->order->code));
        $this->post($this->url, ['result' => 'failed'])->assertRedirect(route('checkout.success', $this->order->code));
        $this->get($this->url)->assertRedirect(route('orders.show', $this->order->code));

        $order = $this->order->fresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertEquals($paidAt, $order->paid_at);
    }

    // TC24
    public function test_failed_payment_keeps_the_order_and_can_be_retried(): void
    {
        $this->post($this->url, ['result' => 'failed'])->assertRedirect($this->url);

        $order = $this->order->fresh();
        $this->assertSame(['pending', 'failed', null], array_values($order->only('status', 'payment_status', 'paid_at')));
        $this->assertSame(4, $this->variant->fresh()->stock);
        $this->get($this->url)->assertSee('Thanh toán thất bại. Đơn vẫn được giữ');
        $this->get("/don-hang/{$order->code}")->assertSee($this->url);

        $this->post($this->url, ['result' => 'success'])->assertRedirect(route('checkout.success', $order->code));
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_cancelled_order_cannot_be_paid(): void
    {
        $this->patch("/don-hang/{$this->order->code}/huy");

        $this->get($this->url)->assertRedirect(route('orders.show', $this->order->code));
        $this->post($this->url, ['result' => 'success'])->assertSessionHasErrors('order');
        $this->assertSame('unpaid', $this->order->fresh()->payment_status);
    }

    public function test_only_the_owner_of_an_online_order_can_pay(): void
    {
        $this->post($this->url, ['result' => 'khac'])->assertSessionHasErrors('result');

        $cod = $this->checkout('cod');
        $this->get("/thanh-toan/mo-phong/{$cod->code}")->assertNotFound();
        $this->get($this->url)->assertNotFound();
        $this->post($this->url, ['result' => 'success'])->assertNotFound();
        $this->assertSame('unpaid', $this->order->fresh()->payment_status);
    }
}
