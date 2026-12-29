@props(['order'])
@php($color = match ($order->status) {
    'delivered' => 'border-green-700 text-green-700',
    'cancelled' => 'border-red-700 text-red-700',
    default => 'border-ink text-ink',
})
<span class="inline-block rounded-full border px-3 py-1 text-xs font-bold whitespace-nowrap {{ $color }}">{{ $order->statusLabel() }}</span>
