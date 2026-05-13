<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mundialqr.com'],
            [
                'nombre' => 'ADMIN',
                'apellido_paterno' => 'SISTEMA',
                'apellido_materno' => null,
                'telefono' => '70000000',
                'ci' => '00000000',
                'password' => Hash::make('Admin123456'),
                'rol' => 'admin',
                'estado' => 'activo',
                'fecha_registro' => now(),
            ]
        );
    }
}