@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-5 pb-32">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Riwayat Pesanan</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('beranda.guest') }}" class="text-sm text-orange-500">Belanja lagi</a>
        </div>
    </div>

    <div class="mb-4 flex gap-2">
        <a href="{{ route('orders.index') }}" class="px-3 py-1 rounded-full text-sm {{ $filter === null ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-700' }}">Semua</a>
        <a href="{{ route('orders.index', ['filter' => 'pending']) }}" class="px-3 py-1 rounded-full text-sm {{ $filter === 'pending' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-700' }}">Belum Bayar</a>
        <a href="{{ route('orders.index', ['filter' => 'packed']) }}" class="px-3 py-1 rounded-full text-sm {{ $filter === 'packed' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-700' }}">Dikemas</a>
        <a href="{{ route('orders.index', ['filter' => 'shipped']) }}" class="px-3 py-1 rounded-full text-sm {{ $filter === 'shipped' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-700' }}">Dikirim</a>
        <a href="{{ route('orders.index', ['filter' => 'review']) }}" class="px-3 py-1 rounded-full text-sm {{ $filter === 'review' ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-700' }}">Beri Penilaian</a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-lg p-6 text-center shadow-sm">
            <div class="text-lg font-semibold mb-2">Belum ada pesanan</div>
            <div class="text-sm text-gray-600 mb-4">Kamu belum melakukan pembelian. Ayo cari produk menarik dan buat pesanan pertama kamu.</div>
            <a href="{{ route('beranda.guest') }}" class="inline-block px-4 py-2 bg-orange-500 text-white rounded">Mulai Belanja</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                @php
                    $firstItem = null;
                    $rawItems = $order->items ?? [];

                    // normalize items to a plain array regardless of stored type (Collection, JSON string, object)
                    if($rawItems instanceof \Illuminate\Support\Collection) {
                        $items = $rawItems->toArray();
                    } elseif (is_string($rawItems)) {
                        $decoded = json_decode($rawItems, true);
                        $items = is_array($decoded) ? $decoded : [];
                    } elseif (is_array($rawItems)) {
                        $items = $rawItems;
                    } elseif (is_object($rawItems) && method_exists($rawItems, 'toArray')) {
                        $items = $rawItems->toArray();
                    } elseif (is_iterable($rawItems)) {
                        $items = (array) $rawItems;
                    } else {
                        $items = [];
                    }

                    if (!empty($items)) {
                        $vals = array_values($items);
                        $firstItem = $vals[0] ?? null;
                    }

                    $statusLabel = ucfirst($order->status ?? 'unknown');
                    $date = optional($order->created_at)->format('d M Y H:i');
                @endphp

                <div class="bg-white rounded-lg p-4 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-16 h-16 bg-gray-100 rounded overflow-hidden flex items-center justify-center">
                            @if($firstItem && isset($firstItem['img']))
                                <img src="{{ $firstItem['img'] }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="text-gray-400">No Img</div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="font-semibold">Pesanan #{{ $order->id }}</div>
                                    <div class="text-xs text-gray-500">{{ $date }} · {{ count($items) }} produk · Rp{{ number_format($order->total ?? 0,0,',','.') }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-700">{{ $statusLabel }}</div>
                                    <div class="text-xs text-gray-400">&nbsp;</div>
                                </div>
                            </div>

                            @if(is_array($items) && count($items))
                                <div class="mt-3 grid grid-cols-3 gap-2">
                                    @foreach(array_slice($items,0,3) as $it)
                                        <div class="text-center text-xs">
                                            <img src="{{ $it['img'] ?? 'https://via.placeholder.com/80' }}" class="w-full h-20 object-cover rounded" alt="">
                                            <div class="mt-1 truncate">{{ $it['name'] ?? ($it['title'] ?? 'Produk') }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-3 flex items-center justify-between">
                                <a href="{{ route('orders.success', ['order' => $order->id]) }}" class="text-sm text-orange-600">Lihat detail</a>
                                <div class="text-sm text-gray-600">Total: <span class="font-semibold">Rp{{ number_format($order->total ?? 0,0,',','.') }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

@include('partials.bottom_nav')

@endsection
