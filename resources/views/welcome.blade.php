<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>大喜利パーク</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/css/splide.min.css">
        <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/js/splide.min.js"></script>
        @vite(['resources/css/app.css','resources/js/app.js','resources/css/slider.css','resources/js/welcome_page.js','resources/js/slider.js'])
    </head>
    <body class="flex flex-col min-h-screen bg-gray-100 text-gray-900 font-sans">
    
    @include('layouts.navigation')

    @if (session('success'))
    <div class="bg-green-200 text-green-800 p-3 rounded text-center">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 text-center">
        {{ session('error') }}
    </div>
    @endif
    
    <main class="flex-grow bg-red-100">
        <div class="max-w-4xl mx-auto p-2  space-y-8">
            <!-- Chat feature bubbles -->
            <x-odai-slider />
            <x-vote-slider />
            <x-results-slider />
            

        </div>

    </main>
    <footer class="bg-gray-900 text-white text-center p-4">
        <p>© {!! date('Y') !!} 大喜利パーク</p>
    </footer>
    </body>
</html>