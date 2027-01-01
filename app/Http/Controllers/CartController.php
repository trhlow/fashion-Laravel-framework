<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Services\Cart;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index()
    {
        $removed = $this->cart->removeUnavailable();
        $items = $this->cart->items();
        $subtotal = $items->sum('line_total');
        $available = fn ($query) => $query->where('is_active', true)->where('stock', '>', 0);
        $suggestions = Product::active()
            ->whereDoesntHave('variants', fn ($query) => $query->whereIn('id', $items->pluck('variant_id')))
            ->withWhereHas('variants', $available)
            ->orderByDesc('is_featured')->orderBy('id')->limit(4)->get();

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'removed' => $removed,
            'suggestions' => $suggestions,
        ] + $this->cart->discount($subtotal));
    }

    public function preview()
    {
        return view('cart.preview', ['items' => $this->cart->items()]);
    }

    public function store(AddToCartRequest $request)
    {
        $this->cart->add($request->integer('variant_id'), $request->integer('quantity'));

        if ($request->expectsJson()) {
            return response()->json(['html' => $this->preview()->render()]);
        }
        if ($request->boolean('checkout')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('cart.index')->with('status', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    // Nhận id thay vì model để vẫn xóa được dòng có biến thể đã bị xóa.
    public function update(UpdateCartRequest $request, int $variant)
    {
        abort_unless($this->cart->has($variant), 404);

        $this->cart->update($variant, $request->integer('quantity'));

        return redirect()->route('cart.index')->with('status', 'Đã cập nhật số lượng.');
    }

    public function destroy(int $variant)
    {
        $this->cart->remove($variant);

        return redirect()->route('cart.index')->with('status', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
