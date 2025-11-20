<div>
    <!-- Mobile topbar with hamburger -->
    <div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-black text-white flex items-center justify-between px-4 py-3">
        <div class="flex items-center gap-3">
            <div class="text-yellow-400 font-bold text-lg">Sergunah</div>
        </div>
        <button id="admin-hamburger" aria-label="Open menu" class="p-2 rounded bg-yellow-400 text-black">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- Off-canvas panel for mobile -->
    <div id="admin-offcanvas" class="fixed inset-0 z-60 hidden">
        <div id="admin-offcanvas-backdrop" class="absolute inset-0 bg-black/50"></div>
        <aside class="absolute left-0 top-0 h-full w-64 bg-black text-white flex flex-col py-6 px-4 shadow-xl transform -translate-x-0">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-yellow-400">Sergunah</h1>
                <button id="admin-offcanvas-close" class="text-white p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="flex flex-col space-y-4">
        @php
            $dashboardActive = request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
            $productsActive = request()->routeIs('admin.products.*') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
            $usersRoute = request()->routeIs('admin.users.*');
            $roleQuery = request()->query('role');
            $customerActive = ($usersRoute && $roleQuery === 'Customer') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
            $adminActive = ($usersRoute && $roleQuery === 'Admin') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
            $settingsActive = request()->routeIs('admin.settings.*') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
        @endphp

        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 {{ $dashboardActive }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z" />
            </svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 {{ $productsActive }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
            </svg>
            <span>Produk</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'Customer']) }}" class="flex items-center space-x-3 {{ $customerActive }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <span>Customer</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'Admin']) }}" class="flex items-center space-x-3 {{ $adminActive }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            <span>Admin</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 {{ $settingsActive }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3" />
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06A2 2 0 0 1 2.28 18.7l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 0 1 5.7 2.28l.06.06a1.65 1.65 0 0 0 1.82.33H8a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09c.22.9.64 1.05 1 1.51h.42c.7.36 1.3.98 1.51 1.82l.06.06A2 2 0 0 1 19.4 6.3l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.1.36.44.7 1 1.51V9z" />
            </svg>
            <span>Settings</span>
        </a>
    </nav>

            <a href="/login" class="mt-auto pt-5 border-t border-gray-700">
                <button class="flex items-center space-x-3 text-red-500 hover:text-red-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 17l5-5-5-5" />
                <path d="M15 12H3" />
                <path d="M21 3v18" />
            </svg>
            <span>Logout</span>
                </button>
            </a>
        </nav>
        </aside>
    </div>

    <!-- Desktop persistent sidebar -->
    <aside class="hidden md:flex w-64 bg-black text-white flex-col py-6 px-4 shadow-xl md:h-screen md:sticky md:top-0 md:overflow-y-auto">
        <h1 class="text-2xl font-bold text-yellow-400 mb-8">Sergunah</h1>
        <nav class="flex flex-col space-y-4">
            @php
                $dashboardActive = request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
                $productsActive = request()->routeIs('admin.products.*') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
                $usersRoute = request()->routeIs('admin.users.*');
                $roleQuery = request()->query('role');
                $customerActive = ($usersRoute && $roleQuery === 'Customer') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
                $adminActive = ($usersRoute && $roleQuery === 'Admin') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
                $settingsActive = request()->routeIs('admin.settings.*') ? 'bg-yellow-400 text-black font-semibold py-2 px-3 rounded-lg' : 'hover:text-yellow-400';
            @endphp

            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 {{ $dashboardActive }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z" />
                </svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 {{ $productsActive }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                <span>Produk</span>
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'Customer']) }}" class="flex items-center space-x-3 {{ $customerActive }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <span>Customer</span>
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'Admin']) }}" class="flex items-center space-x-3 {{ $adminActive }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>Admin</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 {{ $settingsActive }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06A2 2 0 0 1 2.28 18.7l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 0 1 5.7 2.28l.06.06a1.65 1.65 0 0 0 1.82.33H8a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09c.22.9.64 1.05 1 1.51h.42c.7.36 1.3.98 1.51 1.82l.06.06A2 2 0 0 1 19.4 6.3l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.1.36.44.7 1 1.51V9z" />
                </svg>
                <span>Settings</span>
            </a>

            <a href="/login" class="mt-auto pt-5 border-t border-gray-700">
                <button class="flex items-center space-x-3 text-red-500 hover:text-red-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 17l5-5-5-5" />
                        <path d="M15 12H3" />
                        <path d="M21 3v18" />
                    </svg>
                    <span>Logout</span>
                </button>
            </a>
        </nav>
    </aside>
</div>

<script>
(() => {
    const btn = document.getElementById('admin-hamburger');
    const off = document.getElementById('admin-offcanvas');
    const closeBtn = document.getElementById('admin-offcanvas-close');
    const backdrop = document.getElementById('admin-offcanvas-backdrop');
    function open(){ if(!off) return; off.classList.remove('hidden'); document.body.style.overflow='hidden'; }
    function close(){ if(!off) return; off.classList.add('hidden'); document.body.style.overflow=''; }
    if(btn){ btn.addEventListener('click', open); }
    if(closeBtn){ closeBtn.addEventListener('click', close); }
    if(backdrop){ backdrop.addEventListener('click', close); }
    document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') close(); });
})();
</script>
