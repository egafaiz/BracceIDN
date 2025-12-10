@extends('layout.app')

@section('title', 'Get the App')

@section('content')
<div class="min-h-screen flex items-center bg-gray-900 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-bracce-gold opacity-10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-bracce-brown opacity-20 rounded-full blur-3xl transform -translate-x-1/2 translate-y-1/2"></div>

    <div class="max-w-screen-xl mx-auto px-4 w-full flex flex-col md:flex-row items-center justify-between z-10 py-20">

        <div class="md:w-1/2 mb-10 md:mb-0 text-center md:text-left">
            <h1 class="text-5xl font-bold mb-6 leading-tight">
                {{ app()->getLocale() == 'en' ? 'Coffee in Your Pocket.' : 'Kopi dalam Saku Anda.' }}
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                {{ app()->getLocale() == 'en'
                   ? 'Skip the queue. Order ahead. Earn loyalty points with every sip. Download the Bracce app now.'
                   : 'Tanpa antri. Pesan lebih awal. Dapatkan poin loyalitas di setiap tegukan. Unduh aplikasi Bracce sekarang.' }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <button class="flex items-center bg-white text-black px-6 py-3 rounded-xl hover:bg-gray-200 transition">
                    <svg class="w-8 h-8 mr-3" viewBox="0 0 384 512" fill="currentColor"><path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 39.3 14.4 81.2c12.8 36.7 46.9 104.9 84.7 104.9 26 0 52.2-22.1 71.3-22.1 19.3 0 46.9 22.1 72.3 22.1 29.4 0 59-53 78.4-89.8 17-30.8 24.2-56.9 24.5-57.5-68.8-26.6-80.4-106.3-30.9-143.6zM266.3 75.8c-18.1-23.7-42.3-43.3-79.6-43.3-5.2 30.5 19.3 64.2 40.5 86.8 18.2 19.4 46.9 36.9 76.8 32.7 2.1-31.2-18-58.4-37.7-76.2z"/>
                    </svg>
                    <div class="text-left">
                        <div class="text-xs">Download on the</div>
                        <div class="text-lg font-bold font-sans">App Store</div>
                    </div>
                </button>

                <button class="flex items-center bg-transparent border border-gray-600 text-white px-6 py-3 rounded-xl hover:bg-gray-800 transition">
                    <svg class="w-8 h-8 mr-3" viewBox="0 0 512 512" fill="currentColor"><path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1zM47 0C34 6.8 25.3 19.2 25.3 35.3v441.3c0 16.1 8.7 28.5 21.7 35.3l256.6-256L47 0zm425.2 225.6l-58.9-34.1-65.7 64.5 65.7 64.5 60.1-34.1c18-14.3 18-46.5-1.2-60.8zM104.6 499l280.8-161.2-60.1-60.1L104.6 499z"/>
                    </svg>
                    <div class="text-left">
                        <div class="text-xs">Get it on</div>
                        <div class="text-lg font-bold font-sans">Google Play</div>
                    </div>
                </button>
            </div>
        </div>

        <div class="md:w-1/2 flex justify-center">
            <div class="relative w-72 h-[550px] bg-black rounded-[3rem] border-8 border-gray-800 shadow-2xl overflow-hidden">
                <div class="w-full h-full bg-bracce-cream pt-10 px-4">
                    <div class="text-center font-bold text-2xl text-bracce-brown mb-4">Bracce.</div>
                    <div class="bg-white p-4 rounded-xl shadow-md mb-4 flex items-center gap-3">
                        <div class="w-12 h-12 bg-gray-200 rounded-full"></div>
                        <div>
                            <div class="h-2 w-24 bg-gray-200 rounded mb-2"></div>
                            <div class="h-2 w-16 bg-gray-200 rounded"></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="h-32 bg-bracce-brown rounded-xl"></div>
                        <div class="h-32 bg-bracce-gold rounded-xl"></div>
                        <div class="h-32 bg-gray-300 rounded-xl"></div>
                        <div class="h-32 bg-gray-300 rounded-xl"></div>
                    </div>
                </div>
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-32 h-6 bg-gray-800 rounded-b-xl"></div>
            </div>
        </div>
    </div>
</div>
@endsection
