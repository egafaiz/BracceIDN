<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // 1. HALAMAN HOME (Landing Page)
    public function home()
    {
        // Ambil 3 menu rekomendasi
        $featured_menus = Menu::where('is_available', 1)->take(3)->get();
        return view('home', compact('featured_menus'));
    }

    // 2. HALAMAN MENU (Katalog) - INI YANG TADI HILANG
    public function index(Request $request)
    {
        // Mulai query, hanya ambil yang available
        $query = Menu::where('is_available', 1);

        // Jika ada filter kategori
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Ambil data
        $menus = $query->get();

        return view('menu', compact('menus'));
    }

    // 3. HALAMAN STORE (Lokasi)
    public function store()
    {
        return view('store');
    }

    // 4. HALAMAN ABOUT (Tentang Kami)
    public function about()
    {
        // Jika view about belum ada, buat file resources/views/about.blade.php
        // Atau return view sementara:
        return view('about');
    }
}
