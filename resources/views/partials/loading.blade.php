<div id="global-loading-overlay" class="fixed inset-0 z-[9999] pointer-events-auto hidden flex items-center justify-center bg-black/40 backdrop-blur-sm" aria-hidden="true">
    <div class="flex flex-col items-center gap-3">
        <div class="w-14 h-14 rounded-full bg-white/90 flex items-center justify-center shadow-lg">
            <svg class="animate-spin h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        </div>
        <div id="global-loading-text" class="text-sm text-white">Memuat...</div>
    </div>
</div>

<script>
// Global loading helpers — show/hide overlay and auto-bind to forms and clickable elements
(function(){
    const overlay = document.getElementById('global-loading-overlay');
    const textEl = document.getElementById('global-loading-text');
    if(!overlay) return;

    let counter = 0;

    window.showLoading = function(message){
        try{ if(message) textEl.textContent = message; else textEl.textContent = 'Memuat...'; }catch(e){}
        counter = Math.max(0, counter) + 1;
        // ensure visible and on top
        try{ overlay.style.zIndex = '9999'; overlay.style.display = 'flex'; overlay.removeAttribute('aria-hidden'); }catch(e){}
        overlay.classList.remove('hidden');
        // small fade-in
        overlay.style.opacity = 0;
        requestAnimationFrame(()=>{ overlay.style.transition = 'opacity 180ms ease'; overlay.style.opacity = 1; });
    };

    window.hideLoading = function(force){
        counter = Math.max(0, counter - 1);
        if(force) counter = 0;
        if(counter > 0) return;
        overlay.style.opacity = 0;
        setTimeout(()=>{ overlay.classList.add('hidden'); overlay.style.transition = ''; try{ overlay.style.display = 'none'; overlay.setAttribute('aria-hidden','true'); }catch(e){} }, 200);
    };

    // Auto-bind forms: show loading on submit
    document.addEventListener('submit', function(e){
        const form = e.target;
        if(!(form instanceof HTMLFormElement)) return;
        // don't show for forms that opt-out via data-loading="false"
        if(form.dataset.loading === 'false') return;
        // show default message or custom via data-loading-text
        const msg = form.dataset.loadingText || 'Memproses...';
        showLoading(msg);
        // hide will be triggered by navigation or returned JS; for AJAX you should call hideLoading()
    }, true);

    // Click binding for links/buttons with data-loading
    document.addEventListener('click', function(e){
        const el = e.target.closest && e.target.closest('[data-loading]');
        if(!el) return;
        const val = el.getAttribute('data-loading');
        // allow data-loading="false" to skip
        if(val === 'false') return;
        const msg = el.getAttribute('data-loading-text') || 'Memuat...';
        // For elements that are links, forms will navigate away — show overlay
        showLoading(msg);
        // if link has target=_blank we should hide again soon
        if(el.tagName === 'A' && (el.getAttribute('target') === '_blank')){
            setTimeout(()=>{ hideLoading(true); }, 800);
        }
    }, true);

    // Helpful utility: wrap fetch to optionally show loading when options.loading === true
    const _origFetch = window.fetch;
    window.fetch = function(resource, init){
        const shouldLoading = init && (init.loading === true || (init.headers && init.headers['X-Show-Loading'] === '1'));
        if(shouldLoading) showLoading();
        return _origFetch(resource, init).finally(()=>{ if(shouldLoading) hideLoading(); });
    };

    // expose small helper to attach to a button: <button onclick="showLoading('xxx')">...
})();
</script>
