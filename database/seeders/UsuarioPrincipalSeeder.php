<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioPrincipalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. TU CUENTA DE ADMINISTRADOR
        User::create([
            'name' => 'Henry Arones Romani',
            'email' => 'aronesromanihenry08@gmail.com',
            'password' => Hash::make('losfacebook+123'),
            'role' => 'admin', // Esto activa tu acceso al Dashboard
        ]);

        // 2. CUENTA DE COCINERO (Para pruebas)
        User::create([
            'name' => 'Cocinero Zampa',
            'email' => 'cocina@zampa.com',
            'password' => Hash::make('zampa123'),
            'role' => 'cocinero',
        ]);

        // 3. CUENTA DE CAJERO (Para pruebas)
        User::create([
            'name' => 'Cajero Zampa',
            'email' => 'caja@zampa.com',
            'password' => Hash::make('zampa123'),
            'role' => 'cajero',
        ]);

        // 4. CUENTA DE MESERO (La que nos faltó)
        User::create([
            'name' => 'Mesero Zampa',
            'email' => 'mesero@zampa.com',
            'password' => Hash::make('zampa123'),
            'role' => 'mesero',
        ]);
    }
}