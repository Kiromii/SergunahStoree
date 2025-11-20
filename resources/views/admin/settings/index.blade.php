@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pengaturan Sistem</h2>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-md max-w-2xl mx-auto">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Nama Toko</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Sergunah') }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Email Admin</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email', $settings['admin_email'] ?? 'admin@sergunah.com') }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Alamat</label>
                    <textarea name="address" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400">{{ old('address', $settings['address'] ?? 'Jl. Merdeka No. 8, Bandung') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg shadow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
