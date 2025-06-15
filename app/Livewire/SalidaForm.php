<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Salida;
use App\Models\Producto;
use App\Models\Area;

class SalidaForm extends Component
{
    public $codigo = '';
    public $producto_id = '';
    public $area_id = '';
    public $cantidad = '';
    public $responsable = '';
    public $notas = '';

    public $producto_nombre = '';
    public $stock_actual = 0;
    public $producto_encontrado = false;

    protected $rules = [
        'producto_id' => 'required|exists:productos,id',
        'area_id' => 'required|exists:areas,id',
        'cantidad' => 'required|integer|min:1',
        'responsable' => 'required|string|max:255',
        'notas' => 'nullable|string',
    ];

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

        // Descuenta stock solo si hay suficiente
        $producto = Producto::find($this->producto_id);
        if ($producto->stock_actual < $this->cantidad) {
            $this->addError('cantidad', 'Stock insuficiente para esta salida.');
            return;
        }

        Salida::create([
            'producto_id' => $this->producto_id,
            'area_id' => $this->area_id,
            'cantidad' => $this->cantidad,
            'responsable' => $this->responsable,
            'notas' => $this->notas,
            'fecha' => now(),
        ]);

        $producto->stock_actual -= $this->cantidad;
        $producto->save();

        session()->flash('success', 'Salida registrada correctamente.');

        $this->reset(['codigo', 'producto_id', 'area_id', 'cantidad', 'responsable', 'notas', 'producto_nombre', 'producto_encontrado']);
        // $this->emit('salidaRegistrada');
        $this->dispatch('salidaRegistrada');
    }

    public function render()
    {
        return view('livewire.salida-form', [
            'productos' => Producto::orderBy('nombre')->get(),
            'areas' => Area::orderBy('nombre')->get(),
        ]);
    }
}
