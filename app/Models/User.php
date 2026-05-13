<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nombre',
    'apellido_paterno',
    'apellido_materno',
    'email',
    'telefono',
    'ci',
    'password',
    'rol',
    'estado',
    'fecha_registro',
    'id_equipo_favorito',
    'onboarding_completado',
    'fecha_onboarding',
    'recordatorio_prediccion_minutos',
    'notifica_partido_cercano',
    'notifica_partido_en_vivo',
    'notifica_prediccion_pendiente',
    'notifica_ranking',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function codigoQr(): HasOne
    {
        return $this->hasOne(CodigoQr::class, 'id_usuario', 'id');
    }

    public function codigosQrGenerados(): HasMany
    {
        return $this->hasMany(CodigoQr::class, 'generado_por', 'id');
    }

    public function predicciones(): HasMany
    {
        return $this->hasMany(Prediccion::class, 'id_usuario', 'id');
    }

    public function equipoFavorito(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo_favorito', 'id_equipo');
    }

    public function equiposSeguidos(): BelongsToMany
    {
        return $this->belongsToMany(
            Equipo::class,
            'seguimientos_equipos',
            'id_usuario',
            'id_equipo',
            'id',
            'id_equipo'
        )->withTimestamps();
    }

    public function ligasSeguidas(): BelongsToMany
    {
        return $this->belongsToMany(
            Liga::class,
            'seguimientos_ligas',
            'id_usuario',
            'id_liga',
            'id',
            'id_liga'
        )->withTimestamps();
    }

    public function ranking(): HasOne
    {
        return $this->hasOne(Ranking::class, 'id_usuario', 'id');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'id_usuario', 'id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_registro' => 'datetime',
            'onboarding_completado' => 'boolean',
            'fecha_onboarding' => 'datetime',
            'recordatorio_prediccion_minutos' => 'integer',
            'notifica_partido_cercano' => 'boolean',
            'notifica_partido_en_vivo' => 'boolean',
            'notifica_prediccion_pendiente' => 'boolean',
            'notifica_ranking' => 'boolean',
        ];
    }
}
