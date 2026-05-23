<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $primaryKey = 'id_equipo';

    protected $fillable = [
        'nombre',
        'codigo_fifa',
        'bandera',
        'id_api_externo',
        'logo',
        'pais',
        'estado',
    ];

    public function seguidores(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'seguimientos_equipos',
            'id_equipo',
            'id_usuario',
            'id_equipo',
            'id'
        )->withTimestamps();
    }

    public function partidosLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'id_equipo_local', 'id_equipo');
    }

    public function partidosVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'id_equipo_visitante', 'id_equipo');
    }

    public function ligas(): BelongsToMany
    {
        return $this->belongsToMany(
            Liga::class,
            'equipo_ligas',
            'id_equipo',
            'id_liga',
            'id_equipo',
            'id_liga'
        )->withTimestamps();
    }

    public static function findByApiId(int $apiId): ?self
    {
        return static::where('id_api_externo', $apiId)->first();
    }
}
