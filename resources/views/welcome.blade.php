@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-white text-center px-6 relative">

    <!-- Logo di atas -->
    <div class="mb-8">
        <div class="w-24 h-24 bg-white rounded-full shadow-lg flex items-center justify-center mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-orange-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 7h12l-1.5 13h-9L6 7zm3-3a3 3 0 116 0h2a5 5 0 00-10 0h2z"/>
            </svg>
        </div>
    </div>

    <!-- Judul -->
    <h1 class="text-4xl font-bold mb-3">
        <span class="text-black">SER</span><span class="text-orange-500">GUNAH</span>
    </h1>

    <!-- Deskripsi -->
    <p class="text-gray-600 mb-12 text-sm leading-relaxed">
        Menyediakan Kebutuhan Anda<br>
        Secara Lengkap dan Terjangkau
    </p>

    <!-- Tombol utama -->
    <a href="{{ route('landing.page') }}"
       class="bg-orange-500 text-white font-medium text-lg rounded-xl py-3 w-64 hover:bg-orange-600 transition">
        Let's get started
    </a>

    <!-- Link bawah -->
    <div class="flex items-center justify-center gap-2 mt-6 text-gray-600">
        <p class="text-sm">I already have an account</p>
        <a href="{{ route('login') }}" class="text-orange-500 rounded-full p-1 border border-orange-500 hover:bg-orange-500 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

</div>
@endsection
