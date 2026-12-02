<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = DiscountCoupon::latest();

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->search . '%')
                  ->orWhere('name', 'like', '%' . $request->search . '%');
            });
        }

        $coupons = $query->paginate(15)->withQueryString();

        $totalActive = DiscountCoupon::where('is_active', true)->count();
        $totalUsedCount = DiscountCoupon::sum('used_count');

        return view('admin.coupons.index', compact('coupons', 'totalActive', 'totalUsedCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:discount_coupons,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'amount' => 'required|numeric|min:0.01',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        DiscountCoupon::create([
            'code' => strtoupper(trim($request->code)),
            'name' => $request->name,
            'type' => $request->type,
            'amount' => $request->amount,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Aturan diskon / voucher baru berhasil disimpan!');
    }

    public function update(Request $request, DiscountCoupon $coupon)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:discount_coupons,code,' . $coupon->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'amount' => 'required|numeric|min:0.01',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        $coupon->update([
            'code' => strtoupper(trim($request->code)),
            'name' => $request->name,
            'type' => $request->type,
            'amount' => $request->amount,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Aturan diskon / voucher berhasil diperbarui!');
    }

    public function toggle(DiscountCoupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        $statusStr = $coupon->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.coupons.index')->with('success', "Voucher {$coupon->code} berhasil {$statusStr}.");
    }

    public function destroy(DiscountCoupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Aturan diskon / voucher berhasil dihapus.');
    }
}
