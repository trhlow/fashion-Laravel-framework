{{-- Dùng chung cho trang chi tiết đơn của khách và của quản trị --}}
@props(['order'])
<div class="grid gap-8 md:grid-cols-[1fr_20rem]">
    <div>
        <x-order-items :items="$order->items" />
        <div class="mt-6 space-y-1 text-sm">
            <p class="font-bold">{{ $order->receiver_name }} / {{ $order->phone }}</p>
            <p>{{ $order->shipping_address }}</p>
            @if ($order->note)
                <p class="text-muted">Ghi chú: {{ $order->note }}</p>
            @endif
        </div>
    </div>
    <div class="space-y-4">
        <x-order-summary :subtotal="$order->subtotal" :discount="$order->discount" :shipping-fee="$order->shipping_fee" :total="$order->total" :coupon-code="$order->coupon_code" />
        <div class="space-y-1 text-sm text-muted">
            <p>{{ $order->methodLabel() }}</p>
            <p>{{ $order->paymentLabel() }}</p>
            <p>Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</p>
            @if ($order->delivered_at)
                <p>Giao lúc {{ $order->delivered_at->format('H:i d/m/Y') }}</p>
            @endif
            @if ($order->cancelled_at)
                <p>Hủy lúc {{ $order->cancelled_at->format('H:i d/m/Y') }}</p>
                @if ($order->cancel_reason)
                    <p>Lý do hủy: {{ $order->cancel_reason }}</p>
                @endif
            @endif
        </div>
    </div>
</div>
