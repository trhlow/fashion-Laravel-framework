@props(['items'])
<ul class="divide-y divide-line border-y border-line">
    @foreach ($items as $item)
        <li class="flex justify-between gap-4 py-4">
            <div>
                <p class="font-bold">{{ $item->product_name }}</p>
                <p class="text-sm text-muted">{{ $item->color }} / {{ $item->size }} × {{ $item->quantity }}</p>
                <p class="text-sm text-muted">SKU: {{ $item->sku }}</p>
            </div>
            <x-money :value="$item->lineTotal()" />
        </li>
    @endforeach
</ul>
