<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\DemoData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Categories list. */
    public function showCategories(): View
    {
        $categories = Category::all();

        return view('admin.categories.index', compact('categories'));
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
    public function createCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'nullable|string'
        ]);

        Category::create($validated);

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
