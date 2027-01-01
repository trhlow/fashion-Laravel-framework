<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

// Trang thanh toán trực tuyến mô phỏng (mục 8.4): khách tự chọn kết quả, không nhập số thẻ.
class PaymentController extends Controller
{
    public function show(Request $request, string $code)
    {
        $order = $this->find($request, $code);

        return $order->awaitsOnlinePayment()
            ? view('checkout.payment', ['order' => $order])
            : redirect()->route('orders.show', $order->code);
    }

    public function store(Request $request, OrderService $orders, string $code)
    {
        $data = $request->validate(
            ['result' => ['required', 'in:success,failed']],
            ['result.*' => 'Kết quả thanh toán không hợp lệ.'],
        );

        $order = $orders->recordPayment($this->find($request, $code), $data['result'] === 'success');

        return redirect()->route($order->awaitsOnlinePayment() ? 'payment.show' : 'checkout.success', $order->code);
    }

    // Chỉ đơn trực tuyến của chính người đang đăng nhập; còn lại trả về 404.
    private function find(Request $request, string $code): Order
    {
        return Order::whereBelongsTo($request->user())
            ->where('payment_method', Order::METHOD_ONLINE)
            ->where('code', $code)
            ->firstOrFail();
    }
}
