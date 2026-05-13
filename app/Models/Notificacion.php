<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $primaryKey = 'id_notificacion';

    protected $fillable = [
        'id_usuario',
        'id_partido',
        'id_equipo',
        'id_liga',
        'titulo',
        'mensaje',
        'tipo',
        'estado',
        'fecha_programada',
        'fecha_envio',
        'fecha_lectura',
    ];

    protected $casts = [
        'fecha_programada' => 'datetime',
        'fecha_envio' => 'datetime',
        'fecha_lectura' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class, 'id_partido', 'id_partido');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo', 'id_equipo');
    }

    public function liga(): BelongsTo
    {
        return $this->belongsTo(Liga::class, 'id_liga', 'id_liga');
    }
}
