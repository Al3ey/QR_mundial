<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ranking extends Model
{
    protected $table = 'ranking';

    protected $primaryKey = 'id_ranking';

    protected $fillable = [
        'id_usuario',
        'puntos_totales',
        'aciertos_exactos',
        'aciertos_resultado',
        'posicion_actual',
        'fecha_actualizacion',
    ];

    protected $casts = [
        'fecha_actualizacion' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
}
