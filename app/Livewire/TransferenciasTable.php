<?php

namespace App\Livewire;

use App\Models\Transferencia;
use Livewire\Component;
use Livewire\WithPagination;

class TransferenciasTable extends Component
{



    use WithPagination;

    public $search = '';
    public $searchInput = '';
    protected $listeners = ['transferenciaRegistrada' => 'render'];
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
        $transferencias = Transferencia::with(['producto', 'areaOrigen', 'areaDestino'])
            ->where(function ($query) {
                $query->whereHas('producto', function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('codigo', 'like', '%' . $this->search . '%');
                })
                    ->orWhereHas('areaOrigen', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('areaDestino', function ($q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('responsable', 'like', '%' . $this->search . '%');
            })
            ->orderByDesc('fecha')
            ->paginate(10);

        return view('livewire.transferencias-table', [
            'transferencias' => $transferencias
        ]);
    }
}
