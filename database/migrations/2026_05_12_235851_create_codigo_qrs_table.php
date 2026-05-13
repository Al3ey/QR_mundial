<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_qr', function (Blueprint $table) {
            $table->id('id_qr');
            $table->string('codigo', 100)->unique();
            $table->string('token_hash', 255)->unique();
            $table->string('estado', 30)->default('disponible');
            $table->foreignId('id_usuario')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('fecha_uso')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_qr');
    }
};