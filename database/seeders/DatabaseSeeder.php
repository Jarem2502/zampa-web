<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutamos los "robots" en orden
        $this->call([
            // 1. Crea a Henry y el personal (Admin, Cocinero, Cajero, Mesero)
            UsuarioPrincipalSeeder::class,
            
            // 2. Carga toda la carta de Zampa (Hamburguesas, Salchipapas, Bebidas)
            ProductSeeder::class, 
        ]);
    }
}