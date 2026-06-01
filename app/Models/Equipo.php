<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = [
        'nombre',
        'marca',
        'modelo',
        'numero_serie',
        'estado',
        'observaciones',
    ];
}
