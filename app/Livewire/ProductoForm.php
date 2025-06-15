<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\unidadMedidas;
use Livewire\Component;

class ProductoForm extends Component
{
    public $nombre;
    public $codigo;
    public $categoria_id;
    public $stock_minimo;
    public $unidad_medida_id;
    public $costo;

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'codigo' => 'required|string|max:100|unique:productos,codigo',
        'categoria_id' => 'required|exists:categorias,id',
        'stock_minimo' => 'required|integer|min:0',
        'unidad_medida_id' => 'required|exists:unidad_medidas,id',
        'costo' => 'required|numeric|min:0',
    ];

    public function submit()
    {
        $this->validate();

        Producto::create([
            'nombre' => $this->nombre,
            'codigo' => $this->codigo,
            'categoria_id' => $this->categoria_id,
            'stock_minimo' => $this->stock_minimo,
            'unidad_medida_id' => $this->unidad_medida_id,
            'costo' => $this->costo,
        ]);

        session()->flash('success', 'Producto registrado correctamente.');
        $this->reset(['nombre', 'codigo', 'categoria_id', 'stock_minimo', 'unidad_medida_id', 'costo']);
        // $this->emit('productoRegistrado');
        $this->dispatch('productoRegistrado');
    }

    public function render()
    {
        return view('livewire.producto-form', [
            'categorias' => Categoria::orderBy('nombre')->get(),
            'unidadesMedida' => unidadMedidas::orderBy('nombre')->get(),
        ]);
    }
}
