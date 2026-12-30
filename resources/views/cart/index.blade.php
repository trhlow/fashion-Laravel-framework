<x-layouts.app title="Giỏ hàng">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-8 sm:py-12">
        <h1 class="mb-7 flex items-center gap-3 font-heading text-3xl font-bold sm:mb-10 sm:text-4xl">
            Giỏ hàng
            <span class="rounded-full bg-surface px-3 py-1 font-sans text-sm text-muted">{{ $items->sum('quantity') }} sản phẩm</span>
        </h1>

        <x-error-list />
        @if ($removed)
            <p role="alert" class="mb-6 rounded-md bg-surface px-4 py-3 text-sm">Đã bỏ {{ $removed }} sản phẩm không còn bán khỏi giỏ hàng.</p>
        @endif

        @if ($items->isEmpty())
            <div class="flex flex-col items-center gap-5 rounded-xl bg-surface px-5 py-8 text-center sm:flex-row sm:px-8 sm:text-left">
                <div class="grid size-16 shrink-0 place-items-center rounded-full bg-white">
                    <img src="{{ asset('images/icons/bag.svg') }}" alt="" class="size-8">
                </div>
                <p class="font-heading text-xl font-bold sm:text-2xl">Giỏ hàng của bạn đang trống.</p>
                <a href="{{ route('products.index') }}" class="btn shrink-0 sm:ml-auto">
                    Tiếp tục mua sắm
                    <img src="{{ asset('images/icons/arrow.svg') }}" alt="" class="size-5">
                </a>
            </div>
        @else
            <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.55fr)_minmax(22rem,1fr)] xl:gap-14">
                <div>
                    <ul class="divide-y divide-line border-b border-line">
                        @foreach ($items as $item)
                            @php
                                $quantity = $item['quantity'];
                                $limit = min(1000, $item['stock']);
                                $label = "{$item['name']}, {$item['color']}, size {$item['size']}";
                            @endphp
                            <li class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-4 gap-y-3 py-6 first:pt-0 sm:gap-x-6">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                    class="aspect-3/4 w-24 rounded-md bg-surface object-cover sm:row-span-2 sm:w-36">
                                <div class="self-center sm:flex sm:items-start sm:justify-between sm:gap-4">
                                    <div>
                                        <h2 class="font-heading text-lg font-bold wrap-anywhere sm:text-xl">{{ $item['name'] }}</h2>
                                        <p class="mt-1 text-sm text-muted sm:text-base">{{ $item['color'] }} / Size {{ $item['size'] }}</p>
                                        @if ($quantity > 1)
                                            <p class="mt-1 text-sm text-muted"><x-money :value="$item['price']" /> / sản phẩm</p>
                                        @endif
                                        @if ($quantity > $item['stock'])
                                            <p class="mt-2 text-sm text-red-700">{{ $item['stock'] ? "Chỉ còn {$item['stock']} sản phẩm" : 'Đã hết hàng' }}</p>
                                        @endif
                                    </div>
                                    <x-money :value="$item['line_total']" class="mt-2 block font-bold sm:mt-0 sm:text-lg" />
                                </div>
                                <div class="col-span-2 flex items-center justify-between sm:col-span-1">
                                    <form method="POST" action="{{ route('cart.update', $item['variant_id']) }}"
                                        class="flex items-center rounded-md border border-line">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ min($limit, $quantity - 1) }}"
                                            aria-label="Giảm số lượng {{ $label }}" @disabled($quantity <= 1 || !$limit)
                                            class="grid size-11 cursor-pointer place-items-center enabled:hover:bg-surface disabled:cursor-default disabled:opacity-25">
                                            <img src="{{ asset('images/icons/minus.svg') }}" alt="" class="size-4">
                                        </button>
                                        <span class="min-w-10 text-center text-sm font-bold tabular-nums">{{ $quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $quantity + 1 }}"
                                            aria-label="Tăng số lượng {{ $label }}" @disabled($quantity >= $limit)
                                            class="grid size-11 cursor-pointer place-items-center enabled:hover:bg-surface disabled:cursor-default disabled:opacity-25">
                                            <img src="{{ asset('images/icons/plus.svg') }}" alt="" class="size-4">
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.remove', $item['variant_id']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Xóa {{ $label }}" class="flex h-11 cursor-pointer items-center gap-2 text-sm text-muted hover:text-red-700 hover:underline">
                                            <img src="{{ asset('images/icons/delete.svg') }}" alt="" class="size-4"> Xóa
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <fieldset disabled class="my-6">
                        <legend class="mb-3 text-sm font-bold">Mã giảm giá <span class="ml-2 font-normal text-muted">Sắp ra mắt</span></legend>
                        <div class="flex gap-3">
                            <input aria-label="Mã giảm giá" placeholder="Nhập mã ưu đãi" class="h-12 min-w-0 flex-1 rounded-md border border-line px-4 text-sm">
                            <button type="button" class="btn secondary sm:px-12">Áp dụng</button>
                        </div>
                    </fieldset>
                    <a href="{{ route('products.index') }}" class="btn secondary">
                        <img src="{{ asset('images/icons/arrow.svg') }}" alt="" class="size-5 rotate-180">
                        Tiếp tục mua sắm
                    </a>
                </div>

                <section class="rounded-xl bg-surface p-5 sm:p-8 lg:sticky lg:top-26">
                    <h2 class="mb-7 font-heading text-2xl font-bold">Tóm tắt đơn hàng</h2>
                    <dl class="space-y-5 text-sm sm:text-base">
                        <div class="flex justify-between gap-3">
                            <dt>Tạm tính</dt><dd class="font-bold"><x-money :value="$subtotal" /></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt>Vận chuyển</dt><dd class="text-right text-muted">Tính khi đặt hàng</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt>Giảm giá</dt><dd class="font-bold"><x-money :value="0" /></dd>
                        </div>
                        <div class="flex flex-wrap justify-between gap-2 border-t border-line pt-5 text-lg font-bold">
                            <dt>Tổng cộng</dt><dd><x-money :value="$subtotal" /></dd>
                        </div>
                    </dl>
                    @if ($items->contains(fn ($item) => $item['quantity'] > $item['stock']))
                        <p role="alert" class="mt-6 text-sm text-red-700">Hãy giảm số lượng hoặc xóa sản phẩm hết hàng để thanh toán.</p>
                    @else
                        <a href="{{ route('checkout.index') }}" class="btn mt-7 min-h-14 w-full">
                            Tiến hành thanh toán
                            <img src="{{ asset('images/icons/arrow.svg') }}" alt="" class="size-5">
                        </a>
                    @endif
                </section>
            </div>
        @endif

        @if ($suggestions->isNotEmpty())
            <section class="mt-12">
                <h2 class="mb-5 font-heading text-2xl font-bold">Có thể bạn thích</h2>
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-6 lg:grid-cols-4">
                    @foreach ($suggestions as $product)
                        @php($prices = $product->variants->map(fn ($variant) => App\Services\Cart::priceOf($variant)))
                        @php($differentPrices = $prices->min() !== $prices->max())
                        <form method="POST" action="{{ route('cart.add') }}" class="flex min-w-0 flex-col">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            {{-- Tên sản phẩm bên dưới đã là liên kết, nên ảnh không cần nhận tiêu điểm bàn phím. --}}
                            <a href="{{ route('products.show',$product->slug) }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ $product->thumbnail ? Storage::disk('public')->url($product->thumbnail) : asset('images/brand/placeholder.svg') }}"
                                    alt="" class="aspect-3/4 w-full rounded-lg bg-surface object-cover">
                            </a>
                            <h3 class="mt-4 mb-1 flex-1 text-sm font-bold sm:text-base"><a href="{{ route('products.show',$product->slug) }}">{{ $product->name }}</a></h3>
                            <p class="text-sm">@if ($differentPrices) Từ @endif <x-money :value="$prices->min()" /></p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <select required name="variant_id" aria-label="Chọn màu và size cho {{ $product->name }}" class="h-11 min-w-0 flex-[1_1_9rem] rounded-md border border-line bg-white px-2 text-sm">
                                    <option value="">Chọn màu, size</option>
                                    @foreach ($product->variants as $variant)
                                        <option value="{{ $variant->id }}">{{ $variant->color }} / {{ $variant->size }} @if ($differentPrices) · {{ number_format($prices[$loop->index], 0, ',', '.') }} đ @endif</option>
                                    @endforeach
                                </select>
                                <button type="submit" aria-label="Thêm {{ $product->name }} vào giỏ" class="btn small grow">Thêm vào giỏ</button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
