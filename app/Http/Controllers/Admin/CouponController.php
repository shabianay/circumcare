<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderByDesc('created_at')->get();
        return view('admin.coupons', compact('coupons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'           => 'required|string|max:50|unique:coupons,code',
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'min_purchase'   => 'nullable|numeric|min:0',
            'max_uses'       => 'nullable|integer|min:0',
            'valid_from'     => 'required|date',
            'valid_until'    => 'required|date|after_or_equal:valid_from',
        ]);

        Coupon::create([
            'code'           => strtoupper($request->code),
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_purchase'   => $request->min_purchase ?? 0,
            'max_uses'       => $request->max_uses ?? 0,
            'valid_from'     => $request->valid_from,
            'valid_until'    => $request->valid_until,
            'is_active'      => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Kupon berhasil ditambahkan.');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code'           => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'min_purchase'   => 'nullable|numeric|min:0',
            'max_uses'       => 'nullable|integer|min:0',
            'valid_from'     => 'required|date',
            'valid_until'    => 'required|date|after_or_equal:valid_from',
        ]);

        $coupon->update([
            'code'           => strtoupper($request->code),
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_purchase'   => $request->min_purchase ?? 0,
            'max_uses'       => $request->max_uses ?? 0,
            'valid_from'     => $request->valid_from,
            'valid_until'    => $request->valid_until,
            'is_active'      => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Kupon berhasil diperbarui.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'Kupon berhasil dihapus.');
    }
}
