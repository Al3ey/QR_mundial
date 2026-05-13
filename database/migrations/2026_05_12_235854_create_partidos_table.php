<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id('id_partido');

            $table->foreignId('id_liga');
            $table->foreignId('id_equipo_local');
            $table->foreignId('id_equipo_visitante');

            $table->timestamp('fecha_partido');
            $table->string('estado', 30)->default('programado');

            $table->integer('goles_local')->nullable();
            $table->integer('goles_visitante')->nullable();

            $table->string('fase', 100)->nullable();
            $table->string('estadio', 150)->nullable();

            $table->timestamps();

            $table->foreign('id_liga')
                ->references('id_liga')
                ->on('ligas')
                ->cascadeOnDelete();

            $table->foreign('id_equipo_local')
                ->references('id_equipo')
                ->on('equipos')
                ->cascadeOnDelete();

            $table->foreign('id_equipo_visitante')
                ->references('id_equipo')
                ->on('equipos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};