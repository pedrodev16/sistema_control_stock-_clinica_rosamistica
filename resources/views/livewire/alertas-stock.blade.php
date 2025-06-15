<div class="bg-white rounded-lg shadow mb-6">
    <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">Alertas de Stock</h2>
        <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">Ver todas</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Stock Actual</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Mínimo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($productos as $producto)
                    @php
                        $estado = 'ok';
                        $estadoLabel = 'Normal';
                        $estadoBg = 'bg-green-100 text-green-800';
                        $icon = 'fas fa-box';
                        $iconColor = 'text-gray-400';

                        if ($producto->stock_actual <= $producto->stock_minimo) {
                            $estado = 'critical';
                            $estadoLabel = 'Crítico';
                            $estadoBg = 'bg-red-100 text-red-800';
                            // Personaliza el ícono según producto, aquí ejemplo genérico:
                            $icon = $producto->icono ?? 'fas fa-exclamation-triangle';
                            $iconColor = 'text-red-500';
                        } elseif ($producto->stock_actual <= ($producto->stock_minimo * 1.5)) {
                            $estado = 'low';
                            $estadoLabel = 'Bajo';
                            $estadoBg = 'bg-yellow-100 text-yellow-800';
                            $icon = $producto->icono ?? 'fas fa-exclamation-circle';
                            $iconColor = 'text-yellow-500';
                        }
                    @endphp
                    <tr class="stock-{{ $estado }} hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center">
                                    <i class="{{ $icon }} {{ $iconColor }} text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</div>
                                    <div class="text-sm text-gray-500">Cód: {{ $producto->codigo }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $producto->categoria?->nombre }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $producto->stock_actual }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $producto->stock_minimo }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $estadoBg }}">{{ $estadoLabel }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <a href="{{ route('reponer', $producto->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Reponer</a>
                            {{-- <button wire:click="$dispatch('reponerProducto', {{ $producto->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Reponer</button>
                            <button wire:click="$dispatch('verHistorial', {{ $producto->id }})" class="text-gray-600 hover:text-gray-900">Historial</button> --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-400">No hay alertas de stock.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
