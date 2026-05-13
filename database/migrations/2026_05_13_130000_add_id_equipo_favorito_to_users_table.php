<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'id_equipo_favorito')) {
                $table->foreignId('id_equipo_favorito')
                    ->nullable()
                    ->after('fecha_registro')
                    ->constrained('equipos', 'id_equipo')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'id_equipo_favorito')) {
                $table->dropForeign(['id_equipo_favorito']);
                $table->dropColumn('id_equipo_favorito');
            }
        });
    }
};
