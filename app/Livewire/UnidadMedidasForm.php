<?php

namespace App\Livewire;

use App\Models\unidadMedidas;
use Livewire\Component;

class UnidadMedidasForm extends Component
{
    public $nombre = '';
    public $abreviatura = '';

    protected $rules = [
        'nombre' => 'required|string|max:50|unique:unidad_medidas,nombre',
        'abreviatura' => 'required|string|max:10|unique:unidad_medidas,abreviatura',
    ];

    public function submit()
    {
        $this->validate();

        unidadMedidas::create([
            'nombre' => $this->nombre,
            'abreviatura' => $this->abreviatura,
        ]);

        session()->flash('success', 'Unidad de medida registrada correctamente.');
        $this->reset(['nombre', 'abreviatura']);
        //   $this->emit('unidadMedidaRegistrada');
        $this->dispatch('unidadMedidaRegistrada');
    }
    public function render()
    {
        return view('livewire.unidad-medidas-form');
    }
}
