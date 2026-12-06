<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** All orders with filters. */
    public function showOrders(): View
    {
        return view('admin.orders.index');
    }

    /** Order details. */
    public function showOrder(int $order): View
    {
        return view('admin.orders.show', ['order' => DemoData::order($order)]);
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Change status: pending, processing, shipped, delivered, cancelled. */
    public function updateOrderStatus(int $order): RedirectResponse
    {
        return redirect()->route('admin.orders.show', $order);
    }
}
