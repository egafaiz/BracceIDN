<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // 1. TAMPILKAN SEMUA MENU (Dashboard)
    public function index()
    {
        $menus = Menu::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.menus.index', compact('menus'));
    }

    // 2. FORM TAMBAH MENU
    public function create()
    {
        return view('admin.menus.create');
    }

    // 3. PROSES SIMPAN MENU BARU
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name_id' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'desc_id' => 'nullable|string',
            'desc_en' => 'nullable|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        // Logic Upload Gambar
        if ($request->hasFile('image')) {
            // Simpan ke folder 'storage/app/public/menus'
            $path = $request->file('image')->store('menus', 'public');
            // Simpan path-nya ke database
            $validated['image'] = '/storage/' . $path;
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. FORM EDIT MENU
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // 5. PROSES UPDATE MENU
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name_id' => 'required|string',
            'name_en' => 'required|string',
            'desc_id' => 'nullable|string',
            'desc_en' => 'nullable|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada (kecuali link unsplash)
            if ($menu->image && !str_contains($menu->image, 'http')) {
                $oldPath = str_replace('/storage/', '', $menu->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('menus', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 6. HAPUS MENU
    public function destroy(Menu $menu)
    {
        // Hapus gambar fisik
        if ($menu->image && !str_contains($menu->image, 'http')) {
             $oldPath = str_replace('/storage/', '', $menu->image);
             Storage::disk('public')->delete($oldPath);
        }

        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu dihapus.');
    }
}
