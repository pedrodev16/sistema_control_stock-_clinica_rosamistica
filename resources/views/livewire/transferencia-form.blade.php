<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Registrar Transferencia</h2>
    @if(session()->has('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 2000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="mb-4 flex items-center px-4 py-2 rounded bg-green-100 text-green-800 font-semibold shadow"
        style="min-height: 2.5rem;"
    >
        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session()->has('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Código de Producto</label>
            <input type="text" wire:model.debounce.500ms="codigo" class="w-full border rounded px-3 py-2" placeholder="Escanea o escribe el código"/>
            @if($producto_encontrado)
                <div class="text-green-600 text-sm mt-1">
                    Producto: <strong>{{ $producto_nombre }} (Stock actual: {{ $stock_actual }})</strong>

                </div>
            @elseif(strlen($codigo) > 0)
                <div class="text-red-600 text-sm mt-1">
                    Producto no encontrado.
                </div>
            @endif
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Producto</label>
            <select wire:model="producto_id" class="w-full border rounded px-3 py-2">
                <option value="">Seleccione un producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}">
                        {{ $producto->nombre }} ({{ $producto->codigo }})
                    </option>
                @endforeach
            </select>
            @error('producto_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Área de origen</label>
            <select wire:model="area_origen_id" class="w-full border rounded px-3 py-2">
                <option value="">Seleccione un área</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                @endforeach
            </select>
            @error('area_origen_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Área de destino</label>
            <select wire:model="area_destino_id" class="w-full border rounded px-3 py-2">
                <option value="">Seleccione un área</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                @endforeach
            </select>
            @error('area_destino_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Cantidad</label>
            <input type="number" wire:model="cantidad" min="1" class="w-full border rounded px-3 py-2" />
            @error('cantidad') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Responsable</label>
            <input type="text" wire:model="responsable" class="w-full border rounded px-3 py-2" />
            @error('responsable') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Notas</label>
            <textarea wire:model="notas" class="w-full border rounded px-3 py-2" rows="2"></textarea>
            @error('notas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">
            Registrar Transferencia
        </button>
    </form>
</div>
