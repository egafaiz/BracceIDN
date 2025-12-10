<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bracce Coffee</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        'bracce-gold': '#BFA05A',
                        'bracce-dark': '#1F1F1F',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-bracce-dark font-sans antialiased">

    <nav class="fixed w-full z-50 top-0 start-0 bg-white/95 backdrop-blur-md py-4 shadow-sm">
        <div class="max-w-screen-xl mx-auto px-6 md:px-12 flex flex-wrap items-center justify-between">

            <a href="{{ route('home') }}" class="flex items-center">
                <span class="text-3xl tracking-[0.2em] font-light text-bracce-gold border-l-2 border-bracce-gold pl-2">
                    BRACCE
                </span>
            </a>

            <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 gap-10">
                <a href="{{ route('home') }}" class="text-base hover:text-bracce-gold transition {{ request()->routeIs('home') ? 'text-bracce-gold font-medium' : 'text-gray-600' }}">Home</a>
                <a href="{{ route('about') }}" class="text-base hover:text-bracce-gold transition {{ request()->routeIs('about') ? 'text-bracce-gold font-medium' : 'text-gray-600' }}">About</a>
                <a href="{{ route('menu') }}" class="text-base hover:text-bracce-gold transition {{ request()->routeIs('menu') ? 'text-bracce-gold font-medium' : 'text-gray-600' }}">Menu</a>
                <a href="{{ route('store') }}" class="text-base hover:text-bracce-gold transition {{ request()->routeIs('store') ? 'text-bracce-gold font-medium' : 'text-gray-600' }}">Store</a>
            </div>

            <div class="flex items-center gap-4">

                <a href="{{ route('download') }}" class="hidden md:inline-block border border-black text-black px-6 py-2.5 rounded-full hover:bg-black hover:text-white transition text-sm font-medium">
                    Download App
                </a>

                <div class="flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-bracce-gold' : 'text-gray-400' }}">EN</a>
                    <span class="text-gray-300 font-light">|</span>
                    <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'text-bracce-dark' : 'text-gray-400' }}">ID</a>
                </div>

                <button id="mobile-menu-btn" class="md:hidden p-2 text-bracce-dark focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-white border-t border-gray-100 shadow-lg">
            <div class="flex flex-col p-6 space-y-4 text-center font-medium">
                <a href="{{ route('home') }}" class="block py-2 hover:text-bracce-gold">Home</a>
                <a href="{{ route('about') }}" class="block py-2 hover:text-bracce-gold">About</a>
                <a href="{{ route('menu') }}" class="block py-2 hover:text-bracce-gold">Menu</a>
                <a href="{{ route('store') }}" class="block py-2 hover:text-bracce-gold">Store</a>
                <a href="{{ route('download') }}" class="block py-2 text-bracce-gold border border-bracce-gold rounded-full mt-2">Download App</a>
            </div>
        </div>
    </nav>

    <main class="pt-32 min-h-screen">
        @yield('content')
    </main>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
