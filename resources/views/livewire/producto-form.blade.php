<div class="max-w-lg mx-auto bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Registrar producto</h2>

    @if(session()->has('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 2000)"
            x-show="show"
            x-transition
            class="mb-4 px-4 py-2 rounded bg-green-100 text-green-800 font-semibold"
        >
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-4">
        <div>
            <label class="block font-semibold mb-1" for="nombre">Nombre</label>
            <input wire:model.defer="nombre" id="nombre" type="text"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                   autocomplete="off">
            @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1" for="codigo">Código</label>
            <input wire:model.defer="codigo" id="codigo" type="text"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                   autocomplete="off">
            @error('codigo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1" for="categoria_id">Categoría</label>
            <select wire:model.defer="categoria_id" id="categoria_id"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
                <option value="">Seleccione...</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1" for="unidad_medida_id">Unidad de Medida</label>
            <select wire:model.defer="unidad_medida_id" id="unidad_medida_id"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
                <option value="">Seleccione...</option>
                @foreach($unidadesMedida as $unidad)
                    <option value="{{ $unidad->id }}">{{ $unidad->nombre }}</option>
                @endforeach
            </select>
            @error('unidad_medida_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1" for="stock_minimo">Stock mínimo</label>
            <input wire:model.defer="stock_minimo" id="stock_minimo" type="number" min="0"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            @error('stock_minimo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1" for="costo">Costo</label>
            <input wire:model.defer="costo" id="costo" type="number" step="0.01" min="0"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            @error('costo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full transition">
                Guardar producto
            </button>
        </div>
    </form>
</div>
