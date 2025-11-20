@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-8">
    <h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4 bg-white p-4 rounded shadow">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('name', $category->name) }}" />
            @error('name') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="text-sm">Slug</label>
            <input name="slug" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('slug', $category->slug) }}" />
            @error('slug') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="text-sm">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mt-1">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button class="bg-orange-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
