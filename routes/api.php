<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// PENTING: Panggil Controller yang baru kita buat
use App\Http\Controllers\Api\MenuController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Jalur untuk mengambil menu
Route::get('/menus', [MenuController::class, 'index']);
