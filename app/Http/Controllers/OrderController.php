<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

// Đơn luôn được tìm trong phạm vi người đang đăng nhập, nên đơn của người khác trả về 404.
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = is_string($status) && isset(Order::STATUS_LABELS[$status]) ? $status : null;

        return view('orders.index', [
            'orders' => Order::whereBelongsTo($request->user())
                ->when($status, fn ($query) => $query->where('status', $status))
                ->with('items')
                ->latest('id')
                ->paginate(10)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Request $request, string $code)
    {
        return view('orders.show', ['order' => $this->find($request, $code)->load('items')]);
    }

    public function cancel(Request $request, OrderService $orders, string $code)
    {
        $data = $request->validate(
            ['cancel_reason' => ['nullable', 'string', 'max:255']],
            ['cancel_reason.*' => 'Lý do hủy không được dài quá 255 ký tự.'],
        );

        $orders->cancelByCustomer($this->find($request, $code), $data['cancel_reason'] ?? null);

        return redirect()->route('orders.show', $code)->with('status', 'Đã hủy đơn hàng.');
    }

    private function find(Request $request, string $code): Order
    {
        return Order::whereBelongsTo($request->user())->where('code', $code)->firstOrFail();
    }
}
