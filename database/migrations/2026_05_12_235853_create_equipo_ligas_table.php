<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo_ligas', function (Blueprint $table) {
            $table->id('id_equipo_liga');

            $table->foreignId('id_equipo');
            $table->foreignId('id_liga');

            $table->timestamps();

            $table->foreign('id_equipo')
                ->references('id_equipo')
                ->on('equipos')
                ->cascadeOnDelete();

            $table->foreign('id_liga')
                ->references('id_liga')
                ->on('ligas')
                ->cascadeOnDelete();

            $table->unique(['id_equipo', 'id_liga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_ligas');
    }
};