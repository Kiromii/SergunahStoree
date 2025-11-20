@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-white relative overflow-hidden">

    <!-- Blob kiri atas -->
    <svg class="absolute -top-20 -left-28 w-[320px] h-[320px] text-[#F5F6FE]" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor"
            d="M48.5,-63.2C62.2,-54.7,74.2,-42.2,77.5,-27.2C80.8,-12.3,75.5,5.2,68.2,21.4C60.9,37.5,51.5,52.4,39.2,62.5C26.9,72.6,13.4,77.9,-0.8,78.9C-15,79.9,-30,76.7,-44.6,68.8C-59.2,61,-73.4,48.5,-79.6,32.8C-85.9,17.1,-84.3,-1.9,-78.2,-18.7C-72.1,-35.5,-61.5,-50.1,-48.1,-59.8C-34.8,-69.4,-17.4,-74.1,-1.4,-72.3C14.7,-70.6,29.4,-62,48.5,-63.2Z"
            transform="translate(100 100)" />
    </svg>

    <!-- Blob kanan bawah -->
    <svg class="absolute -bottom-24 -right-36 w-[360px] h-[360px] text-orange-500 opacity-90" viewBox="0 0 200 200"
        xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor"
            d="M49.5,-63.3C63.2,-55.8,74.7,-42.1,79.4,-26.3C84.2,-10.5,82.2,7.5,75.5,22.9C68.8,38.4,57.4,51.3,43.5,60.8C29.6,70.2,14.8,76.2,0.5,75.6C-13.9,74.9,-27.7,67.7,-40.5,58.1C-53.2,48.6,-65,36.7,-72.8,22.4C-80.6,8.2,-84.3,-8.3,-80.1,-22.8C-76,-37.2,-63.9,-49.6,-50.1,-57.7C-36.3,-65.9,-18.2,-69.8,-1,-68.6C16.2,-67.3,32.5,-61,49.5,-63.3Z"
            transform="translate(100 100)" />
    </svg>

    <!-- Kontainer utama -->
    <div class="relative z-10 w-full max-w-sm px-6 mt-16">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Register!</h1>
        <p class="text-gray-600 mb-8 leading-relaxed">
            Buat Akunmu dan Mulailah<br>
            Explore Sedalam Lautan!!
        </p>

        <div class="mt-10">

            @if(session('error'))
                <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4" data-loading-text="Membuat akun...">
                @csrf

                <!-- Input Nama -->
                <div>
                    <input name="name" type="text" placeholder="Nama Lengkap" value="{{ old('name') }}"
                        class="w-full mb-1 px-4 py-3 rounded-full bg-gray-100 border-none focus:ring-2 focus:ring-orange-400 focus:outline-none text-gray-700 placeholder-gray-400" />
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Email -->
                <div>
                    <input name="email" type="email" placeholder="Email" value="{{ old('email') }}"
                        class="w-full mb-1 px-4 py-3 rounded-full bg-gray-100 border-none focus:ring-2 focus:ring-orange-400 focus:outline-none text-gray-700 placeholder-gray-400" />
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div class="relative">
                    <input id="reg-password" name="password" type="password" placeholder="Password"
                        class="w-full px-4 py-3 rounded-full bg-gray-100 border-none focus:ring-2 focus:ring-orange-400 focus:outline-none text-gray-700 placeholder-gray-400" />
                    <button type="button" id="reg-toggle-password" class="absolute right-3 inset-y-0 flex items-center justify-center text-gray-400 rounded-full px-2" aria-label="Tampilkan password">
                        <svg xmlns="http://www.w3.org/2000/svg" id="reg-eye-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" id="reg-eye-closed" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-5.523 0-10-5.373-10-8 0-.386.024-.766.07-1.14M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                        </svg>
                    </button>
                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="relative">
                    <input id="reg-password-confirm" name="password_confirmation" type="password" placeholder="Konfirmasi Password"
                        class="w-full mt-2 px-4 py-3 rounded-full bg-gray-100 border-none focus:ring-2 focus:ring-orange-400 focus:outline-none text-gray-700 placeholder-gray-400" />
                    <button type="button" id="reg-toggle-password-confirm" class="absolute right-3 inset-y-0 flex items-center justify-center text-gray-400 rounded-full px-2" aria-label="Tampilkan konfirmasi password">
                        <svg xmlns="http://www.w3.org/2000/svg" id="reg-confirm-eye-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" id="reg-confirm-eye-closed" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-5.523 0-10-5.373-10-8 0-.386.024-.766.07-1.14M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                        </svg>
                    </button>
                    @error('password_confirmation')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Nomor HP -->
                <div>
                    <input name="phone" type="text" placeholder="Masukkan Nomor HP" value="{{ old('phone') }}"
                        class="w-full mb-1 px-4 py-3 rounded-full bg-gray-100 border-none focus:ring-2 focus:ring-orange-400 focus:outline-none text-gray-700 placeholder-gray-400" />
                    @error('phone')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol -->
                <div>
                    <button type="submit"
                        class="w-full py-3 bg-orange-500 text-white font-medium text-lg rounded-xl hover:bg-orange-600 transition duration-200">
                        Let’s go!!
                    </button>
                </div>

                <div class="my-4 flex items-center">
                <div class="flex-1 h-px bg-gray-200"></div>
                <div class="mx-3 text-xs text-gray-400">atau</div>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

                <!-- Social signup buttons -->
            <div class="space-y-3">
                <a href="{{ url('/auth/social/redirect/google') }}" class="flex items-center justify-center space-x-3 w-full py-2 rounded-xl border border-gray-200 hover:shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M533.5 278.4c0-17.8-1.6-35-4.7-51.6H272v97.6h147.4c-6.3 34-25.3 62.8-54 82v67h87.1c51-47 80-116.2 80-195z" fill="#4285F4"/>
                        <path d="M272 544.3c73.6 0 135.4-24.5 180.6-66.6l-87.1-67c-24.2 16.2-55.2 25.8-93.5 25.8-71.8 0-132.6-48.4-154.4-113.4h-91.6v71.2C86.9 488 170.1 544.3 272 544.3z" fill="#34A853"/>
                        <path d="M117.6 323.1c-10.9-32.9-10.9-68.4 0-101.3V150.6h-91.6C6.4 198.6 0 235.9 0 272.9s6.4 74.3 26 122.3l91.6-71.2z" fill="#FBBC05"/>
                        <path d="M272 107.7c39.8 0 75.6 13.7 103.8 40.7l77.8-77.8C404.9 22.1 343.1 0 272 0 170.1 0 86.9 56.3 26 150.6l91.6 71.2C139.4 156 200.2 107.7 272 107.7z" fill="#EA4335"/>
                    </svg>
                    <span class="text-sm font-medium">Daftar dengan Google</span>
                </a>

                <a href="{{ url('/auth/social/redirect/facebook') }}" class="flex items-center justify-center space-x-3 w-full py-2 rounded-xl border border-gray-200 hover:shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="#1877F2">
                        <path d="M22.675 0H1.325C.593 0 0 .593 0 1.326v21.348C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.658-4.788 1.325 0 2.463.099 2.794.143v3.24l-1.918.001c-1.504 0-1.796.715-1.796 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116C23.407 24 24 23.407 24 22.674V1.326C24 .593 23.407 0 22.675 0z"/>
                    </svg>
                    <span class="text-sm font-medium">Daftar dengan Facebook</span>
                </a>
            </div>
            </form>

            <script>
            (function(){
                // Toggle password visibility for register
                const pw = document.getElementById('reg-password');
                const btn = document.getElementById('reg-toggle-password');
                const eyeOpen = document.getElementById('reg-eye-open');
                const eyeClosed = document.getElementById('reg-eye-closed');
                if(btn && pw){ btn.addEventListener('click', ()=>{
                    try{ if(pw.type === 'password'){ pw.type='text'; eyeOpen.classList.add('hidden'); eyeClosed.classList.remove('hidden'); } else { pw.type='password'; eyeOpen.classList.remove('hidden'); eyeClosed.classList.add('hidden'); } }catch(e){}
                }); }

                const pwc = document.getElementById('reg-password-confirm');
                const btnc = document.getElementById('reg-toggle-password-confirm');
                const eyeOpenC = document.getElementById('reg-confirm-eye-open');
                const eyeClosedC = document.getElementById('reg-confirm-eye-closed');
                if(btnc && pwc){ btnc.addEventListener('click', ()=>{
                    try{ if(pwc.type === 'password'){ pwc.type='text'; eyeOpenC.classList.add('hidden'); eyeClosedC.classList.remove('hidden'); } else { pwc.type='password'; eyeOpenC.classList.remove('hidden'); eyeClosedC.classList.add('hidden'); } }catch(e){}
                }); }

                // Ensure loading overlay shows and disable submit
                const form = document.querySelector('form[data-loading-text]');
                if(form){
                    form.addEventListener('submit', function(){
                        const msg = form.dataset.loadingText || 'Memproses...';
                        try{ if(window.showLoading) window.showLoading(msg); }catch(er){}
                        const btn = form.querySelector('button[type="submit"]');
                        if(btn){ btn.disabled = true; btn.classList.add('opacity-60','cursor-not-allowed'); }
                    });
                }
            })();
            </script>

            <!-- Link bawah -->
            <p class="text-center text-gray-800 mt-4 text-sm">
                Sudah Punya Akun? <a href="{{ route('login') }}" class="text-white font-medium hover:underline">Klik ini!!</a>
            </p>
        </div>
    </div>
</div>
@endsection
