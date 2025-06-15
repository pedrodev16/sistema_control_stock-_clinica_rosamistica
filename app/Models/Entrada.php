<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Entrada extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'cantidad',
        'responsable',
        'notas',
        'fecha'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
