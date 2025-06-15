<div>

     <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
      {{--  <div class="bg-white rounded shadow p-4 flex flex-col items-center">
            <span class="text-3xl font-bold text-indigo-700">{{ $totalProductos }}</span>
            <span class="text-gray-700 mt-2">Productos</span>
        </div>
        <div class="bg-white rounded shadow p-4 flex flex-col items-center">
            <span class="text-3xl font-bold text-red-600">{{ $productosBajoStock }}</span>
            <span class="text-gray-700 mt-2">Bajo stock</span>
        </div> --}}
        <div class="bg-white rounded shadow p-4 flex flex-col items-center">
            <span class="text-3xl font-bold text-blue-600">{{ $totalAreas }}</span>
            <span class="text-gray-700 mt-2">Áreas</span>
        </div>
        <div class="bg-white rounded shadow p-4 flex flex-col items-center">
            <span class="text-3xl font-bold text-green-600">{{ $totalCategorias }}</span>
            <span class="text-gray-700 mt-2">Categorías</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded shadow p-4">
            <h3 class="text-lg font-semibold mb-3 text-gray-800">Productos bajos de stock</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-2 py-1 text-left">Nombre</th>
                        <th class="px-2 py-1 text-left">Stock</th>
                        <th class="px-2 py-1 text-left">Mínimo</th>
                        <th class="px-2 py-1 text-left">Unidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bajoStock as $prod)
                        <tr>
                            <td class="px-2 py-1">{{ $prod->nombre }}</td>
                            <td class="px-2 py-1 text-red-600 font-bold">{{ $prod->stock_actual }}</td>
                            <td class="px-2 py-1">{{ $prod->stock_minimo }}</td>
                            <td class="px-2 py-1">{{ $prod->unidadMedida?->abreviatura }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-gray-500 py-2">Sin alertas de stock.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded shadow p-4">
            <h3 class="text-lg font-semibold mb-3 text-gray-800">Estadísticas</h3>
            <ul class="list-disc pl-4 text-gray-700">
                <li>Total transferencias: <span class="font-bold">{{ $totalTransferencias }}</span></li>
                <li>Última transferencia:
                    <span class="font-bold">
                        {{ optional(\App\Models\Transferencia::latest('fecha')->first())->fecha
                            ? \Carbon\Carbon::parse(\App\Models\Transferencia::latest('fecha')->first()->fecha)->format('d/m/Y H:i')
                            : 'N/A' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>
</div>
