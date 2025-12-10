@extends('layout.app')

@section('content')
<section class="min-h-[90vh] flex items-center bg-white overflow-hidden">
    <div class="max-w-screen-xl mx-auto px-6 md:px-12 w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <div class="space-y-6 z-10 order-2 md:order-1">
                <h1 class="text-5xl md:text-7xl leading-tight">
                    <span class="font-bold text-black">
                        {{ app()->getLocale() == 'en' ? 'The Art of' : 'Seni' }}
                    </span>
                    <span class="font-bold text-bracce-gold">
                        {{ app()->getLocale() == 'en' ? 'Brewing' : 'Menyeduh' }}
                    </span>
                    <br>
                    <span class="font-bold text-bracce-gold">
                        {{ app()->getLocale() == 'en' ? 'Beautiful' : 'Keindahan' }}
                    </span>
                    <span class="font-bold text-black">
                        {{ app()->getLocale() == 'en' ? 'Sweetness' : 'Rasa Manis' }}
                    </span>
                </h1>

                <p class="text-lg md:text-xl text-black font-normal max-w-md leading-relaxed">
                    {{ app()->getLocale() == 'en'
                       ? 'Find the perfect pair. Precision specialty coffee and enchanting patisserie.'
                       : 'Temukan pasangan sempurna. Specialty coffee yang presisi dan patisserie yang mempesona' }}
                </p>

                <a href="{{ route('menu') }}" class="inline-block mt-4 border-b-2 border-black pb-1 hover:text-bracce-gold hover:border-bracce-gold transition duration-300 font-medium">
                    {{ app()->getLocale() == 'en' ? 'Explore Menu →' : 'Lihat Menu →' }}
                </a>
            </div>

            <div class="relative order-1 md:order-2 flex justify-center md:justify-end">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-bracce-gold/20 rounded-full blur-3xl -z-10"></div>

                <img src="https://images.unsplash.com/photo-1517433670267-08bbd4be890f?q=80&w=800&auto=format&fit=crop"
                     alt="Coffee and Croissant"
                     class="w-[80%] md:w-full max-w-md rounded-tl-[80px] rounded-br-[80px] rounded-tr-2xl rounded-bl-2xl shadow-2xl object-cover transform hover:scale-105 transition duration-500">
            </div>

        </div>
    </div>
</section>
@endsection
