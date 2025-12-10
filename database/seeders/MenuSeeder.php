<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    $menus = [
        [
            'name_id' => 'Kopi Gula Aren',
            'name_en' => 'Palm Sugar Latte',
            'desc_id' => 'Espresso dengan susu segar dan gula aren asli.',
            'desc_en' => 'Espresso with fresh milk and authentic palm sugar.',
            'price' => 25000,
            'category' => 'coffee',
            'image' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=1000&auto=format&fit=crop', // Placeholder
        ],
        [
            'name_id' => 'Croissant Mentega',
            'name_en' => 'Butter Croissant',
            'desc_id' => 'Renyah di luar, lembut di dalam.',
            'desc_en' => 'Crispy on the outside, soft on the inside.',
            'price' => 18000,
            'category' => 'food',
            'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=1000&auto=format&fit=crop',
        ],
    ];

    foreach ($menus as $menu) {
        Menu::create($menu);
    }
}
}
