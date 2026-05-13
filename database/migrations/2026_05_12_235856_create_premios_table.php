<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('premios', function (Blueprint $table) {
            $table->id('id_premio');

            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->integer('posicion_ganadora')->default(1);
            $table->string('estado', 30)->default('activo');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premios');
    }
};