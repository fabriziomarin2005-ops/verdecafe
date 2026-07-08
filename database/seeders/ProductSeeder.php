<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1, // Suculentas
                'name' => 'Echeveria Elegans',
                'description' => 'Hermosa suculenta en forma de roseta, ideal para principiantes.',
                'price' => 85.00,
                'stock' => 20,
                'sunlight_requirement' => 'Sol directo / Resolana',
                'watering_frequency' => 'Cada 10 días',
                'difficulty_level' => 'Fácil',
            ],
            [
                'category_id' => 2, // Interior
                'name' => 'Monstera Deliciosa',
                'description' => 'Planta tropical perfecta para decorar interiores con poca luz.',
                'price' => 350.00,
                'stock' => 10,
                'sunlight_requirement' => 'Sombra / Luz indirecta',
                'watering_frequency' => '1 vez por semana',
                'difficulty_level' => 'Media',
            ],
            [
                'category_id' => 3, // Frutales
                'name' => 'Limonero Persa',
                'description' => 'Árbol frutal injertado listo para dar limones sin semilla.',
                'price' => 450.00,
                'stock' => 5,
                'sunlight_requirement' => 'Sol directo',
                'watering_frequency' => '3 veces por semana',
                'difficulty_level' => 'Media',
            ]
        ];

        foreach ($products as $product) {
            $product['slug'] = Str::slug($product['name']);
            $product['sku'] = 'VC-' . strtoupper(Str::random(6));
            $product['is_active'] = true;

            Product::create($product);
        }
    }
}
