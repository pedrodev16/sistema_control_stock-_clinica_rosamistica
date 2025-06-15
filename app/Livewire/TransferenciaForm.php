<?php

namespace App\Livewire;

use App\Models\Area;
use App\Models\Producto;
use App\Models\Transferencia;
use Livewire\Component;

class TransferenciaForm extends Component
{
    public $codigo = '';
    public $producto_id = '';
    public $producto_nombre = '';
    public $stock_actual = 0;
    public $producto_encontrado = false;

    public $area_origen_id = '';
    public $area_destino_id = '';
    public $cantidad = '';
    public $responsable = '';
    public $notas = '';

    protected $rules = [
        'producto_id' => 'required|exists:productos,id',
        'area_origen_id' => 'required|different:area_destino_id|exists:areas,id',
        'area_destino_id' => 'required|exists:areas,id',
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

        // Validar stock en el área de origen
        $producto = Producto::find($this->producto_id);
        if ($producto->stock_actual < $this->cantidad) {
            $this->addError('cantidad', 'Stock insuficiente en el área de origen.');
            return;
        }

        Transferencia::create([
            'producto_id' => $this->producto_id,
            'area_origen_id' => $this->area_origen_id,
            'area_destino_id' => $this->area_destino_id,
            'cantidad' => $this->cantidad,
            'responsable' => $this->responsable,
            'notas' => $this->notas,
            'fecha' => now(),
        ]);

        // Actualiza el stock global (opcional: si tienes stock por área, deberías actualizar ahí)
        $producto->stock_actual -= $this->cantidad;
        $producto->save();

        session()->flash('success', 'Transferencia registrada correctamente.');

        $this->reset([
            'codigo',
            'producto_id',
            'producto_nombre',
            'producto_encontrado',
            'area_origen_id',
            'area_destino_id',
            'cantidad',
            'responsable',
            'notas'
        ]);
        $this->dispatch('transferenciaRegistrada');
    }

    public function render()
    {
        return view('livewire.transferencia-form', [
            'productos' => Producto::orderBy('nombre')->get(),
            'areas' => Area::orderBy('nombre')->get(),
        ]);
    }
}
