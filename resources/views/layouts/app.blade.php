<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('SERGUNAH', 'SERGUNAH') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logotitle.png') }}">
    <link rel="alternate icon" type="image/svg+xml" href="{{ asset('img/logo.svg') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="antialiased">
    @yield('content')
    {{-- Loading overlay (global) --}}
    @include('partials.loading')

    {{-- Chatbox is intentionally not included globally. Include it only on beranda and profile views. --}}
</body>
</html>
