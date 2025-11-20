<!-- Floating top bar removed -->

<!-- Kategori -->
<section class="mt-4">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-bold">Kategori</h2>
        <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-4 gap-3 text-center">
        @foreach(['Fashion','Sepatu','Tas Wanita','Dompet Pria','Jam Tangan','Jaket'] as $item)
            <div class="bg-white p-3 rounded-xl shadow-sm hover:shadow-md transition">
                <img src="https://via.placeholder.com/80" class="mx-auto mb-2 rounded-lg">
                <p class="text-sm font-medium">{{ $item }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Produk Terlaris -->
<section class="mt-6">
    <h2 class="text-lg font-bold mb-3">Produk Terlaris</h2>
    <div class="flex space-x-3 overflow-x-auto scrollbar-hide">
        @foreach(range(1,6) as $i)
            <div class="min-w-[90px] bg-white rounded-full shadow-md p-2">
                <img src="https://via.placeholder.com/80" class="rounded-full w-full">
            </div>
        @endforeach
    </div>
</section>

<!-- Produk Baru -->
<section class="mt-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-bold">Produk Baru</h2>
        <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-2 gap-3">
        @foreach(range(1,4) as $i)
            <div class="bg-white rounded-xl p-3 shadow hover:shadow-md transition">
                <img src="https://via.placeholder.com/150" class="rounded-lg mb-2">
                <h3 class="text-sm font-semibold">Sepatu Sport</h3>
                <p class="text-orange-500 font-bold">Rp{{ number_format(250000 * $i, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Flash Sale -->
<section class="mt-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-bold">Flash Sale</h2>
        <div class="text-sm text-orange-500 font-semibold">00 : 59 : 45</div>
    </div>
    <div class="grid grid-cols-3 gap-3">
        @foreach(range(1,6) as $i)
            <div class="bg-white rounded-xl p-2 shadow hover:shadow-md transition">
                <img src="https://via.placeholder.com/100" class="rounded-lg mb-1">
                <p class="text-xs font-semibold text-gray-800">Produk #{{ $i }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Produk Populer -->
<section class="mt-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-bold">Sangat Populer</h2>
        <a href="#" class="text-orange-500 text-sm font-semibold">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-2 gap-3">
        @foreach(range(1,4) as $i)
            <div class="bg-white rounded-xl shadow p-3 hover:shadow-md transition">
                <img src="https://via.placeholder.com/150" class="rounded-lg mb-2">
                <p class="text-sm font-semibold">Produk Populer #{{ $i }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Section: Untuk Kamu -->
<section class="mt-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
            Untuk Kamu <span class="text-orange-500 text-xl ml-1">★</span>
        </h2>
    </div>

    <!-- Produk Grid -->
    <div class="grid grid-cols-2 gap-4">
        @foreach([
            ['img' => 'https://images.pexels.com/photos/2100063/pexels-photo-2100063.jpeg', 'harga' => 'Rp. 58.000', 'category' => 'Fashion'],
            ['img' => 'https://images.pexels.com/photos/994517/pexels-photo-994517.jpeg', 'harga' => 'Rp. 568.000', 'category' => 'Sepatu'],
            ['img' => 'https://images.pexels.com/photos/5704849/pexels-photo-5704849.jpeg', 'harga' => 'Rp. 476.000', 'category' => 'Tas Wanita'],
            ['img' => 'https://images.pexels.com/photos/2905238/pexels-photo-2905238.jpeg', 'harga' => 'Rp. 157.000', 'category' => 'Dompet Pria'],
            ['img' => 'https://images.pexels.com/photos/532588/pexels-photo-532588.jpeg', 'harga' => 'Rp. 489.000', 'category' => 'Jam Tangan'],
            ['img' => 'https://images.pexels.com/photos/7679720/pexels-photo-7679720.jpeg', 'harga' => 'Rp. 392.000', 'category' => 'Jaket'],
        ] as $produk)
        @php
            // normalize price to number (e.g. 'Rp. 58.000' -> 58000)
            $priceNumber = (int) preg_replace('/\D/', '', $produk['harga']);
            $isNew = $loop->index % 2 === 0 ? 1 : 0;
            $isFeatured = $loop->index % 3 === 0 ? 1 : 0;
            $isBest = $loop->index % 4 === 0 ? 1 : 0;
        @endphp
    <div class="bg-white rounded-xl shadow-sm overflow-hidden card-transition" data-product-card
             data-category="{{ $produk['category'] }}" data-price="{{ $priceNumber }}"
             data-is-new="{{ $isNew }}" data-is-featured="{{ $isFeatured }}" data-is-best="{{ $isBest }}">
            <img src="{{ $produk['img'] }}" alt="Produk" class="w-full h-40 object-cover">
            <div class="p-3">
                <p class="text-gray-600 text-sm leading-tight">Lorem ipsum dolor sit amet consectetur</p>
                <p class="font-bold text-gray-800 mt-1">{{ $produk['harga'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

@include('partials.bottom_nav')
