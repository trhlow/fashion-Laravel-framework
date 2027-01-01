{{-- Ô nhập mã giảm giá. Trang dùng component này phải có <form id="coupon-form"> gửi tới coupon.apply,
     vì ở trang thanh toán ô này nằm trong form đặt hàng mà HTML không cho lồng form. --}}
@props(['coupon', 'notice' => null])
@php($error = $errors->first('coupon_code') ?: $notice)
<div {{ $attributes }}>
    @if ($coupon)
        <div class="flex items-center justify-between gap-3 rounded-md border border-line bg-white px-4 py-3 text-sm">
            <p>Mã giảm giá: <strong>{{ $coupon->code }}</strong></p>
            <button type="submit" form="coupon-form" name="_method" value="DELETE" class="cursor-pointer text-muted hover:text-red-700 hover:underline">Bỏ mã</button>
        </div>
    @else
        <label for="coupon_code" class="mb-2 block text-sm font-bold">Mã giảm giá</label>
        <div class="flex gap-3">
            <input id="coupon_code" name="coupon_code" form="coupon-form" required maxlength="50" autocomplete="off" placeholder="Nhập mã ưu đãi" value="{{ old('coupon_code') }}"
                @if ($error) aria-invalid="true" aria-describedby="coupon-error" @endif
                class="h-12 min-w-0 flex-1 rounded-md border border-line bg-white px-4 text-sm uppercase placeholder:normal-case focus:border-brand focus:outline-none">
            <button type="submit" form="coupon-form" class="btn secondary">Áp dụng</button>
        </div>
    @endif
    @if ($error)
        <p id="coupon-error" role="alert" class="mt-2 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
