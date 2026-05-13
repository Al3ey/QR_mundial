<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id('id_notificacion');

            $table->foreignId('id_usuario');

            $table->foreignId('id_partido')->nullable();
            $table->foreignId('id_equipo')->nullable();
            $table->foreignId('id_liga')->nullable();

            $table->string('titulo', 150);
            $table->text('mensaje');

            $table->string('tipo', 50);
            $table->string('estado', 30)->default('pendiente');

            $table->timestamp('fecha_programada')->nullable();
            $table->timestamp('fecha_envio')->nullable();
            $table->timestamp('fecha_lectura')->nullable();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_partido')
                ->references('id_partido')
                ->on('partidos')
                ->nullOnDelete();

            $table->foreign('id_equipo')
                ->references('id_equipo')
                ->on('equipos')
                ->nullOnDelete();

            $table->foreign('id_liga')
                ->references('id_liga')
                ->on('ligas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};