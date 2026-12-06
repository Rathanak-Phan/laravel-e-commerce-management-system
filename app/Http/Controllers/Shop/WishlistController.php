<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class WishlistController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Wishlist page. */
    public function showWishlist(): View
    {
        return view('shop.wishlist');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Add a product to the wishlist. */
    public function addItem(int $id): RedirectResponse
    {
        return redirect()->route('wishlist.index');
    }

    /** Remove a product from the wishlist. */
    public function removeItem(int $id): RedirectResponse
    {
        return redirect()->route('wishlist.index');
    }
}
