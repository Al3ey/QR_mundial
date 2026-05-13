<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Liga extends Model
{
    protected $table = 'ligas';

    protected $primaryKey = 'id_liga';

    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(
            Equipo::class,
            'equipo_ligas',
            'id_liga',
            'id_equipo',
            'id_liga',
            'id_equipo'
        )->withTimestamps();
    }

    public function seguidores(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'seguimientos_ligas',
            'id_liga',
            'id_usuario',
            'id_liga',
            'id'
        )->withTimestamps();
    }

    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class, 'id_liga', 'id_liga');
    }
}
