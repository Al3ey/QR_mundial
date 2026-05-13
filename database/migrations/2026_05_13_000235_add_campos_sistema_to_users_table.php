<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Laravel trae por defecto el campo "name".
            // Lo renombramos a "nombre" para manejar la base de datos en español.
            $table->renameColumn('name', 'nombre');

            $table->string('apellido_paterno', 100)->nullable();
            $table->string('apellido_materno', 100)->nullable();

            $table->string('telefono', 30)->nullable();
            $table->string('ci', 30)->nullable();

            $table->string('rol', 30)->default('usuario');
            $table->string('estado', 30)->default('activo');

            $table->timestamp('fecha_registro')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('nombre', 'name');

            $table->dropColumn([
                'apellido_paterno',
                'apellido_materno',
                'telefono',
                'ci',
                'rol',
                'estado',
                'fecha_registro',
            ]);
        });
    }
};