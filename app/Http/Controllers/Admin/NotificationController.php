<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Admin notifications. */
    public function showNotifications(): View
    {
        return view('admin.notifications.index');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Mark every notification as read. */
    public function markAllAsRead(): RedirectResponse
    {
        return redirect()->route('admin.notifications.index');
    }
}
