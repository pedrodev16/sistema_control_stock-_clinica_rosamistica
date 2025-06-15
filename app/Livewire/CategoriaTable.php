<?php

namespace App\Livewire;

use App\Models\Categoria;
use Livewire\Component;
use Livewire\WithPagination;

class CategoriaTable extends Component
{


    use WithPagination;
    public $searchInput = '';
    public $search = '';
    public $editId = null;
    public $editNombre = '';


    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'editNombre' => 'required|string|max:255',

    ];
    protected $listeners = ['categoriaRegistrada' => 'render'];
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
        $categoria = Categoria::findOrFail($id);
        $this->editId = $categoria->id;
        $this->editNombre = $categoria->nombre;
    }

    public function update()
    {
        $this->validate();

        $categoria = Categoria::findOrFail($this->editId);
        $categoria->nombre = $this->editNombre;

        $categoria->save();

        session()->flash('success', 'Categoría actualizada correctamente.');
        $this->cancel();
    }

    public function cancel()
    {
        $this->editId = null;
        $this->editNombre = '';
    }

    public function render()
    {
        $categorias = Categoria::where('nombre', 'like', '%' . $this->search . '%')

            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.categoria-table', [
            'categorias' => $categorias
        ]);
    }
}
