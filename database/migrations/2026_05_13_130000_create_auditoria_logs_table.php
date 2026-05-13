<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoria_logs', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_usuario')->nullable()->constrained('users')->nullOnDelete();
            $table->string('modulo', 100);
            $table->string('accion', 100);
            $table->text('descripcion')->nullable();
            $table->string('entidad_tipo', 150)->nullable();
            $table->string('entidad_id', 100)->nullable();
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            $table->string('ip', 80)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_logs');
    }
};
