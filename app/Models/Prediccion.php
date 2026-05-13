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
}
