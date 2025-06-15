<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Salida extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'cantidad',
        'area_id',
        'responsable',
        'notas',
        'fecha'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
