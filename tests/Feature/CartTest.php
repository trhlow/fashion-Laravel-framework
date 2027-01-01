<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\WithCatalog;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase, WithCatalog;

    public function test_empty_cart_page_renders(): void
    {
        $this->get('/gio-hang')->assertOk()->assertSee('Giỏ hàng của bạn đang trống.');
    }

    // TC12
    public function test_adding_same_variant_twice_merges_then_update_and_remove(): void
    {
        $variant = $this->createVariant(['price' => 150000, 'sale_price' => 120000]);

        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 1])->assertRedirect(route('cart.index'));
        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 2]);

        $this->get('/gio-hang')->assertOk()
            ->assertViewHas('subtotal', 360000)
            ->assertViewHas('items', fn ($items) => $items->count() === 1 && $items[0]['quantity'] === 3)
            ->assertSee('Áo thun Basic')->assertSee('360.000 đ');

        $this->patch("/gio-hang/{$variant->id}", ['quantity' => 5])->assertRedirect(route('cart.index'));
        $this->get('/gio-hang')->assertViewHas('subtotal', 600000);

        $this->delete("/gio-hang/{$variant->id}")->assertRedirect(route('cart.index'));
        $this->get('/gio-hang')->assertSee('Giỏ hàng của bạn đang trống.');
    }

    // TC13
    public function test_quantity_cannot_exceed_stock(): void
    {
        $variant = $this->createVariant(['stock' => 3]);
        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 2]);

        $this->patch("/gio-hang/{$variant->id}", ['quantity' => 4])
            ->assertSessionHasErrors(['quantity' => 'Áo thun Basic chỉ còn 3 sản phẩm.']);
        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 2])->assertSessionHasErrors('quantity');

        $this->assertSame([$variant->id => 2], session('cart'));
    }

    public function test_invalid_quantity_and_unsellable_variant_are_rejected(): void
    {
        $variant = $this->createVariant();
        $inactive = $this->createVariant(['is_active' => false]);
        $hidden = $this->createVariant();
        $hidden->product->forceFill(['is_active' => false])->save();

        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 0])->assertSessionHasErrors('quantity');
        $this->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => -1])->assertSessionHasErrors('quantity');
        foreach ([$inactive->id, $hidden->id, 99999] as $id) {
            $this->post('/gio-hang', ['variant_id' => $id, 'quantity' => 1])->assertSessionHasErrors('variant_id');
        }
        $this->patch("/gio-hang/{$variant->id}", ['quantity' => 1])->assertNotFound();

        $this->delete('/gio-hang/99999999999999999999')->assertNotFound();

        $this->assertNull(session('cart'));
    }

    public function test_variant_deleted_after_adding_is_dropped_from_cart(): void
    {
        $kept = $this->createVariant();
        $deleted = $this->createVariant();
        $this->withSession(['cart' => [$kept->id => 1, $deleted->id => 1]]);
        $deleted->delete();

        $this->get('/gio-hang')->assertOk()->assertSee('Đã bỏ 1 sản phẩm không còn bán');
        $this->assertSame([$kept->id => 1], session('cart'));
    }
}
