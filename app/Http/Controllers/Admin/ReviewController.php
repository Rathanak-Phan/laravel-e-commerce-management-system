<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Review moderation list. */
    public function showReviews(): View
    {
        return view('admin.reviews.index');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Approve a pending review. */
    public function approveReview(int $review): RedirectResponse
    {
        return redirect()->route('admin.reviews.index');
    }

    /** Delete a review. */
    public function deleteReview(int $review): RedirectResponse
    {
        return redirect()->route('admin.reviews.index');
    }
}
