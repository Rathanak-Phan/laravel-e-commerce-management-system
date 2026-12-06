<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CouponController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Coupons list. */
    public function showCoupons(): View
    {
        return view('admin.coupons.index');
    }

    /** Create coupon form. */
    public function showCreateCouponForm(): View
    {
        return view('admin.coupons.form');
    }

    /** Edit coupon form. */
    public function showEditCouponForm(int $coupon): View
    {
        return view('admin.coupons.form', [
            'coupon' => collect(DemoData::coupons())->firstWhere('id', $coupon),
        ]);
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Validate and store a new coupon. */
    public function createCoupon(): RedirectResponse
    {
        return redirect()->route('admin.coupons.index');
    }

    /** Validate and update a coupon. */
    public function updateCoupon(int $coupon): RedirectResponse
    {
        return redirect()->route('admin.coupons.index');
    }

    /** Delete a coupon. */
    public function deleteCoupon(int $coupon): RedirectResponse
    {
        return redirect()->route('admin.coupons.index');
    }
}
