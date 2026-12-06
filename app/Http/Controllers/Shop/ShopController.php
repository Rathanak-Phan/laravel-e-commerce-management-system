<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;

class ShopController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Home page: product listing with search and filters. */
    public function showProducts(): View
    {
        return view('shop.index');
    }

    /** Product details page. */
    public function showProduct(int $id): View
    {
        return view('shop.show', ['product' => DemoData::product($id)]);
    }
}
