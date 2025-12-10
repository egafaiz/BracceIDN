@extends('layout.app')

@section('title', 'About')

@section('content')
<div class="bg-white text-bracce-dark">

    <div class="max-w-screen-xl mx-auto px-6 py-20">
        <div class="flex flex-col md:flex-row gap-12 items-center">
            <div class="md:w-1/2">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1000&auto=format&fit=crop"
                     alt="Bracce Interior"
                     class="rounded-lg grayscale hover:grayscale-0 transition duration-700 shadow-xl w-full h-[400px] object-cover">
            </div>
            <div class="md:w-1/2">
                <span class="text-bracce-gold font-bold tracking-widest text-sm uppercase mb-2 block">Since 2023</span>
                <h2 class="text-4xl md:text-5xl font-bold mb-6">OUR STORY</h2>
                <p class="text-lg leading-relaxed text-gray-600 text-justify mb-4">
                    {{ app()->getLocale() == 'en'
                    ? 'It started in a small corner of Malang, with a simple obsession: finding the sweet spot between bitter espresso and buttery pastry. Bracce wasn\'t built to be just a coffee shop, but a sanctuary where time slows down.'
                    : 'Bermula di sudut kecil kota Malang, dengan obsesi sederhana: menemukan titik manis antara espresso yang pahit dan pastry yang gurih. Bracce tidak dibangun hanya untuk menjadi kedai kopi, melainkan tempat perlindungan di mana waktu berjalan lebih lambat.' }}
                </p>
                <p class="text-lg leading-relaxed text-gray-600 text-justify">
                    {{ app()->getLocale() == 'en'
                    ? 'We believe that every layer of croissant and every drop of brew tells a story of patience and craftsmanship.'
                    : 'Kami percaya bahwa setiap lapisan croissant dan setiap tetes seduhan menceritakan kisah tentang kesabaran dan keahlian tangan.' }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 py-20">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="md:w-1/3 text-left">
                    <h1 class="text-5xl md:text-7xl font-bold text-bracce-gold opacity-90">
                        OUR <br> VISION
                    </h1>
                </div>

                <div class="md:w-2/3">
                    <p class="text-lg md:text-xl leading-relaxed text-gray-700 text-justify border-l-4 border-bracce-gold pl-6">
                        {{ app()->getLocale() == 'en'
                            ? 'Bracce is a destination for connoisseurs, founded on the belief that the best specialty coffee must be paired with premium patisserie crafted as a work of art. Visit us to slow down time, enjoy elegant flavor balance, and make Bracce the best part of your day.'
                            : 'Bracce adalah destinasi bagi penikmat, didirikan atas keyakinan bahwa kopi specialty terbaik harus bersanding dengan patisserie premium yang dibuat sebagai sebuah karya seni. Kunjungi kami untuk melambatkan waktu, menikmati keseimbangan rasa yang elegan, dan menjadikan Bracce bagian terbaik dari hari Anda.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
