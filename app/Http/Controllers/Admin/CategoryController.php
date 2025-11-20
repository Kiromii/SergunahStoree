<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(12);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($data);

        // If the category creation was initiated from the product create flow,
        // redirect back to the product creation form and preselect the new category.
        if ($request->input('from') === 'product') {
            return redirect()->route('admin.products.create', ['category_id' => $category->id])
                ->with('success', 'Kategori dibuat — Anda dikembalikan ke form tambah produk');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Kategori dibuat');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori dihapus');
    }
}
