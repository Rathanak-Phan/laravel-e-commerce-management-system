<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Checkout page with shipping address and payment method. */
    public function showCheckout(): View
    {
        return view('shop.checkout');
    }

    /** Order confirmation page. */
    public function showOrderSuccess(): View
    {
        return view('shop.order-success');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Validate the address, create the order, empty the cart. */
    public function placeOrder(): RedirectResponse
    {
        return redirect()->route('checkout.success');
    }
}
