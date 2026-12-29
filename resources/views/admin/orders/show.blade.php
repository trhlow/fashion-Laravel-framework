{{-- Tạm dùng layout khách; đổi sang layout admin khi Dinh bàn giao (A01) --}}
@php($actions = ['confirmed' => 'Xác nhận đơn', 'shipping' => 'Bắt đầu giao hàng', 'delivered' => 'Đã giao thành công'])
<x-layouts.app title="Đơn hàng #{{ $order->code }}">
    <div class="site-container max-w-5xl py-10">
        <a href="{{ route('admin.orders.index') }}" class="font-bold text-brand hover:underline">← Danh sách đơn</a>
        <div class="mt-4 mb-2 flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-heading text-3xl font-bold">Đơn #{{ $order->code }}</h1>
            <x-order-status :$order />
        </div>
        <p class="mb-6 text-sm text-muted">Tài khoản đặt: {{ $order->user->name }} ({{ $order->user->email }})</p>

        <x-error-list />
        <x-order-details :$order />

        <div class="mt-8 flex flex-col items-start gap-4">
            @foreach ($order->nextStatuses() as $next)
                @if ($next === 'cancelled')
                    <details class="w-full rounded-md border border-line p-5" @if ($errors->has('cancel_reason')) open @endif>
                        <summary class="cursor-pointer font-bold text-red-700">Hủy đơn</summary>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <label for="cancel_reason" class="block text-sm font-bold">Lý do hủy</label>
                            <input id="cancel_reason" name="cancel_reason" required maxlength="255" value="{{ old('cancel_reason') }}" class="h-11 w-full rounded-md border border-line px-4">
                            <button type="submit" class="h-11 cursor-pointer rounded-full bg-red-700 px-6 font-bold text-white">Xác nhận hủy đơn</button>
                        </form>
                    </details>
                @else
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" class="h-12 cursor-pointer rounded-full bg-black px-8 font-bold text-white hover:bg-zinc-800">{{ $actions[$next] }}</button>
                    </form>
                @endif
            @endforeach
        </div>
    </div>
</x-layouts.app>
