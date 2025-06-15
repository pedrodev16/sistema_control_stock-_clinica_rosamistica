<?php

namespace App\Livewire;

use App\Models\Entrada;
use App\Models\Producto;
use App\Models\Salida;
use Livewire\Component;

class Dashboard2 extends Component
{
    public function render()
    {
        $totalProductos = Producto::count();
        $entradasHoy = Entrada::whereDate('created_at', today())->count();
        $salidasHoy = Salida::whereDate('created_at', today())->count();
        $alertasStock = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count();

        return view('livewire.dashboard2', compact(
            'totalProductos',
            'entradasHoy',
            'salidasHoy',
            'alertasStock'
        ));
    }
}
