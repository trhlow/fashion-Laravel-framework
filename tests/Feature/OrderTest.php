<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    private User $customer;

    private User $admin;

    private ProductVariant $variant;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->variant = $this->createVariant(['stock' => 10]);
        $this->order = app(OrderService::class)->place($this->customer, [$this->variant->id => 3], [
            'receiver_name' => 'Nguyễn Văn An',
            'phone' => '0901234567',
            'address_line' => '126 Nguyễn Thiện Thành',
            'ward' => 'Phường Hòa Thuận',
            'province' => 'Vĩnh Long',
            'payment_method' => 'cod',
            'checkout_token' => (string) Str::uuid(),
        ]);
    }

    private function adminMovesTo(string $status, ?string $reason = null)
    {
        return $this->actingAs($this->admin)->patch(route('admin.orders.update', $this->order), ['status' => $status, 'cancel_reason' => $reason]);
    }

    public function test_customer_sees_and_filters_own_orders(): void
    {
        $this->actingAs($this->customer);

        $this->get('/don-hang')->assertOk()->assertSee($this->order->code);
        $this->get('/don-hang?status=pending')->assertSee($this->order->code);
        $this->get('/don-hang?status=delivered')->assertDontSee($this->order->code);
        $this->get("/don-hang/{$this->order->code}")->assertOk()->assertSee('Áo thun Basic')->assertSee('Hủy đơn hàng');
    }

    // TC21
    public function test_other_customers_order_returns_404(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get("/don-hang/{$this->order->code}")->assertNotFound();
        $this->get("/thanh-toan/thanh-cong/{$this->order->code}")->assertNotFound();
        $this->patch("/don-hang/{$this->order->code}/huy")->assertNotFound();
        $this->assertSame('pending', $this->order->fresh()->status);
    }

    // TC18, TC19 (hủy lần hai không cộng thêm tồn kho)
    public function test_customer_cancels_pending_order_and_stock_is_restored_once(): void
    {
        $this->assertSame(7, $this->variant->fresh()->stock);
        $url = "/don-hang/{$this->order->code}/huy";

        $this->actingAs($this->customer)->patch($url, ['cancel_reason' => 'Đặt nhầm size'])->assertSessionHasNoErrors();
        $this->patch($url)->assertSessionHasErrors('order');
        $this->adminMovesTo('cancelled', 'Hủy lại')->assertSessionHasErrors('order');

        $order = $this->order->fresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame('Đặt nhầm size', $order->cancel_reason);
        $this->assertNotNull($order->cancelled_at);
        $this->assertSame(10, $this->variant->fresh()->stock);
    }

    // TC20
    public function test_customer_cannot_cancel_after_confirmation(): void
    {
        foreach (['confirmed', 'shipping'] as $status) {
            $this->adminMovesTo($status);
            $this->actingAs($this->customer)->patch("/don-hang/{$this->order->code}/huy")->assertSessionHasErrors('order');
            $this->assertSame($status, $this->order->fresh()->status);
        }
        $this->assertSame(7, $this->variant->fresh()->stock);
    }

    // TC22
    public function test_admin_delivers_cod_order_step_by_step_and_it_becomes_paid(): void
    {
        $this->adminMovesTo('delivered')->assertSessionHasErrors('order');
        $this->adminMovesTo('khong-co')->assertSessionHasErrors('status');

        foreach (['confirmed', 'shipping', 'delivered'] as $status) {
            $this->adminMovesTo($status)->assertSessionHasNoErrors();
        }

        $order = $this->order->fresh();
        $this->assertSame('delivered', $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->delivered_at);

        $this->adminMovesTo('pending')->assertSessionHasErrors('order');
        $this->adminMovesTo('cancelled', 'Trễ')->assertSessionHasErrors('order');
        $this->assertSame('delivered', $this->order->fresh()->status);
        $this->assertSame(7, $this->variant->fresh()->stock);
    }

    public function test_admin_must_give_reason_and_can_cancel_shipping_order_of_deleted_variant(): void
    {
        $this->adminMovesTo('confirmed');
        $this->adminMovesTo('shipping');
        $this->variant->delete();

        $this->adminMovesTo('cancelled')->assertSessionHasErrors('cancel_reason');
        $this->adminMovesTo('cancelled', 'Giao thất bại')->assertSessionHasNoErrors();

        $this->assertSame(10, ProductVariant::withTrashed()->find($this->variant->id)->stock);
    }

    public function test_online_order_needs_payment_before_confirmation_and_is_refunded_when_cancelled(): void
    {
        $this->order->forceFill(['payment_method' => 'online'])->save();
        $this->adminMovesTo('confirmed')->assertSessionHasErrors('order');

        $this->order->forceFill(['payment_status' => 'paid', 'paid_at' => now()])->save();
        $this->adminMovesTo('confirmed')->assertSessionHasNoErrors();
        $this->adminMovesTo('cancelled', 'Hết hàng');

        $this->assertSame('refunded', $this->order->fresh()->payment_status);
    }

    public function test_only_admin_can_manage_orders(): void
    {
        $this->actingAs($this->customer);
        $this->get('/admin/don-hang')->assertForbidden();
        $this->patch(route('admin.orders.update', $this->order), ['status' => 'confirmed'])->assertForbidden();

        $this->actingAs($this->admin);
        $this->get('/admin/don-hang')->assertOk()->assertSee($this->order->code);
        $this->get('/admin/don-hang?status=cancelled')->assertDontSee($this->order->code);
        $this->get(route('admin.orders.show', $this->order))->assertOk()->assertSee('Xác nhận đơn');
    }
}
