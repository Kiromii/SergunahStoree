@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pb-24">
  <div class="max-w-xl mx-auto">
    <!-- Top banner -->
    <div class="relative bg-gradient-to-r from-orange-500 to-red-500 h-40 rounded-b-2xl overflow-hidden">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08), transparent 20%), radial-gradient(circle at 10% 80%, rgba(255,255,255,0.04), transparent 15%);"></div>
      <div class="px-4 pt-4 flex items-start justify-between">
        <div>
          <a href="#" class="inline-flex items-center bg-white/20 text-white px-3 py-1 rounded-full text-sm">Mulai Jual</a>
        </div>
        <div class="flex items-center gap-3">
          <button class="text-white">⚙️</button>
          <a href="{{ route('cart.checkout') }}" class="text-white relative">
            🛒
            <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1">{{ session('cart.count',0) }}</span>
          </a>
          <a href="#" class="text-white">💬</a>
        </div>
      </div>

      <!-- Top-right badge & logout (absolute to avoid affecting layout) -->
      <div class="absolute right-4 top-[80%] transform -translate-y-1/2">
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="text-orange-600 bg-white h-8 flex items-center justify-center px-3 rounded-full text-sm font-semibold hover:opacity-90 leading-none">Keluar</button>
        </form>
      </div>

      <!-- Avatar + name -->
      <div class="px-5 pt-6 flex items-center gap-4 flex-wrap">
        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-white flex items-center justify-center text-lg sm:text-2xl font-bold text-orange-500 flex-shrink-0">
          {{ strtoupper(substr($user->name ?? 'U',0,1)) }}
        </div>

        <div class="text-white min-w-0">
          <div class="text-lg sm:text-xl font-bold leading-tight truncate">{{ $user->name ?? 'Pengguna' }}</div>
          <div class="text-xs sm:text-sm mt-1 opacity-90">{{ $user->followers_count ?? 0 }} Pengikut &middot; {{ $user->following_count ?? 0 }} Mengikuti</div>
        </div>
      
      </div>
    </div>

    <!-- VIP promo -->
    <div class="mt-4 px-4">
      <div class="bg-yellow-50 border rounded-lg p-3 flex items-center gap-3">
        <div class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded">VIP</div>
        <div class="flex-1 text-sm">Dapatkan Extra Diskon 20% Setiap Hari</div>
        <a href="#" class="text-sm text-orange-600 font-semibold">Lihat</a>
      </div>
    </div>

    <!-- Notification permission -->
    <div class="mt-3 px-4">
      <div class="bg-white rounded-lg p-3 flex items-start gap-3">
        <div class="text-orange-500">🔔</div>
        <div class="flex-1 text-sm">Izinkan notifikasi untuk dapatkan info status pesanan, promo, dan info menarik lainnya. <a href="#" class="text-orange-600 font-semibold">Izinkan</a></div>
      </div>
    </div>

    <!-- Orders quick links -->
    <div class="mt-4 px-4">
      <div class="bg-white rounded-lg p-3">
        <div class="flex items-center justify-between mb-2">
          <div class="font-semibold">Pesanan Saya</div>
          <a href="#" class="text-sm text-gray-500">Lihat Riwayat Pesanan →</a>
        </div>

        @php
          $userId = auth()->id();
          $ordersQuery = \App\Models\Order::where('user_id', $userId);
          $orders = $ordersQuery->get();

          // Map statuses to UI buckets
          $countPendingPayment = $orders->where('status', 'pending')->count();
          // treat 'placed' or 'processing' as 'Dikemas'
          $countPacked = $orders->filter(function($o){ return in_array($o->status, ['placed','processing','packed','accepted']); })->count();
          $countShipped = $orders->filter(function($o){ return in_array($o->status, ['shipped','in_transit','on_the_way']); })->count();
          // reviewable: delivered/completed
          $countReview = $orders->filter(function($o){ return in_array($o->status, ['delivered','completed','received']); })->count();
        @endphp

        <div class="grid grid-cols-4 gap-3 text-center">
          <a href="{{ route('orders.index') ?? '#' }}" class="p-3 bg-gray-50 rounded">
            <div class="text-2xl">🕒</div>
            <div class="text-xs mt-1">Belum Bayar</div>
            @if($countPendingPayment > 0)
              <span class="block text-[11px] text-red-500 mt-1">{{ $countPendingPayment }}</span>
            @endif
          </a>
          <a href="{{ route('orders.index', ['filter' => 'packed']) ?? '#' }}" class="p-3 bg-gray-50 rounded relative">
            <div class="text-2xl">📦</div>
            <div class="text-xs mt-1">Dikemas</div>
            @if($countPacked > 0)
              <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full px-1">{{ $countPacked }}</span>
            @endif
          </a>
          <a href="{{ route('orders.index', ['filter' => 'shipped']) ?? '#' }}" class="p-3 bg-gray-50 rounded relative">
            <div class="text-2xl">🚚</div>
            <div class="text-xs mt-1">Dikirim</div>
            @if($countShipped > 0)
              <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full px-1">{{ $countShipped }}</span>
            @endif
          </a>
          <a href="{{ route('orders.index', ['filter' => 'review']) ?? '#' }}" class="p-3 bg-gray-50 rounded">
            <div class="text-2xl">⭐</div>
            <div class="text-xs mt-1">Beri Penilaian</div>
            @if($countReview > 0)
              <span class="block text-[11px] text-red-500 mt-1">{{ $countReview }}</span>
            @endif
          </a>
        </div>
      </div>
    </div>

    <!-- Wallet / Tiles -->
    <div class="mt-4 px-4 space-y-3">
      <div class="bg-white rounded-lg p-3">
        <div class="grid grid-cols-4 gap-3 text-center">
          <a href="#" class="p-3">
            <div class="text-xl">💰</div>
            <div class="text-xs mt-1">GUnahPay<br><span class="text-orange-500">Rp{{ number_format($user->balance ?? 0,0,',','.') }}</span></div>
          </a>
          <a href="#" class="p-3">
            <div class="text-xl">🪙</div>
            <div class="text-xs mt-1">Koin<br><span class="text-xs">Gratis 25RB!</span></div>
          </a>
          <a href="#" class="p-3">
            <div class="text-xl">🎟️</div>
            <div class="text-xs mt-1">Voucher Saya<br><span class="text-xs">50+ Voucher</span></div>
          </a>
          <a href="#" class="p-3">
            <div class="text-xl">🏦</div>
            <div class="text-xs mt-1">App Pay<br><span class="text-xs">Klaim 50.000</span></div>
          </a>
        </div>
      </div>

      <div class="bg-white rounded-lg p-3">
        <div class="font-semibold mb-2">Aktivitas Saya</div>
        <div class="grid grid-cols-3 gap-3 text-center">
          <a href="#" class="p-3 bg-gray-50 rounded">Shopee Affiliate</a>
          <a href="#" class="p-3 bg-gray-50 rounded">Favorit Saya</a>
          <a href="#" class="p-3 bg-gray-50 rounded">Terakhir Dilihat</a>
        </div>
      </div>
    </div>

    @php
      $recentIds = session('sergunah_recent_views', []);
      if(!is_array($recentIds)) $recentIds = [];
      $recentProducts = [];
      if(!empty($recentIds)){
        $items = \App\Models\Product::whereIn('id', $recentIds)->get()->keyBy('id');
        foreach($recentIds as $rid){
          if(isset($items[$rid])) $recentProducts[] = $items[$rid];
        }
      }
    @endphp

    <div class="mt-4 px-4">
      <div class="bg-white rounded-lg p-3">
        <div class="flex items-center justify-between mb-2">
          <div class="font-semibold">Terakhir Dilihat</div>
          <a href="#" class="text-sm text-gray-500">Lihat Semua</a>
        </div>

        @if(count($recentProducts) > 0)
          <div class="flex gap-3 overflow-x-auto py-2">
            @foreach($recentProducts as $p)
              <a href="{{ route('product.show', $p->slug) }}" class="w-32 flex-shrink-0 bg-gray-50 rounded-lg p-2">
                <div class="w-full h-20 bg-gray-100 rounded overflow-hidden">
                  <img src="{{ $p->image ?? ($p->images->first()->path ?? asset('images/item1.jpg')) }}" class="w-full h-full object-cover" />
                </div>
                <div class="text-xs mt-2 leading-tight">{{ \Illuminate\Support\Str::limit($p->name, 40) }}</div>
                <div class="text-sm text-orange-600 font-bold">Rp{{ number_format($p->price,0,',','.') }}</div>
              </a>
            @endforeach
          </div>
        @else
          <div class="text-sm text-gray-500">Belum ada produk yang Anda buka.</div>
        @endif
      </div>
    </div>

    <!-- Bottom nav spacing -->
    <div class="h-28"></div>
  </div>

  @include('partials.bottom_nav')
</div>
@endsection

{{-- Chatbox only on beranda and profile pages --}}
@include('partials.chatbox')
