<x-layouts.app :title="$product->name">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-8">
        <nav class="mb-6 text-sm text-muted">
            <a href="{{ route('products.index') }}">Sản phẩm</a>
            @foreach (array_filter([$product->category->parent, $product->category]) as $category)
                / <a href="{{ route('products.index',['category'=>$category->slug]) }}">{{ $category->name }}</a>
            @endforeach
        </nav>
        <x-error-list />
        @php
            $images = $product->images->pluck('path')->map(fn ($path) => Storage::disk('public')->url($path))->prepend($product->imageUrl())->unique();
            $available = $product->variants->where('stock', '>', 0);
            $first = $available->firstWhere('id', request()->integer('variant')) ?? $available->first() ?? $product->variants->first();
        @endphp
        <div data-detail class="grid items-start gap-7 md:grid-cols-2 lg:gap-16">
            <div>
                <img data-main src="{{ $images->first() }}" alt="{{ $product->name }}" class="aspect-3/4 max-h-[75svh] w-full rounded-lg bg-surface object-contain">
                @if ($images->count()>1)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($images as $url)
                            <button type="button" data-photo class="cursor-pointer overflow-hidden rounded border border-line hover:border-ink"><img src="{{ $url }}" alt="Ảnh {{ $loop->iteration }}" class="h-24 w-18 object-cover"></button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="space-y-6 md:pt-4">
                <div>
                    <p class="mb-2 text-xs font-bold tracking-widest text-muted uppercase">{{ $product->brand?->name }}</p>
                    <h1 class="font-heading text-3xl font-bold sm:text-4xl">{{ $product->name }}</h1>
                    <div aria-live="polite" class="mt-4 flex flex-wrap items-center gap-3">
                        <strong data-price class="text-xl"><x-money :value="App\Services\Cart::priceOf($first)" /></strong>
                        <s data-original class="text-muted">@if ($first->sale_price !== null)<x-money :value="$first->price" />@endif</s>
                    </div>
                </div>
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-5" data-buy>
                    @csrf
                    <fieldset class="space-y-3">
                        <legend class="mb-2 text-sm font-bold">Màu sắc và kích thước</legend>
                        @foreach ($product->variants->groupBy('color') as $color=>$variants)
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="mr-2 text-sm">{{ $color }}</span>
                                @foreach ($variants as $variant)
                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" type="radio" name="variant_id" value="{{ $variant->id }}" @checked($first->is($variant)) @disabled(!$variant->stock)
                                            aria-label="{{ $color }} / {{ $variant->size }}" data-price="{{ App\Services\Cart::priceOf($variant) }}" data-original="{{ $variant->price }}" data-stock="{{ $variant->stock }}">
                                        <span class="grid h-11 min-w-11 place-items-center rounded border border-line px-2 text-sm peer-checked:bg-ink peer-checked:text-white peer-focus-visible:outline-2 peer-disabled:cursor-default peer-disabled:line-through peer-disabled:opacity-40">{{ $variant->size }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </fieldset>
                    <details class="text-sm">
                        <summary class="cursor-pointer underline underline-offset-4">Hướng dẫn chọn size</summary>
                        <p class="mt-3 text-muted">Đo vòng ngực ở vị trí rộng nhất, vòng eo ở phần hẹp nhất và vòng hông ở phần rộng nhất. Đối chiếu với số đo của mẫu bạn đang mặc. Nếu ở giữa hai size, chọn size lớn hơn để mặc thoải mái.</p>
                    </details>
                    <div class="flex items-center gap-4">
                        <div class="flex rounded-md border border-line">
                            <button type="button" class="size-11 cursor-pointer" data-step="-1" aria-label="Giảm">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ max(1,min(1000,$first->stock)) }}" required class="w-14 text-center" aria-label="Số lượng">
                            <button type="button" class="size-11 cursor-pointer" data-step="1" aria-label="Tăng">+</button>
                        </div>
                        <span class="text-sm text-muted" data-stock aria-live="polite">{{ $first->stock ? "Còn $first->stock sản phẩm" : 'Hết hàng' }}</span>
                    </div>
                    <p data-error role="alert" class="text-sm text-red-700"></p>
                    <div class="grid gap-3 lg:grid-cols-2">
                        <button class="btn" @disabled(!$first->stock)>Thêm vào giỏ hàng</button>
                        <button class="btn secondary" name="checkout" value="1" @disabled(!$first->stock)>Mua ngay</button>
                    </div>
                    <p data-cart-notice @if (!session('cart')) hidden @endif class="text-xs text-muted">Mua ngay sẽ thanh toán cùng các sản phẩm trong giỏ.</p>
                </form>
                <div class="flex flex-wrap gap-6 text-sm underline underline-offset-4">
                    <form action="{{ route('compare.toggle',$product) }}" method="POST">
                        @csrf
                        <button class="cursor-pointer">{{ in_array($product->id,session('compare',[])) ? 'Bỏ khỏi' : 'Thêm vào' }} so sánh</button>
                    </form>
                </div>
                @if ($product->description)
                    <details class="border-y border-line py-5" open>
                        <summary class="cursor-pointer font-bold">Mô tả sản phẩm</summary>
                        <p class="mt-3 text-sm leading-relaxed whitespace-pre-line text-muted">{{ $product->description }}</p>
                    </details>
                @endif
            </div>
        </div>
        @include('catalog.reviews')
        <x-product-row :products="$related" heading="Sản phẩm liên quan" />
        <x-product-row :products="$recent" heading="Đã xem gần đây" />
    </div>
</x-layouts.app>
