<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    // ------------------------------------------------------------- Logic (placeholders)

    /** Save a product review and rating. */
    public function submitReview(int $id): RedirectResponse
    {
        return redirect()->route('shop.show', $id);
    }
}
