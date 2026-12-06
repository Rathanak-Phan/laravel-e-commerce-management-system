<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** List of the customer's orders. */
    public function showMyOrders(): View
    {
        return view('shop.orders');
    }

    /** Order details and tracking timeline. */
    public function trackOrder(int $id): View
    {
        return view('shop.order-show', ['order' => DemoData::order($id)]);
    }
}
