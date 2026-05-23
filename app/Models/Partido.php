<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partido extends Model
{
    protected $table = 'partidos';

    protected $primaryKey = 'id_partido';

    protected $fillable = [
        'id_api_externo',
        'id_liga',
        'id_equipo_local',
        'id_equipo_visitante',
        'fecha_partido',
        'estado',
        'goles_local',
        'goles_visitante',
        'fase',
        'estadio',
    ];

    protected $casts = [
        'fecha_partido' => 'datetime',
    ];

    public function liga(): BelongsTo
    {
        return $this->belongsTo(Liga::class, 'id_liga', 'id_liga');
    }

    public function equipoLocal(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo_local', 'id_equipo');
    }

    public function equipoVisitante(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo_visitante', 'id_equipo');
    }

    public static function findByApiId(int $apiId): ?self
    {
        return static::where('id_api_externo', $apiId)->first();
    }

    public static function mapStatusFromApi(string $status): string
    {
        return match ($status) {
            'NS' => 'programado',
            '1H', '2H', 'HT', 'ET', 'P' => 'en_vivo',
            'FT', 'AET', 'PEN' => 'finalizado',
            'SUSP' => 'suspendido',
            'CANC' => 'cancelado',
            default => 'programado',
        };
    }
}
