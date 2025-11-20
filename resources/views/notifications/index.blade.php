@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-5 pb-24">
    <h1 class="text-xl font-bold mb-4">Notifikasi</h1>

    @if($notifications->isEmpty())
        <div class="text-gray-600">Belum ada notifikasi.</div>
    @else
        <ul class="space-y-3">
            @foreach($notifications as $note)
                <li class="bg-white p-3 rounded-lg shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-sm text-gray-800">{!! $note->data['message'] ?? ($note->data['title'] ?? 'Notifikasi') !!}</div>
                        <div class="text-xs text-gray-400">{{ optional($note->created_at)->diffForHumans() }}</div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

</div>
    {{-- Include bottom navigation like other pages --}}
    @include('partials.bottom_nav')

@endsection
