<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Suculentas y Cactus',
            'Plantas de Interior',
            'Árboles Frutales',
            'Macetas y Accesorios'
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'description' => 'Colección de ' . strtolower($category) . ' para tu hogar o jardín.'
            ]);
        }
    }
}
