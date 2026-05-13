<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodigoQr extends Model
{
    protected $table = 'codigos_qr';

    protected $primaryKey = 'id_qr';

    protected $fillable = [
        'codigo',
        'token_hash',
        'token_encriptado',
        'estado',
        'id_usuario',
        'ruta_imagen_qr',
        'generado_por',
        'fecha_generacion',
        'fecha_uso',
    ];

    protected $casts = [
        'fecha_generacion' => 'datetime',
        'fecha_uso' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function generadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generado_por', 'id');
    }

    public function estaDisponible(): bool
    {
        return $this->estado === 'disponible' && $this->id_usuario === null;
    }

    public function imagenUrl(): ?string
    {
        return $this->ruta_imagen_qr ? asset('storage/'.$this->ruta_imagen_qr) : null;
    }
}
