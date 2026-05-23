<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediccion extends Model
{
    protected $table = 'predicciones';

    protected $primaryKey = 'id_prediccion';

    protected $fillable = [
        'id_usuario',
        'id_partido',
        'id_api_externo',
        'goles_local_predicho',
        'goles_visitante_predicho',
        'resultado_predicho',
        'puntos_obtenidos',
        'estado',
        'fecha_prediccion',
    ];

    protected $casts = [
        'fecha_prediccion' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'id_partido', 'id_partido');
    }

    public static function determinarResultado(int $golesLocal, int $golesVisitante): string
    {
        if ($golesLocal > $golesVisitante) {
            return 'local';
        }

        if ($golesLocal < $golesVisitante) {
            return 'visitante';
        }

        return 'empate';
    }

    public static function calcularPuntos(
        int $golesLocalPredicho,
        int $golesVisitantePredicho,
        string $resultadoPredicho,
        int $golesLocalReal,
        int $golesVisitanteReal,
        string $resultadoReal
    ): int {
        $puntos = 0;
        $diferenciaPredicha = abs($golesLocalPredicho - $golesVisitantePredicho);
        $diferenciaReal = abs($golesLocalReal - $golesVisitanteReal);

        if ($golesLocalPredicho === $golesLocalReal && $golesVisitantePredicho === $golesVisitanteReal) {
            return 5;
        }

        if ($resultadoPredicho === $resultadoReal) {
            $puntos += 3;
        }

        if ($diferenciaPredicha === $diferenciaReal && $diferenciaReal !== 0) {
            $puntos += 1;
        }

        return $puntos;
    }
}
