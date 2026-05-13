<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesUsuariosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')
            ->whereNull('rol')
            ->update(['rol' => 'usuario']);

        DB::table('users')
            ->where('rol', 'cliente')
            ->update(['rol' => 'usuario']);

        DB::table('users')
            ->whereNull('estado')
            ->update(['estado' => 'activo']);
    }
}