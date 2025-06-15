<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Listado de Transferencias</h2>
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

    <div class="mb-4 flex gap-2">
        <input
            type="text"
            wire:model.defer="searchInput"
            placeholder="Buscar ..."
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
                    <th class="px-4 py-2 text-left">Producto</th>
                    <th class="px-4 py-2 text-left">Código</th>
                    <th class="px-4 py-2 text-left">Cantidad</th>
                    <th class="px-4 py-2 text-left">Área origen</th>
                    <th class="px-4 py-2 text-left">Área destino</th>
                    <th class="px-4 py-2 text-left">Responsable</th>
                    <th class="px-4 py-2 text-left">Fecha</th>
                    <th class="px-4 py-2 text-left">Notas</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($transferencias as $transferencia)
                    <tr>
                        <td class="px-4 py-2">{{ $transferencia->producto?->nombre ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $transferencia->producto?->codigo ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $transferencia->cantidad }}</td>
                        <td class="px-4 py-2">{{ $transferencia->areaOrigen?->nombre ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $transferencia->areaDestino?->nombre ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $transferencia->responsable }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($transferencia->fecha)->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $transferencia->notas }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center text-gray-500">No hay transferencias registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transferencias->links() }}
    </div>
</div>
