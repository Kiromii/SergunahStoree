@extends('layouts.app')

@section('content')
<div class="p-4 md:p-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">{{ $product->name }}</h2>
        <div class="space-x-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                </svg>
                Edit
            </a>
            <a href="{{ route('admin.products.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Kembali</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4 md:p-6 max-w-3xl mx-auto">
        <p class="text-sm text-gray-600">Kategori: {{ $product->category?->name ?? '-' }}</p>
        <p class="mt-4">{!! nl2br(e($product->description)) !!}</p>
        <div class="mt-6 text-lg font-semibold">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</div>
    </div>
</div>
@endsection
