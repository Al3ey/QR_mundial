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
        'estado',
        'id_usuario',
        'fecha_uso',
    ];

    protected $casts = [
        'fecha_uso' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function estaDisponible(): bool
    {
        return $this->estado === 'disponible' && $this->id_usuario === null;
    }
}