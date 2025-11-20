@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Produk</h2>

            <div class="flex items-center space-x-3">
                <form action="{{ route('admin.products.index') }}" method="GET" class="flex items-center">
                    <input type="text" name="q" value="{{ $q ?? request('q') }}" placeholder="Cari produk..." class="px-3 py-2 border rounded-l-lg text-sm focus:outline-none" />
                    <button type="submit" class="bg-gray-100 border border-l-0 px-3 py-2 rounded-r-lg text-sm hover:bg-gray-200">Cari</button>
                </form>

                <a href="{{ route('admin.products.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg shadow">
                    + Tambah Produk
                </a>
            </div>
        </div>

        <!-- Tabel Produk -->
        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-md overflow-x-auto">
        <table class="w-full text-left min-w-[720px] border-collapse">
            <thead>
                <tr class="border-b text-gray-700">
                    <th class="py-2 px-3">No</th>
                    <th class="py-2 px-3">Nama Produk</th>
                    <th class="py-2 px-3">Harga</th>
                    <th class="py-2 px-3">Stok</th>
                    <th class="py-2 px-3">Kategori</th>
                    <th class="py-2 px-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 px-3">{{ $products->firstItem() + $index }}</td>
                        <td class="py-2 px-3">{{ $product->name }}</td>
                        <td class="py-2 px-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-2 px-3">{{ $product->stock ?? '-' }}</td>
                        <td class="py-2 px-3">{{ $product->category?->name ?? '-' }}</td>
                        <td class="py-2 px-3 text-center">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-gray-600 hover:text-gray-800 inline-flex items-center" title="Lihat">
                                <!-- Eye icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-500 hover:text-blue-700 ml-3 inline-flex items-center" title="Edit">
                                <!-- Pencil icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block ml-3" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 inline-flex items-center" title="Hapus">
                                    <!-- Trash icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-4 text-center" colspan="6">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
        </div>
    </main>
</div>
@endsection
