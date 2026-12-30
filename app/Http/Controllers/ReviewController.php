<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:1500']);
        $item = Review::eligibleItems($product, $request->user()->id)->first();
        abort_unless($item && $product->is_active, 403);
        Review::firstOrCreate(['order_item_id' => $item->id], $data + ['user_id' => $request->user()->id, 'product_id' => $product->id]);

        return back()->with('status', 'Cảm ơn bạn. Đánh giá đang chờ duyệt.');
    }

    public function index()
    {
        return view('admin.reviews', ['reviews' => Review::with('product')->latest()->paginate(15)]);
    }

    public function update(Request $request, Review $review)
    {
        $request->validate(['approved' => 'required|boolean']);
        $review->is_approved = $request->boolean('approved');
        $review->save();

        return back()->with('status', 'Đã cập nhật đánh giá.');
    }
}
