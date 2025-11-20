@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-36">

    <!-- Header -->
    <header class="bg-white shadow-sm px-5 pt-3 pb-2 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">
            Ser<span class="text-orange-500">gunah</span>
        </h1>
        <div class="flex space-x-4">
            @auth
                <div class="flex items-center space-x-3">
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="ml-2 text-orange-500 hover:underline">Logout</button>
                    </form>
                </div>
            @else
                <div class="text-sm text-gray-600">
                    <a href="{{ route('register') }}" class="hover:text-orange-500">register</a> /
                    <a href="{{ route('login') }}" class="hover:text-orange-500">login</a>
                </div>
            @endauth

            <!-- Icon Chat -->
            <button class="relative text-gray-600 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h5m-5 8l-4-4V6a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H7z"/>
                </svg>
            </button>
            <!-- Icon Cart -->
            <button class="relative text-gray-600 hover:text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h18l-1.68 12.39A2 2 0 0117.34 17H6.66a2 2 0 01-1.98-1.61L3 3zm7 18a2 2 0 104 0 2 2 0 10-4 0z"/>
                </svg>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1.5">3</span>
            </button>
        </div>
    </header>

    <!-- Search Bar -->
    <div class="px-5 mt-3">
        <div class="flex items-center bg-white rounded-full shadow-sm border border-gray-200 overflow-hidden">
            <input type="text" placeholder="Cari Barang Kebutu..." class="flex-1 px-4 py-2 text-sm focus:outline-none">
                <button id="filterBtn" type="button" class="px-2 text-gray-500 hover:text-orange-500" aria-label="Filter">
                    <svg xmlns="http://www.w3.org/2000/svg  " class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polygon points="12 3 19 10 12 17 5 10" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" />
                        <line x1="12" y1="17" x2="12" y2="21" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                </button>
            <button class="bg-orange-500 text-white px-5 py-2 rounded-r-full text-sm font-semibold">Cari</button>
        </div>
    </div>

    

    <!-- Render the guest sections which include "Untuk Kamu" and bottom nav -->
    <main class="px-5 mt-6 pb-24">
        @include('beranda.guest_sections')
    </main>

    <style>
        /* Simple card show/hide transition */
        .card-transition {
            transition: transform .18s ease, opacity .18s ease;
            will-change: opacity, transform;
        }
        .card-hidden {
            opacity: 0;
            transform: scale(.98);
        }
    </style>

    <!-- Filter Modal (hidden by default) -->
    <div id="filterModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
        <div class="bg-white rounded-lg max-w-md w-full shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Filter Pencarian</h3>
                <button id="closeFilter" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>

            <form id="filterForm" class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Kategori</label>
                    <select id="filterCategory" class="w-full border rounded px-3 py-2 text-sm">
                        <option value="">Semua Kategori</option>
                        <option>Fashion</option>
                        <option>Sepatu</option>
                        <option>Tas Wanita</option>
                        <option>Dompet Pria</option>
                        <option>Jam Tangan</option>
                        <option>Jaket</option>
                    </select>
                </div>

                <div class="flex space-x-2">
                    <div class="flex-1">
                        <label class="block text-sm text-gray-600 mb-1">Harga min (Rp)</label>
                        <input id="priceMin" type="number" min="0" class="w-full border rounded px-3 py-2 text-sm" placeholder="0">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm text-gray-600 mb-1">Harga max (Rp)</label>
                        <input id="priceMax" type="number" min="0" class="w-full border rounded px-3 py-2 text-sm" placeholder="0">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <label class="inline-flex items-center text-sm">
                        <input id="filterNew" type="checkbox" class="mr-2"> Baru
                    </label>
                    <label class="inline-flex items-center text-sm">
                        <input id="filterFeatured" type="checkbox" class="mr-2"> Featured
                    </label>
                    <label class="inline-flex items-center text-sm">
                        <input id="filterBest" type="checkbox" class="mr-2"> Best Seller
                    </label>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" id="resetFilter" class="px-3 py-1 border rounded text-sm">Reset</button>
                    <button type="button" id="applyFilter" class="px-4 py-2 bg-orange-500 text-white rounded text-sm">Apply</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Bottom navigation is provided by shared partial --}}
    @include('partials.bottom_nav')

</div>

    <script>
            const applyBtn = document.getElementById('applyFilter');
            const resetBtn = document.getElementById('resetFilter');

            function openModal(){ modal.classList.remove('hidden'); modal.classList.add('flex'); }
            function closeModal(){ modal.classList.add('hidden'); modal.classList.remove('flex'); }

            filterBtn?.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', function(e){ if(e.target === modal) closeModal(); });

            function applyFilters(){
                const category = document.getElementById('filterCategory').value;
                const min = parseInt(document.getElementById('priceMin').value || 0, 10);
                const max = parseInt(document.getElementById('priceMax').value || 0, 10);
                const needNew = document.getElementById('filterNew').checked;
                const needFeatured = document.getElementById('filterFeatured').checked;
                const needBest = document.getElementById('filterBest').checked;

                const cards = document.querySelectorAll('[data-product-card]');
                cards.forEach(card => {
                    let show = true;
                    const cardCategory = card.dataset.category || '';
                    const price = parseInt(card.dataset.price || 0, 10);
                    const isNew = card.dataset.isNew === '1';
                    const isFeatured = card.dataset.isFeatured === '1';
                    const isBest = card.dataset.isBest === '1';

                    if(category && cardCategory !== category) show = false;
                    if(min && price < min) show = false;
                    if(max && max > 0 && price > max) show = false;
                    if(needNew && !isNew) show = false;
                    if(needFeatured && !isFeatured) show = false;
                    if(needBest && !isBest) show = false;

                    // animate hide/show
                    if(show){
                        // make visible
                        card.style.display = '';
                        // ensure transition starts from hidden state
                        card.classList.remove('card-hidden');
                        requestAnimationFrame(() => {
                            card.style.opacity = '';
                            card.style.transform = '';
                        });
                    } else {
                        // add hidden class then set display:none after transition
                        card.classList.add('card-hidden');
                        setTimeout(() => { card.style.display = 'none'; }, 200);
                    }
                });

                // persist filter state
                const state = { category, min, max, needNew, needFeatured, needBest };
                try { localStorage.setItem('productFilters', JSON.stringify(state)); } catch(e){}

                closeModal();
            }

            applyBtn?.addEventListener('click', applyFilters);
            resetBtn?.addEventListener('click', function(){
                document.getElementById('filterForm').reset();
                document.querySelectorAll('[data-product-card]').forEach(c => {
                    c.style.display = '';
                    c.classList.remove('card-hidden');
                });
                try { localStorage.removeItem('productFilters'); } catch(e){}
            });

            // restore filters on load if present
            (function restoreFilters(){
                try{
                    const raw = localStorage.getItem('productFilters');
                    if(!raw) return;
                    const st = JSON.parse(raw);
                    if(st.category) document.getElementById('filterCategory').value = st.category;
                    if(st.min) document.getElementById('priceMin').value = st.min;
                    if(st.max) document.getElementById('priceMax').value = st.max;
                    if(st.needNew) document.getElementById('filterNew').checked = st.needNew;
                    if(st.needFeatured) document.getElementById('filterFeatured').checked = st.needFeatured;
                    if(st.needBest) document.getElementById('filterBest').checked = st.needBest;
                    // apply filters visually
                    applyFilters();
                }catch(e){/* ignore */}
            })();
        })();
    </script>

</div>
@endsection

@include('partials.chatbox')
