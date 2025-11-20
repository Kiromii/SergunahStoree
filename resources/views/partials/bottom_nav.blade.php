<nav class="fixed inset-x-0 bottom-0 z-50 bg-white border-t border-gray-200">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-around items-center h-16 px-4 sm:px-6">
            <a href="{{ route('berandasesudahlogin.beranda') }}" data-nav="home" data-loading data-loading-text="Memuat beranda..." class="flex flex-col items-center text-xs text-gray-600 {{ request()->routeIs('beranda.guest','berandasesudahlogin.beranda') ? 'text-orange-500' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.5L12 4l9 5.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V9.5z" />
                </svg>
                Beranda
            </a>
            <a href="#" data-nav="live" data-loading="false" class="flex flex-col items-center text-xs text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m4-4H8" />
                </svg>
                Live
            </a>

            @php
                $notifCount = 0;
                if(auth()->check()){
                    try{
                        $notifCount = auth()->user()->unreadNotifications()->count();
                    }catch(Exception $e){
                        $notifCount = 0;
                    }
                }

                // compute notifications href safely (avoid RouteNotFoundException)
                $notifHref = null;
                try{
                    if(\Illuminate\Support\Facades\Route::has('notifications')){
                        $notifHref = route('notifications');
                    } else {
                        $notifHref = auth()->check() ? '#' : route('login');
                    }
                } catch(\Exception $e) {
                    $notifHref = auth()->check() ? '#' : route('login');
                }
            @endphp
            <a href="{{ $notifHref }}" data-nav="notifications" @if($notifHref !== '#') data-loading data-loading-text="Memuat notifikasi..." @else data-loading="false" @endif class="flex flex-col items-center text-xs text-gray-600 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z" />
                </svg>
                Notifikasi
                @if($notifCount > 0)
                    <span class="absolute -top-2 right-0 bg-red-500 text-white text-xs rounded-full px-1">{{ $notifCount }}</span>
                @endif
            </a>

            <a href="{{ route('profile.show') }}" data-nav="profile" data-loading data-loading-text="Memuat profil..." class="flex flex-col items-center text-xs text-gray-600 {{ request()->routeIs('profile.show') ? 'text-orange-500' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.627 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Saya
            </a>
        </div>
    </div>
</nav>

<script>
    (function(){
        try{
            const navRoot = document.querySelector('nav.fixed.inset-x-0');
            if(!navRoot) return;

            const items = Array.from(navRoot.querySelectorAll('[data-nav]'));

            function setActive(key){
                items.forEach(a => {
                    const k = a.getAttribute('data-nav');
                    if(k === key){
                        a.classList.add('text-orange-500');
                        a.classList.remove('text-gray-600');
                        a.setAttribute('aria-current', 'page');
                    } else {
                        a.classList.remove('text-orange-500');
                        a.classList.add('text-gray-600');
                        a.removeAttribute('aria-current');
                    }
                });
            }

            // restore from server-side active classes first
            const serverActive = items.find(a => a.classList.contains('text-orange-500'));
            if(serverActive){
                const key = serverActive.getAttribute('data-nav');
                if(key) localStorage.setItem('bottomNavActive', key);
            }

            // apply persisted active if none server-side
            const persisted = localStorage.getItem('bottomNavActive');
            if(persisted && !serverActive){
                setActive(persisted);
            }

            // click handlers
            items.forEach(a => {
                a.addEventListener('click', function(e){
                    const key = this.getAttribute('data-nav');
                    if(key) localStorage.setItem('bottomNavActive', key);
                    // if the link is a hash or '#', prevent navigation but still set active
                    const href = this.getAttribute('href') || '';
                    if(href === '#' || href.trim() === ''){
                        e.preventDefault();
                        setActive(key);
                    }
                    else {
                        // For real navigation links, show global loading overlay unless explicitly opted out
                        try{
                            const optOut = this.getAttribute('data-loading');
                            if(optOut !== 'false'){
                                const msg = this.getAttribute('data-loading-text') || 'Memuat...';
                                if(window && typeof window.showLoading === 'function'){
                                    window.showLoading(msg);
                                }
                            }
                        }catch(err){ /* ignore */ }
                    }
                    // otherwise, let the link navigate; active will be applied on next page load via server or persisted key
                });
            });
        }catch(e){ console && console.warn && console.warn('bottom nav script error', e); }
    })();
</script>
