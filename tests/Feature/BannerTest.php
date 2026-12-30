<?php

namespace Tests\Feature;

use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_scope_returns_only_enabled_banners_in_order(): void
    {
        Banner::create(['image' => 'b.webp', 'sort_order' => 2]);
        Banner::create(['image' => 'tat.webp', 'sort_order' => 0, 'is_active' => false]);
        Banner::create(['image' => 'a.webp', 'sort_order' => 1]);

        $this->assertSame(['a.webp', 'b.webp'], Banner::active()->pluck('image')->all());
    }

    public function test_new_banner_is_active_by_default(): void
    {
        $this->assertTrue(Banner::create(['image' => 'x.webp'])->refresh()->is_active);
    }
}
