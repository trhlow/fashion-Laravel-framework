<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons.index', ['coupons' => Coupon::latest('id')->paginate(15)]);
    }

    public function create()
    {
        return $this->edit(new Coupon(['type' => Coupon::TYPE_PERCENT, 'min_order' => 0, 'is_active' => true]));
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', ['coupon' => $coupon]);
    }

    public function store(CouponRequest $request)
    {
        return $this->update($request, new Coupon);
    }

    public function update(CouponRequest $request, Coupon $coupon)
    {
        $coupon->fill($request->validated())->save();

        return redirect()->route('admin.coupons.index')->with('status', "Đã lưu mã {$coupon->code}.");
    }

    // Đơn cũ vẫn giữ coupon_code, chỉ coupon_id thành NULL (mục 7.2).
    public function destroy(Coupon $coupon)
    {
        DB::transaction(fn () => $coupon->delete(), 3);

        return redirect()->route('admin.coupons.index')->with('status', "Đã xóa mã {$coupon->code}.");
    }
}
