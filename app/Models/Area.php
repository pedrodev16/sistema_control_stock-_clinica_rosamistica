<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }

    public function transferenciasOrigen()
    {
        return $this->hasMany(Transferencia::class, 'area_origen_id');
    }

    public function transferenciasDestino()
    {
        return $this->hasMany(Transferencia::class, 'area_destino_id');
    }
}
