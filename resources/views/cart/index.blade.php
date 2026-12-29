{{-- View tạm của bước 3.3; bước 4.1 thay bằng giao diện của Dinh (wireframe 04) --}}
<x-layouts.app title="Giỏ hàng">
    <div class="site-container py-10">
        <h1 class="mb-6 font-heading text-3xl font-bold">Giỏ hàng ({{ $items->sum('quantity') }})</h1>

        <x-error-list />
        @if ($removed)
            <p role="alert" class="mb-6 rounded-md bg-surface px-4 py-3 text-sm">Đã bỏ {{ $removed }} sản phẩm không còn bán khỏi giỏ hàng.</p>
        @endif

        @if ($items->isEmpty())
            <p class="mb-4">Giỏ hàng của bạn đang trống.</p>
            <a href="{{ url('/') }}" class="font-bold text-brand hover:underline">← Tiếp tục mua sắm</a>
        @else
            <div class="grid gap-10 lg:grid-cols-[1fr_22rem]">
                <div>
                    <ul class="divide-y divide-line border-y border-line">
                        @foreach ($items as $item)
                            <li class="flex gap-4 py-5">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="aspect-3/4 w-24 shrink-0 rounded-md bg-surface object-cover">
                                <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="font-bold">{{ $item['name'] }}</p>
                                        <p class="text-sm text-muted">{{ $item['color'] }} / Size {{ $item['size'] }}</p>
                                        <p class="text-sm"><x-money :value="$item['price']" /></p>
                                        @if ($item['quantity'] > $item['stock'])
                                            <p class="text-sm text-red-700">{{ $item['stock'] > 0 ? "Chỉ còn {$item['stock']} sản phẩm" : 'Đã hết hàng' }}</p>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('cart.update', $item['variant_id']) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $item['stock']) }}"
                                            aria-label="Số lượng {{ $item['name'] }}" class="h-11 w-20 rounded-md border border-line px-3">
                                        <button type="submit" class="h-11 cursor-pointer rounded-md border border-ink px-4 text-sm font-bold">Cập nhật</button>
                                    </form>
                                    <div class="sm:text-right">
                                        <x-money :value="$item['line_total']" class="font-bold" />
                                        <form method="POST" action="{{ route('cart.remove', $item['variant_id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="mt-2 cursor-pointer text-sm text-red-700 hover:underline">Xóa</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ url('/') }}" class="mt-6 inline-block font-bold text-brand hover:underline">← Tiếp tục mua sắm</a>
                </div>

                <section class="h-fit rounded-md border border-line p-6">
                    <h2 class="mb-4 font-heading text-xl font-bold">Tóm tắt đơn hàng</h2>
                    <p class="flex justify-between gap-4 font-bold"><span>Tạm tính</span> <x-money :value="$subtotal" /></p>
                    <p class="mt-2 mb-6 text-sm text-muted">Phí vận chuyển tính khi đặt hàng.</p>
                    <a href="{{ route('checkout.index') }}" class="flex h-12 items-center justify-center rounded-full bg-black font-bold text-white hover:bg-zinc-800">Tiến hành thanh toán →</a>
                </section>
            </div>
        @endif
    </div>
</x-layouts.app>
