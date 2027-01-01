@php($title = $coupon->exists ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá')
<x-layouts.app :admin="true" :$title>
    <div class="site-container max-w-4xl py-8">
        <h1 class="mb-6 font-heading text-3xl font-bold">{{ $title }}</h1>
        <x-error-list />
        <form method="POST" class="space-y-6 text-sm" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
            @csrf
            @if ($coupon->exists) @method('PUT') @endif
            <section class="panel grid gap-5 sm:grid-cols-2">
                <label class="col-span-full">Mã (chữ không dấu, số, - và _)
                    <input class="field uppercase" required maxlength="50" name="code" value="{{ old('code', $coupon->code) }}">
                </label>
                <label>Loại giảm giá
                    <select class="field" name="type">
                        @foreach ([App\Models\Coupon::TYPE_PERCENT => 'Theo phần trăm (%)', App\Models\Coupon::TYPE_FIXED => 'Số tiền cố định (đ)'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $coupon->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Mức giảm
                    <input class="field" type="number" required min="1" name="value" value="{{ old('value', $coupon->value) }}">
                </label>
                <label>Đơn tối thiểu (đ)
                    <input class="field" type="number" min="0" name="min_order" value="{{ old('min_order', $coupon->min_order) }}">
                </label>
                <label>Số lượt dùng tối đa (để trống nếu không giới hạn)
                    <input class="field" type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}">
                </label>
                <label>Bắt đầu (tùy chọn)
                    <input class="field" type="datetime-local" name="starts_at" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}">
                </label>
                <label>Kết thúc (tùy chọn)
                    <input class="field" type="datetime-local" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}">
                </label>
                <label class="col-span-full"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))> Cho phép sử dụng</label>
            </section>
            <div class="flex justify-end gap-3">
                <a class="btn secondary" href="{{ route('admin.coupons.index') }}">Hủy</a>
                <button class="btn">Lưu mã giảm giá</button>
            </div>
        </form>
    </div>
</x-layouts.app>
