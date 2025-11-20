<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\ProductImage;

class CartController extends Controller
{
    /**
     * Store an item into session-based cart and redirect to checkout.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_image_id' => 'nullable|exists:product_images,id',
            'size' => 'nullable|string|max:50',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $variant = null;
        $imagePath = $product->image;
        if (!empty($data['variant_image_id'])) {
            $variant = ProductImage::find($data['variant_image_id']);
            if ($variant) {
                $imagePath = $variant->path;
            }
        } elseif ($product->images->isNotEmpty()) {
            $imagePath = $product->images->first()->path;
        }

        $qty = (int) $data['quantity'];

        // Build a unique key for this cart item: product:variant:size
        $keyParts = [$product->id, $data['variant_image_id'] ?? '0', $data['size'] ?? ''];
        $itemKey = implode(':', $keyParts);

        $cart = Session::get('cart.items', []);

        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] += $qty;
            $cart[$itemKey]['subtotal'] = $cart[$itemKey]['quantity'] * $cart[$itemKey]['price'];
        } else {
            $cart[$itemKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $qty,
                'size' => $data['size'] ?? null,
                'variant_image_id' => $data['variant_image_id'] ?? null,
                'image' => $imagePath,
                'subtotal' => $qty * (float) $product->price,
            ];
        }

        Session::put('cart.items', $cart);

        // store count and total convenience keys
        $count = array_sum(array_map(fn($i) => $i['quantity'], $cart));
        $total = array_sum(array_map(fn($i) => $i['subtotal'], $cart));
        Session::put('cart.count', $count);
        Session::put('cart.total', $total);

        return redirect()->route('cart.checkout');
    }

    public function checkout()
    {
        $items = Session::get('cart.items', []);
        $total = Session::get('cart.total', 0);
        // load user addresses for checkout if available
        $addresses = [];
        if (auth()->check()) {
            $addresses = auth()->user()->addresses()->orderByDesc('is_default')->get();
        } else {
            $addresses = session('user.addresses', []);
        }

        return view('cart.checkout', compact('items', 'total', 'addresses'));
    }

    /**
     * Quick buy route that accepts optional voucher via query string.
     * Adds a single quantity of the product and redirects to checkout.
     */
    public function buyWithVoucher($productId)
    {
        $product = Product::findOrFail($productId);

        $itemKey = implode(':', [$product->id, '0', '']);

        $cart = Session::get('cart.items', []);

        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] += 1;
            $cart[$itemKey]['subtotal'] = $cart[$itemKey]['quantity'] * $cart[$itemKey]['price'];
        } else {
            $cart[$itemKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => 1,
                'size' => null,
                'variant_image_id' => null,
                'image' => $product->image ?? ($product->images->first()->path ?? null),
                'subtotal' => 1 * (float) $product->price,
            ];
        }

        Session::put('cart.items', $cart);
        $count = array_sum(array_map(fn($i) => $i['quantity'], $cart));
        $total = array_sum(array_map(fn($i) => $i['subtotal'], $cart));
        Session::put('cart.count', $count);
        Session::put('cart.total', $total);

        // Optional: voucher handling could be implemented here using request()->query('voucher')

        return redirect()->route('cart.checkout');
    }
}
