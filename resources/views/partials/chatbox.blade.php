<div id="sergunah-chat" class="fixed right-4" style="bottom:calc(env(safe-area-inset-bottom, 0px) + 5.75rem); z-index:70; display:flex;">
    <!-- Floating circular button -->
    <button id="chat-toggle" aria-label="Open chat" class="w-14 h-14 bg-orange-500 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-105 transition-transform">
        <!-- chat icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v7l-4-2h-3m-7 2H5a2 2 0 01-2-2V8a2 2 0 012-2h2m4 0V3m0 5a4 4 0 11-8 0" />
        </svg>
    </button>

    <!-- Chat panel -->
    <div id="chat-panel" class="hidden w-80 sm:w-96 bg-white rounded-xl shadow-xl overflow-hidden mt-3">
        <div class="p-3 border-b flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">S</div>
                <div>
                    <div class="text-sm font-semibold">Sergunah Chat</div>
                    <div class="text-xs text-gray-500">Powered by Gemini</div>
                </div>
            </div>
            <button id="chat-close" aria-label="Close chat" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <div id="chat-messages" class="p-3 h-64 overflow-auto space-y-3 bg-gray-50">
            <!-- messages appended here -->
        </div>

        <div class="p-3 border-t bg-white">
            <form id="chat-form" class="flex items-center gap-2">
                <input id="chat-input" name="message" type="text" placeholder="Tanyakan sesuatu..." class="flex-1 border rounded-full px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-300" autocomplete="off">
                <button type="submit" class="bg-orange-500 text-white px-3 py-2 rounded-full text-sm">Kirim</button>
            </form>
        </div>
    </div>

</div>

<script>
(function(){
    // debug marker to ensure partial loaded
    try{ console && console.log && console.log('Sergunah chat partial loaded'); }catch(e){}
    const toggle = document.getElementById('chat-toggle');
    const panel = document.getElementById('chat-panel');
    const closeBtn = document.getElementById('chat-close');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const messages = document.getElementById('chat-messages');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function scrollToBottom(){ messages.scrollTop = messages.scrollHeight; }

    function showPanel(){ panel.classList.remove('hidden'); setTimeout(()=> { panel.classList.add('opacity-100'); }, 10); }
    function hidePanel(){ panel.classList.add('hidden'); }

    function appendMessage(who, text){
        const wrap = document.createElement('div');
        wrap.className = who === 'user' ? 'text-right' : 'text-left';
        const bubble = document.createElement('div');
        bubble.className = (who === 'user' ? 'inline-block bg-orange-500 text-white' : 'inline-block bg-white text-gray-800 border') + ' p-2 rounded-lg max-w-[85%] text-sm shadow-sm';
        bubble.style.wordBreak = 'break-word';
        bubble.textContent = text;
        wrap.appendChild(bubble);
        messages.appendChild(wrap);
        scrollToBottom();
        return bubble;
    }

    function appendTyping(){
        const wrap = document.createElement('div');
        wrap.className = 'text-left';
        const bubble = document.createElement('div');
        bubble.className = 'inline-block bg-white text-gray-800 border p-2 rounded-lg max-w-[85%] text-sm shadow-sm flex items-center gap-1';
        bubble.innerHTML = '<span class="typing-dot">.</span><span class="typing-dot">.</span><span class="typing-dot">.</span>';
        wrap.appendChild(bubble);
        messages.appendChild(wrap);
        scrollToBottom();
        return wrap;
    }

    function typeByLetter(targetEl, text, speed=20){
        targetEl.textContent = '';
        let i=0;
        return new Promise(resolve=>{
            const id = setInterval(()=>{
                targetEl.textContent += text.charAt(i);
                i++;
                scrollToBottom();
                if(i>=text.length){ clearInterval(id); resolve(); }
            }, speed);
        });
    }

    async function sendMessageToServer(val){
        if(!val) return;
        try{ console && console.log && console.log('Sergunah chat: sendMessageToServer ->', val); }catch(e){}
        // append user message
        appendMessage('user', val);
        input.value = '';

        // show typing indicator
        const typingNode = appendTyping();

        // send to server
        try{
            const res = await fetch('{{ route('chat.gemini') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ message: val })
            });

            // If server returned non-OK, try to extract body for clearer message
            if(!res.ok){
                let bodyText = '';
                try{ bodyText = await res.text(); }catch(e){}
                typingNode.remove();
                try{ console && console.error && console.error('Sergunah chat: server error', res.status, bodyText); }catch(e){}
                const friendly = 'Maaf, layanan chat sedang tidak tersedia (code: '+res.status+').';
                appendMessage('bot', friendly + (bodyText ? '\n'+bodyText : ''));
                return;
            }

            const data = await res.json();
            try{ console && console.log && console.log('Sergunah chat: server response', data); }catch(e){}
            // remove typing
            typingNode.remove();

            const replyText = (data && data.reply) ? data.reply : (data && data.message) ? data.message : 'Maaf, tidak ada respon.';

            // append empty bot bubble and fill with per-letter effect
            const botWrap = document.createElement('div'); botWrap.className = 'text-left';
            const botBubble = document.createElement('div');
            botBubble.className = 'inline-block bg-white text-gray-800 border p-2 rounded-lg max-w-[85%] text-sm shadow-sm';
            botBubble.style.wordBreak = 'break-word';
            botWrap.appendChild(botBubble);
            messages.appendChild(botWrap);
            scrollToBottom();

            // typing cursor effect: show small animated cursor while typing
            const cursor = document.createElement('span');
            cursor.className = 'ml-1 inline-block w-1 bg-gray-800 animate-pulse';
            botBubble.appendChild(cursor);

            await typeByLetter(botBubble, replyText, 18);
            cursor.remove();
        }catch(err){
            typingNode.remove();
            try{ console && console.error && console.error('Sergunah chat: send error', err); }catch(e){}
            const errMsg = (err && err.message) ? err.message : '';
            appendMessage('bot', 'Maaf, terjadi kesalahan saat mengirim pesan.' + (errMsg ? '\n('+errMsg+')' : ''));
        }
    }

    form.addEventListener('submit', function(e){
        e.preventDefault();
        const val = input.value.trim();
        if(!val) return;
        sendMessageToServer(val);
    });

    // quick action helper to create user-like action and/or navigate
    function handleQuickAction(action){
        if(action === 'promo'){
            // navigate to beranda with promo query
            window.location.href = '{{ route('beranda.guest') }}?section=promo';
            return;
        }
        if(action === 'new'){
            window.location.href = '{{ route('beranda.guest') }}?section=new';
            return;
        }
        if(action === 'codes'){
            // show discount codes as bot reply
            const codes = 'Kode diskon saat ini:\n- SERGUNAH10 : Diskon 10% untuk pembelian pertama\n- KIRIMGRATIS : Gratis ongkir untuk minimal Rp200.000';
            const botWrap = document.createElement('div'); botWrap.className = 'text-left';
            const botBubble = document.createElement('div');
            botBubble.className = 'inline-block bg-white text-gray-800 border p-2 rounded-lg max-w-[85%] text-sm shadow-sm whitespace-pre-line';
            botBubble.style.wordBreak = 'break-word';
            botWrap.appendChild(botBubble);
            messages.appendChild(botWrap);
            scrollToBottom();
            typeByLetter(botBubble, codes, 18);
            return;
        }
    }

    // append greeting + quick action buttons when the panel opens (only once per session)
    let greeted = false;
    function maybeGreet(){
        try{ console && console.log && console.log('Sergunah chat: maybeGreet called'); }catch(e){}
        try{
            // use sessionStorage so greeting appears once per browser session ( tab close resets )
            const flag = sessionStorage.getItem('sergunah_chat_greeted');
            try{ console && console.log && console.log('Sergunah chat: greeted flag from sessionStorage=', flag); }catch(e){}
            if(flag){ greeted = true; return; }
        }catch(e){}
        if(greeted) return;
        greeted = true;
        try{ sessionStorage.setItem('sergunah_chat_greeted', '1'); }catch(e){}

        const greetText = 'Halo! Saya Sergunah — bisa bantu cari produk, cek promo, atau dapatkan kode diskon. Mau mulai dari mana?';
        const botWrap = document.createElement('div'); botWrap.className = 'text-left';
        const botBubble = document.createElement('div');
        botBubble.className = 'inline-block bg-white text-gray-800 border p-2 rounded-lg max-w-[85%] text-sm shadow-sm';
        botBubble.style.wordBreak = 'break-word';
        botWrap.appendChild(botBubble);
        messages.appendChild(botWrap);
        scrollToBottom();

        // type greeting then show quick action buttons
        typeByLetter(botBubble, greetText, 18).then(()=>{
            const actions = document.createElement('div');
            actions.className = 'mt-2 flex gap-2 flex-wrap';
            actions.innerHTML = `
                <button class="px-3 py-1 text-xs bg-orange-100 text-orange-600 rounded-full" data-action="promo">Cek Promo</button>
                <button class="px-3 py-1 text-xs bg-gray-100 text-gray-800 rounded-full" data-action="codes">Kode Diskon</button>
                <button class="px-3 py-1 text-xs bg-gray-100 text-gray-800 rounded-full" data-action="new">Produk Terbaru</button>
            `;
            botWrap.appendChild(actions);
            actions.querySelectorAll('button').forEach(b => {
                b.addEventListener('click', function(e){
                    const a = this.getAttribute('data-action');
                    // show user-like pill
                    appendMessage('user', this.textContent);
                    handleQuickAction(a);
                });
            });
            scrollToBottom();
        });
    }

    toggle.addEventListener('click', function(){ if(panel.classList.contains('hidden')){ showPanel(); input.focus(); maybeGreet(); } else { hidePanel(); } });
    closeBtn.addEventListener('click', function(){ hidePanel(); });

    // If the panel is already visible on page load (some pages may render it open), ensure greeting runs
    try{
        if(!panel.classList.contains('hidden')){
            try{ console && console.log && console.log('Sergunah chat: panel visible on load, scheduling maybeGreet'); }catch(e){}
            setTimeout(()=>{ maybeGreet(); }, 200);
        }
    }catch(e){}

})();
</script>
