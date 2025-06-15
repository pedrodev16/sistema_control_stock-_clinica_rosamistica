<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transferencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'cantidad',
        'area_origen_id',
        'area_destino_id',
        'responsable',
        'notas',
        'fecha'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function areaOrigen()
    {
        return $this->belongsTo(Area::class, 'area_origen_id');
    }

    public function areaDestino()
    {
        return $this->belongsTo(Area::class, 'area_destino_id');
    }
}
