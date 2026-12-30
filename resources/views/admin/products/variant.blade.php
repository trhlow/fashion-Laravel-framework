<div data-row class="grid grid-cols-2 items-end gap-3 border-t border-line py-4 sm:grid-cols-3 xl:grid-cols-[1.5fr_1fr_.7fr_1fr_1fr_.8fr_auto]">
    @if (!empty($row['id']))
        <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $row['id'] }}">
        <input type="hidden" name="variants[{{ $i }}][original]" value="{{ $row['original'] ?? $row['stock'] }}">
    @endif
    @foreach (['sku'=>'SKU','color'=>'Màu','size'=>'Size','price'=>'Giá gốc','sale_price'=>'Giá ưu đãi','stock'=>'Tồn kho'] as $key=>$label)
        <label>{{ $label }}
            <input class="field px-2" type="{{ $loop->index >= 3 ? 'number':'text' }}" min="{{ $key==='price' ? 1 : 0 }}" @required($key !== 'sale_price') name="variants[{{ $i }}][{{ $key }}]" value="{{ $row[$key] ?? '' }}">
        </label>
    @endforeach
    <div class="flex h-11 items-center gap-2">
        <label><input type="checkbox" value="1" name="variants[{{ $i }}][is_active]" @checked($row['is_active'] ?? false)> Bán</label>
        @if (empty($row['id']))<button type="button" class="cursor-pointer text-red-700" onclick="this.closest('[data-row]').remove()">Bỏ</button>@endif
    </div>
</div>
