{{-- Tạm dùng layout khách; đổi sang layout admin khi Dinh bàn giao (A01) --}}
<x-layouts.app title="Quản lý đơn hàng">
    <div class="site-container py-10">
        <a href="{{ route('admin.dashboard') }}" class="font-bold text-brand hover:underline">← Quản trị</a>
        <h1 class="mt-4 mb-6 font-heading text-3xl font-bold">Xử lý đơn hàng</h1>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-6 flex gap-2">
            <select name="status" aria-label="Lọc theo trạng thái" class="h-11 rounded-md border border-line px-3">
                <option value="">Mọi trạng thái</option>
                @foreach (App\Models\Order::STATUS_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected($value === $status)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-11 cursor-pointer rounded-md border border-ink px-4 text-sm font-bold">Lọc</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-ink">
                    <tr>
                        @foreach (['Mã đơn', 'Ngày đặt', 'Người nhận', 'Tổng tiền', 'Thanh toán', 'Trạng thái'] as $heading)
                            <th scope="col" class="px-3 py-3 whitespace-nowrap">{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-3 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-brand hover:underline">#{{ $order->code }}</a></td>
                            <td class="px-3 py-3">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-3 py-3">{{ $order->receiver_name }}</td>
                            <td class="px-3 py-3"><x-money :value="$order->total" /></td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $order->paymentLabel() }}</td>
                            <td class="px-3 py-3"><x-order-status :$order /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-muted">Chưa có đơn hàng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-layouts.app>
