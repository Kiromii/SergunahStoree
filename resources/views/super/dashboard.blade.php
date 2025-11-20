@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar (reuse admin look) -->
    <aside class="hidden md:flex w-64 bg-black text-white flex-col py-6 px-4 shadow-xl">
        <h1 class="text-2xl font-bold text-yellow-400 mb-8">Sergunah</h1>
        <nav class="flex flex-col space-y-4">
            <a href="{{ route('super.dashboard') }}" class="flex items-center space-x-3 bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 hover:text-yellow-400">
                <span>Produk</span>
            </a>
            <a href="#" class="flex items-center space-x-3 hover:text-yellow-400">
                <span>Customer</span>
            </a>
            <a href="#" class="flex items-center space-x-3 hover:text-yellow-400">
                <span>Admin</span>
            </a>
            <a href="#" class="flex items-center space-x-3 hover:text-yellow-400">
                <span>Settings</span>
            </a>
        </nav>

        <div class="mt-auto pt-5 border-t border-gray-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-red-500 hover:text-red-400">
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile topbar -->
    <div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-black text-white flex items-center justify-between px-4 py-3">
        <div class="text-yellow-400 font-bold">Sergunah</div>
        <button id="super-mobile-menu" class="bg-yellow-400 text-black px-2 py-1 rounded">☰</button>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-8 pt-16 md:pt-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Super Admin Dashboard</h2>
                <p class="text-sm text-gray-500">Kelola role dan akun aplikasi</p>
            </div>
            <div class="flex items-center space-x-4">
                @include('components.profile-icon', ['class' => 'w-10 h-10 rounded-full border border-yellow-400 bg-white p-1 text-yellow-400'])
            </div>
        </div>

        <!-- Overview Cards (same as admin) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-8">
            <div class="bg-yellow-400 text-black p-6 rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Produk</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalProducts ?? 0 }}</p>
            </div>
            <div class="bg-black text-yellow-400 p-6 rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Customer</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalCustomers ?? 0 }}</p>
            </div>
            <div class="bg-yellow-400 text-black p-6 rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Penjualan</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalSalesFormatted ?? 'Rp0' }}</p>
            </div>
        </div>

        <!-- Role Management -->
        <div class="bg-white rounded-2xl shadow-md p-4 md:p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Manage Roles</h3>
                <p class="text-sm text-gray-500">Pilih role untuk setiap akun</p>
            </div>

            @if(session('status'))
                <div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm table-auto">
                    <thead>
                        <tr class="text-left text-gray-600">
                            <th class="p-2">Name</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">Current Role</th>
                            <th class="p-2">Set Role</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-t">
                            <td class="p-2">{{ $user->name }}</td>
                            <td class="p-2">{{ $user->email }}</td>
                            <td class="p-2">{{ $user->role?->name ?? '-' }}</td>
                            <td class="p-2">
                                <form method="POST" action="{{ route('super.users.setRole', $user->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role_id" class="border rounded px-2 py-1 text-sm">
                                        <option value="">(none)</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                            </td>
                            <td class="p-2">
                                    <button type="submit" class="bg-yellow-400 text-black px-3 py-1 rounded">Set</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>
@endsection
