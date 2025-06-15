<?php

namespace App\Livewire;

use App\Models\Entrada;
use App\Models\Producto;
use Livewire\Component;

class EntradaForm extends Component
{
    public $codigo = '';
    public $id_reponer = 'null';
    public $producto_id = '';
    public $cantidad = '';
    public $responsable = '';
    public $notas = '';

    public $producto_nombre = '';
    public $stock_actual = 0;
    public $producto_encontrado = false;

    protected $rules = [
        'producto_id' => 'required|exists:productos,id',
        'cantidad' => 'required|integer|min:1',
        'responsable' => 'required|string|max:255',
        'notas' => 'nullable|string',
    ];

    protected $listeners = ['reponerProducto' => 'render'];
    public function mount()
    {
        if (isset($this->id_reponer) && $this->id_reponer) {
            $producto = Producto::find($this->id_reponer);
            if ($producto) {
                $this->codigo = $producto->codigo;
                $this->producto_id = $producto->id;
                $this->producto_nombre = $producto->nombre;
                $this->stock_actual = $producto->stock_actual; // Actualiza el stock actual
                $this->producto_encontrado = true;
            } else {
                $this->producto_encontrado = false;
            }
        }
    }
    public function updatedCodigo()
    {
        $producto = Producto::where('codigo', $this->codigo)->first();

        if ($producto) {
            $this->producto_id = $producto->id;
            $this->producto_nombre = $producto->nombre;
            $this->producto_encontrado = true;
            $this->stock_actual = $producto->stock_actual; // Actualiza el stock actual
        } else {
            $this->producto_id = '';
            $this->producto_nombre = '';
            $this->producto_encontrado = false;
        }
    }

    public function submit()
    {
        $this->validate();

        Entrada::create([
            'producto_id' => $this->producto_id,
            'cantidad' => $this->cantidad,
            'responsable' => $this->responsable,
            'notas' => $this->notas,
            'fecha' => now(),
        ]);

        // Actualiza el stock del producto
        $producto = Producto::find($this->producto_id);
        $producto->stock_actual += $this->cantidad;
        $producto->save();

        session()->flash('success', 'Entrada registrada correctamente.');

        $this->reset(['codigo', 'producto_id', 'cantidad', 'responsable', 'notas', 'producto_nombre', 'producto_encontrado']);
        // $this->emit('entradaRegistrada');
        $this->dispatch('entradaRegistrada');
    }

    public function render()
    {
        return view('livewire.entrada-form', [
            'productos' => Producto::orderBy('nombre')->get(),
        ]);
    }
}
