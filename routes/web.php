<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\MenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ini adalah jalur (routes) utama untuk aplikasi Bracce Coffee.
|
*/

// ====================================================
// 1. PUBLIC ROUTES (Bisa diakses siapa saja)
// ====================================================

// Halaman Home (Landing Page)
Route::get('/', [PageController::class, 'home'])->name('home');

// Halaman Menu (Katalog)
Route::get('/menu', [PageController::class, 'index'])->name('menu');

// Halaman Store (Lokasi)
Route::get('/store', [PageController::class, 'store'])->name('store');

// Halaman About (Tentang Kami)
Route::get('/about', [PageController::class, 'about'])->name('about');

// Fitur Ganti Bahasa (ID / EN)
Route::get('lang/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'id'])) {
        Session::put('locale', $lang);
    }
    return back(); // Kembali ke halaman sebelumnya
})->name('lang.switch');


// ====================================================
// 2. AUTHENTICATION ROUTES (Login/Register)
// ====================================================

// Redirect Dashboard:
// Jika user login & buka /dashboard, lempar ke /admin/dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Management (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route sementara agar tidak error
Route::get('/download', function () {
    return "Halaman Download Aplikasi (Coming Soon)";
})->name('download');


// ====================================================
// 3. ADMIN ROUTES (Hanya untuk User Login)
// ====================================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin (Menampilkan Tabel Menu)
    Route::get('/dashboard', [MenuController::class, 'index'])->name('dashboard');

    // CRUD Menu (Create, Read, Update, Delete)
    // Ini otomatis membuat route: index, create, store, edit, update, destroy
    Route::resource('menus', MenuController::class);
});


// Memuat file route auth bawaan Breeze (Login, Register, Logout)
require __DIR__.'/auth.php';
