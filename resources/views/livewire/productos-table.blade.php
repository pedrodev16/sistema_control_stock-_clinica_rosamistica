<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Listado de Productos</h2>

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
        >
            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 flex gap-2">
        <input
            type="text"
            wire:model.defer="searchInput"
            placeholder="Buscar por nombre o código..."
            class="w-full border px-3 py-2 rounded"
        />
        <button
            wire:click="buscar"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Buscar
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-left">Código</th>
                    <th class="px-4 py-2 text-left">Categoría</th>
                    <th class="px-4 py-2 text-left">Unidad de Medida</th>
                    <th class="px-4 py-2 text-left">Stock Actual</th>
                    <th class="px-4 py-2 text-left">Stock Mínimo</th>
                    <th class="px-4 py-2 text-left">Costo</th>
                    <th class="px-4 py-2 text-left"></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($productos as $producto)
                    @if($editId === $producto->id)
                        <tr>
                            <td class="px-4 py-2">
                                <input type="text" wire:model="editNombre" class="border rounded px-2 py-1 w-full" />
                                @error('editNombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" wire:model="editCodigo" class="border rounded px-2 py-1 w-full" maxlength="20" />
                                @error('editCodigo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <select wire:model="editCategoriaId" class="border rounded px-2 py-1 w-full">
                                    <option value="">Seleccione...</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('editCategoriaId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <select wire:model="editUnidadMedidaId" class="border rounded px-2 py-1 w-full">
                                    <option value="">Seleccione...</option>
                                    @foreach($unidades as $unidad)
                                        <option value="{{ $unidad->id }}">{{ $unidad->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('editUnidadMedidaId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" wire:model="editStockActual" class="border rounded px-2 py-1 w-full" min="0" />
                                @error('editStockActual') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" wire:model="editStockMinimo" class="border rounded px-2 py-1 w-full" min="0" />
                                @error('editStockMinimo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" wire:model="editCosto" class="border rounded px-2 py-1 w-full" step="0.01" min="0" />
                                @error('editCosto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </td>
                            <td class="px-4 py-2">
                                <button wire:click="update" class="bg-green-600 text-white px-2 py-1 rounded">Guardar</button>
                                <button wire:click="cancel" class="ml-2 bg-gray-300 text-black px-2 py-1 rounded">Cancelar</button>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td class="px-4 py-2">{{ $producto->nombre }}</td>
                            <td class="px-4 py-2">{{ $producto->codigo }}</td>
                            <td class="px-4 py-2">{{ $producto->categoria->nombre ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $producto->unidadMedida->nombre ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $producto->stock_actual }}</td>
                            <td class="px-4 py-2">{{ $producto->stock_minimo }}</td>
                            <td class="px-4 py-2">{{ number_format($producto->costo, 2) }}</td>
                            <td class="px-4 py-2">
                                <button wire:click="edit({{ $producto->id }})" class="bg-indigo-600 text-white px-2 py-1 rounded">Editar</button>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
</div>
