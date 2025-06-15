<?php

namespace App\Livewire;

use App\Models\Producto;
use Livewire\Component;

class Sidebar extends Component
{
    public function render()
    {
        //numeros de productos registrados
        $totalProductos = Producto::count();
        //numeros de productos con stock bajo
        // Considera stock bajo como stock_actual <= stock_minimo o stock_actual <= 1.5 * stock_minimo
        $stock = Producto::with('categoria')
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orWhereRaw('stock_actual <= stock_minimo * 1.5')
            ->orderBy('stock_actual')
            ->count();
        return view('livewire.sidebar', compact('stock', 'totalProductos'));
    }
}
