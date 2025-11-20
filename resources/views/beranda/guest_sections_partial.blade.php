        <!-- Floating top bar removed -->

        <!-- Kategori -->
        <section>
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-bold">Kategori</h2>
                <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-left">
                @foreach($categories as $cat)
                    <div class="p-0">
                        <a href="{{ route('category.show', $cat->slug) }}" class="block flex flex-col items-start text-left py-2 pl-0 mb-3 h-36 justify-start">
                            <img src="{{ optional($cat->products->first())->image ?? $cat->image ?? 'https://via.placeholder.com/150' }}" class="w-16 h-16 rounded-full object-cover mb-2">
                            <p class="text-sm font-medium mt-1">{{ $cat->name }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $cat->products->count() }} produk</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Produk Terlaris -->
        <section>
            <h2 class="text-lg font-bold mb-3">Produk Terlaris</h2>
            <div class="flex space-x-3 overflow-x-auto scrollbar-hide">
                    @forelse($bestSellers as $p)
                        <a href="{{ route('product.show', $p->slug) }}" class="min-w-[96px] block">
                            <div class="bg-white rounded-xl shadow-md p-2 flex flex-col items-center text-center h-36">
                                <img src="{{ $p->image ?? 'https://via.placeholder.com/80' }}" class="w-20 h-20 object-cover rounded-lg">
                                <p class="text-xs mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit($p->name, 18) }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="text-sm text-gray-500">Belum ada produk terlaris.</div>
                    @endforelse
                </div>
        </section>

        <!-- Produk Baru -->
        <section>
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-bold">Produk Baru</h2>
                <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @forelse($newProducts as $p)
                    <a href="{{ route('product.show', $p->slug) }}" class="block">
                        <div class="bg-white rounded-xl p-3 shadow hover:shadow-md transition">
                            <img src="{{ $p->image ?? 'https://via.placeholder.com/150' }}" class="rounded-lg mb-2">
                            <h3 class="text-sm font-semibold">{{ $p->name }}</h3>
                            <p class="text-orange-500 font-bold">Rp{{ number_format($p->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @empty
                    <div class="text-sm text-gray-500">Belum ada produk baru.</div>
                @endforelse
            </div>
        </section>

        <!-- Flash Sale -->
        <section>
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-bold">Flash Sale</h2>
                <div class="text-sm text-orange-500 font-semibold">00 : 59 : 45</div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                @forelse($flashSale as $p)
                    <a href="{{ route('product.show', $p->slug) }}" class="block">
                        <div class="bg-white rounded-xl p-2 shadow hover:shadow-md transition">
                            <img src="{{ $p->image ?? 'https://via.placeholder.com/100' }}" class="rounded-lg mb-1">
                            <p class="text-xs font-semibold text-gray-800">{{ $p->name }}</p>
                        </div>
                    </a>
                @empty
                    <div class="text-sm text-gray-500">Belum ada flash sale.</div>
                @endforelse
            </div>
        </section>

        <!-- Produk Populer -->
        <section>
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-bold">Sangat Populer</h2>
                <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @forelse($popular as $p)
                    <a href="{{ route('product.show', $p->slug) }}" class="block">
                        <div class="bg-white rounded-xl shadow p-3 hover:shadow-md transition">
                            <img src="{{ $p->image ?? 'https://via.placeholder.com/150' }}" class="rounded-lg mb-2">
                            <p class="text-sm font-semibold">{{ $p->name }}</p>
                        </div>
                    </a>
                @empty
                    <div class="text-sm text-gray-500">Belum ada produk populer.</div>
                @endforelse
            </div>
        </section>

        <!-- Section: Untuk Kamu -->
        <section class="px-5 mt-6 pb-24">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    Untuk Kamu <span class="text-orange-500 text-xl ml-1">★</span>
                </h2>
            </div>

            <!-- Produk Grid -->
            <div class="grid grid-cols-2 gap-4">
                @forelse($forYou as $p)
                    <a href="{{ route('product.show', $p->slug) }}" class="block">
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                            <img src="{{ $p->image ?? 'https://via.placeholder.com/300' }}" alt="Produk" class="w-full h-40 object-cover">
                            <div class="p-3">
                                <p class="text-gray-600 text-sm leading-tight">{{ \Illuminate\Support\Str::limit($p->description, 80) }}</p>
                                <p class="font-bold text-gray-800 mt-1">Rp{{ number_format($p->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-sm text-gray-500">Belum ada produk untuk ditampilkan.</div>
                @endforelse
            </div>
                @include('partials.bottom_nav')
        </section>
