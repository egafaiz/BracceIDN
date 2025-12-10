<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard - Kelola Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('admin.menus.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
                    + Tambah Menu Baru
                </a>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded shadow-sm animate-pulse">
                        ✅ {{ session('success') }}
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-100">
                <div class="p-6 bg-white border-b border-gray-200 overflow-x-auto">

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                                <th class="p-4 border-b font-bold">Gambar</th>
                                <th class="p-4 border-b font-bold">Nama Menu</th>
                                <th class="p-4 border-b font-bold">Kategori</th>
                                <th class="p-4 border-b font-bold">Harga</th>
                                <th class="p-4 border-b font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm">
                            @forelse($menus as $menu)
                            <tr class="hover:bg-blue-50 transition border-b last:border-0">
                                <td class="p-4">
                                    <img src="{{ $menu->image }}" alt="img" class="w-16 h-16 object-cover rounded-lg shadow-sm border border-gray-200">
                                </td>
                                <td class="p-4 font-bold">
                                    {{ $menu->name_id }}
                                    <div class="text-xs text-gray-400 font-normal mt-1">{{ $menu->name_en }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ $menu->category }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-green-600">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="text-yellow-500 hover:text-yellow-600 font-bold transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-400">
                                    Belum ada data menu. Silakan tambah menu baru.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $menus->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
