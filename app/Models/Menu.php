<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // TAMBAHKAN BAGIAN INI (Wajib ada agar bisa Create/Update)
    protected $fillable = [
        'name_id',
        'name_en',
        'desc_id',
        'desc_en',
        'price',
        'category',
        'image',
        'is_available',
    ];
}
