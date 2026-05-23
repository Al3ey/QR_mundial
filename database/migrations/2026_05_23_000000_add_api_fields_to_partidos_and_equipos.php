<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partidos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_api_externo')->nullable()->after('id_partido');
            $table->unique('id_api_externo');
            $table->index(['fecha_partido', 'id_liga']);
        });

        Schema::table('equipos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_api_externo')->nullable()->after('id_equipo');
            $table->string('logo', 500)->nullable()->after('codigo_fifa');
            $table->string('pais', 100)->nullable()->after('logo');
        });
    }

    public function down(): void
    {
        Schema::table('partidos', function (Blueprint $table) {
            $table->dropUnique(['id_api_externo']);
            $table->dropIndex(['fecha_partido', 'id_liga']);
            $table->dropColumn('id_api_externo');
        });

        Schema::table('equipos', function (Blueprint $table) {
            $table->dropColumn(['id_api_externo', 'logo', 'pais']);
        });
    }
};