@props(['product'])
@php
    $variants = $product->variants->sortBy(fn ($v) => App\Services\Cart::priceOf($v));
    $variant = $variants->firstWhere('stock', '>', 0) ?? $variants->first();
    $url = route('products.show', ['product'=>$product->slug, 'variant'=>$variant->id]);
@endphp
<article class="group relative min-w-0">
    <a class="block" href="{{ $url }}">
        <div class="relative overflow-hidden rounded-lg bg-surface">
            <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" class="aspect-3/4 w-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105">
            @if (!$product->variants->sum('stock'))
                <span class="tag">Hết hàng</span>
            @elseif ($variant->sale_price !== null)
                <span class="tag">−{{ round(100 * (1 - $variant->sale_price / $variant->price)) }}%</span>
            @endif
        </div>
        <h3 class="mt-3 text-sm font-bold sm:text-base">{{ $product->name }}</h3>
        <div class="mt-1 flex flex-wrap gap-x-2 text-sm">
            <x-money :value="App\Services\Cart::priceOf($variant)" />
            @if ($variant->sale_price !== null)<s class="text-muted"><x-money :value="$variant->price" /></s>@endif
        </div>
    </a>
</article>
