@props(['subtotal', 'discount', 'shippingFee', 'total', 'couponCode' => null])
<dl class="space-y-3 text-sm">
    <div class="flex justify-between gap-4"><dt>Tạm tính</dt><dd><x-money :value="$subtotal" /></dd></div>
    <div class="flex justify-between gap-4"><dt>Vận chuyển</dt><dd><x-money :value="$shippingFee" /></dd></div>
    <div class="flex justify-between gap-4"><dt>Giảm giá @if ($couponCode)({{ $couponCode }})@endif</dt><dd><x-money :value="$discount" /></dd></div>
    <div class="flex justify-between gap-4 border-t border-line pt-3 text-base font-bold"><dt>Tổng cộng</dt><dd><x-money :value="$total" /></dd></div>
</dl>
