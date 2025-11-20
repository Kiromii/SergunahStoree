@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:px-6 md:py-8">
    <h2 class="text-xl font-semibold mb-4">Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-4 rounded shadow">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('name', $product->name) }}" />
            @error('name') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm">Kategori</label>
            <select name="category_id" class="w-full border rounded px-3 py-2 mt-1">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm">Slug (opsional)</label>
            <input name="slug" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('slug', $product->slug) }}" />
            @error('slug') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm">Harga</label>
            <input name="price" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('price', $product->price) }}" />
            @error('price') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm">Stok</label>
            <input name="stock" type="number" min="0" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('stock', $product->stock ?? 0) }}" />
            @error('stock') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mt-1">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex gap-2 items-center">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_new" value="1" {{ $product->is_new ? 'checked' : '' }}> Baru</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}> Featured</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_best_seller" value="1" {{ $product->is_best_seller ? 'checked' : '' }}> Best Seller</label>
        </div>

        <div>
            <label class="text-sm">Foto Produk (opsional)</label>
            @if(!empty($product->image))
                <div class="mt-2 mb-2">
                    <img src="{{ $product->image }}" alt="Current image" class="w-40 h-28 object-cover rounded-lg border" />
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full mt-1" />
            @error('image') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
            <label class="text-sm">Varian (gambar)</label>
            <div class="mt-2 grid grid-cols-4 gap-2">
                @foreach($product->images as $img)
                    <div class="relative">
                        <img src="{{ $img->path }}" class="w-20 h-14 object-cover rounded border" />
                    </div>
                @endforeach
            </div>
            <div id="variant-list" class="space-y-2 mt-3">
                <!-- new inputs appended here -->
            </div>
            <div class="mt-2">
                <button type="button" id="add-variant" class="px-3 py-1 bg-gray-100 border rounded text-sm">Tambah Varian</button>
                <p class="text-xs text-gray-500 mt-1">Tambahkan gambar varian satu-per-satu. Gambar akan tersimpan sebagai variant images.</p>
            </div>
            @error('variant_images.*') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="flex gap-2">
            <button class="bg-orange-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
<script>
    (function(){
        const add = document.getElementById('add-variant');
        const list = document.getElementById('variant-list');
        function makeInput(){
            const wrapper = document.createElement('div');
            wrapper.className = 'flex items-center gap-2';
            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'variant_images[]';
            input.accept = 'image/*';
            input.className = 'border rounded px-2 py-1';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'px-2 py-1 text-sm text-red-600';
            btn.textContent = 'Hapus';
            btn.addEventListener('click', function(){ wrapper.remove(); });
            wrapper.appendChild(input);
            wrapper.appendChild(btn);
            return wrapper;
        }
        add.addEventListener('click', function(){ list.appendChild(makeInput()); });
    })();
</script>
@endsection
