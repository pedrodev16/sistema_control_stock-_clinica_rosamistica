<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\UnidadMedida;
use App\Models\unidadMedidas;

class ProductosTable extends Component
{
    use WithPagination;

    public $search = '';
    public $searchInput = '';
    public $editId = null;
    public $editNombre = '';
    public $editCodigo = '';
    public $editStockActual = 0;
    public $editStockMinimo = 0;
    public $editCosto = 0.00;
    public $editUnidadMedidaId = '';
    public $editCategoriaId = '';

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'editNombre' => 'required|string|max:100',
        'editCodigo' => 'required|string|max:20',
        'editStockActual' => 'required|integer|min:0',
        'editStockMinimo' => 'required|integer|min:0',
        'editCosto' => 'required|numeric|min:0',
        'editUnidadMedidaId' => 'required|exists:unidad_medidas,id',
        'editCategoriaId' => 'required|exists:categorias,id',
    ];

    protected $listeners = ['productoRegistrado' => 'render'];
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
        $producto = Producto::findOrFail($id);
        $this->editId = $producto->id;
        $this->editNombre = $producto->nombre;
        $this->editCodigo = $producto->codigo;
        $this->editStockActual = $producto->stock_actual;
        $this->editStockMinimo = $producto->stock_minimo;
        $this->editCosto = $producto->costo;
        $this->editUnidadMedidaId = $producto->unidad_medida_id;
        $this->editCategoriaId = $producto->categoria_id;
    }

    public function update()
    {
        $this->validate();

        $producto = Producto::findOrFail($this->editId);
        $producto->nombre = $this->editNombre;
        $producto->codigo = $this->editCodigo;
        $producto->stock_actual = $this->editStockActual;
        $producto->stock_minimo = $this->editStockMinimo;
        $producto->costo = $this->editCosto;
        $producto->unidad_medida_id = $this->editUnidadMedidaId;
        $producto->categoria_id = $this->editCategoriaId;
        $producto->save();

        session()->flash('success', 'Producto actualizado correctamente.');
        $this->cancel();
    }

    public function cancel()
    {
        $this->editId = null;
        $this->editNombre = '';
        $this->editCodigo = '';
        $this->editStockActual = 0;
        $this->editStockMinimo = 0;
        $this->editCosto = 0.00;
        $this->editUnidadMedidaId = '';
        $this->editCategoriaId = '';
        $this->resetValidation();
    }

    public function render()
    {
        $productos = Producto::with(['categoria', 'unidadMedida'])
            ->where(function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('codigo', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $categorias = Categoria::all();
        $unidades = unidadMedidas::all();

        return view('livewire.productos-table', [
            'productos' => $productos,
            'categorias' => $categorias,
            'unidades' => $unidades,
        ]);
    }
}
