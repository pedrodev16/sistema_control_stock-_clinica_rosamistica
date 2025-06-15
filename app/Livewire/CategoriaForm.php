<?php

namespace App\Livewire;

use App\Models\Categoria;
use Livewire\Component;

class CategoriaForm extends Component
{

    public $nombre = '';


    protected $rules = [
        'nombre' => 'required|string|max:255|unique:categorias,nombre',

    ];

    public function submit()
    {
        $this->validate();

        Categoria::create([
            'nombre' => $this->nombre,

        ]);

        session()->flash('success', 'Categoría registrada correctamente.');
        $this->reset(['nombre']);
        // $this->emit('categoriaRegistrada');
        $this->dispatch('categoriaRegistrada');
    }

    public function render()
    {
        return view('livewire.categoria-form');
    }
}
