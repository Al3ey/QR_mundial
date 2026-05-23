<?php

namespace App\Console\Commands;

use App\Models\Prediccion;
use App\Models\Partido;
use App\Models\Ranking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CalculatePrediccionPoints extends Command
{
    protected $signature = 'worldcup:calculate-points
                            {--date= : Fecha de partidos a calcular (YYYY-MM-DD, default: ayer)}';

    protected $description = 'Calcula puntos de predicciones basadas en resultados de partidos finalizados';

    public function handle(): int
    {
        $date = $this->option('date') ?? now()->subDay()->format('Y-m-d');

        $this->info("=== Calculando puntos para partidos del {$date} ===");

        $partidos = Partido::whereDate('fecha_partido', $date)
            ->where('estado', 'finalizado')
            ->whereNotNull('goles_local')
            ->whereNotNull('goles_visitante')
            ->get();

        if ($partidos->isEmpty()) {
            $this->warn("No hay partidos finalizados el {$date}");
            return Command::SUCCESS;
        }

        $totalActualizadas = 0;

        foreach ($partidos as $partido) {
            $predicciones = Prediccion::where('id_partido', $partido->id_partido)
                ->where('estado', 'registrada')
                ->get();

            if ($predicciones->isEmpty()) {
                $this->line("Partido {$partido->id_partido}: sin predicciones registradas");
                continue;
            }

            $resultadoReal = Prediccion::determinarResultado(
                $partido->goles_local,
                $partido->goles_visitante
            );

            foreach ($predicciones as $prediccion) {
                $puntos = Prediccion::calcularPuntos(
                    $prediccion->goles_local_predicho,
                    $prediccion->goles_visitante_predicho,
                    $prediccion->resultado_predicho,
                    $partido->goles_local,
                    $partido->goles_visitante,
                    $resultadoReal
                );

                $prediccion->update([
                    'puntos_obtenidos' => $puntos,
                    'estado' => 'calculada',
                ]);

                $this->actualizarRanking($prediccion->id_usuario);

                $totalActualizadas++;
                $this->line("Prediccion {$prediccion->id_prediccion}: {$prediccion->goles_local_predicho}-{$prediccion->goles_visitante_predicho} vs {$partido->goles_local}-{$partido->goles_visitante} = {$puntos} pts");
                Log::info("WorldCup: Puntos calculados", [
                    'prediccion_id' => $prediccion->id_prediccion,
                    'usuario_id' => $prediccion->id_usuario,
                    'partido_id' => $partido->id_partido,
                    'puntos' => $puntos,
                ]);
            }
        }

        $this->info("=== Puntos calculados: {$totalActualizadas} predicciones actualizadas ===");
        $this->recalcularRanking();

        return Command::SUCCESS;
    }

    private function actualizarRanking(int $usuarioId): void
    {
        $puntosTotales = Prediccion::where('id_usuario', $usuarioId)
            ->where('estado', 'calculada')
            ->sum('puntos_obtenidos');

        $aciertosExactos = Prediccion::where('id_usuario', $usuarioId)
            ->where('estado', 'calculada')
            ->get()
            ->filter(function ($p) {
                $partido = $p->partido;
                return $p->goles_local_predicho == $partido->goles_local
                    && $p->goles_visitante_predicho == $partido->goles_visitante;
            })
            ->count();

        $aciertosResultado = Prediccion::where('id_usuario', $usuarioId)
            ->where('estado', 'calculada')
            ->get()
            ->filter(function ($p) {
                $partido = $p->partido;
                $resultadoPredicho = Prediccion::determinarResultado(
                    $p->goles_local_predicho,
                    $p->goles_visitante_predicho
                );
                $resultadoReal = Prediccion::determinarResultado(
                    $partido->goles_local,
                    $partido->goles_visitante
                );
                return $resultadoPredicho === $resultadoReal;
            })
            ->count();

        Ranking::updateOrCreate(
            ['id_usuario' => $usuarioId],
            [
                'puntos_totales' => $puntosTotales,
                'aciertos_exactos' => $aciertosExactos,
                'aciertos_resultado' => $aciertosResultado,
                'fecha_actualizacion' => now(),
            ]
        );
    }

    private function recalcularRanking(): void
    {
        Ranking::orderByDesc('puntos_totales')
            ->orderByDesc('aciertos_exactos')
            ->orderByDesc('aciertos_resultado')
            ->get()
            ->values()
            ->each(fn (Ranking $ranking, int $index) => $ranking->update([
                'posicion_actual' => $index + 1,
                'fecha_actualizacion' => now(),
            ]));

        $this->info('Ranking recalculado');
        Log::info('WorldCup: Ranking recalculado');
    }
}