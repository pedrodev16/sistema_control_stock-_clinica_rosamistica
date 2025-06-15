<?php

namespace App\Livewire;

use App\Models\Area;
use Livewire\Component;

class AreaForm extends Component
{


    public $nombre = '';
    public $descripcion = '';

    protected $rules = [
        'nombre' => 'required|string|max:255|unique:areas,nombre',
        'descripcion' => 'nullable|string|max:255',
    ];

    public function submit()
    {
        $this->validate();

        Area::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ]);

        session()->flash('success', 'Área registrada correctamente.');
        $this->reset(['nombre', 'descripcion']);
        $this->dispatch('areaRegistrada');
    }

    public function render()
    {
        return view('livewire.area-form');
    }
}
