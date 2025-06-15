<?php

namespace App\Livewire;

use App\Models\Entrada;
use Livewire\Component;
use Livewire\WithPagination;

class EntradasTable extends Component
{
    use WithPagination;

    public $search = '';

    public $searchInput = '';
    protected $paginationTheme = 'tailwind';

    protected $listeners = ['entradaRegistrada' => 'render'];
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
        $entradas = Entrada::with('producto')
            ->whereHas('producto', function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('codigo', 'like', '%' . $this->search . '%');
            })
            ->orWhere('responsable', 'like', '%' . $this->search . '%')
            ->orderByDesc('fecha')
            ->paginate(10);

        return view('livewire.entradas-table', [
            'entradas' => $entradas
        ]);
    }
}
