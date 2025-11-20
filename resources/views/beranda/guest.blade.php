<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sergunah - Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Simplified header (site title only). Main navigation moved to floating top bar -->
    <header class="bg-white px-5 py-3 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h1 class="text-2xl font-bold">
                <a href="{{ route('landing.page') }}" class="flex items-center">
                    <span class="text-gray-800">Ser</span><span class="text-orange-500">gunah</span>
                </a>
            </h1>
            <div class="text-sm text-gray-600">
                <a href="/register" class="hover:text-orange-500">register</a> /
                <a href="/login" class="hover:text-orange-500">login</a>
            </div>
        </div>
    </header>

    <!-- Floating top bar moved to guest sections partial -->




        @include('beranda.guest_sections_partial')


</main>

    {{-- Include chatbox on guest beranda (layouts.app includes this for other pages) --}}
    @include('partials.chatbox')

</body>
</html>
