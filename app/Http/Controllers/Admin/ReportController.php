<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ReportController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Sales reports. */
    public function showSalesReport(): View
    {
        return view('admin.reports.index');
    }
}
