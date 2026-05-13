<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('codigos_qr', function (Blueprint $table) {
            if (!Schema::hasColumn('codigos_qr', 'token_encriptado')) {
                $table->text('token_encriptado')->nullable();
            }

            if (!Schema::hasColumn('codigos_qr', 'ruta_imagen_qr')) {
                $table->string('ruta_imagen_qr')->nullable();
            }

            if (!Schema::hasColumn('codigos_qr', 'generado_por')) {
                $table->foreignId('generado_por')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('codigos_qr', 'fecha_generacion')) {
                $table->timestamp('fecha_generacion')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('codigos_qr', function (Blueprint $table) {
            if (Schema::hasColumn('codigos_qr', 'generado_por')) {
                $table->dropForeign(['generado_por']);
            }

            $table->dropColumn([
                'token_encriptado',
                'ruta_imagen_qr',
                'generado_por',
                'fecha_generacion',
            ]);
        });
    }
};