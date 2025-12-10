<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        // Ambil data menu yang available
        $menus = Menu::where('is_available', 1)->get();

        // Kembalikan dalam format JSON (bukan View)
        return response()->json([
            'meta' => [
                'code' => 200,
                'status' => 'success',
                'message' => 'Data menu berhasil diambil'
            ],
            'data' => $menus
        ], 200);
    }
}
