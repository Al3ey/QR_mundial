<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranking', function (Blueprint $table) {
            $table->id('id_ranking');

            $table->foreignId('id_usuario')->unique();

            $table->integer('puntos_totales')->default(0);
            $table->integer('aciertos_exactos')->default(0);
            $table->integer('aciertos_resultado')->default(0);
            $table->integer('posicion_actual')->nullable();

            $table->timestamp('fecha_actualizacion')->useCurrent();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranking');
    }
};