<?php

namespace App\Livewire;

use App\Models\Producto;
use Livewire\Component;

class AlertasStock extends Component
{
    public function render()
    {
        $productos = Producto::with('categoria')
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orWhereRaw('stock_actual <= stock_minimo * 1.5')
            ->orderBy('stock_actual')
            ->get();
        return view('livewire.alertas-stock', [
            'productos' => $productos
        ]);
    }
}
