<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoLiga extends Model
{
    protected $table = 'seguimientos_ligas';

    protected $primaryKey = 'id_seguimiento_liga';

    protected $fillable = [
        'id_usuario',
        'id_liga',
        'fecha_seguimiento',
    ];
}
