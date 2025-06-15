<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Salida;
use Livewire\WithPagination;

class SalidasTable extends Component
{


    use WithPagination;

    public $search = '';
    public $searchInput = '';
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['salidaRegistrada' => 'render'];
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
        $salidas = Salida::with(['producto', 'area'])
            ->where(function ($query) {
                $query->whereHas('producto', function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('codigo', 'like', '%' . $this->search . '%');
                })
                    ->orWhereHas('area', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('responsable', 'like', '%' . $this->search . '%');
            })
            ->orderByDesc('fecha')
            ->paginate(10);




        return view('livewire.salidas-table', [
            'salidas' => $salidas
        ]);
    }
}
