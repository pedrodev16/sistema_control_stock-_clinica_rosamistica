<?php

namespace App\Livewire;

use App\Models\unidadMedidas;
use Livewire\Component;
use Livewire\WithPagination;

class UnidadMedidasTable extends Component
{

    use WithPagination;

    public $search = '';
    public $searchInput = '';
    public $editId = null;
    public $editNombre = '';
    public $editAbreviatura = '';

    protected $paginationTheme = 'tailwind';
    protected $listeners = ['unidadMedidaRegistrada' => 'cancel'];
    protected $rules = [
        'editNombre' => 'required|string|max:50',
        'editAbreviatura' => 'required|string|max:10',
    ];


    public function buscar()
    {
        $this->search = $this->searchInput;
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function edit($id)
    {
        $unidad = UnidadMedidas::findOrFail($id);
        $this->editId = $unidad->id;
        $this->editNombre = $unidad->nombre;
        $this->editAbreviatura = $unidad->abreviatura;
    }

    public function update()
    {
        $this->validate();

        $unidad = UnidadMedidas::findOrFail($this->editId);
        $unidad->nombre = $this->editNombre;
        $unidad->abreviatura = $this->editAbreviatura;
        $unidad->save();

        session()->flash('success', 'Unidad de medida actualizada correctamente.');
        $this->cancel();
    }

    public function cancel()
    {
        $this->editId = null;
        $this->editNombre = '';
        $this->editAbreviatura = '';
    }

    public function render()
    {
        $unidades = unidadMedidas::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('abreviatura', 'like', '%' . $this->search . '%')
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.unidad-medidas-table', [
            'unidades' => $unidades
        ]);
    }
}
