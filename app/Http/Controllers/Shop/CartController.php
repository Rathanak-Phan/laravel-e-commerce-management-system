<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Shopping cart page. */
    public function showCart(): View
    {
        return view('shop.cart');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Add a product to the cart. */
    public function addItem(int $id): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    /** Change the quantity of a cart item. */
    public function updateItemQuantity(int $id): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    /** Remove one item from the cart. */
    public function removeItem(int $id): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    /** Remove every item from the cart. */
    public function clearCart(): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    /** Apply a coupon code to the cart. */
    public function applyCoupon(): RedirectResponse
    {
        return redirect()->route('cart.index');
    }
}
