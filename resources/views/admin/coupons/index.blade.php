<x-layouts.app :admin="true" title="Mã giảm giá">
    <div class="site-container space-y-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-heading text-3xl font-bold">Mã giảm giá ({{ $coupons->total() }})</h1>
            <a class="btn" href="{{ route('admin.coupons.create') }}">+ Thêm mã</a>
        </div>
        <div class="panel overflow-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-muted">
                    <tr>@foreach (['Mã', 'Mức giảm', 'Đơn tối thiểu', 'Đã dùng', 'Bắt đầu', 'Kết thúc', 'Trạng thái', 'Thao tác'] as $label)<th scope="col" class="p-3">{{ $label }}</th>@endforeach</tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        @php($reason = $coupon->unavailableReason())
                        <tr class="border-t border-line">
                            <td class="p-3 font-bold">{{ $coupon->code }}</td>
                            <td class="p-3">@if ($coupon->type === App\Models\Coupon::TYPE_PERCENT){{ $coupon->value }}%@else<x-money :value="$coupon->value" />@endif</td>
                            <td class="p-3"><x-money :value="$coupon->min_order" /></td>
                            <td class="p-3">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                            <td class="p-3">{{ $coupon->starts_at?->format('H:i d/m/Y') ?? '—' }}</td>
                            <td class="p-3">{{ $coupon->expires_at?->format('H:i d/m/Y') ?? '—' }}</td>
                            <td @class(['p-3 font-bold', 'text-green-700' => ! $reason, 'text-red-700' => $reason])>{{ Str::ucfirst($reason ?? 'đang áp dụng') }}</td>
                            <td class="p-3">
                                <a class="mr-3 font-bold text-brand" href="{{ route('admin.coupons.edit', $coupon) }}">Sửa</a>
                                <form class="inline" method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Xóa mã này? Đơn cũ vẫn giữ thông tin giảm giá.')">
                                    @csrf @method('DELETE')
                                    <button class="cursor-pointer text-red-700">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-6">Chưa có mã giảm giá nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $coupons->links() }}
    </div>
</x-layouts.app>
