<?php

namespace App\Livewire;

use App\Models\Producto;
use Livewire\Component;
use Livewire\WithPagination;

class Inventario extends Component
{

    use WithPagination;

    public $search = '';
    public $searchInput = '';
    protected $paginationTheme = 'tailwind';

    public function buscar()
    {
        $this->search = $this->searchInput;
        $this->resetPage();
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $productos = Producto::with('unidadMedida')
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('codigo', 'like', '%' . $this->search . '%')
            ->orderBy('nombre')
            ->paginate(15);

        return view('livewire.inventario', [
            'productos' => $productos
        ]);
    }
}
