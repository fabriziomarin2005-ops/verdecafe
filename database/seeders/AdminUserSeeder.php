<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@verdecafe.com'], // Busca si ya existe
            [
                'name' => 'Admin VerdeCafé',
                'password' => Hash::make('password123'), // Contraseña de prueba
                'is_admin' => true, // Aquí le damos el poder absoluto
            ]
        );
    }
}
