<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Server-side search/filter: ?q=term
        $q = request()->query('q');

        $productsQuery = Product::with('category')->latest();

        if (!empty($q)) {
            $productsQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('category', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%");
                    });
            });
        }

        $products = $productsQuery->paginate(12)->withQueryString();
        return view('admin.products.index', compact('products', 'q'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'variant_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'is_new' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'is_best_seller' => 'sometimes|boolean',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Ensure stock defaults to 0 when not provided
        $data['stock'] = isset($data['stock']) ? (int) $data['stock'] : 0;

        // Handle uploaded image file (store on public disk) if provided
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            // store a publicly accessible url (Storage::url returns /storage/...) 
            $data['image'] = Storage::url($path);
        }

        // If product has stock, mark as new so it appears on beranda newProducts
        if ($data['stock'] > 0 && empty($data['is_new'])) {
            $data['is_new'] = 1;
        }

        $product = Product::create($data);

        // Handle variant images uploaded one-by-one (variant_images[] inputs)
        if ($request->hasFile('variant_images')) {
            foreach ($request->file('variant_images') as $file) {
                if (!$file->isValid())
                    continue;
                $p = $file->store('products/variants', 'public');
                $product->images()->create(['path' => Storage::url($p)]);
            }
        }
        return redirect()->route('admin.products.index')->with('success', 'Produk dibuat');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'variant_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'is_new' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'is_best_seller' => 'sometimes|boolean',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Ensure stock defaults to current value if not provided
        if (!array_key_exists('stock', $data)) {
            $data['stock'] = $product->stock ?? 0;
        }

        // If stock increased from zero to positive and is_new not set, mark as new
        if (($product->stock ?? 0) <= 0 && (int) $data['stock'] > 0 && empty($data['is_new'])) {
            $data['is_new'] = 1;
        }

        // Handle uploaded image: replace existing image if new file provided
        if ($request->hasFile('image')) {
            // delete previous file if it was stored via Storage::url (starts with /storage/)
            if (!empty($product->image)) {
                $old = $product->image;
                // normalize path
                if (str_starts_with($old, '/storage/')) {
                    $oldPath = substr($old, strlen('/storage/'));
                } elseif (str_starts_with($old, 'storage/')) {
                    $oldPath = substr($old, strlen('storage/'));
                } else {
                    $oldPath = null;
                }

                if (!empty($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = Storage::url($path);
        }

        $product->update($data);

        // Handle new variant images (append)
        if ($request->hasFile('variant_images')) {
            foreach ($request->file('variant_images') as $file) {
                if (!$file->isValid())
                    continue;
                $p = $file->store('products/variants', 'public');
                $product->images()->create(['path' => Storage::url($p)]);
            }
        }
        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        // delete variant image files
        foreach ($product->images as $img) {
            $old = $img->path;
            if (!empty($old) && str_starts_with($old, '/storage/')) {
                $oldPath = substr($old, strlen('/storage/'));
                Storage::disk('public')->delete($oldPath);
            }
        }

        // delete primary image file if stored via storage url
        if (!empty($product->image)) {
            $old = $product->image;
            if (str_starts_with($old, '/storage/')) {
                $oldPath = substr($old, strlen('/storage/'));
                Storage::disk('public')->delete($oldPath);
            }
        }

        $product->delete();
        return back()->with('success', 'Produk dihapus');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }
}
