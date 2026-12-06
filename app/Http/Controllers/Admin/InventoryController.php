<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Stock levels. */
    public function showInventory(): View
    {
        return view('admin.inventory.index');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Add or remove stock with a reason. */
    public function adjustStock(int $product): RedirectResponse
    {
        return redirect()->route('admin.inventory.index');
    }
}
