@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-xl mx-auto">
        <?php
            if (!isset($addresses)) {
                $addresses = session('user.addresses', []);
            }

            if (isset($addresses) && (is_object($addresses) || (is_array($addresses) && count($addresses) && is_object($addresses[0])))) {
                // convert collection or model objects to arrays
                $addresses = collect($addresses)->map(function($a){ return is_array($a) ? $a : (method_exists($a,'toArray') ? $a->toArray() : (array)$a); })->toArray();
            }

            $firstAddress = null;
            if (!empty($addresses) && isset($addresses[0])) {
                $firstAddress = $addresses[0];
            } elseif (!empty($addresses) && is_array($addresses)) {
                $vals = array_values($addresses);
                $firstAddress = $vals[0] ?? null;
            }

            if (empty($firstAddress) && function_exists('auth') && auth()->check()) {
                $u = auth()->user();
                $firstAddress = [
                    'id' => null,
                    'name' => $u->name ?? 'Nama Pengguna',
                    'phone' => property_exists($u, 'phone') ? ($u->phone ?? '') : (isset($u->phone) ? $u->phone : ''),
                    'line' => 'Belum ada alamat tersimpan',
                ];
            }

            if (!$firstAddress) {
                $firstAddress = ['id' => null, 'name' => 'Pilih alamat', 'phone' => '', 'line' => 'Belum ada alamat tersimpan'];
            }
        ?>
        {{-- Header: back + title --}}
        <div class="flex items-center gap-3 px-4 py-3 bg-white border-b">
            {{-- Back button: use server-side previous URL but fallback to history.back() when referer is absent or points to same URL --}}
            <a href="{{ url()->previous() }}" id="checkout-back-btn" class="text-gray-700"
               onclick="(function(e){
                    try {
                        var prev = document.referrer || '';
                        var curr = location.href;
                        // If no referrer or referrer equals current page, use history.back() instead of navigating to the same URL
                        if (!prev || prev === curr) {
                            e.preventDefault();
                            if (history.length > 1) { history.back(); }
                            else { window.location = '{{ route('beranda.guest') }}'; }
                        }
                    } catch (err) {
                        // fallback: do nothing and allow the link to work
                    }
                })(event);">←</a>
            <h1 class="text-lg font-semibold">Checkout</h1>
            <div class="flex-1"></div>
        </div>

        {{-- Address summary --}}
        <div id="address-block" class="p-4 bg-white my-3" data-address-id="{{ $firstAddress['id'] ?? '' }}">
            <div class="flex items-start gap-3">
                <div class="text-orange-500">📍</div>
                <div class="flex-1 text-sm">
                    <div class="font-semibold"><span id="addr-name">{{ $firstAddress['name'] }}</span> <span id="addr-phone" class="text-gray-500 text-xs">({{ $firstAddress['phone'] }})</span></div>
                    <div id="addr-line" class="text-gray-600 mt-1">{{ $firstAddress['line'] }}</div>

                    <div class="mt-3 flex items-center justify-between">
                        <div class="text-xs text-gray-500">Pilih alamat pengiriman</div>
                        <a href="{{ route('profile.addresses', ['return' => request()->fullUrl()]) }}" id="change-address-btn" class="text-orange-600 font-semibold text-sm" aria-label="Ubah alamat pengiriman">Ubah</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Store card and product list --}}
        <div class="p-4">
                @if(empty($items))
                <div class="p-6 bg-white rounded shadow text-center">Keranjang kosong.</div>
            @else
                <?php
                    $subtotal = $total;
                    $shipping = 8000;
                    $service = 2000;
                    $shippingDiscount = -8000; // as in screenshot
                    $voucher = session('cart.voucher_amount', 14990);
                    $totalPayment = max(0, $subtotal + $shipping + $service + $shippingDiscount - $voucher);
                ?>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b">
                        <div class="font-semibold">ADUHDAS OFFICIAL STORE</div>
                    </div>

                    <div class="p-4">
                        @foreach($items as $key => $item)
                            <div class="flex items-start gap-3 py-2">
                                <img src="{{ $item['image'] ?? asset('images/item1.jpg') }}" class="w-20 h-20 object-cover rounded" />
                                <div class="flex-1">
                                    <div class="font-semibold">{{ $item['name'] }} @if(!empty($item['size'])) <span class="text-gray-500">Ukuran, {{ $item['size'] }}</span> @endif</div>
                                    <div class="text-orange-600 font-bold mt-1">Rp{{ number_format($item['price'],0,',','.') }} <span class="text-gray-400 line-through ml-2">Rp.247.000</span></div>
                                </div>
                                <div class="text-sm text-gray-600">x{{ $item['quantity'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-4 border-t">
                        <div class="flex items-center justify-between">
                            <div class="text-sm">Voucher Toko</div>
                            <div class="text-sm text-gray-400">Gunakan/Masukkan Kode ➜</div>
                        </div>
                    </div>

                    <div class="p-4 border-t">
                        <div class="flex items-center justify-between">
                            <div class="text-sm">Pesan untuk Penjual</div>
                            <div class="text-sm text-gray-400">Tinggalkan Pesan ➜</div>
                        </div>
                    </div>

                    <div class="p-4 border-t">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-sm font-semibold">Opsi Pengiriman</div>
                            <div class="text-sm text-gray-400">Lihat Semua ➜</div>
                        </div>

                        <div class="p-3 border rounded-lg bg-white">
                            <div class="text-sm font-semibold">Reguler</div>
                            <div class="text-xs text-gray-500 mt-1">Garansi tiba 23 - 24 Okt</div>
                            <div class="text-xs text-gray-400 mt-2">Voucher s/d Rp.100.000 jika pesanan belum tiba 24 Okt 2025.</div>
                        </div>
                    </div>
                </div>

                {{-- Totals breakdown and payment methods --}}
                <div class="mt-4 space-y-4">
                    <div class="bg-white p-4 rounded shadow">
                        <div class="flex items-center justify-between"><div class="text-sm">Total 1 Produk</div><div class="font-semibold">Rp{{ number_format($subtotal,0,',','.') }}</div></div>
                    </div>

                    <div class="bg-white p-4 rounded shadow">
                        <div class="font-semibold mb-3">Metode Pembayaran</div>

                        <div class="mb-3">
                            <div class="bg-orange-50 border border-orange-100 rounded-lg px-3 py-2 flex items-center gap-3">
                                <div class="w-6 h-6 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">✓</div>
                                <div class="text-sm text-orange-700">Kamu dapat diskon terbaik dengan COD!</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 border-b">
                            <div class="w-9 h-9 bg-orange-50 text-orange-600 rounded flex items-center justify-center">💳</div>
                            <div class="flex-1">
                                <div class="font-semibold">COD - Cek Dulu</div>
                            </div>
                            <div class="w-6 h-6 rounded-full bg-orange-500 text-white flex items-center justify-center">✓</div>
                        </div>

                        <div class="mt-3 text-sm text-gray-600">Saldo GunahPay (Rp1.000.000)</div>
                    </div>

                    <div class="bg-white p-4 rounded shadow">
                        <div class="font-semibold">Rincian Pembayaran</div>
                        <div class="mt-3 text-sm text-gray-600 space-y-2">
                            <div class="flex justify-between"><div>Subtotal Pesanan</div><div>Rp{{ number_format($subtotal,0,',','.') }}</div></div>
                            <div class="flex justify-between"><div>Subtotal Pengiriman</div><div>Rp{{ number_format($shipping,0,',','.') }}</div></div>
                            <div class="flex justify-between"><div>Biaya Layanan</div><div>Rp{{ number_format($service,0,',','.') }}</div></div>
                            <div class="flex justify-between"><div>Total Diskon Pengiriman</div><div class="text-red-600">-Rp{{ number_format(abs($shippingDiscount),0,',','.') }}</div></div>
                            <div class="flex justify-between"><div>Voucher Diskon</div><div class="text-red-600">-Rp{{ number_format($voucher,0,',','.') }}</div></div>
                        </div>
                        <div class="border-t mt-3 pt-3 flex justify-between font-semibold"><div>Total Pembayaran</div><div>Rp{{ number_format($totalPayment,0,',','.') }}</div></div>
                    </div>
                </div>

            @endif
        </div>

    </div>

                {{-- Address selection modal (hidden) --}}
                <div id="address-modal" class="fixed inset-0 z-50 hidden items-end justify-center">
                    <div id="address-modal-backdrop" class="absolute inset-0 bg-black/40"></div>
                    <div class="relative w-full max-w-md bg-white rounded-t-2xl shadow-lg p-4 transform translate-y-full transition-transform" id="address-panel">
                        <div class="flex items-center justify-between mb-3">
                            <div class="font-semibold">Pilih Alamat</div>
                            <button type="button" id="close-address-modal" class="text-gray-500">✕</button>
                        </div>
                        <div class="space-y-3 max-h-60 overflow-auto">
                            @foreach($addresses as $addr)
                                <button type="button" class="w-full text-left p-3 border rounded flex items-start gap-3 addr-option" data-id="{{ $addr['id'] }}" data-name="{{ $addr['name'] }}" data-phone="{{ $addr['phone'] }}" data-line="{{ $addr['line'] }}">
                                    <div class="flex-1">
                                        <div class="font-semibold">{{ $addr['name'] }} <span class="text-xs text-gray-500">({{ $addr['phone'] }})</span></div>
                                        <div class="text-sm text-gray-600 mt-1">{{ $addr['line'] }}</div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Fixed bottom bar with total and place-order button (compact two-column) --}}
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t z-40">
        <div class="max-w-xl mx-auto flex items-stretch">
            <div class="flex-1 px-4 py-3 flex flex-col justify-center">
                <div class="text-sm text-gray-600">Total <span class="font-bold text-orange-500">Rp{{ number_format($totalPayment ?? 0,0,',','.') }}</span></div>
                <div class="text-xs text-gray-500">Pembayaran dengan COD!</div>
            </div>

            @if(auth()->check())
                <form method="POST" action="{{ route('orders.store') }}" class="w-44">
                    @csrf
                    <input type="hidden" name="address_id" id="form-address-id" value="{{ $firstAddress['id'] ?? '' }}" />
                    <button type="submit" class="h-full w-full bg-orange-500 text-white font-semibold">Buat Pesanan</button>
                </form>
            @else
                <div class="w-44">
                    <a href="{{ route('register', ['return' => request()->fullUrl()]) }}" class="h-full w-full inline-flex items-center justify-center bg-orange-500 text-white font-semibold">Login / Register</a>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function(){
        function ready(fn){ if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
        ready(function(){
            const changeBtn = document.getElementById('change-address-btn');
            const modal = document.getElementById('address-modal');
            const panel = document.getElementById('address-panel');
            const backdrop = document.getElementById('address-modal-backdrop');
            const closeBtn = document.getElementById('close-address-modal');
            const addrOptions = Array.from(document.querySelectorAll('.addr-option'));
            const addrName = document.getElementById('addr-name');
            const addrPhone = document.getElementById('addr-phone');
            const addrLine = document.getElementById('addr-line');
            const formAddr = document.getElementById('form-address-id');

            function openModal(e){ if(e) e.preventDefault(); if (!modal) return; modal.classList.remove('hidden'); requestAnimationFrame(()=> panel.classList.remove('translate-y-full')); }
            function closeModal(){ if (!modal) return; panel.classList.add('translate-y-full'); setTimeout(()=> modal.classList.add('hidden'), 250); }

            if (changeBtn) changeBtn.addEventListener('click', openModal);
            if (backdrop) backdrop.addEventListener('click', closeModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);

            addrOptions.forEach(b => b.addEventListener('click', function(){
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const phone = this.getAttribute('data-phone');
                const line = this.getAttribute('data-line');
                if (addrName) addrName.textContent = name;
                if (addrPhone) addrPhone.textContent = '('+phone+')';
                if (addrLine) addrLine.textContent = line;
                if (formAddr) formAddr.value = id;
                // update data-address-id attribute
                const addrBlock = document.getElementById('address-block'); if (addrBlock) addrBlock.setAttribute('data-address-id', id);
                closeModal();
            }));
        });
    })();
</script>
@endpush
