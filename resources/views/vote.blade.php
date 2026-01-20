<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>大喜利パーク</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/css/splide.min.css">
        <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/js/splide.min.js"></script>
           @vite(['resources/css/app.css','resources/js/app.js',])
    </head>
    <body class="flex flex-col min-h-screen bg-gray-100 text-gray-900 font-sans">
    
    @include('layouts.navigation')
    
    <main class="flex-grow">
        <div class="max-w-4xl mx-auto p-4  space-y-16">
            <!-- Chat feature bubbles -->
             <x-vote-page :odaiId="$odaiId" />
           

        </div>

    </main>
    <footer class="bg-gray-900 text-white text-center p-4">
        <p>© {!! date('Y') !!} 大喜利パーク</p>
    </footer>
    </body>
</html>