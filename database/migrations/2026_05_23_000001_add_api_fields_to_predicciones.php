<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('predicciones', function (Blueprint $table) {
            $table->unsignedBigInteger('id_api_externo')->nullable()->after('id_partido');
            $table->index(['id_usuario', 'id_api_externo']);
        });
    }

    public function down(): void
    {
        Schema::table('predicciones', function (Blueprint $table) {
            $table->dropIndex(['id_usuario', 'id_api_externo']);
            $table->dropColumn('id_api_externo');
        });
    }
};