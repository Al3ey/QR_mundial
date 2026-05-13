<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos_ligas', function (Blueprint $table) {
            $table->id('id_seguimiento_liga');

            $table->foreignId('id_usuario');
            $table->foreignId('id_liga');

            $table->timestamp('fecha_seguimiento')->useCurrent();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_liga')
                ->references('id_liga')
                ->on('ligas')
                ->cascadeOnDelete();

            $table->unique(['id_usuario', 'id_liga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos_ligas');
    }
};