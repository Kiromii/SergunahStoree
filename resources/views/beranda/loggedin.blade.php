<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sergunah - Beranda (Sudah Login)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Header (logged-in) -->
    <header class="bg-white px-5 py-3 shadow-sm">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">
                <a href="{{ route('landing.page') }}" class="flex items-center">
                    <span class="text-gray-800">Ser</span><span class="text-orange-500">gunah</span>
                </a>
            </h1>

            <div class="flex items-center space-x-4">
                <!-- Profile shortcut (kept simple) -->
                <a href="{{ route('profile.show') }}" class="text-gray-700 hover:text-orange-500 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.627 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Search bar (kept below header) -->
        <div class="mt-3">
            <div class="flex items-center bg-gray-100 rounded-full p-2 shadow-inner">
                <input type="text" placeholder="Cari Barang Kebutuhanmu..."
                    class="flex-1 bg-transparent outline-none text-sm px-2 placeholder-gray-400">
                <button class="text-gray-500 mx-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m0-7L3 9m9 5l9-5" />
                    </svg>
                </button>
                <button class="bg-orange-500 text-white px-4 py-1.5 rounded-full font-semibold text-sm hover:bg-orange-600 transition">
                    Cari
                </button>
            </div>
        </div>
    </header>
    <!-- Main: reuse guest layout sections but for logged-in user -->
    <main class="px-5 mt-5">
        

        <!-- Then reuse the same component sections from guest -->
        @include('beranda.guest_sections_partial')

    </main>

    <script>
        (function () {
            // Poll endpoint to update cart badge every 5 seconds
            const url = '/cart/count';
            const badgeId = 'cart-badge';
            const linkId = 'cart-link';

            async function updateCartBadge() {
                try {
                    const res = await fetch(url, { credentials: 'same-origin' });
                    if (!res.ok) return;
                    const data = await res.json();
                    const count = parseInt(data.count) || 0;
                    let badge = document.getElementById(badgeId);
                    const link = document.getElementById(linkId);
                    if (!badge && link) {
                        badge = document.createElement('span');
                        badge.id = badgeId;
                        badge.className = 'absolute -top-1 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-500 rounded-full';
                        link.appendChild(badge);
                    }
                    if (badge) {
                        if (count > 0) {
                            badge.style.display = '';
                            badge.textContent = count;
                        } else {
                            badge.style.display = 'none';
                            badge.textContent = '';
                        }
                    }
                } catch (err) {
                    // silent
                }
            }

            // initial update and interval
            updateCartBadge();
            setInterval(updateCartBadge, 5000);
        })();
    </script>

    {{-- Chatbox for logged-in beranda --}}
    @include('partials.chatbox')

</body>
</html>
