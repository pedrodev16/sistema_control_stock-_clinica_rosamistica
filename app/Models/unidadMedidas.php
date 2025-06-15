<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class unidadMedidas extends Model
{
    //
    protected $fillable = [
        'nombre',
        'abreviatura',
        'descripcion'
    ];
}
