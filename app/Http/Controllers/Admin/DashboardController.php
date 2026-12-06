<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Admin dashboard (stats, charts, recent orders). */
    public function showDashboard(): View
    {
        return view('admin.dashboard');
    }
}
