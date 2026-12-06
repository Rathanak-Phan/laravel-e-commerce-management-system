<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Categories list. */
    public function showCategories(): View
    {
        return view('admin.categories.index');
    }

    /** Create category form. */
    public function showCreateCategoryForm(): View
    {
        return view('admin.categories.form');
    }

    /** Edit category form. */
    public function showEditCategoryForm(int $category): View
    {
        return view('admin.categories.form', [
            'category' => collect(DemoData::categories())->firstWhere('id', $category),
        ]);
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Validate and store a new category. */
    public function createCategory(): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }

    /** Validate and update a category. */
    public function updateCategory(int $category): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }

    /** Delete a category. */
    public function deleteCategory(int $category): RedirectResponse
    {
        return redirect()->route('admin.categories.index');
    }
}
