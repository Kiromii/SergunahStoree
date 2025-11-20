@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Kategori: {{ $category->name }}</h1>
            <p class="text-sm text-gray-500">{{ $category->description }}</p>
        </div>
        <div>
            <a href="{{ route('berandasesudahlogin.beranda') }}" class="text-orange-500">Kembali ke Beranda</a>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        @forelse($products as $p)
            <a href="{{ route('product.show', $p->slug) }}" class="block bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $p->image ?? 'https://via.placeholder.com/400x300' }}" class="w-full h-40 object-cover">
                <div class="p-3">
                    <h3 class="font-semibold text-sm text-gray-800 truncate">{{ $p->name }}</h3>
                    <p class="text-orange-500 font-bold mt-1">Rp{{ number_format($p->price, 0, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-2 sm:col-span-3 md:col-span-4 text-center text-gray-500">Belum ada produk di kategori ini.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
