<x-layouts.app :admin="true" title="Tổng quan">
    <div class="site-container space-y-6 py-8">
        <h1 class="font-heading text-3xl font-bold">Tổng quan <span class="text-base text-muted">Tháng {{ now()->format('m/Y') }}</span></h1>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <section class="panel"><h2 class="text-sm text-muted">Doanh thu tháng</h2><x-money class="mt-3 block text-xl font-bold" :value="array_sum($weeks)" /></section>
            @foreach (['Đơn trong tháng'=>$monthly,'Chờ xác nhận'=>$pending,'Biến thể còn ≤ 5'=>$low] as $label=>$value)
                <section class="panel"><h2 class="text-sm text-muted">{{ $label }}</h2><p class="mt-3 text-xl font-bold">{{ $value }}</p></section>
            @endforeach
        </div>
        <div class="grid gap-5 xl:grid-cols-2">
            <section class="panel">
                <h2 class="mb-5 text-lg font-bold">Doanh thu theo tuần</h2>
                @foreach ($weeks as $index=>$amount)
                    <div class="my-4 flex items-center gap-3 text-sm">
                        Tuần {{ $index+1 }}
                        <div class="h-3 flex-1 rounded-full bg-surface"><div class="h-full rounded-full bg-brand" style="width:{{ 100*$amount/max(1,max($weeks)) }}%"></div></div>
                        <x-money :value="$amount" />
                    </div>
                @endforeach
                <p class="text-xs text-muted">Đơn đã giao và đã thanh toán, sau giảm giá, chưa gồm phí vận chuyển.</p>
            </section>
            <section class="panel">
                <h2 class="mb-5 text-lg font-bold">Bán chạy trong tháng</h2>
                @forelse ($best as $row)
                    <div class="flex justify-between border-b border-line py-3">{{ $row->name }} <strong>{{ $row->units }}</strong></div>
                @empty
                    <p class="text-sm text-muted">Chưa có đơn đã giao và thanh toán trong tháng.</p>
                @endforelse
            </section>
        </div>
        <section class="panel">
            <h2 class="mb-4 text-lg font-bold">Đơn gần đây</h2>
            @forelse ($latest as $order)
                <a href="{{ route('admin.orders.show',$order->code) }}" class="grid gap-3 border-t border-line py-4 text-sm hover:text-brand md:grid-cols-4">
                    <strong>#{{ $order->code }}</strong><span>{{ $order->created_at->format('d/m/Y') }}</span>
                    <x-money :value="$order->total" /><x-order-status :$order />
                </a>
            @empty
                <p class="text-sm text-muted">Chưa có đơn hàng.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>
