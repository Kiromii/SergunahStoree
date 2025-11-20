@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-4">
    <div class="flex items-center gap-3 mb-4">
        <a id="back-btn" href="{{ request()->query('return') ?? '#' }}" data-return="{{ request()->query('return') ?? '' }}">←</a>
        <h1 class="text-lg font-semibold">Alamat Saya</h1>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-50 text-green-700 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="space-y-3 mb-4">
        @forelse($addresses as $addr)
            <div class="p-3 border rounded">
                <div class="font-semibold">{{ $addr['name'] }} <span class="text-xs text-gray-500">({{ $addr['phone'] }})</span></div>
                <div class="text-sm text-gray-600 mt-1">{{ $addr['line'] }}</div>
            </div>
        @empty
            <div class="p-4 bg-white rounded shadow text-center text-gray-500">Belum ada alamat tersimpan.</div>
        @endforelse
    </div>

    <div class="bg-white p-4 rounded shadow">
        <div class="font-semibold mb-2">Tambah alamat baru</div>
        <form method="POST" action="{{ route('profile.addresses.store') }}">
            @csrf
            <input type="hidden" name="return" value="{{ request()->query('return') ?? '' }}" />
            <div class="mb-2">
                <label class="text-sm">Nama</label>
                <input name="name" class="w-full p-2 border rounded" required />
            </div>
            <div class="mb-2">
                <label class="text-sm">Telepon</label>
                <input name="phone" class="w-full p-2 border rounded" required />
            </div>
            <div class="mb-2">
                <label class="text-sm">Alamat</label>
                <textarea name="line" class="w-full p-2 border rounded" rows="3" required></textarea>
            </div>
            <div class="text-right">
                <button class="bg-orange-500 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    (function(){
        function ready(fn){ if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
        ready(function(){
            const backBtn = document.getElementById('back-btn');
            if (!backBtn) return;
            backBtn.addEventListener('click', function(e){
                const ret = this.getAttribute('data-return');
                if (!ret || ret === '' || ret === window.location.href) {
                    e.preventDefault();
                    // use history.back as a graceful fallback
                    if (window.history && window.history.length > 1) {
                        window.history.back();
                    } else {
                        // if no history, go to homepage as last resort
                        window.location.href = '{{ url('/') }}';
                    }
                }
                // otherwise allow default navigation to provided return URL
            });
        });
    })();
</script>
@endpush
