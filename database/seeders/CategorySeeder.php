<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Panduan Produk',
                'slug' => 'panduan-produk',
            ],
            [
                'name' => 'Penyimpanan & Rantai Dingin',
                'slug' => 'penyimpanan-rantai-dingin',
            ],
            [
                'name' => 'Keamanan Pangan & Halal',
                'slug' => 'keamanan-pangan-halal',
            ],
            [
                'name' => 'Ide Menu',
                'slug' => 'ide-menu',
            ],
            [
                'name' => 'Berita Perusahaan',
                'slug' => 'berita-perusahaan',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']],
            );
        }
    }
}
