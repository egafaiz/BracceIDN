@extends('layout.app')

@section('title', 'Menu')

@section('content')
<style>
    /* Utility untuk menyembunyikan scrollbar tapi tetap bisa discroll */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="min-h-screen py-10 bg-white dark:bg-bracce-dark transition-colors duration-300">
    <div class="max-w-screen-xl mx-auto px-6 md:px-12">

        <div class="text-center mb-16 mt-6">
            <h1 class="text-6xl md:text-8xl font-black text-black dark:text-white tracking-tighter uppercase mb-4 font-sans leading-none">
                OUR MENU
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-lg max-w-2xl mx-auto">
                {{ app()->getLocale() == 'en'
                   ? 'Curated selection of fine beans and delightful pastries.'
                   : 'Pilihan biji kopi terbaik dan pastry yang menggugah selera.' }}
            </p>
        </div>

        <div class="flex flex-col md:flex-row gap-8 md:gap-12 relative">

            <aside class="w-full md:w-1/4 flex-shrink-0">
                <div class="sticky top-24">
                    <h3 class="text-lg font-bold text-black dark:text-white mb-4 uppercase tracking-wider border-b border-gray-200 dark:border-gray-700 pb-2">
                        Categories
                    </h3>

                    <div class="flex flex-row md:flex-col gap-2 md:gap-1 no-scrollbar pb-4 md:pb-0
                                overflow-x-auto md:overflow-y-auto md:max-h-[70vh]">

                        <a href="{{ route('menu') }}"
                           class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-300 flex justify-between items-center group whitespace-nowrap flex-shrink-0
                           {{ !request('category')
                              ? 'bg-black text-white dark:bg-bracce-gold dark:text-bracce-dark shadow-md'
                              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                            <span>All Menu</span>
                            @if(!request('category'))
                                <span class="hidden md:block">●</span>
                            @endif
                        </a>

                        @php
                            $categories = \App\Models\Menu::select('category')->distinct()->orderBy('category')->pluck('category');
                        @endphp

                        @foreach($categories as $cat)
                            <a href="{{ route('menu', ['category' => $cat]) }}"
                               class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-300 flex justify-between items-center group whitespace-nowrap flex-shrink-0
                               {{ request('category') == $cat
                                  ? 'bg-black text-white dark:bg-bracce-gold dark:text-bracce-dark shadow-md'
                                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                                <span>{{ $cat }}</span>

                                @if(request('category') == $cat)
                                    <span class="hidden md:block">●</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <main class="w-full md:w-3/4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @forelse($menus as $menu)
                        <div class="group bg-white dark:bg-[#2A2A2A] rounded-3xl shadow-lg hover:shadow-2xl transition duration-500 flex flex-col h-full border border-gray-100 dark:border-gray-700 overflow-hidden">

                            <div class="h-60 overflow-hidden relative">
                                <img src="{{ $menu->image }}" alt="{{ $menu->name_en }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-in-out">

                                <div class="absolute top-3 left-3 bg-white/90 backdrop-blur text-black font-bold px-2 py-1 rounded-md text-[10px] uppercase tracking-wider shadow-sm">
                                    {{ $menu->category }}
                                </div>
                            </div>

                            <div class="p-5 flex flex-col flex-grow">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white leading-tight font-sans group-hover:text-bracce-gold transition-colors">
                                        {{ app()->getLocale() == 'en' ? $menu->name_en : $menu->name_id }}
                                    </h3>
                                </div>

                                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                    <span class="text-lg font-black text-bracce-gold">
                                        {{ number_format($menu->price / 1000, 0) }}K
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-gray-50 dark:bg-gray-800 rounded-2xl">
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Menu Kosong</h3>
                            <p class="text-gray-500 mb-4">Belum ada item di kategori ini.</p>
                            <a href="{{ route('menu') }}" class="text-bracce-gold font-bold hover:underline">Lihat Semua Menu</a>
                        </div>
                    @endforelse
                </div>
            </main>

        </div>
    </div>
</div>
@endsection
