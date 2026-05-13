<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos_equipos', function (Blueprint $table) {
            $table->id('id_seguimiento_equipo');

            $table->foreignId('id_usuario');
            $table->foreignId('id_equipo');

            $table->timestamp('fecha_seguimiento')->useCurrent();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_equipo')
                ->references('id_equipo')
                ->on('equipos')
                ->cascadeOnDelete();

            $table->unique(['id_usuario', 'id_equipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos_equipos');
    }
};