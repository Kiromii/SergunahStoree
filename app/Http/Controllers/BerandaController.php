<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;

class BerandaController extends Controller
{
    public function guest()
    {
        // Categories to show (with a small preview of available products)
        $categories = Category::with([
            'products' => function ($q) {
                $q->where('stock', '>', 0)->latest()->take(4);
            }
        ])->orderBy('name')->take(8)->get();

        // Sections driven by product flags
        // Determine best sellers by aggregating quantities in past orders
        $bestSellers = collect();
        try {
            $counts = [];
            $orders = Order::whereNotNull('items')->get(['items']);
            foreach ($orders as $o) {
                $items = (array) $o->items;
                foreach ($items as $it) {
                    $pid = $it['product_id'] ?? $it['productId'] ?? null;
                    $qty = isset($it['quantity']) ? (int) $it['quantity'] : 1;
                    if (!$pid)
                        continue;
                    if (!isset($counts[$pid]))
                        $counts[$pid] = 0;
                    $counts[$pid] += $qty;
                }
            }

            if (!empty($counts)) {
                arsort($counts);
                $topIds = array_slice(array_keys($counts), 0, 6);
                $bestSellers = Product::whereIn('id', $topIds)->where('stock', '>', 0)->get()->sortByDesc(function ($p) use ($counts) {
                    return $counts[$p->id] ?? 0;
                })->values();
            }
        } catch (\Exception $e) {
            // fallback to flag-based selection if any problem occurs
            logger()->warning('Failed to compute bestSellers from orders: ' . $e->getMessage());
            $bestSellers = Product::where('is_best_seller', 1)->where('stock', '>', 0)->latest()->take(6)->get();
        }
        $newProducts = Product::where('is_new', 1)->where('stock', '>', 0)->latest()->take(8)->get();
        $flashSale = Product::where('is_featured', 1)->where('stock', '>', 0)->latest()->take(6)->get();
        $popular = Product::where('is_best_seller', 1)->where('stock', '>', 0)->latest()->take(4)->get();
        $forYou = Product::where('stock', '>', 0)->latest()->take(6)->get();

        return view('beranda.guest', compact('categories', 'bestSellers', 'newProducts', 'flashSale', 'popular', 'forYou'));
    }

    public function loggedIn()
    {
        // Prepare same datasets as guest but render a dedicated logged-in view
        $categories = Category::with([
            'products' => function ($q) {
                $q->where('stock', '>', 0)->latest()->take(4);
            }
        ])->orderBy('name')->take(8)->get();

        // Only show products that have stock > 0 so customers see available items
        // reuse the same logic as guest
        $bestSellers = collect();
        try {
            $counts = [];
            $orders = Order::whereNotNull('items')->get(['items']);
            foreach ($orders as $o) {
                $items = (array) $o->items;
                foreach ($items as $it) {
                    $pid = $it['product_id'] ?? $it['productId'] ?? null;
                    $qty = isset($it['quantity']) ? (int) $it['quantity'] : 1;
                    if (!$pid)
                        continue;
                    if (!isset($counts[$pid]))
                        $counts[$pid] = 0;
                    $counts[$pid] += $qty;
                }
            }

            if (!empty($counts)) {
                arsort($counts);
                $topIds = array_slice(array_keys($counts), 0, 6);
                $bestSellers = Product::whereIn('id', $topIds)->where('stock', '>', 0)->get()->sortByDesc(function ($p) use ($counts) {
                    return $counts[$p->id] ?? 0;
                })->values();
            }
        } catch (\Exception $e) {
            logger()->warning('Failed to compute bestSellers from orders: ' . $e->getMessage());
            $bestSellers = Product::where('is_best_seller', 1)->where('stock', '>', 0)->latest()->take(6)->get();
        }
        $newProducts = Product::where('is_new', 1)->where('stock', '>', 0)->latest()->take(8)->get();
        $flashSale = Product::where('is_featured', 1)->where('stock', '>', 0)->latest()->take(6)->get();
        $popular = Product::where('is_best_seller', 1)->where('stock', '>', 0)->latest()->take(4)->get();
        $forYou = Product::where('stock', '>', 0)->latest()->take(6)->get();

        $user = auth()->user();

        return view('beranda.loggedin', compact('categories', 'bestSellers', 'newProducts', 'flashSale', 'popular', 'forYou', 'user'));
    }
}

