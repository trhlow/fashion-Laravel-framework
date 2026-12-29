<x-layouts.app title="Đặt hàng thành công">
    <div class="site-container py-20 text-center">
        <h1 class="mb-4 font-heading text-3xl font-bold">Đặt hàng thành công</h1>
        <p>Đơn <strong>#{{ $order->code }}</strong> đang chờ cửa hàng xác nhận.</p>
        <p class="mt-2 text-muted">{{ $order->methodLabel() }} · <x-money :value="$order->total" /></p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ url('/') }}" class="flex h-12 items-center rounded-full border border-ink px-8 font-bold">Tiếp tục mua sắm</a>
            <a href="{{ route('orders.show', $order->code) }}" class="flex h-12 items-center rounded-full bg-black px-8 font-bold text-white hover:bg-zinc-800">Theo dõi đơn hàng</a>
        </div>
    </div>
</x-layouts.app>
