<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = is_string($status) && isset(Order::STATUS_LABELS[$status]) ? $status : null;

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'user')]);
    }

    public function update(UpdateOrderStatusRequest $request, OrderService $orders, Order $order)
    {
        $orders->changeStatus($order, $request->validated('status'), $request->validated('cancel_reason'));

        return redirect()->route('admin.orders.show', $order)->with('status', 'Đã cập nhật trạng thái đơn hàng.');
    }
}
