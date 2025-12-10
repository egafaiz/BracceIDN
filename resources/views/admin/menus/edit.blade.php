<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Menu: {{ $menu->name_id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-md">

                <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nama Menu (Indonesia)</label>
                        <input type="text" name="name_id" value="{{ old('name_id', $menu->name_id) }}" class="w-full border rounded p-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nama Menu (Inggris)</label>
                        <input type="text" name="name_en" value="{{ old('name_en', $menu->name_en) }}" class="w-full border rounded p-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Kategori</label>
                        <select name="category" class="w-full border rounded p-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none">
                            @php
                                $categories = ['Coffee', 'Non-Coffee', 'Food', 'Snack', 'Espresso Based', 'Manual Brew', 'Tea Series', 'Main Course', 'Pastry'];
                            @endphp

                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $menu->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach

                            @if(!in_array($menu->category, $categories))
                                <option value="{{ $menu->category }}" selected>{{ $menu->category }}</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Harga (Angka saja)</label>
                        <input type="number" name="price" value="{{ old('price', $menu->price) }}" class="w-full border rounded p-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Deskripsi (Opsional)</label>
                        <textarea name="desc_id" class="w-full border rounded p-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none" placeholder="Deskripsi Indo">{{ old('desc_id', $menu->desc_id) }}</textarea>
                        <textarea name="desc_en" class="w-full border rounded p-2 mt-2 focus:ring-2 focus:ring-bracce-gold focus:border-transparent outline-none" placeholder="English Description">{{ old('desc_en', $menu->desc_en) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block font-bold mb-2">Foto Menu</label>

                        @if($menu->image)
                            <div class="mb-3 p-2 border rounded-lg inline-block">
                                <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                                <img src="{{ $menu->image }}" alt="Current Image" class="w-32 h-32 object-cover rounded-lg">
                            </div>
                        @endif

                        <input type="file" name="image" class="w-full border rounded p-2 mt-1">
                        <p class="text-xs text-gray-500 mt-1">*Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('admin.menus.index') }}" class="w-1/3 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-300 text-center transition duration-300">
                            BATAL
                        </a>

                        <button type="submit" class="w-2/3 bg-black text-white px-6 py-3 rounded-lg font-bold hover:bg-bracce-gold hover:text-white transition duration-300 shadow-lg">
                            UPDATE MENU
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
