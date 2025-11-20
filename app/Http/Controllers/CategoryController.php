<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Show products for a category (public)
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        // only show products that are in stock
        $products = $category->products()->where('stock', '>', 0)->latest()->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }
}
