<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $start = now()->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $paid = Order::where('status', Order::STATUS_DELIVERED)->where('payment_status', Order::PAYMENT_PAID)
            ->whereBetween('delivered_at', [$start, $end]);
        $weeks = array_fill(0, (int) ceil($start->daysInMonth / 7), 0);
        foreach ((clone $paid)->select('delivered_at', 'subtotal', 'discount')->cursor() as $order) {
            $weeks[intdiv($order->delivered_at->day - 1, 7)] += $order->subtotal - $order->discount;
        }
        $best = OrderItem::whereIn('order_id', $paid->select('id'))->join('product_variants', 'variant_id', '=', 'product_variants.id')
            ->join('products', 'product_id', '=', 'products.id')->groupBy('products.id', 'products.name')
            ->selectRaw('products.name, SUM(quantity) as units')->orderByDesc('units')->limit(5)->get();
        $monthly = Order::whereBetween('created_at', [$start, $end])->count();
        $pending = Order::where('status', Order::STATUS_PENDING)->count();
        $low = ProductVariant::where('is_active', true)->whereHas('product', fn ($q) => $q->active())->where('stock', '<=', 5)->count();
        $latest = Order::latest()->limit(6)->get();

        return view('admin.dashboard', compact('weeks', 'best', 'monthly', 'pending', 'low', 'latest'));
    }
}
