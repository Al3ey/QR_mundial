<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('codigos_qr', function (Blueprint $table) {
            $table->text('token_encriptado')->nullable()->after('token_hash');
            $table->string('ruta_imagen_qr')->nullable()->after('id_usuario');
            $table->foreignId('generado_por')
                ->nullable()
                ->after('ruta_imagen_qr')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('fecha_generacion')->nullable()->after('generado_por');
        });
    }

    public function down(): void
    {
        Schema::table('codigos_qr', function (Blueprint $table) {
            $table->dropForeign(['generado_por']);
            $table->dropColumn([
                'token_encriptado',
                'ruta_imagen_qr',
                'generado_por',
                'fecha_generacion',
            ]);
        });
    }
};
