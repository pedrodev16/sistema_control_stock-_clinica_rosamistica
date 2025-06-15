<?php

namespace App\Livewire;

use App\Models\Area;
use Livewire\Component;
use Livewire\WithPagination;

class AreaTable extends Component
{
    use WithPagination;



    public $search = '';
    public $searchInput = '';
    public $editId = null;
    public $editNombre = '';

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'editNombre' => 'required|string|max:100',
    ];
    protected $listeners = ['areaRegistrada' => 'render'];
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
        $area = Area::findOrFail($id);
        $this->editId = $area->id;
        $this->editNombre = $area->nombre;
    }

    public function update()
    {
        $this->validate();

        $area = Area::findOrFail($this->editId);
        $area->nombre = $this->editNombre;
        $area->save();

        session()->flash('success', 'Área actualizada correctamente.');
        $this->cancel();
    }

    public function cancel()
    {
        $this->editId = null;
        $this->editNombre = '';
        $this->resetValidation();
    }

    public function render()
    {
        $areas = Area::where('nombre', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);



        return view('livewire.area-table', [
            'areas' => $areas
        ]);
    }
}
