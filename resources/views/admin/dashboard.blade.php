@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8 pt-16 md:pt-8 max-w-full">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Admin</h2>
                <p class="text-sm text-gray-500">Selamat datang kembali, Admin!</p>
            </div>
            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <div class="w-full md:w-auto mt-0 md:mt-3">
                    <form action="{{ route('admin.products.index') }}" method="GET">
                        <div class="flex items-center bg-white rounded-full shadow-sm border border-gray-200 overflow-hidden w-full md:w-auto">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..." class="flex-1 px-3 py-2 text-sm focus:outline-none">
                            <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-r-full text-sm font-semibold">Cari</button>
                        </div>
                    </form>
                </div>
                @include('components.profile-icon', ['class' => 'w-10 h-10 rounded-full border border-yellow-400 bg-white p-1 text-yellow-400'])
            </div>
        </div>

        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 mb-8">
            <div class="bg-yellow-400 text-black p-4 md:p-6 rounded-xl md:rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Produk</h3>
                <p class="text-2xl md:text-3xl font-bold mt-2">{{ $totalProducts ?? 0 }}</p>
                <p class="text-xs mt-1 text-black/70">Naik 12% bulan ini</p>
            </div>
            <div class="bg-black text-yellow-400 p-4 md:p-6 rounded-xl md:rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Customer</h3>
                <p class="text-2xl md:text-3xl font-bold mt-2">{{ $totalCustomers ?? 0 }}</p>
                <p class="text-xs mt-1 text-gray-400">Naik 5% bulan ini</p>
            </div>
            <div class="bg-white text-gray-800 p-4 md:p-6 rounded-xl md:rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Aktif Sekarang</h3>
                <p class="text-2xl md:text-3xl font-bold mt-2">{{ $activeCount ?? 0 }}</p>
                <p class="text-xs mt-1 text-gray-500">Pengguna sedang aktif</p>
            </div>
            <div class="bg-yellow-400 text-black p-4 md:p-6 rounded-xl md:rounded-2xl shadow-md">
                <h3 class="text-sm font-semibold">Total Penjualan</h3>
                <p class="text-2xl md:text-3xl font-bold mt-2">{{ $totalSalesFormatted ?? 'Rp0' }}</p>
                <p class="text-xs mt-1 text-black/70">+23 transaksi baru</p>
            </div>
        </div>

        <!-- Grafik -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Statistik Penjualan</h3>
                <form method="GET" class="inline-block">
                    <select name="range" onchange="this.form.submit()" class="border border-gray-300 rounded-lg text-sm px-3 py-1 focus:ring-2 focus:ring-yellow-400">
                        <option value="Mingguan" {{ (isset($range) && $range === 'Mingguan') ? 'selected' : '' }}>Mingguan</option>
                        <option value="Bulanan" {{ (isset($range) && $range === 'Bulanan') ? 'selected' : '' }}>Bulanan</option>
                        <option value="Tahunan" {{ (isset($range) && $range === 'Tahunan') ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </form>
            </div>
            <div class="bg-white rounded-lg p-3">
                <canvas id="salesChart" class="w-full h-48 md:h-64"></canvas>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const labels = @json($chartLabels ?? []);
                    const data = @json($chartData ?? []);
                    const ctx = document.getElementById('salesChart').getContext('2d');
                    // Destroy existing chart if present
                    if (window._sergunahSalesChart) {
                        window._sergunahSalesChart.destroy();
                    }
                    window._sergunahSalesChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Total Penjualan',
                                data: data,
                                fill: true,
                                backgroundColor: 'rgba(250,204,21,0.15)',
                                borderColor: '#F59E0B',
                                pointRadius: 3,
                                tension: 0.3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) { return 'Rp' + Number(value).toLocaleString(); }
                                    }
                                }
                            },
                            interaction: { intersect: false, mode: 'index' }
                        }
                    });
                });
            </script>
        </div>

        <!-- Data Terbaru -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-md p-4 md:p-6">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Produk Baru</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    @forelse($newProducts as $p)
                        <li class="flex justify-between border-b pb-2">
                            <span class="truncate">{{ $p->name }}</span>
                            <span class="font-semibold text-yellow-500">+{{ $p->stock ?? 0 }} Stok</span>
                        </li>
                    @empty
                        <li class="flex justify-between border-b pb-2">
                            <span>Tidak ada produk baru</span>
                            <span class="text-gray-400">-</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-4 md:p-6">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Transaksi Terbaru</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    @forelse($recentOrders as $o)
                        <li class="flex justify-between border-b pb-2">
                            <span class="truncate">{{ $o->customer_name ?? ($o->user->name ?? 'Pelanggan') }}</span>
                            <span class="text-green-500 font-semibold">Rp {{ number_format($o->total ?? 0,0,',','.') }}</span>
                        </li>
                    @empty
                        <li class="flex justify-between border-b pb-2">
                            <span>Tidak ada transaksi</span>
                            <span class="text-gray-400">-</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-4 md:p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-800">Customer Aktif / Terbaru</h3>
                    <form method="GET" class="inline-flex items-center">
                        <input type="hidden" name="range" value="{{ request('range', 'Mingguan') }}" />
                        <select name="customer_filter" onchange="this.form.submit()" class="border border-gray-200 rounded px-2 py-1 text-sm">
                            <option value="all" {{ request('customer_filter','all') === 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="active" {{ request('customer_filter') === 'active' ? 'selected' : '' }}>Aktif Sekarang</option>
                        </select>
                    </form>
                </div>
                <ul class="space-y-3 text-sm text-gray-600">
                    @forelse($recentCustomers as $c)
                        <li class="flex items-center gap-3 border-b pb-2">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-700">{{ strtoupper(substr($c->name ?? 'U',0,1)) }}</div>
                            <div class="flex-1">
                                <div class="truncate font-semibold">{{ $c->name ?? 'Pengguna' }}</div>
                                <div class="text-xs text-gray-500 truncate">{{ $c->email }}</div>
                            </div>
                            <div class="text-xs">
                                @if(!empty($c->is_active))
                                    <span class="inline-flex items-center gap-2 text-green-600 font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-green-400 inline-block" aria-hidden="true"></span>
                                        Aktif sekarang
                                    </span>
                                @else
                                    <span class="text-gray-400">{{ $c->created_at ? $c->created_at->diffForHumans() : '' }}</span>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-gray-500">Belum ada pelanggan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </main>
</div>
@endsection
