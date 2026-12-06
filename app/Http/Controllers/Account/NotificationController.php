<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Customer notifications page. */
    public function showNotifications(): View
    {
        return view('shop.notifications');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Mark every notification as read. */
    public function markAllAsRead(): RedirectResponse
    {
        return redirect()->route('notifications.index');
    }
}
