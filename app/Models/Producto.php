<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'categoria_id',
        'stock_actual',
        'stock_minimo',
        'unidad_medida_id',
        'costo'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function unidadMedida()
    {
        return $this->belongsTo(\App\Models\UnidadMedidas::class, 'unidad_medida_id');
    }
    public function entradas()
    {
        return $this->hasMany(Entrada::class);
    }

    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }
    public function transferencias()
    {
        return $this->hasMany(Transferencia::class);
    }
}
