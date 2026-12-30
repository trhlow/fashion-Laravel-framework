<section data-items="{{ $items->sum('quantity') }}">
    <h2 class="mb-6 font-heading text-2xl font-bold">Giỏ hàng ({{ $items->sum('quantity') }})</h2>
    @forelse ($items as $item)
        <div class="flex items-center gap-3 border-b border-line py-4 text-sm">
            <img class="w-16 rounded" src="{{ $item['image'] }}" alt="">
            <div class="flex-1"><strong>{{ $item['name'] }}</strong><p class="text-muted">{{ $item['color'] }} / {{ $item['size'] }} × {{ $item['quantity'] }}</p></div>
            <x-money :value="$item['line_total']" />
        </div>
    @empty
        <p>Giỏ hàng của bạn đang trống.</p>
    @endforelse
    <div class="my-6 flex justify-between font-bold">Tạm tính <x-money :value="$items->sum('line_total')" /></div>
    <a class="btn w-full" href="{{ route('cart.index') }}">Xem giỏ hàng</a>
    <a class="btn secondary mt-3 w-full" href="{{ route('products.index') }}">Tiếp tục mua sắm</a>
</section>
