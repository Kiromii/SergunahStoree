@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen font-sans text-gray-800 pb-32">

    {{-- Top header --}}
    <div class="flex items-center justify-between px-4 py-3">
        <a href="{{ url()->previous() }}" class="text-gray-700">←</a>
        <div class="text-center">
            <span class="text-lg font-bold">Ser<span class="text-orange-500">gunah</span></span>
        </div>
        <div class="w-6"></div>
    </div>

    {{-- Hero image area (large) --}}
    <div class="relative bg-orange-50">
        <div class="h-80 sm:h-[420px] flex items-center justify-center overflow-hidden">
            <img src="{{ $product->image ?? asset('images/shoes.jpg') }}" alt="{{ $product->name }}" class="max-h-full w-auto object-contain">
        </div>

        <div class="absolute left-4 top-4">
            <div class="bg-white bg-opacity-80 px-2 py-1 rounded-full text-sm text-gray-700">New</div>
        </div>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
            <span class="w-10 h-2 rounded-full bg-orange-500"></span>
            <span class="w-6 h-2 rounded-full bg-white/60 border"></span>
            <span class="w-6 h-2 rounded-full bg-white/60 border"></span>
            <span class="w-6 h-2 rounded-full bg-white/60 border"></span>
        </div>
    </div>

    {{-- Price block and quick action --}}
    <div class="max-w-2xl mx-auto px-4 pt-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-extrabold text-orange-600">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">Rp{{ number_format(round($product->price/2), 0, ',', '.') }} x 2 bulan dengan <span class="text-orange-500 font-semibold">GUnaLater</span></p>
            </div>
            <button class="bg-orange-500 text-white rounded-full p-3 shadow-md">➜</button>
        </div>

        <div class="mt-3">
            <div class="w-20 h-2 rounded-full bg-orange-200">
                <div class="h-2 rounded-full bg-orange-500" style="width:42%"></div>
            </div>
        </div>
    </div>

    {{-- Name, variants thumbnails, and sizes --}}
    <div class="max-w-2xl mx-auto px-4 mt-4">
        <h1 class="text-lg font-bold">{{ $product->name }}</h1>
        <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit($product->description ?? '', 120) }}</p>

        <div class="mt-4">
            <div class="flex items-center justify-between">
                <h4 class="font-semibold">Varian Jaket</h4>
                <span class="text-sm text-gray-500">Blue <span class="ml-1">L</span></span>
            </div>

            <div class="mt-3 flex gap-3 overflow-x-auto pb-2">
                @if($product->images->isNotEmpty())
                    @foreach($product->images as $img)
                        <div class="flex-none w-20 h-14 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                            <img src="{{ $img->path }}" class="w-full h-full object-cover" alt="varian {{ $loop->iteration }}" />
                        </div>
                    @endforeach
                @else
                    {{-- fallback to main product image or placeholders --}}
                    @if(!empty($product->image))
                        <div class="flex-none w-20 h-14 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                            <img src="{{ $product->image }}" class="w-full h-full object-cover" />
                        </div>
                    @else
                        @for($i=0;$i<4;$i++)
                            <div class="flex-none w-20 h-14 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                                <img src="{{ asset('images/item' . (($i%4)+1) . '.jpg') }}" class="w-full h-full object-cover" />
                            </div>
                        @endfor
                    @endif
                @endif
            </div>
        </div>

        <div class="mt-4">
            <h4 class="font-semibold mb-2">Ukuran</h4>
            <div id="product-sizes" class="flex gap-2 flex-wrap">
                @php $sizes = ['S','M','L','XL','XXL','XXXL']; @endphp
                @foreach ($sizes as $idx => $size)
                    <button type="button" data-size="{{ $size }}" class="size-btn min-w-[44px] text-center px-3 py-2 rounded-lg border text-sm {{ $idx==0 ? 'bg-orange-500 text-white border-transparent' : 'bg-white text-gray-700' }}">{{ $size }}</button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Spesifikasi as chips --}}
    <div class="max-w-2xl mx-auto px-4 mt-5">
        <h4 class="font-semibold mb-2">Spesifikasi</h4>
        <div class="flex gap-2 flex-wrap">
            <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">Cotton 95%</span>
            <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">Nylon 5%</span>
            <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">Asli: INA</span>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="max-w-2xl mx-auto px-4 mt-5">
        <h4 class="font-semibold mb-2">Deskripsi</h4>
        <p class="text-sm text-gray-600 leading-relaxed">{{ $product->description ?? 'Tidak ada deskripsi tersedia untuk produk ini.' }}</p>
    </div>

    {{-- Rating & Reviews with CTA --}}
    <div class="max-w-2xl mx-auto px-4 mt-6">
        <div class="flex items-center justify-between mb-3">
            <h4 class="font-semibold">Rating & Reviews</h4>
            <div class="flex items-center gap-2">
                <div class="text-yellow-400">★★★★★</div>
                <div class="text-sm bg-gray-100 px-2 py-1 rounded">4 / 5</div>
            </div>
        </div>

        <div class="bg-white p-3 rounded-lg shadow-sm">
            <div class="flex items-start gap-3">
                <img src="{{ asset('images/user1.jpg') }}" class="w-12 h-12 rounded-full" />
                <div>
                    <div class="font-semibold">Mas Donz</div>
                    <div class="text-sm text-gray-600">Sepatunya keren banget! Aura mudanya kembali muncul, kelihatan bersih tapi tetap stylish.</div>
                </div>
            </div>
        </div>

        <button class="w-full mt-4 bg-orange-500 text-white py-3 rounded-full font-semibold">View All Reviews</button>
    </div>

    {{-- Popular / recommendations removed temporarily --}}

    {{-- Bottom Bar (cta) --}}
    <div class="fixed bottom-0 left-0 right-0 bg-transparent z-30">
        <div class="max-w-full mx-auto flex items-stretch bg-white border-t shadow-lg">
            <div class="flex-1 flex items-stretch">
                <button aria-label="Chat Sekarang" class="flex-1 flex flex-col items-center justify-center gap-1 py-3 px-3 text-sm text-gray-700 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8s-9-3.582-9-8 4.03-8 9-8 9 3.582 9 8z"/></svg>
                    <span class="text-xs">Chat Sekarang</span>
                </button>

                <div class="w-px bg-gray-200" aria-hidden="true"></div>

                <button aria-label="Masukkan Keranjang" class="flex-1 flex flex-col items-center justify-center gap-1 py-3 px-3 text-sm text-gray-700 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 6m13-6l2 6M9 21a1 1 0 11-2 0 1 1 0 012 0zm8 0a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                    <span class="text-xs">Masukkan Keranjang</span>
                </button>
            </div>

            <a href="{{ route('cart.buy', $product->id) }}" aria-label="Beli Dengan Voucher" class="open-buy-modal w-44 sm:w-56 lg:w-64 bg-gradient-to-r from-orange-500 to-orange-600 text-white flex flex-col justify-center px-4 py-3">
                <span class="text-xs opacity-90">Beli Dengan Voucher</span>
                <span class="text-lg sm:text-xl font-extrabold leading-tight">Rp{{ number_format($product->price,0,',','.') }}</span>
            </a>
        </div>
    </div>

    {{-- Checkout --}}
    <div id="buy-modal" class="fixed inset-0 z-40 hidden flex items-end justify-center">
        <div id="buy-modal-backdrop" class="absolute inset-0 bg-black/50"></div>
        <div id="buy-panel" class="relative w-full sm:max-w-md mx-auto bg-white rounded-t-2xl shadow-xl overflow-hidden transform transition-transform duration-300 translate-y-full">
            <form id="buy-form" method="POST" action="{{ route('cart.add', []) }}" class="p-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                <input type="hidden" name="variant_image_id" id="form-variant-id" value="" />
                <input type="hidden" name="size" id="form-size" value="" />
                <input type="hidden" name="quantity" id="form-quantity" value="1" />

                <div class="flex items-start gap-3">
                    <img id="modal-image" src="{{ $product->image ?? ($product->images->first()->path ?? asset('images/item1.jpg')) }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-lg" />
                    <div class="flex-1">
                        <div class="text-sm text-gray-500">{{ $product->name }}</div>
                        <div class="text-orange-600 font-bold text-lg mt-1">Rp{{ number_format($product->price,0,',','.') }}</div>
                        <div class="text-xs text-gray-500 mt-1">Stok: {{ $product->stock ?? 0 }}</div>
                    </div>
                    <button type="button" id="close-buy" class="text-gray-500">✕</button>
                </div>

                <hr class="my-3" />

                <div>
                    <div class="text-sm font-semibold mb-2">Warna</div>
                    <div id="modal-variants" class="flex gap-2 overflow-x-auto pb-2">
                        @if($product->images->isNotEmpty())
                            @foreach($product->images as $img)
                                <button type="button" class="variant-thumb flex-none w-20 h-14 bg-gray-100 rounded-lg overflow-hidden border" data-id="{{ $img->id }}" data-src="{{ $img->path }}">
                                    <img src="{{ $img->path }}" class="w-full h-full object-cover" />
                                </button>
                            @endforeach
                        @else
                            <div class="flex gap-2">
                                <div class="w-20 h-14 bg-gray-100 rounded-lg"></div>
                                <div class="w-20 h-14 bg-gray-100 rounded-lg"></div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <div class="text-sm font-semibold mb-2">Ukuran</div>
                    <div id="modal-sizes" class="flex gap-2 flex-wrap">
                        @php $sizes = ['S','M','L','XL','XXL','XXXL']; @endphp
                        @foreach ($sizes as $idx => $size)
                            <button type="button" class="size-btn min-w-[44px] text-center px-3 py-2 rounded-lg border text-sm {{ $idx==0 ? 'bg-orange-500 text-white border-transparent' : 'bg-white text-gray-700' }}" data-size="{{ $size }}">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="text-sm">Jumlah</div>
                        <div class="flex items-center border rounded overflow-hidden">
                            <button type="button" id="qty-decrease" class="px-3 py-1">−</button>
                            <div id="qty-value" class="px-4">1</div>
                            <button type="button" id="qty-increase" class="px-3 py-1">+</button>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="bg-orange-500 text-white px-6 py-3 rounded-lg font-semibold">Beli Sekarang</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function(){
            // run after DOM ready
            function ready(fn){ if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
            ready(function(){
                const openBtns = document.querySelectorAll('.open-buy-modal');
                const modal = document.getElementById('buy-modal');
                const backdrop = document.getElementById('buy-modal-backdrop');
                const closeBtn = document.getElementById('close-buy');
                const modalImage = document.getElementById('modal-image');
                const variantThumbs = Array.from(document.querySelectorAll('.variant-thumb'));
                const formVariantId = document.getElementById('form-variant-id');
                const sizeBtns = Array.from(document.querySelectorAll('#modal-sizes .size-btn'));
                const formSize = document.getElementById('form-size');
                const qtyValue = document.getElementById('qty-value');
                const qtyInput = document.getElementById('form-quantity');
                const btnInc = document.getElementById('qty-increase');
                const btnDec = document.getElementById('qty-decrease');

                const panel = document.getElementById('buy-panel');

                function openModal(){
                    if (!modal) return;
                    modal.classList.remove('hidden');
                    // small delay to allow DOM to process then slide up
                    requestAnimationFrame(() => panel.classList.remove('translate-y-full'));
                }

                function closeModal(){
                    if (!modal) return;
                    // slide down
                    panel.classList.add('translate-y-full');
                    // after animation, hide backdrop container
                    setTimeout(() => modal.classList.add('hidden'), 300);
                }

                openBtns.forEach(b => b.addEventListener('click', function(e){ e.preventDefault(); openModal(); }));
                if (backdrop) backdrop.addEventListener('click', closeModal);
                if (closeBtn) closeBtn.addEventListener('click', closeModal);

                // default select first variant
                if (variantThumbs.length > 0) {
                    const first = variantThumbs[0];
                    first.classList.add('ring-2','ring-orange-400');
                    const id = first.getAttribute('data-id');
                    const src = first.getAttribute('data-src');
                    if (modalImage && src) modalImage.src = src;
                    if (formVariantId && id) formVariantId.value = id;
                }

                variantThumbs.forEach(v => v.addEventListener('click', function(){
                    variantThumbs.forEach(x => x.classList.remove('ring-2','ring-orange-400'));
                    this.classList.add('ring-2','ring-orange-400');
                    const src = this.getAttribute('data-src');
                    const id = this.getAttribute('data-id');
                    if (modalImage && src) modalImage.src = src;
                    if (formVariantId) formVariantId.value = id || '';
                }));

                // default select first size in modal
                if (sizeBtns.length > 0) {
                    const s = sizeBtns.find(x => x.classList.contains('bg-orange-500')) || sizeBtns[0];
                    // normalize all first
                    sizeBtns.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                    s.classList.remove('bg-white','text-gray-700');
                    s.classList.add('bg-orange-500','text-white','border-transparent');
                    if (formSize) formSize.value = s.getAttribute('data-size');
                    // mirror to page buttons if present
                    const pageMatch = Array.from(document.querySelectorAll('#product-sizes .size-btn')).find(x => x.getAttribute('data-size') === s.getAttribute('data-size'));
                    if (pageMatch) { pageMatch.classList.remove('bg-white','text-gray-700'); pageMatch.classList.add('bg-orange-500','text-white','border-transparent'); }
                }

                sizeBtns.forEach(s => s.addEventListener('click', function(){
                    // normalize modal sizes
                    sizeBtns.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                    // highlight clicked
                    this.classList.remove('bg-white','text-gray-700');
                    this.classList.add('bg-orange-500','text-white','border-transparent');
                    if (formSize) formSize.value = this.getAttribute('data-size');

                    // mirror to page buttons
                    const pageBtnsLocal = Array.from(document.querySelectorAll('#product-sizes .size-btn'));
                    pageBtnsLocal.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                    const matching = pageBtnsLocal.find(x => x.getAttribute('data-size') === this.getAttribute('data-size'));
                    if (matching) { matching.classList.remove('bg-white','text-gray-700'); matching.classList.add('bg-orange-500','text-white','border-transparent'); }
                }));

                // handle main product page sizes (outside modal)
                const pageSizeBtns = Array.from(document.querySelectorAll('#product-sizes .size-btn'));
                if (pageSizeBtns.length > 0) {
                    // ensure one is selected visually (first or marked)
                    const ps = pageSizeBtns.find(x => x.classList.contains('bg-orange-500')) || pageSizeBtns[0];
                    // normalize all and highlight selected
                    pageSizeBtns.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                    ps.classList.remove('bg-white','text-gray-700');
                    ps.classList.add('bg-orange-500','text-white','border-transparent');
                    if (formSize) formSize.value = ps.getAttribute('data-size');
                }
                pageSizeBtns.forEach(btn => btn.addEventListener('click', function(){
                    // normalize page sizes
                    pageSizeBtns.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                    this.classList.remove('bg-white','text-gray-700');
                    this.classList.add('bg-orange-500','text-white','border-transparent');
                    // also mirror selection into modal size if present
                    if (sizeBtns.length > 0) {
                        const size = this.getAttribute('data-size');
                        sizeBtns.forEach(x => { x.classList.remove('bg-orange-500','text-white','border-transparent'); x.classList.add('bg-white','text-gray-700'); });
                        const matching = sizeBtns.find(x => x.getAttribute('data-size') === size);
                        if (matching) {
                            matching.classList.remove('bg-white','text-gray-700');
                            matching.classList.add('bg-orange-500','text-white','border-transparent');
                            if (formSize) formSize.value = size;
                        }
                    } else {
                        if (formSize) formSize.value = this.getAttribute('data-size');
                    }
                }));

                // qty
                btnInc && btnInc.addEventListener('click', function(){
                    let v = parseInt(qtyValue.textContent||'1'); v = v+1; qtyValue.textContent = v; qtyInput.value = v;
                });
                btnDec && btnDec.addEventListener('click', function(){
                    let v = parseInt(qtyValue.textContent||'1'); v = Math.max(1, v-1); qtyValue.textContent = v; qtyInput.value = v;
                });
            });
        })();
    </script>

</div>
@endsection