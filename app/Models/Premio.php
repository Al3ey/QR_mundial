<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Premio extends Model
{
    protected $table = 'premios';

    protected $primaryKey = 'id_premio';

    protected $fillable = [
        'nombre',
        'descripcion',
        'posicion_ganadora',
        'estado',
    ];
}
