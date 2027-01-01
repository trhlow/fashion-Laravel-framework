<x-layouts.app title="Thanh toán trực tuyến (mô phỏng)">
    <div class="site-container max-w-2xl py-12">
        <h1 class="mb-4 font-heading text-3xl font-bold">Thanh toán trực tuyến (mô phỏng)</h1>
        <p class="mb-6 rounded-md bg-surface px-4 py-3 text-sm">Đây là trang mô phỏng cho đồ án: không trừ tiền thật và không yêu cầu số thẻ. Hãy chọn kết quả thanh toán.</p>

        <x-error-list />
        @if ($order->payment_status === App\Models\Order::PAYMENT_FAILED)
            <p role="alert" class="mb-6 rounded-md border border-red-700 px-4 py-3 text-sm text-red-700">Thanh toán thất bại. Đơn vẫn được giữ, bạn có thể thử lại hoặc hủy đơn.</p>
        @endif

        <dl class="mb-8 space-y-3 rounded-xl border border-line p-5">
            <div class="flex justify-between gap-4"><dt>Mã đơn</dt><dd class="font-bold">#{{ $order->code }}</dd></div>
            <div class="flex justify-between gap-4"><dt>Số tiền</dt><dd><x-money :value="$order->total" class="font-bold" /></dd></div>
        </dl>

        <form method="POST" action="{{ route('payment.store', $order->code) }}" class="flex flex-wrap gap-4">
            @csrf
            <button type="submit" name="result" value="success" class="btn">Thanh toán thành công</button>
            <button type="submit" name="result" value="failed" class="btn danger">Thanh toán thất bại</button>
        </form>
        <a href="{{ route('orders.show', $order->code) }}" class="mt-8 inline-block text-sm text-muted hover:underline">Để sau, xem đơn hàng</a>
    </div>
</x-layouts.app>
