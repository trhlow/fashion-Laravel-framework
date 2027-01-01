<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\Cart;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private const TOKEN_KEY = 'checkout_token';

    public function __construct(private Cart $cart, private OrderService $orders) {}

    public function index(Request $request)
    {
        $removed = $this->cart->removeUnavailable();

        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Giỏ hàng đang trống nên chưa thể thanh toán.');
        }

        // Giữ nguyên token tới khi đặt xong, để mở hai tab cũng chỉ tạo một đơn.
        if (! session()->has(self::TOKEN_KEY)) {
            session([self::TOKEN_KEY => (string) Str::uuid()]);
        }

        $items = $this->cart->items();
        $subtotal = $items->sum('line_total');
        $shippingFee = config('shop.shipping_fee');
        $discount = $this->cart->discount($subtotal);

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $subtotal - $discount['discount'] + $shippingFee,
            'checkoutToken' => session(self::TOKEN_KEY),
            'address' => $request->user()->addresses()->orderByDesc('is_default')->first(),
            'removed' => $removed,
        ] + $discount);
    }

    public function store(CheckoutRequest $request)
    {
        $data = $request->validated();
        $token = $data['checkout_token'];
        $isCurrent = $token === session(self::TOKEN_KEY);

        $order = $this->orders->findByToken($request->user(), $token);

        if (! $order) {
            if (! $isCurrent || $this->cart->isEmpty()) {
                return redirect()->route('cart.index')
                    ->withErrors(['order' => 'Phiên thanh toán đã hết hạn. Vui lòng kiểm tra giỏ hàng và thử lại.']);
            }

            $order = $this->orders->place($request->user(), $this->cart->lines(), $data, $this->cart->couponCode());
        }

        // Gửi lại form cũ thì không được xóa giỏ hàng mới của khách.
        if ($isCurrent) {
            $this->cart->clear();
            session()->forget(self::TOKEN_KEY);
        }

        return redirect()->route($order->awaitsOnlinePayment() ? 'payment.show' : 'checkout.success', $order->code);
    }

    public function success(Request $request, string $code)
    {
        return view('checkout.success', [
            'order' => Order::whereBelongsTo($request->user())->where('code', $code)->firstOrFail(),
        ]);
    }
}
