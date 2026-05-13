<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesUsuariosSeeder::class,
            UsuarioAdminSeeder::class,
            EquiposMundial2026Seeder::class,
        ]);
    }
}