<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Inventario Actual</h2>

    <div class="mb-4">
        <div class="mb-4 flex gap-2">
            <input
                type="text"
                wire:model.defer="searchInput"
                placeholder="Buscar por nombre"
                class="w-full border px-3 py-2 rounded"
            />
            <button
                wire:click="buscar"
                class="bg-blue-600 text-white px-4 py-2 rounded"
            >
                Buscar
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Código</th>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-left">Unidad</th>
                    <th class="px-4 py-2 text-left">Stock actual</th>
                    <th class="px-4 py-2 text-left">Última Entrada</th>
                    <th class="px-4 py-2 text-left">Últimas Salidas</th>
                    <th class="px-4 py-2 text-left">Últimas Transferencias</th>


                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($productos as $producto)
                    <tr>
                        <td class="px-4 py-2">{{ $producto->codigo }}</td>
                        <td class="px-4 py-2">{{ $producto->nombre }}</td>
                        <td class="px-4 py-2">{{ $producto->unidadMedida?->nombre ?? '-' }}</td>
                        <td class="px-4 py-2 font-bold">{{ $producto->stock_actual }}</td>
                        <td class="px-4 py-2">
                            @php
                            $ultimaEntrada = DB::table('entradas')
                                ->where('producto_id', $producto->id)
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                            @endphp
                            @if($ultimaEntrada->isNotEmpty())
                            <ul class="list-disc pl-5 space-y-1 text-xs text-gray-700">
                                @foreach($ultimaEntrada as $Entrada)
                                    <li>
                                        <span class="font-medium text-green-600">{{ $Entrada->cantidad }} unidades</span>
                                        <span class="text-gray-500">el {{ \Carbon\Carbon::parse($Entrada->created_at)->format('d/m/Y H:i') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                     @else
                                <span class="text-gray-500">No hay entradas registradas</span>
                            @endif
                        </td>
                        <td>
                            @php
                            $salidas = DB::table('salidas')
                                ->where('producto_id', $producto->id)
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                            @endphp
                            @if($salidas->isNotEmpty())
                                <ul class="list-disc pl-5 space-y-1 text-xs text-gray-700">
                                    @foreach($salidas as $salida)
                                        <li>
                                            <span class="font-medium text-red-600">{{ $salida->cantidad }} unidades</span>
                                            <span class="text-gray-500">el {{ \Carbon\Carbon::parse($salida->created_at)->format('d/m/Y H:i') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-500">No hay salidas registradas</span>
                            @endif
                        </td>
                        <td>
                            @php
                            $transferencias = DB::table('transferencias')
                                ->where('producto_id', $producto->id)
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                            @endphp
                            @if($transferencias->isNotEmpty())


                                    <ul class="list-disc pl-5 space-y-1 text-xs text-gray-700">
                                        @foreach($transferencias as $transferencia)
                                            <li>
                                                <span class="font-medium text-indigo-600">{{ $transferencia->cantidad }} unidades</span>
                                                <span class="text-gray-500">el {{ \Carbon\Carbon::parse($transferencia->created_at)->format('d/m/Y H:i') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                            @else
                                <span class="text-gray-500">No hay transferencias registradas</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
</div>
