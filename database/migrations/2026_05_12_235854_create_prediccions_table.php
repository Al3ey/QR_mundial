<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predicciones', function (Blueprint $table) {
            $table->id('id_prediccion');

            $table->foreignId('id_usuario');
            $table->foreignId('id_partido');

            $table->integer('goles_local_predicho');
            $table->integer('goles_visitante_predicho');

            $table->string('resultado_predicho', 30);
            $table->integer('puntos_obtenidos')->default(0);

            $table->string('estado', 30)->default('registrada');
            $table->timestamp('fecha_prediccion')->useCurrent();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_partido')
                ->references('id_partido')
                ->on('partidos')
                ->cascadeOnDelete();

            $table->unique(['id_usuario', 'id_partido']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predicciones');
    }
};