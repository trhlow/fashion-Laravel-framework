<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use Illuminate\Http\Request;

// Mã giảm giá của giỏ hàng, dùng ở cả trang giỏ hàng và trang thanh toán.
// withInput() giữ lại địa chỉ khách đang nhập dở ở trang thanh toán.
class CouponController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function store(Request $request)
    {
        $data = $request->validate(
            ['coupon_code' => ['required', 'string', 'max:50']],
            ['coupon_code.*' => 'Vui lòng nhập mã giảm giá hợp lệ.'],
        );

        $coupon = $this->cart->applyCoupon($data['coupon_code']);

        return back(fallback: route('cart.index'))->withInput($request->except('coupon_code'))
            ->with('status', "Đã áp dụng mã {$coupon->code}.");
    }

    public function destroy(Request $request)
    {
        $this->cart->removeCoupon();

        return back(fallback: route('cart.index'))->withInput()->with('status', 'Đã bỏ mã giảm giá.');
    }
}
