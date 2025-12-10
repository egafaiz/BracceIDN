<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Menu Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-md">

                <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nama Menu (Indonesia)</label>
                        <input type="text" name="name_id" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nama Menu (Inggris)</label>
                        <input type="text" name="name_en" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Kategori</label>
                        <select name="category" class="w-full border rounded p-2">
                            <option value="Coffee">Coffee</option>
                            <option value="Non-Coffee">Non-Coffee</option>
                            <option value="Food">Food</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Harga (Angka saja)</label>
                        <input type="number" name="price" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Deskripsi (Opsional)</label>
                        <textarea name="desc_id" class="w-full border rounded p-2" placeholder="Deskripsi Indo"></textarea>
                        <textarea name="desc_en" class="w-full border rounded p-2 mt-2" placeholder="English Description"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2">Foto Menu</label>
                        <input type="file" name="image" class="w-full border rounded p-2">
                    </div>

                    <button type="submit" class="bg-bracce-gold text-white px-6 py-2 rounded-lg font-bold hover:bg-black w-full">
                        SIMPAN MENU
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
