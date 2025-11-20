<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display the product detail page by slug.
     */
    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();

        // Track recently viewed products in session (most-recent-first, unique, limit 8)
        try {
            $key = 'sergunah_recent_views';
            $recent = session($key, []);
            // ensure it's an array
            if (!is_array($recent))
                $recent = [];
            // remove if exists
            $recent = array_values(array_filter($recent, function ($id) use ($product) {
                return $id != $product->id; }));
            // add to beginning
            array_unshift($recent, $product->id);
            // limit
            $recent = array_slice($recent, 0, 8);
            session([$key => $recent]);
        } catch (\Exception $e) {
            // don't break product page if session fails
            try {
                \Log::warning('Failed to update recent views: ' . $e->getMessage());
            } catch (\Exception $ex) {
            }
        }

        return view('products.show', compact('product'));
    }
}
