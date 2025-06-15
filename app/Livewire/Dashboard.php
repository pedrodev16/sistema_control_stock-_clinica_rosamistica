<?php

namespace App\Livewire;

use App\Models\Area;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Transferencia;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        // Resúmenes
        $totalProductos = Producto::count();
        $productosBajoStock = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count();
        $totalAreas = Area::count();
        $totalCategorias = Categoria::count();
        $totalTransferencias = Transferencia::count();

        // Lista de productos bajos de stock (máximo 5)
        $bajoStock = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')
            ->with('unidadMedida')
            ->orderBy('stock_actual')
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'totalProductos' => $totalProductos,
            'productosBajoStock' => $productosBajoStock,
            'totalAreas' => $totalAreas,
            'totalCategorias' => $totalCategorias,
            'totalTransferencias' => $totalTransferencias,
            'bajoStock' => $bajoStock,
        ]);
    }
}
