@extends('layouts.app')

@section('content')
<div class="px-5 pt-6 pb-24 bg-gray-50 min-h-screen">
    <header class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Live Streaming</h1>
        <p class="text-sm text-gray-500">Tayangan langsung</p>
    </header>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow p-4">
            @if(!empty($embed))
                <div class="aspect-w-16 aspect-h-9">
                    <iframe src="{{ $embed }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-full"></iframe>
                </div>
            @else
                <div class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <p class="font-semibold text-gray-700">Belum ada siaran langsung aktif</p>
                        <p class="text-sm text-gray-500 mt-2">Jika Anda adalah host, taruh link embed YouTube/Vimeo di `LIVE_EMBED_URL` atau `config('services.live.embed_url')`.</p>
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <h2 class="text-sm font-semibold">Tentang Live</h2>
                <p class="text-sm text-gray-600 mt-2">Halaman ini berfungsi sebagai placeholder untuk fitur Live Streaming. Anda bisa menautkan stream YouTube/Vimeo dengan menambahkan URL embed (contoh: https://www.youtube.com/embed/VIDEO_ID) ke environment variable <code>LIVE_EMBED_URL</code> atau di file konfigurasi `config/services.php` di bagian `live.embed_url`.</p>
            </div>
        </div>
    </div>
</div>
@endsection
