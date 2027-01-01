<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    private ProductVariant $variant;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->variant = $this->createVariant(['price' => 100000, 'stock' => 10]);
        $this->customer = User::factory()->create();
        $this->actingAs($this->customer)->withSession(['cart' => [$this->variant->id => 2]]);
    }

    private function coupon(array $attributes = []): Coupon
    {
        $coupon = new Coupon;
        $coupon->forceFill($attributes + ['code' => 'SALE10', 'type' => 'percent', 'value' => 10, 'is_active' => true])->save();

        return $coupon->refresh();
    }

    private function apply(string $code)
    {
        return $this->from('/thanh-toan')->post('/ma-giam-gia', ['coupon_code' => $code]);
    }

    private function placeOrder(array $override = [])
    {
        return $this->from('/thanh-toan')->post('/thanh-toan', $override + [
            'receiver_name' => 'Nguyễn Văn An',
            'phone' => '0901234567',
            'address_line' => '126 Nguyễn Thiện Thành',
            'ward' => 'Phường Hòa Thuận',
            'province' => 'Vĩnh Long',
            'payment_method' => 'cod',
            'checkout_token' => session('checkout_token'),
        ]);
    }

    // TC25
    public function test_unusable_coupons_are_rejected_with_the_right_reason(): void
    {
        $this->coupon(['code' => 'HETHAN', 'expires_at' => now()->subMinute()]);
        $this->coupon(['code' => 'CHUADEN', 'starts_at' => now()->addHour()]);
        $this->coupon(['code' => 'HETLUOT', 'usage_limit' => 2, 'used_count' => 2]);
        $this->coupon(['code' => 'DATAT', 'is_active' => false]);
        $this->coupon(['code' => 'DONLON', 'min_order' => 200001]);

        foreach ([
            'HETHAN' => 'Mã HETHAN đã hết hạn.',
            'CHUADEN' => 'Mã CHUADEN chưa đến thời gian áp dụng.',
            'HETLUOT' => 'Mã HETLUOT đã hết lượt sử dụng.',
            'DATAT' => 'Mã DATAT đã ngừng áp dụng.',
            'DONLON' => 'Mã DONLON chỉ áp dụng cho đơn từ 200.001 đ.',
            'KHONGCO' => 'Mã giảm giá không tồn tại.',
        ] as $code => $message) {
            $this->apply($code)->assertRedirect('/thanh-toan')->assertSessionHasErrors(['coupon_code' => $message]);
        }

        $this->assertNull(session('coupon_code'));
        $this->get('/thanh-toan')->assertViewHas('discount', 0);
    }

    // TC26
    public function test_coupon_is_counted_when_ordering_and_returned_once_when_cancelled(): void
    {
        $coupon = $this->coupon(['usage_limit' => 1]);
        $this->apply(' sale10 ')->assertSessionHasNoErrors();
        $this->get('/gio-hang')->assertViewHas('discount', 20000)->assertSee('180.000 đ');
        $this->get('/thanh-toan')->assertViewHas('total', 180000 + config('shop.shipping_fee'));

        $this->placeOrder()->assertSessionHasNoErrors();

        $order = Order::sole();
        $this->assertSame([$coupon->id, 'SALE10', 200000, 20000, 180000 + config('shop.shipping_fee')],
            array_values($order->only('coupon_id', 'coupon_code', 'subtotal', 'discount', 'total')));
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertNull(session('coupon_code'));
        $this->get("/don-hang/{$order->code}")->assertSee('SALE10');

        $this->patch("/don-hang/{$order->code}/huy")->assertSessionHasNoErrors();
        $this->patch("/don-hang/{$order->code}/huy")->assertSessionHasErrors('order');
        $this->assertSame(0, $coupon->fresh()->used_count);
    }

    public function test_discount_is_rounded_down_and_never_exceeds_subtotal(): void
    {
        $this->assertSame(33, (new Coupon(['type' => 'percent', 'value' => 33]))->discountFor(101));
        $this->assertSame(200000, (new Coupon(['type' => 'fixed', 'value' => 500000]))->discountFor(200000));

        $this->coupon(['type' => 'fixed', 'value' => 500000]);
        $this->apply('SALE10');
        $this->get('/thanh-toan')->assertViewHas('total', config('shop.shipping_fee'));
    }

    public function test_coupon_can_be_removed_and_is_dropped_when_cart_falls_below_minimum(): void
    {
        $this->coupon(['min_order' => 200000]);
        $this->apply('SALE10');
        $this->delete('/ma-giam-gia')->assertRedirect();
        $this->get('/gio-hang')->assertViewHas('discount', 0);

        $this->apply('SALE10');
        $this->patch("/gio-hang/{$this->variant->id}", ['quantity' => 1]);
        $this->get('/gio-hang')->assertViewHas('discount', 0)->assertSee('Mã SALE10 chỉ áp dụng cho đơn từ 200.000 đ.');
        $this->assertNull(session('coupon_code'));
    }

    public function test_coupon_used_up_after_applying_stops_the_order(): void
    {
        $coupon = $this->coupon(['usage_limit' => 1]);
        $this->apply('SALE10');
        $this->get('/thanh-toan');
        $coupon->forceFill(['used_count' => 1])->save();

        $this->placeOrder()->assertRedirect('/thanh-toan')
            ->assertSessionHasErrors(['coupon_code' => 'Mã SALE10 đã hết lượt sử dụng.']);

        $this->assertSame(0, Order::count());
        $this->assertSame(10, $this->variant->fresh()->stock);
        $this->assertSame([$this->variant->id => 2], session('cart'));
    }

    public function test_applying_coupon_at_checkout_keeps_typed_address(): void
    {
        $this->coupon();

        $this->from('/thanh-toan')->post('/ma-giam-gia', ['coupon_code' => 'SALE10', 'address_line' => '12 Lê Lợi', 'payment_method' => 'online']);

        $this->get('/thanh-toan')->assertSee('12 Lê Lợi')->assertSee('value="online" checked', false);
    }

    public function test_admin_manages_coupons_and_old_orders_keep_the_code(): void
    {
        $admin = User::factory()->admin()->create();
        $form = ['code' => 'tet-2027', 'type' => 'fixed', 'value' => 30000, 'min_order' => '', 'usage_limit' => '', 'starts_at' => '', 'expires_at' => '', 'is_active' => 1];

        $this->get('/admin/ma-giam-gia')->assertForbidden();
        $this->post('/admin/ma-giam-gia', $form)->assertForbidden();

        $this->actingAs($admin)->get('/admin/ma-giam-gia/create')->assertOk();
        $this->post('/admin/ma-giam-gia', $form)->assertRedirect(route('admin.coupons.index'));
        $coupon = Coupon::sole();
        $this->assertSame(['TET-2027', 0, null, true], array_values($coupon->only('code', 'min_order', 'usage_limit', 'is_active')));

        $this->actingAs($this->customer);
        $this->apply('TET-2027');
        $this->get('/thanh-toan');
        $this->placeOrder();

        $this->actingAs($admin)->get('/admin/ma-giam-gia')->assertOk()->assertSee('TET-2027')->assertSee('1 / ∞');
        $this->get("/admin/ma-giam-gia/{$coupon->id}/edit")->assertOk();
        $this->put("/admin/ma-giam-gia/{$coupon->id}", ['value' => 40000, 'is_active' => 0] + $form)->assertSessionHasNoErrors();
        $this->assertSame([40000, false, 1], array_values($coupon->fresh()->only('value', 'is_active', 'used_count')));

        $this->delete("/admin/ma-giam-gia/{$coupon->id}")->assertRedirect(route('admin.coupons.index'));
        $order = Order::sole();
        $this->assertSame([null, 'TET-2027', 30000], array_values($order->only('coupon_id', 'coupon_code', 'discount')));

        $this->patch(route('admin.orders.update', $order), ['status' => 'cancelled', 'cancel_reason' => 'Hết hàng'])->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_coupon_form_is_validated(): void
    {
        $this->coupon();
        $this->actingAs(User::factory()->admin()->create());
        $valid = ['code' => 'MOI', 'type' => 'percent', 'value' => 10];

        foreach ([
            'code' => ['code' => 'sale10'],
            'value' => ['value' => 101],
            'type' => ['type' => 'khac'],
            'expires_at' => ['starts_at' => '2027-02-01T00:00', 'expires_at' => '2027-01-01T00:00'],
            'starts_at' => ['starts_at' => 'khong-phai-ngay'],
            'usage_limit' => ['usage_limit' => 0],
        ] as $field => $bad) {
            $this->post('/admin/ma-giam-gia', $bad + $valid)->assertSessionHasErrors($field);
        }
        $this->post('/admin/ma-giam-gia', ['code' => 'mã có dấu'] + $valid)->assertSessionHasErrors('code');

        $this->assertSame(1, Coupon::count());
    }
}
