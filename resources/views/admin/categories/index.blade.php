@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Kategori</h2>
        <a href="{{ route('admin.categories.create') }}" class="bg-orange-500 text-white px-3 py-2 rounded">Buat Kategori</a>
    </div>

    @if(session('success'))
        <div class="mb-4 text-sm text-green-600">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($categories as $category)
            <div class="bg-white p-4 rounded shadow">
                <div class="font-medium">{{ $category->name }}</div>
                <div class="text-xs text-gray-500">{{ $category->slug }}</div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm text-blue-600">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
</div>
@endsection
