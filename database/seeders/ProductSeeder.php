<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Tu lista exacta de categorías originales
        $categorias = [
            'Hamburguesas',
            'Salchipapas',
            'Sándwiches',
            'Enchiladas',
            'Especiales & Alitas',
            'Bebidas Frías',
            'Cafés & Calientes',
            'Jugos',
            'Tés Frutados',
            'Adicionales'
        ];

        foreach ($categorias as $nombre) {
            Category::create([
                'name' => $nombre,
                'slug' => Str::slug($nombre) // Esto crea automáticamente 'hamburguesas', 'especiales-alitas', etc.
            ]);
        }
    }
}