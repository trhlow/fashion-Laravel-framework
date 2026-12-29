<x-layouts.app title="Đơn hàng của tôi">
    <div class="site-container py-10">
        <h1 class="mb-6 font-heading text-3xl font-bold">Đơn hàng của tôi</h1>

        <nav aria-label="Lọc theo trạng thái" class="mb-6 flex gap-2 overflow-x-auto pb-2 text-sm">
            @foreach (['' => 'Tất cả'] + App\Models\Order::STATUS_LABELS as $value => $label)
                <a href="{{ route('orders.index', array_filter(['status' => $value])) }}" @if ($value === ($status ?? '')) aria-current="page" @endif
                    class="rounded-full border border-line px-4 py-2 whitespace-nowrap aria-[current=page]:border-ink aria-[current=page]:bg-ink aria-[current=page]:text-white">{{ $label }}</a>
            @endforeach
        </nav>

        @forelse ($orders as $order)
            <article class="mb-4 rounded-md border border-line p-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <p><strong>#{{ $order->code }}</strong> <span class="text-muted">/ {{ $order->created_at->format('d.m.Y') }}</span></p>
                    <x-order-status :$order />
                </div>
                <ul class="mb-3 text-sm">
                    @foreach ($order->items as $item)
                        <li>{{ $item->product_name }} <span class="text-muted">– {{ $item->color }} / {{ $item->size }} × {{ $item->quantity }}</span></li>
                    @endforeach
                </ul>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p>Tổng tiền: <x-money :value="$order->total" class="font-bold" /></p>
                    <a href="{{ route('orders.show', $order->code) }}" class="font-bold text-brand hover:underline">Xem chi tiết</a>
                </div>
            </article>
        @empty
            <p class="mb-4">Chưa có đơn hàng nào.</p>
            <a href="{{ url('/') }}" class="font-bold text-brand hover:underline">Tiếp tục mua sắm</a>
        @endforelse

        {{ $orders->links() }}
    </div>
</x-layouts.app>
