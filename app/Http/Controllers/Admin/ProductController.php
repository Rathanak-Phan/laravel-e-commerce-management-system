<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Products list. */
    public function showProducts(): View
    {
        return view('admin.products.index');
    }

    /** Create product form. */
    public function showCreateProductForm(): View
    {
        return view('admin.products.form');
    }

    /** Edit product form. */
    public function showEditProductForm(int $product): View
    {
        return view('admin.products.form', [
            'product' => collect(DemoData::products())->firstWhere('id', $product),
        ]);
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Validate and store a new product. */
    public function createProduct(): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }

    /** Validate and update a product. */
    public function updateProduct(int $product): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }

    /** Delete a product. */
    public function deleteProduct(int $product): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }
}
