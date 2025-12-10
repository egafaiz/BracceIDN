@extends('layout.app')

@section('title', 'Store Location')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* 1. HAPUS TEXT OUTLINE -> Ganti jadi style standar */
    /* Kita tidak butuh CSS text-stroke lagi karena kita pakai text-black bawaan Tailwind */

    /* 2. Z-Index Fix untuk Map */
    .leaflet-pane { z-index: 10 !important; }
    .leaflet-top, .leaflet-bottom { z-index: 20 !important; }

    /* 3. Animasi Slider */
    .fade-anim { animation: fadeEffect 0.5s; }
    @keyframes fadeEffect { from {opacity: 0.4;} to {opacity: 1;} }
</style>

<div class="min-h-screen py-10 bg-white dark:bg-bracce-dark transition-colors duration-300">
    <div class="max-w-screen-xl mx-auto px-6 md:px-12">

        <div class="text-center mb-16 mt-10">
            <h1 class="text-5xl md:text-8xl font-bold text-black dark:text-white uppercase tracking-[0.2em] leading-none mb-4">
                OUR STORE
            </h1>

            <div class="w-16 h-1 bg-bracce-gold mx-auto rounded-full mb-6"></div>

            <p class="text-gray-500 dark:text-gray-400 text-sm md:text-base font-light tracking-widest uppercase">
                {{ app()->getLocale() == 'en' ? 'Visit our sanctuary' : 'Kunjungi tempat kami' }}
            </p>
        </div>

        <div class="max-w-screen-lg mx-auto mb-20 relative group">
            <div class="flex items-center justify-center gap-4 md:gap-10">

                <button onclick="changeImage(-1)" class="hidden md:block p-4 rounded-full border border-gray-300 hover:bg-black hover:text-white hover:border-black transition duration-300 z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </button>

                <div class="relative w-full md:w-[900px] h-[400px] md:h-[600px] rounded-[3rem] overflow-hidden shadow-2xl bg-gray-200 border border-gray-100 dark:border-gray-700">
                    <img id="slider-img"
                         src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1000&auto=format&fit=crop"
                         alt="Bracce Interior"
                         class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">

                    <div class="absolute bottom-8 right-8 bg-white/90 backdrop-blur-sm px-6 py-2 rounded-full shadow-lg z-20">
                        <span id="slider-caption" class="text-black font-bold tracking-widest text-sm">MAIN AREA</span>
                    </div>

                    <div class="absolute inset-0 flex justify-between items-center px-4 md:hidden pointer-events-none z-10">
                        <button onclick="changeImage(-1)" class="pointer-events-auto p-2 bg-white/50 rounded-full text-black hover:bg-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                        </button>
                        <button onclick="changeImage(1)" class="pointer-events-auto p-2 bg-white/50 rounded-full text-black hover:bg-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </button>
                    </div>
                </div>

                <button onclick="changeImage(1)" class="hidden md:block p-4 rounded-full border border-gray-300 hover:bg-black hover:text-white hover:border-black transition duration-300 z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>

            <div class="text-right mt-6 max-w-screen-lg mx-auto hidden md:block px-6">
                <a href="{{ route('about') }}" class="text-sm font-medium hover:text-bracce-gold transition">About Us →</a>
            </div>
        </div>

        <div class="max-w-screen-lg mx-auto mb-20">
            <div class="bg-white p-4 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                <div id="map" class="h-[400px] w-full rounded-2xl z-0"></div>
                <div class="mt-6 flex flex-col md:flex-row justify-between items-center px-4 pb-2">
                    <div class="text-center md:text-left mb-4 md:mb-0">
                        <h3 class="font-bold text-xl text-bracce-dark dark:text-bracce-gold">Bracce Coffee</h3>
                        <p class="text-gray-500 text-sm">Jl. Pelita, Mabuun, Kalimantan Selatan</p>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=-2.170721002842366,115.42335165214897" target="_blank" class="bg-black text-white px-8 py-3 rounded-full hover:bg-bracce-gold transition duration-300 font-medium text-sm">
                        Open in Google Maps
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // --- SLIDER LOGIC ---
    const storeImages = [
        { src: "https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1000", caption: "MAIN AREA" },
        { src: "https://images.unsplash.com/photo-1521017432531-fbd92d768814?q=80&w=1000", caption: "COZY CORNER" },
        { src: "https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=1000", caption: "BARISTA BAR" },
        { src: "https://images.unsplash.com/photo-1559925393-8be0ec4767c8?q=80&w=1000", caption: "OUTDOOR" }
    ];

    let currentIndex = 0;
    const imgElement = document.getElementById('slider-img');
    const captionElement = document.getElementById('slider-caption');

    function changeImage(direction) {
        currentIndex += direction;
        if (currentIndex >= storeImages.length) currentIndex = 0;
        else if (currentIndex < 0) currentIndex = storeImages.length - 1;

        imgElement.classList.remove('fade-anim');
        void imgElement.offsetWidth;
        imgElement.classList.add('fade-anim');

        imgElement.src = storeImages[currentIndex].src;
        captionElement.innerText = storeImages[currentIndex].caption;
    }

    // --- MAP LOGIC ---
    var latitude = -2.170721002842366;
    var longitude = 115.42335165214897;
    var map = L.map('map', { scrollWheelZoom: false }).setView([latitude, longitude], 17);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    L.marker([latitude, longitude]).addTo(map)
        .bindPopup('<div class="text-center p-1"><b>Bracce.</b><br>Jl. Pelita, Mabuun</div>')
        .openPopup();
</script>
@endsection
