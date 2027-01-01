<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_orders_cover_every_status_and_seeding_again_adds_nothing(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(12, Order::count());
        $this->assertEqualsCanonicalizing(array_keys(Order::STATUS_LABELS), Order::distinct()->pluck('status')->all());
        $this->assertSame(3, Coupon::firstWhere('code', 'VORA10')->used_count);
        $this->assertTrue(Order::where('status', 'delivered')->get()->every(fn ($order) => $order->payment_status === 'paid' && $order->delivered_at->isPast()));
        $stock = ProductVariant::sum('stock');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame([12, 6, $stock], [Order::count(), Coupon::count(), ProductVariant::sum('stock')]);
    }
}
