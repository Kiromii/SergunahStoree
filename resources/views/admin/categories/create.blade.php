@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-8">
    <h2 class="text-xl font-semibold mb-4">Buat Kategori</h2>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 bg-white p-4 rounded shadow">
        @csrf
        <input type="hidden" name="from" value="{{ request('from') }}">
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('name') }}" />
            @error('name') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="text-sm">Slug</label>
            <input name="slug" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('slug') }}" />
            @error('slug') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="text-sm">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mt-1">{{ old('description') }}</textarea>
        </div>
        <div class="flex gap-2">
            <button class="bg-orange-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border rounded">Batal</a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded border">Kembali ke Tambah Produk</a>
        </div>
    </form>
</div>
@endsection
