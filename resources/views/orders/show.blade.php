<x-layouts.app title="Đơn hàng #{{ $order->code }}">
    <div class="site-container max-w-4xl py-10">
        <a href="{{ route('orders.index') }}" class="font-bold text-brand hover:underline">← Đơn hàng của tôi</a>
        <div class="mt-4 mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-heading text-3xl font-bold">Đơn #{{ $order->code }}</h1>
            <x-order-status :$order />
        </div>

        <x-error-list />
        <x-order-details :$order />

        @if ($order->awaitsOnlinePayment())
            <a href="{{ route('payment.show', $order->code) }}" class="btn mt-8">Thanh toán trực tuyến (mô phỏng)</a>
        @endif

        @if ($order->canBeCancelledByCustomer())
            <details class="mt-8 rounded-md border border-line p-5" @if ($errors->has('cancel_reason')) open @endif>
                <summary class="cursor-pointer font-bold text-red-700">Hủy đơn hàng</summary>
                <form method="POST" action="{{ route('orders.cancel', $order->code) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <label for="cancel_reason" class="block text-sm font-bold">Lý do hủy (tùy chọn)</label>
                    <input id="cancel_reason" name="cancel_reason" maxlength="255" value="{{ old('cancel_reason') }}" class="h-11 w-full rounded-md border border-line px-4">
                    <button type="submit" class="btn danger">Xác nhận hủy đơn</button>
                </form>
            </details>
        @endif
    </div>
</x-layouts.app>
