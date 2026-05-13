<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoEquipo extends Model
{
    protected $table = 'seguimientos_equipos';

    protected $primaryKey = 'id_seguimiento_equipo';

    protected $fillable = [
        'id_usuario',
        'id_equipo',
        'fecha_seguimiento',
    ];
}
