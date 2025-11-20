
@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full text-center p-6 bg-white rounded shadow">
        <div class="text-green-600 text-4xl">✓</div>
        <h1 class="text-2xl font-semibold mt-4">Pesanan Berhasil Dibuat</h1>
        <p class="text-gray-600 mt-2">Terima kasih, pesanannya sudah kami terima. Kami telah mengirimkan invoice ke email Anda.</p>

        <div class="mt-6">
            <a href="{{ route('berandasesudahlogin.beranda') }}" class="px-4 py-2 bg-orange-500 text-white rounded">Kembali ke Beranda</a>
            <a href="{{ route('profile.show') }}" class="ml-3 px-4 py-2 border rounded">Lihat Profil</a>
        </div>
    </div>
</div>

@endsection
