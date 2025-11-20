@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <h2 class="text-2xl font-bold mb-4">Edit Pengguna</h2>

        <div class="bg-white rounded-lg shadow p-6 max-w-lg">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm text-gray-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="flex items-center space-x-3">
                    <button class="bg-yellow-400 text-black px-4 py-2 rounded">Simpan</button>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
