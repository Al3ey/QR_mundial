<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'onboarding_completado')) {
                $table->boolean('onboarding_completado')
                    ->default(false)
                    ->after('id_equipo_favorito');
            }

            if (! Schema::hasColumn('users', 'fecha_onboarding')) {
                $table->timestamp('fecha_onboarding')
                    ->nullable()
                    ->after('onboarding_completado');
            }

            if (! Schema::hasColumn('users', 'recordatorio_prediccion_minutos')) {
                $table->integer('recordatorio_prediccion_minutos')
                    ->nullable()
                    ->after('fecha_onboarding');
            }

            if (! Schema::hasColumn('users', 'notifica_partido_cercano')) {
                $table->boolean('notifica_partido_cercano')
                    ->default(true)
                    ->after('recordatorio_prediccion_minutos');
            }

            if (! Schema::hasColumn('users', 'notifica_partido_en_vivo')) {
                $table->boolean('notifica_partido_en_vivo')
                    ->default(true)
                    ->after('notifica_partido_cercano');
            }

            if (! Schema::hasColumn('users', 'notifica_prediccion_pendiente')) {
                $table->boolean('notifica_prediccion_pendiente')
                    ->default(true)
                    ->after('notifica_partido_en_vivo');
            }

            if (! Schema::hasColumn('users', 'notifica_ranking')) {
                $table->boolean('notifica_ranking')
                    ->default(true)
                    ->after('notifica_prediccion_pendiente');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'notifica_ranking',
                'notifica_prediccion_pendiente',
                'notifica_partido_en_vivo',
                'notifica_partido_cercano',
                'recordatorio_prediccion_minutos',
                'fecha_onboarding',
                'onboarding_completado',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
